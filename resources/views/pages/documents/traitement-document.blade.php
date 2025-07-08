@extends('layout.master')
@section('title', 'Traitement document')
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
                        Traitement du document [ <b>{{ $document->document->r_libelle }}</b> ]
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

                    </div>
                </div>

                <!-- Filemanager start -->
                <div class="row">
                    <div class="col-lg-4 col-xxl-3">
                        <div class="card">
                            <div class="card-header">
                                <h5>Dossiers</h5>
                            </div>
                            <div class="card-body">

                                <div class="block-content block-content-full block-content-sm bg-body-light">
                                    <span class="fs-sm fw-medium text-muted" >Transmit par:</span>
                                    <div class="fw-semibold mb-1"><span>{{ $document->emetteur_partage->name }} {{ $document->emetteur_partage->firstname }}</span></div>
                                    <div class="fs-sm fw-medium">le <b>{{ $document->created_at }}</b></div>
                                    <div class="fs-sm fw-medium text-muted">Fonction: <b>Product Designer</b></div>
                                    <div class="col-lg-12">
                                        <span class="float-left" >Traitement à faire:</span>
                                        <textarea class="form-control" disabled>{{ $document->r_commentaire }}</textarea>
                                    </div>

                                    <div class="mt-4" id="accordion" role="tablist" aria-multiselectable="true">
                                        <div class="block block-bordered block-rounded mb-2">
                                          <div class="block-header" role="tab" id="accordion_h1">
                                            <a class="fw-semibold" data-bs-toggle="collapse" data-bs-parent="#accordion" href="#accordion_q1" aria-expanded="true" aria-controls="accordion_q1">Emplacement physique</a>
                                          </div>
                                          <div id="accordion_q1" class="collapse show" role="tabpanel" aria-labelledby="accordion_h1" data-bs-parent="#accordion">
                                            <div class="block-content">
                                                <span class="fs-sm fw-medium text-muted" ><i class="fa fa-home"></i> &nbsp;Localisation:</span>
                                                <div class="fw-semibold mb-1">{{ $conteneur->emplacement_physqiue->r_localisation }} </div>

                                                <div class="clearfix">&nbsp;</div>

                                                <span class="fs-sm fw-medium text-muted" ><i class="fa fa-align-justify"></i> &nbsp;Rayon:</span>
                                                <div class="fw-semibold mb-1">{{ $conteneur->emplacement_physqiue->r_nom }} </div>

                                                <div class="clearfix">&nbsp;</div>

                                                <span class="fs-sm fw-medium text-muted" ><i class="fa fa-folder-open"></i> &nbsp;Boîte d'archive:</span>
                                                <div class="fw-semibold mb-1">{{ $conteneur->r_nom }} </div>
                                            </div>
                                          </div>
                                        </div>
                                    </div>
                                </div>

                                <form class="mt-4" action="{{ route('validation.document.partager') }}" method="POST">
                                    @csrf
                                    <div class="col-lg-12" hidden>
                                    <input type="number" name="id" value="{{ $document->id }}">
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="mb-4">
                                            <label class="form-label" for="statut">Statut <span class="text-danger">*</span></label>
                                            <select class="select2 form-select" id="statut" name="statut" style="width: 100%;" data-placeholder="">
                                            <option>--Selectionner le statut--</option>
                                                <option value="valider" {{ $document->r_status == 'valider' ? 'selected' : ''}}>Valider</option>
                                                <option value="rejeter" {{ $document->r_status == 'rejeter' ? 'selected' : ''}}>Rejeter</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label class="form-label" for="commentaire">Commentaire <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="commentaire" rows="3">@isset($document->r_commentaire_destinataire)
                                            {{ trim($document->r_commentaire_destinataire) }}
                                        @endisset</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary mt-2" @if ($document->r_status !== 'en attente')
                                        hidden
                                    @endif >Enregistrer</button>

                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-xxl-9">
                        <div class="content-wrapper">
                            <!-- tab-1  -->
                            <div id="tab-1" class="tabs-content active">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="block-content block-content-full block-content-sm bg-body-light">
                                            <span><small><b>{{ $document->document->created_at }}</b></small></span>
                                            <span class="float-end" > <small> <span class="badge bg-info" >{{ $document->document->r_num_doc }}</span></small></span>
                                        </div>
                                    </div>
                                    <div class="card-body" id="rename_keybody">
                                        <blockquote class="blockquote mb-0">
                                            <iframe src=" @isset ($document->document)
                                            {{ asset('storage/'.$document->document->r_chemin) }}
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

    <!-- select2 -->
    <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>


    <!--js-->
    <script src="{{asset('assets/js/select.js')}}"></script>

    <script src="{{ asset('js/jsscript.js') }}" ></script>
    <script src="{{ asset('js/jsscript_selct2.js') }}" ></script>

<!-- Page JS Plugins -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/nestable2/1.6.0/jquery.nestable.min.js" ></script>

@endsection
