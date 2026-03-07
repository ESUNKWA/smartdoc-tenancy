<!-- Menu Navigation starts -->
<nav>
    <div class="app-logo d-none d-md-block" style="text-align: center;">

        <img src="{{ asset('assets/images/smart_doc/logo_editik.png') }}"
        class="img-responsive" alt="" srcset="" style="height: 80px;
        width: 80px;" ><span style="font-size: 20px;" >Smart-Doc</span>
        {{-- <a class="logo d-inline-block" href="{{ route('index') }}">
            <i class="ph-duotone  ph-folder-open"></i>
        </a> --}}

        <span class="bg-light-primary toggle-semi-nav">
          <i class="ti ti-chevrons-right f-s-20"></i>
        </span>
    </div>
    <div class="app-nav" id="app-simple-bar">
        <ul class="main-nav p-0 mt-2">

            <li class="no-sub">
                <a class="" href="{{route('dash')}}">
                    <i class="ph-duotone  ph-squares-four"></i> Tableau de bord
                </a>
            </li>
            <li class="no-sub">
                <a class="" href="{{route('folders.list')}}">
                    <i class="ph-duotone  ph-folders"></i> Dossiers
                </a>
            </li>
            <li class="no-sub">
                <a class="" href="{{route('show.partage.document')}}">
                    <i class="fa-solid fa-share fa-fw"></i>Partages
                </a>
            </li>

            <li>
                <a class="" data-bs-toggle="collapse" href="#document" aria-expanded="false">
                    <i class="ph-duotone  ph-files"></i>
                    Gestion document
                </a>
                <ul class="collapse" id="document">
                    <li><a href="{{route('document.create')}}">Ajouter un document</a></li>
                    <li><a href="{{route('dossiers.tree')}}">Organiser documents</a></li>
                    <li><a href="#">Bordereaux</a></li>
                    <li><a href="{{ route('recherche.avancee.get') }}">Recherche avancée</a></li>
                </ul>

            </li>

            <li>
                <a class="" data-bs-toggle="collapse" href="#archives" aria-expanded="false">
                    <i class="ph-duotone  ph-folder-open"></i>
                    archives
                </a>
                <ul class="collapse" id="archives">
                    <li><a href="{{ route('fin_conservation') }}">Fin de conservation</a></li>
                    <li><a href="{{ route('archives.index') }}">Documents archivés</a></li>
                </ul>

            </li>

            @hasanyrole('admin|SuperAdmin|responsable')
                <li>
                    <a class="" data-bs-toggle="collapse" href="#configuration" aria-expanded="false">
                        <i class="ph-duotone  ph-sliders"></i>
                        Configuration
                    </a>
                    <ul class="collapse" id="configuration">
                        <li><a href="{{ url('type-document') }}">types de documents</a></li>                    
                        <li><a href="{{ route('emplacement.physique') }}">Rayons</a></li>
                        <li><a href="{{ route('conteneur') }}">Boîtes d'archives</a></li>
                        <li><a href="{{ route('droit.acces.list') }}">Accès documents</a></li>
                    </ul>

                </li>
             @endhasanyrole

           @hasanyrole('admin|SuperAdmin|responsable')
                <li>
                    <a class="" data-bs-toggle="collapse" href="#users" aria-expanded="false">
                        <i class="ph-duotone  ph-users"></i>
                        Gestion des utilisateurs
                    </a>
                    <ul class="collapse" id="users">
                        <li><a href="{{ route('services.index') }}">Services</a></li>
                        @hasanyrole('SuperAdmin')
                            <li><a href="{{ route('roles.index') }}">Rôles</a></li>
                            <li><a href="{{ route('permissions.index') }}">Permissions</a></li>
                         @endhasanyrole
                        <li><a href="{{ route('users.index') }}">Utilisateurs</a></li>
                    </ul>

                </li>   
            @endhasanyrole
        </ul>
    </div>

    <div class="menu-navs">
        <span class="menu-previous"><i class="ti ti-chevron-left"></i></span>
        <span class="menu-next"><i class="ti ti-chevron-right"></i></span>
    </div>

</nav>
<!-- Menu Navigation ends -->
