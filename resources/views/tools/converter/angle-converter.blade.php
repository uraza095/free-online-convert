@extends('layouts.app', ['title' => 'Angle Converter - Convert Degrees, Radians, Gradians, Arcminutes & Turns', 'platforms' => $platforms])

@section('content')
<style>
:root {
    --tool-blue: #2563eb;
    --tool-blue-hover: #1d4ed8;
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

.tool-steps-list {
    margin: 0 0 28px 0;
    padding-left: 20px;
    color: #475569;
    font-size: 14px;
    line-height: 1.6;
}

.tool-steps-list li {
    margin-bottom: 6px;
}

.tool-converter-card {
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    margin-bottom: 48px;
}

.tool-tabs {
    display: flex;
    background: #f1f5f9;
    border-bottom: 1px solid var(--tool-border);
    padding: 8px 12px 0;
    gap: 6px;
    overflow-x: auto;
}

.tool-tab-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 14px;
    background: transparent;
    border: 0;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    color: var(--tool-text-muted);
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.tool-tab-link:hover {
    color: var(--tool-blue);
    background: rgba(255, 255, 255, 0.5);
}

.tool-tab-link.active {
    background: #ffffff;
    color: var(--tool-blue);
    box-shadow: 0 -2px 6px rgba(0,0,0,0.02);
}

.tool-converter-body {
    padding: 28px 24px;
}

.unit-grid-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}

.unit-box {
    background: var(--tool-bg-light);
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.unit-box-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--tool-text-muted);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.unit-input-field {
    width: 100%;
    box-sizing: border-box;
    padding: 14px 16px;
    font-size: 20px;
    font-weight: 700;
    color: var(--tool-text-dark);
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 10px;
    outline: none;
    transition: all 0.15s ease;
}

.unit-input-field:focus {
    border-color: var(--tool-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.unit-select-field {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    font-size: 14px;
    font-weight: 600;
    color: var(--tool-text-dark);
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 10px;
    outline: none;
    cursor: pointer;
}

.unit-select-field:focus {
    border-color: var(--tool-blue);
}

.unit-swap-row {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: -10px 0 14px;
}

.unit-swap-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ffffff;
    border: 1px solid var(--tool-border);
    color: var(--tool-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.unit-swap-btn:hover {
    background: var(--tool-blue);
    color: #ffffff;
    transform: rotate(180deg);
}

.unit-quick-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 8px;
}

.unit-chip {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    background: #ffffff;
    border: 1px solid var(--tool-border);
    color: var(--tool-text-dark);
    cursor: pointer;
    transition: all 0.15s ease;
}

.unit-chip:hover {
    border-color: var(--tool-blue);
    color: var(--tool-blue);
}

.unit-result-summary {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 12px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.unit-result-text {
    font-size: 18px;
    font-weight: 700;
    color: #1e3a8a;
}

.unit-formula-text {
    font-size: 12.5px;
    color: #3b82f6;
    margin-top: 2px;
}

.unit-all-conversions {
    margin-top: 24px;
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 18px;
}

.unit-all-title {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--tool-text-dark);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.unit-all-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
}

.unit-all-card {
    background: var(--tool-bg-light);
    border: 1px solid var(--tool-border);
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 13px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.unit-all-val {
    font-weight: 700;
    color: var(--tool-blue);
}

.tool-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid var(--tool-border);
}

.tool-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    border: 0;
    transition: all 0.15s ease;
}

.tool-btn-copy {
    background: var(--tool-blue);
    color: #ffffff;
}

.tool-btn-copy:hover {
    background: var(--tool-blue-hover);
}

.tool-btn-clear {
    background: #f1f5f9;
    color: #475569;
}

.tool-btn-clear:hover {
    background: #e2e8f0;
    color: #0f172a;
}

/* Article / Educational Section */
.tool-article {
    border-top: 1px solid var(--tool-border);
    padding-top: 36px;
    line-height: 1.7;
    color: #334155;
}

.tool-article h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--tool-text-dark);
    margin: 32px 0 14px 0;
}

.tool-article h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--tool-text-dark);
    margin: 24px 0 10px 0;
}

.tool-article p {
    margin-bottom: 16px;
}

.tool-callout {
    border-radius: 10px;
    padding: 16px 20px;
    margin: 20px 0;
    font-size: 14px;
}

.tool-callout-blue {
    background: #eff6ff;
    border-left: 4px solid var(--tool-blue);
    color: #1e40af;
}

.unit-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 13.5px;
}

.unit-table th, .unit-table td {
    padding: 12px 14px;
    border: 1px solid var(--tool-border);
    text-align: left;
}

.unit-table th {
    background: #f8fafc;
    font-weight: 700;
    color: var(--tool-text-dark);
}

