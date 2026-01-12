@extends('admin.inc.adminmaster')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
         
                <h4 class="card-title">Add User</h4>
                <form action="{{url('admin/save-user')}}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Name *</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" placeholder="Enter Name" name="name"
                                id="example-text-input" Required />
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">email id</label>
                        <div class="col-md-10">
                            <input class="form-control" type="email" placeholder="Enter email id" id="example-text-input" name="email" required>
                        </div>
                    </div>
                 
                     

 
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Password</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" placeholder="Enter password (min 8 char)" name="password"
                                id="example-text-input" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">User type</label>
                        <div class="col-md-10">
                            <select class="form-select" name="role_as" id="example-text-input">
                                <option value="0">Admin</option>
                                <option value="1">user</option>
                             </select>
                        </div>
                    </div>
                  
                   

                    <button class="btn btn-primary">Submit</button>

                </form>

            </div>
        </div>
    </div> <!-- end col -->
</div>
@endsection