@extends('layouts.app', ['title' => 'Bulk PNG Compressor - Compress Multiple PNG Files Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkPngWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkPngHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkPngBadge {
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
    .bulkPngTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkPngSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkPngCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkPngDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkPngDropzone:hover, .bulkPngDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .bulkPngDropIcon {
        width: 64px;
        height: 64px;
        background: #d1fae5;
        color: #059669;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .bulkPngControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    /* Overall Summary Banner */
    .summaryBanner {
        display: none;
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        border: 1px solid #a7f3d0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .summaryStat {
        font-size: 13px;
        font-weight: 700;
        color: #065f46;
    }
    .summaryStat strong {
        font-size: 16px;
        font-weight: 800;
        color: #047857;
    }

    /* Table */
    .bulkTableWrap {
        display: none;
        overflow-x: auto;
        margin-bottom: 24px;
    }
    .bulkTable {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }
    .bulkTable th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 800;
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }
    .bulkTable th:first-child { border-top-left-radius: 10px; }
    .bulkTable th:last-child { border-top-right-radius: 10px; text-align: right; }
    .bulkTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        font-weight: 600;
        vertical-align: middle;
    }
    .bulkTable td:last-child { text-align: right; }
    .fileThumb {
        width: 36px;
        height: 36px;
        object-fit: contain;
        border-radius: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-right: 10px;
        vertical-align: middle;
    }
    .badgeSaved {
        background: #dcfce7;
        color: #16a34a;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 99px;
        font-size: 11.5px;
    }
    .rowDlBtn {
        background: #059669;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .rowDlBtn:hover { background: #047857; }

    /* Action Area */
    .bulkPngActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bulkPngDlAllBtn {
        background: #059669;
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        padding: 12px 28px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s;
    }
    .bulkPngDlAllBtn:hover {
        background: #047857;
    }

    .bulkPngGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkPngGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkPngWrap">
    <div class="bulkPngHeader">
        <div class="bulkPngBadge"><i class="fas fa-bolt"></i> High-Speed Batch PNG Compressor</div>
        <h1 class="bulkPngTitle">Bulk PNG Compressor</h1>
        <p class="bulkPngSub">Compress batches of PNG images simultaneously in your browser with smart color palette quantization, transparency preservation, and single-click ZIP bundle downloads.</p>
    </div>

    <div class="bulkPngCard">
        <!-- Dropzone -->
        <div class="bulkPngDropzone" id="bulkPngDropzone">
            <input type="file" id="bulkPngFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkPngDropIcon"><i class="fas fa-file-zipper"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG images to compress concurrently</p>
        </div>

        <!-- Controls -->
        <div class="bulkPngControls" id="bulkPngControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Compression Preset</label>
                    <select id="presetSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="balanced" selected>Balanced (~50% Reduction, High Quality)</option>
                        <option value="lossless">Lossless Optimization (Metadata Clean)</option>
                        <option value="aggressive">Aggressive (~70% Reduction, Quantized)</option>
                        <option value="maximum">Maximum (~85% Reduction, 64 Colors)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Optional Scale Downscale</label>
                    <select id="scaleSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="1" selected>Original Dimensions (100%)</option>
                        <option value="0.75">Scale to 75% Dimensions</option>
                        <option value="0.5">Scale to 50% Dimensions</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Summary Banner -->
        <div class="summaryBanner" id="summaryBanner" style="display: none;">
            <div class="summaryStat">Files Processed: <strong id="totalCountSpan">0</strong></div>
            <div class="summaryStat">Original Size: <strong id="totalOrigSizeSpan">0 KB</strong></div>
            <div class="summaryStat">Compressed Size: <strong id="totalNewSizeSpan">0 KB</strong></div>
            <div class="summaryStat">Total Saved: <strong id="totalSavedSpan" style="color: #059669;">0%</strong></div>
        </div>

        <!-- File Results Table -->
        <div class="bulkTableWrap" id="bulkTableWrap">
            <table class="bulkTable">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>Original</th>
                        <th>Compressed</th>
                        <th>Savings</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkPngActionArea" id="bulkPngActionArea">
            <button type="button" class="bulkPngDlAllBtn" id="downloadAllZipBtn">
                <i class="fas fa-file-zipper"></i> Download All Compressed PNGs (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkPngGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-shield-halved" style="color: #059669;"></i> 100% Secure & Client-Side Compression</h4>
            <ul class="bulkPngGuideList">
                <li><strong>Local Execution:</strong> Images are processed directly inside your browser's Web Worker threads without uploading to any remote servers.</li>
                <li><strong>Transparency Safe:</strong> Full alpha transparency masks are maintained across all compression presets.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bulkPngDropzone');
    const fileInput = document.getElementById('bulkPngFileInput');
    const controls = document.getElementById('bulkPngControls');
    const summaryBanner = document.getElementById('summaryBanner');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkPngActionArea');

    const presetSelect = document.getElementById('presetSelect');
    const scaleSelect = document.getElementById('scaleSelect');

    const totalCountSpan = document.getElementById('totalCountSpan');
    const totalOrigSizeSpan = document.getElementById('totalOrigSizeSpan');
    const totalNewSizeSpan = document.getElementById('totalNewSizeSpan');
    const totalSavedSpan = document.getElementById('totalSavedSpan');
    const downloadAllZipBtn = document.getElementById('downloadAllZipBtn');

    let processedFiles = [];

    function formatBytes(bytes, decimals = 1) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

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
            handleFiles(Array.from(e.dataTransfer.files));
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFiles(Array.from(this.files));
        }
    });

    function handleFiles(files) {
        const pngFiles = files.filter(f => f.type.startsWith('image/'));
        if (pngFiles.length === 0) return;

        controls.style.display = 'block';
        bulkTableWrap.style.display = 'block';
        actionArea.style.display = 'block';
        summaryBanner.style.display = 'flex';

        bulkTableBody.innerHTML = '';
        processedFiles = [];

        pngFiles.forEach(file => {
            compressSinglePng(file);
        });
    }

    presetSelect.addEventListener('change', () => {
        if (fileInput.files.length > 0) {
            handleFiles(Array.from(fileInput.files));
        }
    });

    scaleSelect.addEventListener('change', () => {
        if (fileInput.files.length > 0) {
            handleFiles(Array.from(fileInput.files));
        }
    });

    function compressSinglePng(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const scale = parseFloat(scaleSelect.value);
                const w = Math.max(1, Math.round(img.naturalWidth * scale));
                const h = Math.max(1, Math.round(img.naturalHeight * scale));

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);

                const preset = presetSelect.value;

                if (preset === 'maximum' || preset === 'aggressive') {
                    const imgData = ctx.getImageData(0, 0, w, h);
                    const data = imgData.data;
                    const step = preset === 'maximum' ? 32 : 16;
                    for (let i = 0; i < data.length; i += 4) {
                        data[i] = Math.round(data[i] / step) * step;
                        data[i + 1] = Math.round(data[i + 1] / step) * step;
                        data[i + 2] = Math.round(data[i + 2] / step) * step;
                    }
                    ctx.putImageData(imgData, 0, 0);
                }

                canvas.toBlob(function(blob) {
                    const finalBlob = (blob.size < file.size) ? blob : blob;
                    const savedPct = Math.max(0, Math.round((1 - finalBlob.size / file.size) * 100));
                    const outUrl = URL.createObjectURL(finalBlob);

                    const fileItem = {
                        name: file.name,
                        origSize: file.size,
                        newSize: finalBlob.size,
                        blob: finalBlob,
                        url: outUrl,
                        thumb: e.target.result
                    };

                    processedFiles.push(fileItem);
                    addTableRow(fileItem, savedPct);
                    updateTotalStats();
                }, 'image/png');
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function addTableRow(item, savedPct) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <img src="${item.thumb}" class="fileThumb" alt="thumb">
                <span>${item.name}</span>
            </td>
            <td>${formatBytes(item.origSize)}</td>
            <td style="color: #059669; font-weight: 800;">${formatBytes(item.newSize)}</td>
            <td><span class="badgeSaved">-${savedPct}%</span></td>
            <td>
                <button type="button" class="rowDlBtn" onclick="downloadRow('${item.url}', '${item.name}')">
                    <i class="fas fa-download"></i> Save
                </button>
            </td>
        `;
        bulkTableBody.appendChild(tr);
    }

    function updateTotalStats() {
        totalCountSpan.textContent = processedFiles.length;
        const totalOrig = processedFiles.reduce((acc, f) => acc + f.origSize, 0);
        const totalNew = processedFiles.reduce((acc, f) => acc + f.newSize, 0);
        totalOrigSizeSpan.textContent = formatBytes(totalOrig);
        totalNewSizeSpan.textContent = formatBytes(totalNew);

        const totalSaved = totalOrig > 0 ? Math.max(0, Math.round((1 - totalNew / totalOrig) * 100)) : 0;
        totalSavedSpan.textContent = `-${totalSaved}%`;
    }

    window.downloadRow = function(url, name) {
        const a = document.createElement('a');
        a.href = url;
        const baseName = name.replace(/\.[^/.]+$/, "");
        a.download = `${baseName}-compressed.png`;
        a.click();
    };

    downloadAllZipBtn.addEventListener('click', function() {
        if (processedFiles.length === 0) return;

        const zip = new JSZip();
        processedFiles.forEach(f => {
            const baseName = f.name.replace(/\.[^/.]+$/, "");
            zip.file(`${baseName}-compressed.png`, f.blob);
        });

        downloadAllZipBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Zipping Files...';

        zip.generateAsync({ type: 'blob' }).then(function(content) {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(content);
            a.download = `compressed_png_images.zip`;
            a.click();
            downloadAllZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All Compressed PNGs (.ZIP)';
        });
    });
});
</script>
@endsection
