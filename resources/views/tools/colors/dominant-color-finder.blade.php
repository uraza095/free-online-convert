@extends('layouts.app', ['title' => 'Dominant Color Finder - Detect Primary & Accent Colors in Images', 'platforms' => $platforms])

@section('content')
<style>
    .dcfWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .dcfHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .dcfBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .dcfTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .dcfSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .dcfCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Drag & Drop Upload Zone */
    .dcfDropZone {
        border: 2px dashed #cbd5e1;
        border-radius: 16px;
        padding: 36px 20px;
        text-align: center;
        background: #f8fafc;
        cursor: pointer;
        margin-bottom: 24px;
        transition: all 0.15s;
    }
    .dcfDropZone:hover {
        border-color: #0284c7;
        background: #f0f9ff;
    }
    .dcfUploadIcon {
        font-size: 40px;
        color: #0284c7;
        margin-bottom: 12px;
    }

    /* Display Workspace */
    .dcfWorkspace {
        display: none;
        margin-bottom: 24px;
    }
    .dcfHeroGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        align-items: stretch;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .dcfHeroGrid { grid-template-columns: 1fr; }
    }
    .dcfImgBox {
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        background: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        max-height: 320px;
    }
    .dcfImg {
        max-width: 100%;
        max-height: 320px;
        object-fit: contain;
        display: block;
    }

    /* Primary Dominant Hero Card */
    .dcfDominantHero {
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: #ffffff;
        box-shadow: 0 10px 30px rgba(0,0,0,0.12);
        transition: all 0.2s;
    }
    .dcfHeroBadge {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
        align-self: flex-start;
        letter-spacing: 0.04em;
    }
    .dcfHeroHex {
        font-size: 32px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
        margin: 12px 0 4px;
    }
    .dcfHeroSub {
        font-size: 13.5px;
        font-weight: 700;
        opacity: 0.9;
    }

    /* Breakdown List */
    .dcfSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .dcfListGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }
    .dcfListCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .dcfListCard:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    }
    .dcfListSwatch {
        height: 65px;
        width: 100%;
    }
    .dcfListMeta {
        padding: 10px;
        text-align: center;
    }
    .dcfListHex {
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
    }
    .dcfListRank {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        margin-top: 2px;
    }

    /* Export Bar */
    .dcfExportBar {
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
    .dcfExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .dcfBtnSec {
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
    .dcfBtnSec:hover {
        border-color: #0284c7;
        color: #0284c7;
    }

    .dcfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .dcfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="dcfWrap">
    <div class="dcfHeader">
        <div class="dcfBadge"><i class="fas fa-crown"></i> Primary Color Weight Identifier</div>
        <h1 class="dcfTitle">Dominant Color Finder</h1>
        <p class="dcfSub">Find the single most dominant color and ranking secondary accent tones in any picture with precise statistical percentage weighting.</p>
    </div>

    <div class="dcfCard">
        <!-- Upload Zone -->
        <div class="dcfDropZone" id="dcfDropZone" onclick="document.getElementById('dcfFileInput').click()">
            <i class="fas fa-crown dcfUploadIcon"></i>
            <div style="font-size: 16px; font-weight: 800; color: #0f172a; margin-bottom: 4px;">Upload Image to Find Dominant Color</div>
            <div style="font-size: 13px; color: #64748b;">JPG, PNG, WEBP, and SVG formats supported (100% Private, Client-Side)</div>
            <input type="file" id="dcfFileInput" accept="image/*" style="display: none;">
        </div>

        <!-- Workspace Container -->
        <div class="dcfWorkspace" id="dcfWorkspace">
            <div class="dcfHeroGrid">
                <!-- Image Container -->
                <div class="dcfImgBox">
                    <img id="dcfImg" class="dcfImg" alt="Target Image">
                </div>

                <!-- Primary Dominant Card -->
                <div class="dcfDominantHero" id="dcfDominantHero">
                    <div>
                        <span class="dcfHeroBadge" id="dcfHeroBadge">#1 Primary Dominant Color</span>
                        <div class="dcfHeroHex" id="dcfHeroHex">#3B82F6</div>
                        <div class="dcfHeroSub" id="dcfHeroSub">Accounts for 42% of image surface area</div>
                    </div>

                    <div style="margin-top: 16px;">
                        <button type="button" class="btn btn-light" id="dcfCopyHeroBtn" style="padding: 8px 16px; font-weight: 800; font-size: 12.5px; border-radius: 8px; border: none; cursor: pointer;">
                            <i class="far fa-copy"></i> Copy Dominant HEX
                        </button>
                    </div>
                </div>
            </div>

            <!-- Secondary Ranked Colors Grid -->
            <div class="dcfSectionTitle">Ranked Secondary & Accent Colors</div>
            <div class="dcfListGrid" id="dcfListGrid">
                <!-- Rendered by JS -->
            </div>

            <!-- Export Bar -->
            <div class="dcfExportBar">
                <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                    <i class="far fa-copy"></i> Click any rank card to copy HEX.
                </span>

                <div class="dcfExportBtns">
                    <button type="button" class="dcfBtnSec" id="dcfCopyAll">
                        <i class="far fa-copy"></i> Copy All HEX
                    </button>
                    <button type="button" class="dcfBtnSec" id="dcfCopyCss">
                        <i class="fas fa-code"></i> CSS Variables
                    </button>
                    <button type="button" class="dcfBtnSec" id="dcfCopyTailwind">
                        <i class="fas fa-wind"></i> Tailwind Config
                    </button>
                </div>
            </div>
        </div>

        <div class="dcfGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Applications of Dominant Colors</h4>
            <ul class="dcfGuideList">
                <li><strong>Adaptive Backgrounds:</strong> Use the primary dominant color as a frosted blurred container backdrop for cards, banners, and media players (similar to Spotify and Apple Music).</li>
                <li><strong>Brand Accent Alignment:</strong> Automatically extract thematic accent colors from hero photography for button and badge styling.</li>
            </ul>
        </div>
    </div>
</div>

<canvas id="dcfHiddenCanvas" style="display: none;"></canvas>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('dcfFileInput');
    const workspace = document.getElementById('dcfWorkspace');
    const imgEl = document.getElementById('dcfImg');
    const hiddenCanvas = document.getElementById('dcfHiddenCanvas');

    const dominantHero = document.getElementById('dcfDominantHero');
    const heroBadge = document.getElementById('dcfHeroBadge');
    const heroHex = document.getElementById('dcfHeroHex');
    const heroSub = document.getElementById('dcfHeroSub');
    const copyHeroBtn = document.getElementById('dcfCopyHeroBtn');

    const listGrid = document.getElementById('dcfListGrid');
    const copyAllBtn = document.getElementById('dcfCopyAll');
    const copyCssBtn = document.getElementById('dcfCopyCss');
    const copyTailwindBtn = document.getElementById('dcfCopyTailwind');

    let loadedImage = null;
    let rankedColors = [];

    fileInput.addEventListener('change', function(e) {
        if (!e.target.files.length) return;
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function(evt) {
            const img = new Image();
            img.onload = function() {
                loadedImage = img;
                imgEl.src = img.src;
                analyzeImage();
                workspace.style.display = 'block';
            };
            img.src = evt.target.result;
        };
        reader.readAsDataURL(file);
    });

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function analyzeImage() {
        const maxDim = 150;
        const scale = Math.min(1, maxDim / Math.max(loadedImage.width, loadedImage.height));
        const w = Math.max(1, Math.round(loadedImage.width * scale));
        const h = Math.max(1, Math.round(loadedImage.height * scale));

        hiddenCanvas.width = w;
        hiddenCanvas.height = h;
        const ctx = hiddenCanvas.getContext('2d');
        ctx.drawImage(loadedImage, 0, 0, w, h);

        const imgData = ctx.getImageData(0, 0, w, h).data;
        const buckets = {};
        let total = 0;

        for (let i = 0; i < imgData.length; i += 4) {
            if (imgData[i + 3] < 128) continue;
            const r = Math.round(imgData[i] / 20) * 20;
            const g = Math.round(imgData[i + 1] / 20) * 20;
            const b = Math.round(imgData[i + 2] / 20) * 20;
            const key = `${r},${g},${b}`;
            buckets[key] = (buckets[key] || 0) + 1;
            total++;
        }

        const sorted = Object.keys(buckets).map(k => {
            const [r, g, b] = k.split(',').map(Number);
            return { r, g, b, count: buckets[k], pct: Math.round((buckets[k] / total) * 100) };
        }).sort((a, b) => b.count - a.count);

        rankedColors = [];
        for (const item of sorted) {
            if (rankedColors.length >= 6) break;
            const isDistinct = rankedColors.every(rc => {
                const dist = Math.sqrt(Math.pow(rc.r - item.r, 2) + Math.pow(rc.g - item.g, 2) + Math.pow(rc.b - item.b, 2));
                return dist > 40;
            });
            if (isDistinct || rankedColors.length === 0) {
                rankedColors.push({
                    r: item.r,
                    g: item.g,
                    b: item.b,
                    pct: Math.max(5, item.pct),
                    hex: rgbToHex(item.r, item.g, item.b)
                });
            }
        }

        if (rankedColors.length > 0) {
            const primary = rankedColors[0];
            const yiq = ((primary.r * 299) + (primary.g * 587) + (primary.b * 114)) / 1000;
            const textCol = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.1)' : 'rgba(255,255,255,0.2)';

            dominantHero.style.background = primary.hex;
            dominantHero.style.color = textCol;
            heroBadge.style.background = badgeBg;
            heroHex.textContent = primary.hex;
            heroSub.textContent = `Accounts for ~${primary.pct}% of overall color weight`;

            // Render remaining in list
            const secondaries = rankedColors.slice(1);
            listGrid.innerHTML = secondaries.map((col, idx) => {
                return `
                    <div class="dcfListCard" onclick="copyCardHex('${col.hex}', this)">
                        <div class="dcfListSwatch" style="background: ${col.hex};"></div>
                        <div class="dcfListMeta">
                            <div class="dcfListHex">${col.hex}</div>
                            <div class="dcfListRank">#${idx + 2} Accent (${col.pct}%)</div>
                        </div>
                    </div>
                `;
            }).join('');
        }
    }

    window.copyCardHex = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = el.querySelector('.dcfListHex');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyHeroBtn.addEventListener('click', function() {
        if (rankedColors.length > 0) {
            navigator.clipboard.writeText(rankedColors[0].hex).then(() => {
                const orig = copyHeroBtn.innerHTML;
                copyHeroBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
                setTimeout(() => { copyHeroBtn.innerHTML = orig; }, 1200);
            });
        }
    });

    copyAllBtn.addEventListener('click', function() {
        const str = rankedColors.map(c => c.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        rankedColors.forEach((c, i) => {
            str += `  --color-dominant-${i + 1}: ${c.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  dominant: {\n";
        rankedColors.forEach((c, i) => {
            str += `    '${i + 1}': '${c.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });
});
</script>
@endsection
