@extends('layouts.app', ['title' => 'Binary Converter - Convert Binary (Base-2) to Decimal, Hex, ASCII Text & Octal', 'platforms' => $platforms])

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
    <h1>Binary Converter</h1>

    <p class="tool-intro">
        Convert binary machine strings (0s and 1s) to and from <strong>Decimal numbers, Hexadecimal (0x), ASCII / UTF-8 Plain Text, Octal (0o), and Base64</strong> with real-time bidirectional translation.
    </p>

    <ul class="tool-steps-list">
        <li>Enter binary code or standard text/numbers in either field — translations update live.</li>
        <li>Supports binary-to-text (e.g. <code>01001000 01101001</code> \(\rightarrow\) <strong>Hi</strong>) and binary-to-integer conversions.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/binary-converter" class="tool-tab-link active"><i class="fas fa-code"></i> Binary Converter</a>
            <a href="/number-converter" class="tool-tab-link"><i class="fas fa-arrow-down-1-9"></i> Number Converter</a>
            <a href="/base-converter" class="tool-tab-link"><i class="fas fa-binary"></i> Base Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">01001000 01101001 (Binary) = "Hi" (ASCII Text)</div>
                    <div class="unit-formula-text" id="summarySub">8-bit binary bytecode to ASCII string translation</div>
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
                        <span id="fromUnitCode">Binary (2)</span>
                    </div>
                    <input type="text" id="fromValue" class="unit-input-field" value="01001000 01101001" placeholder="Enter binary (0s & 1s)">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="bin" selected>Binary Code (01001000...)</option>
                        <option value="text">ASCII / UTF-8 Plain Text</option>
                        <option value="dec">Decimal Integer (Base-10)</option>
                        <option value="hex">Hexadecimal (0x / Base-16)</option>
                        <option value="oct">Octal (Base-8)</option>
                        <option value="b64">Base64 Encoded</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal('01001000 01101001', false, 'bin')">"Hi" in Binary</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('01001111 01001011', false, 'bin')">"OK" in Binary</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('11111111', false, 'bin')">255 (11111111)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('10000000', false, 'bin')">128 (10000000)</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Format</span>
                        <span id="toUnitCode">ASCII Text</span>
                    </div>
                    <input type="text" id="toValue" class="unit-input-field" value="Hi" placeholder="Result">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="bin">Binary Code (01001000...)</option>
                        <option value="text" selected>ASCII / UTF-8 Plain Text</option>
                        <option value="dec">Decimal Integer (Base-10)</option>
                        <option value="hex">Hexadecimal (0x / Base-16)</option>
                        <option value="oct">Octal (Base-8)</option>
                        <option value="b64">Base64 Encoded</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal('Hello World', true, 'text')">"Hello World"</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('1024', true, 'dec')">1024 (Decimal)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('FF', true, 'hex')">0xFF (Hex)</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal('SGVsbG8=', true, 'b64')">Base64 Text</button>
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
                    <i class="fas fa-microchip" style="color: var(--tool-blue);"></i> Equivalent Formats & Encoding:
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
        <h2>How Binary to Text & Integer Conversion Works</h2>
        <p>
            In computer systems, every character in an ASCII or UTF-8 text string is represented by an 8-bit byte (a combination of eight 0s and 1s). For example, the letter <strong>'A'</strong> corresponds to ASCII code <strong>65</strong>, which translates to binary <strong>01000001</strong>.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Byte Math:</strong>
            $$\text{'A'} \rightarrow 65 \rightarrow (0 \times 128) + (1 \times 64) + (0 \times 32) + (0 \times 16) + (0 \times 8) + (0 \times 4) + (0 \times 2) + (1 \times 1) = 01000001_2$$
        </div>

        <h2>Common ASCII Characters in Binary</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Character</th>
                    <th>ASCII Decimal</th>
                    <th>8-Bit Binary</th>
                    <th>Hexadecimal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Space</strong></td>
                    <td>32</td>
                    <td>0010 0000</td>
                    <td>0x20</td>
                </tr>
                <tr>
                    <td><strong>'0' (Digit)</strong></td>
                    <td>48</td>
                    <td>0011 0000</td>
                    <td>0x30</td>
                </tr>
                <tr>
                    <td><strong>'A' (Capital)</strong></td>
                    <td>65</td>
                    <td>0100 0001</td>
                    <td>0x41</td>
                </tr>
                <tr>
                    <td><strong>'H' (Capital)</strong></td>
                    <td>72</td>
                    <td>0100 1000</td>
                    <td>0x48</td>
                </tr>
                <tr>
                    <td><strong>'a' (Lower)</strong></td>
                    <td>97</td>
                    <td>0110 0001</td>
                    <td>0x61</td>
                </tr>
                <tr>
                    <td><strong>'i' (Lower)</strong></td>
                    <td>105</td>
                    <td>0110 1001</td>
                    <td>0x69</td>
                </tr>
                <tr>
                    <td><strong>'z' (Lower)</strong></td>
                    <td>122</td>
                    <td>0111 1010</td>
                    <td>0x7A</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
