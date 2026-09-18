@extends('layouts.app', ['title' => 'House Affordability Calculator - How Much House Can You Afford?', 'platforms' => $platforms])

@section('content')
<style>
    .affCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .affCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .affCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .affCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .affCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .affCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grid */
    .affFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .affField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .affField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .affInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .affInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .affHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resAffBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .affStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .affStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .affStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .affStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .affGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
    }
    .affGuideBox h3 {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
    }
    .affGuideBox p {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 12px;
    }
</style>

<div class="affCalcWrap">
    <div class="affCalcHeader">
        <div class="affCalcBadge">
            <i class="fas fa-home"></i>
            <span>Financial Calculators</span>
        </div>
        <h1 class="affCalcTitle">House Affordability Calculator</h1>
        <p class="affCalcSub">
            Determine how much home you can realistically afford based on your household income, recurring monthly debts, down payment, and conservative 28/36 debt-to-income (DTI) rules.
        </p>
    </div>

    <div class="affCalcCard">
        <div class="affFormGrid">
            <div class="affField">
                <label for="hCurrency"><i class="fas fa-coins"></i> Currency</label>
                <select id="hCurrency" class="affInput">
                    <option value="$" selected>USD ($)</option>
                    <option value="€">EUR (€)</option>
                    <option value="£">GBP (£)</option>
                    <option value="₹">INR (₹)</option>
                    <option value="C$">CAD (C$)</option>
                    <option value="A$">AUD (A$)</option>
                    <option value="¥">JPY (¥)</option>
                </select>
            </div>

            <div class="affField">
                <label for="hIncome"><i class="fas fa-money-bill-wave"></i> Annual Household Gross Income</label>
                <input type="number" id="hIncome" class="affInput" value="95000" min="10000" step="5000">
            </div>

            <div class="affField">
                <label for="hDownPayment"><i class="fas fa-sack-dollar"></i> Available Down Payment</label>
                <input type="number" id="hDownPayment" class="affInput" value="60000" min="0" step="5000">
            </div>

            <div class="affField">
                <label for="hDebts"><i class="fas fa-credit-card"></i> Monthly Debt Payments (Cards, Auto, Loans)</label>
                <input type="number" id="hDebts" class="affInput" value="500" min="0" step="50">
            </div>

            <div class="affField">
                <label for="hRate"><i class="fas fa-percent"></i> Mortgage Interest Rate (%)</label>
                <input type="number" id="hRate" class="affInput" value="6.5" min="1" max="25" step="0.1">
            </div>

            <div class="affField">
                <label for="hTerm"><i class="fas fa-calendar-alt"></i> Loan Term (Years)</label>
                <input type="number" id="hTerm" class="affInput" value="30" min="10" max="40" step="5">
            </div>

            <div class="affField">
                <label for="hTaxIns"><i class="fas fa-receipt"></i> Monthly Property Tax & Insurance ($)</label>
                <input type="number" id="hTaxIns" class="affInput" value="350" min="0" step="25">
            </div>

            <div class="affField">
                <label for="hDtiRule"><i class="fas fa-scale-balanced"></i> DTI Risk Profile</label>
                <select id="hDtiRule" class="affInput">
                    <option value="conservative" selected>Conservative (28% Front / 36% Back)</option>
                    <option value="moderate">Moderate (31% Front / 43% Back)</option>
                    <option value="aggressive">Aggressive (36% Front / 50% Back)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_ecf5ef23" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate House Affordability
            </button>
            <button type="button" id="btnResetTool_ecf5ef23" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="affHeroCard">
            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 4px;">
                Estimated Maximum Affordable Home Price
            </div>
            <div id="resAffBig" class="resAffBig">$375,400</div>
            <div id="resSummary" style="font-size: 14px; color: #cbd5e1;">
                Recommended Maximum Total Housing Payment: $2,216.67 / month
            </div>
        </div>

        <div class="affStatsGrid">
            <div class="affStatBox">
                <div class="affStatLbl">Max Total Monthly Housing</div>
                <div id="stMaxMonthly" class="affStatVal" style="color: #38bdf8;">$2,216.67</div>
            </div>
            <div class="affStatBox">
                <div class="affStatLbl">Max Principal & Interest (P&I)</div>
                <div id="stPiMonthly" class="affStatVal">$1,866.67</div>
            </div>
            <div class="affStatBox">
                <div class="affStatLbl">Maximum Loan Amount</div>
                <div id="stMaxLoan" class="affStatVal" style="color: #4f46e5;">$295,300</div>
            </div>
            <div class="affStatBox">
                <div class="affStatLbl">Front-End DTI Ratio</div>
                <div id="stFrontDti" class="affStatVal">28.0%</div>
            </div>
        </div>
    </div>

    <div class="affGuideBox">
        <h3>How Lenders Calculate Home Affordability</h3>
        <p>
            Mortgage underwriters evaluate prospective home buyers using standard <strong>Debt-to-Income (DTI)</strong> ratios:
        </p>
        <ul>
            <li><strong>Front-End DTI (Housing Ratio):</strong> The percentage of monthly gross income dedicated strictly toward housing expenses (principal, interest, property taxes, homeowner's insurance, and HOA dues). Conventional guidelines suggest keeping this under 28%.</li>
            <li><strong>Back-End DTI (Total Debt Ratio):</strong> The percentage of monthly gross income spent across all debt payments combined (housing expenses plus student loans, auto loans, minimum credit card payments, and child support). Lenders typically recommend 36% or less.</li>
        </ul>
        <p>
            <strong>Increasing Your Purchasing Power:</strong>
        </p>
        <p>
            Paying down high-interest revolving credit card or vehicle balances significantly frees up your back-end DTI, directly increasing the mortgage balance you qualify for without having to increase your gross salary.
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const hCurrency = document.getElementById('hCurrency');
    const hIncome = document.getElementById('hIncome');
    const hDownPayment = document.getElementById('hDownPayment');
    const hDebts = document.getElementById('hDebts');
    const hRate = document.getElementById('hRate');
    const hTerm = document.getElementById('hTerm');
    const hTaxIns = document.getElementById('hTaxIns');
    const hDtiRule = document.getElementById('hDtiRule');

    const resAffBig = document.getElementById('resAffBig');
    const resSummary = document.getElementById('resSummary');
    const stMaxMonthly = document.getElementById('stMaxMonthly');
    const stPiMonthly = document.getElementById('stPiMonthly');
    const stMaxLoan = document.getElementById('stMaxLoan');
    const stFrontDti = document.getElementById('stFrontDti');

    function fmt(val) {
        const cur = hCurrency.value || '$';
        return cur + Number(val).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 });
    }

    function calculate() {
        const annualInc = parseFloat(hIncome.value) || 0;
        const downPmt = parseFloat(hDownPayment.value) || 0;
        const monthlyDebts = parseFloat(hDebts.value) || 0;
        const ratePct = parseFloat(hRate.value) || 0;
        const termYears = parseFloat(hTerm.value) || 30;
        const taxIns = parseFloat(hTaxIns.value) || 0;
        const dtiProfile = hDtiRule.value;

        let frontMax = 0.28;
        let backMax = 0.36;

        if (dtiProfile === 'moderate') {
            frontMax = 0.31;
            backMax = 0.43;
        } else if (dtiProfile === 'aggressive') {
            frontMax = 0.36;
            backMax = 0.50;
        }

        const monthlyGross = annualInc / 12;
        if (monthlyGross <= 0) {
            resAffBig.textContent = fmt(0);
            resSummary.textContent = 'Please enter valid income details';
            stMaxMonthly.textContent = fmt(0);
            stPiMonthly.textContent = fmt(0);
            stMaxLoan.textContent = fmt(0);
            stFrontDti.textContent = '0.0%';
            return;
        }

        // Limit based on front DTI
        const maxHousingFront = monthlyGross * frontMax;

        // Limit based on back DTI
        const maxHousingBack = Math.max(0, (monthlyGross * backMax) - monthlyDebts);

        // Binding maximum monthly housing payment allowed
        const allowedHousingPayment = Math.min(maxHousingFront, maxHousingBack);

        // P&I portion available after taxes and insurance
        const availablePI = Math.max(0, allowedHousingPayment - taxIns);

        // Calculate max loan principal from available P&I payment
        const n = termYears * 12;
        const r = (ratePct / 100) / 12;

        let maxLoan = 0;
        if (r === 0) {
            maxLoan = availablePI * n;
        } else {
            const pow = Math.pow(1 + r, n);
            maxLoan = availablePI * (pow - 1) / (r * pow);
        }

        const maxHomePrice = maxLoan + downPmt;
        const actualFrontDti = ((allowedHousingPayment / monthlyGross) * 100).toFixed(1);

        resAffBig.textContent = fmt(maxHomePrice);
        resSummary.textContent = `Recommended Maximum Total Housing Payment: ${fmt(allowedHousingPayment)} / month`;

        stMaxMonthly.textContent = fmt(allowedHousingPayment);
        stPiMonthly.textContent = fmt(availablePI);
        stMaxLoan.textContent = fmt(maxLoan);
        stFrontDti.textContent = `${actualFrontDti}%`;
    }

    [hCurrency, hIncome, hDownPayment, hDebts, hRate, hTerm, hTaxIns, hDtiRule].forEach(el => el.addEventListener('input', calculate));
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_ecf5ef23');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_ecf5ef23');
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