@extends('layouts.backend')



@section('css')
  <!-- Page JS Plugins CSS -->
  <link rel="stylesheet" href="{{ asset('js/plugins/nestable2/jquery.nestable.min.css') }}">

  <!-- Select 2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@endsection


 @section('js')

    <!-- jQuery (required for DataTables plugin) -->
    <script src="{{ asset('js/lib/jquery.min.js') }}" defer></script>
    <script src="{{ asset('js/jsscript.js') }}" defer></script>

    <!-- Page JS Plugins -->
    <script src="{{ asset('js/plugins/nestable2/jquery.nestable.min.js') }}" defer></script>
    <script src="{{ asset('js/plugins/nestable2/be_comp_nestable.min.js') }}" defer></script>

    <!-- Select 2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>
    <script src="{{ asset('js/jsscript_selct2.js') }}" defer></script>
@endsection

@section('content')

  <!-- Page Content -->
  <div class="content">
    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">
            Affichage document
            </h3>
            <a type="button" class="btn btn-outline-primary me-1 mb-1" href="{{ route('document.create') }}">
            <i class="fa fa-plus opacity-50 me-1"></i> Nouveau
            </a>
        </div>
        <div class="block-content block-content-full">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <span class="alert-icon"><span class="visually-hidden">Succès</span></span>
                    <p> {{ session('success') }}</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Close"><span class="visually-hidden">Close</span></button>
                </div>
            @endif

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



            @if($documents)
                    @isset($user_create_file)
                        <h2 class="content-heading text-success">Document enregistrer par {{ $user_create_file->name }} {{ $user_create_file->firstname }} le {{ $current_file['created_at']->format('d-M-Y à H:i:s') }}</h2>
                    @else
                    <br>
                    @endisset

                    <div class="row">
                        <div class="col-xl-4">
                            <!-- Tree View -->
                            <div class="block block-rounded">
                                <div class="block-header block-header-default">
                                    <h3 class="block-title">Dossiers</h3>
                                </div>
                                <div class="block-content block-content-full">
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
                                                                <i class="fa fa-caret-right me-1"></i> <a href="{{ route('list_docs_by_dossier2', ['dossier' => $document->r_dossier,'sousdossier' => $document->r_sous_dossier, 'id_document' => $document->id]) }}" >{{ $document->r_nom_fichier }}</a>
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
                            <!-- END Tree View -->
                        </div>

                        <div class="col-xl-8" >
                            <div class="card">
                                <div class="card-header">
                                    @isset($current_file)
                                        <span><small><b>{{ $current_file['r_libelle'] }}</b></small></span>
                                        <button type="button" class="btn btn-alt-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-normal">Partager le document</button>

                                        <span class="float-end" > <small> <span class="badge bg-info" >{{ $current_file['r_num_doc'] }}</span></small></span>
                                    @endisset
                                </div>
                            </div>
                            <div class="card-body">

                                <div class="mt-4" id="accordion" role="tablist" aria-multiselectable="true">
                                    <div class="block block-bordered block-rounded mb-2">
                                      <div class="block-header" role="tab" id="accordion_h1">
                                        <a class="fw-semibold" data-bs-toggle="collapse" data-bs-parent="#accordion" href="#accordion_q1" aria-expanded="true" aria-controls="accordion_q1"><i class="fa fa-home"></i> &nbsp;Emplacement physique</a>
                                      </div>
                                      <div id="accordion_q1" class="collapse" role="tabpanel" aria-labelledby="accordion_h1" data-bs-parent="#accordion">
                                        <div class="block-content">

                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <span class="fs-sm fw-medium text-muted" ><i class="fa fa-home"></i> &nbsp;Localisation:</span>
                                                    <div class="fw-semibold mb-1">
                                                        @isset($conteneur)
                                                            {{ $conteneur->emplacement_physqiue->r_localisation }}
                                                        @endisset
                                                    </div>

                                                    <div class="clearfix">&nbsp;</div>

                                                    <span class="fs-sm fw-medium text-muted" ><i class="fa fa-align-justify"></i> &nbsp;Emplacement:</span>
                                                    <div class="fw-semibold mb-1">
                                                        @isset($conteneur)
                                                            {{ $conteneur->emplacement_physqiue->r_nom }}
                                                        @endisset
                                                    </div>

                                                    <div class="clearfix">&nbsp;</div>

                                                    <span class="fs-sm fw-medium text-muted" ><i class="fa fa-folder-open"></i> &nbsp;Conteneur:</span>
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
                                                            <a type="button" class="btn rounded-pill btn-alt-warning me-1 mb-1" title="Editer le document">
                                                                <i class="fa fa-pencil-alt"></i>
                                                            </a>
                                                            <a type="button" class="btn rounded-pill btn-alt-danger me-1 mb-1" title="Suprimer le document">
                                                                <i class="fa fa-times"></i>
                                                            </a>
                                                            <a type="button" class="btn rounded-pill btn-alt-success me-1 mb-1" title="Archiver">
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
            @endif
        </div>
    </div>
  </div>




  @isset ($users)
    <div class="modal" id="modal-normal" tabindex="-1" role="dialog" aria-labelledby="modal-normal" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="block block-rounded shadow-none mb-0">
            <div class="block-header block-header-default">
                <h3 class="block-title"><i class="fa fa-share-from-square text-primary"></i>&nbsp;Partager le document à d'autres utilisateurs</h3>
                <div class="block-options">
                <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">

                </button>
                </div>
            </div>
            <div class="block-content fs-sm">
                <form action="{{ route('partage.document') }}" method="POST">
                    @csrf
                    <div class="row" hidden>
                        <div class="col-lg-12 mb-4">
                            <label class="form-label" for="document_id">document</label>
                            <input class="form-control" type="text" name="document_id" id="document_id" value="{{ $current_file['id'] }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <label class="form-label" for="user">Transmètre à</label>
                            <select class="select2Modal form-select" id="user" name="user" style="width: 100%;" data-placeholder="">
                                <option value="0">--Selectionnez le dossier--</option>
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

                    <div class="block-content block-content-full block-content-sm text-end border-top">
                        <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">
                        Fermer
                        </button>
                        <button type="submit" class="btn btn-alt-primary">
                        Envoyer
                        </button>
                    </div>
                </form>
            </div>
            {{-- <div class="block-content block-content-full block-content-sm text-end border-top">
                <button type="button" class="btn btn-alt-secondary" data-bs-dismiss="modal">
                Fermer
                </button>
                <button type="submit" class="btn btn-alt-primary">
                Envoyer
                </button>
            </div> --}}
            </div>
        </div>
        </div>
    </div>
@endisset

@endsection


