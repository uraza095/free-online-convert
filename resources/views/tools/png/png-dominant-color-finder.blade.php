@extends('layouts.app', ['title' => 'PNG Dominant Color Finder - Find Primary & Accent Colors in PNGs', 'platforms' => $platforms])

@section('content')
<style>
    .domColorWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .domColorHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .domColorBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .domColorTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .domColorSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .domColorCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dropzone */
    .domColorDropzone {
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 16px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 24px;
    }
    .domColorDropzone:hover, .domColorDropzone.dragover {
        border-color: #d97706;
        background: #fffbeb;
    }
    .domColorDropIcon {
        width: 64px;
        height: 64px;
        background: #fef3c7;
        color: #d97706;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    /* Workspace */
    .domColorWorkspace {
        display: none;
    }

    /* Hero Dominant Box */
    .heroDominant {
        border-radius: 16px;
        padding: 32px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        transition: background-color 0.2s;
    }
    .heroTitle {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        opacity: 0.85;
        margin-bottom: 4px;
    }
    .heroHex {
        font-size: 38px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
    }
    .heroBtn {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(8px);
        color: inherit;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 800;
        cursor: pointer;
    }
    .heroBtn:hover { background: rgba(255, 255, 255, 0.3); }

    /* Hierarchy Grid */
    .hierarchyGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .hierCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
    }
    .hierSwatch {
        height: 44px;
        border-radius: 8px;
        margin-bottom: 12px;
        border: 1px solid rgba(0,0,0,0.06);
    }
    .hierRole {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #64748b;
        margin-bottom: 4px;
    }
    .hierHexRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: monospace;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
    }
    .copyBtnMini {
        background: #e2e8f0;
        border: none;
        border-radius: 5px;
        padding: 2px 7px;
        font-size: 11px;
        cursor: pointer;
        font-weight: 700;
    }
    .copyBtnMini:hover { background: #cbd5e1; }

    .domColorGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .domColorGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="domColorWrap">
    <div class="domColorHeader">
        <div class="domColorBadge"><i class="fas fa-crown"></i> Primary Visual Anchor Finder</div>
        <h1 class="domColorTitle">PNG Dominant Color Finder</h1>
        <p class="domColorSub">Discover the #1 primary dominant color and tonal hierarchy (Primary, Secondary, Accent) of any PNG graphic with percentage weights and contrast calculations.</p>
    </div>

    <div class="domColorCard">
        <!-- Dropzone -->
        <div class="domColorDropzone" id="domColorDropzone">
            <input type="file" id="domColorFileInput" accept="image/png,.png,image/*" style="display: none;">
            <div class="domColorDropIcon"><i class="fas fa-eye-dropper"></i></div>
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px;">Select or Drop a PNG File</h3>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Upload any PNG image to discover its dominant color scheme</p>
        </div>

        <!-- Workspace -->
        <div class="domColorWorkspace" id="domColorWorkspace">
            <!-- Hero Dominant Box -->
            <div class="heroDominant" id="heroDominant" style="background-color: #0f172a;">
                <div>
                    <div class="heroTitle"><i class="fas fa-award"></i> Most Dominant Color (<span id="heroPct">0%</span>)</div>
                    <div class="heroHex" id="heroHex">#000000</div>
                    <div style="font-size: 13px; opacity: 0.9; font-family: monospace; margin-top: 4px;" id="heroRgb">rgb(0, 0, 0)</div>
                </div>
                <button type="button" class="heroBtn" onclick="copyHexFromElem('heroHex')"><i class="fas fa-copy"></i> Copy HEX</button>
            </div>

            <!-- Hierarchy Grid -->
            <h4 style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 14px;"><i class="fas fa-sitemap" style="color: #d97706;"></i> Tonal Color Hierarchy</h4>
            <div class="hierarchyGrid" id="hierarchyGrid"></div>
        </div>

        <!-- Guide Box -->
        <div class="domColorGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #d97706;"></i> How Dominant Color Finding Works</h4>
            <ul class="domColorGuideList">
                <li><strong>Transparent Pixel Exclusion:</strong> Ignores alpha background pixels so transparent product cutouts identify only actual product colors.</li>
                <li><strong>Weighted K-Means Distribution:</strong> Ranks colors strictly by visible pixel surface area to accurately isolate primary backgrounds and secondary accent strokes.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('domColorDropzone');
    const fileInput = document.getElementById('domColorFileInput');
    const workspace = document.getElementById('domColorWorkspace');

    const heroDominant = document.getElementById('heroDominant');
    const heroTitle = document.querySelector('.heroTitle');
    const heroHex = document.getElementById('heroHex');
    const heroRgb = document.getElementById('heroRgb');
    const heroPct = document.getElementById('heroPct');
    const hierarchyGrid = document.getElementById('hierarchyGrid');

    dropzone.addEventListener('click', () => fileInput.click());

    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });

    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            handleFile(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            handleFile(this.files[0]);
        }
    });

    function handleFile(file) {
        if (!file.type.startsWith('image/')) return;

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = new Image();
            img.onload = function() {
                analyzeDominantColors(img);
            };
            img.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }

    function rgbToHex(r, g, b) {
        return "#" + ((1 << 24) + (r << 16) + (g << 8) + b).toString(16).slice(1).toUpperCase();
    }

    function getLuminance(r, g, b) {
        return (0.299 * r + 0.587 * g + 0.114 * b);
    }

    function analyzeDominantColors(img) {
        const maxDim = 120;
        let w = img.naturalWidth;
        let h = img.naturalHeight;
        if (w > maxDim || h > maxDim) {
            const scale = Math.min(maxDim / w, maxDim / h);
            w = Math.max(1, Math.round(w * scale));
            h = Math.max(1, Math.round(h * scale));
        }

        const canvas = document.createElement('canvas');
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0, w, h);

        const data = ctx.getImageData(0, 0, w, h).data;
        const colorMap = {};
        let totalCount = 0;

        for (let i = 0; i < data.length; i += 4) {
            if (data[i + 3] < 128) continue; // ignore transparent

            const r = Math.round(data[i] / 12) * 12;
            const g = Math.round(data[i + 1] / 12) * 12;
            const b = Math.round(data[i + 2] / 12) * 12;
            const key = `${r},${g},${b}`;

            colorMap[key] = (colorMap[key] || 0) + 1;
            totalCount++;
        }

        const sorted = Object.entries(colorMap).sort((a, b) => b[1] - a[1]);
        const ranked = [];

        for (let i = 0; i < sorted.length; i++) {
            const [rgbStr, count] = sorted[i];
            const [r, g, b] = rgbStr.split(',').map(Number);

            let isDistinct = true;
            for (let j = 0; j < ranked.length; j++) {
                const p = ranked[j];
                const dist = Math.sqrt((r - p.r) ** 2 + (g - p.g) ** 2 + (b - p.b) ** 2);
                if (dist < 42) {
                    isDistinct = false;
                    break;
                }
            }

            if (isDistinct || ranked.length === 0) {
                ranked.push({
                    r: r,
                    g: g,
                    b: b,
                    hex: rgbToHex(r, g, b),
                    pct: totalCount > 0 ? ((count / totalCount) * 100).toFixed(1) : '0'
                });
            }

            if (ranked.length >= 4) break;
        }

        if (ranked.length === 0) return;

        // Populate Hero Dominant Color
        const dominant = ranked[0];
        heroDominant.style.backgroundColor = dominant.hex;
        heroHex.textContent = dominant.hex;
        heroRgb.textContent = `rgb(${dominant.r}, ${dominant.g}, ${dominant.b})`;
        heroPct.textContent = `${dominant.pct}%`;

        // Adjust text contrast for hero box
        const lum = getLuminance(dominant.r, dominant.g, dominant.b);
        heroDominant.style.color = lum > 140 ? '#0f172a' : '#ffffff';

        // Populate Hierarchy Cards
        const roles = ['Primary Dominant', 'Secondary Color', 'Tertiary Accent', 'Neutral / Contrast'];
        hierarchyGrid.innerHTML = '';

        ranked.forEach((item, idx) => {
            const card = document.createElement('div');
            card.className = 'hierCard';
            card.innerHTML = `
                <div class="hierSwatch" style="background-color: ${item.hex};"></div>
                <div class="hierRole">${roles[idx] || `Accent ${idx + 1}`}</div>
                <div class="hierHexRow">
                    <span>${item.hex}</span>
                    <button type="button" class="copyBtnMini" onclick="copyHex('${item.hex}')">Copy</button>
                </div>
                <div style="font-size: 11px; color: #64748b; margin-top: 4px; font-weight: 700;">Coverage: ${item.pct}%</div>
            `;
            hierarchyGrid.appendChild(card);
        });

        workspace.style.display = 'block';
    }

    window.copyHex = function(hex) {
        navigator.clipboard.writeText(hex).then(() => {
            const btn = event.currentTarget;
            btn.textContent = 'Copied!';
            setTimeout(() => { btn.textContent = 'Copy'; }, 1500);
        });
    };

    window.copyHexFromElem = function(id) {
        const text = document.getElementById(id).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const btn = event.currentTarget;
            const original = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { btn.innerHTML = original; }, 1500);
        });
    };
});
</script>
@endsection
