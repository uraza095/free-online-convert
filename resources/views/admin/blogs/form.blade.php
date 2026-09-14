@extends('admin.layout', ['title' => $pageTitle, 'pageHeading' => $pageHeading])

@section('content')
    <!-- Include Quill CSS -->
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />

    <div class="row">
        <div class="col-lg-8">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-3">
                            <h4 class="mb-1">{{ $pageHeading }}</h4>
                            <p class="text-muted mb-0">Write articles with rich media and optimized SEO meta metadata.</p>
                        </div>
                        <div class="d-flex align-items-center mb-3">
                            <button type="button" class="btn btn-outline-success mr-2" id="btnFormAiGenerate" onclick="openFormGenerateModal()">
                                <i class="las la-magic mr-1"></i> Generate Blog (AI)
                            </button>
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">Back</a>
                        </div>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" id="blogForm">
                        @csrf
                        @if ($formMethod !== 'POST')
                            @method($formMethod)
                        @endif

                        <div class="form-group">
                            <label for="title">Blog Title</label>
                            <input id="title" name="title" type="text" class="form-control" value="{{ old('title', $blog->title) }}" placeholder="Enter blog title" required>
                        </div>

                        <div class="form-group">
                            <label for="slug">Slug</label>
                            <input id="slug" name="slug" type="text" class="form-control" value="{{ old('slug', $blog->slug) }}" placeholder="how-to-compress-png-without-losing-quality" required>
                            <small class="form-text text-muted">Use lowercase letters, numbers, and hyphens only. Auto-generated from title if empty.</small>
                        </div>

                        <div class="form-group">
                            <label for="summary">Summary / Excerpt</label>
                            <textarea id="summary" name="summary" class="form-control" rows="3" placeholder="A brief excerpt displayed on listings and used for basic meta description" required>{{ old('summary', $blog->summary) }}</textarea>
                        </div>

                        <!-- Quill Editor -->
                        <div class="form-group">
                            <label>Blog Description (Body)</label>
                            <div id="editor-container" style="height: 350px; background: #ffffff;">{!! old('description', $blog->description) !!}</div>
                            <textarea name="description" id="description" style="display:none;"></textarea>
                        </div>

                        <!-- SEO Section -->
                        <div class="card mb-4 mt-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">SEO Fields (Optional)</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="meta_title">Meta Title</label>
                                    <input id="meta_title" name="meta_title" type="text" class="form-control" value="{{ old('meta_title', $blog->meta_title) }}" placeholder="If empty, blog title will be used">
                                </div>

                                <div class="form-group">
                                    <label for="meta_description">Meta Description</label>
                                    <textarea id="meta_description" name="meta_description" class="form-control" rows="3" placeholder="If empty, summary will be used">{{ old('meta_description', $blog->meta_description) }}</textarea>
                                </div>

                                <div class="form-group">
                                    <label for="meta_keywords">Meta Keywords</label>
                                    <input id="meta_keywords" name="meta_keywords" type="text" class="form-control" value="{{ old('meta_keywords', $blog->meta_keywords) }}" placeholder="seo, compressed-images, image-optimization">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="iq-card">
                <div class="iq-card-body">
                    <h5 class="card-title">Publish Settings</h5>
                    
                    <div class="form-group">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="featured_image" class="mb-0 font-weight-bold">Featured Image</label>
                            <button type="button" class="btn btn-xs btn-outline-primary" id="btnGenerateAiFeaturedImg" onclick="generateAiFeaturedImage()" title="Generate image based on blog title">
                                <i class="las la-magic"></i> Generate from Title
                            </button>
                        </div>
                        
                        <input type="file" class="form-control-file mt-2" id="featured_image" name="featured_image" form="blogForm" accept="image/*" onchange="previewManualFeaturedImage(this)">
                        <input type="hidden" id="ai_featured_image" name="ai_featured_image" form="blogForm" value="">

                        <!-- Image Generation Spinner / Status -->
                        <div id="aiImageProgress" class="alert alert-info py-2 px-3 mt-2" style="display: none; font-size: 13px;">
                            <div class="d-flex align-items-center">
                                <span class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                <span>Generating custom image from title...</span>
                            </div>
                        </div>

                        <!-- Live Featured Image Preview Card -->
                        <div id="featuredImagePreviewBox" class="mt-3" style="{{ $blog->featured_image ? '' : 'display: none;' }}">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge badge-pill badge-light text-muted" id="featuredImageLabel">{{ $blog->featured_image ? 'Current Image' : 'AI Generated Preview' }}</span>
                                <button type="button" class="btn btn-link btn-sm text-danger p-0" id="btnRemoveAiImage" onclick="clearFeaturedImagePreview()" style="{{ $blog->featured_image ? 'display:none;' : '' }}">
                                    <i class="las la-times-circle"></i> Remove
                                </button>
                            </div>
                            <div class="border rounded p-1 bg-light text-center">
                                <img id="featuredImagePreviewImg" src="{{ $blog->featured_image ? asset($blog->featured_image) : '' }}" alt="Featured Image" class="img-fluid rounded" style="max-height: 220px; width: 100%; object-fit: cover;">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_published" name="is_published" form="blogForm" value="1" {{ old('is_published', $blog->is_published ?? true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_published">Publish instantly</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Quill JS -->
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Quill
            const quill = new Quill('#editor-container', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'color': [] }, { 'background': [] }],
                        [{ 'script': 'sub'}, { 'script': 'super' }],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['link', 'image', 'video', 'blockquote', 'code-block'],
                        ['clean']
                    ]
                }
            });

            // Sync HTML to hidden textarea before submit
            const form = document.getElementById('blogForm');
            form.addEventListener('submit', function() {
                const hiddenInput = document.getElementById('description');
                hiddenInput.value = quill.root.innerHTML === '<p><br></p>' ? '' : quill.root.innerHTML;
            });

            // Auto-fill from sessionStorage if arriving from generate modal on index page
            try {
                const stored = sessionStorage.getItem('ai_generated_blog');
                if (stored) {
                    const data = JSON.parse(stored);
                    sessionStorage.removeItem('ai_generated_blog');
                    if (data && data.title) {
                        document.getElementById('title').value = data.title;
                        document.getElementById('slug').value = data.slug || '';
                        document.getElementById('summary').value = data.summary || '';
                        quill.root.innerHTML = data.description || '';
                        document.getElementById('meta_title').value = data.meta_title || '';
                        document.getElementById('meta_description').value = data.meta_description || '';
                        document.getElementById('meta_keywords').value = data.meta_keywords || '';
                    }
                }
            } catch(e) {
                console.error('Error loading AI generated blog:', e);
            }
        });

        function openFormGenerateModal() {
            $('#generateBlogFormModal').modal('show');
            document.getElementById('formAiProgress').style.display = 'none';
            document.getElementById('btnRunFormGenerate').disabled = false;
        }

        function submitFormGenerateBlog() {
            var topic = document.getElementById('formAiTopicPrompt').value.trim();
            if (!topic) {
                topic = document.getElementById('title').value.trim();
            }
            var btn = document.getElementById('btnRunFormGenerate');
            btn.disabled = true;
            document.getElementById('formAiProgress').style.display = 'block';

            fetch('{{ route("admin.blogs.generate") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    topic: topic
                })
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                btn.disabled = false;
                document.getElementById('formAiProgress').style.display = 'none';
                if (data.ok && data.blog) {
                    var blog = data.blog;
                    document.getElementById('title').value = blog.title || '';
                    document.getElementById('slug').value = blog.slug || '';
                    document.getElementById('summary').value = blog.summary || '';
                    if (window.Quill) {
                        var quillInstance = Quill.find(document.getElementById('editor-container'));
                        if (quillInstance) {
                            quillInstance.root.innerHTML = blog.description || '';
                        }
                    }
                    document.getElementById('meta_title').value = blog.meta_title || '';
                    document.getElementById('meta_description').value = blog.meta_description || '';
                    document.getElementById('meta_keywords').value = blog.meta_keywords || '';

                    $('#generateBlogFormModal').modal('hide');
                    alert('Blog article generated and populated successfully!');
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate blog content.'));
                }
            })
            .catch(function(err) {
                console.error(err);
                btn.disabled = false;
                document.getElementById('formAiProgress').style.display = 'none';
                alert('Connection error occurred while contacting AI generator.');
            });
        }

        function generateAiFeaturedImage() {
            var titleInput = document.getElementById('title');
            var title = titleInput ? titleInput.value.trim() : '';

            if (!title) {
                alert('Please enter a Blog Title first so the AI can generate a relevant image.');
                if (titleInput) titleInput.focus();
                return;
            }

            var btn = document.getElementById('btnGenerateAiFeaturedImg');
            var progress = document.getElementById('aiImageProgress');
            var previewBox = document.getElementById('featuredImagePreviewBox');
            var previewImg = document.getElementById('featuredImagePreviewImg');
            var hiddenInput = document.getElementById('ai_featured_image');
            var labelBadge = document.getElementById('featuredImageLabel');
            var removeBtn = document.getElementById('btnRemoveAiImage');
            var fileInput = document.getElementById('featured_image');

            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Generating...';
            progress.style.display = 'block';

            fetch('{{ route("admin.blogs.generate-image") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    title: title
                })
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                btn.disabled = false;
                btn.innerHTML = '<i class="las la-magic"></i> Generate from Title';
                progress.style.display = 'none';

                if (data.ok && data.image_path) {
                    // Set hidden input value
                    if (hiddenInput) hiddenInput.value = data.image_path;
                    // Reset file input so AI image takes precedence
                    if (fileInput) fileInput.value = '';

                    // Update live preview
                    if (previewImg) previewImg.src = data.image_url;
                    if (labelBadge) {
                        labelBadge.textContent = data.source ? (data.source + ' Preview') : 'AI Generated Preview';
                        labelBadge.className = 'badge badge-pill badge-success';
                    }
                    if (removeBtn) removeBtn.style.display = 'inline-block';
                    if (previewBox) previewBox.style.display = 'block';
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate image.'));
                }
            })
            .catch(function(err) {
                console.error(err);
                btn.disabled = false;
                btn.innerHTML = '<i class="las la-magic"></i> Generate from Title';
                progress.style.display = 'none';
                alert('Connection error occurred while contacting the image generator.');
            });
        }

        function clearFeaturedImagePreview() {
            var hiddenInput = document.getElementById('ai_featured_image');
            var fileInput = document.getElementById('featured_image');
            var previewBox = document.getElementById('featuredImagePreviewBox');
            var previewImg = document.getElementById('featuredImagePreviewImg');
            var removeBtn = document.getElementById('btnRemoveAiImage');

            if (hiddenInput) hiddenInput.value = '';
            if (fileInput) fileInput.value = '';
            if (previewImg) previewImg.src = '';
            if (previewBox) previewBox.style.display = 'none';
            if (removeBtn) removeBtn.style.display = 'none';
        }

        function previewManualFeaturedImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var previewBox = document.getElementById('featuredImagePreviewBox');
                    var previewImg = document.getElementById('featuredImagePreviewImg');
                    var labelBadge = document.getElementById('featuredImageLabel');
                    var removeBtn = document.getElementById('btnRemoveAiImage');
                    var hiddenInput = document.getElementById('ai_featured_image');

                    // Reset any previously selected AI image since user chose a local file
                    if (hiddenInput) hiddenInput.value = '';

                    if (previewImg) previewImg.src = e.target.result;
                    if (labelBadge) {
                        labelBadge.textContent = 'Uploaded File Preview';
                        labelBadge.className = 'badge badge-pill badge-primary';
                    }
                    if (removeBtn) removeBtn.style.display = 'inline-block';
                    if (previewBox) previewBox.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

    <!-- Modal for in-form generation -->
    <div class="modal fade" id="generateBlogFormModal" tabindex="-1" role="dialog" aria-labelledby="generateBlogFormModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header bg-primary text-white p-3">
                    <h5 class="modal-title text-white d-flex align-items-center" id="generateBlogFormModalLabel">
                        <i class="las la-magic mr-2" style="font-size: 22px;"></i> AI Full-Length Blog Generator
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted" style="font-size: 14px;">
                        Enter a topic or leave it blank to let AI generate a full article with Title, Excerpt, 800+ word HTML guide, Meta Title, Description, Keywords, automatic internal tool links, and an authoritative Wikipedia reference.
                    </p>
                    <div class="form-group">
                        <label for="formAiTopicPrompt" class="font-weight-bold">Topic or Focus Keyword (Optional)</label>
                        <input type="text" class="form-control" id="formAiTopicPrompt" placeholder="e.g. 7 Best Ways to Convert and Compress PDF Files for Email">
                        <small class="form-text text-muted">Leave empty to use current Title or auto-select a relevant tools topic.</small>
                    </div>

                    <div id="formAiProgress" style="display:none;" class="p-3 bg-light rounded text-center my-3">
                        <div class="spinner-border text-primary mb-2" role="status"></div>
                        <div class="font-weight-bold text-dark">Writing 800+ word SEO article with internal links &amp; Wikipedia reference...</div>
                        <small class="text-muted">This usually takes 10–20 seconds.</small>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success px-4" id="btnRunFormGenerate" onclick="submitFormGenerateBlog()">
                            <i class="las la-magic mr-1"></i> Generate &amp; Fill Form
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
