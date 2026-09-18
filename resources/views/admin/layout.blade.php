<!doctype html>
<html lang="en">
@php($assetBase = url('/admin/assets'))
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $title ?? 'Admin Dashboard' }}</title>
    <link rel="shortcut icon" href="{{ $assetBase }}/images/favicon.ico" />
    <link rel="stylesheet" href="{{ $assetBase }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ $assetBase }}/css/typography.css">
    <link rel="stylesheet" href="{{ $assetBase }}/css/remixicon.css">
    <link rel="stylesheet" href="{{ $assetBase }}/css/line-awesome.min.css">
    <link rel="stylesheet" href="{{ $assetBase }}/css/style.css">
    <link rel="stylesheet" href="{{ $assetBase }}/css/magnific-popup.css">
    <link rel="stylesheet" href="{{ $assetBase }}/css/select2.min.css">
    <meta name="google-site-verification" content="zmTmV8yprLwDg2o_UBUpHJqqgoPD7EE3eLcw8e27xJ0" />
    <link rel="stylesheet" href="{{ $assetBase }}/css/responsive.css">
    @stack('head')
</head>
<body>
    

    <div class="wrapper">
        <div class="iq-sidebar">
            <div class="iq-sidebar-logo d-flex justify-content-between">
                <a href="{{ route('admin.dashboard') }}" class="header-logo">
                    <div style="width:36px;height:36px;border-radius:12px;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:900;letter-spacing:-0.02em;">TS</div>
                    <div class="logo-title">
                        <span class="text-uppercase" style="color:#0f172a;font-weight:900;">TOOL<span class="ml-1" style="color:#2563eb;">SPARK</span></span>
                    </div>
                </a>
                <div class="iq-menu-bt-sidebar">
                    <div class="iq-menu-bt align-self-center">
                        <div class="wrapper-menu">
                            <div class="main-circle"><i class="ri-arrow-left-s-line"></i></div>
                            <div class="hover-circle"><i class="ri-arrow-right-s-line"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="sidebar-scrollbar">
                <nav class="iq-sidebar-menu">
                    <ul id="iq-sidebar-toggle" class="iq-menu">
                        <li class="{{ request()->routeIs('admin.dashboard') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.dashboard') }}" class="iq-waves-effect">
                                <i class="las la-home iq-arrow-left"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.analytics.*') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.analytics.index') }}" class="iq-waves-effect">
                                <i class="las la-chart-bar iq-arrow-left"></i>
                                <span>Analytics</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.tools.*') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.tools.index') }}" class="iq-waves-effect">
                                <i class="las la-tools iq-arrow-left"></i>
                                <span>Tools</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.categories.*') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.categories.index') }}" class="iq-waves-effect">
                                <i class="las la-folder-open iq-arrow-left"></i>
                                <span>Tools Categories</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.image-styles.*') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.image-styles.index') }}" class="iq-waves-effect">
                                <i class="las la-image iq-arrow-left"></i>
                                <span>Image Style Prompts</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.image-style-categories.*') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.image-style-categories.index') }}" class="iq-waves-effect">
                                <i class="las la-layer-group iq-arrow-left"></i>
                                <span>Image Style Categories</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.sitemap.*') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.sitemap.index') }}" class="iq-waves-effect">
                                <i class="las la-sitemap iq-arrow-left"></i>
                                <span>Sitemap Generator</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.blogs.*') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.blogs.index') }}" class="iq-waves-effect">
                                <i class="las la-newspaper iq-arrow-left"></i>
                                <span>Blogs Management</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.settings.social') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.settings.social') }}" class="iq-waves-effect">
                                <i class="las la-share-alt iq-arrow-left"></i>
                                <span>Social Media Links</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('admin.settings.database*') ? 'active active-menu' : '' }}">
                            <a href="{{ route('admin.settings.database') }}" class="iq-waves-effect">
                                <i class="las la-database iq-arrow-left"></i>
                                <span>Database Export &amp; Backup</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
                <nav class="navbar navbar-expand-lg navbar-light p-0">
                    <div class="iq-menu-bt d-flex align-items-center">
                        <div class="wrapper-menu">
                            <div class="main-circle"><i class="ri-arrow-left-s-line"></i></div>
                            <div class="hover-circle"><i class="ri-arrow-right-s-line"></i></div>
                        </div>
                        <div class="iq-navbar-logo d-flex justify-content-between">
                            <a href="{{ route('admin.dashboard') }}" class="header-logo">
                                <div style="width:36px;height:36px;border-radius:12px;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:900;letter-spacing:-0.02em;">TS</div>
                                <div class="pt-2 pl-2 logo-title font-size-21 font-weight-500">
                                    <span class="text-uppercase" style="color:#0f172a;font-weight:900;">TOOL<span class="ml-1" style="color:#2563eb;">SPARK</span></span>
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="navbar-breadcrumb">
                        <h4 class="mb-0 text-dark">{{ $pageHeading ?? 'Dashboard' }}</h4>
                        <p class="mb-0"><span class="text-danger">Hi there,</span> Welcome back</p>
                    </div>

                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-label="Toggle navigation">
                        <i class="ri-menu-3-line"></i>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ml-auto navbar-list"></ul>
                    </div>

                    <ul class="navbar-list">
                        <li class="line-height">
                            <a href="#" class="search-toggle iq-waves-effect d-flex align-items-center">
                                <img src="{{ $assetBase }}/images/user/user.png" class="img-fluid rounded-circle" alt="user">
                            </a>
                            <div class="iq-sub-dropdown iq-user-dropdown">
                                <div class="iq-card shadow-none m-0">
                                    <div class="iq-card-body p-0">
                                        <div class="bg-primary p-3">
                                            <h5 class="mb-0 text-white line-height">Hello {{ auth()->user()?->name ?? 'Admin' }}</h5>
                                            <span class="text-white font-size-12">{{ auth()->user()?->email }}</span>
                                        </div>
                                        <div class="d-inline-block w-100 text-center p-3">
                                            <form method="POST" action="{{ route('admin.logout') }}">
                                                @csrf
                                                <button type="submit" class="bg-primary iq-sign-btn border-0" style="cursor:pointer;">Sign out <i class="ri-login-box-line ml-2"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>

        <div id="content-page" class="content-page">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{ $assetBase }}/js/jquery.min.js"></script>
    <script src="{{ $assetBase }}/js/popper.min.js"></script>
    <script src="{{ $assetBase }}/js/bootstrap.min.js"></script>
    <script src="{{ $assetBase }}/js/smooth-scrollbar.js"></script>
    <script src="{{ $assetBase }}/js/jquery.magnific-popup.min.js"></script>
    <script src="{{ $assetBase }}/js/select2.min.js"></script>
    <script src="{{ $assetBase }}/js/custom.js"></script>
    @stack('scripts')
</body>
</html>
