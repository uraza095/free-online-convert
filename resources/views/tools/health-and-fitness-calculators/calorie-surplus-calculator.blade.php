@extends('layouts.app', ['title' => 'Calorie Surplus Calculator - Lean Bulking & Muscle Gain Targets', 'platforms' => $platforms])

@section('content')
<style>
    .surpCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .surpCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .surpCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(249, 115, 22, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .surpCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .surpCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .surpCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .surpTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .surpTabBtn {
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
    .surpTabBtn.active {
        background: #ffedd5;
        color: #ea580c;
    }

    /* Form Grids */
    .surpFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .surpField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .surpField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .surpInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .surpInput:focus {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    /* Hero Banner */
    .surpHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSurpBig {
        font-size: 42px;
        font-weight: 900;
        color: #fb923c;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .surpStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .surpStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .surpStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .surpStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .surpTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .surpTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .surpTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .surpTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .surpGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .surpGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="surpCalcWrap">
    <div class="surpCalcHeader">
        <div class="surpCalcBadge"><i class="fas fa-arrow-trend-up"></i> Lean Muscle Hypertrophy &amp; Mass Gain Planner</div>
        <h1 class="surpCalcTitle">Calorie Surplus Calculator</h1>
        <p class="surpCalcSub">Determine your optimal daily calorie surplus to maximize muscle hypertrophy while minimizing unwanted body fat accumulation.</p>
    </div>

    <div class="surpCalcCard">
        <!-- Tabs -->
        <div class="surpTabs">
            <button type="button" class="surpTabBtn active" id="tabSurpMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="surpTabBtn" id="tabSurpImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="surpFormGrid">
            <div class="surpField">
                <label for="sfGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="sfGender" class="surpInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="surpField">
                <label for="sfAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="sfAge" class="surpInput" value="28" min="10" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="surpField" id="boxSfMetricHeight">
                <label for="sfHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="sfHeightCm" class="surpInput" value="175" min="100" max="250" step="0.1">
            </div>

            <div class="surpField" id="boxSfMetricWeight">
                <label for="sfWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Current Weight (kg):</label>
                <input type="number" id="sfWeightKg" class="surpInput" value="70" min="30" max="300" step="0.1">
            </div>

            <div class="surpField" id="boxSfMetricTarget">
                <label for="sfTargetKg"><i class="fas fa-bullseye" style="color: #ea580c;"></i> Target Weight (kg):</label>
                <input type="number" id="sfTargetKg" class="surpInput" value="76" min="30" max="300" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="surpField" id="boxSfImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="sfHeightFt" class="surpInput" value="5" min="3" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="sfHeightIn" class="surpInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="surpField" id="boxSfImpWeight" style="display: none;">
                <label for="sfWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Current Weight (lbs):</label>
                <input type="number" id="sfWeightLbs" class="surpInput" value="154" min="60" max="660" step="0.1">
            </div>

            <div class="surpField" id="boxSfImpTarget" style="display: none;">
                <label for="sfTargetLbs"><i class="fas fa-bullseye" style="color: #ea580c;"></i> Target Weight (lbs):</label>
                <input type="number" id="sfTargetLbs" class="surpInput" value="167" min="60" max="660" step="0.1">
            </div>

            <div class="surpField">
                <label for="sfActivity"><i class="fas fa-person-running" style="color: #0284c7;"></i> Activity Level:</label>
                <select id="sfActivity" class="surpInput">
                    <option value="1.2">Sedentary (Little/no exercise)</option>
                    <option value="1.375">Lightly Active (1-3 days/wk)</option>
                    <option value="1.55" selected>Moderately Active (3-5 days/wk)</option>
                    <option value="1.725">Very Active (6-7 days/wk)</option>
                    <option value="1.9">Extra Active (Hard training / physical job)</option>
                </select>
            </div>

            <div class="surpField">
                <label for="sfExperience"><i class="fas fa-dumbbell" style="color: #4f46e5;"></i> Training Experience:</label>
                <select id="sfExperience" class="surpInput">
                    <option value="beginner" selected>Beginner Lifter (&lt; 1 yr &bull; Fast Growth)</option>
                    <option value="intermediate">Intermediate Lifter (1-3 yrs &bull; Moderate Growth)</option>
                    <option value="advanced">Advanced Lifter (3+ yrs &bull; Slow Growth)</option>
                </select>
            </div>

            <div class="surpField" style="grid-column: 1 / -1;">
                <label for="sfPace"><i class="fas fa-gauge-high" style="color: #ea580c;"></i> Bulking Surplus Strategy:</label>
                <select id="sfPace" class="surpInput">
                    <option value="250" selected>Lean Bulk (+250 kcal/day &bull; ~0.5 lb / 0.23 kg per week &bull; Minimal Fat)</option>
                    <option value="400">Standard Bulk (+400 kcal/day &bull; ~0.8 lb / 0.36 kg per week &bull; Balanced)</option>
                    <option value="600">Aggressive Mass Gain (+600 kcal/day &bull; ~1.2 lbs / 0.54 kg per week)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_9114c7d2" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Calorie Surplus
            </button>
            <button type="button" id="btnResetTool_9114c7d2" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="surpHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Target Daily Caloric Intake (For Muscle Gain)</div>
            <div class="resSurpBig" id="resSurpBig">2,810 kcal / day</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Daily Surplus: +250 kcal/day &bull; Baseline Maintenance TDEE: 2,560 kcal/day</div>
        </div>

        <!-- Metrics Grid -->
        <div class="surpStatsGrid">
            <div class="surpStatBox">
                <div class="surpStatLbl">Projected Timeline</div>
                <div class="surpStatVal" id="stSurpDate" style="color: #ea580c;">26 Weeks</div>
            </div>
            <div class="surpStatBox">
                <div class="surpStatLbl">Total Weight to Gain</div>
                <div class="surpStatVal" id="stTotalGain" style="color: #059669;">6.0 kg (13.2 lbs)</div>
            </div>
            <div class="surpStatBox">
                <div class="surpStatLbl">Daily Protein Target</div>
                <div class="surpStatVal" id="stSurpProt" style="color: #4f46e5;">140g / day</div>
            </div>
            <div class="surpStatBox">
                <div class="surpStatLbl">Expected Muscle Ratio</div>
                <div class="surpStatVal" id="stMuscleRatio" style="color: #0284c7;">~75% Muscle</div>
            </div>
        </div>

        <!-- Bulking Comparison Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #ea580c;"></i> Bulking Surplus Strategies &amp; Fat Partitioning Comparison:</div>
        <div class="surpTableWrap">
            <table class="surpTable">
                <thead>
                    <tr>
                        <th>Bulking Strategy</th>
                        <th>Daily Surplus</th>
                        <th>Daily Calories</th>
                        <th>Weekly Gain Rate</th>
                        <th>Fat vs. Muscle Partitioning</th>
                    </tr>
                </thead>
                <tbody id="surpTableBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="surpGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Scientific Principles of Muscle Hypertrophy</h4>
            <ul class="surpGuideList">
                <li><strong>Energy Cost of Muscle Growth:</strong> Synthesizing new skeletal muscle tissue requires positive nitrogen balance and a modest energy surplus of $+200 - 350\text{ kcal/day}$.</li>
                <li><strong>Law of Diminishing Hypertrophy:</strong> Eating in a massive calorie surplus ($>600\text{ kcal}$) does NOT speed up muscle growth beyond physiological limits; it simply increases adipose fat gain.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSurpMetric = document.getElementById('tabSurpMetric');
    const tabSurpImperial = document.getElementById('tabSurpImperial');

    const boxSfMetricHeight = document.getElementById('boxSfMetricHeight');
    const boxSfMetricWeight = document.getElementById('boxSfMetricWeight');
    const boxSfMetricTarget = document.getElementById('boxSfMetricTarget');

    const boxSfImpHeight = document.getElementById('boxSfImpHeight');
    const boxSfImpWeight = document.getElementById('boxSfImpWeight');
    const boxSfImpTarget = document.getElementById('boxSfImpTarget');

    const sfGender = document.getElementById('sfGender');
    const sfAge = document.getElementById('sfAge');
    const sfHeightCm = document.getElementById('sfHeightCm');
    const sfWeightKg = document.getElementById('sfWeightKg');
    const sfTargetKg = document.getElementById('sfTargetKg');

    const sfHeightFt = document.getElementById('sfHeightFt');
    const sfHeightIn = document.getElementById('sfHeightIn');
    const sfWeightLbs = document.getElementById('sfWeightLbs');
    const sfTargetLbs = document.getElementById('sfTargetLbs');

    const sfActivity = document.getElementById('sfActivity');
    const sfExperience = document.getElementById('sfExperience');
    const sfPace = document.getElementById('sfPace');

    const resSurpBig = document.getElementById('resSurpBig');
    const resSummary = document.getElementById('resSummary');

    const stSurpDate = document.getElementById('stSurpDate');
    const stTotalGain = document.getElementById('stTotalGain');
    const stSurpProt = document.getElementById('stSurpProt');
    const stMuscleRatio = document.getElementById('stMuscleRatio');
    const surpTableBody = document.getElementById('surpTableBody');

    let unit = 'metric';

    tabSurpMetric.onclick = () => {
        unit = 'metric';
        tabSurpMetric.classList.add('active');
        tabSurpImperial.classList.remove('active');
        boxSfMetricHeight.style.display = 'flex';
        boxSfMetricWeight.style.display = 'flex';
        boxSfMetricTarget.style.display = 'flex';
        boxSfImpHeight.style.display = 'none';
        boxSfImpWeight.style.display = 'none';
        boxSfImpTarget.style.display = 'none';
        calculate();
    };

    tabSurpImperial.onclick = () => {
        unit = 'imperial';
        tabSurpImperial.classList.add('active');
        tabSurpMetric.classList.remove('active');
        boxSfMetricHeight.style.display = 'none';
        boxSfMetricWeight.style.display = 'none';
        boxSfMetricTarget.style.display = 'none';
        boxSfImpHeight.style.display = 'flex';
        boxSfImpWeight.style.display = 'flex';
        boxSfImpTarget.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 0;
        let weightKg = 0;
        let targetKg = 0;

        if (unit === 'metric') {
            heightCm = parseFloat(sfHeightCm.value) || 175;
            weightKg = parseFloat(sfWeightKg.value) || 70;
            targetKg = parseFloat(sfTargetKg.value) || 76;
        } else {
            const ft = parseFloat(sfHeightFt.value) || 5;
            const inch = parseFloat(sfHeightIn.value) || 9;
            heightCm = ((ft * 12) + inch) * 2.54;
            weightKg = (parseFloat(sfWeightLbs.value) || 154) * 0.453592;
            targetKg = (parseFloat(sfTargetLbs.value) || 167) * 0.453592;
        }

        const age = parseFloat(sfAge.value) || 28;
        const isMale = sfGender.value === 'male';
        const actMult = parseFloat(sfActivity.value) || 1.55;
        const surplusVal = parseFloat(sfPace.value) || 250;
        const exp = sfExperience.value;

        // Mifflin-St Jeor Formula
        let bmr = (10 * weightKg) + (6.25 * heightCm) - (5 * age);
        if (isMale) bmr += 5;
        else bmr -= 161;

        const tdee = Math.round(bmr * actMult);
        const targetCalories = tdee + surplusVal;
        const weeklySurplus = surplusVal * 7;

        const diffKg = Math.max(0, targetKg - weightKg);
        const diffLbs = diffKg * 2.20462;
        const weeksNeeded = weeklySurplus > 0 && diffLbs > 0 ? (diffLbs * 3500) / weeklySurplus : 0;

        const proteinG = Math.round(weightKg * 2.0);

        let muscleRatio = '~70-80% Muscle / 20-30% Fat';
        if (exp === 'intermediate') muscleRatio = '~50-60% Muscle / 40-50% Fat';
        else if (exp === 'advanced') muscleRatio = '~30-40% Muscle / 60-70% Fat';

        resSurpBig.textContent = `${targetCalories.toLocaleString()} kcal / day`;
        resSummary.textContent = `Daily Surplus: +${surplusVal} kcal/day \u2022 Baseline Maintenance TDEE: ${tdee.toLocaleString()} kcal/day`;

        stSurpDate.textContent = diffKg > 0 ? `~${Math.ceil(weeksNeeded)} Weeks` : 'Goal Reached!';

        if (unit === 'metric') {
            stTotalGain.textContent = `${diffKg.toFixed(1)} kg (${diffLbs.toFixed(1)} lbs)`;
        } else {
            stTotalGain.textContent = `${diffLbs.toFixed(1)} lbs (${diffKg.toFixed(1)} kg)`;
        }

        stSurpProt.textContent = `${proteinG}g / day`;
        stMuscleRatio.textContent = exp === 'beginner' ? '70-80% Lean' : (exp === 'intermediate' ? '50-60% Lean' : '30-40% Lean');

        const tiers = [
            { name: 'Lean Bulk (Clean)', surplus: 250, weeklyRate: '~0.5 lb (0.23 kg)', part: 'Optimal Muscle / Minimal Fat Gain' },
            { name: 'Standard Bulk', surplus: 400, weeklyRate: '~0.8 lb (0.36 kg)', part: 'Moderate Muscle / Moderate Fat Gain' },
            { name: 'Aggressive Mass Gain', surplus: 600, weeklyRate: '~1.2 lbs (0.54 kg)', part: 'High Muscle / Significant Fat Gain' }
        ];

        surpTableBody.innerHTML = '';
        tiers.forEach(tier => {
            const cal = tdee + tier.surplus;
            const wNeeded = tier.surplus > 0 && diffLbs > 0 ? Math.ceil((diffLbs * 3500) / (tier.surplus * 7)) : 0;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${tier.name}</strong></td>
                <td><strong style="color: #ea580c;">+${tier.surplus} kcal/day</strong></td>
                <td><strong style="color: #0f172a;">${cal.toLocaleString()} kcal</strong></td>
                <td><span style="color: #475569;">${tier.weeklyRate}</span></td>
                <td><span style="color: #059669; font-weight: 700;">${tier.part}</span></td>
            `;
            surpTableBody.appendChild(tr);
        });
    }

    [sfGender, sfAge, sfHeightCm, sfWeightKg, sfTargetKg, sfHeightFt, sfHeightIn, sfWeightLbs, sfTargetLbs, sfActivity, sfExperience, sfPace].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_9114c7d2');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_9114c7d2');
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
