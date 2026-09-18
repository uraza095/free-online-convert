@extends('layouts.app', ['title' => 'Simple Interest Calculator - Linear Growth & Reverse Solvers', 'platforms' => $platforms])

@section('content')
<style>
    .siCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .siCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .siCalcBadge {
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
    .siCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .siCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .siCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .siTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .siTabBtn {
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
    .siTabBtn.active {
        background: #f0f9ff;
        color: #0284c7;
    }

    /* Form Grids */
    .siFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .siField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .siField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .siInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .siInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .siHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSiBig {
        font-size: 42px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .siStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .siStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .siStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .siStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .siGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .siGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="siCalcWrap">
    <div class="siCalcHeader">
        <div class="siCalcBadge"><i class="fas fa-coins"></i> Linear Interest & Loan Accrual Engine</div>
        <h1 class="siCalcTitle">Simple Interest Calculator</h1>
        <p class="siCalcSub">Compute simple interest ($I = P \cdot r \cdot t$), calculate total repayment or maturity balance, and solve for principal, rate, or investment time.</p>
    </div>

    <div class="siCalcCard">
        <!-- Form Inputs -->
        <div class="siFormGrid">
            <div class="siField">
                <label for="siCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="siCurrency" class="siInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="siField">
                <label for="siPrincipal"><i class="fas fa-wallet" style="color: #0284c7;"></i> Principal Amount ($):</label>
                <input type="number" id="siPrincipal" class="siInput" value="5000.00" min="0" step="any">
            </div>

            <div class="siField">
                <label for="siRate"><i class="fas fa-percent" style="color: #10b981;"></i> Annual Interest Rate (%):</label>
                <input type="number" id="siRate" class="siInput" value="6.5" min="0" step="any">
            </div>

            <div class="siField">
                <label for="siTermValue"><i class="fas fa-calendar" style="color: #ec4899;"></i> Time Duration:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="siTermValue" class="siInput" value="3" min="0" step="any" style="flex: 1;">
                    <select id="siTermUnit" class="siInput" style="width: 110px;">
                        <option value="years" selected>Years</option>
                        <option value="months">Months</option>
                        <option value="days">Days</option>
                    </select>
                </div>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_6b739473" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Simple Interest
            </button>
            <button type="button" id="btnResetTool_6b739473" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="siHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Simple Interest Earned</div>
            <div class="resSiBig" id="resInterestBig">$975.00</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total Final Maturity Balance: $5,975.00 (Principal $5,000.00 + Interest $975.00)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="siStatsGrid">
            <div class="siStatBox">
                <div class="siStatLbl">Total Maturity Balance</div>
                <div class="siStatVal" id="stTotalBal" style="color: #0284c7;">$5,975.00</div>
            </div>
            <div class="siStatBox">
                <div class="siStatLbl">Annual Interest Accrual</div>
                <div class="siStatVal" id="stYearlyAccrual" style="color: #10b981;">$325.00 / yr</div>
            </div>
            <div class="siStatBox">
                <div class="siStatLbl">Monthly Interest Accrual</div>
                <div class="siStatVal" id="stMonthlyAccrual" style="color: #ea580c;">$27.08 / mo</div>
            </div>
            <div class="siStatBox">
                <div class="siStatLbl">Daily Interest Accrual</div>
                <div class="siStatVal" id="stDailyAccrual">$0.89 / day</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="siGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Simple Interest Formula</h4>
            <ul class="siGuideList">
                <li><strong>Formula:</strong> $I = P \times r \times t$, where $P = \text{Principal}$, $r = \text{Annual Interest Rate (decimal)}$, and $t = \text{Time in Years}$.</li>
                <li><strong>Maturity Balance:</strong> $A = P + I = P \times (1 + r \cdot t)$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const siCurrency = document.getElementById('siCurrency');
    const siPrincipal = document.getElementById('siPrincipal');
    const siRate = document.getElementById('siRate');
    const siTermValue = document.getElementById('siTermValue');
    const siTermUnit = document.getElementById('siTermUnit');

    const resInterestBig = document.getElementById('resInterestBig');
    const resSummary = document.getElementById('resSummary');

    const stTotalBal = document.getElementById('stTotalBal');
    const stYearlyAccrual = document.getElementById('stYearlyAccrual');
    const stMonthlyAccrual = document.getElementById('stMonthlyAccrual');
    const stDailyAccrual = document.getElementById('stDailyAccrual');

    function fmt(n) {
        const c = siCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const p = parseFloat(siPrincipal.value) || 0;
        const rate = (parseFloat(siRate.value) || 0) / 100;
        const termVal = parseFloat(siTermValue.value) || 0;
        const unit = siTermUnit.value;

        let tInYears = termVal;
        if (unit === 'months') tInYears = termVal / 12;
        else if (unit === 'days') tInYears = termVal / 365;

        const interest = p * rate * tInYears;
        const total = p + interest;

        const yearly = p * rate;
        const monthly = yearly / 12;
        const daily = yearly / 365;

        resInterestBig.textContent = fmt(interest);
        resSummary.textContent = `Total Final Maturity Balance: ${fmt(total)} (Principal ${fmt(p)} + Interest ${fmt(interest)})`;

        stTotalBal.textContent = fmt(total);
        stYearlyAccrual.textContent = `${fmt(yearly)} / yr`;
        stMonthlyAccrual.textContent = `${fmt(monthly)} / mo`;
        stDailyAccrual.textContent = `${fmt(daily)} / day`;
    }

    [siCurrency, siPrincipal, siRate, siTermValue, siTermUnit].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_6b739473');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_6b739473');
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
