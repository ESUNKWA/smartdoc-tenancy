@extends('layout.master')
@section('title', 'Modification document')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/select/select2.min.css')}}">
@endsection
@section('main-content')

<div class="container-fluid">

    <!-- Form Validation start -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-column gap-2">
                    <h5 class="text-warning" >Modification du document [ {{ $document->r_libelle }} ]</h5>

                </div>
                <div class="card-body">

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


                    <form class="row g-3 needs-validation" action="{{ route('document.update', ['document' => $document->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="col-md-4">
                            <label class="form-label" for="dossier">Dossiers principal <span class="text-danger">*</span></label>
                            <select class="select-basic-multiple-four w-100 select_primary form-control" id="dossier" name="dossier" style="width: 100%;" >
                              <option></option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                @foreach ($dossiers as $dossier)
                                    <option value="{{ $dossier }}" class="test" data-id="{{ $dossier }}"
                                    {{ old('r_nom', optional($dossier)->id) == $document->r_dossier ? 'selected' : '' }}>{{ $dossier->r_nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                                <label class="form-label" for="sousdossiers">sous-dossiers <span class="text-danger">*</span></label>
                                <select class="select-basic-multiple-four w-100 select_primary" id="sousdossiers" name="sousdossiers" style="width: 100%;" data-placeholder="">

                                </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="libelle">Libellé du document <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="libelle" name="libelle" placeholder="" value="{{ $document->r_libelle }}">

                        </div>

                        <div class="col-md-6">
                            <label for="emplacement" class="form-label">Emplacement physique </label>
                            <select class="select-basic-multiple-four w-100 select_primary " id="emplacement" name="emplacement" style="width: 100%;" data-placeholder="">
                                <option></option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                @foreach ($emplacements as $emplacement)
                                    <option value="{{ $emplacement }}" class="" data-id="{{ $emplacement }}"
                                    {{ old('r_nom', optional($dossier)->id) == $document->r_dossier ? 'selected' : '' }}>{{ $emplacement->r_nom }}</option>

                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label" for="conteneur">Conteneur <span class="text-danger">*</span></label>
                            <select class="select-basic-multiple-four w-100 select_primary" id="conteneur" name="conteneur" style="width: 100%;" data-placeholder="">
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="fichier">Charger le document <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="fichier" name="fichier" >

                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="version">Version <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="version" name="version" placeholder="version">

                        </div>
                        <div class="col-md-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description"
                                autocomplete="off" value="">{{ old('description', optional($document)->r_description) }}</textarea>

                        </div>

                        <div class="col-lg-6">
                                <label class="form-label">Accéssibilité</label>
                                <div class="space-x-2">
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="accessibilite1" name="accessibilite"
                                    value="prive" @if ($document->r_accessibilite == 'prive')
                                        @checked(true)
                                    @endif >
                                    <label class="form-check-label" for="accessibilite1">Privé</label>
                                  </div>
                                  <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="accessibilite2" name="accessibilite"
                                    value="public" @if ($document->r_accessibilite == 'public')
                                    @checked(true)
                                @endif>
                                    <label class="form-check-label" for="accessibilite2">Public</label>
                                  </div>
                                </div>
                        </div>
                        <div class="col-lg-6">
                                <label class="form-label">Droit d'accès au document</label>
                                <div class="space-x-2">
                                    @foreach ($droits as $key => $droit)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" value="{{ $droit->id }}" id="droit-acces{{ $droit->id }}" name="droit_acces[]"
                                            @isset($curent_droit[$key])
                                                @if ($droit->id== $curent_droit[$key])
                                                    @checked(true)
                                                @endif
                                            @endisset>
                                            <label class="form-check-label text-{{ $droit->r_color }}" for="droit-acces{{ $droit->id }}">{{ $droit->r_type_droit }}</label>
                                        </div>
                                    @endforeach

                                </div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-warning" type="submit">Modifier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Form Validation end -->

</div>

  <!-- END Page Content -->
@endsection

@section('script')
    <!--js-->
    <script src="{{asset('assets/js/formvalidation.js')}}"></script>
    <!-- select2 -->
    <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>
    <!--js-->
    <script src="{{asset('assets/js/select.js')}}"></script>

    <script src="{{ asset('js/jsscript.js') }}" ></script>
  @endsection
