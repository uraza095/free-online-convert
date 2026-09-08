@extends('layouts.app', ['title' => 'Density Converter - Convert kg/m³, g/cm³, lb/ft³, lb/in³ & Specific Gravity', 'platforms' => $platforms])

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
    <h1>Density Converter</h1>

    <p class="tool-intro">
        Convert material, volumetric, and chemical substance densities across <strong>Kilograms per cubic meter (\(\text{kg/m}^3\)), Grams per cubic centimeter (\(\text{g/cm}^3\)), Pounds per cubic foot (\(\text{lb/ft}^3\)), Pounds per cubic inch (\(\text{lb/in}^3\)), and Specific Gravity / Water Density</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any substance density in either box — conversions calculate instantly.</li>
        <li>Select from standard scientific, fluid mechanics, material engineering, and Imperial density units.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/density-converter" class="tool-tab-link active"><i class="fas fa-layer-group"></i> Density Converter</a>
            <a href="/mass-converter" class="tool-tab-link"><i class="fas fa-atom"></i> Mass Converter</a>
            <a href="/volume-converter" class="tool-tab-link"><i class="fas fa-cube"></i> Volume Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 g/cm³ = 1,000 kg/m³ (Water Density)</div>
                    <div class="unit-formula-text" id="summarySub">Standard scientific material density conversion</div>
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
                        <span>From Density</span>
                        <span id="fromUnitCode">g/cm³</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="g_cm3" selected>Gram / Centimeter³ (g/cm³)</option>
                        <option value="kg_m3">Kilogram / Meter³ (kg/m³)</option>
                        <option value="kg_l">Kilogram / Liter (kg/L)</option>
                        <option value="g_l">Gram / Liter (g/L)</option>
                        <option value="lb_ft3">Pound / Foot³ (lb/ft³)</option>
                        <option value="lb_in3">Pound / Inch³ (lb/in³)</option>
                        <option value="lb_gal">Pound / US Gallon (lb/gal)</option>
                        <option value="sg">Specific Gravity (vs Water @ 4°C)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1)">1 g/cm³ (Water)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(2.7)">2.7 g/cm³ (Aluminum)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(7.85)">7.85 g/cm³ (Steel)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(19.3)">19.3 g/cm³ (Gold)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Density</span>
                        <span id="toUnitCode">kg/m³</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="1000" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="g_cm3">Gram / Centimeter³ (g/cm³)</option>
                        <option value="kg_m3" selected>Kilogram / Meter³ (kg/m³)</option>
                        <option value="kg_l">Kilogram / Liter (kg/L)</option>
                        <option value="g_l">Gram / Liter (g/L)</option>
                        <option value="lb_ft3">Pound / Foot³ (lb/ft³)</option>
                        <option value="lb_in3">Pound / Inch³ (lb/in³)</option>
                        <option value="lb_gal">Pound / US Gallon (lb/gal)</option>
                        <option value="sg">Specific Gravity (vs Water @ 4°C)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000, true, 'kg_m3')">1,000 kg/m³ (Water)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(62.428, true, 'lb_ft3')">62.43 lb/ft³</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(8.345, true, 'lb_gal')">8.345 lb/gal</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(0.284, true, 'lb_in3')">0.284 lb/in³ (Steel)</button>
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
                    <i class="fas fa-cubes-stacked" style="color: var(--tool-blue);"></i> Equivalent Density Values:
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
        <h2>Density Physics Reference & Material Properties</h2>
        <p>
            Density is defined as mass per unit volume of a substance (\(\rho = \frac{m}{V}\)). In the SI system, density is measured in <strong>kilograms per cubic meter (\(\text{kg/m}^3\))</strong>.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Water Reference Point:</strong>
            Pure liquid water at 4°C has a density of exactly <strong>\(1.000\text{ g/cm}^3 = 1,000\text{ kg/m}^3 = 1.000\text{ kg/L} = 62.428\text{ lb/ft}^3 = 8.3454\text{ lb/US gal}\)</strong>.
        </div>

        <h2>Common Material Densities</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Material / Substance</th>
                    <th>\(\text{g/cm}^3\)</th>
                    <th>\(\text{kg/m}^3\)</th>
                    <th>\(\text{lb/ft}^3\)</th>
                    <th>\(\text{lb/in}^3\)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Air (at sea level, 20°C)</strong></td>
                    <td>0.001204</td>
                    <td>1.204</td>
                    <td>0.07517</td>
                    <td>0.0000435</td>
                </tr>
                <tr>
                    <td><strong>Gasoline / Petrol</strong></td>
                    <td>0.74</td>
                    <td>740</td>
                    <td>46.20</td>
                    <td>0.02673</td>
                </tr>
                <tr>
                    <td><strong>Pure Water (@ 4°C)</strong></td>
                    <td>1.00</td>
                    <td>1,000</td>
                    <td>62.43</td>
                    <td>0.03613</td>
                </tr>
                <tr>
                    <td><strong>Concrete</strong></td>
                    <td>2.40</td>
                    <td>2,400</td>
                    <td>149.83</td>
                    <td>0.08671</td>
                </tr>
                <tr>
                    <td><strong>Aluminum</strong></td>
                    <td>2.70</td>
                    <td>2,700</td>
                    <td>168.56</td>
                    <td>0.09754</td>
                </tr>
                <tr>
                    <td><strong>Carbon Steel</strong></td>
                    <td>7.85</td>
                    <td>7,850</td>
                    <td>490.06</td>
                    <td>0.28360</td>
                </tr>
                <tr>
                    <td><strong>Lead</strong></td>
                    <td>11.34</td>
                    <td>11,340</td>
                    <td>707.93</td>
                    <td>0.40968</td>
                </tr>
                <tr>
                    <td><strong>Gold (24K)</strong></td>
                    <td>19.32</td>
                    <td>19,320</td>
                    <td>1,206.11</td>
                    <td>0.69798</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const densityUnits = {
    kg_m3: { name: 'Kilogram / Meter³ (kg/m³)', toKgM3: 1 },
    g_cm3: { name: 'Gram / Centimeter³ (g/cm³)', toKgM3: 1000 },
    kg_l: { name: 'Kilogram / Liter (kg/L)', toKgM3: 1000 },
    g_l: { name: 'Gram / Liter (g/L)', toKgM3: 1 },
    lb_ft3: { name: 'Pound / Foot³ (lb/ft³)', toKgM3: 16.01846337396 },
    lb_in3: { name: 'Pound / Inch³ (lb/in³)', toKgM3: 27679.90471019 },
    lb_gal: { name: 'Pound / US Gallon (lb/gal)', toKgM3: 119.8264273 },
    sg: { name: 'Specific Gravity', toKgM3: 1000 }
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
        return parseFloat(num.toFixed(5)).toString();
    }

    function calcFromTo() {
        const val = parseFloat(fromVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        fromCode.textContent = fromSelect.options[fromSelect.selectedIndex].text.split(' (')[1]?.replace(')', '') || fromU;
        toCode.textContent = toSelect.options[toSelect.selectedIndex].text.split(' (')[1]?.replace(')', '') || toU;

        if (isNaN(val)) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${densityUnits[fromU].name} = 0 ${densityUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const kgM3 = val * densityUnits[fromU].toKgM3;
        const result = kgM3 / densityUnits[toU].toKgM3;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${densityUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${densityUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(kgM3, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const kgM3 = val * densityUnits[toU].toKgM3;
        const result = kgM3 / densityUnits[fromU].toKgM3;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${densityUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${densityUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(kgM3, fromU);
    }

    function updateMultiGrid(kgM3, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['g_cm3', 'kg_m3', 'lb_ft3', 'lb_in3', 'lb_gal', 'kg_l'];
        displayKeys.forEach(k => {
            const val = kgM3 / densityUnits[k].toKgM3;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${densityUnits[k].name.split(' (')[0]}</span>
                <span class="unit-all-val">${formatNumber(val)}</span>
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
