@extends('layouts.app', ['title' => 'YouTube Revenue Calculator - Milestone Matrix & Monetization Simulator', 'platforms' => $platforms])

@section('content')
<style>
    .yrevWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yrevHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yrevBadge {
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
    .yrevTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yrevSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yrevCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yrevControlsGrid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .yrevControlsGrid { grid-template-columns: 1fr; }
    }
    .yrevGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yrevLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yrevInput, .yrevSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .yrevInput:focus, .yrevSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }

    /* Scoreboard */
    .yrevScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .yrevScoreGrid { grid-template-columns: 1fr; }
    }
    .yrevScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .yrevScoreMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
        color: #16a34a;
    }
    .yrevScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .yrevScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Milestone Matrix Table */
    .yrevTableBox {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .yrevTableTitle {
        background: #f1f5f9;
        padding: 14px 18px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .yrevTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .yrevTable th {
        background: #ffffff;
        padding: 12px 18px;
        font-weight: 800;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
    }
    .yrevTable td {
        padding: 12px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .yrevTable tr:last-child td {
        border-bottom: none;
    }

    .yrevGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yrevGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yrevGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yrevWrap">
    <div class="yrevHeader">
        <div class="yrevBadge"><i class="fab fa-youtube"></i> Channel Revenue Simulator & Milestone Matrix</div>
        <h1 class="yrevTitle">YouTube Revenue Calculator</h1>
        <p class="yrevSub">Project estimated YouTube creator revenue across video milestones (from 10k views to 10M+ views) factoring in monetized playback ratios and niche RPMs.</p>
    </div>

    <div class="yrevCard">
        <div class="yrevControlsGrid">
            <div class="yrevGroup">
                <label class="yrevLabel">Monthly Video Views</label>
                <input type="number" id="yrevViews" class="yrevInput" value="250000" min="100">
            </div>

            <div class="yrevGroup">
                <label class="yrevLabel">Niche RPM Preset</label>
                <select id="yrevNiche" class="yrevSelect">
                    <option value="12.00">Finance, Real Estate & Crypto ($12.00 RPM)</option>
                    <option value="7.50" selected>AI Tools & Technology ($7.50 RPM)</option>
                    <option value="4.50">Education, Business & How-To ($4.50 RPM)</option>
                    <option value="2.20">Gaming, Vlogs & Entertainment ($2.20 RPM)</option>
                </select>
            </div>

            <div class="yrevGroup">
                <label class="yrevLabel">Monetized Playbacks</label>
                <select id="yrevMonetized" class="yrevSelect">
                    <option value="0.80">80% Monetized (Low Ad-Block)</option>
                    <option value="0.70" selected>70% Monetized (Standard)</option>
                    <option value="0.55">55% Monetized (High Tech/Ad-Block)</option>
                </select>
            </div>
        </div>

        <!-- Scoreboard Highlights -->
        <div class="yrevScoreGrid">
            <div class="yrevScoreCard">
                <div class="yrevScoreMain" id="yrevMonthly">$1,875.00</div>
                <div class="yrevScoreLabel">Estimated Monthly Revenue</div>
                <div class="yrevScoreDesc" id="yrevDesc">Based on 250,000 views at $7.50 RPM</div>
            </div>

            <div class="yrevScoreCard">
                <div class="yrevScoreMain" style="color: #2563eb;" id="yrevYearly">$22,500.00</div>
                <div class="yrevScoreLabel">Estimated Annual Revenue</div>
                <div class="yrevScoreDesc">12-Month run rate</div>
            </div>

            <div class="yrevScoreCard">
                <div class="yrevScoreMain" style="color: #0f172a;" id="yrevDaily">$62.50</div>
                <div class="yrevScoreLabel">Estimated Daily Revenue</div>
                <div class="yrevScoreDesc">Average earnings per 24 hours</div>
            </div>
        </div>

        <!-- Milestone Matrix Table -->
        <div class="yrevTableBox">
            <div class="yrevTableTitle"><i class="fas fa-table-list" style="color: #ff0000;"></i> View Milestone Payout Matrix</div>
            <table class="yrevTable">
                <thead>
                    <tr>
                        <th>Milestone Views</th>
                        <th>Estimated Payout</th>
                        <th>Equivalent Daily Run</th>
                        <th>Milestone Status</th>
                    </tr>
                </thead>
                <tbody id="yrevTableBody">
                    <!-- Populated via JS -->
                </tbody>
            </table>
        </div>

        <div class="yrevGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> Understanding Monetized Playbacks in YouTube Studio</h4>
            <ul class="yrevGuideList">
                <li><strong>Not Every View Shows an Ad:</strong> Typically <strong>60% to 80%</strong> of YouTube views are monetized. Views from users with YouTube Premium or users where no ad was served still count toward total views but participate in YouTube Premium revenue sharing instead of standard ad auctions.</li>
                <li><strong>Consistent Multi-Pillar Scaling:</strong> Reaching $5,000/month on YouTube is faster when combining long-form ad revenue with high-ticket affiliate partnerships.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_0dced72f" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(220, 38, 38, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-youtube"></i> Calculate Revenue
            </button>
            <button type="button" id="btnResetTool_0dced72f" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewsInput = document.getElementById('yrevViews');
    const nicheSelect = document.getElementById('yrevNiche');
    const monetizedSelect = document.getElementById('yrevMonetized');

    const monthlyEl = document.getElementById('yrevMonthly');
    const yearlyEl = document.getElementById('yrevYearly');
    const dailyEl = document.getElementById('yrevDaily');
    const descEl = document.getElementById('yrevDesc');
    const tableBody = document.getElementById('yrevTableBody');

    const milestones = [
        { views: 10000, label: '10,000 Views' },
        { views: 50000, label: '50,000 Views' },
        { views: 100000, label: '100,000 Views' },
        { views: 500000, label: '500,000 Views' },
        { views: 1000000, label: '1,000,000 Views (1M)' },
        { views: 5000000, label: '5,000,000 Views (5M)' },
        { views: 10000000, label: '10,000,000 Views (10M)' }
    ];

    function calculateRevenue() {
        const views = parseFloat(viewsInput.value) || 0;
        const rpm = parseFloat(nicheSelect.value) || 7.50;

        const monthly = (views / 1000) * rpm;
        const yearly = monthly * 12;
        const daily = monthly / 30;

        monthlyEl.textContent = `$${monthly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        yearlyEl.textContent = `$${yearly.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        dailyEl.textContent = `$${daily.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        descEl.textContent = `Based on ${views.toLocaleString()} views at $${rpm.toFixed(2)} RPM`;

        tableBody.innerHTML = milestones.map(m => {
            const payout = (m.views / 1000) * rpm;
            const dailyEquiv = payout / 30;

            let status = '<span style="color:#64748b; font-weight:600;">Standard</span>';
            if (m.views >= 1000000) {
                status = '<span style="color:#16a34a; font-weight:800;">🔥 Major Milestone</span>';
            }

            return `
                <tr>
                    <td><strong>${m.label}</strong></td>
                    <td style="color:#16a34a; font-weight:800;">$${payout.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}</td>
                    <td>$${dailyEquiv.toFixed(2)} / day</td>
                    <td>${status}</td>
                </tr>
            `;
        }).join('');
    }

    viewsInput.addEventListener('input', calculateRevenue);
    nicheSelect.addEventListener('change', calculateRevenue);
    monetizedSelect.addEventListener('change', calculateRevenue);

    calculateRevenue();

    const btnSubmit = document.getElementById('btnSubmitTool_0dced72f');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateRevenue();
        });
    }
    const btnReset = document.getElementById('btnResetTool_0dced72f');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateRevenue();
        });
    }
});
</script>
@endpush
@endsection
