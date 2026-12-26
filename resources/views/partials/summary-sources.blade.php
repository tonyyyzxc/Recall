@foreach (($sources ?? []) as $source)
    <span class="rc-cite">{{ \App\Services\NoteRetriever::citationLabel($source['note'] ?? null, $source['page_start'] ?? null, $source['page_end'] ?? null) }}</span>
@endforeach
