@extends('layouts.app', ['title' => 'PNG Image Joiner - Join Multiple PNG Images Horizontally or Vertically', 'platforms' => $platforms])

@section('content')
<style>
    .pngMergeWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngMergeHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngMergeBadge {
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
    .pngMergeTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngMergeSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngMergeCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngMergeDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 20px;
    }
    .pngMergeDropzone:hover, .pngMergeDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngMergeDropIcon {
        width: 60px;
        height: 60px;
        background: #d1fae5;
        color: #059669;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 10px;
    }

    /* Image Queue List */
    .queueSection {
        display: none;
        margin-bottom: 20px;
    }
    .queueList {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        min-height: 80px;
        align-items: center;
    }
    .queueItem {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
    }
    .queueThumb {
        width: 28px;
        height: 28px;
        object-fit: contain;
        border-radius: 4px;
        background: #f1f5f9;
    }
    .queueRemoveBtn {
        background: transparent;
        border: none;
        color: #ef4444;
        cursor: pointer;
        font-size: 13px;
        padding: 2px;
    }

    /* Controls */
    .pngMergeControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlRow {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
    }

    /* Preview Canvas */
    .pngMergePreviewSection {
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
    #mergeCanvas {
        max-width: 100%;
        max-height: 480px;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.08);
    }

    /* Action Area */
    .pngMergeActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngMergeDlBtn {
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
    .pngMergeDlBtn:hover {
        background: #047857;
    }

    .pngMergeGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngMergeGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngMergeWrap">
    <div class="pngMergeHeader">
        <div class="pngMergeBadge"><i class="fas fa-object-group"></i> Multi-Image Stitcher & Grid Combiner</div>
        <h1 class="pngMergeTitle">PNG Image Merger</h1>
        <p class="pngMergeSub">Merge multiple PNG images into a single horizontal strip, vertical stack, or multi-column grid with full transparent alpha preservation.</p>
    </div>

    <div class="pngMergeCard">
        <!-- Dropzone -->
        <div class="pngMergeDropzone" id="pngMergeDropzone">
            <input type="file" id="pngMergeFileInput" accept="image/png,image/jpeg,image/webp" multiple style="display: none;">
            <div class="pngMergeDropIcon"><i class="fas fa-plus"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Multiple PNG Files</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload 2 or more images to combine</p>
        </div>

        <!-- Queue Section -->
        <div class="queueSection" id="queueSection">
            <div style="font-size: 12.5px; font-weight: 800; color: #0f172a; margin-bottom: 6px;">Image Queue (<span id="queueCount">0 Images</span>):</div>
            <div class="queueList" id="queueList"></div>
        </div>

        <!-- Controls -->
        <div class="pngMergeControls" id="pngMergeControls">
            <div class="controlRow">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Layout Direction</label>
                    <select id="layoutSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="horizontal" selected>Horizontal (Side-by-Side)</option>
                        <option value="vertical">Vertical (Stacked)</option>
                        <option value="grid2">2-Column Grid</option>
                        <option value="grid3">3-Column Grid</option>
                        <option value="grid4">4-Column Grid</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Spacing / Gap (px)</label>
                    <input type="number" id="gapInput" min="0" max="100" value="10" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Background Fill</label>
                    <select id="bgSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="transparent" selected>Transparent Background</option>
                        <option value="#ffffff">Solid White (#FFFFFF)</option>
                        <option value="#0f172a">Solid Dark (#0F172A)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Canvas Preview -->
        <div class="pngMergePreviewSection" id="pngMergePreviewSection">
            <div class="canvasWrap">
                <canvas id="mergeCanvas"></canvas>
            </div>
            <div style="text-align: center; font-size: 12px; font-weight: 700; color: #64748b; margin-top: 8px;">
                Merged Size: <span id="mergedMetaSpan" style="color: #059669;">0 &times; 0 px</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngMergeActionArea" id="pngMergeActionArea">
            <button type="button" class="pngMergeDlBtn" id="mergeDlBtn">
                <i class="fas fa-download"></i> Download Merged PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngMergeGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #059669;"></i> Best Practices for Merging PNGs</h4>
            <ul class="pngMergeGuideList">
                <li><strong>Transparent Sprite Stitched Sheets:</strong> Combine UI icons and character poses into a single texture atlas while preserving transparent channels.</li>
                <li><strong>Comparison Side-by-Sides:</strong> Place before-and-after screenshots or product variations directly next to each other with customizable spacing.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngMergeDropzone');
    const fileInput = document.getElementById('pngMergeFileInput');
    const queueSection = document.getElementById('queueSection');
    const queueList = document.getElementById('queueList');
    const queueCount = document.getElementById('queueCount');

    const controls = document.getElementById('pngMergeControls');
    const previewSection = document.getElementById('pngMergePreviewSection');
    const actionArea = document.getElementById('pngMergeActionArea');

    const layoutSelect = document.getElementById('layoutSelect');
    const gapInput = document.getElementById('gapInput');
    const bgSelect = document.getElementById('bgSelect');

    const mergeCanvas = document.getElementById('mergeCanvas');
    const mergedMetaSpan = document.getElementById('mergedMetaSpan');
    const mergeDlBtn = document.getElementById('mergeDlBtn');

    let loadedImages = [];
    let mergedBlob = null;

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
                        src: e.target.result
                    });
                    pending--;
                    if (pending === 0) {
                        updateQueueUI();
                        renderMergedCanvas();
                    }
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    function updateQueueUI() {
        queueList.innerHTML = '';
        queueCount.textContent = `${loadedImages.length} Image${loadedImages.length !== 1 ? 's' : ''}`;

        if (loadedImages.length > 0) {
            queueSection.style.display = 'block';
            controls.style.display = 'block';
            previewSection.style.display = 'block';
            actionArea.style.display = 'block';
        } else {
            queueSection.style.display = 'none';
            controls.style.display = 'none';
            previewSection.style.display = 'none';
            actionArea.style.display = 'none';
            return;
        }

        loadedImages.forEach((item, index) => {
            const el = document.createElement('div');
            el.className = 'queueItem';
            el.innerHTML = `
                <img src="${item.src}" class="queueThumb" alt="Thumb">
                <span>${item.name}</span>
                <button type="button" class="queueRemoveBtn" onclick="removeQueueItem(${index})">
                    <i class="fas fa-xmark"></i>
                </button>
            `;
            queueList.appendChild(el);
        });
    }

    window.removeQueueItem = function(idx) {
        loadedImages.splice(idx, 1);
        updateQueueUI();
        renderMergedCanvas();
    };

    layoutSelect.addEventListener('change', renderMergedCanvas);
    gapInput.addEventListener('input', renderMergedCanvas);
    bgSelect.addEventListener('change', renderMergedCanvas);

    function renderMergedCanvas() {
        if (loadedImages.length === 0) return;

        const layout = layoutSelect.value;
        const gap = Math.max(0, parseInt(gapInput.value) || 0);
        const bg = bgSelect.value;

        let totalW = 0;
        let totalH = 0;

        if (layout === 'horizontal') {
            totalW = loadedImages.reduce((sum, item) => sum + item.img.naturalWidth, 0) + gap * (loadedImages.length - 1);
            totalH = Math.max(...loadedImages.map(item => item.img.naturalHeight));
        } else if (layout === 'vertical') {
            totalW = Math.max(...loadedImages.map(item => item.img.naturalWidth));
            totalH = loadedImages.reduce((sum, item) => sum + item.img.naturalHeight, 0) + gap * (loadedImages.length - 1);
        } else {
            let cols = 2;
            if (layout === 'grid3') cols = 3;
            if (layout === 'grid4') cols = 4;

            const rows = Math.ceil(loadedImages.length / cols);
            const maxColW = Math.max(...loadedImages.map(item => item.img.naturalWidth));
            const maxRowH = Math.max(...loadedImages.map(item => item.img.naturalHeight));

            totalW = cols * maxColW + gap * (cols - 1);
            totalH = rows * maxRowH + gap * (rows - 1);
        }

        mergeCanvas.width = totalW;
        mergeCanvas.height = totalH;
        const ctx = mergeCanvas.getContext('2d');

        if (bg !== 'transparent') {
            ctx.fillStyle = bg;
            ctx.fillRect(0, 0, totalW, totalH);
        }

        if (layout === 'horizontal') {
            let curX = 0;
            loadedImages.forEach(item => {
                const y = Math.floor((totalH - item.img.naturalHeight) / 2);
                ctx.drawImage(item.img, curX, y);
                curX += item.img.naturalWidth + gap;
            });
        } else if (layout === 'vertical') {
            let curY = 0;
            loadedImages.forEach(item => {
                const x = Math.floor((totalW - item.img.naturalWidth) / 2);
                ctx.drawImage(item.img, x, curY);
                curY += item.img.naturalHeight + gap;
            });
        } else {
            let cols = 2;
            if (layout === 'grid3') cols = 3;
            if (layout === 'grid4') cols = 4;

            const maxColW = Math.max(...loadedImages.map(item => item.img.naturalWidth));
            const maxRowH = Math.max(...loadedImages.map(item => item.img.naturalHeight));

            loadedImages.forEach((item, idx) => {
                const r = Math.floor(idx / cols);
                const c = idx % cols;
                const cellX = c * (maxColW + gap);
                const cellY = r * (maxRowH + gap);

                const x = cellX + Math.floor((maxColW - item.img.naturalWidth) / 2);
                const y = cellY + Math.floor((maxRowH - item.img.naturalHeight) / 2);
                ctx.drawImage(item.img, x, y);
            });
        }

        mergedMetaSpan.textContent = `${totalW} \u00D7 ${totalH} px`;

        mergeCanvas.toBlob(function(blob) {
            mergedBlob = blob;
        }, 'image/png');
    }

    mergeDlBtn.addEventListener('click', function() {
        if (!mergedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(mergedBlob);
        a.download = `merged-image.png`;
        a.click();
    });
});
</script>
@endsection
