@extends('layouts.app', ['title' => ($tool['label'] ?? 'PDF to JPG') . ' - Free Online Tool', 'platforms' => $platforms])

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
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            transition: all 0.3s ease;
        }

        .dropzone:hover .uploadIcon {
            transform: translateY(-4px);
            background: linear-gradient(135deg, #fde68a 0%, #fcd34d 100%);
        }

        .uploadIcon i {
            font-size: 30px;
            color: #d97706;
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

        /* Pages Panel */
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
            color: #d97706;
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

        /* Output Format */
        .formatSection {
            margin-bottom: 20px;
        }

        .formatLabel {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .formatOptions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .formatOption {
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
        }

        .formatOption:hover {
            border-color: #d97706;
            color: #d97706;
        }

        .formatOption.selected {
            border-color: #d97706;
            background: rgba(217, 119, 6, 0.06);
            color: #d97706;
        }

        .formatOption input {
            display: none;
        }

        /* DPI Selection */
        .dpiSection {
            margin-bottom: 20px;
        }

        .dpiLabel {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .dpiOptions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dpiOption {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 10px 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 14px;
            font-weight: 600;
            color: #475569;
        }

        .dpiOption:hover {
            border-color: #d97706;
            color: #d97706;
        }

        .dpiOption.selected {
            border-color: #d97706;
            background: rgba(217, 119, 6, 0.06);
            color: #d97706;
        }

        .dpiOption small {
            display: block;
            font-size: 11px;
            font-weight: 500;
            color: #94a3b8;
            margin-top: 2px;
        }

        /* Page Selection */
        .selectionMode {
            margin-bottom: 20px;
        }

        .selectionLabel {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 10px;
        }

        .selectionOptions {
            display: flex;
            gap: 10px;
        }

        .selectionOption {
            flex: 1;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }

        .selectionOption:hover {
            border-color: #d97706;
        }

        .selectionOption.selected {
            border-color: #d97706;
            background: rgba(217, 119, 6, 0.06);
        }

        .selectionOptionTitle {
            font-size: 14px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .selectionOptionDesc {
            font-size: 12px;
            color: #64748b;
        }

        /* Page Grid */
        .pagesGrid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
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
            border-color: #fbbf24;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.1);
        }

        .pageCard.selected {
            border-color: #d97706;
            background: rgba(217, 119, 6, 0.04);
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
            background: #d97706;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .pageThumbnail {
            width: 100%;
            height: 150px;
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
            border-color: #d97706;
            color: #d97706;
        }

        /* Action Buttons */
        .actionSection {
            margin-top: 26px;
        }

        .convertBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(217, 119, 6, 0.2);
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .convertBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(217, 119, 6, 0.3);
        }

        .convertBtn:active:not(:disabled) {
            transform: translateY(0);
        }

        .convertBtn:disabled {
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
            border: 5px solid #fef3c7;
            border-top: 5px solid #d97706;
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
            background: #fef3c7;
            border-radius: 4px;
            margin-top: 20px;
            overflow: hidden;
        }

        .progressBarFill {
            height: 100%;
            background: linear-gradient(90deg, #d97706, #f59e0b);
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
            background: #f8fafc;
            display: inline-block;
            padding: 6px 14px;
            border-radius: 8px;
            border: 1px solid #f1f5f9;
        }

        /* Converted Images Grid */
        .imagesGrid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
            margin-bottom: 24px;
            max-height: 400px;
            overflow-y: auto;
            padding-right: 4px;
        }

        .imageCard {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 12px;
            padding: 8px;
            text-align: center;
        }

        .imagePreview {
            width: 100%;
            height: 160px;
            background: #ffffff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #f1f5f9;
            margin-bottom: 8px;
        }

        .imagePreview img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .imageName {
            font-size: 11px;
            font-weight: 600;
            color: #475569;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 4px;
        }

        .imageSize {
            font-size: 10px;
            color: #94a3b8;
        }

        .downloadSingleBtn {
            margin-top: 6px;
            border: 0;
            background: #d97706;
            color: #ffffff;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.2s ease;
        }

        .downloadSingleBtn:hover {
            background: #b45309;
        }

        .successActions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 320px;
            margin: 0 auto;
        }

        .downloadAllBtn {
            border: 0;
            border-radius: 12px;
            padding: 14px 20px;
            background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(217, 119, 6, 0.25);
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
            box-shadow: 0 10px 24px rgba(217, 119, 6, 0.35);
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
            .selectionOptions {
                flex-direction: column;
            }

            .formatOptions, .dpiOptions {
                flex-direction: column;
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
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'PDF to JPG' }}</h1>
        <p class="pdfSub">Convert PDF pages to high-quality JPG images. Fast, secure, and completed entirely in your browser.</p>

        <div class="pdfCard">
            <div id="pdfAlert" class="pdfAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="pdfAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="pdfFileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-image"></i>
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

                <!-- Output Format -->
                <div class="formatSection">
                    <div class="formatLabel">Output Format</div>
                    <div class="formatOptions">
                        <label class="formatOption selected" data-format="jpg">
                            <input type="radio" name="format" value="jpg" checked>
                            <i class="fas fa-image"></i> JPG
                        </label>
                        <label class="formatOption" data-format="png">
                            <input type="radio" name="format" value="png">
                            <i class="fas fa-image"></i> PNG
                        </label>
                        <label class="formatOption" data-format="webp">
                            <input type="radio" name="format" value="webp">
                            <i class="fas fa-image"></i> WEBP
                        </label>
                    </div>
                </div>

                <!-- DPI Selection -->
                <div class="dpiSection">
                    <div class="dpiLabel">Image Quality (DPI)</div>
                    <div class="dpiOptions">
                        <div class="dpiOption" data-dpi="150">
                            150 DPI
                            <small>Smaller file</small>
                        </div>
                        <div class="dpiOption selected" data-dpi="200">
                            200 DPI
                            <small>Recommended</small>
                        </div>
                        <div class="dpiOption" data-dpi="300">
                            300 DPI
                            <small>High quality</small>
                        </div>
                    </div>
                </div>

                <!-- Selection Mode -->
                <div class="selectionMode">
                    <div class="selectionLabel">Select Pages</div>
                    <div class="selectionOptions">
                        <div class="selectionOption selected" data-mode="all">
                            <div class="selectionOptionTitle">All Pages</div>
                            <div class="selectionOptionDesc">Convert all pages</div>
                        </div>
                        <div class="selectionOption" data-mode="select">
                            <div class="selectionOptionTitle">Select Pages</div>
                            <div class="selectionOptionDesc">Choose specific pages</div>
                        </div>
                    </div>
                </div>

                <!-- Page Grid (for selection mode) -->
                <div id="pagesGridContainer" style="display: none;">
                    <div class="selectActions">
                        <button type="button" class="selectActionBtn" id="selectAllBtn">Select All</button>
                        <button type="button" class="selectActionBtn" id="deselectAllBtn">Deselect All</button>
                    </div>
                    <div class="pagesGrid" id="pagesGrid">
                        <!-- Dynamic page thumbnails -->
                    </div>
                </div>

                <div class="actionSection">
                    <button type="button" class="convertBtn" id="convertBtn">
                        <i class="fas fa-image"></i> Convert to JPG
                    </button>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">Conversion Complete!</div>
                <div class="successMeta" id="successMetaText">0 images created</div>
                <div class="imagesGrid" id="imagesGrid">
                    <!-- Dynamic image cards -->
                </div>
                <div class="successActions">
                    <button type="button" class="downloadAllBtn" id="downloadAllBtn">
                        <i class="fas fa-download"></i> Download All as ZIP
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Convert Another PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Modal Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Converting PDF...</div>
            <div class="progressText" id="progressDetailText">Processing your document. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        // State
        let sourceFile = null;
        let sourcePdfBytes = null;
        let totalPages = 0;
        let selectedPages = new Set();
        let outputFormat = 'jpg';
        let outputDpi = 200;
        let selectionMode = 'all';
        let convertedImages = []; // Array of { name, blob, size }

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
        const progressBarFill = document.getElementById('progressBarFill');
        const fileNameText = document.getElementById('fileNameText');
        const pageCountText = document.getElementById('pageCountText');
        const fileSizeText = document.getElementById('fileSizeText');
        const pagesGrid = document.getElementById('pagesGrid');
        const pagesGridContainer = document.getElementById('pagesGridContainer');
        const convertBtn = document.getElementById('convertBtn');
        const changeFileBtn = document.getElementById('changeFileBtn');
        const selectAllBtn = document.getElementById('selectAllBtn');
        const deselectAllBtn = document.getElementById('deselectAllBtn');
        const successMetaText = document.getElementById('successMetaText');
        const imagesGrid = document.getElementById('imagesGrid');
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

            showLoader(true, 'Loading PDF...', 'Reading document structure.', 10);

            try {
                sourcePdfBytes = await file.arrayBuffer();
                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;
                totalPages = pdf.numPages;
                pageCountText.textContent = totalPages + ' pages';

                selectedPages.clear();

                showLoader(false);
                showPanel('pages');
                renderPageThumbnails(pdf);
            } catch (e) {
                console.error('Error loading PDF:', e);
                showLoader(false);
                showAlert('Could not read this PDF. It may be password-protected or corrupted.');
            }
        }

        async function renderPageThumbnails(pdf) {
            pagesGrid.innerHTML = '';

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
                    if (selectionMode === 'select') {
                        if (selectedPages.has(i)) {
                            selectedPages.delete(i);
                            card.classList.remove('selected');
                        } else {
                            selectedPages.add(i);
                            card.classList.add('selected');
                        }
                    }
                });

                pagesGrid.appendChild(card);

                // Render thumbnail
                renderThumbnail(pdf, i, thumbDiv);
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

        // Format selection
        document.querySelectorAll('.formatOption').forEach(option => {
            option.addEventListener('click', () => {
                document.querySelectorAll('.formatOption').forEach(o => o.classList.remove('selected'));
                option.classList.add('selected');
                outputFormat = option.dataset.format;
                updateConvertButtonText();
            });
        });

        // DPI selection
        document.querySelectorAll('.dpiOption').forEach(option => {
            option.addEventListener('click', () => {
                document.querySelectorAll('.dpiOption').forEach(o => o.classList.remove('selected'));
                option.classList.add('selected');
                outputDpi = parseInt(option.dataset.dpi);
            });
        });

        // Selection mode
        document.querySelectorAll('.selectionOption').forEach(option => {
            option.addEventListener('click', () => {
                document.querySelectorAll('.selectionOption').forEach(o => o.classList.remove('selected'));
                option.classList.add('selected');
                selectionMode = option.dataset.mode;
                pagesGridContainer.style.display = selectionMode === 'select' ? 'block' : 'none';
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
            convertedImages = [];
            showPanel('upload');
            showAlert('');
        });

        function updateConvertButtonText() {
            const btn = document.getElementById('convertBtn');
            btn.innerHTML = `<i class="fas fa-image"></i> Convert to ${outputFormat.toUpperCase()}`;
        }

        // Convert button
        convertBtn.addEventListener('click', startConversion);

        async function startConversion() {
            showAlert('');
            convertedImages = [];

            if (selectionMode === 'select' && selectedPages.size === 0) {
                showAlert('Please select at least one page to convert.');
                return;
            }

            const pagesToConvert = selectionMode === 'all'
                ? Array.from({ length: totalPages }, (_, i) => i + 1)
                : Array.from(selectedPages).sort((a, b) => a - b);

            showLoader(true, 'Converting PDF...', `Converting ${pagesToConvert.length} page(s) to ${outputFormat.toUpperCase()}.`, 0);

            try {
                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;
                const scale = outputDpi / 72; // PDF points to pixels conversion

                for (let i = 0; i < pagesToConvert.length; i++) {
                    const pageNum = pagesToConvert[i];
                    const progress = Math.round((i / pagesToConvert.length) * 100);
                    updateLoader(`Converting page ${pageNum}...`, `${i + 1} of ${pagesToConvert.length} pages.`, progress);

                    const page = await pdf.getPage(pageNum);
                    const viewport = page.getViewport({ scale: scale });

                    const canvas = document.createElement('canvas');
                    canvas.width = viewport.width;
                    canvas.height = viewport.height;
                    const ctx = canvas.getContext('2d');

                    // White background
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, canvas.width, canvas.height);

                    await page.render({
                        canvasContext: ctx,
                        viewport: viewport
                    }).promise;

                    // Convert to blob
                    const mimeType = outputFormat === 'jpg' ? 'image/jpeg' : (outputFormat === 'png' ? 'image/png' : 'image/webp');
                    const quality = outputFormat === 'jpg' ? 0.92 : (outputFormat === 'webp' ? 0.92 : undefined);

                    const blob = await new Promise(resolve => canvas.toBlob(resolve, mimeType, quality));

                    const baseName = sourceFile.name.replace(/\.pdf$/i, '');
                    convertedImages.push({
                        name: `${baseName}_page_${pageNum}.${outputFormat}`,
                        blob: blob,
                        size: blob.size,
                        dataUrl: canvas.toDataURL(mimeType, quality)
                    });

                    await sleep(50); // Allow UI to update
                }

                showLoader(false);
                showSuccess();
            } catch (e) {
                console.error('Conversion error:', e);
                showLoader(false);
                showAlert('An error occurred during conversion. Please try again.');
            }
        }

        function showSuccess() {
            successMetaText.textContent = `${convertedImages.length} image(s) created`;
            imagesGrid.innerHTML = '';

            convertedImages.forEach((img, index) => {
                const card = document.createElement('div');
                card.className = 'imageCard';
                card.innerHTML = `
                    <div class="imagePreview">
                        <img src="${img.dataUrl}" alt="${escapeHtml(img.name)}">
                    </div>
                    <div class="imageName" title="${escapeHtml(img.name)}">${escapeHtml(img.name)}</div>
                    <div class="imageSize">${formatBytes(img.size)}</div>
                    <button type="button" class="downloadSingleBtn" onclick="downloadSingle(${index})">
                        <i class="fas fa-download"></i> Download
                    </button>
                `;
                imagesGrid.appendChild(card);
            });

            showPanel('success');
        }

        // Downloads
        window.downloadSingle = function(index) {
            const img = convertedImages[index];
            const url = URL.createObjectURL(img.blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = img.name;
            document.body.appendChild(a);
            a.click();
            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        };

        downloadAllBtn.addEventListener('click', async () => {
            if (convertedImages.length === 0) return;

            if (convertedImages.length === 1) {
                downloadSingle(0);
                return;
            }

            showLoader(true, 'Creating ZIP...', 'Packaging all images for download.');

            const zip = new JSZip();
            for (const img of convertedImages) {
                zip.file(img.name, img.blob);
            }

            const zipBlob = await zip.generateAsync({ type: 'blob' });
            const baseName = sourceFile.name.replace(/\.pdf$/i, '');
            const url = URL.createObjectURL(zipBlob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${baseName}_images.zip`;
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
            convertedImages = [];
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
