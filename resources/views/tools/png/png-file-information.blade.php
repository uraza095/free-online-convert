@extends('layouts.app', ['title' => 'PNG File Information Tool - Deep PNG Chunk & Metadata Inspector', 'platforms' => $platforms])

@section('content')
<style>
    .pngInfoWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngInfoHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngInfoBadge {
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
    .pngInfoTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngInfoSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngInfoCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngInfoDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngInfoDropzone:hover, .pngInfoDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngInfoDropIcon {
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

    /* Workspace */
    .pngInfoWorkspace {
        display: none;
    }

    /* Info Grid */
    .infoGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .infoCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
    }
    .infoLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .infoVal {
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Chunks Table */
    .chunksBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .chunksTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }
    .chunksTable th {
        text-align: left;
        padding: 8px 12px;
        color: #64748b;
        font-weight: 700;
        border-bottom: 1px solid #cbd5e1;
    }
    .chunksTable td {
        padding: 8px 12px;
        border-bottom: 1px solid #e2e8f0;
        font-family: monospace;
    }

    .exportBtn {
        background: #059669;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .exportBtn:hover { background: #047857; }

    .pngInfoGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngInfoGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngInfoWrap">
    <div class="pngInfoHeader">
        <div class="pngInfoBadge"><i class="fas fa-microscope"></i> Binary Chunk & Header Manifest</div>
        <h1 class="pngInfoTitle">PNG File Information Tool</h1>
        <p class="pngInfoSub">Inspect binary chunk structures (IHDR, IDAT, pHYs, tEXt), color bit-depths, compression methods, and technical file parameters of any PNG image.</p>
    </div>

    <div class="pngInfoCard">
        <!-- Dropzone -->
        <div class="pngInfoDropzone" id="pngInfoDropzone">
            <input type="file" id="pngInfoFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngInfoDropIcon"><i class="fas fa-file-invoice"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to extract technical specifications</p>
        </div>

        <!-- Workspace -->
        <div class="pngInfoWorkspace" id="pngInfoWorkspace">
            <!-- Header Manifest Grid -->
            <div class="infoGrid">
                <div class="infoCard">
                    <div class="infoLabel">File Name</div>
                    <div class="infoVal" id="valFileName">-</div>
                </div>
                <div class="infoCard">
                    <div class="infoLabel">File Size</div>
                    <div class="infoVal" id="valFileSize">-</div>
                </div>
                <div class="infoCard">
                    <div class="infoLabel">Resolution</div>
                    <div class="infoVal" id="valResolution">-</div>
                </div>
                <div class="infoCard">
                    <div class="infoLabel">Bit Depth</div>
                    <div class="infoVal" id="valBitDepth">-</div>
                </div>
                <div class="infoCard">
                    <div class="infoLabel">Color Type</div>
                    <div class="infoVal" id="valColorType">-</div>
                </div>
                <div class="infoCard">
                    <div class="infoLabel">Compression Method</div>
                    <div class="infoVal" id="valCompression">Deflate / Inflate (0)</div>
                </div>
                <div class="infoCard">
                    <div class="infoLabel">Filter Method</div>
                    <div class="infoVal" id="valFilter">Adaptive Filtering (0)</div>
                </div>
                <div class="infoCard">
                    <div class="infoLabel">Interlace Method</div>
                    <div class="infoVal" id="valInterlace">None / Progressive (0)</div>
                </div>
            </div>

            <!-- PNG Binary Chunks Breakdown -->
            <div class="chunksBox">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                    <h4 style="margin: 0; font-size: 14px; color: #0f172a; font-weight: 800;"><i class="fas fa-cubes" style="color: #059669;"></i> Binary Chunks Discovered</h4>
                    <button type="button" class="exportBtn" id="downloadReportBtn"><i class="fas fa-file-code"></i> Download JSON Report</button>
                </div>
                <table class="chunksTable">
                    <thead>
                        <tr>
                            <th>Chunk Type</th>
                            <th>Chunk Name</th>
                            <th>Payload Size</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody id="chunksTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngInfoGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Understanding PNG Chunk Architecture</h4>
            <ul class="pngInfoGuideList">
                <li><strong>Critical Chunks:</strong> <code>IHDR</code> (image header), <code>IDAT</code> (compressed image data stream), and <code>IEND</code> (end of image) are essential for decoding.</li>
                <li><strong>Ancillary Chunks:</strong> <code>pHYs</code> (pixel aspect/DPI), <code>tEXt</code> / <code>zTXt</code> (text metadata), and <code>iCCP</code> (embedded color profile) provide supplementary image data.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngInfoDropzone');
    const fileInput = document.getElementById('pngInfoFileInput');
    const workspace = document.getElementById('pngInfoWorkspace');

    const valFileName = document.getElementById('valFileName');
    const valFileSize = document.getElementById('valFileSize');
    const valResolution = document.getElementById('valResolution');
    const valBitDepth = document.getElementById('valBitDepth');
    const valColorType = document.getElementById('valColorType');
    const valInterlace = document.getElementById('valInterlace');

    const chunksTableBody = document.getElementById('chunksTableBody');
    const downloadReportBtn = document.getElementById('downloadReportBtn');

    let currentManifest = null;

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

    function formatBytes(bytes, decimals = 1) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

    const colorTypeNames = {
        0: 'Grayscale (1 channel)',
        2: 'Truecolor RGB (3 channels)',
        3: 'Indexed-Color / Palette',
        4: 'Grayscale with Alpha (2 channels)',
        6: 'Truecolor RGBA with Alpha (4 channels)'
    };

    const chunkDescriptions = {
        'IHDR': 'Image Header (width, height, bit-depth, color-type)',
        'PLTE': 'Palette Color Table',
        'IDAT': 'Image Data (zlib compressed pixel streams)',
        'IEND': 'Image Trailer End Marker',
        'pHYs': 'Physical Pixel Dimensions (DPI / Aspect Ratio)',
        'tEXt': 'Uncompressed Textual Metadata (Author, Copyright)',
        'zTXt': 'Compressed Textual Metadata',
        'iTXt': 'International UTF-8 Textual Metadata',
        'iCCP': 'Embedded International Color Consortium (ICC) Profile',
        'sRGB': 'Standard sRGB Color Space Marker',
        'gAMA': 'Image Gamma Specification',
        'cHRM': 'Primary Chromaticities & White Point',
        'bKGD': 'Suggested Default Background Color',
        'tIME': 'Last Image Modification Timestamp',
        'tRNS': 'Transparency Alpha Palette / Transparency Mask'
    };

    function handleFile(file) {
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const buffer = e.target.result;
            const view = new DataView(buffer);

            // Parse IHDR
            let width = 0, height = 0, bitDepth = 8, colorType = 6, interlace = 0;
            const chunks = [];

            let offset = 8; // skip PNG signature
            while (offset < buffer.byteLength - 8) {
                const length = view.getUint32(offset);
                const type = String.fromCharCode(
                    view.getUint8(offset + 4),
                    view.getUint8(offset + 5),
                    view.getUint8(offset + 6),
                    view.getUint8(offset + 7)
                );

                if (type === 'IHDR' && length >= 13) {
                    width = view.getUint32(offset + 8);
                    height = view.getUint32(offset + 12);
                    bitDepth = view.getUint8(offset + 16);
                    colorType = view.getUint8(offset + 17);
                    interlace = view.getUint8(offset + 20);
                }

                chunks.push({
                    type: type,
                    length: length,
                    desc: chunkDescriptions[type] || 'Vendor Custom / Ancillary Chunk'
                });

                offset += 12 + length;
            }

            valFileName.textContent = file.name;
            valFileSize.textContent = `${formatBytes(file.size)} (${file.size.toLocaleString()} bytes)`;
            valResolution.textContent = `${width.toLocaleString()} \u00D7 ${height.toLocaleString()} px`;
            valBitDepth.textContent = `${bitDepth} bits / channel`;
            valColorType.textContent = colorTypeNames[colorType] || `Type ${colorType}`;
            valInterlace.textContent = interlace === 1 ? 'Adam7 Interlaced (1)' : 'Non-Interlaced Standard (0)';

            // Render Chunks Table
            chunksTableBody.innerHTML = '';
            chunks.forEach(c => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><span style="background: #e2e8f0; color: #0f172a; padding: 2px 6px; border-radius: 4px; font-weight: 800;">${c.type}</span></td>
                    <td><strong>${c.type} Chunk</strong></td>
                    <td>${c.length.toLocaleString()} bytes</td>
                    <td style="color: #64748b;">${c.desc}</td>
                `;
                chunksTableBody.appendChild(tr);
            });

            currentManifest = {
                file_name: file.name,
                file_size_bytes: file.size,
                width: width,
                height: height,
                bit_depth: bitDepth,
                color_type: colorTypeNames[colorType] || colorType,
                interlace: interlace === 1 ? 'Adam7' : 'None',
                chunks_summary: chunks
            };

            workspace.style.display = 'block';
        };
        reader.readAsArrayBuffer(file);
    }

    downloadReportBtn.addEventListener('click', function() {
        if (!currentManifest) return;
        const blob = new Blob([JSON.stringify(currentManifest, null, 2)], { type: 'application/json' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `${currentManifest.file_name}_report.json`;
        a.click();
    });
});
</script>
@endsection
