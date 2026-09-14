@extends('layouts.app', ['title' => 'PNG to RGBA Converter - Convert PNG to 32-bit RGBA with Alpha Channel', 'platforms' => $platforms])

@section('content')
<style>
    .pngRgbaWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngRgbaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngRgbaBadge {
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
    .pngRgbaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngRgbaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngRgbaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngRgbaDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngRgbaDropzone:hover, .pngRgbaDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngRgbaDropIcon {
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
    .pngRgbaControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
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
    .pngRgbaPreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .previewGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media (max-width: 640px) {
        .previewGrid { grid-template-columns: 1fr; }
    }
    .previewCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .previewImgBox {
        height: 220px;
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
    .previewImgBox img {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    }

    /* Action Area */
    .pngRgbaActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngRgbaDlBtn {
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
    .pngRgbaDlBtn:hover {
        background: #047857;
    }

    .pngRgbaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngRgbaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngRgbaWrap">
    <div class="pngRgbaHeader">
        <div class="pngRgbaBadge"><i class="fas fa-layer-group"></i> 32-Bit RGBA Alpha Compositor</div>
        <h1 class="pngRgbaTitle">PNG to RGBA Converter</h1>
        <p class="pngRgbaSub">Convert any image into a true 32-bit RGBA PNG with an active 8-bit Alpha transparency channel, customizable overall opacity, and color chroma keying.</p>
    </div>

    <div class="pngRgbaCard">
        <!-- Dropzone -->
        <div class="pngRgbaDropzone" id="pngRgbaDropzone">
            <input type="file" id="pngRgbaFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngRgbaDropIcon"><i class="fas fa-cubes"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop Image File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side 32-bit RGBA conversion with alpha channel injection</p>
        </div>

        <!-- Controls -->
        <div class="pngRgbaControls" id="pngRgbaControls">
            <div class="controlGrid">
                <div>
                    <div class="sliderLabel">
                        <span>Overall Alpha Opacity</span>
                        <span id="opacityVal" style="color: #059669;">100%</span>
                    </div>
                    <input type="range" id="opacityRange" min="0" max="100" value="100" style="width: 100%; accent-color: #059669; cursor: pointer;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Chroma Color Keying (Make Color Transparent)</label>
                    <select id="chromaSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="none" selected>None (Retain All RGB Tones)</option>
                        <option value="white">Key Out Pure White (#FFFFFF)</option>
                        <option value="black">Key Out Pure Black (#000000)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Comparison Preview -->
        <div class="pngRgbaPreviewSection" id="pngRgbaPreviewSection">
            <div class="previewGrid">
                <div class="previewCard">
                    <div class="previewImgBox">
                        <img id="origImgPreview" src="" alt="Original PNG">
                    </div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">Input Source</div>
                    <div style="font-size: 12px; font-weight: 700; color: #64748b;" id="origMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>

                <div class="previewCard" style="border-color: #a7f3d0; background: #f0fdf4;">
                    <div class="previewImgBox">
                        <img id="rgbaImgPreview" src="" alt="Converted 32-bit RGBA PNG">
                    </div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #059669;">Converted 32-bit RGBA PNG</div>
                    <div style="font-size: 12px; font-weight: 700; color: #059669;" id="rgbaMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngRgbaActionArea" id="pngRgbaActionArea">
            <button type="button" class="pngRgbaDlBtn" id="rgbaDlBtn">
                <i class="fas fa-download"></i> Download 32-bit RGBA PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngRgbaGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> What is a 32-bit RGBA PNG?</h4>
            <ul class="pngRgbaGuideList">
                <li><strong>Full Color + Alpha Channels:</strong> Allocates 8 bits each for Red, Green, Blue, and Alpha (transparency), permitting 16,777,216 distinct color combinations with 256 levels of translucent opacity.</li>
                <li><strong>Web & UI Standard:</strong> The preferred format for WebGL textures, CSS overlays, game sprites, and transparent logos.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngRgbaDropzone');
    const fileInput = document.getElementById('pngRgbaFileInput');
    const controls = document.getElementById('pngRgbaControls');
    const previewSection = document.getElementById('pngRgbaPreviewSection');
    const actionArea = document.getElementById('pngRgbaActionArea');

    const opacityRange = document.getElementById('opacityRange');
    const opacityVal = document.getElementById('opacityVal');
    const chromaSelect = document.getElementById('chromaSelect');

    const origImgPreview = document.getElementById('origImgPreview');
    const rgbaImgPreview = document.getElementById('rgbaImgPreview');
    const origMetaSpan = document.getElementById('origMetaSpan');
    const rgbaMetaSpan = document.getElementById('rgbaMetaSpan');
    const rgbaDlBtn = document.getElementById('rgbaDlBtn');

    let originalFile = null;
    let originalImg = null;
    let rgbaBlob = null;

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

                convertToRgba();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    opacityRange.addEventListener('input', function() {
        opacityVal.textContent = `${this.value}%`;
        convertToRgba();
    });

    chromaSelect.addEventListener('change', convertToRgba);

    function convertToRgba() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(originalImg, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h);
        const data = imgData.data;

        const opacityMultiplier = parseInt(opacityRange.value) / 100;
        const chroma = chromaSelect.value;

        for (let i = 0; i < data.length; i += 4) {
            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];

            if (chroma === 'white' && r > 240 && g > 240 && b > 240) {
                data[i + 3] = 0;
            } else if (chroma === 'black' && r < 15 && g < 15 && b < 15) {
                data[i + 3] = 0;
            } else {
                data[i + 3] = Math.round(data[i + 3] * opacityMultiplier);
            }
        }

        ctx.putImageData(imgData, 0, 0);

        try {
            rgbaImgPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            rgbaBlob = blob;
            if (!rgbaImgPreview.src || rgbaImgPreview.src === window.location.href) {
                rgbaImgPreview.src = URL.createObjectURL(blob);
            }
            rgbaMetaSpan.textContent = `${w} \u00D7 ${h} px \u2022 ${formatBytes(blob.size)}`;
        }, 'image/png');
    }

    rgbaDlBtn.addEventListener('click', function() {
        if (!rgbaBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(rgbaBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-rgba32.png`;
        a.click();
    });
});
</script>
@endsection
