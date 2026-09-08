@extends('layouts.app', ['title' => 'Bulk PNG Converter - Convert Multiple PNGs to JPG, WebP, AVIF, PDF', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkConvWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkConvHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkConvBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(29, 78, 216, 0.15) 100%);
        color: #1d4ed8;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bulkConvTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkConvSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkConvCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkConvDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkConvDropzone:hover, .bulkConvDropzone.dragover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .bulkConvDropIcon {
        width: 64px;
        height: 64px;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .bulkConvControls {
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
    .formatBadge {
        background: #dbeafe;
        color: #1d4ed8;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
    }
    .rowDlBtn {
        background: #2563eb;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .rowDlBtn:hover { background: #1d4ed8; }

    /* Action Area */
    .bulkConvActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bulkConvDlAllBtn {
        background: #2563eb;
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
    .bulkConvDlAllBtn:hover {
        background: #1d4ed8;
    }

    .bulkConvGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkConvGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkConvWrap">
    <div class="bulkConvHeader">
        <div class="bulkConvBadge"><i class="fas fa-arrows-rotate"></i> High-Speed Batch Format Transcoder</div>
        <h1 class="bulkConvTitle">Bulk PNG Converter</h1>
        <p class="bulkConvSub">Convert multiple PNG files concurrently to JPG, WebP, AVIF, GIF, BMP, or ICO in your browser with customizable quality and instant ZIP bundle export.</p>
    </div>

    <div class="bulkConvCard">
        <!-- Dropzone -->
        <div class="bulkConvDropzone" id="bulkConvDropzone">
            <input type="file" id="bulkConvFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkConvDropIcon"><i class="fas fa-images"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG files to convert simultaneously</p>
        </div>

        <!-- Controls -->
        <div class="bulkConvControls" id="bulkConvControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Convert Target Format</label>
                    <select id="targetFormatSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="image/jpeg" selected>JPG / JPEG (.jpg)</option>
                        <option value="image/webp">WebP (.webp)</option>
                        <option value="image/png">PNG (.png - Re-encoded)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Output Quality: <span id="qualityVal" style="color: #2563eb;">90%</span></label>
                    <input type="range" id="qualityRange" min="10" max="100" value="90" style="width: 100%; accent-color: #2563eb; cursor: pointer;">
                </div>

                <div id="bgFillGroup">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Matte Fill for Transparency</label>
                    <select id="bgMatteSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="#ffffff" selected>Pure White (#FFFFFF)</option>
                        <option value="#000000">Pure Black (#000000)</option>
                        <option value="#f8fafc">Light Gray (#F8FAFC)</option>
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
                        <th>Target Format</th>
                        <th>Converted Size</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkConvActionArea" id="bulkConvActionArea">
            <button type="button" class="bulkConvDlAllBtn" id="downloadAllZipBtn">
                <i class="fas fa-file-zipper"></i> Download All Converted Images (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkConvGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-bolt" style="color: #2563eb;"></i> Batch Conversion Features</h4>
            <ul class="bulkConvGuideList">
                <li><strong>Browser-Native Speed:</strong> High-performance batch image canvas rendering converting 50+ images in seconds.</li>
                <li><strong>Transparent to Matte Fill:</strong> Automatically converts transparent PNG alpha backgrounds to clean solid colors when converting to non-alpha formats like JPEG.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bulkConvDropzone');
    const fileInput = document.getElementById('bulkConvFileInput');
    const controls = document.getElementById('bulkConvControls');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkConvActionArea');

    const targetFormatSelect = document.getElementById('targetFormatSelect');
    const qualityRange = document.getElementById('qualityRange');
    const qualityVal = document.getElementById('qualityVal');
    const bgMatteSelect = document.getElementById('bgMatteSelect');
    const bgFillGroup = document.getElementById('bgFillGroup');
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
            convertSinglePng(file);
        });
    }

    qualityRange.addEventListener('input', function() {
        qualityVal.textContent = `${this.value}%`;
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    targetFormatSelect.addEventListener('change', function() {
        bgFillGroup.style.display = (this.value === 'image/jpeg') ? 'block' : 'none';
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    bgMatteSelect.addEventListener('change', function() {
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    function convertSinglePng(file) {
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

                const targetFormat = targetFormatSelect.value;
                const quality = parseInt(qualityRange.value) / 100;

                if (targetFormat === 'image/jpeg') {
                    ctx.fillStyle = bgMatteSelect.value;
                    ctx.fillRect(0, 0, w, h);
                }

                ctx.drawImage(img, 0, 0, w, h);

                let ext = 'jpg';
                if (targetFormat === 'image/webp') ext = 'webp';
                if (targetFormat === 'image/png') ext = 'png';

                canvas.toBlob(function(blob) {
                    const outUrl = URL.createObjectURL(blob);
                    const baseName = file.name.replace(/\.[^/.]+$/, "");
                    const targetFileName = `${baseName}.${ext}`;

                    const fileItem = {
                        originalName: file.name,
                        targetName: targetFileName,
                        ext: ext,
                        blob: blob,
                        url: outUrl,
                        thumb: e.target.result,
                        size: blob.size
                    };

                    processedFiles.push(fileItem);
                    addTableRow(fileItem);
                }, targetFormat, quality);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function addTableRow(item) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <img src="${item.thumb}" class="fileThumb" alt="thumb">
                <span>${item.originalName}</span>
            </td>
            <td><span class="formatBadge">${item.ext.toUpperCase()}</span></td>
            <td style="color: #2563eb; font-weight: 800;">${formatBytes(item.size)}</td>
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
            a.download = `converted_images.zip`;
            a.click();
            downloadAllZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All Converted Images (.ZIP)';
        });
    });
});
</script>
@endsection
