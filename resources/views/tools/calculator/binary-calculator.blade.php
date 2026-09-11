@extends('layouts.app', ['title' => 'Binary Calculator - Binary Addition, Subtraction, Bitwise & Conversions', 'platforms' => $platforms])

@section('content')
<style>
    .binCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .binCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .binCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.15) 0%, rgba(30, 64, 175, 0.15) 100%);
        color: #1d4ed8;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .binCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .binCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .binCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Operator & Mode Selector */
    .binModeRow {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }
    .binModeBtn {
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
    .binModeBtn.active {
        background: #eff6ff;
        border-color: #3b82f6;
        color: #1d4ed8;
    }

    /* Form Grid */
    .binFormGrid {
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
        .binFormGrid {
            grid-template-columns: 1fr;
        }
    }
    .binField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .binField label {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
    }
    .binInput {
        padding: 12px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 17px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        font-family: monospace;
        letter-spacing: 0.05em;
    }
    .binInput:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .binInput.invalid {
        border-color: #ef4444;
        background: #fef2f2;
    }
    .binOpBadge {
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
    .binHeroCard {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .binHeroVal {
        font-size: 38px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: 0.08em;
        line-height: 1.15;
        margin: 6px 0 8px;
        color: #38bdf8;
        word-break: break-all;
    }

    /* Conversions Grid */
    .binStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .binStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .binStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }
    .binStatVal {
        font-size: 20px;
        font-weight: 900;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Steps Box */
    .binStepsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .binStepItem {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.7;
        margin-bottom: 8px;
    }

    /* Guide Box */
    .binGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .binGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="binCalcWrap">
    <div class="binCalcHeader">
        <div class="binCalcBadge"><i class="fas fa-microchip"></i> Base-2 Arithmetic & Bitwise Logic Engine</div>
        <h1 class="binCalcTitle">Binary Calculator</h1>
        <p class="binCalcSub">Perform binary addition, subtraction, multiplication, division, and bitwise operations (AND, OR, XOR, NOT) with instant decimal and hexadecimal representations.</p>
    </div>

    <div class="binCalcCard">
        <!-- Operations Tab -->
        <div class="binModeRow">
            <button type="button" class="binModeBtn active" data-op="add"><i class="fas fa-plus"></i> Add (+)</button>
            <button type="button" class="binModeBtn" data-op="sub"><i class="fas fa-minus"></i> Subtract (-)</button>
            <button type="button" class="binModeBtn" data-op="mul"><i class="fas fa-times"></i> Multiply (&times;)</button>
            <button type="button" class="binModeBtn" data-op="div"><i class="fas fa-divide"></i> Divide (&divide;)</button>
            <button type="button" class="binModeBtn" data-op="and"><i class="fas fa-circle-nodes"></i> AND (&amp;)</button>
            <button type="button" class="binModeBtn" data-op="or"><i class="fas fa-network-wired"></i> OR (|)</button>
            <button type="button" class="binModeBtn" data-op="xor"><i class="fas fa-shuffle"></i> XOR (^)</button>
            <button type="button" class="binModeBtn" data-op="not"><i class="fas fa-ban"></i> NOT (~)</button>
        </div>

        <!-- Form Grid -->
        <div class="binFormGrid">
            <div class="binField">
                <label for="binA">Binary Value A:</label>
                <input type="text" id="binA" class="binInput" value="101010" placeholder="e.g. 101010" autocomplete="off" spellcheck="false">
                <small style="color: #64748b; font-size: 11px;">Decimal: <strong id="decA">42</strong></small>
            </div>

            <div class="binOpBadge" id="opSymbol">+</div>

            <div class="binField" id="fieldBWrap">
                <label for="binB">Binary Value B:</label>
                <input type="text" id="binB" class="binInput" value="001101" placeholder="e.g. 001101" autocomplete="off" spellcheck="false">
                <small style="color: #64748b; font-size: 11px;">Decimal: <strong id="decB">13</strong></small>
            </div>
        </div>

        <!-- Hero Card -->
        <div class="binHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Binary Result (Base-2)</div>
            <div class="binHeroVal" id="resBinary">110111</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Binary addition: 101010 + 001101 = 110111 (55 in decimal)</div>
        </div>

        <!-- Multi-Base Stats Grid -->
        <div class="binStatsGrid">
            <div class="binStatBox">
                <div class="binStatLbl">Decimal (Base-10)</div>
                <div class="binStatVal" id="resDecimal" style="color: #2563eb;">55</div>
            </div>
            <div class="binStatBox">
                <div class="binStatLbl">Hexadecimal (Base-16)</div>
                <div class="binStatVal" id="resHex" style="color: #7c3aed;">0x37</div>
            </div>
            <div class="binStatBox">
                <div class="binStatLbl">Octal (Base-8)</div>
                <div class="binStatVal" id="resOctal" style="color: #059669;">67</div>
            </div>
            <div class="binStatBox">
                <div class="binStatLbl">Bit Length</div>
                <div class="binStatVal" id="resBits" style="color: #ea580c;">6 Bits</div>
            </div>
        </div>

        <!-- Step-by-step breakdown -->
        <div class="binStepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-check" style="color: #2563eb;"></i> Calculation Steps & Alignment</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="binGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #2563eb;"></i> Binary Arithmetic Rules</h4>
            <ul class="binGuideList">
                <li><strong>Binary Addition:</strong> $0+0=0$, $0+1=1$, $1+0=1$, $1+1=0$ (carry 1), $1+1+1=1$ (carry 1).</li>
                <li><strong>Binary Subtraction:</strong> $0-0=0$, $1-0=1$, $1-1=0$, $0-1=1$ (borrow 1 from next higher bit).</li>
                <li><strong>Bitwise AND (&):</strong> Output is $1$ only if both bits are $1$.</li>
                <li><strong>Bitwise OR (|):</strong> Output is $1$ if either bit is $1$.</li>
                <li><strong>Bitwise XOR (^):</strong> Output is $1$ if bits are different ($1 \oplus 0 = 1$, $1 \oplus 1 = 0$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputA = document.getElementById('binA');
    const inputB = document.getElementById('binB');
    const decA = document.getElementById('decA');
    const decB = document.getElementById('decB');
    const fieldBWrap = document.getElementById('fieldBWrap');
    const opSymbol = document.getElementById('opSymbol');
    const modeBtns = document.querySelectorAll('.binModeBtn');

    const resBinary = document.getElementById('resBinary');
    const resSummary = document.getElementById('resSummary');
    const resDecimal = document.getElementById('resDecimal');
    const resHex = document.getElementById('resHex');
    const resOctal = document.getElementById('resOctal');
    const resBits = document.getElementById('resBits');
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

    function cleanBin(str) {
        return str.replace(/[^01]/g, '');
    }

    function calculate() {
        const valA = cleanBin(inputA.value);
        const valB = cleanBin(inputB.value);

        inputA.value = valA;
        if (currentOp !== 'not') {
            inputB.value = valB;
        }

        if (valA === '') {
            decA.textContent = '0';
            resBinary.textContent = '0';
            resDecimal.textContent = '0';
            resHex.textContent = '0x0';
            resOctal.textContent = '0';
            resBits.textContent = '0 Bits';
            resSummary.textContent = 'Enter binary digits (0 or 1) to calculate.';
            return;
        }

        const numA = parseInt(valA, 2);
        decA.textContent = isNaN(numA) ? '0' : numA.toString();

        if (currentOp === 'not') {
            fieldBWrap.style.display = 'none';
            opSymbol.textContent = '~';

            // Bitwise NOT: flip bits
            let notBin = '';
            for (let i = 0; i < valA.length; i++) {
                notBin += (valA[i] === '1') ? '0' : '1';
            }
            if (notBin === '') notBin = '0';
            const notDec = parseInt(notBin, 2);

            resBinary.textContent = notBin;
            resDecimal.textContent = notDec.toString();
            resHex.textContent = '0x' + notDec.toString(16).toUpperCase();
            resOctal.textContent = notDec.toString(8);
            resBits.textContent = `${notBin.length} Bits`;
            resSummary.textContent = `Bitwise NOT (Invert bits): ~${valA} = ${notBin} (${notDec} in decimal)`;

            stepsList.innerHTML = `
                <div class="binStepItem"><strong>Step 1:</strong> Invert each bit of <code>${valA}</code> (1 becomes 0, 0 becomes 1).</div>
                <div class="binStepItem"><strong>Step 2:</strong> Inverted binary sequence: <code>${notBin}</code>.</div>
                <div class="binStepItem"><strong>Step 3:</strong> Decimal equivalent: <strong>${notDec}</strong> | Hex: <strong>0x${notDec.toString(16).toUpperCase()}</strong>.</div>
            `;
            return;
        }

        fieldBWrap.style.display = 'flex';
        opSymbol.textContent = opSymbols[currentOp] || '+';

        const numB = parseInt(valB, 2) || 0;
        decB.textContent = isNaN(numB) ? '0' : numB.toString();

        let resultNum = 0;
        let steps = [];

        if (currentOp === 'add') {
            resultNum = numA + numB;
            steps.push(`<strong>Step 1: Align binary operands:</strong> ${valA} (${numA}) + ${valB} (${numB})`);
            steps.push(`<strong>Step 2: Perform binary addition:</strong> Sum = <strong>${resultNum.toString(2)}</strong>`);
        } else if (currentOp === 'sub') {
            resultNum = numA - numB;
            if (resultNum < 0) {
                const absBin = Math.abs(resultNum).toString(2);
                resBinary.textContent = '-' + absBin;
                resDecimal.textContent = resultNum.toString();
                resHex.textContent = '-' + Math.abs(resultNum).toString(16).toUpperCase();
                resOctal.textContent = '-' + Math.abs(resultNum).toString(8);
                resBits.textContent = `${absBin.length} Bits (Negative)`;
                resSummary.textContent = `Binary subtraction: ${valA} - ${valB} = -${absBin} (${resultNum} in decimal)`;
                stepsList.innerHTML = `<div class="binStepItem"><strong>Negative Result:</strong> ${numA} - ${numB} = ${resultNum} (&minus;${absBin} in binary).</div>`;
                return;
            }
            steps.push(`<strong>Step 1: Align binary operands:</strong> ${valA} (${numA}) - ${valB} (${numB})`);
            steps.push(`<strong>Step 2: Perform binary subtraction:</strong> Difference = <strong>${resultNum.toString(2)}</strong>`);
        } else if (currentOp === 'mul') {
            resultNum = numA * numB;
            steps.push(`<strong>Step 1: Multiply operands:</strong> ${valA} (${numA}) &times; ${valB} (${numB})`);
            steps.push(`<strong>Step 2: Binary product:</strong> <strong>${resultNum.toString(2)}</strong>`);
        } else if (currentOp === 'div') {
            if (numB === 0) {
                resBinary.textContent = 'Cannot divide by 0';
                resDecimal.textContent = 'Undefined';
                resHex.textContent = 'Undefined';
                resOctal.textContent = 'Undefined';
                resBits.textContent = '0 Bits';
                resSummary.textContent = 'Division by zero is undefined.';
                stepsList.innerHTML = '<div class="binStepItem" style="color: #ef4444;"><i class="fas fa-triangle-exclamation"></i> Error: Binary denominator cannot be 0.</div>';
                return;
            }
            const quotient = Math.floor(numA / numB);
            const remainder = numA % numB;
            resultNum = quotient;
            steps.push(`<strong>Step 1: Integer division:</strong> ${valA} (${numA}) &divide; ${valB} (${numB})`);
            steps.push(`<strong>Step 2: Quotient:</strong> <strong>${quotient.toString(2)}</strong> (${quotient}), <strong>Remainder:</strong> <strong>${remainder.toString(2)}</strong> (${remainder})`);
        } else if (currentOp === 'and') {
            resultNum = numA & numB;
            steps.push(`<strong>Step 1: Bitwise AND:</strong> ${valA} & ${valB}`);
            steps.push(`<strong>Step 2: Result:</strong> <strong>${resultNum.toString(2)}</strong>`);
        } else if (currentOp === 'or') {
            resultNum = numA | numB;
            steps.push(`<strong>Step 1: Bitwise OR:</strong> ${valA} | ${valB}`);
            steps.push(`<strong>Step 2: Result:</strong> <strong>${resultNum.toString(2)}</strong>`);
        } else if (currentOp === 'xor') {
            resultNum = numA ^ numB;
            steps.push(`<strong>Step 1: Bitwise XOR:</strong> ${valA} ^ ${valB}`);
            steps.push(`<strong>Step 2: Result:</strong> <strong>${resultNum.toString(2)}</strong>`);
        }

        const resBinStr = resultNum.toString(2);
        resBinary.textContent = resBinStr;
        resDecimal.textContent = resultNum.toString();
        resHex.textContent = '0x' + resultNum.toString(16).toUpperCase();
        resOctal.textContent = resultNum.toString(8);
        resBits.textContent = `${resBinStr.length} Bits`;
        resSummary.textContent = `Binary ${currentOp.toUpperCase()}: ${valA} ${opSymbols[currentOp]} ${valB} = ${resBinStr} (${resultNum} in decimal)`;

        steps.push(`<strong>Step 3: Conversion summary:</strong> Decimal: <strong>${resultNum}</strong> | Hex: <strong>0x${resultNum.toString(16).toUpperCase()}</strong> | Octal: <strong>${resultNum.toString(8)}</strong>`);
        stepsList.innerHTML = steps.map(s => `<div class="binStepItem"><i class="fas fa-angle-right" style="color: #2563eb; margin-right: 6px;"></i>${s}</div>`).join('');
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
