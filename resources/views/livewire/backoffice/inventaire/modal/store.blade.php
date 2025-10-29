<div wire:ignore.self class="modal fade" id="addItem" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-info-subtle p-3">
                <h5 class="modal-title" id="exampleModalLabel">Ajouter/Modifier un produit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
            </div>
            <form class="tablelist-form" autocomplete="off" wire:submit.prevent="store">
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
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-lg-6">
                                <div>
                                    <label for="type" class="form-label">Type</label>
                                    <input type="text" id="type" wire:model="type" class="form-control" placeholder="Type du produit">
                                    @error('type') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div>
                                    <label for="name" class="form-label">Nom</label>
                                    <input type="text" id="name" wire:model="name" class="form-control" placeholder="Nom du produit">
                                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div>
                                    <label for="price" class="form-label">Prix (FCFA)</label>
                                    <input type="number" id="price" wire:model="price" class="form-control" placeholder="Prix du produit" min="0" step="0.01">
                                    @error('price') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div>
                                    <label for="stock" class="form-label">Stock</label>
                                    <input type="number" id="stock" wire:model="stock" class="form-control" placeholder="Quantité en stock" min="0">
                                    @error('stock') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div>
                                    <label for="image" class="form-label">URL de l'image</label>
                                    <input type="text" id="image" wire:model="image" class="form-control" placeholder="URL de l'image (optionnel)">
                                    @error('image') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal" wire:click.prevent="clear">Annuler</button>
                            <button type="submit" class="btn btn-success" id="add-btn">
                                {{ $choosed_item ? 'Mettre à jour' : 'Enregistrer' }}
                            </button>
                        </div>
                    </div>
                @endif
            </form>

        </div>
    </div>
</div>
