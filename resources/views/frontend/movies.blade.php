@extends('layouts.app')

@section('contain')
<div class="breadcrumb-area position-relative">
    <div class="position-absolute top-50 start-50 translate-middle text-center">
        <h1 class="page-name text-uppercase lh-1 mb-0">Movies and TV Series</h1>
        <ul class="breadcrumb-area--list">
            <li class="breadcrumb-area--item d-inline-block"><a href="{{ route('home') }}" class="breadcrumb-area--link">Home</a></li>
            <li class="breadcrumb-area--item d-inline-block">Movies and TV Series</li>
        </ul>
    </div>
</div>

<main class="main">
    <div class="container py-80 category-grid custom-grid-container">
        <div class="header d-flex align-items-center justify-content-between mb-4">
            <h2 class="section-title mt-1 mt-lg-2 mb-0 lh-1">Movies and TV Series</h2>
        </div>
        <div class="row row-gap-4">
            @foreach($movies as $movie)
                <div class="col-lg-4 col-sm-6">
                    <div class="movie-card-small position-relative">
                        <img src="{{ asset('storage/' . $movie->thumbnail) }}" alt="card-img" class="w-100 " style="height:500px;">
                        <a href="{{ route('movie.details', $movie->title) }}" class="video-play-btn position-absolute">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="29" viewBox="0 0 24 29" fill="none">
                                <path d="M22.2584 12.8002C23.5199 13.5823 23.5199 15.4177 22.2584 16.1998L3.05388 28.1066C1.72154 28.9326 6.40836e-07 27.9744 7.0936e-07 26.4068L1.75028e-06 2.59321C1.81881e-06 1.02557 1.72154 0.0673544 3.05388 0.893405L22.2584 12.8002Z" fill="currentColor"/>
                            </svg>
                        </a>
                        <div class="details position-absolute text-center">
                            <h4 class="movie-name text-uppercase fw-normal">
                                <a href="{{ route('movie.details', $movie->title) }}" class="gradient-link fw-normal">{{ $movie->title }}</a>
                            </h4>
                            <ul class="movie-info">
                                <li><img src="{{ asset('assets/images/icons/card/eye.svg') }}" style="width:20px;"alt="star"> <span>{{ $movie->views ?? 'N/A' }}</span></li>
                                <li><img src="{{ asset('assets/images/icons/card/clock-stroke.svg') }}" alt="clock">      
                                @php
    $durationInMinutes = $movie->duration;
    $hours = floor($durationInMinutes / 60);
    $minutes = $durationInMinutes % 60;
@endphp

<span>{{ $hours }}h {{ $minutes }}m</span></li>
                                <li><img src="{{ asset('assets/images/icons/card/4k-stroke.svg') }}" alt="4k"> <span>4K Quality</span></li>
                            </ul>
                            <ul class="movie-type">
                                @foreach($movie->genre as $genre)
                                    <li>{{ $genre }},</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</main>
@endsection
