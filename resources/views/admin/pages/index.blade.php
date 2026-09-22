@extends('admin.layout', ['title' => 'Pages Management', 'pageHeading' => 'Pages Management'])

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex align-items-center flex-wrap mb-3" style="gap: 10px;">
                            <h4 class="mb-0 mr-2">All Website Pages</h4>
                            <button type="button" class="btn btn-success d-flex align-items-center text-white font-weight-600" id="btnGenerateAllPageSeoSchema" onclick="startBulkPageSeoGeneration()" style="background:#10b981; border-color:#059669; box-shadow: 0 2px 4px rgba(16,185,129,0.2);">
                                <i class="las la-bolt mr-1" style="font-size: 18px;"></i> Generate SEO &amp; Schema for All Pages
                            </button>
                            <button type="button" class="btn btn-info d-flex align-items-center text-white font-weight-600" id="btnGenerateAllPageSchema" onclick="generateAllPagesSchemaBulk()" style="background:#0ea5e9; border-color:#0284c7; box-shadow: 0 2px 4px rgba(14,165,233,0.2);">
                                <i class="las la-project-diagram mr-1" style="font-size: 18px;"></i> Generate Schema for All Pages
                            </button>
                        </div>
                        <form method="GET" action="{{ route('admin.pages.index') }}" class="d-flex align-items-center mb-3">
                            <input type="text" name="q" value="{{ $search }}" class="form-control mr-2" placeholder="Search pages...">
                            <button class="btn btn-primary" type="submit">Search</button>
                        </form>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table mb-0 table-borderless table-striped">
                            <thead>
                                <tr>
                                    <th>Page Name</th>
                                    <th>Slug / Route Path</th>
                                    <th>
                                        @php
                                            $viewsDirection = ($sort === 'views' && $direction === 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('admin.pages.index', array_merge(request()->query(), ['sort' => 'views', 'direction' => $viewsDirection])) }}" class="text-dark d-inline-flex align-items-center" title="Click to sort by views">
                                            <span>Views</span>
                                            @if ($sort === 'views')
                                                <i class="las la-sort-{{ $direction === 'desc' ? 'down' : 'up' }} ml-1 font-size-16 text-primary"></i>
                                            @else
                                                <i class="las la-sort ml-1 text-muted"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>SEO Status</th>
                                    <th>Schema Status</th>
                                    <th>Sort Order</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pages as $p)
                                    @php
                                        $hasSeo = !empty($p->seo_title) && !empty($p->seo_description);
                                        $hasSchema = !empty($p->schema_markup);
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div style="width:34px; height:34px; border-radius:8px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:16px; margin-right:12px; flex-shrink:0;">
                                                    <i class="las la-file-alt"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $p->name }}</strong>
                                                    @if($p->description)
                                                        <small class="d-block text-muted text-truncate" style="max-width: 320px;">{{ $p->description }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <code class="font-weight-600">{{ $p->path }}</code>
                                        </td>
                                        <td>
                                            <span class="badge badge-light font-size-13 px-2 py-1 border">
                                                <i class="las la-eye text-primary mr-1"></i>{{ number_format($p->views ?? 0) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($hasSeo)
                                                <span class="badge badge-success"><i class="las la-check-circle"></i> Complete</span>
                                            @else
                                                <span class="badge badge-warning text-dark"><i class="las la-exclamation-circle"></i> Needs SEO</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($hasSchema)
                                                <span class="badge badge-primary" style="background:#0ea5e9;"><i class="las la-code"></i> Generated</span>
                                            @else
                                                <span class="badge badge-light border text-muted"><i class="las la-times-circle"></i> Missing</span>
                                            @endif
                                        </td>
                                        <td>{{ $p->sort_order }}</td>
                                        <td class="text-right text-nowrap">
                                            <a href="{{ $p->url }}" target="_blank" class="btn btn-sm btn-outline-secondary mr-1" title="View Public Page">
                                                <i class="las la-external-link-alt"></i> View
                                            </a>
                                            <a href="{{ route('admin.pages.edit', $p) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="las la-edit"></i> Edit &amp; SEO
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">No pages found in database.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        {{ $pages->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Page SEO & Schema Generation Modal -->
    <div class="modal fade" id="bulkPageSeoModal" tabindex="-1" role="dialog" aria-labelledby="bulkPageSeoModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header text-white p-3" style="background: #10b981;">
                    <h5 class="modal-title text-white d-flex align-items-center" id="bulkPageSeoModalLabel">
                        <i class="las la-bolt mr-2" style="font-size: 24px;"></i> Bulk Page SEO &amp; Schema Generator
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" id="modalPageCloseBtn" style="display: none; opacity: 1;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between font-weight-bold mb-1">
                            <span id="pageProgressStatusText" class="text-dark">Preparing pages...</span>
                            <span id="pageProgressCountText" class="text-muted">0 / 0</span>
                        </div>
                        <div class="progress" style="height: 18px; border-radius: 9px; background: #e2e8f0;">
                            <div id="pageBulkProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%; font-size: 11px; font-weight: bold;">0%</div>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark font-size-13 mb-1">Live Processing Log</label>
                        <div id="pageBulkConsoleLog" style="height: 220px; background: #0f172a; color: #38bdf8; font-family: monospace; font-size: 12px; padding: 12px; border-radius: 8px; overflow-y: auto; line-height: 1.6;">
                            <div>[Ready] Click start to generate search-optimized SEO metadata and Schema.org JSON-LD for all website pages...</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-secondary font-weight-bold" id="btnCancelPageBulk" onclick="cancelPageBulkProcessing()">Stop Processing</button>
                    <button type="button" class="btn btn-primary font-weight-bold" id="btnFinishPageBulk" style="display: none;" onclick="window.location.reload()">Done &amp; Refresh Page</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const allPagesQueue = @json($pages->items());
        let pageBulkQueue = [];
        let pageCurrentIndex = 0;
        let pageIsCancelled = false;

        function startBulkPageSeoGeneration() {
            if (!confirm('This will automatically generate high-ranking SEO metadata and structured Schema.org JSON-LD for ALL pages. Would you like to proceed?')) {
                return;
            }

            pageBulkQueue = allPagesQueue;
            pageCurrentIndex = 0;
            pageIsCancelled = false;

            document.getElementById('pageBulkConsoleLog').innerHTML = '';
            appendPageLog('<span class="text-success font-weight-bold">[Initiating] Started Bulk SEO &amp; Schema Generator for ' + pageBulkQueue.length + ' pages...</span>');
            
            document.getElementById('btnCancelPageBulk').style.display = 'inline-block';
            document.getElementById('btnFinishPageBulk').style.display = 'none';
            document.getElementById('modalPageCloseBtn').style.display = 'none';

            updatePageProgressBar(0, pageBulkQueue.length);
            $('#bulkPageSeoModal').modal('show');

            processNextPage();
        }

        async function processNextPage() {
            if (pageIsCancelled) {
                appendPageLog('<span class="text-warning">[Cancelled] Process stopped by user.</span>');
                document.getElementById('btnCancelPageBulk').style.display = 'none';
                document.getElementById('btnFinishPageBulk').style.display = 'inline-block';
                return;
            }

            if (pageCurrentIndex >= pageBulkQueue.length) {
                document.getElementById('pageProgressStatusText').innerText = 'Complete! All pages updated.';
                appendPageLog('<div class="text-success font-weight-bold">[Finished] All pages successfully generated with SEO and Schema markup!</div>');
                document.getElementById('btnCancelPageBulk').style.display = 'none';
                document.getElementById('btnFinishPageBulk').style.display = 'inline-block';
                document.getElementById('modalPageCloseBtn').style.display = 'block';
                return;
            }

            const page = pageBulkQueue[pageCurrentIndex];
            document.getElementById('pageProgressStatusText').innerText = `Generating SEO &amp; Schema for "${page.name}"...`;
            appendPageLog(`[${pageCurrentIndex + 1}/${pageBulkQueue.length}] Generating SEO &amp; Schema for <strong>${page.name}</strong> (${page.path})...`);

            try {
                const response = await fetch('{{ route("admin.pages.generate-all-seo") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        page_id: page.id,
                        force: true
                    })
                });

                const data = await response.json();
                if (data.ok) {
                    if (data.skipped) {
                        appendPageLog(`<span class="text-muted">&#10003; ${data.message}</span>`);
                    } else {
                        appendPageLog(`<span class="text-success">&#10004; Successfully generated &amp; saved SEO &amp; Schema for "${page.name}".</span>`);
                    }
                } else {
                    appendPageLog(`<span class="text-danger">&#10008; Failed for "${page.name}": ${data.message || 'Server error'}</span>`);
                }
            } catch (err) {
                appendPageLog(`<span class="text-danger">&#10008; Network error on "${page.name}": ${err.message}</span>`);
            }

            pageCurrentIndex++;
            updatePageProgressBar(pageCurrentIndex, pageBulkQueue.length);
            setTimeout(processNextPage, 400);
        }

        function updatePageProgressBar(current, total) {
            const percent = total > 0 ? Math.round((current / total) * 100) : 0;
            const bar = document.getElementById('pageBulkProgressBar');
            if (bar) {
                bar.style.width = percent + '%';
                bar.innerText = percent + '%';
            }
            const countLabel = document.getElementById('pageProgressCountText');
            if (countLabel) {
                countLabel.innerText = `${current} / ${total}`;
            }
        }

        function appendPageLog(htmlMsg) {
            const logBox = document.getElementById('pageBulkConsoleLog');
            if (logBox) {
                logBox.innerHTML += `<div>${htmlMsg}</div>`;
                logBox.scrollTop = logBox.scrollHeight;
            }
        }

        function cancelPageBulkProcessing() {
            pageIsCancelled = true;
            document.getElementById('pageProgressStatusText').innerText = 'Cancelling...';
        }

        async function generateAllPagesSchemaBulk() {
            if (!confirm('This will generate and update Schema.org JSON-LD for ALL pages in the database. Proceed?')) {
                return;
            }

            const btn = document.getElementById('btnGenerateAllPageSchema');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="las la-spinner fa-spin mr-1"></i> Generating Page Schemas...';

            try {
                const response = await fetch('{{ route("admin.pages.bulk-generate-schema") }}', {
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
                    alert(data.message || 'Page Schema generated successfully!');
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate page schemas.'));
                }
            } catch (err) {
                console.error('Bulk page schema error:', err);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                alert('Connection error occurred while generating page schemas.');
            }
        }
    </script>
@endsection
