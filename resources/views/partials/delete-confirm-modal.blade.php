<div class="rc-modal" data-modal="confirm-delete" hidden>
    <div class="rc-modal-backdrop" data-modal-close></div>
    <div class="rc-modal-card" role="dialog" aria-modal="true" aria-labelledby="confirm-delete-title" aria-describedby="confirm-delete-message">
        <div class="rc-modal-head">
            <div>
                <h2 id="confirm-delete-title" class="rc-h2" data-confirm-title>Delete this item?</h2>
                <p id="confirm-delete-message" class="rc-muted rc-small" data-confirm-message>This cannot be undone.</p>
            </div>
            <button type="button" class="rc-icon-btn" data-modal-close aria-label="Close">
                <x-icon name="x" />
            </button>
        </div>
        <form method="POST" data-confirm-form>
            @csrf
            @method('DELETE')
            <div data-confirm-fields></div>
            <div class="rc-modal-actions">
                <button type="button" class="rc-btn rc-btn-ghost" data-modal-close>Cancel</button>
                <button type="submit" class="rc-btn rc-btn-danger">Delete</button>
            </div>
        </form>
    </div>
</div>
