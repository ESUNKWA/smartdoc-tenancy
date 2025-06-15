
@extends('demo-layout.master')
@section('title', 'Blog Details')
@section('css')
    <!-- glight css -->
    <link rel="stylesheet" href="{{asset('assets/vendor/glightbox/glightbox.min.css')}}">

    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/vendor/bootstrap/bootstrap.min.css')}}">


    <!-- slick css -->
    <link rel="stylesheet" href="{{asset('assets/vendor/slick/slick.css')}}">
    <link rel="stylesheet" href="{{asset('assets/vendor/slick/slick-theme.css')}}">
@endsection
@section('main-content')
    <div class="container-fluid">
        <!-- Breadcrumb start -->
        <div class="row m-1">
            <div class="col-12 ">
                <h4 class="main-title">Application de gestion électronique de document</h4>
                <ul class="app-line-breadcrumbs mb-3">
                    <li class="">
                        <a href="#" class="f-s-14 f-w-500">
                      <span>
                        <i class="ph-duotone  ph-stack f-s-16"></i> Démo
                      </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <!-- Breadcrumb end -->

        <!-- Blog Details start -->
        
        <div class="row">
            <div class="col-lg-8 col-xxl-8">
                <div class="card">
                    <div class="card-body">
                        <div class="post-div mb-3">
                            <div class="row g-2">
                                <div class="col-12">
                                    <img class="w-100 h-400 rounded" src="{{asset('assets/images/smart_doc/1.png')}}" class="img-fluid" alt="image" >
                                    
                                </div>
                                <h6>Cliquer sur les images en dessous pour visualiser</h6>
                                <div class="col-6 col-sm-3">
                                    <a href="{{asset('assets/images/smart_doc/1.png')}}" class="glightbox img-fluid" data-glightbox="type: image;">
                                        <img src="{{asset('assets/images/smart_doc/1.png')}}" class="img-fluid" alt="image" >
                                    </a>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <a href="{{asset('assets/images/smart_doc/2.png')}}" class="glightbox img-fluid" data-glightbox="type: image;">
                                        <img src="{{asset('assets/images/smart_doc/2.png')}}" class="img-fluid" alt="image" >
                                    </a>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <a href="{{asset('assets/images/smart_doc/3.png')}}" class="glightbox img-fluid" data-glightbox="type: image;">
                                        <img src="{{asset('assets/images/smart_doc/3.png')}}" class="img-fluid" alt="image" >
                                    </a>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <a href="{{asset('assets/images/smart_doc/4.png')}}" class="glightbox img-fluid" data-glightbox="type: image;">
                                        <img src="{{asset('assets/images/smart_doc/4.png')}}" class="img-fluid" alt="image" >
                                    </a>
                                </div>
                                
                            </div>
                        </div>

                       
                    </div>
                </div>
        </div>
        <!-- Blog Details end -->
    </div>
@endsection

@section('script')

    <!-- Glightbox js -->
    <script src="{{asset('assets/vendor/glightbox/glightbox.min.js')}}"></script>

    <!-- blog js -->
    <script src="{{asset('assets/js/blog.js')}}"></script>
@endsection
