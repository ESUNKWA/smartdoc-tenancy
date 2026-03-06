@extends('layout.master')
@section('title', 'Liste des utilisateurs')
@section('css')
    <!--font-awesome-css-->
    <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome/css/all.css')}}">

    <!-- Data Table css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/datatable/jquery.dataTables.min.css')}}">

    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    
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
                        @can('utilisateur.creer')
                            <a href="{{ route('create.users') }}" type="button" class="btn btn-primary btn-sm float-end" ><i class="fa fa-plus" ></i> Nouveau</a>
                        @endcan
                        
                    </div>
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto">
                            <table id="example" class="display app-data-table default-data-table">
                                <thead>
                                <tr>
                                    
                                    <th class="text-center" style="width: 80px;">Nom</th>
                                    <th>Prenoms</th>
                                    <th class="d-none d-sm-table-cell" style="width: 30%;">Email</th>
                                    <th>Service</th>
                                    <th style="width: 15%;">Statut</th>
                                     <th>Rôles</th>
                                    @can('utilisateur.assigner.role')
                                        <th style="width: 15%;" class="no-export">Action</th>
                                    @endcan
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            
                                            <td class="text-center">{{ $user->name }}</td>
                                            <td class="fw-semibold">{{ $user->firstname }}</td>
                                            <td class="fw-semibold">{{ $user->email }}</td>
                                            <td class="text-center">{{ $user->service? $user->service->r_nom: null}}</td>
                                            <td class="d-none d-sm-table-cell">
                                                @if ($user->status == 'enable')
                                                    <span class="badge bg-success">Actif</span>
                                                    @else
                                                    <span class="badge bg-danger">Inactif</span>
                                                @endif
                                            </td>
                                            <td>{{ $user->getRoleNames()->join(', ') }}</td>

                                            @can('utilisateur.assigner.role')
                                                <td class="text-center">
                                                    <div class="btn-group">
                                                        <a href="{{ route('users.editRole',$user) }}" class="btn btn-light-warning icon-btn b-r-4 me-1" data-bs-toggle="tooltip" title="Gérer les rôles">
                                                            <i class="fa-solid fa-key fa-fw" ></i>
                                                        </a>
                                                        <a type="button" class="btn btn-light-success icon-btn b-r-4 me-1" href="{{ route('edit.users', ['user' => $user]) }}" data-bs-toggle="tooltip" title="Edit">
                                                        <i class="fa fa-pencil-alt"></i>
                                                        </a>
                                                        <a type="button" class="btn btn-light-danger icon-btn b-r-4 delete-btn" data-bs-toggle="tooltip" title="Delete">
                                                        <i class="fa fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            @endcan 
                                            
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

    {{-- <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script> --}}
@endsection
