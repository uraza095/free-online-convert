@extends('layouts.app', ['title' => ($tool['label'] ?? 'Email Generator') . ' - Free Online Tool', 'platforms' => $platforms])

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

        .genEmail {
            font-weight: 900;
            color: #0f172a;
            word-break: break-word;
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
        <h1 class="genTitle">{{ $tool['label'] ?? 'Email Generator' }}</h1>
        <p class="genSub">Generate sample email addresses for testing forms and UI (not real inboxes).</p>

        <div class="genCard">
            <form id="emForm" class="genGrid" autocomplete="off">
                <div class="genRow2">
                    <input id="emName" class="genField" type="text" placeholder="Name (optional) e.g. john smith">
                    <select id="emDomain" class="genField">
                        <option value="example.com" selected>example.com</option>
                        <option value="mail.com">mail.com</option>
                        <option value="company.test">company.test</option>
                        <option value="demo.org">demo.org</option>
                    </select>
                </div>

                <div class="genRow2">
                    <input id="emCount" class="genField" type="number" inputmode="numeric" min="1" max="20" step="1" value="10" placeholder="How many?">
                    <label class="genField" style="display:flex; gap:10px; align-items:center; font-weight:700; color:#0f172a;">
                        <input id="emPlus" type="checkbox">
                        Plus alias (+tag)
                    </label>
                </div>

                <button id="emGenerate" class="genBtn" type="button">Generate</button>
            </form>

            <div id="emError" class="genError"></div>
            <div id="emResults" class="genResults"></div>
        </div>
    </div>

    <script>
        const emName = document.getElementById("emName");
        const emDomain = document.getElementById("emDomain");
        const emCount = document.getElementById("emCount");
        const emPlus = document.getElementById("emPlus");
        const emErr = document.getElementById("emError");
        const emResults = document.getElementById("emResults");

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

        function normalizeLocal(s) {
            return String(s || "")
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, ".")
                .replace(/^\.+|\.+$/g, "")
                .replace(/\.{2,}/g, ".")
                .slice(0, 32);
        }

        const firstNames = ["alex", "sam", "mia", "noah", "liam", "zoe", "emma", "oliver", "ava", "leo", "ivy", "mason", "luna"];
        const lastNames = ["miller", "khan", "smith", "brown", "jones", "ali", "garcia", "patel", "lee", "nguyen", "wilson", "taylor"];

        function makeEmail(name, domain, usePlus) {
            const base = normalizeLocal(name);
            let local = base;
            if (!local) {
                local = firstNames[getRandomInt(firstNames.length)] + "." + lastNames[getRandomInt(lastNames.length)];
            }
            if (getRandomInt(3) === 0) local += String(10 + getRandomInt(90));
            if (usePlus) local += "+tag" + String(1 + getRandomInt(999));
            return local + "@" + domain;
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

        function render(items) {
            emResults.innerHTML = "";
            for (const e of items) {
                const row = document.createElement("div");
                row.className = "genResultRow";

                const label = document.createElement("div");
                label.className = "genEmail";
                label.textContent = e;

                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "copyBtn";
                btn.textContent = "Copy";
                btn.addEventListener("click", async () => {
                    setError(emErr, "");
                    try {
                        await copyText(e);
                    } catch {
                        setError(emErr, "Could not copy to clipboard.");
                    }
                });

                row.appendChild(label);
                row.appendChild(btn);
                emResults.appendChild(row);
            }
        }

        function generate() {
            setError(emErr, "");
            const count = Number(emCount.value || "10");
            if (!Number.isInteger(count) || count < 1 || count > 20) {
                setError(emErr, "How many must be between 1 and 20.");
                emResults.innerHTML = "";
                return;
            }

            const domain = String(emDomain.value || "example.com").trim();
            if (!/^[a-z0-9.-]+\.[a-z]{2,}$/i.test(domain) && !/\.test$/i.test(domain)) {
                setError(emErr, "Please choose a valid domain.");
                emResults.innerHTML = "";
                return;
            }

            const out = [];
            const seen = new Set();
            const maxIter = 5000;
            let iter = 0;

            while (out.length < count && iter < maxIter) {
                const e = makeEmail(emName.value, domain, emPlus.checked);
                const key = e.toLowerCase();
                if (seen.has(key)) {
                    iter += 1;
                    continue;
                }
                seen.add(key);
                out.push(e);
                iter += 1;
            }

            render(out);
        }

        document.getElementById("emGenerate").addEventListener("click", generate);
        generate();
    </script>
@endsection

