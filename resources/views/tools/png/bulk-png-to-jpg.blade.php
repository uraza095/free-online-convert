@extends('layouts.app', ['title' => 'Bulk PNG to JPG Converter - Convert Multiple PNGs to JPG Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkJpgWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkJpgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkJpgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(194, 65, 12, 0.15) 100%);
        color: #c2410c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bulkJpgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkJpgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkJpgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkJpgDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkJpgDropzone:hover, .bulkJpgDropzone.dragover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .bulkJpgDropIcon {
        width: 64px;
        height: 64px;
        background: #ffedd5;
        color: #ea580c;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .bulkJpgControls {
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
    .jpgBadge {
        background: #ffedd5;
        color: #c2410c;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
    }
    .rowDlBtn {
        background: #ea580c;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .rowDlBtn:hover { background: #c2410c; }

    /* Action Area */
    .bulkJpgActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bulkJpgDlAllBtn {
        background: #ea580c;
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
    .bulkJpgDlAllBtn:hover {
        background: #c2410c;
    }

    .bulkJpgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkJpgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkJpgWrap">
    <div class="bulkJpgHeader">
        <div class="bulkJpgBadge"><i class="fas fa-file-image"></i> Batch PNG to JPEG Transcoder</div>
        <h1 class="bulkJpgTitle">Bulk PNG to JPG Converter</h1>
        <p class="bulkJpgSub">Convert batches of PNG images into high-quality JPEG (.jpg) files simultaneously with custom background fills, adjustable compression quality, and instant ZIP bundle export.</p>
    </div>

    <div class="bulkJpgCard">
        <!-- Dropzone -->
        <div class="bulkJpgDropzone" id="bulkJpgDropzone">
            <input type="file" id="bulkJpgFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkJpgDropIcon"><i class="fas fa-images"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG files to convert to JPG</p>
        </div>

        <!-- Controls -->
        <div class="bulkJpgControls" id="bulkJpgControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">JPEG Quality: <span id="qualityVal" style="color: #ea580c;">90%</span></label>
                    <input type="range" id="qualityRange" min="10" max="100" value="90" style="width: 100%; accent-color: #ea580c; cursor: pointer;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Background Color (For Transparent Pixels)</label>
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
                        <th>Original PNG Size</th>
                        <th>Converted JPG Size</th>
                        <th>Savings</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkJpgActionArea" id="bulkJpgActionArea">
            <button type="button" class="bulkJpgDlAllBtn" id="downloadAllZipBtn">
                <i class="fas fa-file-zipper"></i> Download All JPGs (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkJpgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Why Convert PNG to JPG in Bulk?</h4>
            <ul class="bulkJpgGuideList">
                <li><strong>Dramatic File Size Savings:</strong> Large transparent or opaque PNGs typically shrink by 60% to 85% when converted to optimized 24-bit JPEG format.</li>
                <li><strong>Safe Background Flattening:</strong> Since JPEG does not support transparency, transparent areas are cleanly composited onto your chosen background matte.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bulkJpgDropzone');
    const fileInput = document.getElementById('bulkJpgFileInput');
    const controls = document.getElementById('bulkJpgControls');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkJpgActionArea');

    const qualityRange = document.getElementById('qualityRange');
    const qualityVal = document.getElementById('qualityVal');
    const bgMatteSelect = document.getElementById('bgMatteSelect');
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
            convertPngToJpg(file);
        });
    }

    qualityRange.addEventListener('input', function() {
        qualityVal.textContent = `${this.value}%`;
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    bgMatteSelect.addEventListener('change', function() {
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    function convertPngToJpg(file) {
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

                // Fill background matte for transparency
                ctx.fillStyle = bgMatteSelect.value;
                ctx.fillRect(0, 0, w, h);

                ctx.drawImage(img, 0, 0, w, h);

                const quality = parseInt(qualityRange.value) / 100;

                canvas.toBlob(function(blob) {
                    const outUrl = URL.createObjectURL(blob);
                    const baseName = file.name.replace(/\.[^/.]+$/, "");
                    const targetFileName = `${baseName}.jpg`;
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
                }, 'image/jpeg', quality);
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
            <td style="color: #ea580c; font-weight: 800;">${formatBytes(item.newSize)}</td>
            <td><span class="jpgBadge">-${savedPct}%</span></td>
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
            a.download = `converted_jpg_images.zip`;
            a.click();
            downloadAllZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All JPGs (.ZIP)';
        });
    });
});
</script>
@endsection
