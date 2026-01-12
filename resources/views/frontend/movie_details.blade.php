@extends('layouts.app')

@section('contain')
<div class="movie-details-banner position-relative">
    <div class="thumb">
        <img src="{{ asset('storage/' . $movie->thumbnail) }}" style="width:100%;height:100%;" />
    </div>
    <div class="content container position-absolute bottom-0 start-50 translate-middle-x mb-60">
        <div class="row justify-content-between">
            <div class="col-xxl-5 col-xl-6 align-self-end  mb-xl-0 mb-4">
                <h2 class="banner-title text-uppercase mb-2">{{$movie->title}}</h2>
                <ul class="movie-info-list movie-production-info-list d-flex align-item-center justify-content-start gap-1 gap-lg-2 text-white">
                    <li class="movie-info-list--item style-two">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8.00004 12.4493L3.05574 15.2169L4.16001 9.65938L0 5.81235L5.62676 5.14521L8.00004 0L10.3733 5.14521L16 5.81235L11.8401 9.65938L12.9443 15.2169L8.00004 12.4493Z" fill="currentColor" />
                        </svg>
                        <span>4.9 Reviews</span>
                    </li>
                    <li class="movie-info-list--item style-two">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
                            <path d="M7.5 15C3.35786 15 0 11.6421 0 7.5C0 3.35786 3.35786 0 7.5 0C11.6421 0 15 3.35786 15 7.5C15 11.6421 11.6421 15 7.5 15ZM8.25 7.5V3.75H6.75V9H11.25V7.5H8.25Z" fill="currentColor" />
                        </svg>
                        @php
                        $durationInMinutes = $movie->duration;
                        $hours = floor($durationInMinutes / 60);
                        $minutes = $durationInMinutes % 60;
                        @endphp

                        <span>{{ $hours }}h {{ $minutes }}m</span>
                    </li>
                    <li class="movie-info-list--item style-two">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" viewBox="0 0 16 15" fill="none">
                            <path d="M0.8 0H15.2C15.6418 0 16 0.3731 16 0.833333V14.1667C16 14.6269 15.6418 15 15.2 15H0.8C0.358176 15 0 14.6269 0 14.1667V0.833333C0 0.3731 0.358176 0 0.8 0ZM7.6 8.75V7.5H6.8V5H5.6V7.5H4.4V5H3.2V8.75H5.6V10H6.8V8.75H7.6ZM12.8 10L11 7.5L12.8 5H11.4L10 6.875V5H8.8V10H10V8.125L11.4 10H12.8Z" fill="currentColor" />
                        </svg>
                        <span>4k Quality</span>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ asset('storage/' . $movie->video) }}" class="popup_video hl-btn lh-1 gradient-btn fs-18 fw-bold flex-shrink-0 text-uppercase" id="videoPlayer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="15" viewBox="0 0 13 15" fill="none">
                            <path d="M1 2.66967C1 1.90998 1 1.53013 1.16686 1.31807C1.31227 1.13326 1.53485 1.01765 1.77687 1.00119C2.05461 0.982329 2.39036 1.18772 3.06203 1.59855L10.9592 6.42893C11.542 6.78532 11.8335 6.96359 11.934 7.19025C12.022 7.38826 12.022 7.61173 11.934 7.80974C11.8335 8.0364 11.542 8.21467 10.9592 8.57106L3.06203 13.4014C2.39036 13.8123 2.05461 14.0177 1.77687 13.9988C1.53485 13.9824 1.31227 13.8667 1.16686 13.6819C1 13.4699 1 13.0901 1 12.3304V2.66967Z" fill="currentColor" fill-opacity="0.2" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="pt-0">Watch Now</span>
                    </a>

                    <a href="#" class="hl-btn lh-1 trans-btn fs-18 fw-medium flex-shrink-0 text-uppercase">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="15" viewBox="0 0 17 15" fill="none">
                            <path d="M0 11.0526H8.09524V12.6316H0V11.0526ZM0 5.52632H16.1905V7.10526H0V5.52632ZM0 0H16.1905V1.57895H0V0ZM12.9524 11.0526V8.68421H14.5714V11.0526H17V12.6316H14.5714V15H12.9524V12.6316H10.5238V11.0526H12.9524Z" fill="currentColor" />
                        </svg>
                        <span class="pt-0">Add to List</span>
                    </a>
                    <a href="#" class="hl-btn lh-1 trans-btn fs-18 fw-medium flex-shrink-0 text-uppercase">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 17 17" fill="none">
                            <path opacity="0.4" d="M4.63861 6.35272H3.90348C2.30007 6.35272 1 7.65279 1 9.2562L1 13.0973C1 14.6999 2.30007 16 3.90348 16H12.673C14.2764 16 15.5765 14.6999 15.5765 13.0973V9.24833C15.5765 7.64964 14.2804 6.35272 12.6817 6.35272H11.9387" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M8.28809 0.999977V10.4873" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M5.99121 3.30725L8.28799 1.00023L10.5856 3.30725" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>
            <div class="col-3 align-self-xl-end">
                <div class="d-flex align-item-xl-end justify-content-xl-end gap-2">
                    <img src="../assets/images/icons/4k-full-hd.svg" alt="icon">
                    <img src="../assets/images/icons/white.svg" alt="icon">
                    <img src="../assets/images/icons/cc.svg" alt="icon">
                    <img src="../assets/images/icons/ad.svg" alt="icon">
                    <img src="../assets/images/icons/sdh.svg" alt="icon">
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Banner Area -->

