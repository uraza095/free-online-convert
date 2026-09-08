@extends('layouts.app', ['title' => 'Twitter (X) Hashtag Generator - Viral & Trending Hashtags', 'platforms' => $platforms])

@section('content')
<style>
    .thgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .thgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .thgBadge {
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
    .thgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .thgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .thgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .thgGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .thgGridInputs { grid-template-columns: 1fr; }
    }
    .thgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .thgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .thgInput, .thgSelect {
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
    .thgInput:focus, .thgSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .thgBtn {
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
    .thgBtn:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(2, 132, 199, 0.25);
    }

    /* Results */
    .thgResults {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin-top: 24px;
    }
    .thgClusterCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .thgClusterHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
    }
    .thgClusterTitle {
        font-size: 13.5px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .thgBatchBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .thgBatchBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .thgTagGrid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .thgTagPill {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0284c7;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .thgTagPill:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #ffffff;
        transform: translateY(-1px);
    }

    .thgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .thgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .thgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-line-height: 1.6;
    }
</style>

<div class="thgWrap">
    <div class="thgHeader">
        <div class="thgBadge"><i class="fab fa-x-twitter"></i> X (Twitter) Algorithm Reach Optimizer</div>
        <h1 class="thgTitle">Twitter Hashtag Generator</h1>
        <p class="thgSub">Generate high-reach, viral, and topic-specific hashtags for X (Twitter) categorized by Trending Topics, Industry Authority, and Community Engagement.</p>
    </div>

    <div class="thgCard">
        <div class="thgGridInputs">
            <div class="thgGroup">
                <label class="thgLabel">Tweet Topic or Keyword</label>
                <input type="text" id="thgTopic" class="thgInput" placeholder="e.g. Artificial Intelligence, SaaS Growth, Web3">
            </div>

            <div class="thgGroup">
                <label class="thgLabel">Content Category</label>
                <select id="thgCategory" class="thgSelect">
                    <option value="tech" selected>Tech & AI</option>
                    <option value="business">Business & Finance</option>
                    <option value="crypto">Crypto & Web3</option>
                    <option value="creator">Creator & Marketing</option>
                    <option value="lifestyle">News & Lifestyle</option>
                </select>
            </div>

            <div class="thgGroup">
                <label class="thgLabel">Formatting Style</label>
                <select id="thgStyle" class="thgSelect">
                    <option value="pascal" selected>#CamelCase (Clean)</option>
                    <option value="lower">#lowercase</option>
                </select>
            </div>
        </div>

        <button type="button" class="thgBtn" id="thgSubmitBtn">
            <i class="fas fa-hashtag"></i> Generate Twitter (X) Hashtags
        </button>

        <div class="thgResults" id="thgResultsContainer">
            <!-- Populated via JS -->
        </div>

        <div class="thgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The Official X (Twitter) Hashtag Best Practices</h4>
            <ul class="thgGuideList">
                <li><strong>The 1 to 2 Hashtag Rule:</strong> Official data from X shows that tweets with <strong>1 to 2 hashtags receive 21% more engagement</strong> than tweets with 3 or more. Over-tagging is penalized by the algorithm as spam.</li>
                <li><strong>CamelCase for Readability:</strong> Always capitalize each word in a hashtag (e.g. <code>#ArtificialIntelligence</code> instead of <code>#artificialintelligence</code>) for higher accessibility and screen-reader compatibility.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('thgTopic');
    const categorySelect = document.getElementById('thgCategory');
    const styleSelect = document.getElementById('thgStyle');
    const btn = document.getElementById('thgSubmitBtn');
    const container = document.getElementById('thgResultsContainer');

    function cleanTag(str, isLower) {
        let clean = str.replace(/[^a-zA-Z0-9]/g, '');
        if (isLower) clean = clean.toLowerCase();
        return clean ? '#' + clean : '';
    }

    function toCamelCase(str) {
        return str.replace(/(?:^\w|[A-Z]|\b\w)/g, function(word, index) {
            return word.toUpperCase();
        }).replace(/\s+/g, '');
    }

    function generateTags() {
        const rawTopic = topicInput.value.trim() || 'AI Tools';
        const isLower = styleSelect.value === 'lower';
        const formattedTopic = isLower ? rawTopic.toLowerCase().replace(/\s+/g, '') : toCamelCase(rawTopic);

        const clusters = [
            {
                title: "🔥 Real-Time Viral & High-Reach Tags",
                icon: "fa-fire",
                tags: [
                    `#${formattedTopic}`,
                    `#${formattedTopic}Trends`,
                    `#ViralTwitter`,
                    `#TechNews`,
                    `#TrendingNow`,
                    `#MustRead`
                ]
            },
            {
                title: "🏛️ Industry & Niche Authority Tags",
                icon: "fa-certificate",
                tags: [
                    `#${formattedTopic}Tips`,
                    `#BuildInPublic`,
                    `#IndieHackers`,
                    `#TechCommunity`,
                    `#FutureOfTech`,
                    `#Productivity`
                ]
            },
            {
                title: "💬 Community & Conversation Starters",
                icon: "fa-comments",
                tags: [
                    `#TwitterTech`,
                    `#DevCommunity`,
                    `#Founders`,
                    `#MarketingTwitter`,
                    `#LearnInPublic`,
                    `#DailyTips`
                ]
            }
        ];

        container.innerHTML = clusters.map(c => {
            const tagListStr = c.tags.join(' ');
            return `
                <div class="thgClusterCard">
                    <div class="thgClusterHeader">
                        <div class="thgClusterTitle"><i class="fas ${c.icon}" style="color: #0284c7;"></i> ${c.title}</div>
                        <button type="button" class="thgBatchBtn" onclick="copyThgBatch(this, '${tagListStr}')">
                            <i class="far fa-copy"></i> Copy All (${c.tags.length})
                        </button>
                    </div>
                    <div class="thgTagGrid">
                        ${c.tags.map(t => `
                            <div class="thgTagPill" onclick="copySingleTag(this, '${t}')">
                                <span>${t}</span>
                                <i class="far fa-copy" style="font-size: 11px; opacity: 0.7;"></i>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `;
        }).join('');
    }

    window.copySingleTag = function(el, tag) {
        navigator.clipboard.writeText(tag).then(() => {
            const orig = el.innerHTML;
            el.innerHTML = '<i class="fas fa-check"></i> Copied';
            el.style.background = '#16a34a';
            el.style.borderColor = '#16a34a';
            el.style.color = '#fff';
            setTimeout(() => {
                el.innerHTML = orig;
                el.style.background = '#fff';
                el.style.borderColor = '#e2e8f0';
                el.style.color = '#0284c7';
            }, 1500);
        });
    };

    window.copyThgBatch = function(btn, str) {
        navigator.clipboard.writeText(str).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#fff';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#fff';
                btn.style.borderColor = '#cbd5e1';
                btn.style.color = '#475569';
            }, 2000);
        });
    };

    btn.addEventListener('click', generateTags);
    generateTags();
});
</script>
@endpush
@endsection
