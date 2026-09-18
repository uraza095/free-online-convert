@extends('layouts.app', ['title' => 'Pregnancy Weight Gain Calculator - IOM & ACOG Weekly Target Tracker', 'platforms' => $platforms])

@section('content')
<style>
    .pregWeightWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pregWeightHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pregWeightBadge {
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
    .pregWeightTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pregWeightSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pregWeightCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .pregWeightTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .pregWeightTabBtn {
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
    .pregWeightTabBtn.active {
        background: #dcfce7;
        color: #15803d;
    }

    /* Form Grids */
    .pregWeightFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pregWeightField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .pregWeightField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .pregWeightInput, .pregWeightSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .pregWeightInput:focus, .pregWeightSelect:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .pregWeightHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resWeightBig {
        font-size: 42px;
        font-weight: 900;
        color: #4ade80;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Status Pill */
    .statusPill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 12.5px;
        font-weight: 800;
        margin-top: 6px;
    }
    .statusPillOptimal { background: #dcfce7; color: #15803d; }
    .statusPillLow { background: #e0f2fe; color: #0369a1; }
    .statusPillHigh { background: #fef3c7; color: #b45309; }

    /* Metrics Grid */
    .pregWeightStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .pregWeightStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .pregWeightStatVal {
        font-size: 21px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .pregWeightStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Breakdown Grid */
    .anatomicalGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-top: 14px;
    }
    .anatomicalCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
    }
    .anatVal {
        font-size: 16px;
        font-weight: 800;
        color: #059669;
    }
    .anatLbl {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        margin-top: 2px;
    }

    /* Table */
    .pregWeightTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .pregWeightTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .pregWeightTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .pregWeightTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .pregWeightProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .pregWeightProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .pregWeightProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .pregWeightProse p {
        margin-bottom: 14px;
    }
    .pregWeightProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .pregWeightProse li {
        margin-bottom: 6px;
    }
</style>

<div class="pregWeightWrap">
    <div class="pregWeightHeader">
        <div class="pregWeightBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20.42 4.58a5.4 5.4 0 0 0-7.65 0l-.77.78-.77-.78a5.4 5.4 0 0 0-7.65 7.65l.77.78L12 21.23l7.77-7.22.77-.78a5.4 5.4 0 0 0 0-7.65z"/></svg>
            IOM & ACOG Maternal Weight Guidelines
        </div>
        <h1 class="pregWeightTitle">Pregnancy Weight Gain Calculator</h1>
        <p class="pregWeightSub">Calculate your recommended pregnancy weight gain by week based on your pre-pregnancy BMI, gestational week, and Institute of Medicine guidelines.</p>
    </div>

    <div class="pregWeightCard">
        <!-- Unit Switcher -->
        <div class="pregWeightTabs">
            <button type="button" class="pregWeightTabBtn active" id="tabMetric" onclick="setUnitMode('metric')">Metric (kg, cm)</button>
            <button type="button" class="pregWeightTabBtn" id="tabImperial" onclick="setUnitMode('imperial')">US Customary (lbs, ft / in)</button>
        </div>

        <!-- FORM INPUTS -->
        <div class="pregWeightFormGrid">
            <!-- Pregnancy Type -->
            <div class="pregWeightField">
                <label for="pregType">Pregnancy Type</label>
                <select id="pregType" class="pregWeightSelect" onchange="calcPregWeight()">
                    <option value="single" selected>Single Baby (Singleton)</option>
                    <option value="twins">Twins (Multiple)</option>
                </select>
            </div>

            <!-- Current Week -->
            <div class="pregWeightField">
                <label for="currentWeek">Current Week of Pregnancy</label>
                <input type="number" id="currentWeek" class="pregWeightInput" value="20" min="1" max="42" oninput="calcPregWeight()">
            </div>

            <!-- Metric Height & Weights -->
            <div class="pregWeightField" id="fieldHeightMetric">
                <label for="heightCm">Height (cm)</label>
                <input type="number" id="heightCm" class="pregWeightInput" value="165" min="120" max="230" oninput="calcPregWeight()">
            </div>

            <div class="pregWeightField" id="fieldPreWeightMetric">
                <label for="preWeightKg">Pre-Pregnancy Weight (kg)</label>
                <input type="number" id="preWeightKg" class="pregWeightInput" value="62.0" min="30" max="250" step="0.5" oninput="calcPregWeight()">
            </div>

            <div class="pregWeightField" id="fieldCurWeightMetric">
                <label for="curWeightKg">Current Weight (kg)</label>
                <input type="number" id="curWeightKg" class="pregWeightInput" value="67.5" min="30" max="250" step="0.5" oninput="calcPregWeight()">
            </div>

            <!-- Imperial Height & Weights (Hidden by default) -->
            <div class="pregWeightField" id="fieldHeightImperial" style="display: none;">
                <label>Height (ft & in)</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="heightFt" class="pregWeightInput" value="5" min="3" max="7" style="width: 50%;" placeholder="ft" oninput="calcPregWeight()">
                    <input type="number" id="heightIn" class="pregWeightInput" value="5" min="0" max="11" style="width: 50%;" placeholder="in" oninput="calcPregWeight()">
                </div>
            </div>

            <div class="pregWeightField" id="fieldPreWeightImperial" style="display: none;">
                <label for="preWeightLbs">Pre-Pregnancy Weight (lbs)</label>
                <input type="number" id="preWeightLbs" class="pregWeightInput" value="136.7" min="65" max="550" step="0.5" oninput="calcPregWeight()">
            </div>

            <div class="pregWeightField" id="fieldCurWeightImperial" style="display: none;">
                <label for="curWeightLbs">Current Weight (lbs)</label>
                <input type="number" id="curWeightLbs" class="pregWeightInput" value="148.8" min="65" max="550" step="0.5" oninput="calcPregWeight()">
            </div>
        </div>

        <!-- Hero Results Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_c57738de" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Pregnancy Weight Gain
            </button>
            <button type="button" id="btnResetTool_c57738de" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="pregWeightHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Recommended Weight at Week <span id="heroWeekNum">20</span></span>
                    <div class="resWeightBig" id="resTargetCurrentRange">65.8 – 67.5 kg</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resActualGainedSub">Actual Gained: +5.5 kg (Target gain: +3.8 to +5.5 kg)</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Weight Gain Status</div>
                    <div id="statusPillContainer">
                        <span class="statusPill statusPillOptimal" id="resStatusPill">On Track (Optimal Gain)</span>
                    </div>
                    <div style="font-size: 12px; color: #94a3b8; margin-top: 4px;" id="resBmiSummary">Pre-pregnancy BMI: 22.8 (Normal Weight)</div>
                </div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="pregWeightStatsGrid">
            <div class="pregWeightStatBox">
                <div class="pregWeightStatLbl">Total 40-Week Target Gain</div>
                <div class="pregWeightStatVal" style="color: #059669;" id="resTotalGainRange">11.5 – 16.0 kg</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resTotalGainSub">25 – 35 lbs (IOM standard)</div>
            </div>
            <div class="pregWeightStatBox">
                <div class="pregWeightStatLbl">Pre-Pregnancy BMI</div>
                <div class="pregWeightStatVal" style="color: #0284c7;" id="resPreBmi">22.8 kg/m²</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resBmiCategory">Normal Weight Category</div>
            </div>
            <div class="pregWeightStatBox">
                <div class="pregWeightStatLbl">2nd/3rd Tri Weekly Rate</div>
                <div class="pregWeightStatVal" style="color: #8b5cf6;" id="resWeeklyRate">~0.42 kg/wk</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resWeeklyRateSub">~0.9 lbs per week</div>
            </div>
            <div class="pregWeightStatBox">
                <div class="pregWeightStatLbl">Est. Full Term Weight</div>
                <div class="pregWeightStatVal" style="color: #f59e0b;" id="resFullTermWeight">73.5 – 78.0 kg</div>
                <div style="font-size: 11.5px; color: #64748b;">Target at 40 weeks delivery</div>
            </div>
        </div>

        <!-- Anatomical Weight Breakdown Box -->
        <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 16px; padding: 20px; margin-bottom: 24px;">
            <div style="font-size: 14px; font-weight: 800; color: #581c87; margin-bottom: 4px;">Where Does the Pregnancy Weight Go? (Anatomical Breakdown at 40 Weeks)</div>
            <div style="font-size: 12.5px; color: #7e22ce;">Pregnancy weight is essential maternal physiological tissue and baby growth, not just body fat:</div>

            <div class="anatomicalGrid">
                <div class="anatomicalCard">
                    <div class="anatVal" id="anatBaby">3.4 kg / 7.5 lb</div>
                    <div class="anatLbl">Baby Weight</div>
                </div>
                <div class="anatomicalCard">
                    <div class="anatVal" id="anatPlacenta">0.7 kg / 1.5 lb</div>
                    <div class="anatLbl">Placenta</div>
                </div>
                <div class="anatomicalCard">
                    <div class="anatVal" id="anatFluid">0.9 kg / 2.0 lb</div>
                    <div class="anatLbl">Amniotic Fluid</div>
                </div>
                <div class="anatomicalCard">
                    <div class="anatVal" id="anatUterus">0.9 kg / 2.0 lb</div>
                    <div class="anatLbl">Uterine Muscle</div>
                </div>
                <div class="anatomicalCard">
                    <div class="anatVal" id="anatBreast">0.9 kg / 2.0 lb</div>
                    <div class="anatLbl">Breast Tissue</div>
                </div>
                <div class="anatomicalCard">
                    <div class="anatVal" id="anatBlood">1.8 kg / 4.0 lb</div>
                    <div class="anatLbl">Blood Volume</div>
                </div>
                <div class="anatomicalCard">
                    <div class="anatVal" id="anatMaternalFat">3.2 kg / 7.0 lb</div>
                    <div class="anatLbl">Maternal Nutrient Stores</div>
                </div>
                <div class="anatomicalCard">
                    <div class="anatVal" id="anatWater">1.8 kg / 4.0 lb</div>
                    <div class="anatLbl">Body Fluids</div>
                </div>
            </div>
        </div>

        <!-- Milestone Weight Gain Progression Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Target Weight Gain Progression by Trimester</h3>
        <div style="overflow-x: auto;">
            <table class="pregWeightTable">
                <thead>
                    <tr>
                        <th>Gestational Milestone</th>
                        <th>Recommended Weight Range</th>
                        <th>Target Weight Gain</th>
                        <th>Weekly Gain Rate</th>
                    </tr>
                </thead>
                <tbody id="progressionTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="pregWeightCard pregWeightProse">
        <h2>The Clinical Science of Healthy Pregnancy Weight Gain</h2>
        <p>Gaining an appropriate amount of weight during pregnancy supports your developing baby's growth while protecting your metabolic and cardiovascular health. The <strong>Institute of Medicine (IOM)</strong> and the <strong>American College of Obstetricians and Gynecologists (ACOG)</strong> have established standardized weight gain recommendations based strictly on pre-pregnancy Body Mass Index (BMI).</p>

        <h3>1. IOM Weight Gain Recommendations by BMI Category</h3>
        <ul>
            <li><strong>Underweight (BMI &lt; 18.5):</strong> 28 to 40 lbs (12.5 to 18.0 kg) &bull; Weekly rate in 2nd/3rd Tri: ~1.0–1.3 lbs/week.</li>
            <li><strong>Normal Weight (BMI 18.5 – 24.9):</strong> 25 to 35 lbs (11.5 to 16.0 kg) &bull; Weekly rate in 2nd/3rd Tri: ~0.8–1.0 lbs/week.</li>
            <li><strong>Overweight (BMI 25.0 – 29.9):</strong> 15 to 25 lbs (7.0 to 11.5 kg) &bull; Weekly rate in 2nd/3rd Tri: ~0.5–0.7 lbs/week.</li>
            <li><strong>Obese (BMI &ge; 30.0):</strong> 11 to 20 lbs (5.0 to 9.0 kg) &bull; Weekly rate in 2nd/3rd Tri: ~0.4–0.6 lbs/week.</li>
            <li><strong>Twins (Normal BMI):</strong> 37 to 54 lbs (16.8 to 24.5 kg).</li>
        </ul>

        <h3>2. Why Dieting During Pregnancy Is Dangerous</h3>
        <p>Pregnancy is never a time for weight loss or extreme caloric restriction. Severe caloric restriction can lead to ketonemia (ketones in the blood), which can impair fetal neurological development. If your weight gain is tracking above or below the target curve, focus on nutrient-dense whole foods (lean proteins, healthy fats, fiber, and complex carbohydrates) rather than calorie restriction.</p>
    </div>
</div>

<script>
    let currentUnit = 'metric';

    function setUnitMode(mode) {
        currentUnit = mode;
        document.getElementById('tabMetric').classList.toggle('active', mode === 'metric');
        document.getElementById('tabImperial').classList.toggle('active', mode === 'imperial');

        const mH = document.getElementById('fieldHeightMetric');
        const mPre = document.getElementById('fieldPreWeightMetric');
        const mCur = document.getElementById('fieldCurWeightMetric');

        const iH = document.getElementById('fieldHeightImperial');
        const iPre = document.getElementById('fieldPreWeightImperial');
        const iCur = document.getElementById('fieldCurWeightImperial');

        if (mode === 'metric') {
            mH.style.display = 'flex';
            mPre.style.display = 'flex';
            mCur.style.display = 'flex';
            iH.style.display = 'none';
            iPre.style.display = 'none';
            iCur.style.display = 'none';

            const lbsPre = parseFloat(document.getElementById('preWeightLbs').value) || 136.7;
            document.getElementById('preWeightKg').value = (lbsPre * 0.45359237).toFixed(1);

            const lbsCur = parseFloat(document.getElementById('curWeightLbs').value) || 148.8;
            document.getElementById('curWeightKg').value = (lbsCur * 0.45359237).toFixed(1);

            const ft = parseFloat(document.getElementById('heightFt').value) || 5;
            const inch = parseFloat(document.getElementById('heightIn').value) || 5;
            document.getElementById('heightCm').value = Math.round((ft * 12 + inch) * 2.54);
        } else {
            mH.style.display = 'none';
            mPre.style.display = 'none';
            mCur.style.display = 'none';
            iH.style.display = 'flex';
            iPre.style.display = 'flex';
            iCur.style.display = 'flex';

            const kgPre = parseFloat(document.getElementById('preWeightKg').value) || 62;
            document.getElementById('preWeightLbs').value = (kgPre * 2.20462).toFixed(1);

            const kgCur = parseFloat(document.getElementById('curWeightKg').value) || 67.5;
            document.getElementById('curWeightLbs').value = (kgCur * 2.20462).toFixed(1);

            const cm = parseFloat(document.getElementById('heightCm').value) || 165;
            const totalInches = cm / 2.54;
            document.getElementById('heightFt').value = Math.floor(totalInches / 12);
            document.getElementById('heightIn').value = Math.round(totalInches % 12);
        }

        calcPregWeight();
    }

    function calcPregWeight() {
        const pregType = document.getElementById('pregType').value;
        const currentWeek = parseInt(document.getElementById('currentWeek').value) || 20;

        let heightM = 1.65;
        let preWeightKg = 62.0;
        let curWeightKg = 67.5;

        if (currentUnit === 'metric') {
            const cm = parseFloat(document.getElementById('heightCm').value) || 165;
            heightM = cm / 100;
            preWeightKg = parseFloat(document.getElementById('preWeightKg').value) || 62.0;
            curWeightKg = parseFloat(document.getElementById('curWeightKg').value) || 67.5;
        } else {
            const ft = parseFloat(document.getElementById('heightFt').value) || 5;
            const inch = parseFloat(document.getElementById('heightIn').value) || 5;
            heightM = ((ft * 12) + inch) * 0.0254;

            const preLbs = parseFloat(document.getElementById('preWeightLbs').value) || 136.7;
            preWeightKg = preLbs * 0.45359237;

            const curLbs = parseFloat(document.getElementById('curWeightLbs').value) || 148.8;
            curWeightKg = curLbs * 0.45359237;
        }

        if (heightM <= 0 || preWeightKg <= 0) return;

        // Pre-pregnancy BMI
        const bmi = preWeightKg / (heightM * heightM);
        const bmiRounded = bmi.toFixed(1);

        // Guidelines (kg total and weekly rates)
        let minTotalKg = 11.5;
        let maxTotalKg = 16.0;
        let minWeeklyKg = 0.36;
        let maxWeeklyKg = 0.45;
        let minTri1Kg = 0.5;
        let maxTri1Kg = 2.0;
        let categoryName = 'Normal Weight';

        if (pregType === 'single') {
            if (bmi < 18.5) {
                categoryName = 'Underweight (BMI < 18.5)';
                minTotalKg = 12.5; maxTotalKg = 18.0;
                minWeeklyKg = 0.45; maxWeeklyKg = 0.59;
                minTri1Kg = 0.5; maxTri1Kg = 2.0;
            } else if (bmi < 25.0) {
                categoryName = 'Normal Weight (BMI 18.5 – 24.9)';
                minTotalKg = 11.5; maxTotalKg = 16.0;
                minWeeklyKg = 0.36; maxWeeklyKg = 0.45;
                minTri1Kg = 0.5; maxTri1Kg = 2.0;
            } else if (bmi < 30.0) {
                categoryName = 'Overweight (BMI 25.0 – 29.9)';
                minTotalKg = 7.0; maxTotalKg = 11.5;
                minWeeklyKg = 0.23; maxWeeklyKg = 0.32;
                minTri1Kg = 0.5; maxTri1Kg = 2.0;
            } else {
                categoryName = 'Obese (BMI ≥ 30.0)';
                minTotalKg = 5.0; maxTotalKg = 9.0;
                minWeeklyKg = 0.18; maxWeeklyKg = 0.27;
                minTri1Kg = 0.2; maxTri1Kg = 1.5;
            }
        } else {
            // Twins
            categoryName = 'Twins / Multiples';
            if (bmi < 25.0) {
                minTotalKg = 16.8; maxTotalKg = 24.5;
                minWeeklyKg = 0.55; maxWeeklyKg = 0.75;
            } else if (bmi < 30.0) {
                minTotalKg = 14.1; maxTotalKg = 22.7;
                minWeeklyKg = 0.45; maxWeeklyKg = 0.68;
            } else {
                minTotalKg = 11.3; maxTotalKg = 19.1;
                minWeeklyKg = 0.38; maxWeeklyKg = 0.55;
            }
        }

        // Calculate Target Gain for Current Week
        let targetGainMinKg = 0;
        let targetGainMaxKg = 0;

        if (currentWeek <= 13) {
            targetGainMinKg = (minTri1Kg / 13) * currentWeek;
            targetGainMaxKg = (maxTri1Kg / 13) * currentWeek;
        } else {
            const weeksPastTri1 = currentWeek - 13;
            targetGainMinKg = minTri1Kg + (minWeeklyKg * weeksPastTri1);
            targetGainMaxKg = maxTri1Kg + (maxWeeklyKg * weeksPastTri1);
        }

        const actualGainKg = curWeightKg - preWeightKg;
        const actualGainLbs = actualGainKg * 2.20462;

        const targetMinCurWeightKg = preWeightKg + targetGainMinKg;
        const targetMaxCurWeightKg = preWeightKg + targetGainMaxKg;

        // Status
        let pillClass = 'statusPillOptimal';
        let pillText = 'On Track (Optimal Gain)';

        if (actualGainKg < targetGainMinKg - 0.5) {
            pillClass = 'statusPillLow';
            pillText = 'Below Recommended Target';
        } else if (actualGainKg > targetGainMaxKg + 0.5) {
            pillClass = 'statusPillHigh';
            pillText = 'Above Recommended Target';
        }

        // Format helpers
        const formatWeight = (kgVal) => {
            if (currentUnit === 'metric') return `${kgVal.toFixed(1)} kg`;
            return `${(kgVal * 2.20462).toFixed(1)} lbs`;
        };

        const formatGain = (kgVal) => {
            const sign = kgVal >= 0 ? '+' : '';
            if (currentUnit === 'metric') return `${sign}${kgVal.toFixed(1)} kg`;
            return `${sign}${(kgVal * 2.20462).toFixed(1)} lbs`;
        };

        // Update UI
        document.getElementById('heroWeekNum').textContent = currentWeek;
        document.getElementById('resTargetCurrentRange').textContent = `${formatWeight(targetMinCurWeightKg)} – ${formatWeight(targetMaxCurWeightKg)}`;
        document.getElementById('resActualGainedSub').textContent = `Actual Gained: ${formatGain(actualGainKg)} (Target gain: ${formatGain(targetGainMinKg)} to ${formatGain(targetGainMaxKg)})`;

        const pillContainer = document.getElementById('statusPillContainer');
        pillContainer.innerHTML = `<span class="statusPill ${pillClass}">${pillText}</span>`;
        document.getElementById('resBmiSummary').textContent = `Pre-pregnancy BMI: ${bmiRounded} (${categoryName.split('(')[0].trim()})`;

        // Stats
        document.getElementById('resTotalGainRange').textContent = `${formatGain(minTotalKg)} – ${formatGain(maxTotalKg)}`;
        document.getElementById('resTotalGainSub').textContent = currentUnit === 'metric' ? `${(minTotalKg*2.20462).toFixed(0)} – ${(maxTotalKg*2.20462).toFixed(0)} lbs total` : `${minTotalKg.toFixed(1)} – ${maxTotalKg.toFixed(1)} kg total`;
        document.getElementById('resPreBmi').textContent = `${bmiRounded} kg/m²`;
        document.getElementById('resBmiCategory').textContent = categoryName;

        const avgWeekly = (minWeeklyKg + maxWeeklyKg) / 2;
        document.getElementById('resWeeklyRate').textContent = currentUnit === 'metric' ? `~${avgWeekly.toFixed(2)} kg/wk` : `~${(avgWeekly * 2.20462).toFixed(2)} lbs/wk`;
        document.getElementById('resWeeklyRateSub').textContent = currentUnit === 'metric' ? `~${(avgWeekly*2.20462).toFixed(1)} lbs per week` : `~${avgWeekly.toFixed(2)} kg per week`;

        const fullTermMin = preWeightKg + minTotalKg;
        const fullTermMax = preWeightKg + maxTotalKg;
        document.getElementById('resFullTermWeight').textContent = `${formatWeight(fullTermMin)} – ${formatWeight(fullTermMax)}`;

        // Populate Progression Milestones Table
        const milestones = [
            { name: 'End of 1st Trimester (Week 13)', week: 13 },
            { name: 'Halfway Mark (Week 20)', week: 20 },
            { name: 'End of 2nd Trimester (Week 27)', week: 27 },
            { name: '3rd Trimester (Week 34)', week: 34 },
            { name: 'Full Term Delivery (Week 40)', week: 40 }
        ];

        let tableHtml = '';
        milestones.forEach(m => {
            let mGainMin = 0;
            let mGainMax = 0;
            if (m.week <= 13) {
                mGainMin = (minTri1Kg / 13) * m.week;
                mGainMax = (maxTri1Kg / 13) * m.week;
            } else {
                mGainMin = minTri1Kg + (minWeeklyKg * (m.week - 13));
                mGainMax = maxTri1Kg + (maxWeeklyKg * (m.week - 13));
            }
            const isCurrent = Math.abs(currentWeek - m.week) <= 3;
            const wMin = preWeightKg + mGainMin;
            const wMax = preWeightKg + mGainMax;

            tableHtml += `
                <tr ${isCurrent ? 'style="background: #f0fdf4; font-weight: 700;"' : ''}>
                    <td><strong>${m.name}</strong> ${isCurrent ? '<span style="background: #15803d; color: #fff; padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-left: 6px;">Near Current Week</span>' : ''}</td>
                    <td>${formatWeight(wMin)} – ${formatWeight(wMax)}</td>
                    <td><strong style="color: #059669;">${formatGain(mGainMin)} to ${formatGain(mGainMax)}</strong></td>
                    <td>${m.week <= 13 ? '~0.1 kg/wk' : `~${avgWeekly.toFixed(2)} kg/wk`}</td>
                </tr>
            `;
        });

        document.getElementById('progressionTableBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        calcPregWeight();
    
    const btnSubmit = document.getElementById('btnSubmitTool_c57738de');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcPregWeight();
        });
    }
    const btnReset = document.getElementById('btnResetTool_c57738de');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcPregWeight();
        });
    }
});
</script>
@endsection