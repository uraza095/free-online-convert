@extends('layouts.app', ['title' => ($tool['label'] ?? 'Extract PNG Color Palette') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .toolWrap {
            max-width: 950px;
            margin: 0 auto;
        }

        .toolHeader {
            text-align: center;
            margin-bottom: 32px;
        }

        .toolTitle {
            font-family: 'Outfit', sans-serif;
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0 0 12px 0;
        }

        .toolSub {
            font-size: 15px;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .toolCard {
            background: var(--card-bg);
            border: 1px solid rgba(16, 185, 129, 0.15);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.04);
            transition: all 0.3s ease;
        }

        /* Drop Zone */
        .dropzone {
            display: block;
            border: 2px dashed #a7f3d0;
            border-radius: 18px;
            padding: 48px 24px;
            text-align: center;
            background: #f0fdf4;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .dropzone:hover {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.05);
        }

        .dropzone.dragover {
            border-color: #059669;
            background: rgba(5, 150, 105, 0.08);
            transform: scale(0.995);
        }

        .uploadIcon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            transition: all 0.3s ease;
        }

        .dropzone:hover .uploadIcon {
            transform: translateY(-4px);
            background: linear-gradient(135deg, #a7f3d0 0%, #34d399 100%);
        }

        .uploadIcon i {
            font-size: 30px;
            color: #059669;
        }

        .uploadTitle {
            font-size: 16px;
            font-weight: 700;
            color: #064e3b;
            margin-bottom: 6px;
        }

        .uploadLimit {
            font-size: 13px;
            color: #047857;
        }

        #fileInput {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
            opacity: 0;
        }

        /* Alert */
        .toolAlert {
            display: none;
            align-items: center;
            gap: 12px;
            background: #fef2f2;
            border: 1px solid #fee2e2;
            border-radius: 12px;
            padding: 14px 18px;
            color: #991b1b;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .toolAlert i {
            font-size: 16px;
        }

        /* Workspace */
        .workspaceContainer {
            display: none;
            margin-top: 24px;
            animation: fadeIn 0.4s ease-out;
        }

        .fileInfoBar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .fileInfoBadge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 13px;
            color: #475569;
            font-weight: 600;
        }

        .fileInfoBadge i {
            color: #10b981;
        }

        .changeFileBtn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            margin-left: auto;
        }

        .changeFileBtn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .paletteLayout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 32px;
        }

        .imageFrameSection {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 280px;
        }

        .previewImg {
            max-width: 100%;
            max-height: 320px;
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><rect width="10" height="10" fill="%23f1f5f9"/><rect x="10" y="10" width="10" height="10" fill="%23f1f5f9"/></svg>');
            background-color: #ffffff;
            padding: 4px;
        }

        .palettePanelSection {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .optionsRow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 12px 18px;
        }

        .optionLabel {
            font-weight: 700;
            font-size: 14px;
            color: #334155;
        }

        .colorCountSelect {
            padding: 6px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            background: #ffffff;
            font-weight: 600;
            color: #475569;
        }

        .colorCardsGrid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 16px;
        }

        .colorCard {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
            transition: all 0.2s ease;
        }

        .colorCard:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.06);
        }

        .colorSwatch {
            height: 90px;
            width: 100%;
            position: relative;
        }

        .colorMeta {
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .hexValue {
            font-family: monospace;
            font-weight: 700;
            font-size: 13.5px;
            color: #334155;
            text-align: center;
        }

        .copyGroup {
            display: flex;
            justify-content: center;
            gap: 6px;
        }

        .copyMiniBtn {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 11px;
            color: #475569;
            transition: all 0.2s ease;
        }

        .copyMiniBtn:hover {
            background: #e2e8f0;
            color: #0f172a;
            border-color: #94a3b8;
        }

        .copyMiniBtn.success {
            background: #d1fae5;
            border-color: #86efac;
            color: #065f46;
        }

        /* Export Palette Actions */
        .exportSection {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .exportTitle {
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .exportBtnRow {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .exportBtn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .exportBtn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .resetBtn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 12px;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 12px;
            align-self: center;
        }

        .resetBtn:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        /* Loader Overlay */
        .progressOverlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1000;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .progressBox {
            background: #ffffff;
            border-radius: 24px;
            padding: 32px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid #f1f5f9;
            border-top: 4px solid #10b981;
            border-radius: 50%;
            margin: 0 auto 20px auto;
            animation: spin 1s linear infinite;
        }

        .progressTitle {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .progressText {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .paletteLayout {
                grid-template-columns: 1fr;
            }

            .fileInfoBar {
                flex-direction: column;
                align-items: flex-start;
            }

            .changeFileBtn {
                margin-left: 0;
            }
        }
    </style>

    <div class="toolWrap">
        <h1 class="toolTitle">{{ $tool['label'] ?? 'Extract PNG Color Palette' }}</h1>
        <p class="toolSub">Analyze your PNG images and extract a beautiful color palette of dominant shades directly in your web browser.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PNG image here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="fileInput" accept=".png">
            </div>

            <!-- Workspace Panel -->
            <div id="workspacePanel" class="workspaceContainer">
                <div class="fileInfoBar">
                    <div class="fileInfoBadge">
                        <i class="fas fa-file-image"></i>
                        <span id="fileNameText">image.png</span>
                    </div>
                    <div class="fileInfoBadge">
                        <i class="fas fa-weight-hanging"></i>
                        <span id="fileSizeText">0 KB</span>
                    </div>
                    <div class="fileInfoBadge">
                        <i class="fas fa-expand"></i>
                        <span id="dimensionsText">0 x 0</span>
                    </div>
                    <button type="button" class="changeFileBtn" id="changeFileBtn">
                        <i class="fas fa-arrow-left"></i> Change file
                    </button>
                </div>

                <div class="paletteLayout">
                    <!-- Image Preview Frame -->
                    <div class="imageFrameSection">
                        <img id="previewImg" class="previewImg" src="" alt="Preview">
                    </div>

                    <!-- Extracted Palette Workspace -->
                    <div class="palettePanelSection">
                        <div class="optionsRow">
                            <span class="optionLabel">Number of Colors to Extract</span>
                            <select id="colorCountSelect" class="colorCountSelect">
                                <option value="5">5 Colors</option>
                                <option value="8" selected>8 Colors</option>
                                <option value="10">10 Colors</option>
                                <option value="12">12 Colors</option>
                            </select>
                        </div>

                        <!-- Rendered Palette Grid -->
                        <div class="colorCardsGrid" id="colorCardsGrid">
                            <!-- Cards go here dynamically -->
                        </div>

                        <!-- Exporting Options -->
                        <div class="exportSection">
                            <span class="exportTitle">Export Palette</span>
                            <div class="exportBtnRow">
                                <button type="button" class="exportBtn" id="exportJsonBtn">
                                    <i class="fas fa-file-code"></i> JSON Array
                                </button>
                                <button type="button" class="exportBtn" id="exportCssBtn">
                                    <i class="fas fa-css3-alt"></i> CSS Variables
                                </button>
                                <button type="button" class="exportBtn" id="exportTextBtn">
                                    <i class="fas fa-file-alt"></i> Text Codes
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <button type="button" class="resetBtn" id="resetBtn">Analyze Another Image</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle">Analyzing Image...</div>
            <div class="progressText">Processing pixels and calculating dominant shades.</div>
        </div>
    </div>

    <script>
        // State
        let sourceFile = null;
        let originalImg = null;
        let extractedColors = [];

        // Elements
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('fileInput');
        const uploadPanel = document.getElementById('uploadPanel');
        const workspacePanel = document.getElementById('workspacePanel');
        const toolAlert = document.getElementById('toolAlert');
        const toolAlertMsg = document.getElementById('toolAlertMsg');
        const progressOverlay = document.getElementById('progressOverlay');
        const fileNameText = document.getElementById('fileNameText');
        const fileSizeText = document.getElementById('fileSizeText');
        const dimensionsText = document.getElementById('dimensionsText');
        
        const previewImg = document.getElementById('previewImg');
        const colorCountSelect = document.getElementById('colorCountSelect');
        const colorCardsGrid = document.getElementById('colorCardsGrid');
        
        const changeFileBtn = document.getElementById('changeFileBtn');
        const resetBtn = document.getElementById('resetBtn');
        
        const exportJsonBtn = document.getElementById('exportJsonBtn');
        const exportCssBtn = document.getElementById('exportCssBtn');
        const exportTextBtn = document.getElementById('exportTextBtn');

        // File Selection listeners
        fileInput.addEventListener('change', handleFileSelection);

        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropzone.classList.remove('dragover');
            }, false);
        });

        dropzone.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            if (files.length > 0) processFile(files[0]);
        });

        function handleFileSelection(e) {
            if (e.target.files.length > 0) {
                processFile(e.target.files[0]);
            }
            fileInput.value = '';
        }

        function processFile(file) {
            showAlert('');

            if (file.type !== 'image/png' && !file.name.toLowerCase().endsWith('.png')) {
                showAlert('Please select a valid PNG image.');
                return;
            }

            sourceFile = file;
            fileNameText.textContent = file.name;
            fileSizeText.textContent = formatBytes(file.size);

            showLoader(true);

            const reader = new FileReader();
            reader.onload = function(e) {
                originalImg = new Image();
                originalImg.onload = function() {
                    dimensionsText.textContent = `${originalImg.naturalWidth} x ${originalImg.naturalHeight} px`;
                    previewImg.src = originalImg.src;
                    
                    showLoader(false);
                    showPanel('workspace');
                    
                    // Run palette extraction
                    performExtraction();
                };
                originalImg.onerror = () => {
                    showLoader(false);
                    showAlert('Could not load image dimensions.');
                };
                originalImg.src = e.target.result;
            };
            reader.onerror = () => {
                showLoader(false);
                showAlert('Failed to read image file.');
            };
            reader.readAsDataURL(file);
        }

        colorCountSelect.addEventListener('change', () => {
            if (originalImg) performExtraction();
        });

        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);

        function performExtraction() {
            if (!originalImg) return;
            
            const colorCount = parseInt(colorCountSelect.value);
            extractedColors = extractPalette(originalImg, colorCount);
            
            renderPalette();
        }

        // Palette Extraction Quantization Algorithm
        function extractPalette(img, colorCount = 8) {
            const canvas = document.createElement('canvas');
            const maxDim = 100;
            let width = img.naturalWidth;
            let height = img.naturalHeight;
            
            if (width > height) {
                if (width > maxDim) {
                    height = Math.round(height * (maxDim / width));
                    width = maxDim;
                }
            } else {
                if (height > maxDim) {
                    width = Math.round(width * (maxDim / height));
                    height = maxDim;
                }
            }
            
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, width, height);
            const imgData = ctx.getImageData(0, 0, width, height).data;

            const colorMap = {};
            for (let i = 0; i < imgData.length; i += 4) {
                const r = imgData[i];
                const g = imgData[i+1];
                const b = imgData[i+2];
                const a = imgData[i+3];
                // Ignore transparent / near transparent pixels
                if (a < 50) continue;

                // Quantize to group similar colors (round to nearest 16)
                const qr = Math.round(r / 16) * 16;
                const qg = Math.round(g / 16) * 16;
                const qb = Math.round(b / 16) * 16;
                const key = `${qr},${qg},${qb}`;

                if (colorMap[key]) {
                    colorMap[key].count++;
                    colorMap[key].r += r;
                    colorMap[key].g += g;
                    colorMap[key].b += b;
                } else {
                    colorMap[key] = { count: 1, r, g, b };
                }
            }

            const colors = Object.values(colorMap).map(c => {
                const r = Math.round(c.r / c.count);
                const g = Math.round(c.g / c.count);
                const b = Math.round(c.b / c.count);
                return {
                    r, g, b,
                    hex: rgbToHex(r, g, b),
                    count: c.count
                };
            });

            colors.sort((a, b) => b.count - a.count);

            const palette = [];
            const minDistance = 45; // Euclidean threshold to ensure distinction
            
            for (const color of colors) {
                if (palette.length >= colorCount) break;
                
                let tooClose = false;
                for (const p of palette) {
                    const dist = Math.sqrt(
                        Math.pow(color.r - p.r, 2) +
                        Math.pow(color.g - p.g, 2) +
                        Math.pow(color.b - p.b, 2)
                    );
                    if (dist < minDistance) {
                        tooClose = true;
                        break;
                    }
                }
                if (!tooClose) {
                    palette.push(color);
                }
            }

            // Backfill if threshold filtering leaves too few colors
            if (palette.length < colorCount) {
                for (const color of colors) {
                    if (palette.length >= colorCount) break;
                    if (!palette.some(p => p.hex === color.hex)) {
                        palette.push(color);
                    }
                }
            }

            return palette;
        }

        function renderPalette() {
            colorCardsGrid.innerHTML = '';
            
            extractedColors.forEach((color, index) => {
                const card = document.createElement('div');
                card.className = 'colorCard';
                
                card.innerHTML = `
                    <div class="colorSwatch" style="background-color: ${color.hex}"></div>
                    <div class="colorMeta">
                        <div class="hexValue">${color.hex}</div>
                        <div class="copyGroup">
                            <button type="button" class="copyMiniBtn" title="Copy HEX code" onclick="copyValue('${color.hex}', this)">
                                HEX
                            </button>
                            <button type="button" class="copyMiniBtn" title="Copy RGB code" onclick="copyValue('rgb(${color.r}, ${color.g}, ${color.b})', this)">
                                RGB
                            </button>
                        </div>
                    </div>
                `;
                colorCardsGrid.appendChild(card);
            });
        }

        function rgbToHex(r, g, b) {
            const toHex = (c) => {
                const hex = c.toString(16);
                return hex.length === 1 ? '0' + hex : hex;
            };
            return '#' + toHex(r) + toHex(g) + toHex(b);
        }

        window.copyValue = function(val, btn) {
            navigator.clipboard.writeText(val).then(() => {
                const prevText = btn.textContent;
                btn.textContent = 'Copied';
                btn.classList.add('success');
                setTimeout(() => {
                    btn.textContent = prevText;
                    btn.classList.remove('success');
                }, 1500);
            }).catch(() => {
                // Fallback
                const input = document.createElement('input');
                input.value = val;
                document.body.appendChild(input);
                input.select();
                document.execCommand('copy');
                document.body.removeChild(input);
                
                const prevText = btn.textContent;
                btn.textContent = 'Copied';
                btn.classList.add('success');
                setTimeout(() => {
                    btn.textContent = prevText;
                    btn.classList.remove('success');
                }, 1500);
            });
        };

        // Export Actions
        exportJsonBtn.addEventListener('click', () => {
            if (extractedColors.length === 0) return;
            const hexes = extractedColors.map(c => c.hex);
            const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(hexes, null, 4));
            downloadFile(dataStr, 'color-palette.json');
        });

        exportCssBtn.addEventListener('click', () => {
            if (extractedColors.length === 0) return;
            let cssVars = ":root {\n";
            extractedColors.forEach((color, index) => {
                cssVars += `  --color-dominant-${index + 1}: ${color.hex};\n`;
            });
            cssVars += "}";
            const dataStr = "data:text/css;charset=utf-8," + encodeURIComponent(cssVars);
            downloadFile(dataStr, 'palette-variables.css');
        });

        exportTextBtn.addEventListener('click', () => {
            if (extractedColors.length === 0) return;
            let txtContent = "";
            extractedColors.forEach((color, index) => {
                txtContent += `Color ${index + 1}: HEX: ${color.hex} | RGB: rgb(${color.r}, ${color.g}, ${color.b})\n`;
            });
            const dataStr = "data:text/plain;charset=utf-8," + encodeURIComponent(txtContent);
            downloadFile(dataStr, 'color-codes.txt');
        });

        function downloadFile(uri, name) {
            const link = document.createElement("a");
            link.setAttribute("href", uri);
            link.setAttribute("download", name);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function resetTool() {
            sourceFile = null;
            originalImg = null;
            extractedColors = [];
            previewImg.src = '';
            colorCardsGrid.innerHTML = '';
            
            showPanel('upload');
            showAlert('');
        }

        function showPanel(panelName) {
            uploadPanel.style.display = panelName === 'upload' ? 'block' : 'none';
            workspacePanel.style.display = panelName === 'workspace' ? 'block' : 'none';
        }

        function showAlert(msg) {
            if (msg) {
                toolAlertMsg.textContent = msg;
                toolAlert.style.display = 'flex';
            } else {
                toolAlert.style.display = 'none';
            }
        }

        function showLoader(show) {
            progressOverlay.style.display = show ? 'flex' : 'none';
        }

        function formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }
    </script>
@endsection
