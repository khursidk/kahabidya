@extends('admin.adminmaster')

@section('content')
<div class="container">
    <h2>Edit Video</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ url('admin/video/' . $video->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
  

        <div class="form-group">
            <label for="title">Video Title</label>
            <input type="text" name="title" class="form-control" value="{{ $video->title }}" required>
        </div>

        <div class="form-group">
            <label for="duration">Duration (in minutes)</label>
            <input type="number" name="duration" class="form-control" value="{{ $video->duration }}" required>
        </div>

        <div class="form-group">
            <label for="genre">Genres (comma-separated)</label>
            <input type="text" name="genre" class="form-control" value="{{ implode(',', $video->genre) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description"  id="mySummernote"  class="form-control" rows="5" required>{!! $video->description !!}</textarea>
        </div>

        <div class="form-group">
            <label for="thumbnail">Thumbnail Image (optional)</label>
            <input type="file" name="thumbnail" accept="image/*" class="form-control ">
            @if($video->thumbnail)
                <img src="{{ asset('storage/' . $video->thumbnail) }}" style="height: 100px; margin-top: 10px;">
            @endif
        </div>

        <div class="form-group">
            <label for="video">Video File (optional)</label>
            <input type="file" name="video" accept="video/*" class="form-control">

            @if($video->video)
                <p>Current video file: {{ basename($video->video) }}</p>
                
                <!-- Display thumbnail as placeholder -->
                <div id="thumbnailContainer" style="cursor: pointer; margin-top: 10px;" onclick="loadVideo()">
                    <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="Video Thumbnail" style="height: 200px;">
                    <p style="text-align: center; font-weight: bold;">Click to play video</p>
                </div>

                <!-- Hidden video player, shown after clicking the thumbnail -->
                <div id="videoContainer" style="display: none; margin-top: 10px;">
                    <video id="videoPlayer" width="320" height="240" controls>
                        <!-- Source will be set dynamically -->
                    </video>
                </div>
            @endif
        </div>


        <button type="submit" class="btn btn-primary">Update Video</button>
    </form>
    <script>
       function loadVideo() {
        const videoContainer = document.getElementById('videoContainer');
        const videoPlayer = document.getElementById('videoPlayer');
        const thumbnailContainer = document.getElementById('thumbnailContainer');

        if (!videoPlayer.src) {
            // Set the video source dynamically
            videoPlayer.src = "{{ asset('storage/' . $video->video) }}";
        }

        // Hide the thumbnail and show the video player
        thumbnailContainer.style.display = 'none';
        videoContainer.style.display = 'block';
    }
</script>
</div>
@endsection

