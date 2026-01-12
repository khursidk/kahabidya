@extends('layouts.app')

@section('contain')
<div class="breadcrumb-area position-relative">
            <div class="position-absolute top-50 start-50 translate-middle text-center">
                <h1 class="page-name text-uppercase lh-1 mb-0">Pricing Plan</h1>
                <ul class="breadcrumb-area--list">
                    <li class="breadcrumb-area--item d-inline-block"><a href="/" class="breadcrumb-area--link">Home</a></li>
                    <li class="breadcrumb-area--item d-inline-block">Pricing</li>
                </ul>
            </div>
        </div>
        <main class="main">
        <!-- Start Pricing Area -->
        <div class="pricing py-80">
            <div class="container">
                <div class="row justify-content-center mb-30">
                    <div class="col-xl-4 col-lg-6 col-md-8 col-sm-10">
                        <h2 class="section-title text-center">Select Your Plan</h2>
                        <p class="section-description text-center">
                            No hidden fees, equipment rentals, or installation appointments. Switch plans or cancel anytime.
                        </p>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-10 mb-md-0 mb-4">
                        <div class="pricing-card" style="background-image: url('assets/images/pricing.webp')">
                            <div class="pricing-card--header position-relative">
                                <img src="assets/images/icons/thumbs-up.svg" alt="regular">
                                <h4 class="title text-uppercase mt-3 mb-0">standard plan</h4>
                                <div class="price-badge position-absolute">
                                    <p class="price mb-2 lh-1">$19.00</p>
                                    <p class="duration mb-0 lh-1">Per month</p>
                                </div>
                            </div>
                            <div class="pricing-card--body">
                                <ul class="pricing-card--list lh-1">
                                    <li class="service-item">Latest tv & drama shows</li>
                                    <li class="service-item">All live sports & Tv channels</li>
                                    <li class="service-item">03 Diviced connected</li>
                                    <li class="service-item">HD Streaming quality</li>
                                </ul>
                                <button class="pricing-card--button lh-1 text-uppercase text-center d-block w-100" style="background-image: url('assets/images/price-btn.webp')">Get this deal</button>
                                <p class="note text-center lh-1 mt-3 mb-0">*No credit card requirement</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-10">
                        <div class="pricing-card" style="background-image: url('assets/images/pricing.webp')">
                            <div class="pricing-card--header position-relative">
                                <img src="assets/images/icons/crown.svg" alt="premium">
                                <h4 class="title text-uppercase mt-3 mb-0">Premium plan</h4>
                                <div class="price-badge position-absolute">
                                    <p class="price mb-2 lh-1">$29.00</p>
                                    <p class="duration mb-0 lh-1">Per month</p>
                                </div>
                            </div>
                            <div class="pricing-card--body">
                                <ul class="pricing-card--list lh-1">
                                    <li class="service-item">Latest tv & drama shows</li>
                                    <li class="service-item">All live sports & Tv channels</li>
                                    <li class="service-item">03 Diviced connected</li>
                                    <li class="service-item">HD Streaming quality</li>
                                </ul>
                                <button class="pricing-card--button lh-1 text-uppercase text-center d-block w-100" style="background-image: url('assets/images/price-btn.webp')">Get this deal</button>
                                <p class="note text-center lh-1 mt-3 mb-0">*No credit card requirement</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection