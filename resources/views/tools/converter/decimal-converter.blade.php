@extends('layouts.app', ['title' => 'Decimal Converter - Convert Decimal to Binary, Hex, Fraction & Percentage', 'platforms' => $platforms])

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
    <h1>Decimal Converter</h1>

    <p class="tool-intro">
        Convert standard Decimal (Base-10) numbers, fractions, and floating-point values into <strong>Binary, Hexadecimal, Octal, Simplified Fractions, Percentages, and Scientific Notation</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any decimal integer or fractional decimal number (e.g. <code>0.75</code>, <code>255</code>).</li>
        <li>Converts to mathematical fractions (\(3/4\)), percentages (75%), and programming radix formats.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/decimal-converter" class="tool-tab-link active"><i class="fas fa-divide"></i> Decimal Converter</a>
            <a href="/binary-converter" class="tool-tab-link"><i class="fas fa-code"></i> Binary Converter</a>
            <a href="/number-converter" class="tool-tab-link"><i class="fas fa-arrow-down-1-9"></i> Number Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">0.75 (Decimal) = 3/4 (Fraction)</div>
                    <div class="unit-formula-text" id="summarySub">Decimal fraction to simplified rational fraction conversion</div>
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
                        <span>From Format</span>
                        <span id="fromUnitCode">Decimal (Base 10)</span>
                    </div>
                    <input type="text" id="fromValue" class="unit-input-field" value="0.75" placeholder="Enter decimal number">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="dec" selected>Decimal (Base-10 Number)</option>
                        <option value="frac">Fraction (e.g. 3/4, 1 1/2)</option>
                        <option value="pct">Percentage (%)</option>
                        <option value="bin">Binary (Base-2)</option>
                        <option value="hex">Hexadecimal (Base-16)</option>
                        <option value="oct">Octal (Base-8)</option>
                        <option value="sci">Scientific Notation (e.g. 7.5e-1)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal('0.75', false, 'dec')">0.75 (3/4)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('0.125', false, 'dec')">0.125 (1/8)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('255', false, 'dec')">255 (0xFF)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('3.14159', false, 'dec')">3.14159 (π)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Format</span>
                        <span id="toUnitCode">Fraction</span>
                    </div>
                    <input type="text" id="toValue" class="unit-input-field" value="3/4" placeholder="Result">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="dec">Decimal (Base-10 Number)</option>
                        <option value="frac" selected>Fraction (e.g. 3/4)</option>
                        <option value="pct">Percentage (%)</option>
                        <option value="bin">Binary (Base-2)</option>
                        <option value="hex">Hexadecimal (Base-16)</option>
                        <option value="oct">Octal (Base-8)</option>
                        <option value="sci">Scientific Notation</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal('1/2', true, 'frac')">1/2 (50%)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('75%', true, 'pct')">75%</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('11111111', true, 'bin')">11111111 (255)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('DEAD', true, 'hex')">0xDEAD</button>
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
                    <i class="fas fa-table-cells" style="color: var(--tool-blue);"></i> Equivalent Mathematical & Computer Representations:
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
        <h2>Decimal to Fraction & Percentage Conversion Guide</h2>
        <p>
            A <strong>decimal fraction</strong> represents parts of a whole using a decimal point and powers of 10 in the denominator. To convert a decimal like \(0.75\) into a simplified fraction:
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Greatest Common Divisor (GCD) Method:</strong>
            $$0.75 = \frac{75}{100} = \frac{75 \div 25}{100 \div 25} = \frac{3}{4}$$
        </div>

        <h2>Common Decimals, Fractions, and Percentages</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Decimal</th>
                    <th>Fraction</th>
                    <th>Percentage</th>
                    <th>Binary</th>
                    <th>Hexadecimal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>0.1</strong></td>
                    <td>1/10</td>
                    <td>10%</td>
                    <td>0.000110011...</td>
                    <td>0.1999...</td>
                </tr>
                <tr>
                    <td><strong>0.125</strong></td>
                    <td>1/8</td>
                    <td>12.5%</td>
                    <td>0.001</td>
                    <td>0.2</td>
                </tr>
                <tr>
                    <td><strong>0.25</strong></td>
                    <td>1/4</td>
                    <td>25%</td>
                    <td>0.01</td>
                    <td>0.4</td>
                </tr>
                <tr>
                    <td><strong>0.5</strong></td>
                    <td>1/2</td>
                    <td>50%</td>
                    <td>0.1</td>
                    <td>0.8</td>
                </tr>
                <tr>
                    <td><strong>0.75</strong></td>
                    <td>3/4</td>
                    <td>75%</td>
                    <td>0.11</td>
                    <td>0.C</td>
                </tr>
                <tr>
                    <td><strong>1.0</strong></td>
                    <td>1/1</td>
                    <td>100%</td>
                    <td>1</td>
                    <td>1</td>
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
    if (isNaN(val)) return '';
    if (Number.isInteger(val)) return val.toString();
    const len = val.toString().split('.')[1]?.length || 4;
    const denominator = Math.pow(10, Math.min(len, 6));
    const numerator = Math.round(val * denominator);
    const divisor = gcd(numerator, denominator);
    return `${numerator / divisor}/${denominator / divisor}`;
}

