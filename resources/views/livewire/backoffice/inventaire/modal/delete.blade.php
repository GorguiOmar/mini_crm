<div wire:ignore.self class="modal fade zoomIn" id="deleteItem" tabindex="-1" aria-hidden="true">
    <div class="modal-body p-5 text-center">
        @if($choosed_item)
            <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
            <div class="mt-4 text-center">
                <h4 class="fs-semibold">
                    Êtes-vous sûr de vouloir supprimer l'article <strong class="text-danger">{{ $choosed_item->name }}</strong> ?
                </h4>
                <p class="text-muted fs-14 mb-4 pt-1">
                    La suppression de cet article retirera toutes ses informations de la base de données.
                </p>
                <div class="hstack gap-2 justify-content-center remove">
                    <button class="btn btn-link link-success fw-medium text-decoration-none shadow-none" data-bs-dismiss="modal" wire:click.prevent="clear">
                        <i class="ri-close-line me-1 align-middle"></i> Annuler
                    </button>
                    <button class="btn btn-danger" wire:click.prevent="destroy()" data-bs-dismiss="modal" id="delete-record">
                        Oui, supprimer
                    </button>
                </div>
            </div>
        @endif
    </div>

</div>
