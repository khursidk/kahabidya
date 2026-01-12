@extends('admin.adminmaster')
@section('content')
<div class="col-xl-6">
@if ($errors->any())
  <div class="alert alert-danger">
    <ul>
      @foreach($errors->all() as $error)
      <li>
        {{$error}}
      </li>
      @endforeach
    </ul>
   </div>
  @endif
  @if(session()->get('message'))
  <div class="alert alert-success" role="alert">
    <strong>Success: </strong>{{session()->get('message')}}
  </div>
  @endif
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-4">{{Auth::user()->name}}'s Profile </h4>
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
                   <form action="{{route('home')}}" method="POST">
                    @csrf
                <div class="row mb-4">
                    <label for="horizontal-firstname-input" class="col-sm-3 col-form-label">First name</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" id="horizontal-firstname-input"
                        id ="name" name="name" value="{{Auth::user()->name}}">
                    </div>
                </div>
                <div class="row mb-4">
                    <label for="horizontal-email-input" class="col-sm-3 col-form-label">Email</label>
                    <div class="col-sm-9">
                        <input type="email" class="form-control" id="horizontal-email-input"
                        id ="email" value="{{Auth::user()->email}}" name="email"   placeholder="Enter Your Email ID">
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