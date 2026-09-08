@extends('layouts.app', ['title' => 'Force Converter - Convert Newtons, Kilonewtons, Pound-force, Dynes & Kilogram-force', 'platforms' => $platforms])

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
    <h1>Force Converter</h1>

    <p class="tool-intro">
        Convert mechanical, structural, and physical force units between <strong>Newtons (N), Kilonewtons (kN), Pound-force (lbf), Dynes (dyn), Kilogram-force (kgf), and Poundals (pdl)</strong> with instant two-way accuracy.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any force or load value in either input box — calculations compute immediately.</li>
        <li>Select from engineering structural loads (kN), SI dynamics (N), and Imperial pound-force (lbf).</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/force-converter" class="tool-tab-link active"><i class="fas fa-hand-fist"></i> Force Converter</a>
            <a href="/pressure-converter" class="tool-tab-link"><i class="fas fa-compress-alt"></i> Pressure Converter</a>
            <a href="/mass-converter" class="tool-tab-link"><i class="fas fa-atom"></i> Mass Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 Kilonewton = 224.809 Pound-force</div>
                    <div class="unit-formula-text" id="summarySub">Standard structural engineering force conversion</div>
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
                        <span>From Force</span>
                        <span id="fromUnitCode">kn</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="n">Newton (N)</option>
                        <option value="kn" selected>Kilonewton (kN)</option>
                        <option value="mn">Meganewton (MN)</option>
                        <option value="lbf">Pound-force (lbf)</option>
                        <option value="kip">Kip (1,000 lbf)</option>
                        <option value="kgf">Kilogram-force (kgf / kp)</option>
                        <option value="tf">Tonne-force (metric ton-force)</option>
                        <option value="dyn">Dyne (dyn)</option>
                        <option value="pdl">Poundal (pdl)</option>
                        <option value="ozf">Ounce-force (ozf)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(1)">1 kN</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(5)">5 kN</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10)">10 kN</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100)">100 kN</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Force</span>
                        <span id="toUnitCode">lbf</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="224.809" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="n">Newton (N)</option>
                        <option value="kn">Kilonewton (kN)</option>
                        <option value="mn">Meganewton (MN)</option>
                        <option value="lbf" selected>Pound-force (lbf)</option>
                        <option value="kip">Kip (1,000 lbf)</option>
                        <option value="kgf">Kilogram-force (kgf / kp)</option>
                        <option value="tf">Tonne-force (metric ton-force)</option>
                        <option value="dyn">Dyne (dyn)</option>
                        <option value="pdl">Poundal (pdl)</option>
                        <option value="ozf">Ounce-force (ozf)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(100, true)">100 lbf</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000, true)">1,000 lbf (1 kip)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(2000, true)">2,000 lbf (1 ton-force)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(5000, true)">5,000 lbf</button>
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
                    <i class="fas fa-weight-hanging" style="color: var(--tool-blue);"></i> Equivalent Force Values:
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
        <h2>Force Physics Reference & Engineering Guide</h2>
        <p>
            Force is an interaction that causes an object to change its velocity (accelerate), formulated by Newton's Second Law (\(F = m \cdot a\)). The SI unit for force is the <strong>newton (N)</strong>, defined as \(1\text{ N} = 1\text{ kg}\cdot\text{m/s}^2\).
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Exact Relationships:</strong>
            <ul>
                <li>\(1\text{ Newton (N)} = 10^5\text{ dynes} \approx 0.224809\text{ lbf}\)</li>
                <li>\(1\text{ Pound-force (lbf)} = 4.4482216152605\text{ Newtons}\)</li>
                <li>\(1\text{ Kilogram-force (kgf)} = 9.80665\text{ Newtons}\) (Earth standard gravity)</li>
            </ul>
        </div>

        <h2>Standard Force Conversion Factors</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Force Unit</th>
                    <th>Newtons (N)</th>
                    <th>Kilonewtons (kN)</th>
                    <th>Pound-force (lbf)</th>
                    <th>Kilogram-force (kgf)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1 Newton (N)</strong></td>
                    <td>1.000 N</td>
                    <td>0.001 kN</td>
                    <td>0.224809 lbf</td>
                    <td>0.101972 kgf</td>
                </tr>
                <tr>
                    <td><strong>1 Kilonewton (kN)</strong></td>
                    <td>1,000 N</td>
                    <td>1.000 kN</td>
                    <td>224.809 lbf</td>
                    <td>101.972 kgf</td>
                </tr>
                <tr>
                    <td><strong>1 Pound-force (lbf)</strong></td>
                    <td>4.44822 N</td>
                    <td>0.004448 kN</td>
                    <td>1.000 lbf</td>
                    <td>0.453592 kgf</td>
                </tr>
                <tr>
                    <td><strong>1 Kip (1,000 lbf)</strong></td>
                    <td>4,448.22 N</td>
                    <td>4.44822 kN</td>
                    <td>1,000.00 lbf</td>
                    <td>453.592 kgf</td>
                </tr>
                <tr>
                    <td><strong>1 Kilogram-force (kgf)</strong></td>
                    <td>9.80665 N</td>
                    <td>0.009807 kN</td>
                    <td>2.20462 lbf</td>
                    <td>1.000 kgf</td>
                </tr>
                <tr>
                    <td><strong>1 Tonne-force (tf)</strong></td>
                    <td>9,806.65 N</td>
                    <td>9.80665 kN</td>
                    <td>2,204.62 lbf</td>
                    <td>1,000.00 kgf</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const forceUnits = {
    n: { name: 'Newton (N)', toN: 1 },
    kn: { name: 'Kilonewton (kN)', toN: 1000 },
    mn: { name: 'Meganewton (MN)', toN: 1e6 },
    lbf: { name: 'Pound-force (lbf)', toN: 4.4482216152605 },
    kip: { name: 'Kip (kip)', toN: 4448.2216152605 },
    kgf: { name: 'Kilogram-force (kgf)', toN: 9.80665 },
    tf: { name: 'Tonne-force (tf)', toN: 9806.65 },
    dyn: { name: 'Dyne (dyn)', toN: 1e-5 },
    pdl: { name: 'Poundal (pdl)', toN: 0.138254954376 },
    ozf: { name: 'Ounce-force (ozf)', toN: 0.27801385 }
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
            summaryFormula.textContent = `0 ${forceUnits[fromU].name} = 0 ${forceUnits[toU].name}`;
            updateMultiGrid(0, fromU);
            return;
        }

        const newtons = val * forceUnits[fromU].toN;
        const result = newtons / forceUnits[toU].toN;
        toVal.value = formatNumber(result);

        summaryFormula.textContent = `${fromVal.value} ${forceUnits[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${forceUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(newtons, fromU);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const newtons = val * forceUnits[toU].toN;
        const result = newtons / forceUnits[fromU].toN;
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${forceUnits[fromU].name.split(' (')[0]} = ${toVal.value} ${forceUnits[toU].name.split(' (')[0]}`;
        updateMultiGrid(newtons, fromU);
    }

    function updateMultiGrid(newtons, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['kn', 'n', 'lbf', 'kgf', 'kip', 'tf', 'dyn'];
        displayKeys.forEach(k => {
            const val = newtons / forceUnits[k].toN;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${forceUnits[k].name.split(' (')[0]}</span>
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
