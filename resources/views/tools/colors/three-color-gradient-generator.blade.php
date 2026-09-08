@extends('layouts.app', ['title' => 'Three Color Gradient Generator - Tri-Color CSS & Mesh Blends', 'platforms' => $platforms])

@section('content')
<style>
    .tcgg3Wrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .tcgg3Header {
        text-align: center;
        margin-bottom: 28px;
    }
    .tcgg3Badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(139, 92, 246, 0.15) 50%, rgba(14, 165, 233, 0.15) 100%);
        color: #8b5cf6;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tcgg3Title {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tcgg3Sub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tcgg3Card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Live Hero Canvas Preview */
    .tcgg3HeroCanvas {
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
    .tcgg3MockupCard {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        padding: 18px 24px;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        display: flex;
        gap: 16px;
        align-items: center;
    }
    .tcgg3MockupBtn {
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 800;
        color: #ffffff;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(0,0,0,0.15);
    }

    /* 3-Color Inputs Grid */
    .tcgg3InputsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .tcgg3InputsGrid { grid-template-columns: 1fr; }
    }
    .tcgg3ColorCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 16px;
    }
    .tcgg3CardHead {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        text-transform: uppercase;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
    }
    .tcgg3PickerRow {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-bottom: 10px;
    }
    .tcgg3Picker {
        width: 44px;
        height: 38px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .tcgg3Input {
        flex: 1;
        padding: 7px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .tcgg3SliderRow {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .tcgg3Slider {
        flex: 1;
        accent-color: #8b5cf6;
        cursor: pointer;
    }
    .tcgg3PosVal {
        font-size: 12px;
        font-weight: 800;
        font-family: monospace;
        color: #64748b;
        width: 36px;
        text-align: right;
    }

    /* Angle & Direction Bar */
    .tcgg3DirectionBar {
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
    .tcgg3DirGroup {
        display: flex;
        gap: 6px;
    }
    .tcgg3DirBtn {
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
    .tcgg3DirBtn.active, .tcgg3DirBtn:hover {
        background: #8b5cf6;
        color: #ffffff;
        border-color: #8b5cf6;
    }
    .tcgg3AngleControl {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .tcgg3AngleSlider {
        width: 130px;
        accent-color: #8b5cf6;
        cursor: pointer;
    }

    /* Code Export Box */
    .tcgg3CodeBox {
        background: #0f172a;
        border-radius: 14px;
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }
    .tcgg3CodeText {
        color: #a78bfa;
        font-family: monospace;
        font-size: 13.5px;
        font-weight: 700;
        word-break: break-all;
    }
    .tcgg3CopyBtn {
        background: #a78bfa;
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
    .tcgg3CopyBtn:hover { opacity: 0.9; }

    /* Curated Tri-Color Presets */
    .tcgg3SectionTitle {
        font-size: 14px;
        font-weight: 800;
        color: #334155;
        text-transform: uppercase;
        margin-bottom: 12px;
    }
    .tcgg3PresetsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
    }
    .tcgg3PresetPill {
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
    .tcgg3PresetPill:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    }

    .tcgg3GuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .tcgg3GuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="tcgg3Wrap">
    <div class="tcgg3Header">
        <div class="tcgg3Badge"><i class="fas fa-layer-group"></i> Tri-Tone Spectrum Transition</div>
        <h1 class="tcgg3Title">Three Color Gradient Generator</h1>
        <p class="tcgg3Sub">Generate 3-color linear gradients with custom stop positions, 8-way directional presets, live UI card previews, and instant CSS export.</p>
    </div>

    <div class="tcgg3Card">
        <!-- Live Gradient Hero & Mockup -->
        <div class="tcgg3HeroCanvas" id="tcgg3HeroCanvas" style="background: linear-gradient(135deg, #EC4899 0%, #8B5CF6 50%, #0EA5E9 100%);">
            <div class="tcgg3MockupCard">
                <div>
                    <div style="font-size: 14px; font-weight: 800; color: #0f172a;">Tri-Color UI Preview</div>
                    <div style="font-size: 12px; color: #64748b;" id="tcgg3MockupSub">#EC4899 → #8B5CF6 → #0EA5E9</div>
                </div>
                <button type="button" class="tcgg3MockupBtn" id="tcgg3MockupBtn" style="background: linear-gradient(135deg, #EC4899 0%, #8B5CF6 50%, #0EA5E9 100%);">
                    Action Button
                </button>
            </div>
        </div>

        <!-- 3-Color Inputs Grid -->
        <div class="tcgg3InputsGrid">
            <!-- Stop 1 -->
            <div class="tcgg3ColorCard">
                <div class="tcgg3CardHead">
                    <span>Stop 1 (Start)</span>
                    <span id="tcgg3Pos1Val">0%</span>
                </div>
                <div class="tcgg3PickerRow">
                    <input type="color" id="tcgg3Picker1" class="tcgg3Picker" value="#EC4899">
                    <input type="text" id="tcgg3Input1" class="tcgg3Input" value="#EC4899" maxlength="7">
                </div>
                <div class="tcgg3SliderRow">
                    <input type="range" id="tcgg3Slider1" class="tcgg3Slider" min="0" max="100" value="0">
                </div>
            </div>

            <!-- Stop 2 -->
            <div class="tcgg3ColorCard">
                <div class="tcgg3CardHead">
                    <span>Stop 2 (Middle)</span>
                    <span id="tcgg3Pos2Val">50%</span>
                </div>
                <div class="tcgg3PickerRow">
                    <input type="color" id="tcgg3Picker2" class="tcgg3Picker" value="#8B5CF6">
                    <input type="text" id="tcgg3Input2" class="tcgg3Input" value="#8B5CF6" maxlength="7">
                </div>
                <div class="tcgg3SliderRow">
                    <input type="range" id="tcgg3Slider2" class="tcgg3Slider" min="0" max="100" value="50">
                </div>
            </div>

            <!-- Stop 3 -->
            <div class="tcgg3ColorCard">
                <div class="tcgg3CardHead">
                    <span>Stop 3 (End)</span>
                    <span id="tcgg3Pos3Val">100%</span>
                </div>
                <div class="tcgg3PickerRow">
                    <input type="color" id="tcgg3Picker3" class="tcgg3Picker" value="#0EA5E9">
                    <input type="text" id="tcgg3Input3" class="tcgg3Input" value="#0EA5E9" maxlength="7">
                </div>
                <div class="tcgg3SliderRow">
                    <input type="range" id="tcgg3Slider3" class="tcgg3Slider" min="0" max="100" value="100">
                </div>
            </div>
        </div>

        <!-- 8-Direction Presets + Angle Slider -->
        <div class="tcgg3DirectionBar">
            <div class="tcgg3DirGroup">
                <button type="button" class="tcgg3DirBtn" data-angle="0" title="To Top (0°)"><i class="fas fa-arrow-up"></i></button>
                <button type="button" class="tcgg3DirBtn" data-angle="45" title="To Top Right (45°)"><i class="fas fa-arrow-trend-up"></i></button>
                <button type="button" class="tcgg3DirBtn" data-angle="90" title="To Right (90°)"><i class="fas fa-arrow-right"></i></button>
                <button type="button" class="tcgg3DirBtn active" data-angle="135" title="To Bottom Right (135°)"><i class="fas fa-arrow-trend-down"></i></button>
                <button type="button" class="tcgg3DirBtn" data-angle="180" title="To Bottom (180°)"><i class="fas fa-arrow-down"></i></button>
                <button type="button" class="tcgg3DirBtn" data-angle="225" title="To Bottom Left (225°)"><i class="fas fa-arrow-down-left"></i></button>
                <button type="button" class="tcgg3DirBtn" data-angle="270" title="To Left (270°)"><i class="fas fa-arrow-left"></i></button>
                <button type="button" class="tcgg3DirBtn" data-angle="315" title="To Top Left (315°)"><i class="fas fa-arrow-up-left"></i></button>
            </div>

            <div class="tcgg3AngleControl">
                <span style="font-size: 12px; font-weight: 800; color: #475569;">Angle:</span>
                <input type="range" id="tcgg3Angle" class="tcgg3AngleSlider" min="0" max="360" value="135">
                <span id="tcgg3AngleVal" style="font-size: 13px; font-weight: 800; font-family: monospace; width: 40px;">135°</span>
            </div>

            <button type="button" class="btn btn-sm btn-light" id="tcgg3RandomBtn" style="font-weight: 800; border: 1px solid #cbd5e1; border-radius: 8px;">
                <i class="fas fa-arrows-rotate"></i> Random Trio
            </button>
        </div>

        <!-- Code Export Box -->
        <div class="tcgg3CodeBox">
            <div class="tcgg3CodeText" id="tcgg3CodeText">background: linear-gradient(135deg, #EC4899 0%, #8B5CF6 50%, #0EA5E9 100%);</div>
            <button type="button" class="tcgg3CopyBtn" id="tcgg3CopyBtn"><i class="fas fa-copy"></i> Copy CSS</button>
        </div>

        <!-- Curated 3-Color Trio Presets -->
        <div class="tcgg3SectionTitle">Curated Tri-Color Presets</div>
        <div class="tcgg3PresetsGrid">
            <div class="tcgg3PresetPill" style="background: linear-gradient(135deg, #EC4899 0%, #8B5CF6 50%, #0EA5E9 100%);" onclick="loadTrio('#EC4899', '#8B5CF6', '#0EA5E9')">Neon Horizon</div>
            <div class="tcgg3PresetPill" style="background: linear-gradient(135deg, #F43F5E 0%, #FB923C 50%, #FBBF24 100%);" onclick="loadTrio('#F43F5E', '#FB923C', '#FBBF24')">Sunset Flare</div>
            <div class="tcgg3PresetPill" style="background: linear-gradient(135deg, #059669 0%, #10B981 50%, #6EE7B7 100%);" onclick="loadTrio('#059669', '#10B981', '#6EE7B7')">Emerald Mint</div>
            <div class="tcgg3PresetPill" style="background: linear-gradient(135deg, #4338CA 0%, #6366F1 50%, #A855F7 100%);" onclick="loadTrio('#4338CA', '#6366F1', '#A855F7')">Deep Indigo</div>
            <div class="tcgg3PresetPill" style="background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 50%, #FE6B8B 100%);" onclick="loadTrio('#FF6B6B', '#FF8E53', '#FE6B8B')">Coral Punch</div>
            <div class="tcgg3PresetPill" style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 50%, #334155 100%);" onclick="loadTrio('#0F172A', '#1E293B', '#334155')">Slate Shadows</div>
        </div>

        <div class="tcgg3GuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #8b5cf6;"></i> Tri-Color Gradient Mechanics</h4>
            <ul class="tcgg3GuideList">
                <li><strong>Middle Color Bridge:</strong> The second color acts as a bridge between color 1 and color 3, preventing muddy desaturated grays across wide hue angles.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const p1 = document.getElementById('tcgg3Picker1'), i1 = document.getElementById('tcgg3Input1'), s1 = document.getElementById('tcgg3Slider1'), v1 = document.getElementById('tcgg3Pos1Val');
    const p2 = document.getElementById('tcgg3Picker2'), i2 = document.getElementById('tcgg3Input2'), s2 = document.getElementById('tcgg3Slider2'), v2 = document.getElementById('tcgg3Pos2Val');
    const p3 = document.getElementById('tcgg3Picker3'), i3 = document.getElementById('tcgg3Input3'), s3 = document.getElementById('tcgg3Slider3'), v3 = document.getElementById('tcgg3Pos3Val');

    const heroCanvas = document.getElementById('tcgg3HeroCanvas');
    const mockupSub = document.getElementById('tcgg3MockupSub');
    const mockupBtn = document.getElementById('tcgg3MockupBtn');

    const dirBtns = document.querySelectorAll('.tcgg3DirBtn');
    const angleSlider = document.getElementById('tcgg3Angle');
    const angleVal = document.getElementById('tcgg3AngleVal');
    const randomBtn = document.getElementById('tcgg3RandomBtn');

    const codeText = document.getElementById('tcgg3CodeText');
    const copyBtn = document.getElementById('tcgg3CopyBtn');

    let currentAngle = 135;

    function sync(picker, input, slider, val) {
        picker.addEventListener('input', () => { input.value = picker.value.toUpperCase(); render(); });
        input.addEventListener('input', () => { if (/^#[0-9A-Fa-f]{6}$/.test(input.value)) { picker.value = input.value; render(); } });
        slider.addEventListener('input', () => { val.textContent = `${slider.value}%`; render(); });
    }

    sync(p1, i1, s1, v1);
    sync(p2, i2, s2, v2);
    sync(p3, i3, s3, v3);

    function render() {
        const c1 = i1.value, pos1 = s1.value;
        const c2 = i2.value, pos2 = s2.value;
        const c3 = i3.value, pos3 = s3.value;

        const grad = `linear-gradient(${currentAngle}deg, ${c1} ${pos1}%, ${c2} ${pos2}%, ${c3} ${pos3}%)`;

        heroCanvas.style.background = grad;
        mockupBtn.style.background = grad;
        mockupSub.textContent = `${c1} → ${c2} → ${c3}`;

        codeText.textContent = `background: ${grad};`;
        angleVal.textContent = `${currentAngle}°`;
        angleSlider.value = currentAngle;
    }

    window.loadTrio = function(c1, c2, c3) {
        i1.value = p1.value = c1; s1.value = 0; v1.textContent = '0%';
        i2.value = p2.value = c2; s2.value = 50; v2.textContent = '50%';
        i3.value = p3.value = c3; s3.value = 100; v3.textContent = '100%';
        render();
    };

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

    randomBtn.addEventListener('click', function() {
        function randHex() {
            return "#" + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0').toUpperCase();
        }
        i1.value = p1.value = randHex();
        i2.value = p2.value = randHex();
        i3.value = p3.value = randHex();
        render();
    });

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(codeText.textContent).then(() => {
            alert('Copied CSS 3-Color Gradient to clipboard!');
        });
    });

    render();
});
</script>
@endsection
