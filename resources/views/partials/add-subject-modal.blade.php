@php
    $autoOpen = $autoOpen ?? (old('_form') === 'add-subject');
@endphp
<div class="rc-modal" data-modal="add-subject" @if ($autoOpen) data-auto-open="true" @endif hidden>
    <div class="rc-modal-backdrop" data-modal-close></div>
    <div class="rc-modal-card" role="dialog" aria-modal="true" aria-labelledby="add-subject-title">
        <div class="rc-modal-head">
            <div>
                <h2 id="add-subject-title" class="rc-h2">Add subject</h2>
                <p class="rc-muted rc-small">Give your course a clear name.</p>
            </div>
            <button type="button" class="rc-icon-btn" data-modal-close aria-label="Close">
                <x-icon name="x" />
            </button>
        </div>
        <form method="POST" action="{{ route('subjects.store') }}" class="rc-form">
            @csrf
            <input type="hidden" name="_form" value="add-subject">
            @if (old('_form') === 'add-subject' && $errors->any())
                <div class="rc-alert rc-alert-error" role="alert">
                    @foreach ($errors->all() as $message)
                        <p>{{ $message }}</p>
                    @endforeach
                </div>
            @endif
            <div class="rc-field">
                <label class="rc-label" for="subject-name">Subject name</label>
                <input class="rc-input" id="subject-name" name="name" type="text" maxlength="100" required placeholder="e.g. Biology 101" value="{{ old('_form') === 'add-subject' ? old('name') : '' }}">
            </div>
            <div class="rc-modal-actions">
                <button type="button" class="rc-btn rc-btn-ghost" data-modal-close>Cancel</button>
                <button type="submit" class="rc-btn rc-btn-primary">Add subject</button>
            </div>
        </form>
    </div>
</div>
