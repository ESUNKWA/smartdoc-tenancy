@extends('layout.master')
@section('title', 'Conteneur')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/select/select2.min.css')}}">

    <style>
    /* Fil d’Ariane style Windows Explorer */
    .app-line-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 4px;
        font-size: 14px;
    }

    .app-line-breadcrumbs li {
        list-style: none;
    }

    .app-line-breadcrumbs a {
        color: #254b85;
        text-decoration: none;
        font-weight: 500;
    }

    .app-line-breadcrumbs a:hover {
        text-decoration: underline;
    }

    .separator {
        color: #999;
    }

    .breadcrumb-current {
        font-weight: 600;
        color: #333;
    }

    /* Cartes dossiers avec hover */
    .hover-folder {
        transition: 0.3s ease;
        cursor: pointer;
    }

    .hover-folder:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    </style>
@endsection


@section('main-content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5>Explorateur de dossiers</h5>


            {{-- Fil d’Ariane --}}
            
        </div>

        <div class="card-body">

            <div class="row">

                <div class="mb-3 d-flex justify-content-end">
                    <a href="{{ isset($parent) ? route('folders.create', $parent) : route('folders.create') }}" 
                    class="btn btn-success">
                    <i class="ph ph-folder-plus"></i> Nouveau dossier
                    </a>
                </div>

               

               @isset($parent)
                    <ul class="app-line-breadcrumbs mb-3">

                        <li>
                            <a href="#">
                                <span>
                                    <i></i>  
                                    <i class="ph-duotone  ph-table f-s-16"></i> <a href="{{ route('folders.list') }}">Explorateur</a>
                                </span>
                            </a>
                        </li>

                        @foreach($parent->getBreadcrumb() as $crumb)
                        <span class="separator"> &gt; </span>
                            <li class="">
                                <a href="{{ route('folders.show', $crumb) }}">
                                      <i class="ph-duotone ph-folder"></i>
                                    {{ $crumb->r_nom }} 
                                </a>
                            </li>
                        @endforeach
                    </ul>




                    <div class="card-body">
                        <ul class="nav nav-tabs tab-light-primary" id="Light" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="description-tab" data-bs-toggle="tab"
                                        data-bs-target="#description-tab-pane" type="button" role="tab"
                                        aria-controls="description-tab-pane" aria-selected="true"> <i
                                        class="ti ti-plus pe-1 ps-1"></i>
                                    Nouveau document</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="howowrk-tab" data-bs-toggle="tab"
                                        data-bs-target="#howowrk-tab-pane" type="button" role="tab" aria-controls="howowrk-tab-pane"
                                        aria-selected="false"> <i class="ti ti-file pe-1 ps-1"></i> Liste des documents</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="drawbacks-tab" data-bs-toggle="tab"
                                        data-bs-target="#drawbacks-tab-pane" type="button" role="tab"
                                        aria-controls="drawbacks-tab-pane" aria-selected="false"><i
                                        class="ti ti-folders pe-1 ps-1"></i>Sous repertoire</button>
                            </li>

                        </ul>
                        <div class="tab-content" id="LightContent">

                            {{-- Ajouter un nouveau document --}}
                            <div class="tab-pane fade show active" id="description-tab-pane" role="tabpanel"
                                 aria-labelledby="description-tab" tabindex="0">


                                @if (session('success'))
                                    {{-- <div class="alert alert-success alert-dismissible fade show" role="alert"> --}}
                                    <div class="alert alert-light-border-success d-flex align-items-center justify-content-between" role="alert">
                                        <span class="alert-icon"><span class="visually-hidden">Warning</span></span>
                                        <p> {{ session('success') }}</p>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Close"><span class="visually-hidden">Close</span></button>
                                    </div>
                                @endif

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


                             
                                <form class="row g-3 needs-validation " action="{{ route('document.store') }}" method="POST" enctype="multipart/form-data" id="pdfForm">
                                    @csrf
                                    <input type="hidden" name="dossier" value="{{ $parent->id ?? '' }}">
                                    <input type="text" name="type_id" value="{{ $type_id }}" hidden>

                                    <div class="col-md-6">

                                        @isset($fields)
                                            <div class="alert alert-border-primary" role="alert">
                                                @foreach($fields as $field)
                                                    <div class="col-md-12 mb-2">
                                                        <label class="fw-bold" >{{ $field->label }}</label>
                                                        @switch($field->type)
                                                        @case('text')
                                                            <input type="text" name="fields[{{ $field->id }}]" class="form-control">
                                                            @break
                                                        @case('textarea')
                                                            <textarea name="fields[{{ $field->id }}]" class="form-control"></textarea>
                                                            @break
                                                        @case('date')
                                                            <input type="date" name="fields[{{ $field->id }}]" class="form-control">
                                                            @break
                                                        @case('number')
                                                            <input type="number" name="fields[{{ $field->id }}]" class="form-control">
                                                            @break
                                                        @case('select')
                                                            <select name="fields[{{ $field->id }}]" class="form-control">
                                                            @foreach(json_decode($field->options) as $option)
                                                                <option value="{{ $option }}">{{ $option }}</option>
                                                            @endforeach
                                                            </select>
                                                            @break
                                                        @endswitch
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endisset

                                        

                                        

                                        <div class="col-md-12 mb-2">
                                            <label class="form-label" for="libelle">Libellé du document <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="libelle" name="libelle" placeholder="" required>
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label for="fichierInput" class="form-label">Charger les documents PDF</label>
                                            <input type="file" class="form-control"name="fichiers[]" id="fichierInput" accept="application/pdf">
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <table class="table table-bordered" id="fileTable">
                                                <thead>
                                                    <tr>
                                                        <th>Nom du fichier</th>
                                                        <th>Aperçu</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label for="emplacement" class="form-label">Rayon </label>
                                            <select class="select-basic-multiple-four w-100 select_primary " id="emplacement" name="emplacement" style="width: 100%;" data-placeholder="">
                                                <option></option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                                @foreach ($emplacements as $emplacement)
                                                    <option value="{{ $emplacement }}" class="" data-id="{{ $emplacement }}">{{ $emplacement->r_nom }}</option>
                                                @endforeach
                                            </select>
                                            @error('emplacement')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label class="form-label" for="conteneur">Boîte d'archive <span class="text-danger">*</span></label>
                                            <select class="select-basic-multiple-four w-100 select_primary" id="conteneur" name="conteneur" style="width: 100%;" data-placeholder="">
                                            </select>
                                        </div>
                                        <div class="col-lg-6 mb-2">
                                            <label class="form-label">Accéssibilité</label>
                                            <div class="space-x-2">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" id="accessibilite1" name="accessibilite" value="prive">
                                                <label class="form-check-label" for="accessibilite1">Privé</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" id="accessibilite2" name="accessibilite" value="public">
                                                <label class="form-check-label" for="accessibilite2">Public</label>
                                            </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 mb-2">
                                            <label class="form-label">Droit d'accès au document</label>
                                            <div class="space-x-2">
                                                {{-- @foreach ($droits as $droit)
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" type="checkbox" value="{{ $droit->id }}" id="droit-acces{{ $droit->id }}" name="droit_acces[]" @if ($droit->r_type_droit=='Lecture')
                                                            @checked(true)
                                                        @endif>
                                                        <label class="form-check-label text-{{ $droit->r_color }}" for="droit-acces{{ $droit->id }}">{{ $droit->r_type_droit }}</label>
                                                    </div>
                                                @endforeach --}}

                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label for="description" class="form-label">Description</label>
                                            <textarea class="form-control" id="description" name="description"
                                                autocomplete="off" value=""></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="mb-3">
                                                    <iframe id="pdfPreview" width="100%" height="600px" style="border: 1px solid #ACACAC;"></iframe>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <button class="btn btn-primary" type="submit"> Ajouter document</button>
                                    </div>
                                </form>
                           

                            </div>


                            {{-- Lister des documents du repertoire en cours --}}
                            <div class="tab-pane fade" id="howowrk-tab-pane" role="tabpanel" aria-labelledby="howowrk-tab"
                                 tabindex="0">
                                
                                 
                                 @if(isset($documents) && $documents->count())

                                    <div class="row">

                                        <div class="col-5" >

                                            <div class="table-responsive">
                                                <table id="recentdatatable"
                                                    class="table table-bottom-border  recent-table align-middle table-hover mb-0">
                                                    <thead>
                                                    <tr>
                                                        <th scope="col">Document</th>
                                                        <th scope="col">Actions</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody id="recent_key_body">

                                                        

                                                        @foreach($documents as $doc)

                                                            <tr>
                                                                <td>
                                                                    <div>
                                                                        <a
                                                                        {{-- onclick="showDocument('{{ asset('storage/'.$doc->r_chemin) }}')" --}}
                                                                        onclick='showDocument(@json($doc))'
                                                                        target="_blank"
                                                                        class="btn btn-sm btn-outline-primary">
                                                                            <i class="ph-duotone ph-file-text fs-1 text-warning"></i> {{ $doc->r_libelle }}
                                                                        </a>
                                                                    </div>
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
                                                                                        class="ti ti-file-export text-primary me-2"></i>
                                                                                    view</a></li>
                                                                            <li><a class="dropdown-item edit-folder-name"
                                                                                href="" data-bs-toggle="modal"
                                                                                role="button"><i
                                                                                        class="ti ti-edit text-success me-2"></i>
                                                                                    Rename</a></li>
                                                                            <li><a class="dropdown-item delete-btn" href=""
                                                                                data-bs-toggle="modal" role="button"><i
                                                                                        class="ti ti-trash text-danger me-2"></i>
                                                                                    Delete</a>
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            
                                                        @endforeach
                                                    
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="col" >
                                            <div id="tab-1" class="tabs-content active">
                                                <div class="card">
                                                    <div class="card-header">
                                                        
                                                            <span id="current_doc_libelle" ></span>
                                                            <button type="button" class="btn btn-light-reddit b-r-22 d-inline-flex-center btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                                <i class="fa fa-users" ></i> &nbsp;Partager le document
                                                            </button>
                                                            <span class="float-end" > <small>Ref: <span class="badge bg-primary" >-------</span></small></span>
                                                    
                                                    </div>
                                                    <div class="card-body" id="rename_keybody">
                                                    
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
                                                                                        
                                                                                    </div>

                                                                                    <div class="clearfix">&nbsp;</div>

                                                                                    <span class="fs-sm fw-medium text-muted" ><i class="fa fa-align-justify"></i> &nbsp;Rayon:</span>
                                                                                    <div class="fw-semibold mb-1">
                                                                                        
                                                                                    </div>

                                                                                    <div class="clearfix">&nbsp;</div>

                                                                                    <span class="fs-sm fw-medium text-muted" ><i class="fa fa-folder-open"></i> &nbsp;Boîte d'archive:</span>
                                                                                    <div class="fw-semibold mb-1">
                                                                                    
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
                                                                                            <a type="button" href="" class="btn btn-light-primary icon-btn b-r-22" title="Editer le document">
                                                                                                <i class="fa fa-pencil-alt"></i>
                                                                                            </a>
                                                                                            <a type="button" onclick="" {{-- href="{{ route('document.destroy', ['document' => $current_file->id]) }}" --}} class="btn btn-light-danger icon-btn b-r-22 me-1" title="Suprimer le document">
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

                                                            <blockquote  class="blockquote mb-0">
                                                                <iframe id="documentViewer" src="" width="100%" height="600px" style="border:1px solid #ccc; border-radius:8px;">
                                                                    Ce navigateur ne supporte pas l'affichage des PDF.
                                                                </iframe>
                                                            </blockquote>
                                                    
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                    </div>

                                @endif


                            </div>

                            {{-- Lister les sous repertoires du repertoire en cours --}}
                            <div class="tab-pane fade" id="drawbacks-tab-pane" role="tabpanel" aria-labelledby="drawbacks-tab"
                                 tabindex="0">
                               
                            </div>

                        </div>
                    </div>

                @endisset

               

                @forelse($dossiers as $folder)
                    
                    <div class="col-sm-2 m-3">
                        <div class="card">
                                    <div class="card-body folder-card">

                                <div class="dropdown folder-dropdown">
                                    <a class="" role="button" data-bs-toggle="dropdown"
                                        aria-expanded="true">
                                        <i class="ti ti-dots-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu">

                                        <li><a class="dropdown-item view-item-btn"
                                            href="{{ route('folders.edit', $folder) }}"><i
                                                class="ti ti-edit text-warning"></i>Modifier</a>
                                        </li>

                                        <li><a class="dropdown-item delete-btn" href=""
                                                data-bs-toggle="modal" role="button"><i
                                                    class="ti ti-trash text-danger"></i> Delete</a>
                                        </li>
                                    </ul>
                                </div>

                                <a href="{{ route('folders.show', $folder->id) }}" class="text-decoration-none">

                                    <img src="{{ asset('assets/images/icons/folder.png') }}"
                                         class="img-fluid mb-2"
                                         style="width:60px">

                                    <p class="mb-0 fw-semibold">
                                        {{ $folder->r_nom }}
                                    </p>

                                </a>

                            </div>
                        </div>
                    </div>
                    
                @empty
                    <div class="text-center p-5">
                        <p>Aucun sous-dossier disponible</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>

</div>

{{-- Modal pour le partage des documents --}}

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
                                <input class="form-control" type="text" name="document_id" id="document_id" value="">
                                <input class="form-control" type="text" name="document_path" id="document_path" value="">
                                <input class="form-control" type="text" name="document_libelle" id="document_libelle" value="">
                                <input class="form-control" type="text" name="document_type" id="document_type" value="">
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
                            <iframe id="documentViewer2" src="" width="100%" height="600px" style="border:1px solid #ccc; border-radius:8px;">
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


    @section('script')
        <!--js-->
        <script src="{{asset('assets/js/formvalidation.js')}}"></script>
        <!-- select2 -->
        <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>
        <!--js-->
        <script src="{{asset('assets/js/select.js')}}"></script>

        <script src="{{ asset('js/jsscript.js') }}" ></script>


        <script>

            function showDocument(doc) {

                const url = "/storage/" + doc.r_chemin;
                console.log(doc);
                
                document.getElementById('documentViewer').src = url;
                document.getElementById('documentViewer2').src = url;
                document.getElementById('current_doc_libelle').innerHTML = doc.r_libelle;
                document.getElementById('document_id').value = doc.id;
            }
        
            const fichierInput = document.getElementById('fichierInput');
            const fileTableBody = document.querySelector('#fileTable tbody');
            const pdfPreview = document.getElementById('pdfPreview');
            const form = document.getElementById('pdfForm');
        
            let selectedFiles = [];
        
            fichierInput.addEventListener('change', function () {
                const file = this.files[0];
                if (!file || file.type !== 'application/pdf') return;
        
                selectedFiles.push(file);
                renderFileTable();
                fichierInput.value = ''; // Reset input for re-upload
            });
        
            function renderFileTable() {
                fileTableBody.innerHTML = '';
        
                selectedFiles.forEach((file, index) => {
                    const row = document.createElement('tr');
        
                    // Nom
                    const nameCell = document.createElement('td');
                    nameCell.textContent = file.name;
        
                    // Aperçu
                    const previewCell = document.createElement('td');
                    const viewBtn = document.createElement('button');
                    viewBtn.textContent = "Voir";
                    viewBtn.type = "button";
                    viewBtn.className = "btn btn-sm btn-secondary";
                    viewBtn.onclick = () => {
                        const url = URL.createObjectURL(file);
                        pdfPreview.src = url;
                        pdfPreview.style.display = 'block';
                    };
                    previewCell.appendChild(viewBtn);
        
                    // Supprimer
                    const actionCell = document.createElement('td');
                    const deleteBtn = document.createElement('button');
                    deleteBtn.textContent = "Supprimer";
                    deleteBtn.type = "button";
                    deleteBtn.className = "btn btn-sm btn-danger";
                    deleteBtn.onclick = () => {
                        selectedFiles.splice(index, 1);
                        renderFileTable();
                    };
                    actionCell.appendChild(deleteBtn);
        
                    row.appendChild(nameCell);
                    row.appendChild(previewCell);
                    row.appendChild(actionCell);
                    fileTableBody.appendChild(row);
                });
            }
        
            // Soumettre tous les fichiers
            form.addEventListener('submit', function (e) {
                if (selectedFiles.length === 0) {
                    e.preventDefault();
                    alert("Veuillez ajouter au moins un fichier.");
                    return;
                }
        
                // Création dynamique des fichiers dans le formulaire
                selectedFiles.forEach((file, i) => {
                    const fileInput = document.createElement('input');
                    fileInput.type = 'file';
                    fileInput.name = 'fichiers[]';
                    fileInput.files = createFileList([file]);
                    fileInput.style.display = 'none';
                    form.appendChild(fileInput);
                });
            });
        
            // Fonction pour générer un FileList compatible (non natif)
            function createFileList(files) {
                const dataTransfer = new DataTransfer();
                files.forEach(file => dataTransfer.items.add(file));
                return dataTransfer.files;
            }
        </script>
  @endsection
@endsection
