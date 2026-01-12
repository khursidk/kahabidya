@extends('admin.adminmaster')
@section('content')
<div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <h4 class="card-title">Add gallery</h4>
                                        <form action="{{url('admin/save-gallery')}}" method="post" enctype="multipart/form-data">
                                            @csrf

                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Gallery Title *</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" placeholder="Enter gallery Title" name="name"
                                                    id="example-text-input" Required />
                                            </div>
                                        </div>
                                     
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">gallery image *</label>
                                            <div class="col-md-10">
                                            <input class="form-control" type="file" name="image" id="example-text-input" required>
                         
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Project Details*</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" placeholder="Project Details" name="details"
                                                    id="example-text-input"   />
                                            </div>
                                        </div>
                                     
                                       
                                        
                                         
                                         
                                       <button class="btn btn-primary">Submit</button>

                                        </form> 

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
@endsection