@include('frontend.head')
@include('frontend.navbar')
  
                <!-- breadcrumb start-->
                <section class="breadcrumb-area">
                  <div class="container">
                    <div class="col">
                      <div class="row">
                        <div class="breadcrumb-index">
                          <!-- breadcrumb main-title start-->
                          <div class="breadcrumb-title">
                            <h2>Account</h2>
                          </div>
                          <!-- breadcrumb main-title end-->
                          <!-- breadcrumb-list start -->
                          <ul class="breadcrumb-list">
                            <li class="breadcrumb-item-list">
                              <a href="/">Home</a>
                            </li>
                            <li class="breadcrumb-item-list">
                              <span>Account</span>
                            </li>
                          </ul>
                          <!-- breadcrumb-list end -->
                        </div>
                      </div>
                    </div>
                  </div>
                </section>
                <!-- breadcrumb start-->
               
                {{$slot}}
              </main>
              
              <!-- footer start -->
            @include('frontend.footer')