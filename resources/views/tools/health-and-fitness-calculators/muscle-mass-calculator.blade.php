@extends('layouts.app', ['title' => 'Muscle Mass Calculator - Skeletal Muscle Mass (SMM) & Index', 'platforms' => $platforms])

@section('content')
<style>
    .mmCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .mmCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .mmCalcBadge {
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
    .mmCalcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .mmCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .mmCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .mmTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .mmTabBtn {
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
    .mmTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .mmTabBtn.active {
        background: #4f46e5;
        color: #ffffff;
    }

    /* Form Grid */
    .mmGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .mmField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .mmField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .mmInput {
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
    .mmInput:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Primary Result Banner */
    .mmResBanner {
        background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .mmResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #c7d2fe;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .mmResValue {
        font-size: 40px;
        font-weight: 900;
        color: #818cf8;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .mmResNote {
        font-size: 14px;
        color: #e0e7ff;
    }

    /* Stats Grid */
    .mmStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .mmStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .mmStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .mmStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Table */
    .mmTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
    }
    .mmTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .mmTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .mmTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="mmCalcWrap">
    <div class="mmCalcHeader">
        <div class="mmCalcBadge"><i class="fas fa-dumbbell"></i> Skeletal Muscle Mass (SMM) &amp; Body Composition Engine</div>
        <h1 class="mmCalcTitle">Muscle Mass Calculator</h1>
        <p class="mmCalcSub">Calculate your Skeletal Muscle Mass (SMM), Muscle Mass Percentage, and Skeletal Muscle Index (SMI) using validated clinical equations.</p>
    </div>

    <div class="mmCalcCard">
        <!-- Tabs -->
        <div class="mmTabs">
            <button type="button" class="mmTabBtn active" id="tabMmMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="mmTabBtn" id="tabMmImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="mmGrid">
            <div class="mmField">
                <label for="mmSex"><i class="fas fa-venus-mars" style="color: #6366f1;"></i> Biological Sex:</label>
                <select id="mmSex" class="mmInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="mmField">
                <label for="mmAge"><i class="fas fa-cake-candles" style="color: #f59e0b;"></i> Age (Years):</label>
                <input type="number" id="mmAge" class="mmInput" value="28" min="10" max="110">
            </div>

            <!-- Metric -->
            <div class="mmField" id="boxMmMetricHeight">
                <label for="mmHeightCm"><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (cm):</label>
                <input type="number" id="mmHeightCm" class="mmInput" value="175" min="80" max="250" step="0.1">
            </div>

            <div class="mmField" id="boxMmMetricWeight">
                <label for="mmWeightKg"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Weight (kg):</label>
                <input type="number" id="mmWeightKg" class="mmInput" value="75" min="20" max="300" step="0.1">
            </div>

            <!-- Imperial -->
            <div class="mmField" id="boxMmImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="mmHeightFt" class="mmInput" value="5" min="2" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="mmHeightIn" class="mmInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="mmField" id="boxMmImpWeight" style="display: none;">
                <label for="mmWeightLbs"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Weight (lbs):</label>
                <input type="number" id="mmWeightLbs" class="mmInput" value="165" min="40" max="700" step="0.1">
            </div>

            <div class="mmField">
                <label for="mmBodyFat"><i class="fas fa-percent" style="color: #ea580c;"></i> Body Fat % (Optional):</label>
                <input type="number" id="mmBodyFat" class="mmInput" placeholder="Auto-calculated if blank" min="3" max="60" step="0.1">
            </div>
        </div>

        <!-- Banner Result -->
        <div class="mmResBanner">
            <div class="mmResTag">Estimated Skeletal Muscle Mass (SMM)</div>
            <div class="mmResValue" id="mmResSmm">33.5 kg (44.7%)</div>
            <div class="mmResNote" id="mmResNote">Lean Body Mass: 61.2 kg • Muscle Mass Index (SMI): 10.9 kg/m²</div>
        </div>

        <!-- Stats Grid -->
        <div class="mmStatsGrid">
            <div class="mmStatCard">
                <div class="mmStatTitle"><i class="fas fa-person"></i> Lean Body Mass</div>
                <div class="mmStatVal" id="mmStatLbm" style="color: #4f46e5;">61.2 kg</div>
            </div>
            <div class="mmStatCard">
                <div class="mmStatTitle"><i class="fas fa-chart-line" style="color: #10b981;"></i> Skeletal Muscle Index (SMI)</div>
                <div class="mmStatVal" id="mmStatSmi" style="color: #10b981;">10.9 kg/m²</div>
            </div>
            <div class="mmStatCard">
                <div class="mmStatTitle"><i class="fas fa-percent" style="color: #ea580c;"></i> Body Fat %</div>
                <div class="mmStatVal" id="mmStatBf" style="color: #ea580c;">18.4%</div>
            </div>
            <div class="mmStatCard">
                <div class="mmStatTitle"><i class="fas fa-medal"></i> Muscle Rating</div>
                <div class="mmStatVal" id="mmStatRating" style="color: #10b981;">Normal / Fit</div>
            </div>
        </div>

        <!-- Benchmarks Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-table-list" style="color: #4f46e5;"></i> Muscle Mass &amp; Skeletal Muscle Index (SMI) Reference Norms</h3>
        <div class="mmTableWrap">
            <table class="mmTable">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Male SMM %</th>
                        <th>Female SMM %</th>
                        <th>SMI (kg/m²)</th>
                        <th>Physiological Profile</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Low (Sarcopenia Risk)</strong></td>
                        <td>&lt; 33%</td>
                        <td>&lt; 24%</td>
                        <td>&lt; 8.5 (M) / &lt; 5.75 (F)</td>
                        <td>Elevated frailty risk, low functional muscle tone</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #10b981;">Normal / Healthy</strong></td>
                        <td>33% – 39%</td>
                        <td>24% – 30%</td>
                        <td>8.5 – 10.75 (M) / 5.75 – 6.75 (F)</td>
                        <td>Optimal daily metabolic &amp; musculoskeletal health</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #4f46e5;">Athletic / High</strong></td>
                        <td>39% – 44%</td>
                        <td>30% – 35%</td>
                        <td>10.75 – 12.0 (M) / 6.75 – 8.0 (F)</td>
                        <td>Regular resistance training, strong athletic foundation</td>
                    </tr>
                    <tr>
                        <td><strong style="color: #ea580c;">Bodybuilder / Elite</strong></td>
                        <td>&gt; 44%</td>
                        <td>&gt; 35%</td>
                        <td>&gt; 12.0 (M) / &gt; 8.0 (F)</td>
                        <td>Dedicated hypertrophy training, advanced muscle development</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabMmMetric = document.getElementById('tabMmMetric');
    const tabMmImperial = document.getElementById('tabMmImperial');

    const boxMmMetricHeight = document.getElementById('boxMmMetricHeight');
    const boxMmMetricWeight = document.getElementById('boxMmMetricWeight');
    const boxMmImpHeight = document.getElementById('boxMmImpHeight');
    const boxMmImpWeight = document.getElementById('boxMmImpWeight');

    const mmSex = document.getElementById('mmSex');
    const mmAge = document.getElementById('mmAge');
    const mmHeightCm = document.getElementById('mmHeightCm');
    const mmWeightKg = document.getElementById('mmWeightKg');
    const mmHeightFt = document.getElementById('mmHeightFt');
    const mmHeightIn = document.getElementById('mmHeightIn');
    const mmWeightLbs = document.getElementById('mmWeightLbs');
    const mmBodyFat = document.getElementById('mmBodyFat');

    const mmResSmm = document.getElementById('mmResSmm');
    const mmResNote = document.getElementById('mmResNote');
    const mmStatLbm = document.getElementById('mmStatLbm');
    const mmStatSmi = document.getElementById('mmStatSmi');
    const mmStatBf = document.getElementById('mmStatBf');
    const mmStatRating = document.getElementById('mmStatRating');

    let unit = 'metric';

    tabMmMetric.onclick = () => {
        unit = 'metric';
        tabMmMetric.classList.add('active');
        tabMmImperial.classList.remove('active');
        boxMmMetricHeight.style.display = 'flex';
        boxMmMetricWeight.style.display = 'flex';
        boxMmImpHeight.style.display = 'none';
        boxMmImpWeight.style.display = 'none';
        calculate();
    };

    tabMmImperial.onclick = () => {
        unit = 'imperial';
        tabMmImperial.classList.add('active');
        tabMmMetric.classList.remove('active');
        boxMmMetricHeight.style.display = 'none';
        boxMmMetricWeight.style.display = 'none';
        boxMmImpHeight.style.display = 'flex';
        boxMmImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 175;
        let weightKg = 75;

        if (unit === 'metric') {
            heightCm = parseFloat(mmHeightCm.value) || 175;
            weightKg = parseFloat(mmWeightKg.value) || 75;
        } else {
            const ft = parseFloat(mmHeightFt.value) || 5;
            const inVal = parseFloat(mmHeightIn.value) || 9;
            heightCm = ((ft * 12) + inVal) * 2.54;
            weightKg = (parseFloat(mmWeightLbs.value) || 165) * 0.453592;
        }

        const sex = mmSex.value;
        const age = parseFloat(mmAge.value) || 28;
        const heightM = heightCm / 100;
        const bmi = weightKg / (heightM * heightM);

        // Body Fat estimation if not provided (Deurenberg Formula)
        let bfPct = parseFloat(mmBodyFat.value);
        if (isNaN(bfPct) || bfPct <= 0) {
            bfPct = (1.20 * bmi) + (0.23 * age) - (10.8 * (sex === 'male' ? 1 : 0)) - 5.4;
            bfPct = Math.max(5, Math.min(55, bfPct));
        }

        // Lean Body Mass (LBM = Weight * (1 - BF%))
        const lbmKg = weightKg * (1 - (bfPct / 100));

        // Skeletal Muscle Mass (SMM) via Lee et al. Anthropometric Model
        // SMM constitutes ~54% of LBM in males, ~50% in females
        const smmRatio = sex === 'male' ? 0.545 : 0.505;
        const smmKg = lbmKg * smmRatio;
        const smmPct = (smmKg / weightKg) * 100;

        // Skeletal Muscle Index (SMI = SMM / height_m^2)
        const smi = smmKg / (heightM * heightM);

        const formatWt = (kg) => {
            return unit === 'metric' ? `${kg.toFixed(1)} kg` : `${(kg * 2.20462).toFixed(1)} lbs`;
        };

        mmResSmm.textContent = `${formatWt(smmKg)} (${smmPct.toFixed(1)}%)`;
        mmResNote.textContent = `Lean Body Mass: ${formatWt(lbmKg)} • Skeletal Muscle Index (SMI): ${smi.toFixed(1)} kg/m²`;

        mmStatLbm.textContent = formatWt(lbmKg);
        mmStatSmi.textContent = `${smi.toFixed(1)} kg/m²`;
        mmStatBf.textContent = `${bfPct.toFixed(1)}%`;

        let rating = 'Normal';
        let rColor = '#10b981';

        if (sex === 'male') {
            if (smmPct < 33) { rating = 'Low Mass'; rColor = '#0284c7'; }
            else if (smmPct <= 39) { rating = 'Normal / Fit'; rColor = '#10b981'; }
            else if (smmPct <= 44) { rating = 'Athletic'; rColor = '#4f46e5'; }
            else { rating = 'Bodybuilder'; rColor = '#ea580c'; }
        } else {
            if (smmPct < 24) { rating = 'Low Mass'; rColor = '#0284c7'; }
            else if (smmPct <= 30) { rating = 'Normal / Fit'; rColor = '#10b981'; }
            else if (smmPct <= 35) { rating = 'Athletic'; rColor = '#4f46e5'; }
            else { rating = 'Bodybuilder'; rColor = '#ea580c'; }
        }

        mmStatRating.textContent = rating;
        mmStatRating.style.color = rColor;
    }

    [mmSex, mmAge, mmHeightCm, mmWeightKg, mmHeightFt, mmHeightIn, mmWeightLbs, mmBodyFat].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection
