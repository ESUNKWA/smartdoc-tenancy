<!DOCTYPE html>
<html lang="fr">

<head>
    <!-- All meta and title start-->
@include('demo-layout.head')
<!-- meta and title end-->

    <!-- css start-->
@include('demo-layout.css')
<!-- css end-->
</head>

<body>
<!-- Loader start-->
<div class="app-wrapper">
    <div class="loader-wrapper">
        <div class="loader_16"></div>
    </div>
    <!-- Loader end-->

    <!-- Menu Navigation start -->
@include('demo-layout.sidebar')
<!-- Menu Navigation end -->


    <div class="app-content">
        <!-- Header Section start -->
    {{-- @include('demo-layout.header') --}}
    <!-- Header Section end -->

        <!-- Main Section start -->
        <main>
            {{-- main body content --}}
            @yield('main-content')
        </main>
        <!-- Main Section end -->
    </div>

    <!-- tap on top -->
    <div class="go-top">
      <span class="progress-value">
        <i class="ti ti-arrow-up"></i>
      </span>
    </div>

    <!-- Footer Section start -->
     @include('demo-layout.footer')
    <!-- Footer Section end -->
</div>
</body>

@include('demo-layout.script')
<!-- scripts end-->

</html>
