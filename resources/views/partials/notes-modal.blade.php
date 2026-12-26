@php
    $notesAuto = $autoOpen ?? (old('_form') === 'add-notes');
    $oldTopics = array_map('intval', (array) old('topic_ids', []));
    $topicOptions = $topicOptions ?? $subject->topics()->orderBy('name')->get();
@endphp
<div class="rc-modal" data-modal="add-notes" @if ($notesAuto) data-auto-open="true" @endif hidden>
    <div class="rc-modal-backdrop" data-modal-close></div>
    <div class="rc-modal-card" role="dialog" aria-modal="true" aria-labelledby="add-notes-title">
        <div class="rc-modal-head">
            <div>
                <h2 id="add-notes-title" class="rc-h2">Add notes</h2>
                <p class="rc-muted rc-small">Upload files for {{ $subject->name }}. With AI enabled, Recall summarizes each note and suggests topics.</p>
            </div>
            <button type="button" class="rc-icon-btn" data-modal-close aria-label="Close">
                <x-icon name="x" />
            </button>
        </div>
        <form method="POST" action="{{ route('notes.store', $subject) }}" enctype="multipart/form-data" class="rc-form" data-notes-form>
            @csrf
            <input type="hidden" name="_form" value="add-notes">
            @if (old('_form') === 'add-notes' && $errors->any())
                <div class="rc-alert rc-alert-error" role="alert">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif

            <div class="rc-dropzone" data-dropzone>
                <input id="note-files" class="rc-sr-only" type="file" name="files[]" multiple accept=".pdf,.pptx,.docx,.txt,.md" data-notes-files>
                <label for="note-files" class="rc-dropzone-label">
                    <span class="rc-dropzone-icon"><x-icon name="upload" /></span>
                    <span class="rc-dropzone-title">Drop files here or <span class="rc-link">browse</span></span>
                    <span class="rc-muted rc-small">PDF, PPTX, DOCX, TXT, MD · up to 20 files · 50 MB each</span>
                </label>
            </div>

            <div class="rc-file-error" data-file-error role="alert" hidden></div>
            <ul class="rc-file-list" data-file-list></ul>

            @if ($topicOptions->isNotEmpty())
                <fieldset class="rc-fieldset">
                    <legend class="rc-label">Topics covered (optional)</legend>
                    <div class="rc-check-grid">
                        @foreach ($topicOptions as $topicOption)
                            <label class="rc-check">
                                <input type="checkbox" name="topic_ids[]" value="{{ $topicOption->id }}" @checked(in_array($topicOption->id, $oldTopics))>
                                <span>{{ $topicOption->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endif

            <div class="rc-modal-actions">
                <button type="button" class="rc-btn rc-btn-ghost" data-modal-close>Cancel</button>
                <button type="submit" class="rc-btn rc-btn-primary">Upload notes</button>
            </div>
        </form>
    </div>
</div>
