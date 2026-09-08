<!doctype html>
<html lang="en">
@php($assetBase = url('/admin/assets'))
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Login</title>
    <link rel="shortcut icon" href="{{ $assetBase }}/images/favicon.ico" />
    <link rel="stylesheet" href="{{ $assetBase }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ $assetBase }}/css/typography.css">
    <link rel="stylesheet" href="{{ $assetBase }}/css/style.css">
    
    <link rel="stylesheet" href="{{ $assetBase }}/css/responsive.css">
</head>
<body>
  

    <section class="sign-in-page">
        <div class="container p-0" id="sign-in-page-box">
            <div class="bg-white form-container sign-up-container">
                <div class="sign-in-page-data">
                    <div class="sign-in-from w-100 m-auto">
                        <h1 class="mb-3 text-center">Admin</h1>
                        <p class="text-center text-dark">This area is restricted to administrators only.</p>
                        <div class="mt-4 text-center">
                            <a class="btn btn-outline-primary" href="{{ url('/') }}">Back to website</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white form-container sign-in-container">
                <div class="sign-in-page-data">
                    <div class="sign-in-from w-100 m-auto">
                        <h1 class="mb-3 text-center">Sign in</h1>
                        <p class="text-center text-dark">Enter your email address and password to access admin panel.</p>

                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form class="mt-4" method="POST" action="{{ route('admin.login.store') }}">
                            @csrf
                            <div class="form-group">
                                <label for="email">Email address</label>
                                <input type="email" class="form-control mb-0" id="email" name="email" value="{{ old('email') }}" placeholder="Enter email" required autofocus>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" class="form-control mb-0" id="password" name="password" placeholder="Password" required>
                            </div>
                            <div class="d-inline-block w-100">
                                <div class="custom-control custom-checkbox d-inline-block mt-2 pt-1">
                                    <input type="checkbox" class="custom-control-input" id="remember" name="remember" value="1">
                                    <label class="custom-control-label" for="remember">Remember Me</label>
                                </div>
                            </div>
                            <div class="sign-info">
                                <button type="submit" class="btn btn-primary mb-2">Sign in</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="overlay-container">
                <div class="overlay">
                    <div class="overlay-panel overlay-left">
                        <a class="sign-in-logo mb-5" href="{{ url('/') }}">
                            <img src="{{ $assetBase }}/images/logo.png" class="img-fluid" alt="logo">
                        </a>
                        <p>Use your admin credentials to continue.</p>
                        <button class="btn iq-border-primary mt-2" id="signIn" type="button">Sign In</button>
                    </div>
                    <div class="overlay-panel overlay-right">
                        <a class="sign-in-logo mb-5" href="{{ url('/') }}">
                            <img src="{{ $assetBase }}/images/logo.png" class="img-fluid" alt="logo">
                        </a>
                        <p>Admin access only.</p>
                        <button class="btn iq-border-primary mt-2" id="signUp" type="button" style="display:none;">Sign Up</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ $assetBase }}/js/jquery.min.js"></script>
    <script src="{{ $assetBase }}/js/popper.min.js"></script>
    <script src="{{ $assetBase }}/js/bootstrap.min.js"></script>
    <script src="{{ $assetBase }}/js/custom.js"></script>
</body>
</html>
