@extends('user.inc.usermaster')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
  <h4>User Profiles Details</h4>

            @if(session('message'))
                <div class="alert alert-success">{{session('message')}}</div>
            @endif         
                      
                            <form action="#" method="post" enctype="multipart/form-data">
                    @csrf

                     
                    <input   type="hidden"   name="user_id" value="{{Auth::user()->id}}"   />
                    <input   type="hidden"   name="name" value="{{Auth::user()->name}}"   />
                    <input   type="hidden"   name="email" value="{{Auth::user()->email}}"   />
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Name</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text"  name="user_id" value="{{Auth::user()->name}}" id="example-text-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Email id</label>
                        <div class="col-md-10">
                        <input   type="hidden"     />

                            <input class="form-control" type="text"  name="email" value="{{Auth::user()->email}}" id="example-text-input" disabled required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Phone No</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" value="{{$profile->phone}}" id="example-text-input" name="phone" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">address</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" value="{{$profile->address}}" id="example-text-input" name="address" required>
                        </div>
                    </div>
       

                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">Youtube Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="url" value="{{$profile->youtube_link}}" placeholder="Enter URL" name="youtube_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">Instagram Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="url"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="instagram_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">Twitter Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="url"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="twitter_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">LinkedIn Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="url"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="linkedin_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">facebook Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="url"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="facebook_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">telegram  Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="telegram_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">tiktok  Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="url"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="tiktok_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">Quora Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="url"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="quora_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">whatsup Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="whatsup_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">threads Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="url"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="threads_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">Other Socail Platform</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text"  value="{{$profile->youtube_link}}" placeholder="Enter platform name" name="other_Platform"
                                 id="example-url-input" disabled>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">Other Socail media Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="url"  value="{{$profile->youtube_link}}" placeholder="Enter URL" name="other_link"
                                 id="example-url-input" disabled>
                        </div>
                    </div> 

                    <button class="btn btn-info"><a href="{{route('user.editprofile')}}">Edit</a></button>

                </form>

            </div>
        </div>
    </div> <!-- end col -->
</div>
@endsection