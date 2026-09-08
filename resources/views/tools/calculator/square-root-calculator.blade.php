@extends('layouts.app', ['title' => 'Square Root Calculator - Simplify Radicals & Nth Roots', 'platforms' => $platforms])

@section('content')
<style>
    .sqrtCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .sqrtCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .sqrtCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(13, 148, 136, 0.15) 0%, rgba(15, 118, 110, 0.15) 100%);
        color: #0f766e;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .sqrtCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .sqrtCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .sqrtCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .sqrtTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .sqrtTabBtn {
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
    .sqrtTabBtn.active {
        background: #ccfbf1;
        color: #0f766e;
    }

    /* Form Grids */
    .sqrtFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .sqrtField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .sqrtField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .sqrtInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .sqrtInput:focus {
        outline: none;
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
    }

    /* Hero Banner */
    .sqrtHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSqrtBig {
        font-size: 38px;
        font-weight: 900;
        color: #2dd4bf;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
        word-break: break-all;
    }

    /* Metrics Grid */
    .sqrtStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .sqrtStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .sqrtStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .sqrtStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Table */
    .sqrtTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .sqrtTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .sqrtTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .sqrtTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .sqrtGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .sqrtGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="sqrtCalcWrap">
    <div class="sqrtCalcHeader">
        <div class="sqrtCalcBadge"><i class="fas fa-square-root-variable"></i> Principal Radicals &amp; Simplified Surds Engine</div>
        <h1 class="sqrtCalcTitle">Square Root Calculator</h1>
        <p class="sqrtCalcSub">Calculate exact principal square roots ($\sqrt{x}$), $n^{\text{th}}$ roots ($\sqrt[n]{x}$), and simplify radicals into exact mixed surd form ($a\sqrt{b}$).</p>
    </div>

    <div class="sqrtCalcCard">
        <!-- Tabs -->
        <div class="sqrtTabs">
            <button type="button" class="sqrtTabBtn active" id="tabSqrtMain"><i class="fas fa-square-root-variable"></i> Square Root (√x)</button>
            <button type="button" class="sqrtTabBtn" id="tabSqrtNth"><i class="fas fa-cubes"></i> Nth Root (ⁿ√x)</button>
        </div>

        <!-- Form Inputs -->
        <div class="sqrtFormGrid">
            <div class="sqrtField" id="fieldNthRoot" style="display: none;">
                <label for="sqN">Root Degree (n):</label>
                <input type="number" id="sqN" class="sqrtInput" value="3" min="2" max="100" step="1">
            </div>
            <div class="sqrtField">
                <label for="sqX">Radicand Value (x):</label>
                <input type="number" id="sqX" class="sqrtInput" value="72" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="sqrtHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroSqrtLbl">Calculated Square Root</div>
            <div class="resSqrtBig" id="resSqrtBig">6√2 &approx; 8.485281</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSqrtSummary">Simplified Radical: 6&radic;2 &bull; Prime Factorization: 72 = 2³ &times; 3²</div>
        </div>

        <!-- Metrics Grid -->
        <div class="sqrtStatsGrid">
            <div class="sqrtStatBox">
                <div class="sqrtStatLbl">Simplified Surd / Radical</div>
                <div class="sqrtStatVal" id="stSurd" style="color: #0f766e;">6√2</div>
            </div>
            <div class="sqrtStatBox">
                <div class="sqrtStatLbl">Decimal Approximation</div>
                <div class="sqrtStatVal" id="stDec" style="color: #0284c7;">8.48528137</div>
            </div>
            <div class="sqrtStatBox">
                <div class="sqrtStatLbl">Perfect Square Status</div>
                <div class="sqrtStatVal" id="stPerfect" style="color: #ea580c;">No (Irrational)</div>
            </div>
            <div class="sqrtStatBox">
                <div class="sqrtStatLbl">Square of Result (x²)</div>
                <div class="sqrtStatVal" id="stSquare" style="color: #9333ea;">5184</div>
            </div>
        </div>

        <!-- Perfect Squares Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #0f766e;"></i> Table of Perfect Squares (1 to 20):</div>
        <div class="sqrtTableWrap">
            <table class="sqrtTable">
                <thead>
                    <tr>
                        <th>n</th>
                        <th>Square (n²)</th>
                        <th>Square Root (√n²)</th>
                        <th>n</th>
                        <th>Square (n²)</th>
                        <th>Square Root (√n²)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>1</td><td>1</td><td>11</td><td>121</td><td>11</td></tr>
                    <tr><td>2</td><td>4</td><td>2</td><td>12</td><td>144</td><td>12</td></tr>
                    <tr><td>3</td><td>9</td><td>3</td><td>13</td><td>169</td><td>13</td></tr>
                    <tr><td>4</td><td>16</td><td>4</td><td>14</td><td>196</td><td>14</td></tr>
                    <tr><td>5</td><td>25</td><td>5</td><td>15</td><td>225</td><td>15</td></tr>
                    <tr><td>6</td><td>36</td><td>6</td><td>16</td><td>256</td><td>16</td></tr>
                    <tr><td>7</td><td>49</td><td>7</td><td>17</td><td>289</td><td>17</td></tr>
                    <tr><td>8</td><td>64</td><td>8</td><td>18</td><td>324</td><td>18</td></tr>
                    <tr><td>9</td><td>81</td><td>9</td><td>19</td><td>361</td><td>19</td></tr>
                    <tr><td>10</td><td>100</td><td>10</td><td>20</td><td>400</td><td>20</td></tr>
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="sqrtGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0f766e;"></i> Radical Rules &amp; Surd Simplification</h4>
            <ul class="sqrtGuideList">
                <li><strong>Radical Product Rule:</strong> $\sqrt{a \times b} = \sqrt{a} \times \sqrt{b}$. To simplify $\sqrt{72}$, factor out the largest perfect square: $\sqrt{36 \times 2} = \sqrt{36} \times \sqrt{2} = 6\sqrt{2}$.</li>
                <li><strong>Negative Radicands:</strong> For negative numbers ($x < 0$), $\sqrt{-x} = i\sqrt{x}$ where $i = \sqrt{-1}$ is the imaginary unit.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSqrtMain = document.getElementById('tabSqrtMain');
    const tabSqrtNth = document.getElementById('tabSqrtNth');

    const fieldNthRoot = document.getElementById('fieldNthRoot');
    const sqN = document.getElementById('sqN');
    const sqX = document.getElementById('sqX');

    const heroSqrtLbl = document.getElementById('heroSqrtLbl');
    const resSqrtBig = document.getElementById('resSqrtBig');
    const resSqrtSummary = document.getElementById('resSqrtSummary');

    const stSurd = document.getElementById('stSurd');
    const stDec = document.getElementById('stDec');
    const stPerfect = document.getElementById('stPerfect');
    const stSquare = document.getElementById('stSquare');

    let mode = 'sqrt'; // 'sqrt', 'nth'

    tabSqrtMain.onclick = () => {
        mode = 'sqrt';
        tabSqrtMain.classList.add('active');
        tabSqrtNth.classList.remove('active');
        fieldNthRoot.style.display = 'none';
        heroSqrtLbl.textContent = 'Calculated Square Root';
        calculate();
    };

    tabSqrtNth.onclick = () => {
        mode = 'nth';
        tabSqrtNth.classList.add('active');
        tabSqrtMain.classList.remove('active');
        fieldNthRoot.style.display = 'flex';
        heroSqrtLbl.textContent = 'Calculated Nth Root';
        calculate();
    };

    function simplifySquareRoot(n) {
        if (n <= 0 || !Number.isInteger(n)) return null;
        let outside = 1;
        let inside = n;

        for (let i = Math.floor(Math.sqrt(n)); i >= 2; i--) {
            if (inside % (i * i) === 0) {
                outside *= i;
                inside /= (i * i);
                break;
            }
        }
        return { outside, inside };
    }

    function calculate() {
        const x = parseFloat(sqX.value) || 0;
        const n = mode === 'nth' ? (parseInt(sqN.value) || 2) : 2;

        if (n <= 0) {
            resSqrtBig.textContent = 'Invalid Degree (n > 0)';
            return;
        }

        if (mode === 'sqrt') {
            if (x < 0) {
                const absX = Math.abs(x);
                const val = Math.sqrt(absX);
                resSqrtBig.textContent = `\u00B1 ${val.toFixed(6).replace(/\.?0+$/, '')}i`;
                resSqrtSummary.textContent = `\u221A(${x}) = i\u221A(${absX}) (Imaginary / Complex Number)`;
                stSurd.textContent = `\u00B1 ${val.toFixed(4).replace(/\.?0+$/, '')}i`;
                stDec.textContent = `0 + ${val.toFixed(6)}i`;
                stPerfect.textContent = 'No (Complex)';
                stSquare.textContent = `${x * x}`;
                return;
            }

            const val = Math.sqrt(x);
            const isPerfect = Number.isInteger(x) && Number.isInteger(val);

            let surdStr = val.toFixed(6).replace(/\.?0+$/, '');
            if (Number.isInteger(x)) {
                const simp = simplifySquareRoot(x);
                if (simp && simp.inside !== x && simp.inside !== 1) {
                    surdStr = `${simp.outside}\u221A${simp.inside}`;
                } else if (isPerfect) {
                    surdStr = `${val}`;
                } else {
                    surdStr = `\u221A${x}`;
                }
            }

            if (isPerfect) {
                resSqrtBig.textContent = `${val}`;
                resSqrtSummary.textContent = `\u221A${x} = ${val} &bull; Exact Perfect Square (${val}\u00B2 = ${x})`;
                stPerfect.textContent = `Yes (${val}\u00B2 = ${x})`;
            } else {
                resSqrtBig.textContent = `${surdStr} \u2248 ${val.toFixed(6).replace(/\.?0+$/, '')}`;
                resSqrtSummary.textContent = `Simplified Radical: ${surdStr} \u2022 Decimal: ${val.toFixed(8)}`;
                stPerfect.textContent = 'No (Irrational Surd)';
            }

            stSurd.textContent = surdStr;
            stDec.textContent = val.toLocaleString('en-US', { maximumFractionDigits: 8 });
            stSquare.textContent = (x * x).toLocaleString('en-US');
        } else {
            // Nth Root
            if (x < 0 && n % 2 === 0) {
                resSqrtBig.textContent = 'Complex (Even Root of Negative)';
                resSqrtSummary.textContent = `Even root (n=${n}) of negative number has no real solution.`;
                stSurd.textContent = 'Complex';
                stDec.textContent = 'N/A';
                stPerfect.textContent = 'No';
                stSquare.textContent = `${x * x}`;
                return;
            }

            const val = x < 0 ? -Math.pow(-x, 1 / n) : Math.pow(x, 1 / n);
            const isExact = Number.isInteger(x) && Math.abs(Math.round(val) - val) < 1e-9;
            const finalVal = isExact ? Math.round(val) : val;

            resSqrtBig.textContent = `${finalVal.toLocaleString('en-US', { maximumFractionDigits: 8 })}`;
            resSqrtSummary.textContent = `\u207F\u221A(${x}) with n=${n} &bull; ${finalVal.toFixed(4)}^${n} = ${x}`;

            stSurd.textContent = isExact ? `${finalVal}` : `\u207F\u221A${x}`;
            stDec.textContent = val.toLocaleString('en-US', { maximumFractionDigits: 8 });
            stPerfect.textContent = isExact ? `Yes (${finalVal}^${n} = ${x})` : 'No (Irrational)';
            stSquare.textContent = (x * x).toLocaleString('en-US');
        }
    }

    [sqN, sqX].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
