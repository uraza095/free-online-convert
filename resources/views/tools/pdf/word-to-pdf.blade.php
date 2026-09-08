@extends('layouts.app', ['title' => ($tool['label'] ?? 'Word to PDF') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .pdfWrap {
            max-width: 950px;
            margin: 0 auto;
        }

        .pdfTitle {
            text-align: center;
            margin: 0;
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #2b579a 0%, #1f4078 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .pdfSub {
            text-align: center;
            margin: 12px auto 0 auto;
            max-width: 640px;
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
        }

        /* Dropzone Styling */
        .dropzone {
            display: block;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 50px 24px;
            text-align: center;
            background: #fafafa;
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .dropzone:hover {
            border-color: #2b579a;
            background: rgba(43, 87, 154, 0.02);
        }

        .dropzone.dragover {
            border-color: #2b579a;
            background: rgba(43, 87, 154, 0.06);
            box-shadow: inset 0 0 12px rgba(43, 87, 154, 0.08);
            transform: scale(0.995);
        }

        .uploadIcon {
            width: 76px;
            height: 76px;
            background: linear-gradient(135deg, #cfe2ff 0%, #9ec5fe 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            transition: all 0.3s ease;
        }

        .dropzone:hover .uploadIcon {
            transform: translateY(-4px);
            background: linear-gradient(135deg, #9ec5fe 0%, #7daafc 100%);
        }

        .uploadIcon i {
            font-size: 31px;
            color: #2b579a;
        }

        .uploadTitle {
            font-size: 18px;
            font-weight: 800;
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

        /* Configured Options Area */
        .optionsContainer {
            display: none;
            margin-top: 24px;
        }

        .fileInfoBar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 22px;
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
            max-width: 100%;
        }

        .fileInfoBadge span {
            min-width: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .fileInfoBadge i {
            color: #2b579a;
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

        /* Settings Grid */
        .settingsGrid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }

        .settingsSection {
            background: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 16px;
            padding: 18px;
        }

        .settingsTitle {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .settingsTitle i {
            color: #2b579a;
        }

        .optionRow {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .optionRow:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .optionRow:first-child {
            padding-top: 0;
        }

        .optionInfo {
            min-width: 0;
        }

        .optionLabel {
            font-size: 13.5px;
            font-weight: 700;
            color: #334155;
        }

        .optionDesc {
            font-size: 11px;
            color: #64748b;
            margin-top: 1px;
        }

        .optionControl select {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
            cursor: pointer;
            outline: none;
            transition: border 0.2s;
        }

        .optionControl select:focus {
            border-color: #2b579a;
        }

        /* WYSIWYG Paper Preview */
        .previewContainer {
            margin-bottom: 24px;
        }

        .previewHeader {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .previewTitle {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .previewTitle i {
            color: #2b579a;
        }

        .previewMeta {
            font-size: 12px;
            color: #64748b;
        }

        .documentPreviewViewport {
            max-height: 400px;
            overflow-y: auto;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #f1f5f9;
            padding: 24px;
            box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.05);
            scrollbar-width: thin;
        }

        .documentPreviewPaper {
            background: #ffffff;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
            border: 1px solid #cbd5e1;
            margin: 0 auto;
            max-width: 700px;
            transition: all 0.3s ease;
        }

        #paperContent {
            color: #000000;
            min-height: 400px;
            outline: none;
            word-wrap: break-word;
        }

        /* Preview elements layout styling */
        #paperContent h1 { font-size: 26px; margin-bottom: 14px; font-weight: 800; color: #0f172a; }
        #paperContent h2 { font-size: 21px; margin-top: 20px; margin-bottom: 10px; font-weight: 700; color: #1e293b; }
        #paperContent h3 { font-size: 17px; margin-top: 16px; margin-bottom: 8px; font-weight: 700; color: #334155; }
        #paperContent p { margin-bottom: 12px; line-height: 1.65; font-size: 14px; }
        #paperContent ul, #paperContent ol { margin-bottom: 12px; padding-left: 20px; }
        #paperContent li { margin-bottom: 4px; font-size: 14px; line-height: 1.6; }
        #paperContent table { border-collapse: collapse; width: 100%; margin-bottom: 16px; }
        #paperContent td, #paperContent th { border: 1px solid #cbd5e1; padding: 6px 10px; font-size: 13px; }
        #paperContent img { max-width: 100%; height: auto; display: block; margin: 16px auto; border-radius: 4px; }

        .emptyPreview {
            text-align: center;
            padding: 80px 20px;
            color: #64748b;
            font-style: italic;
        }

        /* Convert Button styling */
        .actionSection {
            margin-top: 26px;
        }

        .convertBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #2b579a 0%, #1f4078 100%);
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(43, 87, 154, 0.2);
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .convertBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(43, 87, 154, 0.3);
        }

        .convertBtn:disabled {
            background: #cbd5e1;
            color: #94a3b8;
            box-shadow: none;
            cursor: not-allowed;
        }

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

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid #cfe2ff;
            border-top: 5px solid #2b579a;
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
            background: #cfe2ff;
            border-radius: 4px;
            margin-top: 20px;
            overflow: hidden;
        }

        .progressBarFill {
            height: 100%;
            background: linear-gradient(90deg, #2b579a, #1f4078);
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
            font-weight: 800;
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

        @media (max-width: 768px) {
            .settingsGrid {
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
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'Word to PDF' }}</h1>
        <p class="pdfSub">Convert Microsoft Word documents (.docx) into secure, professional PDF files directly in your web browser. All file analysis is 100% client-side.</p>

        <div class="pdfCard">
            <div id="pdfAlert" class="pdfAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="pdfAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="pdfFileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-word"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your Word file here</div>
                    <div class="uploadLimit">or click to browse from your device (.docx only)</div>
                </label>
                <input type="file" id="pdfFileInput" accept=".docx,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
            </div>

            <!-- Options Panel -->
            <div id="optionsPanel" class="optionsContainer">
                <div class="fileInfoBar">
                    <div class="fileInfoBadge">
                        <i class="fas fa-file-word"></i>
                        <span id="fileNameText">document.docx</span>
                    </div>
                    <div class="fileInfoBadge">
                        <i class="fas fa-weight-hanging"></i>
                        <span id="fileSizeText">0 KB</span>
                    </div>
                    <button type="button" class="changeFileBtn" id="changeFileBtn">
                        <i class="fas fa-arrow-left"></i> Change file
                    </button>
                </div>

                <div class="settingsGrid">
                    <!-- Text Formatting Section -->
                    <div class="settingsSection">
                        <div class="settingsTitle">
                            <i class="fas fa-font"></i>
                            Typography & Font Theme
                        </div>
                        <div class="optionRow">
                            <div class="optionInfo">
                                <div class="optionLabel">Font Style</div>
                                <div class="optionDesc">Choose document typography.</div>
                            </div>
                            <div class="optionControl">
                                <select id="fontFamily">
                                    <option value="times" selected>Times New Roman (Classic)</option>
                                    <option value="segoe">Segoe UI (Modern)</option>
                                    <option value="georgia">Georgia (Elegant)</option>
                                    <option value="arial">Arial (Clean)</option>
                                </select>
                            </div>
                        </div>
                        <div class="optionRow">
                            <div class="optionInfo">
                                <div class="optionLabel">Document Margins</div>
                                <div class="optionDesc">Visual margins for layout pages.</div>
                            </div>
                            <div class="optionControl">
                                <select id="documentMargins">
                                    <option value="0.75" selected>Normal (0.75 in)</option>
                                    <option value="0.35">Tight (0.35 in)</option>
                                    <option value="0">None (0 in)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- PDF Sizing Section -->
                    <div class="settingsSection">
                        <div class="settingsTitle">
                            <i class="fas fa-file-pdf"></i>
                            PDF Document Layout
                        </div>
                        <div class="optionRow">
                            <div class="optionInfo">
                                <div class="optionLabel">Paper Size</div>
                                <div class="optionDesc">PDF output sheet dimension.</div>
                            </div>
                            <div class="optionControl">
                                <select id="paperSize">
                                    <option value="letter" selected>Letter (US)</option>
                                    <option value="a4">A4 (International)</option>
                                </select>
                            </div>
                        </div>
                        <div class="optionRow">
                            <div class="optionInfo">
                                <div class="optionLabel">Orientation</div>
                                <div class="optionDesc">Sheet orientation layout.</div>
                            </div>
                            <div class="optionControl">
                                <select id="pageOrientation">
                                    <option value="portrait" selected>Portrait</option>
                                    <option value="landscape">Landscape</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Layout Preview -->
                <div class="previewContainer">
                    <div class="previewHeader">
                        <div class="previewTitle">
                            <i class="fas fa-eye"></i>
                            Document Layout Preview
                        </div>
                        <div class="previewMeta">Visual representation on paper</div>
                    </div>
                    <div class="documentPreviewViewport">
                        <div class="documentPreviewPaper" id="documentPaper">
                            <div id="paperContent">
                                <div class="emptyPreview">Converting document representation...</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="actionSection">
                    <button type="button" class="convertBtn" id="convertBtn">
                        <i class="fas fa-file-pdf"></i> Convert to PDF
                    </button>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">PDF Document Ready!</div>
                <div class="successMeta" id="successMetaText">Successfully converted your document.</div>
                <div class="successActions">
                    <button type="button" class="downloadBtn" id="downloadBtn">
                        <i class="fas fa-download"></i> Download PDF
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Convert Another Word File
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Indicator Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Converting Document...</div>
            <div class="progressText" id="progressDetailText">Parsing DOCX structure. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <!-- Mammoth JS CDN with unpkg fallback -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js" onerror="loadFallbackMammoth()"></script>
    <!-- html2pdf JS bundle CDN with unpkg fallback -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" onerror="loadFallbackHtml2Pdf()"></script>
    <script>
        function loadFallbackMammoth() {
            console.warn("Mammoth JS CDN load failed. Loading from unpkg...");
            const script = document.createElement('script');
            script.src = "https://unpkg.com/mammoth@1.6.0/mammoth.browser.min.js";
            document.head.appendChild(script);
        }

        function loadFallbackHtml2Pdf() {
            console.warn("html2pdf JS CDN load failed. Loading from unpkg...");
            const script = document.createElement('script');
            script.src = "https://unpkg.com/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js";
            document.head.appendChild(script);
        }

        let sourceFile = null;
        let sourceDocxBytes = null;
        let pdfBlob = null;
        let pdfFileName = 'converted-document.pdf';

        // DOM elements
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
        const paperContent = document.getElementById('paperContent');
        const documentPaper = document.getElementById('documentPaper');
        const changeFileBtn = document.getElementById('changeFileBtn');
        const convertBtn = document.getElementById('convertBtn');
        const successMetaText = document.getElementById('successMetaText');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');

        // Form settings inputs
        const fontFamilySelect = document.getElementById('fontFamily');
        const marginsSelect = document.getElementById('documentMargins');
        const paperSizeSelect = document.getElementById('paperSize');
        const orientationSelect = document.getElementById('pageOrientation');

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
            const files = e.dataTransfer.files;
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

            if (!file.name.toLowerCase().endsWith('.docx')) {
                showAlert('Please select a valid Microsoft Word document (.docx).');
                return;
            }

            sourceFile = file;
            sourceDocxBytes = null;
            pdfBlob = null;
            fileNameText.textContent = file.name;
            fileSizeText.textContent = formatBytes(file.size);

            paperContent.innerHTML = '<div class="emptyPreview">Converting document representation...</div>';

            showLoader(true, 'Reading Word Document...', 'Analyzing file structures.', 20);

            try {
                if (typeof mammoth === 'undefined') {
                    showLoader(false);
                    showAlert('The Word parser library is still loading. Please wait a few seconds and try again.');
                    return;
                }

                sourceDocxBytes = await file.arrayBuffer();
                updateLoader('Generating HTML Layout...', 'Parsing document hierarchy...', 60);

                const result = await mammoth.convertToHtml({ arrayBuffer: sourceDocxBytes.slice(0) });
                const html = result.value || '';
                
                if (html.trim() === '') {
                    paperContent.innerHTML = '<div class="emptyPreview">This document appears to be empty. Please verify the content of your .docx file.</div>';
                } else {
                    paperContent.innerHTML = html;
                }

                // Apply current formatting styles
                updateDocumentLayoutStyles();

                showLoader(false);
                showPanel('options');
            } catch (e) {
                console.error('Error loading DOCX:', e);
                showLoader(false);
                showAlert('Could not read this Word file: ' + e.message);
            }
        }

        // Apply visual styling settings to the preview paper
        function updateDocumentLayoutStyles() {
            // Apply font family
            const font = fontFamilySelect.value;
            let cssFont = "'Times New Roman', Times, serif";
            if (font === 'segoe') cssFont = "'Segoe UI', system-ui, -apple-system, sans-serif";
            else if (font === 'georgia') cssFont = "Georgia, serif";
            else if (font === 'arial') cssFont = "Arial, Helvetica, sans-serif";
            paperContent.style.fontFamily = cssFont;

            // Apply padding to mimic margins (in inches)
            const marginInches = parseFloat(marginsSelect.value);
            paperContent.style.padding = `${marginInches}in`;

            // Adjust aspect ratio and page layout on screen
            const orient = orientationSelect.value;
            if (orient === 'landscape') {
                documentPaper.style.maxWidth = '850px';
                documentPaper.style.aspectRatio = '1.414'; // Landscape aspect ratio
            } else {
                documentPaper.style.maxWidth = '640px';
                documentPaper.style.aspectRatio = '0.707'; // Portrait aspect ratio
            }
        }

        // Event listeners for layout selectors
        [fontFamilySelect, marginsSelect, paperSizeSelect, orientationSelect].forEach(element => {
            element.addEventListener('change', updateDocumentLayoutStyles);
        });

        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);
        convertBtn.addEventListener('click', startPdfConversion);
        downloadBtn.addEventListener('click', downloadPdfFile);

        async function startPdfConversion() {
            if (!sourceDocxBytes || !sourceFile) return;

            showAlert('');
            showLoader(true, 'Generating PDF...', 'Compiling layout blocks.', 10);

            try {
                if (typeof html2pdf === 'undefined') {
                    showLoader(false);
                    showAlert('The PDF compiler library is still loading. Please wait a few seconds and try again.');
                    return;
                }

                updateLoader('Rendering page blocks...', 'Converting elements to vector curves.', 50);
                await sleep(100);

                // Prepare filename
                pdfFileName = sourceFile.name.replace(/\.docx$/i, '') + '.pdf';

                // Temporarily disable padding to let html2pdf handle margins natively
                const marginVal = parseFloat(marginsSelect.value); // in inches
                const originalPadding = paperContent.style.padding;
                paperContent.style.padding = '0';

                // Configure html2pdf options
                const opt = {
                    margin: marginVal,
                    filename: pdfFileName,
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2.0, useCORS: true, logging: false },
                    jsPDF: { unit: 'in', format: paperSizeSelect.value, orientation: orientationSelect.value }
                };

                updateLoader('Compiling PDF file...', 'Saving high-resolution documents.', 85);
                
                // Compile directly in browser
                const worker = html2pdf().set(opt).from(paperContent);
                pdfBlob = await worker.output('blob');

                // Restore padding
                paperContent.style.padding = originalPadding;

                updateLoader('Done!', 'Your PDF document is ready.', 100);
                await sleep(200);

                showLoader(false);
                successMetaText.textContent = `Successfully converted "${sourceFile.name}" to PDF.`;
                showPanel('success');

                downloadPdfFile();
            } catch (e) {
                console.error('PDF compilation error:', e);
                showLoader(false);
                showAlert('An error occurred during PDF compilation: ' + e.message);
            }
        }

        function downloadPdfFile() {
            if (!pdfBlob) return;

            const url = URL.createObjectURL(pdfBlob);
            const a = document.createElement('a');
            a.href = url;
            a.download = pdfFileName;
            document.body.appendChild(a);
            a.click();

            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        }

        function resetTool() {
            sourceFile = null;
            sourceDocxBytes = null;
            pdfBlob = null;
            paperContent.innerHTML = '<div class="emptyPreview">Converting document representation...</div>';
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
                pdfAlertMsg.textContent = msg;
                pdfAlert.style.display = 'flex';
            } else {
                pdfAlert.style.display = 'none';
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

        function sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }
    </script>
@endsection
