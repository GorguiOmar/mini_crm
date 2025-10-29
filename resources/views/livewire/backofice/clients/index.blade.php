<div class="container-fluid">

    @include('livewire.backofice.clients.modal.store')
    @include('livewire.backofice.clients.modal.delete')

    <!-- start page title -->
    @include('backoffice.includes.parts.breadcrumb', ['page_name' => "liste des clients"])
    <!-- end page title -->

    <div class="row">

        <!--end col-->
        <div class="col-xxl-12">
            <div class="card" id="contactList">
                <div class="card-header">
                    <div class="row g-3">
                        <div class="col-md-7 d-flex justify-content-start">
                            <div style="margin-right: 5px">
                                <button class="btn btn-info add-btn" data-bs-toggle="modal" data-bs-target="#addClient"><i class="ri-add-fill me-1 align-bottom"></i> Nouveau client</button>
                            </div>
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Search for contact...">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                        </div>

                        <div class="col-md-auto ms-auto">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-muted">Sort by: </span>
                                <select class="form-control mb-0" data-choices data-choices-search-false id="choices-single-default">
                                    <option value="Type"></option>
                                    <option value="company">Company</option>
                                    <option value="Lead">Lead</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        <div class="table-responsive table-card mb-3">
                            <table class="table table-nowrap mb-0" id="customerTable"  style="min-height: 50vh">
                                <thead class="table-light" >
                                <tr>

                                    <th scope="col">Reference</th>
                                    <th  scope="col">Nom</th>
                                    <th  scope="col">Type</th>
                                    <th scope="col">Contacts</th>
                                    <th scope="col">Creation</th>
                                    <th scope="col">Action</th>
                                </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    @foreach($clients as $client)
                                        <tr>
                                            <td>
                                                {{$client->reference ?? "introuvable"}}
                                            </td>
                                            <td>
                                                {{$client->name}}
                                            </td>
                                            <td>
                                                {{$client->type}}
                                            </td>
                                            <td>
                                                {{$client->ccphone}}  {{$client->phone}} <br> {{$client->email}}
                                            </td>
                                            <td>
                                                {{$client->created_at}}
                                            </td>

                                            <td>
                                                <ul class="list-inline hstack gap-2 mb-0">
                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="Appeler">
                                                        <a href="tel:{{$client->ccphone.$client->phone}}" class="text-muted d-inline-block">
                                                            <i class="ri-phone-line fs-16"></i>
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="Envoyez Email">
                                                        <a href="mailto:{{$client->email}}" class="text-muted d-inline-block">
                                                            <i class="ri-question-answer-line fs-16"></i>
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <div class="dropdown">
                                                            <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="ri-more-fill align-middle"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li><a class="dropdown-item edit-item-btn"  data-bs-toggle="modal" data-bs-target="#addClient" wire:click.prevent="choose('{{$client->reference}}')"><i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Modifier</a></li>
                                                                <li><a class="dropdown-item remove-item-btn" data-bs-toggle="modal" data-bs-target="#deleteClient" wire:click.prevent="choose('{{$client->reference}}')" ><i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Supprimer</a></li>
                                                            </ul>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="noresult" style="display: none">
                                <div class="text-center">
                                    <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#121331,secondary:#08a88a" style="width:75px;height:75px"></lord-icon>
                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                    <p class="text-muted mb-0">We've searched more than 150+ contacts We did not find any contacts for you search.</p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <div class="pagination-wrap hstack gap-2">
                                <a class="page-item pagination-prev disabled" href="#">
                                    Previous
                                </a>
                                <ul class="pagination listjs-pagination mb-0"></ul>
                                <a class="page-item pagination-next" href="#">
                                    Next
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <!--end card-->
        </div>
        <!--end col-->
        <div class="col-xxl-3" hidden="">
            <div class="card" id="contact-view-detail">
                <div class="card-body text-center">
                    <div class="position-relative d-inline-block">
                        <img src="assets/images/users/avatar-10.jpg" alt="" class="avatar-lg rounded-circle img-thumbnail shadow">
                        <span class="contact-active position-absolute rounded-circle bg-success"><span class="visually-hidden"></span>
                    </div>
                    <h5 class="mt-4 mb-1">Tonya Noble</h5>
                    <p class="text-muted">Nesta Technologies</p>

                    <ul class="list-inline mb-0">
                        <li class="list-inline-item avatar-xs">
                            <a href="javascript:void(0);" class="avatar-title bg-success-subtle text-success fs-15 rounded">
                                <i class="ri-phone-line"></i>
                            </a>
                        </li>
                        <li class="list-inline-item avatar-xs">
                            <a href="javascript:void(0);" class="avatar-title bg-danger-subtle text-danger fs-15 rounded">
                                <i class="ri-mail-line"></i>
                            </a>
                        </li>
                        <li class="list-inline-item avatar-xs">
                            <a href="javascript:void(0);" class="avatar-title bg-warning-subtle text-warning fs-15 rounded">
                                <i class="ri-question-answer-line"></i>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <h6 class="text-muted text-uppercase fw-semibold mb-3">Personal Information</h6>
                    <p class="text-muted mb-4">Hello, I'm Tonya Noble, The most effective objective is one that is tailored to the job you are applying for. It states what kind of career you are seeking, and what skills and experiences.</p>
                    <div class="table-responsive table-card">
                        <table class="table table-borderless mb-0">
                            <tbody>
                            <tr>
                                <td class="fw-medium" scope="row">Designation</td>
                                <td>Lead Designer / Developer</td>
                            </tr>
                            <tr>
                                <td class="fw-medium" scope="row">Email ID</td>
                                <td>tonyanoble@velzon.com</td>
                            </tr>
                            <tr>
                                <td class="fw-medium" scope="row">Phone No</td>
                                <td>414-453-5725</td>
                            </tr>
                            <tr>
                                <td class="fw-medium" scope="row">Lead Score</td>
                                <td>154</td>
                            </tr>
                            <tr>
                                <td class="fw-medium" scope="row">Tags</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary">Lead</span>
                                    <span class="badge bg-primary-subtle text-primary">Partner</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-medium" scope="row">Last Contacted</td>
                                <td>15 Dec, 2021 <small class="text-muted">08:58AM</small></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!--end card-->
        </div>
        <!--end col-->
    </div>
    <!--end row-->

</div>
