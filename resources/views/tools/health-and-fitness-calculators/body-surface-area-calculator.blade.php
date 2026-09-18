@extends('layouts.app', ['title' => 'Body Surface Area Calculator (BSA) - Mosteller & Du Bois Formulas', 'platforms' => $platforms])

@section('content')
<style>
    .bsaCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bsaCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bsaCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bsaCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bsaCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bsaCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .bsaTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .bsaTabBtn {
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
    .bsaTabBtn.active {
        background: #e0e7ff;
        color: #4f46e5;
    }

    /* Form Grids */
    .bsaFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .bsaField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .bsaField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .bsaInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .bsaInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .bsaHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBsaBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .bsaStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .bsaStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .bsaStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .bsaStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .bsaTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .bsaTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .bsaTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .bsaTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .bsaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bsaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bsaCalcWrap">
    <div class="bsaCalcHeader">
        <div class="bsaCalcBadge"><i class="fas fa-microscope"></i> Clinical Pharmacotherapy &amp; Medical Dosage Engine</div>
        <h1 class="bsaCalcTitle">Body Surface Area Calculator</h1>
        <p class="bsaCalcSub">Compute total body surface area (BSA) across 6 clinical medical formulas for chemotherapy dosage, cardiac index, and renal eGFR scaling.</p>
    </div>

    <div class="bsaCalcCard">
        <!-- Tabs -->
        <div class="bsaTabs">
            <button type="button" class="bsaTabBtn active" id="tabModeMetric"><i class="fas fa-ruler"></i> Metric Units (cm, kg)</button>
            <button type="button" class="bsaTabBtn" id="tabModeImperial"><i class="fas fa-ruler-vertical"></i> Imperial Units (ft/in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="bsaFormGrid">
            <!-- Height -->
            <div class="bsaField" id="boxBsaHeightMetric">
                <label for="bsaHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="bsaHeightCm" class="bsaInput" value="175" min="30" max="260" step="0.5">
            </div>

            <div class="bsaField" id="boxBsaHeightImperial" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="bsaHeightFt" class="bsaInput" value="5" min="1" max="8" style="flex: 1;" placeholder="Feet">
                    <input type="number" id="bsaHeightIn" class="bsaInput" value="9" min="0" max="11" style="flex: 1;" placeholder="Inches">
                </div>
            </div>

            <!-- Weight -->
            <div class="bsaField" id="boxBsaWeightMetric">
                <label for="bsaWeightKg"><i class="fas fa-weight-hanging" style="color: #0284c7;"></i> Body Weight (kg):</label>
                <input type="number" id="bsaWeightKg" class="bsaInput" value="70" min="2" max="350" step="0.5">
            </div>

            <div class="bsaField" id="boxBsaWeightImperial" style="display: none;">
                <label for="bsaWeightLbs"><i class="fas fa-weight-hanging" style="color: #0284c7;"></i> Body Weight (lbs):</label>
                <input type="number" id="bsaWeightLbs" class="bsaInput" value="154" min="5" max="750" step="0.5">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_15b2f2b2" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Body Surface Area
            </button>
            <button type="button" id="btnResetTool_15b2f2b2" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="bsaHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Body Surface Area (Mosteller Formula)</div>
            <div class="resBsaBig" id="resBsaBig">1.84 m&sup2;</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Imperial BSA: 19.85 ft&sup2; &bull; Du Bois: 1.83 m&sup2; &bull; Average Adult Male: 1.90 m&sup2;</div>
        </div>

        <!-- Metrics Grid -->
        <div class="bsaStatsGrid">
            <div class="bsaStatBox">
                <div class="bsaStatLbl">Mosteller BSA (m&sup2;)</div>
                <div class="bsaStatVal" id="stMosteller" style="color: #4f46e5;">1.84 m&sup2;</div>
            </div>
            <div class="bsaStatBox">
                <div class="bsaStatLbl">Du Bois BSA (m&sup2;)</div>
                <div class="bsaStatVal" id="stDubois" style="color: #0284c7;">1.83 m&sup2;</div>
            </div>
            <div class="bsaStatBox">
                <div class="bsaStatLbl">Imperial Surface (ft&sup2;)</div>
                <div class="bsaStatVal" id="stFt2" style="color: #059669;">19.85 ft&sup2;</div>
            </div>
            <div class="bsaStatBox">
                <div class="bsaStatLbl">eGFR Ratio (/ 1.73m&sup2;)</div>
                <div class="bsaStatVal" id="stEgfr" style="color: #ea580c;">1.07 &times; Std</div>
            </div>
        </div>

        <!-- Clinical Comparison Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #4f46e5;"></i> Clinical Medical BSA Equation Comparison:</div>
        <div class="bsaTableWrap">
            <table class="bsaTable">
                <thead>
                    <tr>
                        <th>Medical Equation</th>
                        <th>Formula</th>
                        <th>Calculated BSA (m&sup2;)</th>
                        <th>Clinical Application</th>
                    </tr>
                </thead>
                <tbody id="bsaTableBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="bsaGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Clinical Importance of Body Surface Area (BSA)</h4>
            <ul class="bsaGuideList">
                <li><strong>Chemotherapy &amp; Pharmacotherapy Dosing:</strong> In oncology and critical care, toxic therapeutic drugs (e.g. paclitaxel, cisplatin) are dosed per $m^2$ of BSA rather than simple body weight to prevent organ overdosing.</li>
                <li><strong>Hemodynamics &amp; Cardiac Index (CI):</strong> Cardiac Index divides cardiac output by BSA ($L/\text{min}/m^2$) to evaluate heart pump function relative to patient body size.</li>
                <li><strong>Standard Reference Values:</strong> Average Adult Male: $\approx 1.9\ m^2$, Average Adult Female: $\approx 1.6\ m^2$, Standard Renal Normalization: $1.73\ m^2$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabModeMetric = document.getElementById('tabModeMetric');
    const tabModeImperial = document.getElementById('tabModeImperial');

    const boxBsaHeightMetric = document.getElementById('boxBsaHeightMetric');
    const boxBsaHeightImperial = document.getElementById('boxBsaHeightImperial');
    const boxBsaWeightMetric = document.getElementById('boxBsaWeightMetric');
    const boxBsaWeightImperial = document.getElementById('boxBsaWeightImperial');

    const bsaHeightCm = document.getElementById('bsaHeightCm');
    const bsaHeightFt = document.getElementById('bsaHeightFt');
    const bsaHeightIn = document.getElementById('bsaHeightIn');
    const bsaWeightKg = document.getElementById('bsaWeightKg');
    const bsaWeightLbs = document.getElementById('bsaWeightLbs');

    const resBsaBig = document.getElementById('resBsaBig');
    const resSummary = document.getElementById('resSummary');

    const stMosteller = document.getElementById('stMosteller');
    const stDubois = document.getElementById('stDubois');
    const stFt2 = document.getElementById('stFt2');
    const stEgfr = document.getElementById('stEgfr');
    const bsaTableBody = document.getElementById('bsaTableBody');

    let mode = 'metric'; // 'metric' or 'imperial'

    tabModeMetric.onclick = () => {
        mode = 'metric';
        tabModeMetric.classList.add('active');
        tabModeImperial.classList.remove('active');
        boxBsaHeightMetric.style.display = 'flex';
        boxBsaHeightImperial.style.display = 'none';
        boxBsaWeightMetric.style.display = 'flex';
        boxBsaWeightImperial.style.display = 'none';
        calculate();
    };

    tabModeImperial.onclick = () => {
        mode = 'imperial';
        tabModeImperial.classList.add('active');
        tabModeMetric.classList.remove('active');
        boxBsaHeightMetric.style.display = 'none';
        boxBsaHeightImperial.style.display = 'flex';
        boxBsaWeightMetric.style.display = 'none';
        boxBsaWeightImperial.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 0;
        let weightKg = 0;

        if (mode === 'metric') {
            heightCm = parseFloat(bsaHeightCm.value) || 175;
            weightKg = parseFloat(bsaWeightKg.value) || 70;
        } else {
            const ft = parseFloat(bsaHeightFt.value) || 5;
            const inch = parseFloat(bsaHeightIn.value) || 9;
            heightCm = ((ft * 12) + inch) * 2.54;
            const lbs = parseFloat(bsaWeightLbs.value) || 154;
            weightKg = lbs * 0.453592;
        }

        // Mosteller: sqrt((H * W) / 3600)
        const mosteller = Math.sqrt((heightCm * weightKg) / 3600);

        // Du Bois & Du Bois: 0.007184 * W^0.425 * H^0.725
        const dubois = 0.007184 * Math.pow(weightKg, 0.425) * Math.pow(heightCm, 0.725);

        // Haycock: 0.024265 * W^0.5378 * H^0.3964
        const haycock = 0.024265 * Math.pow(weightKg, 0.5378) * Math.pow(heightCm, 0.3964);

        // Gehan & George: 0.0235 * W^0.51456 * H^0.42246
        const gehan = 0.0235 * Math.pow(weightKg, 0.51456) * Math.pow(heightCm, 0.42246);

        // Boyd: 0.0003207 * (H^0.3) * (W * 1000)^(0.7285 - (0.0188 * log10(W * 1000)))
        const weightG = weightKg * 1000;
        const boydExp = 0.7285 - (0.0188 * (Math.log(weightG) / Math.LN10));
        const boyd = 0.0003207 * Math.pow(heightCm, 0.3) * Math.pow(weightG, boydExp);

        // Fujimoto: 0.008883 * W^0.444 * H^0.663
        const fujimoto = 0.008883 * Math.pow(weightKg, 0.444) * Math.pow(heightCm, 0.663);

        const bsaFt2 = mosteller * 10.7639;
        const egfrRatio = (mosteller / 1.73).toFixed(2);

        resBsaBig.textContent = `${mosteller.toFixed(2)} m\u00B2`;
        resSummary.textContent = `Imperial: ${bsaFt2.toFixed(2)} ft\u00B2 \u2022 Du Bois: ${dubois.toFixed(2)} m\u00B2 \u2022 Reference Ratio (1.73m\u00B2): ${egfrRatio}\u00D7`;

        stMosteller.textContent = `${mosteller.toFixed(2)} m\u00B2`;
        stDubois.textContent = `${dubois.toFixed(2)} m\u00B2`;
        stFt2.textContent = `${bsaFt2.toFixed(2)} ft\u00B2`;
        stEgfr.textContent = `${egfrRatio} \u00D7 Std`;

        const formulas = [
            { name: 'Mosteller (1987)', form: '\u221A((Height \u00D7 Weight) / 3600)', val: mosteller, app: 'Clinical Gold Standard (Oncology & Critical Care)' },
            { name: 'Du Bois & Du Bois (1916)', form: '0.007184 \u00D7 W^0.425 \u00D7 H^0.725', val: dubois, app: 'Classic Reference Equation (Physiology & Metabolic Baselines)' },
            { name: 'Haycock (1978)', form: '0.024265 \u00D7 W^0.5378 \u00D7 H^0.3964', val: haycock, app: 'Pediatric Medicine & Neonatal Care' },
            { name: 'Gehan & George (1970)', form: '0.0235 \u00D7 W^0.51456 \u00D7 H^0.42246', val: gehan, app: 'Cancer Chemotherapy Dosage Trials' },
            { name: 'Boyd (1935)', form: '0.0003207 \u00D7 H^0.3 \u00D7 (W_g)^exp', val: boyd, app: 'Broad Demographic Body Mass Scaling' },
            { name: 'Fujimoto (1968)', form: '0.008883 \u00D7 W^0.444 \u00D7 H^0.663', val: fujimoto, app: 'Asian Demographic Normative Studies' }
        ];

        bsaTableBody.innerHTML = '';
        formulas.forEach(f => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${f.name}</strong></td>
                <td><span style="font-family: monospace; color: #64748b; font-size: 12.5px;">${f.form}</span></td>
                <td><strong style="color: #4f46e5; font-family: monospace; font-size: 15px;">${f.val.toFixed(3)} m\u00B2</strong></td>
                <td><span style="color: #475569; font-size: 12.5px;">${f.app}</span></td>
            `;
            bsaTableBody.appendChild(tr);
        });
    }

    [bsaHeightCm, bsaHeightFt, bsaHeightIn, bsaWeightKg, bsaWeightLbs].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_15b2f2b2');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_15b2f2b2');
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
