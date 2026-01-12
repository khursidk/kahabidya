@extends('layouts.app')
@section('contain')
<div class="breadcrumb-area position-relative">
            <div class="position-absolute top-50 start-50 translate-middle text-center">
                <h1 class="page-name text-uppercase lh-1 mb-0">Our Blog</h1>
                <ul class="breadcrumb-area--list">
                    <li class="breadcrumb-area--item d-inline-block"><a href="/" class="breadcrumb-area--link">Home</a></li>
                    <li class="breadcrumb-area--item d-inline-block">blog</li>
                </ul>
            </div>
        </div>
		<main class="main">
        <div class="blog-area py-80">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-12 col-lg-12">
                        <ul class="blog-wrapper">
						@if($blog->isNotEmpty())
                        @foreach($blog as $item)
                            <li class="blog bg-primary">
                                <div class="thumb position-relative">
                                    <a href="{{('/blog-details/'.$item->slug)}}"><img class="w-100" src="{{asset('uploads/blog/'.$item->image)}}" alt="blog"></a>
                                    <div class="badge position-absolute bottom-0 bg-primary p-2">
                                        <div class="type lh-1 p-2 fs-18 text-uppercase fw-normal ls-1">Entertainment</div>
                                    </div>
                                </div>
                                <div class="content">
                                    <div class="d-flex align-items-center gap-4 fs-18 mb-3 lh-1">
                                       
                                        <div class="d-inline-flex align-items-center gap-1">
                                            <img src="assets/images/icons/clock-tranparent.svg" alt="time">
                                            <div class="time ms-1 flex-shrink-0 text-uppercase">  {{$item->created_at->format(' d M Y')}}</div>
                                        </div>
                                    </div>
                                    <h3 class="blog-title text-uppercase mb-3">
                                        <a href="{{('/blog-details/'.$item->slug)}}" class="gradient-link fw-medium">
										{{$item->name}} 
                                        </a>
                                    </h3>
                                    <a href="{{('/blog-details/'.$item->slug)}}" class="hl-btn gradient-border-button text-uppercase">
                                        <span>Read more</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="12" viewBox="0 0 17 12" fill="none">
                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M11.6116 0.129335C11.4695 0.875397 11.5527 2.06703 12.2902 3.16361C13.0221 4.25184 14.4269 5.28756 17 5.67359L16.9557 5.9989V6.0011L17 6.32641C14.4269 6.71244 13.0221 7.74816 12.2902 8.83639C11.5527 9.93297 11.4695 11.1246 11.6116 11.8707L10.9958 12C10.8239 11.0974 10.9291 9.71701 11.7772 8.45593C12.3337 7.62859 13.1978 6.86999 14.4803 6.32974H0V5.67026H14.4803C13.1978 5.13001 12.3337 4.37141 11.7772 3.54407C10.9291 2.28299 10.8239 0.902645 10.9958 0L11.6116 0.129335Z" fill="currentColor"/>
                                        </svg>
                                    </a>
                                </div>
                            </li>
							@endforeach
                        @else
                        <!-- Display a message when no results are found -->

                        <div class="container">
                            <h1 class="text-center">Sorry !</h1>
                            <h3 class="text-center">No Blog Found.</h3>
                        </div>
                        @endif	 
                        </ul>
                        <!-- Pagination Buttons -->
						@if($blog->hasPages())
                        <ul class="hl-pagination mt-40 justify-content-center">
						@foreach(range(1,$blog->lastPage()) as $page)  
						<li class="hl-pagination--item">
                                <a href="{{$blog->url($page)}}" class="hl-pagination--button {{ $page == $blog->currentPage() ? 'current' : '' }}" >{{$page}}</a>
                            </li>
							@endforeach
                            <li class="hl-pagination--item">
                                <a href="{{$blog->appends(['search'=>request()->query('search')])->nextPageUrl()}}" class="hl-pagination--button">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="19" viewBox="0 0 28 19" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M18.49 0.196115C18.2638 1.3274 18.3963 3.13433 19.5707 4.7971C20.7361 6.44723 22.973 8.01774 27.0705 8.60308L27 9.09638V9.0997L27.0705 9.59299C22.973 10.1783 20.7361 11.7488 19.5707 13.399C18.3963 15.0617 18.2638 16.8687 18.49 18L17.5095 18.1961C17.2357 16.8274 17.4033 14.7343 18.7539 12.8221C19.6399 11.5675 21.016 10.4172 23.0581 9.59804H0V8.59804H23.0581C21.016 7.77883 19.6399 6.62854 18.7539 5.37401C17.4033 3.46179 17.2357 1.36872 17.5095 0L18.49 0.196115Z" fill="currentColor"/>
                                    </svg>
</a>
                            </li>
                        </ul>
						@endif
                    </div>
                </div>
            </div>
        </div>
    </main>
	<!-- breadcrumb content end -->
 

@endsection