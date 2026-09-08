@extends('layouts.app', ['title' => ($tool['label'] ?? 'Combine Images') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .workspaceLayout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 24px;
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
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 12px;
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

        /* Orderable file queue list */
        .fileQueueList {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 240px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .queueItem {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 12px;
        }

        .queueThumb {
            width: 32px;
            height: 32px;
            border-radius: 4px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
        }

        .queueName {
            flex-grow: 1;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .queueActions {
            display: flex;
            gap: 4px;
        }

        .queueBtn {
            border: 0;
            background: #f1f5f9;
            color: #475569;
            border-radius: 4px;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 11px;
            transition: all 0.2s ease;
        }

        .queueBtn:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Display canvas frame */
        .displaySection {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 400px;
            overflow: auto;
        }

        .previewCanvas {
            max-width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            border-radius: 8px;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><rect width="10" height="10" fill="%23f1f5f9"/><rect x="10" y="10" width="10" height="10" fill="%23f1f5f9"/></svg>');
            background-color: #ffffff;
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
            margin-top: 12px;
        }

        .downloadBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.35);
        }

        .addMoreBtn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .addMoreBtn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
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

        /* Range Input */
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
        <h1 class="toolTitle">{{ $tool['label'] ?? 'Combine Images' }}</h1>
        <p class="toolSub">Combine multiple images side-by-side, vertically, or in a grid. Everything runs locally in your web browser.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-images"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your images here</div>
                    <div class="uploadLimit">Supports PNG, JPG, JPEG, WEBP files (select multiple)</div>
                </label>
                <input type="file" id="fileInput" accept=".png,.jpg,.jpeg,.webp" multiple>
            </div>

            <!-- Workspace Panel -->
            <div id="workspacePanel" class="workspaceContainer">
                <div class="workspaceLayout">
                    <!-- Controls Sidebar -->
                    <div class="sidebarSection">
                        <!-- Configurations -->
                        <div class="sidebarCard">
                            <span class="cardTitle"><i class="fas fa-sliders-h"></i> Layout Settings</span>
                            
                            <div class="formGroup">
                                <label class="formLabel" for="layoutMode">Layout Mode</label>
                                <select id="layoutMode" class="formSelect">
                                    <option value="horizontal" selected>Horizontal (Side-by-side)</option>
                                    <option value="vertical">Vertical (Stacked)</option>
                                    <option value="grid">Grid (2x2 / Row-by-row)</option>
                                </select>
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="marginInput">Margin Spacing: <span id="marginVal">10</span>px</label>
                                <input type="range" id="marginInput" class="formRange" min="0" max="100" value="10">
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="bgColor">Spacing Background Color</label>
                                <select id="bgColor" class="formSelect">
                                    <option value="transparent" selected>Transparent</option>
                                    <option value="white">White</option>
                                    <option value="black">Black</option>
                                </select>
                            </div>

                            <div class="formGroup">
                                <label class="formLabel" for="alignmentSelect">Alignment</label>
                                <select id="alignmentSelect" class="formSelect">
                                    <option value="center" selected>Center</option>
                                    <option value="start">Start (Top/Left)</option>
                                    <option value="end">End (Bottom/Right)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Queued items and Re-ordering -->
                        <div class="sidebarCard">
                            <span class="cardTitle"><i class="fas fa-list-ol"></i> Image Order</span>
                            <div class="fileQueueList" id="fileQueueList">
                                <!-- Queue list items go here dynamically -->
                            </div>
                            <div style="margin-top:12px;">
                                <button type="button" class="addMoreBtn" id="addMoreBtn">
                                    <i class="fas fa-plus"></i> Add More Images
                                </button>
                            </div>
                        </div>

                        <button type="button" class="downloadBtn" id="downloadBtn">
                            <i class="fas fa-download"></i> Download Combined Image
                        </button>
                    </div>

                    <!-- Display Preview Canvas -->
                    <div class="displaySection">
                        <canvas id="previewCanvas" class="previewCanvas"></canvas>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <button type="button" class="resetBtn" id="resetBtn">Combine Another Set</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle">Combining Images...</div>
            <div class="progressText">Processing pixels and aligning layouts.</div>
        </div>
    </div>

    <script>
        // State
        let imageQueue = []; // Array of { id, file, imgElement }
        let nextImageId = 1;

        // Elements
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('fileInput');
        const uploadPanel = document.getElementById('uploadPanel');
        const workspacePanel = document.getElementById('workspacePanel');
        const toolAlert = document.getElementById('toolAlert');
        const toolAlertMsg = document.getElementById('toolAlertMsg');
        const progressOverlay = document.getElementById('progressOverlay');

        const layoutMode = document.getElementById('layoutMode');
        const marginInput = document.getElementById('marginInput');
        const marginVal = document.getElementById('marginVal');
        const bgColor = document.getElementById('bgColor');
        const alignmentSelect = document.getElementById('alignmentSelect');
        const fileQueueList = document.getElementById('fileQueueList');
        
        const previewCanvas = document.getElementById('previewCanvas');
        const ctx = previewCanvas.getContext('2d');
        
        const addMoreBtn = document.getElementById('addMoreBtn');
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
            if (files.length > 0) addFilesToQueue(files);
        });

        function handleFileSelection(e) {
            if (e.target.files.length > 0) {
                addFilesToQueue(e.target.files);
            }
            fileInput.value = '';
        }

        addMoreBtn.addEventListener('click', () => {
            fileInput.click();
        });

        async function addFilesToQueue(files) {
            showAlert('');
            showLoader(true);

            const promises = Array.from(files).map(file => {
                // Verify image file
                if (!file.type.startsWith('image/')) return Promise.resolve(null);

                return new Promise((resolve) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = new Image();
                        img.onload = function() {
                            resolve({
                                id: nextImageId++,
                                file: file,
                                imgElement: img
                            });
                        };
                        img.onerror = () => resolve(null);
                        img.src = e.target.result;
                    };
                    reader.onerror = () => resolve(null);
                    reader.readAsDataURL(file);
                });
            });

            const loadedImages = await Promise.all(promises);
            const validImages = loadedImages.filter(img => img !== null);

            if (validImages.length === 0) {
                showLoader(false);
                showAlert('No valid images were loaded.');
                return;
            }

            imageQueue = [...imageQueue, ...validImages];
            showLoader(false);
            showPanel('workspace');
            
            renderQueueList();
            renderCombinedPreview();
        }

        // Layout / Range event bindings
        layoutMode.addEventListener('change', renderCombinedPreview);
        bgColor.addEventListener('change', renderCombinedPreview);
        alignmentSelect.addEventListener('change', renderCombinedPreview);
        marginInput.addEventListener('input', (e) => {
            marginVal.textContent = e.target.value;
            renderCombinedPreview();
        });

        function renderQueueList() {
            fileQueueList.innerHTML = '';
            
            imageQueue.forEach((item, index) => {
                const row = document.createElement('div');
                row.className = 'queueItem';
                
                const thumb = document.createElement('img');
                thumb.className = 'queueThumb';
                thumb.src = item.imgElement.src;
                
                const name = document.createElement('div');
                name.className = 'queueName';
                name.textContent = item.file.name;

                const actions = document.createElement('div');
                actions.className = 'queueActions';

                // Up Button
                const upBtn = document.createElement('button');
                upBtn.type = 'button';
                upBtn.className = 'queueBtn';
                upBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
                upBtn.disabled = index === 0;
                upBtn.onclick = () => {
                    moveItem(index, index - 1);
                };

                // Down Button
                const downBtn = document.createElement('button');
                downBtn.type = 'button';
                downBtn.className = 'queueBtn';
                downBtn.innerHTML = '<i class="fas fa-arrow-down"></i>';
                downBtn.disabled = index === imageQueue.length - 1;
                downBtn.onclick = () => {
                    moveItem(index, index + 1);
                };

                // Delete Button
                const deleteBtn = document.createElement('button');
                deleteBtn.type = 'button';
                deleteBtn.className = 'queueBtn';
                deleteBtn.innerHTML = '<i class="fas fa-trash-alt"></i>';
                deleteBtn.onclick = () => {
                    imageQueue.splice(index, 1);
                    if (imageQueue.length === 0) {
                        resetTool();
                    } else {
                        renderQueueList();
                        renderCombinedPreview();
                    }
                };

                actions.appendChild(upBtn);
                actions.appendChild(downBtn);
                actions.appendChild(deleteBtn);

                row.appendChild(thumb);
                row.appendChild(name);
                row.appendChild(actions);

                fileQueueList.appendChild(row);
            });
        }

        function moveItem(fromIndex, toIndex) {
            const element = imageQueue[fromIndex];
            imageQueue.splice(fromIndex, 1);
            imageQueue.splice(toIndex, 0, element);
            
            renderQueueList();
            renderCombinedPreview();
        }

        // Render combined canvas logic
        function renderCombinedPreview() {
            if (imageQueue.length === 0) return;

            const mode = layoutMode.value;
            const spacing = parseInt(marginInput.value);
            const align = alignmentSelect.value;
            const bg = bgColor.value;

            let canvasWidth = 0;
            let canvasHeight = 0;

            // Step 1: Calculate output dimensions
            if (mode === 'horizontal') {
                canvasHeight = Math.max(...imageQueue.map(item => item.imgElement.naturalHeight));
                canvasWidth = imageQueue.reduce((sum, item) => sum + item.imgElement.naturalWidth, 0) + (imageQueue.length - 1) * spacing;
            } else if (mode === 'vertical') {
                canvasWidth = Math.max(...imageQueue.map(item => item.imgElement.naturalWidth));
                canvasHeight = imageQueue.reduce((sum, item) => sum + item.imgElement.naturalHeight, 0) + (imageQueue.length - 1) * spacing;
            } else if (mode === 'grid') {
                // Grid layout (e.g. 2 columns)
                const cols = Math.ceil(Math.sqrt(imageQueue.length));
                const rows = Math.ceil(imageQueue.length / cols);
                
                // Calculate max width/height per column / row
                let colWidths = new Array(cols).fill(0);
                let rowHeights = new Array(rows).fill(0);

                imageQueue.forEach((item, index) => {
                    const c = index % cols;
                    const r = Math.floor(index / cols);
                    colWidths[c] = Math.max(colWidths[c], item.imgElement.naturalWidth);
                    rowHeights[r] = Math.max(rowHeights[r], item.imgElement.naturalHeight);
                });

                canvasWidth = colWidths.reduce((sum, w) => sum + w, 0) + (cols - 1) * spacing;
                canvasHeight = rowHeights.reduce((sum, h) => sum + h, 0) + (rows - 1) * spacing;
            }

            // Step 2: Resize canvas
            previewCanvas.width = canvasWidth;
            previewCanvas.height = canvasHeight;

            // Background
            ctx.clearRect(0, 0, canvasWidth, canvasHeight);
            if (bg === 'white') {
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, canvasWidth, canvasHeight);
            } else if (bg === 'black') {
                ctx.fillStyle = '#000000';
                ctx.fillRect(0, 0, canvasWidth, canvasHeight);
            }

            // Step 3: Draw images
            let currentOffset = 0;

            if (mode === 'horizontal') {
                imageQueue.forEach(item => {
                    const img = item.imgElement;
                    let drawY = 0;
                    if (align === 'center') {
                        drawY = (canvasHeight - img.naturalHeight) / 2;
                    } else if (align === 'end') {
                        drawY = canvasHeight - img.naturalHeight;
                    }
                    ctx.drawImage(img, currentOffset, drawY);
                    currentOffset += img.naturalWidth + spacing;
                });
            } else if (mode === 'vertical') {
                imageQueue.forEach(item => {
                    const img = item.imgElement;
                    let drawX = 0;
                    if (align === 'center') {
                        drawX = (canvasWidth - img.naturalWidth) / 2;
                    } else if (align === 'end') {
                        drawX = canvasWidth - img.naturalWidth;
                    }
                    ctx.drawImage(img, drawX, currentOffset);
                    currentOffset += img.naturalHeight + spacing;
                });
            } else if (mode === 'grid') {
                const cols = Math.ceil(Math.sqrt(imageQueue.length));
                
                let colWidths = new Array(cols).fill(0);
                imageQueue.forEach((item, index) => {
                    const c = index % cols;
                    colWidths[c] = Math.max(colWidths[c], item.imgElement.naturalWidth);
                });

                let xOffsets = [0];
                for(let i=0; i<cols-1; i++) {
                    xOffsets.push(xOffsets[i] + colWidths[i] + spacing);
                }

                // Grid draw
                let rowYOffset = 0;
                let currentMaxRowHeight = 0;

                imageQueue.forEach((item, index) => {
                    const c = index % cols;
                    const img = item.imgElement;
                    
                    if (c === 0 && index > 0) {
                        rowYOffset += currentMaxRowHeight + spacing;
                        currentMaxRowHeight = 0;
                    }

                    currentMaxRowHeight = Math.max(currentMaxRowHeight, img.naturalHeight);

                    let drawX = xOffsets[c];
                    let drawY = rowYOffset;

                    // Align alignment
                    if (align === 'center') {
                        drawX += (colWidths[c] - img.naturalWidth) / 2;
                    } else if (align === 'end') {
                        drawX += colWidths[c] - img.naturalWidth;
                    }

                    ctx.drawImage(img, drawX, drawY);
                });
            }
        }

        downloadBtn.addEventListener('click', () => {
            if (imageQueue.length === 0) return;

            previewCanvas.toBlob((blob) => {
                if (blob) {
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = url;
                    a.download = `combined-images.png`;
                    document.body.appendChild(a);
                    a.click();
                    setTimeout(() => {
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    }, 100);
                } else {
                    showAlert('Error generating combined image.');
                }
            }, 'image/png');
        });

        resetBtn.addEventListener('click', resetTool);

        function resetTool() {
            imageQueue = [];
            pCtx = null;
            ctx.clearRect(0, 0, previewCanvas.width, previewCanvas.height);
            fileQueueList.innerHTML = '';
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
