@extends('layouts.app', ['title' => 'Fraction Calculator - Add, Subtract, Multiply & Divide Fractions', 'platforms' => $platforms])

@section('content')
<style>
    .fracCalcWrap {
        max-width: 920px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .fracCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .fracCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(194, 65, 12, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .fracCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .fracCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .fracCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Fraction Input Layout */
    .fracEquationRow {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 16px;
        padding: 24px 10px;
        background: #f8fafc;
        border-radius: 16px;
        margin-bottom: 24px;
    }
    .fracBlock {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .wholeInput {
        width: 60px;
        height: 50px;
        text-align: center;
        font-size: 20px;
        font-weight: 800;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
    }
    .fracStack {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }
    .numDenInput {
        width: 65px;
        height: 38px;
        text-align: center;
        font-size: 18px;
        font-weight: 800;
        border: 2px solid #cbd5e1;
        border-radius: 8px;
        background: #ffffff;
    }
    .numDenInput:focus, .wholeInput:focus {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }
    .fracDivider {
        width: 100%;
        height: 3px;
        background: #0f172a;
        border-radius: 2px;
    }
    .opSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 20px;
        font-weight: 900;
        background: #ffffff;
        color: #ea580c;
        cursor: pointer;
    }

    /* Result Banner */
    .fracResultBox {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }
    .resFracDisplay {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .resWhole {
        font-size: 38px;
        font-weight: 900;
        color: #ea580c;
        font-family: monospace;
    }
    .resStack {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2px;
    }
    .resNumDen {
        font-size: 22px;
        font-weight: 900;
        color: #ffffff;
        font-family: monospace;
    }
    .resDivider {
        width: 100%;
        height: 2px;
        background: #38bdf8;
    }

    /* Step by Step Breakdown */
    .stepsCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .stepItem {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.7;
        margin-bottom: 8px;
    }

    .fracGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .fracGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="fracCalcWrap">
    <div class="fracCalcHeader">
        <div class="fracCalcBadge"><i class="fas fa-divide"></i> Mixed & Proper Fraction Math Engine</div>
        <h1 class="fracCalcTitle">Fraction Calculator</h1>
        <p class="fracCalcSub">Perform addition, subtraction, multiplication, and division on fractions, mixed numbers, and whole integers with step-by-step solutions.</p>
    </div>

    <div class="fracCalcCard">
        <!-- Interactive Equation Input -->
        <div class="fracEquationRow">
            <!-- Fraction 1 -->
            <div class="fracBlock">
                <input type="number" id="w1" class="wholeInput" placeholder="0" title="Whole Number">
                <div class="fracStack">
                    <input type="number" id="n1" class="numDenInput" value="3" placeholder="Num">
                    <div class="fracDivider"></div>
                    <input type="number" id="d1" class="numDenInput" value="4" placeholder="Den" min="1">
                </div>
            </div>

            <!-- Operator -->
            <div>
                <select id="fracOp" class="opSelect">
                    <option value="add" selected>&plus;</option>
                    <option value="sub">&minus;</option>
                    <option value="mul">&times;</option>
                    <option value="div">&divide;</option>
                </select>
            </div>

            <!-- Fraction 2 -->
            <div class="fracBlock">
                <input type="number" id="w2" class="wholeInput" placeholder="0" title="Whole Number">
                <div class="fracStack">
                    <input type="number" id="n2" class="numDenInput" value="2" placeholder="Num">
                    <div class="fracDivider"></div>
                    <input type="number" id="d2" class="numDenInput" value="5" placeholder="Den" min="1">
                </div>
            </div>
        </div>

        <!-- Result Box -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_834aa92a" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Fraction
            </button>
            <button type="button" id="btnResetTool_834aa92a" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="fracResultBox">
            <div>
                <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 6px;">Exact Simplified Result</div>
                <div class="resFracDisplay">
                    <span class="resWhole" id="resWhole">1</span>
                    <div class="resStack" id="resFracStack">
                        <span class="resNumDen" id="resNum">3</span>
                        <div class="resDivider"></div>
                        <span class="resNumDen" id="resDen">20</span>
                    </div>
                </div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 12px; color: #94a3b8; margin-bottom: 2px;">Decimal Value</div>
                <div style="font-size: 24px; font-weight: 900; color: #38bdf8; font-family: monospace;" id="resDecimal">1.15</div>
                <div style="font-size: 12px; color: #10b981; font-weight: 700; margin-top: 2px;" id="resPct">115%</div>
            </div>
        </div>

        <!-- Step by Step Solutions -->
        <div class="stepsCard">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-check" style="color: #ea580c;"></i> Step-by-Step Solution Breakdown</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="fracGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> How to Calculate Fractions</h4>
            <ul class="fracGuideList">
                <li><strong>Addition/Subtraction:</strong> Convert mixed numbers to improper fractions, find the Least Common Denominator ($\text{LCD}$), add or subtract numerators, and simplify via $\text{GCD}$.</li>
                <li><strong>Multiplication:</strong> Multiply numerators together and denominators together: $\frac{a}{b} \times \frac{c}{d} = \frac{a \cdot c}{b \cdot d}$.</li>
                <li><strong>Division:</strong> Multiply by the reciprocal of the second fraction: $\frac{a}{b} \div \frac{c}{d} = \frac{a \cdot d}{b \cdot c}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const w1 = document.getElementById('w1');
    const n1 = document.getElementById('n1');
    const d1 = document.getElementById('d1');

    const w2 = document.getElementById('w2');
    const n2 = document.getElementById('n2');
    const d2 = document.getElementById('d2');

    const fracOp = document.getElementById('fracOp');

    const resWhole = document.getElementById('resWhole');
    const resNum = document.getElementById('resNum');
    const resDen = document.getElementById('resDen');
    const resFracStack = document.getElementById('resFracStack');
    const resDecimal = document.getElementById('resDecimal');
    const resPct = document.getElementById('resPct');
    const stepsList = document.getElementById('stepsList');

    function gcd(a, b) {
        a = Math.abs(a);
        b = Math.abs(b);
        while (b) {
            const t = b;
            b = a % b;
            a = t;
        }
        return a;
    }

    function calculate() {
        const whole1 = parseInt(w1.value) || 0;
        let num1 = parseInt(n1.value) || 0;
        const den1 = parseInt(d1.value) || 1;

        const whole2 = parseInt(w2.value) || 0;
        let num2 = parseInt(n2.value) || 0;
        const den2 = parseInt(d2.value) || 1;

        if (den1 === 0 || den2 === 0) {
            resWhole.textContent = 'Error: Denominator cannot be 0';
            resFracStack.style.display = 'none';
            return;
        }

        // Convert mixed to improper
        const impNum1 = (Math.abs(whole1) * den1 + num1) * (whole1 < 0 ? -1 : 1);
        const impNum2 = (Math.abs(whole2) * den2 + num2) * (whole2 < 0 ? -1 : 1);

        const op = fracOp.value;
        let resImpNum = 0;
        let resImpDen = 1;
        const steps = [];

        steps.push(`<strong>Step 1: Convert to improper fractions:</strong> Fraction 1 = <code>${impNum1}/${den1}</code>, Fraction 2 = <code>${impNum2}/${den2}</code>`);

        if (op === 'add') {
            resImpNum = (impNum1 * den2) + (impNum2 * den1);
            resImpDen = den1 * den2;
            steps.push(`<strong>Step 2: Find common denominator (${resImpDen}):</strong> (${impNum1} &times; ${den2}) + (${impNum2} &times; ${den1}) = <code>${resImpNum}/${resImpDen}</code>`);
        } else if (op === 'sub') {
            resImpNum = (impNum1 * den2) - (impNum2 * den1);
            resImpDen = den1 * den2;
            steps.push(`<strong>Step 2: Subtract numerators with common denominator (${resImpDen}):</strong> (${impNum1} &times; ${den2}) - (${impNum2} &times; ${den1}) = <code>${resImpNum}/${resImpDen}</code>`);
        } else if (op === 'mul') {
            resImpNum = impNum1 * impNum2;
            resImpDen = den1 * den2;
            steps.push(`<strong>Step 2: Multiply straight across:</strong> (${impNum1} &times; ${impNum2}) / (${den1} &times; ${den2}) = <code>${resImpNum}/${resImpDen}</code>`);
        } else if (op === 'div') {
            if (impNum2 === 0) {
                resWhole.textContent = 'Cannot divide by 0';
                resFracStack.style.display = 'none';
                return;
            }
            resImpNum = impNum1 * den2;
            resImpDen = den1 * impNum2;
            if (resImpDen < 0) {
                resImpNum = -resImpNum;
                resImpDen = -resImpDen;
            }
            steps.push(`<strong>Step 2: Multiply by reciprocal:</strong> (${impNum1}/${den1}) &times; (${den2}/${impNum2}) = <code>${resImpNum}/${resImpDen}</code>`);
        }

        // Simplify by GCD
        const common = gcd(resImpNum, resImpDen);
        const simpNum = resImpNum / common;
        const simpDen = resImpDen / common;

        steps.push(`<strong>Step 3: Simplify fraction by Greatest Common Divisor (${common}):</strong> <code>${simpNum}/${simpDen}</code>`);

        // Convert to mixed
        const finalWhole = Math.trunc(simpNum / simpDen);
        const finalNum = Math.abs(simpNum % simpDen);

        if (finalNum === 0) {
            resWhole.textContent = finalWhole;
            resWhole.style.display = 'inline';
            resFracStack.style.display = 'none';
        } else if (finalWhole === 0) {
            resWhole.style.display = 'none';
            resFracStack.style.display = 'flex';
            resNum.textContent = simpNum;
            resDen.textContent = simpDen;
        } else {
            resWhole.textContent = finalWhole;
            resWhole.style.display = 'inline';
            resFracStack.style.display = 'flex';
            resNum.textContent = finalNum;
            resDen.textContent = simpDen;
        }

        const dec = simpNum / simpDen;
        resDecimal.textContent = dec.toFixed(4);
        resPct.textContent = `${(dec * 100).toFixed(2)}%`;

        stepsList.innerHTML = steps.map(s => `<div class="stepItem"><i class="fas fa-angle-right" style="color: #ea580c; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    [w1, n1, d1, w2, n2, d2].forEach(el => el.addEventListener('input', calculate));
    fracOp.addEventListener('change', calculate);

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_834aa92a');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_834aa92a');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection
