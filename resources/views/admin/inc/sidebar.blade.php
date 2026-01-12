<nav id="sidebar" class="sidebar-wrapper">

  <!-- Sidebar profile starts -->
  <div class="sidebar-profile">
    <img src="assets/images/user.png" class="img-shadow img-3x me-3 rounded-5" alt="Hospital Admin Templates">
    <div class="m-0">
      <h5 class="mb-1 profile-name text-nowrap text-truncate">{{Auth::user()->name}}</h5>
      <p class="m-0 small profile-name text-nowrap text-truncate"> Admin</p>
    </div>
  </div>
  <!-- Sidebar profile ends -->

  <!-- Sidebar menu starts -->
  <div class="sidebarMenuScroll">
    <ul class="sidebar-menu">
      <li class="active current-page">
        <a href="/admin/dashboard">
          <i class="ri-home-6-line"></i>
          <span class="menu-text">  Dashboard</span>
        </a>
      </li>
      
     
      
       
    
       
       
      <li class="treeview">
        <a href="#!">
        <i class="ri-play-circle-line"></i>
        <span class="menu-text">Video</span>
        </a>
        <ul class="treeview-menu">
          <li>
            <a href="/admin/allvideos">All Video</a>
          </li>
          <li>
            <a href="/admin/video-create">Add Videos</a>
          </li>
           
        </ul>
      </li>
      <li class="treeview">
        <a href="#!">
        <i class="ri-article-line"></i>
        <span class="menu-text">Blog</span>
        </a>
        <ul class="treeview-menu">
          <li>
            <a href="/admin/add-blog">Add blog</a>
          </li>
          <li>
            <a href="/admin/allblog">All Blog</a>
          </li>
           
        </ul>
      </li>
       
      <li>
        <a href="/admin/enquiries">
          <i class="ri-calendar-line"></i>
          <span class="menu-text">Enquiry</span>
        </a>
      </li>
     
      <li>
        <a href="/admin/subscribers">
          <i class="ri-news-line"></i>
          <span class="menu-text">subscribers</span>
        </a>
      </li>
  
    
    
    </ul>
  </div>
  <!-- Sidebar menu ends -->

  <!-- Sidebar contact starts -->
  <!-- <div class="sidebar-contact">
    <p class="fw-light mb-1 text-nowrap text-truncate">Emergency Contact</p>
    <h5 class="m-0 lh-1 text-nowrap text-truncate">0987654321</h5>
    <i class="ri-phone-line"></i>
  </div> -->
  <!-- Sidebar contact ends -->

</nav>