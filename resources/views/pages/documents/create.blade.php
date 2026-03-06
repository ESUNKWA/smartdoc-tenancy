@extends('layout.master')
@section('title', 'Conteneur')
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
                    <h5>Enregistrer un nouveau document</h5>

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

                     {{-- @if ($errors->any())
                        <div class="alert alert-light-border-danger d-flex align-items-center justify-content-between">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <i class="ti ti-x" data-bs-dismiss="alert"></i>
                        </div>
                    @endif --}}

                    

                    <form class="row g-3 needs-validation " action="{{ route('document.store') }}" method="POST" enctype="multipart/form-data" id="pdfForm">
                        @csrf

                        <div class="col-md-6">
                            

                            <div class="col-md-12 mb-3">
                                <label for="type_document" class="form-label">Type de document </label>
                                <select class="select-basic-multiple-four w-100 select_primary "
                                id="type_document" name="type_document" style="width: 100%;" data-placeholder="">
                                    <option disabled selected>---Sélectionner le type de document---</option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                    @foreach ($typedocuments as $typedocument)
                                        <option value="{{ $typedocument->id }}" class="" data-form='@json($typedocument->formFields)' {{ old('type_document') == $typedocument->id ? 'selected' : '' }} >{{ $typedocument->r_libelle }}</option>
                                    @endforeach
                                </select>
                                @error('type_document')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- Affichage du formulaire dynamique --}}
                            <div class="alert alert-border-primary" id="container_form_dynamik" role="alert" hidden>
                                <div id="dynamic-fields" class="row"></div>
                            </div>


                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="code">Numéro/Référence du document <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="code" name="code" placeholder="" autocomplete="off" value="{{ old('code') }}" >
                                @error('code')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="libelle">Libellé du document <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="libelle" name="libelle" value="{{ old('libelle') }}" placeholder="" autocomplete="off">
                                @error('libelle')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-2">
                                <label for="fichierInput" class="form-label">Charger les documents PDF</label>
                                <input type="file" class="form-control"name="fichier[]" id="fichierInput" accept="application/pdf">
                            </div>
                            <div class="col-md-12 mb-2">
                                <table class="table table-bordered" id="fileTable">
                                    <thead>
                                        <tr>
                                            <th>Nom du fichier</th>
                                            <th>Aperçu</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Type d'archivage</label>
                                <select class="select-basic-multiple-four w-100 select_primary " name="type_archivage" >
                                    <option disabled selected>disabled {{ old('type_archivage') ? '' : 'selected' }} ---Sélectionner le type d'archivage---</option>
                                    <option value="courante">Archivage courante</option>
                                    <option value="definitive">Archivage définitive</option>
                                </select>
                                @error('type_archivage')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                          
                            <div class="col-md-12 mb-3">
                                <label for="emplacement" class="form-label">Rayon </label>
                                <select class="select-basic-multiple-four w-100 select_primary " id="emplacement" name="emplacement" style="width: 100%;" data-placeholder="">
                                    <option disabled selected>---Sélectionner l'emplacement---</option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                    @foreach ($emplacements as $emplacement)
                                        <option value="{{ $emplacement }}" class="" data-id="{{ $emplacement }}">{{ $emplacement->r_nom }}</option>
                                    @endforeach
                                    
                                </select>
                                @error('emplacement')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label" for="conteneur">Boîte d'archive <span class="text-danger">*</span></label>
                                <select class="select-basic-multiple-four w-100 select_primary" id="conteneur" name="conteneur" style="width: 100%;" data-placeholder="">
                                    
                                </select>
                                @error('conteneur')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Visibilité</label>
                                <select class="select-basic-multiple-four w-100 select_primary " name="visibility">
                                    <option value="service">Visible au service</option>
                                    <option value="private">Privé (moi seul)</option>
                                    <option value="public">Public (tout le monde)</option>
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description"
                                    autocomplete="off" value=""></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <iframe id="pdfPreview" width="100%" height="600px" style="border: 1px solid #ACACAC;"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>


                        {{-- <div class="col-lg-4">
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
                        </div> --}}

                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Enregistrer</button>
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


