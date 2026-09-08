@extends('layouts.app', ['title' => 'PNG Image Splitter - Slice PNG into Grids & Tiles Online', 'platforms' => $platforms])

@section('content')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<style>
    .pngSplitWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pngSplitHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pngSplitBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pngSplitTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pngSplitSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pngSplitCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .pngSplitDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .pngSplitDropzone:hover, .pngSplitDropzone.dragover {
        border-color: #2563eb;
        background: #eff6ff;
    }
    .pngSplitDropIcon {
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

    /* Controls */
    .pngSplitControls {
        display: none;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .controlRow {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 16px;
    }

    /* Grid Preview Gallery */
    .pngSplitGallerySection {
        display: none;
        margin-bottom: 24px;
    }
    .galleryTitleBar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .galleryTitle {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .tilesGrid {
        display: grid;
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        max-height: 480px;
        overflow-y: auto;
    }
    .tileCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px;
        text-align: center;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        position: relative;
    }
    .tileImgBox {
        height: 120px;
        background: #f1f5f9;
        background-image: linear-gradient(45deg, #e2e8f0 25%, transparent 25%), linear-gradient(-45deg, #e2e8f0 25%, transparent 25%), linear-gradient(45deg, transparent 75%, #e2e8f0 75%), linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 10px 10px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        margin-bottom: 8px;
    }
    .tileImgBox img {
        max-width: 95%;
        max-height: 95%;
        object-fit: contain;
    }
    .tileDownloadBtn {
        background: #2563eb;
        color: #ffffff;
        border: none;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 11.5px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }
    .tileDownloadBtn:hover {
        background: #1d4ed8;
    }

    /* Action Area */
    .pngSplitActionArea {
        display: none;
        text-align: center;
        margin-bottom: 24px;
    }
    .pngSplitDlAllBtn {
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
    .pngSplitDlAllBtn:hover {
        background: #1d4ed8;
    }

    .pngSplitGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pngSplitGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pngSplitWrap">
    <div class="pngSplitHeader">
        <div class="pngSplitBadge"><i class="fas fa-table-cells"></i> High-Precision Grid & Tile Slicer</div>
        <h1 class="pngSplitTitle">PNG Image Splitter</h1>
        <p class="pngSplitSub">Split PNG images into uniform grid tiles (2x2, 3x3, 4x4, custom rows/columns), horizontal strips, or vertical panels with transparent alpha channel retention.</p>
    </div>

    <div class="pngSplitCard">
        <!-- Dropzone -->
        <div class="pngSplitDropzone" id="pngSplitDropzone">
            <input type="file" id="pngSplitFileInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            <div class="pngSplitDropIcon"><i class="fas fa-scissors"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Instant client-side grid slicing and ZIP packaging</p>
        </div>

        <!-- Controls -->
        <div class="pngSplitControls" id="pngSplitControls">
            <div class="controlRow">
                <div>
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Split Mode</label>
                    <select id="splitModeSelect" class="form-select" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                        <option value="grid" selected>Grid Slicing (Rows &times; Columns)</option>
                        <option value="horizontal">Horizontal Strips (Rows Only)</option>
                        <option value="vertical">Vertical Panels (Columns Only)</option>
                        <option value="instagram">Instagram Grid (3 Columns)</option>
                    </select>
                </div>

                <div id="rowsGroup">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Number of Rows</label>
                    <input type="number" id="rowsInput" min="1" max="20" value="2" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>

                <div id="colsGroup">
                    <label style="font-size: 12.5px; font-weight: 800; color: #334155; margin-bottom: 4px; display: block;">Number of Columns</label>
                    <input type="number" id="colsInput" min="1" max="20" value="2" class="form-control" style="font-size: 13px; font-weight: 700; border-radius: 8px; border: 1px solid #cbd5e1;">
                </div>
            </div>
        </div>

        <!-- Gallery Preview -->
        <div class="pngSplitGallerySection" id="pngSplitGallerySection">
            <div class="galleryTitleBar">
                <h4 class="galleryTitle">Generated Slices (<span id="tileCountSpan">0 Tiles</span>)</h4>
                <div style="font-size: 12px; font-weight: 700; color: #64748b;" id="tileDimensionSpan">Tile size: 0 &times; 0 px</div>
            </div>

            <div class="tilesGrid" id="tilesGrid"></div>
        </div>

        <!-- Action Area -->
        <div class="pngSplitActionArea" id="pngSplitActionArea">
            <button type="button" class="pngSplitDlAllBtn" id="downloadZipBtn">
                <i class="fas fa-file-zipper"></i> Download All Slices as ZIP
            </button>
        </div>

        <!-- Guide Box -->
        <div class="pngSplitGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #2563eb;"></i> Popular Use Cases for PNG Splitting</h4>
            <ul class="pngSplitGuideList">
                <li><strong>Instagram Carousel & Profile Grids:</strong> Split 3x1 banners or 3x3 photo grids for seamless social media feeds.</li>
                <li><strong>Game Spritesheets & Tilesets:</strong> Extract individual 16x16, 32x32, or 64x64 pixel sprite frames from large sheets with full transparency.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('pngSplitDropzone');
    const fileInput = document.getElementById('pngSplitFileInput');
    const controls = document.getElementById('pngSplitControls');
    const gallerySection = document.getElementById('pngSplitGallerySection');
    const actionArea = document.getElementById('pngSplitActionArea');

    const splitModeSelect = document.getElementById('splitModeSelect');
    const rowsGroup = document.getElementById('rowsGroup');
    const colsGroup = document.getElementById('colsGroup');
    const rowsInput = document.getElementById('rowsInput');
    const colsInput = document.getElementById('colsInput');

    const tileCountSpan = document.getElementById('tileCountSpan');
    const tileDimensionSpan = document.getElementById('tileDimensionSpan');
    const tilesGrid = document.getElementById('tilesGrid');
    const downloadZipBtn = document.getElementById('downloadZipBtn');

    let originalFile = null;
    let originalImg = null;
    let generatedTiles = [];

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
                gallerySection.style.display = 'block';
                actionArea.style.display = 'block';
                splitPng();
            };
            originalImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    splitModeSelect.addEventListener('change', function() {
        if (this.value === 'horizontal') {
            rowsGroup.style.display = 'block';
            colsGroup.style.display = 'none';
            colsInput.value = 1;
        } else if (this.value === 'vertical') {
            rowsGroup.style.display = 'none';
            colsGroup.style.display = 'block';
            rowsInput.value = 1;
        } else if (this.value === 'instagram') {
            rowsGroup.style.display = 'block';
            colsGroup.style.display = 'block';
            colsInput.value = 3;
        } else {
            rowsGroup.style.display = 'block';
            colsGroup.style.display = 'block';
        }
        splitPng();
    });

    rowsInput.addEventListener('input', splitPng);
    colsInput.addEventListener('input', splitPng);

    function splitPng() {
        if (!originalImg) return;

        const numRows = Math.max(1, parseInt(rowsInput.value) || 1);
        const numCols = Math.max(1, parseInt(colsInput.value) || 1);

        const w = originalImg.naturalWidth;
        const h = originalImg.naturalHeight;

        const tileW = Math.floor(w / numCols);
        const tileH = Math.floor(h / numRows);

        tileCountSpan.textContent = `${numRows * numCols} Tiles`;
        tileDimensionSpan.textContent = `Tile size: ${tileW} \u00D7 ${tileH} px`;

        tilesGrid.style.gridTemplateColumns = `repeat(auto-fit, minmax(130px, 1fr))`;
        tilesGrid.innerHTML = '';
        generatedTiles = [];

        const baseName = originalFile.name.replace(/\.[^/.]+$/, "");

        for (let r = 0; r < numRows; r++) {
            for (let c = 0; c < numCols; c++) {
                const canvas = document.createElement('canvas');
                canvas.width = tileW;
                canvas.height = tileH;
                const ctx = canvas.getContext('2d');

                const sx = c * tileW;
                const sy = r * tileH;

                ctx.drawImage(originalImg, sx, sy, tileW, tileH, 0, 0, tileW, tileH);

                const tileFileName = `${baseName}_r${r+1}_c${c+1}.png`;

                canvas.toBlob(function(blob) {
                    const url = URL.createObjectURL(blob);
                    generatedTiles.push({ blob, name: tileFileName, url });

                    const card = document.createElement('div');
                    card.className = 'tileCard';
                    card.innerHTML = `
                        <div class="tileImgBox">
                            <img src="${url}" alt="Tile R${r+1}C${c+1}">
                        </div>
                        <div style="font-size: 11px; font-weight: 700; color: #475569; margin-bottom: 6px;">Row ${r+1}, Col ${c+1}</div>
                        <button type="button" class="tileDownloadBtn" onclick="downloadSingleTile('${url}', '${tileFileName}')">
                            <i class="fas fa-download"></i> Save Tile
                        </button>
                    `;
                    tilesGrid.appendChild(card);
                }, 'image/png');
            }
        }
    }

    window.downloadSingleTile = function(url, fileName) {
        const a = document.createElement('a');
        a.href = url;
        a.download = fileName;
        a.click();
    };

    downloadZipBtn.addEventListener('click', function() {
        if (generatedTiles.length === 0) return;

        const zip = new JSZip();
        const baseName = originalFile.name.replace(/\.[^/.]+$/, "");

        generatedTiles.forEach(tile => {
            zip.file(tile.name, tile.blob);
        });

        downloadZipBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Bundling ZIP...';

        zip.generateAsync({ type: 'blob' }).then(function(content) {
            const a = document.createElement('a');
            a.href = URL.createObjectURL(content);
            a.download = `${baseName}_tiles.zip`;
            a.click();
            downloadZipBtn.innerHTML = '<i class="fas fa-file-zipper"></i> Download All Slices as ZIP';
        });
    });
});
</script>
@endsection
