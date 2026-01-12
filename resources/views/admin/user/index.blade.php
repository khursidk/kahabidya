@extends('admin.adminmaster')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">Users</h4>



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
                                <th> Name</th>
                                <th> email </th>
                                <th> User Type </th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($user as $item)
                            <tr>
                                <td>{{$item->name}}</td>
                                <td>{{$item->email}}</td>
                                <td>{{ $item->role_as == 1 ? 'User' : 'Admin' }}</td>
                                <td><a href="{{url('/admin/edit-user/'.$item->id)}}">edit</a></td>
                                <td><a href="{{url('/admin/delete_user/'.$item->id)}}">Delete</a></td>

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