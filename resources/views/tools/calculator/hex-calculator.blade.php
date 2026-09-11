@extends('layouts.app', ['title' => 'Hex Calculator - Hexadecimal Arithmetic, Bitwise & Conversions', 'platforms' => $platforms])

@section('content')
<style>
    .hexCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hexCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hexCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(124, 58, 237, 0.15) 0%, rgba(109, 40, 217, 0.15) 100%);
        color: #7c3aed;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hexCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hexCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hexCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Operator & Mode Selector */
    .hexModeRow {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }
    .hexModeBtn {
        padding: 8px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #f8fafc;
        color: #334155;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .hexModeBtn.active {
        background: #f5f3ff;
        border-color: #8b5cf6;
        color: #6d28d9;
    }

    /* Form Grid */
    .hexFormGrid {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .hexFormGrid {
            grid-template-columns: 1fr;
        }
    }
    .hexField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .hexField label {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
    }
    .hexInput {
        padding: 12px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 17px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        font-family: monospace;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }
    .hexInput:focus {
        outline: none;
        border-color: #7c3aed;
        box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
    }
    .hexOpBadge {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #0f172a;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        font-weight: 900;
        margin: 0 auto;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
    }

    /* Hero Result Card */
    .hexHeroCard {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .hexHeroVal {
        font-size: 38px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: 0.08em;
        line-height: 1.15;
        margin: 6px 0 8px;
        color: #c084fc;
        word-break: break-all;
    }

    /* Conversions Grid */
    .hexStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .hexStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .hexStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }
    .hexStatVal {
        font-size: 20px;
        font-weight: 900;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Steps Box */
    .hexStepsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .hexStepItem {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.7;
        margin-bottom: 8px;
    }

    /* Guide Box */
    .hexGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hexGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hexCalcWrap">
    <div class="hexCalcHeader">
        <div class="hexCalcBadge"><i class="fas fa-cube"></i> Base-16 Arithmetic & Bitwise Logic Engine</div>
        <h1 class="hexCalcTitle">Hex Calculator</h1>
        <p class="hexCalcSub">Add, subtract, multiply, divide, and execute bitwise logic on Hexadecimal numbers (0-9, A-F) with instant conversions to Decimal, Binary, and Octal.</p>
    </div>

    <div class="hexCalcCard">
        <!-- Operations Tab -->
        <div class="hexModeRow">
            <button type="button" class="hexModeBtn active" data-op="add"><i class="fas fa-plus"></i> Add (+)</button>
            <button type="button" class="hexModeBtn" data-op="sub"><i class="fas fa-minus"></i> Subtract (-)</button>
            <button type="button" class="hexModeBtn" data-op="mul"><i class="fas fa-times"></i> Multiply (&times;)</button>
            <button type="button" class="hexModeBtn" data-op="div"><i class="fas fa-divide"></i> Divide (&divide;)</button>
            <button type="button" class="hexModeBtn" data-op="and"><i class="fas fa-circle-nodes"></i> AND (&amp;)</button>
            <button type="button" class="hexModeBtn" data-op="or"><i class="fas fa-network-wired"></i> OR (|)</button>
            <button type="button" class="hexModeBtn" data-op="xor"><i class="fas fa-shuffle"></i> XOR (^)</button>
            <button type="button" class="hexModeBtn" data-op="not"><i class="fas fa-ban"></i> NOT (~)</button>
        </div>

        <!-- Form Grid -->
        <div class="hexFormGrid">
            <div class="hexField">
                <label for="hexA">Hexadecimal Value A:</label>
                <input type="text" id="hexA" class="hexInput" value="A4F" placeholder="e.g. A4F" autocomplete="off" spellcheck="false">
                <small style="color: #64748b; font-size: 11px;">Decimal: <strong id="decA">2639</strong></small>
            </div>

            <div class="hexOpBadge" id="opSymbol">+</div>

            <div class="hexField" id="fieldBWrap">
                <label for="hexB">Hexadecimal Value B:</label>
                <input type="text" id="hexB" class="hexInput" value="3B2" placeholder="e.g. 3B2" autocomplete="off" spellcheck="false">
                <small style="color: #64748b; font-size: 11px;">Decimal: <strong id="decB">946</strong></small>
            </div>
        </div>

        <!-- Hero Card -->
        <div class="hexHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Hexadecimal Result (Base-16)</div>
            <div class="hexHeroVal" id="resHex">E01</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Hex addition: 0xA4F + 0x3B2 = 0xE01 (3585 in decimal)</div>
        </div>

        <!-- Multi-Base Stats Grid -->
        <div class="hexStatsGrid">
            <div class="hexStatBox">
                <div class="hexStatLbl">Decimal (Base-10)</div>
                <div class="hexStatVal" id="resDecimal" style="color: #2563eb;">3585</div>
            </div>
            <div class="hexStatBox">
                <div class="hexStatLbl">Binary (Base-2)</div>
                <div class="hexStatVal" id="resBinary" style="color: #7c3aed; font-size: 16px;">111000000001</div>
            </div>
            <div class="hexStatBox">
                <div class="hexStatLbl">Octal (Base-8)</div>
                <div class="hexStatVal" id="resOctal" style="color: #059669;">7001</div>
            </div>
            <div class="hexStatBox">
                <div class="hexStatLbl">Digits / Bits</div>
                <div class="hexStatVal" id="resDigits" style="color: #ea580c;">3 Hex Digits</div>
            </div>
        </div>

        <!-- Step-by-step breakdown -->
        <div class="hexStepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-check" style="color: #7c3aed;"></i> Calculation Steps & Radix Conversions</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="hexGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #7c3aed;"></i> Hexadecimal Values (0-9 &amp; A-F)</h4>
            <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 12px;">Hexadecimal (Base-16) uses digits 0 through 9 and letters A through F where: $A=10$, $B=11$, $C=12$, $D=13$, $E=14$, $F=15$. Each hex digit corresponds exactly to a 4-bit nibble in binary ($2^4 = 16$).</p>
            <ul class="hexGuideList">
                <li><strong>Hex Addition:</strong> Add column values; if the sum reaches or exceeds 16, carry $\lfloor \text{sum} / 16 \rfloor$ to the next column.</li>
                <li><strong>Hex Subtraction:</strong> When borrowing from the left column, 1 unit borrowed adds $16$ ($10_{16}$) to the current column.</li>
                <li><strong>Bitwise Logic:</strong> Each hex digit aligns with 4 binary bits for swift AND, OR, XOR, and NOT evaluations.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputA = document.getElementById('hexA');
    const inputB = document.getElementById('hexB');
    const decA = document.getElementById('decA');
    const decB = document.getElementById('decB');
    const fieldBWrap = document.getElementById('fieldBWrap');
    const opSymbol = document.getElementById('opSymbol');
    const modeBtns = document.querySelectorAll('.hexModeBtn');

    const resHex = document.getElementById('resHex');
    const resSummary = document.getElementById('resSummary');
    const resDecimal = document.getElementById('resDecimal');
    const resBinary = document.getElementById('resBinary');
    const resOctal = document.getElementById('resOctal');
    const resDigits = document.getElementById('resDigits');
    const stepsList = document.getElementById('stepsList');

    let currentOp = 'add';

    const opSymbols = {
        add: '+',
        sub: '-',
        mul: '\u00d7',
        div: '\u00f7',
        and: '&',
        or: '|',
        xor: '^',
        not: '~'
    };

    function cleanHex(str) {
        return str.replace(/[^0-9a-fA-F]/g, '').toUpperCase();
    }

    function calculate() {
        const valA = cleanHex(inputA.value);
        const valB = cleanHex(inputB.value);

        inputA.value = valA;
        if (currentOp !== 'not') {
            inputB.value = valB;
        }

        if (valA === '') {
            decA.textContent = '0';
            resHex.textContent = '0x0';
            resDecimal.textContent = '0';
            resBinary.textContent = '0';
            resOctal.textContent = '0';
            resDigits.textContent = '0 Digits';
            resSummary.textContent = 'Enter hexadecimal digits (0-9, A-F) to calculate.';
            return;
        }

        const numA = parseInt(valA, 16);
        decA.textContent = isNaN(numA) ? '0' : numA.toString();

        if (currentOp === 'not') {
            fieldBWrap.style.display = 'none';
            opSymbol.textContent = '~';

            // Bitwise NOT: flip 4 bits per hex character
            let bin = '';
            for (let i = 0; i < valA.length; i++) {
                bin += parseInt(valA[i], 16).toString(2).padStart(4, '0');
            }
            let notBin = '';
            for (let i = 0; i < bin.length; i++) {
                notBin += (bin[i] === '1') ? '0' : '1';
            }
            const notDec = parseInt(notBin, 2) || 0;
            const notHexStr = notDec.toString(16).toUpperCase();

            resHex.textContent = '0x' + notHexStr;
            resDecimal.textContent = notDec.toString();
            resBinary.textContent = notBin;
            resOctal.textContent = notDec.toString(8);
            resDigits.textContent = `${notHexStr.length} Hex Digits (${notBin.length} Bits)`;
            resSummary.textContent = `Bitwise NOT (1s Complement): ~0x${valA} = 0x${notHexStr} (${notDec} in decimal)`;

            stepsList.innerHTML = `
                <div class="hexStepItem"><strong>Step 1: Convert to Binary:</strong> 0x${valA} &rarr; <code>${bin}</code>.</div>
                <div class="hexStepItem"><strong>Step 2: Invert Bits:</strong> <code>${notBin}</code>.</div>
                <div class="hexStepItem"><strong>Step 3: Convert Back to Hex:</strong> <code>0x${notHexStr}</code> (Decimal: <strong>${notDec}</strong>).</div>
            `;
            return;
        }

        fieldBWrap.style.display = 'flex';
        opSymbol.textContent = opSymbols[currentOp] || '+';

        const numB = parseInt(valB, 16) || 0;
        decB.textContent = isNaN(numB) ? '0' : numB.toString();

        let resultNum = 0;
        let steps = [];

        if (currentOp === 'add') {
            resultNum = numA + numB;
            steps.push(`<strong>Step 1: Decimal conversion:</strong> 0x${valA} = ${numA}, 0x${valB} = ${numB}`);
            steps.push(`<strong>Step 2: Add values:</strong> ${numA} + ${numB} = <strong>${resultNum}</strong>`);
        } else if (currentOp === 'sub') {
            resultNum = numA - numB;
            if (resultNum < 0) {
                const absHex = Math.abs(resultNum).toString(16).toUpperCase();
                resHex.textContent = '-0x' + absHex;
                resDecimal.textContent = resultNum.toString();
                resBinary.textContent = '-' + Math.abs(resultNum).toString(2);
                resOctal.textContent = '-' + Math.abs(resultNum).toString(8);
                resDigits.textContent = `${absHex.length} Hex Digits (Negative)`;
                resSummary.textContent = `Hex subtraction: 0x${valA} - 0x${valB} = -0x${absHex} (${resultNum} in decimal)`;
                stepsList.innerHTML = `<div class="hexStepItem"><strong>Negative Result:</strong> 0x${valA} (${numA}) - 0x${valB} (${numB}) = -0x${absHex} (${resultNum}).</div>`;
                return;
            }
            steps.push(`<strong>Step 1: Decimal conversion:</strong> 0x${valA} = ${numA}, 0x${valB} = ${numB}`);
            steps.push(`<strong>Step 2: Subtract values:</strong> ${numA} - ${numB} = <strong>${resultNum}</strong>`);
        } else if (currentOp === 'mul') {
            resultNum = numA * numB;
            steps.push(`<strong>Step 1: Decimal conversion:</strong> 0x${valA} = ${numA}, 0x${valB} = ${numB}`);
            steps.push(`<strong>Step 2: Multiply values:</strong> ${numA} &times; ${numB} = <strong>${resultNum}</strong>`);
        } else if (currentOp === 'div') {
            if (numB === 0) {
                resHex.textContent = 'Cannot divide by 0';
                resDecimal.textContent = 'Undefined';
                resBinary.textContent = 'Undefined';
                resOctal.textContent = 'Undefined';
                resDigits.textContent = '0 Digits';
                resSummary.textContent = 'Division by zero is undefined.';
                stepsList.innerHTML = '<div class="hexStepItem" style="color: #ef4444;"><i class="fas fa-triangle-exclamation"></i> Error: Hexadecimal denominator cannot be 0.</div>';
                return;
            }
            const quotient = Math.floor(numA / numB);
            const remainder = numA % numB;
            resultNum = quotient;
            steps.push(`<strong>Step 1: Decimal integer division:</strong> ${numA} &divide; ${numB}`);
            steps.push(`<strong>Step 2: Quotient:</strong> 0x${quotient.toString(16).toUpperCase()} (${quotient}), <strong>Remainder:</strong> 0x${remainder.toString(16).toUpperCase()} (${remainder})`);
        } else if (currentOp === 'and') {
            resultNum = numA & numB;
            steps.push(`<strong>Step 1: Bitwise AND:</strong> 0x${valA} & 0x${valB}`);
            steps.push(`<strong>Step 2: Result:</strong> 0x${resultNum.toString(16).toUpperCase()}`);
        } else if (currentOp === 'or') {
            resultNum = numA | numB;
            steps.push(`<strong>Step 1: Bitwise OR:</strong> 0x${valA} | 0x${valB}`);
            steps.push(`<strong>Step 2: Result:</strong> 0x${resultNum.toString(16).toUpperCase()}`);
        } else if (currentOp === 'xor') {
            resultNum = numA ^ numB;
            steps.push(`<strong>Step 1: Bitwise XOR:</strong> 0x${valA} ^ 0x${valB}`);
            steps.push(`<strong>Step 2: Result:</strong> 0x${resultNum.toString(16).toUpperCase()}`);
        }

        const resHexStr = resultNum.toString(16).toUpperCase();
        resHex.textContent = '0x' + resHexStr;
        resDecimal.textContent = resultNum.toString();
        resBinary.textContent = resultNum.toString(2);
        resOctal.textContent = resultNum.toString(8);
        resDigits.textContent = `${resHexStr.length} Hex Digits`;
        resSummary.textContent = `Hex ${currentOp.toUpperCase()}: 0x${valA} ${opSymbols[currentOp]} 0x${valB} = 0x${resHexStr} (${resultNum} in decimal)`;

        steps.push(`<strong>Step 3: Base conversions:</strong> Hex: <strong>0x${resHexStr}</strong> | Decimal: <strong>${resultNum}</strong> | Binary: <strong>${resultNum.toString(2)}</strong> | Octal: <strong>${resultNum.toString(8)}</strong>`);
        stepsList.innerHTML = steps.map(s => `<div class="hexStepItem"><i class="fas fa-angle-right" style="color: #7c3aed; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    modeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            modeBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentOp = this.dataset.op;
            calculate();
        });
    });

    [inputA, inputB].forEach(el => {
        el.addEventListener('input', calculate);
    });

    calculate();
});
</script>
@endsection
