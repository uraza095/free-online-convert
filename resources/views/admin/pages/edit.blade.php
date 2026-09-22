@extends('admin.layout', ['title' => 'Edit Page - ' . $page->name, 'pageHeading' => 'Edit Page'])

@section('content')
    <div class="row">
        <div class="col-lg-7">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <h4 class="mb-0">Page Information: {{ $page->name }}</h4>
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-outline-secondary">
                            <i class="las la-arrow-left mr-1"></i> Back to Pages
                        </a>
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

                    <form id="pageEditForm" method="POST" action="{{ route('admin.pages.update', $page) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name" class="font-weight-bold">Page Name</label>
                            <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $page->name) }}" required>
                            <small class="form-text text-muted">Internal label for this page.</small>
                        </div>

                        <div class="form-group">
                            <label for="path" class="font-weight-bold">Route Path / URL</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">{{ url('/') }}</span>
                                </div>
                                <input id="path" name="path" type="text" class="form-control font-weight-bold" value="{{ old('path', $page->path) }}" required>
                            </div>
                            <small class="form-text text-muted">
                                Public URL: <a href="{{ $page->url }}" target="_blank"><code>{{ $page->url }}</code> <i class="las la-external-link-alt"></i></a>
                            </small>
                        </div>

                        <div class="form-group">
                            <label for="description" class="font-weight-bold">Page Description / Summary</label>
                            <textarea id="description" name="description" class="form-control" rows="3" placeholder="Brief summary of what this page is for.">{{ old('description', $page->description) }}</textarea>
                            <small class="form-text text-muted">Used by AI generator to craft high-intent meta descriptions and schema.</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="sort_order" class="font-weight-bold">Sort Order</label>
                                    <input id="sort_order" name="sort_order" type="number" class="form-control" value="{{ old('sort_order', $page->sort_order) }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold d-block">Status</label>
                                    <div class="custom-control custom-switch mt-2">
                                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
                                        <label class="custom-control-label font-weight-bold" for="is_active">Page Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center">
                            <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                                <i class="las la-save mr-1"></i> Save Changes
                            </button>
                            <a href="{{ $page->url }}" target="_blank" class="btn btn-outline-secondary">
                                <i class="las la-external-link-alt mr-1"></i> Preview Page
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 10px;">
                        <h5 class="mb-0">Schema Markup (JSON-LD)</h5>
                        <button type="button" id="btnGeneratePageSchema" class="btn btn-sm btn-outline-primary font-weight-bold" onclick="generatePageSchemaAi()">
                            <i class="las la-magic mr-1"></i> Generate Schema Markup
                        </button>
                    </div>
                    <div class="form-group mb-0">
                        <label for="schema_markup">Custom Schema.org JSON-LD</label>
                        <textarea id="schema_markup" name="schema_markup" form="pageEditForm" class="form-control font-monospace" rows="12" placeholder='{"@@context":"https://schema.org","@@graph":[...]}' style="font-family: monospace; font-size: 12px; line-height: 1.45; background: #fafafa;">{{ old('schema_markup', $page->schema_markup) }}</textarea>
                        <small class="form-text text-muted mt-2">
                            Rich Schema.org JSON-LD entities (e.g. <code>WebPage</code>, <code>AboutPage</code>, <code>ContactPage</code>, <code>Organization</code>, <code>BreadcrumbList</code>). Rendered automatically in <code>&lt;script type="application/ld+json"&gt;</code> on this page.
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 10px;">
                        <h5 class="mb-0">Search Engine Optimization (SEO)</h5>
                        <button type="button" id="btnGeneratePageSeo" class="btn btn-sm btn-outline-success font-weight-bold" onclick="generatePageSeoAi()">
                            <i class="las la-magic mr-1"></i> AI Generate SEO
                        </button>
                    </div>

                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label for="seo_title" class="font-weight-bold">SEO Title</label>
                            <small id="seoTitleCounter" class="text-muted">0 / 60</small>
                        </div>
                        <input id="seo_title" name="seo_title" form="pageEditForm" type="text" class="form-control" value="{{ old('seo_title', $page->seo_title) }}" placeholder="e.g. About Us - Free Online File Converters" oninput="updateCharCount('seo_title', 'seoTitleCounter', 60)">
                    </div>

                    <div class="form-group">
                        <div class="d-flex justify-content-between">
                            <label for="seo_description" class="font-weight-bold">SEO Description</label>
                            <small id="seoDescCounter" class="text-muted">0 / 160</small>
                        </div>
                        <textarea id="seo_description" name="seo_description" form="pageEditForm" class="form-control" rows="3" placeholder="High CTR 140-160 characters summary with call to action." oninput="updateCharCount('seo_description', 'seoDescCounter', 160)">{{ old('seo_description', $page->seo_description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="seo_keywords" class="font-weight-bold">SEO Keywords</label>
                        <textarea id="seo_keywords" name="seo_keywords" form="pageEditForm" class="form-control" rows="2" placeholder="comma, separated, search, keywords">{{ old('seo_keywords', $page->seo_keywords) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="seo_canonical_url" class="font-weight-bold">Canonical URL</label>
                        <input id="seo_canonical_url" name="seo_canonical_url" form="pageEditForm" type="text" class="form-control" value="{{ old('seo_canonical_url', $page->seo_canonical_url) }}" placeholder="{{ $page->url }}">
                    </div>

                    <div class="form-group mb-0">
                        <label for="seo_robots" class="font-weight-bold">Robots Directive</label>
                        <input id="seo_robots" name="seo_robots" form="pageEditForm" type="text" class="form-control" value="{{ old('seo_robots', $page->seo_robots ?? 'index, follow') }}" placeholder="index, follow">
                    </div>
                </div>
            </div>

            <div class="iq-card">
                <div class="iq-card-body">
                    <h5 class="mb-3">Social Sharing (Open Graph &amp; Twitter)</h5>

                    <div class="form-group">
                        <label for="og_title" class="font-weight-bold">Open Graph Title</label>
                        <input id="og_title" name="og_title" form="pageEditForm" type="text" class="form-control" value="{{ old('og_title', $page->og_title) }}">
                    </div>

                    <div class="form-group">
                        <label for="og_description" class="font-weight-bold">Open Graph Description</label>
                        <textarea id="og_description" name="og_description" form="pageEditForm" class="form-control" rows="2">{{ old('og_description', $page->og_description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="og_image_url" class="font-weight-bold">Open Graph Image URL</label>
                        <input id="og_image_url" name="og_image_url" form="pageEditForm" type="text" class="form-control" value="{{ old('og_image_url', $page->og_image_url) }}" placeholder="https://example.com/og-image.jpg">
                    </div>

                    <hr>

                    <div class="form-group">
                        <label for="twitter_title" class="font-weight-bold">Twitter Title</label>
                        <input id="twitter_title" name="twitter_title" form="pageEditForm" type="text" class="form-control" value="{{ old('twitter_title', $page->twitter_title) }}">
                    </div>

                    <div class="form-group">
                        <label for="twitter_description" class="font-weight-bold">Twitter Description</label>
                        <textarea id="twitter_description" name="twitter_description" form="pageEditForm" class="form-control" rows="2">{{ old('twitter_description', $page->twitter_description) }}</textarea>
                    </div>

                    <div class="form-group mb-0">
                        <label for="twitter_image_url" class="font-weight-bold">Twitter Image URL</label>
                        <input id="twitter_image_url" name="twitter_image_url" form="pageEditForm" type="text" class="form-control" value="{{ old('twitter_image_url', $page->twitter_image_url) }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateCharCount(inputId, counterId, max) {
            const el = document.getElementById(inputId);
            const counter = document.getElementById(counterId);
            if (el && counter) {
                const len = el.value.length;
                counter.innerText = `${len} / ${max}`;
                if (len > max) {
                    counter.className = 'text-danger font-weight-bold';
                } else {
                    counter.className = 'text-muted';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateCharCount('seo_title', 'seoTitleCounter', 60);
            updateCharCount('seo_description', 'seoDescCounter', 160);
        });

        async function generatePageSeoAi() {
            const btn = document.getElementById('btnGeneratePageSeo');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="las la-spinner fa-spin mr-1"></i> Generating SEO...';

            const name = document.getElementById('name').value;
            const description = document.getElementById('description').value;
            const path = document.getElementById('path').value;

            try {
                const response = await fetch('{{ route("admin.pages.generate-seo") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        page_id: {{ $page->id }},
                        name: name,
                        slug: '{{ $page->slug }}',
                        path: path,
                        description: description,
                        save: false
                    })
                });

                const data = await response.json();
                btn.disabled = false;
                btn.innerHTML = originalHtml;

                if (data.ok && data.data) {
                    const seo = data.data;
                    if (seo.seo_title) document.getElementById('seo_title').value = seo.seo_title;
                    if (seo.seo_description) document.getElementById('seo_description').value = seo.seo_description;
                    if (seo.seo_keywords) document.getElementById('seo_keywords').value = seo.seo_keywords;
                    if (seo.og_title) document.getElementById('og_title').value = seo.og_title;
                    if (seo.og_description) document.getElementById('og_description').value = seo.og_description;
                    if (seo.twitter_title) document.getElementById('twitter_title').value = seo.twitter_title;
                    if (seo.twitter_description) document.getElementById('twitter_description').value = seo.twitter_description;

                    updateCharCount('seo_title', 'seoTitleCounter', 60);
                    updateCharCount('seo_description', 'seoDescCounter', 160);

                    alert('SEO fields successfully generated!');
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate SEO metadata.'));
                }
            } catch (err) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                console.error('Page SEO error:', err);
                alert('Connection error occurred while generating SEO.');
            }
        }

        async function generatePageSchemaAi() {
            const btn = document.getElementById('btnGeneratePageSchema');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="las la-spinner fa-spin mr-1"></i> Generating Schema...';

            try {
                const response = await fetch('{{ route("admin.pages.generate-schema") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        page_id: {{ $page->id }},
                        name: document.getElementById('name').value,
                        slug: '{{ $page->slug }}',
                        path: document.getElementById('path').value,
                        description: document.getElementById('description').value,
                        seo_title: document.getElementById('seo_title').value,
                        seo_description: document.getElementById('seo_description').value,
                        save: false
                    })
                });

                const data = await response.json();
                btn.disabled = false;
                btn.innerHTML = originalHtml;

                if (data.ok && data.schema) {
                    document.getElementById('schema_markup').value = data.schema;
                    alert('Schema markup generated successfully!');
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate schema.'));
                }
            } catch (err) {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                console.error('Page Schema error:', err);
                alert('Connection error occurred while generating schema.');
            }
        }
    </script>
@endsection
