@extends('layouts.app', ['title' => 'YouTube Earnings Calculator - Video & Channel AdSense Income', 'platforms' => $platforms])

@section('content')
<style>
    .yecWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yecHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yecBadge {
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
    .yecTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yecSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yecCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yecControlsGrid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .yecControlsGrid { grid-template-columns: 1fr; }
    }
    .yecGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yecLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yecInput, .yecSelect {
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
    .yecInput:focus, .yecSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }

    /* Scoreboard */
    .yecScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .yecScoreGrid { grid-template-columns: 1fr; }
    }
    .yecScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .yecScoreMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
        color: #16a34a;
    }
    .yecScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .yecScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Multipliers Breakdown */
    .yecFactorsBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .yecFactorsTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .yecFactorsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    @media(max-width: 768px) {
        .yecFactorsGrid { grid-template-columns: 1fr; }
    }
    .yecFactorCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        text-align: center;
    }
    .yecFactorVal {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .yecFactorLabel {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
    }

    .yecGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yecGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yecGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yecWrap">
    <div class="yecHeader">
        <div class="yecBadge"><i class="fab fa-youtube"></i> Video & Channel Revenue Forecaster</div>
        <h1 class="yecTitle">YouTube Earnings Calculator</h1>
        <p class="yecSub">Calculate accurate YouTube video earnings factoring in video duration (8+ min mid-roll ad multiplier), audience geography (Tier 1 vs. Global), and channel niche.</p>
    </div>

    <div class="yecCard">
        <div class="yecControlsGrid">
            <div class="yecGroup">
                <label class="yecLabel">Total Video Views</label>
                <input type="number" id="yecViews" class="yecInput" value="500000" min="100">
            </div>

            <div class="yecGroup">
                <label class="yecLabel">Video Duration</label>
                <select id="yecDuration" class="yecSelect">
                    <option value="long" selected>8+ Minutes (Mid-Roll Ads)</option>
                    <option value="short">Under 8 Minutes (1 Ad)</option>
                    <option value="shorts">YouTube Shorts (&lt; 60s)</option>
                </select>
            </div>

            <div class="yecGroup">
                <label class="yecLabel">Audience Location</label>
                <select id="yecGeo" class="yecSelect">
                    <option value="1.4" selected>Tier 1 (US, UK, CA, AU)</option>
                    <option value="1.0">Mixed Global Audience</option>
                    <option value="0.5">Tier 2/3 (Developing Mkts)</option>
                </select>
            </div>
        </div>

        <!-- Calculated Score Dashboard -->
        <div class="yecScoreGrid">
            <div class="yecScoreCard">
                <div class="yecScoreMain" id="yecEarnings">$3,850.00</div>
                <div class="yecScoreLabel">Estimated Net Earnings</div>
                <div class="yecScoreDesc" id="yecEarningDesc">Based on 500,000 views with mid-rolls</div>
            </div>

            <div class="yecScoreCard">
                <div class="yecScoreMain" style="color: #2563eb;" id="yecEffectiveRpm">$7.70</div>
                <div class="yecScoreLabel">Effective RPM</div>
                <div class="yecScoreDesc">Revenue per 1,000 views</div>
            </div>

            <div class="yecScoreCard">
                <div class="yecScoreMain" style="color: #0f172a;" id="yecPerView">$0.0077</div>
                <div class="yecScoreLabel">Earnings Per Single View</div>
                <div class="yecScoreDesc">Average net value per playback</div>
            </div>
        </div>

        <!-- Multiplier Factors Breakdown -->
        <div class="yecFactorsBox">
            <div class="yecFactorsTitle"><i class="fas fa-calculator" style="color: #ff0000;"></i> Monetization Impact Multipliers</div>
            <div class="yecFactorsGrid">
                <div class="yecFactorCard">
                    <div class="yecFactorVal" id="factorMidroll">+40% Boost</div>
                    <div class="yecFactorLabel">Mid-Roll Ad Multiplier (8+ min)</div>
                </div>

                <div class="yecFactorCard">
                    <div class="yecFactorVal" id="factorGeo">+40% High CPM</div>
                    <div class="yecFactorLabel">Tier 1 Audience Purchasing Power</div>
                </div>

                <div class="yecFactorCard">
                    <div class="yecFactorVal" id="factorSplit">55% Creator Share</div>
                    <div class="yecFactorLabel">YouTube AdSense Split</div>
                </div>
            </div>
        </div>

        <div class="yecGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> 2 Crucial Factors That Double YouTube Ad Earnings</h4>
            <ul class="yecGuideList">
                <li><strong>The 8-Minute Mid-Roll Rule:</strong> Videos longer than 8 minutes qualify for manual and automatic mid-roll ad placements, typically increasing video RPM by <strong>40% to 80%</strong> compared to short videos.</li>
                <li><strong>Tier-1 Audience Geography:</strong> Advertisers pay 3x to 5x higher CPMs for viewers located in the US, UK, Canada, and Australia due to higher consumer purchasing power.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_2f096e98" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-youtube"></i> Calculate Earnings
            </button>
            <button type="button" id="btnResetTool_2f096e98" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewsInput = document.getElementById('yecViews');
    const durationSelect = document.getElementById('yecDuration');
    const geoSelect = document.getElementById('yecGeo');

    const earningsEl = document.getElementById('yecEarnings');
    const earningDescEl = document.getElementById('yecEarningDesc');
    const effectiveRpmEl = document.getElementById('yecEffectiveRpm');
    const perViewEl = document.getElementById('yecPerView');

    const factorMidroll = document.getElementById('factorMidroll');
    const factorGeo = document.getElementById('factorGeo');

    function calculateEarnings() {
        const views = parseFloat(viewsInput.value) || 0;
        const dur = durationSelect.value;
        const geoMultiplier = parseFloat(geoSelect.value);

        let baseRpm = 4.00;
        if (dur === 'long') {
            baseRpm = 5.50;
            factorMidroll.textContent = '+40% Boost';
            factorMidroll.style.color = '#16a34a';
        } else if (dur === 'short') {
            baseRpm = 3.20;
            factorMidroll.textContent = 'Standard (1 Ad)';
            factorMidroll.style.color = '#64748b';
        } else {
            baseRpm = 0.05;
            factorMidroll.textContent = 'Shorts Revenue Pool';
            factorMidroll.style.color = '#d97706';
        }

        if (geoMultiplier >= 1.4) {
            factorGeo.textContent = '+40% High CPM';
            factorGeo.style.color = '#16a34a';
        } else if (geoMultiplier === 1.0) {
            factorGeo.textContent = 'Global Average';
            factorGeo.style.color = '#64748b';
        } else {
            factorGeo.textContent = '-50% Low CPM';
            factorGeo.style.color = '#dc2626';
        }

        const finalRpm = baseRpm * geoMultiplier;
        const totalEarnings = (views / 1000) * finalRpm;
        const perView = totalEarnings / (views || 1);

        earningsEl.textContent = `$${totalEarnings.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        earningDescEl.textContent = `Based on ${views.toLocaleString()} views with selected parameters`;
        effectiveRpmEl.textContent = `$${finalRpm.toFixed(2)}`;
        perViewEl.textContent = `$${perView.toFixed(4)}`;
    }

    viewsInput.addEventListener('input', calculateEarnings);
    durationSelect.addEventListener('change', calculateEarnings);
    geoSelect.addEventListener('change', calculateEarnings);

    calculateEarnings();

    const btnSubmit = document.getElementById('btnSubmitTool_2f096e98');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateEarnings();
        });
    }
    const btnReset = document.getElementById('btnResetTool_2f096e98');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateEarnings();
        });
    }
});
</script>
@endpush
@endsection
