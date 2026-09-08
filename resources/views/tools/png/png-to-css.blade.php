@extends('layouts.app', ['title' => 'PNG to CSS Converter - Convert PNG to CSS Pixel Art & Data URIs', 'platforms' => $platforms])

@section('content')
<style>
    .pngCssWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngCssHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngCssBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngCssTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngCssSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngCssCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngCssDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngCssDropzone:hover, .pngCssDropzone.dragover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .pngCssDropIcon {
        width: 64px;
        height: 64px;
        background: #dbeafe;
        color: #2563eb;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .pngCssWorkspace {
        display: none;
    }
    .gridTwoCol {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media (max-width: 768px) {
        .gridTwoCol { grid-template-columns: 1fr; }
    }

    /* Preview box */
    .previewBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 240px;
        position: relative;
    }
    .cssTargetElement {
        display: inline-block;
        transition: transform 0.2s;
    }

    /* Code Box */
    .codeContainer {
        position: relative;
        background: #0f172a;
        border-radius: 14px;
        padding: 16px;
        color: #f8fafc;
        font-family: monospace;
        font-size: 12.5px;
        line-height: 1.5;
        max-height: 320px;
        overflow-y: auto;
    }
    .copyCodeBtn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #2563eb;
        color: #ffffff;
        border: none;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .copyCodeBtn:hover { background: #1d4ed8; }

    .pngCssGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngCssGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngCssWrap">
    <div class="pngCssHeader">
        <div class="pngCssBadge"><i class="fab fa-css3-alt"></i> Pure CSS Sprite & Code Generator</div>
        <h1 class="pngCssTitle">PNG to CSS Converter</h1>
        <p class="pngCssSub">Convert PNG images and pixel art into pure CSS box-shadow animations, inline background Base64 Data URIs, or CSS pseudo-element icons with 1-click code copying.</p>
    </div>

    <div class="pngCssCard">
        <!-- Dropzone -->
        <div class="pngCssDropzone" id="pngCssDropzone">
            <input type="file" id="pngCssFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngCssDropIcon"><i class="fab fa-css3-alt"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image or pixel icon to convert into CSS</p>
        </div>

        <!-- Workspace -->
        <div class="pngCssWorkspace" id="pngCssWorkspace">
            <!-- Format selector -->
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; margin-bottom: 20px;">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
                    <div>
                        <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">CSS Output Format</label>
                        <select id="cssModeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                            <option value="box-shadow" selected>Pure CSS box-shadow (Single Div Pixel Art)</option>
                            <option value="data-uri">CSS background: url(data:image/png;base64...)</option>
                            <option value="pseudo-icon">CSS ::before Icon Class</option>
                        </select>
                    </div>

                    <div id="pixelSizeGroup">
                        <label style="font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Pixel Box Size: <span id="pixelSizeVal" style="color: #2563eb;">4px</span></label>
                        <input type="range" id="pixelSizeRange" min="1" max="16" value="4" style="width: 100%; accent-color: #2563eb; cursor: pointer;">
                    </div>
                </div>
            </div>

            <!-- Preview & Code -->
            <div class="gridTwoCol">
                <div>
                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 10px;">Live CSS Render</h4>
                    <div class="previewBox">
                        <div id="cssRenderContainer">
                            <div id="cssTargetElement" class="cssTargetElement"></div>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 10px;">Generated CSS Code</h4>
                    <div class="codeContainer">
                        <button type="button" class="copyCodeBtn" id="copyCodeBtn"><i class="fas fa-copy"></i> Copy CSS</button>
                        <pre id="cssCodeOutput" style="margin: 0; white-space: pre-wrap; word-break: break-all;"></pre>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pngCssGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #2563eb;"></i> PNG to CSS Use Cases</h4>
            <ul class="pngCssGuideList">
                <li><strong>Pure CSS Pixel Art:</strong> Render 8-bit characters, logos, and retro icons with zero external HTTP requests using a single <code>&lt;div&gt;</code> and <code>box-shadow</code> matrices.</li>
                <li><strong>Self-Contained Data URIs:</strong> Embed PNG icons directly into standalone CSS stylesheets for ultra-fast instant rendering without separate asset downloads.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngCssDropzone');
    const fileInput = document.getElementById('pngCssFileInput');
    const workspace = document.getElementById('pngCssWorkspace');

    const cssModeSelect = document.getElementById('cssModeSelect');
    const pixelSizeGroup = document.getElementById('pixelSizeGroup');
    const pixelSizeRange = document.getElementById('pixelSizeRange');
    const pixelSizeVal = document.getElementById('pixelSizeVal');

    const cssTargetElement = document.getElementById('cssTargetElement');
    const cssCodeOutput = document.getElementById('cssCodeOutput');
    const copyCodeBtn = document.getElementById('copyCodeBtn');

    let currentImg = null;
    let currentDataUrl = '';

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
            currentDataUrl = e.target.result;
            const img = new Image();
            img.onload = function() {
                currentImg = img;
                workspace.style.display = 'block';
                generateCss();
            };
            img.src = currentDataUrl;
        };
        reader.readAsDataURL(file);
    }

    cssModeSelect.addEventListener('change', function() {
        pixelSizeGroup.style.display = this.value === 'box-shadow' ? 'block' : 'none';
        generateCss();
    });

    pixelSizeRange.addEventListener('input', function() {
        pixelSizeVal.textContent = `${this.value}px`;
        generateCss();
    });

    function generateCss() {
        if (!currentImg) return;

        const mode = cssModeSelect.value;
        const pixelSize = parseInt(pixelSizeRange.value) || 4;

        if (mode === 'box-shadow') {
            // Downscale to max 64x64 for performance if large
            const maxDimension = 64;
            let sampleW = currentImg.naturalWidth;
            let sampleH = currentImg.naturalHeight;

            if (sampleW > maxDimension || sampleH > maxDimension) {
                const scale = Math.min(maxDimension / sampleW, maxDimension / sampleH);
                sampleW = Math.max(1, Math.round(sampleW * scale));
                sampleH = Math.max(1, Math.round(sampleH * scale));
            }

            const canvas = document.createElement('canvas');
            canvas.width = sampleW;
            canvas.height = sampleH;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(currentImg, 0, 0, sampleW, sampleH);

            const imgData = ctx.getImageData(0, 0, sampleW, sampleH).data;
            const shadows = [];

            for (let y = 0; y < sampleH; y++) {
                for (let x = 0; x < sampleW; x++) {
                    const idx = (y * sampleW + x) * 4;
                    const r = imgData[idx];
                    const g = imgData[idx + 1];
                    const b = imgData[idx + 2];
                    const a = imgData[idx + 3] / 255;

                    if (a > 0.05) {
                        const px = (x + 1) * pixelSize;
                        const py = (y + 1) * pixelSize;
                        const colorStr = a === 1 ? `rgb(${r},${g},${b})` : `rgba(${r},${g},${b},${a.toFixed(2)})`;
                        shadows.push(`${px}px ${py}px 0 0 ${colorStr}`);
                    }
                }
            }

            const shadowCss = shadows.join(',\n    ');
            const totalW = sampleW * pixelSize;
            const totalH = sampleH * pixelSize;

            const fullCss = `.pixel-art {\n  width: ${pixelSize}px;\n  height: ${pixelSize}px;\n  box-shadow:\n    ${shadowCss};\n  margin-bottom: ${totalH}px;\n  margin-right: ${totalW}px;\n}`;

            cssCodeOutput.textContent = fullCss;

            // Apply to live target
            cssTargetElement.style = '';
            cssTargetElement.style.width = `${pixelSize}px`;
            cssTargetElement.style.height = `${pixelSize}px`;
            cssTargetElement.style.boxShadow = shadows.join(', ');
            cssTargetElement.style.backgroundImage = 'none';

        } else if (mode === 'data-uri') {
            const w = currentImg.naturalWidth;
            const h = currentImg.naturalHeight;
            const fullCss = `.png-icon {\n  display: inline-block;\n  width: ${w}px;\n  height: ${h}px;\n  background-image: url("${currentDataUrl}");\n  background-size: contain;\n  background-repeat: no-repeat;\n  background-position: center;\n}`;

            cssCodeOutput.textContent = fullCss;

            cssTargetElement.style = '';
            cssTargetElement.style.display = 'inline-block';
            cssTargetElement.style.width = `${Math.min(w, 200)}px`;
            cssTargetElement.style.height = `${Math.min(h, 200)}px`;
            cssTargetElement.style.backgroundImage = `url("${currentDataUrl}")`;
            cssTargetElement.style.backgroundSize = 'contain';
            cssTargetElement.style.backgroundRepeat = 'no-repeat';
            cssTargetElement.style.backgroundPosition = 'center';

        } else if (mode === 'pseudo-icon') {
            const w = currentImg.naturalWidth;
            const h = currentImg.naturalHeight;
            const fullCss = `.icon-button::before {\n  content: "";\n  display: inline-block;\n  vertical-align: middle;\n  width: ${Math.min(w, 24)}px;\n  height: ${Math.min(h, 24)}px;\n  margin-right: 8px;\n  background-image: url("${currentDataUrl}");\n  background-size: contain;\n  background-repeat: no-repeat;\n}`;

            cssCodeOutput.textContent = fullCss;

            cssTargetElement.style = '';
            cssTargetElement.style.display = 'inline-block';
            cssTargetElement.style.width = `${Math.min(w, 64)}px`;
            cssTargetElement.style.height = `${Math.min(h, 64)}px`;
            cssTargetElement.style.backgroundImage = `url("${currentDataUrl}")`;
            cssTargetElement.style.backgroundSize = 'contain';
            cssTargetElement.style.backgroundRepeat = 'no-repeat';
            cssTargetElement.style.backgroundPosition = 'center';
        }
    }

    copyCodeBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(cssCodeOutput.textContent).then(() => {
            copyCodeBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyCodeBtn.innerHTML = '<i class="fas fa-copy"></i> Copy CSS';
            }, 2000);
        });
    });
});
</script>
@endsection
