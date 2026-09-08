@extends('layouts.app', ['title' => 'Logarithm Calculator - log_b(x), ln(x), log10(x) & log2(x) Solver', 'platforms' => $platforms])

@section('content')
<style>
    .logCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .logCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .logCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(168, 85, 247, 0.15) 0%, rgba(147, 51, 234, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .logCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .logCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .logCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .logTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .logTabBtn {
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
    .logTabBtn.active {
        background: #f3e8ff;
        color: #9333ea;
    }

    /* Form Grids */
    .logFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .logField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .logField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .logInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .logInput:focus {
        outline: none;
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(168, 85, 247, 0.15);
    }

    /* Hero Banner */
    .logHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resLogBig {
        font-size: 38px;
        font-weight: 900;
        color: #c084fc;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
        word-break: break-all;
    }

    /* Metrics Grid */
    .logStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .logStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .logStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .logStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Table */
    .logTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .logTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .logTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .logTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .logGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .logGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="logCalcWrap">
    <div class="logCalcHeader">
        <div class="logCalcBadge"><i class="fas fa-square-root-variable"></i> Natural Log (ln), Common Log (log₁₀) &amp; Base-b Solver</div>
        <h1 class="logCalcTitle">Logarithm Calculator</h1>
        <p class="logCalcSub">Calculate arbitrary-base logarithms ($\log_b(x)$), natural logs ($\ln x$), binary logs ($\log_2 x$), and inverse anti-logarithms with step-by-step change-of-base rules.</p>
    </div>

    <div class="logCalcCard">
        <!-- Tabs -->
        <div class="logTabs">
            <button type="button" class="logTabBtn active" id="tabLogBase"><i class="fas fa-sliders"></i> Custom Base log_b(x)</button>
            <button type="button" class="logTabBtn" id="tabLogLn"><i class="fas fa-leaf"></i> Natural Log ln(x)</button>
            <button type="button" class="logTabBtn" id="tabLog10"><i class="fas fa-1"></i> Common Log log₁₀(x)</button>
            <button type="button" class="logTabBtn" id="tabLog2"><i class="fas fa-microchip"></i> Binary Log log₂(x)</button>
        </div>

        <!-- Form Inputs -->
        <div class="logFormGrid">
            <div class="logField" id="fieldLogBase">
                <label for="lgBase">Logarithm Base (b > 0, b &ne; 1):</label>
                <input type="number" id="lgBase" class="logInput" value="2" step="any">
            </div>
            <div class="logField">
                <label for="lgArg">Argument (x > 0):</label>
                <input type="number" id="lgArg" class="logInput" value="64" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="logHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroLogLbl">Logarithm Evaluation</div>
            <div class="resLogBig" id="resLogBig">6</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resLogSummary">log₂(64) = 6 &hArr; 2⁶ = 64</div>
        </div>

        <!-- Metrics Grid (Comparative Bases) -->
        <div class="logStatsGrid">
            <div class="logStatBox">
                <div class="logStatLbl">Natural Log ln(x) [Base e]</div>
                <div class="logStatVal" id="stLn" style="color: #9333ea;">4.158883</div>
            </div>
            <div class="logStatBox">
                <div class="logStatLbl">Common Log log₁₀(x)</div>
                <div class="logStatVal" id="stLog10" style="color: #0284c7;">1.806180</div>
            </div>
            <div class="logStatBox">
                <div class="logStatLbl">Binary Log log₂(x)</div>
                <div class="logStatVal" id="stLog2" style="color: #059669;">6</div>
            </div>
            <div class="logStatBox">
                <div class="logStatLbl">Anti-Log (bʸ = x)</div>
                <div class="logStatVal" id="stAntiLog" style="color: #ea580c;">64</div>
            </div>
        </div>

        <!-- Logarithm Laws Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-book" style="color: #9333ea;"></i> Fundamental Laws &amp; Properties of Logarithms:</div>
        <div class="logTableWrap">
            <table class="logTable">
                <thead>
                    <tr>
                        <th>Identity Name</th>
                        <th>Mathematical Formula</th>
                        <th>Example</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td><strong>Change of Base Rule</strong></td><td><code>log_b(x) = ln(x) / ln(b) = log₁₀(x) / log₁₀(b)</code></td><td>log₂(64) = ln(64) / ln(2) = 6</td></tr>
                    <tr><td><strong>Product Rule</strong></td><td><code>log_b(x &times; y) = log_b(x) + log_b(y)</code></td><td>log₁₀(1000) = log₁₀(10) + log₁₀(100) = 1 + 2 = 3</td></tr>
                    <tr><td><strong>Quotient Rule</strong></td><td><code>log_b(x / y) = log_b(x) - log_b(y)</code></td><td>log₂(8/2) = log₂(8) - log₂(2) = 3 - 1 = 2</td></tr>
                    <tr><td><strong>Power Rule</strong></td><td><code>log_b(xᵏ) = k &times; log_b(x)</code></td><td>log₁₀(10⁵) = 5 &times; log₁₀(10) = 5</td></tr>
                    <tr><td><strong>Identity &amp; Zero</strong></td><td><code>log_b(b) = 1 &nbsp;|&nbsp; log_b(1) = 0</code></td><td>log₇(7) = 1 &nbsp;|&nbsp; log₇(1) = 0</td></tr>
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="logGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #9333ea;"></i> Mathematical Domain &amp; Range Constraints</h4>
            <ul class="logGuideList">
                <li><strong>Argument Domain ($x > 0$):</strong> Logarithms are only defined for positive real numbers. $\log_b(0) \to -\infty$, and negative arguments require complex branch cuts.</li>
                <li><strong>Base Constraints ($b > 0, b \neq 1$):</strong> The base must be positive and cannot equal $1$ (since $1^y = 1$ for all $y$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabLogBase = document.getElementById('tabLogBase');
    const tabLogLn = document.getElementById('tabLogLn');
    const tabLog10 = document.getElementById('tabLog10');
    const tabLog2 = document.getElementById('tabLog2');

    const fieldLogBase = document.getElementById('fieldLogBase');
    const lgBase = document.getElementById('lgBase');
    const lgArg = document.getElementById('lgArg');

    const heroLogLbl = document.getElementById('heroLogLbl');
    const resLogBig = document.getElementById('resLogBig');
    const resLogSummary = document.getElementById('resLogSummary');

    const stLn = document.getElementById('stLn');
    const stLog10 = document.getElementById('stLog10');
    const stLog2 = document.getElementById('stLog2');
    const stAntiLog = document.getElementById('stAntiLog');

    let mode = 'custom'; // 'custom', 'ln', 'log10', 'log2'

    tabLogBase.onclick = () => {
        mode = 'custom';
        tabLogBase.classList.add('active');
        tabLogLn.classList.remove('active');
        tabLog10.classList.remove('active');
        tabLog2.classList.remove('active');
        fieldLogBase.style.display = 'flex';
        heroLogLbl.textContent = 'Custom Base log_b(x) Evaluation';
        calculate();
    };

    tabLogLn.onclick = () => {
        mode = 'ln';
        tabLogLn.classList.add('active');
        tabLogBase.classList.remove('active');
        tabLog10.classList.remove('active');
        tabLog2.classList.remove('active');
        fieldLogBase.style.display = 'none';
        heroLogLbl.textContent = 'Natural Log ln(x) Evaluation';
        calculate();
    };

    tabLog10.onclick = () => {
        mode = 'log10';
        tabLog10.classList.add('active');
        tabLogBase.classList.remove('active');
        tabLogLn.classList.remove('active');
        tabLog2.classList.remove('active');
        fieldLogBase.style.display = 'none';
        heroLogLbl.textContent = 'Common Log log₁₀(x) Evaluation';
        calculate();
    };

    tabLog2.onclick = () => {
        mode = 'log2';
        tabLog2.classList.add('active');
        tabLogBase.classList.remove('active');
        tabLogLn.classList.remove('active');
        tabLog10.classList.remove('active');
        fieldLogBase.style.display = 'none';
        heroLogLbl.textContent = 'Binary Log log₂(x) Evaluation';
        calculate();
    };

    function calculate() {
        const x = parseFloat(lgArg.value) || 0;
        let b = parseFloat(lgBase.value) || 2;

        if (mode === 'ln') b = Math.E;
        else if (mode === 'log10') b = 10;
        else if (mode === 'log2') b = 2;

        if (x <= 0) {
            resLogBig.textContent = 'Undefined (x \u2264 0)';
            resLogSummary.textContent = 'The logarithm argument x must be strictly greater than 0.';
            stLn.textContent = 'Undefined';
            stLog10.textContent = 'Undefined';
            stLog2.textContent = 'Undefined';
            stAntiLog.textContent = 'N/A';
            return;
        }

        if (b <= 0 || b === 1) {
            resLogBig.textContent = 'Invalid Base (b > 0, b \u2260 1)';
            resLogSummary.textContent = 'The base b must be positive and cannot equal 1.';
            return;
        }

        const res = Math.log(x) / Math.log(b);
        const lnX = Math.log(x);
        const log10X = Math.log10(x);
        const log2X = Math.log2(x);

        const bDisplay = mode === 'ln' ? 'e' : b.toString();
        resLogBig.textContent = res.toLocaleString('en-US', { maximumFractionDigits: 8 });
        resLogSummary.textContent = `log_${bDisplay}(${x}) = ${res.toFixed(6)} \u21D4 ${bDisplay}^${res.toFixed(4)} = ${x}`;

        stLn.textContent = lnX.toLocaleString('en-US', { maximumFractionDigits: 8 });
        stLog10.textContent = log10X.toLocaleString('en-US', { maximumFractionDigits: 8 });
        stLog2.textContent = log2X.toLocaleString('en-US', { maximumFractionDigits: 8 });
        stAntiLog.textContent = Math.pow(b, res).toLocaleString('en-US', { maximumFractionDigits: 6 });
    }

    [lgBase, lgArg].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
