@extends('layouts.app', ['title' => 'YouTube Hook Generator - 50+ Viral 3-Second Opening Hooks', 'platforms' => $platforms])

@section('content')
<style>
    .yhgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .yhgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .yhgBadge {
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
    .yhgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .yhgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .yhgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .yhgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .yhgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .yhgControls { grid-template-columns: 1fr; }
    }
    .yhgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .yhgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .yhgInput, .yhgSelect {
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
    .yhgInput:focus, .yhgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .yhgGenerateBtn {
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
    .yhgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* Hooks Grid */
    .yhgHooksGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    @media(max-width: 768px) {
        .yhgHooksGrid { grid-template-columns: 1fr; }
    }
    .yhgHookCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        transition: all 0.15s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .yhgHookCard:hover {
        background: #ffffff;
        border-color: #ff0000;
        box-shadow: 0 4px 14px rgba(255,0,0,0.06);
        transform: translateY(-2px);
    }
    .yhgHookTop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }
    .yhgCategoryBadge {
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

    .yhgHookText {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.45;
        margin-bottom: 14px;
    }
    .yhgCardFoot {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .yhgFormatTag {
        font-size: 12px;
        color: #64748b;
    }
    .yhgCopyBtn {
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
    .yhgCopyBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .yhgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .yhgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .yhgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="yhgWrap">
    <div class="yhgHeader">
        <div class="yhgBadge"><i class="fab fa-youtube"></i> 3-Second Retention & Scroll-Stopping Hooks</div>
        <h1 class="yhgTitle">YouTube Hook Generator</h1>
        <p class="yhgSub">Generate high-converting 3-second opening visual hooks for YouTube Long-Form Videos and Shorts categorized across 6 viral psychological frameworks.</p>
    </div>

    <div class="yhgCard">
        <div class="yhgControls">
            <div class="yhgGroup">
                <label class="yhgLabel">Video Topic / Subject</label>
                <input type="text" id="yhgTopic" class="yhgInput" placeholder="e.g. AI Automation, Coding, Investing, Dropshipping..." value="AI Coding Tools in 2026">
            </div>

            <div class="yhgGroup">
                <label class="yhgLabel">Psychological Trigger</label>
                <select id="yhgTrigger" class="yhgSelect">
                    <option value="all" selected>All 6 Triggers</option>
                    <option value="curiosity">Curiosity Gap</option>
                    <option value="warning">Negative / Urgent Warning</option>
                    <option value="authority">Top 1% Authority Framework</option>
                    <option value="debate">Hot Take / Unpopular Opinion</option>
                    <option value="guide">Step-by-Step Cheat Sheet</option>
                </select>
            </div>

            <div class="yhgGroup">
                <label class="yhgLabel">Target Video Format</label>
                <select id="yhgFormat" class="yhgSelect">
                    <option value="all" selected>Long-Form & Shorts</option>
                    <option value="Long-Form">Long-Form Video (0:00 - 0:15)</option>
                    <option value="Shorts">YouTube Shorts (0:00 - 0:03)</option>
                </select>
            </div>

            <button type="button" id="yhgGenerateBtn" class="yhgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Hooks
            </button>
        </div>

        <!-- Generated Hooks Grid -->
        <div id="yhgContainer" class="yhgHooksGrid">
            <!-- Populated via JS -->
        </div>

        <div class="yhgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The 3 Rules of High-Retention YouTube Openers</h4>
            <ul class="yhgGuideList">
                <li><strong>Never Say "Hello Guys and Welcome Back":</strong> Viewers click away in the first 5 seconds if you waste time on generic greetings. State the core value payoff in the first sentence.</li>
                <li><strong>Validate the Thumbnail & Title Immediately:</strong> Ensure the opening 3 seconds directly confirms the premise promised on your thumbnail image.</li>
                <li><strong>Introduce Visual Pattern Interrupts:</strong> Pair spoken words with on-screen text overlays, zoom cuts, or B-roll at second 2.5 to reset viewer focus.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('yhgTopic');
    const triggerSelect = document.getElementById('yhgTrigger');
    const formatSelect = document.getElementById('yhgFormat');
    const generateBtn = document.getElementById('yhgGenerateBtn');
    const container = document.getElementById('yhgContainer');

    const hookTemplates = [
        {
            trigger: 'warning',
            category: 'Urgent Warning',
            catClass: 'catWarning',
            format: 'Long-Form & Shorts',
            template: "If you are still doing {T} the old way, you are falling behind fast."
        },
        {
            trigger: 'curiosity',
            category: 'Curiosity Gap',
            catClass: 'catCuriosity',
            format: 'Shorts',
            template: "The single biggest secret about {T} that top creators never talk about:"
        },
        {
            trigger: 'authority',
            category: 'Authority Blueprint',
            catClass: 'catAuthority',
            format: 'Long-Form',
            template: "How the top 1% master {T} while everyone else stays confused:"
        },
        {
            trigger: 'debate',
            category: 'Unpopular Opinion',
            catClass: 'catDebate',
            format: 'Long-Form & Shorts',
            template: "Unpopular opinion: 90% of what you've been told about {T} is completely wrong."
        },
        {
            trigger: 'guide',
            category: 'Step-by-Step Blueprint',
            catClass: 'catGuide',
            format: 'Long-Form',
            template: "In this video, I'm breaking down the exact 3-step system for {T} in 2026."
        },
        {
            trigger: 'warning',
            category: 'Mistake Callout',
            catClass: 'catWarning',
            format: 'Shorts',
            template: "Stop making this fatal mistake when trying to learn {T}."
        },
        {
            trigger: 'curiosity',
            category: 'Hidden Hack',
            catClass: 'catCuriosity',
            format: 'Long-Form & Shorts',
            template: "I spent 30 days testing every single method for {T}, and the results were shocking:"
        },
        {
            trigger: 'authority',
            category: 'Time Saving Hack',
            catClass: 'catAuthority',
            format: 'Long-Form & Shorts',
            template: "What took me 5 years to learn about {T}, summarized in under 10 minutes:"
        }
    ];

    function generateHooks() {
        const topic = topicInput.value.trim() || 'YouTube Strategy';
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
                <div class="yhgHookCard">
                    <div>
                        <div class="yhgHookTop">
                            <span class="yhgCategoryBadge ${item.catClass}">${item.category}</span>
                            <span class="yhgFormatTag"><i class="fab fa-youtube" style="color: #ff0000; margin-right: 4px;"></i> ${item.format}</span>
                        </div>
                        <div class="yhgHookText">"${hookText}"</div>
                    </div>

                    <div class="yhgCardFoot">
                        <span style="font-size: 11px; color: #94a3b8;">High Retention Opener</span>
                        <button type="button" class="yhgCopyBtn" onclick="copySingleHook(this, '${hookText.replace(/'/g, "\\'")}')">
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
