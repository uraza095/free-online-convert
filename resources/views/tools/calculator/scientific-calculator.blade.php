@extends('layouts.app', ['title' => 'Scientific Calculator - Free Online Advanced Math & Trig Calculator', 'platforms' => $platforms])

@section('content')
<style>
    .sciCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .sciCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .sciCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .sciCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .sciCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .sciMainGrid {
        display: grid;
        grid-template-columns: 560px 1fr;
        gap: 24px;
    }
    @media (max-width: 992px) {
        .sciMainGrid { grid-template-columns: 1fr; }
    }

    /* Calculator Casing */
    .sciBody {
        background: #0f172a;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
    }
    .sciDisplay {
        background: #1e293b;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 18px;
        text-align: right;
    }
    .sciModeRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 4px;
    }
    .degRadBadge {
        background: #334155;
        color: #38bdf8;
        font-size: 11px;
        font-weight: 800;
        padding: 2px 8px;
        border-radius: 4px;
        cursor: pointer;
    }
    .sciExpr {
        font-size: 13px;
        color: #94a3b8;
        min-height: 20px;
        font-family: monospace;
        word-break: break-all;
    }
    .sciVal {
        font-size: 34px;
        font-weight: 900;
        color: #ffffff;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        overflow-x: auto;
    }

    /* Keypad Grid (6 columns) */
    .sciKeypadGrid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 8px;
    }
    .sciKey {
        height: 46px;
        border-radius: 10px;
        border: none;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.1s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sciKey:active {
        transform: scale(0.95);
    }
    .sKeyNum {
        background: #334155;
        color: #ffffff;
        font-size: 17px;
    }
    .sKeyNum:hover { background: #475569; }
    .sKeyOp {
        background: #0284c7;
        color: #ffffff;
        font-size: 16px;
    }
    .sKeyOp:hover { background: #0369a1; }
    .sKeyFn {
        background: #1e293b;
        color: #94a3b8;
        font-size: 12.5px;
    }
    .sKeyFn:hover { background: #334155; color: #38bdf8; }
    .sKeyConst {
        background: #1e293b;
        color: #f59e0b;
        font-size: 13px;
    }
    .sKeyConst:hover { background: #334155; color: #fbbf24; }
    .sKeyEqual {
        background: #10b981;
        color: #ffffff;
        font-size: 18px;
        font-weight: 900;
        grid-column: span 2;
    }
    .sKeyEqual:hover { background: #059669; }

    /* Side Panel */
    .sciSideCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
    }
    .historyHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }
    .historyTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }
    .clearHistBtn {
        background: none;
        border: none;
        color: #ef4444;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }
    .historyList {
        flex: 1;
        max-height: 380px;
        overflow-y: auto;
    }
    .histItem {
        padding: 10px 12px;
        background: #f8fafc;
        border-radius: 8px;
        margin-bottom: 8px;
        cursor: pointer;
        transition: background 0.15s;
    }
    .histItem:hover {
        background: #f1f5f9;
    }
    .histExpr {
        font-size: 11.5px;
        color: #64748b;
        font-family: monospace;
    }
    .histRes {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .quickGuide {
        margin-top: 20px;
        background: #f8fafc;
        border-radius: 12px;
        padding: 14px;
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.5;
    }
</style>

<div class="sciCalcWrap">
    <div class="sciCalcHeader">
        <div class="sciCalcBadge"><i class="fas fa-square-root-variable"></i> Advanced Mathematical & Trig Engine</div>
        <h1 class="sciCalcTitle">Scientific Calculator</h1>
        <p class="sciCalcSub">Calculate trigonometric, exponential, logarithmic, hyperbolic, power roots, factorials, and complex parentheses equations in degrees or radians.</p>
    </div>

    <div class="sciMainGrid">
        <!-- Main Scientific Keypad -->
        <div class="sciBody">
            <div class="sciDisplay">
                <div class="sciModeRow">
                    <button type="button" class="degRadBadge" id="degRadToggle" onclick="toggleAngleMode()">DEG</button>
                    <div class="sciExpr" id="sciExpr"></div>
                </div>
                <div class="sciVal" id="sciVal">0</div>
            </div>

            <div class="sciKeypadGrid">
                <!-- Row 1 -->
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('sin')">sin</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('cos')">cos</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('tan')">tan</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('deg')">deg/rad</button>
                <button type="button" class="sciKey sKeyFn" onclick="clearAll()" style="color: #ef4444;">C</button>
                <button type="button" class="sciKey sKeyFn" onclick="backspace()"><i class="fas fa-delete-left"></i></button>

                <!-- Row 2 -->
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('asin')">sin⁻¹</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('acos')">cos⁻¹</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('atan')">tan⁻¹</button>
                <button type="button" class="sciKey sKeyFn" onclick="insertParen('(')">(</button>
                <button type="button" class="sciKey sKeyFn" onclick="insertParen(')')">)</button>
                <button type="button" class="sciKey sKeyOp" onclick="inputOp('/')">&divide;</button>

                <!-- Row 3 -->
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('ln')">ln</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('log')">log₁₀</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('sqrt')">&radic;x</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('7')">7</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('8')">8</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('9')">9</button>

                <!-- Row 4 -->
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('sq')">x²</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('cube')">x³</button>
                <button type="button" class="sciKey sKeyFn" onclick="inputOp('^')">xʸ</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('4')">4</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('5')">5</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('6')">6</button>

                <!-- Row 5 -->
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('fact')">x!</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('recip')">1/x</button>
                <button type="button" class="sciKey sKeyFn" onclick="inputOp('*')">&times;</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('1')">1</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('2')">2</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('3')">3</button>

                <!-- Row 6 -->
                <button type="button" class="sciKey sKeyConst" onclick="insertConstant('pi')">&pi;</button>
                <button type="button" class="sciKey sKeyConst" onclick="insertConstant('e')">e</button>
                <button type="button" class="sciKey sKeyOp" onclick="inputOp('-')">&minus;</button>
                <button type="button" class="sciKey sKeyFn" onclick="toggleSign()">&plusmn;</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDigit('0')">0</button>
                <button type="button" class="sciKey sKeyNum" onclick="inputDot()">.</button>

                <!-- Row 7 -->
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('exp')">exp</button>
                <button type="button" class="sciKey sKeyFn" onclick="applyDirectFn('abs')">|x|</button>
                <button type="button" class="sciKey sKeyOp" onclick="inputOp('+')">+</button>
                <button type="button" class="sciKey sKeyEqual" onclick="calculateResult()" style="grid-column: span 3;">=</button>
            </div>
        </div>

        <!-- History Tape -->
        <div class="sciSideCard">
            <div class="historyHeader">
                <span class="historyTitle"><i class="fas fa-clock-rotate-left" style="color: #0284c7;"></i> Scientific History</span>
                <button type="button" class="clearHistBtn" onclick="clearHistory()"><i class="fas fa-trash-can"></i> Clear</button>
            </div>

            <div class="historyList" id="historyList">
                <div style="text-align: center; color: #94a3b8; font-size: 13px; padding: 24px 0;" id="emptyHistMsg">No previous calculations</div>
            </div>

            <div class="quickGuide">
                <div style="font-weight: 800; color: #0f172a; margin-bottom: 4px;"><i class="fas fa-circle-info"></i> Angle Mode Notice</div>
                <div>Trigonometric functions dynamically compute according to active <strong>DEG</strong> (degrees) or <strong>RAD</strong> (radians) mode.</div>
            </div>
        </div>
    </div>
</div>

<script>
let currentInput = '0';
let expressionString = '';
let isRad = false;
let shouldResetDisplay = false;
let historyRecords = [];

const sciVal = document.getElementById('sciVal');
const sciExpr = document.getElementById('sciExpr');
const degRadToggle = document.getElementById('degRadToggle');
const historyList = document.getElementById('historyList');
const emptyHistMsg = document.getElementById('emptyHistMsg');

function updateDisplay() {
    sciVal.textContent = currentInput;
    sciExpr.textContent = expressionString;
}

function toggleAngleMode() {
    isRad = !isRad;
    degRadToggle.textContent = isRad ? 'RAD' : 'DEG';
}

function inputDigit(digit) {
    if (currentInput === '0' || shouldResetDisplay) {
        currentInput = digit;
        shouldResetDisplay = false;
    } else {
        if (currentInput.length < 20) currentInput += digit;
    }
    updateDisplay();
}

function inputDot() {
    if (shouldResetDisplay) {
        currentInput = '0.';
        shouldResetDisplay = false;
        updateDisplay();
        return;
    }
    if (!currentInput.includes('.')) {
        currentInput += '.';
        updateDisplay();
    }
}

function toggleSign() {
    if (currentInput !== '0') {
        currentInput = currentInput.startsWith('-') ? currentInput.slice(1) : '-' + currentInput;
        updateDisplay();
    }
}

function insertConstant(constName) {
    if (constName === 'pi') currentInput = Math.PI.toString();
    else if (constName === 'e') currentInput = Math.E.toString();
    shouldResetDisplay = true;
    updateDisplay();
}

function insertParen(p) {
    if (p === '(') {
        expressionString += ' ( ';
    } else {
        expressionString += ` ${currentInput} ) `;
        shouldResetDisplay = true;
    }
    updateDisplay();
}

function inputOp(op) {
    expressionString += ` ${currentInput} ${op} `;
    shouldResetDisplay = true;
    updateDisplay();
}

function factorial(n) {
    if (n < 0) return NaN;
    if (n === 0 || n === 1) return 1;
    let r = 1;
    for (let i = 2; i <= Math.min(n, 170); i++) r *= i;
    return r;
}

function applyDirectFn(fn) {
    let x = parseFloat(currentInput);
    let res = NaN;

    switch (fn) {
        case 'sin': res = Math.sin(isRad ? x : (x * Math.PI / 180)); break;
        case 'cos': res = Math.cos(isRad ? x : (x * Math.PI / 180)); break;
        case 'tan': res = Math.tan(isRad ? x : (x * Math.PI / 180)); break;
        case 'asin': res = isRad ? Math.asin(x) : (Math.asin(x) * 180 / Math.PI); break;
        case 'acos': res = isRad ? Math.acos(x) : (Math.acos(x) * 180 / Math.PI); break;
        case 'atan': res = isRad ? Math.atan(x) : (Math.atan(x) * 180 / Math.PI); break;
        case 'ln': res = Math.log(x); break;
        case 'log': res = Math.log10(x); break;
        case 'sqrt': res = Math.sqrt(x); break;
        case 'sq': res = Math.pow(x, 2); break;
        case 'cube': res = Math.pow(x, 3); break;
        case 'fact': res = factorial(Math.floor(x)); break;
        case 'recip': res = x === 0 ? NaN : 1 / x; break;
        case 'exp': res = Math.exp(x); break;
        case 'abs': res = Math.abs(x); break;
        case 'deg': toggleAngleMode(); return;
    }

    if (!isNaN(res)) {
        res = parseFloat(res.toFixed(10)).toString();
        addHistory(`${fn}(${currentInput})`, res);
        currentInput = res;
        shouldResetDisplay = true;
        updateDisplay();
    } else {
        currentInput = 'Error';
        shouldResetDisplay = true;
        updateDisplay();
    }
}

function calculateResult() {
    const fullExpr = `${expressionString} ${currentInput}`.trim();
    if (!fullExpr) return;

    try {
        // Safe evaluation with power operator replaced
        let sanitized = fullExpr.replace(/\^/g, '**');
        const res = Function(`'use strict'; return (${sanitized})`)();

        if (isFinite(res)) {
            const formatted = parseFloat(res.toFixed(10)).toString();
            addHistory(fullExpr, formatted);
            currentInput = formatted;
            expressionString = '';
            shouldResetDisplay = true;
            updateDisplay();
        } else {
            currentInput = 'Error';
            shouldResetDisplay = true;
            updateDisplay();
        }
    } catch (e) {
        currentInput = 'Error';
        shouldResetDisplay = true;
        updateDisplay();
    }
}

function clearAll() {
    currentInput = '0';
    expressionString = '';
    shouldResetDisplay = false;
    updateDisplay();
}

function backspace() {
    if (shouldResetDisplay) return;
    if (currentInput.length > 1) {
        currentInput = currentInput.slice(0, -1);
    } else {
        currentInput = '0';
    }
    updateDisplay();
}

function addHistory(expr, res) {
    historyRecords.unshift({ expr, res });
    renderHistory();
}

function renderHistory() {
    if (historyRecords.length === 0) {
        emptyHistMsg.style.display = 'block';
        return;
    }
    emptyHistMsg.style.display = 'none';
    historyList.innerHTML = '';
    historyRecords.slice(0, 20).forEach(item => {
        const div = document.createElement('div');
        div.className = 'histItem';
        div.innerHTML = `
            <div class="histExpr">${item.expr} =</div>
            <div class="histRes">${item.res}</div>
        `;
        div.onclick = () => {
            currentInput = item.res;
            shouldResetDisplay = true;
            updateDisplay();
        };
        historyList.appendChild(div);
    });
}

function clearHistory() {
    historyRecords = [];
    historyList.innerHTML = '';
    emptyHistMsg.style.display = 'block';
}

// Keyboard Listeners
document.addEventListener('keydown', (e) => {
    if (e.key >= '0' && e.key <= '9') inputDigit(e.key);
    else if (e.key === '.') inputDot();
    else if (['+', '-', '*', '/', '^', '(', ')'].includes(e.key)) inputOp(e.key);
    else if (e.key === 'Enter' || e.key === '=') { e.preventDefault(); calculateResult(); }
    else if (e.key === 'Backspace') backspace();
    else if (e.key === 'Escape') clearAll();
});
</script>
@endsection
