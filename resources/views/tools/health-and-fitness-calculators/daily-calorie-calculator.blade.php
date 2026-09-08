@extends('layouts.app', ['title' => 'Daily Calorie Calculator - Calculate Daily Calorie Intake Needs', 'platforms' => $platforms])

@section('content')
<style>
    .dCalWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .dCalHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .dCalBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #ef4444;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .dCalTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .dCalSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .dCalCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .dCalTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .dCalTabBtn {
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
    .dCalTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .dCalTabBtn.active {
        background: #ef4444;
        color: #ffffff;
    }

    /* Form Layout */
    .dCalGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .dCalField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .dCalField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .dCalInput {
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
    .dCalInput:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }

    /* Primary Result Banner */
    .dCalResBanner {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .dCalResBanner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(239, 68, 68, 0.2) 0%, transparent 70%);
        pointer-events: none;
    }
    .dCalResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #94a3b8;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .dCalResValue {
        font-size: 42px;
        font-weight: 900;
        color: #f87171;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .dCalResNote {
        font-size: 14px;
        color: #cbd5e1;
    }

    /* Sub Stats Grid */
    .dCalStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .dCalStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .dCalStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .dCalStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Targets Table */
    .dCalTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
    }
    .dCalTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .dCalTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .dCalTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="dCalWrap">
    <div class="dCalHeader">
        <div class="dCalBadge"><i class="fas fa-calculator"></i> Clinical Energy Needs Engine</div>
        <h1 class="dCalTitle">Daily Calorie Calculator</h1>
        <p class="dCalSub">Calculate your exact daily caloric requirements to maintain, lose, or gain weight based on scientific metabolic formulas.</p>
    </div>

    <div class="dCalCard">
        <!-- Units Tabs -->
        <div class="dCalTabs">
            <button type="button" class="dCalTabBtn active" id="tabDCalMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="dCalTabBtn" id="tabDCalImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="dCalGrid">
            <div class="dCalField">
                <label for="dSex"><i class="fas fa-venus-mars" style="color: #6366f1;"></i> Biological Sex:</label>
                <select id="dSex" class="dCalInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="dCalField">
                <label for="dAge"><i class="fas fa-cake-candles" style="color: #f59e0b;"></i> Age (Years):</label>
                <input type="number" id="dAge" class="dCalInput" value="28" min="10" max="110">
            </div>

            <!-- Metric -->
            <div class="dCalField" id="boxDMetricHeight">
                <label for="dHeightCm"><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (cm):</label>
                <input type="number" id="dHeightCm" class="dCalInput" value="175" min="50" max="250" step="0.1">
            </div>

            <div class="dCalField" id="boxDMetricWeight">
                <label for="dWeightKg"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Weight (kg):</label>
                <input type="number" id="dWeightKg" class="dCalInput" value="70" min="20" max="300" step="0.1">
            </div>

            <!-- Imperial -->
            <div class="dCalField" id="boxDImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="dHeightFt" class="dCalInput" value="5" min="1" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="dHeightIn" class="dCalInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="dCalField" id="boxDImpWeight" style="display: none;">
                <label for="dWeightLbs"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Weight (lbs):</label>
                <input type="number" id="dWeightLbs" class="dCalInput" value="154" min="40" max="700" step="0.1">
            </div>

            <div class="dCalField" style="grid-column: 1 / -1;">
                <label for="dActivity"><i class="fas fa-person-running" style="color: #ef4444;"></i> Physical Activity Level:</label>
                <select id="dActivity" class="dCalInput">
                    <option value="1.2">Sedentary (Little or no exercise, desk work)</option>
                    <option value="1.375" selected>Lightly Active (Light exercise / workouts 1-3 days/week)</option>
                    <option value="1.55">Moderately Active (Moderate exercise 3-5 days/week)</option>
                    <option value="1.725">Very Active (Hard training / sports 6-7 days/week)</option>
                    <option value="1.9">Extra Active (Intense training daily or physical manual labor)</option>
                </select>
            </div>
        </div>

        <!-- Primary Output -->
        <div class="dCalResBanner">
            <div class="dCalResTag">Estimated Daily Maintenance Calories</div>
            <div class="dCalResValue" id="dResMain">2,350 kcal / day</div>
            <div class="dCalResNote" id="dResSummary">Basal Metabolic Rate: 1,650 kcal • Activity Expenditure: 700 kcal</div>
        </div>

        <!-- Sub Stats Cards -->
        <div class="dCalStatsGrid">
            <div class="dCalStatCard">
                <div class="dCalStatTitle"><i class="fas fa-bed"></i> Basal Metabolic Rate</div>
                <div class="dCalStatVal" id="dStatBmr">1,650 kcal</div>
            </div>
            <div class="dCalStatCard">
                <div class="dCalStatTitle"><i class="fas fa-arrow-trend-down" style="color: #10b981;"></i> Fat Loss (Deficit)</div>
                <div class="dCalStatVal" id="dStatLoss" style="color: #10b981;">1,850 kcal</div>
            </div>
            <div class="dCalStatCard">
                <div class="dCalStatTitle"><i class="fas fa-arrow-trend-up" style="color: #f59e0b;"></i> Muscle Gain (Surplus)</div>
                <div class="dCalStatVal" id="dStatGain" style="color: #f59e0b;">2,850 kcal</div>
            </div>
            <div class="dCalStatCard">
                <div class="dCalStatTitle"><i class="fas fa-glass-water" style="color: #0ea5e9;"></i> Daily Water</div>
                <div class="dCalStatVal" id="dStatWater">2.5 L</div>
            </div>
        </div>

        <!-- Goal Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-bullseye" style="color: #ef4444;"></i> Recommended Daily Intake by Fitness Goal</h3>
        <div class="dCalTableWrap">
            <table class="dCalTable">
                <thead>
                    <tr>
                        <th>Goal</th>
                        <th>Daily Calories</th>
                        <th>Weekly Pace</th>
                        <th>Protein (30%)</th>
                        <th>Carbs (40%)</th>
                        <th>Fats (30%)</th>
                    </tr>
                </thead>
                <tbody id="dGoalsBody">
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabDCalMetric = document.getElementById('tabDCalMetric');
    const tabDCalImperial = document.getElementById('tabDCalImperial');

    const boxDMetricHeight = document.getElementById('boxDMetricHeight');
    const boxDMetricWeight = document.getElementById('boxDMetricWeight');
    const boxDImpHeight = document.getElementById('boxDImpHeight');
    const boxDImpWeight = document.getElementById('boxDImpWeight');

    const dSex = document.getElementById('dSex');
    const dAge = document.getElementById('dAge');
    const dHeightCm = document.getElementById('dHeightCm');
    const dWeightKg = document.getElementById('dWeightKg');
    const dHeightFt = document.getElementById('dHeightFt');
    const dHeightIn = document.getElementById('dHeightIn');
    const dWeightLbs = document.getElementById('dWeightLbs');
    const dActivity = document.getElementById('dActivity');

    const dResMain = document.getElementById('dResMain');
    const dResSummary = document.getElementById('dResSummary');
    const dStatBmr = document.getElementById('dStatBmr');
    const dStatLoss = document.getElementById('dStatLoss');
    const dStatGain = document.getElementById('dStatGain');
    const dStatWater = document.getElementById('dStatWater');
    const dGoalsBody = document.getElementById('dGoalsBody');

    let unit = 'metric';

    tabDCalMetric.onclick = () => {
        unit = 'metric';
        tabDCalMetric.classList.add('active');
        tabDCalImperial.classList.remove('active');
        boxDMetricHeight.style.display = 'flex';
        boxDMetricWeight.style.display = 'flex';
        boxDImpHeight.style.display = 'none';
        boxDImpWeight.style.display = 'none';
        calculate();
    };

    tabDCalImperial.onclick = () => {
        unit = 'imperial';
        tabDCalImperial.classList.add('active');
        tabDCalMetric.classList.remove('active');
        boxDMetricHeight.style.display = 'none';
        boxDMetricWeight.style.display = 'none';
        boxDImpHeight.style.display = 'flex';
        boxDImpWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 175;
        let weightKg = 70;

        if (unit === 'metric') {
            heightCm = parseFloat(dHeightCm.value) || 175;
            weightKg = parseFloat(dWeightKg.value) || 70;
        } else {
            const ft = parseFloat(dHeightFt.value) || 5;
            const inch = parseFloat(dHeightIn.value) || 9;
            heightCm = ((ft * 12) + inch) * 2.54;
            weightKg = (parseFloat(dWeightLbs.value) || 154) * 0.453592;
        }

        const age = parseFloat(dAge.value) || 28;
        const sex = dSex.value;
        const activity = parseFloat(dActivity.value) || 1.375;

        // Mifflin-St Jeor Equation
        let bmr = (10 * weightKg) + (6.25 * heightCm) - (5 * age);
        if (sex === 'male') {
            bmr += 5;
        } else {
            bmr -= 161;
        }

        const tdee = bmr * activity;
        const waterLiters = (weightKg * 0.035).toFixed(1);

        dResMain.textContent = `${Math.round(tdee).toLocaleString()} kcal / day`;
        dResSummary.textContent = `Basal Metabolic Rate: ${Math.round(bmr).toLocaleString()} kcal • Activity Burn: ${Math.round(tdee - bmr).toLocaleString()} kcal`;

        dStatBmr.textContent = `${Math.round(bmr).toLocaleString()} kcal`;
        dStatLoss.textContent = `${Math.round(Math.max(1200, tdee - 500)).toLocaleString()} kcal`;
        dStatGain.textContent = `${Math.round(tdee + 500).toLocaleString()} kcal`;
        dStatWater.textContent = unit === 'metric' ? `${waterLiters} L` : `${(waterLiters * 33.814).toFixed(0)} fl oz`;

        const plans = [
            { name: 'Weight Maintenance', cal: tdee, pace: 'Maintain current body weight', color: '#6366f1' },
            { name: 'Mild Fat Loss (-0.5 lb/wk)', cal: tdee - 250, pace: '-0.25 kg / week deficit', color: '#10b981' },
            { name: 'Standard Fat Loss (-1.0 lb/wk)', cal: tdee - 500, pace: '-0.45 kg / week deficit', color: '#10b981' },
            { name: 'Intense Fat Loss (-1.5 lb/wk)', cal: tdee - 750, pace: '-0.70 kg / week deficit', color: '#0ea5e9' },
            { name: 'Lean Muscle Gain (+0.5 lb/wk)', cal: tdee + 300, pace: '+0.25 kg / week surplus', color: '#f59e0b' },
            { name: 'Bulking Surplus (+1.0 lb/wk)', cal: tdee + 500, pace: '+0.45 kg / week surplus', color: '#ef4444' },
        ];

        dGoalsBody.innerHTML = '';
        plans.forEach(p => {
            const cal = Math.max(1000, Math.round(p.cal));
            const proteinG = Math.round((cal * 0.30) / 4);
            const carbG = Math.round((cal * 0.40) / 4);
            const fatG = Math.round((cal * 0.30) / 9);

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${p.name}</strong></td>
                <td style="font-weight: 800; color: ${p.color}; font-size: 15px;">${cal.toLocaleString()} kcal</td>
                <td style="color: #64748b;">${p.pace}</td>
                <td><strong>${proteinG}g</strong> (30%)</td>
                <td><strong>${carbG}g</strong> (40%)</td>
                <td><strong>${fatG}g</strong> (30%)</td>
            `;
            dGoalsBody.appendChild(tr);
        });
    }

    [dSex, dAge, dHeightCm, dWeightKg, dHeightFt, dHeightIn, dWeightLbs, dActivity].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection
