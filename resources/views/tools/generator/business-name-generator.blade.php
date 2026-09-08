@extends('layouts.app', ['title' => ($tool['label'] ?? 'Business Name Generator') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .genName {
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
        <h1 class="genTitle">{{ $tool['label'] ?? 'Business Name Generator' }}</h1>
        <p class="genSub">Generate brandable business name ideas based on a keyword and style.</p>

        <div class="genCard">
            <form id="bnForm" class="genGrid" autocomplete="off">
                <input id="bnKeyword" class="genField" type="text" placeholder="Keyword (optional) e.g. tech, coffee, studio">

                <div class="genRow2">
                    <select id="bnStyle" class="genField">
                        <option value="brandable" selected>Brandable</option>
                        <option value="tech">Tech</option>
                        <option value="creative">Creative</option>
                        <option value="luxury">Luxury</option>
                        <option value="local">Local</option>
                    </select>
                    <input id="bnCount" class="genField" type="number" inputmode="numeric" min="1" max="20" step="1" value="8" placeholder="How many?">
                </div>

                <button id="bnGenerate" class="genBtn" type="button">Generate</button>
            </form>

            <div id="bnError" class="genError"></div>

            <div id="bnResults" class="genResults"></div>
        </div>
    </div>

    <script>
        const bnKeyword = document.getElementById("bnKeyword");
        const bnStyle = document.getElementById("bnStyle");
        const bnCount = document.getElementById("bnCount");
        const bnErr = document.getElementById("bnError");
        const bnResults = document.getElementById("bnResults");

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

        function cap(s) {
            const v = String(s || "").trim();
            if (!v) return "";
            return v.slice(0, 1).toUpperCase() + v.slice(1);
        }

        const dictionaries = {
            brandable: {
                prefixes: ["Nova", "Bright", "Blue", "Prime", "Apex", "Zen", "Cloud", "Spark", "Urban", "Pulse", "Ever", "Vertex"],
                suffixes: ["Works", "Studio", "Co", "Labs", "Collective", "House", "Group", "Solutions", "Supply", "Market", "Systems"],
                extras: ["& Co", "HQ", "Pro", "Plus"],
            },
            tech: {
                prefixes: ["Byte", "Code", "Neon", "Quantum", "Data", "Cyber", "Nano", "Stack", "Volt", "Logic", "Orbit", "Pixel"],
                suffixes: ["Labs", "Systems", "Cloud", "AI", "Dev", "Network", "Tech", "Ops", "Apps", "Compute"],
                extras: ["X", "One", "Prime"],
            },
            creative: {
                prefixes: ["Wild", "Sunny", "Paper", "Golden", "Luna", "Echo", "Mint", "Indie", "Vivid", "Drift", "Canvas"],
                suffixes: ["Studio", "Atelier", "Design", "Craft", "Media", "Works", "Press", "Collective", "Co"],
                extras: ["Lab", "House"],
            },
            luxury: {
                prefixes: ["Maison", "Royal", "Velvet", "Sterling", "Aurum", "Noir", "Ivory", "Regal", "Opal", "Grand"],
                suffixes: ["& Co", "Collection", "Society", "Maison", "Group", "House", "Boutique"],
                extras: ["Signature", "Elite"],
            },
            local: {
                prefixes: ["Hill", "River", "Harbor", "Cedar", "Maple", "Stone", "Meadow", "Sunset", "Brook", "Oak", "Pine"],
                suffixes: ["Market", "Cafe", "Bakery", "Supply", "Workshop", "Goods", "Studio", "Store", "Company"],
                extras: ["& Sons", "& Daughters"],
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

        function makeName(keyword, styleKey) {
            const dict = dictionaries[styleKey] || dictionaries.brandable;
            const k = cap(keyword);

            const mode = getRandomInt(4);
            if (mode === 0) return pick(dict.prefixes) + (k ? " " + k : "") + " " + pick(dict.suffixes);
            if (mode === 1) return (k ? k + " " : "") + pick(dict.prefixes) + " " + pick(dict.suffixes);
            if (mode === 2) return pick(dict.prefixes) + (k ? " " + k : "") + " " + pick(dict.extras);
            return (k ? k + " " : "") + pick(dict.suffixes);
        }

        function renderResults(items) {
            bnResults.innerHTML = "";
            for (const name of items) {
                const row = document.createElement("div");
                row.className = "genResultRow";

                const label = document.createElement("div");
                label.className = "genName";
                label.textContent = name;

                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "copyBtn";
                btn.textContent = "Copy";
                btn.addEventListener("click", async () => {
                    setError(bnErr, "");
                    try {
                        await copyText(name);
                    } catch {
                        setError(bnErr, "Could not copy to clipboard.");
                    }
                });

                row.appendChild(label);
                row.appendChild(btn);
                bnResults.appendChild(row);
            }
        }

        function generate() {
            setError(bnErr, "");
            const count = Number(bnCount.value || "8");
            if (!Number.isInteger(count) || count < 1 || count > 20) {
                setError(bnErr, "How many must be between 1 and 20.");
                bnResults.innerHTML = "";
                return;
            }

            const keyword = String(bnKeyword.value || "").trim().slice(0, 40);
            const styleKey = bnStyle.value || "brandable";

            const out = [];
            const seen = new Set();
            const maxIter = 5000;
            let iter = 0;

            while (out.length < count && iter < maxIter) {
                const name = makeName(keyword, styleKey).replace(/\s+/g, " ").trim();
                if (!name) {
                    iter += 1;
                    continue;
                }
                const key = name.toLowerCase();
                if (seen.has(key)) {
                    iter += 1;
                    continue;
                }
                seen.add(key);
                out.push(name);
                iter += 1;
            }

            renderResults(out);
        }

        document.getElementById("bnGenerate").addEventListener("click", generate);
        generate();
    </script>
@endsection

