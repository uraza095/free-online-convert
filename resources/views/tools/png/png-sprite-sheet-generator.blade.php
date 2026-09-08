@extends('layouts.app', ['title' => 'PNG Sprite Sheet Generator - Pack Sprites with CSS & JSON Atlas', 'platforms' => $platforms])

@section('content')
<style>
    .pngSpriteWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngSpriteHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngSpriteBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngSpriteTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngSpriteSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngSpriteCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngSpriteDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 20px;
    }
    .pngSpriteDropzone:hover, .pngSpriteDropzone.dragover {
        border-color: #d97706;
        background: #fffbeb;
    }
    .pngSpriteDropIcon {
        width: 60px;
        height: 60px;
        background: #fef3c7;
        color: #d97706;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 10px;
    }

    /* Controls */
    .pngSpriteControls {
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

    /* Sprite Canvas & Animation Preview */
    .pngSpritePreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .spriteGridPreview {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media (max-width: 768px) {
        .spriteGridPreview { grid-template-columns: 1fr; }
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
        min-height: 240px;
        overflow-x: auto;
    }
    #spriteCanvas {
        max-width: 100%;
        max-height: 380px;
        object-fit: contain;
    }

    .animBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .animCanvasWrap {
        height: 160px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 12px 12px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }
    #animCanvas {
        max-width: 120px;
        max-height: 120px;
        object-fit: contain;
    }

    /* Code Tabs */
    .codeSection {
        display: none;
        margin-bottom: 24px;
    }
    .codeBox {
        background: #0f172a;
        color: #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        font-family: monospace;
        font-size: 12px;
        max-height: 180px;
        overflow-y: auto;
        white-space: pre;
    }

    /* Action Area */
    .pngSpriteActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
        gap: 12px;
    }
    .pngSpriteDlBtn {
        background: #d97706;
        color: #ffffff;
        font-size: 14.5px;
        font-weight: 800;
        padding: 12px 24px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: background 0.15s;
    }
    .pngSpriteDlBtn:hover {
        background: #b45309;
    }
    .secBtn {
        background: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
    }
    .secBtn:hover {
        background: #f1f5f9;
    }

    .pngSpriteGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngSpriteGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngSpriteWrap">
    <div class="pngSpriteHeader">
        <div class="pngSpriteBadge"><i class="fas fa-gamepad"></i> Game Spritesheet & CSS Atlas Packer</div>
        <h1 class="pngSpriteTitle">PNG Sprite Sheet Generator</h1>
        <p class="pngSpriteSub">Pack individual frame animations and UI icons into an optimized texture atlas with real-time animation playback, CSS classes, and JSON atlas coordinates.</p>
    </div>

    <div class="pngSpriteCard">
        <!-- Dropzone -->
        <div class="pngSpriteDropzone" id="pngSpriteDropzone">
            <input type="file" id="pngSpriteFileInput" accept="image/png,image/jpeg,image/webp" multiple style="display: none;">
            <div class="pngSpriteDropIcon"><i class="fas fa-layer-group"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Animation Frames / Icons</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload multiple sequential frames or sprite cutouts</p>
        </div>

        <!-- Controls -->
        <div class="pngSpriteControls" id="pngSpriteControls">
            <div class="controlRow">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Packing Layout</label>
                    <select id="packingSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="horizontal" selected>Horizontal Strip (1 Row)</option>
                        <option value="vertical">Vertical Strip (1 Column)</option>
                        <option value="grid2">2-Column Grid</option>
                        <option value="grid4">4-Column Grid</option>
                        <option value="grid8">8-Column Grid</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Frame Spacing / Margin (px)</label>
                    <input type="number" id="spacingInput" min="0" max="32" value="2" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Animation FPS: <span id="fpsVal" style="color: #d97706;">12</span></label>
                    <input type="range" id="fpsRange" min="1" max="60" value="12" style="width: 100%; accent-color: #d97706; cursor: pointer;">
                </div>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="pngSpritePreviewSection" id="pngSpritePreviewSection">
            <div class="spriteGridPreview">
                <div>
                    <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Packed Texture Atlas (<span id="atlasMetaSpan">0 &times; 0 px</span>)</div>
                    <div class="canvasWrap">
                        <canvas id="spriteCanvas"></canvas>
                    </div>
                </div>

                <div>
                    <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 8px;">Live Animation Player</div>
                    <div class="animBox">
                        <div class="animCanvasWrap">
                            <canvas id="animCanvas"></canvas>
                        </div>
                        <div style="font-size: 12px; font-weight: 700; color: #64748b;" id="animStatusSpan">Playing Frame 1 / 0</div>
                    </div>
                </div>
            </div>

            <!-- Code Export Section -->
            <div class="codeSection" id="codeSection">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <div style="font-size: 13px; font-weight: 800; color: #0f172a;">Atlas JSON (Phaser / Pixi / WebGL Compatible)</div>
                    <button type="button" class="btn btn-sm btn-light" id="copyJsonBtn" style="font-size: 11px; font-weight: 700;">Copy JSON</button>
                </div>
                <div class="codeBox" id="jsonOutput"></div>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngSpriteActionArea" id="pngSpriteActionArea">
            <button type="button" class="pngSpriteDlBtn" id="spriteDlBtn">
                <i class="fas fa-download"></i> Download Sprite Sheet PNG
            </button>
            <button type="button" class="pngSpriteDlBtn secBtn" id="jsonDlBtn">
                <i class="fas fa-file-code"></i> Download Atlas JSON
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngSpriteGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-cube" style="color: #d97706;"></i> Why Use Sprite Sheets?</h4>
            <ul class="pngSpriteGuideList">
                <li><strong>WebGL & GPU Draw Calls:</strong> Combining dozens of textures into one atlas reduces GPU draw calls from $N$ to $1$, significantly boosting game frame rates.</li>
                <li><strong>CSS Sprite Performance:</strong> Reduces HTTP requests on web pages by loading all icons in a single PNG file.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngSpriteDropzone');
    const fileInput = document.getElementById('pngSpriteFileInput');
    const controls = document.getElementById('pngSpriteControls');
    const previewSection = document.getElementById('pngSpritePreviewSection');
    const actionArea = document.getElementById('pngSpriteActionArea');
    const codeSection = document.getElementById('codeSection');

    const packingSelect = document.getElementById('packingSelect');
    const spacingInput = document.getElementById('spacingInput');
    const fpsRange = document.getElementById('fpsRange');
    const fpsVal = document.getElementById('fpsVal');

    const spriteCanvas = document.getElementById('spriteCanvas');
    const atlasMetaSpan = document.getElementById('atlasMetaSpan');
    const animCanvas = document.getElementById('animCanvas');
    const animStatusSpan = document.getElementById('animStatusSpan');
    const jsonOutput = document.getElementById('jsonOutput');
    const copyJsonBtn = document.getElementById('copyJsonBtn');

    const spriteDlBtn = document.getElementById('spriteDlBtn');
    const jsonDlBtn = document.getElementById('jsonDlBtn');

    let loadedFrames = [];
    let frameDataList = [];
    let spriteBlob = null;
    let animInterval = null;
    let curAnimIdx = 0;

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

        // Natural sort by filename
        imageFiles.sort((a, b) => a.name.localeCompare(b.name, undefined, { numeric: true, sensitivity: 'base' }));

        let pending = imageFiles.length;
        loadedFrames = [];

        imageFiles.forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    loadedFrames.push({
                        img: img,
                        name: file.name,
                        w: img.naturalWidth,
                        h: img.naturalHeight
                    });
                    pending--;
                    if (pending === 0) {
                        controls.style.display = 'block';
                        previewSection.style.display = 'block';
                        actionArea.style.display = 'flex';
                        codeSection.style.display = 'block';
                        packSpriteSheet();
                        startAnimation();
                    }
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    packingSelect.addEventListener('change', packSpriteSheet);
    spacingInput.addEventListener('input', packSpriteSheet);
    fpsRange.addEventListener('input', function() {
        fpsVal.textContent = this.value;
        startAnimation();
    });

    function packSpriteSheet() {
        if (loadedFrames.length === 0) return;

        const layout = packingSelect.value;
        const spacing = Math.max(0, parseInt(spacingInput.value) || 0);

        const maxFrameW = Math.max(...loadedFrames.map(f => f.w));
        const maxFrameH = Math.max(...loadedFrames.map(f => f.h));

        let cols = 1;
        let rows = 1;

        if (layout === 'horizontal') {
            cols = loadedFrames.length;
            rows = 1;
        } else if (layout === 'vertical') {
            cols = 1;
            rows = loadedFrames.length;
        } else {
            if (layout === 'grid2') cols = 2;
            if (layout === 'grid4') cols = 4;
            if (layout === 'grid8') cols = 8;
            rows = Math.ceil(loadedFrames.length / cols);
        }

        const totalW = cols * maxFrameW + (cols - 1) * spacing;
        const totalH = rows * maxFrameH + (rows - 1) * spacing;

        spriteCanvas.width = totalW;
        spriteCanvas.height = totalH;
        const ctx = spriteCanvas.getContext('2d');

        frameDataList = [];
        const framesMeta = {};

        loadedFrames.forEach((frame, idx) => {
            const r = Math.floor(idx / cols);
            const c = idx % cols;

            const x = c * (maxFrameW + spacing);
            const y = r * (maxFrameH + spacing);

            // Centering frame inside grid slot
            const drawX = x + Math.floor((maxFrameW - frame.w) / 2);
            const drawY = y + Math.floor((maxFrameH - frame.h) / 2);

            ctx.drawImage(frame.img, drawX, drawY);

            frameDataList.push({
                x: drawX,
                y: drawY,
                w: frame.w,
                h: frame.h,
                img: frame.img
            });

            framesMeta[frame.name] = {
                frame: { x: drawX, y: drawY, w: frame.w, h: frame.h },
                rotated: false,
                trimmed: false,
                spriteSourceSize: { x: 0, y: 0, w: frame.w, h: frame.h },
                sourceSize: { w: frame.w, h: frame.h }
            };
        });

        atlasMetaSpan.textContent = `${totalW} \u00D7 ${totalH} px`;

        const atlasJson = {
            frames: framesMeta,
            meta: {
                app: "OnlineConvert Sprite Generator",
                version: "1.0",
                image: "spritesheet.png",
                format: "RGBA8888",
                size: { w: totalW, h: totalH },
                scale: "1"
            }
        };

        jsonOutput.textContent = JSON.stringify(atlasJson, null, 2);

        spriteCanvas.toBlob(function(blob) {
            spriteBlob = blob;
        }, 'image/png');
    }

    function startAnimation() {
        if (animInterval) clearInterval(animInterval);
        if (loadedFrames.length === 0) return;

        const fps = parseInt(fpsRange.value) || 12;
        const intervalMs = Math.round(1000 / fps);

        const maxW = Math.max(...loadedFrames.map(f => f.w));
        const maxH = Math.max(...loadedFrames.map(f => f.h));

        animCanvas.width = maxW;
        animCanvas.height = maxH;
        const actx = animCanvas.getContext('2d');

        animInterval = setInterval(() => {
            if (loadedFrames.length === 0) return;
            curAnimIdx = (curAnimIdx + 1) % loadedFrames.length;
            const curFrame = loadedFrames[curAnimIdx];

            actx.clearRect(0, 0, maxW, maxH);
            const ox = Math.floor((maxW - curFrame.w) / 2);
            const oy = Math.floor((maxH - curFrame.h) / 2);
            actx.drawImage(curFrame.img, ox, oy);

            animStatusSpan.textContent = `Playing Frame ${curAnimIdx + 1} / ${loadedFrames.length}`;
        }, intervalMs);
    }

    copyJsonBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(jsonOutput.textContent).then(() => {
            copyJsonBtn.textContent = 'Copied!';
            setTimeout(() => copyJsonBtn.textContent = 'Copy JSON', 1800);
        });
    });

    spriteDlBtn.addEventListener('click', function() {
        if (!spriteBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(spriteBlob);
        a.download = `spritesheet.png`;
        a.click();
    });

    jsonDlBtn.addEventListener('click', function() {
        const jsonBlob = new Blob([jsonOutput.textContent], { type: 'application/json' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(jsonBlob);
        a.download = `spritesheet.json`;
        a.click();
    });
});
</script>
@endsection
