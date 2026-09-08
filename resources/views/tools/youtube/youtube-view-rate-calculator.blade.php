@extends('layouts.app', ['title' => 'YouTube View Rate Calculator - CTR & Shorts Viewed% Benchmark', 'platforms' => $platforms])

@section('content')
<style>
    .yvrcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yvrcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yvrcBadge {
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
    .yvrcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yvrcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yvrcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Format Tabs */
    .yvrcTabs {
        display: flex;
        gap: 10px;
        margin-bottom: 24px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 12px;
    }
    .yvrcTabBtn {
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
    .yvrcTabBtn.active {
        background: rgba(255,0,0,0.1);
        color: #ff0000;
    }

    .yvrcInputsGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 640px) {
        .yvrcInputsGrid { grid-template-columns: 1fr; }
    }
    .yvrcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yvrcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yvrcInput {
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
    .yvrcInput:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }

    /* Results Showcase */
    .yvrcResultsGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .yvrcResultsGrid { grid-template-columns: 1fr; }
    }
    .yvrcResultCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .yvrcResultMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
    }
    .rateViral { color: #16a34a; }
    .rateGood { color: #2563eb; }
    .rateAvg { color: #d97706; }
    .rateLow { color: #dc2626; }

    .yvrcResultLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .yvrcResultDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Benchmark Progress Bar */
    .yvrcBenchBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 20px;
    }
    .yvrcBenchHeader {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 10px;
    }
    .yvrcBarTrack {
        width: 100%;
        height: 12px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
        margin-bottom: 10px;
    }
    .yvrcBarFill {
        height: 100%;
        width: 50%;
        background: linear-gradient(90deg, #3b82f6 0%, #16a34a 100%);
        border-radius: 99px;
        transition: width 0.3s;
    }
    .yvrcScaleRow {
        display: flex;
        justify-content: space-between;
        font-size: 11.5px;
        color: #64748b;
        font-weight: 600;
    }

    .yvrcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yvrcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yvrcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yvrcWrap">
    <div class="yvrcHeader">
        <div class="yvrcBadge"><i class="fab fa-youtube"></i> YouTube Analytics Rate Calculator</div>
        <h1 class="yvrcTitle">YouTube View Rate Calculator</h1>
        <p class="yvrcSub">Calculate Impressions-to-Views Click-Through Rate (CTR) and YouTube Shorts "Viewed vs. Swiped Away" percentages against platform benchmarks.</p>
    </div>

    <div class="yvrcCard">
        <!-- Tabs -->
        <div class="yvrcTabs">
            <button type="button" class="yvrcTabBtn active" id="tabLongForm" onclick="switchMode('long')">
                <i class="fas fa-video"></i> Long-Form Video (Impression CTR)
            </button>
            <button type="button" class="yvrcTabBtn" id="tabShorts" onclick="switchMode('shorts')">
                <i class="fas fa-mobile-screen"></i> YouTube Shorts (Viewed vs Swiped)
            </button>
        </div>

        <div class="yvrcInputsGrid">
            <div class="yvrcGroup">
                <label class="yvrcLabel" id="label1">Impressions (Thumbnail Exposures)</label>
                <input type="number" id="input1" class="yvrcInput" value="100000" min="1">
            </div>

            <div class="yvrcGroup">
                <label class="yvrcLabel" id="label2">Views (Clicks Generated)</label>
                <input type="number" id="input2" class="yvrcInput" value="7500" min="0">
            </div>
        </div>

        <!-- Calculated Output Dashboard -->
        <div class="yvrcResultsGrid">
            <div class="yvrcResultCard">
                <div class="yvrcResultMain rateGood" id="resRate">7.50%</div>
                <div class="yvrcResultLabel" id="resRateLabel">Click-Through Rate (CTR)</div>
                <div class="yvrcResultDesc" id="resStatus">Great Performance (Top 20% of YouTube)</div>
            </div>

            <div class="yvrcResultCard">
                <div class="yvrcResultMain" style="color: #0f172a;" id="resRatio">1 in 13</div>
                <div class="yvrcResultLabel">Conversion Frequency</div>
                <div class="yvrcResultDesc">1 viewer clicks per 13 impressions</div>
            </div>

            <div class="yvrcResultCard">
                <div class="yvrcResultMain" style="color: #6366f1;" id="resTier">High Tier</div>
                <div class="yvrcResultLabel">Algorithm Classification</div>
                <div class="yvrcResultDesc">Qualifies for browse feed expansion</div>
            </div>
        </div>

        <!-- Benchmark Scale -->
        <div class="yvrcBenchBox">
            <div class="yvrcBenchHeader">
                <span>Performance Compared to YouTube Averages</span>
                <span id="benchTag" style="color: #16a34a; font-weight: 800;">Above Average (4-6% baseline)</span>
            </div>
            <div class="yvrcBarTrack">
                <div class="yvrcBarFill" id="barFill" style="width: 62.5%;"></div>
            </div>
            <div class="yvrcScaleRow" id="scaleLabels">
                <span>0% (Poor)</span>
                <span>4-6% (Average)</span>
                <span>8-10% (Great)</span>
                <span>12%+ (Viral Spike)</span>
            </div>
        </div>

        <div class="yvrcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> Official YouTube Studio Analytics Benchmarks</h4>
            <ul class="yvrcGuideList">
                <li><strong>Long-Form CTR Average (4% - 6%):</strong> Over half of all YouTube videos have an impression CTR between 4% and 6%. Channels with CTRs over 8% with sustained retention experience accelerated algorithmic push.</li>
                <li><strong>Shorts Viewed Target (75%+):</strong> For YouTube Shorts, the key metric is "Viewed vs Swiped Away" in the Shorts feed. Shorts with &gt;75% viewed rates reliably reach wide browse distributions.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input1 = document.getElementById('input1');
    const input2 = document.getElementById('input2');
    const label1 = document.getElementById('label1');
    const label2 = document.getElementById('label2');
    const tabLong = document.getElementById('tabLongForm');
    const tabShorts = document.getElementById('tabShorts');

    const resRate = document.getElementById('resRate');
    const resRateLabel = document.getElementById('resRateLabel');
    const resStatus = document.getElementById('resStatus');
    const resRatio = document.getElementById('resRatio');
    const resTier = document.getElementById('resTier');
    const benchTag = document.getElementById('benchTag');
    const barFill = document.getElementById('barFill');
    const scaleLabels = document.getElementById('scaleLabels');

    let mode = 'long';

    window.switchMode = function(m) {
        mode = m;
        if (mode === 'long') {
            tabLong.classList.add('active');
            tabShorts.classList.remove('active');
            label1.textContent = 'Impressions (Thumbnail Exposures)';
            label2.textContent = 'Views (Clicks Generated)';
            input1.value = 100000;
            input2.value = 7500;
            resRateLabel.textContent = 'Click-Through Rate (CTR)';
            scaleLabels.innerHTML = '<span>0% (Poor)</span><span>4-6% (Average)</span><span>8-10% (Great)</span><span>12%+ (Viral Spike)</span>';
        } else {
            tabShorts.classList.add('active');
            tabLong.classList.remove('active');
            label1.textContent = 'Shown in Shorts Feed (Total Exposures)';
            label2.textContent = 'Viewed (Chose to Watch)';
            input1.value = 50000;
            input2.value = 41000;
            resRateLabel.textContent = 'Viewed vs Swiped Percentage';
            scaleLabels.innerHTML = '<span><50% (High Swipe)</span><span>60-70% (Average)</span><span>75-85% (High Retention)</span><span>90%+ (Viral Loop)</span>';
        }
        calculate();
    };

    function calculate() {
        const val1 = parseFloat(input1.value) || 0;
        const val2 = parseFloat(input2.value) || 0;

        if (val1 <= 0) return;

        const rate = (val2 / val1) * 100;
        resRate.textContent = rate.toFixed(2) + '%';

        const ratioNumber = Math.round(val1 / (val2 || 1));
        resRatio.textContent = `1 in ${ratioNumber}`;

        if (mode === 'long') {
            // Long Form CTR Scale
            const barWidth = Math.min(100, Math.max(5, (rate / 12) * 100));
            barFill.style.width = barWidth + '%';

            if (rate >= 10) {
                resRate.className = 'yvrcResultMain rateViral';
                resStatus.textContent = '🔥 Viral CTR Tier (Top 5% on YouTube)';
                resTier.textContent = 'Viral Surge';
                benchTag.textContent = 'Viral High (>10% CTR)';
                benchTag.style.color = '#16a34a';
            } else if (rate >= 6) {
                resRate.className = 'yvrcResultMain rateGood';
                resStatus.textContent = '🚀 Strong Performance (Top 20%)';
                resTier.textContent = 'High Tier';
                benchTag.textContent = 'Above Average (6-10% CTR)';
                benchTag.style.color = '#2563eb';
            } else if (rate >= 4) {
                resRate.className = 'yvrcResultMain rateAvg';
                resStatus.textContent = '👍 YouTube Average Range';
                resTier.textContent = 'Standard';
                benchTag.textContent = 'Average (4-6% CTR)';
                benchTag.style.color = '#d97706';
            } else {
                resRate.className = 'yvrcResultMain rateLow';
                resStatus.textContent = '⚠️ Low CTR - Optimize Thumbnail & Title';
                resTier.textContent = 'Needs Work';
                benchTag.textContent = 'Below Average (<4% CTR)';
                benchTag.style.color = '#dc2626';
            }
        } else {
            // Shorts Viewed Scale (60-90%)
            const barWidth = Math.min(100, Math.max(5, (rate / 90) * 100));
            barFill.style.width = barWidth + '%';

            if (rate >= 80) {
                resRate.className = 'yvrcResultMain rateViral';
                resStatus.textContent = '👑 Viral Shorts Tier (>80% Viewed)';
                resTier.textContent = 'High Retention';
                benchTag.textContent = 'Elite Shorts (>80%)';
                benchTag.style.color = '#16a34a';
            } else if (rate >= 70) {
                resRate.className = 'yvrcResultMain rateGood';
                resStatus.textContent = '🚀 Solid Viewed Rate';
                resTier.textContent = 'Standard+';
                benchTag.textContent = 'Above Average (70-80%)';
                benchTag.style.color = '#2563eb';
            } else {
                resRate.className = 'yvrcResultMain rateLow';
                resStatus.textContent = '⚠️ High Swipe-Away Rate - Improve First 2s Hook';
                resTier.textContent = 'High Dropoff';
                benchTag.textContent = 'Below Average (<70%)';
                benchTag.style.color = '#dc2626';
            }
        }
    }

    input1.addEventListener('input', calculate);
    input2.addEventListener('input', calculate);

    calculate();
});
</script>
@endpush
@endsection
