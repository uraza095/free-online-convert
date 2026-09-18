@extends('layouts.app', ['title' => 'Color Temperature Calculator - Kelvin to RGB & Reverse CCT Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .ctcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ctcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ctcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(14, 165, 233, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ctcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ctcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ctcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Kelvin Slider & Hero Card */
    .ctcHeroDisplay {
        border-radius: 16px;
        padding: 32px 24px;
        text-align: center;
        box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        margin-bottom: 28px;
        transition: background 0.2s;
    }
    .ctcHeroKelvin {
        font-size: 48px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
        margin-bottom: 4px;
    }
    .ctcHeroDesc {
        font-size: 16px;
        font-weight: 800;
        opacity: 0.9;
        margin-bottom: 12px;
    }
    .ctcHeroHex {
        font-size: 18px;
        font-weight: 800;
        font-family: monospace;
        padding: 6px 14px;
        border-radius: 8px;
        background: rgba(255,255,255,0.25);
        display: inline-block;
        cursor: pointer;
    }

    /* Slider Bar with Multi-Color Spectrum Background */
    .ctcSliderContainer {
        margin-bottom: 28px;
    }
    .ctcSlider {
        width: 100%;
        height: 12px;
        border-radius: 6px;
        outline: none;
        appearance: none;
        -webkit-appearance: none;
        background: linear-gradient(to right, #ff3800 0%, #ff8912 20%, #ffc680 40%, #ffffff 55%, #cbe3ff 75%, #8cb9ff 100%);
        cursor: pointer;
    }
    .ctcSlider::-webkit-slider-thumb {
        -webkit-appearance: none;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #ffffff;
        border: 3px solid #0f172a;
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        cursor: pointer;
    }
    .ctcSliderLabels {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        margin-top: 8px;
    }

    /* Lighting Presets Grid */
    .ctcSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .ctcPresetsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 28px;
    }
    .ctcPresetBtn {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 10px;
        background: #f8fafc;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ctcPresetBtn:hover {
        border-color: #d97706;
        background: #ffffff;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .ctcPresetDot {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        margin: 0 auto 8px;
        border: 1px solid rgba(0,0,0,0.1);
    }
    .ctcPresetName {
        font-size: 12px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .ctcPresetK {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        font-family: monospace;
    }

    /* Values Breakdown Grid */
    .ctcValuesGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
    }
    @media (max-width: 640px) {
        .ctcValuesGrid { grid-template-columns: 1fr; }
    }
    .ctcValueCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        background: #f8fafc;
        text-align: center;
        cursor: pointer;
    }
    .ctcValueCard:hover {
        border-color: #d97706;
        background: #ffffff;
    }
    .ctcValText {
        font-size: 15px;
        font-weight: 900;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .ctcValLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    .ctcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ctcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ctcWrap">
    <div class="ctcHeader">
        <div class="ctcBadge"><i class="fas fa-temperature-three-quarters"></i> Blackbody Radiation Spectrum</div>
        <h1 class="ctcTitle">Color Temperature Calculator</h1>
        <p class="ctcSub">Convert correlated color temperature in Kelvin (1,000K to 12,000K) into exact sRGB and HEX values using Planckian blackbody radiator formulations.</p>
    </div>

    <div class="ctcCard">
        <!-- Hero Display Banner -->
        <div class="ctcHeroDisplay" id="ctcHeroDisplay" style="background: #FFE4CE; color: #0f172a;">
            <div class="ctcHeroKelvin" id="ctcHeroKelvin">3,200 K</div>
            <div class="ctcHeroDesc" id="ctcHeroDesc">Studio Halogen & Warm Tungsten</div>
            <div class="ctcHeroHex" id="ctcHeroHex" title="Click to copy HEX">#FFE4CE</div>
        </div>

        <!-- Interactive Spectrum Range Slider -->
        <div class="ctcSliderContainer">
            <input type="range" id="ctcSlider" class="ctcSlider" min="1000" max="12000" step="50" value="3200">
            <div class="ctcSliderLabels">
                <span>1,000 K (Deep Candle Warmth)</span>
                <span>5,500 K (Direct Sunlight)</span>
                <span>6,500 K (D65 Daylight)</span>
                <span>12,000 K (Clear Blue Sky)</span>
            </div>
        </div>

        <!-- Photography & Lighting Presets Grid -->
        <div class="ctcSectionTitle">Standard Lighting & Photography Presets</div>
        <div class="ctcPresetsGrid">
            <div class="ctcPresetBtn" onclick="setKelvin(1800, 'Candlelight Flame')">
                <div class="ctcPresetDot" style="background: #FF8912;"></div>
                <div class="ctcPresetName">Candlelight</div>
                <div class="ctcPresetK">1,800 K</div>
            </div>
            <div class="ctcPresetBtn" onclick="setKelvin(2700, 'Warm Incandescent Bulb')">
                <div class="ctcPresetDot" style="background: #FFD1A3;"></div>
                <div class="ctcPresetName">Incandescent</div>
                <div class="ctcPresetK">2,700 K</div>
            </div>
            <div class="ctcPresetBtn" onclick="setKelvin(3200, 'Studio Halogen & Tungsten')">
                <div class="ctcPresetDot" style="background: #FFE4CE;"></div>
                <div class="ctcPresetName">Halogen / Studio</div>
                <div class="ctcPresetK">3,200 K</div>
            </div>
            <div class="ctcPresetBtn" onclick="setKelvin(4000, 'Neutral White Fluorescent')">
                <div class="ctcPresetDot" style="background: #FFF1E5;"></div>
                <div class="ctcPresetName">Fluorescent</div>
                <div class="ctcPresetK">4,000 K</div>
            </div>
            <div class="ctcPresetBtn" onclick="setKelvin(5500, 'Direct Midday Sun')">
                <div class="ctcPresetDot" style="background: #FFFBF7;"></div>
                <div class="ctcPresetName">Direct Sunlight</div>
                <div class="ctcPresetK">5,500 K</div>
            </div>
            <div class="ctcPresetBtn" onclick="setKelvin(6500, 'Standard D65 Noon Daylight')">
                <div class="ctcPresetDot" style="background: #FEFDFF;"></div>
                <div class="ctcPresetName">D65 Daylight</div>
                <div class="ctcPresetK">6,500 K</div>
            </div>
            <div class="ctcPresetBtn" onclick="setKelvin(7500, 'Overcast Sky')">
                <div class="ctcPresetDot" style="background: #E1EDFF;"></div>
                <div class="ctcPresetName">Overcast Cloud</div>
                <div class="ctcPresetK">7,500 K</div>
            </div>
            <div class="ctcPresetBtn" onclick="setKelvin(10000, 'Deep Blue Skylight')">
                <div class="ctcPresetDot" style="background: #B4D5FF;"></div>
                <div class="ctcPresetName">Blue Skylight</div>
                <div class="ctcPresetK">10,000 K</div>
            </div>
        </div>

        <!-- Color Values Output Breakdown -->
        <div class="ctcSectionTitle">Color Value Translations</div>
        <div class="ctcValuesGrid">
            <div class="ctcValueCard" onclick="copyVal(this)">
                <div class="ctcValText" id="ctcValRgb">rgb(255, 228, 206)</div>
                <div class="ctcValLabel">RGB Spectrum</div>
            </div>
            <div class="ctcValueCard" onclick="copyVal(this)">
                <div class="ctcValText" id="ctcValHsl">hsl(27°, 100%, 90%)</div>
                <div class="ctcValLabel">HSL Coordinate</div>
            </div>
            <div class="ctcValueCard" onclick="copyVal(this)">
                <div class="ctcValText" id="ctcValMired">312.5 Mireds</div>
                <div class="ctcValLabel">Mired ($10^6 / K$)</div>
            </div>
        </div>

        <div class="ctcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #d97706;"></i> Physics & Lighting Applications</h4>
            <ul class="ctcGuideList">
                <li><strong>Tanner Helland Algorithm:</strong> Approximates the blackbody emission spectrum curve defined by Max Planck across color temperatures ranging from 1,000K (red-orange heat) to 12,000K+ (ionized atmospheric blue).</li>
                <li><strong>Mired Scale:</strong> Micro reciprocal degrees ($1,000,000 / \text{Kelvin}$) used in photography filters to measure color shifts linearly.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_5dc35ee3" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(99, 102, 241, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-palette"></i> Calculate Color Temperature
            </button>
            <button type="button" id="btnResetTool_5dc35ee3" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('ctcSlider');
    const heroDisplay = document.getElementById('ctcHeroDisplay');
    const heroKelvin = document.getElementById('ctcHeroKelvin');
    const heroDesc = document.getElementById('ctcHeroDesc');
    const heroHex = document.getElementById('ctcHeroHex');

    const valRgb = document.getElementById('ctcValRgb');
    const valHsl = document.getElementById('ctcValHsl');
    const valMired = document.getElementById('ctcValMired');

    // Tanner Helland algorithm: Kelvin -> sRGB
    function kelvinToRgb(kelvin) {
        const temp = kelvin / 100;
        let r, g, b;

        // Red
        if (temp <= 66) {
            r = 255;
        } else {
            r = temp - 60;
            r = 329.698727446 * Math.pow(r, -0.1332047592);
            r = Math.max(0, Math.min(255, r));
        }

        // Green
        if (temp <= 66) {
            g = temp;
            g = 99.4708025861 * Math.log(g) - 161.1195681661;
            g = Math.max(0, Math.min(255, g));
        } else {
            g = temp - 60;
            g = 288.1221695283 * Math.pow(g, -0.0755148492);
            g = Math.max(0, Math.min(255, g));
        }

        // Blue
        if (temp >= 66) {
            b = 255;
        } else if (temp <= 19) {
            b = 0;
        } else {
            b = temp - 10;
            b = 138.5177312231 * Math.log(b) - 305.0447927307;
            b = Math.max(0, Math.min(255, b));
        }

        return { r: Math.round(r), g: Math.round(g), b: Math.round(b) };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function rgbToHsl(r, g, b) {
        r /= 255; g /= 255; b /= 255;
        const max = Math.max(r, g, b), min = Math.min(r, g, b);
        let h, s, l = (max + min) / 2;
        if (max === min) {
            h = s = 0;
        } else {
            const d = max - min;
            s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
            switch (max) {
                case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                case g: h = (b - r) / d + 2; break;
                case b: h = (r - g) / d + 4; break;
            }
            h /= 6;
        }
        return { h: Math.round(h * 360), s: Math.round(s * 100), l: Math.round(l * 100) };
    }

    function updateTemperature(kelvin, customDesc = null) {
        const rgb = kelvinToRgb(kelvin);
        const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
        const mired = (1000000 / kelvin).toFixed(1);

        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const textCol = yiq >= 135 ? '#0f172a' : '#ffffff';

        heroDisplay.style.background = hex;
        heroDisplay.style.color = textCol;
        heroKelvin.textContent = `${Number(kelvin).toLocaleString()} K`;
        heroHex.textContent = hex;

        if (customDesc) {
            heroDesc.textContent = customDesc;
        } else {
            if (kelvin < 2200) heroDesc.textContent = "Candle Flame & Matchstick Glow";
            else if (kelvin < 3000) heroDesc.textContent = "Warm Domestic Incandescent Light";
            else if (kelvin < 3800) heroDesc.textContent = "Studio Halogen & Early Sunset";
            else if (kelvin < 4800) heroDesc.textContent = "Cool White Office Fluorescent";
            else if (kelvin < 5800) heroDesc.textContent = "Direct Noon Sunshine";
            else if (kelvin < 7000) heroDesc.textContent = "Standard D65 Balanced Daylight";
            else if (kelvin < 9000) heroDesc.textContent = "Overcast Cloudy Sky";
            else heroDesc.textContent = "Deep Clear Blue Skylight";
        }

        valRgb.textContent = `rgb(${rgb.r}, ${rgb.g}, ${rgb.b})`;
        valHsl.textContent = `hsl(${hsl.h}°, ${hsl.s}%, ${hsl.l}%)`;
        valMired.textContent = `${mired} Mireds`;
    }

    window.setKelvin = function(k, desc) {
        slider.value = k;
        updateTemperature(k, desc);
    };

    window.copyVal = function(el) {
        const valEl = el.querySelector('.ctcValText');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    heroHex.addEventListener('click', function() {
        navigator.clipboard.writeText(heroHex.textContent).then(() => {
            const orig = heroHex.textContent;
            heroHex.textContent = 'COPIED!';
            setTimeout(() => { heroHex.textContent = orig; }, 1000);
        });
    });

    slider.addEventListener('input', function() {
        updateTemperature(parseInt(this.value));
    });

    updateTemperature(3200);

    const btnSubmit = document.getElementById('btnSubmitTool_5dc35ee3');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            updateTemperature();
        });
    }
    const btnReset = document.getElementById('btnResetTool_5dc35ee3');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            updateTemperature();
        });
    }
});
</script>
@endsection
