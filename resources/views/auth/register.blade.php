<x-guest>
<div class="container">

<!-- Auth wrapper starts -->
<div class="auth-wrapper">

  <!-- Form starts -->
  <form action="{{ route('register') }}" method="post"> @csrf

    <div class="auth-box">
      <a href="/" class="auth-logo mb-4">
        <img src="admin/assets/images/logo-dark.svg" alt="Logo">
      </a>

      <h4 class="mb-4">Signup</h4>

      <div class="mb-3">
        <label class="form-label" for="name">Your name <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name') }}"  class="form-control  @error('name') is-invalid @enderror" placeholder="Enter your name" value="{{ old('name') }}"  required>
        @error('name')
           <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
             </span>
             @enderror
      </div>

      <div class="mb-3">
        <label class="form-label" for="email">Your email <span class="text-danger">*</span></label>
        <input type="text" id="email" class="form-control @error('email') is-invalid @enderror" name="email" id="email" value="{{ old('email') }}" placeholder="Enter your email" required>
        @error('email')
         <span class="invalid-feedback" role="alert">
         <strong>{{ $message }}</strong>
        </span>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label" for="pwd">Your password <span class="text-danger">*</span></label>
        <div class="input-group">
          <input type="password" name="password" id="pwd" class="form-control  @error('password') is-invalid @enderror" placeholder="Enter password" required>
          <button class="btn btn-outline-secondary" type="button" id="togglePassword">
            <i class="ri-eye-line text-primary"></i>
          </button>
        </div>
        @error('password')
      <span class="invalid-feedback" role="alert">
        <strong>{{ $message }}</strong>
      </span>
    @enderror
        <div class="form-text">
          Your password must be 8-20 characters long.
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label" for="pwd">Confirm Password <span class="text-danger">*</span></label>
        <div class="input-group">
          <input type="text" name="password_confirmation"  id="pwd" class="form-control  " placeholder="Confirm password" required>
          <button class="btn btn-outline-secondary" type="button"  >
            <i class="ri-eye-line text-primary"></i>
          </button>
        </div>
        <div class="form-text">
        Confirm password must be Same as Password.
        </div>
      </div>

      <div class="mb-3 d-grid gap-2">
        <button type="submit" class="btn btn-primary">Signup</button>
        <a href="/login" class="btn btn-secondary">Already have an account? Login</a>
      </div>

    </div>

  </form>
  <!-- Form ends -->

</div>
<!-- Auth wrapper ends -->

</div>
</x-guest>