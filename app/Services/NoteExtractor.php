<?php

namespace App\Services;

use App\Models\Note;
use App\Models\NoteSection;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Illuminate\Support\Str;
use Smalot\PdfParser\Parser;
use Throwable;
use ZipArchive;

class NoteExtractor
{
    private const WORD_NS = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';

    private const DRAWING_NS = 'http://schemas.openxmlformats.org/drawingml/2006/main';

    public function extract(string $absolutePath, string $originalName, string $mimeType): array
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        try {
            return match ($extension) {
                'txt', 'md' => $this->extractText($absolutePath),
                'pdf' => $this->extractPdf($absolutePath),
                'docx' => $this->extractDocx($absolutePath),
                'pptx' => $this->extractPptx($absolutePath),
                default => [],
            };
        } catch (Throwable) {
            return [];
        }
    }

    public function persistSections(Note $note, array $extracted): void
    {
        foreach (array_values($extracted) as $index => $section) {
            NoteSection::create([
                'note_id' => $note->id,
                'subject_id' => $note->subject_id,
                'heading' => filled($section['heading'] ?? null) ? Str::limit((string) $section['heading'], 250, '') : null,
                'content' => $section['content'],
                'page_start' => $section['page_start'] ?? 1,
                'page_end' => $section['page_end'] ?? $section['page_start'] ?? 1,
                'section_order' => $index,
            ]);
        }
    }

    private function extractText(string $absolutePath): array
    {
        $content = @file_get_contents($absolutePath);

        if ($content === false || trim($content) === '') {
            return [];
        }

        $content = str_replace(["\r\n", "\r"], "\n", $content);
        $lines = explode("\n", $content);
        $sections = [];
        $heading = null;
        $buffer = [];

        foreach ($lines as $line) {
            if (preg_match('/^\s{0,3}#{1,6}\s+(.+)$/', $line, $match)) {
                $this->flushSection($sections, $heading, $buffer, 1);
                $heading = trim($match[1]);
            } else {
                $buffer[] = $line;
            }
        }

        $this->flushSection($sections, $heading, $buffer, 1);

        if ($sections === []) {
            $sections[] = [
                'heading' => null,
                'content' => $this->cleanText($content),
                'page_start' => 1,
                'page_end' => 1,
            ];
        }

        return $sections;
    }

    private function extractPdf(string $absolutePath): array
    {
        $document = (new Parser)->parseFile($absolutePath);
        $sections = [];

        foreach (array_values($document->getPages()) as $index => $page) {
            $content = $this->cleanText($page->getText());

            if ($content === '') {
                continue;
            }

            $pageNumber = $index + 1;
            $sections[] = [
                'heading' => null,
                'content' => $content,
                'page_start' => $pageNumber,
                'page_end' => $pageNumber,
            ];
        }

        return $sections;
    }

    private function extractDocx(string $absolutePath): array
    {
        $xml = $this->readZipEntry($absolutePath, 'word/document.xml');

        if ($xml === null) {
            return [];
        }

        $dom = $this->loadXml($xml);

        if ($dom === null) {
            return [];
        }

        $xpath = new DOMXPath($dom);
        $xpath->registerNamespace('w', self::WORD_NS);
        $paragraphs = $xpath->query('//w:body//w:p');

        if ($paragraphs === false) {
            return [];
        }

        $sections = [];
        $heading = null;
        $buffer = [];

        foreach ($paragraphs as $paragraph) {
            if (! $paragraph instanceof DOMElement) {
                continue;
            }

            $text = $this->wordParagraphText($xpath, $paragraph);

            if ($text === '') {
                continue;
            }

            if ($this->isWordHeading($this->wordParagraphStyle($xpath, $paragraph))) {
                $this->flushSection($sections, $heading, $buffer, 1);
                $heading = Str::limit($text, 250, '');

                continue;
            }

            $buffer[] = $text;
        }

        $this->flushSection($sections, $heading, $buffer, 1);

        return $sections;
    }

    private function extractPptx(string $absolutePath): array
    {
        $zip = new ZipArchive;

        if ($zip->open($absolutePath) !== true) {
            return [];
        }

        try {
            $slides = [];

            for ($index = 0; $index < $zip->numFiles; $index++) {
                $name = $zip->getNameIndex($index);

                if (is_string($name) && preg_match('#^ppt/slides/slide(\d+)\.xml$#', $name, $match)) {
                    $slides[(int) $match[1]] = $name;
                }
            }

            ksort($slides);
            $sections = [];

            foreach ($slides as $number => $entry) {
                $xml = $zip->getFromName($entry);

                if ($xml === false) {
                    continue;
                }

                $dom = $this->loadXml($xml);

                if ($dom === null) {
                    continue;
                }

                $xpath = new DOMXPath($dom);
                $xpath->registerNamespace('a', self::DRAWING_NS);
                $paragraphs = $xpath->query('//a:p');

                if ($paragraphs === false) {
                    continue;
                }

                $lines = [];

                foreach ($paragraphs as $paragraph) {
                    if (! $paragraph instanceof DOMElement) {
                        continue;
                    }

                    $line = '';
                    $nodes = $xpath->query('.//a:t | .//a:br', $paragraph);

                    if ($nodes !== false) {
                        foreach ($nodes as $node) {
                            $line .= $node->localName === 'br' ? "\n" : $node->textContent;
                        }
                    }

                    $line = trim(preg_replace('/[ \t]+/', ' ', $line) ?? $line);

                    if ($line !== '') {
                        $lines[] = $line;
                    }
                }

                $content = $this->cleanText(implode("\n", $lines));

                if ($content === '') {
                    continue;
                }

                $sections[] = [
                    'heading' => null,
                    'content' => $content,
                    'page_start' => $number,
                    'page_end' => $number,
                ];
            }

            return $sections;
        } finally {
            $zip->close();
        }
    }

    private function readZipEntry(string $absolutePath, string $entry): ?string
    {
        $zip = new ZipArchive;

        if ($zip->open($absolutePath) !== true) {
            return null;
        }

        try {
            $contents = $zip->getFromName($entry);

            return $contents === false ? null : $contents;
        } finally {
            $zip->close();
        }
    }

    private function loadXml(string $xml): ?DOMDocument
    {
        $previous = libxml_use_internal_errors(true);

        try {
            $dom = new DOMDocument;

            return $dom->loadXML($xml, LIBXML_NONET | LIBXML_COMPACT) ? $dom : null;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private function wordParagraphStyle(DOMXPath $xpath, DOMElement $paragraph): ?string
    {
        $nodes = $xpath->query('w:pPr/w:pStyle/@w:val', $paragraph);

        if ($nodes === false || $nodes->length === 0) {
            return null;
        }

        return trim((string) $nodes->item(0)?->nodeValue);
    }

    private function isWordHeading(?string $style): bool
    {
        if ($style === null || $style === '') {
            return false;
        }

        $normalized = strtolower(str_replace([' ', '-', '_'], '', $style));

        return $normalized === 'title' || str_starts_with($normalized, 'heading');
    }

    private function wordParagraphText(DOMXPath $xpath, DOMElement $paragraph): string
    {
        $nodes = $xpath->query('.//w:t | .//w:tab | .//w:br', $paragraph);

        if ($nodes === false) {
            return '';
        }

        $text = '';

        foreach ($nodes as $node) {
            $text .= match ($node->localName) {
                'tab' => ' ',
                'br' => "\n",
                default => $node->textContent,
            };
        }

        return trim(preg_replace('/[ \t]+/', ' ', $text) ?? $text);
    }

    private function flushSection(
        array &$sections,
        ?string &$heading,
        array &$buffer,
        int $pageStart,
        ?int $pageEnd = null,
        string $separator = "\n\n",
    ): void {
        $content = $this->cleanText(implode($separator, $buffer));

        if ($content !== '') {
            $sections[] = [
                'heading' => $heading,
                'content' => $content,
                'page_start' => $pageStart,
                'page_end' => $pageEnd ?? $pageStart,
            ];
        }

        $buffer = [];
    }

    private function cleanText(string $text): string
    {
        $text = str_replace(["\r\n", "\r", "\xC2\xA0"], ["\n", "\n", ' '], $text);
        $text = preg_replace('/[ \t]+/', ' ', $text) ?? $text;
        $text = preg_replace('/\n{3,}/', "\n\n", $text) ?? $text;

        return trim($text);
    }
}
