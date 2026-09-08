@extends('layouts.app', ['title' => 'Instagram RPM Calculator - Revenue Per Mille Creator Earnings', 'platforms' => $platforms])

@section('content')
<style>
    .irpmWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .irpmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .irpmBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16,185,129,0.12) 0%, rgba(131,58,180,0.12) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .irpmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .irpmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .irpmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .irpmLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .irpmLayout { grid-template-columns: 1fr; }
    }

    /* Calculation Target Mode Tabs */
    .irpmTabs {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
    }
    .irpmTab {
        padding: 8px 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .irpmTab.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
    }

    .irpmGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .irpmGrid { grid-template-columns: 1fr; }
    }
    .irpmGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .irpmLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .irpmInput, .irpmSelect {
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
    .irpmInput:focus, .irpmSelect:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
    }

    /* Result Box */
    .irpmResultBox {
        background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .irpmResultHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #a7f3d0;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .irpmBigVal {
        font-size: 42px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .irpmStatsList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.15);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .irpmStatRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .irpmStatLabel {
        color: #cbd5e1;
    }
    .irpmStatVal {
        font-weight: 800;
        color: #ffffff;
    }
    .irpmStatusBadge {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Niche RPM Benchmarks */
    .irpmBenchmarkGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .irpmBenchmarkGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .irpmBenchCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .irpmBenchCard:hover {
        background: #ffffff;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(16,185,129,0.1);
    }
    .irpmBenchIcon {
        font-size: 18px;
        color: #059669;
        margin-bottom: 4px;
    }
    .irpmBenchTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .irpmBenchVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .irpmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .irpmGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .irpmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="irpmWrap">
    <div class="irpmHeader">
        <div class="irpmBadge"><i class="fas fa-coins"></i> Net Creator Revenue Per 1,000 Views</div>
        <h1 class="irpmTitle">Instagram RPM Calculator</h1>
        <p class="irpmSub">Calculate your true Revenue Per Mille (RPM) on Instagram Reels, Creator Bonus programs, and affiliate traffic to measure net income per 1,000 impressions.</p>
    </div>

    <div class="irpmCard">
        <div class="irpmTabs">
            <button class="irpmTab active" data-solve="rpm">Calculate RPM Rate</button>
            <button class="irpmTab" data-solve="revenue">Calculate Total Revenue</button>
            <button class="irpmTab" data-solve="views">Calculate Required Views</button>
        </div>

        <div class="irpmLayout">
            <div>
                <div class="irpmGrid">
                    <div class="irpmGroup" id="rpmGroupRevenue">
                        <label class="irpmLabel" id="rpmLabelRevenue">Total Net Revenue Earned ($)</label>
                        <input type="number" id="rpmInputRevenue" class="irpmInput" placeholder="e.g. 750" value="750" min="1">
                    </div>

                    <div class="irpmGroup" id="rpmGroupViews">
                        <label class="irpmLabel" id="rpmLabelViews">Total Video Views / Impressions</label>
                        <input type="number" id="rpmInputViews" class="irpmInput" placeholder="e.g. 250000" value="250000" min="100" step="1000">
                    </div>

                    <div class="irpmGroup" id="rpmGroupRate" style="display: none;">
                        <label class="irpmLabel">Target RPM ($ / 1k views)</label>
                        <input type="number" id="rpmInputRate" class="irpmInput" placeholder="e.g. 3.00" value="3.00" min="0.1" step="0.1">
                    </div>

                    <div class="irpmGroup">
                        <label class="irpmLabel">Monetization Channel</label>
                        <select id="rpmSelectChannel" class="irpmSelect">
                            <option value="reels" selected>Reels Bonus / Ad Share</option>
                            <option value="affiliate">Affiliate Traffic in Stories</option>
                            <option value="sponsor">Sponsored Video Integration</option>
                            <option value="courses">Digital Product Funnel</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Result Showcase Box -->
            <div>
                <div class="irpmResultBox">
                    <div>
                        <div id="rpmResultHead" class="irpmResultHead">Calculated Net RPM</div>
                        <div id="rpmBigResultVal" class="irpmBigVal">$3.00</div>

                        <div class="irpmStatsList">
                            <div class="irpmStatRow">
                                <span class="irpmStatLabel">Net Revenue Per 1K Views:</span>
                                <span id="rpmStatRate" class="irpmStatVal">$3.00</span>
                            </div>
                            <div class="irpmStatRow">
                                <span class="irpmStatLabel">Revenue Per Single View:</span>
                                <span id="rpmStatSingle" class="irpmStatVal">$0.0030</span>
                            </div>
                            <div class="irpmStatRow">
                                <span class="irpmStatLabel">1M Views Payout:</span>
                                <span id="rpmStatMillion" class="irpmStatVal">$3,000.00</span>
                            </div>
                        </div>
                    </div>

                    <div id="rpmStatusBadge" class="irpmStatusBadge">🔥 High-Earning Creator RPM</div>
                </div>
            </div>
        </div>

        <!-- Niche RPM Benchmark Grid -->
        <div class="irpmBenchmarkGrid">
            <div class="irpmBenchCard">
                <div class="irpmBenchIcon"><i class="fas fa-chart-line"></i></div>
                <div class="irpmBenchTitle">Finance & Business</div>
                <div class="irpmBenchVal">$6.00 - $14.00</div>
            </div>

            <div class="irpmBenchCard">
                <div class="irpmBenchIcon"><i class="fas fa-laptop-code"></i></div>
                <div class="irpmBenchTitle">Tech & Software</div>
                <div class="irpmBenchVal">$4.00 - $9.00</div>
            </div>

            <div class="irpmBenchCard">
                <div class="irpmBenchIcon"><i class="fas fa-spa"></i></div>
                <div class="irpmBenchTitle">Beauty & Fitness</div>
                <div class="irpmBenchVal">$2.50 - $6.50</div>
            </div>

            <div class="irpmBenchCard">
                <div class="irpmBenchIcon"><i class="fas fa-laugh-squint"></i></div>
                <div class="irpmBenchTitle">Lifestyle & Memes</div>
                <div class="irpmBenchVal">$1.00 - $3.50</div>
            </div>
        </div>

        <div class="irpmGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #059669;"></i> CPM vs. RPM: What is the Difference?</h4>
            <ul class="irpmGuideList">
                <li><strong>CPM (Cost Per Mille):</strong> The gross rate that <em>advertisers pay</em> for 1,000 ad impressions before platform fees.</li>
                <li><strong>RPM (Revenue Per Mille):</strong> The actual net earnings that <em>you as a creator pocket</em> per 1,000 views after Instagram's revenue share and across all combined income links.</li>
                <li><strong>RPM Formula:</strong> <code>(Total Net Earnings / Total Video Views) * 1,000</code>.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.irpmTab');
    const inputRevenue = document.getElementById('rpmInputRevenue');
    const inputViews = document.getElementById('rpmInputViews');
    const inputRate = document.getElementById('rpmInputRate');
    const selectChannel = document.getElementById('rpmSelectChannel');

    const groupRevenue = document.getElementById('rpmGroupRevenue');
    const groupViews = document.getElementById('rpmGroupViews');
    const groupRate = document.getElementById('rpmGroupRate');

    const resultHead = document.getElementById('rpmResultHead');
    const bigResultVal = document.getElementById('rpmBigResultVal');
    const statRate = document.getElementById('rpmStatRate');
    const statSingle = document.getElementById('rpmStatSingle');
    const statMillion = document.getElementById('rpmStatMillion');
    const statusBadge = document.getElementById('rpmStatusBadge');

    let currentSolve = 'rpm';

    function calculateRPM() {
        const revenue = parseFloat(inputRevenue.value) || 0;
        const views = parseFloat(inputViews.value) || 0;
        const targetRate = parseFloat(inputRate.value) || 0;

        if (currentSolve === 'rpm') {
            resultHead.textContent = "Calculated Net RPM";
            if (views <= 0) {
                bigResultVal.textContent = "$0.00";
                return;
            }
            const rpm = (revenue / views) * 1000;
            const singleView = revenue / views;
            const millionPayout = rpm * 1000;

            bigResultVal.textContent = `$${rpm.toFixed(2)}`;
            statRate.textContent = `$${rpm.toFixed(2)}`;
            statSingle.textContent = `$${singleView.toFixed(4)}`;
            statMillion.textContent = `$${millionPayout.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;

            let badge = '✨ Good Creator RPM';
            if (rpm >= 5.0) badge = '🔥 Elite Top-Tier RPM';
            else if (rpm < 1.5) badge = '⚡ Standard Entry-Level RPM';

            statusBadge.textContent = badge;
        } else if (currentSolve === 'revenue') {
            resultHead.textContent = "Calculated Net Revenue";
            const totalEarn = (views / 1000) * targetRate;

            bigResultVal.textContent = `$${totalEarn.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
            statRate.textContent = `$${targetRate.toFixed(2)}`;
            statSingle.textContent = `$${(targetRate / 1000).toFixed(4)}`;
            statMillion.textContent = `$${(targetRate * 1000).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
            statusBadge.textContent = 'Estimated Total Payout';
        } else if (currentSolve === 'views') {
            resultHead.textContent = "Required Views for Target";
            if (targetRate <= 0) return;
            const reqViews = Math.round((revenue / targetRate) * 1000);

            bigResultVal.textContent = reqViews.toLocaleString();
            statRate.textContent = `$${targetRate.toFixed(2)}`;
            statSingle.textContent = `$${(targetRate / 1000).toFixed(4)}`;
            statMillion.textContent = `$${(targetRate * 1000).toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
            statusBadge.textContent = 'Required Views Goal';
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentSolve = this.getAttribute('data-solve');

            if (currentSolve === 'rpm') {
                groupRevenue.style.display = 'flex';
                groupViews.style.display = 'flex';
                groupRate.style.display = 'none';
            } else if (currentSolve === 'revenue') {
                groupRevenue.style.display = 'none';
                groupViews.style.display = 'flex';
                groupRate.style.display = 'flex';
            } else if (currentSolve === 'views') {
                groupRevenue.style.display = 'flex';
                groupViews.style.display = 'none';
                groupRate.style.display = 'flex';
            }
            calculateRPM();
        });
    });

    inputRevenue.addEventListener('input', calculateRPM);
    inputViews.addEventListener('input', calculateRPM);
    inputRate.addEventListener('input', calculateRPM);
    selectChannel.addEventListener('change', calculateRPM);

    calculateRPM();
});
</script>
@endpush
@endsection
