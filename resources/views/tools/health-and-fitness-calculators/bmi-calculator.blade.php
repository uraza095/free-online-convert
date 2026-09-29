@extends('layouts.app', ['title' => 'Body Mass Index Calculator (BMI) - Healthy Weight & WHO Categories', 'platforms' => $platforms])

@section('content')
<style>
    .bmiCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bmiCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bmiCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bmiCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bmiCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bmiCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .bmiTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .bmiTabBtn {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .bmiTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .bmiFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .bmiField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .bmiField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .bmiInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .bmiInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .bmiHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBmiBig {
        font-size: 44px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Visual Gauge Bar */
    .bmiGaugeTrack {
        height: 16px;
        border-radius: 99px;
        background: linear-gradient(to right, #38bdf8 0%, #38bdf8 18.5%, #4ade80 18.5%, #4ade80 25%, #facc15 25%, #facc15 30%, #fb923c 30%, #fb923c 35%, #f87171 35%, #ef4444 100%);
        position: relative;
        margin: 20px 0 28px 0;
    }
    .bmiGaugePointer {
        position: absolute;
        top: -6px;
        width: 14px;
        height: 28px;
        background: #0f172a;
        border: 2px solid #ffffff;
        border-radius: 6px;
        transform: translateX(-50%);
        transition: left 0.3s ease-out;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    /* Metrics Grid */
    .bmiStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .bmiStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .bmiStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .bmiStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .bmiTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .bmiTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .bmiTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .bmiTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .bmiGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bmiGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bmiCalcWrap">
    <div class="bmiCalcHeader">
        <div class="bmiCalcBadge"><i class="fas fa-heart-pulse"></i> World Health Organization (WHO) BMI Standard</div>
        <h1 class="bmiCalcTitle">Body Mass Index Calculator</h1>
        <p class="bmiCalcSub">Calculate your Body Mass Index (BMI), identify your WHO weight category, and determine your ideal healthy weight target.</p>
    </div>

    <div class="bmiCalcCard">
        <!-- Tabs -->
        <div class="bmiTabs">
            <button type="button" class="bmiTabBtn active" id="tabMetric"><i class="fas fa-ruler"></i> Metric Units (cm, kg)</button>
            <button type="button" class="bmiTabBtn" id="tabImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="bmiFormGrid">
            <div class="bmiField">
                <label for="bmGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="bmGender" class="bmiInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="bmiField">
                <label for="bmAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="bmAge" class="bmiInput" value="28" min="2" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="bmiField" id="boxMetricHeight">
                <label for="bmHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="bmHeightCm" class="bmiInput" value="175" min="50" max="260" step="0.1">
            </div>

            <div class="bmiField" id="boxMetricWeight">
                <label for="bmWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (kg):</label>
                <input type="number" id="bmWeightKg" class="bmiInput" value="70" min="10" max="400" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="bmiField" id="boxImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="bmHeightFt" class="bmiInput" value="5" min="1" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="bmHeightIn" class="bmiInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="bmiField" id="boxImpWeight" style="display: none;">
                <label for="bmWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (lbs):</label>
                <input type="number" id="bmWeightLbs" class="bmiInput" value="154" min="20" max="800" step="0.1">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_3b667624" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Bmi
            </button>
            <button type="button" id="btnResetTool_3b667624" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="bmiHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Your Body Mass Index (BMI)</div>
            <div class="resBmiBig" id="resBmiBig">22.9 kg/m²</div>
            <div style="font-size: 14px; color: #cbd5e1; font-weight: 700;" id="resCategory">Category: Normal Weight &bull; Healthy &amp; Optimal</div>
            
            <!-- Gauge Bar -->
            <div class="bmiGaugeTrack">
                <div class="bmiGaugePointer" id="gaugePointer" style="left: 45%;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; font-weight: 700; margin-top: -16px;">
                <span>Underweight (&lt;18.5)</span>
                <span>Normal (18.5–24.9)</span>
                <span>Overweight (25–29.9)</span>
                <span>Obese (30+)</span>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="bmiStatsGrid">
            <div class="bmiStatBox">
                <div class="bmiStatLbl">WHO Classification</div>
                <div class="bmiStatVal" id="stCategory" style="color: #059669;">Normal</div>
            </div>
            <div class="bmiStatBox">
                <div class="bmiStatLbl">Healthy Weight Range</div>
                <div class="bmiStatVal" id="stHealthyRange" style="color: #2563eb;">56.7 – 76.3 kg</div>
            </div>
            <div class="bmiStatBox">
                <div class="bmiStatLbl">BMI Prime</div>
                <div class="bmiStatVal" id="stBmiPrime" style="color: #4f46e5;">0.91</div>
            </div>
            <div class="bmiStatBox">
                <div class="bmiStatLbl">Ponderal Index</div>
                <div class="bmiStatVal" id="stPonderal">13.06 kg/m³</div>
            </div>
        </div>

        <!-- WHO Classification Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> WHO Adult BMI Weight Classifications:</div>
        <div class="bmiTableWrap">
            <table class="bmiTable">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>BMI Range (kg/m²)</th>
                        <th>BMI Prime</th>
                        <th>Health Risk Level</th>
                    </tr>
                </thead>
                <tbody>
                    <tr id="rowUnder">
                        <td><strong>Underweight (Severe to Mild)</strong></td>
                        <td>&lt; 18.5</td>
                        <td>&lt; 0.74</td>
                        <td style="color: #38bdf8; font-weight: 700;">Elevated (Nutritional Deficiency)</td>
                    </tr>
                    <tr id="rowNormal" style="background: #ecfdf5;">
                        <td><strong>Normal Weight (Healthy)</strong></td>
                        <td>18.5 – 24.9</td>
                        <td>0.74 – 0.99</td>
                        <td style="color: #059669; font-weight: 700;">Low Risk (Optimal)</td>
                    </tr>
                    <tr id="rowOver">
                        <td><strong>Overweight (Pre-obese)</strong></td>
                        <td>25.0 – 29.9</td>
                        <td>1.00 – 1.19</td>
                        <td style="color: #eab308; font-weight: 700;">Increased Risk</td>
                    </tr>
                    <tr id="rowObese1">
                        <td><strong>Obese Class I (Moderate)</strong></td>
                        <td>30.0 – 34.9</td>
                        <td>1.20 – 1.39</td>
                        <td style="color: #ea580c; font-weight: 700;">High Risk</td>
                    </tr>
                    <tr id="rowObese2">
                        <td><strong>Obese Class II (Severe)</strong></td>
                        <td>35.0 – 39.9</td>
                        <td>1.40 – 1.59</td>
                        <td style="color: #dc2626; font-weight: 700;">Very High Risk</td>
                    </tr>
                    <tr id="rowObese3">
                        <td><strong>Obese Class III (Very Severe)</strong></td>
                        <td>&ge; 40.0</td>
                        <td>&ge; 1.60</td>
                        <td style="color: #991b1b; font-weight: 800;">Extremely High Risk</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Related Health & Fitness Tools -->
        <div style="margin-top: 24px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
            <h4 style="margin: 0 0 10px; font-size: 15px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-calculator text-emerald-600"></i> Explore Related Health &amp; Weight Management Calculators
            </h4>
            <p style="margin: 0 0 12px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
                Track your body composition, clinical weight change percentage, and target goals:
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="/weight-loss-percentage-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #059669; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-percent text-emerald-600"></i> Weight Loss Percentage Calculator &rarr;
                </a>
                <a href="/body-fat-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-ruler-combined text-purple-600"></i> Body Fat Calculator
                </a>
                <a href="/weight-loss-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-fire-flame-curved text-red-500"></i> Weight Loss Calculator
                </a>
                <a href="/target-weight-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-bullseye text-blue-600"></i> Target Weight Calculator
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabMetric = document.getElementById('tabMetric');
    const tabImperial = document.getElementById('tabImperial');

    const boxMetricHeight = document.getElementById('boxMetricHeight');
    const boxMetricWeight = document.getElementById('boxMetricWeight');
    const boxImpHeight = document.getElementById('boxImpHeight');
    const boxImpWeight = document.getElementById('boxImpWeight');

    const bmHeightCm = document.getElementById('bmHeightCm');
    const bmWeightKg = document.getElementById('bmWeightKg');
    const bmHeightFt = document.getElementById('bmHeightFt');
    const bmHeightIn = document.getElementById('bmHeightIn');
    const bmWeightLbs = document.getElementById('bmWeightLbs');

    const resBmiBig = document.getElementById('resBmiBig');
    const resCategory = document.getElementById('resCategory');
    const gaugePointer = document.getElementById('gaugePointer');

    const stCategory = document.getElementById('stCategory');
    const stHealthyRange = document.getElementById('stHealthyRange');
    const stBmiPrime = document.getElementById('stBmiPrime');
    const stPonderal = document.getElementById('stPonderal');

    let unit = 'metric';

    tabMetric.onclick = () => {
        unit = 'metric';
        tabMetric.classList.add('active');
        tabImperial.classList.remove('active');
        boxMetricHeight.style.display = 'flex';
        boxMetricWeight.style.display = 'flex';
        boxImpHeight.style.display = 'none';
        boxImpWeight.style.display = 'none';
        calculate();
    };

    tabImperial.onclick = () => {
        unit = 'imperial';
        tabImperial.classList.add('active');
        tabMetric.classList.remove('active');
        boxMetricHeight.style.display = 'none';
        boxMetricWeight.style.display = 'none';
        boxImpHeight.style.display = 'flex';
        boxImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightMeters = 0;
        let weightKg = 0;

        if (unit === 'metric') {
            const cm = parseFloat(bmHeightCm.value) || 175;
            weightKg = parseFloat(bmWeightKg.value) || 70;
            heightMeters = cm / 100;
        } else {
            const ft = parseFloat(bmHeightFt.value) || 5;
            const inch = parseFloat(bmHeightIn.value) || 9;
            const totalInches = (ft * 12) + inch;
            const lbs = parseFloat(bmWeightLbs.value) || 154;

            heightMeters = totalInches * 0.0254;
            weightKg = lbs * 0.453592;
        }

        if (heightMeters <= 0 || weightKg <= 0) return;

        const bmi = weightKg / (heightMeters * heightMeters);
        const bmiPrime = bmi / 25.0;
        const ponderalIndex = weightKg / Math.pow(heightMeters, 3);

        // Healthy weight range (BMI 18.5 to 24.9)
        const minHealthyKg = 18.5 * (heightMeters * heightMeters);
        const maxHealthyKg = 24.9 * (heightMeters * heightMeters);

        let category = 'Normal Weight';
        let color = '#34d399';

        if (bmi < 18.5) {
            category = 'Underweight';
            color = '#38bdf8';
        } else if (bmi < 25.0) {
            category = 'Normal Weight';
            color = '#34d399';
        } else if (bmi < 30.0) {
            category = 'Overweight';
            color = '#facc15';
        } else if (bmi < 35.0) {
            category = 'Obese Class I (Moderate)';
            color = '#fb923c';
        } else if (bmi < 40.0) {
            category = 'Obese Class II (Severe)';
            color = '#f87171';
        } else {
            category = 'Obese Class III (Very Severe)';
            color = '#ef4444';
        }

        // Gauge percentage: 10 BMI -> 0%, 40 BMI -> 100%
        const gaugePct = Math.max(0, Math.min(100, ((bmi - 10) / (40 - 10)) * 100));

        resBmiBig.textContent = `${bmi.toFixed(1)} kg/m²`;
        resBmiBig.style.color = color;
        resCategory.innerHTML = `Category: <strong>${category}</strong>`;
        gaugePointer.style.left = `${gaugePct}%`;

        stCategory.textContent = category;
        stCategory.style.color = color;

        if (unit === 'metric') {
            stHealthyRange.textContent = `${minHealthyKg.toFixed(1)} – ${maxHealthyKg.toFixed(1)} kg`;
        } else {
            const minLbs = minHealthyKg * 2.20462;
            const maxLbs = maxHealthyKg * 2.20462;
            stHealthyRange.textContent = `${minLbs.toFixed(1)} – ${maxLbs.toFixed(1)} lbs`;
        }

        stBmiPrime.textContent = bmiPrime.toFixed(2);
        stPonderal.textContent = `${ponderalIndex.toFixed(2)} kg/m³`;
    }

    [bmHeightCm, bmWeightKg, bmHeightFt, bmHeightIn, bmWeightLbs].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_3b667624');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_3b667624');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection

