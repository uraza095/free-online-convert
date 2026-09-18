@extends('layouts.app', ['title' => 'Marriage Tax Calculator - Marriage Bonus vs Penalty Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .mtaxCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .mtaxCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .mtaxCalcBadge {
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
    .mtaxCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .mtaxCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .mtaxCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Spouse Form Comparison Columns */
    .mtaxSpouseGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .mtaxSpouseCol {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
    }
    .mtaxColTitle {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .mtaxField {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 14px;
    }
    .mtaxField:last-child {
        margin-bottom: 0;
    }
    .mtaxField label {
        font-size: 12px;
        font-weight: 800;
        color: #334155;
    }
    .mtaxInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .mtaxInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .mtaxHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMtaxBig {
        font-size: 42px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .mtaxStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .mtaxStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .mtaxStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .mtaxStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .mtaxGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
    }
    .mtaxGuideBox h3 {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
    }
    .mtaxGuideBox p {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 12px;
    }
</style>

<div class="mtaxCalcWrap">
    <div class="mtaxCalcHeader">
        <div class="mtaxCalcBadge">
            <i class="fas fa-rings-wedding"></i>
            <span>Financial Calculators</span>
        </div>
        <h1 class="mtaxCalcTitle">Marriage Tax Calculator</h1>
        <p class="mtaxCalcSub">
            Evaluate whether marriage creates a tax bonus or a marriage penalty for you by comparing married filing jointly against filing as two single taxpayers.
        </p>
    </div>

    <div class="mtaxCalcCard">
        <div style="margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <label for="tCurrency" style="font-size: 13px; font-weight: 800; color: #334155;">Currency:</label>
                <select id="tCurrency" class="mtaxInput" style="padding: 6px 12px; font-size: 14px;">
                    <option value="$" selected>USD ($)</option>
                    <option value="€">EUR (€)</option>
                    <option value="£">GBP (£)</option>
                    <option value="₹">INR (₹)</option>
                    <option value="C$">CAD (C$)</option>
                    <option value="A$">AUD (A$)</option>
                </select>
            </div>
            <div style="font-size: 13px; color: #64748b; font-weight: 600;">
                Calculated using progressive federal tax brackets & standard deductions
            </div>
        </div>

        <div class="mtaxSpouseGrid">
            <div class="mtaxSpouseCol">
                <div class="mtaxColTitle">
                    <i class="fas fa-user" style="color: #38bdf8;"></i>
                    <span>Spouse 1 / Partner 1</span>
                </div>
                <div class="mtaxField">
                    <label for="s1Income">Annual Gross Income</label>
                    <input type="number" id="s1Income" class="mtaxInput" value="90000" min="0" step="2500">
                </div>
                <div class="mtaxField">
                    <label for="s1Deduct">Pre-Tax Deductions (401k, HSA)</label>
                    <input type="number" id="s1Deduct" class="mtaxInput" value="6000" min="0" step="500">
                </div>
                <div class="mtaxField">
                    <label for="s1Itemized">Itemized Deductions (Optional)</label>
                    <input type="number" id="s1Itemized" class="mtaxInput" value="0" min="0" step="500">
                </div>
            </div>

            <div class="mtaxSpouseCol">
                <div class="mtaxColTitle">
                    <i class="fas fa-user" style="color: #ec4899;"></i>
                    <span>Spouse 2 / Partner 2</span>
                </div>
                <div class="mtaxField">
                    <label for="s2Income">Annual Gross Income</label>
                    <input type="number" id="s2Income" class="mtaxInput" value="45000" min="0" step="2500">
                </div>
                <div class="mtaxField">
                    <label for="s2Deduct">Pre-Tax Deductions (401k, HSA)</label>
                    <input type="number" id="s2Deduct" class="mtaxInput" value="3000" min="0" step="500">
                </div>
                <div class="mtaxField">
                    <label for="s2Itemized">Itemized Deductions (Optional)</label>
                    <input type="number" id="s2Itemized" class="mtaxInput" value="0" min="0" step="500">
                </div>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_2751aad3" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Marriage Tax
            </button>
            <button type="button" id="btnResetTool_2751aad3" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="mtaxHeroCard">
            <div id="resHeroLabel" style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 4px;">
                Marriage Tax Result
            </div>
            <div id="resHeroBig" class="resMtaxBig" style="color: #34d399;">Marriage Bonus: $1,420</div>
            <div id="resHeroSummary" style="font-size: 14px; color: #cbd5e1;">
                Filing jointly saves you $1,420 compared to filing as two unmarried single individuals.
            </div>
        </div>

        <div class="mtaxStatsGrid">
            <div class="mtaxStatBox">
                <div class="mtaxStatLbl">Married Filing Jointly Tax</div>
                <div id="stMfjTax" class="mtaxStatVal" style="color: #4f46e5;">$12,450</div>
            </div>
            <div class="mtaxStatBox">
                <div class="mtaxStatLbl">Combined Single Taxes</div>
                <div id="stSingleTax" class="mtaxStatVal">$13,870</div>
            </div>
            <div class="mtaxStatBox">
                <div class="mtaxStatLbl">Partner 1 Single Tax</div>
                <div id="stP1Tax" class="mtaxStatVal" style="color: #0284c7;">$10,240</div>
            </div>
            <div class="mtaxStatBox">
                <div class="mtaxStatLbl">Partner 2 Single Tax</div>
                <div id="stP2Tax" class="mtaxStatVal" style="color: #db2777;">$3,630</div>
            </div>
        </div>
    </div>

    <div class="mtaxGuideBox">
        <h3>What Causes a Marriage Bonus or Penalty?</h3>
        <p>
            The difference in tax liability when couples marry depends largely on the disparity between both partners' incomes:
        </p>
        <ul>
            <li><strong>Marriage Bonus (Disparate Incomes):</strong> When one spouse earns significantly more than the other (or one is non-working), filing jointly allows the higher earner's income to be taxed at lower joint brackets, resulting in thousands of dollars in tax savings.</li>
            <li><strong>Marriage Penalty (Equal High Earners):</strong> When both spouses earn high and relatively equal salaries, their combined earnings can push them into higher phase-outs for deductions, Medicare surtaxes (NIIT), and top tax brackets faster than if they filed as two single taxpayers.</li>
        </ul>
        <p>
            Standard deduction allowances for married filing jointly are exactly double the single standard deduction ($29,200 joint vs. $14,600 single in current baseline federal brackets), meaning marriage bonuses or penalties are driven primarily by tax bracket thresholds and phase-outs.
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const tCurrency = document.getElementById('tCurrency');
    const s1Income = document.getElementById('s1Income');
    const s1Deduct = document.getElementById('s1Deduct');
    const s1Itemized = document.getElementById('s1Itemized');

    const s2Income = document.getElementById('s2Income');
    const s2Deduct = document.getElementById('s2Deduct');
    const s2Itemized = document.getElementById('s2Itemized');

    const resHeroLabel = document.getElementById('resHeroLabel');
    const resHeroBig = document.getElementById('resHeroBig');
    const resHeroSummary = document.getElementById('resHeroSummary');
    const stMfjTax = document.getElementById('stMfjTax');
    const stSingleTax = document.getElementById('stSingleTax');
    const stP1Tax = document.getElementById('stP1Tax');
    const stP2Tax = document.getElementById('stP2Tax');

    // 2024/2025 Baseline US Federal Brackets
    const SINGLE_STD_DEDUCTION = 14600;
    const MFJ_STD_DEDUCTION = 29200;

    const singleBrackets = [
        { rate: 0.10, min: 0, max: 11600 },
        { rate: 0.12, min: 11600, max: 47150 },
        { rate: 0.22, min: 47150, max: 100525 },
        { rate: 0.24, min: 100525, max: 191950 },
        { rate: 0.32, min: 191950, max: 243725 },
        { rate: 0.35, min: 243725, max: 609350 },
        { rate: 0.37, min: 609350, max: Infinity }
    ];

    const mfjBrackets = [
        { rate: 0.10, min: 0, max: 23200 },
        { rate: 0.12, min: 23200, max: 94300 },
        { rate: 0.22, min: 94300, max: 201050 },
        { rate: 0.24, min: 201050, max: 383900 },
        { rate: 0.32, min: 383900, max: 487450 },
        { rate: 0.35, min: 487450, max: 731200 },
        { rate: 0.37, min: 731200, max: Infinity }
    ];

    function fmt(val) {
        const cur = tCurrency.value || '$';
        return cur + Math.round(val).toLocaleString();
    }

    function computeTax(taxableIncome, brackets) {
        if (taxableIncome <= 0) return 0;
        let tax = 0;
        for (let b of brackets) {
            if (taxableIncome > b.min) {
                const taxableInBracket = Math.min(taxableIncome, b.max) - b.min;
                tax += taxableInBracket * b.rate;
            }
        }
        return tax;
    }

    function calculate() {
        const inc1 = parseFloat(s1Income.value) || 0;
        const ded1 = parseFloat(s1Deduct.value) || 0;
        const item1 = parseFloat(s1Itemized.value) || 0;

        const inc2 = parseFloat(s2Income.value) || 0;
        const ded2 = parseFloat(s2Deduct.value) || 0;
        const item2 = parseFloat(s2Itemized.value) || 0;

        // Partner 1 Single calculation
        const agi1 = Math.max(0, inc1 - ded1);
        const allowableDed1 = Math.max(SINGLE_STD_DEDUCTION, item1);
        const taxable1 = Math.max(0, agi1 - allowableDed1);
        const tax1 = computeTax(taxable1, singleBrackets);

        // Partner 2 Single calculation
        const agi2 = Math.max(0, inc2 - ded2);
        const allowableDed2 = Math.max(SINGLE_STD_DEDUCTION, item2);
        const taxable2 = Math.max(0, agi2 - allowableDed2);
        const tax2 = computeTax(taxable2, singleBrackets);

        const totalSingleTax = tax1 + tax2;

        // Married Filing Jointly calculation
        const jointInc = inc1 + inc2;
        const jointPreTax = ded1 + ded2;
        const jointAgi = Math.max(0, jointInc - jointPreTax);
        const jointItemized = item1 + item2;
        const allowableJointDed = Math.max(MFJ_STD_DEDUCTION, jointItemized);
        const taxableJoint = Math.max(0, jointAgi - allowableJointDed);
        const mfjTax = computeTax(taxableJoint, mfjBrackets);

        const diff = totalSingleTax - mfjTax;

        if (Math.abs(diff) < 5) {
            resHeroLabel.textContent = 'Marriage Neutral Result';
            resHeroBig.textContent = 'No Marriage Penalty or Bonus';
            resHeroBig.style.color = '#94a3b8';
            resHeroSummary.textContent = 'Your total tax liability is virtually identical whether filing jointly or single.';
        } else if (diff > 0) {
            resHeroLabel.textContent = 'Marriage Bonus Detected';
            resHeroBig.textContent = `Marriage Bonus: +${fmt(diff)}`;
            resHeroBig.style.color = '#34d399';
            resHeroSummary.textContent = `Filing Married Filing Jointly saves your household ${fmt(diff)} per year in taxes.`;
        } else {
            const penalty = Math.abs(diff);
            resHeroLabel.textContent = 'Marriage Penalty Detected';
            resHeroBig.textContent = `Marriage Penalty: -${fmt(penalty)}`;
            resHeroBig.style.color = '#f87171';
            resHeroSummary.textContent = `Filing jointly increases your annual tax burden by ${fmt(penalty)} compared to remaining single.`;
        }

        stMfjTax.textContent = fmt(mfjTax);
        stSingleTax.textContent = fmt(totalSingleTax);
        stP1Tax.textContent = fmt(tax1);
        stP2Tax.textContent = fmt(tax2);
    }

    [tCurrency, s1Income, s1Deduct, s1Itemized, s2Income, s2Deduct, s2Itemized].forEach(el => el.addEventListener('input', calculate));
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_2751aad3');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_2751aad3');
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