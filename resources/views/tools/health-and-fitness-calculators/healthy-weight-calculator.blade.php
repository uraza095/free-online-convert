@extends('layouts.app', ['title' => 'Healthy Weight Calculator - WHO Healthy BMI & Weight Range Calculator', 'platforms' => $platforms])

@section('content')
<style>
    .hwCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hwCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hwCalcBadge {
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
    .hwCalcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hwCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hwCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .hwTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .hwTabBtn {
        background: none;
        border: none;
        padding: 8px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .hwTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .hwTabBtn.active {
        background: #10b981;
        color: #ffffff;
    }

    /* Form Grid */
    .hwGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .hwField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .hwField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .hwInput {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14.5px;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        box-sizing: border-box;
    }
    .hwInput:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Primary Result Banner */
    .hwResBanner {
        background: linear-gradient(135deg, #064e3b 0%, #022c22 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .hwResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #a7f3d0;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .hwResValue {
        font-size: 38px;
        font-weight: 900;
        color: #34d399;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .hwResNote {
        font-size: 14px;
        color: #e2e8f0;
    }

    /* Metrics Grid */
    .hwStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .hwStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .hwStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .hwStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Comparison Table */
    .hwTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
    }
    .hwTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .hwTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .hwTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="hwCalcWrap">
    <div class="hwCalcHeader">
        <div class="hwCalcBadge"><i class="fas fa-heart-pulse"></i> WHO Healthy Body Standards</div>
        <h1 class="hwCalcTitle">Healthy Weight Calculator</h1>
        <p class="hwCalcSub">Calculate your recommended healthy weight range according to World Health Organization (WHO) and CDC body mass guidelines.</p>
    </div>

    <div class="hwCalcCard">
        <!-- Units Tabs -->
        <div class="hwTabs">
            <button type="button" class="hwTabBtn active" id="tabHwMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="hwTabBtn" id="tabHwImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="hwGrid">
            <div class="hwField">
                <label for="hwSex"><i class="fas fa-venus-mars" style="color: #6366f1;"></i> Biological Sex:</label>
                <select id="hwSex" class="hwInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="hwField">
                <label for="hwAge"><i class="fas fa-cake-candles" style="color: #f59e0b;"></i> Age (Years):</label>
                <input type="number" id="hwAge" class="hwInput" value="28" min="10" max="110">
            </div>

            <!-- Metric -->
            <div class="hwField" id="boxHwMetricHeight">
                <label for="hwHeightCm"><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (cm):</label>
                <input type="number" id="hwHeightCm" class="hwInput" value="175" min="80" max="250" step="0.1">
            </div>

            <div class="hwField" id="boxHwMetricWeight">
                <label for="hwWeightKg"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (kg):</label>
                <input type="number" id="hwWeightKg" class="hwInput" value="75" min="20" max="300" step="0.1">
            </div>

            <!-- Imperial -->
            <div class="hwField" id="boxHwImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="hwHeightFt" class="hwInput" value="5" min="2" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="hwHeightIn" class="hwInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="hwField" id="boxHwImpWeight" style="display: none;">
                <label for="hwWeightLbs"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (lbs):</label>
                <input type="number" id="hwWeightLbs" class="hwInput" value="165" min="40" max="700" step="0.1">
            </div>
        </div>

        <!-- Banner Result -->
        <div class="hwResBanner">
            <div class="hwResTag">Recommended Healthy Weight Range (BMI 18.5 - 24.9)</div>
            <div class="hwResValue" id="hwResRange">56.7 kg – 76.3 kg</div>
            <div class="hwResNote" id="hwResStatus">Your current weight is within the normal, healthy range.</div>
        </div>

        <!-- Metric Cards -->
        <div class="hwStatsGrid">
            <div class="hwStatCard">
                <div class="hwStatTitle"><i class="fas fa-gauge-high"></i> Current BMI</div>
                <div class="hwStatVal" id="hwStatBmi">24.5 kg/m²</div>
            </div>
            <div class="hwStatCard">
                <div class="hwStatTitle"><i class="fas fa-star" style="color: #10b981;"></i> Ideal Target Weight</div>
                <div class="hwStatVal" id="hwStatIdeal" style="color: #10b981;">69.5 kg</div>
            </div>
            <div class="hwStatCard">
                <div class="hwStatTitle"><i class="fas fa-arrow-right-arrow-left" style="color: #6366f1;"></i> Difference to Ideal</div>
                <div class="hwStatVal" id="hwStatDiff" style="color: #6366f1;">+5.5 kg</div>
            </div>
            <div class="hwStatCard">
                <div class="hwStatTitle"><i class="fas fa-heart" style="color: #ef4444;"></i> Status</div>
                <div class="hwStatVal" id="hwStatCategory" style="color: #10b981;">Normal</div>
            </div>
        </div>

        <!-- Clinical Standards Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-clipboard-check" style="color: #10b981;"></i> Clinical Weight Formula Benchmarks</h3>
        <div class="hwTableWrap">
            <table class="hwTable">
                <thead>
                    <tr>
                        <th>Formula / Standard</th>
                        <th>Target Weight</th>
                        <th>BMI Equivalent</th>
                        <th>Methodology Focus</th>
                    </tr>
                </thead>
                <tbody id="hwFormulasBody">
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabHwMetric = document.getElementById('tabHwMetric');
    const tabHwImperial = document.getElementById('tabHwImperial');

    const boxHwMetricHeight = document.getElementById('boxHwMetricHeight');
    const boxHwMetricWeight = document.getElementById('boxHwMetricWeight');
    const boxHwImpHeight = document.getElementById('boxHwImpHeight');
    const boxHwImpWeight = document.getElementById('boxHwImpWeight');

    const hwSex = document.getElementById('hwSex');
    const hwAge = document.getElementById('hwAge');
    const hwHeightCm = document.getElementById('hwHeightCm');
    const hwWeightKg = document.getElementById('hwWeightKg');
    const hwHeightFt = document.getElementById('hwHeightFt');
    const hwHeightIn = document.getElementById('hwHeightIn');
    const hwWeightLbs = document.getElementById('hwWeightLbs');

    const hwResRange = document.getElementById('hwResRange');
    const hwResStatus = document.getElementById('hwResStatus');
    const hwStatBmi = document.getElementById('hwStatBmi');
    const hwStatIdeal = document.getElementById('hwStatIdeal');
    const hwStatDiff = document.getElementById('hwStatDiff');
    const hwStatCategory = document.getElementById('hwStatCategory');
    const hwFormulasBody = document.getElementById('hwFormulasBody');

    let unit = 'metric';

    tabHwMetric.onclick = () => {
        unit = 'metric';
        tabHwMetric.classList.add('active');
        tabHwImperial.classList.remove('active');
        boxHwMetricHeight.style.display = 'flex';
        boxHwMetricWeight.style.display = 'flex';
        boxHwImpHeight.style.display = 'none';
        boxHwImpWeight.style.display = 'none';
        calculate();
    };

    tabHwImperial.onclick = () => {
        unit = 'imperial';
        tabHwImperial.classList.add('active');
        tabHwMetric.classList.remove('active');
        boxHwMetricHeight.style.display = 'none';
        boxHwMetricWeight.style.display = 'none';
        boxHwImpHeight.style.display = 'flex';
        boxHwImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 175;
        let weightKg = 75;

        if (unit === 'metric') {
            heightCm = parseFloat(hwHeightCm.value) || 175;
            weightKg = parseFloat(hwWeightKg.value) || 75;
        } else {
            const ft = parseFloat(hwHeightFt.value) || 5;
            const inVal = parseFloat(hwHeightIn.value) || 9;
            heightCm = ((ft * 12) + inVal) * 2.54;
            weightKg = (parseFloat(hwWeightLbs.value) || 165) * 0.453592;
        }

        const sex = hwSex.value;
        const heightM = heightCm / 100;
        const heightInches = heightCm / 2.54;
        const inchesOver5Ft = Math.max(0, heightInches - 60);

        // BMI & WHO Healthy Range (18.5 - 24.9)
        const bmi = weightKg / (heightM * heightM);
        const minHealthyKg = 18.5 * (heightM * heightM);
        const maxHealthyKg = 24.9 * (heightM * heightM);

        // Devine Formula
        let devineKg = sex === 'male' ? 50 + (2.3 * inchesOver5Ft) : 45.5 + (2.3 * inchesOver5Ft);
        // Robinson Formula
        let robinsonKg = sex === 'male' ? 52 + (1.9 * inchesOver5Ft) : 49 + (1.7 * inchesOver5Ft);
        // Miller Formula
        let millerKg = sex === 'male' ? 56.2 + (1.41 * inchesOver5Ft) : 53.1 + (1.36 * inchesOver5Ft);
        // Hamwi Formula
        let hamwiKg = sex === 'male' ? 48 + (2.7 * inchesOver5Ft) : 45.5 + (2.2 * inchesOver5Ft);

        const avgIdealKg = (devineKg + robinsonKg + millerKg + hamwiKg) / 4;
        const diffKg = weightKg - avgIdealKg;

        const formatWt = (kg) => {
            return unit === 'metric' ? `${kg.toFixed(1)} kg` : `${(kg * 2.20462).toFixed(1)} lbs`;
        };

        hwResRange.textContent = `${formatWt(minHealthyKg)} – ${formatWt(maxHealthyKg)}`;
        
        let catText = 'Normal';
        let catColor = '#10b981';
        let statusMsg = 'Your current weight is within the WHO healthy, normal weight range.';

        if (bmi < 18.5) {
            catText = 'Underweight';
            catColor = '#0284c7';
            statusMsg = 'Your current weight is below the standard recommended healthy range.';
        } else if (bmi >= 25 && bmi < 30) {
            catText = 'Overweight';
            catColor = '#f59e0b';
            statusMsg = 'Your current weight is slightly above the standard healthy BMI range.';
        } else if (bmi >= 30) {
            catText = 'Obese';
            catColor = '#ef4444';
            statusMsg = 'Your current weight falls into the clinical obesity category.';
        }

        hwResStatus.textContent = statusMsg;
        hwStatBmi.textContent = `${bmi.toFixed(1)} kg/m²`;
        hwStatIdeal.textContent = formatWt(avgIdealKg);
        hwStatCategory.textContent = catText;
        hwStatCategory.style.color = catColor;

        const diffSign = diffKg >= 0 ? `+${formatWt(diffKg)}` : `-${formatWt(Math.abs(diffKg))}`;
        hwStatDiff.textContent = diffSign;

        const formulas = [
            { name: 'WHO Healthy Range (18.5 - 24.9)', wt: `${formatWt(minHealthyKg)} - ${formatWt(maxHealthyKg)}`, bmi: '18.5 – 24.9', focus: 'Epidemiological population health' },
            { name: 'Devine Formula (1974)', wt: formatWt(devineKg), bmi: (devineKg / (heightM * heightM)).toFixed(1), focus: 'Standard clinical medication dosing' },
            { name: 'Robinson Formula (1983)', wt: formatWt(robinsonKg), bmi: (robinsonKg / (heightM * heightM)).toFixed(1), focus: 'Refined empirical height-to-weight ratio' },
            { name: 'Miller Formula (1983)', wt: formatWt(millerKg), bmi: (millerKg / (heightM * heightM)).toFixed(1), focus: 'Modern weight distribution curve' },
            { name: 'Hamwi Formula (1964)', wt: formatWt(hamwiKg), bmi: (hamwiKg / (heightM * heightM)).toFixed(1), focus: 'Dietetics and clinical nutrition benchmarks' },
        ];

        hwFormulasBody.innerHTML = '';
        formulas.forEach(f => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${f.name}</strong></td>
                <td style="font-weight: 800; color: #10b981; font-size: 15px;">${f.wt}</td>
                <td><strong>${f.bmi}</strong></td>
                <td style="color: #64748b;">${f.focus}</td>
            `;
            hwFormulasBody.appendChild(tr);
        });
    }

    [hwSex, hwAge, hwHeightCm, hwWeightKg, hwHeightFt, hwHeightIn, hwWeightLbs].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection
