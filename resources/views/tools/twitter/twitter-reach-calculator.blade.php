@extends('layouts.app', ['title' => 'Twitter (X) Reach Calculator - Unique Audience & 2nd-Degree Network Reach', 'platforms' => $platforms])

@section('content')
<style>
    .trcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .trcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .trcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(29, 161, 242, 0.12) 0%, rgba(15, 23, 42, 0.08) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .trcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .trcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .trcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .trcGridInputs {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .trcGridInputs { grid-template-columns: 1fr; }
    }
    .trcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .trcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .trcInput {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .trcInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .trcHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .trcHeroVal {
        font-size: 48px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .trcHeroLbl {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Breakdown Grid */
    .trcBreakdownGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }
    @media(max-width: 768px) {
        .trcBreakdownGrid { grid-template-columns: 1fr; }
    }
    .trcBreakCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .trcBreakVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .trcBreakLbl {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .trcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .trcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .trcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="trcWrap">
    <div class="trcHeader">
        <div class="trcBadge"><i class="fab fa-x-twitter"></i> Unique Audience & Network Reach Analyzer</div>
        <h1 class="trcTitle">Twitter Reach Calculator</h1>
        <p class="trcSub">Calculate your true unique user reach, 2nd-degree network exposure through Retweets/Quotes, and 'For You' feed algorithmic discovery beyond your direct follower count.</p>
    </div>

    <div class="trcCard">
        <div class="trcGridInputs">
            <div class="trcGroup">
                <label class="trcLabel">Total Direct Followers</label>
                <input type="number" id="trcFollowers" class="trcInput" value="6500" min="0">
            </div>

            <div class="trcGroup">
                <label class="trcLabel">Total Retweets / Reposts</label>
                <input type="number" id="trcRetweets" class="trcInput" value="45" min="0">
            </div>

            <div class="trcGroup">
                <label class="trcLabel">Avg Retweeter Follower Count</label>
                <input type="number" id="trcAvgRTFollowers" class="trcInput" value="1200" min="0">
            </div>
        </div>

        <div class="trcHero">
            <div class="trcHeroVal" id="trcTotalReach">60,500</div>
            <div class="trcHeroLbl">Total Estimated Potential Reach (Direct + 2nd-Degree Network)</div>
        </div>

        <div class="trcBreakdownGrid">
            <div class="trcBreakCard">
                <div class="trcBreakVal" id="trcDirectAudience">6,500</div>
                <div class="trcBreakLbl">1st-Degree (Direct Followers)</div>
            </div>
            <div class="trcBreakCard">
                <div class="trcBreakVal" id="trcSecondDegreeAudience">54,000</div>
                <div class="trcBreakLbl">2nd-Degree (Retweeter Networks)</div>
            </div>
            <div class="trcBreakCard">
                <div class="trcBreakVal" id="trcReachMultiplier">9.3x</div>
                <div class="trcBreakLbl">Viral Reach Multiplier</div>
            </div>
        </div>

        <div class="trcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Reach vs. Impressions: What Is the Difference?</h4>
            <ul class="trcGuideList">
                <li><strong>Reach (Unique People):</strong> The total count of individual, unique accounts whose feeds were exposed to your content.</li>
                <li><strong>Impressions (Total Views):</strong> The total number of times your tweet was rendered on a screen (including multiple views by the same person).</li>
                <li><strong>2nd-Degree Network Effect:</strong> Every time someone retweets your post, your potential reach increases by their follower count minus mutual follower overlap (~15%).</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_9759ea37" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Calculate Reach
            </button>
            <button type="button" id="btnResetTool_9759ea37" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const followersInput = document.getElementById('trcFollowers');
    const retweetsInput = document.getElementById('trcRetweets');
    const avgRTFollowersInput = document.getElementById('trcAvgRTFollowers');

    const totalReachEl = document.getElementById('trcTotalReach');
    const directAudienceEl = document.getElementById('trcDirectAudience');
    const secondDegreeEl = document.getElementById('trcSecondDegreeAudience');
    const multiplierEl = document.getElementById('trcReachMultiplier');

    function calculateReach() {
        const followers = Math.max(0, parseInt(followersInput.value) || 0);
        const rts = Math.max(0, parseInt(retweetsInput.value) || 0);
        const avgRTFollowers = Math.max(0, parseInt(avgRTFollowersInput.value) || 0);

        // 2nd degree network with 15% estimated mutual overlap discount
        const rawSecondDegree = rts * avgRTFollowers;
        const netSecondDegree = Math.round(rawSecondDegree * 0.85);

        const totalPotentialReach = followers + netSecondDegree;
        const multiplier = followers > 0 ? (totalPotentialReach / followers).toFixed(1) : '1.0';

        totalReachEl.textContent = totalPotentialReach.toLocaleString();
        directAudienceEl.textContent = followers.toLocaleString();
        secondDegreeEl.textContent = netSecondDegree.toLocaleString();
        multiplierEl.textContent = multiplier + 'x';
    }

    [followersInput, retweetsInput, avgRTFollowersInput].forEach(el => el.addEventListener('input', calculateReach));

    calculateReach();

    const btnSubmit = document.getElementById('btnSubmitTool_9759ea37');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateReach();
        });
    }
    const btnReset = document.getElementById('btnResetTool_9759ea37');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateReach();
        });
    }
});
</script>
@endpush
@endsection
