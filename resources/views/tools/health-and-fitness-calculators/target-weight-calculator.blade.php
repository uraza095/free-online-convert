@extends('layouts.app', ['title' => 'Target Weight Calculator - Goal Weight Timeline & Calorie Deficit Planner', 'platforms' => $platforms])

@section('content')
<style>
    .twCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .twCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .twCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .twCalcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .twCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .twCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .twTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .twTabBtn {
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
    .twTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .twTabBtn.active {
        background: #4f46e5;
        color: #ffffff;
    }

    /* Form Grid */
    .twGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .twField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .twField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .twInput {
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
    .twInput:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Banner Output */
    .twResBanner {
        background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .twResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #a5b4fc;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .twResValue {
        font-size: 38px;
        font-weight: 900;
        color: #818cf8;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .twResNote {
        font-size: 14px;
        color: #cbd5e1;
    }

    /* Stats Grid */
    .twStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .twStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .twStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .twStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Timeline Table */
    .twTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
    }
    .twTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .twTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .twTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="twCalcWrap">
    <div class="twCalcHeader">
        <div class="twCalcBadge"><i class="fas fa-crosshairs"></i> Weight Goal Timeline &amp; Energy Engine</div>
        <h1 class="twCalcTitle">Target Weight Calculator</h1>
        <p class="twCalcSub">Plan your exact timeline and daily calorie budget to reach your goal body weight safely and sustainably.</p>
    </div>

    <div class="twCalcCard">
        <!-- Units Tabs -->
        <div class="twTabs">
            <button type="button" class="twTabBtn active" id="tabTwMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="twTabBtn" id="tabTwImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="twGrid">
            <div class="twField">
                <label for="twSex"><i class="fas fa-venus-mars" style="color: #6366f1;"></i> Biological Sex:</label>
                <select id="twSex" class="twInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="twField">
                <label for="twAge"><i class="fas fa-cake-candles" style="color: #f59e0b;"></i> Age (Years):</label>
                <input type="number" id="twAge" class="twInput" value="28" min="10" max="110">
            </div>

            <!-- Metric -->
            <div class="twField" id="boxTwMetricHeight">
                <label for="twHeightCm"><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (cm):</label>
                <input type="number" id="twHeightCm" class="twInput" value="175" min="80" max="250" step="0.1">
            </div>

            <div class="twField" id="boxTwMetricCurrentWeight">
                <label for="twWeightKg"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (kg):</label>
                <input type="number" id="twWeightKg" class="twInput" value="82" min="20" max="300" step="0.1">
            </div>

            <div class="twField" id="boxTwMetricTargetWeight">
                <label for="twTargetKg"><i class="fas fa-bullseye" style="color: #ef4444;"></i> Target Goal Weight (kg):</label>
                <input type="number" id="twTargetKg" class="twInput" value="72" min="20" max="300" step="0.1">
            </div>

            <!-- Imperial -->
            <div class="twField" id="boxTwImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="twHeightFt" class="twInput" value="5" min="2" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="twHeightIn" class="twInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="twField" id="boxTwImpCurrentWeight" style="display: none;">
                <label for="twWeightLbs"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (lbs):</label>
                <input type="number" id="twWeightLbs" class="twInput" value="180" min="40" max="700" step="0.1">
            </div>

            <div class="twField" id="boxTwImpTargetWeight" style="display: none;">
                <label for="twTargetLbs"><i class="fas fa-bullseye" style="color: #ef4444;"></i> Target Goal Weight (lbs):</label>
                <input type="number" id="twTargetLbs" class="twInput" value="158" min="40" max="700" step="0.1">
            </div>

            <div class="twField" style="grid-column: 1 / -1;">
                <label for="twActivity"><i class="fas fa-person-running" style="color: #ef4444;"></i> Physical Activity Level:</label>
                <select id="twActivity" class="twInput">
                    <option value="1.2">Sedentary (Little or no exercise, desk work)</option>
                    <option value="1.375" selected>Lightly Active (Light exercise / workouts 1-3 days/week)</option>
                    <option value="1.55">Moderately Active (Moderate workouts 3-5 days/week)</option>
                    <option value="1.725">Very Active (Hard training / athletic sports 6-7 days/week)</option>
                    <option value="1.9">Extra Active (Heavy physical training or manual labor)</option>
                </select>
            </div>
        </div>

        <!-- Banner Result -->
        <div class="twResBanner">
            <div class="twResTag">Estimated Completion Timeline</div>
            <div class="twResValue" id="twResWeeks">22 Weeks</div>
            <div class="twResNote" id="twResSummary">Target Weight: 72 kg (Total change: 10 kg) • Safe pace of 0.45 kg/week</div>
        </div>

        <!-- Metrics Grid -->
        <div class="twStatsGrid">
            <div class="twStatCard">
                <div class="twStatTitle"><i class="fas fa-scale-unbalanced"></i> Total Weight Change</div>
                <div class="twStatVal" id="twStatDelta" style="color: #ef4444;">-10.0 kg</div>
            </div>
            <div class="twStatCard">
                <div class="twStatTitle"><i class="fas fa-fire"></i> Daily Calorie Budget</div>
                <div class="twStatVal" id="twStatCal" style="color: #4f46e5;">1,950 kcal</div>
            </div>
            <div class="twStatCard">
                <div class="twStatTitle"><i class="fas fa-chart-line"></i> Target BMI</div>
                <div class="twStatVal" id="twStatTargetBmi" style="color: #10b981;">23.5 kg/m²</div>
            </div>
            <div class="twStatCard">
                <div class="twStatTitle"><i class="fas fa-calendar-check"></i> Target Date</div>
                <div class="twStatVal" id="twStatDate">In 5 Months</div>
            </div>
        </div>

        <!-- Timeline Rates Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-person-walking" style="color: #4f46e5;"></i> Projected Timelines by Progress Speed</h3>
        <div class="twTableWrap">
            <table class="twTable">
                <thead>
                    <tr>
                        <th>Pace Strategy</th>
                        <th>Weekly Rate</th>
                        <th>Estimated Time</th>
                        <th>Daily Calories</th>
                        <th>Deficit / Surplus</th>
                    </tr>
                </thead>
                <tbody id="twTimelineBody">
                </tbody>
            </table>
        </div>

        <!-- Related Health & Fitness Tools -->
        <div style="margin-top: 24px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
            <h4 style="margin: 0 0 10px; font-size: 15px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-calculator" style="color: #4f46e5;"></i> Explore Related Health &amp; Weight Management Calculators
            </h4>
            <p style="margin: 0 0 12px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
                Track your body composition, clinical weight change percentage, and calorie targets:
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="/weight-loss-percentage-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #059669; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-percent"></i> Weight Loss Percentage Calculator
                </a>
                <a href="/weight-loss-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #dc2626; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-fire"></i> Weight Loss Calorie Calculator
                </a>
                <a href="/bmi-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #2563eb; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-heart-pulse"></i> BMI Calculator
                </a>
                <a href="/body-fat-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #c026d3; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-child"></i> Body Fat Calculator
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabTwMetric = document.getElementById('tabTwMetric');
    const tabTwImperial = document.getElementById('tabTwImperial');

    const boxTwMetricHeight = document.getElementById('boxTwMetricHeight');
    const boxTwMetricCurrentWeight = document.getElementById('boxTwMetricCurrentWeight');
    const boxTwMetricTargetWeight = document.getElementById('boxTwMetricTargetWeight');

    const boxTwImpHeight = document.getElementById('boxTwImpHeight');
    const boxTwImpCurrentWeight = document.getElementById('boxTwImpCurrentWeight');
    const boxTwImpTargetWeight = document.getElementById('boxTwImpTargetWeight');

    const twSex = document.getElementById('twSex');
    const twAge = document.getElementById('twAge');
    const twHeightCm = document.getElementById('twHeightCm');
    const twWeightKg = document.getElementById('twWeightKg');
    const twTargetKg = document.getElementById('twTargetKg');

    const twHeightFt = document.getElementById('twHeightFt');
    const twHeightIn = document.getElementById('twHeightIn');
    const twWeightLbs = document.getElementById('twWeightLbs');
    const twTargetLbs = document.getElementById('twTargetLbs');
    const twActivity = document.getElementById('twActivity');

    const twResWeeks = document.getElementById('twResWeeks');
    const twResSummary = document.getElementById('twResSummary');
    const twStatDelta = document.getElementById('twStatDelta');
    const twStatCal = document.getElementById('twStatCal');
    const twStatTargetBmi = document.getElementById('twStatTargetBmi');
    const twStatDate = document.getElementById('twStatDate');
    const twTimelineBody = document.getElementById('twTimelineBody');

    let unit = 'metric';

    tabTwMetric.onclick = () => {
        unit = 'metric';
        tabTwMetric.classList.add('active');
        tabTwImperial.classList.remove('active');
        boxTwMetricHeight.style.display = 'flex';
        boxTwMetricCurrentWeight.style.display = 'flex';
        boxTwMetricTargetWeight.style.display = 'flex';
        boxTwImpHeight.style.display = 'none';
        boxTwImpCurrentWeight.style.display = 'none';
        boxTwImpTargetWeight.style.display = 'none';
        calculate();
    };

    tabTwImperial.onclick = () => {
        unit = 'imperial';
        tabTwImperial.classList.add('active');
        tabTwMetric.classList.remove('active');
        boxTwMetricHeight.style.display = 'none';
        boxTwMetricCurrentWeight.style.display = 'none';
        boxTwMetricTargetWeight.style.display = 'none';
        boxTwImpHeight.style.display = 'flex';
        boxTwImpCurrentWeight.style.display = 'flex';
        boxTwImpTargetWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 175;
        let curKg = 82;
        let tgtKg = 72;

        if (unit === 'metric') {
            heightCm = parseFloat(twHeightCm.value) || 175;
            curKg = parseFloat(twWeightKg.value) || 82;
            tgtKg = parseFloat(twTargetKg.value) || 72;
        } else {
            const ft = parseFloat(twHeightFt.value) || 5;
            const inVal = parseFloat(twHeightIn.value) || 9;
            heightCm = ((ft * 12) + inVal) * 2.54;
            curKg = (parseFloat(twWeightLbs.value) || 180) * 0.453592;
            tgtKg = (parseFloat(twTargetLbs.value) || 158) * 0.453592;
        }

        const sex = twSex.value;
        const age = parseFloat(twAge.value) || 28;
        const activity = parseFloat(twActivity.value) || 1.375;
        const heightM = heightCm / 100;

        // Current TDEE (Mifflin)
        let bmr = (10 * curKg) + (6.25 * heightCm) - (5 * age);
        bmr += (sex === 'male' ? 5 : -161);
        const tdee = bmr * activity;

        const deltaKg = tgtKg - curKg;
        const absDeltaKg = Math.abs(deltaKg);
        const targetBmi = tgtKg / (heightM * heightM);

        const formatWt = (kg) => {
            return unit === 'metric' ? `${kg.toFixed(1)} kg` : `${(kg * 2.20462).toFixed(1)} lbs`;
        };

        const deltaSign = deltaKg >= 0 ? `+${formatWt(deltaKg)}` : `-${formatWt(absDeltaKg)}`;
        twStatDelta.textContent = deltaSign;
        twStatDelta.style.color = deltaKg <= 0 ? '#10b981' : '#f59e0b';
        twStatTargetBmi.textContent = `${targetBmi.toFixed(1)} kg/m²`;

        if (absDeltaKg < 0.2) {
            twResWeeks.textContent = 'Goal Reached!';
            twResSummary.textContent = 'Your current weight already matches your target goal weight.';
            twStatCal.textContent = `${Math.round(tdee).toLocaleString()} kcal`;
            twStatDate.textContent = 'Today';
            twTimelineBody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: #64748b;">You are already at your target weight. Maintain current intake.</td></tr>';
            return;
        }

        const isLoss = deltaKg < 0;
        // 1 kg fat ≈ 7,700 kcal
        const totalKcal = absDeltaKg * 7700;

        // Standard rate: 0.5 kg/week (approx 1.1 lbs)
        const stdWeeklyKg = 0.453592; // 1 lb/week = ~500 kcal/day
        const stdWeeks = Math.max(1, Math.round(absDeltaKg / stdWeeklyKg));
        twResWeeks.textContent = `${stdWeeks} Weeks`;

        const targetDate = new Date();
        targetDate.setDate(targetDate.getDate() + (stdWeeks * 7));
        twStatDate.textContent = targetDate.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });

        const stdCalDiff = isLoss ? -500 : 500;
        const stdCal = Math.max(1200, Math.round(tdee + stdCalDiff));
        twStatCal.textContent = `${stdCal.toLocaleString()} kcal`;

        twResSummary.textContent = `Target: ${formatWt(tgtKg)} (${deltaSign}) • Recommended standard pace of ~${unit === 'metric' ? '0.5 kg/wk' : '1 lb/wk'}`;

        const rates = isLoss ? [
            { name: 'Relaxed & Gentle', weeklyKg: 0.25, dailyDiff: -275, color: '#10b981' },
            { name: 'Moderate & Steady (Recommended)', weeklyKg: 0.45, dailyDiff: -500, color: '#4f46e5' },
            { name: 'Aggressive / Accelerated', weeklyKg: 0.70, dailyDiff: -770, color: '#f59e0b' },
            { name: 'Maximum Safe Cap', weeklyKg: 0.90, dailyDiff: -1000, color: '#ef4444' }
        ] : [
            { name: 'Lean Muscle Build', weeklyKg: 0.25, dailyDiff: 275, color: '#10b981' },
            { name: 'Steady Mass Building', weeklyKg: 0.45, dailyDiff: 500, color: '#4f46e5' },
            { name: 'Rapid Surplus', weeklyKg: 0.70, dailyDiff: 770, color: '#f59e0b' }
        ];

        twTimelineBody.innerHTML = '';
        rates.forEach(r => {
            const weeks = Math.max(1, Math.round(absDeltaKg / r.weeklyKg));
            const intake = Math.max(1100, Math.round(tdee + r.dailyDiff));
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong style="color: ${r.color};">${r.name}</strong></td>
                <td>${unit === 'metric' ? `${r.weeklyKg} kg / wk` : `${(r.weeklyKg * 2.20462).toFixed(1)} lbs / wk`}</td>
                <td><strong>${weeks} Weeks</strong> (${(weeks / 4.33).toFixed(1)} mos)</td>
                <td style="font-weight: 800; color: #0f172a;">${intake.toLocaleString()} kcal / day</td>
                <td style="color: ${r.dailyDiff < 0 ? '#10b981' : '#f59e0b'}; font-weight: 600;">${r.dailyDiff > 0 ? '+' : ''}${r.dailyDiff} kcal</td>
            `;
            twTimelineBody.appendChild(tr);
        });
    }

    [twSex, twAge, twHeightCm, twWeightKg, twTargetKg, twHeightFt, twHeightIn, twWeightLbs, twTargetLbs, twActivity].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection
