@extends('layout.master')
@section('title', 'Traitement document')
@section('css')
    <!--font-awesome-css-->
    <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome/css/all.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/select/select2.min.css')}}">

      <link rel="stylesheet" href="{{ asset('assets/js/nestable2/jquery.nestable.min.css') }}">
      <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/datatable/jquery.dataTables.min.css')}}">


@endsection

@section('main-content')

  <!-- Page Content -->
  <div class="container-fluid">
    
    <!-- Breadcrumb start -->
    <div class="row m-1">
        <div class="col-12 ">
            <h4 class="main-title">Archives</h4>
            <ul class="app-line-breadcrumbs mb-3">
                <li class="">
                    <a href="#" class="f-s-14 f-w-500">
                  <span>
                    <i class="ph-duotone  ph-table f-s-16"></i>  Documents
                  </span>
                    </a>
                </li>
                <li class="active">
                    <a href="#" class="f-s-14 f-w-500">archivés</a>
                </li>
            </ul>
        </div>
    </div>
    <!-- Breadcrumb end -->

    <!-- Advance Table start -->
    <div class="row advance-table-section">
        <!-- Projects Table start -->
        <div class="col-12">
            <div class="card">
                <div class="card-body ps-0 pe-0">
                    <div class="table-responsive app-scroll app-datatable-default project-table">
                        <table id="projectTable" class="display table-bottom-border app-data-table table-box-hover">
                            <thead>
                            <tr>
                                <th>
                                    <label class="check-box">
                                        <input type="checkbox" id="select-all">
                                        <span class="checkmark outline-secondary ms-2"></span>
                                    </label>
                                </th>
                                <th>Libellé document</th>
                                <th>Type de document</th>
                                <th>Dossier</th>
                                <th>Rayons</th>
                                <th>Boîte</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                                @foreach($archives as $key => $value)
                                    <tr>
                                        <td>
                                            <label class="check-box">
                                                <input type="checkbox">
                                                <span class="checkmark outline-secondary ms-2"></span>
                                            </label>
                                        </td>
                                        <td class="text-dark f-w-500">{{$value->r_libelle}}</td>
                                        <td>
                                            <span class="badge bg-primary">{{$value->documentType->r_libelle}}</span>
                                        </td>
                                        <td>{{$value->dossier->r_nom}}</td>
                                        <td>{{$value->emplacement->r_nom}}</td>
                                        <td>{{$value->conteneur->r_nom}}</td>
                                        <td class="d-flex">
                                            <div class="dropdown folder-dropdown">
                                                <a class="" role="button" data-bs-toggle="dropdown"
                                                   aria-expanded="true">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item view-item-btn"
                                                           href=""><i
                                                                class="ti ti-file-export text-primary me-2"></i>
                                                            view</a></li>
                                                    <li><a class="dropdown-item edit-folder-name"
                                                           href="" data-bs-toggle="modal"
                                                           role="button"><i
                                                                class="ti ti-edit text-success me-2"></i>
                                                            Rename</a></li>
                                                    <li><a class="dropdown-item delete-btn" href=""
                                                           data-bs-toggle="modal" role="button"><i
                                                                class="ti ti-trash text-danger me-2"></i>
                                                            Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="starreddiv favBtn ms-3">
                                                <i class="ph-bold  ph-star text-warning f-s-18 star-icon"></i>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach                            
                        </table>
                    </div>

                </div>
            </div>
        </div>
        <!-- Projects Table end -->

        <!-- delete-modal start  -->
        <div class="modal fade" id="apiDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <img src="{{asset('assets/images/icons/delete-icon.png')}}" alt="" class="img-fluid">
                        <div class="text-center">
                            <h4 class="text-danger f-w-600">Are You Sure?</h4>
                            <p class="text-secondary f-s-16">You won't be able to revert this!</p>
                        </div>

                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="confirmDelete">Yes,Delet it</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- delete-modal-end-->

        <!-- edit modal-1 start -->
        <div class="modal fade" id="editCardModal" tabindex="-1" aria-labelledby="editCardModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h1 class="modal-title fs-5 text-white" id="editCardModalLabel">Edit Advance Table</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="app-form">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input type="text" class="form-control" placeholder="Performance Issue">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Leader</label>
                                        <input type="text" class="form-control" placeholder="Michelle House">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label  class="form-label">Client</label>
                                        <input type="text" class="form-control" placeholder="james">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-select">
                                            <option selected="">Select Status</option>
                                            <option value="open">open</option>
                                            <option value="inprogress">inprogress</option>
                                            <option value="closed">closed</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Start Date</label>
                                        <input type="date" class="form-control" name="trip-start">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">End Date</label>
                                        <input type="date" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-light-primary"  data-bs-dismiss="modal">Save changes</button>
                    </div>

                </div>
            </div>
        </div>
        <!-- edit model end  -->

        <!-- edit modal-2 start -->
        <div class="modal fade" id="editCard2Modal" tabindex="-1" aria-labelledby="editCard2ModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h1 class="modal-title fs-5 text-white" id="editCard2ModalLabel">Edit Advance Table</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="ticket-form">
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Employee Name</label>
                                        <input type="text" class="form-control" placeholder="Performance Issue">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Position</label>
                                        <input type="text" class="form-control" placeholder="Michelle House">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label  class="form-label">Email</label>
                                        <input type="text" class="form-control" placeholder="alison@gmail.com">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-select">
                                            <option selected="">Select Status</option>
                                            <option value="open">open</option>
                                            <option value="inprogress">inprogress</option>
                                            <option value="closed">closed</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">salary</label>
                                        <input type="text" class="form-control" placeholder="$2000">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">End Date</label>
                                        <input type="date" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-light-primary"  data-bs-dismiss="modal">Save changes</button>
                    </div>

                </div>
            </div>
        </div>
        <!-- edit model end  -->

    </div>
    <!-- Advance Table end -->

  </div>

  <!-- END Page Content -->
@endsection


@section('script')

    <!-- select2 -->
    <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>


    <!--js-->
    <script src="{{asset('assets/js/select.js')}}"></script>

    <script src="{{ asset('js/jsscript.js') }}" ></script>
    <script src="{{ asset('js/jsscript_selct2.js') }}" ></script>

<!-- script js -->
<script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>

<script src="{{asset('assets/js/advance_table.js')}}"></script>

@endsection
