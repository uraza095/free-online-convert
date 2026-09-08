@extends('layouts.app', ['title' => 'Percentage to Decimal Converter - Convert Percents (%) to Exact Decimals & Fractions', 'platforms' => $platforms])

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
    font-size: 18px;
    font-weight: 700;
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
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
    font-family: 'JetBrains Mono', 'Fira Code', monospace;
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
    font-family: 'JetBrains Mono', monospace;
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
    <h1>Percentage to Decimal Converter</h1>

    <p class="tool-intro">
        Convert any Percentage (%) value, interest rates, discounts, and fractions of a percent into <strong>Exact Decimals, Simplified Fractions, Scientific Notation, and Parts Per Thousand (‰)</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any percentage value (e.g. <code>25%</code>, <code>12.5%</code>, <code>0.05%</code>, <code>150%</code>).</li>
        <li>Converts instantly into decimal form by dividing by 100 (e.g. \(25\% = 0.25\)).</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/percentage-to-decimal-converter" class="tool-tab-link active"><i class="fas fa-percent"></i> Percentage to Decimal</a>
            <a href="/decimal-to-percentage-converter" class="tool-tab-link"><i class="fas fa-divide"></i> Decimal to Percentage</a>
            <a href="/percentage-calculator" class="tool-tab-link"><i class="fas fa-calculator"></i> Percentage Calculator</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">25% = 0.25 (1/4)</div>
                    <div class="unit-formula-text" id="summarySub">Calculation: 25 ÷ 100 = 0.25</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Two-Way Input Grid -->
            <div class="unit-grid-layout">
                <!-- From Percentage Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Percentage Input</span>
                        <span>% (Parts per 100)</span>
                    </div>
                    <input type="number" id="percentageInput" class="unit-input-field" value="25" step="any" placeholder="Enter percentage (e.g. 25)">
                    
                    <select id="pctModeSelect" class="unit-select-field">
                        <option value="std" selected>Standard Percentage (%)</option>
                        <option value="permille">Permille / Per Thousand (‰)</option>
                        <option value="basis">Basis Points (bps)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setPct(5)">5% (0.05)</button>
                        <button type="button" class="unit-chip" onclick="setPct(12.5)">12.5% (1/8)</button>
                        <button type="button" class="unit-chip" onclick="setPct(25)">25% (0.25)</button>
                        <button type="button" class="unit-chip" onclick="setPct(75)">75% (0.75)</button>
                        <button type="button" class="unit-chip" onclick="setPct(150)">150% (1.5)</button>
                    </div>
                </div>

                <!-- To Decimal Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Decimal Result</span>
                        <span id="decimalCode">Base 10 Float</span>
                    </div>
                    <input type="number" id="decimalOutput" class="unit-input-field" value="0.25" step="any" placeholder="0">
                    
                    <select id="decimalFormatSelect" class="unit-select-field">
                        <option value="auto" selected>Auto Precision (Clean)</option>
                        <option value="2">2 Decimal Places (e.g. 0.25)</option>
                        <option value="4">4 Decimal Places (e.g. 0.2500)</option>
                        <option value="6">6 Decimal Places (e.g. 0.250000)</option>
                        <option value="sci">Scientific Notation (e.g. 2.5e-1)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setDec(0.1)">0.1 (10%)</button>
                        <button type="button" class="unit-chip" onclick="setDec(0.5)">0.5 (50%)</button>
                        <button type="button" class="unit-chip" onclick="setDec(0.8)">0.8 (80%)</button>
                        <button type="button" class="unit-chip" onclick="setDec(1.0)">1.0 (100%)</button>
                    </div>
                </div>
            </div>

            <!-- Swap Button -->
            <div class="unit-swap-row">
                <button type="button" class="unit-swap-btn" id="swapUnitsBtn" title="Swap Formats">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-calculator" style="color: var(--tool-blue);"></i> All Equivalent Representations:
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
        <h2>How to Convert Percentages to Decimals</h2>
        <p>
            "Percent" comes from the Latin <em>per centum</em>, meaning "by the hundred." To convert any percentage into a decimal, divide the number by <strong>100</strong> and remove the percent sign:
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Formula:</strong>
            $$\text{Decimal} = \frac{\text{Percentage}}{100}$$
            <strong>Shortcut:</strong> Move the decimal point <strong>two places to the left</strong>.
            <ul>
                <li>\(25\% \rightarrow 0.25\)</li>
                <li>\(7.5\% \rightarrow 0.075\)</li>
                <li>\(150\% \rightarrow 1.50\)</li>
                <li>\(0.2\% \rightarrow 0.002\)</li>
            </ul>
        </div>

        <h2>Common Percentage to Decimal Reference Table</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Percentage (%)</th>
                    <th>Exact Decimal</th>
                    <th>Simplified Fraction</th>
                    <th>Basis Points (bps)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>0.01%</strong></td>
                    <td>0.0001</td>
                    <td>1/10,000</td>
                    <td>1 bps</td>
                </tr>
                <tr>
                    <td><strong>0.1%</strong></td>
                    <td>0.001</td>
                    <td>1/1,000</td>
                    <td>10 bps</td>
                </tr>
                <tr>
                    <td><strong>1%</strong></td>
                    <td>0.01</td>
                    <td>1/100</td>
                    <td>100 bps</td>
                </tr>
                <tr>
                    <td><strong>5%</strong></td>
                    <td>0.05</td>
                    <td>1/20</td>
                    <td>500 bps</td>
                </tr>
                <tr>
                    <td><strong>10%</strong></td>
                    <td>0.10</td>
                    <td>1/10</td>
                    <td>1,000 bps</td>
                </tr>
                <tr>
                    <td><strong>12.5%</strong></td>
                    <td>0.125</td>
                    <td>1/8</td>
                    <td>1,250 bps</td>
                </tr>
                <tr>
                    <td><strong>25%</strong></td>
                    <td>0.25</td>
                    <td>1/4</td>
                    <td>2,500 bps</td>
                </tr>
                <tr>
                    <td><strong>50%</strong></td>
                    <td>0.50</td>
                    <td>1/2</td>
                    <td>5,000 bps</td>
                </tr>
                <tr>
                    <td><strong>75%</strong></td>
                    <td>0.75</td>
                    <td>3/4</td>
                    <td>7,500 bps</td>
                </tr>
                <tr>
                    <td><strong>100%</strong></td>
                    <td>1.00</td>
                    <td>1/1</td>
                    <td>10,000 bps</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
