@extends('layouts.app', ['title' => 'Color Token Generator - Design Tokens, W3C JSON, Figma & CSS Variables', 'platforms' => $platforms])

@section('content')
<style>
    .ctgWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ctgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ctgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(59, 130, 246, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ctgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ctgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ctgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Semantic Token Pairs Grid */
    .ctgSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ctgTokensGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .ctgTokensGrid { grid-template-columns: 1fr; }
    }
    .ctgTokenItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .ctgTokenHead {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        font-family: monospace;
    }
    .ctgPickerRow {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ctgPicker {
        width: 40px;
        height: 36px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .ctgInput {
        width: 100px;
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }

    /* Live Token Component Mockup */
    .ctgPreviewBox {
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 28px;
        display: flex;
        gap: 16px;
        align-items: center;
        justify-content: center;
        transition: all 0.15s;
    }
    .ctgMockCard {
        padding: 20px 24px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.06);
        max-width: 320px;
        width: 100%;
    }
    .ctgMockBtn {
        padding: 9px 18px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 13px;
        border: none;
        cursor: pointer;
    }

    /* Multi-Tab Code Export Box */
    .ctgTabsNav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }
    .ctgTabBtn {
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
    .ctgTabBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }
    .ctgCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 18px 20px;
        position: relative;
        margin-bottom: 24px;
    }
    .ctgCodeText {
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
    .ctgCopyBtn {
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
    .ctgCopyBtn:hover { opacity: 0.9; }

    .ctgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ctgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ctgWrap">
    <div class="ctgHeader">
        <div class="ctgBadge"><i class="fas fa-cubes"></i> W3C Design Tokens & Style Dictionary Engine</div>
        <h1 class="ctgTitle">Color Token Generator</h1>
        <p class="ctgSub">Generate production-ready design tokens formatted for W3C DTCG JSON, Figma Tokens, Style Dictionary, CSS Custom Properties, and TypeScript definitions.</p>
    </div>

    <div class="ctgCard">
        <!-- Semantic Token System Grid -->
        <div class="ctgSectionTitle">
            <span>Semantic Color Tokens</span>
            <button type="button" class="btn btn-sm btn-light" id="ctgRandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                <i class="fas fa-arrows-rotate"></i> Random Tokens
            </button>
        </div>

        <div class="ctgTokensGrid">
            <div class="ctgTokenItem">
                <span class="ctgTokenHead">color.brand.primary</span>
                <div class="ctgPickerRow">
                    <input type="color" id="tokPrimary" class="ctgPicker" value="#6366F1">
                    <input type="text" id="txtPrimary" class="ctgInput" value="#6366F1" maxlength="7">
                </div>
            </div>

            <div class="ctgTokenItem">
                <span class="ctgTokenHead">color.brand.secondary</span>
                <div class="ctgPickerRow">
                    <input type="color" id="tokSecondary" class="ctgPicker" value="#EC4899">
                    <input type="text" id="txtSecondary" class="ctgInput" value="#EC4899" maxlength="7">
                </div>
            </div>

            <div class="ctgTokenItem">
                <span class="ctgTokenHead">color.surface.background</span>
                <div class="ctgPickerRow">
                    <input type="color" id="tokSurface" class="ctgPicker" value="#FFFFFF">
                    <input type="text" id="txtSurface" class="ctgInput" value="#FFFFFF" maxlength="7">
                </div>
            </div>

            <div class="ctgTokenItem">
                <span class="ctgTokenHead">color.text.main</span>
                <div class="ctgPickerRow">
                    <input type="color" id="tokText" class="ctgPicker" value="#0F172A">
                    <input type="text" id="txtText" class="ctgInput" value="#0F172A" maxlength="7">
                </div>
            </div>

            <div class="ctgTokenItem">
                <span class="ctgTokenHead">color.text.muted</span>
                <div class="ctgPickerRow">
                    <input type="color" id="tokMuted" class="ctgPicker" value="#64748B">
                    <input type="text" id="txtMuted" class="ctgInput" value="#64748B" maxlength="7">
                </div>
            </div>

            <div class="ctgTokenItem">
                <span class="ctgTokenHead">color.border.default</span>
                <div class="ctgPickerRow">
                    <input type="color" id="tokBorder" class="ctgPicker" value="#E2E8F0">
                    <input type="text" id="txtBorder" class="ctgInput" value="#E2E8F0" maxlength="7">
                </div>
            </div>
        </div>

        <!-- Live Token Component Mockup -->
        <div class="ctgSectionTitle">Token Integration Mockup</div>
        <div class="ctgPreviewBox" id="mockContainer" style="background-color: #F8FAFC;">
            <div class="ctgMockCard" id="mockCard" style="background-color: #FFFFFF; border: 1px solid #E2E8F0;">
                <h4 id="mockTitle" style="margin: 0 0 6px; font-size: 17px; font-weight: 800; color: #0F172A;">Design Token Card</h4>
                <p id="mockDesc" style="margin: 0 0 16px; font-size: 13px; color: #64748B;">Semantic variables applied in real-time across typography and action components.</p>
                <div style="display: flex; gap: 10px;">
                    <button type="button" class="ctgMockBtn" id="mockBtnPrimary" style="background-color: #6366F1; color: #FFFFFF;">
                        Primary Action
                    </button>
                    <button type="button" class="ctgMockBtn" id="mockBtnSecondary" style="background-color: #EC4899; color: #FFFFFF;">
                        Secondary
                    </button>
                </div>
            </div>
        </div>

        <!-- Multi-Tab Token Formats -->
        <div class="ctgSectionTitle">Design Token Formats</div>
        <div class="ctgTabsNav">
            <button type="button" class="ctgTabBtn active" data-tab="w3c">W3C Tokens (JSON)</button>
            <button type="button" class="ctgTabBtn" data-tab="css">CSS Custom Properties</button>
            <button type="button" class="ctgTabBtn" data-tab="tailwind">Tailwind CSS (Theme)</button>
            <button type="button" class="ctgTabBtn" data-tab="ts">TypeScript Types</button>
            <button type="button" class="ctgTabBtn" data-tab="scss">SCSS Maps</button>
        </div>

        <!-- Code Display Box -->
        <div class="ctgCodeBox">
            <pre class="ctgCodeText" id="ctgCodeText">// Design Tokens</pre>
            <button type="button" class="ctgCopyBtn" id="ctgCopyBtn"><i class="fas fa-copy"></i> Copy Tokens</button>
        </div>

        <div class="ctgGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #9333ea;"></i> W3C Design Tokens Standard (DTCG)</h4>
            <ul class="ctgGuideList">
                <li><strong>Cross-Platform Interoperability:</strong> Using the <code>$value</code> and <code>$type: "color"</code> schema allows automatic synchronization between Figma tokens, iOS Swift code, Android XML, and web CSS via build tools like Style Dictionary.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tokens = {
        primary: { p: document.getElementById('tokPrimary'), t: document.getElementById('txtPrimary') },
        secondary: { p: document.getElementById('tokSecondary'), t: document.getElementById('txtSecondary') },
        surface: { p: document.getElementById('tokSurface'), t: document.getElementById('txtSurface') },
        text: { p: document.getElementById('tokText'), t: document.getElementById('txtText') },
        muted: { p: document.getElementById('tokMuted'), t: document.getElementById('txtMuted') },
        border: { p: document.getElementById('tokBorder'), t: document.getElementById('txtBorder') }
    };

    const randomBtn = document.getElementById('ctgRandomBtn');
    const mockCard = document.getElementById('mockCard');
    const mockTitle = document.getElementById('mockTitle');
    const mockDesc = document.getElementById('mockDesc');
    const mockBtnPrimary = document.getElementById('mockBtnPrimary');
    const mockBtnSecondary = document.getElementById('mockBtnSecondary');

    const tabBtns = document.querySelectorAll('.ctgTabBtn');
    const codeText = document.getElementById('ctgCodeText');
    const copyBtn = document.getElementById('ctgCopyBtn');

    let currentTab = 'w3c';

    function render() {
        const cPrimary = tokens.primary.t.value.toUpperCase();
        const cSecondary = tokens.secondary.t.value.toUpperCase();
        const cSurface = tokens.surface.t.value.toUpperCase();
        const cText = tokens.text.t.value.toUpperCase();
        const cMuted = tokens.muted.t.value.toUpperCase();
        const cBorder = tokens.border.t.value.toUpperCase();

        // Update live mockup
        mockCard.style.backgroundColor = cSurface;
        mockCard.style.borderColor = cBorder;
        mockTitle.style.color = cText;
        mockDesc.style.color = cMuted;
        mockBtnPrimary.style.backgroundColor = cPrimary;
        mockBtnSecondary.style.backgroundColor = cSecondary;

        // Render code
        if (currentTab === 'w3c') {
            const w3cObj = {
                "color": {
                    "brand": {
                        "primary": { "$value": cPrimary, "$type": "color" },
                        "secondary": { "$value": cSecondary, "$type": "color" }
                    },
                    "surface": {
                        "background": { "$value": cSurface, "$type": "color" }
                    },
                    "text": {
                        "main": { "$value": cText, "$type": "color" },
                        "muted": { "$value": cMuted, "$type": "color" }
                    },
                    "border": {
                        "default": { "$value": cBorder, "$type": "color" }
                    }
                }
            };
            codeText.textContent = JSON.stringify(w3cObj, null, 2);
        } else if (currentTab === 'css') {
            codeText.textContent = `:root {\n  --color-brand-primary: ${cPrimary};\n  --color-brand-secondary: ${cSecondary};\n  --color-surface-background: ${cSurface};\n  --color-text-main: ${cText};\n  --color-text-muted: ${cMuted};\n  --color-border-default: ${cBorder};\n}`;
        } else if (currentTab === 'tailwind') {
            codeText.textContent = `// tailwind.config.js\nmodule.exports = {\n  theme: {\n    extend: {\n      colors: {\n        brand: {\n          primary: '${cPrimary}',\n          secondary: '${cSecondary}',\n        },\n        surface: '${cSurface}',\n        text: {\n          main: '${cText}',\n          muted: '${cMuted}',\n        },\n        border: '${cBorder}',\n      }\n    }\n  }\n};`;
        } else if (currentTab === 'ts') {
            codeText.textContent = `export const ColorTokens = {\n  brand: {\n    primary: '${cPrimary}',\n    secondary: '${cSecondary}',\n  },\n  surface: {\n    background: '${cSurface}',\n  },\n  text: {\n    main: '${cText}',\n    muted: '${cMuted}',\n  },\n  border: {\n    default: '${cBorder}',\n  },\n} as const;\n\nexport type ColorTokenMap = typeof ColorTokens;`;
        } else if (currentTab === 'scss') {
            codeText.textContent = `$color-tokens: (\n  "brand-primary": ${cPrimary},\n  "brand-secondary": ${cSecondary},\n  "surface-background": ${cSurface},\n  "text-main": ${cText},\n  "text-muted": ${cMuted},\n  "border-default": ${cBorder},\n);`;
        }
    }

    Object.keys(tokens).forEach(k => {
        const t = tokens[k];
        t.p.addEventListener('input', () => { t.t.value = t.p.value.toUpperCase(); render(); });
        t.t.addEventListener('input', () => { if (/^#[0-9A-Fa-f]{6}$/.test(t.t.value)) { t.p.value = t.t.value; render(); } });
    });

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTab = this.dataset.tab;
            render();
        });
    });

    randomBtn.addEventListener('click', function() {
        function randHex() { return "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase(); }
        tokens.primary.t.value = tokens.primary.p.value = randHex();
        tokens.secondary.t.value = tokens.secondary.p.value = randHex();
        render();
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied Design Tokens to clipboard!');
        });
    });

    render();
});
</script>
@endsection
