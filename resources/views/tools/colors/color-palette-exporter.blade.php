@extends('layouts.app', ['title' => 'Color Palette Exporter - Export to PNG, SVG, CSS, Tailwind & JSON', 'platforms' => $platforms])

@section('content')
<style>
    .cpeWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cpeHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cpeBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cpeTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cpeSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cpeCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Live Palette Swatches Bar */
    .cpePaletteStrip {
        display: flex;
        height: 100px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid rgba(0,0,0,0.08);
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .cpeStripItem {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        align-items: center;
        padding-bottom: 10px;
        font-family: monospace;
        font-weight: 800;
        font-size: 12px;
        transition: flex 0.2s;
        cursor: pointer;
    }
    .cpeStripItem:hover {
        flex: 1.3;
    }

    /* Swatches Manager Grid */
    .cpeSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cpeGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .cpeColorCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
    }
    .cpeColorCard:hover {
        background: #ffffff;
        border-color: #cbd5e1;
    }
    .cpeColorChip {
        width: 100%;
        height: 50px;
        border-radius: 8px;
        margin-bottom: 8px;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .cpeHexInput {
        width: 100%;
        text-align: center;
        font-size: 12px;
        font-weight: 800;
        font-family: monospace;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 4px;
        color: #0f172a;
        outline: none;
    }
    .cpeRemoveBtn {
        position: absolute;
        top: 6px;
        right: 6px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: rgba(0,0,0,0.5);
        color: #ffffff;
        border: none;
        font-size: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        opacity: 0;
        transition: opacity 0.15s;
    }
    .cpeColorCard:hover .cpeRemoveBtn { opacity: 1; }

    /* Actions Bar */
    .cpeActionsBar {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 20px;
        margin-bottom: 24px;
    }

    /* Multi-Tab Code Export */
    .cpeTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .cpeTabBtn {
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        font-size: 12px;
        font-weight: 800;
        color: #64748b;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cpeTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .cpeCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .cpeCodeText {
        color: #93c5fd;
        font-family: monospace;
        font-size: 12.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .cpeCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #93c5fd;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .cpeCopyBtn:hover { opacity: 0.9; }

    /* Download Buttons Grid */
    .cpeDownloadGrid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 12px;
    }
    .cpeDownloadBtn {
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cpeDownloadBtn:hover {
        background: #ffffff;
        border-color: #2563eb;
        color: #2563eb;
        transform: translateY(-2px);
    }
</style>

<div class="cpeWrap">
    <div class="cpeHeader">
        <div class="cpeBadge"><i class="fas fa-file-export"></i> Omnichannel Palette Exporter</div>
        <h1 class="cpeTitle">Color Palette Exporter</h1>
        <p class="cpeSub">Export your color palettes into any developer format, image swatches (PNG / SVG), design tokens, or mobile frameworks (Flutter, Swift, Android).</p>
    </div>

    <div class="cpeCard">
        <!-- Palette Strip View -->
        <div class="cpePaletteStrip" id="cpePaletteStrip"></div>

        <!-- Actions Bar -->
        <div class="cpeActionsBar">
            <div style="display: flex; gap: 8px; align-items: center;">
                <input type="color" id="cpeAddPicker" style="width: 40px; height: 36px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;" value="#2563EB">
                <button type="button" class="btn btn-sm btn-primary" id="cpeAddBtn" style="background: #2563eb; font-weight: 800; font-size: 12.5px; border-radius: 8px; padding: 7px 16px;">
                    <i class="fas fa-plus"></i> Add Color
                </button>
            </div>

            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn btn-sm btn-light" id="cpeRandBtn" style="font-weight: 800; font-size: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                    <i class="fas fa-random"></i> Randomize
                </button>
                <button type="button" class="btn btn-sm btn-light" id="cpeResetBtn" style="font-weight: 800; font-size: 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                    Reset
                </button>
            </div>
        </div>

        <!-- Swatches Manager Grid -->
        <div class="cpeSectionTitle">Palette Colors (<span id="cpeCount">0</span>)</div>
        <div class="cpeGrid" id="cpeGrid"></div>

        <!-- Code Exporters Tabs -->
        <div class="cpeSectionTitle">Code & Token Exports</div>
        <div class="cpeTabsNav">
            <button type="button" class="cpeTabBtn active" data-tab="css">CSS Variables</button>
            <button type="button" class="cpeTabBtn" data-tab="tailwind">Tailwind Config</button>
            <button type="button" class="cpeTabBtn" data-tab="scss">SCSS Map</button>
            <button type="button" class="cpeTabBtn" data-tab="json">Tokens JSON</button>
            <button type="button" class="cpeTabBtn" data-tab="flutter">Flutter Dart</button>
            <button type="button" class="cpeTabBtn" data-tab="swift">Swift / iOS</button>
            <button type="button" class="cpeTabBtn" data-tab="android">Android XML</button>
        </div>

        <!-- Code Display Box -->
        <div class="cpeCodeBox">
            <pre class="cpeCodeText" id="cpeCodeText">// Exported Code</pre>
            <button type="button" class="cpeCopyBtn" id="cpeCopyBtn"><i class="fas fa-copy"></i> Copy Code</button>
        </div>

        <!-- File Download Buttons -->
        <div class="cpeSectionTitle">Download Palette Files</div>
        <div class="cpeDownloadGrid">
            <button type="button" class="cpeDownloadBtn" id="dlPngBtn">
                <i class="fas fa-file-image" style="color: #2563eb; font-size: 18px;"></i>
                <span>Download PNG Swatch</span>
            </button>
            <button type="button" class="cpeDownloadBtn" id="dlSvgBtn">
                <i class="fas fa-bezier-curve" style="color: #ea580c; font-size: 18px;"></i>
                <span>Download SVG Vector</span>
            </button>
            <button type="button" class="cpeDownloadBtn" id="dlJsonBtn">
                <i class="fas fa-file-code" style="color: #10b981; font-size: 18px;"></i>
                <span>Download JSON Tokens</span>
            </button>
            <button type="button" class="cpeDownloadBtn" id="dlCssBtn">
                <i class="fab fa-css3-alt" style="color: #6366f1; font-size: 18px;"></i>
                <span>Download CSS File</span>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let colors = ['#3B82F6', '#6366F1', '#EC4899', '#F59E0B', '#10B981'];

    const strip = document.getElementById('cpePaletteStrip');
    const grid = document.getElementById('cpeGrid');
    const count = document.getElementById('cpeCount');

    const addPicker = document.getElementById('cpeAddPicker');
    const addBtn = document.getElementById('cpeAddBtn');
    const randBtn = document.getElementById('cpeRandBtn');
    const resetBtn = document.getElementById('cpeResetBtn');

    const tabBtns = document.querySelectorAll('.cpeTabBtn');
    const codeText = document.getElementById('cpeCodeText');
    const copyBtn = document.getElementById('cpeCopyBtn');

    const dlPngBtn = document.getElementById('dlPngBtn');
    const dlSvgBtn = document.getElementById('dlSvgBtn');
    const dlJsonBtn = document.getElementById('dlJsonBtn');
    const dlCssBtn = document.getElementById('dlCssBtn');

    let currentTab = 'css';

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 0, g: 0, b: 0 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function isLight(hex) {
        const rgb = hexToRgb(hex);
        return (0.2126 * rgb.r + 0.7152 * rgb.g + 0.0722 * rgb.b) > 128;
    }

    function render() {
        count.textContent = colors.length;

        // Strip
        strip.innerHTML = '';
        colors.forEach(hex => {
            const item = document.createElement('div');
            item.className = 'cpeStripItem';
            item.style.backgroundColor = hex;
            item.style.color = isLight(hex) ? '#0F172A' : '#FFFFFF';
            item.textContent = hex;
            strip.appendChild(item);
        });

        // Grid
        grid.innerHTML = '';
        colors.forEach((hex, idx) => {
            const card = document.createElement('div');
            card.className = 'cpeColorCard';
            card.innerHTML = `
                <button type="button" class="cpeRemoveBtn" data-idx="${idx}">&times;</button>
                <div class="cpeColorChip" style="background-color: ${hex};"></div>
                <input type="text" class="cpeHexInput" value="${hex}" data-idx="${idx}" maxlength="7">
            `;
            grid.appendChild(card);
        });

        // Code
        if (currentTab === 'css') {
            const lines = colors.map((c, i) => `  --color-${i + 1}: ${c};`).join('\n');
            codeText.textContent = `:root {\n${lines}\n}`;
        } else if (currentTab === 'tailwind') {
            const lines = colors.map((c, i) => `        'palette-${i + 1}': '${c}',`).join('\n');
            codeText.textContent = `// tailwind.config.js\nmodule.exports = {\n  theme: {\n    extend: {\n      colors: {\n${lines}\n      }\n    }\n  }\n};`;
        } else if (currentTab === 'scss') {
            const lines = colors.map((c, i) => `  "color-${i + 1}": ${c},`).join('\n');
            codeText.textContent = `$theme-palette: (\n${lines}\n);`;
        } else if (currentTab === 'json') {
            const tokens = {};
            colors.forEach((c, i) => {
                tokens[`color_${i + 1}`] = { value: c, type: "color" };
            });
            codeText.textContent = JSON.stringify({ palette: tokens }, null, 2);
        } else if (currentTab === 'flutter') {
            const lines = colors.map((c, i) => `  static const Color color${i + 1} = Color(0xFF${c.replace('#', '')});`).join('\n');
            codeText.textContent = `import 'package:flutter/material.dart';\n\nclass AppColors {\n${lines}\n}`;
        } else if (currentTab === 'swift') {
            const lines = colors.map((c, i) => {
                const rgb = hexToRgb(c);
                return `    static let color${i + 1} = Color(red: ${(rgb.r/255).toFixed(3)}, green: ${(rgb.g/255).toFixed(3)}, blue: ${(rgb.b/255).toFixed(3)})`;
            }).join('\n');
            codeText.textContent = `import SwiftUI\n\nextension Color {\n${lines}\n}`;
        } else if (currentTab === 'android') {
            const lines = colors.map((c, i) => `    <color name="palette_color_${i + 1}">${c}</color>`).join('\n');
            codeText.textContent = `<` + `?xml version="1.0" encoding="utf-8"?>\n<resources>\n${lines}\n</resources>`;
        }
    }

    addBtn.addEventListener('click', function() {
        colors.push(addPicker.value.toUpperCase());
        render();
    });

    randBtn.addEventListener('click', function() {
        colors = [];
        const num = 4 + Math.floor(Math.random() * 3);
        for (let i = 0; i < num; i++) {
            colors.push('#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase());
        }
        render();
    });

    resetBtn.addEventListener('click', function() {
        colors = ['#3B82F6', '#6366F1', '#EC4899', '#F59E0B', '#10B981'];
        render();
    });

    grid.addEventListener('click', function(e) {
        if (e.target.classList.contains('cpeRemoveBtn')) {
            const idx = parseInt(e.target.dataset.idx, 10);
            if (colors.length > 2) {
                colors.splice(idx, 1);
                render();
            } else {
                alert('Palette must contain at least 2 colors.');
            }
        }
    });

    grid.addEventListener('input', function(e) {
        if (e.target.classList.contains('cpeHexInput')) {
            const val = e.target.value.trim().toUpperCase();
            if (/^#[0-9A-Fa-f]{6}$/.test(val)) {
                const idx = parseInt(e.target.dataset.idx, 10);
                colors[idx] = val;
                render();
            }
        }
    });

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied code to clipboard!');
        });
    });

    // File Downloads
    dlJsonBtn.addEventListener('click', function() {
        const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(colors, null, 2));
        const a = document.createElement('a');
        a.setAttribute("href", dataStr);
        a.setAttribute("download", "palette.json");
        a.click();
    });

    dlCssBtn.addEventListener('click', function() {
        const lines = colors.map((c, i) => `  --color-${i + 1}: ${c};`).join('\n');
        const cssContent = `:root {\n${lines}\n}`;
        const dataStr = "data:text/css;charset=utf-8," + encodeURIComponent(cssContent);
        const a = document.createElement('a');
        a.setAttribute("href", dataStr);
        a.setAttribute("download", "palette.css");
        a.click();
    });

    dlSvgBtn.addEventListener('click', function() {
        const width = colors.length * 100;
        const rects = colors.map((c, i) => `<rect x="${i * 100}" y="0" width="100" height="150" fill="${c}" /><text x="${i * 100 + 50}" y="130" font-family="monospace" font-size="12" font-weight="bold" fill="${isLight(c)?'#000':'#FFF'}" text-anchor="middle">${c}</text>`).join('');
        const svgContent = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${width} 150" width="${width}" height="150">${rects}</svg>`;
        const dataStr = "data:image/svg+xml;charset=utf-8," + encodeURIComponent(svgContent);
        const a = document.createElement('a');
        a.setAttribute("href", dataStr);
        a.setAttribute("download", "palette.svg");
        a.click();
    });

    dlPngBtn.addEventListener('click', function() {
        const canvas = document.createElement('canvas');
        canvas.width = colors.length * 140;
        canvas.height = 200;
        const ctx = canvas.getContext('2d');

        colors.forEach((c, i) => {
            ctx.fillStyle = c;
            ctx.fillRect(i * 140, 0, 140, 200);

            ctx.fillStyle = isLight(c) ? '#0F172A' : '#FFFFFF';
            ctx.font = 'bold 14px monospace';
            ctx.textAlign = 'center';
            ctx.fillText(c, i * 140 + 70, 180);
        });

        const a = document.createElement('a');
        a.download = 'palette.png';
        a.href = canvas.toDataURL('image/png');
        a.click();
    });

    render();
});
</script>
@endsection
