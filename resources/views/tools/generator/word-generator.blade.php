@extends('layouts.app', ['title' => ($tool['label'] ?? 'Word Generator') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .genTextArea {
            min-height: 160px;
            resize: vertical;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            line-height: 1.5;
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
    </style>

    <div class="genWrap">
        <h1 class="genTitle">{{ $tool['label'] ?? 'Word Generator' }}</h1>
        <p class="genSub">Generate random words for writing prompts, naming ideas, and testing.</p>

        <div class="genCard">
            <form id="wgForm" class="genGrid" autocomplete="off">
                <div class="genRow2">
                    <select id="wgSource" class="genField">
                        <option value="common" selected>Common words</option>
                        <option value="lorem">Lorem words</option>
                    </select>
                    <input id="wgCount" class="genField" type="number" inputmode="numeric" min="1" max="200" step="1" value="25" placeholder="How many?">
                </div>

                <div class="genRow2">
                    <select id="wgCase" class="genField">
                        <option value="lower" selected>lowercase</option>
                        <option value="upper">UPPERCASE</option>
                        <option value="title">Title Case</option>
                    </select>
                    <label class="genField" style="display:flex; gap:10px; align-items:center; font-weight:700; color:#0f172a;">
                        <input id="wgUnique" type="checkbox" checked>
                        Unique
                    </label>
                </div>

                <button id="wgGenerate" class="genBtn" type="button">Generate</button>
            </form>

            <div id="wgError" class="genError"></div>

            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:14px;">
                <div style="font-weight:900; color:#0f172a;">Output</div>
                <button id="wgCopy" class="copyBtn" type="button">Copy</button>
            </div>
            <textarea id="wgOut" class="genField genTextArea" readonly></textarea>
        </div>
    </div>

    <script>
        const wgSource = document.getElementById("wgSource");
        const wgCount = document.getElementById("wgCount");
        const wgCase = document.getElementById("wgCase");
        const wgUnique = document.getElementById("wgUnique");
        const wgOut = document.getElementById("wgOut");
        const wgErr = document.getElementById("wgError");

        const commonWords = [
            "river", "stone", "cloud", "ember", "quiet", "bright", "signal", "garden", "silver", "orbit",
            "paper", "forest", "winter", "summer", "pixel", "bridge", "candle", "echo", "morning", "lucky",
            "storm", "coffee", "studio", "market", "travel", "ocean", "meadow", "craft", "future", "circle",
            "saffron", "aurora", "comet", "glow", "breeze", "harbor", "mountain", "mint", "pearl", "velvet",
            "sparrow", "sunset", "dawn", "spark", "pulse", "nova", "horizon", "drift", "wild", "zen",
        ];

        const loremWords = [
            "lorem", "ipsum", "dolor", "sit", "amet", "consectetur", "adipiscing", "elit", "sed", "do",
            "eiusmod", "tempor", "incididunt", "ut", "labore", "et", "dolore", "magna", "aliqua", "enim",
            "ad", "minim", "veniam", "quis", "nostrud", "exercitation", "ullamco", "laboris", "nisi",
            "aliquip", "ex", "ea", "commodo", "consequat",
        ];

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

        function titleCase(s) {
            const v = String(s || "");
            return v.slice(0, 1).toUpperCase() + v.slice(1).toLowerCase();
        }

        async function copyText(text) {
            const v = String(text || "");
            if (!v) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(v);
                return;
            }
            wgOut.focus();
            wgOut.select();
            document.execCommand("copy");
        }

        function transform(word, mode) {
            if (mode === "upper") return String(word).toUpperCase();
            if (mode === "title") return titleCase(word);
            return String(word).toLowerCase();
        }

        function generate() {
            setError(wgErr, "");
            const count = Number(wgCount.value || "25");
            if (!Number.isInteger(count) || count < 1 || count > 200) {
                setError(wgErr, "How many must be between 1 and 200.");
                wgOut.value = "";
                return;
            }

            const source = wgSource.value === "lorem" ? loremWords : commonWords;
            if (wgUnique.checked && count > source.length) {
                setError(wgErr, "Unique count is larger than the available word list.");
                wgOut.value = "";
                return;
            }

            const out = [];
            const used = new Set();
            const maxIter = 10000;
            let iter = 0;

            while (out.length < count && iter < maxIter) {
                const w = source[getRandomInt(source.length)];
                const key = w.toLowerCase();
                if (wgUnique.checked && used.has(key)) {
                    iter += 1;
                    continue;
                }
                used.add(key);
                out.push(transform(w, wgCase.value));
                iter += 1;
            }

            wgOut.value = out.join("\n");
        }

        document.getElementById("wgGenerate").addEventListener("click", generate);
        document.getElementById("wgCopy").addEventListener("click", async () => {
            setError(wgErr, "");
            try {
                await copyText(wgOut.value);
            } catch {
                setError(wgErr, "Could not copy to clipboard.");
            }
        });

        generate();
    </script>
@endsection

