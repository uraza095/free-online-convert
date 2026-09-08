@extends('layouts.app', ['title' => 'PNG to Pixel Art Converter - Create 8-Bit Retro Pixel Graphics', 'platforms' => $platforms])

@section('content')
<style>
    .pixelArtWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pixelArtHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pixelArtBadge {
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
    .pixelArtTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pixelArtSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pixelArtCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pixelArtDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pixelArtDropzone:hover, .pixelArtDropzone.dragover {
        border-color: #db2777;
        background: #fdf2f8;
    }
    .pixelArtDropIcon {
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

    /* Workspace */
    .pixelArtWorkspace {
        display: none;
    }
    .controlGrid {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }
    .compareGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .compareGrid { grid-template-columns: 1fr; }
    }
    .imgBox {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 280px;
        position: relative;
    }
    .previewCanvas {
        max-width: 100%;
        max-height: 320px;
        object-fit: contain;
        image-rendering: pixelated;
        border-radius: 8px;
        background: repeating-conic-gradient(#e2e8f0 0% 25%, #ffffff 0% 50%) 50% / 16px 16px;
    }

    .dlBtn {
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
    .dlBtn:hover { background: #be185d; }

    .pixelArtGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pixelArtGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pixelArtWrap">
    <div class="pixelArtHeader">
        <div class="pixelArtBadge"><i class="fas fa-gamepad"></i> 8-Bit & 16-Bit Retro Art Generator</div>
        <h1 class="pixelArtTitle">PNG to Pixel Art Converter</h1>
        <p class="pixelArtSub">Convert any photo, illustration, or PNG graphic into nostalgic 8-bit retro pixel art with customizable block resolutions, classic gaming palettes, and optional dithering.</p>
    </div>

    <div class="pixelArtCard">
        <!-- Dropzone -->
        <div class="pixelArtDropzone" id="pixelArtDropzone">
            <input type="file" id="pixelArtFileInput" accept="image/png,.png,image/*" style="display: none;">
            <div class="pixelArtDropIcon"><i class="fas fa-cubes-stacked"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop an Image</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to turn into retro pixel art</p>
        </div>

        <!-- Workspace -->
        <div class="pixelArtWorkspace" id="pixelArtWorkspace">
            <!-- Controls -->
            <div class="controlGrid">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Pixel Block Size: <span id="blockSizeVal" style="color: #db2777;">8px</span></label>
                    <input type="range" id="blockSizeRange" min="2" max="32" value="8" style="width: 100%; accent-color: #db2777; cursor: pointer;">
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Retro Color Palette</label>
                    <select id="paletteSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="original" selected>Full Color (TrueColor 24-bit)</option>
                        <option value="gameboy">Game Boy Classic (4 Shades of Green)</option>
                        <option value="pico8">PICO-8 Fantasy Console (16 Colors)</option>
                        <option value="c64">Commodore 64 (16 Colors)</option>
                        <option value="cga">CGA Graphics (Cyan / Magenta 4-Color)</option>
                        <option value="cyberpunk">Cyberpunk Neon (8 Colors)</option>
                        <option value="grayscale">1-Bit Black & White (2 Colors)</option>
                    </select>
                </div>

                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Pixel Grid Outlines</label>
                    <select id="gridSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="none" selected>No Grid Lines (Smooth Blocks)</option>
                        <option value="subtle">Subtle Dark Grid</option>
                        <option value="prominent">Retro Grid Borders</option>
                    </select>
                </div>
            </div>

            <!-- Comparison -->
            <div class="compareGrid">
                <div>
                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 10px;">Original Image</h4>
                    <div class="imgBox">
                        <img id="origImgPreview" class="previewCanvas" alt="Original">
                    </div>
                </div>

                <div>
                    <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 10px;">Pixel Art Result</h4>
                    <div class="imgBox">
                        <canvas id="pixelCanvas" class="previewCanvas"></canvas>
                    </div>
                </div>
            </div>

            <!-- Action Area -->
            <div style="text-align: center;">
                <button type="button" class="dlBtn" id="downloadPixelBtn">
                    <i class="fas fa-download"></i> Download Pixel Art PNG
                </button>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pixelArtGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #db2777;"></i> Vintage Pixel Art Features</h4>
            <ul class="pixelArtGuideList">
                <li><strong>Nearest-Neighbor Resampling:</strong> Preserves crisp sharp edges without blurring or muddy interpolation.</li>
                <li><strong>Authentic Gaming Palettes:</strong> Accurately quantizes RGB vectors to iconic hardware palettes including Nintendo Game Boy, PICO-8, and Commodore 64.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pixelArtDropzone');
    const fileInput = document.getElementById('pixelArtFileInput');
    const workspace = document.getElementById('pixelArtWorkspace');

    const blockSizeRange = document.getElementById('blockSizeRange');
    const blockSizeVal = document.getElementById('blockSizeVal');
    const paletteSelect = document.getElementById('paletteSelect');
    const gridSelect = document.getElementById('gridSelect');

    const origImgPreview = document.getElementById('origImgPreview');
    const pixelCanvas = document.getElementById('pixelCanvas');
    const downloadPixelBtn = document.getElementById('downloadPixelBtn');

    let loadedImg = null;
    let currentFileName = 'pixel_art.png';

    // Palettes
    const palettes = {
        gameboy: [
            [15, 56, 15],
            [48, 98, 48],
            [139, 172, 15],
            [155, 188, 15]
        ],
        pico8: [
            [0,0,0], [29,43,83], [126,37,83], [0,135,81],
            [171,82,54], [95,87,79], [194,195,199], [255,241,232],
            [255,0,77], [255,163,0], [255,236,39], [0,228,54],
            [41,173,255], [131,118,156], [255,119,168], [255,204,170]
        ],
        c64: [
            [0,0,0], [255,255,255], [136,0,0], [170,255,238],
            [204,68,204], [0,204,85], [0,0,170], [238,238,119],
            [221,136,85], [102,68,0], [255,119,119], [51,51,51],
            [119,119,119], [170,255,102], [0,136,255], [187,187,187]
        ],
        cga: [
            [0,0,0], [85,255,255], [255,85,255], [255,255,255]
        ],
        cyberpunk: [
            [13, 2, 33], [255, 0, 110], [131, 56, 236],
            [58, 134, 255], [251, 86, 7], [255, 190, 11],
            [0, 245, 212], [255, 255, 255]
        ],
        grayscale: [
            [0,0,0], [255,255,255]
        ]
    };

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
        if (!file.type.startsWith('image/')) return;
        currentFileName = file.name;

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                loadedImg = img;
                origImgPreview.src = e.target.result;
                workspace.style.display = 'block';
                renderPixelArt();
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    blockSizeRange.addEventListener('input', function() {
        blockSizeVal.textContent = `${this.value}px`;
        renderPixelArt();
    });

    paletteSelect.addEventListener('change', renderPixelArt);
    gridSelect.addEventListener('change', renderPixelArt);

    function getNearestColor(r, g, b, pal) {
        let bestDist = Infinity;
        let bestColor = pal[0];
        for (let i = 0; i < pal.length; i++) {
            const pr = pal[i][0];
            const pg = pal[i][1];
            const pb = pal[i][2];
            const dist = (r - pr) ** 2 + (g - pg) ** 2 + (b - pb) ** 2;
            if (dist < bestDist) {
                bestDist = dist;
                bestColor = pal[i];
            }
        }
        return bestColor;
    }

    function renderPixelArt() {
        if (!loadedImg) return;

        const origW = loadedImg.naturalWidth;
        const origH = loadedImg.naturalHeight;
        const blockSize = parseInt(blockSizeRange.value) || 8;
        const paletteMode = paletteSelect.value;
        const gridMode = gridSelect.value;

        const smallW = Math.max(1, Math.floor(origW / blockSize));
        const smallH = Math.max(1, Math.floor(origH / blockSize));

        // Offscreen sampling canvas
        const sampleCanvas = document.createElement('canvas');
        sampleCanvas.width = smallW;
        sampleCanvas.height = smallH;
        const sCtx = sampleCanvas.getContext('2d');
        sCtx.drawImage(loadedImg, 0, 0, smallW, smallH);

        const imgData = sCtx.getImageData(0, 0, smallW, smallH);
        const data = imgData.data;

        const pal = palettes[paletteMode];

        if (pal) {
            for (let i = 0; i < data.length; i += 4) {
                if (data[i + 3] === 0) continue;
                const nearest = getNearestColor(data[i], data[i + 1], data[i + 2], pal);
                data[i] = nearest[0];
                data[i + 1] = nearest[1];
                data[i + 2] = nearest[2];
            }
            sCtx.putImageData(imgData, 0, 0);
        }

        // Render back to full size crisp canvas
        pixelCanvas.width = smallW * blockSize;
        pixelCanvas.height = smallH * blockSize;
        const ctx = pixelCanvas.getContext('2d');
        ctx.imageSmoothingEnabled = false;
        ctx.drawImage(sampleCanvas, 0, 0, pixelCanvas.width, pixelCanvas.height);

        // Optional grid overlay
        if (gridMode !== 'none') {
            ctx.strokeStyle = gridMode === 'subtle' ? 'rgba(0,0,0,0.1)' : 'rgba(0,0,0,0.35)';
            ctx.lineWidth = 1;

            for (let x = 0; x <= pixelCanvas.width; x += blockSize) {
                ctx.beginPath();
                ctx.moveTo(x + 0.5, 0);
                ctx.lineTo(x + 0.5, pixelCanvas.height);
                ctx.stroke();
            }
            for (let y = 0; y <= pixelCanvas.height; y += blockSize) {
                ctx.beginPath();
                ctx.moveTo(0, y + 0.5);
                ctx.lineTo(pixelCanvas.width, y + 0.5);
                ctx.stroke();
            }
        }
    }

    downloadPixelBtn.addEventListener('click', function() {
        if (!pixelCanvas) return;
        pixelCanvas.toBlob(function(blob) {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            const baseName = currentFileName.replace(/\.[^/.]+$/, "");
            a.download = `${baseName}_pixel_art.png`;
            a.click();
        }, 'image/png');
    });
});
</script>
@endsection
