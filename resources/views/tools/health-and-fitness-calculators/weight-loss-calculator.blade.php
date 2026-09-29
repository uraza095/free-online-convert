@extends('layouts.app', ['title' => 'Weight Loss Calculator - Calorie Deficit, Timeline & Fat Loss Planner', 'platforms' => $platforms])

@section('content')
<style>
    .wlCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .wlCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .wlCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .wlCalcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .wlCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .wlCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .wlTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .wlTabBtn {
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
    .wlTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .wlTabBtn.active {
        background: #dc2626;
        color: #ffffff;
    }

    /* Form Grid */
    .wlGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .wlField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .wlField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .wlInput {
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
    .wlInput:focus {
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15);
    }

    /* Primary Result Banner */
    .wlResBanner {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .wlResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #94a3b8;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .wlResValue {
        font-size: 40px;
        font-weight: 900;
        color: #f87171;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .wlResNote {
        font-size: 14px;
        color: #cbd5e1;
    }

    /* Stats Grid */
    .wlStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .wlStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .wlStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .wlStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Table */
    .wlTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
    }
    .wlTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .wlTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .wlTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="wlCalcWrap">
    <div class="wlCalcHeader">
        <div class="wlCalcBadge"><i class="fas fa-fire-flame-curved"></i> Clinical Fat Loss &amp; Energy Deficit Engine</div>
        <h1 class="wlCalcTitle">Weight Loss Calculator</h1>
        <p class="wlCalcSub">Calculate your daily calorie deficit, fat loss pace, and projected date to reach your goal body weight.</p>
    </div>

    <div class="wlCalcCard">
        <!-- Tabs -->
        <div class="wlTabs">
            <button type="button" class="wlTabBtn active" id="tabWlMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="wlTabBtn" id="tabWlImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="wlGrid">
            <div class="wlField">
                <label for="wlSex"><i class="fas fa-venus-mars" style="color: #6366f1;"></i> Biological Sex:</label>
                <select id="wlSex" class="wlInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="wlField">
                <label for="wlAge"><i class="fas fa-cake-candles" style="color: #f59e0b;"></i> Age (Years):</label>
                <input type="number" id="wlAge" class="wlInput" value="30" min="10" max="110">
            </div>

            <!-- Metric -->
            <div class="wlField" id="boxWlMetricHeight">
                <label for="wlHeightCm"><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (cm):</label>
                <input type="number" id="wlHeightCm" class="wlInput" value="175" min="80" max="250" step="0.1">
            </div>

            <div class="wlField" id="boxWlMetricCurrentWeight">
                <label for="wlWeightKg"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (kg):</label>
                <input type="number" id="wlWeightKg" class="wlInput" value="85" min="30" max="300" step="0.1">
            </div>

            <div class="wlField" id="boxWlMetricTargetWeight">
                <label for="wlTargetKg"><i class="fas fa-bullseye" style="color: #dc2626;"></i> Goal Weight (kg):</label>
                <input type="number" id="wlTargetKg" class="wlInput" value="75" min="30" max="300" step="0.1">
            </div>

            <!-- Imperial -->
            <div class="wlField" id="boxWlImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="wlHeightFt" class="wlInput" value="5" min="2" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="wlHeightIn" class="wlInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="wlField" id="boxWlImpCurrentWeight" style="display: none;">
                <label for="wlWeightLbs"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (lbs):</label>
                <input type="number" id="wlWeightLbs" class="wlInput" value="187" min="60" max="700" step="0.1">
            </div>

            <div class="wlField" id="boxWlImpTargetWeight" style="display: none;">
                <label for="wlTargetLbs"><i class="fas fa-bullseye" style="color: #dc2626;"></i> Goal Weight (lbs):</label>
                <input type="number" id="wlTargetLbs" class="wlInput" value="165" min="60" max="700" step="0.1">
            </div>

            <div class="wlField" style="grid-column: 1 / -1;">
                <label for="wlActivity"><i class="fas fa-person-running" style="color: #dc2626;"></i> Activity Level:</label>
                <select id="wlActivity" class="wlInput">
                    <option value="1.2">Sedentary (Little or no exercise, desk job)</option>
                    <option value="1.375" selected>Lightly Active (Light exercise 1-3 days/week)</option>
                    <option value="1.55">Moderately Active (Moderate exercise 3-5 days/week)</option>
                    <option value="1.725">Very Active (Hard training / sports 6-7 days/week)</option>
                    <option value="1.9">Extra Active (Intense daily training or physical job)</option>
                </select>
            </div>
        </div>

        <!-- Banner Result -->
        <div class="wlResBanner">
            <div class="wlResTag">Daily Calorie Target for 1 lb / 0.45 kg Fat Loss per Week</div>
            <div class="wlResValue" id="wlResCal">1,900 kcal / day</div>
            <div class="wlResNote" id="wlResNote">Maintenance TDEE: 2,400 kcal • 500 kcal daily deficit (-3,500 kcal/wk)</div>
        </div>

        <!-- Stats Grid -->
        <div class="wlStatsGrid">
            <div class="wlStatCard">
                <div class="wlStatTitle"><i class="fas fa-arrow-down-long" style="color: #dc2626;"></i> Total Weight to Lose</div>
                <div class="wlStatVal" id="wlStatToLose" style="color: #dc2626;">10.0 kg</div>
            </div>
            <div class="wlStatCard">
                <div class="wlStatTitle"><i class="fas fa-calendar-days"></i> Weeks to Goal</div>
                <div class="wlStatVal" id="wlStatWeeks" style="color: #4f46e5;">22 Weeks</div>
            </div>
            <div class="wlStatCard">
                <div class="wlStatTitle"><i class="fas fa-flag-checkered" style="color: #10b981;"></i> Goal Date</div>
                <div class="wlStatVal" id="wlStatDate" style="color: #10b981;">Nov 15, 2026</div>
            </div>
            <div class="wlStatCard">
                <div class="wlStatTitle"><i class="fas fa-heartbeat"></i> Daily Deficit</div>
                <div class="wlStatVal" id="wlStatDeficit" style="color: #ef4444;">-500 kcal</div>
            </div>
        </div>

        <!-- Tiered Options Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-sliders" style="color: #dc2626;"></i> Weight Loss Paces &amp; Target Dates</h3>
        <div class="wlTableWrap">
            <table class="wlTable">
                <thead>
                    <tr>
                        <th>Pace Strategy</th>
                        <th>Weekly Loss</th>
                        <th>Daily Calories</th>
                        <th>Estimated Duration</th>
                        <th>Projected Goal Date</th>
                    </tr>
                </thead>
                <tbody id="wlPacesBody">
                </tbody>
            </table>
        </div>

        <!-- Related Health & Fitness Tools -->
        <div style="margin-top: 24px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
            <h4 style="margin: 0 0 10px; font-size: 15px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-calculator text-emerald-600"></i> Track Your Weight Loss Milestones &amp; Body Composition
            </h4>
            <p style="margin: 0 0 12px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
                Calculate clinical weight reduction percentages and body composition changes alongside your daily calorie deficit:
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="/weight-loss-percentage-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #059669; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-percent text-emerald-600"></i> Weight Loss Percentage Calculator &rarr;
                </a>
                <a href="/bmi-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-weight-scale text-blue-600"></i> BMI Calculator
                </a>
                <a href="/body-fat-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-ruler-combined text-purple-600"></i> Body Fat Calculator
                </a>
                <a href="/target-weight-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-bullseye text-red-600"></i> Target Weight Calculator
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabWlMetric = document.getElementById('tabWlMetric');
    const tabWlImperial = document.getElementById('tabWlImperial');

    const boxWlMetricHeight = document.getElementById('boxWlMetricHeight');
    const boxWlMetricCurrentWeight = document.getElementById('boxWlMetricCurrentWeight');
    const boxWlMetricTargetWeight = document.getElementById('boxWlMetricTargetWeight');

    const boxWlImpHeight = document.getElementById('boxWlImpHeight');
    const boxWlImpCurrentWeight = document.getElementById('boxWlImpCurrentWeight');
    const boxWlImpTargetWeight = document.getElementById('boxWlImpTargetWeight');

    const wlSex = document.getElementById('wlSex');
    const wlAge = document.getElementById('wlAge');
    const wlHeightCm = document.getElementById('wlHeightCm');
    const wlWeightKg = document.getElementById('wlWeightKg');
    const wlTargetKg = document.getElementById('wlTargetKg');

    const wlHeightFt = document.getElementById('wlHeightFt');
    const wlHeightIn = document.getElementById('wlHeightIn');
    const wlWeightLbs = document.getElementById('wlWeightLbs');
    const wlTargetLbs = document.getElementById('wlTargetLbs');
    const wlActivity = document.getElementById('wlActivity');

    const wlResCal = document.getElementById('wlResCal');
    const wlResNote = document.getElementById('wlResNote');
    const wlStatToLose = document.getElementById('wlStatToLose');
    const wlStatWeeks = document.getElementById('wlStatWeeks');
    const wlStatDate = document.getElementById('wlStatDate');
    const wlStatDeficit = document.getElementById('wlStatDeficit');
    const wlPacesBody = document.getElementById('wlPacesBody');

    let unit = 'metric';

    tabWlMetric.onclick = () => {
        unit = 'metric';
        tabWlMetric.classList.add('active');
        tabWlImperial.classList.remove('active');
        boxWlMetricHeight.style.display = 'flex';
        boxWlMetricCurrentWeight.style.display = 'flex';
        boxWlMetricTargetWeight.style.display = 'flex';
        boxWlImpHeight.style.display = 'none';
        boxWlImpCurrentWeight.style.display = 'none';
        boxWlImpTargetWeight.style.display = 'none';
        calculate();
    };

    tabWlImperial.onclick = () => {
        unit = 'imperial';
        tabWlImperial.classList.add('active');
        tabWlMetric.classList.remove('active');
        boxWlMetricHeight.style.display = 'none';
        boxWlMetricCurrentWeight.style.display = 'none';
        boxWlMetricTargetWeight.style.display = 'none';
        boxWlImpHeight.style.display = 'flex';
        boxWlImpCurrentWeight.style.display = 'flex';
        boxWlImpTargetWeight.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let heightCm = 175;
        let curKg = 85;
        let tgtKg = 75;

        if (unit === 'metric') {
            heightCm = parseFloat(wlHeightCm.value) || 175;
            curKg = parseFloat(wlWeightKg.value) || 85;
            tgtKg = parseFloat(wlTargetKg.value) || 75;
        } else {
            const ft = parseFloat(wlHeightFt.value) || 5;
            const inVal = parseFloat(wlHeightIn.value) || 9;
            heightCm = ((ft * 12) + inVal) * 2.54;
            curKg = (parseFloat(wlWeightLbs.value) || 187) * 0.453592;
            tgtKg = (parseFloat(wlTargetLbs.value) || 165) * 0.453592;
        }

        const sex = wlSex.value;
        const age = parseFloat(wlAge.value) || 30;
        const activity = parseFloat(wlActivity.value) || 1.375;

        // BMR & TDEE (Mifflin)
        let bmr = (10 * curKg) + (6.25 * heightCm) - (5 * age);
        bmr += (sex === 'male' ? 5 : -161);
        const tdee = bmr * activity;

        const toLoseKg = Math.max(0, curKg - tgtKg);

        const formatWt = (kg) => {
            return unit === 'metric' ? `${kg.toFixed(1)} kg` : `${(kg * 2.20462).toFixed(1)} lbs`;
        };

        wlStatToLose.textContent = formatWt(toLoseKg);

        const stdWeeklyLossKg = 0.453592; // 1 lb/week
        const stdWeeks = toLoseKg > 0 ? Math.max(1, Math.round(toLoseKg / stdWeeklyLossKg)) : 0;
        wlStatWeeks.textContent = `${stdWeeks} Weeks`;

        const targetDate = new Date();
        targetDate.setDate(targetDate.getDate() + (stdWeeks * 7));
        wlStatDate.textContent = stdWeeks > 0 ? targetDate.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' }) : 'Reached';

        const stdDeficit = 500;
        const stdCal = Math.max(1200, Math.round(tdee - stdDeficit));
        wlResCal.textContent = `${stdCal.toLocaleString()} kcal / day`;
        wlResNote.textContent = `Maintenance TDEE: ${Math.round(tdee).toLocaleString()} kcal • 500 kcal daily deficit (-3,500 kcal/wk)`;
        wlStatDeficit.textContent = `-${stdDeficit} kcal`;

        const paces = [
            { name: 'Mild Loss (-0.5 lb/wk)', weeklyLossKg: 0.2268, deficit: 250, color: '#10b981' },
            { name: 'Moderate Loss (-1.0 lb/wk)', weeklyLossKg: 0.4536, deficit: 500, color: '#4f46e5' },
            { name: 'Fast Loss (-1.5 lbs/wk)', weeklyLossKg: 0.6804, deficit: 750, color: '#f59e0b' },
            { name: 'Intense Loss (-2.0 lbs/wk)', weeklyLossKg: 0.9072, deficit: 1000, color: '#dc2626' }
        ];

        wlPacesBody.innerHTML = '';
        paces.forEach(p => {
            const weeks = toLoseKg > 0 ? Math.max(1, Math.round(toLoseKg / p.weeklyLossKg)) : 0;
            const pDate = new Date();
            pDate.setDate(pDate.getDate() + (weeks * 7));
            const intake = Math.max(1100, Math.round(tdee - p.deficit));

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong style="color: ${p.color};">${p.name}</strong></td>
                <td>${unit === 'metric' ? `${(p.weeklyLossKg).toFixed(2)} kg / wk` : `${(p.weeklyLossKg * 2.20462).toFixed(1)} lbs / wk`}</td>
                <td style="font-weight: 800; color: #0f172a;">${intake.toLocaleString()} kcal / day</td>
                <td><strong>${weeks} Weeks</strong></td>
                <td style="color: #64748b;">${pDate.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' })}</td>
            `;
            wlPacesBody.appendChild(tr);
        });
    }

    [wlSex, wlAge, wlHeightCm, wlWeightKg, wlTargetKg, wlHeightFt, wlHeightIn, wlWeightLbs, wlTargetLbs, wlActivity].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection
