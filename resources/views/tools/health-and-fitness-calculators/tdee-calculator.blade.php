@extends('layouts.app', ['title' => 'TDEE Calculator - Total Daily Energy Expenditure & Macro Splits', 'platforms' => $platforms])

@section('content')
<style>
    .tdeeCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .tdeeCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tdeeCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.15) 0%, rgba(3, 105, 161, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tdeeCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tdeeCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tdeeCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .tdeeTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .tdeeTabBtn {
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
    .tdeeTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Form Grids */
    .tdeeFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .tdeeField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tdeeField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .tdeeInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .tdeeInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .tdeeHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resTdeeBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .tdeeStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .tdeeStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .tdeeStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .tdeeStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .tdeeTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .tdeeTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .tdeeTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .tdeeTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .tdeeGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .tdeeGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="tdeeCalcWrap">
    <div class="tdeeCalcHeader">
        <div class="tdeeCalcBadge"><i class="fas fa-gauge-high"></i> Total Daily Energy Expenditure (TDEE) Analyzer</div>
        <h1 class="tdeeCalcTitle">TDEE Calculator</h1>
        <p class="tdeeCalcSub">Learn your true daily caloric maintenance needs and discover customized cutting, bulking, and macronutrient fuel distributions.</p>
    </div>

    <div class="tdeeCalcCard">
        <!-- Tabs -->
        <div class="tdeeTabs">
            <button type="button" class="tdeeTabBtn active" id="tabTdeeMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="tdeeTabBtn" id="tabTdeeImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="tdeeFormGrid">
            <div class="tdeeField">
                <label for="tdGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="tdGender" class="tdeeInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="tdeeField">
                <label for="tdAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="tdAge" class="tdeeInput" value="28" min="10" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="tdeeField" id="boxTdMetricHeight">
                <label for="tdHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="tdHeightCm" class="tdeeInput" value="175" min="50" max="260" step="0.1">
            </div>

            <div class="tdeeField" id="boxTdMetricWeight">
                <label for="tdWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (kg):</label>
                <input type="number" id="tdWeightKg" class="tdeeInput" value="70" min="10" max="400" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="tdeeField" id="boxTdImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="tdHeightFt" class="tdeeInput" value="5" min="1" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="tdHeightIn" class="tdeeInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="tdeeField" id="boxTdImpWeight" style="display: none;">
                <label for="tdWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (lbs):</label>
                <input type="number" id="tdWeightLbs" class="tdeeInput" value="154" min="20" max="800" step="0.1">
            </div>

            <div class="tdeeField" style="grid-column: 1 / -1;">
                <label for="tdActivity"><i class="fas fa-person-running" style="color: #0284c7;"></i> Activity Level:</label>
                <select id="tdActivity" class="tdeeInput">
                    <option value="1.2">Sedentary (Desk job, little to no exercise)</option>
                    <option value="1.375" selected>Lightly Active (Light exercise / sports 1-3 days/week)</option>
                    <option value="1.55">Moderately Active (Moderate exercise / sports 3-5 days/week)</option>
                    <option value="1.725">Very Active (Hard daily training 6-7 days/week)</option>
                    <option value="1.9">Extra Active (Intense endurance, heavy labor, 2x/day training)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_38afa805" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Tdee
            </button>
            <button type="button" id="btnResetTool_38afa805" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="tdeeHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Daily Energy Expenditure (Maintenance)</div>
            <div class="resTdeeBig" id="resTdeeBig">2,289 kcal / day</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Weekly Energy Burn: 16,023 kcal/wk &bull; Basal Metabolic Rate: 1,665 kcal/day</div>
        </div>

        <!-- Metrics Grid -->
        <div class="tdeeStatsGrid">
            <div class="tdeeStatBox">
                <div class="tdeeStatLbl">Weekly Energy Burn</div>
                <div class="tdeeStatVal" id="stWeeklyBurn" style="color: #0284c7;">16,023 kcal</div>
            </div>
            <div class="tdeeStatBox">
                <div class="tdeeStatLbl">Cutting Target (-500 kcal)</div>
                <div class="tdeeStatVal" id="stCuttingCal" style="color: #059669;">1,789 kcal</div>
            </div>
            <div class="tdeeStatBox">
                <div class="tdeeStatLbl">Bulking Target (+500 kcal)</div>
                <div class="tdeeStatVal" id="stBulkingCal" style="color: #ea580c;">2,789 kcal</div>
            </div>
            <div class="tdeeStatBox">
                <div class="tdeeStatLbl">Daily Resting BMR</div>
                <div class="tdeeStatVal" id="stRestingBmr" style="color: #4f46e5;">1,665 kcal</div>
            </div>
        </div>

        <!-- Macronutrient Splits Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-chart-pie" style="color: #0284c7;"></i> Macronutrient Fuel Splits for Maintenance (2,289 kcal):</div>
        <div class="tdeeTableWrap">
            <table class="tdeeTable">
                <thead>
                    <tr>
                        <th>Dietary Strategy</th>
                        <th>Ratio (P / C / F)</th>
                        <th>Protein</th>
                        <th>Carbohydrates</th>
                        <th>Healthy Fats</th>
                    </tr>
                </thead>
                <tbody id="tdeeMacroBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="tdeeGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> How TDEE is Composed</h4>
            <ul class="tdeeGuideList">
                <li><strong>Basal Metabolic Rate (BMR ~60-70%):</strong> Energy burned at complete rest to keep organs functioning.</li>
                <li><strong>Non-Exercise Activity Thermogenesis (NEAT ~15%):</strong> Daily involuntary motion (walking, standing, fidgeting).</li>
                <li><strong>Thermic Effect of Food (TEF ~10%):</strong> Calories expended digesting and processing nutrients (protein has the highest TEF at 20-30%).</li>
                <li><strong>Exercise Energy Expenditure (EEE ~5-15%):</strong> Deliberate workouts, weightlifting, and sports.</li>
            </ul>
        </div>

        <!-- Related Health & Fitness Tools -->
        <div style="margin-top: 24px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
            <h4 style="margin: 0 0 10px; font-size: 15px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-calculator" style="color: #0284c7;"></i> Explore Related Health &amp; Weight Management Calculators
            </h4>
            <p style="margin: 0 0 12px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
                Use your TDEE metrics to plan target weights, manage caloric deficits, and monitor body composition:
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="/target-weight-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #4f46e5; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-bullseye"></i> Target Weight Calculator
                </a>
                <a href="/weight-loss-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #dc2626; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-fire"></i> Weight Loss Calorie Calculator
                </a>
                <a href="/weight-loss-percentage-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #059669; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-percent"></i> Weight Loss Percentage Calculator
                </a>
                <a href="/bmi-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #2563eb; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-heart-pulse"></i> BMI Calculator
                </a>
                <a href="/body-fat-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #c026d3; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-child"></i> Body Fat Calculator
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabTdeeMetric = document.getElementById('tabTdeeMetric');
    const tabTdeeImperial = document.getElementById('tabTdeeImperial');

    const boxTdMetricHeight = document.getElementById('boxTdMetricHeight');
    const boxTdMetricWeight = document.getElementById('boxTdMetricWeight');
    const boxTdImpHeight = document.getElementById('boxTdImpHeight');
    const boxTdImpWeight = document.getElementById('boxTdImpWeight');

    const tdGender = document.getElementById('tdGender');
    const tdAge = document.getElementById('tdAge');
    const tdHeightCm = document.getElementById('tdHeightCm');
    const tdWeightKg = document.getElementById('tdWeightKg');
    const tdHeightFt = document.getElementById('tdHeightFt');
    const tdHeightIn = document.getElementById('tdHeightIn');
    const tdWeightLbs = document.getElementById('tdWeightLbs');
    const tdActivity = document.getElementById('tdActivity');

    const resTdeeBig = document.getElementById('resTdeeBig');
    const resSummary = document.getElementById('resSummary');

    const stWeeklyBurn = document.getElementById('stWeeklyBurn');
    const stCuttingCal = document.getElementById('stCuttingCal');
    const stBulkingCal = document.getElementById('stBulkingCal');
    const stRestingBmr = document.getElementById('stRestingBmr');
    const tdeeMacroBody = document.getElementById('tdeeMacroBody');

    let unit = 'metric';

    tabTdeeMetric.onclick = () => {
        unit = 'metric';
        tabTdeeMetric.classList.add('active');
        tabTdeeImperial.classList.remove('active');
        boxTdMetricHeight.style.display = 'flex';
        boxTdMetricWeight.style.display = 'flex';
        boxTdImpHeight.style.display = 'none';
        boxTdImpWeight.style.display = 'none';
        calculate();
    };

    tabTdeeImperial.onclick = () => {
        unit = 'imperial';
        tabTdeeImperial.classList.add('active');
        tabTdeeMetric.classList.remove('active');
        boxTdMetricHeight.style.display = 'none';
        boxTdMetricWeight.style.display = 'none';
        boxTdImpHeight.style.display = 'flex';
        boxTdImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 0;
        let weightKg = 0;

        if (unit === 'metric') {
            heightCm = parseFloat(tdHeightCm.value) || 175;
            weightKg = parseFloat(tdWeightKg.value) || 70;
        } else {
            const ft = parseFloat(tdHeightFt.value) || 5;
            const inch = parseFloat(tdHeightIn.value) || 9;
            const totalInches = (ft * 12) + inch;
            heightCm = totalInches * 2.54;
            weightKg = (parseFloat(tdWeightLbs.value) || 154) * 0.453592;
        }

        const age = parseFloat(tdAge.value) || 28;
        const gender = tdGender.value;
        const activity = parseFloat(tdActivity.value) || 1.375;

        // Mifflin-St Jeor Formula
        let bmr = (10 * weightKg) + (6.25 * heightCm) - (5 * age);
        if (gender === 'male') bmr += 5;
        else bmr -= 161;

        const tdee = bmr * activity;
        const weeklyTdee = tdee * 7;
        const cutting = Math.max(1200, tdee - 500);
        const bulking = tdee + 500;

        resTdeeBig.textContent = `${Math.round(tdee).toLocaleString()} kcal / day`;
        resSummary.textContent = `Weekly Energy Burn: ${Math.round(weeklyTdee).toLocaleString()} kcal/wk \u2022 Basal Metabolic Rate: ${Math.round(bmr).toLocaleString()} kcal/day`;

        stWeeklyBurn.textContent = `${Math.round(weeklyTdee).toLocaleString()} kcal`;
        stCuttingCal.textContent = `${Math.round(cutting).toLocaleString()} kcal`;
        stBulkingCal.textContent = `${Math.round(bulking).toLocaleString()} kcal`;
        stRestingBmr.textContent = `${Math.round(bmr).toLocaleString()} kcal`;

        const splits = [
            { name: 'Moderate Carbohydrate (Balanced)', ratio: '30% P / 40% C / 30% F', p: 0.30, c: 0.40, f: 0.30 },
            { name: 'Higher Protein / Fat Loss (Lower Carb)', ratio: '40% P / 30% C / 30% F', p: 0.40, c: 0.30, f: 0.30 },
            { name: 'Higher Carb (Endurance & High Volume)', ratio: '25% P / 55% C / 20% F', p: 0.25, c: 0.55, f: 0.20 },
            { name: 'Ketogenic / Low-Carb High-Fat', ratio: '25% P / 5% C / 70% F', p: 0.25, c: 0.05, f: 0.70 }
        ];

        tdeeMacroBody.innerHTML = '';
        splits.forEach(s => {
            const protG = Math.round((tdee * s.p) / 4);
            const carbG = Math.round((tdee * s.c) / 4);
            const fatG = Math.round((tdee * s.f) / 9);

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${s.name}</strong></td>
                <td><span style="color: #64748b; font-size: 12.5px;">${s.ratio}</span></td>
                <td><strong style="color: #059669;">${protG}g</strong> (${Math.round(protG * 4)} kcal)</td>
                <td><strong style="color: #0284c7;">${carbG}g</strong> (${Math.round(carbG * 4)} kcal)</td>
                <td><strong style="color: #ea580c;">${fatG}g</strong> (${Math.round(fatG * 9)} kcal)</td>
            `;
            tdeeMacroBody.appendChild(tr);
        });
    }

    [tdGender, tdAge, tdHeightCm, tdWeightKg, tdHeightFt, tdHeightIn, tdWeightLbs, tdActivity].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_38afa805');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_38afa805');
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
