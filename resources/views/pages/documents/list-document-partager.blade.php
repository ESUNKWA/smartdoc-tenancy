@extends('layout.master')
@section('title', 'Documents partagés')
@section('css')
    <!--font-awesome-css-->
    <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome/css/all.css')}}">

    <!-- Data Table css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/datatable/jquery.dataTables.min.css')}}">
@endsection

@section('main-content')

  <!-- Page Content -->
  <div class="container-fluid">

        <div class="row">
            <!-- Default Datatable start -->
            <div class="col-12">
                <div class="card ">
                    <div class="card-header">
                        <form class="row row-cols-lg-auto g-3 align-items-center mt-2" action="{{ route('check.document.partage') }}" method="GET">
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
                        <h5> Liste des documents partagés</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="app-datatable-default overflow-auto ">
                            <table id="example" class="display app-data-table default-data-table">
                                <caption style="caption-side: top;
                                    text-align: left;
                                    padding-bottom: 10px;
                                    font-weight: bold;" >@isset($title) {{ $title }} @endisset</caption>
                                <thead>
                                <tr>
                                    <th class="" style=""><i class="fa fa-user"></i>&nbsp;Emetteur</th>
                                    <th class="" style=""><i class="fa fa-users"></i>&nbsp;Collaborations</th>
                                    <th class="">Document</th>
                                    <th class="d-none d-sm-table-cell">Traitement à faire</th>
                                    <th class="d-none d-sm-table-cell" style="" >Status</th>
                                    <th style="width: 10%;">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @isset($documents)
                                        @foreach ($documents as $document)
                                      
                                            <tr>
                                                <td class="text-left">
                                                    aa
                                                </td>
                                                <td class="text-left"></td>
                                                <td class="fw-semibold">{{ $document->r_libelle }}</td>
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
            </div>
            <!-- Default Datatable end -->


        </div>
  </div>
  <!-- END Page Content -->
@endsection


@section('script')

    <!-- data table js -->
    <script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>

    <!-- js-->
    <script src="{{asset('assets/js/data_table.js')}}"></script>
@endsection
