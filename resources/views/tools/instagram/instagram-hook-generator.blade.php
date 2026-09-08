@extends('layouts.app', ['title' => 'Instagram Hook Generator - 50+ Viral 3-Second Hooks', 'platforms' => $platforms])

@section('content')
<style>
    .ihgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ihgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ihgBadge {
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
    .ihgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ihgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ihgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ihgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ihgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ihgControls { grid-template-columns: 1fr; }
    }
    .ihgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ihgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ihgInput, .ihgSelect {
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
    .ihgInput:focus, .ihgSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .ihgGenerateBtn {
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%);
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
    .ihgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Hooks Grid */
    .ihgHooksGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    @media(max-width: 768px) {
        .ihgHooksGrid { grid-template-columns: 1fr; }
    }
    .ihgHookCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        transition: all 0.15s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ihgHookCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 14px rgba(225,48,108,0.08);
        transform: translateY(-2px);
    }
    .ihgHookTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .ihgCategoryBadge {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 5px;
        text-transform: uppercase;
    }
    .catCuriosity { background: rgba(147,51,234,0.1); color: #9333ea; }
    .catWarning { background: rgba(220,38,38,0.1); color: #dc2626; }
    .catAuthority { background: rgba(37,99,235,0.1); color: #2563eb; }
    .catDebate { background: rgba(234,88,12,0.1); color: #ea580c; }
    .catGuide { background: rgba(16,185,129,0.1); color: #059669; }

    .ihgHookText {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.45;
        margin-bottom: 14px;
    }
    .ihgCardFoot {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .ihgFormatTag {
        font-size: 12px;
        color: #64748b;
    }
    .ihgCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #334155;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .ihgCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .ihgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ihgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ihgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ihgWrap">
    <div class="ihgHeader">
        <div class="ihgBadge"><i class="fas fa-anchor"></i> 3-Second Retention & Scroll-Stopping Hooks</div>
        <h1 class="ihgTitle">Instagram Hook Generator</h1>
        <p class="ihgSub">Generate high-converting 3-second opening visual hooks for Reels and first-slide headlines for Carousels categorized across 6 viral psychological frameworks.</p>
    </div>

    <div class="ihgCard">
        <div class="ihgControls">
            <div class="ihgGroup">
                <label class="ihgLabel">Your Topic / Subject</label>
                <input type="text" id="ihgTopic" class="ihgInput" placeholder="e.g. Freelancing, Weight Loss, Coding, Investing..." value="Freelancing & Client Acquisition">
            </div>

            <div class="ihgGroup">
                <label class="ihgLabel">Psychological Trigger</label>
                <select id="ihgTrigger" class="ihgSelect">
                    <option value="all" selected>All 6 Triggers</option>
                    <option value="curiosity">Curiosity Gap</option>
                    <option value="warning">Negative / Urgency Warning</option>
                    <option value="authority">Top 1% Authority Framework</option>
                    <option value="debate">Hot Take / Unpopular Opinion</option>
                    <option value="guide">Step-by-Step Cheat Sheet</option>
                </select>
            </div>

            <div class="ihgGroup">
                <label class="ihgLabel">Target Format</label>
                <select id="ihgFormat" class="ihgSelect">
                    <option value="all" selected>Reels & Carousels</option>
                    <option value="Reels">Reels (Spoken / Video)</option>
                    <option value="Carousel">Carousel (Slide 1 Title)</option>
                </select>
            </div>

            <button type="button" id="ihgGenerateBtn" class="ihgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Hooks
            </button>
        </div>

        <!-- Generated Hooks Grid -->
        <div id="ihgContainer" class="ihgHooksGrid">
            <!-- Populated via JS -->
        </div>

        <div class="ihgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The 3 Elements of a Scroll-Stopping Instagram Hook</h4>
            <ul class="ihgGuideList">
                <li><strong>Clear Target Audience Identification:</strong> Explicitly mention who the post is for in the first 2 seconds (e.g., <em>"If you're a freelancer struggling to get clients..."</em>).</li>
                <li><strong>High Stakes / Curiosity Gap:</strong> Present a specific payoff or impending mistake that forces the viewer to keep watching.</li>
                <li><strong>Bold Visual Anchor Text:</strong> Pair your spoken audio with high-contrast text overlay in the upper 4:5 safe area.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ihgTopic');
    const triggerSelect = document.getElementById('ihgTrigger');
    const formatSelect = document.getElementById('ihgFormat');
    const generateBtn = document.getElementById('ihgGenerateBtn');
    const container = document.getElementById('ihgContainer');

    const hookTemplates = [
        {
            trigger: 'warning',
            category: 'Urgency & Warning',
            catClass: 'catWarning',
            format: 'Reels & Carousels',
            template: "Stop doing {T} until you watch this video."
        },
        {
            trigger: 'curiosity',
            category: 'Curiosity Gap',
            catClass: 'catCuriosity',
            format: 'Reels',
            template: "The biggest lie you were ever told about {T}:"
        },
        {
            trigger: 'authority',
            category: 'Authority Framework',
            catClass: 'catAuthority',
            format: 'Carousel',
            template: "How the top 1% master {T} (while 99% stay stuck):"
        },
        {
            trigger: 'debate',
            category: 'Unpopular Opinion',
            catClass: 'catDebate',
            format: 'Reels & Carousels',
            template: "Unpopular opinion: Most advice about {T} is completely useless."
        },
        {
            trigger: 'guide',
            category: 'Step-by-Step Cheat Sheet',
            catClass: 'catGuide',
            format: 'Carousel',
            template: "The ultimate 5-step roadmap for {T} in 2026."
        },
        {
            trigger: 'warning',
            category: 'Mistake Callout',
            catClass: 'catWarning',
            format: 'Reels',
            template: "If your {T} looks like this, you are losing money every day."
        },
        {
            trigger: 'curiosity',
            category: 'Hidden Secret',
            catClass: 'catCuriosity',
            format: 'Reels & Carousels',
            template: "3 hidden secrets about {T} that nobody in the industry talks about:"
        },
        {
            trigger: 'authority',
            category: 'Time Saving Hack',
            catClass: 'catAuthority',
            format: 'Reels & Carousels',
            template: "What took me 3 years to learn about {T} in 60 seconds:"
        }
    ];

    function generateHooks() {
        const topic = topicInput.value.trim() || 'Content Creation';
        const trigger = triggerSelect.value;
        const format = formatSelect.value;

        const filtered = hookTemplates.filter(h => {
            const matchTrigger = (trigger === 'all' || h.trigger === trigger);
            const matchFormat = (format === 'all' || h.format.includes(format));
            return matchTrigger && matchFormat;
        });

        const list = filtered.length > 0 ? filtered : hookTemplates;

        container.innerHTML = list.map(item => {
            const hookText = item.template.replace(/{T}/g, topic);

            return `
                <div class="ihgHookCard">
                    <div>
                        <div class="ihgHookTop">
                            <span class="ihgCategoryBadge ${item.catClass}">${item.category}</span>
                            <span class="ihgFormatTag"><i class="fas fa-video" style="margin-right: 4px;"></i> ${item.format}</span>
                        </div>
                        <div class="ihgHookText">"${hookText}"</div>
                    </div>

                    <div class="ihgCardFoot">
                        <span style="font-size: 11px; color: #94a3b8;">High Retention Hook</span>
                        <button type="button" class="ihgCopyBtn" onclick="copySingleHook(this, '${hookText.replace(/'/g, "\\'")}')">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copySingleHook = function(btn, text) {
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => btn.innerHTML = orig, 2000);
        });
    };

    generateBtn.addEventListener('click', generateHooks);
    triggerSelect.addEventListener('change', generateHooks);
    formatSelect.addEventListener('change', generateHooks);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateHooks();
    });

    generateHooks();
});
</script>
@endpush
@endsection
