@extends('layouts.app', ['title' => 'Basic Calculator - Free Online Arithmetic & Math Calculator', 'platforms' => $platforms])

@section('content')
<style>
    .calcWrap {
        max-width: 900px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .calcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .calcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .calcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .calcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 620px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .calcMainGrid {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 24px;
    }
    @media (max-width: 768px) {
        .calcMainGrid { grid-template-columns: 1fr; }
    }

    /* Calculator Shell */
    .calcBody {
        background: #0f172a;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.2);
    }
    .calcDisplay {
        background: #1e293b;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 20px;
        text-align: right;
    }
    .calcExpr {
        font-size: 13px;
        color: #94a3b8;
        min-height: 20px;
        font-family: monospace;
        word-break: break-all;
    }
    .calcVal {
        font-size: 38px;
        font-weight: 900;
        color: #ffffff;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        overflow-x: auto;
    }

    /* Keypad */
    .keypadGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }
    .calcKey {
        height: 52px;
        border-radius: 12px;
        border: none;
        font-size: 18px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.1s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .calcKey:active {
        transform: scale(0.95);
    }
    .keyNum {
        background: #334155;
        color: #ffffff;
    }
    .keyNum:hover { background: #475569; }
    .keyOp {
        background: #6366f1;
        color: #ffffff;
    }
    .keyOp:hover { background: #4f46e5; }
    .keyFunc {
        background: #1e293b;
        color: #94a3b8;
        font-size: 14px;
    }
    .keyFunc:hover { background: #334155; color: #ffffff; }
    .keyEqual {
        background: #10b981;
        color: #ffffff;
        grid-column: span 2;
    }
    .keyEqual:hover { background: #059669; }

    /* Side Panel */
    .calcSideCard {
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
        max-height: 280px;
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

<div class="calcWrap">
    <div class="calcHeader">
        <div class="calcBadge"><i class="fas fa-calculator"></i> Fast & Precise Math Tool</div>
        <h1 class="calcTitle">Basic Calculator</h1>
        <p class="calcSub">Perform instant arithmetic operations, percentages, calculations with keyboard support and running history tape.</p>
    </div>

    <div class="calcMainGrid">
        <!-- Keypad Calculator -->
        <div class="calcBody">
            <div class="calcDisplay">
                <div class="calcExpr" id="calcExpr"></div>
                <div class="calcVal" id="calcVal">0</div>
            </div>

            <div class="keypadGrid">
                <!-- Row 1: Memory & Clear -->
                <button type="button" class="calcKey keyFunc" onclick="clearAll()">C</button>
                <button type="button" class="calcKey keyFunc" onclick="backspace()"><i class="fas fa-delete-left"></i></button>
                <button type="button" class="calcKey keyFunc" onclick="inputOp('%')">%</button>
                <button type="button" class="calcKey keyOp" onclick="inputOp('/')">&divide;</button>

                <!-- Row 2 -->
                <button type="button" class="calcKey keyNum" onclick="inputDigit('7')">7</button>
                <button type="button" class="calcKey keyNum" onclick="inputDigit('8')">8</button>
                <button type="button" class="calcKey keyNum" onclick="inputDigit('9')">9</button>
                <button type="button" class="calcKey keyOp" onclick="inputOp('*')">&times;</button>

                <!-- Row 3 -->
                <button type="button" class="calcKey keyNum" onclick="inputDigit('4')">4</button>
                <button type="button" class="calcKey keyNum" onclick="inputDigit('5')">5</button>
                <button type="button" class="calcKey keyNum" onclick="inputDigit('6')">6</button>
                <button type="button" class="calcKey keyOp" onclick="inputOp('-')">&minus;</button>

                <!-- Row 4 -->
                <button type="button" class="calcKey keyNum" onclick="inputDigit('1')">1</button>
                <button type="button" class="calcKey keyNum" onclick="inputDigit('2')">2</button>
                <button type="button" class="calcKey keyNum" onclick="inputDigit('3')">3</button>
                <button type="button" class="calcKey keyOp" onclick="inputOp('+')">+</button>

                <!-- Row 5 -->
                <button type="button" class="calcKey keyFunc" onclick="toggleSign()">&plusmn;</button>
                <button type="button" class="calcKey keyNum" onclick="inputDigit('0')">0</button>
                <button type="button" class="calcKey keyNum" onclick="inputDot()">.</button>
                <button type="button" class="calcKey keyEqual" onclick="calculateResult()" style="grid-column: span 1;">=</button>
            </div>
        </div>

        <!-- History Tape & Quick Shortcuts -->
        <div class="calcSideCard">
            <div class="historyHeader">
                <span class="historyTitle"><i class="fas fa-history" style="color: #6366f1;"></i> Calculation History</span>
                <button type="button" class="clearHistBtn" onclick="clearHistory()"><i class="fas fa-trash-can"></i> Clear</button>
            </div>

            <div class="historyList" id="historyList">
                <div style="text-align: center; color: #94a3b8; font-size: 13px; padding: 24px 0;" id="emptyHistMsg">No previous calculations</div>
            </div>

            <div class="quickGuide">
                <div style="font-weight: 800; color: #0f172a; margin-bottom: 4px;"><i class="fas fa-keyboard"></i> Keyboard Shortcuts</div>
                <div>Numbers <code>0-9</code>, Operators <code>+ - * / %</code>, <code>Enter</code> or <code>=</code> to compute, <code>Backspace</code> or <code>Esc</code> to clear.</div>
            </div>
        </div>
    </div>
</div>

<script>
let currentInput = '0';
let previousInput = '';
let currentOperation = null;
let shouldResetDisplay = false;
let historyRecords = [];

const calcVal = document.getElementById('calcVal');
const calcExpr = document.getElementById('calcExpr');
const historyList = document.getElementById('historyList');
const emptyHistMsg = document.getElementById('emptyHistMsg');

function updateDisplay() {
    calcVal.textContent = currentInput;
    if (currentOperation && previousInput !== '') {
        const opSymbol = currentOperation === '*' ? '\u00D7' : (currentOperation === '/' ? '\u00F7' : currentOperation);
        calcExpr.textContent = `${previousInput} ${opSymbol}`;
    } else {
        calcExpr.textContent = '';
    }
}

function inputDigit(digit) {
    if (currentInput === '0' || shouldResetDisplay) {
        currentInput = digit;
        shouldResetDisplay = false;
    } else {
        if (currentInput.length < 16) {
            currentInput += digit;
        }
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
        if (currentInput.startsWith('-')) {
            currentInput = currentInput.slice(1);
        } else {
            currentInput = '-' + currentInput;
        }
        updateDisplay();
    }
}

function inputOp(op) {
    if (currentOperation !== null && !shouldResetDisplay) {
        calculateResult();
    }
    previousInput = currentInput;
    currentOperation = op;
    shouldResetDisplay = true;
    updateDisplay();
}

function calculateResult() {
    if (!currentOperation || previousInput === '') return;

    const prev = parseFloat(previousInput);
    const curr = parseFloat(currentInput);
    let result = 0;

    switch (currentOperation) {
        case '+': result = prev + curr; break;
        case '-': result = prev - curr; break;
        case '*': result = prev * curr; break;
        case '/': result = curr === 0 ? 'Error' : prev / curr; break;
        case '%': result = (prev * curr) / 100; break;
        default: return;
    }

    if (result !== 'Error') {
        result = parseFloat(result.toFixed(10)).toString();
    }

    const opSymbol = currentOperation === '*' ? '\u00D7' : (currentOperation === '/' ? '\u00F7' : currentOperation);
    addHistory(`${previousInput} ${opSymbol} ${currentInput}`, result);

    currentInput = result.toString();
    previousInput = '';
    currentOperation = null;
    shouldResetDisplay = true;
    updateDisplay();
}

function clearAll() {
    currentInput = '0';
    previousInput = '';
    currentOperation = null;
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
    else if (e.key === '+' || e.key === '-' || e.key === '*' || e.key === '/' || e.key === '%') inputOp(e.key);
    else if (e.key === 'Enter' || e.key === '=') { e.preventDefault(); calculateResult(); }
    else if (e.key === 'Backspace') backspace();
    else if (e.key === 'Escape') clearAll();
});
</script>
@endsection

