@extends('layouts.app', ['title' => 'Running Speed Calculator - MPH, KM/H, m/s, Pace & Calorie Burn', 'platforms' => $platforms])

@section('content')
<style>
    .spdCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .spdCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .spdCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.15) 0%, rgba(3, 105, 161, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .spdCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .spdCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .spdCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .spdTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .spdTabBtn {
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
    .spdTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Form Grids */
    .spdFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .spdField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .spdField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .spdInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .spdInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .spdHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSpdBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .spdStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .spdStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .spdStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .spdStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .spdTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .spdTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .spdTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .spdTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .spdGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .spdGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="spdCalcWrap">
    <div class="spdCalcHeader">
        <div class="spdCalcBadge"><i class="fas fa-gauge-high"></i> Multi-Unit Velocity, Pace &amp; Calorie Burn Engine</div>
        <h1 class="spdCalcTitle">Running Speed Calculator</h1>
        <p class="spdCalcSub">Convert running speeds seamlessly between MPH, KM/H, m/s, track paces, and estimate your hourly calorie expenditure.</p>
    </div>

    <div class="spdCalcCard">
        <!-- Tabs -->
        <div class="spdTabs">
            <button type="button" class="spdTabBtn active" id="tabSpdFromDist"><i class="fas fa-route"></i> Calculate from Distance &amp; Time</button>
            <button type="button" class="spdTabBtn" id="tabSpdDirect"><i class="fas fa-sliders"></i> Direct Speed Input</button>
        </div>

        <!-- Form Inputs -->
        <div class="spdFormGrid">
            <!-- Mode 1: Distance & Time -->
            <div class="spdField" id="boxSpdDist">
                <label><i class="fas fa-ruler" style="color: #059669;"></i> Running Distance:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="scDistVal" class="spdInput" value="5" min="0.01" step="0.01" style="flex: 1;">
                    <select id="scDistUnit" class="spdInput" style="width: 110px;">
                        <option value="km" selected>Kilometers</option>
                        <option value="miles">Miles</option>
                        <option value="meters">Meters</option>
                    </select>
                </div>
            </div>

            <div class="spdField" id="boxSpdTime">
                <label><i class="fas fa-clock" style="color: #0284c7;"></i> Elapsed Time (Hours : Min : Sec):</label>
                <div style="display: flex; gap: 6px;">
                    <input type="number" id="scTimeHr" class="spdInput" value="0" min="0" max="99" style="flex: 1;" placeholder="HH">
                    <input type="number" id="scTimeMin" class="spdInput" value="25" min="0" max="59" style="flex: 1;" placeholder="MM">
                    <input type="number" id="scTimeSec" class="spdInput" value="0" min="0" max="59" style="flex: 1;" placeholder="SS">
                </div>
            </div>

            <!-- Mode 2: Direct Speed Input -->
            <div class="spdField" id="boxSpdDirectInput" style="display: none;">
                <label><i class="fas fa-gauge-high" style="color: #ea580c;"></i> Speed Value:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="scDirectVal" class="spdInput" value="12" min="0.1" step="0.1" style="flex: 1;">
                    <select id="scDirectUnit" class="spdInput" style="width: 110px;">
                        <option value="kmh" selected>km/h</option>
                        <option value="mph">mph</option>
                        <option value="ms">m/s</option>
                    </select>
                </div>
            </div>

            <!-- Body Weight (For Calories) -->
            <div class="spdField">
                <label for="scWeightKg"><i class="fas fa-weight-hanging" style="color: #4f46e5;"></i> Runner Body Weight (kg):</label>
                <input type="number" id="scWeightKg" class="spdInput" value="70" min="20" max="300" step="0.5">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_7aae26e3" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Running Speed
            </button>
            <button type="button" id="btnResetTool_7aae26e3" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="spdHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Calculated Running Speed</div>
            <div class="resSpdBig" id="resSpdBig">12.00 km/h (7.46 mph)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Velocity: 3.33 m/s (10.94 ft/s) &bull; Pace: 5:00 min/km (8:03 min/mile)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="spdStatsGrid">
            <div class="spdStatBox">
                <div class="spdStatLbl">Meters per Second (m/s)</div>
                <div class="spdStatVal" id="stMs" style="color: #0284c7;">3.33 m/s</div>
            </div>
            <div class="spdStatBox">
                <div class="spdStatLbl">Feet per Second (ft/s)</div>
                <div class="spdStatVal" id="stFts" style="color: #059669;">10.94 ft/s</div>
            </div>
            <div class="spdStatBox">
                <div class="spdStatLbl">400m Track Lap Time</div>
                <div class="spdStatVal" id="stTrackLap" style="color: #ea580c;">2:00 / lap</div>
            </div>
            <div class="spdStatBox">
                <div class="spdStatLbl">Hourly Calorie Burn</div>
                <div class="spdStatVal" id="stCalBurn" style="color: #4f46e5;">770 kcal / hr</div>
            </div>
        </div>

        <!-- Benchmark Comparison Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #0284c7;"></i> Running Speed Benchmarks &amp; Elite World Records:</div>
        <div class="spdTableWrap">
            <table class="spdTable">
                <thead>
                    <tr>
                        <th>Speed Benchmark</th>
                        <th>Speed (km/h)</th>
                        <th>Speed (mph)</th>
                        <th>Pace / km</th>
                        <th>Pace / mile</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Usain Bolt (100m Peak Speed)</strong></td>
                        <td style="font-weight: 800; color: #ea580c;">44.72 km/h</td>
                        <td>27.78 mph</td>
                        <td>1:20 / km</td>
                        <td>2:09 / mi</td>
                    </tr>
                    <tr>
                        <td><strong>Eliud Kipchoge (Marathon WR Pace)</strong></td>
                        <td style="font-weight: 800; color: #059669;">21.08 km/h</td>
                        <td>13.10 mph</td>
                        <td>2:51 / km</td>
                        <td>4:35 / mi</td>
                    </tr>
                    <tr style="background: #e0f2fe;">
                        <td><strong>Your Current Calculated Speed</strong></td>
                        <td style="font-weight: 800; color: #0284c7;" id="rowYourKmh">12.00 km/h</td>
                        <td style="font-weight: 700;" id="rowYourMph">7.46 mph</td>
                        <td id="rowYourPkm">5:00 / km</td>
                        <td id="rowYourPmi">8:03 / mi</td>
                    </tr>
                    <tr>
                        <td><strong>Intermediate 5K Runner</strong></td>
                        <td>12.00 km/h</td>
                        <td>7.46 mph</td>
                        <td>5:00 / km</td>
                        <td>8:03 / mi</td>
                    </tr>
                    <tr>
                        <td><strong>Recreational Jogger</strong></td>
                        <td>8.50 km/h</td>
                        <td>5.28 mph</td>
                        <td>7:04 / km</td>
                        <td>11:22 / mi</td>
                    </tr>
                    <tr>
                        <td><strong>Brisk Walking (15 min/mi)</strong></td>
                        <td>6.44 km/h</td>
                        <td>4.00 mph</td>
                        <td>9:19 / km</td>
                        <td>15:00 / mi</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="spdGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Velocity &amp; Speed Conversions</h4>
            <ul class="spdGuideList">
                <li><strong>MPH to KM/H:</strong> $\text{Speed (km/h)} = \text{Speed (mph)} \times 1.60934$.</li>
                <li><strong>Speed to m/s:</strong> $\text{Speed (m/s)} = \text{Speed (km/h)} / 3.6$.</li>
                <li><strong>Calorie Burn:</strong> Estimated via MET value: $\approx \text{Weight (kg)} \times \text{Distance (km)} \times 1.036\ \text{kcal}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSpdFromDist = document.getElementById('tabSpdFromDist');
    const tabSpdDirect = document.getElementById('tabSpdDirect');

    const boxSpdDist = document.getElementById('boxSpdDist');
    const boxSpdTime = document.getElementById('boxSpdTime');
    const boxSpdDirectInput = document.getElementById('boxSpdDirectInput');

    const scDistVal = document.getElementById('scDistVal');
    const scDistUnit = document.getElementById('scDistUnit');
    const scTimeHr = document.getElementById('scTimeHr');
    const scTimeMin = document.getElementById('scTimeMin');
    const scTimeSec = document.getElementById('scTimeSec');

    const scDirectVal = document.getElementById('scDirectVal');
    const scDirectUnit = document.getElementById('scDirectUnit');
    const scWeightKg = document.getElementById('scWeightKg');

    const resSpdBig = document.getElementById('resSpdBig');
    const resSummary = document.getElementById('resSummary');

    const stMs = document.getElementById('stMs');
    const stFts = document.getElementById('stFts');
    const stTrackLap = document.getElementById('stTrackLap');
    const stCalBurn = document.getElementById('stCalBurn');

    const rowYourKmh = document.getElementById('rowYourKmh');
    const rowYourMph = document.getElementById('rowYourMph');
    const rowYourPkm = document.getElementById('rowYourPkm');
    const rowYourPmi = document.getElementById('rowYourPmi');

    let mode = 'dist'; // 'dist' or 'direct'

    function formatTime(totalSec) {
        const m = Math.floor(totalSec / 60);
        const s = Math.round(totalSec % 60);
        return `${m}:${s < 10 ? '0' : ''}${s}`;
    }

    tabSpdFromDist.onclick = () => {
        mode = 'dist';
        tabSpdFromDist.classList.add('active');
        tabSpdDirect.classList.remove('active');
        boxSpdDist.style.display = 'flex';
        boxSpdTime.style.display = 'flex';
        boxSpdDirectInput.style.display = 'none';
        calculate();
    };

    tabSpdDirect.onclick = () => {
        mode = 'direct';
        tabSpdDirect.classList.add('active');
        tabSpdFromDist.classList.remove('active');
        boxSpdDist.style.display = 'none';
        boxSpdTime.style.display = 'none';
        boxSpdDirectInput.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let speedKmh = 0;

        if (mode === 'dist') {
            const dist = parseFloat(scDistVal.value) || 5;
            let distKm = dist;
            if (scDistUnit.value === 'miles') distKm = dist * 1.60934;
            else if (scDistUnit.value === 'meters') distKm = dist / 1000;

            const h = parseFloat(scTimeHr.value) || 0;
            const m = parseFloat(scTimeMin.value) || 0;
            const s = parseFloat(scTimeSec.value) || 0;
            const totalHours = h + (m / 60) + (s / 3600);

            speedKmh = totalHours > 0 ? distKm / totalHours : 0;
        } else {
            const val = parseFloat(scDirectVal.value) || 12;
            if (scDirectUnit.value === 'kmh') speedKmh = val;
            else if (scDirectUnit.value === 'mph') speedKmh = val * 1.60934;
            else if (scDirectUnit.value === 'ms') speedKmh = val * 3.6;
        }

        const speedMph = speedKmh * 0.621371;
        const speedMs = speedKmh / 3.6;
        const speedFts = speedMs * 3.28084;

        const paceSecKm = speedKmh > 0 ? 3600 / speedKmh : 0;
        const paceSecMi = paceSecKm * 1.60934;
        const lapSec = paceSecKm * 0.40;

        const weight = parseFloat(scWeightKg.value) || 70;
        const calPerHour = Math.round(weight * speedKmh * 1.036);

        const strPkm = formatTime(paceSecKm);
        const strPmi = formatTime(paceSecMi);

        resSpdBig.textContent = `${speedKmh.toFixed(2)} km/h (${speedMph.toFixed(2)} mph)`;
        resSummary.textContent = `Velocity: ${speedMs.toFixed(2)} m/s (${speedFts.toFixed(2)} ft/s) \u2022 Pace: ${strPkm} min/km (${strPmi} min/mile)`;

        stMs.textContent = `${speedMs.toFixed(2)} m/s`;
        stFts.textContent = `${speedFts.toFixed(2)} ft/s`;
        stTrackLap.textContent = `${formatTime(lapSec)} / lap`;
        stCalBurn.textContent = `${calPerHour.toLocaleString()} kcal / hr`;

        rowYourKmh.textContent = `${speedKmh.toFixed(2)} km/h`;
        rowYourMph.textContent = `${speedMph.toFixed(2)} mph`;
        rowYourPkm.textContent = `${strPkm} / km`;
        rowYourPmi.textContent = `${strPmi} / mi`;
    }

    [scDistVal, scDistUnit, scTimeHr, scTimeMin, scTimeSec, scDirectVal, scDirectUnit, scWeightKg].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_7aae26e3');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_7aae26e3');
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
