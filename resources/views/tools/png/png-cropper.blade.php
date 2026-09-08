@extends('layouts.app', ['title' => 'PNG Cropper - Crop PNG Images Online for Free', 'platforms' => $platforms])

@section('content')
<style>
    .pngCropWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngCropHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngCropBadge {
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
    .pngCropTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngCropSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngCropCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngCropDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngCropDropzone:hover, .pngCropDropzone.dragover {
        border-color: #dc2626;
        background: #fef2f2;
    }
    .pngCropDropIcon {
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
    .pngCropControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pngRatioGrid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 16px;
    }
    .pngRatioBtn {
        padding: 8px 16px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .pngRatioBtn.active {
        border-color: #dc2626;
        background: #fef2f2;
        color: #dc2626;
        font-weight: 800;
    }

    /* Interactive Canvas Workspace */
    .pngWorkspace {
        display: none;
        position: relative;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        margin-bottom: 24px;
        text-align: center;
        user-select: none;
    }
    .pngStage {
        position: relative;
        display: inline-block;
        margin: 0 auto;
        vertical-align: middle;
    }
    .pngStage img {
        display: block;
        max-width: 100%;
        max-height: 480px;
        user-select: none;
        pointer-events: none;
    }

    /* Crop Box Overlay */
    .cropBox {
        position: absolute;
        top: 20px;
        left: 20px;
        width: 200px;
        height: 200px;
        border: 2px solid #dc2626;
        box-shadow: 0 0 0 9999px rgba(15, 23, 42, 0.55);
        cursor: move;
        touch-action: none;
    }
    .cropBox.circleMode {
        border-radius: 50%;
    }
    .cropHandle {
        position: absolute;
        width: 12px;
        height: 12px;
        background: #ffffff;
        border: 2px solid #dc2626;
        border-radius: 2px;
    }
    .handle-nw { top: -6px; left: -6px; cursor: nwse-resize; }
    .handle-ne { top: -6px; right: -6px; cursor: nesw-resize; }
    .handle-se { bottom: -6px; right: -6px; cursor: nwse-resize; }
    .handle-sw { bottom: -6px; left: -6px; cursor: nesw-resize; }

    /* Result Preview */
    .pngCropPreviewArea {
        display: none;
        margin-bottom: 24px;
        text-align: center;
    }
    .pngCropThumb {
        max-height: 200px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
        padding: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    /* Actions */
    .pngCropActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngCropDlBtn {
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
    .pngCropDlBtn:hover {
        background: #b91c1c;
    }

    .pngCropGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngCropGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngCropWrap">
    <div class="pngCropHeader">
        <div class="pngCropBadge"><i class="fas fa-crop-simple"></i> Pixel-Precise Visual Cropping</div>
        <h1 class="pngCropTitle">PNG Cropper</h1>
        <p class="pngCropSub">Crop transparent PNGs with interactive draggable handles, custom aspect ratios (Square, 16:9, Circle/Avatar), and lossless alpha channel preservation.</p>
    </div>

    <div class="pngCropCard">
        <!-- Dropzone -->
        <div class="pngCropDropzone" id="pngCropDropzone">
            <input type="file" id="pngCropFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngCropDropIcon"><i class="fas fa-crop"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG to Crop</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Preserves high quality transparency & sharpness</p>
        </div>

        <!-- Controls -->
        <div class="pngCropControls" id="pngCropControls">
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 8px;">Aspect Ratio Preset:</div>
            <div class="pngRatioGrid">
                <button type="button" class="pngRatioBtn active" data-ratio="free">Free Crop</button>
                <button type="button" class="pngRatioBtn" data-ratio="1">1:1 Square</button>
                <button type="button" class="pngRatioBtn" data-ratio="1.7778">16:9 Landscape</button>
                <button type="button" class="pngRatioBtn" data-ratio="0.5625">9:16 Portrait / Story</button>
                <button type="button" class="pngRatioBtn" data-ratio="1.3333">4:3 Standard</button>
                <button type="button" class="pngRatioBtn" data-ratio="circle">Circle / Avatar</button>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; font-weight: 800; color: #475569;">
                <span>Crop Dimensions: <strong id="cropDimLabel" style="color: #dc2626;">0 x 0 px</strong></span>
                <button type="button" class="btn btn-sm btn-outline-danger" id="resetCropBtn" style="border-radius: 8px; font-size: 12px; font-weight: 800;">
                    <i class="fas fa-rotate-left"></i> Reset Selection
                </button>
            </div>
        </div>

        <!-- Workspace -->
        <div class="pngWorkspace" id="pngWorkspace">
            <div class="pngStage" id="pngStage">
                <img id="sourceImg" src="" alt="Source PNG">
                <div class="cropBox" id="cropBox">
                    <div class="cropHandle handle-nw" data-handle="nw"></div>
                    <div class="cropHandle handle-ne" data-handle="ne"></div>
                    <div class="cropHandle handle-se" data-handle="se"></div>
                    <div class="cropHandle handle-sw" data-handle="sw"></div>
                </div>
            </div>
        </div>

        <!-- Result Preview -->
        <div class="pngCropPreviewArea" id="pngCropPreviewArea">
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 8px;">Cropped Output:</div>
            <img id="croppedThumb" class="pngCropThumb" src="" alt="Cropped Preview">
        </div>

        <!-- Actions -->
        <div class="pngCropActionArea" id="pngCropActionArea">
            <button type="button" class="pngCropDlBtn" id="cropDlBtn">
                <i class="fas fa-download"></i> Download Cropped PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngCropGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-question" style="color: #dc2626;"></i> Cropping Features</h4>
            <ul class="pngCropGuideList">
                <li><strong>Transparent Alpha Isolation:</strong> Crops exact pixel bounds without converting transparent areas to white or black.</li>
                <li><strong>Circle Avatar Mode:</strong> Seamlessly exports round avatars with transparent rounded outer corners.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngCropDropzone');
    const fileInput = document.getElementById('pngCropFileInput');
    const controls = document.getElementById('pngCropControls');
    const workspace = document.getElementById('pngWorkspace');
    const previewArea = document.getElementById('pngCropPreviewArea');
    const actionArea = document.getElementById('pngCropActionArea');

    const sourceImg = document.getElementById('sourceImg');
    const cropBox = document.getElementById('cropBox');
    const cropDimLabel = document.getElementById('cropDimLabel');
    const croppedThumb = document.getElementById('croppedThumb');
    const cropDlBtn = document.getElementById('cropDlBtn');
    const resetCropBtn = document.getElementById('resetCropBtn');
    const ratioBtns = document.querySelectorAll('.pngRatioBtn');

    let originalFile = null;
    let selectedRatio = 'free';
    let isDragging = false;
    let activeHandle = null;
    let startX, startY, startLeft, startTop, startW, startH;
    let croppedBlob = null;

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
            sourceImg.onload = function() {
                controls.style.display = 'block';
                workspace.style.display = 'block';
                previewArea.style.display = 'block';
                actionArea.style.display = 'block';

                resetCropBox();
            };
            sourceImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function resetCropBox() {
        const stageW = sourceImg.clientWidth;
        const stageH = sourceImg.clientHeight;
        const initSize = Math.min(stageW, stageH) * 0.7;

        cropBox.style.left = `${(stageW - initSize) / 2}px`;
        cropBox.style.top = `${(stageH - initSize) / 2}px`;
        cropBox.style.width = `${initSize}px`;
        cropBox.style.height = `${initSize}px`;

        updateCroppedOutput();
    }

    ratioBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            ratioBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            selectedRatio = this.dataset.ratio;

            if (selectedRatio === 'circle') {
                cropBox.classList.add('circleMode');
            } else {
                cropBox.classList.remove('circleMode');
            }

            if (selectedRatio !== 'free' && selectedRatio !== 'circle') {
                const ratioNum = parseFloat(selectedRatio);
                const curW = cropBox.clientWidth;
                cropBox.style.height = `${Math.round(curW / ratioNum)}px`;
            }

            updateCroppedOutput();
        });
    });

    // Drag Crop Box
    cropBox.addEventListener('pointerdown', function(e) {
        if (e.target.classList.contains('cropHandle')) return;
        isDragging = true;
        startX = e.clientX;
        startY = e.clientY;
        startLeft = cropBox.offsetLeft;
        startTop = cropBox.offsetTop;
        cropBox.setPointerCapture(e.pointerId);
    });

    // Resize Handles
    document.querySelectorAll('.cropHandle').forEach(handle => {
        handle.addEventListener('pointerdown', function(e) {
            e.stopPropagation();
            activeHandle = this.dataset.handle;
            startX = e.clientX;
            startY = e.clientY;
            startLeft = cropBox.offsetLeft;
            startTop = cropBox.offsetTop;
            startW = cropBox.clientWidth;
            startH = cropBox.clientHeight;
            this.setPointerCapture(e.pointerId);
        });
    });

    window.addEventListener('pointermove', function(e) {
        if (isDragging) {
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            const maxL = sourceImg.clientWidth - cropBox.clientWidth;
            const maxT = sourceImg.clientHeight - cropBox.clientHeight;

            cropBox.style.left = `${Math.max(0, Math.min(maxL, startLeft + dx))}px`;
            cropBox.style.top = `${Math.max(0, Math.min(maxT, startTop + dy))}px`;
            updateCroppedOutput();
        } else if (activeHandle) {
            const dx = e.clientX - startX;
            const dy = e.clientY - startY;
            let newW = startW;
            let newH = startH;
            let newL = startLeft;
            let newT = startTop;

            if (activeHandle === 'se') {
                newW = Math.max(30, startW + dx);
                newH = (selectedRatio !== 'free' && selectedRatio !== 'circle') ? newW / parseFloat(selectedRatio) : Math.max(30, startH + dy);
                if (selectedRatio === 'circle') newH = newW;
            } else if (activeHandle === 'sw') {
                newW = Math.max(30, startW - dx);
                newL = startLeft + (startW - newW);
                newH = (selectedRatio !== 'free' && selectedRatio !== 'circle') ? newW / parseFloat(selectedRatio) : Math.max(30, startH + dy);
                if (selectedRatio === 'circle') newH = newW;
            }

            cropBox.style.width = `${newW}px`;
            cropBox.style.height = `${newH}px`;
            cropBox.style.left = `${newL}px`;
            cropBox.style.top = `${newT}px`;
            updateCroppedOutput();
        }
    });

    window.addEventListener('pointerup', function() {
        isDragging = false;
        activeHandle = null;
    });

    resetCropBtn.addEventListener('click', resetCropBox);

    function updateCroppedOutput() {
        if (!sourceImg.naturalWidth) return;

        const scale = sourceImg.naturalWidth / sourceImg.clientWidth;
        const cropX = Math.round(cropBox.offsetLeft * scale);
        const cropY = Math.round(cropBox.offsetTop * scale);
        const cropW = Math.round(cropBox.clientWidth * scale);
        const cropH = Math.round(cropBox.clientHeight * scale);

        cropDimLabel.textContent = `${cropW} x ${cropH} px`;

        const canvas = document.createElement('canvas');
        canvas.width = cropW;
        canvas.height = cropH;
        const ctx = canvas.getContext('2d');

        if (selectedRatio === 'circle') {
            ctx.beginPath();
            ctx.arc(cropW / 2, cropH / 2, Math.min(cropW, cropH) / 2, 0, Math.PI * 2);
            ctx.closePath();
            ctx.clip();
        }

        ctx.drawImage(sourceImg, cropX, cropY, cropW, cropH, 0, 0, cropW, cropH);

        canvas.toBlob(function(blob) {
            if (!blob) return;
            croppedBlob = blob;
            croppedThumb.src = URL.createObjectURL(blob);
        }, 'image/png');
    }

    cropDlBtn.addEventListener('click', function() {
        if (!croppedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(croppedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-cropped.png`;
        a.click();
    });
});
</script>
@endsection
