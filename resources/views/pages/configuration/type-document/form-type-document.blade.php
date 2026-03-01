@extends('layout.master')
@section('title', 'type')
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
                    <h5>{{$title}}</h5>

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

                    @if ($type_document == null)
                        <form class="row g-3 needs-validation" action="{{ route('type-document.store') }}" method="POST" novalidate>
                    @else
               
                        <form class="row g-3 needs-validation" action="{{ route('type-document.update', ['type_document' => $type_document->id]) }}" method="POST" novalidate>
                            @method('PUT')
                    @endif
                        @csrf

                        <div class="col-md-12">
                            <label for="r_libelle" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="r_libelle" name="r_libelle"
                                autocomplete="off"  value="{{ old('r_libelle', optional($type_document)->r_libelle) }}" required>
                        </div>

                        <div class="col-md-12">
                            <label for="r_duree_conservation" class="form-label">Durée de conservation(année)</label>
                            <input type="number" min="1" class="form-control" id="r_duree_conservation" name="r_duree_conservation"
                                autocomplete="off"  value="{{ old('r_duree_conservation', optional($type_document)->r_duree_conservation) }}" required>
                        </div>

                        <div class="col-md-12">
                            <label for="r_description" class="form-label">Description</label>
                            <textarea class="form-control"
                            id="r_description"
                            name="r_description"
                            autocomplete="off">{{ old('r_description', optional($type_document)->r_description) }}</textarea>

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
