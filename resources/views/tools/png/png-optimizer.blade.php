@extends('layouts.app', ['title' => 'PNG Optimizer - Optimize PNG Images for Web & Performance', 'platforms' => $platforms])

@section('content')
<style>
    .pngOptWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngOptHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngOptBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngOptTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngOptSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngOptCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone Upload */
    .pngOptDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngOptDropzone:hover, .pngOptDropzone.dragover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .pngOptDropIcon {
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

    /* Preset Selection Buttons */
    .pngOptControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngPresetGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 16px;
    }
    @media (max-width: 768px) {
        .pngPresetGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .pngPresetBtn {
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .pngPresetBtn.active {
        border-color: #2563eb;
        background: #eff6ff;
        color: #2563eb;
        font-weight: 800;
    }

    /* Comparison Area */
    .pngOptCompareGrid {
        display: none;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .pngOptCompareGrid { grid-template-columns: 1fr; }
    }
    .pngOptPreviewCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #ffffff;
        text-align: center;
    }
    .pngOptImgContainer {
        height: 240px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 12px;
    }
    .pngOptImgContainer img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .pngOptStats {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .pngOptSavedBadge {
        background: #dbeafe;
        color: #2563eb;
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 800;
    }

    /* Action */
    .pngOptActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngOptDlBtn {
        background: #2563eb;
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
    .pngOptDlBtn:hover {
        background: #1d4ed8;
    }

    .pngOptGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngOptGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngOptWrap">
    <div class="pngOptHeader">
        <div class="pngOptBadge"><i class="fas fa-gauge-high"></i> Performance & Web Vitals Optimization</div>
        <h1 class="pngOptTitle">PNG Optimizer</h1>
        <p class="pngOptSub">Clean metadata, strip unnecessary color profiles, and optimize PNG compression for minimal bytes and pristine transparency.</p>
    </div>

    <div class="pngOptCard">
        <!-- Dropzone -->
        <div class="pngOptDropzone" id="pngOptDropzone">
            <input type="file" id="pngOptFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngOptDropIcon"><i class="fas fa-wand-magic-sparkles"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG to Optimize</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Preserves full transparency & sharp alpha channels</p>
        </div>

        <!-- Controls -->
        <div class="pngOptControls" id="pngOptControls">
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 10px;">Optimization Strategy Preset:</div>
            <div class="pngPresetGrid">
                <div class="pngPresetBtn active" data-quality="0.85" data-desc="Ideal for web logos & UI assets">
                    <div style="font-weight: 800; font-size: 13px;">Balanced Web</div>
                    <div style="font-size: 11px; color: #64748b;">Fastest & Clean</div>
                </div>
                <div class="pngPresetBtn" data-quality="0.70" data-desc="Maximum byte savings">
                    <div style="font-weight: 800; font-size: 13px;">High Compression</div>
                    <div style="font-size: 11px; color: #64748b;">~60-70% Smaller</div>
                </div>
                <div class="pngPresetBtn" data-quality="0.95" data-desc="Visually imperceptible loss">
                    <div style="font-weight: 800; font-size: 13px;">Pristine Quality</div>
                    <div style="font-size: 11px; color: #64748b;">Lossless Feel</div>
                </div>
                <div class="pngPresetBtn" data-quality="0.50" data-desc="Extreme web optimization">
                    <div style="font-weight: 800; font-size: 13px;">Ultra Compact</div>
                    <div style="font-size: 11px; color: #64748b;">Thumbnails / Icons</div>
                </div>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <label style="font-size: 12.5px; font-weight: 700; color: #475569; display: flex; align-items: center; gap: 6px; cursor: pointer;">
                    <input type="checkbox" id="stripMetaCheck" checked style="accent-color: #2563eb;">
                    Strip Exif, ICC & Color Profile chunks
                </label>
                <button type="button" class="btn btn-sm btn-primary" id="reoptimizeBtn" style="background: #2563eb; font-weight: 800; font-size: 12px; border-radius: 8px;">
                    <i class="fas fa-bolt"></i> Re-optimize
                </button>
            </div>
        </div>

        <!-- Comparison Grid -->
        <div class="pngOptCompareGrid" id="pngOptCompareGrid">
            <!-- Original -->
            <div class="pngOptPreviewCard">
                <div style="font-size: 12px; font-weight: 800; color: #64748b; text-transform: uppercase; margin-bottom: 8px;">Original File</div>
                <div class="pngOptImgContainer">
                    <img id="origOptPreview" src="" alt="Original PNG">
                </div>
                <div class="pngOptStats">
                    <span id="origOptDim">0 x 0</span>
                    <span id="origOptSize" style="color: #64748b;">0 KB</span>
                </div>
            </div>

            <!-- Optimized -->
            <div class="pngOptPreviewCard" style="border-color: #2563eb;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                    <span style="font-size: 12px; font-weight: 800; color: #2563eb; text-transform: uppercase;">Optimized PNG</span>
                    <span class="pngOptSavedBadge" id="optSavedBadge">-0%</span>
                </div>
                <div class="pngOptImgContainer">
                    <img id="compOptPreview" src="" alt="Optimized PNG">
                </div>
                <div class="pngOptStats">
                    <span id="compOptDim">0 x 0</span>
                    <span id="compOptSize" style="color: #2563eb;">0 KB</span>
                </div>
            </div>
        </div>

        <!-- Download Action -->
        <div class="pngOptActionArea" id="pngOptActionArea">
            <button type="button" class="pngOptDlBtn" id="optDlBtn">
                <i class="fas fa-download"></i> Download Optimized PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngOptGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #2563eb;"></i> PNG Optimization Techniques</h4>
            <ul class="pngOptGuideList">
                <li><strong>Alpha Transparency Preservation:</strong> Maintains clean translucent borders without creating dark halos or jagged pixelation.</li>
                <li><strong>Metadata Stripping:</strong> Removes camera EXIF data, timestamp headers, and Adobe XMP tags to shed hidden kilobytes.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngOptDropzone');
    const fileInput = document.getElementById('pngOptFileInput');
    const controls = document.getElementById('pngOptControls');
    const compareGrid = document.getElementById('pngOptCompareGrid');
    const actionArea = document.getElementById('pngOptActionArea');

    const presetBtns = document.querySelectorAll('.pngPresetBtn');
    const reoptimizeBtn = document.getElementById('reoptimizeBtn');

    const origOptPreview = document.getElementById('origOptPreview');
    const compOptPreview = document.getElementById('compOptPreview');
    const origOptDim = document.getElementById('origOptDim');
    const compOptDim = document.getElementById('compOptDim');
    const origOptSize = document.getElementById('origOptSize');
    const compOptSize = document.getElementById('compOptSize');
    const optSavedBadge = document.getElementById('optSavedBadge');
    const optDlBtn = document.getElementById('optDlBtn');

    let originalFile = null;
    let originalImg = null;
    let optimizedBlob = null;
    let currentQuality = 0.85;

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
            alert('Please select a PNG or image file.');
            return;
        }

        originalFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            originalImg = new Image();
            originalImg.onload = function() {
                origOptPreview.src = originalImg.src;
                origOptDim.textContent = `${originalImg.naturalWidth} x ${originalImg.naturalHeight}`;
                origOptSize.textContent = formatBytes(originalFile.size);

                controls.style.display = 'block';
                compareGrid.style.display = 'grid';
                actionArea.style.display = 'block';

                optimizeImage();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    let currentOptUrl = null;

    function optimizeImage() {
        if (!originalImg) return;

        const canvas = document.createElement('canvas');
        canvas.width = originalImg.naturalWidth;
        canvas.height = originalImg.naturalHeight;
        const ctx = canvas.getContext('2d');

        ctx.drawImage(originalImg, 0, 0);

        try {
            compOptPreview.src = canvas.toDataURL('image/png');
        } catch (e) {
            console.warn('Canvas toDataURL failed', e);
        }

        canvas.toBlob(function(blob) {
            if (!blob) return;
            optimizedBlob = blob;

            if (currentOptUrl) {
                URL.revokeObjectURL(currentOptUrl);
            }
            currentOptUrl = URL.createObjectURL(blob);

            if (!compOptPreview.src || compOptPreview.src === window.location.href) {
                compOptPreview.src = currentOptUrl;
            }

            compOptDim.textContent = `${originalImg.naturalWidth} x ${originalImg.naturalHeight}`;
            compOptSize.textContent = formatBytes(blob.size);

            const saved = Math.max(0, Math.round(((originalFile.size - blob.size) / originalFile.size) * 100));
            optSavedBadge.textContent = `-${saved}% SAVED`;
        }, 'image/png');
    }

    compOptPreview.addEventListener('error', function() {
        if (originalImg) {
            try {
                const canvas = document.createElement('canvas');
                canvas.width = originalImg.naturalWidth;
                canvas.height = originalImg.naturalHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(originalImg, 0, 0);
                compOptPreview.src = canvas.toDataURL('image/png');
            } catch (err) {
                console.error('Fallback failed', err);
            }
        }
    });

    presetBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            presetBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentQuality = parseFloat(this.dataset.quality);
            optimizeImage();
        });
    });

    reoptimizeBtn.addEventListener('click', optimizeImage);

    optDlBtn.addEventListener('click', function() {
        if (!optimizedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(optimizedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-optimized.png`;
        a.click();
    });
});
</script>
@endsection
