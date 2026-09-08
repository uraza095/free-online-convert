@extends('layouts.app', ['title' => 'TikTok Affiliate Earnings Calculator - TikTok Shop & Affiliate Commission Calculator', 'platforms' => $platforms])

@section('content')
<style>
    .aeWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .aeHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .aeBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16,185,129,0.12) 0%, rgba(0,242,234,0.12) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .aeTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .aeSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .aeCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }
    .aeGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .aeGrid { grid-template-columns: 1fr; }
    }
    .aeGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .aeLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .aeLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .aeInput, .aeSelect {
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
    .aeInput:focus, .aeSelect:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.1);
    }
    .aeBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #059669 0%, #047857 50%, #0f172a 100%);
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
    .aeBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16,185,129,0.25);
    }

    /* Output Section */
    .aeResultSection {
        margin-top: 24px;
        display: block;
    }
    .aeSummaryBanner {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .aeSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .aeSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .aeSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #a7f3d0;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .aeSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .aeSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .aeStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .aeStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .aeStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .aeStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .aeStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .aeStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .aeGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .aeGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .aeGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="aeWrap">
    <div class="aeHeader">
        <div class="aeBadge"><i class="fas fa-bag-shopping"></i> TikTok Shop & Affiliate Tool</div>
        <h1 class="aeTitle">TikTok Affiliate Earnings Calculator</h1>
        <p class="aeSub">Estimate your potential TikTok Shop commission income and Gross Merchandise Value (GMV) based on views, click-through rates, product prices, and commission percentages.</p>
    </div>

    <div class="aeCard">
        <div class="aeGrid">
            <div class="aeGroup">
                <label class="aeLabel">
                    <span><i class="fas fa-eye"></i> Monthly Video Views</span>
                </label>
                <input type="number" id="aeViews" class="aeInput" placeholder="Total views" value="100000" min="1000">
            </div>

            <div class="aeGroup">
                <label class="aeLabel">
                    <span><i class="fas fa-arrow-pointer"></i> Product Link CTR %</span>
                    <small>Avg: 1.5% - 4%</small>
                </label>
                <input type="number" id="aeCtr" class="aeInput" placeholder="Click-through rate" value="2.5" step="0.1" min="0.1" max="50">
            </div>

            <div class="aeGroup">
                <label class="aeLabel">
                    <span><i class="fas fa-cart-shopping"></i> Conversion Rate %</span>
                    <small>Avg: 2% - 5%</small>
                </label>
                <input type="number" id="aeConversion" class="aeInput" placeholder="Buyer conversion rate" value="3.0" step="0.1" min="0.1" max="50">
            </div>

            <div class="aeGroup">
                <label class="aeLabel">
                    <span><i class="fas fa-tag"></i> Average Product Price ($)</span>
                </label>
                <input type="number" id="aePrice" class="aeInput" placeholder="Avg price" value="28" min="1">
            </div>

            <div class="aeGroup">
                <label class="aeLabel">
                    <span><i class="fas fa-percent"></i> Commission Rate %</span>
                    <small>Avg: 10% - 20%</small>
                </label>
                <input type="number" id="aeCommission" class="aeInput" placeholder="Commission %" value="15" min="1" max="100">
            </div>

            <div class="aeGroup">
                <label class="aeLabel">
                    <span><i class="fas fa-video"></i> Videos per Month</span>
                </label>
                <input type="number" id="aeVideos" class="aeInput" placeholder="Monthly videos" value="15" min="1">
            </div>
        </div>

        <button id="aeCalcBtn" class="aeBtn">
            <i class="fas fa-calculator"></i> Calculate TikTok Affiliate Revenue
        </button>

        <div id="aeResultSection" class="aeResultSection">
            <div class="aeSummaryBanner">
                <div class="aeSummaryItem">
                    <div class="aeSummaryLabel">Estimated Monthly Earnings</div>
                    <div id="aeMonthlyEarnings" class="aeSummaryValue">$315.00</div>
                    <div class="aeSummarySub">Net creator affiliate payout</div>
                </div>

                <div class="aeSummaryItem">
                    <div class="aeSummaryLabel">Generated Monthly GMV</div>
                    <div id="aeMonthlyGmv" class="aeSummaryValue">$2,100.00</div>
                    <div class="aeSummarySub">Gross Merchandise Volume sold</div>
                </div>
            </div>

            <div class="aeStatsGrid">
                <div class="aeStatCard">
                    <div class="aeStatTitle">Monthly Orders</div>
                    <div id="aeTotalOrders" class="aeStatVal">75</div>
                    <div class="aeStatDesc">Total sales made</div>
                </div>

                <div class="aeStatCard">
                    <div class="aeStatTitle">Earnings Per Video</div>
                    <div id="aePerVideo" class="aeStatVal">$21.00</div>
                    <div class="aeStatDesc">Avg payout per post</div>
                </div>

                <div class="aeStatCard">
                    <div class="aeStatTitle">RPM (Revenue / 1k Views)</div>
                    <div id="aeRpm" class="aeStatVal">$3.15</div>
                    <div class="aeStatDesc">Affiliate effective RPM</div>
                </div>

                <div class="aeStatCard">
                    <div class="aeStatTitle">Annual Projected</div>
                    <div id="aeAnnualEarnings" class="aeStatVal">$3,780.00</div>
                    <div class="aeStatDesc">12-month projection</div>
                </div>
            </div>

            <div class="aeGuideBox">
                <h4><i class="fas fa-chart-line" style="color: #059669;"></i> Tips to Scale Your TikTok Shop Affiliate Commissions</h4>
                <ul class="aeGuideList">
                    <li><strong>Showcase products in the first 2 seconds:</strong> High converting videos highlight problem-solving product demonstrations or surprising unboxings right in the hook.</li>
                    <li><strong>Pick trending products with &gt;15% commission:</strong> Target products featured on the TikTok Shop Creator Marketplace with established high GMV and positive reviews.</li>
                    <li><strong>Use native TikTok showcase links:</strong> Always pin the yellow product anchor tag clearly and remind viewers to check the basket icon in your video.</li>
                    <li><strong>Create authentic testimonial content:</strong> Direct product reviews and real user transformations convert 3x higher than static product slides.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function calculateAffiliate() {
        const views = parseFloat(document.getElementById('aeViews').value) || 0;
        const ctr = (parseFloat(document.getElementById('aeCtr').value) || 0) / 100;
        const convRate = (parseFloat(document.getElementById('aeConversion').value) || 0) / 100;
        const price = parseFloat(document.getElementById('aePrice').value) || 0;
        const commRate = (parseFloat(document.getElementById('aeCommission').value) || 0) / 100;
        const videos = Math.max(1, parseFloat(document.getElementById('aeVideos').value) || 1);

        const totalClicks = views * ctr;
        const totalOrders = Math.round(totalClicks * convRate);
        const gmv = totalOrders * price;
        const monthlyEarnings = gmv * commRate;
        const perVideo = monthlyEarnings / videos;
        const rpm = views > 0 ? (monthlyEarnings / (views / 1000)) : 0;
        const annual = monthlyEarnings * 12;

        const fmt = (num) => '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('aeMonthlyEarnings').textContent = fmt(monthlyEarnings);
        document.getElementById('aeMonthlyGmv').textContent = fmt(gmv);
        document.getElementById('aeTotalOrders').textContent = totalOrders.toLocaleString();
        document.getElementById('aePerVideo').textContent = fmt(perVideo);
        document.getElementById('aeRpm').textContent = fmt(rpm);
        document.getElementById('aeAnnualEarnings').textContent = fmt(annual);
    }

    document.getElementById('aeCalcBtn').addEventListener('click', calculateAffiliate);
    calculateAffiliate();
});
</script>
@endpush
@endsection
