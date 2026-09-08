@extends('layouts.app', ['title' => 'Color to CSS Variable Converter - :root, Tailwind, HSL & SCSS Tokens', 'platforms' => $platforms])

@section('content')
<style>
    .cvcWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cvcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cvcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(16, 185, 129, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cvcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cvcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cvcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Configuration Bar */
    .cvcConfigBar {
        display: grid;
        grid-template-columns: auto auto 1fr auto;
        gap: 16px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cvcConfigBar { grid-template-columns: 1fr; }
    }
    .cvcPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .cvcInput {
        width: 140px;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .cvcVarNameInput {
        padding: 9px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #4f46e5;
        outline: none;
    }

    /* 10-Step Tone Scale Palette Strip */
    .cvcScaleStrip {
        display: grid;
        grid-template-columns: repeat(10, 1fr);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: 0 4px 16px rgba(0,0,0,0.06);
    }
    .cvcScaleStep {
        height: 48px;
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding-bottom: 4px;
        font-size: 10px;
        font-weight: 800;
        cursor: pointer;
    }

    /* Multi-Tab Code Export Box */
    .cvcTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .cvcTabBtn {
        padding: 6px 16px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cvcTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .cvcCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .cvcCodeText {
        color: #818cf8;
        font-family: monospace;
        font-size: 13px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .cvcCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #818cf8;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .cvcCopyBtn:hover { opacity: 0.9; }

    .cvcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cvcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cvcWrap">
    <div class="cvcHeader">
        <div class="cvcBadge"><i class="fas fa-sliders"></i> Design System Tokens & Variable Generator</div>
        <h1 class="cvcTitle">Color to CSS Variable Converter</h1>
        <p class="cvcSub">Convert any base brand color into a full suite of CSS Custom Properties, Tailwind token maps, HSL/RGB opacity channels, and SCSS variables.</p>
    </div>

    <div class="cvcCard">
        <!-- Configuration Bar -->
        <div class="cvcConfigBar">
            <input type="color" id="cvcPicker" class="cvcPicker" value="#4F46E5">
            <input type="text" id="cvcInput" class="cvcInput" value="#4F46E5" maxlength="7">

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Variable Name Prefix</span>
                <input type="text" id="cvcVarName" class="cvcVarNameInput" value="--color-primary" placeholder="--color-primary">
            </div>

            <button type="button" class="btn btn-light" id="cvcRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- 10-Step Scale Strip -->
        <div style="font-size: 13px; font-weight: 800; color: #334155; text-transform: uppercase; margin-bottom: 8px;">
            Generated 50–950 Design Scale
        </div>
        <div class="cvcScaleStrip" id="cvcScaleStrip">
            <!-- Rendered by JS -->
        </div>

        <!-- Export Tabs -->
        <div class="cvcTabsNav">
            <button type="button" class="cvcTabBtn active" data-tab="root">:root Single Color</button>
            <button type="button" class="cvcTabBtn" data-tab="scale">:root 50-900 Scale</button>
            <button type="button" class="cvcTabBtn" data-tab="channels">RGB / HSL Channels</button>
            <button type="button" class="cvcTabBtn" data-tab="tailwind">Tailwind Config (theme)</button>
            <button type="button" class="cvcTabBtn" data-tab="scss">SCSS / Sass Tokens</button>
        </div>

        <!-- Code Display Box -->
        <div class="cvcCodeBox">
            <pre class="cvcCodeText" id="cvcCodeText">:root {
  --color-primary: #4F46E5;
}</pre>
            <button type="button" class="cvcCopyBtn" id="cvcCopyBtn"><i class="fas fa-copy"></i> Copy</button>
        </div>

        <div class="cvcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #4f46e5;"></i> Why Use CSS Channels for Alpha Opacity?</h4>
            <ul class="cvcGuideList">
                <li><strong>Dynamic Alpha:</strong> Storing raw channel numbers (e.g. <code>--color-primary-rgb: 79, 70, 229;</code>) lets you inject arbitrary opacity via <code>rgba(var(--color-primary-rgb), 0.5)</code> anywhere in your stylesheets.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('cvcPicker');
    const input = document.getElementById('cvcInput');
    const varNameInput = document.getElementById('cvcVarName');
    const randomBtn = document.getElementById('cvcRandomBtn');
    const scaleStrip = document.getElementById('cvcScaleStrip');
    const tabBtns = document.querySelectorAll('.cvcTabBtn');
    const codeText = document.getElementById('cvcCodeText');
    const copyBtn = document.getElementById('cvcCopyBtn');

    let currentTab = 'root';

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 79, g: 70, b: 229 };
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

    function hslToHex(h, s, l) {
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
        return "#" + [Math.round(r*255), Math.round(g*255), Math.round(b*255)].map(x => x.toString(16).padStart(2, '0')).join('').toUpperCase();
    }

    function generateScale(h, s) {
        const weights = [50, 100, 200, 300, 400, 500, 600, 700, 800, 900];
        const lightness = [95, 90, 80, 70, 60, 50, 40, 30, 20, 12];
        return weights.map((w, i) => ({
            weight: w,
            hex: hslToHex(h, s, lightness[i])
        }));
    }

    function render() {
        let hex = input.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;

        let varName = varNameInput.value.trim();
        if (!varName.startsWith('--')) varName = '--' + varName;

        const rgb = hexToRgb(hex);
        const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
        const scale = generateScale(hsl.h, hsl.s);

        // Render Scale Strip
        scaleStrip.innerHTML = '';
        scale.forEach(step => {
            const el = document.createElement('div');
            el.className = 'cvcScaleStep';
            el.style.backgroundColor = step.hex;
            el.style.color = step.weight > 400 ? '#ffffff' : '#0f172a';
            el.textContent = step.weight;
            el.title = `${step.weight}: ${step.hex}`;
            scaleStrip.appendChild(el);
        });

        // Format tabs code
        if (currentTab === 'root') {
            codeText.textContent = `:root {\n  ${varName}: ${hex};\n  ${varName}-rgb: ${rgb.r}, ${rgb.g}, ${rgb.b};\n  ${varName}-hsl: ${hsl.h}deg ${hsl.s}% ${hsl.l}%;\n}`;
        } else if (currentTab === 'scale') {
            const scaleLines = scale.map(s => `  ${varName}-${s.weight}: ${s.hex};`).join('\n');
            codeText.textContent = `:root {\n${scaleLines}\n}`;
        } else if (currentTab === 'channels') {
            codeText.textContent = `/* CSS Variable Channels for Alpha Opacity */\n:root {\n  ${varName}-rgb: ${rgb.r}, ${rgb.g}, ${rgb.b};\n}\n\n/* Usage with dynamic opacity */\n.card {\n  background-color: rgba(var(${varName}-rgb), 0.75);\n  border: 1px solid rgba(var(${varName}-rgb), 0.2);\n}`;
        } else if (currentTab === 'tailwind') {
            const cleanName = varName.replace(/^--color-|^--/, '');
            const twEntries = scale.map(s => `        ${s.weight}: '${s.hex}',`).join('\n');
            codeText.textContent = `// tailwind.config.js\nmodule.exports = {\n  theme: {\n    extend: {\n      colors: {\n        '${cleanName}': {\n${twEntries}\n        }\n      }\n    }\n  }\n};`;
        } else if (currentTab === 'scss') {
            const scssLines = scale.map(s => `$${varName.replace(/^--/, '')}-${s.weight}: ${s.hex};`).join('\n');
            codeText.textContent = `// SCSS Palette Variables\n$${varName.replace(/^--/, '')}: ${hex};\n${scssLines}`;
        }
    }

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

    picker.addEventListener('input', function() {
        input.value = this.value.toUpperCase();
        render();
    });

    input.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker.value = this.value;
            render();
        }
    });

    varNameInput.addEventListener('input', render);

    randomBtn.addEventListener('click', function() {
        const hex = "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        input.value = picker.value = hex;
        render();
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied CSS Variables to clipboard!');
        });
    });

    render();
});
</script>
@endsection
