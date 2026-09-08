@extends('layouts.app', ['title' => ($tool['label'] ?? 'Color Mixer') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="cmWrap">
        <div class="cmGrid">
            <div class="cmCard cmLeft">
                <div class="cmTitle">Mix Colors</div>
                <div class="cmSub">Choose 2–4 colors, select a blend mode, then adjust ratios to get your final color.</div>

                <div class="cmBlock">
                    <div class="cmBlockTitle">Number of Colors</div>
                    <div class="cmToggleRow" id="cmCountRow">
                        <button type="button" class="cmChip cmChipOn" data-count="2">2 Colors</button>
                        <button type="button" class="cmChip" data-count="3">3 Colors</button>
                        <button type="button" class="cmChip" data-count="4">4 Colors</button>
                    </div>
                </div>

                <div class="cmBlock">
                    <div class="cmBlockTitle">Colors</div>
                    <div class="cmColors" id="cmColors"></div>
                </div>

                <div class="cmBlock">
                    <div class="cmBlockTitle">Blend Mode</div>
                    <div class="cmModeGrid" id="cmModes"></div>
                </div>

                <div class="cmBlock">
                    <div class="cmBlockTitle">Mixing Ratios</div>
                    <div class="cmRatios" id="cmRatios"></div>
                    <div class="cmQuick" id="cmQuick"></div>
                </div>

                <div class="cmBtnRow">
                    <button type="button" class="cmBtn cmBtnPrimary" id="cmMix">Mix Colors</button>
                    <button type="button" class="cmBtn cmBtnGhost" id="cmReset">Reset</button>
                </div>

                <div id="cmError" class="cmError" aria-live="polite"></div>
            </div>

            <div class="cmCard cmRight">
                <div class="cmRightTitle">Mixed Color Result</div>

                <div class="cmPreview" id="cmPreview">
                    <div class="cmPreviewSw" id="cmSw"></div>
                    <button type="button" class="cmPreviewBtn" id="cmCopyAllTop">Copy All</button>
                </div>

                <div class="cmOutGrid">
                    <div class="cmOutBox">
                        <div class="cmOutK">HEX</div>
                        <div class="cmOutV" id="cmHex">#000000</div>
                        <button type="button" class="cmCopyBtn" data-copy="hex">Copy</button>
                    </div>
                    <div class="cmOutBox">
                        <div class="cmOutK">RGB</div>
                        <div class="cmOutV" id="cmRgb">0, 0, 0</div>
                        <button type="button" class="cmCopyBtn" data-copy="rgb">Copy</button>
                    </div>
                    <div class="cmOutBox">
                        <div class="cmOutK">HSL</div>
                        <div class="cmOutV" id="cmHsl">0°, 0%, 0%</div>
                        <button type="button" class="cmCopyBtn" data-copy="hsl">Copy</button>
                    </div>
                    <div class="cmOutBox">
                        <div class="cmOutK">Mode</div>
                        <div class="cmOutV" id="cmModeOut">Normal</div>
                        <button type="button" class="cmCopyBtn" data-copy="mode">Copy</button>
                    </div>
                </div>

                <div class="cmExplain" id="cmExplain"></div>

                <div class="cmInfo">
                    <div class="cmInfoTitle">Understanding color mixing</div>
                    <div class="cmInfoP">
                        Digital color mixing is additive: combining colors generally increases brightness compared to pigment mixing (subtractive) where mixtures tend to darken.
                        Use ratios to control each color’s influence and blend modes to control how channels interact.
                    </div>

                    <div class="cmInfoTitle">Blend modes explained</div>
                    <div class="cmInfoP">
                        Normal averages colors based on ratios. Multiply darkens, Screen lightens, and Overlay combines both for contrast.
                        Difference and Exclusion highlight channel differences, while Darken/Lighten keep the darker/lighter channels.
                    </div>

                    <div class="cmInfoTitle">Color formats</div>
                    <ul class="cmInfoList">
                        <li><strong>HEX</strong> for web/CSS (example: #FF0000)</li>
                        <li><strong>RGB</strong> for digital screens (0–255 per channel)</li>
                        <li><strong>HSL</strong> for hue/saturation/lightness adjustments</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <style>
        .cmWrap { max-width: 1200px; margin: 10px auto 0 auto; }
        .cmGrid { display: grid; grid-template-columns: 340px 1fr; gap: 18px; align-items: start; }
        @media (max-width: 980px) { .cmGrid { grid-template-columns: 1fr; } }

        .cmCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
        }

        .cmTitle { font-weight: 900; font-size: 22px; color: #0f172a; letter-spacing: -0.02em; }
        .cmSub { margin-top: 6px; color: #64748b; font-weight: 700; font-size: 13px; line-height: 1.6; }

        .cmBlock { margin-top: 16px; }
        .cmBlockTitle { font-weight: 900; font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b; margin-bottom: 10px; }

        .cmToggleRow { display: flex; gap: 10px; flex-wrap: wrap; }
        .cmChip {
            height: 34px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #0f172a;
            font-weight: 900;
            cursor: pointer;
        }
        .cmChipOn { background: #2563eb; border-color: #2563eb; color: #ffffff; }

        .cmColors { display: grid; gap: 12px; }
        .cmColorRow { display: grid; grid-template-columns: 70px 1fr 44px; gap: 10px; align-items: center; }
        .cmLabel { font-weight: 900; color: #334155; font-size: 13px; }
        .cmText {
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            padding: 11px 12px;
            font-size: 14px;
            background: #f8fafc;
            outline: none;
            width: 100%;
        }
        .cmText:focus { border-color: rgba(37, 99, 235, 0.35); box-shadow: 0 12px 30px rgba(37, 99, 235, 0.14); background: #ffffff; }
        .cmPicker {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 1px solid #dbe4ee;
            padding: 0;
            background: #ffffff;
            cursor: pointer;
        }

        .cmModeGrid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .cmModeBtn {
            height: 40px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #0f172a;
            font-weight: 900;
            cursor: pointer;
            font-size: 13px;
        }
        .cmModeBtnOn { border-color: rgba(99, 102, 241, 0.35); box-shadow: 0 10px 24px rgba(99, 102, 241, 0.14); background: #eef2ff; color: #312e81; }

        .cmRatios { display: grid; gap: 12px; }
        .cmRatioRow { display: grid; grid-template-columns: 70px 1fr 56px; gap: 10px; align-items: center; }
        .cmPct { text-align: right; font-weight: 900; color: #0f172a; }
        .cmRange {
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
            background: transparent;
            height: 22px;
        }
        .cmRange::-webkit-slider-runnable-track { height: 8px; border-radius: 999px; background: #eef2f7; }
        .cmRange::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.10);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.18);
            margin-top: -5px;
        }
        .cmRange::-moz-range-track { height: 8px; border-radius: 999px; background: #eef2f7; }
        .cmRange::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.10);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.18);
        }

        .cmQuick { margin-top: 10px; display: flex; gap: 8px; flex-wrap: wrap; }
        .cmQuickBtn {
            height: 30px;
            padding: 0 10px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            font-weight: 900;
            cursor: pointer;
            color: #334155;
            font-size: 12px;
        }

        .cmBtnRow { margin-top: 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .cmBtn { height: 50px; border-radius: 12px; font-weight: 900; font-size: 15px; cursor: pointer; border: 1px solid transparent; }
        .cmBtnPrimary { background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%); color: #ffffff; box-shadow: 0 14px 30px rgba(37, 99, 235, 0.22); }
        .cmBtnGhost { background: #ffffff; border-color: #dbe4ee; color: #334155; }

        .cmError {
            display: none;
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 700;
        }

        .cmRightTitle { font-weight: 900; font-size: 18px; color: #0f172a; }
        .cmPreview { margin-top: 14px; border-radius: 16px; border: 1px solid #e2e8f0; overflow: hidden; background: #ffffff; }
        .cmPreviewSw { height: 160px; width: 100%; background: #000000; }
        .cmPreviewBtn {
            width: 100%;
            height: 44px;
            border: 0;
            background: #0f172a;
            color: #ffffff;
            font-weight: 900;
            cursor: pointer;
        }

        .cmOutGrid { margin-top: 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .cmOutBox { border: 1px solid #eef2f7; border-radius: 14px; padding: 14px; background: #f8fafc; text-align: center; }
        .cmOutK { color: #64748b; font-weight: 900; font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; }
        .cmOutV { margin-top: 8px; font-weight: 900; color: #0f172a; font-size: 18px; letter-spacing: -0.01em; }
        .cmCopyBtn { margin-top: 12px; border-radius: 12px; height: 38px; padding: 0 14px; font-weight: 900; border: 0; background: #6366f1; color: #ffffff; cursor: pointer; }

        .cmExplain { margin-top: 14px; border: 1px solid #eef2f7; background: #ffffff; border-radius: 14px; padding: 12px; color: #334155; font-weight: 700; font-size: 13px; line-height: 1.6; }

        .cmInfo { margin-top: 18px; border-top: 1px solid #eef2f7; padding-top: 16px; }
        .cmInfoTitle { font-weight: 900; color: #0f172a; margin-top: 12px; }
        .cmInfoP { margin-top: 8px; color: #334155; font-weight: 700; font-size: 13px; line-height: 1.7; }
        .cmInfoList { margin-top: 10px; padding-left: 18px; }
        .cmInfoList li { margin: 8px 0; color: #0f172a; font-weight: 700; font-size: 13px; }
        .cmInfoList strong { font-weight: 900; }
    </style>

    <script>
        (function () {
            const modes = [
                { key: "normal", label: "Normal" },
                { key: "multiply", label: "Multiply" },
                { key: "screen", label: "Screen" },
                { key: "overlay", label: "Overlay" },
                { key: "softlight", label: "Soft Light" },
                { key: "hardlight", label: "Hard Light" },
                { key: "colordodge", label: "Color Dodge" },
                { key: "colorburn", label: "Color Burn" },
                { key: "darken", label: "Darken" },
                { key: "lighten", label: "Lighten" },
                { key: "difference", label: "Difference" },
                { key: "exclusion", label: "Exclusion" },
            ];

            const defaultHex = ["#FF0000", "#0000FF", "#00C853", "#FFCC00"];

            const state = {
                count: 2,
                mode: "normal",
                colors: [
                    { hex: defaultHex[0], w: 50 },
                    { hex: defaultHex[1], w: 50 },
                    { hex: defaultHex[2], w: 0 },
                    { hex: defaultHex[3], w: 0 },
                ],
            };

            const elColors = document.getElementById("cmColors");
            const elModes = document.getElementById("cmModes");
            const elRatios = document.getElementById("cmRatios");
            const elQuick = document.getElementById("cmQuick");
            const elError = document.getElementById("cmError");

            const outHex = document.getElementById("cmHex");
            const outRgb = document.getElementById("cmRgb");
            const outHsl = document.getElementById("cmHsl");
            const outMode = document.getElementById("cmModeOut");
            const outExplain = document.getElementById("cmExplain");
            const sw = document.getElementById("cmSw");

            function showError(message) {
                elError.textContent = message || "";
                elError.style.display = message ? "block" : "none";
            }

            function clamp(n, min, max) {
                if (!Number.isFinite(n)) return NaN;
                return Math.min(max, Math.max(min, n));
            }

            function pad2(s) {
                return s.length === 1 ? "0" + s : s;
            }

            function rgbToHex(r, g, b) {
                const rr = pad2(clamp(Math.round(r), 0, 255).toString(16).toUpperCase());
                const gg = pad2(clamp(Math.round(g), 0, 255).toString(16).toUpperCase());
                const bb = pad2(clamp(Math.round(b), 0, 255).toString(16).toUpperCase());
                return "#" + rr + gg + bb;
            }

            function hexToRgb(hex) {
                const h = String(hex || "").trim();
                let s = h.startsWith("#") ? h.slice(1) : h;
                if (s.length === 3) {
                    s = s[0] + s[0] + s[1] + s[1] + s[2] + s[2];
                }
                if (!/^[0-9a-fA-F]{6}$/.test(s)) return null;
                const r = parseInt(s.slice(0, 2), 16);
                const g = parseInt(s.slice(2, 4), 16);
                const b = parseInt(s.slice(4, 6), 16);
                return { r, g, b };
            }

            function rgbToHsl(r, g, b) {
                const rr = clamp(r / 255, 0, 1);
                const gg = clamp(g / 255, 0, 1);
                const bb = clamp(b / 255, 0, 1);
                const max = Math.max(rr, gg, bb);
                const min = Math.min(rr, gg, bb);
                const d = max - min;
                let h = 0;
                let s = 0;
                const l = (max + min) / 2;

                if (d !== 0) {
                    s = d / (1 - Math.abs(2 * l - 1));
                    if (max === rr) h = ((gg - bb) / d) % 6;
                    else if (max === gg) h = (bb - rr) / d + 2;
                    else h = (rr - gg) / d + 4;
                    h = Math.round(h * 60);
                    if (h < 0) h += 360;
                }

                return { h: h, s: Math.round(s * 100), l: Math.round(l * 100) };
            }

            function hslToRgb(h, s, l) {
                const hh = ((h % 360) + 360) % 360;
                const ss = clamp(s / 100, 0, 1);
                const ll = clamp(l / 100, 0, 1);

                const c = (1 - Math.abs(2 * ll - 1)) * ss;
                const x = c * (1 - Math.abs(((hh / 60) % 2) - 1));
                const m = ll - c / 2;

                let r1 = 0, g1 = 0, b1 = 0;
                if (hh < 60) { r1 = c; g1 = x; b1 = 0; }
                else if (hh < 120) { r1 = x; g1 = c; b1 = 0; }
                else if (hh < 180) { r1 = 0; g1 = c; b1 = x; }
                else if (hh < 240) { r1 = 0; g1 = x; b1 = c; }
                else if (hh < 300) { r1 = x; g1 = 0; b1 = c; }
                else { r1 = c; g1 = 0; b1 = x; }

                return { r: Math.round((r1 + m) * 255), g: Math.round((g1 + m) * 255), b: Math.round((b1 + m) * 255) };
            }

            function parseColor(str) {
                const raw = String(str || "").trim();
                if (raw === "") return null;

                const h = raw.toLowerCase();
                if (h.startsWith("rgb")) {
                    const m = raw.match(/rgb\s*\(\s*([0-9.]+)\s*,\s*([0-9.]+)\s*,\s*([0-9.]+)\s*\)/i);
                    if (!m) return null;
                    const r = clamp(toNumber(m[1]), 0, 255);
                    const g = clamp(toNumber(m[2]), 0, 255);
                    const b = clamp(toNumber(m[3]), 0, 255);
                    if (!Number.isFinite(r) || !Number.isFinite(g) || !Number.isFinite(b)) return null;
                    return { r: Math.round(r), g: Math.round(g), b: Math.round(b) };
                }

                if (h.startsWith("hsl")) {
                    const m = raw.match(/hsl\s*\(\s*([0-9.]+)\s*,\s*([0-9.]+)%\s*,\s*([0-9.]+)%\s*\)/i);
                    if (!m) return null;
                    const hh = toNumber(m[1]);
                    const ss = clamp(toNumber(m[2]), 0, 100);
                    const ll = clamp(toNumber(m[3]), 0, 100);
                    if (!Number.isFinite(hh) || !Number.isFinite(ss) || !Number.isFinite(ll)) return null;
                    return hslToRgb(hh, ss, ll);
                }

                if (/^[0-9a-fA-F]{6}$/.test(raw)) return hexToRgb("#" + raw);
                if (/^[0-9a-fA-F]{3}$/.test(raw)) return hexToRgb("#" + raw);

                return hexToRgb(raw);
            }

            function srgb(n) {
                return clamp(n, 0, 1);
            }

            function blendChannel(b, s, mode) {
                const base = srgb(b);
                const src = srgb(s);

                if (mode === "normal") return src;
                if (mode === "multiply") return base * src;
                if (mode === "screen") return 1 - (1 - base) * (1 - src);
                if (mode === "overlay") return base < 0.5 ? (2 * base * src) : (1 - 2 * (1 - base) * (1 - src));
                if (mode === "hardlight") return src < 0.5 ? (2 * base * src) : (1 - 2 * (1 - base) * (1 - src));
                if (mode === "darken") return Math.min(base, src);
                if (mode === "lighten") return Math.max(base, src);
                if (mode === "difference") return Math.abs(base - src);
                if (mode === "exclusion") return base + src - 2 * base * src;
                if (mode === "colordodge") return src >= 1 ? 1 : Math.min(1, base / (1 - src));
                if (mode === "colorburn") return src <= 0 ? 0 : 1 - Math.min(1, (1 - base) / src);
                if (mode === "softlight") {
                    if (src < 0.5) return base - (1 - 2 * src) * base * (1 - base);
                    const d = base <= 0.25 ? (((16 * base - 12) * base + 4) * base) : Math.sqrt(base);
                    return base + (2 * src - 1) * (d - base);
                }
                return src;
            }

            function blendRgb(baseRgb, srcRgb, mode) {
                const br = baseRgb.r / 255, bg = baseRgb.g / 255, bb = baseRgb.b / 255;
                const sr = srcRgb.r / 255, sg = srcRgb.g / 255, sb = srcRgb.b / 255;
                const rr = blendChannel(br, sr, mode);
                const gg = blendChannel(bg, sg, mode);
                const bb2 = blendChannel(bb, sb, mode);
                return { r: Math.round(rr * 255), g: Math.round(gg * 255), b: Math.round(bb2 * 255) };
            }

            function lerp(a, b, t) {
                return a + (b - a) * t;
            }

            function mixColors() {
                const active = state.colors.slice(0, state.count);
                const weights = active.map((c) => clamp(toNumber(c.w), 0, 100));
                const sum = weights.reduce((s, w) => s + (Number.isFinite(w) ? w : 0), 0);
                if (!(sum > 0)) return { error: "Please set at least one ratio above 0%." };

                const rgbs = [];
                for (let i = 0; i < active.length; i++) {
                    const rgb = parseColor(active[i].hex);
                    if (!rgb) return { error: "Please enter valid colors (HEX like #FF0000, rgb(...), or hsl(...))." };
                    rgbs.push(rgb);
                }

                let composite = rgbs[0];
                let total = weights[0];

                for (let i = 1; i < rgbs.length; i++) {
                    const w = weights[i];
                    if (!(w > 0)) continue;
                    const alpha = w / (total + w);
                    const blended = blendRgb(composite, rgbs[i], state.mode);
                    composite = {
                        r: Math.round(lerp(composite.r, blended.r, alpha)),
                        g: Math.round(lerp(composite.g, blended.g, alpha)),
                        b: Math.round(lerp(composite.b, blended.b, alpha)),
                    };
                    total += w;
                }

                const hex = rgbToHex(composite.r, composite.g, composite.b);
                const hsl = rgbToHsl(composite.r, composite.g, composite.b);
                return {
                    rgb: composite,
                    hex,
                    hsl,
                    weights: weights.map((w) => Math.round((w / sum) * 100)),
                };
            }

            function renderOutputs() {
                showError("");
                const res = mixColors();
                if (res.error) {
                    showError(res.error);
                    return;
                }

                outHex.textContent = res.hex;
                outRgb.textContent = `${res.rgb.r}, ${res.rgb.g}, ${res.rgb.b}`;
                outHsl.textContent = `${res.hsl.h}°, ${res.hsl.s}%, ${res.hsl.l}%`;
                outMode.textContent = modes.find((m) => m.key === state.mode)?.label || "Normal";
                sw.style.background = res.hex;

                const parts = [];
                for (let i = 0; i < state.count; i++) {
                    const w = state.colors[i].w;
                    parts.push(`${state.colors[i].hex.toUpperCase()} (${nf.format(w)}%)`);
                }
                outExplain.textContent = `${parts.join(" + ")} → ${res.hex} using ${outMode.textContent} mode`;
            }

            function setCount(n) {
                state.count = n;
                if (n === 2) { state.colors[0].w = 50; state.colors[1].w = 50; state.colors[2].w = 0; state.colors[3].w = 0; }
                if (n === 3) { state.colors[0].w = 34; state.colors[1].w = 33; state.colors[2].w = 33; state.colors[3].w = 0; }
                if (n === 4) { state.colors[0].w = 25; state.colors[1].w = 25; state.colors[2].w = 25; state.colors[3].w = 25; }
                renderAll();
            }

            function setMode(key) {
                state.mode = key;
                renderModes();
                renderOutputs();
            }

            function normalizeWeights(changedIndex, nextValue) {
                const n = state.count;
                const v = clamp(Math.round(nextValue), 0, 100);
                const others = [];
                for (let i = 0; i < n; i++) if (i !== changedIndex) others.push(i);

                const remaining = 100 - v;
                const oldOtherSum = others.reduce((s, i) => s + clamp(toNumber(state.colors[i].w), 0, 100), 0);

                state.colors[changedIndex].w = v;
                if (others.length === 0) return;

                if (!(oldOtherSum > 0)) {
                    const each = Math.floor(remaining / others.length);
                    let left = remaining - each * others.length;
                    for (const i of others) {
                        state.colors[i].w = each + (left > 0 ? 1 : 0);
                        if (left > 0) left -= 1;
                    }
                    return;
                }

                let assigned = 0;
                for (let idx = 0; idx < others.length; idx++) {
                    const i = others[idx];
                    if (idx === others.length - 1) {
                        state.colors[i].w = remaining - assigned;
                    } else {
                        const proportion = clamp(toNumber(state.colors[i].w), 0, 100) / oldOtherSum;
                        const w = Math.floor(remaining * proportion);
                        state.colors[i].w = w;
                        assigned += w;
                    }
                }
            }

            function renderCount() {
                const row = document.getElementById("cmCountRow");
                row.querySelectorAll(".cmChip").forEach((b) => {
                    const c = Number(b.getAttribute("data-count"));
                    b.classList.toggle("cmChipOn", c === state.count);
                });
            }

            function renderColors() {
                elColors.innerHTML = "";
                for (let i = 0; i < 4; i++) {
                    const active = i < state.count;
                    const row = document.createElement("div");
                    row.className = "cmColorRow";
                    row.style.display = active ? "" : "none";
                    row.innerHTML = `
                        <div class="cmLabel">Color ${i + 1}</div>
                        <input class="cmText" data-i="${i}" value="${state.colors[i].hex}" />
                        <input class="cmPicker" data-i="${i}" type="color" value="${state.colors[i].hex}" />
                    `;
                    elColors.appendChild(row);
                }

                elColors.querySelectorAll(".cmText").forEach((input) => {
                    input.addEventListener("input", function () {
                        const i = Number(input.getAttribute("data-i"));
                        const rgb = parseColor(input.value);
                        if (!rgb) {
                            showError("Please enter valid colors (HEX like #FF0000, rgb(...), or hsl(...)).");
                            return;
                        }
                        showError("");
                        const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
                        state.colors[i].hex = hex;
                        const picker = elColors.querySelector(`.cmPicker[data-i="${i}"]`);
                        if (picker) picker.value = hex;
                        renderOutputs();
                    });
                });

                elColors.querySelectorAll(".cmPicker").forEach((picker) => {
                    picker.addEventListener("input", function () {
                        const i = Number(picker.getAttribute("data-i"));
                        const hex = String(picker.value || "").toUpperCase();
                        state.colors[i].hex = hex;
                        const input = elColors.querySelector(`.cmText[data-i="${i}"]`);
                        if (input) input.value = hex;
                        renderOutputs();
                    });
                });
            }

            function renderModes() {
                elModes.innerHTML = "";
                for (const m of modes) {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "cmModeBtn" + (m.key === state.mode ? " cmModeBtnOn" : "");
                    btn.textContent = m.label;
                    btn.addEventListener("click", function () {
                        setMode(m.key);
                    });
                    elModes.appendChild(btn);
                }
            }

            function renderRatios() {
                elRatios.innerHTML = "";
                for (let i = 0; i < state.count; i++) {
                    const row = document.createElement("div");
                    row.className = "cmRatioRow";
                    row.innerHTML = `
                        <div class="cmLabel">Color ${i + 1}</div>
                        <input class="cmRange" data-i="${i}" type="range" min="0" max="100" step="1" value="${state.colors[i].w}">
                        <div class="cmPct" id="cmPct${i}">${state.colors[i].w}%</div>
                    `;
                    elRatios.appendChild(row);
                }

                elRatios.querySelectorAll(".cmRange").forEach((range) => {
                    range.addEventListener("input", function () {
                        const i = Number(range.getAttribute("data-i"));
                        normalizeWeights(i, toNumber(range.value));
                        renderRatios();
                        renderOutputs();
                    });
                });
            }

            function renderQuick() {
                elQuick.innerHTML = "";
                const equal = document.createElement("button");
                equal.type = "button";
                equal.className = "cmQuickBtn";
                equal.textContent = "Equal";
                equal.addEventListener("click", function () {
                    if (state.count === 2) { state.colors[0].w = 50; state.colors[1].w = 50; }
                    if (state.count === 3) { state.colors[0].w = 34; state.colors[1].w = 33; state.colors[2].w = 33; }
                    if (state.count === 4) { state.colors[0].w = 25; state.colors[1].w = 25; state.colors[2].w = 25; state.colors[3].w = 25; }
                    renderRatios();
                    renderOutputs();
                });
                elQuick.appendChild(equal);

                if (state.count === 2) {
                    const b1 = document.createElement("button");
                    b1.type = "button";
                    b1.className = "cmQuickBtn";
                    b1.textContent = "70 / 30";
                    b1.addEventListener("click", function () {
                        state.colors[0].w = 70; state.colors[1].w = 30;
                        renderRatios(); renderOutputs();
                    });
                    const b2 = document.createElement("button");
                    b2.type = "button";
                    b2.className = "cmQuickBtn";
                    b2.textContent = "30 / 70";
                    b2.addEventListener("click", function () {
                        state.colors[0].w = 30; state.colors[1].w = 70;
                        renderRatios(); renderOutputs();
                    });
                    elQuick.appendChild(b1);
                    elQuick.appendChild(b2);
                }
            }

            async function copyText(text) {
                if (!text) return false;
                try {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        await navigator.clipboard.writeText(text);
                        return true;
                    }
                } catch (e) {}

                try {
                    const textarea = document.createElement("textarea");
                    textarea.value = text;
                    textarea.setAttribute("readonly", "readonly");
                    textarea.style.position = "fixed";
                    textarea.style.opacity = "0";
                    document.body.appendChild(textarea);
                    textarea.select();
                    const ok = document.execCommand("copy");
                    document.body.removeChild(textarea);
                    return ok;
                } catch (e) {
                    return false;
                }
            }

            function wireCopyButtons() {
                document.querySelectorAll(".cmCopyBtn").forEach((btn) => {
                    btn.addEventListener("click", async function () {
                        const key = String(btn.getAttribute("data-copy") || "");
                        let text = "";
                        if (key === "hex") text = outHex.textContent || "";
                        if (key === "rgb") text = outRgb.textContent || "";
                        if (key === "hsl") text = outHsl.textContent || "";
                        if (key === "mode") text = outMode.textContent || "";
                        const ok = await copyText(text);
                        if (ok) {
                            const prev = btn.textContent;
                            btn.textContent = "Copied";
                            setTimeout(() => (btn.textContent = prev), 1200);
                        }
                    });
                });

                document.getElementById("cmCopyAllTop").addEventListener("click", async function () {
                    const text = [
                        `HEX: ${outHex.textContent || ""}`,
                        `RGB: ${outRgb.textContent || ""}`,
                        `HSL: ${outHsl.textContent || ""}`,
                        `Mode: ${outMode.textContent || ""}`,
                    ].join(" | ");
                    const ok = await copyText(text);
                    if (ok) {
                        const btn = document.getElementById("cmCopyAllTop");
                        btn.textContent = "Copied";
                        setTimeout(() => (btn.textContent = "Copy All"), 1200);
                    }
                });
            }

            function renderAll() {
                renderCount();
                renderColors();
                renderModes();
                renderRatios();
                renderQuick();
                renderOutputs();
            }

            document.getElementById("cmCountRow").addEventListener("click", function (e) {
                const btn = e.target.closest("button[data-count]");
                if (!btn) return;
                const n = Number(btn.getAttribute("data-count"));
                if (n === 2 || n === 3 || n === 4) setCount(n);
            });

            document.getElementById("cmMix").addEventListener("click", function () {
                renderOutputs();
            });

            document.getElementById("cmReset").addEventListener("click", function () {
                state.count = 2;
                state.mode = "normal";
                state.colors = [
                    { hex: defaultHex[0], w: 50 },
                    { hex: defaultHex[1], w: 50 },
                    { hex: defaultHex[2], w: 0 },
                    { hex: defaultHex[3], w: 0 },
                ];
                showError("");
                renderAll();
            });

            wireCopyButtons();
            renderAll();
        })();
    </script>
@endsection

