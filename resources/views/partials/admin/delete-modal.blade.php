{{-- Modale commune de confirmation de suppression (ouverte par l'événement « showDeleteModal »). --}}
@props(['text' => 'Cette action est irréversible.'])
<div wire:ignore.self class="modal fade" id="deleteConfirmModal" data-reset="resetFields" tabindex="-1" aria-labelledby="deleteConfirmTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-4">
                <i class="fi fi-rr-warning text-danger fs-1" aria-hidden="true"></i>
                <h5 class="mt-3" id="deleteConfirmTitle">Supprimer ?</h5>
                <p class="text-muted small">{{ $text }}</p>
                <div class="d-flex justify-content-center gap-2 mt-4">
                    <button type="button" class="btn btn-light btn-sm w-100" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="btn btn-danger btn-sm w-100">Confirmer</button>
                </div>
            </div>
        </div>
    </div>
</div>
