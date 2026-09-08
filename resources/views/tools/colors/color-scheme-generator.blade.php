@extends('layouts.app', ['title' => 'Color Scheme Generator - Create Cohesive UI & Web Design Schemes', 'platforms' => $platforms])

@section('content')
<style>
    .csgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .csgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .csgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .csgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .csgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .csgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Controls Bar */
    .csgControlBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .csgControlGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .csgSelect {
        padding: 9px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        outline: none;
        background: #fff;
    }
    .csgSelect:focus { border-color: #059669; }

    .csgGenBtn {
        height: 40px;
        padding: 0 18px;
        border-radius: 8px;
        border: none;
        background: #059669;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
        transition: all 0.15s;
    }
    .csgGenBtn:hover {
        background: #047857;
        transform: translateY(-1px);
    }

    /* Scheme 5-Column Display */
    .csgSchemeGrid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        height: 260px;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 24px;
        border: 1px solid rgba(0,0,0,0.08);
        box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    @media (max-width: 768px) {
        .csgSchemeGrid { grid-template-columns: 1fr; height: 500px; }
    }
    .csgColumn {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 20px 16px;
        position: relative;
        transition: flex 0.2s, transform 0.2s;
    }
    .csgColTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .csgRoleBadge {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 4px 8px;
        border-radius: 6px;
        letter-spacing: 0.04em;
    }
    .csgLockBtn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: none;
        background: rgba(255,255,255,0.2);
        color: inherit;
        cursor: pointer;
        display: grid;
        place-items: center;
        font-size: 13px;
        transition: all 0.15s;
    }
    .csgLockBtn:hover {
        background: rgba(255,255,255,0.35);
    }
    .csgLockBtn.locked {
        background: #0f172a;
        color: #ffffff;
    }
    .csgColBottom {
        cursor: pointer;
    }
    .csgHexVal {
        font-size: 20px;
        font-weight: 800;
        font-family: monospace;
        letter-spacing: -0.02em;
    }
    .csgHslVal {
        font-size: 11.5px;
        font-weight: 700;
        opacity: 0.85;
    }

    /* Curated Themes Bar */
    .csgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .csgThemesGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .csgThemesGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .csgThemeCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        background: #f8fafc;
        cursor: pointer;
        transition: all 0.15s;
    }
    .csgThemeCard:hover {
        border-color: #059669;
        transform: translateY(-2px);
        background: #ffffff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }
    .csgThemeName {
        font-size: 12.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
    }
    .csgThemeStrip {
        display: flex;
        height: 18px;
        border-radius: 6px;
        overflow: hidden;
    }
    .csgThemeSlice {
        flex: 1;
        height: 100%;
    }

    /* UI Website Mockup Preview */
    .csgMockupBox {
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e2e8f0;
    }
    .csgMockupHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid rgba(0,0,0,0.08);
    }
    .csgMockupBody {
        display: grid;
        grid-template-columns: 1fr 200px;
        gap: 20px;
        align-items: center;
    }
    @media (max-width: 680px) {
        .csgMockupBody { grid-template-columns: 1fr; }
    }

    /* Export Bar */
    .csgExportBar {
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
    .csgExportBtns {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    .csgBtnSec {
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
    .csgBtnSec:hover {
        border-color: #059669;
        color: #059669;
    }

    .csgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .csgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="csgWrap">
    <div class="csgHeader">
        <div class="csgBadge"><i class="fas fa-swatchbook"></i> 5-Tone Design System Engine</div>
        <h1 class="csgTitle">Color Scheme Generator</h1>
        <p class="csgSub">Create stunning, balanced 5-color schemes for web apps, branding, and interfaces. Lock favorite colors, switch mood themes, or press <kbd style="background:#e2e8f0; padding:2px 6px; border-radius:4px; font-weight:700; font-size:11px;">Spacebar</kbd> to generate.</p>
    </div>

    <div class="csgCard">
        <!-- Control Bar -->
        <div class="csgControlBar">
            <div class="csgControlGroup">
                <label style="font-size: 13px; font-weight: 800; color: #475569;">Mood Style:</label>
                <select id="csgMoodSelect" class="csgSelect">
                    <option value="modern" selected>Tech Modern</option>
                    <option value="vibrant">Vibrant & Punchy</option>
                    <option value="pastel">Soft Pastels</option>
                    <option value="warm">Warm Terracotta</option>
                    <option value="luxury">Luxury Emerald</option>
                    <option value="cyber">Cyberpunk Neon</option>
                    <option value="earthy">Earthy Nature</option>
                </select>
            </div>

            <button type="button" class="csgGenBtn" id="csgGenBtn">
                <i class="fas fa-arrows-rotate"></i> Generate Scheme
            </button>
        </div>

        <!-- 5-Slot Scheme Visualizer -->
        <div class="csgSchemeGrid" id="csgSchemeGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- Curated Preset Schemes -->
        <div class="csgSectionTitle">Curated Design System Schemes</div>
        <div class="csgThemesGrid" id="csgThemesGrid">
            <!-- Rendered by JS -->
        </div>

        <!-- UI Component Website Mockup -->
        <div class="csgSectionTitle">Live Website UI Application</div>
        <div class="csgMockupBox" id="csgMockupBox">
            <div class="csgMockupHeader">
                <div style="font-size: 16px; font-weight: 800;" id="csgMockBrand">BrandApp</div>
                <div style="display: flex; gap: 12px; font-size: 13px; font-weight: 700; opacity: 0.85;">
                    <span>Features</span>
                    <span>Pricing</span>
                    <span>Docs</span>
                </div>
            </div>
            <div class="csgMockupBody">
                <div>
                    <span id="csgMockBadge" style="display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; margin-bottom: 8px;">Version 2.0 Released</span>
                    <h3 style="margin: 0 0 6px; font-size: 20px; font-weight: 800;" id="csgMockHeading">Harmonious Digital Experience</h3>
                    <p style="margin: 0; font-size: 13.5px; opacity: 0.9;" id="csgMockText">This 5-slot scheme balances dominant canvas surfaces with primary actions and subtle secondary card accents.</p>
                </div>
                <div style="text-align: right;">
                    <button type="button" id="csgMockBtn" style="padding: 12px 22px; border-radius: 10px; font-weight: 800; font-size: 13.5px; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); width: 100%;">
                        Get Started
                    </button>
                </div>
            </div>
        </div>

        <!-- Export Bar -->
        <div class="csgExportBar">
            <span style="font-size: 13px; font-weight: 700; color: #64748b;">
                <i class="far fa-copy"></i> Click any column hex to copy.
            </span>

            <div class="csgExportBtns">
                <button type="button" class="csgBtnSec" id="csgCopyAll">
                    <i class="far fa-copy"></i> Copy All HEX
                </button>
                <button type="button" class="csgBtnSec" id="csgCopyCss">
                    <i class="fas fa-code"></i> CSS Variables
                </button>
                <button type="button" class="csgBtnSec" id="csgCopyTailwind">
                    <i class="fas fa-wind"></i> Tailwind Config
                </button>
                <button type="button" class="csgBtnSec" id="csgCopyJson">
                    <i class="fas fa-brackets-curly"></i> JSON
                </button>
            </div>
        </div>

        <div class="csgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #059669;"></i> The 5-Color Role Hierarchy</h4>
            <ul class="csgGuideList">
                <li><strong>Background & Surface (Slots 1 & 2):</strong> Low visual intensity, forming 70-80% of your interface container canvas.</li>
                <li><strong>Primary Brand (Slot 3):</strong> Your core recognizable brand identity tone.</li>
                <li><strong>Accent & CTA (Slot 4):</strong> High contrast pop for buttons, active tabs, and notification badges.</li>
                <li><strong>Highlight/Border (Slot 5):</strong> Subtle borders, divider lines, and tag accents.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const moodSelect = document.getElementById('csgMoodSelect');
    const genBtn = document.getElementById('csgGenBtn');
    const schemeGrid = document.getElementById('csgSchemeGrid');
    const themesGrid = document.getElementById('csgThemesGrid');

    const mockBox = document.getElementById('csgMockupBox');
    const mockBadge = document.getElementById('csgMockBadge');
    const mockBtn = document.getElementById('csgMockBtn');

    const copyAllBtn = document.getElementById('csgCopyAll');
    const copyCssBtn = document.getElementById('csgCopyCss');
    const copyTailwindBtn = document.getElementById('csgCopyTailwind');
    const copyJsonBtn = document.getElementById('csgCopyJson');

    const roles = ['Canvas / BG', 'Surface Card', 'Primary Brand', 'Accent CTA', 'Highlight'];

    let slots = [
        { hex: '#0F172A', locked: false },
        { hex: '#1E293B', locked: false },
        { hex: '#3B82F6', locked: false },
        { hex: '#10B981', locked: false },
        { hex: '#F1F5F9', locked: false }
    ];

    const curatedPresets = [
        { name: 'Tech Modern', colors: ['#0F172A', '#1E293B', '#3B82F6', '#10B981', '#F8FAFC'] },
        { name: 'Pastel Dream', colors: ['#FCE7F3', '#F3E8FF', '#C084FC', '#F472B6', '#1E1B4B'] },
        { name: 'Warm Terracotta', colors: ['#292524', '#78350F', '#D97706', '#F59E0B', '#FEF3C7'] },
        { name: 'Cyberpunk Neon', colors: ['#09090B', '#18181B', '#EC4899', '#06B6D4', '#E4E4E7'] },
        { name: 'Luxury Emerald', colors: ['#064E3B', '#047857', '#10B981', '#F59E0B', '#ECFDF5'] },
        { name: 'Retro Sunset', colors: ['#311042', '#672044', '#B83253', '#E86A58', '#F7BE7A'] },
        { name: 'Earthy Forest', colors: ['#1C1917', '#2E3A23', '#5E7044', '#A8B77D', '#F5F5F4'] },
        { name: 'Nordic Frost', colors: ['#1E293B', '#334155', '#0284C7', '#38BDF8', '#F0F9FF'] }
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

    function generateRandomColor(mood) {
        let h = Math.floor(Math.random() * 360);
        let s = 70;
        let l = 50;

        if (mood === 'pastel') {
            s = Math.floor(Math.random() * 25) + 65;
            l = Math.floor(Math.random() * 15) + 80;
        } else if (mood === 'vibrant') {
            s = Math.floor(Math.random() * 20) + 80;
            l = Math.floor(Math.random() * 20) + 45;
        } else if (mood === 'warm') {
            h = Math.floor(Math.random() * 60) + 10;
            s = Math.floor(Math.random() * 30) + 60;
            l = Math.floor(Math.random() * 40) + 40;
        } else if (mood === 'luxury') {
            h = Math.floor(Math.random() * 40) + 140;
            s = Math.floor(Math.random() * 30) + 50;
            l = Math.floor(Math.random() * 50) + 20;
        } else if (mood === 'cyber') {
            s = 90;
            l = 50;
        } else if (mood === 'earthy') {
            h = Math.floor(Math.random() * 80) + 30;
            s = Math.floor(Math.random() * 30) + 35;
            l = Math.floor(Math.random() * 40) + 30;
        } else {
            s = Math.floor(Math.random() * 40) + 50;
            l = Math.floor(Math.random() * 60) + 20;
        }

        const rgb = hslToRgb(h, s, l);
        return rgbToHex(rgb.r, rgb.g, rgb.b);
    }

    function generateScheme() {
        const mood = moodSelect.value;
        slots.forEach((slot, i) => {
            if (!slot.locked) {
                slot.hex = generateRandomColor(mood);
            }
        });
        render();
    }

    function render() {
        // Render 5 columns
        schemeGrid.innerHTML = slots.map((slot, idx) => {
            const rgb = hexToRgb(slot.hex);
            const hsl = rgbToHsl(rgb.r, rgb.g, rgb.b);
            const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
            const textColor = yiq >= 128 ? '#0f172a' : '#ffffff';
            const badgeBg = yiq >= 128 ? 'rgba(0,0,0,0.08)' : 'rgba(255,255,255,0.2)';

            return `
                <div class="csgColumn" style="background: ${slot.hex}; color: ${textColor};">
                    <div class="csgColTop">
                        <span class="csgRoleBadge" style="background: ${badgeBg};">${roles[idx]}</span>
                        <button type="button" class="csgLockBtn ${slot.locked ? 'locked' : ''}" onclick="toggleLock(${idx})" title="${slot.locked ? 'Unlock Color' : 'Lock Color'}">
                            <i class="fas ${slot.locked ? 'fa-lock' : 'fa-lock-open'}"></i>
                        </button>
                    </div>

                    <div class="csgColBottom" onclick="copyColHex('${slot.hex}', this)">
                        <div class="csgHexVal">${slot.hex}</div>
                        <div class="csgHslVal">hsl(${hsl.h}°, ${hsl.s}%, ${hsl.l}%)</div>
                    </div>
                </div>
            `;
        }).join('');

        // Render UI Mockup Box
        const c1 = slots[0].hex, rgb1 = hexToRgb(c1);
        const c2 = slots[1].hex, rgb2 = hexToRgb(c2);
        const c3 = slots[2].hex, rgb3 = hexToRgb(c3);
        const c4 = slots[3].hex, rgb4 = hexToRgb(c4);

        const yiq1 = ((rgb1.r * 299) + (rgb1.g * 587) + (rgb1.b * 114)) / 1000;
        const yiq3 = ((rgb3.r * 299) + (rgb3.g * 587) + (rgb3.b * 114)) / 1000;
        const yiq4 = ((rgb4.r * 299) + (rgb4.g * 587) + (rgb4.b * 114)) / 1000;

        mockBox.style.background = c1;
        mockBox.style.color = yiq1 >= 128 ? '#0f172a' : '#ffffff';

        mockBadge.style.background = c3;
        mockBadge.style.color = yiq3 >= 128 ? '#0f172a' : '#ffffff';

        mockBtn.style.background = c4;
        mockBtn.style.color = yiq4 >= 128 ? '#0f172a' : '#ffffff';
    }

    // Render Preset Cards
    themesGrid.innerHTML = curatedPresets.map((preset, pIdx) => {
        return `
            <div class="csgThemeCard" onclick="applyPreset(${pIdx})">
                <div class="csgThemeName">${preset.name}</div>
                <div class="csgThemeStrip">
                    ${preset.colors.map(col => `<div class="csgThemeSlice" style="background: ${col};"></div>`).join('')}
                </div>
            </div>
        `;
    }).join('');

    window.toggleLock = function(idx) {
        slots[idx].locked = !slots[idx].locked;
        render();
    };

    window.applyPreset = function(pIdx) {
        const p = curatedPresets[pIdx];
        p.colors.forEach((col, i) => {
            if (!slots[i].locked) {
                slots[i].hex = col;
            }
        });
        render();
    };

    window.copyColHex = function(hex, el) {
        navigator.clipboard.writeText(hex).then(() => {
            const hexEl = el.querySelector('.csgHexVal');
            if (hexEl) {
                const orig = hexEl.textContent;
                hexEl.textContent = 'COPIED!';
                setTimeout(() => { hexEl.textContent = orig; }, 1200);
            }
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const str = slots.map(s => s.hex).join(', ');
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyAllBtn.innerHTML = orig; }, 1500);
        });
    });

    copyCssBtn.addEventListener('click', function() {
        let str = ":root {\n";
        slots.forEach((s, i) => {
            str += `  --color-scheme-${i + 1}: ${s.hex};\n`;
        });
        str += "}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyCssBtn.innerHTML;
            copyCssBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyCssBtn.innerHTML = orig; }, 1500);
        });
    });

    copyTailwindBtn.addEventListener('click', function() {
        let str = "colors: {\n  scheme: {\n";
        slots.forEach((s, i) => {
            str += `    '${i + 1}': '${s.hex}',\n`;
        });
        str += "  }\n}";
        navigator.clipboard.writeText(str).then(() => {
            const orig = copyTailwindBtn.innerHTML;
            copyTailwindBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyTailwindBtn.innerHTML = orig; }, 1500);
        });
    });

    copyJsonBtn.addEventListener('click', function() {
        const obj = {
            scheme: slots.map((s, i) => ({ role: roles[i], hex: s.hex }))
        };
        navigator.clipboard.writeText(JSON.stringify(obj, null, 2)).then(() => {
            const orig = copyJsonBtn.innerHTML;
            copyJsonBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => { copyJsonBtn.innerHTML = orig; }, 1500);
        });
    });

    genBtn.addEventListener('click', generateScheme);

    document.addEventListener('keydown', function(e) {
        if (e.code === 'Space' && e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            generateScheme();
        }
    });

    render();
});
</script>
@endsection