// Helpers for text <-> binary
function textToBinary(str) {
    return Array.from(str)
        .map(ch => ch.charCodeAt(0).toString(2).padStart(8, '0'))
        .join(' ');
}

function binaryToText(bin) {
    const clean = bin.replace(/\s+/g, '');
    let res = '';
    for (let i = 0; i < clean.length; i += 8) {
        const byte = clean.slice(i, i + 8);
        if (byte.length === 8) {
            res += String.fromCharCode(parseInt(byte, 2));
        }
    }
    return res;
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

        let intermediate = { isText: false, text: '', num: NaN };

        if (fromType === 'bin') {
            const clean = inputStr.trim().replace(/[^01]/g, '');
            if (!clean) return '';
            // If length is a multiple of 8 and has spaces or length > 8, might be text or number
            if (clean.length % 8 === 0 && clean.length <= 64) {
                intermediate.isText = true;
                intermediate.text = binaryToText(clean);
            }
            intermediate.num = parseInt(clean, 2);
        } else if (fromType === 'text') {
            intermediate.isText = true;
            intermediate.text = inputStr;
            intermediate.num = inputStr.length === 1 ? inputStr.charCodeAt(0) : NaN;
        } else if (fromType === 'dec') {
            intermediate.num = parseInt(inputStr.trim(), 10);
            if (!isNaN(intermediate.num)) {
                intermediate.isText = true;
                intermediate.text = String.fromCharCode(intermediate.num);
            }
        } else if (fromType === 'hex') {
            const clean = inputStr.trim().replace(/^0x/i, '');
            intermediate.num = parseInt(clean, 16);
            if (!isNaN(intermediate.num)) {
                intermediate.isText = true;
                intermediate.text = String.fromCharCode(intermediate.num);
            }
        } else if (fromType === 'oct') {
            intermediate.num = parseInt(inputStr.trim(), 8);
        } else if (fromType === 'b64') {
            try {
                intermediate.text = atob(inputStr.trim());
                intermediate.isText = true;
            } catch(e) {}
        }

        // Now convert intermediate to target type
        if (toType === 'bin') {
            if (intermediate.isText && intermediate.text) {
                return textToBinary(intermediate.text);
            }
            if (!isNaN(intermediate.num)) {
                return intermediate.num.toString(2);
            }
        } else if (toType === 'text') {
            if (intermediate.isText && intermediate.text) {
                return intermediate.text;
            }
            if (!isNaN(intermediate.num)) {
                return String.fromCharCode(intermediate.num);
            }
        } else if (toType === 'dec') {
            if (!isNaN(intermediate.num)) return intermediate.num.toString(10);
            if (intermediate.text && intermediate.text.length === 1) return intermediate.text.charCodeAt(0).toString(10);
        } else if (toType === 'hex') {
            if (!isNaN(intermediate.num)) return intermediate.num.toString(16).toUpperCase();
            if (intermediate.text) {
                return Array.from(intermediate.text).map(c => c.charCodeAt(0).toString(16).padStart(2, '0').toUpperCase()).join(' ');
            }
        } else if (toType === 'oct') {
            if (!isNaN(intermediate.num)) return intermediate.num.toString(8);
        } else if (toType === 'b64') {
            if (intermediate.text) {
                return btoa(intermediate.text);
            }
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

    function updateMultiGrid(val, activeType = 'bin') {
        multiGrid.innerHTML = '';
        if (!val) return;

        const binVal = convertInput(val, activeType, 'bin');
        const textVal = convertInput(val, activeType, 'text');
        const decVal = convertInput(val, activeType, 'dec');
        const hexVal = convertInput(val, activeType, 'hex');
        const octVal = convertInput(val, activeType, 'oct');
        const b64Val = convertInput(val, activeType, 'b64');

        const items = [
            { label: 'Binary (Base 2)', val: binVal || '—' },
            { label: 'Plain Text (ASCII)', val: textVal ? `"${textVal}"` : '—' },
            { label: 'Decimal (Base 10)', val: decVal || '—' },
            { label: 'Hexadecimal (16)', val: hexVal ? '0x' + hexVal : '—' },
            { label: 'Octal (Base 8)', val: octVal ? '0o' + octVal : '—' },
            { label: 'Base64', val: b64Val || '—' }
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
        fromVal.value = '01001000 01101001';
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
