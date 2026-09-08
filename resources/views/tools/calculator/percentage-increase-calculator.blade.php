@extends('layouts.app', ['title' => 'Percentage Increase Calculator - Growth Rate & Percentage Change', 'platforms' => $platforms])

@section('content')
<style>
    .pctIncCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pctIncCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pctIncCalcBadge {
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
    .pctIncCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pctIncCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pctIncCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .pctIncTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .pctIncTabBtn {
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
    .pctIncTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .pctIncFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pctIncField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .pctIncField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .pctIncInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .pctIncInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .pctIncHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resIncBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .pctIncStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .pctIncStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .pctIncStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .pctIncStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .pctIncGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pctIncGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pctIncCalcWrap">
    <div class="pctIncCalcHeader">
        <div class="pctIncCalcBadge"><i class="fas fa-arrow-trend-up"></i> Percentage Growth & Rate of Change</div>
        <h1 class="pctIncCalcTitle">Percentage Increase Calculator</h1>
        <p class="pctIncCalcSub">Calculate percentage growth between two numbers, add a percentage to any initial value, or reverse-calculate the starting base value.</p>
    </div>

    <div class="pctIncCard">
        <!-- Tabs -->
        <div class="pctIncTabs">
            <button type="button" class="pctIncTabBtn active" id="tabBetweenBtn"><i class="fas fa-arrows-left-right"></i> Percentage Increase Between 2 Values</button>
            <button type="button" class="pctIncTabBtn" id="tabAddPctBtn"><i class="fas fa-plus"></i> Increase Value by %</button>
            <button type="button" class="pctIncTabBtn" id="tabReverseBtn"><i class="fas fa-rotate-left"></i> Find Original Before % Increase</button>
        </div>

        <!-- Mode 1: Increase Between 2 Values -->
        <div id="modeBetween">
            <div class="pctIncFormGrid">
                <div class="pctIncField">
                    <label for="bInitial"><i class="fas fa-circle-dot" style="color: #64748b;"></i> Initial Value ($ or Units):</label>
                    <input type="number" id="bInitial" class="pctIncInput" value="80" step="any">
                </div>

                <div class="pctIncField">
                    <label for="bFinal"><i class="fas fa-flag-checkered" style="color: #059669;"></i> Final / New Value ($ or Units):</label>
                    <input type="number" id="bFinal" class="pctIncInput" value="120" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 2: Increase Value by % -->
        <div id="modeAddPct" style="display: none;">
            <div class="pctIncFormGrid">
                <div class="pctIncField">
                    <label for="aInitial"><i class="fas fa-circle-dot" style="color: #64748b;"></i> Starting Number:</label>
                    <input type="number" id="aInitial" class="pctIncInput" value="250" step="any">
                </div>

                <div class="pctIncField">
                    <label for="aPct"><i class="fas fa-percent" style="color: #059669;"></i> Percentage to Add (%):</label>
                    <input type="number" id="aPct" class="pctIncInput" value="15" min="0" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 3: Reverse Original Value -->
        <div id="modeReverse" style="display: none;">
            <div class="pctIncFormGrid">
                <div class="pctIncField">
                    <label for="rFinal"><i class="fas fa-flag-checkered" style="color: #059669;"></i> Final Increased Value:</label>
                    <input type="number" id="rFinal" class="pctIncInput" value="287.50" step="any">
                </div>

                <div class="pctIncField">
                    <label for="rPct"><i class="fas fa-percent" style="color: #4f46e5;"></i> Growth Percentage That Was Applied (%):</label>
                    <input type="number" id="rPct" class="pctIncInput" value="15" min="0" step="any">
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="pctIncHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Percentage Increase</div>
            <div class="resIncBig" id="resIncBig">+50.00%</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Grew by +40.00 from 80.00 to 120.00 (1.5000&times; multiplier)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="pctIncStatsGrid">
            <div class="pctIncStatBox">
                <div class="pctIncStatLbl" id="stBox1Lbl">Absolute Change</div>
                <div class="pctIncStatVal" id="stBox1" style="color: #059669;">+40.00</div>
            </div>
            <div class="pctIncStatBox">
                <div class="pctIncStatLbl" id="stBox2Lbl">Growth Multiplier</div>
                <div class="pctIncStatVal" id="stBox2" style="color: #2563eb;">1.5000&times;</div>
            </div>
            <div class="pctIncStatBox">
                <div class="pctIncStatLbl" id="stBox3Lbl">New Total / Relative Ratio</div>
                <div class="pctIncStatVal" id="stBox3" style="color: #ea580c;">150.00%</div>
            </div>
            <div class="pctIncStatBox">
                <div class="pctIncStatLbl" id="stBox4Lbl">Base Comparison</div>
                <div class="pctIncStatVal" id="stBox4">80.00 &rarr; 120.00</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pctIncGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Percentage Increase Formula</h4>
            <ul class="pctIncGuideList">
                <li><strong>Percentage Growth:</strong> $\text{Percentage Increase} = \frac{\text{Final Value} - \text{Initial Value}}{|\text{Initial Value}|} \times 100\%$.</li>
                <li><strong>Multiplier Method:</strong> $\text{New Value} = \text{Initial Value} \times (1 + \frac{\text{Percentage}}{100})$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBetweenBtn = document.getElementById('tabBetweenBtn');
    const tabAddPctBtn = document.getElementById('tabAddPctBtn');
    const tabReverseBtn = document.getElementById('tabReverseBtn');

    const modeBetween = document.getElementById('modeBetween');
    const modeAddPct = document.getElementById('modeAddPct');
    const modeReverse = document.getElementById('modeReverse');

    const bInitial = document.getElementById('bInitial');
    const bFinal = document.getElementById('bFinal');

    const aInitial = document.getElementById('aInitial');
    const aPct = document.getElementById('aPct');

    const rFinal = document.getElementById('rFinal');
    const rPct = document.getElementById('rPct');

    const heroResLbl = document.getElementById('heroResLbl');
    const resIncBig = document.getElementById('resIncBig');
    const resSummary = document.getElementById('resSummary');

    const stBox1Lbl = document.getElementById('stBox1Lbl');
    const stBox1 = document.getElementById('stBox1');
    const stBox2Lbl = document.getElementById('stBox2Lbl');
    const stBox2 = document.getElementById('stBox2');
    const stBox3Lbl = document.getElementById('stBox3Lbl');
    const stBox3 = document.getElementById('stBox3');
    const stBox4Lbl = document.getElementById('stBox4Lbl');
    const stBox4 = document.getElementById('stBox4');

    let activeTab = 'between';

    function setTab(tab) {
        activeTab = tab;
        [tabBetweenBtn, tabAddPctBtn, tabReverseBtn].forEach(b => b.classList.remove('active'));
        [modeBetween, modeAddPct, modeReverse].forEach(m => m.style.display = 'none');

        if (tab === 'between') {
            tabBetweenBtn.classList.add('active');
            modeBetween.style.display = 'block';
            heroResLbl.textContent = 'Percentage Increase';
            stBox1Lbl.textContent = 'Absolute Change';
            stBox2Lbl.textContent = 'Growth Multiplier';
            stBox3Lbl.textContent = 'New % of Original';
            stBox4Lbl.textContent = 'Base Comparison';
            calcBetween();
        } else if (tab === 'add') {
            tabAddPctBtn.classList.add('active');
            modeAddPct.style.display = 'block';
            heroResLbl.textContent = 'New Increased Value';
            stBox1Lbl.textContent = 'Amount Added';
            stBox2Lbl.textContent = 'Growth Multiplier';
            stBox3Lbl.textContent = 'Starting Base';
            stBox4Lbl.textContent = 'Percentage Added';
            calcAdd();
        } else if (tab === 'reverse') {
            tabReverseBtn.classList.add('active');
            modeReverse.style.display = 'block';
            heroResLbl.textContent = 'Original Starting Value';
            stBox1Lbl.textContent = 'Increase Amount';
            stBox2Lbl.textContent = 'Discount Multiplier';
            stBox3Lbl.textContent = 'Final Value';
            stBox4Lbl.textContent = 'Applied Growth %';
            calcReverse();
        }
    }

    tabBetweenBtn.onclick = () => setTab('between');
    tabAddPctBtn.onclick = () => setTab('add');
    tabReverseBtn.onclick = () => setTab('reverse');

    function fmt(n) {
        return n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function calcBetween() {
        const init = parseFloat(bInitial.value) || 0;
        const fin = parseFloat(bFinal.value) || 0;

        const diff = fin - init;
        const pct = init !== 0 ? (diff / Math.abs(init)) * 100 : 0;
        const mult = init !== 0 ? (fin / init) : 1;
        const relRatio = init !== 0 ? (fin / init) * 100 : 100;

        const isInc = pct >= 0;
        resIncBig.textContent = `${isInc ? '+' : ''}${pct.toFixed(2)}%`;
        resIncBig.style.color = isInc ? '#34d399' : '#f87171';
        resSummary.textContent = `${isInc ? 'Grew' : 'Decreased'} by ${isInc ? '+' : ''}${fmt(diff)} from ${fmt(init)} to ${fmt(fin)} (${mult.toFixed(4)}\u00d7 multiplier)`;

        stBox1.textContent = `${isInc ? '+' : ''}${fmt(diff)}`;
        stBox1.style.color = isInc ? '#059669' : '#ef4444';
        stBox2.textContent = `${mult.toFixed(4)}\u00d7`;
        stBox3.textContent = `${relRatio.toFixed(2)}%`;
        stBox4.textContent = `${fmt(init)} \u2192 ${fmt(fin)}`;
    }

    function calcAdd() {
        const init = parseFloat(aInitial.value) || 0;
        const pct = parseFloat(aPct.value) || 0;

        const mult = 1 + (pct / 100);
        const addAmt = init * (pct / 100);
        const finalVal = init + addAmt;

        resIncBig.textContent = fmt(finalVal);
        resIncBig.style.color = '#34d399';
        resSummary.textContent = `Added +${fmt(addAmt)} (${pct.toFixed(2)}%) to starting value of ${fmt(init)}`;

        stBox1.textContent = `+${fmt(addAmt)}`;
        stBox1.style.color = '#059669';
        stBox2.textContent = `${mult.toFixed(4)}\u00d7`;
        stBox3.textContent = fmt(init);
        stBox4.textContent = `+${pct.toFixed(2)}%`;
    }

    function calcReverse() {
        const fin = parseFloat(rFinal.value) || 0;
        const pct = parseFloat(rPct.value) || 0;

        const mult = 1 + (pct / 100);
        const orig = mult > 0 ? fin / mult : fin;
        const diff = fin - orig;

        resIncBig.textContent = fmt(orig);
        resIncBig.style.color = '#34d399';
        resSummary.textContent = `Original value was ${fmt(orig)} before gaining +${fmt(diff)} (+${pct.toFixed(2)}%) to reach ${fmt(fin)}`;

        stBox1.textContent = `+${fmt(diff)}`;
        stBox1.style.color = '#059669';
        stBox2.textContent = `${mult.toFixed(4)}\u00d7`;
        stBox3.textContent = fmt(fin);
        stBox4.textContent = `+${pct.toFixed(2)}%`;
    }

    [bInitial, bFinal].forEach(el => el.addEventListener('input', calcBetween));
    [aInitial, aPct].forEach(el => el.addEventListener('input', calcAdd));
    [rFinal, rPct].forEach(el => el.addEventListener('input', calcReverse));

    calcBetween();
});
</script>
@endsection
