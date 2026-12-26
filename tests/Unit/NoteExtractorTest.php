<?php

namespace Tests\Unit;

use App\Services\NoteExtractor;
use PHPUnit\Framework\TestCase;
use ZipArchive;

class NoteExtractorTest extends TestCase
{
    private array $tempFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $path) {
            if (is_file($path)) {
                unlink($path);
            }
        }

        parent::tearDown();
    }

    public function test_docx_paragraphs_and_headings_are_extracted(): void
    {
        $path = $this->makeZip('docx', [
            'word/document.xml' => <<<'XML'
<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
  <w:body>
    <w:p><w:pPr><w:pStyle w:val="Heading1"/></w:pPr><w:r><w:t>Cells</w:t></w:r></w:p>
    <w:p><w:r><w:t>Cells are the </w:t></w:r><w:r><w:t>basic unit of life.</w:t></w:r></w:p>
    <w:p><w:pPr><w:pStyle w:val="Heading2"/></w:pPr><w:r><w:t>Energy</w:t></w:r></w:p>
    <w:p><w:r><w:t>Mitochondria make ATP.</w:t></w:r></w:p>
  </w:body>
</w:document>
XML,
        ]);

        $sections = (new NoteExtractor)->extract($path, 'lesson.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');

        $this->assertCount(2, $sections);
        $this->assertSame('Cells', $sections[0]['heading']);
        $this->assertSame('Cells are the basic unit of life.', $sections[0]['content']);
        $this->assertSame(1, $sections[0]['page_start']);
        $this->assertSame('Energy', $sections[1]['heading']);
        $this->assertSame('Mitochondria make ATP.', $sections[1]['content']);
        $this->assertSame(1, $sections[1]['page_end']);
    }

    public function test_pptx_slides_are_extracted_in_numeric_order(): void
    {
        $slide = fn (string $text): string => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<p:sld xmlns:p="http://schemas.openxmlformats.org/presentationml/2006/main" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main">'
            .'<p:cSld><p:spTree><p:sp><p:txBody><a:p><a:r><a:t>'.$text.'</a:t></a:r></a:p></p:txBody></p:sp></p:spTree></p:cSld></p:sld>';

        $path = $this->makeZip('pptx', [
            'ppt/slides/slide10.xml' => $slide('Appendix'),
            'ppt/slides/slide2.xml' => $slide('Deep dive'),
            'ppt/slides/slide1.xml' => $slide('Intro'),
        ]);

        $sections = (new NoteExtractor)->extract($path, 'deck.pptx', 'application/vnd.openxmlformats-officedocument.presentationml.presentation');

        $this->assertSame([1, 2, 10], array_column($sections, 'page_start'));
        $this->assertSame(['Intro', 'Deep dive', 'Appendix'], array_column($sections, 'content'));
    }

    public function test_pdf_pages_are_extracted_with_page_numbers(): void
    {
        $path = $this->makeTempFile('pdf', $this->makePdf([
            'Cells are the basic unit of life.',
            'Mitochondria make ATP.',
        ]));

        $sections = (new NoteExtractor)->extract($path, 'reading.pdf', 'application/pdf');

        $this->assertCount(2, $sections);
        $this->assertSame(1, $sections[0]['page_start']);
        $this->assertSame(1, $sections[0]['page_end']);
        $this->assertStringContainsString('Cells are the basic unit of life.', $sections[0]['content']);
        $this->assertSame(2, $sections[1]['page_start']);
        $this->assertStringContainsString('Mitochondria make ATP.', $sections[1]['content']);
    }

    public function test_unreadable_files_return_no_sections(): void
    {
        $path = $this->makeTempFile('pdf', 'not a pdf');
        $extractor = new NoteExtractor;

        $this->assertSame([], $extractor->extract($path, 'broken.pdf', 'application/pdf'));
        $this->assertSame([], $extractor->extract($path, 'broken.bin', 'application/octet-stream'));
    }

    private function makeZip(string $extension, array $entries): string
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'recall_'.bin2hex(random_bytes(6)).'.'.$extension;
        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE));
        $this->tempFiles[] = $path;

        foreach ($entries as $name => $content) {
            $zip->addFromString($name, $content);
        }

        $zip->close();

        return $path;
    }

    private function makeTempFile(string $extension, string $content): string
    {
        $path = sys_get_temp_dir().DIRECTORY_SEPARATOR.'recall_'.bin2hex(random_bytes(6)).'.'.$extension;
        file_put_contents($path, $content);
        $this->tempFiles[] = $path;

        return $path;
    }

    private function makePdf(array $pageTexts): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];
        $kids = [];

        foreach (array_values($pageTexts) as $index => $text) {
            $pageId = 4 + ($index * 2);
            $contentId = $pageId + 1;
            $kids[] = $pageId.' 0 R';
            $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
            $stream = 'BT /F1 12 Tf 72 720 Td ('.$escaped.') Tj ET';
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 3 0 R >> >> /Contents '.$contentId.' 0 R >>';
            $objects[$contentId] = '<< /Length '.strlen($stream)." >>\nstream\n".$stream."\nendstream";
        }

        $objects[2] = '<< /Type /Pages /Kids ['.implode(' ', $kids).'] /Count '.count($pageTexts).' >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$body."\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";

        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf."trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n".$xrefOffset."\n%%EOF\n";
    }
}
