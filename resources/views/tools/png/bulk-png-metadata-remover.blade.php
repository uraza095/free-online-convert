@extends('layouts.app', ['title' => 'Bulk PNG Metadata Remover - Strip EXIF & Text Metadata Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .bulkMetaWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bulkMetaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bulkMetaBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bulkMetaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bulkMetaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bulkMetaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .bulkMetaDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .bulkMetaDropzone:hover, .bulkMetaDropzone.dragover {
        border-color: #9333ea;
        background: #faf5ff;
    }
    .bulkMetaDropIcon {
        width: 64px;
        height: 64px;
        background: #f3e8ff;
        color: #9333ea;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .bulkMetaControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }

    /* Table */
    .bulkTableWrap {
        display: none;
        overflow-x: auto;
        margin-bottom: 24px;
    }
    .bulkTable {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
    }
    .bulkTable th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 800;
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }
    .bulkTable th:first-child { border-top-left-radius: 10px; }
    .bulkTable th:last-child { border-top-right-radius: 10px; text-align: right; }
    .bulkTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
        color: #475569;
        font-weight: 600;
        vertical-align: middle;
    }
    .bulkTable td:last-child { text-align: right; }
    .fileThumb {
        width: 36px;
        height: 36px;
        object-fit: contain;
        border-radius: 6px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-right: 10px;
        vertical-align: middle;
    }
    .cleanBadge {
        background: #dcfce7;
        color: #15803d;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 11.5px;
    }
    .rowDlBtn {
        background: #9333ea;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .rowDlBtn:hover { background: #7e22ce; }

    /* Action Area */
    .bulkMetaActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .bulkMetaDlAllBtn {
        background: #9333ea;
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
    .bulkMetaDlAllBtn:hover {
        background: #7e22ce;
    }

    .bulkMetaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bulkMetaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bulkMetaWrap">
    <div class="bulkMetaHeader">
        <div class="bulkMetaBadge"><i class="fas fa-shield-halved"></i> Batch Privacy & EXIF Cleaner</div>
        <h1 class="bulkMetaTitle">Bulk PNG Metadata Remover</h1>
        <p class="bulkMetaSub">Scrub GPS geolocation tags, camera EXIF, color profiles, timestamps, software signatures, and commentary chunks from multiple PNG images concurrently without altering pixels.</p>
    </div>

    <div class="bulkMetaCard">
        <!-- Dropzone -->
        <div class="bulkMetaDropzone" id="bulkMetaDropzone">
            <input type="file" id="bulkMetaFileInput" accept="image/png,.png" multiple style="display: none;">
            <div class="bulkMetaDropIcon"><i class="fas fa-user-shield"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Batch PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG images to sanitize metadata</p>
        </div>

        <!-- Controls -->
        <div class="bulkMetaControls" id="bulkMetaControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Stripping Strategy</label>
                    <select id="stripStrategySelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="all" selected>All Non-Critical Chunks (EXIF, Text, ICC, pHYs, tIME)</option>
                        <option value="privacy">Privacy Only (EXIF, GPS, Text, Comments)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- File Results Table -->
        <div class="bulkTableWrap" id="bulkTableWrap">
            <table class="bulkTable">
                <thead>
                    <tr>
                        <th>File</th>
                        <th>Original Size</th>
                        <th>Cleaned Size</th>
                        <th>Chunks Stripped</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="bulkTableBody"></tbody>
            </table>
        </div>

        <!-- Action Area -->
        <div class="bulkMetaActionArea" id="bulkMetaActionArea">
            <button type="button" class="bulkMetaDlAllBtn" id="downloadAllZipBtn">
                <i class="fas fa-file-zipper"></i> Download All Cleaned PNGs (.ZIP)
            </button>
        </div>

        <!-- Guide Box -->
        <div class="bulkMetaGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #9333ea;"></i> Binary Chunk-Level Sanitization</h4>
            <ul class="bulkMetaGuideList">
                <li><strong>Lossless Pixel Integrity:</strong> Non-critical ancillary PNG chunks (such as <code>tEXt</code>, <code>zTXt</code>, <code>iTXt</code>, <code>eXIf</code>, <code>tIME</code>) are cleanly removed while critical image pixel chunks (<code>IHDR</code>, <code>PLTE</code>, <code>IDAT</code>, <code>IEND</code>) remain bit-for-bit intact.</li>
                <li><strong>Privacy Assurance:</strong> Completely eliminates hidden camera serial numbers, device metadata, software names, and GPS coordinate markers.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('bulkMetaDropzone');
    const fileInput = document.getElementById('bulkMetaFileInput');
    const controls = document.getElementById('bulkMetaControls');
    const bulkTableWrap = document.getElementById('bulkTableWrap');
    const bulkTableBody = document.getElementById('bulkTableBody');
    const actionArea = document.getElementById('bulkMetaActionArea');

    const stripStrategySelect = document.getElementById('stripStrategySelect');
    const downloadAllZipBtn = document.getElementById('downloadAllZipBtn');

    let processedFiles = [];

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
            handleFiles(Array.from(e.dataTransfer.files));
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFiles(Array.from(this.files));
        }
    });

    function handleFiles(files) {
        const pngFiles = files.filter(f => f.type.startsWith('image/'));
        if (pngFiles.length === 0) return;

        controls.style.display = 'block';
        bulkTableWrap.style.display = 'block';
        actionArea.style.display = 'block';

        bulkTableBody.innerHTML = '';
        processedFiles = [];

        pngFiles.forEach(file => {
            stripSinglePng(file);
        });
    }

    stripStrategySelect.addEventListener('change', () => {
        if (fileInput.files.length > 0) handleFiles(Array.from(fileInput.files));
    });

    function stripSinglePng(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const buffer = e.target.result;
            const bytes = new Uint8Array(buffer);

            // Verify PNG Signature
            if (bytes.length < 8 || bytes[0] !== 0x89 || bytes[1] !== 0x50 || bytes[2] !== 0x4E || bytes[3] !== 0x47) {
                return;
            }

            const keepChunks = new Set(['IHDR', 'PLTE', 'tRNS', 'IDAT', 'IEND']);
            const privacyChunks = new Set(['eXIf', 'tEXt', 'zTXt', 'iTXt', 'tIME']);
            const strategy = stripStrategySelect.value;

            let pos = 8;
            const validChunks = [];
            let strippedCount = 0;

            // PNG signature
            validChunks.push(bytes.slice(0, 8));

            while (pos < bytes.length) {
                if (pos + 8 > bytes.length) break;

                const length = (bytes[pos] << 24) | (bytes[pos + 1] << 16) | (bytes[pos + 2] << 8) | bytes[pos + 3];
                const type = String.fromCharCode(bytes[pos + 4], bytes[pos + 5], bytes[pos + 6], bytes[pos + 7]);

                const chunkTotalLength = 12 + length;
                if (pos + chunkTotalLength > bytes.length) break;

                let shouldStrip = false;
                if (strategy === 'all') {
                    shouldStrip = !keepChunks.has(type);
                } else {
                    shouldStrip = privacyChunks.has(type);
                }

                if (shouldStrip) {
                    strippedCount++;
                } else {
                    validChunks.push(bytes.slice(pos, pos + chunkTotalLength));
                }

                pos += chunkTotalLength;
            }

            let totalSize = validChunks.reduce((acc, c) => acc + c.length, 0);
            let cleanedData = new Uint8Array(totalSize);
            let offset = 0;
            validChunks.forEach(c => {
                cleanedData.set(c, offset);
                offset += c.length;
            });

            const blob = new Blob([cleanedData], { type: 'image/png' });
            const outUrl = URL.createObjectURL(blob);
            const baseName = file.name.replace(/\.[^/.]+$/, "");
            const targetFileName = `${baseName}_clean.png`;

            const fileItem = {
                originalName: file.name,
                targetName: targetFileName,
                origSize: file.size,
                newSize: blob.size,
                strippedCount: strippedCount,
                blob: blob,
                url: outUrl
            };

            processedFiles.push(fileItem);
            addTableRow(fileItem);
        };
        reader.readAsArrayBuffer(file);
    }

    function addTableRow(item) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <img src="${item.url}" class="fileThumb" alt="thumb">
                <span>${item.originalName}</span>
            </td>
            <td>${formatBytes(item.origSize)}</td>
            <td style="color: #9333ea; font-weight: 800;">${formatBytes(item.newSize)}</td>
            <td><span class="cleanBadge"><i class="fas fa-check"></i> ${item.strippedCount} Chunks Stripped</span></td>
            <td>
                <button type="button" class="rowDlBtn" onclick="downloadRow('${item.url}', '${item.targetName}')">
                    <i class="fas fa-download"></i> Save
                </button>
            </td>
        `;
        bulkTableBody.appendChild(tr);
    }

    window.downloadRow = function(url, targetName) {
        const a = document.createElement('a');
        a.href = url;
        a.download = targetName;
        a.click();
    };

    downloadAllZipBtn.addEventListener('click', function() {
        if (processedFiles.length === 0) return;

        const zip = new JSZip();
        processedFiles.forEach(f => {
            zip.file(f.targetName, f.blob);
        });

        downloadAllZipBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Zipping Files...';

        zip.generateAsync({ type: 'blob' }).then(function(content) {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(content);
            a.download = `sanitized_png_images.zip`;
            a.click();
            downloadAllZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All Cleaned PNGs (.ZIP)';
        });
    });
});
</script>
@endsection
