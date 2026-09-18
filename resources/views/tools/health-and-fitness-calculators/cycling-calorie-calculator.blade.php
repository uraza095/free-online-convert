@extends('layouts.app', ['title' => 'Cycling Calorie Calculator - Outdoor, Stationary & Spin Bike Calories', 'platforms' => $platforms])

@section('content')
<style>
    .cycleCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cycleCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cycleCalcBadge {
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
    .cycleCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cycleCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cycleCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .cycleTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .cycleTabBtn {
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
    .cycleTabBtn.active {
        background: #dcfce7;
        color: #15803d;
    }

    /* Form Grids */
    .cycleFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .cycleField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cycleField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .cycleInput, .cycleSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .cycleInput:focus, .cycleSelect:focus {
        outline: none;
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .cycleHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resCycleBig {
        font-size: 42px;
        font-weight: 900;
        color: #4ade80;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .cycleStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .cycleStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .cycleStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .cycleStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Comparison Table */
    .cycleTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .cycleTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .cycleTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .cycleTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .cycleProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .cycleProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .cycleProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .cycleProse p {
        margin-bottom: 14px;
    }
    .cycleProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .cycleProse li {
        margin-bottom: 6px;
    }
</style>

<div class="cycleCalcWrap">
    <div class="cycleCalcHeader">
        <div class="cycleCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="18.5" cy="17.5" r="3.5"/><path d="M15 6a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-3 11.5L9 9l3-3 3 5 4-1"/></svg>
            Aerodynamic & Metabolic Cycling Science
        </div>
        <h1 class="cycleCalcTitle">Cycling Calorie Calculator</h1>
        <p class="cycleCalcSub">Calculate calories burned cycling outdoors on road or mountain trails, and indoors on stationary spin bikes based on speed, distance, elevation gain, and power output.</p>
    </div>

    <div class="cycleCalcCard">
        <!-- Unit Switcher -->
        <div class="cycleTabs">
            <button type="button" class="cycleTabBtn active" id="tabMetric" onclick="setUnitMode('metric')">Metric (kg, km, km/h)</button>
            <button type="button" class="cycleTabBtn" id="tabImperial" onclick="setUnitMode('imperial')">US Customary (lbs, miles, mph)</button>
        </div>

        <!-- Input Fields -->
        <div class="cycleFormGrid">
            <!-- Cycling Discipline / Activity -->
            <div class="cycleField" style="grid-column: 1 / -1;">
                <label for="cyclingType">Cycling Discipline & Intensity</label>
                <select id="cyclingType" class="cycleSelect" onchange="onTypeChange()">
                    <optgroup label="Outdoor Road & Gravel Cycling">
                        <option value="4.0" data-speed-kmh="15" data-speed-mph="9.3">Leisure Cycling (&lt;10 mph / 16 km/h) [MET 4.0]</option>
                        <option value="6.8" data-speed-kmh="18" data-speed-mph="11.2">Light Effort (10 – 12 mph / 16 – 19 km/h) [MET 6.8]</option>
                        <option value="8.0" data-speed-kmh="21" data-speed-mph="13.0" selected>Moderate Effort (12 – 14 mph / 19 – 22.5 km/h) [MET 8.0]</option>
                        <option value="10.0" data-speed-kmh="24" data-speed-mph="15.0">Vigorous Effort (14 – 16 mph / 22.5 – 25.7 km/h) [MET 10.0]</option>
                        <option value="12.0" data-speed-kmh="28" data-speed-mph="17.5">Fast / Racing Pace (16 – 19 mph / 25.7 – 30.6 km/h) [MET 12.0]</option>
                        <option value="15.8" data-speed-kmh="33" data-speed-mph="20.5">Competitive Racing (&gt;20 mph / &gt;32 km/h) [MET 15.8]</option>
                    </optgroup>
                    <optgroup label="Mountain Biking & Off-Road">
                        <option value="8.5" data-speed-kmh="16" data-speed-mph="10.0">Mountain Biking - General Trail [MET 8.5]</option>
                        <option value="14.0" data-speed-kmh="14" data-speed-mph="8.7">Mountain Biking - Steep Uphill / Technical [MET 14.0]</option>
                        <option value="7.0" data-speed-kmh="15" data-speed-mph="9.3">BMX / Dirt Jump Riding [MET 7.0]</option>
                    </optgroup>
                    <optgroup label="Indoor Stationary & Spin Bikes">
                        <option value="3.5" data-speed-kmh="0" data-speed-mph="0">Stationary Bike - Very Light (50 Watts) [MET 3.5]</option>
                        <option value="5.5" data-speed-kmh="0" data-speed-mph="0">Stationary Bike - Light Effort (100 Watts) [MET 5.5]</option>
                        <option value="7.0" data-speed-kmh="0" data-speed-mph="0">Stationary Bike - Moderate Effort (150 Watts) [MET 7.0]</option>
                        <option value="10.5" data-speed-kmh="0" data-speed-mph="0">Stationary Bike - Vigorous Effort (200 Watts) [MET 10.5]</option>
                        <option value="12.5" data-speed-kmh="0" data-speed-mph="0">Spin Class / High Intensity Indoor Cycling [MET 12.5]</option>
                    </optgroup>
                    <optgroup label="Urban & Commuting">
                        <option value="4.5" data-speed-kmh="16" data-speed-mph="10.0">Casual Commute to Work / School [MET 4.5]</option>
                        <option value="6.0" data-speed-kmh="19" data-speed-mph="12.0">Brisk City Commuting [MET 6.0]</option>
                    </optgroup>
                </select>
            </div>

            <!-- Body Weight -->
            <div class="cycleField" id="fieldWeightMetric">
                <label for="weightKg">Rider Body Weight (kg)</label>
                <input type="number" id="weightKg" class="cycleInput" value="72" min="30" max="300" step="0.5" oninput="calcCycle()">
            </div>

            <div class="cycleField" id="fieldWeightImperial" style="display: none;">
                <label for="weightLbs">Rider Body Weight (lbs)</label>
                <input type="number" id="weightLbs" class="cycleInput" value="158.7" min="60" max="650" step="0.5" oninput="calcCycle()">
            </div>

            <!-- Duration Inputs -->
            <div class="cycleField">
                <label for="durationHours">Duration (Hours)</label>
                <input type="number" id="durationHours" class="cycleInput" value="1" min="0" max="24" oninput="calcCycle()">
            </div>

            <div class="cycleField">
                <label for="durationMins">Duration (Minutes)</label>
                <input type="number" id="durationMins" class="cycleInput" value="15" min="0" max="59" oninput="calcCycle()">
            </div>

            <!-- Elevation Gain (Optional) -->
            <div class="cycleField" id="fieldElevationMetric">
                <label for="elevationM">Elevation Gain (Meters - Optional)</label>
                <input type="number" id="elevationM" class="cycleInput" value="150" min="0" max="5000" step="10" oninput="calcCycle()">
            </div>

            <div class="cycleField" id="fieldElevationImperial" style="display: none;">
                <label for="elevationFt">Elevation Gain (Feet - Optional)</label>
                <input type="number" id="elevationFt" class="cycleInput" value="492" min="0" max="16000" step="50" oninput="calcCycle()">
            </div>
        </div>

        <!-- Result Overview -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_faaaa2a1" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Cycling Calorie
            </button>
            <button type="button" id="btnResetTool_faaaa2a1" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="cycleHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Total Estimated Calories Burned</span>
                    <div class="resCycleBig" id="resTotalCalories">745 kcal</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resRideSummary">1h 15m Moderate Road Cycling (~26.3 km)</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Est. Mechanical Power</div>
                    <div style="font-size: 26px; font-weight: 800; color: #4ade80;" id="resAvgWatts">~165 Watts</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resIntensityBadge">Aerobic Endurance Zone</div>
                </div>
            </div>
        </div>

        <!-- Cycling Metrics Grid -->
        <div class="cycleStatsGrid">
            <div class="cycleStatBox">
                <div class="cycleStatLbl">Hourly Burn Rate</div>
                <div class="cycleStatVal" style="color: #059669;" id="resRateHour">596 kcal/hr</div>
                <div style="font-size: 11.5px; color: #64748b;">Energy expenditure rate</div>
            </div>
            <div class="cycleStatBox">
                <div class="cycleStatLbl">Burn / Distance</div>
                <div class="cycleStatVal" style="color: #0284c7;" id="resRateDist">28.3 kcal/km</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resDistSub">45.6 kcal/mile</div>
            </div>
            <div class="cycleStatBox">
                <div class="cycleStatLbl">Body Fat Equivalent</div>
                <div class="cycleStatVal" style="color: #f59e0b;" id="resFatLoss">96.8 g</div>
                <div style="font-size: 11.5px; color: #64748b;">Adipose energy burned</div>
            </div>
            <div class="cycleStatBox">
                <div class="cycleStatLbl">Hydration Needed</div>
                <div class="cycleStatVal" style="color: #6366f1;" id="resHydration">750 - 1000 ml</div>
                <div style="font-size: 11.5px; color: #64748b;">Electrolyte fluid replenish</div>
            </div>
        </div>

        <!-- Comparative Speeds & Terrains Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Cycling Speed & Intensity Comparison</h3>
        <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Comparison of calories burned per hour for your body weight across different speeds and cycling disciplines:</p>
        
        <div style="overflow-x: auto;">
            <table class="cycleTable">
                <thead>
                    <tr>
                        <th>Discipline & Speed</th>
                        <th>MET Rating</th>
                        <th>Calories / Hour</th>
                        <th>Est. Power (Watts)</th>
                    </tr>
                </thead>
                <tbody id="cyclingTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="cycleCalcCard cycleProse">
        <h2>The Bioenergetics of Cycling: Aerodynamics, Power, and Calorie Burn</h2>
        <p>Cycling is one of the most mechanically efficient and low-impact cardiovascular exercises in human physiology. Calculating the exact caloric expenditure of cycling relies on understanding two primary models: the <strong>Metabolic Equivalent of Task (MET)</strong> approach and the <strong>Mechanical Power Output (Watts)</strong> model.</p>

        <h3>1. Aerodynamic Drag vs Rolling Resistance</h3>
        <p>Unlike running, where energy expenditure scales linearly with distance, cycling energy demands increase exponentially with speed. Above 12 mph (19 km/h), over <strong>80% of rider power is expended overcoming aerodynamic air resistance</strong>. Doubling your speed requires an eight-fold increase in mechanical power output ($P \propto v^3$).</p>

        <h3>2. Power (Watts) to Caloric Burn Conversion</h3>
        <p>In competitive cycling, power meters measure mechanical work directly in kilojoules (kJ). The human body operates at a <strong>Gross Metabolic Efficiency of approximately 21% to 24%</strong> when pedaling a bicycle. Because $1\text{ kcal} \approx 4.184\text{ kJ}$ and efficiency is $\approx 24\%$, the mechanical work in kilojoules almost exactly equals total nutritional calories burned:</p>
        <div style="background: #f1f5f9; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 14px; margin-bottom: 16px;">
            Total kcal Burned &approx; Average Power (Watts) &times; Time (hours) &times; 3.6
        </div>

        <h3>3. Elevation Climbing Energy</h3>
        <p>When riding uphill, the cyclist must overcome gravity to lift their body weight and bicycle mass. Every 100 meters of elevation gain adds approximately <strong>$m \times g \times \Delta h$</strong> in gravitational work (around 20–30 kcal of extra metabolic expenditure per 100m climbed for a typical rider).</p>

        <h3>4. Indoor Stationary vs Outdoor Road Cycling</h3>
        <p>Indoor spin classes and turbo trainers eliminate wind cooling, coasting, and stoplights. As a result, indoor cycling often maintains a continuous, uninterrupted power curve, leading to high metabolic rates and substantial sweat rates that necessitate deliberate electrolyte and fluid replacement.</p>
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
        const metricElevation = document.getElementById('fieldElevationMetric');
        const imperialElevation = document.getElementById('fieldElevationImperial');

        if (mode === 'metric') {
            tabMetric.classList.add('active');
            tabImperial.classList.remove('active');
            metricWeight.style.display = 'flex';
            imperialWeight.style.display = 'none';
            metricElevation.style.display = 'flex';
            imperialElevation.style.display = 'none';

            const lbs = parseFloat(document.getElementById('weightLbs').value) || 158.7;
            document.getElementById('weightKg').value = (lbs * 0.45359237).toFixed(1);

            const elevFt = parseFloat(document.getElementById('elevationFt').value) || 0;
            document.getElementById('elevationM').value = Math.round(elevFt * 0.3048);
        } else {
            tabImperial.classList.add('active');
            tabMetric.classList.remove('active');
            metricWeight.style.display = 'none';
            imperialWeight.style.display = 'flex';
            metricElevation.style.display = 'none';
            imperialElevation.style.display = 'flex';

            const kg = parseFloat(document.getElementById('weightKg').value) || 72;
            document.getElementById('weightLbs').value = (kg * 2.20462).toFixed(1);

            const elevM = parseFloat(document.getElementById('elevationM').value) || 0;
            document.getElementById('elevationFt').value = Math.round(elevM * 3.28084);
        }
        calcCycle();
    }

    function onTypeChange() {
        calcCycle();
    }

    function calcCycle() {
        const typeSelect = document.getElementById('cyclingType');
        const selectedOption = typeSelect.options[typeSelect.selectedIndex];
        const met = parseFloat(selectedOption.value) || 8.0;
        const speedKmh = parseFloat(selectedOption.getAttribute('data-speed-kmh')) || 21;
        const speedMph = parseFloat(selectedOption.getAttribute('data-speed-mph')) || 13;
        const activityName = selectedOption.text.split('[')[0].trim();

        let weightKg = 72;
        let elevationGainM = 150;

        if (currentUnit === 'metric') {
            weightKg = parseFloat(document.getElementById('weightKg').value) || 72;
            elevationGainM = parseFloat(document.getElementById('elevationM').value) || 0;
        } else {
            const lbs = parseFloat(document.getElementById('weightLbs').value) || 158.7;
            weightKg = lbs * 0.45359237;
            const elevFt = parseFloat(document.getElementById('elevationFt').value) || 0;
            elevationGainM = elevFt * 0.3048;
        }

        const hours = parseFloat(document.getElementById('durationHours').value) || 0;
        const mins = parseFloat(document.getElementById('durationMins').value) || 0;
        const totalMinutes = (hours * 60) + mins;
        const totalHours = totalMinutes / 60;

        if (totalMinutes <= 0) {
            document.getElementById('resTotalCalories').textContent = '0 kcal';
            return;
        }

        // Base MET Calorie Burn = Duration(min) * (MET * 3.5 * weightKg / 200)
        const baseCalPerMin = (met * 3.5 * weightKg) / 200;
        let totalCalories = totalMinutes * baseCalPerMin;

        // Extra climbing metabolic work: (Weight * 9.81 * ElevationM) / (4184 * 0.22 efficiency)
        if (elevationGainM > 0) {
            const climbingWorkKcal = ( (weightKg + 10) * 9.81 * elevationGainM ) / (4184 * 0.22);
            totalCalories += climbingWorkKcal;
        }

        totalCalories = Math.round(totalCalories);
        const calPerHour = Math.round(totalCalories / totalHours);

        // Estimated Distance
        let distanceKm = (speedKmh * totalHours).toFixed(1);
        let distanceMiles = (speedMph * totalHours).toFixed(1);

        let distanceSummary = '';
        if (speedKmh > 0) {
            distanceSummary = currentUnit === 'metric' ? ` (~${distanceKm} km)` : ` (~${distanceMiles} mi)`;
        }

        // Mechanical power estimate (Watts = kcal / (hours * 3.6))
        const estimatedWatts = Math.round(calPerHour / 3.6);

        // Burn rate per distance
        let calPerKm = speedKmh > 0 ? (totalCalories / (speedKmh * totalHours)).toFixed(1) : '-';
        let calPerMile = speedMph > 0 ? (totalCalories / (speedMph * totalHours)).toFixed(1) : '-';

        // Fat Loss Equivalence (~7700 kcal per kg adipose)
        const fatLossGrams = ((totalCalories / 7700) * 1000).toFixed(1);

        // Hydration estimate (500 - 800ml per hour of cycling)
        const minFluid = Math.round(totalHours * 500);
        const maxFluid = Math.round(totalHours * 850);

        // Intensity Zone
        let zoneLabel = 'Endurance Zone (Z2)';
        if (met < 5.0) zoneLabel = 'Active Recovery (Z1)';
        else if (met >= 5.0 && met < 7.5) zoneLabel = 'Aerobic Endurance (Z2)';
        else if (met >= 7.5 && met < 10.0) zoneLabel = 'Tempo / Sweet Spot (Z3)';
        else if (met >= 10.0 && met < 13.0) zoneLabel = 'Threshold / VO2 Max (Z4/Z5)';
        else if (met >= 13.0) zoneLabel = 'Anaerobic / Sprint (Z6/Z7)';

        // Update UI
        document.getElementById('resTotalCalories').textContent = `${totalCalories.toLocaleString()} kcal`;
        const durDisplay = hours > 0 ? `${hours}h ${mins}m` : `${mins}m`;
        document.getElementById('resRideSummary').textContent = `${durDisplay} ${activityName}${distanceSummary}`;
        document.getElementById('resAvgWatts').textContent = `~${estimatedWatts} Watts`;
        document.getElementById('resIntensityBadge').textContent = zoneLabel;

        document.getElementById('resRateHour').textContent = `${calPerHour.toLocaleString()} kcal/hr`;
        if (currentUnit === 'metric') {
            document.getElementById('resRateDist').textContent = `${calPerKm} kcal/km`;
            document.getElementById('resDistSub').textContent = `${calPerMile} kcal/mile`;
        } else {
            document.getElementById('resRateDist').textContent = `${calPerMile} kcal/mi`;
            document.getElementById('resDistSub').textContent = `${calPerKm} kcal/km`;
        }

        document.getElementById('resFatLoss').textContent = `${fatLossGrams} g`;
        document.getElementById('resHydration').textContent = currentUnit === 'metric' 
            ? `${minFluid} - ${maxFluid} ml` 
            : `${Math.round(minFluid * 0.0338)} - ${Math.round(maxFluid * 0.0338)} fl oz`;

        // Speeds comparison table
        const benchmarks = [
            { name: 'Leisure Cycling (<10 mph / 16 km/h)', met: 4.0 },
            { name: 'Light Effort (10 – 12 mph / 16 – 19 km/h)', met: 6.8 },
            { name: 'Moderate Road (12 – 14 mph / 19 – 22.5 km/h)', met: 8.0 },
            { name: 'Vigorous Effort (14 – 16 mph / 22.5 – 25.7 km/h)', met: 10.0 },
            { name: 'Fast Racing (16 – 19 mph / 25.7 – 30.6 km/h)', met: 12.0 },
            { name: 'Competitive Pro (>20 mph / >32 km/h)', met: 15.8 },
            { name: 'Mountain Biking (Technical Trail)', met: 8.5 },
            { name: 'Stationary Spin Class (Vigorous)', met: 10.5 }
        ];

        let tableHtml = '';
        benchmarks.forEach(b => {
            const bKcalHr = Math.round(b.met * weightKg);
            const bWatts = Math.round(bKcalHr / 3.6);
            tableHtml += `
                <tr>
                    <td><strong>${b.name}</strong></td>
                    <td><span style="background: #f1f5f9; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px; color: #475569;">${b.met} MET</span></td>
                    <td><strong style="color: #059669; font-size: 14.5px;">${bKcalHr} kcal</strong></td>
                    <td>~${bWatts} W</td>
                </tr>
            `;
        });

        document.getElementById('cyclingTableBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        calcCycle();
    
    const btnSubmit = document.getElementById('btnSubmitTool_faaaa2a1');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcCycle();
        });
    }
    const btnReset = document.getElementById('btnResetTool_faaaa2a1');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcCycle();
        });
    }
});
</script>
@endsection