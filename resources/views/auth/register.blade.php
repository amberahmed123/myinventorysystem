<!DOCTYPE html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr" data-theme="theme-bordered" data-assets-path="{{ asset('frontend') }}" data-template="vertical-menu-template-bordered" data-style="light">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Register Basic - Pages | Materio - Bootstrap Material Design Admin Template</title>
    <meta name="description" content="Start your development with a Dashboard for Bootstrap 5" />
    <meta name="keywords" content="dashboard, material, material design, bootstrap 5 dashboard, bootstrap 5 design, bootstrap 5">
    <link rel="icon" type="image/x-icon" href="{{ asset('frontend/vendor/img/favicon/favicon.ico') }}" />

    <!-- Stylesheets (Materio, Bootstrap, Icons, etc.) -->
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
    <div class="position-relative">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner py-6 mx-4">

                <!-- Register Card -->
                <div class="card p-7">
                    <div class="app-brand justify-content-center mt-5">
                        <a href="index.html" class="app-brand-link gap-3">
                            <span class="app-brand-logo demo">
                                <svg width="30" height="24" viewBox="0 0 250 196" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12.3002 1.25469L56.655 28.6432C59.0349 30.1128 60.4839 32.711 60.4839 35.5089V160.63C60.4839 163.468 58.9941 166.097 56.5603 167.553L12.2055 194.107C8.3836 196.395 3.43136 195.15 1.14435 191.327C0.395485 190.075 0 188.643 0 187.184V8.12039C0 3.66447 3.61061 0.0522461 8.06452 0.0522461C9.56056 0.0522461 11.0271 0.468577 12.3002 1.25469Z" fill="currentColor" />
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M237.71 1.22393L193.355 28.5207C190.97 29.9889 189.516 32.5905 189.516 35.3927V160.631C189.516 163.469 191.006 166.098 193.44 167.555L237.794 194.108C241.616 196.396 246.569 195.151 248.856 191.328C249.605 190.076 250 188.644 250 187.185V8.09597C250 3.64006 246.389 0.027832 241.935 0.027832C240.444 0.027832 238.981 0.441882 237.71 1.22393Z" fill="currentColor" />
                                </svg>
                            </span>
                            <span class="app-brand-text demo text-heading fw-semibold">Materio</span>
                        </a>
                    </div>

                    <!-- Form -->
                    <div class="card-body mt-1">
                        <h4 class="mb-1">Adventure starts here 🚀</h4>
                        <p class="mb-5">Make your app management easy and fun!</p>

                        <!-- Breeze Registration Form -->
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Name -->
                            <div class="form-floating form-floating-outline mb-5">
                                <x-input-label for="name" :value="__('')" />
                                <x-text-input 
                                    id="name" 
                                    class="form-control" 
                                    type="text" 
                                    name="name" 
                                    value="{{ old('name') }}" 
                                    placeholder="Enter your name" 
                                    required 
                                    autofocus 
                                    autocomplete="name" />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <!-- Email -->
                            <div class="form-floating form-floating-outline mb-5">
                                <x-input-label for="email" :value="__('')" />
                                <x-text-input 
                                    id="email" 
                                    class="form-control" 
                                    type="email" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    placeholder="Enter your email" 
                                    required 
                                    autocomplete="username" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div class="mb-5 form-password-toggle">
                                <div class="input-group input-group-merge">
                                    <div class="form-floating form-floating-outline">
                                        <x-input-label for="password" :value="__('')" />
                                        <x-text-input 
                                            id="password" 
                                            class="form-control" 
                                            type="password" 
                                            name="password" 
                                            value="{{ old('password') }}" 
                                            placeholder="Enter your password" 
                                            required 
                                            autocomplete="new-password" />
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>
                                    <span class="input-group-text cursor-pointer"><i class="ri-eye-off-line ri-20px"></i></span>
                                </div>
                            </div>

                            <!-- Confirm Password -->
                            <div class="form-floating form-floating-outline mb-5">
                                <x-input-label for="password_confirmation" :value="__('')" />
                                <x-text-input 
                                    id="password_confirmation" 
                                    class="form-control" 
                                    type="password" 
                                    name="password_confirmation" 
                                    value="{{ old('password_confirmation') }}" 
                                    placeholder="Confirm your password" 
                                    required 
                                    autocomplete="new-password" />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="mb-5 py-2">
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms">
                                    <label class="form-check-label" for="terms-conditions">
                                        I agree to
                                        <a href="javascript:void(0);">privacy policy & terms</a>
                                    </label>
                                </div>
                            </div>

                            <!-- Register Button -->
                            <button class="btn btn-primary d-grid w-100 mb-5">
                                {{ __('Sign up') }}
                            </button>
                        </form>
                        <!-- End of Breeze Registration Form -->

                        <p class="text-center mb-5">
                            <span>Already have an account?</span>
                            <a href="{{ route('login') }}">
                                <span>Sign in instead</span>
                            </a>
                        </p>

                        <div class="divider my-5">
                            <div class="divider-text">or</div>
                        </div>

                        <div class="d-flex justify-content-center gap-2">
                            <a href="javascript:;" class="btn btn-icon btn-lg rounded-pill btn-text-facebook">
                                <i class="tf-icons ri-facebook-fill ri-24px"></i>
                            </a>
                            <a href="javascript:;" class="btn btn-icon btn-lg rounded-pill btn-text-twitter">
                                <i class="tf-icons ri-twitter-fill ri-24px"></i>
                            </a>
                            <a href="javascript:;" class="btn btn-icon btn-lg rounded-pill btn-text-github">
                                <i class="tf-icons ri-github-fill ri-24px"></i>
                            </a>
                            <a href="javascript:;" class="btn btn-icon btn-lg rounded-pill btn-text-google-plus">
                                <i class="tf-icons ri-google-fill ri-24px"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Register Card -->
            </div>
        </div>
    </div>

    <!-- Core JS -->
    <script src="{{ asset('frontend/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('frontend/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('frontend/js/config.js') }}"></script>
</body>

</html>
