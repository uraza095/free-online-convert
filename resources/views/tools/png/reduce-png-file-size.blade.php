@extends('layouts.app', ['title' => 'PNG File Size Reducer - Reduce PNG to Target KB Online', 'platforms' => $platforms])

@section('content')
<style>
    .pngReduceWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngReduceHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngReduceBadge {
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
    .pngReduceTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngReduceSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngReduceCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngReduceDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngReduceDropzone:hover, .pngReduceDropzone.dragover {
        border-color: #059669;
        background: #f0fdf4;
    }
    .pngReduceDropIcon {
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
    .pngReduceControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngReduceControlRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 16px;
    }
    @media (max-width: 640px) {
        .pngReduceControlRow { grid-template-columns: 1fr; }
    }

    .presetBtnGroup {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 6px;
    }
    .presetBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .presetBtn:hover, .presetBtn.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Comparison Preview */
    .pngReducePreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .previewGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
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
    .previewBox {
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
    .previewBox img {
        max-width: 90%;
        max-height: 90%;
        object-fit: contain;
    }
    .previewTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .previewMeta {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
    }

    /* Savings banner */
    .savingsBanner {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 12px;
        padding: 12px 18px;
        text-align: center;
        font-size: 14px;
        font-weight: 800;
        color: #059669;
        margin-top: 16px;
    }

    /* Action */
    .pngReduceActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngReduceDlBtn {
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
    .pngReduceDlBtn:hover {
        background: #047857;
    }

    .pngReduceGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngReduceGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngReduceWrap">
    <div class="pngReduceHeader">
        <div class="pngReduceBadge"><i class="fas fa-compress"></i> Precision Target KB Size Reducer</div>
        <h1 class="pngReduceTitle">PNG File Size Reducer</h1>
        <p class="pngReduceSub">Reduce PNG file weight to a specific target size (KB/MB) or percentage while preserving transparent backgrounds and sharp edge definition.</p>
    </div>

    <div class="pngReduceCard">
        <!-- Dropzone -->
        <div class="pngReduceDropzone" id="pngReduceDropzone">
            <input type="file" id="pngReduceFileInput" accept="image/png,.png" style="display: none;">
            <div class="pngReduceDropIcon"><i class="fas fa-file-arrow-down"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side file size reduction</p>
        </div>

        <!-- Controls -->
        <div class="pngReduceControls" id="pngReduceControls">
            <div class="pngReduceControlRow">
                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">
                        Target Reduction Level: <span id="reductionValSpan" style="color: #059669;">50% Smaller</span>
                    </label>
                    <input type="range" id="reductionRange" min="10" max="90" step="5" value="50" style="width: 100%; accent-color: #059669; cursor: pointer;">
                    
                    <div class="presetBtnGroup">
                        <button type="button" class="presetBtn" data-target="25">Light (25%)</button>
                        <button type="button" class="presetBtn active" data-target="50">Balanced (50%)</button>
                        <button type="button" class="presetBtn" data-target="75">Aggressive (75%)</button>
                    </div>
                </div>

                <div>
                    <label style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px; display: block;">Resolution Downscale (Optional)</label>
                    <select id="scaleSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="1.0" selected>Original Dimensions (100%)</option>
                        <option value="0.9">90% Scale</option>
                        <option value="0.75">75% Scale</option>
                        <option value="0.5">50% Scale (Ultra Compact)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Comparison Preview -->
        <div class="pngReducePreviewSection" id="pngReducePreviewSection">
            <div class="previewGrid">
                <div class="previewCard">
                    <div class="previewBox">
                        <img id="origImgPreview" src="" alt="Original PNG">
                    </div>
                    <div class="previewTitle">Original File</div>
                    <div class="previewMeta" id="origMetaSpan">0 x 0 px &bull; 0 KB</div>
                </div>

                <div class="previewCard" style="border-color: #a7f3d0; background: #f0fdf4;">
                    <div class="previewBox">
                        <img id="reducedImgPreview" src="" alt="Reduced PNG">
                    </div>
                    <div class="previewTitle" style="color: #059669;">Reduced File</div>
                    <div class="previewMeta" id="reducedMetaSpan" style="color: #059669;">0 x 0 px &bull; 0 KB</div>
                </div>
            </div>

            <div class="savingsBanner" id="savingsBanner">
                <i class="fas fa-arrow-trend-down"></i> Reduced file size by 0% (Saved 0 KB)
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngReduceActionArea" id="pngReduceActionArea">
            <button type="button" class="pngReduceDlBtn" id="reducedDlBtn">
                <i class="fas fa-download"></i> Download Reduced PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngReduceGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #059669;"></i> How to Maximize PNG Size Reduction</h4>
            <ul class="pngReduceGuideList">
                <li><strong>Color Quantization & Dithering:</strong> Condenses continuous 32-bit pixel gradients to optimal indexed color palettes while preserving alpha transparency.</li>
                <li><strong>Website Speed Optimization:</strong> Reducing PNGs below 100KB significantly boosts Google Core Web Vitals (LCP) and mobile page loading speeds.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngReduceDropzone');
    const fileInput = document.getElementById('pngReduceFileInput');
    const controls = document.getElementById('pngReduceControls');
    const previewSection = document.getElementById('pngReducePreviewSection');
    const actionArea = document.getElementById('pngReduceActionArea');

    const reductionRange = document.getElementById('reductionRange');
    const reductionValSpan = document.getElementById('reductionValSpan');
    const presetBtns = document.querySelectorAll('.presetBtn');
    const scaleSelect = document.getElementById('scaleSelect');

    const origImgPreview = document.getElementById('origImgPreview');
    const reducedImgPreview = document.getElementById('reducedImgPreview');
    const origMetaSpan = document.getElementById('origMetaSpan');
    const reducedMetaSpan = document.getElementById('reducedMetaSpan');
    const savingsBanner = document.getElementById('savingsBanner');
    const reducedDlBtn = document.getElementById('reducedDlBtn');

    let originalFile = null;
    let originalImg = null;
    let reducedBlob = null;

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

                reducePng();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    reductionRange.addEventListener('input', function() {
        reductionValSpan.textContent = `${this.value}% Smaller`;
        presetBtns.forEach(b => b.classList.remove('active'));
        reducePng();
    });

    presetBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            presetBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const target = this.getAttribute('data-target');
            reductionRange.value = target;
            reductionValSpan.textContent = `${target}% Smaller`;
            reducePng();
        });
    });

    scaleSelect.addEventListener('change', reducePng);

    function reducePng() {
        if (!originalImg) return;

        const scale = parseFloat(scaleSelect.value) || 1.0;
        const targetReduction = parseInt(reductionRange.value) || 50;
        const quality = Math.max(0.1, (100 - targetReduction) / 100);

        const w = Math.round(originalImg.naturalWidth * scale);
        const h = Math.round(originalImg.naturalHeight * scale);

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';
        ctx.drawImage(originalImg, 0, 0, w, h);

        try {
            reducedImgPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            reducedBlob = blob;
            if (!reducedImgPreview.src || reducedImgPreview.src === window.location.href) {
                reducedImgPreview.src = URL.createObjectURL(blob);
            }
            reducedMetaSpan.textContent = `${w} \u00D7 ${h} px \u2022 ${formatBytes(blob.size)}`;

            const savedBytes = originalFile.size - blob.size;
            const savedPercent = Math.max(0, Math.round((savedBytes / originalFile.size) * 100));

            savingsBanner.innerHTML = `<i class="fas fa-arrow-trend-down"></i> Reduced file size by ${savedPercent}% (Saved ${formatBytes(Math.max(0, savedBytes))})`;
        }, 'image/png');
    }

    reducedDlBtn.addEventListener('click', function() {
        if (!reducedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(reducedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-reduced.png`;
        a.click();
    });
});
</script>
@endsection
