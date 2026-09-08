@extends('layouts.app', ['title' => 'Savings Calculator - Compound Savings Growth & Goal Planner', 'platforms' => $platforms])

@section('content')
<style>
    .savCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .savCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .savCalcBadge {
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
    .savCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .savCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .savCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .savTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .savTabBtn {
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
    .savTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .savFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .savField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .savField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .savInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .savInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .savHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSavBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .savStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .savStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .savStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .savStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .savTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .savTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .savTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .savTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .savGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .savGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="savCalcWrap">
    <div class="savCalcHeader">
        <div class="savCalcBadge"><i class="fas fa-piggy-bank"></i> High-Yield Savings & Goal Target Planner</div>
        <h1 class="savCalcTitle">Savings Calculator</h1>
        <p class="savCalcSub">Model high-yield savings account (HYSA) compound interest with recurring deposits or calculate how much you need to save to hit a financial target.</p>
    </div>

    <div class="savCalcCard">
        <!-- Tabs -->
        <div class="savTabs">
            <button type="button" class="savTabBtn active" id="tabGrowBtn"><i class="fas fa-chart-line"></i> Grow My Savings (Future Balance)</button>
            <button type="button" class="savTabBtn" id="tabGoalBtn"><i class="fas fa-bullseye"></i> Savings Goal Target (Required Deposits)</button>
        </div>

        <!-- Mode 1: Grow Savings -->
        <div id="modeGrow">
            <div class="savFormGrid">
                <div class="savField">
                    <label for="svCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                    <select id="svCurrency" class="savInput">
                        <option value="$" selected>$ USD / CAD / AUD</option>
                        <option value="€">€ EUR (Euro)</option>
                        <option value="£">£ GBP (Pound)</option>
                        <option value="¥">¥ JPY / CNY</option>
                        <option value="₹">₹ INR (Rupee)</option>
                    </select>
                </div>

                <div class="savField">
                    <label for="svPrincipal"><i class="fas fa-wallet" style="color: #059669;"></i> Initial Deposit ($):</label>
                    <input type="number" id="svPrincipal" class="savInput" value="5000" min="0" step="any">
                </div>

                <div class="savField">
                    <label for="svDeposit"><i class="fas fa-money-bill-transfer" style="color: #2563eb;"></i> Recurring Deposit ($):</label>
                    <input type="number" id="svDeposit" class="savInput" value="300" min="0" step="any">
                </div>

                <div class="savField">
                    <label for="svFreq"><i class="fas fa-arrows-rotate" style="color: #ec4899;"></i> Deposit Frequency:</label>
                    <select id="svFreq" class="savInput">
                        <option value="12" selected>Monthly (12x/yr)</option>
                        <option value="26">Bi-Weekly (26x/yr)</option>
                        <option value="52">Weekly (52x/yr)</option>
                        <option value="1">Annually (1x/yr)</option>
                    </select>
                </div>

                <div class="savField">
                    <label for="svApy"><i class="fas fa-percent" style="color: #10b981;"></i> Annual APY / Interest Rate (%):</label>
                    <input type="number" id="svApy" class="savInput" value="4.75" min="0" max="50" step="any">
                </div>

                <div class="savField">
                    <label for="svYears"><i class="fas fa-calendar" style="color: #64748b;"></i> Duration (Years):</label>
                    <input type="number" id="svYears" class="savInput" value="5" min="1" max="50">
                </div>
            </div>
        </div>

        <!-- Mode 2: Savings Goal -->
        <div id="modeGoal" style="display: none;">
            <div class="savFormGrid">
                <div class="savField">
                    <label for="sgCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                    <select id="sgCurrency" class="savInput">
                        <option value="$" selected>$ USD / CAD / AUD</option>
                        <option value="€">€ EUR (Euro)</option>
                        <option value="£">£ GBP (Pound)</option>
                        <option value="¥">¥ JPY / CNY</option>
                        <option value="₹">₹ INR (Rupee)</option>
                    </select>
                </div>

                <div class="savField">
                    <label for="sgTarget"><i class="fas fa-bullseye" style="color: #059669;"></i> Target Savings Goal ($):</label>
                    <input type="number" id="sgTarget" class="savInput" value="50000" min="0" step="any">
                </div>

                <div class="savField">
                    <label for="sgPrincipal"><i class="fas fa-wallet" style="color: #2563eb;"></i> Starting Balance ($):</label>
                    <input type="number" id="sgPrincipal" class="savInput" value="5000" min="0" step="any">
                </div>

                <div class="savField">
                    <label for="sgApy"><i class="fas fa-percent" style="color: #10b981;"></i> Annual APY (%):</label>
                    <input type="number" id="sgApy" class="savInput" value="4.5" min="0" max="50" step="any">
                </div>

                <div class="savField">
                    <label for="sgYears"><i class="fas fa-calendar" style="color: #ec4899;"></i> Time Horizon (Years):</label>
                    <input type="number" id="sgYears" class="savInput" value="3" min="1" max="50">
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="savHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroSavLbl">Total Future Savings Balance</div>
            <div class="resSavBig" id="resSavBig">$26,145.80</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total Interest Earned: $3,145.80 &bull; Total Deposited: $23,000.00</div>
        </div>

        <!-- Metrics Grid -->
        <div class="savStatsGrid">
            <div class="savStatBox">
                <div class="savStatLbl" id="stBox1Lbl">Total Compound Interest</div>
                <div class="savStatVal" id="stBox1" style="color: #059669;">$3,145.80</div>
            </div>
            <div class="savStatBox">
                <div class="savStatLbl" id="stBox2Lbl">Total Principal Deposited</div>
                <div class="savStatVal" id="stBox2" style="color: #4f46e5;">$23,000.00</div>
            </div>
            <div class="savStatBox">
                <div class="savStatLbl" id="stBox3Lbl">Interest Share of Balance</div>
                <div class="savStatVal" id="stBox3" style="color: #ea580c;">12.03%</div>
            </div>
            <div class="savStatBox">
                <div class="savStatLbl" id="stBox4Lbl">Daily Interest Rate (Accrual)</div>
                <div class="savStatVal" id="stBox4">$3.40 / day</div>
            </div>
        </div>

        <!-- Annual Growth Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> Annual Savings Balance Accumulation:</div>
        <div class="savTableWrap">
            <table class="savTable">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Start Balance</th>
                        <th>Annual Deposits</th>
                        <th>Interest Earned</th>
                        <th>End Balance</th>
                    </tr>
                </thead>
                <tbody id="savScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="savGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> High-Yield Savings Account (HYSA) Compounding</h4>
            <ul class="savGuideList">
                <li><strong>Daily Compounding:</strong> Most top-tier HYSAs calculate interest daily and credit it to your balance monthly.</li>
                <li><strong>APY vs. APR:</strong> Annual Percentage Yield (APY) reflects the true annual return earned including compounding interest.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabGrowBtn = document.getElementById('tabGrowBtn');
    const tabGoalBtn = document.getElementById('tabGoalBtn');
    const modeGrow = document.getElementById('modeGrow');
    const modeGoal = document.getElementById('modeGoal');

    const svCurrency = document.getElementById('svCurrency');
    const svPrincipal = document.getElementById('svPrincipal');
    const svDeposit = document.getElementById('svDeposit');
    const svFreq = document.getElementById('svFreq');
    const svApy = document.getElementById('svApy');
    const svYears = document.getElementById('svYears');

    const sgCurrency = document.getElementById('sgCurrency');
    const sgTarget = document.getElementById('sgTarget');
    const sgPrincipal = document.getElementById('sgPrincipal');
    const sgApy = document.getElementById('sgApy');
    const sgYears = document.getElementById('sgYears');

    const heroSavLbl = document.getElementById('heroSavLbl');
    const resSavBig = document.getElementById('resSavBig');
    const resSummary = document.getElementById('resSummary');

    const stBox1Lbl = document.getElementById('stBox1Lbl');
    const stBox1 = document.getElementById('stBox1');
    const stBox2Lbl = document.getElementById('stBox2Lbl');
    const stBox2 = document.getElementById('stBox2');
    const stBox3Lbl = document.getElementById('stBox3Lbl');
    const stBox3 = document.getElementById('stBox3');
    const stBox4Lbl = document.getElementById('stBox4Lbl');
    const stBox4 = document.getElementById('stBox4');
    const savScheduleBody = document.getElementById('savScheduleBody');

    let activeTab = 'grow';

    function setTab(tab) {
        activeTab = tab;
        [tabGrowBtn, tabGoalBtn].forEach(b => b.classList.remove('active'));
        [modeGrow, modeGoal].forEach(m => m.style.display = 'none');

        if (tab === 'grow') {
            tabGrowBtn.classList.add('active');
            modeGrow.style.display = 'block';
            heroSavLbl.textContent = 'Total Future Savings Balance';
            stBox1Lbl.textContent = 'Total Compound Interest';
            stBox2Lbl.textContent = 'Total Principal Deposited';
            stBox3Lbl.textContent = 'Interest Share of Balance';
            stBox4Lbl.textContent = 'Ending Daily Interest';
            calcGrow();
        } else {
            tabGoalBtn.classList.add('active');
            modeGoal.style.display = 'block';
            heroSavLbl.textContent = 'Required Monthly Savings Deposit';
            stBox1Lbl.textContent = 'Total Principal You Deposit';
            stBox2Lbl.textContent = 'Interest Contributed by Bank';
            stBox3Lbl.textContent = 'Total Target Achieved';
            stBox4Lbl.textContent = 'Weekly Equivalent Deposit';
            calcGoal();
        }
    }

    tabGrowBtn.onclick = () => setTab('grow');
    tabGoalBtn.onclick = () => setTab('goal');

    function fmt(n, curr) {
        const c = curr || svCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calcGrow() {
        const c = svCurrency.value;
        const p = parseFloat(svPrincipal.value) || 0;
        const dep = parseFloat(svDeposit.value) || 0;
        const freq = parseInt(svFreq.value) || 12;
        const apy = (parseFloat(svApy.value) || 0) / 100;
        const years = Math.max(1, parseInt(svYears.value) || 1);

        savScheduleBody.innerHTML = '';

        let balance = p;
        let totalDeposited = p;
        let totalInterest = 0;

        for (let yr = 1; yr <= years; yr++) {
            const startBal = balance;
            const yrDeposits = dep * freq;

            let yrInterest = 0;
            const rPerPeriod = apy / freq;

            for (let period = 1; period <= freq; period++) {
                balance += dep;
                const periodInt = balance * rPerPeriod;
                balance += periodInt;
                yrInterest += periodInt;
            }

            totalDeposited += yrDeposits;
            totalInterest += yrInterest;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>Year ${yr}</strong></td>
                <td>${fmt(startBal, c)}</td>
                <td>${fmt(yrDeposits, c)}</td>
                <td style="color: #059669; font-weight: 700;">+${fmt(yrInterest, c)}</td>
                <td style="font-weight: 800; color: #4f46e5;">${fmt(balance, c)}</td>
            `;
            savScheduleBody.appendChild(row);
        }

        const intShare = balance > 0 ? (totalInterest / balance) * 100 : 0;
        const endDailyInt = (balance * apy) / 365;

        resSavBig.textContent = fmt(balance, c);
        resSummary.textContent = `Total Interest Earned: ${fmt(totalInterest, c)} \u2022 Total Deposited: ${fmt(totalDeposited, c)}`;

        stBox1.textContent = fmt(totalInterest, c);
        stBox2.textContent = fmt(totalDeposited, c);
        stBox3.textContent = `${intShare.toFixed(2)}%`;
        stBox4.textContent = `${fmt(endDailyInt, c)} / day`;
    }

    function calcGoal() {
        const c = sgCurrency.value;
        const target = parseFloat(sgTarget.value) || 0;
        const p = parseFloat(sgPrincipal.value) || 0;
        const apy = (parseFloat(sgApy.value) || 0) / 100;
        const years = Math.max(1, parseInt(sgYears.value) || 1);

        const totalMonths = years * 12;
        const r = apy / 12;

        const fvOfPrincipal = p * Math.pow(1 + r, totalMonths);
        const neededFromDeposits = Math.max(0, target - fvOfPrincipal);

        let monthlyDeposit = 0;
        if (r === 0) {
            monthlyDeposit = neededFromDeposits / totalMonths;
        } else {
            const pow = Math.pow(1 + r, totalMonths);
            monthlyDeposit = (neededFromDeposits * r) / (pow - 1);
        }

        const totalUserDeposits = p + (monthlyDeposit * totalMonths);
        const bankInterest = Math.max(0, target - totalUserDeposits);
        const weeklyEq = (monthlyDeposit * 12) / 52;

        resSavBig.textContent = `${fmt(monthlyDeposit, c)} / mo`;
        resSummary.textContent = `Save ${fmt(monthlyDeposit, c)} every month for ${years} years to reach your ${fmt(target, c)} goal`;

        stBox1.textContent = fmt(totalUserDeposits, c);
        stBox2.textContent = fmt(bankInterest, c);
        stBox3.textContent = fmt(target, c);
        stBox4.textContent = `${fmt(weeklyEq, c)} / wk`;

        // Amortization Schedule for Goal
        savScheduleBody.innerHTML = '';
        let balance = p;
        for (let yr = 1; yr <= years; yr++) {
            const startBal = balance;
            const yrDeposits = monthlyDeposit * 12;
            let yrInterest = 0;

            for (let m = 1; m <= 12; m++) {
                balance += monthlyDeposit;
                const mInt = balance * r;
                balance += mInt;
                yrInterest += mInt;
            }

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>Year ${yr}</strong></td>
                <td>${fmt(startBal, c)}</td>
                <td>${fmt(yrDeposits, c)}</td>
                <td style="color: #059669; font-weight: 700;">+${fmt(yrInterest, c)}</td>
                <td style="font-weight: 800; color: #4f46e5;">${fmt(balance, c)}</td>
            `;
            savScheduleBody.appendChild(row);
        }
    }

    [svCurrency, svPrincipal, svDeposit, svFreq, svApy, svYears].forEach(el => el.addEventListener('input', calcGrow));
    [sgCurrency, sgTarget, sgPrincipal, sgApy, sgYears].forEach(el => el.addEventListener('input', calcGoal));

    calcGrow();
});
</script>
@endsection
