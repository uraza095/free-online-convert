@extends('layouts.app', ['title' => ($tool['label'] ?? 'Lorem Ipsum Generator') . ' - Free Online Tool', 'platforms' => $platforms])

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
            min-height: 180px;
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
        <h1 class="genTitle">{{ $tool['label'] ?? 'Lorem Ipsum Generator' }}</h1>
        <p class="genSub">Generate placeholder text for layouts, mockups, and prototypes.</p>

        <div class="genCard">
            <form id="liForm" class="genGrid" autocomplete="off">
                <div class="genRow2">
                    <input id="liParas" class="genField" type="number" inputmode="numeric" min="1" max="20" step="1" value="3" placeholder="Paragraphs" required>
                    <input id="liWords" class="genField" type="number" inputmode="numeric" min="5" max="200" step="1" value="60" placeholder="Words per paragraph" required>
                </div>

                <button id="liGenerate" class="genBtn" type="button">Generate</button>
            </form>

            <div id="liError" class="genError"></div>

            <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; margin-top:14px;">
                <div style="font-weight:900; color:#0f172a;">Output</div>
                <button id="liCopy" class="copyBtn" type="button">Copy</button>
            </div>
            <textarea id="liOut" class="genField genTextArea" readonly></textarea>
        </div>
    </div>

    <script>
        const liParas = document.getElementById("liParas");
        const liWords = document.getElementById("liWords");
        const liOut = document.getElementById("liOut");
        const liErr = document.getElementById("liError");

        const words = [
            "lorem", "ipsum", "dolor", "sit", "amet", "consectetur", "adipiscing", "elit", "sed", "do",
            "eiusmod", "tempor", "incididunt", "ut", "labore", "et", "dolore", "magna", "aliqua", "ut",
            "enim", "ad", "minim", "veniam", "quis", "nostrud", "exercitation", "ullamco", "laboris",
            "nisi", "ut", "aliquip", "ex", "ea", "commodo", "consequat", "duis", "aute", "irure",
            "dolor", "in", "reprehenderit", "in", "voluptate", "velit", "esse", "cillum", "dolore",
            "eu", "fugiat", "nulla", "pariatur", "excepteur", "sint", "occaecat", "cupidatat",
            "non", "proident", "sunt", "in", "culpa", "qui", "officia", "deserunt", "mollit", "anim",
            "id", "est", "laborum",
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

        function sentence(wordCount) {
            const min = Math.max(3, Math.floor(wordCount * 0.25));
            const max = Math.max(min, Math.floor(wordCount * 0.55));
            const len = min + getRandomInt(max - min + 1);
            const out = [];
            for (let i = 0; i < len; i += 1) out.push(words[getRandomInt(words.length)]);
            out[0] = out[0].slice(0, 1).toUpperCase() + out[0].slice(1);
            return out.join(" ") + ".";
        }

        function paragraph(wordCount) {
            const sentences = [];
            let remaining = wordCount;
            while (remaining > 0) {
                const s = sentence(remaining);
                const used = s.split(/\s+/).length;
                sentences.push(s);
                remaining -= used;
                if (sentences.length > 20) break;
            }
            return sentences.join(" ");
        }

        async function copyText(text) {
            const v = String(text || "");
            if (!v) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                await navigator.clipboard.writeText(v);
                return;
            }
            liOut.focus();
            liOut.select();
            document.execCommand("copy");
        }

        function generate() {
            setError(liErr, "");
            const paras = Number(liParas.value);
            const wpp = Number(liWords.value);

            if (!Number.isInteger(paras) || paras < 1 || paras > 20) {
                setError(liErr, "Paragraphs must be between 1 and 20.");
                liOut.value = "";
                return;
            }
            if (!Number.isInteger(wpp) || wpp < 5 || wpp > 200) {
                setError(liErr, "Words per paragraph must be between 5 and 200.");
                liOut.value = "";
                return;
            }

            const out = [];
            for (let i = 0; i < paras; i += 1) out.push(paragraph(wpp));
            liOut.value = out.join("\n\n");
        }

        document.getElementById("liGenerate").addEventListener("click", generate);
        document.getElementById("liCopy").addEventListener("click", async () => {
            setError(liErr, "");
            try {
                await copyText(liOut.value);
            } catch {
                setError(liErr, "Could not copy to clipboard.");
            }
        });

        generate();
    </script>
@endsection

