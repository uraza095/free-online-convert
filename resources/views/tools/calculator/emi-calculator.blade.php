@extends('layouts.app', ['title' => 'EMI Calculator - Equated Monthly Installment & Amortization Schedule', 'platforms' => $platforms])

@section('content')
<style>
    .emiCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .emiCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .emiCalcBadge {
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
    .emiCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .emiCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .emiCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .emiTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .emiTabBtn {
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
    .emiTabBtn.active {
        background: #eef2ff;
        color: #4f46e5;
    }

    /* Form Grids */
    .emiFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .emiField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .emiField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .emiInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .emiInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .emiHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resEmiBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .emiStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .emiStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .emiStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .emiStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .emiTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
        max-height: 380px;
    }
    .emiTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .emiTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .emiTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .emiGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .emiGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="emiCalcWrap">
    <div class="emiCalcHeader">
        <div class="emiCalcBadge"><i class="fas fa-calculator"></i> Equated Monthly Installment (EMI) & Loan Amortization</div>
        <h1 class="emiCalcTitle">EMI Calculator</h1>
        <p class="emiCalcSub">Calculate monthly loan repayments (EMI), total interest payable, and annual amortization schedules for Home, Car, and Personal loans.</p>
    </div>

    <div class="emiCalcCard">
        <!-- Preset Tabs -->
        <div class="emiTabs">
            <button type="button" class="emiTabBtn active" data-amt="2500000" data-rate="8.5" data-yr="20"><i class="fas fa-house"></i> Home Loan</button>
            <button type="button" class="emiTabBtn" data-amt="800000" data-rate="9.2" data-yr="5"><i class="fas fa-car"></i> Car / Auto Loan</button>
            <button type="button" class="emiTabBtn" data-amt="500000" data-rate="12.5" data-yr="3"><i class="fas fa-user"></i> Personal Loan</button>
            <button type="button" class="emiTabBtn" data-amt="1500000" data-rate="10.0" data-yr="7"><i class="fas fa-graduation-cap"></i> Education Loan</button>
        </div>

        <!-- Form Inputs -->
        <div class="emiFormGrid">
            <div class="emiField">
                <label for="emiCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="emiCurrency" class="emiInput">
                    <option value="₹" selected>₹ INR (Rupee)</option>
                    <option value="$">$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="AED ">AED (Dirham)</option>
                </select>
            </div>

            <div class="emiField">
                <label for="emiAmount"><i class="fas fa-wallet" style="color: #4f46e5;"></i> Loan Principal Amount:</label>
                <input type="number" id="emiAmount" class="emiInput" value="2500000" min="0" step="any">
            </div>

            <div class="emiField">
                <label for="emiRate"><i class="fas fa-percent" style="color: #10b981;"></i> Interest Rate (% p.a.):</label>
                <input type="number" id="emiRate" class="emiInput" value="8.5" min="0" step="any">
            </div>

            <div class="emiField">
                <label for="emiTenure"><i class="fas fa-calendar" style="color: #ec4899;"></i> Loan Tenure:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="emiTenure" class="emiInput" value="20" min="1" step="any" style="flex: 1;">
                    <select id="emiTenureUnit" class="emiInput" style="width: 100px;">
                        <option value="years" selected>Years</option>
                        <option value="months">Months</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="emiHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Monthly Loan EMI</div>
            <div class="resEmiBig" id="resEmiBig">₹21,696 / mo</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total Interest Payable: ₹27,06,948 &bull; Total Payment: ₹52,06,948</div>
        </div>

        <!-- Metrics Grid -->
        <div class="emiStatsGrid">
            <div class="emiStatBox">
                <div class="emiStatLbl">Principal Loan Amount</div>
                <div class="emiStatVal" id="stPrincipal" style="color: #4f46e5;">₹25,00,000</div>
            </div>
            <div class="emiStatBox">
                <div class="emiStatLbl">Total Interest Payable</div>
                <div class="emiStatVal" id="stTotalInterest" style="color: #ea580c;">₹27,06,948</div>
            </div>
            <div class="emiStatBox">
                <div class="emiStatLbl">Total Amount Payable</div>
                <div class="emiStatVal" id="stTotalPayment" style="color: #059669;">₹52,06,948</div>
            </div>
            <div class="emiStatBox">
                <div class="emiStatLbl">Interest / Principal Ratio</div>
                <div class="emiStatVal" id="stRatio" style="color: #2563eb;">51.99%</div>
            </div>
        </div>

        <!-- Annual Amortization Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #4f46e5;"></i> Annual Amortization Repayment Schedule:</div>
        <div class="emiTableWrap">
            <table class="emiTable">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Principal Paid</th>
                        <th>Interest Paid</th>
                        <th>Total Payment (EMI)</th>
                        <th>Outstanding Balance</th>
                    </tr>
                </thead>
                <tbody id="emiScheduleBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="emiGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Mathematical EMI Formula</h4>
            <ul class="emiGuideList">
                <li><strong>EMI Formula:</strong> $E = P \cdot r \cdot \frac{(1+r)^n}{(1+r)^n - 1}$, where $P = \text{Principal Loan Amount}$, $r = \frac{\text{Annual Interest Rate}}{12 \times 100}$, and $n = \text{Total Months}$.</li>
                <li><strong>Interest Reduction:</strong> In early loan years, the majority of your monthly EMI pays interest. Over time, the principal share increases exponentially.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const emiCurrency = document.getElementById('emiCurrency');
    const emiAmount = document.getElementById('emiAmount');
    const emiRate = document.getElementById('emiRate');
    const emiTenure = document.getElementById('emiTenure');
    const emiTenureUnit = document.getElementById('emiTenureUnit');
    const emiTabBtns = document.querySelectorAll('.emiTabBtn');

    const resEmiBig = document.getElementById('resEmiBig');
    const resSummary = document.getElementById('resSummary');

    const stPrincipal = document.getElementById('stPrincipal');
    const stTotalInterest = document.getElementById('stTotalInterest');
    const stTotalPayment = document.getElementById('stTotalPayment');
    const stRatio = document.getElementById('stRatio');
    const emiScheduleBody = document.getElementById('emiScheduleBody');

    function fmt(n) {
        const c = emiCurrency.value;
        return `${c}${Math.round(n).toLocaleString()}`;
    }

    function calculate() {
        const principal = parseFloat(emiAmount.value) || 0;
        const ratePct = parseFloat(emiRate.value) || 0;
        const tenureVal = parseFloat(emiTenure.value) || 0;
        const unit = emiTenureUnit.value;

        const totalMonths = Math.max(1, Math.round(unit === 'years' ? tenureVal * 12 : tenureVal));
        const r = (ratePct / 100) / 12;

        let monthlyEmi = 0;
        if (r === 0) {
            monthlyEmi = principal / totalMonths;
        } else {
            const pow = Math.pow(1 + r, totalMonths);
            monthlyEmi = (principal * r * pow) / (pow - 1);
        }

        const totalPayment = monthlyEmi * totalMonths;
        const totalInterest = Math.max(0, totalPayment - principal);
        const interestRatio = totalPayment > 0 ? (totalInterest / totalPayment) * 100 : 0;

        resEmiBig.textContent = `${fmt(monthlyEmi)} / mo`;
        resSummary.textContent = `Total Interest Payable: ${fmt(totalInterest)} \u2022 Total Payment: ${fmt(totalPayment)}`;

        stPrincipal.textContent = fmt(principal);
        stTotalInterest.textContent = fmt(totalInterest);
        stTotalPayment.textContent = fmt(totalPayment);
        stRatio.textContent = `${interestRatio.toFixed(2)}%`;

        // Amortization Schedule by Year
        let balance = principal;
        const numYears = Math.ceil(totalMonths / 12);
        emiScheduleBody.innerHTML = '';

        for (let yr = 1; yr <= numYears; yr++) {
            let yrPrincipal = 0;
            let yrInterest = 0;

            for (let m = 1; m <= 12; m++) {
                if (balance <= 0.001) break;
                const mInterest = balance * r;
                let mPrincipal = monthlyEmi - mInterest;
                if (mPrincipal > balance) mPrincipal = balance;

                balance -= mPrincipal;
                yrPrincipal += mPrincipal;
                yrInterest += mInterest;
            }

            const yrPaid = yrPrincipal + yrInterest;
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>Year ${yr}</strong></td>
                <td style="color: #4f46e5; font-weight: 700;">${fmt(yrPrincipal)}</td>
                <td style="color: #ea580c;">${fmt(yrInterest)}</td>
                <td>${fmt(yrPaid)}</td>
                <td style="font-weight: 800;">${fmt(Math.max(0, balance))}</td>
            `;
            emiScheduleBody.appendChild(row);
        }
    }

    emiTabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            emiTabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            emiAmount.value = this.getAttribute('data-amt');
            emiRate.value = this.getAttribute('data-rate');
            emiTenure.value = this.getAttribute('data-yr');
            emiTenureUnit.value = 'years';
            calculate();
        });
    });

    [emiCurrency, emiAmount, emiRate, emiTenure, emiTenureUnit].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
