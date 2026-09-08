@extends('layouts.app', ['title' => 'Weight Converter - Convert Kilograms, Pounds, Grams, Ounces, Stone & Tons', 'platforms' => $platforms])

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
    <h1>Weight & Mass Converter</h1>

    <p class="tool-intro">
        Convert mass and weight between Metric (kilograms, grams, milligrams, metric tons) and Imperial/US units (pounds, ounces, stones, short tons). <strong>All conversions calculate instantly in your browser</strong> with exact precision.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any weight in either field — conversions recalculate instantly in real-time.</li>
        <li>Choose from Kilograms, Pounds, Grams, Ounces, Stones, Milligrams, Metric Tons, and Carats.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions directly.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/weight-converter" class="tool-tab-link active"><i class="fas fa-weight-hanging"></i> Weight Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
            <a href="/kg-to-pounds-converter" class="tool-tab-link"><i class="fas fa-arrows-left-right"></i> Kg to Pounds</a>
            <a href="/pounds-to-kg-converter" class="tool-tab-link"><i class="fas fa-arrows-left-right"></i> Pounds to Kg</a>
            <a href="/stone-to-pounds-converter" class="tool-tab-link"><i class="fas fa-arrows-left-right"></i> Stone to Pounds</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 Kilogram = 2.20462 Pounds</div>
                    <div class="unit-formula-text" id="summarySub">Standard international mass conversion</div>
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
                        <span>From Weight</span>
                        <span id="fromUnitCode">kg</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="tonne">Metric Ton (t)</option>
                        <option value="kg" selected>Kilogram (kg)</option>
                        <option value="g">Gram (g)</option>
                        <option value="mg">Milligram (mg)</option>
                        <option value="ug">Microgram (µg)</option>
                        <option value="lb">Pound (lb)</option>
                        <option value="oz">Ounce (oz)</option>
                        <option value="st">Stone (st)</option>
                        <option value="uston">US Short Ton (ton)</option>
                        <option value="ukton">Imperial Long Ton</option>
                        <option value="ct">Carat (ct)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1)">1 kg</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(5)">5 kg</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10)">10 kg</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(70)">70 kg</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100)">100 kg</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Weight</span>
                        <span id="toUnitCode">lb</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="2.20462" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="tonne">Metric Ton (t)</option>
                        <option value="kg">Kilogram (kg)</option>
                        <option value="g">Gram (g)</option>
                        <option value="mg">Milligram (mg)</option>
                        <option value="ug">Microgram (µg)</option>
                        <option value="lb" selected>Pound (lb)</option>
                        <option value="oz">Ounce (oz)</option>
                        <option value="st">Stone (st)</option>
                        <option value="uston">US Short Ton (ton)</option>
                        <option value="ukton">Imperial Long Ton</option>
                        <option value="ct">Carat (ct)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1, true)">1 lb</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(14, true)">14 lb (1 st)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(150, true)">150 lb</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(2000, true)">2,000 lb (1 ton)</button>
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
                    <i class="fas fa-scale-balanced" style="color: var(--tool-blue);"></i> Weight Equivalents:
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
        <h2>Weight & Mass Conversion Reference</h2>
        <p>
            In everyday language, "weight" and "mass" are often used interchangeably. Scientifically, mass is the amount of matter in an object (measured in kilograms), while weight is the gravitational force acting on that mass. For Earth-surface applications, standardized weight conversion ratios are universally applied.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Exact Legal Definition:</strong> 1 avoirdupois pound (lb) is internationally agreed to equal exactly <strong>0.45359237 kilograms (453.59237 grams)</strong>.
        </div>

        <h2>Standard Weight Conversion Factors</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Grams (g)</th>
                    <th>Pounds (lb)</th>
                    <th>Ounces (oz)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1 Kilogram (kg)</strong></td>
                    <td>1,000 g</td>
                    <td>2.20462 lb</td>
                    <td>35.274 oz</td>
                </tr>
                <tr>
                    <td><strong>1 Pound (lb)</strong></td>
                    <td>453.592 g</td>
                    <td>1.00 lb</td>
                    <td>16.00 oz</td>
                </tr>
                <tr>
                    <td><strong>1 Ounce (oz)</strong></td>
                    <td>28.3495 g</td>
                    <td>0.0625 lb (1/16 lb)</td>
                    <td>1.00 oz</td>
                </tr>
                <tr>
                    <td><strong>1 Stone (st)</strong></td>
                    <td>6,350.29 g / 6.35 kg</td>
                    <td>14.00 lb</td>
                    <td>224.00 oz</td>
                </tr>
                <tr>
                    <td><strong>1 Metric Ton (t)</strong></td>
                    <td>1,000,000 g / 1,000 kg</td>
                    <td>2,204.62 lb</td>
                    <td>35,274 oz</td>
                </tr>
                <tr>
                    <td><strong>1 US Short Ton</strong></td>
                    <td>907,185 g / 907.18 kg</td>
                    <td>2,000.00 lb</td>
                    <td>32,000 oz</td>
                </tr>
                <tr>
                    <td><strong>1 Carat (ct)</strong></td>
                    <td>0.20 g / 200 mg</td>
                    <td>0.000441 lb</td>
                    <td>0.00705 oz</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const weightUnits = {
    tonne: { name: 'Metric Ton (t)', toG: 1000000 },
    kg: { name: 'Kilogram (kg)', toG: 1000 },
    g: { name: 'Gram (g)', toG: 1 },
    mg: { name: 'Milligram (mg)', toG: 0.001 },
    ug: { name: 'Microgram (µg)', toG: 1e-6 },
    lb: { name: 'Pound (lb)', toG: 453.59237 },
    oz: { name: 'Ounce (oz)', toG: 28.349523125 },
    st: { name: 'Stone (st)', toG: 6350.29318 },
    uston: { name: 'US Short Ton', toG: 907184.74 },
    ukton: { name: 'Imperial Long Ton', toG: 1016046.9088 },
    ct: { name: 'Carat (ct)', toG: 0.2 }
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

        fromCode.textContent = fromU;
        toCode.textContent = toU;

        if (isNaN(val)) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${weightUnits[fromU].name} = 0 ${weightUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const grams = val * weightUnits[fromU].toG;
        const result = grams / weightUnits[toU].toG;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${weightUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${weightUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(grams, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const grams = val * weightUnits[toU].toG;
        const result = grams / weightUnits[fromU].toG;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${weightUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${weightUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(grams, fromU);
    }

    function updateMultiGrid(grams, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['kg', 'lb', 'g', 'oz', 'st', 'tonne', 'mg', 'ct'];
        displayKeys.forEach(k => {
            const val = grams / weightUnits[k].toG;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${weightUnits[k].name.split(' (')[0]}</span>
                <span class="unit-all-val">${formatNumber(val)} ${k}</span>
            `;
            multiGrid.appendChild(card);
        });
    }

    window.setQuickVal = function(val, isTo = false) {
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
        fromVal.value = '1';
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
