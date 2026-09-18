@extends('layouts.app', ['title' => 'Mortgage Payoff Calculator - Calculate Early Payoff & Interest Savings', 'platforms' => $platforms])

@section('content')
<style>
    .mpayCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .mpayCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .mpayCalcBadge {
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
    .mpayCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .mpayCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .mpayCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grid */
    .mpayFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .mpayField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .mpayField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .mpayInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .mpayInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .mpayHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMpayBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .mpayStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .mpayStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .mpayStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .mpayStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Table */
    .mpayTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .mpayTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .mpayTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .mpayTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .mpayGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
    }
    .mpayGuideBox h3 {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
    }
    .mpayGuideBox p {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 12px;
    }
</style>

<div class="mpayCalcWrap">
    <div class="mpayCalcHeader">
        <div class="mpayCalcBadge">
            <i class="fas fa-calculator"></i>
            <span>Financial Calculators</span>
        </div>
        <h1 class="mpayCalcTitle">Mortgage Payoff Calculator</h1>
        <p class="mpayCalcSub">
            See how making additional principal payments on your home loan accelerates your payoff schedule and saves thousands of dollars in interest.
        </p>
    </div>

    <div class="mpayCalcCard">
        <div class="mpayFormGrid">
            <div class="mpayField">
                <label for="mCurrency"><i class="fas fa-coins"></i> Currency</label>
                <select id="mCurrency" class="mpayInput">
                    <option value="$" selected>USD ($)</option>
                    <option value="€">EUR (€)</option>
                    <option value="£">GBP (£)</option>
                    <option value="₹">INR (₹)</option>
                    <option value="C$">CAD (C$)</option>
                    <option value="A$">AUD (A$)</option>
                    <option value="¥">JPY (¥)</option>
                </select>
            </div>

            <div class="mpayField">
                <label for="mBalance"><i class="fas fa-house-chimney"></i> Current Mortgage Balance</label>
                <input type="number" id="mBalance" class="mpayInput" value="280000" min="1000" step="5000">
            </div>

            <div class="mpayField">
                <label for="mRate"><i class="fas fa-percent"></i> Interest Rate (%)</label>
                <input type="number" id="mRate" class="mpayInput" value="6.5" min="0" max="30" step="0.05">
            </div>

            <div class="mpayField">
                <label for="mYears"><i class="fas fa-calendar-alt"></i> Remaining Term (Years)</label>
                <input type="number" id="mYears" class="mpayInput" value="25" min="1" max="40" step="1">
            </div>

            <div class="mpayField">
                <label for="mExtraMonthly"><i class="fas fa-plus-circle"></i> Extra Monthly Payment</label>
                <input type="number" id="mExtraMonthly" class="mpayInput" value="250" min="0" step="25">
            </div>

            <div class="mpayField">
                <label for="mExtraYearly"><i class="fas fa-gift"></i> Extra Annual Lump-Sum</label>
                <input type="number" id="mExtraYearly" class="mpayInput" value="1000" min="0" step="250">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_f2ea1e47" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Mortgage Payoff
            </button>
            <button type="button" id="btnResetTool_f2ea1e47" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="mpayHeroCard">
            <div style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 4px;">
                Total Estimated Interest Savings
            </div>
            <div id="resInterestSaved" class="resMpayBig">$87,419.52</div>
            <div id="resSummary" style="font-size: 14px; color: #cbd5e1;">
                By paying extra, you will pay off your mortgage 7.4 years earlier!
            </div>
        </div>

        <div class="mpayStatsGrid">
            <div class="mpayStatBox">
                <div class="mpayStatLbl">New Payoff Time</div>
                <div id="stNewPayoff" class="mpayStatVal" style="color: #16a34a;">17.6 Years</div>
            </div>
            <div class="mpayStatBox">
                <div class="mpayStatLbl">Time Saved</div>
                <div id="stTimeSaved" class="mpayStatVal" style="color: #38bdf8;">7.4 Years</div>
            </div>
            <div class="mpayStatBox">
                <div class="mpayStatLbl">Total Interest Paid</div>
                <div id="stNewInterest" class="mpayStatVal" style="color: #ea580c;">$197,321.40</div>
            </div>
            <div class="mpayStatBox">
                <div class="mpayStatLbl">Baseline Interest (No Extra)</div>
                <div id="stBaseInterest" class="mpayStatVal">$284,740.92</div>
            </div>
        </div>

        <div style="margin-bottom: 12px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0;">Annual Payoff Progression Comparison</h3>
            <span style="font-size: 12.5px; color: #64748b;">Accelerated payoff vs regular schedule</span>
        </div>

        <div class="mpayTableWrap">
            <table class="mpayTable">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Standard Balance</th>
                        <th>Accelerated Balance</th>
                        <th>Cumulative Interest Saved</th>
                    </tr>
                </thead>
                <tbody id="mpayScheduleBody">
                </tbody>
            </table>
        </div>
    </div>

    <div class="mpayGuideBox">
        <h3>Why Extra Mortgage Payments Yield High Guaranteed Returns</h3>
        <p>
            When you make additional payments toward your mortgage principal, you effectively earn a risk-free, tax-exempt return equal to your mortgage interest rate.
        </p>
        <p>
            Because mortgage amortizations are front-loaded with interest, early principal prepayments drastically reduce the compounding interest charged on all remaining cycles.
        </p>
        <p>
            <strong>Strategies for Early Payoff:</strong>
        </p>
        <ul>
            <li><strong>Extra Monthly Payment:</strong> Adding even \$100 to \$300 each month shaves 3 to 7 years off a standard 30-year mortgage.</li>
            <li><strong>Annual Tax Refund / Bonus Prepayment:</strong> Applying annual bonuses or tax returns directly against the loan principal compounds savings over time.</li>
            <li><strong>Recasting:</strong> Once you make significant principal prepayments, some lenders let you recast your mortgage to permanently reduce future baseline monthly payments.</li>
        </ul>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const mCurrency = document.getElementById('mCurrency');
    const mBalance = document.getElementById('mBalance');
    const mRate = document.getElementById('mRate');
    const mYears = document.getElementById('mYears');
    const mExtraMonthly = document.getElementById('mExtraMonthly');
    const mExtraYearly = document.getElementById('mExtraYearly');

    const resInterestSaved = document.getElementById('resInterestSaved');
    const resSummary = document.getElementById('resSummary');
    const stNewPayoff = document.getElementById('stNewPayoff');
    const stTimeSaved = document.getElementById('stTimeSaved');
    const stNewInterest = document.getElementById('stNewInterest');
    const stBaseInterest = document.getElementById('stBaseInterest');
    const mpayScheduleBody = document.getElementById('mpayScheduleBody');

    function fmt(val) {
        const cur = mCurrency.value || '$';
        return cur + Number(val).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function calculate() {
        const principal = parseFloat(mBalance.value) || 0;
        const ratePct = parseFloat(mRate.value) || 0;
        const years = parseFloat(mYears.value) || 0;
        const extraM = Math.max(0, parseFloat(mExtraMonthly.value) || 0);
        const extraY = Math.max(0, parseFloat(mExtraYearly.value) || 0);

        const totalPlannedMonths = Math.round(years * 12);
        if (principal <= 0 || totalPlannedMonths <= 0) {
            resInterestSaved.textContent = fmt(0);
            resSummary.textContent = 'Please enter valid mortgage terms';
            stNewPayoff.textContent = '0 Years';
            stTimeSaved.textContent = '0 Years';
            stNewInterest.textContent = fmt(0);
            stBaseInterest.textContent = fmt(0);
            mpayScheduleBody.innerHTML = '';
            return;
        }

        const r = (ratePct / 100) / 12;
        let baseMonthly = 0;
        if (r === 0) {
            baseMonthly = principal / totalPlannedMonths;
        } else {
            const pow = Math.pow(1 + r, totalPlannedMonths);
            baseMonthly = (principal * r * pow) / (pow - 1);
        }

        const baseTotalInterest = (baseMonthly * totalPlannedMonths) - principal;

        // Simulate standard vs accelerated
        let stdBal = principal;
        let stdInterestPaid = 0;

        let accBal = principal;
        let accInterestPaid = 0;
        let accMonths = 0;

        const maxM = 600;
        const yearlyData = [];

        for (let m = 1; m <= maxM; m++) {
            // Standard
            if (stdBal > 0) {
                const sInt = stdBal * r;
                let sPrin = baseMonthly - sInt;
                if (sPrin > stdBal) sPrin = stdBal;
                stdBal -= sPrin;
                stdInterestPaid += sInt;
            }

            // Accelerated
            if (accBal > 0) {
                accMonths++;
                const aInt = accBal * r;
                let aPrin = (baseMonthly - aInt) + extraM;
                if (m % 12 === 0) {
                    aPrin += extraY;
                }
                if (aPrin > accBal) aPrin = accBal;
                accBal -= aPrin;
                accInterestPaid += aInt;
            }

            if (m % 12 === 0 || (accBal <= 0.01 && stdBal <= 0.01) || m === totalPlannedMonths) {
                const yr = Math.ceil(m / 12);
                if (!yearlyData.find(d => d.year === yr)) {
                    yearlyData.push({
                        year: yr,
                        stdBal: Math.max(0, stdBal),
                        accBal: Math.max(0, accBal),
                        savedSoFar: Math.max(0, stdInterestPaid - accInterestPaid)
                    });
                }
            }

            if (stdBal <= 0.01 && accBal <= 0.01) break;
        }

        const interestSaved = Math.max(0, baseTotalInterest - accInterestPaid);
        const monthsSaved = Math.max(0, totalPlannedMonths - accMonths);
        const yearsSaved = (monthsSaved / 12).toFixed(1);
        const newYears = (accMonths / 12).toFixed(1);

        resInterestSaved.textContent = fmt(interestSaved);
        resSummary.textContent = `By paying extra, you will pay off your mortgage ${yearsSaved} years earlier (${monthsSaved} months saved)!`;

        stNewPayoff.textContent = `${newYears} Years (${accMonths} mos)`;
        stTimeSaved.textContent = `${yearsSaved} Years`;
        stNewInterest.textContent = fmt(accInterestPaid);
        stBaseInterest.textContent = fmt(baseTotalInterest);

        mpayScheduleBody.innerHTML = '';
        yearlyData.forEach(row => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>Year ${row.year}</strong></td>
                <td>${fmt(row.stdBal)}</td>
                <td style="color: #4f46e5; font-weight: 700;">${fmt(row.accBal)}</td>
                <td style="color: #16a34a; font-weight: 700;">${fmt(row.savedSoFar)}</td>
            `;
            mpayScheduleBody.appendChild(tr);
        });
    }

    [mCurrency, mBalance, mRate, mYears, mExtraMonthly, mExtraYearly].forEach(el => el.addEventListener('input', calculate));
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_f2ea1e47');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_f2ea1e47');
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