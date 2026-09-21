@extends('admin.layout', ['title' => 'Tool Categories', 'pageHeading' => 'Tool Categories'])

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex align-items-center flex-wrap mb-3">
                            <h4 class="mb-0 mr-3">All Tool Categories</h4>
                            <button type="button" class="btn btn-success d-flex align-items-center mb-1 mr-2" id="btnGenerateAllCategorySeo" onclick="startBulkCategorySeoGeneration()">
                                <i class="las la-magic mr-1" style="font-size: 18px;"></i> Generate SEO Content for All Categories
                            </button>
                            <button type="button" class="btn btn-info d-flex align-items-center mb-1 text-white" id="btnGenerateAllCategorySchema" onclick="generateAllCategoriesSchemaBulk()" style="background:#0ea5e9; border-color:#0284c7;">
                                <i class="las la-project-diagram mr-1" style="font-size: 18px;"></i> Generate Schema for All Categories
                            </button>
                        </div>
                        <form method="GET" action="{{ route('admin.categories.index') }}" class="d-flex align-items-center mb-3">
                            <input type="text" name="q" value="{{ $search }}" class="form-control mr-2" placeholder="Search categories...">
                            <button class="btn btn-primary" type="submit">Search</button>
                        </form>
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
                                    <th>Category Name</th>
                                    <th>Slug / Key</th>
                                    <th>Tools Count</th>
                                    <th>
                                        @php
                                            $viewsDirection = ($sort === 'views' && $direction === 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('admin.categories.index', array_merge(request()->query(), ['sort' => 'views', 'direction' => $viewsDirection])) }}" class="text-dark d-inline-flex align-items-center" title="Click to sort by views">
                                            <span>Views</span>
                                            @if ($sort === 'views')
                                                <i class="las la-sort-{{ $direction === 'desc' ? 'down' : 'up' }} ml-1 font-size-16 text-primary"></i>
                                            @else
                                                <i class="las la-sort ml-1 text-muted"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>SEO Status</th>
                                    <th>Sort Order</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $cat)
                                    @php
                                        $hasSeo = !empty($cat->seo_title) && !empty($cat->seo_description) && !empty($cat->rich_content);
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $cat->label }}</strong>
                                            @if($cat->description)
                                                <small class="d-block text-muted text-truncate" style="max-width: 280px;">{{ $cat->description }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <code>/{{ $cat->key }}</code>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.tools.index', ['category' => $cat->id]) }}" class="badge badge-primary font-size-12 px-2 py-1" title="View all tools in {{ $cat->label }}">
                                                {{ $cat->tools_count }} tools <i class="las la-arrow-right ml-1"></i>
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge badge-light font-size-13 px-2 py-1 border">
                                                <i class="las la-eye text-primary mr-1"></i>{{ number_format($cat->views ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($hasSeo)
                                                <span class="badge badge-success"><i class="las la-check-circle"></i> Complete</span>
                                            @else
                                                <span class="badge badge-warning text-dark"><i class="las la-exclamation-circle"></i> Needs SEO</span>
                                            @endif
                                        </td>
                                        <td>{{ $cat->sort_order }}</td>
                                        <td class="text-right text-nowrap">
                                            <a href="{{ url('/'.$cat->key) }}" target="_blank" class="btn btn-sm btn-outline-secondary mr-1" title="View Public Category Page">
                                                <i class="las la-external-link-alt"></i> View
                                            </a>
                                            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="las la-edit"></i> Edit &amp; SEO
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No categories found.</td>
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

    <!-- Bulk Category SEO Generation Modal -->
    <div class="modal fade" id="bulkCategorySeoModal" tabindex="-1" role="dialog" aria-labelledby="bulkCategorySeoModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header bg-primary text-white p-3">
                    <h5 class="modal-title text-white d-flex align-items-center" id="bulkCategorySeoModalLabel">
                        <i class="las la-magic mr-2" style="font-size: 22px;"></i> AI Bulk Category SEO &amp; Rich Guide Generator
                    </h5>
                    <button type="button" class="close text-white" id="modalCloseBtn" data-dismiss="modal" aria-label="Close" style="display: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div id="bulkCategoryPreStart">
                        <p class="text-muted" style="font-size: 14.5px;">
                            This will automatically generate and update high-performance SEO meta tags, social sharing metadata, and comprehensive 600+ word rich HTML guides for all tool categories.
                        </p>
                        <ul class="text-secondary mb-4" style="font-size: 13.5px; line-height: 1.8;">
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>High-CTR Category Titles &amp; Meta Descriptions</strong> tailored for search engines</li>
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>Targeted Keyword Clusters</strong> for category hub ranking</li>
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>600+ Word Comprehensive Rich HTML Guides</strong> with automated cross-tool internal links</li>
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>Open Graph &amp; Twitter Cards</strong> for social platforms</li>
                        </ul>

                        <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center justify-content-between" style="border-radius: 8px;">
                            <div>
                                <strong><i class="las la-filter mr-1"></i> Smart Skip Filter:</strong>
                                <span class="text-muted font-size-13 d-block">Only process categories where SEO metadata or rich content is missing.</span>
                            </div>
                            <div class="custom-control custom-checkbox custom-checkbox-color-check ml-3">
                                <input type="checkbox" class="custom-control-input bg-success" id="chkCategoryOnlyMissing" checked>
                                <label class="custom-control-label font-weight-bold" for="chkCategoryOnlyMissing">Skip Existing</label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-success px-4" id="btnStartCategoryBulkProcess" onclick="executeBulkCategorySeo()">
                                <i class="las la-play mr-1"></i> Start Processing All Categories
                            </button>
                        </div>
                    </div>

                    <div id="bulkCategoryProgressArea" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong id="catProgressStatusText" class="text-dark">Preparing categories queue...</strong>
                            <span id="catProgressCountText" class="badge badge-primary font-size-14">0 / 0</span>
                        </div>
                        <div class="progress mb-3" style="height: 12px; border-radius: 6px;">
                            <div id="catBulkProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;"></div>
                        </div>

                        <div class="border rounded p-3 bg-light" style="max-height: 240px; overflow-y: auto; font-family: monospace; font-size: 12.5px;" id="catBulkConsoleLog">
                            <div class="text-muted">[System] Ready to start category batch processing...</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">Please keep this browser window open while generating.</small>
                            <button type="button" class="btn btn-secondary" id="btnCancelCatBulk" onclick="cancelCatBulkProcessing()" style="display: none;">Cancel</button>
                            <button type="button" class="btn btn-primary" id="btnFinishCatBulk" data-dismiss="modal" style="display: none;" onclick="window.location.reload()">Done &amp; Refresh</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let catBulkQueue = [];
        let catCurrentIndex = 0;
        let catIsCancelled = false;

        function startBulkCategorySeoGeneration() {
            $('#bulkCategorySeoModal').modal('show');
            document.getElementById('bulkCategoryPreStart').style.display = 'block';
            document.getElementById('bulkCategoryProgressArea').style.display = 'none';
            document.getElementById('modalCloseBtn').style.display = 'block';
            catIsCancelled = false;
        }

        async function executeBulkCategorySeo() {
            const onlyMissing = document.getElementById('chkCategoryOnlyMissing').checked;
            document.getElementById('bulkCategoryPreStart').style.display = 'none';
            document.getElementById('bulkCategoryProgressArea').style.display = 'block';
            document.getElementById('modalCloseBtn').style.display = 'none';
            document.getElementById('btnCancelCatBulk').style.display = 'inline-block';
            document.getElementById('btnFinishCatBulk').style.display = 'none';
            
            const logBox = document.getElementById('catBulkConsoleLog');
            logBox.innerHTML = '<div class="text-info">[Info] Querying categories from server (Filter: ' + (onlyMissing ? 'Only missing SEO' : 'All categories') + ')...</div>';

            try {
                const response = await fetch('{{ route("admin.categories.generate-all-seo") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        only_missing: onlyMissing ? 1 : 0
                    })
                });

                const data = await response.json();
                if (!data.ok || !data.categories) {
                    logBox.innerHTML += `<div class="text-danger">[Error] ${data.message || 'Failed to fetch categories queue.'}</div>`;
                    document.getElementById('btnCancelCatBulk').style.display = 'none';
                    document.getElementById('modalCloseBtn').style.display = 'block';
                    return;
                }

                catBulkQueue = data.categories;
                catCurrentIndex = 0;
                updateCatProgressBar(0, catBulkQueue.length);
                
                if (catBulkQueue.length === 0) {
                    logBox.innerHTML += `<div class="text-success font-weight-bold">[Up-to-Date] Great! All categories already have complete SEO content generated. Nothing to do!</div>`;
                    document.getElementById('catProgressStatusText').innerText = 'All categories are up to date.';
                    document.getElementById('btnCancelCatBulk').style.display = 'none';
                    document.getElementById('btnFinishCatBulk').style.display = 'inline-block';
                    document.getElementById('modalCloseBtn').style.display = 'block';
                    return;
                }

                logBox.innerHTML += `<div class="text-success">[Success] Found ${catBulkQueue.length} categories requiring SEO generation. Beginning processing...</div>`;

                processNextCategory();
            } catch (err) {
                logBox.innerHTML += `<div class="text-danger">[Error] Network error: ${err.message}</div>`;
                document.getElementById('btnCancelCatBulk').style.display = 'none';
                document.getElementById('modalCloseBtn').style.display = 'block';
            }
        }

        async function processNextCategory() {
            if (catIsCancelled) {
                appendCatLog('<span class="text-warning">[Cancelled] Process stopped by user.</span>');
                document.getElementById('btnCancelCatBulk').style.display = 'none';
                document.getElementById('btnFinishCatBulk').style.display = 'inline-block';
                return;
            }

            if (catCurrentIndex >= catBulkQueue.length) {
                document.getElementById('catProgressStatusText').innerText = 'Complete! All categories updated.';
                appendCatLog('<div class="text-success font-weight-bold">[Finished] All categories successfully generated and saved!</div>');
                document.getElementById('btnCancelCatBulk').style.display = 'none';
                document.getElementById('btnFinishCatBulk').style.display = 'inline-block';
                document.getElementById('modalCloseBtn').style.display = 'block';
                return;
            }

            const category = catBulkQueue[catCurrentIndex];
            document.getElementById('catProgressStatusText').innerText = `Generating SEO for "${category.label}"...`;
            appendCatLog(`[${catCurrentIndex + 1}/${catBulkQueue.length}] Generating complete SEO &amp; Rich Guide for <strong>${category.label}</strong> (/` + category.key + `)...`);

            try {
                const response = await fetch('{{ route("admin.categories.generate-all-seo") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        category_id: category.id,
                        force: true
                    })
                });

                const data = await response.json();
                if (data.ok) {
                    if (data.skipped) {
                        appendCatLog(`<span class="text-muted">&#10003; ${data.message}</span>`);
                    } else {
                        appendCatLog(`<span class="text-success">&#10004; Successfully generated &amp; saved SEO for "${category.label}".</span>`);
                    }
                } else {
                    appendCatLog(`<span class="text-danger">&#10008; Failed for "${category.label}": ${data.message || 'Server error'}</span>`);
                }
            } catch (err) {
                appendCatLog(`<span class="text-danger">&#10008; Network error on "${category.label}": ${err.message}</span>`);
            }

            catCurrentIndex++;
            updateCatProgressBar(catCurrentIndex, catBulkQueue.length);
            setTimeout(processNextCategory, 600);
        }

        function updateCatProgressBar(current, total) {
            const percent = total > 0 ? Math.round((current / total) * 100) : 0;
            const bar = document.getElementById('catBulkProgressBar');
            if (bar) {
                bar.style.width = percent + '%';
                bar.innerText = percent + '%';
            }
            const countLabel = document.getElementById('catProgressCountText');
            if (countLabel) {
                countLabel.innerText = `${current} / ${total}`;
            }
        }

        function appendCatLog(htmlMsg) {
            const logBox = document.getElementById('catBulkConsoleLog');
            if (logBox) {
                logBox.innerHTML += `<div>${htmlMsg}</div>`;
                logBox.scrollTop = logBox.scrollHeight;
            }
        }

        function cancelCatBulkProcessing() {
            catIsCancelled = true;
            document.getElementById('catProgressStatusText').innerText = 'Cancelling...';
        }

        async function generateAllCategoriesSchemaBulk() {
            if (!confirm('This will generate and update Schema.org JSON-LD (CollectionPage, ItemList, Breadcrumbs, FAQPage) for ALL categories in the database. Proceed?')) {
                return;
            }

            const btn = document.getElementById('btnGenerateAllCategorySchema');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="las la-spinner fa-spin mr-1"></i> Generating Category Schemas...';

            try {
                const response = await fetch('{{ route("admin.categories.bulk-generate-schema") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ overwrite: true })
                });

                const data = await response.json();
                btn.disabled = false;
                btn.innerHTML = originalHtml;

                if (data.ok) {
                    alert(data.message || 'Category Schema generated successfully!');
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate category schemas.'));
                }
            } catch (err) {
                console.error('Bulk category schema error:', err);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                alert('Connection error occurred while generating category schemas.');
            }
        }
    </script>
@endsection