@media (max-width: 640px) {
    .unit-grid-layout { grid-template-columns: 1fr; }
    .tool-page h1 { font-size: 26px; }
}
</style>

<div class="tool-page">
    <h1>Angle Converter</h1>

    <p class="tool-intro">
        Convert geometric, trigonometric, navigation, and astronomical angles between <strong>Degrees (°), Radians (rad), Gradians (gon / grad), Arcminutes (′), Arcseconds (″), Milliradians (mrad), and Turns / Circles</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any angular value in either field — calculations update in real-time.</li>
        <li>Select from standard geometric degrees, SI radians, ballistic milliradians, or full turns.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/angle-converter" class="tool-tab-link active"><i class="fas fa-compass-drafting"></i> Angle Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">180 Degrees = 3.14159 Radians (π rad)</div>
                    <div class="unit-formula-text" id="summarySub">Standard geometric to trigonometric angle conversion</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Two-Way Input Grid -->
            <div class="unit-grid-layout">
                <!-- From Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>From Angle</span>
                        <span id="fromUnitCode">°</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="180" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="deg" selected>Degrees (°)</option>
                        <option value="rad">Radians (rad)</option>
                        <option value="grad">Gradians / Gons (grad / gon)</option>
                        <option value="arcmin">Arcminutes (′)</option>
                        <option value="arcsec">Arcseconds (″)</option>
                        <option value="mrad">Milliradians (mrad)</option>
                        <option value="turn">Full Turn / Revolution (rev)</option>
                        <option value="quad">Quadrant / Right Angle</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(30)">30°</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(45)">45°</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(90)">90° (Right Angle)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(180)">180° (Straight)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(360)">360° (Full Turn)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Angle</span>
                        <span id="toUnitCode">rad</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="3.141593" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="deg">Degrees (°)</option>
                        <option value="rad" selected>Radians (rad)</option>
                        <option value="grad">Gradians / Gons (grad / gon)</option>
                        <option value="arcmin">Arcminutes (′)</option>
                        <option value="arcsec">Arcseconds (″)</option>
                        <option value="mrad">Milliradians (mrad)</option>
                        <option value="turn">Full Turn / Revolution (rev)</option>
                        <option value="quad">Quadrant / Right Angle</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1.570796, true, 'rad')">π/2 rad (90°)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(3.141593, true, 'rad')">π rad (180°)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(6.283185, true, 'rad')">2π rad (360°)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100, true, 'grad')">100 Grad (90°)</button>
                    </div>
                </div>
            </div>

            <!-- Swap Button -->
            <div class="unit-swap-row">
                <button type="button" class="unit-swap-btn" id="swapUnitsBtn" title="Swap Units">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-circle-notch" style="color: var(--tool-blue);"></i> Equivalent Angular Measurements:
                </div>
                <div class="unit-all-grid" id="multiUnitGrid">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <!-- Bottom Actions -->
            <div class="tool-toolbar">
                <div style="font-size: 12.5px; color: #64748b;">
                    <i class="fas fa-shield-halved" style="color: #10b981;"></i> 100% Client-side Calculation
                </div>
                <button type="button" class="tool-btn tool-btn-clear" id="resetInputsBtn">
                    <i class="fas fa-rotate-left"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Educational Guide -->
    <div class="tool-article">
        <h2>Angular Units & Geometric Trigonometry Reference</h2>
        <p>
            An angle measures the amount of turn between two intersecting lines or rays. In the International System of Units (SI), the derived unit of plane angular measurement is the <strong>radian (rad)</strong>.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Trigonometric Constants:</strong>
            <ul>
                <li>\(1\text{ radian} = \frac{180^{\circ}}{\pi} \approx 57.2957795^{\circ}\)</li>
                <li>\(1^{\circ} = \frac{\pi}{180} \approx 0.01745329\text{ radians}\)</li>
                <li>\(1\text{ Full Circle (Turn)} = 360^{\circ} = 2\pi\text{ radians} = 400\text{ gradians}\)</li>
                <li>\(1^{\circ} = 60\text{ arcminutes (')} = 3,600\text{ arcseconds ('')}\)</li>
            </ul>
        </div>

        <h2>Standard Angular Reference Points</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Angle Description</th>
                    <th>Degrees (°)</th>
                    <th>Radians (rad)</th>
                    <th>Gradians (gon)</th>
                    <th>Turns (rev)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Acute Standard Angle</strong></td>
                    <td>30°</td>
                    <td>\(\pi/6 \approx 0.5236\text{ rad}\)</td>
                    <td>33.33 gon</td>
                    <td>1/12 turn</td>
                </tr>
                <tr>
                    <td><strong>Acute Common Angle</strong></td>
                    <td>45°</td>
                    <td>\(\pi/4 \approx 0.7854\text{ rad}\)</td>
                    <td>50.00 gon</td>
                    <td>1/8 turn</td>
                </tr>
                <tr>
                    <td><strong>Right Angle / Quadrant</strong></td>
                    <td>90°</td>
                    <td>\(\pi/2 \approx 1.5708\text{ rad}\)</td>
                    <td>100.00 gon</td>
                    <td>1/4 turn</td>
                </tr>
                <tr>
                    <td><strong>Straight Angle</strong></td>
                    <td>180°</td>
                    <td>\(\pi \approx 3.14159\text{ rad}\)</td>
                    <td>200.00 gon</td>
                    <td>1/2 turn</td>
                </tr>
                <tr>
                    <td><strong>Full Revolution</strong></td>
                    <td>360°</td>
                    <td>\(2\pi \approx 6.28318\text{ rad}\)</td>
                    <td>400.00 gon</td>
                    <td>1.00 turn</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const angleUnits = {
    deg: { name: 'Degrees (°)', toDeg: 1 },
    rad: { name: 'Radians (rad)', toDeg: 180 / Math.PI },
    grad: { name: 'Gradians (grad)', toDeg: 0.9 },
    arcmin: { name: 'Arcminutes (′)', toDeg: 1 / 60 },
    arcsec: { name: 'Arcseconds (″)', toDeg: 1 / 3600 },
    mrad: { name: 'Milliradians (mrad)', toDeg: (180 / Math.PI) * 0.001 },
    turn: { name: 'Full Turn (rev)', toDeg: 360 },
    quad: { name: 'Quadrant (Right Angle)', toDeg: 90 }
};

document.addEventListener('DOMContentLoaded', function() {
    const fromSelect = document.getElementById('fromUnitSelect');
    const toSelect = document.getElementById('toUnitSelect');
    const fromVal = document.getElementById('fromValue');
    const toVal = document.getElementById('toValue');
    const fromCode = document.getElementById('fromUnitCode');
    const toCode = document.getElementById('toUnitCode');
    const summaryFormula = document.getElementById('summaryFormula');
    const multiGrid = document.getElementById('multiUnitGrid');
    const swapBtn = document.getElementById('swapUnitsBtn');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    function formatNumber(num) {
        if (isNaN(num)) return '0';
        if (Math.abs(num) < 0.000001 && num !== 0) {
            return num.toExponential(6);
        }
        return parseFloat(num.toFixed(6)).toString();
    }

    function calcFromTo() {
        const val = parseFloat(fromVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        fromCode.textContent = fromU === 'deg' ? '°' : fromU;
        toCode.textContent = toU === 'deg' ? '°' : toU;

        if (isNaN(val)) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${angleUnits[fromU].name} = 0 ${angleUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const deg = val * angleUnits[fromU].toDeg;
        const result = deg / angleUnits[toU].toDeg;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${angleUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${angleUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(deg, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const deg = val * angleUnits[toU].toDeg;
        const result = deg / angleUnits[fromU].toDeg;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${angleUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${angleUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(deg, fromU);
    }

    function updateMultiGrid(deg, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['deg', 'rad', 'grad', 'arcmin', 'arcsec', 'mrad', 'turn'];
        displayKeys.forEach(k => {
            const val = deg / angleUnits[k].toDeg;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${angleUnits[k].name.split(' (')[0]}</span>
                <span class="unit-all-val">${formatNumber(val)} ${k === 'deg' ? '°' : k}</span>
            `;
            multiGrid.appendChild(card);
        });
    }

    window.setQuickVal = function(val, isTo = false, unit = null) {
        if (unit) {
            if (isTo) toSelect.value = unit;
            else fromSelect.value = unit;
        }
        if (isTo) {
            toVal.value = val;
            calcToFrom();
        } else {
            fromVal.value = val;
            calcFromTo();
        }
    };

    fromVal.addEventListener('input', calcFromTo);
    toVal.addEventListener('input', calcToFrom);
    fromSelect.addEventListener('change', calcFromTo);
    toSelect.addEventListener('change', calcFromTo);

    swapBtn.addEventListener('click', () => {
        const temp = fromSelect.value;
        fromSelect.value = toSelect.value;
        toSelect.value = temp;
        calcFromTo();
    });

    resetBtn.addEventListener('click', () => {
        fromVal.value = '180';
        calcFromTo();
    });

    copyBtn.addEventListener('click', () => {
        const text = `${fromVal.value} ${fromSelect.options[fromSelect.selectedIndex].text} = ${toVal.value} ${toSelect.options[toSelect.selectedIndex].text}`;
        navigator.clipboard.writeText(text).then(() => {
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy Result';
            }, 2000);
        });
    });

    // Init
    calcFromTo();
});
</script>
@endpush
@endsection
