@extends('layouts.app', ['title' => 'Twitter (X) Creator Earnings Calculator - Full-Stack Monetization & Funnel Income', 'platforms' => $platforms])

@section('content')
<style>
    .tcecWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tcecHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tcecBadge {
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
    .tcecTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tcecSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tcecCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tcecGridInputs {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .tcecGridInputs { grid-template-columns: 1fr 1fr; }
    }
    .tcecGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tcecLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tcecInput, .tcecSelect {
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
    .tcecInput:focus, .tcecSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Hero Banner */
    .tcecHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .tcecHeroVal {
        font-size: 48px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .tcecHeroLbl {
        font-size: 13.5px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Breakdown Grid */
    .tcecBreakdownGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }
    @media(max-width: 768px) {
        .tcecBreakdownGrid { grid-template-columns: 1fr 1fr; }
    }
    .tcecBreakCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .tcecBreakVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .tcecBreakLbl {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    .tcecGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tcecGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tcecGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tcecWrap">
    <div class="tcecHeader">
        <div class="tcecBadge"><i class="fab fa-x-twitter"></i> Full-Stack Creator Monetization Calculator</div>
        <h1 class="tcecTitle">Twitter Creator Earnings Calculator</h1>
        <p class="tcecSub">Calculate your true earning power on Twitter/X by combining off-platform digital product sales, newsletter funnels, client consulting, and sponsored threads.</p>
    </div>

    <div class="tcecCard">
        <div class="tcecGridInputs">
            <div class="tcecGroup">
                <label class="tcecLabel">Total Followers</label>
                <input type="number" id="tcecFollowers" class="tcecInput" value="15000" min="0">
            </div>

            <div class="tcecGroup">
                <label class="tcecLabel">Monthly Digital Product Sales</label>
                <input type="number" id="tcecProducts" class="tcecInput" value="18" min="0">
            </div>

            <div class="tcecGroup">
                <label class="tcecLabel">Avg Product Price ($)</label>
                <input type="number" id="tcecProductPrice" class="tcecInput" value="49" min="0">
            </div>

            <div class="tcecGroup">
                <label class="tcecLabel">Consulting / Service Clients / Mo</label>
                <input type="number" id="tcecClients" class="tcecInput" value="2" min="0">
            </div>
        </div>

        <div class="tcecHero">
            <div class="tcecHeroVal" id="tcecTotalMonthly">$2,382 / mo</div>
            <div class="tcecHeroLbl" id="tcecTotalAnnual">Full-Stack Creator Annual Run-Rate: ~$28,584 / year</div>
        </div>

        <div class="tcecBreakdownGrid">
            <div class="tcecBreakCard">
                <div class="tcecBreakVal" id="tcecProdRev">$882.00</div>
                <div class="tcecBreakLbl">Digital Products (Ebooks/Courses)</div>
            </div>
            <div class="tcecBreakCard">
                <div class="tcecBreakVal" id="tcecClientRev">$1,000.00</div>
                <div class="tcecBreakLbl">High-Ticket Consulting / Services</div>
            </div>
            <div class="tcecBreakCard">
                <div class="tcecBreakVal" id="tcecSponsorRev">$350.00</div>
                <div class="tcecBreakLbl">Sponsored Threads & Posts</div>
            </div>
            <div class="tcecBreakCard">
                <div class="tcecBreakVal" id="tcecNewsRev">$150.00</div>
                <div class="tcecBreakLbl">Newsletter Ad Placements</div>
            </div>
        </div>

        <div class="tcecGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The Full-Stack Twitter Monetization Playbook</h4>
            <ul class="tcecGuideList">
                <li><strong>Own Your Audience:</strong> Treat Twitter/X as the top of your funnel. Convert casual followers into email newsletter subscribers with lead magnets and auto-DMs.</li>
                <li><strong>Productize Your Knowledge:</strong> A simple $49 Notion template or Gumroad guide sold to just 1% of your audience generates significantly more revenue than platform ad splits.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_470f9087" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Calculate Creator Earnings
            </button>
            <button type="button" id="btnResetTool_470f9087" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const followersInput = document.getElementById('tcecFollowers');
    const productsInput = document.getElementById('tcecProducts');
    const priceInput = document.getElementById('tcecProductPrice');
    const clientsInput = document.getElementById('tcecClients');

    const totalMonthlyEl = document.getElementById('tcecTotalMonthly');
    const totalAnnualEl = document.getElementById('tcecTotalAnnual');
    const prodRevEl = document.getElementById('tcecProdRev');
    const clientRevEl = document.getElementById('tcecClientRev');
    const sponsorRevEl = document.getElementById('tcecSponsorRev');
    const newsRevEl = document.getElementById('tcecNewsRev');

    function calculateCreatorEarnings() {
        const fol = Math.max(0, parseFloat(followersInput.value) || 0);
        const prodCount = Math.max(0, parseFloat(productsInput.value) || 0);
        const price = Math.max(0, parseFloat(priceInput.value) || 0);
        const clients = Math.max(0, parseFloat(clientsInput.value) || 0);

        // Digital Products
        const prodRev = prodCount * price;

        // High Ticket Consulting (estimated $500 baseline per client lead)
        const clientRev = clients * 500;

        // Sponsored Threads (~$25 per 1,000 followers, avg 1/mo)
        const sponsorRev = Math.max(100, Math.round((fol / 1000) * 25));

        // Newsletter sponsor (~$10 per 1,000 followers)
        const newsRev = Math.max(50, Math.round((fol / 1000) * 10));

        const totalMonthly = prodRev + clientRev + sponsorRev + newsRev;
        const totalAnnual = totalMonthly * 12;

        totalMonthlyEl.textContent = `$${Math.round(totalMonthly).toLocaleString()} / mo`;
        totalAnnualEl.textContent = `Full-Stack Creator Annual Run-Rate: ~$${Math.round(totalAnnual).toLocaleString()} / year`;

        prodRevEl.textContent = `$${prodRev.toFixed(2)}`;
        clientRevEl.textContent = `$${clientRev.toFixed(2)}`;
        sponsorRevEl.textContent = `$${sponsorRev.toFixed(2)}`;
        newsRevEl.textContent = `$${newsRev.toFixed(2)}`;
    }

    [followersInput, productsInput, priceInput, clientsInput].forEach(el => el.addEventListener('input', calculateCreatorEarnings));

    calculateCreatorEarnings();

    const btnSubmit = document.getElementById('btnSubmitTool_470f9087');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateCreatorEarnings();
        });
    }
    const btnReset = document.getElementById('btnResetTool_470f9087');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateCreatorEarnings();
        });
    }
});
</script>
@endpush
@endsection
