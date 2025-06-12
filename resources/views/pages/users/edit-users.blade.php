@extends('layout.master')
@section('title', 'Saisie un nouveau utilisateur')
@section('css')

@endsection
@section('main-content')
    <div class="container-fluid">

        <!-- Form Validation start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-column gap-2">
                        <h5>Modification un nouveau utilisateur</h5>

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
                        <form class="row g-3 needs-validation" action="{{ route('update.users', ['user' => $user]) }}" method="POST" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="col-md-6">
                                <label for="username" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="username" name="username" value="{{ old('username', optional($user)->name) }}"
                                autocomplete="off"  required>
                                <div class="valid-feedback">
                                    Looks good!
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="firstname" class="form-label">Prenoms</label>
                                <input type="text" class="form-control" id="firstname" name="firstname" value="{{ old('firstname', optional($user)->firstname) }}"
                                autocomplete="off" required>
                                <div class="valid-feedback">
                                    Looks good!
                                </div>
                            </div>
                     
                            <div class="col-md-6">
                                <label for="firstname" class="form-label">Services</label>
                                <select name="service_id" class="form-control">
                                    <option value="">---Sélectionner un service---</option>
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}" 
                                             {{ $user->service_id == $service->id ? 'selected' : '' }} >
                                            {{ $service->r_nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Adresse email</label>
                                <input type="text" class="form-control" id="email" name="email" 
                                value="{{ old('email', optional($user)->email) }}" autocomplete="off" required>
                                <div class="invalid-feedback">
                                    Veuillez saisir l'adresse email.
                                </div>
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
@endsection

@section('script')

<!--js-->
<script src="{{asset('assets/js/formvalidation.js')}}"></script>
@endsection
