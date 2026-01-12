@extends('layouts.app')
@section('contain')
    <!-- breadcrumb content begin -->
    <div class="breadcrumb-area position-relative">
            <div class="position-absolute top-50 start-50 translate-middle text-center">
                <h1 class="page-name text-uppercase lh-1 mb-0">Blog Details</h1>
                <ul class="breadcrumb-area--list">
                    <li class="breadcrumb-area--item d-inline-block"><a href="/" class="breadcrumb-area--link">Home</a></li>
                    <li class="breadcrumb-area--item d-inline-block">Blog</li>
                </ul>
            </div>
        </div>
        <main class="main">
        <div class="blog-details-area py-80">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-10 col-lg-11">
                        <!-- Blog Details Area -->
                        <div class="blog blog-details">
                            <div class="thumb position-relative">
                                <a href="#"><img class="w-100" src="{{asset('uploads/blog/'.$blog->image)}}" alt="blog"></a>
                                <div class="badge detalis position-absolute bottom-0 bg-body p-2">
                                    <div class="type lh-1 p-2 fs-18 text-uppercase fw-normal ls-1">Entertainment</div>
                                </div>
                            </div>
                            <div class="content px-0">
                                <div class="d-flex align-items-center gap-sm-4 gap-2 fs-18 mb-3 lh-1">
                                    
                                     
                                    <div class="d-inline-flex align-items-center gap-1">
                                        <img src="../assets/images/icons/clock-tranparent.svg" alt="time">
                                        <div class="time ms-1 flex-shrink-0 text-uppercase"> {{$blog->created_at->format('d M Y')}}</div>
                                    </div>
                                </div>
                                <h3 class="blog-title text-uppercase mb-3">
                                    <a href="#" class="gradient-link fw-medium">
                                    {{$blog->name}}
                                    </a>
                                </h3>
                                <p class="text-block has-dropcap">
                                {!!$blog->description!!}
                                                    </p>
                                
                                 
                            </div>
                            <!-- Tag and Share -->
                            <div class="row">
                                <div class="col-6"></div>
                                <div class="col-6"></div>
                            </div>
                        </div>
                        <!-- Comment Section -->
                      <!-- Comment Section -->
<div class="comment-area">
    <h3 class="section-title lh-1 mb-3">{{ $blog->comment ? $blog->comment->count() : 0 }} Comment</h3>
    <ul class="comment-list">
        @foreach ($blog->comment as $comment)
            <li class="comment-item">
                <div class="comment d-md-flex align-items-center gap-4">
                    <div class="thumb flex-shrink-0 mb-lg-0 mb-4">
                        <img src="../assets/images/blog/user.png" alt="visitor">
                    </div>
                    <div class="content flex-grow-1">
                        <div class="header d-md-flex align-items-center justify-content-between">
                            <h5 class="visitor-name text-uppercase lh-1 mt-1 mb-0">{{ $comment->name }}</h5>
                            <span>{{ $comment->created_at->format('d M Y') }}</span>
                        </div>
                        <p class="fw-medium mb-0">{{ $comment->comment }}</p>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
</div>

<!-- Comment Reply Area -->
<div class="comment-reply-area mt-40">
    <h3 class="section-title lh-1 mb-0">Leave A Reply</h3>
    <p>Your email address will not be published. Required fields are marked *</p>
    <form class="cmnt-reply-form mt-30" action="{{ route('comment.store') }}" method="POST">
        @csrf
        <input type="hidden" name="blog_id" value="{{ $blog->id }}">
        
        <div class="d-block d-sm-flex align-items-center justify-content-between gap-2 gap-lg-4 mb-4">
            <label for="name" class="w-100">
                <span class="d-inline-block mb-2">Full Name</span>
                <input type="text" name="name" id="name" placeholder="Enter Your Name" required class="hl-input-field cmnt-reply-field d-inline-block w-100">
            </label>
            <label for="email" class="w-100 mt-sm-0 mt-4">
                <span class="d-inline-block mb-2">Email</span>
                <input type="email" name="email" id="email" placeholder="Enter Your Mail" required class="hl-input-field cmnt-reply-field d-inline-block w-100">
            </label>
        </div>

        <label for="message" class="w-100">
            <span class="d-inline-block mb-2">Write your message</span>
            <textarea name="comment" id="message" rows="3" placeholder="Write your message" required class="hl-input-field cmnt-reply-field d-inline-block w-100"></textarea>
        </label>
        
        <div class="position-relative z-1">
            <button type="submit" class="hl-btn big-btn btn-base text-uppercase lh-1 mt-3">
                <span>Submit now</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="11" viewBox="0 0 16 11" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.0111 0.118557C10.8858 0.802447 10.9592 1.89478 11.6099 2.89997C12.2557 3.89752 13.4952 4.84693 15.7656 5.20079L15.7266 5.499V5.501L15.7656 5.79921C13.4952 6.15307 12.2557 7.10248 11.6099 8.10003C10.9592 9.10522 10.8858 10.1976 11.0111 10.8814L10.4678 11C10.3161 10.1726 10.4089 8.90726 11.1573 7.75127C11.6483 6.99288 12.4108 6.29749 13.5423 5.80226H0.765625V5.19774H13.5423C12.4108 4.70251 11.6483 4.00712 11.1573 3.24873C10.4089 2.09274 10.3161 0.827425 10.4678 0L11.0111 0.118557Z" fill="currentColor"/>
                </svg>
            </button>
        </div>
    </form>
</div>

                    </div>
                </div>
            </div>
        </div>
    </main>
    

@endsection