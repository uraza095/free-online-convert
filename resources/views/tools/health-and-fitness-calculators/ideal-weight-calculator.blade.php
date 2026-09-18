@extends('layouts.app', ['title' => 'Ideal Weight Calculator - Devine, Robinson, Miller & Hamwi Formulas', 'platforms' => $platforms])

@section('content')
<style>
    .ibwCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ibwCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ibwCalcBadge {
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
    .ibwCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ibwCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ibwCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .ibwTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .ibwTabBtn {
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
    .ibwTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grids */
    .ibwFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .ibwField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ibwField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .ibwInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .ibwInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Hero Banner */
    .ibwHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resIbwBig {
        font-size: 42px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .ibwStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .ibwStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .ibwStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .ibwStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .ibwTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .ibwTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .ibwTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .ibwTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .ibwGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ibwGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ibwCalcWrap">
    <div class="ibwCalcHeader">
        <div class="ibwCalcBadge"><i class="fas fa-scale-balanced"></i> Clinical Ideal Body Weight (IBW) Solver</div>
        <h1 class="ibwCalcTitle">Ideal Weight Calculator</h1>
        <p class="ibwCalcSub">Discover your ideal body weight target using the Devine, Robinson, Miller, and Hamwi clinical medical equations.</p>
    </div>

    <div class="ibwCalcCard">
        <!-- Tabs -->
        <div class="ibwTabs">
            <button type="button" class="ibwTabBtn active" id="tabIbwMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="ibwTabBtn" id="tabIbwImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="ibwFormGrid">
            <div class="ibwField">
                <label for="ibwGender"><i class="fas fa-venus-mars" style="color: #4f46e5;"></i> Biological Sex:</label>
                <select id="ibwGender" class="ibwInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="ibwField">
                <label for="ibwAge"><i class="fas fa-cake-candles" style="color: #ea580c;"></i> Age (Years):</label>
                <input type="number" id="ibwAge" class="ibwInput" value="28" min="10" max="120">
            </div>

            <!-- Metric Inputs -->
            <div class="ibwField" id="boxIbwMetricHeight">
                <label for="ibwHeightCm"><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (cm):</label>
                <input type="number" id="ibwHeightCm" class="ibwInput" value="175" min="100" max="250" step="0.1">
            </div>

            <div class="ibwField" id="boxIbwMetricWeight">
                <label for="ibwWeightKg"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Current Weight (kg):</label>
                <input type="number" id="ibwWeightKg" class="ibwInput" value="78" min="20" max="300" step="0.1">
            </div>

            <!-- Imperial Inputs -->
            <div class="ibwField" id="boxIbwImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #059669;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="ibwHeightFt" class="ibwInput" value="5" min="3" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="ibwHeightIn" class="ibwInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="ibwField" id="boxIbwImpWeight" style="display: none;">
                <label for="ibwWeightLbs"><i class="fas fa-weight-hanging" style="color: #2563eb;"></i> Current Weight (lbs):</label>
                <input type="number" id="ibwWeightLbs" class="ibwInput" value="172" min="40" max="660" step="0.1">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_56996aad" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Ideal Weight
            </button>
            <button type="button" id="btnResetTool_56996aad" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="ibwHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Recommended Ideal Body Weight (Devine Formula)</div>
            <div class="resIbwBig" id="resIbwBig">70.5 kg (155.4 lbs)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Current Weight Difference: -7.5 kg (-16.5 lbs) to reach Devine Ideal Target</div>
        </div>

        <!-- Metrics Grid -->
        <div class="ibwStatsGrid">
            <div class="ibwStatBox">
                <div class="ibwStatLbl">WHO Healthy Range (18.5-24.9)</div>
                <div class="ibwStatVal" id="stWhoRange" style="color: #059669;">56.7 – 76.3 kg</div>
            </div>
            <div class="ibwStatBox">
                <div class="ibwStatLbl">Robinson Formula (1983)</div>
                <div class="ibwStatVal" id="stRobinson" style="color: #4f46e5;">69.8 kg</div>
            </div>
            <div class="ibwStatBox">
                <div class="ibwStatLbl">Miller Formula (1983)</div>
                <div class="ibwStatVal" id="stMiller" style="color: #2563eb;">67.4 kg</div>
            </div>
            <div class="ibwStatBox">
                <div class="ibwStatLbl">Hamwi Formula (1964)</div>
                <div class="ibwStatVal" id="stHamwi" style="color: #ea580c;">72.7 kg</div>
            </div>
        </div>

        <!-- Formula Comparison Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #059669;"></i> Scientific Ideal Body Weight Formulas Comparison:</div>
        <div class="ibwTableWrap">
            <table class="ibwTable">
                <thead>
                    <tr>
                        <th>Medical Equation</th>
                        <th>Year</th>
                        <th>Target Ideal Weight</th>
                        <th>Difference from Current</th>
                    </tr>
                </thead>
                <tbody id="ibwFormulaBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="ibwGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> How Ideal Body Weight Formulas Work</h4>
            <ul class="ibwGuideList">
                <li><strong>Devine Formula (1974):</strong> Originally created to calculate medical clearance and pharmacology drug dosages; now the most globally referenced IBW formula in clinical healthcare.</li>
                <li><strong>Robinson vs. Miller vs. Hamwi:</strong> Revised equations adjust baseline weight starting at 5 feet tall with incremental weight additions for each additional inch of height.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabIbwMetric = document.getElementById('tabIbwMetric');
    const tabIbwImperial = document.getElementById('tabIbwImperial');

    const boxIbwMetricHeight = document.getElementById('boxIbwMetricHeight');
    const boxIbwMetricWeight = document.getElementById('boxIbwMetricWeight');
    const boxIbwImpHeight = document.getElementById('boxIbwImpHeight');
    const boxIbwImpWeight = document.getElementById('boxIbwImpWeight');

    const ibwGender = document.getElementById('ibwGender');
    const ibwAge = document.getElementById('ibwAge');
    const ibwHeightCm = document.getElementById('ibwHeightCm');
    const ibwWeightKg = document.getElementById('ibwWeightKg');
    const ibwHeightFt = document.getElementById('ibwHeightFt');
    const ibwHeightIn = document.getElementById('ibwHeightIn');
    const ibwWeightLbs = document.getElementById('ibwWeightLbs');

    const resIbwBig = document.getElementById('resIbwBig');
    const resSummary = document.getElementById('resSummary');

    const stWhoRange = document.getElementById('stWhoRange');
    const stRobinson = document.getElementById('stRobinson');
    const stMiller = document.getElementById('stMiller');
    const stHamwi = document.getElementById('stHamwi');
    const ibwFormulaBody = document.getElementById('ibwFormulaBody');

    let unit = 'metric';

    tabIbwMetric.onclick = () => {
        unit = 'metric';
        tabIbwMetric.classList.add('active');
        tabIbwImperial.classList.remove('active');
        boxIbwMetricHeight.style.display = 'flex';
        boxIbwMetricWeight.style.display = 'flex';
        boxIbwImpHeight.style.display = 'none';
        boxIbwImpWeight.style.display = 'none';
        calculate();
    };

    tabIbwImperial.onclick = () => {
        unit = 'imperial';
        tabIbwImperial.classList.add('active');
        tabIbwMetric.classList.remove('active');
        boxIbwMetricHeight.style.display = 'none';
        boxIbwMetricWeight.style.display = 'none';
        boxIbwImpHeight.style.display = 'flex';
        boxIbwImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let totalInches = 0;
        let weightKg = 0;

        if (unit === 'metric') {
            const cm = parseFloat(ibwHeightCm.value) || 175;
            totalInches = cm / 2.54;
            weightKg = parseFloat(ibwWeightKg.value) || 78;
        } else {
            const ft = parseFloat(ibwHeightFt.value) || 5;
            const inch = parseFloat(ibwHeightIn.value) || 9;
            totalInches = (ft * 12) + inch;
            weightKg = (parseFloat(ibwWeightLbs.value) || 172) * 0.453592;
        }

        const isMale = ibwGender.value === 'male';
        const heightMeters = totalInches * 0.0254;
        const inchesOver5Ft = Math.max(0, totalInches - 60);

        // 1. Devine Formula (kg)
        const devineKg = isMale ? 50 + (2.3 * inchesOver5Ft) : 45.5 + (2.3 * inchesOver5Ft);
        // 2. Robinson Formula (kg)
        const robinsonKg = isMale ? 52 + (1.9 * inchesOver5Ft) : 49 + (1.7 * inchesOver5Ft);
        // 3. Miller Formula (kg)
        const millerKg = isMale ? 56.2 + (1.41 * inchesOver5Ft) : 53.1 + (1.36 * inchesOver5Ft);
        // 4. Hamwi Formula (kg)
        const hamwiKg = isMale ? 48 + (2.7 * inchesOver5Ft) : 45.5 + (2.2 * inchesOver5Ft);

        // WHO Healthy Range (BMI 18.5 - 24.9)
        const minWhoKg = 18.5 * (heightMeters * heightMeters);
        const maxWhoKg = 24.9 * (heightMeters * heightMeters);

        const devineLbs = devineKg * 2.20462;
        const currentDiffKg = devineKg - weightKg;
        const currentDiffLbs = currentDiffKg * 2.20462;

        if (unit === 'metric') {
            resIbwBig.textContent = `${devineKg.toFixed(1)} kg (${devineLbs.toFixed(1)} lbs)`;
            stWhoRange.textContent = `${minWhoKg.toFixed(1)} – ${maxWhoKg.toFixed(1)} kg`;
            stRobinson.textContent = `${robinsonKg.toFixed(1)} kg`;
            stMiller.textContent = `${millerKg.toFixed(1)} kg`;
            stHamwi.textContent = `${hamwiKg.toFixed(1)} kg`;
            resSummary.textContent = `Current Weight Difference: ${currentDiffKg > 0 ? '+' : ''}${currentDiffKg.toFixed(1)} kg (${currentDiffLbs > 0 ? '+' : ''}${currentDiffLbs.toFixed(1)} lbs) to Devine Ideal`;
        } else {
            resIbwBig.textContent = `${devineLbs.toFixed(1)} lbs (${devineKg.toFixed(1)} kg)`;
            stWhoRange.textContent = `${(minWhoKg * 2.20462).toFixed(1)} – ${(maxWhoKg * 2.20462).toFixed(1)} lbs`;
            stRobinson.textContent = `${(robinsonKg * 2.20462).toFixed(1)} lbs`;
            stMiller.textContent = `${(millerKg * 2.20462).toFixed(1)} lbs`;
            stHamwi.textContent = `${(hamwiKg * 2.20462).toFixed(1)} lbs`;
            resSummary.textContent = `Current Weight Difference: ${currentDiffLbs > 0 ? '+' : ''}${currentDiffLbs.toFixed(1)} lbs (${currentDiffKg > 0 ? '+' : ''}${currentDiffKg.toFixed(1)} kg) to Devine Ideal`;
        }

        const formulas = [
            { name: 'Devine Formula (Clinical Standard)', year: '1974', kg: devineKg },
            { name: 'Robinson Formula', year: '1983', kg: robinsonKg },
            { name: 'Miller Formula', year: '1983', kg: millerKg },
            { name: 'Hamwi Formula', year: '1964', kg: hamwiKg }
        ];

        ibwFormulaBody.innerHTML = '';
        formulas.forEach(f => {
            const diffKg = f.kg - weightKg;
            const diffLbs = diffKg * 2.20462;
            const tr = document.createElement('tr');
            
            const targetStr = unit === 'metric' ? `${f.kg.toFixed(1)} kg` : `${(f.kg * 2.20462).toFixed(1)} lbs`;
            const diffStr = unit === 'metric' 
                ? `${diffKg > 0 ? '+' : ''}${diffKg.toFixed(1)} kg (${diffKg > 0 ? 'Gain' : 'Loss'})`
                : `${diffLbs > 0 ? '+' : ''}${diffLbs.toFixed(1)} lbs (${diffLbs > 0 ? 'Gain' : 'Loss'})`;
            
            tr.innerHTML = `
                <td><strong>${f.name}</strong></td>
                <td><span style="color: #64748b;">${f.year}</span></td>
                <td style="font-weight: 800; color: #059669; font-size: 14.5px;">${targetStr}</td>
                <td style="font-weight: 700; color: ${diffKg === 0 ? '#059669' : (diffKg > 0 ? '#ea580c' : '#2563eb')};">${diffStr}</td>
            `;
            ibwFormulaBody.appendChild(tr);
        });
    }

    [ibwGender, ibwAge, ibwHeightCm, ibwWeightKg, ibwHeightFt, ibwHeightIn, ibwWeightLbs].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_56996aad');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_56996aad');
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
