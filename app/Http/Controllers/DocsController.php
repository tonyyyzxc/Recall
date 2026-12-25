<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\View\View;

class DocsController extends Controller
{
    public function index(): View
    {
        $pages = [
            'overview' => 'Overview',
            'architecture' => 'Architecture',
            'roadmap' => 'Roadmap',
            'decisions' => 'Decisions',
            'workflow' => 'Workflow',
        ];

        $linkMap = [];

        foreach (array_keys($pages) as $file) {
            $linkMap['href="'.$file.'.md"'] = 'href="#'.$file.'"';
        }

        $sections = [];

        foreach ($pages as $file => $title) {
            $path = base_path("docs/{$file}.md");
            $markdown = is_file($path) ? (string) file_get_contents($path) : '';
            $markdown = preg_replace('/^# .*\R+/', '', $markdown, 1) ?? $markdown;

            $html = Str::markdown($markdown, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]);

            $html = preg_replace_callback(
                '/<(\/?)h([23])(\b[^>]*)>/',
                fn (array $match): string => '<'.$match[1].'h'.((int) $match[2] + 1).$match[3].'>',
                $html,
            ) ?? $html;

            $html = str_replace(
                ['<table>', '</table>'],
                ['<div class="docs-table-wrap"><table>', '</table></div>'],
                strtr($html, $linkMap),
            );

            $sections[] = [
                'id' => $file,
                'title' => $title,
                'html' => $html,
            ];
        }

        return view('docs', ['sections' => $sections]);
    }
}
