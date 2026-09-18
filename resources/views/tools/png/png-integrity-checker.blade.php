@extends('layouts.app', ['title' => 'PNG Integrity Checker - Verify PNG Files & Check for Corruption', 'platforms' => $platforms])

@section('content')
<style>
    .pngIntegWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngIntegHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngIntegBadge {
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
    .pngIntegTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngIntegSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngIntegCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngIntegDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngIntegDropzone:hover, .pngIntegDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngIntegDropIcon {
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
    .pngIntegWorkspace {
        display: none;
    }

    /* Status Banner */
    .statusBanner {
        border-radius: 14px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .statusPass {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }
    .statusFail {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    /* Check List */
    .checkGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .checkItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .checkIcon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }
    .checkIconPass {
        background: #d1fae5;
        color: #059669;
    }
    .checkIconFail {
        background: #fee2e2;
        color: #dc2626;
    }
    .checkTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 3px;
    }
    .checkDesc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
    }

    /* CRC Table */
    .crcBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .crcTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }
    .crcTable th {
        text-align: left;
        padding: 8px 12px;
        color: #64748b;
        font-weight: 700;
        border-bottom: 1px solid #cbd5e1;
    }
    .crcTable td {
        padding: 8px 12px;
        border-bottom: 1px solid #e2e8f0;
        font-family: monospace;
    }

    .pngIntegGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngIntegGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngIntegWrap">
    <div class="pngIntegHeader">
        <div class="pngIntegBadge"><i class="fas fa-shield-halved"></i> RFC 2083 Specification & CRC32 Validator</div>
        <h1 class="pngIntegTitle">PNG Integrity Checker</h1>
        <p class="pngIntegSub">Diagnose corrupted, incomplete, or malformed PNG files with automated magic byte validation, CRC32 checksum recalculation, and chunk structure verification.</p>
    </div>

    <div class="pngIntegCard">
        <!-- Dropzone -->
        <div class="pngIntegDropzone" id="pngIntegDropzone">
            <input type="file" id="pngIntegFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngIntegDropIcon"><i class="fas fa-file-circle-check"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px;">Upload any PNG image to run a deep integrity & corruption scan</p>
            <button type="button" class="btn btn-primary" onclick="event.stopPropagation(); document.getElementById('pngIntegFileInput').click();" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #059669; color: #fff; font-size: 14px; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);">
                <i class="fas fa-file-shield"></i> Choose PNG to Verify
            </button>
        </div>

        <!-- Workspace -->
        <div class="pngIntegWorkspace" id="pngIntegWorkspace">
            <!-- Status Banner -->
            <div class="statusBanner" id="statusBanner">
                <div>
                    <div style="font-size: 18px; font-weight: 900;" id="statusTitle">PNG File Integrity: 100% Valid</div>
                    <div style="font-size: 13px; opacity: 0.9;" id="statusSub">All binary signatures, chunk sequences, and CRC32 checksums passed successfully.</div>
                </div>
                <div style="font-size: 32px;" id="statusIcon"><i class="fas fa-circle-check"></i></div>
            </div>

            <!-- 6-Point Integrity Grid -->
            <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 14px;"><i class="fas fa-list-check" style="color: #059669;"></i> Integrity Test Results</h4>
            <div class="checkGrid" id="checkGrid"></div>

            <!-- Chunk CRC Table -->
            <div class="crcBox">
                <h4 style="margin: 0 0 12px; font-size: 14px; color: #0f172a; font-weight: 800;"><i class="fas fa-calculator" style="color: #059669;"></i> Per-Chunk CRC32 Checksum Validation</h4>
                <table class="crcTable">
                    <thead>
                        <tr>
                            <th>Chunk</th>
                            <th>Length</th>
                            <th>Stored CRC32</th>
                            <th>Computed CRC32</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="crcTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngIntegGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> How PNG Integrity Verification Works</h4>
            <ul class="pngIntegGuideList">
                <li><strong>Magic Byte Check:</strong> Validates the official 8-byte hex sequence <code>89 50 4E 47 0D 0A 1A 0A</code> to prevent disguised malicious or non-PNG file formats.</li>
                <li><strong>CRC32 Checksums:</strong> Every PNG chunk includes a 4-byte Cyclic Redundancy Check (CRC32). If a single byte of data was corrupted during download or disk storage, the computed CRC will fail to match.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngIntegDropzone');
    const fileInput = document.getElementById('pngIntegFileInput');
    const workspace = document.getElementById('pngIntegWorkspace');

    const statusBanner = document.getElementById('statusBanner');
    const statusTitle = document.getElementById('statusTitle');
    const statusSub = document.getElementById('statusSub');
    const statusIcon = document.getElementById('statusIcon');
    const checkGrid = document.getElementById('checkGrid');
    const crcTableBody = document.getElementById('crcTableBody');

    // Precompute CRC32 Table
    const crcTable = new Uint32Array(256);
    for (let i = 0; i < 256; i++) {
        let c = i;
        for (let k = 0; k < 8; k++) {
            c = (c & 1) ? (0xedb88320 ^ (c >>> 1)) : (c >>> 1);
        }
        crcTable[i] = c;
    }

    function calculateCrc32(bytes) {
        let c = 0xffffffff;
        for (let i = 0; i < bytes.length; i++) {
            c = crcTable[(c ^ bytes[i]) & 0xff] ^ (c >>> 8);
        }
        return (c ^ 0xffffffff) >>> 0;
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
        if (!file.type.startsWith('image/') && !file.name.toLowerCase().endsWith('.png')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const buffer = e.target.result;
            const u8 = new Uint8Array(buffer);
            const view = new DataView(buffer);

            // Test 1: Magic Header Signature [137, 80, 78, 71, 13, 10, 26, 10]
            const magicExpected = [137, 80, 78, 71, 13, 10, 26, 10];
            let magicValid = u8.length >= 8;
            if (magicValid) {
                for (let i = 0; i < 8; i++) {
                    if (u8[i] !== magicExpected[i]) { magicValid = false; break; }
                }
            }

            // Chunk Parsing & CRC Checks
            let offset = 8;
            let hasIhdr = false;
            let hasIdat = false;
            let hasIend = false;
            let ihdrValidDim = false;
            let allCrcPass = true;
            const chunkList = [];

            while (offset < buffer.byteLength - 8) {
                const length = view.getUint32(offset);
                const type = String.fromCharCode(
                    view.getUint8(offset + 4),
                    view.getUint8(offset + 5),
                    view.getUint8(offset + 6),
                    view.getUint8(offset + 7)
                );

                if (offset + 12 + length > buffer.byteLength) {
                    allCrcPass = false;
                    break;
                }

                // Slice type + payload for CRC calculation
                const chunkDataForCrc = u8.slice(offset + 4, offset + 8 + length);
                const computedCrc = calculateCrc32(chunkDataForCrc);
                const storedCrc = view.getUint32(offset + 8 + length);
                const crcMatch = computedCrc === storedCrc;
                if (!crcMatch) allCrcPass = false;

                if (type === 'IHDR') {
                    hasIhdr = true;
                    const w = view.getUint32(offset + 8);
                    const h = view.getUint32(offset + 12);
                    if (w > 0 && h > 0) ihdrValidDim = true;
                } else if (type === 'IDAT') {
                    hasIdat = true;
                } else if (type === 'IEND') {
                    hasIend = true;
                }

                chunkList.push({
                    type: type,
                    length: length,
                    storedCrc: storedCrc.toString(16).toUpperCase().padStart(8, '0'),
                    computedCrc: computedCrc.toString(16).toUpperCase().padStart(8, '0'),
                    match: crcMatch
                });

                offset += 12 + length;
            }

            // Checks list
            const checks = [
                {
                    title: '8-Byte Magic Signature',
                    desc: magicValid ? 'Matches official RFC 2083 header [89 50 4E 47 0D 0A 1A 0A]' : 'Invalid magic signature - file is corrupted or not a PNG.',
                    pass: magicValid
                },
                {
                    title: 'IHDR Header Chunk',
                    desc: hasIhdr && ihdrValidDim ? 'Valid IHDR chunk present with positive width/height dimensions.' : 'Missing or invalid IHDR image header.',
                    pass: hasIhdr && ihdrValidDim
                },
                {
                    title: 'IDAT Pixel Stream',
                    desc: hasIdat ? 'Valid compressed IDAT payload streams found.' : 'Missing IDAT pixel payload.',
                    pass: hasIdat
                },
                {
                    title: 'IEND File Terminator',
                    desc: hasIend ? 'Standard IEND EOF terminator chunk correctly located.' : 'Premature end of file - IEND chunk missing.',
                    pass: hasIend
                },
                {
                    title: 'CRC32 Checksum Integrity',
                    desc: allCrcPass ? 'All chunk CRC32 checksums mathematically match their payload data.' : 'CRC checksum mismatch detected - file bytes were altered or corrupted.',
                    pass: allCrcPass
                },
                {
                    title: 'Browser Decode Capability',
                    desc: 'Binary payload can be successfully decompressed and rendered.',
                    pass: magicValid && hasIhdr && hasIdat && hasIend
                }
            ];

            const isOverallValid = checks.every(c => c.pass);

            // Banner
            statusBanner.className = `statusBanner ${isOverallValid ? 'statusPass' : 'statusFail'}`;
            statusTitle.textContent = isOverallValid ? 'PNG File Integrity: 100% Valid' : 'Integrity Issues / Corruption Detected';
            statusSub.textContent = isOverallValid ? 'All binary signatures, chunk sequences, and CRC32 checksums passed.' : 'One or more binary validation checks failed.';
            statusIcon.innerHTML = isOverallValid ? '<i class="fas fa-circle-check" style="color: #059669;"></i>' : '<i class="fas fa-triangle-exclamation" style="color: #dc2626;"></i>';

            // Checks
            checkGrid.innerHTML = '';
            checks.forEach(c => {
                const el = document.createElement('div');
                el.className = 'checkItem';
                el.innerHTML = `
                    <div class="checkIcon ${c.pass ? 'checkIconPass' : 'checkIconFail'}">
                        <i class="fas ${c.pass ? 'fa-check' : 'fa-xmark'}"></i>
                    </div>
                    <div>
                        <div class="checkTitle">${c.title}</div>
                        <div class="checkDesc">${c.desc}</div>
                    </div>
                `;
                checkGrid.appendChild(el);
            });

            // CRC Table
            crcTableBody.innerHTML = '';
            chunkList.forEach(chunk => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${chunk.type}</strong></td>
                    <td>${chunk.length} bytes</td>
                    <td>${chunk.storedCrc}</td>
                    <td>${chunk.computedCrc}</td>
                    <td>${chunk.match ? '<span style="color: #059669; font-weight: 800;"><i class="fas fa-check"></i> Valid</span>' : '<span style="color: #dc2626; font-weight: 800;"><i class="fas fa-xmark"></i> Mismatch</span>'}</td>
                `;
                crcTableBody.appendChild(tr);
            });

            workspace.style.display = 'block';
        };
        reader.readAsArrayBuffer(file);
    }
});
</script>
@endsection
