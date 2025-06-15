<!-- Menu Navigation starts -->
<nav>
    <div class="app-logo" style="text-align: center;">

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
                <a class="" href="{{route('demo')}}">
                    <i class="ph-duotone  ph-squares-four"></i> Voir la démo
                </a>
            </li>
            <li class="no-sub">
                <a class="" href="https://smartdoc.ekwatech.com">
                    <i class="ph-duotone  ph-squares-four"></i> Retour à la page de connexion
                </a>
            </li>
             <li class="no-sub">
                <a class="" href="https://ekwatech.com">
                    <i class="ph-duotone  ph-squares-four"></i> Allez sur notre site web
                </a>
            </li>
            

        </ul>
    </div>

    <div class="menu-navs">
        <span class="menu-previous"><i class="ti ti-chevron-left"></i></span>
        <span class="menu-next"><i class="ti ti-chevron-right"></i></span>
    </div>

</nav>
<!-- Menu Navigation ends -->
