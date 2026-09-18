@extends('layouts.app', [
    'title' => 'Insulation Calculator - Batt Rolls, Blown-in Attic & R-Value Estimator',
    'meta_description' => 'Calculate fiberglass insulation rolls/batts, blown-in cellulose bags, R-values (R-13, R-19, R-30, R-38, R-49, R-60), and costs for attics and walls.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-yellow: #ca8a04;
    --tool-yellow-hover: #a16207;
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
    color: var(--tool-yellow);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-yellow);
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
    border-color: var(--tool-yellow);
    box-shadow: 0 0 0 3px rgba(202, 138, 4, 0.15);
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
    color: #facc15;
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
    background: #fefce8;
    border: 1px solid #fef9c3;
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    color: #854d0e;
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
    background: #fef9c3;
    color: var(--tool-yellow);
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
        <span class="pill">Insulation Calculator</span>
    </nav>

    <h1>Insulation Calculator</h1>
    <p class="tool-intro">
        Calculate insulation rolls/batts, blown-in loose fill bags, target R-values (R-13 to R-60), and material costs for attics, crawlspaces, 2x4 and 2x6 walls.
    </p>

    <div class="tool-converter-card">
        <!-- Insulation Type Tabs -->
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabBatts" onclick="setType('batts')">
                <i class="fas fa-scroll"></i> Fiberglass Batts &amp; Rolls
            </button>
            <button class="tool-tab-btn" id="tabBlown" onclick="setType('blown')">
                <i class="fas fa-wind"></i> Blown-In Cellulose / Attic Fill
            </button>
            <button class="tool-tab-btn" id="tabBoard" onclick="setType('board')">
                <i class="fas fa-layer-group"></i> Rigid Foam Board (XPS/Polyiso)
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Dimensions Grid -->
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" for="insulArea">Area to Insulate (Sq Feet):</label>
                    <input type="number" id="insulArea" class="number-input" value="1000" min="1" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="targetRValue">Application &amp; Target R-Value:</label>
                    <select id="targetRValue" class="select-input" onchange="calculate()">
                        <option value="R38" selected>Attic / Roof: R-38 (Standard US Zone 2-4 &bull; 12" thick)</option>
                        <option value="R49">Attic / Cold Climate: R-49 (US Zone 5-7 &bull; 15" thick)</option>
                        <option value="R60">Attic / Super Insulated: R-60 (18" thick)</option>
                        <option value="R13">2x4 Exterior Wall: R-13 (3.5" thick)</option>
                        <option value="R15">2x4 High Density Wall: R-15 (3.5" thick)</option>
                        <option value="R19">2x6 Exterior Wall / Floor: R-19 (6.25" thick)</option>
                        <option value="R30">Cathedral Ceiling / Floor: R-30 (9.5" thick)</option>
                    </select>
                </div>
                <div class="input-group" id="groupJoistSpacing">
                    <label class="input-label" for="joistSpacing">Stud / Joist Spacing:</label>
                    <select id="joistSpacing" class="select-input" onchange="calculate()">
                        <option value="16" selected>16" On-Center (15" Batt Width)</option>
                        <option value="24">24" On-Center (23" Batt Width)</option>
                    </select>
                </div>
            </div>

            <!-- Bag/Package Pricing & Margin -->
            <div class="converter-grid" style="grid-template-columns: 1fr 1fr;">
                <div class="input-group">
                    <label class="input-label" for="packagePrice">Price per Bag / Package ($):</label>
                    <input type="number" id="packagePrice" class="number-input" value="55.00" min="0" step="any" oninput="calculate()">
                </div>
                <div class="input-group">
                    <label class="input-label" for="wasteBuffer">Fitting / Waste Buffer (%):</label>
                    <select id="wasteBuffer" class="select-input" onchange="calculate()">
                        <option value="5">5% Extra (Open Attic Space)</option>
                        <option value="10" selected>10% Extra (Standard Recommended)</option>
                        <option value="15">15% Extra (Many Obstacles / Pipes / Trusses)</option>
                    </select>
                </div>
            </div>

            
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_5be7e23a" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Insulation
            </button>
            <button type="button" id="btnResetTool_5be7e23a" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
            <div class="hero-result-card">
                <div class="hero-result-title">Total Insulation Materials Required</div>
                <div class="hero-result-value" id="resPrimary">28 Bags (R-38 Batts)</div>
                <div class="hero-result-sub" id="resSummary">Total Coverage: 1,100 sq ft (with 10% waste) &bull; 12" Thickness &bull; Est. Cost: $1,540.00</div>
            </div>

            <!-- Multi-Metric Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini">
                    <div class="r-label">Packages / Bags</div>
                    <div class="r-val" id="valBags" style="color: var(--tool-yellow);">28 Bags</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Insulation Depth</div>
                    <div class="r-val" id="valDepth">12 Inches</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Total Volume</div>
                    <div class="r-val" id="valVolume">1,000 cu ft</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label">Estimated Cost</div>
                    <div class="r-val" id="valCost">$1,540.00</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="font-size: 16px;"></i>
                <span id="formulaText">Standard Attic Rule: <strong>1,000 sq ft &times; R-38 requires ~28 bags of fiberglass batts (or ~34 bags of blown-in cellulose)</strong>.</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Jobs:</span>
                <button type="button" class="quick-time-btn" onclick="setPreset(400, 'R13')">400 sq ft Room Walls (R-13 &bull; ~10 bags)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(800, 'R38')">800 sq ft Attic Retrofit (R-38 &bull; ~22 bags)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(1200, 'R38')">1,200 sq ft Ranch Attic (R-38 &bull; ~33 bags)</button>
                <button type="button" class="quick-time-btn" onclick="setPreset(2000, 'R49')">2,000 sq ft Cold Climate Attic (R-49 &bull; ~70 bags)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: var(--tool-yellow); margin-right: 6px;"></i> DOE Recommended R-Values by Home Zone &amp; Space
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">US Department of Energy insulation standards:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Location in Home</th>
                        <th>Recommended R-Value</th>
                        <th>Fiberglass Batt Depth</th>
                        <th>Blown-In Cellulose Depth</th>
                        <th>Sq Ft Coverage / Bag</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>2x4 Exterior Walls</td><td>R-13 to R-15</td><td>3.5 Inches</td><td>--</td><td>~40 sq ft</td></tr>
                    <tr><td>2x6 Exterior Walls</td><td>R-19 to R-21</td><td>6.25 Inches</td><td>--</td><td>~48 sq ft</td></tr>
                    <tr><td>Floors over Crawlspace</td><td>R-19 to R-25</td><td>6.25 - 8.0 Inches</td><td>--</td><td>~48 sq ft</td></tr>
                    <tr><td>Attic (Warm Zones 1-3)</td><td>R-30 to R-38</td><td>9.5 - 12.0 Inches</td><td>8.5 - 10.5 Inches</td><td>~40 sq ft</td></tr>
                    <tr><td>Attic (Cold Zones 4-7)</td><td>R-49 to R-60</td><td>15.0 - 18.5 Inches</td><td>13.5 - 16.5 Inches</td><td>~30 sq ft</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentInsulType = 'batts';

function setType(type) {
    currentInsulType = type;
    ['batts', 'blown', 'board'].forEach(t => {
        const tab = document.getElementById('tab' + t.charAt(0).toUpperCase() + t.slice(1));
        if (tab) tab.classList.toggle('active', t === type);
    });

    const groupJoist = document.getElementById('groupJoistSpacing');
    if (type === 'batts') {
        groupJoist.style.display = 'flex';
        document.getElementById('packagePrice').value = 55.00;
    } else if (type === 'blown') {
        groupJoist.style.display = 'none';
        document.getElementById('packagePrice').value = 16.50; // cellulose 25lb bag
    } else if (type === 'board') {
        groupJoist.style.display = 'none';
        document.getElementById('packagePrice').value = 28.00; // 4x8 rigid foam sheet
    }

    calculate();
}

function calculate() {
    const area = parseFloat(document.getElementById('insulArea').value) || 0;
    const rChoice = document.getElementById('targetRValue').value;
    const wastePct = (parseFloat(document.getElementById('wasteBuffer').value) || 0) / 100;
    const pBag = parseFloat(document.getElementById('packagePrice').value) || 0;

    const netAreaWithWaste = area * (1 + wastePct);

    let depthInches = 12;
    let cuFtPerBag = 35; // typical batt package sq ft
    let depthText = "12 Inches";

    if (rChoice === 'R13') { depthInches = 3.5; depthText = "3.5 Inches (2x4 Wall)"; }
    else if (rChoice === 'R15') { depthInches = 3.5; depthText = "3.5 Inches (High Density)"; }
    else if (rChoice === 'R19') { depthInches = 6.25; depthText = "6.25 Inches (2x6 Wall)"; }
    else if (rChoice === 'R30') { depthInches = 9.5; depthText = "9.5 Inches"; }
    else if (rChoice === 'R38') { depthInches = 12.0; depthText = "12.0 Inches"; }
    else if (rChoice === 'R49') { depthInches = 15.0; depthText = "15.0 Inches"; }
    else if (rChoice === 'R60') { depthInches = 18.5; depthText = "18.5 Inches"; }

    let totalBags = 0;
    let itemLabel = "Bags";

    if (currentInsulType === 'batts') {
        // Average batt package covers:
        // R-13: ~40 sq ft/bag | R-19: ~48 sq ft | R-30: ~31 sq ft | R-38: ~40 sq ft | R-49: ~30 sq ft
        let sqFtPerBag = 40;
        if (rChoice === 'R13' || rChoice === 'R15') sqFtPerBag = 40;
        else if (rChoice === 'R19') sqFtPerBag = 48;
        else if (rChoice === 'R30') sqFtPerBag = 31;
        else if (rChoice === 'R38') sqFtPerBag = 40;
        else if (rChoice === 'R49') sqFtPerBag = 30;
        else if (rChoice === 'R60') sqFtPerBag = 24;

        totalBags = Math.ceil(netAreaWithWaste / sqFtPerBag);
        itemLabel = `Bags (${rChoice} Batts)`;
    } else if (currentInsulType === 'blown') {
        // Blown cellulose: ~25-30 lbs/bag.
        // At R-38, 1 bag of cellulose covers ~30 sq ft.
        // At R-49, 1 bag covers ~22 sq ft.
        // At R-13, 1 bag covers ~85 sq ft.
        let sqFtPerBag = 30;
        if (rChoice === 'R13' || rChoice === 'R15') sqFtPerBag = 85;
        else if (rChoice === 'R19') sqFtPerBag = 60;
        else if (rChoice === 'R30') sqFtPerBag = 38;
        else if (rChoice === 'R38') sqFtPerBag = 30;
        else if (rChoice === 'R49') sqFtPerBag = 22;
        else if (rChoice === 'R60') sqFtPerBag = 18;

        totalBags = Math.ceil(netAreaWithWaste / sqFtPerBag);
        itemLabel = `Bags (Blown-In Cellulose)`;
    } else if (currentInsulType === 'board') {
        // 4x8 Rigid Foam Sheet = 32 sq ft per sheet
        totalBags = Math.ceil(netAreaWithWaste / 32);
        itemLabel = `Sheets (4'x8' Foam Board)`;
    }

    const totalVolumeCuFt = Math.round(area * (depthInches / 12));
    const estCost = totalBags * pBag;

    document.getElementById('resPrimary').innerText = `${totalBags} ${itemLabel}`;
    document.getElementById('resSummary').innerText = `Total Coverage: ${Math.round(netAreaWithWaste)} sq ft (with ${(wastePct*100)}% waste) \u2022 Depth: ${depthText} \u2022 Est. Cost: $${estCost.toFixed(2)}`;

    document.getElementById('valBags').innerText = `${totalBags}`;
    document.getElementById('valDepth').innerText = depthText;
    document.getElementById('valVolume').innerText = `${totalVolumeCuFt.toLocaleString()} cu ft`;
    document.getElementById('valCost').innerText = `$${estCost.toFixed(2)}`;

    document.getElementById('formulaText').innerHTML = `Calculation: <strong>${Math.round(netAreaWithWaste)} sq ft at ${rChoice} target (${depthText}) = ${totalBags} ${itemLabel}</strong>.`;
}

function setPreset(a, r) {
    document.getElementById('insulArea').value = a;
    document.getElementById('targetRValue').value = r;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_5be7e23a');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_5be7e23a');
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
