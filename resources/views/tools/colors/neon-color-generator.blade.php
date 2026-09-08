@extends('layouts.app', ['title' => 'Neon Color Generator - Fluorescent & Glowing Cyberpunk Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .ncgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ncgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ncgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(236, 72, 153, 0.15) 100%);
        color: #06b6d4;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ncgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ncgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ncgCard {
        background: #0f172a;
        border: 1px solid #1e293b;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 14px 40px rgba(0, 0, 0, 0.4);
        margin-bottom: 24px;
        color: #ffffff;
    }

    /* Controls Bar */
    .ncgControlBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .ncgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .ncgSelect {
        padding: 9px 14px;
        border: 1px solid #06b6d4;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #ffffff;
        outline: none;
        background: #0f172a;
    }
    .ncgSelect:focus { border-color: #ec4899; }

    .ncgGenBtn {
        height: 40px;
        padding: 0 18px;
        border-radius: 8px;
        border: none;
        background: linear-gradient(135deg, #06b6d4 0%, #ec4899 100%);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 0 16px rgba(6, 182, 212, 0.5);
        transition: all 0.15s;
    }
    .ncgGenBtn:hover {
        transform: translateY(-1px);
        box-shadow: 0 0 24px rgba(236, 72, 153, 0.6);
    }

    /* 5-Color Neon Grid */
    .ncgPaletteGrid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        height: 240px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    @media (max-width: 768px) {
        .ncgPaletteGrid { grid-template-columns: 1fr; height: 480px; }
    }
    .ncgColumn {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px 16px;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        position: relative;
    }
    .ncgColumn:hover {
        transform: scale(1.03);
        z-index: 3;
        box-shadow: 0 0 30px currentColor;
    }
    .ncgTag {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 8px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
        letter-spacing: 0.04em;
        background: rgba(0,0,0,0.6);
        color: #ffffff;
    }
    .ncgHex {
        font-size: 20px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.02em;
        color: #0f172a;
        background: rgba(255,255,255,0.85);
        padding: 2px 6px;
        border-radius: 6px;
        display: inline-block;
    }
    .ncgHsl {
        font-size: 11.5px;
        font-weight: 700;
        color: #0f172a;
        margin-top: 4px;
    }

    /* Glow CSS Code Generator Box */
    .ncgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .ncgGlowBox {
        border: 1px solid #334155;
        border-radius: 14px;
        padding: 20px;
        background: #1e293b;
        margin-bottom: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        align-items: center;
    }
    @media (max-width: 680px) {
        .ncgGlowBox { grid-template-columns: 1fr; }
    }

    .ncgNeonSign {
        text-align: center;
        padding: 20px;
        font-size: 24px;
        font-weight: 900;
        letter-spacing: 2px;
        border: 2px solid #00ffcc;
        border-radius: 12px;
        text-transform: uppercase;
        transition: all 0.2s;
    }

    /* Export Bar */
    .ncgExportBar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: space-between;
        align-items: center;
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 14px;
        padding: 14px 18px;
    }
    .ncgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .ncgBtnSec {
        padding: 8px 14px;
        border: 1px solid #475569;
        border-radius: 8px;
        background: #0f172a;
        font-size: 13px;
        font-weight: 700;
        color: #cbd5e1;
        cursor: pointer;
        transition: all 0.15s;
    }
    .ncgBtnSec:hover {
        border-color: #06b6d4;
        color: #06b6d4;
        box-shadow: 0 0 10px rgba(6, 182, 212, 0.3);
    }

    .ncgGuideBox {
        background: #1e293b;
        border: 1px solid #334155;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ncgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #94a3b8;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ncgWrap">
    <div class="ncgHeader">
        <div class="ncgBadge"><i class="fas fa-bolt"></i> High-Chroma Fluorescence</div>
        <h1 class="ncgTitle">Neon Color Generator</h1>
        <p class="ncgSub">Generate ultra-vibrant 100% saturation fluorescent neon palettes, glowing cyberpunk color codes, and instant CSS box-shadow glow effects.</p>
    </div>

    <div class="ncgCard">
        <!-- Control Bar -->
        <div class="ncgControlBar">
            <div class="ncgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #cbd5e1;">Neon Style:</label>
                <select id="ncgStyleSelect" class="ncgSelect">
                    <option value="cyber" selected>Cyberpunk 2077 (Cyan & Pink Glow)</option>
                    <option value="laser">Laser Arcade (Green, Lime, Orange)</option>
                    <option value="synthwave">Retro Synthwave (Purple, Fuchsia, Turquoise)</option>
                    <option value="electric">Electric High-Voltage (Pure 100% Saturation)</option>
                    <option value="toxic">Toxic Acid (Lime & Radio Yellow)</option>
                </select>
            </div>

            <button type="button" class="ncgGenBtn" id="ncgGenBtn">
                <i class="fas fa-bolt"></i> Generate Neon Palette
            </button>
        </div>

        <!-- 5-Slot Palette Grid -->
        <div class="ncgPaletteGrid" id="ncgPaletteGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Live Neon Glow CSS Generator -->
        <div class="ncgSectionTitle">Interactive Neon Glow & CSS Generator</div>
        <div class="ncgGlowBox">
            <div>
                <div class="ncgNeonSign" id="ncgNeonSign">
                    NEON LIGHTS
                </div>
            </div>

            <div>
                <div style="font-size: 12px; font-weight: 800; color: #06b6d4; text-transform: uppercase; margin-bottom: 6px;">CSS Glow Code:</div>
                <pre style="background: #0f172a; padding: 12px; border-radius: 8px; font-size: 12px; font-family: monospace; color: #a5f3fc; overflow-x: auto; margin: 0 0 10px;" id="ncgGlowCode"></pre>
                <button type="button" class="ncgBtnSec" id="ncgCopyGlowBtn">
                    <i class="far fa-copy"></i> Copy Glow CSS
                </button>
            </div>
        </div>

        <!-- Export Bar -->
        <div class="ncgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #94a3b8;">
                <i class="far fa-copy"></i> Click any neon swatch to copy HEX.
            </span>

            <div class="ncgExportBtns">
                <button type="button" class="ncgBtnSec" id="ncgCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="ncgBtnSec" id="ncgCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="ncgBtnSec" id="ncgCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
            </div>
        </div>

        <div class="ncgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #ffffff;"><i class="fas fa-lightbulb" style="color: #06b6d4;"></i> Creating Realistic Neon on Dark Backgrounds</h4>
            <ul class="ncgGuideList">
                <li><strong>Max Saturation ($S=100\%$):</strong> Neon requires the maximum theoretical color purity in sRGB or Display P3 color spaces.</li>
                <li><strong>Multi-Layered Box Shadows:</strong> Realistic neon simulation layers 3 shadows: an intense inner core (`0 0 5px`), a medium diffusion layer (`0 0 20px`), and a wide atmospheric halo (`0 0 45px`).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const styleSelect = document.getElementById('ncgStyleSelect');
    const genBtn = document.getElementById('ncgGenBtn');
    const paletteGrid = document.getElementById('ncgPaletteGrid');

    const neonSign = document.getElementById('ncgNeonSign');
    const glowCode = document.getElementById('ncgGlowCode');
    const copyGlowBtn = document.getElementById('ncgCopyGlowBtn');

    const copyAllBtn = document.getElementById('ncgCopyAll');
    const copyCssBtn = document.getElementById('ncgCopyCss');
    const copyTailwindBtn = document.getElementById('ncgCopyTailwind');

    let currentNeons = [];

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

    function generateNeonPalette() {
        const style = styleSelect.value;
        const count = 5;
        currentNeons = [];

        let hues = [];
        if (style === 'cyber') {
            hues = [185, 320, 280, 50, 160];
        } else if (style === 'laser') {
            hues = [140, 90, 30, 0, 190];
        } else if (style === 'synthwave') {
            hues = [290, 330, 195, 260, 45];
        } else if (style === 'toxic') {
            hues = [75, 110, 60, 140, 90];
        } else {
            const base = Math.floor(Math.random() * 360);
            hues = [base, (base + 60) % 360, (base + 120) % 360, (base + 180) % 360, (base + 240) % 360];
        }

        hues.forEach((h, i) => {
            const jitterH = (h + Math.floor(Math.random() * 20 - 10) + 360) % 360;
            const s = 100;
            const l = 50; // Pure fluorescent peak chroma

            const rgb = hslToRgb(jitterH, s, l);
            const hex = rgbToHex(rgb.r, rgb.g, rgb.b);

            currentNeons.push({
                label: `Neon ${i + 1}`,
                hex: hex,
                rgb: rgb,
                hsl: { h: jitterH, s, l }
            });
        });

        renderPalette();
    }

    function renderPalette() {
        paletteGrid.innerHTML = currentNeons.map(item => {
            return `
                <div class="ncgColumn" style="background: ${item.hex}; color: ${item.hex};" onclick="copyCard('${item.hex}', this)">
                    <span class="ncgTag">${item.label}</span>
                    <div>
                        <div class="ncgHex">${item.hex}</div>
                        <div class="ncgHsl">hsl(${item.hsl.h}°, ${item.hsl.s}%, ${item.hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        // Apply Primary Neon Glow to Sign
        const primary = currentNeons[0].hex;
        neonSign.style.borderColor = primary;
        neonSign.style.color = '#ffffff';
        neonSign.style.textShadow = `0 0 5px #fff, 0 0 10px ${primary}, 0 0 20px ${primary}, 0 0 40px ${primary}`;
        neonSign.style.boxShadow = `0 0 15px ${primary}, inset 0 0 15px ${primary}`;

        const glowCss = `color: #ffffff;\ntext-shadow:\n  0 0 5px #ffffff,\n  0 0 10px ${primary},\n  0 0 20px ${primary},\n  0 0 40px ${primary};\nbox-shadow:\n  0 0 15px ${primary},\n  inset 0 0 15px ${primary};`;
        glowCode.textContent = glowCss;
    }

    window.copyCard = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = el.querySelector('.ncgHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyGlowBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(glowCode.textContent).then(() => {
            const orig = copyGlowBtn.innerHTML;
            copyGlowBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyGlowBtn.innerHTML = orig; }, 1500);
        });
    });

    copyAllBtn.addEventListener('click', function() {
        const str = currentNeons.map(p => p.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        currentNeons.forEach((p, i) => {
            str += `  --color-neon-${i + 1}: ${p.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  neon: {\n";
        currentNeons.forEach((p, i) => {
            str += `    '${i + 1}': '${p.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    genBtn.addEventListener('click', generateNeonPalette);
    styleSelect.addEventListener('change', generateNeonPalette);

    generateNeonPalette();
});
</script>
@endsection
