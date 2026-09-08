@extends('layouts.app', ['title' => 'Instagram Hashtag Counter - 30-Tag & Character Limit Checker', 'platforms' => $platforms])

@section('content')
<style>
    .ihcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ihcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ihcBadge {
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
    .ihcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ihcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ihcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ihcTextarea {
        width: 100%;
        min-height: 150px;
        padding: 14px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 14px;
        color: #0f172a;
        outline: none;
        resize: vertical;
        margin-bottom: 16px;
        transition: all 0.2s;
    }
    .ihcTextarea:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Counter Gauges Grid */
    .ihcGaugesGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .ihcGaugesGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .ihcGaugeCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .ihcGaugeVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
    }
    .ihcGaugeLabel {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        margin-top: 2px;
    }

    /* Progress bar for 30 tag limit */
    .ihcProgressWrap {
        background: #f1f5f9;
        border-radius: 99px;
        height: 10px;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .ihcProgressBar {
        height: 100%;
        width: 0%;
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%);
        border-radius: 99px;
        transition: width 0.25s ease, background 0.25s ease;
    }

    /* Action bar */
    .ihcActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
    }
    .ihcSmallBtn {
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        transition: all 0.15s;
    }
    .ihcSmallBtnPrimary {
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%);
        color: #fff;
        border: none;
    }
    .ihcSmallBtnPrimary:hover {
        opacity: 0.95;
    }

    /* Tags Preview Container */
    .ihcTagsList {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        min-height: 60px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .ihcTagPill {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .ihcTagPill.dupe {
        border-color: #fca5a5;
        background: #fef2f2;
        color: #991b1b;
    }

    .ihcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ihcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ihcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ihcWrap">
    <div class="ihcHeader">
        <div class="ihcBadge"><i class="fas fa-calculator"></i> Limit Tracker & Character Counter</div>
        <h1 class="ihcTitle">Instagram Hashtag Counter</h1>
        <p class="ihcSub">Track your hashtag count against Instagram's strict 30-tag maximum limit, monitor caption character usage (2,200 limit), and catch duplicate tags before posting.</p>
    </div>

    <div class="ihcCard">
        <textarea id="ihcInput" class="ihcTextarea" placeholder="Type or paste your Instagram caption and hashtags here...">Sunday morning coffee run in the city ☕✨

#coffee #weekendvibes #citylife #coffeetime #aesthetic #morningroutine #cafelife #coffeelover #weekendvibes #latteart #explorepage #dailyvlog</textarea>

        <!-- Limit Progress Bar -->
        <div class="ihcProgressWrap">
            <div id="ihcProgressBar" class="ihcProgressBar"></div>
        </div>

        <div class="ihcGaugesGrid">
            <div class="ihcGaugeCard">
                <div id="ihcTagCount" class="ihcGaugeVal">12 / 30</div>
                <div class="ihcGaugeLabel">Hashtag Count</div>
            </div>
            <div class="ihcGaugeCard">
                <div id="ihcUniqueCount" class="ihcGaugeVal">11</div>
                <div class="ihcGaugeLabel">Unique Tags</div>
            </div>
            <div class="ihcGaugeCard">
                <div id="ihcCharCount" class="ihcGaugeVal">184 / 2200</div>
                <div class="ihcGaugeLabel">Caption Characters</div>
            </div>
            <div class="ihcGaugeCard">
                <div id="ihcDupeCount" class="ihcGaugeVal" style="color: #ef4444;">1</div>
                <div class="ihcGaugeLabel">Duplicates</div>
            </div>
        </div>

        <div class="ihcActionRow">
            <div style="font-size: 13px; font-weight: 700; color: #0f172a;">Live Tag Breakdown:</div>
            <button id="ihcCopyCleanBtn" class="ihcSmallBtn ihcSmallBtnPrimary"><i class="fas fa-copy"></i> Copy Clean Hashtags</button>
        </div>

        <div id="ihcTagsList" class="ihcTagsList">
            <!-- Populated via JS -->
        </div>

        <div class="ihcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> Instagram Limit Quick Rules</h4>
            <ul class="ihcGuideList">
                <li><strong>Strict 30-Tag Limit:</strong> If your caption contains 31 or more hashtags, Instagram will post the caption with all hashtags stripped out completely!</li>
                <li><strong>2,200 Caption Character Limit:</strong> Instagram caps total caption length at 2,200 characters (including spaces, emojis, and hashtags).</li>
                <li><strong>Ideal Tag Quantity:</strong> While 30 tags maximize keyword surface, Instagram creators generally find 5 to 15 highly specific tags yield the strongest engagement.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('ihcInput');
    const tagCountEl = document.getElementById('ihcTagCount');
    const uniqueCountEl = document.getElementById('ihcUniqueCount');
    const charCountEl = document.getElementById('ihcCharCount');
    const dupeCountEl = document.getElementById('ihcDupeCount');
    const progressBar = document.getElementById('ihcProgressBar');
    const tagsContainer = document.getElementById('ihcTagsList');
    const copyCleanBtn = document.getElementById('ihcCopyCleanBtn');

    let uniqueTagList = [];

    function countHashtags() {
        const text = input.value;
        const charLen = text.length;
        const matches = text.match(/#[a-zA-Z0-9_]+/g) || [];

        const tagCounts = {};
        matches.forEach(t => {
            const norm = t.toLowerCase();
            tagCounts[norm] = (tagCounts[norm] || 0) + 1;
        });

        uniqueTagList = Object.keys(tagCounts);
        const dupes = matches.length - uniqueTagList.length;

        // Tag Count Display
        tagCountEl.textContent = `${matches.length} / 30`;
        if (matches.length > 30) {
            tagCountEl.style.color = '#ef4444';
            progressBar.style.background = '#ef4444';
        } else {
            tagCountEl.style.color = '#0f172a';
            progressBar.style.background = 'linear-gradient(135deg, #e1306c 0%, #833ab4 100%)';
        }

        // Progress bar width
        const pct = Math.min(100, (matches.length / 30) * 100);
        progressBar.style.width = pct + '%';

        // Unique & Dupes
        uniqueCountEl.textContent = uniqueTagList.length;
        dupeCountEl.textContent = dupes;

        // Character Count
        charCountEl.textContent = `${charLen} / 2200`;
        charCountEl.style.color = charLen > 2200 ? '#ef4444' : '#0f172a';

        if (matches.length === 0) {
            tagsContainer.innerHTML = '<div style="color: #94a3b8; font-size: 13px; margin: auto;">No hashtags detected.</div>';
            return;
        }

        tagsContainer.innerHTML = matches.map(tag => {
            const norm = tag.toLowerCase();
            const count = tagCounts[norm];
            const isDupe = count > 1;
            return `
                <div class="ihcTagPill ${isDupe ? 'dupe' : ''}">
                    <span>${tag}</span>
                    ${isDupe ? `<span style="font-size: 10px; font-weight: 800; background: #fee2e2; padding: 2px 6px; border-radius: 99px;">${count}x</span>` : ''}
                </div>
            `;
        }).join('');
    }

    copyCleanBtn.addEventListener('click', function() {
        if (uniqueTagList.length === 0) return;
        const text = uniqueTagList.join(' ');
        navigator.clipboard.writeText(text).then(() => {
            const orig = copyCleanBtn.innerHTML;
            copyCleanBtn.innerHTML = '<i class="fas fa-check"></i> Copied Unique Tags!';
            setTimeout(() => copyCleanBtn.innerHTML = orig, 2000);
        });
    });

    input.addEventListener('input', countHashtags);
    countHashtags();
});
</script>
@endpush
@endsection
