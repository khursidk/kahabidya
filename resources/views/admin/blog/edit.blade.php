@extends('admin.adminmaster')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Edit Blog</h4>
                <form action="{{url('/admin/update_blog/'.$blog->id)}}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Blog Title</label>
                        <div class="col-md-10">

                            <input class="form-control" type="text" value="{{$blog->name}}" name="name"
                                id="example-text-input">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Blog Heading</label>
                        <div class="col-md-10">

                            <input class="form-control" type="text" value="{{$blog->tag}}" name="tag"
                                id="example-text-input">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Blog Description</label>
                        <div class="col-md-10">
                            <textarea rows="4" name="description" id="mySummernote"
                                class="form-control">{!!$blog->description !!}</textarea>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Current Blog Image</label>
                        <div class="col-md-10">
                        @if($blog->image)
                    <img src="{{ asset('uploads/blog/' . $blog->image) }}" alt="Current Image"  style="max-height: 60px;" class="img-fluid" >
                    @else
                    <p>No image available</p>
                    @endif                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">New Blog Image</label>
                        <div class="col-md-10">
                        <img src="{{ asset('uploads/blog/' . $blog->image) }}" alt="Preview" class="img-fluid" id="image-preview" style="display: none; max-height: 60px;">
                    <input type="file" name="image" class="form-control" id="image-input" onchange="previewImage(event)">
                         </div>
                    </div>

            
                    <div class="mb-3 row">
                        <label for="example-url-input" class="col-md-2 col-form-label">Reference Link</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" value="{{$blog->ref_link}}" name="ref_link"
                                 >
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Meta Title</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" value="{{$blog->meta_title}}" name="meta_title" id="example-text-input">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="example-text-input" class="col-md-2 col-form-label">Meta keyword</label>
                        <div class="col-md-10">
                            <input class="form-control" type="text" value="{{$blog->meta_keyword}}" name="meta_keyword" id="example-text-input">
                        </div>
                    </div>

                    <button class="btn btn-primary">Submit</button>

                </form>

            </div>
        </div>
    </div> <!-- end col -->
</div>
<script>
    function previewImage(event) {
        const preview = document.getElementById('image-preview');
        const input = event.target;

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    }
</script>
@endsection