@props(['group', 'action', 'title', 'titleOne', 'message', 'messageOne'])

<div class="rc-bulk-bar" data-bulk-bar="{{ $group }}">
    <label class="rc-bulk-select">
        <input type="checkbox" class="rc-checkbox" data-select-all="{{ $group }}">
        <span>Select all</span>
    </label>
    <span class="rc-bulk-count" data-bulk-count="{{ $group }}" aria-live="polite">0 selected</span>
    <button
        type="button"
        class="rc-btn rc-btn-danger rc-btn-sm"
        data-confirm-delete
        data-bulk-delete="{{ $group }}"
        data-confirm-bulk-group="{{ $group }}"
        data-confirm-action="{{ $action }}"
        data-confirm-title="{{ $title }}"
        data-confirm-title-one="{{ $titleOne }}"
        data-confirm-message="{{ $message }}"
        data-confirm-message-one="{{ $messageOne }}"
        disabled
    >Delete selected</button>
</div>
