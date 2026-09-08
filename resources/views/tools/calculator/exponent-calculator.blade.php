@extends('layouts.app', ['title' => 'Exponent Calculator - Power, Fractional & Scientific Notation', 'platforms' => $platforms])

@section('content')
<style>
    .expCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .expCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .expCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(219, 39, 119, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .expCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .expCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .expCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .expTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .expTabBtn {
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
    .expTabBtn.active {
        background: #fce7f3;
        color: #db2777;
    }

    /* Form Grids */
    .expFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .expField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .expField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .expInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .expInput:focus {
        outline: none;
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Hero Banner */
    .expHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resExpBig {
        font-size: 38px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
        word-break: break-all;
    }

    /* Metrics Grid */
    .expStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .expStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .expStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .expStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Table */
    .expTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .expTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .expTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .expTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .expGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .expGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="expCalcWrap">
    <div class="expCalcHeader">
        <div class="expCalcBadge"><i class="fas fa-superscript"></i> Power, Radicals &amp; Scientific Notation Engine</div>
        <h1 class="expCalcTitle">Exponent Calculator</h1>
        <p class="expCalcSub">Calculate powers ($b^x$), negative exponents, fractional powers ($\sqrt[q]{b^p}$), and scientific notation numbers with complete algebraic expansions.</p>
    </div>

    <div class="expCalcCard">
        <!-- Tabs -->
        <div class="expTabs">
            <button type="button" class="expTabBtn active" id="tabExpBasic"><i class="fas fa-bolt"></i> Standard Exponent (b&sup2;)</button>
            <button type="button" class="expTabBtn" id="tabExpFrac"><i class="fas fa-square-root-variable"></i> Fractional Exponent (b^(p/q))</button>
            <button type="button" class="expTabBtn" id="tabExpSci"><i class="fas fa-atom"></i> Scientific Notation (a &times; 10^b)</button>
        </div>

        <!-- Mode 1: Standard Exponent -->
        <div class="expFormGrid" id="gridExpBasic">
            <div class="expField">
                <label for="epBase">Base (b):</label>
                <input type="number" id="epBase" class="expInput" value="2" step="any">
            </div>
            <div class="expField">
                <label for="epExp">Exponent / Power (x):</label>
                <input type="number" id="epExp" class="expInput" value="8" step="any">
            </div>
        </div>

        <!-- Mode 2: Fractional Exponent -->
        <div class="expFormGrid" id="gridExpFrac" style="display: none;">
            <div class="expField">
                <label for="frBase">Base (b):</label>
                <input type="number" id="frBase" class="expInput" value="27" step="any">
            </div>
            <div class="expField">
                <label for="frNum">Numerator Power (p):</label>
                <input type="number" id="frNum" class="expInput" value="2" step="any">
            </div>
            <div class="expField">
                <label for="frDen">Denominator Root (q):</label>
                <input type="number" id="frDen" class="expInput" value="3" step="any">
            </div>
        </div>

        <!-- Mode 3: Scientific Notation -->
        <div class="expFormGrid" id="gridExpSci" style="display: none;">
            <div class="expField">
                <label for="scA">Coefficient (a):</label>
                <input type="number" id="scA" class="expInput" value="6.022" step="any">
            </div>
            <div class="expField">
                <label for="scB">Power of 10 (b):</label>
                <input type="number" id="scB" class="expInput" value="23" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="expHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroExpLbl">Evaluated Result</div>
            <div class="resExpBig" id="resExpBig">256</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resExpSummary">2⁸ = 2 &times; 2 &times; 2 &times; 2 &times; 2 &times; 2 &times; 2 &times; 2</div>
        </div>

        <!-- Metrics Grid -->
        <div class="expStatsGrid">
            <div class="expStatBox">
                <div class="expStatLbl">Scientific Notation</div>
                <div class="expStatVal" id="stSciVal" style="color: #db2777;">2.56 &times; 10²</div>
            </div>
            <div class="expStatBox">
                <div class="expStatLbl">Standard Decimal Form</div>
                <div class="expStatVal" id="stDecVal" style="color: #0284c7;">256</div>
            </div>
            <div class="expStatBox">
                <div class="expStatLbl">Reciprocal (1 / Result)</div>
                <div class="expStatVal" id="stRecipVal" style="color: #059669;">0.00390625</div>
            </div>
            <div class="expStatBox">
                <div class="expStatLbl">Natural Log (ln)</div>
                <div class="expStatVal" id="stLnVal" style="color: #ea580c;">5.545177</div>
            </div>
        </div>

        <!-- Exponent Laws Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-book" style="color: #db2777;"></i> Fundamental Laws &amp; Properties of Exponents:</div>
        <div class="expTableWrap">
            <table class="expTable">
                <thead>
                    <tr>
                        <th>Rule Name</th>
                        <th>Algebraic Formula</th>
                        <th>Applied Example</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><strong>Product Rule</strong></td><td><code>bᵐ &times; bⁿ = bᵐ⁺ⁿ</code></td><td>2³ &times; 2⁴ = 2⁷ = 128</td></tr>
                    <tr><td><strong>Quotient Rule</strong></td><td><code>bᵐ / bⁿ = bᵐ⁻ⁿ</code></td><td>5⁶ / 5² = 5⁴ = 625</td></tr>
                    <tr><td><strong>Power of a Power</strong></td><td><code>(bᵐ)ⁿ = bᵐ&times;ⁿ</code></td><td>(3²)³ = 3⁶ = 729</td></tr>
                    <tr><td><strong>Zero Exponent</strong></td><td><code>b⁰ = 1 (for b &ne; 0)</code></td><td>99⁰ = 1</td></tr>
                    <tr><td><strong>Negative Exponent</strong></td><td><code>b⁻ⁿ = 1 / bⁿ</code></td><td>2⁻³ = 1/8 = 0.125</td></tr>
                    <tr><td><strong>Fractional / Radical</strong></td><td><code>bᵖ/ᑫ = ᑫ√(bᵖ)</code></td><td>16³/⁴ = (⁴√16)³ = 2³ = 8</td></tr>
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="expGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #db2777;"></i> Important Mathematical Notes on Exponents</h4>
            <ul class="expGuideList">
                <li><strong>Negative Bases with Even/Odd Powers:</strong> $(-2)^4 = 16$ (positive), whereas $(-2)^3 = -8$ (negative). Note that $-2^4 = -(2^4) = -16$.</li>
                <li><strong>Zero to the Power of Zero:</strong> $0^0$ is considered an indeterminate form in calculus and typically defined as $1$ in discrete mathematics and programming languages.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabExpBasic = document.getElementById('tabExpBasic');
    const tabExpFrac = document.getElementById('tabExpFrac');
    const tabExpSci = document.getElementById('tabExpSci');

    const gridExpBasic = document.getElementById('gridExpBasic');
    const gridExpFrac = document.getElementById('gridExpFrac');
    const gridExpSci = document.getElementById('gridExpSci');

    const epBase = document.getElementById('epBase');
    const epExp = document.getElementById('epExp');

    const frBase = document.getElementById('frBase');
    const frNum = document.getElementById('frNum');
    const frDen = document.getElementById('frDen');

    const scA = document.getElementById('scA');
    const scB = document.getElementById('scB');

    const heroExpLbl = document.getElementById('heroExpLbl');
    const resExpBig = document.getElementById('resExpBig');
    const resExpSummary = document.getElementById('resExpSummary');

    const stSciVal = document.getElementById('stSciVal');
    const stDecVal = document.getElementById('stDecVal');
    const stRecipVal = document.getElementById('stRecipVal');
    const stLnVal = document.getElementById('stLnVal');

    let mode = 'basic'; // 'basic', 'frac', 'sci'

    tabExpBasic.onclick = () => {
        mode = 'basic';
        tabExpBasic.classList.add('active');
        tabExpFrac.classList.remove('active');
        tabExpSci.classList.remove('active');
        gridExpBasic.style.display = 'grid';
        gridExpFrac.style.display = 'none';
        gridExpSci.style.display = 'none';
        heroExpLbl.textContent = 'Evaluated Power Result';
        calculate();
    };

    tabExpFrac.onclick = () => {
        mode = 'frac';
        tabExpFrac.classList.add('active');
        tabExpBasic.classList.remove('active');
        tabExpSci.classList.remove('active');
        gridExpBasic.style.display = 'none';
        gridExpFrac.style.display = 'grid';
        gridExpSci.style.display = 'none';
        heroExpLbl.textContent = 'Fractional Power Result';
        calculate();
    };

    tabExpSci.onclick = () => {
        mode = 'sci';
        tabExpSci.classList.add('active');
        tabExpBasic.classList.remove('active');
        tabExpFrac.classList.remove('active');
        gridExpBasic.style.display = 'none';
        gridExpFrac.style.display = 'none';
        gridExpSci.style.display = 'grid';
        heroExpLbl.textContent = 'Standard Decimal Expansion';
        calculate();
    };

    function calculate() {
        let result = 0;
        let summary = '';

        if (mode === 'basic') {
            const b = parseFloat(epBase.value) || 0;
            const x = parseFloat(epExp.value) || 0;

            result = Math.pow(b, x);
            summary = `${b}^${x} = ${result.toLocaleString('en-US', { maximumFractionDigits: 6 })}`;
        } else if (mode === 'frac') {
            const b = parseFloat(frBase.value) || 0;
            const p = parseFloat(frNum.value) || 1;
            const q = parseFloat(frDen.value) || 1;

            if (q === 0) {
                resExpBig.textContent = 'Undefined (Division by 0)';
                resExpSummary.textContent = 'Root denominator q cannot be 0.';
                return;
            }

            result = Math.pow(b, p / q);
            summary = `${b}^(${p}/${q}) = \u221B(${b}^${p}) = ${result.toLocaleString('en-US', { maximumFractionDigits: 6 })}`;
        } else if (mode === 'sci') {
            const a = parseFloat(scA.value) || 1;
            const b = parseFloat(scB.value) || 0;

            result = a * Math.pow(10, b);
            summary = `${a} \u00D7 10^${b}`;
        }

        if (isNaN(result)) {
            resExpBig.textContent = 'Complex / Not a Real Number';
            resExpSummary.textContent = 'Negative base with fractional/non-integer power produces a complex number.';
            stSciVal.textContent = 'N/A';
            stDecVal.textContent = 'N/A';
            stRecipVal.textContent = 'N/A';
            stLnVal.textContent = 'N/A';
            return;
        }

        if (!isFinite(result)) {
            resExpBig.textContent = result > 0 ? '+Infinity' : '-Infinity';
            resExpSummary.textContent = 'Result overflows standard 64-bit IEEE floating point limits.';
            stSciVal.textContent = 'Overflow';
            stDecVal.textContent = 'Infinity';
            stRecipVal.textContent = '0';
            stLnVal.textContent = 'Infinity';
            return;
        }

        resExpBig.textContent = result.toLocaleString('en-US', { maximumFractionDigits: 8 });
        resExpSummary.textContent = summary;

        stSciVal.textContent = result.toExponential(4).replace('e+', ' \u00D7 10^').replace('e-', ' \u00D7 10^-');
        stDecVal.textContent = result.toLocaleString('en-US', { maximumFractionDigits: 8 });
        stRecipVal.textContent = result !== 0 ? (1 / result).toLocaleString('en-US', { maximumFractionDigits: 8 }) : 'Undefined';
        stLnVal.textContent = result > 0 ? Math.log(result).toFixed(6) : 'Undefined (x \u2264 0)';
    }

    [epBase, epExp, frBase, frNum, frDen, scA, scB].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
