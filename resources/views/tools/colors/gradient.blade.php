@extends('layouts.app', ['title' => ($tool['label'] ?? 'Gradient Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="ggWrap">
        <div class="ggGrid">
            <div class="ggCard">
                <div class="ggTitle">Gradient Controls</div>
                <div class="ggSub">Configure your gradient settings</div>

                <div class="ggBlock">
                    <div class="ggBlockTitle">Gradient Type</div>
                    <div class="ggTypeGrid" id="ggTypes"></div>
                </div>

                <div class="ggBlock" id="ggAngleBlock">
                    <div class="ggAngleTop">
                        <div class="ggBlockTitle ggBlockTitleNoMb">Angle</div>
                        <div class="ggAngleVal" id="ggAngleVal">45°</div>
                    </div>
                    <input id="ggAngle" class="ggAngle" type="range" min="0" max="360" step="1" value="45">
                    <div class="ggDirGrid" id="ggDirs"></div>
                </div>

                <div class="ggBlock">
                    <div class="ggStopsTop">
                        <div class="ggBlockTitle ggBlockTitleNoMb">Color Stops</div>
                        <button type="button" class="ggAddStop" id="ggAddStop">+ Add Color</button>
                    </div>
                    <div class="ggStops" id="ggStops"></div>
                </div>

                <div class="ggBlock">
                    <div class="ggPresetsTop">
                        <div class="ggBlockTitle ggBlockTitleNoMb">Gradient Presets</div>
                    </div>
                    <div class="ggPresets" id="ggPresets"></div>
                </div>
            </div>

            <div class="ggRight">
                <div class="ggCard">
                    <div class="ggRightTop">
                        <div>
                            <div class="ggTitle">Preview & Results</div>
                            <div class="ggSub">Live preview and export options</div>
                        </div>
                    </div>

                    <div class="ggSectionTitleRow">
                        <div class="ggSectionTitle">Live Preview</div>
                        <button type="button" class="ggIconBtn" id="ggCopyPreview" title="Copy CSS">
                            <span aria-hidden="true">⧉</span>
                        </button>
                    </div>
                    <div class="ggPreview" id="ggPreview"></div>
                    <div class="ggBadges">
                        <span class="ggBadge" id="ggTypeBadge">Linear</span>
                        <span class="ggBadge" id="ggCountBadge">2 Colors</span>
                    </div>

                    <div class="ggSectionTitleRow ggSectionGap">
                        <div class="ggSectionTitle">CSS Code</div>
                        <button type="button" class="ggIconBtn" id="ggCopyCss" title="Copy CSS">
                            <span aria-hidden="true">⧉</span>
                        </button>
                    </div>
                    <div class="ggCode" id="ggCode"></div>

                    <div class="ggSectionTitleRow ggSectionGap">
                        <div class="ggSectionTitle">Export Options</div>
                    </div>
                    <div class="ggExportGrid">
                        <button type="button" class="ggExportBtn" id="ggExportCss">CSS</button>
                        <button type="button" class="ggExportBtn" id="ggExportScss">SCSS</button>
                        <button type="button" class="ggExportBtn" id="ggExportPng">PNG</button>
                        <button type="button" class="ggExportBtn" id="ggExportSvg">SVG</button>
                    </div>

                    <div id="ggToast" class="ggToast" aria-live="polite"></div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .ggWrap { max-width: 1200px; margin: 10px auto 0 auto; }
        .ggGrid { display: grid; grid-template-columns: 460px 1fr; gap: 18px; align-items: start; }
        @media (max-width: 980px) { .ggGrid { grid-template-columns: 1fr; } }

        .ggCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
        }

        .ggTitle { font-weight: 900; font-size: 20px; color: #0f172a; letter-spacing: -0.01em; }
        .ggSub { margin-top: 6px; color: #64748b; font-weight: 700; font-size: 13px; }

        .ggBlock { margin-top: 16px; }
        .ggBlockTitle { font-weight: 900; font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; color: #64748b; margin-bottom: 10px; }
        .ggBlockTitleNoMb { margin-bottom: 0; }

        .ggTypeGrid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        @media (max-width: 520px) { .ggTypeGrid { grid-template-columns: 1fr 1fr; } }
        .ggTypeBtn {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
            padding: 12px 10px;
            cursor: pointer;
            text-align: center;
            font-weight: 900;
            color: #0f172a;
        }
        .ggTypeIcon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            margin: 0 auto 8px auto;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .ggTypeBtnOn { border-color: rgba(99, 102, 241, 0.38); box-shadow: 0 12px 30px rgba(99, 102, 241, 0.12); background: #eef2ff; color: #312e81; }

        .ggAngleTop { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; }
        .ggAngleVal { font-weight: 900; color: #6366f1; }
        .ggAngle {
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
            background: transparent;
            height: 26px;
        }
        .ggAngle:focus { outline: none; }
        .ggAngle::-webkit-slider-runnable-track { height: 8px; border-radius: 999px; background: #eef2f7; }
        .ggAngle::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.10);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.18);
            margin-top: -5px;
        }
        .ggAngle::-moz-range-track { height: 8px; border-radius: 999px; background: #eef2f7; }
        .ggAngle::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.10);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.18);
        }

        .ggDirGrid { margin-top: 10px; display: grid; grid-template-columns: repeat(8, 1fr); gap: 8px; }
        @media (max-width: 520px) { .ggDirGrid { grid-template-columns: repeat(4, 1fr); } }
        .ggDirBtn {
            height: 40px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            font-weight: 900;
            color: #0f172a;
        }

        .ggStopsTop { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px; }
        .ggAddStop {
            height: 34px;
            padding: 0 12px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
            font-weight: 900;
            color: #ffffff;
            background: #6366f1;
        }
        .ggStops { display: grid; gap: 12px; }
        .ggStopRow { display: grid; grid-template-columns: 44px 1fr 140px 40px; gap: 10px; align-items: center; }
        @media (max-width: 520px) { .ggStopRow { grid-template-columns: 44px 1fr; } }
        .ggPick { width: 44px; height: 44px; border-radius: 12px; border: 1px solid #dbe4ee; padding: 0; background: #ffffff; cursor: pointer; }
        .ggHex {
            width: 100%;
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            padding: 12px 12px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
            font-weight: 800;
            color: #0f172a;
        }
        .ggHex:focus { border-color: rgba(99, 102, 241, 0.35); box-shadow: 0 12px 30px rgba(99, 102, 241, 0.12); }
        .ggPosWrap { display: grid; grid-template-columns: 1fr 44px; gap: 10px; align-items: center; }
        .ggPos {
            width: 100%;
            appearance: none;
            -webkit-appearance: none;
            background: transparent;
            height: 22px;
        }
        .ggPos::-webkit-slider-runnable-track { height: 8px; border-radius: 999px; background: #eef2f7; }
        .ggPos::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.10);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.18);
            margin-top: -5px;
        }
        .ggPos::-moz-range-track { height: 8px; border-radius: 999px; background: #eef2f7; }
        .ggPos::-moz-range-thumb {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.10);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.18);
        }
        .ggPct { text-align: right; font-weight: 900; color: #64748b; }
        .ggRemove {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            font-weight: 900;
            color: #ef4444;
        }

        .ggPresets { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        @media (max-width: 520px) { .ggPresets { grid-template-columns: 1fr 1fr; } }
        .ggPreset {
            height: 58px;
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, 0.10);
            cursor: pointer;
        }

        .ggRight { display: grid; gap: 18px; }
        .ggRightTop { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .ggSectionTitleRow { margin-top: 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .ggSectionGap { margin-top: 18px; }
        .ggSectionTitle { font-weight: 900; color: #0f172a; }
        .ggIconBtn {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            font-weight: 900;
            color: #0f172a;
        }

        .ggPreview { margin-top: 10px; height: 240px; border-radius: 16px; border: 1px solid rgba(15, 23, 42, 0.10); background: linear-gradient(45deg, #667eea 0%, #764ba2 100%); }
        .ggBadges { margin-top: 10px; display: flex; gap: 10px; flex-wrap: wrap; }
        .ggBadge { display: inline-flex; align-items: center; gap: 8px; border-radius: 999px; padding: 6px 10px; border: 1px solid #e2e8f0; background: #ffffff; font-weight: 900; color: #334155; font-size: 12px; }

        .ggCode {
            margin-top: 10px;
            background: #0f172a;
            color: #e2e8f0;
            border-radius: 16px;
            padding: 14px;
            font-weight: 800;
            font-size: 13px;
            line-height: 1.6;
            overflow-x: auto;
            white-space: pre;
        }

        .ggExportGrid { margin-top: 10px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media (max-width: 520px) { .ggExportGrid { grid-template-columns: 1fr; } }
        .ggExportBtn {
            height: 56px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            cursor: pointer;
            font-weight: 900;
            color: #0f172a;
        }
        .ggExportBtn[disabled] { opacity: 0.45; cursor: not-allowed; }

        .ggToast {
            display: none;
            margin-top: 14px;
            border-radius: 14px;
            padding: 10px 12px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #0f172a;
            font-weight: 800;
            font-size: 13px;
        }
    </style>

    <script>
        (function () {
            const types = [
                { key: "linear", label: "Linear" },
                { key: "radial", label: "Radial" },
                { key: "conic", label: "Conic" },
                { key: "repeat", label: "Repeat" },
            ];

            const dirs = [
                { label: "→", angle: 0 },
                { label: "↘", angle: 45 },
                { label: "↓", angle: 90 },
                { label: "↙", angle: 135 },
                { label: "←", angle: 180 },
                { label: "↖", angle: 225 },
                { label: "↑", angle: 270 },
                { label: "↗", angle: 315 },
            ];

            const presets = [
                ["#667EEA", "#764BA2"],
                ["#22C1C3", "#FDBB2D"],
                ["#11998E", "#38EF7D"],
                ["#FC5C7D", "#6A82FB"],
                ["#FF512F", "#DD2476"],
                ["#30CFD0", "#330867"],
                ["#F7971E", "#FFD200"],
                ["#43CEA2", "#185A9D"],
                ["#56CCF2", "#2F80ED"],
                ["#A770EF", "#CF8BF3"],
                ["#FF9A9E", "#FECFEF"],
                ["#0F2027", "#2C5364"],
            ];

            const state = {
                type: "linear",
                angle: 45,
                stops: [
                    { id: cryptoId(), hex: "#667EEA", pos: 0 },
                    { id: cryptoId(), hex: "#764BA2", pos: 100 },
                ],
            };

            const elTypes = document.getElementById("ggTypes");
            const elAngleBlock = document.getElementById("ggAngleBlock");
            const elAngle = document.getElementById("ggAngle");
            const elAngleVal = document.getElementById("ggAngleVal");
            const elDirs = document.getElementById("ggDirs");
            const elStops = document.getElementById("ggStops");
            const elAddStop = document.getElementById("ggAddStop");
            const elPresets = document.getElementById("ggPresets");

            const elPreview = document.getElementById("ggPreview");
            const elCode = document.getElementById("ggCode");
            const elTypeBadge = document.getElementById("ggTypeBadge");
            const elCountBadge = document.getElementById("ggCountBadge");
            const elToast = document.getElementById("ggToast");

            const btnCopyPreview = document.getElementById("ggCopyPreview");
            const btnCopyCss = document.getElementById("ggCopyCss");
            const btnExportCss = document.getElementById("ggExportCss");
            const btnExportScss = document.getElementById("ggExportScss");
            const btnExportPng = document.getElementById("ggExportPng");
            const btnExportSvg = document.getElementById("ggExportSvg");

            function cryptoId() {
                try {
                    const a = new Uint32Array(2);
                    crypto.getRandomValues(a);
                    return `${a[0].toString(16)}${a[1].toString(16)}`;
                } catch (e) {
                    return String(Math.random()).slice(2);
                }
            }

            function normalizeHex(v) {
                let s = String(v || "").trim();
                if (s.startsWith("#")) s = s.slice(1);
                s = s.replace(/[^0-9a-fA-F]/g, "");
                if (s.length === 3) s = s[0] + s[0] + s[1] + s[1] + s[2] + s[2];
                if (s.length !== 6) return null;
                return "#" + s.toUpperCase();
            }

            function clamp(n, min, max) {
                if (!Number.isFinite(n)) return NaN;
                return Math.min(max, Math.max(min, n));
            }

            function toast(message) {
                elToast.textContent = message;
                elToast.style.display = "block";
                clearTimeout(toast._t);
                toast._t = setTimeout(() => {
                    elToast.style.display = "none";
                }, 1400);
            }

            function sortedStops() {
                return [...state.stops].sort((a, b) => a.pos - b.pos);
            }

            function gradientFn() {
                if (state.type === "radial") return "radial-gradient";
                if (state.type === "conic") return "conic-gradient";
                if (state.type === "repeat") return "repeating-linear-gradient";
                return "linear-gradient";
            }

            function buildStopsString() {
                const stops = sortedStops();
                return stops.map((s) => `${s.hex} ${Math.round(s.pos)}%`).join(", ");
            }

            function cssGradient() {
                const fn = gradientFn();
                const stops = buildStopsString();
                if (state.type === "radial") return `${fn}(circle at center, ${stops})`;
                if (state.type === "conic") return `${fn}(from ${Math.round(state.angle)}deg at center, ${stops})`;
                return `${fn}(${Math.round(state.angle)}deg, ${stops})`;
            }

            function cssCode() {
                return `background: ${cssGradient()};`;
            }

            function renderBadges() {
                const label = types.find((t) => t.key === state.type)?.label || "Linear";
                elTypeBadge.textContent = label;
                elCountBadge.textContent = `${state.stops.length} Colors`;
            }

            function renderAngleVisibility() {
                const show = state.type !== "radial";
                elAngleBlock.style.display = show ? "" : "none";
            }

            function renderCodeAndPreview() {
                const bg = cssGradient();
                elPreview.style.background = bg;
                elCode.textContent = cssCode();
                renderBadges();
                renderExports();
            }

            function renderTypes() {
                elTypes.innerHTML = "";
                for (const t of types) {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "ggTypeBtn" + (t.key === state.type ? " ggTypeBtnOn" : "");
                    btn.innerHTML = `<div class="ggTypeIcon" aria-hidden="true"></div><div>${t.label}</div>`;
                    btn.addEventListener("click", () => {
                        state.type = t.key;
                        renderTypes();
                        renderAngleVisibility();
                        renderCodeAndPreview();
                    });
                    elTypes.appendChild(btn);
                }
            }

            function renderDirs() {
                elDirs.innerHTML = "";
                for (const d of dirs) {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "ggDirBtn";
                    btn.textContent = d.label;
                    btn.addEventListener("click", () => {
                        state.angle = d.angle;
                        elAngle.value = String(d.angle);
                        elAngleVal.textContent = `${d.angle}°`;
                        renderCodeAndPreview();
                    });
                    elDirs.appendChild(btn);
                }
            }

            function renderStops() {
                elStops.innerHTML = "";
                const stops = sortedStops();
                for (const s of stops) {
                    const row = document.createElement("div");
                    row.className = "ggStopRow";
                    row.innerHTML = `
                        <input class="ggPick" data-id="${s.id}" type="color" value="${s.hex}">
                        <input class="ggHex" data-id="${s.id}" value="${s.hex}" spellcheck="false" autocomplete="off">
                        <div class="ggPosWrap">
                            <input class="ggPos" data-id="${s.id}" type="range" min="0" max="100" step="1" value="${Math.round(s.pos)}">
                            <div class="ggPct" id="ggPct_${s.id}">${Math.round(s.pos)}%</div>
                        </div>
                        <button type="button" class="ggRemove" data-id="${s.id}" title="Remove">×</button>
                    `;
                    elStops.appendChild(row);
                }

                elStops.querySelectorAll(".ggPick").forEach((p) => {
                    p.addEventListener("input", () => {
                        const id = String(p.getAttribute("data-id") || "");
                        const hex = normalizeHex(p.value);
                        if (!hex) return;
                        const stop = state.stops.find((x) => x.id === id);
                        if (!stop) return;
                        stop.hex = hex;
                        const input = elStops.querySelector(`.ggHex[data-id="${id}"]`);
                        if (input) input.value = hex;
                        renderCodeAndPreview();
                    });
                });

                elStops.querySelectorAll(".ggHex").forEach((i) => {
                    i.addEventListener("input", () => {
                        const id = String(i.getAttribute("data-id") || "");
                        const hex = normalizeHex(i.value);
                        if (!hex) return;
                        const stop = state.stops.find((x) => x.id === id);
                        if (!stop) return;
                        stop.hex = hex;
                        const picker = elStops.querySelector(`.ggPick[data-id="${id}"]`);
                        if (picker) picker.value = hex;
                        i.value = hex;
                        renderCodeAndPreview();
                    });
                });

                elStops.querySelectorAll(".ggPos").forEach((r) => {
                    r.addEventListener("input", () => {
                        const id = String(r.getAttribute("data-id") || "");
                        const v = clamp(toNumber(r.value), 0, 100);
                        const stop = state.stops.find((x) => x.id === id);
                        if (!stop || !Number.isFinite(v)) return;
                        stop.pos = v;
                        const pct = document.getElementById(`ggPct_${id}`);
                        if (pct) pct.textContent = `${Math.round(v)}%`;
                        renderCodeAndPreview();
                    });
                });

                elStops.querySelectorAll(".ggRemove").forEach((b) => {
                    b.addEventListener("click", () => {
                        const id = String(b.getAttribute("data-id") || "");
                        if (state.stops.length <= 2) {
                            toast("Keep at least 2 colors");
                            return;
                        }
                        state.stops = state.stops.filter((x) => x.id !== id);
                        renderStops();
                        renderCodeAndPreview();
                    });
                });
            }

            function addStop() {
                if (state.stops.length >= 8) {
                    toast("Max 8 stops");
                    return;
                }
                const used = sortedStops().map((s) => s.pos);
                let pos = 50;
                if (used.length >= 2) {
                    const mid = Math.round((used[0] + used[used.length - 1]) / 2);
                    pos = clamp(mid, 0, 100);
                }
                state.stops.push({ id: cryptoId(), hex: "#FFFFFF", pos });
                renderStops();
                renderCodeAndPreview();
            }

            function renderPresets() {
                elPresets.innerHTML = "";
                for (const p of presets) {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "ggPreset";
                    btn.style.background = `linear-gradient(90deg, ${p[0]} 0%, ${p[1]} 100%)`;
                    btn.addEventListener("click", () => {
                        state.type = "linear";
                        state.angle = 45;
                        elAngle.value = "45";
                        elAngleVal.textContent = "45°";
                        state.stops = [
                            { id: cryptoId(), hex: p[0].toUpperCase(), pos: 0 },
                            { id: cryptoId(), hex: p[1].toUpperCase(), pos: 100 },
                        ];
                        renderTypes();
                        renderAngleVisibility();
                        renderStops();
                        renderCodeAndPreview();
                    });
                    elPresets.appendChild(btn);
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

            function svgExport() {
                const w = 1200;
                const h = 600;
                const stops = sortedStops();
                const safeId = "g";

                if (state.type === "conic") return null;

                if (state.type === "radial") {
                    const ss = stops.map((s) => `<stop offset="${Math.round(s.pos)}%" stop-color="${s.hex}"></stop>`).join("");
                    return `<` + `?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="${w}" height="${h}" viewBox="0 0 ${w} ${h}">
  <defs>
    <radialGradient id="${safeId}" cx="50%" cy="50%" r="70%">
      ${ss}
    </radialGradient>
  </defs>
  <rect width="100%" height="100%" fill="url(#${safeId})"></rect>
</svg>`;
                }

                const ss = stops.map((s) => `<stop offset="${Math.round(s.pos)}%" stop-color="${s.hex}"></stop>`).join("");
                const angle = Math.round(state.angle);
                const spread = state.type === "repeat" ? ` spreadMethod="repeat"` : "";
                return `<` + `?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" width="${w}" height="${h}" viewBox="0 0 ${w} ${h}">
  <defs>
    <linearGradient id="${safeId}" x1="0%" y1="50%" x2="100%" y2="50%" gradientTransform="rotate(${angle} 0.5 0.5)"${spread}>
      ${ss}
    </linearGradient>
  </defs>
  <rect width="100%" height="100%" fill="url(#${safeId})"></rect>
</svg>`;
            }

            function renderExports() {
                const conic = state.type === "conic";
                btnExportSvg.disabled = conic;
                btnExportPng.disabled = conic;
            }

            function downloadBlob(filename, blob) {
                const a = document.createElement("a");
                const url = URL.createObjectURL(blob);
                a.href = url;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            }

            function hexToRgb(hex) {
                const h = hex.startsWith("#") ? hex.slice(1) : hex;
                return {
                    r: parseInt(h.slice(0, 2), 16),
                    g: parseInt(h.slice(2, 4), 16),
                    b: parseInt(h.slice(4, 6), 16),
                };
            }

            function canvasGradient(ctx, w, h) {
                const stops = sortedStops();
                if (state.type === "radial") {
                    const cx = w / 2, cy = h / 2;
                    const r = Math.max(w, h) * 0.55;
                    const g = ctx.createRadialGradient(cx, cy, 0, cx, cy, r);
                    for (const s of stops) g.addColorStop(clamp(s.pos / 100, 0, 1), s.hex);
                    return g;
                }

                const angle = (Math.round(state.angle) % 360) * Math.PI / 180;
                const cx = w / 2, cy = h / 2;
                const len = Math.sqrt(w * w + h * h) / 2;
                const vx = Math.cos(angle), vy = Math.sin(angle);
                const x1 = cx - vx * len, y1 = cy - vy * len;
                const x2 = cx + vx * len, y2 = cy + vy * len;
                const g = ctx.createLinearGradient(x1, y1, x2, y2);
                for (const s of stops) g.addColorStop(clamp(s.pos / 100, 0, 1), s.hex);
                return g;
            }

            async function exportPng() {
                if (state.type === "conic") {
                    toast("PNG export not available for conic");
                    return;
                }
                const canvas = document.createElement("canvas");
                canvas.width = 1600;
                canvas.height = 900;
                const ctx = canvas.getContext("2d");
                if (!ctx) return;
                ctx.fillStyle = canvasGradient(ctx, canvas.width, canvas.height);
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                canvas.toBlob((blob) => {
                    if (!blob) return;
                    downloadBlob("gradient.png", blob);
                }, "image/png");
            }

            function exportSvg() {
                const svg = svgExport();
                if (!svg) {
                    toast("SVG export not available for conic");
                    return;
                }
                downloadBlob("gradient.svg", new Blob([svg], { type: "image/svg+xml;charset=utf-8" }));
            }

            elAngle.addEventListener("input", () => {
                state.angle = Math.round(clamp(toNumber(elAngle.value), 0, 360));
                elAngleVal.textContent = `${state.angle}°`;
                renderCodeAndPreview();
            });

            elAddStop.addEventListener("click", addStop);

            btnCopyPreview.addEventListener("click", async () => {
                const ok = await copyText(cssCode());
                if (ok) toast("Copied CSS");
            });
            btnCopyCss.addEventListener("click", async () => {
                const ok = await copyText(cssCode());
                if (ok) toast("Copied CSS");
            });

            btnExportCss.addEventListener("click", async () => {
                const ok = await copyText(cssCode());
                if (ok) toast("Copied CSS");
            });

            btnExportScss.addEventListener("click", async () => {
                const scss = `$gradient: ${cssGradient()};\nbackground: $gradient;`;
                const ok = await copyText(scss);
                if (ok) toast("Copied SCSS");
            });

            btnExportPng.addEventListener("click", exportPng);
            btnExportSvg.addEventListener("click", exportSvg);

            renderTypes();
            renderDirs();
            renderPresets();
            renderAngleVisibility();
            renderStops();
            renderCodeAndPreview();
        })();
    </script>
@endsection

