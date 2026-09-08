@extends('layouts.app', ['title' => 'PNG Metadata Viewer - Inspect PNG Chunks, EXIF & Text Tags', 'platforms' => $platforms])

@section('content')
<style>
    .pngMetaWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngMetaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngMetaBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngMetaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngMetaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngMetaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngMetaDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngMetaDropzone:hover, .pngMetaDropzone.dragover {
        border-color: #4f46e5;
        background: #eef2ff;
    }
    .pngMetaDropIcon {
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

    /* Workspace */
    .pngMetaWorkspace {
        display: none;
        margin-bottom: 24px;
    }
    .pngMetaOverview {
        display: grid;
        grid-template-columns: 200px 1fr;
        gap: 24px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 640px) {
        .pngMetaOverview { grid-template-columns: 1fr; }
    }
    .pngMetaThumbBox {
        width: 100%;
        height: 180px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 12px 12px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .pngMetaThumbBox img {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    }

    .metaSummaryGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    @media (max-width: 480px) {
        .metaSummaryGrid { grid-template-columns: 1fr; }
    }
    .metaStatItem {
        display: flex;
        flex-direction: column;
    }
    .metaStatLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .metaStatVal {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Chunks Table */
    .chunksSectionTitle {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .chunksTable {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
        font-size: 13px;
    }
    .chunksTable th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 800;
        text-align: left;
        padding: 10px 14px;
        border-bottom: 2px solid #e2e8f0;
    }
    .chunksTable td {
        padding: 10px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #475569;
        font-family: inherit;
    }
    .chunkTagBadge {
        display: inline-block;
        background: #e0e7ff;
        color: #4f46e5;
        font-family: 'Fira Code', monospace;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 12px;
    }

    .metaJsonExportBtn {
        background: #4f46e5;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .metaJsonExportBtn:hover {
        background: #4338ca;
    }

    .pngMetaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngMetaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngMetaWrap">
    <div class="pngMetaHeader">
        <div class="pngMetaBadge"><i class="fas fa-microscope"></i> Binary PNG Chunk & EXIF Inspector</div>
        <h1 class="pngMetaTitle">PNG Metadata Viewer</h1>
        <p class="pngMetaSub">Inspect the internal binary chunk structure of any PNG image, including IHDR headers, tEXt annotations, color spaces, DPI resolutions, and embedded EXIF tags.</p>
    </div>

    <div class="pngMetaCard">
        <!-- Dropzone -->
        <div class="pngMetaDropzone" id="pngMetaDropzone">
            <input type="file" id="pngMetaFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngMetaDropIcon"><i class="fas fa-file-invoice"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side binary chunk analysis</p>
        </div>

        <!-- Workspace -->
        <div class="pngMetaWorkspace" id="pngMetaWorkspace">
            <!-- Overview Grid -->
            <div class="pngMetaOverview">
                <div class="pngMetaThumbBox">
                    <img id="metaThumb" src="" alt="Thumbnail">
                </div>
                <div class="metaSummaryGrid">
                    <div class="metaStatItem">
                        <span class="metaStatLabel">File Name</span>
                        <span class="metaStatVal" id="statFileName">-</span>
                    </div>
                    <div class="metaStatItem">
                        <span class="metaStatLabel">File Size</span>
                        <span class="metaStatVal" id="statFileSize">-</span>
                    </div>
                    <div class="metaStatItem">
                        <span class="metaStatLabel">Resolution</span>
                        <span class="metaStatVal" id="statDimensions">-</span>
                    </div>
                    <div class="metaStatItem">
                        <span class="metaStatLabel">Color Type</span>
                        <span class="metaStatVal" id="statColorType">-</span>
                    </div>
                    <div class="metaStatItem">
                        <span class="metaStatLabel">Bit Depth</span>
                        <span class="metaStatVal" id="statBitDepth">-</span>
                    </div>
                    <div class="metaStatItem">
                        <span class="metaStatLabel">Compression & Filter</span>
                        <span class="metaStatVal" id="statCompressFilter">-</span>
                    </div>
                </div>
            </div>

            <!-- Chunk Map Table -->
            <div class="chunksSectionTitle">
                <span>PNG Chunk Breakdown (<span id="chunkCountLabel">0 Chunks</span>)</span>
                <button type="button" class="metaJsonExportBtn" id="exportJsonBtn">
                    <i class="fas fa-download"></i> Export JSON
                </button>
            </div>

            <div style="overflow-x: auto;">
                <table class="chunksTable">
                    <thead>
                        <tr>
                            <th>Chunk Type</th>
                            <th>Payload Size</th>
                            <th>CRC Checksum</th>
                            <th>Extracted Metadata / Details</th>
                        </tr>
                    </thead>
                    <tbody id="chunksTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngMetaGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-info-circle" style="color: #4f46e5;"></i> Standard PNG Chunk Architecture</h4>
            <ul class="pngMetaGuideList">
                <li><strong>IHDR (Image Header):</strong> Critical header declaring width, height, bit depth, color type, compression method, filter method, and interlace mode.</li>
                <li><strong>tEXt / zTXt / iTXt:</strong> Stores text metadata such as Author, Software, Creation Time, Copyright, Prompt/Parameters (e.g. AI image generators).</li>
                <li><strong>pHYs:</strong> Specifies physical pixel dimensions and intended print DPI resolution.</li>
                <li><strong>eXIf:</strong> Holds raw camera metadata and orientation parameters.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngMetaDropzone');
    const fileInput = document.getElementById('pngMetaFileInput');
    const workspace = document.getElementById('pngMetaWorkspace');

    const metaThumb = document.getElementById('metaThumb');
    const statFileName = document.getElementById('statFileName');
    const statFileSize = document.getElementById('statFileSize');
    const statDimensions = document.getElementById('statDimensions');
    const statColorType = document.getElementById('statColorType');
    const statBitDepth = document.getElementById('statBitDepth');
    const statCompressFilter = document.getElementById('statCompressFilter');

    const chunkCountLabel = document.getElementById('chunkCountLabel');
    const chunksTableBody = document.getElementById('chunksTableBody');
    const exportJsonBtn = document.getElementById('exportJsonBtn');

    let parsedChunksData = [];
    let currentFileName = 'metadata';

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
        currentFileName = file.name;
        statFileName.textContent = file.name;
        statFileSize.textContent = formatBytes(file.size);
        metaThumb.src = URL.createObjectURL(file);

        const reader = new FileReader();
        reader.onload = function(e) {
            parsePngBuffer(e.target.result);
        };
        reader.readAsArrayBuffer(file);
    }

    function parsePngBuffer(buffer) {
        const view = new DataView(buffer);
        const u8 = new Uint8Array(buffer);

        // Verify PNG 8-byte Signature (89 50 4E 47 0D 0A 1A 0A)
        if (view.byteLength < 8 || view.getUint32(0) !== 0x89504E47 || view.getUint32(4) !== 0x0D0A1A0A) {
            alert('Invalid PNG signature. Please select a valid PNG image.');
            return;
        }

        parsedChunksData = [];
        chunksTableBody.innerHTML = '';

        let offset = 8;
        while (offset < view.byteLength) {
            const length = view.getUint32(offset);
            offset += 4;

            let type = '';
            for (let i = 0; i < 4; i++) {
                type += String.fromCharCode(u8[offset + i]);
            }
            offset += 4;

            const payload = u8.slice(offset, offset + length);
            offset += length;

            const crc = '0x' + view.getUint32(offset).toString(16).toUpperCase().padStart(8, '0');
            offset += 4;

            let details = '';

            // Parse specific chunks
            if (type === 'IHDR') {
                const ihdrView = new DataView(payload.buffer, payload.byteOffset, payload.byteLength);
                const w = ihdrView.getUint32(0);
                const h = ihdrView.getUint32(4);
                const bitDepth = payload[8];
                const colorTypeVal = payload[9];
                const colorTypes = {
                    0: 'Grayscale',
                    2: 'TrueColor (RGB)',
                    3: 'Indexed-Color (Palette)',
                    4: 'Grayscale with Alpha',
                    6: 'TrueColor with Alpha (RGBA)'
                };
                const colorType = colorTypes[colorTypeVal] || `Type ${colorTypeVal}`;

                statDimensions.textContent = `${w} \u00D7 ${h} px`;
                statBitDepth.textContent = `${bitDepth}-bit per sample`;
                statColorType.textContent = colorType;
                statCompressFilter.textContent = 'Deflate / Adaptive';

                details = `Width: ${w}px, Height: ${h}px, Bit Depth: ${bitDepth}, Color: ${colorType}`;
            } else if (type === 'tEXt') {
                let nullIdx = payload.indexOf(0);
                if (nullIdx !== -1) {
                    const key = new TextDecoder('iso-8859-1').decode(payload.slice(0, nullIdx));
                    const val = new TextDecoder('iso-8859-1').decode(payload.slice(nullIdx + 1));
                    details = `<strong>${key}:</strong> ${val}`;
                }
            } else if (type === 'iTXt') {
                let nullIdx = payload.indexOf(0);
                if (nullIdx !== -1) {
                    const key = new TextDecoder('utf-8').decode(payload.slice(0, nullIdx));
                    details = `<strong>${key}</strong> (International Text)`;
                }
            } else if (type === 'pHYs') {
                const physView = new DataView(payload.buffer, payload.byteOffset, payload.byteLength);
                const ppuX = physView.getUint32(0);
                const ppuY = physView.getUint32(4);
                const unit = payload[8];
                if (unit === 1) {
                    const dpiX = Math.round(ppuX * 0.0254);
                    const dpiY = Math.round(ppuY * 0.0254);
                    details = `${dpiX} \u00D7 ${dpiY} DPI (${ppuX} pixels/meter)`;
                } else {
                    details = `Aspect ratio ${ppuX}:${ppuY}`;
                }
            } else if (type === 'gAMA') {
                const gamma = view.getUint32(offset - 4 - length) / 100000;
                details = `Gamma: ${gamma}`;
            } else if (type === 'sRGB') {
                const intents = ['Perceptual', 'Relative Colorimetric', 'Saturation', 'Absolute Colorimetric'];
                details = `Standard RGB Rendering Intent: ${intents[payload[0]] || payload[0]}`;
            } else if (type === 'IDAT') {
                details = `Compressed Raster Image Data Strip`;
            } else if (type === 'IEND') {
                details = `Image End Terminator`;
            } else {
                details = `Binary Payload (${length} bytes)`;
            }

            parsedChunksData.push({ type, length, crc, details });

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><span class="chunkTagBadge">${type}</span></td>
                <td>${formatBytes(length)}</td>
                <td><code style="font-size: 11px; color: #64748b;">${crc}</code></td>
                <td>${details}</td>
            `;
            chunksTableBody.appendChild(row);
        }

        chunkCountLabel.textContent = `${parsedChunksData.length} Chunks`;
        workspace.style.display = 'block';
    }

    exportJsonBtn.addEventListener('click', function() {
        if (parsedChunksData.length === 0) return;
        const jsonStr = JSON.stringify({
            filename: currentFileName,
            total_chunks: parsedChunksData.length,
            chunks: parsedChunksData
        }, null, 2);

        const blob = new Blob([jsonStr], { type: 'application/json' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        const name = currentFileName.replace(/\.[^/.]+$/, "");
        a.download = `${name}-metadata.json`;
        a.click();
    });
});
</script>
@endsection
