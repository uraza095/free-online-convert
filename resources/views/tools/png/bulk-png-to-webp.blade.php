@extends('layouts.app', ['title' => 'Bulk PNG to WebP Converter - Convert Multiple PNGs to WebP Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkWebpWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkWebpHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkWebpBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(14, 165, 233, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bulkWebpTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkWebpSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkWebpCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkWebpDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkWebpDropzone:hover, .bulkWebpDropzone.dragover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .bulkWebpDropIcon {
        width: 64px;
        height: 64px;
        background: #e0f2fe;
        color: #0284c7;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .bulkWebpControls {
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
    .webpBadge {
        background: #e0f2fe;
        color: #0284c7;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
    }
    .rowDlBtn {
        background: #0284c7;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .rowDlBtn:hover { background: #0369a1; }

    /* Action Area */
    .bulkWebpActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bulkWebpDlAllBtn {
        background: #0284c7;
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
    .bulkWebpDlAllBtn:hover {
        background: #0369a1;
    }

    .bulkWebpGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkWebpGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkWebpWrap">
    <div class="bulkWebpHeader">
        <div class="bulkWebpBadge"><i class="fas fa-bolt"></i> Next-Gen WebP Batch Transcoder</div>
        <h1 class="bulkWebpTitle">Bulk PNG to WebP Converter</h1>
        <p class="bulkWebpSub">Convert batches of PNG images into high-performance next-generation WebP (.webp) files with 100% alpha transparency retention and instant ZIP bundle download.</p>
    </div>

    <div class="bulkWebpCard">
        <!-- Dropzone -->
        <div class="bulkWebpDropzone" id="bulkWebpDropzone">
            <input type="file" id="bulkWebpFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkWebpDropIcon"><i class="fas fa-file-export"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG files to convert to WebP</p>
        </div>

        <!-- Controls -->
        <div class="bulkWebpControls" id="bulkWebpControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">WebP Quality: <span id="qualityVal" style="color: #0284c7;">85%</span></label>
                    <input type="range" id="qualityRange" min="10" max="100" value="85" style="width: 100%; accent-color: #0284c7; cursor: pointer;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Transparency Mode</label>
                    <select id="alphaModeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="preserve" selected>Preserve Full Alpha Transparency</option>
                        <option value="white">Flatten Transparency (Solid White Fill)</option>
                        <option value="black">Flatten Transparency (Solid Black Fill)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- File Results Table -->
        <div class="bulkTableWrap" id="bulkTableWrap">
            <table class="bulkTable">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>Original PNG Size</th>
                        <th>Converted WebP Size</th>
                        <th>Savings</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkWebpActionArea" id="bulkWebpActionArea">
            <button type="button" class="bulkWebpDlAllBtn" id="downloadAllZipBtn">
                <i class="fas fa-file-zipper"></i> Download All WebP Files (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkWebpGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-rocket" style="color: #0284c7;"></i> Why Convert PNG to WebP in Bulk?</h4>
            <ul class="bulkWebpGuideList">
                <li><strong>70%+ Bandwidth Reduction:</strong> WebP files are typically 25% to 35% smaller than comparable JPEGs and up to 80% smaller than heavy PNG files.</li>
                <li><strong>Native Alpha Channel:</strong> Unlike JPEG, WebP provides full lossless and lossy alpha transparency support for modern web browsers.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bulkWebpDropzone');
    const fileInput = document.getElementById('bulkWebpFileInput');
    const controls = document.getElementById('bulkWebpControls');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkWebpActionArea');

    const qualityRange = document.getElementById('qualityRange');
    const qualityVal = document.getElementById('qualityVal');
    const alphaModeSelect = document.getElementById('alphaModeSelect');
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

        bulkTableBody.innerHTML = '';
        processedFiles = [];

        pngFiles.forEach(file => {
            convertPngToWebp(file);
        });
    }

    qualityRange.addEventListener('input', function() {
        qualityVal.textContent = `${this.value}%`;
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    alphaModeSelect.addEventListener('change', function() {
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    function convertPngToWebp(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const w = img.naturalWidth;
                const h = img.naturalHeight;

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');

                const alphaMode = alphaModeSelect.value;
                if (alphaMode === 'white') {
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, w, h);
                } else if (alphaMode === 'black') {
                    ctx.fillStyle = '#000000';
                    ctx.fillRect(0, 0, w, h);
                }

                ctx.drawImage(img, 0, 0, w, h);

                const quality = parseInt(qualityRange.value) / 100;

                canvas.toBlob(function(blob) {
                    const outUrl = URL.createObjectURL(blob);
                    const baseName = file.name.replace(/\.[^/.]+$/, "");
                    const targetFileName = `${baseName}.webp`;
                    const savedPct = Math.max(0, Math.round((1 - blob.size / file.size) * 100));

                    const fileItem = {
                        originalName: file.name,
                        targetName: targetFileName,
                        origSize: file.size,
                        newSize: blob.size,
                        blob: blob,
                        url: outUrl,
                        thumb: e.target.result
                    };

                    processedFiles.push(fileItem);
                    addTableRow(fileItem, savedPct);
                }, 'image/webp', quality);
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
                <span>${item.originalName}</span>
            </td>
            <td>${formatBytes(item.origSize)}</td>
            <td style="color: #0284c7; font-weight: 800;">${formatBytes(item.newSize)}</td>
            <td><span class="webpBadge">-${savedPct}%</span></td>
            <td>
                <button type="button" class="rowDlBtn" onclick="downloadRow('${item.url}', '${item.targetName}')">
                    <i class="fas fa-download"></i> Save
                </button>
            </td>
        `;
        bulkTableBody.appendChild(tr);
    }

    window.downloadRow = function(url, targetName) {
        const a = document.createElement('a');
        a.href = url;
        a.download = targetName;
        a.click();
    };

    downloadAllZipBtn.addEventListener('click', function() {
        if (processedFiles.length === 0) return;

        const zip = new JSZip();
        processedFiles.forEach(f => {
            zip.file(f.targetName, f.blob);
        });

        downloadAllZipBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Zipping Files...';

        zip.generateAsync({ type: 'blob' }).then(function(content) {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(content);
            a.download = `converted_webp_images.zip`;
            a.click();
            downloadAllZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All WebP Files (.ZIP)';
        });
    });
});
</script>
@endsection
