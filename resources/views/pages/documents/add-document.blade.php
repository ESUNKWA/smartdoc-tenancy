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

                    

                    <!-- Breadcrumb start -->
                    <div class="row m-1">
                        <div class="col-12 ">
                            <ul class="app-line-breadcrumbs mb-3">
                                <li class="">
                                    <a href="{{ route('document.create.step1') }}" class="f-s-14 f-w-500">
                                        <span>
                                            <i class="ti ti-folder text-warning f-s-24"></i>
                                            @if($current_dossier->parents !== null)
                                                 {{$current_dossier->parents->r_nom}}
                                            @endif
                                        </span>
                                    </a>
                                </li>
                                <li class="active">
                                    <a href="#" class="f-s-14 f-w-500">
                                        {{$current_dossier->r_nom}}
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <!-- Breadcrumb end -->

                    <form {{-- action="{{ route('document.create') }}" --}} method="GET">
                        @csrf
                        <label for="type" class="form-label">Type de document :</label>
                        <select name="type_id" class="select-basic-multiple-four w-100 select_primary" onchange="this.form.submit()">
                            <option value="">-- Types de documents --</option>
                            @foreach($types as $type)
                            <option value="{{ $type->id }}" {{ request('type_id') == $type->id ? 'selected' : '' }}>
                                {{ $type->r_libelle }}
                            </option>
                            @endforeach
                        </select>
                    </form>

                  <br>
                  <br>

                  
                    @if($fields)
                        <form class="row g-3 needs-validation " action="{{ route('document.store') }}" method="POST" enctype="multipart/form-data" id="pdfForm">
                            @csrf
                            <input type="hidden" name="type_id" value="{{ $type_id }}">
                            <input type="hidden" name="dossier" value="{{ $current_dossier }}">
                            
                            @foreach($fields as $field)
                                <div class="col-md-4 mb-3">
                                    <label class="fw-bold" >{{ $field->label }}</label>
                                    @switch($field->type)
                                    @case('text')
                                        <input type="text" name="fields[{{ $field->id }}]" class="form-control">
                                        @break
                                    @case('textarea')
                                        <textarea name="fields[{{ $field->id }}]" class="form-control"></textarea>
                                        @break
                                    @case('date')
                                        <input type="date" name="fields[{{ $field->id }}]" class="form-control">
                                        @break
                                    @case('number')
                                        <input type="number" name="fields[{{ $field->id }}]" class="form-control">
                                        @break
                                    @case('select')
                                        <select name="fields[{{ $field->id }}]" class="form-control">
                                        @foreach(json_decode($field->options) as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                        </select>
                                        @break
                                    @endswitch
                                </div>
                            @endforeach

                        
                           {{--  <div class="col-md-4" hidden>
                                <label class="form-label" for="dossier">Dossiers principal <span class="text-danger">*</span></label>
                                <select class="select-basic-multiple-four w-100 select_primary form-control" id="dossier" name="dossier" style="width: 100%;" >
                                <option></option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                    @foreach ($dossiers as $dossier)
                                        <option value="{{ $dossier }}" class="test" data-id="{{ $dossier }}">{{ $dossier->r_nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4" hidden>
                                    <label class="form-label" for="sousdossiers">sous-dossiers <span class="text-danger">*</span></label>
                                    <select class="select-basic-multiple-four w-100 select_primary" id="sousdossiers" name="sousdossiers" style="width: 100%;" data-placeholder="">

                                    </select>
                            </div> --}}

                            <div class="col-md-12">
                                <label class="form-label" for="libelle">Libellé du document <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="libelle" name="libelle" placeholder="" required>

                            </div>

                            {{-- <div class="col-md-6">
                                <label for="emplacement" class="form-label">Rayon </label>
                                <select class="select-basic-multiple-four w-100 select_primary " id="emplacement" name="emplacement" style="width: 100%;" data-placeholder="">
                                    <option></option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                    @foreach ($emplacements as $emplacement)
                                        <option value="{{ $emplacement }}" class="" data-id="{{ $emplacement }}">{{ $emplacement->r_nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="conteneur">Boîte d'archive <span class="text-danger">*</span></label>
                                <select class="select-basic-multiple-four w-100 select_primary" id="conteneur" name="conteneur" style="width: 100%;" data-placeholder="">
                                </select>

                            </div> --}}
                            

                            <div class="col-md-12" >
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="mb-3">
                                            <label for="fichierInput" class="form-label">Charger les documents PDF</label>
                                            <input type="file" class="form-control"name="fichier[]" id="fichierInput" accept="application/pdf">
                                        </div>
                                    
                                        <div class="mb-3">
                                            <table class="table table-bordered" id="fileTable">
                                                <thead>
                                                    <tr>
                                                        <th>Nom du fichier</th>
                                                        <th>Aperçu</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>

                                        <div class="col-md-12">
                                            <label for="emplacement" class="form-label">Rayon </label>
                                            <select class="select-basic-multiple-four w-100 select_primary " id="emplacement" name="emplacement" style="width: 100%;" data-placeholder="">
                                                <option></option><!-- Required for data-placeholder attribute to work with Select2 plugin -->
                                                @foreach ($emplacements as $emplacement)
                                                    <option value="{{ $emplacement }}" class="" data-id="{{ $emplacement }}">{{ $emplacement->r_nom }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-12">
                                            <label class="form-label" for="conteneur">Boîte d'archive <span class="text-danger">*</span></label>
                                            <select class="select-basic-multiple-four w-100 select_primary" id="conteneur" name="conteneur" style="width: 100%;" data-placeholder="">
                                            </select>
            
                                        </div>
                                        

                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label class="form-label">Accéssibilité</label>
                                                <div class="space-x-2">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="accessibilite1" name="accessibilite" value="prive">
                                                    <label class="form-check-label" for="accessibilite1">Privé</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" id="accessibilite2" name="accessibilite" value="public">
                                                    <label class="form-check-label" for="accessibilite2">Public</label>
                                                </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                    <label class="form-label">Droit d'accès au document</label>
                                                    <div class="space-x-2">
                                                        @foreach ($droits as $droit)
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="checkbox" value="{{ $droit->id }}" id="droit-acces{{ $droit->id }}" name="droit_acces[]" @if ($droit->r_type_droit=='Lecture')
                                                                    @checked(true)
                                                                @endif>
                                                                <label class="form-check-label text-{{ $droit->r_color }}" for="droit-acces{{ $droit->id }}">{{ $droit->r_type_droit }}</label>
                                                            </div>
                                                        @endforeach
                
                                                    </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-md-7">
                                        <div class="mb-3">
                                            <iframe id="pdfPreview" width="100%" height="400px" style="display: none; border: 1px solid #ccc;"></iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            

                            
                        
                            

                            

                            

                            <div class="col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description"
                                    autocomplete="off" value=""></textarea>

                            </div>

                            {{-- <div class="col-lg-4">
                                    <label class="form-label">Accéssibilité</label>
                                    <div class="space-x-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="accessibilite1" name="accessibilite" value="prive">
                                        <label class="form-check-label" for="accessibilite1">Privé</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" id="accessibilite2" name="accessibilite" value="public">
                                        <label class="form-check-label" for="accessibilite2">Public</label>
                                    </div>
                                    </div>
                            </div>
                            <div class="col-lg-6">
                                    <label class="form-label">Droit d'accès au document</label>
                                    <div class="space-x-2">
                                        @foreach ($droits as $droit)
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" value="{{ $droit->id }}" id="droit-acces{{ $droit->id }}" name="droit_acces[]" @if ($droit->r_type_droit=='Lecture')
                                                    @checked(true)
                                                @endif>
                                                <label class="form-check-label text-{{ $droit->r_color }}" for="droit-acces{{ $droit->id }}">{{ $droit->r_type_droit }}</label>
                                            </div>
                                        @endforeach

                                    </div>
                            </div> --}}

                            <div class="col-12">
                                <button class="btn btn-primary" type="submit">Enregistrer</button>
                            </div>
                        </form>
                    @endif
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
   
    

    <script>
        const fichierInput = document.getElementById('fichierInput');
        const fileTableBody = document.querySelector('#fileTable tbody');
        const pdfPreview = document.getElementById('pdfPreview');
        const form = document.getElementById('pdfForm');
    
        let selectedFiles = [];
    
        fichierInput.addEventListener('change', function () {
            const file = this.files[0];
            if (!file || file.type !== 'application/pdf') return;
    
            selectedFiles.push(file);
            renderFileTable();
            fichierInput.value = ''; // Reset input for re-upload
        });
    
        function renderFileTable() {
            fileTableBody.innerHTML = '';
    
            selectedFiles.forEach((file, index) => {
                const row = document.createElement('tr');
    
                // Nom
                const nameCell = document.createElement('td');
                nameCell.textContent = file.name;
    
                // Aperçu
                const previewCell = document.createElement('td');
                const viewBtn = document.createElement('button');
                viewBtn.textContent = "Voir";
                viewBtn.type = "button";
                viewBtn.className = "btn btn-sm btn-secondary";
                viewBtn.onclick = () => {
                    const url = URL.createObjectURL(file);
                    pdfPreview.src = url;
                    pdfPreview.style.display = 'block';
                };
                previewCell.appendChild(viewBtn);
    
                // Supprimer
                const actionCell = document.createElement('td');
                const deleteBtn = document.createElement('button');
                deleteBtn.textContent = "Supprimer";
                deleteBtn.type = "button";
                deleteBtn.className = "btn btn-sm btn-danger";
                deleteBtn.onclick = () => {
                    selectedFiles.splice(index, 1);
                    renderFileTable();
                };
                actionCell.appendChild(deleteBtn);
    
                row.appendChild(nameCell);
                row.appendChild(previewCell);
                row.appendChild(actionCell);
                fileTableBody.appendChild(row);
            });
        }
    
        // Soumettre tous les fichiers
        form.addEventListener('submit', function (e) {
            if (selectedFiles.length === 0) {
                e.preventDefault();
                alert("Veuillez ajouter au moins un fichier.");
                return;
            }
    
            // Création dynamique des fichiers dans le formulaire
            selectedFiles.forEach((file, i) => {
                const fileInput = document.createElement('input');
                fileInput.type = 'file';
                fileInput.name = 'fichiers[]';
                fileInput.files = createFileList([file]);
                fileInput.style.display = 'none';
                form.appendChild(fileInput);
            });
        });
    
        // Fonction pour générer un FileList compatible (non natif)
        function createFileList(files) {
            const dataTransfer = new DataTransfer();
            files.forEach(file => dataTransfer.items.add(file));
            return dataTransfer.files;
        }
    </script>


   
  @endsection
