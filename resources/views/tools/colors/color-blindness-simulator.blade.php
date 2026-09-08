@extends('layouts.app', ['title' => 'Color Blindness Simulator - Test Visual Deficiencies Online', 'platforms' => $platforms])

@section('content')
<style>
    .cbsWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cbsHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cbsBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cbsTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cbsSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cbsCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .cbsTabs {
        display: flex;
        gap: 8px;
        background: #f1f5f9;
        padding: 6px;
        border-radius: 12px;
        margin-bottom: 24px;
    }
    .cbsTab {
        flex: 1;
        text-align: center;
        padding: 10px;
        border-radius: 8px;
        border: none;
        background: transparent;
        font-size: 13.5px;
        font-weight: 800;
        color: #64748b;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cbsTab.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }

    /* 8-Deficiency Matrix Grid */
    .cbsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cbsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .cbsCvdCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
    }
    .cbsCvdHeader {
        margin-bottom: 10px;
    }
    .cbsCvdTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }
    .cbsCvdSubtitle {
        font-size: 11px;
        color: #64748b;
    }
    .cbsSwatchRow {
        display: flex;
        height: 48px;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 10px;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,0.08);
    }
    .cbsSwatchSlice {
        flex: 1;
        height: 100%;
    }
    .cbsHexCode {
        font-size: 11.5px;
        font-family: monospace;
        font-weight: 700;
        color: #334155;
        text-align: center;
    }

    /* Single Color & Palette Selector Bar */
    .cbsControlBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .cbsControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .cbsPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .cbsInput {
        width: 120px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .cbsInput:focus { border-color: #0284c7; }

    /* Image Simulation Upload Zone */
    .cbsUploadBox {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        margin-bottom: 24px;
        transition: all 0.15s;
    }
    .cbsUploadBox:hover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .cbsCanvasGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 680px) {
        .cbsCanvasGrid { grid-template-columns: 1fr; }
    }
    .cbsCanvasBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px;
        background: #f8fafc;
        text-align: center;
    }
    .cbsCanvas {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
    }

    .cbsGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cbsGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cbsWrap">
    <div class="cbsHeader">
        <div class="cbsBadge"><i class="fas fa-eye-slash"></i> 8 CVD Perception Modes</div>
        <h1 class="cbsTitle">Color Blindness Simulator</h1>
        <p class="cbsSub">Simulate how your design palette and uploaded images appear to users with Protanopia, Deuteranopia, Tritanopia, and complete Achromatopsia.</p>
    </div>

    <div class="cbsCard">
        <!-- Mode Tabs -->
        <div class="cbsTabs">
            <button type="button" class="cbsTab active" id="cbsTabPalette">
                <i class="fas fa-palette"></i> Palette & Color Simulator
            </button>
            <button type="button" class="cbsTab" id="cbsTabImage">
                <i class="fas fa-image"></i> Image Upload Simulator
            </button>
        </div>

        <!-- Palette Mode Container -->
        <div id="cbsPaletteSection">
            <!-- Palette Selector Bar -->
            <div class="cbsControlBar">
                <div class="cbsControlGroup">
                    <label style="font-size: 13px; font-weight: 800; color: #0f172a;">Sample Palette:</label>
                    <div style="display: flex; gap: 8px;" id="cbsPaletteInputs">
                        <!-- Rendered by JS -->
                    </div>
                </div>

                <button type="button" class="btn btn-primary" id="cbsRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; background: #0284c7; border: none; color: #fff; cursor: pointer;">
                    <i class="fas fa-arrows-rotate"></i> Randomize Palette
                </button>
            </div>

            <!-- 8-Deficiency Cards Grid -->
            <div class="cbsGrid" id="cbsGrid">
                <!-- Rendered by JS -->
            </div>
        </div>

        <!-- Image Mode Container -->
        <div id="cbsImageSection" style="display: none;">
            <div class="cbsUploadBox" id="cbsDropZone" onclick="document.getElementById('cbsFileInput').click()">
                <i class="fas fa-cloud-arrow-up" style="font-size: 36px; color: #0284c7; margin-bottom: 10px;"></i>
                <div style="font-size: 15px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Click or Drag & Drop Image Here</div>
                <div style="font-size: 12.5px; color: #64748b;">Supports PNG, JPG, WEBP, and SVG (Processed 100% Client-Side)</div>
                <input type="file" id="cbsFileInput" accept="image/*" style="display: none;">
            </div>

            <div class="cbsCanvasGrid" id="cbsCanvasGrid" style="display: none;">
                <div class="cbsCanvasBox">
                    <div style="font-size: 13px; font-weight: 800; margin-bottom: 8px;">Original Image</div>
                    <canvas id="cbsOrigCanvas" class="cbsCanvas"></canvas>
                </div>
                <div class="cbsCanvasBox">
                    <div style="font-size: 13px; font-weight: 800; margin-bottom: 8px;">
                        <span id="cbsSimTitle">Simulated: Deuteranopia</span>
                        <select id="cbsImgCvdSelect" style="padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 700; margin-left: 8px;">
                            <option value="deuter">Deuteranopia (Green-Blind)</option>
                            <option value="protan">Protanopia (Red-Blind)</option>
                            <option value="tritan">Tritanopia (Blue-Blind)</option>
                            <option value="achrom">Achromatopsia (Grayscale)</option>
                        </select>
                    </div>
                    <canvas id="cbsSimCanvas" class="cbsCanvas"></canvas>
                </div>
            </div>
        </div>

        <div class="cbsGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Understanding Color Vision Deficiencies</h4>
            <ul class="cbsGuideList">
                <li><strong>Red-Green Color Blindness:</strong> <em>Protanopia</em> (missing L-cones, reds appear dark brown) and <em>Deuteranopia</em> (missing M-cones, greens appear beige/tan) affect approximately <strong>8% of men</strong> and 0.5% of women worldwide.</li>
                <li><strong>Blue-Yellow Color Blindness:</strong> <em>Tritanopia</em> (missing S-cones) makes blues appear greenish and yellows appear violet/pink.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabPalette = document.getElementById('cbsTabPalette');
    const tabImage = document.getElementById('cbsTabImage');
    const paletteSec = document.getElementById('cbsPaletteSection');
    const imageSec = document.getElementById('cbsImageSection');

    const palInputsContainer = document.getElementById('cbsPaletteInputs');
    const randomBtn = document.getElementById('cbsRandomBtn');
    const grid = document.getElementById('cbsGrid');

    const dropZone = document.getElementById('cbsDropZone');
    const fileInput = document.getElementById('cbsFileInput');
    const canvasGrid = document.getElementById('cbsCanvasGrid');
    const origCanvas = document.getElementById('cbsOrigCanvas');
    const simCanvas = document.getElementById('cbsSimCanvas');
    const imgCvdSelect = document.getElementById('cbsImgCvdSelect');
    const simTitle = document.getElementById('cbsSimTitle');

    let currentColors = ['#EF4444', '#F59E0B', '#10B981', '#3B82F6', '#8B5CF6'];

    const cvdModes = [
        { key: 'normal', name: 'Normal Vision', sub: 'Trichromat (100%)' },
        { key: 'protan', name: 'Protanopia', sub: 'Red-Blind (1% Males)' },
        { key: 'deuter', name: 'Deuteranopia', sub: 'Green-Blind (5% Males)' },
        { key: 'tritan', name: 'Tritanopia', sub: 'Blue-Blind (0.01%)' },
        { key: 'protanom', name: 'Protanomaly', sub: 'Red-Weak (1% Males)' },
        { key: 'deuteranom', name: 'Deuteranomaly', sub: 'Green-Weak (5% Males)' },
        { key: 'tritanom', name: 'Tritanomaly', sub: 'Blue-Weak (0.01%)' },
        { key: 'achrom', name: 'Achromatopsia', sub: 'Total Monochromacy' }
    ];

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x + x).join('');
        if (clean.length !== 6) return { r: 0, g: 0, b: 0 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function simulateCVD(rgb, type) {
        let r = rgb.r, g = rgb.g, b = rgb.b;
        if (type === 'protan') {
            return { r: 0.56667 * r + 0.43333 * g, g: 0.55833 * r + 0.44167 * g, b: 0.24167 * g + 0.75833 * b };
        } else if (type === 'deuter') {
            return { r: 0.625 * r + 0.375 * g, g: 0.7 * r + 0.3 * g, b: 0.3 * g + 0.7 * b };
        } else if (type === 'tritan') {
            return { r: 0.95 * r + 0.05 * g, g: 0.43333 * r + 0.56667 * b, b: 0.475 * g + 0.525 * b };
        } else if (type === 'protanom') {
            return { r: 0.81667 * r + 0.18333 * g, g: 0.33333 * r + 0.66667 * g, b: 0.125 * g + 0.875 * b };
        } else if (type === 'deuteranom') {
            return { r: 0.8 * r + 0.2 * g, g: 0.25833 * r + 0.74167 * g, b: 0.14167 * g + 0.85833 * b };
        } else if (type === 'tritanom') {
            return { r: 0.96667 * r + 0.03333 * g, g: 0.73333 * g + 0.26667 * b, b: 0.18333 * g + 0.81667 * b };
        } else if (type === 'achrom') {
            const gray = 0.299 * r + 0.587 * g + 0.114 * b;
            return { r: gray, g: gray, b: gray };
        }
        return rgb;
    }

    function renderPaletteInputs() {
        palInputsContainer.innerHTML = currentColors.map((hex, i) => {
            return `<input type="color" class="cbsPicker" value="${hex}" data-index="${i}">`;
        }).join('');

        palInputsContainer.querySelectorAll('.cbsPicker').forEach(input => {
            input.addEventListener('input', function() {
                const idx = parseInt(this.getAttribute('data-index'));
                currentColors[idx] = this.value.toUpperCase();
                renderCards();
            });
        });
    }

    function renderCards() {
        grid.innerHTML = cvdModes.map(mode => {
            const simulatedHexes = currentColors.map(hex => {
                const rgb = hexToRgb(hex);
                const sim = simulateCVD(rgb, mode.key);
                return rgbToHex(sim.r, sim.g, sim.b);
            });

            return `
                <div class="cbsCvdCard">
                    <div class="cbsCvdHeader">
                        <div class="cbsCvdTitle">${mode.name}</div>
                        <div class="cbsCvdSubtitle">${mode.sub}</div>
                    </div>
                    <div class="cbsSwatchRow">
                        ${simulatedHexes.map(h => `<div class="cbsSwatchSlice" style="background: ${h};" title="${h}"></div>`).join('')}
                    </div>
                    <div class="cbsHexCode">${simulatedHexes[0]} · ${simulatedHexes[2]}</div>
                </div>
            `;
        }).join('');
    }

    function randomize() {
        currentColors = currentColors.map(() => {
            return '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        });
        renderPaletteInputs();
        renderCards();
    }

    // Tab Navigation
    tabPalette.addEventListener('click', function() {
        tabPalette.classList.add('active');
        tabImage.classList.remove('active');
        paletteSec.style.display = 'block';
        imageSec.style.display = 'none';
    });

    tabImage.addEventListener('click', function() {
        tabImage.classList.add('active');
        tabPalette.classList.remove('active');
        imageSec.style.display = 'block';
        paletteSec.style.display = 'none';
    });

    randomBtn.addEventListener('click', randomize);

    // Image Upload & Canvas Filtering
    let loadedImage = null;

    fileInput.addEventListener('change', function(e) {
        if (!e.target.files.length) return;
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(evt) {
            const img = new Image();
            img.onload = function() {
                loadedImage = img;
                processImage();
            };
            img.src = evt.target.result;
        };
        reader.readAsDataURL(file);
    });

    function processImage() {
        if (!loadedImage) return;
        canvasGrid.style.display = 'grid';

        const maxW = 440;
        const scale = Math.min(1, maxW / loadedImage.width);
        const w = Math.round(loadedImage.width * scale);
        const h = Math.round(loadedImage.height * scale);

        origCanvas.width = w; origCanvas.height = h;
        simCanvas.width = w; simCanvas.height = h;

        const ctxOrig = origCanvas.getContext('2d');
        ctxOrig.drawImage(loadedImage, 0, 0, w, h);

        const ctxSim = simCanvas.getContext('2d');
        ctxSim.drawImage(loadedImage, 0, 0, w, h);

        const imgData = ctxSim.getImageData(0, 0, w, h);
        const data = imgData.data;
        const mode = imgCvdSelect.value;

        for (let i = 0; i < data.length; i += 4) {
            const sim = simulateCVD({ r: data[i], g: data[i+1], b: data[i+2] }, mode);
            data[i] = sim.r;
            data[i+1] = sim.g;
            data[i+2] = sim.b;
        }

        ctxSim.putImageData(imgData, 0, 0);
    }

    imgCvdSelect.addEventListener('change', function() {
        simTitle.textContent = 'Simulated: ' + imgCvdSelect.options[imgCvdSelect.selectedIndex].text;
        processImage();
    });

    renderPaletteInputs();
    renderCards();
});
</script>
@endsection
