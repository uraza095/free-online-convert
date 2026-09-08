@extends('layouts.app', ['title' => ($tool['label'] ?? 'Add Border to Image') . ' - Free Online Tool', 'platforms' => $platforms])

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
        <h1 class="toolTitle">{{ $tool['label'] ?? 'Add Border to Image' }}</h1>
        <p class="toolSub">Add outer or inner borders to your PNG images securely in your browser. Customize width and color in real-time.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-square-full"></i>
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

                    <!-- Border settings card -->
                    <div class="controlsSection">
                        <div class="controlsCard">
                            <span class="cardTitle"><i class="fas fa-sliders-h"></i> Border settings</span>
                            
                            <div class="formGroup">
                                <label class="formLabel" for="borderWidth">
                                    <span>Border Width</span>
                                    <span id="widthVal">10px</span>
                                </label>
                                <input type="range" id="borderWidth" class="formRange" min="1" max="100" value="10">
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="borderColor">Border Color</label>
                                <div class="colorRow">
                                    <input type="color" id="borderColor" class="colorInput" value="#059669">
                                    <input type="text" id="borderColorHex" class="formInputText" style="flex-grow:1;" value="#059669">
                                </div>
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="borderType">Border Placement</label>
                                <select id="borderType" class="formSelect">
                                    <option value="outer" selected>Outer Border (Expands Image)</option>
                                    <option value="inner">Inner Border (Keeps Image Size)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Action -->
                        <button type="button" class="downloadBtn" id="downloadBtn">
                            <i class="fas fa-download"></i> Download Bordered Image
                        </button>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <button type="button" class="resetBtn" id="resetBtn">Reset Settings</button>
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

        const borderWidth = document.getElementById('borderWidth');
        const widthVal = document.getElementById('widthVal');
        const borderColor = document.getElementById('borderColor');
        const borderColorHex = document.getElementById('borderColorHex');
        const borderType = document.getElementById('borderType');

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
                    borderWidth.value = 10;
                    widthVal.textContent = '10px';
                    borderColor.value = '#059669';
                    borderColorHex.value = '#059669';
                    borderType.value = 'outer';

                    // Draw preview
                    applyBorder();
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

        // Configuration listeners
        borderWidth.addEventListener('input', (e) => {
            widthVal.textContent = e.target.value + 'px';
            applyBorder();
        });

        borderColor.addEventListener('input', (e) => {
            borderColorHex.value = e.target.value;
            applyBorder();
        });

        borderColorHex.addEventListener('input', (e) => {
            if (e.target.value.match(/^#[0-9A-F]{6}$/i)) {
                borderColor.value = e.target.value;
                applyBorder();
            }
        });

        borderType.addEventListener('change', applyBorder);

        function applyBorder() {
            if (!originalImg) return;

            const w = originalImg.naturalWidth;
            const h = originalImg.naturalHeight;
            const borderSize = parseInt(borderWidth.value);
            const color = borderColor.value;
            const type = borderType.value;

            if (type === 'outer') {
                previewCanvas.width = w + borderSize * 2;
                previewCanvas.height = h + borderSize * 2;

                ctx.clearRect(0, 0, previewCanvas.width, previewCanvas.height);
                
                // Draw background/border color
                ctx.fillStyle = color;
                ctx.fillRect(0, 0, previewCanvas.width, previewCanvas.height);

                // Draw source image centered
                ctx.drawImage(originalImg, borderSize, borderSize);
            } else {
                // Inner Border
                previewCanvas.width = w;
                previewCanvas.height = h;

                ctx.clearRect(0, 0, w, h);
                ctx.drawImage(originalImg, 0, 0);

                // Draw borders inside bounds
                ctx.lineWidth = borderSize * 2; // Drawn centered on border bounds, so half falls outside
                ctx.strokeStyle = color;
                ctx.strokeRect(0, 0, w, h);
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
                    a.download = `${baseName}_bordered.png`;
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(() => {
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    }, 100);
                } else {
                    showAlert('Error generating bordered PNG.');
                }
            }, 'image/png');
        });

        changeFileBtn.addEventListener('click', resetTool);
        
        resetBtn.addEventListener('click', () => {
            borderWidth.value = 10;
            widthVal.textContent = '10px';
            borderColor.value = '#059669';
            borderColorHex.value = '#059669';
            borderType.value = 'outer';
            applyBorder();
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
