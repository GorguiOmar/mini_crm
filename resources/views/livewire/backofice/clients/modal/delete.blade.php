
<div wire:ignore.self class="modal fade zoomIn" id="deleteClient" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" id="deleteRecord-close"  data-bs-dismiss="modal" aria-label="Close" wire:click.prevent="clear" id="btn-close"></button>
            </div>

            @if($finished)
                <div class="modal-body">
                    @include('alert')
                </div>
                <div class="modal-footer">
                    <div class="hstack gap-2 justify-content-end">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" wire:click.prevent="clear">Fermer</button>
                    </div>
                </div>
            @else
                <div class="modal-body p-5 text-center">
                    @if($choosed_client)
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#405189,secondary:#f06548" style="width:90px;height:90px"></lord-icon>
                        <div class="mt-4 text-center">
                            <h4 class="fs-semibold">Etes vous sur de vouloir supprimer le client <strong class="text-danger">{{$choosed_client->name}}</strong> ?</h4>
                            <p class="text-muted fs-14 mb-4 pt-1">Deleting your contact will remove all of your information from our database.</p>
                            <div class="hstack gap-2 justify-content-center remove">
                                <button class="btn btn-link link-success fw-medium text-decoration-none shadow-none" id="deleteRecord-close" data-bs-dismiss="modal" wire:click.prevent="clear"><i class="ri-close-line me-1 align-middle"></i> Close</button>
                                <button class="btn btn-danger" wire:click.prevent="destroy()" id="delete-record">Oui Supprime</button>
                            </div>
                        </div>
                    @endif

                </div>
            @endif

        </div>
    </div>
</div>
