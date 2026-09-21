@extends('layouts.app', ['title' => ($tool['label'] ?? 'SVG Converter') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .toolWrap {
            max-width: 900px;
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

        /* Files Listing */
        .filesContainer {
            display: none;
            margin-top: 24px;
        }

        .filesHeader {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .fileListInfo {
            font-size: 14px;
            color: #334155;
            font-weight: 600;
        }

        .changeFileBtn {
            background: transparent;
            border: 1px solid #cbd5e1;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .changeFileBtn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .fileQueue {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 24px;
            max-height: 300px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .fileRow {
            display: flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            gap: 16px;
        }

        .filePreview {
            width: 48px;
            height: 48px;
            background: #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            font-size: 20px;
            color: #64748b;
            flex-shrink: 0;
        }

        .filePreview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .fileDetails {
            flex-grow: 1;
            min-width: 0;
        }

        .fileName {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fileSize {
            font-size: 12px;
            color: #64748b;
        }

        .fileStatus {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .status-ready { background: #f1f5f9; color: #475569; }
        .status-converting { background: #eff6ff; color: #2563eb; }
        .status-success { background: #ecfdf5; color: #059669; }
        .status-error { background: #fef2f2; color: #dc2626; }

        .removeFileBtn {
            background: transparent;
            border: 0;
            color: #94a3b8;
            cursor: pointer;
            font-size: 16px;
            padding: 4px;
            transition: color 0.2s ease;
        }

        .removeFileBtn:hover {
            color: #ef4444;
        }

        /* Settings Option */
        .settingsSection {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 24px;
            text-align: left;
        }

        .settingsLabel {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
            display: block;
        }

        .settingsSelect {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            color: #334155;
            outline: none;
            background-color: #fff;
            cursor: pointer;
            transition: border-color 0.2s ease;
        }

        .settingsSelect:focus {
            border-color: #10b981;
        }

        /* Action Section */
        .actionSection {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            border-top: 1px solid #f1f5f9;
            padding-top: 20px;
        }

        .convertBtn {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border: 0;
            padding: 12px 28px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
            transition: all 0.2s ease;
        }

        .convertBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -3px rgba(16, 185, 129, 0.4);
        }

        /* Success Card */
        .successPanel {
            display: none;
            text-align: center;
            animation: fadeIn 0.4s ease;
        }

        .successIcon {
            width: 72px;
            height: 72px;
            background: #ecfdf5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            color: #059669;
            font-size: 32px;
        }

        .successTitle {
            font-size: 24px;
            font-weight: 800;
            color: #064e3b;
            margin-bottom: 8px;
        }

        .successMeta {
            font-size: 14px;
            color: #047857;
            margin-bottom: 24px;
        }

        .resultsGrid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
            text-align: left;
        }

        .resultCard {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .resultThumb {
            height: 120px;
            background: #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .resultThumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .resultName {
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .resultDownloadBtn {
            background: #10b981;
            border: 0;
            color: #fff;
            padding: 8px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background 0.2s ease;
        }

        .resultDownloadBtn:hover {
            background: #059669;
        }

        .successActions {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .downloadAllBtn {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border: 0;
            padding: 12px 28px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
            transition: all 0.2s ease;
        }

        .downloadAllBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px -3px rgba(16, 185, 129, 0.4);
        }

        .resetBtn {
            background: transparent;
            border: 1.5px solid #cbd5e1;
            padding: 12px 28px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .resetBtn:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        /* Progress Modal */
        .progressOverlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .progressBox {
            background: #ffffff;
            border-radius: 24px;
            padding: 32px;
            width: 90%;
            max-width: 440px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .spinner {
            width: 48px;
            height: 48px;
            border: 4px solid #f1f5f9;
            border-top: 4px solid #10b981;
            border-radius: 50%;
            margin: 0 auto 18px auto;
            animation: spin 1s linear infinite;
        }

        .progressTitle {
            font-size: 18px;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .progressDetail {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 18px;
        }

        .progressBar {
            height: 8px;
            background: #f1f5f9;
            border-radius: 4px;
            overflow: hidden;
            position: relative;
        }

        .progressBarFill {
            height: 100%;
            background: linear-gradient(90deg, #10b981 0%, #059669 100%);
            width: 0%;
            transition: width 0.1s ease;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

    <div class="toolWrap">
        <div class="toolHeader">
            <h1 class="toolTitle">{{ $tool['label'] }}</h1>
            <p class="toolSub">Convert SVG vector files to PNG, JPG, or WEBP format instantly inside your web browser. Free, private, and secure.</p>
        </div>

        <div class="toolCard">
            <!-- Upload Section -->
            <div id="uploadPanel">
                <label class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-import"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your SVG files here or click to browse</div>
                    <div class="uploadLimit">Supports batch conversion of multiple SVG files</div>
                    <input type="file" id="fileInput" accept=".svg" multiple>
                </label>
            </div>

            <!-- Queue Section -->
            <div id="queuePanel" class="filesContainer">
                <div class="filesHeader">
                    <div class="fileListInfo" id="fileListInfo">0 files selected</div>
                    <button type="button" class="changeFileBtn" id="addMoreBtn">
                        <i class="fas fa-plus"></i> Add more files
                    </button>
                </div>
                
                <div class="fileQueue" id="fileQueue">
                    <!-- Queued files row items go here dynamically -->
                </div>

                <!-- Settings -->
                <div class="settingsSection">
                    <label class="settingsLabel" for="targetFormat">Output Image Format</label>
                    <select class="settingsSelect" id="targetFormat">
                        <option value="png">PNG (Supports transparent background)</option>
                        <option value="jpg">JPEG (Standard, compressed, white background)</option>
                        <option value="webp">WEBP (Highly optimized web format)</option>
                    </select>
                </div>

                <div class="actionSection">
                    <button type="button" class="resetBtn" id="clearQueueBtn">Clear</button>
                    <button type="button" class="convertBtn" id="convertBtn">
                        <i class="fas fa-magic"></i> Convert SVG Files
                    </button>
                </div>
            </div>

            <!-- Success Section -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="successTitle" id="successTitle"></div>
                <div class="successMeta" id="successMeta"></div>
                
                <div class="resultsGrid" id="resultsGrid">
                    <!-- Converted outputs display here dynamically -->
                </div>

                <div class="successActions">
                    <button type="button" class="downloadAllBtn" id="downloadAllBtn">
                        <i class="fas fa-file-archive"></i> Download All as ZIP
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Convert More Images
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Modal -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitle">Converting SVG...</div>
            <div class="progressDetail" id="progressDetail">Rendering vector graphic components. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>


        <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
        <script>
            // Converter state
            let fileQueue = [];
            let convertedFiles = [];

            // UI Elements
            const dropzone = document.getElementById('dropzone');
            const fileInput = document.getElementById('fileInput');
            const uploadPanel = document.getElementById('uploadPanel');
            const queuePanel = document.getElementById('queuePanel');
            const successPanel = document.getElementById('successPanel');
            const fileQueueDiv = document.getElementById('fileQueue');
            const fileListInfo = document.getElementById('fileListInfo');
            const addMoreBtn = document.getElementById('addMoreBtn');
            const clearQueueBtn = document.getElementById('clearQueueBtn');
            const convertBtn = document.getElementById('convertBtn');
            const successMeta = document.getElementById('successMeta');
            const resultsGrid = document.getElementById('resultsGrid');
            const downloadAllBtn = document.getElementById('downloadAllBtn');
            const resetBtn = document.getElementById('resetBtn');
            const progressOverlay = document.getElementById('progressOverlay');
            const progressBarFill = document.getElementById('progressBarFill');
            const progressDetail = document.getElementById('progressDetail');
            const targetFormatSelect = document.getElementById('targetFormat');

            // If svg-to-png specific alias is used
            const currentSlug = "{{ $tool['slug'] ?? 'svg-converter' }}";
            if (currentSlug === 'svg-to-png') {
                targetFormatSelect.value = 'png';
                document.querySelector('.settingsSection').style.display = 'none';
                document.getElementById('convertBtn').innerHTML = '<i class="fas fa-magic"></i> Convert to PNG';
                document.querySelector('.uploadTitle').textContent = 'Drag & drop your SVG files here or click to browse';
                document.querySelector('.uploadLimit').textContent = 'Supports batch conversion of multiple SVG files to PNG';
            }

            // Handle file additions
            function addFiles(files) {
                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    if (file.type !== 'image/svg+xml' && !file.name.toLowerCase().endsWith('.svg')) {
                        alert(`File "${file.name}" is not a valid SVG file.`);
                        continue;
                    }
                    
                    // Prevent duplicate files
                    if (fileQueue.some(f => f.name === file.name && f.size === file.size)) {
                        continue;
                    }

                    fileQueue.push(file);
                }

                updateQueueUI();
            }

            function updateQueueUI() {
                if (fileQueue.length === 0) {
                    uploadPanel.style.display = 'block';
                    queuePanel.style.display = 'none';
                    successPanel.style.display = 'none';
                    return;
                }

                uploadPanel.style.display = 'none';
                queuePanel.style.display = 'block';
                successPanel.style.display = 'none';

                fileListInfo.textContent = `${fileQueue.length} ${fileQueue.length === 1 ? 'file' : 'files'} selected`;
                fileQueueDiv.innerHTML = '';

                fileQueue.forEach((file, index) => {
                    const row = document.createElement('div');
                    row.className = 'fileRow';

                    const preview = document.createElement('div');
                    preview.className = 'filePreview';
                    preview.innerHTML = '<i class="fas fa-vector-square"></i>';

                    // Read SVG text to show as thumbnail preview (safely)
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(e.target.result, 'image/svg+xml');
                        const svgElement = doc.querySelector('svg');
                        if (svgElement) {
                            svgElement.style.width = '100%';
                            svgElement.style.height = '100%';
                            preview.innerHTML = '';
                            preview.appendChild(svgElement);
                        }
                    };
                    reader.readAsText(file);

                    const details = document.createElement('div');
                    details.className = 'fileDetails';

                    const name = document.createElement('div');
                    name.className = 'fileName';
                    name.textContent = file.name;

                    const size = document.createElement('div');
                    size.className = 'fileSize';
                    size.textContent = formatBytes(file.size);

                    details.appendChild(name);
                    details.appendChild(size);

                    const status = document.createElement('span');
                    status.className = 'fileStatus status-ready';
                    status.textContent = 'Ready';

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'removeFileBtn';
                    removeBtn.innerHTML = '<i class="fas fa-trash-alt"></i>';
                    removeBtn.onclick = () => {
                        fileQueue.splice(index, 1);
                        updateQueueUI();
                    };

                    row.appendChild(preview);
                    row.appendChild(details);
                    row.appendChild(status);
                    row.appendChild(removeBtn);

                    fileQueueDiv.appendChild(row);
                });
            }

            function formatBytes(bytes, decimals = 2) {
                if (bytes === 0) return '0 Bytes';
                const k = 1024;
                const dm = decimals < 0 ? 0 : decimals;
                const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
            }

            // Drag and drop event listeners
            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });

            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('dragover');
            });

            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('dragover');
                if (e.dataTransfer.files.length > 0) {
                    addFiles(e.dataTransfer.files);
                }
            });

            fileInput.addEventListener('change', (e) => {
                if (e.target.files.length > 0) {
                    addFiles(e.target.files);
                }
            });

            addMoreBtn.addEventListener('click', () => {
                fileInput.click();
            });

            clearQueueBtn.addEventListener('click', () => {
                fileQueue = [];
                updateQueueUI();
            });

            // Conversion Logic
            convertBtn.addEventListener('click', async () => {
                if (fileQueue.length === 0) return;

                const targetFormat = targetFormatSelect.value;

                // Show progress overlay
                progressOverlay.style.display = 'flex';
                progressBarFill.style.width = '0%';
                convertedFiles = [];

                for (let i = 0; i < fileQueue.length; i++) {
                    const file = fileQueue[i];
                    const percent = Math.round((i / fileQueue.length) * 100);
                    progressBarFill.style.width = `${percent}%`;
                    progressDetail.textContent = `Converting SVG image ${i + 1} of ${fileQueue.length}: ${file.name}`;

                    try {
                        const imageBlob = await convertSvgToRaster(file, targetFormat);
                        const convertedName = file.name.replace(/\.svg$/i, '') + '.' + targetFormat;
                        convertedFiles.push({
                            name: convertedName,
                            blob: imageBlob,
                            size: imageBlob.size,
                            url: URL.createObjectURL(imageBlob)
                        });
                    } catch (err) {
                        console.error('Failed to convert file:', file.name, err);
                        alert(`Failed to convert SVG file "${file.name}".`);
                    }
                }

                progressBarFill.style.width = '100%';
                setTimeout(() => {
                    progressOverlay.style.display = 'none';
                    showResults(targetFormat);
                }, 400);
            });

            function convertSvgToRaster(file, format) {
                return new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const svgText = e.target.result;
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(svgText, 'image/svg+xml');
                        const svgElement = doc.querySelector('svg');
                        
                        if (!svgElement) {
                            reject(new Error('Invalid SVG xml structure'));
                            return;
                        }

                        // Try to get natural width/height or use viewbox
                        let width = parseFloat(svgElement.getAttribute('width')) || 800;
                        let height = parseFloat(svgElement.getAttribute('height')) || 600;

                        const viewBox = svgElement.getAttribute('viewBox');
                        if (viewBox) {
                            const parts = viewBox.split(/\s+/);
                            if (parts.length === 4) {
                                const vbWidth = parseFloat(parts[2]);
                                const vbHeight = parseFloat(parts[3]);
                                if (!svgElement.getAttribute('width')) width = vbWidth;
                                if (!svgElement.getAttribute('height')) height = vbHeight;
                            }
                        }

                        // Set canvas sizes
                        const canvas = document.createElement('canvas');
                        canvas.width = width;
                        canvas.height = height;
                        const ctx = canvas.getContext('2d');

                        if (format === 'jpg') {
                            ctx.fillStyle = '#FFFFFF';
                            ctx.fillRect(0, 0, width, height);
                        }

                        // Load SVG blob into image element
                        const svgBlob = new Blob([svgText], { type: 'image/svg+xml;charset=utf-8' });
                        const blobUrl = URL.createObjectURL(svgBlob);

                        const img = new Image();
                        img.onload = function() {
                            ctx.drawImage(img, 0, 0, width, height);
                            URL.revokeObjectURL(blobUrl);

                            const mimeType = format === 'jpg' ? 'image/jpeg' : (format === 'webp' ? 'image/webp' : 'image/png');
                            const quality = format === 'jpg' ? 0.92 : (format === 'webp' ? 0.92 : undefined);

                            canvas.toBlob((blob) => {
                                if (blob) {
                                    resolve(blob);
                                } else {
                                    reject(new Error('Canvas rasterization failed'));
                                }
                            }, mimeType, quality);
                        };

                        img.onerror = function() {
                            URL.revokeObjectURL(blobUrl);
                            reject(new Error('Failed to load SVG into Image element'));
                        };

                        img.src = blobUrl;
                    };
                    reader.onerror = () => reject(new Error('Failed to read SVG file'));
                    reader.readAsText(file);
                });
            }

            function showResults(format) {
                uploadPanel.style.display = 'none';
                queuePanel.style.display = 'none';
                successPanel.style.display = 'block';
        const _st = document.getElementById('successTitle'); if (_st && !_st.textContent) { _st.textContent = 'Conversion Complete!'; }

                successMeta.textContent = `Converted ${convertedFiles.length} of ${fileQueue.length} ${fileQueue.length === 1 ? 'image' : 'images'} successfully.`;
                resultsGrid.innerHTML = '';

                convertedFiles.forEach(file => {
                    const card = document.createElement('div');
                    card.className = 'resultCard';

                    const thumb = document.createElement('div');
                    thumb.className = 'resultThumb';
                    const img = document.createElement('img');
                    img.src = file.url;
                    thumb.appendChild(img);

                    const name = document.createElement('div');
                    name.className = 'resultName';
                    name.textContent = file.name;
                    name.title = file.name;

                    const downloadLink = document.createElement('a');
                    downloadLink.href = file.url;
                    downloadLink.download = file.name;
                    downloadLink.className = 'resultDownloadBtn';
                    downloadLink.innerHTML = '<i class="fas fa-download"></i> Download';

                    card.appendChild(thumb);
                    card.appendChild(name);
                    card.appendChild(downloadLink);

                    resultsGrid.appendChild(card);
                });

                // Show/hide ZIP button based on multiple files
                if (convertedFiles.length > 1) {
                    downloadAllBtn.style.display = 'flex';
                } else {
                    downloadAllBtn.style.display = 'none';
                }
            }

            downloadAllBtn.addEventListener('click', async () => {
                if (convertedFiles.length === 0) return;

                const zip = new JSZip();
                convertedFiles.forEach(file => {
                    zip.file(file.name, file.blob);
                });

                progressOverlay.style.display = 'flex';
                progressBarFill.style.width = '50%';
                progressDetail.textContent = 'Generating ZIP archive...';

                const content = await zip.generateAsync({ type: 'blob' });
                progressBarFill.style.width = '100%';

                const zipUrl = URL.createObjectURL(content);
                const a = document.createElement('a');
                a.href = zipUrl;
                a.download = `converted-${targetFormatSelect.value}-images.zip`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);

                setTimeout(() => {
                    progressOverlay.style.display = 'none';
                }, 400);
            });

            resetBtn.addEventListener('click', () => {
                fileQueue = [];
                convertedFiles = [];
                updateQueueUI();
            });
        </script>

@endsection
