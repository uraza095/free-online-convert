@extends('layouts.app', [
    'title' => 'Roof Pitch Calculator - Pitch, Slope Angle, Rafter Length & Multiplier',
    'meta_description' => 'Calculate roof pitch ratio (X/12), slope angle in degrees, grade percentage, rafter length, and pitch area multiplier from rise and run.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-slate: #0f172a;
    --tool-slate-hover: #1e293b;
    --tool-border: #e2e8f0;
    --tool-text-dark: #0f172a;
    --tool-text-muted: #64748b;
    --tool-bg-light: #f8fafc;
}

.tool-page {
    max-width: 960px;
    margin: 0 auto;
    padding: 32px 16px 64px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    color: var(--tool-text-dark);
}

.tool-page h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--tool-text-dark);
    margin: 0 0 12px 0;
    line-height: 1.2;
}

.tool-intro {
    font-size: 15px;
    line-height: 1.6;
    color: #334155;
    margin-bottom: 20px;
}

.tool-converter-card {
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    margin-bottom: 40px;
}

.tool-tabs {
    display: flex;
    background: #f1f5f9;
    border-bottom: 1px solid var(--tool-border);
    padding: 8px 12px 0;
    gap: 6px;
    overflow-x: auto;
}

.tool-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    background: transparent;
    border: 0;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--tool-text-muted);
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.tool-tab-btn:hover {
    color: #0f172a;
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: #0f172a;
    box-shadow: 0 -2px 6px rgba(0,0,0,0.02);
}

.tool-converter-body {
    padding: 32px 24px;
}

.converter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 16px;
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 24px;
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.input-label {
    font-size: 13px;
    font-weight: 700;
    color: #334155;
}

.number-input, .select-input {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid var(--tool-border);
    border-radius: 8px;
    font-size: 15px;
    font-weight: 700;
    color: var(--tool-text-dark);
    background: #ffffff;
    outline: none;
    transition: all 0.15s ease;
    font-family: inherit;
    box-sizing: border-box;
}

.number-input:focus, .select-input:focus {
    border-color: #0f172a;
    box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.12);
}

/* Primary Result Hero Card */
.hero-result-card {
    background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
    border-radius: 14px;
    padding: 22px 24px;
    color: #ffffff;
    margin-bottom: 24px;
}

.hero-result-title {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94a3b8;
    margin-bottom: 4px;
}

.hero-result-value {
    font-size: 38px;
    font-weight: 900;
    color: #38bdf8;
    font-family: 'Outfit', sans-serif;
    line-height: 1.1;
    margin-bottom: 6px;
}

.hero-result-sub {
    font-size: 13.5px;
    color: #cbd5e1;
}

.results-display-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 24px;
}

@media (max-width: 768px) {
    .results-display-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

.result-card-mini {
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    border-radius: 10px;
    padding: 14px;
    text-align: center;
}

.result-card-mini .r-label {
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    margin-bottom: 4px;
}

.result-card-mini .r-val {
    font-size: 18px;
    font-weight: 800;
    color: #0f172a;
    font-family: 'Outfit', sans-serif;
}

.formula-banner {
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 10px;
}

.quick-times {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid var(--tool-border);
}

.quick-time-btn {
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
}

.quick-time-btn:hover {
    background: #e2e8f0;
    color: #0f172a;
}

.time-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 13.5px;
}

.time-table th {
    background: #f8fafc;
    padding: 10px 14px;
    border: 1px solid var(--tool-border);
    text-align: left;
    font-weight: 700;
    color: #0f172a;
}

.time-table td {
    padding: 10px 14px;
    border: 1px solid var(--tool-border);
    color: #334155;
}

.time-table tr:nth-child(even) {
    background: #f8fafc;
}
</style>

