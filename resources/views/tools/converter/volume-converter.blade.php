@extends('layouts.app', ['title' => 'Volume Converter - Convert Liters, Gallons, Milliliters, Cubic Meters & Cups', 'platforms' => $platforms])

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
    <h1>Volume & Capacity Converter</h1>

    <p class="tool-intro">
        Convert liquid and solid volume units across <strong>Liters, Milliliters, US Gallons, Imperial Gallons, Quarts, Pints, Cups, Fluid Ounces, Tablespoons, Cubic Meters, and Cubic Feet</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any liquid or capacity amount in either box — both fields update immediately.</li>
        <li>Select from standard culinary, fluid, and volumetric units.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions directly.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/volume-converter" class="tool-tab-link active"><i class="fas fa-cube"></i> Volume Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
            <a href="/liters-to-gallons-converter" class="tool-tab-link"><i class="fas fa-arrows-left-right"></i> Liters to Gallons</a>
            <a href="/liters-to-ounces-converter" class="tool-tab-link"><i class="fas fa-arrows-left-right"></i> Liters to Ounces</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 Liter = 0.264172 US Gallons</div>
                    <div class="unit-formula-text" id="summarySub">Standard international capacity conversion</div>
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
                        <span>From Volume</span>
                        <span id="fromUnitCode">l</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="cum">Cubic Meter (m³)</option>
                        <option value="l" selected>Liter (L)</option>
                        <option value="ml">Milliliter (mL)</option>
                        <option value="gal_us">US Gallon (gal)</option>
                        <option value="gal_uk">Imperial Gallon (UK gal)</option>
                        <option value="qt_us">US Quart (qt)</option>
                        <option value="pt_us">US Pint (pt)</option>
                        <option value="cup_us">US Cup</option>
                        <option value="floz_us">US Fluid Ounce (fl oz)</option>
                        <option value="tbsp">Tablespoon (tbsp)</option>
                        <option value="tsp">Teaspoon (tsp)</option>
                        <option value="cuft">Cubic Foot (ft³)</option>
                        <option value="cuin">Cubic Inch (in³)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1)">1 L</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(5)">5 L</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10)">10 L</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100)">100 L</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000)">1,000 L (1 m³)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Volume</span>
                        <span id="toUnitCode">gal_us</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="0.264172" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="cum">Cubic Meter (m³)</option>
                        <option value="l">Liter (L)</option>
                        <option value="ml">Milliliter (mL)</option>
                        <option value="gal_us" selected>US Gallon (gal)</option>
                        <option value="gal_uk">Imperial Gallon (UK gal)</option>
                        <option value="qt_us">US Quart (qt)</option>
                        <option value="pt_us">US Pint (pt)</option>
                        <option value="cup_us">US Cup</option>
                        <option value="floz_us">US Fluid Ounce (fl oz)</option>
                        <option value="tbsp">Tablespoon (tbsp)</option>
                        <option value="tsp">Teaspoon (tsp)</option>
                        <option value="cuft">Cubic Foot (ft³)</option>
                        <option value="cuin">Cubic Inch (in³)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1, true)">1 Gallon</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(4, true)">1 Quart (4 cups)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(16, true)">16 fl oz</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(55, true)">55 Gal Drum</button>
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
                    <i class="fas fa-wine-bottle" style="color: var(--tool-blue);"></i> Equivalent Volume Measurements:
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
        <h2>Volume & Capacity Conversion Reference</h2>
        <p>
            Volume is the three-dimensional space occupied by a liquid, solid, or gas. The SI unit for volume is the <strong>cubic meter (\(\text{m}^3\))</strong>, while the <strong>liter (L)</strong> is the standard metric liquid unit (equal to \(0.001\text{ m}^3\) or \(1\text{ dm}^3\)).
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>US vs. Imperial Gallon:</strong> 
            A US liquid gallon is defined as <strong>231 cubic inches (approx. 3.7854 liters)</strong>, whereas an Imperial (UK) gallon is <strong>approx. 4.546 liters</strong> (20% larger than the US gallon).
        </div>

        <h2>Standard Volume Conversion Factors</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Unit</th>
                    <th>Metric (Liters)</th>
                    <th>US Liquid Gallons</th>
                    <th>US Fluid Ounces</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1 Liter (L)</strong></td>
                    <td>1.000 L / 1,000 mL</td>
                    <td>0.264172 gal</td>
                    <td>33.814 fl oz</td>
                </tr>
                <tr>
                    <td><strong>1 US Gallon (gal)</strong></td>
                    <td>3.78541 L</td>
                    <td>1.000 gal</td>
                    <td>128.00 fl oz</td>
                </tr>
                <tr>
                    <td><strong>1 Imperial Gallon (UK)</strong></td>
                    <td>4.54609 L</td>
                    <td>1.20095 gal</td>
                    <td>153.722 fl oz</td>
                </tr>
                <tr>
                    <td><strong>1 US Quart (qt)</strong></td>
                    <td>0.94635 L</td>
                    <td>0.250 gal (1/4 gal)</td>
                    <td>32.00 fl oz</td>
                </tr>
                <tr>
                    <td><strong>1 US Pint (pt)</strong></td>
                    <td>0.47318 L</td>
                    <td>0.125 gal (1/8 gal)</td>
                    <td>16.00 fl oz</td>
                </tr>
                <tr>
                    <td><strong>1 US Cup</strong></td>
                    <td>0.23659 L / 236.59 mL</td>
                    <td>0.0625 gal (1/16 gal)</td>
                    <td>8.00 fl oz</td>
                </tr>
                <tr>
                    <td><strong>1 Cubic Meter (\(\text{m}^3\))</strong></td>
                    <td>1,000.00 L</td>
                    <td>264.172 gal</td>
                    <td>35.315 \(\text{ft}^3\)</td>
                </tr>
                <tr>
                    <td><strong>1 Cubic Foot (\(\text{ft}^3\))</strong></td>
                    <td>28.3168 L</td>
                    <td>7.48052 gal</td>
                    <td>1,728 \(\text{in}^3\)</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const volumeUnits = {
    cum: { name: 'Cubic Meter (m³)', toL: 1000 },
    l: { name: 'Liter (L)', toL: 1 },
    ml: { name: 'Milliliter (mL)', toL: 0.001 },
    gal_us: { name: 'US Gallon (gal)', toL: 3.785411784 },
    gal_uk: { name: 'Imperial Gallon', toL: 4.54609 },
    qt_us: { name: 'US Quart (qt)', toL: 0.946352946 },
    pt_us: { name: 'US Pint (pt)', toL: 0.473176473 },
    cup_us: { name: 'US Cup', toL: 0.2365882365 },
    floz_us: { name: 'US Fluid Ounce (fl oz)', toL: 0.0295735295625 },
    tbsp: { name: 'Tablespoon (tbsp)', toL: 0.01478676478125 },
    tsp: { name: 'Teaspoon (tsp)', toL: 0.00492892159375 },
    cuft: { name: 'Cubic Foot (ft³)', toL: 28.316846592 },
    cuin: { name: 'Cubic Inch (in³)', toL: 0.016387064 }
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
            summaryFormula.textContent = `0 ${volumeUnits[fromU].name} = 0 ${volumeUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const liters = val * volumeUnits[fromU].toL;
        const result = liters / volumeUnits[toU].toL;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${volumeUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${volumeUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(liters, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const liters = val * volumeUnits[toU].toL;
        const result = liters / volumeUnits[fromU].toL;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${volumeUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${volumeUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(liters, fromU);
    }

    function updateMultiGrid(liters, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['l', 'ml', 'gal_us', 'gal_uk', 'cup_us', 'floz_us', 'cum', 'cuft'];
        displayKeys.forEach(k => {
            const val = liters / volumeUnits[k].toL;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${volumeUnits[k].name.split(' (')[0]}</span>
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
