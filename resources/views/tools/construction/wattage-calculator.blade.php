@extends('layouts.app', ['title' => 'Wattage Calculator - Appliance Power, Generator Sizing & Watts to kWh', 'platforms' => $platforms])

@section('content')
<style>
    .watCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .watCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .watCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .watCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .watCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .watCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .watTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .watTabBtn {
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
    .watTabBtn.active {
        background: #fef3c7;
        color: #d97706;
    }

    /* Form Grids */
    .watFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .watField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .watField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .watInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .watInput:focus {
        outline: none;
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
    }
    .watSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .watHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resWatBig {
        font-size: 38px;
        font-weight: 900;
        color: #fbbf24;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .watStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .watStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .watStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .watStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Appliance Checklist */
    .applianceGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }
    .applianceItem {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
    }
    .applianceItem label {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .applianceWatts {
        font-size: 12px;
        font-weight: 800;
        color: #d97706;
        font-family: monospace;
    }

    .watGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .watGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="watCalcWrap">
    <div class="watCalcHeader">
        <div class="watCalcBadge"><i class="fas fa-plug"></i> Volts × Amps, Appliance Sizing &amp; Generator Loads</div>
        <h1 class="watCalcTitle">Wattage Calculator</h1>
        <p class="watCalcSub">Calculate electric power in Watts ($P = V \times I$), kilowatt-hours (kWh), generator surge requirements, and annual energy costs.</p>
    </div>

    <div class="watCalcCard">
        <!-- Tabs -->
        <div class="watTabs">
            <button type="button" class="watTabBtn active" id="tabWatSingle"><i class="fas fa-bolt"></i> Single Appliance / Circuit ($V \times A$)</button>
            <button type="button" class="watTabBtn" id="tabWatGen"><i class="fas fa-gas-pump"></i> Whole-House Backup Generator Sizer</button>
        </div>

        <!-- Mode 1: Single Calculation Form -->
        <div class="watFormGrid" id="gridWatSingle">
            <div class="watField">
                <label for="watVolts">Voltage (Volts - V):</label>
                <input type="number" id="watVolts" class="watInput" value="120" min="1" step="any">
            </div>
            <div class="watField">
                <label for="watAmps">Current (Amps - A):</label>
                <input type="number" id="watAmps" class="watInput" value="12.5" min="0.1" step="any">
            </div>
            <div class="watField">
                <label for="watHours">Daily Usage (Hours/day):</label>
                <input type="number" id="watHours" class="watInput" value="6" min="0.5" max="24" step="0.5">
            </div>
            <div class="watField">
                <label for="watKwhRate">Electricity Cost ($/kWh):</label>
                <input type="number" id="watKwhRate" class="watInput" value="0.16" min="0" step="any">
            </div>
        </div>

        <!-- Mode 2: Generator Sizing Form -->
        <div id="gridWatGen" style="display: none;">
            <div style="font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 14px;">
                <i class="fas fa-check-square" style="color: #d97706;"></i> Select the essential household appliances you need to power during an outage:
            </div>

            <div class="applianceGrid">
                <div class="applianceItem">
                    <label><input type="checkbox" class="genCheck" data-running="800" data-surge="1600" checked> Refrigerator / Freezer</label>
                    <span class="applianceWatts">800W (1,600W Surge)</span>
                </div>
                <div class="applianceItem">
                    <label><input type="checkbox" class="genCheck" data-running="1000" data-surge="2200" checked> Sump Pump (½ HP)</label>
                    <span class="applianceWatts">1,000W (2,200W Surge)</span>
                </div>
                <div class="applianceItem">
                    <label><input type="checkbox" class="genCheck" data-running="600" data-surge="1200" checked> Gas Furnace Fan Blower</label>
                    <span class="applianceWatts">600W (1,200W Surge)</span>
                </div>
                <div class="applianceItem">
                    <label><input type="checkbox" class="genCheck" data-running="1500" data-surge="1500" checked> Microwave Oven</label>
                    <span class="applianceWatts">1,500W (No Surge)</span>
                </div>
                <div class="applianceItem">
                    <label><input type="checkbox" class="genCheck" data-running="200" data-surge="200" checked> LED Home Lighting (10 Rms)</label>
                    <span class="applianceWatts">200W (No Surge)</span>
                </div>
                <div class="applianceItem">
                    <label><input type="checkbox" class="genCheck" data-running="1200" data-surge="1200"> Coffee Maker / Toaster</label>
                    <span class="applianceWatts">1,200W (No Surge)</span>
                </div>
                <div class="applianceItem">
                    <label><input type="checkbox" class="genCheck" data-running="3500" data-surge="5000"> Central AC Unit (3 Ton)</label>
                    <span class="applianceWatts">3,500W (5,000W Surge)</span>
                </div>
                <div class="applianceItem">
                    <label><input type="checkbox" class="genCheck" data-running="1000" data-surge="2500"> Deep Well Water Pump</label>
                    <span class="applianceWatts">1,000W (2,500W Surge)</span>
                </div>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_1937497a" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Wattage
            </button>
            <button type="button" id="btnResetTool_1937497a" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="watHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroWatLbl">Total Power Consumption</div>
            <div class="resWatBig" id="resWatBig">1,500 Watts (1.50 kW)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resWatSummary">120V @ 12.50 A &bull; Daily: 9.00 kWh ($1.44/day) &bull; Annual Cost: $525.60/year &bull; 2.01 HP</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-chart-line" style="color: #d97706;"></i> Energy Consumption &amp; Generator Specs:</div>
        <div class="watStatsGrid">
            <div class="watStatBox">
                <div class="watStatLbl">Real Power in Watts (W)</div>
                <div class="watStatVal" id="stWatts" style="color: #d97706;">1,500 W</div>
            </div>
            <div class="watStatBox">
                <div class="watStatLbl">Kilowatts (kW) / Megawatts (MW)</div>
                <div class="watStatVal" id="stKwMw" style="color: #0284c7;">1.50 kW (0.0015 MW)</div>
            </div>
            <div class="watStatBox">
                <div class="watStatLbl">Daily Energy Usage (kWh)</div>
                <div class="watStatVal" id="stKwhDay" style="color: #059669;">9.00 kWh / day</div>
            </div>
            <div class="watStatBox">
                <div class="watStatLbl">Monthly Electricity Cost</div>
                <div class="watStatVal" id="stCostMo" style="color: #ea580c;">$43.20 / month</div>
            </div>
            <div class="watStatBox">
                <div class="watStatLbl">Mechanical Horsepower (HP)</div>
                <div class="watStatVal" id="stHp" style="color: #9333ea;">2.01 HP</div>
            </div>
            <div class="watStatBox">
                <div class="watStatLbl">Recommended Generator Size</div>
                <div class="watStatVal" id="stGenSize" style="color: #db2777;">2.0 kW Inverter</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="watGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #d97706;"></i> Wattage Formulas &amp; Generator Rules</h4>
            <ul class="watGuideList">
                <li><strong>Watt's Law:</strong> $\text{Watts} = \text{Volts} \times \text{Amperes}$ ($P = V \times I$).</li>
                <li><strong>Energy Consumption (kWh):</strong> $\text{kWh} = \frac{\text{Watts} \times \text{Hours Run}}{1,000}$.</li>
                <li><strong>Running vs Starting (Surge) Watts:</strong> Appliances with electric motors/compressors (refrigerators, ACs, well pumps) require $2\times - 3\times$ extra wattage for $1-2$ seconds at startup.</li>
                <li><strong>Generator Sizing Rule:</strong> Select a generator that can deliver $\text{Total Running Watts} + \text{Highest Single Starting Surge Wattage}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabWatSingle = document.getElementById('tabWatSingle');
    const tabWatGen = document.getElementById('tabWatGen');

    const gridWatSingle = document.getElementById('gridWatSingle');
    const gridWatGen = document.getElementById('gridWatGen');

    const watVolts = document.getElementById('watVolts');
    const watAmps = document.getElementById('watAmps');
    const watHours = document.getElementById('watHours');
    const watKwhRate = document.getElementById('watKwhRate');

    const genChecks = document.querySelectorAll('.genCheck');

    const resWatBig = document.getElementById('resWatBig');
    const resWatSummary = document.getElementById('resWatSummary');

    const stWatts = document.getElementById('stWatts');
    const stKwMw = document.getElementById('stKwMw');
    const stKwhDay = document.getElementById('stKwhDay');
    const stCostMo = document.getElementById('stCostMo');
    const stHp = document.getElementById('stHp');
    const stGenSize = document.getElementById('stGenSize');

    let mode = 'single'; // 'single' or 'gen'

    function setTab(m) {
        mode = m;
        [tabWatSingle, tabWatGen].forEach(t => t.classList.remove('active'));
        [gridWatSingle, gridWatGen].forEach(g => g.style.display = 'none');

        if (m === 'single') {
            tabWatSingle.classList.add('active');
            gridWatSingle.style.display = 'grid';
        } else if (m === 'gen') {
            tabWatGen.classList.add('active');
            gridWatGen.style.display = 'block';
        }
        calculate();
    }

    tabWatSingle.onclick = () => setTab('single');
    tabWatGen.onclick = () => setTab('gen');

    function calculate() {
        let totalWatts = 0;
        let peakSurgeWatts = 0;
        let highestSurgeDelta = 0;
        let dailyKwh = 0;
        let monthlyCost = 0;

        const rate = parseFloat(watKwhRate.value) || 0.16;

        if (mode === 'single') {
            const v = parseFloat(watVolts.value) || 0;
            const a = parseFloat(watAmps.value) || 0;
            const hrs = parseFloat(watHours.value) || 0;

            totalWatts = v * a;
            peakSurgeWatts = totalWatts;
            dailyKwh = (totalWatts * hrs) / 1000;
            monthlyCost = dailyKwh * rate * 30;

            const kw = totalWatts / 1000;
            const hp = totalWatts / 745.7;

            resWatBig.textContent = totalWatts >= 1000 ? `${totalWatts.toLocaleString()} Watts (${kw.toFixed(2)} kW)` : `${totalWatts.toFixed(0)} Watts`;
            resWatSummary.textContent = `${v}V @ ${a.toFixed(2)} A \u2022 Daily: ${dailyKwh.toFixed(2)} kWh ($${(dailyKwh * rate).toFixed(2)}/day) \u2022 Annual Cost: $${(monthlyCost * 12).toFixed(2)}/yr \u2022 ${hp.toFixed(2)} HP`;

            stWatts.textContent = `${totalWatts.toLocaleString()} W`;
            stKwMw.textContent = `${kw.toFixed(2)} kW (${(kw/1000).toFixed(4)} MW)`;
            stKwhDay.textContent = `${dailyKwh.toFixed(2)} kWh / day`;
            stCostMo.textContent = `$${monthlyCost.toFixed(2)} / month`;
            stHp.textContent = `${hp.toFixed(2)} HP`;
            stGenSize.textContent = `${(Math.ceil((kw * 1.2) * 2) / 2).toFixed(1)} kW Inverter`;
        } else if (mode === 'gen') {
            genChecks.forEach(cb => {
                if (cb.checked) {
                    const run = parseFloat(cb.dataset.running) || 0;
                    const surge = parseFloat(cb.dataset.surge) || run;
                    totalWatts += run;

                    const delta = surge - run;
                    if (delta > highestSurgeDelta) {
                        highestSurgeDelta = delta;
                    }
                }
            });

            peakSurgeWatts = totalWatts + highestSurgeDelta;
            const totalKw = totalWatts / 1000;
            const peakKw = peakSurgeWatts / 1000;
            const recGenSizeKw = Math.ceil((peakSurgeWatts * 1.15) / 500) * 0.5; // 15% safety buffer

            dailyKwh = (totalWatts * 12) / 1000; // estimated 12 hrs/day outage run
            monthlyCost = dailyKwh * rate * 30;

            resWatBig.textContent = `${totalWatts.toLocaleString()} W Running (${peakSurgeWatts.toLocaleString()} W Surge)`;
            resWatSummary.textContent = `Running Load: ${totalKw.toFixed(2)} kW \u2022 Peak Surge Load: ${peakKw.toFixed(2)} kW \u2022 Recommend ${recGenSizeKw} kW Generator`;

            stWatts.textContent = `${totalWatts.toLocaleString()} W Running`;
            stKwMw.textContent = `Surge: ${peakSurgeWatts.toLocaleString()} W`;
            stKwhDay.textContent = `~${dailyKwh.toFixed(1)} kWh (12hr run)`;
            stCostMo.textContent = `$${(dailyKwh * rate).toFixed(2)} / day fuel est`;
            stHp.textContent = `${(totalWatts / 745.7).toFixed(2)} HP Running`;
            stGenSize.textContent = `${recGenSizeKw} kW Generator`;
        }
    }

    document.querySelectorAll('.watInput, .genCheck').forEach(el => {
        el.addEventListener('input', calculate);
        el.addEventListener('change', calculate);
    });

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_1937497a');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_1937497a');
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
