@extends('layouts.app', ['title' => 'Color Gradient Mixer - Multi-Stop Gradient Generator & CSS Mesh Blends', 'platforms' => $platforms])

@section('content')
<style>
    .cgmWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cgmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cgmBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #ec4899;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cgmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cgmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cgmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Live Gradient Canvas Preview */
    .cgmHeroCanvas {
        height: 220px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        margin-bottom: 28px;
        position: relative;
        transition: background 0.2s;
    }
    .cgmCanvasBadge {
        background: rgba(15, 23, 42, 0.75);
        backdrop-filter: blur(8px);
        color: #ffffff;
        padding: 8px 18px;
        border-radius: 99px;
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
    }

    /* Controls Bar: Type, Angle, Stops */
    .cgmControlsBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 24px;
    }
    .cgmTypeGroup {
        display: flex;
        gap: 8px;
    }
    .cgmTypeBtn {
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        font-size: 12.5px;
        font-weight: 800;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .cgmTypeBtn.active {
        background: #ec4899;
        color: #ffffff;
        border-color: #ec4899;
    }

    .cgmAngleBox {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .cgmAngleSlider {
        width: 140px;
        accent-color: #ec4899;
        cursor: pointer;
    }
    .cgmAngleVal {
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        width: 40px;
    }

    /* Color Stops List */
    .cgmSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .cgmStopsList {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 24px;
    }
    .cgmStopRow {
        display: flex;
        gap: 12px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
    }
    .cgmPicker {
        width: 40px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .cgmInput {
        width: 110px;
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .cgmPosSlider {
        flex: 1;
        accent-color: #ec4899;
        cursor: pointer;
    }
    .cgmPosVal {
        width: 45px;
        font-size: 12.5px;
        font-weight: 800;
        font-family: monospace;
        color: #475569;
        text-align: right;
    }
    .cgmDelBtn {
        background: none;
        border: none;
        color: #ef4444;
        font-size: 15px;
        cursor: pointer;
        padding: 4px;
    }
    .cgmDelBtn:disabled { opacity: 0.3; cursor: not-allowed; }

    /* CSS Code Export Box */
    .cgmCssBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }
    .cgmCssCode {
        color: #38bdf8;
        font-family: monospace;
        font-size: 13.5px;
        font-weight: 700;
        word-break: break-all;
    }
    .cgmCopyBtn {
        background: #38bdf8;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 8px 16px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
        white-space: nowrap;
        margin-left: 16px;
    }
    .cgmCopyBtn:hover { opacity: 0.9; }

    /* Stepped Ramp Output */
    .cgmSteppedRamp {
        display: flex;
        height: 50px;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 28px;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    }
    .cgmRampStep {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        font-weight: 800;
        font-family: monospace;
        cursor: pointer;
        transition: transform 0.15s;
    }
    .cgmRampStep:hover { transform: scaleY(1.15); z-index: 2; }

    /* Presets Grid */
    .cgmPresetsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
    }
    .cgmPresetPill {
        border-radius: 12px;
        height: 55px;
        display: flex;
        align-items: flex-end;
        padding: 8px 10px;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 800;
        text-shadow: 0 1px 3px rgba(0,0,0,0.4);
        cursor: pointer;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .cgmPresetPill:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }

    .cgmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cgmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cgmWrap">
    <div class="cgmHeader">
        <div class="cgmBadge"><i class="fas fa-palette"></i> Multi-Stop Gradient Mixing Engine</div>
        <h1 class="cgmTitle">Color Gradient Mixer</h1>
        <p class="cgmSub">Mix multi-stop linear and radial gradients with custom angular rotation, discrete stepped ramps, and instant CSS export.</p>
    </div>

    <div class="cgmCard">
        <!-- Live Gradient Canvas -->
        <div class="cgmHeroCanvas" id="cgmHeroCanvas">
            <div class="cgmCanvasBadge" id="cgmCanvasBadge">linear-gradient(135deg, ...)</div>
        </div>

        <!-- Controls Bar -->
        <div class="cgmControlsBar">
            <div class="cgmTypeGroup">
                <button type="button" class="cgmTypeBtn active" data-type="linear" id="btnLinear">Linear</button>
                <button type="button" class="cgmTypeBtn" data-type="radial" id="btnRadial">Radial</button>
            </div>

            <div class="cgmAngleBox" id="angleBox">
                <span style="font-size: 12px; font-weight: 800; color: #475569;">Angle:</span>
                <input type="range" id="cgmAngle" class="cgmAngleSlider" min="0" max="360" value="135">
                <span class="cgmAngleVal" id="cgmAngleVal">135°</span>
            </div>

            <button type="button" class="btn btn-sm btn-light" id="cgmAddStopBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                <i class="fas fa-plus"></i> Add Color Stop
            </button>
        </div>

        <!-- Color Stops List -->
        <div class="cgmSectionTitle">Gradient Color Stops</div>
        <div class="cgmStopsList" id="cgmStopsList">
            <!-- Rendered by JS -->
        </div>

        <!-- Stepped Palette Ramp -->
        <div class="cgmSectionTitle">Discrete 8-Step Interpolation Ramp (Click Swatch to Copy)</div>
        <div class="cgmSteppedRamp" id="cgmSteppedRamp">
            <!-- Rendered by JS -->
        </div>

        <!-- CSS Code Export Box -->
        <div class="cgmCssBox">
            <div class="cgmCssCode" id="cgmCssCode">background: linear-gradient(135deg, #EC4899 0%, #8B5CF6 50%, #3B82F6 100%);</div>
            <button type="button" class="cgmCopyBtn" id="cgmCopyCssBtn"><i class="fas fa-copy"></i> Copy CSS</button>
        </div>

        <!-- Curated Blend Presets -->
        <div class="cgmSectionTitle">Curated Blend Presets</div>
        <div class="cgmPresetsGrid">
            <div class="cgmPresetPill" style="background: linear-gradient(135deg, #FF6B6B 0%, #FFE66D 100%);" onclick="loadPreset(['#FF6B6B', '#FFE66D'])">Sunset Glow</div>
            <div class="cgmPresetPill" style="background: linear-gradient(135deg, #667EEA 0%, #764BA2 100%);" onclick="loadPreset(['#667EEA', '#764BA2'])">Plum Aura</div>
            <div class="cgmPresetPill" style="background: linear-gradient(135deg, #13547A 0%, #80D0C7 100%);" onclick="loadPreset(['#13547A', '#80D0C7'])">Oceanic Wave</div>
            <div class="cgmPresetPill" style="background: linear-gradient(135deg, #FF9A8B 0%, #FF6A88 50%, #FF99AC 100%);" onclick="loadPreset(['#FF9A8B', '#FF6A88', '#FF99AC'])">Berry Sorbet</div>
            <div class="cgmPresetPill" style="background: linear-gradient(135deg, #0BA360 0%, #3CBA92 100%);" onclick="loadPreset(['#0BA360', '#3CBA92'])">Lush Emerald</div>
            <div class="cgmPresetPill" style="background: linear-gradient(135deg, #F857A6 0%, #FF5858 100%);" onclick="loadPreset(['#F857A6', '#FF5858'])">Candy Flame</div>
        </div>

        <div class="cgmGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #ec4899;"></i> Linear vs Radial Interpolation</h4>
            <ul class="cgmGuideList">
                <li><strong>Linear Gradient:</strong> Transitions colors along a straight directional vector defined by degrees ($0^\circ = \text{to top}, 90^\circ = \text{to right}, 180^\circ = \text{to bottom}$).</li>
                <li><strong>Radial Gradient:</strong> Radiates color outward circularly from the center point.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('cgmHeroCanvas');
    const badge = document.getElementById('cgmCanvasBadge');
    const btnLinear = document.getElementById('btnLinear');
    const btnRadial = document.getElementById('btnRadial');
    const angleBox = document.getElementById('angleBox');
    const angleSlider = document.getElementById('cgmAngle');
    const angleVal = document.getElementById('cgmAngleVal');
    const stopsList = document.getElementById('cgmStopsList');
    const addStopBtn = document.getElementById('cgmAddStopBtn');
    const steppedRamp = document.getElementById('cgmSteppedRamp');
    const cssCode = document.getElementById('cgmCssCode');
    const copyCssBtn = document.getElementById('cgmCopyCssBtn');

    let gradientType = 'linear';
    let angle = 135;
    let stops = [
        { color: '#EC4899', pos: 0 },
        { color: '#8B5CF6', pos: 50 },
        { color: '#3B82F6', pos: 100 }
    ];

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

    function rgbToHex(r, g, b) {
        return "#" + [r, g, b].map(x => {
            const hex = Math.max(0, Math.min(255, Math.round(x))).toString(16);
            return hex.length === 1 ? "0" + hex : hex;
        }).join('').toUpperCase();
    }

    function render() {
        // Build CSS gradient string
        const stopsStr = stops.map(s => `${s.color} ${s.pos}%`).join(', ');
        let gradCss = '';
        if (gradientType === 'linear') {
            gradCss = `linear-gradient(${angle}deg, ${stopsStr})`;
        } else {
            gradCss = `radial-gradient(circle, ${stopsStr})`;
        }

        canvas.style.background = gradCss;
        badge.textContent = gradCss;
        cssCode.textContent = `background: ${gradCss};`;

        // Render Stops Controls
        stopsList.innerHTML = '';
        stops.forEach((s, idx) => {
            const row = document.createElement('div');
            row.className = 'cgmStopRow';
            row.innerHTML = `
                <input type="color" class="cgmPicker" value="${s.color}">
                <input type="text" class="cgmInput" value="${s.color}" maxlength="7">
                <input type="range" class="cgmPosSlider" min="0" max="100" value="${s.pos}">
                <div class="cgmPosVal">${s.pos}%</div>
                <button type="button" class="cgmDelBtn" ${stops.length <= 2 ? 'disabled' : ''} title="Remove Stop">
                    <i class="fas fa-trash"></i>
                </button>
            `;

            const p = row.querySelector('.cgmPicker');
            const txt = row.querySelector('.cgmInput');
            const rng = row.querySelector('.cgmPosSlider');
            const del = row.querySelector('.cgmDelBtn');

            p.addEventListener('input', function() { txt.value = this.value.toUpperCase(); s.color = this.value.toUpperCase(); render(); });
            txt.addEventListener('input', function() { if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { p.value = this.value; s.color = this.value.toUpperCase(); render(); } });
            rng.addEventListener('input', function() { s.pos = parseInt(this.value); render(); });
            del.addEventListener('click', function() {
                if (stops.length > 2) {
                    stops.splice(idx, 1);
                    render();
                }
            });

            stopsList.appendChild(row);
        });

        // Render Stepped Ramp
        renderSteppedRamp();
    }

    function renderSteppedRamp() {
        const stepCount = 8;
        const slices = [];
        const rgbFirst = hexToRgb(stops[0].color);
        const rgbLast = hexToRgb(stops[stops.length - 1].color);

        for (let i = 0; i < stepCount; i++) {
            const f = i / (stepCount - 1);
            const r = Math.round(rgbFirst.r * (1 - f) + rgbLast.r * f);
            const g = Math.round(rgbFirst.g * (1 - f) + rgbLast.g * f);
            const b = Math.round(rgbFirst.b * (1 - f) + rgbLast.b * f);
            const hex = rgbToHex(r, g, b);
            const yiq = ((r * 299) + (g * 587) + (b * 114)) / 1000;
            const textCol = yiq >= 128 ? '#0f172a' : '#ffffff';

            slices.push(`<div class="cgmRampStep" style="background: ${hex}; color: ${textCol};" onclick="copyHex('${hex}')" title="Click to copy ${hex}">${hex}</div>`);
        }
        steppedRamp.innerHTML = slices.join('');
    }

    window.copyHex = function(hex) {
        navigator.clipboard.writeText(hex).then(() => { alert(`Copied HEX: ${hex}`); });
    };

    window.loadPreset = function(presetColors) {
        stops = presetColors.map((c, i) => ({
            color: c,
            pos: Math.round((i / (presetColors.length - 1)) * 100)
        }));
        render();
    };

    btnLinear.addEventListener('click', function() {
        gradientType = 'linear';
        btnLinear.classList.add('active');
        btnRadial.classList.remove('active');
        angleBox.style.display = 'flex';
        render();
    });

    btnRadial.addEventListener('click', function() {
        gradientType = 'radial';
        btnRadial.classList.add('active');
        btnLinear.classList.remove('active');
        angleBox.style.display = 'none';
        render();
    });

    angleSlider.addEventListener('input', function() {
        angle = parseInt(this.value);
        angleVal.textContent = `${angle}°`;
        render();
    });

    addStopBtn.addEventListener('click', function() {
        if (stops.length < 5) {
            stops.push({ color: '#10B981', pos: 80 });
            stops.sort((a, b) => a.pos - b.pos);
            render();
        }
    });

    copyCssBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(cssCode.textContent).then(() => {
            alert('Copied CSS Gradient background declaration to clipboard!');
        });
    });

    render();
});
</script>
@endsection
