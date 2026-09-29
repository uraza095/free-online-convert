@extends('layouts.app', ['title' => ($tool['label'] ?? 'PNG to Base64 Converter') . ' - Free Online Tool', 'platforms' => $platforms])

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

        /* Details & Output Panel */
        .outputContainer {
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

        .converterWorkspace {
            display: grid;
            grid-template-columns: 240px 1fr;
            gap: 24px;
        }

        .previewSection {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 200px;
        }

        .previewFrame {
            max-width: 100%;
            max-height: 220px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><rect width="10" height="10" fill="%23f1f5f9"/><rect x="10" y="10" width="10" height="10" fill="%23f1f5f9"/></svg>');
            background-color: #ffffff;
            padding: 4px;
        }

        .resultsSection {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .outputGroup {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .outputHeader {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .outputLabel {
            font-weight: 700;
            font-size: 14px;
            color: #334155;
        }

        .outputActions {
            display: flex;
            gap: 8px;
        }

        .actionBtn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .actionBtn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .actionBtn.success {
            background: #d1fae5;
            border-color: #86efac;
            color: #065f46;
        }

        .outputField {
            width: 100%;
            height: 90px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px 12px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            background: #fafafa;
            color: #334155;
            resize: none;
            outline: none;
            transition: all 0.2s ease;
        }

        .outputField:focus {
            border-color: #10b981;
            background: #ffffff;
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
            .converterWorkspace {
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
        <h1 class="toolTitle">{{ $tool['label'] ?? 'PNG to Base64' }}</h1>
        <p class="toolSub">Convert PNG images to Base64 strings instantly inside your browser. No files are uploaded to any server.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-code"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PNG image here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="fileInput" accept=".png">
            </div>

            <!-- Output Panel -->
            <div id="outputPanel" class="outputContainer">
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

                <div class="converterWorkspace">
                    <div class="previewSection">
                        <img id="previewImg" class="previewFrame" src="" alt="Preview">
                    </div>

                    <div class="resultsSection">
                        <div class="outputGroup">
                            <div class="outputHeader">
                                <span class="outputLabel">Data URI (Base64)</span>
                                <div class="outputActions">
                                    <button type="button" class="actionBtn" onclick="copyText('dataUriText', this)">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            <textarea id="dataUriText" class="outputField" readonly></textarea>
                        </div>

                        <div class="outputGroup">
                            <div class="outputHeader">
                                <span class="outputLabel">Raw Base64</span>
                                <div class="outputActions">
                                    <button type="button" class="actionBtn" onclick="copyText('rawBase64Text', this)">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            <textarea id="rawBase64Text" class="outputField" readonly></textarea>
                        </div>

                        <div class="outputGroup">
                            <div class="outputHeader">
                                <span class="outputLabel">HTML Image Tag</span>
                                <div class="outputActions">
                                    <button type="button" class="actionBtn" onclick="copyText('htmlTagText', this)">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            <textarea id="htmlTagText" class="outputField" readonly></textarea>
                        </div>

                        <div class="outputGroup">
                            <div class="outputHeader">
                                <span class="outputLabel">CSS Background Image</span>
                                <div class="outputActions">
                                    <button type="button" class="actionBtn" onclick="copyText('cssBgText', this)">
                                        <i class="fas fa-copy"></i> Copy
                                    </button>
                                </div>
                            </div>
                            <textarea id="cssBgText" class="outputField" readonly></textarea>
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 32px;">
                    <button type="button" class="resetBtn" id="resetBtn">Convert Another Image</button>
                </div>
            </div>
        </div>

        <!-- Related PNG Tools -->
        <div style="margin-top: 40px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 28px; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.03);">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">
                    <i class="fas fa-layer-group" style="color: #059669; margin-right: 8px;"></i> Related Free PNG Tools
                </h3>
                <a href="/png" style="font-size: 13px; font-weight: 600; color: #059669; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    View All PNG Tools <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                </a>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px;">
                <a href="/png-rotator" style="display: block; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #0f172a;"><i class="fas fa-rotate" style="color: #0284c7; margin-right: 6px;"></i> PNG Rotator</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Rotate PNGs by 90°, 180°, 270° or custom angles with alpha transparency.</div>
                </a>
                <a href="/png-quality-optimizer" style="display: block; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #0f172a;"><i class="fas fa-wand-magic-sparkles" style="color: #059669; margin-right: 6px;"></i> Quality Optimizer</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Enhance sharpness, adjust contrast and optimize clarity without data loss.</div>
                </a>
                <a href="/png-to-jpg" style="display: block; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #0f172a;"><i class="fas fa-image" style="color: #6366f1; margin-right: 6px;"></i> PNG to JPG</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Convert PNG to high-speed JPG with customizable compression and background.</div>
                </a>
                <a href="/png-to-webp" style="display: block; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #0f172a;"><i class="fas fa-file-image" style="color: #8b5cf6; margin-right: 6px;"></i> PNG to WebP</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Convert PNG to next-gen WebP to shrink image size and speed up page load.</div>
                </a>
                <a href="/compress-png" style="display: block; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #0f172a;"><i class="fas fa-compress" style="color: #10b981; margin-right: 6px;"></i> PNG Compressor</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Compress PNG file sizes up to 80% with lossless client-side quantization.</div>
                </a>
            </div>
        </div>
    </div>

    <!-- Progress Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Encoding to Base64...</div>
            <div class="progressText" id="progressDetailText">Processing image binary stream.</div>
        </div>
    </div>

    <script>
        // State
        let sourceFile = null;

        // Elements
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('fileInput');
        const uploadPanel = document.getElementById('uploadPanel');
        const outputPanel = document.getElementById('outputPanel');
        const toolAlert = document.getElementById('toolAlert');
        const toolAlertMsg = document.getElementById('toolAlertMsg');
        const progressOverlay = document.getElementById('progressOverlay');
        const fileNameText = document.getElementById('fileNameText');
        const fileSizeText = document.getElementById('fileSizeText');
        const dimensionsText = document.getElementById('dimensionsText');
        const changeFileBtn = document.getElementById('changeFileBtn');
        const resetBtn = document.getElementById('resetBtn');
        
        const previewImg = document.getElementById('previewImg');
        const dataUriText = document.getElementById('dataUriText');
        const rawBase64Text = document.getElementById('rawBase64Text');
        const htmlTagText = document.getElementById('htmlTagText');
        const cssBgText = document.getElementById('cssBgText');

        // File Selection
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
                const dataUrl = e.target.result;
                const base64Content = dataUrl.split(',')[1];

                // Render outputs
                previewImg.src = dataUrl;
                dataUriText.value = dataUrl;
                rawBase64Text.value = base64Content;
                htmlTagText.value = `<img src="${dataUrl}" alt="${file.name}">`;
                cssBgText.value = `background-image: url("${dataUrl}");`;

                // Load dimensions
                const img = new Image();
                img.onload = function() {
                    dimensionsText.textContent = `${img.naturalWidth} x ${img.naturalHeight} px`;
                    showLoader(false);
                    showPanel('output');
                };
                img.onerror = () => {
                    dimensionsText.textContent = 'N/A';
                    showLoader(false);
                    showPanel('output');
                };
                img.src = dataUrl;
            };
            reader.onerror = () => {
                showLoader(false);
                showAlert('Failed to convert image.');
            };
            reader.readAsDataURL(file);
        }

        function copyText(elementId, btn) {
            const textarea = document.getElementById(elementId);
            textarea.select();
            textarea.setSelectionRange(0, 99999); // For mobile devices

            try {
                navigator.clipboard.writeText(textarea.value).then(() => {
                    markSuccess(btn);
                }).catch(() => {
                    // Fallback
                    document.execCommand('copy');
                    markSuccess(btn);
                });
            } catch (err) {
                document.execCommand('copy');
                markSuccess(btn);
            }
        }

        function markSuccess(btn) {
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            btn.classList.add('success');
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.classList.remove('success');
            }, 2000);
        }

        function resetTool() {
            sourceFile = null;
            previewImg.src = '';
            dataUriText.value = '';
            rawBase64Text.value = '';
            htmlTagText.value = '';
            cssBgText.value = '';
            showPanel('upload');
            showAlert('');
        }

        function showPanel(panelName) {
            uploadPanel.style.display = panelName === 'upload' ? 'block' : 'none';
            outputPanel.style.display = panelName === 'output' ? 'block' : 'none';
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
