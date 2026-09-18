@extends('layouts.app', ['title' => 'Protein Calculator - Daily Protein Intake & Muscle Building Targets', 'platforms' => $platforms])

@section('content')
<style>
    .protCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .protCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .protCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(194, 65, 12, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .protCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .protCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .protCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .protTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .protTabBtn {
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
    .protTabBtn.active {
        background: #ffedd5;
        color: #ea580c;
    }

    /* Form Grids */
    .protFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .protField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .protField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .protInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .protInput:focus {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    /* Hero Banner */
    .protHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resProtBig {
        font-size: 42px;
        font-weight: 900;
        color: #fb923c;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .protStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .protStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .protStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .protStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .protTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .protTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .protTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .protTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .protGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .protGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="protCalcWrap">
    <div class="protCalcHeader">
        <div class="protCalcBadge"><i class="fas fa-drumstick-bite"></i> Sports Nutrition &amp; Macronutrient Target Engine</div>
        <h1 class="protCalcTitle">Protein Calculator</h1>
        <p class="protCalcSub">Calculate your optimal daily protein intake based on your body weight, physical activity level, and specific athletic or fat loss goal.</p>
    </div>

    <div class="protCalcCard">
        <!-- Tabs -->
        <div class="protTabs">
            <button type="button" class="protTabBtn active" id="tabProtMetric"><i class="fas fa-ruler"></i> Metric (kg, cm)</button>
            <button type="button" class="protTabBtn" id="tabProtImperial"><i class="fas fa-weight-scale"></i> US Customary (lbs, ft/in)</button>
        </div>

        <!-- Form Inputs -->
        <div class="protFormGrid">
            <div class="protField">
                <label for="prGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="prGender" class="protInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="protField">
                <label for="prAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="prAge" class="protInput" value="28" min="10" max="120">
            </div>

            <div class="protField" id="boxPrMetricWeight">
                <label for="prWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Body Weight (kg):</label>
                <input type="number" id="prWeightKg" class="protInput" value="75" min="20" max="300" step="0.1">
            </div>

            <div class="protField" id="boxPrImpWeight" style="display: none;">
                <label for="prWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Body Weight (lbs):</label>
                <input type="number" id="prWeightLbs" class="protInput" value="165" min="40" max="660" step="0.1">
            </div>

            <div class="protField" style="grid-column: 1 / -1;">
                <label for="prGoal"><i class="fas fa-bullseye" style="color: #059669;"></i> Fitness &amp; Training Goal:</label>
                <select id="prGoal" class="protInput">
                    <option value="sedentary">Sedentary (RDA Minimum: 0.8g per kg)</option>
                    <option value="endurance">Endurance Training / Running (1.3g per kg)</option>
                    <option value="active">Active Fitness &amp; Maintenance (1.6g per kg)</option>
                    <option value="muscle" selected>Muscle Building &amp; Hypertrophy (2.0g per kg)</option>
                    <option value="cutting">Fat Loss &amp; Muscle Sparing Cut (2.4g per kg)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_27df5a53" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Protein
            </button>
            <button type="button" id="btnResetTool_27df5a53" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="protHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Recommended Daily Protein Intake</div>
            <div class="resProtBig" id="resProtBig">150g / day</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">600 kcal from Protein &bull; 0.91g per lb of body weight</div>
        </div>

        <!-- Metrics Grid -->
        <div class="protStatsGrid">
            <div class="protStatBox">
                <div class="protStatLbl">Per Meal Target (4 Meals)</div>
                <div class="protStatVal" id="stPerMeal" style="color: #ea580c;">37.5g / meal</div>
            </div>
            <div class="protStatBox">
                <div class="protStatLbl">Per Meal Target (3 Meals)</div>
                <div class="protStatVal" id="stPer3Meal" style="color: #4f46e5;">50.0g / meal</div>
            </div>
            <div class="protStatBox">
                <div class="protStatLbl">Protein Energy</div>
                <div class="protStatVal" id="stProtCal" style="color: #059669;">600 kcal</div>
            </div>
            <div class="protStatBox">
                <div class="protStatLbl">Daily Minimum (RDA)</div>
                <div class="protStatVal" id="stRdaMin" style="color: #2563eb;">60g / day</div>
            </div>
        </div>

        <!-- Whole Food Equivalents Cheat Sheet -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-utensils" style="color: #ea580c;"></i> Real Food Protein Equivalents Cheat Sheet (To hit 150g):</div>
        <div class="protTableWrap">
            <table class="protTable">
                <thead>
                    <tr>
                        <th>Protein Source</th>
                        <th>Serving Size</th>
                        <th>Protein Content</th>
                        <th>Servings Needed</th>
                    </tr>
                </thead>
                <tbody id="protFoodBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="protGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Evidence-Based Protein Intake Rules</h4>
            <ul class="protGuideList">
                <li><strong>Sedentary RDA (0.8g/kg):</strong> The statistical minimum required to prevent clinical protein deficiency in non-exercising adults.</li>
                <li><strong>Hypertrophy Standard (1.6 - 2.2g/kg):</strong> The meta-analysis ceiling established by sports science where additional protein yields diminishing returns for natural muscle growth.</li>
                <li><strong>Cutting &amp; Caloric Deficits (2.2 - 2.6g/kg):</strong> Consuming higher protein during fat loss preserves lean muscle tissue and maximizes dietary satiety.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabProtMetric = document.getElementById('tabProtMetric');
    const tabProtImperial = document.getElementById('tabProtImperial');

    const boxPrMetricWeight = document.getElementById('boxPrMetricWeight');
    const boxPrImpWeight = document.getElementById('boxPrImpWeight');

    const prGender = document.getElementById('prGender');
    const prAge = document.getElementById('prAge');
    const prWeightKg = document.getElementById('prWeightKg');
    const prWeightLbs = document.getElementById('prWeightLbs');
    const prGoal = document.getElementById('prGoal');

    const resProtBig = document.getElementById('resProtBig');
    const resSummary = document.getElementById('resSummary');

    const stPerMeal = document.getElementById('stPerMeal');
    const stPer3Meal = document.getElementById('stPer3Meal');
    const stProtCal = document.getElementById('stProtCal');
    const stRdaMin = document.getElementById('stRdaMin');
    const protFoodBody = document.getElementById('protFoodBody');

    let unit = 'metric';

    tabProtMetric.onclick = () => {
        unit = 'metric';
        tabProtMetric.classList.add('active');
        tabProtImperial.classList.remove('active');
        boxPrMetricWeight.style.display = 'flex';
        boxPrImpWeight.style.display = 'none';
        calculate();
    };

    tabProtImperial.onclick = () => {
        unit = 'imperial';
        tabProtImperial.classList.add('active');
        tabProtMetric.classList.remove('active');
        boxPrMetricWeight.style.display = 'none';
        boxPrImpWeight.style.display = 'flex';
        calculate();
    };

    const multipliers = {
        sedentary: 0.8,
        endurance: 1.3,
        active: 1.6,
        muscle: 2.0,
        cutting: 2.4
    };

    function calculate() {
        let weightKg = 0;
        let weightLbs = 0;

        if (unit === 'metric') {
            weightKg = parseFloat(prWeightKg.value) || 75;
            weightLbs = weightKg * 2.20462;
        } else {
            weightLbs = parseFloat(prWeightLbs.value) || 165;
            weightKg = weightLbs * 0.453592;
        }

        const mult = multipliers[prGoal.value] || 2.0;
        const totalProteinG = Math.round(weightKg * mult);
        const protCalories = totalProteinG * 4;
        const perLb = (totalProteinG / weightLbs).toFixed(2);
        const rdaMinG = Math.round(weightKg * 0.8);

        resProtBig.textContent = `${totalProteinG}g / day`;
        resSummary.textContent = `${protCalories} kcal from Protein \u2022 ${perLb}g per lb of body weight (${mult}g/kg)`;

        stPerMeal.textContent = `${(totalProteinG / 4).toFixed(1)}g / meal`;
        stPer3Meal.textContent = `${(totalProteinG / 3).toFixed(1)}g / meal`;
        stProtCal.textContent = `${protCalories} kcal`;
        stRdaMin.textContent = `${rdaMinG}g / day`;

        const foods = [
            { name: 'Boneless Chicken Breast (Cooked)', portion: '100g (3.5 oz)', prot: 31 },
            { name: 'Large Whole Eggs', portion: '1 Large Egg (50g)', prot: 6 },
            { name: 'Whey Protein Powder', portion: '1 Scoop (30g)', prot: 24 },
            { name: '0% Plain Greek Yogurt', portion: '1 Cup (200g)', prot: 20 },
            { name: 'Wild Atlantic Salmon (Cooked)', portion: '100g (3.5 oz)', prot: 25 },
            { name: 'Extra Firm Tofu', portion: '100g (3.5 oz)', prot: 15 }
        ];

        protFoodBody.innerHTML = '';
        foods.forEach(f => {
            const servings = (totalProteinG / f.prot).toFixed(1);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${f.name}</strong></td>
                <td><span style="color: #64748b;">${f.portion}</span></td>
                <td><strong style="color: #ea580c;">${f.prot}g</strong></td>
                <td style="font-weight: 800; color: #0f172a;">${servings} servings</td>
            `;
            protFoodBody.appendChild(tr);
        });
    }

    [prGender, prAge, prWeightKg, prWeightLbs, prGoal].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_27df5a53');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_27df5a53');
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
