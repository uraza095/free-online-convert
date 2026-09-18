@extends('layouts.app', ['title' => 'Pace Calculator - Running Speed, Splits & Race Time Predictor', 'platforms' => $platforms])

@section('content')
<style>
    .paceCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .paceCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .paceCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.15) 0%, rgba(14, 165, 233, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .paceCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .paceCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .paceCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .paceTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .paceTabBtn {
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
    .paceTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Form Grids */
    .paceFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .paceField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .paceField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .paceInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .paceInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .paceHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPaceBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .paceStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .paceStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .paceStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .paceStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .paceTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .paceTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .paceTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .paceTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .paceGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .paceGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="paceCalcWrap">
    <div class="paceCalcHeader">
        <div class="paceCalcBadge"><i class="fas fa-person-running"></i> Running Pace, Splits &amp; Speed Engine</div>
        <h1 class="paceCalcTitle">Pace Calculator</h1>
        <p class="paceCalcSub">Calculate your exact running pace, finishing race time, or distance with comprehensive mile and kilometer split times.</p>
    </div>

    <div class="paceCalcCard">
        <!-- Tabs -->
        <div class="paceTabs">
            <button type="button" class="paceTabBtn active" id="tabModePace"><i class="fas fa-stopwatch"></i> Calculate Pace</button>
            <button type="button" class="paceTabBtn" id="tabModeTime"><i class="fas fa-clock"></i> Calculate Time</button>
            <button type="button" class="paceTabBtn" id="tabModeDist"><i class="fas fa-route"></i> Calculate Distance</button>
        </div>

        <!-- Form Inputs -->
        <div class="paceFormGrid">
            <div class="paceField" style="grid-column: 1 / -1;">
                <label for="pcEvent"><i class="fas fa-medal" style="color: #ea580c;"></i> Race Distance Preset:</label>
                <select id="pcEvent" class="paceInput">
                    <option value="5k" selected>5K (5.00 km / 3.11 miles)</option>
                    <option value="10k">10K (10.00 km / 6.21 miles)</option>
                    <option value="half_marathon">Half Marathon (21.10 km / 13.11 miles)</option>
                    <option value="marathon">Marathon (42.20 km / 26.22 miles)</option>
                    <option value="1mile">1 Mile (1.61 km)</option>
                    <option value="1500m">1,500 Meters (1.50 km)</option>
                    <option value="800m">800 Meters (0.80 km)</option>
                    <option value="400m">400 Meters Track Lap (0.40 km)</option>
                    <option value="custom">Custom Distance...</option>
                </select>
            </div>

            <!-- Distance Inputs -->
            <div class="paceField" id="boxPcDist">
                <label><i class="fas fa-ruler" style="color: #059669;"></i> Distance:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="pcDistVal" class="paceInput" value="5" min="0.01" step="0.01" style="flex: 1;">
                    <select id="pcDistUnit" class="paceInput" style="width: 110px;">
                        <option value="km" selected>Kilometers</option>
                        <option value="miles">Miles</option>
                    </select>
                </div>
            </div>

            <!-- Time Inputs -->
            <div class="paceField" id="boxPcTime">
                <label><i class="fas fa-clock" style="color: #0284c7;"></i> Time (Hours : Minutes : Seconds):</label>
                <div style="display: flex; gap: 6px;">
                    <input type="number" id="pcTimeHr" class="paceInput" value="0" min="0" max="99" style="flex: 1;" placeholder="HH">
                    <input type="number" id="pcTimeMin" class="paceInput" value="25" min="0" max="59" style="flex: 1;" placeholder="MM">
                    <input type="number" id="pcTimeSec" class="paceInput" value="0" min="0" max="59" style="flex: 1;" placeholder="SS">
                </div>
            </div>

            <!-- Pace Inputs (Shown in Time & Dist modes) -->
            <div class="paceField" id="boxPcPace" style="display: none;">
                <label><i class="fas fa-gauge-high" style="color: #4f46e5;"></i> Pace (Min : Sec):</label>
                <div style="display: flex; gap: 6px;">
                    <input type="number" id="pcPaceMin" class="paceInput" value="5" min="0" max="59" style="flex: 1;" placeholder="MM">
                    <input type="number" id="pcPaceSec" class="paceInput" value="0" min="0" max="59" style="flex: 1;" placeholder="SS">
                    <select id="pcPaceUnit" class="paceInput" style="width: 120px;">
                        <option value="km" selected>per km</option>
                        <option value="mile">per mile</option>
                    </select>
                </div>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_baab9e7e" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Pace
            </button>
            <button type="button" id="btnResetTool_baab9e7e" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="paceHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroPaceLabel">Calculated Running Pace</div>
            <div class="resPaceBig" id="resPaceBig">5:00 / km (8:03 / mile)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Speed: 12.00 km/h (7.46 mph) &bull; Track Lap: 2:00 per 400m</div>
        </div>

        <!-- Metrics Grid -->
        <div class="paceStatsGrid">
            <div class="paceStatBox">
                <div class="paceStatLbl">Pace per Kilometer</div>
                <div class="paceStatVal" id="stPaceKm" style="color: #0284c7;">5:00 / km</div>
            </div>
            <div class="paceStatBox">
                <div class="paceStatLbl">Pace per Mile</div>
                <div class="paceStatVal" id="stPaceMile" style="color: #059669;">8:03 / mi</div>
            </div>
            <div class="paceStatBox">
                <div class="paceStatLbl">Running Speed</div>
                <div class="paceStatVal" id="stSpeed" style="color: #ea580c;">12.0 km/h (7.5 mph)</div>
            </div>
            <div class="paceStatBox">
                <div class="paceStatLbl">400m Track Lap</div>
                <div class="paceStatVal" id="stTrackLap" style="color: #4f46e5;">2:00 / lap</div>
            </div>
        </div>

        <!-- Split Times Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-ol" style="color: #0284c7;"></i> Cumulative Milestone Splits:</div>
        <div class="paceTableWrap">
            <table class="paceTable">
                <thead>
                    <tr>
                        <th>Distance Milestone</th>
                        <th>Split Time (HH:MM:SS)</th>
                        <th>Pace / km</th>
                        <th>Pace / mile</th>
                    </tr>
                </thead>
                <tbody id="paceSplitBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="paceGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Running Pace Formulas</h4>
            <ul class="paceGuideList">
                <li><strong>Pace:</strong> $\text{Pace} = \text{Time} / \text{Distance}$ (e.g. $25\text{ minutes} / 5\text{km} = 5:00\text{ min/km}$).</li>
                <li><strong>Speed:</strong> $\text{Speed (km/h)} = \text{Distance (km)} / \text{Time (hours)}$ or $60 / \text{Pace in decimal minutes}$.</li>
                <li><strong>Track 400m Lap:</strong> $\text{Lap Time} = \text{Pace per km} \times 0.40$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabModePace = document.getElementById('tabModePace');
    const tabModeTime = document.getElementById('tabModeTime');
    const tabModeDist = document.getElementById('tabModeDist');

    const boxPcDist = document.getElementById('boxPcDist');
    const boxPcTime = document.getElementById('boxPcTime');
    const boxPcPace = document.getElementById('boxPcPace');

    const pcEvent = document.getElementById('pcEvent');
    const pcDistVal = document.getElementById('pcDistVal');
    const pcDistUnit = document.getElementById('pcDistUnit');

    const pcTimeHr = document.getElementById('pcTimeHr');
    const pcTimeMin = document.getElementById('pcTimeMin');
    const pcTimeSec = document.getElementById('pcTimeSec');

    const pcPaceMin = document.getElementById('pcPaceMin');
    const pcPaceSec = document.getElementById('pcPaceSec');
    const pcPaceUnit = document.getElementById('pcPaceUnit');

    const heroPaceLabel = document.getElementById('heroPaceLabel');
    const resPaceBig = document.getElementById('resPaceBig');
    const resSummary = document.getElementById('resSummary');

    const stPaceKm = document.getElementById('stPaceKm');
    const stPaceMile = document.getElementById('stPaceMile');
    const stSpeed = document.getElementById('stSpeed');
    const stTrackLap = document.getElementById('stTrackLap');
    const paceSplitBody = document.getElementById('paceSplitBody');

    let mode = 'pace'; // 'pace', 'time', 'dist'

    function formatTime(totalSec) {
        const h = Math.floor(totalSec / 3600);
        const m = Math.floor((totalSec % 3600) / 60);
        const s = Math.round(totalSec % 60);
        if (h > 0) {
            return `${h}:${m < 10 ? '0' : ''}${m}:${s < 10 ? '0' : ''}${s}`;
        }
        return `${m}:${s < 10 ? '0' : ''}${s}`;
    }

    tabModePace.onclick = () => {
        mode = 'pace';
        tabModePace.classList.add('active');
        tabModeTime.classList.remove('active');
        tabModeDist.classList.remove('active');
        boxPcDist.style.display = 'flex';
        boxPcTime.style.display = 'flex';
        boxPcPace.style.display = 'none';
        heroPaceLabel.textContent = 'Calculated Running Pace';
        calculate();
    };

    tabModeTime.onclick = () => {
        mode = 'time';
        tabModeTime.classList.add('active');
        tabModePace.classList.remove('active');
        tabModeDist.classList.remove('active');
        boxPcDist.style.display = 'flex';
        boxPcTime.style.display = 'none';
        boxPcPace.style.display = 'flex';
        heroPaceLabel.textContent = 'Calculated Finishing Time';
        calculate();
    };

    tabModeDist.onclick = () => {
        mode = 'dist';
        tabModeDist.classList.add('active');
        tabModePace.classList.remove('active');
        tabModeTime.classList.remove('active');
        boxPcDist.style.display = 'none';
        boxPcTime.style.display = 'flex';
        boxPcPace.style.display = 'flex';
        heroPaceLabel.textContent = 'Calculated Distance';
        calculate();
    };

    const eventDistances = {
        '5k': { val: 5, unit: 'km' },
        '10k': { val: 10, unit: 'km' },
        'half_marathon': { val: 21.0975, unit: 'km' },
        'marathon': { val: 42.195, unit: 'km' },
        '1mile': { val: 1, unit: 'miles' },
        '1500m': { val: 1.5, unit: 'km' },
        '800m': { val: 0.8, unit: 'km' },
        '400m': { val: 0.4, unit: 'km' }
    };

    pcEvent.onchange = () => {
        if (pcEvent.value !== 'custom') {
            const ev = eventDistances[pcEvent.value];
            if (ev) {
                pcDistVal.value = ev.val;
                pcDistUnit.value = ev.unit;
            }
        }
        calculate();
    };

    function calculate() {
        let distKm = 0;
        let totalSec = 0;
        let paceSecPerKm = 0;

        if (mode === 'pace') {
            const dist = parseFloat(pcDistVal.value) || 5;
            distKm = pcDistUnit.value === 'miles' ? dist * 1.60934 : dist;
            const h = parseFloat(pcTimeHr.value) || 0;
            const m = parseFloat(pcTimeMin.value) || 0;
            const s = parseFloat(pcTimeSec.value) || 0;
            totalSec = (h * 3600) + (m * 60) + s;
            paceSecPerKm = distKm > 0 ? totalSec / distKm : 0;
        } else if (mode === 'time') {
            const dist = parseFloat(pcDistVal.value) || 5;
            distKm = pcDistUnit.value === 'miles' ? dist * 1.60934 : dist;
            const pm = parseFloat(pcPaceMin.value) || 5;
            const ps = parseFloat(pcPaceSec.value) || 0;
            const userPaceSec = (pm * 60) + ps;
            paceSecPerKm = pcPaceUnit.value === 'mile' ? userPaceSec / 1.60934 : userPaceSec;
            totalSec = paceSecPerKm * distKm;
        } else if (mode === 'dist') {
            const h = parseFloat(pcTimeHr.value) || 0;
            const m = parseFloat(pcTimeMin.value) || 0;
            const s = parseFloat(pcTimeSec.value) || 0;
            totalSec = (h * 3600) + (m * 60) + s;
            const pm = parseFloat(pcPaceMin.value) || 5;
            const ps = parseFloat(pcPaceSec.value) || 0;
            const userPaceSec = (pm * 60) + ps;
            paceSecPerKm = pcPaceUnit.value === 'mile' ? userPaceSec / 1.60934 : userPaceSec;
            distKm = paceSecPerKm > 0 ? totalSec / paceSecPerKm : 0;
        }

        const paceSecPerMile = paceSecPerKm * 1.60934;
        const speedKmh = paceSecPerKm > 0 ? 3600 / paceSecPerKm : 0;
        const speedMph = speedKmh * 0.621371;
        const trackLapSec = paceSecPerKm * 0.40;

        const strPaceKm = `${formatTime(paceSecPerKm)} / km`;
        const strPaceMile = `${formatTime(paceSecPerMile)} / mi`;

        if (mode === 'pace') {
            resPaceBig.textContent = `${strPaceKm} (${strPaceMile})`;
            resSummary.textContent = `Speed: ${speedKmh.toFixed(2)} km/h (${speedMph.toFixed(2)} mph) \u2022 Total Time: ${formatTime(totalSec)}`;
        } else if (mode === 'time') {
            resPaceBig.textContent = formatTime(totalSec);
            resSummary.textContent = `Pace: ${strPaceKm} (${strPaceMile}) \u2022 Speed: ${speedKmh.toFixed(2)} km/h (${speedMph.toFixed(2)} mph)`;
        } else {
            const distMiles = distKm * 0.621371;
            resPaceBig.textContent = `${distKm.toFixed(2)} km (${distMiles.toFixed(2)} miles)`;
            resSummary.textContent = `Pace: ${strPaceKm} \u2022 Speed: ${speedKmh.toFixed(2)} km/h \u2022 Time: ${formatTime(totalSec)}`;
        }

        stPaceKm.textContent = strPaceKm;
        stPaceMile.textContent = strPaceMile;
        stSpeed.textContent = `${speedKmh.toFixed(1)} km/h (${speedMph.toFixed(1)} mph)`;
        stTrackLap.textContent = `${formatTime(trackLapSec)} / lap`;

        const splits = [
            { name: '1 Kilometer (1K)', d: 1.0 },
            { name: '1 Mile (1.61 km)', d: 1.60934 },
            { name: '5 Kilometers (5K)', d: 5.0 },
            { name: '5 Miles (8.05 km)', d: 8.04672 },
            { name: '10 Kilometers (10K)', d: 10.0 },
            { name: '10 Miles (16.09 km)', d: 16.0934 },
            { name: 'Half Marathon (21.10 km)', d: 21.0975 },
            { name: 'Marathon (42.20 km)', d: 42.195 }
        ];

        paceSplitBody.innerHTML = '';
        splits.forEach(s => {
            const splitTimeSec = paceSecPerKm * s.d;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${s.name}</strong></td>
                <td><strong style="color: #0284c7; font-family: monospace; font-size: 14px;">${formatTime(splitTimeSec)}</strong></td>
                <td><span style="color: #475569;">${strPaceKm}</span></td>
                <td><span style="color: #475569;">${strPaceMile}</span></td>
            `;
            paceSplitBody.appendChild(tr);
        });
    }

    [pcDistVal, pcDistUnit, pcTimeHr, pcTimeMin, pcTimeSec, pcPaceMin, pcPaceSec, pcPaceUnit].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_baab9e7e');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_baab9e7e');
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
