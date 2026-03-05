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
                    <a href="#" class="f-s-14 f-w-500">en fin de conservation</a>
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

                        @if(count($documents) >= 1)
                            
                            <form action="{{route('archives.archive')}}" method="post">
                                @csrf
                                <input type="text" name="id_docs" value="{{$idsDocs}}" hidden>
                                <button class="btn btn-success m-2"  type="submit">Archiver tout les documents</button>
                            </form>
                            
                        @endif

                        @if (session('success'))
                            {{-- <div class="alert alert-success alert-dismissible fade show" role="alert"> --}}
                            <div class="alert alert-light-border-success d-flex align-items-center justify-content-between" role="alert">
                                <span class="alert-icon"><span class="visually-hidden">Success</span></span>
                                <p> {{ session('success') }}</p>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Close"><span class="visually-hidden">Close</span></button>
                            </div>
                        @endif

                        <div class="card-body p-0">
                            <div class="app-datatable-default overflow-auto">
                                <table id="example" class="display app-data-table default-data-table">
                                    <thead>
                                    <tr>
                                        <th>Document</th>
                                        <th>Fichiers</th>
                                        <th>Type de document</th>
                                        <th>Dossier</th>
                                        <th>Rayons</th>
                                        <th>Boîte</th>
                                        <th>Fin de conservation</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($documents as $key => $value)
                                    <tr>
                                        
                                        <td class="text-dark f-w-500">{{$value->r_libelle}}</td>
                                        <td>
                                            @foreach($value->files as $file)
                                                <span class="badge bg-light text-dark mb-1 me-1"> <i class="ti ti-file"></i> {{$file->r_nom_fichier}}</span>
                                            @endforeach
                                        </td>
                                        <td>{{$value->documentType->r_libelle}}</td>
                                        <td>{{$value->dossier->r_nom}}</td>
                                        <td>{{$value->emplacement ? $value->emplacement->r_libelle : 'N/A'}}</td>
                                        <td>{{$value->conteneur ? $value->conteneur->r_libelle : 'N/A'}}</td>
                                        <td>
                                            @if ($value->r_status == 'expired')
                                                <span class="text-danger" >{{$value->date_conservation_fin}}</span>
                                            @else
                                                {{$value->date_conservation_fin}}                                            @endif
                                        </td>
                                        <td class="d-flex">
                                            <div class="dropdown folder-dropdown">
                                                <a class="" role="button" data-bs-toggle="dropdown"
                                                   aria-expanded="true">
                                                    <i class="ti ti-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item view-item-btn"
                                                           href=""><i
                                                                class="ti ti-folders text-success me-2"></i>
                                                            Archiver</a></li>
                                                    <li><a class="dropdown-item delete-btn" href=""
                                                           data-bs-toggle="modal" role="button"><i
                                                                class="ti ti-trash text-danger me-2"></i>
                                                            Supprimer</a>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="starreddiv favBtn ms-3">
                                                <i class="ph-bold  ph-star text-warning f-s-18 star-icon"></i>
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
            </div>
        </div>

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

<!-- data table js -->
<script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>

<!-- js-->
<script src="{{asset('assets/js/data_table.js')}}"></script>

@endsection
