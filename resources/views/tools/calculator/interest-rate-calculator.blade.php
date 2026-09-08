@extends('layouts.app', ['title' => 'Interest Rate Calculator - Find Loan APR, APY & Effective Rate', 'platforms' => $platforms])

@section('content')
<style>
    .irCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .irCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .irCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.15) 0%, rgba(3, 105, 161, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .irCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .irCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .irCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .irTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .irTabBtn {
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
    .irTabBtn.active {
        background: #f0f9ff;
        color: #0284c7;
    }

    /* Form Grids */
    .irFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .irField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .irField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .irInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .irInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .irHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resIrBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .irStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .irStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .irStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .irStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .irGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .irGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="irCalcWrap">
    <div class="irCalcHeader">
        <div class="irCalcBadge"><i class="fas fa-percent"></i> APR, APY & Loan Interest Rate Solver</div>
        <h1 class="irCalcTitle">Interest Rate Calculator</h1>
        <p class="irCalcSub">Solve for hidden loan interest rates from monthly payments, convert nominal APR to Effective Annual Rate (APY/EAR), or compute simple interest rates.</p>
    </div>

    <div class="irCalcCard">
        <!-- Tabs -->
        <div class="irTabs">
            <button type="button" class="irTabBtn active" id="tabLoanRateBtn"><i class="fas fa-magnifying-glass-dollar"></i> Find Loan Interest Rate (From Payment)</button>
            <button type="button" class="irTabBtn" id="tabAprApyBtn"><i class="fas fa-arrows-spin"></i> APR &harr; APY (Effective Rate)</button>
            <button type="button" class="irTabBtn" id="tabSimpleRateBtn"><i class="fas fa-calculator"></i> Simple Interest Rate</button>
        </div>

        <!-- Mode 1: Find Loan Interest Rate -->
        <div id="modeLoanRate">
            <div class="irFormGrid">
                <div class="irField">
                    <label for="lrAmount"><i class="fas fa-wallet" style="color: #0284c7;"></i> Loan Amount ($):</label>
                    <input type="number" id="lrAmount" class="irInput" value="20000" min="0" step="any">
                </div>

                <div class="irField">
                    <label for="lrPayment"><i class="fas fa-money-bill-wave" style="color: #10b981;"></i> Monthly Payment ($):</label>
                    <input type="number" id="lrPayment" class="irInput" value="480.00" min="0" step="any">
                </div>

                <div class="irField">
                    <label for="lrMonths"><i class="fas fa-calendar" style="color: #ec4899;"></i> Total Loan Term (Months):</label>
                    <input type="number" id="lrMonths" class="irInput" value="48" min="1" max="600">
                </div>
            </div>
        </div>

        <!-- Mode 2: APR to APY -->
        <div id="modeAprApy" style="display: none;">
            <div class="irFormGrid">
                <div class="irField">
                    <label for="aaRate"><i class="fas fa-percent" style="color: #0284c7;"></i> Nominal Annual Rate / APR (%):</label>
                    <input type="number" id="aaRate" class="irInput" value="7.25" min="0" step="any">
                </div>

                <div class="irField">
                    <label for="aaCompound"><i class="fas fa-arrows-rotate" style="color: #10b981;"></i> Compounding Frequency:</label>
                    <select id="aaCompound" class="irInput">
                        <option value="365">Daily (365x/year)</option>
                        <option value="12" selected>Monthly (12x/year)</option>
                        <option value="4">Quarterly (4x/year)</option>
                        <option value="2">Semi-Annually (2x/year)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Mode 3: Simple Interest Rate -->
        <div id="modeSimpleRate" style="display: none;">
            <div class="irFormGrid">
                <div class="irField">
                    <label for="srPrincipal"><i class="fas fa-wallet" style="color: #0284c7;"></i> Principal Amount ($):</label>
                    <input type="number" id="srPrincipal" class="irInput" value="10000" min="0" step="any">
                </div>

                <div class="irField">
                    <label for="srInterest"><i class="fas fa-coins" style="color: #ea580c;"></i> Total Interest Earned ($):</label>
                    <input type="number" id="srInterest" class="irInput" value="1500" min="0" step="any">
                </div>

                <div class="irField">
                    <label for="srYears"><i class="fas fa-calendar" style="color: #ec4899;"></i> Duration (Years):</label>
                    <input type="number" id="srYears" class="irInput" value="3" min="0.1" step="any">
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="irHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Calculated Annual Interest Rate</div>
            <div class="resIrBig" id="resIrBig">7.04% p.a.</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total Interest Paid: $3,040.00 &bull; Total Repaid: $23,040.00</div>
        </div>

        <!-- Metrics Grid -->
        <div class="irStatsGrid">
            <div class="irStatBox">
                <div class="irStatLbl" id="stBox1Lbl">Monthly Interest Rate</div>
                <div class="irStatVal" id="stBox1" style="color: #0284c7;">0.587% / mo</div>
            </div>
            <div class="irStatBox">
                <div class="irStatLbl" id="stBox2Lbl">Effective Annual Rate (APY)</div>
                <div class="irStatVal" id="stBox2" style="color: #10b981;">7.27%</div>
            </div>
            <div class="irStatBox">
                <div class="irStatLbl" id="stBox3Lbl">Total Interest Paid</div>
                <div class="irStatVal" id="stBox3" style="color: #ea580c;">$3,040.00</div>
            </div>
            <div class="irStatBox">
                <div class="irStatLbl" id="stBox4Lbl">Total Repayment Amount</div>
                <div class="irStatVal" id="stBox4">$23,040.00</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="irGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> APR vs. APY (Effective Annual Rate)</h4>
            <ul class="irGuideList">
                <li><strong>Nominal APR:</strong> Stated annual interest rate before factoring in intra-year compounding.</li>
                <li><strong>Effective Annual Rate (APY / EAR):</strong> $\text{EAR} = (1 + \frac{r}{n})^n - 1$. Reflects true investment yields or debt cost after continuous periodic compounding.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabLoanRateBtn = document.getElementById('tabLoanRateBtn');
    const tabAprApyBtn = document.getElementById('tabAprApyBtn');
    const tabSimpleRateBtn = document.getElementById('tabSimpleRateBtn');

    const modeLoanRate = document.getElementById('modeLoanRate');
    const modeAprApy = document.getElementById('modeAprApy');
    const modeSimpleRate = document.getElementById('modeSimpleRate');

    const lrAmount = document.getElementById('lrAmount');
    const lrPayment = document.getElementById('lrPayment');
    const lrMonths = document.getElementById('lrMonths');

    const aaRate = document.getElementById('aaRate');
    const aaCompound = document.getElementById('aaCompound');

    const srPrincipal = document.getElementById('srPrincipal');
    const srInterest = document.getElementById('srInterest');
    const srYears = document.getElementById('srYears');

    const heroResLbl = document.getElementById('heroResLbl');
    const resIrBig = document.getElementById('resIrBig');
    const resSummary = document.getElementById('resSummary');

    const stBox1Lbl = document.getElementById('stBox1Lbl');
    const stBox1 = document.getElementById('stBox1');
    const stBox2Lbl = document.getElementById('stBox2Lbl');
    const stBox2 = document.getElementById('stBox2');
    const stBox3Lbl = document.getElementById('stBox3Lbl');
    const stBox3 = document.getElementById('stBox3');
    const stBox4Lbl = document.getElementById('stBox4Lbl');
    const stBox4 = document.getElementById('stBox4');

    let activeTab = 'loan';

    function setTab(tab) {
        activeTab = tab;
        [tabLoanRateBtn, tabAprApyBtn, tabSimpleRateBtn].forEach(b => b.classList.remove('active'));
        [modeLoanRate, modeAprApy, modeSimpleRate].forEach(m => m.style.display = 'none');

        if (tab === 'loan') {
            tabLoanRateBtn.classList.add('active');
            modeLoanRate.style.display = 'block';
            heroResLbl.textContent = 'Calculated Annual Interest Rate (APR)';
            stBox1Lbl.textContent = 'Monthly Interest Rate';
            stBox2Lbl.textContent = 'Effective Annual Rate (APY)';
            stBox3Lbl.textContent = 'Total Interest Paid';
            stBox4Lbl.textContent = 'Total Repayment Amount';
            calcLoanRate();
        } else if (tab === 'aprapy') {
            tabAprApyBtn.classList.add('active');
            modeAprApy.style.display = 'block';
            heroResLbl.textContent = 'Effective Annual Yield / Rate (APY / EAR)';
            stBox1Lbl.textContent = 'Nominal APR';
            stBox2Lbl.textContent = 'Periodic Rate';
            stBox3Lbl.textContent = 'Compounding Periods';
            stBox4Lbl.textContent = 'Annual Growth Factor';
            calcAprApy();
        } else if (tab === 'simple') {
            tabSimpleRateBtn.classList.add('active');
            modeSimpleRate.style.display = 'block';
            heroResLbl.textContent = 'Simple Annual Interest Rate';
            stBox1Lbl.textContent = 'Annual Interest Accrual';
            stBox2Lbl.textContent = 'Monthly Interest Accrual';
            stBox3Lbl.textContent = 'Total Interest Ratio';
            stBox4Lbl.textContent = 'Final Maturity Amount';
            calcSimpleRate();
        }
    }

    tabLoanRateBtn.onclick = () => setTab('loan');
    tabAprApyBtn.onclick = () => setTab('aprapy');
    tabSimpleRateBtn.onclick = () => setTab('simple');

    function fmt(n) {
        return '$' + n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    // Numerical solver for loan rate from payment, principal, and months
    function solveLoanRate(p, pmt, n) {
        if (pmt * n <= p) return 0;
        let rate = 0.1 / 12; // Initial guess: 10% annual
        for (let i = 0; i < 100; i++) {
            const pow = Math.pow(1 + rate, n);
            const f = p * rate * pow / (pow - 1) - pmt;
            const fPrime = p * (pow * (pow - 1) - rate * n * pow) / Math.pow(pow - 1, 2);
            const nextRate = rate - f / fPrime;
            if (Math.abs(nextRate - rate) < 1e-7) {
                return nextRate * 12 * 100;
            }
            rate = nextRate;
        }
        return rate * 12 * 100;
    }

    function calcLoanRate() {
        const p = parseFloat(lrAmount.value) || 0;
        const pmt = parseFloat(lrPayment.value) || 0;
        const n = Math.max(1, parseInt(lrMonths.value) || 1);

        const totalPaid = pmt * n;
        const totalInterest = Math.max(0, totalPaid - p);

        const apr = solveLoanRate(p, pmt, n);
        const monthlyRate = apr / 12;
        const apy = (Math.pow(1 + (apr / 100) / 12, 12) - 1) * 100;

        resIrBig.textContent = `${apr.toFixed(2)}% p.a.`;
        resSummary.textContent = `Total Interest Paid: ${fmt(totalInterest)} \u2022 Total Repaid: ${fmt(totalPaid)}`;

        stBox1.textContent = `${monthlyRate.toFixed(3)}% / mo`;
        stBox2.textContent = `${apy.toFixed(2)}%`;
        stBox3.textContent = fmt(totalInterest);
        stBox4.textContent = fmt(totalPaid);
    }

    function calcAprApy() {
        const apr = parseFloat(aaRate.value) || 0;
        const n = parseInt(aaCompound.value) || 12;

        const r = (apr / 100) / n;
        const apy = (Math.pow(1 + r, n) - 1) * 100;
        const growthFactor = 1 + (apy / 100);

        resIrBig.textContent = `${apy.toFixed(3)}% APY`;
        resSummary.textContent = `A nominal APR of ${apr.toFixed(2)}% compounded ${n}\u00d7/yr yields an effective ${apy.toFixed(3)}% APY`;

        stBox1.textContent = `${apr.toFixed(2)}%`;
        stBox2.textContent = `${(r * 100).toFixed(4)}% / period`;
        stBox3.textContent = `${n} times / year`;
        stBox4.textContent = `${growthFactor.toFixed(4)}\u00d7`;
    }

    function calcSimpleRate() {
        const p = parseFloat(srPrincipal.value) || 0;
        const interest = parseFloat(srInterest.value) || 0;
        const years = parseFloat(srYears.value) || 1;

        const rate = (p > 0 && years > 0) ? (interest / (p * years)) * 100 : 0;
        const yearly = years > 0 ? interest / years : 0;
        const monthly = yearly / 12;
        const totalAmount = p + interest;
        const ratio = p > 0 ? (interest / p) * 100 : 0;

        resIrBig.textContent = `${rate.toFixed(2)}% p.a.`;
        resSummary.textContent = `Principal of ${fmt(p)} earning ${fmt(interest)} over ${years} years yields ${rate.toFixed(2)}% simple rate`;

        stBox1.textContent = `${fmt(yearly)} / yr`;
        stBox2.textContent = `${fmt(monthly)} / mo`;
        stBox3.textContent = `${ratio.toFixed(2)}%`;
        stBox4.textContent = fmt(totalAmount);
    }

    [lrAmount, lrPayment, lrMonths].forEach(el => el.addEventListener('input', calcLoanRate));
    [aaRate, aaCompound].forEach(el => el.addEventListener('input', calcAprApy));
    [srPrincipal, srInterest, srYears].forEach(el => el.addEventListener('input', calcSimpleRate));

    calcLoanRate();
});
</script>
@endsection
