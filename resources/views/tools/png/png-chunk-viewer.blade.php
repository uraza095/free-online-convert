@extends('layouts.app', ['title' => 'PNG Chunk Viewer - Inspect Binary Chunk Hierarchy & Raw Hex Data', 'platforms' => $platforms])

@section('content')
<style>
    .chunkViewWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .chunkViewHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .chunkViewBadge {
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
    .chunkViewTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .chunkViewSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .chunkViewCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .chunkViewDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .chunkViewDropzone:hover, .chunkViewDropzone.dragover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .chunkViewDropIcon {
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

    /* Workspace */
    .chunkViewWorkspace {
        display: none;
    }
    .chunkLayout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media (max-width: 768px) {
        .chunkLayout { grid-template-columns: 1fr; }
    }

    /* Chunk Sidebar */
    .chunkListCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px;
        max-height: 520px;
        overflow-y: auto;
    }
    .chunkBtn {
        width: 100%;
        text-align: left;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        margin-bottom: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-family: monospace;
        font-size: 13px;
        font-weight: 700;
        transition: all 0.15s;
    }
    .chunkBtn:hover, .chunkBtn.active {
        border-color: #0284c7;
        background: #f0f9ff;
        color: #0284c7;
    }
    .chunkBadgeMini {
        font-size: 10px;
        padding: 2px 6px;
        border-radius: 4px;
        background: #e2e8f0;
        color: #475569;
        font-weight: 700;
    }

    /* Inspector Panel */
    .chunkDetailCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .propGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }
    .propItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 10px;
    }
    .propLabel {
        font-size: 10.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .propVal {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
    }

    /* Hex Viewer */
    .hexViewBox {
        background: #0f172a;
        color: #38bdf8;
        font-family: monospace;
        font-size: 11.5px;
        padding: 14px;
        border-radius: 10px;
        max-height: 280px;
        overflow-y: auto;
        white-space: pre;
        line-height: 1.5;
    }

    .chunkViewGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .chunkViewGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="chunkViewWrap">
    <div class="chunkViewHeader">
        <div class="chunkViewBadge"><i class="fas fa-cubes"></i> Low-Level Binary Chunk & Hex Inspector</div>
        <h1 class="chunkViewTitle">PNG Chunk Viewer</h1>
        <p class="chunkViewSub">Explore the raw binary chunk architecture, four-byte type flags (Ancillary, Private, Reserved, Safe-to-Copy), CRC32 validation, and hex payload dumps of any PNG file.</p>
    </div>

    <div class="chunkViewCard">
        <!-- Dropzone -->
        <div class="chunkViewDropzone" id="chunkViewDropzone">
            <input type="file" id="chunkViewFileInput" accept="image/png,.png" style="display: none;">
            <div class="chunkViewDropIcon"><i class="fas fa-layer-group"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0 0 16px;">Upload any PNG image to dissect its binary chunk streams</p>
            <button type="button" class="btn btn-primary" onclick="event.stopPropagation(); document.getElementById('chunkViewFileInput').click();" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px; background: #0284c7; color: #fff; font-size: 14px; font-weight: 700; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);">
                <i class="fas fa-file-arrow-up"></i> Choose PNG File
            </button>
        </div>

        <!-- Workspace -->
        <div class="chunkViewWorkspace" id="chunkViewWorkspace">
            <div class="chunkLayout">
                <!-- Chunk Sidebar -->
                <div>
                    <h4 style="font-size: 13px; font-weight: 800; color: #0f172a; margin: 0 0 10px;"><i class="fas fa-stream"></i> Discovered Chunks (<span id="chunkCount">0</span>)</h4>
                    <div class="chunkListCard" id="chunkList"></div>
                </div>

                <!-- Inspector -->
                <div class="chunkDetailCard">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                        <h4 style="margin: 0; font-size: 16px; font-weight: 900; color: #0f172a;" id="selectedChunkTitle">Chunk Details</h4>
                        <span class="chunkBadgeMini" id="selectedChunkLength">0 bytes</span>
                    </div>

                    <!-- Bit Property Flags -->
                    <div class="propGrid">
                        <div class="propItem">
                            <div class="propLabel">Ancillary Bit</div>
                            <div class="propVal" id="flagAncillary">-</div>
                        </div>
                        <div class="propItem">
                            <div class="propLabel">Private Bit</div>
                            <div class="propVal" id="flagPrivate">-</div>
                        </div>
                        <div class="propItem">
                            <div class="propLabel">Reserved Bit</div>
                            <div class="propVal" id="flagReserved">-</div>
                        </div>
                        <div class="propItem">
                            <div class="propLabel">Safe-to-Copy</div>
                            <div class="propVal" id="flagSafeCopy">-</div>
                        </div>
                    </div>

                    <div style="font-size: 12px; font-weight: 700; color: #64748b; margin-bottom: 8px;">
                        Stored CRC: <span style="font-family: monospace; color: #0f172a;" id="selectedChunkCrc">0x00000000</span>
                    </div>

                    <!-- Hex Dump Box -->
                    <div style="font-size: 12px; font-weight: 800; color: #0f172a; margin-bottom: 6px;"><i class="fas fa-terminal"></i> Hex Payload Preview</div>
                    <pre class="hexViewBox" id="hexViewBox"></pre>
                </div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="chunkViewGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Understanding 4-Byte Chunk Name Flags</h4>
            <ul class="chunkViewGuideList">
                <li><strong>1st Letter (Ancillary):</strong> Uppercase = Critical (necessary for display, e.g., <code>IHDR</code>), Lowercase = Ancillary (optional, e.g., <code>tEXt</code>).</li>
                <li><strong>2nd Letter (Private):</strong> Uppercase = Public standard, Lowercase = Private vendor extension.</li>
                <li><strong>4th Letter (Safe-to-Copy):</strong> Lowercase = Safe to copy unrecognized chunk by editors when modified.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('chunkViewDropzone');
    const fileInput = document.getElementById('chunkViewFileInput');
    const workspace = document.getElementById('chunkViewWorkspace');

    const chunkList = document.getElementById('chunkList');
    const chunkCount = document.getElementById('chunkCount');

    const selectedChunkTitle = document.getElementById('selectedChunkTitle');
    const selectedChunkLength = document.getElementById('selectedChunkLength');
    const flagAncillary = document.getElementById('flagAncillary');
    const flagPrivate = document.getElementById('flagPrivate');
    const flagReserved = document.getElementById('flagReserved');
    const flagSafeCopy = document.getElementById('flagSafeCopy');
    const selectedChunkCrc = document.getElementById('selectedChunkCrc');
    const hexViewBox = document.getElementById('hexViewBox');

    let parsedChunks = [];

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

    function formatHexDump(uint8Array, maxBytes = 256) {
        const lines = [];
        const limit = Math.min(uint8Array.length, maxBytes);

        for (let i = 0; i < limit; i += 16) {
            const chunk = uint8Array.slice(i, i + 16);
            let hex = '';
            let ascii = '';

            for (let j = 0; j < 16; j++) {
                if (j < chunk.length) {
                    hex += chunk[j].toString(16).padStart(2, '0').toUpperCase() + ' ';
                    ascii += (chunk[j] >= 32 && chunk[j] <= 126) ? String.fromCharCode(chunk[j]) : '.';
                } else {
                    hex += '   ';
                }
            }

            const offset = i.toString(16).padStart(4, '0').toUpperCase();
            lines.push(`${offset}  ${hex} |${ascii}|`);
        }

        if (uint8Array.length > maxBytes) {
            lines.push(`\n... [${(uint8Array.length - maxBytes).toLocaleString()} more bytes truncated for preview]`);
        }

        return lines.join('\n') || '[Empty Chunk Payload]';
    }

    function handleFile(file) {
        if (!file.type.startsWith('image/') && !file.name.toLowerCase().endsWith('.png')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const buffer = e.target.result;
            const u8 = new Uint8Array(buffer);
            const view = new DataView(buffer);

            parsedChunks = [];
            let offset = 8; // skip PNG magic

            while (offset < buffer.byteLength - 8) {
                const length = view.getUint32(offset);
                const type = String.fromCharCode(
                    view.getUint8(offset + 4),
                    view.getUint8(offset + 5),
                    view.getUint8(offset + 6),
                    view.getUint8(offset + 7)
                );

                const dataPayload = u8.slice(offset + 8, offset + 8 + length);
                const crc = view.getUint32(offset + 8 + length);

                // Chunk property bit flags
                const isAncillary = (type.charCodeAt(0) & 32) !== 0;
                const isPrivate = (type.charCodeAt(1) & 32) !== 0;
                const isReserved = (type.charCodeAt(2) & 32) !== 0;
                const isSafeToCopy = (type.charCodeAt(3) & 32) !== 0;

                parsedChunks.push({
                    type: type,
                    length: length,
                    crc: '0x' + crc.toString(16).toUpperCase().padStart(8, '0'),
                    isAncillary: isAncillary,
                    isPrivate: isPrivate,
                    isReserved: isReserved,
                    isSafeToCopy: isSafeToCopy,
                    data: dataPayload
                });

                offset += 12 + length;
            }

            chunkCount.textContent = parsedChunks.length;

            // Render Chunk List
            chunkList.innerHTML = '';
            parsedChunks.forEach((chunk, index) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `chunkBtn ${index === 0 ? 'active' : ''}`;
                btn.innerHTML = `
                    <span><i class="fas fa-cube" style="color: #0284c7; margin-right: 6px;"></i>${chunk.type}</span>
                    <span class="chunkBadgeMini">${chunk.length} B</span>
                `;
                btn.onclick = () => selectChunk(index);
                chunkList.appendChild(btn);
            });

            if (parsedChunks.length > 0) {
                selectChunk(0);
            }

            workspace.style.display = 'block';
        };
        reader.readAsArrayBuffer(file);
    }

    function selectChunk(index) {
        const chunk = parsedChunks[index];
        if (!chunk) return;

        document.querySelectorAll('.chunkBtn').forEach((b, i) => {
            b.classList.toggle('active', i === index);
        });

        selectedChunkTitle.textContent = `${chunk.type} Chunk`;
        selectedChunkLength.textContent = `${chunk.length.toLocaleString()} bytes`;

        flagAncillary.textContent = chunk.isAncillary ? 'Ancillary (Optional)' : 'Critical (Essential)';
        flagPrivate.textContent = chunk.isPrivate ? 'Private' : 'Public';
        flagReserved.textContent = chunk.isReserved ? 'Reserved' : 'Standard';
        flagSafeCopy.textContent = chunk.isSafeToCopy ? 'Safe to Copy' : 'Do Not Copy';

        selectedChunkCrc.textContent = chunk.crc;
        hexViewBox.textContent = formatHexDump(chunk.data);
    }
});
</script>
@endsection
