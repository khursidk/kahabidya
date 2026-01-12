@extends('admin.adminmaster')
@section('content')
<div class="app-hero-header d-flex align-items-center">

<!-- Breadcrumb starts -->
<ol class="breadcrumb">
  <li class="breadcrumb-item">
    <i class="ri-home-8-line lh-1 pe-3 me-3 border-end"></i>
    <a href="/">Home</a>
  </li>
  <li class="breadcrumb-item text-primary" aria-current="page">
    Dashboard
  </li>
</ol>
<!-- Breadcrumb ends -->

<!-- Sales stats starts -->
<div class="ms-auto d-lg-flex d-none flex-row">
  <div class="d-flex flex-row gap-1 day-sorting">
    <button class="btn btn-sm btn-primary">Today</button>
    <button class="btn btn-sm">7d</button>
    <button class="btn btn-sm">2w</button>
    <button class="btn btn-sm">1m</button>
    <button class="btn btn-sm">3m</button>
    <button class="btn btn-sm">6m</button>
    <button class="btn btn-sm">1y</button>
  </div>
</div>
<!-- Sales stats ends -->

</div>
<!-- App Hero header ends -->

<!-- App body starts -->
<div class="app-body">

<!-- Row starts -->
<div class="row gx-3">
  <div class="col-xxl-12 col-sm-12">
    <div class="card mb-3 bg-2">
      <div class="card-body">
        <div class="py-4 px-3 text-white">
          <h6>Good Morning,</h6>
          <h2>{{Auth::user()->name}}</h2>
          <h5>Well come</h5>
         
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Row ends -->

<!-- Row starts -->
 
<!-- Row ends -->

<!-- Row starts -->
<div class="row gx-3">
  <div class="col-xl-2 col-sm-6 col-12">
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex flex-column align-items-center">
          <div class="icon-box md rounded-5 bg-primary mb-3">
            <i class="ri-verified-badge-line fs-4 lh-1"></i>
          </div>
          <h6>Appointments</h6>
          <h2 class="text-primary m-0">639</h2>
        </div>
      </div>
    </div>
  </div>
  
  <div class="col-xl-2 col-sm-6 col-12">
    <div class="card mb-3">
      <div class="card-body">
        <div class="d-flex flex-column align-items-center">
          <div class="icon-box md rounded-5 bg-primary mb-3">
            <i class="ri-psychotherapy-line fs-4 lh-1"></i>
          </div>
          <h6>Staff</h6>
          <h2 class="text-primary m-0">296</h2>
        </div>
      </div>
    </div>
  </div>
  
</div>
<!-- Row ends -->

<!-- Row starts -->
 
<!-- Row ends -->

</div>
@endsection