@extends('layouts.app', ['title' => 'Color to Bootstrap Converter - SCSS Theme Maps & CSS Variables', 'platforms' => $platforms])

@section('content')
<style>
    .cbbWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cbbHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cbbBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(121, 82, 179, 0.15) 0%, rgba(13, 110, 253, 0.15) 100%);
        color: #7952b3;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cbbTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cbbSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cbbCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Configuration Bar */
    .cbbConfigBar {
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
        .cbbConfigBar { grid-template-columns: 1fr; }
    }
    .cbbPicker {
        width: 48px;
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .cbbInput {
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
    .cbbThemeSelect {
        padding: 9px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        color: #7952b3;
        background: #fff;
        outline: none;
    }

    /* Nearest Bootstrap Color Matcher */
    .cbbMatchCard {
        background: #fdf4ff;
        border: 1px solid #f5d0fe;
        border-radius: 14px;
        padding: 14px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .cbbMatchInfo {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .cbbMatchDot {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    .cbbMatchName {
        font-size: 15px;
        font-weight: 800;
        color: #86198f;
        font-family: monospace;
    }

    /* Bootstrap 5 UI Live Mockup */
    .cbbSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .cbbMockupBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 28px;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: center;
    }

    /* Multi-Tab Code Export Box */
    .cbbTabsNav {
        display: flex;
        gap: 8px;
        margin-bottom: 12px;
    }
    .cbbTabBtn {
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
    .cbbTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .cbbCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .cbbCodeText {
        color: #c084fc;
        font-family: monospace;
        font-size: 13px;
        font-weight: 700;
        white-space: pre-wrap;
        word-break: break-all;
        margin: 0;
        max-height: 280px;
        overflow-y: auto;
    }
    .cbbCopyBtn {
        position: absolute;
        top: 14px;
        right: 14px;
        background: #c084fc;
        color: #0f172a;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .cbbCopyBtn:hover { opacity: 0.9; }

    .cbbGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cbbGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cbbWrap">
    <div class="cbbHeader">
        <div class="cbbBadge"><i class="fab fa-bootstrap"></i> Bootstrap 5.3 Theme & Variable Generator</div>
        <h1 class="cbbTitle">Color to Bootstrap Converter</h1>
        <p class="cbbSub">Convert any custom hex color into Bootstrap 5 Sass map overrides, CSS custom properties, utility classes, and component tokens.</p>
    </div>

    <div class="cbbCard">
        <!-- Configuration Bar -->
        <div class="cbbConfigBar">
            <input type="color" id="cbbPicker" class="cbbPicker" value="#7952B3">
            <input type="text" id="cbbInput" class="cbbInput" value="#7952B3" maxlength="7">

            <div style="display: flex; flex-direction: column; gap: 4px;">
                <span style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Bootstrap Theme Role</span>
                <select id="cbbThemeRole" class="cbbThemeSelect">
                    <option value="primary" selected>primary ($theme-colors)</option>
                    <option value="secondary">secondary</option>
                    <option value="success">success</option>
                    <option value="danger">danger</option>
                    <option value="warning">warning</option>
                    <option value="info">info</option>
                    <option value="custom">custom ($custom-color)</option>
                </select>
            </div>

            <button type="button" class="btn btn-light" id="cbbRandomBtn" style="padding: 9px 16px; font-weight: 800; font-size: 13px; border-radius: 8px; border: 1px solid #cbd5e1; cursor: pointer;">
                Random Color
            </button>
        </div>

        <!-- Nearest Bootstrap Official Match -->
        <div class="cbbMatchCard">
            <div class="cbbMatchInfo">
                <div class="cbbMatchDot" id="cbbMatchDot" style="background-color: #6f42c1;"></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #86198f; text-transform: uppercase;">Nearest Official Bootstrap 5 Color</div>
                    <div class="cbbMatchName" id="cbbMatchName">$purple (#6F42C1)</div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-light" id="cbbApplyMatchBtn" style="font-weight: 800; border: 1px solid #f5d0fe; color: #86198f;">
                Apply Match
            </button>
        </div>

        <!-- Bootstrap 5 Live UI Preview -->
        <div class="cbbSectionTitle">Bootstrap 5 Component Preview</div>
        <div class="cbbMockupBox">
            <button type="button" class="btn btn-primary" id="btnFilled" style="font-weight: 700;">
                Primary Button
            </button>
            <button type="button" class="btn btn-outline-primary" id="btnOutline" style="font-weight: 700;">
                Outline Button
            </button>
            <span class="badge" id="mockBadge" style="font-weight: 700; padding: 8px 14px; font-size: 12px;">
                Badge Token
            </span>
            <div class="alert" id="mockAlert" style="margin: 0; padding: 8px 16px; font-size: 13px; font-weight: 700; border-radius: 8px;">
                Alert Notification
            </div>
        </div>

        <!-- Multi-Tab Config Export -->
        <div class="cbbSectionTitle">Bootstrap Customization Code</div>
        <div class="cbbTabsNav">
            <button type="button" class="cbbTabBtn active" data-tab="scss">Sass $theme-colors Map</button>
            <button type="button" class="cbbTabBtn" data-tab="css">CSS Variables (:root)</button>
            <button type="button" class="cbbTabBtn" data-tab="classes">HTML Utility Classes</button>
        </div>

        <!-- Code Display Box -->
        <div class="cbbCodeBox">
            <pre class="cbbCodeText" id="cbbCodeText">// SCSS Theme Overrides</pre>
            <button type="button" class="cbbCopyBtn" id="cbbCopyBtn"><i class="fas fa-copy"></i> Copy</button>
        </div>

        <div class="cbbGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fab fa-bootstrap" style="color: #7952b3;"></i> Integrating with Bootstrap 5.3</h4>
            <ul class="cbbGuideList">
                <li><strong>Sass Workflow:</strong> Define your color variables before importing <code>bootstrap/scss/bootstrap</code> to automatically generate <code>btn-{color}</code>, <code>bg-{color}</code>, and <code>text-{color}</code> utilities.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker = document.getElementById('cbbPicker');
    const input = document.getElementById('cbbInput');
    const themeRoleSelect = document.getElementById('cbbThemeRole');
    const randomBtn = document.getElementById('cbbRandomBtn');

    const matchDot = document.getElementById('cbbMatchDot');
    const matchName = document.getElementById('cbbMatchName');
    const applyMatchBtn = document.getElementById('cbbApplyMatchBtn');

    const btnFilled = document.getElementById('btnFilled');
    const btnOutline = document.getElementById('btnOutline');
    const mockBadge = document.getElementById('mockBadge');
    const mockAlert = document.getElementById('mockAlert');

    const tabBtns = document.querySelectorAll('.cbbTabBtn');
    const codeText = document.getElementById('cbbCodeText');
    const copyBtn = document.getElementById('cbbCopyBtn');

    let currentTab = 'scss';
    let nearestColorHex = '#6F42C1';

    // Official Bootstrap 5 Palette
    const bsPalette = [
        { name: '$blue (primary)', hex: '#0D6EFD' },
        { name: '$indigo', hex: '#6610F2' },
        { name: '$purple', hex: '#6F42C1' },
        { name: '$pink', hex: '#D63384' },
        { name: '$red (danger)', hex: '#DC3545' },
        { name: '$orange', hex: '#FD7E14' },
        { name: '$yellow (warning)', hex: '#FFC107' },
        { name: '$green (success)', hex: '#198754' },
        { name: '$teal', hex: '#20C997' },
        { name: '$cyan (info)', hex: '#0DCAF0' },
        { name: '$gray-600 (secondary)', hex: '#6C757D' },
        { name: '$gray-900 (dark)', hex: '#212529' }
    ];

    function hexToRgb(hex) {
        let clean = hex.replace('#', '').trim();
        if (clean.length === 3) clean = clean.split('').map(x => x+x).join('');
        if (clean.length !== 6) return { r: 121, g: 82, b: 179 };
        return {
            r: parseInt(clean.substring(0, 2), 16),
            g: parseInt(clean.substring(2, 4), 16),
            b: parseInt(clean.substring(4, 6), 16)
        };
    }

    function findNearestMatch(r, g, b) {
        let bestDist = Infinity;
        let bestMatch = bsPalette[0];

        bsPalette.forEach(bs => {
            const bsRgb = hexToRgb(bs.hex);
            const dist = Math.sqrt(Math.pow(r - bsRgb.r, 2) + Math.pow(g - bsRgb.g, 2) + Math.pow(b - bsRgb.b, 2));
            if (dist < bestDist) {
                bestDist = dist;
                bestMatch = bs;
            }
        });
        return bestMatch;
    }

    function render() {
        let hex = input.value.trim().toUpperCase();
        if (!hex.startsWith('#')) hex = '#' + hex;

        const role = themeRoleSelect.value;
        const rgb = hexToRgb(hex);

        // Nearest Match
        const match = findNearestMatch(rgb.r, rgb.g, rgb.b);
        nearestColorHex = match.hex;
        matchDot.style.backgroundColor = match.hex;
        matchName.textContent = `${match.name} (${match.hex})`;

        // Live preview styling
        const yiq = ((rgb.r * 299) + (rgb.g * 587) + (rgb.b * 114)) / 1000;
        const textCol = yiq >= 128 ? '#0f172a' : '#ffffff';

        btnFilled.style.backgroundColor = hex;
        btnFilled.style.borderColor = hex;
        btnFilled.style.color = textCol;

        btnOutline.style.color = hex;
        btnOutline.style.borderColor = hex;

        mockBadge.style.backgroundColor = hex;
        mockBadge.style.color = textCol;

        mockAlert.style.backgroundColor = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.15)`;
        mockAlert.style.borderColor = `rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.3)`;
        mockAlert.style.color = hex;

        // Code generation
        if (currentTab === 'scss') {
            codeText.textContent = `// _custom.scss (Include BEFORE @import "bootstrap")\n$${role}: ${hex};\n\n$theme-colors: (\n  "${role}": $${role}\n);`;
        } else if (currentTab === 'css') {
            codeText.textContent = `/* Bootstrap 5.3 CSS Custom Properties */\n:root {\n  --bs-${role}: ${hex};\n  --bs-${role}-rgb: ${rgb.r}, ${rgb.g}, ${rgb.b};\n  --bs-${role}-text-emphasis: ${hex};\n  --bs-${role}-bg-subtle: rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.15);\n  --bs-${role}-border-subtle: rgba(${rgb.r}, ${rgb.g}, ${rgb.b}, 0.3);\n}`;
        } else if (currentTab === 'classes') {
            codeText.textContent = `<!-- Available Bootstrap Utilities -->\n<button class="btn btn-${role}">Button</button>\n<button class="btn btn-outline-${role}">Outline</button>\n<span class="badge text-bg-${role}">Badge</span>\n<div class="alert alert-${role}">Alert</div>\n<div class="bg-${role} text-${role}">Custom Box</div>`;
        }
    }

    applyMatchBtn.addEventListener('click', function() {
        input.value = picker.value = nearestColorHex;
        render();
    });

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

    themeRoleSelect.addEventListener('change', render);

    randomBtn.addEventListener('click', function() {
        const hex = "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        input.value = picker.value = hex;
        render();
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied Bootstrap configuration to clipboard!');
        });
    });

    render();
});
</script>
@endsection
