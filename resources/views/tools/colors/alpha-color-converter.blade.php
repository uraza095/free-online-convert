@extends('layouts.app', ['title' => 'Alpha Color Converter - Convert HEX8, RGBA, HSLA & ARGB Formats', 'platforms' => $platforms])

@section('content')
<style>
    .accWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .accHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .accBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .accTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .accSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .accCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Universal Omnibox Input */
    .accOmnibox {
        display: flex;
        gap: 12px;
        align-items: center;
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px 18px;
        margin-bottom: 24px;
        transition: border-color 0.15s;
    }
    .accOmnibox:focus-within {
        border-color: #2563eb;
        background: #ffffff;
    }
    .accInput {
        flex: 1;
        border: none;
        background: transparent;
        font-size: 18px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }

    /* Live Checkerboard Swatch Hero */
    .accHeroBox {
        position: relative;
        height: 130px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 28px;
        background-color: #f1f5f9;
        background-image:
            linear-gradient(45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(-45deg, #e2e8f0 25%, transparent 25%),
            linear-gradient(45deg, transparent 75%, #e2e8f0 75%),
            linear-gradient(-45deg, transparent 75%, #e2e8f0 75%);
        background-size: 20px 20px;
        background-position: 0 0, 0 10px, 10px -10px, -10px 0px;
        border: 1px solid rgba(0,0,0,0.08);
    }
    .accHeroOverlay {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        text-shadow: 0 1px 3px rgba(0,0,0,0.25);
    }

    /* Output Formats Grid */
    .accFormatsGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 28px;
    }
    @media (max-width: 640px) {
        .accFormatsGrid { grid-template-columns: 1fr; }
    }
    .accFormatCard {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        background: #f8fafc;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .accFormatCard:hover {
        border-color: #2563eb;
        background: #ffffff;
        transform: translateY(-2px);
    }
    .accFormatVal {
        font-size: 16px;
        font-weight: 900;
        font-family: monospace;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .accFormatLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Alpha Percentage Quick Table */
    .accSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .accTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
    }
    .accTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }
    .accTable th {
        background: #f8fafc;
        padding: 10px 16px;
        font-weight: 800;
        color: #475569;
        border-bottom: 1px solid #e2e8f0;
    }
    .accTable td {
        padding: 10px 16px;
        border-bottom: 1px solid #e2e8f0;
        font-family: monospace;
        color: #0f172a;
    }
    .accTable tr:last-child td { border-bottom: none; }
    .accTable tr:hover td { background: #f8fafc; }

    .accGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .accGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="accWrap">
    <div class="accHeader">
        <div class="accBadge"><i class="fas fa-arrows-split-up-and-left"></i> Alpha Space Cross-Converter</div>
        <h1 class="accTitle">Alpha Color Converter</h1>
        <p class="accSub">Instantly convert transparent color strings across CSS 8-Digit HEX8 (#RRGGBBAA), Android ARGB (#AARRGGBB), RGBA, and HSLA formats.</p>
    </div>

    <div class="accCard">
        <!-- Universal Omnibox Input -->
        <div class="accOmnibox">
            <i class="fas fa-terminal" style="color: #2563eb; font-size: 18px;"></i>
            <input type="text" id="accInput" class="accInput" value="#3B82F6B3" placeholder="Enter HEX8, RGBA, HSLA, or ARGB...">
            <button type="button" class="btn btn-sm btn-light" id="accClearBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                Reset
            </button>
        </div>

        <!-- Live Transparency Swatch Hero -->
        <div class="accHeroBox">
            <div class="accHeroOverlay" id="accHeroOverlay" style="background-color: rgba(59, 130, 246, 0.7); color: #ffffff;">
                <div style="font-size: 24px; margin-bottom: 4px;" id="accHeroTitle">rgba(59, 130, 246, 0.7)</div>
                <div style="font-size: 13px; opacity: 0.9;" id="accHeroSub">70% Opacity (Alpha: 0.70 / Hex Suffix: B3)</div>
            </div>
        </div>

        <!-- Output Formats Grid -->
        <div class="accSectionTitle">Converted Alpha Formats (Click to Copy)</div>
        <div class="accFormatsGrid">
            <div class="accFormatCard" onclick="copyCardVal(this)">
                <div>
                    <div class="accFormatVal" id="outHex8">#3B82F6B3</div>
                    <div class="accFormatLabel">CSS HEX8 (#RRGGBBAA)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="accFormatCard" onclick="copyCardVal(this)">
                <div>
                    <div class="accFormatVal" id="outRgba">rgba(59, 130, 246, 0.7)</div>
                    <div class="accFormatLabel">CSS RGBA</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="accFormatCard" onclick="copyCardVal(this)">
                <div>
                    <div class="accFormatVal" id="outHsla">hsla(217°, 91%, 60%, 0.7)</div>
                    <div class="accFormatLabel">CSS HSLA</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>

            <div class="accFormatCard" onclick="copyCardVal(this)">
                <div>
                    <div class="accFormatVal" id="outArgb">#B33B82F6</div>
                    <div class="accFormatLabel">Android / Flutter ARGB (#AARRGGBB)</div>
                </div>
                <i class="fas fa-copy" style="color: #94a3b8;"></i>
            </div>
        </div>

        <!-- Hex Alpha Quick Reference Table -->
        <div class="accSectionTitle">Alpha Hex Byte Reference Matrix</div>
        <div class="accTableWrap">
            <table class="accTable">
                <thead>
                    <tr>
                        <th>Opacity %</th>
                        <th>Decimal Alpha</th>
                        <th>8-Bit Byte (0-255)</th>
                        <th>Hex Suffix</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>100% (Solid)</td><td>1.00</td><td>255</td><td>FF</td></tr>
                    <tr><td>90%</td><td>0.90</td><td>230</td><td>E6</td></tr>
                    <tr><td>80%</td><td>0.80</td><td>204</td><td>CC</td></tr>
                    <tr><td>75% (3/4)</td><td>0.75</td><td>191</td><td>BF</td></tr>
                    <tr><td>70%</td><td>0.70</td><td>179</td><td>B3</td></tr>
                    <tr><td>50% (Half)</td><td>0.50</td><td>128</td><td>80</td></tr>
                    <tr><td>25% (1/4)</td><td>0.25</td><td>64</td><td>40</td></tr>
                    <tr><td>10%</td><td>0.10</td><td>26</td><td>1A</td></tr>
                    <tr><td>0% (Transparent)</td><td>0.00</td><td>0</td><td>00</td></tr>
                </tbody>
            </table>
        </div>

        <div class="accGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #2563eb;"></i> Format Syntax Differences</h4>
            <ul class="accGuideList">
                <li><strong>CSS Hex8 (#RRGGBBAA):</strong> Standardized in CSS Color Module Level 4. The 7th and 8th hexadecimal characters define the alpha channel.</li>
                <li><strong>Android / Flutter (#AARRGGBB):</strong> The alpha channel is prepended at characters 1 and 2 instead of appended at the end.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('accInput');
    const clearBtn = document.getElementById('accClearBtn');

    const heroOverlay = document.getElementById('accHeroOverlay');
    const heroTitle = document.getElementById('accHeroTitle');
    const heroSub = document.getElementById('accHeroSub');

    const outHex8 = document.getElementById('outHex8');
    const outRgba = document.getElementById('outRgba');
    const outHsla = document.getElementById('outHsla');
    const outArgb = document.getElementById('outArgb');

    function parseColor(str) {
        str = str.trim();

        // 1. 8-digit HEX (#RRGGBBAA)
        let hex8Match = str.match(/^#?([0-9a-fA-F]{2})([0-9a-fA-F]{2})([0-9a-fA-F]{2})([0-9a-fA-F]{2})$/);
        if (hex8Match) {
            return {
                r: parseInt(hex8Match[1], 16),
                g: parseInt(hex8Match[2], 16),
                b: parseInt(hex8Match[3], 16),
                a: parseInt(hex8Match[4], 16) / 255
            };
        }

        // 2. 6-digit HEX (#RRGGBB) -> alpha 1.0
        let hex6Match = str.match(/^#?([0-9a-fA-F]{2})([0-9a-fA-F]{2})([0-9a-fA-F]{2})$/);
        if (hex6Match) {
            return {
                r: parseInt(hex6Match[1], 16),
                g: parseInt(hex6Match[2], 16),
                b: parseInt(hex6Match[3], 16),
                a: 1.0
            };
        }

        // 3. rgba(r, g, b, a)
        let rgbaMatch = str.match(/rgba?\s*\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*(?:,\s*([\d.]+))?\s*\)/i);
        if (rgbaMatch) {
            return {
                r: parseInt(rgbaMatch[1]),
                g: parseInt(rgbaMatch[2]),
                b: parseInt(rgbaMatch[3]),
                a: rgbaMatch[4] !== undefined ? parseFloat(rgbaMatch[4]) : 1.0
            };
        }

        // 4. hsla(h, s%, l%, a)
        let hslaMatch = str.match(/hsla?\s*\(\s*(\d+)\s*,\s*([\d.]+)%?\s*,\s*([\d.]+)%?\s*(?:,\s*([\d.]+))?\s*\)/i);
        if (hslaMatch) {
            let h = parseInt(hslaMatch[1]);
            let s = parseFloat(hslaMatch[2]);
            let l = parseFloat(hslaMatch[3]);
            let a = hslaMatch[4] !== undefined ? parseFloat(hslaMatch[4]) : 1.0;

            s /= 100; l /= 100;
            const k = n => (n + h / 30) % 12;
            const fa = s * Math.min(l, 1 - l);
            const f = n => l - fa * Math.max(-1, Math.min(k(n) - 3, Math.min(9 - k(n), 1)));

            return {
                r: Math.round(255 * f(0)),
                g: Math.round(255 * f(8)),
                b: Math.round(255 * f(4)),
                a: a
            };
        }

        return null;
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

    function convert() {
        const parsed = parseColor(input.value);
        if (!parsed) return;

        const r = Math.max(0, Math.min(255, parsed.r));
        const g = Math.max(0, Math.min(255, parsed.g));
        const b = Math.max(0, Math.min(255, parsed.b));
        const a = Math.max(0, Math.min(1.0, parsed.a));

        const rHex = r.toString(16).padStart(2, '0').toUpperCase();
        const gHex = g.toString(16).padStart(2, '0').toUpperCase();
        const bHex = b.toString(16).padStart(2, '0').toUpperCase();
        const aByte = Math.round(a * 255);
        const aHex = aByte.toString(16).padStart(2, '0').toUpperCase();

        const hsl = rgbToHsl(r, g, b);
        const aFloat = a.toFixed(2);
        const pct = Math.round(a * 100);

        const rgbaStr = `rgba(${r}, ${g}, ${b}, ${aFloat})`;
        const hslaStr = `hsla(${hsl.h}°, ${hsl.s}%, ${hsl.l}%, ${aFloat})`;
        const hex8Str = `#${rHex}${gHex}${bHex}${aHex}`;
        const argbStr = `#${aHex}${rHex}${gHex}${bHex}`;

        // Update Outputs
        outHex8.textContent = hex8Str;
        outRgba.textContent = rgbaStr;
        outHsla.textContent = hslaStr;
        outArgb.textContent = argbStr;

        // Update Swatch Hero
        heroOverlay.style.backgroundColor = rgbaStr;
        heroTitle.textContent = rgbaStr;
        heroSub.textContent = `${pct}% Opacity (Alpha: ${aFloat} / Hex Suffix: ${aHex})`;

        const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
        heroOverlay.style.color = (yiq >= 128 && pct > 40) ? '#0f172a' : '#ffffff';
    }

    window.copyCardVal = function(el) {
        const valEl = el.querySelector('.accFormatVal');
        if (valEl) {
            navigator.clipboard.writeText(valEl.textContent).then(() => {
                const orig = valEl.textContent;
                valEl.textContent = 'COPIED!';
                setTimeout(() => { valEl.textContent = orig; }, 1000);
            });
        }
    };

    clearBtn.addEventListener('click', function() {
        input.value = '#3B82F6B3';
        convert();
    });

    input.addEventListener('input', convert);

    convert();
});
</script>
@endsection
