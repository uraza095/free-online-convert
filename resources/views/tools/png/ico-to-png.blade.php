@extends('layouts.app', ['title' => 'ICO to PNG Converter - Extract PNGs from Windows .ico Files', 'platforms' => $platforms])

@section('content')
<style>
    .icoPngWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .icoPngHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .icoPngBadge {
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
    .icoPngTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .icoPngSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .icoPngCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .icoPngDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .icoPngDropzone:hover, .icoPngDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .icoPngDropIcon {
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

    /* Frames Gallery */
    .icoPngGallerySection {
        display: none;
        margin-bottom: 24px;
    }
    .icoPngGalleryTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .icoFramesGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 16px;
    }
    .icoFrameCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        transition: all 0.15s;
    }
    .icoFrameCard:hover {
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.08);
    }
    .icoFramePreview {
        width: 100px;
        height: 100px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 12px 12px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        overflow: hidden;
    }
    .icoFramePreview img {
        max-width: 85%;
        max-height: 85%;
        object-fit: contain;
        image-rendering: -webkit-optimize-contrast;
    }
    .icoFrameRes {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .icoFrameMeta {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 12px;
    }
    .icoFrameBtn {
        background: #059669;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s;
        width: 100%;
        justify-content: center;
    }
    .icoFrameBtn:hover {
        background: #047857;
    }

    .icoPngGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .icoPngGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="icoPngWrap">
    <div class="icoPngHeader">
        <div class="icoPngBadge"><i class="fas fa-arrow-right-arrow-left"></i> Multi-Resolution Favicon Decompiler</div>
        <h1 class="icoPngTitle">ICO to PNG Converter</h1>
        <p class="icoPngSub">Extract and convert individual resolution layers from Windows `.ico` and `favicon.ico` files into high-resolution transparent PNG images.</p>
    </div>

    <div class="icoPngCard">
        <!-- Dropzone -->
        <div class="icoPngDropzone" id="icoPngDropzone">
            <input type="file" id="icoPngFileInput" accept="image/x-icon,image/vnd.microsoft.icon,.ico" style="display: none;">
            <div class="icoPngDropIcon"><i class="fas fa-icons"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop ICO File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant parsing of all embedded icon resolution layers</p>
        </div>

        <!-- Gallery Section -->
        <div class="icoPngGallerySection" id="icoPngGallerySection">
            <div class="icoPngGalleryTitle">
                <span id="extractedCountLabel">Extracted Icon Resolutions</span>
            </div>
            <div class="icoFramesGrid" id="icoFramesGrid"></div>
        </div>

        <!-- Guide Box -->
        <div class="icoPngGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Why Extract PNGs from ICO Files?</h4>
            <ul class="icoPngGuideList">
                <li><strong>Access Highest Quality Assets:</strong> Modern `.ico` files contain high-res 256x256 or 128x128 PNG bitmaps that can be extracted cleanly for graphic design use.</li>
                <li><strong>Transparent Alpha Preservation:</strong> Automatically decodes and restores 32-bit transparent backgrounds for clean placement on web designs and social media.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('icoPngDropzone');
    const fileInput = document.getElementById('icoPngFileInput');
    const gallerySection = document.getElementById('icoPngGallerySection');
    const framesGrid = document.getElementById('icoFramesGrid');
    const extractedCountLabel = document.getElementById('extractedCountLabel');

    let originalFileName = 'favicon';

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
        originalFileName = file.name.replace(/\.[^/.]+$/, "");
        const reader = new FileReader();
        reader.onload = function(e) {
            parseIco(e.target.result, file);
        };
        reader.readAsArrayBuffer(file);
    }

    function parseIco(arrayBuffer, file) {
        const view = new DataView(arrayBuffer);
        const u8 = new Uint8Array(arrayBuffer);

        if (view.byteLength < 6) {
            fallbackImageLoad(file);
            return;
        }

        const reserved = view.getUint16(0, true);
        const type = view.getUint16(2, true);
        const count = view.getUint16(4, true);

        if (reserved !== 0 || (type !== 1 && type !== 2) || count === 0) {
            fallbackImageLoad(file);
            return;
        }

        framesGrid.innerHTML = '';
        extractedCountLabel.textContent = `Extracted ${count} Resolution Layer${count > 1 ? 's' : ''}`;
        gallerySection.style.display = 'block';

        let dirPos = 6;
        for (let i = 0; i < count; i++) {
            let width = view.getUint8(dirPos);
            let height = view.getUint8(dirPos + 1);
            if (width === 0) width = 256;
            if (height === 0) height = 256;

            const bpp = view.getUint16(dirPos + 6, true);
            const size = view.getUint32(dirPos + 8, true);
            const offset = view.getUint32(dirPos + 12, true);

            const frameBytes = u8.slice(offset, offset + size);
            renderFrameCard(frameBytes, width, height, bpp || 32);

            dirPos += 16;
        }
    }

    function renderFrameCard(bytes, width, height, bpp) {
        const isPng = bytes[0] === 0x89 && bytes[1] === 0x50 && bytes[2] === 0x4E && bytes[3] === 0x47;
        let blob;

        if (isPng) {
            blob = new Blob([bytes], { type: 'image/png' });
            displayCard(blob, width, height);
        } else {
            // BMP DIB payload inside ICO - draw via canvas
            const bmpHeader = new ArrayBuffer(14 + bytes.length);
            const headerView = new DataView(bmpHeader);
            headerView.setUint16(0, 0x4D42, false); // BM
            headerView.setUint32(2, 14 + bytes.length, true);
            headerView.setUint32(6, 0, true);
            headerView.setUint32(10, 14 + 40, true); // Offset
            new Uint8Array(bmpHeader).set(bytes, 14);

            const bmpBlob = new Blob([bmpHeader], { type: 'image/bmp' });
            const img = new Image();
            img.onload = function() {
                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);
                canvas.toBlob(function(pngBlob) {
                    displayCard(pngBlob, width, height);
                }, 'image/png');
            };
            img.onerror = function() {
                // Fallback direct blob
                blob = new Blob([bytes], { type: 'image/png' });
                displayCard(blob, width, height);
            };
            img.src = URL.createObjectURL(bmpBlob);
        }
    }

    function displayCard(blob, width, height) {
        const url = URL.createObjectURL(blob);
        const card = document.createElement('div');
        card.className = 'icoFrameCard';
        card.innerHTML = `
            <div class="icoFramePreview">
                <img src="${url}" alt="${width}x${height} PNG">
            </div>
            <div class="icoFrameRes">${width} &times; ${height} px</div>
            <div class="icoFrameMeta">${formatBytes(blob.size)} &bull; 32-bit PNG</div>
            <button type="button" class="icoFrameBtn">
                <i class="fas fa-download"></i> Download PNG
            </button>
        `;

        card.querySelector('.icoFrameBtn').addEventListener('click', function() {
            const a = document.createElement('a');
            a.href = url;
            a.download = `${originalFileName}-${width}x${height}.png`;
            a.click();
        });

        framesGrid.appendChild(card);
    }

    function fallbackImageLoad(file) {
        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = function() {
            const canvas = document.createElement('canvas');
            canvas.width = img.naturalWidth;
            canvas.height = img.naturalHeight;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0);

            canvas.toBlob(function(blob) {
                framesGrid.innerHTML = '';
                extractedCountLabel.textContent = `Extracted 1 Resolution Layer`;
                gallerySection.style.display = 'block';
                displayCard(blob, img.naturalWidth, img.naturalHeight);
            }, 'image/png');
        };
        img.src = url;
    }
});
</script>
@endsection
