@extends('layout.master')
@section('title', 'Saisie un nouveau dossier')
@section('css')

@endsection
@section('main-content')

<div class="container-fluid">

    <!-- Form Validation start -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex flex-column gap-2">
                    <h5>{{ $title }}  @if ($emplacement) [ <span class="text-danger" >{{ $emplacement->r_nom }}</span> ] @endif</h5>

                </div>
                <div class="card-body">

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

                    @if ($emplacement == null)
                        <form class="row g-3 needs-validation" action="{{ route('emplacement.physique.store') }}" method="POST" novalidate>
                    @else
                        <form class="row g-3 needs-validation" action="{{ route('emplacement.physique.update', ['id' => $emplacement->id]) }}" method="POST" novalidate>
                            @method('PUT')
                    @endif
                        @csrf

                        <div class="col-md-12">
                            <label for="r_nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="r_nom" name="r_nom"
                                autocomplete="off"  value="{{ old('r_nom', optional($emplacement)->r_nom) }}" required>
                        </div>
                        <div class="col-md-12">
                            <label for="type" class="form-label">Type</label>
                            <select class="select-basic-multiple-four w-100 select_primary " id="type" name="type" style="width: 100%;" data-placeholder="">
                                <option></option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                <option value="salle" {{ old('r_nom', optional($emplacement)->r_type) == 'salle' ? 'selected' : '' }}>Salle</option>
                                <option value="etagere" {{ old('r_nom', optional($emplacement)->r_type) == 'etagere' ? 'selected' : '' }}>Etagère</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label for="localisation" class="form-label">Localisation</label>
                            <textarea class="form-control" id="localisation" name="localisation"
                                autocomplete="off" value="{{ old('localisation', optional($emplacement)->r_localisation) }}"></textarea>

                        </div>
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

@section('script')
    <!--js-->
    <script src="{{asset('assets/js/formvalidation.js')}}"></script>
  @endsection
