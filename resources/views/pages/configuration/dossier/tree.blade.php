@extends('layout.master')
@section('title', '')
@section('css')
    <!--font-awesome-css-->
    <link rel="stylesheet" href="{{asset('assets/vendor/fontawesome/css/all.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/select/select2.min.css')}}">

      <link rel="stylesheet" href="{{ asset('assets/js/nestable2/jquery.nestable.min.css') }}">
      <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/datatable/jquery.dataTables.min.css')}}">


<style>
   .tree ul {
        list-style: none;
        padding-left: 20px;
    }

    .tree li {
        margin: 6px 0;
    }

    .folder-toggle {
        cursor: pointer;
        user-select: none;
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 2px 4px;
        border-radius: 4px;
    }

    .folder-toggle:hover {
        background-color: #e6f0ff; /* surbrillance au hover */
    }

    .folder-icon {
        color: #f4b400;
        transition: 0.2s;
    }

    .folder-sign {
        font-weight: bold;
        width: 12px;
        display: inline-block;
        text-align: center;
        color: #555;
    }

   .children {
        overflow: hidden;
        display: none; /* cacher par défaut */
        padding-left: 1rem;
    }
    .children.show {
        display: block; /* afficher quand ouvert */
    }
    .folder-toggle {
        cursor: pointer;
    }

    /* Documents */
    .tree li.document-item {
        padding: 2px 6px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
        cursor: pointer;
    }

    .tree li.document-item:hover {
        background-color: #f0f0f0;
        color: #007bff;
    }

    .tree li.document-item i {
        color: #6c757d;
    }

    /* Dossier sélectionné */
    .selected-folder {
        background-color: #e0f0ff;  /* couleur douce pour la sélection */
        border-radius: 4px;
        padding: 2px 5px;
    }

    .file-row{
        padding:6px;
        border-radius:5px;
        transition: background 0.2s;
    }

    .file-row:hover{
        background:#f5f5f5;
    }

    
</style>

