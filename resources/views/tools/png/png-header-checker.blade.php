@extends('layouts.app', ['title' => 'PNG Header Checker - Visual Magic Bytes & IHDR Byte Breakdown', 'platforms' => $platforms])

@section('content')
<style>
    .headerChkWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .headerChkHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .headerChkBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(194, 65, 12, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .headerChkTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .headerChkSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .headerChkCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .headerChkDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .headerChkDropzone:hover, .headerChkDropzone.dragover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .headerChkDropIcon {
        width: 64px;
        height: 64px;
        background: #ffedd5;
        color: #ea580c;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .headerChkWorkspace {
        display: none;
    }

    /* Byte Grid */
    .byteSequenceBox {
        background: #0f172a;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .byteGrid {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 12px;
    }
    .byteCell {
        width: 38px;
        height: 38px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: monospace;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .byteCell:hover {
        transform: scale(1.15);
    }
    .byteMagic { background: #3b82f6; color: #ffffff; }
    .byteLength { background: #8b5cf6; color: #ffffff; }
    .byteType { background: #ec4899; color: #ffffff; }
    .byteDim { background: #10b981; color: #ffffff; }
    .byteFlags { background: #f59e0b; color: #ffffff; }
    .byteCrc { background: #ef4444; color: #ffffff; }

    /* Legend */
    .legendRow {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 14px;
        font-size: 11.5px;
        color: #94a3b8;
    }
    .legendDot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        display: inline-block;
        margin-right: 4px;
    }

    /* Breakdown Table */
    .breakdownTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        margin-bottom: 16px;
    }
    .breakdownTable th {
        text-align: left;
        padding: 10px 12px;
        color: #64748b;
        font-weight: 700;
        border-bottom: 1px solid #cbd5e1;
    }
    .breakdownTable td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        font-family: monospace;
    }

    .headerChkGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .headerChkGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="headerChkWrap">
    <div class="headerChkHeader">
        <div class="headerChkBadge"><i class="fas fa-microchip"></i> 33-Byte Binary Signature & IHDR Inspector</div>
        <h1 class="headerChkTitle">PNG Header Checker</h1>
        <p class="headerChkSub">Visualize and dissect the exact 33-byte introductory binary header sequence (8-byte Magic Signature + 25-byte IHDR Chunk) of any PNG graphic.</p>
    </div>

    <div class="headerChkCard">
        <!-- Dropzone -->
        <div class="headerChkDropzone" id="headerChkDropzone">
            <input type="file" id="headerChkFileInput" accept="image/png,.png" style="display: none;">
            <div class="headerChkDropIcon"><i class="fas fa-fingerprint"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px;">Upload any PNG image to visualize its binary header sequence</p>
            <button type="button" class="btn btn-primary" onclick="event.stopPropagation(); document.getElementById('headerChkFileInput').click();" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #ea580c; color: #fff; font-size: 14px; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);">
                <i class="fas fa-file-arrow-up"></i> Choose PNG File
            </button>
        </div>

        <!-- Workspace -->
        <div class="headerChkWorkspace" id="headerChkWorkspace">
            <!-- 33-Byte Sequence Box -->
            <div class="byteSequenceBox">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="color: #f8fafc; font-size: 13px; font-weight: 800;"><i class="fas fa-binary"></i> 33-Byte File Header Bytes (Hexadecimal)</span>
                    <span style="color: #94a3b8; font-size: 11px; font-family: monospace;">Bytes 0 to 32</span>
                </div>
                <div class="byteGrid" id="byteGrid"></div>
                <div class="legendRow">
                    <div><span class="legendDot" style="background: #3b82f6;"></span> Magic Signature (8B)</div>
                    <div><span class="legendDot" style="background: #8b5cf6;"></span> IHDR Length (4B)</div>
                    <div><span class="legendDot" style="background: #ec4899;"></span> IHDR Type (4B)</div>
                    <div><span class="legendDot" style="background: #10b981;"></span> Width/Height (8B)</div>
                    <div><span class="legendDot" style="background: #f59e0b;"></span> Mode Flags (5B)</div>
                    <div><span class="legendDot" style="background: #ef4444;"></span> CRC32 (4B)</div>
                </div>
            </div>

            <!-- Header Field Breakdown Table -->
            <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 12px;"><i class="fas fa-list-ol" style="color: #ea580c;"></i> Header Fields Breakdown</h4>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px;">
                <table class="breakdownTable">
                    <thead>
                        <tr>
                            <th>Byte Offset</th>
                            <th>Field Component</th>
                            <th>Raw Hex Bytes</th>
                            <th>Decoded Meaning</th>
                        </tr>
                    </thead>
                    <tbody id="breakdownTableBody"></tbody>
                </table>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="headerChkGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> The 33-Byte PNG Header Standard</h4>
            <ul class="headerChkGuideList">
                <li><strong>Magic Bytes (0–7):</strong> <code>89 50 4E 47 0D 0A 1A 0A</code> prevents transmission truncation over text/FTP protocols.</li>
                <li><strong>IHDR Chunk (8–32):</strong> Contains critical metadata required by browser decoders prior to decompressing IDAT pixel payloads.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('headerChkDropzone');
    const fileInput = document.getElementById('headerChkFileInput');
    const workspace = document.getElementById('headerChkWorkspace');

    const byteGrid = document.getElementById('byteGrid');
    const breakdownTableBody = document.getElementById('breakdownTableBody');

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

            if (u8.length < 33) return;

            // Render Byte Grid
            byteGrid.innerHTML = '';
            for (let i = 0; i < 33; i++) {
                const b = u8[i];
                const hex = b.toString(16).padStart(2, '0').toUpperCase();
                const cell = document.createElement('div');
                cell.className = 'byteCell';
                cell.textContent = hex;

                if (i < 8) cell.classList.add('byteMagic');
                else if (i < 12) cell.classList.add('byteLength');
                else if (i < 16) cell.classList.add('byteType');
                else if (i < 24) cell.classList.add('byteDim');
                else if (i < 29) cell.classList.add('byteFlags');
                else cell.classList.add('byteCrc');

                cell.title = `Byte ${i} (0x${i.toString(16).toUpperCase()}): 0x${hex}`;
                byteGrid.appendChild(cell);
            }

            // Extract decoded values
            const w = view.getUint32(16);
            const h = view.getUint32(20);
            const bitDepth = u8[24];
            const colorType = u8[25];
            const comp = u8[26];
            const filter = u8[27];
            const interlace = u8[28];
            const crc = view.getUint32(29).toString(16).toUpperCase().padStart(8, '0');

            const colorNames = { 0: 'Grayscale', 2: 'Truecolor RGB', 3: 'Indexed-Color', 4: 'Grayscale + Alpha', 6: 'Truecolor RGBA' };

            const fields = [
                { offset: '00 - 07 (8B)', comp: 'Magic Signature', hex: Array.from(u8.slice(0, 8)).map(x => x.toString(16).padStart(2, '0').toUpperCase()).join(' '), dec: 'Standard PNG 8-byte Signature' },
                { offset: '08 - 11 (4B)', comp: 'IHDR Payload Length', hex: Array.from(u8.slice(8, 12)).map(x => x.toString(16).padStart(2, '0').toUpperCase()).join(' '), dec: '13 bytes (0x0000000D)' },
                { offset: '12 - 15 (4B)', comp: 'IHDR Chunk Type', hex: '49 48 44 52', dec: 'ASCII: "IHDR"' },
                { offset: '16 - 19 (4B)', comp: 'Image Width', hex: Array.from(u8.slice(16, 20)).map(x => x.toString(16).padStart(2, '0').toUpperCase()).join(' '), dec: `${w.toLocaleString()} pixels` },
                { offset: '20 - 23 (4B)', comp: 'Image Height', hex: Array.from(u8.slice(20, 24)).map(x => x.toString(16).padStart(2, '0').toUpperCase()).join(' '), dec: `${h.toLocaleString()} pixels` },
                { offset: '24 (1B)', comp: 'Bit Depth', hex: bitDepth.toString(16).padStart(2, '0').toUpperCase(), dec: `${bitDepth} bits per sample` },
                { offset: '25 (1B)', comp: 'Color Type', hex: colorType.toString(16).padStart(2, '0').toUpperCase(), dec: colorNames[colorType] || `Type ${colorType}` },
                { offset: '26 (1B)', comp: 'Compression Method', hex: comp.toString(16).padStart(2, '0').toUpperCase(), dec: comp === 0 ? 'Deflate/Inflate (0)' : `Unknown (${comp})` },
                { offset: '27 (1B)', comp: 'Filter Method', hex: filter.toString(16).padStart(2, '0').toUpperCase(), dec: filter === 0 ? 'Adaptive Filtering (0)' : `Unknown (${filter})` },
                { offset: '28 (1B)', comp: 'Interlace Method', hex: interlace.toString(16).padStart(2, '0').toUpperCase(), dec: interlace === 0 ? 'No Interlace (0)' : 'Adam7 Interlaced (1)' },
                { offset: '29 - 32 (4B)', comp: 'IHDR CRC32 Checksum', hex: Array.from(u8.slice(29, 33)).map(x => x.toString(16).padStart(2, '0').toUpperCase()).join(' '), dec: `CRC: 0x${crc}` }
            ];

            breakdownTableBody.innerHTML = '';
            fields.forEach(f => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td style="color: #64748b;">${f.offset}</td>
                    <td><strong style="color: #0f172a;">${f.comp}</strong></td>
                    <td style="color: #ea580c; font-weight: 700;">${f.hex}</td>
                    <td style="font-family: inherit; color: #334155;">${f.dec}</td>
                `;
                breakdownTableBody.appendChild(tr);
            });

            workspace.style.display = 'block';
        };
        reader.readAsArrayBuffer(file);
    }
});
</script>
@endsection
