@extends('layouts.app', ['title' => ($tool['label'] ?? 'Sign PDF') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <!-- Cursive fonts for Typed Signatures -->
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Caveat:wght@400;700&family=Great+Vibes&family=Parisienne&display=swap" rel="stylesheet">

    <style>
        .pdfWrap {
            max-width: 1200px;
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

        /* Workspace Grid */
        .workspaceGrid {
            display: grid;
            grid-template-columns: 380px 1fr;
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

        /* Signature Type Selectors */
        .typeSelectorGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .typeCard {
            border: 2px solid #cbd5e1;
            border-radius: 12px;
            padding: 16px 12px;
            text-align: center;
            cursor: pointer;
            background: #ffffff;
            transition: all 0.2s;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .typeCard:hover {
            border-color: #ea4335;
            background: rgba(234, 67, 53, 0.01);
        }

        .typeCard.active {
            border-color: #ea4335;
            background: rgba(234, 67, 53, 0.04);
            color: #ea4335;
        }

        .typeCard.disabled {
            opacity: 0.6;
            cursor: not-allowed;
            border-color: #e2e8f0;
            background: #f8fafc;
        }

        .typeCard.disabled:hover {
            border-color: #e2e8f0;
            background: #f8fafc;
        }

        .typeCard i {
            font-size: 24px;
            color: #64748b;
        }

        .typeCard.active i {
            color: #ea4335;
        }

        .typeCardName {
            font-size: 13px;
            font-weight: 800;
        }

        .crownBadge {
            position: absolute;
            top: 6px;
            right: 6px;
            background: #eab308;
            color: #ffffff;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8px;
        }

        /* Placeable Items list */
        .fieldsSectionTitle {
            font-size: 12.5px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin: 18px 0 10px 0;
        }

        .fieldTemplate {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            margin-bottom: 10px;
            cursor: pointer;
            user-select: none;
            transition: all 0.2s;
        }

        .fieldTemplate:hover {
            border-color: #ea4335;
            box-shadow: 0 4px 12px rgba(234, 67, 53, 0.06);
            transform: translateY(-1px);
        }

        .fieldTemplateIcon {
            width: 32px;
            height: 32px;
            background: #f1f5f9;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            font-size: 14px;
        }

        .fieldTemplate:hover .fieldTemplateIcon {
            background: #fce8e6;
            color: #ea4335;
        }

        .fieldTemplateLabel {
            font-weight: 700;
            font-size: 13.5px;
            color: #334155;
            flex-grow: 1;
        }

        .fieldDragHandle {
            color: #94a3b8;
            cursor: grab;
            font-size: 14px;
        }

        /* Workspace preview viewport */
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
            gap: 28px;
            align-items: center;
            position: relative;
            border: 1px dashed #cbd5e1;
            overflow-y: auto;
            scrollbar-width: thin;
            flex-grow: 1;
        }

        /* Rendered Page Wrapper */
        .pdfPageWrapper {
            position: relative;
            background: #ffffff;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            line-height: 0;
            width: 100%;
            max-width: 600px;
            flex-shrink: 0;
            user-select: none;
            margin-bottom: 12px;
        }

        .pdfPageCanvas {
            width: 100%;
            height: auto;
            display: block;
        }

        .pageOverlaysContainer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: auto;
        }

        /* Draggable Fields styling */
        .placedField {
            position: absolute;
            border: 1px dashed #2563eb;
            background: rgba(37, 99, 235, 0.04);
            cursor: move;
            display: flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
            user-select: none;
            padding: 4px;
            min-width: 40px;
            min-height: 20px;
        }

        .placedField:hover, .placedField.active {
            border-color: #ea4335;
            background: rgba(234, 67, 53, 0.06);
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .placedFieldContent {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            text-align: center;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
        }

        .placedFieldContent img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            pointer-events: none;
        }

        .placedFieldContent .typedSig {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            font-size: 24px;
            overflow: hidden;
            white-space: nowrap;
        }

        .placedFieldDelete {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 20px;
            height: 20px;
            background: #ea4335;
            color: #ffffff;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            z-index: 10;
        }

        .placedField:hover .placedFieldDelete, .placedField.active .placedFieldDelete {
            display: flex;
        }

        .placedFieldResize {
            position: absolute;
            right: -3px;
            bottom: -3px;
            width: 8px;
            height: 8px;
            background: #ea4335;
            border: 1px solid #ffffff;
            cursor: se-resize;
            z-index: 10;
            display: none;
        }

        .placedField:hover .placedFieldResize, .placedField.active .placedFieldResize {
            display: block;
        }

        .placedFieldHandle {
            position: absolute;
            left: 2px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 9px;
            color: #64748b;
            cursor: move;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .placedField:hover .placedFieldHandle {
            opacity: 0.6;
        }

        /* Action Buttons */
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

        /* Modal Overlay & Card */
        .modalOverlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 200;
            align-items: flex-start;
            justify-content: center;
            padding: 60px 20px 20px 20px;
            overflow-y: auto;
        }

        .modalCard {
            background: #ffffff;
            border-radius: 20px;
            width: 100%;
            max-width: 580px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: scaleIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        @keyframes scaleIn {
            0% { transform: scale(0.95); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }

        .modalHeader {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modalTitle {
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
        }

        .modalClose {
            border: 0;
            background: transparent;
            font-size: 20px;
            color: #94a3b8;
            cursor: pointer;
            transition: color 0.2s;
        }

        .modalClose:hover {
            color: #0f172a;
        }

        .modalBody {
            padding: 24px;
            flex-grow: 1;
        }

        .modalFooter {
            padding: 16px 24px;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 12px;
        }

        /* Modal tabs */
        .modalTabs {
            display: flex;
            background: #f1f5f9;
            padding: 4px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .modalTab {
            flex: 1;
            border: 0;
            background: transparent;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
        }

        .modalTab.active {
            background: #ffffff;
            color: #ea4335;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .modalTabContent {
            display: none;
        }

        .modalTabContent.active {
            display: block;
        }

        /* Canvas Drawing Pad */
        .drawingPadContainer {
            background: #fafafa;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            position: relative;
            overflow: hidden;
            height: 220px;
        }

        #sigCanvas {
            width: 100%;
            height: 100%;
            display: block;
            cursor: crosshair;
        }

        .canvasClearBtn {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(15, 23, 42, 0.8);
            color: #ffffff;
            border: 0;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .canvasClearBtn:hover {
            background: #ea4335;
        }

        /* Typed Signature styling selectors */
        .typedFontPreviewGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin-top: 14px;
        }

        .fontPreviewCard {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .fontPreviewCard:hover {
            border-color: #ea4335;
            background: rgba(234, 67, 53, 0.01);
        }

        .fontPreviewCard.active {
            border-color: #ea4335;
            background: rgba(234, 67, 53, 0.04);
        }

        .fontPreviewText {
            font-size: 26px;
            display: block;
    width: 100%;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1;
        }

        .fontPreviewCard.active .fontPreviewText {
            color: #ea4335;
        }

        /* Standard buttons */
        .modalBtn {
            border: 0;
            border-radius: 10px;
            padding: 10px 18px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .modalBtn-cancel {
            background: #e2e8f0;
            color: #475569;
        }

        .modalBtn-cancel:hover {
            background: #cbd5e1;
        }

        .modalBtn-save {
            background: #ea4335;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(234, 67, 53, 0.2);
        }

        .modalBtn-save:hover {
            background: #c5221f;
        }

        /* Progress Indicator */
        .progressOverlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(4px);
            z-index: 300;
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
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'Sign PDF' }}</h1>
        <p class="pdfSub">Sign PDF documents locally in your browser. Create visual signatures, add initials, name, date or stamps, and drag them exactly into position.</p>

        <div class="pdfCard">
            <div id="pdfAlert" class="pdfAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="pdfAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="pdfFileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-file-signature"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PDF file here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="pdfFileInput" accept=".pdf,application/pdf">
            </div>

            <!-- Workspace Panel -->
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
                    <!-- Left Sidebar -->
                    <div class="settingsSection">
                        <div class="settingsTitle">
                            <i class="fas fa-signature"></i>
                            Sign Configuration
                        </div>

                        <!-- Placeable Fields list -->
                        <div class="fieldsSectionTitle">Required Fields</div>
                        <div class="fieldTemplate" id="addSignatureBtn" style="padding-right: 6px;">
                            <div style="display:flex; align-items:center; flex-grow:1; gap:12px;" id="placeSignatureAction">
                                <div class="fieldTemplateIcon"><i class="fas fa-signature"></i></div>
                                <span class="fieldTemplateLabel" id="signatureBtnText">Add Signature</span>
                                <i class="fas fa-plus" style="color: #94a3b8; font-size: 13px; margin-right: 8px;"></i>
                            </div>
                            <button type="button" class="editSigBtn" id="editSignatureBtn" style="border:0; background:#f1f5f9; border-radius:6px; color:#475569; width:28px; height:28px; display:none; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s;" title="Edit Signature">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                        </div>

                        <div class="fieldsSectionTitle">Optional Fields</div>
                        <div class="fieldTemplate" id="addInitialsBtn" style="padding-right: 6px;">
                            <div style="display:flex; align-items:center; flex-grow:1; gap:12px;" id="placeInitialsAction">
                                <div class="fieldTemplateIcon"><i class="fas fa-pen-fancy"></i></div>
                                <span class="fieldTemplateLabel" id="initialsBtnText">Add Initials</span>
                                <i class="fas fa-plus" style="color: #94a3b8; font-size: 13px; margin-right: 8px;"></i>
                            </div>
                            <button type="button" class="editSigBtn" id="editInitialsBtn" style="border:0; background:#f1f5f9; border-radius:6px; color:#475569; width:28px; height:28px; display:none; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s;" title="Edit Initials">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                        </div>

                        <div class="fieldTemplate" id="addNameBtn">
                            <div class="fieldTemplateIcon"><i class="fas fa-user"></i></div>
                            <span class="fieldTemplateLabel">Add Name</span>
                            <i class="fas fa-plus fieldDragHandle"></i>
                        </div>

                        <div class="fieldTemplate" id="addDateBtn">
                            <div class="fieldTemplateIcon"><i class="fas fa-calendar-alt"></i></div>
                            <span class="fieldTemplateLabel">Add Date</span>
                            <i class="fas fa-plus fieldDragHandle"></i>
                        </div>

                        <div class="fieldTemplate" id="addTextBtn">
                            <div class="fieldTemplateIcon"><i class="fas fa-font"></i></div>
                            <span class="fieldTemplateLabel">Add Text</span>
                            <i class="fas fa-plus fieldDragHandle"></i>
                        </div>

                        <div class="fieldTemplate" id="addStampBtn" style="position: relative; overflow: hidden;">
                            <div class="fieldTemplateIcon"><i class="fas fa-stamp"></i></div>
                            <span class="fieldTemplateLabel">Add Company Stamp</span>
                            <i class="fas fa-plus fieldDragHandle"></i>
                            <input type="file" id="stampFileInput" accept="image/png, image/jpeg" style="position: absolute; top:0; left:0; width:100%; height:100%; opacity:0; cursor:pointer;">
                        </div>

                        <div class="actionSection">
                            <button type="button" class="convertBtn" id="convertBtn">
                                <i class="fas fa-file-signature"></i> Sign PDF
                            </button>
                        </div>
                    </div>

                    <!-- Right preview workspace -->
                    <div class="previewSection">
                        <div class="previewViewport" id="previewViewport">
                            <!-- Dynamically loaded canvases with overlays -->
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-check"></i>
                </div>
                <div class="successTitle">Signed PDF Ready!</div>
                <div class="successMeta" id="successMetaText">Your file has been signed successfully.</div>
                <div class="successActions">
                    <button type="button" class="downloadBtn" id="downloadBtn">
                        <i class="fas fa-download"></i> Download Signed PDF
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Sign Another Document
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Indicator Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Applying Signatures...</div>
            <div class="progressText" id="progressDetailText">Embedding layers. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <!-- Signature Creation Modal -->
    <div class="modalOverlay" id="signatureModal">
        <div class="modalCard">
            <div class="modalHeader">
                <div class="modalTitle" id="modalTitleText">Configure Signature</div>
                <button type="button" class="modalClose" id="modalCloseBtn">&times;</button>
            </div>
            <div class="modalBody">
                <div class="modalTabs">
                    <button type="button" class="modalTab active" id="tabTypeBtn">Type</button>
                    <button type="button" class="modalTab" id="tabDrawBtn">Draw</button>
                    <button type="button" class="modalTab" id="tabUploadBtn">Upload</button>
                </div>

                <!-- Type Tab Content -->
                <div class="modalTabContent active" id="tabTypeContent">
                    <div style="margin-bottom: 12px;">
                        <label style="display:block; font-weight:700; font-size:12.5px; color:#475569; margin-bottom:6px;">Type your name</label>
                        <input type="text" id="modalTypeNameInput" class="formControl" style="width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:10px 12px; font-size:14px; outline:none;" value="John Doe">
                    </div>
                    <div class="typedFontPreviewGrid">
                        <div class="fontPreviewCard active" data-font="Great Vibes">
                            <span class="fontPreviewText font-great-vibes" style="font-family: 'Great Vibes', cursive;">John Doe</span>
                        </div>
                        <div class="fontPreviewCard" data-font="Parisienne">
                            <span class="fontPreviewText font-parisienne" style="font-family: 'Parisienne', cursive;">John Doe</span>
                        </div>
                        <div class="fontPreviewCard" data-font="Caveat">
                            <span class="fontPreviewText font-caveat" style="font-family: 'Caveat', cursive;">John Doe</span>
                        </div>
                        <div class="fontPreviewCard" data-font="Alex Brush">
                            <span class="fontPreviewText font-alex-brush" style="font-family: 'Alex Brush', cursive;">John Doe</span>
                        </div>
                    </div>
                </div>

                <!-- Draw Tab Content -->
                <div class="modalTabContent" id="tabDrawContent">
                    <div style="margin-bottom:12px; font-size:12px; color:#64748b;">Draw your signature in the box below:</div>
                    <div class="drawingPadContainer">
                        <canvas id="sigCanvas"></canvas>
                        <button type="button" class="canvasClearBtn" id="canvasClearBtn">Clear</button>
                    </div>
                </div>

                <!-- Upload Tab Content -->
                <div class="modalTabContent" id="tabUploadContent">
                    <div style="margin-bottom:16px;">
                        <label style="display:block; font-weight:700; font-size:12.5px; color:#475569; margin-bottom:6px;">Upload signature image (PNG/JPG)</label>
                        <input type="file" id="modalSigFileInput" accept="image/png, image/jpeg" class="formControl">
                    </div>
                    <div id="uploadPreviewContainer" style="display:none; text-align:center; padding:16px; background:#fafafa; border:1px solid #e2e8f0; border-radius:10px;">
                        <img id="uploadPreviewImg" style="max-height:100px; max-width:100%; object-fit:contain;" src="">
                    </div>
                </div>
            </div>
            <div class="modalFooter">
                <button type="button" class="modalBtn modalBtn-cancel" id="modalCancelBtn">Cancel</button>
                <button type="button" class="modalBtn modalBtn-save" id="modalSaveBtn">Save Signature</button>
            </div>
        </div>
    </div>

    <!-- PDF.js and pdf-lib dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        let sourceFile = null;
        let sourcePdfBytes = null;
        let totalPages = 0;
        let signedBlob = null;
        let signedFileName = 'signed-document.pdf';

        // State for placed fields and signature configurations
        let signatureData = {
            defined: false,
            type: 'type', // type, draw, upload
            text: 'John Doe',
            font: 'Great Vibes',
            dataUrl: null
        };

        let initialsData = {
            defined: false,
            type: 'type',
            text: 'JD',
            font: 'Great Vibes',
            dataUrl: null
        };

        let activeSigTarget = 'signature'; // 'signature' or 'initials'
        let placedFields = []; // Array of placed field objects: { id, pageNum, type, value, leftPercent, topPercent, widthPercent, heightPercent }
        let nextFieldId = 1;
        let isEditingSignature = false;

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

        const changeFileBtn = document.getElementById('changeFileBtn');
        const convertBtn = document.getElementById('convertBtn');
        const successMetaText = document.getElementById('successMetaText');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');

        // Modals
        const signatureModal = document.getElementById('signatureModal');
        const modalTitleText = document.getElementById('modalTitleText');
        const modalCloseBtn = document.getElementById('modalCloseBtn');
        const modalCancelBtn = document.getElementById('modalCancelBtn');
        const modalSaveBtn = document.getElementById('modalSaveBtn');

        const tabTypeBtn = document.getElementById('tabTypeBtn');
        const tabDrawBtn = document.getElementById('tabDrawBtn');
        const tabUploadBtn = document.getElementById('tabUploadBtn');
        const tabTypeContent = document.getElementById('tabTypeContent');
        const tabDrawContent = document.getElementById('tabDrawContent');
        const tabUploadContent = document.getElementById('tabUploadContent');

        const modalTypeNameInput = document.getElementById('modalTypeNameInput');
        const modalSigFileInput = document.getElementById('modalSigFileInput');
        const uploadPreviewContainer = document.getElementById('uploadPreviewContainer');
        const uploadPreviewImg = document.getElementById('uploadPreviewImg');

        // Drawing Pad setup
        const sigCanvas = document.getElementById('sigCanvas');
        const sigCtx = sigCanvas.getContext('2d');
        let isDrawing = false;
        let lastX = 0;
        let lastY = 0;

        // Field placement actions
        const addSignatureBtn = document.getElementById('addSignatureBtn');
        const placeSignatureAction = document.getElementById('placeSignatureAction');
        const signatureBtnText = document.getElementById('signatureBtnText');
        const editSignatureBtn = document.getElementById('editSignatureBtn');
        const addInitialsBtn = document.getElementById('addInitialsBtn');
        const placeInitialsAction = document.getElementById('placeInitialsAction');
        const initialsBtnText = document.getElementById('initialsBtnText');
        const editInitialsBtn = document.getElementById('editInitialsBtn');
        const addNameBtn = document.getElementById('addNameBtn');
        const addDateBtn = document.getElementById('addDateBtn');
        const addTextBtn = document.getElementById('addTextBtn');
        const addStampBtn = document.getElementById('addStampBtn');
        const stampFileInput = document.getElementById('stampFileInput');

        // File Selection listeners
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
            signedBlob = null;
            placedFields = [];
            nextFieldId = 1;
            fileNameText.textContent = file.name;
            fileSizeText.textContent = formatBytes(file.size);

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
                    card.className = 'pdfPageWrapper';
                    card.id = `page-wrapper-${i}`;
                    card.innerHTML = `
                        <canvas class="pdfPageCanvas" id="page-canvas-${i}"></canvas>
                        <div class="pageOverlaysContainer" id="page-overlays-${i}" data-page-num="${i}"></div>
                    `;
                    previewViewport.appendChild(card);
                    await renderSinglePage(pdf, i);
                }

                showLoader(false);
                showPanel('options');
            } catch (e) {
                console.error('Error loading PDF:', e);
                showLoader(false);
                showAlert('Could not read this PDF. It may be password-protected or corrupted.');
            }
        }

        async function renderSinglePage(pdf, pageNum) {
            try {
                const page = await pdf.getPage(pageNum);
                const viewport = page.getViewport({ scale: 1.5 });
                const canvas = document.getElementById(`page-canvas-${pageNum}`);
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
                console.error(`Render error page ${pageNum}:`, err);
            }
        }

        function resizeDrawingCanvas() {
            const parent = sigCanvas.parentElement;
            if (parent && parent.clientWidth > 0 && parent.clientHeight > 0) {
                if (sigCanvas.width !== parent.clientWidth || sigCanvas.height !== parent.clientHeight) {
                    sigCanvas.width = parent.clientWidth;
                    sigCanvas.height = parent.clientHeight;
                }
                sigCtx.lineCap = 'round';
                sigCtx.lineJoin = 'round';
                sigCtx.lineWidth = 3;
                sigCtx.strokeStyle = '#0f172a';
            }
        }

        // Modals management
        function openSigModal(target, isEdit = false) {
            activeSigTarget = target;
            isEditingSignature = isEdit;
            modalTitleText.textContent = target === 'signature' ? 'Configure Signature' : 'Configure Initials';

            const activeData = target === 'signature' ? signatureData : initialsData;
            modalTypeNameInput.value = activeData.text;

            // Load saved settings
            switchTab(activeData.type);
            updateFontPreviews(activeData.text);

            if (activeData.type === 'type') {
                const matchedCard = document.querySelector(`.fontPreviewCard[data-font="${activeData.font}"]`);
                if (matchedCard) selectFontCard(matchedCard);
            } else if (activeData.type === 'draw') {
                setTimeout(() => {
                    resizeDrawingCanvas();
                    if (activeData.defined && activeData.dataUrl) {
                        const img = new Image();
                        img.onload = () => {
                            sigCtx.clearRect(0, 0, sigCanvas.width, sigCanvas.height);
                            sigCtx.drawImage(img, 0, 0);
                        };
                        img.src = activeData.dataUrl;
                    } else {
                        clearCanvas();
                    }
                }, 120);
            } else if (activeData.type === 'upload') {
                if (activeData.defined && activeData.dataUrl) {
                    uploadPreviewImg.src = activeData.dataUrl;
                    uploadPreviewContainer.style.display = 'block';
                } else {
                    uploadPreviewImg.src = '';
                    uploadPreviewContainer.style.display = 'none';
                    modalSigFileInput.value = '';
                }
            }

            signatureModal.style.display = 'flex';
        }

        modalCloseBtn.onclick = () => { signatureModal.style.display = 'none'; };
        modalCancelBtn.onclick = () => { signatureModal.style.display = 'none'; };

        function switchTab(tabName) {
            [tabTypeBtn, tabDrawBtn, tabUploadBtn].forEach(btn => btn.classList.remove('active'));
            [tabTypeContent, tabDrawContent, tabUploadContent].forEach(c => c.classList.remove('active'));

            if (tabName === 'type') {
                tabTypeBtn.classList.add('active');
                tabTypeContent.classList.add('active');
            } else if (tabName === 'draw') {
                tabDrawBtn.classList.add('active');
                tabDrawContent.classList.add('active');
                setTimeout(resizeDrawingCanvas, 100);
            } else {
                tabUploadBtn.classList.add('active');
                tabUploadContent.classList.add('active');
            }
        }

        tabTypeBtn.onclick = () => switchTab('type');
        tabDrawBtn.onclick = () => switchTab('draw');
        tabUploadBtn.onclick = () => switchTab('upload');

        modalTypeNameInput.oninput = (e) => {
            updateFontPreviews(e.target.value);
        };

        function updateFontPreviews(val) {
            const safeVal = val.trim() || 'Signature';
            document.querySelectorAll('.fontPreviewCard').forEach(card => {
                card.querySelector('.fontPreviewText').textContent = safeVal;
            });
        }

        function selectFontCard(card) {
            document.querySelectorAll('.fontPreviewCard').forEach(c => c.classList.remove('active'));
            card.classList.add('active');
        }

        document.querySelectorAll('.fontPreviewCard').forEach(card => {
            card.onclick = () => selectFontCard(card);
        });

        // Drawing Pad Logic
        sigCanvas.addEventListener('mousedown', startSigDrawing);
        sigCanvas.addEventListener('mousemove', drawSig);
        sigCanvas.addEventListener('mouseup', stopSigDrawing);
        sigCanvas.addEventListener('mouseout', stopSigDrawing);

        sigCanvas.addEventListener('touchstart', (e) => {
            const touch = e.touches[0];
            const rect = sigCanvas.getBoundingClientRect();
            startSigDrawing({
                clientX: touch.clientX,
                clientY: touch.clientY,
                preventDefault: () => e.preventDefault()
            });
        });

        sigCanvas.addEventListener('touchmove', (e) => {
            const touch = e.touches[0];
            drawSig({
                clientX: touch.clientX,
                clientY: touch.clientY,
                preventDefault: () => e.preventDefault()
            });
        });

        sigCanvas.addEventListener('touchend', stopSigDrawing);

        function startSigDrawing(e) {
            if (e.preventDefault) e.preventDefault();
            isDrawing = true;
            const rect = sigCanvas.getBoundingClientRect();
            lastX = e.clientX - rect.left;
            lastY = e.clientY - rect.top;
        }

        function drawSig(e) {
            if (!isDrawing) return;
            if (e.preventDefault) e.preventDefault();
            const rect = sigCanvas.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            sigCtx.beginPath();
            sigCtx.moveTo(lastX, lastY);
            sigCtx.lineTo(x, y);
            sigCtx.stroke();

            lastX = x;
            lastY = y;
        }

        function stopSigDrawing() {
            isDrawing = false;
        }

        function clearCanvas() {
            sigCtx.clearRect(0, 0, sigCanvas.width, sigCanvas.height);
        }

        document.getElementById('canvasClearBtn').onclick = clearCanvas;

        // File Uploader Logic inside Modal
        modalSigFileInput.onchange = (e) => {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                const reader = new FileReader();
                reader.onload = (evt) => {
                    uploadPreviewImg.src = evt.target.result;
                    uploadPreviewContainer.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        };

        // Modal Save button
        modalSaveBtn.onclick = async () => {
            const activeTab = document.querySelector('.modalTab.active').id;
            let type = 'type';
            let dataUrl = null;
            let textVal = '';
            let fontName = '';

            if (activeTab === 'tabTypeBtn') {
                type = 'type';
                textVal = modalTypeNameInput.value.trim() || 'John Doe';
                const activeCard = document.querySelector('.fontPreviewCard.active');
                fontName = activeCard ? activeCard.dataset.font : 'Great Vibes';

                // Generate cursive image using offscreen canvas to keep it identical
                dataUrl = generateCursiveDataUrl(textVal, fontName);
            } else if (activeTab === 'tabDrawBtn') {
                type = 'draw';
                // Check if canvas has drawing (non-blank check)
                if (isCanvasBlank(sigCanvas)) {
                    alert('Please draw a signature first.');
                    return;
                }
                dataUrl = sigCanvas.toDataURL('image/png');
                textVal = 'Signature';
            } else {
                type = 'upload';
                if (!uploadPreviewImg.src) {
                    alert('Please upload an image file first.');
                    return;
                }
                dataUrl = uploadPreviewImg.src;
                textVal = 'Stamp';
            }

            const targetData = activeSigTarget === 'signature' ? signatureData : initialsData;
            targetData.defined = true;
            targetData.type = type;
            targetData.text = textVal;
            targetData.font = fontName;
            targetData.dataUrl = dataUrl;

            // Sync visual buttons and show edit buttons
            if (activeSigTarget === 'signature') {
                signatureBtnText.textContent = `Place Signature (${textVal})`;
                addSignatureBtn.style.borderColor = '#ea4335';
                addSignatureBtn.style.background = 'rgba(234, 67, 53, 0.04)';
                document.getElementById('editSignatureBtn').style.display = 'flex';
            } else {
                initialsBtnText.textContent = `Place Initials (${textVal})`;
                addInitialsBtn.style.borderColor = '#ea4335';
                addInitialsBtn.style.background = 'rgba(234, 67, 53, 0.04)';
                document.getElementById('editInitialsBtn').style.display = 'flex';
            }

            // Update all placed fields of this type with the new signature/initials image
            placedFields.forEach(f => {
                if (f.type === activeSigTarget) {
                    f.value = dataUrl;
                    const img = document.querySelector(`#placed-field-${f.id} img`);
                    if (img) img.src = dataUrl;
                }
            });

            signatureModal.style.display = 'none';

            // Auto spawn placed item on current page ONLY if placing new, not editing
            if (!isEditingSignature) {
                spawnField(activeSigTarget, dataUrl || textVal);
            }
            isEditingSignature = false;
        };

        function isCanvasBlank(canvas) {
            const blank = document.createElement('canvas');
            blank.width = canvas.width;
            blank.height = canvas.height;
            return canvas.toDataURL() === blank.toDataURL();
        }

        function generateCursiveDataUrl(txt, font) {
            const offCanvas = document.createElement('canvas');
            offCanvas.width = 500;
            offCanvas.height = 150;
            const ctx = offCanvas.getContext('2d');
            ctx.clearRect(0, 0, 500, 150);

            let cssFont = `'Great Vibes', cursive`;
            if (font === 'Parisienne') cssFont = `'Parisienne', cursive`;
            else if (font === 'Caveat') cssFont = `'Caveat', cursive`;
            else if (font === 'Alex Brush') cssFont = `'Alex Brush', cursive`;

            ctx.font = `64px ${cssFont}`;
            ctx.fillStyle = '#0f172a';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(txt, 250, 75);
            return offCanvas.toDataURL('image/png');
        }

        // Spawning / Placing Draggable Fields
        placeSignatureAction.onclick = (e) => {
            e.stopPropagation();
            if (!signatureData.defined) {
                openSigModal('signature');
            } else {
                spawnField('signature', signatureData.dataUrl);
            }
        };

        editSignatureBtn.onclick = (e) => {
            e.stopPropagation();
            openSigModal('signature', true);
        };

        placeInitialsAction.onclick = (e) => {
            e.stopPropagation();
            if (!initialsData.defined) {
                openSigModal('initials');
            } else {
                spawnField('initials', initialsData.dataUrl);
            }
        };

        editInitialsBtn.onclick = (e) => {
            e.stopPropagation();
            openSigModal('initials', true);
        };

        addNameBtn.onclick = () => {
            const name = prompt("Enter Name:", "John Doe");
            if (name) spawnField('name', name);
        };

        addDateBtn.onclick = () => {
            const today = new Date().toLocaleDateString(undefined, { year: 'numeric', month: '2-digit', day: '2-digit' });
            spawnField('date', today);
        };

        addTextBtn.onclick = () => {
            const txt = prompt("Enter Custom Text:", "Type text here");
            if (txt) spawnField('text', txt);
        };

        // File Stamp upload
        stampFileInput.onchange = (e) => {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                const reader = new FileReader();
                reader.onload = (evt) => {
                    spawnField('stamp', evt.target.result);
                };
                reader.readAsDataURL(file);
            }
            stampFileInput.value = '';
        };

        // Get currently visible page index in viewport
        function getActivePageNum() {
            const wrappers = document.querySelectorAll('.pdfPageWrapper');
            const viewport = document.getElementById('previewViewport');
            const viewportTop = viewport.scrollTop;
            let activePage = 1;

            for (const wrapper of wrappers) {
                const id = parseInt(wrapper.id.replace('page-wrapper-', ''));
                if (wrapper.offsetTop - viewport.offsetTop <= viewportTop + 100) {
                    activePage = id;
                }
            }
            return activePage;
        }

        function spawnField(type, val) {
            const pageNum = getActivePageNum();
            const container = document.getElementById(`page-overlays-${pageNum}`);
            if (!container) return;

            const fieldId = nextFieldId++;

            // Create placed element
            const el = document.createElement('div');
            el.className = 'placedField';
            el.id = `placed-field-${fieldId}`;
            el.style.left = '35%';
            el.style.top = '40%';
            
            // Standard widths/heights
            let wPercent = 25;
            let hPercent = 8;
            if (type === 'stamp' || type === 'signature') {
                wPercent = 35;
                hPercent = 12;
            } else if (type === 'initials') {
                wPercent = 18;
                hPercent = 8;
            }

            el.style.width = wPercent + '%';
            el.style.height = hPercent + '%';

            let innerHtml = '';
            if (type === 'signature' || type === 'initials' || type === 'stamp') {
                innerHtml = `<div class="placedFieldContent"><img src="${val}" alt="${type}"></div>`;
            } else {
                innerHtml = `<div class="placedFieldContent"><span>${val}</span></div>`;
            }

            el.innerHTML = `
                <div class="placedFieldHandle"><i class="fas fa-ellipsis-v"></i></div>
                ${innerHtml}
                <div class="placedFieldDelete" title="Delete"><i class="fas fa-times"></i></div>
                <div class="placedFieldResize"></div>
            `;

            container.appendChild(el);

            // Register placed item state
            const fieldState = {
                id: fieldId,
                pageNum: pageNum,
                type: type,
                value: val,
                leftPercent: 35,
                topPercent: 40,
                widthPercent: wPercent,
                heightPercent: hPercent
            };
            placedFields.push(fieldState);

            // Setup Draggable & Resizable handlers
            makeFieldDraggable(el, fieldState);

            // Delete listener
            el.querySelector('.placedFieldDelete').onclick = (e) => {
                e.stopPropagation();
                el.remove();
                placedFields = placedFields.filter(f => f.id !== fieldId);
            };

            // Double click to edit content for plain text fields
            if (type === 'name' || type === 'text') {
                el.ondblclick = () => {
                    const newVal = prompt("Edit text content:", fieldState.value);
                    if (newVal) {
                        fieldState.value = newVal;
                        el.querySelector('.placedFieldContent span').textContent = newVal;
                    }
                };
            }
        }

        // Drag and resize algorithm using vanilla JS and percentages
        function makeFieldDraggable(el, state) {
            const resizeHandle = el.querySelector('.placedFieldResize');

            // Drag mouse listeners
            el.addEventListener('mousedown', startDragging);
            // Resize mouse listeners
            resizeHandle.addEventListener('mousedown', startResizing);

            // Touch support
            el.addEventListener('touchstart', (e) => {
                if (e.target === resizeHandle || e.target.closest('.placedFieldDelete')) return;
                const touch = e.touches[0];
                startDragging({ clientX: touch.clientX, clientY: touch.clientY, preventDefault: () => {} });
            });

            resizeHandle.addEventListener('touchstart', (e) => {
                e.stopPropagation();
                const touch = e.touches[0];
                startResizing({ clientX: touch.clientX, clientY: touch.clientY, stopPropagation: () => {} });
            });

            function startDragging(e) {
                if (e.target.closest('.placedFieldDelete') || e.target === resizeHandle) return;
                
                // Set active class
                document.querySelectorAll('.placedField').forEach(f => f.classList.remove('active'));
                el.classList.add('active');

                const parent = el.parentElement;
                const rect = el.getBoundingClientRect();
                const parentRect = parent.getBoundingClientRect();

                let offsetX = e.clientX - rect.left;
                let offsetY = e.clientY - rect.top;

                function dragMove(evt) {
                    let newX = evt.clientX - parentRect.left - offsetX;
                    let newY = evt.clientY - parentRect.top - offsetY;

                    // Clamping inside parent canvas boundaries
                    newX = Math.max(0, Math.min(parentRect.width - rect.width, newX));
                    newY = Math.max(0, Math.min(parentRect.height - rect.height, newY));

                    // Store percentages
                    state.leftPercent = (newX / parentRect.width) * 100;
                    state.topPercent = (newY / parentRect.height) * 100;

                    el.style.left = state.leftPercent + '%';
                    el.style.top = state.topPercent + '%';
                }

                function dragEnd() {
                    window.removeEventListener('mousemove', dragMove);
                    window.removeEventListener('mouseup', dragEnd);
                    window.removeEventListener('touchmove', touchDragMove);
                    window.removeEventListener('touchend', dragEnd);
                }

                function touchDragMove(evt) {
                    const touch = evt.touches[0];
                    dragMove({ clientX: touch.clientX, clientY: touch.clientY });
                }

                window.addEventListener('mousemove', dragMove);
                window.addEventListener('mouseup', dragEnd);
                window.addEventListener('touchmove', touchDragMove, { passive: false });
                window.addEventListener('touchend', dragEnd);
            }

            function startResizing(e) {
                e.stopPropagation();
                
                const parent = el.parentElement;
                const rect = el.getBoundingClientRect();
                const parentRect = parent.getBoundingClientRect();

                function resizeMove(evt) {
                    let newWidth = evt.clientX - rect.left;
                    let newHeight = evt.clientY - rect.top;

                    // Standard minimum constraints
                    newWidth = Math.max(40, Math.min(parentRect.width - el.offsetLeft, newWidth));
                    newHeight = Math.max(20, Math.min(parentRect.height - el.offsetTop, newHeight));

                    state.widthPercent = (newWidth / parentRect.width) * 100;
                    state.heightPercent = (newHeight / parentRect.height) * 100;

                    el.style.width = state.widthPercent + '%';
                    el.style.height = state.heightPercent + '%';
                }

                function resizeEnd() {
                    window.removeEventListener('mousemove', resizeMove);
                    window.removeEventListener('mouseup', resizeEnd);
                    window.removeEventListener('touchmove', touchResizeMove);
                    window.removeEventListener('touchend', resizeEnd);
                }

                function touchResizeMove(evt) {
                    const touch = evt.touches[0];
                    resizeMove({ clientX: touch.clientX, clientY: touch.clientY });
                }

                window.addEventListener('mousemove', resizeMove);
                window.addEventListener('mouseup', resizeEnd);
                window.addEventListener('touchmove', touchResizeMove, { passive: false });
                window.addEventListener('touchend', resizeEnd);
            }
        }

        // Apply Signatures and compile using pdf-lib
        async function applySignaturesToPdf() {
            if (!sourcePdfBytes || !sourceFile) return;

            if (placedFields.length === 0) {
                showAlert("Please place at least one signature, initial, or text block onto document first.");
                return;
            }

            showAlert('');
            showLoader(true, 'Signing PDF...', 'Embedding signatures layers.', 10);

            try {
                const { PDFDocument, rgb, StandardFonts } = PDFLib;
                const pdfDoc = await PDFDocument.load(sourcePdfBytes.slice(0));
                const pages = pdfDoc.getPages();

                // Sort fields by page and render
                for (let i = 0; i < placedFields.length; i++) {
                    const field = placedFields[i];
                    const progress = Math.round((i / placedFields.length) * 70) + 15;
                    updateLoader('Signing PDF...', `Embedding field ${i + 1} of ${placedFields.length}...`, progress);

                    const page = pages[field.pageNum - 1];
                    const { width, height } = page.getSize();

                    // Convert percentage coordinates back to PDF points
                    const targetWidth = (field.widthPercent / 100) * width;
                    const targetHeight = (field.heightPercent / 100) * height;
                    const targetX = (field.leftPercent / 100) * width;
                    // Y coordinate starts at bottom left in PDF-lib
                    const targetY = height - ((field.topPercent / 100) * height) - targetHeight;

                    if (field.type === 'signature' || field.type === 'initials' || field.type === 'stamp') {
                        // Embed Image
                        const imgBytes = await fetch(field.value).then(res => res.arrayBuffer());
                        
                        let embeddedImage;
                        if (field.value.startsWith('data:image/jpeg') || field.value.startsWith('data:image/jpg')) {
                            embeddedImage = await pdfDoc.embedJpg(imgBytes);
                        } else {
                            // Cursive generated is always PNG, drawn is PNG, stamp can be PNG
                            embeddedImage = await pdfDoc.embedPng(imgBytes);
                        }

                        page.drawImage(embeddedImage, {
                            x: targetX,
                            y: targetY,
                            width: targetWidth,
                            height: targetHeight
                        });
                    } else {
                        // Draw standard vector text
                        const font = await pdfDoc.embedFont(StandardFonts.HelveticaBold);
                        const text = field.value;

                        // Auto size based on box height (approximate font size)
                        const fontSize = Math.max(8, Math.min(24, Math.round(targetHeight * 0.6)));

                        const textWidth = font.widthOfTextAtSize(text, fontSize);
                        const textHeight = font.heightAtSize(fontSize);

                        // Center the text vertically inside the box container
                        const textX = targetX + (targetWidth / 2) - (textWidth / 2);
                        const textY = targetY + (targetHeight / 2) - (textHeight / 2);

                        page.drawText(text, {
                            x: textX >= targetX ? textX : targetX + 4,
                            y: textY,
                            size: fontSize,
                            font: font,
                            color: rgb(15 / 255, 23 / 255, 42 / 255) // Slate 900 color
                        });
                    }
                }

                updateLoader('Packaging signed PDF...', 'Generating file bytes.', 90);
                const pdfBytes = await pdfDoc.save();
                signedBlob = new Blob([pdfBytes], { type: 'application/pdf' });
                signedFileName = sourceFile.name.replace(/\.pdf$/i, '') + '-signed.pdf';

                showLoader(false);
                successMetaText.textContent = `Applied ${placedFields.length} signature fields.`;
                showPanel('success');
            } catch (e) {
                console.error("PDF Sign error:", e);
                showLoader(false);
                showAlert("An error occurred during signing: " + e.message);
            }
        }

        function downloadSignedPdf() {
            if (!signedBlob) return;
            const url = URL.createObjectURL(signedBlob);
            const a = document.createElement('a');
            a.href = url;
            a.download = signedFileName;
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
            signedBlob = null;
            placedFields = [];
            
            // Reset modal states
            signatureData.defined = false;
            signatureBtnText.textContent = "Add Signature";
            addSignatureBtn.style.borderColor = '#cbd5e1';
            addSignatureBtn.style.background = '#ffffff';
            editSignatureBtn.style.display = 'none';

            initialsData.defined = false;
            initialsBtnText.textContent = "Add Initials";
            addInitialsBtn.style.borderColor = '#cbd5e1';
            addInitialsBtn.style.background = '#ffffff';
            editInitialsBtn.style.display = 'none';

            document.getElementById('previewViewport').innerHTML = '';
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

        changeFileBtn.onclick = resetTool;
        resetBtn.onclick = resetTool;
        convertBtn.onclick = applySignaturesToPdf;
        downloadBtn.onclick = downloadSignedPdf;
    </script>
@endsection
