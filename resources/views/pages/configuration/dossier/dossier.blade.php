@extends('layout.master')
@section('title', 'Conteneur')

@section('css')
<style>
/* Fil d’Ariane style Windows Explorer */
.app-line-breadcrumbs {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
    font-size: 14px;
}

.app-line-breadcrumbs li {
    list-style: none;
}

.app-line-breadcrumbs a {
    color: #254b85;
    text-decoration: none;
    font-weight: 500;
}

.app-line-breadcrumbs a:hover {
    text-decoration: underline;
}

.separator {
    color: #999;
}

.breadcrumb-current {
    font-weight: 600;
    color: #333;
}

/* Cartes dossiers avec hover */
.hover-folder {
    transition: 0.3s ease;
    cursor: pointer;
}

.hover-folder:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
</style>
@endsection


@section('main-content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5>Explorateur de dossiers</h5>


            {{-- Fil d’Ariane --}}
            
        </div>

        <div class="card-body">

            <div class="row">

                <div class="mb-3 d-flex justify-content-end">
                    <a href="{{ isset($parent) ? route('folders.create', $parent) : route('folders.create') }}" 
                    class="btn btn-success">
                    <i class="ph ph-folder-plus"></i> Nouveau dossier
                    </a>
                </div>

               

               @isset($parent)
                    <ul class="app-line-breadcrumbs mb-3">
                        <li class="">
                            <a href="#" class="f-s-14 f-w-500">
                        <span>
                            <i class="ph-duotone  ph-table f-s-16"></i>  <a href="{{ route('dossier.list') }}">Explorateur</a>
                        </span>
                            </a>
                        </li>
                        @foreach($parent->getBreadcrumb() as $crumb)
                        <span class="separator"> &gt; </span>
                            <li class="">
                                <a href="{{ route('folders.show', $crumb) }}">
                                      <i class="ph-duotone ph-folder"></i>
                                    {{ $crumb->r_nom }} 
                                </a>
                            </li>
                        @endforeach
                    </ul>

                @endisset

               

                @forelse($dossiers as $folder)
                    
                    <div class="col-sm-2 m-3">
                        <div class="card">
                                    <div class="card-body folder-card">

                                <div class="dropdown folder-dropdown">
                                    <a class="" role="button" data-bs-toggle="dropdown"
                                        aria-expanded="true">
                                        <i class="ti ti-dots-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu">

                                        <li><a class="dropdown-item view-item-btn"
                                            href="{{ route('folders.edit', $folder) }}"><i
                                                class="ti ti-edit text-warning"></i>Modifier</a>
                                        </li>

                                        <li><a class="dropdown-item delete-btn" href=""
                                                data-bs-toggle="modal" role="button"><i
                                                    class="ti ti-trash text-danger"></i> Delete</a>
                                        </li>
                                    </ul>
                                </div>

                                <a href="{{ route('folders.show', $folder->id) }}" class="text-decoration-none">

                                    <img src="{{ asset('assets/images/icons/folder.png') }}"
                                         class="img-fluid mb-2"
                                         style="width:60px">

                                    <p class="mb-0 fw-semibold">
                                        {{ $folder->r_nom }}
                                    </p>

                                </a>

                            </div>
                        </div>
                    </div>
                    
                @empty
                    <div class="text-center p-5">
                        <p>Aucun sous-dossier disponible</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>

</div>

@endsection
