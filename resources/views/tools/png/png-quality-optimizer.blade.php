@extends('layouts.app', ['title' => 'PNG Quality Optimizer - Enhance Clarity & Optimize PNG Images', 'platforms' => $platforms])

@section('content')
<style>
    .pngQualWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngQualHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngQualBadge {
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
    .pngQualTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngQualSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngQualCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngQualDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngQualDropzone:hover, .pngQualDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngQualDropIcon {
        width: 64px;
        height: 64px;
        background: #d1fae5;
        color: #059669;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .pngQualControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngQualControlGrid {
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

    /* Comparison Preview */
    .pngQualPreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .qualPreviewGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 640px) {
        .qualPreviewGrid { grid-template-columns: 1fr; }
    }
    .qualCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .qualBox {
        height: 240px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 14px 14px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 12px;
    }
    .qualBox img {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    }
    .qualTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .qualMeta {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }

    /* Action Area */
    .pngQualActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngQualDlBtn {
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
    .pngQualDlBtn:hover {
        background: #047857;
    }

    .pngQualGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngQualGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngQualWrap">
    <div class="pngQualHeader">
        <div class="pngQualBadge"><i class="fas fa-wand-magic-sparkles"></i> Visual Fidelity & Clarity Engine</div>
        <h1 class="pngQualTitle">PNG Quality Optimizer</h1>
        <p class="pngQualSub">Enhance image sharpness, calibrate contrast, boost color vibrancy, and optimize compression parameters for crisp, high-clarity PNG graphics.</p>
    </div>

    <div class="pngQualCard">
        <!-- Dropzone -->
        <div class="pngQualDropzone" id="pngQualDropzone">
            <input type="file" id="pngQualFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngQualDropIcon"><i class="fas fa-sliders"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side visual quality enhancement</p>
        </div>

        <!-- Controls -->
        <div class="pngQualControls" id="pngQualControls">
            <div class="pngQualControlGrid">
                <div>
                    <div class="sliderLabel">
                        <span>Sharpness / Clarity</span>
                        <span id="sharpnessVal" style="color: #059669;">Normal</span>
                    </div>
                    <input type="range" id="sharpnessRange" min="0" max="100" value="0" style="width: 100%; accent-color: #059669; cursor: pointer;">
                </div>

                <div>
                    <div class="sliderLabel">
                        <span>Contrast Calibration</span>
                        <span id="contrastVal" style="color: #059669;">100%</span>
                    </div>
                    <input type="range" id="contrastRange" min="80" max="150" value="105" style="width: 100%; accent-color: #059669; cursor: pointer;">
                </div>

                <div>
                    <div class="sliderLabel">
                        <span>Color Vibrance / Saturation</span>
                        <span id="saturateVal" style="color: #059669;">100%</span>
                    </div>
                    <input type="range" id="saturateRange" min="80" max="160" value="105" style="width: 100%; accent-color: #059669; cursor: pointer;">
                </div>

                <div>
                    <div class="sliderLabel">
                        <span>Brightness Tuning</span>
                        <span id="brightnessVal" style="color: #059669;">100%</span>
                    </div>
                    <input type="range" id="brightnessRange" min="80" max="130" value="100" style="width: 100%; accent-color: #059669; cursor: pointer;">
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end;">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="resetSlidersBtn" style="border-radius: 8px; font-size: 12px; font-weight: 700;">
                    <i class="fas fa-rotate-left"></i> Reset Enhancements
                </button>
            </div>
        </div>

        <!-- Comparison Preview -->
        <div class="pngQualPreviewSection" id="pngQualPreviewSection">
            <div class="qualPreviewGrid">
                <div class="qualCard">
                    <div class="qualBox">
                        <img id="origImgPreview" src="" alt="Original PNG">
                    </div>
                    <div class="qualTitle">Original Image</div>
                    <div class="qualMeta" id="origMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>

                <div class="qualCard" style="border-color: #a7f3d0; background: #f0fdf4;">
                    <div class="qualBox">
                        <img id="optImgPreview" src="" alt="Optimized PNG">
                    </div>
                    <div class="qualTitle" style="color: #059669;">Quality-Optimized Image</div>
                    <div class="qualMeta" id="optMetaSpan" style="color: #059669;">0 x 0 px &bull; 0 KB</div>
                </div>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngQualActionArea" id="pngQualActionArea">
            <button type="button" class="pngQualDlBtn" id="optDlBtn">
                <i class="fas fa-download"></i> Download Optimized PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngQualGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-wand-magic" style="color: #059669;"></i> Precision Quality Optimizations</h4>
            <ul class="pngQualGuideList">
                <li><strong>Edge Definition & Convolution Sharpening:</strong> Enhances high-frequency spatial details and UI borders to counteract fuzzy downscaling.</li>
                <li><strong>Gamma & Color Balancing:</strong> Calibrates dynamic range, lifting dull tones and saturated graphics with transparent background safety.</li>
            </ul>
        </div>

        <!-- Related PNG Tools -->
        <div style="margin-top: 32px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                <h3 style="margin: 0; font-size: 17px; font-weight: 700; color: #0f172a;">
                    <i class="fas fa-layer-group" style="color: #059669; margin-right: 6px;"></i> Related Free PNG Tools
                </h3>
                <a href="/png" style="font-size: 13px; font-weight: 600; color: #059669; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    View All PNG Tools <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                </a>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 12px;">
                <a href="/png-to-base64" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-code" style="color: #059669; margin-right: 6px;"></i> PNG to Base64</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Encode PNG images into Base64 strings and HTML Data URIs.</div>
                </a>
                <a href="/png-rotator" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-rotate" style="color: #0284c7; margin-right: 6px;"></i> PNG Rotator</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Rotate PNGs by 90°, 180°, 270° or custom angles with alpha transparency.</div>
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
    const dropzone = document.getElementById('pngQualDropzone');
    const fileInput = document.getElementById('pngQualFileInput');
    const controls = document.getElementById('pngQualControls');
    const previewSection = document.getElementById('pngQualPreviewSection');
    const actionArea = document.getElementById('pngQualActionArea');

    const sharpnessRange = document.getElementById('sharpnessRange');
    const contrastRange = document.getElementById('contrastRange');
    const saturateRange = document.getElementById('saturateRange');
    const brightnessRange = document.getElementById('brightnessRange');

    const sharpnessVal = document.getElementById('sharpnessVal');
    const contrastVal = document.getElementById('contrastVal');
    const saturateVal = document.getElementById('saturateVal');
    const brightnessVal = document.getElementById('brightnessVal');
    const resetSlidersBtn = document.getElementById('resetSlidersBtn');

    const origImgPreview = document.getElementById('origImgPreview');
    const optImgPreview = document.getElementById('optImgPreview');
    const origMetaSpan = document.getElementById('origMetaSpan');
    const optMetaSpan = document.getElementById('optMetaSpan');
    const optDlBtn = document.getElementById('optDlBtn');

    let originalFile = null;
    let originalImg = null;
    let optimizedBlob = null;

    function formatBytes(bytes, decimals = 1) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }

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
                origImgPreview.src = e.target.result;
                origMetaSpan.textContent = `${originalImg.naturalWidth} \u00D7 ${originalImg.naturalHeight} px \u2022 ${formatBytes(file.size)}`;

                controls.style.display = 'block';
                previewSection.style.display = 'block';
                actionArea.style.display = 'block';

                applyQualityOptimizations();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    [sharpnessRange, contrastRange, saturateRange, brightnessRange].forEach(slider => {
        slider.addEventListener('input', () => {
            sharpnessVal.textContent = sharpnessRange.value > 0 ? `+${sharpnessRange.value}%` : 'Normal';
            contrastVal.textContent = `${contrastRange.value}%`;
            saturateVal.textContent = `${saturateRange.value}%`;
            brightnessVal.textContent = `${brightnessRange.value}%`;
            applyQualityOptimizations();
        });
    });

    resetSlidersBtn.addEventListener('click', () => {
        sharpnessRange.value = 0;
        contrastRange.value = 100;
        saturateRange.value = 100;
        brightnessRange.value = 100;
        sharpnessVal.textContent = 'Normal';
        contrastVal.textContent = '100%';
        saturateVal.textContent = '100%';
        brightnessVal.textContent = '100%';
        applyQualityOptimizations();
    });

    function applyQualityOptimizations() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');

        const contrast = contrastRange.value;
        const saturate = saturateRange.value;
        const brightness = brightnessRange.value;

        ctx.filter = `contrast(${contrast}%) saturate(${saturate}%) brightness(${brightness}%)`;
        ctx.drawImage(originalImg, 0, 0, w, h);

        // Optional unsharp mask convolution if sharpness > 0
        const sharp = parseInt(sharpnessRange.value);
        if (sharp > 0) {
            const imgData = ctx.getImageData(0, 0, w, h);
            const data = imgData.data;
            const factor = sharp / 100;

            // 3x3 Laplacian unsharp kernel
            const buff = new Uint8ClampedArray(data);
            for (let y = 1; y < h - 1; y++) {
                for (let x = 1; x < w - 1; x++) {
                    const idx = (y * w + x) * 4;
                    for (let c = 0; c < 3; c++) {
                        const val = buff[idx + c];
                        const laplacian = 5 * val
                            - buff[((y - 1) * w + x) * 4 + c]
                            - buff[((y + 1) * w + x) * 4 + c]
                            - buff[(y * w + (x - 1)) * 4 + c]
                            - buff[(y * w + (x + 1)) * 4 + c];

                        data[idx + c] = Math.min(255, Math.max(0, val + (laplacian - val) * factor));
                    }
                }
            }
            ctx.putImageData(imgData, 0, 0);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            optimizedBlob = blob;
            optImgPreview.src = URL.createObjectURL(blob);
            optMetaSpan.textContent = `${w} \u00D7 ${h} px \u2022 ${formatBytes(blob.size)}`;
        }, 'image/png');
    }

    optDlBtn.addEventListener('click', function() {
        if (!optimizedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(optimizedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-quality-optimized.png`;
        a.click();
    });
});
</script>
@endsection
