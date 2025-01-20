@extends('layouts.backend')

@section('css')
    <!-- Select 2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

@endsection

@section('js')
    <script src="{{ asset('js/lib/jquery.min.js') }}"></script>
    <script src="{{ asset('js/jsscript.js') }}"></script>

    <!-- Select 2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" defer></script>
    <script src="{{ asset('js/jsscript_selct2.js') }}" defer></script>
@endsection

@section('content')

    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">
                Traitement du document [ <b>{{ $document->document->r_libelle }}</b> ]
                </h3>
                <x-btnretour url="{{ route('show.partage.document') }}" ></x-btnretour>

            </div>
            <div class="block-content block-content-full">
                <div class="row">

                    <div class="col-lg-5">

                        <div class="block block-rounded">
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

                                                <span class="fs-sm fw-medium text-muted" ><i class="fa fa-align-justify"></i> &nbsp;Emplacement:</span>
                                                <div class="fw-semibold mb-1">{{ $conteneur->emplacement_physqiue->r_nom }} </div>

                                                <div class="clearfix">&nbsp;</div>

                                                <span class="fs-sm fw-medium text-muted" ><i class="fa fa-folder-open"></i> &nbsp;Conteneur:</span>
                                                <div class="fw-semibold mb-1">{{ $conteneur->r_nom }} </div>
                                            </div>
                                          </div>
                                        </div>
                                    </div>
                            </div>
                        </div>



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

                    <div class="col-lg-7">
                        <div class="block block-rounded">
                            <div class="block-content block-content-full block-content-sm bg-body-light">
                                <span><small><b>{{ $document->document->created_at }}</b></small></span>
                                <span class="float-end" > <small> <span class="badge bg-info" >{{ $document->document->r_num_doc }}</span></small></span>
                            </div>
                        </div>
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

@endsection
