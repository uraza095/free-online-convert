@extends('layouts.app', ['title' => ($tool['label'] ?? 'Base64 to PNG Converter') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .toolWrap {
            max-width: 900px;
            margin: 0 auto;
        }

        .toolHeader {
            text-align: center;
            margin-bottom: 32px;
        }

        .toolTitle {
            font-family: 'Outfit', sans-serif;
            font-size: 38px;
            font-weight: 800;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0 0 12px 0;
        }

        .toolSub {
            font-size: 15px;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .toolCard {
            background: var(--card-bg);
            border: 1px solid rgba(16, 185, 129, 0.15);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.04);
            transition: all 0.3s ease;
        }

        /* Alert */
        .toolAlert {
            display: none;
            align-items: center;
            gap: 12px;
            background: #fef2f2;
            border: 1px solid #fee2e2;
            border-radius: 12px;
            padding: 14px 18px;
            color: #991b1b;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .toolAlert i {
            font-size: 16px;
        }

        .inputSection {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 24px;
        }

        .inputLabel {
            font-weight: 700;
            font-size: 15px;
            color: #334155;
        }

        .base64Input {
            width: 100%;
            height: 180px;
            border: 2px solid #cbd5e1;
            border-radius: 16px;
            padding: 16px;
            font-family: 'Courier New', Courier, monospace;
            font-size: 13px;
            background: #fafafa;
            color: #334155;
            resize: none;
            outline: none;
            transition: all 0.25s ease;
        }

        .base64Input:focus {
            border-color: #10b981;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }

        /* Output & Preview Workspace */
        .previewContainer {
            display: none;
            animation: fadeIn 0.4s ease-out;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
        }

        .fileInfoBar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .fileInfoBadge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 13px;
            color: #475569;
            font-weight: 600;
        }

        .fileInfoBadge i {
            color: #10b981;
        }

        .workspaceGrid {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 24px;
        }

        .previewFrameWrapper {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 250px;
            position: relative;
        }

        .previewFrame {
            max-width: 100%;
            max-height: 350px;
            border-radius: 8px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20"><rect width="10" height="10" fill="%23f1f5f9"/><rect x="10" y="10" width="10" height="10" fill="%23f1f5f9"/></svg>');
            background-color: #ffffff;
            padding: 4px;
        }

        .sideActions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            justify-content: center;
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
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .resetBtn:hover {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        /* Action buttons below input */
        .mainActionSection {
            display: flex;
            gap: 12px;
        }

        .decodeBtn {
            border: 0;
            border-radius: 12px;
            padding: 12px 28px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.2);
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .decodeBtn:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(16, 185, 129, 0.3);
        }

        .clearInputBtn {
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

        .clearInputBtn:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 768px) {
            .workspaceGrid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="toolWrap">
        <h1 class="toolTitle">{{ $tool['label'] ?? 'Base64 to PNG' }}</h1>
        <p class="toolSub">Decode Base64 data URLs or raw strings back into downloadable PNG images locally. Fast, secure, and private.</p>

        <div class="toolCard">
            <div id="toolAlert" class="toolAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="toolAlertMsg"></span>
            </div>

            <!-- Input Area -->
            <div class="inputSection">
                <label class="inputLabel" for="base64Input">Paste Base64 Image Code</label>
                <textarea id="base64Input" class="base64Input" placeholder="Paste data:image/png;base64,... or raw Base64 string here..."></textarea>
            </div>

            <div class="mainActionSection">
                <button type="button" class="decodeBtn" id="decodeBtn">
                    <i class="fas fa-magic"></i> Decode to PNG
                </button>
                <button type="button" class="clearInputBtn" id="clearInputBtn">Clear</button>
            </div>

            <!-- Preview / Download Section -->
            <div id="previewPanel" class="previewContainer">
                <div class="fileInfoBar">
                    <div class="fileInfoBadge">
                        <i class="fas fa-file-image"></i>
                        <span id="fileTypeBadge">PNG Image</span>
                    </div>
                    <div class="fileInfoBadge">
                        <i class="fas fa-weight-hanging"></i>
                        <span id="fileSizeBadge">0 KB</span>
                    </div>
                    <div class="fileInfoBadge">
                        <i class="fas fa-expand"></i>
                        <span id="dimensionsBadge">0 x 0 px</span>
                    </div>
                </div>

                <div class="workspaceGrid">
                    <div class="previewFrameWrapper">
                        <img id="decodedPreview" class="previewFrame" src="" alt="Decoded PNG Preview">
                    </div>

                    <div class="sideActions">
                        <button type="button" class="downloadBtn" id="downloadBtn">
                            <i class="fas fa-download"></i> Download PNG
                        </button>
                        <button type="button" class="resetBtn" id="resetBtn">
                            <i class="fas fa-redo"></i> Reset Tool
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // State
        let decodedBlob = null;
        let originalFormat = 'png';

        // Elements
        const base64Input = document.getElementById('base64Input');
        const decodeBtn = document.getElementById('decodeBtn');
        const clearInputBtn = document.getElementById('clearInputBtn');
        const previewPanel = document.getElementById('previewPanel');
        const decodedPreview = document.getElementById('decodedPreview');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');
        
        const toolAlert = document.getElementById('toolAlert');
        const toolAlertMsg = document.getElementById('toolAlertMsg');
        
        const fileTypeBadge = document.getElementById('fileTypeBadge');
        const fileSizeBadge = document.getElementById('fileSizeBadge');
        const dimensionsBadge = document.getElementById('dimensionsBadge');

        // Event listeners
        decodeBtn.addEventListener('click', decodeBase64);
        clearInputBtn.addEventListener('click', () => {
            base64Input.value = '';
            hidePreview();
        });
        resetBtn.addEventListener('click', resetTool);
        downloadBtn.addEventListener('click', downloadDecodedImage);

        function decodeBase64() {
            showAlert('');
            let inputString = base64Input.value.trim();

            if (!inputString) {
                showAlert('Please paste a Base64 string first.');
                return;
            }

            // Remove whitespace or linebreaks
            inputString = inputString.replace(/\s/g, '');

            let mimeType = 'image/png';
            let base64Data = inputString;

            // Check if it's a Data URI format
            if (inputString.startsWith('data:')) {
                const match = inputString.match(/^data:([^;]+);base64,(.+)$/);
                if (match) {
                    mimeType = match[1];
                    base64Data = match[2];
                } else {
                    showAlert('Invalid Data URI format.');
                    return;
                }
            } else {
                // If it is raw base64, assume PNG
                mimeType = 'image/png';
            }

            try {
                // Convert Base64 to Raw Binary
                const binaryString = atob(base64Data);
                const len = binaryString.length;
                const bytes = new Uint8Array(len);
                for (let i = 0; i < len; i++) {
                    bytes[i] = binaryString.charCodeAt(i);
                }

                decodedBlob = new Blob([bytes], { type: mimeType });
                originalFormat = mimeType.split('/')[1] || 'png';
                
                const blobUrl = URL.createObjectURL(decodedBlob);

                // Set image src for preview and loading metrics
                decodedPreview.onload = function() {
                    dimensionsBadge.textContent = `${decodedPreview.naturalWidth} x ${decodedPreview.naturalHeight} px`;
                    fileTypeBadge.textContent = originalFormat.toUpperCase() + ' Image';
                    fileSizeBadge.textContent = formatBytes(decodedBlob.size);
                    
                    previewPanel.style.display = 'block';
                    decodedPreview.scrollIntoView({ behavior: 'smooth' });
                };
                decodedPreview.onerror = function() {
                    showAlert('The Base64 string could not be loaded as a valid image.');
                    hidePreview();
                };
                decodedPreview.src = blobUrl;

            } catch (e) {
                console.error(e);
                showAlert('Failed to decode Base64. Please check if the code is valid.');
                hidePreview();
            }
        }

        function downloadDecodedImage() {
            if (!decodedBlob) return;

            const url = URL.createObjectURL(decodedBlob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `decoded-image.${originalFormat}`;
            document.body.appendChild(a);
            a.click();
            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        }

        function resetTool() {
            base64Input.value = '';
            hidePreview();
        }

        function hidePreview() {
            previewPanel.style.display = 'none';
            decodedPreview.src = '';
            decodedBlob = null;
        }

        function showAlert(msg) {
            if (msg) {
                toolAlertMsg.textContent = msg;
                toolAlert.style.display = 'flex';
            } else {
                toolAlert.style.display = 'none';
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
    </script>
@endsection
