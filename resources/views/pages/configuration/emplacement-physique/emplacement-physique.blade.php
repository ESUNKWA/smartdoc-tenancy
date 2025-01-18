@extends('layout.master')
@section('title', 'Emplacement physique')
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
                        <h5>Emplacements physiques</h5>
                        <a href="{{ route('emplacement.physique.create') }}" type="button" class="btn btn-primary btn-sm float-end" ><i class="fa fa-plus" ></i> Nouveau</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table id="example" class="display app-data-table default-data-table">
                                <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Type</th>
                                    <th>Localisation</th>
                                    <th style="width: 15%;">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($emplacementPhysique as $emplacement)
                                        <tr>
                                            <td>{{ $emplacement->r_nom }}</td>
                                            <td class="fw-semibold">{{ $emplacement->r_type }}</td>
                                            <td class="fw-semibold">{{ $emplacement->r_localisation }}</td>

                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a type="button" class="btn btn-light-success icon-btn b-r-4 me-1" href="{{ route('emplacement.physique.edit', ['id' => $emplacement->id]) }}" data-bs-toggle="tooltip" title="Edit">
                                                    <i class="fa fa-pencil-alt"></i>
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
