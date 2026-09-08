@extends('admin.layout', ['title' => 'Social Media Profile Links', 'pageHeading' => 'Social Media Settings'])

@section('content')
<div class="row content-body">
    <div class="col-lg-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title">Manage Social Media Profile Links</h4>
                </div>
            </div>
            <div class="iq-card-body">
                <p class="text-muted mb-4">
                    Configure your official brand profiles on social platforms. These links will appear across the frontend header, footer, and dedicated "Follow Us" trust sections to enhance brand authority, E-E-A-T, and user engagement.
                </p>

                <form action="{{ route('admin.settings.social.update') }}" method="POST">
                    @csrf

                    <div class="form-group row align-items-center">
                        <label for="social_instagram" class="col-sm-3 col-form-label font-weight-bold">
                            <i class="lab la-instagram text-danger mr-1 font-size-18"></i> Instagram Profile URL
                        </label>
                        <div class="col-sm-9">
                            <input type="url" class="form-control" id="social_instagram" name="social_instagram" 
                                value="{{ old('social_instagram', $instagram) }}" placeholder="https://www.instagram.com/yourbrand">
                            <small class="form-text text-muted">Example: https://www.instagram.com/freeonlineconvert</small>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="form-group row align-items-center">
                        <label for="social_facebook" class="col-sm-3 col-form-label font-weight-bold">
                            <i class="lab la-facebook text-primary mr-1 font-size-18"></i> Facebook Page URL
                        </label>
                        <div class="col-sm-9">
                            <input type="url" class="form-control" id="social_facebook" name="social_facebook" 
                                value="{{ old('social_facebook', $facebook) }}" placeholder="https://www.facebook.com/yourbrand">
                            <small class="form-text text-muted">Example: https://www.facebook.com/freeonlineconvert</small>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="form-group row align-items-center">
                        <label for="social_youtube" class="col-sm-3 col-form-label font-weight-bold">
                            <i class="lab la-youtube text-danger mr-1 font-size-18"></i> YouTube Channel URL
                        </label>
                        <div class="col-sm-9">
                            <input type="url" class="form-control" id="social_youtube" name="social_youtube" 
                                value="{{ old('social_youtube', $youtube) }}" placeholder="https://www.youtube.com/@yourbrand">
                            <small class="form-text text-muted">Example: https://www.youtube.com/@freeonlineconvert</small>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="form-group row align-items-center">
                        <label for="social_tiktok" class="col-sm-3 col-form-label font-weight-bold">
                            <i class="lab la-tiktok text-dark mr-1 font-size-18"></i> TikTok Profile URL
                        </label>
                        <div class="col-sm-9">
                            <input type="url" class="form-control" id="social_tiktok" name="social_tiktok" 
                                value="{{ old('social_tiktok', $tiktok) }}" placeholder="https://www.tiktok.com/@yourbrand">
                            <small class="form-text text-muted">Example: https://www.tiktok.com/@freeonlineconvert</small>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="form-group row">
                        <div class="col-sm-9 offset-sm-3">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="ri-save-line mr-1"></i> Save Social Links
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary ml-2">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
