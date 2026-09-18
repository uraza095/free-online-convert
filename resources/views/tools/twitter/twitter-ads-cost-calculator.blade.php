@extends('layouts.app', ['title' => 'Twitter (X) Ads Cost Calculator - CPM, CPC, CPF & Budget Forecaster', 'platforms' => $platforms])

@section('content')
<style>
    .taccWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .taccHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .taccBadge {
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
    .taccTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .taccSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .taccCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .taccGridInputs {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .taccGridInputs { grid-template-columns: 1fr 1fr; }
    }
    .taccGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .taccLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .taccInput, .taccSelect {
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
    .taccInput:focus, .taccSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Results */
    .taccHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .taccHeroVal {
        font-size: 48px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .taccHeroLbl {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Breakdown Grid */
    .taccBreakdownGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }
    @media(max-width: 768px) {
        .taccBreakdownGrid { grid-template-columns: 1fr 1fr; }
    }
    .taccBreakCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .taccBreakVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .taccBreakLbl {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .taccGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .taccGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .taccGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="taccWrap">
    <div class="taccHeader">
        <div class="taccBadge"><i class="fab fa-x-twitter"></i> Campaign Budget & Performance Forecaster</div>
        <h1 class="taccTitle">Twitter Ads Cost Calculator</h1>
        <p class="taccSub">Estimate total ad spend, impressions, link clicks, followers gained, and cost-per-result across Twitter (X) advertising campaigns.</p>
    </div>

    <div class="taccCard">
        <div class="taccGridInputs">
            <div class="taccGroup">
                <label class="taccLabel">Total Ad Budget ($)</label>
                <input type="number" id="taccBudget" class="taccInput" value="1000" min="10">
            </div>

            <div class="taccGroup">
                <label class="taccLabel">Campaign Objective</label>
                <select id="taccObjective" class="taccSelect">
                    <option value="traffic" selected>Website Clicks (CPC)</option>
                    <option value="reach">Reach & Impressions (CPM)</option>
                    <option value="followers">Followers Campaign (CPF)</option>
                    <option value="conversions">Conversions / Leads (CPA)</option>
                </select>
            </div>

            <div class="taccGroup">
                <label class="taccLabel">Target Country / Tier</label>
                <select id="taccTier" class="taccSelect">
                    <option value="1.0" selected>Tier 1 (US, UK, CA, AU)</option>
                    <option value="0.65">Tier 2 (EU, JP, KR)</option>
                    <option value="0.35">Tier 3 (LATAM, SEA, IN)</option>
                </select>
            </div>

            <div class="taccGroup">
                <label class="taccLabel">Campaign Duration (Days)</label>
                <input type="number" id="taccDays" class="taccInput" value="14" min="1">
            </div>
        </div>

        <div class="taccHero">
            <div class="taccHeroVal" id="taccPrimaryResult">1,818 Clicks</div>
            <div class="taccHeroLbl" id="taccPrimaryCost">Estimated Cost Per Click: ~$0.55 | Daily Spend: ~$71.43 / day</div>
        </div>

        <div class="taccBreakdownGrid">
            <div class="taccBreakCard">
                <div class="taccBreakVal" id="taccEstImpressions">153,846</div>
                <div class="taccBreakLbl">Estimated Impressions</div>
            </div>
            <div class="taccBreakCard">
                <div class="taccBreakVal" id="taccEstCPM">$6.50</div>
                <div class="taccBreakLbl">Average CPM (Cost/1k Views)</div>
            </div>
            <div class="taccBreakCard">
                <div class="taccBreakVal" id="taccEstCTR">1.18%</div>
                <div class="taccBreakLbl">Expected Click-Through Rate</div>
            </div>
            <div class="taccBreakCard">
                <div class="taccBreakVal" id="taccFollowersOrConv">364</div>
                <div class="taccBreakLbl" id="taccSecondaryLbl">Secondary Followers Gained</div>
            </div>
        </div>

        <div class="taccGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Twitter/X Ads Benchmarks & Cost Optimization</h4>
            <ul class="taccGuideList">
                <li><strong>Average CPC Benchmarks:</strong> Website traffic campaigns on Twitter typically average <strong>$0.40 to $0.90 per link click</strong> in Tier 1 geographies.</li>
                <li><strong>Follower Campaigns:</strong> Dedicated follower acquisition ads cost between <strong>$1.50 and $3.50 per verified follower</strong> depending on industry specificity.</li>
                <li><strong>Cost Reduction Tip:</strong> Using video cards and concise text hooks reduces effective CPM by 30% compared to plain image ads.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_6d71e68a" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Calculate Ads Cost
            </button>
            <button type="button" id="btnResetTool_6d71e68a" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const budgetInput = document.getElementById('taccBudget');
    const objectiveSelect = document.getElementById('taccObjective');
    const tierSelect = document.getElementById('taccTier');
    const daysInput = document.getElementById('taccDays');

    const primaryResult = document.getElementById('taccPrimaryResult');
    const primaryCost = document.getElementById('taccPrimaryCost');
    const estImpressions = document.getElementById('taccEstImpressions');
    const estCPM = document.getElementById('taccEstCPM');
    const estCTR = document.getElementById('taccEstCTR');
    const followersOrConv = document.getElementById('taccFollowersOrConv');
    const secondaryLbl = document.getElementById('taccSecondaryLbl');

    function calculateAdsCost() {
        const budget = Math.max(10, parseFloat(budgetInput.value) || 10);
        const obj = objectiveSelect.value;
        const tierMultiplier = parseFloat(tierSelect.value) || 1.0;
        const days = Math.max(1, parseInt(daysInput.value) || 1);

        const dailySpend = (budget / days).toFixed(2);

        let baseCPM = 6.50 * tierMultiplier;
        let baseCPC = 0.55 * tierMultiplier;
        let baseCPF = 2.50 * tierMultiplier;
        let baseCPA = 18.00 * tierMultiplier;

        let totalImpressions = Math.round((budget / baseCPM) * 1000);
        let ctr = 1.18;

        if (obj === 'traffic') {
            const clicks = Math.round(budget / baseCPC);
            primaryResult.textContent = `${clicks.toLocaleString()} Clicks`;
            primaryCost.textContent = `Estimated Cost Per Click: ~$${baseCPC.toFixed(2)} | Daily Spend: ~$${dailySpend} / day`;
            estImpressions.textContent = totalImpressions.toLocaleString();
            estCPM.textContent = `$${baseCPM.toFixed(2)}`;
            estCTR.textContent = `${ctr}%`;
            followersOrConv.textContent = Math.round(clicks * 0.08).toLocaleString();
            secondaryLbl.textContent = 'Est. Conversions / Leads';
        } else if (obj === 'reach') {
            baseCPM = 4.20 * tierMultiplier;
            totalImpressions = Math.round((budget / baseCPM) * 1000);
            primaryResult.textContent = `${totalImpressions.toLocaleString()} Impressions`;
            primaryCost.textContent = `Estimated CPM: ~$${baseCPM.toFixed(2)} | Daily Spend: ~$${dailySpend} / day`;
            estImpressions.textContent = totalImpressions.toLocaleString();
            estCPM.textContent = `$${baseCPM.toFixed(2)}`;
            estCTR.textContent = `0.85%`;
            followersOrConv.textContent = Math.round(totalImpressions * 0.0085).toLocaleString();
            secondaryLbl.textContent = 'Estimated Link Clicks';
        } else if (obj === 'followers') {
            const followersGained = Math.round(budget / baseCPF);
            primaryResult.textContent = `${followersGained.toLocaleString()} Followers`;
            primaryCost.textContent = `Cost Per Follower: ~$${baseCPF.toFixed(2)} | Daily Spend: ~$${dailySpend} / day`;
            estImpressions.textContent = totalImpressions.toLocaleString();
            estCPM.textContent = `$${baseCPM.toFixed(2)}`;
            estCTR.textContent = `1.45%`;
            followersOrConv.textContent = followersGained.toLocaleString();
            secondaryLbl.textContent = 'Total Followers Gained';
        } else if (obj === 'conversions') {
            const conversions = Math.round(budget / baseCPA);
            primaryResult.textContent = `${conversions.toLocaleString()} Leads / Sales`;
            primaryCost.textContent = `Cost Per Acquisition (CPA): ~$${baseCPA.toFixed(2)} | Daily Spend: ~$${dailySpend} / day`;
            estImpressions.textContent = totalImpressions.toLocaleString();
            estCPM.textContent = `$${baseCPM.toFixed(2)}`;
            estCTR.textContent = `1.25%`;
            followersOrConv.textContent = Math.round(budget / baseCPC).toLocaleString();
            secondaryLbl.textContent = 'Traffic Clicks Delivered';
        }
    }

    [budgetInput, objectiveSelect, tierSelect, daysInput].forEach(el => el.addEventListener('input', calculateAdsCost));
    [objectiveSelect, tierSelect].forEach(el => el.addEventListener('change', calculateAdsCost));

    calculateAdsCost();

    const btnSubmit = document.getElementById('btnSubmitTool_6d71e68a');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateAdsCost();
        });
    }
    const btnReset = document.getElementById('btnResetTool_6d71e68a');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateAdsCost();
        });
    }
});
</script>
@endpush
@endsection
