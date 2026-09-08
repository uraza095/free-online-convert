@extends('layouts.app', ['title' => 'VAT Calculator - Add or Remove Value Added Tax by Country', 'platforms' => $platforms])

@section('content')
<style>
    .vatCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .vatCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .vatCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .vatCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .vatCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .vatCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .vatTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .vatTabBtn {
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
    .vatTabBtn.active {
        background: #eef2ff;
        color: #4f46e5;
    }

    /* Form Grids */
    .vatFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .vatField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .vatField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .vatInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .vatInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .vatHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resVatBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .vatStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .vatStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .vatStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .vatStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .vatGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .vatGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="vatCalcWrap">
    <div class="vatCalcHeader">
        <div class="vatCalcBadge"><i class="fas fa-file-invoice-dollar"></i> Global Value Added Tax & GST Engine</div>
        <h1 class="vatCalcTitle">VAT Calculator</h1>
        <p class="vatCalcSub">Add VAT to net prices or extract VAT from gross invoice totals with international standard VAT/GST rates for the UK, EU, Australia, and worldwide.</p>
    </div>

    <div class="vatCalcCard">
        <!-- Tabs -->
        <div class="vatTabs">
            <button type="button" class="vatTabBtn active" id="tabAddVatBtn"><i class="fas fa-plus"></i> Add VAT (Net &rarr; Gross / Incl. VAT)</button>
            <button type="button" class="vatTabBtn" id="tabRemoveVatBtn"><i class="fas fa-minus"></i> Remove / Extract VAT (Gross &rarr; Net / Excl. VAT)</button>
        </div>

        <!-- Inputs Form -->
        <div class="vatFormGrid">
            <div class="vatField">
                <label for="vatCurrency"><i class="fas fa-coins" style="color: #ea580c;"></i> Currency Symbol:</label>
                <select id="vatCurrency" class="vatInput">
                    <option value="£" selected>£ GBP (Pound)</option>
                    <option value="€">€ EUR (Euro)</option>
                    <option value="$">$ USD / AUD / CAD</option>
                    <option value="¥">¥ JPY / CNY</option>
                    <option value="₹">₹ INR (Rupee)</option>
                    <option value="AED ">AED (Dirham)</option>
                    <option value="SAR ">SAR (Riyal)</option>
                </select>
            </div>

            <div class="vatField">
                <label for="vatAmount" id="lblAmount"><i class="fas fa-tag" style="color: #4f46e5;"></i> Net Amount (Excl. VAT):</label>
                <input type="number" id="vatAmount" class="vatInput" value="250.00" min="0" step="any">
            </div>

            <div class="vatField">
                <label for="vatRate"><i class="fas fa-percent" style="color: #10b981;"></i> VAT / GST Rate (%):</label>
                <input type="number" id="vatRate" class="vatInput" value="20" min="0" max="100" step="any">
            </div>

            <div class="vatField">
                <label for="countryPreset"><i class="fas fa-globe" style="color: #0284c7;"></i> Country Preset:</label>
                <select id="countryPreset" class="vatInput">
                    <option value="">-- Custom VAT Rate --</option>
                    <option value="20" data-cur="£" selected>United Kingdom (20%)</option>
                    <option value="19" data-cur="€">Germany (19%)</option>
                    <option value="20" data-cur="€">France (20%)</option>
                    <option value="21" data-cur="€">Spain (21%)</option>
                    <option value="22" data-cur="€">Italy (22%)</option>
                    <option value="21" data-cur="€">Netherlands (21%)</option>
                    <option value="21" data-cur="€">Belgium (21%)</option>
                    <option value="23" data-cur="€">Ireland (23%)</option>
                    <option value="25" data-cur="€">Sweden / Denmark / Norway (25%)</option>
                    <option value="10" data-cur="$">Australia GST (10%)</option>
                    <option value="15" data-cur="$">New Zealand GST (15%)</option>
                    <option value="5" data-cur="$">Canada GST (5%)</option>
                    <option value="5" data-cur="AED ">United Arab Emirates (5%)</option>
                    <option value="15" data-cur="SAR ">Saudi Arabia (15%)</option>
                    <option value="18" data-cur="₹">India GST Standard (18%)</option>
                    <option value="10" data-cur="¥">Japan Consumption Tax (10%)</option>
                    <option value="7.7" data-cur="€">Switzerland (7.7% / 8.1%)</option>
                </select>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="vatHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Gross Total (Including VAT)</div>
            <div class="resVatBig" id="resVatBig">£300.00</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Includes £50.00 VAT at 20.00% rate</div>
        </div>

        <!-- Metrics Grid -->
        <div class="vatStatsGrid">
            <div class="vatStatBox">
                <div class="vatStatLbl">VAT Amount</div>
                <div class="vatStatVal" id="stVatAmount" style="color: #4f46e5;">£50.00</div>
            </div>
            <div class="vatStatBox">
                <div class="vatStatLbl">Net Price (Excl. VAT)</div>
                <div class="vatStatVal" id="stNetPrice">£250.00</div>
            </div>
            <div class="vatStatBox">
                <div class="vatStatLbl">Gross Price (Incl. VAT)</div>
                <div class="vatStatVal" id="stGrossPrice" style="color: #10b981;">£300.00</div>
            </div>
            <div class="vatStatBox">
                <div class="vatStatLbl">VAT Multiplier</div>
                <div class="vatStatVal" id="stMultiplier">1.2000&times;</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="vatGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> VAT Calculation Formulas</h4>
            <ul class="vatGuideList">
                <li><strong>Adding VAT (Net &rarr; Gross):</strong> $\text{Gross Amount} = \text{Net Amount} \times (1 + \frac{\text{VAT Rate}}{100})$.</li>
                <li><strong>Removing VAT (Gross &rarr; Net):</strong> $\text{Net Amount} = \frac{\text{Gross Amount}}{1 + \frac{\text{VAT Rate}}{100}}$, and $\text{VAT} = \text{Gross} - \text{Net}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabAddVatBtn = document.getElementById('tabAddVatBtn');
    const tabRemoveVatBtn = document.getElementById('tabRemoveVatBtn');

    const vatCurrency = document.getElementById('vatCurrency');
    const vatAmount = document.getElementById('vatAmount');
    const vatRate = document.getElementById('vatRate');
    const countryPreset = document.getElementById('countryPreset');
    const lblAmount = document.getElementById('lblAmount');

    const heroResLbl = document.getElementById('heroResLbl');
    const resVatBig = document.getElementById('resVatBig');
    const resSummary = document.getElementById('resSummary');

    const stVatAmount = document.getElementById('stVatAmount');
    const stNetPrice = document.getElementById('stNetPrice');
    const stGrossPrice = document.getElementById('stGrossPrice');
    const stMultiplier = document.getElementById('stMultiplier');

    let mode = 'add';

    function setMode(m) {
        mode = m;
        if (m === 'add') {
            tabAddVatBtn.classList.add('active');
            tabRemoveVatBtn.classList.remove('active');
            lblAmount.innerHTML = '<i class="fas fa-tag" style="color: #4f46e5;"></i> Net Amount (Excl. VAT):';
            heroResLbl.textContent = 'Gross Total (Including VAT)';
        } else {
            tabRemoveVatBtn.classList.add('active');
            tabAddVatBtn.classList.remove('active');
            lblAmount.innerHTML = '<i class="fas fa-file-invoice" style="color: #4f46e5;"></i> Gross Amount (Incl. VAT):';
            heroResLbl.textContent = 'Net Total (Excluding VAT)';
        }
        calculate();
    }

    tabAddVatBtn.onclick = () => setMode('add');
    tabRemoveVatBtn.onclick = () => setMode('remove');

    function fmt(num) {
        const cur = vatCurrency.value;
        return `${cur}${num.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    function calculate() {
        const amt = parseFloat(vatAmount.value) || 0;
        const rate = parseFloat(vatRate.value) || 0;
        const mult = 1 + (rate / 100);

        let net = 0;
        let gross = 0;
        let vat = 0;

        if (mode === 'add') {
            net = amt;
            gross = net * mult;
            vat = gross - net;
            resVatBig.textContent = fmt(gross);
            resSummary.textContent = `Includes ${fmt(vat)} VAT at ${rate.toFixed(2)}% rate`;
        } else {
            gross = amt;
            net = mult > 0 ? gross / mult : gross;
            vat = gross - net;
            resVatBig.textContent = fmt(net);
            resSummary.textContent = `Extracted ${fmt(vat)} VAT at ${rate.toFixed(2)}% rate`;
        }

        stVatAmount.textContent = fmt(vat);
        stNetPrice.textContent = fmt(net);
        stGrossPrice.textContent = fmt(gross);
        stMultiplier.textContent = `${mult.toFixed(4)}\u00d7`;
    }

    countryPreset.addEventListener('change', function() {
        if (this.value !== '') {
            vatRate.value = this.value;
            const opt = this.options[this.selectedIndex];
            const cur = opt.getAttribute('data-cur');
            if (cur) vatCurrency.value = cur;
            calculate();
        }
    });

    [vatCurrency, vatAmount, vatRate].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
