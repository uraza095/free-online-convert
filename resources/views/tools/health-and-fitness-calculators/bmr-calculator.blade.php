@extends('layouts.app', ['title' => 'BMR Calculator - Basal Metabolic Rate & Multi-Formula Analyzer', 'platforms' => $platforms])

@section('content')
<style>
    .bmrCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bmrCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bmrCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(147, 51, 234, 0.15) 0%, rgba(126, 34, 206, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bmrCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bmrCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bmrCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .bmrTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .bmrTabBtn {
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
    .bmrTabBtn.active {
        background: #f3e8ff;
        color: #9333ea;
    }

    /* Form Grids */
    .bmrFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .bmrField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .bmrField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .bmrInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .bmrInput:focus {
        outline: none;
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }

    /* Hero Banner */
    .bmrHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBmrBig {
        font-size: 42px;
        font-weight: 900;
        color: #c084fc;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .bmrStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .bmrStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .bmrStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .bmrStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .bmrTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .bmrTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .bmrTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .bmrTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .bmrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bmrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bmrCalcWrap">
    <div class="bmrCalcHeader">
        <div class="bmrCalcBadge"><i class="fas fa-heartbeat"></i> Basal Metabolic Rate (BMR) Multi-Formula Solver</div>
        <h1 class="bmrCalcTitle">BMR Calculator</h1>
        <p class="bmrCalcSub">Calculate the baseline calories your body burns at complete rest using the Mifflin-St Jeor, Revised Harris-Benedict, and Katch-McArdle equations.</p>
    </div>

    <div class="bmrCalcCard">
        <!-- Tabs -->
        <div class="bmrTabs">
            <button type="button" class="bmrTabBtn active" id="tabBmrMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="bmrTabBtn" id="tabBmrImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="bmrFormGrid">
            <div class="bmrField">
                <label for="bmrGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="bmrGender" class="bmrInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="bmrField">
                <label for="bmrAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="bmrAge" class="bmrInput" value="28" min="10" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="bmrField" id="boxBmrMetricHeight">
                <label for="bmrHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="bmrHeightCm" class="bmrInput" value="175" min="50" max="260" step="0.1">
            </div>

            <div class="bmrField" id="boxBmrMetricWeight">
                <label for="bmrWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (kg):</label>
                <input type="number" id="bmrWeightKg" class="bmrInput" value="70" min="10" max="400" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="bmrField" id="boxBmrImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="bmrHeightFt" class="bmrInput" value="5" min="1" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="bmrHeightIn" class="bmrInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="bmrField" id="boxBmrImpWeight" style="display: none;">
                <label for="bmrWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (lbs):</label>
                <input type="number" id="bmrWeightLbs" class="bmrInput" value="154" min="20" max="800" step="0.1">
            </div>

            <div class="bmrField">
                <label for="bmrBodyFat"><i class="fas fa-percent" style="color: #ec4899;"></i> Body Fat % (Optional):</label>
                <input type="number" id="bmrBodyFat" class="bmrInput" value="15" min="3" max="65" step="0.1" placeholder="For Katch-McArdle">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_17b890f5" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Bmr
            </button>
            <button type="button" id="btnResetTool_17b890f5" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="bmrHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Basal Metabolic Rate (Mifflin-St Jeor)</div>
            <div class="resBmrBig" id="resBmrBig">1,665 kcal / day</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Hourly Resting Burn: 69.4 kcal/hr &bull; Minimum Energy Needed for Vital Organ Survival</div>
        </div>

        <!-- Metrics Grid -->
        <div class="bmrStatsGrid">
            <div class="bmrStatBox">
                <div class="bmrStatLbl">Revised Harris-Benedict</div>
                <div class="bmrStatVal" id="stHbFormula" style="color: #4f46e5;">1,712 kcal</div>
            </div>
            <div class="bmrStatBox">
                <div class="bmrStatLbl">Katch-McArdle (LBM)</div>
                <div class="bmrStatVal" id="stKatchFormula" style="color: #059669;">1,678 kcal</div>
            </div>
            <div class="bmrStatBox">
                <div class="bmrStatLbl">Hourly Resting Burn</div>
                <div class="bmrStatVal" id="stHourlyBurn" style="color: #ea580c;">69.4 kcal / hr</div>
            </div>
            <div class="bmrStatBox">
                <div class="bmrStatLbl">Sedentary Maintenance (TDEE)</div>
                <div class="bmrStatVal" id="stSedentaryTdee" style="color: #9333ea;">1,998 kcal</div>
            </div>
        </div>

        <!-- Activity Level Comparison Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #9333ea;"></i> Daily Energy Expenditure (TDEE) by Activity Level:</div>
        <div class="bmrTableWrap">
            <table class="bmrTable">
                <thead>
                    <tr>
                        <th>Activity Level</th>
                        <th>Multiplier</th>
                        <th>Daily Maintenance Calories</th>
                        <th>Energy Burned Above BMR</th>
                    </tr>
                </thead>
                <tbody id="bmrActivityBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="bmrGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #9333ea;"></i> Understanding Basal Metabolic Rate (BMR)</h4>
            <ul class="bmrGuideList">
                <li><strong>What is BMR?</strong> The number of calories your body burns performing essential life-sustaining functions (brain activity, respiration, circulation, cellular repair) while at rest in a temperate environment.</li>
                <li><strong>BMR vs. TDEE:</strong> $\text{TDEE} = \text{BMR} \times \text{Physical Activity Multiplier}$. You should never consume fewer calories than your BMR without clinical medical supervision.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBmrMetric = document.getElementById('tabBmrMetric');
    const tabBmrImperial = document.getElementById('tabBmrImperial');

    const boxBmrMetricHeight = document.getElementById('boxBmrMetricHeight');
    const boxBmrMetricWeight = document.getElementById('boxBmrMetricWeight');
    const boxBmrImpHeight = document.getElementById('boxBmrImpHeight');
    const boxBmrImpWeight = document.getElementById('boxBmrImpWeight');

    const bmrGender = document.getElementById('bmrGender');
    const bmrAge = document.getElementById('bmrAge');
    const bmrHeightCm = document.getElementById('bmrHeightCm');
    const bmrWeightKg = document.getElementById('bmrWeightKg');
    const bmrHeightFt = document.getElementById('bmrHeightFt');
    const bmrHeightIn = document.getElementById('bmrHeightIn');
    const bmrWeightLbs = document.getElementById('bmrWeightLbs');
    const bmrBodyFat = document.getElementById('bmrBodyFat');

    const resBmrBig = document.getElementById('resBmrBig');
    const resSummary = document.getElementById('resSummary');

    const stHbFormula = document.getElementById('stHbFormula');
    const stKatchFormula = document.getElementById('stKatchFormula');
    const stHourlyBurn = document.getElementById('stHourlyBurn');
    const stSedentaryTdee = document.getElementById('stSedentaryTdee');
    const bmrActivityBody = document.getElementById('bmrActivityBody');

    let unit = 'metric';

    tabBmrMetric.onclick = () => {
        unit = 'metric';
        tabBmrMetric.classList.add('active');
        tabBmrImperial.classList.remove('active');
        boxBmrMetricHeight.style.display = 'flex';
        boxBmrMetricWeight.style.display = 'flex';
        boxBmrImpHeight.style.display = 'none';
        boxBmrImpWeight.style.display = 'none';
        calculate();
    };

    tabBmrImperial.onclick = () => {
        unit = 'imperial';
        tabBmrImperial.classList.add('active');
        tabBmrMetric.classList.remove('active');
        boxBmrMetricHeight.style.display = 'none';
        boxBmrMetricWeight.style.display = 'none';
        boxBmrImpHeight.style.display = 'flex';
        boxBmrImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 0;
        let weightKg = 0;

        if (unit === 'metric') {
            heightCm = parseFloat(bmrHeightCm.value) || 175;
            weightKg = parseFloat(bmrWeightKg.value) || 70;
        } else {
            const ft = parseFloat(bmrHeightFt.value) || 5;
            const inch = parseFloat(bmrHeightIn.value) || 9;
            const totalInches = (ft * 12) + inch;
            heightCm = totalInches * 2.54;
            weightKg = (parseFloat(bmrWeightLbs.value) || 154) * 0.453592;
        }

        const age = parseFloat(bmrAge.value) || 28;
        const gender = bmrGender.value;
        const bodyFatPct = parseFloat(bmrBodyFat.value) || 15;

        // 1. Mifflin-St Jeor Formula
        let bmrMifflin = (10 * weightKg) + (6.25 * heightCm) - (5 * age);
        if (gender === 'male') bmrMifflin += 5;
        else bmrMifflin -= 161;

        // 2. Revised Harris-Benedict (1984) Formula
        let bmrHarris = 0;
        if (gender === 'male') {
            bmrHarris = (13.397 * weightKg) + (4.799 * heightCm) - (5.677 * age) + 88.362;
        } else {
            bmrHarris = (9.247 * weightKg) + (3.098 * heightCm) - (4.330 * age) + 447.593;
        }

        // 3. Katch-McArdle Formula (based on Lean Body Mass)
        const lbmKg = weightKg * (1 - (bodyFatPct / 100));
        const bmrKatch = 370 + (21.6 * lbmKg);

        const hourlyResting = bmrMifflin / 24;
        const sedentaryTdee = bmrMifflin * 1.2;

        resBmrBig.textContent = `${Math.round(bmrMifflin).toLocaleString()} kcal / day`;
        resSummary.textContent = `Hourly Resting Burn: ${hourlyResting.toFixed(1)} kcal/hr \u2022 Minimum Energy Needed for Vital Organ Survival`;

        stHbFormula.textContent = `${Math.round(bmrHarris).toLocaleString()} kcal`;
        stKatchFormula.textContent = `${Math.round(bmrKatch).toLocaleString()} kcal`;
        stHourlyBurn.textContent = `${hourlyResting.toFixed(1)} kcal / hr`;
        stSedentaryTdee.textContent = `${Math.round(sedentaryTdee).toLocaleString()} kcal`;

        const activityTiers = [
            { name: 'Sedentary (Little or no exercise, desk work)', mult: 1.2 },
            { name: 'Lightly Active (Light exercise 1-3 days/week)', mult: 1.375 },
            { name: 'Moderately Active (Moderate workouts 3-5 days/week)', mult: 1.55 },
            { name: 'Very Active (Hard daily training 6-7 days/week)', mult: 1.725 },
            { name: 'Extra Active (Intense 2x/day training or physical job)', mult: 1.9 }
        ];

        bmrActivityBody.innerHTML = '';
        activityTiers.forEach(tier => {
            const tdee = Math.round(bmrMifflin * tier.mult);
            const extra = Math.round(tdee - bmrMifflin);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${tier.name}</strong></td>
                <td><strong style="color: #9333ea;">${tier.mult}x</strong></td>
                <td style="font-weight: 800; color: #0f172a; font-size: 15px;">${tdee.toLocaleString()} kcal / day</td>
                <td style="color: #059669; font-weight: 700;">+${extra.toLocaleString()} kcal</td>
            `;
            bmrActivityBody.appendChild(tr);
        });
    }

    [bmrGender, bmrAge, bmrHeightCm, bmrWeightKg, bmrHeightFt, bmrHeightIn, bmrWeightLbs, bmrBodyFat].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_17b890f5');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_17b890f5');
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
