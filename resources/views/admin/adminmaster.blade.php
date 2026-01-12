<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>mahabidya </title>

    <!-- Meta -->
    <meta name="description" content="mahabidya  ">
    <meta property="og:title" content="mahabidya ">
    <meta property="og:description" content="mahabidya  ">
    <meta property="og:type" content="Website">
    <link rel="shortcut icon" href="{{asset('admin/assets/images/favicon.svg')}}">

    
    <link rel="stylesheet" href="{{asset('admin/assets/fonts/remix/remixicon.css')}}">
    <link rel="stylesheet" href="{{asset('admin/assets/css/main.min.css')}}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{asset('admin/assets/vendor/dropzone/dropzone.min.css')}}" />

    <link rel="stylesheet" href="{{asset('admin/assets/vendor/overlay-scroll/OverlayScrollbars.min.css')}}">
  </head>

  <body>

    <!-- Loading starts -->
    <div id="loading-wrapper">
      <div class='spin-wrapper'>
        <div class='spin'>
          <div class='inner'></div>
        </div>
        <div class='spin'>
          <div class='inner'></div>
        </div>
        <div class='spin'>
          <div class='inner'></div>
        </div>
        <div class='spin'>
          <div class='inner'></div>
        </div>
        <div class='spin'>
          <div class='inner'></div>
        </div>
        <div class='spin'>
          <div class='inner'></div>
        </div>
      </div>
    </div>
    <!-- Loading ends -->

    <!-- Page wrapper starts -->
    <div class="page-wrapper">

      <!-- App header starts -->
      <div class="app-header d-flex align-items-center">

        <!-- Toggle buttons starts -->
        <div class="d-flex">
          <button class="toggle-sidebar">
            <i class="ri-menu-line"></i>
          </button>
          <button class="pin-sidebar">
            <i class="ri-menu-line"></i>
          </button>
        </div>
        <!-- Toggle buttons ends -->

        <!-- App brand starts -->
        <div class="app-brand ms-3">
          <a href="/" class="d-lg-block d-none">
            <img src="admin/assets/images/logo.svg" class="logo" alt="mahabidya  ">
          </a>
          <a href="/" class="d-lg-none d-md-block">
            <img src="admin/assets/images/logo.svg" class="logo" alt="mahabidya  ">
          </a>
        </div>
        <!-- App brand ends -->

        <!-- App header actions starts -->
        <div class="header-actions">

          <!-- Search container starts -->
          
          <!-- Search container ends -->

       
          <!-- Header actions ends -->

          <!-- Header user settings starts -->
          <div class="dropdown ms-2">
            <a id="userSettings" class="dropdown-toggle d-flex align-items-center" href="#!" role="button"
              data-bs-toggle="dropdown" aria-expanded="false">
              <div class="avatar-box"> <i class="fa fa-cog"></i><span class="status busy"></span></div>
            </a>
            <div class="dropdown-menu dropdown-menu-end shadow-lg">
              <div class="px-3 py-2">
                <span class="small">Admin</span>
                <h6 class="m-0">{{Auth::user()->name}}</h6>
              </div>
              <div class="mx-3 my-2 d-grid">
              <a href="{{route('admin_updatepassword')}}"    class="btn btn-warning">Chage Password</a>
              </div>
           
              <div class="mx-3 my-2 d-grid">
              <a href="{{route('logout')}}"  onclick="event.preventDefault(); document.getElementById('logout-form').submit();"  class="btn btn-danger">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form> 
                 </div>
            </div>
          </div>
          <!-- Header user settings ends -->

        </div>
        <!-- App header actions ends -->

      </div>
      <!-- App header ends -->

      <!-- Main container starts -->
      <div class="main-container">

        <!-- Sidebar wrapper starts -->
        @include('admin.inc.sidebar')
        <!-- Sidebar wrapper ends -->

        <!-- App container starts -->
        <div class="app-container">

          <!-- App hero header starts -->
          @yield('content') 
          <!-- App body ends -->

          <!-- App footer starts -->
          <div class="app-footer bg-white">
          <span>© Metaveos technologies pvt ltd admin {{date('Y')}}</span>
          </div>
          <!-- App footer ends -->

        </div>
        <!-- App container ends -->

      </div>
      <!-- Main container ends -->

    </div>
    <!-- Page wrapper ends -->
 
    <script src="{{asset('admin/assets/js/jquery.min.js')}}"></script>
    <script src="{{asset('admin/assets/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('admin/assets/js/moment.min.js')}}"></script>

    
    <script src="{{asset('admin/assets/vendor/overlay-scroll/jquery.overlayScrollbars.min.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/overlay-scroll/custom-scrollbar.js')}}"></script>

    <!-- Apex Charts -->
    <script src="{{asset('admin/assets/vendor/apex/apexcharts.min.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/apex/custom/home/patients.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/apex/custom/home/treatment.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/apex/custom/home/available-beds.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/apex/custom/home/earnings.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/apex/custom/home/gender-age.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/apex/custom/home/claims.js')}}"></script>
    <script src="{{asset('admin/assets/vendor/dropzone/dropzone.min.js')}}"></script>
<!-- summernote -->

<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

    <script>
        $(document).ready(function () {
            $("#mySummernote").summernote(
                { height: 250, }
            );
            $('.dropdown-toggle').dropdown();
        });
    </script>
    <!-- Custom JS files -->
    <script src="{{asset('admin/assets/js/custom.js')}}"></script>
  </body>


 </html>