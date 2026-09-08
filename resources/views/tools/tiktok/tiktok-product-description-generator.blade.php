@extends('layouts.app', ['title' => 'TikTok Product Description Generator - High-Converting TikTok Shop Copy', 'platforms' => $platforms])

@section('content')
<style>
    .pdgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .pdgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pdgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16,185,129,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pdgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pdgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pdgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .pdgLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .pdgLayout { grid-template-columns: 1fr; }
    }

    .pdgGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .pdgGrid { grid-template-columns: 1fr; }
    }
    .pdgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .pdgGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .pdgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .pdgInput, .pdgSelect, .pdgTextarea {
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
    .pdgInput:focus, .pdgSelect:focus, .pdgTextarea:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
    }
    .pdgBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #059669 0%, #047857 50%, #0f172a 100%);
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
    .pdgBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16,185,129,0.25);
    }

    /* TikTok Shop Live Mockup */
    .pdgShopMockup {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        flex-direction: column;
    }
    .pdgMockupImg {
        width: 100%;
        height: 140px;
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 42px;
        margin-bottom: 12px;
    }
    .pdgMockupTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 6px;
    }
    .pdgMockupPrice {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 12px;
    }
    .pdgPriceNow {
        font-size: 20px;
        font-weight: 900;
        color: #e11d48;
    }
    .pdgPriceWas {
        font-size: 13px;
        color: #94a3b8;
        text-decoration: line-through;
    }
    .pdgMockDescText {
        font-size: 13px;
        line-height: 1.5;
        color: #334155;
        white-space: pre-line;
        border-top: 1px dashed #cbd5e1;
        padding-top: 12px;
        max-height: 220px;
        overflow-y: auto;
    }

    /* Generated Copy Variations */
    .pdgResultsList {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-top: 24px;
    }
    .pdgCopyCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        transition: all 0.2s;
    }
    .pdgCopyCard:hover {
        background: #fff;
        border-color: #059669;
        box-shadow: 0 4px 14px rgba(16,185,129,0.08);
    }
    .pdgCopyHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .pdgCopyStyleBadge {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #059669;
        background: #ecfdf5;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .pdgCopyText {
        font-size: 14px;
        line-height: 1.6;
        color: #0f172a;
        white-space: pre-line;
        margin-bottom: 12px;
    }
    .pdgActionRow {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }
    .pdgSmallBtn {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        transition: all 0.15s;
    }
    .pdgSmallBtnPrimary {
        background: #059669;
        color: #fff;
        border-color: #059669;
    }
    .pdgSmallBtnPrimary:hover {
        background: #047857;
    }

    .pdgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .pdgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .pdgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="pdgWrap">
    <div class="pdgHeader">
        <div class="pdgBadge"><i class="fas fa-bag-shopping"></i> TikTok Shop & E-Commerce Copywriting</div>
        <h1 class="pdgTitle">TikTok Product Description Generator</h1>
        <p class="pdgSub">Generate high-converting, benefit-driven, and viral TikTok Shop product descriptions optimized for impulse buys and high video conversion rates.</p>
    </div>

    <div class="pdgCard">
        <div class="pdgLayout">
            <!-- Left Form Configuration -->
            <div>
                <div class="pdgGrid">
                    <div class="pdgGroup">
                        <label class="pdgLabel">Product Name</label>
                        <input type="text" id="pdgName" class="pdgInput" placeholder="e.g. Sunset Lamp Projector" value="Wireless Magnetic Power Bank">
                    </div>

                    <div class="pdgGroup">
                        <label class="pdgLabel">Product Category</label>
                        <select id="pdgCategory" class="pdgSelect">
                            <option value="Tech & Gadgets" selected>Tech & Gadgets</option>
                            <option value="Beauty & Skincare">Beauty & Skincare</option>
                            <option value="Fashion & Apparel">Fashion & Apparel</option>
                            <option value="Home & Kitchen">Home & Kitchen</option>
                            <option value="Fitness & Health">Fitness & Health</option>
                        </select>
                    </div>

                    <div class="pdgGroupFull">
                        <label class="pdgLabel">Key Features & Benefits</label>
                        <input type="text" id="pdgFeatures" class="pdgInput" placeholder="e.g. 10000mAh, snap-on magnetic, slim pocket size, fast charging" value="10000mAh fast charge, strong magnetic snap, pocket ultra-slim, charge 2 devices">
                    </div>

                    <div class="pdgGroup">
                        <label class="pdgLabel">Target Audience / Pain Point</label>
                        <input type="text" id="pdgTarget" class="pdgInput" placeholder="e.g. iPhone users always running out of battery" value="iPhone users with dying batteries on the go">
                    </div>

                    <div class="pdgGroup">
                        <label class="pdgLabel">Special Offer / CTA</label>
                        <input type="text" id="pdgCta" class="pdgInput" placeholder="e.g. 50% OFF Flash Sale + Free Shipping" value="50% OFF TikTok Shop Flash Sale 👇">
                    </div>
                </div>

                <button id="pdgGenBtn" class="pdgBtn">
                    <i class="fas fa-sparkles"></i> Generate TikTok Shop Descriptions
                </button>
            </div>

            <!-- Right Shop Preview Mockup -->
            <div>
                <div class="pdgShopMockup">
                    <div class="pdgMockupImg">📦</div>
                    <div id="pdgMockTitle" class="pdgMockupTitle">Wireless Magnetic Power Bank</div>
                    <div class="pdgMockupPrice">
                        <span class="pdgPriceNow">$24.99</span>
                        <span class="pdgPriceWas">$49.99</span>
                    </div>
                    <div id="pdgMockDesc" class="pdgMockDescText">Stop carrying bulky cables! ⚡
