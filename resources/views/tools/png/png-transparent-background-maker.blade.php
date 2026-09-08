@extends('layouts.app', ['title' => 'PNG Transparent Background Maker - Convert Solid Backgrounds to Transparent PNG', 'platforms' => $platforms])

@section('content')
<style>
    .pngTransWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngTransHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngTransBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(14, 165, 233, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngTransTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngTransSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngTransCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngTransDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngTransDropzone:hover, .pngTransDropzone.dragover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .pngTransDropIcon {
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

    /* Controls */
    .pngTransControls {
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
        margin-bottom: 16px;
    }
    .sliderLabel {
        display: flex;
        justify-content: space-between;
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
        margin-bottom: 4px;
    }

    /* Canvas / Preview */
    .pngTransPreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .canvasContainer {
        position: relative;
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
        min-height: 300px;
        overflow: hidden;
        cursor: crosshair;
    }
    #previewCanvas {
        max-width: 100%;
        max-height: 480px;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .eyedropperHint {
        font-size: 12px;
        color: #64748b;
        text-align: center;
        margin-top: 8px;
    }

    /* Action Area */
    .pngTransActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngTransDlBtn {
        background: #0284c7;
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
    .pngTransDlBtn:hover {
        background: #0369a1;
    }

    .pngTransGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngTransGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngTransWrap">
    <div class="pngTransHeader">
        <div class="pngTransBadge"><i class="fas fa-eye-slash"></i> Alpha Channel Transparency Creator</div>
        <h1 class="pngTransTitle">PNG Transparent Background Maker</h1>
        <p class="pngTransSub">Convert solid white, black, or custom color backdrops into crisp 32-bit transparent PNG images ready for websites, logos, and UI overlays.</p>
    </div>

    <div class="pngTransCard">
        <!-- Dropzone -->
        <div class="pngTransDropzone" id="pngTransDropzone">
            <input type="file" id="pngTransFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngTransDropIcon"><i class="fas fa-border-none"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Image File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side transparency mask creation</p>
        </div>

        <!-- Controls -->
        <div class="pngTransControls" id="pngTransControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Sample Area</label>
                    <select id="sampleAreaSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="corner" selected>Top-Left Corner Sample</option>
                        <option value="white">Pure White (#FFFFFF)</option>
                        <option value="black">Pure Black (#000000)</option>
                        <option value="eyedropper">Eyedropper (Click on Canvas)</option>
                    </select>
                </div>

                <div>
                    <div class="sliderLabel">
                        <span>Color Sensitivity</span>
                        <span id="sensitivityVal" style="color: #0284c7;">25%</span>
                    </div>
                    <input type="range" id="sensitivityRange" min="1" max="80" value="25" style="width: 100%; accent-color: #0284c7; cursor: pointer;">
                </div>

                <div>
                    <div class="sliderLabel">
                        <span>Defringe / Edge Softness</span>
                        <span id="defringeVal" style="color: #0284c7;">2px</span>
                    </div>
                    <input type="range" id="defringeRange" min="0" max="8" value="2" style="width: 100%; accent-color: #0284c7; cursor: pointer;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Isolated Color</label>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div id="isolatedColorBox" style="width: 32px; height: 32px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff;"></div>
                        <span id="isolatedColorHex" style="font-size: 13px; font-weight: 800; color: #0f172a; font-family: 'Fira Code', monospace;">#FFFFFF</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Canvas Preview -->
        <div class="pngTransPreviewSection" id="pngTransPreviewSection">
            <div class="canvasContainer" id="canvasContainer">
                <canvas id="previewCanvas"></canvas>
            </div>
            <div class="eyedropperHint">
                <i class="fas fa-hand-pointer"></i> <strong>Eyedropper Mode:</strong> Click any point on the image to sample and erase that specific color tone.
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngTransActionArea" id="pngTransActionArea">
            <button type="button" class="pngTransDlBtn" id="transDlBtn">
                <i class="fas fa-download"></i> Download Transparent PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngTransGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-question" style="color: #0284c7;"></i> How Transparent PNGs Work</h4>
            <ul class="pngTransGuideList">
                <li><strong>32-bit RGBA Alpha Channel:</strong> Stores an 8-bit alpha transparency map alongside RGB channels, permitting 256 degrees of translucent blending.</li>
                <li><strong>Defringe Edge Optimization:</strong> Softens pixel boundaries to prevent white edge halos when superimposing logos onto dark backgrounds.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngTransDropzone');
    const fileInput = document.getElementById('pngTransFileInput');
    const controls = document.getElementById('pngTransControls');
    const previewSection = document.getElementById('pngTransPreviewSection');
    const actionArea = document.getElementById('pngTransActionArea');

    const sampleAreaSelect = document.getElementById('sampleAreaSelect');
    const sensitivityRange = document.getElementById('sensitivityRange');
    const defringeRange = document.getElementById('defringeRange');
    const sensitivityVal = document.getElementById('sensitivityVal');
    const defringeVal = document.getElementById('defringeVal');
    const isolatedColorBox = document.getElementById('isolatedColorBox');
    const isolatedColorHex = document.getElementById('isolatedColorHex');

    const previewCanvas = document.getElementById('previewCanvas');
    const transDlBtn = document.getElementById('transDlBtn');

    let originalFile = null;
    let originalImg = null;
    let transparentBlob = null;
    let targetRgb = [255, 255, 255];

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
        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file.');
            return;
        }

        originalFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            originalImg = new Image();
            originalImg.onload = function() {
                controls.style.display = 'block';
                previewSection.style.display = 'block';
                actionArea.style.display = 'block';

                if (sampleAreaSelect.value === 'corner') {
                    sampleCornerColor();
                } else if (sampleAreaSelect.value === 'white') {
                    setTargetColor(255, 255, 255);
                } else if (sampleAreaSelect.value === 'black') {
                    setTargetColor(0, 0, 0);
                }

                renderTransparentMask();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function sampleCornerColor() {
        const offCanvas = document.createElement('canvas');
        offCanvas.width = originalImg.naturalWidth;
        offCanvas.height = originalImg.naturalHeight;
        const ctx = offCanvas.getContext('2d');
        ctx.drawImage(originalImg, 0, 0);
        const p = ctx.getImageData(0, 0, 1, 1).data;
        setTargetColor(p[0], p[1], p[2]);
    }

    function setTargetColor(r, g, b) {
        targetRgb = [r, g, b];
        const hex = "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1).toUpperCase();
        isolatedColorBox.style.backgroundColor = `rgb(${r},${g},${b})`;
        isolatedColorHex.textContent = hex;
    }

    sampleAreaSelect.addEventListener('change', function() {
        if (this.value === 'corner') {
            sampleCornerColor();
        } else if (this.value === 'white') {
            setTargetColor(255, 255, 255);
        } else if (this.value === 'black') {
            setTargetColor(0, 0, 0);
        }
        renderTransparentMask();
    });

    sensitivityRange.addEventListener('input', function() {
        sensitivityVal.textContent = `${this.value}%`;
        renderTransparentMask();
    });

    defringeRange.addEventListener('input', function() {
        defringeVal.textContent = `${this.value}px`;
        renderTransparentMask();
    });

    previewCanvas.addEventListener('click', function(e) {
        if (!originalImg) return;
        const rect = previewCanvas.getBoundingClientRect();
        const scaleX = originalImg.naturalWidth / rect.width;
        const scaleY = originalImg.naturalHeight / rect.height;

        const clickX = Math.floor((e.clientX - rect.left) * scaleX);
        const clickY = Math.floor((e.clientY - rect.top) * scaleY);

        const offCanvas = document.createElement('canvas');
        offCanvas.width = originalImg.naturalWidth;
        offCanvas.height = originalImg.naturalHeight;
        const ctx = offCanvas.getContext('2d');
        ctx.drawImage(originalImg, 0, 0);

        const p = ctx.getImageData(clickX, clickY, 1, 1).data;
        sampleAreaSelect.value = 'eyedropper';
        setTargetColor(p[0], p[1], p[2]);
        renderTransparentMask();
    });

    function renderTransparentMask() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;

        previewCanvas.width = w;
        previewCanvas.height = h;
        const ctx = previewCanvas.getContext('2d');
        ctx.drawImage(originalImg, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h);
        const data = imgData.data;

        const tolerance = (parseInt(sensitivityRange.value) / 100) * 441.67;
        const defringe = parseInt(defringeRange.value);
        const [tr, tg, tb] = targetRgb;

        for (let i = 0; i < data.length; i += 4) {
            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];

            const dist = Math.sqrt((r - tr) ** 2 + (g - tg) ** 2 + (b - tb) ** 2);

            if (dist <= tolerance) {
                if (defringe === 0 || tolerance === 0) {
                    data[i + 3] = 0;
                } else {
                    const ratio = dist / tolerance;
                    data[i + 3] = Math.round(data[i + 3] * (ratio ** 2));
                }
            }
        }

        ctx.putImageData(imgData, 0, 0);

        previewCanvas.toBlob(function(blob) {
            transparentBlob = blob;
        }, 'image/png');
    }

    transDlBtn.addEventListener('click', function() {
        if (!transparentBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(transparentBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-transparent.png`;
        a.click();
    });
});
</script>
@endsection
