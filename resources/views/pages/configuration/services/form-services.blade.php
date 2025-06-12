@extends('layout.master')
@section('title', 'service')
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
                    <h5>Saisie un nouveau service</h5>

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

                    @if ($service == null)
                        <form class="row g-3 needs-validation" action="{{ route('services.store') }}" method="POST" novalidate>
                    @else
                        <form class="row g-3 needs-validation" action="{{ route('services.update', ['service' => $service->id]) }}" method="POST" novalidate>
                            @method('PUT')
                    @endif
                        @csrf

                        <div class="col-md-6">
                            <label for="r_nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="r_nom" name="r_nom"
                                autocomplete="off"  value="{{ old('r_nom', optional($service)->r_nom) }}" required>
                        </div>

                        <div class="col-md-12">
                            <label for="r_description" class="form-label">Description</label>
                            <textarea class="form-control" id="r_description" name="r_description"
                                autocomplete="off" value="{{ old('r_description', optional($service)->r_description) }}"></textarea>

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
    <!-- select2 -->
    <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>

    <!--js-->
    <script src="{{asset('assets/js/select.js')}}"></script>
  @endsection
