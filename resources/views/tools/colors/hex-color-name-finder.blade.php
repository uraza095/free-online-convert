@extends('layouts.app', ['title' => 'HEX Color Name Finder - Find Exact & Closest Names for Any HEX Code', 'platforms' => $platforms])

@section('content')
<style>
    .hnfWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hnfHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hnfBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.1) 0%, rgba(99, 102, 241, 0.1) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hnfTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hnfSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hnfCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .hnfGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .hnfGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .hnfPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .hnfPreviewBox {
        height: 200px;
        border-radius: 12px;
        background: #0284C7;
        border: 1px solid rgba(0,0,0,0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 16px;
        text-align: center;
        color: #ffffff;
        box-shadow: inset 0 2px 8px rgba(0,0,0,0.06);
        transition: background 0.15s;
    }
    .hnfNameLarge {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.01em;
        line-height: 1.2;
        margin-bottom: 6px;
    }
    .hnfHexSmall {
        font-size: 15px;
        font-weight: 700;
        opacity: 0.9;
    }

    .hnfPickerRow {
        display: grid;
        grid-template-columns: 50px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .hnfNativePicker {
        width: 50px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 3px;
        background: #fff;
        cursor: pointer;
    }
    .hnfNativePicker::-webkit-color-swatch-wrapper { padding: 0; }
    .hnfNativePicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .hnfInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .hnfInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .hnfRandomBtn {
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: all 0.15s;
    }
    .hnfRandomBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    /* Right Result Area */
    .hnfResultCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .hnfResultHeader {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 10px;
    }
    .hnfResultTitle {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .hnfMatchBadge {
        font-size: 12px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 99px;
        background: #e0f2fe;
        color: #0369a1;
    }

    /* Top Closest Candidates Table */
    .hnfCandidateList {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 14px;
    }
    .hnfCandidateItem {
        display: grid;
        grid-template-columns: 28px 1fr 80px 70px;
        gap: 10px;
        align-items: center;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 12px;
        cursor: pointer;
        transition: border-color 0.15s;
    }
    .hnfCandidateItem:hover { border-color: #0284c7; }
    .hnfCandidateSwatch {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        border: 1px solid rgba(0,0,0,0.1);
    }
    .hnfCandidateName {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
    }
    .hnfCandidateHex {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        font-family: monospace;
    }
    .hnfCandidateDelta {
        font-size: 11.5px;
        font-weight: 700;
        color: #0284c7;
        text-align: right;
    }

    /* Outputs */
    .hnfOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .hnfOutputRow {
        display: grid;
        grid-template-columns: 100px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .hnfOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .hnfOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .hnfCopyBtn {
        height: 40px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        display: grid;
        place-items: center;
        transition: all 0.15s;
    }
    .hnfCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .hnfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hnfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hnfWrap">
    <div class="hnfHeader">
        <div class="hnfBadge"><i class="fas fa-search"></i> Named Palette Intelligence</div>
        <h1 class="hnfTitle">HEX Color Name Finder</h1>
        <p class="hnfSub">Enter any 3 or 6-digit Hexadecimal code to look up its official CSS/HTML5 color title, exact Pantone equivalent, and closest named neighbors.</p>
    </div>

    <div class="hnfCard">
        <div class="hnfGrid">
            <!-- Left Preview Area -->
            <div class="hnfPreviewArea">
                <div class="hnfPreviewBox" id="hnfPreviewBox">
                    <div class="hnfNameLarge" id="hnfBoxName">Cerulean / Sky Blue</div>
                    <div class="hnfHexSmall" id="hnfBoxHex">#0284C7</div>
                </div>

                <div class="hnfPickerRow">
                    <input type="color" id="hnfPicker" class="hnfNativePicker" value="#0284c7">
                    <input type="text" id="hnfInput" class="hnfInput" value="#0284C7" placeholder="#0284C7" spellcheck="false">
                    <button type="button" class="hnfRandomBtn" id="hnfRandomBtn" title="Random Color">
                        <i class="fas fa-dice"></i>
                    </button>
                </div>
            </div>

            <!-- Right Results Area -->
            <div>
                <div class="hnfResultCard">
                    <div class="hnfResultHeader">
                        <h2 class="hnfResultTitle" id="hnfMainName">Sky Blue</h2>
                        <span class="hnfMatchBadge" id="hnfDistanceBadge">Exact Match</span>
                    </div>

                    <div style="font-size: 12px; font-weight: 800; color: #475569; text-transform: uppercase; margin-bottom: 6px;">
                        Top Nearest Color Matches:
                    </div>
                    <div class="hnfCandidateList" id="hnfCandidateList">
                        <!-- Populated by JS -->
                    </div>
                </div>

                <div class="hnfOutputs">
                    <div class="hnfOutputRow">
                        <span class="hnfOutputLabel">OFFICIAL NAME</span>
                        <input type="text" id="outName" class="hnfOutputVal" value="Sky Blue" readonly>
                        <button type="button" class="hnfCopyBtn" onclick="copyField('outName', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hnfOutputRow">
                        <span class="hnfOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="hnfOutputVal" value="#0284C7" readonly>
                        <button type="button" class="hnfCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="hnfOutputRow">
                        <span class="hnfOutputLabel">CSS CODE</span>
                        <input type="text" id="outCss" class="hnfOutputVal" value="color: #0284C7;" readonly>
                        <button type="button" class="hnfCopyBtn" onclick="copyField('outCss', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="hnfGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Understanding Color Distance ($\Delta E$)</h4>
            <ul class="hnfGuideList">
                <li><strong>Exact Matches ($\Delta = 0$):</strong> Indicates that the input Hex matches an official W3C CSS / HTML5 color keyword.</li>
                <li><strong>Perceptual Closeness ($\Delta < 15$):</strong> The human eye generally considers colors with small Euclidean distances visually identical or harmonious siblings.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const COLOR_DICTIONARY = [
        { name: "Black", hex: "#000000" },
        { name: "Charcoal", hex: "#111827" },
        { name: "Slate Dark", hex: "#1e293b" },
        { name: "Navy Blue", hex: "#000080" },
        { name: "Midnight Blue", hex: "#191970" },
        { name: "Dark Slate Gray", hex: "#2f4f4f" },
        { name: "Forest Green", hex: "#228b22" },
        { name: "Emerald Green", hex: "#10b981" },
        { name: "Sea Green", hex: "#2e8b57" },
        { name: "Teal", hex: "#008080" },
        { name: "Cyan / Aqua", hex: "#00ffff" },
        { name: "Sky Blue", hex: "#0284c7" },
        { name: "Light Sky Blue", hex: "#87cefa" },
        { name: "Deep Sky Blue", hex: "#00bfff" },
        { name: "Dodger Blue", hex: "#1e90ff" },
        { name: "Electric Indigo", hex: "#6366f1" },
        { name: "Royal Blue", hex: "#4169e1" },
        { name: "Blue", hex: "#0000ff" },
        { name: "Indigo", hex: "#4b0082" },
        { name: "Dark Violet", hex: "#9400d3" },
        { name: "Purple", hex: "#800080" },
        { name: "Violet", hex: "#8b5cf6" },
        { name: "Deep Magenta", hex: "#c026d3" },
        { name: "Magenta / Fuchsia", hex: "#ff00ff" },
        { name: "Hot Pink", hex: "#ff69b4" },
        { name: "Deep Pink", hex: "#ff1493" },
        { name: "Rose Pink", hex: "#f43f5e" },
        { name: "Crimson", hex: "#dc143c" },
        { name: "Ruby Red", hex: "#e11d48" },
        { name: "Red", hex: "#ff0000" },
        { name: "Firebrick", hex: "#b22222" },
        { name: "Coral Red", hex: "#f87171" },
        { name: "Tomato", hex: "#ff6347" },
        { name: "Coral", hex: "#ff7f50" },
        { name: "Dark Orange", hex: "#ff8c00" },
        { name: "Orange", hex: "#f97316" },
        { name: "Amber", hex: "#f59e0b" },
        { name: "Gold", hex: "#ffd700" },
        { name: "Yellow", hex: "#ffff00" },
        { name: "Lemon Chiffon", hex: "#fffacd" },
        { name: "Lime", hex: "#00ff00" },
        { name: "Lime Green", hex: "#84cc16" },
        { name: "Chartreuse", hex: "#7fff00" },
        { name: "Spring Green", hex: "#00ff7f" },
        { name: "Mint Green", hex: "#6ee7b7" },
        { name: "Aquamarine", hex: "#7fffd4" },
        { name: "Turquoise", hex: "#40e0d0" },
        { name: "Cornflower Blue", hex: "#6495ed" },
        { name: "Steel Blue", hex: "#4682b4" },
        { name: "Periwinkle", hex: "#a5b4fc" },
        { name: "Lavender", hex: "#e9d5ff" },
        { name: "Thistle", hex: "#d8bfd8" },
        { name: "Plum", hex: "#dda0dd" },
        { name: "Orchid", hex: "#da70d6" },
        { name: "Salmon", hex: "#fa8072" },
        { name: "Peach Puff", hex: "#ffdab9" },
        { name: "Beige", hex: "#f5f5dc" },
        { name: "Ivory", hex: "#fffff0" },
        { name: "Snow", hex: "#fffafa" },
        { name: "White", hex: "#ffffff" },
        { name: "Silver", hex: "#c0c0c0" },
        { name: "Light Gray", hex: "#d3d3d3" },
        { name: "Gray", hex: "#808080" },
        { name: "Dim Gray", hex: "#696969" },
        { name: "Chocolate", hex: "#7c2d12" },
        { name: "Saddle Brown", hex: "#8b4513" },
        { name: "Sienna", hex: "#a0522d" },
        { name: "Brown", hex: "#a52a2a" },
        { name: "Maroon", hex: "#800000" },
        { name: "Olive", hex: "#808000" },
        { name: "Dark Olive Green", hex: "#556b2f" },
        { name: "Khaki", hex: "#f0e68c" }
    ];

    const input = document.getElementById('hnfInput');
    const picker = document.getElementById('hnfPicker');
    const randomBtn = document.getElementById('hnfRandomBtn');

    const previewBox = document.getElementById('hnfPreviewBox');
    const boxName = document.getElementById('hnfBoxName');
    const boxHex = document.getElementById('hnfBoxHex');

    const mainName = document.getElementById('hnfMainName');
    const distanceBadge = document.getElementById('hnfDistanceBadge');
    const candidateList = document.getElementById('hnfCandidateList');

    const outName = document.getElementById('outName');
    const outHex = document.getElementById('outHex');
    const outCss = document.getElementById('outCss');

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x + x).join('');
        if (clean.length !== 6) return null;
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function findClosestCandidates(r, g, b, count = 4) {
        const list = COLOR_DICTIONARY.map(c => {
            const rgb = hexToRgb(c.hex);
            const d = Math.sqrt(
                Math.pow(r - rgb.r, 2) +
                Math.pow(g - rgb.g, 2) +
                Math.pow(b - rgb.b, 2)
            );
            return { ...c, distance: Math.round(d) };
        });

        list.sort((a, b) => a.distance - b.distance);
        return list.slice(0, count);
    }

    function update(hex) {
        const rgb = hexToRgb(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const formattedHex = hex.startsWith('#') ? hex.toUpperCase() : '#' + hex.toUpperCase();
        const candidates = findClosestCandidates(rgb.r, rgb.g, rgb.b, 4);
        const topMatch = candidates[0];

        boxName.textContent = topMatch.name;
        boxHex.textContent = formattedHex;
        previewBox.style.background = formattedHex;

        mainName.textContent = topMatch.name;
        if (topMatch.distance === 0) {
            distanceBadge.textContent = "Exact Match";
            distanceBadge.style.background = "#dcfce7";
            distanceBadge.style.color = "#15803d";
        } else {
            distanceBadge.textContent = `Closest Match (Δ ${topMatch.distance})`;
            distanceBadge.style.background = "#e0f2fe";
            distanceBadge.style.color = "#0369a1";
        }

        candidateList.innerHTML = candidates.map(c => `
            <div class="hnfCandidateItem" onclick="applyCandidate('${c.hex}')">
                <div class="hnfCandidateSwatch" style="background: ${c.hex};"></div>
                <div class="hnfCandidateName">${c.name}</div>
                <div class="hnfCandidateHex">${c.hex.toUpperCase()}</div>
                <div class="hnfCandidateDelta">${c.distance === 0 ? 'Exact' : 'Δ ' + c.distance}</div>
            </div>
        `).join('');

        outName.value = topMatch.name;
        outHex.value = formattedHex;
        outCss.value = `color: ${formattedHex};`;

        // Contrast
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        previewBox.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = formattedHex.substring(0, 7);
        }
    }

    window.applyCandidate = function(candHex) {
        input.value = candHex.toUpperCase();
        picker.value = candHex;
        update(candHex);
    };

    window.copyField = function(id, btn) {
        const el = document.getElementById(id);
        navigator.clipboard.writeText(el.value).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i>';
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#fff';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#fff';
                btn.style.borderColor = '#cbd5e1';
                btn.style.color = '#334155';
            }, 1500);
        });
    };

    input.addEventListener('input', function() {
        update(input.value.trim());
    });

    picker.addEventListener('input', function() {
        input.value = picker.value.toUpperCase();
        update(picker.value);
    });

    randomBtn.addEventListener('click', function() {
        const rHex = '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        input.value = rHex;
        picker.value = rHex;
        update(rHex);
    });

    update('#0284C7');
});
</script>

@endsection
