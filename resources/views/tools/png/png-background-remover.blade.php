@extends('layouts.app', ['title' => 'PNG Background Remover - Make PNG Transparent Online', 'platforms' => $platforms])

@section('content')
<style>
    .pngBgWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngBgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngBgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(249, 115, 22, 0.15) 0%, rgba(234, 88, 12, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngBgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngBgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngBgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngBgDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngBgDropzone:hover, .pngBgDropzone.dragover {
        border-color: #ea580c;
        background: #fff7ed;
    }
    .pngBgDropIcon {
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

    /* Controls */
    .pngBgControls {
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

    /* Canvas / Comparison */
    .pngBgPreviewSection {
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
    .pngBgActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngBgDlBtn {
        background: #ea580c;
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
    .pngBgDlBtn:hover {
        background: #c2410c;
    }

    .pngBgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngBgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngBgWrap">
    <div class="pngBgHeader">
        <div class="pngBgBadge"><i class="fas fa-wand-magic-sparkles"></i> AI & Color-Chroma Transparency Engine</div>
        <h1 class="pngBgTitle">PNG Background Remover</h1>
        <p class="pngBgSub">Make PNG backgrounds 100% transparent instantly. Click any background color with the Magic Wand or use automatic chroma keying with smooth edge feathering.</p>
    </div>

    <div class="pngBgCard">
        <!-- Dropzone -->
        <div class="pngBgDropzone" id="pngBgDropzone">
            <input type="file" id="pngBgFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngBgDropIcon"><i class="fas fa-crop-simple"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Image File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side background removal & transparency isolation</p>
        </div>

        <!-- Controls -->
        <div class="pngBgControls" id="pngBgControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Target Background Mode</label>
                    <select id="modeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="auto-corner" selected>Auto Detect (Corner Sample)</option>
                        <option value="white">Remove Pure White (#FFFFFF)</option>
                        <option value="black">Remove Pure Black (#000000)</option>
                        <option value="custom">Magic Wand (Click on Image)</option>
                    </select>
                </div>

                <div>
                    <div class="sliderLabel">
                        <span>Color Tolerance</span>
                        <span id="toleranceVal" style="color: #ea580c;">20%</span>
                    </div>
                    <input type="range" id="toleranceRange" min="1" max="80" value="20" style="width: 100%; accent-color: #ea580c; cursor: pointer;">
                </div>

                <div>
                    <div class="sliderLabel">
                        <span>Edge Smoothness / Feather</span>
                        <span id="featherVal" style="color: #ea580c;">2px</span>
                    </div>
                    <input type="range" id="featherRange" min="0" max="10" value="2" style="width: 100%; accent-color: #ea580c; cursor: pointer;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Picked Color</label>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div id="pickedColorBox" style="width: 32px; height: 32px; border-radius: 6px; border: 1px solid #cbd5e1; background: #ffffff;"></div>
                        <span id="pickedColorHex" style="font-size: 13px; font-weight: 800; color: #0f172a; font-family: 'Fira Code', monospace;">#FFFFFF</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Canvas Preview -->
        <div class="pngBgPreviewSection" id="pngBgPreviewSection">
            <div class="canvasContainer" id="canvasContainer">
                <canvas id="previewCanvas"></canvas>
            </div>
            <div class="eyedropperHint">
                <i class="fas fa-hand-pointer"></i> <strong>Magic Wand:</strong> Click anywhere on the image above to remove that specific color.
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngBgActionArea" id="pngBgActionArea">
            <button type="button" class="pngBgDlBtn" id="bgDlBtn">
                <i class="fas fa-download"></i> Download Transparent PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngBgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ea580c;"></i> Tips for Flawless Transparency</h4>
            <ul class="pngBgGuideList">
                <li><strong>Magic Wand Click:</strong> If the auto detector leaves some edges, simply click the background directly inside the canvas to sample the exact hue.</li>
                <li><strong>Feathering Slider:</strong> Increases edge alpha gradient blending, eliminating jagged pixel halos around subjects.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngBgDropzone');
    const fileInput = document.getElementById('pngBgFileInput');
    const controls = document.getElementById('pngBgControls');
    const previewSection = document.getElementById('pngBgPreviewSection');
    const actionArea = document.getElementById('pngBgActionArea');

    const modeSelect = document.getElementById('modeSelect');
    const toleranceRange = document.getElementById('toleranceRange');
    const featherRange = document.getElementById('featherRange');
    const toleranceVal = document.getElementById('toleranceVal');
    const featherVal = document.getElementById('featherVal');
    const pickedColorBox = document.getElementById('pickedColorBox');
    const pickedColorHex = document.getElementById('pickedColorHex');

    const previewCanvas = document.getElementById('previewCanvas');
    const bgDlBtn = document.getElementById('bgDlBtn');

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

                if (modeSelect.value === 'auto-corner') {
                    sampleCornerColor();
                } else if (modeSelect.value === 'white') {
                    setTargetColor(255, 255, 255);
                } else if (modeSelect.value === 'black') {
                    setTargetColor(0, 0, 0);
                }

                processTransparency();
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
        pickedColorBox.style.backgroundColor = `rgb(${r},${g},${b})`;
        pickedColorHex.textContent = hex;
    }

    modeSelect.addEventListener('change', function() {
        if (this.value === 'auto-corner') {
            sampleCornerColor();
        } else if (this.value === 'white') {
            setTargetColor(255, 255, 255);
        } else if (this.value === 'black') {
            setTargetColor(0, 0, 0);
        }
        processTransparency();
    });

    toleranceRange.addEventListener('input', function() {
        toleranceVal.textContent = `${this.value}%`;
        processTransparency();
    });

    featherRange.addEventListener('input', function() {
        featherVal.textContent = `${this.value}px`;
        processTransparency();
    });

    // Magic Wand Eyedropper click on canvas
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
        modeSelect.value = 'custom';
        setTargetColor(p[0], p[1], p[2]);
        processTransparency();
    });

    function processTransparency() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;

        previewCanvas.width = w;
        previewCanvas.height = h;
        const ctx = previewCanvas.getContext('2d');
        ctx.drawImage(originalImg, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h);
        const data = imgData.data;

        const tolerance = (parseInt(toleranceRange.value) / 100) * 441.67; // max Euclidean distance is sqrt(255^2*3) ~ 441.67
        const feather = parseInt(featherRange.value);
        const [tr, tg, tb] = targetRgb;

        for (let i = 0; i < data.length; i += 4) {
            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];

            const dist = Math.sqrt((r - tr) ** 2 + (g - tg) ** 2 + (b - tb) ** 2);

            if (dist <= tolerance) {
                if (feather === 0 || tolerance === 0) {
                    data[i + 3] = 0;
                } else {
                    const alphaRatio = dist / tolerance;
                    data[i + 3] = Math.round(data[i + 3] * (alphaRatio ** 2));
                }
            }
        }

        ctx.putImageData(imgData, 0, 0);

        previewCanvas.toBlob(function(blob) {
            transparentBlob = blob;
        }, 'image/png');
    }

    bgDlBtn.addEventListener('click', function() {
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
