@extends('layouts.app', ['title' => 'Current Calculator - Amperage (Amps), Ohm\'s Law & Breaker Sizing', 'platforms' => $platforms])

@section('content')
<style>
    .curCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .curCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .curCalcBadge {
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
    .curCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .curCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .curCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .curTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .curTabBtn {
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
    .curTabBtn.active {
        background: #fee2e2;
        color: #dc2626;
    }

    /* Form Grids */
    .curFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .curField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .curField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .curInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .curInput:focus {
        outline: none;
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }
    .curSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .curHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resCurBig {
        font-size: 38px;
        font-weight: 900;
        color: #f87171;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .curStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .curStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .curStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .curStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .curGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .curGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="curCalcWrap">
    <div class="curCalcHeader">
        <div class="curCalcBadge"><i class="fas fa-plug-circle-bolt"></i> Amperage (Amps), Circuit Breakers &amp; Wire Sizing</div>
        <h1 class="curCalcTitle">Current Calculator</h1>
        <p class="curCalcSub">Calculate electric current in Amperes ($I = V / R$, $I = P / V$, $I = \sqrt{P / R}$), 3-phase load amps, and recommended circuit breaker sizes.</p>
    </div>

    <div class="curCalcCard">
        <!-- Tabs -->
        <div class="curTabs">
            <button type="button" class="curTabBtn active" id="tabCurOhms"><i class="fas fa-microchip"></i> Ohm's &amp; Watt's Law Current</button>
            <button type="button" class="curTabBtn" id="tabCurPower"><i class="fas fa-bolt"></i> AC Single &amp; 3-Phase Load Amps</button>
            <button type="button" class="curTabBtn" id="tabCurCharge"><i class="fas fa-atom"></i> Electric Charge &amp; Time ($I = Q/t$)</button>
        </div>

        <!-- Mode 1: Ohm's & Watt's Law Form -->
        <div class="curFormGrid" id="gridCurOhms">
            <div class="curField">
                <label for="solveCurMode">Solve Current (I) Using:</label>
                <select id="solveCurMode" class="curSelect">
                    <option value="vr" selected>Voltage (V) &amp; Resistance (R) &mdash; [I = V / R]</option>
                    <option value="pv">Power (P) &amp; Voltage (V) &mdash; [I = P / V]</option>
                    <option value="pr">Power (P) &amp; Resistance (R) &mdash; [I = √(P / R)]</option>
                </select>
            </div>
            <div class="curField" id="fieldCurV">
                <label for="inCurVoltage">Voltage (Volts - V):</label>
                <input type="number" id="inCurVoltage" class="curInput" value="120" min="0.1" step="any">
            </div>
            <div class="curField" id="fieldCurR">
                <label for="inCurResistance">Resistance (Ohms - Ω):</label>
                <input type="number" id="inCurResistance" class="curInput" value="8" min="0.001" step="any">
            </div>
            <div class="curField" id="fieldCurP" style="display: none;">
                <label for="inCurPower">Power (Watts - W):</label>
                <input type="number" id="inCurPower" class="curInput" value="1800" min="0.1" step="any">
            </div>
        </div>

        <!-- Mode 2: AC Load Amps Form -->
        <div class="curFormGrid" id="gridCurPower" style="display: none;">
            <div class="curField">
                <label for="loadPhase">System Phase Configuration:</label>
                <select id="loadPhase" class="curSelect">
                    <option value="1" selected>Single-Phase (120V / 240V)</option>
                    <option value="3">3-Phase Line-to-Line (208V / 480V)</option>
                </select>
            </div>
            <div class="curField">
                <label for="loadKw">Appliance / Motor Power (kW):</label>
                <input type="number" id="loadKw" class="curInput" value="3.5" min="0.01" step="any">
            </div>
            <div class="curField">
                <label for="loadVoltage">System Voltage (Volts):</label>
                <input type="number" id="loadVoltage" class="curInput" value="240" min="1" step="any">
            </div>
            <div class="curField">
                <label for="loadPf">Power Factor (PF):</label>
                <input type="number" id="loadPf" class="curInput" value="0.90" min="0.1" max="1.0" step="0.01">
            </div>
        </div>

        <!-- Mode 3: Charge vs Time Form -->
        <div class="curFormGrid" id="gridCurCharge" style="display: none;">
            <div class="curField">
                <label for="chargeQ">Electric Charge (Coulombs - C):</label>
                <input type="number" id="chargeQ" class="curInput" value="600" min="0.001" step="any">
            </div>
            <div class="curField">
                <label for="timeSec">Time Duration (Seconds):</label>
                <input type="number" id="timeSec" class="curInput" value="60" min="0.001" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_aac948e4" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Current
            </button>
            <button type="button" id="btnResetTool_aac948e4" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="curHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroCurLbl">Calculated Electric Current (I)</div>
            <div class="resCurBig" id="resCurBig">15.00 Amps</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resCurSummary">Voltage: 120.0 V &bull; Resistance: 8.0 Ω &bull; Power: 1,800 Watts &bull; Breaker: 20A (12 AWG)</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-shield-halved" style="color: #dc2626;"></i> Complete Amperage &amp; NEC Breaker Specs:</div>
        <div class="curStatsGrid">
            <div class="curStatBox">
                <div class="curStatLbl">Current in Amperes (A)</div>
                <div class="curStatVal" id="stAmps" style="color: #dc2626;">15.00 A</div>
            </div>
            <div class="curStatBox">
                <div class="curStatLbl">Milliamps (mA) / Kiloamps (kA)</div>
                <div class="curStatVal" id="stMaKa" style="color: #0284c7;">15,000 mA (0.015 kA)</div>
            </div>
            <div class="curStatBox">
                <div class="curStatLbl">Recommended Circuit Breaker</div>
                <div class="curStatVal" id="stBreaker" style="color: #059669;">20 Amp Breaker</div>
            </div>
            <div class="curStatBox">
                <div class="curStatLbl">Minimum Copper Wire Gauge</div>
                <div class="curStatVal" id="stWire" style="color: #9333ea;">12 AWG Copper</div>
            </div>
            <div class="curStatBox">
                <div class="curStatLbl">Continuous Load Capacity (80%)</div>
                <div class="curStatVal" id="stContLoad" style="color: #ea580c;">16.0 A Continuous</div>
            </div>
            <div class="curStatBox">
                <div class="curStatLbl">Active Power Consumption</div>
                <div class="curStatVal" id="stPowerDis" style="color: #db2777;">1,800 Watts (1.80 kW)</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="curGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #dc2626;"></i> Electric Current &amp; Circuit Breaker Rules</h4>
            <ul class="curGuideList">
                <li><strong>Ohm's Law for Current:</strong> $I = \frac{V}{R}$, $I = \frac{P}{V}$, and $I = \sqrt{\frac{P}{R}}$.</li>
                <li><strong>Charge Over Time:</strong> $1\text{ Ampere} = 1\text{ Coulomb per second}$ ($I = \frac{Q}{t}$).</li>
                <li><strong>The NEC 80% Rule (Continuous Loads):</strong> For loads running 3 hours or longer, circuit breakers should only be loaded to $80\%$ of their rating (e.g. $16\text{A}$ max on a $20\text{A}$ breaker).</li>
                <li><strong>Standard Wire Sizes:</strong> $15\text{A} \rightarrow 14\text{ AWG}$, $20\text{A} \rightarrow 12\text{ AWG}$, $30\text{A} \rightarrow 10\text{ AWG}$, $40\text{A} \rightarrow 8\text{ AWG}$, $50\text{A} \rightarrow 6\text{ AWG}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabCurOhms = document.getElementById('tabCurOhms');
    const tabCurPower = document.getElementById('tabCurPower');
    const tabCurCharge = document.getElementById('tabCurCharge');

    const gridCurOhms = document.getElementById('gridCurOhms');
    const gridCurPower = document.getElementById('gridCurPower');
    const gridCurCharge = document.getElementById('gridCurCharge');

    const solveCurMode = document.getElementById('solveCurMode');
    const inCurVoltage = document.getElementById('inCurVoltage');
    const inCurResistance = document.getElementById('inCurResistance');
    const inCurPower = document.getElementById('inCurPower');

    const fieldCurV = document.getElementById('fieldCurV');
    const fieldCurR = document.getElementById('fieldCurR');
    const fieldCurP = document.getElementById('fieldCurP');

    const loadPhase = document.getElementById('loadPhase');
    const loadKw = document.getElementById('loadKw');
    const loadVoltage = document.getElementById('loadVoltage');
    const loadPf = document.getElementById('loadPf');

    const chargeQ = document.getElementById('chargeQ');
    const timeSec = document.getElementById('timeSec');

    const resCurBig = document.getElementById('resCurBig');
    const resCurSummary = document.getElementById('resCurSummary');

    const stAmps = document.getElementById('stAmps');
    const stMaKa = document.getElementById('stMaKa');
    const stBreaker = document.getElementById('stBreaker');
    const stWire = document.getElementById('stWire');
    const stContLoad = document.getElementById('stContLoad');
    const stPowerDis = document.getElementById('stPowerDis');

    let mode = 'ohms'; // 'ohms', 'power', 'charge'

    function setTab(m) {
        mode = m;
        [tabCurOhms, tabCurPower, tabCurCharge].forEach(t => t.classList.remove('active'));
        [gridCurOhms, gridCurPower, gridCurCharge].forEach(g => g.style.display = 'none');

        if (m === 'ohms') {
            tabCurOhms.classList.add('active');
            gridCurOhms.style.display = 'grid';
        } else if (m === 'power') {
            tabCurPower.classList.add('active');
            gridCurPower.style.display = 'grid';
        } else if (m === 'charge') {
            tabCurCharge.classList.add('active');
            gridCurCharge.style.display = 'grid';
        }
        calculate();
    }

    tabCurOhms.onclick = () => setTab('ohms');
    tabCurPower.onclick = () => setTab('power');
    tabCurCharge.onclick = () => setTab('charge');

    solveCurMode.onchange = function() {
        const val = this.value;
        if (val === 'vr') {
            fieldCurV.style.display = 'flex';
            fieldCurR.style.display = 'flex';
            fieldCurP.style.display = 'none';
        } else if (val === 'pv') {
            fieldCurV.style.display = 'flex';
            fieldCurR.style.display = 'none';
            fieldCurP.style.display = 'flex';
        } else if (val === 'pr') {
            fieldCurV.style.display = 'none';
            fieldCurR.style.display = 'flex';
            fieldCurP.style.display = 'flex';
        }
        calculate();
    };

    function getBreakerAndWire(amps) {
        // Continuous load rating requirement (amps / 0.8)
        const minBreaker = amps / 0.8;
        if (minBreaker <= 15) return { size: '15 Amp Breaker', wire: '14 AWG Copper', maxCont: '12.0 A' };
        if (minBreaker <= 20) return { size: '20 Amp Breaker', wire: '12 AWG Copper', maxCont: '16.0 A' };
        if (minBreaker <= 30) return { size: '30 Amp Breaker', wire: '10 AWG Copper', maxCont: '24.0 A' };
        if (minBreaker <= 40) return { size: '40 Amp Breaker', wire: '8 AWG Copper', maxCont: '32.0 A' };
        if (minBreaker <= 50) return { size: '50 Amp Breaker', wire: '6 AWG Copper', maxCont: '40.0 A' };
        if (minBreaker <= 60) return { size: '60 Amp Breaker', wire: '4 AWG Copper', maxCont: '48.0 A' };
        if (minBreaker <= 100) return { size: '100 Amp Breaker', wire: '1 AWG Copper', maxCont: '80.0 A' };
        if (minBreaker <= 200) return { size: '200 Amp Main', wire: '2/0 or 4/0 Copper', maxCont: '160.0 A' };
        return { size: `${Math.ceil(minBreaker)}A Custom`, wire: 'Engineered Sizing', maxCont: `${(minBreaker*0.8).toFixed(1)} A` };
    }

    function calculate() {
        let i = 0, v = 0, r = 0, p = 0;

        if (mode === 'ohms') {
            const method = solveCurMode.value;
            if (method === 'vr') {
                v = parseFloat(inCurVoltage.value) || 0;
                r = parseFloat(inCurResistance.value) || 0;
                i = r > 0 ? v / r : 0;
                p = v * i;
            } else if (method === 'pv') {
                p = parseFloat(inCurPower.value) || 0;
                v = parseFloat(inCurVoltage.value) || 0;
                i = v > 0 ? p / v : 0;
                r = i > 0 ? v / i : 0;
            } else if (method === 'pr') {
                p = parseFloat(inCurPower.value) || 0;
                r = parseFloat(inCurResistance.value) || 0;
                i = r > 0 ? Math.sqrt(p / r) : 0;
                v = i * r;
            }
        } else if (mode === 'power') {
            const phases = parseInt(loadPhase.value) || 1;
            const kw = parseFloat(loadKw.value) || 0;
            const watts = kw * 1000;
            v = parseFloat(loadVoltage.value) || 240;
            const pf = parseFloat(loadPf.value) || 0.90;

            if (phases === 1) {
                i = (v * pf) > 0 ? watts / (v * pf) : 0;
            } else {
                i = (Math.sqrt(3) * v * pf) > 0 ? watts / (Math.sqrt(3) * v * pf) : 0;
            }
            p = watts;
            r = i > 0 ? v / i : 0;
        } else if (mode === 'charge') {
            const q = parseFloat(chargeQ.value) || 0;
            const t = parseFloat(timeSec.value) || 1;
            i = t > 0 ? q / t : 0;
            v = 0; p = 0; r = 0;
        }

        const specs = getBreakerAndWire(i);

        resCurBig.textContent = i >= 1 ? `${i.toFixed(2)} Amps` : `${(i * 1000).toFixed(1)} mA`;
        resCurSummary.textContent = mode === 'charge'
            ? `Charge: ${chargeQ.value} Coulombs in ${timeSec.value} sec \u2022 Flow: ${(i * 6.242e18).toExponential(2)} electrons/sec`
            : `Voltage: ${v.toFixed(1)} V \u2022 Power: ${p.toFixed(0)} W (${(p/1000).toFixed(2)} kW) \u2022 Breaker: ${specs.size}`;

        stAmps.textContent = `${i.toFixed(2)} Amps`;
        stMaKa.textContent = `${(i * 1000).toFixed(0)} mA (${(i / 1000).toFixed(4)} kA)`;
        stBreaker.textContent = specs.size;
        stWire.textContent = specs.wire;
        stContLoad.textContent = specs.maxCont;
        stPowerDis.textContent = `${p.toFixed(0)} W (${(p/1000).toFixed(2)} kW)`;
    }

    document.querySelectorAll('.curInput, .curSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_aac948e4');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_aac948e4');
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
