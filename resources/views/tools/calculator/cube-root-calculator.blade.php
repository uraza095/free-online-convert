@extends('layouts.app', ['title' => 'Cube Root Calculator - Simplify Cube Radicals & Complex Roots', 'platforms' => $platforms])

@section('content')
<style>
    .cbrtCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .cbrtCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .cbrtCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.15) 0%, rgba(8, 145, 178, 0.15) 100%);
        color: #0891b2;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .cbrtCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .cbrtCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .cbrtCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .cbrtFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .cbrtField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .cbrtField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .cbrtInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .cbrtInput:focus {
        outline: none;
        border-color: #0891b2;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
    }

    /* Hero Banner */
    .cbrtHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resCbrtBig {
        font-size: 38px;
        font-weight: 900;
        color: #22d3ee;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
        word-break: break-all;
    }

    /* Metrics Grid */
    .cbrtStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .cbrtStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .cbrtStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .cbrtStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Table */
    .cbrtTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .cbrtTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .cbrtTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .cbrtTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .cbrtGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .cbrtGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="cbrtCalcWrap">
    <div class="cbrtCalcHeader">
        <div class="cbrtCalcBadge"><i class="fas fa-cubes"></i> 3rd Degree Radical &amp; Complex Roots Engine</div>
        <h1 class="cbrtCalcTitle">Cube Root Calculator</h1>
        <p class="cbrtCalcSub">Calculate exact principal cube roots ($\sqrt[3]{x}$), simplified cube radicals ($a\sqrt[3]{b}$), and complex conjugate roots of unity.</p>
    </div>

    <div class="cbrtCalcCard">
        <!-- Form Inputs -->
        <div class="cbrtFormGrid">
            <div class="cbrtField">
                <label for="cbX">Radicand Value (x):</label>
                <input type="number" id="cbX" class="cbrtInput" value="54" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_08e4e057" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Cube Root
            </button>
            <button type="button" id="btnResetTool_08e4e057" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="cbrtHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Principal Real Cube Root</div>
            <div class="resCbrtBig" id="resCbrtBig">3∛2 &approx; 3.779763</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resCbrtSummary">Simplified Radical: 3∛2 &bull; Prime Factorization: 54 = 3³ &times; 2</div>
        </div>

        <!-- Metrics Grid -->
        <div class="cbrtStatsGrid">
            <div class="cbrtStatBox">
                <div class="cbrtStatLbl">Simplified Cube Surd</div>
                <div class="cbrtStatVal" id="stSurd" style="color: #0891b2;">3∛2</div>
            </div>
            <div class="cbrtStatBox">
                <div class="cbrtStatLbl">Decimal Approximation</div>
                <div class="cbrtStatVal" id="stDec" style="color: #0284c7;">3.77976315</div>
            </div>
            <div class="cbrtStatBox">
                <div class="cbrtStatLbl">Perfect Cube Status</div>
                <div class="cbrtStatVal" id="stPerfect" style="color: #ea580c;">No (Irrational)</div>
            </div>
            <div class="cbrtStatBox">
                <div class="cbrtStatLbl">Complex Root 1 &amp; 2</div>
                <div class="cbrtStatVal" id="stComplex" style="color: #9333ea; font-size: 14px;">-1.89 ± 3.27i</div>
            </div>
        </div>

        <!-- Perfect Cubes Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #0891b2;"></i> Table of Perfect Cubes (1 to 15):</div>
        <div class="cbrtTableWrap">
            <table class="cbrtTable">
                <thead>
                    <tr>
                        <th>n</th>
                        <th>Cube (n³)</th>
                        <th>Cube Root (∛n³)</th>
                        <th>n</th>
                        <th>Cube (n³)</th>
                        <th>Cube Root (∛n³)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1</td><td>1</td><td>1</td><td>9</td><td>729</td><td>9</td></tr>
                    <tr><td>2</td><td>8</td><td>2</td><td>10</td><td>1000</td><td>10</td></tr>
                    <tr><td>3</td><td>27</td><td>3</td><td>11</td><td>1331</td><td>11</td></tr>
                    <tr><td>4</td><td>64</td><td>4</td><td>12</td><td>1728</td><td>12</td></tr>
                    <tr><td>5</td><td>125</td><td>5</td><td>13</td><td>2197</td><td>13</td></tr>
                    <tr><td>6</td><td>216</td><td>6</td><td>14</td><td>2744</td><td>14</td></tr>
                    <tr><td>7</td><td>343</td><td>7</td><td>15</td><td>3375</td><td>15</td></tr>
                    <tr><td>8</td><td>512</td><td>8</td><td>-</td><td>-</td><td>-</td></tr>
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="cbrtGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0891b2;"></i> Mathematical Properties of Cube Roots</h4>
            <ul class="cbrtGuideList">
                <li><strong>Cube Roots of Negative Numbers:</strong> Because $(-n)^3 = -(n^3)$, the real cube root of a negative number is always real and negative: $\sqrt[3]{-8} = -2$.</li>
                <li><strong>Three Roots in the Complex Plane:</strong> Every number has 3 cube roots: 1 real root ($r$) and 2 conjugate complex roots ($-\frac{r}{2} \pm i\frac{r\sqrt{3}}{2}$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cbX = document.getElementById('cbX');

    const resCbrtBig = document.getElementById('resCbrtBig');
    const resCbrtSummary = document.getElementById('resCbrtSummary');

    const stSurd = document.getElementById('stSurd');
    const stDec = document.getElementById('stDec');
    const stPerfect = document.getElementById('stPerfect');
    const stComplex = document.getElementById('stComplex');

    function simplifyCubeRoot(n) {
        const sign = n < 0 ? -1 : 1;
        const absN = Math.abs(n);
        if (absN === 0 || !Number.isInteger(absN)) return null;

        let outside = 1;
        let inside = absN;

        for (let i = Math.floor(Math.cbrt(absN)); i >= 2; i--) {
            const cube = i * i * i;
            if (inside % cube === 0) {
                outside *= i;
                inside /= cube;
                break;
            }
        }
        return { outside: sign * outside, inside };
    }

    function calculate() {
        const x = parseFloat(cbX.value) || 0;

        const val = Math.cbrt(x);
        const isPerfect = Number.isInteger(x) && Math.abs(Math.round(val) - val) < 1e-9;
        const roundVal = Math.round(val);

        let surdStr = val.toFixed(6).replace(/\.?0+$/, '');
        if (Number.isInteger(x)) {
            const simp = simplifyCubeRoot(x);
            if (simp && simp.inside !== Math.abs(x) && simp.inside !== 1) {
                surdStr = `${simp.outside}\u221B${simp.inside}`;
            } else if (isPerfect) {
                surdStr = `${roundVal}`;
            } else {
                surdStr = `\u221B${x}`;
            }
        }

        if (isPerfect) {
            resCbrtBig.textContent = `${roundVal}`;
            resCbrtSummary.textContent = `\u221B${x} = ${roundVal} &bull; Exact Perfect Cube (${roundVal}\u00B3 = ${x})`;
            stPerfect.textContent = `Yes (${roundVal}\u00B3 = ${x})`;
        } else {
            resCbrtBig.textContent = `${surdStr} \u2248 ${val.toFixed(6).replace(/\.?0+$/, '')}`;
            resCbrtSummary.textContent = `Simplified Radical: ${surdStr} \u2022 Decimal: ${val.toFixed(8)}`;
            stPerfect.textContent = 'No (Irrational Surd)';
        }

        stSurd.textContent = surdStr;
        stDec.textContent = val.toLocaleString('en-US', { maximumFractionDigits: 8 });

        // Complex roots: -val/2 ± i*(val*sqrt(3)/2)
        const realPart = -val / 2;
        const imagPart = Math.abs(val * Math.sqrt(3) / 2);
        stComplex.textContent = `${realPart.toFixed(3)} \u00B1 ${imagPart.toFixed(3)}i`;
    }

    cbX.addEventListener('input', calculate);

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_08e4e057');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_08e4e057');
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
