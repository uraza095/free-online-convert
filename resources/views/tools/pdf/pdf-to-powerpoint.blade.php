@extends('layouts.app', ['title' => ($tool['label'] ?? 'PDF to PowerPoint') . ' - Free Online Tool', 'platforms' => $platforms])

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
            background: linear-gradient(135deg, #7c2d12 0%, #ea580c 100%);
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
            border-color: #ea580c;
            background: rgba(234, 88, 12, 0.02);
        }

        .dropzone.dragover {
            border-color: #ea580c;
            background: rgba(234, 88, 12, 0.06);
            box-shadow: inset 0 0 12px rgba(234, 88, 12, 0.08);
            transform: scale(0.995);
        }

        .uploadIcon {
            width: 76px;
            height: 76px;
            background: linear-gradient(135deg, #ffedd5 0%, #fed7aa 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            transition: all 0.3s ease;
        }

        .dropzone:hover .uploadIcon {
            transform: translateY(-4px);
            background: linear-gradient(135deg, #fed7aa 0%, #fdba74 100%);
        }

        .uploadIcon i {
            font-size: 31px;
            color: #ea580c;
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
            color: #ea580c;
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

        /* Converter Mode Selector */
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
            color: #ea580c;
        }

        .modeCard {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-bottom: 10px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .modeCard:last-child {
            margin-bottom: 0;
        }

        .modeCard:hover {
            border-color: #fed7aa;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.04);
        }

        .modeCard.selected {
            border-color: #ea580c;
            background: rgba(234, 88, 12, 0.04);
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.08);
        }

        .modeIcon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #ffedd5;
            color: #ea580c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .modeContent {
            min-width: 0;
        }

        .modeName {
            font-size: 14.5px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 3px;
        }

        .modeDesc {
            font-size: 11.5px;
            line-height: 1.45;
            color: #64748b;
        }

        /* Layout & Quality selectors */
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
            border-color: #ea580c;
        }

        /* Visual Page Grid */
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
        }

        .previewMeta {
            font-size: 12px;
            color: #64748b;
        }

        .pagesGrid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
            gap: 12px;
            max-height: 290px;
            overflow-y: auto;
            background: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 14px;
            scrollbar-width: thin;
        }

        .pageCard {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 8px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.01);
            position: relative;
        }

        .pageThumbnail {
            width: 100%;
            height: 125px;
            background: #fafafa;
            border-radius: 6px;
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
            font-size: 11px;
            font-weight: 700;
            color: #475569;
        }

        /* Text preview option */
        .textPreviewArea {
            display: none;
            background: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 16px;
            max-height: 290px;
            overflow-y: auto;
            font-size: 13px;
            line-height: 1.6;
            color: #334155;
            white-space: pre-wrap;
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
            background: linear-gradient(135deg, #ea580c 0%, #f97316 100%);
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(234, 88, 12, 0.2);
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .convertBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(234, 88, 12, 0.3);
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

        @keyframes scaleIn {
            0% { transform: scale(0.9); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid #ffedd5;
            border-top: 5px solid #ea580c;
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
            background: #ffedd5;
            border-radius: 4px;
            margin-top: 20px;
            overflow: hidden;
        }

        .progressBarFill {
            height: 100%;
            background: linear-gradient(90deg, #ea580c, #f97316);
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
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'PDF to PowerPoint' }}</h1>
        <p class="pdfSub">Convert PDF files into premium, editable PowerPoint (.pptx) presentations. All conversions are performed entirely inside your browser for 100% security.</p>

        <div class="pdfCard">
            <div id="pdfAlert" class="pdfAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="pdfAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="pdfFileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-powerpoint"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PDF file here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="pdfFileInput" accept=".pdf,application/pdf">
            </div>

            <!-- Configuration & Preview Panel -->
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

                <div class="settingsGrid">
                    <!-- Conversion Modes -->
                    <div class="settingsSection">
                        <div class="settingsTitle">
                            <i class="fas fa-sliders"></i>
                            Conversion Mode
                        </div>
                        <div class="modeCard selected" data-mode="images">
                            <div class="modeIcon"><i class="fas fa-image"></i></div>
                            <div class="modeContent">
                                <div class="modeName">Perfect Layout (Images)</div>
                                <div class="modeDesc">Recommended. Renders each PDF page as an image background. Preserves every table, font, drawing, and graphic exactly.</div>
                            </div>
                        </div>
                        <div class="modeCard" data-mode="text">
                            <div class="modeIcon"><i class="fas fa-align-left"></i></div>
                            <div class="modeContent">
                                <div class="modeName">Editable Text Blocks</div>
                                <div class="modeDesc">Extracts lines and paragraphs as editable PowerPoint text boxes. Ideal for text-heavy documents.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide & Quality Options -->
                    <div class="settingsSection">
                        <div class="settingsTitle">
                            <i class="fas fa-cog"></i>
                            Presentation Settings
                        </div>
                        
                        <div class="optionRow">
                            <div class="optionInfo">
                                <div class="optionLabel">Slide Dimension</div>
                                <div class="optionDesc">Select the output aspect ratio.</div>
                            </div>
                            <div class="optionControl">
                                <select id="slideLayout">
                                    <option value="16:9" selected>Widescreen 16:9</option>
                                    <option value="4:3">Standard 4:3</option>
                                    <option value="match">Match PDF Layout</option>
                                </select>
                            </div>
                        </div>

                        <div class="optionRow" id="qualityRow">
                            <div class="optionInfo">
                                <div class="optionLabel">Render Quality</div>
                                <div class="optionDesc">Higher quality increases file size.</div>
                            </div>
                            <div class="optionControl">
                                <select id="renderDpi">
                                    <option value="150" selected>Standard (150 DPI)</option>
                                    <option value="300">High-Res (300 DPI)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Page Thumbnail Grid (Perfect Layout) -->
                <div class="previewContainer" id="visualPreviewArea">
                    <div class="previewHeader">
                        <div class="previewTitle">Slide Preview</div>
                        <div class="previewMeta">Renders thumbnails in background...</div>
                    </div>
                    <div class="pagesGrid" id="pagesGrid">
                        <!-- Dynamically filled with canvas page cards -->
                    </div>
                </div>

                <!-- Text Preview Area (Editable Text) -->
                <div class="previewContainer" id="textPreviewAreaContainer" style="display: none;">
                    <div class="previewHeader">
                        <div class="previewTitle">Selectable Text Preview</div>
                        <div class="previewMeta">Preview of text to extract</div>
                    </div>
                    <div class="textPreviewArea" id="textPreviewArea">
                        <span class="emptyPreview">Analyzing text components...</span>
                    </div>
                </div>

                <div class="actionSection">
                    <button type="button" class="convertBtn" id="convertBtn">
                        <i class="fas fa-file-powerpoint"></i> Convert to PowerPoint
                    </button>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">PowerPoint Ready!</div>
                <div class="successMeta" id="successMetaText">Converted 0 pages to PPTX</div>
                <div class="successActions">
                    <button type="button" class="downloadBtn" id="downloadBtn">
                        <i class="fas fa-download"></i> Download PowerPoint File
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Convert Another PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Indicator Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Converting PDF...</div>
            <div class="progressText" id="progressDetailText">Analyzing layout structure. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <!-- PDFJS and PPTXGENJS loaded locally with multi-layered CDN fallbacks for 100% reliability -->
    <script src="{{ asset('uploads/pdf.min.js') }}" onerror="loadCdnPdf()"></script>
    <script src="{{ asset('uploads/pptxgen.bundle.js') }}" onerror="loadCdnPptx()"></script>
    <script>
        // Set worker local path by default
        if (typeof pdfjsLib !== 'undefined') {
            pdfjsLib.GlobalWorkerOptions.workerSrc = "{{ asset('uploads/pdf.worker.min.js') }}";
        }

        function loadCdnPdf() {
            console.warn("Local PDF.js failed to load. Loading from CDN...");
            const script = document.createElement('script');
            script.src = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js";
            script.onload = function() {
                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
            };
            document.head.appendChild(script);
        }

        function loadCdnPptx() {
            console.warn("Local PptxGenJS failed to load. Loading from jsDelivr...");
            const script = document.createElement('script');
            script.src = "https://cdn.jsdelivr.net/npm/pptxgenjs@3.12.0/dist/pptxgen.bundle.js";
            script.onerror = function() {
                console.warn("jsDelivr failed. Loading from unpkg...");
                const unpkgScript = document.createElement('script');
                unpkgScript.src = "https://unpkg.com/pptxgenjs@3.12.0/dist/pptxgen.bundle.js";
                document.head.appendChild(unpkgScript);
            };
            document.head.appendChild(script);
        }

        // Safe check for worker initialization if local loaded successfully
        if (typeof pdfjsLib !== 'undefined' && !pdfjsLib.GlobalWorkerOptions.workerSrc) {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        }

        let sourceFile = null;
        let sourcePdfBytes = null;
        let totalPages = 0;
        let conversionMode = 'images';
        let pptxBlob = null;
        let pptxFileName = 'converted-presentation.pptx';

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
        const pagesGrid = document.getElementById('pagesGrid');
        const visualPreviewArea = document.getElementById('visualPreviewArea');
        const textPreviewAreaContainer = document.getElementById('textPreviewAreaContainer');
        const textPreviewArea = document.getElementById('textPreviewArea');
        const changeFileBtn = document.getElementById('changeFileBtn');
        const convertBtn = document.getElementById('convertBtn');
        const successMetaText = document.getElementById('successMetaText');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');
        const slideLayoutSelect = document.getElementById('slideLayout');
        const renderDpiSelect = document.getElementById('renderDpi');
        const qualityRow = document.getElementById('qualityRow');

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

            if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                showAlert('Please select a valid PDF file.');
                return;
            }

            sourceFile = file;
            sourcePdfBytes = null;
            pptxBlob = null;
            fileNameText.textContent = file.name;
            fileSizeText.textContent = formatBytes(file.size);
            pagesGrid.innerHTML = '';
            textPreviewArea.innerHTML = '<span class="emptyPreview">Analyzing text components...</span>';

            showLoader(true, 'Loading PDF...', 'Reading document structure.', 15);

            try {
                sourcePdfBytes = await file.arrayBuffer();
                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;
                totalPages = pdf.numPages;
                pageCountText.textContent = totalPages + (totalPages === 1 ? ' page' : ' pages');

                updateLoader('Building Previews...', 'Generating slides and text analysis...', 50);
                
                // Load visual thumbnails
                await renderThumbnails(pdf);

                // Prepare text preview
                await extractTextPreview(pdf);

                showLoader(false);
                showPanel('options');
            } catch (e) {
                console.error('Error loading PDF:', e);
                showLoader(false);
                showAlert('Could not read this PDF: ' + e.message);
            }
        }

        async function renderThumbnails(pdf) {
            pagesGrid.innerHTML = '';
            
            // Limit grid thumbnails to first 12 pages for speed
            const maxThumbs = Math.min(totalPages, 12);
            for (let i = 1; i <= maxThumbs; i++) {
                const pageCard = document.createElement('div');
                pageCard.className = 'pageCard';
                pageCard.innerHTML = `
                    <div class="pageThumbnail" id="thumb-container-${i}">
                        <div class="spinner" style="width: 25px; height: 25px; border-width: 2px;"></div>
                    </div>
                    <div class="pageNumber">Page ${i}</div>
                `;
                pagesGrid.appendChild(pageCard);
                
                // Async render each thumbnail to not block thread
                renderSingleThumbnail(pdf, i);
            }

            if (totalPages > 12) {
                const placeholderCard = document.createElement('div');
                placeholderCard.className = 'pageCard';
                placeholderCard.style.display = 'flex';
                placeholderCard.style.flexDirection = 'column';
                placeholderCard.style.justifyContent = 'center';
                placeholderCard.style.alignItems = 'center';
                placeholderCard.style.height = '165px';
                placeholderCard.innerHTML = `
                    <i class="fas fa-ellipsis" style="font-size: 24px; color: #cbd5e1; margin-bottom: 6px;"></i>
                    <div class="pageNumber">+${totalPages - 12} more pages</div>
                `;
                pagesGrid.appendChild(placeholderCard);
            }
        }

        async function renderSingleThumbnail(pdf, pageNum) {
            try {
                const page = await pdf.getPage(pageNum);
                const viewport = page.getViewport({ scale: 0.35 });
                const canvas = document.createElement('canvas');
                canvas.width = viewport.width;
                canvas.height = viewport.height;
                const ctx = canvas.getContext('2d');
                
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                await page.render({
                    canvasContext: ctx,
                    viewport: viewport
                }).promise;

                const container = document.getElementById(`thumb-container-${pageNum}`);
                if (container) {
                    container.innerHTML = '';
                    container.appendChild(canvas);
                }
            } catch (err) {
                console.error(`Thumbnail error on page ${pageNum}:`, err);
            }
        }

        async function extractTextPreview(pdf) {
            try {
                for (let i = 1; i <= Math.min(totalPages, 5); i++) {
                    const page = await pdf.getPage(i);
                    const textContent = await page.getTextContent();
                    const lines = buildLines(textContent.items);
                    const pageText = lines.join('\n').trim();
                    if (pageText) {
                        textPreviewArea.textContent = `[Page ${i} Selectable Text]\n\n` + pageText.slice(0, 1000) + (pageText.length > 1000 ? '\n\n... (truncated for preview)' : '');
                        return;
                    }
                }
                textPreviewArea.innerHTML = '<span class="emptyPreview">No selectable text found in the first few pages. Perfect Layout Mode is recommended.</span>';
            } catch (e) {
                console.error("Text preview error:", e);
                textPreviewArea.innerHTML = '<span class="emptyPreview">Could not analyze text components.</span>';
            }
        }

        function buildLines(items) {
            const rows = [];
            const tolerance = 4;

            items
                .filter(item => item.str && item.str.trim() !== '')
                .forEach(item => {
                    const x = item.transform[4];
                    const y = Math.round(item.transform[5]);
                    let row = rows.find(existing => Math.abs(existing.y - y) <= tolerance);

                    if (!row) {
                        row = { y: y, parts: [] };
                        rows.push(row);
                    }

                    row.parts.push({ x: x, text: item.str });
                });

            return rows
                .sort((a, b) => b.y - a.y)
                .map(row => row.parts
                    .sort((a, b) => a.x - b.x)
                    .map(part => part.text)
                    .join(' ')
                    .replace(/\s+/g, ' ')
                    .trim()
                )
                .filter(Boolean);
        }

        // Toggle Conversion Modes
        document.querySelectorAll('.modeCard').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.modeCard').forEach(item => item.classList.remove('selected'));
                card.classList.add('selected');
                conversionMode = card.dataset.mode;

                if (conversionMode === 'images') {
                    visualPreviewArea.style.display = 'block';
                    textPreviewAreaContainer.style.display = 'none';
                    qualityRow.style.display = 'flex';
                } else {
                    visualPreviewArea.style.display = 'none';
                    textPreviewAreaContainer.style.display = 'block';
                    qualityRow.style.display = 'none';
                }
            });
        });

        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);
        convertBtn.addEventListener('click', startConversion);
        downloadBtn.addEventListener('click', downloadPowerPointFile);

        async function startConversion() {
            if (!sourcePdfBytes || !sourceFile) return;

            showAlert('');
            showLoader(true, 'Converting PDF...', 'Setting up PowerPoint document.', 5);

            try {
                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;
                
                let pptx;
                if (typeof PptxGenJS !== 'undefined') {
                    pptx = new PptxGenJS();
                } else if (typeof pptxgen !== 'undefined') {
                    pptx = new pptxgen();
                } else {
                    showLoader(false);
                    showAlert('The PowerPoint generation library (PptxGenJS) is not loaded yet. Please wait a few seconds and try again, or reload the page.');
                    return;
                }
                
                // Retrieve settings
                const layout = slideLayoutSelect.value;
                const dpi = parseInt(renderDpiSelect.value) || 150;
                
                let customWidth = 10;
                let customHeight = 5.625;

                // Load first page layout to calculate dimensions
                const firstPage = await pdf.getPage(1);
                const firstViewport = firstPage.getViewport({ scale: 1.0 });
                const firstWidthInches = firstViewport.width / 72;
                const firstHeightInches = firstViewport.height / 72;

                if (layout === '16:9') {
                    pptx.layout = 'LAYOUT_16x9'; // 13.33 x 7.5
                } else if (layout === '4:3') {
                    pptx.layout = 'LAYOUT_4x3'; // 10 x 7.5
                } else if (layout === 'match') {
                    customWidth = firstWidthInches;
                    customHeight = firstHeightInches;
                    pptx.defineLayout({ name: 'MATCH_PDF', width: customWidth, height: customHeight });
                    pptx.layout = 'MATCH_PDF';
                }

                const actualWidth = layout === '16:9' ? 13.33 : (layout === '4:3' ? 10.0 : customWidth);
                const actualHeight = layout === '16:9' ? 7.5 : (layout === '4:3' ? 7.5 : customHeight);

                // Run main conversion loop
                if (conversionMode === 'images') {
                    // Perfect Layout (Images)
                    const scale = dpi / 72; // Convert points to requested DPI scale

                    for (let i = 1; i <= totalPages; i++) {
                        const progress = Math.round((i / totalPages) * 90);
                        updateLoader(`Rendering Slide ${i}...`, `Page ${i} of ${totalPages} at ${dpi} DPI.`, progress);

                        const page = await pdf.getPage(i);
                        const viewport = page.getViewport({ scale: scale });

                        const canvas = document.createElement('canvas');
                        canvas.width = viewport.width;
                        canvas.height = viewport.height;
                        const ctx = canvas.getContext('2d');

                        // Fill white background
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, canvas.width, canvas.height);

                        await page.render({
                            canvasContext: ctx,
                            viewport: viewport
                        }).promise;

                        const imgDataUrl = canvas.toDataURL('image/jpeg', 0.90);
                        
                        let slide = pptx.addSlide();
                        // Add full-bleed image to PPTX slide
                        slide.addImage({ 
                            data: imgDataUrl.replace(/^data:/i, ''), 
                            x: 0, 
                            y: 0, 
                            w: actualWidth, 
                            h: actualHeight 
                        });

                        await sleep(20);
                    }
                } else {
                    // Editable Text Blocks
                    let textFound = false;

                    for (let i = 1; i <= totalPages; i++) {
                        const progress = Math.round((i / totalPages) * 90);
                        updateLoader(`Extracting Text page ${i}...`, `Reading items on page ${i}.`, progress);

                        const page = await pdf.getPage(i);
                        const textContent = await page.getTextContent();
                        const lines = buildLines(textContent.items);

                        if (lines.length > 0) {
                            textFound = true;
                        }

                        let slide = pptx.addSlide();
                        
                        // Top accent colored bar matching PowerPoint theme style
                        slide.addShape(pptx.ShapeType.rect, { 
                            x: 0, 
                            y: 0, 
                            w: actualWidth, 
                            h: 0.1, 
                            fill: { color: 'F97316' } 
                        });

                        let titleText = `Slide ${i}`;
                        let bodyLines = [...lines];

                        // Attempt to extract header
                        if (lines.length > 0 && lines[0].length < 65 && lines[0].trim().length > 2) {
                            titleText = lines[0].trim();
                            bodyLines.shift();
                        }

                        // Add Slide Title
                        slide.addText(titleText, {
                            x: actualWidth * 0.05,
                            y: actualHeight * 0.08,
                            w: actualWidth * 0.9,
                            h: actualHeight * 0.12,
                            fontSize: 22,
                            bold: true,
                            color: 'EA580C',
                            fontFace: 'Arial'
                        });

                        // Add Slide Body
                        let bodyText = bodyLines.join('\n\n');
                        if (!bodyText.trim()) {
                            bodyText = "(No selectable text on this page)";
                        }

                        slide.addText(bodyText, {
                            x: actualWidth * 0.05,
                            y: actualHeight * 0.22,
                            w: actualWidth * 0.9,
                            h: actualHeight * 0.68,
                            fontSize: 13,
                            fontFace: 'Arial',
                            color: '334155',
                            align: 'left',
                            valign: 'top',
                            lineSpacing: 22
                        });

                        await sleep(20);
                    }

                    if (!textFound) {
                        showLoader(false);
                        showAlert('No selectable text was found in this PDF. We strongly recommend switching to "Perfect Layout (Images)" conversion mode.');
                        return;
                    }
                }

                updateLoader('Packaging PPTX file...', 'Compressing powerpoint slides.', 95);
                pptxBlob = await pptx.write({ outputType: 'blob' });
                pptxFileName = sourceFile.name.replace(/\.pdf$/i, '') + '.pptx';

                updateLoader('Done!', 'Your PowerPoint is ready.', 100);
                await sleep(200);

                showLoader(false);
                successMetaText.textContent = `Successfully converted ${totalPages} page(s) to PowerPoint (.pptx)`;
                showPanel('success');
                downloadPowerPointFile();
            } catch (e) {
                console.error('Conversion error:', e);
                showLoader(false);
                showAlert('An error occurred during PowerPoint creation: ' + e.message);
            }
        }

        function downloadPowerPointFile() {
            if (!pptxBlob) return;

            const url = URL.createObjectURL(pptxBlob);
            const a = document.createElement('a');
            a.href = url;
            a.download = pptxFileName;
            document.body.appendChild(a);
            a.click();

            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        }

        function resetTool() {
            sourceFile = null;
            sourcePdfBytes = null;
            totalPages = 0;
            pptxBlob = null;
            pagesGrid.innerHTML = '';
            textPreviewArea.innerHTML = '<span class="emptyPreview">Analyzing text components...</span>';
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
