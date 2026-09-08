@extends('layouts.app', ['title' => ($tool['label'] ?? 'Image Overlay') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .toolWrap {
            max-width: 1000px;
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

        /* Workspace Panels */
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

        .workspaceLayout {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 32px;
        }

        .previewFrameSection {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 400px;
            overflow: auto;
            position: relative;
        }

        .previewCanvasContainer {
            position: relative;
            max-width: 100%;
            cursor: move;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-radius: 8px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><rect width="10" height="10" fill="%23f1f5f9"/><rect x="10" y="10" width="10" height="10" fill="%23f1f5f9"/></svg>');
            background-color: #ffffff;
        }

        #previewCanvas {
            max-width: 100%;
            display: block;
        }

        .controlsSection {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .controlsCard {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            background: #f8fafc;
        }

        .cardTitle {
            font-weight: 800;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cardTitle i {
            color: #10b981;
        }

        .formGroup {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 14px;
        }

        .formGroup:last-child {
            margin-bottom: 0;
        }

        .formLabel {
            font-weight: 700;
            font-size: 12.5px;
            color: #475569;
            display: flex;
            justify-content: space-between;
        }

        .formSelect, .formRange {
            width: 100%;
        }

        .formSelect {
            padding: 8px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #ffffff;
            outline: none;
            font-weight: 600;
            color: #475569;
        }

        .formRange {
            -webkit-appearance: none;
            height: 6px;
            background: #cbd5e1;
            border-radius: 3px;
            outline: none;
        }

        .formRange::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #10b981;
            cursor: pointer;
        }

        .logoDropzone {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 24px 12px;
            text-align: center;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .logoDropzone:hover {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .downloadBtn {
            border: 0;
            border-radius: 14px;
            padding: 14px 20px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
            margin-top: 10px;
        }

        .downloadBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.35);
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
            .workspaceLayout {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="toolWrap">
        <h1 class="toolTitle">{{ $tool['label'] ?? 'Image Overlay' }}</h1>
        <p class="toolSub">Overlay a logo or second image on top of a base photo. Blend styles, drag to position, and download securely.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your Base Image here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="fileInput" accept=".png,.jpg,.jpeg,.webp">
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
                        <span id="dimensionsText">0 x 0 px</span>
                    </div>
                    <button type="button" class="changeFileBtn" id="changeFileBtn">
                        <i class="fas fa-arrow-left"></i> Change base
                    </button>
                </div>

                <div class="workspaceLayout">
                    <!-- Preview Canvas container -->
                    <div class="previewFrameSection">
                        <div class="previewCanvasContainer" id="canvasFrame">
                            <canvas id="previewCanvas"></canvas>
                        </div>
                    </div>

                    <!-- Overlay settings cards -->
                    <div class="controlsSection">
                        <div class="controlsCard">
                            <span class="cardTitle"><i class="fas fa-image"></i> Select Overlay Image</span>
                            <div class="formGroup">
                                <label for="overlayFileInput" class="logoDropzone" id="logoDropzone">
                                    <i class="fas fa-upload" style="color: #10b981; margin-bottom: 6px;"></i><br>
                                    <span id="logoFileName" style="font-size: 12px; font-weight: 700; color: #475569;">Select Overlay/Logo Image</span>
                                </label>
                                <input type="file" id="overlayFileInput" accept=".png,.jpg,.jpeg,.webp" style="display:none;">
                            </div>
                        </div>

                        <div class="controlsCard">
                            <span class="cardTitle"><i class="fas fa-sliders-h"></i> Positioning & Effects</span>
                            
                            <div class="formGroup">
                                <label class="formLabel" for="blendMode">Blend Mode</label>
                                <select id="blendMode" class="formSelect">
                                    <option value="source-over" selected>Normal</option>
                                    <option value="multiply">Multiply</option>
                                    <option value="screen">Screen</option>
                                    <option value="overlay">Overlay</option>
                                    <option value="darken">Darken</option>
                                    <option value="lighten">Lighten</option>
                                    <option value="color-dodge">Color Dodge</option>
                                    <option value="color-burn">Color Burn</option>
                                    <option value="difference">Difference</option>
                                    <option value="exclusion">Exclusion</option>
                                </select>
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="overlaySize">
                                    <span>Overlay Scale</span>
                                    <span id="sizeVal">30%</span>
                                </label>
                                <input type="range" id="overlaySize" class="formRange" min="5" max="100" value="30">
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="overlayOpacity">
                                    <span>Opacity</span>
                                    <span id="opacityVal">100%</span>
                                </label>
                                <input type="range" id="overlayOpacity" class="formRange" min="5" max="100" value="100">
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="overlayRotate">
                                    <span>Rotate Angle</span>
                                    <span id="rotateVal">0°</span>
                                </label>
                                <input type="range" id="overlayRotate" class="formRange" min="-180" max="180" value="0">
                            </div>
                        </div>

                        <!-- Action -->
                        <button type="button" class="downloadBtn" id="downloadBtn">
                            <i class="fas fa-download"></i> Download Combined Image
                        </button>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <button type="button" class="resetBtn" id="resetBtn">Reset Positions</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle">Loading Photo...</div>
            <div class="progressText">Analyzing dimensions and preparing preview canvas.</div>
        </div>
    </div>

    <script>
        // State
        let sourceFile = null;
        let originalImg = null;
        
        let overlayImg = null;
        let isDragging = false;
        
        let overlayPercentX = 50;
        let overlayPercentY = 50;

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

        const canvasFrame = document.getElementById('canvasFrame');
        const previewCanvas = document.getElementById('previewCanvas');
        const ctx = previewCanvas.getContext('2d');

        const logoFileInput = document.getElementById('overlayFileInput');
        const logoDropzone = document.getElementById('logoDropzone');
        const logoFileName = document.getElementById('logoFileName');

        const blendMode = document.getElementById('blendMode');
        const overlaySize = document.getElementById('overlaySize');
        const sizeVal = document.getElementById('sizeVal');
        const overlayOpacity = document.getElementById('overlayOpacity');
        const opacityVal = document.getElementById('opacityVal');
        const overlayRotate = document.getElementById('overlayRotate');
        const rotateVal = document.getElementById('rotateVal');

        const changeFileBtn = document.getElementById('changeFileBtn');
        const resetBtn = document.getElementById('resetBtn');
        const downloadBtn = document.getElementById('downloadBtn');

        // Selection listeners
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

            if (!file.type.startsWith('image/')) {
                showAlert('Please select a valid image.');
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
                    
                    showLoader(false);
                    showPanel('workspace');
                    
                    // Reset fields
                    overlayImg = null;
                    logoFileName.textContent = 'Select Overlay/Logo Image';
                    overlaySize.value = 30;
                    sizeVal.textContent = '30%';
                    overlayOpacity.value = 100;
                    opacityVal.textContent = '100%';
                    overlayRotate.value = 0;
                    rotateVal.textContent = '0°';
                    blendMode.value = 'source-over';
                    
                    overlayPercentX = 50;
                    overlayPercentY = 50;

                    // Draw base
                    drawComposition();
                };
                originalImg.onerror = () => {
                    showLoader(false);
                    showAlert('Could not load target image.');
                };
                originalImg.src = e.target.result;
            };
            reader.onerror = () => {
                showLoader(false);
                showAlert('Failed to read file.');
            };
            reader.readAsDataURL(file);
        }

        // Overlay file upload
        logoDropzone.addEventListener('click', () => logoFileInput.click());
        logoFileInput.addEventListener('change', (e) => {
            const files = e.target.files;
            if (files.length === 0) return;
            
            const file = files[0];
            logoFileName.textContent = file.name;

            const reader = new FileReader();
            reader.onload = function(evt) {
                overlayImg = new Image();
                overlayImg.onload = function() {
                    drawComposition();
                };
                overlayImg.src = evt.target.result;
            };
            reader.readAsDataURL(file);
        });

        // Config sliders listeners
        blendMode.addEventListener('change', drawComposition);
        
        overlaySize.addEventListener('input', (e) => {
            sizeVal.textContent = e.target.value + '%';
            drawComposition();
        });

        overlayOpacity.addEventListener('input', (e) => {
            opacityVal.textContent = e.target.value + '%';
            drawComposition();
        });

        overlayRotate.addEventListener('input', (e) => {
            rotateVal.textContent = e.target.value + '°';
            drawComposition();
        });

        // Dragging overlay position
        canvasFrame.addEventListener('mousedown', (e) => {
            if (!overlayImg) return;
            isDragging = true;
            updateOverlayPosition(e);
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            updateOverlayPosition(e);
        });

        window.addEventListener('mouseup', () => {
            isDragging = false;
        });

        function updateOverlayPosition(e) {
            const rect = previewCanvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            overlayPercentX = Math.min(100, Math.max(0, (x / rect.width) * 100));
            overlayPercentY = Math.min(100, Math.max(0, (y / rect.height) * 100));

            drawComposition();
        }

        function drawComposition() {
            if (!originalImg) return;

            const w = originalImg.naturalWidth;
            const h = originalImg.naturalHeight;

            previewCanvas.width = w;
            previewCanvas.height = h;

            ctx.clearRect(0, 0, w, h);
            ctx.drawImage(originalImg, 0, 0);

            if (!overlayImg) return;

            const scale = parseFloat(overlaySize.value) / 100;
            const opacity = parseFloat(overlayOpacity.value) / 100;
            const angleRad = (parseInt(overlayRotate.value) * Math.PI) / 180;
            const mode = blendMode.value;

            // Compute size of overlay image
            const ovW = w * scale;
            const ovH = overlayImg.naturalHeight * (ovW / overlayImg.naturalWidth);

            const drawX = (overlayPercentX / 100) * w;
            const drawY = (overlayPercentY / 100) * h;

            ctx.save();
            ctx.globalAlpha = opacity;
            ctx.globalCompositeOperation = mode;

            ctx.translate(drawX, drawY);
            ctx.rotate(angleRad);
            ctx.drawImage(overlayImg, -ovW / 2, -ovH / 2, ovW, ovH);

            ctx.restore();
        }

        downloadBtn.addEventListener('click', () => {
            if (!originalImg || !sourceFile) return;

            previewCanvas.toBlob((blob) => {
                if (blob) {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    const baseName = sourceFile.name.replace(/\.[a-z0-9]+$/i, '');
                    a.download = `${baseName}_overlay.png`;
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(() => {
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    }, 100);
                } else {
                    showAlert('Error generating combined PNG.');
                }
            }, 'image/png');
        });

        changeFileBtn.addEventListener('click', resetTool);
        
        resetBtn.addEventListener('click', () => {
            overlayPercentX = 50;
            overlayPercentY = 50;
            drawComposition();
        });

        function resetTool() {
            sourceFile = null;
            originalImg = null;
            overlayImg = null;
            logoFileName.textContent = 'Select Overlay/Logo Image';
            ctx.clearRect(0, 0, previewCanvas.width, previewCanvas.height);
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
