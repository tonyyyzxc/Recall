@props(['name'])

@if ($name === 'bolt')
    <svg {{ $attributes->merge(['class' => 'rc-icon']) }} viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M13 2 3 14h7l-1 8 10-12h-7l1-8Z" />
    </svg>
@else
    <svg {{ $attributes->merge(['class' => 'rc-icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        @switch($name)
            @case('dashboard')
                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                <rect x="3" y="14" width="7" height="7" rx="1.5" />
                <rect x="14" y="14" width="7" height="7" rx="1.5" />
                @break
            @case('book')
                <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5v-15Z" />
                <path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H20v3H6.5A2.5 2.5 0 0 1 4 20.5Z" />
                @break
            @case('quiz')
                <rect x="5" y="4" width="14" height="17" rx="2" />
                <path d="M9 4V3h6v1" />
                <path d="m9 12 1.5 1.5L13 11" />
                <path d="M15 12h2M9 17h8" />
                @break
            @case('progress')
                <path d="M5 20v-6M12 20V6M19 20v-9" />
                <path d="M3 20h18" />
                @break
            @case('sparkles')
                <path d="m12 3 1.9 4.6L18.5 9.5l-4.6 1.9L12 16l-1.9-4.6L5.5 9.5l4.6-1.9L12 3Z" />
                <path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z" />
                @break
            @case('send')
                <path d="M22 2 11 13" />
                <path d="M22 2 15 22l-4-9-9-4 20-7Z" />
                @break
            @case('plus')
                <path d="M12 5v14M5 12h14" />
                @break
            @case('upload')
                <path d="M12 16V4" />
                <path d="m7 9 5-5 5 5" />
                <path d="M4 16v3a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3" />
                @break
            @case('arrow-right')
                <path d="M5 12h14" />
                <path d="m13 6 6 6-6 6" />
                @break
            @case('chevron-right')
                <path d="m9 6 6 6-6 6" />
                @break
            @case('sun')
                <circle cx="12" cy="12" r="4" />
                <path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4" />
                @break
            @case('moon')
                <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                @break
            @case('logout')
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <path d="m16 17 5-5-5-5" />
                <path d="M21 12H9" />
                @break
            @case('x')
                <path d="M18 6 6 18M6 6l12 12" />
                @break
            @case('file')
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                <path d="M14 2v6h6" />
                @break
            @case('check')
                <path d="m5 12 4.5 4.5L19 7" />
                @break
            @case('alert')
                <path d="M12 9v4m0 4h.01" />
                <path d="M10.3 3.9 2.4 17.5A2 2 0 0 0 4.1 20.5h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" />
                @break
            @case('clock')
                <circle cx="12" cy="12" r="9" />
                <path d="M12 7v5l3 2" />
                @break
            @case('chat')
                <path d="M21 12a8 8 0 0 1-8 8H4l2.2-2.9A8 8 0 1 1 21 12Z" />
                @break
            @case('target')
                <circle cx="12" cy="12" r="9" />
                <circle cx="12" cy="12" r="5" />
                <circle cx="12" cy="12" r="1" />
                @break
            @case('edit')
                <path d="M12 20h9" />
                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                @break
            @default
        @endswitch
    </svg>
@endif
