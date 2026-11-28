<!doctype html>
<html class="no-js" lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>::{{ $settings->app_name }}:: Signin</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon"> <!-- Favicon-->

    <!-- project css file  -->
    <link rel="stylesheet" href="{{ asset('assets/css/timetracker.style.min.css') }}">
    <style>
        #appname {
            text-align: center;
            flex-grow: 1;
        }
    </style>
</head>
<body>
    <div id="timetracker-layout" class="theme-mist">

        <!-- main body area -->
        <div class="main p-2 py-3 p-xl-5">

            <!-- Body: Header -->
            <div class="container-xxl">
                <!-- header rightbar icon -->
                <div class="row align-items-center justify-content-center"> <!-- Added justify-content-center -->
                  <div class="col text-center"> <!-- Added text-center class -->
                    <a href="{{ url('/login') }}" class="d-flex align-items-center justify-content-center"> <!-- Added justify-content-center -->
                      <img src="{{ asset('assets/images/'.$settings->logo) }}" style="width: 120px; height: 90px;" class="px-3" alt="">
                      <h3 class="mb-0 mt-1 mx-2 py-1">{{ $settings->app_name }}</h3>
                    </a>
                  </div>
                </div>
              </div>

            <!-- Body: Body -->
            <div class="body d-flex p-0 p-md-2 p-xl-1">
                <div class="container-xxl">
                    <div class="row g-0 border border-secondary rounded-3 mt-2 mt-md-0">
                        <div class="col-lg-12 d-flex justify-content-center align-items-center auth-h100 bg-secondary py-2 py-md-0">
                            <div class="d-flex flex-column p-2">
                                <h1>Account Login</h1>
                                <span>Welcome back! <br> Log In to the system with your Email Address</span>
                                <div class="tab-content mt-4 mb-3">
                                    <div class="tab-pane fade show active" id="Email">
                                        <div class="card">
                                            <div class="card-body p-4">
                                                <!-- Session Status -->
                                                <x-auth-session-status class="mb-4" :status="session('status')" />

                                                <!-- Validation Errors -->
                                                <x-auth-validation-errors class="mb-4" style="color:red" :errors="$errors" />

                                                <form method="POST" action="{{ route('login') }}">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="form-label fs-6">Email Address</label>
                                                        <input type="email" id="email" name="email" class="form-control" :value="old('email')" required autofocus>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fs-6">Password</label>
                                                        <input type="password"
                                                        name="password"
                                                        required autocomplete="current-password" class="form-control">
                                                    </div>
                                                    <button type="submit" class="btn btn-primary text-uppercase py-2 fs-5 w-100 mt-2">Sign in</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <a href="auth-password-reset.html" title="#" class="text-primary text-decoration-underline">Forgot Password?</a>
                                {{-- <a href="{{ url('register') }}" title="#" class="text-primary text-decoration-underline">Register Now</a> --}}
                            </div>
                        </div>

                    </div> <!-- End Row -->

                </div>
            </div>

        </div>

    </div>

    <!-- Jquery Core Js -->
    <script src="{{ asset('assets/bundles/libscripts.bundle.js') }}"></script>

    <!-- Jquery Page Js -->
    <script src="{{ asset('js/template.js') }}"></script>
</body>
</html>
