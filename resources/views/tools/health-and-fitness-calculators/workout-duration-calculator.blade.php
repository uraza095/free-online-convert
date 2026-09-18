@extends('layouts.app', ['title' => 'Workout Duration Calculator - Strength, Sets, Reps & HIIT Timing', 'platforms' => $platforms])

@section('content')
<style>
    .workDurWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .workDurHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .workDurBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .workDurTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .workDurSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .workDurCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Primary Mode Tabs */
    .workDurTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .workDurTabBtn {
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
    .workDurTabBtn.active {
        background: #e0e7ff;
        color: #4338ca;
    }

    /* Form Grids */
    .workDurFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .workDurField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .workDurField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .workDurInput, .workDurSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .workDurInput:focus, .workDurSelect:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    /* Preset Buttons */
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
    .workDurHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resDurBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Progress visual bar */
    .durProgressBar {
        display: flex;
        height: 14px;
        border-radius: 99px;
        overflow: hidden;
        margin: 16px 0 8px 0;
        background: #334155;
    }
    .durSegmentWarm { background: #f59e0b; }
    .durSegmentWork { background: #10b981; }
    .durSegmentRest { background: #6366f1; }
    .durSegmentTrans { background: #a855f7; }
    .durSegmentCool { background: #06b6d4; }

    .durLegend {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 8px;
    }
    .durLegendItem {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .durDot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    /* Metrics Grid */
    .workDurStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .workDurStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .workDurStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .workDurStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Table */
    .workDurTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .workDurTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .workDurTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .workDurTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .workDurProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .workDurProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .workDurProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .workDurProse p {
        margin-bottom: 14px;
    }
    .workDurProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .workDurProse li {
        margin-bottom: 6px;
    }
</style>

<div class="workDurWrap">
    <div class="workDurHeader">
        <div class="workDurBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Strength & Conditioning Periodization
        </div>
        <h1 class="workDurTitle">Workout Duration Calculator</h1>
        <p class="workDurSub">Accurately calculate your total gym workout time, lifting volume, rest intervals, time under tension (TUT), or HIIT circuit timings.</p>
    </div>

    <div class="workDurCard">
        <!-- Mode Tabs -->
        <div class="workDurTabs">
            <button type="button" class="workDurTabBtn active" id="tabModeStrength" onclick="setMode('strength')">Strength & Weightlifting</button>
            <button type="button" class="workDurTabBtn" id="tabModeHiit" onclick="setMode('hiit')">Circuit & HIIT / Interval</button>
            <button type="button" class="workDurTabBtn" id="tabModeCalorie" onclick="setMode('calorie')">Calorie Goal Solver</button>
        </div>

        <!-- STRENGTH MODE INPUTS -->
        <div id="sectionStrength" class="workDurFormGrid">
            <div class="workDurField">
                <label for="strExercises">Number of Exercises</label>
                <input type="number" id="strExercises" class="workDurInput" value="5" min="1" max="25" oninput="calcStrength()">
                <div class="presetChips">
                    <button type="button" class="presetChip" onclick="setStrPreset(4, 4, 150, 40)">Powerlifting (4 ex)</button>
                    <button type="button" class="presetChip" onclick="setStrPreset(6, 3, 90, 35)">Hypertrophy (6 ex)</button>
                    <button type="button" class="presetChip" onclick="setStrPreset(8, 3, 60, 30)">Full Body (8 ex)</button>
                </div>
            </div>

            <div class="workDurField">
                <label for="strSets">Sets per Exercise (Avg)</label>
                <input type="number" id="strSets" class="workDurInput" value="3" min="1" max="10" oninput="calcStrength()">
            </div>

            <div class="workDurField">
                <label for="strSetDuration">Time per Set (Seconds)</label>
                <input type="number" id="strSetDuration" class="workDurInput" value="35" min="5" max="180" step="5" oninput="calcStrength()">
                <div style="font-size: 11.5px; color: #64748b;">~8-12 reps with 3s tempo = 35s</div>
            </div>

            <div class="workDurField">
                <label for="strRest">Rest Between Sets (Seconds)</label>
                <input type="number" id="strRest" class="workDurInput" value="90" min="15" max="600" step="15" oninput="calcStrength()">
                <div class="presetChips">
                    <button type="button" class="presetChip" onclick="setStrRest(60)">60s</button>
                    <button type="button" class="presetChip" onclick="setStrRest(90)">90s</button>
                    <button type="button" class="presetChip" onclick="setStrRest(120)">2m</button>
                    <button type="button" class="presetChip" onclick="setStrRest(180)">3m</button>
                </div>
            </div>

            <div class="workDurField">
                <label for="strTransition">Exercise Transition (Minutes)</label>
                <input type="number" id="strTransition" class="workDurInput" value="2" min="0" max="15" oninput="calcStrength()">
                <div style="font-size: 11.5px; color: #64748b;">Reracking weights, moving equipment</div>
            </div>

            <div class="workDurField">
                <label for="strWarmup">Warm-up (Minutes)</label>
                <input type="number" id="strWarmup" class="workDurInput" value="8" min="0" max="60" oninput="calcStrength()">
            </div>

            <div class="workDurField">
                <label for="strCooldown">Cool-down & Stretch (Minutes)</label>
                <input type="number" id="strCooldown" class="workDurInput" value="5" min="0" max="60" oninput="calcStrength()">
            </div>
        </div>

        <!-- HIIT MODE INPUTS (Hidden by default) -->
        <div id="sectionHiit" class="workDurFormGrid" style="display: none;">
            <div class="workDurField">
                <label for="hiitRounds">Number of Rounds / Cycles</label>
                <input type="number" id="hiitRounds" class="workDurInput" value="4" min="1" max="20" oninput="calcHiit()">
                <div class="presetChips">
                    <button type="button" class="presetChip" onclick="setHiitPreset(8, 1, 20, 10, 0)">Tabata Protocol</button>
                    <button type="button" class="presetChip" onclick="setHiitPreset(4, 6, 40, 20, 60)">Classic Circuit (4x6)</button>
                    <button type="button" class="presetChip" onclick="setHiitPreset(5, 5, 45, 15, 90)">EMOM / Bootcamp</button>
                </div>
            </div>

            <div class="workDurField">
                <label for="hiitStations">Stations / Exercises per Round</label>
                <input type="number" id="hiitStations" class="workDurInput" value="6" min="1" max="20" oninput="calcHiit()">
            </div>

            <div class="workDurField">
                <label for="hiitWorkSec">Work Interval (Seconds)</label>
                <input type="number" id="hiitWorkSec" class="workDurInput" value="40" min="5" max="300" step="5" oninput="calcHiit()">
            </div>

            <div class="workDurField">
                <label for="hiitRestSec">Rest Interval (Seconds)</label>
                <input type="number" id="hiitRestSec" class="workDurInput" value="20" min="0" max="300" step="5" oninput="calcHiit()">
            </div>

            <div class="workDurField">
                <label for="hiitRoundRestSec">Rest Between Rounds (Seconds)</label>
                <input type="number" id="hiitRoundRestSec" class="workDurInput" value="60" min="0" max="600" step="15" oninput="calcHiit()">
            </div>

            <div class="workDurField">
                <label for="hiitWarmup">Warm-up (Minutes)</label>
                <input type="number" id="hiitWarmup" class="workDurInput" value="5" min="0" max="30" oninput="calcHiit()">
            </div>

            <div class="workDurField">
                <label for="hiitCooldown">Cool-down (Minutes)</label>
                <input type="number" id="hiitCooldown" class="workDurInput" value="5" min="0" max="30" oninput="calcHiit()">
            </div>
        </div>

        <!-- CALORIE SOLVER INPUTS (Hidden by default) -->
        <div id="sectionCalorie" class="workDurFormGrid" style="display: none;">
            <div class="workDurField">
                <label for="targetCalories">Target Calories to Burn (kcal)</label>
                <input type="number" id="targetCalories" class="workDurInput" value="400" min="50" max="3000" step="25" oninput="calcCalorieSolver()">
            </div>

            <div class="workDurField">
                <label for="calBodyWeight">Your Body Weight (kg)</label>
                <input type="number" id="calBodyWeight" class="workDurInput" value="70" min="30" max="250" oninput="calcCalorieSolver()">
            </div>

            <div class="workDurField" style="grid-column: span 2;">
                <label for="calActivity">Workout Style / Intensity</label>
                <select id="calActivity" class="workDurSelect" onchange="calcCalorieSolver()">
                    <option value="6.0" selected>Moderate Weightlifting / Bodybuilding [MET 6.0]</option>
                    <option value="8.0">High-Intensity Circuit / CrossFit [MET 8.0]</option>
                    <option value="10.0">HIIT / Sprints [MET 10.0]</option>
                    <option value="7.0">Stationary Cycling / Moderate Cardio [MET 7.0]</option>
                    <option value="9.8">Running / Jogging (6 mph) [MET 9.8]</option>
                    <option value="4.0">Brisk Walking / Incline Treadmill [MET 4.0]</option>
                </select>
            </div>
        </div>

        <!-- Hero Results Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_632c1805" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Workout Duration
            </button>
            <button type="button" id="btnResetTool_632c1805" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="workDurHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Total Workout Duration</span>
                    <div class="resDurBig" id="resTotalTime">58 min</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resSummarySub">15 total sets &bull; 8m 45s active lifting time</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Workout Density</div>
                    <div style="font-size: 26px; font-weight: 800; color: #818cf8;" id="resDensityRatio">1 : 2.5</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resDensityLabel">Work-to-Rest Ratio</div>
                </div>
            </div>

            <!-- Time breakdown bar -->
            <div class="durProgressBar">
                <div class="durSegmentWarm" id="barWarm" style="width: 14%;" title="Warm-up"></div>
                <div class="durSegmentWork" id="barWork" style="width: 16%;" title="Active Work"></div>
                <div class="durSegmentRest" id="barRest" style="width: 45%;" title="Rest Intervals"></div>
                <div class="durSegmentTrans" id="barTrans" style="width: 15%;" title="Transitions"></div>
                <div class="durSegmentCool" id="barCool" style="width: 10%;" title="Cool-down"></div>
            </div>

            <div class="durLegend">
                <div class="durLegendItem"><div class="durDot" style="background: #f59e0b;"></div> Warm-up (<span id="lblWarm">8m</span>)</div>
                <div class="durLegendItem"><div class="durDot" style="background: #10b981;"></div> Active Work (<span id="lblWork">9m</span>)</div>
                <div class="durLegendItem"><div class="durDot" style="background: #6366f1;"></div> Rest (<span id="lblRest">22m</span>)</div>
                <div class="durLegendItem" id="legendTrans"><div class="durDot" style="background: #a855f7;"></div> Transitions (<span id="lblTrans">8m</span>)</div>
                <div class="durLegendItem"><div class="durDot" style="background: #06b6d4;"></div> Cool-down (<span id="lblCool">5m</span>)</div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="workDurStatsGrid">
            <div class="workDurStatBox">
                <div class="workDurStatLbl">Time Under Tension (TUT)</div>
                <div class="workDurStatVal" style="color: #10b981;" id="resTut">8m 45s</div>
                <div style="font-size: 11.5px; color: #64748b;">Total muscle contraction</div>
            </div>
            <div class="workDurStatBox">
                <div class="workDurStatLbl">Total Rest Time</div>
                <div class="workDurStatVal" style="color: #6366f1;" id="resTotalRest">22m 30s</div>
                <div style="font-size: 11.5px; color: #64748b;">ATP-CP & lactic recovery</div>
            </div>
            <div class="workDurStatBox">
                <div class="workDurStatLbl">Total Working Sets</div>
                <div class="workDurStatVal" style="color: #f59e0b;" id="resTotalSets">15 Sets</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resSetDetails">5 exercises &times; 3 sets</div>
            </div>
            <div class="workDurStatBox">
                <div class="workDurStatLbl">Est. Calories Burned</div>
                <div class="workDurStatVal" style="color: #ef4444;" id="resCalories">345 kcal</div>
                <div style="font-size: 11.5px; color: #64748b;">Based on volume & density</div>
            </div>
        </div>

        <!-- Volume Breakdown Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Workout Component Breakdown</h3>
        <div style="overflow-x: auto;">
            <table class="workDurTable">
                <thead>
                    <tr>
                        <th>Workout Segment</th>
                        <th>Duration</th>
                        <th>% of Total Time</th>
                        <th>Physiological Purpose</th>
                    </tr>
                </thead>
                <tbody id="breakdownTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="workDurCard workDurProse">
        <h2>The Science of Optimal Workout Duration: Hypertrophy, Cortisol, and CNS Fatigue</h2>
        <p>Planning the exact duration of your workout is crucial for balancing training stimulus against neuromuscular fatigue and hormonal response. Longer workouts are not automatically superior; in resistance and high-intensity training, <strong>workout density and progressive overload</strong> dictate progress.</p>

        <h3>1. The 45 to 60-Minute Sweet Spot</h3>
        <p>For most drug-free lifters and athletes, total gym sessions lasting between <strong>45 and 65 minutes</strong> offer the best balance between anabolic signaling and systemic exhaustion. After approximately 60 minutes of high-effort lifting, glycogen depletion accelerates, cortisol (catabolic stress hormone) rises relative to testosterone, and mental focus diminishes, increasing injury risk.</p>

        <h3>2. Rest Intervals by Training Goal</h3>
        <ul>
            <li><strong>Maximum Strength & Power (3 – 5 Minutes Rest):</strong> Allows 95% to 100% resynthesis of intramuscular phosphocreatine (PCr) stores and central nervous system (CNS) recovery to move maximum loads.</li>
            <li><strong>Muscle Hypertrophy (60 – 120 Seconds Rest):</strong> Balances mechanical tension with metabolic stress and localized metabolite accumulation (lactic acid, cellular swelling) to stimulate muscle protein synthesis.</li>
            <li><strong>Muscular Endurance & HIIT (20 – 45 Seconds Rest):</strong> Enhances cardiovascular mitochondrial density, capillary recruitment, and lactate threshold clearing capacity.</li>
        </ul>

        <h3>3. What Is Time Under Tension (TUT)?</h3>
        <p>Time Under Tension refers to the total cumulative duration your muscle fibers are actively producing force against resistance. A hypertrophy set of 10 reps performed with a 3-second eccentric (lowering) and 1-second concentric (lifting) tempo yields <strong>40 seconds of TUT per set</strong>. Over 15 sets, this represents 10 minutes of pure muscular tension.</p>
    </div>
</div>

<script>
    let currentMode = 'strength'; // 'strength', 'hiit', 'calorie'

    function setMode(mode) {
        currentMode = mode;
        document.getElementById('tabModeStrength').classList.toggle('active', mode === 'strength');
        document.getElementById('tabModeHiit').classList.toggle('active', mode === 'hiit');
        document.getElementById('tabModeCalorie').classList.toggle('active', mode === 'calorie');

        document.getElementById('sectionStrength').style.display = mode === 'strength' ? 'grid' : 'none';
        document.getElementById('sectionHiit').style.display = mode === 'hiit' ? 'grid' : 'none';
        document.getElementById('sectionCalorie').style.display = mode === 'calorie' ? 'grid' : 'none';

        if (mode === 'strength') calcStrength();
        else if (mode === 'hiit') calcHiit();
        else if (mode === 'calorie') calcCalorieSolver();
    }

    function setStrPreset(ex, sets, rest, setDur) {
        document.getElementById('strExercises').value = ex;
        document.getElementById('strSets').value = sets;
        document.getElementById('strRest').value = rest;
        document.getElementById('strSetDuration').value = setDur;
        calcStrength();
    }

    function setStrRest(sec) {
        document.getElementById('strRest').value = sec;
        calcStrength();
    }

    function setHiitPreset(rounds, stations, work, rest, roundRest) {
        document.getElementById('hiitRounds').value = rounds;
        document.getElementById('hiitStations').value = stations;
        document.getElementById('hiitWorkSec').value = work;
        document.getElementById('hiitRestSec').value = rest;
        document.getElementById('hiitRoundRestSec').value = roundRest;
        calcHiit();
    }

    function formatTime(sec) {
        const h = Math.floor(sec / 3600);
        const m = Math.floor((sec % 3600) / 60);
        const s = sec % 60;
        if (h > 0) {
            return `${h}h ${m}m ${s > 0 ? s + 's' : ''}`.trim();
        }
        if (m > 0) {
            return `${m}m ${s > 0 ? s + 's' : ''}`.trim();
        }
        return `${s}s`;
    }

    function calcStrength() {
        const numExercises = parseInt(document.getElementById('strExercises').value) || 5;
        const setsPerEx = parseInt(document.getElementById('strSets').value) || 3;
        const setDurationSec = parseInt(document.getElementById('strSetDuration').value) || 35;
        const restSec = parseInt(document.getElementById('strRest').value) || 90;
        const transitionMin = parseFloat(document.getElementById('strTransition').value) || 2;
        const warmupMin = parseFloat(document.getElementById('strWarmup').value) || 8;
        const cooldownMin = parseFloat(document.getElementById('strCooldown').value) || 5;

        const totalSets = numExercises * setsPerEx;
        const totalWorkSec = totalSets * setDurationSec;

        // Rest: (setsPerEx - 1) rest intervals per exercise, plus exercise transitions
        const intraExerciseRests = numExercises * (setsPerEx - 1);
        const totalRestSec = intraExerciseRests * restSec;
        const totalTransitionSec = Math.max(0, numExercises - 1) * (transitionMin * 60);

        const warmupSec = warmupMin * 60;
        const cooldownSec = cooldownMin * 60;

        const totalSec = warmupSec + totalWorkSec + totalRestSec + totalTransitionSec + cooldownSec;

        updateResultsUI({
            totalSec: totalSec,
            workSec: totalWorkSec,
            restSec: totalRestSec,
            transSec: totalTransitionSec,
            warmupSec: warmupSec,
            cooldownSec: cooldownSec,
            totalSets: totalSets,
            setDetails: `${numExercises} exercises &times; ${setsPerEx} sets`,
            summarySub: `${totalSets} total sets &bull; ${formatTime(totalWorkSec)} active lifting time`,
            estimatedCalories: Math.round((totalSec / 60) * 6.5) // ~6.5 kcal/min average
        });
    }

    function calcHiit() {
        const rounds = parseInt(document.getElementById('hiitRounds').value) || 4;
        const stations = parseInt(document.getElementById('hiitStations').value) || 6;
        const workSec = parseInt(document.getElementById('hiitWorkSec').value) || 40;
        const restSec = parseInt(document.getElementById('hiitRestSec').value) || 20;
        const roundRestSec = parseInt(document.getElementById('hiitRoundRestSec').value) || 60;
        const warmupMin = parseFloat(document.getElementById('hiitWarmup').value) || 5;
        const cooldownMin = parseFloat(document.getElementById('hiitCooldown').value) || 5;

        const totalIntervals = rounds * stations;
        const totalWorkSec = totalIntervals * workSec;

        // Rest intervals between stations inside rounds: rounds * (stations - 1)
        const stationRests = rounds * (stations - 1) * restSec;
        // Rest between rounds: (rounds - 1) * roundRestSec
        const betweenRoundRests = Math.max(0, rounds - 1) * roundRestSec;
        const totalRestSec = stationRests + betweenRoundRests;

        const warmupSec = warmupMin * 60;
        const cooldownSec = cooldownMin * 60;

        const totalSec = warmupSec + totalWorkSec + totalRestSec + cooldownSec;

        updateResultsUI({
            totalSec: totalSec,
            workSec: totalWorkSec,
            restSec: totalRestSec,
            transSec: 0,
            warmupSec: warmupSec,
            cooldownSec: cooldownSec,
            totalSets: totalIntervals,
            setDetails: `${rounds} rounds &times; ${stations} stations`,
            summarySub: `${totalIntervals} intervals &bull; ${formatTime(totalWorkSec)} high-intensity work`,
            estimatedCalories: Math.round((totalSec / 60) * 9.5) // ~9.5 kcal/min HIIT
        });
    }

    function calcCalorieSolver() {
        const targetKcal = parseFloat(document.getElementById('targetCalories').value) || 400;
        const weightKg = parseFloat(document.getElementById('calBodyWeight').value) || 70;
        const met = parseFloat(document.getElementById('calActivity').value) || 6.0;

        // Cal / min = MET * 3.5 * weightKg / 200
        const calPerMin = (met * 3.5 * weightKg) / 200;
        const durationMin = Math.round(targetKcal / calPerMin);
        const totalSec = durationMin * 60;

        const warmupSec = Math.min(300, Math.round(totalSec * 0.12));
        const cooldownSec = Math.min(300, Math.round(totalSec * 0.10));
        const mainWorkSec = totalSec - (warmupSec + cooldownSec);
        const workSec = Math.round(mainWorkSec * 0.6);
        const restSec = Math.round(mainWorkSec * 0.4);

        updateResultsUI({
            totalSec: totalSec,
            workSec: workSec,
            restSec: restSec,
            transSec: 0,
            warmupSec: warmupSec,
            cooldownSec: cooldownSec,
            totalSets: Math.round(durationMin / 3),
            setDetails: `Target ${targetKcal} kcal burn`,
            summarySub: `At ~${calPerMin.toFixed(1)} kcal/min burn rate`,
            estimatedCalories: targetKcal
        });
    }

    function updateResultsUI(data) {
        const tot = Math.max(1, data.totalSec);

        // Calculate percentages
        const pWarm = ((data.warmupSec / tot) * 100).toFixed(1);
        const pWork = ((data.workSec / tot) * 100).toFixed(1);
        const pRest = ((data.restSec / tot) * 100).toFixed(1);
        const pTrans = ((data.transSec / tot) * 100).toFixed(1);
        const pCool = ((data.cooldownSec / tot) * 100).toFixed(1);

        // Update Big Display
        document.getElementById('resTotalTime').textContent = formatTime(data.totalSec);
        document.getElementById('resSummarySub').innerHTML = data.summarySub;

        // Work to rest ratio
        const ratio = data.workSec > 0 ? (data.restSec / data.workSec).toFixed(1) : '1.0';
        document.getElementById('resDensityRatio').textContent = `1 : ${ratio}`;

        // Progress Bar
        document.getElementById('barWarm').style.width = `${pWarm}%`;
        document.getElementById('barWork').style.width = `${pWork}%`;
        document.getElementById('barRest').style.width = `${pRest}%`;
        document.getElementById('barTrans').style.width = `${pTrans}%`;
        document.getElementById('barCool').style.width = `${pCool}%`;

        // Legend
        document.getElementById('lblWarm').textContent = formatTime(data.warmupSec);
        document.getElementById('lblWork').textContent = formatTime(data.workSec);
        document.getElementById('lblRest').textContent = formatTime(data.restSec);
        document.getElementById('lblTrans').textContent = formatTime(data.transSec);
        document.getElementById('lblCool').textContent = formatTime(data.cooldownSec);

        const legTrans = document.getElementById('legendTrans');
        if (legTrans) legTrans.style.display = data.transSec > 0 ? 'flex' : 'none';

        // Stats Cards
        document.getElementById('resTut').textContent = formatTime(data.workSec);
        document.getElementById('resTotalRest').textContent = formatTime(data.restSec);
        document.getElementById('resTotalSets').textContent = `${data.totalSets} Sets / Intervals`;
        document.getElementById('resSetDetails').innerHTML = data.setDetails;
        document.getElementById('resCalories').textContent = `${data.estimatedCalories} kcal`;

        // Breakdown Table
        const rows = [
            { name: 'Warm-up & Mobility', dur: formatTime(data.warmupSec), pct: `${pWarm}%`, desc: 'Core temperature, joint synovial fluid & neural prep' },
            { name: 'Active Work / TUT', dur: formatTime(data.workSec), pct: `${pWork}%`, desc: 'Direct mechanical muscle tension & metabolic stress' },
            { name: 'Rest Intervals', dur: formatTime(data.restSec), pct: `${pRest}%`, desc: 'ATP-CP replenishment, lactate buffering & CNS recovery' },
            { name: 'Equipment Transitions', dur: formatTime(data.transSec), pct: `${pTrans}%`, desc: 'Reracking, setting up benches/cables, station shift' },
            { name: 'Cool-down & Stretch', dur: formatTime(data.cooldownSec), pct: `${pCool}%`, desc: 'Parasympathetic down-regulation & heart rate recovery' }
        ];

        let tableHtml = '';
        rows.forEach(r => {
            if (r.dur !== '0s') {
                tableHtml += `
                    <tr>
                        <td><strong>${r.name}</strong></td>
                        <td><strong style="color: #4f46e5;">${r.dur}</strong></td>
                        <td>${r.pct}</td>
                        <td><span style="font-size: 12.5px; color: #64748b;">${r.desc}</span></td>
                    </tr>
                `;
            }
        });

        document.getElementById('breakdownTableBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        calcStrength();
    
    const btnSubmit = document.getElementById('btnSubmitTool_632c1805');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcStrength();
        });
    }
    const btnReset = document.getElementById('btnResetTool_632c1805');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcStrength();
        });
    }
});
</script>
@endsection