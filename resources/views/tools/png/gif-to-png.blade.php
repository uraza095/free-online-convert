@extends('layouts.app', ['title' => 'GIF to PNG Converter - Convert GIF to High-Quality PNG Online', 'platforms' => $platforms])

@section('content')
<style>
    .gifPngWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .gifPngHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .gifPngBadge {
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
    .gifPngTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .gifPngSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .gifPngCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .gifPngDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .gifPngDropzone:hover, .gifPngDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .gifPngDropIcon {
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
    .gifPngPreviewSection {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .gifPngCanvasWrapper {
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
    .gifPngCanvasWrapper img {
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 4px;
    }
    .gifPngStatsBar {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        padding: 0 4px;
    }

    /* Action Area */
    .gifPngActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .gifPngDlBtn {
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
    .gifPngDlBtn:hover {
        background: #047857;
    }

    .gifPngGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .gifPngGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="gifPngWrap">
    <div class="gifPngHeader">
        <div class="gifPngBadge"><i class="fas fa-arrow-right-arrow-left"></i> 32-Bit Transparent PNG Decoder</div>
        <h1 class="gifPngTitle">GIF to PNG Converter</h1>
        <p class="gifPngSub">Convert GIF images into crisp, uncompressed 32-bit transparent PNG format with high-fidelity color reconstruction and instant browser download.</p>
    </div>

    <div class="gifPngCard">
        <!-- Dropzone -->
        <div class="gifPngDropzone" id="gifPngDropzone">
            <input type="file" id="gifPngFileInput" accept="image/gif" style="display: none;">
            <div class="gifPngDropIcon"><i class="fas fa-file-image"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop GIF Image</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side decoding with alpha transparency support</p>
        </div>

        <!-- Preview Area -->
        <div class="gifPngPreviewSection" id="gifPngPreviewSection">
            <div class="gifPngCanvasWrapper">
                <img id="pngPreview" src="" alt="Converted PNG Preview">
            </div>
            <div class="gifPngStatsBar">
                <span id="gifPngDimSpan">0 x 0 px</span>
                <span id="gifPngSizeSpan" style="color: #059669;">0 KB</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="gifPngActionArea" id="gifPngActionArea">
            <button type="button" class="gifPngDlBtn" id="pngDlBtn">
                <i class="fas fa-download"></i> Download Converted PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="gifPngGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Why Convert GIF to PNG?</h4>
            <ul class="gifPngGuideList">
                <li><strong>Expanded Color Gamut:</strong> Unlocks true 24-bit/32-bit RGBA color representation (over 16.7 million colors) compared to GIF's 256-color limit.</li>
                <li><strong>Alpha Transparency Support:</strong> PNG supports multi-level alpha blending and smooth anti-aliased edges without the jagged halo effects common to 1-bit GIF transparency.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('gifPngDropzone');
    const fileInput = document.getElementById('gifPngFileInput');
    const previewSection = document.getElementById('gifPngPreviewSection');
    const actionArea = document.getElementById('gifPngActionArea');

    const pngPreview = document.getElementById('pngPreview');
    const gifPngDimSpan = document.getElementById('gifPngDimSpan');
    const gifPngSizeSpan = document.getElementById('gifPngSizeSpan');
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
                gifPngDimSpan.textContent = `${w} x ${h} px`;

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);

                canvas.toBlob(function(blob) {
                    if (!blob) return;
                    convertedBlob = blob;
                    pngPreview.src = URL.createObjectURL(blob);
                    gifPngSizeSpan.textContent = formatBytes(blob.size);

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
