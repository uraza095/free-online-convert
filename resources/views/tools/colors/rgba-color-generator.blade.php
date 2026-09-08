@extends('layouts.app', ['title' => 'RGBA Color Generator - CSS rgba() Code & Transparency Tool', 'platforms' => $platforms])

@section('content')
<style>
    .rcgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .rcgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rcgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(16, 185, 129, 0.15) 50%, rgba(59, 130, 246, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rcgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rcgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rcgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Workspace 2-Column Grid */
    .rcgWorkspace {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 28px;
        align-items: start;
        margin-bottom: 28px;
    }
    @media (max-width: 820px) {
        .rcgWorkspace { grid-template-columns: 1fr; }
    }

    /* Sliders Form Column */
    .rcgSliderRow {
        margin-bottom: 18px;
    }
    .rcgSliderHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .rcgSliderTitle {
        font-size: 13px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .rcgSliderControl {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .rcgRange {
        flex: 1;
        cursor: pointer;
    }
    .rcgNumInput {
        width: 64px;
        padding: 6px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        text-align: center;
        outline: none;
    }
    .rcgNumInput:focus { border-color: #0284c7; }

    /* Live Preview Banner & Code Box */
    .rcgPreviewBox {
        position: relative;
        height: 180px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 18px;
        background-color: #f1f5f9;
        background-image:
            linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
            linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 20px 20px;
        background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
        border: 1px solid rgba(0,0,0,0.08);
        box-shadow: inset 0 2px 6px rgba(0,0,0,0.04);
    }
    .rcgPreviewOverlay {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        text-shadow: 0 1px 3px rgba(0,0,0,0.25);
        padding: 16px;
        text-align: center;
        transition: background-color 0.1s;
    }

    /* CSS Snippet Box */
    .rcgCodeBox {
        background: #0f172a;
        color: #38bdf8;
        padding: 14px 16px;
        border-radius: 12px;
        font-family: monospace;
        font-size: 14px;
        font-weight: 800;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }
    .rcgCodeBox:hover { background: #1e293b; }

    /* Random Transparency Palette Grid */
    .rcgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .rcgPaletteGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 12px;
    }
    .rcgPaletteSwatch {
        height: 80px;
        border-radius: 12px;
        position: relative;
        overflow: hidden;
        background-color: #f1f5f9;
        background-image:
            linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
            linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 14px 14px;
        border: 1px solid rgba(0,0,0,0.08);
        cursor: pointer;
        transition: transform 0.15s;
    }
    .rcgPaletteSwatch:hover { transform: translateY(-2px); }
    .rcgPaletteOverlay {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        font-family: monospace;
        text-shadow: 0 1px 3px rgba(0,0,0,0.3);
    }

    .rcgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .rcgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="rcgWrap">
    <div class="rcgHeader">
        <div class="rcgBadge"><i class="fas fa-palette"></i> CSS rgba() Visual Designer</div>
        <h1 class="rcgTitle">RGBA Color Generator</h1>
        <p class="rcgSub">Generate transparent CSS RGBA colors with individual Red, Green, Blue, and Alpha channels, live transparency preview, and ready-to-use CSS snippets.</p>
    </div>

    <div class="rcgCard">
        <div class="rcgWorkspace">
            <!-- Left Column: 4 Channels Sliders -->
            <div>
                <!-- Red -->
                <div class="rcgSliderRow">
                    <div class="rcgSliderHeader">
                        <span class="rcgSliderTitle" style="color: #ef4444;"><i class="fas fa-circle"></i> Red Channel (R)</span>
                        <span id="rcgValR" style="font-weight: 800; font-family: monospace;">59</span>
                    </div>
                    <div class="rcgSliderControl">
                        <input type="range" id="rcgR" class="rcgRange" min="0" max="255" value="59" style="accent-color: #ef4444;">
                        <input type="number" id="rcgNumR" class="rcgNumInput" min="0" max="255" value="59">
                    </div>
                </div>

                <!-- Green -->
                <div class="rcgSliderRow">
                    <div class="rcgSliderHeader">
                        <span class="rcgSliderTitle" style="color: #10b981;"><i class="fas fa-circle"></i> Green Channel (G)</span>
                        <span id="rcgValG" style="font-weight: 800; font-family: monospace;">130</span>
                    </div>
                    <div class="rcgSliderControl">
                        <input type="range" id="rcgG" class="rcgRange" min="0" max="255" value="130" style="accent-color: #10b981;">
                        <input type="number" id="rcgNumG" class="rcgNumInput" min="0" max="255" value="130">
                    </div>
                </div>

                <!-- Blue -->
                <div class="rcgSliderRow">
                    <div class="rcgSliderHeader">
                        <span class="rcgSliderTitle" style="color: #3b82f6;"><i class="fas fa-circle"></i> Blue Channel (B)</span>
                        <span id="rcgValB" style="font-weight: 800; font-family: monospace;">246</span>
                    </div>
                    <div class="rcgSliderControl">
                        <input type="range" id="rcgB" class="rcgRange" min="0" max="255" value="246" style="accent-color: #3b82f6;">
                        <input type="number" id="rcgNumB" class="rcgNumInput" min="0" max="255" value="246">
                    </div>
                </div>

                <!-- Alpha -->
                <div class="rcgSliderRow">
                    <div class="rcgSliderHeader">
                        <span class="rcgSliderTitle" style="color: #8b5cf6;"><i class="fas fa-circle-half-stroke"></i> Alpha Opacity (A)</span>
                        <span id="rcgValA" style="font-weight: 800; font-family: monospace;">0.80 (80%)</span>
                    </div>
                    <div class="rcgSliderControl">
                        <input type="range" id="rcgA" class="rcgRange" min="0" max="100" value="80" style="accent-color: #8b5cf6;">
                        <input type="number" id="rcgNumA" class="rcgNumInput" min="0" max="100" value="80">
                    </div>
                </div>

                <!-- Randomize Button -->
                <button type="button" class="btn btn-light" id="rcgRandomBtn" style="padding: 10px 18px; font-weight: 800; font-size: 13px; border-radius: 10px; border: 1px solid #cbd5e1; cursor: pointer; width: 100%; margin-top: 10px;">
                    <i class="fas fa-shuffle"></i> Randomize RGBA Color
                </button>
            </div>

            <!-- Right Column: Live Preview & Code -->
            <div>
                <div class="rcgPreviewBox">
                    <div class="rcgPreviewOverlay" id="rcgPreviewOverlay" style="background-color: rgba(59, 130, 246, 0.8); color: #ffffff;">
                        <div style="font-size: 22px; margin-bottom: 4px;" id="rcgHex8Preview">#3B82F6CC</div>
                        <div style="font-size: 14px; opacity: 0.9;" id="rcgRgbaPreview">rgba(59, 130, 246, 0.8)</div>
                    </div>
                </div>

                <!-- CSS Code Snippet -->
                <div class="rcgCodeBox" id="rcgCodeBox" title="Click to copy CSS rule">
                    <span id="rcgCssText">background-color: rgba(59, 130, 246, 0.8);</span>
                    <i class="fas fa-copy"></i>
                </div>
            </div>
        </div>

        <!-- Generated RGBA Palette -->
        <div class="rcgSectionTitle">Curated RGBA Presets (Click to Load)</div>
        <div class="rcgPaletteGrid">
            <div class="rcgPaletteSwatch" onclick="loadRgba(239, 68, 68, 85)">
                <div class="rcgPaletteOverlay" style="background: rgba(239, 68, 68, 0.85); color: #fff;">rgba(239, 68, 68, 0.85)</div>
            </div>
            <div class="rcgPaletteSwatch" onclick="loadRgba(245, 158, 11, 75)">
                <div class="rcgPaletteOverlay" style="background: rgba(245, 158, 11, 0.75); color: #000;">rgba(245, 158, 11, 0.75)</div>
            </div>
            <div class="rcgPaletteSwatch" onclick="loadRgba(16, 185, 129, 80)">
                <div class="rcgPaletteOverlay" style="background: rgba(16, 185, 129, 0.8); color: #fff;">rgba(16, 185, 129, 0.8)</div>
            </div>
            <div class="rcgPaletteSwatch" onclick="loadRgba(59, 130, 246, 70)">
                <div class="rcgPaletteOverlay" style="background: rgba(59, 130, 246, 0.7); color: #fff;">rgba(59, 130, 246, 0.7)</div>
            </div>
            <div class="rcgPaletteSwatch" onclick="loadRgba(168, 85, 247, 65)">
                <div class="rcgPaletteOverlay" style="background: rgba(168, 85, 247, 0.65); color: #fff;">rgba(168, 85, 247, 0.65)</div>
            </div>
            <div class="rcgPaletteSwatch" onclick="loadRgba(15, 23, 42, 90)">
                <div class="rcgPaletteOverlay" style="background: rgba(15, 23, 42, 0.9); color: #fff;">rgba(15, 23, 42, 0.9)</div>
            </div>
        </div>

        <div class="rcgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Understanding CSS RGBA</h4>
            <ul class="rcgGuideList">
                <li><strong>Syntax:</strong> <code>rgba(red, green, blue, alpha)</code> where Red, Green, and Blue are integers from 0 to 255 and Alpha is a float from 0.0 (fully transparent) to 1.0 (fully opaque).</li>
                <li><strong>Layer Compositing:</strong> RGBA affects only the background or border transparency of the applied element without inheriting opacity to child text elements.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const r = document.getElementById('rcgR'), numR = document.getElementById('rcgNumR');
    const g = document.getElementById('rcgG'), numG = document.getElementById('rcgNumG');
    const b = document.getElementById('rcgB'), numB = document.getElementById('rcgNumB');
    const a = document.getElementById('rcgA'), numA = document.getElementById('rcgNumA');

    const valR = document.getElementById('rcgValR');
    const valG = document.getElementById('rcgValG');
    const valB = document.getElementById('rcgValB');
    const valA = document.getElementById('rcgValA');

    const previewOverlay = document.getElementById('rcgPreviewOverlay');
    const hex8Preview = document.getElementById('rcgHex8Preview');
    const rgbaPreview = document.getElementById('rcgRgbaPreview');
    const codeBox = document.getElementById('rcgCodeBox');
    const cssText = document.getElementById('rcgCssText');
    const randomBtn = document.getElementById('rcgRandomBtn');

    function sync(slider, num, labelFormat) {
        slider.addEventListener('input', () => { num.value = slider.value; update(); });
        num.addEventListener('input', () => { slider.value = num.value; update(); });
    }

    sync(r, numR); sync(g, numG); sync(b, numB); sync(a, numA);

    function update() {
        const red = parseInt(r.value);
        const grn = parseInt(g.value);
        const blu = parseInt(b.value);
        const alp = parseInt(a.value);

        valR.textContent = red;
        valG.textContent = grn;
        valB.textContent = blu;
        const alphaFloat = (alp / 100).toFixed(2);
        valA.textContent = `${alphaFloat} (${alp}%)`;

        const rgbaStr = `rgba(${red}, ${grn}, ${blu}, ${alphaFloat})`;
        previewOverlay.style.backgroundColor = rgbaStr;

        // HEX8 calculation
        const rHex = red.toString(16).padStart(2, '0').toUpperCase();
        const gHex = grn.toString(16).padStart(2, '0').toUpperCase();
        const bHex = blu.toString(16).padStart(2, '0').toUpperCase();
        const aByte = Math.round((alp / 100) * 255);
        const aHex = aByte.toString(16).padStart(2, '0').toUpperCase();

        hex8Preview.textContent = `#${rHex}${gHex}${bHex}${aHex}`;
        rgbaPreview.textContent = rgbaStr;
        cssText.textContent = `background-color: ${rgbaStr};`;

        // Contrast text
        const yiq = ((red * 299) + (grn * 587) + (blu * 114)) / 1000;
        previewOverlay.style.color = (yiq >= 128 && alp > 40) ? '#0f172a' : '#ffffff';
    }

    window.loadRgba = function(red, grn, blu, alp) {
        r.value = numR.value = red;
        g.value = numG.value = grn;
        b.value = numB.value = blu;
        a.value = numA.value = alp;
        update();
    };

    codeBox.addEventListener('click', function() {
        navigator.clipboard.writeText(cssText.textContent).then(() => {
            const orig = cssText.textContent;
            cssText.textContent = 'Copied to Clipboard!';
            setTimeout(() => { cssText.textContent = orig; }, 1200);
        });
    });

    randomBtn.addEventListener('click', function() {
        r.value = numR.value = Math.floor(Math.random() * 256);
        g.value = numG.value = Math.floor(Math.random() * 256);
        b.value = numB.value = Math.floor(Math.random() * 256);
        a.value = numA.value = Math.floor(Math.random() * 80) + 20; // 20% to 100%
        update();
    });

    update();
});
</script>
@endsection
