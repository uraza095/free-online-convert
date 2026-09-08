@php
    $platformLabel = $platformLabel ?? 'Platform';
    $platformIcon = $platformIcon ?? 'fas fa-wand-magic-sparkles';
    $badgeColor = $badgeColor ?? '#be185d';
    $badgeBackground = $badgeBackground ?? 'linear-gradient(135deg, rgba(244, 114, 182, 0.14) 0%, rgba(99, 102, 241, 0.12) 100%)';
    $buttonGradient = $buttonGradient ?? 'linear-gradient(135deg, #f43f5e 0%, #8b5cf6 100%)';
    $buttonShadow = $buttonShadow ?? 'rgba(244, 63, 94, 0.18)';
    $previewGradient = $previewGradient ?? 'linear-gradient(135deg, #111827 0%, #1f2937 50%, #4c1d95 100%)';
    $title = $title ?? ($platformLabel.' Stylish Name Generator');
    $description = $description ?? ('Create stylish '.$platformLabel.' names with fancy Unicode fonts, decorative symbols, and ready-to-copy nickname styles.');
    $inputPlaceholder = $inputPlaceholder ?? ('Enter your '.$platformLabel.' name...');
    $previewDescription = $previewDescription ?? ('Aesthetic, readable, and ready to paste into your '.$platformLabel.' profile.');
    $examples = $examples ?? ['creator vibe', 'viral king', 'cool editor', 'trend zone', 'daily creator', 'glow maker'];
@endphp

