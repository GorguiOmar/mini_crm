<div wire:ignore.self class="modal fade" id="addClient" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-info-subtle p-3">
                <h5 class="modal-title" id="exampleModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" wire:click.prevent="clear" aria-label="Close" id="close-modal"></button>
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

                            <div class="col-lg-5">
                                <div>
                                    <label for="type" class="form-label">Type</label>
                                    <select class="form-select form-control" required wire:model="type" id="type">
                                        <option></option>

                                        <option value="company">Entreprise</option>
                                        <option value="particular">Particulier</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div>
                                    <label for="name" class="form-label">Nom</label>
                                    <input type="text" id="name" wire:model="name" required class="form-control" placeholder="Entrer votre nom" required />
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div>
                                    <label for="email" class="form-label">Email</label>
                                    <input type="text" id="email" wire:model="email"  class="form-control" placeholder="Entrer votre enail" required />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <label for="ccphone" class="form-label">Indicatif</label>
                                <select class="form-select form-control" wire:model="ccphone" id="ccphone">
                                    <option value="+221">SN +221</option>
                                    <option value="+33">FR +33</option>
                                </select>
                            </div>
                            <div class="col-lg-8">
                                <label for="phone" class="form-label">Telephone</label>
                                <input type="text" id="phone" wire:model="phone" class="form-control" placeholder="Entrer votre telephone" required />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal" wire:click.prevent="clear">Annuler</button>
                            <button type="submit" class="btn btn-success" id="add-btn">Enregistrer</button>
                        </div>
                    </div>
                @endif

            </form>
        </div>
    </div>
</div>
