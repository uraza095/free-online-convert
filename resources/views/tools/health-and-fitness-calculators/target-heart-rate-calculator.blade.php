@extends('layouts.app', ['title' => 'Target Heart Rate Calculator - Custom Intensity & Pulse Zones', 'platforms' => $platforms])

@section('content')
<style>
    .thrCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .thrCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .thrCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(225, 29, 72, 0.15) 0%, rgba(190, 18, 60, 0.15) 100%);
        color: #e11d48;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .thrCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .thrCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .thrCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .thrFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .thrField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .thrField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .thrInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .thrInput:focus {
        outline: none;
        border-color: #e11d48;
        box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.15);
    }

    /* Hero Banner */
    .thrHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resThrBig {
        font-size: 42px;
        font-weight: 900;
        color: #fb7185;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .thrStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .thrStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .thrStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .thrStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .thrTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .thrTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .thrTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .thrTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .thrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .thrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="thrCalcWrap">
    <div class="thrCalcHeader">
        <div class="thrCalcBadge"><i class="fas fa-bullseye"></i> Target Workout Heart Rate &amp; Manual Pulse Solver</div>
        <h1 class="thrCalcTitle">Target Heart Rate Calculator</h1>
        <p class="thrCalcSub">Determine your ideal exercise target heart rate, 10-second manual pulse counts, and AHA cardiovascular training guidelines.</p>
    </div>

    <div class="thrCalcCard">
        <!-- Form Inputs -->
        <div class="thrFormGrid">
            <!-- Age -->
            <div class="thrField">
                <label for="thrAge"><i class="fas fa-user" style="color: #0284c7;"></i> Age (Years):</label>
                <input type="number" id="thrAge" class="thrInput" value="30" min="10" max="100">
            </div>

            <!-- Resting Heart Rate -->
            <div class="thrField">
                <label for="thrResting"><i class="fas fa-bed" style="color: #059669;"></i> Resting Heart Rate (BPM):</label>
                <input type="number" id="thrResting" class="thrInput" value="65" min="35" max="120">
            </div>

            <!-- Fitness Goal Preset -->
            <div class="thrField">
                <label for="thrGoal"><i class="fas fa-medal" style="color: #ea580c;"></i> Target Training Goal:</label>
                <select id="thrGoal" class="thrInput">
                    <option value="55">Active Recovery &amp; Health (50 - 60% Intensity)</option>
                    <option value="65" selected>Fat Burning &amp; Base Endurance (60 - 70% Intensity)</option>
                    <option value="75">Aerobic Cardiovascular Fitness (70 - 80% Intensity)</option>
                    <option value="85">Anaerobic Threshold / Tempo (80 - 90% Intensity)</option>
                    <option value="95">Maximal VO2 Max Sprint Power (90 - 100% Intensity)</option>
                    <option value="custom">Custom Percentage Slider...</option>
                </select>
            </div>

            <!-- Calculation Method -->
            <div class="thrField">
                <label for="thrMethod"><i class="fas fa-calculator" style="color: #4f46e5;"></i> Calculation Method:</label>
                <select id="thrMethod" class="thrInput">
                    <option value="karvonen" selected>Karvonen (Heart Rate Reserve &bull; Clinical)</option>
                    <option value="standard">Standard % HRmax (Haskell &amp; Fox 220-Age)</option>
                </select>
            </div>

            <!-- Custom Slider (if custom chosen) -->
            <div class="thrField" id="boxCustomSlider" style="grid-column: 1 / -1; display: none;">
                <div style="display: flex; justify-content: space-between; font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 4px;">
                    <span>Custom Target Intensity:</span>
                    <span id="sliderValLabel" style="color: #e11d48; font-family: monospace;">65%</span>
                </div>
                <input type="range" id="thrSlider" min="50" max="100" value="65" style="width: 100%; accent-color: #e11d48; cursor: pointer;">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_fc0fa3e0" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Target Heart Rate
            </button>
            <button type="button" id="btnResetTool_fc0fa3e0" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="thrHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Target Exercise Heart Rate (THR)</div>
            <div class="resThrBig" id="resThrBig">146 BPM (65% Intensity)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Target Range: 140 &ndash; 152 BPM &bull; Manual 10-Second Pulse: 24 Beats</div>
        </div>

        <!-- Metrics Grid -->
        <div class="thrStatsGrid">
            <div class="thrStatBox">
                <div class="thrStatLbl">Target Beats / Min</div>
                <div class="thrStatVal" id="stTargetBpm" style="color: #e11d48;">146 BPM</div>
            </div>
            <div class="thrStatBox">
                <div class="thrStatLbl">10-Second Manual Pulse</div>
                <div class="thrStatVal" id="stPulse10" style="color: #0284c7;">~24 beats</div>
            </div>
            <div class="thrStatBox">
                <div class="thrStatLbl">15-Second Manual Pulse</div>
                <div class="thrStatVal" id="stPulse15" style="color: #059669;">~37 beats</div>
            </div>
            <div class="thrStatBox">
                <div class="thrStatLbl">Estimated HRmax</div>
                <div class="thrStatVal" id="stMaxBpm" style="color: #ea580c;">190 BPM</div>
            </div>
        </div>

        <!-- Target Heart Rate Training Zones Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #e11d48;"></i> American Heart Association (AHA) Workout Target Zones:</div>
        <div class="thrTableWrap">
            <table class="thrTable">
                <thead>
                    <tr>
                        <th>Target Intensity Zone</th>
                        <th>Target BPM Range</th>
                        <th>10-Sec Pulse</th>
                        <th>Training Purpose</th>
                    </tr>
                </thead>
                <tbody id="thrZoneBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="thrGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #e11d48;"></i> How to Take a Manual Exercise Pulse</h4>
            <ul class="thrGuideList">
                <li><strong>Radial Pulse (Wrist):</strong> Place index and middle finger on the thumb-side wrist. Count beats for <strong>10 seconds</strong> and multiply by $6$ (or 15 seconds multiplied by $4$).</li>
                <li><strong>AHA Guideline:</strong> The American Heart Association recommends at least $150\text{ minutes/week}$ of moderate exercise ($50-70\%$ target HR) or $75\text{ minutes/week}$ of vigorous exercise ($70-85\%$ target HR).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const thrAge = document.getElementById('thrAge');
    const thrResting = document.getElementById('thrResting');
    const thrGoal = document.getElementById('thrGoal');
    const thrMethod = document.getElementById('thrMethod');
    const boxCustomSlider = document.getElementById('boxCustomSlider');
    const thrSlider = document.getElementById('thrSlider');
    const sliderValLabel = document.getElementById('sliderValLabel');

    const resThrBig = document.getElementById('resThrBig');
    const resSummary = document.getElementById('resSummary');

    const stTargetBpm = document.getElementById('stTargetBpm');
    const stPulse10 = document.getElementById('stPulse10');
    const stPulse15 = document.getElementById('stPulse15');
    const stMaxBpm = document.getElementById('stMaxBpm');
    const thrZoneBody = document.getElementById('thrZoneBody');

    thrGoal.onchange = () => {
        if (thrGoal.value === 'custom') {
            boxCustomSlider.style.display = 'flex';
        } else {
            boxCustomSlider.style.display = 'none';
        }
        calculate();
    };

    thrSlider.oninput = () => {
        sliderValLabel.textContent = `${thrSlider.value}%`;
        calculate();
    };

    function calculate() {
        const age = parseFloat(thrAge.value) || 30;
        const rhr = parseFloat(thrResting.value) || 65;
        const maxHr = Math.round(208 - (0.7 * age)); // Tanaka Formula
        const hrr = Math.max(0, maxHr - rhr);
        const isKarvonen = thrMethod.value === 'karvonen';

        let targetPct = 0.65;
        if (thrGoal.value === 'custom') {
            targetPct = parseFloat(thrSlider.value) / 100;
        } else {
            targetPct = parseFloat(thrGoal.value) / 100;
        }

        function getBpm(pct) {
            if (isKarvonen) {
                return Math.round(rhr + (pct * hrr));
            }
            return Math.round(pct * maxHr);
        }

        const targetBpm = getBpm(targetPct);
        const rangeLow = getBpm(Math.max(0.50, targetPct - 0.05));
        const rangeHigh = getBpm(Math.min(1.00, targetPct + 0.05));

        const pulse10 = Math.round(targetBpm / 6);
        const pulse15 = Math.round(targetBpm / 4);

        resThrBig.textContent = `${targetBpm} BPM (${Math.round(targetPct * 100)}% Intensity)`;
        resSummary.textContent = `Target Range: ${rangeLow} \u2013 ${rangeHigh} BPM \u2022 Manual 10-Second Pulse: ${pulse10} Beats`;

        stTargetBpm.textContent = `${targetBpm} BPM`;
        stPulse10.textContent = `~${pulse10} beats`;
        stPulse15.textContent = `~${pulse15} beats`;
        stMaxBpm.textContent = `${maxHr} BPM`;

        // AHA Zones
        const zones = [
            { name: 'Moderate Activity (50 - 60%)', min: 0.50, max: 0.60, desc: 'Warm-up, active recovery, daily brisk walking' },
            { name: 'Weight Control & Fat Burn (60 - 70%)', min: 0.60, max: 0.70, desc: 'Steady endurance, optimal fat oxidation' },
            { name: 'Aerobic Cardio (70 - 80%)', min: 0.70, max: 0.80, desc: 'Improves stamina, stroke volume, lung function' },
            { name: 'Anaerobic Threshold (80 - 90%)', min: 0.80, max: 0.90, desc: 'High-intensity intervals, lactate clearing' },
            { name: 'Maximum Effort (90 - 100%)', min: 0.90, max: 1.00, desc: 'Short explosive sprints, maximal VO2 capacity' }
        ];

        thrZoneBody.innerHTML = '';
        zones.forEach(z => {
            const zLow = getBpm(z.min);
            const zHigh = getBpm(z.max);
            const zPulse10 = Math.round(((zLow + zHigh) / 2) / 6);

            const isSelected = targetPct >= z.min && targetPct <= z.max;

            const tr = document.createElement('tr');
            if (isSelected) tr.style.background = '#fff1f2';

            tr.innerHTML = `
                <td><strong style="color: ${isSelected ? '#e11d48' : '#0f172a'};">${z.name}</strong></td>
                <td><strong style="font-family: monospace; color: #0284c7; font-size: 14px;">${zLow} &ndash; ${zHigh} BPM</strong></td>
                <td><strong style="font-family: monospace; color: #059669;">${zPulse10} beats / 10s</strong></td>
                <td><span style="color: #475569; font-size: 12.5px;">${z.desc}</span></td>
            `;
            thrZoneBody.appendChild(tr);
        });
    }

    [thrAge, thrResting, thrMethod].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_fc0fa3e0');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_fc0fa3e0');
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
