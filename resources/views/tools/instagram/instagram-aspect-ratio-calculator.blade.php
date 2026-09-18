@extends('layouts.app', ['title' => 'Instagram Aspect Ratio Calculator - Resolution & Crop Safe Zone Tool', 'platforms' => $platforms])

@section('content')
<style>
    .iarcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .iarcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iarcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(225,48,108,0.12) 0%, rgba(131,58,180,0.12) 100%);
        color: #e1306c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .iarcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iarcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iarcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .iarcLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .iarcLayout { grid-template-columns: 1fr; }
    }

    .iarcGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .iarcGrid { grid-template-columns: 1fr; }
    }
    .iarcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iarcGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iarcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .iarcInput, .iarcSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .iarcInput:focus, .iarcSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Live Aspect Canvas Simulator */
    .iarcCanvasBox {
        background: #0f172a;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 340px;
    }
    .iarcVisualFrame {
        background: linear-gradient(135deg, #833ab4 0%, #fd1d1d 50%, #fcb045 100%);
        border: 2px solid #ffffff;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-weight: 800;
        font-size: 15px;
        text-shadow: 0 1px 3px rgba(0,0,0,0.6);
        transition: all 0.25s ease-out;
        max-width: 220px;
        max-height: 250px;
    }
    .iarcCanvasInfo {
        margin-top: 16px;
        text-align: center;
        color: #cbd5e1;
        font-size: 13px;
    }
    .iarcCanvasInfo strong {
        color: #ffffff;
        font-size: 15px;
    }

    /* Preset Quick Buttons */
    .iarcPresetsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .iarcPresetsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .iarcPresetBtn {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .iarcPresetBtn:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 12px rgba(225,48,108,0.1);
        transform: translateY(-2px);
    }
    .iarcPresetIcon {
        font-size: 18px;
        color: #e1306c;
        margin-bottom: 4px;
    }
    .iarcPresetTitle {
        font-size: 12px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .iarcPresetRes {
        font-size: 11px;
        color: #64748b;
    }

    .iarcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .iarcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .iarcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="iarcWrap">
    <div class="iarcHeader">
        <div class="iarcBadge"><i class="fas fa-crop-simple"></i> Resolution, Dimensions & Safe Zone Tool</div>
        <h1 class="iarcTitle">Instagram Aspect Ratio Calculator</h1>
        <p class="iarcSub">Recalculate exact pixel dimensions, check crop safety zones, and format imagery and video perfectly for Instagram Reels, Portrait Feed, Square, and Stories.</p>
    </div>

    <div class="iarcCard">
        <div class="iarcLayout">
            <div>
                <div class="iarcGrid">
                    <div class="iarcGroupFull">
                        <label class="iarcLabel">Instagram Format Preset</label>
                        <select id="iarcPresetSelect" class="iarcSelect">
                            <option value="9:16" selected>9:16 Vertical Video (Reels & Stories - 1080 x 1920 px)</option>
                            <option value="4:5">4:5 Portrait Feed Post / Carousel (1080 x 1350 px)</option>
                            <option value="1:1">1:1 Square Feed Post (1080 x 1080 px)</option>
                            <option value="1.91:1">1.91:1 Landscape Feed Photo (1080 x 566 px)</option>
                            <option value="custom">Custom Dimensions</option>
                        </select>
                    </div>

                    <div class="iarcGroup">
                        <label class="iarcLabel">Width (px)</label>
                        <input type="number" id="iarcWidth" class="iarcInput" placeholder="e.g. 1080" value="1080" min="100" step="10">
                    </div>

                    <div class="iarcGroup">
                        <label class="iarcLabel">Height (px)</label>
                        <input type="number" id="iarcHeight" class="iarcInput" placeholder="e.g. 1920" value="1920" min="100" step="10">
                    </div>

                    <div class="iarcGroupFull">
                        <label class="iarcLabel" style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                            <input type="checkbox" id="iarcLockRatio" checked style="accent-color: #e1306c; width: 16px; height: 16px;">
                            <span>Lock Aspect Ratio (Auto-recalculate Height when Width changes)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Visual Aspect Ratio Canvas Simulator -->
            <div>
                <div class="iarcCanvasBox">
                    <div id="iarcVisualFrame" class="iarcVisualFrame" style="width: 120px; height: 213px;">
                        9:16
                    </div>
                    <div class="iarcCanvasInfo">
                        <div id="iarcDisplayRes"><strong>1080 × 1920 px</strong></div>
                        <div id="iarcRatioName" style="color: #94a3b8; font-size: 11.5px; margin-top: 4px;">Vertical Fullscreen Reel (9:16)</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Quick Presets Click Grid -->
        <div class="iarcPresetsGrid">
            <div class="iarcPresetBtn" onclick="applyPreset(1080, 1920, '9:16')">
                <div class="iarcPresetIcon"><i class="fas fa-mobile-screen"></i></div>
                <div class="iarcPresetTitle">9:16 Reels / Story</div>
                <div class="iarcPresetRes">1080 × 1920 px</div>
            </div>

            <div class="iarcPresetBtn" onclick="applyPreset(1080, 1350, '4:5')">
                <div class="iarcPresetIcon"><i class="fas fa-portrait"></i></div>
                <div class="iarcPresetTitle">4:5 Portrait Post</div>
                <div class="iarcPresetRes">1080 × 1350 px</div>
            </div>

            <div class="iarcPresetBtn" onclick="applyPreset(1080, 1080, '1:1')">
                <div class="iarcPresetIcon"><i class="fas fa-square"></i></div>
                <div class="iarcPresetTitle">1:1 Classic Square</div>
                <div class="iarcPresetRes">1080 × 1080 px</div>
            </div>

            <div class="iarcPresetBtn" onclick="applyPreset(1080, 566, '1.91:1')">
                <div class="iarcPresetIcon"><i class="fas fa-image"></i></div>
                <div class="iarcPresetTitle">1.91:1 Landscape</div>
                <div class="iarcPresetRes">1080 × 566 px</div>
            </div>
        </div>

        <div class="iarcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The Instagram 4:5 Feed Optimization Secret</h4>
            <ul class="iarcGuideList">
                <li><strong>Always Choose 4:5 (1080x1350) Over 1:1 Square for Feed Posts:</strong> 4:5 Portrait occupies 25% more physical vertical screen real-estate in the user's feed, capturing significantly more attention and pause time.</li>
                <li><strong>Reels Safe Zone:</strong> When creating 9:16 Reels (1080x1920), keep essential text and titles inside the central 4:5 crop zone (1080x1350) so captions and buttons don't overlap them in the main feed.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_d3364fbb" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Aspect Ratio
            </button>
            <button type="button" id="btnResetTool_d3364fbb" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const presetSelect = document.getElementById('iarcPresetSelect');
    const widthInput = document.getElementById('iarcWidth');
    const heightInput = document.getElementById('iarcHeight');
    const lockRatioCheck = document.getElementById('iarcLockRatio');

    const visualFrame = document.getElementById('iarcVisualFrame');
    const displayRes = document.getElementById('iarcDisplayRes');
    const ratioName = document.getElementById('iarcRatioName');

    let currentRatio = 9 / 16;

    function gcd(a, b) {
        return b ? gcd(b, a % b) : a;
    }

    function getAspectRatioString(w, h) {
        if (Math.abs(w / h - 9/16) < 0.02) return '9:16';
        if (Math.abs(w / h - 4/5) < 0.02) return '4:5';
        if (Math.abs(w / h - 1) < 0.02) return '1:1';
        if (Math.abs(w / h - 1.91) < 0.05) return '1.91:1';
        
        const divisor = gcd(w, h);
        return `${Math.round(w / divisor)}:${Math.round(h / divisor)}`;
    }

    function updateVisual() {
        const w = parseInt(widthInput.value) || 1080;
        const h = parseInt(heightInput.value) || 1920;

        const ratio = w / h;
        currentRatio = ratio;

        // Render aspect canvas
        let visualW = 120;
        let visualH = 120 / ratio;

        if (visualH > 220) {
            visualH = 220;
            visualW = 220 * ratio;
        } else if (visualW > 200) {
            visualW = 200;
            visualH = 200 / ratio;
        }

        visualFrame.style.width = `${Math.round(visualW)}px`;
        visualFrame.style.height = `${Math.round(visualH)}px`;

        const ratioString = getAspectRatioString(w, h);
        visualFrame.textContent = ratioString;
        displayRes.innerHTML = `<strong>${w} × ${h} px</strong>`;
        ratioName.textContent = `Aspect Ratio: ${ratioString}`;
    }

    window.applyPreset = function(w, h, presetKey) {
        widthInput.value = w;
        heightInput.value = h;
        presetSelect.value = presetKey;
        updateVisual();
    };

    presetSelect.addEventListener('change', function() {
        if (this.value === '9:16') applyPreset(1080, 1920, '9:16');
        else if (this.value === '4:5') applyPreset(1080, 1350, '4:5');
        else if (this.value === '1:1') applyPreset(1080, 1080, '1:1');
        else if (this.value === '1.91:1') applyPreset(1080, 566, '1.91:1');
    });

    widthInput.addEventListener('input', function() {
        if (lockRatioCheck.checked) {
            const w = parseInt(this.value) || 1080;
            heightInput.value = Math.round(w / currentRatio);
        }
        updateVisual();
    });

    heightInput.addEventListener('input', function() {
        if (lockRatioCheck.checked) {
            const h = parseInt(this.value) || 1920;
            widthInput.value = Math.round(h * currentRatio);
        }
        updateVisual();
    });

    updateVisual();

    const btnSubmit = document.getElementById('btnSubmitTool_d3364fbb');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            updateVisual();
        });
    }
    const btnReset = document.getElementById('btnResetTool_d3364fbb');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            updateVisual();
        });
    }
});
</script>
@endpush
@endsection
