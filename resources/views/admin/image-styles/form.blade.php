@extends('admin.layout', ['title' => $pageTitle, 'pageHeading' => $pageHeading])

@section('content')
    @php($howSteps = old('page_how_steps', $tool->page_how_steps ?? []))
    @php($howSteps = is_array($howSteps) ? $howSteps : [])
    @php($features = old('page_features', $tool->page_features ?? []))
    @php($features = is_array($features) ? $features : [])
    @php($faqs = old('page_faqs', $tool->page_faqs ?? []))
    @php($faqs = is_array($faqs) ? $faqs : [])

    <div class="row">
        <div class="col-lg-8">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-3">
                            <h4 class="mb-1">{{ $pageHeading }}</h4>
                            <p class="text-muted mb-0">Admin can create fully dynamic image style prompts like `king-and-throne` from here.</p>
                        </div>
                        <a href="{{ route('admin.image-styles.index') }}" class="btn btn-outline-secondary mb-3">Back</a>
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

                    @if ($imageStyleCategories->isEmpty())
                        <div class="alert alert-warning" role="alert">
                            Add at least one image style category before saving a prompt.
                            <a href="{{ route('admin.image-style-categories.create') }}" class="alert-link">Create category</a>
                        </div>
                    @endif

                    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
                        @csrf
                        @if ($formMethod !== 'POST')
                            @method($formMethod)
                        @endif

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="label">Tool Name</label>
                                <input id="label" name="label" type="text" class="form-control" value="{{ old('label', $tool->label) }}" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="slug">Slug</label>
                                <input id="slug" name="slug" type="text" class="form-control" value="{{ old('slug', $tool->slug) }}" placeholder="king-and-throne" required>
                                <small class="form-text text-muted">Use lowercase letters, numbers, and hyphens only.</small>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Short Description</label>
                            <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $tool->description) }}</textarea>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header">
                                <button
                                    class="btn btn-link p-0"
                                    type="button"
                                    data-toggle="collapse"
                                    data-target="#imageStyleSeoCollapse"
                                    aria-expanded="false"
                                    aria-controls="imageStyleSeoCollapse"
                                >
                                    SEO Settings
                                </button>
                            </div>
                            <div id="imageStyleSeoCollapse" class="collapse">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="seo_title">SEO Title</label>
                                        <input id="seo_title" name="seo_title" type="text" class="form-control" value="{{ old('seo_title', $tool->seo_title) }}">
                                    </div>

                                    <div class="form-group">
                                        <label for="seo_description">SEO Description</label>
                                        <textarea id="seo_description" name="seo_description" class="form-control" rows="3">{{ old('seo_description', $tool->seo_description) }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="seo_keywords">SEO Keywords</label>
                                        <textarea id="seo_keywords" name="seo_keywords" class="form-control" rows="2">{{ old('seo_keywords', $tool->seo_keywords) }}</textarea>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="seo_canonical_url">Canonical URL</label>
                                            <input id="seo_canonical_url" name="seo_canonical_url" type="text" class="form-control" value="{{ old('seo_canonical_url', $tool->seo_canonical_url) }}" placeholder="https://example.com/tool-slug">
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="seo_robots">Robots</label>
                                            <input id="seo_robots" name="seo_robots" type="text" class="form-control" value="{{ old('seo_robots', $tool->seo_robots) }}" placeholder="index,follow">
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="og_title">Open Graph Title</label>
                                        <input id="og_title" name="og_title" type="text" class="form-control" value="{{ old('og_title', $tool->og_title) }}">
                                    </div>

                                    <div class="form-group">
                                        <label for="og_description">Open Graph Description</label>
                                        <textarea id="og_description" name="og_description" class="form-control" rows="3">{{ old('og_description', $tool->og_description) }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="og_image_url">Open Graph Image URL</label>
                                        <input id="og_image_url" name="og_image_url" type="text" class="form-control" value="{{ old('og_image_url', $tool->og_image_url) }}" placeholder="https://example.com/og-image.jpg">
                                    </div>

                                    <div class="form-group">
                                        <label for="twitter_title">Twitter Title</label>
                                        <input id="twitter_title" name="twitter_title" type="text" class="form-control" value="{{ old('twitter_title', $tool->twitter_title) }}">
                                    </div>

                                    <div class="form-group">
                                        <label for="twitter_description">Twitter Description</label>
                                        <textarea id="twitter_description" name="twitter_description" class="form-control" rows="3">{{ old('twitter_description', $tool->twitter_description) }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="twitter_image_url">Twitter Image URL</label>
                                        <input id="twitter_image_url" name="twitter_image_url" type="text" class="form-control" value="{{ old('twitter_image_url', $tool->twitter_image_url) }}" placeholder="https://example.com/twitter-image.jpg">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="image_style_category_id">Image Style Category</label>
                            <select id="image_style_category_id" name="image_style_category_id" class="form-control" required>
                                <option value="">Select a category</option>
                                @foreach ($imageStyleCategories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('image_style_category_id', $tool->image_style_category_id) === (int) $category->id)>
                                        {{ $category->tool_name }} - {{ $category->tool_url }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-text text-muted">This selected tool URL is used for the frontend `Try This Prompt` button.</small>
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="sort_order">Sort Order</label>
                                <input id="sort_order" name="sort_order" type="number" min="0" class="form-control" value="{{ old('sort_order', $tool->sort_order ?? 0) }}">
                            </div>
                            <div class="form-group col-md-6 d-flex align-items-end">
                                <div class="custom-control custom-checkbox">
                                    <input type="hidden" name="is_active" value="0">
                                    <input id="is_active" name="is_active" type="checkbox" class="custom-control-input" value="1" @checked((bool) old('is_active', $tool->is_active ?? true))>
                                    <label class="custom-control-label" for="is_active">Active</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="feature_image">Feature Image</label>
                            <input id="feature_image" name="feature_image" type="file" class="form-control" accept="image/*">
                            <small class="form-text text-muted">Used on the `/images` landing page and at the top of the tool page.</small>
                        </div>

                        <div class="form-group">
                            <label for="image_prompt">Image Prompt</label>
                            <textarea id="image_prompt" name="image_prompt" class="form-control" rows="7" placeholder="Describe the exact style transformation for OpenAI...">{{ old('image_prompt', $tool->image_prompt) }}</textarea>
                            <small class="form-text text-muted">This prompt is combined with the uploaded user image and sent to OpenAI.</small>
                        </div>

                        @if ($tool->feature_image_path)
                            <div class="form-group">
                                <div class="mb-2">
                                    <img
                                        src="{{ asset('public/' . $tool->feature_image_path) }}"
                                        alt="{{ $tool->label }}"
                                        style="max-width: 100%; max-height: 240px; border-radius: 12px; border: 1px solid #e5e7eb;"
                                    >
                                </div>
                                <div class="custom-control custom-checkbox">
                                    <input type="hidden" name="remove_feature_image" value="0">
                                    <input id="remove_feature_image" name="remove_feature_image" type="checkbox" class="custom-control-input" value="1" @checked((bool) old('remove_feature_image', false))>
                                    <label class="custom-control-label" for="remove_feature_image">Remove current feature image</label>
                                </div>
                            </div>
                        @else
                            <input type="hidden" name="remove_feature_image" value="0">
                        @endif

                        <hr>

                        <h5 class="mb-3">Tool Page Content</h5>

                        <div class="form-group">
                            <label for="page_title">Page Title</label>
                            <input id="page_title" name="page_title" type="text" class="form-control" value="{{ old('page_title', $tool->page_title) }}">
                        </div>

                        <div class="form-group">
                            <label for="page_intro">Intro Text</label>
                            <textarea id="page_intro" name="page_intro" class="form-control" rows="4">{{ old('page_intro', $tool->page_intro) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="page_how_heading">How It Works Heading</label>
                            <input id="page_how_heading" name="page_how_heading" type="text" class="form-control" value="{{ old('page_how_heading', $tool->page_how_heading) }}">
                        </div>

                        <div id="howSteps" data-next-index="{{ count($howSteps) }}">
                            @foreach ($howSteps as $i => $step)
                                <div class="border rounded p-3 mb-3 how-step">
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

                        <div id="features" data-next-index="{{ count($features) }}">
                            @foreach ($features as $i => $feature)
                                <div class="border rounded p-3 mb-3 feature">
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
                            <label for="page_faq_heading">FAQ Heading</label>
                            <input id="page_faq_heading" name="page_faq_heading" type="text" class="form-control" value="{{ old('page_faq_heading', $tool->page_faq_heading) }}">
                        </div>

                        <div id="faqs" data-next-index="{{ count($faqs) }}">
                            @foreach ($faqs as $i => $faq)
                                <div class="border rounded p-3 mb-3 faq">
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
                                                <textarea class="form-control" name="page_faqs[{{ $i }}][answer]" rows="3">{{ $faq['answer'] ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="btn btn-outline-primary mb-4" id="addFaq">Add FAQ</button>

                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="iq-card">
                <div class="iq-card-body">
                    <h5 class="mb-3">Quick Links</h5>
                    @if ($tool->exists && $tool->slug)
                        <a class="btn btn-outline-primary w-100 mb-3" target="_blank" href="{{ route('tool.preview', ['toolSlug' => $tool->slug]) }}">Open Preview Page</a>
                        <a class="btn btn-outline-secondary w-100 mb-3" target="_blank" href="{{ url('/'.$tool->slug) }}">Open Tool Page</a>
                        <form method="POST" action="{{ route('admin.image-styles.destroy', $tool) }}" onsubmit="return confirm('Delete this image style prompt?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">Delete Tool</button>
                        </form>
                    @else
                        <div class="text-muted">Save the tool first to open preview and public page links.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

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

            var labelInput = document.getElementById('label');
            var slugInput = document.getElementById('slug');
            var slugManuallyEdited = Boolean(slugInput && slugInput.value);

            if (slugInput) {
                slugInput.addEventListener('input', function () {
                    slugManuallyEdited = this.value.trim() !== '';
                });
            }

            if (labelInput && slugInput) {
                labelInput.addEventListener('input', function () {
                    if (slugManuallyEdited) {
                        return;
                    }

                    slugInput.value = String(this.value || '')
                        .toLowerCase()
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-+|-+$/g, '')
                        .replace(/-{2,}/g, '-');
                });
            }

            var howSteps = document.getElementById('howSteps');
            var features = document.getElementById('features');
            var faqs = document.getElementById('faqs');

            if (howSteps) {
                wireRemove(howSteps, '.remove-how-step');
                document.getElementById('addHowStep').addEventListener('click', function () {
                    var i = nextIndex(howSteps);
                    howSteps.appendChild(createElementFromHtml(
                        '<div class="border rounded p-3 mb-3 how-step">' +
                            '<div class="d-flex justify-content-between align-items-center">' +
                                '<h6 class="mb-3">Step</h6>' +
                                '<button type="button" class="btn btn-sm btn-outline-danger remove-how-step">Remove</button>' +
                            '</div>' +
                            '<div class="row">' +
                                '<div class="col-md-6"><div class="form-group"><label>Title</label><input type="text" class="form-control" name="page_how_steps[' + i + '][title]"></div></div>' +
                                '<div class="col-md-6"><div class="form-group"><label>Description</label><textarea class="form-control" name="page_how_steps[' + i + '][description]" rows="3"></textarea></div></div>' +
                            '</div>' +
                        '</div>'
                    ));
                });
            }

            if (features) {
                wireRemove(features, '.remove-feature');
                document.getElementById('addFeature').addEventListener('click', function () {
                    var i = nextIndex(features);
                    features.appendChild(createElementFromHtml(
                        '<div class="border rounded p-3 mb-3 feature">' +
                            '<div class="d-flex justify-content-between align-items-center">' +
                                '<h6 class="mb-3">Feature</h6>' +
                                '<button type="button" class="btn btn-sm btn-outline-danger remove-feature">Remove</button>' +
                            '</div>' +
                            '<div class="row">' +
                                '<div class="col-md-6"><div class="form-group"><label>Title</label><input type="text" class="form-control" name="page_features[' + i + '][title]"></div></div>' +
                                '<div class="col-md-6"><div class="form-group"><label>Description</label><textarea class="form-control" name="page_features[' + i + '][description]" rows="3"></textarea></div></div>' +
                            '</div>' +
                        '</div>'
                    ));
                });
            }

            if (faqs) {
                wireRemove(faqs, '.remove-faq');
                document.getElementById('addFaq').addEventListener('click', function () {
                    var i = nextIndex(faqs);
                    faqs.appendChild(createElementFromHtml(
                        '<div class="border rounded p-3 mb-3 faq">' +
                            '<div class="d-flex justify-content-between align-items-center">' +
                                '<h6 class="mb-3">FAQ</h6>' +
                                '<button type="button" class="btn btn-sm btn-outline-danger remove-faq">Remove</button>' +
                            '</div>' +
                            '<div class="row">' +
                                '<div class="col-md-6"><div class="form-group"><label>Question</label><input type="text" class="form-control" name="page_faqs[' + i + '][question]"></div></div>' +
                                '<div class="col-md-6"><div class="form-group"><label>Answer</label><textarea class="form-control" name="page_faqs[' + i + '][answer]" rows="3"></textarea></div></div>' +
                            '</div>' +
                        '</div>'
                    ));
                });
            }
        })();
    </script>
@endsection
