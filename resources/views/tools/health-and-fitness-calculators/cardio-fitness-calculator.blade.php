@extends('layouts.app', ['title' => 'Cardio Fitness Calculator - VO2 Max, Heart Rate Zones & Fitness Age', 'platforms' => $platforms])

@section('content')
<style>
    .cardioCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cardioCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cardioCalcBadge {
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
    .cardioCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cardioCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cardioCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .cardioTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .cardioTabBtn {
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
    .cardioTabBtn.active {
        background: #fee2e2;
        color: #b91c1c;
    }

    /* Form Grids */
    .cardioFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .cardioField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cardioField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .cardioInput, .cardioSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .cardioInput:focus, .cardioSelect:focus {
        outline: none;
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }

    /* Hero Banner */
    .cardioHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resVo2Big {
        font-size: 42px;
        font-weight: 900;
        color: #f87171;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Visual Gauge Bar */
    .cardioGaugeTrack {
        height: 16px;
        border-radius: 99px;
        background: linear-gradient(to right, #ef4444 0%, #f97316 25%, #eab308 50%, #22c55e 75%, #06b6d4 100%);
        position: relative;
        margin: 20px 0 28px 0;
    }
    .cardioGaugePointer {
        position: absolute;
        top: -6px;
        width: 14px;
        height: 28px;
        background: #0f172a;
        border: 2px solid #ffffff;
        border-radius: 6px;
        transform: translateX(-50%);
        transition: left 0.3s ease-out;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .cardioLegendLabels {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        font-weight: 700;
        color: #94a3b8;
        margin-top: 6px;
    }

    /* Metrics Grid */
    .cardioStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .cardioStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .cardioStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .cardioStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Table */
    .cardioTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .cardioTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .cardioTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .cardioTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .cardioProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .cardioProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .cardioProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .cardioProse p {
        margin-bottom: 14px;
    }
    .cardioProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .cardioProse li {
        margin-bottom: 6px;
    }
</style>

<div class="cardioCalcWrap">
    <div class="cardioCalcHeader">
        <div class="cardioCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20.42 4.58a5.4 5.4 0 0 0-7.65 0l-.77.78-.77-.78a5.4 5.4 0 0 0-7.65 7.65l.77.78L12 21.23l7.77-7.22.77-.78a5.4 5.4 0 0 0 0-7.65z"/></svg>
            Cardiorespiratory Fitness (CRF) & VO₂ Max
        </div>
        <h1 class="cardioCalcTitle">Cardio Fitness Calculator</h1>
        <p class="cardioCalcSub">Assess your cardiorespiratory fitness (CRF), estimated VO₂ max, cardiovascular biological fitness age, and personalized training heart rate zones.</p>
    </div>

    <div class="cardioCalcCard">
        <!-- Assessment Tabs -->
        <div class="cardioTabs">
            <button type="button" class="cardioTabBtn active" id="tabModeRhr" onclick="setMode('rhr')">Resting Heart Rate Method (Non-Exercise)</button>
            <button type="button" class="cardioTabBtn" id="tabModeCooper" onclick="setMode('cooper')">Cooper 12-Min Run Test</button>
            <button type="button" class="cardioTabBtn" id="tabModeRockport" onclick="setMode('rockport')">Rockport 1-Mile Walk Test</button>
        </div>

        <!-- RESTING HR & CLINICAL METHOD -->
        <div id="sectionRhr" class="cardioFormGrid">
            <div class="cardioField">
                <label for="gender">Biological Sex</label>
                <select id="gender" class="cardioSelect" onchange="calcCardio()">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="cardioField">
                <label for="age">Age (years)</label>
                <input type="number" id="age" class="cardioInput" value="30" min="15" max="95" oninput="calcCardio()">
            </div>

            <div class="cardioField">
                <label for="restingHr">Resting Heart Rate (bpm)</label>
                <input type="number" id="restingHr" class="cardioInput" value="62" min="35" max="120" oninput="calcCardio()">
                <div style="font-size: 11.5px; color: #64748b;">Measured upon waking / seated rest</div>
            </div>

            <div class="cardioField">
                <label for="activityLevel">Weekly Aerobic Activity</label>
                <select id="activityLevel" class="cardioSelect" onchange="calcCardio()">
                    <option value="1.0">Sedentary (Little to no aerobic exercise)</option>
                    <option value="1.08" selected>Moderate (1-3 hrs/week brisk walk / easy run)</option>
                    <option value="1.18">Active (3-5 hrs/week endurance training)</option>
                    <option value="1.28">Highly Trained (6+ hrs/week competitive sports)</option>
                </select>
            </div>
        </div>

        <!-- COOPER 12-MIN RUN (Hidden) -->
        <div id="sectionCooper" class="cardioFormGrid" style="display: none;">
            <div class="cardioField">
                <label for="cooperDist">Distance in 12 Minutes (Meters)</label>
                <input type="number" id="cooperDist" class="cardioInput" value="2400" min="500" max="5000" step="50" oninput="calcCardio()">
                <div style="font-size: 11.5px; color: #64748b;">E.g. 2400m = 6 laps on a 400m track</div>
            </div>
        </div>

        <!-- ROCKPORT 1-MILE WALK (Hidden) -->
        <div id="sectionRockport" class="cardioFormGrid" style="display: none;">
            <div class="cardioField">
                <label for="rockportWeight">Body Weight (kg)</label>
                <input type="number" id="rockportWeight" class="cardioInput" value="70" min="30" max="250" oninput="calcCardio()">
            </div>
            <div class="cardioField">
                <label for="rockportTimeMin">1-Mile Walk Time (Minutes)</label>
                <input type="number" id="rockportTimeMin" class="cardioInput" value="14.5" min="8" max="30" step="0.1" oninput="calcCardio()">
            </div>
            <div class="cardioField">
                <label for="rockportEndHr">Heart Rate at Finish (bpm)</label>
                <input type="number" id="rockportEndHr" class="cardioInput" value="125" min="70" max="220" oninput="calcCardio()">
            </div>
        </div>

        <!-- Result Overview Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_7617fbc8" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Cardio Fitness
            </button>
            <button type="button" id="btnResetTool_7617fbc8" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="cardioHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Estimated VO₂ Max Score</span>
                    <div class="resVo2Big" id="resVo2Max">47.5 <span style="font-size: 20px; font-weight: 700; color: #94a3b8;">ml/kg/min</span></div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resCardioLevel">Cardio Fitness: High / Excellent (Top 15%)</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Cardio Biological Age</div>
                    <div style="font-size: 26px; font-weight: 800; color: #4ade80;" id="resFitnessAge">23 Years Old</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resFitnessAgeDelta">-7 years younger than chronological age</div>
                </div>
            </div>

            <!-- ACWR / Cardio Level Gauge -->
            <div class="cardioGaugeTrack">
                <div class="cardioGaugePointer" id="cardioPointer" style="left: 72%;"></div>
            </div>
            <div class="cardioLegendLabels">
                <span style="color: #ef4444;">Poor (&lt;32)</span>
                <span style="color: #f97316;">Fair (33-38)</span>
                <span style="color: #eab308;">Good (39-44)</span>
                <span style="color: #22c55e;">Excellent (45-51)</span>
                <span style="color: #06b6d4;">Superior (&gt;52)</span>
            </div>
        </div>

        <!-- Cardio Metrics Grid -->
        <div class="cardioStatsGrid">
            <div class="cardioStatBox">
                <div class="cardioStatLbl">Estimated Max Heart Rate</div>
                <div class="cardioStatVal" style="color: #ef4444;" id="resMaxHr">189 bpm</div>
                <div style="font-size: 11.5px; color: #64748b;">Tanaka model (208 - 0.7 &times; age)</div>
            </div>
            <div class="cardioStatBox">
                <div class="cardioStatLbl">Zone 2 Aerobic Base</div>
                <div class="cardioStatVal" style="color: #10b981;" id="resZone2">128 - 142 bpm</div>
                <div style="font-size: 11.5px; color: #64748b;">Mitochondrial endurance zone</div>
            </div>
            <div class="cardioStatBox">
                <div class="cardioStatLbl">Anaerobic Threshold (Z4)</div>
                <div class="cardioStatVal" style="color: #f59e0b;" id="resZone4">161 - 173 bpm</div>
                <div style="font-size: 11.5px; color: #64748b;">Lactate threshold tempo</div>
            </div>
            <div class="cardioStatBox">
                <div class="cardioStatLbl">Heart Rate Reserve (HRR)</div>
                <div class="cardioStatVal" style="color: #0284c7;" id="resHrr">127 bpm</div>
                <div style="font-size: 11.5px; color: #64748b;">Dynamic aerobic capacity</div>
            </div>
        </div>

        <!-- Heart Rate Training Zones Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Personalized 5-Zone Aerobic Training Spectrum</h3>
        <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Based on the Karvonen Formula using your resting heart rate and maximum heart rate:</p>
        
        <div style="overflow-x: auto;">
            <table class="cardioTable">
                <thead>
                    <tr>
                        <th>Heart Rate Zone</th>
                        <th>% of HR Max / HRR</th>
                        <th>Target Heart Rate</th>
                        <th>Physiological Benefit</th>
                    </tr>
                </thead>
                <tbody id="zonesTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="cardioCalcCard cardioProse">
        <h2>The Clinical Science of VO₂ Max, Cardio Fitness, and Longevity</h2>
        <p><strong>Cardiorespiratory Fitness (CRF)</strong>, measured clinically via maximal oxygen uptake ($\text{VO}_2\text{ Max}$ in $\text{ml of oxygen per kg of body weight per minute}$), is widely recognized by the American Heart Association (AHA) as a vital sign of health. High cardiorespiratory fitness is one of the strongest independent predictors of all-cause longevity and cardiovascular resilience.</p>

        <h3>1. The Uth-Sørensen Non-Exercise Formula</h3>
        <p>When laboratory cardiopulmonary exercise testing (CPET with gas mask) is unavailable, exercise scientists utilize the validated <strong>Uth-Sørensen-Overgaard-Pedersen Equation</strong>, which relates resting heart rate to maximal stroke volume and mitochondrial density:</p>
        <div style="background: #f1f5f9; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 14px; margin-bottom: 16px;">
            VO₂ Max &approx; 15.3 &times; (Max Heart Rate / Resting Heart Rate)
        </div>
        <p>A lower resting heart rate indicates a higher cardiac stroke volume (amount of blood pumped per ventricle beat), reflecting a well-conditioned, efficient heart muscle.</p>

        <h3>2. What Is Cardio Fitness Age?</h3>
        <p>Your <strong>Fitness Age</strong> represents how your cardiorespiratory capacity compares to population normative percentiles. For instance, a 50-year-old with a $\text{VO}_2\text{ Max}$ of $48\text{ ml/kg/min}$ possesses the cardiovascular capacity of an average 25-year-old, significantly lowering their biological aging markers.</p>

        <h3>3. Zone 2 vs Zone 5 Training for VO₂ Max Optimization</h3>
        <ul>
            <li><strong>Zone 2 Aerobic Base (60% – 70% HRR):</strong> Trains type-I slow-twitch muscle fibers and stimulates mitochondrial biogenesis, increasing fat oxidation and lactate clearing enzymes.</li>
            <li><strong>Zone 5 VO₂ Max Intervals (90% – 100% HRR):</strong> Expands cardiac stroke volume, left ventricular elasticity, and pulmonary oxygen diffusion kinetics.</li>
        </ul>
    </div>
</div>

<script>
    let currentMode = 'rhr'; // 'rhr', 'cooper', 'rockport'

    function setMode(mode) {
        currentMode = mode;
        document.getElementById('tabModeRhr').classList.toggle('active', mode === 'rhr');
        document.getElementById('tabModeCooper').classList.toggle('active', mode === 'cooper');
        document.getElementById('tabModeRockport').classList.toggle('active', mode === 'rockport');

        document.getElementById('sectionRhr').style.display = mode === 'rhr' ? 'grid' : 'none';
        document.getElementById('sectionCooper').style.display = mode === 'cooper' ? 'grid' : 'none';
        document.getElementById('sectionRockport').style.display = mode === 'rockport' ? 'grid' : 'none';

        calcCardio();
    }

    function calcCardio() {
        const gender = document.getElementById('gender').value;
        const age = parseFloat(document.getElementById('age').value) || 30;
        const rhr = parseFloat(document.getElementById('restingHr').value) || 62;
        const actMult = parseFloat(document.getElementById('activityLevel').value) || 1.08;

        // Max HR (Tanaka Formula: 208 - 0.7 * age)
        const maxHr = Math.round(208 - (0.7 * age));
        const hrr = maxHr - rhr;

        let vo2 = 45.0;

        if (currentMode === 'rhr') {
            // Uth-Sorensen: 15.3 * (maxHr / rhr) * activity adjustment
            vo2 = 15.3 * (maxHr / rhr) * actMult;
            if (gender === 'female') vo2 *= 0.90;
        } else if (currentMode === 'cooper') {
            const distM = parseFloat(document.getElementById('cooperDist').value) || 2400;
            // Cooper formula: (dist - 504.9) / 44.73
            vo2 = (distM - 504.9) / 44.73;
        } else if (currentMode === 'rockport') {
            const wtKg = parseFloat(document.getElementById('rockportWeight').value) || 70;
            const wtLbs = wtKg * 2.20462;
            const timeMin = parseFloat(document.getElementById('rockportTimeMin').value) || 14.5;
            const endHr = parseFloat(document.getElementById('rockportEndHr').value) || 125;
            const genderVal = gender === 'male' ? 1 : 0;

            // Rockport formula
            vo2 = 132.853 - (0.0769 * wtLbs) - (0.3877 * age) + (6.315 * genderVal) - (3.2649 * timeMin) - (0.1565 * endHr);
        }

        vo2 = Math.max(15, Math.min(85, vo2));
        const vo2Rounded = vo2.toFixed(1);

        // Classifications & Gauge
        let levelText = 'Good / Above Average';
        let gaugePct = 50;

        if (gender === 'male') {
            if (vo2 < 33) { levelText = 'Poor / Low Cardio Fitness'; gaugePct = 15; }
            else if (vo2 < 39) { levelText = 'Fair / Below Average'; gaugePct = 35; }
            else if (vo2 < 45) { levelText = 'Good / Average (Healthy)'; gaugePct = 55; }
            else if (vo2 < 52) { levelText = 'Excellent / High Fitness (Top 20%)'; gaugePct = 78; }
            else { levelText = 'Superior / Elite Endurance Athlete'; gaugePct = 95; }
        } else {
            if (vo2 < 28) { levelText = 'Poor / Low Cardio Fitness'; gaugePct = 15; }
            else if (vo2 < 34) { levelText = 'Fair / Below Average'; gaugePct = 35; }
            else if (vo2 < 40) { levelText = 'Good / Average (Healthy)'; gaugePct = 55; }
            else if (vo2 < 47) { levelText = 'Excellent / High Fitness (Top 20%)'; gaugePct = 78; }
            else { levelText = 'Superior / Elite Endurance Athlete'; gaugePct = 95; }
        }

        // Fitness Age Calculation (Based on standard age decay ~0.5 ml/kg/min per year after 25)
        const baseline25Vo2 = gender === 'male' ? 47.0 : 41.0;
        let fitnessAge = Math.round(25 + (baseline25Vo2 - vo2) * 2.0);
        fitnessAge = Math.max(18, Math.min(80, fitnessAge));

        const ageDelta = age - fitnessAge;
        let deltaText = '';
        if (ageDelta > 0) {
            deltaText = `-${ageDelta} years younger than chronological age!`;
        } else if (ageDelta < 0) {
            deltaText = `+${Math.abs(ageDelta)} years older than chronological age`;
        } else {
            deltaText = 'Equal to chronological age';
        }

        // Zones via Karvonen Formula: Target = (HRR * %Intensity) + RHR
        const z1Min = Math.round((hrr * 0.50) + rhr);
        const z1Max = Math.round((hrr * 0.60) + rhr);
        const z2Min = Math.round((hrr * 0.60) + rhr);
        const z2Max = Math.round((hrr * 0.70) + rhr);
        const z3Min = Math.round((hrr * 0.70) + rhr);
        const z3Max = Math.round((hrr * 0.80) + rhr);
        const z4Min = Math.round((hrr * 0.80) + rhr);
        const z4Max = Math.round((hrr * 0.90) + rhr);
        const z5Min = Math.round((hrr * 0.90) + rhr);
        const z5Max = maxHr;

        // Update UI
        document.getElementById('resVo2Max').innerHTML = `${vo2Rounded} <span style="font-size: 20px; font-weight: 700; color: #94a3b8;">ml/kg/min</span>`;
        document.getElementById('resCardioLevel').textContent = `Cardio Fitness: ${levelText}`;
        document.getElementById('resFitnessAge').textContent = `${fitnessAge} Years Old`;
        document.getElementById('resFitnessAgeDelta').textContent = deltaText;

        document.getElementById('cardioPointer').style.left = `${gaugePct}%`;

        document.getElementById('resMaxHr').textContent = `${maxHr} bpm`;
        document.getElementById('resZone2').textContent = `${z2Min} - ${z2Max} bpm`;
        document.getElementById('resZone4').textContent = `${z4Min} - ${z4Max} bpm`;
        document.getElementById('resHrr').textContent = `${hrr} bpm`;

        // Zones table
        const zones = [
            { name: 'Zone 1: Active Recovery', pct: '50% – 60% HRR', range: `${z1Min} – ${z1Max} bpm`, benefit: 'Promotes recovery, capillary blood flow & warm-up' },
            { name: 'Zone 2: Aerobic Base (Endurance)', pct: '60% – 70% HRR', range: `${z2Min} – ${z2Max} bpm`, benefit: 'Mitochondrial density, fat oxidation & heart stroke volume' },
            { name: 'Zone 3: Tempo / Aerobic Power', pct: '70% – 80% HRR', range: `${z3Min} – ${z3Max} bpm`, benefit: 'Increases aerobic capacity & sustained muscular endurance' },
            { name: 'Zone 4: Anaerobic / Lactate Threshold', pct: '80% – 90% HRR', range: `${z4Min} – ${z4Max} bpm`, benefit: 'Raises lactate threshold & high-tempo fatigue resistance' },
            { name: 'Zone 5: VO₂ Max / High Intensity', pct: '90% – 100% HRR', range: `${z5Min} – ${z5Max} bpm`, benefit: 'Maximizes peak oxygen diffusion & fast-twitch recruitment' }
        ];

        let tableHtml = '';
        zones.forEach(z => {
            tableHtml += `
                <tr>
                    <td><strong>${z.name}</strong></td>
                    <td><span style="background: #f1f5f9; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px; color: #475569;">${z.pct}</span></td>
                    <td><strong style="color: #0f172a; font-size: 14.5px;">${z.range}</strong></td>
                    <td><span style="font-size: 12.5px; color: #64748b;">${z.benefit}</span></td>
                </tr>
            `;
        });

        document.getElementById('zonesTableBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        calcCardio();
    
    const btnSubmit = document.getElementById('btnSubmitTool_7617fbc8');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcCardio();
        });
    }
    const btnReset = document.getElementById('btnResetTool_7617fbc8');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcCardio();
        });
    }
});
</script>
@endsection