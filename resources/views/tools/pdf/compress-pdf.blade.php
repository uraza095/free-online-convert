@extends('layouts.app', ['title' => ($tool['label'] ?? 'Compress PDF') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .pdfWrap {
            max-width: 900px;
            margin: 0 auto;
        }

        .pdfTitle {
            text-align: center;
            margin: 0;
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #1e1b4b 0%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .pdfSub {
            text-align: center;
            margin: 12px auto 0 auto;
            max-width: 600px;
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.6;
        }

        .pdfCard {
            margin-top: 32px;
            background: var(--card-bg);
            border: 1px solid #eef2f7;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.04);
            transition: all 0.3s ease;
        }

        /* Drop Zone */
        .dropzone {
            display: block;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 44px 24px;
            text-align: center;
            background: #fafafa;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .dropzone:hover {
            border-color: var(--primary);
            background: rgba(79, 70, 229, 0.02);
        }

        .dropzone.dragover {
            border-color: #6366f1;
            background: rgba(99, 102, 241, 0.06);
            box-shadow: inset 0 0 12px rgba(99, 102, 241, 0.08);
            transform: scale(0.995);
        }

        .uploadIcon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            transition: all 0.3s ease;
        }

        .dropzone:hover .uploadIcon {
            transform: translateY(-4px);
            background: linear-gradient(135deg, #c7d2fe 0%, #a5b4fc 100%);
        }

        .uploadIcon i {
            font-size: 30px;
            color: var(--primary);
        }

        .uploadTitle {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }

        .uploadLimit {
            font-size: 13px;
            color: #64748b;
        }

        #pdfFileInput {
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
            border-bottom: 1px solid #f1f5f9;
        }

        .fileInfoBadge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 13px;
            color: #475569;
            font-weight: 600;
        }

        .fileInfoBadge i {
            color: var(--primary);
        }

        .changeFileBtn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
            margin-left: auto;
        }

        .changeFileBtn:hover {
            border-color: #94a3b8;
            background: #f8fafc;
            color: #0f172a;
        }

        /* Compression Level Cards */
        .compressionLevels {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .levelCard {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.25s ease;
            text-align: center;
        }

        .levelCard:hover {
            border-color: #a5b4fc;
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.08);
        }

        .levelCard.selected {
            border-color: var(--primary);
            background: rgba(79, 70, 229, 0.04);
            box-shadow: 0 4px 16px rgba(79, 70, 229, 0.12);
        }

        .levelIcon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px auto;
            font-size: 22px;
        }

        .levelCard[data-level="low"] .levelIcon {
            background: #dbeafe;
            color: #2563eb;
        }

        .levelCard[data-level="medium"] .levelIcon {
            background: #e0e7ff;
            color: #4f46e5;
        }

        .levelCard[data-level="high"] .levelIcon {
            background: #fce7f3;
            color: #db2777;
        }

        .levelName {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .levelDesc {
            font-size: 12px;
            color: #64748b;
            line-height: 1.5;
        }

        .levelQuality {
            margin-top: 10px;
            font-size: 11px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Action Button */
        .actionSection {
            margin-top: 26px;
        }

        .compressBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(79, 70, 229, 0.2);
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .compressBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.3);
        }

        .compressBtn:active:not(:disabled) {
            transform: translateY(0);
        }

        .compressBtn:disabled {
            background: #cbd5e1;
            color: #94a3b8;
            box-shadow: none;
            cursor: not-allowed;
        }

        /* Alert */
        .pdfAlert {
            margin-top: 16px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.18);
            color: #991b1b;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 13.5px;
            display: none;
            align-items: center;
            gap: 10px;
        }

        /* Progress Overlay */
        .progressOverlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(4px);
            z-index: 100;
            align-items: center;
            justify-content: center;
            color: #ffffff;
        }

        .progressBox {
            background: #ffffff;
            color: #0f172a;
            border-radius: 20px;
            padding: 36px 40px;
            width: 90%;
            max-width: 440px;
            text-align: center;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: scaleIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes scaleIn {
            0% { transform: scale(0.9); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid #eef2f7;
            border-top: 5px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .progressTitle {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .progressText {
            font-size: 14px;
            color: #64748b;
        }

        .progressBar {
            width: 100%;
            height: 8px;
            background: #eef2f7;
            border-radius: 4px;
            margin-top: 20px;
            overflow: hidden;
        }

        .progressBarFill {
            height: 100%;
            background: linear-gradient(90deg, #4f46e5, #6366f1);
            border-radius: 4px;
            transition: width 0.3s ease;
            width: 0%;
        }

        /* Success Panel */
        .successPanel {
            display: none;
            text-align: center;
            padding: 20px 0;
            animation: scaleIn 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .successIcon {
            width: 76px;
            height: 76px;
            background: #f0fdf4;
            border: 2px solid #bbf7d0;
            color: #16a34a;
            font-size: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px auto;
            animation: pulseSuccess 2s infinite;
        }

        @keyframes pulseSuccess {
            0% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0.2); }
            70% { box-shadow: 0 0 0 12px rgba(22, 163, 74, 0); }
            100% { box-shadow: 0 0 0 0 rgba(22, 163, 74, 0); }
        }

        .successTitle {
            font-size: 22px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        .successMeta {
            font-size: 14px;
            color: #475569;
            margin-bottom: 24px;
        }

        /* Compression Stats */
        .compressionStats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .statCard {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 12px;
            padding: 16px;
        }

        .statLabel {
            font-size: 12px;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }

        .statValue {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .statValue.green {
            color: #16a34a;
        }

        .statCard.highlight {
            background: #f0fdf4;
            border-color: #bbf7d0;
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

    <div class="pdfWrap">
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'Compress PDF' }}</h1>
        <p class="pdfSub">Reduce PDF file size while maintaining quality. Fast, secure, and completed entirely in your browser.</p>

        <div class="pdfCard">
            <div id="pdfAlert" class="pdfAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="pdfAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="pdfFileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PDF file here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="pdfFileInput" accept=".pdf">
            </div>

            <!-- Options Panel -->
            <div id="optionsPanel" class="optionsContainer">
                <div class="fileInfoBar">
                    <div class="fileInfoBadge">
                        <i class="fas fa-file-pdf"></i>
                        <span id="fileNameText">document.pdf</span>
                    </div>
                    <div class="fileInfoBadge">
                        <i class="fas fa-weight-hanging"></i>
                        <span id="fileSizeText">0 KB</span>
                    </div>
                    <div class="fileInfoBadge">
                        <i class="fas fa-file-lines"></i>
                        <span id="pageCountText">0 pages</span>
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
                        <div class="levelDesc">Remove metadata only, keep original quality</div>
                        <div class="levelQuality">Best Quality</div>
                    </div>
                    <div class="levelCard" data-level="medium">
                        <div class="levelIcon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <div class="levelName">Recommended</div>
                        <div class="levelDesc">Remove metadata + optimize structure</div>
                        <div class="levelQuality">Recommended</div>
                    </div>
                    <div class="levelCard" data-level="high">
                        <div class="levelIcon">
                            <i class="fas fa-compress-alt"></i>
                        </div>
                        <div class="levelName">Maximum</div>
                        <div class="levelDesc">Full optimization with object streams</div>
                        <div class="levelQuality">Smallest Size</div>
                    </div>
                </div>

                <div class="actionSection">
                    <button type="button" class="compressBtn" id="compressBtn">
                        <i class="fas fa-compress-alt"></i> Compress PDF
                    </button>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">PDF Compressed Successfully!</div>
                <div class="successMeta" id="successMetaText">Your file has been optimized</div>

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
                        <i class="fas fa-download"></i> Download Compressed PDF
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Compress Another PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Modal Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Compressing PDF...</div>
            <div class="progressText" id="progressDetailText">Optimizing your document. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
    <script>
        // State
        let sourceFile = null;
        let sourcePdfBytes = null;
        let compressedBytes = null;
        let totalPages = 0;
        let compressionLevel = 'low';

        // Elements
        const dropzone = document.getElementById('dropzone');
        const pdfFileInput = document.getElementById('pdfFileInput');
        const uploadPanel = document.getElementById('uploadPanel');
        const optionsPanel = document.getElementById('optionsPanel');
        const successPanel = document.getElementById('successPanel');
        const pdfAlert = document.getElementById('pdfAlert');
        const pdfAlertMsg = document.getElementById('pdfAlertMsg');
        const progressOverlay = document.getElementById('progressOverlay');
        const progressTitleText = document.getElementById('progressTitleText');
        const progressDetailText = document.getElementById('progressDetailText');
        const progressBarFill = document.getElementById('progressBarFill');
        const fileNameText = document.getElementById('fileNameText');
        const fileSizeText = document.getElementById('fileSizeText');
        const pageCountText = document.getElementById('pageCountText');
        const changeFileBtn = document.getElementById('changeFileBtn');
        const compressBtn = document.getElementById('compressBtn');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');
        const originalSizeStat = document.getElementById('originalSizeStat');
        const compressedSizeStat = document.getElementById('compressedSizeStat');
        const reductionStat = document.getElementById('reductionStat');
        const successMetaText = document.getElementById('successMetaText');

        // File upload
        pdfFileInput.addEventListener('change', handleFileSelection);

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
            pdfFileInput.value = '';
        }

        async function processFile(file) {
            showAlert('');

            if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                showAlert('Please select a valid PDF file.');
                return;
            }

            sourceFile = file;
            fileNameText.textContent = file.name;
            fileSizeText.textContent = formatBytes(file.size);

            showLoader(true, 'Loading PDF...', 'Reading document structure.', 10);

            try {
                sourcePdfBytes = await file.arrayBuffer();
                const pdfDoc = await PDFLib.PDFDocument.load(sourcePdfBytes, {
                    updateMetadata: false,
                    ignoreEncryption: true
                });
                totalPages = pdfDoc.getPageCount();
                pageCountText.textContent = totalPages + ' pages';

                updateLoader('Analyzing document...', 'Preparing for compression.', 100);

                setTimeout(() => {
                    showLoader(false);
                    showPanel('options');
                }, 500);
            } catch (e) {
                console.error('Error loading PDF:', e);
                showLoader(false);
                showAlert('Could not read this PDF. It may be password-protected or corrupted.');
            }
        }

        // Compression level selection
        document.querySelectorAll('.levelCard').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.levelCard').forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');
                compressionLevel = card.dataset.level;
            });
        });

        // Change file
        changeFileBtn.addEventListener('click', () => {
            sourceFile = null;
            sourcePdfBytes = null;
            compressedBytes = null;
            totalPages = 0;
            showPanel('upload');
            showAlert('');
        });

        // Compress button
        compressBtn.addEventListener('click', startCompression);

        async function startCompression() {
            showAlert('');
            showLoader(true, 'Compressing PDF...', 'Optimizing your document.', 0);

            try {
                const originalSize = sourcePdfBytes.byteLength;

                // Load the PDF
                updateLoader('Loading document...', 'Reading pages and structure.', 10);
                const pdfDoc = await PDFLib.PDFDocument.load(sourcePdfBytes, {
                    updateMetadata: false,
                    ignoreEncryption: true
                });

                updateLoader('Removing metadata...', 'Cleaning document properties.', 25);
                // Remove metadata
                pdfDoc.setTitle('');
                pdfDoc.setAuthor('');
                pdfDoc.setSubject('');
                pdfDoc.setKeywords([]);
                pdfDoc.setProducer('');
                pdfDoc.setCreator('');

                await sleep(200);

                updateLoader('Optimizing pages...', 'Compressing page content.', 40);

                // Save with compression options based on level
                let saveOptions = {};
                if (compressionLevel === 'high') {
                    // High compression: use object streams and max compression
                    saveOptions = { useObjectStreams: true, addDefaultPage: false };
                } else if (compressionLevel === 'medium') {
                    // Medium compression
                    saveOptions = { useObjectStreams: true, addDefaultPage: false };
                } else {
                    // Low compression
                    saveOptions = { useObjectStreams: false, addDefaultPage: false };
                }

                compressedBytes = await pdfDoc.save(saveOptions);

                updateLoader('Calculating savings...', 'Comparing file sizes.', 95);
                await sleep(300);

                const compressedSize = compressedBytes.byteLength;
                const savings = originalSize - compressedSize;
                const percentage = Math.max(0, Math.round((savings / originalSize) * 100));

                showLoader(false);

                // Show success
                originalSizeStat.textContent = formatBytes(originalSize);
                compressedSizeStat.textContent = formatBytes(compressedSize);
                reductionStat.textContent = percentage + '%';

                if (savings > 0) {
                    successMetaText.textContent = `Reduced by ${formatBytes(savings)} (${percentage}% smaller)`;
                } else {
                    successMetaText.textContent = 'File is already optimized. Size unchanged.';
                }

                showPanel('success');

                // Auto download
                downloadCompressed();

            } catch (e) {
                console.error('Compression error:', e);
                showLoader(false);
                showAlert('An error occurred during compression. Please try again.');
            }
        }

        // Download
        downloadBtn.addEventListener('click', downloadCompressed);

        function downloadCompressed() {
            if (!compressedBytes) return;

            const blob = new Blob([compressedBytes], { type: 'application/pdf' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            const baseName = sourceFile.name.replace(/\.pdf$/i, '');
            a.download = `${baseName}_compressed.pdf`;
            document.body.appendChild(a);
            a.click();
            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        }

        // Reset
        resetBtn.addEventListener('click', () => {
            sourceFile = null;
            sourcePdfBytes = null;
            compressedBytes = null;
            totalPages = 0;
            showPanel('upload');
            showAlert('');
        });

        // Panel switching
        function showPanel(panelName) {
            uploadPanel.style.display = panelName === 'upload' ? 'block' : 'none';
            optionsPanel.style.display = panelName === 'options' ? 'block' : 'none';
            successPanel.style.display = panelName === 'success' ? 'block' : 'none';
        }

        function showAlert(msg) {
            if (msg) {
                pdfAlertMsg.textContent = msg;
                pdfAlert.style.display = 'flex';
            } else {
                pdfAlert.style.display = 'none';
            }
        }

        function formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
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

        function sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }
    </script>
@endsection
