@extends('layouts.app', ['title' => 'Gradient CSS Code Generator - Standard, WebKit, Tailwind & SCSS', 'platforms' => $platforms])

@section('content')
<style>
    .gccWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .gccHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .gccBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .gccTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .gccSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .gccCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Live Multi-Element Preview */
    .gccPreviewRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 28px;
    }
    @media (max-width: 768px) {
        .gccPreviewRow { grid-template-columns: 1fr; }
    }
    .gccPreviewBox {
        height: 160px;
        border-radius: 16px;
        box-shadow: 0 6px 24px rgba(0,0,0,0.08);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        position: relative;
    }
    .gccTextClipBox {
        background: #0f172a;
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .gccTextClip {
        font-size: 26px;
        font-weight: 900;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        text-align: center;
        letter-spacing: -0.02em;
    }

    /* Controls Bar: Type, Angle, Repeating */
    .gccControlsBar {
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
    .gccTypeGroup {
        display: flex;
        gap: 8px;
    }
    .gccTypeBtn {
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
    .gccTypeBtn.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    .gccAngleBox {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .gccAngleSlider {
        width: 130px;
        accent-color: #059669;
        cursor: pointer;
    }

    /* Stops List */
    .gccSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .gccStopsList {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 24px;
    }
    .gccStopRow {
        display: flex;
        gap: 12px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 16px;
    }
    .gccPicker {
        width: 40px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .gccInput {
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
    .gccPosSlider {
        flex: 1;
        accent-color: #059669;
        cursor: pointer;
    }
    .gccPosVal {
        width: 45px;
        font-size: 12.5px;
        font-weight: 800;
        font-family: monospace;
        color: #475569;
        text-align: right;
    }
    .gccDelBtn {
        background: none;
        border: none;
        color: #ef4444;
        font-size: 15px;
        cursor: pointer;
        padding: 4px;
    }
    .gccDelBtn:disabled { opacity: 0.3; cursor: not-allowed; }

    /* Multi-Tab Code Export Box */
    .gccTabsNav {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }
    .gccTabBtn {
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
    .gccTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .gccCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .gccCodeText {
        color: #6ee7b7;
        font-family: monospace;
        font-size: 13.5px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
    }
    .gccCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #6ee7b7;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .gccCopyBtn:hover { opacity: 0.9; }

    .gccGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .gccGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="gccWrap">
    <div class="gccHeader">
        <div class="gccBadge"><i class="fas fa-code"></i> CSS / WebKit / Tailwind / SCSS Code Exporter</div>
        <h1 class="gccTitle">Gradient CSS Code Generator</h1>
        <p class="gccSub">Generate clean, cross-browser CSS code for gradients with instant Tailwind classes, SCSS mixins, and text-clipping previews.</p>
    </div>

    <div class="gccCard">
        <!-- Live Multi-Element Preview -->
        <div class="gccPreviewRow">
            <div class="gccPreviewBox" id="gccBoxPreview">
                <button type="button" class="btn btn-light" style="font-weight: 800; font-size: 13px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                    Action Button
                </button>
            </div>
            <div class="gccTextClipBox">
                <div class="gccTextClip" id="gccTextPreview">Gradient Typography</div>
                <div style="font-size: 11px; color: #94a3b8; margin-top: 6px; font-family: monospace;">-webkit-background-clip: text;</div>
            </div>
        </div>

        <!-- Controls Bar -->
        <div class="gccControlsBar">
            <div class="gccTypeGroup">
                <button type="button" class="gccTypeBtn active" data-type="linear" id="btnLinear">Linear</button>
                <button type="button" class="gccTypeBtn" data-type="radial" id="btnRadial">Radial</button>
                <button type="button" class="gccTypeBtn" data-type="conic" id="btnConic">Conic</button>
            </div>

            <div class="gccAngleBox" id="angleBox">
                <span style="font-size: 12px; font-weight: 800; color: #475569;">Angle:</span>
                <input type="range" id="gccAngle" class="gccAngleSlider" min="0" max="360" value="135">
                <span id="gccAngleVal" style="font-size: 13px; font-weight: 800; font-family: monospace; width: 40px;">135°</span>
            </div>

            <button type="button" class="btn btn-sm btn-light" id="gccAddStopBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                <i class="fas fa-plus"></i> Add Color Stop
            </button>
        </div>

        <!-- Color Stops List -->
        <div class="gccSectionTitle">Color Stops Position</div>
        <div class="gccStopsList" id="gccStopsList">
            <!-- Rendered by JS -->
        </div>

        <!-- Multi-Tab Code Export -->
        <div class="gccSectionTitle">Export Code Formats</div>
        <div class="gccTabsNav">
            <button type="button" class="gccTabBtn active" data-tab="standard">Standard CSS</button>
            <button type="button" class="gccTabBtn" data-tab="cross">Cross-Browser (Prefixes)</button>
            <button type="button" class="gccTabBtn" data-tab="tailwind">Tailwind CSS</button>
            <button type="button" class="gccTabBtn" data-tab="scss">SCSS Mixin</button>
        </div>

        <div class="gccCodeBox">
            <pre class="gccCodeText" id="gccCodeText">background: linear-gradient(135deg, #10B981 0%, #3B82F6 100%);</pre>
            <button type="button" class="gccCopyBtn" id="gccCopyBtn"><i class="fas fa-copy"></i> Copy</button>
        </div>

        <div class="gccGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #059669;"></i> Cross-Browser Compatibility Notes</h4>
            <ul class="gccGuideList">
                <li><strong>Modern Standard:</strong> Supported across 99%+ of modern browsers without vendor prefixes.</li>
                <li><strong>Text Clipping:</strong> To apply gradients to typography, pair with <code>-webkit-background-clip: text;</code> and <code>-webkit-text-fill-color: transparent;</code>.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const boxPreview = document.getElementById('gccBoxPreview');
    const textPreview = document.getElementById('gccTextPreview');

    const btnLinear = document.getElementById('btnLinear');
    const btnRadial = document.getElementById('btnRadial');
    const btnConic = document.getElementById('btnConic');
    const angleBox = document.getElementById('angleBox');
    const angleSlider = document.getElementById('gccAngle');
    const angleVal = document.getElementById('gccAngleVal');
    const stopsList = document.getElementById('gccStopsList');
    const addStopBtn = document.getElementById('gccAddStopBtn');

    const tabBtns = document.querySelectorAll('.gccTabBtn');
    const codeText = document.getElementById('gccCodeText');
    const copyBtn = document.getElementById('gccCopyBtn');

    let gradientType = 'linear';
    let angle = 135;
    let currentTab = 'standard';
    let stops = [
        { color: '#10B981', pos: 0 },
        { color: '#3B82F6', pos: 100 }
    ];

    function render() {
        const stopsStr = stops.map(s => `${s.color} ${s.pos}%`).join(', ');
        let rawGrad = '';

        if (gradientType === 'linear') {
            rawGrad = `linear-gradient(${angle}deg, ${stopsStr})`;
        } else if (gradientType === 'radial') {
            rawGrad = `radial-gradient(circle at center, ${stopsStr})`;
        } else if (gradientType === 'conic') {
            rawGrad = `conic-gradient(from ${angle}deg at 50% 50%, ${stopsStr})`;
        }

        boxPreview.style.background = rawGrad;
        textPreview.style.backgroundImage = rawGrad;

        // Render code according to tab
        if (currentTab === 'standard') {
            codeText.textContent = `background: ${rawGrad};`;
        } else if (currentTab === 'cross') {
            codeText.textContent = `/* Fallback */\nbackground-color: ${stops[0].color};\n/* Safari 5.1 - 6.0 / Chrome 10-25 */\nbackground: -webkit-${rawGrad};\n/* Modern Browsers */\nbackground: ${rawGrad};`;
        } else if (currentTab === 'tailwind') {
            codeText.textContent = `<!-- Arbitrary Tailwind Value -->\n<div class="bg-[${rawGrad.replace(/\s+/g, '_')}]">\n  ...\n</div>`;
        } else if (currentTab === 'scss') {
            codeText.textContent = `@mixin gradient-bg {\n  background: ${stops[0].color};\n  background: ${rawGrad};\n}`;
        }

        // Render stops
        stopsList.innerHTML = '';
        stops.forEach((s, idx) => {
            const row = document.createElement('div');
            row.className = 'gccStopRow';
            row.innerHTML = `
                <input type="color" class="gccPicker" value="${s.color}">
                <input type="text" class="gccInput" value="${s.color}" maxlength="7">
                <input type="range" class="gccPosSlider" min="0" max="100" value="${s.pos}">
                <div class="gccPosVal">${s.pos}%</div>
                <button type="button" class="gccDelBtn" ${stops.length <= 2 ? 'disabled' : ''} title="Remove Stop">
                    <i class="fas fa-trash"></i>
                </button>
            `;

            const p = row.querySelector('.gccPicker');
            const txt = row.querySelector('.gccInput');
            const rng = row.querySelector('.gccPosSlider');
            const del = row.querySelector('.gccDelBtn');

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
    }

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

    btnLinear.addEventListener('click', function() {
        gradientType = 'linear';
        btnLinear.classList.add('active'); btnRadial.classList.remove('active'); btnConic.classList.remove('active');
        angleBox.style.display = 'flex';
        render();
    });

    btnRadial.addEventListener('click', function() {
        gradientType = 'radial';
        btnRadial.classList.add('active'); btnLinear.classList.remove('active'); btnConic.classList.remove('active');
        angleBox.style.display = 'none';
        render();
    });

    btnConic.addEventListener('click', function() {
        gradientType = 'conic';
        btnConic.classList.add('active'); btnLinear.classList.remove('active'); btnRadial.classList.remove('active');
        angleBox.style.display = 'flex';
        render();
    });

    angleSlider.addEventListener('input', function() {
        angle = parseInt(this.value);
        angleVal.textContent = `${angle}°`;
        render();
    });

    addStopBtn.addEventListener('click', function() {
        if (stops.length < 6) {
            stops.push({ color: '#8B5CF6', pos: 50 });
            stops.sort((a, b) => a.pos - b.pos);
            render();
        }
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied code to clipboard!');
        });
    });

    render();
});
</script>
@endsection
