@extends('layouts.app', ['title' => 'Net Salary Calculator - Take-Home Pay & Payroll Deductions', 'platforms' => $platforms])

@section('content')
<style>
    .netSalCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .netSalCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .netSalCalcBadge {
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
    .netSalCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .netSalCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .netSalCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .netSalFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .netSalField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .netSalField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .netSalInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .netSalInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .netSalHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resNetSalBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .netSalStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .netSalStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .netSalStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .netSalStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .netSalTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .netSalTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .netSalTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .netSalTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .netSalGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .netSalGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="netSalCalcWrap">
    <div class="netSalCalcHeader">
        <div class="netSalCalcBadge"><i class="fas fa-hand-holding-dollar"></i> Net Paycheck &amp; Payroll Deductions Engine</div>
        <h1 class="netSalCalcTitle">Net Salary Calculator</h1>
        <p class="netSalCalcSub">Calculate your true take-home pay after federal &amp; state income taxes, FICA, healthcare benefits, and retirement deductions.</p>
    </div>

    <div class="netSalCalcCard">
        <!-- Form Inputs -->
        <div class="netSalFormGrid">
            <div class="netSalField">
                <label for="nsCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="nsCurrency" class="netSalInput">
                    <option value="$" selected>$ USD / CAD / AUD</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="netSalField">
                <label for="nsGross"><i class="fas fa-wallet" style="color: #059669;"></i> Gross Salary Amount:</label>
                <input type="number" id="nsGross" class="netSalInput" value="80000" min="0" step="any">
            </div>

            <div class="netSalField">
                <label for="nsFreq"><i class="fas fa-clock" style="color: #2563eb;"></i> Pay Period:</label>
                <select id="nsFreq" class="netSalInput">
                    <option value="annual" selected>Annual (Per Year)</option>
                    <option value="monthly">Monthly (Per Month)</option>
                    <option value="biweekly">Bi-Weekly (Every 2 Weeks)</option>
                    <option value="weekly">Weekly</option>
                </select>
            </div>

            <div class="netSalField">
                <label for="nsFedTax"><i class="fas fa-landmark" style="color: #dc2626;"></i> Federal Income Tax (%):</label>
                <input type="number" id="nsFedTax" class="netSalInput" value="12.0" min="0" max="60" step="any">
            </div>

            <div class="netSalField">
                <label for="nsStateTax"><i class="fas fa-map-pin" style="color: #ea580c;"></i> State / Local Tax (%):</label>
                <input type="number" id="nsStateTax" class="netSalInput" value="5.0" min="0" max="30" step="any">
            </div>

            <div class="netSalField">
                <label for="nsFicaTax"><i class="fas fa-users-gear" style="color: #4f46e5;"></i> FICA (Social Security &amp; Medicare %):</label>
                <input type="number" id="nsFicaTax" class="netSalInput" value="7.65" min="0" max="25" step="any">
            </div>

            <div class="netSalField">
                <label for="nsRetirement"><i class="fas fa-piggy-bank" style="color: #0284c7;"></i> 401(k) / Pension (%):</label>
                <input type="number" id="nsRetirement" class="netSalInput" value="5.0" min="0" max="50" step="any">
            </div>

            <div class="netSalField">
                <label for="nsHealth"><i class="fas fa-heart-pulse" style="color: #ec4899;"></i> Health / Benefits ($/mo):</label>
                <input type="number" id="nsHealth" class="netSalInput" value="250" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_2dc2f26e" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Net Salary
            </button>
            <button type="button" id="btnResetTool_2dc2f26e" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="netSalHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Net Take-Home Pay (Annual)</div>
            <div class="resNetSalBig" id="resNetSalBig">$53,280.00 / yr</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Monthly Take-Home: $4,440.00 &bull; Total Deductions: $26,720.00 (33.40% of gross)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="netSalStatsGrid">
            <div class="netSalStatBox">
                <div class="netSalStatLbl">Monthly Take-Home (Net)</div>
                <div class="netSalStatVal" id="stMonthlyNet" style="color: #059669;">$4,440.00</div>
            </div>
            <div class="netSalStatBox">
                <div class="netSalStatLbl">Bi-Weekly Paycheck (Net)</div>
                <div class="netSalStatVal" id="stBiWeeklyNet" style="color: #4f46e5;">$2,049.23</div>
            </div>
            <div class="netSalStatBox">
                <div class="netSalStatLbl">Total Annual Taxes</div>
                <div class="netSalStatVal" id="stTotalTaxes" style="color: #dc2626;">$19,720.00</div>
            </div>
            <div class="netSalStatBox">
                <div class="netSalStatLbl">Retirement &amp; Benefits</div>
                <div class="netSalStatVal" id="stBenefits" style="color: #ea580c;">$7,000.00</div>
            </div>
        </div>

        <!-- Itemized Deductions Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> Payroll Breakdown &amp; Take-Home Schedule:</div>
        <div class="netSalTableWrap">
            <table class="netSalTable">
                <thead>
                    <tr>
                        <th>Frequency</th>
                        <th>Gross Pay</th>
                        <th>Taxes (Fed + State + FICA)</th>
                        <th>Benefits &amp; 401(k)</th>
                        <th>Net Take-Home Pay</th>
                    </tr>
                </thead>
                <tbody id="netSalTableBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="netSalGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Understanding Gross vs. Net Pay</h4>
            <ul class="netSalGuideList">
                <li><strong>Gross Pay:</strong> The total agreed salary before any withholdings or payroll deductions.</li>
                <li><strong>Net Take-Home Pay:</strong> The actual liquid cash deposited into your bank account after all mandatory statutory taxes and voluntary benefit deductions.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nsCurrency = document.getElementById('nsCurrency');
    const nsGross = document.getElementById('nsGross');
    const nsFreq = document.getElementById('nsFreq');
    const nsFedTax = document.getElementById('nsFedTax');
    const nsStateTax = document.getElementById('nsStateTax');
    const nsFicaTax = document.getElementById('nsFicaTax');
    const nsRetirement = document.getElementById('nsRetirement');
    const nsHealth = document.getElementById('nsHealth');

    const resNetSalBig = document.getElementById('resNetSalBig');
    const resSummary = document.getElementById('resSummary');

    const stMonthlyNet = document.getElementById('stMonthlyNet');
    const stBiWeeklyNet = document.getElementById('stBiWeeklyNet');
    const stTotalTaxes = document.getElementById('stTotalTaxes');
    const stBenefits = document.getElementById('stBenefits');
    const netSalTableBody = document.getElementById('netSalTableBody');

    function fmt(n) {
        const c = nsCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const rawAmt = parseFloat(nsGross.value) || 0;
        const freq = nsFreq.value;

        let annualGross = rawAmt;
        if (freq === 'monthly') annualGross = rawAmt * 12;
        else if (freq === 'biweekly') annualGross = rawAmt * 26;
        else if (freq === 'weekly') annualGross = rawAmt * 52;

        const fedPct = (parseFloat(nsFedTax.value) || 0) / 100;
        const statePct = (parseFloat(nsStateTax.value) || 0) / 100;
        const ficaPct = (parseFloat(nsFicaTax.value) || 0) / 100;
        const retPct = (parseFloat(nsRetirement.value) || 0) / 100;
        const healthMonthly = parseFloat(nsHealth.value) || 0;
        const healthAnnual = healthMonthly * 12;

        const fedTax = annualGross * fedPct;
        const stateTax = annualGross * statePct;
        const ficaTax = annualGross * ficaPct;
        const totalTax = fedTax + stateTax + ficaTax;

        const retDeduction = annualGross * retPct;
        const totalBenefits = retDeduction + healthAnnual;

        const totalDeductions = totalTax + totalBenefits;
        const annualNet = Math.max(0, annualGross - totalDeductions);

        const monthlyNet = annualNet / 12;
        const biweeklyNet = annualNet / 26;
        const deductionPct = annualGross > 0 ? (totalDeductions / annualGross) * 100 : 0;

        resNetSalBig.textContent = `${fmt(annualNet)} / yr`;
        resSummary.textContent = `Monthly Take-Home: ${fmt(monthlyNet)} \u2022 Total Deductions: ${fmt(totalDeductions)} (${deductionPct.toFixed(2)}% of gross)`;

        stMonthlyNet.textContent = fmt(monthlyNet);
        stBiWeeklyNet.textContent = fmt(biweeklyNet);
        stTotalTaxes.textContent = fmt(totalTax);
        stBenefits.textContent = fmt(totalBenefits);

        const periods = [
            { name: 'Weekly (52x)', div: 52 },
            { name: 'Bi-Weekly (26x)', div: 26 },
            { name: 'Semi-Monthly (24x)', div: 24 },
            { name: 'Monthly (12x)', div: 12 },
            { name: 'Quarterly (4x)', div: 4 },
            { name: 'Annual (1x)', div: 1 }
        ];

        netSalTableBody.innerHTML = '';
        periods.forEach(p => {
            const g = annualGross / p.div;
            const t = totalTax / p.div;
            const b = totalBenefits / p.div;
            const n = annualNet / p.div;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${p.name}</strong></td>
                <td style="font-weight: 700; color: #0f172a;">${fmt(g)}</td>
                <td style="color: #dc2626;">${fmt(t)}</td>
                <td style="color: #ea580c;">${fmt(b)}</td>
                <td style="font-weight: 800; color: #059669;">${fmt(n)}</td>
            `;
            netSalTableBody.appendChild(tr);
        });
    }

    [nsCurrency, nsGross, nsFreq, nsFedTax, nsStateTax, nsFicaTax, nsRetirement, nsHealth].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_2dc2f26e');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_2dc2f26e');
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
