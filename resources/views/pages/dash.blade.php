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

        

        


        <div class="card">
            <div class="card-header">
                <h5>Actions rapides</h5>
            </div>
            <div class="card-body text-center">

                <a href="{{ route('document.create') }}" class="btn btn-primary m-2">
                                ➕ Ajouter un document
                </a>

                <a href="{{ route('dossier.create') }}" class="btn btn-success m-2">
                    📁 Créer un dossier
                </a>

                <a href="{{ route('recherche.avancee.get') }}" class="btn btn-secondary m-2">
                    🔎 Rechercher un document
                </a>
                
            </div>
        </div>










        <div class="row widget-container">
            <!-- Ecommerce card start -->
            <div class="col-md-7">
                <div class="row">
                    <div class="col-sm-3">
                        <div class="card eshop-cards">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <span class="bg-primary h-40 w-40 d-flex-center b-r-15 f-s-18">
                                        <i class="fa-solid fa-file-pdf fa-fw"></i>
                                    </span>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-shrink-0 align-self-end">
                                        <p class="f-s-16 mb-0" title="total Documents en attente de validation" >Documents</p>
                                        <h5>{{ $dash->in_service }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="col-sm-3">
                        <div class="card eshop-cards">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                <span class="bg-warning h-40 w-40 d-flex-center b-r-15 f-s-18">
                                    <i class="ph-bold  ph-folders"></i>
                                </span>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-shrink-0 align-self-end">
                                        <p class="f-s-16 mb-0">Dossiers</p>
                                        <h5>{{ $totalDossiers }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card eshop-cards">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                <span class="bg-success h-40 w-40 d-flex-center b-r-15 f-s-18">
                                    <i class="fa-solid fa-users fa-fw"></i>
                                </span>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-shrink-0 align-self-end">
                                        <p class="f-s-16 mb-0">Croissant Mensuelle</p>
                                        <h5 class="{{ $growthRate >= 0 ? 'text-success' : 'text-danger' }}">
                                            {{ $growthRate }} %
                                        </h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card eshop-cards">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                <span class="bg-danger h-40 w-40 d-flex-center b-r-15 f-s-18">
                                    <i class="fa-solid fa-users fa-fw"></i>
                                </span>

                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="flex-shrink-0 align-self-end">
                                        <p class="f-s-16 mb-0">Utilisateurs</p>
                                        <h5>{{ $totalUsers }}</h5>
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
                                        <p class="f-s-16 mb-0">Conservation atteint</p>
                                        <h5>{{ $dash->expired }}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Basic Line Chart</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="monthlyChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h5>Basic Line Chart</h5>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- Ecommerce card end -->

            <!-- Income card start -->
            <div class="col-md-5">
                <div class="card" hidden>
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

                        </div>
                    </div>
                </div>

                <div class="card" >
                    <div class="card-body"  >
                        <h5>Documents récents</h5>
                        <div class="event-container slider mt-2">
                            
                            @foreach($recentDocuments as $doc)
                                <div class="event-box">
                                    <h6 class="mb-0"><i class="fa-solid fa-file-pdf fa-fw"></i>{{ $doc->r_libelle }}</h6>
                                    <p class="mb-0 text-secondary f-s-13">
                                        <i class="fa-solid fa-user fa-fw"></i> Sasie par: {{ $doc->user->name }} {{ $doc->user->firstname }}
                                    </p>
                                    <p class="f-s-13 text-end mb-0">
                                        <i class="ti ti-calendar-event me-1"></i>{{ $doc->created_at->format('d/m/Y') }}
                                    </p>
                                </div>
                            @endforeach
                            
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5>Répartition par type</h5>
                    </div>
                    <div class="card-body">

                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Nombre de documents</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documentsByType as $type)
                                    <tr>
                                        <td>{{ $type->r_libelle }}</td>
                                        <td>{{ $type->documents_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="card-body">
                            <canvas id="typeChart"></canvas>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('typeChart'), {
    type: 'pie',
    data: {
        labels: {!! json_encode($documentsByType->pluck('r_libelle')) !!},
        datasets: [{
            data: {!! json_encode($documentsByType->pluck('documents_count')) !!}
        }]
    }
});
</script>
<script>
const ctx = document.getElementById('monthlyChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($labels) !!},
        datasets: [{
            label: 'Documents par mois',
            data: {!! json_encode($totals) !!},
            borderWidth: 2,
            fill: true
        }]
    }
});
</script>
@endsection
