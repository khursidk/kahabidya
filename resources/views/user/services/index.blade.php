@extends('user.usermaster')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Services</h4>

                

            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">

                @if(session('message'))
                <div class="alert alert-success">{{session('message')}}</div>
            @endif                    

                    <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>service Platform</th>
                                <th>service Title</th>
                                 <th>service Description</th>
                                 <th>  Reference link</th>
                                 <th>  Start Date</th>
                                 <th>  Min order</th>
                                 <th>  Max Order</th>
                                 <th>  Speed</th>
                                 <th>  Price Per 1000</th>
                                 <th>  rating</th>
                                 <th>  Details</th>
                                 <th>Buy Now</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($service as $item)
                            <tr>
                                <td>{{$item->service_platform}}</td>
                                <td>{{$item->service_title}}</td>
                                 <td><button class="btn btn-info btn-sm btn-rounded waves-effect waves-light" onclick="openserviceModal('{!! $item->description !!}')">service description</button></td>
                                 <td>{{$item->ref_link}}</td>
                                 <td>{{$item->start_time}}</td>
                                 <td>{{$item->min_order}}</td>
                                 <td>{{$item->max_order}}</td>
                                 <td>{{$item->speed}}</td>
                                 <td>{{$item->price}}</td>
                                 <td>{{$item->rating}}</td>
                                 <td><a class="btn btn-primary btn-sm btn-rounded waves-effect waves-light" href="{{url('/user/service-details/'.$item->id)}}">See details</a></td>
                                 <td><a class="btn btn-primary btn-sm btn-rounded waves-effect waves-light" href="{{url('/user/buynow/'.$item->id)}}">Buy Now</a></td>
                                  
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div> <!-- end col -->
    </div>


</div>
<div class="servicemodal">
    <span class="modal-close-btn" onclick="closeserviceModal()">✖</span>
    <div id="serviceDetails"></div>
</div>

<script>
    function openserviceModal(serviceName) {
        document.querySelector('.servicemodal').style.display = 'block';
        document.getElementById('serviceDetails').innerHTML = serviceName;
    }

    function closeserviceModal() {
        document.querySelector('.servicemodal').style.display = 'none';
    }
</script>
<style>
     .servicemodal {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;  
        transform: translate(-50%, -50%);
        background-color: #556EE6;
        padding: 2%;
        border: 1px solid #ccc;
        z-index: 1000;
        max-width: 80%;
        min-width: 50%;
        min-height:40%;
        color:white;
    }

    .modal-close-btn {
        cursor: pointer;
        float: right;
        font-size: 18px;
    }
</style>
@endsection