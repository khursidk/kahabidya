@extends('admin.adminmaster')
@section('content')
<div class="container-fluid">

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Subscribers</h4>

           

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
                

                <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                    <thead>
                        <tr>
                           
                             
                            <th>Email </th>
                            <th>subscribe at </th>
                            
                            <th>Delete</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($subscribers as $item)
                        <tr>
                            <td>{{$item->email}}</td>
                            <td>{{$item->created_at->format('d M y')}}</td>
                            <td><a class="btn btn-danger"  href="{{url('/admin/delete_sub/'.$item->id)}}">Delete</a></td>
                             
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