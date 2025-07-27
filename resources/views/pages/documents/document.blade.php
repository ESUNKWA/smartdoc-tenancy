@extends('layout.master')
@section('title', 'Document')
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
                        <a href="{{ route('document.create.step1') }}" type="button" class="btn btn-primary btn-sm float-end" ><i class="fa fa-plus" ></i> Nouveau</a>
                    </div>
                    <div class="card-body p-0">

                        <div class="container mt-2">

                            @if ($errors->any())
                                <div class="alert alert-light-border-danger d-flex align-items-center justify-content-between">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <i class="ti ti-x" data-bs-dismiss="alert"></i>
                                </div>
                            @endif

                            

                            <form class="row app-form row-cols-lg-auto g-3 align-items-center mt-2" action="{{ route('list_docs_by_dossier') }}" method="GET">
                                @csrf

                                    <div class="col-md-3">
                                        <label for="firstname" class="form-label">Services</label>
                                        <select name="service_id" class="select2 form-select">
                                            <option >---Sélectionner un service---</option>
                                            @foreach ($services as $service)
                                                <option value="{{ $service->id }}" 
                                                    {{ Auth::user()->service_id == $service->id ? 'selected' : '' }} >
                                                    {{ $service->r_nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- <div class="col-md-3 mb-0">
                                        <label class="form-label" for="dossier">Dossiers principal <span class="text-danger">*</span></label>
                                        <select class="select2 form-select" id="dossier" name="dossier" data-placeholder="">
                                            <option value="0" >--Selectionnez le dossier--</option>
                                            @foreach ($allDossiers as $dossier)
                                                <option value="{{ $dossier }}" {{ $dossier->id == $selectedDossier ? 'selected' : ''}}>{{ $dossier->r_nom }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-0">
                                        <label class="form-label" for="sousdossiers">sous-dossiers <span class="text-danger">*</span></label>
                                        <select class="select2 form-select" id="sousdossiers" name="sousdossiers" style="width: 100%;" data-placeholder="">
                                            <option value="0">--Selectionnez le sous-dossier--</option>
                                        </select>
                                    </div> --}}
                                    
                                    <div class="col-md-3" >
                                        <label class="form-label text-white" for="dossier">Recherche</label><br>
                                        <button type="submit" class="btn btn-primary btn-md"><i class="fa fa-search" ></i>&nbsp;Recherche</button>
                                    </div>
                              
                            </form>
                        </div>


                    </div>
                </div>

               
                @if($documents)
                    <div class="container">
                        @isset($user_create_file)
                        <h5 class="content-heading text-success">Document enregistrer par {{ $user_create_file->name }} {{ $user_create_file->firstname }} le {{ $current_file['created_at']->format('d-M-Y à H:i:s') }}</h5>
                        @else
                        <br>
                        @endisset
                    </div>

                    <!-- Filemanager start -->
                    <div class="row">
                        <div class="col-lg-4 col-xxl-3">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Dossiers</h5>
                                </div>
                                <div class="card-body">
                                    @isset($dossiers)
                                        <div class="js-nestable-treeview dd">
                                  
                                            @foreach ($dossiers as $dossier)

                                                <ol class="dd-list">
                                                    <li class="dd-item" data-id="1">
                                                    <div class="dd-handle">
                                                        <i class="fa fa-folder text-warning me-1"></i> {{ $dossier->r_nom }}
                                                    </div>

                                                        @if($dossier->childrenRecursive->count())
                                                            <ol class="dd-list">
                                                                @foreach ($dossier->childrenRecursive as $child)
                                                               
                                                                 <li class="dd-item" data-id="1">
                                                                    <div class="dd-handle">
                                                                        <i class="fa fa-folder text-warning me-1"></i> {{ $child->r_nom_fichier }}
                                                                    </div>
                                                                  
                                                                    <ol class="dd-list">
                                                                         @foreach ($child->documents as $doc)
                                                                            <li class="dd-item" data-id="{{ $child->id }}">
                                                                                <i class="fa fa-file me-1"></i> <a title="{{$doc->r_nom_fichier}}" href="{{ route('list_docs_by_dossier2', ['dossier' => $dossier->id, 'sousdossier' => $doc->r_dossier, 'id_document' => $doc->id]) }}" >{{ $doc->r_nom_fichier }}</a>
                                                                            </li>
                                                                         @endforeach
                                                                    </ol>


                                                                 </li>
                                                                    
                                                                @endforeach
                                                            </ol>
                                                        @endif

                                                        @if($dossier->documents)
                                                            <ol class="dd-list">
                                                                @foreach ($dossier->documents as $doc)
                                                                    @if ($doc->est_archive == false)
                                                                        <li class="dd-item" data-id="{{ $doc->id }}">
                                                                            <i class="fa fa-file me-1"></i> <a title="{{$doc->r_nom_fichier}}" href="{{ route('list_docs_by_dossier2', ['dossier' => $dossier->id, 'sousdossier' => $doc->r_dossier, 'id_document' => $doc->id]) }}" >{{ $doc->r_nom_fichier }}</a>
                                                                        </li>
                                                                    @endif
                                                                @endforeach
                                                            </ol>
                                                        @endif
                                                        
                                                    </li>
                                                </ol>
                                            @endforeach
                                        </div>
                                    @endisset()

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
                                                <button type="button" class="btn btn-light-reddit b-r-22 d-inline-flex-center btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                    <i class="fa fa-users" ></i> &nbsp;Partager le document
                                                </button>
                                                <span class="float-end" > <small>Ref: <span class="badge bg-primary" >{{ $current_file['r_num_doc'] }}</span></small></span>
                                            @endisset
                                        </div>
                                        <div class="card-body" id="rename_keybody">
                                            @isset($current_file)
                                                <div class="accordion app-accordion accordion-flush accordion-secondary"
                                                    id="accordionappflushExample">
                                                    <div class="accordion-item">
                                                        <h2 class="accordion-header">
                                                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                                    data-bs-target="#appflush-collapseOne" aria-expanded="false"
                                                                    aria-controls="appflush-collapseOne">
                                                                    <i class="fa fa-home"></i> &nbsp;Emplacement physique
                                                            </button>
                                                        </h2>
                                                        <div id="appflush-collapseOne" class="accordion-collapse collapse"
                                                            data-bs-parent="#accordionappflushExample">
                                                            <div class="accordion-body">
                                                                <div class="row">
                                                                    <div class="col-lg-6">
                                                                        <span class="fs-sm fw-medium text-muted" ><i class="fa fa-home"></i> &nbsp;Localisation:</span>
                                                                        <div class="fw-semibold mb-1">
                                                                            @isset($conteneur)
                                                                                {{ $conteneur->emplacement_physqiue->r_localisation }}
                                                                            @endisset
                                                                        </div>

                                                                        <div class="clearfix">&nbsp;</div>

                                                                        <span class="fs-sm fw-medium text-muted" ><i class="fa fa-align-justify"></i> &nbsp;Rayon:</span>
                                                                        <div class="fw-semibold mb-1">
                                                                            @isset($conteneur)
                                                                                {{ $conteneur->emplacement_physqiue->r_nom }}
                                                                            @endisset
                                                                        </div>

                                                                        <div class="clearfix">&nbsp;</div>

                                                                        <span class="fs-sm fw-medium text-muted" ><i class="fa fa-folder-open"></i> &nbsp;Boîte d'archive:</span>
                                                                        <div class="fw-semibold mb-1">
                                                                            @isset($conteneur)
                                                                                {{ $conteneur->r_nom }}
                                                                            @endisset
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-6">
                                                                        <div class="row">
                                                                            @isset ($current_file)
                                                                                <div class="col-lg-6">
                                                                                    <div class="mb-4">
                                                                                        <label class="form-label">Accéssibilité</label>
                                                                                        <div class="space-x-2">
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" disabled type="radio" id="accessibilite1" name="accessibilite" value="prive" @if ($current_file->r_accessibilite == 'prive')
                                                                                                    @checked(true) @endif >
                                                                                                <label class="form-check-label" for="accessibilite1">Privé</label>
                                                                                            </div>
                                                                                            <div class="form-check form-check-inline">
                                                                                                <input class="form-check-input" disabled type="radio" id="accessibilite2" name="accessibilite" value="public" @if ($current_file->r_accessibilite == 'public')
                                                                                                @checked(true) @endif>
                                                                                                <label class="form-check-label" for="accessibilite2">Public</label>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endisset

                                                                            @isset ($curent_file_acces)
                                                                                <div class="col-lg-6">
                                                                                    <label class="form-label">Droits</label>

                                                                                    @foreach ($curent_file_acces as $acces)
                                                                                        <div class="form-check form-check-inline">
                                                                                            <input class="form-check-input" disabled type="checkbox" value="{{ $acces['id'] }}" name="droit_acces[]"
                                                                                                @checked($acces['authorize'])>
                                                                                            <label class="form-check-label text-{{ $acces['r_color'] }}" for="droit-acces{{ $acces['id'] }}">{{ $acces['droit'] }}</label>
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            @endisset
                                                                        </div>

                                                                        <div class="row">
                                                                            <div class="col-lg-12">
                                                                                <a type="button" href="{{ route('document.edit', ['document' => $current_file->id]) }}" class="btn btn-light-primary icon-btn b-r-22" title="Editer le document">
                                                                                    <i class="fa fa-pencil-alt"></i>
                                                                                </a>
                                                                                <a type="button" onclick="confirmDelete({{ $current_file->id }})" {{-- href="{{ route('document.destroy', ['document' => $current_file->id]) }}" --}} class="btn btn-light-danger icon-btn b-r-22 me-1" title="Suprimer le document">
                                                                                    <i class="fa fa-times"></i>
                                                                                </a>
                                                                                <a type="button" class="btn btn-light-success icon-btn b-r-22 me-1" title="Archiver">
                                                                                    <i class="fa fa-folder-open"></i>
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="clearfix">&nbsp;</div>

                                                <blockquote class="blockquote mb-0">
                                                    <iframe src=" @isset ($current_file)
                                                    {{ asset('storage/'.$current_file['r_chemin']) }}
                                                    @endisset" width="100%" height="600px">
                                                        Ce navigateur ne supporte pas l'affichage des PDF.
                                                    </iframe>
                                                </blockquote>
                                            @endisset
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Filemanager end -->
                @endif


            </div>
        </div>
  </div>



  @isset ($users)
    <div class="modal fade" id="exampleModal" tabindex="-1"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary-800">
                    <h1 class="modal-title fs-5 text-white" id="exampleModal2">&nbsp;Partager le document à d'autres utilisateurs</h1>
                    <button type="button" class="fs-5 border-0 bg-none  text-white" data-bs-dismiss="modal"
                            aria-label="Close"><i class="fa-solid fa-xmark fs-3"></i></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('partage.document') }}" method="POST">
                        @csrf
                        <div class="row" hidden>
                            <div class="col-lg-12 mb-4">
                                <label class="form-label" for="document_id">document</label>
                                <input class="form-control" type="text" name="document_id" id="document_id" value="{{ $current_file['id'] }}">
                                <input class="form-control" type="text" name="document_path" id="document_path" value="{{ $current_file['r_chemin'] }}">
                                <input class="form-control" type="text" name="document_libelle" id="document_libelle" value="{{ $current_file['r_libelle'] }}">
                                <input class="form-control" type="text" name="document_type" id="document_type" value="{{ $current_file['documentType']->r_libelle }}">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 mb-4">
                                <label class="form-label" for="user">Transmètre à</label>
                                <select class="select2Modal form-select" id="user" name="user" style="width: 100%;" data-placeholder="">
                                    <option value="0">--Selectionnez le destinataire--</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }} {{ $user->firstname }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 mb-4">
                                <label class="form-label" for="commentaire">Action à faire</label>
                                <textarea class="form-control" name="commentaire" id="commentaire" cols="30" rows="3"></textarea>
                            </div>
                        </div>
                        <blockquote class="blockquote mb-0">
                            <iframe src=" @isset ($current_file)
                            {{ asset('storage/'.$current_file['r_chemin']) }}
                            @endisset" width="100%" height="600px">
                                Ce navigateur ne supporte pas l'affichage des PDF.
                            </iframe>
                        </blockquote>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light-danger"
                                    data-bs-dismiss="modal">Fermer</button>
                            <button type="submit" class="btn btn-light-primary">Enregistrer</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @endisset
  <!-- END Page Content -->
@endsection


@section('script')



    <script src="{{ asset('js/jsscript.js') }}" ></script>
    <script src="{{ asset('js/jsscript_selct2.js') }}" ></script>
    <!-- select2 -->
    <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>
    <!--js-->
   <script src="{{asset('assets/js/select.js')}}"></script>
<!-- Page JS Plugins -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/nestable2/1.6.0/jquery.nestable.min.js" ></script>
@endsection
