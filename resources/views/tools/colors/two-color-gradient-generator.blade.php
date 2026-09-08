@extends('layouts.app', ['title' => 'Two Color Gradient Generator - Dual Color CSS & Tailwind Blends', 'platforms' => $platforms])

@section('content')
<style>
    .tcggWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .tcggHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tcggBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(139, 92, 246, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tcggTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tcggSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tcggCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Gradient Hero Canvas & UI Mockup */
    .tcggHeroCanvas {
        height: 220px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        margin-bottom: 24px;
        position: relative;
        transition: background 0.15s;
    }
    .tcggMockupCard {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(12px);
        padding: 18px 24px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        display: flex;
        gap: 16px;
        align-items: center;
    }
    .tcggMockupBtn {
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 800;
        color: #ffffff;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(0,0,0,0.15);
    }

    /* Dual Color Input Bar */
    .tcggDualBar {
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
    .tcggColorInputGroup {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .tcggPicker {
        width: 44px;
        height: 40px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .tcggInput {
        width: 120px;
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .tcggSwapBtn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tcggSwapBtn:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        transform: rotate(180deg);
    }

    /* 8-Directional Presets + Angle Slider */
    .tcggDirectionBar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .tcggDirGroup {
        display: flex;
        gap: 6px;
    }
    .tcggDirBtn {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tcggDirBtn.active, .tcggDirBtn:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
    }
    .tcggAngleControl {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .tcggAngleSlider {
        width: 130px;
        accent-color: #0284c7;
        cursor: pointer;
    }

    /* Code Export Box */
    .tcggCodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }
    .tcggCodeText {
        color: #38bdf8;
        font-family: monospace;
        font-size: 13.5px;
        font-weight: 700;
        word-break: break-all;
    }
    .tcggCopyBtn {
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
    .tcggCopyBtn:hover { opacity: 0.9; }

    /* Curated Duo Presets */
    .tcggSectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .tcggPresetsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
    }
    .tcggPresetPill {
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
    .tcggPresetPill:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }

    .tcggGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .tcggGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="tcggWrap">
    <div class="tcggHeader">
        <div class="tcggBadge"><i class="fas fa-arrows-turn-to-dots"></i> Duo-Tone Color Transition</div>
        <h1 class="tcggTitle">Two Color Gradient Generator</h1>
        <p class="tcggSub">Generate modern 2-color linear gradients with 8-way directional presets, live UI card previews, and instant CSS export.</p>
    </div>

    <div class="tcggCard">
        <!-- Live Gradient Hero & Mockup -->
        <div class="tcggHeroCanvas" id="tcggHeroCanvas" style="background: linear-gradient(135deg, #0EA5E9, #8B5CF6);">
            <div class="tcggMockupCard">
                <div>
                    <div style="font-size: 14px; font-weight: 800; color: #0f172a;">UI Gradient Preview</div>
                    <div style="font-size: 12px; color: #64748b;" id="tcggMockupSub">#0EA5E9 → #8B5CF6</div>
                </div>
                <button type="button" class="tcggMockupBtn" id="tcggMockupBtn" style="background: linear-gradient(135deg, #0EA5E9, #8B5CF6);">
                    Action Button
                </button>
            </div>
        </div>

        <!-- Dual Color Inputs with Swap -->
        <div class="tcggDualBar">
            <div class="tcggColorInputGroup">
                <span style="font-size: 12px; font-weight: 800; color: #475569;">Color 1:</span>
                <input type="color" id="tcggPicker1" class="tcggPicker" value="#0EA5E9">
                <input type="text" id="tcggInput1" class="tcggInput" value="#0EA5E9" maxlength="7">
            </div>

            <button type="button" class="tcggSwapBtn" id="tcggSwapBtn" title="Swap Colors">
                <i class="fas fa-arrow-right-arrow-left"></i>
            </button>

            <div class="tcggColorInputGroup">
                <span style="font-size: 12px; font-weight: 800; color: #475569;">Color 2:</span>
                <input type="color" id="tcggPicker2" class="tcggPicker" value="#8B5CF6">
                <input type="text" id="tcggInput2" class="tcggInput" value="#8B5CF6" maxlength="7">
            </div>

            <button type="button" class="btn btn-sm btn-light" id="tcggRandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                <i class="fas fa-arrows-rotate"></i> Random Duo
            </button>
        </div>

        <!-- 8-Direction Presets + Angle Slider -->
        <div class="tcggDirectionBar">
            <div class="tcggDirGroup">
                <button type="button" class="tcggDirBtn" data-angle="0" title="To Top (0°)"><i class="fas fa-arrow-up"></i></button>
                <button type="button" class="tcggDirBtn" data-angle="45" title="To Top Right (45°)"><i class="fas fa-arrow-trend-up"></i></button>
                <button type="button" class="tcggDirBtn" data-angle="90" title="To Right (90°)"><i class="fas fa-arrow-right"></i></button>
                <button type="button" class="tcggDirBtn active" data-angle="135" title="To Bottom Right (135°)"><i class="fas fa-arrow-trend-down"></i></button>
                <button type="button" class="tcggDirBtn" data-angle="180" title="To Bottom (180°)"><i class="fas fa-arrow-down"></i></button>
                <button type="button" class="tcggDirBtn" data-angle="225" title="To Bottom Left (225°)"><i class="fas fa-arrow-down-left"></i></button>
                <button type="button" class="tcggDirBtn" data-angle="270" title="To Left (270°)"><i class="fas fa-arrow-left"></i></button>
                <button type="button" class="tcggDirBtn" data-angle="315" title="To Top Left (315°)"><i class="fas fa-arrow-up-left"></i></button>
            </div>

            <div class="tcggAngleControl">
                <span style="font-size: 12px; font-weight: 800; color: #475569;">Angle:</span>
                <input type="range" id="tcggAngle" class="tcggAngleSlider" min="0" max="360" value="135">
                <span id="tcggAngleVal" style="font-size: 13px; font-weight: 800; font-family: monospace; width: 40px;">135°</span>
            </div>
        </div>

        <!-- Code Export Box -->
        <div class="tcggCodeBox">
            <div class="tcggCodeText" id="tcggCodeText">background: linear-gradient(135deg, #0EA5E9, #8B5CF6);</div>
            <button type="button" class="tcggCopyBtn" id="tcggCopyBtn"><i class="fas fa-copy"></i> Copy CSS</button>
        </div>

        <!-- Curated 2-Color Duo Presets -->
        <div class="tcggSectionTitle">Curated Two-Color Duos</div>
        <div class="tcggPresetsGrid">
            <div class="tcggPresetPill" style="background: linear-gradient(135deg, #0EA5E9, #8B5CF6);" onclick="loadDuo('#0EA5E9', '#8B5CF6')">Hyper Sky</div>
            <div class="tcggPresetPill" style="background: linear-gradient(135deg, #F43F5E, #FB923C);" onclick="loadDuo('#F43F5E', '#FB923C')">Warm Sunset</div>
            <div class="tcggPresetPill" style="background: linear-gradient(135deg, #10B981, #3B82F6);" onclick="loadDuo('#10B981', '#3B82F6')">Neon Aurora</div>
            <div class="tcggPresetPill" style="background: linear-gradient(135deg, #EC4899, #F43F5E);" onclick="loadDuo('#EC4899', '#F43F5E')">Rose Fizz</div>
            <div class="tcggPresetPill" style="background: linear-gradient(135deg, #6366F1, #D946EF);" onclick="loadDuo('#6366F1', '#D946EF')">Cyber Purple</div>
            <div class="tcggPresetPill" style="background: linear-gradient(135deg, #1E293B, #0F172A);" onclick="loadDuo('#1E293B', '#0F172A')">Deep Midnight</div>
        </div>

        <div class="tcggGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Designing with Two-Color Gradients</h4>
            <ul class="tcggGuideList">
                <li><strong>Analogous Pairing:</strong> Choosing two colors close on the color wheel (e.g., Sky Blue and Purple, or Rose and Amber) produces smooth, vibrant transitions without muddy gray midtones.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker1 = document.getElementById('tcggPicker1'), input1 = document.getElementById('tcggInput1');
    const picker2 = document.getElementById('tcggPicker2'), input2 = document.getElementById('tcggInput2');
    const swapBtn = document.getElementById('tcggSwapBtn');
    const randomBtn = document.getElementById('tcggRandomBtn');

    const heroCanvas = document.getElementById('tcggHeroCanvas');
    const mockupSub = document.getElementById('tcggMockupSub');
    const mockupBtn = document.getElementById('tcggMockupBtn');

    const dirBtns = document.querySelectorAll('.tcggDirBtn');
    const angleSlider = document.getElementById('tcggAngle');
    const angleVal = document.getElementById('tcggAngleVal');

    const codeText = document.getElementById('tcggCodeText');
    const copyBtn = document.getElementById('tcggCopyBtn');

    let currentAngle = 135;

    function render() {
        const c1 = input1.value;
        const c2 = input2.value;
        const grad = `linear-gradient(${currentAngle}deg, ${c1}, ${c2})`;

        heroCanvas.style.background = grad;
        mockupBtn.style.background = grad;
        mockupSub.textContent = `${c1} → ${c2}`;

        codeText.textContent = `background: ${grad};`;
        angleVal.textContent = `${currentAngle}°`;
        angleSlider.value = currentAngle;
    }

    window.loadDuo = function(c1, c2) {
        input1.value = picker1.value = c1;
        input2.value = picker2.value = c2;
        render();
    };

    swapBtn.addEventListener('click', function() {
        const temp = input1.value;
        input1.value = picker1.value = input2.value;
        input2.value = picker2.value = temp;
        render();
    });

    dirBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            dirBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentAngle = parseInt(this.dataset.angle);
            render();
        });
    });

    angleSlider.addEventListener('input', function() {
        currentAngle = parseInt(this.value);
        dirBtns.forEach(b => {
            if (parseInt(b.dataset.angle) === currentAngle) b.classList.add('active');
            else b.classList.remove('active');
        });
        render();
    });

    picker1.addEventListener('input', function() { input1.value = this.value.toUpperCase(); render(); });
    input1.addEventListener('input', function() { if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { picker1.value = this.value; render(); } });

    picker2.addEventListener('input', function() { input2.value = this.value.toUpperCase(); render(); });
    input2.addEventListener('input', function() { if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) { picker2.value = this.value; render(); } });

    randomBtn.addEventListener('click', function() {
        function randHex() {
            return "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        }
        input1.value = picker1.value = randHex();
        input2.value = picker2.value = randHex();
        render();
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied CSS Gradient to clipboard!');
        });
    });

    render();
});
</script>
@endsection
