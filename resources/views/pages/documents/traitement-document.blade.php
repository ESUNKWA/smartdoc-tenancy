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
                        Traitement du document [ <b>{{ $document->r_libelle }}</b> ]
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
                    <div class="col-lg-4 overflow-auto">
                        <div class="card">
                            <div class="card-header">
                                <h5>Dossiers</h5>
                            </div>
                            <div class="card-body">

                                <div class="block-content block-content-full block-content-sm bg-body-light">
                                    <span class="fs-sm fw-medium text-muted" >Transmit par:</span>
                                    <div class="fw-semibold mb-1"><span></span></div>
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
                                                <div class="fw-semibold mb-1"> </div>

                                                <div class="clearfix">&nbsp;</div>

                                                <span class="fs-sm fw-medium text-muted" ><i class="fa fa-align-justify"></i> &nbsp;Rayon:</span>
                                                <div class="fw-semibold mb-1"> </div>

                                                <div class="clearfix">&nbsp;</div>

                                                <span class="fs-sm fw-medium text-muted" ><i class="fa fa-folder-open"></i> &nbsp;Boîte d'archive:</span>
                                                <div class="fw-semibold mb-1"> </div>
                                            </div>
                                          </div>
                                        </div>
                                    </div>
                                </div>

                                <form class="mt-4" action="{{ route('validation.document.partager') }}" method="POST">
                                    @csrf
                                    <div class="col-lg-12" hidden>
                                        @foreach ($document->partage as $partage)
                                                
                                            @if ($partage->r_destinataire == Auth::user()->id)
                                                <input type="number" name="id" value="{{ $partage->id }}">
                                            @endif
                                               
                                        @endforeach
                                        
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
                                    <button type="submit" class="btn btn-primary mt-2" @if ()
                                        
                                    @endif >Enregistrer</button>

                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 overflow-auto">
                        <div class="content-wrapper">
                            <!-- tab-1  -->
                            <div id="tab-1" class="tabs-content active">
                                <div class="card">
                                    <div class="card-body" id="rename_keybody">
                                        @if ($document->partage)
                                            @foreach ($document->partage as $partage)
                                                <span>{{ $partage->destinateur_partage->name }} {{ $partage->destinateur_partage->firstname }}</span>
                                                @if ($partage->r_status == 'valider')
                                                    <i class="fa-solid fa-check-circle fa-fw text-success" title="Validé"></i>
                                                @elseif ($partage->r_status == 'en attente')
                                                    <i class="fa-solid fa-clock fa-fw text-warning" title="En attente de traitement"></i>
                                                @else
                                                    <i class="fa-solid fa-times-circle fa-fw text-danger" title="Rejeté"></i>
                                                @endif
                                                <br>
                                            @endforeach
                                        @else
                                            <span class="text-muted">Aucun destinataire</span>
                                        @endif
                                        <hr>
                                        @if ($document->files)
                                            @foreach ($document->files as $file)
                                                <i class="fa-solid fa-file fa-fw"></i> <a href="{{ asset('storage/' . $file->r_chemin) }}" target="_blank">{{ $file->r_nom_fichier }}</a><br>
                                            @endforeach
                                        @else
                                            <span class="text-muted">Aucun fichier</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="col-lg-5 overflow-auto">
                        <div class="content-wrapper">
                            <!-- tab-1  -->
                            <div id="tab-1" class="tabs-content active">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="block-content block-content-full block-content-sm bg-body-light">
                                            <span><small><b>{{ $document->created_at }}</b></small></span>
                                            <span class="float-end" > <small> <span class="badge bg-info" >{{ $document->r_num_doc }}</span></small></span>
                                        </div>
                                    </div>
                                    <div class="card-body" id="rename_keybody">
                                        <blockquote class="blockquote mb-0">
                                            <iframe src=" @isset ($document->document)
                                            {{ asset('storage/'.$document->r_chemin) }}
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
