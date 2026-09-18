@extends('layouts.app', ['title' => 'Ohm\'s Law Calculator - Voltage, Current, Resistance & Power Solver', 'platforms' => $platforms])

@section('content')
<style>
    .ohmCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ohmCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ohmCalcBadge {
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
    .ohmCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ohmCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ohmCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .ohmFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .ohmField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ohmField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .ohmInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .ohmInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .ohmInput.calculated {
        background: #f0fdf4;
        border-color: #86efac;
        color: #166534;
    }

    /* Hero Banner */
    .ohmHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resOhmBig {
        font-size: 38px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .ohmStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .ohmStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .ohmStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .ohmStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .ohmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ohmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ohmCalcWrap">
    <div class="ohmCalcHeader">
        <div class="ohmCalcBadge"><i class="fas fa-microchip"></i> 4-Variable Universal Electrical Solver</div>
        <h1 class="ohmCalcTitle">Ohm's Law Calculator</h1>
        <p class="ohmCalcSub">Enter ANY two known parameters (Voltage, Current, Resistance, or Power) to instantly calculate the other two variables with exact formula proofs.</p>
    </div>

    <div class="ohmCalcCard">
        <!-- 4-Input Grid (Enter any 2) -->
        <div style="font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 12px;">
            <i class="fas fa-info-circle" style="color: #059669;"></i> Fill in any <strong>2 values</strong> below (the remaining 2 will calculate automatically):
        </div>

        <div class="ohmFormGrid">
            <div class="ohmField">
                <label for="ohmVolts">Voltage (V - Volts):</label>
                <input type="number" id="ohmVolts" class="ohmInput" value="120" min="0" step="any" placeholder="Enter Voltage">
            </div>
            <div class="ohmField">
                <label for="ohmCurrent">Current (I - Amperes):</label>
                <input type="number" id="ohmCurrent" class="ohmInput" value="10" min="0" step="any" placeholder="Enter Current">
            </div>
            <div class="ohmField">
                <label for="ohmRes">Resistance (R - Ohms Ω):</label>
                <input type="number" id="ohmRes" class="ohmInput" value="" min="0" step="any" placeholder="Calculated / Enter">
            </div>
            <div class="ohmField">
                <label for="ohmPower">Power (P - Watts):</label>
                <input type="number" id="ohmPower" class="ohmInput" value="" min="0" step="any" placeholder="Calculated / Enter">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_a25d85c4" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Ohms Law
            </button>
            <button type="button" id="btnResetTool_a25d85c4" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="ohmHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroOhmLbl">Complete Circuit State</div>
            <div class="resOhmBig" id="resOhmBig">120V &bull; 10A &bull; 12Ω &bull; 1,200W</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resOhmSummary">V = 120.00 V &bull; I = 10.00 A &bull; R = 12.00 Ω &bull; P = 1,200.00 W (1.20 kW)</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-calculator" style="color: #059669;"></i> Complete Ohm's Law Parameters &amp; Conversions:</div>
        <div class="ohmStatsGrid">
            <div class="ohmStatBox">
                <div class="ohmStatLbl">Voltage (V)</div>
                <div class="ohmStatVal" id="stV" style="color: #0284c7;">120.00 V</div>
                <div style="font-size: 11.5px; color: #64748b; margin-top: 3px;" id="subV">0.120 kV | 120,000 mV</div>
            </div>
            <div class="ohmStatBox">
                <div class="ohmStatLbl">Current (I)</div>
                <div class="ohmStatVal" id="stI" style="color: #dc2626;">10.00 A</div>
                <div style="font-size: 11.5px; color: #64748b; margin-top: 3px;" id="subI">10,000 mA | 0.010 kA</div>
            </div>
            <div class="ohmStatBox">
                <div class="ohmStatLbl">Resistance (R)</div>
                <div class="ohmStatVal" id="stR" style="color: #9333ea;">12.00 Ω</div>
                <div style="font-size: 11.5px; color: #64748b; margin-top: 3px;" id="subR">0.012 kΩ | 0.083 S (Conductance)</div>
            </div>
            <div class="ohmStatBox">
                <div class="ohmStatLbl">Power (P)</div>
                <div class="ohmStatVal" id="stP" style="color: #ea580c;">1,200.00 W</div>
                <div style="font-size: 11.5px; color: #64748b; margin-top: 3px;" id="subP">1.20 kW | 1.61 Horsepower</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="ohmGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> The 12 Formulas of Ohm's &amp; Watt's Law Wheel</h4>
            <ul class="ohmGuideList">
                <li><strong>To calculate Voltage (V):</strong> $V = I \times R$ &bull; $V = \frac{P}{I}$ &bull; $V = \sqrt{P \times R}$</li>
                <li><strong>To calculate Current (I):</strong> $I = \frac{V}{R}$ &bull; $I = \frac{P}{V}$ &bull; $I = \sqrt{\frac{P}{R}}$</li>
                <li><strong>To calculate Resistance (R):</strong> $R = \frac{V}{I}$ &bull; $R = \frac{V^2}{P}$ &bull; $R = \frac{P}{I^2}$</li>
                <li><strong>To calculate Power (P):</strong> $P = V \times I$ &bull; $P = I^2 \times R$ &bull; $P = \frac{V^2}{R}$</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ohmVolts = document.getElementById('ohmVolts');
    const ohmCurrent = document.getElementById('ohmCurrent');
    const ohmRes = document.getElementById('ohmRes');
    const ohmPower = document.getElementById('ohmPower');

    const resOhmBig = document.getElementById('resOhmBig');
    const resOhmSummary = document.getElementById('resOhmSummary');

    const stV = document.getElementById('stV');
    const subV = document.getElementById('subV');
    const stI = document.getElementById('stI');
    const subI = document.getElementById('subI');
    const stR = document.getElementById('stR');
    const subR = document.getElementById('subR');
    const stP = document.getElementById('stP');
    const subP = document.getElementById('subP');

    let lastEdited = ['ohmVolts', 'ohmCurrent'];

    function recordEdit(id) {
        if (!lastEdited.includes(id)) {
            lastEdited.unshift(id);
            if (lastEdited.length > 2) lastEdited.pop();
        } else {
            lastEdited = lastEdited.filter(x => x !== id);
            lastEdited.unshift(id);
        }
    }

    function calculate() {
        const vVal = parseFloat(ohmVolts.value);
        const iVal = parseFloat(ohmCurrent.value);
        const rVal = parseFloat(ohmRes.value);
        const pVal = parseFloat(ohmPower.value);

        let v = null, i = null, r = null, p = null;

        // Check which 2 were actively edited
        const active = lastEdited.slice(0, 2);

        if (active.includes('ohmVolts') && active.includes('ohmCurrent') && !isNaN(vVal) && !isNaN(iVal)) {
            v = vVal; i = iVal;
            r = i > 0 ? v / i : 0;
            p = v * i;
        } else if (active.includes('ohmVolts') && active.includes('ohmRes') && !isNaN(vVal) && !isNaN(rVal)) {
            v = vVal; r = rVal;
            i = r > 0 ? v / r : 0;
            p = r > 0 ? Math.pow(v, 2) / r : 0;
        } else if (active.includes('ohmVolts') && active.includes('ohmPower') && !isNaN(vVal) && !isNaN(pVal)) {
            v = vVal; p = pVal;
            i = v > 0 ? p / v : 0;
            r = p > 0 ? Math.pow(v, 2) / p : 0;
        } else if (active.includes('ohmCurrent') && active.includes('ohmRes') && !isNaN(iVal) && !isNaN(rVal)) {
            i = iVal; r = rVal;
            v = i * r;
            p = Math.pow(i, 2) * r;
        } else if (active.includes('ohmCurrent') && active.includes('ohmPower') && !isNaN(iVal) && !isNaN(pVal)) {
            i = iVal; p = pVal;
            v = i > 0 ? p / i : 0;
            r = Math.pow(i, 2) > 0 ? p / Math.pow(i, 2) : 0;
        } else if (active.includes('ohmRes') && active.includes('ohmPower') && !isNaN(rVal) && !isNaN(pVal)) {
            r = rVal; p = pVal;
            v = Math.sqrt(p * r);
            i = r > 0 ? Math.sqrt(p / r) : 0;
        } else {
            // Default fallback
            v = !isNaN(vVal) ? vVal : 120;
            i = !isNaN(iVal) ? iVal : 10;
            r = i > 0 ? v / i : 0;
            p = v * i;
        }

        if (!active.includes('ohmVolts')) ohmVolts.value = v.toFixed(2);
        if (!active.includes('ohmCurrent')) ohmCurrent.value = i.toFixed(2);
        if (!active.includes('ohmRes')) ohmRes.value = r.toFixed(2);
        if (!active.includes('ohmPower')) ohmPower.value = p.toFixed(2);

        [ohmVolts, ohmCurrent, ohmRes, ohmPower].forEach(el => {
            if (active.includes(el.id)) {
                el.classList.remove('calculated');
            } else {
                el.classList.add('calculated');
            }
        });

        resOhmBig.textContent = `${v.toFixed(1)}V \u2022 ${i.toFixed(1)}A \u2022 ${r.toFixed(1)}Ω \u2022 ${p.toFixed(0)}W`;
        resOhmSummary.textContent = `Voltage: ${v.toFixed(2)} V \u2022 Current: ${i.toFixed(2)} A \u2022 Resistance: ${r.toFixed(2)} Ω \u2022 Power: ${p.toFixed(2)} W`;

        stV.textContent = `${v.toFixed(2)} V`;
        subV.textContent = `${(v/1000).toFixed(3)} kV | ${(v*1000).toFixed(0)} mV`;

        stI.textContent = `${i.toFixed(2)} A`;
        subI.textContent = `${(i*1000).toFixed(0)} mA | ${(i/1000).toFixed(4)} kA`;

        stR.textContent = `${r.toFixed(2)} Ω`;
        subR.textContent = `${(r/1000).toFixed(3)} kΩ | ${(r > 0 ? 1/r : 0).toFixed(4)} S (Conductance)`;

        stP.textContent = `${p.toFixed(2)} W`;
        subP.textContent = `${(p/1000).toFixed(2)} kW | ${(p/745.7).toFixed(2)} HP`;
    }

    [ohmVolts, ohmCurrent, ohmRes, ohmPower].forEach(el => {
        el.addEventListener('input', function() {
            recordEdit(this.id);
            calculate();
        });
    });

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_a25d85c4');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_a25d85c4');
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
