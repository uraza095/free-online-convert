@extends('layouts.app', ['title' => 'PNG File Size Calculator - Estimate Raw & Compressed PNG Sizes', 'platforms' => $platforms])

@section('content')
<style>
    .sizeCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .sizeCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .sizeCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .sizeCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .sizeCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .sizeCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .calcTabs {
        display: flex;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .calcTabBtn {
        background: none;
        border: none;
        font-size: 14px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .calcTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Dropzone */
    .sizeCalcDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .sizeCalcDropzone:hover, .sizeCalcDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .sizeCalcDropIcon {
        width: 56px;
        height: 56px;
        background: #d1fae5;
        color: #059669;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 10px;
    }

    /* Custom Form Grid */
    .formGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 24px;
    }

    /* Metrics Grid */
    .statsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .statCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .statVal {
        font-size: 22px;
        font-weight: 900;
        color: #059669;
        font-family: monospace;
        margin-bottom: 2px;
    }
    .statLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    /* Bandwidth & Compression Tables */
    .tableBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .calcTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .calcTable th {
        text-align: left;
        padding: 8px 12px;
        color: #64748b;
        font-weight: 700;
        border-bottom: 1px solid #cbd5e1;
    }
    .calcTable td {
        padding: 8px 12px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
        font-weight: 600;
    }

    .sizeCalcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .sizeCalcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="sizeCalcWrap">
    <div class="sizeCalcHeader">
        <div class="sizeCalcBadge"><i class="fas fa-calculator"></i> Bitmap Payload & Compression Estimator</div>
        <h1 class="sizeCalcTitle">PNG File Size Calculator</h1>
        <p class="sizeCalcSub">Estimate raw uncompressed memory footprints, Deflate compression ratios, bandwidth transmission latency, and batch storage capacity.</p>
    </div>

    <div class="sizeCalcCard">
        <!-- Tabs -->
        <div class="calcTabs">
            <button type="button" class="calcTabBtn active" id="tabUploadBtn"><i class="fas fa-upload"></i> Analyze Uploaded PNG</button>
            <button type="button" class="calcTabBtn" id="tabManualBtn"><i class="fas fa-sliders"></i> Custom Dimension Estimator</button>
        </div>

        <!-- Mode 1: Upload -->
        <div id="modeUpload">
            <div class="sizeCalcDropzone" id="sizeCalcDropzone">
                <input type="file" id="sizeCalcFileInput" accept="image/png,.png" style="display: none;">
                <div class="sizeCalcDropIcon"><i class="fas fa-file-image"></i></div>
                <h3 style="font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 4px;">Select or Drop a PNG File</h3>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Analyze compression efficiency and transfer speeds</p>
            </div>
        </div>

        <!-- Mode 2: Manual Inputs -->
        <div id="modeManual" style="display: none;">
            <div class="formGrid">
                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Width (px)</label>
                    <input type="number" id="inputW" value="1920" min="1" max="20000" class="form-control" style="font-size: 13px; font-weight: 700;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Height (px)</label>
                    <input type="number" id="inputH" value="1080" min="1" max="20000" class="form-control" style="font-size: 13px; font-weight: 700;">
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Color Format & Alpha</label>
                    <select id="inputFormat" class="form-select" style="font-size: 13px; font-weight: 700;">
                        <option value="32" selected>32-bit RGBA (Truecolor + Alpha, 4 bytes/px)</option>
                        <option value="24">24-bit RGB (Truecolor, 3 bytes/px)</option>
                        <option value="8">8-bit Indexed / Grayscale (1 byte/px)</option>
                        <option value="16">16-bit Grayscale + Alpha (2 bytes/px)</option>
                    </select>
                </div>
                <div>
                    <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Content Type</label>
                    <select id="inputContent" class="form-select" style="font-size: 13px; font-weight: 700;">
                        <option value="vector" selected>Vector / UI Graphics (High Compression ~85%)</option>
                        <option value="flat">Flat Icons & Logos (Extreme Compression ~92%)</option>
                        <option value="photo">Photographic Image (Moderate Compression ~50%)</option>
                        <option value="raw">Uncompressed Raw Data (0% Compression)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Calculated Workspace -->
        <div id="resultsWorkspace">
            <!-- Stats -->
            <div class="statsGrid">
                <div class="statCard">
                    <div class="statVal" id="statFileSize">0 KB</div>
                    <div class="statLabel">File Size (Compressed)</div>
                </div>
                <div class="statCard">
                    <div class="statVal" id="statRawSize">0 MB</div>
                    <div class="statLabel">Raw Uncompressed Bitmap</div>
                </div>
                <div class="statCard">
                    <div class="statVal" id="statRatio">0%</div>
                    <div class="statLabel">Deflate Space Saved</div>
                </div>
                <div class="statCard">
                    <div class="statVal" id="statBpp">0 BPP</div>
                    <div class="statLabel">Bits Per Pixel</div>
                </div>
            </div>

            <!-- Transfer Speed Table -->
            <div class="tableBox">
                <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 12px;"><i class="fas fa-gauge-high" style="color: #059669;"></i> Network Download & Transfer Times</div>
                <table class="calcTable">
                    <thead>
                        <tr>
                            <th>Connection Type</th>
                            <th>Effective Speed</th>
                            <th>Download Latency</th>
                        </tr>
                    </thead>
                    <tbody id="speedTableBody"></tbody>
                </table>
            </div>

            <!-- Batch Storage Table -->
            <div class="tableBox">
                <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 12px;"><i class="fas fa-server" style="color: #6366f1;"></i> Batch Scale Storage Requirements</div>
                <table class="calcTable">
                    <thead>
                        <tr>
                            <th>Asset Quantity</th>
                            <th>Total Disk Storage</th>
                            <th>CDN Transfer Bandwidth</th>
                        </tr>
                    </thead>
                    <tbody id="batchTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="sizeCalcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> PNG Size Mechanics</h4>
            <ul class="sizeCalcGuideList">
                <li><strong>Raw Bitmap vs File Size:</strong> Uncompressed 32-bit RGBA images require exactly $\text{Width} \times \text{Height} \times 4\text{ bytes}$ of RAM when decoded into memory by a web browser or operating system.</li>
                <li><strong>Deflate / Zlib Compression:</strong> PNG applies 5 filter heuristics (Sub, Up, Average, Paeth) followed by Deflate LZ77 compression to reduce identical pixel patterns without quality loss.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabUploadBtn = document.getElementById('tabUploadBtn');
    const tabManualBtn = document.getElementById('tabManualBtn');
    const modeUpload = document.getElementById('modeUpload');
    const modeManual = document.getElementById('modeManual');

    const dropzone = document.getElementById('sizeCalcDropzone');
    const fileInput = document.getElementById('sizeCalcFileInput');

    const inputW = document.getElementById('inputW');
    const inputH = document.getElementById('inputH');
    const inputFormat = document.getElementById('inputFormat');
    const inputContent = document.getElementById('inputContent');

    const statFileSize = document.getElementById('statFileSize');
    const statRawSize = document.getElementById('statRawSize');
    const statRatio = document.getElementById('statRatio');
    const statBpp = document.getElementById('statBpp');

    const speedTableBody = document.getElementById('speedTableBody');
    const batchTableBody = document.getElementById('batchTableBody');

    let currentMode = 'upload';

    tabUploadBtn.addEventListener('click', () => {
        currentMode = 'upload';
        tabUploadBtn.classList.add('active');
        tabManualBtn.classList.remove('active');
        modeUpload.style.display = 'block';
        modeManual.style.display = 'none';
    });

    tabManualBtn.addEventListener('click', () => {
        currentMode = 'manual';
        tabManualBtn.classList.add('active');
        tabUploadBtn.classList.remove('active');
        modeUpload.style.display = 'none';
        modeManual.style.display = 'block';
        calculateManual();
    });

    dropzone.addEventListener('click', () => fileInput.click());

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });

    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            handleFile(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFile(this.files[0]);
        }
    });

    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    function handleFile(file) {
        if (!file.type.startsWith('image/') && !file.name.toLowerCase().endsWith('.png')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const w = img.naturalWidth;
                const h = img.naturalHeight;
                const compressedBytes = file.size;
                const rawBytes = w * h * 4; // 32-bit RGBA default

                renderStats(compressedBytes, rawBytes, w, h);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    [inputW, inputH, inputFormat, inputContent].forEach(el => {
        el.addEventListener('input', calculateManual);
    });

    function calculateManual() {
        const w = parseInt(inputW.value) || 1920;
        const h = parseInt(inputH.value) || 1080;
        const bpp = parseInt(inputFormat.value) || 32;
        const content = inputContent.value;

        const bytesPerPx = bpp / 8;
        const rawBytes = w * h * bytesPerPx;

        let compFactor = 0.85;
        if (content === 'flat') compFactor = 0.92;
        if (content === 'photo') compFactor = 0.50;
        if (content === 'raw') compFactor = 0.0;

        const compressedBytes = Math.round(rawBytes * (1 - compFactor)) + 64; // + header overhead
        renderStats(compressedBytes, rawBytes, w, h);
    }

    function renderStats(compressedBytes, rawBytes, w, h) {
        statFileSize.textContent = formatBytes(compressedBytes);
        statRawSize.textContent = formatBytes(rawBytes);

        const savedPct = rawBytes > 0 ? (((rawBytes - compressedBytes) / rawBytes) * 100).toFixed(1) : 0;
        statRatio.textContent = `${savedPct}%`;

        const totalPixels = w * h;
        const effectiveBpp = totalPixels > 0 ? ((compressedBytes * 8) / totalPixels).toFixed(2) : 0;
        statBpp.textContent = `${effectiveBpp} bpp`;

        // Render Speed Table
        const speeds = [
            { name: '5G Mobile / Gigabit Fiber', mbps: 100 },
            { name: 'Standard 4G LTE / Broadband', mbps: 25 },
            { name: '3G Mobile / Slow DSL', mbps: 3 },
            { name: 'Legacy Dial-Up (56k)', mbps: 0.056 }
        ];

        speedTableBody.innerHTML = '';
        speeds.forEach(s => {
            const bytesPerSec = (s.mbps * 1000000) / 8;
            const sec = compressedBytes / bytesPerSec;
            let timeStr = `${(sec * 1000).toFixed(0)} ms`;
            if (sec >= 1) timeStr = `${sec.toFixed(2)} sec`;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${s.name}</strong></td>
                <td style="color: #64748b;">${s.mbps} Mbps</td>
                <td style="color: #059669; font-weight: 800;">${timeStr}</td>
            `;
            speedTableBody.appendChild(tr);
        });

        // Render Batch Table
        const batches = [100, 1000, 10000, 100000];
        batchTableBody.innerHTML = '';
        batches.forEach(b => {
            const total = compressedBytes * b;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${b.toLocaleString()} PNG images</strong></td>
                <td>${formatBytes(total)}</td>
                <td style="color: #6366f1; font-weight: 800;">${formatBytes(total * 1.1)} / month</td>
            `;
            batchTableBody.appendChild(tr);
        });
    }

    // Initialize default manual state
    calculateManual();
});
</script>
@endsection
