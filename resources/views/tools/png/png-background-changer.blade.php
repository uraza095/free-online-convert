@extends('layouts.app', ['title' => 'PNG Background Changer - Change PNG Backdrop & Color Online', 'platforms' => $platforms])

@section('content')
<style>
    .pngChangerWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngChangerHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngChangerBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngChangerTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngChangerSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngChangerCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngChangerDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngChangerDropzone:hover, .pngChangerDropzone.dragover {
        border-color: #9333ea;
        background: #faf5ff;
    }
    .pngChangerDropIcon {
        width: 64px;
        height: 64px;
        background: #f3e8ff;
        color: #9333ea;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Controls */
    .pngChangerControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }

    .bgTypeTabs {
        display: flex;
        gap: 8px;
        margin-bottom: 16px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 8px;
    }
    .bgTypeBtn {
        background: transparent;
        border: none;
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        border-radius: 6px;
        transition: all 0.15s;
    }
    .bgTypeBtn.active {
        background: #9333ea;
        color: #ffffff;
    }

    .swatchesRow {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }
    .colorSwatch {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 2px solid transparent;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0,0,0,0.06);
        transition: transform 0.1s;
    }
    .colorSwatch:hover {
        transform: scale(1.1);
    }
    .colorSwatch.active {
        border-color: #9333ea;
    }

    /* Canvas Preview */
    .pngChangerPreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .canvasWrap {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 300px;
    }
    #changerCanvas {
        max-width: 100%;
        max-height: 480px;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }

    /* Action Area */
    .pngChangerActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngChangerDlBtn {
        background: #9333ea;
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
    .pngChangerDlBtn:hover {
        background: #7e22ce;
    }

    .pngChangerGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngChangerGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngChangerWrap">
    <div class="pngChangerHeader">
        <div class="pngChangerBadge"><i class="fas fa-paintbrush"></i> Smart Backdrop & Gradient Compositor</div>
        <h1 class="pngChangerTitle">PNG Background Changer</h1>
        <p class="pngChangerSub">Replace transparent or plain backgrounds with vivid solid colors, modern mesh gradients, or custom wallpaper backdrops in one click.</p>
    </div>

    <div class="pngChangerCard">
        <!-- Dropzone -->
        <div class="pngChangerDropzone" id="pngChangerDropzone">
            <input type="file" id="pngChangerFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngChangerDropIcon"><i class="fas fa-fill-drip"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side background compositing</p>
        </div>

        <!-- Controls -->
        <div class="pngChangerControls" id="pngChangerControls">
            <div class="bgTypeTabs">
                <button type="button" class="bgTypeBtn active" data-type="solid">Solid Colors</button>
                <button type="button" class="bgTypeBtn" data-type="gradient">Gradient Presets</button>
                <button type="button" class="bgTypeBtn" data-type="custom-img">Custom Wallpaper</button>
            </div>

            <!-- Solid Colors -->
            <div id="solidGroup">
                <div class="swatchesRow">
                    <div class="colorSwatch active" style="background: #ffffff;" data-color="#ffffff"></div>
                    <div class="colorSwatch" style="background: #0f172a;" data-color="#0f172a"></div>
                    <div class="colorSwatch" style="background: #ef4444;" data-color="#ef4444"></div>
                    <div class="colorSwatch" style="background: #f97316;" data-color="#f97316"></div>
                    <div class="colorSwatch" style="background: #eab308;" data-color="#eab308"></div>
                    <div class="colorSwatch" style="background: #10b981;" data-color="#10b981"></div>
                    <div class="colorSwatch" style="background: #06b6d4;" data-color="#06b6d4"></div>
                    <div class="colorSwatch" style="background: #3b82f6;" data-color="#3b82f6"></div>
                    <div class="colorSwatch" style="background: #8b5cf6;" data-color="#8b5cf6"></div>
                    <div class="colorSwatch" style="background: #ec4899;" data-color="#ec4899"></div>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155;">Custom Hex Color:</label>
                    <input type="color" id="customColorInput" value="#ffffff" style="border: none; width: 36px; height: 36px; border-radius: 8px; cursor: pointer;">
                </div>
            </div>

            <!-- Gradients -->
            <div id="gradientGroup" style="display: none;">
                <div class="swatchesRow">
                    <div class="colorSwatch" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);" data-grad="linear-gradient(135deg, #667eea, #764ba2)"></div>
                    <div class="colorSwatch" style="background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 99%);" data-grad="linear-gradient(135deg, #ff9a9e, #fecfef)"></div>
                    <div class="colorSwatch" style="background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);" data-grad="linear-gradient(135deg, #f6d365, #fda085)"></div>
                    <div class="colorSwatch" style="background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);" data-grad="linear-gradient(135deg, #84fab0, #8fd3f4)"></div>
                    <div class="colorSwatch" style="background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%);" data-grad="linear-gradient(135deg, #a1c4fd, #c2e9fb)"></div>
                    <div class="colorSwatch" style="background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);" data-grad="linear-gradient(135deg, #fbc2eb, #a6c1ee)"></div>
                </div>
            </div>

            <!-- Custom Image Background -->
            <div id="customImgGroup" style="display: none;">
                <input type="file" id="bgImgInput" accept="image/*" class="form-control" style="font-size: 13px;">
            </div>
        </div>

        <!-- Canvas Preview -->
        <div class="pngChangerPreviewSection" id="pngChangerPreviewSection">
            <div class="canvasWrap">
                <canvas id="changerCanvas"></canvas>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngChangerActionArea" id="pngChangerActionArea">
            <button type="button" class="pngChangerDlBtn" id="changerDlBtn">
                <i class="fas fa-download"></i> Download Composited PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngChangerGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-layer-group" style="color: #9333ea;"></i> Background Compositing Made Easy</h4>
            <ul class="pngChangerGuideList">
                <li><strong>E-commerce Product Photography:</strong> Replace messy backgrounds with clean Amazon/Shopify standard white (`#FFFFFF`) or subtle studio gradients.</li>
                <li><strong>Custom Wallpaper Backdrops:</strong> Upload scenic photos, blurred interior rooms, or brand backdrops to position behind cutout PNG subjects.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngChangerDropzone');
    const fileInput = document.getElementById('pngChangerFileInput');
    const controls = document.getElementById('pngChangerControls');
    const previewSection = document.getElementById('pngChangerPreviewSection');
    const actionArea = document.getElementById('pngChangerActionArea');

    const bgTypeBtns = document.querySelectorAll('.bgTypeBtn');
    const solidGroup = document.getElementById('solidGroup');
    const gradientGroup = document.getElementById('gradientGroup');
    const customImgGroup = document.getElementById('customImgGroup');
    const customColorInput = document.getElementById('customColorInput');
    const bgImgInput = document.getElementById('bgImgInput');
    const colorSwatches = document.querySelectorAll('.colorSwatch');

    const changerCanvas = document.getElementById('changerCanvas');
    const changerDlBtn = document.getElementById('changerDlBtn');

    let originalFile = null;
    let originalImg = null;
    let customBgImg = null;
    let compositedBlob = null;

    let activeType = 'solid';
    let activeColor = '#ffffff';
    let activeGrad = ['#667eea', '#764ba2'];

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
                controls.style.display = 'block';
                previewSection.style.display = 'block';
                actionArea.style.display = 'block';
                renderComposite();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    bgTypeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            bgTypeBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            activeType = this.getAttribute('data-type');

            solidGroup.style.display = activeType === 'solid' ? 'block' : 'none';
            gradientGroup.style.display = activeType === 'gradient' ? 'block' : 'none';
            customImgGroup.style.display = activeType === 'custom-img' ? 'block' : 'none';

            renderComposite();
        });
    });

    colorSwatches.forEach(swatch => {
        swatch.addEventListener('click', function() {
            colorSwatches.forEach(s => s.classList.remove('active'));
            this.classList.add('active');

            if (this.hasAttribute('data-color')) {
                activeColor = this.getAttribute('data-color');
                customColorInput.value = activeColor;
            } else if (this.hasAttribute('data-grad')) {
                const gradStr = this.getAttribute('data-grad');
                const colors = gradStr.match(/#[0-9a-fA-F]{6}/g);
                if (colors) activeGrad = colors;
            }
            renderComposite();
        });
    });

    customColorInput.addEventListener('input', function() {
        activeColor = this.value;
        colorSwatches.forEach(s => s.classList.remove('active'));
        renderComposite();
    });

    bgImgInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            const reader = new FileReader();
            reader.onload = function(e) {
                customBgImg = new Image();
                customBgImg.onload = renderComposite;
                customBgImg.src = e.target.result;
            };
            reader.readAsDataURL(this.files[0]);
        }
    });

    function renderComposite() {
        if (!originalImg) return;

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;

        changerCanvas.width = w;
        changerCanvas.height = h;
        const ctx = changerCanvas.getContext('2d');

        // Draw background layer
        if (activeType === 'solid') {
            ctx.fillStyle = activeColor;
            ctx.fillRect(0, 0, w, h);
        } else if (activeType === 'gradient') {
            const grad = ctx.createLinearGradient(0, 0, w, h);
            grad.addColorStop(0, activeGrad[0]);
            grad.addColorStop(1, activeGrad[1]);
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, w, h);
        } else if (activeType === 'custom-img' && customBgImg) {
            ctx.drawImage(customBgImg, 0, 0, w, h);
        }

        // Draw foreground PNG on top
        ctx.drawImage(originalImg, 0, 0, w, h);

        changerCanvas.toBlob(function(blob) {
            compositedBlob = blob;
        }, 'image/png');
    }

    changerDlBtn.addEventListener('click', function() {
        if (!compositedBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(compositedBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-new-background.png`;
        a.click();
    });
});
</script>
@endsection
