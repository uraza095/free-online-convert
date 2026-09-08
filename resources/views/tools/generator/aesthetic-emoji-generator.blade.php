@extends('layouts.app', ['title' => ($tool['label'] ?? 'Aesthetic Emoji Generator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    <style>
        .aegWrap {
            max-width: 980px;
            margin: 0 auto;
        }

        .aegTitle {
            margin: 0;
            font-size: 48px;
            line-height: 1.05;
            letter-spacing: -0.03em;
            color: #0f172a;
        }

        .aegSub {
            margin: 8px 0 0 0;
            color: #64748b;
            font-size: 21px;
            line-height: 1.35;
        }

        .aegCard,
        .aegResultCard {
            margin-top: 22px;
            background: #ffffff;
            border: 1px solid #e7edf5;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
        }

        .aegHint {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 14px;
        }

        .aegGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 720px) {
            .aegGrid {
                grid-template-columns: 1fr;
            }
        }

        .aegFieldWrap {
            display: grid;
            gap: 8px;
        }

        .aegLabel {
            color: #334155;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .aegSelect {
            width: 100%;
            height: 52px;
            border: 1px solid #d9e2ec;
            border-radius: 12px;
            background: #ffffff;
            color: #0f172a;
            padding: 0 14px;
            font-size: 15px;
            outline: none;
        }

        .aegSelect:focus {
            border-color: rgba(236, 72, 153, 0.45);
            box-shadow: 0 0 0 4px rgba(236, 72, 153, 0.1);
        }

        .aegActions {
            display: flex;
            gap: 10px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .aegBtnPrimary,
        .aegBtnGhost {
            height: 44px;
            border-radius: 12px;
            padding: 0 20px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
        }

        .aegBtnPrimary {
            border: 0;
            color: #ffffff;
            background: linear-gradient(135deg, #ec4899 0%, #db2777 100%);
            box-shadow: 0 12px 24px rgba(236, 72, 153, 0.22);
        }

        .aegBtnGhost {
            border: 1px solid #d9e2ec;
            background: #ffffff;
            color: #64748b;
        }

        .aegError {
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.16);
            color: #b91c1c;
            border-radius: 12px;
            padding: 10px 12px;
            display: none;
            font-size: 13px;
            font-weight: 700;
        }

        .aegResultCard {
            border-color: #f4d4e6;
            background: linear-gradient(180deg, rgba(252, 248, 251, 1) 0%, rgba(255, 255, 255, 1) 100%);
        }

        .aegComboBox {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            min-height: 92px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            padding: 18px;
        }

        .aegCombo {
            text-align: center;
            font-size: 38px;
            line-height: 1.6;
            letter-spacing: 0.18em;
            word-break: break-word;
        }

        .aegMeta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 14px;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
        }

        .aegMeta strong {
            color: #ec4899;
            font-weight: 900;
        }

        .aegNotes {
            margin: 14px 0 0 0;
            padding-left: 18px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .aegBottomActions {
            margin-top: 16px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        @media (max-width: 640px) {
            .aegBottomActions {
                grid-template-columns: 1fr;
            }
        }

        .aegBottomBtn {
            height: 42px;
            border-radius: 12px;
            border: 1px solid #d9e2ec;
            background: #ffffff;
            color: #64748b;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
        }
    </style>

    <div class="aegWrap">
        <h1 class="aegTitle">{{ $tool['label'] ?? 'Aesthetic Emoji Generator' }}</h1>
        <p class="aegSub">Pick a style and count. Get emoji combos for bios, Discord, and social profiles. No sign-up.</p>

        <div class="aegCard">
            <div class="aegHint">Choose style and how many emojis, then generate.</div>

            <div class="aegGrid">
                <div class="aegFieldWrap">
                    <label class="aegLabel" for="aegStyle">Style</label>
                    <select id="aegStyle" class="aegSelect">
                        <option value="cute" selected>Cute &amp; Kawaii</option>
                        <option value="soft">Soft &amp; Dreamy</option>
                        <option value="coquette">Coquette &amp; Pink</option>
                        <option value="dark">Dark &amp; Moody</option>
                        <option value="nature">Nature &amp; Cottagecore</option>
                        <option value="cosmic">Cosmic &amp; Night</option>
                        <option value="luxury">Luxury &amp; Glossy</option>
                        <option value="minimal">Minimal &amp Clean</option>
                    </select>
                </div>

                <div class="aegFieldWrap">
                    <label class="aegLabel" for="aegCount">Count</label>
                    <select id="aegCount" class="aegSelect">
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5" selected>5</option>
                        <option value="6">6</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                    </select>
                </div>
            </div>

            <div class="aegActions">
                <button id="aegGenerate" class="aegBtnPrimary" type="button">Generate</button>
                <button id="aegReset" class="aegBtnGhost" type="button">Reset</button>
            </div>

            <div id="aegError" class="aegError"></div>
        </div>

        <div class="aegResultCard">
            <div class="aegComboBox">
                <div id="aegCombo" class="aegCombo">💖 💕 🌸 🌙 🎈</div>
            </div>

            <div class="aegMeta">
                <div>STYLE <strong id="aegStyleLabel">Cute &amp; Kawaii</strong></div>
                <div>COUNT <strong id="aegCountLabel">5</strong></div>
            </div>

            <ul id="aegNotes" class="aegNotes"></ul>

            <div class="aegBottomActions">
                <button id="aegCopy" class="aegBottomBtn" type="button">Copy</button>
                <button id="aegNew" class="aegBottomBtn" type="button">New combo</button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const styleInput = document.getElementById("aegStyle");
            const countInput = document.getElementById("aegCount");
            const errorBox = document.getElementById("aegError");
            const comboBox = document.getElementById("aegCombo");
            const styleLabelBox = document.getElementById("aegStyleLabel");
            const countLabelBox = document.getElementById("aegCountLabel");
            const notesBox = document.getElementById("aegNotes");
            const styleDefaults = {
                cute: "Cute & Kawaii",
                soft: "Soft & Dreamy",
                coquette: "Coquette & Pink",
                dark: "Dark & Moody",
                nature: "Nature & Cottagecore",
                cosmic: "Cosmic & Night",
                luxury: "Luxury & Glossy",
                minimal: "Minimal & Clean"
            };

            const stylePools = {
                cute: ["💖", "💕", "🌸", "🌙", "🎀", "🧸", "🍓", "✨", "🐰", "☁️", "🍡", "🎈", "🩷", "💗"],
                soft: ["☁️", "🫧", "🌷", "🕊️", "🌤️", "🌙", "💫", "🪞", "🧁", "🪷", "🤍", "🌊", "🕯️", "🌼"],
                coquette: ["🎀", "💋", "🩰", "🌸", "💌", "🕯️", "🩷", "🍓", "🫶", "💎", "🧁", "✨", "👛", "🪞"],
                dark: ["🖤", "🥀", "🌒", "🕷️", "⛓️", "🦇", "🌫️", "🔮", "🕯️", "☠️", "🩶", "🌑", "🗝️", "⚫"],
                nature: ["🌿", "🍄", "🪵", "🌼", "🦋", "🌷", "🐝", "☀️", "🍃", "🧺", "🌸", "🌻", "🫖", "🐇"],
                cosmic: ["🌙", "⭐", "☄️", "🪐", "🌌", "✨", "💫", "🔭", "🌠", "🫧", "🔮", "🌃", "🌜", "☁️"],
                luxury: ["💎", "🥂", "✨", "👑", "🖤", "🤍", "💫", "🕶️", "🪞", "📸", "🛍️", "🍸", "🌟", "🕯️"],
                minimal: ["✦", "✧", "•", "○", "□", "△", "☁️", "🌿", "🤍", "🫧", "✿", "⌇", "☼", "⋆"]
            };

            const styleNotes = {
                cute: [
                    "Kawaii style works well for lifestyle and personal accounts.",
                    "Copy these emojis to your clipboard for instant use."
                ],
                soft: [
                    "Dreamy combos fit journals, wellness pages, and mood boards.",
                    "Light symbols pair nicely with calm usernames and bios."
                ],
                coquette: [
                    "Coquette sets work best for pink, romantic, and fashion themes.",
                    "Mix bows, sparkle, and beauty icons for profile accents."
                ],
                dark: [
                    "Moody combos fit alt, goth, or mystery-inspired pages.",
                    "Use with lowercase bios for a stronger dark aesthetic."
                ],
                nature: [
                    "Cottagecore sets are great for art, book, and slow-living pages.",
                    "Leaf and flower mixes feel balanced in bios and captions."
                ],
                cosmic: [
                    "Night-themed combos fit astrology, edits, and dreamy profiles.",
                    "Stars and moon icons work well as decorative separators."
                ],
                luxury: [
                    "Glossy symbols suit fashion, beauty, and premium branding.",
                    "Keep combos short for cleaner upscale profile styling."
                ],
                minimal: [
                    "Minimal combos help bios stay clean without looking empty.",
                    "Try one symbol on each side of your name for subtle styling."
                ]
            };

            function setError(message) {
                errorBox.textContent = message || "";
                errorBox.style.display = message ? "block" : "none";
            }

            function getRandomInt(maxExclusive) {
                if (maxExclusive <= 0) {
                    return 0;
                }

                const cryptoObj = window.crypto || window.msCrypto;
                if (cryptoObj && cryptoObj.getRandomValues) {
                    const buf = new Uint32Array(1);
                    const limit = Math.floor(0xffffffff / maxExclusive) * maxExclusive;
                    while (true) {
                        cryptoObj.getRandomValues(buf);
                        const value = buf[0];
                        if (value < limit) {
                            return value % maxExclusive;
                        }
                    }
                }

                return Math.floor(Math.random() * maxExclusive);
            }

            function sampleUnique(pool, count) {
                const out = [];
                const used = new Set();

                while (out.length < count && used.size < pool.length) {
                    const value = pool[getRandomInt(pool.length)];
                    if (used.has(value)) {
                        continue;
                    }
                    used.add(value);
                    out.push(value);
                }

                return out;
            }

            function renderNotes(styleKey) {
                const notes = styleNotes[styleKey] || [];
                notesBox.innerHTML = "";
                for (const note of notes) {
                    const item = document.createElement("li");
                    item.textContent = note;
                    notesBox.appendChild(item);
                }
            }

            function generateCombo() {
                setError("");
                const styleKey = styleInput.value;
                const count = Number(countInput.value);
                const pool = stylePools[styleKey] || [];

                if (!pool.length) {
                    setError("This style is not available right now.");
                    return;
                }

                if (!Number.isInteger(count) || count < 3 || count > 8) {
                    setError("Count must be between 3 and 8.");
                    return;
                }

                const combo = sampleUnique(pool, Math.min(count, pool.length));
                comboBox.textContent = combo.join(" ");
                styleLabelBox.textContent = styleDefaults[styleKey] || styleKey;
                countLabelBox.textContent = String(combo.length);
                renderNotes(styleKey);
            }

            async function copyText(text) {
                const value = String(text || "");
                if (!value) {
                    return;
                }

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(value);
                    return;
                }

                const area = document.createElement("textarea");
                area.value = value;
                area.style.position = "fixed";
                area.style.left = "-9999px";
                document.body.appendChild(area);
                area.focus();
                area.select();
                document.execCommand("copy");
                document.body.removeChild(area);
            }

            document.getElementById("aegGenerate").addEventListener("click", generateCombo);
            document.getElementById("aegNew").addEventListener("click", generateCombo);
            document.getElementById("aegCopy").addEventListener("click", async function () {
                await copyText(comboBox.textContent);
                this.textContent = "Copied";
                window.setTimeout(() => {
                    this.textContent = "Copy";
                }, 1200);
            });
            document.getElementById("aegReset").addEventListener("click", function () {
                styleInput.value = "cute";
                countInput.value = "5";
                generateCombo();
            });

            generateCombo();
        })();
    </script>
@endsection

