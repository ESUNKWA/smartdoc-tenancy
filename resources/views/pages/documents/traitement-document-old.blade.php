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
                    <div class="col-lg-5 overflow-auto">
                        <div class="card">
                            <div class="card-header">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <span class="fs-sm fw-medium text-muted" >Transmit par:</span>
                                        <div class="fw-semibold mb-1"><span>{{ $document->partage[0]->emetteur_partage->name }} {{ $document->partage[0]->emetteur_partage->firstname }}</span></div>
                                        <div class="fs-sm fw-medium">le <b>{{ $document->created_at }}</b></div>
                                        <div class="fs-sm fw-medium text-muted">Fonction: <b>Product Designer</b></div>
                                    </div>
                                    <div class="col-lg-6">
                                        <span class="float-left" >Traitement à faire:</span>
                                        <textarea class="form-control" disabled>{{ $document->partage[0]->r_commentaire }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">

                                <div class="block-content block-content-full block-content-sm bg-body-light">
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

                                <form class="mt-4" action="{{ route('validation.document.partager') }}" method="POST">
                                    @csrf

                                    @foreach ($document->partage as $docPartager)
                                                
                                        @if ($docPartager->r_destinataire == Auth::user()->id)
                                            
                                        
                                            <div class="col-lg-12" hidden>
                                                <input type="number" name="id" value="{{ $docPartager->id }}">
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="mb-4">
                                                    <label class="form-label" for="statut">Statut <span class="text-danger">*</span></label>
                                                    <select class="select2 form-select" id="statut" name="statut" style="width: 100%;" data-placeholder="">
                                                    <option>--Selectionner le statut--</option>
                                                        <option value="valider" {{ $docPartager->r_status == 'valider' ? 'selected' : ''}}>Valider</option>
                                                        <option value="rejeter" {{ $docPartager->r_status == 'rejeter' ? 'selected' : ''}}>Rejeter</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-12">
                                                <label class="form-label" for="commentaire">Commentaire <span class="text-danger">*</span></label>
                                                <textarea class="form-control" name="commentaire" rows="3">@isset($docPartager->r_commentaire_destinataire)
                                                    {{ $docPartager->r_commentaire_destinataire}}
                                                @endisset</textarea>
                                            </div>
                                            <button type="submit" class="btn btn-primary mt-2" @if ($docPartager->r_status == 'valider' || $docPartager->r_status == 'rejeter') hidden @endif
                                                
                                            >Enregistrer</button>

                                        @endif
                                            
                                    @endforeach
                                    
                                    <div class="card-body">
                                        <h5 class="card-title">Signature</h5>
                                        <canvas id="signature-pad"
                                                style="border:1px solid #ccc; width:100%; height:200px;">
                                        </canvas>

                                        <input type="hidden" name="signature" id="signature">

                                        <div class="mt-2">
                                            <button type="button" id="clear-signature" class="btn btn-danger btn-sm">
                                                Effacer
                                            </button>

                                            <button type="button" id="save-signature" class="btn btn-success btn-sm">
                                                Signer
                                            </button>
                                        </div>

                                    </div>
                                    
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-7 overflow-auto">
                        <div class="content-wrapper">
                            <!-- tab-1  -->
                            <div id="tab-1" class="tabs-content active">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="block-content block-content-full block-content-sm bg-body-light">
                                            <div class="row">
                                                <div class="col-lg-6">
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
                                                </div>
                                                <div class="col-lg-6">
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
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>

$(document).ready(function(){

    var canvas = document.getElementById('signature-pad');
    var signaturePad = new SignaturePad(canvas);

    // Effacer signature
    $('#clear-signature').click(function(){
        signaturePad.clear();
    });

    // Enregistrer signature
    $('#save-signature').click(function(){

        if(signaturePad.isEmpty()){
            alert("Veuillez signer avant d'enregistrer");
            return;
        }

        var dataURL = signaturePad.toDataURL();

        $('#signature').val(dataURL);

        $('#form-signature').submit();
    });

});

</script>
@endsection
