@extends('layouts.app', ['title' => ($tool['label'] ?? 'Color Palette Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="cpgWrap" data-base="{{ $initialBase ?? '' }}">
        <div class="cpgGrid">
            <div class="cpgCard cpgLeft">
                <div class="cpgTip">
                    <div class="cpgTipIcon" aria-hidden="true">✦</div>
                    <div class="cpgTipText">Tip: Use the color picker or enter hex codes directly for precise control.</div>
                </div>

                <div class="cpgBlock">
                    <div class="cpgLabel">Base Color</div>
                    <div class="cpgBasePickerRow">
                        <input id="cpgPicker" class="cpgPicker" type="color" value="#8B5CF6">
                        <input id="cpgHex" class="cpgInput" type="text" spellcheck="false" autocomplete="off" value="#8B5CF6">
                    </div>
                </div>

                <div class="cpgBlock">
                    <div class="cpgLabel">Color Harmony</div>
                    <select id="cpgHarmony" class="cpgSelect">
                        <option value="monochromatic" selected>Monochromatic</option>
                        <option value="analogous">Analogous</option>
                        <option value="complementary">Complementary</option>
                        <option value="split-complementary">Split Complementary</option>
                        <option value="triadic">Triadic</option>
                        <option value="tetradic">Tetradic</option>
                        <option value="square">Square</option>
                    </select>
                </div>

                <div class="cpgBlock">
                    <div class="cpgLabel">Number of Colors</div>
                    <select id="cpgCount" class="cpgSelect">
                        <option value="3">3 Colors</option>
                        <option value="4">4 Colors</option>
                        <option value="5" selected>5 Colors</option>
                        <option value="6">6 Colors</option>
                        <option value="7">7 Colors</option>
                        <option value="8">8 Colors</option>
                    </select>
                </div>

                <div class="cpgBlock">
                    <div class="cpgLabelRow">
                        <div class="cpgLabel">Saturation Range</div>
                        <div class="cpgVal" id="cpgSatVal">70%</div>
                    </div>
                    <input id="cpgSat" class="cpgRange" type="range" min="0" max="100" step="1" value="70">
                </div>

                <div class="cpgBlock">
                    <div class="cpgLabelRow">
                        <div class="cpgLabel">Lightness Range</div>
                        <div class="cpgVal" id="cpgLightVal">50%</div>
                    </div>
                    <input id="cpgLight" class="cpgRange" type="range" min="0" max="100" step="1" value="50">
                </div>

                <div class="cpgBtnRow">
                    <button type="button" class="cpgBtn cpgBtnPrimary" id="cpgGenerate">Generate Palette</button>
                    <button type="button" class="cpgBtn cpgBtnGhost" id="cpgRandomize">Randomize</button>
                </div>

                <button type="button" class="cpgReset" id="cpgReset">Reset</button>
                <div id="cpgError" class="cpgError" aria-live="polite"></div>
            </div>

            <div class="cpgCard cpgRight">
                <div class="cpgRightTop">
                    <div class="cpgRightTitle">Your Color Palette</div>
                    <div class="cpgBadge">Generated</div>
                </div>

                <div class="cpgStrip" id="cpgStrip"></div>

                <div class="cpgCards" id="cpgCards"></div>

                <div class="cpgInsights">
                    <div class="cpgInsightsTitle">Smart insights</div>
                    <div class="cpgInsightRow">
                        <span class="cpgCheck" aria-hidden="true">✓</span>
                        <div class="cpgInsightText" id="cpgInsight1">Created a cohesive monochromatic palette.</div>
                    </div>
                    <div class="cpgInsightRow">
                        <span class="cpgCheck" aria-hidden="true">✓</span>
                        <div class="cpgInsightText" id="cpgInsight2">All colors are mathematically harmonious and work well together.</div>
                    </div>
                    <div class="cpgInsightRow">
                        <span class="cpgCheck" aria-hidden="true">✓</span>
                        <div class="cpgInsightText" id="cpgInsight3">Copy individual colors or export the entire palette for your projects.</div>
                    </div>
                </div>

                <div class="cpgBottomBtns">
                    <button type="button" class="cpgWideBtn" id="cpgCopyPalette">Copy Palette</button>
                    <button type="button" class="cpgWideBtn" id="cpgShare">Share</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .cpgWrap { max-width: 1160px; margin: 10px auto 0 auto; }
        .cpgGrid { display: grid; grid-template-columns: 420px 1fr; gap: 18px; align-items: start; }
        @media (max-width: 980px) { .cpgGrid { grid-template-columns: 1fr; } }

        .cpgCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
        }

        .cpgTip {
            display: grid;
            grid-template-columns: 40px 1fr;
            gap: 12px;
            align-items: center;
            padding: 12px;
            border-radius: 14px;
            border-left: 4px solid #8b5cf6;
            background: #f5f3ff;
        }
        .cpgTipIcon { width: 40px; height: 40px; border-radius: 12px; background: #ede9fe; display: grid; place-items: center; color: #6d28d9; font-weight: 900; }
        .cpgTipText { color: #5b21b6; font-weight: 800; font-size: 13px; line-height: 1.5; }

        .cpgBlock { margin-top: 18px; }
        .cpgLabel { font-weight: 900; color: #0f172a; margin-bottom: 10px; }
        .cpgLabelRow { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; }
        .cpgVal { font-weight: 900; color: #64748b; }

        .cpgBasePickerRow { display: grid; grid-template-columns: 90px 1fr; gap: 12px; align-items: center; }
        .cpgPicker { width: 90px; height: 52px; border-radius: 14px; border: 1px solid #dbe4ee; padding: 0; background: #ffffff; cursor: pointer; }
        .cpgInput, .cpgSelect {
            width: 100%;
            border: 1px solid #dbe4ee;
            border-radius: 14px;
            padding: 14px 14px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
            color: #0f172a;
            font-weight: 800;
        }
        .cpgInput:focus, .cpgSelect:focus { border-color: rgba(139, 92, 246, 0.38); box-shadow: 0 12px 30px rgba(139, 92, 246, 0.14); }

        .cpgRange {
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
            background: transparent;
            height: 26px;
        }
        .cpgRange:focus { outline: none; }
        .cpgRange::-webkit-slider-runnable-track { height: 8px; border-radius: 999px; background: #eef2f7; }
        .cpgRange::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.10);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.18);
            margin-top: -5px;
        }
        .cpgRange::-moz-range-track { height: 8px; border-radius: 999px; background: #eef2f7; }
        .cpgRange::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.10);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.18);
        }

        .cpgBtnRow { margin-top: 16px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media (max-width: 520px) { .cpgBtnRow { grid-template-columns: 1fr; } }
        .cpgBtn { height: 50px; border-radius: 12px; font-weight: 900; font-size: 15px; cursor: pointer; border: 1px solid transparent; }
        .cpgBtnPrimary { background: linear-gradient(135deg, #8b5cf6 0%, #4f46e5 100%); color: #ffffff; box-shadow: 0 14px 30px rgba(79, 70, 229, 0.22); }
        .cpgBtnGhost { background: #ffffff; border-color: #dbe4ee; color: #334155; }

        .cpgReset { margin-top: 12px; width: 120px; height: 40px; border-radius: 12px; border: 1px solid #dbe4ee; background: #ffffff; color: #334155; font-weight: 900; cursor: pointer; }

        .cpgError {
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

        .cpgRightTop { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .cpgRightTitle { font-weight: 900; font-size: 20px; color: #0f172a; letter-spacing: -0.01em; }
        .cpgBadge { background: #f5f3ff; border: 1px solid #ede9fe; color: #6d28d9; border-radius: 999px; padding: 6px 10px; font-weight: 900; font-size: 12px; }

        .cpgStrip {
            margin-top: 14px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #ffffff;
            padding: 14px;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
        }
        @media (max-width: 700px) { .cpgStrip { grid-template-columns: repeat(3, 1fr); } }
        .cpgChip {
            border-radius: 14px;
            padding: 14px 10px;
            text-align: center;
            font-weight: 900;
            color: rgba(255,255,255,0.92);
            cursor: pointer;
            border: 1px solid rgba(15, 23, 42, 0.12);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.10);
            position: relative;
            overflow: hidden;
        }
        .cpgChipSmall { display: block; margin-top: 6px; font-weight: 800; font-size: 11px; color: rgba(255,255,255,0.86); }

        .cpgCards { margin-top: 14px; display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
        @media (max-width: 980px) { .cpgCards { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 520px) { .cpgCards { grid-template-columns: 1fr; } }
        .cpgColorCard { border: 1px solid #e2e8f0; border-radius: 16px; background: #ffffff; overflow: hidden; }
        .cpgSw { height: 72px; }
        .cpgMeta { padding: 12px; }
        .cpgIdx { color: #64748b; font-weight: 900; font-size: 11px; letter-spacing: 0.12em; }
        .cpgHex { margin-top: 6px; font-weight: 900; color: #0f172a; font-size: 18px; letter-spacing: -0.01em; }
        .cpgLine { margin-top: 8px; color: #334155; font-weight: 700; font-size: 12px; }
        .cpgCopy { margin-top: 12px; width: 100%; height: 38px; border-radius: 12px; border: 0; background: #0f172a; color: #ffffff; font-weight: 900; cursor: pointer; }

        .cpgInsights { margin-top: 16px; border: 1px solid #e2e8f0; border-radius: 16px; padding: 14px; background: #ffffff; }
        .cpgInsightsTitle { font-weight: 900; color: #0f172a; }
        .cpgInsightRow { display: grid; grid-template-columns: 18px 1fr; gap: 10px; margin-top: 10px; align-items: start; }
        .cpgCheck { color: #16a34a; font-weight: 900; margin-top: 1px; }
        .cpgInsightText { color: #334155; font-weight: 700; font-size: 13px; line-height: 1.7; }

        .cpgBottomBtns { margin-top: 14px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media (max-width: 520px) { .cpgBottomBtns { grid-template-columns: 1fr; } }
        .cpgWideBtn {
            height: 44px;
            border-radius: 12px;
            border: 1px solid #dbe4ee;
            background: #f8fafc;
            color: #0f172a;
            font-weight: 900;
            cursor: pointer;
        }
    </style>

    <script>
        (function () {
            const wrap = document.querySelector(".cpgWrap");
            const initialBase = (wrap?.getAttribute("data-base") || "").trim();

            const elPicker = document.getElementById("cpgPicker");
            const elHex = document.getElementById("cpgHex");
            const elHarmony = document.getElementById("cpgHarmony");
            const elCount = document.getElementById("cpgCount");
            const elSat = document.getElementById("cpgSat");
            const elLight = document.getElementById("cpgLight");
            const elSatVal = document.getElementById("cpgSatVal");
            const elLightVal = document.getElementById("cpgLightVal");
            const elError = document.getElementById("cpgError");

            const elStrip = document.getElementById("cpgStrip");
            const elCards = document.getElementById("cpgCards");

            const ins1 = document.getElementById("cpgInsight1");
            const ins2 = document.getElementById("cpgInsight2");
            const ins3 = document.getElementById("cpgInsight3");

            const btnGenerate = document.getElementById("cpgGenerate");
            const btnRandomize = document.getElementById("cpgRandomize");
            const btnReset = document.getElementById("cpgReset");
            const btnCopyPalette = document.getElementById("cpgCopyPalette");
            const btnShare = document.getElementById("cpgShare");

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

            function normalizeHex(v) {
                let s = String(v || "").trim();
                if (s.startsWith("%23")) s = s.replace(/^%23/i, "#");
                try {
                    if (s.includes("%")) s = decodeURIComponent(s);
                } catch (e) {}
                s = s.trim();
                if (s.startsWith("#")) s = s.slice(1);
                s = s.replace(/[^0-9a-fA-F]/g, "");
                if (s.length === 3) s = s[0] + s[0] + s[1] + s[1] + s[2] + s[2];
                if (s.length !== 6) return null;
                return "#" + s.toUpperCase();
            }

            function hexToRgb(hex) {
                const h = hex.startsWith("#") ? hex.slice(1) : hex;
                const r = parseInt(h.slice(0, 2), 16);
                const g = parseInt(h.slice(2, 4), 16);
                const b = parseInt(h.slice(4, 6), 16);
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
                    h = (h * 60);
                    if (h < 0) h += 360;
                }

                return { h: h, s: s, l: l };
            }

            function hslToRgb(h, s, l) {
                const hh = ((h % 360) + 360) % 360;
                const ss = clamp(s, 0, 1);
                const ll = clamp(l, 0, 1);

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

            function formatHsl(h, s, l) {
                return `HSL: ${Math.round(h)}°, ${Math.round(s * 100)}%, ${Math.round(l * 100)}%`;
            }

            function formatRgb(r, g, b) {
                return `RGB: ${r}, ${g}, ${b}`;
            }

            function relLuma(rgb) {
                const srgb = [rgb.r, rgb.g, rgb.b].map((v) => v / 255).map((c) => {
                    if (c <= 0.04045) return c / 12.92;
                    return Math.pow((c + 0.055) / 1.055, 2.4);
                });
                return 0.2126 * srgb[0] + 0.7152 * srgb[1] + 0.0722 * srgb[2];
            }

            function textColorFor(hex) {
                const rgb = hexToRgb(hex);
                return relLuma(rgb) > 0.55 ? "rgba(15,23,42,0.92)" : "rgba(255,255,255,0.92)";
            }

            function harmonyHues(baseHue, type) {
                const h = baseHue;
                if (type === "monochromatic") return [h];
                if (type === "analogous") return [h - 30, h - 15, h, h + 15, h + 30];
                if (type === "complementary") return [h, h + 180];
                if (type === "split-complementary") return [h, h + 150, h + 210];
                if (type === "triadic") return [h, h + 120, h + 240];
                if (type === "tetradic") return [h, h + 90, h + 180, h + 270];
                if (type === "square") return [h, h + 90, h + 180, h + 270];
                return [h];
            }

            function jitter(n, amount) {
                return clamp(n + (Math.random() * 2 - 1) * amount, 0, 1);
            }

            function buildPalette(baseHex, type, count, satRangePct, lightRangePct) {
                const norm = normalizeHex(baseHex);
                if (!norm) return { error: "Please enter a valid HEX base color (3 or 6 digits), with or without #." };

                const baseRgb = hexToRgb(norm);
                const baseHsl = rgbToHsl(baseRgb.r, baseRgb.g, baseRgb.b);

                const satRange = clamp(satRangePct / 100, 0, 1);
                const lightRange = clamp(lightRangePct / 100, 0, 1);

                const baseSatMin = clamp(baseHsl.s - satRange * 0.35, 0, 1);
                const baseSatMax = clamp(baseHsl.s + satRange * 0.35, 0, 1);

                const baseLightMin = clamp(baseHsl.l - lightRange * 0.35, 0, 1);
                const baseLightMax = clamp(baseHsl.l + lightRange * 0.35, 0, 1);

                const hues = harmonyHues(baseHsl.h, type).map((hh) => ((hh % 360) + 360) % 360);
                const colors = [];

                function pushColor(h, s, l) {
                    const rgb = hslToRgb(h, s, l);
                    const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
                    colors.push({ hex, rgb, hsl: { h, s, l } });
                }

                if (type === "monochromatic") {
                    for (let i = 0; i < count; i++) {
                        const t = count === 1 ? 0.5 : i / (count - 1);
                        const l = clamp(baseLightMin + (baseLightMax - baseLightMin) * t, 0, 1);
                        const s = clamp(baseSatMin + (baseSatMax - baseSatMin) * (1 - Math.abs(0.5 - t) * 1.4), 0, 1);
                        pushColor(baseHsl.h, s, l);
                    }
                } else {
                    const unique = hues.length;
                    for (let i = 0; i < count; i++) {
                        const h = hues[i % unique];
                        const shadeIndex = Math.floor(i / unique);
                        const shadeDepth = shadeIndex === 0 ? 0 : Math.min(1, shadeIndex / Math.max(1, Math.ceil(count / unique) - 1));
                        const l = clamp(baseLightMin + (baseLightMax - baseLightMin) * (0.25 + 0.55 * (1 - shadeDepth)), 0, 1);
                        const s = clamp(jitter(baseHsl.s, satRange * 0.25), 0, 1);
                        pushColor(h, s, l);
                    }
                }

                const uniq = [];
                const seen = new Set();
                for (const c of colors) {
                    if (seen.has(c.hex)) continue;
                    seen.add(c.hex);
                    uniq.push(c);
                }

                while (uniq.length < count) {
                    const last = uniq[uniq.length - 1] || colors[0];
                    const h = last.hsl.h;
                    const s = jitter(last.hsl.s, satRange * 0.15);
                    const l = jitter(last.hsl.l, lightRange * 0.15);
                    const rgb = hslToRgb(h, s, l);
                    const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
                    if (!seen.has(hex)) {
                        seen.add(hex);
                        uniq.push({ hex, rgb, hsl: { h, s, l } });
                    }
                }

                return { base: norm, colors: uniq.slice(0, count), type };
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

            function setBtnCopied(btn, label) {
                const prev = btn.textContent;
                btn.textContent = label || "Copied";
                setTimeout(() => (btn.textContent = prev), 1200);
            }

            function harmonyLabel(type) {
                if (type === "monochromatic") return "monochromatic";
                if (type === "analogous") return "analogous";
                if (type === "complementary") return "complementary";
                if (type === "split-complementary") return "split complementary";
                if (type === "triadic") return "triadic";
                if (type === "tetradic") return "tetradic";
                if (type === "square") return "square";
                return "harmonious";
            }

            function renderPalette() {
                showError("");
                const baseHex = elHex.value;
                const type = String(elHarmony.value || "monochromatic");
                const count = Math.round(clamp(toNumber(elCount.value), 3, 8));
                const satRange = Math.round(clamp(toNumber(elSat.value), 0, 100));
                const lightRange = Math.round(clamp(toNumber(elLight.value), 0, 100));

                const res = buildPalette(baseHex, type, count, satRange, lightRange);
                if (res.error) {
                    showError(res.error);
                    return;
                }

                elHex.value = res.base;
                elPicker.value = res.base;

                const url = new URL(window.location.href);
                url.searchParams.set("base", res.base);
                window.history.replaceState({}, "", url.toString());

                const stripCols = Math.min(5, res.colors.length);
                elStrip.style.gridTemplateColumns = `repeat(${stripCols}, 1fr)`;
                elStrip.innerHTML = "";
                elCards.innerHTML = "";

                res.colors.forEach((c, idx) => {
                    const tCol = textColorFor(c.hex);

                    const chip = document.createElement("button");
                    chip.type = "button";
                    chip.className = "cpgChip";
                    chip.style.background = c.hex;
                    chip.style.color = tCol;
                    chip.innerHTML = `${c.hex}<span class="cpgChipSmall">Click to copy</span>`;
                    chip.addEventListener("click", async function () {
                        const ok = await copyText(c.hex);
                        if (ok) {
                            chip.querySelector(".cpgChipSmall").textContent = "Copied";
                            setTimeout(() => (chip.querySelector(".cpgChipSmall").textContent = "Click to copy"), 1000);
                        }
                    });
                    elStrip.appendChild(chip);

                    const card = document.createElement("div");
                    card.className = "cpgColorCard";
                    card.innerHTML = `
                        <div class="cpgSw" style="background:${c.hex}"></div>
                        <div class="cpgMeta">
                            <div class="cpgIdx">COLOR ${idx + 1}</div>
                            <div class="cpgHex">${c.hex}</div>
                            <div class="cpgLine">${formatRgb(c.rgb.r, c.rgb.g, c.rgb.b)}</div>
                            <div class="cpgLine">${formatHsl(c.hsl.h, c.hsl.s, c.hsl.l)}</div>
                            <button type="button" class="cpgCopy" data-hex="${c.hex}">Click to copy</button>
                        </div>
                    `;
                    elCards.appendChild(card);
                });

                elCards.querySelectorAll(".cpgCopy").forEach((btn) => {
                    btn.addEventListener("click", async function () {
                        const hex = String(btn.getAttribute("data-hex") || "");
                        const ok = await copyText(hex);
                        if (ok) setBtnCopied(btn, "Copied");
                    });
                });

                ins1.textContent = `Created a cohesive ${res.colors.length} color ${harmonyLabel(type)} palette.`;
                ins2.textContent = "All colors are mathematically harmonious and work well together.";
                ins3.textContent = "Copy individual colors or export the entire palette for your projects.";
            }

            function syncRangeLabels() {
                const sat = Math.round(clamp(toNumber(elSat.value), 0, 100));
                const light = Math.round(clamp(toNumber(elLight.value), 0, 100));
                elSatVal.textContent = `${sat}%`;
                elLightVal.textContent = `${light}%`;
            }

            function randomHex() {
                const r = Math.floor(Math.random() * 256);
                const g = Math.floor(Math.random() * 256);
                const b = Math.floor(Math.random() * 256);
                return rgbToHex(r, g, b);
            }

            elPicker.addEventListener("input", function () {
                elHex.value = String(elPicker.value || "").toUpperCase();
                renderPalette();
            });

            elHex.addEventListener("input", function () {
                const v = normalizeHex(elHex.value);
                if (v) {
                    elPicker.value = v;
                    elHex.value = v;
                    renderPalette();
                }
            });

            [elHarmony, elCount].forEach((el) => {
                el.addEventListener("change", function () {
                    renderPalette();
                });
            });

            [elSat, elLight].forEach((el) => {
                el.addEventListener("input", function () {
                    syncRangeLabels();
                    renderPalette();
                });
            });

            btnGenerate.addEventListener("click", function () {
                renderPalette();
            });

            btnRandomize.addEventListener("click", function () {
                elHex.value = randomHex();
                elPicker.value = elHex.value;
                renderPalette();
            });

            btnReset.addEventListener("click", function () {
                showError("");
                elHex.value = "#8B5CF6";
                elPicker.value = "#8B5CF6";
                elHarmony.value = "monochromatic";
                elCount.value = "5";
                elSat.value = "70";
                elLight.value = "50";
                syncRangeLabels();
                renderPalette();
            });

            btnCopyPalette.addEventListener("click", async function () {
                const chips = Array.from(elStrip.querySelectorAll(".cpgChip")).map((c) => (c.textContent || "").trim().slice(0, 7)).filter(Boolean);
                const text = chips.join(", ");
                const ok = await copyText(text);
                if (ok) setBtnCopied(btnCopyPalette, "Copied");
            });

            btnShare.addEventListener("click", async function () {
                const url = new URL(window.location.href);
                const base = normalizeHex(elHex.value) || "#8B5CF6";
                url.searchParams.set("base", base);
                const ok = await copyText(url.toString());
                if (ok) setBtnCopied(btnShare, "Copied");
            });

            const start = initialBase ? initialBase : (new URL(window.location.href)).searchParams.get("base") || "#8B5CF6";
            const normStart = normalizeHex(start) || "#8B5CF6";
            elHex.value = normStart;
            elPicker.value = normStart;
            syncRangeLabels();
            renderPalette();
        })();
    </script>
@endsection

