@extends('layouts.app', ['title' => 'YouTube Subscriber Growth Calculator - Channel Milestone Forecaster', 'platforms' => $platforms])

@section('content')
<style>
    .ysgcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ysgcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ysgcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(255,0,0,0.12) 0%, rgba(200,0,0,0.08) 100%);
        color: #ff0000;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ysgcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ysgcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ysgcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ysgcControlsGrid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ysgcControlsGrid { grid-template-columns: 1fr; }
    }
    .ysgcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ysgcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ysgcInput, .ysgcSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .ysgcInput:focus, .ysgcSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }

    /* Scoreboard */
    .ysgcScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .ysgcScoreGrid { grid-template-columns: 1fr; }
    }
    .ysgcScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .ysgcScoreMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
        color: #ff0000;
    }
    .ysgcScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .ysgcScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Milestone Matrix Table */
    .ysgcTableBox {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .ysgcTableTitle {
        background: #f1f5f9;
        padding: 14px 18px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ysgcTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .ysgcTable th {
        background: #ffffff;
        padding: 12px 18px;
        font-weight: 800;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
    }
    .ysgcTable td {
        padding: 12px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .ysgcTable tr:last-child td {
        border-bottom: none;
    }

    .ysgcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ysgcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ysgcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ysgcWrap">
    <div class="ysgcHeader">
        <div class="ysgcBadge"><i class="fab fa-youtube"></i> Channel Milestone & Play Button Forecaster</div>
        <h1 class="ysgcTitle">YouTube Subscriber Growth Calculator</h1>
        <p class="ysgcSub">Forecast when your YouTube channel will hit key subscriber milestones (10k, 100k Silver Play Button, 1M Gold Play Button) using compounding growth modeling.</p>
    </div>

    <div class="ysgcCard">
        <div class="ysgcControlsGrid">
            <div class="ysgcGroup">
                <label class="ysgcLabel">Current Subscribers</label>
                <input type="number" id="ysgcCurrentSubs" class="ysgcInput" value="5000" min="0">
            </div>

            <div class="ysgcGroup">
                <label class="ysgcLabel">Monthly Growth Rate (%)</label>
                <input type="number" id="ysgcGrowthRate" class="ysgcInput" value="8" step="0.5" min="0.5">
            </div>

            <div class="ysgcGroup">
                <label class="ysgcLabel">New Subs / Month (Base)</label>
                <input type="number" id="ysgcNewSubs" class="ysgcInput" value="400" min="1">
            </div>
        </div>

        <!-- Scoreboard Highlights -->
        <div class="ysgcScoreGrid">
            <div class="ysgcScoreCard">
                <div class="ysgcScoreMain" id="ysgc12Month">12,590</div>
                <div class="ysgcScoreLabel">Projected Subs in 12 Months</div>
                <div class="ysgcScoreDesc" id="ysgcGainDesc">+7,590 new subscribers added</div>
            </div>

            <div class="ysgcScoreCard">
                <div class="ysgcScoreMain" style="color: #2563eb;" id="ysgcSilverTime">28 Months</div>
                <div class="ysgcScoreLabel">Time to 100k (Silver Button)</div>
                <div class="ysgcScoreDesc">At sustained compound rate</div>
            </div>

            <div class="ysgcScoreCard">
                <div class="ysgcScoreMain" style="color: #0f172a;" id="ysgcDailyAdd">+21 / day</div>
                <div class="ysgcScoreLabel">Daily Subscriber Velocity</div>
                <div class="ysgcScoreDesc">Average projected daily pace</div>
            </div>
        </div>

        <!-- 12-Month Progression Table -->
        <div class="ysgcTableBox">
            <div class="ysgcTableTitle"><i class="fas fa-arrow-trend-up" style="color: #ff0000;"></i> 12-Month Month-by-Month Compounding Projection</div>
            <table class="ysgcTable">
                <thead>
                    <tr>
                        <th>Timeline</th>
                        <th>Projected Total Subscribers</th>
                        <th>New Subscribers That Month</th>
                        <th>Milestone Achievement</th>
                    </tr>
                </thead>
                <tbody id="ysgcTableBody">
                    <!-- Populated via JS -->
                </tbody>
            </table>
        </div>

        <div class="ysgcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The Law of Compounding YouTube Growth</h4>
            <ul class="ysgcGuideList">
                <li><strong>The First 1,000 is the Hardest:</strong> Going from 0 to 1,000 subscribers typically takes 50% of the effort because the algorithm lacks audience seed data. Once established, back-catalog views accelerate subscriber conversion compounding.</li>
                <li><strong>View-to-Subscriber Conversion Rate:</strong> High-performing YouTube channels convert <strong>1% to 2.5% of unique viewers</strong> into permanent subscribers.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_95a52359" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-youtube"></i> Calculate Subscriber Growth
            </button>
            <button type="button" id="btnResetTool_95a52359" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentSubsInput = document.getElementById('ysgcCurrentSubs');
    const growthRateInput = document.getElementById('ysgcGrowthRate');
    const newSubsInput = document.getElementById('ysgcNewSubs');

    const total12MonthEl = document.getElementById('ysgc12Month');
    const gainDescEl = document.getElementById('ysgcGainDesc');
    const silverTimeEl = document.getElementById('ysgcSilverTime');
    const dailyAddEl = document.getElementById('ysgcDailyAdd');
    const tableBody = document.getElementById('ysgcTableBody');

    function calculateGrowth() {
        let current = parseFloat(currentSubsInput.value) || 0;
        const rate = (parseFloat(growthRateInput.value) || 0) / 100;
        const baseNew = parseFloat(newSubsInput.value) || 0;

        let runningTotal = current;
        let rows = [];

        for (let m = 1; m <= 12; m++) {
            const addedThisMonth = Math.round(runningTotal * rate + baseNew);
            runningTotal += addedThisMonth;

            let milestoneBadge = '-';
            if (runningTotal >= 100000) milestoneBadge = '<span style="color:#2563eb; font-weight:800;">🥈 Silver Play Button (100k)</span>';
            else if (runningTotal >= 50000) milestoneBadge = '<span style="color:#16a34a; font-weight:700;">⭐ 50k Community</span>';
            else if (runningTotal >= 10000) milestoneBadge = '<span style="color:#d97706; font-weight:700;">🎯 10k Milestone</span>';

            rows.push(`
                <tr>
                    <td><strong>Month ${m}</strong></td>
                    <td style="color:#ff0000; font-weight:800;">${runningTotal.toLocaleString()}</td>
                    <td>+${addedThisMonth.toLocaleString()}</td>
                    <td>${milestoneBadge}</td>
                </tr>
            `);
        }

        tableBody.innerHTML = rows.join('');

        const final12 = runningTotal;
        const totalGained = final12 - current;
        total12MonthEl.textContent = final12.toLocaleString();
        gainDescEl.textContent = `+${totalGained.toLocaleString()} new subscribers added`;

        const avgDaily = Math.round(totalGained / 365);
        dailyAddEl.textContent = `+${avgDaily} / day`;

        // Time to 100k calculation
        if (current >= 100000) {
            silverTimeEl.textContent = 'Unlocked 🎉';
        } else if (rate > 0 || baseNew > 0) {
            let sim = current;
            let monthsToSilver = 0;
            while (sim < 100000 && monthsToSilver < 120) {
                sim += Math.round(sim * rate + baseNew);
                monthsToSilver++;
            }
            silverTimeEl.textContent = `${monthsToSilver} Months`;
        }
    }

    currentSubsInput.addEventListener('input', calculateGrowth);
    growthRateInput.addEventListener('input', calculateGrowth);
    newSubsInput.addEventListener('input', calculateGrowth);

    calculateGrowth();

    const btnSubmit = document.getElementById('btnSubmitTool_95a52359');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateGrowth();
        });
    }
    const btnReset = document.getElementById('btnResetTool_95a52359');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateGrowth();
        });
    }
});
</script>
@endpush
@endsection
