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
                        <h5>Liste des dossiers</h5>
                        <a href="{{ route('dossier.create') }}" type="button" class="btn btn-primary btn-sm float-end" ><i class="fa fa-plus" ></i> Nouveau</a>
                    </div>
                    <div class="card-body p-0">

                            <div class="row">
                                @foreach($dossiers as $dossier)
                                    <div class="col-sm-2 col-xl-2 col-xxl-2 m-2">
                                        <div class="card">
                                            <div class="card-body folder-card">
                                                <div class="starreddiv favBtn">
                                                    <i class="ph-bold  ph-star text-warning f-s-18 fav-icon"></i>
                                                </div>

                                                <div class="dropdown folder-dropdown">
                                                    <a class="" role="button" data-bs-toggle="dropdown"
                                                        aria-expanded="true">
                                                        <i class="ti ti-dots-vertical"></i>
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        @foreach($dossier->children as $key => $value)
                                                            <li><a class="dropdown-item view-item-btn"
                                                                href=""><i
                                                                    class="ti ti-folder text-primary"></i>
                                                                {{$value->r_nom}}</a></li>
                                                        @endforeach
                                                        
                                                        <hr>

                                                        <li><a class="dropdown-item delete-btn" href=""
                                                                data-bs-toggle="modal" role="button"><i
                                                                    class="ti ti-trash text-danger"></i> Delete</a>
                                                        </li>
                                                    </ul>
                                                </div>

                                                <a href="">
                                                    <div class="fileimage">
                                                        <img src="{{asset('../assets/images/icons/folder.png')}}" alt=""
                                                                class="img-fluid">
                                                        <p class="mb-0 f-s-16 text-center">{{$dossier->r_nom}}</p>
                                                    </div>
                                                    <div class="d-flex justify-content-between mt-2">
                                                        @if ($dossier->parents)
                                                            <h6>{{$dossier->parents['r_nom']}}</h6>
                                                        @endif
                                                    </div>
                                                </a>

                                                
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            

                            {{-- <table hidden id="example" class="display app-data-table default-data-table">
                                <thead>
                                <tr>
                                    <th>Nom du dossier</th>
                                    <th>Dossier parent</th>
                                    <th>Description</th>
                                    <th style="width: 15%;">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dossiers as $dossier)
                                        <tr>
                                            <td>{{ $dossier->r_nom }}</td>
                                            <td>
                                                @if ($dossier->parents)
                                                   <h6>{{$dossier->parents['r_nom']}}</h6>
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
                            </table> --}}
                 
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
