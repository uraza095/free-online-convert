@extends('layouts.app', ['title' => 'Instagram Sponsored Post Calculator - Rate Card & Deliverables Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .ispcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ispcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ispcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(225,48,108,0.12) 0%, rgba(131,58,180,0.12) 100%);
        color: #e1306c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ispcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ispcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ispcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ispcLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .ispcLayout { grid-template-columns: 1fr; }
    }

    .ispcGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .ispcGrid { grid-template-columns: 1fr; }
    }
    .ispcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ispcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ispcInput, .ispcSelect {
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
    .ispcInput:focus, .ispcSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Deliverables Add-Ons Section */
    .ispcAddonsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
    }
    .ispcAddonsTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ispcCheckboxRow {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }
    @media(max-width: 600px) {
        .ispcCheckboxRow { grid-template-columns: 1fr; }
    }
    .ispcCheckboxItem {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
    }
    .ispcCheckboxItem input {
        accent-color: #e1306c;
        width: 16px;
        height: 16px;
    }

    /* Rate Card Quote Box */
    .ispcQuoteBox {
        background: linear-gradient(135deg, #1e1b4b 0%, #831843 50%, #833ab4 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ispcQuoteHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #fbcfe8;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .ispcBigQuote {
        font-size: 38px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .ispcQuoteList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.2);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .ispcQuoteRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .ispcQuoteLabel {
        color: #fce7f3;
    }
    .ispcQuoteVal {
        font-weight: 800;
        color: #ffffff;
    }
    .ispcTierBadge {
        background: rgba(255,255,255,0.18);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* Deliverables Breakdown Cards */
    .ispcDelivGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .ispcDelivGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ispcDelivCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        transition: all 0.15s;
    }
    .ispcDelivCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 12px rgba(225,48,108,0.1);
        transform: translateY(-2px);
    }
    .ispcDelivIcon {
        font-size: 18px;
        color: #e1306c;
        margin-bottom: 4px;
    }
    .ispcDelivTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .ispcDelivPrice {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    .ispcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ispcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ispcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ispcWrap">
    <div class="ispcHeader">
        <div class="ispcBadge"><i class="fas fa-file-invoice-dollar"></i> Brand Deal Quote & Rate Card Builder</div>
        <h1 class="ispcTitle">Instagram Sponsored Post Calculator</h1>
        <p class="ispcSub">Calculate fair, competitive sponsorship pricing for Instagram Reels, Feed Carousels, Stories, ad whitelisting usage rights, and multi-deliverable package deals.</p>
    </div>

    <div class="ispcCard">
        <div class="ispcLayout">
            <div>
                <div class="ispcGrid">
                    <div class="ispcGroup">
                        <label class="ispcLabel">Follower Count</label>
                        <input type="number" id="ispcFollowers" class="ispcInput" placeholder="e.g. 40000" value="40000" min="500" step="500">
                    </div>

                    <div class="ispcGroup">
                        <label class="ispcLabel">Engagement Rate (%)</label>
                        <input type="number" id="ispcEngagement" class="ispcInput" placeholder="e.g. 3.8" value="3.8" min="0.1" max="25" step="0.1">
                    </div>

                    <div class="ispcGroup">
                        <label class="ispcLabel">Industry / Creator Niche</label>
                        <select id="ispcNiche" class="ispcSelect">
                            <option value="1.5">Finance, B2B & Crypto (Top Tier)</option>
                            <option value="1.3">Tech, AI & Gadgets</option>
                            <option value="1.2">Beauty, Skincare & Health</option>
                            <option value="1.1">Fitness & Coaching</option>
                            <option value="1.0" selected>Lifestyle, Travel & Food</option>
                            <option value="0.85">Comedy, Gaming & Memes</option>
                        </select>
                    </div>

                    <div class="ispcGroup">
                        <label class="ispcLabel">Primary Deliverable Type</label>
                        <select id="ispcFormat" class="ispcSelect">
                            <option value="reel" selected>1x Dedicated Reel (9:16 Video)</option>
                            <option value="carousel">1x Feed Carousel (Up to 10 Slides)</option>
                            <option value="photo">1x Single Photo Post</option>
                            <option value="story">1x Story Sequence (3 Frames)</option>
                        </select>
                    </div>
                </div>

                <!-- Package Add-Ons & Usage Rights -->
                <div class="ispcAddonsBox">
                    <div class="ispcAddonsTitle"><i class="fas fa-layer-group" style="color: #e1306c;"></i> Deliverable Add-Ons & Usage Rights</div>
                    <div class="ispcCheckboxRow">
                        <label class="ispcCheckboxItem">
                            <input type="checkbox" id="addStory" checked>
                            <span>+ 3x Story Frames with Link Sticker (+30%)</span>
                        </label>
                        <label class="ispcCheckboxItem">
                            <input type="checkbox" id="addBioLink" checked>
                            <span>+ 7-Day Link in Bio Feature (+15%)</span>
                        </label>
                        <label class="ispcCheckboxItem">
                            <input type="checkbox" id="addAdRights">
                            <span>+ 30-Day Paid Ad Whitelisting (+40%)</span>
                        </label>
                        <label class="ispcCheckboxItem">
                            <input type="checkbox" id="addExclusivity">
                            <span>+ 30-Day Category Exclusivity (+30%)</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Rate Card Quote Box -->
            <div>
                <div class="ispcQuoteBox">
                    <div>
                        <div class="ispcQuoteHead">Recommended Package Quote</div>
                        <div id="ispcTotalQuote" class="ispcBigQuote">$840</div>

                        <div class="ispcQuoteList">
                            <div class="ispcQuoteRow">
                                <span class="ispcQuoteLabel">Base Rate:</span>
                                <span id="ispcBaseRate" class="ispcQuoteVal">$580</span>
                            </div>
                            <div class="ispcQuoteRow">
                                <span class="ispcQuoteLabel">Add-Ons Value:</span>
                                <span id="ispcAddonsRate" class="ispcQuoteVal">+$260</span>
                            </div>
                            <div class="ispcQuoteRow">
                                <span class="ispcQuoteLabel">Minimum Floor Price:</span>
                                <span id="ispcFloorRate" class="ispcQuoteVal">$670</span>
                            </div>
                        </div>
                    </div>

                    <div id="ispcTierTag" class="ispcTierBadge">💼 High-Converting Package Deal</div>
                </div>
            </div>
        </div>

        <!-- Individual Deliverables Pricing Cards -->
        <div class="ispcDelivGrid">
            <div class="ispcDelivCard">
                <div class="ispcDelivIcon"><i class="fas fa-video"></i></div>
                <div class="ispcDelivTitle">Dedicated Reel</div>
                <div id="ispcValReel" class="ispcDelivPrice">$580</div>
            </div>

            <div class="ispcDelivCard">
                <div class="ispcDelivIcon"><i class="fas fa-images"></i></div>
                <div class="ispcDelivTitle">Feed Carousel</div>
                <div id="ispcValCarousel" class="ispcDelivPrice">$460</div>
            </div>

            <div class="ispcDelivCard">
                <div class="ispcDelivIcon"><i class="fas fa-clock"></i></div>
                <div class="ispcDelivTitle">3x Story Sequence</div>
                <div id="ispcValStory" class="ispcDelivPrice">$200</div>
            </div>

            <div class="ispcDelivCard">
                <div class="ispcDelivIcon"><i class="fas fa-bullhorn"></i></div>
                <div class="ispcDelivTitle">30-Day Ad Rights</div>
                <div id="ispcValAdRights" class="ispcDelivPrice">$230</div>
            </div>
        </div>

        <div class="ispcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> How to Pitch Brands for Higher Deals</h4>
            <ul class="ispcGuideList">
                <li><strong>Bundle Packages Over Single Posts:</strong> Brands prefer full campaigns. Pitching <code>1x Reel + 3x Stories + Link in Bio</code> increases your deal size by 40%–60% while giving the brand higher conversion tracking.</li>
                <li><strong>Never Give Away Whitelisting for Free:</strong> If a brand wants to run your post as a Meta Spark Ad to reach millions of users with your handle, always bill a 30%–50% ad usage rights licensing fee.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_d3156e23" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Sponsored Post
            </button>
            <button type="button" id="btnResetTool_d3156e23" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const followersInput = document.getElementById('ispcFollowers');
    const engagementInput = document.getElementById('ispcEngagement');
    const nicheSelect = document.getElementById('ispcNiche');
    const formatSelect = document.getElementById('ispcFormat');

    const addStory = document.getElementById('addStory');
    const addBioLink = document.getElementById('addBioLink');
    const addAdRights = document.getElementById('addAdRights');
    const addExclusivity = document.getElementById('addExclusivity');

    const totalQuoteEl = document.getElementById('ispcTotalQuote');
    const baseRateEl = document.getElementById('ispcBaseRate');
    const addonsRateEl = document.getElementById('ispcAddonsRate');
    const floorRateEl = document.getElementById('ispcFloorRate');

    const valReel = document.getElementById('ispcValReel');
    const valCarousel = document.getElementById('ispcValCarousel');
    const valStory = document.getElementById('ispcValStory');
    const valAdRights = document.getElementById('ispcValAdRights');

    function calculateRate() {
        const followers = Math.max(100, parseInt(followersInput.value) || 10000);
        const engagement = Math.max(0.1, parseFloat(engagementInput.value) || 3.0);
        const nicheMultiplier = parseFloat(nicheSelect.value) || 1.0;
        const format = formatSelect.value;

        // Engagement multiplier baseline 3%
        const engMultiplier = Math.max(0.6, Math.min(2.2, engagement / 3.0));

        // Base post rate ($100 per 10k)
        const standardPost = (followers / 10000) * 100 * nicheMultiplier * engMultiplier;

        const reelRate = Math.round(standardPost * 1.3);
        const carouselRate = Math.round(standardPost * 1.15);
        const photoRate = Math.round(standardPost);
        const storyRate = Math.round(standardPost * 0.45);
        const adRightsRate = Math.round(standardPost * 0.40);

        let chosenBase = reelRate;
        if (format === 'carousel') chosenBase = carouselRate;
        else if (format === 'photo') chosenBase = photoRate;
        else if (format === 'story') chosenBase = storyRate;

        // Add-ons calculations
        let addonsTotal = 0;
        if (addStory.checked) addonsTotal += Math.round(chosenBase * 0.30);
        if (addBioLink.checked) addonsTotal += Math.round(chosenBase * 0.15);
        if (addAdRights.checked) addonsTotal += Math.round(chosenBase * 0.40);
        if (addExclusivity.checked) addonsTotal += Math.round(chosenBase * 0.30);

        const totalQuote = chosenBase + addonsTotal;
        const floorPrice = Math.round(totalQuote * 0.80);

        totalQuoteEl.textContent = `$${totalQuote.toLocaleString()}`;
        baseRateEl.textContent = `$${chosenBase.toLocaleString()}`;
        addonsRateEl.textContent = `+$${addonsTotal.toLocaleString()}`;
        floorRateEl.textContent = `$${floorPrice.toLocaleString()}`;

        valReel.textContent = `$${reelRate.toLocaleString()}`;
        valCarousel.textContent = `$${carouselRate.toLocaleString()}`;
        valStory.textContent = `$${storyRate.toLocaleString()}`;
        valAdRights.textContent = `$${adRightsRate.toLocaleString()}`;
    }

    followersInput.addEventListener('input', calculateRate);
    engagementInput.addEventListener('input', calculateRate);
    nicheSelect.addEventListener('change', calculateRate);
    formatSelect.addEventListener('change', calculateRate);

    addStory.addEventListener('change', calculateRate);
    addBioLink.addEventListener('change', calculateRate);
    addAdRights.addEventListener('change', calculateRate);
    addExclusivity.addEventListener('change', calculateRate);

    calculateRate();

    const btnSubmit = document.getElementById('btnSubmitTool_d3156e23');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateRate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_d3156e23');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateRate();
        });
    }
});
</script>
@endpush
@endsection