<style>
    .ssnWrap {
        max-width: 1120px;
        margin: 0 auto;
    }

    .ssnHero {
        display: grid;
        grid-template-columns: minmax(0, 1.05fr) minmax(320px, 0.95fr);
        gap: 22px;
        align-items: stretch;
    }

    .ssnCard {
        background: #ffffff;
        border: 1px solid #eef2f7;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
    }

    .ssnBadge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: {{ $badgeColor }};
        background: {{ $badgeBackground }};
    }

    .ssnTitle {
        margin: 16px 0 0 0;
        font-size: 40px;
        line-height: 1.05;
        letter-spacing: -0.03em;
    }

    .ssnSub {
        margin: 14px 0 0 0;
        color: #475569;
        font-size: 15px;
        line-height: 1.7;
        max-width: 700px;
    }

    .ssnPanelTitle {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    .ssnPanelSub {
        margin: 8px 0 0 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.6;
    }

    .ssnInputRow {
        margin-top: 18px;
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .ssnInput {
        flex: 1;
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 18px;
        font-size: 18px;
        font-weight: 700;
        outline: none;
        background: #ffffff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .ssnInput:focus {
        border-color: rgba(79, 70, 229, 0.28);
        box-shadow: 0 14px 30px rgba(79, 70, 229, 0.1);
    }

    .ssnBtn {
        border: 0;
        border-radius: 16px;
        padding: 16px 20px;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        white-space: nowrap;
    }

    .ssnBtnPrimary {
        color: #ffffff;
        background: {{ $buttonGradient }};
        box-shadow: 0 14px 28px {{ $buttonShadow }};
    }

    .ssnBtnMuted {
        color: #0f172a;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .ssnHint {
        margin-top: 14px;
        color: #64748b;
        font-size: 13px;
    }

    .ssnChipRow {
        margin-top: 18px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .ssnChip {
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        background: #ffffff;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
    }

    .ssnStatGrid {
        margin-top: 18px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .ssnStat {
        border: 1px solid #eef2f7;
        border-radius: 16px;
        background: linear-gradient(135deg, #fff1f2 0%, #faf5ff 100%);
        padding: 16px;
    }

    .ssnStatValue {
        font-size: 24px;
        font-weight: 900;
        color: #0f172a;
    }

    .ssnStatLabel {
        margin-top: 4px;
        color: #64748b;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        font-weight: 700;
    }

    .ssnPreview {
        margin-top: 22px;
        min-height: 210px;
        border-radius: 22px;
        padding: 24px;
        background:
            radial-gradient(circle at top left, rgba(255, 255, 255, 0.14), transparent 32%),
            {{ $previewGradient }};
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
    }

    .ssnPreviewLabel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: rgba(255, 255, 255, 0.82);
        font-size: 12px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        font-weight: 700;
    }

    .ssnPreviewName {
        margin-top: 22px;
        font-size: 34px;
        line-height: 1.25;
        font-weight: 800;
        word-break: break-word;
    }

    .ssnPreviewBio {
        margin-top: 12px;
        color: rgba(255, 255, 255, 0.78);
        font-size: 14px;
        line-height: 1.6;
    }

    .ssnSection {
        margin-top: 26px;
    }

    .ssnSectionHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .ssnSectionTitle {
        margin: 0;
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
    }

    .ssnSectionCopy {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        padding: 10px 14px;
        cursor: pointer;
        font-weight: 800;
        color: #0f172a;
    }

    .ssnResults {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .ssnResult {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 12px;
        align-items: start;
        padding: 16px 18px;
        border: 1px solid #eef2f7;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
    }

    .ssnResultLabel {
        grid-column: 1 / -1;
        color: #64748b;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .ssnResultValue {
        color: #0f172a;
        font-size: 20px;
        line-height: 1.5;
        font-weight: 800;
        word-break: break-word;
    }

    .ssnCopyBtn {
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 12px;
        padding: 11px 14px;
        cursor: pointer;
        font-weight: 800;
        color: #0f172a;
        align-self: end;
    }

    .ssnInfoGrid {
        margin-top: 26px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .ssnInfoCard {
        border: 1px solid #eef2f7;
        border-radius: 18px;
        background: #ffffff;
        padding: 20px;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
    }

    .ssnInfoCard h3 {
        margin: 0;
        font-size: 18px;
        color: #0f172a;
    }

    .ssnInfoCard p {
        margin: 10px 0 0 0;
        color: #64748b;
        font-size: 14px;
        line-height: 1.7;
    }

    .ssnEmpty {
        padding: 22px;
        border: 1px dashed #cbd5e1;
        border-radius: 18px;
        color: #64748b;
        background: #f8fafc;
        grid-column: 1 / -1;
    }

    @media (max-width: 960px) {
        .ssnHero {
            grid-template-columns: 1fr;
        }

        .ssnResults {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ssnResult {
            grid-template-columns: 1fr;
        }

        .ssnInfoGrid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 640px) {
        .ssnTitle {
            font-size: 32px;
        }

        .ssnInputRow {
            flex-direction: column;
            align-items: stretch;
        }

        .ssnStatGrid,
        .ssnResults {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="ssnWrap">
    <div class="ssnHero">
        <section class="ssnCard">
            <span class="ssnBadge"><i class="{{ $platformIcon }}"></i> {{ $platformLabel }} Tool</span>
            <h1 class="ssnTitle">{{ $title }}</h1>
            <p class="ssnSub">{{ $description }}</p>

            <div class="ssnInputRow">
                <input
                    id="ssnInput"
                    class="ssnInput"
                    type="text"
                    maxlength="32"
                    value="{{ $examples[0] ?? 'creator vibe' }}"
                    placeholder="{{ $inputPlaceholder }}"
                    autocomplete="off"
                >
                <button id="ssnGenerateBtn" class="ssnBtn ssnBtnPrimary" type="button">Generate Styles</button>
                <button id="ssnClearBtn" class="ssnBtn ssnBtnMuted" type="button">Clear</button>
            </div>

            <div class="ssnHint">Best results come from short, readable names. Stylish fonts look great when they stay easy to read on mobile.</div>

            <div class="ssnChipRow">
                @foreach ($examples as $example)
                    <button class="ssnChip" type="button" data-example="{{ $example }}">{{ $example }}</button>
                @endforeach
            </div>

            <div class="ssnStatGrid">
                <div class="ssnStat">
                    <div class="ssnStatValue" id="ssnFontCount">0</div>
                    <div class="ssnStatLabel">Font Styles</div>
                </div>
                <div class="ssnStat">
                    <div class="ssnStatValue" id="ssnDecorCount">0</div>
                    <div class="ssnStatLabel">Decorated Names</div>
                </div>
                <div class="ssnStat">
                    <div class="ssnStatValue" id="ssnCharCount">0</div>
                    <div class="ssnStatLabel">Characters</div>
                </div>
            </div>
        </section>

        <section class="ssnCard">
            <h2 class="ssnPanelTitle">Profile Preview</h2>
            <p class="ssnPanelSub">See how a stylish version looks before you copy it into your display name, username ideas, or profile bio.</p>

            <div class="ssnPreview">
                <div>
                    <div class="ssnPreviewLabel"><i class="{{ $platformIcon }}"></i> Featured Style Preview</div>
                    <div class="ssnPreviewName" id="ssnPreviewName">{{ $examples[0] ?? 'creator vibe' }}</div>
                </div>
                <div class="ssnPreviewBio" id="ssnPreviewBio">{{ $previewDescription }}</div>
            </div>
        </section>
    </div>

    <section class="ssnSection">
        <div class="ssnSectionHeader">
            <h2 class="ssnSectionTitle">Fancy Font Styles</h2>
            <button id="ssnCopyFontsBtn" class="ssnSectionCopy" type="button">Copy All Fonts</button>
        </div>
        <div id="ssnFontResults" class="ssnResults"></div>
    </section>

    <section class="ssnSection">
        <div class="ssnSectionHeader">
            <h2 class="ssnSectionTitle">Decorated {{ $platformLabel }} Name Styles</h2>
            <button id="ssnCopyDecorBtn" class="ssnSectionCopy" type="button">Copy All Decorated</button>
        </div>
        <div id="ssnDecorResults" class="ssnResults"></div>
    </section>

    <section class="ssnInfoGrid">
        <div class="ssnInfoCard">
            <h3>How To Use</h3>
            <p>Enter your name, choose any generated style, then click copy. Paste it into your {{ $platformLabel }} profile name, bio, or content branding.</p>
        </div>
        <div class="ssnInfoCard">
            <h3>Best Practice</h3>
            <p>Stylish fonts work best when they stay readable. Clean and memorable names usually perform better than overly complex symbol combinations.</p>
        </div>
        <div class="ssnInfoCard">
            <h3>What You Get</h3>
            <p>This generator includes wide, tiny, bold, italic, monospace, circled, underline, strike-through, and decorative symbol combinations.</p>
        </div>
    </section>
</div>

<script>
    (function () {
        const platformLabel = @json($platformLabel);
        const input = document.getElementById("ssnInput");
        const previewName = document.getElementById("ssnPreviewName");
        const previewBio = document.getElementById("ssnPreviewBio");
        const fontResults = document.getElementById("ssnFontResults");
        const decorResults = document.getElementById("ssnDecorResults");
        const copyFontsBtn = document.getElementById("ssnCopyFontsBtn");
        const copyDecorBtn = document.getElementById("ssnCopyDecorBtn");
        const fontCount = document.getElementById("ssnFontCount");
        const decorCount = document.getElementById("ssnDecorCount");
        const charCount = document.getElementById("ssnCharCount");
        const exampleButtons = Array.from(document.querySelectorAll("[data-example]"));

        let currentFontValues = [];
        let currentDecorValues = [];

        function escapeHtml(value) {
            return String(value)
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function transformMath(text, starts) {
            return Array.from(String(text || "")).map(function (char) {
                const code = char.codePointAt(0);

                if (code >= 97 && code <= 122 && typeof starts.lower === "number") {
                    return String.fromCodePoint(starts.lower + (code - 97));
                }

                if (code >= 65 && code <= 90 && typeof starts.upper === "number") {
                    return String.fromCodePoint(starts.upper + (code - 65));
                }

                if (code >= 48 && code <= 57 && typeof starts.digit === "number") {
                    return String.fromCodePoint(starts.digit + (code - 48));
                }

                return char;
            }).join("");
        }

        function buildMappedStyle(text, map) {
            return Array.from(String(text || "")).map(function (char) {
                return Object.prototype.hasOwnProperty.call(map, char) ? map[char] : char;
            }).join("");
        }

        function applyCombining(text, mark) {
            return Array.from(String(text || "")).map(function (char) {
                return char === " " ? char : char + mark;
            }).join("");
        }

        function toFullWidth(text) {
            return Array.from(String(text || "")).map(function (char) {
                if (char === " ") {
                    return " ";
                }

                const code = char.codePointAt(0);
                if (code >= 33 && code <= 126) {
                    return String.fromCodePoint(code + 65248);
                }

                return char;
            }).join("");
        }

        function toCircled(text) {
            return Array.from(String(text || "")).map(function (char) {
                const code = char.codePointAt(0);

                if (code >= 65 && code <= 90) {
                    return String.fromCodePoint(0x24B6 + (code - 65));
                }

                if (code >= 97 && code <= 122) {
                    return String.fromCodePoint(0x24D0 + (code - 97));
                }

                if (char === "0") {
                    return "⓪";
                }

                if (code >= 49 && code <= 57) {
                    return String.fromCodePoint(0x2460 + (code - 49));
                }

                return char;
            }).join("");
        }

        function toSquared(text) {
            return Array.from(String(text || "").toUpperCase()).map(function (char) {
                const code = char.codePointAt(0);

                if (code >= 65 && code <= 90) {
                    return String.fromCodePoint(0x1F130 + (code - 65));
                }

                return char;
            }).join("");
        }

        const smallCapsMap = {
            a: "ᴀ", b: "ʙ", c: "ᴄ", d: "ᴅ", e: "ᴇ", f: "ꜰ", g: "ɢ", h: "ʜ", i: "ɪ", j: "ᴊ",
            k: "ᴋ", l: "ʟ", m: "ᴍ", n: "ɴ", o: "ᴏ", p: "ᴘ", q: "ǫ", r: "ʀ", s: "ꜱ", t: "ᴛ",
            u: "ᴜ", v: "ᴠ", w: "ᴡ", x: "x", y: "ʏ", z: "ᴢ",
            A: "ᴀ", B: "ʙ", C: "ᴄ", D: "ᴅ", E: "ᴇ", F: "ꜰ", G: "ɢ", H: "ʜ", I: "ɪ", J: "ᴊ",
            K: "ᴋ", L: "ʟ", M: "ᴍ", N: "ɴ", O: "ᴏ", P: "ᴘ", Q: "ǫ", R: "ʀ", S: "ꜱ", T: "ᴛ",
            U: "ᴜ", V: "ᴠ", W: "ᴡ", X: "x", Y: "ʏ", Z: "ᴢ"
        };

        const superscriptMap = {
            a: "ᵃ", b: "ᵇ", c: "ᶜ", d: "ᵈ", e: "ᵉ", f: "ᶠ", g: "ᵍ", h: "ʰ", i: "ᶦ", j: "ʲ",
            k: "ᵏ", l: "ˡ", m: "ᵐ", n: "ⁿ", o: "ᵒ", p: "ᵖ", q: "q", r: "ʳ", s: "ˢ", t: "ᵗ",
            u: "ᵘ", v: "ᵛ", w: "ʷ", x: "ˣ", y: "ʸ", z: "ᶻ",
            A: "ᴬ", B: "ᴮ", C: "ᶜ", D: "ᴰ", E: "ᴱ", F: "ᶠ", G: "ᴳ", H: "ᴴ", I: "ᴵ", J: "ᴶ",
            K: "ᴷ", L: "ᴸ", M: "ᴹ", N: "ᴺ", O: "ᴼ", P: "ᴾ", Q: "Q", R: "ᴿ", S: "ˢ", T: "ᵀ",
            U: "ᵁ", V: "ⱽ", W: "ᵂ", X: "ˣ", Y: "ʸ", Z: "ᶻ",
            0: "⁰", 1: "¹", 2: "²", 3: "³", 4: "⁴", 5: "⁵", 6: "⁶", 7: "⁷", 8: "⁸", 9: "⁹"
        };

        const styleDefinitions = [
            { label: "Wide", transform: function (text) { return toFullWidth(text); } },
            { label: "Tiny", transform: function (text) { return buildMappedStyle(text, superscriptMap); } },
            { label: "Small Caps", transform: function (text) { return buildMappedStyle(text, smallCapsMap); } },
            { label: "Bold", transform: function (text) { return transformMath(text, { upper: 0x1D5D4, lower: 0x1D5EE, digit: 0x1D7EC }); } },
            { label: "Italic", transform: function (text) { return transformMath(text, { upper: 0x1D608, lower: 0x1D622 }); } },
            { label: "Bold Italic", transform: function (text) { return transformMath(text, { upper: 0x1D63C, lower: 0x1D656, digit: 0x1D7F6 }); } },
            { label: "Script", transform: function (text) { return transformMath(text, { upper: 0x1D4D0, lower: 0x1D4EA }); } },
            { label: "Fraktur", transform: function (text) { return transformMath(text, { upper: 0x1D56C, lower: 0x1D586 }); } },
            { label: "Mono", transform: function (text) { return transformMath(text, { upper: 0x1D670, lower: 0x1D68A, digit: 0x1D7F6 }); } },
            { label: "Circled", transform: function (text) { return toCircled(text); } },
            { label: "Squared", transform: function (text) { return toSquared(text); } },
            { label: "Underline", transform: function (text) { return applyCombining(text, "\u0332"); } },
            { label: "Double Underline", transform: function (text) { return applyCombining(text, "\u0333"); } },
            { label: "Strike Through", transform: function (text) { return applyCombining(text, "\u0336"); } },
            { label: "Dots", transform: function (text) { return applyCombining(text, "\u0307"); } },
            { label: "Hearts Between", transform: function (text) { return Array.from(String(text || "")).join(" ♥ "); } },
        ];

        function uniqueValues(items) {
            const seen = new Set();
            return items.filter(function (item) {
                const key = String(item.value || "");
                if (!key || seen.has(key)) {
                    return false;
                }
                seen.add(key);
                return true;
            });
        }

        function getDecoratedStyles(name, fonts) {
            const script = fonts.find(function (item) { return item.label === "Script"; })?.value || name;
            const bold = fonts.find(function (item) { return item.label === "Bold"; })?.value || name;
            const tiny = fonts.find(function (item) { return item.label === "Tiny"; })?.value || name;
            const smallCaps = fonts.find(function (item) { return item.label === "Small Caps"; })?.value || name;
            const wide = fonts.find(function (item) { return item.label === "Wide"; })?.value || name;
            const mono = fonts.find(function (item) { return item.label === "Mono"; })?.value || name;

            return uniqueValues([
                { label: "Crown", value: "👑 " + script + " 👑" },
                { label: "Butterfly", value: "🦋⃟ " + name + " 🦋⃟" },
                { label: "Attitude", value: "❂͜͡ " + bold + " ࿐" },
                { label: "Elegant Frame", value: "꧁ " + script + " ꧂" },
                { label: "Royal", value: "༒ " + wide + " ༒" },
                { label: "Soft Hearts", value: "♥ " + smallCaps + " ♥" },
                { label: "Official", value: "◈➻❥ " + mono + " ❤⃟" },
                { label: "Moon", value: "☾ " + script + " ☽" },
                { label: "Starry", value: "★彡 " + name + " 彡★" },
                { label: "Cute", value: "ꕤ " + tiny + " ꕤ" },
                { label: "Aesthetic", value: "✧･ﾟ " + script + " ･ﾟ✧" },
                { label: "Minimal", value: "『" + name + "』" },
            ]);
        }

        function copyText(text, button, fallbackLabel) {
            navigator.clipboard.writeText(String(text || "")).then(function () {
                const previous = fallbackLabel || button.textContent;
                button.textContent = "Copied";
                window.setTimeout(function () {
                    button.textContent = previous;
                }, 900);
            }).catch(function () {
                button.textContent = "Copy manually";
                window.setTimeout(function () {
                    button.textContent = fallbackLabel || "Copy";
                }, 1200);
            });
        }

        function renderSection(container, items) {
            if (!items.length) {
                container.innerHTML = '<div class="ssnEmpty">Enter a name to generate stylish ' + escapeHtml(platformLabel) + ' name ideas.</div>';
                return;
            }

            container.innerHTML = items.map(function (item) {
                return '' +
                    '<div class="ssnResult">' +
                        '<div class="ssnResultLabel">' + escapeHtml(item.label) + '</div>' +
                        '<div class="ssnResultValue">' + escapeHtml(item.value) + '</div>' +
                        '<button class="ssnCopyBtn" type="button" data-copy="' + escapeHtml(item.value) + '">Copy</button>' +
                    '</div>';
            }).join("");

            Array.from(container.querySelectorAll("[data-copy]")).forEach(function (button) {
                button.addEventListener("click", function () {
                    copyText(button.getAttribute("data-copy") || "", button, "Copy");
                });
            });
        }

        function buildFontStyles(name) {
            return uniqueValues(styleDefinitions.map(function (style) {
                return {
                    label: style.label,
                    value: style.transform(name),
                };
            }));
        }

        function renderAll() {
            const rawName = String(input.value || "").trim();
            const safeName = rawName || "your name";
            const fonts = buildFontStyles(safeName);
            const decorated = getDecoratedStyles(safeName, fonts);

            currentFontValues = fonts.map(function (item) { return item.value; });
            currentDecorValues = decorated.map(function (item) { return item.value; });

            renderSection(fontResults, fonts);
            renderSection(decorResults, decorated);

            previewName.textContent = fonts[6] ? fonts[6].value : safeName;
            previewBio.textContent = "Use " + (decorated[0] ? decorated[0].value : safeName) + " in your " + platformLabel + " profile for a stylish branded look.";

            fontCount.textContent = String(fonts.length);
            decorCount.textContent = String(decorated.length);
            charCount.textContent = String(rawName.length);
        }

        document.getElementById("ssnGenerateBtn").addEventListener("click", renderAll);
        document.getElementById("ssnClearBtn").addEventListener("click", function () {
            input.value = "";
            renderAll();
            input.focus();
        });

        input.addEventListener("input", renderAll);
        input.addEventListener("keydown", function (event) {
            if (event.key === "Enter") {
                event.preventDefault();
                renderAll();
            }
        });

        exampleButtons.forEach(function (button) {
            button.addEventListener("click", function () {
                input.value = button.getAttribute("data-example") || "";
                renderAll();
                input.focus();
            });
        });

        copyFontsBtn.addEventListener("click", function () {
            copyText(currentFontValues.join("\n"), copyFontsBtn, "Copy All Fonts");
        });

        copyDecorBtn.addEventListener("click", function () {
            copyText(currentDecorValues.join("\n"), copyDecorBtn, "Copy All Decorated");
        });

        renderAll();
    })();
</script>
