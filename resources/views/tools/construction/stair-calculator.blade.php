@extends('layouts.app', ['title' => 'Stair Calculator - Riser, Tread, Stringer & Code Compliance', 'platforms' => $platforms])

@section('content')
<style>
    .stairCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .stairCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .stairCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(202, 138, 4, 0.15) 0%, rgba(161, 98, 7, 0.15) 100%);
        color: #ca8a04;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .stairCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .stairCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .stairCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .stairFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .stairField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .stairField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .stairInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .stairInput:focus {
        outline: none;
        border-color: #ca8a04;
        box-shadow: 0 0 0 3px rgba(202, 138, 4, 0.15);
    }
    .stairSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .stairHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resStairBig {
        font-size: 38px;
        font-weight: 900;
        color: #facc15;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .stairStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .stairStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .stairStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .stairStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .stairGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .stairGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="stairCalcWrap">
    <div class="stairCalcHeader">
        <div class="stairCalcBadge"><i class="fas fa-stairs"></i> Risers, Treads, Stringer Length &amp; Incline Engine</div>
        <h1 class="stairCalcTitle">Stair Calculator</h1>
        <p class="stairCalcSub">Calculate exact stair dimensions, number of risers, tread depth, stringer board length, and building code compliance (IRC 7.75" rule).</p>
    </div>

    <div class="stairCalcCard">
        <!-- Stair Elevation Form -->
        <div class="stairFormGrid">
            <div class="stairField">
                <label for="totalRise">Total Height / Total Rise (Inches):</label>
                <input type="number" id="totalRise" class="stairInput" value="108" min="12" step="any" placeholder="e.g. 108 in for 9 ft floor">
            </div>
            <div class="stairField">
                <label for="targetRiser">Target / Ideal Riser Height (Inches):</label>
                <input type="number" id="targetRiser" class="stairInput" value="7.5" min="4" max="8.5" step="0.25">
            </div>
            <div class="stairField">
                <label for="treadDepth">Tread Depth / Run per Step (Inches):</label>
                <input type="number" id="treadDepth" class="stairInput" value="10.5" min="8" max="14" step="0.25">
            </div>
            <div class="stairField">
                <label for="stringerCount">Number of Stringers (Beams):</label>
                <select id="stringerCount" class="stairSelect">
                    <option value="2">2 Stringers (Narrow stairs &lt; 36")</option>
                    <option value="3" selected>3 Stringers (Standard 36" - 42" stairs)</option>
                    <option value="4">4 Stringers (Wide 48" or Heavy Deck)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_ff83f8a1" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-hammer"></i> Calculate Stair
            </button>
            <button type="button" id="btnResetTool_ff83f8a1" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="stairHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroStairLbl">Stair Blueprint &amp; Stringer Layout</div>
            <div class="resStairBig" id="resStairBig">14 Risers @ 7.71"</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resStairSummary">13 Treads @ 10.50" &bull; Total Run: 136.5 in (11.38 ft) &bull; Angle: 36.3° &bull; Stringer Board: 16.0 ft (2x12)</div>
        </div>

        <!-- Metrics Grid -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-ruler-combined" style="color: #ca8a04;"></i> Exact Step-by-Step Framing Specifications:</div>
        <div class="stairStatsGrid">
            <div class="stairStatBox">
                <div class="stairStatLbl">Number of Risers (Steps)</div>
                <div class="stairStatVal" id="stNumRisers" style="color: #ca8a04;">14 Risers</div>
            </div>
            <div class="stairStatBox">
                <div class="stairStatLbl">Exact Individual Riser Height</div>
                <div class="stairStatVal" id="stExactRiser" style="color: #0284c7;">7.71 Inches</div>
            </div>
            <div class="stairStatBox">
                <div class="stairStatLbl">Number of Treads</div>
                <div class="stairStatVal" id="stNumTreads" style="color: #059669;">13 Treads</div>
            </div>
            <div class="stairStatBox">
                <div class="stairStatLbl">Total Horizontal Run</div>
                <div class="stairStatVal" id="stTotalRun" style="color: #9333ea;">136.5 in (11.38 ft)</div>
            </div>
            <div class="stairStatBox">
                <div class="stairStatLbl">Stringer Board Length (2x12)</div>
                <div class="stairStatVal" id="stStringerLen" style="color: #db2777;">14.50 ft (Buy 16 ft)</div>
            </div>
            <div class="stairStatBox">
                <div class="stairStatLbl">Incline / Slope Angle</div>
                <div class="stairStatVal" id="stAngle" style="color: #0d9488;">36.3° (Standard)</div>
            </div>
        </div>

        <!-- Code Compliance Alert -->
        <div id="codeStatusBox" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 14px 18px; margin-bottom: 24px; color: #166534; font-size: 13.5px; font-weight: 700;">
            <i class="fas fa-circle-check"></i> <span id="codeStatusText">IRC Building Code Compliant: Riser is under 7.75" maximum, Tread is at or above 10" minimum, and 2R + T rule equals 25.92".</span>
        </div>

        <!-- Guide Box -->
        <div class="stairGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ca8a04;"></i> International Residential Code (IRC) Stair Rules</h4>
            <ul class="stairGuideList">
                <li><strong>Maximum Riser Height:</strong> Maximum allowed riser height in US residential construction is $7\frac{3}{4}"$ ($197\text{ mm}$).</li>
                <li><strong>Minimum Tread Depth:</strong> Minimum allowed tread run is $10"$ ($254\text{ mm}$) with nosing.</li>
                <li><strong>The Blondel Stair Formula:</strong> Ideal stair comfort follows $2 \times \text{Rise} + \text{Tread} = 24" - 25"$.</li>
                <li><strong>Stringer Lumber Sizing:</strong> Stair stringers are cut from minimum $2 \times 12$ structural dimensional lumber to maintain sufficient throat depth ($\ge 3.5"$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const totalRise = document.getElementById('totalRise');
    const targetRiser = document.getElementById('targetRiser');
    const treadDepth = document.getElementById('treadDepth');
    const stringerCount = document.getElementById('stringerCount');

    const resStairBig = document.getElementById('resStairBig');
    const resStairSummary = document.getElementById('resStairSummary');

    const stNumRisers = document.getElementById('stNumRisers');
    const stExactRiser = document.getElementById('stExactRiser');
    const stNumTreads = document.getElementById('stNumTreads');
    const stTotalRun = document.getElementById('stTotalRun');
    const stStringerLen = document.getElementById('stStringerLen');
    const stAngle = document.getElementById('stAngle');

    const codeStatusBox = document.getElementById('codeStatusBox');
    const codeStatusText = document.getElementById('codeStatusText');

    function calculate() {
        const rise = parseFloat(totalRise.value) || 0;
        const targetR = parseFloat(targetRiser.value) || 7.5;
        const tread = parseFloat(treadDepth.value) || 10.5;

        // Number of risers must be integer
        const numRisers = Math.max(1, Math.round(rise / targetR));
        const exactRiser = rise / numRisers;
        const numTreads = numRisers - 1;

        const totalRunInches = numTreads * tread;
        const totalRunFeet = totalRunInches / 12;

        // Incline Angle: arctan(rise / run)
        const angleRad = Math.atan(rise / totalRunInches);
        const angleDeg = angleRad * (180 / Math.PI);

        // Stringer length = sqrt(rise^2 + run^2) in feet
        const stringerLengthInches = Math.sqrt(Math.pow(rise, 2) + Math.pow(totalRunInches, 2));
        const stringerLengthFeet = stringerLengthInches / 12;
        const buyLumberLen = Math.ceil(stringerLengthFeet / 2) * 2; // Lumber sold in 2ft increments (10, 12, 14, 16)

        // Blondel rule: 2R + T
        const blondel = (2 * exactRiser) + tread;

        // Code compliance check
        const isCodeRiser = exactRiser <= 7.75 && exactRiser >= 4;
        const isCodeTread = tread >= 10;
        const isCompliant = isCodeRiser && isCodeTread;

        if (isCompliant) {
            codeStatusBox.style.background = '#f0fdf4';
            codeStatusBox.style.borderColor = '#bbf7d0';
            codeStatusBox.style.color = '#166534';
            codeStatusText.innerHTML = `<strong>IRC Code Compliant:</strong> Riser is ${exactRiser.toFixed(2)}" (max 7.75"), Tread is ${tread.toFixed(2)}" (min 10.0"), and 2R + T = ${blondel.toFixed(1)}".`;
        } else {
            codeStatusBox.style.background = '#fef2f2';
            codeStatusBox.style.borderColor = '#fecaca';
            codeStatusBox.style.color = '#991b1b';
            codeStatusText.innerHTML = `<strong>Code Warning:</strong> ${exactRiser > 7.75 ? `Riser (${exactRiser.toFixed(2)}") exceeds 7.75" IRC maximum. ` : ''}${tread < 10 ? `Tread (${tread.toFixed(2)}") is below 10" minimum. ` : ''}Adjust target riser or tread depth.`;
        }

        resStairBig.textContent = `${numRisers} Risers @ ${exactRiser.toFixed(2)}"`;
        resStairSummary.textContent = `${numTreads} Treads @ ${tread.toFixed(2)}" \u2022 Total Run: ${totalRunInches.toFixed(1)} in (${totalRunFeet.toFixed(2)} ft) \u2022 Incline Angle: ${angleDeg.toFixed(1)}° \u2022 Stringers: ${stringerCount.value}x 2x12 (${buyLumberLen} ft ea)`;

        stNumRisers.textContent = `${numRisers} Risers`;
        stExactRiser.textContent = `${exactRiser.toFixed(2)} Inches`;
        stNumTreads.textContent = `${numTreads} Treads`;
        stTotalRun.textContent = `${totalRunInches.toFixed(1)}" (${totalRunFeet.toFixed(2)} ft)`;
        stStringerLen.textContent = `${stringerLengthFeet.toFixed(2)} ft (Buy ${buyLumberLen} ft)`;
        stAngle.textContent = `${angleDeg.toFixed(1)}° (${angleDeg >= 30 && angleDeg <= 38 ? 'Ideal' : 'Steep'})`;
    }

    document.querySelectorAll('.stairInput, .stairSelect').forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_ff83f8a1');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_ff83f8a1');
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
