@extends('layouts.app', ['title' => 'PNG Grayscale Converter - Turn PNG Images to Black & White Online', 'platforms' => $platforms])

@section('content')
<style>
    .pngGrayWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngGrayHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngGrayBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(71, 85, 105, 0.15) 0%, rgba(51, 65, 85, 0.15) 100%);
        color: #334155;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngGrayTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngGraySub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngGrayCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngGrayDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngGrayDropzone:hover, .pngGrayDropzone.dragover {
        border-color: #475569;
        background: #f1f5f9;
    }
    .pngGrayDropIcon {
        width: 64px;
        height: 64px;
        background: #e2e8f0;
        color: #334155;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .pngGrayControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .methodGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 12px;
        margin-top: 10px;
    }
    .methodCard {
        background: #ffffff;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        cursor: pointer;
        transition: all 0.15s;
        text-align: left;
    }
    .methodCard:hover {
        border-color: #94a3b8;
    }
    .methodCard.active {
        border-color: #0f172a;
        background: #f8fafc;
    }
    .methodTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .methodSub {
        font-size: 11.5px;
        color: #64748b;
        line-height: 1.4;
    }

    /* Comparison Preview */
    .pngGrayPreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .grayPreviewGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    @media (max-width: 640px) {
        .grayPreviewGrid { grid-template-columns: 1fr; }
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
    .pngGrayActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngGrayDlBtn {
        background: #0f172a;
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
    .pngGrayDlBtn:hover {
        background: #1e293b;
    }

    .pngGrayGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngGrayGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngGrayWrap">
    <div class="pngGrayHeader">
        <div class="pngGrayBadge"><i class="fas fa-circle-half-stroke"></i> Luminance & Monochrome Processor</div>
        <h1 class="pngGrayTitle">PNG Grayscale Converter</h1>
        <p class="pngGraySub">Convert full-color PNG images to professional grayscale, monochrome, or sepia while preserving transparent backgrounds and sharp edge definition.</p>
    </div>

    <div class="pngGrayCard">
        <!-- Dropzone -->
        <div class="pngGrayDropzone" id="pngGrayDropzone">
            <input type="file" id="pngGrayFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngGrayDropIcon"><i class="fas fa-image"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side grayscale conversion</p>
        </div>

        <!-- Controls -->
        <div class="pngGrayControls" id="pngGrayControls">
            <label style="font-size: 13.5px; font-weight: 800; color: #0f172a; display: block; margin-bottom: 6px;">
                Select Grayscale Conversion Preset:
            </label>
            <div class="methodGrid">
                <div class="methodCard active" data-method="luminance">
                    <div class="methodTitle">ITU-R BT.709 Luminance</div>
                    <div class="methodSub">Standard human eye perceptual weighting (0.2126R + 0.7152G + 0.0722B)</div>
                </div>
                <div class="methodCard" data-method="average">
                    <div class="methodTitle">Average (Desaturation)</div>
                    <div class="methodSub">Even arithmetic average across RGB channels ((R+G+B)/3)</div>
                </div>
                <div class="methodCard" data-method="contrast">
                    <div class="methodTitle">High-Contrast Film Noir</div>
                    <div class="methodSub">Dramatic dark shadows and punchy highlight tones</div>
                </div>
                <div class="methodCard" data-method="sepia">
                    <div class="methodTitle">Vintage Sepia Tone</div>
                    <div class="methodSub">Warm antique monochrome amber finish</div>
                </div>
            </div>
        </div>

        <!-- Comparison Preview -->
        <div class="pngGrayPreviewSection" id="pngGrayPreviewSection">
            <div class="grayPreviewGrid">
                <div class="previewBoxCard">
                    <div class="previewImgContainer">
                        <img id="origImgPreview" src="" alt="Original PNG">
                    </div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;">Original PNG</div>
                    <div style="font-size: 12px; font-weight: 700; color: #64748b;" id="origMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>

                <div class="previewBoxCard" style="border-color: #cbd5e1; background: #f8fafc;">
                    <div class="previewImgContainer">
                        <img id="grayImgPreview" src="" alt="Grayscale PNG">
                    </div>
                    <div style="font-size: 13.5px; font-weight: 800; color: #0f172a;" id="grayTitleSpan">Grayscale PNG</div>
                    <div style="font-size: 12px; font-weight: 700; color: #64748b;" id="grayMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngGrayActionArea" id="pngGrayActionArea">
            <button type="button" class="pngGrayDlBtn" id="grayDlBtn">
                <i class="fas fa-download"></i> Download Grayscale PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngGrayGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-info" style="color: #0f172a;"></i> Why Convert PNG to Grayscale?</h4>
            <ul class="pngGrayGuideList">
                <li><strong>Human Perceptual Luminance:</strong> Using ITU-R BT.709 weights accounts for human visual sensitivity to green wavelengths, producing natural black-and-white photos.</li>
                <li><strong>Transparent Alpha Retention:</strong> Only color channels are converted to grayscale; alpha transparency values remain intact.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngGrayDropzone');
    const fileInput = document.getElementById('pngGrayFileInput');
    const controls = document.getElementById('pngGrayControls');
    const previewSection = document.getElementById('pngGrayPreviewSection');
    const actionArea = document.getElementById('pngGrayActionArea');

    const methodCards = document.querySelectorAll('.methodCard');
    const origImgPreview = document.getElementById('origImgPreview');
    const grayImgPreview = document.getElementById('grayImgPreview');
    const origMetaSpan = document.getElementById('origMetaSpan');
    const grayTitleSpan = document.getElementById('grayTitleSpan');
    const grayMetaSpan = document.getElementById('grayMetaSpan');
    const grayDlBtn = document.getElementById('grayDlBtn');

    let originalFile = null;
    let originalImg = null;
    let grayBlob = null;
    let activeMethod = 'luminance';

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

                convertToGrayscale();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    methodCards.forEach(card => {
        card.addEventListener('click', function() {
            methodCards.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            activeMethod = this.getAttribute('data-method');
            convertToGrayscale();
        });
    });

    function convertToGrayscale() {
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

        for (let i = 0; i < data.length; i += 4) {
            if (data[i + 3] === 0) continue; // Skip full transparency

            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];

            if (activeMethod === 'luminance') {
                const gray = Math.round(0.2126 * r + 0.7152 * g + 0.0722 * b);
                data[i] = gray;
                data[i + 1] = gray;
                data[i + 2] = gray;
            } else if (activeMethod === 'average') {
                const gray = Math.round((r + g + b) / 3);
                data[i] = gray;
                data[i + 1] = gray;
                data[i + 2] = gray;
            } else if (activeMethod === 'contrast') {
                let gray = (0.2126 * r + 0.7152 * g + 0.0722 * b) / 255;
                gray = Math.round(Math.min(255, Math.max(0, ((gray - 0.5) * 1.5 + 0.5) * 255)));
                data[i] = gray;
                data[i + 1] = gray;
                data[i + 2] = gray;
            } else if (activeMethod === 'sepia') {
                const tr = Math.min(255, Math.round(0.393 * r + 0.769 * g + 0.189 * b));
                const tg = Math.min(255, Math.round(0.349 * r + 0.686 * g + 0.168 * b));
                const tb = Math.min(255, Math.round(0.272 * r + 0.534 * g + 0.131 * b));
                data[i] = tr;
                data[i + 1] = tg;
                data[i + 2] = tb;
            }
        }

        ctx.putImageData(imgData, 0, 0);

        try {
            grayImgPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            grayBlob = blob;
            if (!grayImgPreview.src || grayImgPreview.src === window.location.href) {
                grayImgPreview.src = URL.createObjectURL(blob);
            }
            grayMetaSpan.textContent = `${w} \u00D7 ${h} px \u2022 ${formatBytes(blob.size)}`;
        }, 'image/png');
    }

    grayDlBtn.addEventListener('click', function() {
        if (!grayBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(grayBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-${activeMethod}.png`;
        a.click();
    });
});
</script>
@endsection
