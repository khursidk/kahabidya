@extends('admin.adminmaster')
@section('content')
<div class="col-xl-6">
    
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-4">Change Password</h4>
            @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
            @endif
            @if($message = Session::get('success'))
            <div class="alert alert-success">
                <p>{{$message}}</p>
            </div>
            @endif
            <form action="{{ route('update-password') }}" method="POST">
                @csrf
                @if (session('status'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('status') }}
                                </div>
                            @elseif (session('error'))
                                <div class="alert alert-danger" role="alert">
                                    {{ session('error') }}
                                </div>
                            @endif
                <div class="row mb-4">
                    <label for="horizontal-password-input" class="col-sm-3 col-form-label">Old Password</label>
                    <div class="col-sm-9">
                        <input name="old_password" type="password" class="form-control @error('old_password') is-invalid @enderror" id="horizontal-password-input"
                            placeholder="Enter Your Password">
                            @error('old_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                    </div>
                </div>
                <div class="row mb-4">
                    <label for="horizontal-password-input" class="col-sm-3 col-form-label">New Password (min. 8 character)</label>
                    <div class="col-sm-9">
                        <input name="new_password"  type="password" class="form-control @error('new_password') is-invalid @enderror" id="horizontal-password-input"
                            placeholder="Enter Your new Password">
                            @error('new_password')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                    </div>
                </div>
                <div class="row mb-4">
                    <label for="horizontal-password-input" class="col-sm-3 col-form-label">Confirm New Password  </label>
                    <div class="col-sm-9">
                        <input name="new_password_confirmation"   type="password" class="form-control @error('new_password') is-invalid @enderror" id="horizontal-password-input"
                            placeholder="conform new Password">
                           
                    </div>
                </div>


                <div class="row justify-content-end">
                    <div class="col-sm-9">



                        <div>
                            <button type="submit" class="btn btn-primary w-md">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <!-- end card body -->
    </div>
    <!-- end card -->
</div>
@endsection