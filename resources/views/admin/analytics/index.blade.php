@extends('admin.layout', ['title' => 'Analytics & Traffic Insights', 'pageHeading' => 'Analytics & Insights'])

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush

@section('content')
    <!-- Top Summary KPI Cards -->
    <div class="row">
        <div class="col-md-6 col-lg-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height border-left border-primary" style="border-left-width: 4px !important;">
                <div class="iq-card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted text-uppercase font-size-12 font-weight-bold tracking-wider">Total Views</span>
                            <h3 class="mb-0 text-primary font-weight-bold mt-1">{{ number_format($overallTotalViews) }}</h3>
                            <small class="text-muted">Across all pages</small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(37, 99, 235, 0.1);">
                            <i class="las la-chart-pie text-primary font-size-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height border-left border-success" style="border-left-width: 4px !important;">
                <div class="iq-card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted text-uppercase font-size-12 font-weight-bold tracking-wider">Tools Views</span>
                            <h3 class="mb-0 text-success font-weight-bold mt-1">{{ number_format($totalToolViews) }}</h3>
                            <small class="text-muted">{{ number_format($totalToolsCount) }} Total Tools</small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(16, 185, 129, 0.1);">
                            <i class="las la-tools text-success font-size-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height border-left border-info" style="border-left-width: 4px !important;">
                <div class="iq-card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted text-uppercase font-size-12 font-weight-bold tracking-wider">Categories Views</span>
                            <h3 class="mb-0 text-info font-weight-bold mt-1">{{ number_format($totalCategoryViews) }}</h3>
                            <small class="text-muted">{{ number_format($totalCategoriesCount) }} Categories</small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(14, 165, 233, 0.1);">
                            <i class="las la-folder-open text-info font-size-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height border-left border-warning" style="border-left-width: 4px !important;">
                <div class="iq-card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="text-muted text-uppercase font-size-12 font-weight-bold tracking-wider">Blogs Views</span>
                            <h3 class="mb-0 text-warning font-weight-bold mt-1">{{ number_format($totalBlogViews) }}</h3>
                            <small class="text-muted">{{ number_format($totalBlogsCount) }} Articles</small>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: rgba(245, 158, 11, 0.1);">
                            <i class="las la-newspaper text-warning font-size-24"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- Views Analytics Chart with Interactive Filters -->
    <div class="row">
        <div class="col-12">
            <div class="iq-card shadow-sm border-0 mb-4" style="border-radius: 14px;">
                <div class="iq-card-header d-flex justify-content-between align-items-center flex-wrap py-3 px-4 border-bottom">
                    <div class="iq-header-title mb-2 mb-md-0">
                        <h5 class="card-title mb-0 d-flex align-items-center font-weight-bold text-dark">
                            <i class="las la-chart-bar text-primary mr-2 font-size-24"></i> Traffic &amp; Views Trend Chart
                        </h5>
                        <small class="text-muted">Breakdown of most visited items across the site</small>
                    </div>

                    <!-- Time Range & Series Controls -->
                    <form method="GET" action="{{ route('admin.analytics.index') }}" id="chartFilterForm" class="d-flex align-items-center flex-wrap">
                        <input type="hidden" name="type" value="{{ $type }}">
                        @if ($selectedCategory) <input type="hidden" name="category" value="{{ $selectedCategory }}"> @endif
                        @if ($minViews) <input type="hidden" name="min_views" value="{{ $minViews }}"> @endif
                        @if ($search) <input type="hidden" name="q" value="{{ $search }}"> @endif
                        @if ($sort) <input type="hidden" name="sort" value="{{ $sort }}"> @endif
                        @if ($direction) <input type="hidden" name="direction" value="{{ $direction }}"> @endif

                        <!-- Filter by Date Range -->
                        <div class="d-flex align-items-center mr-3 mb-2 mb-md-0">
                            <span class="text-muted font-size-13 mr-2 font-weight-bold"><i class="las la-calendar mr-1"></i>Range:</span>
                            <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                <label class="btn btn-sm btn-outline-primary @if($chartDays === 7) active @endif">
                                    <input type="radio" name="chart_days" value="7" @checked($chartDays === 7) onchange="this.form.submit()"> 7 Days
                                </label>
                                <label class="btn btn-sm btn-outline-primary @if($chartDays === 14) active @endif">
                                    <input type="radio" name="chart_days" value="14" @checked($chartDays === 14) onchange="this.form.submit()"> 14 Days
                                </label>
                                <label class="btn btn-sm btn-outline-primary @if($chartDays === 30) active @endif">
                                    <input type="radio" name="chart_days" value="30" @checked($chartDays === 30) onchange="this.form.submit()"> 30 Days
                                </label>
                                <label class="btn btn-sm btn-outline-primary @if($chartDays === 60) active @endif">
                                    <input type="radio" name="chart_days" value="60" @checked($chartDays === 60) onchange="this.form.submit()"> 60 Days
                                </label>
                            </div>
                        </div>

                        <!-- Series Toggle / Legend Quick Controls -->
                        <div class="d-flex align-items-center mb-2 mb-md-0">
                            <span class="badge badge-warning text-dark mr-2 px-2 py-1 font-size-12" style="cursor: pointer;" onclick="toggleDataset(0)">
                                <span class="d-inline-block rounded-circle mr-1" style="width: 8px; height: 8px; background-color: #f59e0b;"></span> Total Views
                            </span>
                            <span class="badge badge-info mr-2 px-2 py-1 font-size-12" style="cursor: pointer;" onclick="toggleDataset(1)">
                                <span class="d-inline-block rounded-circle mr-1" style="width: 8px; height: 8px; background-color: #38bdf8;"></span> Tools
                            </span>
                            <span class="badge badge-success mr-2 px-2 py-1 font-size-12" style="cursor: pointer;" onclick="toggleDataset(2)">
                                <span class="d-inline-block rounded-circle mr-1" style="width: 8px; height: 8px; background-color: #10b981;"></span> Categories
                            </span>
                            <span class="badge badge-secondary px-2 py-1 font-size-12" style="cursor: pointer;" onclick="toggleDataset(3)">
                                <span class="d-inline-block rounded-circle mr-1" style="width: 8px; height: 8px; background-color: #a855f7;"></span> Blogs
                            </span>
                        </div>
                    </form>
                </div>

                <div class="iq-card-body p-4">
                    <div style="position: relative; height: 320px; width: 100%;">
                        <canvas id="viewsAnalyticsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaderboard / Top Performer Highlights -->
    <div class="row">
        <div class="col-lg-4">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height shadow-sm">
                <div class="iq-card-header d-flex justify-content-between align-items-center">
                    <div class="iq-header-title">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="las la-trophy text-warning mr-2 font-size-20"></i> Top Visited Tools
                        </h5>
                    </div>
                    <a href="{{ route('admin.analytics.index', ['type' => 'tools', 'sort' => 'views', 'direction' => 'desc']) }}" class="badge badge-light font-size-12">View All</a>
                </div>
                <div class="iq-card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($topTools as $t)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 border-top-0">
                                <div class="text-truncate mr-2" style="max-width: 210px;">
                                    <strong class="d-block text-truncate font-size-13 text-dark">{{ $t->label }}</strong>
                                    <small class="text-muted"><code>/{{ $t->slug }}</code></small>
                                </div>
                                <span class="badge badge-primary px-2 py-1 font-size-12">
                                    <i class="las la-eye mr-1"></i>{{ number_format($t->views) }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-3">No tool views recorded yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height shadow-sm">
                <div class="iq-card-header d-flex justify-content-between align-items-center">
                    <div class="iq-header-title">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="las la-folder text-info mr-2 font-size-20"></i> Top Categories
                        </h5>
                    </div>
                    <a href="{{ route('admin.analytics.index', ['type' => 'categories', 'sort' => 'views', 'direction' => 'desc']) }}" class="badge badge-light font-size-12">View All</a>
                </div>
                <div class="iq-card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($topCategories as $c)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 border-top-0">
                                <div class="text-truncate mr-2" style="max-width: 210px;">
                                    <strong class="d-block text-truncate font-size-13 text-dark">{{ $c->label }}</strong>
                                    <small class="text-muted">{{ $c->tools_count }} tools</small>
                                </div>
                                <span class="badge badge-info px-2 py-1 font-size-12">
                                    <i class="las la-eye mr-1"></i>{{ number_format($c->views) }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-3">No category views recorded yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="iq-card iq-card-block iq-card-stretch iq-card-height shadow-sm">
                <div class="iq-card-header d-flex justify-content-between align-items-center">
                    <div class="iq-header-title">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="las la-newspaper text-warning mr-2 font-size-20"></i> Top Read Blogs
                        </h5>
                    </div>
                    <a href="{{ route('admin.analytics.index', ['type' => 'blogs', 'sort' => 'views', 'direction' => 'desc']) }}" class="badge badge-light font-size-12">View All</a>
                </div>
                <div class="iq-card-body p-0">
                    <ul class="list-group list-group-flush">
                        @forelse ($topBlogs as $b)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-3 py-2 border-top-0">
                                <div class="text-truncate mr-2" style="max-width: 210px;">
                                    <strong class="d-block text-truncate font-size-13 text-dark">{{ $b->title }}</strong>
                                    <small class="text-muted"><code>/blog/{{ $b->slug }}</code></small>
                                </div>
                                <span class="badge badge-warning text-dark px-2 py-1 font-size-12">
                                    <i class="las la-eye mr-1"></i>{{ number_format($b->views) }}
                                </span>
                            </li>
                        @empty
                            <li class="list-group-item text-center text-muted py-3">No blog views recorded yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Filter Controls & Analytics Breakdown Table -->
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card">
                <div class="iq-card-body">
                    <!-- Section Heading & Filter Form -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <div>
                            <h4 class="mb-1 font-weight-bold">Traffic &amp; Views Breakdown</h4>
                            <p class="text-muted mb-0 font-size-13">Filter and sort view counts for individual tools, categories, and articles.</p>
                        </div>
                    </div>

                    <!-- Comprehensive Filter Bar -->
                    <form method="GET" action="{{ route('admin.analytics.index') }}" class="p-3 bg-light rounded mb-4 border">
                        <input type="hidden" name="chart_days" value="{{ $chartDays }}">

                        <div class="row align-items-end">
                            <!-- Type Filter Tabs -->
                            <div class="col-md-3 mb-3 mb-md-0">
                                <label class="font-weight-bold font-size-13 text-dark mb-1"><i class="las la-layer-group mr-1"></i> View Entity Type</label>
                                <select name="type" class="form-control" onchange="this.form.submit()">
                                    <option value="tools" @selected($type === 'tools')>Tools (Individual Pages)</option>
                                    <option value="categories" @selected($type === 'categories')>Categories (Hub Pages)</option>
                                    <option value="blogs" @selected($type === 'blogs')>Blogs (Articles)</option>
                                </select>
                            </div>

                            <!-- Category Filter (Visible when tools selected) -->
                            @if ($type === 'tools')
                                <div class="col-md-3 mb-3 mb-md-0">
                                    <label class="font-weight-bold font-size-13 text-dark mb-1"><i class="las la-filter mr-1"></i> Filter by Category</label>
                                    <select name="category" class="form-control" onchange="this.form.submit()">
                                        <option value="">All Categories</option>
                                        @foreach ($categoriesList as $cat)
                                            <option value="{{ $cat->id }}" @selected((int) $selectedCategory === (int) $cat->id)>
                                                {{ $cat->label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <!-- Min Views Filter -->
                            <div class="col-md-2 mb-3 mb-md-0">
                                <label class="font-weight-bold font-size-13 text-dark mb-1"><i class="las la-eye mr-1"></i> Minimum Views</label>
                                <select name="min_views" class="form-control" onchange="this.form.submit()">
                                    <option value="">Any views (&gt;= 0)</option>
                                    <option value="1" @selected((string)$minViews === '1')>&gt;= 1 view</option>
                                    <option value="10" @selected((string)$minViews === '10')>&gt;= 10 views</option>
                                    <option value="50" @selected((string)$minViews === '50')>&gt;= 50 views</option>
                                    <option value="100" @selected((string)$minViews === '100')>&gt;= 100 views</option>
                                    <option value="500" @selected((string)$minViews === '500')>&gt;= 500 views</option>
                                </select>
                            </div>

                            <!-- Search Input -->
                            <div class="{{ $type === 'tools' ? 'col-md-3' : 'col-md-4' }} mb-3 mb-md-0">
                                <label class="font-weight-bold font-size-13 text-dark mb-1"><i class="las la-search mr-1"></i> Search Query</label>
                                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Search by name, slug...">
                            </div>

                            <!-- Submit & Reset Buttons -->
                            <div class="{{ $type === 'tools' ? 'col-md-1' : 'col-md-3' }} d-flex">
                                <button type="submit" class="btn btn-primary mr-2" title="Apply Filters">
                                    <i class="las la-search"></i>
                                </button>
                                <a href="{{ route('admin.analytics.index', ['type' => $type, 'chart_days' => $chartDays]) }}" class="btn btn-outline-secondary" title="Reset Filters">
                                    <i class="las la-redo-alt"></i>
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Breakdown Table -->
                    <div class="table-responsive">
                        <table class="table mb-0 table-borderless table-striped">
                            <thead>
                                <tr>
                                    @if ($type === 'tools')
                                        <th>Platform / Category</th>
                                        <th>
                                            @php $nameDir = ($sort === 'name' && $direction === 'asc') ? 'desc' : 'asc'; @endphp
                                            <a href="{{ route('admin.analytics.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => $nameDir])) }}" class="text-dark d-inline-flex align-items-center">
                                                <span>Tool Name</span>
                                                @if ($sort === 'name')
                                                    <i class="las la-sort-{{ $direction === 'desc' ? 'down' : 'up' }} ml-1 font-size-14 text-primary"></i>
                                                @else
                                                    <i class="las la-sort ml-1 text-muted"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>Slug / URL</th>
                                        <th>
                                            @php $vDir = ($sort === 'views' && $direction === 'desc') ? 'asc' : 'desc'; @endphp
                                            <a href="{{ route('admin.analytics.index', array_merge(request()->query(), ['sort' => 'views', 'direction' => $vDir])) }}" class="text-dark d-inline-flex align-items-center">
                                                <span>Views Count</span>
                                                @if ($sort === 'views')
                                                    <i class="las la-sort-{{ $direction === 'desc' ? 'down' : 'up' }} ml-1 font-size-14 text-primary"></i>
                                                @else
                                                    <i class="las la-sort ml-1 text-muted"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>Status</th>
                                        <th class="text-right">Actions</th>
                                    @elseif ($type === 'categories')
                                        <th>
                                            @php $nameDir = ($sort === 'name' && $direction === 'asc') ? 'desc' : 'asc'; @endphp
                                            <a href="{{ route('admin.analytics.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => $nameDir])) }}" class="text-dark d-inline-flex align-items-center">
                                                <span>Category Name</span>
                                                @if ($sort === 'name')
                                                    <i class="las la-sort-{{ $direction === 'desc' ? 'down' : 'up' }} ml-1 font-size-14 text-primary"></i>
                                                @else
                                                    <i class="las la-sort ml-1 text-muted"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>Slug / Key</th>
                                        <th>Tools In Category</th>
                                        <th>
                                            @php $vDir = ($sort === 'views' && $direction === 'desc') ? 'asc' : 'desc'; @endphp
                                            <a href="{{ route('admin.analytics.index', array_merge(request()->query(), ['sort' => 'views', 'direction' => $vDir])) }}" class="text-dark d-inline-flex align-items-center">
                                                <span>Views Count</span>
                                                @if ($sort === 'views')
                                                    <i class="las la-sort-{{ $direction === 'desc' ? 'down' : 'up' }} ml-1 font-size-14 text-primary"></i>
                                                @else
                                                    <i class="las la-sort ml-1 text-muted"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th class="text-right">Actions</th>
                                    @else
                                        <th>
                                            @php $nameDir = ($sort === 'name' && $direction === 'asc') ? 'desc' : 'asc'; @endphp
                                            <a href="{{ route('admin.analytics.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => $nameDir])) }}" class="text-dark d-inline-flex align-items-center">
                                                <span>Article Title</span>
                                                @if ($sort === 'name')
                                                    <i class="las la-sort-{{ $direction === 'desc' ? 'down' : 'up' }} ml-1 font-size-14 text-primary"></i>
                                                @else
                                                    <i class="las la-sort ml-1 text-muted"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>Slug</th>
                                        <th>Status</th>
                                        <th>
                                            @php $vDir = ($sort === 'views' && $direction === 'desc') ? 'asc' : 'desc'; @endphp
                                            <a href="{{ route('admin.analytics.index', array_merge(request()->query(), ['sort' => 'views', 'direction' => $vDir])) }}" class="text-dark d-inline-flex align-items-center">
                                                <span>Views Count</span>
                                                @if ($sort === 'views')
                                                    <i class="las la-sort-{{ $direction === 'desc' ? 'down' : 'up' }} ml-1 font-size-14 text-primary"></i>
                                                @else
                                                    <i class="las la-sort ml-1 text-muted"></i>
                                                @endif
                                            </a>
                                        </th>
                                        <th>Published At</th>
                                        <th class="text-right">Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @if ($type === 'tools')
                                    @forelse ($items as $tool)
                                        <tr>
                                            <td>
                                                <span class="badge badge-secondary">{{ $tool->platform?->label ?? '-' }}</span>
                                            </td>
                                            <td>
                                                <strong>{{ $tool->label }}</strong>
                                            </td>
                                            <td><code>/{{ $tool->slug }}</code></td>
                                            <td>
                                                <span class="badge badge-light font-size-13 px-2 py-1 border">
                                                    <i class="las la-eye text-primary mr-1"></i>{{ number_format($tool->views ?? 0) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($tool->is_active)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-secondary">Hidden</span>
                                                @endif
                                            </td>
                                            <td class="text-right text-nowrap">
                                                <a href="{{ url('/' . ltrim($tool->slug, '/')) }}" target="_blank" class="btn btn-sm btn-outline-secondary mr-1" title="View Tool Page">
                                                    <i class="las la-external-link-alt"></i>
                                                </a>
                                                <a href="{{ route('admin.tools.edit', $tool) }}" class="btn btn-sm btn-outline-primary" title="Edit Tool">
                                                    <i class="las la-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">No tools matching your filter criteria found.</td>
                                        </tr>
                                    @endforelse
                                @elseif ($type === 'categories')
                                    @forelse ($items as $cat)
                                        <tr>
                                            <td>
                                                <strong>{{ $cat->label }}</strong>
                                            </td>
                                            <td><code>/{{ $cat->key }}</code></td>
                                            <td>
                                                <span class="badge badge-info">{{ $cat->tools_count }} tools</span>
                                            </td>
                                            <td>
                                                <span class="badge badge-light font-size-13 px-2 py-1 border">
                                                    <i class="las la-eye text-info mr-1"></i>{{ number_format($cat->views ?? 0) }}
                                                </span>
                                            </td>
                                            <td class="text-right text-nowrap">
                                                <a href="{{ url('/' . ltrim($cat->key, '/')) }}" target="_blank" class="btn btn-sm btn-outline-secondary mr-1" title="View Category Page">
                                                    <i class="las la-external-link-alt"></i>
                                                </a>
                                                <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary" title="Edit Category">
                                                    <i class="las la-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-4">No categories matching your filter criteria found.</td>
                                        </tr>
                                    @endforelse
                                @else
                                    @forelse ($items as $blog)
                                        <tr>
                                            <td>
                                                <strong>{{ $blog->title }}</strong>
                                            </td>
                                            <td><code>/blog/{{ $blog->slug }}</code></td>
                                            <td>
                                                @if ($blog->is_published)
                                                    <span class="badge badge-success">Published</span>
                                                @else
                                                    <span class="badge badge-secondary">Draft</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge badge-light font-size-13 px-2 py-1 border">
                                                    <i class="las la-eye text-warning mr-1"></i>{{ number_format($blog->views ?? 0) }}
                                                </span>
                                            </td>
                                            <td>{{ $blog->created_at->format('M d, Y') }}</td>
                                            <td class="text-right text-nowrap">
                                                <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="btn btn-sm btn-outline-secondary mr-1" title="View Blog Page">
                                                    <i class="las la-external-link-alt"></i>
                                                </a>
                                                <a href="{{ route('admin.blogs.edit', $blog) }}" class="btn btn-sm btn-outline-primary" title="Edit Blog">
                                                    <i class="las la-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">No blog articles matching your filter criteria found.</td>
                                        </tr>
                                    @endforelse
                                @endif
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                        <small class="text-muted">Showing page {{ $items->currentPage() }} of {{ $items->lastPage() }} (Total: {{ $items->total() }})</small>
                        {{ $items->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const chartLabels = {!! json_encode($chartLabels) !!};
    const seriesTotal = {!! json_encode($chartSeriesTotal) !!};
    const seriesTools = {!! json_encode($chartSeriesTools) !!};
    const seriesCategories = {!! json_encode($chartSeriesCategories) !!};
    const seriesBlogs = {!! json_encode($chartSeriesBlogs) !!};

    let viewsChart = null;

    function initViewsChart() {
        const ctx = document.getElementById('viewsAnalyticsChart');
        if (!ctx) return;

        if (viewsChart) {
            viewsChart.destroy();
        }

        const config = {
            type: 'line',
            data: {
                labels: chartLabels.length > 0 ? chartLabels : ['No Data'],
                datasets: [
                    {
                        label: 'Total Views',
                        data: seriesTotal,
                        borderColor: '#f59e0b', // Amber / Orange (top peak line in screenshot 2)
                        backgroundColor: 'rgba(245, 158, 11, 0.08)',
                        pointBackgroundColor: '#f59e0b',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 1.5,
                        pointRadius: 3.5,
                        pointHoverRadius: 6,
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: false
                    },
                    {
                        label: 'Tool Views',
                        data: seriesTools,
                        borderColor: '#38bdf8', // Sky Blue (mid line in screenshot 2)
                        backgroundColor: 'rgba(56, 189, 248, 0.08)',
                        pointBackgroundColor: '#38bdf8',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 1.5,
                        pointRadius: 3.5,
                        pointHoverRadius: 6,
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: false
                    },
                    {
                        label: 'Category Views',
                        data: seriesCategories,
                        borderColor: '#10b981', // Emerald Green (bottom line in screenshot 2)
                        backgroundColor: 'rgba(16, 185, 129, 0.08)',
                        pointBackgroundColor: '#10b981',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 1.5,
                        pointRadius: 3.5,
                        pointHoverRadius: 6,
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: false
                    },
                    {
                        label: 'Blog Views',
                        data: seriesBlogs,
                        borderColor: '#a855f7', // Purple
                        backgroundColor: 'rgba(168, 85, 247, 0.08)',
                        pointBackgroundColor: '#a855f7',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 1.5,
                        pointRadius: 3.5,
                        pointHoverRadius: 6,
                        borderWidth: 2,
                        tension: 0.35,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        align: 'end',
                        labels: {
                            boxWidth: 12,
                            boxHeight: 12,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: { size: 12, weight: '500' },
                            padding: 16
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        padding: 12,
                        titleFont: { size: 13, weight: '600' },
                        bodyFont: { size: 12 },
                        cornerRadius: 8,
                        boxPadding: 4,
                        callbacks: {
                            label: function(context) {
                                const val = context.raw || 0;
                                return ' ' + context.dataset.label + ': ' + val.toLocaleString() + ' views';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { size: 11, weight: '500' },
                            color: '#64748b',
                            maxRotation: 40,
                            minRotation: 0
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(226, 232, 240, 0.6)',
                            borderDash: [4, 4]
                        },
                        ticks: {
                            font: { size: 11 },
                            color: '#64748b',
                            precision: 0
                        }
                    }
                }
            }
        };

        viewsChart = new Chart(ctx, config);
    }

    function toggleDataset(index) {
        if (!viewsChart) return;
        const meta = viewsChart.getDatasetMeta(index);
        meta.hidden = meta.hidden === null ? !viewsChart.data.datasets[index].hidden : null;
        viewsChart.update();
    }

    document.addEventListener('DOMContentLoaded', function() {
        initViewsChart();
    });
</script>
@endpush
