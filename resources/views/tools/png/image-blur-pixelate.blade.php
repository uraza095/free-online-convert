@extends('layouts.app', ['title' => ($tool['label'] ?? 'Image Blur & Pixelate') . ' - Free Online Tool', 'platforms' => $platforms])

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
            align-items: center;
            justify-content: center;
            min-height: 350px;
            overflow: hidden;
            position: relative;
        }

        .previewCanvas {
            max-width: 100%;
            max-height: 450px;
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.06);
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><rect width="10" height="10" fill="%23f1f5f9"/><rect x="10" y="10" width="10" height="10" fill="%23f1f5f9"/></svg>');
            background-color: #ffffff;
            padding: 4px;
        }

        .controlsSection {
            display: flex;
            flex-direction: column;
            gap: 24px;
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

        .formRange {
            width: 100%;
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
        <h1 class="toolTitle">{{ $tool['label'] ?? 'Image Blur & Pixelate' }}</h1>
        <p class="toolSub">Blur or pixelate sections of your PNG images securely in your web browser. Perfect for censoring sensitive info or retro styling.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-eye-slash"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PNG image here</div>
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
                        <canvas id="previewCanvas" class="previewCanvas"></canvas>
                    </div>

                    <!-- Sliders panel -->
                    <div class="controlsSection">
                        <div class="controlsCard">
                            <span class="cardTitle"><i class="fas fa-sliders-h"></i> Blur & Pixelate</span>
                            
                            <div class="formGroup">
                                <label class="formLabel" for="blurRange">
                                    <span>Blur Radius</span>
                                    <span id="blurVal">0px</span>
                                </label>
                                <input type="range" id="blurRange" class="formRange" min="0" max="50" value="0">
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="pixelateRange">
                                    <span>Pixel Block Size</span>
                                    <span id="pixelateVal">1px</span>
                                </label>
                                <input type="range" id="pixelateRange" class="formRange" min="1" max="100" value="1">
                            </div>
                        </div>

                        <!-- Action -->
                        <button type="button" class="downloadBtn" id="downloadBtn">
                            <i class="fas fa-download"></i> Download Modified Image
                        </button>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <button type="button" class="resetBtn" id="resetBtn">Reset All Sliders</button>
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

        const previewCanvas = document.getElementById('previewCanvas');
        const ctx = previewCanvas.getContext('2d');

        const blurRange = document.getElementById('blurRange');
        const blurVal = document.getElementById('blurVal');
        const pixelateRange = document.getElementById('pixelateRange');
        const pixelateVal = document.getElementById('pixelateVal');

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
                    
                    // Reset sliders
                    blurRange.value = 0;
                    pixelateRange.value = 1;
                    
                    blurVal.textContent = '0px';
                    pixelateVal.textContent = '1px';

                    // Redraw preview
                    applyFilters();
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

        // Slider listeners
        blurRange.addEventListener('input', (e) => {
            const val = e.target.value;
            blurVal.textContent = val + 'px';
            applyFilters();
        });

        pixelateRange.addEventListener('input', (e) => {
            const val = e.target.value;
            pixelateVal.textContent = val + 'px';
            applyFilters();
        });

        function applyFilters() {
            if (!originalImg) return;

            const width = originalImg.naturalWidth;
            const height = originalImg.naturalHeight;

            previewCanvas.width = width;
            previewCanvas.height = height;

            ctx.clearRect(0, 0, width, height);

            const blurValNum = parseInt(blurRange.value);
            const pixelValNum = parseInt(pixelateRange.value);

            if (pixelValNum > 1) {
                // Pixelation: scale down onto small canvas, redraw scaled up with disabled interpolation
                const tempCanvas = document.createElement('canvas');
                const tempCtx = tempCanvas.getContext('2d');
                
                const scale = 1 / pixelValNum;
                const tempW = Math.max(1, Math.round(width * scale));
                const tempH = Math.max(1, Math.round(height * scale));
                tempCanvas.width = tempW;
                tempCanvas.height = tempH;
                
                tempCtx.drawImage(originalImg, 0, 0, tempW, tempH);
                
                ctx.save();
                ctx.imageSmoothingEnabled = false;
                ctx.mozImageSmoothingEnabled = false;
                ctx.webkitImageSmoothingEnabled = false;
                ctx.msImageSmoothingEnabled = false;
                
                if (blurValNum > 0) {
                    ctx.filter = `blur(${blurValNum}px)`;
                }
                ctx.drawImage(tempCanvas, 0, 0, tempW, tempH, 0, 0, width, height);
                ctx.restore();
            } else {
                ctx.save();
                if (blurValNum > 0) {
                    ctx.filter = `blur(${blurValNum}px)`;
                }
                ctx.drawImage(originalImg, 0, 0);
                ctx.restore();
            }
        }

        downloadBtn.addEventListener('click', () => {
            if (!originalImg || !sourceFile) return;

            previewCanvas.toBlob((blob) => {
                if (blob) {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    const baseName = sourceFile.name.replace(/\.[a-z0-9]+$/i, '');
                    a.download = `${baseName}_blurred.png`;
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(() => {
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    }, 100);
                } else {
                    showAlert('Error generating blurred image.');
                }
            }, 'image/png');
        });

        changeFileBtn.addEventListener('click', resetTool);
        
        resetBtn.addEventListener('click', () => {
            blurRange.value = 0;
            pixelateRange.value = 1;
            
            blurVal.textContent = '0px';
            pixelateVal.textContent = '1px';
            
            applyFilters();
        });

        function resetTool() {
            sourceFile = null;
            originalImg = null;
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
