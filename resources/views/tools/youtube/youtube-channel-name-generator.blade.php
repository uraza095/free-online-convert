@extends('layouts.app', ['title' => 'YouTube Channel Name Generator - Catchy & Brandable Channel Names', 'platforms' => $platforms])

@section('content')
<style>
    .ycngWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ycngHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ycngBadge {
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
    .ycngTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ycngSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ycngCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ycngControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ycngControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ycngControls { grid-template-columns: 1fr; }
    }
    .ycngGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ycngLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ycngInput, .ycngSelect {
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
    .ycngInput:focus, .ycngSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ycngGenerateBtn {
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 13px 24px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
        white-space: nowrap;
    }
    .ycngGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Names Output Grid */
    .ycngNamesGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    @media(max-width: 768px) {
        .ycngNamesGrid { grid-template-columns: 1fr; }
    }
    .ycngNameCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.15s;
    }
    .ycngNameCard:hover {
        background: #ffffff;
        border-color: #ff0000;
        box-shadow: 0 4px 14px rgba(255,0,0,0.06);
        transform: translateY(-2px);
    }
    .ycngNameDetails {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .ycngCategoryBadge {
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 2px 6px;
        border-radius: 4px;
        display: inline-block;
        width: fit-content;
    }
    .catMedia { background: rgba(37,99,235,0.1); color: #2563eb; }
    .catMinimal { background: rgba(147,51,234,0.1); color: #9333ea; }
    .catCreative { background: rgba(234,88,12,0.1); color: #ea580c; }
    .catTech { background: rgba(16,185,129,0.1); color: #059669; }

    .ycngChannelTitle {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }
    .ycngHandlePreview {
        font-size: 12px;
        color: #64748b;
        font-family: monospace;
    }

    .ycngCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .ycngCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .ycngGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ycngGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ycngGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ycngWrap">
    <div class="ycngHeader">
        <div class="ycngBadge"><i class="fab fa-youtube"></i> Channel Brand & @Handle Identity Generator</div>
        <h1 class="ycngTitle">YouTube Channel Name Generator</h1>
        <p class="ycngSub">Generate brandable, catchy YouTube channel names across 4 creative branding categories with matching @handle handle suggestions.</p>
    </div>

    <div class="ycngCard">
        <div class="ycngControls">
            <div class="ycngGroup">
                <label class="ycngLabel">Your Topic / Keyword / Name</label>
                <input type="text" id="ycngTopic" class="ycngInput" placeholder="e.g. Code, Fitness, Crypto, Design..." value="Apex Tech">
            </div>

            <div class="ycngGroup">
                <label class="ycngLabel">Branding Category</label>
                <select id="ycngCategory" class="ycngSelect">
                    <option value="all" selected>All 4 Brand Styles</option>
                    <option value="media">Authority Brand & Media</option>
                    <option value="minimal">Modern Minimal / Sleek</option>
                    <option value="creative">Creative & Fun Creator</option>
                    <option value="tech">Tech, AI & Gaming</option>
                </select>
            </div>

            <div class="ycngGroup">
                <label class="ycngLabel">Channel Focus</label>
                <select id="ycngFocus" class="ycngSelect">
                    <option value="general" selected>General / Creator</option>
                    <option value="studio">Studio / Agency</option>
                    <option value="academy">Academy / Education</option>
                    <option value="daily">Daily Vlog / Show</option>
                </select>
            </div>

            <button type="button" id="ycngGenerateBtn" class="ycngGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Names
            </button>
        </div>

        <!-- Generated Names Grid -->
        <div id="ycngContainer" class="ycngNamesGrid">
            <!-- Populated via JS -->
        </div>

        <div class="ycngGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> 3 Rules for Choosing a High-Converting YouTube Channel Name</h4>
            <ul class="ycngGuideList">
                <li><strong>Keep It Under 3 Words:</strong> Shorter names (1–2 words) are significantly easier for viewers to remember, search for, and mention in comments.</li>
                <li><strong>Claim Matching YouTube @Handles:</strong> Ensure the handle (e.g., <code>@ChannelName</code>) is clean and avoids awkward random numbers.</li>
                <li><strong>Future-Proof Your Niche:</strong> Avoid overly specific names (like <em>"iPhone15Tutorials"</em>) that restrict you when technology updates. Choose brandable names that allow long-term growth.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ycngTopic');
    const categorySelect = document.getElementById('ycngCategory');
    const focusSelect = document.getElementById('ycngFocus');
    const generateBtn = document.getElementById('ycngGenerateBtn');
    const container = document.getElementById('ycngContainer');

    function cleanTopic(t) {
        return t.replace(/[^a-zA-Z0-9 ]/g, '').trim();
    }

    function generateNames() {
        const raw = topicInput.value.trim() || 'Creator';
        const clean = cleanTopic(raw);
        const cat = categorySelect.value;
        const focus = focusSelect.value;

        const nameVariations = [
            // Authority Media
            { cat: 'media', label: 'Media Brand', cls: 'catMedia', name: `${clean} Media` },
            { cat: 'media', label: 'Authority Network', cls: 'catMedia', name: `${clean} Insider` },
            { cat: 'media', label: 'Media Brand', cls: 'catMedia', name: `${clean} Daily` },
            { cat: 'media', label: 'Authority Show', cls: 'catMedia', name: `The ${clean} Show` },

            // Minimal Sleek
            { cat: 'minimal', label: 'Modern Minimal', cls: 'catMinimal', name: `${clean} Lab` },
            { cat: 'minimal', label: 'Modern Minimal', cls: 'catMinimal', name: `${clean} HQ` },
            { cat: 'minimal', label: 'Modern Minimal', cls: 'catMinimal', name: `Pure ${clean}` },
            { cat: 'minimal', label: 'Modern Minimal', cls: 'catMinimal', name: `${clean} Studio` },

            // Creative Creator
            { cat: 'creative', label: 'Creative Creator', cls: 'catCreative', name: `${clean} Universe` },
            { cat: 'creative', label: 'Creative Creator', cls: 'catCreative', name: `Made By ${clean}` },
            { cat: 'creative', label: 'Creative Creator', cls: 'catCreative', name: `${clean} & Co` },
            { cat: 'creative', label: 'Creative Creator', cls: 'catCreative', name: `Hey ${clean}` },

            // Tech & Gaming
            { cat: 'tech', label: 'Tech & Gaming', cls: 'catTech', name: `${clean} Protocol` },
            { cat: 'tech', label: 'Tech & Gaming', cls: 'catTech', name: `${clean} Byte` },
            { cat: 'tech', label: 'Tech & Gaming', cls: 'catTech', name: `Next ${clean}` },
            { cat: 'tech', label: 'Tech & Gaming', cls: 'catTech', name: `${clean} Dynamics` }
        ];

        const filtered = nameVariations.filter(item => {
            return (cat === 'all' || item.cat === cat);
        });

        container.innerHTML = filtered.map(item => {
            const handle = '@' + item.name.toLowerCase().replace(/[^a-z0-9]/g, '');

            return `
                <div class="ycngNameCard">
                    <div class="ycngNameDetails">
                        <span class="ycngCategoryBadge ${item.cls}">${item.label}</span>
                        <div class="ycngChannelTitle">${item.name}</div>
                        <div class="ycngHandlePreview">${handle}</div>
                    </div>
                    <button type="button" class="ycngCopyBtn" onclick="copyChannelName(this, '${item.name.replace(/'/g, "\\'")}')">
                        <i class="fas fa-copy"></i> Copy
                    </button>
                </div>
            `;
        }).join('');
    }

    window.copyChannelName = function(btn, name) {
        navigator.clipboard.writeText(name).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateNames);
    categorySelect.addEventListener('change', generateNames);
    focusSelect.addEventListener('change', generateNames);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateNames();
    });

    generateNames();
});
</script>
@endpush
@endsection
