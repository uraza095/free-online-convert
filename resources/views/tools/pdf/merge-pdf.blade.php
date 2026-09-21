@extends('layouts.app', ['title' => ($tool['label'] ?? 'Merge PDF') . ' - Free Online Tool', 'platforms' => $platforms])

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

        /* Card container */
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

        /* Hidden File Input */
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

        /* Files Section */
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
            border-bottom: 1px solid #f1f5f9;
        }

        .filesCount {
            font-weight: 700;
            font-size: 15px;
            color: #0f172a;
        }

        .addMoreBtn {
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

        .addMoreBtn:hover {
            border-color: #94a3b8;
            background: #f8fafc;
            color: #0f172a;
        }

        /* Interactive File Cards Grid */
        .filesGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            max-height: 420px;
            overflow-y: auto;
            padding-right: 4px;
            scrollbar-width: thin;
        }

        .fileCard {
            display: grid;
            grid-template-columns: auto auto 1fr auto;
            align-items: center;
            gap: 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            transition: all 0.2s ease;
        }

        .fileCard:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
            transform: translateX(2px);
        }

        .fileOrderIndex {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            background: #f1f5f9;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 800;
            color: #475569;
        }

        .fileIcon {
            font-size: 24px;
            color: #ef4444;
        }

        .fileInfo {
            min-width: 0;
        }

        .fileName {
            font-weight: 600;
            font-size: 14px;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 2px;
        }

        .fileMeta {
            display: flex;
            gap: 12px;
            font-size: 12px;
            color: #64748b;
        }

        .fileMetaBadge {
            background: #f8fafc;
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid #f1f5f9;
        }

        .fileActions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .orderBtn {
            width: 32px;
            height: 32px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 8px;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .orderBtn:hover:not(:disabled) {
            border-color: var(--primary);
            color: var(--primary);
            background: #f8fafc;
        }

        .orderBtn:disabled {
            opacity: 0.35;
            cursor: not-allowed;
        }

        .deleteBtn {
            width: 32px;
            height: 32px;
            border: 1px solid rgba(239, 68, 68, 0.12);
            background: rgba(239, 68, 68, 0.03);
            border-radius: 8px;
            color: #ef4444;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .deleteBtn:hover {
            background: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
        }

        /* Action Buttons Area */
        .actionSection {
            margin-top: 26px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .mergeBtn {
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

        .mergeBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.3);
        }

        .mergeBtn:active:not(:disabled) {
            transform: translateY(0);
        }

        .mergeBtn:disabled {
            background: #cbd5e1;
            color: #94a3b8;
            box-shadow: none;
            cursor: not-allowed;
        }

        /* Feedback Alerts */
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

        /* Progress / Loading State Overlay */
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
    </style>

    <div class="pdfWrap">
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'Merge PDF' }}</h1>
        <p class="pdfSub">Combine multiple PDF files into one document in your exact preferred order. Fast, secure, and completed entirely in your browser.</p>

        <div class="pdfCard">
            <!-- Alert message block -->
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
                    <div class="uploadTitle">Drag & drop your PDF files here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="pdfFileInput" multiple accept=".pdf">
            </div>

            <!-- Files list Panel (reordering) -->
            <div id="filesPanel" class="filesContainer">
                <div class="filesHeader">
                    <div class="filesCount" id="filesCountText">0 files selected</div>
                    <button type="button" class="addMoreBtn" id="addMoreFilesBtn">
                        <i class="fas fa-plus"></i> Add more files
                    </button>
                </div>

                <div class="filesGrid" id="filesGrid">
                    <!-- Dynamic file cards rendered here -->
                </div>

                <div class="actionSection">
                    <button type="button" class="mergeBtn" id="mergeBtn" disabled>
                        <i class="fas fa-object-group"></i> Merge PDF Files
                    </button>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle" id="successTitle"></div>
                <div class="successMeta" id="mergedMetaText"></div>
                <div class="successActions">
                    <button type="button" class="downloadBtn" id="downloadBtn">
                        <i class="fas fa-download"></i> Download Merged PDF
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Merge More Files
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Modal Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Merging PDF files...</div>
            <div class="progressText" id="progressDetailText">Preparing your document pages. Please wait.</div>
        </div>
    </div>

    <!-- Inject pdf-lib from cdn -->
    <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
    <script>
            // State
            let filesList = []; // Array of objects: { id, file, name, size, pageCount }
            let mergedFileBytes = null;
            let mergedFileName = "merged-document.pdf";

            // Elements
            const dropzone = document.getElementById("dropzone");
            const pdfFileInput = document.getElementById("pdfFileInput");
            const uploadPanel = document.getElementById("uploadPanel");
            const filesPanel = document.getElementById("filesPanel");
            const successPanel = document.getElementById("successPanel");
            const filesGrid = document.getElementById("filesGrid");
            const filesCountText = document.getElementById("filesCountText");
            const addMoreFilesBtn = document.getElementById("addMoreFilesBtn");
            const mergeBtn = document.getElementById("mergeBtn");
            const pdfAlert = document.getElementById("pdfAlert");
            const pdfAlertMsg = document.getElementById("pdfAlertMsg");
            const progressOverlay = document.getElementById("progressOverlay");
            const progressTitleText = document.getElementById("progressTitleText");
            const progressDetailText = document.getElementById("progressDetailText");
            const mergedMetaText = document.getElementById("mergedMetaText");
            const downloadBtn = document.getElementById("downloadBtn");
            const resetBtn = document.getElementById("resetBtn");

            // Init Upload events
            addMoreFilesBtn.addEventListener("click", () => pdfFileInput.click());

            pdfFileInput.addEventListener("change", handleFileSelection);

            // Drag and drop events
            ["dragenter", "dragover"].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    dropzone.classList.add("dragover");
                }, false);
            });

            ["dragleave", "drop"].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    dropzone.classList.remove("dragover");
                }, false);
            });

            dropzone.addEventListener("drop", (e) => {
                const dt = e.dataTransfer;
                const files = dt.files;
                processFiles(files);
            });

            // Process Selected Files
            function handleFileSelection(e) {
                processFiles(e.target.files);
                // Clear value so the same file can be selected again if removed
                pdfFileInput.value = "";
            }

            function processFiles(files) {
                console.log("processFiles triggered with files:", files);
                showAlert(""); // Reset alerts
                if (!files || files.length === 0) {
                    console.log("No files selected or files list empty.");
                    return;
                }

                let addedCount = 0;
                let ignoredCount = 0;

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];
                    console.log(`Processing file ${i + 1}: name=${file.name}, type=${file.type}, size=${file.size}`);
                    
                    if (file.type !== "application/pdf" && !file.name.toLowerCase().endsWith(".pdf")) {
                        console.log(`Ignoring file ${file.name} - not a PDF.`);
                        ignoredCount++;
                        continue;
                    }

                    // Check if file is already added (by name and size to prevent simple duplicates)
                    const isDuplicate = filesList.some(item => item.name === file.name && item.file.size === file.size);
                    if (isDuplicate) {
                        console.log(`Ignoring duplicate file ${file.name}`);
                        continue;
                    }

                    const id = Math.random().toString(36).substring(2, 11);
                    const fileObj = {
                        id: id,
                        file: file,
                        name: file.name,
                        size: formatBytes(file.size),
                        pageCount: "Analyzing..."
                    };

                    filesList.push(fileObj);
                    addedCount++;
                    console.log(`File added to state list:`, fileObj);

                    // Asynchronously determine page count using pdf-lib
                    analyzePageCount(fileObj);
                }

                if (ignoredCount > 0) {
                    showAlert(`Ignored ${ignoredCount} file(s) because they were not valid PDF documents.`);
                }

                console.log("filesList length after processing:", filesList.length);
                if (filesList.length > 0) {
                    showPanel("files");
                    renderFileList();
                }
            }

            async function analyzePageCount(fileObj) {
                try {
                    const arrayBuffer = await fileObj.file.arrayBuffer();
                    // Load only the structure without full parse for extreme speed
                    const pdfDoc = await PDFLib.PDFDocument.load(arrayBuffer, { 
                        updateMetadata: false, 
                        ignoreEncryption: true 
                    });
                    fileObj.pageCount = pdfDoc.getPageCount() + " pages";
                } catch (e) {
                    console.error("Error reading PDF pages:", e);
                    fileObj.pageCount = "Error parsing";
                }
                renderFileList();
            }

            // Render File List Grid
            function renderFileList() {
                filesGrid.innerHTML = "";
                filesCountText.textContent = `${filesList.length} file${filesList.length !== 1 ? "s" : ""} selected`;

                filesList.forEach((item, index) => {
                    const card = document.createElement("div");
                    card.className = "fileCard";

                    const isFirst = index === 0;
                    const isLast = index === filesList.length - 1;

                    card.innerHTML = `
                        <div class="fileOrderIndex">#${index + 1}</div>
                        <div class="fileIcon"><i class="fas fa-file-pdf"></i></div>
                        <div class="fileInfo">
                            <div class="fileName" title="${escapeHtml(item.name)}">${escapeHtml(item.name)}</div>
                            <div class="fileMeta">
                                <span class="fileMetaBadge">${item.size}</span>
                                <span class="fileMetaBadge"><i class="far fa-copy"></i> ${escapeHtml(item.pageCount)}</span>
                            </div>
                        </div>
                        <div class="fileActions">
                            <button type="button" class="orderBtn" title="Move Up" ${isFirst ? "disabled" : ""} onclick="moveItem(${index}, -1)">
                                <i class="fas fa-arrow-up"></i>
                            </button>
                            <button type="button" class="orderBtn" title="Move Down" ${isLast ? "disabled" : ""} onclick="moveItem(${index}, 1)">
                                <i class="fas fa-arrow-down"></i>
                            </button>
                            <button type="button" class="deleteBtn" title="Remove" onclick="removeItem(${index})">
                                <i class="far fa-trash-can"></i>
                            </button>
                        </div>
                    `;
                    filesGrid.appendChild(card);
                });

                // Enable/disable merge button
                if (filesList.length >= 2) {
                    mergeBtn.removeAttribute("disabled");
                    mergeBtn.textContent = `Merge ${filesList.length} PDF Files`;
                } else {
                    mergeBtn.setAttribute("disabled", "true");
                    mergeBtn.textContent = "Merge PDF Files (Select 2+ files)";
                }
            }

            // Move files in list
            window.moveItem = function(index, direction) {
                const targetIndex = index + direction;
                if (targetIndex < 0 || targetIndex >= filesList.length) return;

                const temp = filesList[index];
                filesList[index] = filesList[targetIndex];
                filesList[targetIndex] = temp;
                renderFileList();
            };

            // Remove file from list
            window.removeItem = function(index) {
                filesList.splice(index, 1);
                if (filesList.length === 0) {
                    showPanel("upload");
                } else {
                    renderFileList();
                }
            };

            // Switch Panel views
            function showPanel(panelName) {
                if (panelName === "upload") {
                    uploadPanel.style.display = "block";
                    filesPanel.style.display = "none";
                    successPanel.style.display = "none";
                } else if (panelName === "files") {
                    uploadPanel.style.display = "none";
                    filesPanel.style.display = "block";
                    successPanel.style.display = "none";
                } else if (panelName === "success") {
                    uploadPanel.style.display = "none";
                    filesPanel.style.display = "none";
                    successPanel.style.display = "block";
        const _st = document.getElementById('successTitle'); if (_st) { _st.textContent = 'PDFs Merged Successfully!'; }
                }
            }

            // Show alert block
            function showAlert(msg) {
                if (msg) {
                    pdfAlertMsg.textContent = msg;
                    pdfAlert.style.display = "flex";
                } else {
                    pdfAlert.style.display = "none";
                }
            }

            // Formatter utilities
            function formatBytes(bytes, decimals = 2) {
                if (bytes === 0) return "0 Bytes";
                const k = 1024;
                const dm = decimals < 0 ? 0 : decimals;
                const sizes = ["Bytes", "KB", "MB", "GB"];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + " " + sizes[i];
            }

            function escapeHtml(text) {
                if (text === null || text === undefined) return "";
                return String(text)
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            // Merge PDF process
            mergeBtn.addEventListener("click", startMergeProcess);

            async function startMergeProcess() {
                if (filesList.length < 2) {
                    showAlert("Please select at least 2 PDF files to merge.");
                    return;
                }

                showAlert("");
                showLoader(true, "Merging your files...", `Combining ${filesList.length} PDF documents entirely in your browser.`);

                try {
                    // Initialize pdf-lib empty document
                    const mergedPdf = await PDFLib.PDFDocument.create();

                    for (let i = 0; i < filesList.length; i++) {
                        const fileObj = filesList[i];
                        updateLoaderText(`Reading file ${i + 1} of ${filesList.length}...`, fileObj.name);
                        
                        const arrayBuffer = await fileObj.file.arrayBuffer();
                        const pdfDoc = await PDFLib.PDFDocument.load(arrayBuffer);
                        
                        updateLoaderText(`Copying pages from file ${i + 1}...`, fileObj.name);
                        const copiedPages = await mergedPdf.copyPages(pdfDoc, pdfDoc.getPageIndices());
                        
                        copiedPages.forEach((page) => mergedPdf.addPage(page));
                    }

                    updateLoaderText("Finalizing merged PDF...", "Generating and packaging pages.");
                    mergedFileBytes = await mergedPdf.save();
                    
                    // Create beautiful default filename
                    const cleanFirstName = filesList[0].name.replace(/\.[^/.]+$/, "");
                    mergedFileName = `${cleanFirstName}-merged.pdf`;

                    showLoader(false);
                    
                    // Show success
                    mergedMetaText.innerHTML = `<i class="fas fa-file-invoice"></i> Merged ${filesList.length} files successfully (Total size: ${formatBytes(mergedFileBytes.length)})`;
                    showPanel("success");

                    // Trigger automatic download
                    downloadMergedPdf();
                } catch (e) {
                    console.error("Merging error:", e);
                    showLoader(false);
                    showAlert("An error occurred during the merging process. Please ensure all your PDF files are not password-protected and are valid documents.");
                }
            }

            // Download Trigger
            downloadBtn.addEventListener("click", downloadMergedPdf);

            function downloadMergedPdf() {
                if (!mergedFileBytes) return;

                const blob = new Blob([mergedFileBytes], { type: "application/pdf" });
                const url = URL.createObjectURL(blob);
                const a = document.createElement("a");
                a.href = url;
                a.download = mergedFileName;
                document.body.appendChild(a);
                a.click();
                
                // Cleanup
                setTimeout(() => {
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                }, 100);
            }

            // Loading state handlers
            function showLoader(show, title = "", detail = "") {
                if (show) {
                    progressTitleText.textContent = title;
                    progressDetailText.textContent = detail;
                    progressOverlay.style.display = "flex";
                } else {
                    progressOverlay.style.display = "none";
                }
            }

            function updateLoaderText(title, detail) {
                progressTitleText.textContent = title;
                progressDetailText.textContent = detail;
            }

            // Reset/Start Over
            resetBtn.addEventListener("click", () => {
                filesList = [];
                mergedFileBytes = null;
                showPanel("upload");
                showAlert("");
            });
        </script>
@endsection
