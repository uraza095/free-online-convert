@extends('layouts.app', ['title' => 'PNG Metadata Remover - Strip EXIF, Text & Location Data from PNG', 'platforms' => $platforms])

@section('content')
<style>
    .pngCleanWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngCleanHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngCleanBadge {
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
    .pngCleanTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngCleanSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngCleanCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngCleanDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngCleanDropzone:hover, .pngCleanDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngCleanDropIcon {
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

    /* Clean Workspace */
    .pngCleanWorkspace {
        display: none;
        margin-bottom: 24px;
    }

    .cleanStatsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 640px) {
        .cleanStatsGrid { grid-template-columns: 1fr; }
    }
    .cleanStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .cleanStatLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 4px;
    }
    .cleanStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Stripped list */
    .strippedSection {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 24px;
    }
    .strippedList {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }
    .strippedBadge {
        background: #fee2e2;
        color: #dc2626;
        font-size: 12px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'Fira Code', monospace;
    }
    .keptBadge {
        background: #d1fae5;
        color: #059669;
        font-size: 12px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'Fira Code', monospace;
    }

    /* Action Area */
    .pngCleanActionArea {
        text-align: center;
        margin-bottom: 24px;
    }
    .pngCleanDlBtn {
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
    .pngCleanDlBtn:hover {
        background: #047857;
    }

    .pngCleanGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngCleanGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngCleanWrap">
    <div class="pngCleanHeader">
        <div class="pngCleanBadge"><i class="fas fa-shield-halved"></i> 100% Privacy & Anonymity Sanitizer</div>
        <h1 class="pngCleanTitle">PNG Metadata Remover</h1>
        <p class="pngCleanSub">Strip hidden EXIF tags, GPS locations, author timestamps, and AI generation parameters from PNG files without recompressing or losing pixel quality.</p>
    </div>

    <div class="pngCleanCard">
        <!-- Dropzone -->
        <div class="pngCleanDropzone" id="pngCleanDropzone">
            <input type="file" id="pngCleanFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngCleanDropIcon"><i class="fas fa-eraser"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant binary chunk sanitation preserving pure pixel arrays</p>
        </div>

        <!-- Clean Workspace -->
        <div class="pngCleanWorkspace" id="pngCleanWorkspace">
            <!-- Stats -->
            <div class="cleanStatsGrid">
                <div class="cleanStatCard">
                    <div class="cleanStatLabel">Original Size</div>
                    <div class="cleanStatVal" id="statOrigSize">0 KB</div>
                </div>
                <div class="cleanStatCard">
                    <div class="cleanStatLabel">Sanitized Clean Size</div>
                    <div class="cleanStatVal" id="statCleanSize" style="color: #059669;">0 KB</div>
                </div>
                <div class="cleanStatCard">
                    <div class="cleanStatLabel">Metadata Stripped</div>
                    <div class="cleanStatVal" id="statRemovedChunks">0 Chunks</div>
                </div>
            </div>

            <!-- Removed vs Preserved Chunks list -->
            <div class="strippedSection">
                <h4 style="margin: 0 0 6px; font-size: 14px; color: #0f172a;">Sanitization Report:</h4>
                <div style="font-size: 12.5px; font-weight: 700; color: #dc2626; margin-top: 8px;">Removed Metadata & Privacy Chunks:</div>
                <div class="strippedList" id="strippedList"></div>

                <div style="font-size: 12.5px; font-weight: 700; color: #059669; margin-top: 14px;">Preserved Essential Image Chunks:</div>
                <div class="strippedList" id="preservedList"></div>
            </div>

            <!-- Action Area -->
            <div class="pngCleanActionArea">
                <button type="button" class="pngCleanDlBtn" id="cleanDlBtn">
                    <i class="fas fa-download"></i> Download Sanitized Clean PNG
                </button>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngCleanGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-user-shield" style="color: #059669;"></i> Why Remove PNG Metadata?</h4>
            <ul class="pngCleanGuideList">
                <li><strong>Privacy & Security Protection:</strong> Digital cameras, smartphones, and software embed device serials, creation timestamps, and prompt workflows. Sanitizing wipes all tracking tags.</li>
                <li><strong>Zero Quality Loss (Lossless):</strong> Strips metadata at the binary container level without decoding and re-compressing raster scanlines.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngCleanDropzone');
    const fileInput = document.getElementById('pngCleanFileInput');
    const workspace = document.getElementById('pngCleanWorkspace');

    const statOrigSize = document.getElementById('statOrigSize');
    const statCleanSize = document.getElementById('statCleanSize');
    const statRemovedChunks = document.getElementById('statRemovedChunks');
    const strippedList = document.getElementById('strippedList');
    const preservedList = document.getElementById('preservedList');
    const cleanDlBtn = document.getElementById('cleanDlBtn');

    let sanitizedBlob = null;
    let originalFileName = 'clean-image';

    // Critical chunks required for rendering
    const ESSENTIAL_CHUNKS = new Set(['IHDR', 'PLTE', 'IDAT', 'IEND', 'tRNS', 'cHRM', 'gAMA', 'sRGB']);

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
        statOrigSize.textContent = formatBytes(file.size);

        const reader = new FileReader();
        reader.onload = function(e) {
            sanitizePng(e.target.result, file.size);
        };
        reader.readAsArrayBuffer(file);
    }

    function sanitizePng(buffer, originalSize) {
        const view = new DataView(buffer);
        const u8 = new Uint8Array(buffer);

        // Verify PNG Signature
        if (view.byteLength < 8 || view.getUint32(0) !== 0x89504E47 || view.getUint32(4) !== 0x0D0A1A0A) {
            alert('Invalid PNG signature. Please select a valid PNG image.');
            return;
        }

        const keptChunksBytes = [];
        const strippedChunks = [];
        const preservedChunks = [];

        // Add 8-byte PNG signature
        keptChunksBytes.push(u8.slice(0, 8));

        let offset = 8;
        while (offset < view.byteLength) {
            const length = view.getUint32(offset);
            const chunkStart = offset;

            let type = '';
            for (let i = 0; i < 4; i++) {
                type += String.fromCharCode(u8[offset + 4 + i]);
            }

            const totalChunkLength = 4 + 4 + length + 4; // Length + Type + Payload + CRC
            const chunkBytes = u8.slice(chunkStart, chunkStart + totalChunkLength);

            if (ESSENTIAL_CHUNKS.has(type)) {
                keptChunksBytes.push(chunkBytes);
                preservedChunks.push(type);
            } else {
                strippedChunks.push({ type, size: totalChunkLength });
            }

            offset += totalChunkLength;
        }

        // Merge kept chunk buffers into single clean Blob
        sanitizedBlob = new Blob(keptChunksBytes, { type: 'image/png' });

        statCleanSize.textContent = formatBytes(sanitizedBlob.size);
        statRemovedChunks.textContent = `${strippedChunks.length} Chunk${strippedChunks.length !== 1 ? 's' : ''}`;

        // Render report lists
        strippedList.innerHTML = '';
        if (strippedChunks.length === 0) {
            strippedList.innerHTML = '<span style="font-size: 12px; color: #64748b;">No extra metadata tags were present in this PNG.</span>';
        } else {
            strippedChunks.forEach(c => {
                const b = document.createElement('span');
                b.className = 'strippedBadge';
                b.innerHTML = `<i class="fas fa-trash"></i> ${c.type} (${formatBytes(c.size)})`;
                strippedList.appendChild(b);
            });
        }

        preservedList.innerHTML = '';
        const uniquePreserved = [...new Set(preservedChunks)];
        uniquePreserved.forEach(type => {
            const b = document.createElement('span');
            b.className = 'keptBadge';
            b.innerHTML = `<i class="fas fa-check"></i> ${type}`;
            preservedList.appendChild(b);
        });

        workspace.style.display = 'block';
    }

    cleanDlBtn.addEventListener('click', function() {
        if (!sanitizedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(sanitizedBlob);
        a.download = `${originalFileName}-sanitized.png`;
        a.click();
    });
});
</script>
@endsection
