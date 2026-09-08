@extends('layouts.app', ['title' => ($tool['label'] ?? '600 * 600 pixels Converter') . ' - Free Online Tool', 'platforms' => $platforms])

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

        /* Interactive Canvas Cropper Window */
        .cropperSection {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 400px;
            position: relative;
        }

        .cropperInstructions {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 12px;
            text-align: center;
        }

        .canvasContainer {
            position: relative;
            max-width: 100%;
            max-height: 450px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-radius: 8px;
            background-color: #e2e8f0;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: move;
        }

        #cropperCanvas {
            max-width: 100%;
            max-height: 450px;
            display: block;
        }

        /* Mask/Highlight Overlay indicating Crop bounds */
        .cropTargetOverlay {
            position: absolute;
            border: 2px solid #10b981;
            box-shadow: 0 0 0 9999px rgba(15, 23, 42, 0.6);
            pointer-events: none;
            box-sizing: border-box;
        }

        .cropTargetOverlay::after {
            content: "PASSPORT PHOTO BOUNDS";
            position: absolute;
            bottom: -22px;
            left: 50%;
            transform: translateX(-50%);
            background: #10b981;
            color: #ffffff;
            font-size: 9px;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 4px;
            white-space: nowrap;
        }

        .sidebarSection {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sidebarCard {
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

        .customDimRow {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 6px;
        }

        .customDimInput {
            padding: 6px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            font-weight: 600;
            color: #475569;
        }

        .bgColorsRow {
            display: flex;
            gap: 10px;
            margin-top: 6px;
        }

        .bgColorBadge {
            flex-grow: 1;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 6px;
            font-size: 11px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            text-align: center;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        .bgColorBadge.active {
            border-color: #10b981;
            background: #d1fae5;
            color: #065f46;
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
        <h1 class="toolTitle">{{ $tool['label'] ?? '600 * 600 pixels Converter' }}</h1>
        <p class="toolSub">Create standard-compliant 600 * 600 pixels Converter from your images. Resize, crop, and replace backgrounds locally.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-id-card"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your photo here</div>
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
                    <button type="button" class="changeFileBtn" id="changeFileBtn">
                        <i class="fas fa-arrow-left"></i> Change file
                    </button>
                </div>

                <div class="workspaceLayout">
                    <!-- Crop canvas container -->
                    <div class="cropperSection">
                        <div class="cropperInstructions">Drag the photo to position it. Use the Zoom slider to resize.</div>
                        <div class="canvasContainer" id="canvasFrame">
                            <canvas id="cropperCanvas"></canvas>
                            <div class="cropTargetOverlay" id="cropOverlay"></div>
                        </div>
                    </div>

                    <!-- Sidebar Settings -->
                    <div class="sidebarSection">
                        <!-- Passport Size configuration -->
                        <div class="sidebarCard">
                            <span class="cardTitle"><i class="fas fa-sliders-h"></i> Size Presets</span>
                            
                            <div class="formGroup">
                                <label class="formLabel" for="countryPreset">Country / Document</label>
                                <select id="countryPreset" class="formSelect">
                                    <option value="eu" selected>35mm * 45mm (UK / EU / East Asia)</option>
                                    <option value="us">2 * 2 inch (United States / India)</option>
                                    <option value="inch3x4">3 * 4 inch</option>
                                    <option value="inch4x6">4 * 6 inch</option>
                                    <option value="px600">600 * 600 pixels</option>
                                    <option value="cn">China Passport (33x48mm)</option>
                                    <option value="ca">Canada Document (50x70mm)</option>
                                    <option value="custom">Custom Dimensions...</option>
                                </select>
                            </div>

                            <div class="formGroup" id="customDimGroup" style="display: none;">
                                <label class="formLabel">Custom Physical Size</label>
                                <div class="customDimRow">
                                    <input type="number" id="customWidth" class="customDimInput" placeholder="Width (mm)" value="35">
                                    <input type="number" id="customHeight" class="customDimInput" placeholder="Height (mm)" value="45">
                                </div>
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="zoomInput">Image Zoom</label>
                                <input type="range" id="zoomInput" class="formRange" min="10" max="300" value="100">
                            </div>
                        </div>

                        <!-- Spacing and Background Colors -->
                        <div class="sidebarCard">
                            <span class="cardTitle"><i class="fas fa-palette"></i> Background replacement</span>
                            <div class="formGroup">
                                <label class="formLabel">Standard Backdrop</label>
                                <div class="bgColorsRow">
                                    <div class="bgColorBadge active" data-color="original">Original</div>
                                    <div class="bgColorBadge" data-color="#ffffff">White</div>
                                    <div class="bgColorBadge" data-color="#b9e2f5">Blue</div>
                                    <div class="bgColorBadge" data-color="#e2e8f0">Gray</div>
                                </div>
                            </div>
                        </div>

                        <!-- Grid Sheet Download configuration -->
                        <div class="sidebarCard">
                            <span class="cardTitle"><i class="fas fa-th"></i> Print Layout</span>
                            <div class="formGroup">
                                <label class="formLabel" for="printLayout">Download Format</label>
                                <select id="printLayout" class="formSelect">
                                    <option value="single" selected>Single Passport Photo</option>
                                    <option value="sheet4x6">4x6" Print Sheet (Grid of photos)</option>
                                    <option value="sheetA4">A4 Print Sheet (Grid of photos)</option>
                                </select>
                            </div>
                        </div>

                        <button type="button" class="downloadBtn" id="downloadBtn">
                            <i class="fas fa-download"></i> Generate Passport Photo
                        </button>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <button type="button" class="resetBtn" id="resetBtn">Convert Another Document</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle">Loading Photo...</div>
            <div class="progressText">Analyzing dimensions and building cropper interface.</div>
        </div>
    </div>

    <script>
        // State
        let sourceFile = null;
        let originalImg = null;

        // Positioning / Transformation
        let imgZoom = 1.0;
        let imgX = 0;
        let imgY = 0;
        
        let isDragging = false;
        let startX = 0;
        let startY = 0;

        let activeColor = 'original'; // 'original' or Hex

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

        const canvasFrame = document.getElementById('canvasFrame');
        const cropperCanvas = document.getElementById('cropperCanvas');
        const ctx = cropperCanvas.getContext('2d');
        const cropOverlay = document.getElementById('cropOverlay');

        const countryPreset = document.getElementById('countryPreset');
        const customDimGroup = document.getElementById('customDimGroup');
        const customWidth = document.getElementById('customWidth');
        const customHeight = document.getElementById('customHeight');
        
        const zoomInput = document.getElementById('zoomInput');
        const bgColorBadges = document.querySelectorAll('.bgColorBadge');
        const printLayout = document.getElementById('printLayout');

        const changeFileBtn = document.getElementById('changeFileBtn');
        const resetBtn = document.getElementById('resetBtn');
        const downloadBtn = document.getElementById('downloadBtn');

        // Preset bounds definitions in physical mm
        const presets = {
            us: { w: 50.8, h: 50.8, aspect: 1.0 },
            eu: { w: 35, h: 45, aspect: 35 / 45 },
            inch3x4: { w: 76.2, h: 101.6, aspect: 3 / 4 },
            inch4x6: { w: 101.6, h: 152.4, aspect: 4 / 6 },
            px600: { w: 600, h: 600, aspect: 1.0, isPixels: true },
            cn: { w: 33, h: 48, aspect: 33 / 48 },
            ca: { w: 50, h: 70, aspect: 50 / 70 },
            custom: { w: 35, h: 45, aspect: 35 / 45 }
        };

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
                    showLoader(false);
                    showPanel('workspace');
                    
                    // Reset positioning
                    imgZoom = 1.0;
                    zoomInput.value = 100;
                    imgX = 0;
                    imgY = 0;

                    // Automatically center image inside frame
                    resetImagePlacement();
                    updateCropOverlay();
                    drawCropper();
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

        // Calculations & Drawing
        function getActiveAspect() {
            const val = countryPreset.value;
            if (val === 'custom') {
                const w = parseFloat(customWidth.value) || 35;
                const h = parseFloat(customHeight.value) || 45;
                return w / h;
            }
            return presets[val].aspect;
        }

        function resetImagePlacement() {
            if (!originalImg) return;
            // Setup canvas width/height according to container bounds (approx 400 max)
            const aspect = getActiveAspect();
            
            // Standard bounding dimensions
            let canvasW = 400;
            let canvasH = Math.round(canvasW / aspect);
            if (canvasH > 400) {
                canvasH = 400;
                canvasW = Math.round(canvasH * aspect);
            }

            cropperCanvas.width = canvasW;
            cropperCanvas.height = canvasH;

            // Center image
            const scaleX = canvasW / originalImg.naturalWidth;
            const scaleY = canvasH / originalImg.naturalHeight;
            // Default zoom: fit image inside crop overlay box
            imgZoom = Math.max(scaleX, scaleY);
            
            imgX = (canvasW - originalImg.naturalWidth * imgZoom) / 2;
            imgY = (canvasH - originalImg.naturalHeight * imgZoom) / 2;
        }

        function updateCropOverlay() {
            // The overlay covers the crop target bounding box inside canvas
            // In our layout, the crop bounds match the entire canvas container!
            // Thus, we mask everything inside the canvas boundaries.
            const rect = cropperCanvas.getBoundingClientRect();
            
            cropOverlay.style.width = cropperCanvas.width + 'px';
            cropOverlay.style.height = cropperCanvas.height + 'px';
            cropOverlay.style.top = cropperCanvas.offsetTop + 'px';
            cropOverlay.style.left = cropperCanvas.offsetLeft + 'px';
        }

        function drawCropper() {
            if (!originalImg) return;

            ctx.clearRect(0, 0, cropperCanvas.width, cropperCanvas.height);

            // Apply solid backdrop replacement if configured
            if (activeColor !== 'original') {
                ctx.fillStyle = activeColor;
                ctx.fillRect(0, 0, cropperCanvas.width, cropperCanvas.height);
            }

            // Draw image with zoom and offsets
            ctx.drawImage(
                originalImg,
                imgX,
                imgY,
                originalImg.naturalWidth * imgZoom,
                originalImg.naturalHeight * imgZoom
            );
        }

        // Dragging & Moving Image
        canvasFrame.addEventListener('mousedown', (e) => {
            if (!originalImg) return;
            isDragging = true;
            startX = e.clientX - imgX;
            startY = e.clientY - imgY;
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            imgX = e.clientX - startX;
            imgY = e.clientY - startY;
            drawCropper();
        });

        window.addEventListener('mouseup', () => {
            isDragging = false;
        });

        // Zoom Input Handler
        zoomInput.addEventListener('input', (e) => {
            if (!originalImg) return;
            const percent = parseInt(e.target.value);
            
            // Calculate scale factor relative to initial placement
            const aspect = getActiveAspect();
            let canvasW = cropperCanvas.width;
            const initialScale = Math.max(canvasW / originalImg.naturalWidth, cropperCanvas.height / originalImg.naturalHeight);
            
            // Keep center point anchored while zooming
            const centerX = cropperCanvas.width / 2;
            const centerY = cropperCanvas.height / 2;

            const oldZoom = imgZoom;
            imgZoom = initialScale * (percent / 100);

            // Adjust X & Y to zoom towards center
            imgX = centerX - (centerX - imgX) * (imgZoom / oldZoom);
            imgY = centerY - (centerY - imgY) * (imgZoom / oldZoom);

            drawCropper();
        });

        // Preset Settings changes
        countryPreset.addEventListener('change', (e) => {
            if (e.target.value === 'custom') {
                customDimGroup.style.display = 'block';
            } else {
                customDimGroup.style.display = 'none';
            }
            resetImagePlacement();
            updateCropOverlay();
            drawCropper();
        });

        [customWidth, customHeight].forEach(input => {
            input.addEventListener('input', () => {
                resetImagePlacement();
                updateCropOverlay();
                drawCropper();
            });
        });

        // Backdrop Badges click binding
        bgColorBadges.forEach(badge => {
            badge.addEventListener('click', () => {
                bgColorBadges.forEach(b => b.classList.remove('active'));
                badge.classList.add('active');
                activeColor = badge.getAttribute('data-color');
                drawCropper();
            });
        });

        // Generate and download output photo
        downloadBtn.addEventListener('click', () => {
            if (!originalImg) return;

            // Target print layout configuration
            const layout = printLayout.value;
            const val = countryPreset.value;
            
            let pixelW, pixelH;
            if (presets[val] && presets[val].isPixels) {
                pixelW = presets[val].w;
                pixelH = presets[val].h;
            } else {
                let targetW_mm = 35;
                let targetH_mm = 45;

                if (val === 'custom') {
                    targetW_mm = parseFloat(customWidth.value) || 35;
                    targetH_mm = parseFloat(customHeight.value) || 45;
                } else {
                    targetW_mm = presets[val].w;
                    targetH_mm = presets[val].h;
                }

                // Calculations based on 300 DPI (standard print resolution)
                const dpi = 300;
                pixelW = Math.round((targetW_mm / 25.4) * dpi);
                pixelH = Math.round((targetH_mm / 25.4) * dpi);
            }

            // Create target render canvas for the cropped passport photo
            const renderCanvas = document.createElement('canvas');
            renderCanvas.width = pixelW;
            renderCanvas.height = pixelH;
            const rCtx = renderCanvas.getContext('2d');

            // Draw single passport photo at high DPI
            function drawSinglePhoto(ctxDest, destX, destY, destW, destH) {
                // Map the cropper positioning relative to the high-res canvas scale
                const scale = destW / cropperCanvas.width;

                ctxDest.save();
                
                // Clear bounding area
                ctxDest.beginPath();
                ctxDest.rect(destX, destY, destW, destH);
                ctxDest.clip();

                // Apply solid backdrop replacement if configured
                if (activeColor !== 'original') {
                    ctxDest.fillStyle = activeColor;
                    ctxDest.fillRect(destX, destY, destW, destH);
                }

                // Draw cropped image scaled to output resolution
                ctxDest.drawImage(
                    originalImg,
                    destX + imgX * scale,
                    destY + imgY * scale,
                    originalImg.naturalWidth * imgZoom * scale,
                    originalImg.naturalHeight * imgZoom * scale
                );

                ctxDest.restore();
            }

            if (layout === 'single') {
                drawSinglePhoto(rCtx, 0, 0, pixelW, pixelH);
                
                // Download file
                triggerDownload(renderCanvas, 'passport-photo.png');
            } else if (layout === 'sheet4x6') {
                // Build a 4x6" Print sheet containing multiple copies
                // at 300 DPI, 4x6" is 1200 x 1800 pixels
                const sheetCanvas = document.createElement('canvas');
                sheetCanvas.width = 1800;
                sheetCanvas.height = 1200;
                const sCtx = sheetCanvas.getContext('2d');

                // Backdrop white
                sCtx.fillStyle = '#FFFFFF';
                sCtx.fillRect(0, 0, sheetCanvas.width, sheetCanvas.height);

                // Calculate arrangement grid
                // Fit copies inside 1800 x 1200 box leaving outer margins (e.g. 50px)
                const margin = 60;
                const gridSpacing = 40;

                // Dynamically fit as many rows and columns as possible
                const cols = Math.floor((sheetCanvas.width - 2 * margin + gridSpacing) / (pixelW + gridSpacing));
                const rows = Math.floor((sheetCanvas.height - 2 * margin + gridSpacing) / (pixelH + gridSpacing));

                // Calculate center alignment offsets
                const totalGridW = cols * pixelW + (cols - 1) * gridSpacing;
                const totalGridH = rows * pixelH + (rows - 1) * gridSpacing;

                const startX = (sheetCanvas.width - totalGridW) / 2;
                const startY = (sheetCanvas.height - totalGridH) / 2;

                for (let r = 0; r < rows; r++) {
                    for (let c = 0; c < cols; c++) {
                        const x = startX + c * (pixelW + gridSpacing);
                        const y = startY + r * (pixelH + gridSpacing);
                        
                        drawSinglePhoto(sCtx, x, y, pixelW, pixelH);

                        // Draw clean cut lines around copies
                        sCtx.strokeStyle = '#cbd5e1';
                        sCtx.lineWidth = 2;
                        sCtx.strokeRect(x, y, pixelW, pixelH);
                    }
                }

                triggerDownload(sheetCanvas, 'passport-sheet-4x6.png');
            } else if (layout === 'sheetA4') {
                // Build an A4 Print sheet containing multiple copies
                // A4 at 300 DPI: 210 x 297 mm -> 2480 x 3508 pixels
                const sheetCanvas = document.createElement('canvas');
                sheetCanvas.width = 2480;
                sheetCanvas.height = 3508;
                const sCtx = sheetCanvas.getContext('2d');

                sCtx.fillStyle = '#FFFFFF';
                sCtx.fillRect(0, 0, sheetCanvas.width, sheetCanvas.height);

                const margin = 100;
                const gridSpacing = 50;

                const cols = Math.floor((sheetCanvas.width - 2 * margin + gridSpacing) / (pixelW + gridSpacing));
                const rows = Math.floor((sheetCanvas.height - 2 * margin + gridSpacing) / (pixelH + gridSpacing));

                const totalGridW = cols * pixelW + (cols - 1) * gridSpacing;
                const totalGridH = rows * pixelH + (rows - 1) * gridSpacing;

                const startX = (sheetCanvas.width - totalGridW) / 2;
                const startY = (sheetCanvas.height - totalGridH) / 2;

                for (let r = 0; r < rows; r++) {
                    for (let c = 0; c < cols; c++) {
                        const x = startX + c * (pixelW + gridSpacing);
                        const y = startY + r * (pixelH + gridSpacing);
                        
                        drawSinglePhoto(sCtx, x, y, pixelW, pixelH);

                        sCtx.strokeStyle = '#cbd5e1';
                        sCtx.lineWidth = 2;
                        sCtx.strokeRect(x, y, pixelW, pixelH);
                    }
                }

                triggerDownload(sheetCanvas, 'passport-sheet-a4.png');
            }
        });

        function triggerDownload(canvas, name) {
            canvas.toBlob((blob) => {
                if (blob) {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = name;
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(() => {
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    }, 100);
                } else {
                    showAlert('Error generating document.');
                }
            }, 'image/png');
        }

        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);

        function resetTool() {
            sourceFile = null;
            originalImg = null;
            ctx.clearRect(0, 0, cropperCanvas.width, cropperCanvas.height);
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

        // Handle specific route aliases for dedicated crop sizes
        const currentSlug = "{{ $tool['slug'] ?? 'passport-size-image-converter' }}";
        const presetMap = {
            '35mm-45mm-converter': 'eu',
            '2-2-inch-converter': 'us',
            '3-4-inch-converter': 'inch3x4',
            '4-6-inch-converter': 'inch4x6',
            '600-600-pixels-converter': 'px600'
        };
        if (presetMap[currentSlug]) {
            countryPreset.value = presetMap[currentSlug];
            // Hide the presets card dropdown selection so it looks like a dedicated tool
            document.querySelector('#countryPreset').closest('.formGroup').style.display = 'none';
            
            const descMap = {
                'eu': 'Create a standard 35mm * 45mm photo in seconds. Perfect for passport or visa applications.',
                'us': 'Create a standard 2 * 2 inch photo in seconds. Perfect for US visa and passport requirements.',
                'inch3x4': 'Create a standard 3 * 4 inch photo in seconds. Private, secure and browser-based.',
                'inch4x6': 'Create a standard 4 * 6 inch photo in seconds. Private, secure and browser-based.',
                'px600': 'Create a standard 600 * 600 pixels digital photo in seconds. Perfect for US online visa applications.'
            };
            document.querySelector('.toolSub').textContent = descMap[presetMap[currentSlug]];
        }
    </script>
@endsection