Snap on and recharge your phone anywhere in seconds.

✅ Ultra-slim pocket design
✅ Fast magnetic wireless charging
✅ 50% OFF Flash Sale 👇</div>
                </div>
            </div>
        </div>

        <!-- Output Variations List -->
        <div class="pdgResultsList" id="pdgResultsList">
            <!-- Populated via JS -->
        </div>

        <div class="pdgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #059669;"></i> The TikTok Shop Conversion Formula</h4>
            <ul class="pdgGuideList">
                <li><strong>Hook with the Pain Point First:</strong> Start with the relatable annoyance (e.g. *Tired of messy wires?* or *Hate dead battery anxiety?*).</li>
                <li><strong>Short Bullet Points:</strong> Mobile TikTok shoppers skim descriptions in under 5 seconds. Use 3 clean bullet points with emoji checkmarks (✅).</li>
                <li><strong>Urgency CTA:</strong> Always conclude with direct link references (e.g. *Tap the yellow shopping bag below before flash sale ends!*).</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('pdgName');
    const categorySelect = document.getElementById('pdgCategory');
    const featuresInput = document.getElementById('pdgFeatures');
    const targetInput = document.getElementById('pdgTarget');
    const ctaInput = document.getElementById('pdgCta');
    const genBtn = document.getElementById('pdgGenBtn');
    const resultsContainer = document.getElementById('pdgResultsList');
    const mockTitle = document.getElementById('pdgMockTitle');
    const mockDesc = document.getElementById('pdgMockDesc');

    function generateDescriptions() {
        const name = nameInput.value.trim() || 'Viral TikTok Product';
        const category = categorySelect.value;
        const features = featuresInput.value.trim() || 'High quality, easy to use, viral hit';
        const target = targetInput.value.trim() || 'anyone looking for convenience';
        const cta = ctaInput.value.trim() || 'Tap the yellow bag below 👇';

        mockTitle.textContent = name;

        const featureList = features.split(',').map(f => f.trim()).filter(f => f.length > 0);

        const variations = [
            {
                style: "Problem - Agitate - Solution (Highest Converting)",
                text: `Tired of dealing with ${target.toLowerCase()}? We got you. 🛑\n\nMeet the ${name} — your new favorite daily essential.\n\n${featureList.map(f => '✅ ' + f).join('\n')}\n\n🚨 LIMITED STOCK: ${cta}`
            },
            {
                style: "Viral Hype & TikTok Trending",
                text: `TikTok made me buy it... and it was 100% worth it! 🔥✨\n\nIf you've been seeing the ${name} everywhere on your FYP, here's why everyone is obsessed:\n\n${featureList.map(f => '⚡ ' + f).join('\n')}\n\nDon't miss out! ${cta}`
            },
            {
                style: "Short & Punchy (Impulse Buy)",
                text: `The ${name} is finally back in stock! 📦💨\n\n${featureList.map(f => '✨ ' + f).join('\n')}\n\n👉 ${cta}`
            },
            {
                style: "Aesthetic & Lifestyle Aesthetic",
                text: `Upgrade your daily routine with the ${name} 🧺🕊️\n\nDesigned specifically for ${target.toLowerCase()}.\n\n✦ ${featureList.join('\n✦ ')}\n\n${cta}`
            }
        ];

        mockDesc.textContent = variations[0].text;

        resultsContainer.innerHTML = variations.map((item, idx) => `
            <div class="pdgCopyCard">
                <div class="pdgCopyHeader">
                    <span class="pdgCopyStyleBadge">${item.style}</span>
                </div>
                <div class="pdgCopyText" id="copyText_${idx}">${item.text}</div>
                <div class="pdgActionRow">
                    <button class="pdgSmallBtn" onclick="previewProductCopy(${idx})"><i class="fas fa-eye"></i> Preview</button>
                    <button class="pdgSmallBtn pdgSmallBtnPrimary" onclick="copyProductText(this, 'copyText_${idx}')"><i class="fas fa-copy"></i> Copy Description</button>
                </div>
            </div>
        `).join('');

        window.currentVariations = variations;
    }

    window.previewProductCopy = function(index) {
        if (window.currentVariations && window.currentVariations[index]) {
            mockDesc.textContent = window.currentVariations[index].text;
        }
    };

    window.copyProductText = function(btn, textId) {
        const text = document.getElementById(textId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    genBtn.addEventListener('click', generateDescriptions);
    nameInput.addEventListener('input', () => { mockTitle.textContent = nameInput.value || 'Product Name'; });

    generateDescriptions();
});
</script>
@endpush
@endsection
