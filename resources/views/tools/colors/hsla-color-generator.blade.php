@extends('layouts.app', ['title' => 'HSLA Color Generator - CSS hsla() Code & Transparency Tool', 'platforms' => $platforms])

@section('content')
<style>
    .hcgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hcgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hcgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(168, 85, 247, 0.15) 50%, rgba(59, 130, 246, 0.15) 100%);
        color: #ec4899;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hcgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hcgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hcgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Workspace 2-Column Grid */
    .hcgWorkspace {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 28px;
        align-items: start;
        margin-bottom: 28px;
    }
    @media (max-width: 820px) {
        .hcgWorkspace { grid-template-columns: 1fr; }
    }

    /* Sliders Form Column */
    .hcgSliderRow {
        margin-bottom: 18px;
    }
    .hcgSliderHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .hcgSliderTitle {
        font-size: 13px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #0f172a;
    }
    .hcgSliderControl {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .hcgRange {
        flex: 1;
        height: 10px;
        border-radius: 5px;
        outline: none;
        appearance: none;
        -webkit-appearance: none;
        cursor: pointer;
    }
    .hcgRange::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #ffffff;
        border: 2.5px solid #0f172a;
        box-shadow: 0 2px 6px rgba(0,0,0,0.25);
        cursor: pointer;
    }
    .hcgNumInput {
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
    .hcgNumInput:focus { border-color: #ec4899; }

    /* Spectrum Gradient Track for Hue */
    #hcgH {
        background: linear-gradient(to right, #ff0000 0%, #ffff00 17%, #00ff00 33%, #00ffff 50%, #0000ff 67%, #ff00ff 83%, #ff0000 100%);
    }

    /* Live Preview Banner & Code Box */
    .hcgPreviewBox {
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
    .hcgPreviewOverlay {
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
    .hcgCodeBox {
        background: #0f172a;
        color: #f472b6;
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
    .hcgCodeBox:hover { background: #1e293b; }

    /* Curated Presets Grid */
    .hcgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .hcgPaletteGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
        gap: 12px;
    }
    .hcgPaletteSwatch {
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
    .hcgPaletteSwatch:hover { transform: translateY(-2px); }
    .hcgPaletteOverlay {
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

    .hcgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hcgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hcgWrap">
    <div class="hcgHeader">
        <div class="hcgBadge"><i class="fas fa-sliders"></i> CSS hsla() Cylindrical Model</div>
        <h1 class="hcgTitle">HSLA Color Generator</h1>
        <p class="hcgSub">Generate transparent CSS HSLA colors with intuitive Hue angle, Saturation, Lightness, and Alpha transparency controls.</p>
    </div>

    <div class="hcgCard">
        <div class="hcgWorkspace">
            <!-- Left Column: 4 HSLA Sliders -->
            <div>
                <!-- Hue -->
                <div class="hcgSliderRow">
                    <div class="hcgSliderHeader">
                        <span class="hcgSliderTitle"><i class="fas fa-compass" style="color: #ec4899;"></i> Hue Angle (H)</span>
                        <span id="hcgValH" style="font-weight: 800; font-family: monospace;">330°</span>
                    </div>
                    <div class="hcgSliderControl">
                        <input type="range" id="hcgH" class="hcgRange" min="0" max="360" value="330">
                        <input type="number" id="hcgNumH" class="hcgNumInput" min="0" max="360" value="330">
                    </div>
                </div>

                <!-- Saturation -->
                <div class="hcgSliderRow">
                    <div class="hcgSliderHeader">
                        <span class="hcgSliderTitle"><i class="fas fa-wand-magic-sparkles" style="color: #a855f7;"></i> Saturation (S)</span>
                        <span id="hcgValS" style="font-weight: 800; font-family: monospace;">85%</span>
                    </div>
                    <div class="hcgSliderControl">
                        <input type="range" id="hcgS" class="hcgRange" min="0" max="100" value="85">
                        <input type="number" id="hcgNumS" class="hcgNumInput" min="0" max="100" value="85">
                    </div>
                </div>

                <!-- Lightness -->
                <div class="hcgSliderRow">
                    <div class="hcgSliderHeader">
                        <span class="hcgSliderTitle"><i class="fas fa-sun" style="color: #eab308;"></i> Lightness (L)</span>
                        <span id="hcgValL" style="font-weight: 800; font-family: monospace;">60%</span>
                    </div>
                    <div class="hcgSliderControl">
                        <input type="range" id="hcgL" class="hcgRange" min="0" max="100" value="60">
                        <input type="number" id="hcgNumL" class="hcgNumInput" min="0" max="100" value="60">
                    </div>
                </div>

                <!-- Alpha -->
                <div class="hcgSliderRow">
                    <div class="hcgSliderHeader">
                        <span class="hcgSliderTitle"><i class="fas fa-circle-half-stroke" style="color: #3b82f6;"></i> Alpha Opacity (A)</span>
                        <span id="hcgValA" style="font-weight: 800; font-family: monospace;">0.75 (75%)</span>
                    </div>
                    <div class="hcgSliderControl">
                        <input type="range" id="hcgA" class="hcgRange" min="0" max="100" value="75">
                        <input type="number" id="hcgNumA" class="hcgNumInput" min="0" max="100" value="75">
                    </div>
                </div>

                <!-- Randomize Button -->
                <button type="button" class="btn btn-light" id="hcgRandomBtn" style="padding: 10px 18px; font-weight: 800; font-size: 13px; border-radius: 10px; border: 1px solid #cbd5e1; cursor: pointer; width: 100%; margin-top: 10px;">
                    <i class="fas fa-shuffle"></i> Randomize HSLA Color
                </button>
            </div>

            <!-- Right Column: Live Preview & Code -->
            <div>
                <div class="hcgPreviewBox">
                    <div class="hcgPreviewOverlay" id="hcgPreviewOverlay" style="background-color: hsla(330, 85%, 60%, 0.75); color: #ffffff;">
                        <div style="font-size: 22px; margin-bottom: 4px;" id="hcgHex8Preview">#F0429ABF</div>
                        <div style="font-size: 14px; opacity: 0.9;" id="hcgHslaPreview">hsla(330, 85%, 60%, 0.75)</div>
                    </div>
                </div>

                <!-- CSS Code Snippet -->
                <div class="hcgCodeBox" id="hcgCodeBox" title="Click to copy CSS rule">
                    <span id="hcgCssText">background-color: hsla(330, 85%, 60%, 0.75);</span>
                    <i class="fas fa-copy"></i>
                </div>
            </div>
        </div>

        <!-- Generated HSLA Palette -->
        <div class="hcgSectionTitle">Curated HSLA Presets (Click to Load)</div>
        <div class="hcgPaletteGrid">
            <div class="hcgPaletteSwatch" onclick="loadHsla(340, 82, 52, 85)">
                <div class="hcgPaletteOverlay" style="background: hsla(340, 82%, 52%, 0.85); color: #fff;">hsla(340, 82%, 52%, 0.85)</div>
            </div>
            <div class="hcgPaletteSwatch" onclick="loadHsla(38, 92, 50, 75)">
                <div class="hcgPaletteOverlay" style="background: hsla(38, 92%, 50%, 0.75); color: #000;">hsla(38, 92%, 50%, 0.75)</div>
            </div>
            <div class="hcgPaletteSwatch" onclick="loadHsla(158, 64, 52, 80)">
                <div class="hcgPaletteOverlay" style="background: hsla(158, 64%, 52%, 0.8); color: #fff;">hsla(158, 64%, 52%, 0.8)</div>
            </div>
            <div class="hcgPaletteSwatch" onclick="loadHsla(217, 91, 60, 70)">
                <div class="hcgPaletteOverlay" style="background: hsla(217, 91%, 60%, 0.7); color: #fff;">hsla(217, 91%, 60%, 0.7)</div>
            </div>
            <div class="hcgPaletteSwatch" onclick="loadHsla(271, 81, 56, 65)">
                <div class="hcgPaletteOverlay" style="background: hsla(271, 81%, 56%, 0.65); color: #fff;">hsla(271, 81%, 56%, 0.65)</div>
            </div>
            <div class="hcgPaletteSwatch" onclick="loadHsla(222, 47, 11, 90)">
                <div class="hcgPaletteOverlay" style="background: hsla(222, 47%, 11%, 0.9); color: #fff;">hsla(222, 47%, 11%, 0.9)</div>
            </div>
        </div>

        <div class="hcgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ec4899;"></i> Why Use CSS HSLA?</h4>
            <ul class="hcgGuideList">
                <li><strong>Intuitive Adjustments:</strong> Unlike RGB, HSL allows modifying brightness/darkness (Lightness) or intensity (Saturation) independently without shifting the root color Hue.</li>
                <li><strong>Modern CSS:</strong> Supported across all modern web browsers with standard <code>hsla(hue, saturation%, lightness%, alpha)</code> notation.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const h = document.getElementById('hcgH'), numH = document.getElementById('hcgNumH');
    const s = document.getElementById('hcgS'), numS = document.getElementById('hcgNumS');
    const l = document.getElementById('hcgL'), numL = document.getElementById('hcgNumL');
    const a = document.getElementById('hcgA'), numA = document.getElementById('hcgNumA');

    const valH = document.getElementById('hcgValH');
    const valS = document.getElementById('hcgValS');
    const valL = document.getElementById('hcgValL');
    const valA = document.getElementById('hcgValA');

    const previewOverlay = document.getElementById('hcgPreviewOverlay');
    const hex8Preview = document.getElementById('hcgHex8Preview');
    const hslaPreview = document.getElementById('hcgHslaPreview');
    const codeBox = document.getElementById('hcgCodeBox');
    const cssText = document.getElementById('hcgCssText');
    const randomBtn = document.getElementById('hcgRandomBtn');

    function sync(slider, num) {
        slider.addEventListener('input', () => { num.value = slider.value; update(); });
        num.addEventListener('input', () => { slider.value = num.value; update(); });
    }

    sync(h, numH); sync(s, numS); sync(l, numL); sync(a, numA);

    function hslToRgb(h, s, l) {
        s /= 100;
        l /= 100;
        const k = n => (n + h / 30) % 12;
        const a = s * Math.min(l, 1 - l);
        const f = n => l - a * Math.max(-1, Math.min(k(n) - 3, Math.min(9 - k(n), 1)));
        return {
            r: Math.round(255 * f(0)),
            g: Math.round(255 * f(8)),
            b: Math.round(255 * f(4))
        };
    }

    function update() {
        const hue = parseInt(h.value);
        const sat = parseInt(s.value);
        const lit = parseInt(l.value);
        const alp = parseInt(a.value);

        valH.textContent = `${hue}°`;
        valS.textContent = `${sat}%`;
        valL.textContent = `${lit}%`;
        const alphaFloat = (alp / 100).toFixed(2);
        valA.textContent = `${alphaFloat} (${alp}%)`;

        // Dynamic slider backgrounds for Saturation, Lightness, and Alpha
        s.style.background = `linear-gradient(to right, hsl(${hue}, 0%, ${lit}%), hsl(${hue}, 100%, ${lit}%))`;
        l.style.background = `linear-gradient(to right, hsl(${hue}, ${sat}%, 0%), hsl(${hue}, ${sat}%, 50%), hsl(${hue}, ${sat}%, 100%))`;
        a.style.background = `linear-gradient(to right, hsla(${hue}, ${sat}%, ${lit}%, 0), hsla(${hue}, ${sat}%, ${lit}%, 1))`;

        const hslaStr = `hsla(${hue}, ${sat}%, ${lit}%, ${alphaFloat})`;
        previewOverlay.style.backgroundColor = hslaStr;

        // Convert to RGB & HEX8
        const rgb = hslToRgb(hue, sat, lit);
        const rHex = rgb.r.toString(16).padStart(2, '0').toUpperCase();
        const gHex = rgb.g.toString(16).padStart(2, '0').toUpperCase();
        const bHex = rgb.b.toString(16).padStart(2, '0').toUpperCase();
        const aByte = Math.round((alp / 100) * 255);
        const aHex = aByte.toString(16).padStart(2, '0').toUpperCase();

        hex8Preview.textContent = `#${rHex}${gHex}${bHex}${aHex}`;
        hslaPreview.textContent = hslaStr;
        cssText.textContent = `background-color: ${hslaStr};`;

        // Contrast text
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        previewOverlay.style.color = (yiq >= 128 && alp > 40) ? '#0f172a' : '#ffffff';
    }

    window.loadHsla = function(hue, sat, lit, alp) {
        h.value = numH.value = hue;
        s.value = numS.value = sat;
        l.value = numL.value = lit;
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
        h.value = numH.value = Math.floor(Math.random() * 361);
        s.value = numS.value = Math.floor(Math.random() * 60) + 40; // 40% - 100%
        l.value = numL.value = Math.floor(Math.random() * 50) + 30; // 30% - 80%
        a.value = numA.value = Math.floor(Math.random() * 70) + 30; // 30% - 100%
        update();
    });

    update();
});
</script>
@endsection
