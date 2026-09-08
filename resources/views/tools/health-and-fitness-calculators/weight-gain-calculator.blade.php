@extends('layouts.app', ['title' => 'Weight Gain Calculator - Muscle Bulking & Calorie Surplus Planner', 'platforms' => $platforms])

@section('content')
<style>
    .wgCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .wgCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .wgCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(194, 65, 12, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .wgCalcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .wgCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .wgCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .wgTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .wgTabBtn {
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
    .wgTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .wgTabBtn.active {
        background: #ea580c;
        color: #ffffff;
    }

    /* Form Grid */
    .wgGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .wgField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .wgField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .wgInput {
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
    .wgInput:focus {
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    /* Banner Output */
    .wgResBanner {
        background: linear-gradient(135deg, #431407 0%, #1c0a00 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .wgResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #fed7aa;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .wgResValue {
        font-size: 40px;
        font-weight: 900;
        color: #fb923c;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .wgResNote {
        font-size: 14px;
        color: #ffedd5;
    }

    /* Stats Grid */
    .wgStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .wgStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .wgStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .wgStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Table */
    .wgTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
    }
    .wgTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .wgTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .wgTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="wgCalcWrap">
    <div class="wgCalcHeader">
        <div class="wgCalcBadge"><i class="fas fa-dumbbell"></i> Muscle Hypertrophy &amp; Mass Surplus Engine</div>
        <h1 class="wgCalcTitle">Weight Gain Calculator</h1>
        <p class="wgCalcSub">Calculate your daily calorie surplus, optimal macronutrient ratio, and muscle building timeline to gain weight cleanly.</p>
    </div>

    <div class="wgCalcCard">
        <!-- Tabs -->
        <div class="wgTabs">
            <button type="button" class="wgTabBtn active" id="tabWgMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="wgTabBtn" id="tabWgImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="wgGrid">
            <div class="wgField">
                <label for="wgSex"><i class="fas fa-venus-mars" style="color: #6366f1;"></i> Biological Sex:</label>
                <select id="wgSex" class="wgInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="wgField">
                <label for="wgAge"><i class="fas fa-cake-candles" style="color: #f59e0b;"></i> Age (Years):</label>
                <input type="number" id="wgAge" class="wgInput" value="25" min="10" max="110">
            </div>

            <!-- Metric -->
            <div class="wgField" id="boxWgMetricHeight">
                <label for="wgHeightCm"><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (cm):</label>
                <input type="number" id="wgHeightCm" class="wgInput" value="178" min="80" max="250" step="0.1">
            </div>

            <div class="wgField" id="boxWgMetricCurrentWeight">
                <label for="wgWeightKg"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (kg):</label>
                <input type="number" id="wgWeightKg" class="wgInput" value="65" min="30" max="300" step="0.1">
            </div>

            <div class="wgField" id="boxWgMetricTargetWeight">
                <label for="wgTargetKg"><i class="fas fa-bullseye" style="color: #ea580c;"></i> Target Weight (kg):</label>
                <input type="number" id="wgTargetKg" class="wgInput" value="73" min="30" max="300" step="0.1">
            </div>

            <!-- Imperial -->
            <div class="wgField" id="boxWgImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="wgHeightFt" class="wgInput" value="5" min="2" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="wgHeightIn" class="wgInput" value="10" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="wgField" id="boxWgImpCurrentWeight" style="display: none;">
                <label for="wgWeightLbs"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (lbs):</label>
                <input type="number" id="wgWeightLbs" class="wgInput" value="143" min="60" max="700" step="0.1">
            </div>

            <div class="wgField" id="boxWgImpTargetWeight" style="display: none;">
                <label for="wgTargetLbs"><i class="fas fa-bullseye" style="color: #ea580c;"></i> Target Weight (lbs):</label>
                <input type="number" id="wgTargetLbs" class="wgInput" value="161" min="60" max="700" step="0.1">
            </div>

            <div class="wgField" style="grid-column: 1 / -1;">
                <label for="wgActivity"><i class="fas fa-person-running" style="color: #ea580c;"></i> Activity Level:</label>
                <select id="wgActivity" class="wgInput">
                    <option value="1.2">Sedentary (Little or no exercise)</option>
                    <option value="1.375">Lightly Active (Light exercise 1-3 days/week)</option>
                    <option value="1.55" selected>Moderately Active (Moderate strength workouts 3-5 days/week)</option>
                    <option value="1.725">Very Active (Hard training / heavy lifting 6-7 days/week)</option>
                    <option value="1.9">Extra Active (Intense athlete training &amp; physical labor)</option>
                </select>
            </div>
        </div>

        <!-- Banner Result -->
        <div class="wgResBanner">
            <div class="wgResTag">Recommended Daily Intake for Clean Lean Bulk (+400 kcal)</div>
            <div class="wgResValue" id="wgResCal">2,850 kcal / day</div>
            <div class="wgResNote" id="wgResNote">Maintenance TDEE: 2,450 kcal • Surplus: +400 kcal/day for optimal lean muscle synthesis</div>
        </div>

        <!-- Stats Grid -->
        <div class="wgStatsGrid">
            <div class="wgStatCard">
                <div class="wgStatTitle"><i class="fas fa-arrow-up-long" style="color: #ea580c;"></i> Weight to Gain</div>
                <div class="wgStatVal" id="wgStatToGain" style="color: #ea580c;">+8.0 kg</div>
            </div>
            <div class="wgStatCard">
                <div class="wgStatTitle"><i class="fas fa-calendar-days"></i> Timeline</div>
                <div class="wgStatVal" id="wgStatWeeks" style="color: #4f46e5;">23 Weeks</div>
            </div>
            <div class="wgStatCard">
                <div class="wgStatTitle"><i class="fas fa-drumstick-bite" style="color: #ef4444;"></i> Daily Protein Target</div>
                <div class="wgStatVal" id="wgStatProtein" style="color: #ef4444;">145 g</div>
            </div>
            <div class="wgStatCard">
                <div class="wgStatTitle"><i class="fas fa-bolt" style="color: #f59e0b;"></i> Daily Surplus</div>
                <div class="wgStatVal" id="wgStatSurplus" style="color: #f59e0b;">+400 kcal</div>
            </div>
        </div>

        <!-- Bulking Options Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-chart-simple" style="color: #ea580c;"></i> Bulking Approaches &amp; Macro Targets</h3>
        <div class="wgTableWrap">
            <table class="wgTable">
                <thead>
                    <tr>
                        <th>Bulking Approach</th>
                        <th>Weekly Gain</th>
                        <th>Daily Calories</th>
                        <th>Estimated Time</th>
                        <th>Protein / Carbs / Fats</th>
                    </tr>
                </thead>
                <tbody id="wgBulkingBody">
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabWgMetric = document.getElementById('tabWgMetric');
    const tabWgImperial = document.getElementById('tabWgImperial');

    const boxWgMetricHeight = document.getElementById('boxWgMetricHeight');
    const boxWgMetricCurrentWeight = document.getElementById('boxWgMetricCurrentWeight');
    const boxWgMetricTargetWeight = document.getElementById('boxWgMetricTargetWeight');

    const boxWgImpHeight = document.getElementById('boxWgImpHeight');
    const boxWgImpCurrentWeight = document.getElementById('boxWgImpCurrentWeight');
    const boxWgImpTargetWeight = document.getElementById('boxWgImpTargetWeight');

    const wgSex = document.getElementById('wgSex');
    const wgAge = document.getElementById('wgAge');
    const wgHeightCm = document.getElementById('wgHeightCm');
    const wgWeightKg = document.getElementById('wgWeightKg');
    const wgTargetKg = document.getElementById('wgTargetKg');

    const wgHeightFt = document.getElementById('wgHeightFt');
    const wgHeightIn = document.getElementById('wgHeightIn');
    const wgWeightLbs = document.getElementById('wgWeightLbs');
    const wgTargetLbs = document.getElementById('wgTargetLbs');
    const wgActivity = document.getElementById('wgActivity');

    const wgResCal = document.getElementById('wgResCal');
    const wgResNote = document.getElementById('wgResNote');
    const wgStatToGain = document.getElementById('wgStatToGain');
    const wgStatWeeks = document.getElementById('wgStatWeeks');
    const wgStatProtein = document.getElementById('wgStatProtein');
    const wgStatSurplus = document.getElementById('wgStatSurplus');
    const wgBulkingBody = document.getElementById('wgBulkingBody');

    let unit = 'metric';

    tabWgMetric.onclick = () => {
        unit = 'metric';
        tabWgMetric.classList.add('active');
        tabWgImperial.classList.remove('active');
        boxWgMetricHeight.style.display = 'flex';
        boxWgMetricCurrentWeight.style.display = 'flex';
        boxWgMetricTargetWeight.style.display = 'flex';
        boxWgImpHeight.style.display = 'none';
        boxWgImpCurrentWeight.style.display = 'none';
        boxWgImpTargetWeight.style.display = 'none';
        calculate();
    };

    tabWgImperial.onclick = () => {
        unit = 'imperial';
        tabWgImperial.classList.add('active');
        tabWgMetric.classList.remove('active');
        boxWgMetricHeight.style.display = 'none';
        boxWgMetricCurrentWeight.style.display = 'none';
        boxWgMetricTargetWeight.style.display = 'none';
        boxWgImpHeight.style.display = 'flex';
        boxWgImpCurrentWeight.style.display = 'flex';
        boxWgImpTargetWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 178;
        let curKg = 65;
        let tgtKg = 73;

        if (unit === 'metric') {
            heightCm = parseFloat(wgHeightCm.value) || 178;
            curKg = parseFloat(wgWeightKg.value) || 65;
            tgtKg = parseFloat(wgTargetKg.value) || 73;
        } else {
            const ft = parseFloat(wgHeightFt.value) || 5;
            const inVal = parseFloat(wgHeightIn.value) || 10;
            heightCm = ((ft * 12) + inVal) * 2.54;
            curKg = (parseFloat(wgWeightLbs.value) || 143) * 0.453592;
            tgtKg = (parseFloat(wgTargetLbs.value) || 161) * 0.453592;
        }

        const sex = wgSex.value;
        const age = parseFloat(wgAge.value) || 25;
        const activity = parseFloat(wgActivity.value) || 1.55;

        // BMR & TDEE
        let bmr = (10 * curKg) + (6.25 * heightCm) - (5 * age);
        bmr += (sex === 'male' ? 5 : -161);
        const tdee = bmr * activity;

        const toGainKg = Math.max(0, tgtKg - curKg);

        const formatWt = (kg) => {
            return unit === 'metric' ? `${kg.toFixed(1)} kg` : `${(kg * 2.20462).toFixed(1)} lbs`;
        };

        wgStatToGain.textContent = `+${formatWt(toGainKg)}`;

        // Clean lean bulk default: ~0.35 kg/wk (~0.75 lb/wk) ≈ +385 kcal
        const stdWeeklyGainKg = 0.35;
        const stdWeeks = toGainKg > 0 ? Math.max(1, Math.round(toGainKg / stdWeeklyGainKg)) : 0;
        wgStatWeeks.textContent = `${stdWeeks} Weeks`;

        const stdSurplus = 400;
        const stdCal = Math.round(tdee + stdSurplus);
        wgResCal.textContent = `${stdCal.toLocaleString()} kcal / day`;
        wgResNote.textContent = `Maintenance TDEE: ${Math.round(tdee).toLocaleString()} kcal • Surplus: +${stdSurplus} kcal/day for optimal lean mass`;
        wgStatSurplus.textContent = `+${stdSurplus} kcal`;

        // 2.0g protein / kg body weight for muscle synthesis
        const proteinG = Math.round(curKg * 2.0);
        wgStatProtein.textContent = `${proteinG} g`;

        const options = [
            { name: 'Micro-Bulk / Lean Build', weeklyGainKg: 0.20, surplus: 220, color: '#10b981' },
            { name: 'Clean Bulk (Recommended)', weeklyGainKg: 0.35, surplus: 385, color: '#ea580c' },
            { name: 'Hypertrophy Mass Builder', weeklyGainKg: 0.50, surplus: 550, color: '#4f46e5' },
            { name: 'Aggressive Hardgainer Bulk', weeklyGainKg: 0.70, surplus: 770, color: '#dc2626' }
        ];

        wgBulkingBody.innerHTML = '';
        options.forEach(opt => {
            const weeks = toGainKg > 0 ? Math.max(1, Math.round(toGainKg / opt.weeklyGainKg)) : 0;
            const intake = Math.round(tdee + opt.surplus);
            // 25% protein, 50% carbs, 25% fats
            const pG = Math.round((intake * 0.25) / 4);
            const cG = Math.round((intake * 0.50) / 4);
            const fG = Math.round((intake * 0.25) / 9);

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong style="color: ${opt.color};">${opt.name}</strong></td>
                <td>${unit === 'metric' ? `+${opt.weeklyGainKg.toFixed(2)} kg / wk` : `+${(opt.weeklyGainKg * 2.20462).toFixed(1)} lbs / wk`}</td>
                <td style="font-weight: 800; color: #0f172a;">${intake.toLocaleString()} kcal</td>
                <td><strong>${weeks} Weeks</strong> (${(weeks / 4.33).toFixed(1)} mos)</td>
                <td style="font-size: 13px; color: #475569;">P: ${pG}g • C: ${cG}g • F: ${fG}g</td>
            `;
            wgBulkingBody.appendChild(tr);
        });
    }

    [wgSex, wgAge, wgHeightCm, wgWeightKg, wgTargetKg, wgHeightFt, wgHeightIn, wgWeightLbs, wgTargetLbs, wgActivity].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection
