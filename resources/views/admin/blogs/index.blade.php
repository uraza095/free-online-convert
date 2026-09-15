@extends('admin.layout', ['title' => 'Blogs Management', 'pageHeading' => 'Blogs Management'])

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-3">
                            <h4 class="mb-1">All Blog Posts</h4>
                            <p class="text-muted mb-0">Add, edit, or delete articles and blogs published on the site.</p>
                        </div>
                        <div class="d-flex align-items-center flex-wrap mb-3">
                            <form method="GET" action="{{ route('admin.blogs.index') }}" class="d-flex align-items-center mr-3 mb-2">
                                <input type="text" name="q" value="{{ $search ?? '' }}" class="form-control mr-2" placeholder="Search blogs...">
                                <button class="btn btn-primary" type="submit">Search</button>
                            </form>
                            <button type="button" class="btn btn-outline-success mr-2 mb-2" onclick="openGenerateBlogModal()">
                                <i class="las la-magic mr-1" style="font-size: 18px;"></i> Generate Blog (AI)
                            </button>
                            <a href="{{ route('admin.blogs.create') }}" class="btn btn-success mb-2">
                                <i class="las la-plus mr-1"></i> Add New Blog Post
                            </a>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table mb-0 table-borderless">
                            <thead>
                                <tr>
                                    <th style="width: 80px;">Image</th>
                                    <th>Title</th>
                                    <th>Slug</th>
                                    <th>
                                        @php
                                            $viewsDirection = (($sort ?? '') === 'views' && ($direction ?? '') === 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('admin.blogs.index', array_merge(request()->query(), ['sort' => 'views', 'direction' => $viewsDirection])) }}" class="text-dark d-inline-flex align-items-center" title="Click to sort by views">
                                            <span>Views</span>
                                            @if (($sort ?? '') === 'views')
                                                <i class="las la-sort-{{ ($direction ?? '') === 'desc' ? 'down' : 'up' }} ml-1 font-size-16 text-primary"></i>
                                            @else
                                                <i class="las la-sort ml-1 text-muted"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($blogs as $blog)
                                    <tr>
                                        <td>
                                            @if ($blog->featured_image)
                                                <img src="{{ asset($blog->featured_image) }}" alt="" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                                            @else
                                                <div style="width: 60px; height: 40px; background: #e2e8f0; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #94a3b8;">No Image</div>
                                            @endif
                                        </td>
                                        <td class="font-weight-bold">{{ $blog->title }}</td>
                                        <td><code class="mono">{{ $blog->slug }}</code></td>
                                        <td>
                                            <span class="badge badge-light font-size-13 px-2 py-1 border">
                                                <i class="las la-eye text-primary mr-1"></i>{{ number_format($blog->views ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($blog->is_published)
                                                <span class="badge badge-success">Published</span>
                                            @else
                                                <span class="badge badge-secondary">Draft</span>
                                            @endif
                                        </td>
                                        <td>{{ $blog->created_at->format('M d, Y H:i') }}</td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this blog post?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No blog posts found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $blogs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Generate Blog Modal -->
    <div class="modal fade" id="generateBlogIndexModal" tabindex="-1" role="dialog" aria-labelledby="generateBlogIndexModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header bg-primary text-white p-3">
                    <h5 class="modal-title text-white d-flex align-items-center" id="generateBlogIndexModalLabel">
                        <i class="las la-magic mr-2" style="font-size: 22px;"></i> AI Full-Length Blog Generator
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-muted" style="font-size: 14px;">
                        Enter a topic or leave it blank to let AI generate a high-performing article with Title, Excerpt, 800+ word HTML guide, Meta Title, Description, Keywords, automatic internal tool links, and an authoritative Wikipedia reference.
                    </p>
                    <div class="form-group">
                        <label for="aiTopicPrompt" class="font-weight-bold">Topic or Focus Keyword (Optional)</label>
                        <input type="text" class="form-control" id="aiTopicPrompt" placeholder="e.g. How to Compress Images for Faster Website Speed without Quality Loss">
                        <small class="form-text text-muted">Leave empty to auto-pick a trending topic related to our online tools.</small>
                    </div>

                    <div id="aiBlogGenerationProgress" style="display:none;" class="p-3 bg-light rounded text-center my-3">
                        <div class="spinner-border text-primary mb-2" role="status"></div>
                        <div class="font-weight-bold text-dark" id="aiStatusText">Writing 800+ word SEO article with internal links &amp; Wikipedia reference...</div>
                        <small class="text-muted">This usually takes 10–20 seconds.</small>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success px-4" id="btnRunIndexGenerate" onclick="submitIndexGenerateBlog()">
                            <i class="las la-magic mr-1"></i> Generate &amp; Open in Editor
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function openGenerateBlogModal() {
            $('#generateBlogIndexModal').modal('show');
            document.getElementById('aiBlogGenerationProgress').style.display = 'none';
            document.getElementById('btnRunIndexGenerate').disabled = false;
        }

        function submitIndexGenerateBlog() {
            var topic = document.getElementById('aiTopicPrompt').value.trim();
            var btn = document.getElementById('btnRunIndexGenerate');
            btn.disabled = true;
            document.getElementById('aiBlogGenerationProgress').style.display = 'block';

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
                if (data.ok && data.blog) {
                    // Store in sessionStorage and redirect to create page
                    sessionStorage.setItem('ai_generated_blog', JSON.stringify(data.blog));
                    window.location.href = '{{ route("admin.blogs.create") }}';
                } else {
                    alert('Generation error: ' + (data.message || 'Failed to generate blog.'));
                    btn.disabled = false;
                    document.getElementById('aiBlogGenerationProgress').style.display = 'none';
                }
            })
            .catch(function(err) {
                console.error(err);
                alert('Connection error occurred while contacting AI generator.');
                btn.disabled = false;
                document.getElementById('aiBlogGenerationProgress').style.display = 'none';
            });
        }
    </script>
    @endpush
@endsection
