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
                    <h5>{{$title}}</h5>

                </div>
                <div class="card-body">

                    @if (session('success'))
                        
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <span class="alert-icon"><span class="visually-hidden">Success</span></span>
                            <p> {{ session('success') }}</p>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Close"><span class="visually-hidden">Close</span></button>
                        </div>
                        
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <span class="alert-icon"><span class="visually-hidden">Warning</span></span>
                            <p> {{ session('error') }}</p>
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

                    @if ($dossier == null)
                    
                        <form class="row g-3 needs-validation" action="{{ route('dossier.store') }}" method="POST" novalidate>
                    @else
                        <form class="row g-3 needs-validation" action="{{ route('dossier.update', ['id' => $dossier->id]) }}" method="POST" novalidate>
                            @method('PUT')
                    @endif
                        @csrf

                        <div class="col-md-6">
                            <label for="firstname" class="form-label">Services</label>
                            <select name="service_id" class="form-control">
                                <option value="">---Sélectionner un service---</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}" 
                                        {{ Auth::user()->service_id == $service->id ? 'selected' : '' }} >
                                        {{ $service->r_nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="r_libelle" class="form-label">Nom du dossier</label>
                            <input type="text" class="form-control" id="r_nom" name="r_libelle"
                                autocomplete="off"  value="{{ old('r_libelle', optional($dossier)->r_nom) }}" required>
                        </div>

                        <div>
                            <label>Dossier parent (facultatif) :</label>
                            <select name="parent" class="form-control">
                                <option value="">Aucun</option>
                                @foreach($folders as $folder)
                                    {{-- <option value="{{ $folder->id }}">{{ $folder->r_nom }}</option> --}}
                                    <option value="{{ $folder->id }}" {{$folder->id == optional($dossier)->parent ? 'selected' : '' }}>{{ $folder->r_nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description"
                                autocomplete="off" >{{ old('description', optional($dossier)->r_description) }}</textarea>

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
