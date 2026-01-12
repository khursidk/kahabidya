@extends('admin.inc.adminmaster')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Edit user</h4>
                <form action="{{ url('admin/update-user/' . $user->id) }}" method="post" enctype="multipart/form-data">
    @csrf

    <div class="mb-3 row">
        <label for="example-text-input" class="col-md-2 col-form-label">Name *</label>
        <div class="col-md-10">
            <input class="form-control" type="text" value="{{ $user->name }}" name="name" id="example-text-input" readonly/>
        </div>
    </div>
    <div class="mb-3 row">
        <label for="example-text-input" class="col-md-2 col-form-label">Email ID</label>
        <div class="col-md-10">
            <input class="form-control" type="email" placeholder="Enter email ID" value="{{ $user->email }}" id="example-text-input" name="email" readonly/>
        </div>
    </div>
    <input type="hidden" value="{{ $user->password }}" name="password">

    <div class="mb-3 row">
        <label for="example-text-input" class="col-md-2 col-form-label">User Type</label>
        <div class="col-md-10">
            <select class="form-select" name="role_as" id="example-text-input">
                <option value="0" {{ $user->role_as === '0' ? 'selected' : '' }}>Admin</option>
                <option value="1" {{ $user->role_as === '1' ? 'selected' : '' }}>User</option>
            </select>
        </div>
    </div>

    <button class="btn btn-primary" type="submit">Submit</button>
</form>


            </div>
        </div>
    </div> <!-- end col -->
</div>
@endsection