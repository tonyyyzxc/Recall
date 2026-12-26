<?php

namespace App\Services;

use App\Exceptions\GroqException;
use App\Models\Note;
use App\Models\Subject;
use App\Models\Topic;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NoteUploader
{
    public function __construct(
        private readonly NoteExtractor $extractor,
        private readonly StudyAssistant $assistant,
    ) {}

    public static function fileRules(bool $required = true): array
    {
        return [
            'files' => [
                $required ? 'required' : 'nullable',
                'array',
                ...($required ? ['min:1'] : []),
                'max:20',
            ],
            'files.*' => ['file', 'max:51200', 'mimes:pdf,pptx,docx,txt,md'],
        ];
    }

    public static function fileMessages(): array
    {
        return [
            'files.required' => 'Choose at least one note file to upload.',
            'files.max' => 'You can upload up to 20 files at a time.',
            'files.*.max' => 'Each file must be 50 MB or smaller.',
            'files.*.mimes' => 'Only PDF, PPTX, DOCX, TXT, and MD files are allowed.',
        ];
    }

    public function upload(Subject $subject, array $files, array $topicIds = []): array
    {
        $topicIds = array_values(array_map('intval', $topicIds));
        $result = [
            'added' => 0,
            'without_text' => 0,
            'summaries' => 0,
            'suggested_topics' => 0,
            'analysis_failed' => 0,
        ];

        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            $originalName = $file->getClientOriginalName();
            $storedPath = $file->store('notes/'.$subject->user_id, 'local');
            $absolutePath = Storage::disk('local')->path($storedPath);
            $mimeType = $file->getMimeType();
            $sections = $this->extractor->extract($absolutePath, $originalName, (string) $mimeType);

            $note = Note::create([
                'user_id' => $subject->user_id,
                'subject_id' => $subject->id,
                'title' => Str::limit(pathinfo($originalName, PATHINFO_FILENAME) ?: $originalName, 250, ''),
                'original_name' => Str::limit($originalName, 250, ''),
                'file_path' => $storedPath,
                'mime_type' => $mimeType,
                'size_bytes' => $file->getSize() ?: 0,
                'status' => 'ready',
                'page_count' => $sections === [] ? null : $this->lastPage($sections),
            ]);

            if ($topicIds !== []) {
                $note->topics()->sync($topicIds);
            }

            $this->extractor->persistSections($note, $sections);

            if (count($topicIds) === 1) {
                $note->sections()->update(['topic_id' => $topicIds[0]]);
            }

            if ($sections === []) {
                $result['without_text']++;
            } elseif ($this->assistant->isConfigured()) {
                try {
                    $analysis = $this->assistant->analyzeNote($note);
                    $summary = is_array($analysis['summary'] ?? null) ? $analysis['summary'] : [];
                    $topics = is_array($analysis['topics'] ?? null) ? $analysis['topics'] : [];

                    if ($summary !== []) {
                        $note->update(['summary' => $summary]);
                        $result['summaries']++;
                    }

                    if ($topics !== []) {
                        $result['suggested_topics'] += count($topics);
                        $this->applySuggestedTopics($subject, $note, $topics);
                    }
                } catch (GroqException) {
                    $result['analysis_failed']++;
                }
            }

            $result['added']++;
        }

        return $result;
    }

    public function statusMessage(array $result): string
    {
        $added = (int) ($result['added'] ?? 0);
        $withoutText = (int) ($result['without_text'] ?? 0);
        $summaries = (int) ($result['summaries'] ?? 0);
        $suggestedTopics = (int) ($result['suggested_topics'] ?? 0);
        $analysisFailed = (int) ($result['analysis_failed'] ?? 0);

        $message = $added === 1 ? '1 note added.' : "{$added} notes added.";

        if ($withoutText > 0) {
            $message .= ' Some files had no readable text (scanned PDFs may need OCR).';
        }

        if ($summaries > 0 || $suggestedTopics > 0) {
            $parts = [];

            if ($summaries > 0) {
                $parts[] = $summaries.' '.Str::plural('summary', $summaries);
            }

            if ($suggestedTopics > 0) {
                $parts[] = $suggestedTopics.' suggested '.Str::plural('topic', $suggestedTopics);
            }

            $message .= ' AI added '.implode(' and ', $parts).'.';
        }

        if ($analysisFailed > 0) {
            $message .= ' AI analysis was unavailable for '.($analysisFailed === 1 ? '1 note' : "{$analysisFailed} notes").'.';
        }

        return $message;
    }

    private function lastPage(array $sections): int
    {
        $page = 1;

        foreach ($sections as $section) {
            $page = max($page, (int) ($section['page_end'] ?? $section['page_start'] ?? 1));
        }

        return $page;
    }

    private function applySuggestedTopics(Subject $subject, Note $note, array $names): void
    {
        $existing = $subject->topics()->orderBy('name')->get()
            ->keyBy(fn (Topic $topic) => mb_strtolower($topic->name));
        $ids = [];

        foreach ($names as $name) {
            if (! is_string($name)) {
                continue;
            }

            $clean = Str::limit(trim(preg_replace('/\s+/u', ' ', $name) ?? $name), 100, '');

            if ($clean === '') {
                continue;
            }

            $key = mb_strtolower($clean);
            $topic = $existing->get($key);

            if ($topic === null) {
                $topic = $subject->topics()->create([
                    'name' => $clean,
                    'status' => 'suggested',
                ]);
                $existing->put($key, $topic);
            }

            $ids[] = $topic->id;
        }

        if ($ids !== []) {
            $note->topics()->syncWithoutDetaching(array_values(array_unique($ids)));
        }
    }
}