function gcd(a, b) {
    return b ? gcd(b, a % b) : a;
}

function decimalToFraction(val) {
    if (isNaN(val) || val === 0) return '0';
    if (Number.isInteger(val)) return val.toString();
    const len = val.toString().split('.')[1]?.length || 4;
    const denominator = Math.pow(10, Math.min(len, 6));
    const numerator = Math.round(val * denominator);
    const divisor = gcd(numerator, denominator);
    return `${numerator / divisor}/${denominator / divisor}`;
}

document.addEventListener('DOMContentLoaded', function() {
    const pctInput = document.getElementById('percentageInput');
    const modeSelect = document.getElementById('pctModeSelect');
    const decOutput = document.getElementById('decimalOutput');
    const formatSelect = document.getElementById('decimalFormatSelect');
    const summaryFormula = document.getElementById('summaryFormula');
    const summarySub = document.getElementById('summarySub');
    const multiGrid = document.getElementById('multiUnitGrid');
    const swapBtn = document.getElementById('swapUnitsBtn');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    function formatDecimal(dec) {
        if (isNaN(dec)) return '0';
        const fmt = formatSelect.value;
        if (fmt === 'auto') {
            return parseFloat(dec.toFixed(8)).toString();
        } else if (fmt === 'sci') {
            return dec.toExponential(4);
        } else {
            return dec.toFixed(parseInt(fmt, 10));
        }
    }

    function calcFromPct() {
        const rawPct = parseFloat(pctInput.value);
        const mode = modeSelect.value;

        if (isNaN(rawPct)) {
            decOutput.value = '';
            summaryFormula.textContent = 'Empty Percentage Input';
            summarySub.textContent = '';
            updateMultiGrid(NaN);
            return;
        }

        let dec = 0;
        let unitLabel = '%';
        if (mode === 'std') {
            dec = rawPct / 100;
            unitLabel = '%';
        } else if (mode === 'permille') {
            dec = rawPct / 1000;
            unitLabel = '‰';
        } else if (mode === 'basis') {
            dec = rawPct / 10000;
            unitLabel = ' bps';
        }

        decOutput.value = formatDecimal(dec);
        const fracStr = decimalToFraction(dec);

        summaryFormula.textContent = `${rawPct}${unitLabel} = ${formatDecimal(dec)} (${fracStr})`;
        summarySub.textContent = `Calculation: ${rawPct} ÷ ${mode === 'std' ? '100' : (mode === 'permille' ? '1,000' : '10,000')} = ${dec}`;
        updateMultiGrid(dec, rawPct);
    }

    function calcFromDec() {
        const dec = parseFloat(decOutput.value);
        const mode = modeSelect.value;

        if (isNaN(dec)) {
            pctInput.value = '';
            return;
        }

        let pct = 0;
        if (mode === 'std') {
            pct = dec * 100;
        } else if (mode === 'permille') {
            pct = dec * 1000;
        } else if (mode === 'basis') {
            pct = dec * 10000;
        }

        pctInput.value = parseFloat(pct.toFixed(6)).toString();
        const fracStr = decimalToFraction(dec);

        summaryFormula.textContent = `${pct}% = ${dec} (${fracStr})`;
        summarySub.textContent = `Calculated from decimal value`;
        updateMultiGrid(dec, pct);
    }

    function updateMultiGrid(dec, pct) {
        multiGrid.innerHTML = '';
        if (isNaN(dec)) return;

        const items = [
            { label: 'Exact Decimal', val: parseFloat(dec.toFixed(8)).toString() },
            { label: 'Standard Percentage', val: `${parseFloat((dec * 100).toFixed(6))}%` },
            { label: 'Simplified Fraction', val: decimalToFraction(dec) },
            { label: 'Permille / Per Thousand (‰)', val: `${parseFloat((dec * 1000).toFixed(4))}‰` },
            { label: 'Basis Points (bps)', val: `${parseFloat((dec * 10000).toFixed(2))} bps` },
            { label: 'Scientific Notation', val: dec.toExponential(4) }
        ];

        items.forEach(it => {
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${it.label}</span>
                <span class="unit-all-val">${it.val}</span>
            `;
            multiGrid.appendChild(card);
        });
    }

    window.setPct = function(p) {
        pctInput.value = p;
        calcFromPct();
    };

    window.setDec = function(d) {
        decOutput.value = d;
        calcFromDec();
    };

    pctInput.addEventListener('input', calcFromPct);
    decOutput.addEventListener('input', calcFromDec);
    modeSelect.addEventListener('change', calcFromPct);
    formatSelect.addEventListener('change', calcFromPct);

    swapBtn.addEventListener('click', () => {
        const curDec = parseFloat(decOutput.value);
        if (!isNaN(curDec)) {
            pctInput.value = curDec;
            calcFromPct();
        }
    });

    resetBtn.addEventListener('click', () => {
        pctInput.value = '25';
        calcFromPct();
    });

    copyBtn.addEventListener('click', () => {
        const text = summaryFormula.textContent;
        navigator.clipboard.writeText(text).then(() => {
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy Result';
            }, 2000);
        });
    });

    // Init
    calcFromPct();
});
</script>
@endpush
@endsection
