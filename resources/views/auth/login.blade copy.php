<x-guest>
<div class="sign__content ms-md-5 ms-xxl-0 pt-120 pb-120">
                        <div class="head_part">
                            <a href="/"> <img src="{{asset('assets/images/logo.png')}}" alt="Logo"></a>
                            <h5 class="mt-5 mt-lg-6">Login to Your Account</h5>
                        </div>
                        <form method="POST" action="{{ route('login') }}" autocomplete="off" id="frmContactus" class="contact__form mt-8 mt-lg-10 text-start">
                        @csrf 
                        <div class="d-flex flex-column gap-5 gap-lg-6 ">
                                <div class="single-input">
                                    <label class="mb-2 nw1-color" for="lname">Email Id</label>
                                    <input type="email" class="fs-six-up bg_transparent @error('email') is-invalid @enderror" name="email" id="email" value="{{ old('email') }}"  placeholder="Email Id" required>
                                 
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                </div>
                                <div class="single-input">
                                    <label class="mb-2 nw1-color" for="password">Password</label>
                                    <div class="input-pass">
                                        <input type="password" class="fs-six-up bg_transparent pe-13 @error('password') is-invalid @enderror" name="password" id="password" placeholder="Password" required>
                                        @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                        <span class="password-eye-icon"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3 d-flex align-items-center justify-content-between gap-10 flex-wrap">
                                <label class="checkbox-single d-flex align-items-center nw1-color">
                                    <span class="checkbox-area d-center">
                                        <input type="checkbox">
                                        <span class="checkmark d-center"></span>
                                    </span>
                                    Remember me
                                </label>
                                <a href="#" class="nw1-color">Forgot Password?</a>
                            </div>
                            <div class=" mt-7 mt-lg-8">
                                <button type="submit" class="cmn-btn py-3 px-5 px-lg-6 mt-7 mt-lg-8 w-100 d-center" name="submit" id="submit">Sign In</button>
                            </div>
                        </form>
                         
                        <div class="mt-8 mt-lg-10">
                            <p>Don’t have an account? <a href="/register">Register Here</a></p>
                        </div>
                    </div>
</x-guest>