@extends('layouts.app', ['title' => 'Waist-to-Height Ratio Calculator (WHtR) - Cardiometabolic Health Risk', 'platforms' => $platforms])

@section('content')
<style>
    .whtrCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .whtrCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .whtrCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .whtrCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .whtrCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .whtrCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .whtrTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .whtrTabBtn {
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
    .whtrTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Form Grids */
    .whtrFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .whtrField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .whtrField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .whtrInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .whtrInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
    }

    /* Hero Banner */
    .whtrHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resWhtrBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Visual Gauge Bar */
    .whtrGaugeTrack {
        height: 16px;
        border-radius: 99px;
        background: linear-gradient(to right, #38bdf8 0%, #22c55e 35%, #eab308 55%, #f97316 75%, #ef4444 100%);
        position: relative;
        margin: 18px 0 10px 0;
    }
    .whtrGaugePointer {
        position: absolute;
        top: -6px;
        width: 6px;
        height: 28px;
        background: #ffffff;
        border: 2px solid #0f172a;
        border-radius: 4px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4);
        transform: translateX(-50%);
        transition: left 0.3s;
    }

    /* Metrics Grid */
    .whtrStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .whtrStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .whtrStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .whtrStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Schedule Table */
    .whtrTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .whtrTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .whtrTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .whtrTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .whtrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .whtrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="whtrCalcWrap">
    <div class="whtrCalcHeader">
        <div class="whtrCalcBadge"><i class="fas fa-ruler-combined"></i> Central Adiposity &amp; Cardiometabolic Health Engine</div>
        <h1 class="whtrCalcTitle">Waist-to-Height Ratio Calculator</h1>
        <p class="whtrCalcSub">Assess abdominal visceral fat distribution, cardiometabolic disease risk, and ideal waist circumference targets.</p>
    </div>

    <div class="whtrCalcCard">
        <!-- Tabs -->
        <div class="whtrTabs">
            <button type="button" class="whtrTabBtn active" id="tabModeMetric"><i class="fas fa-ruler"></i> Metric (Centimeters)</button>
            <button type="button" class="whtrTabBtn" id="tabModeImperial"><i class="fas fa-ruler-vertical"></i> Imperial (Inches / Feet)</button>
        </div>

        <!-- Form Inputs -->
        <div class="whtrFormGrid">
            <!-- Gender -->
            <div class="whtrField">
                <label for="whGender"><i class="fas fa-venus-mars" style="color: #0284c7;"></i> Biological Sex:</label>
                <select id="whGender" class="whtrInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <!-- Height -->
            <div class="whtrField" id="boxWhHeightMetric">
                <label for="whHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="whHeightCm" class="whtrInput" value="178" min="50" max="260" step="0.5">
            </div>

            <div class="whtrField" id="boxWhHeightImperial" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="whHeightFt" class="whtrInput" value="5" min="2" max="8" style="flex: 1;" placeholder="Feet">
                    <input type="number" id="whHeightIn" class="whtrInput" value="10" min="0" max="11" style="flex: 1;" placeholder="Inches">
                </div>
            </div>

            <!-- Waist Circumference -->
            <div class="whtrField" id="boxWhWaistMetric">
                <label for="whWaistCm"><i class="fas fa-circle-notch" style="color: #ea580c;"></i> Waist Circumference (cm):</label>
                <input type="number" id="whWaistCm" class="whtrInput" value="82" min="30" max="200" step="0.5">
            </div>

            <div class="whtrField" id="boxWhWaistImperial" style="display: none;">
                <label for="whWaistIn"><i class="fas fa-circle-notch" style="color: #ea580c;"></i> Waist Circumference (Inches):</label>
                <input type="number" id="whWaistIn" class="whtrInput" value="32" min="15" max="90" step="0.25">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_861f31e9" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Waist To Height Ratio
            </button>
            <button type="button" id="btnResetTool_861f31e9" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="whtrHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Waist-to-Height Ratio (WHtR)</div>
            <div class="resWhtrBig" id="resWhtrBig">0.46 &bull; Healthy Weight</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Ideal Waist Range: 71.2 &ndash; 87.2 cm &bull; Low Cardiometabolic Risk</div>

            <!-- Gauge Spectrum Track -->
            <div class="whtrGaugeTrack">
                <div class="whtrGaugePointer" id="whtrPointer" style="left: 45%;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; font-weight: 700;">
                <span>Underweight (&lt;0.35)</span>
                <span>Healthy (0.40 - 0.49)</span>
                <span>Overweight (0.50 - 0.57)</span>
                <span>Very High Risk (&gt;0.64)</span>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="whtrStatsGrid">
            <div class="whtrStatBox">
                <div class="whtrStatLbl">Health Risk Level</div>
                <div class="whtrStatVal" id="stRisk" style="color: #059669;">Low / Optimal</div>
            </div>
            <div class="whtrStatBox">
                <div class="whtrStatLbl">Ideal Max Waist (&lt;0.50)</div>
                <div class="whtrStatVal" id="stMaxWaist" style="color: #0284c7;">&lt; 89.0 cm (35.0 in)</div>
            </div>
            <div class="whtrStatBox">
                <div class="whtrStatLbl">Difference from Target</div>
                <div class="whtrStatVal" id="stDelta" style="color: #4f46e5;">7.0 cm below limit</div>
            </div>
            <div class="whtrStatBox">
                <div class="whtrStatLbl">WHtR Boundary Ratio</div>
                <div class="whtrStatVal" id="stRatio" style="color: #ea580c;">46.1% of Height</div>
            </div>
        </div>

        <!-- Clinical Classification Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #0284c7;"></i> Waist-to-Height Ratio (WHtR) Clinical Classification Spectrum:</div>
        <div class="whtrTableWrap">
            <table class="whtrTable">
                <thead>
                    <tr>
                        <th>Classification</th>
                        <th>Male WHtR</th>
                        <th>Female WHtR</th>
                        <th>Cardiometabolic Risk</th>
                    </tr>
                </thead>
                <tbody>
                    <tr id="rowUnder">
                        <td><strong>Extremely Slim / Underweight</strong></td>
                        <td>&lt; 0.35</td>
                        <td>&lt; 0.35</td>
                        <td><span style="color: #0284c7; font-weight: 700;">Increased Nutritional Risk</span></td>
                    </tr>
                    <tr id="rowHealthy" style="background: #f0fdf4;">
                        <td><strong>Healthy / Ideal Range</strong></td>
                        <td>0.35 &ndash; 0.49</td>
                        <td>0.35 &ndash; 0.48</td>
                        <td><strong style="color: #059669;">Lowest Cardiovascular &amp; Diabetes Risk</strong></td>
                    </tr>
                    <tr id="rowOver">
                        <td><strong>Overweight / Increased Risk</strong></td>
                        <td>0.50 &ndash; 0.57</td>
                        <td>0.49 &ndash; 0.53</td>
                        <td><span style="color: #d97706; font-weight: 700;">Moderate Cardiometabolic Risk</span></td>
                    </tr>
                    <tr id="rowVery">
                        <td><strong>Very Overweight / High Risk</strong></td>
                        <td>0.58 &ndash; 0.63</td>
                        <td>0.54 &ndash; 0.57</td>
                        <td><strong style="color: #ea580c;">High Risk of Hypertension &amp; T2D</strong></td>
                    </tr>
                    <tr id="rowObese">
                        <td><strong>Extremely Obese / Very High Risk</strong></td>
                        <td>&ge; 0.64</td>
                        <td>&ge; 0.58</td>
                        <td><strong style="color: #dc2626;">Severe Cardiometabolic &amp; Stroke Risk</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="whtrGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Why WHtR is Superior to BMI</h4>
            <ul class="whtrGuideList">
                <li><strong>"Keep Your Waist to Less Than Half Your Height":</strong> Clinical meta-analyses by Dr. Margaret Ashwell demonstrate that Waist-to-Height Ratio ($<0.50$) is significantly more accurate than BMI at predicting visceral ectopic fat, type 2 diabetes, and early cardiovascular mortality.</li>
                <li><strong>How to Measure:</strong> Measure midway between the lowest rib and the top of the iliac crest (hip bone) after a normal exhalation.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabModeMetric = document.getElementById('tabModeMetric');
    const tabModeImperial = document.getElementById('tabModeImperial');

    const boxWhHeightMetric = document.getElementById('boxWhHeightMetric');
    const boxWhHeightImperial = document.getElementById('boxWhHeightImperial');
    const boxWhWaistMetric = document.getElementById('boxWhWaistMetric');
    const boxWhWaistImperial = document.getElementById('boxWhWaistImperial');

    const whGender = document.getElementById('whGender');
    const whHeightCm = document.getElementById('whHeightCm');
    const whHeightFt = document.getElementById('whHeightFt');
    const whHeightIn = document.getElementById('whHeightIn');
    const whWaistCm = document.getElementById('whWaistCm');
    const whWaistIn = document.getElementById('whWaistIn');

    const resWhtrBig = document.getElementById('resWhtrBig');
    const resSummary = document.getElementById('resSummary');
    const whtrPointer = document.getElementById('whtrPointer');

    const stRisk = document.getElementById('stRisk');
    const stMaxWaist = document.getElementById('stMaxWaist');
    const stDelta = document.getElementById('stDelta');
    const stRatio = document.getElementById('stRatio');

    let mode = 'metric'; // 'metric' or 'imperial'

    tabModeMetric.onclick = () => {
        mode = 'metric';
        tabModeMetric.classList.add('active');
        tabModeImperial.classList.remove('active');
        boxWhHeightMetric.style.display = 'flex';
        boxWhHeightImperial.style.display = 'none';
        boxWhWaistMetric.style.display = 'flex';
        boxWhWaistImperial.style.display = 'none';
        calculate();
    };

    tabModeImperial.onclick = () => {
        mode = 'imperial';
        tabModeImperial.classList.add('active');
        tabModeMetric.classList.remove('active');
        boxWhHeightMetric.style.display = 'none';
        boxWhHeightImperial.style.display = 'flex';
        boxWhWaistMetric.style.display = 'none';
        boxWhWaistImperial.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 0;
        let waistCm = 0;

        if (mode === 'metric') {
            heightCm = parseFloat(whHeightCm.value) || 178;
            waistCm = parseFloat(whWaistCm.value) || 82;
        } else {
            const ft = parseFloat(whHeightFt.value) || 5;
            const inch = parseFloat(whHeightIn.value) || 10;
            heightCm = ((ft * 12) + inch) * 2.54;
            const wIn = parseFloat(whWaistIn.value) || 32;
            waistCm = wIn * 2.54;
        }

        const isMale = whGender.value === 'male';
        const whtr = heightCm > 0 ? waistCm / heightCm : 0;

        let category = 'Healthy Weight';
        let riskColor = '#059669';
        let riskLabel = 'Low / Optimal';

        if (whtr < 0.35) {
            category = 'Extremely Slim / Underweight';
            riskColor = '#38bdf8';
            riskLabel = 'Increased Nutritional Risk';
        } else if (isMale ? (whtr < 0.50) : (whtr < 0.49)) {
            category = 'Healthy / Ideal Range';
            riskColor = '#22c55e';
            riskLabel = 'Lowest Cardiovascular Risk';
        } else if (isMale ? (whtr < 0.58) : (whtr < 0.54)) {
            category = 'Overweight / Increased Risk';
            riskColor = '#eab308';
            riskLabel = 'Moderate Cardiometabolic Risk';
        } else if (isMale ? (whtr < 0.64) : (whtr < 0.58)) {
            category = 'Very Overweight / High Risk';
            riskColor = '#f97316';
            riskLabel = 'High Cardiovascular & Diabetes Risk';
        } else {
            category = 'Extremely Obese / Very High Risk';
            riskColor = '#ef4444';
            riskLabel = 'Severe Cardiometabolic Risk';
        }

        // Pointer: map 0.30 -> 0.70 to 0% -> 100%
        const gaugePct = Math.min(100, Math.max(0, ((whtr - 0.30) / (0.70 - 0.30)) * 100));
        whtrPointer.style.left = `${gaugePct}%`;

        const idealMaxCm = heightCm * 0.50;
        const idealMaxIn = idealMaxCm / 2.54;
        const deltaCm = idealMaxCm - waistCm;
        const deltaIn = deltaCm / 2.54;

        resWhtrBig.textContent = `${whtr.toFixed(2)} \u2022 ${category}`;
        resWhtrBig.style.color = riskColor;

        if (mode === 'metric') {
            resSummary.textContent = `Ideal Waist Limit: < ${(heightCm * 0.50).toFixed(1)} cm \u2022 Current: ${waistCm.toFixed(1)} cm`;
            stMaxWaist.textContent = `< ${(idealMaxCm).toFixed(1)} cm`;
            stDelta.textContent = deltaCm >= 0 ? `${deltaCm.toFixed(1)} cm below limit` : `${Math.abs(deltaCm).toFixed(1)} cm above limit`;
        } else {
            resSummary.textContent = `Ideal Waist Limit: < ${(idealMaxIn).toFixed(1)} in \u2022 Current: ${(waistCm / 2.54).toFixed(1)} in`;
            stMaxWaist.textContent = `< ${(idealMaxIn).toFixed(1)} in`;
            stDelta.textContent = deltaIn >= 0 ? `${deltaIn.toFixed(1)} in below limit` : `${Math.abs(deltaIn).toFixed(1)} in above limit`;
        }

        stRisk.textContent = riskLabel;
        stRisk.style.color = riskColor;
        stRatio.textContent = `${(whtr * 100).toFixed(1)}% of Height`;
    }

    [whGender, whHeightCm, whHeightFt, whHeightIn, whWaistCm, whWaistIn].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_861f31e9');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_861f31e9');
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
