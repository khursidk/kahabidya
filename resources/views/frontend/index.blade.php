@extends('layouts.app')

@section('contain')
<div class="banner-area">
	<div class="swiper hero-slider-one">
		<div class="swiper-wrapper">
			@foreach($videoslide as $movie)
			<div class="home-one-slider position-relative swiper-slide">
				<video class="video-autoplay" src="assets/video/video.mp4" preload="auto" muted autoplay loop></video>
				<div class="thumb">
					<img src="assets/images/hero/hero-slide-2.webp" alt="card-img" class="w-100">
				</div>
				<div class="container position-absolute top-50 start-50 translate-middle mt-5">
					<div class="row justify-content-lg-between justify-content-center">
						<div class="col-lg-6 col-md-9 col-sm-12 align-self-center">
							<div class="content text-center text-lg-start">
								<ul class="movie-info-list d-flex align-item-center justify-content-center justify-content-lg-start gap-1 gap-lg-2">

									<li class="movie-info-list--item">
										<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
											<path d="M7.5 15C3.35786 15 0 11.6421 0 7.5C0 3.35786 3.35786 0 7.5 0C11.6421 0 15 3.35786 15 7.5C15 11.6421 11.6421 15 7.5 15ZM8.25 7.5V3.75H6.75V9H11.25V7.5H8.25Z" fill="#999999" />
										</svg>
									<li><img src="{{ asset('assets/images/icons/card/clock-stroke.svg') }}" alt="clock">
										@php
										$durationInMinutes = $movie->duration;
										$hours = floor($durationInMinutes / 60);
										$minutes = $durationInMinutes % 60;
										@endphp

										<span>{{ $hours }}h {{ $minutes }}m</span>
									</li>
									<li class="movie-info-list--item">
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" viewBox="0 0 16 15" fill="none">
											<path d="M0.8 0H15.2C15.6418 0 16 0.3731 16 0.833333V14.1667C16 14.6269 15.6418 15 15.2 15H0.8C0.358176 15 0 14.6269 0 14.1667V0.833333C0 0.3731 0.358176 0 0.8 0ZM7.6 8.75V7.5H6.8V5H5.6V7.5H4.4V5H3.2V8.75H5.6V10H6.8V8.75H7.6ZM12.8 10L11 7.5L12.8 5H11.4L10 6.875V5H8.8V10H10V8.125L11.4 10H12.8Z" fill="#999999" />
										</svg>
										<span>4k Quality</span>
									</li>
								</ul>
								<h1 class="banner-title fw-bold text-uppercase">{{$movie->title}}</h1>
 								<div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-xl-4 gap-2">
									<a href="{{ route('movie.details', $movie->title) }}" class="hl-btn big-btn lh-1 btn-base fs-18 fw-bold radius-20 flex-shrink-0 text-uppercase">
										<svg xmlns="http://www.w3.org/2000/svg" width="13" height="15" viewBox="0 0 13 15" fill="none">
											<path d="M1 2.66967C1 1.90998 1 1.53013 1.16686 1.31807C1.31227 1.13326 1.53485 1.01765 1.77687 1.00119C2.05461 0.982329 2.39036 1.18772 3.06203 1.59855L10.9592 6.42893C11.542 6.78532 11.8335 6.96359 11.934 7.19025C12.022 7.38826 12.022 7.61173 11.934 7.80974C11.8335 8.0364 11.542 8.21467 10.9592 8.57106L3.06203 13.4014C2.39036 13.8123 2.05461 14.0177 1.77687 13.9988C1.53485 13.9824 1.31227 13.8667 1.16686 13.6819C1 13.4699 1 13.0901 1 12.3304V2.66967Z" fill="currentColor" fill-opacity="0.2" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
										</svg>
										<span>Watch Now</span>
									</a>

								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			@endforeach
		</div>
	</div>

	<!-- small slider -->
	<div class="hero-card-slider">
		<div class="swiper hero-card-slider-wrap">
			<div class="swiper-wrapper">
				@foreach($videoslide as $movie)
				<div class="hero-movie-card text-center swiper-slide">
					<div class="thumb">
						<a href="{{ route('movie.details', $movie->title) }}">
							<img src="{{ asset('storage/' . $movie->thumbnail) }}" alt="card-img"></a>
					</div>
					<div class="content mt-3">
						<h3 class="card-title">{{ $movie->title }}</h3>
						<p class="card-description"> @foreach($movie->genre as $genre)
							<li>{{ $genre }},</li>
							@endforeach
						</p>
					</div>
				</div>
				@endforeach
			</div>
			<div class="slider-btn-wrapper d-flex align-item-center justify-content-center gap-4 mt-xl-4 mt-3">
				<button class="slider-btn slider-btn--big prev-slide">
					<svg xmlns="http://www.w3.org/2000/svg" width="40" height="29" viewBox="0 0 40 29" fill="none">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M12.91 1.5125V0.322754H15.2895V1.5125C15.2895 6.03007 12.7856 10.375 9.017 12.9489H38.3558V15.3284H9.01686C12.7856 17.9023 15.2895 22.2472 15.2895 26.7648V27.9545H12.91V26.7648C12.91 20.9162 7.71984 15.3487 1.50732 15.3285C1.496 15.3285 1.48468 15.3285 1.47336 15.3285H0.283611V15.3284V12.949V12.9489H0.284611H1.47336H1.519C7.72634 12.9217 12.91 7.35752 12.91 1.5125Z" fill="#fff" />
					</svg>
				</button>
				<button class="slider-btn slider-btn--big next-slide">
					<svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="90" height="90" class="linear-circle">
						<defs>
							<linearGradient id="bg_gradient">
								<stop offset="0%" stop-color="#5A0DFF" />
								<stop offset="39%" stop-color="#FF29B8" />
								<stop offset="100%" stop-color="#FF581C" />
							</linearGradient>
						</defs>
						<circle cx="24" cy="24" r="20" stroke-linecap="round"></circle>
					</svg>
					<svg xmlns="http://www.w3.org/2000/svg" width="40" height="29" viewBox="0 0 40 29" fill="none">
						<path fill-rule="evenodd" clip-rule="evenodd" d="M26.4206 1.7022V0.512451H24.0411V1.7022C24.0411 6.21977 26.5449 10.5647 30.3136 13.1386H0.974731V15.5181H30.3137C26.545 18.092 24.0411 22.4369 24.0411 26.9545V28.1442H26.4206V26.9545C26.4206 21.1059 31.6107 15.5384 37.8232 15.5181C37.8346 15.5182 37.8459 15.5182 37.8572 15.5182H39.047V15.5181V13.1387V13.1386H39.046H37.8572H37.8116C31.6042 13.1114 26.4206 7.54722 26.4206 1.7022Z" fill="#fff" />
					</svg>
				</button>
			</div>
		</div>
		<!-- Start Slider Counter -->
		<div class="hero-card-slider-control position-absolute ms-5 top-50 d-md-inline-block d-none">
			<div class="slider-counter-two gap-1">
				<div class="swiper-pagination"></div>
			</div>
		</div>
	</div>
	<!-- End Banner Area -->
