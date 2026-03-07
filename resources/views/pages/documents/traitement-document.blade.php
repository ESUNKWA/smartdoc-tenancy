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
                        Traitement du document [ <b>{{ $document->r_libelle }} - Ref: {{ $document->r_num_doc }}</b> ]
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

                    <!-- COLONNE GAUCHE : INFORMATIONS + VALIDATION -->
                    <div class="col-lg-5">

                        <!-- INFORMATION EMETTEUR -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <strong>Informations de transmission</strong>
                            </div>

                            <div class="card-body">

                                <p class="text-muted mb-1">Transmis par</p>
                                <strong>
                                    {{ $document->partage[0]->emetteur_partage->name }}
                                    {{ $document->partage[0]->emetteur_partage->firstname }}
                                </strong>

                                <div class="mt-2">
                                    <span class="text-muted">Date :</span>
                                    {{ $document->created_at->format('d/m/Y à H:i') }}
                                </div>

                                <hr>

                                <label class="text-muted">Traitement à faire</label>
                                <textarea class="form-control" disabled>
                                {{ $document->partage[0]->r_commentaire }}
                                </textarea>

                            </div>
                        </div>


                        <!-- LOCALISATION -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <strong>Localisation du document</strong>
                            </div>

                            <div class="card-body">

                                <p>
                                    <i class="fa fa-home"></i>
                                    <span class="text-muted">Localisation :</span>
                                </p>

                                <p>
                                    <i class="fa fa-align-justify"></i>
                                    <span class="text-muted">Rayon :</span>
                                </p>

                                <p>
                                    <i class="fa fa-folder-open"></i>
                                    <span class="text-muted">Boîte d'archive :</span>
                                </p>

                            </div>
                        </div>


                        <!-- FORMULAIRE VALIDATION -->
                        <div class="card mb-3">

                            <div class="card-header">
                                <strong>Validation du document</strong>
                            </div>

                            <div class="card-body">

                                <form action="{{ route('validation.document.partager') }}" method="POST">
                                    @csrf

                                    @foreach ($document->partage as $docPartager)

                                        @if ($docPartager->r_destinataire == Auth::user()->id)

                                            <input type="hidden" name="id" value="{{ $docPartager->id }}">

                                            <div class="mb-3">
                                                <label class="form-label">Statut</label>

                                                <select class="form-select" name="statut">

                                                    <option>-- Selectionner --</option>

                                                    <option value="valider"
                                                        {{ $docPartager->r_status == 'valider' ? 'selected' : '' }}>
                                                        Valider
                                                    </option>

                                                    <option value="rejeter"
                                                        {{ $docPartager->r_status == 'rejeter' ? 'selected' : '' }}>
                                                        Rejeter
                                                    </option>

                                                </select>
                                            </div>

                                            <div class="mb-3">

                                                <label class="form-label">Commentaire</label>

                                                <textarea class="form-control"
                                                        name="commentaire"
                                                        rows="3">

                                            {{ $docPartager->r_commentaire_destinataire }}

                                                </textarea>

                                            </div>


                                            <!-- SIGNATURE -->
                                            <div class="mb-3">

                                                <label class="form-label">Signature</label>

                                                <canvas id="signature-pad"
                                                        style="border:1px solid #ccc;width:100%;height:200px;">
                                                </canvas>

                                                <input type="hidden"
                                                    name="signature"
                                                    id="signature">

                                                <div class="mt-2">

                                                    <button type="button"
                                                            id="clear-signature"
                                                            class="btn btn-sm btn-danger">
                                                        Effacer
                                                    </button>

                                                    <button type="button"
                                                            id="save-signature"
                                                            class="btn btn-sm btn-success">
                                                        Signer
                                                    </button>

                                                </div>

                                            </div>


                                            <button type="submit"
                                                    class="btn btn-primary w-100"
                                                    @if ($docPartager->r_status == 'valider' || $docPartager->r_status == 'rejeter') hidden @endif>

                                                Enregistrer la validation

                                            </button>

                                        @endif

                                    @endforeach

                                </form>

                            </div>
                        </div>

                    </div>



                    <!-- COLONNE DROITE : DOCUMENT -->
                    <div class="col-lg-7">
                        
                        <div class="card">

                            <div class="card-header d-flex justify-content-between">
                                
                                <h5 class="card-title mb-0">Fichiers du document</h5>
                                <ul>

                                    @foreach ($document->files as $file)
                                        <li>
                                            <a href="javascript:void(0);"
                                            class="file-link"
                                            data-file="{{ asset('storage/' . $file->r_chemin) }}">
                                                <i class="fa-solid fa-file"></i>
                                                {{ $file->r_nom_fichier }} &nbsp;&nbsp;<i class="fa-solid fa-eye text-secondary"></i>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                               
                            </div>

                            <div class="card-body">

                                <iframe id="documentViewer"
                                    style="border: 1px solid #ddd;"
                                    width="100%"
                                    height="650px">
                                </iframe>

                                <hr>
                                
                                <table>
                                    <tr class="align-top" >
                                    @forelse ($document->partage as $doc)
                                        <td class="align-top" width="45%">

                                            <div>
                                                <strong>
                                                    <i class="fa-solid fa-user fa-fw"></i> {{ $doc->destinateur_partage->name }}
                                                    {{ $doc->destinateur_partage->firstname }} &nbsp;
                                                    @if ($doc->r_status == 'valider')
                                                        <i class="fa-solid fa-check-circle fa-fw text-success" title="Validé"></i>
                                                    @elseif ($doc->r_status == 'en attente')
                                                        <i class="fa-solid fa-clock fa-fw text-warning" title="En attente de traitement"></i>
                                                    @else
                                                        <i class="fa-solid fa-times-circle fa-fw text-danger" title="Rejeté"></i>
                                                    @endif
                                                </strong>
                                            </div>

                                            @if (!empty($doc->r_date_signature))
                                                <small class="text-muted">le : {{ \Carbon\Carbon::parse($doc->r_date_signature)->format('d/m/Y H:i') }}</small>
                                            @else
                                                <small class="text-muted">Non signé</small>
                                            @endif

                                            <div class="mt-2">
                                                @if(!empty($doc->r_signature))
                                                    <img src="{{ asset('storage/'.$doc->r_signature) }}"
                                                        alt="Signature"
                                                        style="width:150px;border:1px solid #ddd;padding:3px;border-radius:4px;">
                                                @else
                                                    <span class="badge bg-warning">Non signé</span>
                                                @endif
                                            </div>

                                        </td>
                                        
                                    @empty
                                        <td class="text-center">
                                            <span class="badge bg-secondary">Aucun partage</span>
                                        </td>
                                    @endforelse
                                </tr>
                                </table>
                                   
                                    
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
        alert("Signature effacée");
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


/* Afficher les documents dans l'iframe */
$('.file-link').click(function() {
        var fileUrl = $(this).data('file');
        $('#documentViewer').attr('src', fileUrl);
    });
</script>
@endsection
