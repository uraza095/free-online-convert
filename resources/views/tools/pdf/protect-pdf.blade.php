@extends('layouts.app', ['title' => ($tool['label'] ?? 'Protect PDF') . ' - Free Online Tool', 'platforms' => $platforms])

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
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #db2777 100%);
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
            background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
            transition: all 0.3s ease;
        }

        .dropzone:hover .uploadIcon {
            transform: translateY(-4px);
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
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

        /* Options Panel */
        .optionsContainer {
            display: none;
            margin-top: 24px;
        }

        .fileInfoBar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 24px;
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

        /* Form Configuration */
        .settingsGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }

        .formGroup {
            display: flex;
            flex-direction: column;
            gap: 8px;
            position: relative;
        }

        .formLabel {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
        }

        .inputWrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .inputIcon {
            position: absolute;
            left: 14px;
            color: #64748b;
            font-size: 15px;
        }

        .formInput {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 42px;
            font-size: 15px;
            color: #0f172a;
            outline: none;
            transition: all 0.2s ease;
            background: #ffffff;
        }

        .formInput:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .togglePassword {
            position: absolute;
            right: 14px;
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
            border-radius: 4px;
        }

        .togglePassword:hover {
            color: #0f172a;
        }

        /* Password Strength Indicator */
        .strengthMeter {
            height: 4px;
            width: 100%;
            background: #e2e8f0;
            border-radius: 2px;
            overflow: hidden;
            margin-top: 4px;
        }

        .strengthBar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            background: #ef4444;
        }

        .strengthText {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
            display: inline-block;
        }

        /* Advanced Settings Accordion */
        .advancedSettings {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 24px;
        }

        .advancedHeader {
            background: #f8fafc;
            padding: 14px 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
            user-select: none;
        }

        .advancedHeader:hover {
            background: #f1f5f9;
        }

        .advancedContent {
            display: none;
            padding: 18px;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            flex-direction: column;
            gap: 12px;
        }

        .permCheckbox {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            cursor: pointer;
        }

        .permCheckbox input {
            margin-top: 4px;
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .permLabel {
            font-size: 13.5px;
            font-weight: 600;
            color: #334155;
        }

        .permDesc {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }

        /* Action Button */
        .actionSection {
            margin-top: 26px;
        }

        .protectBtn {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 16px 20px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(79, 70, 229, 0.25);
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .protectBtn:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.35);
        }

        .protectBtn:active:not(:disabled) {
            transform: translateY(0);
        }

        .protectBtn:disabled {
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
            background: linear-gradient(90deg, #4f46e5, #7c3aed);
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
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .successMeta {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 24px;
        }

        .statsGrid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin: 0 auto 28px auto;
            max-width: 480px;
        }

        .statCard {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px;
            text-align: center;
        }

        .statLabel {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }

        .statValue {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .successActions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
            justify-content: center;
            max-width: 320px;
            margin: 0 auto;
        }

        .downloadBtn {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 14px 20px;
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.2);
            font-size: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .downloadBtn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(22, 163, 74, 0.3);
        }

        .resetBtn {
            border: 0;
            background: none;
            color: #64748b;
            font-weight: 600;
            font-size: 13.5px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .resetBtn:hover {
            color: #0f172a;
            text-decoration: underline;
        }

        @media (max-width: 640px) {
            .fileInfoBar {
                flex-direction: column;
                align-items: flex-start;
            }

            .changeFileBtn {
                margin-left: 0;
            }

            .statsGrid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="pdfWrap">
        <h1 class="pdfTitle">{{ $tool['label'] ?? 'Protect PDF' }}</h1>
        <p class="pdfSub">Encrypt and password protect your PDF files. Secure sensitive data locally in your browser.</p>

        <div class="pdfCard">
            <div id="pdfAlert" class="pdfAlert">
                <i class="fas fa-exclamation-circle"></i>
                <span id="pdfAlertMsg"></span>
            </div>

            <!-- Upload Panel -->
            <div id="uploadPanel">
                <label for="pdfFileInput" class="dropzone" id="dropzone">
                    <div class="uploadIcon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="uploadTitle">Drag & drop your PDF file here</div>
                    <div class="uploadLimit">or click to browse from your device</div>
                </label>
                <input type="file" id="pdfFileInput" accept=".pdf">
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
                        <i class="fas fa-file-invoice"></i>
                        <span id="pageCountText">0 pages</span>
                    </div>
                    <button type="button" class="changeFileBtn" id="changeFileBtn">
                        <i class="fas fa-arrow-left"></i> Change file
                    </button>
                </div>

                <div class="settingsGrid">
                    <div class="formGroup">
                        <label class="formLabel" for="passwordInput">Choose Access Password</label>
                        <div class="inputWrap">
                            <i class="fas fa-key inputIcon"></i>
                            <input type="password" id="passwordInput" class="formInput" placeholder="Enter a secure password..." required autocomplete="new-password">
                            <button type="button" class="togglePassword" id="togglePasswordBtn" title="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="strengthMeter">
                            <div id="strengthBar" class="strengthBar"></div>
                        </div>
                        <span id="strengthText" class="strengthText">Password Strength: Too Short</span>
                    </div>

                    <div class="formGroup">
                        <label class="formLabel" for="confirmPasswordInput">Confirm Access Password</label>
                        <div class="inputWrap">
                            <i class="fas fa-lock-open inputIcon"></i>
                            <input type="password" id="confirmPasswordInput" class="formInput" placeholder="Repeat the password..." required autocomplete="new-password">
                            <button type="button" class="togglePassword" id="toggleConfirmPasswordBtn" title="Show password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <span id="matchText" class="strengthText" style="color: #64748b; font-weight: 600;"></span>
                    </div>
                </div>

                <!-- Advanced Permissions Accordion -->
                <div class="advancedSettings">
                    <div class="advancedHeader" id="advancedHeader">
                        <span><i class="fas fa-cog" style="margin-right: 6px;"></i> Advanced Settings (Permissions)</span>
                        <i class="fas fa-chevron-down" id="advancedArrow" style="transition: transform 0.25s;"></i>
                    </div>
                    <div class="advancedContent" id="advancedContent">
                        <label class="permCheckbox">
                            <input type="checkbox" id="permPrint" checked>
                            <div>
                                <span class="permLabel">Allow Printing</span>
                                <div class="permDesc">Permits the user to print the document.</div>
                            </div>
                        </label>
                        <label class="permCheckbox">
                            <input type="checkbox" id="permCopy" checked>
                            <div>
                                <span class="permLabel">Allow Content Copying</span>
                                <div class="permDesc">Allows copying text, graphics, and other content to clipboard.</div>
                            </div>
                        </label>
                        <label class="permCheckbox">
                            <input type="checkbox" id="permModify" checked>
                            <div>
                                <span class="permLabel">Allow Modifications</span>
                                <div class="permDesc">Enables document assembly, form filling, annotations, and page modifications.</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="actionSection">
                    <button type="button" class="protectBtn" id="protectBtn" disabled>
                        <i class="fas fa-shield-alt"></i> Protect PDF File
                    </button>
                </div>
            </div>

            <!-- Success Panel -->
            <div id="successPanel" class="successPanel">
                <div class="successIcon">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <div class="successTitle">PDF Protected Successfully!</div>
                <div class="successMeta" id="successMetaText">Your file has been secured and encrypted locally.</div>

                <div class="statsGrid">
                    <div class="statCard">
                        <div class="statLabel">File Name</div>
                        <div class="statValue" id="successFileName" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 220px; margin: 0 auto;">document.pdf</div>
                    </div>
                    <div class="statCard">
                        <div class="statLabel">Encryption Standard</div>
                        <div class="statValue" style="color: #16a34a;"><i class="fas fa-check-circle"></i> RC4 128-bit</div>
                    </div>
                </div>

                <div class="successActions">
                    <button type="button" class="downloadBtn" id="downloadBtn">
                        <i class="fas fa-download"></i> Download Protected PDF
                    </button>
                    <button type="button" class="resetBtn" id="resetBtn">
                        Protect Another PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Modal Overlay -->
    <div class="progressOverlay" id="progressOverlay">
        <div class="progressBox">
            <div class="spinner"></div>
            <div class="progressTitle" id="progressTitleText">Encrypting PDF...</div>
            <div class="progressText" id="progressDetailText">Applying password security. Please wait.</div>
            <div class="progressBar">
                <div class="progressBarFill" id="progressBarFill"></div>
            </div>
        </div>
    </div>

    <!-- Load pdf-lib CDN -->
    <script src="https://unpkg.com/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>

    <script>
        // ==========================================
        // LIGHTWEIGHT PDF ENCRYPTION IMPLEMENTATION
        // Adapted client-side from @pdfsmaller/pdf-encrypt-lite
        // ==========================================

        // Standard PDF padding bytes
        const PADDING = new Uint8Array([
            0x28, 0xBF, 0x4E, 0x5E, 0x4E, 0x75, 0x8A, 0x41,
            0x64, 0x00, 0x4E, 0x56, 0xFF, 0xFA, 0x01, 0x08,
            0x2E, 0x2E, 0x00, 0xB6, 0xD0, 0x68, 0x3E, 0x80,
            0x2F, 0x0C, 0xA9, 0xFE, 0x64, 0x53, 0x69, 0x7A
        ]);

        // Minimal MD5 implementation
        function md5(data) {
            const bytes = typeof data === 'string' ? new TextEncoder().encode(data) : data;
            const S = [
                7, 12, 17, 22, 7, 12, 17, 22, 7, 12, 17, 22, 7, 12, 17, 22,
                5, 9, 14, 20, 5, 9, 14, 20, 5, 9, 14, 20, 5, 9, 14, 20,
                4, 11, 16, 23, 4, 11, 16, 23, 4, 11, 16, 23, 4, 11, 16, 23,
                6, 10, 15, 21, 6, 10, 15, 21, 6, 10, 15, 21, 6, 10, 15, 21
            ];
            const K = new Uint32Array([
                0xd76aa478, 0xe8c7b756, 0x242070db, 0xc1bdceee,
                0xf57c0faf, 0x4787c62a, 0xa8304613, 0xfd469501,
                0x698098d8, 0x8b44f7af, 0xffff5bb1, 0x895cd7be,
                0x6b901122, 0xfd987193, 0xa679438e, 0x49b40821,
                0xf61e2562, 0xc040b340, 0x265e5a51, 0xe9b6c7aa,
                0xd62f105d, 0x02441453, 0xd8a1e681, 0xe7d3fbc8,
                0x21e1cde6, 0xc33707d6, 0xf4d50d87, 0x455a14ed,
                0xa9e3e905, 0xfcefa3f8, 0x676f02d9, 0x8d2a4c8a,
                0xfffa3942, 0x8771f681, 0x6d9d6122, 0xfde5380c,
                0xa4beea44, 0x4bdecfa9, 0xf6bb4b60, 0xbebfbc70,
                0x289b7ec6, 0xeaa127fa, 0xd4ef3085, 0x04881d05,
                0xd9d4d039, 0xe6db99e5, 0x1fa27cf8, 0xc4ac5665,
                0xf4292244, 0x432aff97, 0xab9423a7, 0xfc93a039,
                0x655b59c3, 0x8f0ccc92, 0xffeff47d, 0x85845dd1,
                0x6fa87e4f, 0xfe2ce6e0, 0xa3014314, 0x4e0811a1,
                0xf7537e82, 0xbd3af235, 0x2ad7d2bb, 0xeb86d391
            ]);

            let a0 = 0x67452301;
            let b0 = 0xefcdab89;
            let c0 = 0x98badcfe;
            let d0 = 0x10325476;

            const msgLen = bytes.length;
            const msgBitLen = msgLen * 8;
            const msgLenPadded = ((msgLen + 9 + 63) & ~63);
            const msg = new Uint8Array(msgLenPadded);
            msg.set(bytes);
            msg[msgLen] = 0x80;

            const dataView = new DataView(msg.buffer);
            dataView.setUint32(msgLenPadded - 8, msgBitLen, true);
            dataView.setUint32(msgLenPadded - 4, 0, true);

            for (let offset = 0; offset < msgLenPadded; offset += 64) {
                const chunk = new Uint32Array(msg.buffer, offset, 16);
                let a = a0, b = b0, c = c0, d = d0;

                for (let i = 0; i < 64; i++) {
                    let f, g;
                    if (i < 16) {
                        f = (b & c) | ((~b) & d);
                        g = i;
                    } else if (i < 32) {
                        f = (d & b) | ((~d) & c);
                        g = (5 * i + 1) % 16;
                    } else if (i < 48) {
                        f = b ^ c ^ d;
                        g = (3 * i + 5) % 16;
                    } else {
                        f = c ^ (b | (~d));
                        g = (7 * i) % 16;
                    }

                    f = (f + a + K[i] + chunk[g]) >>> 0;
                    a = d;
                    d = c;
                    c = b;
                    b = (b + ((f << S[i]) | (f >>> (32 - S[i])))) >>> 0;
                }

                a0 = (a0 + a) >>> 0;
                b0 = (b0 + b) >>> 0;
                c0 = (c0 + c) >>> 0;
                d0 = (d0 + d) >>> 0;
            }

            const result = new Uint8Array(16);
            const view = new DataView(result.buffer);
            view.setUint32(0, a0, true);
            view.setUint32(4, b0, true);
            view.setUint32(8, c0, true);
            view.setUint32(12, d0, true);

            return result;
        }

        // RC4 Cipher Stream
        class RC4 {
            constructor(key) {
                this.s = new Uint8Array(256);
                this.i = 0;
                this.j = 0;
                for (let i = 0; i < 256; i++) {
                    this.s[i] = i;
                }
                let j = 0;
                for (let i = 0; i < 256; i++) {
                    j = (j + this.s[i] + key[i % key.length]) & 0xFF;
                    const temp = this.s[i];
                    this.s[i] = this.s[j];
                    this.s[j] = temp;
                }
            }
            process(data) {
                const result = new Uint8Array(data.length);
                for (let k = 0; k < data.length; k++) {
                    this.i = (this.i + 1) & 0xFF;
                    this.j = (this.j + this.s[this.i]) & 0xFF;
                    const temp = this.s[this.i];
                    this.s[this.i] = this.s[this.j];
                    this.s[this.j] = temp;
                    const t = (this.s[this.i] + this.s[this.j]) & 0xFF;
                    result[k] = data[k] ^ this.s[t];
                }
                return result;
            }
        }

        function hexToBytes(hex) {
            const bytes = new Uint8Array(hex.length / 2);
            for (let i = 0; i < bytes.length; i++) {
                bytes[i] = parseInt(hex.substr(i * 2, 2), 16);
            }
            return bytes;
        }

        function bytesToHex(bytes) {
            return Array.from(bytes)
                .map(b => b.toString(16).padStart(2, '0'))
                .join('');
        }

        function padPassword(password) {
            const pwdBytes = new TextEncoder().encode(password);
            const padded = new Uint8Array(32);
            if (pwdBytes.length >= 32) {
                padded.set(pwdBytes.slice(0, 32));
            } else {
                padded.set(pwdBytes);
                padded.set(PADDING.slice(0, 32 - pwdBytes.length), pwdBytes.length);
            }
            return padded;
        }

        function computeEncryptionKey(userPassword, ownerKey, permissions, fileId) {
            const paddedPwd = padPassword(userPassword);
            const hashInput = new Uint8Array(paddedPwd.length + ownerKey.length + 4 + fileId.length);
            let offset = 0;
            hashInput.set(paddedPwd, offset);
            offset += paddedPwd.length;
            hashInput.set(ownerKey, offset);
            offset += ownerKey.length;
            hashInput[offset++] = permissions & 0xFF;
            hashInput[offset++] = (permissions >> 8) & 0xFF;
            hashInput[offset++] = (permissions >> 16) & 0xFF;
            hashInput[offset++] = (permissions >> 24) & 0xFF;
            hashInput.set(fileId, offset);

            let hash = md5(hashInput);
            for (let i = 0; i < 50; i++) {
                hash = md5(hash.slice(0, 16));
            }
            return hash.slice(0, 16);
        }

        function computeOwnerKey(ownerPassword, userPassword) {
            const paddedOwner = padPassword(ownerPassword || userPassword);
            let hash = md5(paddedOwner);
            for (let i = 0; i < 50; i++) {
                hash = md5(hash);
            }
            const paddedUser = padPassword(userPassword);
            let result = new Uint8Array(paddedUser);
            for (let i = 0; i < 20; i++) {
                const key = new Uint8Array(hash.length);
                for (let j = 0; j < hash.length; j++) {
                    key[j] = hash[j] ^ i;
                }
                const rc4 = new RC4(key.slice(0, 16));
                result = rc4.process(result);
            }
            return result;
        }

        function computeUserKey(encryptionKey, fileId) {
            const hashInput = new Uint8Array(PADDING.length + fileId.length);
            hashInput.set(PADDING);
            hashInput.set(fileId, PADDING.length);
            const hash = md5(hashInput);
            const rc4 = new RC4(encryptionKey);
            let result = rc4.process(hash);
            for (let i = 1; i <= 19; i++) {
                const key = new Uint8Array(encryptionKey.length);
                for (let j = 0; j < encryptionKey.length; j++) {
                    key[j] = encryptionKey[j] ^ i;
                }
                const rc4iter = new RC4(key);
                result = rc4iter.process(result);
            }
            const finalResult = new Uint8Array(32);
            finalResult.set(result);
            return finalResult;
        }

        function encryptObject(data, objectNum, generationNum, encryptionKey) {
            const keyInput = new Uint8Array(encryptionKey.length + 5);
            keyInput.set(encryptionKey);
            keyInput[encryptionKey.length] = objectNum & 0xFF;
            keyInput[encryptionKey.length + 1] = (objectNum >> 8) & 0xFF;
            keyInput[encryptionKey.length + 2] = (objectNum >> 16) & 0xFF;
            keyInput[encryptionKey.length + 3] = generationNum & 0xFF;
            keyInput[encryptionKey.length + 4] = (generationNum >> 8) & 0xFF;
            const objectKey = md5(keyInput);
            const rc4 = new RC4(objectKey.slice(0, Math.min(encryptionKey.length + 5, 16)));
            return rc4.process(data);
        }

        function encryptStringsInObject(obj, objectNum, generationNum, encryptionKey, PDFLib) {
            if (!obj) return;
            const { PDFString, PDFHexString, PDFDict, PDFArray } = PDFLib;

            if (obj instanceof PDFString) {
                const originalBytes = obj.asBytes();
                const encrypted = encryptObject(originalBytes, objectNum, generationNum, encryptionKey);
                obj.value = Array.from(encrypted).map(b => String.fromCharCode(b)).join('');
            } else if (obj instanceof PDFHexString) {
                const originalBytes = obj.asBytes();
                const encrypted = encryptObject(originalBytes, objectNum, generationNum, encryptionKey);
                obj.value = bytesToHex(encrypted);
            } else if (obj instanceof PDFDict) {
                const entries = obj.entries();
                for (const [key, value] of entries) {
                    const keyName = key.asString();
                    if (keyName !== '/Length' && keyName !== '/Filter' && keyName !== '/DecodeParms') {
                        encryptStringsInObject(value, objectNum, generationNum, encryptionKey, PDFLib);
                    }
                }
            } else if (obj instanceof PDFArray) {
                const array = obj.asArray();
                for (const element of array) {
                    encryptStringsInObject(element, objectNum, generationNum, encryptionKey, PDFLib);
                }
            }
        }

        async function encryptPDF(pdfBytes, userPassword, ownerPassword = null, permissions = 0xFFFFFFFC) {
            const { PDFDocument, PDFName, PDFHexString, PDFString, PDFDict, PDFArray, PDFRawStream, PDFNumber } = PDFLib;

            // Load the PDF ignoring current encryption
            const pdfDoc = await PDFDocument.load(pdfBytes, {
                ignoreEncryption: true,
                updateMetadata: false
            });
            const context = pdfDoc.context;

            // Extract or generate File ID
            let fileId;
            const trailer = context.trailerInfo;
            const idArray = trailer.ID;

            if (idArray && Array.isArray(idArray) && idArray.length > 0) {
                const idString = idArray[0].toString();
                const hexStr = idString.replace(/^<|>$/g, '');
                fileId = hexToBytes(hexStr);
            } else {
                const randomBytes = new Uint8Array(16);
                crypto.getRandomValues(randomBytes);
                fileId = randomBytes;
                const idHex1 = PDFHexString.of(bytesToHex(fileId));
                const idHex2 = PDFHexString.of(bytesToHex(fileId));
                trailer.ID = [idHex1, idHex2];
            }

            // Compute O (owner) key
            const ownerKey = computeOwnerKey(ownerPassword || userPassword, userPassword);

            // Compute encryption key
            const encryptionKey = computeEncryptionKey(userPassword, ownerKey, permissions, fileId);

            // Compute U (user) key
            const userKey = computeUserKey(encryptionKey, fileId);

            // Encrypt all indirect objects
            const indirectObjects = context.enumerateIndirectObjects();
            for (const [ref, obj] of indirectObjects) {
                const objectNum = ref.objectNumber;
                const generationNum = ref.generationNumber || 0;

                // Skip encryption dictionary
                if (obj instanceof PDFDict) {
                    const filter = obj.get(PDFName.of('Filter'));
                    if (filter && filter.asString() === '/Standard') {
                        continue;
                    }
                }

                // Skip special streams
                if (obj instanceof PDFRawStream && obj.dict) {
                    const type = obj.dict.get(PDFName.of('Type'));
                    if (type) {
                        const typeName = type.toString();
                        if (typeName === '/XRef' || typeName === '/Sig') {
                            continue;
                        }
                    }
                }

                // Encrypt stream content
                if (obj instanceof PDFRawStream) {
                    const streamData = obj.contents;
                    const encrypted = encryptObject(streamData, objectNum, generationNum, encryptionKey);
                    obj.contents = encrypted;
                    if (obj.dict) {
                        encryptStringsInObject(obj.dict, objectNum, generationNum, encryptionKey, PDFLib);
                    }
                }

                // Encrypt text/strings in non-stream objects
                if (!(obj instanceof PDFRawStream)) {
                    encryptStringsInObject(obj, objectNum, generationNum, encryptionKey, PDFLib);
                }
            }

            // Create /Encrypt trailer dictionary
            const encryptDict = context.obj({
                Filter: PDFName.of('Standard'),
                V: PDFNumber.of(2),         // Version 2 (RC4)
                R: PDFNumber.of(3),         // Revision 3 (128-bit)
                Length: PDFNumber.of(128),  // Key size in bits
                P: PDFNumber.of(permissions),
                O: PDFHexString.of(bytesToHex(ownerKey)),
                U: PDFHexString.of(bytesToHex(userKey))
            });

            const encryptRef = context.register(encryptDict);
            trailer.Encrypt = encryptRef;

            // Save encrypted PDF bytes without using object streams
            return await pdfDoc.save({ useObjectStreams: false });
        }


        // ==========================================
        // UI & EVENT HANDLERS
        // ==========================================

        // State variables
        let sourceFile = null;
        let sourcePdfBytes = null;
        let protectedPdfBytes = null;
        let totalPages = 0;

        // DOM Elements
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

        const passwordInput = document.getElementById('passwordInput');
        const confirmPasswordInput = document.getElementById('confirmPasswordInput');
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const toggleConfirmPasswordBtn = document.getElementById('toggleConfirmPasswordBtn');
        const strengthBar = document.getElementById('strengthBar');
        const strengthText = document.getElementById('strengthText');
        const matchText = document.getElementById('matchText');

        const advancedHeader = document.getElementById('advancedHeader');
        const advancedArrow = document.getElementById('advancedArrow');
        const advancedContent = document.getElementById('advancedContent');
        const permPrint = document.getElementById('permPrint');
        const permCopy = document.getElementById('permCopy');
        const permModify = document.getElementById('permModify');

        const changeFileBtn = document.getElementById('changeFileBtn');
        const protectBtn = document.getElementById('protectBtn');
        const downloadBtn = document.getElementById('downloadBtn');
        const resetBtn = document.getElementById('resetBtn');

        const successFileName = document.getElementById('successFileName');

        // File Selection Event Listeners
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
            const files = e.target.files;
            if (files.length > 0) processFile(files[0]);
        }

        async function processFile(file) {
            if (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf')) {
                showAlert('Please select a valid PDF file.');
                return;
            }

            sourceFile = file;
            showAlert('');
            showLoader(true, 'Reading PDF...', 'Reading document metadata.', 20);

            try {
                const arrayBuffer = await file.arrayBuffer();
                sourcePdfBytes = new Uint8Array(arrayBuffer);

                // Load to count pages and verify it is not already encrypted
                updateLoader('Parsing pages...', 'Analyzing PDF file structure.', 50);
                const pdfDoc = await PDFLib.PDFDocument.load(sourcePdfBytes, { 
                    ignoreEncryption: true 
                });
                totalPages = pdfDoc.getPageCount();

                // Check if already password protected
                let isEncrypted = false;
                try {
                    const tempDoc = await PDFLib.PDFDocument.load(sourcePdfBytes);
                } catch (err) {
                    if (err.message && (err.message.includes('encrypted') || err.message.includes('password'))) {
                        isEncrypted = true;
                    }
                }

                showLoader(false);

                if (isEncrypted) {
                    showAlert('This PDF is already password protected. Please upload an unprotected file.');
                    resetTool();
                    return;
                }

                // Populate file metadata UI
                fileNameText.textContent = file.name;
                fileSizeText.textContent = formatBytes(file.size);
                pageCountText.textContent = `${totalPages} page${totalPages !== 1 ? 's' : ''}`;

                // Show options
                showPanel('options');
                passwordInput.focus();

            } catch (err) {
                console.error('File parsing error:', err);
                showLoader(false);
                showAlert('Failed to read the PDF. The file might be corrupt or invalid.');
                resetTool();
            }
        }

        // Password Visibility Toggle
        togglePasswordBtn.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            togglePasswordBtn.innerHTML = isPassword ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            togglePasswordBtn.title = isPassword ? 'Hide password' : 'Show password';
        });

        toggleConfirmPasswordBtn.addEventListener('click', () => {
            const isPassword = confirmPasswordInput.type === 'password';
            confirmPasswordInput.type = isPassword ? 'text' : 'password';
            toggleConfirmPasswordBtn.innerHTML = isPassword ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            toggleConfirmPasswordBtn.title = isPassword ? 'Hide password' : 'Show password';
        });

        // Advanced Toggle
        advancedHeader.addEventListener('click', () => {
            const isOpen = advancedContent.style.display === 'flex';
            advancedContent.style.display = isOpen ? 'none' : 'flex';
            advancedArrow.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
        });

        // Password Strength Checker
        passwordInput.addEventListener('input', validatePasswords);
        confirmPasswordInput.addEventListener('input', validatePasswords);

        function checkStrength(pwd) {
            if (pwd.length === 0) return { score: 0, text: 'Too Short', color: '#ef4444', pct: 0 };
            if (pwd.length < 6) return { score: 1, text: 'Too Short', color: '#ef4444', pct: 15 };

            let score = 0;
            if (pwd.length >= 8) score++;
            if (pwd.length >= 12) score++;
            if (/[A-Z]/.test(pwd)) score++;
            if (/[0-9]/.test(pwd)) score++;
            if (/[^A-Za-z0-9]/.test(pwd)) score++;

            if (score <= 1) return { score: 2, text: 'Weak', color: '#f97316', pct: 35 };
            if (score <= 3) return { score: 3, text: 'Medium', color: '#eab308', pct: 65 };
            return { score: 4, text: 'Strong', color: '#22c55e', pct: 100 };
        }

        function validatePasswords() {
            const pwd = passwordInput.value;
            const confirmPwd = confirmPasswordInput.value;

            // Evaluate Strength
            const strength = checkStrength(pwd);
            strengthBar.style.width = strength.pct + '%';
            strengthBar.style.background = strength.color;
            strengthText.textContent = `Password Strength: ${strength.text}`;
            strengthText.style.color = strength.color;

            // Validate Matches
            if (pwd.length === 0) {
                matchText.textContent = '';
                protectBtn.disabled = true;
                return;
            }

            if (confirmPwd.length === 0) {
                matchText.textContent = '';
                protectBtn.disabled = true;
                return;
            }

            if (pwd === confirmPwd) {
                if (pwd.length >= 6) {
                    matchText.textContent = 'Passwords match';
                    matchText.style.color = '#22c55e';
                    protectBtn.disabled = false;
                } else {
                    matchText.textContent = 'Password is too short (min 6 characters)';
                    matchText.style.color = '#ef4444';
                    protectBtn.disabled = true;
                }
            } else {
                matchText.textContent = 'Passwords do not match';
                matchText.style.color = '#ef4444';
                protectBtn.disabled = true;
            }
        }

        // Encryption Action
        protectBtn.addEventListener('click', applyProtection);

        async function applyProtection() {
            const pwd = passwordInput.value;
            if (!pwd || pwd !== confirmPasswordInput.value) return;

            showLoader(true, 'Encrypting PDF...', 'Initializing security algorithms.', 10);
            await sleep(200);

            try {
                // Compute Permission mask based on options
                // Default: 0xFFFFFFFC (all allowed)
                // Prints: bit 3 (4) & 12 (2048)
                // Modify: bit 4 (8) & 6 (32) & 9 (256) & 11 (1024)
                // Copy: bit 5 (16) & 10 (512)
                let permissions = 0xFFFFFFFC; 

                if (!permPrint.checked) {
                    permissions &= ~4;
                    permissions &= ~2048;
                }
                if (!permCopy.checked) {
                    permissions &= ~16;
                    permissions &= ~512;
                }
                if (!permModify.checked) {
                    permissions &= ~8;
                    permissions &= ~32;
                    permissions &= ~256;
                    permissions &= ~1024;
                }

                updateLoader('Generating keys...', 'Applying standard PDF security handler.', 40);
                await sleep(150);

                // Generate a randomized owner password so permissions cannot be trivially unlocked
                const randomOwnerPassword = Math.random().toString(36).substring(2, 15) + Math.random().toString(36).substring(2, 15);

                updateLoader('Encrypting entries...', 'Encrypting content streams and document structure.', 70);
                await sleep(150);

                protectedPdfBytes = await encryptPDF(
                    sourcePdfBytes, 
                    pwd, 
                    randomOwnerPassword, 
                    permissions
                );

                updateLoader('Finalizing security...', 'Generating secure PDF file.', 90);
                await sleep(200);

                showLoader(false);

                // Populate Success Panel
                successFileName.textContent = sourceFile.name;
                showPanel('success');

                // Trigger Download
                downloadProtected();

            } catch (err) {
                console.error('Encryption error:', err);
                showLoader(false);
                showAlert('An error occurred during encryption. Please try again.');
            }
        }

        // Trigger Download
        downloadBtn.addEventListener('click', downloadProtected);

        function downloadProtected() {
            if (!protectedPdfBytes || !sourceFile) return;

            const blob = new Blob([protectedPdfBytes], { type: 'application/pdf' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;

            const baseName = sourceFile.name.replace(/\.pdf$/i, '');
            a.download = `${baseName}_protected.pdf`;
            document.body.appendChild(a);
            a.click();

            setTimeout(() => {
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }, 100);
        }

        // Reset
        changeFileBtn.addEventListener('click', resetTool);
        resetBtn.addEventListener('click', resetTool);

        function resetTool() {
            sourceFile = null;
            sourcePdfBytes = null;
            protectedPdfBytes = null;
            totalPages = 0;

            // Reset inputs
            passwordInput.value = '';
            confirmPasswordInput.value = '';
            passwordInput.type = 'password';
            confirmPasswordInput.type = 'password';
            togglePasswordBtn.innerHTML = '<i class="fas fa-eye"></i>';
            toggleConfirmPasswordBtn.innerHTML = '<i class="fas fa-eye"></i>';

            // Reset meters
            strengthBar.style.width = '0%';
            strengthText.textContent = 'Password Strength: Too Short';
            strengthText.style.color = '#ef4444';
            matchText.textContent = '';
            protectBtn.disabled = true;

            // Reset advanced accordion
            permPrint.checked = true;
            permCopy.checked = true;
            permModify.checked = true;
            advancedContent.style.display = 'none';
            advancedArrow.style.transform = 'rotate(0deg)';

            showPanel('upload');
            showAlert('');
        }

        // Helper Panel Toggling
        function showPanel(panelName) {
            uploadPanel.style.display = panelName === 'upload' ? 'block' : 'none';
            optionsPanel.style.display = panelName === 'options' ? 'block' : 'none';
            successPanel.style.display = panelName === 'success' ? 'block' : 'none';
        }

        // Helper alert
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
