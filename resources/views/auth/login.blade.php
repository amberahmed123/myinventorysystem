<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- Important for JS/Ajax if needed --}}

  <title>Login | Materio</title>

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('frontend/vendor/fonts/remixicon/remixicon.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/vendor/fonts/flag-icons.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/vendor/libs/node-waves/node-waves.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/vendor/css/rtl/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/vendor/css/rtl/theme-bordered.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/css/demo.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/vendor/libs/typeahead-js/typeahead.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/vendor/css/pages/page-auth.css') }}" />
</head>
<body>

<div class="authentication-wrapper authentication-cover">
  <div class="authentication-inner row m-0">
    
    <!-- Left Image -->
    <div class="d-none d-lg-flex col-lg-7 col-xl-8 align-items-center justify-content-center p-12 pb-2">
      <img src="{{ asset('frontend/img/illustrations/auth-cover-login-illustration-light.png') }}" class="authentication-image-model" alt="auth-model">
    </div>

    <!-- Login Form -->
    <div class="d-flex col-12 col-lg-5 col-xl-4 align-items-center authentication-bg position-relative py-sm-5 px-12 py-4">
      <div class="w-px-400 mx-auto pt-5 pt-lg-0">
        <h4 class="mb-1">Welcome back! 👋</h4>
        <p class="mb-5">Please sign in to your account</p>

        <!-- Breeze Login Form -->
        <form method="POST" action="{{ route('login') }}">
          @csrf   {{-- Breeze requires this --}}

          <!-- Email -->
          <div class="form-floating form-floating-outline mb-5">
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus 
                   class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email">
            <label for="email">Email</label>
            @error('email') 
              <span class="invalid-feedback d-block">{{ $message }}</span> 
            @enderror
          </div>

          <!-- Password -->
          <div class="mb-5">
            <div class="form-password-toggle">
              <div class="input-group input-group-merge">
                <div class="form-floating form-floating-outline">
                  <input type="password" id="password" name="password" required 
                         class="form-control @error('password') is-invalid @enderror" placeholder="••••••••">
                  <label for="password">Password</label>
                </div>
                <span class="input-group-text cursor-pointer"><i class="ri-eye-off-line ri-20px"></i></span>
              </div>
              @error('password') 
                <span class="invalid-feedback d-block">{{ $message }}</span> 
              @enderror
            </div>
          </div>

          <!-- Remember + Forgot -->
          <div class="mb-5 d-flex justify-content-between flex-wrap py-2">
            <div class="form-check mb-0">
              <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
              <label class="form-check-label" for="remember_me">Remember Me</label>
            </div>
            @if (Route::has('password.request'))
              <a href="{{ route('password.request') }}"><span>Forgot Password?</span></a>
            @endif
          </div>

          <!-- Submit -->
          <button type="submit" class="btn btn-primary d-grid w-100">Login</button>
        </form>

        <!-- Register -->
        <p class="text-center mt-4">
          <span>New here?</span>
          <a href="{{ route('register') }}">Create an account</a>
        </p>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="{{ asset('frontend/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('frontend/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('frontend/js/main.js') }}"></script>

</body>
</html>
