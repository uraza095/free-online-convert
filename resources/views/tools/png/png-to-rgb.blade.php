@extends('layouts.app', ['title' => 'PNG to RGB Converter - Convert 32-bit RGBA PNG to 24-bit RGB Online', 'platforms' => $platforms])

@section('content')
<style>
    .pngRgbWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngRgbHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngRgbBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngRgbTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngRgbSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngRgbCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngRgbDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngRgbDropzone:hover, .pngRgbDropzone.dragover {
        border-color: #dc2626;
        background: #fef2f2;
    }
    .pngRgbDropIcon {
        width: 64px;
        height: 64px;
        background: #fee2e2;
        color: #dc2626;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .pngRgbControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 640px) {
        .controlRow { grid-template-columns: 1fr; }
    }

    /* Comparison */
    .pngRgbPreviewSection {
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

    /* Channel distribution metrics */
    .channelStatsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    .channelStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
    }
    .channelVal {
        font-size: 16px;
        font-weight: 800;
    }

    /* Action Area */
    .pngRgbActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngRgbDlBtn {
        background: #dc2626;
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
    .pngRgbDlBtn:hover {
        background: #b91c1c;
    }

    .pngRgbGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngRgbGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngRgbWrap">
    <div class="pngRgbHeader">
        <div class="pngRgbBadge"><i class="fas fa-cubes"></i> 24-Bit TrueColor RGB Channel Extractor</div>
        <h1 class="pngRgbTitle">PNG to RGB Converter</h1>
        <p class="pngRgbSub">Convert 32-bit RGBA PNG files with transparency into opaque 24-bit TrueColor RGB images with custom background matte fills and channel extraction.</p>
    </div>

    <div class="pngRgbCard">
        <!-- Dropzone -->
        <div class="pngRgbDropzone" id="pngRgbDropzone">
            <input type="file" id="pngRgbFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngRgbDropIcon"><i class="fas fa-palette"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side 24-bit RGB channel transcoding</p>
        </div>

        <!-- Controls -->
        <div class="pngRgbControls" id="pngRgbControls">
            <div class="controlRow">
                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Matte Background Color for Transparent Pixels</label>
                    <select id="bgMatteSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="#ffffff" selected>Pure White (#FFFFFF)</option>
                        <option value="#000000">Pure Black (#000000)</option>
                        <option value="#f8fafc">Light Gray (#F8FAFC)</option>
                        <option value="custom">Custom Hex Fill</option>
                    </select>
                </div>

                <div id="customColorBox" style="display: none;">
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Custom Matte Color</label>
                    <input type="color" id="customColorInput" value="#ffffff" style="width: 100%; height: 38px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                </div>
            </div>
        </div>

        <!-- Comparison Preview -->
        <div class="pngRgbPreviewSection" id="pngRgbPreviewSection">
            <div class="previewGrid">
                <div class="previewCard">
                    <div class="previewImgBox">
                        <img id="origImgPreview" src="" alt="Original PNG">
                    </div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">Original 32-bit RGBA</div>
                    <div style="font-size: 12px; font-weight: 700; color: #64748b;" id="origMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>

                <div class="previewCard" style="border-color: #fca5a5; background: #fef2f2;">
                    <div class="previewImgBox" style="background: #ffffff;">
                        <img id="rgbImgPreview" src="" alt="Converted RGB PNG">
                    </div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #dc2626;">Converted 24-bit RGB</div>
                    <div style="font-size: 12px; font-weight: 700; color: #dc2626;" id="rgbMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>
            </div>

            <!-- Average Channel Intensity Breakdown -->
            <div class="channelStatsGrid">
                <div class="channelStatCard" style="border-color: #fee2e2;">
                    <div style="font-size: 11.5px; font-weight: 700; color: #ef4444; text-transform: uppercase;">Average Red Channel</div>
                    <div class="channelVal" id="redChanVal" style="color: #dc2626;">0 / 255</div>
                </div>
                <div class="channelStatCard" style="border-color: #dcfce7;">
                    <div style="font-size: 11.5px; font-weight: 700; color: #22c55e; text-transform: uppercase;">Average Green Channel</div>
                    <div class="channelVal" id="greenChanVal" style="color: #16a34a;">0 / 255</div>
                </div>
                <div class="channelStatCard" style="border-color: #dbeafe;">
                    <div style="font-size: 11.5px; font-weight: 700; color: #3b82f6; text-transform: uppercase;">Average Blue Channel</div>
                    <div class="channelVal" id="blueChanVal" style="color: #2563eb;">0 / 255</div>
                </div>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngRgbActionArea" id="pngRgbActionArea">
            <button type="button" class="pngRgbDlBtn" id="rgbDlBtn">
                <i class="fas fa-download"></i> Download 24-bit RGB PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngRgbGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-info" style="color: #dc2626;"></i> Difference Between 32-bit RGBA and 24-bit RGB</h4>
            <ul class="pngRgbGuideList">
                <li><strong>RGBA vs RGB:</strong> 32-bit RGBA contains 4 bytes per pixel (Red, Green, Blue, Alpha). Converting to 24-bit RGB removes the alpha channel, flattening transparent areas onto an opaque background matte.</li>
                <li><strong>Compatibility:</strong> Pure 24-bit RGB is standard for machine learning input arrays (TensorFlow, PyTorch), print workflows, and non-alpha rendering engines.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngRgbDropzone');
    const fileInput = document.getElementById('pngRgbFileInput');
    const controls = document.getElementById('pngRgbControls');
    const previewSection = document.getElementById('pngRgbPreviewSection');
    const actionArea = document.getElementById('pngRgbActionArea');

    const bgMatteSelect = document.getElementById('bgMatteSelect');
    const customColorBox = document.getElementById('customColorBox');
    const customColorInput = document.getElementById('customColorInput');

    const origImgPreview = document.getElementById('origImgPreview');
    const rgbImgPreview = document.getElementById('rgbImgPreview');
    const origMetaSpan = document.getElementById('origMetaSpan');
    const rgbMetaSpan = document.getElementById('rgbMetaSpan');
    const redChanVal = document.getElementById('redChanVal');
    const greenChanVal = document.getElementById('greenChanVal');
    const blueChanVal = document.getElementById('blueChanVal');
    const rgbDlBtn = document.getElementById('rgbDlBtn');

    let originalFile = null;
    let originalImg = null;
    let rgbBlob = null;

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

                convertToRgb();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    bgMatteSelect.addEventListener('change', function() {
        customColorBox.style.display = this.value === 'custom' ? 'block' : 'none';
        convertToRgb();
    });

    customColorInput.addEventListener('input', convertToRgb);

    function convertToRgb() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');

        const matteColor = bgMatteSelect.value === 'custom' ? customColorInput.value : bgMatteSelect.value;
        ctx.fillStyle = matteColor;
        ctx.fillRect(0, 0, w, h);

        ctx.drawImage(originalImg, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h);
        const data = imgData.data;

        let totalR = 0, totalG = 0, totalB = 0;
        const totalPixels = w * h;

        for (let i = 0; i < data.length; i += 4) {
            data[i + 3] = 255; // Enforce opaque alpha for 24-bit RGB
            totalR += data[i];
            totalG += data[i + 1];
            totalB += data[i + 2];
        }

        ctx.putImageData(imgData, 0, 0);

        redChanVal.textContent = `${Math.round(totalR / totalPixels)} / 255`;
        greenChanVal.textContent = `${Math.round(totalG / totalPixels)} / 255`;
        blueChanVal.textContent = `${Math.round(totalB / totalPixels)} / 255`;

        try {
            rgbImgPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            rgbBlob = blob;
            if (!rgbImgPreview.src || rgbImgPreview.src === window.location.href) {
                rgbImgPreview.src = URL.createObjectURL(blob);
            }
            rgbMetaSpan.textContent = `${w} \u00D7 ${h} px \u2022 ${formatBytes(blob.size)}`;
        }, 'image/png');
    }

    rgbDlBtn.addEventListener('click', function() {
        if (!rgbBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(rgbBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-rgb24.png`;
        a.click();
    });
});
</script>
@endsection