function parseFraction(str) {
    if (!str.includes('/')) return parseFloat(str);
    const parts = str.trim().split('/');
    if (parts.length === 2) {
        const num = parseFloat(parts[0]);
        const den = parseFloat(parts[1]);
        if (den !== 0) return num / den;
    }
    return NaN;
}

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

    function parseToDecNumber(str, type) {
        if (!str.trim()) return NaN;
        const clean = str.trim();
        if (type === 'dec') return parseFloat(clean);
        if (type === 'frac') return parseFraction(clean);
        if (type === 'pct') return parseFloat(clean.replace('%', '')) / 100;
        if (type === 'bin') return parseInt(clean, 2);
        if (type === 'hex') return parseInt(clean.replace(/^0x/i, ''), 16);
        if (type === 'oct') return parseInt(clean.replace(/^0o/i, ''), 8);
        if (type === 'sci') return parseFloat(clean);
        return NaN;
    }

    function formatFromDecNumber(num, type) {
        if (isNaN(num)) return '';
        if (type === 'dec') return parseFloat(num.toFixed(6)).toString();
        if (type === 'frac') return decimalToFraction(num);
        if (type === 'pct') return `${parseFloat((num * 100).toFixed(4))}%`;
        if (type === 'bin') return Number.isInteger(num) ? num.toString(2) : num.toString(2);
        if (type === 'hex') return Number.isInteger(num) ? '0x' + num.toString(16).toUpperCase() : num.toString(16).toUpperCase();
        if (type === 'oct') return Number.isInteger(num) ? '0o' + num.toString(8) : num.toString(8);
        if (type === 'sci') return num.toExponential(4);
        return '';
    }

    function calcFromTo() {
        const str = fromVal.value;
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        fromCode.textContent = fromSelect.options[fromSelect.selectedIndex].text.split(' (')[0];
        toCode.textContent = toSelect.options[toSelect.selectedIndex].text.split(' (')[0];

        if (!str.trim()) {
            toVal.value = '';
            summaryFormula.textContent = 'Empty Input';
            updateMultiGrid(NaN);
            return;
        }

        const decNum = parseToDecNumber(str, fromU);
        if (isNaN(decNum)) {
            toVal.value = 'Invalid Input';
            summaryFormula.textContent = 'Invalid Numerical Format';
            return;
        }

        const result = formatFromDecNumber(decNum, toU);
        toVal.value = result;

        summaryFormula.textContent = `${str} (${fromSelect.options[fromSelect.selectedIndex].text.split(' (')[0]}) = ${result} (${toSelect.options[toSelect.selectedIndex].text.split(' (')[0]})`;
        updateMultiGrid(decNum);
    }

    function calcToFrom() {
        const str = toVal.value;
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (!str.trim()) {
            fromVal.value = '';
            return;
        }

        const decNum = parseToDecNumber(str, toU);
        if (isNaN(decNum)) {
            fromVal.value = 'Invalid Input';
            return;
        }

        const result = formatFromDecNumber(decNum, fromU);
        fromVal.value = result;

        summaryFormula.textContent = `${result} (${fromSelect.options[fromSelect.selectedIndex].text.split(' (')[0]}) = ${str} (${toSelect.options[toSelect.selectedIndex].text.split(' (')[0]})`;
        updateMultiGrid(decNum);
    }

    function updateMultiGrid(decNum) {
        multiGrid.innerHTML = '';
        if (isNaN(decNum)) return;

        const items = [
            { label: 'Decimal Number', val: parseFloat(decNum.toFixed(6)).toString() },
            { label: 'Simplified Fraction', val: decimalToFraction(decNum) },
            { label: 'Percentage', val: `${parseFloat((decNum * 100).toFixed(4))}%` },
            { label: 'Scientific Notation', val: decNum.toExponential(4) },
            { label: 'Binary Integer (2)', val: Number.isInteger(decNum) ? decNum.toString(2) : '—' },
            { label: 'Hexadecimal (16)', val: Number.isInteger(decNum) ? '0x' + decNum.toString(16).toUpperCase() : '—' }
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

    window.setQuickVal = function(val, isTo = false, format = null) {
        if (format) {
            if (isTo) toSelect.value = format;
            else fromSelect.value = format;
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
        fromVal.value = '0.75';
        calcFromTo();
    });

    copyBtn.addEventListener('click', () => {
        const text = `${fromVal.value} (${fromSelect.options[fromSelect.selectedIndex].text.split(' (')[0]}) = ${toVal.value} (${toSelect.options[toSelect.selectedIndex].text.split(' (')[0]})`;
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
