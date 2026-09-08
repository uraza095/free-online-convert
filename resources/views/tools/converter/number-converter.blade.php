@extends('layouts.app', ['title' => 'Number Converter - Convert Decimal, Binary, Hexadecimal, Octal & Roman Numerals', 'platforms' => $platforms])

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
    <h1>Number Base & Numeral Converter</h1>

    <p class="tool-intro">
        Convert positional numeral system bases and historical notations across <strong>Decimal (Base-10), Binary (Base-2), Hexadecimal (Base-16), Octal (Base-8), and Roman Numerals</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any number or numeral in either box — conversions recalculate in real-time.</li>
        <li>Select from standard programming radix bases (2, 8, 10, 16, 32, 36) and ancient Roman numerals.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/number-converter" class="tool-tab-link active"><i class="fas fa-arrow-down-1-9"></i> Number Converter</a>
            <a href="/data-storage-converter" class="tool-tab-link"><i class="fas fa-hard-drive"></i> Data Storage Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">255 (Decimal) = FF (Hexadecimal)</div>
                    <div class="unit-formula-text" id="summarySub">Base-10 Decimal to Base-16 Hexadecimal representation</div>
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
                        <span>From Number Base</span>
                        <span id="fromUnitCode">Base 10</span>
                    </div>
                    <input type="text" id="fromValue" class="unit-input-field" value="255" placeholder="Enter number">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="10" selected>Decimal (Base-10)</option>
                        <option value="2">Binary (Base-2)</option>
                        <option value="16">Hexadecimal (Base-16)</option>
                        <option value="8">Octal (Base-8)</option>
                        <option value="roman">Roman Numerals (I, V, X, L, C, D, M)</option>
                        <option value="32">Base-32</option>
                        <option value="36">Base-36 (Alphanumeric)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal('255', false, '10')">255 (Max 8-bit)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('1024', false, '10')">1024 (2¹⁰)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('65535', false, '10')">65535 (16-bit)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('2026', false, '10')">2026 (Year)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Number Base</span>
                        <span id="toUnitCode">Base 16</span>
                    </div>
                    <input type="text" id="toValue" class="unit-input-field" value="FF" placeholder="Result">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="10">Decimal (Base-10)</option>
                        <option value="2">Binary (Base-2)</option>
                        <option value="16" selected>Hexadecimal (Base-16)</option>
                        <option value="8">Octal (Base-8)</option>
                        <option value="roman">Roman Numerals (I, V, X, L, C, D, M)</option>
                        <option value="32">Base-32</option>
                        <option value="36">Base-36 (Alphanumeric)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal('11111111', true, '2')">11111111 (Binary)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('DEADBEEF', true, '16')">0xDEADBEEF</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('MMXXVI', true, 'roman')">MMXXVI (2026)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('777', true, '8')">777 (Octal)</button>
                    </div>
                </div>
            </div>

            <!-- Swap Button -->
            <div class="unit-swap-row">
                <button type="button" class="unit-swap-btn" id="swapUnitsBtn" title="Swap Radix Bases">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-calculator" style="color: var(--tool-blue);"></i> Equivalent Numeral Representations:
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
        <h2>Positional Numeral Systems & Radix Mathematics</h2>
        <p>
            A numeral system is a mathematical notation for representing numbers using digits or other symbols. In computer science and digital electronics, positional systems with radix powers of two (Binary, Octal, Hexadecimal) are fundamental.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Key Bases:</strong>
            <ul>
                <li><strong>Binary (Base 2):</strong> Uses symbols <code>0</code> and <code>1</code>. Directly mirrors electrical transistor states (ON/OFF).</li>
                <li><strong>Octal (Base 8):</strong> Uses symbols <code>0-7</code>. Each octal digit represents exactly 3 binary bits.</li>
                <li><strong>Decimal (Base 10):</strong> Standard human numbering system using digits <code>0-9</code>.</li>
                <li><strong>Hexadecimal (Base 16):</strong> Uses digits <code>0-9</code> and letters <code>A-F</code>. Each hex digit represents exactly 4 binary bits (1 nibble).</li>
            </ul>
        </div>

        <h2>Radix Reference Comparison</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Decimal (10)</th>
                    <th>Binary (2)</th>
                    <th>Hexadecimal (16)</th>
                    <th>Octal (8)</th>
                    <th>Roman Numeral</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>1</strong></td>
                    <td>0001</td>
                    <td>0x1</td>
                    <td>1</td>
                    <td>I</td>
                </tr>
                <tr>
                    <td><strong>5</strong></td>
                    <td>0101</td>
                    <td>0x5</td>
                    <td>5</td>
                    <td>V</td>
                </tr>
                <tr>
                    <td><strong>10</strong></td>
                    <td>1010</td>
                    <td>0xA</td>
                    <td>12</td>
                    <td>X</td>
                </tr>
                <tr>
                    <td><strong>16</strong></td>
                    <td>0001 0000</td>
                    <td>0x10</td>
                    <td>20</td>
                    <td>XVI</td>
                </tr>
                <tr>
                    <td><strong>50</strong></td>
                    <td>0011 0010</td>
                    <td>0x32</td>
                    <td>62</td>
                    <td>L</td>
                </tr>
                <tr>
                    <td><strong>100</strong></td>
                    <td>0110 0100</td>
                    <td>0x64</td>
                    <td>144</td>
                    <td>C</td>
                </tr>
                <tr>
                    <td><strong>255</strong></td>
                    <td>1111 1111</td>
                    <td>0xFF</td>
                    <td>377</td>
                    <td>CCLV</td>
                </tr>
                <tr>
                    <td><strong>1000</strong></td>
                    <td>11 1110 1000</td>
                    <td>0x3E8</td>
                    <td>1750</td>
                    <td>M</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
