@extends('layouts.app', ['title' => 'Electrical Power Calculator - DC, AC Single & 3-Phase kW, kVA & HP Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .elcCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .elcCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .elcCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(194, 65, 12, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .elcCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .elcCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .elcCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .elcTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .elcTabBtn {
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
    .elcTabBtn.active {
        background: #ffedd5;
        color: #ea580c;
    }

    /* Form Grids */
    .elcFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .elcField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .elcField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .elcInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .elcInput:focus {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }
    .elcSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .elcHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resElcBig {
        font-size: 38px;
        font-weight: 900;
        color: #fdba74;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .elcStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .elcStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .elcStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .elcStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .elcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .elcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="elcCalcWrap">
    <div class="elcCalcHeader">
        <div class="elcBadge"><i class="fas fa-bolt"></i> DC, AC Single-Phase &amp; 3-Phase Power Engine</div>
        <h1 class="elcCalcTitle">Electrical Power Calculator</h1>
        <p class="elcCalcSub">Calculate Real Power (Watts/kW), Apparent Power (kVA), Reactive Power (kVAR), Current, Horsepower (HP), and daily operating electricity costs.</p>
    </div>

    <div class="elcCalcCard">
        <!-- Tabs -->
        <div class="elcTabs">
            <button type="button" class="elcTabBtn active" id="tabElcSingle"><i class="fas fa-plug"></i> AC Single-Phase (120V / 240V)</button>
            <button type="button" class="elcTabBtn" id="tabElcThree"><i class="fas fa-network-wired"></i> AC 3-Phase (208V / 480V)</button>
            <button type="button" class="elcTabBtn" id="tabElcDc"><i class="fas fa-car-battery"></i> DC Direct Current (12V / 24V / 48V)</button>
        </div>

        <!-- Mode 1: AC Single Phase Form -->
        <div class="elcFormGrid" id="gridElcSingle">
            <div class="elcField">
                <label for="voltageSingle">Voltage (Volts - V):</label>
                <input type="number" id="voltageSingle" class="elcInput" value="120" min="1" step="any">
            </div>
            <div class="elcField">
                <label for="currentSingle">Current (Amps - A):</label>
                <input type="number" id="currentSingle" class="elcInput" value="15" min="0.1" step="any">
            </div>
            <div class="elcField">
                <label for="pfSingle">Power Factor (PF - cos θ):</label>
                <input type="number" id="pfSingle" class="elcInput" value="0.95" min="0.1" max="1.0" step="0.01">
            </div>
        </div>

        <!-- Mode 2: AC 3-Phase Form -->
        <div class="elcFormGrid" id="gridElcThree" style="display: none;">
            <div class="elcField">
                <label for="voltageThree">Line-to-Line Voltage (V_LL):</label>
                <input type="number" id="voltageThree" class="elcInput" value="480" min="1" step="any">
            </div>
            <div class="elcField">
                <label for="currentThree">Phase Current (Amps - A):</label>
                <input type="number" id="currentThree" class="elcInput" value="30" min="0.1" step="any">
            </div>
            <div class="elcField">
                <label for="pfThree">Power Factor (PF - cos θ):</label>
                <input type="number" id="pfThree" class="elcInput" value="0.85" min="0.1" max="1.0" step="0.01">
            </div>
        </div>

        <!-- Mode 3: DC Form -->
        <div class="elcFormGrid" id="gridElcDc" style="display: none;">
            <div class="elcField">
                <label for="voltageDc">DC Voltage (Volts - V):</label>
                <input type="number" id="voltageDc" class="elcInput" value="12" min="0.1" step="any">
            </div>
            <div class="elcField">
                <label for="currentDc">DC Current (Amps - A):</label>
                <input type="number" id="currentDc" class="elcInput" value="25" min="0.1" step="any">
            </div>
            <div class="elcField">
                <label for="dcMode">Circuit Parameter:</label>
                <select id="dcMode" class="elcSelect">
                    <option value="vi" selected>P = Voltage × Current</option>
                </select>
            </div>
        </div>

        <!-- Energy Usage & Cost Settings Form -->
        <div class="elcFormGrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="elcField">
                <label for="hoursPerDay">Operating Hours per Day:</label>
                <input type="number" id="hoursPerDay" class="elcInput" value="8" min="0.5" max="24" step="0.5">
            </div>
            <div class="elcField">
                <label for="costPerKwh">Electricity Rate ($/kWh):</label>
                <input type="number" id="costPerKwh" class="elcInput" value="0.16" min="0" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_34cc2a1c" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Electrical Power
            </button>
            <button type="button" id="btnResetTool_34cc2a1c" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="elcHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroElcLbl">Real Electrical Power (P)</div>
            <div class="resElcBig" id="resElcBig">1.71 kW (1,710 Watts)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resElcSummary">Apparent: 1.80 kVA &bull; Mechanical: 2.29 HP &bull; Daily Cost: $2.19/day &bull; 13.68 kWh/day</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-microchip" style="color: #ea580c;"></i> Comprehensive Electrical Power Engineering Specs:</div>
        <div class="elcStatsGrid">
            <div class="elcStatBox">
                <div class="elcStatLbl">Active Power (Watts / kW)</div>
                <div class="elcStatVal" id="stKw" style="color: #ea580c;">1.71 kW (1,710 W)</div>
            </div>
            <div class="elcStatBox">
                <div class="elcStatLbl">Apparent Power (kVA / VA)</div>
                <div class="elcStatVal" id="stKva" style="color: #0284c7;">1.80 kVA (1,800 VA)</div>
            </div>
            <div class="elcStatBox">
                <div class="elcStatLbl">Reactive Power (kVAR)</div>
                <div class="elcStatVal" id="stKvar" style="color: #9333ea;">0.56 kVAR</div>
            </div>
            <div class="elcStatBox">
                <div class="elcStatLbl">Mechanical Horsepower (HP)</div>
                <div class="elcStatVal" id="stHp" style="color: #059669;">2.29 HP</div>
            </div>
            <div class="elcStatBox">
                <div class="elcStatLbl">Heat Output (BTU / hr)</div>
                <div class="elcStatVal" id="stBtu" style="color: #db2777;">5,835 BTU/hr</div>
            </div>
            <div class="elcStatBox">
                <div class="elcStatLbl">Monthly Energy Cost (30 Days)</div>
                <div class="elcStatVal" id="stMonthCost" style="color: #0d9488;">$65.66 / mo</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="elcGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Electrical Power Formulas &amp; Definitions</h4>
            <ul class="elcGuideList">
                <li><strong>DC Direct Current:</strong> $P = V \times I$ (Watts $=$ Volts $\times$ Amps).</li>
                <li><strong>AC Single-Phase Power:</strong> $P = V \times I \times \text{PF}$ (Real Power) and $S = V \times I$ (Apparent Power in VA).</li>
                <li><strong>AC 3-Phase Power (Line-to-Line):</strong> $P = \sqrt{3} \times V_{LL} \times I \times \text{PF} \approx 1.732 \times V_{LL} \times I \times \text{PF}$.</li>
                <li><strong>Horsepower Equivalence:</strong> $1\text{ Metric / Electrical HP} = 745.7\text{ Watts} = 0.746\text{ kW}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabElcSingle = document.getElementById('tabElcSingle');
    const tabElcThree = document.getElementById('tabElcThree');
    const tabElcDc = document.getElementById('tabElcDc');

    const gridElcSingle = document.getElementById('gridElcSingle');
    const gridElcThree = document.getElementById('gridElcThree');
    const gridElcDc = document.getElementById('gridElcDc');

    const hoursPerDay = document.getElementById('hoursPerDay');
    const costPerKwh = document.getElementById('costPerKwh');

    const resElcBig = document.getElementById('resElcBig');
    const resElcSummary = document.getElementById('resElcSummary');

    const stKw = document.getElementById('stKw');
    const stKva = document.getElementById('stKva');
    const stKvar = document.getElementById('stKvar');
    const stHp = document.getElementById('stHp');
    const stBtu = document.getElementById('stBtu');
    const stMonthCost = document.getElementById('stMonthCost');

    let mode = 'single'; // 'single', 'three', 'dc'

    function setTab(m) {
        mode = m;
        [tabElcSingle, tabElcThree, tabElcDc].forEach(t => t.classList.remove('active'));
        [gridElcSingle, gridElcThree, gridElcDc].forEach(g => g.style.display = 'none');

        if (m === 'single') {
            tabElcSingle.classList.add('active');
            gridElcSingle.style.display = 'grid';
        } else if (m === 'three') {
            tabElcThree.classList.add('active');
            gridElcThree.style.display = 'grid';
        } else if (m === 'dc') {
            tabElcDc.classList.add('active');
            gridElcDc.style.display = 'grid';
        }
        calculate();
    }

    tabElcSingle.onclick = () => setTab('single');
    tabElcThree.onclick = () => setTab('three');
    tabElcDc.onclick = () => setTab('dc');

    function calculate() {
        let realWatts = 0;
        let apparentVa = 0;
        let reactiveVar = 0;

        if (mode === 'single') {
            const v = parseFloat(document.getElementById('voltageSingle').value) || 0;
            const i = parseFloat(document.getElementById('currentSingle').value) || 0;
            const pf = parseFloat(document.getElementById('pfSingle').value) || 1.0;

            apparentVa = v * i;
            realWatts = apparentVa * pf;
            reactiveVar = Math.sqrt(Math.max(0, Math.pow(apparentVa, 2) - Math.pow(realWatts, 2)));
        } else if (mode === 'three') {
            const v = parseFloat(document.getElementById('voltageThree').value) || 0;
            const i = parseFloat(document.getElementById('currentThree').value) || 0;
            const pf = parseFloat(document.getElementById('pfThree').value) || 1.0;

            apparentVa = Math.sqrt(3) * v * i;
            realWatts = apparentVa * pf;
            reactiveVar = Math.sqrt(Math.max(0, Math.pow(apparentVa, 2) - Math.pow(realWatts, 2)));
        } else if (mode === 'dc') {
            const v = parseFloat(document.getElementById('voltageDc').value) || 0;
            const i = parseFloat(document.getElementById('currentDc').value) || 0;

            realWatts = v * i;
            apparentVa = realWatts;
            reactiveVar = 0;
        }

        const realKw = realWatts / 1000;
        const apparentKva = apparentVa / 1000;
        const reactiveKvar = reactiveVar / 1000;

        const hp = realWatts / 745.7;
        const btuHr = realWatts * 3.412142;

        const hrs = parseFloat(hoursPerDay.value) || 8;
        const rate = parseFloat(costPerKwh.value) || 0.16;

        const dailyKwh = realKw * hrs;
        const dailyCost = dailyKwh * rate;
        const monthlyCost = dailyCost * 30;

        resElcBig.textContent = realKw >= 1 ? `${realKw.toFixed(2)} kW (${realWatts.toFixed(0)} W)` : `${realWatts.toFixed(1)} Watts`;
        resElcSummary.textContent = `Apparent: ${apparentKva.toFixed(2)} kVA \u2022 Mechanical: ${hp.toFixed(2)} HP \u2022 Energy: ${dailyKwh.toFixed(2)} kWh/day \u2022 Daily Cost: $${dailyCost.toFixed(2)}`;

        stKw.textContent = `${realKw.toFixed(2)} kW (${realWatts.toFixed(0)} W)`;
        stKva.textContent = `${apparentKva.toFixed(2)} kVA (${apparentVa.toFixed(0)} VA)`;
        stKvar.textContent = `${reactiveKvar.toFixed(2)} kVAR`;
        stHp.textContent = `${hp.toFixed(2)} HP`;
        stBtu.textContent = `${Math.round(btuHr).toLocaleString()} BTU/hr`;
        stMonthCost.textContent = `$${monthlyCost.toFixed(2)} / mo`;
    }

    document.querySelectorAll('.elcInput, .elcSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_34cc2a1c');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_34cc2a1c');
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
