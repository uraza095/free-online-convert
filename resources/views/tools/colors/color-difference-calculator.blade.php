@extends('layouts.app', ['title' => 'Color Difference Calculator - Delta E (CIEDE2000, CIE76, CIE94)', 'platforms' => $platforms])

@section('content')
<style>
    .cddWrap {
        max-width: 1040px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cddHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cddBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(239, 68, 68, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cddTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cddSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cddCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Dual Color Input Bar */
    .cddInputsGrid {
        display: grid;
        grid-template-columns: 1fr 60px 1fr;
        gap: 16px;
        align-items: center;
        margin-bottom: 24px;
    }
    @media (max-width: 680px) {
        .cddInputsGrid { grid-template-columns: 1fr; }
    }
    .cddColorBox {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        background: #f8fafc;
    }
    .cddColorHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .cddColorTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
    }
    .cddColorRow {
        display: flex;
        gap: 10px;
        align-items: center;
    }
    .cddPicker {
        width: 46px;
        height: 42px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        padding: 2px;
        background: #fff;
        cursor: pointer;
    }
    .cddInput {
        flex: 1;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 800;
        font-family: monospace;
        color: #0f172a;
        outline: none;
    }
    .cddInput:focus { border-color: #d97706; }
    .cddSwapBtn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        margin: 0 auto;
        transition: all 0.15s;
    }
    .cddSwapBtn:hover {
        background: #f1f5f9;
        color: #d97706;
        border-color: #d97706;
    }

    /* Visual Split Comparison Swatch */
    .cddSplitComparison {
        display: flex;
        height: 120px;
        border-radius: 14px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: 1px solid rgba(0,0,0,0.08);
    }
    .cddSplitHalf {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
        font-size: 16px;
        font-family: monospace;
        text-shadow: 0 1px 4px rgba(0,0,0,0.25);
    }

    /* Delta E Result Hero */
    .cddResultHero {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        text-align: center;
        margin-bottom: 24px;
    }
    .cddDeltaScore {
        font-size: 48px;
        font-weight: 900;
        letter-spacing: -0.02em;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .cddDeltaLabel {
        font-size: 14px;
        font-weight: 800;
        color: #475569;
        margin-bottom: 12px;
    }
    .cddDeltaBadge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 99px;
        font-size: 13px;
        font-weight: 800;
    }

    /* Comparison Metrics Grid */
    .cddMetricsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media (max-width: 640px) {
        .cddMetricsGrid { grid-template-columns: 1fr; }
    }
    .cddMetricCard {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        background: #ffffff;
        text-align: center;
    }
    .cddMetricVal {
        font-size: 22px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .cddMetricTitle {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .cddGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cddGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cddWrap">
    <div class="cddHeader">
        <div class="cddBadge"><i class="fas fa-calculator"></i> Delta E (ΔE) Perceptual Metrics</div>
        <h1 class="cddTitle">Color Difference Calculator</h1>
        <p class="cddSub">Calculate perceptual color distance between two colors using industry-standard CIEDE2000, CIE76, and CIE94 algorithms.</p>
    </div>

    <div class="cddCard">
        <!-- Dual Inputs -->
        <div class="cddInputsGrid">
            <!-- Color 1 -->
            <div class="cddColorBox">
                <div class="cddColorHeader">
                    <span class="cddColorTitle">Reference Color (Color 1)</span>
                </div>
                <div class="cddColorRow">
                    <input type="color" id="cddPicker1" class="cddPicker" value="#3B82F6">
                    <input type="text" id="cddInput1" class="cddInput" value="#3B82F6" maxlength="7">
                </div>
            </div>

            <!-- Swap Button -->
            <button type="button" class="cddSwapBtn" id="cddSwapBtn" title="Swap Colors">
                <i class="fas fa-arrow-right-arrow-left"></i>
            </button>

            <!-- Color 2 -->
            <div class="cddColorBox">
                <div class="cddColorHeader">
                    <span class="cddColorTitle">Sample Color (Color 2)</span>
                </div>
                <div class="cddColorRow">
                    <input type="color" id="cddPicker2" class="cddPicker" value="#1D4ED8">
                    <input type="text" id="cddInput2" class="cddInput" value="#1D4ED8" maxlength="7">
                </div>
            </div>
        </div>

        <!-- Visual Split Comparison -->
        <div class="cddSplitComparison">
            <div class="cddSplitHalf" id="cddSplit1" style="background: #3B82F6; color: #ffffff;">#3B82F6</div>
            <div class="cddSplitHalf" id="cddSplit2" style="background: #1D4ED8; color: #ffffff;">#1D4ED8</div>
        </div>

        <!-- Delta E 2000 Hero Result -->
        <div class="cddResultHero">
            <div class="cddDeltaScore" id="cddDeltaScore">12.45</div>
            <div class="cddDeltaLabel">ΔE 2000 (CIEDE2000 Color Difference)</div>
            <div class="cddDeltaBadge" id="cddDeltaBadge" style="background: #fef3c7; color: #b45309;">
                Perceptible at a glance
            </div>
        </div>

        <!-- 3 Formula Metrics Breakdown -->
        <div class="cddMetricsGrid">
            <div class="cddMetricCard">
                <div class="cddMetricVal" id="cddValCie76">24.12</div>
                <div class="cddMetricTitle">CIE76 (ΔE 1976)</div>
            </div>
            <div class="cddMetricCard">
                <div class="cddMetricVal" id="cddValCie94">15.80</div>
                <div class="cddMetricTitle">CIE94 (Graphic Arts)</div>
            </div>
            <div class="cddMetricCard">
                <div class="cddMetricVal" id="cddValSim">84.2%</div>
                <div class="cddMetricTitle">Color Similarity %</div>
            </div>
        </div>

        <div class="cddGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-lightbulb" style="color: #d97706;"></i> Understanding Delta E (ΔE) Values</h4>
            <ul class="cddGuideList">
                <li><strong>&le; 1.0:</strong> Not perceptible by the human eye.</li>
                <li><strong>1.0 – 2.0:</strong> Perceptible through close observation by trained eyes.</li>
                <li><strong>2.0 – 10.0:</strong> Perceptible at a glance. Common tolerance for brand print production.</li>
                <li><strong>&gt; 10.0:</strong> Colors are noticeably distinct and different.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const picker1 = document.getElementById('cddPicker1');
    const input1 = document.getElementById('cddInput1');
    const picker2 = document.getElementById('cddPicker2');
    const input2 = document.getElementById('cddInput2');
    const swapBtn = document.getElementById('cddSwapBtn');

    const split1 = document.getElementById('cddSplit1');
    const split2 = document.getElementById('cddSplit2');

    const deltaScore = document.getElementById('cddDeltaScore');
    const deltaBadge = document.getElementById('cddDeltaBadge');

    const valCie76 = document.getElementById('cddValCie76');
    const valCie94 = document.getElementById('cddValCie94');
    const valSim = document.getElementById('cddValSim');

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

    function rgbToLab(r, g, b) {
        let r_ = r / 255, g_ = g / 255, b_ = b / 255;
        r_ = r_ > 0.04045 ? Math.pow((r_ + 0.055) / 1.055, 2.4) : r_ / 12.92;
        g_ = g_ > 0.04045 ? Math.pow((g_ + 0.055) / 1.055, 2.4) : g_ / 12.92;
        b_ = b_ > 0.04045 ? Math.pow((b_ + 0.055) / 1.055, 2.4) : b_ / 12.92;

        let x = (r_ * 0.4124 + g_ * 0.3576 + b_ * 0.1805) / 0.95047;
        let y = (r_ * 0.2126 + g_ * 0.7152 + b_ * 0.0722) / 1.00000;
        let z = (r_ * 0.0193 + g_ * 0.1192 + b_ * 0.9505) / 1.08883;

        x = x > 0.008856 ? Math.pow(x, 1/3) : (7.787 * x) + 16/116;
        y = y > 0.008856 ? Math.pow(y, 1/3) : (7.787 * y) + 16/116;
        z = z > 0.008856 ? Math.pow(z, 1/3) : (7.787 * z) + 16/116;

        return {
            l: (116 * y) - 16,
            a: 500 * (x - y),
            b: 200 * (y - z)
        };
    }

    function deltaE76(lab1, lab2) {
        return Math.sqrt(
            Math.pow(lab2.l - lab1.l, 2) +
            Math.pow(lab2.a - lab1.a, 2) +
            Math.pow(lab2.b - lab1.b, 2)
        );
    }

    function deltaE94(lab1, lab2) {
        let dl = lab1.l - lab2.l;
        let c1 = Math.sqrt(lab1.a * lab1.a + lab1.b * lab1.b);
        let c2 = Math.sqrt(lab2.a * lab2.a + lab2.b * lab2.b);
        let dc = c1 - c2;
        let da = lab1.a - lab2.a;
        let db = lab1.b - lab2.b;
        let dh2 = (da * da) + (db * db) - (dc * dc);
        let dh = dh2 < 0 ? 0 : Math.sqrt(dh2);

        let sl = 1;
        let sc = 1 + 0.045 * c1;
        let sh = 1 + 0.015 * c1;

        return Math.sqrt(
            Math.pow(dl / sl, 2) +
            Math.pow(dc / sc, 2) +
            Math.pow(dh / sh, 2)
        );
    }

    function deltaE2000(lab1, lab2) {
        let l1 = lab1.l, a1 = lab1.a, b1 = lab1.b;
        let l2 = lab2.l, a2 = lab2.a, b2 = lab2.b;

        let c1 = Math.sqrt(a1 * a1 + b1 * b1);
        let c2 = Math.sqrt(a2 * a2 + b2 * b2);
        let c_bar = (c1 + c2) / 2;

        let g = 0.5 * (1 - Math.sqrt(Math.pow(c_bar, 7) / (Math.pow(c_bar, 7) + Math.pow(25, 7))));
        let a1_prime = (1 + g) * a1;
        let a2_prime = (1 + g) * a2;

        let c1_prime = Math.sqrt(a1_prime * a1_prime + b1 * b1);
        let c2_prime = Math.sqrt(a2_prime * a2_prime + b2 * b2);

        let h1_prime = (Math.atan2(b1, a1_prime) * 180 / Math.PI + 360) % 360;
        let h2_prime = (Math.atan2(b2, a2_prime) * 180 / Math.PI + 360) % 360;

        let delta_l_prime = l2 - l1;
        let delta_c_prime = c2_prime - c1_prime;

        let delta_h_prime = 0;
        if (c1_prime * c2_prime !== 0) {
            let diff = h2_prime - h1_prime;
            if (Math.abs(diff) <= 180) delta_h_prime = diff;
            else if (diff > 180) delta_h_prime = diff - 360;
            else delta_h_prime = diff + 360;
        }
        let delta_H_prime = 2 * Math.sqrt(c1_prime * c2_prime) * Math.sin((delta_h_prime / 2) * Math.PI / 180);

        let l_bar_prime = (l1 + l2) / 2;
        let c_bar_prime = (c1_prime + c2_prime) / 2;

        let h_bar_prime = 0;
        if (c1_prime * c2_prime !== 0) {
            let diff = Math.abs(h1_prime - h2_prime);
            if (diff <= 180) h_bar_prime = (h1_prime + h2_prime) / 2;
            else if (h1_prime + h2_prime < 360) h_bar_prime = (h1_prime + h2_prime + 360) / 2;
            else h_bar_prime = (h1_prime + h2_prime - 360) / 2;
        }

        let t = 1 - 0.17 * Math.cos((h_bar_prime - 30) * Math.PI / 180) +
                0.24 * Math.cos((2 * h_bar_prime) * Math.PI / 180) +
                0.32 * Math.cos((3 * h_bar_prime + 6) * Math.PI / 180) -
                0.20 * Math.cos((4 * h_bar_prime - 63) * Math.PI / 180);

        let s_l = 1 + (0.015 * Math.pow(l_bar_prime - 50, 2)) / Math.sqrt(20 + Math.pow(l_bar_prime - 50, 2));
        let s_c = 1 + 0.045 * c_bar_prime;
        let s_h = 1 + 0.015 * c_bar_prime * t;

        let delta_theta = 30 * Math.exp(-Math.pow((h_bar_prime - 275) / 25, 2));
        let r_c = 2 * Math.sqrt(Math.pow(c_bar_prime, 7) / (Math.pow(c_bar_prime, 7) + Math.pow(25, 7)));
        let r_t = -Math.sin(2 * delta_theta * Math.PI / 180) * r_c;

        return Math.sqrt(
            Math.pow(delta_l_prime / s_l, 2) +
            Math.pow(delta_c_prime / s_c, 2) +
            Math.pow(delta_H_prime / s_h, 2) +
            r_t * (delta_c_prime / s_c) * (delta_H_prime / s_h)
        );
    }

    function calculate() {
        const hex1 = input1.value;
        const hex2 = input2.value;

        const rgb1 = hexToRgb(hex1);
        const rgb2 = hexToRgb(hex2);

        const lab1 = rgbToLab(rgb1.r, rgb1.g, rgb1.b);
        const lab2 = rgbToLab(rgb2.r, rgb2.g, rgb2.b);

        split1.style.background = hex1;
        split1.textContent = hex1;
        split2.style.background = hex2;
        split2.textContent = hex2;

        const de2000 = deltaE2000(lab1, lab2);
        const de76 = deltaE76(lab1, lab2);
        const de94 = deltaE94(lab1, lab2);

        deltaScore.textContent = de2000.toFixed(2);
        valCie76.textContent = de76.toFixed(2);
        valCie94.textContent = de94.toFixed(2);

        const simPct = Math.max(0, Math.min(100, 100 - (de2000 * 1.5)));
        valSim.textContent = simPct.toFixed(1) + '%';

        if (de2000 <= 1.0) {
            deltaBadge.textContent = 'Imperceptible to human eye (ΔE ≤ 1.0)';
            deltaBadge.style.background = '#dcfce7';
            deltaBadge.style.color = '#15803d';
        } else if (de2000 <= 2.0) {
            deltaBadge.textContent = 'Perceptible through close inspection (1.0 < ΔE ≤ 2.0)';
            deltaBadge.style.background = '#e0e7ff';
            deltaBadge.style.color = '#4338ca';
        } else if (de2000 <= 10.0) {
            deltaBadge.textContent = 'Perceptible at a glance (2.0 < ΔE ≤ 10.0)';
            deltaBadge.style.background = '#fef3c7';
            deltaBadge.style.color = '#b45309';
        } else {
            deltaBadge.textContent = 'Noticeably different colors (ΔE > 10.0)';
            deltaBadge.style.background = '#fee2e2';
            deltaBadge.style.color = '#b91c1c';
        }
    }

    picker1.addEventListener('input', function() {
        input1.value = this.value.toUpperCase();
        calculate();
    });
    input1.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker1.value = this.value;
            calculate();
        }
    });

    picker2.addEventListener('input', function() {
        input2.value = this.value.toUpperCase();
        calculate();
    });
    input2.addEventListener('input', function() {
        if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
            picker2.value = this.value;
            calculate();
        }
    });

    swapBtn.addEventListener('click', function() {
        const temp = input1.value;
        input1.value = input2.value;
        input2.value = temp;
        picker1.value = input1.value;
        picker2.value = input2.value;
        calculate();
    });

    calculate();
});
</script>
@endsection
