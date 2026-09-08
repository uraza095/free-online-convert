@extends('layouts.app', ['title' => ($tool['label'] ?? 'UUID Generator') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .copyBtn {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            padding: 10px 12px;
            cursor: pointer;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
        }

        .outRow {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: center;
            margin-top: 14px;
        }
    </style>

    <div class="genWrap">
        <h1 class="genTitle">{{ $tool['label'] ?? 'UUID Generator' }}</h1>
        <p class="genSub">Generate UUID v4 values for identifiers, database keys, and test data.</p>

        <div class="genCard">
            <form class="genGrid" autocomplete="off">
                <button id="uuidGenerate" class="genBtn" type="button">Generate UUID</button>
            </form>

            <div id="uuidError" class="genError"></div>

            <div class="outRow">
                <input id="uuidOut" class="genField" type="text" readonly value="">
                <button id="uuidCopy" class="copyBtn" type="button">Copy</button>
            </div>
        </div>
    </div>

    <script>
        const uuidOut = document.getElementById("uuidOut");
        const uuidErr = document.getElementById("uuidError");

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

        function bytesToHex(bytes) {
            let out = "";
            for (const b of bytes) out += String(b.toString(16)).padStart(2, "0");
            return out;
        }

        function uuidV4() {
            const cryptoObj = window.crypto || window.msCrypto;
            if (!cryptoObj || !cryptoObj.getRandomValues) return null;
            const b = new Uint8Array(16);
            cryptoObj.getRandomValues(b);
            b[6] = (b[6] & 0x0f) | 0x40;
            b[8] = (b[8] & 0x3f) | 0x80;
            const h = bytesToHex(b);
            return h.slice(0, 8) + "-" + h.slice(8, 12) + "-" + h.slice(12, 16) + "-" + h.slice(16, 20) + "-" + h.slice(20);
        }

        async function copyText(text) {
            const v = String(text || "");
            if (!v) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(v);
                return;
            }
            const t = document.createElement("textarea");
            t.value = v;
            t.style.position = "fixed";
            t.style.left = "-9999px";
            document.body.appendChild(t);
            t.focus();
            t.select();
            document.execCommand("copy");
            document.body.removeChild(t);
        }

        function generate() {
            setError(uuidErr, "");
            const v = uuidV4();
            if (!v) {
                setError(uuidErr, "Secure random is not available in this browser.");
                uuidOut.value = "";
                return;
            }
            uuidOut.value = v;
        }

        document.getElementById("uuidGenerate").addEventListener("click", generate);
        document.getElementById("uuidCopy").addEventListener("click", async () => {
            setError(uuidErr, "");
            try {
                await copyText(uuidOut.value);
            } catch {
                setError(uuidErr, "Could not copy to clipboard.");
            }
        });

        generate();
    </script>
@endsection

