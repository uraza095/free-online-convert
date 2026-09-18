@extends('layouts.app', ['title' => 'Fat Intake Calculator - Daily Fat Needs & Healthy Lipid Intake', 'platforms' => $platforms])

@section('content')
<style>
    .fatCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .fatCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .fatCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .fatCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .fatCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .fatCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .fatTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .fatTabBtn {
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
    .fatTabBtn.active {
        background: #fef3c7;
        color: #b45309;
    }

    /* Form Grids */
    .fatFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .fatField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .fatField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .fatInput, .fatSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .fatInput:focus, .fatSelect:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
    }

    /* Hero Banner */
    .fatHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resFatBig {
        font-size: 42px;
        font-weight: 900;
        color: #fbbf24;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .fatStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .fatStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .fatStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .fatStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Breakdown Table */
    .fatTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .fatTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .fatTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .fatTable tr:hover {
        background: #f8fafc;
    }

    .fatBadgeSuccess {
        background: #dcfce7;
        color: #15803d;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 11px;
    }
    .fatBadgeWarn {
        background: #fef3c7;
        color: #b45309;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 11px;
    }
    .fatBadgeInfo {
        background: #e0f2fe;
        color: #0369a1;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 11px;
    }

    /* Content prose */
    .fatProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .fatProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .fatProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .fatProse p {
        margin-bottom: 14px;
    }
    .fatProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .fatProse li {
        margin-bottom: 6px;
    }
</style>

<div class="fatCalcWrap">
    <div class="fatCalcHeader">
        <div class="fatCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Macronutrient & Lipid Science
        </div>
        <h1 class="fatCalcTitle">Fat Intake Calculator</h1>
        <p class="fatCalcSub">Calculate your daily dietary fat requirements in grams and calories based on your body metrics, activity level, fitness goal, and preferred dietary framework.</p>
    </div>

    <div class="fatCalcCard">
        <!-- Unit Switcher -->
        <div class="fatTabs">
            <button type="button" class="fatTabBtn active" id="tabMetric" onclick="setUnitMode('metric')">Metric (kg, cm)</button>
            <button type="button" class="fatTabBtn" id="tabImperial" onclick="setUnitMode('imperial')">US Customary (lbs, ft / in)</button>
        </div>

        <!-- Input Fields -->
        <div class="fatFormGrid">
            <div class="fatField">
                <label for="gender">Biological Sex</label>
                <select id="gender" class="fatSelect" onchange="calcFat()">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="fatField">
                <label for="age">Age (years)</label>
                <input type="number" id="age" class="fatInput" value="28" min="15" max="100" oninput="calcFat()">
            </div>

            <!-- Metric Height / Weight -->
            <div class="fatField" id="fieldHeightMetric">
                <label for="heightCm">Height (cm)</label>
                <input type="number" id="heightCm" class="fatInput" value="178" min="80" max="250" oninput="calcFat()">
            </div>

            <div class="fatField" id="fieldWeightMetric">
                <label for="weightKg">Weight (kg)</label>
                <input type="number" id="weightKg" class="fatInput" value="75" min="30" max="300" step="0.5" oninput="calcFat()">
            </div>

            <!-- Imperial Height / Weight (hidden by default) -->
            <div class="fatField" id="fieldHeightImperial" style="display: none;">
                <label>Height (ft & in)</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="heightFt" class="fatInput" value="5" min="3" max="8" style="width: 50%;" placeholder="ft" oninput="calcFat()">
                    <input type="number" id="heightIn" class="fatInput" value="10" min="0" max="11" style="width: 50%;" placeholder="in" oninput="calcFat()">
                </div>
            </div>

            <div class="fatField" id="fieldWeightImperial" style="display: none;">
                <label for="weightLbs">Weight (lbs)</label>
                <input type="number" id="weightLbs" class="fatInput" value="165" min="60" max="650" step="0.5" oninput="calcFat()">
            </div>

            <div class="fatField">
                <label for="activity">Physical Activity Level</label>
                <select id="activity" class="fatSelect" onchange="calcFat()">
                    <option value="1.2">Sedentary (Desk job, minimal exercise)</option>
                    <option value="1.375" selected>Lightly Active (1-3 days/week exercise)</option>
                    <option value="1.55">Moderately Active (3-5 days/week moderate exercise)</option>
                    <option value="1.725">Very Active (6-7 days/week hard exercise)</option>
                    <option value="1.9">Extra Active (Intense training / physical labor)</option>
                </select>
            </div>

            <div class="fatField">
                <label for="goal">Primary Health & Body Goal</label>
                <select id="goal" class="fatSelect" onchange="calcFat()">
                    <option value="-500">Weight Loss (-500 kcal deficit)</option>
                    <option value="-250">Mild Weight Loss (-250 kcal deficit)</option>
                    <option value="0" selected>Weight Maintenance</option>
                    <option value="250">Mild Muscle Gain (+250 kcal surplus)</option>
                    <option value="500">Weight & Muscle Gain (+500 kcal surplus)</option>
                </select>
            </div>
        </div>

        <!-- Result Overview -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_cff3ffda" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Fat Intake
            </button>
            <button type="button" id="btnResetTool_cff3ffda" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="fatHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Optimal Daily Fat Intake (Balanced 28%)</span>
                    <div class="resFatBig" id="resFatGrams">68 - 82 g</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resFatCalories">612 – 738 kcal per day</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Target Daily Energy</div>
                    <div style="font-size: 26px; font-weight: 800; color: #f8fafc;" id="resTDEE">2,420 kcal</div>
                    <div style="font-size: 12px; color: #38bdf8;" id="resBmr">BMR: 1,740 kcal</div>
                </div>
            </div>
        </div>

        <!-- Key Lipid Metrics Grid -->
        <div class="fatStatsGrid">
            <div class="fatStatBox">
                <div class="fatStatLbl">Essential Minimum</div>
                <div class="fatStatVal" style="color: #ef4444;" id="resMinFat">45 g</div>
                <div style="font-size: 11.5px; color: #64748b;">0.6 g/kg (hormone floor)</div>
            </div>
            <div class="fatStatBox">
                <div class="fatStatLbl">Saturated Fat Limit</div>
                <div class="fatStatVal" style="color: #f59e0b;" id="resSatFat">&lt; 27 g</div>
                <div style="font-size: 11.5px; color: #64748b;">&lt;10% total calories (AHA)</div>
            </div>
            <div class="fatStatBox">
                <div class="fatStatLbl">Healthy Unsaturated</div>
                <div class="fatStatVal" style="color: #10b981;" id="resUnsatFat">45 - 60 g</div>
                <div style="font-size: 11.5px; color: #64748b;">Monounsaturated & Poly</div>
            </div>
            <div class="fatStatBox">
                <div class="fatStatLbl">Target Intake / kg</div>
                <div class="fatStatVal" style="color: #6366f1;" id="resFatPerKg">1.00 g/kg</div>
                <div style="font-size: 11.5px; color: #64748b;">Based on body weight</div>
            </div>
        </div>

        <!-- Comprehensive Protocols Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Dietary Fat Targets by Protocol</h3>
        <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Different nutrition styles allocate dietary lipids differently. Below are your personalized targets across the most recognized nutritional approaches:</p>
        
        <div style="overflow-x: auto;">
            <table class="fatTable">
                <thead>
                    <tr>
                        <th>Diet Style</th>
                        <th>% of Calories</th>
                        <th>Daily Fat (Grams)</th>
                        <th>Fat Calories</th>
                        <th>Best For</th>
                    </tr>
                </thead>
                <tbody id="protocolTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="fatCalcCard fatProse">
        <h2>Understanding Dietary Fat: Why You Need Fat in Your Diet</h2>
        <p>Dietary fats are an indispensable macronutrient alongside protein and carbohydrates. Each gram of dietary fat provides <strong>9 kilocalories</strong> of energy, making it the most energy-dense macronutrient. Far from being something to eliminate, adequate fat intake is crucial for hormone production, cellular structure, brain function, and the absorption of essential micronutrients.</p>

        <h3>1. Essential Physiological Functions of Fat</h3>
        <ul>
            <li><strong>Steroid & Sex Hormone Synthesis:</strong> Dietary cholesterol and healthy fatty acids serve as the biological precursors for testosterone, estrogen, progesterone, and cortisol. Chronically low fat intake (&lt;15-20% of calories) frequently leads to hormonal disruptions and decreased vitality.</li>
            <li><strong>Fat-Soluble Vitamin Bioavailability:</strong> Vitamins <strong>A, D, E, and K</strong> are fat-soluble and cannot be properly absorbed or utilized by the gastrointestinal tract without co-ingesting dietary lipids.</li>
            <li><strong>Cell Membrane Integrity & Brain Health:</strong> Phospholipids and polyunsaturated fatty acids (specifically DHA and EPA Omega-3s) constitute a major portion of neural tissue and cellular membranes.</li>
            <li><strong>Satiety & Blood Sugar Stabilization:</strong> Fat slows gastric emptying, blunting rapid glycemic spikes and promoting prolonged satiety hormones like CCK (cholecystokinin) and peptide YY.</li>
        </ul>

        <h3>2. Types of Dietary Fats</h3>
        <ul>
            <li><strong>Monounsaturated Fatty Acids (MUFAs):</strong> Found in extra virgin olive oil, avocados, almonds, and macadamia nuts. MUFAs improve endothelial function and promote favorable HDL-to-LDL ratios.</li>
            <li><strong>Polyunsaturated Fatty Acids (PUFAs):</strong> Includes essential Omega-3 (ALA, EPA, DHA from fatty fish, walnuts, chia seeds) and Omega-6 (linoleic acid). These regulate systemic inflammation, cardiovascular health, and cognition.</li>
            <li><strong>Saturated Fatty Acids (SFAs):</strong> Found in animal fats, butter, cheese, and coconut oil. Dietary guidelines generally recommend capping saturated fat at <strong>&le; 7% to 10% of total daily calories</strong> to maintain cardiovascular health.</li>
            <li><strong>Industrial Trans Fats:</strong> Hydrogenated vegetable oils that elevate LDL while lowering HDL. These should be strictly avoided (&lt;1% or 0g).</li>
        </ul>

        <h3>3. How the Fat Intake Calculator Works</h3>
        <p>This calculator utilizes the clinically validated <strong>Mifflin-St Jeor Equation</strong> to determine your Basal Metabolic Rate (BMR), applies the standard physical activity multiplier, and incorporates your caloric deficit or surplus goal to calculate Total Daily Energy Expenditure (TDEE). Dietary fat targets are then calculated across evidence-based caloric percentages, converting lipid energy at <strong>9 kcal per gram</strong>.</p>
    </div>
</div>

<script>
    let currentUnit = 'metric';

    function setUnitMode(mode) {
        currentUnit = mode;
        const tabMetric = document.getElementById('tabMetric');
        const tabImperial = document.getElementById('tabImperial');
        const metricHeight = document.getElementById('fieldHeightMetric');
        const metricWeight = document.getElementById('fieldWeightMetric');
        const imperialHeight = document.getElementById('fieldHeightImperial');
        const imperialWeight = document.getElementById('fieldWeightImperial');

        if (mode === 'metric') {
            tabMetric.classList.add('active');
            tabImperial.classList.remove('active');
            metricHeight.style.display = 'flex';
            metricWeight.style.display = 'flex';
            imperialHeight.style.display = 'none';
            imperialWeight.style.display = 'none';

            // Convert imperial to metric inputs
            const lbs = parseFloat(document.getElementById('weightLbs').value) || 165;
            document.getElementById('weightKg').value = (lbs * 0.45359237).toFixed(1);

            const ft = parseFloat(document.getElementById('heightFt').value) || 5;
            const inch = parseFloat(document.getElementById('heightIn').value) || 10;
            document.getElementById('heightCm').value = Math.round((ft * 12 + inch) * 2.54);
        } else {
            tabImperial.classList.add('active');
            tabMetric.classList.remove('active');
            metricHeight.style.display = 'none';
            metricWeight.style.display = 'none';
            imperialHeight.style.display = 'flex';
            imperialWeight.style.display = 'flex';

            // Convert metric to imperial inputs
            const kg = parseFloat(document.getElementById('weightKg').value) || 75;
            document.getElementById('weightLbs').value = (kg * 2.20462).toFixed(1);

            const cm = parseFloat(document.getElementById('heightCm').value) || 178;
            const totalInches = cm / 2.54;
            document.getElementById('heightFt').value = Math.floor(totalInches / 12);
            document.getElementById('heightIn').value = Math.round(totalInches % 12);
        }
        calcFat();
    }

    function calcFat() {
        const gender = document.getElementById('gender').value;
        const age = parseFloat(document.getElementById('age').value) || 28;
        const activity = parseFloat(document.getElementById('activity').value) || 1.375;
        const goalDelta = parseFloat(document.getElementById('goal').value) || 0;

        let weightKg = 75;
        let heightCm = 178;

        if (currentUnit === 'metric') {
            weightKg = parseFloat(document.getElementById('weightKg').value) || 75;
            heightCm = parseFloat(document.getElementById('heightCm').value) || 178;
        } else {
            const lbs = parseFloat(document.getElementById('weightLbs').value) || 165;
            weightKg = lbs * 0.45359237;

            const ft = parseFloat(document.getElementById('heightFt').value) || 5;
            const inch = parseFloat(document.getElementById('heightIn').value) || 10;
            heightCm = (ft * 12 + inch) * 2.54;
        }

        // BMR (Mifflin-St Jeor)
        let bmr = (10 * weightKg) + (6.25 * heightCm) - (5 * age);
        if (gender === 'male') {
            bmr += 5;
        } else {
            bmr -= 161;
        }

        const tdee = Math.round(bmr * activity);
        const targetCalories = Math.max(1200, Math.round(tdee + goalDelta));

        // Standard recommended fat (25% to 30%, midpoint ~28%)
        const minStandardGrams = Math.round((targetCalories * 0.25) / 9);
        const maxStandardGrams = Math.round((targetCalories * 0.30) / 9);
        const minStandardKcal = Math.round(minStandardGrams * 9);
        const maxStandardKcal = Math.round(maxStandardGrams * 9);

        // Essential minimum fat (0.6g per kg or ~18%)
        const essentialGrams = Math.max(30, Math.round(weightKg * 0.6));

        // Saturated fat ceiling (10% of calories)
        const satFatMaxGrams = Math.round((targetCalories * 0.10) / 9);

        // Unsaturated range
        const unsatMin = Math.max(15, minStandardGrams - satFatMaxGrams);
        const unsatMax = Math.max(25, maxStandardGrams - Math.round(satFatMaxGrams * 0.7));

        // Fat per kg of bodyweight
        const avgFatGrams = (minStandardGrams + maxStandardGrams) / 2;
        const fatPerKg = (avgFatGrams / weightKg).toFixed(2);

        // Update UI
        document.getElementById('resFatGrams').textContent = `${minStandardGrams} - ${maxStandardGrams} g`;
        document.getElementById('resFatCalories').textContent = `${minStandardKcal} – ${maxStandardKcal} kcal per day (${Math.round(minStandardKcal/targetCalories*100)}% - ${Math.round(maxStandardKcal/targetCalories*100)}% of total energy)`;
        document.getElementById('resTDEE').textContent = `${targetCalories.toLocaleString()} kcal`;
        document.getElementById('resBmr').textContent = `BMR: ${Math.round(bmr).toLocaleString()} kcal`;

        document.getElementById('resMinFat').textContent = `${essentialGrams} g`;
        document.getElementById('resSatFat').textContent = `< ${satFatMaxGrams} g`;
        document.getElementById('resUnsatFat').textContent = `${unsatMin} - ${unsatMax} g`;
        document.getElementById('resFatPerKg').textContent = `${fatPerKg} g/kg`;

        // Protocols table
        const protocols = [
            { name: 'Low-Fat Cutting', pct: 0.18, range: '15 – 20%', desc: 'Strict bodybuilding cut / low lipid preference', badge: 'fatBadgeWarn' },
            { name: 'Standard Balanced', pct: 0.28, range: '25 – 30%', desc: 'General health, athletic performance & longevity', badge: 'fatBadgeSuccess' },
            { name: 'Moderate Healthy Fat', pct: 0.33, range: '30 – 35%', desc: 'Hormonal support, active endurance & satiety', badge: 'fatBadgeInfo' },
            { name: 'Mediterranean Diet', pct: 0.38, range: '35 – 40%', desc: 'Rich in extra virgin olive oil, nuts & fish', badge: 'fatBadgeSuccess' },
            { name: 'Low-Carb / Ketogenic', pct: 0.72, range: '70 – 75%', desc: 'Ketosis, therapeutic low-carb protocols', badge: 'fatBadgeInfo' }
        ];

        let tableHtml = '';
        protocols.forEach(p => {
            const fatKcal = Math.round(targetCalories * p.pct);
            const fatGrams = Math.round(fatKcal / 9);
            tableHtml += `
                <tr>
                    <td><strong>${p.name}</strong></td>
                    <td><span class="${p.badge}">${p.range}</span></td>
                    <td><strong style="color: #0f172a; font-size: 15px;">${fatGrams} g</strong></td>
                    <td>${fatKcal} kcal</td>
                    <td><span style="font-size: 12.5px; color: #64748b;">${p.desc}</span></td>
                </tr>
            `;
        });

        document.getElementById('protocolTableBody').innerHTML = tableHtml;
    }

    // Run calculation on initial load
    document.addEventListener('DOMContentLoaded', () => {
        calcFat();
    
    const btnSubmit = document.getElementById('btnSubmitTool_cff3ffda');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcFat();
        });
    }
    const btnReset = document.getElementById('btnResetTool_cff3ffda');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcFat();
        });
    }
});
</script>
@endsection