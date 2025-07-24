@extends('layout.master')
@section('title', 'Widget')
@section('css')
    <!-- apexcharts css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/apexcharts/apexcharts.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/slick/slick.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/slick/slick-theme.css')}}">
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
            <div class="col-md-7">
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
            <div class="col-md-5">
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


        <div class="row widget-container">

            <div hidden class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Overview</h5>
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <div id="polar2"></div>
                        </div>
                        <div class="file-manager-sidebar mb-4">
                            <div class="d-flex align-items-center position-relative">
                        <span class="text-light-primary h-40 w-40 d-flex-center b-r-10 position-absolute">
                            <i class="ph-bold  ph-image f-s-20"></i>
                        </span>
                                <div class="flex-grow-1 ms-5">
                                    <h6 class="mb-0">Images</h6>
                                    <p class="text-secondary mb-0">1.195 Files</p>
                                </div>
                                <p class="text-secondary f-w-500 mb-0">37.2GB</p>
                            </div>
                        </div>
                        <div class="file-manager-sidebar mb-4">
                            <div class="d-flex align-items-center position-relative">
                        <span class="text-light-success h-40 w-40 d-flex-center b-r-10 position-absolute">
                            <i class="ph-bold  ph-video f-s-22"></i>
                        </span>
                                <div class="flex-grow-1 ms-5  ">
                                    <h6 class="mb-0">Videos</h6>
                                    <p class="text-secondary mb-0">53 Files</p>
                                </div>
                                <p class="text-secondary f-w-500 mb-0">19.1 GB</p>
                            </div>
                        </div>
                        <div class="file-manager-sidebar mb-4">
                            <div class="d-flex align-items-center position-relative">
                        <span class="text-light-danger h-40 w-40 d-flex-center b-r-10 position-absolute">
                            <i class="ph-bold  ph-file-archive f-s-20"></i>
                        </span>
                                <div class="flex-grow-1 ms-5  ">
                                    <h6 class="mb-0">Documents</h6>
                                    <p class="text-secondary mb-0">486 Files</p>
                                </div>
                                <p class="text-secondary f-w-500 mb-0">23.5 MB</p>
                            </div>
                        </div>
                        <div class="file-manager-sidebar">
                            <div class="d-flex align-items-center position-relative">
                        <span class="text-light-warning h-40 w-40 d-flex-center b-r-10 position-absolute">
                            <i class="ph-bold  ph-files f-s-20"></i>
                        </span>
                                <div class="flex-grow-1 ms-5  ">
                                    <h6 class="mb-0">Others</h6>
                                    <p class="text-secondary mb-0">32 Files</p>
                                </div>
                                <p class="text-secondary f-w-500 mb-0">13 MB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Events Update List</h5>
                    </div>
                    <div class="card-body">
                        <div class="event-container slider">
                            <div class="event-box">
                                <h6 class="mb-0">International Women's Day</h6>
                                <p class="mb-0 text-secondary f-s-13">
                                    Celebrated to recognize the social and political achievements of women.
                                </p>

                                <p class="f-s-13 text-end mb-0">
                                    <i class="ti ti-calendar-event me-1"></i>08 Mar 2024
                                </p>
                            </div>

                            <div class="event-box">
                                <h6 class="mb-0">World Book Day</h6>
                                <p class="mb-0 text-secondary f-s-13">
                                    Celebrated to promote reading, publishing, and copyright, although in the US
                                </p>
                                <p class="f-s-13 text-end mb-0">
                                    <i class="ti ti-calendar-event me-1"></i>23 apr 2024
                                </p>
                            </div>

                            <div class="event-box">
                                <h6 class="mb-0">World Refugee Day</h6>
                                <p class="mb-0 text-secondary f-s-13">
                                    Observed to honor the courage and resilience of refugees.
                                </p>
                                <p class="f-s-13 text-end mb-0">
                                    <i class="ti ti-calendar-event me-1"></i>20 Jun 2024
                                </p>
                            </div>

                            <div class="event-box">
                                <h6 class="mb-0">World Humanitarian Day</h6>
                                <p class="mb-0 text-secondary f-s-13">
                                    A day to recognize humanitarian personnel and those who have lost their lives working
                                </p>
                                <p class="f-s-13 text-end mb-0">
                                    <i class="ti ti-calendar-event me-1"></i>19 Aug 2024
                                </p>
                            </div>

                            <div class="event-box">
                                <h6 class="mb-0">International Day of Peace</h6>
                                <p class="mb-0 text-secondary f-s-13">
                                    World Braille Day is an international day on 4 January.!
                                </p>
                                <p class="f-s-13 text-end mb-0">
                                    <i class="ti ti-calendar-event me-1"></i>21 sep 2024
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Basic Line Chart</h5>
                    </div>
                    <div class="card-body">
                        <div id="line1"></div>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection

@section('script')
<!--customizer-->

<!-- apexcharts -->
<script src="{{asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script>
<script src="{{asset('assets/vendor/apexcharts/column/dayjs.min.js')}}"></script>
<script src="{{asset('assets/vendor/apexcharts/column/quarterOfYear.min.js')}}"></script>

<!--js-->
<script src="{{asset('assets/js/widget.js')}}"></script>

<!-- slick-file -->
<script src="{{asset('assets/vendor/slick/slick.min.js')}}"></script>

<!-- fullcalendar js -->
<script src="{{asset('assets/vendor/fullcalendar/global.js')}}"></script>

<!-- calendar js -->
<script src="{{asset('assets/js/calendar.js')}}"></script>

<!-- apexcharts-->
<script src="{{asset('assets/vendor/apexcharts/apexcharts.min.js')}}"></script>

<!-- js-->
<script src="{{asset('assets/js/line.js')}}"></script>
@endsection
