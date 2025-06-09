@extends('layout.master')
@section('title', 'Widget')
@section('css')
    <!-- apexcharts css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/apexcharts/apexcharts.css')}}">
@endsection
@section('main-content')
    <div class="container-fluid">

        <!-- Breadcrumb start -->
        <div class="row m-1">
            <div class="col-12 ">
                <h4 class="main-title">Tableau de bord</h4>
                <ul class="app-line-breadcrumbs mb-3">
                    <li class="">
                        <a href="#" class="f-s-14 f-w-500">
                      <span>
                        <i class="ph-duotone  ph-squares-four f-s-16"></i> Tableau de bord
                      </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- Breadcrumb end -->

        <div class="row widget-container">
            <!-- Ecommerce card start -->
            <div class="col-lg-7 col-xxl-6">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="card eshop-cards">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                <span class="bg-primary h-40 w-40 d-flex-center b-r-15 f-s-18">
                                    <i class="ph-bold  ph-folders"></i>
                                </span>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-shrink-0 align-self-end">
                                        <p class="f-s-16 mb-0" title="total Documents en attente de validation" >total Documents en attente</p>
                                        <h5>{{ $dash->pending }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card eshop-cards">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                <span class="bg-success h-40 w-40 d-flex-center b-r-15 f-s-18">
                                    <i class="ph-bold  ph-folders"></i>
                                </span>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-shrink-0 align-self-end">
                                        <p class="f-s-16 mb-0">total documents archivés</p>
                                        <h5>{{ $dash->archive }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="card eshop-cards">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                <span class="bg-warning h-40 w-40 d-flex-center b-r-15 f-s-18">
                                    <i class="ph-bold  ph-folders"></i>
                                </span>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-shrink-0 align-self-end">
                                        <p class="f-s-16 mb-0">Doc en retard de traitement</p>
                                        <h5>{{ $dash->daly }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="card eshop-cards">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                <span class="bg-danger h-40 w-40 d-flex-center b-r-15 f-s-18">
                                    <i class="ph-bold  ph-folders"></i>
                                </span>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-shrink-0 align-self-end">
                                        <p class="f-s-16 mb-0">Documents supprimés</p>
                                        <h5>{{ $dash->deleted }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Ecommerce card end -->

            <!-- Income card start -->
            <div class="col-md-5 col-lg-4 col-xxl-3 col-order-lg-2">
                <div class="card">
                    <div class="card-body p-0">
                        <div class="p-3">
                            <h6 class="f-w-500 text-secondary"><i class="ph-bold  ph-caret-left me-2"></i>Feb 02 - Feb 08</h6>
                            <div class="project-earning mt-2">
                                <div class="project-earning-label">
                                    <h6 class="mb-0"><i class="ph-fill  ph-users f-s-14 text-warning me-2"></i>1</h6>
                                    <p class="text-secondary mb-0 ms-4">Actifs</p>
                                </div>
                                <div class="project-earning-label">
                                    <h6 class="mb-0"><i class="ph-fill  ph-users f-s-14 text-success me-2"></i>1</h6>
                                    <p class="text-secondary mb-0 ms-4">Inactifs</p>
                                </div>
                            </div>
                            <div class="project-earning mt-2">
                                <div class="project-earning-label">
                                    <h6 class="mb-0"><i class="ph-fill  ph-files f-s-14 text-warning me-2"></i>1</h6>
                                    <p class="text-secondary mb-0 ms-4">Derniers</p>
                                </div>
                                <div class="project-earning-label">
                                    <h6 class="mb-0"><i class="ph-fill  ph-files f-s-14 text-success me-2"></i>1</h6>
                                    <p class="text-secondary mb-0 ms-4">A valider</p>
                                </div>
                            </div>
                            <div class="project-earning mt-2">
                                <div class="project-earning-label">
                                    <h6 class="mb-0"><i class="ph-fill  ph-users f-s-14 text-warning me-2"></i>1</h6>
                                    <p class="text-secondary mb-0 ms-4">History</p>
                                </div>
                                <div class="project-earning-label">
                                    <h6 class="mb-0"><i class="ph-fill  ph-users f-s-14 text-success me-2"></i>1</h6>
                                    <p class="text-secondary mb-0 ms-4">Search</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Income card end -->
        </div>

    </div>
@endsection

@section('script')
<!--customizer-->
<div id="customizer"></div>

<!-- apexcharts -->
<script src="{{asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
<script src="{{asset('assets/vendor/apexcharts/column/dayjs.min.js')}}"></script>
<script src="{{asset('assets/vendor/apexcharts/column/quarterOfYear.min.js')}}"></script>

<!--js-->
<script src="{{asset('assets/js/widget.js')}}"></script>
@endsection
