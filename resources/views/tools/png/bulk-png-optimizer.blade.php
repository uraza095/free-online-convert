@extends('layouts.app', ['title' => 'Bulk PNG Optimizer - Enhance & Optimize Multiple PNGs Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkOptWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkOptHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkOptBadge {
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
    .bulkOptTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkOptSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkOptCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkOptDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkOptDropzone:hover, .bulkOptDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .bulkOptDropIcon {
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
    .bulkOptControls {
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
    .optBadge {
        background: #dcfce7;
        color: #16a34a;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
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
    .bulkOptActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bulkOptDlAllBtn {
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
    .bulkOptDlAllBtn:hover {
        background: #047857;
    }

    .bulkOptGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkOptGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkOptWrap">
    <div class="bulkOptHeader">
        <div class="bulkOptBadge"><i class="fas fa-wand-magic-sparkles"></i> Batch Visual Clarity & Quality Booster</div>
        <h1 class="bulkOptTitle">Bulk PNG Optimizer</h1>
        <p class="bulkOptSub">Enhance sharpness, contrast, color vibrance, and visual clarity across batches of PNG images simultaneously with transparent alpha preservation.</p>
    </div>

    <div class="bulkOptCard">
        <!-- Dropzone -->
        <div class="bulkOptDropzone" id="bulkOptDropzone">
            <input type="file" id="bulkOptFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkOptDropIcon"><i class="fas fa-sliders"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG images to enhance simultaneously</p>
        </div>

        <!-- Controls -->
        <div class="bulkOptControls" id="bulkOptControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Optimization Profile</label>
                    <select id="profileSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="web-crisp" selected>Web Crisp (Mild Sharpen + 10% Contrast)</option>
                        <option value="vivid">Vivid Graphics (Color Boost + High Contrast)</option>
                        <option value="ultra-sharp">Ultra Sharp (High 3x3 Laplacian Convolution)</option>
                        <option value="warm-vibrant">Warm & Vibrant (Boost Saturation & Warmth)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Sharpening Strength: <span id="sharpenVal" style="color: #059669;">Medium</span></label>
                    <select id="sharpenSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="medium" selected>Medium Sharpening</option>
                        <option value="subtle">Subtle Fine Detail</option>
                        <option value="strong">High Detail (Crisp Edges)</option>
                        <option value="none">No Sharpening</option>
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
                        <th>Status</th>
                        <th>Optimized Size</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkOptActionArea" id="bulkOptActionArea">
            <button type="button" class="bulkOptDlAllBtn" id="downloadAllZipBtn">
                <i class="fas fa-file-zipper"></i> Download All Optimized PNGs (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkOptGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-info" style="color: #059669;"></i> Batch Quality Optimization Highlights</h4>
            <ul class="bulkOptGuideList">
                <li><strong>Laplacian Convolution Kernels:</strong> Restores lost micro-contrast in UI icons, web logos, and product graphics.</li>
                <li><strong>Zero Color Bleeding:</strong> Retains 32-bit alpha transparency without introducing fringing halos.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bulkOptDropzone');
    const fileInput = document.getElementById('bulkOptFileInput');
    const controls = document.getElementById('bulkOptControls');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkOptActionArea');

    const profileSelect = document.getElementById('profileSelect');
    const sharpenSelect = document.getElementById('sharpenSelect');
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
            optimizeSinglePng(file);
        });
    }

    profileSelect.addEventListener('change', () => {
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    sharpenSelect.addEventListener('change', () => {
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    function optimizeSinglePng(file) {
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
                ctx.drawImage(img, 0, 0, w, h);

                const profile = profileSelect.value;
                const sharpenMode = sharpenSelect.value;

                let imgData = ctx.getImageData(0, 0, w, h);
                let data = imgData.data;

                // Color calibration
                let contrastFactor = 1.1;
                let satFactor = 1.1;

                if (profile === 'vivid') {
                    contrastFactor = 1.25;
                    satFactor = 1.35;
                } else if (profile === 'warm-vibrant') {
                    contrastFactor = 1.15;
                    satFactor = 1.25;
                }

                for (let i = 0; i < data.length; i += 4) {
                    if (data[i + 3] === 0) continue;

                    let r = data[i];
                    let g = data[i + 1];
                    let b = data[i + 2];

                    // Contrast
                    r = ((r - 128) * contrastFactor) + 128;
                    g = ((g - 128) * contrastFactor) + 128;
                    b = ((b - 128) * contrastFactor) + 128;

                    // Saturation
                    const gray = 0.2989 * r + 0.5870 * g + 0.1140 * b;
                    r = gray + (r - gray) * satFactor;
                    g = gray + (g - gray) * satFactor;
                    b = gray + (b - gray) * satFactor;

                    if (profile === 'warm-vibrant') {
                        r += 6;
                        b -= 4;
                    }

                    data[i] = Math.min(255, Math.max(0, Math.round(r)));
                    data[i + 1] = Math.min(255, Math.max(0, Math.round(g)));
                    data[i + 2] = Math.min(255, Math.max(0, Math.round(b)));
                }

                ctx.putImageData(imgData, 0, 0);

                // Optional Convolution Sharpening
                if (sharpenMode !== 'none') {
                    let weight = 0.3;
                    if (sharpenMode === 'subtle') weight = 0.15;
                    if (sharpenMode === 'strong' || profile === 'ultra-sharp') weight = 0.55;

                    const srcData = ctx.getImageData(0, 0, w, h);
                    const src = srcData.data;
                    const output = ctx.createImageData(w, h);
                    const dst = output.data;

                    for (let y = 1; y < h - 1; y++) {
                        for (let x = 1; x < w - 1; x++) {
                            const idx = (y * w + x) * 4;
                            const a = src[idx + 3];
                            if (a === 0) {
                                dst[idx + 3] = 0;
                                continue;
                            }

                            for (let c = 0; c < 3; c++) {
                                const val = src[idx + c] * (1 + 4 * weight) -
                                    (src[((y - 1) * w + x) * 4 + c] +
                                     src[((y + 1) * w + x) * 4 + c] +
                                     src[(y * w + (x - 1)) * 4 + c] +
                                     src[(y * w + (x + 1)) * 4 + c]) * weight;
                                dst[idx + c] = Math.min(255, Math.max(0, Math.round(val)));
                            }
                            dst[idx + 3] = a;
                        }
                    }
                    ctx.putImageData(output, 0, 0);
                }

                canvas.toBlob(function(blob) {
                    const outUrl = URL.createObjectURL(blob);
                    const baseName = file.name.replace(/\.[^/.]+$/, "");
                    const targetFileName = `${baseName}_optimized.png`;

                    const fileItem = {
                        name: file.name,
                        targetName: targetFileName,
                        dim: `${w} \u00D7 ${h}`,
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
            <td>${item.dim} px</td>
            <td><span class="optBadge"><i class="fas fa-check"></i> Enhanced</span></td>
            <td style="color: #059669; font-weight: 800;">${formatBytes(item.size)}</td>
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
            a.download = `optimized_png_images.zip`;
            a.click();
            downloadAllZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All Optimized PNGs (.ZIP)';
        });
    });
});
</script>
@endsection
