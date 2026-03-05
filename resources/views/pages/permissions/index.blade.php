
@extends('layout.master')
@section('title', 'Liste des roles')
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
                        <h5>Liste des permissions</h5>
                        <a href="{{ route('permissions.create') }}" type="button" class="btn btn-primary btn-sm float-end" ><i class="fa fa-plus" ></i> Créer permission</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table id="example" class="display app-data-table default-data-table">
                                <thead>
                                <tr>
                                    <th class="" style="width: 30%;">Nom</th>
                                    <th>Roles</th>
                                    <th style="width: 15%;">Actions</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($permissions as $permission)
                                <tr>
                                    <td>{{ $permission->name }}</td>
                                    <td>{{ $permission->roles->pluck('name')->join(', ') }}</td>
                                    <td>
                                        <a href="{{ route('permissions.edit', $permission) }}" class="btn btn-light-success icon-btn b-r-4 me-1"><i class="fa fa-pencil-alt"></i></a>
                                        <form action="{{ route('permissions.destroy', $permission) }}" method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light-danger icon-btn b-r-4 delete-btn" data-bs-toggle="tooltip" title="Delete" ><i class="fa fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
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