function toRoman(num) {
    if (isNaN(num) || num < 1 || num > 3999999 || !Number.isInteger(num)) return 'N/A';
    const lookup = [
        { val: 1000, sym: 'M' },
        { val: 900, sym: 'CM' },
        { val: 500, sym: 'D' },
        { val: 400, sym: 'CD' },
        { val: 100, sym: 'C' },
        { val: 90, sym: 'XC' },
        { val: 50, sym: 'L' },
        { val: 40, sym: 'XL' },
        { val: 10, sym: 'X' },
        { val: 9, sym: 'IX' },
        { val: 5, sym: 'V' },
        { val: 4, sym: 'IV' },
        { val: 1, sym: 'I' }
    ];
    let res = '';
    let temp = num;
    lookup.forEach(item => {
        while (temp >= item.val) {
            res += item.sym;
            temp -= item.val;
        }
    });
    return res;
}

function fromRoman(str) {
    if (!str) return NaN;
    const clean = str.toUpperCase().trim();
    const map = { I: 1, V: 5, X: 10, L: 50, C: 100, D: 500, M: 1000 };
    let total = 0;
    for (let i = 0; i < clean.length; i++) {
        const cur = map[clean[i]];
        const next = map[clean[i + 1]];
        if (!cur) return NaN;
        if (next && next > cur) {
            total += (next - cur);
            i++;
        } else {
            total += cur;
        }
    }
    return total;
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

    function parseToDecimal(valStr, base) {
        if (!valStr || !valStr.trim()) return NaN;
        const clean = valStr.trim();
        if (base === 'roman') {
            return fromRoman(clean);
        }
        const b = parseInt(base, 10);
        return parseInt(clean, b);
    }

    function formatFromDecimal(decNum, base) {
        if (isNaN(decNum)) return '';
        if (base === 'roman') {
            return toRoman(decNum);
        }
        const b = parseInt(base, 10);
        return decNum.toString(b).toUpperCase();
    }

    function calcFromTo() {
        const str = fromVal.value.trim();
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        fromCode.textContent = fromU === 'roman' ? 'Roman' : `Base ${fromU}`;
        toCode.textContent = toU === 'roman' ? 'Roman' : `Base ${toU}`;

        if (!str) {
            toVal.value = '';
            summaryFormula.textContent = '0 = 0';
            updateMultiGrid(0);
            return;
        }

        const dec = parseToDecimal(str, fromU);
        if (isNaN(dec)) {
            toVal.value = 'Invalid Input';
            summaryFormula.textContent = 'Invalid Number / Base Format';
            return;
        }

        const result = formatFromDecimal(dec, toU);
        toVal.value = result;

        summaryFormula.textContent = `${str} (${fromSelect.options[fromSelect.selectedIndex].text.split(' (')[0]}) = ${result} (${toSelect.options[toSelect.selectedIndex].text.split(' (')[0]})`;
        updateMultiGrid(dec);
    }

    function calcToFrom() {
        const str = toVal.value.trim();
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (!str) {
            fromVal.value = '';
            return;
        }

        const dec = parseToDecimal(str, toU);
        if (isNaN(dec)) {
            fromVal.value = 'Invalid Input';
            return;
        }

        const result = formatFromDecimal(dec, fromU);
        fromVal.value = result;

        summaryFormula.textContent = `${result} (${fromSelect.options[fromSelect.selectedIndex].text.split(' (')[0]}) = ${str} (${toSelect.options[toSelect.selectedIndex].text.split(' (')[0]})`;
        updateMultiGrid(dec);
    }

    function updateMultiGrid(dec) {
        multiGrid.innerHTML = '';
        if (isNaN(dec)) return;

        const items = [
            { label: 'Decimal (10)', val: dec.toString(10) },
            { label: 'Hexadecimal (16)', val: '0x' + dec.toString(16).toUpperCase() },
            { label: 'Binary (2)', val: dec.toString(2) },
            { label: 'Octal (8)', val: '0o' + dec.toString(8) },
            { label: 'Roman', val: toRoman(dec) },
            { label: 'Base-36', val: dec.toString(36).toUpperCase() }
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

    window.setQuickVal = function(val, isTo = false, base = null) {
        if (base) {
            if (isTo) toSelect.value = base;
            else fromSelect.value = base;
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
        fromVal.value = '255';
        calcFromTo();
    });

    copyBtn.addEventListener('click', () => {
        const text = `${fromVal.value} (${fromSelect.options[fromSelect.selectedIndex].text}) = ${toVal.value} (${toSelect.options[toSelect.selectedIndex].text})`;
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
