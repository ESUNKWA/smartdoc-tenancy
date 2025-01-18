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
            @if ($droit == null)
                Saisie un nouveau droit droit d'accès
            @else
                {{ $titre }}
            @endif

        </h3>
        <x-btnretour url="{{ route('droit.acces.list') }}" ></x-btnretour>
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
            @if ($droit == null)
                <form class="js-validation-signup" action="{{ route('droit.acces.store') }}" method="POST">

            @else
                <form class="js-validation-signup" action="{{ route('droit.acces.update', ['id' => $droit->id]) }}" method="POST">

                    @method('PUT')
            @endif
                @csrf
              <div class="form-floating mb-4">
                <input type="text" class="form-control" id="r_type_droit" name="r_type_droit"
                autocomplete="off" value="{{ old('r_type_droit') }} @if ($droit) {{ $droit->r_type_droit }} @endif">
                <label class="form-label" for="r_type_droit">Type de droit</label>
              </div>


              <div class="form-floating mb-4">
                <textarea class="form-control" id="description" name="description"
                autocomplete="off" value="{{ old('description') }} @if ($droit)
                {{ $droit->description }}
                @endif"></textarea>

                <label class="form-label" for="description">Description</label>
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
