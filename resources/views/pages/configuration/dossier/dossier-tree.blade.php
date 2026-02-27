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
            @if($dossier->documents->count())
                <ul>
                    @foreach($dossier->documents as $doc)
                        <li class="document-item">
                            <input type="checkbox" class="remove-doc" value="{{ $doc->id }}">
                            <i class="ph-duotone ph-file-text text-success fs-18"></i>
                            {{ $doc->r_libelle }}
                        </li>
                    @endforeach
                </ul>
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
