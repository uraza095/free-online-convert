@extends('layouts.app', ['title' => 'Lean Body Mass Calculator (LBM) - Boer, James & Hume Formulas', 'platforms' => $platforms])

@section('content')
<style>
    .lbmCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .lbmCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .lbmCalcBadge {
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
    .lbmCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .lbmCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .lbmCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .lbmTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .lbmTabBtn {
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
    .lbmTabBtn.active {
        background: #eef2ff;
        color: #4f46e5;
    }

    /* Form Grids */
    .lbmFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .lbmField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .lbmField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .lbmInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .lbmInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .lbmHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resLbmBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Body Composition Ratio Bar */
    .lbmRatioWrap {
        margin: 18px 0 10px 0;
    }
    .lbmRatioBar {
        height: 16px;
        border-radius: 99px;
        background: #e2e8f0;
        display: flex;
        overflow: hidden;
    }
    .lbmRatioLean {
        background: #4f46e5;
        transition: width 0.3s;
    }
    .lbmRatioFat {
        background: #f97316;
        transition: width 0.3s;
    }

    /* Metrics Grid */
    .lbmStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .lbmStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .lbmStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .lbmStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .lbmTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .lbmTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .lbmTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .lbmTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .lbmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .lbmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="lbmCalcWrap">
    <div class="lbmCalcHeader">
        <div class="lbmCalcBadge"><i class="fas fa-dumbbell"></i> Clinical Lean Body Mass (LBM) Solver</div>
        <h1 class="lbmCalcTitle">Lean Body Mass Calculator</h1>
        <p class="lbmCalcSub">Calculate your exact Lean Body Mass (muscle, bone, organs, water) vs. fat mass using the Boer, James, and Hume scientific equations.</p>
    </div>

    <div class="lbmCalcCard">
        <!-- Tabs -->
        <div class="lbmTabs">
            <button type="button" class="lbmTabBtn active" id="tabLbmMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="lbmTabBtn" id="tabLbmImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="lbmFormGrid">
            <div class="lbmField">
                <label for="lbmGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="lbmGender" class="lbmInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="lbmField">
                <label for="lbmAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="lbmAge" class="lbmInput" value="28" min="10" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="lbmField" id="boxLbmMetricHeight">
                <label for="lbmHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="lbmHeightCm" class="lbmInput" value="175" min="100" max="250" step="0.1">
            </div>

            <div class="lbmField" id="boxLbmMetricWeight">
                <label for="lbmWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Body Weight (kg):</label>
                <input type="number" id="lbmWeightKg" class="lbmInput" value="75" min="20" max="300" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="lbmField" id="boxLbmImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="lbmHeightFt" class="lbmInput" value="5" min="3" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="lbmHeightIn" class="lbmInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="lbmField" id="boxLbmImpWeight" style="display: none;">
                <label for="lbmWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Body Weight (lbs):</label>
                <input type="number" id="lbmWeightLbs" class="lbmInput" value="165" min="40" max="660" step="0.1">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_9b355fbb" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Lean Body Mass
            </button>
            <button type="button" id="btnResetTool_9b355fbb" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="lbmHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Lean Body Mass (Boer Formula)</div>
            <div class="resLbmBig" id="resLbmBig">59.8 kg (131.8 lbs)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Lean Mass: 79.7% &bull; Body Fat Mass: 15.2 kg (20.3%)</div>
            
            <!-- Ratio Bar -->
            <div class="lbmRatioWrap">
                <div class="lbmRatioBar">
                    <div class="lbmRatioLean" id="barLean" style="width: 80%;"></div>
                    <div class="lbmRatioFat" id="barFat" style="width: 20%;"></div>
                </div>
                <div style="display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; font-weight: 700; margin-top: 4px;">
                    <span style="color: #818cf8;"><i class="fas fa-square"></i> Lean Mass (<span id="txtLeanPct">80%</span>)</span>
                    <span style="color: #fb923c;"><i class="fas fa-square"></i> Fat Mass (<span id="txtFatPct">20%</span>)</span>
                </div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="lbmStatsGrid">
            <div class="lbmStatBox">
                <div class="lbmStatLbl">James Formula (1976)</div>
                <div class="lbmStatVal" id="stJames" style="color: #4f46e5;">58.7 kg</div>
            </div>
            <div class="lbmStatBox">
                <div class="lbmStatLbl">Hume Formula (1966)</div>
                <div class="lbmStatVal" id="stHume" style="color: #059669;">57.9 kg</div>
            </div>
            <div class="lbmStatBox">
                <div class="lbmStatLbl">Daily Protein Target (Athletic)</div>
                <div class="lbmStatVal" id="stProtein" style="color: #ea580c;">120 – 132g / day</div>
            </div>
            <div class="lbmStatBox">
                <div class="lbmStatLbl">Resting BMR Fuel Floor</div>
                <div class="lbmStatVal" id="stBmrFloor" style="color: #9333ea;">1,661 kcal</div>
            </div>
        </div>

        <!-- Clinical Formula Breakdown Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #4f46e5;"></i> Clinical Lean Body Mass Equations Comparison:</div>
        <div class="lbmTableWrap">
            <table class="lbmTable">
                <thead>
                    <tr>
                        <th>Medical Equation</th>
                        <th>Year</th>
                        <th>Lean Body Mass</th>
                        <th>Fat Mass</th>
                        <th>Body Fat % Equivalent</th>
                    </tr>
                </thead>
                <tbody id="lbmFormulaBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="lbmGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #4f46e5;"></i> Why Lean Body Mass Matters</h4>
            <ul class="lbmGuideList">
                <li><strong>What is LBM?</strong> Lean Body Mass equals your total body weight minus total adipose fat mass: $\text{LBM} = \text{Total Weight} - \text{Fat Mass}$.</li>
                <li><strong>Athletic Protein Needs:</strong> Evidence-based sports nutrition suggests athletes consume $1.6 - 2.2\text{g}$ of protein per kg of Lean Body Mass to maximize hypertrophy and recovery.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabLbmMetric = document.getElementById('tabLbmMetric');
    const tabLbmImperial = document.getElementById('tabLbmImperial');

    const boxLbmMetricHeight = document.getElementById('boxLbmMetricHeight');
    const boxLbmMetricWeight = document.getElementById('boxLbmMetricWeight');
    const boxLbmImpHeight = document.getElementById('boxLbmImpHeight');
    const boxLbmImpWeight = document.getElementById('boxLbmImpWeight');

    const lbmGender = document.getElementById('lbmGender');
    const lbmAge = document.getElementById('lbmAge');
    const lbmHeightCm = document.getElementById('lbmHeightCm');
    const lbmWeightKg = document.getElementById('lbmWeightKg');
    const lbmHeightFt = document.getElementById('lbmHeightFt');
    const lbmHeightIn = document.getElementById('lbmHeightIn');
    const lbmWeightLbs = document.getElementById('lbmWeightLbs');

    const resLbmBig = document.getElementById('resLbmBig');
    const resSummary = document.getElementById('resSummary');
    const barLean = document.getElementById('barLean');
    const barFat = document.getElementById('barFat');
    const txtLeanPct = document.getElementById('txtLeanPct');
    const txtFatPct = document.getElementById('txtFatPct');

    const stJames = document.getElementById('stJames');
    const stHume = document.getElementById('stHume');
    const stProtein = document.getElementById('stProtein');
    const stBmrFloor = document.getElementById('stBmrFloor');
    const lbmFormulaBody = document.getElementById('lbmFormulaBody');

    let unit = 'metric';

    tabLbmMetric.onclick = () => {
        unit = 'metric';
        tabLbmMetric.classList.add('active');
        tabLbmImperial.classList.remove('active');
        boxLbmMetricHeight.style.display = 'flex';
        boxLbmMetricWeight.style.display = 'flex';
        boxLbmImpHeight.style.display = 'none';
        boxLbmImpWeight.style.display = 'none';
        calculate();
    };

    tabLbmImperial.onclick = () => {
        unit = 'imperial';
        tabLbmImperial.classList.add('active');
        tabLbmMetric.classList.remove('active');
        boxLbmMetricHeight.style.display = 'none';
        boxLbmMetricWeight.style.display = 'none';
        boxLbmImpHeight.style.display = 'flex';
        boxLbmImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 0;
        let weightKg = 0;

        if (unit === 'metric') {
            heightCm = parseFloat(lbmHeightCm.value) || 175;
            weightKg = parseFloat(lbmWeightKg.value) || 75;
        } else {
            const ft = parseFloat(lbmHeightFt.value) || 5;
            const inch = parseFloat(lbmHeightIn.value) || 9;
            heightCm = ((ft * 12) + inch) * 2.54;
            weightKg = (parseFloat(lbmWeightLbs.value) || 165) * 0.453592;
        }

        const isMale = lbmGender.value === 'male';

        // 1. Boer Formula (1984)
        let lbmBoer = 0;
        if (isMale) {
            lbmBoer = (0.407 * weightKg) + (0.267 * heightCm) - 19.2;
        } else {
            lbmBoer = (0.252 * weightKg) + (0.473 * heightCm) - 48.3;
        }

        // 2. James Formula (1976)
        let lbmJames = 0;
        if (isMale) {
            lbmJames = (1.1 * weightKg) - (128 * Math.pow(weightKg / heightCm, 2));
        } else {
            lbmJames = (1.07 * weightKg) - (148 * Math.pow(weightKg / heightCm, 2));
        }

        // 3. Hume Formula (1966)
        let lbmHume = 0;
        if (isMale) {
            lbmHume = (0.32810 * weightKg) + (0.33929 * heightCm) - 29.5336;
        } else {
            lbmHume = (0.29569 * weightKg) + (0.41813 * heightCm) - 43.2933;
        }

        lbmBoer = Math.max(10, Math.min(weightKg * 0.95, lbmBoer));
        lbmJames = Math.max(10, Math.min(weightKg * 0.95, lbmJames));
        lbmHume = Math.max(10, Math.min(weightKg * 0.95, lbmHume));

        const fatMassBoer = Math.max(0, weightKg - lbmBoer);
        const leanPct = (lbmBoer / weightKg) * 100;
        const fatPct = (fatMassBoer / weightKg) * 100;

        const proteinMin = Math.round(lbmBoer * 1.6);
        const proteinMax = Math.round(lbmBoer * 2.2);
        const bmrKatch = Math.round(370 + (21.6 * lbmBoer));

        if (unit === 'metric') {
            resLbmBig.textContent = `${lbmBoer.toFixed(1)} kg (${(lbmBoer * 2.20462).toFixed(1)} lbs)`;
            resSummary.textContent = `Lean Mass: ${leanPct.toFixed(1)}% \u2022 Body Fat Mass: ${fatMassBoer.toFixed(1)} kg (${fatPct.toFixed(1)}%)`;
            stJames.textContent = `${lbmJames.toFixed(1)} kg`;
            stHume.textContent = `${lbmHume.toFixed(1)} kg`;
        } else {
            resLbmBig.textContent = `${(lbmBoer * 2.20462).toFixed(1)} lbs (${lbmBoer.toFixed(1)} kg)`;
            resSummary.textContent = `Lean Mass: ${leanPct.toFixed(1)}% \u2022 Body Fat Mass: ${(fatMassBoer * 2.20462).toFixed(1)} lbs (${fatPct.toFixed(1)}%)`;
            stJames.textContent = `${(lbmJames * 2.20462).toFixed(1)} lbs`;
            stHume.textContent = `${(lbmHume * 2.20462).toFixed(1)} lbs`;
        }

        barLean.style.width = `${leanPct}%`;
        barFat.style.width = `${fatPct}%`;
        txtLeanPct.textContent = `${leanPct.toFixed(1)}%`;
        txtFatPct.textContent = `${fatPct.toFixed(1)}%`;

        stProtein.textContent = `${proteinMin} – ${proteinMax}g / day`;
        stBmrFloor.textContent = `${bmrKatch.toLocaleString()} kcal`;

        const formulas = [
            { name: 'Boer Formula (Clinical Standard)', year: '1984', lbm: lbmBoer },
            { name: 'James Formula', year: '1976', lbm: lbmJames },
            { name: 'Hume Formula', year: '1966', lbm: lbmHume }
        ];

        lbmFormulaBody.innerHTML = '';
        formulas.forEach(f => {
            const fat = weightKg - f.lbm;
            const bf = (fat / weightKg) * 100;
            const lbmStr = unit === 'metric' ? `${f.lbm.toFixed(1)} kg` : `${(f.lbm * 2.20462).toFixed(1)} lbs`;
            const fatStr = unit === 'metric' ? `${fat.toFixed(1)} kg` : `${(fat * 2.20462).toFixed(1)} lbs`;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${f.name}</strong></td>
                <td><span style="color: #64748b;">${f.year}</span></td>
                <td style="font-weight: 800; color: #4f46e5; font-size: 14.5px;">${lbmStr}</td>
                <td style="color: #ea580c; font-weight: 700;">${fatStr}</td>
                <td><strong style="color: #0f172a;">${bf.toFixed(1)}%</strong></td>
            `;
            lbmFormulaBody.appendChild(tr);
        });
    }

    [lbmGender, lbmAge, lbmHeightCm, lbmWeightKg, lbmHeightFt, lbmHeightIn, lbmWeightLbs].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_9b355fbb');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_9b355fbb');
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
