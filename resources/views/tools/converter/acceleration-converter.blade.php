@extends('layouts.app', ['title' => 'Acceleration Converter - Convert m/s², Standard Gravity (g), ft/s² & Gal', 'platforms' => $platforms])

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
    <h1>Acceleration Converter</h1>

    <p class="tool-intro">
        Convert vehicle acceleration, gravitational acceleration (g-force), and physics motion dynamics between <strong>Meters per second squared (\(\text{m/s}^2\)), Standard Gravity (\(g_0\)), Feet per second squared (\(\text{ft/s}^2\)), Gal (\(\text{cm/s}^2\)), and Kilometers per hour per second</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any acceleration value in either box — calculations compute immediately.</li>
        <li>Select from standard SI dynamics, aviation/aerospace g-force, or automotive acceleration rates.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/acceleration-converter" class="tool-tab-link active"><i class="fas fa-bolt"></i> Acceleration Converter</a>
            <a href="/speed-converter" class="tool-tab-link"><i class="fas fa-gauge-high"></i> Speed Converter</a>
            <a href="/force-converter" class="tool-tab-link"><i class="fas fa-hand-fist"></i> Force Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 Standard Gravity (g) = 9.80665 m/s²</div>
                    <div class="unit-formula-text" id="summarySub">Standard Earth gravitational acceleration at sea level</div>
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
                        <span>From Acceleration</span>
                        <span id="fromUnitCode">g</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="g" selected>Standard Gravity (g / g₀)</option>
                        <option value="mps2">Meter / Second² (m/s²)</option>
                        <option value="fps2">Foot / Second² (ft/s²)</option>
                        <option value="kph_s">Kilometer / Hour / Second (km/h/s)</option>
                        <option value="mph_s">Mile / Hour / Second (mph/s)</option>
                        <option value="gal">Galileo / Gal (cm/s²)</option>
                        <option value="ips2">Inch / Second² (in/s²)</option>
                        <option value="knot_s">Knot / Second (kn/s)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1)">1 g (Earth Gravity)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(0.166)">0.166 g (Moon Gravity)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(3)">3 g (Rollercoaster)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(9)">9 g (Fighter Jet Peak)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Acceleration</span>
                        <span id="toUnitCode">mps2</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="9.80665" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="g">Standard Gravity (g / g₀)</option>
                        <option value="mps2" selected>Meter / Second² (m/s²)</option>
                        <option value="fps2">Foot / Second² (ft/s²)</option>
                        <option value="kph_s">Kilometer / Hour / Second (km/h/s)</option>
                        <option value="mph_s">Mile / Hour / Second (mph/s)</option>
                        <option value="gal">Galileo / Gal (cm/s²)</option>
                        <option value="ips2">Inch / Second² (in/s²)</option>
                        <option value="knot_s">Knot / Second (kn/s)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(9.80665, true, 'mps2')">9.81 m/s²</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(32.174, true, 'fps2')">32.17 ft/s²</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10, true, 'mps2')">10 m/s² (0-100 in 2.8s)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100, true, 'gal')">100 Gal</button>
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
                    <i class="fas fa-rocket" style="color: var(--tool-blue);"></i> Equivalent Acceleration Rates:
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
        <h2>Acceleration Physics Reference & Gravitational Constants</h2>
        <p>
            Acceleration is the rate of change of velocity with respect to time (\(a = \frac{dv}{dt}\)). In the SI system, the standard derived unit of acceleration is <strong>meters per second squared (\(\text{m/s}^2\))</strong>.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Standard Acceleration of Gravity (\(g_0\)):</strong>
            Defined internationally as exactly <strong>\(9.80665\text{ m/s}^2\)</strong> (approximately \(32.17405\text{ ft/s}^2\)).
        </div>

        <h2>Standard Acceleration Equivalents</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Acceleration Unit</th>
                    <th>\(\text{m/s}^2\)</th>
                    <th>Standard Gravity (g)</th>
                    <th>\(\text{ft/s}^2\)</th>
                    <th>\(\text{km/h/s}\)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1 \(\text{m/s}^2\)</strong></td>
                    <td>1.000 \(\text{m/s}^2\)</td>
                    <td>0.101972 g</td>
                    <td>3.28084 \(\text{ft/s}^2\)</td>
                    <td>3.600 km/h/s</td>
                </tr>
                <tr>
                    <td><strong>1 Standard Gravity (g)</strong></td>
                    <td>9.80665 \(\text{m/s}^2\)</td>
                    <td>1.000 g</td>
                    <td>32.1740 \(\text{ft/s}^2\)</td>
                    <td>35.3039 km/h/s</td>
                </tr>
                <tr>
                    <td><strong>1 \(\text{ft/s}^2\)</strong></td>
                    <td>0.3048 \(\text{m/s}^2\)</td>
                    <td>0.031081 g</td>
                    <td>1.000 \(\text{ft/s}^2\)</td>
                    <td>1.09728 km/h/s</td>
                </tr>
                <tr>
                    <td><strong>1 Gal (\(\text{cm/s}^2\))</strong></td>
                    <td>0.010 \(\text{m/s}^2\)</td>
                    <td>0.001020 g</td>
                    <td>0.032808 \(\text{ft/s}^2\)</td>
                    <td>0.03600 km/h/s</td>
                </tr>
                <tr>
                    <td><strong>1 mph/s</strong></td>
                    <td>0.44704 \(\text{m/s}^2\)</td>
                    <td>0.045585 g</td>
                    <td>1.46667 \(\text{ft/s}^2\)</td>
                    <td>1.60934 km/h/s</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const accelUnits = {
    mps2: { name: 'Meter / Second² (m/s²)', toMps2: 1 },
    g: { name: 'Standard Gravity (g)', toMps2: 9.80665 },
    fps2: { name: 'Foot / Second² (ft/s²)', toMps2: 0.3048 },
    kph_s: { name: 'Kilometer / Hour / Second', toMps2: 1 / 3.6 },
    mph_s: { name: 'Mile / Hour / Second', toMps2: 0.44704 },
    gal: { name: 'Gal (cm/s²)', toMps2: 0.01 },
    ips2: { name: 'Inch / Second² (in/s²)', toMps2: 0.0254 },
    knot_s: { name: 'Knot / Second', toMps2: 0.514444 }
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

        fromCode.textContent = fromU;
        toCode.textContent = toU;

        if (isNaN(val)) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${accelUnits[fromU].name} = 0 ${accelUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const mps2 = val * accelUnits[fromU].toMps2;
        const result = mps2 / accelUnits[toU].toMps2;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${accelUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${accelUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(mps2, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const mps2 = val * accelUnits[toU].toMps2;
        const result = mps2 / accelUnits[fromU].toMps2;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${accelUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${accelUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(mps2, fromU);
    }

    function updateMultiGrid(mps2, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['g', 'mps2', 'fps2', 'kph_s', 'mph_s', 'gal'];
        displayKeys.forEach(k => {
            const val = mps2 / accelUnits[k].toMps2;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${accelUnits[k].name.split(' (')[0]}</span>
                <span class="unit-all-val">${formatNumber(val)} ${k}</span>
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
