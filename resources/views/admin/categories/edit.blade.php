@extends('admin.layout', ['title' => 'Edit Tool Category', 'pageHeading' => 'Edit Tool Category'])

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
            min-height: 280px;
        }
    </style>
@endpush

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <h4 class="mb-3">Edit Category: {{ $category->label }}</h4>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary mb-3">Back to Categories</a>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (isset($errors) && $errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form id="categoryEditForm" method="POST" action="{{ route('admin.categories.update', $category) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="label">Category Name</label>
                            <input id="label" name="label" type="text" class="form-control" value="{{ old('label', $category->label) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="key">Slug / URL Key</label>
                            <input id="key" type="text" class="form-control" value="{{ $category->key }}" readonly>
                            <small class="form-text text-muted">URL: <code>{{ url('/' . $category->key) }}</code></small>
                        </div>

                        <div class="form-group">
                            <label for="description">Short Description (Fallback)</label>
                            <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
                            <small class="form-text text-muted">Summary description used across category lists, cards, and metadata fallbacks.</small>
                        </div>

                        <hr>

                        <h5 class="mb-3">Category Page Content</h5>

                        <div class="form-group">
                            <label for="page_title">Page Title (H1 Heading)</label>
                            <input id="page_title" name="page_title" type="text" class="form-control" value="{{ old('page_title', $category->page_title) }}" placeholder="e.g. Online PDF Tools &amp; Converters">
                        </div>

                        <div class="form-group">
                            <label for="page_intro">Intro Paragraph (Under H1)</label>
                            <textarea id="page_intro" name="page_intro" class="form-control" rows="3" placeholder="Brief 2-3 sentence overview displayed directly under the page title.">{{ old('page_intro', $category->page_intro) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="intro_content" class="mb-1 font-weight-bold">Top Intro Section (Above Tools Grid - 400–600 Words)</label>
                            <small class="form-text text-muted mb-2">Engaging introductory content displayed prominently <strong>above the tools listing</strong> on the category hub page to boost SEO, explain key benefits, use cases, and tips.</small>
                            <input type="hidden" name="intro_content" id="intro_content" value="{{ old('intro_content', $category->intro_content) }}">
                            <div id="quillIntroEditor" style="min-height: 240px; background: #ffffff; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                                {!! old('intro_content', $category->intro_content) !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="rich_content" class="mb-0 font-weight-bold">Bottom Rich SEO Guide &amp; Technical Overview (600+ Words)</label>
                                <button type="button" class="btn btn-sm btn-outline-success" id="btnGenerateContent" onclick="generateCategoryContentAi()">
                                    <i class="las la-magic mr-1"></i> Generate AI Rich Guide
                                </button>
                            </div>
                            <input type="hidden" name="rich_content" id="rich_content" value="{{ old('rich_content', $category->rich_content) }}">
                            <div id="quillEditor" style="min-height: 280px; background: #ffffff; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                                {!! old('rich_content', $category->rich_content) !!}
                            </div>
                            <small class="form-text text-muted">A long-form, comprehensive guide and technical overview with headings, key features, and internal tool links displayed at the bottom of the page.</small>
                        </div>

                        <div class="form-group">
                            <label for="faq_content" class="mb-1 font-weight-bold">Frequently Asked Questions (FAQ Section)</label>
                            <small class="form-text text-muted mb-2">Rich HTML containing 5–7 questions and answers displayed below the tool listing and guide.</small>
                            <input type="hidden" name="faq_content" id="faq_content" value="{{ old('faq_content', $category->faq_content) }}">
                            <div id="quillFaqEditor" style="min-height: 240px; background: #ffffff; border-bottom-left-radius: 8px; border-bottom-right-radius: 8px;">
                                {!! old('faq_content', $category->faq_content) !!}
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="sort_order">Sort Order</label>
                            <input id="sort_order" name="sort_order" type="number" min="0" class="form-control" value="{{ old('sort_order', $category->sort_order) }}">
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-4">Save Category</button>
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
                        <button type="button" id="generateCategorySeoBtn" class="btn btn-sm btn-primary">
                            <i class="las la-magic mr-1"></i> Generate SEO
                        </button>
                    </div>

                    <div class="form-group">
                        <label for="seo_title">SEO Title</label>
                        <input id="seo_title" name="seo_title" form="categoryEditForm" type="text" class="form-control" value="{{ old('seo_title', $category->seo_title) }}" placeholder="e.g. PDF Tools - Free Online PDF Converters">
                    </div>

                    <div class="form-group">
                        <label for="seo_description">SEO Description</label>
                        <textarea id="seo_description" name="seo_description" form="categoryEditForm" class="form-control" rows="3" placeholder="High CTR 140-160 characters summary with call to action.">{{ old('seo_description', $category->seo_description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="seo_keywords">SEO Keywords</label>
                        <textarea id="seo_keywords" name="seo_keywords" form="categoryEditForm" class="form-control" rows="2" placeholder="comma, separated, keywords">{{ old('seo_keywords', $category->seo_keywords) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="seo_canonical_url">Canonical URL</label>
                        <input id="seo_canonical_url" name="seo_canonical_url" form="categoryEditForm" type="text" class="form-control" value="{{ old('seo_canonical_url', $category->seo_canonical_url) }}" placeholder="{{ url('/' . $category->key) }}">
                    </div>

                    <div class="form-group">
                        <label for="seo_robots">Robots</label>
                        <input id="seo_robots" name="seo_robots" form="categoryEditForm" type="text" class="form-control" value="{{ old('seo_robots', $category->seo_robots) }}" placeholder="index,follow">
                    </div>

                    <hr>

                    <div class="form-group">
                        <label for="og_title">Open Graph Title</label>
                        <input id="og_title" name="og_title" form="categoryEditForm" type="text" class="form-control" value="{{ old('og_title', $category->og_title) }}">
                    </div>

                    <div class="form-group">
                        <label for="og_description">Open Graph Description</label>
                        <textarea id="og_description" name="og_description" form="categoryEditForm" class="form-control" rows="3">{{ old('og_description', $category->og_description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="og_image_url">Open Graph Image URL</label>
                        <input id="og_image_url" name="og_image_url" form="categoryEditForm" type="text" class="form-control" value="{{ old('og_image_url', $category->og_image_url) }}" placeholder="https://example.com/og-image.jpg">
                    </div>

                    <hr>

                    <div class="form-group">
                        <label for="twitter_title">Twitter Title</label>
                        <input id="twitter_title" name="twitter_title" form="categoryEditForm" type="text" class="form-control" value="{{ old('twitter_title', $category->twitter_title) }}">
                    </div>

                    <div class="form-group">
                        <label for="twitter_description">Twitter Description</label>
                        <textarea id="twitter_description" name="twitter_description" form="categoryEditForm" class="form-control" rows="3">{{ old('twitter_description', $category->twitter_description) }}</textarea>
                    </div>

                    <div class="form-group mb-0">
                        <label for="twitter_image_url">Twitter Image URL</label>
                        <input id="twitter_image_url" name="twitter_image_url" form="categoryEditForm" type="text" class="form-control" value="{{ old('twitter_image_url', $category->twitter_image_url) }}">
                    </div>
                </div>
            </div>

            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 10px;">
                        <h5 class="mb-0">Schema Markup (JSON-LD)</h5>
                        <button type="button" id="btnGenerateCategorySchema" class="btn btn-sm btn-outline-primary" onclick="generateCategorySchemaAi()">
                            <i class="las la-magic mr-1"></i> Generate Schema
                        </button>
                    </div>
                    <div class="form-group mb-0">
                        <label for="schema_markup">Custom Schema.org JSON-LD</label>
                        <textarea id="schema_markup" name="schema_markup" form="categoryEditForm" class="form-control font-monospace" rows="10" placeholder='{"@@context":"https://schema.org","@@graph":[...]}' style="font-family: monospace; font-size: 12px; line-height: 1.4;">{{ old('schema_markup', $category->schema_markup) }}</textarea>
                        <small class="form-text text-muted mt-2">
                            Rich Schema.org JSON-LD entities (<code>CollectionPage</code>, <code>ItemList</code>, <code>BreadcrumbList</code>, <code>FAQPage</code>). Automatically rendered in <code>&lt;script type="application/ld+json"&gt;</code> on the frontend.
                        </small>
                    </div>
                </div>
            </div>

            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Tools in Category</h5>
                        <span class="badge badge-primary font-size-12 px-2 py-1">{{ $category->tools->count() }} Tools</span>
                    </div>
                    <p class="text-muted font-size-12 mb-3">All tools currently registered under this category.</p>
                    @if($category->tools->isNotEmpty())
                        <div style="max-height: 320px; overflow-y: auto; padding-right: 4px;">
                            <ul class="list-group list-group-flush">
                                @foreach($category->tools as $tool)
                                    <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                        <div class="text-truncate mr-2" style="max-width: 190px;">
                                            <span class="font-weight-bold font-size-13 text-dark d-block text-truncate" title="{{ $tool->label }}">{{ $tool->label }}</span>
                                            <code class="font-size-11 text-muted">/{{ $tool->slug }}</code>
                                        </div>
                                        <div class="text-nowrap">
                                            <a href="{{ route('admin.tools.edit', $tool) }}" class="btn btn-sm btn-outline-primary py-0 px-2" title="Edit Tool">
                                                <i class="las la-pen"></i>
                                            </a>
                                            <a href="{{ url('/' . $tool->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0 px-2 ml-1" title="View Tool">
                                                <i class="las la-external-link-alt"></i>
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('admin.tools.index', ['category' => $category->id]) }}" class="btn btn-outline-secondary btn-sm w-100">
                                <i class="las la-list mr-1"></i> Manage All {{ $category->tools->count() }} Tools
                            </a>
                        </div>
                    @else
                        <p class="text-muted font-italic mb-0">No tools found in this category.</p>
                    @endif
                </div>
            </div>

            <div class="iq-card">
                <div class="iq-card-body">
                    <h5 class="mb-3">Preview</h5>
                    <a class="btn btn-outline-primary w-100" target="_blank" href="{{ url('/' . $category->key) }}">
                        <i class="las la-external-link-alt mr-1"></i> Open Category Hub Page
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize Top Intro Quill Editor
        var quillIntro = new Quill('#quillIntroEditor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'color': [] }, { 'background': [] }],
                    ['link', 'blockquote'],
                    ['clean']
                ]
            },
            placeholder: 'Write 400-600 words of rich introductory content to appear directly above the tool listing...'
        });

        // Initialize Bottom Rich Guide Quill Editor
        var quill = new Quill('#quillEditor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'color': [] }, { 'background': [] }],
                    ['link', 'blockquote', 'code-block'],
                    ['clean']
                ]
            },
            placeholder: 'Write or generate comprehensive SEO description, headings, paragraphs, and guides...'
        });

        // Initialize Bottom FAQ Quill Editor
        var quillFaq = new Quill('#quillFaqEditor', {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    [{ 'color': [] }, { 'background': [] }],
                    ['link', 'blockquote'],
                    ['clean']
                ]
            },
            placeholder: 'Write or paste FAQ accordion / list HTML...'
        });

        // Sync Quill HTML before submit
        var categoryEditForm = document.getElementById('categoryEditForm');
        if (categoryEditForm) {
            categoryEditForm.addEventListener('submit', function () {
                var introInput = document.getElementById('intro_content');
                if (introInput) {
                    if (quillIntro.getText().trim().length === 0) {
                        introInput.value = '';
                    } else {
                        introInput.value = quillIntro.root.innerHTML;
                    }
                }

                var richInput = document.getElementById('rich_content');
                if (richInput) {
                    if (quill.getText().trim().length === 0) {
                        richInput.value = '';
                    } else {
                        richInput.value = quill.root.innerHTML;
                    }
                }

                var faqInput = document.getElementById('faq_content');
                if (faqInput) {
                    if (quillFaq.getText().trim().length === 0) {
                        faqInput.value = '';
                    } else {
                        faqInput.value = quillFaq.root.innerHTML;
                    }
                }
            });
        }

        // Generate SEO Button
        var generateCategorySeoBtn = document.getElementById('generateCategorySeoBtn');
        if (generateCategorySeoBtn) {
            generateCategorySeoBtn.addEventListener('click', function () {
                var labelInput = document.getElementById('label');
                var descInput = document.getElementById('description');
                
                var label = labelInput ? labelInput.value.trim() : '';
                var description = descInput ? descInput.value.trim() : '';
                
                if (!label) {
                    alert('Please fill in the Category Name first.');
                    return;
                }
                
                var originalHtml = generateCategorySeoBtn.innerHTML;
                generateCategorySeoBtn.disabled = true;
                generateCategorySeoBtn.innerHTML = '<i class="las la-spinner la-spin"></i> Generating...';
                
                var csrfToken = document.querySelector('input[name="_token"]');
                var tokenVal = csrfToken ? csrfToken.value : '';
                
                fetch('{{ route("admin.categories.generate-seo") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': tokenVal,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        category_id: '{{ $category->id }}',
                        label: label,
                        description: description
                    })
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    generateCategorySeoBtn.disabled = false;
                    generateCategorySeoBtn.innerHTML = originalHtml;
                    
                    if (data.ok && data.result) {
                        var pageTitle = document.getElementById('page_title');
                        var pageIntro = document.getElementById('page_intro');
                        var seoTitle = document.getElementById('seo_title');
                        var seoDesc = document.getElementById('seo_description');
                        var seoKeywords = document.getElementById('seo_keywords');
                        var ogTitle = document.getElementById('og_title');
                        var ogDesc = document.getElementById('og_description');
                        var twitterTitle = document.getElementById('twitter_title');
                        var twitterDesc = document.getElementById('twitter_description');
                        
                        if (pageTitle && (!pageTitle.value || !pageTitle.value.trim())) pageTitle.value = data.result.page_title || '';
                        if (pageIntro && (!pageIntro.value || !pageIntro.value.trim())) pageIntro.value = data.result.page_intro || '';
                        if (seoTitle) seoTitle.value = data.result.seo_title || '';
                        if (seoDesc) seoDesc.value = data.result.seo_description || '';
                        if (seoKeywords) seoKeywords.value = data.result.seo_keywords || '';
                        if (ogTitle) ogTitle.value = data.result.og_title || '';
                        if (ogDesc) ogDesc.value = data.result.og_description || '';
                        if (twitterTitle) twitterTitle.value = data.result.twitter_title || '';
                        if (twitterDesc) twitterDesc.value = data.result.twitter_description || '';
                        
                        alert('SEO metadata fields successfully generated and pre-filled!');
                    } else {
                        alert('Error: ' + (data.message || 'Failed to generate SEO.'));
                    }
                })
                .catch(function (err) {
                    console.error('Category SEO error:', err);
                    generateCategorySeoBtn.disabled = false;
                    generateCategorySeoBtn.innerHTML = originalHtml;
                    alert('Connection error occurred while generating SEO.');
                });
            });
        }

        // Generate AI Rich Guide Content
        function generateCategoryContentAi() {
            var labelInput = document.getElementById('label');
            var label = labelInput ? labelInput.value.trim() : '';
            if (!label) {
                alert('Please enter a category name before generating content.');
                return;
            }

            var btn = document.getElementById('btnGenerateContent');
            var originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="las la-spinner fa-spin mr-1"></i> Generating (600+ words)...';

            fetch('{{ route("admin.categories.generate-content") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    category_id: '{{ $category->id }}',
                    label: label
                })
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                if (data.ok && data.html) {
                    quill.root.innerHTML = data.html;
                    var richInput = document.getElementById('rich_content');
                    if (richInput) {
                        richInput.value = data.html;
                    }
                    alert('Category SEO rich guide (600+ words with internal links) generated successfully!');
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate guide.'));
                }
            })
            .catch(function (err) {
                console.error('AI Guide error:', err);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                alert('Connection error occurred while generating category guide.');
            });
        }

        function generateCategorySchemaAi() {
            var btn = document.getElementById('btnGenerateCategorySchema');
            var originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="las la-spinner fa-spin mr-1"></i> Generating Schema...';

            fetch('{{ route("admin.categories.generate-schema") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    category_id: '{{ $category->id }}'
                })
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                if (data.ok && data.schema) {
                    var schemaInput = document.getElementById('schema_markup');
                    if (schemaInput) {
                        schemaInput.value = data.schema;
                    }
                    alert('Category Schema.org JSON-LD (CollectionPage, ItemList, BreadcrumbList, FAQPage) generated and populated successfully!');
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate category schema.'));
                }
            })
            .catch(function (err) {
                console.error('Category Schema Generation error:', err);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                alert('Connection error occurred while generating category schema.');
            });
        }
    </script>
@endsection
