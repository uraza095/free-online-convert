@extends('layouts.app', ['title' => 'Percentage to Fraction Converter - Convert Percents (%) to Simplified & Mixed Fractions', 'platforms' => $platforms])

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

.fraction-inputs-row {
    display: flex;
    align-items: center;
    gap: 10px;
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

.fraction-stacked-input {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
    gap: 4px;
}

.fraction-line-sep {
    width: 100%;
    height: 2px;
    background: #cbd5e1;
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
    <h1>Percentage to Fraction Converter</h1>

    <p class="tool-intro">
        Convert any Percentage (%) or decimal percent into <strong>Simplified Proper Fractions, Improper Fractions, Mixed Numbers, and Exact Decimals</strong> using greatest common divisor reduction.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any percentage value (e.g. <code>75%</code>, <code>37.5%</code>, <code>125%</code>).</li>
        <li>Automatically calculates the simplified lowest terms fraction (e.g. \(75\% = 3/4\)).</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/percentage-to-fraction-converter" class="tool-tab-link active"><i class="fas fa-divide"></i> Percentage to Fraction</a>
            <a href="/fraction-to-percentage-converter" class="tool-tab-link"><i class="fas fa-percent"></i> Fraction to Percentage</a>
            <a href="/percentage-to-decimal-converter" class="tool-tab-link"><i class="fas fa-calculator"></i> Percentage to Decimal</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">75% = 3/4 (0.75)</div>
                    <div class="unit-formula-text" id="summarySub">Reduced form: 75/100 ÷ 25/25 = 3/4</div>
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
                    <input type="number" id="percentageInput" class="unit-input-field" value="75" step="any" placeholder="Enter percentage (e.g. 75)">
                    
                    <select id="pctModeSelect" class="unit-select-field">
                        <option value="std" selected>Standard Percentage (%)</option>
                        <option value="permille">Permille / Per Thousand (‰)</option>
                        <option value="basis">Basis Points (bps)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setPct(25)">25% (1/4)</button>
                        <button type="button" class="unit-chip" onclick="setPct(37.5)">37.5% (3/8)</button>
                        <button type="button" class="unit-chip" onclick="setPct(50)">50% (1/2)</button>
                        <button type="button" class="unit-chip" onclick="setPct(75)">75% (3/4)</button>
                        <button type="button" class="unit-chip" onclick="setPct(125)">125% (1 1/4)</button>
                    </div>
                </div>

                <!-- To Fraction Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Fraction Output</span>
                        <span>Simplified Lowest Terms</span>
                    </div>

                    <div class="fraction-inputs-row">
                        <div style="flex: 0.8;">
                            <input type="number" id="mixedWholeOut" class="unit-input-field" placeholder="Whole" title="Whole number for mixed fractions">
                        </div>
                        <div class="fraction-stacked-input">
                            <input type="number" id="fracNumeratorOut" class="unit-input-field" value="3" placeholder="Num">
                            <div class="fraction-line-sep"></div>
                            <input type="number" id="fracDenominatorOut" class="unit-input-field" value="4" placeholder="Den">
                        </div>
                    </div>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setFrac(1, 2)">1/2 (50%)</button>
                        <button type="button" class="unit-chip" onclick="setFrac(2, 5)">2/5 (40%)</button>
                        <button type="button" class="unit-chip" onclick="setFrac(7, 10)">7/10 (70%)</button>
                        <button type="button" class="unit-chip" onclick="setMixed(1, 1, 2)">1 1/2 (150%)</button>
                    </div>
                </div>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-calculator" style="color: var(--tool-blue);"></i> All Equivalent Formats:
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
        <h2>Step-by-Step: Converting Percentages to Simplified Fractions</h2>
        <p>
            Because any percentage \(P\%\) literally represents the fraction \(\frac{P}{100}\), converting to lowest terms requires simplifying by the Greatest Common Divisor (GCD).
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>The Conversion Algorithm:</strong>
            <ol>
                <li>Write the percentage as a fraction with denominator 100: \(\frac{P}{100}\).</li>
                <li>If \(P\) has decimal digits (e.g. \(37.5\%\)), multiply both numerator and denominator by 10 for each decimal place: \(\frac{37.5}{100} = \frac{375}{1000}\).</li>
                <li>Find \(\text{GCD}(\text{Numerator}, \text{Denominator})\) and reduce: \(\frac{375 \div 125}{1000 \div 125} = \frac{3}{8}\).</li>
            </ol>
        </div>

        <h2>Common Percentage to Fraction Lookup Table</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Percentage (%)</th>
                    <th>Simplified Proper / Mixed Fraction</th>
                    <th>Improper Fraction</th>
                    <th>Exact Decimal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>5%</strong></td>
                    <td>1/20</td>
                    <td>1/20</td>
                    <td>0.05</td>
                </tr>
                <tr>
                    <td><strong>10%</strong></td>
                    <td>1/10</td>
                    <td>1/10</td>
                    <td>0.10</td>
                </tr>
                <tr>
                    <td><strong>12.5%</strong></td>
                    <td>1/8</td>
                    <td>1/8</td>
                    <td>0.125</td>
                </tr>
                <tr>
                    <td><strong>20%</strong></td>
                    <td>1/5</td>
                    <td>1/5</td>
                    <td>0.20</td>
                </tr>
                <tr>
                    <td><strong>25%</strong></td>
                    <td>1/4</td>
                    <td>1/4</td>
                    <td>0.25</td>
                </tr>
                <tr>
                    <td><strong>33.333%</strong></td>
                    <td>1/3</td>
                    <td>1/3</td>
                    <td>0.333333...</td>
                </tr>
                <tr>
                    <td><strong>50%</strong></td>
                    <td>1/2</td>
                    <td>1/2</td>
                    <td>0.50</td>
                </tr>
                <tr>
                    <td><strong>66.667%</strong></td>
                    <td>2/3</td>
                    <td>2/3</td>
                    <td>0.666667...</td>
                </tr>
                <tr>
                    <td><strong>75%</strong></td>
                    <td>3/4</td>
                    <td>3/4</td>
                    <td>0.75</td>
                </tr>
                <tr>
                    <td><strong>150%</strong></td>
                    <td>1 1/2</td>
                    <td>3/2</td>
                    <td>1.50</td>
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

document.addEventListener('DOMContentLoaded', function() {
    const pctInput = document.getElementById('percentageInput');
    const modeSelect = document.getElementById('pctModeSelect');
    const wholeOut = document.getElementById('mixedWholeOut');
    const numOut = document.getElementById('fracNumeratorOut');
    const denOut = document.getElementById('fracDenominatorOut');
    const summaryFormula = document.getElementById('summaryFormula');
    const summarySub = document.getElementById('summarySub');
    const multiGrid = document.getElementById('multiUnitGrid');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    function calcFromPercentage() {
        const rawPct = parseFloat(pctInput.value);
        const mode = modeSelect.value;

        if (isNaN(rawPct)) {
            wholeOut.value = '';
            numOut.value = '';
            denOut.value = '';
            summaryFormula.textContent = 'Empty Percentage Input';
            summarySub.textContent = '';
            updateMultiGrid(NaN, 0, 0, 0);
            return;
        }

        let decimalVal = 0;
        let baseDenom = 100;
        if (mode === 'std') {
            decimalVal = rawPct / 100;
            baseDenom = 100;
        } else if (mode === 'permille') {
            decimalVal = rawPct / 1000;
            baseDenom = 1000;
        } else if (mode === 'basis') {
            decimalVal = rawPct / 10000;
            baseDenom = 10000;
        }

        const isNeg = decimalVal < 0;
        const absVal = Math.abs(decimalVal);
        const whole = Math.floor(absVal);
        const decimalPart = absVal - whole;

        if (decimalPart === 0) {
            wholeOut.value = isNeg ? -whole : whole;
            numOut.value = 0;
            denOut.value = 1;
            summaryFormula.textContent = `${rawPct}% = ${whole} (${decimalVal})`;
            summarySub.textContent = `Whole integer`;
            updateMultiGrid(decimalVal, whole, 0, 1);
            return;
        }

        const len = decimalPart.toString().split('.')[1]?.length || 4;
        const denominator = Math.pow(10, Math.min(len, 6));
        const numerator = Math.round(decimalPart * denominator);
        const divisor = gcd(numerator, denominator);

        const simplifiedNum = numerator / divisor;
        const simplifiedDen = denominator / divisor;

        wholeOut.value = whole !== 0 ? (isNeg ? -whole : whole) : '';
        numOut.value = simplifiedNum;
        denOut.value = simplifiedDen;

        const wholeStr = wholeOut.value ? `${wholeOut.value} ` : '';
        summaryFormula.textContent = `${rawPct}% = ${wholeStr}${simplifiedNum}/${simplifiedDen} (${decimalVal.toFixed(4)})`;
        summarySub.textContent = `Reduced fraction: ${numerator}/${denominator} ÷ ${divisor}/${divisor} = ${simplifiedNum}/${simplifiedDen}`;
        updateMultiGrid(decimalVal, whole, simplifiedNum, simplifiedDen);
    }

    function calcFromFraction() {
        const whole = parseFloat(wholeOut.value) || 0;
        const num = parseFloat(numOut.value);
        const den = parseFloat(denOut.value);

        if (isNaN(num) || isNaN(den) || den === 0) {
            pctInput.value = '';
            return;
        }

        const fracVal = num / den;
        const total = (whole >= 0 ? whole + fracVal : whole - fracVal);
        const pctVal = total * 100;
        pctInput.value = parseFloat(pctVal.toFixed(6)).toString();

        const wholeStr = whole ? `${whole} ` : '';
        summaryFormula.textContent = `${wholeStr}${num}/${den} = ${pctVal.toFixed(2)}% (${total.toFixed(4)})`;
        summarySub.textContent = `Calculated from fraction`;
        updateMultiGrid(total, whole, num, den);
    }

    function updateMultiGrid(val, whole, num, den) {
        multiGrid.innerHTML = '';
        if (isNaN(val)) return;

        const improperNum = (whole ? whole * den : 0) + parseFloat(num || 0);
        const items = [
            { label: 'Simplified Fraction', val: `${whole ? whole + ' ' : ''}${num}/${den}` },
            { label: 'Improper Fraction', val: `${improperNum}/${den}` },
            { label: 'Standard Percentage', val: `${parseFloat((val * 100).toFixed(6))}%` },
            { label: 'Exact Decimal', val: parseFloat(val.toFixed(8)).toString() },
            { label: 'Permille / Per Thousand (‰)', val: `${parseFloat((val * 1000).toFixed(4))}‰` },
            { label: 'Reciprocal Fraction', val: improperNum !== 0 ? `${den}/${improperNum}` : 'Undefined' }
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
        calcFromPercentage();
    };

    window.setFrac = function(n, d) {
        wholeOut.value = '';
        numOut.value = n;
        denOut.value = d;
        calcFromFraction();
    };

    window.setMixed = function(w, n, d) {
        wholeOut.value = w;
        numOut.value = n;
        denOut.value = d;
        calcFromFraction();
    };

    pctInput.addEventListener('input', calcFromPercentage);
    wholeOut.addEventListener('input', calcFromFraction);
    numOut.addEventListener('input', calcFromFraction);
    denOut.addEventListener('input', calcFromFraction);
    modeSelect.addEventListener('change', calcFromPercentage);

    resetBtn.addEventListener('click', () => {
        pctInput.value = '75';
        calcFromPercentage();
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
    calcFromPercentage();
});
</script>
@endpush
@endsection
