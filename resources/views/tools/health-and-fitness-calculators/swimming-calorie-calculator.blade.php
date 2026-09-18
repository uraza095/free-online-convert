@extends('layouts.app', ['title' => 'Swimming Calorie Calculator - Freestyle, Breaststroke, Butterfly & Laps', 'platforms' => $platforms])

@section('content')
<style>
    .swimCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .swimCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .swimCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .swimCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .swimCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .swimCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .swimTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .swimTabBtn {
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
    .swimTabBtn.active {
        background: #e0f2fe;
        color: #0369a1;
    }

    /* Form Grids */
    .swimFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .swimField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .swimField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .swimInput, .swimSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .swimInput:focus, .swimSelect:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
    }

    /* Hero Banner */
    .swimHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSwimBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .swimStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .swimStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .swimStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .swimStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Comparison Table */
    .swimTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .swimTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .swimTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .swimTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .swimProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .swimProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .swimProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .swimProse p {
        margin-bottom: 14px;
    }
    .swimProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .swimProse li {
        margin-bottom: 6px;
    }
</style>

<div class="swimCalcWrap">
    <div class="swimCalcHeader">
        <div class="swimCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 12h20M2 18h20M2 6h20"/></svg>
            Hydrodynamic Aquatic Bioenergetics
        </div>
        <h1 class="swimCalcTitle">Swimming Calorie Calculator</h1>
        <p class="swimCalcSub">Calculate calories burned swimming laps across all strokes (freestyle, breaststroke, backstroke, butterfly), open water, or aquatic fitness based on body weight and duration.</p>
    </div>

    <div class="swimCalcCard">
        <!-- Unit Switcher -->
        <div class="swimTabs">
            <button type="button" class="swimTabBtn active" id="tabMetric" onclick="setUnitMode('metric')">Metric (kg, meters)</button>
            <button type="button" class="swimTabBtn" id="tabImperial" onclick="setUnitMode('imperial')">US Customary (lbs, yards)</button>
        </div>

        <!-- Input Fields -->
        <div class="swimFormGrid">
            <!-- Stroke / Aquatic Discipline -->
            <div class="swimField" style="grid-column: 1 / -1;">
                <label for="swimStroke">Swimming Stroke & Intensity</label>
                <select id="swimStroke" class="swimSelect" onchange="calcSwim()">
                    <optgroup label="Freestyle / Front Crawl">
                        <option value="5.8" data-speed="40">Freestyle - Slow / Leisure Pace (~40 m/min) [MET 5.8]</option>
                        <option value="7.0" data-speed="55" selected>Freestyle - Moderate / Lap Swimming (~55 m/min) [MET 7.0]</option>
                        <option value="9.8" data-speed="75">Freestyle - Fast / Vigorous Effort (~75 m/min) [MET 9.8]</option>
                    </optgroup>
                    <optgroup label="Breaststroke">
                        <option value="5.3" data-speed="35">Breaststroke - Recreational / Moderate Effort [MET 5.3]</option>
                        <option value="10.3" data-speed="55">Breaststroke - Fast / Vigorous Lap Swimming [MET 10.3]</option>
                    </optgroup>
                    <optgroup label="Backstroke">
                        <option value="4.8" data-speed="35">Backstroke - Recreational / Moderate Effort [MET 4.8]</option>
                        <option value="9.5" data-speed="60">Backstroke - Fast / Vigorous Training [MET 9.5]</option>
                    </optgroup>
                    <optgroup label="Butterfly & Specialized">
                        <option value="13.8" data-speed="70">Butterfly Stroke - Competition / Vigorous [MET 13.8]</option>
                        <option value="7.0" data-speed="35">Sidestroke - Moderate Effort [MET 7.0]</option>
                        <option value="3.5" data-speed="0">Treading Water - Moderate Effort [MET 3.5]</option>
                        <option value="9.8" data-speed="0">Treading Water - Vigorous / Water Polo [MET 9.8]</option>
                        <option value="5.3" data-speed="0">Water Aerobics / Water Calisthenics [MET 5.3]</option>
                        <option value="8.0" data-speed="45">Open Water Swimming (Ocean / Lake) [MET 8.0]</option>
                    </optgroup>
                </select>
            </div>

            <!-- Body Weight -->
            <div class="swimField" id="fieldWeightMetric">
                <label for="weightKg">Body Weight (kg)</label>
                <input type="number" id="weightKg" class="swimInput" value="70" min="30" max="300" step="0.5" oninput="calcSwim()">
            </div>

            <div class="swimField" id="fieldWeightImperial" style="display: none;">
                <label for="weightLbs">Body Weight (lbs)</label>
                <input type="number" id="weightLbs" class="swimInput" value="154" min="60" max="650" step="0.5" oninput="calcSwim()">
            </div>

            <!-- Duration Inputs -->
            <div class="swimField">
                <label for="durationHours">Duration (Hours)</label>
                <input type="number" id="durationHours" class="swimInput" value="0" min="0" max="24" oninput="calcSwim()">
            </div>

            <div class="swimField">
                <label for="durationMins">Duration (Minutes)</label>
                <input type="number" id="durationMins" class="swimInput" value="45" min="1" max="59" oninput="calcSwim()">
            </div>

            <!-- Pool Length Preset -->
            <div class="swimField">
                <label for="poolSize">Pool Size / Setup</label>
                <select id="poolSize" class="swimSelect" onchange="calcSwim()">
                    <option value="25" selected>25 Meter Short Course</option>
                    <option value="50">50 Meter Olympic Pool</option>
                    <option value="22.86">25 Yard Pool</option>
                    <option value="0">Open Water / Lake / Ocean</option>
                </select>
            </div>
        </div>

        <!-- Result Overview -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_cc2e2097" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Swimming Calorie
            </button>
            <button type="button" id="btnResetTool_cc2e2097" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="swimHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Total Estimated Calorie Burn</span>
                    <div class="resSwimBig" id="resTotalCalories">368 kcal</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resSwimSummary">45 min Moderate Freestyle (~2,475 meters)</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Est. Distance & Laps</div>
                    <div style="font-size: 26px; font-weight: 800; color: #38bdf8;" id="resLapsCount">~99 Laps (25m)</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resPaceSummary">Pace: 1:49 / 100m</div>
                </div>
            </div>
        </div>

        <!-- Aquatic Metrics Grid -->
        <div class="swimStatsGrid">
            <div class="swimStatBox">
                <div class="swimStatLbl">Hourly Burn Rate</div>
                <div class="swimStatVal" style="color: #0284c7;" id="resRateHour">490 kcal/hr</div>
                <div style="font-size: 11.5px; color: #64748b;">Energy expenditure rate</div>
            </div>
            <div class="swimStatBox">
                <div class="swimStatLbl">Burn / 100m Lap</div>
                <div class="swimStatVal" style="color: #059669;" id="resRateLap">14.8 kcal</div>
                <div style="font-size: 11.5px; color: #64748b;">Energy per 100m interval</div>
            </div>
            <div class="swimStatBox">
                <div class="swimStatLbl">Fat Loss Equivalent</div>
                <div class="swimStatVal" style="color: #f59e0b;" id="resFatLoss">47.7 g</div>
                <div style="font-size: 11.5px; color: #64748b;">Adipose energy burned</div>
            </div>
            <div class="swimStatBox">
                <div class="swimStatLbl">Hydration Needs</div>
                <div class="swimStatVal" style="color: #6366f1;" id="resHydration">400 - 600 ml</div>
                <div style="font-size: 11.5px; color: #64748b;">Post-swim fluid replacement</div>
            </div>
        </div>

        <!-- Comparative Strokes Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Calorie Burn by Swimming Stroke</h3>
        <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Comparison of calories burned per hour for your body weight across the four primary competitive strokes:</p>
        
        <div style="overflow-x: auto;">
            <table class="swimTable">
                <thead>
                    <tr>
                        <th>Swimming Stroke</th>
                        <th>Intensity & MET</th>
                        <th>Calories / Hour</th>
                        <th>Muscular Focus</th>
                    </tr>
                </thead>
                <tbody id="strokeTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="swimCalcCard swimProse">
        <h2>The Hydrodynamics and Bioenergetics of Swimming</h2>
        <p>Swimming is widely regarded by exercise physiologists as one of the most complete full-body cardiovascular workouts. Water is approximately <strong>800 times denser than air</strong>, which means every stroke and kick engages opposing muscle groups against continuous fluid drag without any joint impact.</p>

        <h3>1. Hydrodynamic Drag and Energy Demand</h3>
        <p>In water, resistance increases exponentially with speed ($F_d = \frac{1}{2} \rho v^2 C_d A$). Swimmers must exert enormous metabolic energy to maintain horizontal body buoyancy and streamline against drag forces. This makes vigorous swimming (especially butterfly and sprint freestyle) burn calories faster than almost any terrestrial cardiovascular activity.</p>

        <h3>2. Stroke-by-Stroke Caloric Comparison</h3>
        <ul>
            <li><strong>Butterfly Stroke (MET 13.8):</strong> The most metabolically demanding stroke. It demands explosive simultaneous upper-body propulsion, core undulation (dolphin kick), and continuous hip drive, burning upwards of 700–900+ kcal per hour.</li>
            <li><strong>Breaststroke (MET 5.3 – 10.3):</strong> Highly engaging for the adductors, hamstrings, and pectoral muscles. Recreational breaststroke is steady-state, while competitive high-tempo breaststroke rivals butterfly in peak power demand.</li>
            <li><strong>Freestyle / Front Crawl (MET 5.8 – 9.8):</strong> The most mechanically streamlined stroke. It allows swimmers to maintain high speeds with efficient continuous aerobic energy turnover.</li>
            <li><strong>Backstroke (MET 4.8 – 9.5):</strong> Excellent for opening up the anterior shoulder capsule and strengthening the posterior chain (rhomboids, latissimus dorsi, and glutes) while avoiding underwater exhalation constraints.</li>
        </ul>

        <h3>3. Post-Swim Appetite and Thermoregulation</h3>
        <p>Many swimmers experience heightened post-workout hunger (often termed "swimmer's appetite"). Research shows this is triggered by <strong>body cooling in water temperatures below thermal neutrality (approx. 33°C / 91°F)</strong>, which stimulates orexigenic hormones like ghrelin as the body attempts to restore thermal equilibrium.</p>
    </div>
