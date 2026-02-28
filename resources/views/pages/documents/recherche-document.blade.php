@extends('layout.master')
@section('title', 'Recherche avancée')
@section('css')
    <!--font-awesome-css-->
    <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome/css/all.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/select/select2.min.css')}}">

{{--       <link rel="stylesheet" href="{{ asset('assets/js/nestable2/jquery.nestable.min.css') }}">
 --}}
 
@endsection

<style>
    .folder-icon {
        color: #f4b400;
        transition: 0.2s;
    }
    .app-line-breadcrumbs a {
        color: #d75905;
        text-decoration: none;
        font-weight: 500;
    }
</style>

@section('main-content')

  <!-- Page Content -->
  <div class="container-fluid">
        <div class="row">
            <!-- Default Datatable start -->
            <div class="col-12">
                <div class="card ">
                    <div class="card-header">
                        <h5>Recherche avancée</h5>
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

                            <form method="GET" action="{{ route('recherche.avancee.get') }}" class="row mb-4">
                                @csrf

                                    

                                <div class="col-md-4">
                                    <select name="service_id" class="form-control">
                                        <option value="">Tous les services</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}">{{ $service->r_nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <select name="type_id" class="form-control">
                                        <option value="">Tous les types</option>
                                        @foreach($typedocs as $type)
                                            <option value="{{ $type->id }}">{{ $type->r_libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2">
                                    <input type="date" name="date_from" class="form-control mb-2">
                                </div>
                                <div class="col-md-2">
                                    <input type="date" name="date_to" class="form-control">
                                </div>

                                <div class="col-md-10">
                                    <input type="text" name="search" class="form-control" placeholder="recherche avancée">
                                </div>

                                <div class="col-md-2 mt-0">
                                    <button class="btn btn-primary float-end"><i class="fa-solid fa-search fa-fw"></i> &nbsp; Réchercher</button>
                                </div>
                            </form>
                        </div>


                        <hr>

                        @if($documents && $documents->count())

                            @if(isset($documents) && $documents->count())
                                   
                                <div class="row">

                                    <div class="col-md-5" >

                                        <div class="event-container slide" style="overflow-y:auto; height:770px;">
                                            @foreach($documents as $doc)


                                                <div class="event-box mt-4 m-4">

                                                    @if($doc->dossier)
                                                        <ul class="app-line-breadcrumbs mb-2" >
                                                            <li>
                                                                <a href="{{ route('folders.list') }}">
                                                                    <i class="ph-duotone ph-folder f-s-16"></i> Explorateur
                                                                </a>
                                                            </li>

                                                            @foreach($doc->dossier->getBreadcrumb() as $crumb)
                                                                <span class="separator"> &gt; </span>
                                                                <li>
                                                                    <a href="{{ route('folders.show', $crumb) }}">
                                                                        <i class="ph-duotone ph-folder"></i> {{ $crumb->r_nom }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                        
                                                    @endif
                                                    
                                                    <div class="row" >
                                                        <div class="col-md-6" >
                                                            <h6 class="mb-0"><i class="fa-solid fa-file fa-fw"></i> &nbsp;Libellé: {{ $doc->r_libelle }}</h6> <a hidden href="{{ route('document.edit', ['document' => $doc->id ]) }}" type="button" class="btn btn-primary" >Editer</a>
                                                        </div>
                                                       {{--  <div class="col-md-6 " >
                                                            <h6 class="mb-0 float-end">Service: {{ $doc->dossier?->service?->r_nom }}</h6>
                                                        </div> --}}
                                                    </div>
                                                    
                                                    <p class="mb-0 text-secondary f-s-13">
                                                        Code : <strong>{{ $doc->r_num_doc }}</strong>
                                                    </p>
                                                    <p class="mb-0 text-secondary f-s-13">
                                                         <small class="text-muted">
                                                            <mark>Type : {{ $doc->documentType->r_libelle ?? '-' }} |
                                                            Service : {{ $doc->dossier->service->r_nom ?? '-' }} |
                                                            Auteur : {{ $doc->user->name ?? '-' }}  {{ $doc->user->firstname ?? '-' }} |
                                                            Date : {{ $doc->created_at->format('d/m/Y à H:i') }}</mark>
                                                        </small>
                                                    </p>

                                                    {{-- <p class="f-s-13 text-end mb-0">
                                                        <span>Saisi par: {{ $doc->user->name }} {{ $doc->user->firstanme }}<span><br>
                                                        <i class="ti ti-calendar-event me-1"></i>{{ $doc->created_at }}
                                                    </p> --}}


                                                    <div class="card-body">
                                                        <ul class="nav nav-tabs tab-outline-primary" id="Outline" role="tablist">
                                                            <li class="nav-item" role="presentation">
                                                                <button class="nav-link active" id="connect-tab-{{ $doc->id }}" data-bs-toggle="tab"
                                                                        data-bs-target="#connect-tab-pane-{{ $doc->id }}" type="button" role="tab" aria-controls="connect-tab-pane"
                                                                        aria-selected="true">Voir les fichiers</button>
                                                            </li>
                                                            <li class="nav-item" role="presentation">
                                                                <button class="nav-link" id="discover-tab-{{ $doc->id }}" data-bs-toggle="tab"
                                                                        data-bs-target="#discover-tab-pane-{{ $doc->id }}" type="button" role="tab" aria-controls="discover-tab-pane"
                                                                        aria-selected="false">Méta-données</button>
                                                            </li>
                                                            {{-- <li class="nav-item" role="presentation">
                                                                <button class="nav-link" id="order-tab-{{ $doc->id }}" data-bs-toggle="tab" data-bs-target="#order-tab-pane-{{ $doc->id }}"
                                                                        type="button" role="tab" aria-controls="order-tab-pane" aria-selected="false">Orders</button>
                                                            </li> --}}
                                                        </ul>
                                                        <div class="tab-content" id="OutlineContent">
                                                            <div class="tab-pane fade show active" id="connect-tab-pane-{{ $doc->id }}" role="tabpanel"
                                                                aria-labelledby="connect-tab" tabindex="0">
                                                                <ul>
                                                                    @foreach($doc->files as $value)
                                                                        <li onclick='showDocument(@json($value), @json($doc))' style="cursor:pointer;" class="mb-2">
                                                                            <i class="ph-duotone ph-file-text text-success fs-18"></i>
                                                                            &nbsp;{{ $value->r_nom_fichier }}
                                                                        </li>
                                                                    @endforeach
                                                                    
                                                                </ul>
                                                            </div>
                                                            <div class="tab-pane fade" id="discover-tab-pane-{{ $doc->id }}" role="tabpanel" aria-labelledby="discover-tab"
                                                                tabindex="0">
                                                                @isset($doc->documentType->formFields)

                                                                    <div class="alert alert-border-primary" role="alert">
                                                                        <div class="row">
                                                                            @foreach($doc->documentType->formFields as $field)

                                                                                @php
                                                                                    $value = $doc->fieldValues
                                                                                        ->where('form_field_id', $field->id)
                                                                                        ->first()?->value;
                                                                                @endphp
                                                                                
                                                                                <div class="col-md-6 mb-2">
                                                                                    <label class="fw-bold">{{ $field->label }}</label>

                                                                                    @switch($field->type)

                                                                                        @case('text')
                                                                                                <input type="text"
                                                                                                class="form-control"
                                                                                                value="{{ is_numeric($value) ? number_format($value, 0, ',', ' ') : $value }}"
                                                                                                readonly>
                                                                                            @break

                                                                                        @case('textarea')
                                                                                            <textarea class="form-control" readonly>{{ $value ?? '' }}</textarea>
                                                                                            @break

                                                                                        @case('date')
                                                                                            <input type="date"
                                                                                                class="form-control"
                                                                                                value="{{ $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : '' }}"
                                                                                                readonly>
                                                                                            @break

                                                                                        @case('number')
                                                                                            <input type="number"
                                                                                                class="form-control"
                                                                                                value="{{ $value ?? '' }}"
                                                                                                readonly>
                                                                                            @break

                                                                                        @case('select')
                                                                                            <select class="form-control" disabled>
                                                                                                @foreach(json_decode($field->options) as $option)
                                                                                                    <option value="{{ $option }}"
                                                                                                        {{ $value == $option ? 'selected' : '' }}>
                                                                                                        {{ $option }}
                                                                                                    </option>
                                                                                                @endforeach
                                                                                            </select>
                                                                                            @break

                                                                                    @endswitch
                                                                                </div>

                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                @endisset
                                                            </div>
                                                            {{-- <div class="tab-pane fade" id="order-tab-pane-{{ $doc->id }}" role="tabpanel" aria-labelledby="order-tab"
                                                                tabindex="0">
                                                                lorem
                                                            </div> --}}
                                                        </div>
                                                    </div>

                                                    
                                                </div>
                                            @endforeach
                                        </div>

                                    </div>

                                    <div class="col-md-7" >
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
                                                                    <button class="accordion-button bg-dark text-white" type="button" data-bs-toggle="collapse"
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
                                                                                    <p id="localisation" ><p>
                                                                                </div>

                                                                                <div class="clearfix">&nbsp;</div>

                                                                                <span class="fs-sm fw-medium text-muted" ><i class="fa fa-align-justify"></i> &nbsp;Rayon:</span>
                                                                                <div class="fw-semibold mb-1">
                                                                                    <p id="rayon" ><p>
                                                                                </div>

                                                                                <div class="clearfix">&nbsp;</div>

                                                                                <span class="fs-sm fw-medium text-muted" ><i class="fa fa-folder-open"></i> &nbsp;Boîte d'archive:</span>
                                                                                <div class="fw-semibold mb-1">
                                                                                    <p id="boite_archive" ><p>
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

                        @else
                            <div class="alert alert-info">
                                Veuillez effectuer une recherche pour afficher les documents.
                            </div>
                        @endif


                    </div>
                </div>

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
{{--     <script src="https://cdnjs.cloudflare.com/ajax/libs/nestable2/1.6.0/jquery.nestable.min.js" ></script>
 --}}@endsection
