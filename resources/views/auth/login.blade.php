<x-guest>
<div class="container">

<!-- Auth wrapper starts -->
<div class="auth-wrapper">

  <!-- Form starts -->
  <form action="{{ route('login') }}" method="post"> @csrf

    <div class="auth-box">
      <a href="/" class="auth-logo mb-4">
        <img src="admin/assets/images/logo-dark.svg" alt="Bootstrap Gallery">
      </a>

      <h4 class="mb-4">Login</h4>

      <div class="mb-3">
        <label class="form-label" for="email">Your email <span class="text-danger">*</span></label>
        <input type="text" id="email" class="form-control  @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="Enter your email">
      </div>
      @error('email')
        <span class="invalid-feedback" role="alert">
          <strong>{{ $message }}</strong>
        </span>
      @enderror

      <div class="mb-2">
        <label class="form-label" for="pwd">Your password <span class="text-danger">*</span></label>
        <div class="input-group">
          <input type="password" id="pwd" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password" name="password" required>
          @error('password')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
          @enderror
          <button class="btn btn-outline-secondary" type="button" id="togglePassword">
            <i class="ri-eye-line text-primary"></i>
          </button>
        </div>
      </div>

      <div class="mb-3 d-grid gap-2">
        <button type="submit" class="btn btn-primary">Login</button>
        <a href="/register" class="btn btn-secondary">Not registered? Signup</a>
      </div>

    </div>

  </form>
  <!-- Form ends -->

</div>
<!-- Auth wrapper ends -->

</div>

</x-guest>
