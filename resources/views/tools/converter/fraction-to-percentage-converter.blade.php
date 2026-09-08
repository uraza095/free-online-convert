@extends('layouts.app', ['title' => 'Fraction to Percentage Converter - Convert Fractions to Percents with Step-by-Step Math', 'platforms' => $platforms])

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
    <h1>Fraction to Percentage Converter</h1>

    <p class="tool-intro">
        Convert proper fractions, improper fractions, and mixed numbers into <strong>Percentages (%), Exact Decimals, and Parts Per Hundred</strong> with live calculations and step-by-step arithmetic.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any fraction numerator and denominator (with optional whole number for mixed fractions).</li>
        <li>Converts instantly into percentage format (e.g. \(4/5 = 80\%\), \(1/3 = 33.33\%\)).</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/fraction-to-percentage-converter" class="tool-tab-link active"><i class="fas fa-percent"></i> Fraction to Percentage</a>
            <a href="/percentage-to-fraction-converter" class="tool-tab-link"><i class="fas fa-divide"></i> Percentage to Fraction</a>
            <a href="/fraction-to-decimal-converter" class="tool-tab-link"><i class="fas fa-calculator"></i> Fraction to Decimal</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">4/5 = 80% (0.8)</div>
                    <div class="unit-formula-text" id="summarySub">Calculation: (4 ÷ 5) × 100% = 80%</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Two-Way Input Grid -->
            <div class="unit-grid-layout">
                <!-- From Fraction Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Fraction Input</span>
                        <span>Numerator / Denominator</span>
                    </div>

                    <div class="fraction-inputs-row">
                        <div style="flex: 0.8;">
                            <input type="number" id="mixedWhole" class="unit-input-field" placeholder="Whole" title="Whole number for mixed fractions">
                        </div>
                        <div class="fraction-stacked-input">
                            <input type="number" id="fracNumerator" class="unit-input-field" value="4" placeholder="Num">
                            <div class="fraction-line-sep"></div>
                            <input type="number" id="fracDenominator" class="unit-input-field" value="5" placeholder="Den">
                        </div>
                    </div>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setFrac(1, 2)">1/2 (50%)</button>
                        <button type="button" class="unit-chip" onclick="setFrac(3, 4)">3/4 (75%)</button>
                        <button type="button" class="unit-chip" onclick="setFrac(4, 5)">4/5 (80%)</button>
                        <button type="button" class="unit-chip" onclick="setFrac(1, 3)">1/3 (33.33%)</button>
                        <button type="button" class="unit-chip" onclick="setMixed(1, 1, 4)">1 1/4 (125%)</button>
                    </div>
                </div>

                <!-- To Percentage Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>Percentage Result</span>
                        <span>Parts per 100</span>
                    </div>
                    <input type="number" id="percentOutput" class="unit-input-field" value="80" step="any" placeholder="0">
                    
                    <select id="percentFormatSelect" class="unit-select-field">
                        <option value="auto" selected>Auto Precision (%)</option>
                        <option value="2">2 Decimal Places (e.g. 80.00%)</option>
                        <option value="4">4 Decimal Places (e.g. 80.0000%)</option>
                        <option value="dec">Decimal Form (e.g. 0.80)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setPct(25)">25% (1/4)</button>
                        <button type="button" class="unit-chip" onclick="setPct(50)">50% (1/2)</button>
                        <button type="button" class="unit-chip" onclick="setPct(66.6667)">66.67% (2/3)</button>
                        <button type="button" class="unit-chip" onclick="setPct(100)">100% (1/1)</button>
                    </div>
                </div>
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
        <h2>How to Convert Any Fraction to a Percentage</h2>
        <p>
            A <strong>percentage</strong> represents a ratio or fraction whose denominator is 100 ("per hundred"). To convert any fraction \(\frac{a}{b}\) into a percentage:
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Formula:</strong>
            $$\text{Percentage (\%)} = \left(\frac{\text{Numerator}}{\text{Denominator}}\right) \times 100\%$$
            <strong>Example:</strong> \(\frac{4}{5} = (4 \div 5) \times 100\% = 0.8 \times 100\% = 80\%\).
        </div>

        <h2>Common Fraction to Percent Reference Table</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Fraction</th>
                    <th>Exact Decimal</th>
                    <th>Percentage (%)</th>
                    <th>Calculation Step</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1/10</strong></td>
                    <td>0.10</td>
                    <td>10%</td>
                    <td>\(1 \div 10 \times 100\)</td>
                </tr>
                <tr>
                    <td><strong>1/8</strong></td>
                    <td>0.125</td>
                    <td>12.5%</td>
                    <td>\(1 \div 8 \times 100\)</td>
                </tr>
                <tr>
                    <td><strong>1/5</strong></td>
                    <td>0.20</td>
                    <td>20%</td>
                    <td>\(1 \div 5 \times 100\)</td>
                </tr>
                <tr>
                    <td><strong>1/4</strong></td>
                    <td>0.25</td>
                    <td>25%</td>
                    <td>\(1 \div 4 \times 100\)</td>
                </tr>
                <tr>
                    <td><strong>1/3</strong></td>
                    <td>0.3333...</td>
                    <td>33.333% (\(33\frac{1}{3}\%\))</td>
                    <td>\(1 \div 3 \times 100\)</td>
                </tr>
                <tr>
                    <td><strong>1/2</strong></td>
                    <td>0.50</td>
                    <td>50%</td>
                    <td>\(1 \div 2 \times 100\)</td>
                </tr>
                <tr>
                    <td><strong>2/3</strong></td>
                    <td>0.6666...</td>
                    <td>66.667% (\(66\frac{2}{3}\%\))</td>
                    <td>\(2 \div 3 \times 100\)</td>
                </tr>
                <tr>
                    <td><strong>3/4</strong></td>
                    <td>0.75</td>
                    <td>75%</td>
                    <td>\(3 \div 4 \times 100\)</td>
                </tr>
                <tr>
                    <td><strong>4/5</strong></td>
                    <td>0.80</td>
                    <td>80%</td>
                    <td>\(4 \div 5 \times 100\)</td>
                </tr>
                <tr>
                    <td><strong>1/1</strong></td>
                    <td>1.00</td>
                    <td>100%</td>
                    <td>\(1 \div 1 \times 100\)</td>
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
    const wholeInput = document.getElementById('mixedWhole');
    const numInput = document.getElementById('fracNumerator');
    const denInput = document.getElementById('fracDenominator');
    const pctOutput = document.getElementById('percentOutput');
    const formatSelect = document.getElementById('percentFormatSelect');
    const summaryFormula = document.getElementById('summaryFormula');
    const summarySub = document.getElementById('summarySub');
    const multiGrid = document.getElementById('multiUnitGrid');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    function formatPercentage(pct) {
        if (isNaN(pct)) return '0';
        const fmt = formatSelect.value;
        if (fmt === 'auto') {
            return parseFloat(pct.toFixed(6)).toString();
        } else if (fmt === 'dec') {
            return (pct / 100).toFixed(4);
        } else {
            return pct.toFixed(parseInt(fmt, 10));
        }
    }

    function calcFromFraction() {
        const whole = parseFloat(wholeInput.value) || 0;
        const num = parseFloat(numInput.value);
        const den = parseFloat(denInput.value);

        if (isNaN(num) || isNaN(den) || den === 0) {
            pctOutput.value = '';
            summaryFormula.textContent = 'Invalid Fraction';
            summarySub.textContent = 'Denominator cannot be zero.';
            updateMultiGrid(NaN, 0, 0, 0);
            return;
        }

        const fracVal = num / den;
        const total = (whole >= 0 ? whole + fracVal : whole - fracVal);
        const pctVal = total * 100;
        pctOutput.value = formatPercentage(pctVal);

        const wholeStr = whole ? `${whole} ` : '';
        summaryFormula.textContent = `${wholeStr}${num}/${den} = ${formatPercentage(pctVal)}% (${total.toFixed(4)})`;
        summarySub.textContent = `Calculation: (${wholeStr}${num}/${den}) × 100% = ${formatPercentage(pctVal)}%`;
        updateMultiGrid(total, whole, num, den);
    }

    function calcFromPercentage() {
        const pct = parseFloat(pctOutput.value);
        if (isNaN(pct)) {
            wholeInput.value = '';
            numInput.value = '';
            denInput.value = '';
            return;
        }

        const decimalVal = pct / 100;
        const isNeg = decimalVal < 0;
        const absVal = Math.abs(decimalVal);
        const whole = Math.floor(absVal);
        const decimalPart = absVal - whole;

        if (decimalPart === 0) {
            wholeInput.value = isNeg ? -whole : whole;
            numInput.value = 0;
            denInput.value = 1;
        } else {
            const len = decimalPart.toString().split('.')[1]?.length || 4;
            const denominator = Math.pow(10, Math.min(len, 6));
            const numerator = Math.round(decimalPart * denominator);
            const divisor = gcd(numerator, denominator);

            wholeInput.value = whole !== 0 ? (isNeg ? -whole : whole) : '';
            numInput.value = numerator / divisor;
            denInput.value = denominator / divisor;
        }

        const wholeStr = wholeInput.value ? `${wholeInput.value} ` : '';
        summaryFormula.textContent = `${pct}% = ${wholeStr}${numInput.value}/${denInput.value} (${decimalVal})`;
        summarySub.textContent = `Percentage to simplified fraction`;
        updateMultiGrid(decimalVal, whole, numInput.value, denInput.value);
    }

    function updateMultiGrid(val, whole, num, den) {
        multiGrid.innerHTML = '';
        if (isNaN(val)) return;

        const improperNum = (whole ? whole * den : 0) + parseFloat(num || 0);
        const pctVal = val * 100;
        const items = [
            { label: 'Percentage', val: `${parseFloat(pctVal.toFixed(6))}%` },
            { label: 'Exact Decimal', val: parseFloat(val.toFixed(8)).toString() },
            { label: 'Simplified Fraction', val: `${whole ? whole + ' ' : ''}${num}/${den}` },
            { label: 'Improper Fraction', val: `${improperNum}/${den}` },
            { label: 'Parts per Thousand (‰)', val: `${(val * 1000).toFixed(2)}‰` },
            { label: 'Parts per Million (ppm)', val: `${(val * 1e6).toLocaleString()} ppm` }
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

    window.setFrac = function(n, d) {
        wholeInput.value = '';
        numInput.value = n;
        denInput.value = d;
        calcFromFraction();
    };

    window.setMixed = function(w, n, d) {
        wholeInput.value = w;
        numInput.value = n;
        denInput.value = d;
        calcFromFraction();
    };

    window.setPct = function(p) {
        pctOutput.value = p;
        calcFromPercentage();
    };

    wholeInput.addEventListener('input', calcFromFraction);
    numInput.addEventListener('input', calcFromFraction);
    denInput.addEventListener('input', calcFromFraction);
    pctOutput.addEventListener('input', calcFromPercentage);
    formatSelect.addEventListener('change', calcFromFraction);

    resetBtn.addEventListener('click', () => {
        wholeInput.value = '';
        numInput.value = '4';
        denInput.value = '5';
        calcFromFraction();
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
    calcFromFraction();
});
</script>
@endpush
@endsection
