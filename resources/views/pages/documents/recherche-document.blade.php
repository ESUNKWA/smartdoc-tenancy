@extends('layout.master')
@section('title', 'Recherche avancée')
@section('css')
    <!--font-awesome-css-->
    <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome/css/all.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/select/select2.min.css')}}">

{{--       <link rel="stylesheet" href="{{ asset('assets/js/nestable2/jquery.nestable.min.css') }}">
 --}}
@endsection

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

                            <form class="row-cols-lg-auto g-3 align-items-center mt-2" action="{{ route('recherche.document') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-5 mb-4">
                                        <label class="form-label" for="libelle">Recherche avancée<span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="libelle" name="libelle" autocomplete="off"
                                        placeholder="titre, nom de fichier">
                                    </div>
                                    <div class="col-lg-2 mb-4">
                                        <label class="form-label" for="date_debut">Période du <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="date_debut" name="date_debut" placeholder="">

                                    </div>
                                    <div class="col-lg-2 mb-4">
                                        <label class="form-label" for="date_fin">Au <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="date_fin" name="date_fin" placeholder="">

                                    </div>
                                    <div class="col-lg-3" >
                                        <label class="form-label text-white" for="dossier">Dossiers de stockage</label><br>
                                        <button type="submit" class="btn btn-primary btn-md"><i class="fa fa-search" ></i>&nbsp;Recherche</button>
                                    </div>
                                </div>
                            </form>

                            <form method="GET" action="{{ route('recherche.avancee.get') }}" class="row mb-4">
                                @csrf
                                <div class="col-md-3">
                                    <select name="service_id" class="form-control">
                                        <option value="">Tous les services</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}">{{ $service->r_nom }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <select name="type_id" class="form-control">
                                        <option value="">Tous les types</option>
                                        @foreach($typedocs as $type)
                                            <option value="{{ $type->id }}">{{ $type->r_libelle }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <select name="user_id" class="form-control">
                                        <option value="">Tous les auteurs</option>
                                       
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <input type="date" name="date_from" class="form-control mb-2">
                                    <input type="date" name="date_to" class="form-control">
                                </div>

                                <div class="col-md-12 mt-2">
                                    <button class="btn btn-primary">Filtrer</button>
                                </div>
                            </form>
                        </div>


                    </div>
                </div>

               @if($documents && $documents->count())

                    @foreach($documents as $doc)

                        <div class="mb-3 border p-2 rounded">

                            <h6 class="fw-bold">
                                📄 {{ $doc->r_libelle }}
                            </h6>

                            <small class="text-muted">
                                📍 {{ $doc->dossier->full_path }}
                            </small>

                        </div>

                    @endforeach

                @else
                    <div class="alert alert-info">
                        Veuillez effectuer une recherche pour afficher les documents.
                    </div>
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
                    {{-- <form action="{{ route('partage.document') }}" method="POST">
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
                    </form> --}}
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
