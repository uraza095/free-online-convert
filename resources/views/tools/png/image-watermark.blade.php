@extends('layouts.app', ['title' => ($tool['label'] ?? 'Image Watermark') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .formInputText {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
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

        .tabContainer {
            display: flex;
            gap: 8px;
            margin-bottom: 14px;
        }

        .tabBtn {
            flex-grow: 1;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 8px;
            padding: 8px;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            text-align: center;
            transition: all 0.2s ease;
        }

        .tabBtn.active {
            border-color: #10b981;
            background: #d1fae5;
            color: #065f46;
        }

        .colorRow {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .colorInput {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            width: 40px;
            height: 38px;
            cursor: pointer;
            padding: 2px;
            background: #ffffff;
        }

        .logoDropzone {
            border: 2px dashed #cbd5e1;
            border-radius: 10px;
            padding: 20px;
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
        <h1 class="toolTitle">{{ $tool['label'] ?? 'Image Watermark' }}</h1>
        <p class="toolSub">Add text or logo watermarks to your PNG images securely in your browser. Fully customizable opacity, size, and layout.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-copyright"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your target photo here</div>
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
                        <i class="fas fa-arrow-left"></i> Change file
                    </button>
                </div>

                <div class="workspaceLayout">
                    <!-- Preview Canvas -->
                    <div class="previewFrameSection">
                        <div class="previewCanvasContainer" id="canvasFrame">
                            <canvas id="previewCanvas"></canvas>
                        </div>
                    </div>

                    <!-- Watermark configurations -->
                    <div class="controlsSection">
                        <div class="controlsCard">
                            <span class="cardTitle"><i class="fas fa-copyright"></i> Watermark Type</span>
                            <div class="tabContainer">
                                <div class="tabBtn active" id="textTabBtn">Text</div>
                                <div class="tabBtn" id="logoTabBtn">Logo/Image</div>
                            </div>

                            <!-- Text Watermark Options -->
                            <div id="textOptionsGroup">
                                <div class="formGroup">
                                    <label class="formLabel" for="watermarkText">Custom Text</label>
                                    <input type="text" id="watermarkText" class="formInputText" value="CONFIDENTIAL">
                                </div>
                                <div class="formGroup">
                                    <label class="formLabel" for="textColor">Text Color</label>
                                    <div class="colorRow">
                                        <input type="color" id="textColor" class="colorInput" value="#ffffff">
                                        <input type="text" id="textColorHex" class="formInputText" style="flex-grow:1;" value="#ffffff">
                                    </div>
                                </div>
                                <div class="formGroup">
                                    <label class="formLabel" for="fontFamily">Font Family</label>
                                    <select id="fontFamily" class="formSelect">
                                        <option value="Arial, sans-serif" selected>Sans Serif (Arial)</option>
                                        <option value="'Times New Roman', serif">Serif (Times New Roman)</option>
                                        <option value="'Courier New', monospace">Monospace (Courier)</option>
                                        <option value="'Brush Script MT', cursive">Cursive Handwriting</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Logo Watermark Options -->
                            <div id="logoOptionsGroup" style="display: none;">
                                <div class="formGroup">
                                    <label class="formLabel">Upload Logo Image</label>
                                    <label for="logoFileInput" class="logoDropzone" id="logoDropzone">
                                        <i class="fas fa-upload" style="color: #10b981; margin-bottom: 6px;"></i><br>
                                        <span id="logoFileName" style="font-size: 12px; font-weight: 700; color: #475569;">Select Logo Image (PNG)</span>
                                    </label>
                                    <input type="file" id="logoFileInput" accept=".png,.jpg,.jpeg,.webp" style="display:none;">
                                </div>
                            </div>
                        </div>

                        <!-- Placement & Customization -->
                        <div class="controlsCard">
                            <span class="cardTitle"><i class="fas fa-sliders-h"></i> Positioning & Styling</span>
                            
                            <div class="formGroup">
                                <label class="formLabel" for="watermarkLayout">Placement Layout</label>
                                <select id="watermarkLayout" class="formSelect">
                                    <option value="center" selected>Center</option>
                                    <option value="topLeft">Top Left</option>
                                    <option value="topRight">Top Right</option>
                                    <option value="bottomLeft">Bottom Left</option>
                                    <option value="bottomRight">Bottom Right</option>
                                    <option value="tiled">Tiled (Repeated Grid)</option>
                                    <option value="custom">Custom Position (Drag on Image)</option>
                                </select>
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="watermarkSize">Scale Size: <span id="sizeVal">15</span>%</label>
                                <input type="range" id="watermarkSize" class="formRange" min="5" max="100" value="15">
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="watermarkOpacity">Opacity: <span id="opacityVal">40</span>%</label>
                                <input type="range" id="watermarkOpacity" class="formRange" min="5" max="100" value="40">
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="watermarkRotate">Rotate Angle: <span id="rotateVal">0</span>°</label>
                                <input type="range" id="watermarkRotate" class="formRange" min="-180" max="180" value="0">
                            </div>
                        </div>

                        <!-- Download Output -->
                        <button type="button" class="downloadBtn" id="downloadBtn">
                            <i class="fas fa-download"></i> Download Watermarked Image
                        </button>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <button type="button" class="resetBtn" id="resetBtn">Watermark Another Image</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle">Loading Image...</div>
            <div class="progressText">Analyzing dimensions and preparing preview canvas.</div>
        </div>
    </div>

    <script>
        // State
        let sourceFile = null;
        let originalImg = null;
        
        let watermarkType = 'text'; // 'text' or 'logo'
        let logoImg = null;
        let logoFileNameText = 'Select Logo Image (PNG)';

        // Custom coordinates (offset percentages from center)
        let customPercentX = 50;
        let customPercentY = 50;
        let isDragging = false;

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

        // Tab buttons
        const textTabBtn = document.getElementById('textTabBtn');
        const logoTabBtn = document.getElementById('logoTabBtn');
        const textOptionsGroup = document.getElementById('textOptionsGroup');
        const logoOptionsGroup = document.getElementById('logoOptionsGroup');

        // Text Controls
        const watermarkText = document.getElementById('watermarkText');
        const textColor = document.getElementById('textColor');
        const textColorHex = document.getElementById('textColorHex');
        const fontFamily = document.getElementById('fontFamily');

        // Logo Controls
        const logoFileInput = document.getElementById('logoFileInput');
        const logoDropzone = document.getElementById('logoDropzone');
        const logoFileName = document.getElementById('logoFileName');

        // Config Controls
        const watermarkLayout = document.getElementById('watermarkLayout');
        const watermarkSize = document.getElementById('watermarkSize');
        const sizeVal = document.getElementById('sizeVal');
        const watermarkOpacity = document.getElementById('watermarkOpacity');
        const opacityVal = document.getElementById('opacityVal');
        const watermarkRotate = document.getElementById('watermarkRotate');
        const rotateVal = document.getElementById('rotateVal');

        const changeFileBtn = document.getElementById('changeFileBtn');
        const resetBtn = document.getElementById('resetBtn');
        const downloadBtn = document.getElementById('downloadBtn');

        // Select inputs change listeners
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

                    // Default values
                    customPercentX = 50;
                    customPercentY = 50;

                    // Update rendering
                    drawWatermark();
                };
                originalImg.onerror = () => {
                    showLoader(false);
                    showAlert('Could not load target photo.');
                };
                originalImg.src = e.target.result;
            };
            reader.onerror = () => {
                showLoader(false);
                showAlert('Failed to read file.');
            };
            reader.readAsDataURL(file);
        }

        // Tab selection
        textTabBtn.addEventListener('click', () => {
            watermarkType = 'text';
            textTabBtn.classList.add('active');
            logoTabBtn.classList.remove('active');
            textOptionsGroup.style.display = 'block';
            logoOptionsGroup.style.display = 'none';
            drawWatermark();
        });

        logoTabBtn.addEventListener('click', () => {
            watermarkType = 'logo';
            logoTabBtn.classList.add('active');
            textTabBtn.classList.remove('active');
            logoOptionsGroup.style.display = 'block';
            textOptionsGroup.style.display = 'none';
            drawWatermark();
        });

        // Color Sync
        textColor.addEventListener('input', (e) => {
            textColorHex.value = e.target.value;
            drawWatermark();
        });

        textColorHex.addEventListener('input', (e) => {
            if (e.target.value.match(/^#[0-9A-F]{6}$/i)) {
                textColor.value = e.target.value;
                drawWatermark();
            }
        });

        // Text & configurations listeners
        [watermarkText, fontFamily, watermarkLayout].forEach(control => {
            control.addEventListener('input', drawWatermark);
        });

        watermarkSize.addEventListener('input', (e) => {
            sizeVal.textContent = e.target.value;
            drawWatermark();
        });

        watermarkOpacity.addEventListener('input', (e) => {
            opacityVal.textContent = e.target.value;
            drawWatermark();
        });

        watermarkRotate.addEventListener('input', (e) => {
            rotateVal.textContent = e.target.value;
            drawWatermark();
        });

        // Logo upload processing
        logoDropzone.addEventListener('click', () => logoFileInput.click());
        logoFileInput.addEventListener('change', (e) => {
            const files = e.target.files;
            if (files.length === 0) return;
            
            const file = files[0];
            logoFileName.textContent = file.name;

            const reader = new FileReader();
            reader.onload = function(evt) {
                logoImg = new Image();
                logoImg.onload = function() {
                    drawWatermark();
                };
                logoImg.src = evt.target.result;
            };
            reader.readAsDataURL(file);
        });

        // Drag-and-drop custom positioning
        canvasFrame.addEventListener('mousedown', (e) => {
            if (watermarkLayout.value !== 'custom' || !originalImg) return;
            isDragging = true;
            updateCustomCoordinates(e);
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            updateCustomCoordinates(e);
        });

        window.addEventListener('mouseup', () => {
            isDragging = false;
        });

        function updateCustomCoordinates(e) {
            const rect = previewCanvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            customPercentX = Math.min(100, Math.max(0, (x / rect.width) * 100));
            customPercentY = Math.min(100, Math.max(0, (y / rect.height) * 100));

            drawWatermark();
        }

        // Draw Watermark Canvas logic
        function drawWatermark() {
            if (!originalImg) return;

            const width = originalImg.naturalWidth;
            const height = originalImg.naturalHeight;

            previewCanvas.width = width;
            previewCanvas.height = height;

            ctx.clearRect(0, 0, width, height);
            ctx.drawImage(originalImg, 0, 0);

            // Watermark details
            const opacity = parseFloat(watermarkOpacity.value) / 100;
            const scale = parseFloat(watermarkSize.value) / 100;
            const angleRad = (parseInt(watermarkRotate.value) * Math.PI) / 180;
            const layout = watermarkLayout.value;

            ctx.save();
            ctx.globalAlpha = opacity;

            // Dimensions/Bound details for watermark
            let wmWidth = 0;
            let wmHeight = 0;

            if (watermarkType === 'text') {
                const fontSize = Math.round(width * scale * 0.5); // size relative to canvas width
                ctx.font = `bold ${fontSize}px ${fontFamily.value}`;
                const textMetric = ctx.measureText(watermarkText.value);
                wmWidth = textMetric.width;
                wmHeight = fontSize;
            } else if (watermarkType === 'logo' && logoImg) {
                wmWidth = width * scale;
                wmHeight = logoImg.naturalHeight * (wmWidth / logoImg.naturalWidth);
            } else {
                ctx.restore();
                return; // Logo type without uploaded logo
            }

            // Function to draw watermark centered on target coordinates
            function drawAt(x, y) {
                ctx.save();
                ctx.translate(x, y);
                ctx.rotate(angleRad);

                if (watermarkType === 'text') {
                    ctx.fillStyle = textColor.value;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(watermarkText.value, 0, 0);
                } else if (watermarkType === 'logo' && logoImg) {
                    ctx.drawImage(logoImg, -wmWidth / 2, -wmHeight / 2, wmWidth, wmHeight);
                }
                ctx.restore();
            }

            if (layout === 'tiled') {
                // Tiled Layout: draw repeated rows and columns
                const stepX = wmWidth * 2.5;
                const stepY = wmHeight * 2.5;

                for (let y = stepY / 2; y < height; y += stepY) {
                    for (let x = stepX / 2; x < width; x += stepX) {
                        drawAt(x, y);
                    }
                }
            } else {
                // Single layout placement calculations
                let drawX = width / 2;
                let drawY = height / 2;
                const pad = Math.max(20, width * 0.05); // Margin padding

                if (layout === 'topLeft') {
                    drawX = pad + wmWidth / 2;
                    drawY = pad + wmHeight / 2;
                } else if (layout === 'topRight') {
                    drawX = width - pad - wmWidth / 2;
                    drawY = pad + wmHeight / 2;
                } else if (layout === 'bottomLeft') {
                    drawX = pad + wmWidth / 2;
                    drawY = height - pad - wmHeight / 2;
                } else if (layout === 'bottomRight') {
                    drawX = width - pad - wmWidth / 2;
                    drawY = height - pad - wmHeight / 2;
                } else if (layout === 'custom') {
                    drawX = (customPercentX / 100) * width;
                    drawY = (customPercentY / 100) * height;
                }

                drawAt(drawX, drawY);
            }

            ctx.restore();
        }

        downloadBtn.addEventListener('click', () => {
            if (!originalImg || !sourceFile) return;

            previewCanvas.toBlob((blob) => {
                if (blob) {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    const baseName = sourceFile.name.replace(/\.png$/i, '');
                    a.download = `${baseName}_watermarked.png`;
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(() => {
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    }, 100);
                } else {
                    showAlert('Error generating watermarked PNG.');
                }
            }, 'image/png');
        });

        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);

        function resetTool() {
            sourceFile = null;
            originalImg = null;
            logoImg = null;
            logoFileName.textContent = 'Select Logo Image (PNG)';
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
