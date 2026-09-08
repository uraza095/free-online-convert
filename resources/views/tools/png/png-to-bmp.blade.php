@extends('layouts.app', ['title' => 'PNG to BMP Converter - Convert PNG to Windows Bitmap (BMP)', 'platforms' => $platforms])

@section('content')
<style>
    .pngBmpWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngBmpHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngBmpBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngBmpTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngBmpSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngBmpCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngBmpDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngBmpDropzone:hover, .pngBmpDropzone.dragover {
        border-color: #4f46e5;
        background: #eef2ff;
    }
    .pngBmpDropIcon {
        width: 64px;
        height: 64px;
        background: #e0e7ff;
        color: #4f46e5;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .pngBmpControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngBmpControlRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 640px) {
        .pngBmpControlRow { grid-template-columns: 1fr; }
    }

    /* Preview Section */
    .pngBmpPreviewSection {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .pngBmpCanvasWrapper {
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
    .pngBmpCanvasWrapper img {
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 4px;
    }
    .pngBmpStatsBar {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        padding: 0 4px;
    }

    /* Action Area */
    .pngBmpActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngBmpDlBtn {
        background: #4f46e5;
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
    .pngBmpDlBtn:hover {
        background: #4338ca;
    }

    .pngBmpGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngBmpGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngBmpWrap">
    <div class="pngBmpHeader">
        <div class="pngBmpBadge"><i class="fas fa-file-image"></i> Uncompressed Windows DIB Bitmap Encoder</div>
        <h1 class="pngBmpTitle">PNG to BMP Converter</h1>
        <p class="pngBmpSub">Convert PNG images into standard Windows Bitmap (BMP) format in 24-bit RGB or 32-bit RGBA color mode with zero compression quality loss.</p>
    </div>

    <div class="pngBmpCard">
        <!-- Dropzone -->
        <div class="pngBmpDropzone" id="pngBmpDropzone">
            <input type="file" id="pngBmpFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngBmpDropIcon"><i class="fas fa-file-export"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side binary bitmap conversion</p>
        </div>

        <!-- Controls -->
        <div class="pngBmpControls" id="pngBmpControls">
            <div class="pngBmpControlRow">
                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">BMP Bit Depth Mode</label>
                    <select id="bitDepthSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="24" selected>24-bit TrueColor (RGB - Standard BMP)</option>
                        <option value="32">32-bit ARGB (Preserves Transparency Channel)</option>
                    </select>
                </div>

                <div id="bgFillWrap">
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Background Fill for 24-bit Mode</label>
                    <div style="display: flex; gap: 8px; align-items: center;">
                        <input type="color" id="bgFillColor" value="#ffffff" style="width: 44px; height: 38px; padding: 2px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                        <span style="font-size: 12.5px; color: #64748b;">(Replaces transparent pixels)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preview Area -->
        <div class="pngBmpPreviewSection" id="pngBmpPreviewSection">
            <div class="pngBmpCanvasWrapper">
                <img id="bmpPreview" src="" alt="BMP Preview">
            </div>
            <div class="pngBmpStatsBar">
                <span id="bmpDimSpan">0 x 0 px</span>
                <span id="bmpSizeSpan" style="color: #4f46e5;">0 KB</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngBmpActionArea" id="pngBmpActionArea">
            <button type="button" class="pngBmpDlBtn" id="bmpDlBtn">
                <i class="fas fa-download"></i> Download BMP File
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngBmpGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-info-circle" style="color: #4f46e5;"></i> About Windows Bitmap (BMP) Format</h4>
            <ul class="pngBmpGuideList">
                <li><strong>Uncompressed Raster Fidelity:</strong> BMP stores raw pixel arrays without lossy compression, widely supported by Windows systems, gaming engines, and legacy imaging software.</li>
                <li><strong>Binary DIB Header:</strong> Automatically generates compliant BITMAPFILEHEADER and BITMAPINFOHEADER binary structures.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngBmpDropzone');
    const fileInput = document.getElementById('pngBmpFileInput');
    const controls = document.getElementById('pngBmpControls');
    const previewSection = document.getElementById('pngBmpPreviewSection');
    const actionArea = document.getElementById('pngBmpActionArea');

    const bitDepthSelect = document.getElementById('bitDepthSelect');
    const bgFillWrap = document.getElementById('bgFillWrap');
    const bgFillColor = document.getElementById('bgFillColor');

    const bmpPreview = document.getElementById('bmpPreview');
    const bmpDimSpan = document.getElementById('bmpDimSpan');
    const bmpSizeSpan = document.getElementById('bmpSizeSpan');
    const bmpDlBtn = document.getElementById('bmpDlBtn');

    let originalFile = null;
    let originalImg = null;
    let bmpBlob = null;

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
            alert('Please select an image file.');
            return;
        }

        originalFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            originalImg = new Image();
            originalImg.onload = function() {
                controls.style.display = 'block';
                previewSection.style.display = 'block';
                actionArea.style.display = 'block';

                convertPngToBmp();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    bitDepthSelect.addEventListener('change', function() {
        bgFillWrap.style.display = this.value === '24' ? 'block' : 'none';
        convertPngToBmp();
    });

    bgFillColor.addEventListener('input', convertPngToBmp);

    function convertPngToBmp() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;
        const bitDepth = parseInt(bitDepthSelect.value);

        bmpDimSpan.textContent = `${w} x ${h} px`;

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');

        if (bitDepth === 24) {
            ctx.fillStyle = bgFillColor.value;
            ctx.fillRect(0, 0, w, h);
        }

        ctx.drawImage(originalImg, 0, 0, w, h);
        const imgData = ctx.getImageData(0, 0, w, h);

        // Encode BMP ArrayBuffer
        const rowSize = bitDepth === 24 ? Math.floor((24 * w + 31) / 32) * 4 : w * 4;
        const pixelArraySize = rowSize * h;
        const fileSize = 54 + pixelArraySize;

        const buffer = new ArrayBuffer(fileSize);
        const view = new DataView(buffer);

        // BITMAPFILEHEADER (14 bytes)
        view.setUint16(0, 0x4D42, false); // "BM"
        view.setUint32(2, fileSize, true);
        view.setUint32(6, 0, true);
        view.setUint32(10, 54, true); // Offset to pixel data

        // BITMAPINFOHEADER (40 bytes)
        view.setUint32(14, 40, true);
        view.setInt32(18, w, true);
        view.setInt32(22, h, true); // positive = bottom-up
        view.setUint16(26, 1, true); // planes
        view.setUint16(28, bitDepth, true); // bits per pixel
        view.setUint32(30, 0, true); // compression (BI_RGB)
        view.setUint32(34, pixelArraySize, true);
        view.setInt32(38, 2835, true); // 72 DPI
        view.setInt32(42, 2835, true);
        view.setUint32(46, 0, true);
        view.setUint32(50, 0, true);

        // Pixel data (Bottom-Up BGR / BGRA)
        let pos = 54;
        const pixels = imgData.data;

        for (let y = h - 1; y >= 0; y--) {
            for (let x = 0; x < w; x++) {
                const idx = (y * w + x) * 4;
                const r = pixels[idx];
                const g = pixels[idx + 1];
                const b = pixels[idx + 2];
                const a = pixels[idx + 3];

                view.setUint8(pos++, b);
                view.setUint8(pos++, g);
                view.setUint8(pos++, r);

                if (bitDepth === 32) {
                    view.setUint8(pos++, a);
                }
            }

            if (bitDepth === 24) {
                const padding = rowSize - (w * 3);
                for (let p = 0; p < padding; p++) {
                    view.setUint8(pos++, 0);
                }
            }
        }

        bmpBlob = new Blob([buffer], { type: 'image/bmp' });
        bmpPreview.src = canvas.toDataURL();
        bmpSizeSpan.textContent = formatBytes(bmpBlob.size);
    }

    bmpDlBtn.addEventListener('click', function() {
        if (!bmpBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(bmpBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}.bmp`;
        a.click();
    });
});
</script>
@endsection
