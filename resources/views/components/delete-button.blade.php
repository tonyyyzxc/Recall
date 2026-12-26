@props(['action', 'title', 'message', 'label' => 'Delete'])

<button
    type="button"
    {{ $attributes->class(['rc-btn', 'rc-btn-danger', 'rc-btn-sm']) }}
    data-confirm-delete
    data-confirm-action="{{ $action }}"
    data-confirm-title="{{ $title }}"
    data-confirm-message="{{ $message }}"
>
    {{ $label }}
</button>
