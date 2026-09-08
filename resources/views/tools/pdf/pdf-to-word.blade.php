@extends('layouts.app', ['title' => ($tool['label'] ?? 'PDF to Word') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .dropzone {
            display: block;
            border: 2px dashed #cbd5e1;
            border-radius: 16px;
            padding: 46px 24px;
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
            width: 76px;
            height: 76px;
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
            font-size: 31px;
            color: var(--primary);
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

        .modeGrid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }

        .modeCard {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .modeCard:hover {
            border-color: #a5b4fc;
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.08);
        }

        .modeCard.selected {
            border-color: var(--primary);
            background: rgba(79, 70, 229, 0.04);
            box-shadow: 0 4px 16px rgba(79, 70, 229, 0.12);
        }

        .modeIcon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: #e0e7ff;
            color: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .modeName {
            font-size: 15px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 5px;
        }

        .modeDesc {
            font-size: 12px;
            line-height: 1.5;
            color: #64748b;
        }

        .pagePreview {
            background: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .previewHeader {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .previewTitle {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
        }

        .previewHint {
            font-size: 12px;
            color: #64748b;
        }

        .previewText {
            max-height: 190px;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px;
            font-size: 13px;
            line-height: 1.65;
            color: #334155;
            white-space: pre-wrap;
        }

        .emptyPreview {
            color: #94a3b8;
            font-style: italic;
        }

        .actionSection {
            margin-top: 26px;
        }

        .convertBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(79, 70, 229, 0.2);
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .convertBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.3);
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

        @media (max-width: 640px) {
            .modeGrid {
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
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'PDF to Word' }}</h1>
        <p class="pdfSub">Convert PDF files into editable Word documents. Upload a PDF, extract readable text, and download a DOCX file directly from your browser.</p>

        <div class="pdfCard">
            <div id="pdfAlert" class="pdfAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="pdfAlertMsg"></span>
            </div>

            <div id="uploadPanel">
                <label for="pdfFileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-word"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PDF file here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="pdfFileInput" accept=".pdf,application/pdf">
            </div>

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

                <div class="modeGrid">
                    <div class="modeCard selected" data-mode="flowing">
                        <div class="modeIcon"><i class="fas fa-align-left"></i></div>
                        <div class="modeName">Editable Text</div>
                        <div class="modeDesc">Creates a clean Word document with readable paragraphs and page breaks.</div>
                    </div>
                    <div class="modeCard" data-mode="layout">
                        <div class="modeIcon"><i class="fas fa-table-columns"></i></div>
                        <div class="modeName">Keep Lines</div>
                        <div class="modeDesc">Keeps text lines closer to the PDF order for forms, invoices, and reports.</div>
                    </div>
                </div>

                <div class="pagePreview">
                    <div class="previewHeader">
                        <div class="previewTitle">Text preview</div>
                        <div class="previewHint" id="previewHint">First readable page</div>
                    </div>
                    <div class="previewText" id="previewText">
                        <span class="emptyPreview">Extracting text preview...</span>
                    </div>
                </div>

                <div class="actionSection">
                    <button type="button" class="convertBtn" id="convertBtn">
                        <i class="fas fa-file-word"></i> Convert to Word
                    </button>
                </div>
            </div>

            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">Word Document Ready!</div>
                <div class="successMeta" id="successMetaText">Converted 0 pages</div>
                <div class="successActions">
                    <button type="button" class="downloadBtn" id="downloadBtn">
                        <i class="fas fa-download"></i> Download Word File
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Convert Another PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Converting PDF...</div>
            <div class="progressText" id="progressDetailText">Extracting editable text. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="https://unpkg.com/docx@8.5.0/build/index.umd.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        let sourceFile = null;
        let sourcePdfBytes = null;
        let totalPages = 0;
        let conversionMode = 'flowing';
        let extractedPages = [];
        let wordBlob = null;
        let wordFileName = 'converted-document.docx';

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
        const previewText = document.getElementById('previewText');
        const previewHint = document.getElementById('previewHint');
        const changeFileBtn = document.getElementById('changeFileBtn');
        const convertBtn = document.getElementById('convertBtn');
        const successMetaText = document.getElementById('successMetaText');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');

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
            extractedPages = [];
            wordBlob = null;
            fileNameText.textContent = file.name;
            fileSizeText.textContent = formatBytes(file.size);
            previewText.innerHTML = '<span class="emptyPreview">Extracting text preview...</span>';
            previewHint.textContent = 'First readable page';

            showLoader(true, 'Loading PDF...', 'Reading document structure.', 10);

            try {
                sourcePdfBytes = await file.arrayBuffer();
                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;
                totalPages = pdf.numPages;
                pageCountText.textContent = totalPages + (totalPages === 1 ? ' page' : ' pages');

                updateLoader('Creating preview...', 'Extracting text from the first readable page.', 45);
                await extractPreview(pdf);

                showLoader(false);
                showPanel('options');
            } catch (e) {
                console.error('Error loading PDF:', e);
                showLoader(false);
                showAlert('Could not read this PDF. It may be password-protected, scanned-only, or corrupted.');
            }
        }

        async function extractPreview(pdf) {
            for (let pageNum = 1; pageNum <= totalPages; pageNum++) {
                const page = await pdf.getPage(pageNum);
                const textContent = await page.getTextContent();
                const lines = buildLines(textContent.items);
                const text = lines.join('\n').trim();

                if (text) {
                    previewHint.textContent = 'Page ' + pageNum + ' preview';
                    previewText.textContent = text.slice(0, 1800);
                    return;
                }
            }

            previewText.innerHTML = '<span class="emptyPreview">No selectable text was found. This PDF may be scanned as images.</span>';
        }

        document.querySelectorAll('.modeCard').forEach(card => {
            card.addEventListener('click', () => {
                document.querySelectorAll('.modeCard').forEach(item => item.classList.remove('selected'));
                card.classList.add('selected');
                conversionMode = card.dataset.mode;
            });
        });

        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);
        convertBtn.addEventListener('click', startConversion);
        downloadBtn.addEventListener('click', downloadWordFile);

        async function startConversion() {
            if (!sourcePdfBytes || !sourceFile) return;

            showAlert('');
            showLoader(true, 'Converting PDF...', 'Extracting text from your PDF.', 0);

            try {
                extractedPages = [];
                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;

                for (let pageNum = 1; pageNum <= totalPages; pageNum++) {
                    const progress = Math.round(((pageNum - 1) / totalPages) * 70);
                    updateLoader('Reading page ' + pageNum + '...', pageNum + ' of ' + totalPages + ' pages.', progress);

                    const page = await pdf.getPage(pageNum);
                    const textContent = await page.getTextContent();
                    const lines = buildLines(textContent.items);
                    extractedPages.push({
                        pageNum: pageNum,
                        lines: lines,
                    });

                    await sleep(25);
                }

                const hasText = extractedPages.some(page => page.lines.some(line => line.trim() !== ''));
                if (!hasText) {
                    showLoader(false);
                    showAlert('No selectable text was found. Scanned PDFs need OCR before they can become editable Word files.');
                    return;
                }

                updateLoader('Building Word document...', 'Creating editable DOCX paragraphs.', 82);
                wordBlob = await createWordDocument();
                wordFileName = sourceFile.name.replace(/\.pdf$/i, '') + '.docx';

                updateLoader('Finishing...', 'Preparing your download.', 100);
                await sleep(200);

                showLoader(false);
                successMetaText.textContent = 'Converted ' + totalPages + (totalPages === 1 ? ' page' : ' pages') + ' to DOCX';
                showPanel('success');
                downloadWordFile();
            } catch (e) {
                console.error('Conversion error:', e);
                showLoader(false);
                showAlert('An error occurred during conversion. Please try another PDF or use a smaller file.');
            }
        }

        function buildLines(items) {
            const rows = [];
            const tolerance = 3;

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

        async function createWordDocument() {
            const {
                Document,
                Packer,
                Paragraph,
                TextRun,
                HeadingLevel,
                AlignmentType,
            } = docx;

            const children = [];

            extractedPages.forEach((page, pageIndex) => {
                if (totalPages > 1) {
                    children.push(new Paragraph({
                        text: 'Page ' + page.pageNum,
                        heading: HeadingLevel.HEADING_2,
                        spacing: { before: pageIndex === 0 ? 0 : 240, after: 160 },
                    }));
                }

                const lines = page.lines.length > 0 ? page.lines : [''];

                if (conversionMode === 'layout') {
                    lines.forEach(line => {
                        children.push(new Paragraph({
                            children: [new TextRun({ text: line || ' ', size: 22 })],
                            spacing: { after: 70 },
                        }));
                    });
                } else {
                    groupParagraphs(lines).forEach(paragraphText => {
                        children.push(new Paragraph({
                            children: [new TextRun({ text: paragraphText, size: 22 })],
                            alignment: AlignmentType.LEFT,
                            spacing: { after: 160, line: 276 },
                        }));
                    });
                }

                if (pageIndex < extractedPages.length - 1) {
                    children.push(new Paragraph({ children: [new TextRun({ text: '', break: 1 })] }));
                }
            });

            const doc = new Document({
                creator: 'PDF Tools',
                title: sourceFile.name.replace(/\.pdf$/i, ''),
                sections: [{
                    properties: {
                        page: {
                            margin: {
                                top: 720,
                                right: 720,
                                bottom: 720,
                                left: 720,
                            },
                        },
                    },
                    children: children,
                }],
            });

            return await Packer.toBlob(doc);
        }

        function groupParagraphs(lines) {
            const paragraphs = [];
            let current = '';

            lines.forEach(line => {
                const trimmed = line.trim();
                if (!trimmed) return;

                if (!current) {
                    current = trimmed;
                    return;
                }

                const shouldContinue = current.length < 220 && !/[.!?:;)]$/.test(current);
                if (shouldContinue) {
                    current += ' ' + trimmed;
                } else {
                    paragraphs.push(current);
                    current = trimmed;
                }
            });

            if (current) paragraphs.push(current);
            return paragraphs.length > 0 ? paragraphs : [''];
        }

        function downloadWordFile() {
            if (!wordBlob) return;

            const url = URL.createObjectURL(wordBlob);
            const a = document.createElement('a');
            a.href = url;
            a.download = wordFileName;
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
            extractedPages = [];
            wordBlob = null;
            previewText.innerHTML = '<span class="emptyPreview">Extracting text preview...</span>';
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
