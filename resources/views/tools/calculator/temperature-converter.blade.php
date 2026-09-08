@extends('layouts.app', ['title' => 'Temperature Converter - Convert Celsius, Fahrenheit, Kelvin & Rankine', 'platforms' => $platforms])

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
    <h1>Temperature Converter</h1>

    <p class="tool-intro">
        Convert thermal measurements between <strong>Celsius (°C), Fahrenheit (°F), Kelvin (K), and Rankine (°R)</strong> with exact thermodynamic conversion formulas and real-time live bi-directional calculation.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any temperature value in either box — conversions recalculate instantly.</li>
        <li>Select from standard temperature scales (°C, °F, K, °R).</li>
        <li>Click <strong>Copy Result</strong> to copy formatted temperature values to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/temperature-converter" class="tool-tab-link active"><i class="fas fa-temperature-high"></i> Temperature Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
            <a href="/color/temperature" class="tool-tab-link"><i class="fas fa-palette"></i> Color Temperature</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">0 °C = 32 °F</div>
                    <div class="unit-formula-text" id="summarySub">Exact thermodynamic conversion</div>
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
                        <span>From Temperature</span>
                        <span id="fromUnitCode">°C</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="0" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="c" selected>Celsius (°C)</option>
                        <option value="f">Fahrenheit (°F)</option>
                        <option value="k">Kelvin (K)</option>
                        <option value="r">Rankine (°R)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(0)">0 °C (Freezing)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(20)">20 °C (Room)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(37)">37 °C (Body)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100)">100 °C (Boiling)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Temperature</span>
                        <span id="toUnitCode">°F</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="32" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="c">Celsius (°C)</option>
                        <option value="f" selected>Fahrenheit (°F)</option>
                        <option value="k">Kelvin (K)</option>
                        <option value="r">Rankine (°R)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(32, true)">32 °F</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(68, true)">68 °F</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(98.6, true)">98.6 °F</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(212, true)">212 °F</button>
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
                    <i class="fas fa-thermometer-half" style="color: var(--tool-blue);"></i> Equivalent Thermal Scales:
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
        <h2>Temperature Conversion Formulas & Scales</h2>
        <p>
            Temperature measures the average kinetic energy of atoms or molecules in a substance. Different scales are used for scientific, meteorological, and everyday culinary purposes.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Key Thermal Constants:</strong>
            <ul>
                <li><strong>Celsius to Fahrenheit:</strong> \(^{\circ}\text{F} = (^{\circ}\text{C} \times \frac{9}{5}) + 32\)</li>
                <li><strong>Fahrenheit to Celsius:</strong> \(^{\circ}\text{C} = (^{\circ}\text{F} - 32) \times \frac{5}{9}\)</li>
                <li><strong>Celsius to Kelvin:</strong> \(\text{K} = ^{\circ}\text{C} + 273.15\)</li>
                <li><strong>Kelvin to Celsius:</strong> \(^{\circ}\text{C} = \text{K} - 273.15\)</li>
            </ul>
        </div>

        <h2>Benchmark Temperature Points</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Physical Phenomenon</th>
                    <th>Celsius (°C)</th>
                    <th>Fahrenheit (°F)</th>
                    <th>Kelvin (K)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Absolute Zero</strong></td>
                    <td>-273.15 °C</td>
                    <td>-459.67 °F</td>
                    <td>0 K</td>
                </tr>
                <tr>
                    <td><strong>Water Freezing Point</strong></td>
                    <td>0 °C</td>
                    <td>32 °F</td>
                    <td>273.15 K</td>
                </tr>
                <tr>
                    <td><strong>Comfortable Room Temperature</strong></td>
                    <td>20 to 22 °C</td>
                    <td>68 to 71.6 °F</td>
                    <td>293.15 to 295.15 K</td>
                </tr>
                <tr>
                    <td><strong>Human Body Temperature</strong></td>
                    <td>37 °C</td>
                    <td>98.6 °F</td>
                    <td>310.15 K</td>
                </tr>
                <tr>
                    <td><strong>Water Boiling Point (at 1 atm)</strong></td>
                    <td>100 °C</td>
                    <td>212 °F</td>
                    <td>373.15 K</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const tempCalculators = {
    c: {
        name: 'Celsius (°C)',
        toC: x => x,
        fromC: x => x
    },
    f: {
        name: 'Fahrenheit (°F)',
        toC: x => (x - 32) * (5/9),
        fromC: x => (x * 9/5) + 32
    },
    k: {
        name: 'Kelvin (K)',
        toC: x => x - 273.15,
        fromC: x => x + 273.15
    },
    r: {
        name: 'Rankine (°R)',
        toC: x => (x - 491.67) * (5/9),
        fromC: x => (x + 273.15) * (9/5)
    }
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
        return parseFloat(num.toFixed(4)).toString();
    }

    function calcFromTo() {
        const val = parseFloat(fromVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        fromCode.textContent = tempCalculators[fromU].name.split(' (')[1].replace(')', '');
        toCode.textContent = tempCalculators[toU].name.split(' (')[1].replace(')', '');

        if (isNaN(val)) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${tempCalculators[fromU].name} = 0 ${tempCalculators[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const c = tempCalculators[fromU].toC(val);
        const result = tempCalculators[toU].fromC(c);
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${tempCalculators[fromU].name.split(' (')[1].replace(')', '')} = ${formatNumber(result)} ${tempCalculators[toU].name.split(' (')[1].replace(')', '')}`;
        updateMultiGrid(c, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const c = tempCalculators[toU].toC(val);
        const result = tempCalculators[fromU].fromC(c);
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${tempCalculators[fromU].name.split(' (')[1].replace(')', '')} = ${toVal.value} ${tempCalculators[toU].name.split(' (')[1].replace(')', '')}`;
        updateMultiGrid(c, fromU);
    }

    function updateMultiGrid(c, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['c', 'f', 'k', 'r'];
        displayKeys.forEach(k => {
            const val = tempCalculators[k].fromC(c);
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${tempCalculators[k].name}</span>
                <span class="unit-all-val">${formatNumber(val)}</span>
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
        fromVal.value = '0';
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
