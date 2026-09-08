@extends('layouts.app', ['title' => ($tool['label'] ?? 'Random Number Generator') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .outBox {
            margin-top: 14px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            padding: 12px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .outTop {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .outTitle {
            font-weight: 900;
            margin: 0;
            font-size: 14px;
            color: #0f172a;
        }

        .outText {
            margin-top: 10px;
            font-weight: 900;
            color: #0f172a;
            word-break: break-word;
            line-height: 1.6;
            font-size: 16px;
        }
    </style>

    <div class="genWrap">
        <h1 class="genTitle">{{ $tool['label'] ?? 'Random Number Generator' }}</h1>
        <p class="genSub">Generate random integers in a range. Optionally keep results unique.</p>

        <div class="genCard">
            <form id="rngForm" class="genGrid" autocomplete="off">
                <div class="genRow2">
                    <input id="rngMin" class="genField" type="number" inputmode="numeric" step="1" value="1" placeholder="Min" required>
                    <input id="rngMax" class="genField" type="number" inputmode="numeric" step="1" value="100" placeholder="Max" required>
                </div>

                <div class="genRow2">
                    <input id="rngCount" class="genField" type="number" inputmode="numeric" step="1" min="1" max="100" value="3" placeholder="How many?" required>
                    <label class="genField" style="display:flex; gap:10px; align-items:center; font-weight:700; color:#0f172a;">
                        <input id="rngUnique" type="checkbox" checked>
                        Unique
                    </label>
                </div>

                <button id="rngGenerate" class="genBtn" type="button">Generate</button>
            </form>

            <div id="rngError" class="genError"></div>

            <div class="outBox">
                <div class="outTop">
                    <p class="outTitle">Result</p>
                    <button id="rngCopy" class="copyBtn" type="button">Copy</button>
                </div>
                <div id="rngOut" class="outText"></div>
            </div>
        </div>
    </div>

    <script>
        const rngMin = document.getElementById("rngMin");
        const rngMax = document.getElementById("rngMax");
        const rngCount = document.getElementById("rngCount");
        const rngUnique = document.getElementById("rngUnique");
        const rngOut = document.getElementById("rngOut");
        const rngErr = document.getElementById("rngError");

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

        function getRandomIntInclusive(min, max) {
            const lo = Math.min(min, max);
            const hi = Math.max(min, max);
            const span = hi - lo + 1;
            if (span <= 0) return lo;
            const cryptoObj = window.crypto || window.msCrypto;
            if (cryptoObj && cryptoObj.getRandomValues) {
                const buf = new Uint32Array(1);
                const limit = Math.floor(0xffffffff / span) * span;
                while (true) {
                    cryptoObj.getRandomValues(buf);
                    const x = buf[0];
                    if (x < limit) return lo + (x % span);
                }
            }
            return lo + Math.floor(Math.random() * span);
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
            setError(rngErr, "");
            rngOut.textContent = "";

            const min = Number(rngMin.value);
            const max = Number(rngMax.value);
            const count = Number(rngCount.value);

            if (!Number.isFinite(min) || !Number.isFinite(max) || !Number.isFinite(count)) {
                setError(rngErr, "Please enter valid numbers.");
                return;
            }
            if (!Number.isInteger(count) || count < 1 || count > 100) {
                setError(rngErr, "Count must be between 1 and 100.");
                return;
            }

            const lo = Math.min(min, max);
            const hi = Math.max(min, max);
            const rangeSize = hi - lo + 1;
            if (rngUnique.checked && count > rangeSize) {
                setError(rngErr, "Count is larger than the range. Turn off Unique or expand the range.");
                return;
            }

            const results = [];
            const used = new Set();
            const maxIter = 10000;

            let iter = 0;
            while (results.length < count && iter < maxIter) {
                const n = getRandomIntInclusive(lo, hi);
                if (rngUnique.checked) {
                    if (used.has(n)) {
                        iter += 1;
                        continue;
                    }
                    used.add(n);
                }
                results.push(n);
                iter += 1;
            }

            rngOut.textContent = results.join(", ");
        }

        document.getElementById("rngGenerate").addEventListener("click", generate);
        document.getElementById("rngCopy").addEventListener("click", async () => {
            setError(rngErr, "");
            try {
                await copyText(rngOut.textContent);
            } catch {
                setError(rngErr, "Could not copy to clipboard.");
            }
        });

        generate();
    </script>
@endsection
