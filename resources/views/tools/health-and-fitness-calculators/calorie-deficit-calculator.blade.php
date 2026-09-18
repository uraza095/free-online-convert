@extends('layouts.app', ['title' => 'Calorie Deficit Calculator - Fat Loss Calorie Targets & Timeline', 'platforms' => $platforms])

@section('content')
<style>
    .defCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .defCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .defCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .defCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .defCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .defCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .defTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .defTabBtn {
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
    .defTabBtn.active {
        background: #fee2e2;
        color: #dc2626;
    }

    /* Form Grids */
    .defFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .defField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .defField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .defInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .defInput:focus {
        outline: none;
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }

    /* Hero Banner */
    .defHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resDefBig {
        font-size: 42px;
        font-weight: 900;
        color: #f87171;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .defStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .defStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .defStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .defStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .defTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .defTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .defTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .defTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .defGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .defGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="defCalcWrap">
    <div class="defCalcHeader">
        <div class="defCalcBadge"><i class="fas fa-fire"></i> Precision Fat Loss &amp; Energy Deficit Planner</div>
        <h1 class="defCalcTitle">Calorie Deficit Calculator</h1>
        <p class="defCalcSub">Determine the exact daily calorie deficit required to reach your target weight and discover your projected goal completion date.</p>
    </div>

    <div class="defCalcCard">
        <!-- Tabs -->
        <div class="defTabs">
            <button type="button" class="defTabBtn active" id="tabDefMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="defTabBtn" id="tabDefImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="defFormGrid">
            <div class="defField">
                <label for="dfGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="dfGender" class="defInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="defField">
                <label for="dfAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="dfAge" class="defInput" value="28" min="10" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="defField" id="boxDfMetricHeight">
                <label for="dfHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="dfHeightCm" class="defInput" value="175" min="100" max="250" step="0.1">
            </div>

            <div class="defField" id="boxDfMetricWeight">
                <label for="dfWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Current Weight (kg):</label>
                <input type="number" id="dfWeightKg" class="defInput" value="85" min="30" max="300" step="0.1">
            </div>

            <div class="defField" id="boxDfMetricTarget">
                <label for="dfTargetKg"><i class="fas fa-bullseye" style="color: #dc2626;"></i> Goal Target Weight (kg):</label>
                <input type="number" id="dfTargetKg" class="defInput" value="75" min="30" max="300" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="defField" id="boxDfImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="dfHeightFt" class="defInput" value="5" min="3" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="dfHeightIn" class="defInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="defField" id="boxDfImpWeight" style="display: none;">
                <label for="dfWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Current Weight (lbs):</label>
                <input type="number" id="dfWeightLbs" class="defInput" value="187" min="60" max="660" step="0.1">
            </div>

            <div class="defField" id="boxDfImpTarget" style="display: none;">
                <label for="dfTargetLbs"><i class="fas fa-bullseye" style="color: #dc2626;"></i> Goal Target Weight (lbs):</label>
                <input type="number" id="dfTargetLbs" class="defInput" value="165" min="60" max="660" step="0.1">
            </div>

            <div class="defField">
                <label for="dfActivity"><i class="fas fa-person-running" style="color: #0284c7;"></i> Activity Level:</label>
                <select id="dfActivity" class="defInput">
                    <option value="1.2">Sedentary (Little/no exercise)</option>
                    <option value="1.375" selected>Lightly Active (1-3 days/wk)</option>
                    <option value="1.55">Moderately Active (3-5 days/wk)</option>
                    <option value="1.725">Very Active (6-7 days/wk)</option>
                    <option value="1.9">Extra Active (Hard training / physical job)</option>
                </select>
            </div>

            <div class="defField" style="grid-column: 1 / -1;">
                <label for="dfPace"><i class="fas fa-gauge-high" style="color: #ea580c;"></i> Fat Loss Deficit Pace:</label>
                <select id="dfPace" class="defInput">
                    <option value="250">Mild Deficit (-250 kcal/day &bull; 0.5 lb / 0.23 kg per week)</option>
                    <option value="500" selected>Standard Fat Loss (-500 kcal/day &bull; 1.0 lb / 0.45 kg per week)</option>
                    <option value="750">Fast Weight Loss (-750 kcal/day &bull; 1.5 lbs / 0.68 kg per week)</option>
                    <option value="1000">Aggressive / Maximum (-1,000 kcal/day &bull; 2.0 lbs / 0.91 kg per week)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_7a3521b6" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Calorie Deficit
            </button>
            <button type="button" id="btnResetTool_7a3521b6" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="defHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Target Daily Caloric Intake (To Lose Weight)</div>
            <div class="resDefBig" id="resDefBig">1,965 kcal / day</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Daily Deficit: -500 kcal &bull; Baseline TDEE: 2,465 kcal/day</div>
        </div>

        <!-- Metrics Grid -->
        <div class="defStatsGrid">
            <div class="defStatBox">
                <div class="defStatLbl">Projected Completion</div>
                <div class="defStatVal" id="stGoalDate" style="color: #dc2626;">22 Weeks</div>
            </div>
            <div class="defStatBox">
                <div class="defStatLbl">Weekly Calorie Deficit</div>
                <div class="defStatVal" id="stWeeklyDef" style="color: #ea580c;">-3,500 kcal</div>
            </div>
            <div class="defStatBox">
                <div class="defStatLbl">Total Weight to Lose</div>
                <div class="defStatVal" id="stTotalLose" style="color: #059669;">10.0 kg (22.0 lbs)</div>
            </div>
            <div class="defStatBox">
                <div class="defStatLbl">Recommended Protein</div>
                <div class="defStatVal" id="stProtTarget" style="color: #4f46e5;">170g / day</div>
            </div>
        </div>

        <!-- Pace Comparison Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #dc2626;"></i> Calorie Deficit Paces &amp; Target Timeline Comparison:</div>
        <div class="defTableWrap">
            <table class="defTable">
                <thead>
                    <tr>
                        <th>Deficit Tier</th>
                        <th>Daily Calories</th>
                        <th>Weekly Loss Rate</th>
                        <th>Weeks to Reach Target</th>
                        <th>Sustainability Rating</th>
                    </tr>
                </thead>
                <tbody id="defTableBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="defGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #dc2626;"></i> The Mathematics of Fat Loss</h4>
            <ul class="defGuideList">
                <li><strong>The 3,500 kcal Rule:</strong> One pound ($0.45\text{kg}$) of adipose body fat stores approximately $3,500\text{ kcal}$ of chemical energy. A daily deficit of $500\text{ kcal}$ creates a weekly deficit of $3,500\text{ kcal}$, resulting in $\approx 1\text{ lb}$ of pure fat loss per week.</li>
                <li><strong>Preserving Muscle Tissue:</strong> To prevent muscle loss during a deficit, maintain a high protein intake ($1.6 - 2.2\text{g/kg}$) and engage in progressive resistance strength training.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabDefMetric = document.getElementById('tabDefMetric');
    const tabDefImperial = document.getElementById('tabDefImperial');

    const boxDfMetricHeight = document.getElementById('boxDfMetricHeight');
    const boxDfMetricWeight = document.getElementById('boxDfMetricWeight');
    const boxDfMetricTarget = document.getElementById('boxDfMetricTarget');

    const boxDfImpHeight = document.getElementById('boxDfImpHeight');
    const boxDfImpWeight = document.getElementById('boxDfImpWeight');
    const boxDfImpTarget = document.getElementById('boxDfImpTarget');

    const dfGender = document.getElementById('dfGender');
    const dfAge = document.getElementById('dfAge');
    const dfHeightCm = document.getElementById('dfHeightCm');
    const dfWeightKg = document.getElementById('dfWeightKg');
    const dfTargetKg = document.getElementById('dfTargetKg');

    const dfHeightFt = document.getElementById('dfHeightFt');
    const dfHeightIn = document.getElementById('dfHeightIn');
    const dfWeightLbs = document.getElementById('dfWeightLbs');
    const dfTargetLbs = document.getElementById('dfTargetLbs');

    const dfActivity = document.getElementById('dfActivity');
    const dfPace = document.getElementById('dfPace');

    const resDefBig = document.getElementById('resDefBig');
    const resSummary = document.getElementById('resSummary');

    const stGoalDate = document.getElementById('stGoalDate');
    const stWeeklyDef = document.getElementById('stWeeklyDef');
    const stTotalLose = document.getElementById('stTotalLose');
    const stProtTarget = document.getElementById('stProtTarget');
    const defTableBody = document.getElementById('defTableBody');

    let unit = 'metric';

    tabDefMetric.onclick = () => {
        unit = 'metric';
        tabDefMetric.classList.add('active');
        tabDefImperial.classList.remove('active');
        boxDfMetricHeight.style.display = 'flex';
        boxDfMetricWeight.style.display = 'flex';
        boxDfMetricTarget.style.display = 'flex';
        boxDfImpHeight.style.display = 'none';
        boxDfImpWeight.style.display = 'none';
        boxDfImpTarget.style.display = 'none';
        calculate();
    };

    tabDefImperial.onclick = () => {
        unit = 'imperial';
        tabDefImperial.classList.add('active');
        tabDefMetric.classList.remove('active');
        boxDfMetricHeight.style.display = 'none';
        boxDfMetricWeight.style.display = 'none';
        boxDfMetricTarget.style.display = 'none';
        boxDfImpHeight.style.display = 'flex';
        boxDfImpWeight.style.display = 'flex';
        boxDfImpTarget.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 0;
        let weightKg = 0;
        let targetKg = 0;

        if (unit === 'metric') {
            heightCm = parseFloat(dfHeightCm.value) || 175;
            weightKg = parseFloat(dfWeightKg.value) || 85;
            targetKg = parseFloat(dfTargetKg.value) || 75;
        } else {
            const ft = parseFloat(dfHeightFt.value) || 5;
            const inch = parseFloat(dfHeightIn.value) || 9;
            heightCm = ((ft * 12) + inch) * 2.54;
            weightKg = (parseFloat(dfWeightLbs.value) || 187) * 0.453592;
            targetKg = (parseFloat(dfTargetLbs.value) || 165) * 0.453592;
        }

        const age = parseFloat(dfAge.value) || 28;
        const isMale = dfGender.value === 'male';
        const actMult = parseFloat(dfActivity.value) || 1.375;
        const deficitVal = parseFloat(dfPace.value) || 500;

        // Mifflin-St Jeor Formula
        let bmr = (10 * weightKg) + (6.25 * heightCm) - (5 * age);
        if (isMale) bmr += 5;
        else bmr -= 161;

        const tdee = Math.round(bmr * actMult);
        const targetCalories = Math.max(1200, tdee - deficitVal);
        const weeklyDeficit = deficitVal * 7;

        const diffKg = Math.max(0, weightKg - targetKg);
        const diffLbs = diffKg * 2.20462;
        const totalCaloriesToBurn = diffLbs * 3500;
        const weeksNeeded = weeklyDeficit > 0 ? (totalCaloriesToBurn / weeklyDeficit).toFixed(1) : '0';

        const proteinG = Math.round(weightKg * 2.0);

        resDefBig.textContent = `${targetCalories.toLocaleString()} kcal / day`;
        resSummary.textContent = `Daily Deficit: -${deficitVal} kcal/day \u2022 Baseline Maintenance TDEE: ${tdee.toLocaleString()} kcal/day`;

        stGoalDate.textContent = diffKg > 0 ? `~${Math.ceil(weeksNeeded)} Weeks` : 'Goal Reached!';
        stWeeklyDef.textContent = `-${weeklyDeficit.toLocaleString()} kcal`;

        if (unit === 'metric') {
            stTotalLose.textContent = `${diffKg.toFixed(1)} kg (${diffLbs.toFixed(1)} lbs)`;
        } else {
            stTotalLose.textContent = `${diffLbs.toFixed(1)} lbs (${diffKg.toFixed(1)} kg)`;
        }

        stProtTarget.textContent = `${proteinG}g / day`;

        const tiers = [
            { name: 'Mild Deficit', deficit: 250, weeklyRate: '0.5 lb (0.23 kg)', rating: 'Extremely High (Easy)', color: '#059669' },
            { name: 'Standard Cut', deficit: 500, weeklyRate: '1.0 lb (0.45 kg)', rating: 'Optimal / Recommended', color: '#0284c7' },
            { name: 'Fast Loss', deficit: 750, weeklyRate: '1.5 lbs (0.68 kg)', rating: 'Moderate (Disciplined)', color: '#ea580c' },
            { name: 'Aggressive Cut', deficit: 1000, weeklyRate: '2.0 lbs (0.91 kg)', rating: 'Challenging (Short Term)', color: '#dc2626' }
        ];

        defTableBody.innerHTML = '';
        tiers.forEach(tier => {
            const cal = Math.max(1200, tdee - tier.deficit);
            const wNeeded = tier.deficit > 0 && diffLbs > 0 ? Math.ceil((diffLbs * 3500) / (tier.deficit * 7)) : 0;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${tier.name}</strong> (-${tier.deficit} kcal)</td>
                <td><strong style="color: #0f172a;">${cal.toLocaleString()} kcal</strong></td>
                <td><span style="color: #475569;">${tier.weeklyRate}</span></td>
                <td><strong style="color: #dc2626;">${wNeeded > 0 ? `~${wNeeded} Weeks` : '—'}</strong></td>
                <td><strong style="color: ${tier.color};">${tier.rating}</strong></td>
            `;
            defTableBody.appendChild(tr);
        });
    }

    [dfGender, dfAge, dfHeightCm, dfWeightKg, dfTargetKg, dfHeightFt, dfHeightIn, dfWeightLbs, dfTargetLbs, dfActivity, dfPace].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_7a3521b6');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_7a3521b6');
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
