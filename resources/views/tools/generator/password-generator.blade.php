@extends('layouts.app', ['title' => ($tool['label'] ?? 'Password Generator') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .genBtn[disabled] {
            opacity: 0.65;
            cursor: not-allowed;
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
        }
    </style>

    <div class="genWrap">
        <h1 class="genTitle">{{ $tool['label'] ?? 'Password Generator' }}</h1>
        <p class="genSub">Generate a strong password with customizable length and character sets.</p>

        <div class="genCard">
            <form id="pwForm" class="genGrid" autocomplete="off">
                <div class="genField" style="padding: 12px 14px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px;">
                        <div style="font-weight:800; color:#0f172a;">Length</div>
                        <div style="font-weight:900; color:#4f46e5;"><span id="pwLenVal">16</span></div>
                    </div>
                    <input id="pwLen" type="range" min="6" max="64" value="16" style="width:100%; margin-top:10px;">
                </div>

                <div class="genRow2">
                    <label class="genField" style="display:flex; gap:10px; align-items:center; font-weight:700; color:#0f172a;">
                        <input id="pwLower" type="checkbox" checked>
                        Lowercase (a-z)
                    </label>
                    <label class="genField" style="display:flex; gap:10px; align-items:center; font-weight:700; color:#0f172a;">
                        <input id="pwUpper" type="checkbox" checked>
                        Uppercase (A-Z)
                    </label>
                </div>

                <div class="genRow2">
                    <label class="genField" style="display:flex; gap:10px; align-items:center; font-weight:700; color:#0f172a;">
                        <input id="pwNums" type="checkbox" checked>
                        Numbers (0-9)
                    </label>
                    <label class="genField" style="display:flex; gap:10px; align-items:center; font-weight:700; color:#0f172a;">
                        <input id="pwSyms" type="checkbox">
                        Symbols (!@#…)
                    </label>
                </div>

                <button id="pwGenerate" class="genBtn" type="button">Generate</button>
            </form>

            <div id="pwError" class="genError"></div>

            <div class="outRow" style="margin-top: 14px;">
                <input id="pwOut" class="genField" type="text" readonly value="">
                <button id="pwCopy" class="copyBtn" type="button">Copy</button>
            </div>
        </div>
    </div>

    <script>
        const pwLen = document.getElementById("pwLen");
        const pwLenVal = document.getElementById("pwLenVal");
        const pwLower = document.getElementById("pwLower");
        const pwUpper = document.getElementById("pwUpper");
        const pwNums = document.getElementById("pwNums");
        const pwSyms = document.getElementById("pwSyms");
        const pwOut = document.getElementById("pwOut");
        const pwErr = document.getElementById("pwError");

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

        function getRandomInt(maxExclusive) {
            if (maxExclusive <= 0) return 0;
            const cryptoObj = window.crypto || window.msCrypto;
            if (cryptoObj && cryptoObj.getRandomValues) {
                const buf = new Uint32Array(1);
                const limit = Math.floor(0xffffffff / maxExclusive) * maxExclusive;
                while (true) {
                    cryptoObj.getRandomValues(buf);
                    const x = buf[0];
                    if (x < limit) return x % maxExclusive;
                }
            }
            return Math.floor(Math.random() * maxExclusive);
        }

        function buildAlphabet() {
            let chars = "";
            if (pwLower.checked) chars += "abcdefghijklmnopqrstuvwxyz";
            if (pwUpper.checked) chars += "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
            if (pwNums.checked) chars += "0123456789";
            if (pwSyms.checked) chars += "!@#$%^&*()-_=+[]{};:,.?/|~";
            return chars;
        }

        function generatePassword() {
            setError(pwErr, "");
            const length = Number(pwLen.value);
            if (!Number.isInteger(length) || length < 6 || length > 64) {
                setError(pwErr, "Please choose a valid length.");
                pwOut.value = "";
                return;
            }

            const alphabet = buildAlphabet();
            if (!alphabet) {
                setError(pwErr, "Select at least one character set.");
                pwOut.value = "";
                return;
            }

            let out = "";
            for (let i = 0; i < length; i += 1) {
                out += alphabet[getRandomInt(alphabet.length)];
            }
            pwOut.value = out;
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

        pwLen.addEventListener("input", () => {
            pwLenVal.textContent = String(pwLen.value);
        });

        document.getElementById("pwGenerate").addEventListener("click", generatePassword);
        for (const el of [pwLower, pwUpper, pwNums, pwSyms]) {
            el.addEventListener("change", generatePassword);
        }
        pwLen.addEventListener("change", generatePassword);

        document.getElementById("pwCopy").addEventListener("click", async () => {
            setError(pwErr, "");
            try {
                await copyText(pwOut.value);
            } catch {
                setError(pwErr, "Could not copy to clipboard.");
            }
        });

        pwLenVal.textContent = String(pwLen.value);
        generatePassword();
    </script>
@endsection
