@extends('layouts.app', ['title' => 'Instagram Follower Growth Calculator - Forecast Growth & Milestones', 'platforms' => $platforms])

@section('content')
<style>
    .ifgcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ifgcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ifgcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(225,48,108,0.12) 0%, rgba(131,58,180,0.12) 100%);
        color: #e1306c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ifgcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ifgcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ifgcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ifgcLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .ifgcLayout { grid-template-columns: 1fr; }
    }

    .ifgcGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .ifgcGrid { grid-template-columns: 1fr; }
    }
    .ifgcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ifgcGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ifgcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ifgcInput, .ifgcSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .ifgcInput:focus, .ifgcSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Target Countdown Card */
    .ifgcCountdownBox {
        background: linear-gradient(135deg, #833ab4 0%, #fd1d1d 50%, #fcb045 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ifgcCountdownHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #ffe4e6;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .ifgcBigTarget {
        font-size: 36px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .ifgcMilestoneList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.25);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .ifgcMilestoneRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .ifgcMilestoneLabel {
        color: #fce7f3;
    }
    .ifgcMilestoneVal {
        font-weight: 800;
        color: #ffffff;
    }
    .ifgcVelocityTag {
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Projection Timeline Cards */
    .ifgcTimelineGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .ifgcTimelineGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ifgcTimeCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .ifgcTimeCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 12px rgba(225,48,108,0.1);
        transform: translateY(-2px);
    }
    .ifgcTimeTitle {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .ifgcTimeVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .ifgcTimeGain {
        font-size: 12px;
        font-weight: 700;
        color: #16a34a;
    }

    .ifgcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ifgcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ifgcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ifgcWrap">
    <div class="ifgcHeader">
        <div class="ifgcBadge"><i class="fas fa-arrow-trend-up"></i> Follower Projection & Milestone Forecast</div>
        <h1 class="ifgcTitle">Instagram Follower Growth Calculator</h1>
        <p class="ifgcSub">Forecast your future Instagram follower trajectory over 30 days, 90 days, 6 months, and 1 year based on posting frequency, Reels velocity, and compound organic growth.</p>
    </div>

    <div class="ifgcCard">
        <div class="ifgcLayout">
            <div>
                <div class="ifgcGrid">
                    <div class="ifgcGroup">
                        <label class="ifgcLabel">Current Followers</label>
                        <input type="number" id="ifgcCurrent" class="ifgcInput" placeholder="e.g. 10000" value="10000" min="100" step="500">
                    </div>

                    <div class="ifgcGroup">
                        <label class="ifgcLabel">Monthly Growth Rate (%)</label>
                        <input type="number" id="ifgcGrowthRate" class="ifgcInput" placeholder="e.g. 5.0" value="5.0" min="0.5" max="100" step="0.5">
                    </div>

                    <div class="ifgcGroup">
                        <label class="ifgcLabel">Posting Frequency (Reels / Posts)</label>
                        <select id="ifgcPostingFreq" class="ifgcSelect">
                            <option value="1.3">Daily (7 posts/week) &bull; Maximum Boost</option>
                            <option value="1.15" selected>Active (4-5 posts/week)</option>
                            <option value="1.0">Consistent (2-3 posts/week)</option>
                            <option value="0.85">Casual (1 post/week)</option>
                        </select>
                    </div>

                    <div class="ifgcGroup">
                        <label class="ifgcLabel">Next Goal Milestone</label>
                        <input type="number" id="ifgcTargetGoal" class="ifgcInput" placeholder="e.g. 25000" value="25000" min="500" step="1000">
                    </div>
                </div>
            </div>

            <!-- Milestone Tracker Box -->
            <div>
                <div class="ifgcCountdownBox">
                    <div>
                        <div class="ifgcCountdownHead">Estimated Time to Milestone</div>
                        <div id="ifgcTimeToGoal" class="ifgcBigTarget">~ 4.2 Months</div>

                        <div class="ifgcMilestoneList">
                            <div class="ifgcMilestoneRow">
                                <span class="ifgcMilestoneLabel">Followers Needed:</span>
                                <span id="ifgcFollowersNeeded" class="ifgcMilestoneVal">+15,000</span>
                            </div>
                            <div class="ifgcMilestoneRow">
                                <span class="ifgcMilestoneLabel">Est. Daily Net Gain:</span>
                                <span id="ifgcDailyGain" class="ifgcMilestoneVal">+21 / day</span>
                            </div>
                            <div class="ifgcMilestoneRow">
                                <span class="ifgcMilestoneLabel">1-Year Target Forecast:</span>
                                <span id="ifgcYearForecast" class="ifgcMilestoneVal">19,800</span>
                            </div>
                        </div>
                    </div>

                    <div id="ifgcStatusTag" class="ifgcVelocityTag">🚀 Healthy Organic Growth Velocity</div>
                </div>
            </div>
        </div>

        <!-- 4 Projection Timeline Cards -->
        <div class="ifgcTimelineGrid">
            <div class="ifgcTimeCard">
                <div class="ifgcTimeTitle">In 30 Days</div>
                <div id="ifgc30Days" class="ifgcTimeVal">10,575</div>
                <div id="ifgcGain30" class="ifgcTimeGain">+575 (+5.8%)</div>
            </div>

            <div class="ifgcTimeCard">
                <div class="ifgcTimeTitle">In 90 Days (3 Months)</div>
                <div id="ifgc90Days" class="ifgcTimeVal">11,830</div>
                <div id="ifgcGain90" class="ifgcTimeGain">+1,830 (+18.3%)</div>
            </div>

            <div class="ifgcTimeCard">
                <div class="ifgcTimeTitle">In 180 Days (6 Months)</div>
                <div id="ifgc180Days" class="ifgcTimeVal">13,990</div>
                <div id="ifgcGain180" class="ifgcTimeGain">+3,990 (+39.9%)</div>
            </div>

            <div class="ifgcTimeCard">
                <div class="ifgcTimeTitle">In 365 Days (1 Year)</div>
                <div id="ifgc365Days" class="ifgcTimeVal">19,580</div>
                <div id="ifgcGain365" class="ifgcTimeGain">+9,580 (+95.8%)</div>
            </div>
        </div>

        <div class="ifgcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> How Instagram Compound Growth Works</h4>
            <ul class="ifgcGuideList">
                <li><strong>The Compound Effect:</strong> As your follower base grows, each new Reel receives more initial views in the first hour, boosting your explore feed push and compounding month-over-month follower acquisition.</li>
                <li><strong>Short-Form Video (Reels) Weight:</strong> Instagram's recommendation system distributes 70%+ of non-follower discovery via Reels rather than static photos. Consistent 4+ Reels per week accelerates milestones by 2.5x.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_ecc18f9b" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Follower Growth
            </button>
            <button type="button" id="btnResetTool_ecc18f9b" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentInput = document.getElementById('ifgcCurrent');
    const growthInput = document.getElementById('ifgcGrowthRate');
    const freqSelect = document.getElementById('ifgcPostingFreq');
    const targetInput = document.getElementById('ifgcTargetGoal');

    const timeToGoalEl = document.getElementById('ifgcTimeToGoal');
    const followersNeededEl = document.getElementById('ifgcFollowersNeeded');
    const dailyGainEl = document.getElementById('ifgcDailyGain');
    const yearForecastEl = document.getElementById('ifgcYearForecast');

    const d30 = document.getElementById('ifgc30Days');
    const g30 = document.getElementById('ifgcGain30');
    const d90 = document.getElementById('ifgc90Days');
    const g90 = document.getElementById('ifgcGain90');
    const d180 = document.getElementById('ifgc180Days');
    const g180 = document.getElementById('ifgcGain180');
    const d365 = document.getElementById('ifgc365Days');
    const g365 = document.getElementById('ifgcGain365');

    function calculateGrowth() {
        const current = Math.max(10, parseInt(currentInput.value) || 1000);
        const rawMonthlyRate = Math.max(0.1, parseFloat(growthInput.value) || 3.0);
        const freqMultiplier = parseFloat(freqSelect.value) || 1.0;
        const target = Math.max(current + 10, parseInt(targetInput.value) || (current * 2));

        // Effective monthly rate (decimal)
        const effectiveMonthlyRate = (rawMonthlyRate * freqMultiplier) / 100;

        // Projections
        const f30 = Math.round(current * Math.pow(1 + effectiveMonthlyRate, 1));
        const f90 = Math.round(current * Math.pow(1 + effectiveMonthlyRate, 3));
        const f180 = Math.round(current * Math.pow(1 + effectiveMonthlyRate, 6));
        const f365 = Math.round(current * Math.pow(1 + effectiveMonthlyRate, 12));

        d30.textContent = f30.toLocaleString();
        g30.textContent = `+${(f30 - current).toLocaleString()} (+${(((f30 - current) / current) * 100).toFixed(1)}%)`;

        d90.textContent = f90.toLocaleString();
        g90.textContent = `+${(f90 - current).toLocaleString()} (+${(((f90 - current) / current) * 100).toFixed(1)}%)`;

        d180.textContent = f180.toLocaleString();
        g180.textContent = `+${(f180 - current).toLocaleString()} (+${(((f180 - current) / current) * 100).toFixed(1)}%)`;

        d365.textContent = f365.toLocaleString();
        g365.textContent = `+${(f365 - current).toLocaleString()} (+${(((f365 - current) / current) * 100).toFixed(1)}%)`;

        // Milestone calculation: n = ln(target / current) / ln(1 + r)
        const needed = target - current;
        followersNeededEl.textContent = `+${needed.toLocaleString()}`;

        const monthsToTarget = Math.log(target / current) / Math.log(1 + effectiveMonthlyRate);
        if (monthsToTarget <= 0) {
            timeToGoalEl.textContent = "Goal Reached!";
        } else if (monthsToTarget > 120) {
            timeToGoalEl.textContent = "> 10 Years";
        } else if (monthsToTarget < 1) {
            timeToGoalEl.textContent = `~ ${(monthsToTarget * 30).toFixed(0)} Days`;
        } else {
            timeToGoalEl.textContent = `~ ${monthsToTarget.toFixed(1)} Months`;
        }

        const avgDaily = Math.round((f30 - current) / 30);
        dailyGainEl.textContent = `+${avgDaily.toLocaleString()} / day`;
        yearForecastEl.textContent = f365.toLocaleString();
    }

    currentInput.addEventListener('input', calculateGrowth);
    growthInput.addEventListener('input', calculateGrowth);
    freqSelect.addEventListener('change', calculateGrowth);
    targetInput.addEventListener('input', calculateGrowth);

    calculateGrowth();

    const btnSubmit = document.getElementById('btnSubmitTool_ecc18f9b');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateGrowth();
        });
    }
    const btnReset = document.getElementById('btnResetTool_ecc18f9b');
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
