@extends('layouts.app', ['title' => 'Instagram CPM Calculator - Cost Per Mille & Ad Campaign Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .icpmWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .icpmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .icpmBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59,130,246,0.12) 0%, rgba(225,48,108,0.12) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .icpmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .icpmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .icpmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .icpmLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .icpmLayout { grid-template-columns: 1fr; }
    }

    /* Calculation Target Mode Tabs */
    .icpmTabs {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
    }
    .icpmTab {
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
    .icpmTab.active {
        background: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }

    .icpmGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .icpmGrid { grid-template-columns: 1fr; }
    }
    .icpmGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .icpmLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .icpmInput, .icpmSelect {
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
    .icpmInput:focus, .icpmSelect:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.15);
    }

    /* Result Box */
    .icpmResultBox {
        background: linear-gradient(135deg, #1e293b 0%, #1e3a8a 50%, #1d4ed8 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .icpmResultHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #93c5fd;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .icpmBigVal {
        font-size: 42px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .icpmStatsList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.15);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .icpmStatRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .icpmStatLabel {
        color: #cbd5e1;
    }
    .icpmStatVal {
        font-weight: 800;
        color: #ffffff;
    }
    .icpmStatusBadge {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Industry Format Benchmarks */
    .icpmBenchmarkGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .icpmBenchmarkGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .icpmBenchCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .icpmBenchCard:hover {
        background: #ffffff;
        border-color: #2563eb;
        box-shadow: 0 4px 12px rgba(37,99,235,0.1);
    }
    .icpmBenchIcon {
        font-size: 18px;
        color: #2563eb;
        margin-bottom: 4px;
    }
    .icpmBenchTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .icpmBenchVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .icpmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .icpmGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .icpmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="icpmWrap">
    <div class="icpmHeader">
        <div class="icpmBadge"><i class="fas fa-bullseye"></i> Ad Cost & Reach Efficiency Calculator</div>
        <h1 class="icpmTitle">Instagram CPM Calculator</h1>
        <p class="icpmSub">Calculate Cost Per Mille (CPM), Total Ad Spend, or Expected Impressions for Instagram Ads, Reels campaigns, and influencer brand sponsorships.</p>
    </div>

    <div class="icpmCard">
        <div class="icpmTabs">
            <button class="icpmTab active" data-solve="cpm">Calculate CPM</button>
            <button class="icpmTab" data-solve="cost">Calculate Total Cost</button>
            <button class="icpmTab" data-solve="impressions">Calculate Impressions</button>
        </div>

        <div class="icpmLayout">
            <div>
                <div class="icpmGrid">
                    <div class="icpmGroup" id="groupCost">
                        <label class="icpmLabel" id="labelCost">Total Campaign Cost ($)</label>
                        <input type="number" id="inputCost" class="icpmInput" placeholder="e.g. 500" value="500" min="1">
                    </div>

                    <div class="icpmGroup" id="groupImpressions">
                        <label class="icpmLabel" id="labelImpressions">Total Impressions / Views</label>
                        <input type="number" id="inputImpressions" class="icpmInput" placeholder="e.g. 65000" value="65000" min="100" step="1000">
                    </div>

                    <div class="icpmGroup" id="groupCPM" style="display: none;">
                        <label class="icpmLabel">Target CPM ($)</label>
                        <input type="number" id="inputCPM" class="icpmInput" placeholder="e.g. 7.50" value="7.69" min="0.1" step="0.1">
                    </div>

                    <div class="icpmGroup">
                        <label class="icpmLabel">Ad Placement Format</label>
                        <select id="selectFormat" class="icpmSelect">
                            <option value="feed" selected>Instagram Feed Ads</option>
                            <option value="reels">Instagram Reels Ads (High Reach)</option>
                            <option value="stories">Instagram Stories Ads</option>
                            <option value="explore">Explore Feed Placement</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Result Box -->
            <div>
                <div class="icpmResultBox">
                    <div>
                        <div id="resultHead" class="icpmResultHead">Calculated CPM</div>
                        <div id="bigResultVal" class="icpmBigVal">$7.69</div>

                        <div class="icpmStatsList">
                            <div class="icpmStatRow">
                                <span class="icpmStatLabel">Cost Per 1,000 Views:</span>
                                <span id="statCpm" class="icpmStatVal">$7.69</span>
                            </div>
                            <div class="icpmStatRow">
                                <span class="icpmStatLabel">Cost Per Single View:</span>
                                <span id="statCpSingle" class="icpmStatVal">$0.0077</span>
                            </div>
                            <div class="icpmStatRow">
                                <span class="icpmStatLabel">Industry Avg (Feed):</span>
                                <span id="statBench" class="icpmStatVal">$6.50 - $10.00</span>
                            </div>
                        </div>
                    </div>

                    <div id="cpmBadge" class="icpmStatusBadge">✨ Competitive CPM (Cost Effective)</div>
                </div>
            </div>
        </div>

        <!-- Format Benchmark Grid -->
        <div class="icpmBenchmarkGrid">
            <div class="icpmBenchCard">
                <div class="icpmBenchIcon"><i class="fas fa-video"></i></div>
                <div class="icpmBenchTitle">Reels Ads CPM</div>
                <div class="icpmBenchVal">$4.50 - $8.00</div>
            </div>

            <div class="icpmBenchCard">
                <div class="icpmBenchIcon"><i class="fas fa-image"></i></div>
                <div class="icpmBenchTitle">Feed Ads CPM</div>
                <div class="icpmBenchVal">$6.50 - $11.00</div>
            </div>

            <div class="icpmBenchCard">
                <div class="icpmBenchIcon"><i class="fas fa-clock"></i></div>
                <div class="icpmBenchTitle">Story Ads CPM</div>
                <div class="icpmBenchVal">$5.00 - $9.50</div>
            </div>

            <div class="icpmBenchCard">
                <div class="icpmBenchIcon"><i class="fas fa-compass"></i></div>
                <div class="icpmBenchTitle">Explore Tab CPM</div>
                <div class="icpmBenchVal">$4.00 - $7.50</div>
            </div>
        </div>

        <div class="icpmGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #2563eb;"></i> Understanding Instagram CPM Formulas</h4>
            <ul class="icpmGuideList">
                <li><strong>CPM Formula:</strong> <code>(Total Ad Spend / Total Impressions) * 1,000</code>. Represents how much you pay for every 1,000 people who view your ad or sponsored post.</li>
                <li><strong>Reels Lower CPM Advantage:</strong> Because Instagram allocates high inventory to Reels video, Reels CPMs are often 25%–35% cheaper than Feed Photo Ads, yielding higher total Reach per budget dollar.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.icpmTab');
    const inputCost = document.getElementById('inputCost');
    const inputImpressions = document.getElementById('inputImpressions');
    const inputCPM = document.getElementById('inputCPM');
    const selectFormat = document.getElementById('selectFormat');

    const groupCost = document.getElementById('groupCost');
    const groupImpressions = document.getElementById('groupImpressions');
    const groupCPM = document.getElementById('groupCPM');

    const resultHead = document.getElementById('resultHead');
    const bigResultVal = document.getElementById('bigResultVal');
    const statCpm = document.getElementById('statCpm');
    const statCpSingle = document.getElementById('statCpSingle');
    const cpmBadge = document.getElementById('cpmBadge');

    let currentSolve = 'cpm';

    function calculateCPM() {
        const cost = parseFloat(inputCost.value) || 0;
        const impressions = parseFloat(inputImpressions.value) || 0;
        const targetCPM = parseFloat(inputCPM.value) || 0;

        if (currentSolve === 'cpm') {
            resultHead.textContent = "Calculated CPM";
            if (impressions <= 0) {
                bigResultVal.textContent = "$0.00";
                return;
            }
            const cpm = (cost / impressions) * 1000;
            const singleView = cost / impressions;

            bigResultVal.textContent = `$${cpm.toFixed(2)}`;
            statCpm.textContent = `$${cpm.toFixed(2)}`;
            statCpSingle.textContent = `$${singleView.toFixed(4)}`;

            let badgeText = '✨ Competitive CPM';
            if (cpm < 5.0) badgeText = '🔥 Ultra Low Cost CPM';
            else if (cpm > 12.0) badgeText = '⚠️ Higher Than Average CPM';

            cpmBadge.textContent = badgeText;
        } else if (currentSolve === 'cost') {
            resultHead.textContent = "Calculated Total Cost";
            const totalCost = (impressions / 1000) * targetCPM;

            bigResultVal.textContent = `$${totalCost.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
            statCpm.textContent = `$${targetCPM.toFixed(2)}`;
            statCpSingle.textContent = `$${(targetCPM / 1000).toFixed(4)}`;
            cpmBadge.textContent = 'Estimated Campaign Budget';
        } else if (currentSolve === 'impressions') {
            resultHead.textContent = "Estimated Impressions";
            if (targetCPM <= 0) return;
            const totalImp = Math.round((cost / targetCPM) * 1000);

            bigResultVal.textContent = totalImp.toLocaleString();
            statCpm.textContent = `$${targetCPM.toFixed(2)}`;
            statCpSingle.textContent = `$${(targetCPM / 1000).toFixed(4)}`;
            cpmBadge.textContent = 'Estimated Audience Reach';
        }
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentSolve = this.getAttribute('data-solve');

            if (currentSolve === 'cpm') {
                groupCost.style.display = 'flex';
                groupImpressions.style.display = 'flex';
                groupCPM.style.display = 'none';
            } else if (currentSolve === 'cost') {
                groupCost.style.display = 'none';
                groupImpressions.style.display = 'flex';
                groupCPM.style.display = 'flex';
            } else if (currentSolve === 'impressions') {
                groupCost.style.display = 'flex';
                groupImpressions.style.display = 'none';
                groupCPM.style.display = 'flex';
            }
            calculateCPM();
        });
    });

    inputCost.addEventListener('input', calculateCPM);
    inputImpressions.addEventListener('input', calculateCPM);
    inputCPM.addEventListener('input', calculateCPM);
    selectFormat.addEventListener('change', calculateCPM);

    calculateCPM();
});
</script>
@endpush
@endsection
