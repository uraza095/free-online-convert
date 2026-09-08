@extends('layouts.app', ['title' => 'YouTube RPM Calculator - Actual Creator Earnings Per 1,000 Views', 'platforms' => $platforms])

@section('content')
<style>
    .yrpmWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yrpmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yrpmBadge {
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
    .yrpmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yrpmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yrpmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .yrpmTabs {
        display: flex;
        gap: 10px;
        margin-bottom: 24px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 12px;
    }
    .yrpmTabBtn {
        background: transparent;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #64748b;
        cursor: pointer;
        transition: all 0.15s;
    }
    .yrpmTabBtn.active {
        background: rgba(255,0,0,0.1);
        color: #ff0000;
    }

    .yrpmGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .yrpmGridInputs { grid-template-columns: 1fr; }
    }
    .yrpmGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yrpmLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yrpmInput, .yrpmSelect {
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
    .yrpmInput:focus, .yrpmSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }

    /* Primary Highlights */
    .yrpmScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .yrpmScoreGrid { grid-template-columns: 1fr; }
    }
    .yrpmScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .yrpmScoreMain {
        font-size: 36px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
        color: #16a34a;
    }
    .yrpmScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .yrpmScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Breakdown Timeline */
    .yrpmTimelineBox {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 24px;
    }
    .yrpmTimelineTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .yrpmTimelineGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }
    @media(max-width: 768px) {
        .yrpmTimelineGrid { grid-template-columns: 1fr; }
    }
    .yrpmTCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        text-align: center;
    }
    .yrpmTVal {
        font-size: 22px;
        font-weight: 900;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .yrpmTLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    .yrpmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yrpmGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yrpmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yrpmWrap">
    <div class="yrpmHeader">
        <div class="yrpmBadge"><i class="fab fa-youtube"></i> Net Take-Home RPM Forecaster</div>
        <h1 class="yrpmTitle">YouTube RPM Calculator</h1>
        <p class="yrpmSub">Calculate your true net creator earnings per 1,000 views (RPM) across Long-Form Videos and YouTube Shorts including memberships and Super Chats.</p>
    </div>

    <div class="yrpmCard">
        <!-- Tabs -->
        <div class="yrpmTabs">
            <button type="button" class="yrpmTabBtn active" id="tabRpmLong" onclick="switchRpmMode('long')">
                <i class="fas fa-video"></i> Long-Form Video RPM ($2 - $15+)
            </button>
            <button type="button" class="yrpmTabBtn" id="tabRpmShorts" onclick="switchRpmMode('shorts')">
                <i class="fas fa-mobile-screen"></i> YouTube Shorts RPM ($0.03 - $0.08)
            </button>
        </div>

        <div class="yrpmGridInputs">
            <div class="yrpmGroup">
                <label class="yrpmLabel">Monthly Total Views</label>
                <input type="number" id="yrpmViews" class="yrpmInput" value="150000" min="100">
            </div>

            <div class="yrpmGroup">
                <label class="yrpmLabel" id="yrpmPresetLabel">Niche RPM Preset</label>
                <select id="yrpmNiche" class="yrpmSelect">
                    <option value="9.50" selected>Finance & Investing ($9.50 RPM)</option>
                    <option value="6.50">Software & Tech ($6.50 RPM)</option>
                    <option value="4.20">Education & How-To ($4.20 RPM)</option>
                    <option value="2.10">Gaming & Entertainment ($2.10 RPM)</option>
                    <option value="1.50">Vlogs & Lifestyle ($1.50 RPM)</option>
                </select>
            </div>

            <div class="yrpmGroup">
                <label class="yrpmLabel">Custom Net RPM ($)</label>
                <input type="number" id="yrpmCustomVal" class="yrpmInput" value="9.50" step="0.10" min="0.01">
            </div>
        </div>

        <!-- Calculated Score Dashboard -->
        <div class="yrpmScoreGrid">
            <div class="yrpmScoreCard">
                <div class="yrpmScoreMain" id="yrpmMonthlyTotal">$1,425.00</div>
                <div class="yrpmScoreLabel">Estimated Monthly Net Payout</div>
                <div class="yrpmScoreDesc">Direct creator deposit after all YouTube splits</div>
            </div>

            <div class="yrpmScoreCard">
                <div class="yrpmScoreMain" style="color: #2563eb;" id="yrpmPerK">$9.50</div>
                <div class="yrpmScoreLabel">Revenue Per 1,000 Views</div>
                <div class="yrpmScoreDesc" id="yrpmPerKDesc">High monetized value per thousand</div>
            </div>

            <div class="yrpmScoreCard">
                <div class="yrpmScoreMain" style="color: #0f172a;" id="yrpmPer10k">$95.00</div>
                <div class="yrpmScoreLabel">Revenue Per 10,000 Views</div>
                <div class="yrpmScoreDesc">Standard milestone benchmark</div>
            </div>
        </div>

        <!-- Timeline Forecast -->
        <div class="yrpmTimelineBox">
            <div class="yrpmTimelineTitle"><i class="fas fa-chart-line" style="color: #16a34a;"></i> Projected Net Creator Revenue</div>
            <div class="yrpmTimelineGrid">
                <div class="yrpmTCard">
                    <div class="yrpmTVal" id="yrpmDaily">$47.50</div>
                    <div class="yrpmTLabel">Daily Net Revenue</div>
                </div>

                <div class="yrpmTCard">
                    <div class="yrpmTVal" id="yrpmMonthly">$1,425.00</div>
                    <div class="yrpmTLabel">Monthly Net Revenue</div>
                </div>

                <div class="yrpmTCard">
                    <div class="yrpmTVal" id="yrpmYearly" style="color: #16a34a;">$17,100.00</div>
                    <div class="yrpmTLabel">Annual Net Revenue</div>
                </div>
            </div>
        </div>

        <div class="yrpmGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> Why RPM is the Most Important Metric in YouTube Studio</h4>
            <ul class="yrpmGuideList">
                <li><strong>All-Inclusive Revenue:</strong> Unlike CPM which only counts ad impressions, RPM accounts for all views—including non-monetized views, Channel Memberships, Super Chats, and YouTube Premium revenue splits.</li>
                <li><strong>Shorts vs. Long-Form Dynamics:</strong> YouTube Shorts generate higher total view counts but average $0.03 to $0.08 RPM, while long-form videos with mid-roll ads average $2.00 to $15.00+ RPM.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewsInput = document.getElementById('yrpmViews');
    const nicheSelect = document.getElementById('yrpmNiche');
    const customValInput = document.getElementById('yrpmCustomVal');
    const tabLong = document.getElementById('tabRpmLong');
    const tabShorts = document.getElementById('tabRpmShorts');

    const monthlyTotalEl = document.getElementById('yrpmMonthlyTotal');
    const perKEl = document.getElementById('yrpmPerK');
    const per10kEl = document.getElementById('yrpmPer10k');
    const dailyEl = document.getElementById('yrpmDaily');
    const monthlyEl = document.getElementById('yrpmMonthly');
    const yearlyEl = document.getElementById('yrpmYearly');

    let mode = 'long';

    window.switchRpmMode = function(m) {
        mode = m;
        if (mode === 'long') {
            tabLong.classList.add('active');
            tabShorts.classList.remove('active');
            nicheSelect.innerHTML = `
                <option value="9.50" selected>Finance & Investing ($9.50 RPM)</option>
                <option value="6.50">Software & Tech ($6.50 RPM)</option>
                <option value="4.20">Education & How-To ($4.20 RPM)</option>
                <option value="2.10">Gaming & Entertainment ($2.10 RPM)</option>
                <option value="1.50">Vlogs & Lifestyle ($1.50 RPM)</option>
            `;
            viewsInput.value = 150000;
            customValInput.value = "9.50";
        } else {
            tabShorts.classList.add('active');
            tabLong.classList.remove('active');
            nicheSelect.innerHTML = `
                <option value="0.06" selected>High-Tier Shorts ($0.06 RPM)</option>
                <option value="0.04">Average Shorts ($0.04 RPM)</option>
                <option value="0.02">Low-Tier Shorts ($0.02 RPM)</option>
            `;
            viewsInput.value = 2000000;
            customValInput.value = "0.06";
        }
        calculateRPM();
    };

    function calculateRPM() {
        const views = parseFloat(viewsInput.value) || 0;
        const rpm = parseFloat(customValInput.value) || 0;

        const monthly = (views / 1000) * rpm;
        const daily = monthly / 30;
        const yearly = monthly * 12;
        const per10k = rpm * 10;

        monthlyTotalEl.textContent = `$${monthly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        perKEl.textContent = `$${rpm.toFixed(2)}`;
        per10kEl.textContent = `$${per10k.toFixed(2)}`;

        dailyEl.textContent = `$${daily.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        monthlyEl.textContent = `$${monthly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        yearlyEl.textContent = `$${yearly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
    }

    nicheSelect.addEventListener('change', function() {
        customValInput.value = parseFloat(nicheSelect.value).toFixed(2);
        calculateRPM();
    });

    viewsInput.addEventListener('input', calculateRPM);
    customValInput.addEventListener('input', calculateRPM);

    calculateRPM();
});
</script>
@endpush
@endsection
