@extends('layouts.app', ['title' => 'TIFF to PNG Converter - Convert TIFF/TIF to High-Quality PNG', 'platforms' => $platforms])

@section('content')
<style>
    .tiffPngWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .tiffPngHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tiffPngBadge {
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
    .tiffPngTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tiffPngSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tiffPngCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .tiffPngDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .tiffPngDropzone:hover, .tiffPngDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .tiffPngDropIcon {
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
    .tiffPngPreviewSection {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .tiffPngCanvasWrapper {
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
    .tiffPngCanvasWrapper img {
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 4px;
    }
    .tiffPngStatsBar {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        padding: 0 4px;
    }

    /* Action Area */
    .tiffPngActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .tiffPngDlBtn {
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
    .tiffPngDlBtn:hover {
        background: #047857;
    }

    .tiffPngGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .tiffPngGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="tiffPngWrap">
    <div class="tiffPngHeader">
        <div class="tiffPngBadge"><i class="fas fa-arrow-right-arrow-left"></i> High-Resolution Tagged Image Decoder</div>
        <h1 class="tiffPngTitle">TIFF to PNG Converter</h1>
        <p class="tiffPngSub">Convert professional TIFF/TIF graphics into universal 32-bit transparent PNG images with instant browser decoding and lossless fidelity.</p>
    </div>

    <div class="tiffPngCard">
        <!-- Dropzone -->
        <div class="tiffPngDropzone" id="tiffPngDropzone">
            <input type="file" id="tiffPngFileInput" accept="image/tiff,.tif,.tiff" style="display: none;">
            <div class="tiffPngDropIcon"><i class="fas fa-file-invoice"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop TIFF / TIF Image</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Supports uncompressed, RGB, RGBA, and baseline TIFF formats</p>
        </div>

        <!-- Preview Area -->
        <div class="tiffPngPreviewSection" id="tiffPngPreviewSection">
            <div class="tiffPngCanvasWrapper">
                <img id="pngPreview" src="" alt="Converted PNG Preview">
            </div>
            <div class="tiffPngStatsBar">
                <span id="tiffPngDimSpan">0 x 0 px</span>
                <span id="tiffPngSizeSpan" style="color: #059669;">0 KB</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="tiffPngActionArea" id="tiffPngActionArea">
            <button type="button" class="tiffPngDlBtn" id="pngDlBtn">
                <i class="fas fa-download"></i> Download Converted PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="tiffPngGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Why Convert TIFF to PNG?</h4>
            <ul class="tiffPngGuideList">
                <li><strong>Browser Compatibility:</strong> Standard web browsers cannot render raw TIFF images natively. PNG makes your publishing files viewable everywhere.</li>
                <li><strong>Retains Transparency & Sharpness:</strong> Preserves 32-bit alpha transparency without introducing lossy compression artifacts.</li>
            </ul>
        </div>
    </div>
</div>

<!-- UTIF Library for robust multi-format TIFF decoding -->
<script src="https://cdn.jsdelivr.net/npm/utif@3.1.0/UTIF.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('tiffPngDropzone');
    const fileInput = document.getElementById('tiffPngFileInput');
    const previewSection = document.getElementById('tiffPngPreviewSection');
    const actionArea = document.getElementById('tiffPngActionArea');

    const pngPreview = document.getElementById('pngPreview');
    const tiffPngDimSpan = document.getElementById('tiffPngDimSpan');
    const tiffPngSizeSpan = document.getElementById('tiffPngSizeSpan');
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
            const buffer = e.target.result;

            try {
                // Decode TIFF with UTIF
                const ifds = UTIF.decode(buffer);
                if (ifds && ifds.length > 0) {
                    const firstIFD = ifds[0];
                    UTIF.decodeImage(buffer, firstIFD);
                    const rgba = UTIF.toRGBA8(firstIFD);

                    const w = firstIFD.width;
                    const h = firstIFD.height;
                    tiffPngDimSpan.textContent = `${w} x ${h} px`;

                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    const imgData = ctx.createImageData(w, h);
                    imgData.data.set(rgba);
                    ctx.putImageData(imgData, 0, 0);

                    canvas.toBlob(function(blob) {
                        if (!blob) return;
                        convertedBlob = blob;
                        pngPreview.src = URL.createObjectURL(blob);
                        tiffPngSizeSpan.textContent = formatBytes(blob.size);

                        previewSection.style.display = 'block';
                        actionArea.style.display = 'block';
                    }, 'image/png');
                    return;
                }
            } catch (err) {
                console.warn('UTIF decode fallback to native image', err);
            }

            // Fallback native Image loader
            const blobUrl = URL.createObjectURL(file);
            const img = new Image();
            img.onload = function() {
                const w = img.naturalWidth;
                const h = img.naturalHeight;
                tiffPngDimSpan.textContent = `${w} x ${h} px`;

                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, w, h);

                canvas.toBlob(function(blob) {
                    if (!blob) return;
                    convertedBlob = blob;
                    pngPreview.src = URL.createObjectURL(blob);
                    tiffPngSizeSpan.textContent = formatBytes(blob.size);

                    previewSection.style.display = 'block';
                    actionArea.style.display = 'block';
                }, 'image/png');
            };
            img.src = blobUrl;
        };
        reader.readAsArrayBuffer(file);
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
