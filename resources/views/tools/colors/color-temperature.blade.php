@extends('layouts.app', ['title' => ($tool['label'] ?? 'Color Temperature Converter') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="ctWrap">
        <div class="ctTopGrid">
            <div class="ctCard">
                <div class="ctCardTitle">
                    <span class="ctPip" aria-hidden="true"></span>
                    Temperature (Kelvin)
                </div>

                <div class="ctField">
                    <input id="ctKelvin" class="ctInput" type="number" inputmode="numeric" min="1000" max="12000" step="10" value="6500">
                </div>
                <input id="ctKelvinSlider" class="ctSlider" type="range" min="1000" max="12000" step="10" value="6500">
                <div class="ctHint">Range: 1000K (candle) to 12000K (blue sky)</div>

                <div class="ctDivider"></div>

                <div class="ctCardTitle">
                    <span class="ctPip ctPipAlt" aria-hidden="true"></span>
                    RGB Input (Optional)
                </div>

                <div class="ctRgbRow">
                    <input id="ctR" class="ctInput" type="number" inputmode="numeric" min="0" max="255" step="1" placeholder="R">
                    <input id="ctG" class="ctInput" type="number" inputmode="numeric" min="0" max="255" step="1" placeholder="G">
                    <input id="ctB" class="ctInput" type="number" inputmode="numeric" min="0" max="255" step="1" placeholder="B">
                </div>

                <button type="button" class="ctBtn" id="ctFromRgb">Convert from RGB</button>
                <div class="ctHint">Enter RGB values to estimate temperature</div>

                <div id="ctError" class="ctError" aria-live="polite"></div>
            </div>

            <div class="ctCard">
                <div class="ctCardTitle">
                    <span class="ctPip ctPipAlt2" aria-hidden="true"></span>
                    Color Temperature Results
                </div>

                <div class="ctHero" id="ctHero">
                    <div class="ctHeroText" id="ctHeroText">6500K - Cool Daylight</div>
                </div>

                <div class="ctResGrid">
                    <div class="ctResBox">
                        <div class="ctResK">Temperature</div>
                        <div class="ctResV" id="ctOutK">6500K</div>
                        <button type="button" class="ctCopyBtn" data-copy="kelvin">Copy</button>
                    </div>

                    <div class="ctResBox">
                        <div class="ctResK">RGB Values</div>
                        <div class="ctResV" id="ctOutRgb">255, 254, 250</div>
                        <button type="button" class="ctCopyBtn" data-copy="rgb">Copy RGB</button>
                    </div>

                    <div class="ctResBox">
                        <div class="ctResK">HEX Code</div>
                        <div class="ctResV" id="ctOutHex">#FFFEFA</div>
                        <button type="button" class="ctCopyBtn" data-copy="hex">Copy HEX</button>
                    </div>

                    <div class="ctResBox">
                        <div class="ctResK">Color Type</div>
                        <div class="ctResV" id="ctOutType">Cool Daylight</div>
                        <button type="button" class="ctCopyBtn" data-copy="type">Copy</button>
                    </div>
                </div>

                <div class="ctPreviewRow">
                    <div class="ctSwatch" id="ctSwatch"></div>
                    <div class="ctPreviewMeta">
                        <div class="ctPreviewKey">Preview</div>
                        <div class="ctPreviewVal" id="ctPreviewVal">#FFFEFA</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="ctSection">
            <div class="ctSectionTitle">Common Light Sources</div>
            <div class="ctSectionSub">Click any preset to set that temperature</div>

            <div class="ctPresetGrid" id="ctPresets"></div>
        </div>

        <div class="ctGuide">
            <div class="ctGuideTitle">Color Temperature Guide</div>
            <div class="ctGuideGrid">
                <div class="ctGuideCard">
                    <div class="ctGuideH">Warm Light (1000K - 3000K)</div>
                    <div class="ctGuideP">Candle, tungsten bulbs, sunset. Creates a cozy, intimate atmosphere.</div>
                </div>
                <div class="ctGuideCard">
                    <div class="ctGuideH">Neutral White (3000K - 4500K)</div>
                    <div class="ctGuideP">Halogen bulbs, early morning sun. Balanced warmth for general lighting.</div>
                </div>
                <div class="ctGuideCard">
                    <div class="ctGuideH">Cool Daylight (4500K - 6500K)</div>
                    <div class="ctGuideP">Midday sun, camera flash. Crisp, clean light for color‑critical work.</div>
                </div>
                <div class="ctGuideCard">
                    <div class="ctGuideH">Cool Blue (6500K+)</div>
                    <div class="ctGuideP">Overcast sky, north‑facing windows. Cool, clinical feel used in studios.</div>
                </div>
            </div>
        </div>

        <div class="ctInfo">
            <div class="ctInfoBadge">Professional Tool</div>
            <div class="ctInfoTitle">Understanding <span class="ctInfoAccent">Color Temperature</span></div>
            <div class="ctInfoGrid">
                <div>
                    <p class="ctInfoP">
                        Color temperature describes the warmth or coolness of light, measured in Kelvin (K). It helps you match lighting conditions, set white balance, and create the right mood in photography, video, UI design, and interior lighting.
                    </p>

                    <div class="ctInfoSubTitle">Key Features:</div>
                    <ul class="ctInfoList">
                        <li><strong>Professional Accuracy:</strong> Uses industry‑standard conversion approximations for Kelvin → RGB.</li>
                        <li><strong>Real‑time Preview:</strong> Instant visual feedback as you adjust Kelvin.</li>
                        <li><strong>Multiple Formats:</strong> Export as RGB and HEX.</li>
                        <li><strong>Common Presets:</strong> Quick access to standard light sources.</li>
                        <li><strong>Bidirectional Conversion:</strong> Estimate Kelvin from RGB.</li>
                    </ul>
                </div>
                <div class="ctWheelWrap">
                    <svg class="ctWheel" viewBox="0 0 220 220" aria-hidden="true">
                        <defs>
                            <linearGradient id="ctWheelGrad" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#ff3b30"/>
                                <stop offset="20%" stop-color="#ff9500"/>
                                <stop offset="40%" stop-color="#ffcc00"/>
                                <stop offset="60%" stop-color="#34c759"/>
                                <stop offset="75%" stop-color="#00c7be"/>
                                <stop offset="90%" stop-color="#007aff"/>
                                <stop offset="100%" stop-color="#af52de"/>
                            </linearGradient>
                        </defs>
                        <circle cx="110" cy="110" r="86" fill="none" stroke="url(#ctWheelGrad)" stroke-width="38" stroke-linecap="round"/>
                        <circle cx="110" cy="110" r="36" fill="#ffffff"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <style>
        .ctWrap { max-width: 1180px; margin: 10px auto 0 auto; }
        .ctTopGrid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        @media (max-width: 980px) { .ctTopGrid { grid-template-columns: 1fr; } }

        .ctCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
        }

        .ctCardTitle {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            color: #0f172a;
            font-size: 18px;
            letter-spacing: -0.01em;
            margin-bottom: 14px;
        }

        .ctPip { width: 4px; height: 18px; border-radius: 6px; background: #6366f1; display: inline-block; }
        .ctPipAlt { background: #8b5cf6; }
        .ctPipAlt2 { background: #2563eb; }

        .ctField { display: grid; gap: 8px; }
        .ctInput {
            width: 100%;
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
        }
        .ctInput:focus { border-color: rgba(99, 102, 241, 0.40); box-shadow: 0 12px 30px rgba(99, 102, 241, 0.14); background: #ffffff; }

        .ctSlider {
            width: 100%;
            margin-top: 12px;
            background: transparent;
            appearance: none;
            -webkit-appearance: none;
            height: 26px;
        }

        .ctSlider:focus { outline: none; }

        .ctSlider::-webkit-slider-runnable-track {
            height: 8px;
            border-radius: 999px;
            background: linear-gradient(90deg, #f97316 0%, #f59e0b 18%, #fde047 35%, #a7f3d0 50%, #93c5fd 70%, #60a5fa 85%, #2563eb 100%);
            box-shadow: 0 8px 16px rgba(15, 23, 42, 0.08);
        }

        .ctSlider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.20);
            margin-top: -6px;
        }

        .ctSlider::-moz-range-track {
            height: 8px;
            border-radius: 999px;
            background: linear-gradient(90deg, #f97316 0%, #f59e0b 18%, #fde047 35%, #a7f3d0 50%, #93c5fd 70%, #60a5fa 85%, #2563eb 100%);
            box-shadow: 0 8px 16px rgba(15, 23, 42, 0.08);
        }

        .ctSlider::-moz-range-thumb {
            width: 20px;
            height: 20px;
            border-radius: 999px;
            background: #ffffff;
            border: 2px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 12px 22px rgba(15, 23, 42, 0.20);
        }
        .ctHint { margin-top: 10px; color: #64748b; font-size: 13px; font-weight: 700; }
        .ctDivider { height: 1px; background: #eef2f7; margin: 18px 0; }

        .ctRgbRow { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 12px; }

        .ctBtn {
            width: 100%;
            margin-top: 14px;
            border-radius: 12px;
            height: 52px;
            font-weight: 900;
            font-size: 15px;
            cursor: pointer;
            border: 1px solid transparent;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #ffffff;
            box-shadow: 0 14px 30px rgba(79, 70, 229, 0.20);
        }

        .ctError {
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

        .ctHero {
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            background: #ffffff;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06) inset;
        }
        .ctHeroText { font-weight: 900; font-size: 22px; color: #0f172a; text-align: center; letter-spacing: -0.01em; }

        .ctResGrid { margin-top: 18px; display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .ctResBox {
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 14px;
            background: #f8fafc;
            text-align: center;
        }
        .ctResK { color: #64748b; font-weight: 900; font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; }
        .ctResV { margin-top: 8px; font-weight: 900; color: #0f172a; font-size: 22px; letter-spacing: -0.02em; }
        .ctCopyBtn {
            margin-top: 12px;
            border-radius: 12px;
            height: 38px;
            padding: 0 14px;
            font-weight: 900;
            border: 0;
            background: #6366f1;
            color: #ffffff;
            cursor: pointer;
        }

        .ctPreviewRow {
            margin-top: 16px;
            display: flex;
            gap: 14px;
            align-items: center;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 12px;
            background: #ffffff;
        }
        .ctSwatch { width: 50px; height: 50px; border-radius: 14px; border: 1px solid #e2e8f0; background: #fff; }
        .ctPreviewKey { color: #64748b; font-size: 12px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.08em; }
        .ctPreviewVal { margin-top: 4px; font-weight: 900; color: #0f172a; }

        .ctSection { margin-top: 22px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 18px; padding: 18px; }
        .ctSectionTitle { font-weight: 900; font-size: 22px; color: #0f172a; text-align: center; }
        .ctSectionSub { text-align: center; color: #64748b; font-weight: 700; margin-top: 6px; }
        .ctPresetGrid { margin-top: 18px; display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; }
        @media (max-width: 1100px) { .ctPresetGrid { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 700px) { .ctPresetGrid { grid-template-columns: repeat(2, 1fr); } }
        .ctPreset {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 14px;
            background: #ffffff;
            cursor: pointer;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .ctPreset:hover { transform: translateY(-1px); box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08); }
        .ctPresetSw { height: 40px; border-radius: 10px; border: 1px solid #e2e8f0; }
        .ctPresetName { margin-top: 10px; font-weight: 900; text-align: center; color: #0f172a; }
        .ctPresetK { margin-top: 4px; text-align: center; color: #64748b; font-weight: 800; font-size: 13px; }

        .ctGuide {
            margin-top: 22px;
            border-radius: 20px;
            background: linear-gradient(135deg, #4f46e5 0%, #8b5cf6 100%);
            padding: 22px;
            color: #ffffff;
        }
        .ctGuideTitle { text-align: center; font-weight: 900; font-size: 20px; letter-spacing: -0.01em; }
        .ctGuideGrid { margin-top: 14px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
        @media (max-width: 980px) { .ctGuideGrid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 520px) { .ctGuideGrid { grid-template-columns: 1fr; } }
        .ctGuideCard { background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.18); border-radius: 16px; padding: 14px; }
        .ctGuideH { font-weight: 900; }
        .ctGuideP { margin-top: 8px; font-weight: 700; color: rgba(255,255,255,0.92); font-size: 13px; line-height: 1.5; }

        .ctInfo { margin-top: 26px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 18px; padding: 22px; }
        .ctInfoBadge { display: inline-block; background: #eef2ff; color: #4338ca; padding: 4px 10px; border-radius: 999px; font-weight: 800; font-size: 11px; text-transform: uppercase; letter-spacing: 0.06em; }
        .ctInfoTitle { margin-top: 12px; font-weight: 900; font-size: 40px; letter-spacing: -0.03em; color: #0f172a; }
        .ctInfoAccent { color: #7c3aed; }
        .ctInfoGrid { margin-top: 14px; display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 18px; align-items: center; }
        @media (max-width: 980px) { .ctInfoGrid { grid-template-columns: 1fr; } }
        .ctInfoP { color: #334155; font-size: 14px; line-height: 1.8; font-weight: 700; }
        .ctInfoSubTitle { margin-top: 14px; font-weight: 900; color: #0f172a; }
        .ctInfoList { margin-top: 10px; padding-left: 18px; color: #0f172a; }
        .ctInfoList li { margin: 8px 0; color: #0f172a; font-weight: 700; }
        .ctInfoList strong { font-weight: 900; }
        .ctWheelWrap { display: grid; place-items: center; }
        .ctWheel { width: 260px; max-width: 100%; }
    </style>

    <script>
        (function () {
            const elK = document.getElementById("ctKelvin");
            const elSlider = document.getElementById("ctKelvinSlider");
            const elR = document.getElementById("ctR");
            const elG = document.getElementById("ctG");
            const elB = document.getElementById("ctB");
            const btnFromRgb = document.getElementById("ctFromRgb");
            const err = document.getElementById("ctError");

            const outK = document.getElementById("ctOutK");
            const outRgb = document.getElementById("ctOutRgb");
            const outHex = document.getElementById("ctOutHex");
            const outType = document.getElementById("ctOutType");
            const heroText = document.getElementById("ctHeroText");
            const hero = document.getElementById("ctHero");
            const swatch = document.getElementById("ctSwatch");
            const previewVal = document.getElementById("ctPreviewVal");

            const presets = [
                { name: "Candle Light", k: 1900 },
                { name: "Tungsten 60W", k: 2700 },
                { name: "Halogen", k: 3200 },
                { name: "Fluorescent", k: 4100 },
                { name: "Camera Flash", k: 5500 },
                { name: "Daylight", k: 6500 },
                { name: "Overcast Sky", k: 7000 },
                { name: "Blue Sky", k: 10000 },
            ];

            function clamp(n, min, max) {
                if (!Number.isFinite(n)) return NaN;
                return Math.min(max, Math.max(min, n));
            }

            function showError(message) {
                err.textContent = message || "";
                err.style.display = message ? "block" : "none";
            }

            function kelvinToRgb(kelvin) {
                let temp = kelvin / 100;
                let red, green, blue;

                if (temp <= 66) {
                    red = 255;
                    green = 99.4708025861 * Math.log(temp) - 161.1195681661;
                    if (temp <= 19) {
                        blue = 0;
                    } else {
                        blue = 138.5177312231 * Math.log(temp - 10) - 305.0447927307;
                    }
                } else {
                    red = 329.698727446 * Math.pow(temp - 60, -0.1332047592);
                    green = 288.1221695283 * Math.pow(temp - 60, -0.0755148492);
                    blue = 255;
                }

                return {
                    r: Math.round(clamp(red, 0, 255)),
                    g: Math.round(clamp(green, 0, 255)),
                    b: Math.round(clamp(blue, 0, 255)),
                };
            }

            function rgbToHex(r, g, b) {
                const toHex = (n) => {
                    const s = clamp(n, 0, 255).toString(16).toUpperCase();
                    return s.length === 1 ? "0" + s : s;
                };
                return "#" + toHex(r) + toHex(g) + toHex(b);
            }

            function colorTypeFromKelvin(k) {
                if (k < 3000) return "Warm Light";
                if (k < 4500) return "Neutral White";
                if (k <= 6500) return "Cool Daylight";
                return "Cool Blue";
            }

            function bestKelvinForRgb(r, g, b) {
                const target = { r, g, b };
                let bestK = 6500;
                let bestD = Infinity;

                for (let k = 1000; k <= 12000; k += 10) {
                    const c = kelvinToRgb(k);
                    const d = (c.r - target.r) ** 2 + (c.g - target.g) ** 2 + (c.b - target.b) ** 2;
                    if (d < bestD) {
                        bestD = d;
                        bestK = k;
                    }
                }
                return bestK;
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

            function setKelvin(k) {
                const v = clamp(Math.round(k), 1000, 12000);
                if (!Number.isFinite(v)) return;
                elK.value = String(v);
                elSlider.value = String(v);
                render(v);
            }

            function render(k) {
                showError("");
                const c = kelvinToRgb(k);
                const hex = rgbToHex(c.r, c.g, c.b);
                const type = colorTypeFromKelvin(k);

                outK.textContent = `${k}K`;
                outRgb.textContent = `${c.r}, ${c.g}, ${c.b}`;
                outHex.textContent = hex;
                outType.textContent = type;
                heroText.textContent = `${k}K - ${type}`;
                swatch.style.background = hex;
                previewVal.textContent = hex;
                hero.style.borderColor = "rgba(226, 232, 240, 1)";
            }

            function buildPresets() {
                const wrap = document.getElementById("ctPresets");
                if (!wrap) return;
                wrap.innerHTML = "";
                for (const p of presets) {
                    const rgb = kelvinToRgb(p.k);
                    const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "ctPreset";
                    btn.innerHTML = `
                        <div class="ctPresetSw" style="background:${hex}"></div>
                        <div class="ctPresetName">${p.name}</div>
                        <div class="ctPresetK">${p.k}K</div>
                    `;
                    btn.addEventListener("click", function () {
                        setKelvin(p.k);
                        window.scrollTo({ top: 0, behavior: "smooth" });
                    });
                    wrap.appendChild(btn);
                }
            }

            elK.addEventListener("input", function () {
                const k = clamp(Math.round(toNumber(elK.value)), 1000, 12000);
                if (!Number.isFinite(k)) return;
                elSlider.value = String(k);
                render(k);
            });

            elSlider.addEventListener("input", function () {
                const k = clamp(Math.round(toNumber(elSlider.value)), 1000, 12000);
                if (!Number.isFinite(k)) return;
                elK.value = String(k);
                render(k);
            });

            btnFromRgb.addEventListener("click", function () {
                const r = Math.round(clamp(toNumber(elR.value), 0, 255));
                const g = Math.round(clamp(toNumber(elG.value), 0, 255));
                const b = Math.round(clamp(toNumber(elB.value), 0, 255));
                if (!Number.isFinite(r) || !Number.isFinite(g) || !Number.isFinite(b)) {
                    showError("Please enter valid RGB values (0 to 255).");
                    return;
                }
                const k = bestKelvinForRgb(r, g, b);
                setKelvin(k);
            });

            document.querySelectorAll(".ctCopyBtn").forEach((btn) => {
                btn.addEventListener("click", async function () {
                    const mode = String(btn.getAttribute("data-copy") || "");
                    const kText = outK.textContent || "";
                    const rgbText = outRgb.textContent || "";
                    const hexText = outHex.textContent || "";
                    const typeText = outType.textContent || "";

                    let text = "";
                    if (mode === "kelvin") text = kText;
                    if (mode === "rgb") text = rgbText;
                    if (mode === "hex") text = hexText;
                    if (mode === "type") text = typeText;

                    const ok = await copyText(text);
                    if (ok) {
                        const prev = btn.textContent;
                        btn.textContent = "Copied";
                        setTimeout(() => (btn.textContent = prev), 1200);
                    }
                });
            });

            buildPresets();
            setKelvin(6500);
        })();
    </script>
@endsection
