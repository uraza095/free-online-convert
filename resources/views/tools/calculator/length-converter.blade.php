@extends('layouts.app', ['title' => 'Length Converter - Convert Meters, Feet, Inches, Miles & More', 'platforms' => $platforms])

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
    <h1>Length Converter</h1>

    <p class="tool-intro">
        Convert distances and lengths between Metric (meters, kilometers, centimeters, millimeters) and Imperial units (feet, inches, yards, miles). <strong>All conversions calculate instantly in your browser</strong> with exact precision.
    </p>

    <ul class="tool-steps-list">
        <li>Enter your measurement value in either box — the output updates automatically.</li>
        <li>Select from standard units (Meters, Feet, Inches, Kilometers, Miles, Yards, etc.).</li>
        <li>Click <strong>Copy Result</strong> to copy your conversion directly to the clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/length-converter" class="tool-tab-link active"><i class="fas fa-ruler"></i> Length Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> All-in-One Unit Converter</a>
            <a href="/cm-to-feet-converter" class="tool-tab-link"><i class="fas fa-arrows-left-right"></i> Cm to Feet</a>
            <a href="/inches-to-feet-converter" class="tool-tab-link"><i class="fas fa-arrows-left-right"></i> Inches to Feet</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 Meter = 3.28084 Feet</div>
                    <div class="unit-formula-text" id="summarySub">Exact metric-to-imperial conversion</div>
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
                        <span>From Unit</span>
                        <span id="fromUnitCode">m</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="km">Kilometer (km)</option>
                        <option value="m" selected>Meter (m)</option>
                        <option value="cm">Centimeter (cm)</option>
                        <option value="mm">Millimeter (mm)</option>
                        <option value="um">Micrometer (µm)</option>
                        <option value="nm">Nanometer (nm)</option>
                        <option value="mi">Mile (mi)</option>
                        <option value="yd">Yard (yd)</option>
                        <option value="ft">Foot (ft)</option>
                        <option value="in">Inch (in)</option>
                        <option value="nmi">Nautical Mile (NM)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1)">1</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(5)">5</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10)">10</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(50)">50</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100)">100</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Unit</span>
                        <span id="toUnitCode">ft</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="3.28084" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="km">Kilometer (km)</option>
                        <option value="m">Meter (m)</option>
                        <option value="cm">Centimeter (cm)</option>
                        <option value="mm">Millimeter (mm)</option>
                        <option value="um">Micrometer (µm)</option>
                        <option value="nm">Nanometer (nm)</option>
                        <option value="mi">Mile (mi)</option>
                        <option value="yd">Yard (yd)</option>
                        <option value="ft" selected>Foot (ft)</option>
                        <option value="in">Inch (in)</option>
                        <option value="nmi">Nautical Mile (NM)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1, true)">1</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(12, true)">12</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(36, true)">36</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(5280, true)">5,280</button>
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
                    <i class="fas fa-list-check" style="color: var(--tool-blue);"></i> Equivalent Measurements:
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
        <h2>Length Conversion Reference & Formulas</h2>
        <p>
            Length is defined as the measurement or extent of something from end to end. In the International System of Units (SI), the base unit of length is the <strong>meter (m)</strong>. The United States and United Kingdom frequently use the Imperial system (inches, feet, yards, and miles).
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Standardized Definition:</strong> Since the 1959 International Yard and Pound Agreement, 1 international inch is legally defined as exactly <strong>25.4 millimeters (0.0254 meters)</strong>.
        </div>

        <h2>Common Conversion Factors</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Metric Equivalent</th>
                    <th>Imperial Equivalent</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1 Inch (in)</strong></td>
                    <td>2.54 cm / 25.4 mm</td>
                    <td>1/12 ft</td>
                </tr>
                <tr>
                    <td><strong>1 Foot (ft)</strong></td>
                    <td>30.48 cm / 0.3048 m</td>
                    <td>12 inches</td>
                </tr>
                <tr>
                    <td><strong>1 Yard (yd)</strong></td>
                    <td>0.9144 m / 91.44 cm</td>
                    <td>3 feet / 36 inches</td>
                </tr>
                <tr>
                    <td><strong>1 Mile (mi)</strong></td>
                    <td>1.609344 km / 1,609.344 m</td>
                    <td>5,280 feet / 1,760 yards</td>
                </tr>
                <tr>
                    <td><strong>1 Meter (m)</strong></td>
                    <td>100 cm / 1,000 mm</td>
                    <td>3.28084 ft / 39.3701 in</td>
                </tr>
                <tr>
                    <td><strong>1 Kilometer (km)</strong></td>
                    <td>1,000 meters</td>
                    <td>0.621371 miles / 3,280.84 ft</td>
                </tr>
                <tr>
                    <td><strong>1 Nautical Mile (NM)</strong></td>
                    <td>1,852 meters / 1.852 km</td>
                    <td>1.15078 miles / 6,076.12 ft</td>
                </tr>
            </tbody>
        </table>

        <h2>How to Convert Metric to Imperial Manually</h2>
        <p>If you ever need to calculate rough length conversions without a calculator:</p>
        <ul>
            <li><strong>Meters to Feet:</strong> Multiply meters by 3.28 (e.g. 5 m × 3.28 ≈ 16.4 ft).</li>
            <li><strong>Feet to Meters:</strong> Divide feet by 3.28 or multiply by 0.305.</li>
            <li><strong>Inches to Centimeters:</strong> Multiply inches by 2.54 (e.g. 10 in × 2.54 = 25.4 cm).</li>
            <li><strong>Kilometers to Miles:</strong> Multiply kilometers by 0.62 (e.g. 100 km × 0.62 ≈ 62 miles).</li>
        </ul>
    </div>
</div>

@push('scripts')
<script>
const lengthUnits = {
    km: { name: 'Kilometer (km)', toM: 1000 },
    m: { name: 'Meter (m)', toM: 1 },
    cm: { name: 'Centimeter (cm)', toM: 0.01 },
    mm: { name: 'Millimeter (mm)', toM: 0.001 },
    um: { name: 'Micrometer (µm)', toM: 1e-6 },
    nm: { name: 'Nanometer (nm)', toM: 1e-9 },
    mi: { name: 'Mile (mi)', toM: 1609.344 },
    yd: { name: 'Yard (yd)', toM: 0.9144 },
    ft: { name: 'Foot (ft)', toM: 0.3048 },
    in: { name: 'Inch (in)', toM: 0.0254 },
    nmi: { name: 'Nautical Mile (NM)', toM: 1852 }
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
            summaryFormula.textContent = `0 ${lengthUnits[fromU].name} = 0 ${lengthUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const meters = val * lengthUnits[fromU].toM;
        const result = meters / lengthUnits[toU].toM;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${lengthUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${lengthUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(meters, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const meters = val * lengthUnits[toU].toM;
        const result = meters / lengthUnits[fromU].toM;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${lengthUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${lengthUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(meters, fromU);
    }

    function updateMultiGrid(meters, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['m', 'km', 'cm', 'mm', 'ft', 'in', 'yd', 'mi', 'nmi'];
        displayKeys.forEach(k => {
            const val = meters / lengthUnits[k].toM;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${lengthUnits[k].name.split(' (')[0]}</span>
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
