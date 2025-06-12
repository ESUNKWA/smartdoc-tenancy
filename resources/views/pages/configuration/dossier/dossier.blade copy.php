@extends('layout.master')
@section('title', 'Liste des utilisateurs')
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
                        <h5>Liste des utilisateurs</h5>
                        <a href="{{ route('dossier.create') }}" type="button" class="btn btn-primary btn-sm float-end" ><i class="fa fa-plus" ></i> Nouveau</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table id="example" class="display app-data-table default-data-table">
                                <thead>
                                <tr>
                                    <th>Nom du dossier</th>
                                    <th>Sous-dossiers</th>
                                    <th>Description</th>
                                    <th style="width: 15%;">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dossiers as $dossier)
                                        <tr>
                                            <td>{{ $dossier->r_nom }}</td>
                                            <td>
                                                @if ($dossier->childrenRecursive->count())
                                                    <ul>
                                                        @foreach ($dossier->childrenRecursive as $child)
                                                            <li>{{$child->r_nom}}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </td>
                                            <td class="fw-semibold">{{ $dossier->r_description }}</td>

                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a type="button" class="btn btn-light-success icon-btn b-r-4 me-1" href="{{ route('dossier.edit', ['id' => $dossier->id]) }}" data-bs-toggle="tooltip" title="Edit">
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
