@extends('admin.layout', ['title' => 'Edit Tool', 'pageHeading' => 'Edit Tool'])

@push('head')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <style>
        .ql-toolbar.ql-snow {
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            border-color: #ced4da;
            background: #f8fafc;
        }
        .ql-container.ql-snow {
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
            border-color: #ced4da;
            font-family: inherit;
            font-size: 14px;
        }
        .ql-editor {
            min-height: 300px;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h4 class="mb-3">Edit Tool</h4>
                        <a href="{{ route('admin.tools.index') }}" class="btn btn-outline-secondary mb-3">Back</a>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form id="toolEditForm" method="POST" action="{{ route('admin.tools.update', $tool) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="platform_id">Platform</label>
                            <select id="platform_id" name="platform_id" class="form-control" required>
                                @foreach ($platforms as $platform)
                                    @php
                                        $pId = is_object($platform) ? $platform->id : ($platform['id'] ?? null);
                                        $pLabel = is_object($platform) ? $platform->label : ($platform['label'] ?? '');
                                        $pKey = is_object($platform) ? $platform->key : ($platform['key'] ?? '');
                                    @endphp
                                    @if ($pId)
                                        <option value="{{ $pId }}" @selected((int) old('platform_id', $tool->platform_id) === (int) $pId)>
                                            {{ $pLabel }} ({{ $pKey }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="label">Label</label>
                            <input id="label" name="label" type="text" class="form-control" value="{{ old('label', $tool->label) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="slug">Slug</label>
                            <input id="slug" type="text" class="form-control" value="{{ $tool->slug }}" readonly>
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="description" class="mb-0">Description (Rich Article &amp; SEO Guide)</label>
                                <button type="button" class="btn btn-sm btn-outline-success" id="btnGenerateDescription" onclick="generateDescriptionAi()">
                                    <i class="las la-magic mr-1"></i> Generate AI Description (600+ Words)
                                </button>
                            </div>
                            <input type="hidden" name="description" id="description" value="{{ old('description', $tool->description) }}">
                            <div id="quillEditor" style="min-height: 280px; background: #ffffff; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                                {!! old('description', $tool->description) !!}
                            </div>
                            <small class="form-text text-muted">A comprehensive, SEO-friendly article (headings, paragraphs, keyword density, and internal links) explaining this tool.</small>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="sort_order">Sort Order</label>
                                <input id="sort_order" name="sort_order" type="number" min="0" class="form-control" value="{{ old('sort_order', $tool->sort_order) }}">
                            </div>
                            <div class="form-group col-md-6 d-flex align-items-end">
                                <div class="custom-control custom-checkbox">
                                    <input type="hidden" name="is_active" value="0">
                                    <input id="is_active" name="is_active" type="checkbox" class="custom-control-input" value="1" @checked((bool) old('is_active', $tool->is_active))>
                                    <label class="custom-control-label" for="is_active">Active</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="feature_image">Feature Image</label>
                            <div class="featureImageCard">
                                <div class="featureImagePreview">
                                    <span class="featureImageBadge">Preview</span>
                                    @if ($tool->feature_image_path)
                                        <img
                                            id="featureImagePreview"
                                            src="{{ asset($tool->feature_image_path) }}"
                                            alt="{{ $tool->label }}"
                                        >
                                        <div id="featureImageFallback" class="featureImageFallback" style="display:none;">
                                            <div class="featureImageFallbackIcon"><i class="las la-image"></i></div>
                                            <div>Select an image to preview</div>
                                        </div>
                                    @else
                                        <img id="featureImagePreview" src="" alt="{{ $tool->label }}" style="display:none;">
                                        <div id="featureImageFallback" class="featureImageFallback">
                                            <div class="featureImageFallbackIcon"><i class="las la-image"></i></div>
                                            <div>Select an image to preview</div>
                                        </div>
                                    @endif
                                </div>

                                <div class="featureImageControls">
                                    <div class="custom-file">
                                        <input id="feature_image" name="feature_image" type="file" class="custom-file-input" accept="image/*">
                                        <label id="featureImageLabel" class="custom-file-label" for="feature_image">Choose image</label>
                                    </div>
                                    <small class="form-text text-muted">Used on the Image Style Prompt landing page cards.</small>

                                    <input type="hidden" name="remove_feature_image" value="0">
                                    <div class="custom-control custom-checkbox mt-2">
                                        <input id="remove_feature_image" name="remove_feature_image" type="checkbox" class="custom-control-input" value="1" @checked((bool) old('remove_feature_image', false)) @disabled(! $tool->feature_image_path)>
                                        <label class="custom-control-label" for="remove_feature_image">Remove current feature image</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="image_prompt">Image Prompt</label>
                            <textarea id="image_prompt" name="image_prompt" class="form-control" rows="6" placeholder="Describe the exact style transformation for OpenAI...">{{ old('image_prompt', $tool->image_prompt) }}</textarea>
                            <small class="form-text text-muted">For image tools, this prompt is combined with the user-uploaded image and sent to OpenAI when they click Generate.</small>
                        </div>

                        <div class="form-group">
                            <label for="button_link">Button Link</label>
                            <input id="button_link" name="button_link" type="text" class="form-control" value="{{ old('button_link', $tool->button_link) }}" placeholder="https://example.com or /contact">
                            <small class="form-text text-muted">Used by the frontend `Try This Prompt` button.</small>
                        </div>

                        <hr>

                        <h5 class="mb-3">Tool Page Content (Preview)</h5>

                        <div class="form-group">
                            <label for="page_title">Page Title</label>
                            <input id="page_title" name="page_title" type="text" class="form-control" value="{{ old('page_title', $tool->page_title) }}">
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="page_intro" class="mb-0">Intro Text</label>
                                <button type="button" id="generateIntroBtn" class="btn btn-sm btn-primary">
                                    <i class="las la-magic"></i> Generate Intro Text
                                </button>
                            </div>
                            <textarea id="page_intro" name="page_intro" class="form-control" rows="4">{{ old('page_intro', $tool->page_intro) }}</textarea>
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="page_how_heading" class="mb-0">How It Works Heading</label>
                                <button type="button" id="generateStepsBtn" class="btn btn-sm btn-primary">
                                    <i class="las la-magic"></i> Generate Steps
                                </button>
                            </div>
                            <input id="page_how_heading" name="page_how_heading" type="text" class="form-control" value="{{ old('page_how_heading', $tool->page_how_heading) }}">
                        </div>

                        @php($howSteps = old('page_how_steps', $tool->page_how_steps ?? []))
                        @php($howSteps = is_array($howSteps) ? $howSteps : [])
                        <div id="howSteps" data-next-index="{{ count($howSteps) }}">
                            @foreach ($howSteps as $i => $step)
                                <div class="border rounded p-3 mb-3 how-step" data-index="{{ $i }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-3">Step</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-how-step">Remove</button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Title</label>
                                                <input type="text" class="form-control" name="page_how_steps[{{ $i }}][title]" value="{{ $step['title'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Description</label>
                                                <textarea class="form-control" name="page_how_steps[{{ $i }}][description]" rows="3">{{ $step['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-outline-primary mb-4" id="addHowStep">Add Step</button>

                        <div class="form-group">
                            <label for="page_features_heading">Features Heading</label>
                            <input id="page_features_heading" name="page_features_heading" type="text" class="form-control" value="{{ old('page_features_heading', $tool->page_features_heading) }}">
                        </div>

                        @php($features = old('page_features', $tool->page_features ?? []))
                        @php($features = is_array($features) ? $features : [])
                        <div id="features" data-next-index="{{ count($features) }}">
                            @foreach ($features as $i => $feature)
                                <div class="border rounded p-3 mb-3 feature" data-index="{{ $i }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-3">Feature</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-feature">Remove</button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Title</label>
                                                <input type="text" class="form-control" name="page_features[{{ $i }}][title]" value="{{ $feature['title'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Description</label>
                                                <textarea class="form-control" name="page_features[{{ $i }}][description]" rows="3">{{ $feature['description'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-outline-primary mb-4" id="addFeature">Add Feature</button>

                        <div class="form-group">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label for="page_faq_heading" class="mb-0">FAQ Heading</label>
                                <button type="button" id="generateFaqsBtn" class="btn btn-sm btn-primary">
                                    <i class="las la-magic"></i> Generate FAQs
                                </button>
                            </div>
                            <input id="page_faq_heading" name="page_faq_heading" type="text" class="form-control" value="{{ old('page_faq_heading', $tool->page_faq_heading) }}">
                        </div>

                        @php($faqs = old('page_faqs', $tool->page_faqs ?? []))
                        @php($faqs = is_array($faqs) ? $faqs : [])
                        <div id="faqs" data-next-index="{{ count($faqs) }}">
                            @foreach ($faqs as $i => $faq)
                                <div class="border rounded p-3 mb-3 faq" data-index="{{ $i }}">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-3">FAQ</h6>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-faq">Remove</button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Question</label>
                                                <input type="text" class="form-control" name="page_faqs[{{ $i }}][question]" value="{{ $faq['question'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Answer</label>
                                                <input type="text" class="form-control" name="page_faqs[{{ $i }}][answer]" value="{{ $faq['answer'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-outline-primary mb-4" id="addFaq">Add FAQ</button>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 10px;">
                        <h5 class="mb-0">SEO Settings</h5>
                        <button type="button" id="generateSeoBtn" class="btn btn-sm btn-primary">
                            <i class="las la-magic"></i> Generate SEO
                        </button>
                    </div>

                    <div class="form-group">
                        <label for="seo_title">SEO Title</label>
                        <input id="seo_title" name="seo_title" form="toolEditForm" type="text" class="form-control" value="{{ old('seo_title', $tool->seo_title) }}">
                    </div>

                    <div class="form-group">
                        <label for="seo_description">SEO Description</label>
                        <textarea id="seo_description" name="seo_description" form="toolEditForm" class="form-control" rows="3">{{ old('seo_description', $tool->seo_description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="seo_keywords">SEO Keywords</label>
                        <textarea id="seo_keywords" name="seo_keywords" form="toolEditForm" class="form-control" rows="2">{{ old('seo_keywords', $tool->seo_keywords) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="seo_canonical_url">Canonical URL</label>
                        <input id="seo_canonical_url" name="seo_canonical_url" form="toolEditForm" type="text" class="form-control" value="{{ old('seo_canonical_url', $tool->seo_canonical_url) }}" placeholder="https://example.com/tool-slug">
                    </div>

                    <div class="form-group">
                        <label for="seo_robots">Robots</label>
                        <input id="seo_robots" name="seo_robots" form="toolEditForm" type="text" class="form-control" value="{{ old('seo_robots', $tool->seo_robots) }}" placeholder="index,follow">
                    </div>

                    <hr>

                    <div class="form-group">
                        <label for="og_title">Open Graph Title</label>
                        <input id="og_title" name="og_title" form="toolEditForm" type="text" class="form-control" value="{{ old('og_title', $tool->og_title) }}">
                    </div>

                    <div class="form-group">
                        <label for="og_description">Open Graph Description</label>
                        <textarea id="og_description" name="og_description" form="toolEditForm" class="form-control" rows="3">{{ old('og_description', $tool->og_description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="og_image_url">Open Graph Image URL</label>
                        <input id="og_image_url" name="og_image_url" form="toolEditForm" type="text" class="form-control" value="{{ old('og_image_url', $tool->og_image_url) }}" placeholder="https://example.com/og-image.jpg">
                    </div>

                    <hr>

                    <div class="form-group">
                        <label for="twitter_title">Twitter Title</label>
                        <input id="twitter_title" name="twitter_title" form="toolEditForm" type="text" class="form-control" value="{{ old('twitter_title', $tool->twitter_title) }}">
                    </div>

                    <div class="form-group">
                        <label for="twitter_description">Twitter Description</label>
                        <textarea id="twitter_description" name="twitter_description" form="toolEditForm" class="form-control" rows="3">{{ old('twitter_description', $tool->twitter_description) }}</textarea>
                    </div>

                    <div class="form-group mb-0">
                        <label for="twitter_image_url">Twitter Image URL</label>
                        <input id="twitter_image_url" name="twitter_image_url" form="toolEditForm" type="text" class="form-control" value="{{ old('twitter_image_url', $tool->twitter_image_url) }}" placeholder="https://example.com/twitter-image.jpg">
                    </div>
                </div>
            </div>

            <div class="iq-card">
                <div class="iq-card-body">
                    <h5 class="mb-3">Preview</h5>
                    <a class="btn btn-outline-primary w-100 mb-3" target="_blank" href="{{ route('tool.preview', ['toolSlug' => $tool->slug]) }}">Open Preview Page</a>
                    <a class="btn btn-outline-secondary w-100" target="_blank" href="{{ url('/'.$tool->slug) }}">Open Tool Page</a>
                </div>
            </div>
        </div>
    </div>

    <style>
        .featureImageCard {
            border: 1px dashed rgba(33, 37, 41, 0.25);
            border-radius: 14px;
            background: linear-gradient(180deg, rgba(248, 250, 252, 1) 0%, rgba(255, 255, 255, 1) 100%);
            padding: 14px;
        }

        .featureImagePreview {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid rgba(33, 37, 41, 0.12);
            height: 180px;
            background: radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.12) 0%, rgba(99, 102, 241, 0.10) 35%, rgba(236, 72, 153, 0.08) 70%, rgba(255, 255, 255, 1) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .featureImagePreview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .featureImageBadge {
            position: absolute;
            top: 10px;
            left: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 28px;
            padding: 0 10px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.75);
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            z-index: 2;
            backdrop-filter: blur(6px);
        }

        .featureImageFallback {
            text-align: center;
            color: rgba(15, 23, 42, 0.65);
            font-weight: 700;
        }

        .featureImageFallbackIcon {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(33, 37, 41, 0.12);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px auto;
            color: rgba(15, 23, 42, 0.65);
            font-size: 22px;
        }

        .featureImageControls {
            margin-top: 12px;
        }
    </style>

    <script>
        (function () {
            function createElementFromHtml(html) {
                var temp = document.createElement('div');
                temp.innerHTML = html.trim();
                return temp.firstElementChild;
            }

            function nextIndex(container) {
                var value = parseInt(container.dataset.nextIndex || '0', 10);
                if (Number.isNaN(value)) {
                    value = 0;
                }
                container.dataset.nextIndex = String(value + 1);
                return value;
            }

            function wireRemove(container, selector) {
                container.addEventListener('click', function (e) {
                    var btn = e.target && e.target.closest(selector);
                    if (!btn) {
                        return;
                    }
                    var card = btn.closest('.border');
                    if (card) {
                        card.remove();
                    }
                });
            }

            var howSteps = document.getElementById('howSteps');
            var features = document.getElementById('features');
            var faqs = document.getElementById('faqs');
            var featureInput = document.getElementById('feature_image');
            var featureLabel = document.getElementById('featureImageLabel');
            var featurePreview = document.getElementById('featureImagePreview');
            var featureFallback = document.getElementById('featureImageFallback');
            var removeFeature = document.getElementById('remove_feature_image');

            if (featureInput && featureLabel && featurePreview && featureFallback) {
                featureInput.addEventListener('change', function () {
                    var file = featureInput.files && featureInput.files[0] ? featureInput.files[0] : null;
                    if (!file) {
                        featureLabel.textContent = 'Choose image';
                        return;
                    }

                    featureLabel.textContent = file.name;

                    if (removeFeature) {
                        removeFeature.checked = false;
                    }

                    var reader = new FileReader();
                    reader.onload = function (e) {
                        featurePreview.src = e && e.target ? e.target.result : '';
                        featurePreview.style.display = 'block';
                        featureFallback.style.display = 'none';
                    };
                    reader.readAsDataURL(file);
                });
            }

            if (howSteps) {
                wireRemove(howSteps, '.remove-how-step');
                var addHowStep = document.getElementById('addHowStep');
                if (addHowStep) {
                    addHowStep.addEventListener('click', function () {
                        var i = nextIndex(howSteps);
                        var el = createElementFromHtml(
                            '<div class="border rounded p-3 mb-3 how-step" data-index="' + i + '">' +
                                '<div class="d-flex justify-content-between align-items-center">' +
                                    '<h6 class="mb-3">Step</h6>' +
                                    '<button type="button" class="btn btn-sm btn-outline-danger remove-how-step">Remove</button>' +
                                '</div>' +
                                '<div class="row">' +
                                    '<div class="col-md-6">' +
                                        '<div class="form-group">' +
                                            '<label>Title</label>' +
                                            '<input type="text" class="form-control" name="page_how_steps[' + i + '][title]" value="">' +
                                        '</div>' +
                                    '</div>' +
                                    '<div class="col-md-6">' +
                                        '<div class="form-group">' +
                                            '<label>Description</label>' +
                                            '<textarea class="form-control" name="page_how_steps[' + i + '][description]" rows="3"></textarea>' +
                                        '</div>' +
                                    '</div>' +
                                '</div>' +
                            '</div>',
                        );
                        howSteps.appendChild(el);
                    });
                }
            }

            if (features) {
                wireRemove(features, '.remove-feature');
                var addFeature = document.getElementById('addFeature');
                if (addFeature) {
                    addFeature.addEventListener('click', function () {
                        var i = nextIndex(features);
                        var el = createElementFromHtml(
                            '<div class="border rounded p-3 mb-3 feature" data-index="' + i + '">' +
                                '<div class="d-flex justify-content-between align-items-center">' +
                                    '<h6 class="mb-3">Feature</h6>' +
                                    '<button type="button" class="btn btn-sm btn-outline-danger remove-feature">Remove</button>' +
                                '</div>' +
                                '<div class="row">' +
                                    '<div class="col-md-6">' +
                                        '<div class="form-group">' +
                                            '<label>Title</label>' +
                                            '<input type="text" class="form-control" name="page_features[' + i + '][title]" value="">' +
                                        '</div>' +
                                    '</div>' +
                                    '<div class="col-md-6">' +
                                        '<div class="form-group">' +
                                            '<label>Description</label>' +
                                            '<textarea class="form-control" name="page_features[' + i + '][description]" rows="3"></textarea>' +
                                        '</div>' +
                                    '</div>' +
                                '</div>' +
                            '</div>',
                        );
                        features.appendChild(el);
                    });
                }
            }

            if (faqs) {
                wireRemove(faqs, '.remove-faq');
                var addFaq = document.getElementById('addFaq');
                if (addFaq) {
                    addFaq.addEventListener('click', function () {
                        var i = nextIndex(faqs);
                        var el = createElementFromHtml(
                            '<div class="border rounded p-3 mb-3 faq" data-index="' + i + '">' +
                                '<div class="d-flex justify-content-between align-items-center">' +
                                    '<h6 class="mb-3">FAQ</h6>' +
                                    '<button type="button" class="btn btn-sm btn-outline-danger remove-faq">Remove</button>' +
                                '</div>' +
                                '<div class="row">' +
                                    '<div class="col-md-6">' +
                                        '<div class="form-group">' +
                                            '<label>Question</label>' +
                                            '<input type="text" class="form-control" name="page_faqs[' + i + '][question]" value="">' +
                                        '</div>' +
                                    '</div>' +
                                    '<div class="col-md-6">' +
                                        '<div class="form-group">' +
                                            '<label>Answer</label>' +
                                            '<input type="text" class="form-control" name="page_faqs[' + i + '][answer]" value="">' +
                                        '</div>' +
                                    '</div>' +
                                '</div>' +
                            '</div>',
                        );
                        faqs.appendChild(el);
                    });
                }
            }

            var generateSeoBtn = document.getElementById('generateSeoBtn');
            if (generateSeoBtn) {
                generateSeoBtn.addEventListener('click', function () {
                    var labelInput = document.getElementById('label');
                    var descInput = document.getElementById('description');
                    
                    var label = labelInput ? labelInput.value.trim() : '';
                    var description = descInput ? descInput.value.trim() : '';
                    
                    if (!label) {
                        alert('Please fill in the Tool Label first before generating SEO.');
                        return;
                    }
                    
                    // Disable button and show spinner
                    var originalHtml = generateSeoBtn.innerHTML;
                    generateSeoBtn.disabled = true;
                    generateSeoBtn.innerHTML = '<i class="las la-spinner la-spin"></i> Generating...';
                    
                    // Retrieve CSRF token from page
                    var csrfToken = document.querySelector('input[name="_token"]');
                    var tokenVal = csrfToken ? csrfToken.value : '';
                    
                    fetch('{{ route("admin.tools.generate-seo") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': tokenVal,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            label: label,
                            description: description
                        })
                    })
                    .then(function (res) {
                        return res.json();
                    })
                    .then(function (data) {
                        generateSeoBtn.disabled = false;
                        generateSeoBtn.innerHTML = originalHtml;
                        
                        if (data.ok && data.result) {
                            var seoTitle = document.getElementById('seo_title');
                            var seoDesc = document.getElementById('seo_description');
                            var seoKeywords = document.getElementById('seo_keywords');
                            var ogTitle = document.getElementById('og_title');
                            var ogDesc = document.getElementById('og_description');
                            var twitterTitle = document.getElementById('twitter_title');
                            var twitterDesc = document.getElementById('twitter_description');
                            
                            if (seoTitle) seoTitle.value = data.result.seo_title || '';
                            if (seoDesc) seoDesc.value = data.result.seo_description || '';
                            if (seoKeywords) seoKeywords.value = data.result.seo_keywords || '';
                            if (ogTitle) ogTitle.value = data.result.og_title || '';
                            if (ogDesc) ogDesc.value = data.result.og_description || '';
                            if (twitterTitle) twitterTitle.value = data.result.twitter_title || '';
                            if (twitterDesc) twitterDesc.value = data.result.twitter_description || '';
                            
                            alert('SEO elements successfully generated and pre-filled!');
                        } else {
                            var msg = data.message || 'Unknown error occurred.';
                            if (data.error === 'missing_openai_key') {
                                msg = 'OpenAI API key is missing. Please configure OPENAI_API_KEY in the .env file.';
                            }
                            alert('Error: ' + msg);
                        }
                    })
                    .catch(function (err) {
                        console.error('SEO generation error:', err);
                        generateSeoBtn.disabled = false;
                        generateSeoBtn.innerHTML = originalHtml;
                        alert('A connection error occurred. Please verify your internet and server status.');
                    });
                });
            }

            var generateIntroBtn = document.getElementById('generateIntroBtn');
            if (generateIntroBtn) {
                generateIntroBtn.addEventListener('click', function () {
                    var labelInput = document.getElementById('label');
                    var descInput = document.getElementById('description');
                    var label = labelInput ? labelInput.value.trim() : '';
                    var description = descInput ? descInput.value.trim() : '';

                    if (!label) {
                        alert('Please fill in the Tool Label first before generating Intro Text.');
                        return;
                    }

                    var originalHtml = generateIntroBtn.innerHTML;
                    generateIntroBtn.disabled = true;
                    generateIntroBtn.innerHTML = '<i class="las la-spinner la-spin"></i> Generating...';

                    var csrfToken = document.querySelector('input[name="_token"]');
                    var tokenVal = csrfToken ? csrfToken.value : '';

                    fetch('{{ route("admin.tools.generate-intro") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': tokenVal,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            label: label,
                            description: description,
                            tool_id: {{ $tool->id ?? 'null' }}
                        })
                    })
                    .then(function (res) {
                        return res.json();
                    })
                    .then(function (data) {
                        generateIntroBtn.disabled = false;
                        generateIntroBtn.innerHTML = originalHtml;

                        if (data.ok && data.intro) {
                            var introTextarea = document.getElementById('page_intro');
                            if (introTextarea) {
                                introTextarea.value = data.intro;
                            }
                            alert('Intro text successfully generated and inserted!');
                        } else {
                            var msg = data.message || 'Unknown error occurred.';
                            if (data.error === 'missing_openai_key') {
                                msg = 'OpenAI API key is missing. Please configure OPENAI_API_KEY in the .env file.';
                            }
                            alert('Error: ' + msg);
                        }
                    })
                    .catch(function (err) {
                        console.error('Intro generation error:', err);
                        generateIntroBtn.disabled = false;
                        generateIntroBtn.innerHTML = originalHtml;
                        alert('A connection error occurred. Please verify your internet and server status.');
                    });
                });
            }

            var generateStepsBtn = document.getElementById('generateStepsBtn');
            if (generateStepsBtn) {
                generateStepsBtn.addEventListener('click', function () {
                    var labelInput = document.getElementById('label');
                    var descInput = document.getElementById('description');
                    
                    var label = labelInput ? labelInput.value.trim() : '';
                    var description = descInput ? descInput.value.trim() : '';
                    
                    if (!label) {
                        alert('Please fill in the Tool Label first before generating steps.');
                        return;
                    }
                    
                    var originalHtml = generateStepsBtn.innerHTML;
                    generateStepsBtn.disabled = true;
                    generateStepsBtn.innerHTML = '<i class="las la-spinner la-spin"></i> Generating...';
                    
                    var csrfToken = document.querySelector('input[name="_token"]');
                    var tokenVal = csrfToken ? csrfToken.value : '';
                    
                    fetch('{{ route("admin.tools.generate-how-steps") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': tokenVal,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            label: label,
                            description: description
                        })
                    })
                    .then(function (res) {
                        return res.json();
                    })
                    .then(function (data) {
                        generateStepsBtn.disabled = false;
                        generateStepsBtn.innerHTML = originalHtml;
                        
                        if (data.ok && data.steps) {
                            // Clear existing steps
                            howSteps.innerHTML = '';
                            
                            // Add new steps
                            data.steps.forEach(function (step, index) {
                                var el = createElementFromHtml(
                                    '<div class="border rounded p-3 mb-3 how-step" data-index="' + index + '">' +
                                        '<div class="d-flex justify-content-between align-items-center">' +
                                            '<h6 class="mb-3">Step ' + (index + 1) + '</h6>' +
                                            '<button type="button" class="btn btn-sm btn-outline-danger remove-how-step">Remove</button>' +
                                        '</div>' +
                                        '<div class="row">' +
                                            '<div class="col-md-6">' +
                                                '<div class="form-group">' +
                                                    '<label>Title</label>' +
                                                    '<input type="text" class="form-control" name="page_how_steps[' + index + '][title]" value="' + (step.title || '') + '">' +
                                                '</div>' +
                                            '</div>' +
                                            '<div class="col-md-6">' +
                                                '<div class="form-group">' +
                                                    '<label>Description</label>' +
                                                    '<textarea class="form-control" name="page_how_steps[' + index + '][description]" rows="3">' + (step.description || '') + '</textarea>' +
                                                '</div>' +
                                            '</div>' +
                                        '</div>' +
                                    '</div>'
                                );
                                howSteps.appendChild(el);
                            });
                            
                            // Re-wire remove events
                            wireRemove(howSteps, '.remove-how-step');
                            howSteps.setAttribute('data-next-index', data.steps.length);
                            
                            // Pre-fill heading if empty
                            var headingInput = document.getElementById('page_how_heading');
                            if (headingInput && !headingInput.value.trim()) {
                                headingInput.value = 'How to Use ' + label;
                            }
                            
                            alert('3 How-It-Works steps successfully generated and pre-filled!');
                        } else {
                            var msg = data.message || 'Unknown error occurred.';
                            alert('Error: ' + msg);
                        }
                    })
                    .catch(function (err) {
                        console.error('Steps generation error:', err);
                        generateStepsBtn.disabled = false;
                        generateStepsBtn.innerHTML = originalHtml;
                        alert('A connection error occurred. Please verify your internet and server status.');
                    });
                });
            }

            var generateFaqsBtn = document.getElementById('generateFaqsBtn');
            if (generateFaqsBtn) {
                generateFaqsBtn.addEventListener('click', function () {
                    var labelInput = document.getElementById('label');
                    var descInput = document.getElementById('description');
                    
                    var label = labelInput ? labelInput.value.trim() : '';
                    var description = descInput ? descInput.value.trim() : '';
                    
                    if (!label) {
                        alert('Please fill in the Tool Label first before generating FAQs.');
                        return;
                    }
                    
                    var originalHtml = generateFaqsBtn.innerHTML;
                    generateFaqsBtn.disabled = true;
                    generateFaqsBtn.innerHTML = '<i class="las la-spinner la-spin"></i> Generating...';
                    
                    var csrfToken = document.querySelector('input[name="_token"]');
                    var tokenVal = csrfToken ? csrfToken.value : '';
                    
                    fetch('{{ route("admin.tools.generate-faqs") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': tokenVal,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            label: label,
                            description: description
                        })
                    })
                    .then(function (res) {
                        return res.json();
                    })
                    .then(function (data) {
                        generateFaqsBtn.disabled = false;
                        generateFaqsBtn.innerHTML = originalHtml;
                        
                        if (data.ok && data.faqs) {
                            // Clear existing FAQs
                            faqs.innerHTML = '';
                            
                            // Add new FAQs
                            data.faqs.forEach(function (faq, index) {
                                var el = createElementFromHtml(
                                    '<div class="border rounded p-3 mb-3 faq" data-index="' + index + '">' +
                                        '<div class="d-flex justify-content-between align-items-center">' +
                                            '<h6 class="mb-3">FAQ ' + (index + 1) + '</h6>' +
                                            '<button type="button" class="btn btn-sm btn-outline-danger remove-faq">Remove</button>' +
                                        '</div>' +
                                        '<div class="row">' +
                                            '<div class="col-md-6">' +
                                                '<div class="form-group">' +
                                                    '<label>Question</label>' +
                                                    '<input type="text" class="form-control" name="page_faqs[' + index + '][question]" value="' + (faq.question || '') + '">' +
                                                '</div>' +
                                            '</div>' +
                                            '<div class="col-md-6">' +
                                                '<div class="form-group">' +
                                                    '<label>Answer</label>' +
                                                    '<input type="text" class="form-control" name="page_faqs[' + index + '][answer]" value="' + (faq.answer || '') + '">' +
                                                '</div>' +
                                            '</div>' +
                                        '</div>' +
                                    '</div>'
                                );
                                faqs.appendChild(el);
                            });
                            
                            // Re-wire remove events
                            wireRemove(faqs, '.remove-faq');
                            faqs.setAttribute('data-next-index', data.faqs.length);
                            
                            // Pre-fill heading if empty
                            var headingInput = document.getElementById('page_faq_heading');
                            if (headingInput && !headingInput.value.trim()) {
                                headingInput.value = label + ' FAQs';
                            }
                            
                            alert('5 FAQs successfully generated and pre-filled!');
                        } else {
                            var msg = data.message || 'Unknown error occurred.';
                            alert('Error: ' + msg);
                        }
                    })
                    .catch(function (err) {
                        console.error('FAQs generation error:', err);
                        generateFaqsBtn.disabled = false;
                        generateFaqsBtn.innerHTML = originalHtml;
                        alert('A connection error occurred. Please verify your internet and server status.');
                    });
                });
            }
        })();

        // Quill JS Setup for Description Box
        var quill = new Quill('#quillEditor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [1, 2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'color': [] }, { 'background': [] }],
                    ['link', 'blockquote', 'code-block'],
                    ['clean']
                ]
            },
            placeholder: 'Write or generate comprehensive SEO description, headings, paragraphs, and guides...'
        });

        // Sync Quill HTML with hidden input before form submit
        var toolEditForm = document.getElementById('toolEditForm');
        if (toolEditForm) {
            toolEditForm.addEventListener('submit', function () {
                var descriptionInput = document.getElementById('description');
                if (descriptionInput) {
                    var html = quill.root.innerHTML;
                    if (quill.getText().trim().length === 0) {
                        descriptionInput.value = '';
                    } else {
                        descriptionInput.value = html;
                    }
                }
            });
        }

        function generateDescriptionAi() {
            var labelInput = document.getElementById('label');
            var label = labelInput ? labelInput.value.trim() : '';
            if (!label) {
                alert('Please enter a tool label before generating content.');
                return;
            }

            var btn = document.getElementById('btnGenerateDescription');
            var originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="las la-spinner fa-spin mr-1"></i> Generating (600+ words)...';

            fetch('{{ route("admin.tools.generate-description") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    tool_id: '{{ $tool->id }}',
                    label: label
                })
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                if (data.ok && data.html) {
                    quill.root.innerHTML = data.html;
                    var descriptionInput = document.getElementById('description');
                    if (descriptionInput) {
                        descriptionInput.value = data.html;
                    }
                    alert('SEO description article (600+ words with internal links & headings) generated successfully!');
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate content.'));
                }
            })
            .catch(function (err) {
                console.error('AI Description error:', err);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                alert('Connection error occurred while generating AI description.');
            });
        }
    </script>
@endsection
