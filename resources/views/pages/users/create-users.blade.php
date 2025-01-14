@extends('layouts.backend')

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
          Saisie un nouveau utilisateur
        </h3>
        <x-btnretour url="{{ route('users.list') }}" ></x-btnretour>
      </div>
      <div class="block-content block-content-full">
        <div class="row justify-content-center px-1">
          <div class="col-sm-8 col-md-8 col-xl-8">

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

            <form class="js-validation-signup" action="{{ route('store.users') }}" method="POST">
              @csrf
              <div class="form-floating mb-4">
                <input type="text" class="form-control" id="username" name="username"
                autocomplete="off" value="{{ old('username') }} @if ($user) {{ $user->name }} @endif">
                <label class="form-label" for="username">Nom</label>
              </div>
              <div class="form-floating mb-4">
                <input type="text" class="form-control" id="firstname" name="firstname"
                autocomplete="off" value="{{ old('firstname') }} @if ($user)
                {{ $user->firstname }}
                @endif">
                <label class="form-label" for="firstname">Prenoms</label>
              </div>
              <div class="form-floating mb-4">
                <input type="email" class="form-control" id="email" name="email"
                value="{{ old('email') }} @if ($user)
                {{ $user->email }}
                @endif">
                <label class="form-label" for="email">Adresse email</label>
              </div>
              <div class="form-floating mb-4">
                <input type="password" class="form-control" id="password" name="password"
                placeholder="">
                <label class="form-label" for="password">Mot de passe</label>
              </div>
              <div class="form-floating mb-4">
                <input type="password" class="form-control" id="password_confirmation"
                name="password_confirmation" placeholder="">
                <label class="form-label" for="password_confirmation">Confirmation du mot de passe</label>
              </div>

              <div class="row g-sm mb-4">
                <div class="col-12 mb-2">
                  <button type="submit" class="btn btn-lg btn-alt-primary w-100 py-3 fw-semibold">
                    Enregistrer
                  </button>
                </div>


              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
  <!-- END Page Content -->
@endsection
