@extends('layouts.app', ['title' => 'Area Converter - Convert Square Feet, Meters, Acres, Hectares & Miles', 'platforms' => $platforms])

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
    <h1>Area Converter</h1>

    <p class="tool-intro">
        Convert land, floor plan, and surface area measurements between <strong>Square Feet, Square Meters, Acres, Hectares, Square Yards, Square Kilometers, and Square Miles</strong> with instant two-way calculation.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any surface area in either input field — calculations update in real-time.</li>
        <li>Select from standard real estate, agricultural, and metric units.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/area-converter" class="tool-tab-link active"><i class="fas fa-vector-square"></i> Area Converter</a>
            <a href="/length-converter" class="tool-tab-link"><i class="fas fa-ruler"></i> Length Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 Square Meter = 10.7639 Square Feet</div>
                    <div class="unit-formula-text" id="summarySub">Standard international surface area conversion</div>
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
                        <span>From Area</span>
                        <span id="fromUnitCode">sqm</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="sqm" selected>Square Meter (m²)</option>
                        <option value="sqft">Square Foot (sq ft / ft²)</option>
                        <option value="acre">Acre (ac)</option>
                        <option value="ha">Hectare (ha)</option>
                        <option value="sqyd">Square Yard (sq yd / yd²)</option>
                        <option value="sqin">Square Inch (sq in / in²)</option>
                        <option value="sqkm">Square Kilometer (km²)</option>
                        <option value="sqmi">Square Mile (sq mi / mi²)</option>
                        <option value="sqcm">Square Centimeter (cm²)</option>
                        <option value="sqmm">Square Millimeter (mm²)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1)">1 m²</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10)">10 m²</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100)">100 m²</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(500)">500 m²</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000)">1,000 m²</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Area</span>
                        <span id="toUnitCode">sqft</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="10.7639" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="sqm">Square Meter (m²)</option>
                        <option value="sqft" selected>Square Foot (sq ft / ft²)</option>
                        <option value="acre">Acre (ac)</option>
                        <option value="ha">Hectare (ha)</option>
                        <option value="sqyd">Square Yard (sq yd / yd²)</option>
                        <option value="sqin">Square Inch (sq in / in²)</option>
                        <option value="sqkm">Square Kilometer (km²)</option>
                        <option value="sqmi">Square Mile (sq mi / mi²)</option>
                        <option value="sqcm">Square Centimeter (cm²)</option>
                        <option value="sqmm">Square Millimeter (mm²)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(500, true)">500 sq ft</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000, true)">1,000 sq ft</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(2000, true)">2,000 sq ft</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(43560, true)">1 Acre (43,560 sq ft)</button>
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
                    <i class="fas fa-chart-area" style="color: var(--tool-blue);"></i> Equivalent Area Measurements:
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
        <h2>Area & Land Measurement Reference</h2>
        <p>
            Area represents the size of a two-dimensional surface or region, measured in square units. In architectural plans, residential real estate, and land deeds, accurate conversion between metric (square meters, hectares) and imperial/customary units (square feet, acres) is essential.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Key Acre Fact:</strong> 1 Acre is legally defined as exactly <strong>43,560 square feet</strong> or approximately <strong>4,046.86 square meters</strong> (0.4047 hectares).
        </div>

        <h2>Standard Area Conversion Factors</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Square Meters (\(\text{m}^2\))</th>
                    <th>Square Feet (\(\text{ft}^2\))</th>
                    <th>Acres / Hectares</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1 Square Meter (\(\text{m}^2\))</strong></td>
                    <td>1 \(\text{m}^2\)</td>
                    <td>10.7639 \(\text{ft}^2\)</td>
                    <td>0.000247 ac / 0.0001 ha</td>
                </tr>
                <tr>
                    <td><strong>1 Square Foot (\(\text{ft}^2\))</strong></td>
                    <td>0.092903 \(\text{m}^2\)</td>
                    <td>1 \(\text{ft}^2\)</td>
                    <td>1/43,560 ac</td>
                </tr>
                <tr>
                    <td><strong>1 Acre (ac)</strong></td>
                    <td>4,046.856 \(\text{m}^2\)</td>
                    <td>43,560 \(\text{ft}^2\)</td>
                    <td>0.404686 ha</td>
                </tr>
                <tr>
                    <td><strong>1 Hectare (ha)</strong></td>
                    <td>10,000 \(\text{m}^2\)</td>
                    <td>107,639 \(\text{ft}^2\)</td>
                    <td>2.47105 ac</td>
                </tr>
                <tr>
                    <td><strong>1 Square Yard (\(\text{yd}^2\))</strong></td>
                    <td>0.836127 \(\text{m}^2\)</td>
                    <td>9 \(\text{ft}^2\)</td>
                    <td>0.0002066 ac</td>
                </tr>
                <tr>
                    <td><strong>1 Square Kilometer (\(\text{km}^2\))</strong></td>
                    <td>1,000,000 \(\text{m}^2\)</td>
                    <td>10,763,910 \(\text{ft}^2\)</td>
                    <td>100 ha / 247.105 ac</td>
                </tr>
                <tr>
                    <td><strong>1 Square Mile (\(\text{mi}^2\))</strong></td>
                    <td>2,589,988 \(\text{m}^2\)</td>
                    <td>27,878,400 \(\text{ft}^2\)</td>
                    <td>640 acres / 258.999 ha</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const areaUnits = {
    sqkm: { name: 'Square Kilometer (km²)', toSqm: 1e6 },
    sqm: { name: 'Square Meter (m²)', toSqm: 1 },
    sqcm: { name: 'Square Centimeter (cm²)', toSqm: 1e-4 },
    sqmm: { name: 'Square Millimeter (mm²)', toSqm: 1e-6 },
    ha: { name: 'Hectare (ha)', toSqm: 10000 },
    acre: { name: 'Acre (ac)', toSqm: 4046.8564224 },
    sqmi: { name: 'Square Mile (mi²)', toSqm: 2589988.110336 },
    sqyd: { name: 'Square Yard (yd²)', toSqm: 0.83612736 },
    sqft: { name: 'Square Foot (ft²)', toSqm: 0.09290304 },
    sqin: { name: 'Square Inch (in²)', toSqm: 0.00064516 }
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
            summaryFormula.textContent = `0 ${areaUnits[fromU].name} = 0 ${areaUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const sqm = val * areaUnits[fromU].toSqm;
        const result = sqm / areaUnits[toU].toSqm;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${areaUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${areaUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(sqm, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const sqm = val * areaUnits[toU].toSqm;
        const result = sqm / areaUnits[fromU].toSqm;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${areaUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${areaUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(sqm, fromU);
    }

    function updateMultiGrid(sqm, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['sqm', 'sqft', 'acre', 'ha', 'sqyd', 'sqmi', 'sqkm'];
        displayKeys.forEach(k => {
            const val = sqm / areaUnits[k].toSqm;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${areaUnits[k].name.split(' (')[0]}</span>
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
