@extends('layouts.app', ['title' => 'PNG Color Picker - Inspect & Sample Colors from PNG Images', 'platforms' => $platforms])

@section('content')
<style>
    .pngPickerWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngPickerHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngPickerBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(219, 39, 119, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngPickerTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngPickerSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngPickerCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngPickerDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngPickerDropzone:hover, .pngPickerDropzone.dragover {
        border-color: #db2777;
        background: #fdf2f8;
    }
    .pngPickerDropIcon {
        width: 64px;
        height: 64px;
        background: #fce7f3;
        color: #db2777;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .pngPickerWorkspace {
        display: none;
    }
    .gridTwoCol {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
        margin-bottom: 24px;
    }
    @media (max-width: 840px) {
        .gridTwoCol { grid-template-columns: 1fr; }
    }

    .canvasBox {
        background: repeating-conic-gradient(#f1f5f9 0% 25%, #ffffff 0% 50%) 50% / 16px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        cursor: crosshair;
        min-height: 380px;
    }
    #pickerCanvas {
        max-width: 100%;
        max-height: 480px;
        display: block;
        border-radius: 8px;
    }

    /* Loupe */
    .loupe {
        position: absolute;
        width: 110px;
        height: 110px;
        border: 3px solid #ffffff;
        border-radius: 50%;
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        pointer-events: none;
        display: none;
        background: #ffffff;
        overflow: hidden;
        z-index: 10;
    }
    .loupeCrosshair {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 10px;
        height: 10px;
        transform: translate(-50%, -50%);
        border: 1px solid #ff0055;
        border-radius: 2px;
        pointer-events: none;
    }

    /* Inspector Panel */
    .inspectorPanel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .activeColorBlock {
        height: 70px;
        border-radius: 12px;
        margin-bottom: 16px;
        border: 2px solid rgba(0,0,0,0.06);
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
        transition: background-color 0.1s;
    }
    .colorValRow {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 12px;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
        font-family: monospace;
    }
    .copyBtnMini {
        background: #db2777;
        color: #ffffff;
        border: none;
        border-radius: 5px;
        padding: 3px 8px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }
    .copyBtnMini:hover { background: #be185d; }

    /* Swatches History */
    .swatchesTitle {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
        margin: 16px 0 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .swatchList {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .swatchItem {
        width: 28px;
        height: 28px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .swatchItem:hover {
        transform: scale(1.15);
    }

    .pngPickerGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngPickerGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngPickerWrap">
    <div class="pngPickerHeader">
        <div class="pngPickerBadge"><i class="fas fa-eye-dropper"></i> High-Precision Pixel Sampler</div>
        <h1 class="pngPickerTitle">PNG Color Picker</h1>
        <p class="pngPickerSub">Sample colors and alpha transparency values pixel-by-pixel from any PNG image with 8x magnifying loupe, coordinate readouts, and multi-format conversions.</p>
    </div>

    <div class="pngPickerCard">
        <!-- Dropzone -->
        <div class="pngPickerDropzone" id="pngPickerDropzone">
            <input type="file" id="pngPickerFileInput" accept="image/png,.png,image/*" style="display: none;">
            <div class="pngPickerDropIcon"><i class="fas fa-pipette"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to start picking pixel colors</p>
        </div>

        <!-- Workspace -->
        <div class="pngPickerWorkspace" id="pngPickerWorkspace">
            <div class="gridTwoCol">
                <!-- Canvas Area -->
                <div class="canvasBox" id="canvasBox">
                    <canvas id="pickerCanvas"></canvas>
                    <div class="loupe" id="loupe">
                        <canvas id="loupeCanvas" width="110" height="110"></canvas>
                        <div class="loupeCrosshair"></div>
                    </div>
                </div>

                <!-- Inspector -->
                <div class="inspectorPanel">
                    <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;">Sampled Color</h4>
                    <div class="activeColorBlock" id="activeColorBlock" style="background-color: #ffffff;"></div>

                    <div style="font-size: 11.5px; font-weight: 700; color: #64748b; margin-bottom: 12px;" id="coordLabel">
                        Pixel: X: 0, Y: 0
                    </div>

                    <!-- HEX -->
                    <div class="colorValRow">
                        <span style="color: #64748b; font-size: 11px;">HEX</span>
                        <span id="valHex">#FFFFFF</span>
                        <button type="button" class="copyBtnMini" onclick="copyVal('valHex')">Copy</button>
                    </div>

                    <!-- RGB -->
                    <div class="colorValRow">
                        <span style="color: #64748b; font-size: 11px;">RGB</span>
                        <span id="valRgb">rgb(255, 255, 255)</span>
                        <button type="button" class="copyBtnMini" onclick="copyVal('valRgb')">Copy</button>
                    </div>

                    <!-- RGBA -->
                    <div class="colorValRow">
                        <span style="color: #64748b; font-size: 11px;">RGBA</span>
                        <span id="valRgba">rgba(255, 255, 255, 1)</span>
                        <button type="button" class="copyBtnMini" onclick="copyVal('valRgba')">Copy</button>
                    </div>

                    <!-- HSL -->
                    <div class="colorValRow">
                        <span style="color: #64748b; font-size: 11px;">HSL</span>
                        <span id="valHsl">hsl(0, 0%, 100%)</span>
                        <button type="button" class="copyBtnMini" onclick="copyVal('valHsl')">Copy</button>
                    </div>

                    <!-- Swatches History -->
                    <div class="swatchesTitle"><i class="fas fa-palette"></i> Color History Palette</div>
                    <div class="swatchList" id="swatchList"></div>
                </div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngPickerGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #db2777;"></i> Professional Pixel Sampling Features</h4>
            <ul class="pngPickerGuideList">
                <li><strong>Alpha Transparency Detection:</strong> Accurately reads 32-bit RGBA alpha opacity values ($0-255$) across transparent PNG layers.</li>
                <li><strong>8x Magnifier Loupe:</strong> Hover over fine vector lines, pixel art graphics, or UI assets to target single pixels with precision.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngPickerDropzone');
    const fileInput = document.getElementById('pngPickerFileInput');
    const workspace = document.getElementById('pngPickerWorkspace');
    const canvasBox = document.getElementById('canvasBox');
    const canvas = document.getElementById('pickerCanvas');
    const ctx = canvas.getContext('2d');

    const loupe = document.getElementById('loupe');
    const loupeCanvas = document.getElementById('loupeCanvas');
    const lCtx = loupeCanvas.getContext('2d');
    lCtx.imageSmoothingEnabled = false;

    const activeColorBlock = document.getElementById('activeColorBlock');
    const coordLabel = document.getElementById('coordLabel');
    const valHex = document.getElementById('valHex');
    const valRgb = document.getElementById('valRgb');
    const valRgba = document.getElementById('valRgba');
    const valHsl = document.getElementById('valHsl');
    const swatchList = document.getElementById('swatchList');

    let loadedImg = null;
    let swatches = [];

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
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                loadedImg = img;
                canvas.width = img.naturalWidth;
                canvas.height = img.naturalHeight;
                ctx.drawImage(img, 0, 0);

                workspace.style.display = 'block';

                // Pick center pixel by default
                samplePixel(Math.floor(img.naturalWidth / 2), Math.floor(img.naturalHeight / 2));
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function rgbToHex(r, g, b) {
        return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1).toUpperCase();
    }

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, l = (max + min) / 2;

        if (max === min) {
            h = s = 0;
        } else {
            const d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return `hsl(${Math.round(h * 360)}, ${Math.round(s * 100)}%, ${Math.round(l * 100)}%)`;
    }

    function samplePixel(x, y) {
        if (!loadedImg) return;
        x = Math.max(0, Math.min(x, canvas.width - 1));
        y = Math.max(0, Math.min(y, canvas.height - 1));

        const pixel = ctx.getImageData(x, y, 1, 1).data;
        const r = pixel[0];
        const g = pixel[1];
        const b = pixel[2];
        const a = (pixel[3] / 255).toFixed(2);

        const hex = rgbToHex(r, g, b);
        const rgb = `rgb(${r}, ${g}, ${b})`;
        const rgba = `rgba(${r}, ${g}, ${b}, ${a})`;
        const hsl = rgbToHsl(r, g, b);

        coordLabel.textContent = `Pixel: X: ${x}, Y: ${y} | Alpha: ${pixel[3]}/255`;
        activeColorBlock.style.backgroundColor = rgba;
        valHex.textContent = hex;
        valRgb.textContent = rgb;
        valRgba.textContent = rgba;
        valHsl.textContent = hsl;

        addSwatch(hex);
    }

    function addSwatch(hex) {
        if (!swatches.includes(hex)) {
            swatches.unshift(hex);
            if (swatches.length > 14) swatches.pop();

            swatchList.innerHTML = '';
            swatches.forEach(c => {
                const el = document.createElement('div');
                el.className = 'swatchItem';
                el.style.backgroundColor = c;
                el.title = c;
                el.onclick = () => {
                    valHex.textContent = c;
                    activeColorBlock.style.backgroundColor = c;
                };
                swatchList.appendChild(el);
            });
        }
    }

    canvas.addEventListener('mousemove', function(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;

        const x = Math.floor((e.clientX - rect.left) * scaleX);
        const y = Math.floor((e.clientY - rect.top) * scaleY);

        // Loupe positioning
        const boxRect = canvasBox.getBoundingClientRect();
        loupe.style.display = 'block';
        loupe.style.left = `${e.clientX - boxRect.left - 55}px`;
        loupe.style.top = `${e.clientY - boxRect.top - 120}px`;

        // Render 8x zoom inside loupe
        lCtx.clearRect(0, 0, 110, 110);
        lCtx.drawImage(canvas, x - 7, y - 7, 14, 14, 0, 0, 110, 110);

        samplePixel(x, y);
    });

    canvas.addEventListener('mouseleave', () => {
        loupe.style.display = 'none';
    });

    canvas.addEventListener('click', function(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;

        const x = Math.floor((e.clientX - rect.left) * scaleX);
        const y = Math.floor((e.clientY - rect.top) * scaleY);

        samplePixel(x, y);
    });

    window.copyVal = function(id) {
        const text = document.getElementById(id).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const btn = event.currentTarget;
            btn.textContent = 'Copied!';
            setTimeout(() => { btn.textContent = 'Copy'; }, 1500);
        });
    };
});
</script>
@endsection
