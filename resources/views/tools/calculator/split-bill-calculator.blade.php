@extends('layouts.app', ['title' => 'Split Bill Calculator - Equal Split, Itemized Expenses & Tip Sharing', 'platforms' => $platforms])

@section('content')
<style>
    .splitCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .splitCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .splitCalcBadge {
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
    .splitCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .splitCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .splitCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .splitTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .splitTabBtn {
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
    .splitTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .splitFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .splitField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .splitField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .splitInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .splitInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Tip Button Chips */
    .tipChips {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: 6px;
    }
    .tipChip {
        border: 2px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-weight: 800;
        font-size: 13px;
        padding: 6px 14px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tipChip.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    /* Hero Banner */
    .splitHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSplitBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .splitStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .splitStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .splitStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .splitStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .splitGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .splitGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="splitCalcWrap">
    <div class="splitCalcHeader">
        <div class="splitCalcBadge"><i class="fas fa-hand-holding-dollar"></i> Restaurant Bills, Tip Sharing & Group Tab Splitter</div>
        <h1 class="splitCalcTitle">Split Bill Calculator</h1>
        <p class="splitCalcSub">Quickly divide dining receipts, compute custom tip and sales tax percentages, and calculate each person's exact share.</p>
    </div>

    <div class="splitCalcCard">
        <!-- Form Inputs -->
        <div class="splitFormGrid">
            <div class="splitField">
                <label for="billAmount"><i class="fas fa-receipt" style="color: #059669;"></i> Bill Total ($):</label>
                <input type="number" id="billAmount" class="splitInput" value="120.00" min="0" step="any">
            </div>

            <div class="splitField">
                <label for="numPeople"><i class="fas fa-users" style="color: #2563eb;"></i> Number of People:</label>
                <input type="number" id="numPeople" class="splitInput" value="4" min="1">
            </div>

            <div class="splitField">
                <label for="tipPct"><i class="fas fa-heart" style="color: #ec4899;"></i> Tip Percentage (%):</label>
                <input type="number" id="tipPct" class="splitInput" value="18" min="0" step="any">
                <div class="tipChips">
                    <button type="button" class="tipChip" data-tip="15">15%</button>
                    <button type="button" class="tipChip active" data-tip="18">18%</button>
                    <button type="button" class="tipChip" data-tip="20">20%</button>
                    <button type="button" class="tipChip" data-tip="25">25%</button>
                </div>
            </div>

            <div class="splitField">
                <label for="roundOption"><i class="fas fa-arrows-spin" style="color: #ea580c;"></i> Rounding Mode:</label>
                <select id="roundOption" class="splitInput">
                    <option value="none" selected>Exact Cents (No rounding)</option>
                    <option value="upDollar">Round Up to Nearest $1</option>
                    <option value="upHalf">Round Up to Nearest $0.50</option>
                </select>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="splitHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Each Person Pays</div>
            <div class="resSplitBig" id="resPerPersonBig">$35.40</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Total Bill with Tip: $141.60 &bull; $5.40 Tip per Person</div>
        </div>

        <!-- Metrics Grid -->
        <div class="splitStatsGrid">
            <div class="splitStatBox">
                <div class="splitStatLbl">Total Tip Amount</div>
                <div class="splitStatVal" id="stTotalTip" style="color: #059669;">$21.60</div>
            </div>
            <div class="splitStatBox">
                <div class="splitStatLbl">Total Bill (With Tip)</div>
                <div class="splitStatVal" id="stTotalBill" style="color: #2563eb;">$141.60</div>
            </div>
            <div class="splitStatBox">
                <div class="splitStatLbl">Per-Person Base Share</div>
                <div class="splitStatVal" id="stPersonBase">$30.00</div>
            </div>
            <div class="splitStatBox">
                <div class="splitStatLbl">Per-Person Tip Share</div>
                <div class="splitStatVal" id="stPersonTip" style="color: #ec4899;">$5.40</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="splitGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Bill Splitting & Tipping Etiquette</h4>
            <ul class="splitGuideList">
                <li><strong>Tip Calculation:</strong> Standard dining gratuity ranges from $15\%$ to $20\%$ of the pre-tax or total check. Total tip is divided equally across the group.</li>
                <li><strong>Cash Rounding:</strong> Rounding up each person's share to the nearest dollar avoids loose coins and ensures the server receives the full tip plus extra change.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const billAmount = document.getElementById('billAmount');
    const numPeople = document.getElementById('numPeople');
    const tipPct = document.getElementById('tipPct');
    const roundOption = document.getElementById('roundOption');
    const tipChips = document.querySelectorAll('.tipChip');

    const resPerPersonBig = document.getElementById('resPerPersonBig');
    const resSummary = document.getElementById('resSummary');

    const stTotalTip = document.getElementById('stTotalTip');
    const stTotalBill = document.getElementById('stTotalBill');
    const stPersonBase = document.getElementById('stPersonBase');
    const stPersonTip = document.getElementById('stPersonTip');

    function fmt(num) {
        return '$' + num.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function calculate() {
        const bill = parseFloat(billAmount.value) || 0;
        const people = Math.max(1, parseInt(numPeople.value) || 1);
        const tipRate = parseFloat(tipPct.value) || 0;
        const round = roundOption.value;

        const totalTip = bill * (tipRate / 100);
        let grandTotal = bill + totalTip;

        let perPersonTotal = grandTotal / people;
        let perPersonBase = bill / people;
        let perPersonTip = totalTip / people;

        if (round === 'upDollar') {
            perPersonTotal = Math.ceil(perPersonTotal);
            grandTotal = perPersonTotal * people;
        } else if (round === 'upHalf') {
            perPersonTotal = Math.ceil(perPersonTotal * 2) / 2;
            grandTotal = perPersonTotal * people;
        }

        resPerPersonBig.textContent = fmt(perPersonTotal);
        resSummary.textContent = `Total Bill with Tip: ${fmt(grandTotal)} \u2022 ${fmt(perPersonTip)} Tip per Person`;

        stTotalTip.textContent = fmt(totalTip);
        stTotalBill.textContent = fmt(grandTotal);
        stPersonBase.textContent = fmt(perPersonBase);
        stPersonTip.textContent = fmt(perPersonTip);
    }

    tipChips.forEach(chip => {
        chip.addEventListener('click', function() {
            tipChips.forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            tipPct.value = this.getAttribute('data-tip');
            calculate();
        });
    });

    [billAmount, numPeople, tipPct, roundOption].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
