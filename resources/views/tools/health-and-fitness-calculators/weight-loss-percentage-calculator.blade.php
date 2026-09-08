@extends('layouts.app', ['title' => 'Weight Loss Percentage Calculator - Track Total Body Weight Lost %', 'platforms' => $platforms])

@section('content')
<style>
    .wlpCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .wlpCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .wlpCalcBadge {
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
    .wlpCalcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .wlpCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .wlpCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .wlpTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .wlpTabBtn {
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
    .wlpTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .wlpTabBtn.active {
        background: #059669;
        color: #ffffff;
    }

    /* Form Grid */
    .wlpGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .wlpField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .wlpField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .wlpInput {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        box-sizing: border-box;
    }
    .wlpInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }

    /* Primary Result Banner */
    .wlpResBanner {
        background: linear-gradient(135deg, #064e3b 0%, #022c22 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .wlpResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #a7f3d0;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .wlpResValue {
        font-size: 44px;
        font-weight: 900;
        color: #34d399;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .wlpResNote {
        font-size: 14px;
        color: #e2e8f0;
    }

    /* Stats Grid */
    .wlpStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .wlpStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .wlpStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .wlpStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Milestone Table */
    .wlpTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
    }
    .wlpTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .wlpTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .wlpTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="wlpCalcWrap">
    <div class="wlpCalcHeader">
        <div class="wlpCalcBadge"><i class="fas fa-percent"></i> Clinical Progress &amp; Percent Loss Metric</div>
        <h1 class="wlpCalcTitle">Weight Loss Percentage Calculator</h1>
        <p class="wlpCalcSub">Calculate the exact percentage of total body weight you have lost and view clinical health improvement milestones.</p>
    </div>

    <div class="wlpCalcCard">
        <!-- Tabs -->
        <div class="wlpTabs">
            <button type="button" class="wlpTabBtn active" id="tabWlpMetric"><i class="fas fa-ruler"></i> Metric (kg)</button>
            <button type="button" class="wlpTabBtn" id="tabWlpImperial"><i class="fas fa-weight-scale"></i> US Customary (lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="wlpGrid">
            <div class="wlpField" id="boxWlpMetricStart">
                <label for="wlpStartKg"><i class="fas fa-play" style="color: #6366f1;"></i> Starting Weight (kg):</label>
                <input type="number" id="wlpStartKg" class="wlpInput" value="90" min="20" max="400" step="0.1">
            </div>

            <div class="wlpField" id="boxWlpMetricCurrent">
                <label for="wlpCurrentKg"><i class="fas fa-weight-hanging" style="color: #10b981;"></i> Current / Ending Weight (kg):</label>
                <input type="number" id="wlpCurrentKg" class="wlpInput" value="81" min="20" max="400" step="0.1">
            </div>

            <div class="wlpField" id="boxWlpImpStart" style="display: none;">
                <label for="wlpStartLbs"><i class="fas fa-play" style="color: #6366f1;"></i> Starting Weight (lbs):</label>
                <input type="number" id="wlpStartLbs" class="wlpInput" value="200" min="40" max="800" step="0.1">
            </div>

            <div class="wlpField" id="boxWlpImpCurrent" style="display: none;">
                <label for="wlpCurrentLbs"><i class="fas fa-weight-hanging" style="color: #10b981;"></i> Current / Ending Weight (lbs):</label>
                <input type="number" id="wlpCurrentLbs" class="wlpInput" value="180" min="40" max="800" step="0.1">
            </div>
        </div>

        <!-- Banner Result -->
        <div class="wlpResBanner">
            <div class="wlpResTag">Total Body Weight Lost Percentage</div>
            <div class="wlpResValue" id="wlpResPercent">10.00%</div>
            <div class="wlpResNote" id="wlpResSummary">You have lost 9.0 kg (19.8 lbs) of your initial starting body weight.</div>
        </div>

        <!-- Stats Grid -->
        <div class="wlpStatsGrid">
            <div class="wlpStatCard">
                <div class="wlpStatTitle"><i class="fas fa-arrow-down-long" style="color: #10b981;"></i> Total Weight Lost</div>
                <div class="wlpStatVal" id="wlpStatTotalLost" style="color: #10b981;">9.0 kg</div>
            </div>
            <div class="wlpStatCard">
                <div class="wlpStatTitle"><i class="fas fa-chart-pie"></i> Remaining Weight %</div>
                <div class="wlpStatVal" id="wlpStatRemainingPct" style="color: #4f46e5;">90.00%</div>
            </div>
            <div class="wlpStatCard">
                <div class="wlpStatTitle"><i class="fas fa-heart-pulse" style="color: #ef4444;"></i> Clinical Health Status</div>
                <div class="wlpStatVal" id="wlpStatHealthStatus" style="color: #10b981;">Excellent</div>
            </div>
            <div class="wlpStatCard">
                <div class="wlpStatTitle"><i class="fas fa-fire"></i> Estimated Calorie Deficit</div>
                <div class="wlpStatVal" id="wlpStatDeficitBurned">69,300 kcal</div>
            </div>
        </div>

        <!-- Health Milestones Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-trophy" style="color: #f59e0b;"></i> Clinical Weight Loss % Health Milestones</h3>
        <div class="wlpTableWrap">
            <table class="wlpTable">
                <thead>
                    <tr>
                        <th>Loss Milestone</th>
                        <th>Target Weight</th>
                        <th>Weight Reduction</th>
                        <th>Evidence-Based Health Benefits</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="wlpMilestonesBody">
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabWlpMetric = document.getElementById('tabWlpMetric');
    const tabWlpImperial = document.getElementById('tabWlpImperial');

    const boxWlpMetricStart = document.getElementById('boxWlpMetricStart');
    const boxWlpMetricCurrent = document.getElementById('boxWlpMetricCurrent');
    const boxWlpImpStart = document.getElementById('boxWlpImpStart');
    const boxWlpImpCurrent = document.getElementById('boxWlpImpCurrent');

    const wlpStartKg = document.getElementById('wlpStartKg');
    const wlpCurrentKg = document.getElementById('wlpCurrentKg');
    const wlpStartLbs = document.getElementById('wlpStartLbs');
    const wlpCurrentLbs = document.getElementById('wlpCurrentLbs');

    const wlpResPercent = document.getElementById('wlpResPercent');
    const wlpResSummary = document.getElementById('wlpResSummary');
    const wlpStatTotalLost = document.getElementById('wlpStatTotalLost');
    const wlpStatRemainingPct = document.getElementById('wlpStatRemainingPct');
    const wlpStatHealthStatus = document.getElementById('wlpStatHealthStatus');
    const wlpStatDeficitBurned = document.getElementById('wlpStatDeficitBurned');
    const wlpMilestonesBody = document.getElementById('wlpMilestonesBody');

    let unit = 'metric';

    tabWlpMetric.onclick = () => {
        unit = 'metric';
        tabWlpMetric.classList.add('active');
        tabWlpImperial.classList.remove('active');
        boxWlpMetricStart.style.display = 'flex';
        boxWlpMetricCurrent.style.display = 'flex';
        boxWlpImpStart.style.display = 'none';
        boxWlpImpCurrent.style.display = 'none';
        calculate();
    };

    tabWlpImperial.onclick = () => {
        unit = 'imperial';
        tabWlpImperial.classList.add('active');
        tabWlpMetric.classList.remove('active');
        boxWlpMetricStart.style.display = 'none';
        boxWlpMetricCurrent.style.display = 'none';
        boxWlpImpStart.style.display = 'flex';
        boxWlpImpCurrent.style.display = 'flex';
        calculate();
    };

    function calculate() {
        let startWt = 90;
        let curWt = 81;

        if (unit === 'metric') {
            startWt = parseFloat(wlpStartKg.value) || 90;
            curWt = parseFloat(wlpCurrentKg.value) || 81;
        } else {
            startWt = parseFloat(wlpStartLbs.value) || 200;
            curWt = parseFloat(wlpCurrentLbs.value) || 180;
        }

        const unitLabel = unit === 'metric' ? 'kg' : 'lbs';
        const lostWt = startWt - curWt;
        const percentLost = startWt > 0 ? (lostWt / startWt) * 100 : 0;
        const remainingPct = 100 - percentLost;

        if (lostWt < 0) {
            const gainPct = Math.abs(percentLost).toFixed(2);
            wlpResPercent.textContent = `+${gainPct}%`;
            wlpResPercent.style.color = '#f59e0b';
            wlpResSummary.textContent = `Current weight is higher than starting weight by ${Math.abs(lostWt).toFixed(1)} ${unitLabel}.`;
            wlpStatTotalLost.textContent = `+${Math.abs(lostWt).toFixed(1)} ${unitLabel}`;
            wlpStatRemainingPct.textContent = `${remainingPct.toFixed(2)}%`;
            wlpStatHealthStatus.textContent = 'Weight Gain';
            wlpStatHealthStatus.style.color = '#f59e0b';
            wlpStatDeficitBurned.textContent = '0 kcal';
        } else {
            wlpResPercent.textContent = `${percentLost.toFixed(2)}%`;
            wlpResPercent.style.color = '#34d399';
            wlpResSummary.textContent = `You have lost ${lostWt.toFixed(1)} ${unitLabel} (${percentLost.toFixed(2)}%) of your initial starting weight.`;
            wlpStatTotalLost.textContent = `${lostWt.toFixed(1)} ${unitLabel}`;
            wlpStatRemainingPct.textContent = `${remainingPct.toFixed(2)}%`;

            let healthText = 'Initial Progress';
            let healthColor = '#64748b';
            if (percentLost >= 10) {
                healthText = 'Exceptional (≥10%)';
                healthColor = '#10b981';
            } else if (percentLost >= 5) {
                healthText = 'Clinical Milestone (≥5%)';
                healthColor = '#059669';
            } else if (percentLost >= 3) {
                healthText = 'Early Benefit (≥3%)';
                healthColor = '#6366f1';
            }

            wlpStatHealthStatus.textContent = healthText;
            wlpStatHealthStatus.style.color = healthColor;

            // 1 lb ≈ 3500 kcal, 1 kg ≈ 7700 kcal
            const approxKcal = Math.round(lostWt * (unit === 'metric' ? 7700 : 3500));
            wlpStatDeficitBurned.textContent = `${approxKcal.toLocaleString()} kcal`;
        }

        const milestones = [
            { pct: 3, benefits: 'Lower blood pressure, improved initial insulin sensitivity' },
            { pct: 5, benefits: 'Significant drop in triglycerides, reduced liver fat & diabetes risk' },
            { pct: 7, benefits: 'Up to 58% reduced incidence of type 2 diabetes (DPP clinical trial)' },
            { pct: 10, benefits: 'Major reductions in LDL cholesterol, sleep apnea, and joint pressure' },
            { pct: 15, benefits: 'Substantial remission rates for metabolic syndrome & chronic markers' },
        ];

        wlpMilestonesBody.innerHTML = '';
        milestones.forEach(m => {
            const milestoneTarget = startWt * (1 - (m.pct / 100));
            const milestoneDiff = startWt * (m.pct / 100);
            const achieved = percentLost >= m.pct;

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${m.pct}% Body Weight</strong></td>
                <td style="font-weight: 700; color: #0f172a;">${milestoneTarget.toFixed(1)} ${unitLabel}</td>
                <td>-${milestoneDiff.toFixed(1)} ${unitLabel}</td>
                <td style="color: #475569; font-size: 13px;">${m.benefits}</td>
                <td>
                    ${achieved 
                        ? '<span style="background: #dcfce7; color: #166534; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 99px;"><i class="fas fa-check"></i> Achieved</span>' 
                        : '<span style="background: #f1f5f9; color: #64748b; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 99px;">In Progress</span>'}
                </td>
            `;
            wlpMilestonesBody.appendChild(tr);
        });
    }

    [wlpStartKg, wlpCurrentKg, wlpStartLbs, wlpCurrentLbs].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection
