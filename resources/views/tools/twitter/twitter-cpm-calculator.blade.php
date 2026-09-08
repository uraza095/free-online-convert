@extends('layouts.app', ['title' => 'Twitter (X) CPM Calculator - Cost Per Mille & Impression Budget Formula', 'platforms' => $platforms])

@section('content')
<style>
    .tcpmWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tcpmHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tcpmBadge {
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
    .tcpmTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tcpmSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tcpmCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Mode Selector Tabs */
    .tcpmTabs {
        display: flex;
        gap: 8px;
        margin-bottom: 24px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
    }
    .tcpmTab {
        flex: 1;
        text-align: center;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 700;
        color: #64748b;
        background: transparent;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .tcpmTab.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .tcpmGridInputs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .tcpmGridInputs { grid-template-columns: 1fr; }
    }
    .tcpmGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tcpmLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tcpmInput {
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
    .tcpmInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .tcpmHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .tcpmHeroVal {
        font-size: 48px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .tcpmHeroLbl {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Breakdown Grid */
    .tcpmBreakdownGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }
    @media(max-width: 768px) {
        .tcpmBreakdownGrid { grid-template-columns: 1fr; }
    }
    .tcpmBreakCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .tcpmBreakVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .tcpmBreakLbl {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .tcpmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tcpmGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tcpmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tcpmWrap">
    <div class="tcpmHeader">
        <div class="tcpmBadge"><i class="fab fa-x-twitter"></i> 3-Way CPM, Budget & Reach Calculator</div>
        <h1 class="tcpmTitle">Twitter CPM Calculator</h1>
        <p class="tcpmSub">Calculate Cost Per Mille (CPM / Cost per 1,000 Impressions), forecast required ad spend, or determine total reach based on Twitter ad campaign budgets.</p>
    </div>

    <div class="tcpmCard">
        <div class="tcpmTabs">
            <button type="button" class="tcpmTab active" data-mode="cpm">1. Calculate CPM</button>
            <button type="button" class="tcpmTab" data-mode="cost">2. Calculate Total Cost</button>
            <button type="button" class="tcpmTab" data-mode="impressions">3. Calculate Impressions</button>
        </div>

        <div class="tcpmGridInputs" id="tcpmInputContainer">
            <!-- Dynamically Rendered via JS -->
        </div>

        <div class="tcpmHero">
            <div class="tcpmHeroVal" id="tcpmHeroVal">$5.50</div>
            <div class="tcpmHeroLbl" id="tcpmHeroLbl">Effective Cost Per 1,000 Impressions (CPM)</div>
        </div>

        <div class="tcpmBreakdownGrid">
            <div class="tcpmBreakCard">
                <div class="tcpmBreakVal" id="tcpmCostPerImp">$0.0055</div>
                <div class="tcpmBreakLbl">Cost Per Single View</div>
            </div>
            <div class="tcpmBreakCard">
                <div class="tcpmBreakVal" id="tcpmCostPer10k">$55.00</div>
                <div class="tcpmBreakLbl">Cost Per 10,000 Views</div>
            </div>
            <div class="tcpmBreakCard">
                <div class="tcpmBreakVal" id="tcpmCostPer100k">$550.00</div>
                <div class="tcpmBreakLbl">Cost Per 100,000 Views</div>
            </div>
        </div>

        <div class="tcpmGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Understanding the CPM Formula on Twitter/X</h4>
            <ul class="tcpmGuideList">
                <li><strong>The Formula:</strong> <code>CPM = (Total Campaign Cost ÷ Total Impressions) × 1,000</code>.</li>
                <li><strong>Typical Benchmarks:</strong> Twitter brand awareness campaigns average <strong>$4.00 – $7.50 CPM</strong> for standard text/image cards, and <strong>$3.00 – $5.00 CPM</strong> for optimized video view campaigns.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tcpmTab');
    const inputContainer = document.getElementById('tcpmInputContainer');
    const heroVal = document.getElementById('tcpmHeroVal');
    const heroLbl = document.getElementById('tcpmHeroLbl');
    const costPerImp = document.getElementById('tcpmCostPerImp');
    const costPer10k = document.getElementById('tcpmCostPer10k');
    const costPer100k = document.getElementById('tcpmCostPer100k');

    let currentMode = 'cpm';

    function renderInputs() {
        if (currentMode === 'cpm') {
            inputContainer.innerHTML = `
                <div class="tcpmGroup">
                    <label class="tcpmLabel">Total Campaign Cost ($)</label>
                    <input type="number" id="tcpmCost" class="tcpmInput" value="550" min="1">
                </div>
                <div class="tcpmGroup">
                    <label class="tcpmLabel">Total Impressions (Views)</label>
                    <input type="number" id="tcpmImp" class="tcpmInput" value="100000" min="1">
                </div>
            `;
        } else if (currentMode === 'cost') {
            inputContainer.innerHTML = `
                <div class="tcpmGroup">
                    <label class="tcpmLabel">Target CPM Rate ($)</label>
                    <input type="number" id="tcpmRate" class="tcpmInput" value="5.50" min="0.1" step="0.1">
                </div>
                <div class="tcpmGroup">
                    <label class="tcpmLabel">Desired Impressions (Views)</label>
                    <input type="number" id="tcpmImp" class="tcpmInput" value="100000" min="1">
                </div>
            `;
        } else if (currentMode === 'impressions') {
            inputContainer.innerHTML = `
                <div class="tcpmGroup">
                    <label class="tcpmLabel">Total Ad Budget ($)</label>
                    <input type="number" id="tcpmCost" class="tcpmInput" value="550" min="1">
                </div>
                <div class="tcpmGroup">
                    <label class="tcpmLabel">Expected CPM Rate ($)</label>
                    <input type="number" id="tcpmRate" class="tcpmInput" value="5.50" min="0.1" step="0.1">
                </div>
            `;
        }

        attachInputListeners();
        calculate();
    }

    function calculate() {
        if (currentMode === 'cpm') {
            const cost = parseFloat(document.getElementById('tcpmCost').value) || 0;
            const imp = parseFloat(document.getElementById('tcpmImp').value) || 1;

            const cpm = (cost / imp) * 1000;
            const single = cost / imp;

            heroVal.textContent = `$${cpm.toFixed(2)}`;
            heroLbl.textContent = 'Effective Cost Per 1,000 Impressions (CPM)';
            costPerImp.textContent = `$${single.toFixed(4)}`;
            costPer10k.textContent = `$${(cpm * 10).toFixed(2)}`;
            costPer100k.textContent = `$${(cpm * 100).toFixed(2)}`;
        } else if (currentMode === 'cost') {
            const rate = parseFloat(document.getElementById('tcpmRate').value) || 0;
            const imp = parseFloat(document.getElementById('tcpmImp').value) || 0;

            const totalCost = (imp / 1000) * rate;
            const single = totalCost / Math.max(1, imp);

            heroVal.textContent = `$${totalCost.toFixed(2)}`;
            heroLbl.textContent = `Total Budget Required for ${imp.toLocaleString()} Impressions`;
            costPerImp.textContent = `$${single.toFixed(4)}`;
            costPer10k.textContent = `$${(rate * 10).toFixed(2)}`;
            costPer100k.textContent = `$${(rate * 100).toFixed(2)}`;
        } else if (currentMode === 'impressions') {
            const cost = parseFloat(document.getElementById('tcpmCost').value) || 0;
            const rate = parseFloat(document.getElementById('tcpmRate').value) || 1;

            const totalImp = Math.round((cost / rate) * 1000);
            const single = cost / Math.max(1, totalImp);

            heroVal.textContent = `${totalImp.toLocaleString()} Views`;
            heroLbl.textContent = `Total Impressions Delivered with $${cost.toFixed(2)} Budget`;
            costPerImp.textContent = `$${single.toFixed(4)}`;
            costPer10k.textContent = `$${(rate * 10).toFixed(2)}`;
            costPer100k.textContent = `$${(rate * 100).toFixed(2)}`;
        }
    }

    function attachInputListeners() {
        const inputs = inputContainer.querySelectorAll('input');
        inputs.forEach(el => el.addEventListener('input', calculate));
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentMode = this.dataset.mode;
            renderInputs();
        });
    });

    renderInputs();
});
</script>
@endpush
@endsection