@section('main-content')


    <!-- Page Content -->
    <div class="container-fluid">
        
        <!-- Breadcrumb start -->
        <div class="row m-1">
            <div class="col-12 ">
                <h4 class="main-title">Rangement</h4>
                <ul class="app-line-breadcrumbs mb-3">
                    <li class="">
                        <a href="#" class="f-s-14 f-w-500">
                    <span>
                        <i class="ph-duotone  ph-table f-s-16"></i>  Documents
                    </span>
                        </a>
                    </li>
                    <li class="active">
                        <a href="#" class="f-s-14 f-w-500">dossiers</a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- Breadcrumb end -->


        <!-- Advance Table start -->
       <div class="row advance-table-section">

            <!-- Documents Table -->
            <div class="col-md-7">
                <div class="card">
                    <div class="card-body p-0">
                        @if(count($documentNotAffetedFolder) >= 1)
                            <form id="assignDocumentsForm" action="{{ route('documents.assign') }}" method="POST">
                                @csrf
                                <input type="hidden" name="folder_id" id="folder_id">
                                <div class="app-datatable-default overflow-auto">

                                    <table id="example" class="display app-data-table default-data-table">
                                        <thead>
                                            <tr>
                                                <th>Choix</th>
                                                <th>Document</th>
                                                <th>Type de document</th>
                                                <th>documents</th>
                                                <th>Fin de conservation</th>
                                                <th>Date de création</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($documentNotAffetedFolder as $doc)
                                                <tr>
                                                    <td>
                                                        <input type="checkbox" name="documents[]" value="{{ $doc->id }}">
                                                    </td>
                                                    <td>{{ $doc->r_libelle }}</td>
                                                    <td>{{ $doc->documentType->r_libelle ?? '-' }}</td>
                                                    <td>
                                                        <ol>
                                                            @foreach($doc->files as $value)
                                                                <a class="" onclick='showDocument(@json($value))'>
                                                                    <li><i class="ph-duotone ph-file-text text-success fs-18"></i> &nbsp;{{ $value->r_nom_fichier }}</li>
                                                                    <br>
                                                                </a>
                                                            @endforeach
                                                        </ol>
                                                    </td>
                                                    <td>
                                                        @if($doc->r_status == 'expired')
                                                            <span class="text-danger">{{ $doc->date_conservation_fin }}</span>
                                                        @else
                                                            {{ $doc->date_conservation_fin }}
                                                        @endif
                                                    </td>
                                                    <td>{{ $doc->created_at }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <button type="submit" class="btn btn-success mt-2"><i class="fa-regular fa-folder"></i> &nbsp; Ajouter au dossier sélectionné</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>


            <!-- Dossiers Tree -->
            <div class="col-md-5">
                <h3>Arborescence des dossiers</h3>
                <div class="tree">
                    @include('pages.configuration.dossier.dossier-tree', ['dossiers' => $dossiers])
                </div>
                <form id="remove-docs-form" method="POST" action="{{ route('folders.removeDocuments') }}">
                    @csrf
                    <input type="hidden" name="docs_ids" id="docs_ids">
                    <button type="submit" class="btn btn-danger mb-3">
                        <i class="fa-solid fa-xmark"></i>&nbsp;Retirer du(s) dossier(s)
                    </button>
                </form>
                </div>
            </div>
            <!-- Advance Table end -->

        </div>

                <!-- END Page Content -->

            @section('script')

                <!-- select2 -->
                <script src="{{asset('assets/vendor/select/select2.min.js')}}"></script>


                <!--js-->
                <script src="{{asset('assets/js/select.js')}}"></script>

                <script src="{{ asset('js/jsscript.js') }}" ></script>
                <script src="{{ asset('js/jsscript_selct2.js') }}" ></script>

            <!-- data table js -->
            <script src="{{asset('assets/vendor/datatable/jquery.dataTables.min.js')}}"></script>

            <!-- js-->
            <script src="{{asset('assets/js/data_table.js')}}"></script>
            @endsection
            

            <script>
                document.addEventListener("DOMContentLoaded", function () {

                    // Gestion des clics sur les dossiers (toggle + sélection)
                    document.querySelectorAll(".folder-toggle").forEach(function(toggle){

                        toggle.addEventListener("click", function(e){
                            e.stopPropagation(); // éviter la propagation aux parents

                            // --- Toggle ouverture/fermeture ---
                            let children = this.nextElementSibling;
                            let icon = this.querySelector(".folder-icon");
                            let sign = this.querySelector(".folder-sign");

                            if(children){
                                children.classList.toggle("show"); // toggle display

                                if(children.classList.contains("show")){
                                    icon.classList.remove("fa-folder");
                                    icon.classList.add("fa-folder-open");
                                    sign.textContent = "-";
                                } else {
                                    icon.classList.remove("fa-folder-open");
                                    icon.classList.add("fa-folder");
                                    sign.textContent = "+";
                                }
                            }

                            // --- Sélection visuelle ---
                            document.querySelectorAll(".folder-item").forEach(f => f.classList.remove("selected-folder"));
                            this.classList.add("selected-folder");

                            // --- Mettre à jour le champ caché pour le formulaire si besoin ---
                            let selectedFolderId = this.dataset.id;
                            document.getElementById('folder_id').value = selectedFolderId;
                        });

                    });

                    // --- Si tu veux ouvrir automatiquement un dossier spécifique après ajout de document ---
                    let currentFolderId = "{{ session('current_folder_id') ?? '' }}";
                    console.log(currentFolderId);
                    
                    if(currentFolderId){
                        let folder = document.querySelector(`.folder-item[data-id='${currentFolderId}']`);
                        if(folder){
                            folder.classList.add("selected-folder");

                            let children = folder.nextElementSibling;
                            let icon = folder.querySelector(".folder-icon");
                            let sign = folder.querySelector(".folder-sign");

                            if(children){
                                children.classList.add("show");
                                children.style.maxHeight = children.scrollHeight + "px";
                                icon.classList.remove("fa-folder");
                                icon.classList.add("fa-folder-open");
                                sign.textContent = "-";
                            }
                        }
                    }

                });



                document.getElementById('remove-docs-form').addEventListener('submit', function(e){
                e.preventDefault();

                // Récupérer les documents cochés
                let selectedDocs = Array.from(document.querySelectorAll('.remove-doc:checked'))
                                        .map(input => input.value);

                if(selectedDocs.length === 0){
                    alert("Veuillez sélectionner au moins un document !");
                    return;
                }

                // Mettre les IDs dans le champ hidden
                document.getElementById('docs_ids').value = selectedDocs.join(',');

                // Envoyer le formulaire
                this.submit();
            });

   
</script>


@endsection




