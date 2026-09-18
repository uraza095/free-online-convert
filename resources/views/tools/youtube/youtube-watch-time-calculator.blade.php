@extends('layouts.app', ['title' => 'YouTube Watch Time Calculator - 4,000 Monetization Hours Forecaster', 'platforms' => $platforms])

@section('content')
<style>
    .ywtWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ywtHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ywtBadge {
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
    .ywtTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ywtSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ywtCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ywtControlsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ywtControlsGrid { grid-template-columns: 1fr; }
    }
    .ywtGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ywtLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ywtInput {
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
    .ywtInput:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }

    /* Scoreboard */
    .ywtScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .ywtScoreGrid { grid-template-columns: 1fr; }
    }
    .ywtScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .ywtScoreMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
        color: #ff0000;
    }
    .ywtScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .ywtScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Progress bar for 4,000 Hours */
    .ywtProgressBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .ywtProgressHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .ywtProgressLabel {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
    }
    .ywtProgressPct {
        font-size: 14px;
        font-weight: 800;
        color: #ff0000;
    }
    .ywtProgressBar {
        width: 100%;
        height: 12px;
        background: #f1f5f9;
        border-radius: 99px;
        overflow: hidden;
    }
    .ywtProgressFill {
        height: 100%;
        background: linear-gradient(90deg, #ff0000, #dc2626);
        border-radius: 99px;
        transition: width 0.3s ease;
    }

    .ywtGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ywtGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ywtGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ywtWrap">
    <div class="ywtHeader">
        <div class="ywtBadge"><i class="fab fa-youtube"></i> 4,000 Hours YouTube Partner Program Tracker</div>
        <h1 class="ywtTitle">YouTube Watch Time Calculator</h1>
        <p class="ywtSub">Calculate your total watch time in hours and minutes, and determine exactly how many views you need to unlock the 4,000 valid public watch hours monetization threshold.</p>
    </div>

    <div class="ywtCard">
        <div class="ywtControlsGrid">
            <div class="ywtGroup">
                <label class="ywtLabel">Current Total Video Views</label>
                <input type="number" id="ywtViews" class="ywtInput" value="35000" min="1">
            </div>

            <div class="ywtGroup">
                <label class="ywtLabel">Avg. View Duration (Minutes)</label>
                <input type="number" id="ywtDuration" class="ywtInput" value="4.5" step="0.1" min="0.1">
            </div>

            <div class="ywtGroup">
                <label class="ywtLabel">Existing Watch Hours (Optional)</label>
                <input type="number" id="ywtExistingHours" class="ywtInput" value="0" min="0">
            </div>
        </div>

        <!-- 4,000 Hours Progress Bar -->
        <div class="ywtProgressBox">
            <div class="ywtProgressHeader">
                <span class="ywtProgressLabel"><i class="fas fa-trophy" style="color: #ff0000;"></i> 4,000 Public Watch Hours Goal</span>
                <span class="ywtProgressPct" id="ywtPct">65.6%</span>
            </div>
            <div class="ywtProgressBar">
                <div class="ywtProgressFill" id="ywtFill" style="width: 65.6%;"></div>
            </div>
        </div>

        <!-- Scoreboard Highlights -->
        <div class="ywtScoreGrid">
            <div class="ywtScoreCard">
                <div class="ywtScoreMain" id="ywtTotalHours">2,625 Hrs</div>
                <div class="ywtScoreLabel">Total Watch Time</div>
                <div class="ywtScoreDesc" id="ywtMinutesDesc">157,500 total minutes streamed</div>
            </div>

            <div class="ywtScoreCard">
                <div class="ywtScoreMain" style="color: #2563eb;" id="ywtRemainingHours">1,375 Hrs</div>
                <div class="ywtScoreLabel">Hours Needed for Monetization</div>
                <div class="ywtScoreDesc">Remaining to hit 4,000 YPP goal</div>
            </div>

            <div class="ywtScoreCard">
                <div class="ywtScoreMain" style="color: #16a34a;" id="ywtViewsNeeded">18,334 Views</div>
                <div class="ywtScoreLabel">Views Needed (At Current AVD)</div>
                <div class="ywtScoreDesc">Based on 4.5 min avg duration</div>
            </div>
        </div>

        <div class="ywtGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> Rules of YouTube 4,000 Watch Hours</h4>
            <ul class="ywtGuideList">
                <li><strong>Rolling 365-Day Window:</strong> The 4,000 watch hours must be accumulated in the last 12 months (365 days). Watch time older than 365 days drops out of the qualification window.</li>
                <li><strong>Valid Public Long-Form Only:</strong> Watch time from YouTube Shorts, unlisted/private videos, deleted videos, and ad campaigns do <strong>NOT</strong> count toward the 4,000 public watch hours requirement.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_2eac164f" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-youtube"></i> Calculate Watch Time
            </button>
            <button type="button" id="btnResetTool_2eac164f" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewsInput = document.getElementById('ywtViews');
    const durInput = document.getElementById('ywtDuration');
    const existingInput = document.getElementById('ywtExistingHours');

    const pctEl = document.getElementById('ywtPct');
    const fillEl = document.getElementById('ywtFill');
    const totalHoursEl = document.getElementById('ywtTotalHours');
    const minutesDescEl = document.getElementById('ywtMinutesDesc');
    const remainingHoursEl = document.getElementById('ywtRemainingHours');
    const viewsNeededEl = document.getElementById('ywtViewsNeeded');

    function calculateWatchTime() {
        const views = parseFloat(viewsInput.value) || 0;
        const durMins = parseFloat(durInput.value) || 0;
        const existing = parseFloat(existingInput.value) || 0;

        const totalMins = (views * durMins);
        const calculatedHours = (totalMins / 60) + existing;

        totalHoursEl.textContent = `${Math.round(calculatedHours).toLocaleString()} Hrs`;
        minutesDescEl.textContent = `${Math.round(totalMins).toLocaleString()} total minutes streamed`;

        const target = 4000;
        const pct = Math.min(100, Math.round((calculatedHours / target) * 1000) / 10);
        pctEl.textContent = `${pct}%`;
        fillEl.style.width = `${pct}%`;

        if (calculatedHours >= target) {
            remainingHoursEl.textContent = 'Completed 🎉';
            remainingHoursEl.style.color = '#16a34a';
            viewsNeededEl.textContent = 'Eligible for YPP!';
            viewsNeededEl.style.color = '#16a34a';
        } else {
            const remHours = target - calculatedHours;
            remainingHoursEl.textContent = `${Math.round(remHours).toLocaleString()} Hrs`;
            remainingHoursEl.style.color = '#2563eb';

            const remMinutes = remHours * 60;
            const viewsNeeded = durMins > 0 ? Math.ceil(remMinutes / durMins) : 0;
            viewsNeededEl.textContent = `${viewsNeeded.toLocaleString()} Views`;
            viewsNeededEl.style.color = '#16a34a';
        }
    }

    viewsInput.addEventListener('input', calculateWatchTime);
    durInput.addEventListener('input', calculateWatchTime);
    existingInput.addEventListener('input', calculateWatchTime);

    calculateWatchTime();

    const btnSubmit = document.getElementById('btnSubmitTool_2eac164f');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateWatchTime();
        });
    }
    const btnReset = document.getElementById('btnResetTool_2eac164f');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateWatchTime();
        });
    }
});
</script>
@endpush
@endsection
