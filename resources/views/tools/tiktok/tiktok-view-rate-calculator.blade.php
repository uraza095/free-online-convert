@extends('layouts.app', ['title' => 'TikTok View Rate Calculator - Measure View-to-Follower Reach & Retention', 'platforms' => $platforms])

@section('content')
<style>
    .vrcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .vrcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .vrcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(6,182,212,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #0891b2;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .vrcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .vrcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .vrcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .vrcGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .vrcGrid { grid-template-columns: 1fr; }
    }
    .vrcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .vrcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .vrcLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .vrcInput {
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
    .vrcInput:focus {
        border-color: #0891b2;
        box-shadow: 0 0 0 3px rgba(8,145,178,0.15);
    }
    .vrcBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #0891b2 0%, #0e7490 50%, #0f172a 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .vrcBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(8,145,178,0.25);
    }

    /* Output Section */
    .vrcResultSection {
        margin-top: 24px;
        display: block;
    }
    .vrcSummaryBanner {
        background: linear-gradient(135deg, #164e63 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .vrcSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .vrcSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .vrcSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #a5f3fc;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .vrcSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .vrcSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .vrcStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .vrcStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .vrcStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .vrcStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .vrcStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .vrcStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .vrcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .vrcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .vrcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="vrcWrap">
    <div class="vrcHeader">
        <div class="vrcBadge"><i class="fas fa-eye"></i> Audience Reach & Retention Rate</div>
        <h1 class="vrcTitle">TikTok View Rate Calculator</h1>
        <p class="vrcSub">Measure your View-to-Follower reach ratio, hook retention rate, and FYP algorithm expansion multiplier to understand how effectively your videos reach new audiences.</p>
    </div>

    <div class="vrcCard">
        <div class="vrcGrid">
            <div class="vrcGroup">
                <label class="vrcLabel">
                    <span><i class="fas fa-users"></i> Follower Count</span>
                </label>
                <input type="number" id="vrcFollowers" class="vrcInput" placeholder="Followers" value="25000" min="1">
            </div>

            <div class="vrcGroup">
                <label class="vrcLabel">
                    <span><i class="fas fa-eye"></i> Total Video Views</span>
                </label>
                <input type="number" id="vrcViews" class="vrcInput" placeholder="Views" value="68000" min="1">
            </div>

            <div class="vrcGroup">
                <label class="vrcLabel">
                    <span><i class="fas fa-clock"></i> Video Duration (Seconds)</span>
                </label>
                <input type="number" id="vrcDuration" class="vrcInput" placeholder="Duration (s)" value="45" min="3">
            </div>

            <div class="vrcGroup">
                <label class="vrcLabel">
                    <span><i class="fas fa-stopwatch"></i> 2-Second Hook Retention %</span>
                    <small>Avg: 55% - 75%</small>
                </label>
                <input type="number" id="vrcHookRate" class="vrcInput" placeholder="Hook %" value="68" min="5" max="100">
            </div>

            <div class="vrcGroup">
                <label class="vrcLabel">
                    <span><i class="fas fa-hourglass-end"></i> Full Completion Rate %</span>
                    <small>Watched 100%</small>
                </label>
                <input type="number" id="vrcCompletionRate" class="vrcInput" placeholder="Completion %" value="32" min="1" max="100">
            </div>

            <div class="vrcGroup">
                <label class="vrcLabel">
                    <span><i class="fas fa-compass"></i> FYP Traffic Share %</span>
                    <small>Traffic from For You Feed</small>
                </label>
                <input type="number" id="vrcFypShare" class="vrcInput" placeholder="FYP %" value="82" min="1" max="100">
            </div>
        </div>

        <button id="vrcCalcBtn" class="vrcBtn">
            <i class="fas fa-calculator"></i> Calculate View Rate & FYP Multiplier
        </button>

        <div id="vrcResultSection" class="vrcResultSection">
            <div class="vrcSummaryBanner">
                <div class="vrcSummaryItem">
                    <div class="vrcSummaryLabel">View-to-Follower Reach Ratio</div>
                    <div id="vrcReachRatio" class="vrcSummaryValue">272.0%</div>
                    <div id="vrcReachDesc" class="vrcSummarySub">🚀 Viral FYP Spillover — Outperforming follower base 2.7x</div>
                </div>

                <div class="vrcSummaryItem">
                    <div class="vrcSummaryLabel">Hook Retention Score</div>
                    <div id="vrcHookGrade" class="vrcSummaryValue">Top 15%</div>
                    <div class="vrcSummarySub">Strong 2-second hook stops instant scroll-away</div>
                </div>
            </div>

            <div class="vrcStatsGrid">
                <div class="vrcStatCard">
                    <div class="vrcStatTitle">Non-Follower Reach</div>
                    <div id="vrcNonFollowers" class="vrcStatVal">55,760</div>
                    <div class="vrcStatDesc">New potential followers</div>
                </div>

                <div class="vrcStatCard">
                    <div class="vrcStatTitle">Avg Watch Time</div>
                    <div id="vrcAvgWatchTime" class="vrcStatVal">24.3s</div>
                    <div class="vrcStatDesc">54% avg retention</div>
                </div>

                <div class="vrcStatCard">
                    <div class="vrcStatTitle">FYP Multiplier</div>
                    <div id="vrcFypMultiplier" class="vrcStatVal">2.72x</div>
                    <div class="vrcStatDesc">Total Views / Followers</div>
                </div>

                <div class="vrcStatCard">
                    <div class="vrcStatTitle">Algorithm Tier</div>
                    <div id="vrcAlgTier" class="vrcStatVal">Broad FYP</div>
                    <div class="vrcStatDesc">Phase 3 testing stage</div>
                </div>
            </div>

            <div class="vrcGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #0891b2;"></i> TikTok View Rate Benchmarks</h4>
                <ul class="vrcGuideList">
                    <li><strong>&gt;100% View-to-Follower Ratio:</strong> Indicates healthy FYP push into non-follower feeds, meaning your content is breaking out of your existing audience bubble.</li>
                    <li><strong>2-Second Hook Rule:</strong> If &gt;70% of viewers stay past 2 seconds, the algorithm immediately tests your video in wider geographical cohorts.</li>
                    <li><strong>Completion Rate Thresholds:</strong> For 30s+ videos, &gt;25% full completion triggers continuous viral distribution on the FYP.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function calculateViewRate() {
        const followers = Math.max(1, parseFloat(document.getElementById('vrcFollowers').value) || 0);
        const views = Math.max(1, parseFloat(document.getElementById('vrcViews').value) || 0);
        const duration = Math.max(3, parseFloat(document.getElementById('vrcDuration').value) || 30);
        const hookRate = (parseFloat(document.getElementById('vrcHookRate').value) || 60) / 100;
        const completionRate = (parseFloat(document.getElementById('vrcCompletionRate').value) || 25) / 100;
        const fypShare = (parseFloat(document.getElementById('vrcFypShare').value) || 80) / 100;

        const reachRatio = (views / followers) * 100;
        const nonFollowerViews = Math.round(views * fypShare);
        const avgWatchTime = (duration * (hookRate * 0.4 + completionRate * 0.6 + 0.2)).toFixed(1);
        const fypMultiplier = (views / followers).toFixed(2);

        let reachDesc = 'Standard reach confined to followers';
        let algTier = 'Phase 1 (Core Audience)';

        if (reachRatio >= 500) {
            reachDesc = '🔥 Mega-Viral Distribution — Outperforming follower base by 5x+';
            algTier = 'Phase 4 (Mega Viral)';
        } else if (reachRatio >= 200) {
            reachDesc = '🚀 Broad FYP Spillover — Outperforming follower base by 2x+';
            algTier = 'Phase 3 (Broad FYP)';
        } else if (reachRatio >= 100) {
            reachDesc = '✨ Healthy FYP Expansion — Reaching beyond followers';
            algTier = 'Phase 2 (Expanded FYP)';
        } else {
            reachDesc = '🔒 Restricted Circulation — Views under follower count';
            algTier = 'Phase 1 (Core Audience)';
        }

        let hookGrade = 'Average (Top 50%)';
        if (hookRate >= 0.75) hookGrade = 'Elite (Top 5%)';
        else if (hookRate >= 0.65) hookGrade = 'Great (Top 15%)';
        else if (hookRate >= 0.55) hookGrade = 'Good (Top 30%)';

        document.getElementById('vrcReachRatio').textContent = reachRatio.toFixed(1) + '%';
        document.getElementById('vrcReachDesc').textContent = reachDesc;
        document.getElementById('vrcHookGrade').textContent = hookGrade;
        document.getElementById('vrcNonFollowers').textContent = nonFollowerViews.toLocaleString();
        document.getElementById('vrcAvgWatchTime').textContent = avgWatchTime + 's';
        document.getElementById('vrcFypMultiplier').textContent = fypMultiplier + 'x';
        document.getElementById('vrcAlgTier').textContent = algTier;
    }

    document.getElementById('vrcCalcBtn').addEventListener('click', calculateViewRate);
    calculateViewRate();
});
</script>
@endpush
@endsection
