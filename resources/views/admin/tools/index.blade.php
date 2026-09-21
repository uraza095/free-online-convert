@extends('admin.layout', ['title' => 'Tools', 'pageHeading' => 'Tools'])

@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="d-flex align-items-center flex-wrap mb-3">
                            <h4 class="mb-0 mr-3">All Tools</h4>
                            <button type="button" class="btn btn-success d-flex align-items-center mr-2 mb-1" id="btnGenerateAllSeo" onclick="startBulkSeoGeneration(false, false)">
                                <i class="las la-magic mr-1" style="font-size: 18px;"></i> Generate SEO Content
                            </button>
                            <button type="button" class="btn btn-info d-flex align-items-center mr-2 mb-1" id="btnGenerateToolsSchema" onclick="generateAllToolsSchemaBulk()" style="color:#fff; background:#0ea5e9; border-color:#0284c7;">
                                <i class="las la-project-diagram mr-1" style="font-size: 18px;"></i> Generate Schema for All Tools
                            </button>
                            <button type="button" class="btn btn-warning d-flex align-items-center mr-2 mb-1 text-white" id="btnRewriteAllSeo" onclick="startBulkSeoGeneration(false, true)" style="background:#f59e0b; border-color:#d97706;" title="Force re-generate and rewrite SEO content for all tools">
                                <i class="las la-sync-alt mr-1" style="font-size: 18px;"></i> Rewrite All SEO Content
                            </button>
                            <button type="button" class="btn btn-secondary d-flex align-items-center mb-1 text-white" id="btnGenerateAllIntro" onclick="startBulkIntroGeneration()" style="background:#6366f1; border-color:#4f46e5;" title="Generate introductory text for all tools">
                                <i class="las la-pen-alt mr-1" style="font-size: 18px;"></i> Generate All Intro Text
                            </button>
                        </div>
                        <form method="GET" action="{{ route('admin.tools.index') }}" class="d-flex align-items-center mb-3">
                            <select name="category" class="form-control mr-2" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) $selectedCategory === (int) $category->id)>
                                        {{ $category->label }}
                                    </option>
                                @endforeach
                            </select>
                            <input type="text" name="q" value="{{ $search }}" class="form-control mr-2" placeholder="Search tools...">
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
                                    <th>Platform</th>
                                    <th>Label</th>
                                    <th>Slug</th>
                                    <th>
                                        @php
                                            $viewsDirection = ($sort === 'views' && $direction === 'desc') ? 'asc' : 'desc';
                                        @endphp
                                        <a href="{{ route('admin.tools.index', array_merge(request()->query(), ['sort' => 'views', 'direction' => $viewsDirection])) }}" class="text-dark d-inline-flex align-items-center" title="Click to sort by views">
                                            <span>Views</span>
                                            @if ($sort === 'views')
                                                <i class="las la-sort-{{ $direction === 'desc' ? 'down' : 'up' }} ml-1 font-size-16 text-primary"></i>
                                            @else
                                                <i class="las la-sort ml-1 text-muted"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Status</th>
                                    <th class="text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tools as $tool)
                                    <tr>
                                        <td>{{ $tool->platform?->label ?? '-' }}</td>
                                        <td><strong>{{ $tool->label }}</strong></td>
                                        <td><span class="text-muted">{{ $tool->slug }}</span></td>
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
                                            <button type="button" class="btn btn-sm btn-outline-success mr-1" onclick="generateToolArticle({{ $tool->id }}, '{{ addslashes($tool->label) }}', this)" title="Generate draft blog article for this tool">
                                                <i class="las la-newspaper"></i> Generate Article
                                            </button>
                                            <a href="{{ route('admin.tools.edit', $tool) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No tools found.</td>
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

    <!-- Bulk SEO Generation Modal -->
    <div class="modal fade" id="bulkSeoModal" tabindex="-1" role="dialog" aria-labelledby="bulkSeoModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header bg-primary text-white p-3">
                    <h5 class="modal-title text-white d-flex align-items-center" id="bulkSeoModalLabel">
                        <i class="las la-magic mr-2" style="font-size: 22px;"></i> AI Bulk SEO &amp; Landing Page Content Generator
                    </h5>
                    <button type="button" class="close text-white" id="modalCloseBtn" data-dismiss="modal" aria-label="Close" style="display: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div id="bulkSeoPreStart">
                        <p class="text-muted" style="font-size: 14.5px;" id="bulkModalDescription">
                            This will automatically generate and update high-performance SEO, Schema.org entities, and content packages for tools using OpenAI. Each tool will receive:
                        </p>
                        <ul class="text-secondary mb-4" style="font-size: 13.5px; line-height: 1.8;">
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>Schema.org Structured Data:</strong> WebApplication, BreadcrumbList, and FAQPage rich snippets</li>
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>SEO Meta Suite:</strong> High-CTR Title (50-60 chars), Description (140-160 chars), Keywords, OG &amp; Twitter Cards</li>
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>Rich Article / Guide:</strong> Comprehensive 600+ word HTML guide with internal cross-tool links</li>
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>How It Works &amp; Features:</strong> 3-step action guide &amp; 5 highlighted features</li>
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>FAQs:</strong> 5 targeted questions and answers for Google search FAQ accordion rich results</li>
                        </ul>

                        <!-- Filter Options: Exclude already generated tools -->
                        <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center justify-content-between" style="border-radius: 8px;">
                            <div>
                                <strong><i class="las la-filter mr-1"></i> Smart Exclusion Filter:</strong>
                                <span class="text-muted font-size-13 d-block">Only process tools where Schema &amp; SEO content is missing (skips already generated tools).</span>
                            </div>
                            <div class="custom-control custom-checkbox custom-checkbox-color-check ml-3">
                                <input type="checkbox" class="custom-control-input bg-success" id="chkOnlyMissing" checked>
                                <label class="custom-control-label font-weight-bold" for="chkOnlyMissing">Skip Existing</label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-success px-4" id="btnStartBulkProcess" onclick="executeBulkSeo()">
                                <i class="las la-play mr-1"></i> Start Processing
                            </button>
                        </div>
                    </div>

                    <div id="bulkSeoProgressArea" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong id="progressStatusText" class="text-dark">Preparing tools queue...</strong>
                            <span id="progressCountText" class="badge badge-primary font-size-14">0 / 0</span>
                        </div>
                        <div class="progress mb-3" style="height: 12px; border-radius: 6px;">
                            <div id="bulkProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-success" role="progressbar" style="width: 0%;"></div>
                        </div>

                        <div class="border rounded p-3 bg-light" style="max-height: 240px; overflow-y: auto; font-family: monospace; font-size: 12.5px;" id="bulkConsoleLog">
                            <div class="text-muted">[System] Ready to start batch processing...</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">Please keep this browser window open while generating.</small>
                            <button type="button" class="btn btn-secondary" id="btnCancelBulk" onclick="cancelBulkProcessing()" style="display: none;">Cancel</button>
                            <button type="button" class="btn btn-primary" id="btnFinishBulk" data-dismiss="modal" style="display: none;" onclick="window.location.reload()">Done &amp; Refresh</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Intro Text Generation Modal -->
    <div class="modal fade" id="bulkIntroModal" tabindex="-1" role="dialog" aria-labelledby="bulkIntroModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <div class="modal-header text-white p-3" style="background: #6366f1;">
                    <h5 class="modal-title text-white d-flex align-items-center" id="bulkIntroModalLabel">
                        <i class="las la-pen-alt mr-2" style="font-size: 22px;"></i> AI Bulk Intro Text Generator
                    </h5>
                    <button type="button" class="close text-white" id="introModalCloseBtn" data-dismiss="modal" aria-label="Close" style="display: none;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div id="bulkIntroPreStart">
                        <p class="text-muted" style="font-size: 14.5px;">
                            This will automatically generate high-converting, professional <strong>Intro Text</strong> (2-3 engaging paragraphs) for your online tools using AI. The generated intro appears in the hero section directly below the main title.
                        </p>
                        <ul class="text-secondary mb-4" style="font-size: 13.5px; line-height: 1.8;">
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>Core Utility Overview:</strong> Explains clearly what the tool does in conversational, user-friendly language</li>
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>Key Benefits:</strong> Highlights browser-based speed, 100% free usage, zero software installation, and local client-side privacy</li>
                            <li><i class="las la-check-circle text-success mr-1"></i> <strong>Clean Formatting:</strong> Pure text paragraphs formatted for responsive readability on all devices</li>
                        </ul>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary mr-2" data-dismiss="modal">Cancel</button>
                            <button type="button" class="btn btn-primary px-4" id="btnStartBulkIntro" onclick="executeBulkIntro()" style="background: #6366f1; border-color: #4f46e5;">
                                <i class="las la-play mr-1"></i> Start Generating Intro Text For All Tools
                            </button>
                        </div>
                    </div>

                    <div id="bulkIntroProgressArea" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong id="introProgressStatusText" class="text-dark">Preparing tools queue...</strong>
                            <span id="introProgressCountText" class="badge badge-primary font-size-14" style="background: #6366f1;">0 / 0</span>
                        </div>
                        <div class="progress mb-3" style="height: 12px; border-radius: 6px;">
                            <div id="bulkIntroProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%; background-color: #6366f1;"></div>
                        </div>

                        <div class="border rounded p-3 bg-light" style="max-height: 240px; overflow-y: auto; font-family: monospace; font-size: 12.5px;" id="bulkIntroConsoleLog">
                            <div class="text-muted">[System] Ready to start intro text generation...</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <small class="text-muted">Please keep this browser window open while generating.</small>
                            <button type="button" class="btn btn-secondary" id="btnCancelBulkIntro" onclick="cancelBulkIntroProcessing()" style="display: none;">Cancel</button>
                            <button type="button" class="btn btn-primary" id="btnFinishBulkIntro" data-dismiss="modal" style="display: none; background: #6366f1; border-color: #4f46e5;" onclick="window.location.reload()">Done &amp; Refresh</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let bulkQueue = [];
        let currentIndex = 0;
        let isCancelled = false;
        let isSchemaMode = false;
        let isForceRewrite = false;

        function startBulkSeoGeneration(schemaOnly = false, forceRewrite = false) {
            isSchemaMode = schemaOnly;
            isForceRewrite = forceRewrite;
            $('#bulkSeoModal').modal('show');
            document.getElementById('bulkSeoPreStart').style.display = 'block';
            document.getElementById('bulkSeoProgressArea').style.display = 'none';
            document.getElementById('modalCloseBtn').style.display = 'block';
            
            const chkOnlyMissing = document.getElementById('chkOnlyMissing');

            if (forceRewrite) {
                document.getElementById('bulkSeoModalLabel').innerHTML = '<i class="las la-sync-alt mr-2" style="font-size: 22px;"></i> AI Bulk Rewrite All Tools SEO Content';
                document.getElementById('bulkModalDescription').innerHTML = '<span class="badge badge-warning text-dark mb-2 font-size-13">REWRITE MODE</span><br>This will <strong>completely rewrite and update</strong> the SEO Title, Meta Description, Keywords, OpenGraph/Twitter cards, 700+ word HTML guide with internal links, features, and FAQs for <strong>all tools</strong> in the database.';
                document.getElementById('btnStartBulkProcess').innerHTML = '<i class="las la-play mr-1"></i> Start Rewriting All Tools';
                document.getElementById('btnStartBulkProcess').className = 'btn btn-warning px-4 text-white font-weight-bold';
                chkOnlyMissing.checked = false;
            } else if (schemaOnly) {
                document.getElementById('bulkSeoModalLabel').innerHTML = '<i class="las la-project-diagram mr-2" style="font-size: 22px;"></i> AI Tools Schema &amp; FAQs Generator';
                document.getElementById('bulkModalDescription').innerHTML = 'This will automatically generate and update Schema.org entities and FAQ snippets for tools missing them.';
                document.getElementById('btnStartBulkProcess').innerHTML = '<i class="las la-play mr-1"></i> Start Generating Missing Schema';
                document.getElementById('btnStartBulkProcess').className = 'btn btn-info px-4 text-white font-weight-bold';
                chkOnlyMissing.checked = true;
            } else {
                document.getElementById('bulkSeoModalLabel').innerHTML = '<i class="las la-magic mr-2" style="font-size: 22px;"></i> AI Bulk SEO &amp; Landing Page Content Generator';
                document.getElementById('bulkModalDescription').innerHTML = 'This will automatically generate and update high-performance SEO, Schema.org entities, and content packages for tools missing them.';
                document.getElementById('btnStartBulkProcess').innerHTML = '<i class="las la-play mr-1"></i> Start Generating Missing SEO';
                document.getElementById('btnStartBulkProcess').className = 'btn btn-success px-4 font-weight-bold';
                chkOnlyMissing.checked = true;
            }

            isCancelled = false;
        }

        async function executeBulkSeo() {
            const onlyMissing = document.getElementById('chkOnlyMissing').checked;
            document.getElementById('bulkSeoPreStart').style.display = 'none';
            document.getElementById('bulkSeoProgressArea').style.display = 'block';
            document.getElementById('modalCloseBtn').style.display = 'none';
            document.getElementById('btnCancelBulk').style.display = 'inline-block';
            document.getElementById('btnFinishBulk').style.display = 'none';
            
            const logBox = document.getElementById('bulkConsoleLog');
            logBox.innerHTML = '<div class="text-info">[Info] Querying tools from server (Filter: ' + (onlyMissing ? 'Only missing schema & SEO' : (isForceRewrite ? 'Rewrite ALL tools' : 'All tools')) + ')...</div>';

            try {
                const response = await fetch('{{ route("admin.tools.generate-all-seo") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        only_missing: onlyMissing ? 1 : 0,
                        force: isForceRewrite ? 1 : 0
                    })
                });

                const data = await response.json();
                if (!data.ok || !data.tools) {
                    logBox.innerHTML += `<div class="text-danger">[Error] ${data.message || 'Failed to fetch tools queue.'}</div>`;
                    document.getElementById('btnCancelBulk').style.display = 'none';
                    document.getElementById('modalCloseBtn').style.display = 'block';
                    return;
                }

                bulkQueue = data.tools;
                currentIndex = 0;
                updateProgressBar(0, bulkQueue.length);
                
                if (bulkQueue.length === 0) {
                    logBox.innerHTML += `<div class="text-success font-weight-bold">[Up-to-Date] Great! All tools already have complete Schema &amp; SEO content generated. Nothing to do!</div>`;
                    document.getElementById('progressStatusText').innerText = 'All tools are up to date.';
                    document.getElementById('btnCancelBulk').style.display = 'none';
                    document.getElementById('btnFinishBulk').style.display = 'inline-block';
                    document.getElementById('modalCloseBtn').style.display = 'block';
                    return;
                }

                logBox.innerHTML += `<div class="text-success">[Success] Found ${bulkQueue.length} tools to process. Beginning generation...</div>`;

                processNextTool();
            } catch (err) {
                logBox.innerHTML += `<div class="text-danger">[Error] Network error: ${err.message}</div>`;
                document.getElementById('btnCancelBulk').style.display = 'none';
                document.getElementById('modalCloseBtn').style.display = 'block';
            }
        }

        async function processNextTool() {
            if (isCancelled) {
                appendLog('<span class="text-warning">[Cancelled] Process stopped by user.</span>');
                document.getElementById('btnCancelBulk').style.display = 'none';
                document.getElementById('btnFinishBulk').style.display = 'inline-block';
                return;
            }

            if (currentIndex >= bulkQueue.length) {
                document.getElementById('progressStatusText').innerText = 'Complete! All tools updated.';
                appendLog('<div class="text-success font-weight-bold">[Finished] All tools successfully generated and saved!</div>');
                document.getElementById('btnCancelBulk').style.display = 'none';
                document.getElementById('btnFinishBulk').style.display = 'inline-block';
                document.getElementById('modalCloseBtn').style.display = 'block';
                return;
            }

            const tool = bulkQueue[currentIndex];
            const onlyMissing = document.getElementById('chkOnlyMissing').checked;
            document.getElementById('progressStatusText').innerText = `Processing (${currentIndex + 1}/${bulkQueue.length}): ${tool.label}`;
            appendLog(`[Processing] (${currentIndex + 1}/${bulkQueue.length}) ${isForceRewrite ? 'Rewriting' : 'Generating'} SEO & Guide for "${tool.label}"...`);

            try {
                const response = await fetch('{{ route("admin.tools.generate-all-seo") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        tool_id: tool.id,
                        only_missing: onlyMissing ? 1 : 0,
                        force: isForceRewrite ? 1 : 0
                    })
                });

                const resData = await response.json();
                if (resData.ok) {
                    if (resData.skipped) {
                        appendLog(`<span class="text-secondary">&#8635; ${resData.message}</span>`);
                    } else {
                        appendLog(`<span class="text-success">&#10004; Updated "${tool.label}" (Schema, SEO &amp; Article saved).</span>`);
                    }
                } else {
                    appendLog(`<span class="text-danger">&#10008; Failed "${tool.label}": ${resData.message || 'API error'}</span>`);
                }
            } catch (e) {
                appendLog(`<span class="text-danger">&#10008; Exception on "${tool.label}": ${e.message}</span>`);
            }

            currentIndex++;
            updateProgressBar(currentIndex, bulkQueue.length);
            // Process next with a small delay
            setTimeout(processNextTool, 500);
        }

        function updateProgressBar(current, total) {
            const pct = total > 0 ? Math.round((current / total) * 100) : 0;
            const bar = document.getElementById('bulkProgressBar');
            bar.style.width = pct + '%';
            bar.innerText = pct + '%';
            document.getElementById('progressCountText').innerText = `${current} / ${total}`;
        }

        function appendLog(html) {
            const logBox = document.getElementById('bulkConsoleLog');
            const item = document.createElement('div');
            item.innerHTML = html;
            logBox.appendChild(item);
            logBox.scrollTop = logBox.scrollHeight;
        }

        function cancelBulkProcessing() {
            isCancelled = true;
            document.getElementById('progressStatusText').innerText = 'Cancelling...';
        }

        function generateToolArticle(toolId, toolLabel, btnEl) {
            if (!confirm('Generate a comprehensive, SEO-optimized draft blog article for "' + toolLabel + '" with cross-tool internal links and an authoritative Wikipedia reference?')) {
                return;
            }

            var originalHtml = btnEl.innerHTML;
            btnEl.disabled = true;
            btnEl.innerHTML = '<i class="las la-spinner fa-spin"></i> Writing...';

            var url = '{{ route("admin.tools.generate-article", ":id") }}'.replace(':id', toolId);

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({})
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                btnEl.disabled = false;
                btnEl.innerHTML = originalHtml;
                if (data.ok) {
                    if (confirm(data.message + '\n\nWould you like to open and review the new Draft Article now?')) {
                        window.open(data.edit_url, '_blank');
                    }
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate article.'));
                }
            })
            .catch(function(err) {
                console.error(err);
                btnEl.disabled = false;
                btnEl.innerHTML = originalHtml;
                alert('Connection error occurred while generating article.');
            });
        }

        /* -------------------------------------------------------------
         * AI Bulk Intro Text Generator Logic
         * ------------------------------------------------------------- */
        let bulkIntroQueue = [];
        let currentIntroIndex = 0;
        let isIntroCancelled = false;

        function startBulkIntroGeneration() {
            $('#bulkIntroModal').modal('show');
            document.getElementById('bulkIntroPreStart').style.display = 'block';
            document.getElementById('bulkIntroProgressArea').style.display = 'none';
            document.getElementById('introModalCloseBtn').style.display = 'block';
            isIntroCancelled = false;
        }

        async function executeBulkIntro() {
            document.getElementById('bulkIntroPreStart').style.display = 'none';
            document.getElementById('bulkIntroProgressArea').style.display = 'block';
            document.getElementById('introModalCloseBtn').style.display = 'none';
            document.getElementById('btnCancelBulkIntro').style.display = 'inline-block';
            document.getElementById('btnFinishBulkIntro').style.display = 'none';

            const logBox = document.getElementById('bulkIntroConsoleLog');
            logBox.innerHTML = '<div class="text-info">[Info] Querying all tools from server for Intro Text generation...</div>';

            try {
                const response = await fetch('{{ route("admin.tools.generate-all-intro") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        force: 1
                    })
                });

                const data = await response.json();
                if (!data.ok || !data.tools) {
                    logBox.innerHTML += `<div class="text-danger">[Error] ${data.message || 'Failed to fetch tools queue.'}</div>`;
                    document.getElementById('btnCancelBulkIntro').style.display = 'none';
                    document.getElementById('introModalCloseBtn').style.display = 'block';
                    return;
                }

                bulkIntroQueue = data.tools;
                currentIntroIndex = 0;
                updateIntroProgressBar(0, bulkIntroQueue.length);

                if (bulkIntroQueue.length === 0) {
                    logBox.innerHTML += `<div class="text-warning font-weight-bold">[Notice] No tools found to process.</div>`;
                    document.getElementById('introProgressStatusText').innerText = 'No tools found.';
                    document.getElementById('btnCancelBulkIntro').style.display = 'none';
                    document.getElementById('btnFinishBulkIntro').style.display = 'inline-block';
                    document.getElementById('introModalCloseBtn').style.display = 'block';
                    return;
                }

                logBox.innerHTML += `<div class="text-success">[Success] Found ${bulkIntroQueue.length} tools to process. Beginning generation...</div>`;

                processNextIntroTool();
            } catch (err) {
                logBox.innerHTML += `<div class="text-danger">[Error] Network error: ${err.message}</div>`;
                document.getElementById('btnCancelBulkIntro').style.display = 'none';
                document.getElementById('introModalCloseBtn').style.display = 'block';
            }
        }

        async function processNextIntroTool() {
            if (isIntroCancelled) {
                appendIntroLog('<span class="text-warning">[Cancelled] Process stopped by user.</span>');
                document.getElementById('btnCancelBulkIntro').style.display = 'none';
                document.getElementById('btnFinishBulkIntro').style.display = 'inline-block';
                return;
            }

            if (currentIntroIndex >= bulkIntroQueue.length) {
                document.getElementById('introProgressStatusText').innerText = 'Complete! All tools updated.';
                appendIntroLog('<div class="text-success font-weight-bold">[Finished] All tools intro text successfully generated and saved!</div>');
                document.getElementById('btnCancelBulkIntro').style.display = 'none';
                document.getElementById('btnFinishBulkIntro').style.display = 'inline-block';
                document.getElementById('introModalCloseBtn').style.display = 'block';
                return;
            }

            const tool = bulkIntroQueue[currentIntroIndex];
            document.getElementById('introProgressStatusText').innerText = `Processing (${currentIntroIndex + 1}/${bulkIntroQueue.length}): ${tool.label}`;
            appendIntroLog(`[Processing] (${currentIntroIndex + 1}/${bulkIntroQueue.length}) Generating Intro Text for "${tool.label}"...`);

            try {
                const response = await fetch('{{ route("admin.tools.generate-all-intro") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        tool_id: tool.id,
                        force: 1
                    })
                });

                const resData = await response.json();
                if (resData.ok) {
                    if (resData.skipped) {
                        appendIntroLog(`<span class="text-secondary">&#8635; ${resData.message}</span>`);
                    } else {
                        appendIntroLog(`<span class="text-success">&#10004; Updated "${tool.label}" (Intro text saved).</span>`);
                    }
                } else {
                    appendIntroLog(`<span class="text-danger">&#10008; Failed "${tool.label}": ${resData.message || 'API error'}</span>`);
                }
            } catch (e) {
                appendIntroLog(`<span class="text-danger">&#10008; Exception on "${tool.label}": ${e.message}</span>`);
            }

            currentIntroIndex++;
            updateIntroProgressBar(currentIntroIndex, bulkIntroQueue.length);
            setTimeout(processNextIntroTool, 500);
        }

        function updateIntroProgressBar(current, total) {
            const pct = total > 0 ? Math.round((current / total) * 100) : 0;
            const bar = document.getElementById('bulkIntroProgressBar');
            bar.style.width = pct + '%';
            bar.innerText = pct + '%';
            document.getElementById('introProgressCountText').innerText = `${current} / ${total}`;
        }

        function appendIntroLog(html) {
            const logBox = document.getElementById('bulkIntroConsoleLog');
            const item = document.createElement('div');
            item.innerHTML = html;
            logBox.appendChild(item);
            logBox.scrollTop = logBox.scrollHeight;
        }

        function cancelBulkIntroProcessing() {
            isIntroCancelled = true;
            document.getElementById('introProgressStatusText').innerText = 'Cancelling...';
        }

        async function generateAllToolsSchemaBulk() {
            if (!confirm('This will generate and save Schema.org JSON-LD (WebApplication, HowTo, FAQPage, BreadcrumbList) for ALL tools in the database. Proceed?')) {
                return;
            }

            const btn = document.getElementById('btnGenerateToolsSchema');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="las la-spinner fa-spin mr-1"></i> Generating Tools Schema...';

            try {
                const response = await fetch('{{ route("admin.tools.bulk-generate-schema") }}', {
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
                    alert(data.message || 'Tools Schema generated and saved successfully!');
                    window.location.reload();
                } else {
                    alert('Error: ' + (data.message || 'Failed to generate tools schema.'));
                }
            } catch (err) {
                console.error('Bulk tools schema error:', err);
                btn.disabled = false;
                btn.innerHTML = originalHtml;
                alert('Connection error occurred while generating tools schema.');
            }
        }
    </script>
@endsection
