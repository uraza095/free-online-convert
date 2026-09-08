@extends('layouts.app', ['title' => 'UI Color Palette Generator - Light & Dark Mode Web UI Themes', 'platforms' => $platforms])

@section('content')
<style>
    .ucpWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ucpHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ucpBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ucpTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ucpSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ucpCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* UI Palette Grid Controls */
    .ucpSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ucpGrid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 900px) {
        .ucpGrid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .ucpGrid { grid-template-columns: 1fr; }
    }
    .ucpGridItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .ucpRoleLabel {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .ucpPickerRow {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ucpPicker {
        width: 38px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .ucpInput {
        width: 100%;
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }

    /* Live Realistic UI Mockup */
    .ucpMockContainer {
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 28px;
        transition: background-color 0.2s;
        border: 1px solid #e2e8f0;
    }
    .ucpMockNavbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
    }
    .ucpMockHero {
        padding: 24px;
        border-radius: 14px;
        margin-bottom: 20px;
    }
    .ucpMockBtn {
        padding: 9px 20px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 13px;
        border: none;
        cursor: pointer;
        transition: opacity 0.15s;
    }
    .ucpMockBtn:hover { opacity: 0.9; }

    /* Multi-Tab Code Export */
    .ucpTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .ucpTabBtn {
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
    .ucpTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .ucpCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .ucpCodeText {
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
    .ucpCopyBtn {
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
    .ucpCopyBtn:hover { opacity: 0.9; }

    .ucpGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ucpGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ucpWrap">
    <div class="ucpHeader">
        <div class="ucpBadge"><i class="fas fa-desktop"></i> Production UI Theme & Palette Engine</div>
        <h1 class="ucpTitle">UI Color Palette Generator</h1>
        <p class="ucpSub">Generate accessible, production-ready web and app color palettes tailored for interfaces, components, and dark mode themes.</p>
    </div>

    <div class="ucpCard">
        <!-- UI Palette Color Inputs -->
        <div class="ucpSectionTitle">
            <span>Interface Color Roles</span>
            <div style="display: flex; gap: 8px;">
                <button type="button" class="btn btn-sm btn-light" id="ucpThemeToggle" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                    <i class="fas fa-moon"></i> Dark Theme Preset
                </button>
                <button type="button" class="btn btn-sm btn-light" id="ucpRandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                    <i class="fas fa-arrows-rotate"></i> Random UI Palette
                </button>
            </div>
        </div>

        <div class="ucpGrid">
            <div class="ucpGridItem">
                <span class="ucpRoleLabel">Primary Brand</span>
                <div class="ucpPickerRow">
                    <input type="color" id="colPrimary" class="ucpPicker" value="#2563EB">
                    <input type="text" id="txtPrimary" class="ucpInput" value="#2563EB" maxlength="7">
                </div>
            </div>

            <div class="ucpGridItem">
                <span class="ucpRoleLabel">Surface (Card)</span>
                <div class="ucpPickerRow">
                    <input type="color" id="colSurface" class="ucpPicker" value="#FFFFFF">
                    <input type="text" id="txtSurface" class="ucpInput" value="#FFFFFF" maxlength="7">
                </div>
            </div>

            <div class="ucpGridItem">
                <span class="ucpRoleLabel">Background (Canvas)</span>
                <div class="ucpPickerRow">
                    <input type="color" id="colBg" class="ucpPicker" value="#F8FAFC">
                    <input type="text" id="txtBg" class="ucpInput" value="#F8FAFC" maxlength="7">
                </div>
            </div>

            <div class="ucpGridItem">
                <span class="ucpRoleLabel">Text (Headings)</span>
                <div class="ucpPickerRow">
                    <input type="color" id="colText" class="ucpPicker" value="#0F172A">
                    <input type="text" id="txtText" class="ucpInput" value="#0F172A" maxlength="7">
                </div>
            </div>

            <div class="ucpGridItem">
                <span class="ucpRoleLabel">Accent / Highlight</span>
                <div class="ucpPickerRow">
                    <input type="color" id="colAccent" class="ucpPicker" value="#F59E0B">
                    <input type="text" id="txtAccent" class="ucpInput" value="#F59E0B" maxlength="7">
                </div>
            </div>
        </div>

        <!-- Live Realistic UI Mockup -->
        <div class="ucpSectionTitle">Live Interface Preview</div>
        <div class="ucpMockContainer" id="mockContainer" style="background-color: #F8FAFC;">
            <!-- Mock Navbar -->
            <div class="ucpMockNavbar" id="mockNavbar" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
                <div style="font-weight: 800; font-size: 15px;" id="mockLogo">SaaSApp.io</div>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <span id="mockNavFeatures" style="font-size: 13px; font-weight: 700; cursor: pointer;">Features</span>
                    <button type="button" class="ucpMockBtn" id="mockNavBtn" style="background-color: #2563EB; color: #FFFFFF; padding: 6px 14px; font-size: 12px;">Sign Up</button>
                </div>
            </div>

            <!-- Mock Hero Card -->
            <div class="ucpMockHero" id="mockHeroCard" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
                <span class="badge" id="mockAccentBadge" style="background-color: #F59E0B; color: #000000; font-weight: 800; padding: 4px 10px; font-size: 11px; margin-bottom: 12px; display: inline-block;">
                    ★ Featured Release
                </span>
                <h3 id="mockHeroTitle" style="margin: 0 0 8px; font-size: 22px; font-weight: 800; color: #0F172A;">
                    Transform your user experience
                </h3>
                <p id="mockHeroSub" style="margin: 0 0 18px; font-size: 13.5px; opacity: 0.75; max-width: 500px; line-height: 1.5;">
                    Cohesive interface palettes elevate conversion, readability, and visual hierarchy effortlessly across modern web apps.
                </p>
                <div style="display: flex; gap: 12px;">
                    <button type="button" class="ucpMockBtn" id="mockPrimaryBtn" style="background-color: #2563EB; color: #FFFFFF;">
                        Get Started Free
                    </button>
                    <button type="button" class="ucpMockBtn" id="mockSecondaryBtn" style="background-color: transparent; border: 1px solid #CBD5E1; color: #0F172A;">
                        View Live Demo
                    </button>
                </div>
            </div>
        </div>

        <!-- Multi-Tab Code Export -->
        <div class="ucpSectionTitle">UI Code & Theme Exports</div>
        <div class="ucpTabsNav">
            <button type="button" class="ucpTabBtn active" data-tab="css">CSS Variables (:root)</button>
            <button type="button" class="ucpTabBtn" data-tab="tailwind">Tailwind CSS (Theme)</button>
            <button type="button" class="ucpTabBtn" data-tab="json">Theme JSON</button>
        </div>

        <!-- Code Display Box -->
        <div class="ucpCodeBox">
            <pre class="ucpCodeText" id="ucpCodeText">// UI Palette Theme</pre>
            <button type="button" class="ucpCopyBtn" id="ucpCopyBtn"><i class="fas fa-copy"></i> Copy Theme</button>
        </div>

        <div class="ucpGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-palette" style="color: #2563eb;"></i> 60-30-10 UI Rule</h4>
            <ul class="ucpGuideList">
                <li><strong>60% Dominant:</strong> Background and canvas surfaces create visual breathing room.</li>
                <li><strong>30% Structural:</strong> Surface cards, headers, and navigation establish layout structure.</li>
                <li><strong>10% Accent:</strong> Primary and accent highlights guide the user's eye to primary calls-to-action (CTAs).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const roles = {
        primary: { p: document.getElementById('colPrimary'), t: document.getElementById('txtPrimary') },
        surface: { p: document.getElementById('colSurface'), t: document.getElementById('txtSurface') },
        bg: { p: document.getElementById('colBg'), t: document.getElementById('txtBg') },
        text: { p: document.getElementById('colText'), t: document.getElementById('txtText') },
        accent: { p: document.getElementById('colAccent'), t: document.getElementById('txtAccent') }
    };

    const randomBtn = document.getElementById('ucpRandomBtn');
    const themeToggle = document.getElementById('ucpThemeToggle');

    const mockContainer = document.getElementById('mockContainer');
    const mockNavbar = document.getElementById('mockNavbar');
    const mockLogo = document.getElementById('mockLogo');
    const mockNavFeatures = document.getElementById('mockNavFeatures');
    const mockNavBtn = document.getElementById('mockNavBtn');
    const mockHeroCard = document.getElementById('mockHeroCard');
    const mockAccentBadge = document.getElementById('mockAccentBadge');
    const mockHeroTitle = document.getElementById('mockHeroTitle');
    const mockHeroSub = document.getElementById('mockHeroSub');
    const mockPrimaryBtn = document.getElementById('mockPrimaryBtn');
    const mockSecondaryBtn = document.getElementById('mockSecondaryBtn');

    const tabBtns = document.querySelectorAll('.ucpTabBtn');
    const codeText = document.getElementById('ucpCodeText');
    const copyBtn = document.getElementById('ucpCopyBtn');

    let currentTab = 'css';
    let isDarkMode = false;

    function render() {
        const cPrimary = roles.primary.t.value.toUpperCase();
        const cSurface = roles.surface.t.value.toUpperCase();
        const cBg = roles.bg.t.value.toUpperCase();
        const cText = roles.text.t.value.toUpperCase();
        const cAccent = roles.accent.t.value.toUpperCase();

        // Update live mockup
        mockContainer.style.backgroundColor = cBg;
        mockNavbar.style.backgroundColor = cSurface;
        mockLogo.style.color = cText;
        mockNavFeatures.style.color = cText;
        mockNavBtn.style.backgroundColor = cPrimary;

        mockHeroCard.style.backgroundColor = cSurface;
        mockAccentBadge.style.backgroundColor = cAccent;
        mockHeroTitle.style.color = cText;
        mockHeroSub.style.color = cText;
        mockPrimaryBtn.style.backgroundColor = cPrimary;
        mockSecondaryBtn.style.color = cText;

        // Render code
        if (currentTab === 'css') {
            codeText.textContent = `:root {\n  --ui-primary: ${cPrimary};\n  --ui-surface: ${cSurface};\n  --ui-background: ${cBg};\n  --ui-text: ${cText};\n  --ui-accent: ${cAccent};\n}`;
        } else if (currentTab === 'tailwind') {
            codeText.textContent = `// tailwind.config.js\nmodule.exports = {\n  theme: {\n    extend: {\n      colors: {\n        'ui-primary': '${cPrimary}',\n        'ui-surface': '${cSurface}',\n        'ui-bg': '${cBg}',\n        'ui-text': '${cText}',\n        'ui-accent': '${cAccent}',\n      }\n    }\n  }\n};`;
        } else if (currentTab === 'json') {
            const jsonObj = {
                "theme": {
                    "primary": cPrimary,
                    "surface": cSurface,
                    "background": cBg,
                    "text": cText,
                    "accent": cAccent
                }
            };
            codeText.textContent = JSON.stringify(jsonObj, null, 2);
        }
    }

    Object.keys(roles).forEach(k => {
        const r = roles[k];
        r.p.addEventListener('input', () => { r.t.value = r.p.value.toUpperCase(); render(); });
        r.t.addEventListener('input', () => { if (/^#[0-9A-Fa-f]{6}$/.test(r.t.value)) { r.p.value = r.t.value; render(); } });
    });

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

    themeToggle.addEventListener('click', function() {
        isDarkMode = !isDarkMode;
        if (isDarkMode) {
            roles.primary.t.value = roles.primary.p.value = '#3B82F6';
            roles.surface.t.value = roles.surface.p.value = '#1E293B';
            roles.bg.t.value = roles.bg.p.value = '#0F172A';
            roles.text.t.value = roles.text.p.value = '#F8FAFC';
            roles.accent.t.value = roles.accent.p.value = '#38BDF8';
            themeToggle.innerHTML = '<i class="fas fa-sun"></i> Light Theme Preset';
        } else {
            roles.primary.t.value = roles.primary.p.value = '#2563EB';
            roles.surface.t.value = roles.surface.p.value = '#FFFFFF';
            roles.bg.t.value = roles.bg.p.value = '#F8FAFC';
            roles.text.t.value = roles.text.p.value = '#0F172A';
            roles.accent.t.value = roles.accent.p.value = '#F59E0B';
            themeToggle.innerHTML = '<i class="fas fa-moon"></i> Dark Theme Preset';
        }
        render();
    });

    randomBtn.addEventListener('click', function() {
        function randHex() { return "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase(); }
        roles.primary.t.value = roles.primary.p.value = randHex();
        roles.accent.t.value = roles.accent.p.value = randHex();
        render();
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied UI Color Theme to clipboard!');
        });
    });

    render();
});
</script>
@endsection
