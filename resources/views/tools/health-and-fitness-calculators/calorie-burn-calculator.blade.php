@extends('layouts.app', ['title' => 'Calorie Burn Calculator - Calculate Exercise & Activity Calories Burned', 'platforms' => $platforms])

@section('content')
<style>
    .burnCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .burnCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .burnCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .burnCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .burnCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .burnCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .burnTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .burnTabBtn {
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
    .burnTabBtn.active {
        background: #fee2e2;
        color: #dc2626;
    }

    /* Form Grids */
    .burnFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .burnField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .burnField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .burnInput, .burnSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .burnInput:focus, .burnSelect:focus {
        outline: none;
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }

    /* Hero Banner */
    .burnHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBurnBig {
        font-size: 42px;
        font-weight: 900;
        color: #f87171;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .burnStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .burnStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .burnStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .burnStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Food equivalents */
    .burnFoodGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-top: 14px;
    }
    .burnFoodCard {
        background: #fdf4ff;
        border: 1px solid #f0abfc;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
    }
    .burnFoodIcon {
        font-size: 24px;
        margin-bottom: 4px;
    }
    .burnFoodVal {
        font-size: 16px;
        font-weight: 800;
        color: #86198f;
    }
    .burnFoodLbl {
        font-size: 11px;
        font-weight: 600;
        color: #a21caf;
    }

    /* Comparison Table */
    .burnTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .burnTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .burnTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .burnTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .burnProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .burnProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .burnProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .burnProse p {
        margin-bottom: 14px;
    }
    .burnProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .burnProse li {
        margin-bottom: 6px;
    }
</style>

<div class="burnCalcWrap">
    <div class="burnCalcHeader">
        <div class="burnCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
            Metabolic Equivalent of Task (MET) Science
        </div>
        <h1 class="burnCalcTitle">Calorie Burn Calculator</h1>
        <p class="burnCalcSub">Accurately calculate calories burned during workouts, sports, gym sessions, and daily activities based on your body weight, duration, and exercise intensity.</p>
    </div>

    <div class="burnCalcCard">
        <!-- Unit Switcher -->
        <div class="burnTabs">
            <button type="button" class="burnTabBtn active" id="tabMetric" onclick="setUnitMode('metric')">Metric (kg)</button>
            <button type="button" class="burnTabBtn" id="tabImperial" onclick="setUnitMode('imperial')">US Customary (lbs)</button>
        </div>

        <!-- Input Fields -->
        <div class="burnFormGrid">
            <!-- Activity Category Selection -->
            <div class="burnField" style="grid-column: 1 / -1;">
                <label for="activitySelect">Select Activity or Exercise</label>
                <select id="activitySelect" class="burnSelect" onchange="calcBurn()">
                    <optgroup label="Running & Jogging">
                        <option value="7.0">Jogging - 5 mph (8.0 km/h) [MET 7.0]</option>
                        <option value="8.3" selected>Running - 5.2 mph (8.4 km/h) [MET 8.3]</option>
                        <option value="9.8">Running - 6.0 mph (9.7 km/h) [MET 9.8]</option>
                        <option value="11.0">Running - 7.0 mph (11.3 km/h) [MET 11.0]</option>
                        <option value="11.8">Running - 7.5 mph (12.0 km/h) [MET 11.8]</option>
                        <option value="12.8">Running - 8.6 mph (13.8 km/h) [MET 12.8]</option>
                        <option value="14.5">Sprinting / Fast Pace - 10 mph (16 km/h) [MET 14.5]</option>
                    </optgroup>
                    <optgroup label="Gym, Strength & Conditioning">
                        <option value="3.5">Weight Lifting - Light/Moderate Effort [MET 3.5]</option>
                        <option value="6.0">Weight Lifting - Vigorous / Powerlifting [MET 6.0]</option>
                        <option value="8.0">Circuit Training / CrossFit [MET 8.0]</option>
                        <option value="10.0">High-Intensity Interval Training (HIIT) [MET 10.0]</option>
                        <option value="4.5">Calisthenics / Bodyweight Workout [MET 4.5]</option>
                        <option value="12.0">Jumping Rope - Fast / Vigorous [MET 12.0]</option>
                        <option value="8.5">Rowing Machine - Vigorous Effort [MET 8.5]</option>
                        <option value="5.0">Elliptical Trainer - Moderate [MET 5.0]</option>
                        <option value="9.0">Stair Climber / Stairmaster [MET 9.0]</option>
                    </optgroup>
                    <optgroup label="Walking & Hiking">
                        <option value="3.0">Walking - 2.5 mph (4.0 km/h, slow pace) [MET 3.0]</option>
                        <option value="3.8">Walking - 3.0 mph (4.8 km/h, moderate pace) [MET 3.8]</option>
                        <option value="4.5">Walking - 3.5 mph (5.6 km/h, brisk pace) [MET 4.5]</option>
                        <option value="5.0">Walking - 4.0 mph (6.4 km/h, very brisk) [MET 5.0]</option>
                        <option value="6.0">Walking Uphill - 3.5 mph (10% incline) [MET 6.0]</option>
                        <option value="7.3">Hiking / Backpacking with Load [MET 7.3]</option>
                    </optgroup>
                    <optgroup label="Cycling & Biking">
                        <option value="4.0">Cycling - Leisure / Slow (&lt;10 mph) [MET 4.0]</option>
                        <option value="6.8">Cycling - Moderate (10 - 12 mph) [MET 6.8]</option>
                        <option value="8.0">Cycling - Vigorous (12 - 14 mph) [MET 8.0]</option>
                        <option value="10.0">Cycling - Very Fast (14 - 16 mph) [MET 10.0]</option>
                        <option value="12.0">Cycling - Racing / Fast (&gt;16 mph) [MET 12.0]</option>
                        <option value="7.0">Stationary Bike - Moderate Effort [MET 7.0]</option>
                        <option value="10.5">Stationary Bike / Spin Class - Vigorous [MET 10.5]</option>
                        <option value="8.5">Mountain Biking - Trail [MET 8.5]</option>
                    </optgroup>
                    <optgroup label="Swimming & Aquatic">
                        <option value="5.8">Swimming - Leisurely / Laps Slow [MET 5.8]</option>
                        <option value="7.0">Swimming - Freestyle / Laps Moderate [MET 7.0]</option>
                        <option value="9.8">Swimming - Freestyle / Laps Vigorous [MET 9.8]</option>
                        <option value="7.5">Swimming - Breaststroke [MET 7.5]</option>
                        <option value="11.0">Swimming - Butterfly [MET 11.0]</option>
                        <option value="5.3">Water Aerobics [MET 5.3]</option>
                    </optgroup>
                    <optgroup label="Competitive Sports">
                        <option value="8.0">Basketball - Game / Competitive [MET 8.0]</option>
                        <option value="10.0">Soccer / Football - Match [MET 10.0]</option>
                        <option value="7.3">Tennis - Singles [MET 7.3]</option>
                        <option value="5.5">Badminton - Competitive [MET 5.5]</option>
                        <option value="9.0">Boxing - Sparring / In Ring [MET 9.0]</option>
                        <option value="10.0">Martial Arts / Judo / Karate [MET 10.0]</option>
                        <option value="8.0">Rock Climbing / Bouldering [MET 8.0]</option>
                        <option value="2.5">Yoga / Gentle Stretching [MET 2.5]</option>
                        <option value="4.0">Power Yoga / Vinyasa [MET 4.0]</option>
                        <option value="3.0">Pilates [MET 3.0]</option>
                    </optgroup>
                    <optgroup label="Daily Chores & Activities">
                        <option value="2.5">Cooking / Food Preparation [MET 2.5]</option>
                        <option value="3.3">General House Cleaning / Mopping [MET 3.3]</option>
                        <option value="4.0">Gardening / Yard Work [MET 4.0]</option>
                        <option value="5.5">Mowing Lawn (Walk-behind power mower) [MET 5.5]</option>
                        <option value="6.5">Moving Furniture / Heavy Lifting [MET 6.5]</option>
                    </optgroup>
                </select>
            </div>

            <!-- Body Weight -->
            <div class="burnField" id="fieldWeightMetric">
                <label for="weightKg">Your Body Weight (kg)</label>
                <input type="number" id="weightKg" class="burnInput" value="70" min="30" max="300" step="0.5" oninput="calcBurn()">
            </div>

            <div class="burnField" id="fieldWeightImperial" style="display: none;">
                <label for="weightLbs">Your Body Weight (lbs)</label>
                <input type="number" id="weightLbs" class="burnInput" value="154" min="60" max="650" step="0.5" oninput="calcBurn()">
            </div>

            <!-- Duration Inputs -->
            <div class="burnField">
                <label for="durationHours">Duration (Hours)</label>
                <input type="number" id="durationHours" class="burnInput" value="0" min="0" max="24" oninput="calcBurn()">
            </div>

            <div class="burnField">
                <label for="durationMins">Duration (Minutes)</label>
                <input type="number" id="durationMins" class="burnInput" value="45" min="1" max="59" oninput="calcBurn()">
            </div>
        </div>

        <!-- Result Overview -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_93adba4b" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Calorie Burn
            </button>
            <button type="button" id="btnResetTool_93adba4b" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="burnHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Total Estimated Calorie Burn</span>
                    <div class="resBurnBig" id="resTotalCalories">436 kcal</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resActivitySummary">Running - 5.2 mph for 45 minutes</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Burn Intensity (MET)</div>
                    <div style="font-size: 26px; font-weight: 800; color: #f87171;" id="resMetValue">8.3 MET</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resIntensityCategory">Vigorous Intensity</div>
                </div>
            </div>
        </div>

        <!-- Burn Metrics Grid -->
        <div class="burnStatsGrid">
            <div class="burnStatBox">
                <div class="burnStatLbl">Burn Rate / Minute</div>
                <div class="burnStatVal" style="color: #ef4444;" id="resRateMin">9.7 kcal/min</div>
                <div style="font-size: 11.5px; color: #64748b;">Energy expenditure velocity</div>
            </div>
            <div class="burnStatBox">
                <div class="burnStatLbl">Burn Rate / Hour</div>
                <div class="burnStatVal" style="color: #f97316;" id="resRateHour">581 kcal/hr</div>
                <div style="font-size: 11.5px; color: #64748b;">Hourly sustained rate</div>
            </div>
            <div class="burnStatBox">
                <div class="burnStatLbl">Body Fat Equivalent</div>
                <div class="burnStatVal" style="color: #10b981;" id="resFatLoss">56.6 g</div>
                <div style="font-size: 11.5px; color: #64748b;">~7,700 kcal per kg adipose</div>
            </div>
            <div class="burnStatBox">
                <div class="burnStatLbl">Oxygen Consumed</div>
                <div class="burnStatVal" style="color: #0284c7;" id="resOxygen">87.2 L</div>
                <div style="font-size: 11.5px; color: #64748b;">Total VO₂ consumption</div>
            </div>
        </div>

        <!-- Food Equivalence -->
        <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 16px; padding: 20px; margin-bottom: 24px;">
            <div style="font-size: 14px; font-weight: 800; color: #581c87; margin-bottom: 4px;">Energy Equivalence: What Did You Burn Off?</div>
            <div style="font-size: 12.5px; color: #7e22ce;">Equivalent portion sizes for the calories expended in this session:</div>

            <div class="burnFoodGrid">
                <div class="burnFoodCard">
                    <div class="burnFoodIcon">🍕</div>
                    <div class="burnFoodVal" id="foodPizza">1.5 Slices</div>
                    <div class="burnFoodLbl">Pizza (285 kcal/ea)</div>
                </div>
                <div class="burnFoodCard">
                    <div class="burnFoodIcon">🍌</div>
                    <div class="burnFoodVal" id="foodBanana">4.1 Bananas</div>
                    <div class="burnFoodLbl">Banana (105 kcal/ea)</div>
                </div>
                <div class="burnFoodCard">
                    <div class="burnFoodIcon">🍩</div>
                    <div class="burnFoodVal" id="foodDonut">1.7 Donuts</div>
                    <div class="burnFoodLbl">Glazed Donut (250 kcal)</div>
                </div>
                <div class="burnFoodCard">
                    <div class="burnFoodIcon">🥤</div>
                    <div class="burnFoodVal" id="foodSoda">3.1 Cans</div>
                    <div class="burnFoodLbl">Soda 330ml (140 kcal)</div>
                </div>
            </div>
        </div>

        <!-- Comparative Activities Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">How Other Exercises Compare</h3>
        <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Here is how much time you would need to spend on other activities to burn the exact same <span id="compTargetKcal" style="font-weight: 700; color: #0f172a;">436 kcal</span>:</p>
        
        <div style="overflow-x: auto;">
            <table class="burnTable">
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Intensity (MET)</th>
                        <th>Time Needed</th>
                        <th>Burn Rate (per hr)</th>
                    </tr>
                </thead>
                <tbody id="comparisonTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="burnCalcCard burnProse">
        <h2>How Calorie Burn Is Calculated: The Science of METs</h2>
        <p>The standard scientific method for estimating human energy expenditure during physical exercise relies on <strong>Metabolic Equivalent of Task (MET)</strong> values established by the <em>Compendium of Physical Activities</em>. One MET is defined as the rate of energy expenditure while sitting quietly at rest, which equates to approximately <strong>3.5 ml of oxygen per kilogram of body weight per minute</strong> (or ~1 kcal per kg of body weight per hour).</p>

        <h3>1. The Universal Energy Expenditure Formula</h3>
        <p>The total kilocalories burned during any activity is calculated using the following physiological formula:</p>
        <div style="background: #f1f5f9; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 14px; margin-bottom: 16px;">
            Calories Burned = Duration (minutes) &times; [ (MET &times; 3.5 &times; Weight in kg) / 200 ]
        </div>
        <p>Or alternatively expressed on an hourly basis:</p>
        <div style="background: #f1f5f9; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 14px; margin-bottom: 16px;">
            Calories Burned = MET &times; Weight in kg &times; Duration in hours
        </div>

        <h3>2. Activity Intensity Classifications</h3>
        <ul>
            <li><strong>Light Intensity (&lt; 3.0 METs):</strong> Minimal elevation in heart rate and breathing (e.g., slow walking, gentle stretching, casual cooking).</li>
            <li><strong>Moderate Intensity (3.0 – 5.9 METs):</strong> Noticeably increases heart rate while allowing you to comfortably hold a conversation (e.g., brisk walking at 3.5 mph, leisurely cycling, yard work).</li>
            <li><strong>Vigorous Intensity (6.0 – 8.9 METs):</strong> Substantial cardiorespiratory strain where speaking full sentences becomes difficult (e.g., jogging, circuit training, swimming laps, competitive basketball).</li>
            <li><strong>High-Intensity / Sprint (&ge; 9.0 METs):</strong> Near maximal heart rate, high anaerobic lactic contribution, and significant EPOC (e.g., HIIT, fast sprinting, jump roping, competitive soccer).</li>
        </ul>

        <h3>3. What Is EPOC (The Afterburn Effect)?</h3>
        <p>High-intensity workouts (such as HIIT, heavy weight lifting, and sprint intervals) induce <strong>Excess Post-Exercise Oxygen Consumption (EPOC)</strong>. After intense training, your metabolism remains elevated for several hours as the body restores cellular ATP, replenishes muscle glycogen, clears lactate, and repairs micro-trauma, burning an extra 6% to 15% in residual calories post-workout.</p>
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
        calcBurn();
    }

    function calcBurn() {
        const activitySelect = document.getElementById('activitySelect');
        const met = parseFloat(activitySelect.value) || 8.3;
        const activityName = activitySelect.options[activitySelect.selectedIndex].text.split('[')[0].trim();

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

        if (totalMinutes <= 0) {
            document.getElementById('resTotalCalories').textContent = '0 kcal';
            return;
        }

        // Calories Burned = Duration(min) * (MET * 3.5 * weightKg / 200)
        const calPerMin = (met * 3.5 * weightKg) / 200;
        const totalCalories = Math.round(totalMinutes * calPerMin);
        const calPerHour = Math.round(calPerMin * 60);

        // Fat Loss Equivalence (~7700 kcal per 1kg adipose tissue)
        const fatLossGrams = ((totalCalories / 7700) * 1000).toFixed(1);

        // Oxygen Consumed in Liters (MET * 3.5 ml/kg/min * weightKg * totalMinutes / 1000)
        const oxygenLiters = ((met * 3.5 * weightKg * totalMinutes) / 1000).toFixed(1);

        // Intensity label
        let intensityLabel = 'Moderate Intensity';
        if (met < 3.0) intensityLabel = 'Light Intensity';
        else if (met >= 3.0 && met < 6.0) intensityLabel = 'Moderate Intensity';
        else if (met >= 6.0 && met < 9.0) intensityLabel = 'Vigorous Intensity';
        else if (met >= 9.0) intensityLabel = 'High Intensity / Sprint';

        // Update UI
        document.getElementById('resTotalCalories').textContent = `${totalCalories.toLocaleString()} kcal`;
        document.getElementById('resActivitySummary').textContent = `${activityName} for ${totalMinutes} min`;
        document.getElementById('resMetValue').textContent = `${met} MET`;
        document.getElementById('resIntensityCategory').textContent = intensityLabel;

        document.getElementById('resRateMin').textContent = `${calPerMin.toFixed(1)} kcal/min`;
        document.getElementById('resRateHour').textContent = `${calPerHour.toLocaleString()} kcal/hr`;
        document.getElementById('resFatLoss').textContent = `${fatLossGrams} g`;
        document.getElementById('resOxygen').textContent = `${oxygenLiters} L`;

        // Food equivalents
        document.getElementById('foodPizza').textContent = `${(totalCalories / 285).toFixed(1)} Slices`;
        document.getElementById('foodBanana').textContent = `${(totalCalories / 105).toFixed(1)} Bananas`;
        document.getElementById('foodDonut').textContent = `${(totalCalories / 250).toFixed(1)} Donuts`;
        document.getElementById('foodSoda').textContent = `${(totalCalories / 140).toFixed(1)} Cans`;

        document.getElementById('compTargetKcal').textContent = `${totalCalories.toLocaleString()} kcal`;

        // Benchmark comparison table
        const benchmarks = [
            { name: 'Brisk Walking (3.5 mph)', met: 4.5 },
            { name: 'Weight Training (Vigorous)', met: 6.0 },
            { name: 'Moderate Cycling (12-14 mph)', met: 8.0 },
            { name: 'Swimming (Freestyle Laps)', met: 7.0 },
            { name: 'HIIT / Circuit Training', met: 10.0 },
            { name: 'Fast Running (7.5 mph)', met: 11.8 },
            { name: 'Jumping Rope (Vigorous)', met: 12.0 }
        ];

        let tableHtml = '';
        benchmarks.forEach(b => {
            const bCalMin = (b.met * 3.5 * weightKg) / 200;
            const minsNeeded = Math.round(totalCalories / bCalMin);
            const bCalHour = Math.round(bCalMin * 60);

            const displayTime = minsNeeded >= 60 
                ? `${Math.floor(minsNeeded / 60)}h ${minsNeeded % 60}m` 
                : `${minsNeeded} min`;

            tableHtml += `
                <tr>
                    <td><strong>${b.name}</strong></td>
                    <td><span style="background: #f1f5f9; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px; color: #475569;">${b.met} MET</span></td>
                    <td><strong style="color: #0f172a; font-size: 14.5px;">${displayTime}</strong></td>
                    <td>${bCalHour} kcal/hr</td>
                </tr>
            `;
        });

        document.getElementById('comparisonTableBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        calcBurn();
    
    const btnSubmit = document.getElementById('btnSubmitTool_93adba4b');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcBurn();
        });
    }
    const btnReset = document.getElementById('btnResetTool_93adba4b');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcBurn();
        });
    }
});
</script>
@endsection