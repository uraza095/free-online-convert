@extends('layouts.app', ['title' => ($tool['label'] ?? 'WhatsApp Link Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="wtsWrap">
        <div class="wtsGrid">
            <div class="wtsCard">
                <div class="wtsDesc">Select your country code, enter the phone number, and optionally add a pre-filled message. The tool generates your WhatsApp link instantly.</div>

                <div class="wtsBlock">
                    <div class="wtsLabel">Country Code</div>
                    <select id="wtsCountry" class="wtsSelect">
                        <option value="1">United States (+1)</option>
                        <option value="44">United Kingdom (+44)</option>
                        <option value="91" selected>India (+91)</option>
                        <option value="92">Pakistan (+92)</option>
                        <option value="61">Australia (+61)</option>
                        <option value="1">Canada (+1)</option>
                        <option value="971">United Arab Emirates (+971)</option>
                        <option value="966">Saudi Arabia (+966)</option>
                        <option value="27">South Africa (+27)</option>
                        <option value="49">Germany (+49)</option>
                        <option value="33">France (+43)</option>
                        <option value="39">Italy (+39)</option>
                        <option value="34">Spain (+34)</option>
                        <option value="55">Brazil (+55)</option>
                        <option value="7">Russia (+7)</option>
                        <option value="81">Japan (+81)</option>
                        <option value="86">China (+86)</option>
                        <option value="82">South Korea (+82)</option>
                    </select>
                </div>

                <div class="wtsBlock">
                    <div class="wtsLabel">Phone Number</div>
                    <input id="wtsPhone" class="wtsInput" type="tel" placeholder="1234567890">
                </div>

                <div class="wtsBlock">
                    <div class="wtsLabel">Pre-filled Message (Optional)</div>
                    <textarea id="wtsMessage" class="wtsTextarea" placeholder="Hello! I'm interested in your services..." rows="3"></textarea>
                </div>

                <div class="wtsBtnRow">
                    <button type="button" class="wtsBtn wtsBtnPrimary" id="wtsGenerate">Generate WhatsApp Link</button>
                    <button type="button" class="wtsBtn wtsBtnGhost" id="wtsClear">Clear</button>
                </div>

                <div id="wtsError" class="wtsError" aria-live="polite"></div>
            </div>

            <div class="wtsResultCard">
                <div class="wtsResultTop">
                    <div class="wtsResultTitle">WhatsApp Link Generated</div>
                    <div class="wtsStatus" id="wtsStatus">Ready to generate.</div>
                </div>

                <div class="wtsLinkBox" id="wtsLinkBox">Enter phone number and click "Generate WhatsApp Link" to see your link here.</div>

                <div class="wtsLabelResult">HTML Code:</div>
                <div class="wtsHtmlBox" id="wtsHtmlBox">HTML code will appear here after generation.</div>

                <div class="wtsActionsRow">
                    <button type="button" class="wtsActionBtn" id="wtsCopyLink">
                        <i class="fas fa-copy"></i> Copy Link
                    </button>
                    <button type="button" class="wtsActionBtn" id="wtsCopyHtml">
                        <i class="fas fa-code"></i> Copy HTML
                    </button>
                </div>

                <button type="button" class="wtsTestBtn" id="wtsTestLink">
                    <i class="fab fa-whatsapp"></i> Test Link
                </button>

                <button type="button" class="wtsShareBtn" id="wtsShare">
                    Share this tool
                </button>
            </div>
        </div>
    </div>

    <style>
        .wtsWrap { max-width: 1100px; margin: 10px auto 0 auto; }
        .wtsGrid { display: grid; grid-template-columns: 420px 1fr; gap: 24px; align-items: start; }
        @media (max-width: 980px) { .wtsGrid { grid-template-columns: 1fr; } }

        .wtsCard {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.02);
        }

        .wtsDesc { color: #64748b; font-size: 14px; margin-bottom: 24px; line-height: 1.6; }

        .wtsBlock { margin-bottom: 20px; }
        .wtsLabel { font-weight: 800; color: #0f172a; margin-bottom: 10px; font-size: 15px; }
        .wtsLabelResult { font-size: 13px; font-weight: 700; opacity: 0.8; margin-bottom: 10px; }

        .wtsInput, .wtsSelect, .wtsTextarea {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
            font-size: 15px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
            transition: all 0.2s ease;
        }
        .wtsInput:focus, .wtsSelect:focus, .wtsTextarea:focus { border-color: #10b981; background: #fff; box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); }
        .wtsTextarea { resize: vertical; min-height: 100px; }

        .wtsBtnRow { display: grid; grid-template-columns: 1fr auto; gap: 12px; margin-top: 10px; }
        .wtsBtn {
            height: 52px;
            border-radius: 12px;
            font-weight: 800;
            cursor: pointer;
            border: 1px solid transparent;
            padding: 0 24px;
            font-size: 15px;
            transition: all 0.2s;
        }
        .wtsBtnPrimary { background: #059669; color: #fff; }
        .wtsBtnPrimary:hover { background: #047857; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3); }
        .wtsBtnGhost { background: #fff; border-color: #e2e8f0; color: #64748b; min-width: 120px; }
        .wtsBtnGhost:hover { border-color: #cbd5e1; color: #0f172a; }

        .wtsError {
            display: none;
            margin-top: 16px;
            background: #fef2f2;
            border: 1px solid #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Result Card - Green Theme */
        .wtsResultCard {
            background: #10b981;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 24px;
            padding: 32px;
            color: #fff;
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.25);
            min-height: 480px;
            display: flex;
            flex-direction: column;
        }

        .wtsResultTop { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .wtsResultTitle { font-size: 24px; font-weight: 800; letter-spacing: -0.02em; }
        .wtsStatus { font-size: 13px; opacity: 0.8; }

        .wtsLinkBox, .wtsHtmlBox {
            background: rgba(0, 0, 0, 0.15);
            border-radius: 16px;
            padding: 20px;
            font-size: 15px;
            font-family: 'Inter', sans-serif;
            margin-bottom: 24px;
            word-break: break-all;
            border: 1px solid rgba(255, 255, 255, 0.1);
            min-height: 60px;
            line-height: 1.6;
        }
        .wtsHtmlBox { font-family: monospace; font-size: 13px; min-height: 80px; }

        .wtsActionsRow { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
        .wtsActionBtn {
            height: 50px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .wtsActionBtn:hover { background: rgba(255, 255, 255, 0.2); }

        .wtsTestBtn {
            height: 56px;
            background: #fff;
            color: #059669;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 12px;
            transition: all 0.2s;
        }
        .wtsTestBtn:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        .wtsShareBtn {
            height: 48px;
            background: rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }
        .wtsShareBtn:hover { background: rgba(0, 0, 0, 0.2); }
    </style>

    <script>
        (function() {
            const countrySelect = document.getElementById('wtsCountry');
            const phoneInput = document.getElementById('wtsPhone');
            const messageInput = document.getElementById('wtsMessage');
            const btnGenerate = document.getElementById('wtsGenerate');
            const btnClear = document.getElementById('wtsClear');
            const btnCopyLink = document.getElementById('wtsCopyLink');
            const btnCopyHtml = document.getElementById('wtsCopyHtml');
            const btnTest = document.getElementById('wtsTestLink');
            const btnShare = document.getElementById('wtsShare');
            const err = document.getElementById('wtsError');

            const linkBox = document.getElementById('wtsLinkBox');
            const htmlBox = document.getElementById('wtsHtmlBox');
            const status = document.getElementById('wtsStatus');

            function showError(msg) {
                err.textContent = msg || '';
                err.style.display = msg ? 'block' : 'none';
            }

            function generateLink() {
                showError('');
                const countryCode = countrySelect.value;
                const phone = phoneInput.value.replace(/[^0-9]/g, '');
                const message = encodeURIComponent(messageInput.value);

                if (!phone) {
                    showError('Please enter a phone number.');
                    return;
                }

                const fullNumber = countryCode + phone;
                let url = `https://wa.me/${fullNumber}`;
                if (message) {
                    url += `?text=${message}`;
                }

                linkBox.textContent = url;
                htmlBox.textContent = `<a href="${url}" target="_blank">Chat on WhatsApp</a>`;
                status.textContent = 'Generated successfully!';
            }

            btnGenerate.addEventListener('click', generateLink);

            btnClear.addEventListener('click', function() {
                phoneInput.value = '';
                messageInput.value = '';
                linkBox.textContent = 'Enter phone number and click "Generate WhatsApp Link" to see your link here.';
                htmlBox.textContent = 'HTML code will appear here after generation.';
                status.textContent = 'Ready to generate.';
                showError('');
            });

            async function copyText(text, btn) {
                if (!text || text.includes('Enter phone number') || text.includes('HTML code')) return;
                try {
                    await navigator.clipboard.writeText(text);
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                    setTimeout(() => { btn.innerHTML = originalText; }, 2000);
                } catch (e) {
                    alert('Failed to copy to clipboard.');
                }
            }

            btnCopyLink.addEventListener('click', () => copyText(linkBox.textContent, btnCopyLink));
            btnCopyHtml.addEventListener('click', () => copyText(htmlBox.textContent, btnCopyHtml));

            btnTest.addEventListener('click', function() {
                const url = linkBox.textContent;
                if (!url || url.includes('Enter phone number')) {
                    showError('Please generate a link first.');
                    return;
                }
                window.open(url, '_blank');
            });

            btnShare.addEventListener('click', async function() {
                const url = window.location.href;
                try {
                    await navigator.clipboard.writeText(url);
                    const prev = btnShare.textContent;
                    btnShare.textContent = 'Link Copied!';
                    setTimeout(() => btnShare.textContent = prev, 2000);
                } catch (e) {}
            });

            // Live update
            phoneInput.addEventListener('input', () => { if(phoneInput.value) generateLink(); });
            messageInput.addEventListener('input', () => { if(phoneInput.value) generateLink(); });
            countrySelect.addEventListener('change', () => { if(phoneInput.value) generateLink(); });

        })();
    </script>
@endsection
