@extends('layouts.app', ['title' => 'Twitter (X) Impressions Calculator - Organic Reach & Monthly View Forecaster', 'platforms' => $platforms])

@section('content')
<style>
    .ticWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ticHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ticBadge {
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
    .ticTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ticSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ticCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ticGridInputs {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .ticGridInputs { grid-template-columns: 1fr 1fr; }
    }
    .ticGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ticLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ticInput {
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
    .ticInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .ticHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .ticHeroVal {
        font-size: 48px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .ticHeroLbl {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Breakdown Grid */
    .ticBreakdownGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }
    @media(max-width: 768px) {
        .ticBreakdownGrid { grid-template-columns: 1fr; }
    }
    .ticBreakCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .ticBreakVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .ticBreakLbl {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .ticGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ticGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ticGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ticWrap">
    <div class="ticHeader">
        <div class="ticBadge"><i class="fab fa-x-twitter"></i> Organic Reach & Impression Estimator</div>
        <h1 class="ticTitle">Twitter Impressions Calculator</h1>
        <p class="ticSub">Calculate your estimated 30-day organic impressions on Twitter/X based on tweet frequency, thread virality, and high-value replies.</p>
    </div>

    <div class="ticCard">
        <div class="ticGridInputs">
            <div class="ticGroup">
                <label class="ticLabel">Total Followers</label>
                <input type="number" id="ticFollowers" class="ticInput" value="5000" min="0">
            </div>

            <div class="ticGroup">
                <label class="ticLabel">Tweets Per Day</label>
                <input type="number" id="ticTweetsDay" class="ticInput" value="3" min="0">
            </div>

            <div class="ticGroup">
                <label class="ticLabel">Threads Per Week</label>
                <input type="number" id="ticThreadsWk" class="ticInput" value="1" min="0">
            </div>

            <div class="ticGroup">
                <label class="ticLabel">Replies Per Day</label>
                <input type="number" id="ticRepliesDay" class="ticInput" value="10" min="0">
            </div>
        </div>

        <div class="ticHero">
            <div class="ticHeroVal" id="ticTotalMonthly">187,500</div>
            <div class="ticHeroLbl">Estimated Total Monthly Impressions (30 Days)</div>
        </div>

        <div class="ticBreakdownGrid">
            <div class="ticBreakCard">
                <div class="ticBreakVal" id="ticSingleTweetImp">67,500</div>
                <div class="ticBreakLbl">From Daily Single Tweets</div>
            </div>
            <div class="ticBreakCard">
                <div class="ticBreakVal" id="ticThreadImp">75,000</div>
                <div class="ticBreakLbl">From Weekly Threads (High Virality)</div>
            </div>
            <div class="ticBreakCard">
                <div class="ticBreakVal" id="ticReplyImp">45,000</div>
                <div class="ticBreakLbl">From Strategic Replies</div>
            </div>
        </div>

        <div class="ticGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> How to 3x Your Impressions on Twitter/X</h4>
            <ul class="ticGuideList">
                <li><strong>Threads Generate 5x–10x More Impressions:</strong> A single standalone tweet reaches ~15% of your follower base organically. A multi-tweet thread with high retweets routinely achieves 300%–800% of your follower count in impressions.</li>
                <li><strong>The Reply Growth Hack:</strong> Replying with genuine value under top accounts (100k+ followers) within 10 minutes of their post yields an average of 150–500 impressions per reply without needing your own audience.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_39b02e27" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Calculate Impressions
            </button>
            <button type="button" id="btnResetTool_39b02e27" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const followersInput = document.getElementById('ticFollowers');
    const tweetsDayInput = document.getElementById('ticTweetsDay');
    const threadsWkInput = document.getElementById('ticThreadsWk');
    const repliesDayInput = document.getElementById('ticRepliesDay');

    const totalMonthlyEl = document.getElementById('ticTotalMonthly');
    const singleTweetImpEl = document.getElementById('ticSingleTweetImp');
    const threadImpEl = document.getElementById('ticThreadImp');
    const replyImpEl = document.getElementById('ticReplyImp');

    function calculateImpressions() {
        const f = Math.max(0, parseInt(followersInput.value) || 0);
        const tpd = Math.max(0, parseFloat(tweetsDayInput.value) || 0);
        const tpw = Math.max(0, parseFloat(threadsWkInput.value) || 0);
        const rpd = Math.max(0, parseFloat(repliesDayInput.value) || 0);

        // Average baseline view per single tweet: ~15% of followers + minimum 50 base reach
        const avgTweetReach = Math.max(50, Math.round(f * 0.15));
        const monthlyTweetImp = Math.round(tpd * 30 * avgTweetReach);

        // Threads average 3.5x to 5x standard reach
        const avgThreadReach = Math.max(250, Math.round(f * 0.75));
        const monthlyThreadImp = Math.round(tpw * 4.3 * avgThreadReach);

        // Replies to other accounts average ~150 views each
        const avgReplyReach = 150;
        const monthlyReplyImp = Math.round(rpd * 30 * avgReplyReach);

        const totalMonthly = monthlyTweetImp + monthlyThreadImp + monthlyReplyImp;

        totalMonthlyEl.textContent = totalMonthly.toLocaleString();
        singleTweetImpEl.textContent = monthlyTweetImp.toLocaleString();
        threadImpEl.textContent = monthlyThreadImp.toLocaleString();
        replyImpEl.textContent = monthlyReplyImp.toLocaleString();
    }

    [followersInput, tweetsDayInput, threadsWkInput, repliesDayInput].forEach(el => el.addEventListener('input', calculateImpressions));

    calculateImpressions();

    const btnSubmit = document.getElementById('btnSubmitTool_39b02e27');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateImpressions();
        });
    }
    const btnReset = document.getElementById('btnResetTool_39b02e27');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateImpressions();
        });
    }
});
</script>
@endpush
@endsection
