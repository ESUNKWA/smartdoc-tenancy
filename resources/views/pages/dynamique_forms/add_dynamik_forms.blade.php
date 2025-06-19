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


                  
                    <form action="{{ route('document.create') }}" method="GET">
                        <label for="type">Type de document :</label>
                        <select name="type_id" onchange="this.form.submit()">
                            <option value="">-- Choisir --</option>
                            @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                            @endforeach
                        </select>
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

    <script src="{{ asset('js/jsscript.js') }}" ></script>
  @endsection
