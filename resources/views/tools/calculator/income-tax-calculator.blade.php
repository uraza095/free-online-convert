@extends('layouts.app', ['title' => 'Income Tax Calculator - Federal Brackets, FICA & Effective Tax Rate', 'platforms' => $platforms])

@section('content')
<style>
    .taxCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .taxCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .taxCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(220, 38, 38, 0.15) 0%, rgba(185, 28, 28, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .taxCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .taxCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .taxCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .taxFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .taxField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .taxField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .taxInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .taxInput:focus {
        outline: none;
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }

    /* Hero Banner */
    .taxHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resTaxBig {
        font-size: 42px;
        font-weight: 900;
        color: #f87171;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .taxStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .taxStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .taxStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .taxStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .taxTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .taxTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .taxTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .taxTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .taxGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .taxGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="taxCalcWrap">
    <div class="taxCalcHeader">
        <div class="taxCalcBadge"><i class="fas fa-file-invoice-dollar"></i> Federal Marginal Tax Brackets &amp; FICA Estimator</div>
        <h1 class="taxCalcTitle">Income Tax Calculator</h1>
        <p class="taxCalcSub">Estimate your total federal income tax liability, FICA taxes (Social Security &amp; Medicare), effective tax rate, and net take-home salary.</p>
    </div>

    <div class="taxCalcCard">
        <!-- Form Inputs -->
        <div class="taxFormGrid">
            <div class="taxField">
                <label for="txCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="txCurrency" class="taxInput">
                    <option value="$" selected>$ USD (United States)</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="£">£ GBP (Pound)</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                </select>
            </div>

            <div class="taxField">
                <label for="txIncome"><i class="fas fa-wallet" style="color: #059669;"></i> Gross Annual Income ($):</label>
                <input type="number" id="txIncome" class="taxInput" value="85000" min="0" step="any">
            </div>

            <div class="taxField">
                <label for="txStatus"><i class="fas fa-users" style="color: #2563eb;"></i> Filing Status:</label>
                <select id="txStatus" class="taxInput">
                    <option value="single" selected>Single</option>
                    <option value="married_joint">Married Filing Jointly</option>
                    <option value="married_separate">Married Filing Separately</option>
                    <option value="head_household">Head of Household</option>
                </select>
            </div>

            <div class="taxField">
                <label for="txRetirement"><i class="fas fa-piggy-bank" style="color: #4f46e5;"></i> Pre-Tax 401(k) / IRA ($):</label>
                <input type="number" id="txRetirement" class="taxInput" value="5000" min="0" step="any">
            </div>

            <div class="taxField">
                <label for="txDeductionType"><i class="fas fa-receipt" style="color: #ec4899;"></i> Deduction Type:</label>
                <select id="txDeductionType" class="taxInput">
                    <option value="standard" selected>Standard Deduction</option>
                    <option value="itemized">Itemized Deductions</option>
                </select>
            </div>

            <div class="taxField" id="itemizedBox" style="display: none;">
                <label for="txItemizedVal"><i class="fas fa-list-check" style="color: #ea580c;"></i> Itemized Deductions ($):</label>
                <input type="number" id="txItemizedVal" class="taxInput" value="15000" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_84ac3026" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Income Tax
            </button>
            <button type="button" id="btnResetTool_84ac3026" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="taxHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Total Federal &amp; FICA Taxes</div>
            <div class="resTaxBig" id="resTaxBig">$15,752.50</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Effective Tax Rate: 18.53% &bull; Estimated Net Take-Home: $69,247.50 / yr ($5,770.63 / mo)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="taxStatsGrid">
            <div class="taxStatBox">
                <div class="taxStatLbl">Federal Income Tax</div>
                <div class="taxStatVal" id="stFedTax" style="color: #dc2626;">$9,250.00</div>
            </div>
            <div class="taxStatBox">
                <div class="taxStatLbl">FICA (Social Security &amp; Medicare)</div>
                <div class="taxStatVal" id="stFicaTax" style="color: #ea580c;">$6,502.50</div>
            </div>
            <div class="taxStatBox">
                <div class="taxStatLbl">Top Marginal Tax Bracket</div>
                <div class="taxStatVal" id="stMarginalRate" style="color: #4f46e5;">22.00%</div>
            </div>
            <div class="taxStatBox">
                <div class="taxStatLbl">Taxable Income After Deductions</div>
                <div class="taxStatVal" id="stTaxableIncome" style="color: #059669;">$65,400.00</div>
            </div>
        </div>

        <!-- Tax Bracket Breakdown Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #dc2626;"></i> Marginal Tax Bracket Breakdown:</div>
        <div class="taxTableWrap">
            <table class="taxTable">
                <thead>
                    <tr>
                        <th>Tax Bracket Rate</th>
                        <th>Taxable Income Range</th>
                        <th>Income in Bracket</th>
                        <th>Tax Owed</th>
                    </tr>
                </thead>
                <tbody id="taxBracketBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="taxGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #dc2626;"></i> Marginal vs. Effective Tax Rates</h4>
            <ul class="taxGuideList">
                <li><strong>Marginal Tax Rate:</strong> The highest tax bracket rate applied to your last dollar of income. Earning more never reduces your total take-home pay because higher rates only apply to income within that higher bracket.</li>
                <li><strong>Effective Tax Rate:</strong> Your true blended tax rate: $\text{Effective Rate} = \frac{\text{Total Taxes Paid}}{\text{Gross Income}} \times 100$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const txCurrency = document.getElementById('txCurrency');
    const txIncome = document.getElementById('txIncome');
    const txStatus = document.getElementById('txStatus');
    const txRetirement = document.getElementById('txRetirement');
    const txDeductionType = document.getElementById('txDeductionType');
    const txItemizedVal = document.getElementById('txItemizedVal');
    const itemizedBox = document.getElementById('itemizedBox');

    const resTaxBig = document.getElementById('resTaxBig');
    const resSummary = document.getElementById('resSummary');

    const stFedTax = document.getElementById('stFedTax');
    const stFicaTax = document.getElementById('stFicaTax');
    const stMarginalRate = document.getElementById('stMarginalRate');
    const stTaxableIncome = document.getElementById('stTaxableIncome');
    const taxBracketBody = document.getElementById('taxBracketBody');

    // Standard Deductions Benchmark
    const standardDeductions = {
        single: 14600,
        married_joint: 29200,
        married_separate: 14600,
        head_household: 21900
    };

    // Federal Tax Brackets
    const federalBrackets = {
        single: [
            { rate: 0.10, min: 0, max: 11600 },
            { rate: 0.12, min: 11600, max: 47150 },
            { rate: 0.22, min: 47150, max: 100525 },
            { rate: 0.24, min: 100525, max: 191950 },
            { rate: 0.32, min: 191950, max: 243725 },
            { rate: 0.35, min: 243725, max: 609350 },
            { rate: 0.37, min: 609350, max: Infinity }
        ],
        married_joint: [
            { rate: 0.10, min: 0, max: 23200 },
            { rate: 0.12, min: 23200, max: 94300 },
            { rate: 0.22, min: 94300, max: 201050 },
            { rate: 0.24, min: 201050, max: 383900 },
            { rate: 0.32, min: 383900, max: 487450 },
            { rate: 0.35, min: 487450, max: 731200 },
            { rate: 0.37, min: 731200, max: Infinity }
        ],
        married_separate: [
            { rate: 0.10, min: 0, max: 11600 },
            { rate: 0.12, min: 11600, max: 47150 },
            { rate: 0.22, min: 47150, max: 100525 },
            { rate: 0.24, min: 100525, max: 191950 },
            { rate: 0.32, min: 191950, max: 243725 },
            { rate: 0.35, min: 243725, max: 365600 },
            { rate: 0.37, min: 365600, max: Infinity }
        ],
        head_household: [
            { rate: 0.10, min: 0, max: 16550 },
            { rate: 0.12, min: 16550, max: 63100 },
            { rate: 0.22, min: 63100, max: 100500 },
            { rate: 0.24, min: 100500, max: 191950 },
            { rate: 0.32, min: 191950, max: 243700 },
            { rate: 0.35, min: 243700, max: 609350 },
            { rate: 0.37, min: 609350, max: Infinity }
        ]
    };

    function fmt(n) {
        const c = txCurrency.value;
        return `${c}${n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    txDeductionType.onchange = function() {
        itemizedBox.style.display = this.value === 'itemized' ? 'flex' : 'none';
        calculate();
    };

    function calculate() {
        const gross = parseFloat(txIncome.value) || 0;
        const status = txStatus.value;
        const retirement = Math.max(0, parseFloat(txRetirement.value) || 0);

        let deduction = standardDeductions[status] || 14600;
        if (txDeductionType.value === 'itemized') {
            deduction = Math.max(0, parseFloat(txItemizedVal.value) || 0);
        }

        const taxableIncome = Math.max(0, gross - retirement - deduction);

        // FICA Calculation (Social Security 6.2% up to $168,600 cap, Medicare 1.45%)
        const ssCap = 168600;
        const ssTax = Math.min(gross, ssCap) * 0.062;
        const medicareTax = gross * 0.0145;
        const addlMedicare = gross > 200000 ? (gross - 200000) * 0.009 : 0;
        const totalFica = ssTax + medicareTax + addlMedicare;

        // Progressive Federal Tax Brackets
        const brackets = federalBrackets[status] || federalBrackets.single;
        let totalFedTax = 0;
        let highestMarginalRate = 0.10;

        taxBracketBody.innerHTML = '';

        brackets.forEach(b => {
            if (taxableIncome > b.min) {
                const incomeInBracket = Math.min(taxableIncome, b.max) - b.min;
                const taxInBracket = incomeInBracket * b.rate;
                totalFedTax += taxInBracket;
                highestMarginalRate = b.rate;

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong style="color: #dc2626;">${(b.rate * 100).toFixed(0)}%</strong></td>
                    <td>${fmt(b.min)} – ${b.max === Infinity ? 'Over' : fmt(b.max)}</td>
                    <td style="font-weight: 700;">${fmt(incomeInBracket)}</td>
                    <td style="font-weight: 800; color: #0f172a;">${fmt(taxInBracket)}</td>
                `;
                taxBracketBody.appendChild(tr);
            }
        });

        const totalTax = totalFedTax + totalFica;
        const netAnnual = gross - totalTax;
        const netMonthly = netAnnual / 12;
        const effectiveRate = gross > 0 ? (totalTax / gross) * 100 : 0;

        resTaxBig.textContent = fmt(totalTax);
        resSummary.textContent = `Effective Tax Rate: ${effectiveRate.toFixed(2)}% \u2022 Estimated Net Take-Home: ${fmt(netAnnual)} / yr (${fmt(netMonthly)} / mo)`;

        stFedTax.textContent = fmt(totalFedTax);
        stFicaTax.textContent = fmt(totalFica);
        stMarginalRate.textContent = `${(highestMarginalRate * 100).toFixed(2)}%`;
        stTaxableIncome.textContent = fmt(taxableIncome);
    }

    [txCurrency, txIncome, txStatus, txRetirement, txDeductionType, txItemizedVal].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_84ac3026');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_84ac3026');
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
