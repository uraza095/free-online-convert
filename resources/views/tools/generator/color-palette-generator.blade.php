@extends('layouts.app', ['title' => ($tool['label'] ?? 'Color Palette Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .genWrap {
            max-width: 900px;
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
            max-width: 720px;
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

        .genRow3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 820px) {
            .genRow3 {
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

        .paletteGrid {
            margin-top: 16px;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
        }

        @media (max-width: 980px) {
            .paletteGrid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 640px) {
            .paletteGrid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .swatch {
            border: 1px solid #eef2f7;
            border-radius: 14px;
            overflow: hidden;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            display: grid;
        }

        .swatchTop {
            height: 110px;
            background: #f8fafc;
        }

        .swatchMeta {
            padding: 10px 12px;
            display: grid;
            gap: 8px;
        }

        .swatchHex {
            font-weight: 900;
            color: #0f172a;
            font-size: 14px;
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
            width: 100%;
        }
    </style>

    <div class="genWrap">
        <h1 class="genTitle">{{ $tool['label'] ?? 'Color Palette Generator' }}</h1>
        <p class="genSub">Generate color palettes with common harmony rules. Click Copy to copy hex values.</p>

        <div class="genCard">
            <form id="cpForm" class="genGrid" autocomplete="off">
                <div class="genRow3">
                    <select id="cpHarmony" class="genField">
                        <option value="random" selected>Random</option>
                        <option value="analogous">Analogous</option>
                        <option value="complementary">Complementary</option>
                        <option value="triadic">Triadic</option>
                    </select>
                    <input id="cpCount" class="genField" type="number" inputmode="numeric" min="2" max="12" step="1" value="5" placeholder="Colors (2-12)">
                    <button id="cpGenerate" class="genBtn" type="button" style="margin-top:0;">Generate</button>
                </div>
            </form>

            <div id="cpError" class="genError"></div>
            <div id="cpPalette" class="paletteGrid"></div>
        </div>
    </div>

    <script>
        const cpHarmony = document.getElementById("cpHarmony");
        const cpCount = document.getElementById("cpCount");
        const cpErr = document.getElementById("cpError");
        const cpPalette = document.getElementById("cpPalette");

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

        function clamp01(x) {
            return Math.max(0, Math.min(1, x));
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

        function randFloat01() {
            return getRandomInt(1000000) / 1000000;
        }

        function hslToRgb(h, s, l) {
            const H = ((h % 360) + 360) % 360;
            const S = clamp01(s);
            const L = clamp01(l);
            const C = (1 - Math.abs(2 * L - 1)) * S;
            const X = C * (1 - Math.abs(((H / 60) % 2) - 1));
            const m = L - C / 2;
            let r1 = 0, g1 = 0, b1 = 0;
            if (H < 60) [r1, g1, b1] = [C, X, 0];
            else if (H < 120) [r1, g1, b1] = [X, C, 0];
            else if (H < 180) [r1, g1, b1] = [0, C, X];
            else if (H < 240) [r1, g1, b1] = [0, X, C];
            else if (H < 300) [r1, g1, b1] = [X, 0, C];
            else [r1, g1, b1] = [C, 0, X];
            const r = Math.round((r1 + m) * 255);
            const g = Math.round((g1 + m) * 255);
            const b = Math.round((b1 + m) * 255);
            return [r, g, b];
        }

        function rgbToHex(r, g, b) {
            const to2 = (n) => String(Math.max(0, Math.min(255, n)).toString(16)).padStart(2, "0");
            return "#" + to2(r) + to2(g) + to2(b);
        }

        function genHues(harmony, count, baseHue) {
            if (harmony === "complementary") {
                const a = baseHue;
                const b = (baseHue + 180) % 360;
                const hues = [];
                for (let i = 0; i < count; i += 1) hues.push(i % 2 === 0 ? a : b);
                return hues;
            }
            if (harmony === "triadic") {
                const h1 = baseHue;
                const h2 = (baseHue + 120) % 360;
                const h3 = (baseHue + 240) % 360;
                const bases = [h1, h2, h3];
                const hues = [];
                for (let i = 0; i < count; i += 1) hues.push(bases[i % 3]);
                return hues;
            }
            if (harmony === "analogous") {
                const span = 40;
                const start = baseHue - span / 2;
                const step = count <= 1 ? 0 : span / (count - 1);
                const hues = [];
                for (let i = 0; i < count; i += 1) hues.push((start + i * step + 360) % 360);
                return hues;
            }
            const hues = [];
            for (let i = 0; i < count; i += 1) hues.push(getRandomInt(360));
            return hues;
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

        function render(colors) {
            cpPalette.innerHTML = "";
            for (const c of colors) {
                const sw = document.createElement("div");
                sw.className = "swatch";

                const top = document.createElement("div");
                top.className = "swatchTop";
                top.style.background = c;

                const meta = document.createElement("div");
                meta.className = "swatchMeta";

                const hex = document.createElement("div");
                hex.className = "swatchHex";
                hex.textContent = c.toUpperCase();

                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "copyBtn";
                btn.textContent = "Copy";
                btn.addEventListener("click", async () => {
                    setError(cpErr, "");
                    try {
                        await copyText(c.toUpperCase());
                    } catch {
                        setError(cpErr, "Could not copy to clipboard.");
                    }
                });

                meta.appendChild(hex);
                meta.appendChild(btn);
                sw.appendChild(top);
                sw.appendChild(meta);
                cpPalette.appendChild(sw);
            }
        }

        function generate() {
            setError(cpErr, "");
            const count = Number(cpCount.value || "5");
            if (!Number.isInteger(count) || count < 2 || count > 12) {
                setError(cpErr, "Colors must be between 2 and 12.");
                cpPalette.innerHTML = "";
                return;
            }

            const baseHue = getRandomInt(360);
            const hues = genHues(cpHarmony.value, count, baseHue);
            const colors = [];
            for (let i = 0; i < hues.length; i += 1) {
                const h = hues[i];
                const s = 0.62 + randFloat01() * 0.18;
                const l = 0.46 + randFloat01() * 0.14;
                const [r, g, b] = hslToRgb(h, s, l);
                colors.push(rgbToHex(r, g, b));
            }
            render(colors);
        }

        document.getElementById("cpGenerate").addEventListener("click", generate);
        generate();
    </script>
@endsection

