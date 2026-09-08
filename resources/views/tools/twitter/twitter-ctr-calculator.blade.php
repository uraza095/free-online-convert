@extends('layouts.app', ['title' => 'Twitter (X) CTR Calculator - Click-Through Rate & Link Performance', 'platforms' => $platforms])

@section('content')
<style>
    .tctrWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tctrHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tctrBadge {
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
    .tctrTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tctrSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tctrCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Mode Selector Tabs */
    .tctrTabs {
        display: flex;
        gap: 8px;
        margin-bottom: 24px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 12px;
    }
    .tctrTab {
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
    .tctrTab.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .tctrGridInputs {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .tctrGridInputs { grid-template-columns: 1fr; }
    }
    .tctrGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tctrLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tctrInput {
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
    .tctrInput:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .tctrHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .tctrHeroVal {
        font-size: 48px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .tctrHeroLbl {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }
    .tctrGradeBadge {
        display: inline-block;
        margin-top: 10px;
        padding: 4px 14px;
        border-radius: 99px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        background: rgba(56, 189, 248, 0.15);
        color: #38bdf8;
    }

    /* Comparison Grid */
    .tctrDualGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tctrDualGrid { grid-template-columns: 1fr; }
    }
    .tctrDualCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .tctrDualVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .tctrDualLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .tctrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tctrGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tctrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tctrWrap">
    <div class="tctrHeader">
        <div class="tctrBadge"><i class="fab fa-x-twitter"></i> Click-Through Rate & Conversion Diagnostics</div>
        <h1 class="tctrTitle">Twitter CTR Calculator</h1>
        <p class="tctrSub">Calculate Click-Through Rate (CTR %) for organic tweets, newsletter lead magnets, and paid Twitter ads campaigns.</p>
    </div>

    <div class="tctrCard">
        <div class="tctrTabs">
            <button type="button" class="tctrTab active" data-mode="ctr">1. Calculate CTR (%)</button>
            <button type="button" class="tctrTab" data-mode="clicks">2. Calculate Clicks</button>
            <button type="button" class="tctrTab" data-mode="impressions">3. Calculate Impressions Needed</button>
        </div>

        <div class="tctrGridInputs" id="tctrInputContainer">
            <!-- Dynamically Populated via JS -->
        </div>

        <div class="tctrHero">
            <div class="tctrHeroVal" id="tctrHeroVal">1.75%</div>
            <div class="tctrHeroLbl" id="tctrHeroLbl">Click-Through Rate (CTR)</div>
            <div class="tctrGradeBadge" id="tctrGradeBadge">🔥 Above Industry Benchmark (Top 15%)</div>
        </div>

        <div class="tctrDualGrid">
            <div class="tctrDualCard">
                <div class="tctrDualVal" id="tctrClicksPer1k">17.5</div>
                <div class="tctrDualLbl">Clicks Generated Per 1,000 Impressions</div>
            </div>
            <div class="tctrDualCard">
                <div class="tctrDualVal" id="tctrClicksPer10k">175</div>
                <div class="tctrDualLbl">Clicks Generated Per 10,000 Impressions</div>
            </div>
        </div>

        <div class="tctrGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Twitter/X CTR Benchmarks</h4>
            <ul class="tctrGuideList">
                <li><strong>The Formula:</strong> <code>CTR (%) = (Total Link Clicks ÷ Total Impressions) × 100</code>.</li>
                <li><strong>Organic Link Benchmarks:</strong> Standard organic tweet link clicks range between <strong>0.8% and 1.5%</strong>. Tweets featuring auto-DM reply triggers achieve <strong>3.0% – 6.5% CTR</strong>.</li>
                <li><strong>Paid Ads Benchmarks:</strong> Twitter traffic ads typically average <strong>1.10% – 1.80% CTR</strong>.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.tctrTab');
    const inputContainer = document.getElementById('tctrInputContainer');
    const heroVal = document.getElementById('tctrHeroVal');
    const heroLbl = document.getElementById('tctrHeroLbl');
    const gradeBadge = document.getElementById('tctrGradeBadge');
    const clicksPer1k = document.getElementById('tctrClicksPer1k');
    const clicksPer10k = document.getElementById('tctrClicksPer10k');

    let currentMode = 'ctr';

    function renderInputs() {
        if (currentMode === 'ctr') {
            inputContainer.innerHTML = `
                <div class="tctrGroup">
                    <label class="tctrLabel">Total Link Clicks</label>
                    <input type="number" id="tctrClicks" class="tctrInput" value="350" min="0">
                </div>
                <div class="tctrGroup">
                    <label class="tctrLabel">Total Impressions (Views)</label>
                    <input type="number" id="tctrImp" class="tctrInput" value="20000" min="1">
                </div>
            `;
        } else if (currentMode === 'clicks') {
            inputContainer.innerHTML = `
                <div class="tctrGroup">
                    <label class="tctrLabel">Target CTR (%)</label>
                    <input type="number" id="tctrRate" class="tctrInput" value="1.75" min="0.01" step="0.05">
                </div>
                <div class="tctrGroup">
                    <label class="tctrLabel">Total Impressions (Views)</label>
                    <input type="number" id="tctrImp" class="tctrInput" value="20000" min="1">
                </div>
            `;
        } else if (currentMode === 'impressions') {
            inputContainer.innerHTML = `
                <div class="tctrGroup">
                    <label class="tctrLabel">Desired Link Clicks</label>
                    <input type="number" id="tctrClicks" class="tctrInput" value="350" min="1">
                </div>
                <div class="tctrGroup">
                    <label class="tctrLabel">Expected CTR (%)</label>
                    <input type="number" id="tctrRate" class="tctrInput" value="1.75" min="0.01" step="0.05">
                </div>
            `;
        }

        attachListeners();
        calculate();
    }

    function calculate() {
        if (currentMode === 'ctr') {
            const clicks = parseFloat(document.getElementById('tctrClicks').value) || 0;
            const imp = parseFloat(document.getElementById('tctrImp').value) || 1;

            const ctr = (clicks / imp) * 100;
            heroVal.textContent = `${ctr.toFixed(2)}%`;
            heroLbl.textContent = 'Calculated Click-Through Rate (CTR)';

            updateGrade(ctr);
            clicksPer1k.textContent = (ctr * 10).toFixed(1);
            clicksPer10k.textContent = Math.round(ctr * 100).toLocaleString();
        } else if (currentMode === 'clicks') {
            const rate = parseFloat(document.getElementById('tctrRate').value) || 0;
            const imp = parseFloat(document.getElementById('tctrImp').value) || 0;

            const totalClicks = Math.round((rate / 100) * imp);
            heroVal.textContent = `${totalClicks.toLocaleString()} Clicks`;
            heroLbl.textContent = `Estimated Clicks from ${imp.toLocaleString()} Impressions at ${rate}% CTR`;

            updateGrade(rate);
            clicksPer1k.textContent = (rate * 10).toFixed(1);
            clicksPer10k.textContent = Math.round(rate * 100).toLocaleString();
        } else if (currentMode === 'impressions') {
            const clicks = parseFloat(document.getElementById('tctrClicks').value) || 0;
            const rate = parseFloat(document.getElementById('tctrRate').value) || 0.01;

            const reqImp = Math.round((clicks / (rate / 100)));
            heroVal.textContent = `${reqImp.toLocaleString()} Impressions`;
            heroLbl.textContent = `Required Impressions to Generate ${clicks.toLocaleString()} Clicks at ${rate}% CTR`;

            updateGrade(rate);
            clicksPer1k.textContent = (rate * 10).toFixed(1);
            clicksPer10k.textContent = Math.round(rate * 100).toLocaleString();
        }
    }

    function updateGrade(ctr) {
        if (ctr >= 2.5) {
            gradeBadge.textContent = "🚀 Exceptional CTR (Top 5% of X Campaigns)";
            gradeBadge.style.color = "#38bdf8";
            gradeBadge.style.background = "rgba(56, 189, 248, 0.15)";
        } else if (ctr >= 1.2) {
            gradeBadge.textContent = "🔥 Above Industry Benchmark (Healthy Performance)";
            gradeBadge.style.color = "#4ade80";
            gradeBadge.style.background = "rgba(74, 222, 128, 0.15)";
        } else if (ctr >= 0.6) {
            gradeBadge.textContent = "⚖️ Average CTR Range (Standard 0.6%–1.2%)";
            gradeBadge.style.color = "#fbbf24";
            gradeBadge.style.background = "rgba(251, 191, 36, 0.15)";
        } else {
            gradeBadge.textContent = "⚠️ Low CTR (Consider Testing Stronger Call-to-Action Hooks)";
            gradeBadge.style.color = "#f87171";
            gradeBadge.style.background = "rgba(248, 113, 113, 0.15)";
        }
    }

    function attachListeners() {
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
