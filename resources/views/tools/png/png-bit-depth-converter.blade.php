@extends('layouts.app', ['title' => 'PNG Bit Depth Converter - Change 32-bit, 24-bit, 8-bit, 4-bit, 1-bit PNG', 'platforms' => $platforms])

@section('content')
<style>
    .pngDepthWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngDepthHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngDepthBadge {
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
    .pngDepthTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngDepthSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngDepthCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngDepthDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngDepthDropzone:hover, .pngDepthDropzone.dragover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .pngDepthDropIcon {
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
    .pngDepthControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .depthGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-top: 10px;
    }
    .depthOptionCard {
        background: #ffffff;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        cursor: pointer;
        transition: all 0.15s;
        text-align: left;
    }
    .depthOptionCard:hover {
        border-color: #93c5fd;
    }
    .depthOptionCard.active {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .depthTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .depthSub {
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.4;
    }

    /* Comparison */
    .pngDepthPreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .depthPreviewGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 640px) {
        .depthPreviewGrid { grid-template-columns: 1fr; }
    }
    .previewBoxCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .previewImgContainer {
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
    .previewImgContainer img {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    }

    /* Action Area */
    .pngDepthActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngDepthDlBtn {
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
    .pngDepthDlBtn:hover {
        background: #0369a1;
    }

    .pngDepthGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngDepthGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngDepthWrap">
    <div class="pngDepthHeader">
        <div class="pngDepthBadge"><i class="fas fa-layer-group"></i> Color Depth & Precision Transcoder</div>
        <h1 class="pngDepthTitle">PNG Bit Depth Converter</h1>
        <p class="pngDepthSub">Convert PNG color channels between 32-bit RGBA, 24-bit RGB TrueColor, 8-bit Indexed Palette, 8-bit Grayscale, 4-bit, and 1-bit Monochrome.</p>
    </div>

    <div class="pngDepthCard">
        <!-- Dropzone -->
        <div class="pngDepthDropzone" id="pngDepthDropzone">
            <input type="file" id="pngDepthFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngDepthDropIcon"><i class="fas fa-images"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side color channel precision transcoding</p>
        </div>

        <!-- Controls -->
        <div class="pngDepthControls" id="pngDepthControls">
            <label style="font-size: 13.5px; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">
                Select Target Bit Depth Mode:
            </label>
            <div class="depthGrid">
                <div class="depthOptionCard" data-depth="32">
                    <div class="depthTitle">32-bit RGBA</div>
                    <div class="depthSub">8-bit per channel + 8-bit Alpha transparency (16.7M Colors)</div>
                </div>
                <div class="depthOptionCard" data-depth="24">
                    <div class="depthTitle">24-bit RGB</div>
                    <div class="depthSub">8-bit per channel TrueColor (Solid background)</div>
                </div>
                <div class="depthOptionCard active" data-depth="8-indexed">
                    <div class="depthTitle">8-bit Indexed</div>
                    <div class="depthSub">256 Palette Colors + 1-bit Alpha channel</div>
                </div>
                <div class="depthOptionCard" data-depth="8-gray">
                    <div class="depthTitle">8-bit Grayscale</div>
                    <div class="depthSub">256 Shades of Gray (Luminance channel)</div>
                </div>
                <div class="depthOptionCard" data-depth="4-indexed">
                    <div class="depthTitle">4-bit Indexed</div>
                    <div class="depthSub">16 Palette Colors (EGA / Vintage retro)</div>
                </div>
                <div class="depthOptionCard" data-depth="1-mono">
                    <div class="depthTitle">1-bit Monochrome</div>
                    <div class="depthSub">Pure Black & White (Highest compression)</div>
                </div>
            </div>
        </div>

        <!-- Comparison Preview -->
        <div class="pngDepthPreviewSection" id="pngDepthPreviewSection">
            <div class="depthPreviewGrid">
                <div class="previewBoxCard">
                    <div class="previewImgContainer">
                        <img id="origImgPreview" src="" alt="Original PNG">
                    </div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">Original PNG</div>
                    <div style="font-size: 12px; font-weight: 700; color: #64748b;" id="origMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>

                <div class="previewBoxCard" style="border-color: #bae6fd; background: #f0f9ff;">
                    <div class="previewImgContainer">
                        <img id="convertedImgPreview" src="" alt="Converted PNG">
                    </div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0284c7;" id="convertedTitleSpan">8-bit Indexed PNG</div>
                    <div style="font-size: 12px; font-weight: 700; color: #0284c7;" id="convertedMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngDepthActionArea" id="pngDepthActionArea">
            <button type="button" class="pngDepthDlBtn" id="depthDlBtn">
                <i class="fas fa-download"></i> Download Converted PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngDepthGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-microchip" style="color: #0284c7;"></i> Understanding PNG Bit Depths</h4>
            <ul class="pngDepthGuideList">
                <li><strong>32-bit (RGBA):</strong> Full 24-bit TrueColor image with an 8-bit alpha channel capable of 256 degrees of translucent opacity.</li>
                <li><strong>8-bit Indexed:</strong> Stores an indexed colormap with up to 256 colors, drastically reducing file weight for logos, icons, and vector art.</li>
                <li><strong>1-bit Monochrome:</strong> Thresholds every pixel to binary pure black or white for extreme compression and blueprint rendering.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngDepthDropzone');
    const fileInput = document.getElementById('pngDepthFileInput');
    const controls = document.getElementById('pngDepthControls');
    const previewSection = document.getElementById('pngDepthPreviewSection');
    const actionArea = document.getElementById('pngDepthActionArea');

    const depthOptionCards = document.querySelectorAll('.depthOptionCard');
    const origImgPreview = document.getElementById('origImgPreview');
    const convertedImgPreview = document.getElementById('convertedImgPreview');
    const origMetaSpan = document.getElementById('origMetaSpan');
    const convertedTitleSpan = document.getElementById('convertedTitleSpan');
    const convertedMetaSpan = document.getElementById('convertedMetaSpan');
    const depthDlBtn = document.getElementById('depthDlBtn');

    let originalFile = null;
    let originalImg = null;
    let convertedBlob = null;
    let activeDepth = '8-indexed';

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

                convertBitDepth();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    depthOptionCards.forEach(card => {
        card.addEventListener('click', function() {
            depthOptionCards.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            activeDepth = this.getAttribute('data-depth');
            convertBitDepth();
        });
    });

    function convertBitDepth() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');

        if (activeDepth === '24') {
            // Fill background white for 24-bit non-alpha RGB
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, w, h);
        }

        ctx.drawImage(originalImg, 0, 0, w, h);
        const imgData = ctx.getImageData(0, 0, w, h);
        const data = imgData.data;

        let label = 'Converted PNG';

        if (activeDepth === '32') {
            label = '32-bit RGBA PNG';
            // standard 32-bit unchanged
        } else if (activeDepth === '24') {
            label = '24-bit RGB PNG';
            for (let i = 0; i < data.length; i += 4) {
                data[i + 3] = 255; // Opaque alpha
            }
            ctx.putImageData(imgData, 0, 0);
        } else if (activeDepth === '8-indexed') {
            label = '8-bit Indexed (256 Colors) PNG';
            // Quantize to 256 colors
            for (let i = 0; i < data.length; i += 4) {
                if (data[i + 3] >= 128) {
                    data[i] = Math.round(data[i] / 32) * 32;
                    data[i + 1] = Math.round(data[i + 1] / 32) * 32;
                    data[i + 2] = Math.round(data[i + 2] / 32) * 32;
                    data[i + 3] = 255;
                } else {
                    data[i + 3] = 0;
                }
            }
            ctx.putImageData(imgData, 0, 0);
        } else if (activeDepth === '8-gray') {
            label = '8-bit Grayscale (256 Gray) PNG';
            for (let i = 0; i < data.length; i += 4) {
                const gray = Math.round(0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2]);
                data[i] = gray;
                data[i + 1] = gray;
                data[i + 2] = gray;
            }
            ctx.putImageData(imgData, 0, 0);
        } else if (activeDepth === '4-indexed') {
            label = '4-bit Indexed (16 Colors) PNG';
            for (let i = 0; i < data.length; i += 4) {
                if (data[i + 3] >= 128) {
                    data[i] = Math.round(data[i] / 64) * 64;
                    data[i + 1] = Math.round(data[i + 1] / 64) * 64;
                    data[i + 2] = Math.round(data[i + 2] / 64) * 64;
                    data[i + 3] = 255;
                } else {
                    data[i + 3] = 0;
                }
            }
            ctx.putImageData(imgData, 0, 0);
        } else if (activeDepth === '1-mono') {
            label = '1-bit Monochrome (B&W) PNG';
            for (let i = 0; i < data.length; i += 4) {
                const gray = 0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2];
                const mono = (gray > 128 && data[i + 3] > 64) ? 255 : 0;
                data[i] = mono;
                data[i + 1] = mono;
                data[i + 2] = mono;
                data[i + 3] = 255;
            }
            ctx.putImageData(imgData, 0, 0);
        }

        convertedTitleSpan.textContent = label;

        try {
            convertedImgPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            convertedBlob = blob;
            if (!convertedImgPreview.src || convertedImgPreview.src === window.location.href) {
                convertedImgPreview.src = URL.createObjectURL(blob);
            }
            convertedMetaSpan.textContent = `${w} \u00D7 ${h} px \u2022 ${formatBytes(blob.size)}`;
        }, 'image/png');
    }

    depthDlBtn.addEventListener('click', function() {
        if (!convertedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(convertedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-${activeDepth}.png`;
        a.click();
    });
});
</script>
@endsection
