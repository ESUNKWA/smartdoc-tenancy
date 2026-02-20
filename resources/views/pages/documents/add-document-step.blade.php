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

                    <div class="row">
                        @foreach($dossiers as $dossier)
                            <div class="col-sm-2 col-xl-2 col-xxl-2 m-2">
                                <div class="card">
                                    <div class="card-body folder-card">
                                        <div class="starreddiv favBtn">
                                            <i class="ph-bold  ph-star text-warning f-s-18 fav-icon"></i>
                                        </div>

                                        <div class="dropdown folder-dropdown">
                                            <a class="" role="button" data-bs-toggle="dropdown"
                                                aria-expanded="true">
                                                <i class="ti ti-dots-vertical"></i>
                                            </a>
                                            <ul class="dropdown-menu">
                                                @foreach($dossier->children as $key => $value)
                                                    <li><a class="dropdown-item view-item-btn"
                                                        href="{{ route('document.create', ['dossier' => $value->id]) }}"><i
                                                            class="ti ti-folder text-warning"></i>
                                                        {{$value->r_nom}}</a></li>
                                                @endforeach
                                                
                                                <hr>

                                                <li><a class="dropdown-item delete-btn" href=""
                                                        data-bs-toggle="modal" role="button"><i
                                                            class="ti ti-trash text-danger"></i> Delete</a>
                                                </li>
                                            </ul>
                                        </div>

                                        <a href="{{ route('document.create', ['dossier' => $dossier->id]) }}">
                                            <div class="fileimage">
                                                <img src="{{asset('../assets/images/icons/folder.png')}}" alt=""
                                                        class="img-fluid">
                                                <p class="mb-0 f-s-16 text-center">{{$dossier->r_nom}}</p>
                                            </div>
                                        </a>

                                        
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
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
