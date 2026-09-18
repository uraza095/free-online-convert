@extends('layouts.app', ['title' => 'Walking Calorie Calculator - Steps, Distance, Speed & Incline', 'platforms' => $platforms])

@section('content')
<style>
    .walkCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .walkCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .walkCalcBadge {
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
    .walkCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .walkCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .walkCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .walkTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .walkTabBtn {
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
    .walkTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .walkFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .walkField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .walkField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .walkInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .walkInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .walkHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resWalkBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .walkStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .walkStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .walkStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .walkStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .walkTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .walkTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .walkTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .walkTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .walkGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .walkGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="walkCalcWrap">
    <div class="walkCalcHeader">
        <div class="walkCalcBadge"><i class="fas fa-person-walking"></i> Metabolic Walking Energy &amp; Step Burn Solver</div>
        <h1 class="walkCalcTitle">Walking Calorie Calculator</h1>
        <p class="walkCalcSub">Calculate calories burned walking based on duration, distance, step count, walking pace, and treadmill incline grade.</p>
    </div>

    <div class="walkCalcCard">
        <!-- Tabs -->
        <div class="walkTabs">
            <button type="button" class="walkTabBtn active" id="tabWalkTime"><i class="fas fa-clock"></i> By Duration (Time)</button>
            <button type="button" class="walkTabBtn" id="tabWalkDist"><i class="fas fa-route"></i> By Distance</button>
            <button type="button" class="walkTabBtn" id="tabWalkSteps"><i class="fas fa-shoe-prints"></i> By Step Count</button>
        </div>

        <!-- Form Inputs -->
        <div class="walkFormGrid">
            <!-- Mode 1: Duration -->
            <div class="walkField" id="boxWkDuration">
                <label for="wkDuration"><i class="fas fa-stopwatch" style="color: #059669;"></i> Walking Time (Minutes):</label>
                <input type="number" id="wkDuration" class="walkInput" value="60" min="1" max="1440" step="5">
            </div>

            <!-- Mode 2: Distance -->
            <div class="walkField" id="boxWkDist" style="display: none;">
                <label><i class="fas fa-ruler" style="color: #059669;"></i> Distance:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="wkDistVal" class="walkInput" value="5" min="0.1" step="0.1" style="flex: 1;">
                    <select id="wkDistUnit" class="walkInput" style="width: 110px;">
                        <option value="km" selected>Kilometers</option>
                        <option value="miles">Miles</option>
                    </select>
                </div>
            </div>

            <!-- Mode 3: Steps -->
            <div class="walkField" id="boxWkSteps" style="display: none;">
                <label for="wkSteps"><i class="fas fa-shoe-prints" style="color: #059669;"></i> Total Steps Taken:</label>
                <input type="number" id="wkSteps" class="walkInput" value="10000" min="100" max="100000" step="500">
            </div>

            <!-- Body Weight -->
            <div class="walkField" id="boxWkWeight">
                <label><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Body Weight:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="wkWeightVal" class="walkInput" value="70" min="20" max="600" step="0.5" style="flex: 1;">
                    <select id="wkWeightUnit" class="walkInput" style="width: 100px;">
                        <option value="kg" selected>kg</option>
                        <option value="lbs">lbs</option>
                    </select>
                </div>
            </div>

            <!-- Walking Pace / MET Intensity -->
            <div class="walkField">
                <label for="wkPace"><i class="fas fa-gauge-high" style="color: #ea580c;"></i> Walking Speed &amp; Pace:</label>
                <select id="wkPace" class="walkInput">
                    <option value="2.8">Casual / Slow Walk (2.0 mph / 3.2 km/h &bull; MET 2.8)</option>
                    <option value="3.5" selected>Moderate Walking (3.0 mph / 4.8 km/h &bull; MET 3.5)</option>
                    <option value="4.3">Brisk Walk (3.5 mph / 5.6 km/h &bull; MET 4.3)</option>
                    <option value="5.0">Very Brisk / Power Walk (4.0 mph / 6.4 km/h &bull; MET 5.0)</option>
                    <option value="6.5">Race Walking / Fast (4.5+ mph / 7.2+ km/h &bull; MET 6.5)</option>
                </select>
            </div>

            <!-- Incline Grade % -->
            <div class="walkField">
                <label for="wkIncline"><i class="fas fa-mountain" style="color: #4f46e5;"></i> Incline Grade (%):</label>
                <select id="wkIncline" class="walkInput">
                    <option value="0" selected>Flat Ground (0% Incline)</option>
                    <option value="2">Slight Incline (2% &bull; +15% Cal)</option>
                    <option value="5">Moderate Hill (5% &bull; +35% Cal)</option>
                    <option value="10">Steep Hill / Treadmill (10% &bull; +70% Cal)</option>
                    <option value="15">Extreme Mountain / 12-3-30 (12-15% &bull; +100% Cal)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_73e424aa" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Walking Calorie
            </button>
            <button type="button" id="btnResetTool_73e424aa" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="walkHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Energy Expended</div>
            <div class="resWalkBig" id="resWalkBig">257 kcal</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Distance: 4.80 km (2.98 mi) &bull; Equivalent to ~6,400 steps</div>
        </div>

        <!-- Metrics Grid -->
        <div class="walkStatsGrid">
            <div class="walkStatBox">
                <div class="walkStatLbl">Calories per Kilometer</div>
                <div class="walkStatVal" id="stCalKm" style="color: #059669;">53.5 kcal / km</div>
            </div>
            <div class="walkStatBox">
                <div class="walkStatLbl">Calories per Mile</div>
                <div class="walkStatVal" id="stCalMi" style="color: #0284c7;">86.1 kcal / mi</div>
            </div>
            <div class="walkStatBox">
                <div class="walkStatLbl">Estimated Steps</div>
                <div class="walkStatVal" id="stSteps" style="color: #ea580c;">~6,400 steps</div>
            </div>
            <div class="walkStatBox">
                <div class="walkStatLbl">Food Equivalence</div>
                <div class="walkStatVal" id="stFood" style="color: #4f46e5;">~2.5 Bananas</div>
            </div>
        </div>

        <!-- Comparison Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> Walking Speed &amp; Incline Caloric Comparison (1 Hour Walk):</div>
        <div class="walkTableWrap">
            <table class="walkTable">
                <thead>
                    <tr>
                        <th>Walking Pace / Activity</th>
                        <th>Speed</th>
                        <th>MET Rating</th>
                        <th>Flat (0% Incline)</th>
                        <th>Steep Hill (10% Incline)</th>
                    </tr>
                </thead>
                <tbody id="walkTableBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="walkGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> The Metabolic Science of Walking (MET Formula)</h4>
            <ul class="walkGuideList">
                <li><strong>MET Energy Formula:</strong> $\text{Calories} = \text{Time (hours)} \times \text{MET} \times \text{Weight (kg)}$.</li>
                <li><strong>Incline Multiplier:</strong> Walking on an incline recruits hamstrings, calves, and glutes, boosting oxygen consumption ($\text{VO}_2$) by up to $+60 - 100\%$ compared to flat ground.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabWalkTime = document.getElementById('tabWalkTime');
    const tabWalkDist = document.getElementById('tabWalkDist');
    const tabWalkSteps = document.getElementById('tabWalkSteps');

    const boxWkDuration = document.getElementById('boxWkDuration');
    const boxWkDist = document.getElementById('boxWkDist');
    const boxWkSteps = document.getElementById('boxWkSteps');

    const wkDuration = document.getElementById('wkDuration');
    const wkDistVal = document.getElementById('wkDistVal');
    const wkDistUnit = document.getElementById('wkDistUnit');
    const wkSteps = document.getElementById('wkSteps');

    const wkWeightVal = document.getElementById('wkWeightVal');
    const wkWeightUnit = document.getElementById('wkWeightUnit');
    const wkPace = document.getElementById('wkPace');
    const wkIncline = document.getElementById('wkIncline');

    const resWalkBig = document.getElementById('resWalkBig');
    const resSummary = document.getElementById('resSummary');

    const stCalKm = document.getElementById('stCalKm');
    const stCalMi = document.getElementById('stCalMi');
    const stSteps = document.getElementById('stSteps');
    const stFood = document.getElementById('stFood');
    const walkTableBody = document.getElementById('walkTableBody');

    let mode = 'time'; // 'time', 'dist', 'steps'

    tabWalkTime.onclick = () => {
        mode = 'time';
        tabWalkTime.classList.add('active');
        tabWalkDist.classList.remove('active');
        tabWalkSteps.classList.remove('active');
        boxWkDuration.style.display = 'flex';
        boxWkDist.style.display = 'none';
        boxWkSteps.style.display = 'none';
        calculate();
    };

    tabWalkDist.onclick = () => {
        mode = 'dist';
        tabWalkDist.classList.add('active');
        tabWalkTime.classList.remove('active');
        tabWalkSteps.classList.remove('active');
        boxWkDuration.style.display = 'none';
        boxWkDist.style.display = 'flex';
        boxWkSteps.style.display = 'none';
        calculate();
    };

    tabWalkSteps.onclick = () => {
        mode = 'steps';
        tabWalkSteps.classList.add('active');
        tabWalkTime.classList.remove('active');
        tabWalkDist.classList.remove('active');
        boxWkDuration.style.display = 'none';
        boxWkDist.style.display = 'none';
        boxWkSteps.style.display = 'flex';
        calculate();
    };

    const speeds = {
        '2.8': { kmh: 3.2, mph: 2.0 },
        '3.5': { kmh: 4.8, mph: 3.0 },
        '4.3': { kmh: 5.6, mph: 3.5 },
        '5.0': { kmh: 6.4, mph: 4.0 },
        '6.5': { kmh: 7.2, mph: 4.5 }
    };

    function calculate() {
        const wVal = parseFloat(wkWeightVal.value) || 70;
        const weightKg = wkWeightUnit.value === 'lbs' ? wVal * 0.453592 : wVal;

        const metBase = parseFloat(wkPace.value) || 3.5;
        const incPct = parseFloat(wkIncline.value) || 0;
        const incMultiplier = 1 + (incPct * 0.07); // ~7% extra calories per 1% incline
        const effectiveMet = metBase * incMultiplier;

        const spd = speeds[wkPace.value] || speeds['3.5'];

        let durationHours = 0;
        let distanceKm = 0;
        let stepCount = 0;

        // Average stride ~ 0.75 meters (1333 steps per km)
        const stepsPerKm = 1333;

        if (mode === 'time') {
            const mins = parseFloat(wkDuration.value) || 60;
            durationHours = mins / 60;
            distanceKm = spd.kmh * durationHours;
            stepCount = Math.round(distanceKm * stepsPerKm);
        } else if (mode === 'dist') {
            const dVal = parseFloat(wkDistVal.value) || 5;
            distanceKm = wkDistUnit.value === 'miles' ? dVal * 1.60934 : dVal;
            durationHours = distanceKm / spd.kmh;
            stepCount = Math.round(distanceKm * stepsPerKm);
        } else if (mode === 'steps') {
            stepCount = parseFloat(wkSteps.value) || 10000;
            distanceKm = stepCount / stepsPerKm;
            durationHours = distanceKm / spd.kmh;
        }

        const totalCalories = Math.round(durationHours * effectiveMet * weightKg);
        const distanceMiles = distanceKm * 0.621371;

        const calPerKm = distanceKm > 0 ? (totalCalories / distanceKm).toFixed(1) : '0';
        const calPerMi = distanceMiles > 0 ? (totalCalories / distanceMiles).toFixed(1) : '0';

        const bananas = (totalCalories / 105).toFixed(1);

        resWalkBig.textContent = `${totalCalories.toLocaleString()} kcal`;
        resSummary.textContent = `Distance: ${distanceKm.toFixed(2)} km (${distanceMiles.toFixed(2)} mi) \u2022 Estimated Steps: ~${stepCount.toLocaleString()}`;

        stCalKm.textContent = `${calPerKm} kcal / km`;
        stCalMi.textContent = `${calPerMi} kcal / mi`;
        stSteps.textContent = `~${stepCount.toLocaleString()} steps`;
        stFood.textContent = `~${bananas} Bananas (~${(totalCalories / 285).toFixed(1)} Pizza Slices)`;

        // Table
        const tableRows = [
            { name: 'Casual Stroll', spd: '3.2 km/h (2.0 mph)', met: 2.8 },
            { name: 'Moderate Walk', spd: '4.8 km/h (3.0 mph)', met: 3.5 },
            { name: 'Brisk Walk', spd: '5.6 km/h (3.5 mph)', met: 4.3 },
            { name: 'Power Walking', spd: '6.4 km/h (4.0 mph)', met: 5.0 },
            { name: 'Race Walking / Fast', spd: '7.2 km/h (4.5 mph)', met: 6.5 }
        ];

        walkTableBody.innerHTML = '';
        tableRows.forEach(r => {
            const calFlat = Math.round(1 * r.met * weightKg);
            const calHill = Math.round(1 * (r.met * (1 + (10 * 0.07))) * weightKg);

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${r.name}</strong></td>
                <td><span style="color: #64748b;">${r.spd}</span></td>
                <td><strong>${r.met} MET</strong></td>
                <td><strong style="color: #059669;">${calFlat} kcal/hr</strong></td>
                <td><strong style="color: #ea580c;">${calHill} kcal/hr</strong></td>
            `;
            walkTableBody.appendChild(tr);
        });
    }

    [wkDuration, wkDistVal, wkDistUnit, wkSteps, wkWeightVal, wkWeightUnit, wkPace, wkIncline].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_73e424aa');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_73e424aa');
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
