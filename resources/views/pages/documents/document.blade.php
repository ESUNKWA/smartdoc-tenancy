@extends('layout.master')
@section('title', 'Liste des utilisateurs')
@section('css')
    <!--font-awesome-css-->
    <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome/css/all.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/select/select2.min.css')}}">

      <link rel="stylesheet" href="{{ asset('assets/js/nestable2/jquery.nestable.min.css') }}">

@endsection

@section('main-content')

  <!-- Page Content -->
  <div class="container-fluid">
        <div class="row">
            <!-- Default Datatable start -->
            <div class="col-12">
                <div class="card ">
                    <div class="card-header">
                        <h5> Affichage document</h5>
                        <a href="{{ route('dossier.create') }}" type="button" class="btn btn-primary btn-sm float-end" ><i class="fa fa-plus" ></i> Nouveau</a>
                    </div>
                    <div class="card-body p-0">

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <span class="alert-icon"><span class="visually-hidden">Warning</span></span>
                                <p> {{ session('success') }}</p>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Close"><span class="visually-hidden">Close</span></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Default Datatable end -->
                        <form class="row row-cols-lg-auto g-3 align-items-center mt-2" action="{{ route('list_docs_by_dossier') }}" method="GET">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4 mb-4">
                                    <label class="form-label" for="dossier">Dossiers principal <span class="text-danger">*</span></label>
                                    <select class="select2 form-select" id="dossier" name="dossier" style="width: 100%;" data-placeholder="">
                                        <option value="0">--Selectionnez le dossier--</option>
                                        @foreach ($dossiers as $dossier)
                                            <option value="{{ $dossier }}" {{ $dossier->id == $selectedDossier ? 'selected' : ''}}>{{ $dossier->r_nom }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-lg-4 mb-4">
                                    <label class="form-label" for="sousdossiers">sous-dossiers <span class="text-danger">*</span></label>
                                    <select class="select2 form-select" id="sousdossiers" name="sousdossiers" style="width: 100%;" data-placeholder="">
                                        <option value="0">--Selectionnez le sous-dossier--</option>
                                    </select>
                                </div>
                                <div class="col-lg-4" >
                                    <label class="form-label text-white" for="dossier">Dossiers de stockage</label>
                                    <button type="submit" class="btn btn-primary">Recherche</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>

                @if($documents)
                    @isset($user_create_file)
                        <h5 class="content-heading text-success">Document enregistrer par {{ $user_create_file->name }} {{ $user_create_file->firstname }} le {{ $current_file['created_at']->format('d-M-Y à H:i:s') }}</h5>
                    @else
                    <br>
                    @endisset
                @endif

                <!-- Filemanager start -->
                <div class="row">
                    <div class="col-lg-4 col-xxl-3">
                        <div class="card">
                            <div class="card-header">
                                <h5>Dossiers</h5>
                            </div>
                            <div class="card-body">
                                <div class="js-nestable-treeview dd">
                                    @foreach ($sous_dossiers as $sous_dossier)

                                        <ol class="dd-list">
                                            <li class="dd-item" data-id="1">
                                            <div class="dd-handle">
                                                <i class="fa fa-folder text-warning me-1"></i> {{ $sous_dossier->r_nom }}
                                            </div>
                                                <ol class="dd-list">
                                                    @foreach ($documents as $document)

                                                        @if ($sous_dossier->id == $document->r_sous_dossier)
                                                            <li class="dd-item" data-id="{{ $document->id }}">
                                                                <i class="fa fa-file me-1"></i> <a href="{{ route('list_docs_by_dossier2', ['dossier' => $document->r_dossier,'sousdossier' => $document->r_sous_dossier, 'id_document' => $document->id]) }}" >{{ $document->r_nom_fichier }}</a>
                                                            </li>
                                                        @endif
                                                    @endforeach
                                                </ol>
                                            </li>
                                        </ol>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-xxl-9">
                        <div class="content-wrapper">
                            <!-- tab-1  -->
                            <div id="tab-1" class="tabs-content active">
                                <div class="card">
                                    <div class="card-header">
                                        @isset($current_file)
                                        <span><small><b>{{ $current_file['r_libelle'] }}</b></small></span>
                                        <button type="button" class="btn btn-alt-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-normal">Partager le document</button>

                                        <span class="float-end" > <small> <span class="badge bg-info" >{{ $current_file['r_num_doc'] }}</span></small></span>
                                    @endisset
                                    </div>
                                    <div class="card-body" id="rename_keybody">
                                        <blockquote class="blockquote mb-0">
                                            <iframe src=" @isset ($current_file)
                                            {{ asset('storage/'.$current_file['r_chemin']) }}
                                            @endisset" width="100%" height="600px">
                                                Ce navigateur ne supporte pas l'affichage des PDF.
                                            </iframe>
                                        </blockquote>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- Filemanager end -->
            </div>


        </div>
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

<!-- Page JS Plugins -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/nestable2/1.6.0/jquery.nestable.min.js" ></script>

@endsection
