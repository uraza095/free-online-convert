@extends('layouts.app', ['title' => 'PNG to ICO Favicon Generator - Create Multi-Resolution Favicon .ico Files Online', 'platforms' => $platforms])

@section('content')
<style>
    .pngIcoWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngIcoHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngIcoBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngIcoTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngIcoSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngIcoCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngIcoDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngIcoDropzone:hover, .pngIcoDropzone.dragover {
        border-color: #d97706;
        background: #fffbeb;
    }
    .pngIcoDropIcon {
        width: 64px;
        height: 64px;
        background: #fef3c7;
        color: #d97706;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .pngIcoControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .icoSizesGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 10px;
        margin-top: 10px;
    }
    .icoSizeOption {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        transition: all 0.15s;
    }
    .icoSizeOption:hover {
        border-color: #d97706;
    }
    .icoSizeOption input {
        accent-color: #d97706;
        cursor: pointer;
    }

    /* Preview Section */
    .pngIcoPreviewSection {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .icoPreviewsRow {
        display: flex;
        justify-content: center;
        align-items: flex-end;
        gap: 18px;
        flex-wrap: wrap;
        padding: 20px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        margin-bottom: 12px;
    }
    .icoPreviewItem {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
    }
    .icoPreviewItem img {
        background: transparent;
        image-rendering: -webkit-optimize-contrast;
    }
    .icoPreviewItem span {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
    }

    .pngIcoStatsBar {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        padding: 0 4px;
    }

    /* Action Area */
    .pngIcoActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngIcoDlBtn {
        background: #d97706;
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
    .pngIcoDlBtn:hover {
        background: #b45309;
    }

    .pngIcoGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngIcoGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngIcoWrap">
    <div class="pngIcoHeader">
        <div class="pngIcoBadge"><i class="fas fa-icons"></i> Windows Icon & Favicon Generator</div>
        <h1 class="pngIcoTitle">PNG to ICO Converter</h1>
        <p class="pngIcoSub">Convert transparent PNG logos and icons into multi-resolution `.ico` files compatible with website favicons, Windows desktop shortcuts, and app icons.</p>
    </div>

    <div class="pngIcoCard">
        <!-- Dropzone -->
        <div class="pngIcoDropzone" id="pngIcoDropzone">
            <input type="file" id="pngIcoFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngIcoDropIcon"><i class="fas fa-file-shield"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Multi-size bundle packaging with full alpha transparency</p>
        </div>

        <!-- Controls -->
        <div class="pngIcoControls" id="pngIcoControls">
            <label style="font-size: 13.5px; font-weight: 800; color: #0f172a; display: block; margin-bottom: 2px;">
                Select Icon Resolution Layers to Include:
            </label>
            <p style="font-size: 12.5px; color: #64748b; margin: 0 0 10px;">Select all desired icon sizes to bundle inside the single `.ico` file.</p>

            <div class="icoSizesGrid">
                <label class="icoSizeOption">
                    <input type="checkbox" class="sizeCheckbox" value="16" checked> 16x16 (Favicon)
                </label>
                <label class="icoSizeOption">
                    <input type="checkbox" class="sizeCheckbox" value="32" checked> 32x32 (Standard)
                </label>
                <label class="icoSizeOption">
                    <input type="checkbox" class="sizeCheckbox" value="48" checked> 48x48 (Desktop)
                </label>
                <label class="icoSizeOption">
                    <input type="checkbox" class="sizeCheckbox" value="64"> 64x64 (HiDPI)
                </label>
                <label class="icoSizeOption">
                    <input type="checkbox" class="sizeCheckbox" value="128"> 128x128 (Large)
                </label>
                <label class="icoSizeOption">
                    <input type="checkbox" class="sizeCheckbox" value="256" checked> 256x256 (Jumbo)
                </label>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="pngIcoPreviewSection" id="pngIcoPreviewSection">
            <div class="icoPreviewsRow" id="icoPreviewsRow"></div>
            <div class="pngIcoStatsBar">
                <span id="icoLayersSpan">3 Layers Selected</span>
                <span id="icoSizeSpan" style="color: #d97706;">0 KB</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngIcoActionArea" id="pngIcoActionArea">
            <button type="button" class="pngIcoDlBtn" id="icoDlBtn">
                <i class="fas fa-download"></i> Download Multi-Size favicon.ico
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngIcoGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #d97706;"></i> Multi-Resolution .ICO Architecture</h4>
            <ul class="pngIcoGuideList">
                <li><strong>All-in-One Container:</strong> An `.ico` file holds multiple embedded PNG resolutions. Operating systems and web browsers automatically select the sharpest dimension for each display scenario.</li>
                <li><strong>Browser Favicon Standard:</strong> Including 16x16, 32x32, and 48x48 ensures crisp rendering in browser tabs, bookmarks, and mobile home screen shortcuts.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngIcoDropzone');
    const fileInput = document.getElementById('pngIcoFileInput');
    const controls = document.getElementById('pngIcoControls');
    const previewSection = document.getElementById('pngIcoPreviewSection');
    const actionArea = document.getElementById('pngIcoActionArea');

    const checkboxes = document.querySelectorAll('.sizeCheckbox');
    const icoPreviewsRow = document.getElementById('icoPreviewsRow');
    const icoLayersSpan = document.getElementById('icoLayersSpan');
    const icoSizeSpan = document.getElementById('icoSizeSpan');
    const icoDlBtn = document.getElementById('icoDlBtn');

    let originalFile = null;
    let originalImg = null;
    let icoBlob = null;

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
            alert('Please select a valid image file.');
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

                buildIcoBundle();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    checkboxes.forEach(cb => cb.addEventListener('change', buildIcoBundle));

    async function buildIcoBundle() {
        if (!originalImg) return;

        const selectedSizes = Array.from(checkboxes)
            .filter(cb => cb.checked)
            .map(cb => parseInt(cb.value))
            .sort((a, b) => a - b);

        if (selectedSizes.length === 0) {
            alert('Please select at least one icon size.');
            return;
        }

        icoLayersSpan.textContent = `${selectedSizes.length} Layer${selectedSizes.length > 1 ? 's' : ''} Selected (${selectedSizes.map(s => s + 'x' + s).join(', ')})`;
        icoPreviewsRow.innerHTML = '';

        // Render each size to PNG buffer
        const pngBuffers = [];

        for (const size of selectedSizes) {
            const canvas = document.createElement('canvas');
            canvas.width = size;
            canvas.height = size;
            const ctx = canvas.getContext('2d');
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(originalImg, 0, 0, size, size);

            // Add preview card
            const item = document.createElement('div');
            item.className = 'icoPreviewItem';
            const previewImg = document.createElement('img');
            previewImg.width = Math.min(size, 64);
            previewImg.height = Math.min(size, 64);
            previewImg.src = canvas.toDataURL('image/png');
            const label = document.createElement('span');
            label.textContent = `${size}x${size}`;
            item.appendChild(previewImg);
            item.appendChild(label);
            icoPreviewsRow.appendChild(item);

            const blob = await new Promise(res => canvas.toBlob(res, 'image/png'));
            const arrayBuffer = await blob.arrayBuffer();
            pngBuffers.push({ size, buffer: new Uint8Array(arrayBuffer) });
        }

        // Build Multi-Image ICO Binary File
        const count = pngBuffers.length;
        const headerSize = 6;
        const dirEntrySize = 16;
        const dirTotalSize = dirEntrySize * count;
        let offset = headerSize + dirTotalSize;

        let totalIcoSize = offset;
        pngBuffers.forEach(item => totalIcoSize += item.buffer.length);

        const icoBuffer = new ArrayBuffer(totalIcoSize);
        const view = new DataView(icoBuffer);
        const u8 = new Uint8Array(icoBuffer);

        // ICONDIR Header (6 bytes)
        view.setUint16(0, 0, true);     // Reserved (0)
        view.setUint16(2, 1, true);     // Type (1 = ICO)
        view.setUint16(4, count, true); // Image Count

        // ICONDIRENTRY (16 bytes each)
        let dirPos = 6;
        let currentOffset = offset;

        for (let i = 0; i < count; i++) {
            const item = pngBuffers[i];
            const s = item.size === 256 ? 0 : item.size;

            view.setUint8(dirPos, s);                 // Width (0 = 256)
            view.setUint8(dirPos + 1, s);             // Height (0 = 256)
            view.setUint8(dirPos + 2, 0);             // Color Palette count (0 = no palette)
            view.setUint8(dirPos + 3, 0);             // Reserved
            view.setUint16(dirPos + 4, 1, true);      // Color Planes (1)
            view.setUint16(dirPos + 6, 32, true);     // Bits per pixel (32-bit RGBA)
            view.setUint32(dirPos + 8, item.buffer.length, true); // Bytes in resource
            view.setUint32(dirPos + 12, currentOffset, true);     // Offset of image data

            // Copy PNG bytes to offset
            u8.set(item.buffer, currentOffset);

            currentOffset += item.buffer.length;
            dirPos += dirEntrySize;
        }

        icoBlob = new Blob([icoBuffer], { type: 'image/x-icon' });
        icoSizeSpan.textContent = formatBytes(icoBlob.size);
    }

    icoDlBtn.addEventListener('click', function() {
        if (!icoBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(icoBlob);
        a.download = 'favicon.ico';
        a.click();
    });
});
</script>
@endsection
