@props(['description'])

<section {{ $attributes->class('rc-danger-zone') }} aria-label="Danger zone">
    <div>
        <h2 class="rc-h2">Danger zone</h2>
        <p class="rc-muted rc-small">{{ $description }}</p>
    </div>
    <div class="rc-danger-actions">
        {{ $slot }}
    </div>
</section>
