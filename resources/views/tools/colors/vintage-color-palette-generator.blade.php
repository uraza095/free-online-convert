@extends('layouts.app', ['title' => 'Vintage Color Palette Generator - Nostalgic & Retro Color Schemes', 'platforms' => $platforms])

@section('content')
<style>
    .vcgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .vcgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .vcgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(217, 119, 6, 0.15) 0%, rgba(180, 83, 9, 0.15) 100%);
        color: #b45309;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .vcgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .vcgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .vcgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .vcgControlBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        background: #fef3c7;
        border: 1px solid #fde68a;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .vcgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .vcgSelect {
        padding: 9px 14px;
        border: 1px solid #d97706;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #78350f;
        outline: none;
        background: #fff;
    }
    .vcgSelect:focus { border-color: #b45309; }

    .vcgGenBtn {
        height: 40px;
        padding: 0 18px;
        border-radius: 8px;
        border: none;
        background: #b45309;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(180, 83, 9, 0.25);
        transition: all 0.15s;
    }
    .vcgGenBtn:hover {
        background: #92400e;
        transform: translateY(-1px);
    }

    /* 5-Color Vintage Palette Strip */
    .vcgPaletteGrid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        height: 240px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid rgba(0,0,0,0.08);
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    @media (max-width: 768px) {
        .vcgPaletteGrid { grid-template-columns: 1fr; height: 480px; }
    }
    .vcgColumn {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px 16px;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        position: relative;
    }
    .vcgColumn:hover {
        transform: scale(1.02);
        z-index: 2;
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    .vcgTag {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
        letter-spacing: 0.04em;
    }
    .vcgHex {
        font-size: 20px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.02em;
    }
    .vcgHsl {
        font-size: 11.5px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Era Preset Library */
    .vcgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .vcgErasGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .vcgErasGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .vcgEraCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.15s;
    }
    .vcgEraCard:hover {
        border-color: #b45309;
        transform: translateY(-2px);
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .vcgEraName {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .vcgEraStrip {
        display: flex;
        height: 18px;
        border-radius: 6px;
        overflow: hidden;
    }
    .vcgEraSlice {
        flex: 1;
        height: 100%;
    }

    /* UI Retro Poster Preview */
    .vcgPosterCard {
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
        display: grid;
        grid-template-columns: 1fr 200px;
        gap: 20px;
        align-items: center;
    }
    @media (max-width: 680px) {
        .vcgPosterCard { grid-template-columns: 1fr; }
    }

    /* Export Bar */
    .vcgExportBar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
    }
    .vcgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .vcgBtnSec {
        padding: 8px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .vcgBtnSec:hover {
        border-color: #b45309;
        color: #b45309;
    }

    .vcgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .vcgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="vcgWrap">
    <div class="vcgHeader">
        <div class="vcgBadge"><i class="fas fa-camera-retro"></i> Historic & Nostalgic Aesthetics</div>
        <h1 class="vcgTitle">Vintage Color Palette Generator</h1>
        <p class="vcgSub">Generate authentic vintage, retro, and antique color palettes inspired by design eras from the 1920s Art Deco to 1950s Mid-Century and 1970s Warm Kodachrome Film.</p>
    </div>

    <div class="vcgCard">
        <!-- Control Bar -->
        <div class="vcgControlBar">
            <div class="vcgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #78350f;">Era Aesthetic:</label>
                <select id="vcgEraSelect" class="vcgSelect">
                    <option value="1970s" selected>1970s Retro Earth (Mustard, Rust, Avocado)</option>
                    <option value="1950s">1950s Mid-Century Modern (Teal, Coral, Olive)</option>
                    <option value="artdeco">1920s Art Deco (Gold, Emerald, Deep Navy)</option>
                    <option value="kodachrome">Classic Film Kodachrome (Analog Warmth)</option>
                    <option value="victorian">Victorian Antique (Burgundy, Sage, Velvet)</option>
                    <option value="1980s">1980s Retro Synth (Muted Pastels & Neon Accents)</option>
                    <option value="grunge">1990s Grunge (Olive, Plaid Red, Charcoal)</option>
                </select>
            </div>

            <button type="button" class="vcgGenBtn" id="vcgGenBtn">
                <i class="fas fa-camera-retro"></i> Generate Vintage Palette
            </button>
        </div>

        <!-- 5-Color Palette Display -->
        <div class="vcgPaletteGrid" id="vcgPaletteGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Era Presets Library -->
        <div class="vcgSectionTitle">Historical Era Palette Archives</div>
        <div class="vcgErasGrid" id="vcgErasGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- UI Retro Component Preview -->
        <div class="vcgSectionTitle">Live Vintage Branding & UI Mockup</div>
        <div class="vcgPosterCard" id="vcgPosterCard">
            <div>
                <span id="vcgPosterBadge" style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px;">Est. 1974</span>
                <h3 style="margin: 0 0 6px; font-size: 20px; font-weight: 800;" id="vcgPosterHeading">Timeless Nostalgic Warmth</h3>
                <p style="margin: 0; font-size: 13.5px; opacity: 0.9;" id="vcgPosterText">Warm earthy tones and desaturated chromas bring authentic vintage character to branding and editorial layouts.</p>
            </div>
            <div style="text-align: right;">
                <button type="button" id="vcgPosterBtn" style="padding: 12px 22px; border-radius: 10px; font-weight: 800; font-size: 13.5px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 100%;">
                    Discover Collection
                </button>
            </div>
        </div>

        <!-- Export Bar -->
        <div class="vcgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any vintage swatch to copy HEX.
            </span>

            <div class="vcgExportBtns">
                <button type="button" class="vcgBtnSec" id="vcgCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="vcgBtnSec" id="vcgCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="vcgBtnSec" id="vcgCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
            </div>
        </div>

        <div class="vcgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #b45309;"></i> Hallmarks of Vintage Color Schemes</h4>
            <ul class="vcgGuideList">
                <li><strong>Warm Yellow/Sepia Undertones:</strong> Historical printing and film chemical degradation naturally shift blues and whites toward warm creamy sepias.</li>
                <li><strong>Muted Saturation:</strong> Vintage palettes use moderate saturation ($40\% - 65\%$) rather than digital pure hues, creating organic and grounded harmony.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const eraSelect = document.getElementById('vcgEraSelect');
    const genBtn = document.getElementById('vcgGenBtn');
    const paletteGrid = document.getElementById('vcgPaletteGrid');
    const erasGrid = document.getElementById('vcgErasGrid');

    const posterCard = document.getElementById('vcgPosterCard');
    const posterBadge = document.getElementById('vcgPosterBadge');
    const posterBtn = document.getElementById('vcgPosterBtn');

    const copyAllBtn = document.getElementById('vcgCopyAll');
    const copyCssBtn = document.getElementById('vcgCopyCss');
    const copyTailwindBtn = document.getElementById('vcgCopyTailwind');

    let currentVintage = [];

    const eraPresets = [
        { name: '1970s Retro Earth', colors: ['#4A2E18', '#A0522D', '#D97706', '#65A30D', '#FEF3C7'] },
        { name: '1950s Mid-Century', colors: ['#0E7490', '#065F46', '#F59E0B', '#E11D48', '#F5F5F4'] },
        { name: '1920s Art Deco', colors: ['#091E2A', '#064E3B', '#B45309', '#D4AF37', '#F5F5DC'] },
        { name: 'Analog Kodachrome', colors: ['#1C1917', '#9A3412', '#D97706', '#0284C7', '#FFFBEB'] },
        { name: 'Victorian Antique', colors: ['#450A0A', '#7F1D1D', '#78350F', '#3F6212', '#FAF5FF'] },
        { name: '1980s Retro VHS', colors: ['#1E1B4B', '#4C1D95', '#DB2777', '#06B6D4', '#EDE9FE'] },
        { name: '1990s Grunge Plaid', colors: ['#1C1917', '#2E3A23', '#881337', '#92400E', '#E7E5E4'] },
        { name: 'Vintage Botanical', colors: ['#1F2937', '#365314', '#4D7C0F', '#CA8A04', '#FEF9C3'] }
    ];

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x + x).join('');
        if (clean.length !== 6) return { r: 0, g: 0, b: 0 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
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

    function hslToRgb(h, s, l) {
        h = ((h % 360) + 360) % 360;
        h /= 360; s /= 100; l /= 100;
        let r, g, b;
        if (s === 0) {
            r = g = b = l;
        } else {
            const hue2rgb = (p, q, t) => {
                if (t < 0) t += 1;
                if (t > 1) t -= 1;
                if (t < 1/6) return p + (q - p) * 6 * t;
                if (t < 1/2) return q;
                if (t < 2/3) return p + (q - p) * (2/3 - t) * 6;
                return p;
            };
            const q = l < 0.5 ? l * (1 + s) : l + s - l * s;
            const p = 2 * l - q;
            r = hue2rgb(p, q, h + 1/3);
            g = hue2rgb(p, q, h);
            b = hue2rgb(p, q, h - 1/3);
        }
        return {
            r: Math.round(r * 255),
            g: Math.round(g * 255),
            b: Math.round(b * 255)
        };
    }

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function generateVintagePalette() {
        const era = eraSelect.value;
        currentVintage = [];
        const count = 5;

        let baseHues = [25, 45, 80, 15, 35];
        let satRange = [35, 65];
        let lightRange = [20, 90];

        if (era === '1950s') {
            baseHues = [185, 150, 35, 345, 60];
            satRange = [45, 75];
        } else if (era === 'artdeco') {
            baseHues = [210, 160, 40, 48, 55];
            satRange = [40, 80];
        } else if (era === 'kodachrome') {
            baseHues = [20, 35, 195, 355, 45];
            satRange = [50, 75];
        } else if (era === 'victorian') {
            baseHues = [350, 5, 25, 100, 280];
            satRange = [30, 60];
        } else if (era === '1980s') {
            baseHues = [260, 290, 330, 185, 45];
            satRange = [55, 85];
        } else if (era === 'grunge') {
            baseHues = [25, 90, 340, 210, 35];
            satRange = [25, 50];
        }

        const roleLabels = ['Deep Tone', 'Mid Tone', 'Retro Pop', 'Accent Hue', 'Antique Base'];

        baseHues.forEach((h, i) => {
            const jitterH = (h + Math.floor(Math.random() * 16 - 8) + 360) % 360;
            const s = Math.floor(Math.random() * (satRange[1] - satRange[0])) + satRange[0];
            let l = 50;

            if (i === 0) l = Math.floor(Math.random() * 15) + 18; // Darkest
            else if (i === 4) l = Math.floor(Math.random() * 8) + 88; // Lightest base
            else l = Math.floor(Math.random() * 30) + 40; // Mid tones

            const rgb = hslToRgb(jitterH, s, l);
            const hex = rgbToHex(rgb.r, rgb.g, rgb.b);

            currentVintage.push({
                label: roleLabels[i],
                hex: hex,
                rgb: rgb,
                hsl: { h: jitterH, s, l }
            });
        });

        renderPalette();
    }

    function renderPalette() {
        paletteGrid.innerHTML = currentVintage.map(item => {
            const yiq = ((item.rgb.r * 299) + (item.rgb.g * 587) + (item.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="vcgColumn" style="background: ${item.hex}; color: ${textColor};" onclick="copyCard('${item.hex}', this)">
                    <span class="vcgTag" style="background: ${badgeBg};">${item.label}</span>
                    <div>
                        <div class="vcgHex">${item.hex}</div>
                        <div class="vcgHsl">hsl(${item.hsl.h}°, ${item.hsl.s}%, ${item.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        // Render UI Poster Mockup
        const c1 = currentVintage[0].hex, rgb1 = hexToRgb(c1);
        const c2 = currentVintage[1].hex, rgb2 = hexToRgb(c2);
        const c3 = currentVintage[2].hex, rgb3 = hexToRgb(c3);

        const yiq1 = ((rgb1.r * 299) + (rgb1.g * 587) + (rgb1.b * 114)) / 1000;
        const yiq2 = ((rgb2.r * 299) + (rgb2.g * 587) + (rgb2.b * 114)) / 1000;
        const yiq3 = ((rgb3.r * 299) + (rgb3.g * 587) + (rgb3.b * 114)) / 1000;

        posterCard.style.background = c1;
        posterCard.style.color = yiq1 >= 128 ? '#0f172a' : '#ffffff';

        posterBadge.style.background = c2;
        posterBadge.style.color = yiq2 >= 128 ? '#0f172a' : '#ffffff';

        posterBtn.style.background = c3;
        posterBtn.style.color = yiq3 >= 128 ? '#0f172a' : '#ffffff';
    }

    // Render Era Presets Cards
    erasGrid.innerHTML = eraPresets.map((preset, pIdx) => {
        return `
            <div class="vcgEraCard" onclick="applyPreset(${pIdx})">
                <div class="vcgEraName">${preset.name}</div>
                <div class="vcgEraStrip">
                    ${preset.colors.map(col => `<div class="vcgEraSlice" style="background: ${col};"></div>`).join('')}
                </div>
            </div>
        `;
    }).join('');

    window.applyPreset = function(pIdx) {
        const p = eraPresets[pIdx];
        const roleLabels = ['Deep Tone', 'Mid Tone', 'Retro Pop', 'Accent Hue', 'Antique Base'];
        currentVintage = p.colors.map((hex, i) => {
            const rgb = hexToRgb(hex);
            const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
            return {
                label: roleLabels[i],
                hex: hex,
                rgb: rgb,
                hsl: hsl
            };
        });
        renderPalette();
    };

    window.copyCard = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = el.querySelector('.vcgHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const str = currentVintage.map(p => p.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        currentVintage.forEach((p, i) => {
            str += `  --color-vintage-${i + 1}: ${p.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  vintage: {\n";
        currentVintage.forEach((p, i) => {
            str += `    '${i + 1}': '${p.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    genBtn.addEventListener('click', generateVintagePalette);
    eraSelect.addEventListener('change', generateVintagePalette);

    generateVintagePalette();
});
</script>
@endsection
