@extends('admin.layout', ['title' => 'Sitemap Generator', 'pageHeading' => 'Sitemap Generator'])

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <div class="iq-card">
                <div class="iq-card-body">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div class="mb-3">
                            <h4 class="mb-1">Sitemap Generator</h4>
                            <p class="text-muted mb-0">Generate or refresh sitemap.xml for better indexing.</p>
                        </div>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if (! $sitemapExists)
                        <div class="alert alert-warning" role="alert">
                            sitemap.xml is not generated yet.
                        </div>
                    @endif

                    <div class="mb-3">
                        <div class="d-flex flex-column align-items-start">
                            <form method="POST" action="{{ route('admin.sitemap.generate') }}" class="mb-2">
                                @csrf
                                <button type="submit" class="btn btn-primary">Generate Sitemap</button>
                            </form>
                            <form method="POST" action="{{ route('admin.sitemap.generate') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary">Refresh Sitemap</button>
                            </form>
                        </div>
                    </div>

                    <div class="border rounded p-3 mb-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="mb-2">
                                <div class="font-weight-bold">Sitemap URL</div>
                                <a href="{{ $sitemapUrl }}" target="_blank">{{ $sitemapUrl }}</a>
                            </div>
                            <div class="text-muted mb-2">
                                @if ($sitemapUpdatedAt)
                                    Updated: {{ $sitemapUpdatedAt }}
                                @else
                                    Updated: -
                                @endif
                                @if ($sitemapSizeBytes)
                                    | Size: {{ number_format((int) $sitemapSizeBytes) }} bytes
                                @endif
                            </div>
                        </div>
                    </div>

                    @if(isset($recentSubmissions) && count($recentSubmissions) > 0)
                        <div class="mt-4">
                            <h5 class="mb-2" style="font-size: 15px;">Recently Indexed URLs (Database Record)</h5>
                            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-sm table-striped mb-0" style="font-size: 12px;">
                                    <thead>
                                        <tr>
                                            <th>Submitted URL</th>
                                            <th>Status</th>
                                            <th>Submitted At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentSubmissions as $sub)
                                            <tr>
                                                <td class="text-truncate" style="max-width: 320px;" title="{{ $sub->url }}">
                                                    <a href="{{ $sub->url }}" target="_blank">{{ $sub->url }}</a>
                                                </td>
                                                <td>
                                                    @if($sub->status === 'submitted')
                                                        <span class="badge badge-success">Indexed</span>
                                                    @else
                                                        <span class="badge badge-danger">Error</span>
                                                    @endif
                                                </td>
                                                <td class="text-muted">{{ $sub->submitted_at?->diffForHumans() ?? $sub->created_at->diffForHumans() }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="iq-card">
                <div class="iq-card-body">
                    <h5 class="mb-3 d-flex align-items-center">
                        <i class="fab fa-google text-primary mr-2"></i>
                        <span>Google Indexing API</span>
                    </h5>

                    @if ($googleServiceAccountConfigured)
                        <div class="alert alert-success py-2 px-3 mb-3" style="font-size: 13px;">
                            <i class="fas fa-check-circle mr-1"></i>
                            Service Account Key Connected
                        </div>

                        <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded mb-3" style="font-size: 13px;">
                            <div><strong>Indexed in DB:</strong> <span class="badge badge-success" id="dbSubmittedBadge">{{ $submittedCount }}</span> URLs</div>
                            <div><button type="button" class="btn btn-xs btn-outline-secondary" onclick="location.reload()"><i class="fas fa-sync-alt"></i> Refresh</button></div>
                        </div>

                        <div class="mb-3">
                            <label class="font-weight-bold" style="font-size: 13px;">Instant Push Single URL</label>
                            <div class="input-group">
                                <input type="url" id="googleSingleUrl" class="form-control form-control-sm" placeholder="https://free-online-convert.com/pdf/merge-pdf" value="https://free-online-convert.com/">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-sm btn-primary" id="btnPushSingleGoogle">
                                        <i class="fas fa-paper-plane"></i> Push
                                    </button>
                                </div>
                            </div>
                            <div id="singleGoogleResult" class="mt-2" style="font-size: 12px; display: none;"></div>
                        </div>

                        <hr>

                        <div>
                            <label class="font-weight-bold" style="font-size: 13px;">Batch Push Sitemap URLs</label>
                            
                            <div class="form-group mb-2">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="chkOnlyPending" checked>
                                    <label class="custom-control-label" for="chkOnlyPending" style="font-size: 12.5px; cursor: pointer;">
                                        <strong>Smart Skip:</strong> Only send new / unsubmitted URLs
                                    </label>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label style="font-size: 12px; margin-bottom: 2px;">Batch Size (Per Click):</label>
                                <select id="selBatchSize" class="form-control form-control-sm">
                                    <option value="100" selected>Next 100 Unsubmitted URLs (Recommended)</option>
                                    <option value="50">Next 50 Unsubmitted URLs</option>
                                    <option value="200">Next 200 Unsubmitted URLs</option>
                                    <option value="all">All Unsubmitted URLs</option>
                                </select>
                            </div>

                            <button type="button" class="btn btn-success btn-sm btn-block" id="btnPushBatchGoogle">
                                <i class="fas fa-bolt mr-1"></i> Push Batch to Googlebot
                            </button>
                            <div id="batchGoogleResult" class="mt-2" style="font-size: 12px; display: none;"></div>
                        </div>
                    @else
                        <div class="alert alert-warning py-2 px-3 mb-3" style="font-size: 13px;">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Service account JSON key not detected.
                        </div>
                        <p class="text-muted" style="font-size: 12px;">
                            Upload your Google Service Account key file to:
                            <br><code>storage/app/google-service-account.json</code>
                        </p>
                    @endif
                </div>
            </div>

            <div class="iq-card">
                <div class="iq-card-body">
                    <h5 class="mb-3">Notes &amp; Search Console</h5>
                    <ul class="pl-3 mb-0 text-muted" style="font-size: 13px;">
                        <li class="mb-1">Ensure the service account email is added as an <strong>Owner</strong> in Google Search Console.</li>
                        <li class="mb-1">Sitemap index URL: <a href="{{ $sitemapUrl }}" target="_blank"><code>{{ $sitemapUrl }}</code></a></li>
                        <li>Refresh your sitemap after adding new tools or updating slugs.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';

        var btnPushSingle = document.getElementById('btnPushSingleGoogle');
        var singleResult = document.getElementById('singleGoogleResult');
        if (btnPushSingle) {
            btnPushSingle.addEventListener('click', function() {
                var url = document.getElementById('googleSingleUrl').value.trim();
                if (!url) return;

                btnPushSingle.disabled = true;
                btnPushSingle.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
                singleResult.style.display = 'block';
                singleResult.className = 'mt-2 text-info';
                singleResult.innerText = 'Submitting to Google Indexing API...';

                fetch('{{ route("admin.sitemap.google-submit") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ url: url })
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    btnPushSingle.disabled = false;
                    btnPushSingle.innerHTML = '<i class="fas fa-paper-plane"></i> Push';
                    if (data.ok) {
                        singleResult.className = 'mt-2 text-success';
                        singleResult.innerHTML = '<i class="fas fa-check"></i> ' + (data.message || 'Submitted successfully!');
                    } else {
                        singleResult.className = 'mt-2 text-danger';
                        singleResult.innerHTML = '<i class="fas fa-times"></i> ' + (data.message || 'Failed to submit.');
                    }
                })
                .catch(function(err) {
                    btnPushSingle.disabled = false;
                    btnPushSingle.innerHTML = '<i class="fas fa-paper-plane"></i> Push';
                    singleResult.className = 'mt-2 text-danger';
                    singleResult.innerText = err.message;
                });
            });
        }

        var btnPushBatch = document.getElementById('btnPushBatchGoogle');
        var batchResult = document.getElementById('batchGoogleResult');
        if (btnPushBatch) {
            btnPushBatch.addEventListener('click', async function() {
                var onlyPending = document.getElementById('chkOnlyPending').checked;
                var batchSizeChoice = document.getElementById('selBatchSize').value;

                var promptMsg = onlyPending 
                    ? 'Push next batch of UNINDEXED URLs to Google Indexing API?' 
                    : 'Push URLs to Google Indexing API?';
                if (!confirm(promptMsg)) return;

                btnPushBatch.disabled = true;
                btnPushBatch.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Checking sitemap URLs...';
                batchResult.style.display = 'block';
                batchResult.className = 'mt-2 text-info';
                batchResult.innerText = 'Extracting and filtering unindexed URLs...';

                try {
                    var urlsRes = await fetch('{{ route("admin.sitemap.urls") }}?only_pending=' + (onlyPending ? '1' : '0'), {
                        headers: { 'Accept': 'application/json' }
                    });
                    var urlsData = await urlsRes.json();

                    if (!urlsData.ok || !urlsData.urls || urlsData.urls.length === 0) {
                        batchResult.className = 'mt-2 text-success';
                        batchResult.innerHTML = '<i class="fas fa-check-circle mr-1"></i> All ' + (urlsData.total_count || 0) + ' URLs are already submitted to Google! No pending URLs.';
                        btnPushBatch.disabled = false;
                        btnPushBatch.innerHTML = '<i class="fas fa-bolt mr-1"></i> Push Batch to Googlebot';
                        return;
                    }

                    var allUrls = urlsData.urls;
                    var sliceLimit = batchSizeChoice === 'all' ? allUrls.length : parseInt(batchSizeChoice, 10);
                    var urls = allUrls.slice(0, sliceLimit);
                    var total = urls.length;
                    var successCount = 0;
                    var failCount = 0;
                    var errors = [];

                    batchResult.innerHTML = '<div class="font-weight-bold mb-1">Submitting Batch: <span id="progCount">0</span> / ' + total + ' (Remaining Unindexed: ' + (allUrls.length - total) + ')</div><div class="progress" style="height: 6px;"><div id="progBar" class="progress-bar bg-success" style="width: 0%;"></div></div><div id="progDetails" class="mt-1 text-muted" style="font-size: 11px;"></div>';

                    var progCount = document.getElementById('progCount');
                    var progBar = document.getElementById('progBar');
                    var progDetails = document.getElementById('progDetails');
                    var dbBadge = document.getElementById('dbSubmittedBadge');

                    for (var i = 0; i < total; i++) {
                        var targetUrl = urls[i];
                        progDetails.innerText = 'Submitting: ' + targetUrl;

                        try {
                            var postRes = await fetch('{{ route("admin.sitemap.google-submit") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                },
                                body: JSON.stringify({ url: targetUrl })
                            });
                            var postData = await postRes.json();

                            if (postData.ok) {
                                successCount++;
                                if (dbBadge) {
                                    var curr = parseInt(dbBadge.innerText, 10) || 0;
                                    dbBadge.innerText = curr + 1;
                                }
                            } else {
                                failCount++;
                                if (errors.length < 5) {
                                    errors.push(postData.message || 'Error on ' + targetUrl);
                                }
                            }
                        } catch (e) {
                            failCount++;
                            if (errors.length < 5) {
                                errors.push(e.message);
                            }
                        }

                        var current = i + 1;
                        progCount.innerText = current;
                        progBar.style.width = Math.round((current / total) * 100) + '%';

                        // 80ms micro-pause
                        await new Promise(function(r) { setTimeout(r, 80); });
                    }

                    btnPushBatch.disabled = false;
                    btnPushBatch.innerHTML = '<i class="fas fa-bolt mr-1"></i> Push Batch to Googlebot';

                    var remaining = allUrls.length - total;
                    var summaryHtml = '<div class="text-success font-weight-bold"><i class="fas fa-check-circle mr-1"></i> Batch Done: ' + successCount + ' of ' + total + ' URLs successfully submitted!</div>';
                    if (remaining > 0) {
                        summaryHtml += '<div class="text-info mt-1" style="font-size: 12px;"><i class="fas fa-info-circle"></i> ' + remaining + ' unindexed URLs remaining. Click the button again to push the next 100!</div>';
                    }
                    if (failCount > 0) {
                        summaryHtml += '<div class="text-warning mt-1" style="font-size: 12px;">' + failCount + ' failed. Issue: ' + (errors[0] || 'Check quota') + '</div>';
                    }
                    batchResult.innerHTML = summaryHtml;

                } catch (err) {
                    btnPushBatch.disabled = false;
                    btnPushBatch.innerHTML = '<i class="fas fa-bolt mr-1"></i> Push Batch to Googlebot';
                    batchResult.className = 'mt-2 text-danger';
                    batchResult.innerText = 'Request failed: ' + err.message;
                }
            });
        }
    });
    </script>
    @endpush
@endsection
