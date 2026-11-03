{{-- One delete confirmation for all admin lists. The button supplies the URL, name and warning text. --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 20px;">
            <form method="POST" action="">
                @csrf
                @method('DELETE')

                <div class="modal-body p-4 text-center">
                    <div class="display-4 mb-2">🗑️</div>
                    <h2 class="h5" id="deleteModalTitle">Delete <span data-delete-name>this item</span>?</h2>
                    <p class="text-muted mb-0" data-delete-text>This cannot be undone.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-4 pt-0 gap-2">
                    <button type="button" class="btn btn-kss-outline" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Yes, delete</button>
                </div>
            </form>
        </div>
    </div>
</div>