@extends('layout.master')
@section('title', 'Liste des types')
@section('css')
    <!--font-awesome-css-->
    <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome/css/all.css')}}">

    <!-- Data Table css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/datatable/jquery.dataTables.min.css')}}">
@endsection

@section('main-content')

  <!-- Page Content -->
  <div class="container-fluid">
        <div class="row">
            <!-- Default Datatable start -->
            <div class="col-12">
                <div class="card ">
                    <div class="card-header">
                        <h5>types de documents</h5>
                        <a href="{{ route('type-document.create') }}" type="button" class="btn btn-primary btn-sm float-end" ><i class="fa fa-plus" ></i> Nouveau</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table id="example" class="display app-data-table default-data-table">
                                <thead>
                                <tr>
                                    <th>Libellé</th>
                                    <th>Durée de conservation</th>
                                    <th>Description</th>
                                    <th style="width: 15%;">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($types as $type)
                                        <tr>
                                            <td>{{ $type->r_libelle }}</td>
                                            <td>  {{  $type->r_duree_conservation }} an(s)</td>
                                            <td class="fw-semibold">{{ $type->r_description }}</td>

                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a type="button" class="btn btn-light-success icon-btn b-r-4 me-1" href="{{ route('type-document.edit', ['type_document' => $type->id]) }}" data-bs-toggle="tooltip" title="Edit">
                                                        <i class="fa fa-pencil-alt"></i>
                                                    </a>
                                                    <a type="button" class="btn btn-light-primary icon-btn b-r-4 me-1" href="{{ route('form-fields.index', ['type_document' => $type->id]) }}" data-bs-toggle="tooltip" title="Colonnes">
                                                       <i class="fa-solid fa-align-justify fa-fw"></i>
                                                    </a>
                                                    <a type="button" class="btn btn-light-danger icon-btn b-r-4 delete-btn" data-bs-toggle="tooltip" title="Delete">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Default Datatable end -->


        </div>
  </div>
  <!-- END Page Content -->
@endsection


@section('script')

    <!-- data table js -->
    <script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>

    <!-- js-->
    <script src="{{asset('assets/js/data_table.js')}}"></script>
@endsection
