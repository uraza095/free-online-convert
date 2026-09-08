@extends('layouts.app', ['title' => 'PNG Image Tiler - Create Seamless Repeating Pattern PNGs', 'platforms' => $platforms])

@section('content')
<style>
    .pngTileWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngTileHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngTileBadge {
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
    .pngTileTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngTileSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngTileCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngTileDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngTileDropzone:hover, .pngTileDropzone.dragover {
        border-color: #9333ea;
        background: #faf5ff;
    }
    .pngTileDropIcon {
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
    .pngTileControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlGrid {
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

    /* Canvas Preview */
    .pngTilePreviewSection {
        display: none;
        margin-bottom: 24px;
    }
    .canvasWrap {
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 16px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 320px;
        overflow: hidden;
    }
    #tilerCanvas {
        max-width: 100%;
        max-height: 480px;
        object-fit: contain;
        border-radius: 8px;
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }

    /* Action Area */
    .pngTileActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngTileDlBtn {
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
    .pngTileDlBtn:hover {
        background: #7e22ce;
    }

    .pngTileGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngTileGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngTileWrap">
    <div class="pngTileHeader">
        <div class="pngTileBadge"><i class="fas fa-shapes"></i> Seamless Texture & Pattern Repeater</div>
        <h1 class="pngTileTitle">PNG Image Tiler</h1>
        <p class="pngTileSub">Turn any logo, icon, or PNG cutout into a seamless repeating pattern, wallpaper, fabric texture, or website background with custom repeat modes.</p>
    </div>

    <div class="pngTileCard">
        <!-- Dropzone -->
        <div class="pngTileDropzone" id="pngTileDropzone">
            <input type="file" id="pngTileFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngTileDropIcon"><i class="fas fa-border-all"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG Tile</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side pattern repeat generation</p>
        </div>

        <!-- Controls -->
        <div class="pngTileControls" id="pngTileControls">
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Pattern Stagger Mode</label>
                    <select id="staggerModeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="grid" selected>Standard Grid (Repeat X & Y)</option>
                        <option value="brick-x">Half-Brick Offset (Staggered Rows)</option>
                        <option value="brick-y">Half-Brick Offset (Staggered Columns)</option>
                        <option value="mirror">Mirrored Alternation</option>
                    </select>
                </div>

                <div>
                    <div class="sliderLabel">
                        <span>Tile Scale Size</span>
                        <span id="scaleVal" style="color: #9333ea;">50%</span>
                    </div>
                    <input type="range" id="scaleRange" min="10" max="150" value="50" style="width: 100%; accent-color: #9333ea; cursor: pointer;">
                </div>

                <div>
                    <div class="sliderLabel">
                        <span>Spacing / Padding</span>
                        <span id="spacingVal" style="color: #9333ea;">10px</span>
                    </div>
                    <input type="range" id="spacingRange" min="0" max="80" value="10" style="width: 100%; accent-color: #9333ea; cursor: pointer;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Canvas Resolution</label>
                    <select id="resSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="1200x800" selected>1200 &times; 800 px (HD Pattern)</option>
                        <option value="1920x1080">1920 &times; 1080 px (Full HD Wallpaper)</option>
                        <option value="1000x1000">1000 &times; 1000 px (Square Fabric Texture)</option>
                        <option value="800x800">800 &times; 800 px (Web Texture)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Canvas Preview -->
        <div class="pngTilePreviewSection" id="pngTilePreviewSection">
            <div class="canvasWrap">
                <canvas id="tilerCanvas"></canvas>
            </div>
            <div style="text-align: center; font-size: 12px; font-weight: 700; color: #64748b; margin-top: 8px;">
                Generated Texture: <span id="textureMetaSpan" style="color: #9333ea;">1200 &times; 800 px</span>
            </div>
        </div>

        <!-- Action Area -->
        <div class="pngTileActionArea" id="pngTileActionArea">
            <button type="button" class="pngTileDlBtn" id="tilerDlBtn">
                <i class="fas fa-download"></i> Download Tiled Pattern PNG
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngTileGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #9333ea;"></i> Pattern Tiling Ideas</h4>
            <ul class="pngTileGuideList">
                <li><strong>Brand Wallpaper & Social Backgrounds:</strong> Tile small logo icons diagonally or with half-brick offsets for branded Zoom backdrops and web headers.</li>
                <li><strong>Fabric & Apparel Prints:</strong> Design repeating seamless prints for merchandise, phone cases, and packaging textures with transparent alpha backing.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngTileDropzone');
    const fileInput = document.getElementById('pngTileFileInput');
    const controls = document.getElementById('pngTileControls');
    const previewSection = document.getElementById('pngTilePreviewSection');
    const actionArea = document.getElementById('pngTileActionArea');

    const staggerModeSelect = document.getElementById('staggerModeSelect');
    const scaleRange = document.getElementById('scaleRange');
    const spacingRange = document.getElementById('spacingRange');
    const resSelect = document.getElementById('resSelect');
    const scaleVal = document.getElementById('scaleVal');
    const spacingVal = document.getElementById('spacingVal');

    const tilerCanvas = document.getElementById('tilerCanvas');
    const textureMetaSpan = document.getElementById('textureMetaSpan');
    const tilerDlBtn = document.getElementById('tilerDlBtn');

    let originalFile = null;
    let originalImg = null;
    let patternBlob = null;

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
                renderTiledPattern();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    staggerModeSelect.addEventListener('change', renderTiledPattern);
    resSelect.addEventListener('change', renderTiledPattern);

    scaleRange.addEventListener('input', function() {
        scaleVal.textContent = `${this.value}%`;
        renderTiledPattern();
    });

    spacingRange.addEventListener('input', function() {
        spacingVal.textContent = `${this.value}px`;
        renderTiledPattern();
    });

    function renderTiledPattern() {
        if (!originalImg) return;

        const [cw, ch] = resSelect.value.split('x').map(Number);
        tilerCanvas.width = cw;
        tilerCanvas.height = ch;
        const ctx = tilerCanvas.getContext('2d');

        const scale = parseInt(scaleRange.value) / 100;
        const spacing = parseInt(spacingRange.value);
        const staggerMode = staggerModeSelect.value;

        const tw = Math.max(16, Math.round(originalImg.naturalWidth * scale));
        const th = Math.max(16, Math.round(originalImg.naturalHeight * scale));

        const stepX = tw + spacing;
        const stepY = th + spacing;

        const numCols = Math.ceil(cw / stepX) + 2;
        const numRows = Math.ceil(ch / stepY) + 2;

        for (let r = -1; r < numRows; r++) {
            for (let c = -1; c < numCols; c++) {
                let x = c * stepX;
                let y = r * stepY;

                if (staggerMode === 'brick-x' && Math.abs(r) % 2 === 1) {
                    x += Math.floor(stepX / 2);
                } else if (staggerMode === 'brick-y' && Math.abs(c) % 2 === 1) {
                    y += Math.floor(stepY / 2);
                }

                ctx.save();
                if (staggerMode === 'mirror' && (Math.abs(r) + Math.abs(c)) % 2 === 1) {
                    ctx.translate(x + tw, y);
                    ctx.scale(-1, 1);
                    ctx.drawImage(originalImg, 0, 0, tw, th);
                } else {
                    ctx.drawImage(originalImg, x, y, tw, th);
                }
                ctx.restore();
            }
        }

        textureMetaSpan.textContent = `${cw} \u00D7 ${ch} px`;

        tilerCanvas.toBlob(function(blob) {
            patternBlob = blob;
        }, 'image/png');
    }

    tilerDlBtn.addEventListener('click', function() {
        if (!patternBlob) return;
        const a = document.createElement('a');
        a.href = URL.createObjectURL(patternBlob);
        const origName = originalFile.name.replace(/\.[^/.]+$/, "");
        a.download = `${origName}-seamless-pattern.png`;
        a.click();
    });
});
</script>
@endsection
