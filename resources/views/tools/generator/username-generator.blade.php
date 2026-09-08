@extends('layouts.app', ['title' => ($tool['label'] ?? 'Username Generator') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .genResults {
            margin-top: 18px;
            display: grid;
            gap: 10px;
        }

        .genResultRow {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
            align-items: center;
            padding: 12px 12px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .genHandle {
            font-weight: 900;
            color: #0f172a;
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
        <h1 class="genTitle">{{ $tool['label'] ?? 'Username Generator' }}</h1>
        <p class="genSub">Generate unique usernames with a keyword, style, and optional numbers.</p>

        <div class="genCard">
            <form id="unForm" class="genGrid" autocomplete="off">
                <input id="unKeyword" class="genField" type="text" placeholder="Keyword (optional) e.g. ace, luna, coder">

                <div class="genRow2">
                    <select id="unStyle" class="genField">
                        <option value="clean" selected>Clean</option>
                        <option value="gamer">Gamer</option>
                        <option value="cute">Cute</option>
                        <option value="pro">Professional</option>
                    </select>
                    <select id="unSep" class="genField">
                        <option value="" selected>No separator</option>
                        <option value="_">Underscore (_)</option>
                        <option value=".">Dot (.)</option>
                        <option value="-">Dash (-)</option>
                    </select>
                </div>

                <div class="genRow2">
                    <input id="unCount" class="genField" type="number" inputmode="numeric" min="1" max="20" step="1" value="10" placeholder="How many?">
                    <label class="genField" style="display:flex; gap:10px; align-items:center; font-weight:700; color:#0f172a;">
                        <input id="unNumbers" type="checkbox" checked>
                        Add numbers
                    </label>
                </div>

                <button id="unGenerate" class="genBtn" type="button">Generate</button>
            </form>

            <div id="unError" class="genError"></div>
            <div id="unResults" class="genResults"></div>
        </div>
    </div>

    <script>
        const unKeyword = document.getElementById("unKeyword");
        const unStyle = document.getElementById("unStyle");
        const unSep = document.getElementById("unSep");
        const unCount = document.getElementById("unCount");
        const unNumbers = document.getElementById("unNumbers");
        const unErr = document.getElementById("unError");
        const unResults = document.getElementById("unResults");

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

        function pick(arr) {
            return arr[getRandomInt(arr.length)];
        }

        const dict = {
            clean: {
                left: ["nova", "blue", "prime", "zen", "echo", "pixel", "orbit", "river", "mint", "amber"],
                right: ["studio", "works", "lab", "hub", "daily", "craft", "code", "vibes", "wave", "room"],
            },
            gamer: {
                left: ["shadow", "neon", "rage", "frost", "viper", "glitch", "phantom", "storm", "omega", "drift"],
                right: ["sniper", "runner", "mage", "king", "queen", "main", "clutch", "slayer", "pilot", "strix"],
            },
            cute: {
                left: ["bunny", "luna", "mimi", "peach", "cookie", "panda", "kitty", "sprinkle", "bubble", "sunny"],
                right: ["sparkle", "smiles", "dreams", "beans", "cuddles", "winks", "blossom", "magic", "sweetie", "vibes"],
            },
            pro: {
                left: ["the", "real", "official", "team", "project", "build", "create", "smart", "better", "next"],
                right: ["studio", "consult", "digital", "systems", "design", "solutions", "analytics", "engine", "group", "works"],
            },
        };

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

        function normalizeToken(s) {
            return String(s || "")
                .toLowerCase()
                .replace(/[^a-z0-9]+/g, "")
                .slice(0, 20);
        }

        function makeUsername(keyword, styleKey, sep, useNumbers) {
            const d = dict[styleKey] || dict.clean;
            const k = normalizeToken(keyword);
            const left = pick(d.left);
            const right = pick(d.right);
            const piecesMode = getRandomInt(3);

            let base = "";
            if (piecesMode === 0) base = [left, k || right].filter(Boolean).join(sep);
            else if (piecesMode === 1) base = [k || left, right].filter(Boolean).join(sep);
            else base = [left, right].join(sep);

            if (useNumbers && getRandomInt(2) === 1) {
                const n = 10 + getRandomInt(90);
                base += String(n);
            }
            return base.replace(/^[^a-z0-9]+|[^a-z0-9]+$/g, "");
        }

        function render(items) {
            unResults.innerHTML = "";
            for (const u of items) {
                const row = document.createElement("div");
                row.className = "genResultRow";

                const label = document.createElement("div");
                label.className = "genHandle";
                label.textContent = u;

                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "copyBtn";
                btn.textContent = "Copy";
                btn.addEventListener("click", async () => {
                    setError(unErr, "");
                    try {
                        await copyText(u);
                    } catch {
                        setError(unErr, "Could not copy to clipboard.");
                    }
                });

                row.appendChild(label);
                row.appendChild(btn);
                unResults.appendChild(row);
            }
        }

        function generate() {
            setError(unErr, "");
            const count = Number(unCount.value || "10");
            if (!Number.isInteger(count) || count < 1 || count > 20) {
                setError(unErr, "How many must be between 1 and 20.");
                unResults.innerHTML = "";
                return;
            }

            const out = [];
            const seen = new Set();
            const maxIter = 5000;
            let iter = 0;

            while (out.length < count && iter < maxIter) {
                const u = makeUsername(unKeyword.value, unStyle.value, unSep.value, unNumbers.checked);
                if (!u || u.length < 3) {
                    iter += 1;
                    continue;
                }
                const key = u.toLowerCase();
                if (seen.has(key)) {
                    iter += 1;
                    continue;
                }
                seen.add(key);
                out.push(u);
                iter += 1;
            }

            render(out);
        }

        document.getElementById("unGenerate").addEventListener("click", generate);
        generate();
    </script>
@endsection

