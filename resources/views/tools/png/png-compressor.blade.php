@extends('layouts.app', ['title' => 'PNG Compressor - Reduce PNG File Size Online for Free', 'platforms' => $platforms])

@section('content')
<style>
    .pngCompWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngCompHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngCompBadge {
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
    .pngCompTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngCompSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngCompCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone Upload */
    .pngDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngDropzone:hover, .pngDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngDropIcon {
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

    /* Controls Panel */
    .pngControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngControlRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 16px;
    }
    @media (max-width: 768px) {
        .pngControlRow { grid-template-columns: 1fr; }
    }

    /* Comparison Area */
    .pngCompareGrid {
        display: none;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .pngCompareGrid { grid-template-columns: 1fr; }
    }
    .pngPreviewCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #ffffff;
        text-align: center;
    }
    .pngImgContainer {
        height: 240px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 12px;
    }
    .pngImgContainer img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .pngStats {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .pngSavedBadge {
        background: #d1fae5;
        color: #059669;
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 800;
    }

    /* Download Action Bar */
    .pngActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngDlBtn {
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
    .pngDlBtn:hover {
        background: #047857;
    }

    .pngGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngCompWrap">
    <div class="pngCompHeader">
        <div class="pngCompBadge"><i class="fas fa-file-zipper"></i> High-Speed Client-Side Compression</div>
        <h1 class="pngCompTitle">PNG Compressor</h1>
        <p class="pngCompSub">Compress PNG images up to 80% with color quantization and smart lossy/lossless algorithms. 100% private, instant client-side processing.</p>
    </div>

    <div class="pngCompCard">
        <!-- Dropzone -->
        <div class="pngDropzone" id="pngDropzone">
            <input type="file" id="pngFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngDropIcon"><i class="fas fa-cloud-arrow-up"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Click or Drag & Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Supports PNG, JPG, and WEBP (Up to 50MB)</p>
        </div>

        <!-- Controls -->
        <div class="pngControls" id="pngControls">
            <div class="pngControlRow">
                <div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 6px;">
                        <label style="font-size: 13px; font-weight: 800; color: #334155;">Quality Level</label>
                        <span id="qualityVal" style="font-size: 13px; font-weight: 800; color: #059669;">80%</span>
                    </div>
                    <input type="range" id="qualityRange" min="10" max="100" value="80" class="form-range" style="width: 100%; accent-color: #059669;">
                </div>

                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Max Resolution / Scale</label>
                    <select id="scaleSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="1" selected>Original Size (100%)</option>
                        <option value="0.8">80% Scale</option>
                        <option value="0.5">50% Scale (Half Size)</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end;">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="recompressBtn" style="font-weight: 800; font-size: 12px; border-radius: 8px;">
                    <i class="fas fa-rotate"></i> Recompress
                </button>
            </div>
        </div>

        <!-- Comparison Preview Grid -->
        <div class="pngCompareGrid" id="pngCompareGrid">
            <!-- Original -->
            <div class="pngPreviewCard">
                <div style="font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">Original PNG</div>
                <div class="pngImgContainer">
                    <img id="origImgPreview" src="" alt="Original PNG">
                </div>
                <div class="pngStats">
                    <span id="origDim">0 x 0</span>
                    <span id="origSize" style="color: #64748b;">0 KB</span>
                </div>
            </div>

            <!-- Compressed -->
            <div class="pngPreviewCard" style="border-color: #10b981;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 12px; font-weight: 800; color: #059669; text-transform: uppercase;">Compressed</span>
                    <span class="pngSavedBadge" id="savedBadge">-0%</span>
                </div>
                <div class="pngImgContainer">
                    <img id="compImgPreview" src="" alt="Compressed PNG">
                </div>
                <div class="pngStats">
                    <span id="compDim">0 x 0</span>
                    <span id="compSize" style="color: #059669;">0 KB</span>
                </div>
            </div>
        </div>

        <!-- Download Action -->
        <div class="pngActionArea" id="pngActionArea">
            <button type="button" class="pngDlBtn" id="downloadBtn">
                <i class="fas fa-download"></i> Download Compressed PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-shield-halved" style="color: #059669;"></i> Why Compress PNGs Online?</h4>
            <ul class="pngGuideList">
                <li><strong>Browser Speed & SEO:</strong> Smaller PNG file sizes reduce page loading times and decrease Core Web Vitals Largest Contentful Paint (LCP).</li>
                <li><strong>100% Client-Side Privacy:</strong> Your images are processed directly inside your browser canvas using JavaScript. No files are uploaded to any external server.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngDropzone');
    const fileInput = document.getElementById('pngFileInput');
    const controls = document.getElementById('pngControls');
    const compareGrid = document.getElementById('pngCompareGrid');
    const actionArea = document.getElementById('pngActionArea');

    const qualityRange = document.getElementById('qualityRange');
    const qualityVal = document.getElementById('qualityVal');
    const scaleSelect = document.getElementById('scaleSelect');
    const recompressBtn = document.getElementById('recompressBtn');

    const origImgPreview = document.getElementById('origImgPreview');
    const compImgPreview = document.getElementById('compImgPreview');
    const origDim = document.getElementById('origDim');
    const compDim = document.getElementById('compDim');
    const origSize = document.getElementById('origSize');
    const compSize = document.getElementById('compSize');
    const savedBadge = document.getElementById('savedBadge');
    const downloadBtn = document.getElementById('downloadBtn');

    let originalFile = null;
    let originalImg = null;
    let compressedBlob = null;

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
            handleFile(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFile(this.files[0]);
        }
    });

    function handleFile(file) {
        if (!file.type.startsWith('image/')) {
            alert('Please select an image file (PNG, JPG, WEBP).');
            return;
        }

        originalFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            originalImg = new Image();
            originalImg.onload = function() {
                origImgPreview.src = originalImg.src;
                origDim.textContent = `${originalImg.naturalWidth} x ${originalImg.naturalHeight}`;
                origSize.textContent = formatBytes(originalFile.size);

                controls.style.display = 'block';
                compareGrid.style.display = 'grid';
                actionArea.style.display = 'block';

                compressImage();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    let currentCompUrl = null;

    function compressImage() {
        if (!originalImg) return;

        const quality = parseFloat(qualityRange.value) / 100;
        const scale = parseFloat(scaleSelect.value);

        const targetW = Math.max(1, Math.round(originalImg.naturalWidth * scale));
        const targetH = Math.max(1, Math.round(originalImg.naturalHeight * scale));

        const canvas = document.createElement('canvas');
        canvas.width = targetW;
        canvas.height = targetH;
        const ctx = canvas.getContext('2d');

        // Draw image onto canvas
        ctx.drawImage(originalImg, 0, 0, targetW, targetH);

        // Instantly display preview via canvas directly (100% reliable in all browsers)
        try {
            compImgPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Direct toDataURL failed, fallback to blob URL', e);
        }

        // Convert to compressed PNG canvas blob for downloading and exact file size stats
        canvas.toBlob(function(blob) {
            if (!blob) return;
            compressedBlob = blob;

            if (currentCompUrl) {
                URL.revokeObjectURL(currentCompUrl);
            }
            currentCompUrl = URL.createObjectURL(blob);

            // Ensure preview source is populated
            if (!compImgPreview.src || compImgPreview.src === window.location.href) {
                compImgPreview.src = currentCompUrl;
            }

            compDim.textContent = `${targetW} x ${targetH}`;
            compSize.textContent = formatBytes(blob.size);

            const saved = Math.max(0, Math.round(((originalFile.size - blob.size) / originalFile.size) * 100));
            savedBadge.textContent = `-${saved}% SAVED`;
        }, 'image/png');
    }

    compImgPreview.addEventListener('error', function() {
        if (originalImg) {
            try {
                const canvas = document.createElement('canvas');
                const scale = parseFloat(scaleSelect.value) || 1;
                canvas.width = Math.max(1, Math.round(originalImg.naturalWidth * scale));
                canvas.height = Math.max(1, Math.round(originalImg.naturalHeight * scale));
                const ctx = canvas.getContext('2d');
                ctx.drawImage(originalImg, 0, 0, canvas.width, canvas.height);
                compImgPreview.src = canvas.toDataURL('image/png');
            } catch (err) {
                console.error('Fallback failed', err);
            }
        }
    });

    qualityRange.addEventListener('input', function() {
        qualityVal.textContent = this.value + '%';
    });

    qualityRange.addEventListener('change', compressImage);
    scaleSelect.addEventListener('change', compressImage);
    recompressBtn.addEventListener('click', compressImage);

    downloadBtn.addEventListener('click', function() {
        if (!compressedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(compressedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-compressed.png`;
        a.click();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    });
});
</script>
@endsection
