@extends('layout.master')
@section('title', 'Form Validation')
@section('css')

@endsection
@section('main-content')
    <div class="container-fluid">

        <!-- Breadcrumb start -->
        <div class="row m-1">
            <div class="col-12 ">
                <ul class="app-line-breadcrumbs mb-3">
                    <li class="">
                        <a href="#" class="f-s-14 f-w-500">
                      <span>
                        <i class="ph-duotone  ph-cardholder f-s-16"></i>  Forms elements
                      </span>
                        </a>
                    </li>
                    <li class="active">
                        <a href="#" class="f-s-14 f-w-500">Form Validation</a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- Breadcrumb end -->

        <!-- Form Validation start -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex flex-column gap-2">
                        <h5>Saisie un nouveau utilisateur</h5>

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
                        <form class="row g-3 needs-validation" action="{{ route('store.users') }}" method="POST" novalidate>
                            @csrf
                            <div class="col-md-6">
                                <label for="username" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="username" name="username" value="{{ old('username') }}"
                                autocomplete="off"  required>
                                <div class="valid-feedback">
                                    Looks good!
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="firstname" class="form-label">Prenoms</label>
                                <input type="text" class="form-control" id="firstname" name="firstname" value="{{ old('firstname') }}"
                                autocomplete="off" required>
                                <div class="valid-feedback">
                                    Looks good!
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="email" class="form-label">Adresse email</label>
                                <input type="text" class="form-control" id="email" name="email" autocomplete="off" required>
                                <div class="invalid-feedback">
                                    Veuillez saisir l'adresse email.
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password" autocomplete="off" required>
                                <div class="invalid-feedback">
                                    Adresse email obligatoire
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="password_confirmation" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="off" required>
                                <div class="invalid-feedback">
                                    Adresse email obligatoire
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
