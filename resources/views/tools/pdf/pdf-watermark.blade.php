@extends('layouts.app', ['title' => ($tool['label'] ?? 'PDF Watermark') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .pdfWrap {
            max-width: 1050px;
            margin: 0 auto;
        }

        .pdfTitle {
            text-align: center;
            margin: 0;
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #ea4335 0%, #c5221f 100%);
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
            border-color: #ea4335;
            background: rgba(234, 67, 53, 0.02);
        }

        .dropzone.dragover {
            border-color: #ea4335;
            background: rgba(234, 67, 53, 0.06);
            box-shadow: inset 0 0 12px rgba(234, 67, 53, 0.08);
            transform: scale(0.995);
        }

        .uploadIcon {
            width: 76px;
            height: 76px;
            background: linear-gradient(135deg, #fce8e6 0%, #fad2cf 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            transition: all 0.3s ease;
        }

        .dropzone:hover .uploadIcon {
            transform: translateY(-4px);
            background: linear-gradient(135deg, #fad2cf 0%, #f7b0a9 100%);
        }

        .uploadIcon i {
            font-size: 31px;
            color: #ea4335;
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
            color: #ea4335;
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

        /* Dual Column Layout */
        .workspaceGrid {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 28px;
        }

        .settingsSection {
            background: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 18px;
            padding: 20px;
            height: fit-content;
        }

        .settingsTitle {
            font-size: 14.5px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 6px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 10px;
        }

        .settingsTitle i {
            color: #ea4335;
        }

        /* Watermark Type Tabs */
        .wmTabs {
            display: flex;
            background: #e2e8f0;
            padding: 4px;
            border-radius: 10px;
            margin-bottom: 18px;
        }

        .wmTab {
            flex: 1;
            border: 0;
            background: transparent;
            padding: 8px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s;
        }

        .wmTab.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .tabContent {
            display: none;
        }

        .tabContent.active {
            display: block;
        }

        .formGroup {
            margin-bottom: 16px;
        }

        .formLabel {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .formControl {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 13.5px;
            outline: none;
            transition: border-color 0.2s;
            background: #ffffff;
        }

        .formControl:focus {
            border-color: #ea4335;
        }

        .textStyleRow {
            display: flex;
            gap: 10px;
        }

        .checkboxLabel {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            padding: 6px 12px;
            border-radius: 8px;
            background: #ffffff;
            flex: 1;
            justify-content: center;
            user-select: none;
        }

        .checkboxLabel input {
            display: none;
        }

        #mosaicLabel input {
            display: inline-block !important;
        }

        .checkboxLabel.checked {
            border-color: #ea4335;
            background: rgba(234, 67, 53, 0.04);
            color: #ea4335;
        }

        /* 9-Point Position Grid */
        .positionGrid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            max-width: 180px;
            margin: 0 auto;
        }

        .posBtn {
            aspect-ratio: 1;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .posBtn:hover {
            border-color: #f7b0a9;
            background: rgba(234, 67, 53, 0.02);
        }

        .posBtn.active {
            border-color: #ea4335;
            background: #ea4335;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(234, 67, 53, 0.2);
        }

        .posDot {
            width: 8px;
            height: 8px;
            background: #cbd5e1;
            border-radius: 50%;
            transition: background 0.2s;
        }

        .posBtn.active .posDot {
            background: #ffffff;
        }

        /* Sliders */
        .sliderRow {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sliderRow input[type="range"] {
            flex: 1;
            accent-color: #ea4335;
        }

        .sliderVal {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            min-width: 36px;
            text-align: right;
        }

        /* WYSIWYG Live Preview Panel */
        .previewSection {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 18px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.02);
            height: 100%;
            box-sizing: border-box;
        }

        .previewViewport {
            width: 100%;
            height: 100%;
            min-height: 600px;
            background: #f1f5f9;
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 24px;
            align-items: center;
            position: relative;
            border: 1px dashed #cbd5e1;
            overflow-y: auto;
            scrollbar-width: thin;
            flex-grow: 1;
        }

        .previewCanvasContainer {
            position: relative;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            background: #ffffff;
            line-height: 0;
            width: 100%;
            max-width: 500px;
            flex-shrink: 0;
            overflow: hidden; /* Prevent watermark overlay from leaking outside page preview boundary */
        }

        .pdfPreviewCanvas {
            width: 100%;
            height: auto;
            display: block;
        }

        .watermarkOverlaysContainer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        /* Watermark Preview Overlay */
        .watermarkOverlay {
            position: absolute;
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
            line-height: 1.1;
            transform-origin: center center;
            transition: opacity 0.1s, color 0.1s, font-size 0.1s;
            display: flex;
            align-items: center;
            justify-content: center;
            width: max-content;
        }

        .watermarkOverlay img {
            max-width: none;
            height: auto;
            display: block;
        }

        /* Convert Button styling */
        .actionSection {
            margin-top: 24px;
        }

        .convertBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #ea4335 0%, #c5221f 100%);
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(234, 67, 53, 0.2);
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .convertBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(234, 67, 53, 0.3);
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
            border: 5px solid #fce8e6;
            border-top: 5px solid #ea4335;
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
            background: #fce8e6;
            border-radius: 4px;
            margin-top: 20px;
            overflow: hidden;
        }

        .progressBarFill {
            height: 100%;
            background: linear-gradient(90deg, #ea4335, #c5221f);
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
            .workspaceGrid {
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
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'PDF Watermark' }}</h1>
        <p class="pdfSub">Apply customizable text or image logos onto PDF documents directly in your browser. Complete with visual 9-grid positioning and real-time WYSIWYG layout previews.</p>

        <div class="pdfCard">
            <div id="pdfAlert" class="pdfAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="pdfAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="pdfFileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-stamp"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PDF file here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="pdfFileInput" accept=".pdf,application/pdf">
            </div>

            <!-- Options & Preview Workspace -->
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

                <div class="workspaceGrid">
                    <!-- Left Settings Panel -->
                    <div class="settingsSection">
                        <div class="settingsTitle">
                            <i class="fas fa-sliders-h"></i>
                            Watermark Configuration
                        </div>

                        <!-- Type Selector Tabs -->
                        <div class="wmTabs">
                            <button type="button" class="wmTab active" id="textTabBtn">Text Watermark</button>
                            <button type="button" class="wmTab" id="imageTabBtn">Image Watermark</button>
                        </div>

                        <!-- Text Watermark Form -->
                        <div id="textTabContent" class="tabContent active">
                            <div class="formGroup">
                                <label class="formLabel">Watermark Text</label>
                                <input type="text" id="watermarkText" class="formControl" value="CONFIDENTIAL">
                            </div>
                            <div class="formGroup">
                                <label class="formLabel">Font Family</label>
                                <select id="fontFamily" class="formControl">
                                    <option value="helvetica" selected>Helvetica</option>
                                    <option value="times">Times New Roman</option>
                                    <option value="courier">Courier</option>
                                </select>
                            </div>
                            <div class="formGroup">
                                <label class="formLabel">Style & Typography</label>
                                <div class="textStyleRow">
                                    <label class="checkboxLabel" id="boldLabel">
                                        <input type="checkbox" id="fontBold"> Bold
                                    </label>
                                    <label class="checkboxLabel" id="italicLabel">
                                        <input type="checkbox" id="fontItalic"> Italic
                                    </label>
                                </div>
                            </div>
                            <div class="formGroup">
                                <label class="formLabel">Font Size</label>
                                <div class="sliderRow">
                                    <input type="range" id="textSize" min="10" max="140" value="50">
                                    <span class="sliderVal" id="textSizeVal">50px</span>
                                </div>
                            </div>
                            <div class="formGroup">
                                <label class="formLabel">Font Color</label>
                                <input type="color" id="textColor" class="formControl" style="height: 40px; padding: 2px;" value="#ff0000">
                            </div>
                        </div>

                        <!-- Image Watermark Form -->
                        <div id="imageTabContent" class="tabContent">
                            <div class="formGroup">
                                <label class="formLabel">Watermark Logo Image</label>
                                <input type="file" id="imageFileInput" accept="image/png, image/jpeg" class="formControl">
                            </div>
                            <div class="formGroup">
                                <label class="formLabel">Watermark Image Width</label>
                                <div class="sliderRow">
                                    <input type="range" id="imageScale" min="20" max="800" value="150">
                                    <span class="sliderVal" id="imageScaleVal">150px</span>
                                </div>
                            </div>
                        </div>

                        <!-- Shared Layout Settings -->
                        <div class="formGroup" style="border-top: 1px solid #f1f5f9; padding-top: 14px;">
                            <label class="formLabel">Watermark Placement Position</label>
                            <div style="display: flex; align-items: center; gap: 24px;">
                                <div class="positionGrid" id="positionGridContainer">
                                    <button type="button" class="posBtn" data-pos="top-left"><div class="posDot"></div></button>
                                    <button type="button" class="posBtn" data-pos="top-center"><div class="posDot"></div></button>
                                    <button type="button" class="posBtn" data-pos="top-right"><div class="posDot"></div></button>
                                    <button type="button" class="posBtn" data-pos="middle-left"><div class="posDot"></div></button>
                                    <button type="button" class="posBtn active" data-pos="center"><div class="posDot"></div></button>
                                    <button type="button" class="posBtn" data-pos="middle-right"><div class="posDot"></div></button>
                                    <button type="button" class="posBtn" data-pos="bottom-left"><div class="posDot"></div></button>
                                    <button type="button" class="posBtn" data-pos="bottom-center"><div class="posDot"></div></button>
                                    <button type="button" class="posBtn" data-pos="bottom-right"><div class="posDot"></div></button>
                                </div>
                                <label class="checkboxLabel" style="flex: none; display: flex; align-items: center; gap: 8px; border: 1px solid #cbd5e1; padding: 10px 16px; border-radius: 10px; cursor: pointer; user-select: none; background: #ffffff;" id="mosaicLabel">
                                    <input type="checkbox" id="mosaicCheckbox" style="accent-color: #ea4335; width: 18px; height: 18px; cursor: pointer;">
                                    <span style="font-weight: 700; font-size: 14px;">Mosaic</span>
                                </label>
                            </div>
                        </div>

                        <div class="formGroup">
                            <label class="formLabel">Opacity / Transparency</label>
                            <div class="sliderRow">
                                <input type="range" id="watermarkOpacity" min="5" max="100" value="30">
                                <span class="sliderVal" id="opacityVal">30%</span>
                            </div>
                        </div>

                        <div class="formGroup">
                            <label class="formLabel">Rotation Angle</label>
                            <div class="sliderRow">
                                <input type="range" id="watermarkRotation" min="-180" max="180" value="45">
                                <span class="sliderVal" id="rotationVal">45°</span>
                            </div>
                        </div>

                        <div class="formGroup" style="border-top: 1px solid #f1f5f9; padding-top: 14px;">
                            <label class="formLabel">Target Page Range</label>
                            <input type="text" id="pageRange" class="formControl" placeholder="all" value="all">
                            <div style="font-size: 11px; color: #64748b; margin-top: 4px;">e.g. "all", "1", "1-3, 5"</div>
                        </div>

                        <div class="actionSection">
                            <button type="button" class="convertBtn" id="convertBtn">
                                <i class="fas fa-stamp"></i> Add Watermark to PDF
                            </button>
                        </div>
                    </div>

                    <!-- Right Live WYSIWYG Preview Panel -->
                    <div class="previewSection">
                        <div class="previewHeader" style="width:100%; border-bottom:1px solid #f1f5f9; padding-bottom:8px; margin-bottom:12px;">
                            <div class="previewTitle">
                                <i class="fas fa-eye"></i>
                                Live Watermark Layout Preview
                            </div>
                        </div>

                        <div class="previewViewport" id="previewViewport">
                            <div class="emptyPreview" id="emptyPreviewPlaceholder">Please select a PDF file.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">Watermarked PDF Ready!</div>
                <div class="successMeta" id="successMetaText">Your file has been watermarked successfully.</div>
                <div class="successActions">
                    <button type="button" class="downloadBtn" id="downloadBtn">
                        <i class="fas fa-download"></i> Download Watermarked PDF
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Watermark Another Document
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Indicator Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Applying Watermark...</div>
            <div class="progressText" id="progressDetailText">Drawing layout nodes. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <!-- PDFJS loaded locally with multi-layered CDN fallbacks -->
    <script src="{{ asset('uploads/pdf.min.js') }}" onerror="loadCdnPdf()"></script>
    <!-- pdf-lib loaded via CDN with unpkg fallback -->
    <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js" onerror="loadFallbackPdfLib()"></script>
    <script>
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

        function loadFallbackPdfLib() {
            console.warn("Primary pdf-lib load failed. Loading from jsDelivr...");
            const script = document.createElement('script');
            script.src = "https://cdn.jsdelivr.net/npm/pdf-lib@1.17.1/dist/pdf-lib.min.js";
            document.head.appendChild(script);
        }

        // Safe fallback for worker if CDN needs to load
        if (typeof pdfjsLib !== 'undefined' && !pdfjsLib.GlobalWorkerOptions.workerSrc) {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        }

        let sourceFile = null;
        let sourcePdfBytes = null;
        let totalPages = 0;
        let watermarkedBlob = null;
        let watermarkedFileName = 'watermarked-document.pdf';
        
        let watermarkType = 'text'; // 'text' or 'image'
        let selectedPosition = 'center'; // top-left, center, bottom-right, etc.
        let embeddedImageBytes = null;
        let embeddedImageType = null;
        let imageObjectUrl = null;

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

        // Form Inputs
        const textTabBtn = document.getElementById('textTabBtn');
        const imageTabBtn = document.getElementById('imageTabBtn');
        const textTabContent = document.getElementById('textTabContent');
        const imageTabContent = document.getElementById('imageTabContent');
        
        const watermarkText = document.getElementById('watermarkText');
        const fontFamily = document.getElementById('fontFamily');
        const fontBold = document.getElementById('fontBold');
        const fontItalic = document.getElementById('fontItalic');
        const textSize = document.getElementById('textSize');
        const textSizeVal = document.getElementById('textSizeVal');
        const textColor = document.getElementById('textColor');
        
        const imageFileInput = document.getElementById('imageFileInput');
        const imageScale = document.getElementById('imageScale');
        const imageScaleVal = document.getElementById('imageScaleVal');
        
        const watermarkOpacity = document.getElementById('watermarkOpacity');
        const opacityValLabel = document.getElementById('opacityVal');
        const watermarkRotation = document.getElementById('watermarkRotation');
        const rotationValLabel = document.getElementById('rotationVal');
        const pageRange = document.getElementById('pageRange');

        const boldLabel = document.getElementById('boldLabel');
        const italicLabel = document.getElementById('italicLabel');
        const mosaicCheckbox = document.getElementById('mosaicCheckbox');
        const mosaicLabel = document.getElementById('mosaicLabel');
        
        const changeFileBtn = document.getElementById('changeFileBtn');
        const convertBtn = document.getElementById('convertBtn');
        const successMetaText = document.getElementById('successMetaText');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');

        // Setup File listeners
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
            watermarkedBlob = null;
            fileNameText.textContent = file.name;
            fileSizeText.textContent = formatBytes(file.size);
            embeddedImageBytes = null;
            embeddedImageType = null;
            imageFileInput.value = '';
            
            if (imageObjectUrl) {
                URL.revokeObjectURL(imageObjectUrl);
                imageObjectUrl = null;
            }

            const previewViewport = document.getElementById('previewViewport');
            previewViewport.innerHTML = '<div class="emptyPreview">Reading document structure...</div>';

            showLoader(true, 'Loading PDF...', 'Reading document structure.', 15);

            try {
                sourcePdfBytes = await file.arrayBuffer();
                const pdf = await pdfjsLib.getDocument({ data: sourcePdfBytes.slice(0) }).promise;
                totalPages = pdf.numPages;
                pageCountText.textContent = totalPages + (totalPages === 1 ? ' page' : ' pages');

                updateLoader('Generating Previews...', `Rendering ${totalPages} page(s)...`, 50);
                
                previewViewport.innerHTML = '';

                for (let i = 1; i <= totalPages; i++) {
                    const card = document.createElement('div');
                    card.className = 'previewCanvasContainer';
                    card.innerHTML = `
                        <canvas class="pdfPreviewCanvas" id="pdfPreviewCanvas-${i}" data-page-num="${i}"></canvas>
                        <div class="watermarkOverlaysContainer" id="watermarkOverlaysContainer-${i}" data-page-num="${i}"></div>
                    `;
                    previewViewport.appendChild(card);
                    
                    await renderSinglePagePreview(pdf, i);
                }

                showLoader(false);
                showPanel('options');
                updatePreviewOverlay();
            } catch (e) {
                console.error('Error loading PDF:', e);
                showLoader(false);
                showAlert('Could not read this PDF. It may be password-protected, scanned-only, or corrupted.');
            }
        }

        async function renderSinglePagePreview(pdf, pageNum) {
            try {
                const page = await pdf.getPage(pageNum);
                const viewport = page.getViewport({ scale: 1.2 });
                
                const canvas = document.getElementById(`pdfPreviewCanvas-${pageNum}`);
                if (!canvas) return;
                canvas.width = viewport.width;
                canvas.height = viewport.height;

                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, viewport.width, viewport.height);

                await page.render({
                    canvasContext: ctx,
                    viewport: viewport
                }).promise;
            } catch (err) {
                console.error(`Preview rendering error on page ${pageNum}:`, err);
            }
        }

        // Dynamic WYSIWYG CSS Overlay updater
        let isUpdatingOverlay = false;
        function updatePreviewOverlay() {
            if (!sourceFile) return;
            if (isUpdatingOverlay) return;
            isUpdatingOverlay = true;

            try {
                const opacity = watermarkOpacity.value / 100;
                const rot = watermarkRotation.value;
                const isMosaic = mosaicCheckbox.checked;

                for (let i = 1; i <= totalPages; i++) {
                    const container = document.getElementById(`watermarkOverlaysContainer-${i}`);
                    if (!container) continue;

                    const canvas = document.getElementById(`pdfPreviewCanvas-${i}`);
                    if (!canvas) continue;

                    const currentWidth = canvas.clientWidth;
                    const pdfWidth = canvas.width || 1;
                    const scaleRatio = currentWidth / pdfWidth;

                    container.innerHTML = '';

                    const activePositions = isMosaic 
                        ? ['top-left', 'top-center', 'top-right', 'middle-left', 'center', 'middle-right', 'bottom-left', 'bottom-center', 'bottom-right']
                        : [selectedPosition];

                    activePositions.forEach(pos => {
                        const overlay = document.createElement('div');
                        overlay.className = 'watermarkOverlay';
                        overlay.style.opacity = opacity;

                        let translationStr = '';
                        switch (pos) {
                            case 'top-left':
                                overlay.style.top = '10%';
                                overlay.style.left = '10%';
                                translationStr = 'translate(-50%, -50%)';
                                break;
                            case 'top-center':
                                overlay.style.top = '10%';
                                overlay.style.left = '50%';
                                translationStr = 'translate(-50%, -50%)';
                                break;
                            case 'top-right':
                                overlay.style.top = '10%';
                                overlay.style.left = '90%';
                                translationStr = 'translate(-50%, -50%)';
                                break;
                            case 'middle-left':
                                overlay.style.top = '50%';
                                overlay.style.left = '10%';
                                translationStr = 'translate(-50%, -50%)';
                                break;
                            case 'center':
                                overlay.style.top = '50%';
                                overlay.style.left = '50%';
                                translationStr = 'translate(-50%, -50%)';
                                break;
                            case 'middle-right':
                                overlay.style.top = '50%';
                                overlay.style.left = '90%';
                                translationStr = 'translate(-50%, -50%)';
                                break;
                            case 'bottom-left':
                                overlay.style.top = '90%';
                                overlay.style.left = '10%';
                                translationStr = 'translate(-50%, -50%)';
                                break;
                            case 'bottom-center':
                                overlay.style.top = '90%';
                                overlay.style.left = '50%';
                                translationStr = 'translate(-50%, -50%)';
                                break;
                            case 'bottom-right':
                                overlay.style.top = '90%';
                                overlay.style.left = '90%';
                                translationStr = 'translate(-50%, -50%)';
                                break;
                        }

                        overlay.style.transform = `${translationStr} rotate(${rot}deg)`;

                        if (watermarkType === 'text') {
                            const font = fontFamily.value;
                            let cssFont = 'sans-serif';
                            if (font === 'times') cssFont = 'serif';
                            else if (font === 'courier') cssFont = 'monospace';

                            overlay.style.fontFamily = cssFont;
                            
                            const scaledFontSize = (textSize.value * scaleRatio);
                            overlay.style.fontSize = scaledFontSize + 'px';
                            
                            overlay.style.color = textColor.value;
                            overlay.style.fontWeight = fontBold.checked ? 'bold' : 'normal';
                            overlay.style.fontStyle = fontItalic.checked ? 'italic' : 'normal';
                            overlay.textContent = watermarkText.value || ' ';
                        } else {
                            if (imageObjectUrl) {
                                const widthPx = parseInt(imageScale.value);
                                const scaledImgWidth = (widthPx * scaleRatio);
                                overlay.innerHTML = `<img src="${imageObjectUrl}" style="width:${scaledImgWidth}px; height:auto;">`;
                            } else {
                                overlay.innerHTML = '<span style="color:#64748b; font-size:10px; font-style:italic;">[No Image Selected]</span>';
                            }
                        }

                        container.appendChild(overlay);
                    });
                }
            } finally {
                isUpdatingOverlay = false;
            }
        }

        // Listeners for Tab changes
        textTabBtn.addEventListener('click', () => {
            textTabBtn.classList.add('active');
            imageTabBtn.classList.remove('active');
            textTabContent.classList.add('active');
            imageTabContent.classList.remove('active');
            watermarkType = 'text';
            updatePreviewOverlay();
        });

        imageTabBtn.addEventListener('click', () => {
            imageTabBtn.classList.add('active');
            textTabBtn.classList.remove('active');
            imageTabContent.classList.add('active');
            textTabContent.classList.remove('active');
            watermarkType = 'image';
            updatePreviewOverlay();
        });

        // Listeners for grid positioning
        document.querySelectorAll('.posBtn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.posBtn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                selectedPosition = btn.dataset.pos;
                updatePreviewOverlay();
            });
        });

        // Styles changes listeners
        [watermarkText, fontFamily, textSize, textColor].forEach(el => {
            el.addEventListener('input', updatePreviewOverlay);
        });

        [fontBold, fontItalic].forEach(el => {
            el.addEventListener('change', () => {
                // Sync classes for styling
                if (fontBold.checked) boldLabel.classList.add('checked');
                else boldLabel.classList.remove('checked');

                if (fontItalic.checked) italicLabel.classList.add('checked');
                else italicLabel.classList.remove('checked');

                updatePreviewOverlay();
            });
        });

        mosaicCheckbox.addEventListener('change', () => {
            if (mosaicCheckbox.checked) {
                mosaicLabel.classList.add('checked');
                document.getElementById('positionGridContainer').style.opacity = '0.5';
                document.getElementById('positionGridContainer').style.pointerEvents = 'none';
            } else {
                mosaicLabel.classList.remove('checked');
                document.getElementById('positionGridContainer').style.opacity = '1';
                document.getElementById('positionGridContainer').style.pointerEvents = 'auto';
            }
            updatePreviewOverlay();
        });

        // Slider value update bubble
        textSize.addEventListener('input', () => { textSizeVal.textContent = textSize.value + 'px'; });
        imageScale.addEventListener('input', () => { imageScaleVal.textContent = imageScale.value + 'px'; updatePreviewOverlay(); });
        watermarkOpacity.addEventListener('input', () => { opacityValLabel.textContent = watermarkOpacity.value + '%'; updatePreviewOverlay(); });
        watermarkRotation.addEventListener('input', () => { rotationValLabel.textContent = watermarkRotation.value + '°'; updatePreviewOverlay(); });

        // Handle watermark logo image file selection
        imageFileInput.addEventListener('change', async (e) => {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                embeddedImageType = file.type;
                
                if (imageObjectUrl) {
                    URL.revokeObjectURL(imageObjectUrl);
                }
                imageObjectUrl = URL.createObjectURL(file);
                
                try {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        embeddedImageBytes = evt.target.result;
                        updatePreviewOverlay();
                    };
                    reader.readAsArrayBuffer(file);
                } catch (err) {
                    console.error("Image loading failed:", err);
                    showAlert("Image logo loading failed.");
                }
            }
        });

        // Core compilation algorithm using pdf-lib
        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);
        convertBtn.addEventListener('click', applyWatermarkToPdf);
        downloadBtn.addEventListener('click', downloadWatermarkedPdf);

        async function applyWatermarkToPdf() {
            if (!sourcePdfBytes || !sourceFile) return;

            if (watermarkType === 'image' && !embeddedImageBytes) {
                showAlert("Please choose an image file to use as a watermark logo first.");
                return;
            }

            showAlert('');
            showLoader(true, 'Watermarking PDF...', 'Loading pdf-lib library.', 5);

            try {
                if (typeof PDFLib === 'undefined') {
                    showLoader(false);
                    showAlert("The PDF compilation library is still loading. Please wait a few seconds and try again.");
                    return;
                }

                updateLoader('Analyzing PDF template...', 'Reading pages layout coordinates.', 20);
                const { rgb, degrees, StandardFonts, PDFDocument } = PDFLib;

                const pdfDoc = await PDFDocument.load(sourcePdfBytes.slice(0));
                const pages = pdfDoc.getPages();
                const pagesCount = pages.length;

                // Parse Page Range
                const targetRange = pageRange.value || 'all';
                const parsedPagesIndices = parsePageRange(targetRange, pagesCount);

                if (parsedPagesIndices.length === 0) {
                    showLoader(false);
                    showAlert("Invalid page range specified. Ensure pages fit in the document limits.");
                    return;
                }

                // Prepare watermark settings
                const opacity = parseInt(watermarkOpacity.value) / 100;
                const rotDegrees = degrees(parseInt(watermarkRotation.value));
                const margin = 30; // Border margins for snapping
                const isMosaic = mosaicCheckbox.checked;

                if (watermarkType === 'text') {
                    // Font Selection
                    const isB = fontBold.checked;
                    const isI = fontItalic.checked;
                    const fontName = getStandardFontName(fontFamily.value, isB, isI);
                    const embeddedFont = await pdfDoc.embedFont(fontName);

                    const txt = watermarkText.value || '';
                    const size = parseInt(textSize.value);
                    const colorHex = textColor.value;
                    const colorRgb = hexToRgb(colorHex);

                    // Compute dimensions
                    const textWidth = embeddedFont.widthOfTextAtSize(txt, size);
                    const textHeight = embeddedFont.heightAtSize(size);

                    let progressIndex = 0;

                    for (const idx of parsedPagesIndices) {
                        progressIndex++;
                        const progress = Math.round((progressIndex / parsedPagesIndices.length) * 70) + 20;
                        updateLoader(`Applying Watermark...`, `Drawing text on page ${idx + 1} of ${pagesCount}...`, progress);

                        const page = pages[idx];
                        const { width, height } = page.getSize();

                        const activePositions = isMosaic 
                            ? ['top-left', 'top-center', 'top-right', 'middle-left', 'center', 'middle-right', 'bottom-left', 'bottom-center', 'bottom-right']
                            : [selectedPosition];

                        for (const pos of activePositions) {
                            let x = 0;
                            let y = 0;

                            switch (pos) {
                                case 'top-left':
                                    x = margin;
                                    y = height - margin - textHeight;
                                    break;
                                case 'top-center':
                                    x = (width / 2) - (textWidth / 2);
                                    y = height - margin - textHeight;
                                    break;
                                case 'top-right':
                                    x = width - margin - textWidth;
                                    y = height - margin - textHeight;
                                    break;
                                case 'middle-left':
                                    x = margin;
                                    y = (height / 2) - (textHeight / 2);
                                    break;
                                case 'center':
                                    x = (width / 2) - (textWidth / 2);
                                    y = (height / 2) - (textHeight / 2);
                                    break;
                                case 'middle-right':
                                    x = width - margin - textWidth;
                                    y = (height / 2) - (textHeight / 2);
                                    break;
                                case 'bottom-left':
                                    x = margin;
                                    y = margin;
                                    break;
                                case 'bottom-center':
                                    x = (width / 2) - (textWidth / 2);
                                    y = margin;
                                    break;
                                case 'bottom-right':
                                    x = width - margin - textWidth;
                                    y = margin;
                                    break;
                            }

                            page.drawText(txt, {
                                x: x,
                                y: y,
                                size: size,
                                font: embeddedFont,
                                color: rgb(colorRgb.r / 255, colorRgb.g / 255, colorRgb.b / 255),
                                opacity: opacity,
                                rotation: rotDegrees
                            });
                        }
                        
                        await sleep(10);
                    }
                } else {
                    // Image Watermark
                    updateLoader('Embedding Image Logo...', 'Compressing logo graphics...', 30);
                    
                    let embeddedImage;
                    if (embeddedImageType === 'image/png') {
                        embeddedImage = await pdfDoc.embedPng(embeddedImageBytes);
                    } else {
                        embeddedImage = await pdfDoc.embedJpg(embeddedImageBytes);
                    }

                    const imgWidth = parseFloat(imageScale.value);
                    const originalWidth = embeddedImage.width || 1;
                    const originalHeight = embeddedImage.height || 1;
                    const imgHeight = (originalHeight / originalWidth) * imgWidth;

                    let progressIndex = 0;

                    for (const idx of parsedPagesIndices) {
                        progressIndex++;
                        const progress = Math.round((progressIndex / parsedPagesIndices.length) * 60) + 30;
                        updateLoader(`Applying Logo...`, `Embedding image on page ${idx + 1} of ${pagesCount}...`, progress);

                        const page = pages[idx];
                        const { width, height } = page.getSize();

                        const activePositions = isMosaic 
                            ? ['top-left', 'top-center', 'top-right', 'middle-left', 'center', 'middle-right', 'bottom-left', 'bottom-center', 'bottom-right']
                            : [selectedPosition];

                        for (const pos of activePositions) {
                            let x = 0;
                            let y = 0;

                            switch (pos) {
                                case 'top-left':
                                    x = margin;
                                    y = height - margin - imgHeight;
                                    break;
                                case 'top-center':
                                    x = (width / 2) - (imgWidth / 2);
                                    y = height - margin - imgHeight;
                                    break;
                                case 'top-right':
                                    x = width - margin - imgWidth;
                                    y = height - margin - imgHeight;
                                    break;
                                case 'middle-left':
                                    x = margin;
                                    y = (height / 2) - (imgHeight / 2);
                                    break;
                                case 'center':
                                    x = (width / 2) - (imgWidth / 2);
                                    y = (height / 2) - (imgHeight / 2);
                                    break;
                                case 'middle-right':
                                    x = width - margin - imgWidth;
                                    y = (height / 2) - (imgHeight / 2);
                                    break;
                                case 'bottom-left':
                                    x = margin;
                                    y = margin;
                                    break;
                                case 'bottom-center':
                                    x = (width / 2) - (imgWidth / 2);
                                    y = margin;
                                    break;
                                case 'bottom-right':
                                    x = width - margin - imgWidth;
                                    y = margin;
                                    break;
                            }

                            page.drawImage(embeddedImage, {
                                x: x,
                                y: y,
                                width: imgWidth,
                                height: imgHeight,
                                opacity: opacity,
                                rotation: rotDegrees
                            });
                        }

                        await sleep(10);
                    }
                }

                updateLoader('Packaging PDF file...', 'Writing PDF modifications bytes.', 95);
                const pdfBytes = await pdfDoc.save();
                
                watermarkedBlob = new Blob([pdfBytes], { type: 'application/pdf' });
                watermarkedFileName = sourceFile.name.replace(/\.pdf$/i, '') + '-watermarked.pdf';

                showLoader(false);
                successMetaText.textContent = `Applied watermark onto ${parsedPagesIndices.length} page(s).`;
                showPanel('success');

                downloadWatermarkedPdf();
            } catch (e) {
                console.error("PDF watermark error:", e);
                showLoader(false);
                showAlert("An error occurred during watermarking: " + e.message);
            }
        }

        function downloadWatermarkedPdf() {
            if (!watermarkedBlob) return;
            const url = URL.createObjectURL(watermarkedBlob);
            const a = document.createElement('a');
            a.href = url;
            a.download = watermarkedFileName;
            document.body.appendChild(a);
            a.click();
            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        }

        // Helper: Standard Font Name resolver
        function getStandardFontName(family, bold, italic) {
            const { StandardFonts } = PDFLib;
            if (family === 'courier') {
                if (bold && italic) return StandardFonts.CourierBoldOblique;
                if (bold) return StandardFonts.CourierBold;
                if (italic) return StandardFonts.CourierOblique;
                return StandardFonts.Courier;
            } else if (family === 'times') {
                if (bold && italic) return StandardFonts.TimesRomanBoldItalic;
                if (bold) return StandardFonts.TimesRomanBold;
                if (italic) return StandardFonts.TimesRomanItalic;
                return StandardFonts.TimesRoman;
            } else { // Helvetica default
                if (bold && italic) return StandardFonts.HelveticaBoldOblique;
                if (bold) return StandardFonts.HelveticaBold;
                if (italic) return StandardFonts.HelveticaOblique;
                return StandardFonts.Helvetica;
            }
        }

        // Helper: hex to RGB converter
        function hexToRgb(hex) {
            const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
            return result ? {
                r: parseInt(result[1], 16),
                g: parseInt(result[2], 16),
                b: parseInt(result[3], 16)
            } : { r: 255, g: 0, b: 0 };
        }

        // Helper: page range parser
        function parsePageRange(rangeStr, maxPages) {
            const pages = [];
            const cleaned = rangeStr.replace(/\s+/g, '').toLowerCase();
            if (cleaned === 'all' || cleaned === '') {
                for (let i = 0; i < maxPages; i++) pages.push(i);
                return pages;
            }
            const parts = cleaned.split(',');
            parts.forEach(part => {
                if (part.includes('-')) {
                    const range = part.split('-');
                    const start = parseInt(range[0]) - 1;
                    const end = parseInt(range[1]) - 1;
                    if (!isNaN(start) && !isNaN(end)) {
                        for (let i = Math.max(0, start); i <= Math.min(maxPages - 1, end); i++) {
                            if (!pages.includes(i)) pages.push(i);
                        }
                    }
                } else {
                    const pageIdx = parseInt(part) - 1;
                    if (!isNaN(pageIdx) && pageIdx >= 0 && pageIdx < maxPages) {
                        if (!pages.includes(pageIdx)) pages.push(pageIdx);
                    }
                }
            });
            return pages.sort((a, b) => a - b);
        }

        function resetTool() {
            sourceFile = null;
            sourcePdfBytes = null;
            totalPages = 0;
            watermarkedBlob = null;
            embeddedImageBytes = null;
            embeddedImageType = null;
            imageFileInput.value = '';
            
            mosaicCheckbox.checked = false;
            mosaicLabel.classList.remove('checked');
            document.getElementById('positionGridContainer').style.opacity = '1';
            document.getElementById('positionGridContainer').style.pointerEvents = 'auto';

            if (imageObjectUrl) {
                URL.revokeObjectURL(imageObjectUrl);
                imageObjectUrl = null;
            }

            const previewViewport = document.getElementById('previewViewport');
            previewViewport.innerHTML = '<div class="emptyPreview" id="emptyPreviewPlaceholder">Please select a PDF file.</div>';
            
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

        // Keep preview watermark scaled correctly during window size adjustments with debouncing
        let resizeTimeout;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(updatePreviewOverlay, 50);
        });
    </script>
@endsection
