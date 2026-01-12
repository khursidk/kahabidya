 @extends('admin.adminmaster')
 @section('content')
 <!-- @if(session('success'))
 <script>
    alert('{{ session("success") }}')
    </script>
 @endif -->
 
 @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
 <div class="col-12">
     <div class="card">
         <div class="card-body">

             <h4 class="card-title">Add Video</h4>

             <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data">
                 @csrf

                 <div class="mb-3 row">
                     <label for="example-text-input" class="col-md-2 col-form-label">Video Title *</label>
                     <div class="col-md-10">
                         <input class="form-control" type="text" placeholder="Enter Video Title" name="title"
                             id="example-text-input" Required />
                     </div>
                 </div>
                 <div class="mb-3 row">
                     <label for="example-text-input" class="col-md-2 col-form-label">Duration (in minutes): *</label>
                     <div class="col-md-10">
                         <input class="form-control" type="text" placeholder="Enter Video Duration" name="duration"
                             id="example-text-input" Required />
                     </div>
                 </div>
                 <div class="mb-3 row">
                     <label for="example-text-input" class="col-md-2 col-form-label">Views</label>
                     <div class="col-md-10">
                         <input class="form-control" type="text" placeholder="Enter Video Duration" name="views" value="0"
                             id="example-text-input" disabled />
                     </div>
                 </div>



                 <div class="mb-3 row">
                     <label for="example-text-input" class="col-md-2 col-form-label">Genre (comma-separated): *</label>
                     <div class="col-md-10">
                         <input class="form-control" type="text" name="genre" placeholder="e.g. action, drama"
                             id="example-text-input" Required />
                     </div>
                 </div>


                 <div class="mb-3 row">
                     <label for="example-text-input" class="col-md-2 col-form-label">Video Description *</label>
                     <div class="col-md-10">
                         <textarea rows="4" name="description" id="mySummernote" class="form-control" required></textarea>

                     </div>
                 </div>

                 <div class="mb-3 row">
                     <label for="example-text-input" class="col-md-2 col-form-label">Video Thumbnail *</label>
                     <div class="col-md-10">
                         <input class="form-control" type="file" name="thumbnail" accept="image/*" id="example-text-input" required>

                     </div>
                 </div>
                 <div class="mb-3 row">
                     <label for="example-text-input" class="col-md-2 col-form-label">Video file *</label>
                     <div class="col-md-10">
                         <input class="form-control" type="file"  name="video" accept="video/*" id="example-text-input" required>

                     </div>
                 </div>
 

                 <button class="btn btn-primary" type="submit">Upload</button>
             </form>
         </div>
     </div>
 </div>
 @endsection