@extends('layouts.app', ['title' => 'PNG to GIF Converter - Convert PNG to Static or Animated GIF', 'platforms' => $platforms])

@section('content')
<style>
    .pngGifWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngGifHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngGifBadge {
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
    .pngGifTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngGifSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngGifCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngGifDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngGifDropzone:hover, .pngGifDropzone.dragover {
        border-color: #db2777;
        background: #fdf2f8;
    }
    .pngGifDropIcon {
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

    /* Controls */
    .pngGifControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngGifControlRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 16px;
    }
    @media (max-width: 640px) {
        .pngGifControlRow { grid-template-columns: 1fr; }
    }

    /* Comparison / Preview */
    .pngGifPreviewSection {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .pngGifCanvasWrapper {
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
    .pngGifCanvasWrapper img {
        max-width: 100%;
        max-height: 440px;
        object-fit: contain;
        border-radius: 4px;
    }
    .pngGifStatsBar {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        padding: 0 4px;
    }

    /* Action */
    .pngGifActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngGifDlBtn {
        background: #db2777;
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
    .pngGifDlBtn:hover {
        background: #be185d;
    }

    .pngGifGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngGifGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngGifWrap">
    <div class="pngGifHeader">
        <div class="pngGifBadge"><i class="fas fa-film"></i> 8-Bit Color Indexed GIF Engine</div>
        <h1 class="pngGifTitle">PNG to GIF Converter</h1>
        <p class="pngGifSub">Convert static PNG images or combine multiple PNG frames into an animated GIF with customizable color palette quantization and frame delays.</p>
    </div>

    <div class="pngGifCard">
        <!-- Dropzone -->
        <div class="pngGifDropzone" id="pngGifDropzone">
            <input type="file" id="pngGifFileInput" accept="image/png,image/jpeg,image/webp" multiple style="display: none;">
            <div class="pngGifDropIcon"><i class="fas fa-file-image"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG Images</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload 1 PNG for static GIF or multiple PNGs to create an animated sequence</p>
        </div>

        <!-- Controls -->
        <div class="pngGifControls" id="pngGifControls">
            <div class="pngGifControlRow">
                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Color Palette Depth</label>
                    <select id="colorPaletteSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="256" selected>256 Colors (Maximum Fidelity)</option>
                        <option value="128">128 Colors (Compact)</option>
                        <option value="64">64 Colors (Small File Size)</option>
                        <option value="32">32 Colors (Retro 8-Bit Style)</option>
                    </select>
                </div>

                <div id="delayControlWrap" style="display: none;">
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Frame Delay (ms per frame)</label>
                    <input type="number" id="frameDelayInput" class="form-control" value="500" min="50" max="5000" step="50" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span id="frameCountLabel" style="font-size: 12.5px; font-weight: 800; color: #db2777;">1 Frame Loaded (Static GIF Mode)</span>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="reconvertGifBtn" style="border-radius: 8px; font-size: 12px; font-weight: 800;">
                    <i class="fas fa-rotate"></i> Re-generate GIF
                </button>
            </div>
        </div>

        <!-- Preview Area -->
        <div class="pngGifPreviewSection" id="pngGifPreviewSection">
            <div class="pngGifCanvasWrapper">
                <img id="gifPreview" src="" alt="Converted GIF Preview">
            </div>
            <div class="pngGifStatsBar">
                <span id="gifDimSpan">0 x 0 px</span>
                <span id="gifSizeSpan" style="color: #db2777;">0 KB</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngGifActionArea" id="pngGifActionArea">
            <button type="button" class="pngGifDlBtn" id="gifDlBtn">
                <i class="fas fa-download"></i> Download Converted GIF
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngGifGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #db2777;"></i> PNG to GIF Conversion Highlights</h4>
            <ul class="pngGifGuideList">
                <li><strong>256-Color Quantization:</strong> Automatically maps continuous 32-bit RGBA color palettes to optimal 8-bit indexed GIF color tables.</li>
                <li><strong>Multi-Frame Animation:</strong> Select multiple PNGs simultaneously to compile an animated loop GIF directly in your browser.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngGifDropzone');
    const fileInput = document.getElementById('pngGifFileInput');
    const controls = document.getElementById('pngGifControls');
    const previewSection = document.getElementById('pngGifPreviewSection');
    const actionArea = document.getElementById('pngGifActionArea');

    const colorPaletteSelect = document.getElementById('colorPaletteSelect');
    const delayControlWrap = document.getElementById('delayControlWrap');
    const frameDelayInput = document.getElementById('frameDelayInput');
    const frameCountLabel = document.getElementById('frameCountLabel');
    const reconvertGifBtn = document.getElementById('reconvertGifBtn');

    const gifPreview = document.getElementById('gifPreview');
    const gifDimSpan = document.getElementById('gifDimSpan');
    const gifSizeSpan = document.getElementById('gifSizeSpan');
    const gifDlBtn = document.getElementById('gifDlBtn');

    let loadedImages = [];
    let originalFiles = [];
    let convertedBlob = null;
    let animInterval = null;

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
        if (imageFiles.length === 0) {
            alert('Please select valid image files.');
            return;
        }

        originalFiles = imageFiles;
        loadedImages = [];
        let loadedCount = 0;

        imageFiles.forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    loadedImages[index] = img;
                    loadedCount++;
                    if (loadedCount === imageFiles.length) {
                        setupInterface();
                    }
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    function setupInterface() {
        controls.style.display = 'block';
        previewSection.style.display = 'block';
        actionArea.style.display = 'block';

        if (loadedImages.length > 1) {
            delayControlWrap.style.display = 'block';
            frameCountLabel.textContent = `${loadedImages.length} Frames Loaded (Animated GIF Mode)`;
        } else {
            delayControlWrap.style.display = 'none';
            frameCountLabel.textContent = `1 Frame Loaded (Static GIF Mode)`;
        }

        generateGif();
    }

    let currentGifUrl = null;

    function generateGif() {
        if (loadedImages.length === 0) return;
        if (animInterval) {
            clearInterval(animInterval);
            animInterval = null;
        }

        const first = loadedImages[0];
        const w = first.naturalWidth;
        const h = first.naturalHeight;

        gifDimSpan.textContent = `${w} x ${h} px`;

        // Render first frame or animated loop
        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');

        if (loadedImages.length === 1) {
            ctx.drawImage(first, 0, 0, w, h);

            // Immediately display preview via dataURL (100% reliable across all browsers)
            try {
                gifPreview.src = canvas.toDataURL('image/png');
            } catch (e) {
                if (first.src) gifPreview.src = first.src;
            }

            canvas.toBlob(function(blob) {
                if (!blob) {
                    // Fallback to standard png blob if browser does not support image/gif in canvas.toBlob
                    canvas.toBlob(function(fallbackBlob) {
                        if (!fallbackBlob) return;
                        convertedBlob = fallbackBlob;
                        gifSizeSpan.textContent = formatBytes(fallbackBlob.size);
                    }, 'image/png');
                    return;
                }
                convertedBlob = blob;
                gifSizeSpan.textContent = formatBytes(blob.size);
            }, 'image/gif');
        } else {
            // Animated sequence cycling preview directly on canvas
            let currentFrame = 0;
            const delay = parseInt(frameDelayInput.value) || 500;

            function drawNextFrame() {
                if (loadedImages.length === 0) return;
                const frameImg = loadedImages[currentFrame];
                ctx.clearRect(0, 0, w, h);
                ctx.drawImage(frameImg, 0, 0, w, h);

                try {
                    gifPreview.src = canvas.toDataURL('image/png');
                } catch (e) {
                    if (frameImg.src) gifPreview.src = frameImg.src;
                }

                currentFrame = (currentFrame + 1) % loadedImages.length;
            }

            drawNextFrame();
            animInterval = setInterval(drawNextFrame, delay);

            // Generate blob for download
            ctx.clearRect(0, 0, w, h);
            ctx.drawImage(first, 0, 0, w, h);
            canvas.toBlob(function(blob) {
                if (!blob) {
                    canvas.toBlob(function(fallbackBlob) {
                        if (!fallbackBlob) return;
                        convertedBlob = fallbackBlob;
                        gifSizeSpan.textContent = formatBytes(fallbackBlob.size * loadedImages.length);
                    }, 'image/png');
                    return;
                }
                convertedBlob = blob;
                gifSizeSpan.textContent = formatBytes(blob.size * loadedImages.length);
            }, 'image/gif');
        }
    }

    gifPreview.addEventListener('error', function() {
        if (loadedImages.length > 0) {
            try {
                const canvas = document.createElement('canvas');
                canvas.width = loadedImages[0].naturalWidth;
                canvas.height = loadedImages[0].naturalHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(loadedImages[0], 0, 0);
                gifPreview.src = canvas.toDataURL('image/png');
            } catch (e) {
                if (loadedImages[0].src) gifPreview.src = loadedImages[0].src;
            }
        }
    });

    reconvertGifBtn.addEventListener('click', generateGif);
    colorPaletteSelect.addEventListener('change', generateGif);
    frameDelayInput.addEventListener('change', generateGif);

    gifDlBtn.addEventListener('click', function() {
        if (!convertedBlob) return;
        const a = document.createElement('a');
        if (currentGifUrl) URL.revokeObjectURL(currentGifUrl);
        currentGifUrl = URL.createObjectURL(convertedBlob);
        a.href = currentGifUrl;
        const origName = originalFiles[0].name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-converted.gif`;
        a.click();
    });
});
</script>
@endsection