</div>
<main class="main">
	<!-- Start Trending Area -->
	<div class="trending pt-80">
		<div class="d-flex justify-content-center mb-40">
			<div class="section-header">
				<span>⚡</span>
				<h2 class="section-title lh-1 mt-2 mb-0">Trending Now</h2>
			</div>
		</div>
		<!-- Sliders -->
		<div class="swiper movie-card-slider-sm-scroll">
			<div class="swiper-wrapper">
				@foreach($videos as $movie)

				<!-- Single Trending Movie Card -->
				<div class="movie-card-small position-relative swiper-slide">
					<img src="{{ asset('storage/' . $movie->thumbnail) }}" alt="card-img" class="w-100">
					<a href="{{ route('movie.details', $movie->title) }}" class="video-play-btn popup_video position-absolute">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="29" viewBox="0 0 24 29" fill="none">
							<path d="M22.2584 12.8002C23.5199 13.5823 23.5199 15.4177 22.2584 16.1998L3.05388 28.1066C1.72154 28.9326 6.40836e-07 27.9744 7.0936e-07 26.4068L1.75028e-06 2.59321C1.81881e-06 1.02557 1.72154 0.0673544 3.05388 0.893405L22.2584 12.8002Z" fill="currentColor" />
						</svg>
					</a>
					<div class="details position-absolute text-center">
						<h4 class="movie-name text-uppercase fw-normal"><a href="{{ route('movie.details', $movie->title) }}" class="gradient-link fw-normal">{{$movie->title}}</a></h4>
						<ul class="movie-info">

							<li>
								<img src="assets/images/icons/card/clock-stroke.svg" alt="clock">
								@php
								$durationInMinutes = $movie->duration;
								$hours = floor($durationInMinutes / 60);
								$minutes = $durationInMinutes % 60;
								@endphp

								<span>{{ $hours }}h {{ $minutes }}m</span>
							</li>
							<li>
								<img src="assets/images/icons/card/4k-stroke.svg" alt="4k">
								<span>4k Quality</span>
							</li>
						</ul>
						<ul class="movie-type">
							@foreach($movie->genre as $genre)
							<li>{{ $genre }}</li>
							@endforeach
						</ul>
					</div>
				</div>
				<!-- Single Trending Movie Card -->
				@endforeach
			</div>
		</div>
	</div>
	<!-- End Tranding Area -->


	<!-- End Movie Slider Area -->



	</div>
</main>
@endsection