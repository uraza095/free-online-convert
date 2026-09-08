@extends('layouts.app', ['title' => 'Scientific Notation Calculator - Arithmetic & Engineering Converter', 'platforms' => $platforms])

@section('content')
<style>
    .sciCalcWrap {
        max-width: 960px;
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
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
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
    .sciCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .sciTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .sciTabBtn {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .sciTabBtn.active {
        background: #e0e7ff;
        color: #4f46e5;
    }

    /* Form Grids */
    .sciFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        align-items: center;
    }
    .sciField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .sciField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .sciInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .sciInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    /* Hero Banner */
    .sciHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSciBig {
        font-size: 38px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
        word-break: break-all;
    }

    /* Metrics Grid */
    .sciStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .sciStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .sciStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .sciStatVal {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Step-by-Step Box */
    .sciStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .sciStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .sciStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #4f46e5;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .sciStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .sciGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .sciGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="sciCalcWrap">
    <div class="sciCalcHeader">
        <div class="sciCalcBadge"><i class="fas fa-atom"></i> Scientific, Engineering &amp; Power of 10 Engine</div>
        <h1 class="sciCalcTitle">Scientific Notation Calculator</h1>
        <p class="sciCalcSub">Perform arithmetic (+, -, &times;, &divide;) on scientific notation numbers and convert between standard decimal, scientific ($a \times 10^b$), and engineering formats.</p>
    </div>

    <div class="sciCalcCard">
        <!-- Tabs -->
        <div class="sciTabs">
            <button type="button" class="sciTabBtn active" id="tabSciOp"><i class="fas fa-calculator"></i> Scientific Arithmetic (+, -, &times;, &divide;)</button>
            <button type="button" class="sciTabBtn" id="tabSciConv"><i class="fas fa-arrows-rotate"></i> Notation &amp; Decimal Converter</button>
        </div>

        <!-- Mode 1: Arithmetic Operation Inputs -->
        <div class="sciFormGrid" id="gridSciOp">
            <!-- Number 1 -->
            <div class="sciField">
                <label>Number 1 (a &times; 10^b):</label>
                <div style="display: flex; gap: 6px; align-items: center;">
                    <input type="number" id="scA1" class="sciInput" value="3.5" step="any" style="flex: 1;">
                    <span style="font-weight: 800; color: #475569;">&times; 10^</span>
                    <input type="number" id="scB1" class="sciInput" value="4" step="1" style="width: 75px;">
                </div>
            </div>

            <!-- Operator -->
            <div class="sciField" style="max-width: 100px;">
                <label for="scOp">Operation:</label>
                <select id="scOp" class="sciInput">
                    <option value="*">&times; (Multiply)</option>
                    <option value="/">/ (Divide)</option>
                    <option value="+">+ (Add)</option>
                    <option value="-">- (Subtract)</option>
                </select>
            </div>

            <!-- Number 2 -->
            <div class="sciField">
                <label>Number 2 (c &times; 10^d):</label>
                <div style="display: flex; gap: 6px; align-items: center;">
                    <input type="number" id="scA2" class="sciInput" value="2.0" step="any" style="flex: 1;">
                    <span style="font-weight: 800; color: #475569;">&times; 10^</span>
                    <input type="number" id="scB2" class="sciInput" value="3" step="1" style="width: 75px;">
                </div>
            </div>
        </div>

        <!-- Mode 2: Decimal Converter Input -->
        <div class="sciFormGrid" id="gridSciConv" style="display: none;">
            <div class="sciField" style="grid-column: 1 / -1;">
                <label for="scRawNum">Standard Decimal or Number:</label>
                <input type="text" id="scRawNum" class="sciInput" value="35000000">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="sciHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroSciLbl">Calculated Scientific Result</div>
            <div class="resSciBig" id="resSciBig">7.0 &times; 10⁷</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSciSummary">Standard Decimal: 70,000,000 &bull; E-Notation: 7.0e+7</div>
        </div>

        <!-- Metrics Grid -->
        <div class="sciStatsGrid">
            <div class="sciStatBox">
                <div class="sciStatLbl">Scientific Notation</div>
                <div class="sciStatVal" id="stSci" style="color: #4f46e5;">7.0 &times; 10⁷</div>
            </div>
            <div class="sciStatBox">
                <div class="sciStatLbl">Engineering Notation (Multiple of 3)</div>
                <div class="sciStatVal" id="stEng" style="color: #0284c7;">70.0 &times; 10⁶</div>
            </div>
            <div class="sciStatBox">
                <div class="sciStatLbl">E-Notation</div>
                <div class="sciStatVal" id="stENot" style="color: #059669;">7e+7</div>
            </div>
            <div class="sciStatBox">
                <div class="sciStatLbl">Metric Prefix Approximation</div>
                <div class="sciStatVal" id="stMetric" style="color: #ea580c;">70 Mega (M)</div>
            </div>
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #4f46e5;"></i> Step-by-Step Arithmetic Derivation:</div>
        <div class="sciStepBox" id="sciStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="sciGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Rules for Scientific Notation Operations</h4>
            <ul class="sciGuideList">
                <li><strong>Multiplication:</strong> $(a \times 10^b) \times (c \times 10^d) = (a \times c) \times 10^{b+d}$. Multiply mantissas, add exponents.</li>
                <li><strong>Division:</strong> $(a \times 10^b) / (c \times 10^d) = (a / c) \times 10^{b-d}$. Divide mantissas, subtract exponents.</li>
                <li><strong>Addition/Subtraction:</strong> Align exponents first to the same power of 10 before adding or subtracting mantissas.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSciOp = document.getElementById('tabSciOp');
    const tabSciConv = document.getElementById('tabSciConv');

    const gridSciOp = document.getElementById('gridSciOp');
    const gridSciConv = document.getElementById('gridSciConv');

    const scA1 = document.getElementById('scA1');
    const scB1 = document.getElementById('scB1');
    const scOp = document.getElementById('scOp');
    const scA2 = document.getElementById('scA2');
    const scB2 = document.getElementById('scB2');

    const scRawNum = document.getElementById('scRawNum');

    const heroSciLbl = document.getElementById('heroSciLbl');
    const resSciBig = document.getElementById('resSciBig');
    const resSciSummary = document.getElementById('resSciSummary');

    const stSci = document.getElementById('stSci');
    const stEng = document.getElementById('stEng');
    const stENot = document.getElementById('stENot');
    const stMetric = document.getElementById('stMetric');
    const sciStepContainer = document.getElementById('sciStepContainer');

    let mode = 'op'; // 'op', 'conv'

    tabSciOp.onclick = () => {
        mode = 'op';
        tabSciOp.classList.add('active');
        tabSciConv.classList.remove('active');
        gridSciOp.style.display = 'grid';
        gridSciConv.style.display = 'none';
        heroSciLbl.textContent = 'Calculated Scientific Result';
        calculate();
    };

    tabSciConv.onclick = () => {
        mode = 'conv';
        tabSciConv.classList.add('active');
        tabSciOp.classList.remove('active');
        gridSciOp.style.display = 'none';
        gridSciConv.style.display = 'grid';
        heroSciLbl.textContent = 'Converted Scientific Forms';
        calculate();
    };

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'sciStepItem';
        div.innerHTML = `
            <div class="sciStepNum">${num}</div>
            <div class="sciStepText">${text}</div>
        `;
        sciStepContainer.appendChild(div);
    }

    function toScientific(num) {
        if (num === 0) return { a: 0, b: 0, str: '0 \u00D7 10\u2070' };
        const b = Math.floor(Math.log10(Math.abs(num)));
        const a = num / Math.pow(10, b);
        return { a, b, str: `${a.toFixed(4).replace(/\.?0+$/, '')} \u00D7 10^${b}` };
    }

    function toEngineering(num) {
        if (num === 0) return '0 \u00D7 10\u2070';
        let b = Math.floor(Math.log10(Math.abs(num)));
        const mod = b % 3;
        const engB = b - (mod < 0 ? mod + 3 : mod);
        const engA = num / Math.pow(10, engB);
        return `${engA.toFixed(4).replace(/\.?0+$/, '')} \u00D7 10^${engB}`;
    }

    function getMetricPrefix(num) {
        const prefixes = [
            { exp: 24, name: 'Yotta (Y)' }, { exp: 21, name: 'Zetta (Z)' }, { exp: 18, name: 'Exa (E)' },
            { exp: 15, name: 'Peta (P)' }, { exp: 12, name: 'Tera (T)' }, { exp: 9, name: 'Giga (G)' },
            { exp: 6, name: 'Mega (M)' }, { exp: 3, name: 'Kilo (k)' }, { exp: 0, name: '' },
            { exp: -3, name: 'Milli (m)' }, { exp: -6, name: 'Micro (\u00B5)' }, { exp: -9, name: 'Nano (n)' },
            { exp: -12, name: 'Pico (p)' }, { exp: -15, name: 'Femto (f)' }, { exp: -18, name: 'Atto (a)' }
        ];
        if (num === 0) return '0';
        const exp = Math.floor(Math.log10(Math.abs(num)));
        const mod = exp % 3;
        const targetExp = exp - (mod < 0 ? mod + 3 : mod);
        const p = prefixes.find(x => x.exp === targetExp);
        if (p) {
            const val = num / Math.pow(10, targetExp);
            return `${val.toFixed(2).replace(/\.?0+$/, '')} ${p.name}`;
        }
        return 'N/A';
    }

    function calculate() {
        sciStepContainer.innerHTML = '';
        let finalVal = 0;

        if (mode === 'op') {
            const a1 = parseFloat(scA1.value) || 0;
            const b1 = parseFloat(scB1.value) || 0;
            const op = scOp.value;
            const a2 = parseFloat(scA2.value) || 0;
            const b2 = parseFloat(scB2.value) || 0;

            const n1 = a1 * Math.pow(10, b1);
            const n2 = a2 * Math.pow(10, b2);

            addStep(1, `Given: <strong>(${a1} \u00D7 10^${b1})</strong> ${op === '*' ? '\u00D7' : op} <strong>(${a2} \u00D7 10^${b2})</strong>.`);

            if (op === '*') {
                finalVal = n1 * n2;
                addStep(2, `Multiply mantissas: ${a1} \u00D7 ${a2} = <strong>${(a1 * a2).toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
                addStep(3, `Add exponents: 10^(${b1} + ${b2}) = <strong>10^${b1 + b2}</strong>.`);
            } else if (op === '/') {
                if (n2 === 0) {
                    resSciBig.textContent = 'Undefined (Division by 0)';
                    return;
                }
                finalVal = n1 / n2;
                addStep(2, `Divide mantissas: ${a1} / ${a2} = <strong>${(a1 / a2).toFixed(4).replace(/\.?0+$/, '')}</strong>.`);
                addStep(3, `Subtract exponents: 10^(${b1} - ${b2}) = <strong>10^${b1 - b2}</strong>.`);
            } else if (op === '+') {
                finalVal = n1 + n2;
                addStep(2, `Convert numbers to standard form: ${n1.toLocaleString()} + ${n2.toLocaleString()} = <strong>${finalVal.toLocaleString()}</strong>.`);
            } else if (op === '-') {
                finalVal = n1 - n2;
                addStep(2, `Convert numbers to standard form: ${n1.toLocaleString()} - ${n2.toLocaleString()} = <strong>${finalVal.toLocaleString()}</strong>.`);
            }
        } else {
            const raw = parseFloat(scRawNum.value) || 0;
            finalVal = raw;
            addStep(1, `Input Decimal: <strong>${raw.toLocaleString()}</strong>.`);
        }

        const sci = toScientific(finalVal);
        const eng = toEngineering(finalVal);
        const metric = getMetricPrefix(finalVal);

        resSciBig.textContent = sci.str;
        resSciSummary.textContent = `Standard: ${finalVal.toLocaleString('en-US', { maximumFractionDigits: 8 })} \u2022 E-Notation: ${finalVal.toExponential(4)}`;

        stSci.textContent = sci.str;
        stEng.textContent = eng;
        stENot.textContent = finalVal.toExponential(4);
        stMetric.textContent = metric;

        addStep(mode === 'op' ? 4 : 2, `Normalize to standard scientific form: <strong>${sci.str}</strong>.`);
    }

    [scA1, scB1, scOp, scA2, scB2, scRawNum].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
