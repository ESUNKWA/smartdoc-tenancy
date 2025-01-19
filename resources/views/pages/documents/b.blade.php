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
  <!-- Page Content -->
  <div class="content">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Library</li>
      </ol>
    </nav>


    <div class="block block-rounded">
      <div class="block-header block-header-default">
        <h3 class="block-title">
            Enregistrer un nouveau document
        </h3>
        <x-btnretour url="{{ route('droit.acces.list') }}" ></x-btnretour>
      </div>
      <div class="block-content block-content-full">
       {{--  <div class="row justify-content-center px-1">
          <div class="col-sm-8 col-md-8 col-xl-8"> --}}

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
            {{-- @if ($droit == null)
                <form class="js-validation-signup" action="{{ route('droit.acces.store') }}" method="POST">

            @else
                <form class="js-validation-signup" action="{{ route('droit.acces.update', ['id' => $droit->id]) }}" method="POST">

                    @method('PUT')
            @endif --}}
            <form class="js-validation-signup" action="{{ route('document.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label class="form-label" for="dossier">Dossiers principal <span class="text-danger">*</span></label>
                            <select class="select2 form-select" id="dossier" name="dossier" style="width: 100%;" >
                              <option></option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                @foreach ($dossiers as $dossier)
                                    <option value="{{ $dossier }}" class="test" data-id="{{ $dossier }}">{{ $dossier->r_nom }}</option>
                                @endforeach
                            </select>
                          </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-4">
                            <label class="form-label" for="sousdossiers">sous-dossiers <span class="text-danger">*</span></label>
                            <select class="select2 form-select" id="sousdossiers" name="sousdossiers" style="width: 100%;" data-placeholder="">

                            </select>
                          </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-4">
                          <label class="form-label" for="libelle">Libellé du document <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" id="libelle" name="libelle" placeholder="">
                        </div>
                    </div>
                </div>

                <div class="row">

                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label class="form-label" for="emplacement">Emplacement physique <span class="text-danger">*</span></label>
                            <select class="select2 form-select" id="emplacement" name="emplacement" style="width: 100%;" data-placeholder="">
                              <option></option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                @foreach ($emplacements as $emplacement)
                                    <option value="{{ $emplacement }}" class="" data-id="{{ $emplacement }}">{{ $emplacement->r_nom }}</option>
                                @endforeach
                            </select>
                          </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label class="form-label" for="conteneur">Conteneur <span class="text-danger">*</span></label>
                            <select class="select2 form-select" id="conteneur" name="conteneur" style="width: 100%;" data-placeholder="">
                            </select>
                          </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-4">
                          <label class="form-label" for="fichier">Charger le document <span class="text-danger">*</span></label>
                          <input type="file" class="form-control" id="fichier" name="fichier" placeholder="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-4">
                          <label class="form-label" for="version">Version <span class="text-danger">*</span></label>
                          <input type="text" class="form-control" id="version" name="version" placeholder="version">
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg-12">
                        <label class="form-label" for="description">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="description" id="" cols="30" rows="5"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-4">
                            <label class="form-label">Accéssibilité</label>
                            <div class="space-x-2">
                              <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="accessibilite1" name="accessibilite" value="prive">
                                <label class="form-check-label" for="accessibilite1">Privé</label>
                              </div>
                              <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="accessibilite2" name="accessibilite" value="public">
                                <label class="form-check-label" for="accessibilite2">Public</label>
                              </div>
                            </div>
                          </div>
                    </div>
                    <div class="col-lg-6">
                            <label class="form-label">Droit d'accès au document</label>
                            <div class="space-x-2">
                                @foreach ($droits as $droit)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" value="{{ $droit->id }}" id="droit-acces{{ $droit->id }}" name="droit_acces[]" @if ($droit->r_type_droit=='Lecture')
                                            @checked(true)
                                        @endif>
                                        <label class="form-check-label text-{{ $droit->r_color }}" for="droit-acces{{ $droit->id }}">{{ $droit->r_type_droit }}</label>
                                    </div>
                                @endforeach

                            </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-2" >Enregistrer</button>

            </form>
         {{--  </div> --}}
        </div>
      </div>
    </div>

  </div>
  <!-- END Page Content -->
@endsection
