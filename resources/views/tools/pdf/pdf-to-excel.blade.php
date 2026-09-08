@extends('layouts.app', ['title' => ($tool['label'] ?? 'PDF to Excel') . ' - Free Online Tool', 'platforms' => $platforms])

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
            background: linear-gradient(135deg, #107c41 0%, #1f9a55 100%);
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
            border-color: #107c41;
            background: rgba(16, 124, 65, 0.02);
        }

        .dropzone.dragover {
            border-color: #107c41;
            background: rgba(16, 124, 65, 0.06);
            box-shadow: inset 0 0 12px rgba(16, 124, 65, 0.08);
            transform: scale(0.995);
        }

        .uploadIcon {
            width: 76px;
            height: 76px;
            background: linear-gradient(135deg, #d1e7dd 0%, #a3cfbb 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            transition: all 0.3s ease;
        }

        .dropzone:hover .uploadIcon {
            transform: translateY(-4px);
            background: linear-gradient(135deg, #a3cfbb 0%, #84c0a0 100%);
        }

        .uploadIcon i {
            font-size: 31px;
            color: #107c41;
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
            color: #107c41;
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

        /* Converter Settings */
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
            color: #107c41;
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
            border-color: #a3cfbb;
            box-shadow: 0 4px 12px rgba(16, 124, 65, 0.04);
        }

        .modeCard.selected {
            border-color: #107c41;
            background: rgba(16, 124, 65, 0.04);
            box-shadow: 0 4px 12px rgba(16, 124, 65, 0.08);
        }

        .modeIcon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #d1e7dd;
            color: #107c41;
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
            border-color: #107c41;
        }

        /* Spreadsheet Grid Preview */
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
            color: #107c41;
        }

        .previewMeta {
            font-size: 12px;
            color: #64748b;
        }

        .spreadsheetViewport {
            max-height: 290px;
            overflow: auto;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.04);
            scrollbar-width: thin;
        }

        .spreadsheetTable {
            border-collapse: collapse;
            width: 100%;
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Arial, sans-serif;
            font-size: 12px;
            color: #334155;
            table-layout: auto;
        }

        .spreadsheetTable th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            text-align: center;
            border: 1px solid #cbd5e1;
            padding: 6px 12px;
            font-size: 11px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .spreadsheetTable th.rowNumCol {
            position: sticky;
            left: 0;
            z-index: 11;
            background: #f1f5f9;
            width: 40px;
        }

        .spreadsheetTable td {
            border: 1px solid #e2e8f0;
            padding: 6px 10px;
            min-width: 90px;
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .spreadsheetTable td.rowNum {
            background: #f1f5f9;
            color: #64748b;
            font-weight: 600;
            text-align: center;
            border-right: 1px solid #cbd5e1;
            position: sticky;
            left: 0;
            z-index: 9;
            min-width: 40px;
            max-width: 40px;
        }

        .spreadsheetTable tr:hover td {
            background: #f0fdf4;
        }

        .spreadsheetTable tr:hover td.rowNum {
            background: #e2e8f0;
        }

        .emptyPreview {
            display: block;
            text-align: center;
            padding: 40px 20px;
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
            background: linear-gradient(135deg, #107c41 0%, #1f9a55 100%);
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(16, 124, 65, 0.2);
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .convertBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(16, 124, 65, 0.3);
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
            border: 5px solid #d1e7dd;
            border-top: 5px solid #107c41;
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
            background: #d1e7dd;
            border-radius: 4px;
            margin-top: 20px;
            overflow: hidden;
        }

        .progressBarFill {
            height: 100%;
            background: linear-gradient(90deg, #107c41, #1f9a55);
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
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'PDF to Excel' }}</h1>
        <p class="pdfSub">Convert PDF tables and layout text into clean, structured Excel spreadsheets (.xlsx). All processing runs locally inside your browser for maximum data privacy.</p>

        <div class="pdfCard">
            <div id="pdfAlert" class="pdfAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="pdfAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="pdfFileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-excel"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PDF file here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="pdfFileInput" accept=".pdf,application/pdf">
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

                <div class="settingsGrid">
                    <!-- Sheet Consolidation Mode -->
                    <div class="settingsSection">
                        <div class="settingsTitle">
                            <i class="fas fa-layer-group"></i>
                            Workbook Layout
                        </div>
                        <div class="modeCard selected" data-mode="consolidated">
                            <div class="modeIcon"><i class="fas fa-file-export"></i></div>
                            <div class="modeContent">
                                <div class="modeName">Consolidated Sheet</div>
                                <div class="modeDesc">Recommended. Merges text tables from all PDF pages into a single continuous Excel worksheet.</div>
                            </div>
                        </div>
                        <div class="modeCard" data-mode="tabs">
                            <div class="modeIcon"><i class="fas fa-folder-open"></i></div>
                            <div class="modeContent">
                                <div class="modeName">Individual Tabs</div>
                                <div class="modeDesc">Creates a separate Excel sheet tab for each PDF page (e.g. Page 1, Page 2).</div>
                            </div>
                        </div>
                    </div>

                    <!-- Spatial Extraction Options -->
                    <div class="settingsSection">
                        <div class="settingsTitle">
                            <i class="fas fa-sliders"></i>
                            Grid Detection Settings
                        </div>
                        
                        <div class="optionRow">
                            <div class="optionInfo">
                                <div class="optionLabel">Row Spacing Tolerance</div>
                                <div class="optionDesc">How strictly adjacent text blocks group into rows.</div>
                            </div>
                            <div class="optionControl">
                                <select id="rowTolerance">
                                    <option value="4">Tight (4px)</option>
                                    <option value="8" selected>Standard (8px)</option>
                                    <option value="15">Loose (15px)</option>
                                </select>
                            </div>
                        </div>

                        <div class="optionRow">
                            <div class="optionInfo">
                                <div class="optionLabel">Column Alignment Tolerance</div>
                                <div class="optionDesc">Clustering width to merge nearby text columns.</div>
                            </div>
                            <div class="optionControl">
                                <select id="colTolerance">
                                    <option value="10">Tight (10px)</option>
                                    <option value="20" selected>Standard (20px)</option>
                                    <option value="35">Loose (35px)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabular Grid Preview -->
                <div class="previewContainer">
                    <div class="previewHeader">
                        <div class="previewTitle">
                            <i class="fas fa-table"></i>
                            Spreadsheet Preview (First Page)
                        </div>
                        <div class="previewMeta" id="previewMetaText">Analyzing page layout...</div>
                    </div>
                    <div class="spreadsheetViewport">
                        <table class="spreadsheetTable" id="previewTable">
                            <tr>
                                <td class="emptyPreview">Please wait while we parse the PDF file...</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="actionSection">
                    <button type="button" class="convertBtn" id="convertBtn">
                        <i class="fas fa-file-excel"></i> Convert to Excel
                    </button>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">Excel Spreadsheet Ready!</div>
                <div class="successMeta" id="successMetaText">Successfully converted your document.</div>
                <div class="successActions">
                    <button type="button" class="downloadBtn" id="downloadBtn">
                        <i class="fas fa-download"></i> Download Excel (.xlsx)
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
            <div class="progressText" id="progressDetailText">Extracting tables. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <!-- PDFJS loaded locally with multi-layered CDN fallbacks for 100% reliability -->
    <script src="{{ asset('uploads/pdf.min.js') }}" onerror="loadCdnPdf()"></script>
    <!-- SheetJS loaded via CDN with unpkg fallback -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.20.0/dist/xlsx.full.min.js" onerror="loadFallbackSheetJs()"></script>
    <script>
        // Setup workers if local PDF.js loaded successfully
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

        function loadFallbackSheetJs() {
            console.warn("jsDelivr SheetJS load failed. Loading from unpkg...");
            const script = document.createElement('script');
            script.src = "https://unpkg.com/xlsx@0.20.0/dist/xlsx.full.min.js";
            document.head.appendChild(script);
        }

        // Safe fallback for worker if CDN needs to load
        if (typeof pdfjsLib !== 'undefined' && !pdfjsLib.GlobalWorkerOptions.workerSrc) {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        }

        let sourceFile = null;
        let sourcePdfBytes = null;
        let totalPages = 0;
        let workbookMode = 'consolidated'; // 'consolidated' or 'tabs'
        let generatedWorkbook = null;
        let excelFileName = 'converted-document.xlsx';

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
        const pageCountText = document.getElementById('pageCountText');
        const previewTable = document.getElementById('previewTable');
        const previewMetaText = document.getElementById('previewMetaText');
        const changeFileBtn = document.getElementById('changeFileBtn');
        const convertBtn = document.getElementById('convertBtn');
        const successMetaText = document.getElementById('successMetaText');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');
        
        // Tolerances
        const rowToleranceSelect = document.getElementById('rowTolerance');
        const colToleranceSelect = document.getElementById('colTolerance');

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
            generatedWorkbook = null;
            fileNameText.textContent = file.name;
            fileSizeText.textContent = formatBytes(file.size);
            
            previewTable.innerHTML = '<tr><td class="emptyPreview">Analyzing layout coordinates...</td></tr>';
            previewMetaText.textContent = 'Analyzing page layout...';

            showLoader(true, 'Loading PDF...', 'Reading document structure.', 15);

            try {
                sourcePdfBytes = await file.arrayBuffer();
                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;
                totalPages = pdf.numPages;
                pageCountText.textContent = totalPages + (totalPages === 1 ? ' page' : ' pages');

                updateLoader('Generating Preview...', 'Extracting spatial columns & rows from Page 1...', 50);
                await updateGridPreview(pdf);

                showLoader(false);
                showPanel('options');
            } catch (e) {
                console.error('Error loading PDF:', e);
                showLoader(false);
                showAlert('Could not read this PDF. It may be password-protected, scanned-only, or corrupted.');
            }
        }

        // Generate the live preview based on page 1 with selected tolerances
        async function updateGridPreview(pdf) {
            try {
                const page = await pdf.getPage(1);
                const textContent = await page.getTextContent();
                
                const rowTol = parseInt(rowToleranceSelect.value) || 8;
                const colTol = parseInt(colToleranceSelect.value) || 20;

                const parsed = parsePageToGrid(textContent.items, rowTol, colTol);
                const grid = parsed.grid;
                const colCount = parsed.colCount;

                if (grid.length === 0) {
                    previewTable.innerHTML = '<tr><td class="emptyPreview">No selectable text layout found on the first page. Note: scanned/image-only PDFs cannot be converted.</td></tr>';
                    previewMetaText.textContent = '0 columns, 0 rows detected';
                    return;
                }

                // Render table
                let html = '<thead><tr><th class="rowNumCol"></th>';
                for (let c = 0; c < colCount; c++) {
                    html += `<th>${getExcelColumnLabel(c)}</th>`;
                }
                html += '</tr></thead><tbody>';

                // Limit preview to first 12 rows
                const previewRows = Math.min(grid.length, 12);
                for (let r = 0; r < previewRows; r++) {
                    html += `<tr><td class="rowNum">${r + 1}</td>`;
                    for (let c = 0; c < colCount; c++) {
                        const cellVal = grid[r][c] || '';
                        html += `<td title="${escapeHtml(cellVal)}">${escapeHtml(cellVal)}</td>`;
                    }
                    html += '</tr>';
                }

                if (grid.length > 12) {
                    html += `<tr><td class="rowNum">...</td>`;
                    for (let c = 0; c < colCount; c++) {
                        html += `<td style="color: #94a3b8; font-style: italic;">+${grid.length - 12} more rows</td>`;
                    }
                    html += '</tr>';
                }
                html += '</tbody>';

                previewTable.innerHTML = html;
                previewMetaText.textContent = `${colCount} column(s), ${grid.length} row(s) detected`;
            } catch (e) {
                console.error("Preview render error:", e);
                previewTable.innerHTML = '<tr><td class="emptyPreview">Error generating preview grid.</td></tr>';
            }
        }

        // Live update preview when tolerances change
        [rowToleranceSelect, colToleranceSelect].forEach(select => {
            select.addEventListener('change', async () => {
                if (!sourcePdfBytes) return;
                try {
                    const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;
                    await updateGridPreview(pdf);
                } catch (e) {
                    console.error("Error updating preview on tolerance change:", e);
                }
            });
        });

        // Toggle consolidation modes
        document.querySelectorAll('.modeCard').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.modeCard').forEach(item => item.classList.remove('selected'));
                card.classList.add('selected');
                workbookMode = card.dataset.mode;
            });
        });

        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);
        convertBtn.addEventListener('click', startExcelConversion);
        downloadBtn.addEventListener('click', downloadExcelFile);

        // Core conversion algorithm
        async function startExcelConversion() {
            if (!sourcePdfBytes || !sourceFile) return;

            showAlert('');
            showLoader(true, 'Converting PDF...', 'Initializing Excel workbook.', 5);

            try {
                if (typeof XLSX === 'undefined') {
                    showLoader(false);
                    showAlert('The Excel generation library is still loading. Please wait a few seconds and try again.');
                    return;
                }

                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;
                const wb = XLSX.utils.book_new();

                const rowTol = parseInt(rowToleranceSelect.value) || 8;
                const colTol = parseInt(colToleranceSelect.value) || 20;

                let consolidatedRows = [];

                for (let i = 1; i <= totalPages; i++) {
                    const progress = Math.round((i / totalPages) * 85) + 5;
                    updateLoader(`Processing Page ${i}...`, `Extracting layout elements from page ${i} of ${totalPages}.`, progress);

                    const page = await pdf.getPage(i);
                    const textContent = await page.getTextContent();
                    const parsed = parsePageToGrid(textContent.items, rowTol, colTol);
                    const grid = parsed.grid;

                    if (workbookMode === 'tabs') {
                        // Create individual worksheet per page
                        const wsName = `Page ${i}`;
                        const ws = XLSX.utils.aoa_to_sheet(grid);
                        XLSX.utils.book_append_sheet(wb, ws, wsName);
                    } else {
                        // Accumulate for consolidated sheet
                        if (grid.length > 0) {
                            if (consolidatedRows.length > 0) {
                                // Add a spacing gap between pages for visual clarity
                                consolidatedRows.push([]); 
                                consolidatedRows.push([`--- Page ${i} ---`]);
                            } else {
                                consolidatedRows.push([`--- Page ${i} ---`]);
                            }
                            consolidatedRows = consolidatedRows.concat(grid);
                        }
                    }

                    await sleep(30); // Prevent UI blocking
                }

                if (workbookMode === 'consolidated') {
                    if (consolidatedRows.length === 0) {
                        consolidatedRows.push(["No selectable text found in the PDF."]);
                    }
                    const ws = XLSX.utils.aoa_to_sheet(consolidatedRows);
                    XLSX.utils.book_append_sheet(wb, ws, "Sheet1");
                }

                updateLoader('Packaging spreadsheet...', 'Saving Microsoft Excel workbook.', 95);
                await sleep(100);

                generatedWorkbook = wb;
                excelFileName = sourceFile.name.replace(/\.pdf$/i, '') + '.xlsx';

                showLoader(false);
                successMetaText.textContent = `Successfully extracted tables and formatted ${totalPages} page(s) into Excel.`;
                showPanel('success');

                downloadExcelFile();
            } catch (e) {
                console.error('Excel conversion error:', e);
                showLoader(false);
                showAlert('An error occurred during Excel generation: ' + e.message);
            }
        }

        function downloadExcelFile() {
            if (!generatedWorkbook) return;
            try {
                XLSX.writeFile(generatedWorkbook, excelFileName);
            } catch (e) {
                console.error("Download failed:", e);
                showAlert("Download failed: " + e.message);
            }
        }

        // Spatial Grid Parsing Algorithm
        function parsePageToGrid(items, rowTolerance, colTolerance) {
            const rowsMap = []; // Grouped rows of { y: number, items: [] }

            // Filter out empty items
            items.forEach(item => {
                if (!item.str || item.str.trim() === '') return;
                const x = item.transform[4];
                const y = Math.round(item.transform[5]);

                let row = rowsMap.find(existing => Math.abs(existing.y - y) <= rowTolerance);
                if (!row) {
                    row = { y: y, items: [] };
                    rowsMap.push(row);
                }
                row.items.push({ x: x, text: item.str, width: item.width });
            });

            // Sort rows descending (top-of-page to bottom-of-page)
            rowsMap.sort((a, b) => b.y - a.y);

            // Collect all X-coordinates of words to cluster into vertical columns
            const xCoords = [];
            items.forEach(item => {
                if (!item.str || item.str.trim() === '') return;
                xCoords.push(item.transform[4]);
            });
            xCoords.sort((a, b) => a - b);

            // Cluster unique columns
            const colClusters = [];
            xCoords.forEach(x => {
                let cluster = colClusters.find(c => Math.abs(c - x) <= colTolerance);
                if (!cluster) {
                    colClusters.push(x);
                } else if (x < cluster) {
                    // Update cluster marker to the leftmost point of this column
                    const idx = colClusters.indexOf(cluster);
                    colClusters[idx] = x;
                }
            });
            colClusters.sort((a, b) => a - b);

            // Populate rows
            const grid = [];
            rowsMap.forEach(r => {
                const rowData = Array(colClusters.length).fill('');
                
                // Sort items from left to right within this row
                r.items.sort((a, b) => a.x - b.x);

                r.items.forEach(item => {
                    // Find closest column marker
                    let bestColIdx = 0;
                    let minDist = Infinity;
                    colClusters.forEach((c, idx) => {
                        const dist = Math.abs(c - item.x);
                        if (dist < minDist) {
                            minDist = dist;
                            bestColIdx = idx;
                        }
                    });

                    // Append text if cell already has contents (like adjacent words in same column)
                    if (rowData[bestColIdx]) {
                        rowData[bestColIdx] += ' ' + item.text;
                    } else {
                        rowData[bestColIdx] = item.text;
                    }
                });

                grid.push(rowData);
            });

            return {
                grid: grid,
                colCount: colClusters.length
            };
        }

        // Helper to convert index to Excel column headers: A, B, C ... Y, Z, AA, AB...
        function getExcelColumnLabel(index) {
            let label = '';
            let temp = index;
            while (temp >= 0) {
                label = String.fromCharCode((temp % 26) + 65) + label;
                temp = Math.floor(temp / 26) - 1;
            }
            return label;
        }

        function resetTool() {
            sourceFile = null;
            sourcePdfBytes = null;
            totalPages = 0;
            generatedWorkbook = null;
            previewTable.innerHTML = '<tr><td class="emptyPreview">Please select a PDF file.</td></tr>';
            previewMetaText.textContent = '';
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

        function escapeHtml(str) {
            if (typeof str !== 'string') return '';
            return str
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function sleep(ms) {
            return new Promise(resolve => setTimeout(resolve, ms));
        }
    </script>
@endsection
