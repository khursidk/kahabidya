<x-guest>

  <div class="sign__content ms-md-5 ms-xxl-0 pt-120 pb-120">
    <div class="head_part">
      <a href="/"> <img src="assets/images/logo.png" alt="Logo"></a>
      <h5 class="mt-5 mt-lg-6">Sign up to Your Account</h5>
    </div>
    <form method="POST" autocomplete="off" id="frmContactus" class="contact__form mt-8 mt-lg-10  text-start"
      action="{{ route('register') }}">@csrf
      <div class="d-flex flex-column gap-5 gap-lg-6 ">
        <div class="row g-5 g-lg-6">
          <div class="col-sm-12 col-md-12 col-xl-12 ">
            <div class="single-input">
              <label class="mb-2 nw1-color " for="fUll name">Full Name</label>
              <input type="text" class="fs-six-up bg_transparent  @error('name') is-invalid @enderror" name="name" id="name" placeholder="Name" value="{{ old('name') }}" required>
            </div>
          </div>
          @error('name')
           <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
             </span>
             @enderror
        </div>
        <div class="single-input">
          <label class="mb-2 nw1-color" for="email">email id</label>
          <input type="email" class="fs-six-up bg_transparent  @error('email') is-invalid @enderror" name="email" id="email" value="{{ old('email') }}" placeholder="Username" required>
          @error('email')
         <span class="invalid-feedback" role="alert">
         <strong>{{ $message }}</strong>
        </span>
        @enderror
        </div>
        <div class="single-input">
          <label class="mb-2 nw1-color" for="password">Password</label>
          <div class="input-pass">
            <input type="password" class="fs-six-up bg_transparent pe-13 @error('password') is-invalid @enderror" name="password" id="password"
              placeholder="Password" required>
            <span class="password-eye-icon"></span>
          </div>
          @error('password')
      <span class="invalid-feedback" role="alert">
        <strong>{{ $message }}</strong>
      </span>
    @enderror
        </div>
        <div class="single-input">
          <label class="mb-2 nw1-color" for="cpassword">Confirm Password</label>
          <div class="input-pass">
            <input type="password" class="fs-six-up bg_transparent pe-13" name="password_confirmation" id="cpassword"
              placeholder="Confirm Password" required>
            <span class="password-eye-icon"></span>
          </div>
        
        </div>
       
      </div>
      <label class="checkbox-single d-flex align-items-center nw1-color mt-3">
        <span class="checkbox-area d-center">
          <input type="checkbox">
          <span class="checkmark d-center"></span>
        </span>
        I accept the privacy policy
      </label>
      <div class=" mt-7 mt-lg-8">
        <button type="submit" class="cmn-btn py-3 px-5 px-lg-6 mt-7 mt-lg-8 w-100 d-center" name="submit"
          id="submit">Sign Up</button>
      </div>
    </form>
    
    <div class="mt-8 mt-lg-10">
      <p>Already have an account? <a href="/login">Log in</a></p>
    </div>
  </div>



</x-guest>