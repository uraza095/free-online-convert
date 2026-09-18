@extends('layouts.app', ['title' => 'Water Intake Calculator - Daily Hydration & Fluid Needs', 'platforms' => $platforms])

@section('content')
<style>
    .waterCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .waterCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .waterCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(14, 165, 233, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .waterCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .waterCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .waterCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .waterTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .waterTabBtn {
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
    .waterTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Form Grids */
    .waterFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .waterField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .waterField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .waterInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .waterInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .waterHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resWaterBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .waterStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .waterStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .waterStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .waterStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .waterTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .waterTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .waterTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .waterTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .waterGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .waterGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="waterCalcWrap">
    <div class="waterCalcHeader">
        <div class="waterCalcBadge"><i class="fas fa-droplet"></i> Precision Daily Hydration &amp; Electrolyte Fluid Solver</div>
        <h1 class="waterCalcTitle">Water Intake Calculator</h1>
        <p class="waterCalcSub">Calculate your recommended daily water consumption adjusted for your body weight, workout intensity, and climate environment.</p>
    </div>

    <div class="waterCalcCard">
        <!-- Tabs -->
        <div class="waterTabs">
            <button type="button" class="waterTabBtn active" id="tabWaterMetric"><i class="fas fa-ruler"></i> Metric (kg, Liters, ml)</button>
            <button type="button" class="waterTabBtn" id="tabWaterImperial"><i class="fas fa-weight-scale"></i> US Customary (lbs, fl oz, Cups)</button>
        </div>

        <!-- Form Inputs -->
        <div class="waterFormGrid">
            <div class="waterField">
                <label for="wtGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="wtGender" class="waterInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="waterField">
                <label for="wtAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="wtAge" class="waterInput" value="28" min="5" max="120">
            </div>

            <div class="waterField" id="boxWtMetricWeight">
                <label for="wtWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Body Weight (kg):</label>
                <input type="number" id="wtWeightKg" class="waterInput" value="70" min="15" max="300" step="0.1">
            </div>

            <div class="waterField" id="boxWtImpWeight" style="display: none;">
                <label for="wtWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Body Weight (lbs):</label>
                <input type="number" id="wtWeightLbs" class="waterInput" value="154" min="30" max="660" step="0.1">
            </div>

            <div class="waterField">
                <label for="wtExercise"><i class="fas fa-person-running" style="color: #0284c7;"></i> Daily Exercise (Minutes):</label>
                <input type="number" id="wtExercise" class="waterInput" value="45" min="0" max="360" step="5">
            </div>

            <div class="waterField">
                <label for="wtClimate"><i class="fas fa-sun" style="color: #ea580c;"></i> Climate &amp; Weather:</label>
                <select id="wtClimate" class="waterInput">
                    <option value="normal" selected>Moderate / Temperate Climate</option>
                    <option value="hot">Hot &amp; Sunny Weather (+350ml / 12 oz)</option>
                    <option value="humid">Hot &amp; Humid / Tropical (+500ml / 17 oz)</option>
                    <option value="altitude">High Altitude / Cold &amp; Dry (+400ml / 14 oz)</option>
                </select>
            </div>

            <div class="waterField" id="boxWtPregnancy" style="display: none;">
                <label for="wtCondition"><i class="fas fa-person-breastfeeding" style="color: #c026d3;"></i> Pregnancy / Nursing:</label>
                <select id="wtCondition" class="waterInput">
                    <option value="none" selected>None</option>
                    <option value="pregnant">Pregnant (+300ml / 10 oz)</option>
                    <option value="lactating">Breastfeeding / Nursing (+700ml / 24 oz)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_569b6483" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Water Intake
            </button>
            <button type="button" id="btnResetTool_569b6483" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="waterHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Recommended Daily Water Intake</div>
            <div class="resWaterBig" id="resWaterBig">2.98 Liters (101 fl oz)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Equivalent to ~12.6 standard 8 oz cups or 6.0 standard 500ml water bottles</div>
        </div>

        <!-- Metrics Grid -->
        <div class="waterStatsGrid">
            <div class="waterStatBox">
                <div class="waterStatLbl">Standard 8 oz Glasses</div>
                <div class="waterStatVal" id="stGlasses" style="color: #0284c7;">12.6 Glasses</div>
            </div>
            <div class="waterStatBox">
                <div class="waterStatLbl">500ml Water Bottles</div>
                <div class="waterStatVal" id="stBottles" style="color: #059669;">6.0 Bottles</div>
            </div>
            <div class="waterStatBox">
                <div class="waterStatLbl">Exercise Fluid Surcharge</div>
                <div class="waterStatVal" id="stExerciseExtra" style="color: #ea580c;">+525 ml</div>
            </div>
            <div class="waterStatBox">
                <div class="waterStatLbl">Baseline Rest Need</div>
                <div class="waterStatVal" id="stBaseline" style="color: #4f46e5;">2.45 Liters</div>
            </div>
        </div>

        <!-- Daily Hydration Pacing Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-clock" style="color: #0284c7;"></i> Recommended Daily Hydration Pacing Schedule:</div>
        <div class="waterTableWrap">
            <table class="waterTable">
                <thead>
                    <tr>
                        <th>Time Window</th>
                        <th>Recommended Volume</th>
                        <th>Hydration Purpose</th>
                    </tr>
                </thead>
                <tbody id="waterScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="waterGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Clinical Hydration Guidelines</h4>
            <ul class="waterGuideList">
                <li><strong>Baseline Body Weight Rule:</strong> The clinical baseline requires approximately $35\text{ml}$ of water per kilogram of body weight ($\sim 0.5 - 0.67\ \text{fl oz per lb}$).</li>
                <li><strong>Workout Sweat Replenishment:</strong> Sports medicine guidelines recommend drinking an extra $350\text{ml} - 500\text{ml}$ of fluids for every 30 minutes of vigorous workout activity.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabWaterMetric = document.getElementById('tabWaterMetric');
    const tabWaterImperial = document.getElementById('tabWaterImperial');

    const boxWtMetricWeight = document.getElementById('boxWtMetricWeight');
    const boxWtImpWeight = document.getElementById('boxWtImpWeight');
    const boxWtPregnancy = document.getElementById('boxWtPregnancy');

    const wtGender = document.getElementById('wtGender');
    const wtAge = document.getElementById('wtAge');
    const wtWeightKg = document.getElementById('wtWeightKg');
    const wtWeightLbs = document.getElementById('wtWeightLbs');
    const wtExercise = document.getElementById('wtExercise');
    const wtClimate = document.getElementById('wtClimate');
    const wtCondition = document.getElementById('wtCondition');

    const resWaterBig = document.getElementById('resWaterBig');
    const resSummary = document.getElementById('resSummary');

    const stGlasses = document.getElementById('stGlasses');
    const stBottles = document.getElementById('stBottles');
    const stExerciseExtra = document.getElementById('stExerciseExtra');
    const stBaseline = document.getElementById('stBaseline');
    const waterScheduleBody = document.getElementById('waterScheduleBody');

    let unit = 'metric';

    function updateGenderUi() {
        const isFemale = wtGender.value === 'female';
        boxWtPregnancy.style.display = isFemale ? 'flex' : 'none';
        calculate();
    }

    wtGender.onchange = updateGenderUi;

    tabWaterMetric.onclick = () => {
        unit = 'metric';
        tabWaterMetric.classList.add('active');
        tabWaterImperial.classList.remove('active');
        boxWtMetricWeight.style.display = 'flex';
        boxWtImpWeight.style.display = 'none';
        calculate();
    };

    tabWaterImperial.onclick = () => {
        unit = 'imperial';
        tabWaterImperial.classList.add('active');
        tabWaterMetric.classList.remove('active');
        boxWtMetricWeight.style.display = 'none';
        boxWtImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let weightKg = 0;

        if (unit === 'metric') {
            weightKg = parseFloat(wtWeightKg.value) || 70;
        } else {
            weightKg = (parseFloat(wtWeightLbs.value) || 154) * 0.453592;
        }

        const exerciseMins = parseFloat(wtExercise.value) || 0;
        const climate = wtClimate.value;
        const condition = wtGender.value === 'female' ? wtCondition.value : 'none';

        // 1. Baseline: 35ml per kg
        const baselineMl = weightKg * 35;

        // 2. Exercise: ~11.67 ml per minute (350ml per 30 mins)
        const exerciseMl = exerciseMins * (350 / 30);

        // 3. Climate
        let climateMl = 0;
        if (climate === 'hot') climateMl = 350;
        else if (climate === 'humid') climateMl = 500;
        else if (climate === 'altitude') climateMl = 400;

        // 4. Pregnancy / Nursing
        let conditionMl = 0;
        if (condition === 'pregnant') conditionMl = 300;
        else if (condition === 'lactating') conditionMl = 700;

        const totalMl = Math.round(baselineMl + exerciseMl + climateMl + conditionMl);
        const totalLiters = (totalMl / 1000).toFixed(2);
        const totalOz = (totalMl * 0.033814).toFixed(1);
        const glasses = (totalMl / 236.588).toFixed(1);
        const bottles = (totalMl / 500).toFixed(1);

        if (unit === 'metric') {
            resWaterBig.textContent = `${totalLiters} Liters (${totalMl.toLocaleString()} ml)`;
            resSummary.textContent = `Equivalent to ~${glasses} standard 8 oz glasses or ${bottles} standard 500ml water bottles`;
            stBaseline.textContent = `${(baselineMl / 1000).toFixed(2)} Liters`;
            stExerciseExtra.textContent = `+${Math.round(exerciseMl)} ml`;
        } else {
            resWaterBig.textContent = `${totalOz} fl oz (${totalLiters} L)`;
            resSummary.textContent = `Equivalent to ~${glasses} standard 8 oz cups or ${(totalMl * 0.000264172).toFixed(2)} US gallons`;
            stBaseline.textContent = `${(baselineMl * 0.033814).toFixed(1)} fl oz`;
            stExerciseExtra.textContent = `+${(exerciseMl * 0.033814).toFixed(1)} fl oz`;
        }

        stGlasses.textContent = `${glasses} Glasses`;
        stBottles.textContent = `${bottles} Bottles`;

        const schedule = [
            { time: 'Upon Waking (7:00 AM)', pct: 0.20, purpose: 'Rehydrate organs after overnight sleep & boost metabolism' },
            { time: 'Morning Working Hours (9:00 AM – 12:00 PM)', pct: 0.25, purpose: 'Maintain cognitive focus and cellular hydration' },
            { time: 'Pre/Post Workout (1:00 PM – 4:00 PM)', pct: 0.30, purpose: 'Replenish electrolytes and sweat volume loss' },
            { time: 'Evening & Dinner (6:00 PM – 8:00 PM)', pct: 0.15, purpose: 'Assist digestive nutrient absorption' },
            { time: 'Pre-Bed (9:00 PM – 10:00 PM)', pct: 0.10, purpose: 'Light hydration without disrupting overnight sleep' }
        ];

        waterScheduleBody.innerHTML = '';
        schedule.forEach(s => {
            const partMl = Math.round(totalMl * s.pct);
            const volStr = unit === 'metric' ? `${partMl} ml (${(partMl / 1000).toFixed(2)} L)` : `${(partMl * 0.033814).toFixed(1)} fl oz (~${(partMl / 236.588).toFixed(1)} cups)`;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${s.time}</strong></td>
                <td style="font-weight: 800; color: #0284c7;">${volStr}</td>
                <td><span style="color: #475569;">${s.purpose}</span></td>
            `;
            waterScheduleBody.appendChild(tr);
        });
    }

    [wtGender, wtAge, wtWeightKg, wtWeightLbs, wtExercise, wtClimate, wtCondition].forEach(el => el.addEventListener('input', calculate));

    updateGenderUi();

    const btnSubmit = document.getElementById('btnSubmitTool_569b6483');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            updateGenderUi();
        });
    }
    const btnReset = document.getElementById('btnResetTool_569b6483');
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
