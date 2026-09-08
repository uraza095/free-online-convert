@extends('admin.layout', ['title' => 'Image Style Prompts', 'pageHeading' => 'Image Style Prompts'])

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-3">
                            <h4 class="mb-1">All Image Style Prompts</h4>
                            <p class="text-muted mb-0">Create dynamic image style prompt entries with their own slug, prompt, feature image, and page content.</p>
                        </div>
                        <div class="d-flex align-items-center flex-wrap mb-3">
                            <form method="GET" action="{{ route('admin.image-styles.index') }}" class="d-flex align-items-center mr-2 mb-2">
                                <input type="text" name="q" value="{{ $search }}" class="form-control mr-2" placeholder="Search image styles...">
                                <button class="btn btn-primary" type="submit">Search</button>
                            </form>
                            <a href="{{ route('admin.image-style-categories.index') }}" class="btn btn-outline-primary mb-2 mr-2">Manage Categories</a>
                            <a href="{{ route('admin.image-styles.create') }}" class="btn btn-success mb-2">Add Image Style Prompt</a>
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table mb-0 table-borderless">
                            <thead>
                                <tr>
                                    <th>Feature</th>
                                    <th>Label</th>
                                    <th>Slug</th>
                                    <th>Category</th>
                                    <th>Prompt</th>
                                    <th>Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tools as $tool)
                                    <tr>
                                        <td style="width: 90px;">
                                            @if ($tool->feature_image_path)
                                                <img
                                                    src="{{ asset('public/' . $tool->feature_image_path) }}"
                                                    alt="{{ $tool->label }}"
                                                    style="width: 56px; height: 72px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;"
                                                >
                                            @else
                                                <div class="d-flex align-items-center justify-content-center text-muted"
                                                    style="width: 56px; height: 72px; border-radius: 8px; border: 1px dashed #d1d5db; background: #f8fafc;">
                                                    <i class="las la-image"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="font-weight-bold">{{ $tool->label }}</div>
                                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($tool->description, 80) ?: 'No description added yet.' }}</div>
                                        </td>
                                        <td><span class="text-muted">{{ $tool->slug }}</span></td>
                                        <td>
                                            @if ($tool->imageStyleCategory)
                                                <div class="font-weight-bold">{{ $tool->imageStyleCategory->tool_name }}</div>
                                                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($tool->imageStyleCategory->tool_url, 50) }}</div>
                                            @else
                                                <span class="text-muted">Not selected</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-muted">{{ \Illuminate\Support\Str::limit($tool->image_prompt, 90) ?: 'No prompt added yet.' }}</span>
                                        </td>
                                        <td>
                                            @if ($tool->is_active)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-secondary">Hidden</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ url('/'.$tool->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                                            <a href="{{ route('admin.image-styles.edit', $tool) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('admin.image-styles.destroy', $tool) }}" class="d-inline" onsubmit="return confirm('Delete this image style prompt?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">No image style prompts found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $tools->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
