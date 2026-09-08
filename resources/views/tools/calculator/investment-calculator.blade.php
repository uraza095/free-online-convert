@extends('layouts.app', ['title' => 'Investment Calculator - Future Portfolio Growth & Asset Allocation', 'platforms' => $platforms])

@section('content')
<style>
    .invCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .invCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .invCalcBadge {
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
    .invCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .invCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .invCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .invTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .invTabBtn {
        background: none;
        border: none;
        font-size: 13px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .invTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .invFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .invField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .invField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .invInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .invInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .invHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resInvBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .invStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .invStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .invStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .invStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .invTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .invTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .invTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .invTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .invGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .invGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="invCalcWrap">
    <div class="invCalcHeader">
        <div class="invCalcBadge"><i class="fas fa-chart-pie"></i> Long-Term Portfolio Growth & Compound Returns</div>
        <h1 class="invCalcTitle">Investment Calculator</h1>
        <p class="invCalcSub">Estimate future investment returns, evaluate periodic contributions, adjust for purchasing power inflation, and compare historical asset benchmarks.</p>
    </div>

    <div class="invCalcCard">
        <!-- Asset Class Benchmark Tabs -->
        <div class="invTabs">
            <button type="button" class="invTabBtn active" data-rate="10.0"><i class="fas fa-chart-line"></i> S&amp;P 500 Index (10.0%)</button>
            <button type="button" class="invTabBtn" data-rate="8.0"><i class="fas fa-building"></i> Real Estate REITs (8.0%)</button>
            <button type="button" class="invTabBtn" data-rate="7.0"><i class="fas fa-scale-balanced"></i> 60/40 Balanced Portfolio (7.0%)</button>
            <button type="button" class="invTabBtn" data-rate="4.5"><i class="fas fa-vault"></i> High-Yield Savings / Bonds (4.5%)</button>
        </div>

        <!-- Form Inputs -->
        <div class="invFormGrid">
            <div class="invField">
                <label for="invCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="invCurrency" class="invInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="invField">
                <label for="invPrincipal"><i class="fas fa-wallet" style="color: #059669;"></i> Initial Investment ($):</label>
                <input type="number" id="invPrincipal" class="invInput" value="10000" min="0" step="any">
            </div>

            <div class="invField">
                <label for="invMonthly"><i class="fas fa-money-bill-transfer" style="color: #2563eb;"></i> Monthly Contribution ($):</label>
                <input type="number" id="invMonthly" class="invInput" value="500" min="0" step="any">
            </div>

            <div class="invField">
                <label for="invRate"><i class="fas fa-percent" style="color: #10b981;"></i> Expected Annual Return (%):</label>
                <input type="number" id="invRate" class="invInput" value="10.0" min="0" max="100" step="any">
            </div>

            <div class="invField">
                <label for="invYears"><i class="fas fa-calendar" style="color: #ec4899;"></i> Time Horizon (Years):</label>
                <input type="number" id="invYears" class="invInput" value="20" min="1" max="100">
            </div>

            <div class="invField">
                <label for="invInflation"><i class="fas fa-arrow-trend-down" style="color: #ea580c;"></i> Annual Inflation Rate (%):</label>
                <input type="number" id="invInflation" class="invInput" value="2.5" min="0" max="20" step="any">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="invHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Future Nominal Value</div>
            <div class="resInvBig" id="resInvBig">$431,234.50</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total Capital Gains: $301,234.50 &bull; Total Contributed: $130,000.00</div>
        </div>

        <!-- Metrics Grid -->
        <div class="invStatsGrid">
            <div class="invStatBox">
                <div class="invStatLbl">Total Capital Gains (Interest)</div>
                <div class="invStatVal" id="stTotalGains" style="color: #059669;">$301,234.50</div>
            </div>
            <div class="invStatBox">
                <div class="invStatLbl">Total Principal Invested</div>
                <div class="invStatVal" id="stTotalInvested" style="color: #4f46e5;">$130,000.00</div>
            </div>
            <div class="invStatBox">
                <div class="invStatLbl">Inflation-Adjusted Value (Today's $)</div>
                <div class="invStatVal" id="stRealValue" style="color: #2563eb;">$263,172.00</div>
            </div>
            <div class="invStatBox">
                <div class="invStatLbl">Wealth Growth Multiplier</div>
                <div class="invStatVal" id="stWealthMult">3.3172&times;</div>
            </div>
        </div>

        <!-- Annual Growth Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> Annual Portfolio Accumulation Schedule:</div>
        <div class="invTableWrap">
            <table class="invTable">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Start Balance</th>
                        <th>Annual Deposits</th>
                        <th>Investment Gains</th>
                        <th>End Balance</th>
                    </tr>
                </thead>
                <tbody id="invScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="invGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Real vs. Nominal Returns</h4>
            <ul class="invGuideList">
                <li><strong>Nominal Portfolio Value:</strong> The raw future dollar balance before adjusting for the loss of purchasing power over time.</li>
                <li><strong>Real Purchasing Power:</strong> $\text{Real Value} = \frac{\text{Nominal Value}}{(1 + \text{Inflation})^t}$. Demonstrates what that future sum can actually buy in today's money.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const invCurrency = document.getElementById('invCurrency');
    const invPrincipal = document.getElementById('invPrincipal');
    const invMonthly = document.getElementById('invMonthly');
    const invRate = document.getElementById('invRate');
    const invYears = document.getElementById('invYears');
    const invInflation = document.getElementById('invInflation');
    const invTabBtns = document.querySelectorAll('.invTabBtn');

    const resInvBig = document.getElementById('resInvBig');
    const resSummary = document.getElementById('resSummary');

    const stTotalGains = document.getElementById('stTotalGains');
    const stTotalInvested = document.getElementById('stTotalInvested');
    const stRealValue = document.getElementById('stRealValue');
    const stWealthMult = document.getElementById('stWealthMult');
    const invScheduleBody = document.getElementById('invScheduleBody');

    function fmt(n) {
        const c = invCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const p = parseFloat(invPrincipal.value) || 0;
        const pmt = parseFloat(invMonthly.value) || 0;
        const rate = (parseFloat(invRate.value) || 0) / 100;
        const years = Math.max(1, parseInt(invYears.value) || 1);
        const inflation = (parseFloat(invInflation.value) || 0) / 100;

        invScheduleBody.innerHTML = '';

        let currentBalance = p;
        let cumulativeDeposits = p;
        let cumulativeInterest = 0;

        for (let yr = 1; yr <= years; yr++) {
            const startBal = currentBalance;
            const annualDep = pmt * 12;

            let yrInterest = 0;
            for (let m = 1; m <= 12; m++) {
                const interestMonth = (currentBalance + pmt) * (rate / 12);
                currentBalance = currentBalance + pmt + interestMonth;
                yrInterest += interestMonth;
            }

            cumulativeDeposits += annualDep;
            cumulativeInterest += yrInterest;

            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>Year ${yr}</strong></td>
                <td>${fmt(startBal)}</td>
                <td>${fmt(annualDep)}</td>
                <td style="color: #059669; font-weight: 700;">+${fmt(yrInterest)}</td>
                <td style="font-weight: 800; color: #4f46e5;">${fmt(currentBalance)}</td>
            `;
            invScheduleBody.appendChild(row);
        }

        const realPurchasingPower = currentBalance / Math.pow(1 + inflation, years);
        const wealthMult = cumulativeDeposits > 0 ? (currentBalance / cumulativeDeposits) : 1;

        resInvBig.textContent = fmt(currentBalance);
        resSummary.textContent = `Total Capital Gains: ${fmt(cumulativeInterest)} \u2022 Total Contributed: ${fmt(cumulativeDeposits)}`;

        stTotalGains.textContent = fmt(cumulativeInterest);
        stTotalInvested.textContent = fmt(cumulativeDeposits);
        stRealValue.textContent = fmt(realPurchasingPower);
        stWealthMult.textContent = `${wealthMult.toFixed(4)}\u00d7`;
    }

    invTabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            invTabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            invRate.value = this.getAttribute('data-rate');
            calculate();
        });
    });

    [invCurrency, invPrincipal, invMonthly, invRate, invYears, invInflation].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
