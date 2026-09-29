@extends('layouts.app', ['title' => 'Body Fat Calculator - US Navy Method & Lean Body Mass', 'platforms' => $platforms])

@section('content')
<style>
    .bfCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bfCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bfCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(217, 70, 239, 0.15) 0%, rgba(192, 38, 211, 0.15) 100%);
        color: #c026d3;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bfCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bfCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bfCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .bfTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .bfTabBtn {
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
    .bfTabBtn.active {
        background: #fae8ff;
        color: #c026d3;
    }

    /* Form Grids */
    .bfFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .bfField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .bfField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .bfInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .bfInput:focus {
        outline: none;
        border-color: #c026d3;
        box-shadow: 0 0 0 3px rgba(217, 70, 239, 0.15);
    }

    /* Hero Banner */
    .bfHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBfBig {
        font-size: 42px;
        font-weight: 900;
        color: #e879f9;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Visual Gauge Bar */
    .bfGaugeTrack {
        height: 16px;
        border-radius: 99px;
        background: linear-gradient(to right, #38bdf8 0%, #38bdf8 20%, #4ade80 20%, #4ade80 45%, #facc15 45%, #facc15 65%, #fb923c 65%, #fb923c 80%, #f87171 80%, #ef4444 100%);
        position: relative;
        margin: 20px 0 28px 0;
    }
    .bfGaugePointer {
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
    .bfStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .bfStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .bfStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .bfStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .bfTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .bfTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .bfTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .bfTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .bfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bfCalcWrap">
    <div class="bfCalcHeader">
        <div class="bfCalcBadge"><i class="fas fa-person"></i> U.S. Navy Circumference Method &amp; Body Composition</div>
        <h1 class="bfCalcTitle">Body Fat Calculator</h1>
        <p class="bfCalcSub">Estimate your body fat percentage, lean body mass, and fat mass using the official U.S. Navy tape measurement method.</p>
    </div>

    <div class="bfCalcCard">
        <!-- Tabs -->
        <div class="bfTabs">
            <button type="button" class="bfTabBtn active" id="tabBfMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="bfTabBtn" id="tabBfImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="bfFormGrid">
            <div class="bfField">
                <label for="bfGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="bfGender" class="bfInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="bfField">
                <label for="bfAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="bfAge" class="bfInput" value="28" min="10" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="bfField" id="boxBfMetricHeight">
                <label for="bfHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="bfHeightCm" class="bfInput" value="175" min="100" max="250" step="0.1">
            </div>

            <div class="bfField" id="boxBfMetricWeight">
                <label for="bfWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (kg):</label>
                <input type="number" id="bfWeightKg" class="bfInput" value="75" min="20" max="300" step="0.1">
            </div>

            <div class="bfField" id="boxBfMetricNeck">
                <label for="bfNeckCm"><i class="fas fa-tape" style="color: #c026d3;"></i> Neck Circumference (cm):</label>
                <input type="number" id="bfNeckCm" class="bfInput" value="38" min="15" max="80" step="0.1">
            </div>

            <div class="bfField" id="boxBfMetricWaist">
                <label for="bfWaistCm"><i class="fas fa-tape" style="color: #ea580c;"></i> Waist Circumference (cm):</label>
                <input type="number" id="bfWaistCm" class="bfInput" value="85" min="30" max="180" step="0.1">
            </div>

            <div class="bfField" id="boxBfMetricHip" style="display: none;">
                <label for="bfHipCm"><i class="fas fa-tape" style="color: #0284c7;"></i> Hip Circumference (cm):</label>
                <input type="number" id="bfHipCm" class="bfInput" value="95" min="40" max="200" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="bfField" id="boxBfImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="bfHeightFt" class="bfInput" value="5" min="3" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="bfHeightIn" class="bfInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="bfField" id="boxBfImpWeight" style="display: none;">
                <label for="bfWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (lbs):</label>
                <input type="number" id="bfWeightLbs" class="bfInput" value="165" min="40" max="660" step="0.1">
            </div>

            <div class="bfField" id="boxBfImpNeck" style="display: none;">
                <label for="bfNeckIn"><i class="fas fa-tape" style="color: #c026d3;"></i> Neck (Inches):</label>
                <input type="number" id="bfNeckIn" class="bfInput" value="15.0" min="5" max="30" step="0.1">
            </div>

            <div class="bfField" id="boxBfImpWaist" style="display: none;">
                <label for="bfWaistIn"><i class="fas fa-tape" style="color: #ea580c;"></i> Waist (Inches):</label>
                <input type="number" id="bfWaistIn" class="bfInput" value="33.5" min="15" max="70" step="0.1">
            </div>

            <div class="bfField" id="boxBfImpHip" style="display: none;">
                <label for="bfHipIn"><i class="fas fa-tape" style="color: #0284c7;"></i> Hip (Inches):</label>
                <input type="number" id="bfHipIn" class="bfInput" value="37.5" min="20" max="80" step="0.1">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_edf7204e" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Body Fat
            </button>
            <button type="button" id="btnResetTool_edf7204e" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="bfHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Estimated Body Fat Percentage</div>
            <div class="resBfBig" id="resBfBig">16.4%</div>
            <div style="font-size: 14px; color: #cbd5e1; font-weight: 700;" id="resBfCategory">Category: Fitness &bull; Lean &amp; Athletic Composition</div>
            
            <!-- Gauge Bar -->
            <div class="bfGaugeTrack">
                <div class="bfGaugePointer" id="bfGaugePointer" style="left: 35%;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; font-weight: 700; margin-top: -16px;">
                <span>Essential Fat</span>
                <span>Athletes</span>
                <span>Fitness</span>
                <span>Average</span>
                <span>Obese</span>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="bfStatsGrid">
            <div class="bfStatBox">
                <div class="bfStatLbl">Body Fat Category</div>
                <div class="bfStatVal" id="stBfCat" style="color: #059669;">Fitness</div>
            </div>
            <div class="bfStatBox">
                <div class="bfStatLbl">Total Fat Mass</div>
                <div class="bfStatVal" id="stFatMass" style="color: #ea580c;">12.3 kg</div>
            </div>
            <div class="bfStatBox">
                <div class="bfStatLbl">Lean Body Mass (LBM)</div>
                <div class="bfStatVal" id="stLeanMass" style="color: #4f46e5;">62.7 kg</div>
            </div>
            <div class="bfStatBox">
                <div class="bfStatLbl">Ideal Body Fat Range</div>
                <div class="bfStatVal" id="stIdealRange" style="color: #2563eb;">10 – 20%</div>
            </div>
        </div>

        <!-- ACE Body Fat Categories Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #c026d3;"></i> American Council on Exercise (ACE) Body Fat Standards:</div>
        <div class="bfTableWrap">
            <table class="bfTable">
                <thead>
                    <tr>
                        <th>Classification</th>
                        <th>Men Body Fat %</th>
                        <th>Women Body Fat %</th>
                        <th>Health &amp; Aesthetic Implication</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Essential Fat</strong></td>
                        <td>2% – 5%</td>
                        <td>10% – 13%</td>
                        <td style="color: #38bdf8; font-weight: 700;">Minimum required for physiological survival</td>
                    </tr>
                    <tr>
                        <td><strong>Athletes</strong></td>
                        <td>6% – 13%</td>
                        <td>14% – 20%</td>
                        <td style="color: #059669; font-weight: 700;">Visible muscle striations, peak sports conditioning</td>
                    </tr>
                    <tr style="background: #ecfdf5;">
                        <td><strong>Fitness (Ideal)</strong></td>
                        <td>14% – 17%</td>
                        <td>21% – 24%</td>
                        <td style="color: #059669; font-weight: 800;">Optimal athletic aesthetics, high vitality &amp; energy</td>
                    </tr>
                    <tr>
                        <td><strong>Average (Acceptable)</strong></td>
                        <td>18% – 24%</td>
                        <td>25% – 31%</td>
                        <td style="color: #eab308; font-weight: 700;">Standard healthy population range</td>
                    </tr>
                    <tr>
                        <td><strong>Obese</strong></td>
                        <td>&ge; 25%</td>
                        <td>&ge; 32%</td>
                        <td style="color: #ef4444; font-weight: 700;">Elevated metabolic and cardiovascular risk</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="bfGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #c026d3;"></i> How to Take Accurate Measurements</h4>
            <ul class="bfGuideList">
                <li><strong>Neck:</strong> Measure right below the larynx (Adam's apple), with tape sloping slightly downward to the front.</li>
                <li><strong>Waist (Men):</strong> Measure horizontally around the navel (belly button).</li>
                <li><strong>Waist (Women):</strong> Measure at the narrowest point of the torso (natural waistline).</li>
                <li><strong>Hips (Women only):</strong> Measure at the widest point around the buttocks.</li>
            </ul>
        </div>

        <!-- Related Health & Fitness Tools -->
        <div style="margin-top: 24px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
            <h4 style="margin: 0 0 10px; font-size: 15px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-calculator" style="color: #c026d3;"></i> Explore Related Health &amp; Weight Management Calculators
            </h4>
            <p style="margin: 0 0 12px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
                Track your body composition, clinical weight change percentage, and body metrics:
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="/weight-loss-percentage-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #059669; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-percent"></i> Weight Loss Percentage Calculator
                </a>
                <a href="/weight-loss-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #dc2626; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-fire"></i> Weight Loss Calorie Calculator
                </a>
                <a href="/bmi-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #2563eb; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-heart-pulse"></i> BMI Calculator
                </a>
                <a href="/target-weight-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #4f46e5; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-bullseye"></i> Target Weight Calculator
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBfMetric = document.getElementById('tabBfMetric');
    const tabBfImperial = document.getElementById('tabBfImperial');

    const bfGender = document.getElementById('bfGender');
    const bfAge = document.getElementById('bfAge');

    const boxBfMetricHeight = document.getElementById('boxBfMetricHeight');
    const boxBfMetricWeight = document.getElementById('boxBfMetricWeight');
    const boxBfMetricNeck = document.getElementById('boxBfMetricNeck');
    const boxBfMetricWaist = document.getElementById('boxBfMetricWaist');
    const boxBfMetricHip = document.getElementById('boxBfMetricHip');

    const boxBfImpHeight = document.getElementById('boxBfImpHeight');
    const boxBfImpWeight = document.getElementById('boxBfImpWeight');
    const boxBfImpNeck = document.getElementById('boxBfImpNeck');
    const boxBfImpWaist = document.getElementById('boxBfImpWaist');
    const boxBfImpHip = document.getElementById('boxBfImpHip');

    const bfHeightCm = document.getElementById('bfHeightCm');
    const bfWeightKg = document.getElementById('bfWeightKg');
    const bfNeckCm = document.getElementById('bfNeckCm');
    const bfWaistCm = document.getElementById('bfWaistCm');
    const bfHipCm = document.getElementById('bfHipCm');

    const bfHeightFt = document.getElementById('bfHeightFt');
    const bfHeightIn = document.getElementById('bfHeightIn');
    const bfWeightLbs = document.getElementById('bfWeightLbs');
    const bfNeckIn = document.getElementById('bfNeckIn');
    const bfWaistIn = document.getElementById('bfWaistIn');
    const bfHipIn = document.getElementById('bfHipIn');

    const resBfBig = document.getElementById('resBfBig');
    const resBfCategory = document.getElementById('resBfCategory');
    const bfGaugePointer = document.getElementById('bfGaugePointer');

    const stBfCat = document.getElementById('stBfCat');
    const stFatMass = document.getElementById('stFatMass');
    const stLeanMass = document.getElementById('stLeanMass');
    const stIdealRange = document.getElementById('stIdealRange');

    let unit = 'metric';

    function updateGenderUi() {
        const isFemale = bfGender.value === 'female';
        if (unit === 'metric') {
            boxBfMetricHip.style.display = isFemale ? 'flex' : 'none';
            boxBfImpHip.style.display = 'none';
        } else {
            boxBfImpHip.style.display = isFemale ? 'flex' : 'none';
            boxBfMetricHip.style.display = 'none';
        }
        calculate();
    }

    bfGender.onchange = updateGenderUi;

    tabBfMetric.onclick = () => {
        unit = 'metric';
        tabBfMetric.classList.add('active');
        tabBfImperial.classList.remove('active');
        boxBfMetricHeight.style.display = 'flex';
        boxBfMetricWeight.style.display = 'flex';
        boxBfMetricNeck.style.display = 'flex';
        boxBfMetricWaist.style.display = 'flex';
        boxBfImpHeight.style.display = 'none';
        boxBfImpWeight.style.display = 'none';
        boxBfImpNeck.style.display = 'none';
        boxBfImpWaist.style.display = 'none';
        updateGenderUi();
    };

    tabBfImperial.onclick = () => {
        unit = 'imperial';
        tabBfImperial.classList.add('active');
        tabBfMetric.classList.remove('active');
        boxBfMetricHeight.style.display = 'none';
        boxBfMetricWeight.style.display = 'none';
        boxBfMetricNeck.style.display = 'none';
        boxBfMetricWaist.style.display = 'none';
        boxBfImpHeight.style.display = 'flex';
        boxBfImpWeight.style.display = 'flex';
        boxBfImpNeck.style.display = 'flex';
        boxBfImpWaist.style.display = 'flex';
        updateGenderUi();
    };

    function calculate() {
        let heightCm = 0;
        let weightKg = 0;
        let neckCm = 0;
        let waistCm = 0;
        let hipCm = 0;

        if (unit === 'metric') {
            heightCm = parseFloat(bfHeightCm.value) || 175;
            weightKg = parseFloat(bfWeightKg.value) || 75;
            neckCm = parseFloat(bfNeckCm.value) || 38;
            waistCm = parseFloat(bfWaistCm.value) || 85;
            hipCm = parseFloat(bfHipCm.value) || 95;
        } else {
            const ft = parseFloat(bfHeightFt.value) || 5;
            const inch = parseFloat(bfHeightIn.value) || 9;
            heightCm = ((ft * 12) + inch) * 2.54;
            weightKg = (parseFloat(bfWeightLbs.value) || 165) * 0.453592;
            neckCm = (parseFloat(bfNeckIn.value) || 15) * 2.54;
            waistCm = (parseFloat(bfWaistIn.value) || 33.5) * 2.54;
            hipCm = (parseFloat(bfHipIn.value) || 37.5) * 2.54;
        }

        const isMale = bfGender.value === 'male';
        let bodyFat = 0;

        if (isMale) {
            // US Navy Formula Men: 495 / (1.0324 - 0.19077*log10(waist - neck) + 0.15456*log10(height)) - 450
            const diff = Math.max(1, waistCm - neckCm);
            bodyFat = (495 / (1.0324 - (0.19077 * Math.log10(diff)) + (0.15456 * Math.log10(heightCm)))) - 450;
        } else {
            // US Navy Formula Women: 495 / (1.29579 - 0.35004*log10(waist + hip - neck) + 0.22100*log10(height)) - 450
            const sumDiff = Math.max(1, waistCm + hipCm - neckCm);
            bodyFat = (495 / (1.29579 - (0.35004 * Math.log10(sumDiff)) + (0.22100 * Math.log10(heightCm)))) - 450;
        }

        bodyFat = Math.max(2, Math.min(60, bodyFat));

        const fatMassKg = weightKg * (bodyFat / 100);
        const leanMassKg = weightKg - fatMassKg;

        let category = 'Fitness';
        let color = '#4ade80';

        if (isMale) {
            stIdealRange.textContent = '10 – 20%';
            if (bodyFat < 6) { category = 'Essential Fat'; color = '#38bdf8'; }
            else if (bodyFat < 14) { category = 'Athletes'; color = '#4ade80'; }
            else if (bodyFat < 18) { category = 'Fitness'; color = '#059669'; }
            else if (bodyFat < 25) { category = 'Average'; color = '#facc15'; }
            else { category = 'Obese'; color = '#ef4444'; }
        } else {
            stIdealRange.textContent = '18 – 28%';
            if (bodyFat < 14) { category = 'Essential Fat'; color = '#38bdf8'; }
            else if (bodyFat < 21) { category = 'Athletes'; color = '#4ade80'; }
            else if (bodyFat < 25) { category = 'Fitness'; color = '#059669'; }
            else if (bodyFat < 32) { category = 'Average'; color = '#facc15'; }
            else { category = 'Obese'; color = '#ef4444'; }
        }

        const gaugePct = Math.max(0, Math.min(100, ((bodyFat - 2) / (45 - 2)) * 100));

        resBfBig.textContent = `${bodyFat.toFixed(1)}%`;
        resBfCategory.innerHTML = `Category: <strong style="color: ${color};">${category}</strong>`;
        bfGaugePointer.style.left = `${gaugePct}%`;

        stBfCat.textContent = category;
        stBfCat.style.color = color;

        if (unit === 'metric') {
            stFatMass.textContent = `${fatMassKg.toFixed(1)} kg`;
            stLeanMass.textContent = `${leanMassKg.toFixed(1)} kg`;
        } else {
            stFatMass.textContent = `${(fatMassKg * 2.20462).toFixed(1)} lbs`;
            stLeanMass.textContent = `${(leanMassKg * 2.20462).toFixed(1)} lbs`;
        }
    }

    [bfGender, bfAge, bfHeightCm, bfWeightKg, bfNeckCm, bfWaistCm, bfHipCm, bfHeightFt, bfHeightIn, bfWeightLbs, bfNeckIn, bfWaistIn, bfHipIn].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_edf7204e');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            updateGenderUi();
        });
    }
    const btnReset = document.getElementById('btnResetTool_edf7204e');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            updateGenderUi();
        });
    }
});
</script>
@endsection
