@extends('layouts.app', ['title' => 'PNG Rotator - Rotate & Flip PNG Images Online for Free', 'platforms' => $platforms])

@section('content')
<style>
    .pngRotWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngRotHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngRotBadge {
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
    .pngRotTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngRotSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngRotCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngRotDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngRotDropzone:hover, .pngRotDropzone.dragover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .pngRotDropIcon {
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
    .pngRotControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngQuickBtns {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }
    .pngQuickBtn {
        flex: 1;
        min-width: 130px;
        padding: 10px 14px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .pngQuickBtn:hover {
        border-color: #0284c7;
        background: #f0f9ff;
        color: #0284c7;
    }

    /* Angle Slider */
    .pngSliderRow {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 16px;
        align-items: center;
    }
    .pngAngleInput {
        width: 80px;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        text-align: center;
        font-weight: 800;
        font-size: 14px;
        color: #0284c7;
    }

    /* Canvas Preview Area */
    .pngRotPreviewSection {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .pngRotCanvasWrapper {
        min-height: 280px;
        max-height: 480px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 16px;
        margin-bottom: 12px;
    }
    .pngRotCanvasWrapper img {
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 4px;
    }
    .pngRotDimBar {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        padding: 0 4px;
    }

    /* Download Action */
    .pngRotActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngRotDlBtn {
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
    .pngRotDlBtn:hover {
        background: #0369a1;
    }

    .pngRotGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngRotGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngRotWrap">
    <div class="pngRotHeader">
        <div class="pngRotBadge"><i class="fas fa-rotate-right"></i> High-Precision Angle & Mirror Transforms</div>
        <h1 class="pngRotTitle">PNG Rotator</h1>
        <p class="pngRotSub">Rotate PNG images to 90°, 180°, 270°, or any custom angle with automatic bounding-box fitting and zero background quality loss.</p>
    </div>

    <div class="pngRotCard">
        <!-- Dropzone -->
        <div class="pngRotDropzone" id="pngRotDropzone">
            <input type="file" id="pngRotFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngRotDropIcon"><i class="fas fa-arrows-rotate"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG to Rotate</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Preserves transparent background & crisp edges</p>
        </div>

        <!-- Controls -->
        <div class="pngRotControls" id="pngRotControls">
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 10px;">Quick Rotation & Mirror Tools:</div>
            <div class="pngQuickBtns">
                <button type="button" class="pngQuickBtn" id="rotLeftBtn">
                    <i class="fas fa-rotate-left"></i> 90° Left
                </button>
                <button type="button" class="pngQuickBtn" id="rotRightBtn">
                    <i class="fas fa-rotate-right"></i> 90° Right
                </button>
                <button type="button" class="pngQuickBtn" id="rot180Btn">
                    <i class="fas fa-repeat"></i> 180° Flip
                </button>
                <button type="button" class="pngQuickBtn" id="flipHBtn">
                    <i class="fas fa-arrows-left-right"></i> Flip Horizontally
                </button>
                <button type="button" class="pngQuickBtn" id="flipVBtn">
                    <i class="fas fa-arrows-up-down"></i> Flip Vertically
                </button>
            </div>

            <!-- Custom Arbitrary Angle Slider -->
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 8px;">Custom Angle (0° to 360°):</div>
            <div class="pngSliderRow">
                <input type="range" id="angleRange" min="0" max="360" value="0" style="width: 100%; accent-color: #0284c7;">
                <input type="number" id="angleInput" class="pngAngleInput" min="0" max="360" value="0">
            </div>

            <div style="display: flex; justify-content: flex-end; margin-top: 14px;">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="resetRotBtn" style="border-radius: 8px; font-size: 12px; font-weight: 800;">
                    <i class="fas fa-rotate-left"></i> Reset Angle & Flips
                </button>
            </div>
        </div>

        <!-- Preview Canvas -->
        <div class="pngRotPreviewSection" id="pngRotPreviewSection">
            <div class="pngRotCanvasWrapper">
                <img id="rotatedPreview" src="" alt="Rotated PNG Preview">
            </div>
            <div class="pngRotDimBar">
                <span>Original: <span id="origDimSpan" style="color: #64748b;">0 x 0</span></span>
                <span style="color: #0284c7;">Rotated Bounding Box: <span id="newDimSpan">0 x 0</span></span>
            </div>
        </div>

        <!-- Action -->
        <div class="pngRotActionArea" id="pngRotActionArea">
            <button type="button" class="pngRotDlBtn" id="rotDlBtn">
                <i class="fas fa-download"></i> Download Rotated PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngRotGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-info" style="color: #0284c7;"></i> Rotation Capabilities</h4>
            <ul class="pngRotGuideList">
                <li><strong>Auto Bounding Box Expansion:</strong> When rotating by non-right angles, the canvas expands proportionally so no corners of your artwork are clipped.</li>
                <li><strong>Preserved Transparent Canvas:</strong> New corner areas introduced by rotation are rendered as transparent alpha pixels.</li>
            </ul>
        </div>

        <!-- Related PNG Tools -->
        <div style="margin-top: 32px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                <h3 style="margin: 0; font-size: 17px; font-weight: 700; color: #0f172a;">
                    <i class="fas fa-layer-group" style="color: #0284c7; margin-right: 6px;"></i> Related Free PNG Tools
                </h3>
                <a href="/png" style="font-size: 13px; font-weight: 600; color: #0284c7; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    View All PNG Tools <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                </a>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 12px;">
                <a href="/png-to-base64" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-code" style="color: #059669; margin-right: 6px;"></i> PNG to Base64</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Encode PNG images into Base64 strings and HTML Data URIs.</div>
                </a>
                <a href="/png-quality-optimizer" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-wand-magic-sparkles" style="color: #059669; margin-right: 6px;"></i> Quality Optimizer</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Enhance sharpness, adjust contrast and optimize clarity losslessly.</div>
                </a>
                <a href="/png-to-jpg" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-image" style="color: #6366f1; margin-right: 6px;"></i> PNG to JPG</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Convert PNG to high-speed JPG with customizable background colors.</div>
                </a>
                <a href="/png-to-webp" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-file-image" style="color: #8b5cf6; margin-right: 6px;"></i> PNG to WebP</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Convert PNG to next-gen WebP to shrink size and speed up page load.</div>
                </a>
                <a href="/compress-png" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-compress" style="color: #10b981; margin-right: 6px;"></i> PNG Compressor</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Compress PNG file sizes up to 80% with lossless client-side quantization.</div>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngRotDropzone');
    const fileInput = document.getElementById('pngRotFileInput');
    const controls = document.getElementById('pngRotControls');
    const previewSection = document.getElementById('pngRotPreviewSection');
    const actionArea = document.getElementById('pngRotActionArea');

    const rotLeftBtn = document.getElementById('rotLeftBtn');
    const rotRightBtn = document.getElementById('rotRightBtn');
    const rot180Btn = document.getElementById('rot180Btn');
    const flipHBtn = document.getElementById('flipHBtn');
    const flipVBtn = document.getElementById('flipVBtn');
    const resetRotBtn = document.getElementById('resetRotBtn');

    const angleRange = document.getElementById('angleRange');
    const angleInput = document.getElementById('angleInput');

    const rotatedPreview = document.getElementById('rotatedPreview');
    const origDimSpan = document.getElementById('origDimSpan');
    const newDimSpan = document.getElementById('newDimSpan');
    const rotDlBtn = document.getElementById('rotDlBtn');

    let originalFile = null;
    let originalImg = null;
    let currentAngle = 0;
    let flipH = false;
    let flipV = false;
    let rotatedBlob = null;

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
            alert('Please select an image file.');
            return;
        }

        originalFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            originalImg = new Image();
            originalImg.onload = function() {
                origDimSpan.textContent = `${originalImg.naturalWidth} x ${originalImg.naturalHeight} px`;

                controls.style.display = 'block';
                previewSection.style.display = 'block';
                actionArea.style.display = 'block';

                resetRotation();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function resetRotation() {
        currentAngle = 0;
        flipH = false;
        flipV = false;
        angleRange.value = 0;
        angleInput.value = 0;
        renderRotation();
    }

    rotLeftBtn.addEventListener('click', () => {
        currentAngle = (currentAngle - 90 + 360) % 360;
        syncInputs();
        renderRotation();
    });

    rotRightBtn.addEventListener('click', () => {
        currentAngle = (currentAngle + 90) % 360;
        syncInputs();
        renderRotation();
    });

    rot180Btn.addEventListener('click', () => {
        currentAngle = (currentAngle + 180) % 360;
        syncInputs();
        renderRotation();
    });

    flipHBtn.addEventListener('click', () => {
        flipH = !flipH;
        renderRotation();
    });

    flipVBtn.addEventListener('click', () => {
        flipV = !flipV;
        renderRotation();
    });

    resetRotBtn.addEventListener('click', resetRotation);

    angleRange.addEventListener('input', function() {
        currentAngle = parseInt(this.value) || 0;
        angleInput.value = currentAngle;
        renderRotation();
    });

    angleInput.addEventListener('input', function() {
        currentAngle = parseInt(this.value) || 0;
        angleRange.value = currentAngle;
        renderRotation();
    });

    function syncInputs() {
        angleRange.value = currentAngle;
        angleInput.value = currentAngle;
    }

    function renderRotation() {
        if (!originalImg) return;

        const rad = (currentAngle * Math.PI) / 180;
        const sin = Math.abs(Math.sin(rad));
        const cos = Math.abs(Math.cos(rad));

        const newW = Math.round(originalImg.naturalWidth * cos + originalImg.naturalHeight * sin);
        const newH = Math.round(originalImg.naturalWidth * sin + originalImg.naturalHeight * cos);

        newDimSpan.textContent = `${newW} x ${newH} px`;

        const canvas = document.createElement('canvas');
        canvas.width = newW;
        canvas.height = newH;
        const ctx = canvas.getContext('2d');

        ctx.translate(newW / 2, newH / 2);
        ctx.rotate(rad);
        ctx.scale(flipH ? -1 : 1, flipV ? -1 : 1);
        ctx.drawImage(originalImg, -originalImg.naturalWidth / 2, -originalImg.naturalHeight / 2);

        try {
            rotatedPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            rotatedBlob = blob;
            if (!rotatedPreview.src || rotatedPreview.src === window.location.href) {
                rotatedPreview.src = URL.createObjectURL(blob);
            }
        }, 'image/png');
    }

    rotDlBtn.addEventListener('click', function() {
        if (!rotatedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(rotatedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-rotated-${currentAngle}deg.png`;
        a.click();
    });
});
</script>
@endsection
