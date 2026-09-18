@extends('layouts.app', ['title' => 'YouTube CPM Calculator - Ad Revenue & RPM Earnings Forecaster', 'platforms' => $platforms])

@section('content')
<style>
    .ycpmWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ycpmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ycpmBadge {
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
    .ycpmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ycpmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ycpmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ycpmGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ycpmGridInputs { grid-template-columns: 1fr; }
    }
    .ycpmGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ycpmLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ycpmInput, .ycpmSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .ycpmInput:focus, .ycpmSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }

    /* Primary Highlights */
    .ycpmScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .ycpmScoreGrid { grid-template-columns: 1fr; }
    }
    .ycpmScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .ycpmScoreMain {
        font-size: 36px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
        color: #16a34a;
    }
    .ycpmScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .ycpmScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Breakdown Dashboard */
    .ycpmTimelineBox {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 24px;
    }
    .ycpmTimelineTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ycpmTimelineGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }
    @media(max-width: 768px) {
        .ycpmTimelineGrid { grid-template-columns: 1fr; }
    }
    .ycpmTCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        text-align: center;
    }
    .ycpmTVal {
        font-size: 22px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .ycpmTLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    .ycpmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ycpmGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ycpmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ycpmWrap">
    <div class="ycpmHeader">
        <div class="ycpmBadge"><i class="fab fa-youtube"></i> AdSense Revenue & Monetization Forecaster</div>
        <h1 class="ycpmTitle">YouTube CPM Calculator</h1>
        <p class="ycpmSub">Calculate estimated AdSense revenue, Advertiser CPM, and Creator RPM (Revenue Per Mille) across major YouTube niche categories.</p>
    </div>

    <div class="ycpmCard">
        <div class="ycpmGridInputs">
            <div class="ycpmGroup">
                <label class="ycpmLabel">Monthly Video Views</label>
                <input type="number" id="ycpmViews" class="ycpmInput" value="100000" min="100">
            </div>

            <div class="ycpmGroup">
                <label class="ycpmLabel">Channel Niche Preset</label>
                <select id="ycpmNiche" class="ycpmSelect">
                    <option value="18" selected>Finance & Crypto ($18 CPM)</option>
                    <option value="12">Tech & AI Software ($12 CPM)</option>
                    <option value="8">Education & Business ($8 CPM)</option>
                    <option value="4">Gaming & Lifestyle ($4 CPM)</option>
                    <option value="3">Vlogs & Entertainment ($3 CPM)</option>
                </select>
            </div>

            <div class="ycpmGroup">
                <label class="ycpmLabel">Estimated CPM ($)</label>
                <input type="number" id="ycpmCustomCpm" class="ycpmInput" value="18.00" step="0.5" min="1">
            </div>
        </div>

        <!-- Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnCalcYcpm" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(239, 68, 68, 0.25); transition: transform 0.15s;">
                <i class="fab fa-youtube"></i> Calculate AdSense Revenue
            </button>
            <button type="button" id="btnResetYcpm" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>

        <!-- Calculated Score Dashboard -->
        <div class="ycpmScoreGrid">
            <div class="ycpmScoreCard">
                <div class="ycpmScoreMain" id="ycpmNetEst">$990.00</div>
                <div class="ycpmScoreLabel">Estimated Monthly Creator Earnings</div>
                <div class="ycpmScoreDesc">Based on 55% YouTube AdSense creator split</div>
            </div>

            <div class="ycpmScoreCard">
                <div class="ycpmScoreMain" style="color: #2563eb;" id="ycpmRpm">$9.90</div>
                <div class="ycpmScoreLabel">Net Creator RPM</div>
                <div class="ycpmScoreDesc">Actual earnings per 1,000 views</div>
            </div>

            <div class="ycpmScoreCard">
                <div class="ycpmScoreMain" style="color: #0f172a;" id="ycpmGrossEst">$1,800.00</div>
                <div class="ycpmScoreLabel">Gross Advertiser Spend</div>
                <div class="ycpmScoreDesc">Total ad revenue generated</div>
            </div>
        </div>

        <!-- Timeline Forecast -->
        <div class="ycpmTimelineBox">
            <div class="ycpmTimelineTitle"><i class="fas fa-money-bill-trend-up" style="color: #16a34a;"></i> Projected Revenue Over Time</div>
            <div class="ycpmTimelineGrid">
                <div class="ycpmTCard">
                    <div class="ycpmTVal" id="ycpmDaily">$33.00</div>
                    <div class="ycpmTLabel">Daily Estimated Earnings</div>
                </div>

                <div class="ycpmTCard">
                    <div class="ycpmTVal" id="ycpmMonthly">$990.00</div>
                    <div class="ycpmTLabel">Monthly Estimated Earnings</div>
                </div>

                <div class="ycpmTCard">
                    <div class="ycpmTVal" id="ycpmYearly" style="color: #16a34a;">$11,880.00</div>
                    <div class="ycpmTLabel">Annual Estimated Earnings</div>
                </div>
            </div>
        </div>

        <div class="ycpmGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> CPM vs. RPM: Understanding How YouTube Pays Creators</h4>
            <ul class="ycpmGuideList">
                <li><strong>CPM (Cost Per Mille):</strong> The cost an advertiser pays YouTube for every 1,000 ad impressions before any platform fees.</li>
                <li><strong>The 55/45 Revenue Split:</strong> YouTube shares <strong>55% of long-form ad revenue</strong> with creators and retains 45%.</li>
                <li><strong>RPM (Revenue Per Mille):</strong> Your take-home pay per 1,000 total video views (including non-monetized views and viewers with ad blockers).</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewsInput = document.getElementById('ycpmViews');
    const nicheSelect = document.getElementById('ycpmNiche');
    const customCpmInput = document.getElementById('ycpmCustomCpm');

    const netEstEl = document.getElementById('ycpmNetEst');
    const rpmEl = document.getElementById('ycpmRpm');
    const grossEstEl = document.getElementById('ycpmGrossEst');
    const dailyEl = document.getElementById('ycpmDaily');
    const monthlyEl = document.getElementById('ycpmMonthly');
    const yearlyEl = document.getElementById('ycpmYearly');

    function calculateCPM() {
        const views = parseFloat(viewsInput.value) || 0;
        const cpm = parseFloat(customCpmInput.value) || 0;

        // Gross spend
        const grossMonthly = (views / 1000) * cpm;
        // Creator gets 55%
        const netMonthly = grossMonthly * 0.55;
        const netRpm = (netMonthly / (views || 1)) * 1000;

        const daily = netMonthly / 30;
        const yearly = netMonthly * 12;

        netEstEl.textContent = `$${netMonthly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        rpmEl.textContent = `$${netRpm.toFixed(2)}`;
        grossEstEl.textContent = `$${grossMonthly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;

        dailyEl.textContent = `$${daily.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        monthlyEl.textContent = `$${netMonthly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        yearlyEl.textContent = `$${yearly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    nicheSelect.addEventListener('change', function() {
        customCpmInput.value = parseFloat(nicheSelect.value).toFixed(2);
        calculateCPM();
    });

    viewsInput.addEventListener('input', calculateCPM);
    customCpmInput.addEventListener('input', calculateCPM);

    const btnCalc = document.getElementById('btnCalcYcpm');
    if (btnCalc) {
        btnCalc.addEventListener('click', calculateCPM);
    }
    const btnReset = document.getElementById('btnResetYcpm');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            viewsInput.value = 100000;
            nicheSelect.value = "18";
            customCpmInput.value = "18.00";
            calculateCPM();
        });
    }

    calculateCPM();
});
</script>
@endpush
@endsection
