@extends('admin.layout', ['title' => 'Image Style Categories', 'pageHeading' => 'Image Style Categories'])

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-3">
                            <h4 class="mb-1">All Image Style Categories</h4>
                            <p class="text-muted mb-0">Manage the tool name and tool URL used by image style prompt buttons.</p>
                        </div>
                        <div class="d-flex align-items-center flex-wrap mb-3">
                            <form method="GET" action="{{ route('admin.image-style-categories.index') }}" class="d-flex align-items-center mr-2 mb-2">
                                <input type="text" name="q" value="{{ $search }}" class="form-control mr-2" placeholder="Search categories...">
                                <button class="btn btn-primary" type="submit">Search</button>
                            </form>
                            <a href="{{ route('admin.image-styles.index') }}" class="btn btn-outline-primary mb-2 mr-2">View Prompts</a>
                            <a href="{{ route('admin.image-style-categories.create') }}" class="btn btn-success mb-2">Add Category</a>
                        </div>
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

                    <div class="table-responsive">
                        <table class="table mb-0 table-borderless">
                            <thead>
                                <tr>
                                    <th>Tool Name</th>
                                    <th>Tool URL</th>
                                    <th>Used By</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                    <tr>
                                        <td class="font-weight-bold">{{ $category->tool_name }}</td>
                                        <td>
                                            <a href="{{ preg_match('/^\//', $category->tool_url) ? url($category->tool_url) : $category->tool_url }}" target="_blank" rel="noopener noreferrer">
                                                {{ \Illuminate\Support\Str::limit($category->tool_url, 80) }}
                                            </a>
                                        </td>
                                        <td><span class="text-muted">{{ $category->tools_count }} prompt(s)</span></td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.image-style-categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('admin.image-style-categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Delete this image style category?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No image style categories found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
