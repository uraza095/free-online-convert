@extends('layouts.app', ['title' => 'Bulk PNG Resizer - Resize Multiple PNG Files Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkResizeWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkResizeHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkResizeBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bulkResizeTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkResizeSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkResizeCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkResizeDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkResizeDropzone:hover, .bulkResizeDropzone.dragover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .bulkResizeDropIcon {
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
    .bulkResizeControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlRow {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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
    .dimBadge {
        background: #e0f2fe;
        color: #0369a1;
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
    .bulkResizeActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bulkResizeDlAllBtn {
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
    .bulkResizeDlAllBtn:hover {
        background: #0369a1;
    }

    .bulkResizeGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkResizeGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkResizeWrap">
    <div class="bulkResizeHeader">
        <div class="bulkResizeBadge"><i class="fas fa-expand"></i> Batch Dimension & Scaling Engine</div>
        <h1 class="bulkResizeTitle">Bulk PNG Resizer</h1>
        <p class="bulkResizeSub">Resize dozens of PNG images simultaneously by exact pixel dimensions, proportional scale percentages, or maximum bounding boxes with alpha transparency preservation.</p>
    </div>

    <div class="bulkResizeCard">
        <!-- Dropzone -->
        <div class="bulkResizeDropzone" id="bulkResizeDropzone">
            <input type="file" id="bulkResizeFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkResizeDropIcon"><i class="fas fa-up-right-and-down-left-from-center"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG images to scale simultaneously</p>
        </div>

        <!-- Controls -->
        <div class="bulkResizeControls" id="bulkResizeControls">
            <div class="controlRow">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Resize Mode</label>
                    <select id="resizeModeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="scale" selected>Percentage Scale (e.g. 50%, 75%)</option>
                        <option value="fixed-width">Fixed Width (Preserve Aspect Ratio)</option>
                        <option value="fixed-height">Fixed Height (Preserve Aspect Ratio)</option>
                        <option value="max-box">Fit Inside Max Box (e.g. 1920x1080)</option>
                    </select>
                </div>

                <div id="scaleGroup">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Scale Percentage: <span id="scaleVal" style="color: #0284c7;">50%</span></label>
                    <input type="range" id="scaleRange" min="10" max="200" value="50" style="width: 100%; accent-color: #0284c7; cursor: pointer;">
                </div>

                <div id="dimGroup" style="display: none;">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;" id="dimLabel">Target Width (px)</label>
                    <input type="number" id="dimInput" min="10" max="8000" value="800" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>
            </div>
        </div>

        <!-- File Results Table -->
        <div class="bulkTableWrap" id="bulkTableWrap">
            <table class="bulkTable">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>Original Dimensions</th>
                        <th>Resized Dimensions</th>
                        <th>Resized Size</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkResizeActionArea" id="bulkResizeActionArea">
            <button type="button" class="bulkResizeDlAllBtn" id="downloadAllZipBtn">
                <i class="fas fa-file-zipper"></i> Download All Resized PNGs (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkResizeGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-check-circle" style="color: #0284c7;"></i> High-Quality Canvas Resampling</h4>
            <ul class="bulkResizeGuideList">
                <li><strong>High-Resolution Resampling:</strong> Employs smooth bicubic browser image interpolation to preserve sharp edges and avoid pixelated artifacts.</li>
                <li><strong>Transparent Alpha Retention:</strong> Transparent cutouts, logos, and spritesheets remain completely transparent after resizing.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bulkResizeDropzone');
    const fileInput = document.getElementById('bulkResizeFileInput');
    const controls = document.getElementById('bulkResizeControls');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkResizeActionArea');

    const resizeModeSelect = document.getElementById('resizeModeSelect');
    const scaleGroup = document.getElementById('scaleGroup');
    const dimGroup = document.getElementById('dimGroup');
    const dimLabel = document.getElementById('dimLabel');
    const scaleRange = document.getElementById('scaleRange');
    const scaleVal = document.getElementById('scaleVal');
    const dimInput = document.getElementById('dimInput');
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
            resizeSinglePng(file);
        });
    }

    resizeModeSelect.addEventListener('change', function() {
        if (this.value === 'scale') {
            scaleGroup.style.display = 'block';
            dimGroup.style.display = 'none';
        } else if (this.value === 'fixed-width') {
            scaleGroup.style.display = 'none';
            dimGroup.style.display = 'block';
            dimLabel.textContent = 'Target Width (px)';
            dimInput.value = 800;
        } else if (this.value === 'fixed-height') {
            scaleGroup.style.display = 'none';
            dimGroup.style.display = 'block';
            dimLabel.textContent = 'Target Height (px)';
            dimInput.value = 600;
        } else if (this.value === 'max-box') {
            scaleGroup.style.display = 'none';
            dimGroup.style.display = 'block';
            dimLabel.textContent = 'Max Bounding Box Dimension (px)';
            dimInput.value = 1200;
        }
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    scaleRange.addEventListener('input', function() {
        scaleVal.textContent = `${this.value}%`;
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    dimInput.addEventListener('input', function() {
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    function resizeSinglePng(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const origW = img.naturalWidth;
                const origH = img.naturalHeight;

                let targetW = origW;
                let targetH = origH;

                const mode = resizeModeSelect.value;
                if (mode === 'scale') {
                    const factor = parseInt(scaleRange.value) / 100;
                    targetW = Math.max(1, Math.round(origW * factor));
                    targetH = Math.max(1, Math.round(origH * factor));
                } else if (mode === 'fixed-width') {
                    const tw = Math.max(1, parseInt(dimInput.value) || 800);
                    targetW = tw;
                    targetH = Math.max(1, Math.round((origH / origW) * tw));
                } else if (mode === 'fixed-height') {
                    const th = Math.max(1, parseInt(dimInput.value) || 600);
                    targetH = th;
                    targetW = Math.max(1, Math.round((origW / origH) * th));
                } else if (mode === 'max-box') {
                    const maxDim = Math.max(1, parseInt(dimInput.value) || 1200);
                    const factor = Math.min(maxDim / origW, maxDim / origH, 1);
                    targetW = Math.max(1, Math.round(origW * factor));
                    targetH = Math.max(1, Math.round(origH * factor));
                }

                const canvas = document.createElement('canvas');
                canvas.width = targetW;
                canvas.height = targetH;
                const ctx = canvas.getContext('2d');
                ctx.imageSmoothingEnabled = true;
                ctx.imageSmoothingQuality = 'high';
                ctx.drawImage(img, 0, 0, targetW, targetH);

                canvas.toBlob(function(blob) {
                    const outUrl = URL.createObjectURL(blob);
                    const baseName = file.name.replace(/\.[^/.]+$/, "");
                    const targetFileName = `${baseName}_${targetW}x${targetH}.png`;

                    const fileItem = {
                        name: file.name,
                        targetName: targetFileName,
                        origDim: `${origW} \u00D7 ${origH}`,
                        targetDim: `${targetW} \u00D7 ${targetH}`,
                        size: blob.size,
                        blob: blob,
                        url: outUrl,
                        thumb: e.target.result
                    };

                    processedFiles.push(fileItem);
                    addTableRow(fileItem);
                }, 'image/png');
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
                <span>${item.name}</span>
            </td>
            <td>${item.origDim} px</td>
            <td><span class="dimBadge">${item.targetDim} px</span></td>
            <td style="color: #0284c7; font-weight: 800;">${formatBytes(item.size)}</td>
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
            a.download = `resized_png_images.zip`;
            a.click();
            downloadAllZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All Resized PNGs (.ZIP)';
        });
    });
});
</script>
@endsection
