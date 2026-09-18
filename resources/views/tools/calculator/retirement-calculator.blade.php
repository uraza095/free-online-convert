@extends('layouts.app', ['title' => 'Retirement Calculator - Nest Egg, 4% Safe Withdrawal & FIRE Planner', 'platforms' => $platforms])

@section('content')
<style>
    .retCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .retCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .retCalcBadge {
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
    .retCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .retCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .retCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .retFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .retField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .retField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .retInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .retInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .retHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resRetBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .retStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .retStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .retStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .retStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .retTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .retTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .retTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .retTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .retGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .retGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="retCalcWrap">
    <div class="retCalcHeader">
        <div class="retCalcBadge"><i class="fas fa-umbrella-beach"></i> Nest Egg Accumulation &amp; Safe Withdrawal Planner</div>
        <h1 class="retCalcTitle">Retirement Calculator</h1>
        <p class="retCalcSub">Forecast your total retirement nest egg, evaluate 4% safe withdrawal monthly income, and model portfolio growth through your working years.</p>
    </div>

    <div class="retCalcCard">
        <!-- Form Inputs -->
        <div class="retFormGrid">
            <div class="retField">
                <label for="rcCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="rcCurrency" class="retInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="retField">
                <label for="rcCurrentAge"><i class="fas fa-user" style="color: #4f46e5;"></i> Current Age:</label>
                <input type="number" id="rcCurrentAge" class="retInput" value="30" min="16" max="100">
            </div>

            <div class="retField">
                <label for="rcRetireAge"><i class="fas fa-flag-checkered" style="color: #059669;"></i> Target Retirement Age:</label>
                <input type="number" id="rcRetireAge" class="retInput" value="65" min="18" max="100">
            </div>

            <div class="retField">
                <label for="rcCurrentSav"><i class="fas fa-wallet" style="color: #0284c7;"></i> Current Savings ($):</label>
                <input type="number" id="rcCurrentSav" class="retInput" value="25000" min="0" step="any">
            </div>

            <div class="retField">
                <label for="rcMonthlySav"><i class="fas fa-money-bill-transfer" style="color: #2563eb;"></i> Monthly Contribution ($):</label>
                <input type="number" id="rcMonthlySav" class="retInput" value="800" min="0" step="any">
            </div>

            <div class="retField">
                <label for="rcReturnRate"><i class="fas fa-percent" style="color: #10b981;"></i> Pre-Retirement Return (%):</label>
                <input type="number" id="rcReturnRate" class="retInput" value="8.0" min="0" max="40" step="any">
            </div>

            <div class="retField">
                <label for="rcInflation"><i class="fas fa-arrow-trend-down" style="color: #ea580c;"></i> Annual Inflation Rate (%):</label>
                <input type="number" id="rcInflation" class="retInput" value="2.5" min="0" max="20" step="any">
            </div>

            <div class="retField">
                <label for="rcSwr"><i class="fas fa-shield-halved" style="color: #ec4899;"></i> Safe Withdrawal Rate (%):</label>
                <input type="number" id="rcSwr" class="retInput" value="4.0" min="1" max="10" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_3216c4b4" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Retirement
            </button>
            <button type="button" id="btnResetTool_3216c4b4" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="retHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Nest Egg at Retirement</div>
            <div class="resRetBig" id="resRetBig">$2,038,450.20</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Monthly Safe Withdrawal: $6,794.83 / mo &bull; Inflation-Adjusted (Today's $): $859,045.10</div>
        </div>

        <!-- Metrics Grid -->
        <div class="retStatsGrid">
            <div class="retStatBox">
                <div class="retStatLbl">Monthly Retirement Income (SWR)</div>
                <div class="retStatVal" id="stMonthlyIncome" style="color: #059669;">$6,794.83 / mo</div>
            </div>
            <div class="retStatBox">
                <div class="retStatLbl">Total Compound Growth</div>
                <div class="retStatVal" id="stGrowth" style="color: #4f46e5;">$1,677,450.20</div>
            </div>
            <div class="retStatBox">
                <div class="retStatLbl">Total Out-of-Pocket Deposits</div>
                <div class="retStatVal" id="stDeposits" style="color: #ea580c;">$361,000.00</div>
            </div>
            <div class="retStatBox">
                <div class="retStatLbl">Years to Retirement</div>
                <div class="retStatVal" id="stYearsLeft">35 Years</div>
            </div>
        </div>

        <!-- Annual Growth Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #4f46e5;"></i> Pre-Retirement Wealth Accumulation Schedule:</div>
        <div class="retTableWrap">
            <table class="retTable">
                <thead>
                    <tr>
                        <th>Age</th>
                        <th>Start Balance</th>
                        <th>Annual Deposits</th>
                        <th>Investment Gains</th>
                        <th>End Balance</th>
                    </tr>
                </thead>
                <tbody id="retScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="retGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> The 4% Rule & Trinity Study</h4>
            <ul class="retGuideList">
                <li><strong>The 4% Safe Withdrawal Rule:</strong> Withdrawing $4\%$ of your portfolio in year one of retirement (adjusted for inflation thereafter) historically has a $95\%+$ success rate over a 30-year retirement.</li>
                <li><strong>Rule of 25:</strong> To find your target nest egg, multiply your desired annual retirement expenses by 25 (e.g. $\$80,000 \times 25 = \$2,000,000$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const rcCurrency = document.getElementById('rcCurrency');
    const rcCurrentAge = document.getElementById('rcCurrentAge');
    const rcRetireAge = document.getElementById('rcRetireAge');
    const rcCurrentSav = document.getElementById('rcCurrentSav');
    const rcMonthlySav = document.getElementById('rcMonthlySav');
    const rcReturnRate = document.getElementById('rcReturnRate');
    const rcInflation = document.getElementById('rcInflation');
    const rcSwr = document.getElementById('rcSwr');

    const resRetBig = document.getElementById('resRetBig');
    const resSummary = document.getElementById('resSummary');

    const stMonthlyIncome = document.getElementById('stMonthlyIncome');
    const stGrowth = document.getElementById('stGrowth');
    const stDeposits = document.getElementById('stDeposits');
    const stYearsLeft = document.getElementById('stYearsLeft');
    const retScheduleBody = document.getElementById('retScheduleBody');

    function fmt(n) {
        const c = rcCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const currentAge = parseInt(rcCurrentAge.value) || 30;
        const retireAge = parseInt(rcRetireAge.value) || 65;
        const yearsToRetire = Math.max(1, retireAge - currentAge);

        const currentSav = parseFloat(rcCurrentSav.value) || 0;
        const monthlySav = parseFloat(rcMonthlySav.value) || 0;
        const rate = (parseFloat(rcReturnRate.value) || 0) / 100;
        const inflation = (parseFloat(rcInflation.value) || 0) / 100;
        const swr = (parseFloat(rcSwr.value) || 4.0) / 100;

        retScheduleBody.innerHTML = '';

        let balance = currentSav;
        let totalDeposited = currentSav;
        let totalGains = 0;

        for (let yr = 1; yr <= yearsToRetire; yr++) {
            const age = currentAge + yr;
            const startBal = balance;
            const annualDep = monthlySav * 12;

            let yrGains = 0;
            for (let m = 1; m <= 12; m++) {
                const mGain = (balance + monthlySav) * (rate / 12);
                balance = balance + monthlySav + mGain;
                yrGains += mGain;
            }

            totalDeposited += annualDep;
            totalGains += yrGains;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>Age ${age}</strong></td>
                <td>${fmt(startBal)}</td>
                <td>${fmt(annualDep)}</td>
                <td style="color: #059669; font-weight: 700;">+${fmt(yrGains)}</td>
                <td style="font-weight: 800; color: #4f46e5;">${fmt(balance)}</td>
            `;
            retScheduleBody.appendChild(row);
        }

        const annualWithdrawal = balance * swr;
        const monthlyWithdrawal = annualWithdrawal / 12;
        const realPurchasingPower = balance / Math.pow(1 + inflation, yearsToRetire);

        resRetBig.textContent = fmt(balance);
        resSummary.textContent = `Monthly Safe Withdrawal: ${fmt(monthlyWithdrawal)} / mo \u2022 Inflation-Adjusted (Today's $): ${fmt(realPurchasingPower)}`;

        stMonthlyIncome.textContent = `${fmt(monthlyWithdrawal)} / mo`;
        stGrowth.textContent = fmt(totalGains);
        stDeposits.textContent = fmt(totalDeposited);
        stYearsLeft.textContent = `${yearsToRetire} Years`;
    }

    [rcCurrency, rcCurrentAge, rcRetireAge, rcCurrentSav, rcMonthlySav, rcReturnRate, rcInflation, rcSwr].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_3216c4b4');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_3216c4b4');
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

