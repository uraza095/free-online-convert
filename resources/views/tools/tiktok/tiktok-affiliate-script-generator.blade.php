@extends('layouts.app', ['title' => 'TikTok Affiliate Script Generator - Viral TikTok Shop Video Scripts', 'platforms' => $platforms])

@section('content')
<style>
    .asgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .asgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .asgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234,179,8,0.15) 0%, rgba(255,0,80,0.12) 100%);
        color: #ca8a04;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .asgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .asgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .asgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .asgGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .asgGrid { grid-template-columns: 1fr; }
    }
    .asgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .asgGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .asgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .asgInput, .asgSelect {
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
    .asgInput:focus, .asgSelect:focus {
        border-color: #eab308;
        box-shadow: 0 0 0 3px rgba(234,179,8,0.18);
    }
    .asgBtn {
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
    .asgBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(234,179,8,0.25);
    }

    /* Script Output Card */
    .asgScriptCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
        margin-top: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .asgScriptHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
    }
    .asgScriptTitle {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }
    .asgScriptBadge {
        font-size: 12px;
        font-weight: 700;
        color: #ca8a04;
        background: #fef9c3;
        padding: 4px 10px;
        border-radius: 6px;
    }

    /* Script Block Timeline */
    .asgBlock {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
    }
    .asgBlockHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .asgBlockTag {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .asgBlockCue {
        font-size: 11px;
        color: #64748b;
        font-style: italic;
    }
    .asgBlockScript {
        font-size: 14px;
        line-height: 1.6;
        color: #0f172a;
    }
    .asgBlockVisual {
        font-size: 12px;
        color: #0891b2;
        background: #ecfeff;
        padding: 6px 10px;
        border-radius: 6px;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .asgActionRow {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 8px;
    }
    .asgCopyBtn {
        padding: 10px 18px;
        background: #ca8a04;
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .asgCopyBtn:hover {
        background: #a16207;
    }

    .asgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .asgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .asgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="asgWrap">
    <div class="asgHeader">
        <div class="asgBadge"><i class="fas fa-video"></i> High-Converting TikTok Shop Video Scripts</div>
        <h1 class="asgTitle">TikTok Affiliate Script Generator</h1>
        <p class="asgSub">Generate high-converting 30-to-60 second TikTok Shop affiliate scripts with visual B-roll cues, psychological hooks, and Yellow Bag call-to-actions.</p>
    </div>

    <div class="asgCard">
        <div class="asgGrid">
            <div class="asgGroup">
                <label class="asgLabel">Product Name / Link Item</label>
                <input type="text" id="asgProduct" class="asgInput" placeholder="e.g. Ultrasonic Vegetable Cleaner" value="Sunset Atmosphere Projection Lamp">
            </div>

            <div class="asgGroup">
                <label class="asgLabel">Script Angle / Format</label>
                <select id="asgAngle" class="asgSelect">
                    <option value="Unboxing & Honest Review" selected>Unboxing & Honest Review</option>
                    <option value="Problem / Solution Shock">Problem / Solution Shock</option>
                    <option value="TikTok Made Me Buy It">TikTok Made Me Buy It</option>
                    <option value="Flash Sale Price Drop Urgency">Flash Sale Price Drop Urgency</option>
                    <option value="Satisfying ASMR & Demo">Satisfying ASMR & Demo</option>
                </select>
            </div>

            <div class="asgGroupFull">
                <label class="asgLabel">Main Selling Point / Wow Factor</label>
                <input type="text" id="asgFeature" class="asgInput" placeholder="e.g. 16 color modes, controlled by app, turns any boring room into a golden hour photo studio" value="16 million RGB colors, app-controlled 360 rotation, instant golden hour vibes in room">
            </div>

            <div class="asgGroup">
                <label class="asgLabel">Current Price / Deal</label>
                <input type="text" id="asgPrice" class="asgInput" placeholder="e.g. Under $15 on flash sale" value="Only $12 right now on TikTok Shop">
            </div>

            <div class="asgGroup">
                <label class="asgLabel">Target Emotion</label>
                <select id="asgEmotion" class="asgSelect">
                    <option value="Aesthetic & Cozy" selected>Aesthetic & Cozy</option>
                    <option value="Shock & Amazement">Shock & Amazement</option>
                    <option value="FOMO / Urgent">FOMO / Urgent</option>
                    <option value="Relatable & Casual">Relatable & Casual</option>
                </select>
            </div>
        </div>

        <button id="asgGenBtn" class="asgBtn">
            <i class="fas fa-film"></i> Generate 4-Part TikTok Affiliate Script
        </button>

        <div id="asgScriptContainer">
            <!-- Rendered by JS -->
        </div>

        <div class="asgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ca8a04;"></i> The 4-Part TikTok Affiliate Video Blueprint</h4>
            <ul class="asgGuideList">
                <li><strong>0s – 3s (Visual Shock Hook):</strong> Show the end result or dramatic before/after in the first frame before saying a single word.</li>
                <li><strong>3s – 15s (Demonstration & Friction):</strong> Show the product in actual use. Keep B-roll cuts under 2.5 seconds to retain viewer focus.</li>
                <li><strong>15s – 30s (Social Proof & Value):</strong> Mention the price discount or why it sold out previously to build trust.</li>
                <li><strong>30s – 45s (The Yellow Bag Gesture):</strong> Physically point toward the bottom-left corner of the screen when saying "Tap the yellow basket below!".</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const productInput = document.getElementById('asgProduct');
    const angleSelect = document.getElementById('asgAngle');
    const featureInput = document.getElementById('asgFeature');
    const priceInput = document.getElementById('asgPrice');
    const genBtn = document.getElementById('asgGenBtn');
    const scriptContainer = document.getElementById('asgScriptContainer');

    function generateScript() {
        const product = productInput.value.trim() || 'this viral product';
        const angle = angleSelect.value;
        const feature = featureInput.value.trim() || 'super high quality and easy to use';
        const price = priceInput.value.trim() || 'on a huge flash sale right now';

        let hookVisual = "Close-up dramatic reveal or turning on the device in a dark room.";
        let hookSpoken = `If your room is looking boring, stop scrolling because you need to see this right now!`;

        let demoVisual = "Quick 2-second B-roll cuts unboxing, plugging in, and switching through modes.";
        let demoSpoken = `I finally ordered the ${product} that everyone's been raving about on my FYP, and honestly? It completely transformed my space. ${feature}.`;

        let proofVisual = "App screen demonstration or holding the remote, showing smooth transition effects.";
        let proofSpoken = `I thought it was going to be cheap plastic, but the build quality is actually insane. The lighting looks straight out of a studio photoshoot.`;

        let ctaVisual = "Hand pointing down to bottom-left corner where the TikTok Shop anchor pill appears.";
        let ctaSpoken = `They literally have it for ${price}. Tap the yellow shopping cart below before the discount expires!`;

        if (angle === 'Problem / Solution Shock') {
            hookVisual = "Showing the frustrating problem (bad lighting or messy space) with an annoyed expression.";
            hookSpoken = `I genuinely cannot believe I waited this long to fix my terrible room lighting.`;
            demoSpoken = `I was about to spend $150 on studio lights, but then I grabbed the ${product}. It has ${feature}.`;
            proofSpoken = `Look at the before and after difference right here. My photos look 10x better instantly.`;
            ctaSpoken = `It's currently ${price}. Grab yours from the yellow basket below before it sells out again!`;
        } else if (angle === 'Flash Sale Price Drop Urgency') {
            hookVisual = "Holding product with phone screen showing the huge discount in TikTok Shop.";
            hookSpoken = `Wait, why is nobody talking about this insane TikTok Shop price glitch right now?!`;
            demoSpoken = `The viral ${product} is usually way more expensive, but right now it's ${price}! And you still get ${feature}.`;
            proofSpoken = `I bought two just in case they revert the price tomorrow. The quality is 10/10.`;
            ctaSpoken = `Check the yellow cart below right now to see if the flash sale coupon is still active for you!`;
        }

        const fullScriptText = `[0s-3s HOOK]\nVisual: ${hookVisual}\nSpoken: "${hookSpoken}"\n\n[3s-15s DEMO]\nVisual: ${demoVisual}\nSpoken: "${demoSpoken}"\n\n[15s-30s PROOF]\nVisual: ${proofVisual}\nSpoken: "${proofSpoken}"\n\n[30s-45s CTA]\nVisual: ${ctaVisual}\nSpoken: "${ctaSpoken}"`;

        scriptContainer.innerHTML = `
            <div class="asgScriptCard">
                <div class="asgScriptHeader">
                    <div>
                        <div class="asgScriptTitle">${product} — ${angle}</div>
                        <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Estimated Runtime: ~35 - 45 Seconds &bull; 4 Pacing Cuts</div>
                    </div>
                    <span class="asgScriptBadge">Yellow Bag Optimized</span>
                </div>

                <!-- Part 1 Hook -->
                <div class="asgBlock">
                    <div class="asgBlockHead">
                        <span class="asgBlockTag" style="color: #ef4444;">1. The 3-Sec Hook (0s - 3s)</span>
                        <span class="asgBlockCue">Curiosity Trigger</span>
                    </div>
                    <div class="asgBlockScript">"${hookSpoken}"</div>
                    <div class="asgBlockVisual"><i class="fas fa-video"></i> <strong>Visual Cue:</strong> ${hookVisual}</div>
                </div>

                <!-- Part 2 Demo -->
                <div class="asgBlock">
                    <div class="asgBlockHead">
                        <span class="asgBlockTag" style="color: #0891b2;">2. Product Demo (3s - 15s)</span>
                        <span class="asgBlockCue">Feature Highlight</span>
                    </div>
                    <div class="asgBlockScript">"${demoSpoken}"</div>
                    <div class="asgBlockVisual"><i class="fas fa-video"></i> <strong>Visual Cue:</strong> ${demoVisual}</div>
                </div>

                <!-- Part 3 Proof -->
                <div class="asgBlock">
                    <div class="asgBlockHead">
                        <span class="asgBlockTag" style="color: #8b5cf6;">3. Value & Proof (15s - 30s)</span>
                        <span class="asgBlockCue">Trust Building</span>
                    </div>
                    <div class="asgBlockScript">"${proofSpoken}"</div>
                    <div class="asgBlockVisual"><i class="fas fa-video"></i> <strong>Visual Cue:</strong> ${proofVisual}</div>
                </div>

                <!-- Part 4 CTA -->
                <div class="asgBlock">
                    <div class="asgBlockHead">
                        <span class="asgBlockTag" style="color: #eab308;">4. Yellow Bag CTA (30s - 45s)</span>
                        <span class="asgBlockCue">Conversion Action</span>
                    </div>
                    <div class="asgBlockScript">"${ctaSpoken}"</div>
                    <div class="asgBlockVisual"><i class="fas fa-hand-point-down"></i> <strong>Visual Cue:</strong> ${ctaVisual}</div>
                </div>

                <div class="asgActionRow">
                    <button class="asgCopyBtn" id="asgCopyScriptBtn"><i class="fas fa-copy"></i> Copy Full Script</button>
                </div>
            </div>
        `;

        document.getElementById('asgCopyScriptBtn').addEventListener('click', function() {
            const btn = this;
            navigator.clipboard.writeText(fullScriptText).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Copied Script!';
                setTimeout(() => btn.innerHTML = orig, 2000);
            });
        });
    }

    genBtn.addEventListener('click', generateScript);
    angleSelect.addEventListener('change', generateScript);

    generateScript();
});
</script>
@endpush
@endsection
