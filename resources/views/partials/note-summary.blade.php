@php
    $summaryData = is_array($note->summary) ? $note->summary : [];
    $isStructured = ($summaryData['version'] ?? null) === 2;
    $hasStructured = $isStructured && (
        filled($summaryData['overview']['text'] ?? null)
        || ! empty($summaryData['blocks'])
        || ! empty($summaryData['key_terms'])
    );
    $legacyClaims = $isStructured ? [] : array_values(array_filter(
        $summaryData,
        fn ($claim) => is_array($claim) && filled($claim['text'] ?? null),
    ));
@endphp

@if ($hasStructured || $legacyClaims !== [])
    <div class="rc-note-summary" aria-labelledby="note-summary-title">
        <div class="rc-section-head">
            <div>
                <h2 id="note-summary-title" class="rc-h2">AI summary</h2>
                <p class="rc-muted rc-small">Auto-generated from this note. Citations show where each point comes from.</p>
            </div>
        </div>

        @if ($hasStructured)
            <div class="rc-summary">
                @if (filled($summaryData['overview']['text'] ?? null))
                    <p class="rc-summary-overview">
                        {{ $summaryData['overview']['text'] }}
                        @include('partials.summary-sources', ['sources' => $summaryData['overview']['sources'] ?? []])
                    </p>
                @endif

                @foreach (($summaryData['blocks'] ?? []) as $block)
                    @if (($block['type'] ?? null) === 'heading')
                        <h3 class="rc-summary-heading">{{ $block['text'] ?? '' }}</h3>
                    @elseif (($block['type'] ?? null) === 'paragraph')
                        <p class="rc-summary-paragraph">
                            {{ $block['text'] ?? '' }}
                            @include('partials.summary-sources', ['sources' => $block['sources'] ?? []])
                        </p>
                    @elseif (($block['type'] ?? null) === 'list')
                        @php $ordered = ! empty($block['ordered']); @endphp
                        <{{ $ordered ? 'ol' : 'ul' }} class="rc-summary-list{{ $ordered ? ' rc-summary-list-ordered' : '' }}">
                            @foreach (($block['items'] ?? []) as $item)
                                <li>
                                    {{ $item['text'] ?? '' }}
                                    @include('partials.summary-sources', ['sources' => $item['sources'] ?? []])
                                </li>
                            @endforeach
                        </{{ $ordered ? 'ol' : 'ul' }}>
                    @elseif (($block['type'] ?? null) === 'table')
                        <div class="rc-summary-table-wrap">
                            <div class="rc-table-scroll" role="region" aria-label="Study notes table" tabindex="0">
                                <table class="rc-summary-table">
                                    <thead>
                                        <tr>
                                            @foreach (($block['headers'] ?? []) as $header)
                                                <th scope="col">{{ $header }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach (($block['rows'] ?? []) as $row)
                                            <tr>
                                                @foreach (($row['cells'] ?? []) as $cell)
                                                    <td>{{ $cell }}</td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @if (! empty($block['sources']))
                                <div class="rc-summary-table-sources">
                                    @include('partials.summary-sources', ['sources' => $block['sources']])
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach

                @if (! empty($summaryData['key_terms']))
                    <div class="rc-summary-terms-wrap">
                        <h3 class="rc-summary-heading">Key terms</h3>
                        <dl class="rc-summary-terms">
                            @foreach (($summaryData['key_terms'] ?? []) as $term)
                                <div class="rc-summary-term">
                                    <dt>{{ $term['term'] ?? '' }}</dt>
                                    <dd>
                                        {{ $term['definition'] ?? '' }}
                                        @include('partials.summary-sources', ['sources' => $term['sources'] ?? []])
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                @endif
            </div>
        @else
            <ul class="rc-claims">
                @foreach ($legacyClaims as $claim)
                    <li class="rc-claim">
                        <p>{{ $claim['text'] }}</p>
                        <span class="rc-cite">{{ $claim['note'] ?? $note->original_name }} · {{ \App\Services\NoteRetriever::pageRangeLabel($claim['page_start'] ?? null, $claim['page_end'] ?? null) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
