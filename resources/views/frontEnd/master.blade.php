<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <!-- ====== CSS Files ====== -->
    <link rel="stylesheet" href="{{ asset('frontend/vendor/fonts/remixicon/remixicon.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/fonts/flag-icons.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/libs/node-waves/node-waves.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/css/rtl/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/vendor/css/rtl/theme-bordered.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/demo.css') }}" />
</head>

<body>
 <!-- Layout container -->
<div class="layout-page">
  
  <!-- Navbar -->
  @include('frontEnd.home.navbar')


  @include('frontEnd.home.sidebar')
 
  

  <!-- Content wrapper -->
  <div class="content-wrapper">

    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        @yield('content')
    </div>
    <!-- / Content -->

   

  </div>
  <!-- /Content wrapper -->
</div>
<!-- /Layout page -->
@include('frontEnd.home.footer')


    <!-- ====== JS Files ====== -->
    <script src="{{ asset('frontend/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('frontend/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('frontend/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('frontend/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('frontend/vendor/libs/node-waves/node-waves.js') }}"></script>
    <script src="{{ asset('frontend/vendor/js/menu.js') }}"></script>
    <script src="{{ asset('frontend/js/main.js') }}"></script>
   
</body>
</html>
