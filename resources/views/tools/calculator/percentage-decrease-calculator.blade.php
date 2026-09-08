@extends('layouts.app', ['title' => 'Percentage Decrease Calculator - Percentage Reduction & Markdown Solver', 'platforms' => $platforms])

@section('content')
<style>
    .pctDecCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pctDecCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pctDecCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pctDecCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pctDecCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pctDecCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .pctDecTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .pctDecTabBtn {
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
    .pctDecTabBtn.active {
        background: #fef2f2;
        color: #dc2626;
    }

    /* Form Grids */
    .pctDecFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pctDecField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .pctDecField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .pctDecInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .pctDecInput:focus {
        outline: none;
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }

    /* Hero Banner */
    .pctDecHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resDecBig {
        font-size: 42px;
        font-weight: 900;
        color: #f87171;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .pctDecStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .pctDecStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .pctDecStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .pctDecStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .pctDecGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pctDecGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pctDecCalcWrap">
    <div class="pctDecCalcHeader">
        <div class="pctDecCalcBadge"><i class="fas fa-arrow-trend-down"></i> Percentage Reduction, Markdowns & Depreciation</div>
        <h1 class="pctDecCalcTitle">Percentage Decrease Calculator</h1>
        <p class="pctDecCalcSub">Calculate percentage reduction between two values, discount a starting value by a percentage, or reverse-calculate the pre-decrease base number.</p>
    </div>

    <div class="pctDecCard">
        <!-- Tabs -->
        <div class="pctDecTabs">
            <button type="button" class="pctDecTabBtn active" id="tabBetweenBtn"><i class="fas fa-arrows-left-right"></i> Percentage Decrease Between 2 Values</button>
            <button type="button" class="pctDecTabBtn" id="tabSubPctBtn"><i class="fas fa-minus"></i> Decrease Value by %</button>
            <button type="button" class="pctDecTabBtn" id="tabReverseBtn"><i class="fas fa-rotate-left"></i> Find Original Before % Decrease</button>
        </div>

        <!-- Mode 1: Decrease Between 2 Values -->
        <div id="modeBetween">
            <div class="pctDecFormGrid">
                <div class="pctDecField">
                    <label for="bInitial"><i class="fas fa-circle-dot" style="color: #64748b;"></i> Initial Value ($ or Units):</label>
                    <input type="number" id="bInitial" class="pctDecInput" value="150" step="any">
                </div>

                <div class="pctDecField">
                    <label for="bFinal"><i class="fas fa-flag-checkered" style="color: #dc2626;"></i> Final / Reduced Value ($ or Units):</label>
                    <input type="number" id="bFinal" class="pctDecInput" value="105" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 2: Decrease Value by % -->
        <div id="modeSubPct" style="display: none;">
            <div class="pctDecFormGrid">
                <div class="pctDecField">
                    <label for="sInitial"><i class="fas fa-circle-dot" style="color: #64748b;"></i> Starting Number:</label>
                    <input type="number" id="sInitial" class="pctDecInput" value="200" step="any">
                </div>

                <div class="pctDecField">
                    <label for="sPct"><i class="fas fa-percent" style="color: #dc2626;"></i> Percentage to Deduct (%):</label>
                    <input type="number" id="sPct" class="pctDecInput" value="25" min="0" max="100" step="any">
                </div>
            </div>
        </div>

        <!-- Mode 3: Reverse Original Value -->
        <div id="modeReverse" style="display: none;">
            <div class="pctDecFormGrid">
                <div class="pctDecField">
                    <label for="rFinal"><i class="fas fa-flag-checkered" style="color: #dc2626;"></i> Final Reduced Value:</label>
                    <input type="number" id="rFinal" class="pctDecInput" value="120.00" step="any">
                </div>

                <div class="pctDecField">
                    <label for="rPct"><i class="fas fa-percent" style="color: #4f46e5;"></i> Reduction % That Was Deducted (%):</label>
                    <input type="number" id="rPct" class="pctDecInput" value="20" min="0" max="99.9" step="any">
                </div>
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="pctDecHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Percentage Decrease</div>
            <div class="resDecBig" id="resDecBig">-30.00%</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Decreased by -45.00 from 150.00 to 105.00 (0.7000&times; multiplier)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="pctDecStatsGrid">
            <div class="pctDecStatBox">
                <div class="pctDecStatLbl" id="stBox1Lbl">Absolute Reduction</div>
                <div class="pctDecStatVal" id="stBox1" style="color: #dc2626;">-45.00</div>
            </div>
            <div class="pctDecStatBox">
                <div class="pctDecStatLbl" id="stBox2Lbl">Remaining Factor Multiplier</div>
                <div class="pctDecStatVal" id="stBox2" style="color: #2563eb;">0.7000&times;</div>
            </div>
            <div class="pctDecStatBox">
                <div class="pctDecStatLbl" id="stBox3Lbl">Remaining Ratio %</div>
                <div class="pctDecStatVal" id="stBox3" style="color: #10b981;">70.00%</div>
            </div>
            <div class="pctDecStatBox">
                <div class="pctDecStatLbl" id="stBox4Lbl">Base Comparison</div>
                <div class="pctDecStatVal" id="stBox4">150.00 &rarr; 105.00</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="pctDecGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #dc2626;"></i> Percentage Decrease Formula</h4>
            <ul class="pctDecGuideList">
                <li><strong>Percentage Reduction:</strong> $\text{Percentage Decrease} = \frac{\text{Initial Value} - \text{Final Value}}{\text{Initial Value}} \times 100\%$.</li>
                <li><strong>Multiplier Method:</strong> $\text{Reduced Value} = \text{Initial Value} \times (1 - \frac{\text{Percentage}}{100})$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabBetweenBtn = document.getElementById('tabBetweenBtn');
    const tabSubPctBtn = document.getElementById('tabSubPctBtn');
    const tabReverseBtn = document.getElementById('tabReverseBtn');

    const modeBetween = document.getElementById('modeBetween');
    const modeSubPct = document.getElementById('modeSubPct');
    const modeReverse = document.getElementById('modeReverse');

    const bInitial = document.getElementById('bInitial');
    const bFinal = document.getElementById('bFinal');

    const sInitial = document.getElementById('sInitial');
    const sPct = document.getElementById('sPct');

    const rFinal = document.getElementById('rFinal');
    const rPct = document.getElementById('rPct');

    const heroResLbl = document.getElementById('heroResLbl');
    const resDecBig = document.getElementById('resDecBig');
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
        [tabBetweenBtn, tabSubPctBtn, tabReverseBtn].forEach(b => b.classList.remove('active'));
        [modeBetween, modeSubPct, modeReverse].forEach(m => m.style.display = 'none');

        if (tab === 'between') {
            tabBetweenBtn.classList.add('active');
            modeBetween.style.display = 'block';
            heroResLbl.textContent = 'Percentage Decrease';
            stBox1Lbl.textContent = 'Absolute Reduction';
            stBox2Lbl.textContent = 'Remaining Factor Multiplier';
            stBox3Lbl.textContent = 'Remaining % of Original';
            stBox4Lbl.textContent = 'Base Comparison';
            calcBetween();
        } else if (tab === 'sub') {
            tabSubPctBtn.classList.add('active');
            modeSubPct.style.display = 'block';
            heroResLbl.textContent = 'New Reduced Value';
            stBox1Lbl.textContent = 'Amount Subtracted';
            stBox2Lbl.textContent = 'Remaining Multiplier';
            stBox3Lbl.textContent = 'Starting Base';
            stBox4Lbl.textContent = 'Percentage Deducted';
            calcSub();
        } else if (tab === 'reverse') {
            tabReverseBtn.classList.add('active');
            modeReverse.style.display = 'block';
            heroResLbl.textContent = 'Original Starting Value';
            stBox1Lbl.textContent = 'Deducted Amount';
            stBox2Lbl.textContent = 'Applied Multiplier';
            stBox3Lbl.textContent = 'Final Reduced Value';
            stBox4Lbl.textContent = 'Applied Reduction %';
            calcReverse();
        }
    }

    tabBetweenBtn.onclick = () => setTab('between');
    tabSubPctBtn.onclick = () => setTab('sub');
    tabReverseBtn.onclick = () => setTab('reverse');

    function fmt(n) {
        return n.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2});
    }

    function calcBetween() {
        const init = parseFloat(bInitial.value) || 0;
        const fin = parseFloat(bFinal.value) || 0;

        const diff = init - fin;
        const pct = init !== 0 ? (diff / Math.abs(init)) * 100 : 0;
        const mult = init !== 0 ? (fin / init) : 1;
        const remRatio = init !== 0 ? (fin / init) * 100 : 100;

        const isDec = pct >= 0;
        resDecBig.textContent = `${isDec ? '-' : '+'}${Math.abs(pct).toFixed(2)}%`;
        resDecBig.style.color = isDec ? '#f87171' : '#34d399';
        resSummary.textContent = `${isDec ? 'Decreased' : 'Grew'} by ${isDec ? '-' : '+'}${fmt(Math.abs(diff))} from ${fmt(init)} to ${fmt(fin)} (${mult.toFixed(4)}\u00d7 multiplier)`;

        stBox1.textContent = `${isDec ? '-' : '+'}${fmt(Math.abs(diff))}`;
        stBox1.style.color = isDec ? '#dc2626' : '#059669';
        stBox2.textContent = `${mult.toFixed(4)}\u00d7`;
        stBox3.textContent = `${remRatio.toFixed(2)}%`;
        stBox4.textContent = `${fmt(init)} \u2192 ${fmt(fin)}`;
    }

    function calcSub() {
        const init = parseFloat(sInitial.value) || 0;
        const pct = parseFloat(sPct.value) || 0;

        const mult = 1 - (pct / 100);
        const subAmt = init * (pct / 100);
        const finalVal = init - subAmt;

        resDecBig.textContent = fmt(finalVal);
        resDecBig.style.color = '#38bdf8';
        resSummary.textContent = `Deducted -${fmt(subAmt)} (-${pct.toFixed(2)}%) from initial value of ${fmt(init)}`;

        stBox1.textContent = `-${fmt(subAmt)}`;
        stBox1.style.color = '#dc2626';
        stBox2.textContent = `${mult.toFixed(4)}\u00d7`;
        stBox3.textContent = fmt(init);
        stBox4.textContent = `-${pct.toFixed(2)}%`;
    }

    function calcReverse() {
        const fin = parseFloat(rFinal.value) || 0;
        const pct = parseFloat(rPct.value) || 0;

        const mult = 1 - (pct / 100);
        const orig = mult > 0 ? fin / mult : fin;
        const diff = orig - fin;

        resDecBig.textContent = fmt(orig);
        resDecBig.style.color = '#38bdf8';
        resSummary.textContent = `Original value was ${fmt(orig)} before losing -${fmt(diff)} (-${pct.toFixed(2)}%) to reach ${fmt(fin)}`;

        stBox1.textContent = `-${fmt(diff)}`;
        stBox1.style.color = '#dc2626';
        stBox2.textContent = `${mult.toFixed(4)}\u00d7`;
        stBox3.textContent = fmt(fin);
        stBox4.textContent = `-${pct.toFixed(2)}%`;
    }

    [bInitial, bFinal].forEach(el => el.addEventListener('input', calcBetween));
    [sInitial, sPct].forEach(el => el.addEventListener('input', calcSub));
    [rFinal, rPct].forEach(el => el.addEventListener('input', calcReverse));

    calcBetween();
});
</script>
@endsection
