<ul class="tree">
    @foreach($dossiers as $dossier)
        <li>
            <span class="folder-toggle folder-item" data-id="{{ $dossier->id }}">
                <span class="folder-sign">+</span>
                <i class="fa-solid fa-folder folder-icon"></i>
                <strong>{{ $dossier->r_nom }}</strong>
            </span>

            <div class="children">

                {{-- Documents --}}
                {{-- @if($dossier->documents->count())
                    <ul>
                        @foreach($dossier->documents as $doc)
                        
                            <li class="document-item">
                                <input type="checkbox" class="remove-doc" value="{{ $doc->id }}">
                                {{ $doc->r_libelle }}
                                    <ul>
                                        @foreach($doc->files as $value)
                                            <li onclick='showDocument(@json($value), @json($doc))' style="cursor:pointer;" class="mb-2">
                                                <i class="fa-solid fa-file-pdf fa-fw text-success"></i>
                                                &nbsp;{{ $value->r_nom_fichier }}
                                            </li><br>
                                        @endforeach
                                    </ul>
                            </li>
                        @endforeach
                    </ul>
                @endif --}}
                @if($dossier->documents->count())
                    <div class="document-list">

                    @foreach($dossier->documents as $doc)

                    <div class="card mb-3 shadow-sm">

                        <!-- Header document -->
                        <div class="card-header d-flex justify-content-between align-items-center">

                            <div>
                                <input type="checkbox" class="remove-doc me-2" value="{{ $doc->id }}">
                                <span>Document Ref: <strong>{{ $doc->r_num_doc }}</strong></span> &nbsp;|&nbsp;
                                <strong>{{ $doc->r_libelle }}</strong>
                            </div>

                            <div>
                                <a href="{{ route('document.edit', ['document'=>$doc->id]) }}" class="text-primary">
                                    <i class="fa-solid fa-pencil"></i>
                                </a>
                            </div>

                        </div>

                        <!-- Fichiers -->
                        <div class="card-body p-2">

                            @foreach($doc->files as $value)

                            <div class="d-flex align-items-center mb-2 file-row"
                                onclick='showDocument(@json($value), @json($doc))'
                                style="cursor:pointer">

                                <i class="fa-solid fa-file-pdf text-danger me-2"></i>

                                <span class="flex-grow-1">
                                    {{ $value->r_nom_fichier }}
                                </span>

                                <i class="fa-solid fa-eye text-secondary"></i>

                            </div>

                            @endforeach

                        </div>

                    </div>

                    @endforeach

                    </div>
                @endif
                {{-- Sous-dossiers --}}
                @if($dossier->childrenRecursive->count())
                    @include('pages.configuration.dossier.dossier-tree', [
                        'dossiers' => $dossier->childrenRecursive
                    ])
                @endif

            </div>
        </li>
    @endforeach
</ul>
