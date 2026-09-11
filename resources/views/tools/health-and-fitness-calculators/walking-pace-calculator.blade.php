@extends('layouts.app', ['title' => 'Walking Pace Calculator - Calculate Pace, Speed, Steps & Walking Time', 'platforms' => $platforms])

@section('content')
<style>
    .walkPaceWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .walkPaceHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .walkPaceBadge {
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
    .walkPaceTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .walkPaceSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .walkPaceCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Primary Mode Tabs */
    .walkPaceTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .walkPaceTabBtn {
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
    .walkPaceTabBtn.active {
        background: #dcfce7;
        color: #15803d;
    }

    /* Sub Tabs (Unit) */
    .unitToggleRow {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 16px;
        gap: 8px;
    }
    .unitBtn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .unitBtn.active {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    /* Form Grids */
    .walkPaceFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .walkPaceField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .walkPaceField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .walkPaceInput, .walkPaceSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .walkPaceInput:focus, .walkPaceSelect:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Presets row */
    .presetChips {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }
    .presetChip {
        background: #e2e8f0;
        border: none;
        border-radius: 6px;
        padding: 4px 10px;
        font-size: 11.5px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s;
    }
    .presetChip:hover {
        background: #cbd5e1;
    }

    /* Hero Banner */
    .walkPaceHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPaceBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .walkPaceStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .walkPaceStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .walkPaceStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .walkPaceStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Split Table */
    .walkPaceTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .walkPaceTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .walkPaceTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .walkPaceTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .walkPaceProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .walkPaceProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .walkPaceProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .walkPaceProse p {
        margin-bottom: 14px;
    }
    .walkPaceProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .walkPaceProse li {
        margin-bottom: 6px;
    }
</style>

<div class="walkPaceWrap">
    <div class="walkPaceHeader">
        <div class="walkPaceBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M13 4v6m0 0l3 3m-3-3l-3 3M4 18h16"/></svg>
            Biomechanical Cadence & Walking Speed
        </div>
        <h1 class="walkPaceTitle">Walking Pace Calculator</h1>
        <p class="walkPaceSub">Calculate your walking pace, speed, step cadence, and estimated finish times for daily walks, 10,000 steps, half marathons, and fitness walking.</p>
    </div>

    <div class="walkPaceCard">
        <!-- Mode Tabs -->
        <div class="walkPaceTabs">
            <button type="button" class="walkPaceTabBtn active" id="tabModePace" onclick="setCalcMode('pace')">Calculate Pace</button>
            <button type="button" class="walkPaceTabBtn" id="tabModeTime" onclick="setCalcMode('time')">Calculate Walking Time</button>
            <button type="button" class="walkPaceTabBtn" id="tabModeDist" onclick="setCalcMode('distance')">Calculate Distance</button>
        </div>

        <div class="unitToggleRow">
            <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-top: 4px;">Units:</span>
            <button type="button" class="unitBtn active" id="btnUnitMetric" onclick="setUnitSystem('metric')">Kilometers (km / min/km)</button>
            <button type="button" class="unitBtn" id="btnUnitImperial" onclick="setUnitSystem('imperial')">Miles (mi / min/mi)</button>
        </div>

        <!-- Input Form -->
        <div class="walkPaceFormGrid">
            <!-- Distance Field -->
            <div class="walkPaceField" id="fieldDistance">
                <label for="inputDist">Walking Distance (<span class="unitDistLbl">km</span>)</label>
                <input type="number" id="inputDist" class="walkPaceInput" value="5.0" min="0.1" max="200" step="0.1" oninput="calcPace()">
                
                <div class="presetChips">
                    <button type="button" class="presetChip" onclick="setDistPreset(1.0)">1 <span class="unitDistLbl">km</span></button>
                    <button type="button" class="presetChip" onclick="setDistPreset(3.0)">3 <span class="unitDistLbl">km</span></button>
                    <button type="button" class="presetChip" onclick="setDistPreset(5.0)">5K Walk</button>
                    <button type="button" class="presetChip" onclick="setDistPreset(10.0)">10K Walk</button>
                    <button type="button" class="presetChip" onclick="setDistPreset(21.0975)">Half Marathon</button>
                    <button type="button" class="presetChip" onclick="setStepPreset(10000)">10,000 Steps</button>
                </div>
            </div>

            <!-- Time Fields (Hours / Minutes / Seconds) -->
            <div class="walkPaceField" id="fieldTime" style="grid-column: span 2;">
                <label>Walking Duration (Hours : Minutes : Seconds)</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="timeH" class="walkPaceInput" value="0" min="0" max="99" placeholder="hh" style="width: 33%;" oninput="calcPace()">
                    <input type="number" id="timeM" class="walkPaceInput" value="50" min="0" max="59" placeholder="mm" style="width: 33%;" oninput="calcPace()">
                    <input type="number" id="timeS" class="walkPaceInput" value="0" min="0" max="59" placeholder="ss" style="width: 33%;" oninput="calcPace()">
                </div>
            </div>

            <!-- Pace Inputs (Visible when calculating Time or Distance) -->
            <div class="walkPaceField" id="fieldPace" style="display: none; grid-column: span 2;">
                <label>Target Walking Pace (<span class="unitPaceLbl">min/km</span>)</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="paceM" class="walkPaceInput" value="10" min="3" max="45" placeholder="min" style="width: 50%;" oninput="calcPace()">
                    <input type="number" id="paceS" class="walkPaceInput" value="0" min="0" max="59" placeholder="sec" style="width: 50%;" oninput="calcPace()">
                </div>
                <div class="presetChips">
                    <button type="button" class="presetChip" onclick="setPacePreset('stroll')">Casual Stroll (2.5 mph)</button>
                    <button type="button" class="presetChip" onclick="setPacePreset('moderate')">Moderate (3.0 mph)</button>
                    <button type="button" class="presetChip" onclick="setPacePreset('brisk')">Brisk Walk (3.8 mph)</button>
                    <button type="button" class="presetChip" onclick="setPacePreset('power')">Power Walk (4.5 mph)</button>
                </div>
            </div>

            <!-- Optional: User Body Weight & Height for Cadence & Calories -->
            <div class="walkPaceField">
                <label for="inputWeight">Body Weight (<span class="unitWeightLbl">kg</span>)</label>
                <input type="number" id="inputWeight" class="walkPaceInput" value="70" min="30" max="300" oninput="calcPace()">
            </div>

            <div class="walkPaceField">
                <label for="inputHeight">Height (<span class="unitHeightLbl">cm</span>)</label>
                <input type="number" id="inputHeight" class="walkPaceInput" value="175" min="100" max="230" oninput="calcPace()">
            </div>
        </div>

        <!-- Result Overview -->
        <div class="walkPaceHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;" id="heroResultTitle">Calculated Walking Pace</span>
                    <div class="resPaceBig" id="resPrimaryValue">10:00 min/km</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resSecondaryPace">16:05 min/mile &bull; Speed: 6.0 km/h (3.73 mph)</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Walking Intensity</div>
                    <div style="font-size: 24px; font-weight: 800; color: #34d399;" id="resPaceCategory">Brisk Fitness Walk</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resCadenceBadge">~126 Steps / Minute</div>
                </div>
            </div>
        </div>

        <!-- Biomechanical Metrics Grid -->
        <div class="walkPaceStatsGrid">
            <div class="walkPaceStatBox">
                <div class="walkPaceStatLbl">Total Estimated Steps</div>
                <div class="walkPaceStatVal" style="color: #059669;" id="resTotalSteps">6,849 steps</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resStrideLength">Stride: 0.73 m (2.4 ft)</div>
            </div>
            <div class="walkPaceStatBox">
                <div class="walkPaceStatLbl">Walking Speed</div>
                <div class="walkPaceStatVal" style="color: #0284c7;" id="resSpeed">6.00 km/h</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resSpeedSecondary">3.73 mph</div>
            </div>
            <div class="walkPaceStatBox">
                <div class="walkPaceStatLbl">Est. Calories Burned</div>
                <div class="walkPaceStatVal" style="color: #f59e0b;" id="resCalories">248 kcal</div>
                <div style="font-size: 11.5px; color: #64748b;">~4.5 MET energy expenditure</div>
            </div>
            <div class="walkPaceStatBox">
                <div class="walkPaceStatLbl">Time for 10,000 Steps</div>
                <div class="walkPaceStatVal" style="color: #6366f1;" id="resTenKTime">1h 19m</div>
                <div style="font-size: 11.5px; color: #64748b;">At current walking pace</div>
            </div>
        </div>

        <!-- Split / Interval Benchmark Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Walking Event & Distance Projections</h3>
        <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Estimated walking times for standard milestones at your current pace:</p>
        
        <div style="overflow-x: auto;">
            <table class="walkPaceTable">
                <thead>
                    <tr>
                        <th>Distance / Milestone</th>
                        <th>Est. Steps</th>
                        <th>Estimated Time</th>
                        <th>Calories Burned</th>
                    </tr>
                </thead>
                <tbody id="splitsTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="walkPaceCard walkPaceProse">
        <h2>The Science of Walking Pace, Stride Length, and Health Longevity</h2>
        <p>Walking is the foundation of human physical activity and daily energy expenditure (NEAT). Tracking your walking pace and cadence provides crucial insights into cardiovascular efficiency, metabolic health, and biological aging.</p>

        <h3>1. Standard Walking Pace Categories</h3>
        <ul>
            <li><strong>Casual Stroll (&lt; 2.5 mph / &lt; 4.0 km/h | &gt; 24 min/mile):</strong> Low-intensity movement, window shopping, or casual dog walking. (~60–80 steps/min).</li>
            <li><strong>Moderate Everyday Walking (2.5 – 3.2 mph / 4.0 – 5.1 km/h | 19–24 min/mile):</strong> Typical commuter pace for running errands or commuting. (~90–105 steps/min).</li>
            <li><strong>Brisk Fitness Walking (3.5 – 4.2 mph / 5.6 – 6.8 km/h | 14–17 min/mile):</strong> The clinical threshold recommended by the American Heart Association (AHA) for aerobic health ($\ge 100\text{ steps/min}$). Noticeable increase in breathing while maintaining conversation.</li>
            <li><strong>Power Walking / Speed Walking (4.5 – 5.2 mph / 7.2 – 8.4 km/h | 11.5–13.5 min/mile):</strong> Vigorous arm swing, engaged core, and high cadence ($\ge 135\text{ steps/min}$). Competes with light jogging in caloric burn with substantially less joint impact.</li>
        </ul>

        <h3>2. Biomechanical Stride Length Estimation</h3>
        <p>Your walking stride length (distance from the heel strike of one foot to the heel strike of the opposite foot) is closely linked to your anatomical leg length and total height:</p>
        <div style="background: #f1f5f9; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 14px; margin-bottom: 16px;">
            Average Walking Step Length &approx; Total Height &times; 0.415
        </div>
        <p>For example, an individual who is 175 cm (5 ft 9 in) tall has an average walking step length of approximately <strong>0.73 meters (28.6 inches)</strong>, meaning it takes roughly <strong>1,370 steps to complete 1 kilometer</strong> (or ~2,200 steps to complete 1 mile).</p>

        <h3>3. Walking Cadence as a Vital Sign</h3>
        <p>Epidemiological studies published in the <em>British Journal of Sports Medicine</em> confirm that maintaining a cadence of at least <strong>100 to 120 steps per minute</strong> delivers optimal heart rate elevation, reduces systemic inflammation, and significantly decreases all-cause mortality risk compared to slow-cadence walking.</p>
    </div>
</div>

<script>
    let currentMode = 'pace'; // 'pace', 'time', 'distance'
    let currentUnit = 'metric'; // 'metric', 'imperial'

    function setCalcMode(mode) {
        currentMode = mode;
        document.getElementById('tabModePace').classList.toggle('active', mode === 'pace');
        document.getElementById('tabModeTime').classList.toggle('active', mode === 'time');
        document.getElementById('tabModeDist').classList.toggle('active', mode === 'distance');

        const fieldDist = document.getElementById('fieldDistance');
        const fieldTime = document.getElementById('fieldTime');
        const fieldPace = document.getElementById('fieldPace');

        if (mode === 'pace') {
            fieldDist.style.display = 'flex';
            fieldTime.style.display = 'flex';
            fieldPace.style.display = 'none';
            document.getElementById('heroResultTitle').textContent = 'Calculated Walking Pace';
        } else if (mode === 'time') {
            fieldDist.style.display = 'flex';
            fieldTime.style.display = 'none';
            fieldPace.style.display = 'flex';
            document.getElementById('heroResultTitle').textContent = 'Calculated Walking Time';
        } else if (mode === 'distance') {
            fieldDist.style.display = 'none';
            fieldTime.style.display = 'flex';
            fieldPace.style.display = 'flex';
            document.getElementById('heroResultTitle').textContent = 'Calculated Walking Distance';
        }

        calcPace();
    }

    function setUnitSystem(unit) {
        if (currentUnit === unit) return;
        currentUnit = unit;

        document.getElementById('btnUnitMetric').classList.toggle('active', unit === 'metric');
        document.getElementById('btnUnitImperial').classList.toggle('active', unit === 'imperial');

        document.querySelectorAll('.unitDistLbl').forEach(el => el.textContent = unit === 'metric' ? 'km' : 'mi');
        document.querySelectorAll('.unitPaceLbl').forEach(el => el.textContent = unit === 'metric' ? 'min/km' : 'min/mi');
        document.querySelectorAll('.unitWeightLbl').forEach(el => el.textContent = unit === 'metric' ? 'kg' : 'lbs');
        document.querySelectorAll('.unitHeightLbl').forEach(el => el.textContent = unit === 'metric' ? 'cm' : 'in');

        // Convert distance input
        let d = parseFloat(document.getElementById('inputDist').value) || 5;
        if (unit === 'imperial') {
            document.getElementById('inputDist').value = (d * 0.621371).toFixed(2);
            let w = parseFloat(document.getElementById('inputWeight').value) || 70;
            document.getElementById('inputWeight').value = Math.round(w * 2.20462);
            let h = parseFloat(document.getElementById('inputHeight').value) || 175;
            document.getElementById('inputHeight').value = Math.round(h / 2.54);
        } else {
            document.getElementById('inputDist').value = (d / 0.621371).toFixed(2);
            let w = parseFloat(document.getElementById('inputWeight').value) || 154;
            document.getElementById('inputWeight').value = Math.round(w / 2.20462);
            let h = parseFloat(document.getElementById('inputHeight').value) || 69;
            document.getElementById('inputHeight').value = Math.round(h * 2.54);
        }

        calcPace();
    }

    function setDistPreset(distKm) {
        if (currentUnit === 'metric') {
            document.getElementById('inputDist').value = distKm.toFixed(1);
        } else {
            document.getElementById('inputDist').value = (distKm * 0.621371).toFixed(2);
        }
        calcPace();
    }

    function setStepPreset(steps) {
        let heightCm = 175;
        if (currentUnit === 'metric') {
            heightCm = parseFloat(document.getElementById('inputHeight').value) || 175;
        } else {
            const hIn = parseFloat(document.getElementById('inputHeight').value) || 69;
            heightCm = hIn * 2.54;
        }
        const stepLengthM = (heightCm * 0.415) / 100;
        const totalKm = (steps * stepLengthM) / 1000;

        if (currentUnit === 'metric') {
            document.getElementById('inputDist').value = totalKm.toFixed(2);
        } else {
            document.getElementById('inputDist').value = (totalKm * 0.621371).toFixed(2);
        }
        calcPace();
    }

    function setPacePreset(type) {
        // mph speeds
        const speeds = {
            stroll: 2.5,
            moderate: 3.0,
            brisk: 3.8,
            power: 4.5
        };
        const mph = speeds[type] || 3.5;
        let paceSec = 0;

        if (currentUnit === 'imperial') {
            paceSec = Math.round((3600 / mph));
        } else {
            const kmh = mph * 1.60934;
            paceSec = Math.round((3600 / kmh));
        }

        document.getElementById('paceM').value = Math.floor(paceSec / 60);
        document.getElementById('paceS').value = paceSec % 60;
        calcPace();
    }

    function calcPace() {
        let heightCm = 175;
        let weightKg = 70;

        if (currentUnit === 'metric') {
            heightCm = parseFloat(document.getElementById('inputHeight').value) || 175;
            weightKg = parseFloat(document.getElementById('inputWeight').value) || 70;
        } else {
            const hIn = parseFloat(document.getElementById('inputHeight').value) || 69;
            heightCm = hIn * 2.54;
            const wLbs = parseFloat(document.getElementById('inputWeight').value) || 154;
            weightKg = wLbs * 0.45359237;
        }

        const stepLengthM = (heightCm * 0.415) / 100; // Average step length

        let distKm = 5.0;
        let totalSec = 3000;
        let paceSecPerKm = 600;

        if (currentMode === 'pace') {
            let distInput = parseFloat(document.getElementById('inputDist').value) || 5;
            distKm = currentUnit === 'metric' ? distInput : distInput * 1.60934;

            const h = parseFloat(document.getElementById('timeH').value) || 0;
            const m = parseFloat(document.getElementById('timeM').value) || 0;
            const s = parseFloat(document.getElementById('timeS').value) || 0;
            totalSec = (h * 3600) + (m * 60) + s;

            if (distKm <= 0 || totalSec <= 0) return;

            paceSecPerKm = totalSec / distKm;
        } else if (currentMode === 'time') {
            let distInput = parseFloat(document.getElementById('inputDist').value) || 5;
            distKm = currentUnit === 'metric' ? distInput : distInput * 1.60934;

            const pM = parseFloat(document.getElementById('paceM').value) || 10;
            const pS = parseFloat(document.getElementById('paceS').value) || 0;
            const inputPaceSec = (pM * 60) + pS;

            if (currentUnit === 'metric') {
                paceSecPerKm = inputPaceSec;
            } else {
                paceSecPerKm = inputPaceSec / 1.60934;
            }
            totalSec = Math.round(distKm * paceSecPerKm);

            // update time input fields
            document.getElementById('timeH').value = Math.floor(totalSec / 3600);
            document.getElementById('timeM').value = Math.floor((totalSec % 3600) / 60);
            document.getElementById('timeS').value = totalSec % 60;
        } else if (currentMode === 'distance') {
            const h = parseFloat(document.getElementById('timeH').value) || 0;
            const m = parseFloat(document.getElementById('timeM').value) || 0;
            const s = parseFloat(document.getElementById('timeS').value) || 0;
            totalSec = (h * 3600) + (m * 60) + s;

            const pM = parseFloat(document.getElementById('paceM').value) || 10;
            const pS = parseFloat(document.getElementById('paceS').value) || 0;
            const inputPaceSec = (pM * 60) + pS;

            if (currentUnit === 'metric') {
                paceSecPerKm = inputPaceSec;
            } else {
                paceSecPerKm = inputPaceSec / 1.60934;
            }

            if (paceSecPerKm <= 0) return;
            distKm = totalSec / paceSecPerKm;

            // update distance field
            if (currentUnit === 'metric') {
                document.getElementById('inputDist').value = distKm.toFixed(2);
            } else {
                document.getElementById('inputDist').value = (distKm * 0.621371).toFixed(2);
            }
        }

        // Calculations
        const speedKmh = 3600 / paceSecPerKm;
        const speedMph = speedKmh * 0.621371;
        const paceSecPerMile = paceSecPerKm * 1.60934;

        // Formatted pace strings
        const pKmMin = Math.floor(paceSecPerKm / 60);
        const pKmSec = Math.round(paceSecPerKm % 60);
        const paceKmStr = `${pKmMin}:${pKmSec < 10 ? '0' : ''}${pKmSec} min/km`;

        const pMiMin = Math.floor(paceSecPerMile / 60);
        const pMiSec = Math.round(paceSecPerMile % 60);
        const paceMiStr = `${pMiMin}:${pMiSec < 10 ? '0' : ''}${pMiSec} min/mile`;

        // Total Steps & Cadence
        const totalMeters = distKm * 1000;
        const totalSteps = Math.round(totalMeters / stepLengthM);
        const cadenceSpm = Math.round((totalSteps / totalSec) * 60);

        // MET Estimation based on walking speed (Compendium of Physical Activities)
        let met = 3.5;
        let paceCategory = 'Moderate Walking';
        if (speedMph < 2.0) { met = 2.0; paceCategory = 'Casual Stroll'; }
        else if (speedMph < 2.8) { met = 2.8; paceCategory = 'Easy Stroll'; }
        else if (speedMph < 3.4) { met = 3.3; paceCategory = 'Moderate Walking'; }
        else if (speedMph < 4.2) { met = 4.3; paceCategory = 'Brisk Fitness Walk'; }
        else if (speedMph < 5.0) { met = 6.0; paceCategory = 'Power Walking'; }
        else { met = 8.0; paceCategory = 'Fast Race Walking'; }

        // Calories burned = Duration(min) * (MET * 3.5 * weightKg / 200)
        const durationMin = totalSec / 60;
        const calories = Math.round(durationMin * (met * 3.5 * weightKg / 200));

        // Time to 10k steps at this pace
        const sec10k = Math.round((10000 / cadenceSpm) * 60);
        const h10k = Math.floor(sec10k / 3600);
        const m10k = Math.floor((sec10k % 3600) / 60);
        const time10kStr = h10k > 0 ? `${h10k}h ${m10k}m` : `${m10k} min`;

        // Format Total Time
        const totH = Math.floor(totalSec / 3600);
        const totM = Math.floor((totalSec % 3600) / 60);
        const totS = totalSec % 60;
        const timeStr = `${totH > 0 ? totH + 'h ' : ''}${totM}m ${totS < 10 ? '0' : ''}${totS}s`;

        // Update Hero Banner
        if (currentMode === 'pace') {
            document.getElementById('resPrimaryValue').textContent = currentUnit === 'metric' ? paceKmStr : paceMiStr;
            document.getElementById('resSecondaryPace').textContent = `${currentUnit === 'metric' ? paceMiStr : paceKmStr} • Speed: ${speedKmh.toFixed(2)} km/h (${speedMph.toFixed(2)} mph)`;
        } else if (currentMode === 'time') {
            document.getElementById('resPrimaryValue').textContent = timeStr;
            document.getElementById('resSecondaryPace').textContent = `Pace: ${currentUnit === 'metric' ? paceKmStr : paceMiStr} • Speed: ${speedKmh.toFixed(2)} km/h (${speedMph.toFixed(2)} mph)`;
        } else if (currentMode === 'distance') {
            const dVal = currentUnit === 'metric' ? `${distKm.toFixed(2)} km` : `${(distKm * 0.621371).toFixed(2)} miles`;
            document.getElementById('resPrimaryValue').textContent = dVal;
            document.getElementById('resSecondaryPace').textContent = `Time: ${timeStr} • Pace: ${currentUnit === 'metric' ? paceKmStr : paceMiStr}`;
        }

        document.getElementById('resPaceCategory').textContent = paceCategory;
        document.getElementById('resCadenceBadge').textContent = `~${cadenceSpm} Steps / Min`;

        // Update Stat Cards
        document.getElementById('resTotalSteps').textContent = `${totalSteps.toLocaleString()} steps`;
        document.getElementById('resStrideLength').textContent = `Stride: ${stepLengthM.toFixed(2)} m (${(stepLengthM * 3.28084).toFixed(1)} ft)`;

        document.getElementById('resSpeed').textContent = `${speedKmh.toFixed(2)} km/h`;
        document.getElementById('resSpeedSecondary').textContent = `${speedMph.toFixed(2)} mph`;
        document.getElementById('resCalories').textContent = `${calories.toLocaleString()} kcal`;
        document.getElementById('resTenKTime').textContent = time10kStr;

        // Projections table
        const milestones = [
            { name: '1 Kilometer', distKm: 1.0 },
            { name: '1 Mile', distKm: 1.60934 },
            { name: '3 Kilometers', distKm: 3.0 },
            { name: '5K Walk', distKm: 5.0 },
            { name: '10,000 Steps', distKm: (10000 * stepLengthM) / 1000 },
            { name: '10K Walk', distKm: 10.0 },
            { name: 'Half Marathon Walk (21.1 km)', distKm: 21.0975 }
        ];

        let tableHtml = '';
        milestones.forEach(m => {
            const mSec = Math.round(m.distKm * paceSecPerKm);
            const mSteps = Math.round((m.distKm * 1000) / stepLengthM);
            const mCal = Math.round((mSec / 60) * (met * 3.5 * weightKg / 200));

            const mH = Math.floor(mSec / 3600);
            const mM = Math.floor((mSec % 3600) / 60);
            const mS = mSec % 60;
            const mTimeDisplay = `${mH > 0 ? mH + 'h ' : ''}${mM}m ${mS < 10 ? '0' : ''}${mS}s`;

            tableHtml += `
                <tr>
                    <td><strong>${m.name}</strong></td>
                    <td>${mSteps.toLocaleString()}</td>
                    <td><strong style="color: #059669; font-size: 14px;">${mTimeDisplay}</strong></td>
                    <td>${mCal.toLocaleString()} kcal</td>
                </tr>
            `;
        });

        document.getElementById('splitsTableBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        calcPace();
    });
</script>
@endsection