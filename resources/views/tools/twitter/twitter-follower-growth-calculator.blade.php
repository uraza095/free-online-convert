@extends('layouts.app', ['title' => 'Twitter (X) Follower Growth Calculator - Compounding Growth & Milestones', 'platforms' => $platforms])

@section('content')
<style>
    .tfgcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tfgcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tfgcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(29, 161, 242, 0.12) 0%, rgba(15, 23, 42, 0.08) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tfgcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tfgcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tfgcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tfgcGridInputs {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .tfgcGridInputs { grid-template-columns: 1fr; }
    }
    .tfgcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tfgcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tfgcInput, .tfgcSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .tfgcInput:focus, .tfgcSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Projection */
    .tfgcHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .tfgcHeroVal {
        font-size: 48px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .tfgcHeroLbl {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Trajectory Grid */
    .tfgcTrajGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .tfgcTrajGrid { grid-template-columns: 1fr; }
    }
    .tfgcTrajCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .tfgcTrajVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .tfgcTrajLbl {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Month-by-Month Table */
    .tfgcTableWrap {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
    }
    .tfgcTableTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        text-transform: uppercase;
    }
    .tfgcTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .tfgcTable th {
        text-align: left;
        padding: 10px;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 700;
    }
    .tfgcTable td {
        padding: 10px;
        color: #0f172a;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 600;
    }

    .tfgcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tfgcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tfgcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tfgcWrap">
    <div class="tfgcHeader">
        <div class="tfgcBadge"><i class="fab fa-x-twitter"></i> Compounding Follower Growth Model</div>
        <h1 class="tfgcTitle">Twitter Follower Growth Calculator</h1>
        <p class="tfgcSub">Forecast your audience growth trajectory on Twitter (X) over 3, 6, and 12 months with compounding rates and milestone target estimates.</p>
    </div>

    <div class="tfgcCard">
        <div class="tfgcGridInputs">
            <div class="tfgcGroup">
                <label class="tfgcLabel">Current Followers</label>
                <input type="number" id="tfgcCurrent" class="tfgcInput" value="2500" min="0">
            </div>

            <div class="tfgcGroup">
                <label class="tfgcLabel">Estimated Monthly Growth Rate (%)</label>
                <input type="number" id="tfgcRate" class="tfgcInput" value="12" min="1" max="200" step="0.5">
            </div>

            <div class="tfgcGroup">
                <label class="tfgcLabel">Posting Consistency</label>
                <select id="tfgcConsistency" class="tfgcSelect">
                    <option value="1.0">Standard (1-2 Tweets/day)</option>
                    <option value="1.25" selected>Active (3-4 Tweets + 1 Thread/wk)</option>
                    <option value="1.5">Aggressive (5+ Tweets + 3 Threads/wk)</option>
                </select>
            </div>
        </div>

        <div class="tfgcHero">
            <div class="tfgcHeroVal" id="tfgcYear1Total">9,842</div>
            <div class="tfgcHeroLbl">Projected Followers in 12 Months (+7,342 Net Growth)</div>
        </div>

        <div class="tfgcTrajGrid">
            <div class="tfgcTrajCard">
                <div class="tfgcTrajVal" id="tfgcMonth3">3,802</div>
                <div class="tfgcTrajLbl">In 3 Months</div>
            </div>
            <div class="tfgcTrajCard">
                <div class="tfgcTrajVal" id="tfgcMonth6">5,783</div>
                <div class="tfgcTrajLbl">In 6 Months</div>
            </div>
            <div class="tfgcTrajCard">
                <div class="tfgcTrajVal" id="tfgcMilestoneText">4 Months</div>
                <div class="tfgcTrajLbl">Time to Next Major Milestone (5,000)</div>
            </div>
        </div>

        <div class="tfgcTableWrap">
            <div class="tfgcTableTitle"><i class="fas fa-calendar-days" style="color: #0284c7;"></i> Month-by-Month Compounding Roadmap</div>
            <table class="tfgcTable">
                <thead>
                    <tr>
                        <th>Month</th>
                        <th>Projected Total</th>
                        <th>Monthly Net Gain</th>
                    </tr>
                </thead>
                <tbody id="tfgcTableBody">
                    <!-- Populated via JS -->
                </tbody>
            </table>
        </div>

        <div class="tfgcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> How Compounding Growth Works on Twitter/X</h4>
            <ul class="tfgcGuideList">
                <li><strong>The 0 to 1,000 Valley:</strong> Gaining your first 1,000 followers takes the longest because you lack natural retweet momentum. Focus on high-value replies to established niche accounts.</li>
                <li><strong>The Flywheel Effect (5,000+ Followers):</strong> Once past 5,000 followers, your tweets receive baseline initial impressions within minutes, enabling the "For You" algorithm to pick up your top posts consistently.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_e7d3ac85" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Calculate Follower Growth
            </button>
            <button type="button" id="btnResetTool_e7d3ac85" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentInput = document.getElementById('tfgcCurrent');
    const rateInput = document.getElementById('tfgcRate');
    const consistencySelect = document.getElementById('tfgcConsistency');

    const heroVal = document.getElementById('tfgcYear1Total');
    const month3Val = document.getElementById('tfgcMonth3');
    const month6Val = document.getElementById('tfgcMonth6');
    const milestoneText = document.getElementById('tfgcMilestoneText');
    const tableBody = document.getElementById('tfgcTableBody');

    const milestones = [1000, 2500, 5000, 10000, 25000, 50000, 100000, 250000, 500000, 1000000];

    function calculateGrowth() {
        const current = Math.max(0, parseInt(currentInput.value) || 0);
        const baseRate = Math.max(0.1, parseFloat(rateInput.value) || 1) / 100;
        const multiplier = parseFloat(consistencySelect.value) || 1.0;
        const effectiveRate = baseRate * multiplier;

        let running = current;
        let m3 = 0, m6 = 0, m12 = 0;
        let tableRows = '';

        // Find next milestone
        const nextMilestone = milestones.find(m => m > current) || (current * 2);
        let monthsToMilestone = -1;

        for (let month = 1; month <= 12; month++) {
            const gain = Math.round(running * effectiveRate);
            running += gain;

            if (month === 3) m3 = running;
            if (month === 6) m6 = running;
            if (month === 12) m12 = running;

            if (monthsToMilestone === -1 && running >= nextMilestone) {
                monthsToMilestone = month;
            }

            tableRows += `
                <tr>
                    <td>Month ${month}</td>
                    <td style="font-weight:800;color:#0284c7;">${running.toLocaleString()}</td>
                    <td style="color:#16a34a;">+${gain.toLocaleString()}</td>
                </tr>
            `;
        }

        heroVal.textContent = m12.toLocaleString();
        month3Val.textContent = m3.toLocaleString();
        month6Val.textContent = m6.toLocaleString();
        tableBody.innerHTML = tableRows;

        if (monthsToMilestone > 0) {
            milestoneText.textContent = `${monthsToMilestone} Month${monthsToMilestone > 1 ? 's' : ''} (${nextMilestone.toLocaleString()})`;
        } else {
            milestoneText.textContent = `>12 Months (${nextMilestone.toLocaleString()})`;
        }
    }

    currentInput.addEventListener('input', calculateGrowth);
    rateInput.addEventListener('input', calculateGrowth);
    consistencySelect.addEventListener('change', calculateGrowth);

    calculateGrowth();

    const btnSubmit = document.getElementById('btnSubmitTool_e7d3ac85');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateGrowth();
        });
    }
    const btnReset = document.getElementById('btnResetTool_e7d3ac85');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateGrowth();
        });
    }
});
</script>
@endpush
@endsection
