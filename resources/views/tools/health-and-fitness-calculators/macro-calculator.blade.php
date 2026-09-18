@extends('layouts.app', ['title' => 'Macro Calculator - Daily Macronutrient Splits & Calorie Targets', 'platforms' => $platforms])

@section('content')
<style>
    .macroCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .macroCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .macroCalcBadge {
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
    .macroCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .macroCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .macroCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .macroTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .macroTabBtn {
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
    .macroTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .macroFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .macroField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .macroField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .macroInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .macroInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .macroHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMacroBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Macro Ratio Bar */
    .macroRatioWrap {
        margin: 18px 0 10px 0;
    }
    .macroRatioBar {
        height: 16px;
        border-radius: 99px;
        background: #e2e8f0;
        display: flex;
        overflow: hidden;
    }
    .macroBarProt { background: #059669; transition: width 0.3s; }
    .macroBarCarb { background: #0284c7; transition: width 0.3s; }
    .macroBarFat { background: #ea580c; transition: width 0.3s; }

    /* Macro Nutrient Triplet Cards */
    .macroTripletGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .macroNutrientBox {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        text-align: center;
    }
    .macroNutrientBox.protein { border-color: rgba(5, 150, 105, 0.4); background: #ecfdf5; }
    .macroNutrientBox.carbs { border-color: rgba(2, 132, 199, 0.4); background: #f0f9ff; }
    .macroNutrientBox.fat { border-color: rgba(234, 88, 12, 0.4); background: #fff7ed; }

    .macroNutrientLbl {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .macroNutrientVal {
        font-size: 28px;
        font-weight: 900;
        font-family: monospace;
        margin-bottom: 2px;
    }
    .macroNutrientSub {
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
    }

    /* Schedule Table */
    .macroTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .macroTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .macroTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .macroTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .macroGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .macroGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="macroCalcWrap">
    <div class="macroCalcHeader">
        <div class="macroCalcBadge"><i class="fas fa-chart-pie"></i> Precision Macronutrient &amp; Energy Distribution Engine</div>
        <h1 class="macroCalcTitle">Macro Calculator</h1>
        <p class="macroCalcSub">Determine your exact daily target calories and precision macronutrient split (Protein, Carbs, Fat) tailored to your fitness objectives.</p>
    </div>

    <div class="macroCalcCard">
        <!-- Tabs -->
        <div class="macroTabs">
            <button type="button" class="macroTabBtn active" id="tabMacroMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="macroTabBtn" id="tabMacroImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="macroFormGrid">
            <div class="macroField">
                <label for="mcGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="mcGender" class="macroInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="macroField">
                <label for="mcAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="mcAge" class="macroInput" value="28" min="10" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="macroField" id="boxMcMetricHeight">
                <label for="mcHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="mcHeightCm" class="macroInput" value="175" min="100" max="250" step="0.1">
            </div>

            <div class="macroField" id="boxMcMetricWeight">
                <label for="mcWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (kg):</label>
                <input type="number" id="mcWeightKg" class="macroInput" value="75" min="20" max="300" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="macroField" id="boxMcImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="mcHeightFt" class="macroInput" value="5" min="3" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="mcHeightIn" class="macroInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="macroField" id="boxMcImpWeight" style="display: none;">
                <label for="mcWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (lbs):</label>
                <input type="number" id="mcWeightLbs" class="macroInput" value="165" min="40" max="660" step="0.1">
            </div>

            <div class="macroField">
                <label for="mcActivity"><i class="fas fa-person-running" style="color: #0284c7;"></i> Activity Level:</label>
                <select id="mcActivity" class="macroInput">
                    <option value="1.2">Sedentary (Little/no exercise)</option>
                    <option value="1.375" selected>Lightly Active (1-3 days/wk)</option>
                    <option value="1.55">Moderately Active (3-5 days/wk)</option>
                    <option value="1.725">Very Active (6-7 days/wk)</option>
                    <option value="1.9">Extra Active (Hard training / physical job)</option>
                </select>
            </div>

            <div class="macroField">
                <label for="mcGoal"><i class="fas fa-bullseye" style="color: #ea580c;"></i> Primary Goal:</label>
                <select id="mcGoal" class="macroInput">
                    <option value="maintain">Maintain Weight</option>
                    <option value="cut" selected>Weight Loss / Cut (-20% / ~500 kcal)</option>
                    <option value="agg_cut">Aggressive Cut (-25% / ~650 kcal)</option>
                    <option value="lean_bulk">Lean Bulk (+10% / ~250 kcal)</option>
                    <option value="heavy_bulk">Bulking (+15% / ~400 kcal)</option>
                </select>
            </div>

            <div class="macroField" style="grid-column: 1 / -1;">
                <label for="mcDiet"><i class="fas fa-utensils" style="color: #059669;"></i> Dietary Fuel Strategy:</label>
                <select id="mcDiet" class="macroInput">
                    <option value="balanced" selected>Balanced / Moderate Carb (30% Protein / 40% Carb / 30% Fat)</option>
                    <option value="high_protein">High Protein / Lower Carb (40% Protein / 30% Carb / 30% Fat)</option>
                    <option value="high_carb">High Carb / Endurance Athlete (25% Protein / 55% Carb / 20% Fat)</option>
                    <option value="keto">Ketogenic (20% Protein / 5% Carb / 75% Fat)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_009ed5db" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Macro
            </button>
            <button type="button" id="btnResetTool_009ed5db" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="macroHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Target Daily Caloric Intake</div>
            <div class="resMacroBig" id="resMacroBig">1,902 kcal / day</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Daily Deficit: -475 kcal &bull; Baseline TDEE: 2,377 kcal/day</div>
            
            <!-- Ratio Bar -->
            <div class="macroRatioWrap">
                <div class="macroRatioBar">
                    <div class="macroBarProt" id="barProt" style="width: 30%;"></div>
                    <div class="macroBarCarb" id="barCarb" style="width: 40%;"></div>
                    <div class="macroBarFat" id="barFat" style="width: 30%;"></div>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; font-weight: 700; margin-top: 4px;">
                    <span style="color: #34d399;"><i class="fas fa-square"></i> Protein (<span id="txtProtPct">30%</span>)</span>
                    <span style="color: #38bdf8;"><i class="fas fa-square"></i> Carbohydrates (<span id="txtCarbPct">40%</span>)</span>
                    <span style="color: #fb923c;"><i class="fas fa-square"></i> Healthy Fats (<span id="txtFatPct">30%</span>)</span>
                </div>
            </div>
        </div>

        <!-- Macro Triplet Box -->
        <div class="macroTripletGrid">
            <div class="macroNutrientBox protein">
                <div class="macroNutrientLbl" style="color: #059669;">Daily Protein</div>
                <div class="macroNutrientVal" id="boxProtVal" style="color: #059669;">143g</div>
                <div class="macroNutrientSub" id="boxProtSub">572 kcal (30%)</div>
            </div>
            <div class="macroNutrientBox carbs">
                <div class="macroNutrientLbl" style="color: #0284c7;">Daily Carbohydrates</div>
                <div class="macroNutrientVal" id="boxCarbVal" style="color: #0284c7;">190g</div>
                <div class="macroNutrientSub" id="boxCarbSub">760 kcal (40%)</div>
            </div>
            <div class="macroNutrientBox fat">
                <div class="macroNutrientLbl" style="color: #ea580c;">Daily Healthy Fats</div>
                <div class="macroNutrientVal" id="boxFatVal" style="color: #ea580c;">63g</div>
                <div class="macroNutrientSub" id="boxFatSub">567 kcal (30%)</div>
            </div>
        </div>

        <!-- Per Meal Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-bowl-food" style="color: #059669;"></i> Per-Meal Target Breakdown (Based on Meal Frequency):</div>
        <div class="macroTableWrap">
            <table class="macroTable">
                <thead>
                    <tr>
                        <th>Meal Frequency</th>
                        <th>Calories / Meal</th>
                        <th>Protein / Meal</th>
                        <th>Carbs / Meal</th>
                        <th>Fats / Meal</th>
                    </tr>
                </thead>
                <tbody id="macroMealBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="macroGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Caloric Energy Multipliers</h4>
            <ul class="macroGuideList">
                <li><strong>Protein:</strong> 4 calories per gram ($4\ \text{kcal/g}$). Essential for muscle preservation and satiety.</li>
                <li><strong>Carbohydrates:</strong> 4 calories per gram ($4\ \text{kcal/g}$). Primary high-intensity fuel for brain and muscular workouts.</li>
                <li><strong>Fats:</strong> 9 calories per gram ($9\ \text{kcal/g}$). Essential for hormone production and fat-soluble vitamin absorption.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabMacroMetric = document.getElementById('tabMacroMetric');
    const tabMacroImperial = document.getElementById('tabMacroImperial');

    const boxMcMetricHeight = document.getElementById('boxMcMetricHeight');
    const boxMcMetricWeight = document.getElementById('boxMcMetricWeight');
    const boxMcImpHeight = document.getElementById('boxMcImpHeight');
    const boxMcImpWeight = document.getElementById('boxMcImpWeight');

    const mcGender = document.getElementById('mcGender');
    const mcAge = document.getElementById('mcAge');
    const mcHeightCm = document.getElementById('mcHeightCm');
    const mcWeightKg = document.getElementById('mcWeightKg');
    const mcHeightFt = document.getElementById('mcHeightFt');
    const mcHeightIn = document.getElementById('mcHeightIn');
    const mcWeightLbs = document.getElementById('mcWeightLbs');
    const mcActivity = document.getElementById('mcActivity');
    const mcGoal = document.getElementById('mcGoal');
    const mcDiet = document.getElementById('mcDiet');

    const resMacroBig = document.getElementById('resMacroBig');
    const resSummary = document.getElementById('resSummary');

    const barProt = document.getElementById('barProt');
    const barCarb = document.getElementById('barCarb');
    const barFat = document.getElementById('barFat');
    const txtProtPct = document.getElementById('txtProtPct');
    const txtCarbPct = document.getElementById('txtCarbPct');
    const txtFatPct = document.getElementById('txtFatPct');

    const boxProtVal = document.getElementById('boxProtVal');
    const boxProtSub = document.getElementById('boxProtSub');
    const boxCarbVal = document.getElementById('boxCarbVal');
    const boxCarbSub = document.getElementById('boxCarbSub');
    const boxFatVal = document.getElementById('boxFatVal');
    const boxFatSub = document.getElementById('boxFatSub');
    const macroMealBody = document.getElementById('macroMealBody');

    let unit = 'metric';

    tabMacroMetric.onclick = () => {
        unit = 'metric';
        tabMacroMetric.classList.add('active');
        tabMacroImperial.classList.remove('active');
        boxMcMetricHeight.style.display = 'flex';
        boxMcMetricWeight.style.display = 'flex';
        boxMcImpHeight.style.display = 'none';
        boxMcImpWeight.style.display = 'none';
        calculate();
    };

    tabMacroImperial.onclick = () => {
        unit = 'imperial';
        tabMacroImperial.classList.add('active');
        tabMacroMetric.classList.remove('active');
        boxMcMetricHeight.style.display = 'none';
        boxMcMetricWeight.style.display = 'none';
        boxMcImpHeight.style.display = 'flex';
        boxMcImpWeight.style.display = 'flex';
        calculate();
    };

    const dietPresets = {
        balanced: { p: 0.30, c: 0.40, f: 0.30 },
        high_protein: { p: 0.40, c: 0.30, f: 0.30 },
        high_carb: { p: 0.25, c: 0.55, f: 0.20 },
        keto: { p: 0.20, c: 0.05, f: 0.75 }
    };

    const goalMultipliers = {
        maintain: 1.0,
        cut: 0.80,
        agg_cut: 0.75,
        lean_bulk: 1.10,
        heavy_bulk: 1.15
    };

    function calculate() {
        let heightCm = 0;
        let weightKg = 0;

        if (unit === 'metric') {
            heightCm = parseFloat(mcHeightCm.value) || 175;
            weightKg = parseFloat(mcWeightKg.value) || 75;
        } else {
            const ft = parseFloat(mcHeightFt.value) || 5;
            const inch = parseFloat(mcHeightIn.value) || 9;
            heightCm = ((ft * 12) + inch) * 2.54;
            weightKg = (parseFloat(mcWeightLbs.value) || 165) * 0.453592;
        }

        const age = parseFloat(mcAge.value) || 28;
        const isMale = mcGender.value === 'male';
        const actMult = parseFloat(mcActivity.value) || 1.375;

        // Mifflin-St Jeor Formula
        let bmr = (10 * weightKg) + (6.25 * heightCm) - (5 * age);
        if (isMale) bmr += 5;
        else bmr -= 161;

        const tdee = bmr * actMult;
        const goalFactor = goalMultipliers[mcGoal.value] || 1.0;
        const targetCalories = Math.max(1200, Math.round(tdee * goalFactor));
        const calDelta = targetCalories - Math.round(tdee);

        const diet = dietPresets[mcDiet.value] || dietPresets.balanced;

        const protG = Math.round((targetCalories * diet.p) / 4);
        const carbG = Math.round((targetCalories * diet.c) / 4);
        const fatG = Math.round((targetCalories * diet.f) / 9);

        const protKcal = protG * 4;
        const carbKcal = carbG * 4;
        const fatKcal = fatG * 9;

        resMacroBig.textContent = `${targetCalories.toLocaleString()} kcal / day`;
        resSummary.textContent = `${calDelta >= 0 ? '+' : ''}${calDelta} kcal vs. Maintenance \u2022 Baseline TDEE: ${Math.round(tdee).toLocaleString()} kcal/day`;

        barProt.style.width = `${Math.round(diet.p * 100)}%`;
        barCarb.style.width = `${Math.round(diet.c * 100)}%`;
        barFat.style.width = `${Math.round(diet.f * 100)}%`;

        txtProtPct.textContent = `${Math.round(diet.p * 100)}%`;
        txtCarbPct.textContent = `${Math.round(diet.c * 100)}%`;
        txtFatPct.textContent = `${Math.round(diet.f * 100)}%`;

        boxProtVal.textContent = `${protG}g`;
        boxProtSub.textContent = `${protKcal} kcal (${Math.round(diet.p * 100)}%)`;

        boxCarbVal.textContent = `${carbG}g`;
        boxCarbSub.textContent = `${carbKcal} kcal (${Math.round(diet.c * 100)}%)`;

        boxFatVal.textContent = `${fatG}g`;
        boxFatSub.textContent = `${fatKcal} kcal (${Math.round(diet.f * 100)}%)`;

        const frequencies = [3, 4, 5, 6];
        macroMealBody.innerHTML = '';
        frequencies.forEach(m => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${m} Meals / Day</strong></td>
                <td><strong style="color: #0f172a;">${Math.round(targetCalories / m)} kcal</strong></td>
                <td><strong style="color: #059669;">${(protG / m).toFixed(1)}g</strong></td>
                <td><strong style="color: #0284c7;">${(carbG / m).toFixed(1)}g</strong></td>
                <td><strong style="color: #ea580c;">${(fatG / m).toFixed(1)}g</strong></td>
            `;
            macroMealBody.appendChild(tr);
        });
    }

    [mcGender, mcAge, mcHeightCm, mcWeightKg, mcHeightFt, mcHeightIn, mcWeightLbs, mcActivity, mcGoal, mcDiet].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_009ed5db');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_009ed5db');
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
