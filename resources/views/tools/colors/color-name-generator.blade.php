@extends('layouts.app', ['title' => 'Color Name Generator - Find & Generate Creative Names for Any Color', 'platforms' => $platforms])

@section('content')
<style>
    .cngWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cngHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cngBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cngTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cngSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cngCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .cngGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 28px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .cngGrid { grid-template-columns: 1fr; }
    }

    /* Left preview */
    .cngPreviewArea {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .cngPreviewBox {
        height: 200px;
        border-radius: 12px;
        background: #6366F1;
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
    .cngNameLarge {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.01em;
        line-height: 1.2;
        margin-bottom: 6px;
    }
    .cngHexSmall {
        font-size: 15px;
        font-weight: 700;
        opacity: 0.9;
    }

    .cngPickerRow {
        display: grid;
        grid-template-columns: 50px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .cngNativePicker {
        width: 50px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 3px;
        background: #fff;
        cursor: pointer;
    }
    .cngNativePicker::-webkit-color-swatch-wrapper { padding: 0; }
    .cngNativePicker::-webkit-color-swatch { border-radius: 6px; border: 0; }

    .cngInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
    }
    .cngInput:focus {
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }
    .cngRandomBtn {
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
    .cngRandomBtn:hover {
        background: #9333ea;
        border-color: #9333ea;
        color: #fff;
    }

    /* Right Result Area */
    .cngResultCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .cngResultHeader {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        margin-bottom: 12px;
    }
    .cngResultTitle {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }
    .cngMatchBadge {
        font-size: 12px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 99px;
        background: #e0f2fe;
        color: #0369a1;
    }

    .cngAltNames {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
    }
    .cngAltBadge {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cngAltBadge:hover {
        background: #9333ea;
        border-color: #9333ea;
        color: #fff;
    }

    /* Outputs */
    .cngOutputs {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .cngOutputRow {
        display: grid;
        grid-template-columns: 100px 1fr 44px;
        gap: 10px;
        align-items: center;
    }
    .cngOutputLabel {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
    }
    .cngOutputVal {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        background: #fff;
        outline: none;
    }
    .cngCopyBtn {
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
    .cngCopyBtn:hover {
        background: #9333ea;
        border-color: #9333ea;
        color: #fff;
    }

    .cngGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cngGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cngWrap">
    <div class="cngHeader">
        <div class="cngBadge"><i class="fas fa-wand-magic-sparkles"></i> AI & Creative Nomenclature</div>
        <h1 class="cngTitle">Color Name Generator</h1>
        <p class="cngSub">Discover the authentic name, closest CSS/Pantone match, and creative brand descriptors for any hex, RGB, or custom color code.</p>
    </div>

    <div class="cngCard">
        <div class="cngGrid">
            <!-- Left Preview Area -->
            <div class="cngPreviewArea">
                <div class="cngPreviewBox" id="cngPreviewBox">
                    <div class="cngNameLarge" id="cngBoxName">Electric Indigo</div>
                    <div class="cngHexSmall" id="cngBoxHex">#6366F1</div>
                </div>

                <div class="cngPickerRow">
                    <input type="color" id="cngPicker" class="cngNativePicker" value="#6366f1">
                    <input type="text" id="cngInput" class="cngInput" value="#6366F1" placeholder="#6366F1" spellcheck="false">
                    <button type="button" class="cngRandomBtn" id="cngRandomBtn" title="Random Color">
                        <i class="fas fa-dice"></i>
                    </button>
                </div>
            </div>

            <!-- Right Results Area -->
            <div>
                <div class="cngResultCard">
                    <div class="cngResultHeader">
                        <h2 class="cngResultTitle" id="cngMainName">Electric Indigo</h2>
                        <span class="cngMatchBadge" id="cngDistanceBadge">Exact Match</span>
                    </div>
                    <p style="margin: 0 0 10px; font-size: 14px; color: #64748b;" id="cngDescription">
                        A vibrant, high-energy purple-blue evoking neon illumination and modern UI aesthetics.
                    </p>

                    <div style="font-size: 12px; font-weight: 800; color: #475569; text-transform: uppercase; margin-bottom: 6px;">
                        Creative Brand Titles:
                    </div>
                    <div class="cngAltNames" id="cngAltNames">
                        <span class="cngAltBadge" onclick="selectTitle(this)">Cosmic Iris</span>
                        <span class="cngAltBadge" onclick="selectTitle(this)">Neon Lavender</span>
                        <span class="cngAltBadge" onclick="selectTitle(this)">Cyber Periwinkle</span>
                        <span class="cngAltBadge" onclick="selectTitle(this)">Vivid Hydrangea</span>
                    </div>
                </div>

                <div class="cngOutputs">
                    <div class="cngOutputRow">
                        <span class="cngOutputLabel">COLOR NAME</span>
                        <input type="text" id="outName" class="cngOutputVal" value="Electric Indigo" readonly>
                        <button type="button" class="cngCopyBtn" onclick="copyField('outName', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="cngOutputRow">
                        <span class="cngOutputLabel">HEX CODE</span>
                        <input type="text" id="outHex" class="cngOutputVal" value="#6366F1" readonly>
                        <button type="button" class="cngCopyBtn" onclick="copyField('outHex', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>

                    <div class="cngOutputRow">
                        <span class="cngOutputLabel">RGB CODE</span>
                        <input type="text" id="outRgb" class="cngOutputVal" value="rgb(99, 102, 241)" readonly>
                        <button type="button" class="cngCopyBtn" onclick="copyField('outRgb', this)">
                            <i class="far fa-copy"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="cngGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #9333ea;"></i> How Color Matching Works</h4>
            <ul class="cngGuideList">
                <li><strong>Euclidean Color Distance:</strong> Compares the target RGB coordinates against an extensive curated dictionary of named colors to find the exact or closest perceptual neighbor.</li>
                <li><strong>Brand Identity:</strong> Product designers, apparel brands, and design systems use evocative nomenclature to turn abstract hex codes into memorable brand assets.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const COLOR_DICTIONARY = [
        { name: "Pure Black", hex: "#000000" },
        { name: "Night / Charcoal", hex: "#111827" },
        { name: "Slate Dark", hex: "#1e293b" },
        { name: "Navy Blue", hex: "#000080" },
        { name: "Midnight Blue", hex: "#191970" },
        { name: "Dark Slate Gray", hex: "#2f4f4f" },
        { name: "Forest Green", hex: "#228b22" },
        { name: "Emerald Green", hex: "#10b981" },
        { name: "Sea Green", hex: "#2e8b57" },
        { name: "Teal", hex: "#008080" },
        { name: "Cyan", hex: "#00ffff" },
        { name: "Sky Blue", hex: "#0ea5e9" },
        { name: "Dodger Blue", hex: "#1e90ff" },
        { name: "Electric Indigo", hex: "#6366f1" },
        { name: "Royal Blue", hex: "#4169e1" },
        { name: "Pure Blue", hex: "#0000ff" },
        { name: "Indigo", hex: "#4b0082" },
        { name: "Dark Violet", hex: "#9400d3" },
        { name: "Purple", hex: "#800080" },
        { name: "Vibrant Violet", hex: "#8b5cf6" },
        { name: "Deep Magenta", hex: "#c026d3" },
        { name: "Fuchsia / Magenta", hex: "#ff00ff" },
        { name: "Hot Pink", hex: "#ff69b4" },
        { name: "Rose Pink", hex: "#f43f5e" },
        { name: "Crimson Red", hex: "#dc143c" },
        { name: "Ruby Red", hex: "#e11d48" },
        { name: "Pure Red", hex: "#ff0000" },
        { name: "Coral Red", hex: "#f87171" },
        { name: "Tomato", hex: "#ff6347" },
        { name: "Coral Orange", hex: "#ff7f50" },
        { name: "Dark Orange", hex: "#ff8c00" },
        { name: "Pure Orange", hex: "#f97316" },
        { name: "Amber", hex: "#f59e0b" },
        { name: "Gold", hex: "#ffd700" },
        { name: "Pure Yellow", hex: "#ffff00" },
        { name: "Lemon Chiffon", hex: "#fffacd" },
        { name: "Lime Green", hex: "#84cc16" },
        { name: "Spring Green", hex: "#00ff7f" },
        { name: "Mint Green", hex: "#6ee7b7" },
        { name: "Aquamarine", hex: "#7fffd4" },
        { name: "Turquoise", hex: "#40e0d0" },
        { name: "Cornflower Blue", hex: "#6495ed" },
        { name: "Periwinkle", hex: "#a5b4fc" },
        { name: "Lavender", hex: "#e9d5ff" },
        { name: "Plum", hex: "#dda0dd" },
        { name: "Orchid", hex: "#da70d6" },
        { name: "Salmon", hex: "#fa8072" },
        { name: "Peach", hex: "#ffdab9" },
        { name: "Warm Beige", hex: "#f5f5dc" },
        { name: "Ivory", hex: "#fffff0" },
        { name: "Snow White", hex: "#fffafa" },
        { name: "Pure White", hex: "#ffffff" },
        { name: "Cool Silver", hex: "#e2e8f0" },
        { name: "Gray", hex: "#808080" },
        { name: "Dim Gray", hex: "#696969" },
        { name: "Chocolate Brown", hex: "#7c2d12" },
        { name: "Saddle Brown", hex: "#8b4513" },
        { name: "Sienna", hex: "#a0522d" },
        { name: "Copper", hex: "#b45309" },
        { name: "Bronze", hex: "#cd7f32" },
        { name: "Olive Green", hex: "#808000" },
        { name: "Dark Olive", hex: "#556b2f" },
        { name: "Khaki", hex: "#f0e68c" }
    ];

    const DESCRIPTORS = {
        cool: ["Cosmic", "Glacial", "Nordic", "Cyber", "Ethereal", "Arctic", "Mystic", "Deep Sea"],
        warm: ["Sunset", "Solar", "Amber", "Velvet", "Radiant", "Fiery", "Tuscan", "Sahara"],
        green: ["Botanical", "Amazon", "Emerald", "Zen", "Highland", "Evergreen", "Matcha"],
        purple: ["Imperial", "Astral", "Twilight", "Neon", "Velvet", "Electric", "Nebula"],
        neutral: ["Minimal", "Urban", "Monolith", "Pebble", "Raw", "Nordic", "Studio"]
    };

    const input = document.getElementById('cngInput');
    const picker = document.getElementById('cngPicker');
    const randomBtn = document.getElementById('cngRandomBtn');

    const previewBox = document.getElementById('cngPreviewBox');
    const boxName = document.getElementById('cngBoxName');
    const boxHex = document.getElementById('cngBoxHex');

    const mainName = document.getElementById('cngMainName');
    const distanceBadge = document.getElementById('cngDistanceBadge');
    const description = document.getElementById('cngDescription');
    const altNames = document.getElementById('cngAltNames');

    const outName = document.getElementById('outName');
    const outHex = document.getElementById('outHex');
    const outRgb = document.getElementById('outRgb');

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

    function findClosest(r, g, b) {
        let minD = Infinity;
        let match = COLOR_DICTIONARY[0];
        COLOR_DICTIONARY.forEach(c => {
            const rgb = hexToRgb(c.hex);
            const d = Math.sqrt(
                Math.pow(r - rgb.r, 2) +
                Math.pow(g - rgb.g, 2) +
                Math.pow(b - rgb.b, 2)
            );
            if (d < minD) {
                minD = d;
                match = c;
            }
        });
        return { match, distance: Math.round(minD) };
    }

    function generateCreativeAlternatives(baseName, r, g, b) {
        let cat = "neutral";
        if (r > g && r > b) cat = "warm";
        else if (g > r && g > b) cat = "green";
        else if (b > r && b > g) cat = "cool";
        else if (r > g && b > g) cat = "purple";

        const descs = DESCRIPTORS[cat];
        const root = baseName.split(' ').pop();

        return [
            `${descs[0]} ${root}`,
            `${descs[1]} Glow`,
            `${descs[2]} Essence`,
            `${descs[3]} Mood`
        ];
    }

    function update(hex) {
        const rgb = hexToRgb(hex);
        if (!rgb || isNaN(rgb.r) || isNaN(rgb.g) || isNaN(rgb.b)) return;

        const formattedHex = hex.startsWith('#') ? hex.toUpperCase() : '#' + hex.toUpperCase();
        const { match, distance } = findClosest(rgb.r, rgb.g, rgb.b);

        boxName.textContent = match.name;
        boxHex.textContent = formattedHex;
        previewBox.style.background = formattedHex;

        mainName.textContent = match.name;
        if (distance === 0) {
            distanceBadge.textContent = "Exact Match";
            distanceBadge.style.background = "#dcfce7";
            distanceBadge.style.color = "#15803d";
        } else {
            distanceBadge.textContent = `Closest Match (Δ ${distance})`;
            distanceBadge.style.background = "#e0f2fe";
            distanceBadge.style.color = "#0369a1";
        }

        description.textContent = `A distinct shade aligning closely with authentic ${match.name} (${match.hex.toUpperCase()}).`;

        // Alternatives
        const alts = generateCreativeAlternatives(match.name, rgb.r, rgb.g, rgb.b);
        altNames.innerHTML = alts.map(a => `<span class="cngAltBadge" onclick="selectTitle(this)">${a}</span>`).join('');

        outName.value = match.name;
        outHex.value = formattedHex;
        outRgb.value = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;

        // Contrast
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        previewBox.style.color = (yiq >= 128) ? '#0f172a' : '#ffffff';

        if (hex.length === 6 || (hex.startsWith('#') && hex.length === 7)) {
            picker.value = formattedHex.substring(0, 7);
        }
    }

    window.selectTitle = function(el) {
        outName.value = el.textContent;
        boxName.textContent = el.textContent;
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

    update('#6366F1');
});
</script>

@endsection
