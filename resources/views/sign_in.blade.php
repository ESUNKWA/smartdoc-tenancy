@section('title', 'Sign In')
@include('layout.head')

@include('layout.css')

<body class="sign-in-bg">
<div class="app-wrapper d-block">
    <div class="main-container">
        <!-- Body main section starts -->
        <div class="container">
            <div class="row sign-in-content-bg">
                <div class="col-lg-6 image-contentbox d-none d-lg-block">
                    <div class="form-container text-center">
                        <div class="signup-content mt-4 text-center">
                            <span>
                                <h1>Smart-DOC CI/CD TEST</h1>
                            </span>
                        </div>

                        <div class="signup-bg-img">
                            <img src="{{asset('assets/images/smart_doc/logo_editik.png')}}" height="300" width="300" alt="" class="img-responsive">
                        </div>

                        <small><b>Consulter et éditer vos états</b></small>
                    </div>

                </div>
                <div class="col-lg-6 form-contentbox">
                    <div class="form-container">

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <span class="alert-icon"><span class="visually-hidden">Warning</span></span>
                                <p> {{ session('success') }}</p>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="Close"><span class="visually-hidden">Close</span></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form class="app-form" action="{{ route('login.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-12">
                                    <div class="mb-5 text-center text-lg-start">
                                        <h2 class="text-primary f-w-600">Bienvenue Smart-doc</h2>
                                        <p>Connectez-vous avec vos données que vous avez saisies lors de votre inscription</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Adresse email</label>
                                        <input type="text" class="form-control" name="email" placeholder="Enter Your Username" id="username">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Mot de passe</label>
                                        <a href="{{route('password_reset')}}" class="link-primary float-end">Forgot Password ?</a>
                                        <input type="password" name="password" class="form-control" placeholder="Enter Your Password" id="password">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Body main section ends -->
    </div>
</div>


</body>
@section('script')


    <!-- Bootstrap js-->
    <script src="{{asset('assets/vendor/bootstrap/bootstrap.bundle.min.js')}}"></script>
@endsection

