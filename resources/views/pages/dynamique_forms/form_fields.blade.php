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
                    <h5>Champs pour le type de document: {{ $documentType->r_libelle }}</h5>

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

                    <div class="row">

                        <div class="col-md-6">
                            <ul>
                                @foreach($documentType->formFields as $field)
                                    <li>
                                        {{ $field->label }} ({{ $field->type }})
                                        <a href="{{ route('form-fields.edit', [$documentType->id, $field->id]) }}" class="text-warning" >Modifier</a>

                                        <form action="{{ route('form-fields.destroy', [$documentType->id, $field->id]) }}" method="POST" style="display:inline">
                                            @csrf
                                            @method('DELETE')
                                            <a type="submit" class="text-danger"  onclick="return confirm('Supprimer ce champ ?')">Supprimer</a>
                                        </form>
                                    </li>
                                @endforeach
                                </ul>

                        </div>

                        <div class="col-md-6">
                       
                            <h2>Ajouter un champ pour le type : {{ $documentType->r_libelle }}</h2>
                            
                            @if ($formfield == null)
                                <form class="row g-3 needs-validation" action="{{ route('form-fields.store', $documentType->id) }}" 
                                method="POST" novalidate> 
                            @else   
                                <form action="{{ route('form-fields.update', [$documentType->id, $formfield->id]) }}" method="POST">
                                    @method('PUT')
                            @endif
                              
                            
                            
                                @csrf

                                <div class="col-md-12">
                                    <label for="label" class="form-label">Label</label>
                                    <input type="text" class="form-control" id="label" name="label"
                                        autocomplete="off"  value="{{ old('label', optional($formfield)->label) }}" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="name" class="form-label">Nom du champ</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        autocomplete="off"  value="{{ old('name', optional($formfield)->name) }}" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="firstname" class="form-label">Type</label>
                                    <select name="type" id="type" class="select2 form-select" required onchange="toggleOptions()">
                                        <option value="">---Sélectionner le type---</option>
                                        @foreach ($typeFields as $typeField)
                                            <option value="{{ $typeField }}" @isset($formfield)  {{ $formfield->type == $typeField ? 'selected' : '' }}  @endisset  >
                                                {{ $typeField }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div id="optionsField" style="display:none;">
                                    <label class="form-label" for="options">Options (séparées par des virgules) :</label>
                                    <input type="text" class="form-control" name="options">
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                                </div>
                            </form>
                        </div>

                    </div>
                    



                </div>
            </div>
        </div>
    </div>
    <!-- Form Validation end -->

</div>

  <!-- END Page Content -->
@endsection

<script>
    function toggleOptions() {
        const type = document.getElementById('type').value;
        document.getElementById('optionsField').style.display = (type === 'select') ? 'block' : 'none';
    }
</script>

@section('script')
    <!--js-->
    <script src="{{asset('assets/js/formvalidation.js')}}"></script>
    <!-- select2 -->
    <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>
    <!--js-->
    <script src="{{asset('assets/js/select.js')}}"></script>

    <script src="{{ asset('js/jsscript.js') }}" ></script>
  @endsection
