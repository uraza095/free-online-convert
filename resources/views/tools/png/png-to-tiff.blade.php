@extends('layouts.app', ['title' => 'PNG to TIFF Converter - Convert PNG to High-Resolution TIFF (TIF)', 'platforms' => $platforms])

@section('content')
<style>
    .pngTiffWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngTiffHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngTiffBadge {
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
    .pngTiffTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngTiffSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngTiffCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngTiffDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngTiffDropzone:hover, .pngTiffDropzone.dragover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .pngTiffDropIcon {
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
    .pngTiffControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngTiffControlRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 640px) {
        .pngTiffControlRow { grid-template-columns: 1fr; }
    }

    /* Preview Section */
    .pngTiffPreviewSection {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .pngTiffCanvasWrapper {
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
    .pngTiffCanvasWrapper img {
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 4px;
    }
    .pngTiffStatsBar {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        padding: 0 4px;
    }

    /* Action Area */
    .pngTiffActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngTiffDlBtn {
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
    .pngTiffDlBtn:hover {
        background: #0369a1;
    }

    .pngTiffGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngTiffGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngTiffWrap">
    <div class="pngTiffHeader">
        <div class="pngTiffBadge"><i class="fas fa-print"></i> Professional Publishing & Print Standard</div>
        <h1 class="pngTiffTitle">PNG to TIFF Converter</h1>
        <p class="pngTiffSub">Convert PNG graphics into uncompressed, high-resolution Tagged Image File Format (TIFF/TIF) with customizable print DPI and alpha channels.</p>
    </div>

    <div class="pngTiffCard">
        <!-- Dropzone -->
        <div class="pngTiffDropzone" id="pngTiffDropzone">
            <input type="file" id="pngTiffFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngTiffDropIcon"><i class="fas fa-file-invoice"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side binary TIFF 6.0 compilation</p>
        </div>

        <!-- Controls -->
        <div class="pngTiffControls" id="pngTiffControls">
            <div class="pngTiffControlRow">
                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Print Target Resolution (DPI)</label>
                    <select id="dpiSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="300" selected>300 DPI (Commercial Print & Publishing)</option>
                        <option value="600">600 DPI (Ultra High Definition Print)</option>
                        <option value="150">150 DPI (Standard Document / PDF)</option>
                        <option value="72">72 DPI (Standard Web Screen)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Color Space & Channels</label>
                    <select id="tiffColorMode" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="32" selected>32-bit RGBA (RGB + Alpha Transparency)</option>
                        <option value="24">24-bit RGB (Flattened Print RGB)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Preview Area -->
        <div class="pngTiffPreviewSection" id="pngTiffPreviewSection">
            <div class="pngTiffCanvasWrapper">
                <img id="tiffPreview" src="" alt="TIFF Preview">
            </div>
            <div class="pngTiffStatsBar">
                <span id="tiffDimSpan">0 x 0 px</span>
                <span id="tiffSizeSpan" style="color: #0284c7;">0 KB</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngTiffActionArea" id="pngTiffActionArea">
            <button type="button" class="pngTiffDlBtn" id="tiffDlBtn">
                <i class="fas fa-download"></i> Download TIFF Image (.tif)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngTiffGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-info-circle" style="color: #0284c7;"></i> Why Use TIFF (Tagged Image File Format)?</h4>
            <ul class="pngTiffGuideList">
                <li><strong>Archival & Commercial Printing:</strong> TIFF is the gold standard for desktop publishing (Adobe InDesign, Illustrator), photography archives, and medical imaging.</li>
                <li><strong>Compliant TIFF 6.0 Structure:</strong> Encodes valid Image File Headers (IFH) and Image File Directories (IFD) with baseline planar tags and resolution tags.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngTiffDropzone');
    const fileInput = document.getElementById('pngTiffFileInput');
    const controls = document.getElementById('pngTiffControls');
    const previewSection = document.getElementById('pngTiffPreviewSection');
    const actionArea = document.getElementById('pngTiffActionArea');

    const dpiSelect = document.getElementById('dpiSelect');
    const tiffColorMode = document.getElementById('tiffColorMode');

    const tiffPreview = document.getElementById('tiffPreview');
    const tiffDimSpan = document.getElementById('tiffDimSpan');
    const tiffSizeSpan = document.getElementById('tiffSizeSpan');
    const tiffDlBtn = document.getElementById('tiffDlBtn');

    let originalFile = null;
    let originalImg = null;
    let tiffBlob = null;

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

                convertPngToTiff();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    dpiSelect.addEventListener('change', convertPngToTiff);
    tiffColorMode.addEventListener('change', convertPngToTiff);

    function convertPngToTiff() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;
        const is32 = tiffColorMode.value === '32';
        const samplesPerPixel = is32 ? 4 : 3;
        const dpi = parseInt(dpiSelect.value) || 300;

        tiffDimSpan.textContent = `${w} x ${h} px (${dpi} DPI)`;

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');

        if (!is32) {
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, w, h);
        }

        ctx.drawImage(originalImg, 0, 0, w, h);
        const imgData = ctx.getImageData(0, 0, w, h).data;

        // Build TIFF 6.0 Binary Structure (Little-Endian "II")
        const rawDataLength = w * h * samplesPerPixel;
        const ifdEntriesCount = 14;
        const ifdSize = 2 + (ifdEntriesCount * 12) + 4;
        const extraDataSize = 64; // For BitsPerSample & Resolution values
        const totalSize = 8 + rawDataLength + ifdSize + extraDataSize;

        const buffer = new ArrayBuffer(totalSize);
        const view = new DataView(buffer);
        const u8 = new Uint8Array(buffer);

        // 1. Header (8 bytes)
        view.setUint16(0, 0x4949, true); // "II" (Intel Little-Endian)
        view.setUint16(2, 42, true);     // Magic Number
        const ifdOffset = 8 + rawDataLength;
        view.setUint32(4, ifdOffset, true); // Offset to first IFD

        // 2. Pixel Strip Data
        let pos = 8;
        for (let i = 0; i < w * h; i++) {
            const idx = i * 4;
            u8[pos++] = imgData[idx];     // R
            u8[pos++] = imgData[idx + 1]; // G
            u8[pos++] = imgData[idx + 2]; // B
            if (is32) {
                u8[pos++] = imgData[idx + 3]; // A
            }
        }

        // 3. Extra Data Area (after IFD)
        const extraDataOffset = ifdOffset + ifdSize;
        let extraPos = extraDataOffset;

        // BitsPerSample [8, 8, 8 (, 8)]
        const bitsPerSampleOffset = extraPos;
        view.setUint16(extraPos, 8, true); extraPos += 2;
        view.setUint16(extraPos, 8, true); extraPos += 2;
        view.setUint16(extraPos, 8, true); extraPos += 2;
        if (is32) {
            view.setUint16(extraPos, 8, true); extraPos += 2;
        }

        // XResolution Rational (DPI / 1)
        const xResOffset = extraPos;
        view.setUint32(extraPos, dpi, true); extraPos += 4;
        view.setUint32(extraPos, 1, true); extraPos += 4;

        // YResolution Rational (DPI / 1)
        const yResOffset = extraPos;
        view.setUint32(extraPos, dpi, true); extraPos += 4;
        view.setUint32(extraPos, 1, true); extraPos += 4;

        // 4. IFD Entries
        let ifdPos = ifdOffset;
        view.setUint16(ifdPos, ifdEntriesCount, true); ifdPos += 2;

        function addTag(tag, type, count, valOrOffset) {
            view.setUint16(ifdPos, tag, true);
            view.setUint16(ifdPos + 2, type, true);
            view.setUint32(ifdPos + 4, count, true);
            view.setUint32(ifdPos + 8, valOrOffset, true);
            ifdPos += 12;
        }

        addTag(256, 3, 1, w); // ImageWidth
        addTag(257, 3, 1, h); // ImageLength
        addTag(258, 3, samplesPerPixel, bitsPerSampleOffset); // BitsPerSample
        addTag(259, 3, 1, 1); // Compression (1 = Uncompressed)
        addTag(262, 3, 1, 2); // PhotometricInterpretation (2 = RGB)
        addTag(273, 4, 1, 8); // StripOffsets (Points to pixel data at 8)
        addTag(277, 3, 1, samplesPerPixel); // SamplesPerPixel
        addTag(278, 3, 1, h); // RowsPerStrip
        addTag(279, 4, 1, rawDataLength); // StripByteCounts
        addTag(282, 5, 1, xResOffset); // XResolution
        addTag(283, 5, 1, yResOffset); // YResolution
        addTag(284, 3, 1, 1); // PlanarConfiguration (1 = Chunks)
        addTag(296, 3, 1, 2); // ResolutionUnit (2 = Inch)
        addTag(338, 3, 1, is32 ? 2 : 0); // ExtraSamples (2 = Unassociated Alpha)

        view.setUint32(ifdPos, 0, true); // Next IFD = 0 (End)

        tiffBlob = new Blob([buffer], { type: 'image/tiff' });
        tiffPreview.src = canvas.toDataURL();
        tiffSizeSpan.textContent = formatBytes(tiffBlob.size);
    }

    tiffDlBtn.addEventListener('click', function() {
        if (!tiffBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(tiffBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}.tif`;
        a.click();
    });
});
</script>
@endsection
