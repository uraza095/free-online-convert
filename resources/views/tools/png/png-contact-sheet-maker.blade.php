@extends('layouts.app', ['title' => 'PNG Contact Sheet Maker - Generate Thumbnail Contact Sheets Online', 'platforms' => $platforms])

@section('content')
<style>
    .pngSheetWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngSheetHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngSheetBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(67, 56, 202, 0.15) 100%);
        color: #4338ca;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngSheetTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngSheetSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngSheetCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngSheetDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 20px;
    }
    .pngSheetDropzone:hover, .pngSheetDropzone.dragover {
        border-color: #4f46e5;
        background: #eef2ff;
    }
    .pngSheetDropIcon {
        width: 60px;
        height: 60px;
        background: #e0e7ff;
        color: #4338ca;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 10px;
    }

    /* Controls */
    .pngSheetControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlRow {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    /* Canvas Preview */
    .pngSheetPreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .canvasWrap {
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 280px;
        overflow-x: auto;
    }
    #sheetCanvas {
        max-width: 100%;
        max-height: 520px;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }

    /* Action Area */
    .pngSheetActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngSheetDlBtn {
        background: #4f46e5;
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
    .pngSheetDlBtn:hover {
        background: #4338ca;
    }

    .pngSheetGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngSheetGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngSheetWrap">
    <div class="pngSheetHeader">
        <div class="pngSheetBadge"><i class="fas fa-grip"></i> Professional Photo & Asset Proofing Sheet</div>
        <h1 class="pngSheetTitle">PNG Contact Sheet Maker</h1>
        <p class="pngSheetSub">Create cleanly formatted contact sheets and thumbnail overview catalogues with custom grid columns, thumbnail captions, and transparent or styled themes.</p>
    </div>

    <div class="pngSheetCard">
        <!-- Dropzone -->
        <div class="pngSheetDropzone" id="pngSheetDropzone">
            <input type="file" id="pngSheetFileInput" accept="image/png,image/jpeg,image/webp" multiple style="display: none;">
            <div class="pngSheetDropIcon"><i class="fas fa-images"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Image Batch</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple PNG or JPEG files to assemble a proof sheet</p>
        </div>

        <!-- Controls -->
        <div class="pngSheetControls" id="pngSheetControls">
            <div class="controlRow">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Grid Columns</label>
                    <select id="colsSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="2">2 Columns</option>
                        <option value="3">3 Columns</option>
                        <option value="4" selected>4 Columns</option>
                        <option value="5">5 Columns</option>
                        <option value="6">6 Columns</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Thumbnail Size</label>
                    <select id="thumbSizeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="160">Small (160px)</option>
                        <option value="220" selected>Medium (220px)</option>
                        <option value="300">Large (300px)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Sheet Background Theme</label>
                    <select id="themeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="#ffffff" selected>Classic Light (#FFFFFF)</option>
                        <option value="#0f172a">Dark Cinema (#0F172A)</option>
                        <option value="transparent">Transparent Background</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Captions / Metadata</label>
                    <select id="captionSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="name" selected>File Name Only</option>
                        <option value="name-meta">File Name & Dimensions</option>
                        <option value="none">No Captions (Thumbnails Only)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Canvas Preview -->
        <div class="pngSheetPreviewSection" id="pngSheetPreviewSection">
            <div class="canvasWrap">
                <canvas id="sheetCanvas"></canvas>
            </div>
            <div style="text-align: center; font-size: 12px; font-weight: 700; color: #64748b; margin-top: 8px;">
                Contact Sheet Dimensions: <span id="sheetMetaSpan" style="color: #4f46e5;">0 &times; 0 px</span> &bull; <span id="imageCountSpan">0 Images</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngSheetActionArea" id="pngSheetActionArea">
            <button type="button" class="pngSheetDlBtn" id="sheetDlBtn">
                <i class="fas fa-download"></i> Download Contact Sheet PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngSheetGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-camera" style="color: #4f46e5;"></i> What is a Contact Sheet?</h4>
            <ul class="pngSheetGuideList">
                <li><strong>Asset Cataloguing:</strong> Photographers, game developers, and designers use contact sheets to quickly inspect and review extensive photo libraries and 3D asset renders in a single compact overview.</li>
                <li><strong>Client Proofing:</strong> Send a quick branded overview proof sheet with filenames to clients for easy selection and review.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngSheetDropzone');
    const fileInput = document.getElementById('pngSheetFileInput');
    const controls = document.getElementById('pngSheetControls');
    const previewSection = document.getElementById('pngSheetPreviewSection');
    const actionArea = document.getElementById('pngSheetActionArea');

    const colsSelect = document.getElementById('colsSelect');
    const thumbSizeSelect = document.getElementById('thumbSizeSelect');
    const themeSelect = document.getElementById('themeSelect');
    const captionSelect = document.getElementById('captionSelect');

    const sheetCanvas = document.getElementById('sheetCanvas');
    const sheetMetaSpan = document.getElementById('sheetMetaSpan');
    const imageCountSpan = document.getElementById('imageCountSpan');
    const sheetDlBtn = document.getElementById('sheetDlBtn');

    let loadedImages = [];
    let sheetBlob = null;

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
        const imageFiles = files.filter(f => f.type.startsWith('image/'));
        if (imageFiles.length === 0) return;

        let pending = imageFiles.length;
        imageFiles.forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    loadedImages.push({
                        img: img,
                        name: file.name,
                        size: file.size,
                        w: img.naturalWidth,
                        h: img.naturalHeight
                    });
                    pending--;
                    if (pending === 0) {
                        controls.style.display = 'block';
                        previewSection.style.display = 'block';
                        actionArea.style.display = 'block';
                        renderContactSheet();
                    }
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    colsSelect.addEventListener('change', renderContactSheet);
    thumbSizeSelect.addEventListener('change', renderContactSheet);
    themeSelect.addEventListener('change', renderContactSheet);
    captionSelect.addEventListener('change', renderContactSheet);

    function renderContactSheet() {
        if (loadedImages.length === 0) return;

        const cols = parseInt(colsSelect.value);
        const thumbSize = parseInt(thumbSizeSelect.value);
        const theme = themeSelect.value;
        const captionMode = captionSelect.value;

        const pad = 24;
        const gap = 16;
        const captionH = captionMode === 'none' ? 0 : (captionMode === 'name-meta' ? 36 : 22);
        const cellW = thumbSize;
        const cellH = thumbSize + captionH;

        const rows = Math.ceil(loadedImages.length / cols);
        const totalW = pad * 2 + cols * cellW + (cols - 1) * gap;
        const totalH = pad * 2 + rows * cellH + (rows - 1) * gap;

        sheetCanvas.width = totalW;
        sheetCanvas.height = totalH;
        const ctx = sheetCanvas.getContext('2d');

        if (theme !== 'transparent') {
            ctx.fillStyle = theme;
            ctx.fillRect(0, 0, totalW, totalH);
        }

        const isDark = theme === '#0f172a';
        const textColor = isDark ? '#f8fafc' : '#0f172a';
        const subColor = isDark ? '#94a3b8' : '#64748b';

        loadedImages.forEach((item, idx) => {
            const r = Math.floor(idx / cols);
            const c = idx % cols;

            const x = pad + c * (cellW + gap);
            const y = pad + r * (cellH + gap);

            // Fit thumbnail keeping aspect ratio
            const scale = Math.min(thumbSize / item.w, thumbSize / item.h);
            const drawW = item.w * scale;
            const drawH = item.h * scale;
            const drawX = x + (thumbSize - drawW) / 2;
            const drawY = y + (thumbSize - drawH) / 2;

            ctx.drawImage(item.img, drawX, drawY, drawW, drawH);

            if (captionMode !== 'none') {
                ctx.textAlign = 'center';
                ctx.fillStyle = textColor;
                ctx.font = 'bold 11px system-ui, -apple-system, sans-serif';
                let displayName = item.name.length > 20 ? item.name.substring(0, 18) + '...' : item.name;
                ctx.fillText(displayName, x + thumbSize / 2, y + thumbSize + 14);

                if (captionMode === 'name-meta') {
                    ctx.fillStyle = subColor;
                    ctx.font = '10px system-ui, -apple-system, sans-serif';
                    ctx.fillText(`${item.w} \u00D7 ${item.h} px`, x + thumbSize / 2, y + thumbSize + 28);
                }
            }
        });

        sheetMetaSpan.textContent = `${totalW} \u00D7 ${totalH} px`;
        imageCountSpan.textContent = `${loadedImages.length} Images`;

        sheetCanvas.toBlob(function(blob) {
            sheetBlob = blob;
        }, 'image/png');
    }

    sheetDlBtn.addEventListener('click', function() {
        if (!sheetBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(sheetBlob);
        a.download = `contact-sheet.png`;
        a.click();
    });
});
</script>
@endsection
