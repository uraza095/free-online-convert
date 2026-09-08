@extends('layouts.app', ['title' => 'Hexadecimal Converter - Convert Hex (0x) to Decimal, Binary, ASCII Text & RGB Color', 'platforms' => $platforms])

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
    <h1>Hexadecimal Converter</h1>

    <p class="tool-intro">
        Convert Hexadecimal numbers (Base-16) to and from <strong>Decimal (Base-10), Binary (Base-2), ASCII / UTF-8 Plain Text, RGB Hex Colors (#RRGGBB), and Octal</strong> with real-time two-way calculations.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any hexadecimal string (with or without <code>0x</code> or <code>#</code> prefixes).</li>
        <li>Converts to programming integers, binary nibbles, ASCII text, and HTML/CSS color codes.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/hexadecimal-converter" class="tool-tab-link active"><i class="fas fa-hashtag"></i> Hex Converter</a>
            <a href="/binary-converter" class="tool-tab-link"><i class="fas fa-code"></i> Binary Converter</a>
            <a href="/decimal-converter" class="tool-tab-link"><i class="fas fa-divide"></i> Decimal Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">0xFF (Hex) = 255 (Decimal)</div>
                    <div class="unit-formula-text" id="summarySub">Base-16 Hexadecimal to Base-10 Decimal integer conversion</div>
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
                        <span id="fromUnitCode">Hexadecimal (16)</span>
                    </div>
                    <input type="text" id="fromValue" class="unit-input-field" value="FF" placeholder="Enter hex (0-9, A-F)">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="hex" selected>Hexadecimal (Base-16 / 0x)</option>
                        <option value="dec">Decimal (Base-10 Integer)</option>
                        <option value="bin">Binary (Base-2)</option>
                        <option value="text">ASCII / UTF-8 Plain Text</option>
                        <option value="color">HTML/CSS Color (#RRGGBB / RGB)</option>
                        <option value="oct">Octal (Base-8)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal('FF', false, 'hex')">FF (255)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('4869', false, 'hex')">4869 ("Hi")</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('3B82F6', false, 'hex')">#3B82F6 (Blue)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('FFFF', false, 'hex')">FFFF (65,535)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Format</span>
                        <span id="toUnitCode">Decimal</span>
                    </div>
                    <input type="text" id="toValue" class="unit-input-field" value="255" placeholder="Result">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="hex">Hexadecimal (Base-16 / 0x)</option>
                        <option value="dec" selected>Decimal (Base-10 Integer)</option>
                        <option value="bin">Binary (Base-2)</option>
                        <option value="text">ASCII / UTF-8 Plain Text</option>
                        <option value="color">HTML/CSS Color (#RRGGBB / RGB)</option>
                        <option value="oct">Octal (Base-8)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal('1024', true, 'dec')">1024 (0x400)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('11111111', true, 'bin')">11111111 (0xFF)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('Hello', true, 'text')">"Hello"</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('rgb(255, 0, 0)', true, 'color')">Red Color</button>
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
                    <i class="fas fa-cubes" style="color: var(--tool-blue);"></i> Equivalent Hexadecimal Representations:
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
        <h2>Hexadecimal Mathematics & Nibble Alignment</h2>
        <p>
            The <strong>Hexadecimal (hex)</strong> numeral system uses 16 symbols: the decimal digits <code>0-9</code> and the letters <code>A, B, C, D, E, F</code> (representing values 10 through 15).
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>The 4-Bit Nibble Rule:</strong>
            Every single hexadecimal digit corresponds to exactly <strong>4 binary bits (1 nibble)</strong>. Two hexadecimal digits form a complete <strong>8-bit byte</strong> (\(16^2 = 256\) possible values from <code>0x00</code> to <code>0xFF</code>).
        </div>

        <h2>Hex to Binary & Decimal Reference Table</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Hex Digit</th>
                    <th>Decimal Value</th>
                    <th>4-Bit Binary</th>
                    <th>Hex Digit</th>
                    <th>Decimal Value</th>
                    <th>4-Bit Binary</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>0x0</strong></td>
                    <td>0</td>
                    <td>0000</td>
                    <td><strong>0x8</strong></td>
                    <td>8</td>
                    <td>1000</td>
                </tr>
                <tr>
                    <td><strong>0x1</strong></td>
                    <td>1</td>
                    <td>0001</td>
                    <td><strong>0x9</strong></td>
                    <td>9</td>
                    <td>1001</td>
                </tr>
                <tr>
                    <td><strong>0x2</strong></td>
                    <td>2</td>
                    <td>0010</td>
                    <td><strong>0xA</strong></td>
                    <td>10</td>
                    <td>1010</td>
                </tr>
                <tr>
                    <td><strong>0x3</strong></td>
                    <td>3</td>
                    <td>0011</td>
                    <td><strong>0xB</strong></td>
                    <td>11</td>
                    <td>1011</td>
                </tr>
                <tr>
                    <td><strong>0x4</strong></td>
                    <td>4</td>
                    <td>0100</td>
                    <td><strong>0xC</strong></td>
                    <td>12</td>
                    <td>1100</td>
                </tr>
                <tr>
                    <td><strong>0x5</strong></td>
                    <td>5</td>
                    <td>0101</td>
                    <td><strong>0xD</strong></td>
                    <td>13</td>
                    <td>1101</td>
                </tr>
                <tr>
                    <td><strong>0x6</strong></td>
                    <td>6</td>
                    <td>0110</td>
                    <td><strong>0xE</strong></td>
                    <td>14</td>
                    <td>1110</td>
                </tr>
                <tr>
                    <td><strong>0x7</strong></td>
                    <td>7</td>
                    <td>0111</td>
                    <td><strong>0xF</strong></td>
                    <td>15</td>
                    <td>1111</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
function hexToText(hexStr) {
    const clean = hexStr.replace(/^0x/i, '').replace(/[^0-9a-f]/gi, '');
    let res = '';
    for (let i = 0; i < clean.length; i += 2) {
        const byte = clean.slice(i, i + 2);
        if (byte.length === 2) {
            res += String.fromCharCode(parseInt(byte, 16));
        }
    }
    return res;
}

function textToHex(str) {
    return Array.from(str)
        .map(c => c.charCodeAt(0).toString(16).padStart(2, '0').toUpperCase())
        .join('');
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

    function convertInput(inputStr, fromType, toType) {
        if (!inputStr.trim()) return '';

        let intermediate = { hex: '', num: NaN, text: '' };

        if (fromType === 'hex') {
            const clean = inputStr.trim().replace(/^0x/i, '').replace(/^#/i, '');
            intermediate.hex = clean.toUpperCase();
            intermediate.num = parseInt(clean, 16);
            if (clean.length % 2 === 0 && clean.length <= 32) {
                intermediate.text = hexToText(clean);
            }
        } else if (fromType === 'dec') {
            intermediate.num = parseInt(inputStr.trim(), 10);
            if (!isNaN(intermediate.num)) {
                intermediate.hex = intermediate.num.toString(16).toUpperCase();
            }
        } else if (fromType === 'bin') {
            const clean = inputStr.trim().replace(/[^01]/g, '');
            intermediate.num = parseInt(clean, 2);
            if (!isNaN(intermediate.num)) {
                intermediate.hex = intermediate.num.toString(16).toUpperCase();
            }
        } else if (fromType === 'text') {
            intermediate.text = inputStr;
            intermediate.hex = textToHex(inputStr);
            if (inputStr.length === 1) {
                intermediate.num = inputStr.charCodeAt(0);
            }
        } else if (fromType === 'color') {
            const clean = inputStr.trim().replace(/^#/i, '');
            intermediate.hex = clean.toUpperCase();
        } else if (fromType === 'oct') {
            intermediate.num = parseInt(inputStr.trim(), 8);
            if (!isNaN(intermediate.num)) {
                intermediate.hex = intermediate.num.toString(16).toUpperCase();
            }
        }

        // Format to target type
        if (toType === 'hex') {
            return intermediate.hex ? '0x' + intermediate.hex : '';
        } else if (toType === 'dec') {
            if (!isNaN(intermediate.num)) return intermediate.num.toString(10);
            if (intermediate.hex) return parseInt(intermediate.hex, 16).toString(10);
        } else if (toType === 'bin') {
            if (!isNaN(intermediate.num)) return intermediate.num.toString(2);
            if (intermediate.hex) {
                return Array.from(intermediate.hex).map(h => parseInt(h, 16).toString(2).padStart(4, '0')).join(' ');
            }
        } else if (toType === 'text') {
            if (intermediate.text) return intermediate.text;
            if (intermediate.hex) return hexToText(intermediate.hex);
        } else if (toType === 'color') {
            const hex6 = intermediate.hex.padStart(6, '0').slice(-6);
            const r = parseInt(hex6.slice(0, 2), 16) || 0;
            const g = parseInt(hex6.slice(2, 4), 16) || 0;
            const b = parseInt(hex6.slice(4, 6), 16) || 0;
            return `#${hex6} (rgb(${r}, ${g}, ${b}))`;
        } else if (toType === 'oct') {
            if (!isNaN(intermediate.num)) return intermediate.num.toString(8);
            if (intermediate.hex) return parseInt(intermediate.hex, 16).toString(8);
        }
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
            updateMultiGrid('');
            return;
        }

        const result = convertInput(str, fromU, toU);
        toVal.value = result || 'Invalid';

        summaryFormula.textContent = `${str} = ${result}`;
        updateMultiGrid(str, fromU);
    }

    function calcToFrom() {
        const str = toVal.value;
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (!str.trim()) {
            fromVal.value = '';
            return;
        }

        const result = convertInput(str, toU, fromU);
        fromVal.value = result || 'Invalid';

        summaryFormula.textContent = `${result} = ${str}`;
        updateMultiGrid(result, fromU);
    }

    function updateMultiGrid(val, activeType = 'hex') {
        multiGrid.innerHTML = '';
        if (!val) return;

        const hexVal = convertInput(val, activeType, 'hex');
        const decVal = convertInput(val, activeType, 'dec');
        const binVal = convertInput(val, activeType, 'bin');
        const textVal = convertInput(val, activeType, 'text');
        const colorVal = convertInput(val, activeType, 'color');
        const octVal = convertInput(val, activeType, 'oct');

        const items = [
            { label: 'Hexadecimal (16)', val: hexVal || '—' },
            { label: 'Decimal (10)', val: decVal || '—' },
            { label: 'Binary (2)', val: binVal || '—' },
            { label: 'ASCII Text', val: textVal ? `"${textVal}"` : '—' },
            { label: 'CSS Color', val: colorVal || '—' },
            { label: 'Octal (8)', val: octVal ? '0o' + octVal : '—' }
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
    toSelect.addEventListener('change', calcToFrom);

    swapBtn.addEventListener('click', () => {
        const temp = fromSelect.value;
        fromSelect.value = toSelect.value;
        toSelect.value = temp;
        calcFromTo();
    });

    resetBtn.addEventListener('click', () => {
        fromVal.value = 'FF';
        calcFromTo();
    });

    copyBtn.addEventListener('click', () => {
        const text = toVal.value;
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
