@extends('layouts.app', ['title' => 'Mortgage Calculator - PITI Monthly Payments & Amortization Schedule', 'platforms' => $platforms])

@section('content')
<style>
    .mortCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .mortCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .mortCalcBadge {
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
    .mortCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .mortCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .mortCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .mortFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .mortField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .mortField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .mortInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .mortInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .mortHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMortBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .mortStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .mortStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .mortStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .mortStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* PITI Breakdown */
    .pitiGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 24px;
    }
    .pitiBox {
        text-align: center;
    }
    .pitiLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .pitiVal {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .mortTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .mortTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .mortTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .mortTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .mortGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .mortGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="mortCalcWrap">
    <div class="mortCalcHeader">
        <div class="mortCalcBadge"><i class="fas fa-house-chimney"></i> Real Estate Financing, PITI & Amortization Engine</div>
        <h1 class="mortCalcTitle">Mortgage Calculator</h1>
        <p class="mortCalcSub">Estimate monthly mortgage payments including principal, interest, property taxes, homeowner's insurance, and HOA dues.</p>
    </div>

    <div class="mortCalcCard">
        <!-- Form Inputs -->
        <div class="mortFormGrid">
            <div class="mortField">
                <label for="mCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="mCurrency" class="mortInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="mortField">
                <label for="mPrice"><i class="fas fa-house" style="color: #059669;"></i> Home Purchase Price ($):</label>
                <input type="number" id="mPrice" class="mortInput" value="400000" min="0" step="any">
            </div>

            <div class="mortField">
                <label for="mDownVal"><i class="fas fa-wallet" style="color: #2563eb;"></i> Down Payment:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="mDownVal" class="mortInput" value="20" min="0" step="any" style="flex: 1;">
                    <select id="mDownType" class="mortInput" style="width: 80px;">
                        <option value="pct" selected>%</option>
                        <option value="amt">$</option>
                    </select>
                </div>
            </div>

            <div class="mortField">
                <label for="mRate"><i class="fas fa-percent" style="color: #10b981;"></i> Interest Rate (%):</label>
                <input type="number" id="mRate" class="mortInput" value="6.75" min="0" step="any">
            </div>

            <div class="mortField">
                <label for="mYears"><i class="fas fa-calendar" style="color: #ec4899;"></i> Loan Term:</label>
                <select id="mYears" class="mortInput">
                    <option value="30" selected>30 Years (360 Months)</option>
                    <option value="20">20 Years (240 Months)</option>
                    <option value="15">15 Years (180 Months)</option>
                    <option value="10">10 Years (120 Months)</option>
                </select>
            </div>

            <div class="mortField">
                <label for="mTax"><i class="fas fa-receipt" style="color: #ea580c;"></i> Annual Property Tax ($):</label>
                <input type="number" id="mTax" class="mortInput" value="4800" min="0" step="any">
            </div>

            <div class="mortField">
                <label for="mIns"><i class="fas fa-shield-halved" style="color: #0284c7;"></i> Annual Home Insurance ($):</label>
                <input type="number" id="mIns" class="mortInput" value="1200" min="0" step="any">
            </div>

            <div class="mortField">
                <label for="mHoa"><i class="fas fa-building" style="color: #64748b;"></i> Monthly HOA / PMI ($):</label>
                <input type="number" id="mHoa" class="mortInput" value="0" min="0" step="any">
            </div>
        </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnCalcMortgage" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Monthly Payment
            </button>
            <button type="button" id="btnResetMortgage" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>

        <!-- Hero Result Card -->
        <div class="mortHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Monthly Payment (PITI)</div>
            <div class="resMortBig" id="resPitiBig">$2,575.64 / mo</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Principal & Interest: $2,075.64 &bull; Taxes & Insurance: $500.00 / mo</div>
        </div>

        <!-- PITI Breakdown Bar -->
        <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-chart-pie" style="color: #059669;"></i> Monthly PITI Breakdown:</div>
        <div class="pitiGrid">
            <div class="pitiBox">
                <div class="pitiLbl">Principal &amp; Interest</div>
                <div class="pitiVal" id="pitiPI" style="color: #059669;">$2,075.64</div>
            </div>
            <div class="pitiBox">
                <div class="pitiLbl">Property Tax</div>
                <div class="pitiVal" id="pitiTax" style="color: #ea580c;">$400.00</div>
            </div>
            <div class="pitiBox">
                <div class="pitiLbl">Home Insurance</div>
                <div class="pitiVal" id="pitiIns" style="color: #0284c7;">$100.00</div>
            </div>
            <div class="pitiBox">
                <div class="pitiLbl">HOA / PMI</div>
                <div class="pitiVal" id="pitiHoa" style="color: #64748b;">$0.00</div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="mortStatsGrid">
            <div class="mortStatBox">
                <div class="mortStatLbl">Total Loan Amount</div>
                <div class="mortStatVal" id="stLoanAmount" style="color: #059669;">$320,000.00</div>
            </div>
            <div class="mortStatBox">
                <div class="mortStatLbl">Down Payment</div>
                <div class="mortStatVal" id="stDownPayment">$80,000.00</div>
            </div>
            <div class="mortStatBox">
                <div class="mortStatLbl">Total Lifetime Interest</div>
                <div class="mortStatVal" id="stTotalInterest" style="color: #ea580c;">$427,230.40</div>
            </div>
            <div class="mortStatBox">
                <div class="mortStatLbl">Total Lifetime Mortgage Cost</div>
                <div class="mortStatVal" id="stTotalCost" style="color: #2563eb;">$747,230.40</div>
            </div>
        </div>

        <!-- Annual Amortization Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> Annual Mortgage Amortization Schedule:</div>
        <div class="mortTableWrap">
            <table class="mortTable">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Annual Principal</th>
                        <th>Annual Interest</th>
                        <th>Total Paid</th>
                        <th>Ending Balance</th>
                    </tr>
                </thead>
                <tbody id="mortScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="mortGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> What is PITI?</h4>
            <ul class="mortGuideList">
                <li><strong>PITI:</strong> Stands for Principal, Interest, Taxes, and Insurance. Lenders assess PITI against your monthly gross income when determining mortgage affordability.</li>
                <li><strong>Down Payment & PMI:</strong> Putting down less than $20\%$ typically requires Private Mortgage Insurance (PMI) until your loan-to-value ratio reaches $80\%$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mCurrency = document.getElementById('mCurrency');
    const mPrice = document.getElementById('mPrice');
    const mDownVal = document.getElementById('mDownVal');
    const mDownType = document.getElementById('mDownType');
    const mRate = document.getElementById('mRate');
    const mYears = document.getElementById('mYears');
    const mTax = document.getElementById('mTax');
    const mIns = document.getElementById('mIns');
    const mHoa = document.getElementById('mHoa');

    const resPitiBig = document.getElementById('resPitiBig');
    const resSummary = document.getElementById('resSummary');

    const pitiPI = document.getElementById('pitiPI');
    const pitiTax = document.getElementById('pitiTax');
    const pitiIns = document.getElementById('pitiIns');
    const pitiHoa = document.getElementById('pitiHoa');

    const stLoanAmount = document.getElementById('stLoanAmount');
    const stDownPayment = document.getElementById('stDownPayment');
    const stTotalInterest = document.getElementById('stTotalInterest');
    const stTotalCost = document.getElementById('stTotalCost');
    const mortScheduleBody = document.getElementById('mortScheduleBody');

    function fmt(n) {
        const c = mCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const price = parseFloat(mPrice.value) || 0;
        const downVal = parseFloat(mDownVal.value) || 0;
        const downType = mDownType.value;
        const ratePct = parseFloat(mRate.value) || 0;
        const years = Math.max(1, parseInt(mYears.value) || 30);
        const annualTax = parseFloat(mTax.value) || 0;
        const annualIns = parseFloat(mIns.value) || 0;
        const monthlyHoa = parseFloat(mHoa.value) || 0;

        let downPayment = downType === 'pct' ? price * (downVal / 100) : downVal;
        if (downPayment > price) downPayment = price;
        const principal = Math.max(0, price - downPayment);

        const totalMonths = years * 12;
        const r = (ratePct / 100) / 12;

        let monthlyPI = 0;
        if (r === 0) {
            monthlyPI = totalMonths > 0 ? principal / totalMonths : 0;
        } else {
            const pow = Math.pow(1 + r, totalMonths);
            monthlyPI = (principal * r * pow) / (pow - 1);
        }

        const monthlyTax = annualTax / 12;
        const monthlyIns = annualIns / 12;
        const totalPITI = monthlyPI + monthlyTax + monthlyIns + monthlyHoa;

        // Simulate annual amortization
        let balance = principal;
        let totalInterestPaid = 0;
        mortScheduleBody.innerHTML = '';

        for (let yr = 1; yr <= years; yr++) {
            let yrPrincipal = 0;
            let yrInterest = 0;

            for (let m = 1; m <= 12; m++) {
                if (balance <= 0.001) break;
                const mInterest = balance * r;
                let mPrincipal = monthlyPI - mInterest;
                if (mPrincipal > balance) mPrincipal = balance;

                balance -= mPrincipal;
                yrPrincipal += mPrincipal;
                yrInterest += mInterest;
            }

            totalInterestPaid += yrInterest;
            const yrPaid = yrPrincipal + yrInterest;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>Year ${yr}</strong></td>
                <td style="color: #059669;">${fmt(yrPrincipal)}</td>
                <td style="color: #ea580c;">${fmt(yrInterest)}</td>
                <td>${fmt(yrPaid)}</td>
                <td style="font-weight: 700;">${fmt(Math.max(0, balance))}</td>
            `;
            mortScheduleBody.appendChild(row);
        }

        const totalCost = principal + totalInterestPaid;

        resPitiBig.textContent = `${fmt(totalPITI)} / mo`;
        resSummary.textContent = `Principal & Interest: ${fmt(monthlyPI)} \u2022 Taxes & Insurance: ${fmt(monthlyTax + monthlyIns + monthlyHoa)} / mo`;

        pitiPI.textContent = fmt(monthlyPI);
        pitiTax.textContent = fmt(monthlyTax);
        pitiIns.textContent = fmt(monthlyIns);
        pitiHoa.textContent = fmt(monthlyHoa);

        stLoanAmount.textContent = fmt(principal);
        stDownPayment.textContent = `${fmt(downPayment)} (${((downPayment / (price || 1)) * 100).toFixed(1)}%)`;
        stTotalInterest.textContent = fmt(totalInterestPaid);
        stTotalCost.textContent = fmt(totalCost);
    }

    [mCurrency, mPrice, mDownVal, mDownType, mRate, mYears, mTax, mIns, mHoa].forEach(el => el.addEventListener('input', calculate));

    const btnCalc = document.getElementById('btnCalcMortgage');
    if (btnCalc) {
        btnCalc.addEventListener('click', calculate);
    }
    const btnReset = document.getElementById('btnResetMortgage');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            mPrice.value = 400000;
            mDownVal.value = 20;
            mDownType.value = 'pct';
            mRate.value = 6.75;
            mYears.value = 30;
            mTax.value = 4800;
            mIns.value = 1200;
            mHoa.value = 0;
            calculate();
        });
    }

    calculate();
});
</script>
@endsection
