@extends('layouts.app', ['title' => 'Energy Converter - Convert Joules, Kilocalories, Watt-hours, BTU & Electronvolts', 'platforms' => $platforms])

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
    <h1>Energy Converter</h1>

    <p class="tool-intro">
        Convert physical, thermal, electrical, and dietary energy measurements between <strong>Joules (J), Kilojoules (kJ), Kilocalories / Food Calories (kcal), Watt-hours (Wh), Kilowatt-hours (kWh), BTU, Foot-pounds, and Electronvolts (eV)</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any energy value in either box — conversions calculate instantly.</li>
        <li>Select from scientific, electrical grid, and dietary energy units.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/energy-converter" class="tool-tab-link active"><i class="fas fa-bolt"></i> Energy Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 Kilowatt-hour = 3.60 Megajoules</div>
                    <div class="unit-formula-text" id="summarySub">Standard electrical to thermodynamic energy conversion</div>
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
                        <span>From Energy</span>
                        <span id="fromUnitCode">kwh</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="kwh" selected>Kilowatt-hour (kWh)</option>
                        <option value="wh">Watt-hour (Wh)</option>
                        <option value="j">Joule (J)</option>
                        <option value="kj">Kilojoule (kJ)</option>
                        <option value="mj">Megajoule (MJ)</option>
                        <option value="kcal">Kilocalorie / Food Calorie (kcal)</option>
                        <option value="cal">Small Calorie (cal)</option>
                        <option value="btu">British Thermal Unit (BTU)</option>
                        <option value="ev">Electronvolt (eV)</option>
                        <option value="ftlb">Foot-pound (ft⋅lbf)</option>
                        <option value="therm">US Therm (thm)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1)">1 kWh</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10)">10 kWh</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(50)">50 kWh (EV Battery)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100)">100 kWh</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Energy</span>
                        <span id="toUnitCode">mj</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="3.6" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="kwh">Kilowatt-hour (kWh)</option>
                        <option value="wh">Watt-hour (Wh)</option>
                        <option value="j">Joule (J)</option>
                        <option value="kj">Kilojoule (kJ)</option>
                        <option value="mj" selected>Megajoule (MJ)</option>
                        <option value="kcal">Kilocalorie / Food Calorie (kcal)</option>
                        <option value="cal">Small Calorie (cal)</option>
                        <option value="btu">British Thermal Unit (BTU)</option>
                        <option value="ev">Electronvolt (eV)</option>
                        <option value="ftlb">Foot-pound (ft⋅lbf)</option>
                        <option value="therm">US Therm (thm)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(2000, true)">2,000 kcal (Diet)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000, true)">1,000 kJ</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(3412.14, true)">1 kWh in BTU (3,412 BTU)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100000, true)">100,000 BTU (1 Therm)</button>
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
                    <i class="fas fa-bolt-lightning" style="color: var(--tool-blue);"></i> Equivalent Energy Values:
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
        <h2>Energy Standards & Conversion Reference</h2>
        <p>
            Energy is the quantitative property transferred to a body or physical system to perform work or heat. In the SI system, energy is measured in <strong>joules (J)</strong>, where \(1\text{ J} = 1\text{ N}\cdot\text{m} = 1\text{ kg}\cdot\text{m}^2/\text{s}^2\).
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Key Equivalents:</strong>
            <ul>
                <li><strong>1 Kilowatt-hour (kWh):</strong> exactly 3,600,000 Joules (3.6 MJ)</li>
                <li><strong>1 Food Calorie (kcal / Cal):</strong> exactly 4,184 Joules (4.184 kJ)</li>
                <li><strong>1 BTU (ISO):</strong> approximately 1,055.056 Joules</li>
            </ul>
        </div>

        <h2>Standard Energy Conversion Table</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Joules (J)</th>
                    <th>Kilowatt-hours (kWh)</th>
                    <th>Kilocalories (kcal)</th>
                    <th>BTU</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1 Joule (J)</strong></td>
                    <td>1 J</td>
                    <td>\(2.7778 \times 10^{-7}\) kWh</td>
                    <td>0.000239 kcal</td>
                    <td>0.0009478 BTU</td>
                </tr>
                <tr>
                    <td><strong>1 Kilowatt-hour (kWh)</strong></td>
                    <td>3,600,000 J</td>
                    <td>1.000 kWh</td>
                    <td>860.421 kcal</td>
                    <td>3,412.142 BTU</td>
                </tr>
                <tr>
                    <td><strong>1 Kilocalorie (kcal)</strong></td>
                    <td>4,184 J</td>
                    <td>0.001162 kWh</td>
                    <td>1.000 kcal</td>
                    <td>3.96567 BTU</td>
                </tr>
                <tr>
                    <td><strong>1 BTU</strong></td>
                    <td>1,055.056 J</td>
                    <td>0.000293 kWh</td>
                    <td>0.252164 kcal</td>
                    <td>1.000 BTU</td>
                </tr>
                <tr>
                    <td><strong>1 Foot-pound (ft⋅lbf)</strong></td>
                    <td>1.355818 J</td>
                    <td>\(3.766 \times 10^{-7}\) kWh</td>
                    <td>0.000324 kcal</td>
                    <td>0.001285 BTU</td>
                </tr>
                <tr>
                    <td><strong>1 Electronvolt (eV)</strong></td>
                    <td>\(1.6021766 \times 10^{-19}\) J</td>
                    <td>\(4.450 \times 10^{-26}\) kWh</td>
                    <td>\(3.829 \times 10^{-23}\) kcal</td>
                    <td>\(1.518 \times 10^{-22}\) BTU</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const energyUnits = {
    j: { name: 'Joule (J)', toJ: 1 },
    kj: { name: 'Kilojoule (kJ)', toJ: 1000 },
    mj: { name: 'Megajoule (MJ)', toJ: 1e6 },
    wh: { name: 'Watt-hour (Wh)', toJ: 3600 },
    kwh: { name: 'Kilowatt-hour (kWh)', toJ: 3.6e6 },
    cal: { name: 'Calorie (cal)', toJ: 4.184 },
    kcal: { name: 'Kilocalorie (kcal)', toJ: 4184 },
    btu: { name: 'BTU', toJ: 1055.05585 },
    ftlb: { name: 'Foot-pound (ft⋅lbf)', toJ: 1.3558179483314 },
    ev: { name: 'Electronvolt (eV)', toJ: 1.602176634e-19 },
    therm: { name: 'US Therm (thm)', toJ: 105480400 }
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
            summaryFormula.textContent = `0 ${energyUnits[fromU].name} = 0 ${energyUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const joules = val * energyUnits[fromU].toJ;
        const result = joules / energyUnits[toU].toJ;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${energyUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${energyUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(joules, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const joules = val * energyUnits[toU].toJ;
        const result = joules / energyUnits[fromU].toJ;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${energyUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${energyUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(joules, fromU);
    }

    function updateMultiGrid(joules, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['kwh', 'mj', 'kj', 'kcal', 'btu', 'wh', 'j', 'ftlb'];
        displayKeys.forEach(k => {
            const val = joules / energyUnits[k].toJ;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${energyUnits[k].name.split(' (')[0]}</span>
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
