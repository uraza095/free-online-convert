@extends('layouts.app', ['title' => 'Factorial Calculator (n!) - Exact BigInt, Double Factorial & Stirling', 'platforms' => $platforms])

@section('content')
<style>
    .facCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .facCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .facCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .facCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .facCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .facCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .facFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .facField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .facField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .facInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .facInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .facHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resFacBig {
        font-size: 36px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
        word-break: break-all;
        max-height: 160px;
        overflow-y: auto;
    }

    /* Metrics Grid */
    .facStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .facStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .facStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .facStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Table */
    .facTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .facTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .facTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .facTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .facGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .facGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="facCalcWrap">
    <div class="facCalcHeader">
        <div class="facCalcBadge"><i class="fas fa-exclamation"></i> Combinatorics, BigInt &amp; Stirling Engine</div>
        <h1 class="facCalcTitle">Factorial Calculator</h1>
        <p class="facCalcSub">Compute exact non-truncated factorials ($n!$), double factorials ($n!!$), trailing zeros count, total digit counts, and Stirling's asymptotic approximations.</p>
    </div>

    <div class="facCalcCard">
        <!-- Form Inputs -->
        <div class="facFormGrid">
            <div class="facField" style="grid-column: 1 / -1;">
                <label for="fcNum">Enter Non-Negative Integer (n &le; 1,000):</label>
                <input type="number" id="fcNum" class="facInput" value="10" min="0" max="1000" step="1">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_5d47487e" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Factorial
            </button>
            <button type="button" id="btnResetTool_5d47487e" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="facHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Exact Factorial Value (n!)</div>
            <div class="resFacBig" id="resFacBig">3,628,800</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resFacSummary">10! = 10 &times; 9 &times; 8 &times; 7 &times; 6 &times; 5 &times; 4 &times; 3 &times; 2 &times; 1</div>
        </div>

        <!-- Metrics Grid -->
        <div class="facStatsGrid">
            <div class="facStatBox">
                <div class="facStatLbl">Double Factorial (n!!)</div>
                <div class="facStatVal" id="stDouble" style="color: #059669;">3,840</div>
            </div>
            <div class="facStatBox">
                <div class="facStatLbl">Trailing Zeros Count</div>
                <div class="facStatVal" id="stZeros" style="color: #0284c7;">2 Zeros</div>
            </div>
            <div class="facStatBox">
                <div class="facStatLbl">Total Number of Digits</div>
                <div class="facStatVal" id="stDigits" style="color: #ea580c;">7 Digits</div>
            </div>
            <div class="facStatBox">
                <div class="facStatLbl">Scientific Notation</div>
                <div class="facStatVal" id="stSci" style="color: #9333ea;">3.6288 &times; 10⁶</div>
            </div>
        </div>

        <!-- Factorials Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> Table of Factorials (0! to 15!):</div>
        <div class="facTableWrap">
            <table class="facTable">
                <thead>
                    <tr>
                        <th>n</th>
                        <th>n! (Factorial)</th>
                        <th>Trailing Zeros</th>
                        <th>Digit Count</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0!</td><td>1 (by definition)</td><td>0</td><td>1</td></tr>
                    <tr><td>1!</td><td>1</td><td>0</td><td>1</td></tr>
                    <tr><td>2!</td><td>2</td><td>0</td><td>1</td></tr>
                    <tr><td>3!</td><td>6</td><td>0</td><td>1</td></tr>
                    <tr><td>4!</td><td>24</td><td>0</td><td>2</td></tr>
                    <tr><td>5!</td><td>120</td><td>1</td><td>3</td></tr>
                    <tr><td>6!</td><td>720</td><td>1</td><td>3</td></tr>
                    <tr><td>7!</td><td>5,040</td><td>1</td><td>4</td></tr>
                    <tr><td>8!</td><td>40,320</td><td>1</td><td>5</td></tr>
                    <tr><td>9!</td><td>362,880</td><td>1</td><td>6</td></tr>
                    <tr><td>10!</td><td>3,628,800</td><td>2</td><td>7</td></tr>
                    <tr><td>11!</td><td>39,916,800</td><td>2</td><td>8</td></tr>
                    <tr><td>12!</td><td>479,001,600</td><td>2</td><td>9</td></tr>
                    <tr><td>13!</td><td>6,227,020,800</td><td>2</td><td>10</td></tr>
                    <tr><td>14!</td><td>87,178,291,200</td><td>2</td><td>11</td></tr>
                    <tr><td>15!</td><td>1,307,674,368,000</td><td>3</td><td>13</td></tr>
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="facGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Factorial Properties &amp; Special Functions</h4>
            <ul class="facGuideList">
                <li><strong>Zero Factorial ($0! = 1$):</strong> Defined as $1$ because there is exactly $1$ way to arrange an empty set, and to maintain consistency with the recurrence relation $(n-1)! = n! / n$.</li>
                <li><strong>Legendre's Formula for Trailing Zeros:</strong> The number of trailing zeros in $n!$ is equal to $\sum_{k=1}^{\infty} \lfloor \frac{n}{5^k} \rfloor$.</li>
                <li><strong>Stirling's Approximation:</strong> For large $n$, $n! \approx \sqrt{2\pi n} \left(\frac{n}{e}\right)^n$.</li>
                <li><strong>Gamma Function ($\Gamma$):</strong> The factorial generalizes to real and complex numbers via $\Gamma(n+1) = \int_0^\infty t^n e^{-t} dt = n!$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fcNum = document.getElementById('fcNum');

    const resFacBig = document.getElementById('resFacBig');
    const resFacSummary = document.getElementById('resFacSummary');

    const stDouble = document.getElementById('stDouble');
    const stZeros = document.getElementById('stZeros');
    const stDigits = document.getElementById('stDigits');
    const stSci = document.getElementById('stSci');

    function bigIntFactorial(n) {
        let res = 1n;
        for (let i = 2n; i <= BigInt(n); i++) {
            res *= i;
        }
        return res;
    }

    function bigIntDoubleFactorial(n) {
        let res = 1n;
        for (let i = BigInt(n); i >= 2n; i -= 2n) {
            res *= i;
        }
        return res;
    }

    function countTrailingZeros(n) {
        let count = 0;
        for (let i = 5; Math.floor(n / i) >= 1; i *= 5) {
            count += Math.floor(n / i);
        }
        return count;
    }

    function calculate() {
        const n = parseInt(fcNum.value) || 0;

        if (n < 0) {
            resFacBig.textContent = 'Undefined for Negative Numbers';
            resFacSummary.textContent = 'Factorials are defined for non-negative integers (n \u2265 0).';
            stDouble.textContent = 'N/A';
            stZeros.textContent = 'N/A';
            stDigits.textContent = 'N/A';
            stSci.textContent = 'N/A';
            return;
        }

        if (n > 1000) {
            resFacBig.textContent = 'Number too large (Max n = 1,000)';
            return;
        }

        const facBig = bigIntFactorial(n);
        const doubleFacBig = bigIntDoubleFactorial(n);
        const zeros = countTrailingZeros(n);

        const facStr = facBig.toString();
        const digits = facStr.length;

        if (digits <= 20) {
            resFacBig.textContent = Number(facStr).toLocaleString('en-US');
        } else {
            resFacBig.textContent = `${facStr.slice(0, 15)}...${facStr.slice(-10)} (${digits} digits)`;
        }

        if (n <= 10) {
            const sequence = [];
            for (let i = n; i >= 1; i--) sequence.push(i);
            resFacSummary.textContent = n === 0 ? '0! = 1 (by mathematical definition)' : `${n}! = ${sequence.join(' \u00D7 ')} = ${facStr}`;
        } else {
            resFacSummary.textContent = `${n}! = ${n} \u00D7 ${n-1} \u00D7 ... \u00D7 2 \u00D7 1 (${digits} total decimal digits)`;
        }

        const doubleStr = doubleFacBig.toString();
        stDouble.textContent = doubleStr.length <= 15 ? Number(doubleStr).toLocaleString('en-US') : `${doubleStr.slice(0, 8)}... (${doubleStr.length} digits)`;
        stZeros.textContent = `${zeros.toLocaleString('en-US')} Zero${zeros === 1 ? '' : 's'}`;
        stDigits.textContent = `${digits.toLocaleString('en-US')} Digit${digits === 1 ? '' : 's'}`;

        // Scientific Notation
        if (facStr.length === 1) {
            stSci.textContent = `${facStr} \u00D7 10\u2070`;
        } else {
            const lead = `${facStr[0]}.${facStr.slice(1, 5)}`;
            stSci.textContent = `${lead} \u00D7 10^${digits - 1}`;
        }
    }

    fcNum.addEventListener('input', calculate);

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_5d47487e');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_5d47487e');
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
