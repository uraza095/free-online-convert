@extends('layouts.app', ['title' => 'Voltage Calculator - Ohm\'s Law, Wire Voltage Drop & Resistance Engine', 'platforms' => $platforms])

@section('content')
<style>
    .voltCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .voltCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .voltCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(2, 132, 199, 0.15) 0%, rgba(3, 105, 161, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .voltCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .voltCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .voltCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .voltTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .voltTabBtn {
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
    .voltTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Form Grids */
    .voltFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .voltField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .voltField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .voltInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .voltInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .voltSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .voltHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resVoltBig {
        font-size: 38px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .voltStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .voltStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .voltStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .voltStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .voltGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .voltGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="voltCalcWrap">
    <div class="voltCalcHeader">
        <div class="voltCalcBadge"><i class="fas fa-bolt-lightning"></i> Ohm's Law, Watt's Law &amp; Wire Voltage Drop</div>
        <h1 class="voltCalcTitle">Voltage Calculator</h1>
        <p class="voltCalcSub">Calculate exact voltage ($V = I \times R$, $V = P / I$, $V = \sqrt{P \times R}$), wire resistance, and NEC-compliant circuit voltage drop.</p>
    </div>

    <div class="voltCalcCard">
        <!-- Tabs -->
        <div class="voltTabs">
            <button type="button" class="voltTabBtn active" id="tabVoltOhms"><i class="fas fa-microchip"></i> Ohm's &amp; Watt's Law Voltage</button>
            <button type="button" class="voltTabBtn" id="tabVoltDrop"><i class="fas fa-arrow-down-wide-short"></i> Wire Run Voltage Drop (NEC 3%)</button>
        </div>

        <!-- Mode 1: Ohm's & Watt's Law Form -->
        <div class="voltFormGrid" id="gridVoltOhms">
            <div class="voltField">
                <label for="solveByMode">Solve Voltage (V) Using:</label>
                <select id="solveByMode" class="voltSelect">
                    <option value="ir" selected>Current (I) &amp; Resistance (R) &mdash; [V = I × R]</option>
                    <option value="pi">Power (P) &amp; Current (I) &mdash; [V = P / I]</option>
                    <option value="pr">Power (P) &amp; Resistance (R) &mdash; [V = √(P × R)]</option>
                </select>
            </div>
            <div class="voltField" id="fieldCurrent">
                <label for="inCurrent">Current (Amps - A):</label>
                <input type="number" id="inCurrent" class="voltInput" value="10" min="0.001" step="any">
            </div>
            <div class="voltField" id="fieldResistance">
                <label for="inResistance">Resistance (Ohms - Ω):</label>
                <input type="number" id="inResistance" class="voltInput" value="12" min="0.001" step="any">
            </div>
            <div class="voltField" id="fieldPower" style="display: none;">
                <label for="inPower">Power (Watts - W):</label>
                <input type="number" id="inPower" class="voltInput" value="1200" min="0.1" step="any">
            </div>
        </div>

        <!-- Mode 2: Wire Voltage Drop Form -->
        <div class="voltFormGrid" id="gridVoltDrop" style="display: none;">
            <div class="voltField">
                <label for="sourceVoltage">Source Voltage (Volts):</label>
                <select id="sourceVoltage" class="voltSelect">
                    <option value="120" selected>120V AC (Standard US Branch)</option>
                    <option value="240">240V AC (Appliance / EV Charger)</option>
                    <option value="208">208V 3-Phase</option>
                    <option value="480">480V 3-Phase Commercial</option>
                    <option value="12">12V DC (Automotive / Solar)</option>
                    <option value="24">24V DC / 48V DC</option>
                </select>
            </div>
            <div class="voltField">
                <label for="circuitAmps">Circuit Current Load (Amps):</label>
                <input type="number" id="circuitAmps" class="voltInput" value="15" min="0.1" step="any">
            </div>
            <div class="voltField">
                <label for="wireLength">One-Way Run Distance (Feet):</label>
                <input type="number" id="wireLength" class="voltInput" value="75" min="1" step="any">
            </div>
            <div class="voltField">
                <label for="wireGauge">Wire Gauge (AWG Copper):</label>
                <select id="wireGauge" class="voltSelect">
                    <option value="14" selected>14 AWG (15 Amp max - 4,110 CM)</option>
                    <option value="12">12 AWG (20 Amp max - 6,530 CM)</option>
                    <option value="10">10 AWG (30 Amp max - 10,380 CM)</option>
                    <option value="8">8 AWG (40-50 Amp - 16,510 CM)</option>
                    <option value="6">6 AWG (60 Amp / Subpanel - 26,240 CM)</option>
                    <option value="4">4 AWG (85 Amp - 41,740 CM)</option>
                    <option value="2">2 AWG (115 Amp - 66,360 CM)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_92acad06" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Voltage
            </button>
            <button type="button" id="btnResetTool_92acad06" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="voltHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroVoltLbl">Calculated Electrical Voltage (V)</div>
            <div class="resVoltBig" id="resVoltBig">120.00 Volts</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resVoltSummary">Current: 10.00 A &bull; Resistance: 12.00 Ω &bull; Power: 1,200 Watts (1.20 kW)</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-calculator" style="color: #0284c7;"></i> Complete Circuit Parameters:</div>
        <div class="voltStatsGrid">
            <div class="voltStatBox">
                <div class="voltStatLbl">Voltage in Volts (V)</div>
                <div class="voltStatVal" id="stVolts" style="color: #0284c7;">120.00 V</div>
            </div>
            <div class="voltStatBox">
                <div class="voltStatLbl">Kilovolts (kV) / Millivolts (mV)</div>
                <div class="voltStatVal" id="stKvMv" style="color: #059669;">0.120 kV (120,000 mV)</div>
            </div>
            <div class="voltStatBox">
                <div class="voltStatLbl">Circuit Current (I)</div>
                <div class="voltStatVal" id="stCurrent" style="color: #ea580c;">10.00 Amps</div>
            </div>
            <div class="voltStatBox">
                <div class="voltStatLbl">Circuit Resistance (R)</div>
                <div class="voltStatVal" id="stResistance" style="color: #9333ea;">12.00 Ohms (Ω)</div>
            </div>
            <div class="voltStatBox">
                <div class="voltStatLbl">Dissipated Power (P)</div>
                <div class="voltStatVal" id="stPower" style="color: #db2777;">1,200 W (1.20 kW)</div>
            </div>
            <div class="voltStatBox">
                <div class="voltStatLbl">Voltage Drop Status</div>
                <div class="voltStatVal" id="stDropStatus" style="color: #0d9488;">Optimal (0.0% Drop)</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="voltGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Ohm's Law &amp; NEC Voltage Drop Standards</h4>
            <ul class="voltGuideList">
                <li><strong>Ohm's Law Triangle:</strong> $V = I \times R$, $I = \frac{V}{R}$, and $R = \frac{V}{I}$.</li>
                <li><strong>Watt's Law (Power):</strong> $V = \frac{P}{I}$ and $V = \sqrt{P \times R}$.</li>
                <li><strong>National Electrical Code (NEC 210.19):</strong> Recommends a maximum voltage drop of <strong>$3\%$ for branch circuits</strong> and $5\%$ overall from the service panel to the load.</li>
                <li><strong>Single-Phase Wire Drop Formula:</strong> $V_{\text{drop}} = \frac{2 \times K \times I \times L}{\text{CM}}$ where $K = 12.9$ for copper and $\text{CM} = \text{Circular Mils of the wire}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabVoltOhms = document.getElementById('tabVoltOhms');
    const tabVoltDrop = document.getElementById('tabVoltDrop');

    const gridVoltOhms = document.getElementById('gridVoltOhms');
    const gridVoltDrop = document.getElementById('gridVoltDrop');

    const solveByMode = document.getElementById('solveByMode');
    const inCurrent = document.getElementById('inCurrent');
    const inResistance = document.getElementById('inResistance');
    const inPower = document.getElementById('inPower');

    const fieldCurrent = document.getElementById('fieldCurrent');
    const fieldResistance = document.getElementById('fieldResistance');
    const fieldPower = document.getElementById('fieldPower');

    const sourceVoltage = document.getElementById('sourceVoltage');
    const circuitAmps = document.getElementById('circuitAmps');
    const wireLength = document.getElementById('wireLength');
    const wireGauge = document.getElementById('wireGauge');

    const resVoltBig = document.getElementById('resVoltBig');
    const resVoltSummary = document.getElementById('resVoltSummary');

    const stVolts = document.getElementById('stVolts');
    const stKvMv = document.getElementById('stKvMv');
    const stCurrent = document.getElementById('stCurrent');
    const stResistance = document.getElementById('stResistance');
    const stPower = document.getElementById('stPower');
    const stDropStatus = document.getElementById('stDropStatus');

    let mode = 'ohms'; // 'ohms' or 'drop'

    // AWG to Circular Mils mapping for Copper (K = 12.9)
    const circularMils = {
        '14': 4110,
        '12': 6530,
        '10': 10380,
        '8': 16510,
        '6': 26240,
        '4': 41740,
        '2': 66360
    };

    function setTab(m) {
        mode = m;
        [tabVoltOhms, tabVoltDrop].forEach(t => t.classList.remove('active'));
        [gridVoltOhms, gridVoltDrop].forEach(g => g.style.display = 'none');

        if (m === 'ohms') {
            tabVoltOhms.classList.add('active');
            gridVoltOhms.style.display = 'grid';
        } else if (m === 'drop') {
            tabVoltDrop.classList.add('active');
            gridVoltDrop.style.display = 'grid';
        }
        calculate();
    }

    tabVoltOhms.onclick = () => setTab('ohms');
    tabVoltDrop.onclick = () => setTab('drop');

    solveByMode.onchange = function() {
        const val = this.value;
        if (val === 'ir') {
            fieldCurrent.style.display = 'flex';
            fieldResistance.style.display = 'flex';
            fieldPower.style.display = 'none';
        } else if (val === 'pi') {
            fieldCurrent.style.display = 'flex';
            fieldResistance.style.display = 'none';
            fieldPower.style.display = 'flex';
        } else if (val === 'pr') {
            fieldCurrent.style.display = 'none';
            fieldResistance.style.display = 'flex';
            fieldPower.style.display = 'flex';
        }
        calculate();
    };

    function calculate() {
        if (mode === 'ohms') {
            const method = solveByMode.value;
            let v = 0, i = 0, r = 0, p = 0;

            if (method === 'ir') {
                i = parseFloat(inCurrent.value) || 0;
                r = parseFloat(inResistance.value) || 0;
                v = i * r;
                p = v * i;
            } else if (method === 'pi') {
                p = parseFloat(inPower.value) || 0;
                i = parseFloat(inCurrent.value) || 0;
                v = i > 0 ? p / i : 0;
                r = i > 0 ? v / i : 0;
            } else if (method === 'pr') {
                p = parseFloat(inPower.value) || 0;
                r = parseFloat(inResistance.value) || 0;
                v = Math.sqrt(p * r);
                i = r > 0 ? v / r : 0;
            }

            resVoltBig.textContent = `${v.toFixed(2)} Volts`;
            resVoltSummary.textContent = `Current: ${i.toFixed(2)} A \u2022 Resistance: ${r.toFixed(2)} Ω \u2022 Power: ${p.toFixed(1)} W (${(p/1000).toFixed(2)} kW)`;

            stVolts.textContent = `${v.toFixed(2)} V`;
            stKvMv.textContent = `${(v/1000).toFixed(3)} kV (${(v*1000).toFixed(0)} mV)`;
            stCurrent.textContent = `${i.toFixed(2)} Amps`;
            stResistance.textContent = `${r.toFixed(2)} Ohms (Ω)`;
            stPower.textContent = `${p.toFixed(1)} W (${(p/1000).toFixed(2)} kW)`;
            stDropStatus.textContent = `Ohm's Law Balanced`;
        } else if (mode === 'drop') {
            const vSource = parseFloat(sourceVoltage.value) || 120;
            const amps = parseFloat(circuitAmps.value) || 0;
            const lengthFt = parseFloat(wireLength.value) || 0;
            const cm = circularMils[wireGauge.value] || 4110;

            // Single Phase Voltage Drop = (2 * K * I * L) / CM (K = 12.9 for Copper)
            const vDrop = (2 * 12.9 * amps * lengthFt) / cm;
            const vEnd = Math.max(0, vSource - vDrop);
            const dropPct = (vDrop / vSource) * 100;

            const isCodeOk = dropPct <= 3.0;

            resVoltBig.textContent = `${vEnd.toFixed(2)} V at Load`;
            resVoltSummary.textContent = `Voltage Drop: ${vDrop.toFixed(2)} V (${dropPct.toFixed(2)}%) \u2022 Source: ${vSource}V \u2022 Run: ${lengthFt} ft (${wireGauge.value} AWG)`;

            stVolts.textContent = `${vEnd.toFixed(2)} V (Load)`;
            stKvMv.textContent = `Drop: ${vDrop.toFixed(2)} V`;
            stCurrent.textContent = `${amps.toFixed(1)} Amps`;
            stResistance.textContent = `${((vDrop / (amps || 1))).toFixed(3)} Ω (Wire)`;
            stPower.textContent = `${(vDrop * amps).toFixed(1)} W (Loss)`;
            stDropStatus.textContent = isCodeOk ? `Pass NEC (≤3% Drop: ${dropPct.toFixed(1)}%)` : `Warning (>3% Drop: ${dropPct.toFixed(1)}%)`;
            stDropStatus.style.color = isCodeOk ? '#059669' : '#dc2626';
        }
    }

    document.querySelectorAll('.voltInput, .voltSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_92acad06');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_92acad06');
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
