@extends('admin.adminmaster')
@section('content')
<div class="container-fluid">

    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0 font-size-18">All Videoos</h4>



            </div>
        </div>
    </div>
    <!-- end page title -->
 
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
        <thead>
            <tr>
                <th>Video Title</th>
                <th>Duration (mins)</th>
                <th>Genres</th>
                <th>Thumbnail</th>
                <th>Description</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @foreach($videos as $video)
            <tr>
                <td>{{ $video->title }}</td>
                <td>{{ $video->duration }}</td>
                <td>{{ implode(', ', $video->genre) }}</td>
                <td>
                    <img style="height:50px" src="{{ asset('storage/' . $video->thumbnail) }}" alt="Thumbnail">
                </td>
                <td>
                    <button class="btn btn-info btn-sm btn-rounded waves-effect waves-light" data-toggle="modal" data-target="#videoModal{{ $video->id }}">View Description</button>
                </td>
                <td>
                    <a class="btn btn-primary btn-sm btn-rounded waves-effect waves-light" href="{{ route('videos.edit', $video->id) }}">Edit Video</a>
                </td>
                <td>
    <form action="{{ route('video.destroy', $video->id) }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm btn-rounded waves-effect waves-light"
                onclick="return confirm('Are you sure you want to delete this video?')">
            Delete Video
        </button>
    </form>
</td>

            </tr>

            <!-- Video Description Modal -->
            <div class="modal fade" id="videoModal{{ $video->id }}" tabindex="-1" role="dialog" aria-labelledby="videoModalLabel{{ $video->id }}" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="videoModalLabel{{ $video->id }}">Video Description</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            {{ $video->description }}
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>


</div>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">

<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
    crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
    crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
    crossorigin="anonymous"></script>


<script>
    function openBlogModal(blogDetails) {
        // Display the modal
        document.querySelector('.blogmodal').style.display = 'block';

        // Update the content of the modal
        var blogDetailsContainer = document.getElementById('blogDetails');
        blogDetailsContainer.innerHTML = decodeURIComponent(blogDetails);
    }

    function closeBlogModal() {
        // Hide the modal
        document.querySelector('.blogmodal').style.display = 'none';
    }
</script>

<style>
    .blogmodal {
        display: none;
        position: fixed;
        top: 50%;
        left: 20%;
        transform: translate(-50%, -50%);
        background-color: #556EE6;
        padding: 2%;
        border: 1px solid #ccc;
        z-index: 1000;
        max-width: 80%;
        min-width: 50%;
        min-height: 40%;
        color: white;
    }

    .modal-close-btn {
        cursor: pointer;
        float: right;
        font-size: 18px;
    }
</style>
@endsection