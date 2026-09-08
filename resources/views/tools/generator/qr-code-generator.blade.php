@extends('layouts.app', ['title' => ($tool['label'] ?? 'QR Code Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .genWrap {
            max-width: 760px;
            margin: 0 auto;
        }

        .genTitle {
            text-align: center;
            margin: 0;
            font-size: 34px;
            letter-spacing: -0.02em;
        }

        .genSub {
            text-align: center;
            margin: 10px auto 0 auto;
            max-width: 680px;
            color: #475569;
            font-size: 14px;
            line-height: 1.5;
        }

        .genCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .genField {
            width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
        }

        .genField:focus {
            border-color: rgba(79, 70, 229, 0.35);
            box-shadow: 0 12px 30px rgba(79, 70, 229, 0.12);
        }

        .genGrid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .genRow2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 640px) {
            .genRow2 {
                grid-template-columns: 1fr;
            }
        }

        .genBtn {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 14px 14px;
            background: #4f46e5;
            color: #ffffff;
            font-weight: 800;
            cursor: pointer;
            height: 54px;
            box-shadow: 0 14px 30px rgba(79, 70, 229, 0.18);
            font-size: 16px;
            margin-top: 10px;
        }

        .genError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            display: none;
        }

        .qrBox {
            margin-top: 16px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            padding: 14px;
            background: #ffffff;
            display: grid;
            gap: 12px;
            justify-items: center;
        }

        .qrImg {
            width: 260px;
            height: 260px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            object-fit: contain;
        }

        .linkBtn {
            display: inline-block;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 800;
            color: #0f172a;
        }
    </style>

    <div class="genWrap">
        <h1 class="genTitle">{{ $tool['label'] ?? 'QR Code Generator' }}</h1>
        <p class="genSub">Generate a QR code for text, URLs, WiFi info, or any message.</p>

        <div class="genCard">
            <form id="qrForm" class="genGrid" autocomplete="off">
                <input id="qrText" class="genField" type="text" placeholder="Text or URL" value="https://example.com" required>
                <div class="genRow2">
                    <select id="qrSize" class="genField">
                        <option value="200">200 × 200</option>
                        <option value="260" selected>260 × 260</option>
                        <option value="320">320 × 320</option>
                        <option value="400">400 × 400</option>
                    </select>
                    <button id="qrGenerate" class="genBtn" type="button" style="margin-top:0;">Generate</button>
                </div>
            </form>

            <div id="qrError" class="genError"></div>

            <div class="qrBox">
                <img id="qrImg" class="qrImg" alt="QR code" />
                <a id="qrDownload" class="linkBtn" href="#" download="qr.png">Download PNG</a>
            </div>
        </div>
    </div>

    <script>
        const qrText = document.getElementById("qrText");
        const qrSize = document.getElementById("qrSize");
        const qrImg = document.getElementById("qrImg");
        const qrDownload = document.getElementById("qrDownload");
        const qrErr = document.getElementById("qrError");

        function show(el) {
            el.style.display = "block";
        }

        function hide(el) {
            el.style.display = "none";
        }

        function setError(el, message) {
            el.textContent = message || "";
            message ? show(el) : hide(el);
        }

        function buildUrl(text, size) {
            const s = Number(size);
            const safeSize = Number.isFinite(s) && s >= 100 && s <= 800 ? Math.round(s) : 260;
            const payload = encodeURIComponent(String(text || ""));
            return "https://api.qrserver.com/v1/create-qr-code/?size=" + safeSize + "x" + safeSize + "&data=" + payload;
        }

        function generate() {
            setError(qrErr, "");
            const text = String(qrText.value || "").trim();
            if (!text) {
                setError(qrErr, "Please enter text or a URL.");
                qrImg.removeAttribute("src");
                qrDownload.setAttribute("href", "#");
                return;
            }
            const url = buildUrl(text, qrSize.value);
            qrImg.src = url;
            qrDownload.href = url;
        }

        document.getElementById("qrGenerate").addEventListener("click", generate);
        qrText.addEventListener("input", () => {
            if (String(qrText.value || "").trim().length > 0) generate();
        });
        qrSize.addEventListener("change", generate);

        generate();
    </script>
@endsection

