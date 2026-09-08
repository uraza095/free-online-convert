@extends('layouts.app', ['title' => 'TikTok Followers Growth Calculator - Project TikTok Follower Growth & Milestones', 'platforms' => $platforms])

@section('content')
<style>
    .fgcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .fgcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .fgcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59,130,246,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .fgcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .fgcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .fgcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .fgcGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .fgcGrid { grid-template-columns: 1fr; }
    }
    .fgcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .fgcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .fgcLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .fgcInput, .fgcSelect {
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
    .fgcInput:focus, .fgcSelect:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    }
    .fgcBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 50%, #0f172a 100%);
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
    .fgcBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(37,99,235,0.25);
    }

    /* Output Section */
    .fgcResultSection {
        margin-top: 24px;
        display: block;
    }
    .fgcSummaryBanner {
        background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .fgcSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .fgcSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .fgcSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #bfdbfe;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .fgcSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .fgcSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    /* Growth Timeline Table */
    .fgcTableCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .fgcTableTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .fgcTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .fgcTable th {
        text-align: left;
        padding: 10px 12px;
        background: #f8fafc;
        color: #64748b;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        border-bottom: 1px solid #e2e8f0;
    }
    .fgcTable td {
        padding: 12px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }
    .fgcTable tr:last-child td {
        border-bottom: none;
    }
    .fgcHighlight {
        font-weight: 800;
        color: #2563eb;
    }

    .fgcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .fgcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .fgcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="fgcWrap">
    <div class="fgcHeader">
        <div class="fgcBadge"><i class="fas fa-chart-line"></i> TikTok Audience Forecast</div>
        <h1 class="fgcTitle">TikTok Followers Growth Calculator</h1>
        <p class="fgcSub">Simulate your account's follower trajectory across 30 days, 90 days, 6 months, and 1 year based on posting frequency, average views, and viewer conversion rates.</p>
    </div>

    <div class="fgcCard">
        <div class="fgcGrid">
            <div class="fgcGroup">
                <label class="fgcLabel">
                    <span><i class="fas fa-users"></i> Current Followers</span>
                </label>
                <input type="number" id="fgcCurrent" class="fgcInput" placeholder="Current followers" value="15000" min="0">
            </div>

            <div class="fgcGroup">
                <label class="fgcLabel">
                    <span><i class="fas fa-eye"></i> Avg Views Per Video</span>
                </label>
                <input type="number" id="fgcViews" class="fgcInput" placeholder="Views/video" value="12000" min="100">
            </div>

            <div class="fgcGroup">
                <label class="fgcLabel">
                    <span><i class="fas fa-video"></i> Videos Posted Per Week</span>
                </label>
                <input type="number" id="fgcVideosPerWeek" class="fgcInput" placeholder="Videos/week" value="5" min="1" max="50">
            </div>

            <div class="fgcGroup">
                <label class="fgcLabel">
                    <span><i class="fas fa-user-plus"></i> View-to-Follower Rate %</span>
                    <small>Avg: 0.5% - 2.5%</small>
                </label>
                <input type="number" id="fgcConversion" class="fgcInput" placeholder="Follow rate %" value="1.2" step="0.1" min="0.1" max="10">
            </div>

            <div class="fgcGroup">
                <label class="fgcLabel">
                    <span><i class="fas fa-fire"></i> Viral Videos Expected (Per Month)</span>
                    <small>5x - 10x normal views</small>
                </label>
                <input type="number" id="fgcViralCount" class="fgcInput" placeholder="Viral hits/mo" value="1" min="0">
            </div>

            <div class="fgcGroup">
                <label class="fgcLabel">
                    <span><i class="fas fa-arrow-trend-up"></i> Growth Acceleration Mode</span>
                </label>
                <select id="fgcAcceleration" class="fgcSelect">
                    <option value="linear">Linear (Constant pace)</option>
                    <option value="compound" selected>Compound (Algorithm momentum +5%/mo)</option>
                    <option value="aggressive">Aggressive (High viral compounding +10%/mo)</option>
                </select>
            </div>
        </div>

        <button id="fgcCalcBtn" class="fgcBtn">
            <i class="fas fa-calculator"></i> Calculate TikTok Follower Growth Trajectory
        </button>

        <div id="fgcResultSection" class="fgcResultSection">
            <div class="fgcSummaryBanner">
                <div class="fgcSummaryItem">
                    <div class="fgcSummaryLabel">Projected 90-Day Total</div>
                    <div id="fgcBanner90" class="fgcSummaryValue">25,800</div>
                    <div class="fgcSummarySub">Net gain: +10,800 followers</div>
                </div>

                <div class="fgcSummaryItem">
                    <div class="fgcSummaryLabel">Projected 1-Year Total</div>
                    <div id="fgcBanner365" class="fgcSummaryValue">74,200</div>
                    <div class="fgcSummarySub">Net gain: +59,200 followers</div>
                </div>
            </div>

            <div class="fgcTableCard">
                <div class="fgcTableTitle"><i class="fas fa-calendar-check" style="color: #2563eb;"></i> Follower Growth Timeline & Milestone Breakdown</div>
                <table class="fgcTable">
                    <thead>
                        <tr>
                            <th>Timeframe</th>
                            <th>Total Followers</th>
                            <th>Net Followers Gained</th>
                            <th>Total Videos Posted</th>
                            <th>Estimated Total Views</th>
                        </tr>
                    </thead>
                    <tbody id="fgcTableBody">
                        <!-- Filled by JS -->
                    </tbody>
                </table>
            </div>

            <div class="fgcGuideBox">
                <h4><i class="fas fa-bolt" style="color: #2563eb;"></i> Proven Habits to Accelerate Follower Conversion</h4>
                <ul class="fgcGuideList">
                    <li><strong>Add a compelling Reason-to-Follow CTA:</strong> Don't just say "follow for more" — tell viewers exactly what future value they will unlock (e.g. <em>"Follow for part 2 where I test the results"</em>).</li>
                    <li><strong>Maintain 4–7 posts weekly consistency:</strong> The TikTok algorithm compounds distribution momentum when creators post consistently across active weekday peak hours.</li>
                    <li><strong>Create multi-part content series:</strong> Playlists and pinned episodic series drive up to 3x higher follow conversion than isolated standalone posts.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function calculateGrowth() {
        const currentFollowers = Math.max(0, parseFloat(document.getElementById('fgcCurrent').value) || 0);
        const avgViews = Math.max(10, parseFloat(document.getElementById('fgcViews').value) || 0);
        const videosPerWeek = Math.max(1, parseFloat(document.getElementById('fgcVideosPerWeek').value) || 1);
        const followRate = (parseFloat(document.getElementById('fgcConversion').value) || 0) / 100;
        const viralCountMonthly = parseFloat(document.getElementById('fgcViralCount').value) || 0;
        const mode = document.getElementById('fgcAcceleration').value;

        // Base monthly calculations
        const videosPerMonth = (videosPerWeek / 7) * 30.4;
        const normalVideos = Math.max(0, videosPerMonth - viralCountMonthly);
        const viralViewsPerVideo = avgViews * 6; // average viral hit gives 6x views

        const monthlyNormalViews = normalVideos * avgViews;
        const monthlyViralViews = viralCountMonthly * viralViewsPerVideo;
        const baseMonthlyViews = monthlyNormalViews + monthlyViralViews;

        const baseMonthlyGained = baseMonthlyViews * followRate;

        // Monthly compounding factor
        let compRate = 0.0;
        if (mode === 'compound') compRate = 0.05;
        if (mode === 'aggressive') compRate = 0.10;

        const intervals = [
            { label: '30 Days (1 Month)', months: 1, days: 30 },
            { label: '60 Days (2 Months)', months: 2, days: 60 },
            { label: '90 Days (3 Months)', months: 3, days: 90 },
            { label: '180 Days (6 Months)', months: 6, days: 180 },
            { label: '365 Days (1 Year)', months: 12, days: 365 }
        ];

        let tbodyHtml = '';
        let totalAt90 = 0;
        let gainAt90 = 0;
        let totalAt365 = 0;
        let gainAt365 = 0;

        intervals.forEach(inv => {
            let totalGained = 0;
            let totalViews = 0;

            for (let m = 1; m <= inv.months; m++) {
                const multiplier = Math.pow(1 + compRate, m - 1);
                totalGained += baseMonthlyGained * multiplier;
                totalViews += baseMonthlyViews * multiplier;
            }

            const projectedTotal = Math.round(currentFollowers + totalGained);
            const netGained = Math.round(totalGained);
            const totalVideos = Math.round((videosPerWeek / 7) * inv.days);

            if (inv.days === 90) {
                totalAt90 = projectedTotal;
                gainAt90 = netGained;
            }
            if (inv.days === 365) {
                totalAt365 = projectedTotal;
                gainAt365 = netGained;
            }

            tbodyHtml += `
                <tr>
                    <td><strong>${inv.label}</strong></td>
                    <td class="fgcHighlight">${projectedTotal.toLocaleString()}</td>
                    <td>+${netGained.toLocaleString()}</td>
                    <td>${totalVideos.toLocaleString()} videos</td>
                    <td>${Math.round(totalViews).toLocaleString()} views</td>
                </tr>
            `;
        });

        document.getElementById('fgcTableBody').innerHTML = tbodyHtml;
        document.getElementById('fgcBanner90').textContent = totalAt90.toLocaleString();
        document.getElementById('fgcBanner90').nextElementSibling.textContent = 'Net gain: +' + gainAt90.toLocaleString() + ' followers';
        document.getElementById('fgcBanner365').textContent = totalAt365.toLocaleString();
        document.getElementById('fgcBanner365').nextElementSibling.textContent = 'Net gain: +' + gainAt365.toLocaleString() + ' followers';
    }

    document.getElementById('fgcCalcBtn').addEventListener('click', calculateGrowth);
    calculateGrowth();
});
</script>
@endpush
@endsection
