@extends('layouts.app', ['title' => 'Twitter (X) Username Generator - 15-Character Handle Creator', 'platforms' => $platforms])

@section('content')
<style>
    .tugWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tugHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tugBadge {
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
    .tugTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tugSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tugCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tugGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tugGridInputs { grid-template-columns: 1fr; }
    }
    .tugGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tugLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tugInput, .tugSelect {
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
    .tugInput:focus, .tugSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .tugBtn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 14px 20px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.2s;
    }
    .tugBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Results */
    .tugResults {
        display: flex;
        flex-direction: column;
        gap: 18px;
        margin-top: 24px;
    }
    .tugCategoryCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .tugCategoryHeader {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .tugHandlesGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }
    @media(max-width: 640px) {
        .tugHandlesGrid { grid-template-columns: 1fr; }
    }
    .tugHandleItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.15s;
    }
    .tugHandleItem:hover {
        border-color: #0284c7;
        box-shadow: 0 3px 10px rgba(2, 132, 199, 0.08);
    }
    .tugHandleName {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }
    .tugHandleMeta {
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }
    .tugCopyBtn {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tugCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .tugGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tugGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tugGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tugWrap">
    <div class="tugHeader">
        <div class="tugBadge"><i class="fab fa-x-twitter"></i> X (Twitter) 15-Character Handle Engine</div>
        <h1 class="tugTitle">Twitter Username Generator</h1>
        <p class="tugSub">Generate memorable, brandable @handles strictly adhering to X's 15-character limit, categorized across Creator Authority, Tech/SaaS, Minimalist, and Web3 styles.</p>
    </div>

    <div class="tugCard">
        <div class="tugGridInputs">
            <div class="tugGroup">
                <label class="tugLabel">Your Name or Brand Keyword</label>
                <input type="text" id="tugName" class="tugInput" placeholder="e.g. Alex, Nexus, Buildr">
            </div>

            <div class="tugGroup">
                <label class="tugLabel">Channel Niche / Topic</label>
                <input type="text" id="tugNiche" class="tugInput" placeholder="e.g. AI, Code, Crypto">
            </div>

            <div class="tugGroup">
                <label class="tugLabel">Style Preference</label>
                <select id="tugStyle" class="tugSelect">
                    <option value="modern" selected>Modern & Clean</option>
                    <option value="creator">Creator & Founder</option>
                    <option value="startup">Startup & SaaS</option>
                </select>
            </div>
        </div>

        <button type="button" class="tugBtn" id="tugSubmitBtn">
            <i class="fas fa-at"></i> Generate Available Twitter Usernames
        </button>

        <div class="tugResults" id="tugResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="tugGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Official Twitter (X) Username Character Rules</h4>
            <ul class="tugGuideList">
                <li><strong>Strict 15-Character Limit:</strong> Unlike other platforms with 30-character limits, Twitter (@handles) cannot exceed <strong>15 alphanumeric characters</strong> (plus underscores).</li>
                <li><strong>No Special Characters:</strong> Twitter usernames cannot contain spaces, dashes, dots, or symbols—only letters (A-Z), numbers (0-9), and underscores (_).</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('tugName');
    const nicheInput = document.getElementById('tugNiche');
    const btn = document.getElementById('tugSubmitBtn');
    const container = document.getElementById('tugResultsContainer');

    function cleanText(str) {
        return str.replace(/[^a-zA-Z0-9]/g, '');
    }

    function trim15(handle) {
        return handle.length > 15 ? handle.substring(0, 15) : handle;
    }

    function generateUsernames() {
        const rawName = cleanText(nameInput.value.trim()) || 'Alex';
        const rawNiche = cleanText(nicheInput.value.trim()) || 'AI';

        const categories = [
            {
                title: "🚀 Creator & Personal Authority",
                icon: "fa-user-tie",
                handles: [
                    trim15(`iam${rawName}`),
                    trim15(`The${rawName}`),
                    trim15(`${rawName}Builds`),
                    trim15(`${rawName}_HQ`),
                    trim15(`Hey${rawName}`),
                    trim15(`${rawName}Official`)
                ]
            },
            {
                title: "⚡ Tech, SaaS & Studio Brands",
                icon: "fa-layer-group",
                handles: [
                    trim15(`${rawName}${rawNiche}`),
                    trim15(`${rawName}App`),
                    trim15(`Get${rawName}`),
                    trim15(`${rawName}Lab`),
                    trim15(`${rawName}Studio`),
                    trim15(`${rawName}DotCom`)
                ]
            },
            {
                title: "🎯 Minimalist & Ultra-Short",
                icon: "fa-cube",
                handles: [
                    trim15(`${rawName}_`),
                    trim15(`_${rawName}`),
                    trim15(`${rawName}X`),
                    trim15(`Go${rawName}`),
                    trim15(`${rawName}HQ`),
                    trim15(`Real${rawName}`)
                ]
            },
            {
                title: "🌐 Web3, Future & Alpha",
                icon: "fa-globe",
                handles: [
                    trim15(`${rawName}Eth`),
                    trim15(`${rawName}Sol`),
                    trim15(`${rawName}Alpha`),
                    trim15(`0x${rawName}`),
                    trim15(`${rawName}Dev`),
                    trim15(`${rawName}Next`)
                ]
            }
        ];

        container.innerHTML = categories.map(cat => {
            return `
                <div class="tugCategoryCard">
                    <div class="tugCategoryHeader">
                        <i class="fas ${cat.icon}" style="color: #0284c7;"></i>
                        <span>${cat.title}</span>
                    </div>
                    <div class="tugHandlesGrid">
                        ${cat.handles.map(h => `
                            <div class="tugHandleItem">
                                <div>
                                    <div class="tugHandleName">@${h}</div>
                                    <div class="tugHandleMeta">x.com/${h} • ${h.length}/15 chars</div>
                                </div>
                                <button type="button" class="tugCopyBtn" onclick="copyHandle(this, '@${h}')">
                                    <i class="far fa-copy"></i> Copy
                                </button>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copyHandle = function(btn, handle) {
        navigator.clipboard.writeText(handle).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i>';
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#fff';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#f1f5f9';
                btn.style.borderColor = '#e2e8f0';
                btn.style.color = '#475569';
            }, 1500);
        });
    };

    btn.addEventListener('click', generateUsernames);
    generateUsernames();
});
</script>
@endpush
@endsection
