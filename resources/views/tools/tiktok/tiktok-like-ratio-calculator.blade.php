@extends('layouts.app', ['title' => 'TikTok Like Ratio Calculator - Measure Like-to-View & Engagement Ratios', 'platforms' => $platforms])

@section('content')
<style>
    .lrcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .lrcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .lrcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(244,63,94,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #e11d48;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .lrcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .lrcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .lrcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .lrcGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .lrcGrid { grid-template-columns: 1fr; }
    }
    .lrcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .lrcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .lrcLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .lrcInput {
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
    .lrcInput:focus {
        border-color: #f43f5e;
        box-shadow: 0 0 0 3px rgba(244,63,94,0.15);
    }
    .lrcBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #e11d48 0%, #be123c 50%, #0f172a 100%);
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
    .lrcBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(244,63,94,0.25);
    }

    /* Output Section */
    .lrcResultSection {
        margin-top: 24px;
        display: block;
    }
    .lrcSummaryBanner {
        background: linear-gradient(135deg, #881337 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .lrcSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .lrcSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .lrcSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #fecdd3;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .lrcSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .lrcSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .lrcStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .lrcStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .lrcStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .lrcStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .lrcStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .lrcStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .lrcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .lrcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .lrcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="lrcWrap">
    <div class="lrcHeader">
        <div class="lrcBadge"><i class="fas fa-heart"></i> Engagement Quality Metrics</div>
        <h1 class="lrcTitle">TikTok Like Ratio Calculator</h1>
        <p class="lrcSub">Measure your video and account Like-to-View ratios, compare against official FYP benchmarks, and discover whether your content meets algorithmic promotion thresholds.</p>
    </div>

    <div class="lrcCard">
        <div class="lrcGrid">
            <div class="lrcGroup">
                <label class="lrcLabel">
                    <span><i class="fas fa-eye"></i> Total Views</span>
                </label>
                <input type="number" id="lrcViews" class="lrcInput" placeholder="Views" value="50000" min="1">
            </div>

            <div class="lrcGroup">
                <label class="lrcLabel">
                    <span><i class="fas fa-heart"></i> Total Likes</span>
                </label>
                <input type="number" id="lrcLikes" class="lrcInput" placeholder="Likes" value="5200" min="0">
            </div>

            <div class="lrcGroup">
                <label class="lrcLabel">
                    <span><i class="fas fa-comments"></i> Total Comments</span>
                </label>
                <input type="number" id="lrcComments" class="lrcInput" placeholder="Comments" value="380" min="0">
            </div>

            <div class="lrcGroup">
                <label class="lrcLabel">
                    <span><i class="fas fa-share"></i> Total Shares / Reposts</span>
                </label>
                <input type="number" id="lrcShares" class="lrcInput" placeholder="Shares" value="290" min="0">
            </div>

            <div class="lrcGroup">
                <label class="lrcLabel">
                    <span><i class="fas fa-bookmark"></i> Total Saves / Bookmarks</span>
                </label>
                <input type="number" id="lrcSaves" class="lrcInput" placeholder="Saves" value="640" min="0">
            </div>

            <div class="lrcGroup">
                <label class="lrcLabel">
                    <span><i class="fas fa-users"></i> Account Followers (Optional)</span>
                </label>
                <input type="number" id="lrcFollowers" class="lrcInput" placeholder="Followers" value="25000" min="0">
            </div>
        </div>

        <button id="lrcCalcBtn" class="lrcBtn">
            <i class="fas fa-calculator"></i> Calculate Like Ratio & Algorithm Grade
        </button>

        <div id="lrcResultSection" class="lrcResultSection">
            <div class="lrcSummaryBanner">
                <div class="lrcSummaryItem">
                    <div class="lrcSummaryLabel">Like-to-View Ratio</div>
                    <div id="lrcLikeRatio" class="lrcSummaryValue">10.40%</div>
                    <div id="lrcGradeDesc" class="lrcSummarySub">🌟 Excellent — Exceeds the 10% Golden FYP Benchmark</div>
                </div>

                <div class="lrcSummaryItem">
                    <div class="lrcSummaryLabel">Algorithm Health Tier</div>
                    <div id="lrcTierBadge" class="lrcSummaryValue">Grade A+</div>
                    <div class="lrcSummarySub">High probability of sustained FYP expansion</div>
                </div>
            </div>

            <div class="lrcStatsGrid">
                <div class="lrcStatCard">
                    <div class="lrcStatTitle">Likes per 100 Views</div>
                    <div id="lrcPer100" class="lrcStatVal">10.4 Likes</div>
                    <div class="lrcStatDesc">1 like per 9.6 viewers</div>
                </div>

                <div class="lrcStatCard">
                    <div class="lrcStatTitle">Total Engagement Rate</div>
                    <div id="lrcTotalEng" class="lrcStatVal">13.02%</div>
                    <div class="lrcStatDesc">Likes + Comments + Saves + Shares</div>
                </div>

                <div class="lrcStatCard">
                    <div class="lrcStatTitle">Save-to-Like Ratio</div>
                    <div id="lrcSaveRatio" class="lrcStatVal">12.31%</div>
                    <div class="lrcStatDesc">High value indicator</div>
                </div>

                <div class="lrcStatCard">
                    <div class="lrcStatTitle">Comment-to-Like Ratio</div>
                    <div id="lrcCommentRatio" class="lrcStatVal">7.31%</div>
                    <div class="lrcStatDesc">Discussion depth</div>
                </div>
            </div>

            <div class="lrcGuideBox">
                <h4><i class="fas fa-chart-pie" style="color: #e11d48;"></i> TikTok Like Ratio Benchmark Guide</h4>
                <ul class="lrcGuideList">
                    <li><strong>&gt;10% Like-to-View (Golden Standard):</strong> High-performing content that the algorithm prioritizes for broad, multi-stage FYP distribution.</li>
                    <li><strong>6% - 10% (Good / Healthy):</strong> Solid performance that reliably triggers secondary audience wave pushes.</li>
                    <li><strong>3% - 5% (Average):</strong> Standard reach confined to immediate niche and followers.</li>
                    <li><strong>&lt;3% (Needs Improvement):</strong> Weak engagement signal — review opening hooks, pacing, and emotional payoff.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function calculateLikeRatio() {
        const views = Math.max(1, parseFloat(document.getElementById('lrcViews').value) || 0);
        const likes = parseFloat(document.getElementById('lrcLikes').value) || 0;
        const comments = parseFloat(document.getElementById('lrcComments').value) || 0;
        const shares = parseFloat(document.getElementById('lrcShares').value) || 0;
        const saves = parseFloat(document.getElementById('lrcSaves').value) || 0;

        const likeRatio = (likes / views) * 100;
        const totalEng = ((likes + comments + shares + saves) / views) * 100;
        const per100 = (likes / views) * 100;
        const oneInX = likes > 0 ? (views / likes).toFixed(1) : '0';
        const saveRatio = likes > 0 ? ((saves / likes) * 100) : 0;
        const commentRatio = likes > 0 ? ((comments / likes) * 100) : 0;

        let grade = 'Grade B';
        let desc = 'Good engagement — healthy performance';

        if (likeRatio >= 12) {
            grade = 'Grade A+';
            desc = '🔥 Viral Potential — Substantially exceeds top tier benchmarks';
        } else if (likeRatio >= 8) {
            grade = 'Grade A';
            desc = '🌟 Excellent — Exceeds the 8-10% Golden FYP Benchmark';
        } else if (likeRatio >= 5) {
            grade = 'Grade B';
            desc = '👍 Solid — Meets standard algorithmic threshold';
        } else if (likeRatio >= 3) {
            grade = 'Grade C';
            desc = '⚠️ Average — Narrow audience circulation';
        } else {
            grade = 'Grade D';
            desc = '❌ Low Retention — Hook or content format needs revision';
        }

        document.getElementById('lrcLikeRatio').textContent = likeRatio.toFixed(2) + '%';
        document.getElementById('lrcGradeDesc').textContent = desc;
        document.getElementById('lrcTierBadge').textContent = grade;
        document.getElementById('lrcPer100').textContent = per100.toFixed(1) + ' Likes';
        document.getElementById('lrcPer100').nextElementSibling.textContent = '1 like per ' + oneInX + ' viewers';
        document.getElementById('lrcTotalEng').textContent = totalEng.toFixed(2) + '%';
        document.getElementById('lrcSaveRatio').textContent = saveRatio.toFixed(2) + '%';
        document.getElementById('lrcCommentRatio').textContent = commentRatio.toFixed(2) + '%';
    }

    document.getElementById('lrcCalcBtn').addEventListener('click', calculateLikeRatio);
    calculateLikeRatio();
});
</script>
@endpush
@endsection
