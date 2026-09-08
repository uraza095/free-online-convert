@extends('layouts.app', ['title' => 'Bulk PNG Cropper - Crop Multiple PNG Files Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkCropWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkCropHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkCropBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(219, 39, 119, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bulkCropTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkCropSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkCropCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkCropDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkCropDropzone:hover, .bulkCropDropzone.dragover {
        border-color: #db2777;
        background: #fdf2f8;
    }
    .bulkCropDropIcon {
        width: 64px;
        height: 64px;
        background: #fce7f3;
        color: #db2777;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .bulkCropControls {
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
    .cropBadge {
        background: #fce7f3;
        color: #db2777;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
    }
    .rowDlBtn {
        background: #db2777;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .rowDlBtn:hover { background: #be185d; }

    /* Action Area */
    .bulkCropActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bulkCropDlAllBtn {
        background: #db2777;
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
    .bulkCropDlAllBtn:hover {
        background: #be185d;
    }

    .bulkCropGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkCropGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkCropWrap">
    <div class="bulkCropHeader">
        <div class="bulkCropBadge"><i class="fas fa-crop-simple"></i> Batch Aspect Ratio & Framing Engine</div>
        <h1 class="bulkCropTitle">Bulk PNG Cropper</h1>
        <p class="bulkCropSub">Crop multiple PNG files concurrently to uniform aspect ratios (1:1 Square, 16:9 Landscape, 9:16 Portrait, Circular) with intelligent anchor positioning and alpha transparency preservation.</p>
    </div>

    <div class="bulkCropCard">
        <!-- Dropzone -->
        <div class="bulkCropDropzone" id="bulkCropDropzone">
            <input type="file" id="bulkCropFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkCropDropIcon"><i class="fas fa-crop"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG images to crop simultaneously</p>
        </div>

        <!-- Controls -->
        <div class="bulkCropControls" id="bulkCropControls">
            <div class="controlRow">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Crop Aspect Ratio</label>
                    <select id="aspectSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="1:1" selected>1:1 Square (Instagram / Avatars)</option>
                        <option value="16:9">16:9 Landscape (YouTube / Headers)</option>
                        <option value="9:16">9:16 Portrait (TikTok / Stories)</option>
                        <option value="4:3">4:3 Standard Photo</option>
                        <option value="3:2">3:2 Classic 35mm</option>
                        <option value="circle">Circular Mask (Round Avatar)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Crop Anchor Alignment</label>
                    <select id="anchorSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="center" selected>Center (Recommended)</option>
                        <option value="top">Top Center</option>
                        <option value="bottom">Bottom Center</option>
                        <option value="left">Left Center</option>
                        <option value="right">Right Center</option>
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
                        <th>Original Dimensions</th>
                        <th>Cropped Dimensions</th>
                        <th>Cropped Size</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkCropActionArea" id="bulkCropActionArea">
            <button type="button" class="bulkCropDlAllBtn" id="downloadAllZipBtn">
                <i class="fas fa-file-zipper"></i> Download All Cropped PNGs (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkCropGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #db2777;"></i> Batch Cropping Highlights</h4>
            <ul class="bulkCropGuideList">
                <li><strong>Uniform Aspect Ratios:</strong> Standardize an entire batch of product photos or team portraits into identical 1:1 squares or 16:9 banners in seconds.</li>
                <li><strong>Circular Alpha Cutouts:</strong> Create round profile avatars with transparent corners instantly.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bulkCropDropzone');
    const fileInput = document.getElementById('bulkCropFileInput');
    const controls = document.getElementById('bulkCropControls');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkCropActionArea');

    const aspectSelect = document.getElementById('aspectSelect');
    const anchorSelect = document.getElementById('anchorSelect');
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
            cropSinglePng(file);
        });
    }

    aspectSelect.addEventListener('change', () => {
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    anchorSelect.addEventListener('change', () => {
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    function cropSinglePng(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const origW = img.naturalWidth;
                const origH = img.naturalHeight;

                const aspect = aspectSelect.value;
                const anchor = anchorSelect.value;

                let targetRatio = 1;
                let isCircle = false;

                if (aspect === '1:1') targetRatio = 1;
                else if (aspect === '16:9') targetRatio = 16 / 9;
                else if (aspect === '9:16') targetRatio = 9 / 16;
                else if (aspect === '4:3') targetRatio = 4 / 3;
                else if (aspect === '3:2') targetRatio = 3 / 2;
                else if (aspect === 'circle') { targetRatio = 1; isCircle = true; }

                let cropW = origW;
                let cropH = Math.round(cropW / targetRatio);

                if (cropH > origH) {
                    cropH = origH;
                    cropW = Math.round(cropH * targetRatio);
                }

                let sx = Math.floor((origW - cropW) / 2);
                let sy = Math.floor((origH - cropH) / 2);

                if (anchor === 'top') sy = 0;
                else if (anchor === 'bottom') sy = origH - cropH;
                else if (anchor === 'left') sx = 0;
                else if (anchor === 'right') sx = origW - cropW;

                const canvas = document.createElement('canvas');
                canvas.width = cropW;
                canvas.height = cropH;
                const ctx = canvas.getContext('2d');

                if (isCircle) {
                    ctx.beginPath();
                    ctx.arc(cropW / 2, cropH / 2, cropW / 2, 0, Math.PI * 2);
                    ctx.closePath();
                    ctx.clip();
                }

                ctx.drawImage(img, sx, sy, cropW, cropH, 0, 0, cropW, cropH);

                canvas.toBlob(function(blob) {
                    const outUrl = URL.createObjectURL(blob);
                    const baseName = file.name.replace(/\.[^/.]+$/, "");
                    const targetFileName = `${baseName}_cropped_${cropW}x${cropH}.png`;

                    const fileItem = {
                        name: file.name,
                        targetName: targetFileName,
                        origDim: `${origW} \u00D7 ${origH}`,
                        targetDim: `${cropW} \u00D7 ${cropH}`,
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
            <td><span class="cropBadge">${item.targetDim} px</span></td>
            <td style="color: #db2777; font-weight: 800;">${formatBytes(item.size)}</td>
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
            a.download = `cropped_png_images.zip`;
            a.click();
            downloadAllZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All Cropped PNGs (.ZIP)';
        });
    });
});
</script>
@endsection
