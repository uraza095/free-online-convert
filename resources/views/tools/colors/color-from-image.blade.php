@extends('layouts.app', ['title' => 'Color From Image - Generate Aesthetic Color Schemes from Photos', 'platforms' => $platforms])

@section('content')
<style>
    .cfiWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cfiHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cfiBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(244, 63, 94, 0.15) 100%);
        color: #e11d48;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cfiTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cfiSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cfiCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Drag & Drop Upload Zone */
    .cfiDropZone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        margin-bottom: 24px;
        transition: all 0.15s;
    }
    .cfiDropZone:hover {
        border-color: #e11d48;
        background: #fff1f2;
    }
    .cfiUploadIcon {
        font-size: 40px;
        color: #e11d48;
        margin-bottom: 12px;
    }

    /* Interactive Workspace */
    .cfiWorkspace {
        display: none;
        margin-bottom: 24px;
    }
    .cfiTopGrid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 20px;
        align-items: start;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .cfiTopGrid { grid-template-columns: 1fr; }
    }
    .cfiImgBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        background: #0f172a;
        text-align: center;
        max-height: 240px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .cfiImg {
        max-width: 100%;
        max-height: 240px;
        object-fit: contain;
        display: block;
    }

    /* Aesthetic Multi-Palette Grid */
    .cfiPalettesGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }
    @media (max-width: 640px) {
        .cfiPalettesGrid { grid-template-columns: 1fr; }
    }
    .cfiPalCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cfiPalCard:hover, .cfiPalCard.active {
        border-color: #e11d48;
        background: #ffffff;
        box-shadow: 0 4px 14px rgba(225, 29, 72, 0.08);
    }
    .cfiPalTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
    }
    .cfiPalBar {
        display: flex;
        height: 36px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,0.08);
    }
    .cfiPalSlice {
        flex: 1;
        height: 100%;
    }

    /* Live Card Mockup */
    .cfiSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cfiMockupBox {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        transition: background 0.3s;
    }
    .cfiMockupCard {
        max-width: 440px;
        margin: 0 auto;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    }

    /* Export Bar */
    .cfiExportBar {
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
    .cfiExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .cfiBtnSec {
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
    .cfiBtnSec:hover {
        border-color: #e11d48;
        color: #e11d48;
    }

    .cfiGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cfiGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cfiWrap">
    <div class="cfiHeader">
        <div class="cfiBadge"><i class="fas fa-wand-magic-sparkles"></i> Thematic Palette Synthesis</div>
        <h1 class="cfiTitle">Color From Image</h1>
        <p class="cfiSub">Instantly synthesize multiple stylized mood palettes (Vibrant, Muted, Pastel, Warm, Cool) from any photo with live UI card preview.</p>
    </div>

    <div class="cfiCard">
        <!-- Upload Zone -->
        <div class="cfiDropZone" id="cfiDropZone" onclick="document.getElementById('cfiFileInput').click()">
            <i class="fas fa-wand-magic-sparkles cfiUploadIcon"></i>
            <div style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Upload Image to Generate Color Schemes</div>
            <div style="font-size: 13px; color: #64748b;">Supports PNG, JPG, WEBP, and SVG (100% Client-Side Private)</div>
            <input type="file" id="cfiFileInput" accept="image/*" style="display: none;">
        </div>

        <!-- Workspace Container -->
        <div class="cfiWorkspace" id="cfiWorkspace">
            <div class="cfiTopGrid">
                <!-- Image Container -->
                <div class="cfiImgBox">
                    <img id="cfiImg" class="cfiImg" alt="Target Image">
                </div>

                <!-- 4 Mood Themes Grid -->
                <div class="cfiPalettesGrid" id="cfiPalettesGrid">
                    <!-- Rendered by JS -->
                </div>
            </div>

            <!-- Live Mockup Preview -->
            <div class="cfiSectionTitle">Live Selected Theme Mockup</div>
            <div class="cfiMockupBox" id="cfiMockupBox">
                <div class="cfiMockupCard" id="cfiMockupCard">
                    <span id="cfiMockBadge" style="font-size: 11px; font-weight: 800; text-transform: uppercase; padding: 4px 10px; border-radius: 99px; display: inline-block; margin-bottom: 12px;">Active Color Palette</span>
                    <h3 id="cfiMockTitle" style="margin: 0 0 8px; font-size: 18px; font-weight: 800;">Harmonious Photo Colorways</h3>
                    <p id="cfiMockBody" style="margin: 0 0 16px; font-size: 13.5px; line-height: 1.5;">This live interface card dynamically inherits the exact chromatic tones and background values generated from your image.</p>
                    <button type="button" id="cfiMockBtn" style="padding: 9px 18px; font-size: 13px; font-weight: 800; border-radius: 8px; border: none; cursor: pointer;">
                        Explore Palette
                    </button>
                </div>
            </div>

            <!-- Export Bar -->
            <div class="cfiExportBar">
                <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                    <i class="far fa-copy"></i> Click any theme card above to apply and export.
                </span>

                <div class="cfiExportBtns">
                    <button type="button" class="cfiBtnSec" id="cfiCopyAll">
                        <i class="far fa-copy"></i> Copy Active HEX
                    </button>
                    <button type="button" class="cfiBtnSec" id="cfiCopyCss">
                        <i class="fas fa-code"></i> CSS Variables
                    </button>
                    <button type="button" class="cfiBtnSec" id="cfiCopyTailwind">
                        <i class="fas fa-wind"></i> Tailwind Config
                    </button>
                </div>
            </div>
        </div>

        <div class="cfiGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #e11d48;"></i> Generating Themes from Images</h4>
            <ul class="cfiGuideList">
                <li><strong>Mood Segmentation:</strong> The algorithm categorizes sampled pixels by saturation and lightness to build distinct mood archetypes (e.g. high-saturation Vibrant vs soft low-saturation Muted).</li>
                <li><strong>Zero Server Transmission:</strong> Images are processed purely on your device's browser memory.</li>
            </ul>
        </div>
    </div>
</div>

<canvas id="cfiHiddenCanvas" style="display: none;"></canvas>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('cfiFileInput');
    const workspace = document.getElementById('cfiWorkspace');
    const imgEl = document.getElementById('cfiImg');
    const hiddenCanvas = document.getElementById('cfiHiddenCanvas');
    const palettesGrid = document.getElementById('cfiPalettesGrid');

    const mockupBox = document.getElementById('cfiMockupBox');
    const mockupCard = document.getElementById('cfiMockupCard');
    const mockBadge = document.getElementById('cfiMockBadge');
    const mockTitle = document.getElementById('cfiMockTitle');
    const mockBody = document.getElementById('cfiMockBody');
    const mockBtn = document.getElementById('cfiMockBtn');

    const copyAllBtn = document.getElementById('cfiCopyAll');
    const copyCssBtn = document.getElementById('cfiCopyCss');
    const copyTailwindBtn = document.getElementById('cfiCopyTailwind');

    let loadedImage = null;
    let generatedThemes = {};
    let activeThemeKey = 'vibrant';

    fileInput.addEventListener('change', function(e) {
        if (!e.target.files.length) return;
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(evt) {
            const img = new Image();
            img.onload = function() {
                loadedImage = img;
                imgEl.src = img.src;
                generateColorThemes();
                workspace.style.display = 'block';
            };
            img.src = evt.target.result;
        };
        reader.readAsDataURL(file);
    });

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

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function generateColorThemes() {
        const maxDim = 150;
        const scale = Math.min(1, maxDim / Math.max(loadedImage.width, loadedImage.height));
        const w = Math.max(1, Math.round(loadedImage.width * scale));
        const h = Math.max(1, Math.round(loadedImage.height * scale));

        hiddenCanvas.width = w;
        hiddenCanvas.height = h;
        const ctx = hiddenCanvas.getContext('2d');
        ctx.drawImage(loadedImage, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h).data;
        const pixels = [];

        for (let i = 0; i < imgData.length; i += 4) {
            if (imgData[i + 3] < 128) continue;
            const r = imgData[i], g = imgData[i + 1], b = imgData[i + 2];
            const hsl = rgbToHsl(r, g, b);
            pixels.push({ r, g, b, h: hsl.h, s: hsl.s, l: hsl.l, hex: rgbToHex(r, g, b) });
        }

        // Generate 4 Mood Themes
        const vibrantPixels = [...pixels].sort((a, b) => b.s - a.s);
        const mutedPixels = [...pixels].sort((a, b) => a.s - b.s);
        const pastelPixels = [...pixels].filter(p => p.l >= 65 && p.s >= 25 && p.s <= 75);
        const warmCoolPixels = [...pixels].sort((a, b) => (Math.abs(a.h - 30) - Math.abs(b.h - 30)));

        function pickDistinct(arr, count = 5) {
            const result = [];
            for (const p of arr) {
                if (result.length >= count) break;
                const distinct = result.every(r => {
                    return Math.sqrt(Math.pow(r.r - p.r, 2) + Math.pow(r.g - p.g, 2) + Math.pow(r.b - p.b, 2)) > 35;
                });
                if (distinct || result.length === 0) result.push(p);
            }
            while (result.length < count && arr.length > result.length) {
                result.push(arr[result.length]);
            }
            return result.map(p => p.hex);
        }

        generatedThemes = {
            vibrant: { name: 'Vibrant & Saturated', colors: pickDistinct(vibrantPixels) },
            muted: { name: 'Muted & Minimal', colors: pickDistinct(mutedPixels) },
            pastel: { name: 'Soft Pastel Aesthetic', colors: pickDistinct(pastelPixels.length >= 5 ? pastelPixels : vibrantPixels) },
            warm: { name: 'Warm & Earthy Tones', colors: pickDistinct(warmCoolPixels) }
        };

        renderThemes();
        applyTheme('vibrant');
    }

    function renderThemes() {
        palettesGrid.innerHTML = Object.keys(generatedThemes).map(key => {
            const theme = generatedThemes[key];
            const isActive = key === activeThemeKey ? 'active' : '';
            return `
                <div class="cfiPalCard ${isActive}" onclick="selectTheme('${key}')">
                    <div class="cfiPalTitle">
                        <span>${theme.name}</span>
                    </div>
                    <div class="cfiPalBar">
                        ${theme.colors.map(c => `<div class="cfiPalSlice" style="background: ${c};" title="${c}"></div>`).join('')}
                    </div>
                </div>
            `;
        }).join('');
    }

    window.selectTheme = function(key) {
        activeThemeKey = key;
        renderThemes();
        applyTheme(key);
    };

    function applyTheme(key) {
        const theme = generatedThemes[key];
        if (!theme || !theme.colors.length) return;

        const colors = theme.colors;
        const bg = colors[0];
        const cardBg = colors[1] || '#ffffff';
        const brand = colors[2] || '#0f172a';
        const accent = colors[3] || '#e11d48';

        mockupBox.style.background = bg + '18';
        mockupCard.style.background = cardBg;
        
        mockBadge.style.background = accent + '20';
        mockBadge.style.color = accent;
        mockTitle.style.color = brand;
        mockBody.style.color = brand + 'CC';
        mockBtn.style.background = accent;
        mockBtn.style.color = '#ffffff';
    }

    copyAllBtn.addEventListener('click', function() {
        const theme = generatedThemes[activeThemeKey];
        if (theme) {
            const str = theme.colors.join(', ');
            navigator.clipboard.writeText(str).then(() => {
                const orig = copyAllBtn.innerHTML;
                copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
            });
        }
    });

    copyCssBtn.addEventListener('click', function() {
        const theme = generatedThemes[activeThemeKey];
        if (theme) {
            let str = `:root {\n  /* Theme: ${theme.name} */\n`;
            theme.colors.forEach((c, i) => {
                str += `  --color-${activeThemeKey}-${i + 1}: ${c};\n`;
            });
            str += "}";
            navigator.clipboard.writeText(str).then(() => {
                const orig = copyCssBtn.innerHTML;
                copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
            });
        }
    });

    copyTailwindBtn.addEventListener('click', function() {
        const theme = generatedThemes[activeThemeKey];
        if (theme) {
            let str = `colors: {\n  '${activeThemeKey}': {\n`;
            theme.colors.forEach((c, i) => {
                str += `    '${i + 1}': '${c}',\n`;
            });
            str += "  }\n}";
            navigator.clipboard.writeText(str).then(() => {
                const orig = copyTailwindBtn.innerHTML;
                copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
            });
        }
    });
});
</script>
@endsection
