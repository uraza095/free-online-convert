@extends('layouts.app', ['title' => 'Resistance Calculator - Ohm\'s Law, Series, Parallel & Wire Resistivity', 'platforms' => $platforms])

@section('content')
<style>
    .resCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .resCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .resCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(147, 51, 234, 0.15) 0%, rgba(126, 34, 206, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .resCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .resCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .resCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .resTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .resTabBtn {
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
    .resTabBtn.active {
        background: #f3e8ff;
        color: #9333ea;
    }

    /* Form Grids */
    .resFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .resField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .resField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .resInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .resInput:focus {
        outline: none;
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }
    .resSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .resHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resResistanceBig {
        font-size: 38px;
        font-weight: 900;
        color: #c084fc;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .resStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .resStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .resStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .resStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .resGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .resGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="resCalcWrap">
    <div class="resCalcHeader">
        <div class="resCalcBadge"><i class="fas fa-microchip"></i> Ohm's Law, Series/Parallel &amp; Wire Resistivity</div>
        <h1 class="resCalcTitle">Resistance Calculator</h1>
        <p class="resCalcSub">Calculate electric resistance in Ohms ($\Omega$), series &amp; parallel network equivalents, and conductor wire resistance from resistivity.</p>
    </div>

    <div class="resCalcCard">
        <!-- Tabs -->
        <div class="resTabs">
            <button type="button" class="resTabBtn active" id="tabResOhms"><i class="fas fa-bolt"></i> Ohm's &amp; Watt's Law Resistance</button>
            <button type="button" class="resTabBtn" id="tabResNetwork"><i class="fas fa-diagram-project"></i> Series &amp; Parallel Network</button>
            <button type="button" class="resTabBtn" id="tabResWire"><i class="fas fa-lines-leaning"></i> Conductor Wire Resistivity ($\rho \frac{L}{A}$)</button>
        </div>

        <!-- Mode 1: Ohm's & Watt's Law Form -->
        <div class="resFormGrid" id="gridResOhms">
            <div class="resField">
                <label for="solveResMode">Solve Resistance (R) Using:</label>
                <select id="solveResMode" class="resSelect">
                    <option value="vi" selected>Voltage (V) &amp; Current (I) &mdash; [R = V / I]</option>
                    <option value="vp">Voltage (V) &amp; Power (P) &mdash; [R = V² / P]</option>
                    <option value="pi">Power (P) &amp; Current (I) &mdash; [R = P / I²]</option>
                </select>
            </div>
            <div class="resField" id="fieldResV">
                <label for="inResVoltage">Voltage (Volts - V):</label>
                <input type="number" id="inResVoltage" class="resInput" value="120" min="0.001" step="any">
            </div>
            <div class="resField" id="fieldResI">
                <label for="inResCurrent">Current (Amps - A):</label>
                <input type="number" id="inResCurrent" class="resInput" value="15" min="0.001" step="any">
            </div>
            <div class="resField" id="fieldResP" style="display: none;">
                <label for="inResPower">Power (Watts - W):</label>
                <input type="number" id="inResPower" class="resInput" value="1800" min="0.001" step="any">
            </div>
        </div>

        <!-- Mode 2: Series / Parallel Network Form -->
        <div class="resFormGrid" id="gridResNetwork" style="display: none;">
            <div class="resField">
                <label for="res1">Resistor R1 (Ohms - Ω):</label>
                <input type="number" id="res1" class="resInput" value="100" min="0.001" step="any">
            </div>
            <div class="resField">
                <label for="res2">Resistor R2 (Ohms - Ω):</label>
                <input type="number" id="res2" class="resInput" value="200" min="0.001" step="any">
            </div>
            <div class="resField">
                <label for="res3">Resistor R3 (Ohms - Ω - Optional):</label>
                <input type="number" id="res3" class="resInput" value="300" min="0" step="any">
            </div>
            <div class="resField">
                <label for="res4">Resistor R4 (Ohms - Ω - Optional):</label>
                <input type="number" id="res4" class="resInput" value="0" min="0" step="any">
            </div>
        </div>

        <!-- Mode 3: Wire Resistivity Form -->
        <div class="resFormGrid" id="gridResWire" style="display: none;">
            <div class="resField">
                <label for="wireMetal">Conductor Material:</label>
                <select id="wireMetal" class="resSelect">
                    <option value="1.68e-8" selected>Annealed Copper (ρ = 1.68 × 10⁻⁸ Ω·m)</option>
                    <option value="2.65e-8">Aluminum (ρ = 2.65 × 10⁻⁸ Ω·m)</option>
                    <option value="1.59e-8">Silver (ρ = 1.59 × 10⁻⁸ Ω·m)</option>
                    <option value="2.44e-8">Gold (ρ = 2.44 × 10⁻⁸ Ω·m)</option>
                    <option value="9.71e-8">Iron (ρ = 9.71 × 10⁻⁸ Ω·m)</option>
                    <option value="1.10e-6">Nichrome Heating Wire (ρ = 1.10 × 10⁻⁶ Ω·m)</option>
                </select>
            </div>
            <div class="resField">
                <label for="wireLenMeters">Wire Length (Meters):</label>
                <input type="number" id="wireLenMeters" class="resInput" value="50" min="0.1" step="any">
            </div>
            <div class="resField">
                <label for="wireCrossAreaMm2">Cross-Sectional Area (mm²):</label>
                <input type="number" id="wireCrossAreaMm2" class="resInput" value="2.5" min="0.01" step="any">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_bbb22729" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Resistance
            </button>
            <button type="button" id="btnResetTool_bbb22729" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="resHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Calculated Electrical Resistance (R)</div>
            <div class="resResistanceBig" id="resResistanceBig">8.00 Ohms (Ω)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Voltage: 120.0 V &bull; Current: 15.0 A &bull; Power: 1,800 Watts &bull; Conductance: 0.125 Siemens (S)</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-calculator" style="color: #9333ea;"></i> Detailed Resistance &amp; Conductance Specs:</div>
        <div class="resStatsGrid">
            <div class="resStatBox">
                <div class="resStatLbl">Resistance in Ohms (Ω)</div>
                <div class="resStatVal" id="stOhms" style="color: #9333ea;">8.00 Ω</div>
            </div>
            <div class="resStatBox">
                <div class="resStatLbl">Kilohms (kΩ) / Milliohms (mΩ)</div>
                <div class="resStatVal" id="stKiloMilli" style="color: #0284c7;">0.008 kΩ (8,000 mΩ)</div>
            </div>
            <div class="resStatBox">
                <div class="resStatLbl">Megaohms (MΩ)</div>
                <div class="resStatVal" id="stMega" style="color: #059669;">0.000008 MΩ</div>
            </div>
            <div class="resStatBox">
                <div class="resStatLbl">Electrical Conductance (G = 1/R)</div>
                <div class="resStatVal" id="stConductance" style="color: #ea580c;">0.125 Siemens (S)</div>
            </div>
            <div class="resStatBox">
                <div class="resStatLbl">Series Equivalent (R_series)</div>
                <div class="resStatVal" id="stSeriesEq" style="color: #db2777;">&mdash;</div>
            </div>
            <div class="resStatBox">
                <div class="resStatLbl">Parallel Equivalent (R_parallel)</div>
                <div class="resStatVal" id="stParallelEq" style="color: #0d9488;">&mdash;</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="resGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #9333ea;"></i> Resistance Formulas &amp; Circuit Laws</h4>
            <ul class="resGuideList">
                <li><strong>Ohm's Law:</strong> $R = \frac{V}{I}$ (Ohms $=$ Volts $\div$ Amperes).</li>
                <li><strong>Watt's Law for Resistance:</strong> $R = \frac{V^2}{P}$ and $R = \frac{P}{I^2}$.</li>
                <li><strong>Series Resistors:</strong> $R_{\text{total}} = R_1 + R_2 + R_3 + \dots$ (Current is constant across each resistor).</li>
                <li><strong>Parallel Resistors:</strong> $\frac{1}{R_{\text{total}}} = \frac{1}{R_1} + \frac{1}{R_2} + \frac{1}{R_3} + \dots$ (Voltage is identical across branches).</li>
                <li><strong>Conductor Physical Resistance:</strong> $R = \rho \frac{L}{A}$ where $\rho$ is material resistivity, $L$ is length, and $A$ is cross-sectional area.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabResOhms = document.getElementById('tabResOhms');
    const tabResNetwork = document.getElementById('tabResNetwork');
    const tabResWire = document.getElementById('tabResWire');

    const gridResOhms = document.getElementById('gridResOhms');
    const gridResNetwork = document.getElementById('gridResNetwork');
    const gridResWire = document.getElementById('gridResWire');

    const solveResMode = document.getElementById('solveResMode');
    const inResVoltage = document.getElementById('inResVoltage');
    const inResCurrent = document.getElementById('inResCurrent');
    const inResPower = document.getElementById('inResPower');

    const fieldResV = document.getElementById('fieldResV');
    const fieldResI = document.getElementById('fieldResI');
    const fieldResP = document.getElementById('fieldResP');

    const res1 = document.getElementById('res1');
    const res2 = document.getElementById('res2');
    const res3 = document.getElementById('res3');
    const res4 = document.getElementById('res4');

    const wireMetal = document.getElementById('wireMetal');
    const wireLenMeters = document.getElementById('wireLenMeters');
    const wireCrossAreaMm2 = document.getElementById('wireCrossAreaMm2');

    const resResistanceBig = document.getElementById('resResistanceBig');
    const resSummary = document.getElementById('resSummary');

    const stOhms = document.getElementById('stOhms');
    const stKiloMilli = document.getElementById('stKiloMilli');
    const stMega = document.getElementById('stMega');
    const stConductance = document.getElementById('stConductance');
    const stSeriesEq = document.getElementById('stSeriesEq');
    const stParallelEq = document.getElementById('stParallelEq');

    let mode = 'ohms'; // 'ohms', 'network', 'wire'

    function setTab(m) {
        mode = m;
        [tabResOhms, tabResNetwork, tabResWire].forEach(t => t.classList.remove('active'));
        [gridResOhms, gridResNetwork, gridResWire].forEach(g => g.style.display = 'none');

        if (m === 'ohms') {
            tabResOhms.classList.add('active');
            gridResOhms.style.display = 'grid';
        } else if (m === 'network') {
            tabResNetwork.classList.add('active');
            gridResNetwork.style.display = 'grid';
        } else if (m === 'wire') {
            tabResWire.classList.add('active');
            gridResWire.style.display = 'grid';
        }
        calculate();
    }

    tabResOhms.onclick = () => setTab('ohms');
    tabResNetwork.onclick = () => setTab('network');
    tabResWire.onclick = () => setTab('wire');

    solveResMode.onchange = function() {
        const val = this.value;
        if (val === 'vi') {
            fieldResV.style.display = 'flex';
            fieldResI.style.display = 'flex';
            fieldResP.style.display = 'none';
        } else if (val === 'vp') {
            fieldResV.style.display = 'flex';
            fieldResI.style.display = 'none';
            fieldResP.style.display = 'flex';
        } else if (val === 'pi') {
            fieldResV.style.display = 'none';
            fieldResI.style.display = 'flex';
            fieldResP.style.display = 'flex';
        }
        calculate();
    };

    function calculate() {
        let r = 0, v = 0, i = 0, p = 0;
        let seriesR = null, parallelR = null;

        if (mode === 'ohms') {
            const method = solveResMode.value;
            if (method === 'vi') {
                v = parseFloat(inResVoltage.value) || 0;
                i = parseFloat(inResCurrent.value) || 0;
                r = i > 0 ? v / i : 0;
                p = v * i;
            } else if (method === 'vp') {
                v = parseFloat(inResVoltage.value) || 0;
                p = parseFloat(inResPower.value) || 0;
                r = p > 0 ? Math.pow(v, 2) / p : 0;
                i = v > 0 ? p / v : 0;
            } else if (method === 'pi') {
                p = parseFloat(inResPower.value) || 0;
                i = parseFloat(inResCurrent.value) || 0;
                r = i > 0 ? p / Math.pow(i, 2) : 0;
                v = i * r;
            }

            resResistanceBig.textContent = r >= 1000 ? `${(r / 1000).toFixed(3)} kΩ (${r.toFixed(2)} Ω)` : `${r.toFixed(2)} Ohms (Ω)`;
            resSummary.textContent = `Voltage: ${v.toFixed(1)} V \u2022 Current: ${i.toFixed(2)} A \u2022 Power: ${p.toFixed(0)} Watts \u2022 Conductance: ${(r > 0 ? 1/r : 0).toFixed(4)} Siemens`;

            stSeriesEq.textContent = 'N/A (Single Component)';
            stParallelEq.textContent = 'N/A (Single Component)';
        } else if (mode === 'network') {
            const list = [
                parseFloat(res1.value) || 0,
                parseFloat(res2.value) || 0,
                parseFloat(res3.value) || 0,
                parseFloat(res4.value) || 0
            ].filter(val => val > 0);

            seriesR = list.reduce((acc, cur) => acc + cur, 0);

            let reciprocalSum = 0;
            list.forEach(val => reciprocalSum += (1 / val));
            parallelR = reciprocalSum > 0 ? 1 / reciprocalSum : 0;

            r = parallelR;

            resResistanceBig.textContent = `Parallel: ${parallelR.toFixed(2)} Ω | Series: ${seriesR.toFixed(2)} Ω`;
            resSummary.textContent = `Network of ${list.length} Resistors (${list.join('Ω, ')}Ω) \u2022 Series Sum: ${seriesR.toFixed(2)} Ω \u2022 Parallel Equivalent: ${parallelR.toFixed(2)} Ω`;

            stSeriesEq.textContent = `${seriesR.toFixed(2)} Ω (${(seriesR/1000).toFixed(3)} kΩ)`;
            stParallelEq.textContent = `${parallelR.toFixed(2)} Ω (${(parallelR/1000).toFixed(3)} kΩ)`;
        } else if (mode === 'wire') {
            const rho = parseFloat(wireMetal.value) || 1.68e-8;
            const length = parseFloat(wireLenMeters.value) || 0;
            const areaMm2 = parseFloat(wireCrossAreaMm2.value) || 1;
            const areaM2 = areaMm2 * 1e-6;

            r = areaM2 > 0 ? (rho * length) / areaM2 : 0;

            resResistanceBig.textContent = `${r.toFixed(4)} Ohms (Ω)`;
            resSummary.textContent = `Length: ${length} m \u2022 Cross-Section: ${areaMm2} mm² \u2022 Specific Resistance: ${r.toFixed(4)} Ω (${(r * 1000).toFixed(2)} mΩ)`;

            stSeriesEq.textContent = `${r.toFixed(4)} Ω`;
            stParallelEq.textContent = 'N/A';
        }

        const conductance = r > 0 ? 1 / r : 0;

        stOhms.textContent = `${r.toFixed(3)} Ω`;
        stKiloMilli.textContent = `${(r / 1000).toFixed(4)} kΩ (${(r * 1000).toFixed(1)} mΩ)`;
        stMega.textContent = `${(r / 1e6).toFixed(6)} MΩ`;
        stConductance.textContent = `${conductance.toFixed(5)} S`;
    }

    document.querySelectorAll('.resInput, .resSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_bbb22729');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_bbb22729');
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
