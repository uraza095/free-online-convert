@extends('layouts.app', ['title' => 'Fuel Economy Converter - Convert MPG (US), MPG (UK), L/100km & km/L', 'platforms' => $platforms])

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
    <h1>Fuel Economy & Consumption Converter</h1>

    <p class="tool-intro">
        Convert automotive fuel efficiency and gas consumption ratings across <strong>Miles per Gallon (US MPG), Miles per Gallon (UK / Imperial MPG), Liters per 100 Kilometers (L/100km), Kilometers per Liter (km/L), and Gallons per 100 Miles</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any fuel economy or consumption rating in either box — both fields update instantly.</li>
        <li>Converts both distance-per-volume (MPG, km/L) and volume-per-distance (L/100km) formulations.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/fuel-economy-converter" class="tool-tab-link active"><i class="fas fa-gas-pump"></i> Fuel Economy Converter</a>
            <a href="/speed-converter" class="tool-tab-link"><i class="fas fa-gauge-high"></i> Speed Converter</a>
            <a href="/distance-converter" class="tool-tab-link"><i class="fas fa-route"></i> Distance Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">30 MPG (US) = 7.84 L/100km</div>
                    <div class="unit-formula-text" id="summarySub">Standard international automotive fuel economy conversion</div>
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
                        <span>From Economy / Consumption</span>
                        <span id="fromUnitCode">mpg_us</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="30" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="mpg_us" selected>Miles / Gallon (US MPG)</option>
                        <option value="mpg_uk">Miles / Gallon (Imperial / UK MPG)</option>
                        <option value="l100km">Liters / 100 km (L/100km)</option>
                        <option value="km_l">Kilometers / Liter (km/L)</option>
                        <option value="gal_100mi">US Gallons / 100 Miles</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(20)">20 MPG (Truck/SUV)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(30)">30 MPG (Sedan)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(45)">45 MPG (Hybrid)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(60)">60 MPG (PHEV)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Economy / Consumption</span>
                        <span id="toUnitCode">l100km</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="7.84" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="mpg_us">Miles / Gallon (US MPG)</option>
                        <option value="mpg_uk">Miles / Gallon (Imperial / UK MPG)</option>
                        <option value="l100km" selected>Liters / 100 km (L/100km)</option>
                        <option value="km_l">Kilometers / Liter (km/L)</option>
                        <option value="gal_100mi">US Gallons / 100 Miles</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(5, true, 'l100km')">5.0 L/100km (Eco)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(7.5, true, 'l100km')">7.5 L/100km (Avg)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10, true, 'l100km')">10.0 L/100km</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(15, true, 'km_l')">15 km/L</button>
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
                    <i class="fas fa-gauge" style="color: var(--tool-blue);"></i> Equivalent Fuel Economy Ratings:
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
        <h2>Fuel Economy & Consumption Mathematics</h2>
        <p>
            Automotive fuel performance is expressed in two inverse ways:
            <strong>Efficiency (distance per volume of fuel)</strong> like US MPG and km/L, where higher numbers are better; and 
            <strong>Consumption (volume of fuel needed per fixed distance)</strong> like L/100km, where lower numbers indicate superior fuel economy.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Key Formulas:</strong>
            <ul>
                <li>\(\text{L/100km} = \frac{235.214583}{\text{US MPG}}\)</li>
                <li>\(\text{L/100km} = \frac{282.481}{\text{Imperial MPG}}\)</li>
                <li>\(\text{1 km/L} \approx 2.35215\text{ US MPG} \approx 2.82481\text{ UK MPG}\)</li>
                <li>\(\text{1 UK MPG} \approx 1.20095\text{ US MPG}\) (because 1 Imperial gallon is 20% larger than 1 US gallon)</li>
            </ul>
        </div>

        <h2>Benchmark Fuel Economy Comparison</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Vehicle Class</th>
                    <th>US MPG</th>
                    <th>UK MPG</th>
                    <th>L/100km</th>
                    <th>km/L</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>High-Consumption Truck / V8</strong></td>
                    <td>15 MPG</td>
                    <td>18.0 MPG</td>
                    <td>15.68 L/100km</td>
                    <td>6.38 km/L</td>
                </tr>
                <tr>
                    <td><strong>Standard Crossover / SUV</strong></td>
                    <td>25 MPG</td>
                    <td>30.0 MPG</td>
                    <td>9.41 L/100km</td>
                    <td>10.63 km/L</td>
                </tr>
                <tr>
                    <td><strong>Midsize Sedan</strong></td>
                    <td>32 MPG</td>
                    <td>38.4 MPG</td>
                    <td>7.35 L/100km</td>
                    <td>13.60 km/L</td>
                </tr>
                <tr>
                    <td><strong>Compact / Hybrid Sedan</strong></td>
                    <td>50 MPG</td>
                    <td>60.0 MPG</td>
                    <td>4.70 L/100km</td>
                    <td>21.26 km/L</td>
                </tr>
                <tr>
                    <td><strong>Plug-In Hybrid (PHEV) / High-Eco</strong></td>
                    <td>70 MPG</td>
                    <td>84.1 MPG</td>
                    <td>3.36 L/100km</td>
                    <td>29.76 km/L</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
// Base canonical unit: km_per_liter
const fuelUnits = {
    km_l: {
        name: 'Kilometers / Liter (km/L)',
        toKmL: x => x,
        fromKmL: x => x
    },
    mpg_us: {
        name: 'Miles / Gallon (US MPG)',
        toKmL: x => x * 0.425143707,
        fromKmL: x => x / 0.425143707
    },
    mpg_uk: {
        name: 'Miles / Gallon (UK MPG)',
        toKmL: x => x * 0.3540061899,
        fromKmL: x => x / 0.3540061899
    },
    l100km: {
        name: 'Liters / 100 km (L/100km)',
        toKmL: x => (x > 0 ? 100 / x : 0),
        fromKmL: x => (x > 0 ? 100 / x : 0)
    },
    gal_100mi: {
        name: 'US Gallons / 100 Miles',
        toKmL: x => (x > 0 ? (100 / x) * 0.425143707 : 0),
        fromKmL: x => (x > 0 ? 100 / (x / 0.425143707) : 0)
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
        if (isNaN(num) || num === 0) return '0';
        return parseFloat(num.toFixed(2)).toString();
    }

    function calcFromTo() {
        const val = parseFloat(fromVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        fromCode.textContent = fromSelect.options[fromSelect.selectedIndex].text.split(' (')[1]?.replace(')', '') || fromU;
        toCode.textContent = toSelect.options[toSelect.selectedIndex].text.split(' (')[1]?.replace(')', '') || toU;

        if (isNaN(val) || val <= 0) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${fuelUnits[fromU].name} = 0 ${fuelUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const kmL = fuelUnits[fromU].toKmL(val);
        const result = fuelUnits[toU].fromKmL(kmL);
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${fuelUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${fuelUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(kmL, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val) || val <= 0) {
            fromVal.value = '';
            return;
        }

        const kmL = fuelUnits[toU].toKmL(val);
        const result = fuelUnits[fromU].fromKmL(kmL);
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${fuelUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${fuelUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(kmL, fromU);
    }

    function updateMultiGrid(kmL, activeFrom) {
        multiGrid.innerHTML = '';
        if (kmL <= 0) return;
        const displayKeys = ['mpg_us', 'l100km', 'mpg_uk', 'km_l', 'gal_100mi'];
        displayKeys.forEach(k => {
            const val = fuelUnits[k].fromKmL(kmL);
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${fuelUnits[k].name.split(' (')[0]}</span>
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
        fromVal.value = '30';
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
