@extends('layouts.app', ['title' => 'Calorie Calculator - Daily Calorie Needs, TDEE & Macro Breakdown', 'platforms' => $platforms])

@section('content')
<style>
    .calCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .calCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .calCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #ef4444;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .calCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .calCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .calCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .calTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .calTabBtn {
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
    .calTabBtn.active {
        background: #fee2e2;
        color: #ef4444;
    }

    /* Form Grids */
    .calFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .calField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .calField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .calInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .calInput:focus {
        outline: none;
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }

    /* Hero Banner */
    .calHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resCalBig {
        font-size: 42px;
        font-weight: 900;
        color: #f87171;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .calStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .calStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .calStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .calStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .calTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .calTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .calTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .calTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .calGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .calGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="calCalcWrap">
    <div class="calCalcHeader">
        <div class="calCalcBadge"><i class="fas fa-fire"></i> Total Daily Energy Expenditure (TDEE) &amp; BMR Engine</div>
        <h1 class="calCalcTitle">Calorie Calculator</h1>
        <p class="calCalcSub">Calculate your daily calorie needs for maintenance, fat loss, or muscle gain using the clinical Mifflin-St Jeor metabolic formula.</p>
    </div>

    <div class="calCalcCard">
        <!-- Tabs -->
        <div class="calTabs">
            <button type="button" class="calTabBtn active" id="tabCalMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="calTabBtn" id="tabCalImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="calFormGrid">
            <div class="calField">
                <label for="clGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="clGender" class="calInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="calField">
                <label for="clAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="clAge" class="calInput" value="28" min="10" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="calField" id="boxCalMetricHeight">
                <label for="clHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="clHeightCm" class="calInput" value="175" min="50" max="260" step="0.1">
            </div>

            <div class="calField" id="boxCalMetricWeight">
                <label for="clWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (kg):</label>
                <input type="number" id="clWeightKg" class="calInput" value="70" min="10" max="400" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="calField" id="boxCalImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="clHeightFt" class="calInput" value="5" min="1" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="clHeightIn" class="calInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="calField" id="boxCalImpWeight" style="display: none;">
                <label for="clWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Weight (lbs):</label>
                <input type="number" id="clWeightLbs" class="calInput" value="154" min="20" max="800" step="0.1">
            </div>

            <div class="calField" style="grid-column: 1 / -1;">
                <label for="clActivity"><i class="fas fa-person-running" style="color: #ef4444;"></i> Physical Activity Level:</label>
                <select id="clActivity" class="calInput">
                    <option value="1.2">Sedentary (Desk job, little to no exercise)</option>
                    <option value="1.375" selected>Lightly Active (Light exercise / sports 1-3 days/week)</option>
                    <option value="1.55">Moderately Active (Moderate exercise / sports 3-5 days/week)</option>
                    <option value="1.725">Very Active (Hard exercise / sports 6-7 days/week)</option>
                    <option value="1.9">Extra Active (Very heavy physical labor or 2x/day training)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_cf565957" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Calorie
            </button>
            <button type="button" id="btnResetTool_cf565957" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="calHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Daily Maintenance Calories (TDEE)</div>
            <div class="resCalBig" id="resCalBig">2,289 kcal / day</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Basal Metabolic Rate (BMR): 1,665 kcal &bull; Activity Burn: 624 kcal</div>
        </div>

        <!-- Metrics Grid -->
        <div class="calStatsGrid">
            <div class="calStatBox">
                <div class="calStatLbl">Basal Metabolic Rate (BMR)</div>
                <div class="calStatVal" id="stBmr" style="color: #4f46e5;">1,665 kcal</div>
            </div>
            <div class="calStatBox">
                <div class="calStatLbl">Fat Loss Target (-1 lb/wk)</div>
                <div class="calStatVal" id="stLossCal" style="color: #059669;">1,789 kcal</div>
            </div>
            <div class="calStatBox">
                <div class="calStatLbl">Muscle Gain Target (+1 lb/wk)</div>
                <div class="calStatVal" id="stGainCal" style="color: #ea580c;">2,789 kcal</div>
            </div>
            <div class="calStatBox">
                <div class="calStatLbl">Daily Water Intake</div>
                <div class="calStatVal" id="stWater" style="color: #0284c7;">2.5 Liters</div>
            </div>
        </div>

        <!-- Caloric Goals Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #ef4444;"></i> Recommended Daily Calorie &amp; Macro Targets:</div>
        <div class="calTableWrap">
            <table class="calTable">
                <thead>
                    <tr>
                        <th>Fitness Goal</th>
                        <th>Daily Calories</th>
                        <th>Pace / Weekly Change</th>
                        <th>Protein (g)</th>
                        <th>Carbs (g)</th>
                        <th>Fat (g)</th>
                    </tr>
                </thead>
                <tbody id="calGoalsBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="calGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ef4444;"></i> Mifflin-St Jeor Metabolic Equations</h4>
            <ul class="calGuideList">
                <li><strong>Men BMR:</strong> $\text{BMR} = 10 \times \text{weight (kg)} + 6.25 \times \text{height (cm)} - 5 \times \text{age (y)} + 5$.</li>
                <li><strong>Women BMR:</strong> $\text{BMR} = 10 \times \text{weight (kg)} + 6.25 \times \text{height (cm)} - 5 \times \text{age (y)} - 161$.</li>
                <li><strong>3,500 kcal Rule:</strong> A deficit or surplus of approximately $3,500\ \text{kcal}$ translates to $\approx 1\ \text{lb}$ ($0.45\ \text{kg}$) of body fat lost or gained.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabCalMetric = document.getElementById('tabCalMetric');
    const tabCalImperial = document.getElementById('tabCalImperial');

    const boxCalMetricHeight = document.getElementById('boxCalMetricHeight');
    const boxCalMetricWeight = document.getElementById('boxCalMetricWeight');
    const boxCalImpHeight = document.getElementById('boxCalImpHeight');
    const boxCalImpWeight = document.getElementById('boxCalImpWeight');

    const clGender = document.getElementById('clGender');
    const clAge = document.getElementById('clAge');
    const clHeightCm = document.getElementById('clHeightCm');
    const clWeightKg = document.getElementById('clWeightKg');
    const clHeightFt = document.getElementById('clHeightFt');
    const clHeightIn = document.getElementById('clHeightIn');
    const clWeightLbs = document.getElementById('clWeightLbs');
    const clActivity = document.getElementById('clActivity');

    const resCalBig = document.getElementById('resCalBig');
    const resSummary = document.getElementById('resSummary');

    const stBmr = document.getElementById('stBmr');
    const stLossCal = document.getElementById('stLossCal');
    const stGainCal = document.getElementById('stGainCal');
    const stWater = document.getElementById('stWater');
    const calGoalsBody = document.getElementById('calGoalsBody');

    let unit = 'metric';

    tabCalMetric.onclick = () => {
        unit = 'metric';
        tabCalMetric.classList.add('active');
        tabCalImperial.classList.remove('active');
        boxCalMetricHeight.style.display = 'flex';
        boxCalMetricWeight.style.display = 'flex';
        boxCalImpHeight.style.display = 'none';
        boxCalImpWeight.style.display = 'none';
        calculate();
    };

    tabCalImperial.onclick = () => {
        unit = 'imperial';
        tabCalImperial.classList.add('active');
        tabCalMetric.classList.remove('active');
        boxCalMetricHeight.style.display = 'none';
        boxCalMetricWeight.style.display = 'none';
        boxCalImpHeight.style.display = 'flex';
        boxCalImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 0;
        let weightKg = 0;

        if (unit === 'metric') {
            heightCm = parseFloat(clHeightCm.value) || 175;
            weightKg = parseFloat(clWeightKg.value) || 70;
        } else {
            const ft = parseFloat(clHeightFt.value) || 5;
            const inch = parseFloat(clHeightIn.value) || 9;
            const totalInches = (ft * 12) + inch;
            heightCm = totalInches * 2.54;
            weightKg = (parseFloat(clWeightLbs.value) || 154) * 0.453592;
        }

        const age = parseFloat(clAge.value) || 28;
        const gender = clGender.value;
        const activity = parseFloat(clActivity.value) || 1.375;

        // Mifflin-St Jeor Formula
        let bmr = (10 * weightKg) + (6.25 * heightCm) - (5 * age);
        if (gender === 'male') {
            bmr += 5;
        } else {
            bmr -= 161;
        }

        const tdee = bmr * activity;
        const activityBurn = tdee - bmr;
        const waterLiters = (weightKg * 0.035).toFixed(1);

        resCalBig.textContent = `${Math.round(tdee).toLocaleString()} kcal / day`;
        resSummary.textContent = `Basal Metabolic Rate (BMR): ${Math.round(bmr).toLocaleString()} kcal \u2022 Activity Burn: ${Math.round(activityBurn).toLocaleString()} kcal`;

        stBmr.textContent = `${Math.round(bmr).toLocaleString()} kcal`;
        stLossCal.textContent = `${Math.round(tdee - 500).toLocaleString()} kcal`;
        stGainCal.textContent = `${Math.round(tdee + 500).toLocaleString()} kcal`;
        stWater.textContent = unit === 'metric' ? `${waterLiters} Liters` : `${(waterLiters * 33.814).toFixed(0)} fl oz`;

        const goals = [
            { name: 'Maintain Current Weight', diff: 0, pace: '0.0 lbs/wk (Hold)', color: '#4f46e5' },
            { name: 'Mild Weight Loss', diff: -250, pace: '-0.5 lb / wk (-0.25 kg)', color: '#059669' },
            { name: 'Standard Weight Loss', diff: -500, pace: '-1.0 lb / wk (-0.45 kg)', color: '#059669' },
            { name: 'Extreme Weight Loss', diff: -1000, pace: '-2.0 lbs / wk (-0.90 kg)', color: '#0284c7' },
            { name: 'Mild Muscle Gain', diff: 250, pace: '+0.5 lb / wk (+0.25 kg)', color: '#ea580c' },
            { name: 'Active Bulking / Gain', diff: 500, pace: '+1.0 lb / wk (+0.45 kg)', color: '#ea580c' }
        ];

        calGoalsBody.innerHTML = '';
        goals.forEach(g => {
            const cal = Math.max(1000, Math.round(tdee + g.diff));
            // 30% Protein (4 kcal/g), 40% Carbs (4 kcal/g), 30% Fat (9 kcal/g)
            const proteinG = Math.round((cal * 0.30) / 4);
            const carbG = Math.round((cal * 0.40) / 4);
            const fatG = Math.round((cal * 0.30) / 9);

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${g.name}</strong></td>
                <td style="font-weight: 800; color: ${g.color}; font-size: 15px;">${cal.toLocaleString()} kcal</td>
                <td style="color: #64748b;">${g.pace}</td>
                <td><strong>${proteinG}g</strong> (30%)</td>
                <td><strong>${carbG}g</strong> (40%)</td>
                <td><strong>${fatG}g</strong> (30%)</td>
            `;
            calGoalsBody.appendChild(tr);
        });
    }

    [clGender, clAge, clHeightCm, clWeightKg, clHeightFt, clHeightIn, clWeightLbs, clActivity].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_cf565957');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_cf565957');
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
