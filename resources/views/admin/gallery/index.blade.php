@extends('admin.adminmaster')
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
                    <h4 class="card-title">All gallery image</h4>


                    <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                        <thead>
                            <tr>
                                <th>gallery Name</th>
 
                                <th>gallery Image</th>
                                <th>gallery Description</th>
                                 <th>Delete</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($gallery as $item)
                            <tr>
                                <td>{{$item->name}}</td>
                                <td>{{$item->details}}</td>

                                <td><img style="height:50px" src="{{ asset('uploads/gallery/' . $item->image) }}"
                                        alt="No image available"></td>
                                 
                                 <td><a class="btn btn-danger btn-sm btn-rounded waves-effect waves-light"  href="{{url('/admin/delete_gallery/'.$item->id)}}">Delete</a></td>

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