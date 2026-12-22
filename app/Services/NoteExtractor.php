<?php

namespace App\Services;

use App\Models\Note;
use App\Models\NoteSection;
use Illuminate\Support\Str;

class NoteExtractor
{
    /**
     * Extract plain text sections. PDF/PPTX/DOCX extraction is stubbed for this pass
     * and returns no sections; plain text files are split by markdown-style headings.
     */
    public function extract(string $absolutePath, string $originalName, string $mimeType): array
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (! in_array($extension, ['txt', 'md'], true)) {
            return [];
        }

        $content = @file_get_contents($absolutePath);

        if ($content === false || trim($content) === '') {
            return [];
        }

        $content = str_replace(["\r\n", "\r"], "\n", $content);
        $lines = explode("\n", $content);
        $sections = [];
        $heading = null;
        $buffer = [];

        $flush = function () use (&$sections, &$heading, &$buffer): void {
            $text = trim(implode("\n", $buffer));

            if ($text !== '') {
                $sections[] = [
                    'heading' => $heading,
                    'content' => $text,
                ];
            }

            $buffer = [];
        };

        foreach ($lines as $line) {
            if (preg_match('/^\s{0,3}#{1,6}\s+(.+)$/', $line, $match)) {
                $flush();
                $heading = trim($match[1]);
            } else {
                $buffer[] = $line;
            }
        }

        $flush();

        if ($sections === []) {
            $sections[] = ['heading' => null, 'content' => trim($content)];
        }

        return $sections;
    }

    public function persistSections(Note $note, array $extracted): void
    {
        foreach (array_values($extracted) as $index => $section) {
            NoteSection::create([
                'note_id' => $note->id,
                'subject_id' => $note->subject_id,
                'heading' => $section['heading'] !== null ? Str::limit($section['heading'], 250, '') : null,
                'content' => $section['content'],
                'page_start' => 1,
                'page_end' => 1,
                'section_order' => $index,
            ]);
        }
    }
}
