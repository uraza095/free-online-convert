@extends('layouts.app', ['title' => 'BMP to PNG Converter - Convert Bitmap to High-Quality PNG', 'platforms' => $platforms])

@section('content')
<style>
    .bmpPngWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bmpPngHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bmpPngBadge {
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
    .bmpPngTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bmpPngSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bmpPngCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bmpPngDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bmpPngDropzone:hover, .bmpPngDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .bmpPngDropIcon {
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

    /* Preview Section */
    .bmpPngPreviewSection {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .bmpPngCanvasWrapper {
        min-height: 280px;
        max-height: 480px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 16px;
        margin-bottom: 12px;
    }
    .bmpPngCanvasWrapper img {
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 4px;
    }
    .bmpPngStatsBar {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        padding: 0 4px;
    }

    /* Action Area */
    .bmpPngActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bmpPngDlBtn {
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
    .bmpPngDlBtn:hover {
        background: #047857;
    }

    .bmpPngGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bmpPngGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bmpPngWrap">
    <div class="bmpPngHeader">
        <div class="bmpPngBadge"><i class="fas fa-arrow-right-arrow-left"></i> High-Speed DIB to PNG Decoder</div>
        <h1 class="bmpPngTitle">BMP to PNG Converter</h1>
        <p class="bmpPngSub">Convert Windows Bitmap (.bmp) files into lightweight, universal 32-bit PNG format with lossless image compression and instant browser download.</p>
    </div>

    <div class="bmpPngCard">
        <!-- Dropzone -->
        <div class="bmpPngDropzone" id="bmpPngDropzone">
            <input type="file" id="bmpPngFileInput" accept="image/bmp,.bmp" style="display: none;">
            <div class="bmpPngDropIcon"><i class="fas fa-file-image"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop BMP Image</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Supports all standard 1-bit, 4-bit, 8-bit, 16-bit, 24-bit, and 32-bit BMP formats</p>
        </div>

        <!-- Preview Area -->
        <div class="bmpPngPreviewSection" id="bmpPngPreviewSection">
            <div class="bmpPngCanvasWrapper">
                <img id="pngPreview" src="" alt="Converted PNG Preview">
            </div>
            <div class="bmpPngStatsBar">
                <span id="bmpPngDimSpan">0 x 0 px</span>
                <span id="bmpPngSizeSpan" style="color: #059669;">0 KB</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="bmpPngActionArea" id="bmpPngActionArea">
            <button type="button" class="bmpPngDlBtn" id="pngDlBtn">
                <i class="fas fa-download"></i> Download Converted PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bmpPngGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Benefits of Converting BMP to PNG</h4>
            <ul class="bmpPngGuideList">
                <li><strong>Massive File Size Reduction:</strong> Uncompressed BMP files are typically 5x to 10x larger than equivalent lossless PNG files.</li>
                <li><strong>Universal Web Compatibility:</strong> PNG is fully supported across all modern web browsers, mobile apps, and social platforms, unlike legacy BMP files.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bmpPngDropzone');
    const fileInput = document.getElementById('bmpPngFileInput');
    const previewSection = document.getElementById('bmpPngPreviewSection');
    const actionArea = document.getElementById('bmpPngActionArea');

    const pngPreview = document.getElementById('pngPreview');
    const bmpPngDimSpan = document.getElementById('bmpPngDimSpan');
    const bmpPngSizeSpan = document.getElementById('bmpPngSizeSpan');
    const pngDlBtn = document.getElementById('pngDlBtn');

    let originalFile = null;
    let convertedBlob = null;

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
        originalFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                const w = img.naturalWidth;
                const h = img.naturalHeight;
                bmpPngDimSpan.textContent = `${w} x ${h} px`;

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);

                canvas.toBlob(function(blob) {
                    if (!blob) return;
                    convertedBlob = blob;
                    pngPreview.src = URL.createObjectURL(blob);
                    bmpPngSizeSpan.textContent = formatBytes(blob.size);

                    previewSection.style.display = 'block';
                    actionArea.style.display = 'block';
                }, 'image/png');
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    pngDlBtn.addEventListener('click', function() {
        if (!convertedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(convertedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-converted.png`;
        a.click();
    });
});
</script>
@endsection
