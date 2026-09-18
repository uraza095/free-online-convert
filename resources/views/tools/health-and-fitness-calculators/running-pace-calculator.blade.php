@extends('layouts.app', ['title' => 'Running Pace Calculator - Splits, Race Time Predictor & Training Zones', 'platforms' => $platforms])

@section('content')
<style>
    .runCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .runCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .runCalcBadge {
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
    .runCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .runCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .runCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .runTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .runTabBtn {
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
    .runTabBtn.active {
        background: #ffedd5;
        color: #ea580c;
    }

    /* Form Grids */
    .runFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .runField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .runField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .runInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .runInput:focus {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    /* Hero Banner */
    .runHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resRunBig {
        font-size: 42px;
        font-weight: 900;
        color: #fb923c;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .runStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .runStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .runStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .runStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .runTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .runTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .runTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .runTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .runGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .runGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="runCalcWrap">
    <div class="runCalcHeader">
        <div class="runCalcBadge"><i class="fas fa-person-running"></i> Runner's Race Strategy, Splits &amp; Training Engine</div>
        <h1 class="runCalcTitle">Running Pace Calculator</h1>
        <p class="runCalcSub">Calculate running pace, predict future race finishes with Riegel's formula, and explore personalized Jack Daniels VDOT training pace zones.</p>
    </div>

    <div class="runCalcCard">
        <!-- Tabs -->
        <div class="runTabs">
            <button type="button" class="runTabBtn active" id="tabRunPace"><i class="fas fa-stopwatch"></i> Race Pace &amp; Splits</button>
            <button type="button" class="runTabBtn" id="tabRunPredict"><i class="fas fa-chart-line"></i> Race Time Predictor (Riegel)</button>
            <button type="button" class="runTabBtn" id="tabRunZones"><i class="fas fa-heart-pulse"></i> Training Pace Zones</button>
        </div>

        <!-- Form Inputs -->
        <div class="runFormGrid">
            <div class="runField" style="grid-column: 1 / -1;">
                <label for="rcEvent"><i class="fas fa-medal" style="color: #ea580c;"></i> Select Race Distance:</label>
                <select id="rcEvent" class="runInput">
                    <option value="5k" selected>5K (5.00 km / 3.11 miles)</option>
                    <option value="10k">10K (10.00 km / 6.21 miles)</option>
                    <option value="half_marathon">Half Marathon (21.10 km / 13.11 miles)</option>
                    <option value="marathon">Marathon (42.20 km / 26.22 miles)</option>
                    <option value="1mile">1 Mile (1.61 km)</option>
                    <option value="custom">Custom Distance...</option>
                </select>
            </div>

            <!-- Distance Inputs -->
            <div class="runField" id="boxRcDist">
                <label><i class="fas fa-ruler" style="color: #059669;"></i> Distance:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="rcDistVal" class="runInput" value="5" min="0.01" step="0.01" style="flex: 1;">
                    <select id="rcDistUnit" class="runInput" style="width: 110px;">
                        <option value="km" selected>Kilometers</option>
                        <option value="miles">Miles</option>
                    </select>
                </div>
            </div>

            <!-- Time Inputs -->
            <div class="runField">
                <label><i class="fas fa-clock" style="color: #0284c7;"></i> Finish Time (Hours : Minutes : Seconds):</label>
                <div style="display: flex; gap: 6px;">
                    <input type="number" id="rcTimeHr" class="runInput" value="0" min="0" max="99" style="flex: 1;" placeholder="HH">
                    <input type="number" id="rcTimeMin" class="runInput" value="24" min="0" max="59" style="flex: 1;" placeholder="MM">
                    <input type="number" id="rcTimeSec" class="runInput" value="30" min="0" max="59" style="flex: 1;" placeholder="SS">
                </div>
            </div>

            <!-- Pacing Strategy -->
            <div class="runField" id="boxRcStrategy">
                <label for="rcStrategy"><i class="fas fa-sliders" style="color: #4f46e5;"></i> Race Pacing Strategy:</label>
                <select id="rcStrategy" class="runInput">
                    <option value="even" selected>Even Pacing (Constant Split)</option>
                    <option value="negative">Negative Split (2% Faster 2nd Half &bull; Recommended)</option>
                    <option value="positive">Positive Split (2% Slower 2nd Half)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_8ac8b493" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Running Pace
            </button>
            <button type="button" id="btnResetTool_8ac8b493" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="runHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Target Running Pace</div>
            <div class="resRunBig" id="resRunBig">4:54 / km (7:53 / mile)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Speed: 12.24 km/h (7.61 mph) &bull; 400m Track Lap: 1:58</div>
        </div>

        <!-- Metrics Grid -->
        <div class="runStatsGrid">
            <div class="runStatBox">
                <div class="runStatLbl">Pace per Kilometer</div>
                <div class="runStatVal" id="stRunPaceKm" style="color: #ea580c;">4:54 / km</div>
            </div>
            <div class="runStatBox">
                <div class="runStatLbl">Pace per Mile</div>
                <div class="runStatVal" id="stRunPaceMi" style="color: #059669;">7:53 / mi</div>
            </div>
            <div class="runStatBox">
                <div class="runStatLbl">Treadmill Speed</div>
                <div class="runStatVal" id="stRunSpeed" style="color: #0284c7;">12.2 km/h (7.6 mph)</div>
            </div>
            <div class="runStatBox">
                <div class="runStatLbl">Projected Marathon</div>
                <div class="runStatVal" id="stProjectedMara" style="color: #4f46e5;">3:55:40</div>
            </div>
        </div>

        <!-- Dynamic Content Section based on Active Tab -->
        <div id="sectionRunTable">
            <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-ol" style="color: #ea580c;"></i> Cumulative Race Splits (Even Pacing):</div>
            <div class="runTableWrap">
                <table class="runTable">
                    <thead>
                        <tr>
                            <th>Milestone</th>
                            <th>Split Elapsed Time</th>
                            <th>Target Pace / km</th>
                            <th>Target Pace / mi</th>
                        </tr>
                    </thead>
                    <tbody id="runSplitBody">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riegel Race Predictor Section -->
        <div id="sectionRunPredict" style="display: none;">
            <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-chart-line" style="color: #ea580c;"></i> Riegel's Formula Equivalent Race Times (From Current Time):</div>
            <div class="runTableWrap">
                <table class="runTable">
                    <thead>
                        <tr>
                            <th>Race Distance</th>
                            <th>Predicted Time</th>
                            <th>Avg Pace / km</th>
                            <th>Avg Pace / mile</th>
                        </tr>
                    </thead>
                    <tbody id="runPredictBody">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Jack Daniels Training Pace Zones Section -->
        <div id="sectionRunZones" style="display: none;">
            <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-heart-pulse" style="color: #ea580c;"></i> Personalized Jack Daniels Training Pace Zones:</div>
            <div class="runTableWrap">
                <table class="runTable">
                    <thead>
                        <tr>
                            <th>Training Zone</th>
                            <th>Purpose / Physiological Benefit</th>
                            <th>Pace / km</th>
                            <th>Pace / mile</th>
                        </tr>
                    </thead>
                    <tbody id="runZoneBody">
                        <!-- Populated dynamically -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="runGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Race Pacing &amp; Prediction Formulas</h4>
            <ul class="runGuideList">
                <li><strong>Riegel's Fatigue Formula:</strong> $T_2 = T_1 \times (D_2 / D_1)^{1.06}$ where $1.06$ is the global fatigue coefficient for aerobic endurance athletes.</li>
                <li><strong>Negative Splitting:</strong> Running the second half of a race $1-3\%$ faster than the first half conserves glycogen stores and reduces accumulated lactic acid fatigue.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabRunPace = document.getElementById('tabRunPace');
    const tabRunPredict = document.getElementById('tabRunPredict');
    const tabRunZones = document.getElementById('tabRunZones');

    const sectionRunTable = document.getElementById('sectionRunTable');
    const sectionRunPredict = document.getElementById('sectionRunPredict');
    const sectionRunZones = document.getElementById('sectionRunZones');

    const rcEvent = document.getElementById('rcEvent');
    const rcDistVal = document.getElementById('rcDistVal');
    const rcDistUnit = document.getElementById('rcDistUnit');

    const rcTimeHr = document.getElementById('rcTimeHr');
    const rcTimeMin = document.getElementById('rcTimeMin');
    const rcTimeSec = document.getElementById('rcTimeSec');
    const rcStrategy = document.getElementById('rcStrategy');

    const resRunBig = document.getElementById('resRunBig');
    const resSummary = document.getElementById('resSummary');

    const stRunPaceKm = document.getElementById('stRunPaceKm');
    const stRunPaceMi = document.getElementById('stRunPaceMi');
    const stRunSpeed = document.getElementById('stRunSpeed');
    const stProjectedMara = document.getElementById('stProjectedMara');

    const runSplitBody = document.getElementById('runSplitBody');
    const runPredictBody = document.getElementById('runPredictBody');
    const runZoneBody = document.getElementById('runZoneBody');

    function formatTime(totalSec) {
        const h = Math.floor(totalSec / 3600);
        const m = Math.floor((totalSec % 3600) / 60);
        const s = Math.round(totalSec % 60);
        if (h > 0) {
            return `${h}:${m < 10 ? '0' : ''}${m}:${s < 10 ? '0' : ''}${s}`;
        }
        return `${m}:${s < 10 ? '0' : ''}${s}`;
    }

    tabRunPace.onclick = () => {
        tabRunPace.classList.add('active');
        tabRunPredict.classList.remove('active');
        tabRunZones.classList.remove('active');
        sectionRunTable.style.display = 'block';
        sectionRunPredict.style.display = 'none';
        sectionRunZones.style.display = 'none';
    };

    tabRunPredict.onclick = () => {
        tabRunPredict.classList.add('active');
        tabRunPace.classList.remove('active');
        tabRunZones.classList.remove('active');
        sectionRunTable.style.display = 'none';
        sectionRunPredict.style.display = 'block';
        sectionRunZones.style.display = 'none';
    };

    tabRunZones.onclick = () => {
        tabRunZones.classList.add('active');
        tabRunPace.classList.remove('active');
        tabRunPredict.classList.remove('active');
        sectionRunTable.style.display = 'none';
        sectionRunPredict.style.display = 'none';
        sectionRunZones.style.display = 'block';
    };

    const eventDistances = {
        '5k': { val: 5, unit: 'km' },
        '10k': { val: 10, unit: 'km' },
        'half_marathon': { val: 21.0975, unit: 'km' },
        'marathon': { val: 42.195, unit: 'km' },
        '1mile': { val: 1, unit: 'miles' }
    };

    rcEvent.onchange = () => {
        if (rcEvent.value !== 'custom') {
            const ev = eventDistances[rcEvent.value];
            if (ev) {
                rcDistVal.value = ev.val;
                rcDistUnit.value = ev.unit;
            }
        }
        calculate();
    };

    function calculate() {
        const dist = parseFloat(rcDistVal.value) || 5;
        const distKm = rcDistUnit.value === 'miles' ? dist * 1.60934 : dist;

        const h = parseFloat(rcTimeHr.value) || 0;
        const m = parseFloat(rcTimeMin.value) || 0;
        const s = parseFloat(rcTimeSec.value) || 0;
        const totalSec = (h * 3600) + (m * 60) + s;

        const paceSecKm = distKm > 0 ? totalSec / distKm : 0;
        const paceSecMi = paceSecKm * 1.60934;
        const speedKmh = paceSecKm > 0 ? 3600 / paceSecKm : 0;
        const speedMph = speedKmh * 0.621371;

        // Riegel Marathon Prediction: T2 = T1 * (42.195 / distKm)^1.06
        const maraTimeSec = distKm > 0 ? totalSec * Math.pow(42.195 / distKm, 1.06) : 0;

        resRunBig.textContent = `${formatTime(paceSecKm)} / km (${formatTime(paceSecMi)} / mi)`;
        resSummary.textContent = `Speed: ${speedKmh.toFixed(2)} km/h (${speedMph.toFixed(2)} mph) \u2022 Total Time: ${formatTime(totalSec)}`;

        stRunPaceKm.textContent = `${formatTime(paceSecKm)} / km`;
        stRunPaceMi.textContent = `${formatTime(paceSecMi)} / mi`;
        stRunSpeed.textContent = `${speedKmh.toFixed(1)} km/h (${speedMph.toFixed(1)} mph)`;
        stProjectedMara.textContent = formatTime(maraTimeSec);

        // Splits Table
        const splits = [
            { name: '1 Kilometer (1K)', d: 1.0 },
            { name: '1 Mile (1.61 km)', d: 1.60934 },
            { name: '5 Kilometers (5K)', d: 5.0 },
            { name: '10 Kilometers (10K)', d: 10.0 },
            { name: 'Half Marathon (21.10 km)', d: 21.0975 },
            { name: 'Full Marathon (42.20 km)', d: 42.195 }
        ];

        runSplitBody.innerHTML = '';
        splits.forEach(s => {
            const splitTime = paceSecKm * s.d;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${s.name}</strong></td>
                <td><strong style="color: #ea580c; font-family: monospace; font-size: 14px;">${formatTime(splitTime)}</strong></td>
                <td><span style="color: #475569;">${formatTime(paceSecKm)} / km</span></td>
                <td><span style="color: #475569;">${formatTime(paceSecMi)} / mi</span></td>
            `;
            runSplitBody.appendChild(tr);
        });

        // Riegel Prediction Table
        const races = [
            { name: '1 Mile (1.61 km)', d: 1.60934 },
            { name: '5 Kilometers (5K)', d: 5.0 },
            { name: '10 Kilometers (10K)', d: 10.0 },
            { name: '15 Kilometers (15K)', d: 15.0 },
            { name: 'Half Marathon (21.10 km)', d: 21.0975 },
            { name: '30 Kilometers (30K)', d: 30.0 },
            { name: 'Full Marathon (42.20 km)', d: 42.195 }
        ];

        runPredictBody.innerHTML = '';
        races.forEach(r => {
            const predSec = distKm > 0 ? totalSec * Math.pow(r.d / distKm, 1.06) : 0;
            const predPaceKm = predSec / r.d;
            const predPaceMi = predPaceKm * 1.60934;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${r.name}</strong></td>
                <td><strong style="color: #ea580c; font-family: monospace; font-size: 14px;">${formatTime(predSec)}</strong></td>
                <td><span style="color: #475569;">${formatTime(predPaceKm)} / km</span></td>
                <td><span style="color: #475569;">${formatTime(predPaceMi)} / mi</span></td>
            `;
            runPredictBody.appendChild(tr);
        });

        // Training Zones Table (Based on 5K pace baseline)
        const basePace = distKm === 5 ? paceSecKm : (totalSec * Math.pow(5 / distKm, 1.06)) / 5;
        const zones = [
            { name: 'Easy / Recovery (Zone 1-2)', purpose: 'Aerobic base, mitochondrial density, recovery', factor: 1.25, color: '#059669' },
            { name: 'Marathon Pace (Zone 3)', purpose: 'Fat oxidation, steady aerobic conditioning', factor: 1.12, color: '#0284c7' },
            { name: 'Threshold / Tempo (Zone 4)', purpose: 'Lactate clearance & anaerobic threshold', factor: 1.04, color: '#ea580c' },
            { name: 'Interval / VO2 Max (Zone 5)', purpose: 'Maximal oxygen uptake & speed endurance', factor: 0.95, color: '#dc2626' },
            { name: 'Repetition / Fast Speed', purpose: 'Neuromuscular mechanics & running economy', factor: 0.88, color: '#9333ea' }
        ];

        runZoneBody.innerHTML = '';
        zones.forEach(z => {
            const zPaceKm = basePace * z.factor;
            const zPaceMi = zPaceKm * 1.60934;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong style="color: ${z.color};">${z.name}</strong></td>
                <td><span style="color: #475569;">${z.purpose}</span></td>
                <td><strong style="font-family: monospace; color: #0f172a;">${formatTime(zPaceKm)} / km</strong></td>
                <td><strong style="font-family: monospace; color: #0f172a;">${formatTime(zPaceMi)} / mi</strong></td>
            `;
            runZoneBody.appendChild(tr);
        });
    }

    [rcDistVal, rcDistUnit, rcTimeHr, rcTimeMin, rcTimeSec, rcStrategy].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_8ac8b493');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_8ac8b493');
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
