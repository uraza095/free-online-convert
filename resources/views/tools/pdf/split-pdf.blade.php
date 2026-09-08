@extends('layouts.app', ['title' => ($tool['label'] ?? 'Split PDF') . ' - Free Online Tool', 'platforms' => $platforms])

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

        /* Pages Section */
        .pagesContainer {
            display: none;
            margin-top: 24px;
        }

        .pagesHeader {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .fileInfoBar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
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
        }

        .changeFileBtn:hover {
            border-color: #94a3b8;
            background: #f8fafc;
            color: #0f172a;
        }

        /* Split Mode Tabs */
        .splitModes {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .splitModeTab {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }

        .splitModeTab:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .splitModeTab.active {
            border-color: var(--primary);
            background: rgba(79, 70, 229, 0.06);
            color: var(--primary);
        }

        /* Mode Content */
        .modeContent {
            display: none;
        }

        .modeContent.active {
            display: block;
        }

        /* Range Input */
        .rangeInputGroup {
            margin-bottom: 16px;
        }

        .rangeInputLabel {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
            display: block;
        }

        .rangeInput {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 14px;
            color: #0f172a;
            background: #ffffff;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .rangeInput:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .rangeInputHint {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        /* Page Grid */
        .pagesGrid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 12px;
            max-height: 480px;
            overflow-y: auto;
            padding-right: 4px;
            scrollbar-width: thin;
            margin-bottom: 20px;
        }

        .pageCard {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
            position: relative;
        }

        .pageCard:hover {
            border-color: #a5b4fc;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
        }

        .pageCard.selected {
            border-color: var(--primary);
            background: rgba(79, 70, 229, 0.04);
        }

        .pageCard.selected::after {
            content: '\f058';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            top: 6px;
            right: 6px;
            width: 22px;
            height: 22px;
            background: var(--primary);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .pageThumbnail {
            width: 100%;
            height: 140px;
            background: #f8fafc;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            overflow: hidden;
            border: 1px solid #f1f5f9;
        }

        .pageThumbnail canvas {
            max-width: 100%;
            max-height: 100%;
        }

        .pageNumber {
            font-size: 12px;
            font-weight: 700;
            color: #475569;
        }

        .selectActions {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
        }

        .selectActionBtn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .selectActionBtn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* Every N Pages */
        .everyNGroup {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .everyNInput {
            width: 80px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
            color: #0f172a;
            text-align: center;
        }

        .everyNInput:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .everyNLabel {
            font-size: 14px;
            color: #475569;
            font-weight: 500;
        }

        /* Action Buttons */
        .actionSection {
            margin-top: 26px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .splitBtn {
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

        .splitBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.3);
        }

        .splitBtn:active:not(:disabled) {
            transform: translateY(0);
        }

        .splitBtn:disabled {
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
            background: #f8fafc;
            display: inline-block;
            padding: 6px 14px;
            border-radius: 8px;
            border: 1px solid #f1f5f9;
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

        .downloadList {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 16px;
        }

        .downloadItem {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 10px;
            padding: 10px 14px;
        }

        .downloadItemName {
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1;
            margin-right: 12px;
        }

        .downloadItemBtn {
            border: 0;
            background: var(--primary);
            color: #ffffff;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s ease;
        }

        .downloadItemBtn:hover {
            background: #4338ca;
        }

        .downloadAllBtn {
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
            width: 100%;
        }

        .downloadAllBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.35);
        }
    </style>

    <div class="pdfWrap">
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'Split PDF' }}</h1>
        <p class="pdfSub">Extract pages or split your PDF into multiple files. Fast, secure, and completed entirely in your browser.</p>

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

            <!-- Pages Panel -->
            <div id="pagesPanel" class="pagesContainer">
                <div class="pagesHeader">
                    <div class="fileInfoBar">
                        <div class="fileInfoBadge">
                            <i class="fas fa-file-pdf"></i>
                            <span id="fileNameText">document.pdf</span>
                        </div>
                        <div class="fileInfoBadge">
                            <i class="fas fa-file-lines"></i>
                            <span id="pageCountText">0 pages</span>
                        </div>
                        <div class="fileInfoBadge">
                            <i class="fas fa-weight-hanging"></i>
                            <span id="fileSizeText">0 KB</span>
                        </div>
                    </div>
                    <button type="button" class="changeFileBtn" id="changeFileBtn">
                        <i class="fas fa-arrow-left"></i> Change file
                    </button>
                </div>

                <!-- Split Mode Tabs -->
                <div class="splitModes">
                    <button type="button" class="splitModeTab active" data-mode="ranges">
                        <i class="fas fa-scissors"></i> Split by Ranges
                    </button>
                    <button type="button" class="splitModeTab" data-mode="select">
                        <i class="fas fa-hand-pointer"></i> Select Pages
                    </button>
                    <button type="button" class="splitModeTab" data-mode="every">
                        <i class="fas fa-divide"></i> Every N Pages
                    </button>
                </div>

                <!-- Mode: Split by Ranges -->
                <div id="modeRanges" class="modeContent active">
                    <div class="rangeInputGroup">
                        <label class="rangeInputLabel">Enter page ranges to split into separate files:</label>
                        <input type="text" class="rangeInput" id="rangeInput" placeholder="e.g. 1-3, 4-6, 7-10">
                        <div class="rangeInputHint">Use commas to separate ranges. Example: <strong>1-3, 4-6, 7-10</strong> creates 3 files. Use <strong>1-</strong> for "from page 1 to end".</div>
                    </div>
                </div>

                <!-- Mode: Select Pages -->
                <div id="modeSelect" class="modeContent">
                    <div class="selectActions">
                        <button type="button" class="selectActionBtn" id="selectAllBtn">Select All</button>
                        <button type="button" class="selectActionBtn" id="deselectAllBtn">Deselect All</button>
                    </div>
                    <div class="pagesGrid" id="pagesGrid">
                        <!-- Dynamic page thumbnails -->
                    </div>
                </div>

                <!-- Mode: Every N Pages -->
                <div id="modeEvery" class="modeContent">
                    <div class="everyNGroup">
                        <span class="everyNLabel">Split every</span>
                        <input type="number" class="everyNInput" id="everyNInput" min="1" value="1">
                        <span class="everyNLabel">page(s)</span>
                    </div>
                    <div class="rangeInputHint" style="margin-top: 10px;">Example: splitting a 10-page PDF every 2 pages creates 5 files of 2 pages each.</div>
                </div>

                <div class="actionSection">
                    <button type="button" class="splitBtn" id="splitBtn">
                        <i class="fas fa-scissors"></i> Split PDF
                    </button>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">PDF Split Successfully!</div>
                <div class="successMeta" id="splitMetaText">Split into 3 files</div>
                <div class="downloadList" id="downloadList">
                    <!-- Dynamic download items -->
                </div>
                <div class="successActions">
                    <button type="button" class="downloadAllBtn" id="downloadAllBtn">
                        <i class="fas fa-download"></i> Download All as ZIP
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Split Another PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Modal Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Splitting PDF...</div>
            <div class="progressText" id="progressDetailText">Processing your document. Please wait.</div>
        </div>
    </div>

    <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        // State
        let sourceFile = null;
        let sourcePdfBytes = null;
        let totalPages = 0;
        let selectedPages = new Set();
        let splitMode = 'ranges';
        let splitResults = []; // Array of { name, bytes }

        // Elements
        const dropzone = document.getElementById('dropzone');
        const pdfFileInput = document.getElementById('pdfFileInput');
        const uploadPanel = document.getElementById('uploadPanel');
        const pagesPanel = document.getElementById('pagesPanel');
        const successPanel = document.getElementById('successPanel');
        const pdfAlert = document.getElementById('pdfAlert');
        const pdfAlertMsg = document.getElementById('pdfAlertMsg');
        const progressOverlay = document.getElementById('progressOverlay');
        const progressTitleText = document.getElementById('progressTitleText');
        const progressDetailText = document.getElementById('progressDetailText');
        const fileNameText = document.getElementById('fileNameText');
        const pageCountText = document.getElementById('pageCountText');
        const fileSizeText = document.getElementById('fileSizeText');
        const pagesGrid = document.getElementById('pagesGrid');
        const rangeInput = document.getElementById('rangeInput');
        const everyNInput = document.getElementById('everyNInput');
        const splitBtn = document.getElementById('splitBtn');
        const changeFileBtn = document.getElementById('changeFileBtn');
        const selectAllBtn = document.getElementById('selectAllBtn');
        const deselectAllBtn = document.getElementById('deselectAllBtn');
        const splitMetaText = document.getElementById('splitMetaText');
        const downloadList = document.getElementById('downloadList');
        const downloadAllBtn = document.getElementById('downloadAllBtn');
        const resetBtn = document.getElementById('resetBtn');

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

            showLoader(true, 'Loading PDF...', 'Reading document structure.');

            try {
                sourcePdfBytes = await file.arrayBuffer();
                const pdfDoc = await PDFLib.PDFDocument.load(sourcePdfBytes, {
                    updateMetadata: false,
                    ignoreEncryption: true
                });
                totalPages = pdfDoc.getPageCount();
                pageCountText.textContent = totalPages + ' pages';

                selectedPages.clear();

                showLoader(false);
                showPanel('pages');
                renderPageThumbnails();
            } catch (e) {
                console.error('Error loading PDF:', e);
                showLoader(false);
                showAlert('Could not read this PDF. It may be password-protected or corrupted.');
            }
        }

        async function renderPageThumbnails() {
            pagesGrid.innerHTML = '';

            try {
                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;

                for (let i = 1; i <= totalPages; i++) {
                    const card = document.createElement('div');
                    card.className = 'pageCard' + (selectedPages.has(i) ? ' selected' : '');
                    card.dataset.page = i;

                    const thumbDiv = document.createElement('div');
                    thumbDiv.className = 'pageThumbnail';

                    const pageNum = document.createElement('div');
                    pageNum.className = 'pageNumber';
                    pageNum.textContent = 'Page ' + i;

                    card.appendChild(thumbDiv);
                    card.appendChild(pageNum);

                    card.addEventListener('click', () => {
                        if (selectedPages.has(i)) {
                            selectedPages.delete(i);
                            card.classList.remove('selected');
                        } else {
                            selectedPages.add(i);
                            card.classList.add('selected');
                        }
                    });

                    pagesGrid.appendChild(card);

                    // Render thumbnail
                    renderThumbnail(pdf, i, thumbDiv);
                }
            } catch (e) {
                console.error('Error rendering thumbnails:', e);
            }
        }

        async function renderThumbnail(pdf, pageNum, container) {
            try {
                const page = await pdf.getPage(pageNum);
                const viewport = page.getViewport({ scale: 0.5 });
                const canvas = document.createElement('canvas');
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                const ctx = canvas.getContext('2d');

                await page.render({
                    canvasContext: ctx,
                    viewport: viewport
                }).promise;

                container.appendChild(canvas);
            } catch (e) {
                container.innerHTML = '<i class="fas fa-file-pdf" style="font-size:32px;color:#cbd5e1;"></i>';
            }
        }

        // Split mode tabs
        document.querySelectorAll('.splitModeTab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.splitModeTab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.modeContent').forEach(m => m.classList.remove('active'));

                tab.classList.add('active');
                splitMode = tab.dataset.mode;
                document.getElementById('mode' + splitMode.charAt(0).toUpperCase() + splitMode.slice(1)).classList.add('active');
            });
        });

        // Select all / deselect all
        selectAllBtn.addEventListener('click', () => {
            for (let i = 1; i <= totalPages; i++) selectedPages.add(i);
            document.querySelectorAll('.pageCard').forEach(c => c.classList.add('selected'));
        });

        deselectAllBtn.addEventListener('click', () => {
            selectedPages.clear();
            document.querySelectorAll('.pageCard').forEach(c => c.classList.remove('selected'));
        });

        // Change file
        changeFileBtn.addEventListener('click', () => {
            sourceFile = null;
            sourcePdfBytes = null;
            totalPages = 0;
            selectedPages.clear();
            splitResults = [];
            showPanel('upload');
            showAlert('');
        });

        // Split button
        splitBtn.addEventListener('click', startSplitProcess);

        async function startSplitProcess() {
            showAlert('');
            splitResults = [];

            try {
                if (splitMode === 'ranges') {
                    await splitByRanges();
                } else if (splitMode === 'select') {
                    await splitBySelection();
                } else if (splitMode === 'every') {
                    await splitByEveryN();
                }
            } catch (e) {
                console.error('Split error:', e);
                showLoader(false);
                showAlert('An error occurred during splitting. Please try again.');
            }
        }

        async function splitByRanges() {
            const rangeStr = rangeInput.value.trim();
            if (!rangeStr) {
                showAlert('Please enter page ranges.');
                return;
            }

            const ranges = parseRanges(rangeStr);
            if (!ranges || ranges.length === 0) {
                showAlert('Invalid range format. Use format like: 1-3, 4-6, 7-10');
                return;
            }

            // Validate ranges
            for (const range of ranges) {
                for (const p of range) {
                    if (p < 1 || p > totalPages) {
                        showAlert(`Page ${p} is out of range. Document has ${totalPages} pages.`);
                        return;
                    }
                }
            }

            showLoader(true, 'Splitting PDF...', `Creating ${ranges.length} file(s).`);

            const srcDoc = await PDFLib.PDFDocument.load(sourcePdfBytes);

            for (let i = 0; i < ranges.length; i++) {
                const range = ranges[i];
                updateLoaderText(`Processing file ${i + 1} of ${ranges.length}...`, `Pages ${range[0]}-${range[range.length - 1]}`);

                const newDoc = await PDFLib.PDFDocument.create();
                const copiedPages = await newDoc.copyPages(srcDoc, range.map(p => p - 1));
                copiedPages.forEach(p => newDoc.addPage(p));

                const bytes = await newDoc.save();
                const baseName = sourceFile.name.replace(/\.pdf$/i, '');
                splitResults.push({
                    name: `${baseName}_pages_${range[0]}-${range[range.length - 1]}.pdf`,
                    bytes: bytes
                });
            }

            showLoader(false);
            showSuccess();
        }

        async function splitBySelection() {
            if (selectedPages.size === 0) {
                showAlert('Please select at least one page.');
                return;
            }

            showLoader(true, 'Extracting pages...', `Extracting ${selectedPages.size} page(s).`);

            const srcDoc = await PDFLib.PDFDocument.load(sourcePdfBytes);
            const newDoc = await PDFLib.PDFDocument.create();
            const pages = Array.from(selectedPages).sort((a, b) => a - b);
            const copiedPages = await newDoc.copyPages(srcDoc, pages.map(p => p - 1));
            copiedPages.forEach(p => newDoc.addPage(p));

            const bytes = await newDoc.save();
            const baseName = sourceFile.name.replace(/\.pdf$/i, '');
            splitResults.push({
                name: `${baseName}_selected_pages.pdf`,
                bytes: bytes
            });

            showLoader(false);
            showSuccess();
        }

        async function splitByEveryN() {
            const n = parseInt(everyNInput.value);
            if (isNaN(n) || n < 1) {
                showAlert('Please enter a valid number greater than 0.');
                return;
            }

            if (n >= totalPages) {
                showAlert('Split interval must be less than total pages.');
                return;
            }

            const fileCount = Math.ceil(totalPages / n);
            showLoader(true, 'Splitting PDF...', `Creating ${fileCount} file(s), ${n} page(s) each.`);

            const srcDoc = await PDFLib.PDFDocument.load(sourcePdfBytes);
            const baseName = sourceFile.name.replace(/\.pdf$/i, '');

            for (let i = 0; i < fileCount; i++) {
                const start = i * n;
                const end = Math.min(start + n, totalPages);
                const indices = [];
                for (let j = start; j < end; j++) indices.push(j);

                updateLoaderText(`Processing file ${i + 1} of ${fileCount}...`, `Pages ${start + 1}-${end}`);

                const newDoc = await PDFLib.PDFDocument.create();
                const copiedPages = await newDoc.copyPages(srcDoc, indices);
                copiedPages.forEach(p => newDoc.addPage(p));

                const bytes = await newDoc.save();
                splitResults.push({
                    name: `${baseName}_part${i + 1}.pdf`,
                    bytes: bytes
                });
            }

            showLoader(false);
            showSuccess();
        }

        function parseRanges(str) {
            const parts = str.split(',').map(s => s.trim()).filter(s => s);
            const ranges = [];

            for (const part of parts) {
                if (part.includes('-')) {
                    const [startStr, endStr] = part.split('-').map(s => s.trim());
                    const start = parseInt(startStr);
                    const end = endStr === '' || endStr === undefined ? totalPages : parseInt(endStr);

                    if (isNaN(start) || isNaN(end) || start < 1 || end < start || end > totalPages) {
                        return null;
                    }

                    const range = [];
                    for (let i = start; i <= end; i++) range.push(i);
                    ranges.push(range);
                } else {
                    const page = parseInt(part);
                    if (isNaN(page) || page < 1 || page > totalPages) return null;
                    ranges.push([page]);
                }
            }

            return ranges;
        }

        function showSuccess() {
            splitMetaText.innerHTML = `<i class="fas fa-file-pdf"></i> Split into ${splitResults.length} file(s)`;
            downloadList.innerHTML = '';

            splitResults.forEach((result, index) => {
                const item = document.createElement('div');
                item.className = 'downloadItem';
                item.innerHTML = `
                    <span class="downloadItemName">${escapeHtml(result.name)}</span>
                    <button type="button" class="downloadItemBtn" onclick="downloadSingle(${index})">
                        <i class="fas fa-download"></i> Download
                    </button>
                `;
                downloadList.appendChild(item);
            });

            showPanel('success');
        }

        // Downloads
        window.downloadSingle = function(index) {
            const result = splitResults[index];
            const blob = new Blob([result.bytes], { type: 'application/pdf' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = result.name;
            document.body.appendChild(a);
            a.click();
            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        };

        downloadAllBtn.addEventListener('click', async () => {
            if (splitResults.length === 0) return;

            if (splitResults.length === 1) {
                downloadSingle(0);
                return;
            }

            showLoader(true, 'Creating ZIP...', 'Packaging all files for download.');

            const zip = new JSZip();
            splitResults.forEach(result => {
                zip.file(result.name, result.bytes);
            });

            const zipBlob = await zip.generateAsync({ type: 'blob' });
            const baseName = sourceFile.name.replace(/\.pdf$/i, '');
            const url = URL.createObjectURL(zipBlob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${baseName}_split.zip`;
            document.body.appendChild(a);
            a.click();
            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);

            showLoader(false);
        });

        // Reset
        resetBtn.addEventListener('click', () => {
            sourceFile = null;
            sourcePdfBytes = null;
            totalPages = 0;
            selectedPages.clear();
            splitResults = [];
            rangeInput.value = '';
            everyNInput.value = '1';
            showPanel('upload');
            showAlert('');
        });

        // Panel switching
        function showPanel(panelName) {
            uploadPanel.style.display = panelName === 'upload' ? 'block' : 'none';
            pagesPanel.style.display = panelName === 'pages' ? 'block' : 'none';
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

        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function showLoader(show, title = '', detail = '') {
            if (show) {
                progressTitleText.textContent = title;
                progressDetailText.textContent = detail;
                progressOverlay.style.display = 'flex';
            } else {
                progressOverlay.style.display = 'none';
            }
        }

        function updateLoaderText(title, detail) {
            progressTitleText.textContent = title;
            progressDetailText.textContent = detail;
        }
    </script>
@endsection
