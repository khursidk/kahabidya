@extends('admin.adminmaster')
@section('content')
<div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">

                                        <h4 class="card-title">Add Blog</h4>
                                        <form action="{{url('admin/save-post')}}" method="post" enctype="multipart/form-data">
                                            @csrf

                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Blog Title *</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" placeholder="Enter Blog Title" name="name"
                                                    id="example-text-input" Required />
                                            </div>
                                        </div>
                                     
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Blog image *</label>
                                            <div class="col-md-10">
                                            <input class="form-control" type="file" name="image" id="example-text-input" required>
                         
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Blog Tag line / Heading *</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" placeholder="Blog Tag line / Heading" name="tag"
                                                    id="example-text-input" Required />
                                            </div>
                                        </div>
                                     
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Blog Description *</label>
                                            <div class="col-md-10">
                                            <textarea rows="4" name="description" id="mySummernote" class="form-control" ></textarea>
 
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="mb-3 row">
                                            <label for="example-url-input" class="col-md-2 col-form-label">Reference Link</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="url"   placeholder="Enter URL" name="ref_link"
                                                    id="example-url-input">
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Meta Title</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" placeholder="Enter Meta Title"  name="meta_title"
                                                    id="example-text-input" required>
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Meta keyword</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" placeholder="Enter Meta Keyword"  name="meta_keyword"
                                                    id="example-text-input" required>
                                            </div>
                                        </div>
                                         
                                       <button class="btn btn-primary">Submit</button>

                                        </form> 

                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
@endsection