<div class="tool-page">
    <nav class="tp-breadcrumb" style="margin-bottom: 16px;" aria-label="Breadcrumb">
        <a href="/"><i class="fas fa-house"></i> <span>Home</span></a>
        <span>/</span>
        <a href="/calculator">Calculators</a>
        <span>/</span>
        <span class="pill">Roof Pitch Calculator</span>
    </nav>

    <h1>Roof Pitch Calculator</h1>
    <p class="tool-intro">
        Calculate roof pitch ratio (X in 12), pitch angle in degrees, grade percentage, rafter length, and area multiplier from rise and run dimensions or angle.
    </p>

    <div class="tool-converter-card">
        <!-- Input Method Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabRiseRun" onclick="setMode('riserun')">
                <i class="fas fa-ruler-combined"></i> By Rise &amp; Run
            </button>
            <button class="tool-tab-btn" id="tabAngle" onclick="setMode('angle')">
                <i class="fas fa-drafting-compass"></i> By Slope Angle (Degrees)
            </button>
            <button class="tool-tab-btn" id="tabPitchRatio" onclick="setMode('ratio')">
                <i class="fas fa-shapes"></i> By Pitch Ratio (e.g. 6/12)
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode 1: Rise and Run -->
            <div class="converter-grid" id="gridRiseRun">
                <div class="input-group">
                    <label class="input-label" for="roofRise">Vertical Rise (Inches or Feet):</label>
                    <input type="number" id="roofRise" class="number-input" value="6" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roofRun">Horizontal Run (Inches or Feet):</label>
                    <input type="number" id="roofRun" class="number-input" value="12" min="0.1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="dimensionUnit">Input Units:</label>
                    <select id="dimensionUnit" class="select-input" onchange="calculate()">
                        <option value="inches" selected>Inches</option>
                        <option value="feet">Feet</option>
                    </select>
                </div>
            </div>

            <!-- Mode 2: By Angle -->
            <div class="converter-grid" id="gridAngle" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="slopeAngle">Roof Pitch Angle (&deg; Degrees):</label>
                    <input type="number" id="slopeAngle" class="number-input" value="26.57" min="0" max="89.9" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="knownRun">Known Horizontal Span/Run (Feet):</label>
                    <input type="number" id="knownRun" class="number-input" value="16" min="0.1" step="any" oninput="calculate()">
                </div>
            </div>

            <!-- Mode 3: By Pitch Ratio -->
            <div class="converter-grid" id="gridRatio" style="display: none;">
                <div class="input-group">
                    <label class="input-label" for="pitchChoice">Standard Pitch Selector (X / 12):</label>
                    <select id="pitchChoice" class="select-input" onchange="applyPitchChoice()">
                        <option value="1">1 / 12 (4.76&deg; &bull; Low Slope)</option>
                        <option value="2">2 / 12 (9.46&deg; &bull; Low Slope Minimum for Shingles with double felt)</option>
                        <option value="3">3 / 12 (14.04&deg; &bull; Modern Low Pitch)</option>
                        <option value="4">4 / 12 (18.43&deg; &bull; Standard Ranch)</option>
                        <option value="5">5 / 12 (22.62&deg; &bull; Common Residential)</option>
                        <option value="6" selected>6 / 12 (26.57&deg; &bull; Classic Gable)</option>
                        <option value="7">7 / 12 (30.26&deg; &bull; Moderate Pitch)</option>
                        <option value="8">8 / 12 (33.69&deg; &bull; Traditional Colonial)</option>
                        <option value="9">9 / 12 (36.87&deg; &bull; Steep Slope)</option>
                        <option value="10">10 / 12 (39.81&deg; &bull; Cape Cod)</option>
                        <option value="12">12 / 12 (45.00&deg; &bull; 45-Degree Victorian / Tudor)</option>
                    </select>
                </div>
            </div>

            <!-- Overhang & Building Span -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="eaveOverhang">Eave Overhang (Inches):</label>
                    <input type="number" id="eaveOverhang" class="number-input" value="12" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="roofCategory">Roof Classification:</label>
                    <input type="text" id="roofCategory" class="number-input" value="Conventional Slope (4:12 to 9:12)" readonly style="background: #f1f5f9; color: #475569;">
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_ed6a219b" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Roof Pitch
            </button>
            <button type="button" id="btnResetTool_ed6a219b" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Roof Pitch Ratio &amp; Angle</div>
                <div class="hero-result-value" id="resPrimaryPitch">6 : 12 (26.57&deg;)</div>
                <div class="hero-result-sub" id="resSummary">Grade: 50.0% &bull; Pitch Multiplier: 1.118 &bull; Rafter Length: 13.42 inches (per 12" run)</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Pitch Ratio</div>
                    <div class="r-val" id="valRatio" style="color: #0284c7;">6 / 12</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Slope Angle</div>
                    <div class="r-val" id="valAngle">26.57&deg;</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Grade Slope</div>
                    <div class="r-val" id="valGrade">50.0%</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Area Multiplier</div>
                    <div class="r-val" id="valMultiplier">1.118</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Pitch Formula: <strong>Pitch = Rise &divide; Run &times; 12 &bull; Angle = \(\arctan(\text{Rise} / \text{Run})\) &bull; Multiplier = \(\sqrt{1 + (\text{Rise}/\text{Run})^2}\)</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Slopes:</span>
                <button type="button" class="quick-time-btn" onclick="setPresetPitch(3)">3:12 (14.0&deg; &bull; Low Pitch)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetPitch(4)">4:12 (18.4&deg; &bull; Ranch Home)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetPitch(6)">6:12 (26.6&deg; &bull; Standard Gable)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetPitch(8)">8:12 (33.7&deg; &bull; Colonial)</button>
                <button type="button" class="quick-time-btn" onclick="setPresetPitch(12)">12:12 (45.0&deg; &bull; Victorian / A-Frame)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #0f172a; margin-right: 6px;"></i> Complete Roof Pitch Conversion Matrix
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Reference table comparing standard US pitch ratios, angles, grade percentages, and area multipliers:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Pitch Ratio (X/12)</th>
                        <th>Pitch Angle (&deg;)</th>
                        <th>Slope Grade (%)</th>
                        <th>Area Multiplier</th>
                        <th>Roof Category &amp; Walkability</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 / 12</td><td>4.76&deg;</td><td>8.33%</td><td>1.003</td><td>Flat / Low Slope (Requires membrane/metal)</td></tr>
                    <tr><td>2 / 12</td><td>9.46&deg;</td><td>16.67%</td><td>1.014</td><td>Low Slope (Min. for shingle with double underlayment)</td></tr>
                    <tr><td>3 / 12</td><td>14.04&deg;</td><td>25.00%</td><td>1.031</td><td>Low Slope (Easy to walk)</td></tr>
                    <tr><td>4 / 12</td><td>18.43&deg;</td><td>33.33%</td><td>1.054</td><td>Conventional (Walkable)</td></tr>
                    <tr><td>5 / 12</td><td>22.62&deg;</td><td>41.67%</td><td>1.083</td><td>Conventional (Walkable)</td></tr>
                    <tr><td>6 / 12</td><td>26.57&deg;</td><td>50.00%</td><td>1.118</td><td>Conventional (Walkable with caution)</td></tr>
                    <tr><td>7 / 12</td><td>30.26&deg;</td><td>58.33%</td><td>1.158</td><td>Moderate Steep (Difficult to walk)</td></tr>
                    <tr><td>8 / 12</td><td>33.69&deg;</td><td>66.67%</td><td>1.202</td><td>Steep Slope (Requires roof jacks/safety ropes)</td></tr>
                    <tr><td>9 / 12</td><td>36.87&deg;</td><td>75.00%</td><td>1.250</td><td>Steep Slope (Non-walkable without scaffolding)</td></tr>
                    <tr><td>10 / 12</td><td>39.81&deg;</td><td>83.33%</td><td>1.302</td><td>Very Steep (Cape Cod)</td></tr>
                    <tr><td>12 / 12</td><td>45.00&deg;</td><td>100.00%</td><td>1.414</td><td>45-Degree Steep (Tudor / Victorian)</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentMode = 'riserun';

function setMode(mode) {
    currentMode = mode;
    ['riserun', 'angle', 'ratio'].forEach(m => {
        const tab = document.getElementById(m === 'riserun' ? 'tabRiseRun' : (m === 'angle' ? 'tabAngle' : 'tabPitchRatio'));
        const grid = document.getElementById(m === 'riserun' ? 'gridRiseRun' : (m === 'angle' ? 'gridAngle' : 'gridRatio'));
        if (tab) tab.classList.toggle('active', m === mode);
        if (grid) grid.style.display = m === mode ? 'grid' : 'none';
    });
    calculate();
}

function applyPitchChoice() {
    const val = parseFloat(document.getElementById('pitchChoice').value) || 6;
    document.getElementById('roofRise').value = val;
    document.getElementById('roofRun').value = 12;
    document.getElementById('dimensionUnit').value = 'inches';
    calculate();
}

function calculate() {
    let rise = 6;
    let run = 12;

    if (currentMode === 'riserun') {
        const rVal = parseFloat(document.getElementById('roofRise').value) || 0;
        const rnVal = parseFloat(document.getElementById('roofRun').value) || 12;
        rise = rVal;
        run = rnVal;
    } else if (currentMode === 'angle') {
        const angleDeg = parseFloat(document.getElementById('slopeAngle').value) || 0;
        const angleRad = (angleDeg * Math.PI) / 180;
        run = 12;
        rise = 12 * Math.tan(angleRad);
    } else if (currentMode === 'ratio') {
        rise = parseFloat(document.getElementById('pitchChoice').value) || 6;
        run = 12;
    }

    const overhangInches = parseFloat(document.getElementById('eaveOverhang').value) || 0;

    // Standardize to 12 inches run base
    const pitchX = (rise / run) * 12;
    const slopeRad = Math.atan(rise / run);
    const slopeDeg = (slopeRad * 180) / Math.PI;
    const gradePct = (rise / run) * 100;
    const multiplier = Math.sqrt(1 + Math.pow(rise / run, 2));

    // Rafter length for 12" run + overhang:
    const rafterPer12Inches = Math.sqrt(Math.pow(12, 2) + Math.pow(pitchX, 2));
    const totalRafterInches = (run + overhangInches) * multiplier;

    let categoryText = "Conventional Slope (4:12 to 8:12)";
    if (pitchX < 2) categoryText = "Flat Roof (< 2:12)";
    else if (pitchX < 4) categoryText = "Low Slope (2:12 to 3:12)";
    else if (pitchX > 8 && pitchX <= 12) categoryText = "Steep Slope (8:12 to 12:12)";
    else if (pitchX > 12) categoryText = "Mansard / A-Frame (> 12:12)";

    document.getElementById('roofCategory').value = categoryText;

    document.getElementById('resPrimaryPitch').innerText = `${pitchX.toFixed(2)} : 12 (${slopeDeg.toFixed(2)}\u00B0)`;
    document.getElementById('resSummary').innerText = `Grade: ${gradePct.toFixed(1)}% \u2022 Pitch Area Multiplier: ${multiplier.toFixed(3)} \u2022 Rafter: ${rafterPer12Inches.toFixed(2)}" per 12" run`;

    document.getElementById('valRatio').innerText = `${pitchX.toFixed(2)} / 12`;
    document.getElementById('valAngle').innerText = `${slopeDeg.toFixed(2)}\u00B0`;
    document.getElementById('valGrade').innerText = `${gradePct.toFixed(1)}%`;
    document.getElementById('valMultiplier').innerText = `${multiplier.toFixed(3)}`;

    document.getElementById('formulaText').innerHTML = `Formula: <strong>Pitch = (${rise.toFixed(2)}" / ${run.toFixed(2)}") &times; 12 = ${pitchX.toFixed(2)}:12 &bull; Slope Angle = ${slopeDeg.toFixed(2)}&deg; &bull; Area Multiplier = ${multiplier.toFixed(3)}</strong>.`;
}

function setPresetPitch(p) {
    setMode('ratio');
    document.getElementById('pitchChoice').value = p;
    applyPitchChoice();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_ed6a219b');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_ed6a219b');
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
