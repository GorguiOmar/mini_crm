<div class="container-fluid">
    @include('livewire.backoffice.inventaire.modal.store')
    @include('livewire.backoffice.inventaire.modal.delete')

    <!-- start page title -->
    @include('backoffice.includes.parts.breadcrumb', ['page_name' => "Liste des articles en inventaire"])
    <!-- end page title -->

    <div class="row">
        <div class="col-xxl-12">
            <div class="card" id="inventoryList">
                <div class="card-header">
                    <div class="row g-3">
                        <div class="col-md-7 d-flex justify-content-start">
                            <div style="margin-right: 5px">
                                <button class="btn btn-info add-btn" data-bs-toggle="modal" data-bs-target="#addItem">
                                    <i class="ri-add-fill me-1 align-bottom"></i> Nouveau produit
                                </button>
                            </div>
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Rechercher un produit...">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>
                        <div class="col-md-auto ms-auto">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted">Trier par : </span>
                                <select class="form-control mb-0" data-choices data-choices-search-false id="choices-single-default">
                                    <option value="name">Nom</option>
                                    <option value="type">Type</option>
                                    <option value="stock">Stock</option>
                                    <option value="price">Prix</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div>
                        <div class="table-responsive table-card mb-3">
                            <table class="table table-nowrap mb-0" id="inventoryTable" style="min-height: 50vh">
                                <thead class="table-light">
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Type</th>
                                    <th scope="col">Prix (FCFA)</th>
                                    <th scope="col">Stock</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Actions</th>
                                </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                @forelse($items as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->type }}</td>
                                        <td>{{ number_format($item->price, 2) }} FCFA</td>
                                        <td>{{ $item->stock }}</td>
                                        <td>
                                            @if($item->image)
                                                <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="avatar-xs rounded">
                                            @else
                                                <img src="https://via.placeholder.com/30" alt="Image par défaut" class="avatar-xs rounded">
                                            @endif
                                        </td>
                                        <td>
                                            <ul class="list-inline hstack gap-2 mb-0">
                                                <li class="list-inline-item">
                                                    <div class="dropdown">
                                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="ri-more-fill align-middle"></i>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            <li>
                                                                <a class="dropdown-item edit-item-btn" data-bs-toggle="modal" data-bs-target="#addItem" wire:click.prevent="choose({{ $item->id }})">
                                                                    <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Modifier
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item remove-item-btn" data-bs-toggle="modal" data-bs-target="#deleteItem" wire:click.prevent="choose({{ $item->id }})">
                                                                    <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Supprimer
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Aucun article trouvé.</td>
                                    </tr>
                                @endforelse
                                </tbody>

                            </table>
                            <div class="noresult" style="display: none">
                                <div class="text-center">
                                    <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px"></lord-icon>
                                    <h5 class="mt-2">Aucun résultat trouvé</h5>
                                    <p class="text-muted mb-0">Aucun produit ne correspond à votre recherche.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Pagination statique -->
                        <div class="d-flex justify-content-end mt-3">
                            <div class="pagination-wrap hstack gap-2">
                                <a class="page-item pagination-prev disabled" href="#">Previous</a>
                                <ul class="pagination listjs-pagination mb-0">
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">...</a></li>
                                    <li class="page-item"><a class="page-link" href="#">10</a></li>
                                </ul>
                                <a class="page-item pagination-next" href="#">Next</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end card-->
        </div>
        <!--end col-->
    </div>
    <!--end row-->
</div>