<!-- Start Restriction Overlay -->
<div class="restriction-overlay d-none">
    <div class="content position-absolute top-50 start-50 translate-middle text-center">
        <h3 class="title text-uppercase">Start watching Holla</h3>
        <p class="description">Access restricted to Basic and Premium members. Upgrade now to view.</p>
        <div class="d-flex align-items-center justify-content-center gap-4 pt-3 mt-4">
            <a href="#" class="hl-btn big-btn lh-1 gradient-btn fs-18 fw-bold flex-shrink-0 text-uppercase">
                <svg xmlns="http://www.w3.org/2000/svg" width="17" height="19" viewBox="0 0 17 19" fill="none">
                    <path opacity="0.2" d="M4.29102 4.29399C4.29102 2.10108 6.13391 0.316162 8.39896 0.316162H12.9013C15.1609 0.316162 16.9991 2.09661 16.9991 4.28504V14.2305C16.9991 16.4243 15.1572 18.2101 12.8921 18.2101H8.38972C6.13021 18.2101 4.29102 16.4288 4.29102 14.2394V13.3984V4.29399Z" fill="white" />
                    <path d="M12.1119 8.77446L9.45649 6.17179C9.18205 5.90338 8.74039 5.90338 8.46686 6.17358C8.19423 6.44377 8.19514 6.87949 8.46868 7.1479L9.92268 8.57315H0.69974C0.31352 8.57315 0 8.88182 0 9.26296C0 9.64321 0.31352 9.95099 0.69974 9.95099H9.92268L8.46868 11.3771C8.19514 11.6455 8.19423 12.0813 8.46686 12.3515C8.60408 12.4866 8.7831 12.5546 8.96304 12.5546C9.14115 12.5546 9.32018 12.4866 9.45649 12.3532L12.1119 9.75058C12.2436 9.62084 12.3182 9.44548 12.3182 9.26296C12.3182 9.07955 12.2436 8.90419 12.1119 8.77446Z" fill="white" />
                </svg>
                <span class="pt-0">Log in</span>
            </a>
            <a href="#" class="hl-btn big-btn lh-1 trans-btn fs-18 fw-bold flex-shrink-0 text-uppercase">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="12" viewBox="0 0 10 12" fill="none">
                    <path opacity="0.4" d="M4.79822 7.90503C2.21041 7.90503 0 8.31303 0 9.94504C0 11.5776 2.19661 12.0001 4.79822 12.0001C7.38604 12.0001 9.59645 11.5926 9.59645 9.96004C9.59645 8.32743 7.40044 7.90503 4.79822 7.90503Z" fill="white" />
                    <path d="M4.79826 6.35043C6.56107 6.35043 7.97348 4.93742 7.97348 3.17522C7.97348 1.41301 6.56107 0 4.79826 0C3.03605 0 1.62305 1.41301 1.62305 3.17522C1.62305 4.93742 3.03605 6.35043 4.79826 6.35043Z" fill="white" />
                </svg>
                <span class="pt-0">Join now</span>
            </a>
        </div>
    </div>
</div>

<main class="main">
    <!-- Start Movie Details Area -->
    <div class="movie-details container py-80">
        <div class="row justify-content-between">
            <div class="col-xxl-5 col-xl-6 col-lg-7 mb-xl-0 mb-4">
                <h3 class="section-title lh-1">Details</h3>
                <p class="description fw-medium">
                    {!!$movie->description!!}
                </p>
            </div>

        </div>
    </div>
    <!-- End Movie Details Area -->


</main>
<script>
    // Ensure viewerLoggedIn is available without decorator issues
    var viewerLoggedIn = @json(session('viewer_logged_in', false));
</script>

<script>
    document.getElementById('videoPlayer').addEventListener('click', function(event) {
        // Check if the viewer is logged in
        if (!viewerLoggedIn) {
            event.preventDefault(); // Prevent video from playing
            alert('Please log in to watch this video.');
            window.location.href = '/viewers/login'; // Redirect to login page
        }
    });
</script>

<script>
    const videoId = {
        {
            $movie - > id
        }
    }; // Pass the video ID to JavaScript

    document.getElementById('videoPlayer').addEventListener('click', function(event) {
        if (viewerLoggedIn) { // Only increment if the viewer is logged in
            fetch(`/viewers/video/${videoId}/increment-view`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => console.log('Views updated:', data.views))
                .catch(error => console.error('Error:', error));
        }
    });
</script>

@endsection