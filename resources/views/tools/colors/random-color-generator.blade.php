@extends('layouts.app', ['title' => 'Random Color Generator - Generate Unique Colors & Palettes', 'platforms' => $platforms])

@section('content')
<style>
    .rcgWrap {
        max-width: 1020px;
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
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.1) 0%, rgba(245, 158, 11, 0.1) 100%);
        color: #d97706;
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

    /* Control Bar */
    .rcgControlBar {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 24px;
    }
    .rcgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .rcgSelect {
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .rcgSelect:focus { border-color: #f59e0b; }

    .rcgActionBtn {
        padding: 10px 20px;
        background: linear-gradient(135deg, #f59e0b 0%, #ec4899 100%);
        border: none;
        border-radius: 10px;
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
        transition: transform 0.1s, opacity 0.15s;
    }
    .rcgActionBtn:hover { opacity: 0.95; transform: translateY(-1px); }
    .rcgActionBtn:active { transform: translateY(1px); }

    /* Palette Display Strip */
    .rcgPaletteGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .rcgSwatchCard {
        height: 240px;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 16px 12px;
        position: relative;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .rcgSwatchCard:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }
    .rcgSwatchCard:active { transform: scale(0.98); }

    .rcgSwatchHex {
        font-size: 16px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.01em;
        margin-bottom: 2px;
    }
    .rcgSwatchRgb {
        font-size: 11px;
        font-weight: 700;
        opacity: 0.85;
    }
    .rcgSwatchLock {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(0,0,0,0.25);
        color: #fff;
        border: none;
        cursor: pointer;
        display: grid;
        place-items: center;
        font-size: 13px;
        backdrop-filter: blur(4px);
    }
    .rcgSwatchLock.locked {
        background: #ffffff;
        color: #0f172a;
    }

    /* Bottom Export Bar */
    .rcgExportBar {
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
    .rcgExportBtns {
        display: flex;
        gap: 8px;
    }
    .rcgBtnSec {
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
    .rcgBtnSec:hover {
        border-color: #f59e0b;
        color: #d97706;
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
        <div class="rcgBadge"><i class="fas fa-dice"></i> Creative Inspiration Engine</div>
        <h1 class="rcgTitle">Random Color Generator</h1>
        <p class="rcgSub">Generate aesthetic random colors, curated mood palettes (Pastel, Neon, Dark, Warm, Cool), and lock individual swatches for custom web design inspiration.</p>
    </div>

    <div class="rcgCard">
        <!-- Control Bar -->
        <div class="rcgControlBar">
            <div class="rcgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Count:</label>
                <select id="rcgCount" class="rcgSelect">
                    <option value="1">1 Color</option>
                    <option value="3">3 Colors</option>
                    <option value="5" selected>5 Colors</option>
                    <option value="6">6 Colors</option>
                    <option value="8">8 Colors</option>
                </select>

                <label style="font-size: 13px; font-weight: 800; color: #475569; margin-left: 10px;">Mood / Style:</label>
                <select id="rcgMood" class="rcgSelect">
                    <option value="all" selected>All / True Random</option>
                    <option value="pastel">Pastel / Soft</option>
                    <option value="vibrant">Vibrant / High Saturation</option>
                    <option value="neon">Neon / Cyber</option>
                    <option value="dark">Dark / Moody</option>
                    <option value="light">Light / Tint</option>
                    <option value="warm">Warm Tones</option>
                    <option value="cool">Cool Tones</option>
                </select>
            </div>

            <button type="button" class="rcgActionBtn" id="rcgGenerateBtn">
                <i class="fas fa-arrows-rotate"></i> Generate (Spacebar)
            </button>
        </div>

        <!-- Palette Grid -->
        <div class="rcgPaletteGrid" id="rcgPaletteGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Export Bar -->
        <div class="rcgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-keyboard"></i> Press <strong>Spacebar</strong> to generate new colors. Click any card to copy HEX.
            </span>

            <div class="rcgExportBtns">
                <button type="button" class="rcgBtnSec" id="rcgCopyHexes">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="rcgBtnSec" id="rcgCopyCss">
                    <i class="fas fa-code"></i> Copy CSS Vars
                </button>
            </div>
        </div>

        <div class="rcgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #f59e0b;"></i> Pro Tips for Color Discovery</h4>
            <ul class="rcgGuideList">
                <li><strong>Locking Swatches:</strong> Click the padlock icon on any color card you like. It will stay locked in place while the rest of the palette randomizes.</li>
                <li><strong>Mood Constraints:</strong> Selecting <em>Pastel</em> locks Saturation to 50–70% with Lightness at 80–90%, while <em>Neon</em> targets 90–100% Saturation at balanced mid-luminosity.</li>
            </ul>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    let colors = []; // { hex, rgb, locked }

    const paletteGrid = document.getElementById('rcgPaletteGrid');
    const selectCount = document.getElementById('rcgCount');
    const selectMood = document.getElementById('rcgMood');
    const generateBtn = document.getElementById('rcgGenerateBtn');
    const copyHexesBtn = document.getElementById('rcgCopyHexes');
    const copyCssBtn = document.getElementById('rcgCopyCss');

    function hslToRgb(h, s, l) {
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

    function generateSingleColor(mood) {
        let h = Math.floor(Math.random() * 360);
        let s = Math.floor(Math.random() * 80) + 20;
        let l = Math.floor(Math.random() * 60) + 20;

        switch (mood) {
            case 'pastel':
                s = Math.floor(Math.random() * 25) + 50; // 50-75%
                l = Math.floor(Math.random() * 15) + 80; // 80-95%
                break;
            case 'vibrant':
                s = Math.floor(Math.random() * 20) + 80; // 80-100%
                l = Math.floor(Math.random() * 20) + 45; // 45-65%
                break;
            case 'neon':
                s = 100;
                l = Math.floor(Math.random() * 15) + 50; // 50-65%
                break;
            case 'dark':
                s = Math.floor(Math.random() * 40) + 40; // 40-80%
                l = Math.floor(Math.random() * 15) + 12; // 12-27%
                break;
            case 'light':
                s = Math.floor(Math.random() * 30) + 20;
                l = Math.floor(Math.random() * 10) + 88;
                break;
            case 'warm':
                h = Math.floor(Math.random() * 70); // 0-70 red/orange/yellow
                s = Math.floor(Math.random() * 30) + 65;
                l = Math.floor(Math.random() * 30) + 45;
                break;
            case 'cool':
                h = Math.floor(Math.random() * 100) + 170; // 170-270 cyan/blue/indigo
                s = Math.floor(Math.random() * 30) + 65;
                l = Math.floor(Math.random() * 30) + 45;
                break;
        }

        const rgb = hslToRgb(h, s, l);
        const hex = rgbToHex(rgb.r, rgb.g, rgb.b);
        return { hex, rgb, locked: false };
    }

    function render() {
        const count = parseInt(selectCount.value);
        const mood = selectMood.value;

        // Resize array
        if (colors.length < count) {
            while (colors.length < count) {
                colors.push(generateSingleColor(mood));
            }
        } else if (colors.length > count) {
            colors = colors.slice(0, count);
        }

        // Regenerate unlocked
        colors = colors.map(c => c.locked ? c : generateSingleColor(mood));

        paletteGrid.innerHTML = colors.map((c, i) => {
            const yiq = ((c.rgb.r * 299) + (c.rgb.g * 587) + (c.rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';

            return `
                <div class="rcgSwatchCard" style="background: ${c.hex}; color: ${textColor};" onclick="copyCard('${c.hex}', this)">
                    <button type="button" class="rcgSwatchLock ${c.locked ? 'locked' : ''}" onclick="toggleLock(event, ${i})" title="${c.locked ? 'Unlock Color' : 'Lock Color'}">
                        <i class="fas ${c.locked ? 'fa-lock' : 'fa-lock-open'}"></i>
                    </button>
                    <div class="rcgSwatchHex">${c.hex}</div>
                    <div class="rcgSwatchRgb">rgb(${c.rgb.r}, ${c.rgb.g}, ${c.rgb.b})</div>
                </div>
            `;
        }).join('');
    }

    window.toggleLock = function(e, index) {
        e.stopPropagation();
        colors[index].locked = !colors[index].locked;
        const btn = e.currentTarget;
        if (colors[index].locked) {
            btn.classList.add('locked');
            btn.innerHTML = '<i class="fas fa-lock"></i>';
        } else {
            btn.classList.remove('locked');
            btn.innerHTML = '<i class="fas fa-lock-open"></i>';
        }
    };

    window.copyCard = function(hex, card) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = card.querySelector('.rcgSwatchHex');
            const orig = hexEl.textContent;
            hexEl.textContent = 'COPIED!';
            setTimeout(() => { hexEl.textContent = orig; }, 1200);
        });
    };

    generateBtn.addEventListener('click', render);
    selectCount.addEventListener('change', render);
    selectMood.addEventListener('change', render);

    document.addEventListener('keydown', function(e) {
        if (e.code === 'Space' && e.target.tagName !== 'INPUT' && e.target.tagName !== 'SELECT' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            render();
        }
    });

    copyHexesBtn.addEventListener('click', function() {
        const str = colors.map(c => c.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyHexesBtn.innerHTML;
            copyHexesBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyHexesBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        const str = ":root {\n" + colors.map((c, i) => `  --color-${i + 1}: ${c.hex};`).join('\n') + "\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    render();
});
</script>

@endsection
