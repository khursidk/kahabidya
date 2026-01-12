@include('frontend.head')
@include('frontend.navbar')
<div class="page-content">
    <div class="wt-bnr-inr overlay-wraper" style="background-image:url(assets/images/banner/about-banner.jpg);">
        <div class="overlay-main bg-black opacity-07"></div>
        <div class="container">
            <div class="wt-bnr-inr-entry">
                <h1 class="text-white">gallery</h1>

                <ul class="wt-breadcrumb breadcrumb-style-2">
                    <li><a href="javascript:void(0);"><i class="fa fa-home"></i> Home</a></li>
                    <li style="color: #ffffff;">gallery</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- CONTENT SECTION START -->
    <div class="section-full p-t80 p-b50">
        <div class="container">

            <!-- PAGINATION TOP START -->

            <!-- PAGINATION TOP END -->

            <!-- GALLERY CONTENT START -->

            <div class="portfolio-wrap mfp-gallery row no-col-gap">

                <!-- COLUMNS 1 -->
                @foreach($gallery as $item)
                <div class="masonry-item cat-1 col-lg-6 col-md-6 col-sm-6 col-xs-6 m-b30">
                    <div class="wt-gallery-bx p-lr15">
                        <div class="wt-thum-bx wt-img-overlay5 wt-img-effect blurr">
                            <a href="javascript:void(0);">
                                <img src="{{asset('uploads/gallery/'.$item->image)}}" alt="">
                            </a>
                            <div class="overlay-bx">
                                <div class="overlay-icon">
                                   
                                    <a href="{{asset('uploads/gallery/'.$item->image)}}" class="mfp-link">
                                        <i class="fa fa-arrows-alt wt-icon-box-xs"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @endforeach


            </div>

            <!-- GALLERY CONTENT END -->

            <!-- PAGINATION START -->
            <div class="pagination-bx col-lg-12 clearfix ">
                @if($gallery->hasPages())
                <ul class="custom-pagination pagination-1">
                    <li><a
                            href="{{$gallery->appends(['search'=>request()->query('search')])->previousPageUrl()}}">&laquo;</a>
                    </li>
                    @foreach(range(1,$gallery->lastPage()) as $page)
                    <li class="{{ $page == $gallery->currentPage() ? 'active' : '' }}"><a
                            href="{{$gallery->url($page)}}">{{$page}}</a></li>
                    @endforeach
                    <li><a  href="{{$gallery->appends(['search'=>request()->query('search')])->nextPageUrl()}}">&raquo;</a>
                    </li>
                </ul>
                @endif
            </div>
            <!-- PAGINATION END -->

        </div>
    </div>
    <!-- CONTENT SECTION END  -->

</div>

@include('frontend.footer')