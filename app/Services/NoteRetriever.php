<?php

namespace App\Services;

use App\Models\Note;
use App\Models\NoteSection;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class NoteRetriever
{
    public function forSubject(
        Subject $subject,
        ?string $query = null,
        array $topicIds = [],
        ?int $noteId = null,
        ?int $topicId = null,
        int $limit = 12,
    ): array {
        $builder = $this->subjectQuery($subject);

        if ($topicId !== null) {
            $builder->where(function (Builder $q) use ($topicId): void {
                $q->where('topic_id', $topicId)
                    ->orWhereHas('note.topics', fn (Builder $t) => $t->where('topics.id', $topicId));
            });
        }

        if ($topicIds !== []) {
            $builder->where(function (Builder $q) use ($topicIds): void {
                $q->whereIn('topic_id', $topicIds)
                    ->orWhereHas('note.topics', fn (Builder $t) => $t->whereIn('topics.id', $topicIds));
            });
        }

        if ($noteId !== null) {
            $builder->where('note_id', $noteId);
        }

        return $this->prepare($builder->get(), $query, $limit);
    }

    public function forNote(Note $note, ?string $query = null, int $limit = 16): array
    {
        $builder = NoteSection::query()
            ->with('note')
            ->where('note_id', $note->id)
            ->whereHas('note', fn (Builder $q) => $q->where('user_id', $note->user_id));

        return $this->prepare($builder->get(), $query, $limit);
    }

    public function forUser(User $user, ?string $query = null, int $limit = 12): array
    {
        $builder = NoteSection::query()
            ->with('note')
            ->whereHas('note', fn (Builder $q) => $q->where('user_id', $user->user_id));

        return $this->prepare($builder->get(), $query, $limit);
    }

    public function context(array $sections): array
    {
        $blocks = [];
        $sources = [];

        foreach (array_values($sections) as $index => $section) {
            $key = 'S'.($index + 1);
            $file = $section['file'];
            $pages = $this->pageRange($section['page_start'], $section['page_end']);
            $heading = $section['heading'] ? ' | heading: '.$section['heading'] : '';

            $blocks[] = "[{$key}] file: {$file} | pages: {$pages}{$heading}\n".$section['content'];

            $sources[$key] = [
                'note_id' => $section['note_id'],
                'note' => $file,
                'note_title' => $section['note_title'],
                'page_start' => $section['page_start'],
                'page_end' => $section['page_end'],
                'heading' => $section['heading'],
            ];
        }

        return [
            'text' => implode("\n\n", $blocks),
            'sources' => $sources,
        ];
    }

    public function pageRange(?int $start, ?int $end): string
    {
        return self::pageRangeLabel($start, $end);
    }

    public static function pageRangeLabel(?int $start, ?int $end): string
    {
        if ($start === null && $end === null) {
            return 'unknown page';
        }

        $start ??= $end;
        $end ??= $start;

        if ($start === $end) {
            return 'page '.$start;
        }

        return 'pages '.$start.'-'.$end;
    }

    public static function citationLabel(?string $note, ?int $start, ?int $end): string
    {
        $file = trim((string) $note);

        if ($start === null && $end === null) {
            $page = 'unknown page';
        } else {
            $start ??= $end;
            $end ??= $start;
            $page = $start === $end ? 'p. '.$start : 'pp. '.$start.'-'.$end;
        }

        return $file === '' ? $page : $file.' · '.$page;
    }

    private function subjectQuery(Subject $subject): Builder
    {
        return NoteSection::query()
            ->with('note')
            ->where('subject_id', $subject->id)
            ->whereHas('note', fn (Builder $q) => $q->where('user_id', $subject->user_id));
    }

    private function prepare($sections, ?string $query, int $limit): array
    {
        $terms = $this->terms($query);

        $rows = $sections->map(fn (NoteSection $section) => [
            'id' => $section->id,
            'note_id' => $section->note_id,
            'note_title' => $section->note?->title ?? $section->note?->original_name ?? 'Note',
            'file' => $section->note?->original_name ?? $section->note?->title ?? 'Note',
            'heading' => $section->heading,
            'content' => $section->content,
            'page_start' => $section->page_start,
            'page_end' => $section->page_end,
            'topic_id' => $section->topic_id,
            'score' => $this->score($section->heading.' '.$section->content, $terms),
        ])->all();

        if ($terms !== []) {
            usort($rows, fn (array $a, array $b) => $b['score'] <=> $a['score'] ?: $a['id'] <=> $b['id']);
        }

        return array_slice($rows, 0, max(1, $limit));
    }

    private function terms(?string $query): array
    {
        if (! filled($query)) {
            return [];
        }

        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower((string) $query)) ?: [];

        return array_values(array_unique(array_filter($words, fn (string $w) => mb_strlen($w) >= 2)));
    }

    private function score(string $text, array $terms): int
    {
        if ($terms === []) {
            return 0;
        }

        $haystack = mb_strtolower($text);
        $score = 0;

        foreach ($terms as $term) {
            $score += substr_count($haystack, $term);
        }

        return $score;
    }
}
