@extends('layouts.app', ['title' => 'Sales Tax Calculator - Calculate & Reverse Sales Tax by State', 'platforms' => $platforms])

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
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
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

    /* Tabs */
    .taxTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .taxTabBtn {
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
    .taxTabBtn.active {
        background: #f0f9ff;
        color: #0284c7;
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
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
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
        color: #38bdf8;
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
        <div class="taxCalcBadge"><i class="fas fa-receipt"></i> Retail Sales Tax & Reverse Tax Engine</div>
        <h1 class="taxCalcTitle">Sales Tax Calculator</h1>
        <p class="taxCalcSub">Calculate exact sales tax and total purchase price, reverse-engineer pre-tax amounts from gross receipts, and split state vs local tax components.</p>
    </div>

    <div class="taxCalcCard">
        <!-- Tabs -->
        <div class="taxTabs">
            <button type="button" class="taxTabBtn active" id="tabForwardBtn"><i class="fas fa-plus"></i> Add Sales Tax (Pre-Tax Price &rarr; Total)</button>
            <button type="button" class="taxTabBtn" id="tabReverseBtn"><i class="fas fa-rotate-left"></i> Reverse Sales Tax (Total &rarr; Pre-Tax)</button>
            <button type="button" class="taxTabBtn" id="tabCombinedBtn"><i class="fas fa-layer-group"></i> State + County + City Breakdown</button>
        </div>

        <!-- Mode 1: Forward -->
        <div id="modeForward">
            <div class="taxFormGrid">
                <div class="taxField">
                    <label for="fwdAmount"><i class="fas fa-tag" style="color: #0284c7;"></i> Pre-Tax Price ($):</label>
                    <input type="number" id="fwdAmount" class="taxInput" value="150.00" min="0" step="any">
                </div>

                <div class="taxField">
                    <label for="fwdRate"><i class="fas fa-percent" style="color: #ea580c;"></i> Sales Tax Rate (%):</label>
                    <input type="number" id="fwdRate" class="taxInput" value="8.25" min="0" max="100" step="any">
                </div>

                <div class="taxField">
                    <label for="fwdStateSelect"><i class="fas fa-landmark" style="color: #10b981;"></i> US State Quick-Select:</label>
                    <select id="fwdStateSelect" class="taxInput">
                        <option value="">-- Select US State --</option>
                        <option value="4.00">Alabama (4.00%)</option>
                        <option value="0.00">Alaska (0.00%)</option>
                        <option value="5.60">Arizona (5.60%)</option>
                        <option value="6.50">Arkansas (6.50%)</option>
                        <option value="7.25">California (7.25%)</option>
                        <option value="2.90">Colorado (2.90%)</option>
                        <option value="6.35">Connecticut (6.35%)</option>
                        <option value="0.00">Delaware (0.00%)</option>
                        <option value="6.00">Florida (6.00%)</option>
                        <option value="4.00">Georgia (4.00%)</option>
                        <option value="4.00">Hawaii (4.00%)</option>
                        <option value="6.00">Idaho (6.00%)</option>
                        <option value="6.25">Illinois (6.25%)</option>
                        <option value="7.00">Indiana (7.00%)</option>
                        <option value="6.00">Iowa (6.00%)</option>
                        <option value="6.50">Kansas (6.50%)</option>
                        <option value="6.00">Kentucky (6.00%)</option>
                        <option value="4.45">Louisiana (4.45%)</option>
                        <option value="5.50">Maine (5.50%)</option>
                        <option value="6.00">Maryland (6.00%)</option>
                        <option value="6.25">Massachusetts (6.25%)</option>
                        <option value="6.00">Michigan (6.00%)</option>
                        <option value="6.875">Minnesota (6.875%)</option>
                        <option value="7.00">Mississippi (7.00%)</option>
                        <option value="4.225">Missouri (4.225%)</option>
                        <option value="0.00">Montana (0.00%)</option>
                        <option value="5.50">Nebraska (5.50%)</option>
                        <option value="6.85">Nevada (6.85%)</option>
                        <option value="0.00">New Hampshire (0.00%)</option>
                        <option value="6.625">New Jersey (6.625%)</option>
                        <option value="5.00">New Mexico (5.00%)</option>
                        <option value="4.00">New York (4.00%)</option>
                        <option value="4.75">North Carolina (4.75%)</option>
                        <option value="5.00">North Dakota (5.00%)</option>
                        <option value="5.75">Ohio (5.75%)</option>
                        <option value="4.50">Oklahoma (4.50%)</option>
                        <option value="0.00">Oregon (0.00%)</option>
                        <option value="6.00">Pennsylvania (6.00%)</option>
                        <option value="7.00">Rhode Island (7.00%)</option>
                        <option value="6.00">South Carolina (6.00%)</option>
                        <option value="4.20">South Dakota (4.20%)</option>
                        <option value="7.00">Tennessee (7.00%)</option>
                        <option value="6.25" selected>Texas (6.25%)</option>
                        <option value="6.10">Utah (6.10%)</option>
                        <option value="6.00">Vermont (6.00%)</option>
                        <option value="5.30">Virginia (5.30%)</option>
                        <option value="6.50">Washington (6.50%)</option>
                        <option value="6.00">West Virginia (6.00%)</option>
                        <option value="5.00">Wisconsin (5.00%)</option>
                        <option value="4.00">Wyoming (4.00%)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Mode 2: Reverse -->
        <div id="modeReverse" style="display: none;">
            <div class="taxFormGrid">
                <div class="taxField">
                    <label for="revAmount"><i class="fas fa-receipt" style="color: #0284c7;"></i> Total Amount Paid (With Tax $):</label>
                    <input type="number" id="revAmount" class="taxInput" value="162.38" min="0" step="any">
                </div>

                <div class="taxField">
                    <label for="revRate"><i class="fas fa-percent" style="color: #ea580c;"></i> Sales Tax Rate (%):</label>
                    <input type="number" id="revRate" class="taxInput" value="8.25" min="0" max="100" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 3: Combined State + County + City -->
        <div id="modeCombined" style="display: none;">
            <div class="taxFormGrid">
                <div class="taxField">
                    <label for="combAmount"><i class="fas fa-tag" style="color: #0284c7;"></i> Pre-Tax Price ($):</label>
                    <input type="number" id="combAmount" class="taxInput" value="100.00" min="0" step="any">
                </div>

                <div class="taxField">
                    <label for="combState"><i class="fas fa-landmark" style="color: #10b981;"></i> State Tax (%):</label>
                    <input type="number" id="combState" class="taxInput" value="6.25" min="0" step="any">
                </div>

                <div class="taxField">
                    <label for="combCounty"><i class="fas fa-building" style="color: #6366f1;"></i> County Tax (%):</label>
                    <input type="number" id="combCounty" class="taxInput" value="1.00" min="0" step="any">
                </div>

                <div class="taxField">
                    <label for="combCity"><i class="fas fa-city" style="color: #ea580c;"></i> City / District (%):</label>
                    <input type="number" id="combCity" class="taxInput" value="1.00" min="0" step="any">
                </div>
            </div>
        </div>

        <!-- Result Banner -->
        <div class="taxHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Total Final Price (With Tax)</div>
            <div class="resTaxBig" id="resTaxBig">$162.38</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Includes $12.38 in Sales Tax (8.25%)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="taxStatsGrid">
            <div class="taxStatBox">
                <div class="taxStatLbl">Sales Tax Amount</div>
                <div class="taxStatVal" id="stTaxAmount" style="color: #0284c7;">$12.38</div>
            </div>
            <div class="taxStatBox">
                <div class="taxStatLbl">Pre-Tax Amount</div>
                <div class="taxStatVal" id="stPreTax">$150.00</div>
            </div>
            <div class="taxStatBox">
                <div class="taxStatLbl">Effective Tax Rate</div>
                <div class="taxStatVal" id="stEffectiveRate" style="color: #ea580c;">8.25%</div>
            </div>
            <div class="taxStatBox">
                <div class="taxStatLbl">Tax Multiplier</div>
                <div class="taxStatVal" id="stMultiplier">1.0825&times;</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="taxGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Sales Tax Formulas</h4>
            <ul class="taxGuideList">
                <li><strong>Adding Tax:</strong> $\text{Total} = \text{Pre-Tax Price} \times (1 + \frac{\text{Rate}}{100})$.</li>
                <li><strong>Reverse Sales Tax:</strong> $\text{Pre-Tax Price} = \frac{\text{Total Paid}}{1 + \frac{\text{Rate}}{100}}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabForwardBtn = document.getElementById('tabForwardBtn');
    const tabReverseBtn = document.getElementById('tabReverseBtn');
    const tabCombinedBtn = document.getElementById('tabCombinedBtn');

    const modeForward = document.getElementById('modeForward');
    const modeReverse = document.getElementById('modeReverse');
    const modeCombined = document.getElementById('modeCombined');

    const fwdAmount = document.getElementById('fwdAmount');
    const fwdRate = document.getElementById('fwdRate');
    const fwdStateSelect = document.getElementById('fwdStateSelect');

    const revAmount = document.getElementById('revAmount');
    const revRate = document.getElementById('revRate');

    const combAmount = document.getElementById('combAmount');
    const combState = document.getElementById('combState');
    const combCounty = document.getElementById('combCounty');
    const combCity = document.getElementById('combCity');

    const heroResLbl = document.getElementById('heroResLbl');
    const resTaxBig = document.getElementById('resTaxBig');
    const resSummary = document.getElementById('resSummary');

    const stTaxAmount = document.getElementById('stTaxAmount');
    const stPreTax = document.getElementById('stPreTax');
    const stEffectiveRate = document.getElementById('stEffectiveRate');
    const stMultiplier = document.getElementById('stMultiplier');

    let activeTab = 'forward';

    function setTab(tab) {
        activeTab = tab;
        [tabForwardBtn, tabReverseBtn, tabCombinedBtn].forEach(b => b.classList.remove('active'));
        [modeForward, modeReverse, modeCombined].forEach(m => m.style.display = 'none');

        if (tab === 'forward') {
            tabForwardBtn.classList.add('active');
            modeForward.style.display = 'block';
            heroResLbl.textContent = 'Total Final Price (With Tax)';
            calcForward();
        } else if (tab === 'reverse') {
            tabReverseBtn.classList.add('active');
            modeReverse.style.display = 'block';
            heroResLbl.textContent = 'Original Pre-Tax Amount';
            calcReverse();
        } else if (tab === 'combined') {
            tabCombinedBtn.classList.add('active');
            modeCombined.style.display = 'block';
            heroResLbl.textContent = 'Total Final Price (With Tax)';
            calcCombined();
        }
    }

    tabForwardBtn.onclick = () => setTab('forward');
    tabReverseBtn.onclick = () => setTab('reverse');
    tabCombinedBtn.onclick = () => setTab('combined');

    function fmt(num) {
        return '$' + num.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function calcForward() {
        const p = parseFloat(fwdAmount.value) || 0;
        const r = parseFloat(fwdRate.value) || 0;

        const tax = p * (r / 100);
        const total = p + tax;

        resTaxBig.textContent = fmt(total);
        resSummary.textContent = `Includes ${fmt(tax)} in Sales Tax (${r.toFixed(2)}%)`;

        stTaxAmount.textContent = fmt(tax);
        stPreTax.textContent = fmt(p);
        stEffectiveRate.textContent = `${r.toFixed(2)}%`;
        stMultiplier.textContent = `${(1 + (r / 100)).toFixed(4)}\u00d7`;
    }

    function calcReverse() {
        const total = parseFloat(revAmount.value) || 0;
        const r = parseFloat(revRate.value) || 0;

        const mult = 1 + (r / 100);
        const preTax = mult > 0 ? total / mult : total;
        const tax = total - preTax;

        resTaxBig.textContent = fmt(preTax);
        resSummary.textContent = `Extracted ${fmt(tax)} Sales Tax from ${fmt(total)} Total Paid`;

        stTaxAmount.textContent = fmt(tax);
        stPreTax.textContent = fmt(preTax);
        stEffectiveRate.textContent = `${r.toFixed(2)}%`;
        stMultiplier.textContent = `${mult.toFixed(4)}\u00d7`;
    }

    function calcCombined() {
        const p = parseFloat(combAmount.value) || 0;
        const s = parseFloat(combState.value) || 0;
        const c = parseFloat(combCounty.value) || 0;
        const ct = parseFloat(combCity.value) || 0;

        const totalRate = s + c + ct;
        const tax = p * (totalRate / 100);
        const total = p + tax;

        resTaxBig.textContent = fmt(total);
        resSummary.textContent = `State: ${(p*(s/100)).toFixed(2)} \u2022 County: ${(p*(c/100)).toFixed(2)} \u2022 City: ${(p*(ct/100)).toFixed(2)}`;

        stTaxAmount.textContent = fmt(tax);
        stPreTax.textContent = fmt(p);
        stEffectiveRate.textContent = `${totalRate.toFixed(2)}%`;
        stMultiplier.textContent = `${(1 + (totalRate / 100)).toFixed(4)}\u00d7`;
    }

    fwdStateSelect.addEventListener('change', function() {
        if (this.value !== '') {
            fwdRate.value = this.value;
            calcForward();
        }
    });

    [fwdAmount, fwdRate].forEach(el => el.addEventListener('input', calcForward));
    [revAmount, revRate].forEach(el => el.addEventListener('input', calcReverse));
    [combAmount, combState, combCounty, combCity].forEach(el => el.addEventListener('input', calcCombined));

    calcForward();
});
</script>
@endsection
