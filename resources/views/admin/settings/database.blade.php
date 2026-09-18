@extends('admin.layout', ['title' => 'Database Backup & Export', 'pageHeading' => 'Database Backup & Export'])

@section('content')
<div class="row content-body">
    <div class="col-lg-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <span>{{ session('error') }}</span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <!-- Summary & Actions Card -->
        <div class="iq-card mb-4">
            <div class="iq-card-header d-flex justify-content-between align-items-center">
                <div class="iq-header-title">
                    <h4 class="card-title"><i class="las la-database text-primary mr-2"></i>Database Export &amp; Backup</h4>
                </div>
                <div>
                    <span class="badge badge-primary px-3 py-2 font-size-12">Database: <strong>{{ $database }}</strong></span>
                </div>
            </div>
            <div class="iq-card-body">
                <p class="text-muted mb-4">
                    Download a full, standard SQL dump (`.sql`) of your database containing all table structures, constraints, and data records. You can directly import this backup into phpMyAdmin, MySQL Workbench, or via terminal (`mysql -u user -p db_name < backup.sql`) on your live production server.
                </p>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light text-center">
                            <div class="text-muted font-size-13 text-uppercase font-weight-bold">Total Tables</div>
                            <h2 class="text-primary font-weight-bold mb-0 mt-1">{{ $totalTables }}</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light text-center">
                            <div class="text-muted font-size-13 text-uppercase font-weight-bold">Estimated Rows</div>
                            <h2 class="text-success font-weight-bold mb-0 mt-1">{{ number_format($totalRows) }}</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light text-center">
                            <div class="text-muted font-size-13 text-uppercase font-weight-bold">Approximate Data Size</div>
                            <h2 class="text-dark font-weight-bold mb-0 mt-1">{{ $totalSize }}</h2>
                        </div>
                    </div>
                </div>

                <div class="p-4 border rounded" style="background:#f8fafc;">
                    <h5 class="mb-3 font-weight-bold"><i class="las la-cloud-download-alt text-primary mr-1"></i> Generate &amp; Download SQL Backup</h5>
                    <form action="{{ route('admin.settings.database.export') }}" method="POST" id="dbExportForm">
                        @csrf
                        <div class="custom-control custom-checkbox mb-3">
                            <input type="checkbox" class="custom-control-input" id="exclude_cache" name="exclude_cache" value="1" checked>
                            <label class="custom-control-label font-weight-600" for="exclude_cache">
                                Exclude temporary cache tables data (<code>cache</code>, <code>sessions</code>, <code>job_batches</code>)
                                <span class="d-block text-muted font-size-12 font-weight-normal mt-1">
                                    (Recommended) Saves substantial download size and speed. Only the table schema structures will be created, omitting ephemeral sessions and temporary cache rows.
                                </span>
                            </label>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary px-4 py-2 font-weight-bold" id="exportBtn">
                                <i class="las la-download mr-1 font-size-18"></i> Export &amp; Download Full Database (.sql)
                            </button>
                            <span class="text-muted ml-3 font-size-13" id="exportSpinner" style="display:none;">
                                <i class="las la-spinner la-spin mr-1"></i> Preparing and streaming SQL dump...
                            </span>
                        </div>
                    </form>
                </div>

                <div class="alert alert-info mt-4 mb-0" role="alert">
                    <h6 class="alert-heading font-weight-bold mb-1"><i class="las la-info-circle mr-1"></i> How to import on your live server:</h6>
                    <ul class="mb-0 pl-3 font-size-13">
                        <li><strong>phpMyAdmin / cPanel:</strong> Open phpMyAdmin on your hosting ➔ Select target database ➔ Click <strong>Import</strong> tab ➔ Choose the downloaded <code>.sql</code> file ➔ Click <strong>Go</strong>.</li>
                        <li><strong>SSH / Command Line:</strong> Run <code>mysql -u [USERNAME] -p [DATABASE_NAME] < {{ $database }}_backup.sql</code></li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Tables Overview Card -->
        <div class="iq-card">
            <div class="iq-card-header d-flex justify-content-between">
                <div class="iq-header-title">
                    <h4 class="card-title"><i class="las la-table text-primary mr-2"></i>Database Tables Overview</h4>
                </div>
            </div>
            <div class="iq-card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Table Name</th>
                                <th>Estimated Rows</th>
                                <th>Size</th>
                                <th>Engine</th>
                                <th>Collation</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tables as $index => $t)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong class="text-primary font-size-14"><code>{{ $t['name'] }}</code></strong>
                                        @if(in_array($t['name'], ['tools', 'platforms', 'blogs', 'users']))
                                            <span class="badge badge-success ml-2 font-size-10">Core System</span>
                                        @elseif(in_array($t['name'], ['cache', 'sessions', 'cache_locks']))
                                            <span class="badge badge-secondary ml-2 font-size-10">Temporary / Cache</span>
                                        @endif
                                    </td>
                                    <td>{{ number_format($t['rows']) }}</td>
                                    <td><span class="badge badge-light border">{{ $t['size'] }}</span></td>
                                    <td>{{ $t['engine'] }}</td>
                                    <td><small class="text-muted">{{ $t['collation'] }}</small></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('dbExportForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('exportBtn');
        const spinner = document.getElementById('exportSpinner');
        if (spinner) spinner.style.display = 'inline-block';
        setTimeout(function() {
            if (spinner) spinner.style.display = 'none';
        }, 5000);
    });
</script>
@endpush
