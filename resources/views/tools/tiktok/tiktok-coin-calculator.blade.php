@extends('layouts.app', ['title' => 'TikTok Coin Calculator - Coins to USD & Global Currency Recharge Rates', 'platforms' => $platforms])

@section('content')
<style>
    .ccWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ccHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ccBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234,179,8,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #ca8a04;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ccTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ccSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ccCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }
    
    /* Packages Grid */
    .ccPkgTitle {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        margin-bottom: 12px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .ccPkgGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .ccPkgGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ccPkgCard {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ccPkgCard:hover {
        border-color: #eab308;
        background: #fefce8;
        transform: translateY(-2px);
    }
    .ccPkgCoins {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 2px;
    }
    .ccPkgPrice {
        font-size: 12px;
        color: #ca8a04;
        font-weight: 700;
    }

    .ccFormGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 700px) {
        .ccFormGrid { grid-template-columns: 1fr; }
    }
    .ccGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ccLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .ccInput, .ccSelect {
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
    .ccInput:focus, .ccSelect:focus {
        border-color: #eab308;
        box-shadow: 0 0 0 3px rgba(234,179,8,0.15);
    }

    .ccBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #eab308 0%, #ca8a04 50%, #0f172a 100%);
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
    .ccBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(234,179,8,0.25);
    }

    /* Output Section */
    .ccResultSection {
        margin-top: 24px;
        display: block;
    }
    .ccSavingsBanner {
        background: linear-gradient(135deg, #022c22 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ccSavingsBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .ccBannerItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .ccBannerLabel {
        font-size: 11px;
        font-weight: 700;
        color: #6ee7b7;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .ccBannerValue {
        font-size: 26px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .ccBannerSub {
        font-size: 11.5px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .ccStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .ccStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ccStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .ccStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .ccStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .ccStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .ccGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .ccGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ccGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ccWrap">
    <div class="ccHeader">
        <div class="ccBadge"><i class="fas fa-coins"></i> TikTok Coin & Recharge Rates</div>
        <h1 class="ccTitle">TikTok Coin Calculator</h1>
        <p class="ccSub">Calculate the exact price of TikTok Coins in USD and major world currencies. Compare direct Desktop Web recharge prices vs iOS/Android App Store rates to save up to 31%.</p>
    </div>

    <div class="ccCard">
        <div class="ccPkgTitle"><i class="fas fa-bolt" style="color: #eab308;"></i> Select Standard TikTok Coin Recharge Bundles</div>
        <div class="ccPkgGrid">
            <div class="ccPkgCard" data-coins="70">
                <div class="ccPkgCoins">70 Coins</div>
                <div class="ccPkgPrice">~$0.74 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="350">
                <div class="ccPkgCoins">350 Coins</div>
                <div class="ccPkgPrice">~$3.70 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="700">
                <div class="ccPkgCoins">700 Coins</div>
                <div class="ccPkgPrice">~$7.40 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="1400">
                <div class="ccPkgCoins">1,400 Coins</div>
                <div class="ccPkgPrice">~$14.80 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="3500">
                <div class="ccPkgCoins">3,500 Coins</div>
                <div class="ccPkgPrice">~$37.00 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="7000">
                <div class="ccPkgCoins">7,000 Coins</div>
                <div class="ccPkgPrice">~$74.00 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="17500">
                <div class="ccPkgCoins">17,500 Coins</div>
                <div class="ccPkgPrice">~$185.00 Web</div>
            </div>

            <div class="ccPkgCard" data-coins="35000">
                <div class="ccPkgCoins">35,000 Coins</div>
                <div class="ccPkgPrice">~$370.00 Web</div>
            </div>
        </div>

        <div class="ccFormGrid">
            <div class="ccGroup">
                <label class="ccLabel">
                    <span><i class="fas fa-coins" style="color: #eab308;"></i> Enter Custom TikTok Coins</span>
                </label>
                <input type="number" id="ccCoins" class="ccInput" placeholder="e.g. 7000" value="7000" min="1">
            </div>

            <div class="ccGroup">
                <label class="ccLabel">
                    <span><i class="fas fa-money-bill-transfer"></i> Convert To Currency</span>
                </label>
                <select id="ccCurrency" class="ccSelect">
                    <option value="USD" selected>USD ($) - US Dollar</option>
                    <option value="EUR">EUR (€) - Euro</option>
                    <option value="GBP">GBP (£) - British Pound</option>
                    <option value="CAD">CAD ($) - Canadian Dollar</option>
                    <option value="AUD">AUD ($) - Australian Dollar</option>
                    <option value="INR">INR (₹) - Indian Rupee</option>
                    <option value="PHP">PHP (₱) - Philippine Peso</option>
                </select>
            </div>
        </div>

        <button id="ccCalcBtn" class="ccBtn">
            <i class="fas fa-calculator"></i> Calculate TikTok Coin Prices & Savings
        </button>

        <div id="ccResultSection" class="ccResultSection">
            <div class="ccSavingsBanner">
                <div class="ccBannerItem">
                    <div class="ccBannerLabel">Desktop Web Price (Direct)</div>
                    <div id="ccWebPrice" class="ccBannerValue">$74.00</div>
                    <div class="ccBannerSub">TikTok.com/coin rate</div>
                </div>

                <div class="ccBannerItem">
                    <div class="ccBannerLabel">In-App Mobile Price</div>
                    <div id="ccAppPrice" class="ccBannerValue">$105.00</div>
                    <div class="ccBannerSub">Includes 30% App Store fees</div>
                </div>

                <div class="ccBannerItem">
                    <div class="ccBannerLabel">You Save On Web</div>
                    <div id="ccSavings" class="ccBannerValue">$31.00 (30%)</div>
                    <div class="ccBannerSub">Instant savings buying direct</div>
                </div>
            </div>

            <div class="ccStatsGrid">
                <div class="ccStatCard">
                    <div class="ccStatTitle">Single Coin Rate</div>
                    <div id="ccPerCoin" class="ccStatVal">$0.0105</div>
                    <div class="ccStatDesc">Direct web price/coin</div>
                </div>

                <div class="ccStatCard">
                    <div class="ccStatTitle">Equivalent Diamonds</div>
                    <div id="ccDiamonds" class="ccStatVal">3,500</div>
                    <div class="ccStatDesc">2 Coins = 1 Diamond</div>
                </div>

                <div class="ccStatCard">
                    <div class="ccStatTitle">Creator Cash Value</div>
                    <div id="ccCreatorVal" class="ccStatVal">$17.50</div>
                    <div class="ccStatDesc">Diamonds converted ($0.005)</div>
                </div>

                <div class="ccStatCard">
                    <div class="ccStatTitle">Platform Share</div>
                    <div class="ccStatVal">~50%</div>
                    <div class="ccStatDesc">Retained by TikTok</div>
                </div>
            </div>

            <div class="ccGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #ca8a04;"></i> Money-Saving Tips When Buying TikTok Coins</h4>
                <ul class="ccGuideList">
                    <li><strong>Always recharge via Desktop Browser:</strong> Apple and Google charge a 30% in-app purchase fee on mobile devices. Recharging through <em>tiktok.com/coin</em> saves ~30% on every order.</li>
                    <li><strong>Custom Coin Amounts:</strong> Desktop web recharge allows custom coin quantity entry, whereas the mobile app only offers fixed, pricier bundles.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const fxRates = {
        'USD': { symbol: '$', rate: 1.0, webPerCoin: 0.01057, appPerCoin: 0.0150 },
        'EUR': { symbol: '€', rate: 0.92, webPerCoin: 0.0097, appPerCoin: 0.0138 },
        'GBP': { symbol: '£', rate: 0.79, webPerCoin: 0.0083, appPerCoin: 0.0118 },
        'CAD': { symbol: 'C$', rate: 1.35, webPerCoin: 0.0142, appPerCoin: 0.0202 },
        'AUD': { symbol: 'A$', rate: 1.52, webPerCoin: 0.0160, appPerCoin: 0.0228 },
        'INR': { symbol: '₹', rate: 83.2, webPerCoin: 0.88, appPerCoin: 1.25 },
        'PHP': { symbol: '₱', rate: 56.5, webPerCoin: 0.60, appPerCoin: 0.85 }
    };

    const coinsInput = document.getElementById('ccCoins');
    const currencySelect = document.getElementById('ccCurrency');

    document.querySelectorAll('.ccPkgCard').forEach(card => {
        card.addEventListener('click', function() {
            coinsInput.value = this.getAttribute('data-coins');
            calculateCoins();
        });
    });

    function calculateCoins() {
        const coins = Math.max(1, parseFloat(coinsInput.value) || 0);
        const curr = currencySelect.value;
        const fx = fxRates[curr] || fxRates['USD'];

        const webPrice = coins * fx.webPerCoin;
        const appPrice = coins * fx.appPerCoin;
        const savings = Math.max(0, appPrice - webPrice);
        const savingsPct = appPrice > 0 ? Math.round((savings / appPrice) * 100) : 0;

        const diamonds = Math.floor(coins / 2);
        const creatorUsd = diamonds * 0.005;
        const creatorLocal = creatorUsd * fx.rate;

        const fmt = (val) => fx.symbol + val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('ccWebPrice').textContent = fmt(webPrice);
        document.getElementById('ccAppPrice').textContent = fmt(appPrice);
        document.getElementById('ccSavings').textContent = fmt(savings) + ' (' + savingsPct + '%)';
        document.getElementById('ccPerCoin').textContent = fx.symbol + fx.webPerCoin.toFixed(4);
        document.getElementById('ccDiamonds').textContent = diamonds.toLocaleString();
        document.getElementById('ccCreatorVal').textContent = fmt(creatorLocal);
    }

    coinsInput.addEventListener('input', calculateCoins);
    currencySelect.addEventListener('change', calculateCoins);
    document.getElementById('ccCalcBtn').addEventListener('click', calculateCoins);

    calculateCoins();
});
</script>
@endpush
@endsection
