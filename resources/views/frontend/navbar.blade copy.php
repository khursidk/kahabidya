<header class="site-header header-style-3 mobile-sider-drawer-menu">
<div class="top-bar bg-secondry">
                <div class="container">
                    <div class="wt-topbar-right">
                        <ul class="list-unstyled e-p-bx">
                            <li>  <a href="mailto:krishnaraj.e.engg@gmail.com" class="m-b0"><i class="fa fa-envelope"></i> krishnaraj.e.engg@gmail.com</a></li>
                            <li> <a href="tel:+919438689012" class="m-b0"><i class="fa fa-phone"></i> +91-9438689012</a></li>
                        </ul>
                        <ul class="social-bx list-inline">
                            <li><a href="https://www.facebook.com/Krishnarajengg" class="fa fa-facebook"></a></li>
                            
                            <li><a href="https://www.youtube.com/@keeconstructiongroup6824" class="fa fa-youtube"></a></li>
                            <li><a href="https://www.instagram.com/ke_e_developers/" class="fa fa-instagram"></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
    <!-- MAIN BAR START -->
    <div class="sticky-header main-bar-wraper">
        <div class="main-bar site-bg-primary">
            <div class="container">
                <!-- SITE LOGO -->
                <div class="logo-header mostion">
                    <a href="/">
                        <img src="../assets/images/k.png" width="171" height="49" alt="">
                    </a>
                </div>

                <div class="header-nav navbar-collapse collapse ">
                    <ul class=" nav navbar-nav">
                        <li class="{{ request()->is('/') ? 'active' : '' }}">
                            <a href="/">Home</a>

                        </li>
                        <li class="{{ Request::is('aboutus') ? 'active' : '' }}">
                            <a href="/aboutus">About Us</a>

                        </li>
                        <li class="{{ Request::is('service') ? 'active' : '' }}">
                            <a href="/service">Services</a>

                        </li>
                        <li class="{{ Request::is('gallery') ? 'active' : '' }}">
                            <a href="/gallery">Gallery</a>

                        </li>

                        <li class="{{ Request::is('private_project') || Request::is('realestate_project')   ? 'active' : '' }}">
                        <a href="javascript:;">Projects<i class="fa fa-chevron-down"></i></a>
                        <ul class="sub-menu">
                            <li>
                                <a href="/private_project">Private project</a>
                            </li>
                            <li>
                                <a href="/realestate_project">Real-estate project</a>
                            </li>
                        
                        </ul>
                          </li>

                          <li class="{{ Request::is('govt_project')?'active':''}}">
                                <a href="/govt_project">Govt. project</a>
                        </li>



                        <li class="{{ Request::is('all-blogs') ? 'active' : '' }}">
                            <a href="/all-blogs">Blog</a>
                        </li>
                        <li class="{{ Request::is('contactus') ? 'active' : '' }}">
                            <a href="/contactus">Contact Us</a>
                        </li>

                    </ul>
                </div>

                <!-- NAV Toggle Button -->
                <button id="mobile-side-drawer" data-target=".header-nav" data-toggle="collapse" type="button"
                    class="navbar-toggler collapsed">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar icon-bar-first"></span>
                    <span class="icon-bar icon-bar-two"></span>
                    <span class="icon-bar icon-bar-three"></span>
                </button>

                <!-- SITE Search AREA -->
                <div id="search">
                    <span class="close"></span>
                    <form role="search" id="searchform" action="https://thewebmax.org/search" method="get"
                        class="radius-xl">
                        <div class="input-group">
                            <input value="" name="q" type="search" placeholder="Type to search">
                            <span class="input-group-btn"><button type="button" class="search-btn"><i
                                        class="fa fa-search"></i></button></span>
                        </div>
                    </form>
                </div>
                <!-- MAIN NAV -->
            </div>
        </div>
    </div>

</header>