</div>

<script>
    let currentUnit = 'metric';

    function setUnitMode(mode) {
        currentUnit = mode;
        const tabMetric = document.getElementById('tabMetric');
        const tabImperial = document.getElementById('tabImperial');
        const metricWeight = document.getElementById('fieldWeightMetric');
        const imperialWeight = document.getElementById('fieldWeightImperial');

        if (mode === 'metric') {
            tabMetric.classList.add('active');
            tabImperial.classList.remove('active');
            metricWeight.style.display = 'flex';
            imperialWeight.style.display = 'none';

            const lbs = parseFloat(document.getElementById('weightLbs').value) || 154;
            document.getElementById('weightKg').value = (lbs * 0.45359237).toFixed(1);
        } else {
            tabImperial.classList.add('active');
            tabMetric.classList.remove('active');
            metricWeight.style.display = 'none';
            imperialWeight.style.display = 'flex';

            const kg = parseFloat(document.getElementById('weightKg').value) || 70;
            document.getElementById('weightLbs').value = (kg * 2.20462).toFixed(1);
        }
        calcSwim();
    }

    function calcSwim() {
        const strokeSelect = document.getElementById('swimStroke');
        const selectedOption = strokeSelect.options[strokeSelect.selectedIndex];
        const met = parseFloat(selectedOption.value) || 7.0;
        const speedMpm = parseFloat(selectedOption.getAttribute('data-speed')) || 55;
        const activityName = selectedOption.text.split('[')[0].trim();

        const poolLength = parseFloat(document.getElementById('poolSize').value) || 25;

        let weightKg = 70;
        if (currentUnit === 'metric') {
            weightKg = parseFloat(document.getElementById('weightKg').value) || 70;
        } else {
            const lbs = parseFloat(document.getElementById('weightLbs').value) || 154;
            weightKg = lbs * 0.45359237;
        }

        const hours = parseFloat(document.getElementById('durationHours').value) || 0;
        const mins = parseFloat(document.getElementById('durationMins').value) || 0;
        const totalMinutes = (hours * 60) + mins;
        const totalHours = totalMinutes / 60;

        if (totalMinutes <= 0) {
            document.getElementById('resTotalCalories').textContent = '0 kcal';
            return;
        }

        // Calories Burned = Duration(min) * (MET * 3.5 * weightKg / 200)
        const calPerMin = (met * 3.5 * weightKg) / 200;
        const totalCalories = Math.round(totalMinutes * calPerMin);
        const calPerHour = Math.round(calPerMin * 60);

        // Distance & Laps estimate
        const totalMeters = Math.round(speedMpm * totalMinutes);
        const totalYards = Math.round(totalMeters * 1.09361);

        let lapsText = '-';
        if (poolLength > 0 && speedMpm > 0) {
            const laps = Math.round(totalMeters / poolLength);
            lapsText = `~${laps} Laps (${poolLength == 22.86 ? '25yd' : Math.round(poolLength) + 'm'})`;
        } else if (speedMpm > 0) {
            lapsText = currentUnit === 'metric' ? `~${totalMeters} m` : `~${totalYards} yds`;
        } else {
            lapsText = 'Stationary Drills';
        }

        // Pace per 100m
        let paceText = 'Pace: -';
        if (speedMpm > 0) {
            const secPer100m = Math.round( (100 / speedMpm) * 60 );
            const pMin = Math.floor(secPer100m / 60);
            const pSec = secPer100m % 60;
            paceText = `Pace: ${pMin}:${pSec < 10 ? '0' : ''}${pSec} / 100m`;
        }

        // Lap Burn (per 100m)
        const calPer100m = speedMpm > 0 ? ((totalCalories / totalMeters) * 100).toFixed(1) : '-';

        // Fat Loss Equivalence (~7700 kcal per kg adipose)
        const fatLossGrams = ((totalCalories / 7700) * 1000).toFixed(1);

        // Hydration estimate (400 - 650ml per hour)
        const minFluid = Math.round(totalHours * 400);
        const maxFluid = Math.round(totalHours * 650);

        // Update UI
        document.getElementById('resTotalCalories').textContent = `${totalCalories.toLocaleString()} kcal`;
        const durDisplay = hours > 0 ? `${hours}h ${mins}m` : `${mins}m`;
        const distDisplay = speedMpm > 0 ? (currentUnit === 'metric' ? ` (~${totalMeters.toLocaleString()} m)` : ` (~${totalYards.toLocaleString()} yd)`) : '';
        document.getElementById('resSwimSummary').textContent = `${durDisplay} ${activityName}${distDisplay}`;

        document.getElementById('resLapsCount').textContent = lapsText;
        document.getElementById('resPaceSummary').textContent = paceText;

        document.getElementById('resRateHour').textContent = `${calPerHour.toLocaleString()} kcal/hr`;
        document.getElementById('resRateLap').textContent = speedMpm > 0 ? `${calPer100m} kcal` : '-';
        document.getElementById('resFatLoss').textContent = `${fatLossGrams} g`;
        document.getElementById('resHydration').textContent = currentUnit === 'metric'
            ? `${minFluid} - ${maxFluid} ml`
            : `${Math.round(minFluid * 0.0338)} - ${Math.round(maxFluid * 0.0338)} fl oz`;

        // Strokes Benchmark comparison table
        const benchmarks = [
            { name: 'Freestyle (Moderate Lap Pace)', met: 7.0, focus: 'Lats, Shoulders, Full Core & Aerobic Capacity' },
            { name: 'Freestyle (Fast / Vigorous)', met: 9.8, focus: 'Deltoids, Triceps, VO2 Max & High Tempo' },
            { name: 'Breaststroke (Recreational)', met: 5.3, focus: 'Inner Thighs (Adductors), Chest & Calves' },
            { name: 'Breaststroke (Vigorous Lap)', met: 10.3, focus: 'Pectorals, Hip Flexors, Glutes & Adductors' },
            { name: 'Backstroke (Moderate)', met: 4.8, focus: 'Rhomboids, Posterior Deltoid & Spinal Erectors' },
            { name: 'Backstroke (Vigorous)', met: 9.5, focus: 'Upper Back, Glutes, Hamstrings & Flutter Kick' },
            { name: 'Butterfly Stroke (Vigorous)', met: 13.8, focus: 'Explosive Lats, Core Undulation, Traps & Glutes' },
            { name: 'Water Aerobics / Aqua Fitness', met: 5.3, focus: 'Low Impact Joint Mobility & Core Stability' }
        ];

        let tableHtml = '';
        benchmarks.forEach(b => {
            const bKcalHr = Math.round(b.met * weightKg);
            tableHtml += `
                <tr>
                    <td><strong>${b.name}</strong></td>
                    <td><span style="background: #f1f5f9; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px; color: #475569;">${b.met} MET</span></td>
                    <td><strong style="color: #0284c7; font-size: 14.5px;">${bKcalHr} kcal</strong></td>
                    <td><span style="font-size: 12.5px; color: #64748b;">${b.focus}</span></td>
                </tr>
            `;
        });

        document.getElementById('strokeTableBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        calcSwim();
    
    const btnSubmit = document.getElementById('btnSubmitTool_cc2e2097');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcSwim();
        });
    }
    const btnReset = document.getElementById('btnResetTool_cc2e2097');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcSwim();
        });
    }
});
</script>
@endsection