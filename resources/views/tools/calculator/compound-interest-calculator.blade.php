@extends('layouts.app', ['title' => 'Compound Interest Calculator - Future Value & Growth Schedule', 'platforms' => $platforms])

@section('content')
<style>
    .ciCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ciCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ciCalcBadge {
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
    .ciCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ciCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ciCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .ciFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .ciField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ciField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .ciInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .ciInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .ciHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resCiBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .ciStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .ciStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .ciStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .ciStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .ciTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .ciTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .ciTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .ciTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .ciGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ciGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ciCalcWrap">
    <div class="ciCalcHeader">
        <div class="ciCalcBadge"><i class="fas fa-chart-line"></i> Wealth Accumulation & Exponential Growth Engine</div>
        <h1 class="ciCalcTitle">Compound Interest Calculator</h1>
        <p class="ciCalcSub">Forecast future portfolio value, calculate interest earned over time with periodic monthly contributions, and inspect annual compound schedules.</p>
    </div>

    <div class="ciCalcCard">
        <!-- Form Inputs -->
        <div class="ciFormGrid">
            <div class="ciField">
                <label for="ciCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="ciCurrency" class="ciInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="ciField">
                <label for="ciPrincipal"><i class="fas fa-wallet" style="color: #4f46e5;"></i> Initial Principal ($):</label>
                <input type="number" id="ciPrincipal" class="ciInput" value="10000" min="0" step="any">
            </div>

            <div class="ciField">
                <label for="ciMonthly"><i class="fas fa-money-bill-transfer" style="color: #10b981;"></i> Monthly Contribution ($):</label>
                <input type="number" id="ciMonthly" class="ciInput" value="300" min="0" step="any">
            </div>

            <div class="ciField">
                <label for="ciRate"><i class="fas fa-percent" style="color: #2563eb;"></i> Annual Interest Rate (%):</label>
                <input type="number" id="ciRate" class="ciInput" value="7.5" min="0" max="100" step="any">
            </div>

            <div class="ciField">
                <label for="ciYears"><i class="fas fa-calendar" style="color: #ec4899;"></i> Investment Horizon (Years):</label>
                <input type="number" id="ciYears" class="ciInput" value="10" min="1" max="100">
            </div>

            <div class="ciField">
                <label for="ciCompound"><i class="fas fa-arrows-rotate" style="color: #0284c7;"></i> Compounding Frequency:</label>
                <select id="ciCompound" class="ciInput">
                    <option value="12" selected>Monthly (12x/year)</option>
                    <option value="365">Daily (365x/year)</option>
                    <option value="4">Quarterly (4x/year)</option>
                    <option value="2">Semi-Annually (2x/year)</option>
                    <option value="1">Annually (1x/year)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_b1035428" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Compound Interest
            </button>
            <button type="button" id="btnResetTool_b1035428" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="ciHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Future Investment Balance</div>
            <div class="resCiBig" id="resFutureValBig">$74,013.25</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total Interest Earned: $28,013.25 &bull; Total Principal Contributed: $46,000.00</div>
        </div>

        <!-- Metrics Grid -->
        <div class="ciStatsGrid">
            <div class="ciStatBox">
                <div class="ciStatLbl">Total Interest Earned</div>
                <div class="ciStatVal" id="stTotalInterest" style="color: #10b981;">$28,013.25</div>
            </div>
            <div class="ciStatBox">
                <div class="ciStatLbl">Total Deposits (Principal)</div>
                <div class="ciStatVal" id="stTotalDeposits" style="color: #4f46e5;">$46,000.00</div>
            </div>
            <div class="ciStatBox">
                <div class="ciStatLbl">Interest / Principal Ratio</div>
                <div class="ciStatVal" id="stInterestRatio" style="color: #ea580c;">60.90%</div>
            </div>
            <div class="ciStatBox">
                <div class="ciStatLbl">Total Growth Multiplier</div>
                <div class="ciStatVal" id="stGrowthMult">1.6090&times;</div>
            </div>
        </div>

        <!-- Annual Growth Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #4f46e5;"></i> Annual Compound Growth Schedule:</div>
        <div class="ciTableWrap">
            <table class="ciTable">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Start Balance</th>
                        <th>Annual Deposits</th>
                        <th>Interest Earned</th>
                        <th>End Balance</th>
                    </tr>
                </thead>
                <tbody id="ciScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="ciGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Compound Interest Formula</h4>
            <ul class="ciGuideList">
                <li><strong>Formula:</strong> $A = P \times (1 + \frac{r}{n})^{nt} + PMT \times \frac{(1 + \frac{r}{n})^{nt} - 1}{\frac{r}{n}}$.</li>
                <li><strong>Where:</strong> $P = \text{Principal}$, $r = \text{Annual Rate}$, $n = \text{Compoundings/Year}$, $t = \text{Years}$, and $PMT = \text{Periodic Contribution}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ciCurrency = document.getElementById('ciCurrency');
    const ciPrincipal = document.getElementById('ciPrincipal');
    const ciMonthly = document.getElementById('ciMonthly');
    const ciRate = document.getElementById('ciRate');
    const ciYears = document.getElementById('ciYears');
    const ciCompound = document.getElementById('ciCompound');

    const resFutureValBig = document.getElementById('resFutureValBig');
    const resSummary = document.getElementById('resSummary');

    const stTotalInterest = document.getElementById('stTotalInterest');
    const stTotalDeposits = document.getElementById('stTotalDeposits');
    const stInterestRatio = document.getElementById('stInterestRatio');
    const stGrowthMult = document.getElementById('stGrowthMult');
    const ciScheduleBody = document.getElementById('ciScheduleBody');

    function fmt(n) {
        const c = ciCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const p = parseFloat(ciPrincipal.value) || 0;
        const pmt = parseFloat(ciMonthly.value) || 0;
        const rate = (parseFloat(ciRate.value) || 0) / 100;
        const years = Math.max(1, parseInt(ciYears.value) || 1);
        const n = parseInt(ciCompound.value) || 12;

        ciScheduleBody.innerHTML = '';

        let currentBalance = p;
        let cumulativeDeposits = p;
        let cumulativeInterest = 0;

        for (let yr = 1; yr <= years; yr++) {
            const startBal = currentBalance;
            const annualDep = pmt * 12;

            // Monthly compounding simulation for precision with monthly deposits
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
                <td style="color: #10b981; font-weight: 700;">+${fmt(yrInterest)}</td>
                <td style="font-weight: 800; color: #4f46e5;">${fmt(currentBalance)}</td>
            `;
            ciScheduleBody.appendChild(row);
        }

        const totalGrowthMult = cumulativeDeposits > 0 ? (currentBalance / cumulativeDeposits) : 1;
        const interestRatio = cumulativeDeposits > 0 ? (cumulativeInterest / cumulativeDeposits) * 100 : 0;

        resFutureValBig.textContent = fmt(currentBalance);
        resSummary.textContent = `Total Interest Earned: ${fmt(cumulativeInterest)} \u2022 Total Principal Contributed: ${fmt(cumulativeDeposits)}`;

        stTotalInterest.textContent = fmt(cumulativeInterest);
        stTotalDeposits.textContent = fmt(cumulativeDeposits);
        stInterestRatio.textContent = `${interestRatio.toFixed(2)}%`;
        stGrowthMult.textContent = `${totalGrowthMult.toFixed(4)}\u00d7`;
    }

    [ciCurrency, ciPrincipal, ciMonthly, ciRate, ciYears, ciCompound].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_b1035428');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_b1035428');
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
