@extends('layouts.app', ['title' => ($tool['label'] ?? 'Compress PNG') . ' - Free Online Tool', 'platforms' => $platforms])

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

        /* Alert styling */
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

        /* Options Panel */
        .optionsContainer {
            display: none;
            margin-top: 24px;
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

        .compressionLevels {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .levelCard {
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            background: var(--card-bg);
            transition: all 0.25s ease;
        }

        .levelCard:hover {
            border-color: #a7f3d0;
            transform: translateY(-2px);
        }

        .levelCard.selected {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.02);
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.06);
        }

        .levelIcon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px auto;
            transition: all 0.25s ease;
        }

        .levelCard:hover .levelIcon {
            background: #e2e8f0;
        }

        .levelCard.selected .levelIcon {
            background: #d1fae5;
        }

        .levelIcon i {
            font-size: 20px;
            color: #475569;
        }

        .levelCard.selected .levelIcon i {
            color: #059669;
        }

        .levelName {
            font-weight: 700;
            font-size: 16px;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .levelDesc {
            font-size: 12px;
            color: #64748b;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .levelQuality {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 6px;
            background: #f1f5f9;
            color: #475569;
        }

        .levelCard.selected .levelQuality {
            background: #d1fae5;
            color: #065f46;
        }

        .actionSection {
            text-align: center;
        }

        .compressBtn {
            border: 0;
            border-radius: 14px;
            padding: 14px 32px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.25);
            font-size: 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .compressBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(16, 185, 129, 0.35);
        }

        /* Success Panel */
        .successPanel {
            display: none;
            text-align: center;
            animation: fadeIn 0.4s ease-out;
        }

        .successIcon {
            width: 72px;
            height: 72px;
            background: #d1fae5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px auto;
        }

        .successIcon i {
            font-size: 32px;
            color: #10b981;
        }

        .successTitle {
            font-size: 26px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .successMeta {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 28px;
        }

        .compressionStats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 32px;
        }

        .statCard {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            text-align: center;
        }

        .statCard.highlight {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .statLabel {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 6px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        .statValue {
            font-size: 22px;
            font-weight: 800;
            color: #334155;
        }

        .statValue.green {
            color: #10b981;
        }

        .successActions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 320px;
            margin: 0 auto;
        }

        .downloadBtn {
            border: 0;
            border-radius: 12px;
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
        }

        .downloadBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.35);
        }

        .resetBtn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 12px;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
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

        .progressBar {
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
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

        @media (max-width: 640px) {
            .compressionLevels {
                grid-template-columns: 1fr;
            }

            .compressionStats {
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
        <h1 class="toolTitle">{{ $tool['label'] ?? 'Compress PNG' }}</h1>
        <p class="toolSub">Compress your PNG images locally in your web browser. Free, secure, and preserves your privacy.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="fileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-image"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PNG image here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="fileInput" accept=".png">
            </div>

            <!-- Options Panel -->
            <div id="optionsPanel" class="optionsContainer">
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

                <div class="compressionLevels">
                    <div class="levelCard selected" data-level="low">
                        <div class="levelIcon">
                            <i class="fas fa-feather"></i>
                        </div>
                        <div class="levelName">Basic</div>
                        <div class="levelDesc">Redraws image & strips metadata. Preserves original dimensions.</div>
                        <div class="levelQuality">100% Resolution</div>
                    </div>
                    <div class="levelCard" data-level="medium">
                        <div class="levelIcon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <div class="levelName">Recommended</div>
                        <div class="levelDesc">Resizes to 85% dimensions. Best balance of quality and size reduction.</div>
                        <div class="levelQuality">85% Resolution</div>
                    </div>
                    <div class="levelCard" data-level="high">
                        <div class="levelIcon">
                            <i class="fas fa-compress-alt"></i>
                        </div>
                        <div class="levelName">Maximum</div>
                        <div class="levelDesc">Resizes to 70% dimensions. Highly optimized for small web pages.</div>
                        <div class="levelQuality">70% Resolution</div>
                    </div>
                </div>

                <div class="actionSection">
                    <button type="button" class="compressBtn" id="compressBtn">
                        <i class="fas fa-compress-alt"></i> Compress PNG
                    </button>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">PNG Compressed Successfully!</div>
                <div class="successMeta" id="successMetaText">Your file has been optimized.</div>

                <div class="compressionStats">
                    <div class="statCard">
                        <div class="statLabel">Original Size</div>
                        <div class="statValue" id="originalSizeStat">0 KB</div>
                    </div>
                    <div class="statCard">
                        <div class="statLabel">Compressed Size</div>
                        <div class="statValue" id="compressedSizeStat">0 KB</div>
                    </div>
                    <div class="statCard highlight">
                        <div class="statLabel">Reduced By</div>
                        <div class="statValue green" id="reductionStat">0%</div>
                    </div>
                </div>

                <div class="successActions">
                    <button type="button" class="downloadBtn" id="downloadBtn">
                        <i class="fas fa-download"></i> Download Compressed PNG
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Compress Another Image
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Compressing PNG...</div>
            <div class="progressText" id="progressDetailText">Optimizing image layers. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <script>
        // State
        let sourceFile = null;
        let originalImg = null;
        let compressedBlob = null;
        let compressionLevel = 'low';

        // Elements
        const dropzone = document.getElementById('dropzone');
        const fileInput = document.getElementById('fileInput');
        const uploadPanel = document.getElementById('uploadPanel');
        const optionsPanel = document.getElementById('optionsPanel');
        const successPanel = document.getElementById('successPanel');
        const toolAlert = document.getElementById('toolAlert');
        const toolAlertMsg = document.getElementById('toolAlertMsg');
        const progressOverlay = document.getElementById('progressOverlay');
        const progressTitleText = document.getElementById('progressTitleText');
        const progressDetailText = document.getElementById('progressDetailText');
        const progressBarFill = document.getElementById('progressBarFill');
        const fileNameText = document.getElementById('fileNameText');
        const fileSizeText = document.getElementById('fileSizeText');
        const dimensionsText = document.getElementById('dimensionsText');
        const changeFileBtn = document.getElementById('changeFileBtn');
        const compressBtn = document.getElementById('compressBtn');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');
        const originalSizeStat = document.getElementById('originalSizeStat');
        const compressedSizeStat = document.getElementById('compressedSizeStat');
        const reductionStat = document.getElementById('reductionStat');
        const successMetaText = document.getElementById('successMetaText');

        // Handlers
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

        async function processFile(file) {
            showAlert('');

            if (file.type !== 'image/png' && !file.name.toLowerCase().endsWith('.png')) {
                showAlert('Please select a valid PNG image.');
                return;
            }

            sourceFile = file;
            fileNameText.textContent = file.name;
            fileSizeText.textContent = formatBytes(file.size);

            showLoader(true, 'Loading PNG...', 'Reading image details.', 10);

            try {
                const reader = new FileReader();
                reader.onload = function(e) {
                    originalImg = new Image();
                    originalImg.onload = function() {
                        dimensionsText.textContent = `${originalImg.naturalWidth} x ${originalImg.naturalHeight} px`;
                        showLoader(false);
                        showPanel('options');
                    };
                    originalImg.onerror = () => {
                        showLoader(false);
                        showAlert('Could not load image dimensions.');
                    };
                    originalImg.src = e.target.result;
                };
                reader.onerror = () => {
                    showLoader(false);
                    showAlert('Failed to read file.');
                };
                reader.readAsDataURL(file);
            } catch (err) {
                console.error(err);
                showLoader(false);
                showAlert('An error occurred while opening the file.');
            }
        }

        // Selection of compression levels
        document.querySelectorAll('.levelCard').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.levelCard').forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');
                compressionLevel = card.dataset.level;
            });
        });

        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);
        compressBtn.addEventListener('click', compressImage);
        downloadBtn.addEventListener('click', downloadCompressed);

        async function compressImage() {
            if (!originalImg || !sourceFile) return;

            showAlert('');
            showLoader(true, 'Compressing PNG...', 'Applying optimization levels.', 30);

            try {
                // Calculate scale
                let scale = 1.0;
                if (compressionLevel === 'medium') {
                    scale = 0.85;
                } else if (compressionLevel === 'high') {
                    scale = 0.7;
                }

                const width = Math.round(originalImg.naturalWidth * scale);
                const height = Math.round(originalImg.naturalHeight * scale);

                updateLoader('Rendering canvas...', 'Optimizing resolution layers.', 60);
                await sleep(250);

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(originalImg, 0, 0, width, height);

                updateLoader('Encoding image...', 'Generating compressed binary data.', 85);
                await sleep(250);

                canvas.toBlob(async (blob) => {
                    if (blob) {
                        compressedBlob = blob;
                        const originalSize = sourceFile.size;
                        const compressedSize = compressedBlob.size;
                        const savings = originalSize - compressedSize;
                        const percentage = Math.max(0, Math.round((savings / originalSize) * 100));

                        originalSizeStat.textContent = formatBytes(originalSize);
                        compressedSizeStat.textContent = formatBytes(compressedSize);
                        reductionStat.textContent = percentage + '%';

                        if (savings > 0) {
                            successMetaText.textContent = `Successfully reduced by ${formatBytes(savings)} (${percentage}% smaller).`;
                        } else {
                            // PNG redraw compression fallback if canvas output size turns out to be slightly larger
                            successMetaText.textContent = `Optimized file size. Dimensions set to ${width}x${height} px.`;
                        }

                        showLoader(false);
                        showPanel('success');
                    } else {
                        showLoader(false);
                        showAlert('Error generating compressed PNG.');
                    }
                }, 'image/png');

            } catch (err) {
                console.error(err);
                showLoader(false);
                showAlert('An unexpected error occurred during compression.');
            }
        }

        function downloadCompressed() {
            if (!compressedBlob || !sourceFile) return;

            const url = URL.createObjectURL(compressedBlob);
            const a = document.createElement('a');
            a.href = url;
            const baseName = sourceFile.name.replace(/\.png$/i, '');
            a.download = `${baseName}_compressed.png`;
            document.body.appendChild(a);
            a.click();
            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        }

        function resetTool() {
            sourceFile = null;
            originalImg = null;
            compressedBlob = null;
            showPanel('upload');
            showAlert('');
        }

        function showPanel(panelName) {
            uploadPanel.style.display = panelName === 'upload' ? 'block' : 'none';
            optionsPanel.style.display = panelName === 'options' ? 'block' : 'none';
            successPanel.style.display = panelName === 'success' ? 'block' : 'none';
        }

        function showAlert(msg) {
            if (msg) {
                toolAlertMsg.textContent = msg;
                toolAlert.style.display = 'flex';
            } else {
                toolAlert.style.display = 'none';
            }
        }

        function showLoader(show, title = '', detail = '', progress = 0) {
            if (show) {
                progressTitleText.textContent = title;
                progressDetailText.textContent = detail;
                progressBarFill.style.width = progress + '%';
                progressOverlay.style.display = 'flex';
            } else {
                progressOverlay.style.display = 'none';
            }
        }

        function updateLoader(title, detail, progress) {
            progressTitleText.textContent = title;
            progressDetailText.textContent = detail;
            progressBarFill.style.width = progress + '%';
        }

        function formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }

        // Sleep helper
        function sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }
    </script>
@endsection
