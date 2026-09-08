@extends('admin.layout', ['title' => $pageTitle, 'pageHeading' => $pageHeading])

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-3">
                            <h4 class="mb-1">{{ $pageHeading }}</h4>
                            <p class="text-muted mb-0">Add the tool name and tool URL that image style prompts can link to.</p>
                        </div>
                        <a href="{{ route('admin.image-style-categories.index') }}" class="btn btn-outline-secondary mb-3">Back</a>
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

                    <form method="POST" action="{{ $formAction }}">
                        @csrf
                        @if ($formMethod !== 'POST')
                            @method($formMethod)
                        @endif

                        <div class="form-group">
                            <label for="tool_name">Tool Name</label>
                            <input id="tool_name" name="tool_name" type="text" class="form-control" value="{{ old('tool_name', $category->tool_name) }}" required>
                        </div>

                        <div class="form-group">
                            <label for="tool_url">Tool Url</label>
                            <input id="tool_url" name="tool_url" type="text" class="form-control" value="{{ old('tool_url', $category->tool_url) }}" placeholder="https://example.com or /some-path" required>
                            <small class="form-text text-muted">Supports full URLs or site-relative paths starting with `/`.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="iq-card">
                <div class="iq-card-body">
                    <h5 class="mb-3">Quick Info</h5>
                    @if ($category->exists)
                        <div class="text-muted mb-3">Assigned to {{ $category->tools_count ?? 0 }} image style prompt(s).</div>
                        <form method="POST" action="{{ route('admin.image-style-categories.destroy', $category) }}" onsubmit="return confirm('Delete this image style category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger w-100">Delete Category</button>
                        </form>
                    @else
                        <div class="text-muted">Save the category first to manage it from the listing page.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
