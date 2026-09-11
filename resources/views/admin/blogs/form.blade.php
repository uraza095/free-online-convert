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
                        <label for="featured_image">Featured Image</label>
                        <input type="file" class="form-control-file" id="featured_image" name="featured_image" accept="image/*">
                        @if ($blog->featured_image)
                            <div class="mt-3">
                                <span class="d-block mb-1 text-muted text-sm">Current Image:</span>
                                <img src="{{ asset($blog->featured_image) }}" alt="" class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
                            </div>
                        @endif
                    </div>

                    <hr>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_published" name="is_published" value="1" {{ old('is_published', $blog->is_published ?? true) ? 'checked' : '' }}>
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
