@extends('layouts.app', ['title' => 'YouTube CTR Calculator - Click-Through Rate & View Growth Forecaster', 'platforms' => $platforms])

@section('content')
<style>
    .yctrWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yctrHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yctrBadge {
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
    .yctrTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yctrSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yctrCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yctrGridInputs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 640px) {
        .yctrGridInputs { grid-template-columns: 1fr; }
    }
    .yctrGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yctrLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yctrInput {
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
    .yctrInput:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }

    /* Primary Score Highlight */
    .yctrScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .yctrScoreGrid { grid-template-columns: 1fr; }
    }
    .yctrScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .yctrScoreMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
    }
    .rateViral { color: #16a34a; }
    .rateGood { color: #2563eb; }
    .rateAvg { color: #d97706; }
    .rateLow { color: #dc2626; }

    .yctrScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .yctrScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Growth Opportunity Forecaster */
    .yctrForecastBox {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 24px;
    }
    .yctrForecastTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .yctrForecastCards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }
    @media(max-width: 768px) {
        .yctrForecastCards { grid-template-columns: 1fr; }
    }
    .yctrFCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        text-align: center;
    }
    .yctrFVal {
        font-size: 22px;
        font-weight: 900;
        color: #16a34a;
        margin-bottom: 4px;
    }
    .yctrFLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
    }

    .yctrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yctrGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yctrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yctrWrap">
    <div class="yctrHeader">
        <div class="yctrBadge"><i class="fab fa-youtube"></i> Click-Through Rate & View Growth Simulator</div>
        <h1 class="yctrTitle">YouTube CTR Calculator</h1>
        <p class="yctrSub">Measure your YouTube Impression Click-Through Rate and forecast the exact extra views gained by improving your thumbnail CTR by +2% or +4%.</p>
    </div>

    <div class="yctrCard">
        <div class="yctrGridInputs">
            <div class="yctrGroup">
                <label class="yctrLabel">Total Thumbnail Impressions</label>
                <input type="number" id="yctrImpressions" class="yctrInput" value="250000" min="1">
            </div>

            <div class="yctrGroup">
                <label class="yctrLabel">Total Video Views</label>
                <input type="number" id="yctrViews" class="yctrInput" value="16250" min="0">
            </div>
        </div>

        <!-- Calculated Score Dashboard -->
        <div class="yctrScoreGrid">
            <div class="yctrScoreCard">
                <div class="yctrScoreMain rateGood" id="yctrRate">6.50%</div>
                <div class="yctrScoreLabel">Current CTR</div>
                <div class="yctrScoreDesc" id="yctrRateDesc">Strong performance above platform average.</div>
            </div>

            <div class="yctrScoreCard">
                <div class="yctrScoreMain" style="color: #0f172a;" id="yctrFrequency">1 in 15</div>
                <div class="yctrScoreLabel">Click Frequency</div>
                <div class="yctrScoreDesc">1 view for every 15 impressions</div>
            </div>

            <div class="yctrScoreCard">
                <div class="yctrScoreMain" style="color: #16a34a;" id="yctrTier">Above Average</div>
                <div class="yctrScoreLabel">CTR Ranking Tier</div>
                <div class="yctrScoreDesc">Qualifies for Home browse feed</div>
            </div>
        </div>

        <!-- View Growth Forecaster -->
        <div class="yctrForecastBox">
            <div class="yctrForecastTitle"><i class="fas fa-chart-line" style="color: #ff0000;"></i> Thumbnail Optimization View Forecaster</div>
            <div class="yctrForecastCards">
                <div class="yctrFCard">
                    <div class="yctrFVal" id="fVal1">+2,500 Views</div>
                    <div class="yctrFLabel">If CTR Increases by +1% (7.5%)</div>
                </div>

                <div class="yctrFCard">
                    <div class="yctrFVal" id="fVal2">+5,000 Views</div>
                    <div class="yctrFLabel">If CTR Increases by +2% (8.5%)</div>
                </div>

                <div class="yctrFCard">
                    <div class="yctrFVal" id="fVal3">+10,000 Views</div>
                    <div class="yctrFLabel">If CTR Increases by +4% (10.5%)</div>
                </div>
            </div>
        </div>

        <div class="yctrGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> Why Thumbnail CTR is the Primary Growth Multiplier</h4>
            <ul class="yctrGuideList">
                <li><strong>The Exponential Impression Flywheel:</strong> When YouTube tests your video with a sample audience and observes a CTR higher than 8%, the algorithm multiplies impression distribution to wider browse audiences.</li>
                <li><strong>YouTube's Official "Test & Compare" (A/B Testing):</strong> Use YouTube Studio's native Thumbnail Test & Compare feature to test up to 3 thumbnails simultaneously.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_035f4bd7" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-youtube"></i> Calculate Ctr
            </button>
            <button type="button" id="btnResetTool_035f4bd7" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const impInput = document.getElementById('yctrImpressions');
    const viewsInput = document.getElementById('yctrViews');

    const rateEl = document.getElementById('yctrRate');
    const rateDescEl = document.getElementById('yctrRateDesc');
    const freqEl = document.getElementById('yctrFrequency');
    const tierEl = document.getElementById('yctrTier');

    const fVal1 = document.getElementById('fVal1');
    const fVal2 = document.getElementById('fVal2');
    const fVal3 = document.getElementById('fVal3');

    function calculateCTR() {
        const imp = parseFloat(impInput.value) || 0;
        const views = parseFloat(viewsInput.value) || 0;

        if (imp <= 0) return;

        const ctr = (views / imp) * 100;
        rateEl.textContent = ctr.toFixed(2) + '%';

        const freq = Math.round(imp / (views || 1));
        freqEl.textContent = `1 in ${freq}`;

        if (ctr >= 10) {
            rateEl.className = 'yctrScoreMain rateViral';
            rateDescEl.textContent = '🔥 Viral CTR Tier (Top 5% of YouTube).';
            tierEl.textContent = 'Elite (10%+)';
            tierEl.style.color = '#16a34a';
        } else if (ctr >= 6) {
            rateEl.className = 'yctrScoreMain rateGood';
            rateDescEl.textContent = '🚀 Strong performance above platform average.';
            tierEl.textContent = 'Above Average (6-10%)';
            tierEl.style.color = '#2563eb';
        } else if (ctr >= 4) {
            rateEl.className = 'yctrScoreMain rateAvg';
            rateDescEl.textContent = '👍 Standard YouTube average range.';
            tierEl.textContent = 'Average (4-6%)';
            tierEl.style.color = '#d97706';
        } else {
            rateEl.className = 'yctrScoreMain rateLow';
            rateDescEl.textContent = '⚠️ Below average. Redesign thumbnail & test new title.';
            tierEl.textContent = 'Low (<4%)';
            tierEl.style.color = '#dc2626';
        }

        // Forecaster
        const gain1 = Math.round(imp * 0.01);
        const gain2 = Math.round(imp * 0.02);
        const gain4 = Math.round(imp * 0.04);

        fVal1.textContent = `+${gain1.toLocaleString()} Views`;
        fVal2.textContent = `+${gain2.toLocaleString()} Views`;
        fVal3.textContent = `+${gain4.toLocaleString()} Views`;
    }

    impInput.addEventListener('input', calculateCTR);
    viewsInput.addEventListener('input', calculateCTR);

    calculateCTR();

    const btnSubmit = document.getElementById('btnSubmitTool_035f4bd7');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateCTR();
        });
    }
    const btnReset = document.getElementById('btnResetTool_035f4bd7');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateCTR();
        });
    }
});
</script>
@endpush
@endsection
