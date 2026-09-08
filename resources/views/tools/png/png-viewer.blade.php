@extends('layouts.app', ['title' => ($tool['label'] ?? 'PNG Viewer') . ' - Free Online Tool', 'platforms' => $platforms])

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

        /* Workspace */
        .viewerWorkspace {
            display: none;
            margin-top: 24px;
            animation: fadeIn 0.4s ease-out;
        }

        .fileInfoBar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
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

        .viewerLayout {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 24px;
        }

        .displaySection {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            position: relative;
        }

        .controlsToolbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 10px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .toolbarGroup {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toolbarBtn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            border-radius: 8px;
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .toolbarBtn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .toolbarBtn.active {
            background: #d1fae5;
            border-color: #10b981;
            color: #065f46;
        }

        .zoomValue {
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            min-width: 44px;
            text-align: center;
        }

        .canvasContainer {
            flex-grow: 1;
            min-height: 400px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: grab;
            background-color: #ffffff;
            /* Checkerboard Background */
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><rect width="10" height="10" fill="%23f1f5f9"/><rect x="10" y="10" width="10" height="10" fill="%23f1f5f9"/></svg>');
        }

        .canvasContainer:active {
            cursor: grabbing;
        }

        #viewerCanvas {
            max-width: none;
            max-height: none;
            transform-origin: center center;
            pointer-events: auto;
        }

        .sidebarSection {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .sidebarCard {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            background: #f8fafc;
        }

        .cardTitle {
            font-weight: 800;
            font-size: 14px;
            color: #1e293b;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .cardTitle i {
            color: #10b981;
        }

        /* Color Picker Panel */
        .colorPickerWorkspace {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .pickerPreviewRow {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .colorColorBox {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            border: 2px solid #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            background-color: transparent;
        }

        .colorHexValue {
            font-family: monospace;
            font-weight: 700;
            font-size: 15px;
            color: #334155;
        }

        .colorPickerDetails {
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
        }

        .infoList {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .infoItem {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
        }

        .infoLabel {
            color: #64748b;
            font-weight: 500;
        }

        .infoValue {
            color: #334155;
            font-weight: 700;
            word-break: break-all;
            text-align: right;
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
            .viewerLayout {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="toolWrap">
        <h1 class="toolTitle">{{ $tool['label'] ?? 'PNG Viewer' }}</h1>
        <p class="toolSub">Analyze, view, inspect pixels, and toggle backgrounds of PNG images directly in your browser. Totally secure and client-side.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-search-plus"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PNG image here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="fileInput" accept=".png">
            </div>

            <!-- Viewer Workspace -->
            <div id="viewerPanel" class="viewerWorkspace">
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

                <div class="viewerLayout">
                    <!-- Main Canvas View -->
                    <div class="displaySection">
                        <div class="controlsToolbar">
                            <div class="toolbarGroup">
                                <button type="button" class="toolbarBtn" id="zoomOutBtn" title="Zoom Out">
                                    <i class="fas fa-search-minus"></i>
                                </button>
                                <span class="zoomValue" id="zoomValText">100%</span>
                                <button type="button" class="toolbarBtn" id="zoomInBtn" title="Zoom In">
                                    <i class="fas fa-search-plus"></i>
                                </button>
                                <button type="button" class="toolbarBtn" id="zoomFitBtn" title="Fit to Screen">
                                    <i class="fas fa-compress"></i>
                                </button>
                                <button type="button" class="toolbarBtn" id="zoomActualBtn" title="Actual Size (100%)">
                                    <i class="fas fa-expand-arrows-alt"></i>
                                </button>
                            </div>

                            <div class="toolbarGroup">
                                <button type="button" class="toolbarBtn active" id="bgGridBtn" title="Toggle Transparency Checkerboard">
                                    <i class="fas fa-border-all"></i>
                                </button>
                                <button type="button" class="toolbarBtn" id="bgWhiteBtn" title="Set White Background">
                                    <span style="display:inline-block; width:12px; height:12px; background:#ffffff; border:1px solid #cbd5e1; border-radius:3px;"></span>
                                </button>
                                <button type="button" class="toolbarBtn" id="bgBlackBtn" title="Set Black Background">
                                    <span style="display:inline-block; width:12px; height:12px; background:#000000; border-radius:3px;"></span>
                                </button>
                                <button type="button" class="toolbarBtn" id="bgColorBtn" title="Set Custom Colorful Background" style="position:relative; overflow:hidden;">
                                    <i class="fas fa-palette" style="color: #eab308; font-size: 13px;"></i>
                                    <input type="color" id="bgCustomColor" style="position:absolute; top:0; left:0; width:100%; height:100%; opacity:0; cursor:pointer;" value="#3b82f6">
                                </button>
                                <button type="button" class="toolbarBtn" id="pickerToolBtn" title="Inspect Pixel Color (Color Picker)">
                                    <i class="fas fa-eye-dropper"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Canvas Workspace -->
                        <div class="canvasContainer" id="canvasFrame">
                            <canvas id="viewerCanvas"></canvas>
                        </div>
                    </div>

                    <!-- Sidebar Stats / Details -->
                    <div class="sidebarSection">
                        <!-- Inspect pixel info card -->
                        <div class="sidebarCard" id="pickerInfoCard" style="display: none;">
                            <div class="cardTitle">
                                <i class="fas fa-eye-dropper"></i> Pixel Color Info
                            </div>
                            <div class="colorPickerWorkspace">
                                <div class="pickerPreviewRow">
                                    <div class="colorColorBox" id="selectedColorBox"></div>
                                    <div class="colorHexValue" id="selectedColorHex">#000000</div>
                                </div>
                                <div class="colorPickerDetails">
                                    <strong>RGBA:</strong> <span id="selectedColorRgba">rgba(0,0,0,0)</span><br>
                                    <strong>Position:</strong> X: <span id="pixelX">0</span>, Y: <span id="pixelY">0</span> px
                                </div>
                            </div>
                        </div>

                        <div class="sidebarCard">
                            <div class="cardTitle">
                                <i class="fas fa-info-circle"></i> Image Details
                            </div>
                            <div class="infoList">
                                <div class="infoItem">
                                    <span class="infoLabel">Dimensions</span>
                                    <span class="infoValue" id="dimVal">0 x 0 px</span>
                                </div>
                                <div class="infoItem">
                                    <span class="infoLabel">Total Pixels</span>
                                    <span class="infoValue" id="pixelCountVal">0 px</span>
                                </div>
                                <div class="infoItem">
                                    <span class="infoLabel">File Size</span>
                                    <span class="infoValue" id="sizeVal">0 Bytes</span>
                                </div>
                                <div class="infoItem">
                                    <span class="infoLabel">MIME Type</span>
                                    <span class="infoValue" id="mimeVal">image/png</span>
                                </div>
                                <div class="infoItem">
                                    <span class="infoLabel">Last Modified</span>
                                    <span class="infoValue" id="modifiedVal">N/A</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle">Loading PNG Image...</div>
            <div class="progressText">Analyzing and rendering PNG metadata.</div>
        </div>
    </div>

    <script>
        // State
        let sourceFile = null;
        let originalImg = null;
        
        let zoom = 1.0;
        let panX = 0;
        let panY = 0;
        let isPanning = false;
        let startX, startY;
        let isColorPickerActive = false;

        // Elements
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('fileInput');
        const uploadPanel = document.getElementById('uploadPanel');
        const viewerPanel = document.getElementById('viewerPanel');
        const toolAlert = document.getElementById('toolAlert');
        const toolAlertMsg = document.getElementById('toolAlertMsg');
        const progressOverlay = document.getElementById('progressOverlay');
        
        const fileNameText = document.getElementById('fileNameText');
        const fileSizeText = document.getElementById('fileSizeText');
        const changeFileBtn = document.getElementById('changeFileBtn');

        const canvasFrame = document.getElementById('canvasFrame');
        const viewerCanvas = document.getElementById('viewerCanvas');
        const ctx = viewerCanvas.getContext('2d');

        // Toolbar elements
        const zoomInBtn = document.getElementById('zoomInBtn');
        const zoomOutBtn = document.getElementById('zoomOutBtn');
        const zoomFitBtn = document.getElementById('zoomFitBtn');
        const zoomActualBtn = document.getElementById('zoomActualBtn');
        const zoomValText = document.getElementById('zoomValText');
        
        const bgGridBtn = document.getElementById('bgGridBtn');
        const bgWhiteBtn = document.getElementById('bgWhiteBtn');
        const bgBlackBtn = document.getElementById('bgBlackBtn');
        const pickerToolBtn = document.getElementById('pickerToolBtn');

        // Sidebar info elements
        const dimVal = document.getElementById('dimVal');
        const pixelCountVal = document.getElementById('pixelCountVal');
        const sizeVal = document.getElementById('sizeVal');
        const mimeVal = document.getElementById('mimeVal');
        const modifiedVal = document.getElementById('modifiedVal');

        // Color Picker Sidebar Card
        const pickerInfoCard = document.getElementById('pickerInfoCard');
        const selectedColorBox = document.getElementById('selectedColorBox');
        const selectedColorHex = document.getElementById('selectedColorHex');
        const selectedColorRgba = document.getElementById('selectedColorRgba');
        const pixelXText = document.getElementById('pixelX');
        const pixelYText = document.getElementById('pixelY');

        // File Selection Handlers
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
                    // Populate sidebar specs
                    dimVal.textContent = `${originalImg.naturalWidth} x ${originalImg.naturalHeight} px`;
                    pixelCountVal.textContent = (originalImg.naturalWidth * originalImg.naturalHeight).toLocaleString() + ' pixels';
                    sizeVal.textContent = file.size.toLocaleString() + ' Bytes';
                    mimeVal.textContent = file.type || 'image/png';
                    modifiedVal.textContent = file.lastModified ? new Date(file.lastModified).toLocaleDateString() : 'N/A';

                    // Prepare Canvas size to match image dimensions
                    viewerCanvas.width = originalImg.naturalWidth;
                    viewerCanvas.height = originalImg.naturalHeight;
                    ctx.drawImage(originalImg, 0, 0);

                    showLoader(false);
                    showPanel('viewer');
                    
                    // Reset zoom & pan to fit
                    resetZoomAndPan();

                    // Check if it's the pick-color-from-picture tool
                    const currentSlug = "{{ $tool['slug'] ?? 'png-viewer' }}";
                    if (currentSlug === 'pick-color-from-picture') {
                        isColorPickerActive = true;
                        pickerToolBtn.classList.add('active');
                        canvasFrame.style.cursor = 'crosshair';
                        pickerInfoCard.style.display = 'block';
                    }
                };
                originalImg.onerror = () => {
                    showLoader(false);
                    showAlert('Could not load target PNG image.');
                };
                originalImg.src = e.target.result;
            };
            reader.onerror = () => {
                showLoader(false);
                showAlert('Failed to read file.');
            };
            reader.readAsDataURL(file);
        }

        // Zoom / Pan logic
        function updateTransform() {
            viewerCanvas.style.transform = `translate(${panX}px, ${panY}px) scale(${zoom})`;
            zoomValText.textContent = Math.round(zoom * 100) + '%';
        }

        function resetZoomAndPan() {
            panX = 0;
            panY = 0;
            // Fit logic
            const frameWidth = canvasFrame.clientWidth;
            const frameHeight = canvasFrame.clientHeight;
            const imgWidth = originalImg.naturalWidth;
            const imgHeight = originalImg.naturalHeight;

            const scaleX = (frameWidth - 40) / imgWidth;
            const scaleY = (frameHeight - 40) / imgHeight;
            
            zoom = Math.min(1.0, Math.min(scaleX, scaleY));
            updateTransform();
        }

        zoomInBtn.addEventListener('click', () => {
            zoom = Math.min(20, zoom * 1.25);
            updateTransform();
        });

        zoomOutBtn.addEventListener('click', () => {
            zoom = Math.max(0.05, zoom / 1.25);
            updateTransform();
        });

        zoomFitBtn.addEventListener('click', resetZoomAndPan);
        
        zoomActualBtn.addEventListener('click', () => {
            zoom = 1.0;
            panX = 0;
            panY = 0;
            updateTransform();
        });

        // Pan mouse bindings
        canvasFrame.addEventListener('mousedown', (e) => {
            if (isColorPickerActive) return; // Color inspect handles hover/click
            isPanning = true;
            startX = e.clientX - panX;
            startY = e.clientY - panY;
            canvasFrame.style.cursor = 'grabbing';
        });

        window.addEventListener('mousemove', (e) => {
            if (!isPanning) return;
            panX = e.clientX - startX;
            panY = e.clientY - startY;
            updateTransform();
        });

        window.addEventListener('mouseup', () => {
            isPanning = false;
            canvasFrame.style.cursor = isColorPickerActive ? 'crosshair' : 'grab';
        });

        // Wheel Zoom Support
        canvasFrame.addEventListener('wheel', (e) => {
            e.preventDefault();
            const delta = e.deltaY;
            if (delta < 0) {
                zoom = Math.min(20, zoom * 1.1);
            } else {
                zoom = Math.max(0.05, zoom / 1.1);
            }
            updateTransform();
        }, { passive: false });

        // Background Controls
        bgGridBtn.addEventListener('click', () => {
            resetBgClasses();
            bgGridBtn.classList.add('active');
            canvasFrame.style.backgroundImage = 'url(\'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><rect width="10" height="10" fill="%23f1f5f9"/><rect x="10" y="10" width="10" height="10" fill="%23f1f5f9"/></svg>\')';
            canvasFrame.style.backgroundColor = '#ffffff';
        });

        bgWhiteBtn.addEventListener('click', () => {
            resetBgClasses();
            bgWhiteBtn.classList.add('active');
            canvasFrame.style.backgroundImage = 'none';
            canvasFrame.style.backgroundColor = '#ffffff';
        });

        bgBlackBtn.addEventListener('click', () => {
            resetBgClasses();
            bgBlackBtn.classList.add('active');
            canvasFrame.style.backgroundImage = 'none';
            canvasFrame.style.backgroundColor = '#000000';
        });

        const bgCustomColor = document.getElementById('bgCustomColor');
        const bgColorBtn = document.getElementById('bgColorBtn');

        bgCustomColor.addEventListener('input', (e) => {
            resetBgClasses();
            bgColorBtn.classList.add('active');
            canvasFrame.style.backgroundImage = 'none';
            canvasFrame.style.backgroundColor = e.target.value;
        });

        bgCustomColor.addEventListener('click', (e) => {
            // Stop color picker click from firing pan grab active behavior
            e.stopPropagation();
        });

        function resetBgClasses() {
            bgGridBtn.classList.remove('active');
            bgWhiteBtn.classList.remove('active');
            bgBlackBtn.classList.remove('active');
            bgColorBtn.classList.remove('active');
        }

        // Color Picker Logic
        pickerToolBtn.addEventListener('click', () => {
            isColorPickerActive = !isColorPickerActive;
            if (isColorPickerActive) {
                pickerToolBtn.classList.add('active');
                canvasFrame.style.cursor = 'crosshair';
                pickerInfoCard.style.display = 'block';
            } else {
                pickerToolBtn.classList.remove('active');
                canvasFrame.style.cursor = 'grab';
                pickerInfoCard.style.display = 'none';
            }
        });

        canvasFrame.addEventListener('mousemove', (e) => {
            if (!isColorPickerActive || !originalImg) return;

            // Get canvas client coordinates
            const rect = viewerCanvas.getBoundingClientRect();
            
            // Mouse pointer relative to the canvas element
            const canvasX = e.clientX - rect.left;
            const canvasY = e.clientY - rect.top;

            // Project coordinate back to natural coordinates
            const scaleX = viewerCanvas.width / rect.width;
            const scaleY = viewerCanvas.height / rect.height;

            const x = Math.floor(canvasX * scaleX);
            const y = Math.floor(canvasY * scaleY);

            if (x >= 0 && x < viewerCanvas.width && y >= 0 && y < viewerCanvas.height) {
                const pixelData = ctx.getImageData(x, y, 1, 1).data;
                const r = pixelData[0];
                const g = pixelData[1];
                const b = pixelData[2];
                const a = (pixelData[3] / 255).toFixed(2);

                const hex = rgbToHex(r, g, b);
                
                selectedColorBox.style.backgroundColor = `rgba(${r},${g},${b},${a})`;
                selectedColorHex.textContent = hex;
                selectedColorRgba.textContent = `rgba(${r}, ${g}, ${b}, ${a})`;
                pixelXText.textContent = x;
                pixelYText.textContent = y;
            }
        });

        function rgbToHex(r, g, b) {
            const toHex = (c) => {
                const hex = c.toString(16);
                return hex.length === 1 ? '0' + hex : hex;
            };
            return '#' + toHex(r) + toHex(g) + toHex(b);
        }

        changeFileBtn.addEventListener('click', resetTool);

        function resetTool() {
            sourceFile = null;
            originalImg = null;
            decodedBlob = null;
            zoom = 1.0;
            panX = 0;
            panY = 0;
            isPanning = false;
            
            // Turn off color picker
            isColorPickerActive = false;
            pickerToolBtn.classList.remove('active');
            pickerInfoCard.style.display = 'none';
            
            showPanel('upload');
            showAlert('');
        }

        function showPanel(panelName) {
            uploadPanel.style.display = panelName === 'upload' ? 'block' : 'none';
            viewerPanel.style.display = panelName === 'viewer' ? 'block' : 'none';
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
