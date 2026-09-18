@extends('admin.layout', ['title' => 'Admin Dashboard', 'pageHeading' => 'Dashboard'])

@section('content')
    @php($assetBase = url('/admin/assets'))
    <div class="row content-body">
        <div class="col-lg-9">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height iq-bg-danger">
                <div class="iq-card-body box iq-box-relative rounded float-left w-100">
                    <div class="box-image1 float-left">
                        <img class="rounded img-fluid" src="{{ $assetBase }}/images/page-img/39.png" alt="welcome">
                    </div>
                    <div class="welcome-right">
                        <h4 class="d-block mb-3 text-black">Welcome to Admin</h4>
                        <p class="d-inline-block text-black">Manage your tools content and monitor activity from here.</p>
                        <div class="d-block">
                            <a href="{{ url('/') }}" class="btn btn-danger d-inline-block mb-0">View Website</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body">
                    <h5 class="mb-3">Signed in as</h5>
                    <div class="d-flex align-items-center">
                        <img src="{{ $assetBase }}/images/user/user.png" class="img-fluid rounded-circle mr-3" style="width:48px;height:48px;" alt="user">
                        <div>
                            <div class="font-weight-600">{{ auth()->user()?->name ?? 'Admin' }}</div>
                            <div class="text-muted font-size-12">{{ auth()->user()?->email }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height">
                <div class="iq-card-body">
                    <h4 class="mb-2">Quick Links</h4>
                    <div class="row">
                        <div class="col-md-3">
                            <a class="btn btn-outline-primary w-100 mb-3" href="{{ route('admin.dashboard') }}">
                                <i class="ri-dashboard-line mr-1"></i> Dashboard
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a class="btn btn-outline-success w-100 mb-3" href="{{ route('admin.analytics.index') }}">
                                <i class="las la-chart-bar mr-1"></i> Analytics
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a class="btn btn-outline-info w-100 mb-3" href="{{ route('admin.settings.database') }}">
                                <i class="las la-database mr-1"></i> Database Export
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a class="btn btn-outline-secondary w-100 mb-3" href="{{ url('/') }}">
                                <i class="ri-external-link-line mr-1"></i> Website
                            </a>
                        </div>
                        <div class="col-md-3">
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger w-100 mb-3">
                                    <i class="ri-logout-box-r-line mr-1"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
