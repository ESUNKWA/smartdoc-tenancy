@extends('layouts.backend')



@section('css')

  <!-- Page JS Plugins CSS -->
  <link rel="stylesheet" href="{{ asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') }}">
  <link rel="stylesheet" href="{{ asset('js/plugins/datatables-buttons-bs5/css/buttons.bootstrap5.min.css') }}">
  <link rel="stylesheet" href="{{ asset('js/plugins/datatables-responsive-bs5/css/responsive.bootstrap5.min.css') }}">
@endsection

@section('js')
  <!-- jQuery (required for DataTables plugin) -->
  <script src="{{ asset('js/lib/jquery.min.js') }}"></script>

  <!-- Page JS Plugins -->
  <script src="{{ asset('js/plugins/datatables/dataTables.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-responsive-bs5/js/responsive.bootstrap5.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons/dataTables.buttons.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons-bs5/js/buttons.bootstrap5.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons-jszip/jszip.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons-pdfmake/pdfmake.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons-pdfmake/vfs_fonts.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons/buttons.print.min.js') }}"></script>
  <script src="{{ asset('js/plugins/datatables-buttons/buttons.html5.min.js') }}"></script>

  <!-- Page JS Code -->
  @vite(['resources/js/pages/datatables.js'])
@endsection

@section('content')

  <!-- Page Content -->
  <div class="content">
    <div class="block block-rounded">
      <div class="block-header block-header-default">
        <h3 class="block-title">
          Liste des documents partagés
        </h3>


      </div>
      <div class="block-content block-content-full">

        <form class="row row-cols-lg-auto g-3 align-items-center" action="{{ route('check.document.partage') }}" method="GET">
            @csrf

                <div class="col-lg-4">
                        <label class="form-label">Rechercher les documents que j'ai:</label>
                        <div class="space-x-2">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="partager" name="checkdoc" value="partager" >
                                <label class="form-check-label" for="partager">Partagés</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="recu" name="checkdoc" value="recu">
                                <label class="form-check-label" for="recu">Réçu</label>
                            </div>
                        </div>
                </div>
                <div class="col-lg-4" >
                    <label class="form-label text-white" for="dossier">Dossiers de stockage</label>
                    <button type="submit" class="btn btn-primary">Recherche</button>
                </div>

        </form>
        <div class="clearfix">&nbsp;</div>
        <!-- DataTables init on table by adding .js-dataTable-full class, functionality is initialized in js/pages/tables_datatables.js -->
        <table class="table table-bordered table-striped table-vcenter js-dataTable-buttonsu mt-4wéaq">
            <caption style="caption-side: top;
            text-align: left;
            padding-bottom: 10px;
            font-weight: bold;" >@isset($title) {{ $title }} @endisset</caption>
            <thead>
            <tr>
              <th class="text-center" style="width: 30%;"><i class="fa fa-users"></i>&nbsp;Collaborations</th>
              <th class="text-center" hidden>Destinataire</th>
              <th class="text-center">Document</th>
              <th class="d-none d-sm-table-cell">Traitement à faire</th>
              <th class="d-none d-sm-table-cell" style="width: 15%;" >Status</th>
              <th style="width: 10%;">Action</th>
            </tr>
          </thead>
          <tbody>
            @isset($documents)
                @foreach ($documents as $document)

                    <tr>
                        <td class="text-left">
                            <a href="#" title="Source du document">{{ $document->emetteur_partage->name }} {{ $document->emetteur_partage->firstname }}</a>
                            &nbsp;<i class="fa fa-arrow-right"></i>&nbsp;<a href="#" title="Destinataire">{{ $document->destinateur_partage->name }} {{ $document->destinateur_partage->firstname }}</a>

                        </td>
                        <td class="text-left" hidden><i class="fa fa-user"></i>&nbsp;<a href="#">{{ $document->destinateur_partage->name }} {{ $document->destinateur_partage->firstname }}</a></td>
                        <td class="text-left">{{ $document->document->r_libelle }}</td>
                        <td class="fw-semibold">{{ $document->r_commentaire }}</td>
                        <td class="fw-semibold">
                            @if ($document->r_status == 'valider')
                                <span class="badge bg-success">Validé</span>
                            @elseif ($document->r_status == 'en attente')
                                <span class="badge bg-warning">En attente de traitement</span>
                            @else
                                <span class="badge bg-danger">Rejeté</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="btn-group">
                                <a type="button" class="btn btn-sm btn-primary" href="{{ route('traitement.document', ['id_document' => $document->id]) }}"
                                    data-bs-toggle="tooltip" title="Traiter le document" @if ($whereclause == 'r_envoyer_par')
                                        hidden
                                    @endif>
                                    <i class="fa fa-file-lines"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @endisset

          </tbody>
        </table>
      </div>
    </div>
  </div>
  <!-- END Page Content -->
@endsection
