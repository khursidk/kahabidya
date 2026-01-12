@extends('user.usermaster')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">All Orders</h4>

                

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
                              
                                 <th>Service Id</th>
                                 <th>Your Link</th>
                                 <th> Quantity</th>

                                  <th> amount</th>
                                <th>Service details</th>
                                <th>payment</th>
                              </tr>
                        </thead>

                        <tbody>
                            @foreach($orders  as $item)
                            <tr>
                                <td>{{$item-> service_id}}</td>
                                <td>{{$item-> link}}</td>
                             
                                 <td>{{$item->quantity}}</td>
                                  <td>{{$item->amount}}</td>
                                 <td><a href="{{url('/user/service-details/'.$item->service_id)}}">details</a></td>
                                 <td>{{$item->payment}}</td>
                                   
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div> <!-- end col -->
    </div>


</div>
 
@endsection