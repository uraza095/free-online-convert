@extends('layouts.app', ['title' => 'TikTok Gift Calculator - Convert Coins & Diamonds to USD Payout', 'platforms' => $platforms])

@section('content')
<style>
    .gcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .gcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .gcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245,158,11,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .gcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .gcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .gcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }
    .gcGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media(max-width: 700px) {
        .gcGrid { grid-template-columns: 1fr; }
    }
    .gcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .gcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .gcLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .gcInput, .gcSelect {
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
    .gcInput:focus, .gcSelect:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245,158,11,0.15);
    }
    
    /* Popular Gifts Quick Picker */
    .gcGiftsTitle {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .gcGiftsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .gcGiftsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .gcGiftBtn {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .gcGiftBtn:hover {
        border-color: #f59e0b;
        background: #fffbeb;
        transform: translateY(-2px);
    }
    .gcGiftIcon {
        font-size: 24px;
        margin-bottom: 4px;
    }
    .gcGiftName {
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
    }
    .gcGiftCoins {
        font-size: 11px;
        color: #d97706;
        font-weight: 800;
    }

    .gcBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #d97706 0%, #b45309 50%, #0f172a 100%);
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
    .gcBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(245,158,11,0.25);
    }

    /* Output Section */
    .gcResultSection {
        margin-top: 24px;
        display: block;
    }
    .gcSummaryBanner {
        background: linear-gradient(135deg, #78350f 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .gcSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .gcSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .gcSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #fde68a;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .gcSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .gcSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    .gcStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .gcStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .gcStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .gcStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .gcStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .gcStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .gcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .gcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .gcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="gcWrap">
    <div class="gcHeader">
        <div class="gcBadge"><i class="fas fa-gift"></i> TikTok Live Gifts & Diamonds</div>
        <h1 class="gcTitle">TikTok Gift Calculator</h1>
        <p class="gcSub">Convert TikTok Live gifts, viewer coins, and creator diamonds into real USD cash value. Understand the exact 50% TikTok creator payout conversion rate.</p>
    </div>

    <div class="gcCard">
        <div class="gcGiftsTitle"><i class="fas fa-wand-magic-sparkles" style="color: #f59e0b;"></i> Click to Test Popular TikTok Gifts</div>
        <div class="gcGiftsGrid">
            <div class="gcGiftBtn" data-coins="1" data-name="Rose">
                <div class="gcGiftIcon">🌹</div>
                <div class="gcGiftName">Rose / TikTok</div>
                <div class="gcGiftCoins">1 Coin</div>
            </div>

            <div class="gcGiftBtn" data-coins="99" data-name="Paper Crane">
                <div class="gcGiftIcon">🕊️</div>
                <div class="gcGiftName">Paper Crane</div>
                <div class="gcGiftCoins">99 Coins</div>
            </div>

            <div class="gcGiftBtn" data-coins="1000" data-name="Mirror">
                <div class="gcGiftIcon">🪞</div>
                <div class="gcGiftName">Magic Mirror</div>
                <div class="gcGiftCoins,">1,000 Coins</div>
            </div>

            <div class="gcGiftBtn" data-coins="29999" data-name="Lion">
                <div class="gcGiftIcon">🦁</div>
                <div class="gcGiftName">TikTok Lion</div>
                <div class="gcGiftCoins">29,999 Coins</div>
            </div>

            <div class="gcGiftBtn" data-coins="34999" data-name="TikTok Shuttle">
                <div class="gcGiftIcon">🚀</div>
                <div class="gcGiftName">TikTok Shuttle</div>
                <div class="gcGiftCoins">34,999 Coins</div>
            </div>

            <div class="gcGiftBtn" data-coins="40000" data-name="TikTok Universe">
                <div class="gcGiftIcon">🪐</div>
                <div class="gcGiftName">TikTok Universe</div>
                <div class="gcGiftCoins">40,000 Coins</div>
            </div>

            <div class="gcGiftBtn" data-coins="44999" data-name="TikTok Stars">
                <div class="gcGiftIcon">✨</div>
                <div class="gcGiftName">TikTok Stars</div>
                <div class="gcGiftCoins">44,999 Coins</div>
            </div>

            <div class="gcGiftBtn" data-coins="45000" data-name="TikTok Pegasus">
                <div class="gcGiftIcon">🦄</div>
                <div class="gcGiftName">TikTok Pegasus</div>
                <div class="gcGiftCoins">45,000 Coins</div>
            </div>
        </div>

        <div class="gcGrid">
            <div class="gcGroup">
                <label class="gcLabel">
                    <span><i class="fas fa-coins" style="color: #f59e0b;"></i> Total TikTok Coins Sent by Viewers</span>
                </label>
                <input type="number" id="gcCoins" class="gcInput" placeholder="e.g. 50,000" value="29999" min="1">
            </div>

            <div class="gcGroup">
                <label class="gcLabel">
                    <span><i class="fas fa-gem" style="color: #38bdf8;"></i> Or Total Creator Diamonds Received</span>
                </label>
                <input type="number" id="gcDiamonds" class="gcInput" placeholder="e.g. 15,000" value="14999" min="1">
            </div>
        </div>

        <button id="gcCalcBtn" class="gcBtn">
            <i class="fas fa-calculator"></i> Calculate Gift & Diamond Payout Value
        </button>

        <div id="gcResultSection" class="gcResultSection">
            <div class="gcSummaryBanner">
                <div class="gcSummaryItem">
                    <div class="gcSummaryLabel">Creator Take-Home Payout (USD)</div>
                    <div id="gcCreatorPayout" class="gcSummaryValue">$149.99</div>
                    <div class="gcSummarySub">Estimated net cash via PayPal/Bank</div>
                </div>

                <div class="gcSummaryItem">
                    <div class="gcSummaryLabel">Viewer Purchase Cost (USD)</div>
                    <div id="gcViewerCost" class="gcSummaryValue">$404.99</div>
                    <div class="gcSummarySub">Approx. gross coin purchase price</div>
                </div>
            </div>

            <div class="gcStatsGrid">
                <div class="gcStatCard">
                    <div class="gcStatTitle">Total Diamonds</div>
                    <div id="gcDiamondsStat" class="gcStatVal">14,999</div>
                    <div class="gcStatDesc">2 Coins = 1 Diamond</div>
                </div>

                <div class="gcStatCard">
                    <div class="gcStatTitle">Diamond Value</div>
                    <div id="gcDiamondRate" class="gcStatVal">$0.005</div>
                    <div class="gcStatDesc">Per Diamond (Fixed)</div>
                </div>

                <div class="gcStatCard">
                    <div class="gcStatTitle">TikTok Platform Cut</div>
                    <div id="gcPlatformCut" class="gcStatVal">~50%</div>
                    <div class="gcStatDesc">Platform revenue split</div>
                </div>

                <div class="gcStatCard">
                    <div class="gcStatTitle">Minimum Withdrawal</div>
                    <div id="gcMinWithdraw" class="gcStatVal">$10.00</div>
                    <div class="gcStatDesc">2,000 Diamonds min.</div>
                </div>
            </div>

            <div class="gcGuideBox">
                <h4><i class="fas fa-circle-info" style="color: #d97706;"></i> How TikTok Gift &amp; Diamond Math Works</h4>
                <ul class="gcGuideList">
                    <li><strong>Coins to Diamonds:</strong> When a viewer sends a gift, TikTok awards the creator Diamonds equal to 50% of the coin value (e.g. 100 Coins = 50 Diamonds).</li>
                    <li><strong>Diamonds to USD:</strong> TikTok values each Diamond at exactly <strong>$0.005 USD</strong> (half a US cent). 200 Diamonds = $1.00 USD.</li>
                    <li><strong>Withdrawals:</strong> Creators can cash out Diamonds to PayPal, Venmo, or direct bank transfer once reaching the $10 or $50 minimum account threshold.</li>
                </ul>
            </div>

            <!-- Related TikTok Money Tools -->
            <div style="margin-top: 20px; padding: 18px 20px; background: #fffbeb; border: 1px solid #fef08a; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                <div>
                    <div style="font-size: 14px; font-weight: 700; color: #92400e; margin-bottom: 2px;">
                        <i class="fas fa-coins" style="color: #ca8a04;"></i> Need to buy or calculate coin bundle costs?
                    </div>
                    <div style="font-size: 12.5px; color: #78350f;">
                        Compare desktop web recharge discounts vs mobile app pricing with our <a href="/tiktok-coin-calculator" style="color: #b45309; font-weight: 700; text-decoration: underline;">TikTok Coin Calculator</a>.
                    </div>
                </div>
                <a href="/tiktok-coin-calculator" style="display: inline-flex; align-items: center; gap: 6px; background: #ca8a04; color: #ffffff; padding: 8px 16px; border-radius: 8px; font-size: 13px; font-weight: 700; text-decoration: none;">
                    <span>Launch Coin Calculator</span> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const coinsInput = document.getElementById('gcCoins');
    const diamondsInput = document.getElementById('gcDiamonds');

    function syncFromCoins() {
        const coins = parseFloat(coinsInput.value) || 0;
        const diamonds = Math.floor(coins / 2);
        diamondsInput.value = diamonds;
        calculateGifts();
    }

    function syncFromDiamonds() {
        const diamonds = parseFloat(diamondsInput.value) || 0;
        const coins = diamonds * 2;
        coinsInput.value = coins;
        calculateGifts();
    }

    coinsInput.addEventListener('input', syncFromCoins);
    diamondsInput.addEventListener('input', syncFromDiamonds);

    document.querySelectorAll('.gcGiftBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            const coins = parseFloat(this.getAttribute('data-coins')) || 0;
            coinsInput.value = coins;
            syncFromCoins();
        });
    });

    function calculateGifts() {
        const coins = parseFloat(coinsInput.value) || 0;
        const diamonds = parseFloat(diamondsInput.value) || Math.floor(coins / 2);

        // 1 Diamond = $0.005 USD
        const creatorPayout = diamonds * 0.005;

        // Approx viewer coin purchase cost: ~ $0.0135 - $0.015 per coin depending on pack
        const viewerCost = coins * 0.0135;

        const fmt = (num) => '$' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

        document.getElementById('gcCreatorPayout').textContent = fmt(creatorPayout);
        document.getElementById('gcViewerCost').textContent = fmt(viewerCost);
        document.getElementById('gcDiamondsStat').textContent = diamonds.toLocaleString();
    }

    document.getElementById('gcCalcBtn').addEventListener('click', calculateGifts);
    calculateGifts();
});
</script>
@endpush
@endsection
