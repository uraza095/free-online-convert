@extends('layouts.app', ['title' => 'Instagram Hashtag Extractor - Extract & Clean Instagram Tags', 'platforms' => $platforms])

@section('content')
<style>
    .iheWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .iheHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iheBadge {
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
    .iheTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iheSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iheCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .iheTextarea {
        width: 100%;
        min-height: 140px;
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
    .iheTextarea:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Stats bar */
    .iheStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .iheStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .iheStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
    }
    .iheStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }
    .iheStatLabel {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Action bar */
    .iheActionRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
    }
    .iheBtnsGroup {
        display: flex;
        gap: 8px;
    }
    .iheSmallBtn {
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
    .iheSmallBtnPrimary {
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 100%);
        color: #fff;
        border: none;
    }
    .iheSmallBtnPrimary:hover {
        opacity: 0.95;
    }

    /* Tags Output Container */
    .iheTagsContainer {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        min-height: 80px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .iheTagPill {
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
        transition: all 0.15s;
        cursor: pointer;
    }
    .iheTagPill:hover {
        border-color: #e1306c;
        background: #fff1f2;
    }
    .iheTagPill.dupe {
        border-color: #fca5a5;
        background: #fef2f2;
        color: #991b1b;
    }

    .iheGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .iheGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .iheGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="iheWrap">
    <div class="iheHeader">
        <div class="iheBadge"><i class="fas fa-tags"></i> Caption Parser & Hashtag Clean-Up</div>
        <h1 class="iheTitle">Instagram Hashtag Extractor</h1>
        <p class="iheSub">Extract, de-duplicate, format, and copy all hashtags from any Instagram post caption, comment, or text block with character & 30-tag limit verification.</p>
    </div>

    <div class="iheCard">
        <textarea id="iheInput" class="iheTextarea" placeholder="Paste your Instagram caption, Reel description, or text block containing hashtags here...">Golden hour walk by the ocean today! 🌅✨ Nothing beats these calm evening vibes. Taking time to slow down and recharge.

#photography #sunsetlovers #goldenhour #travelgram #photography #naturelovers #explorepage #sunsetlovers #wanderlust #dailylook #aesthetic #instadaily</textarea>

        <div class="iheStatsGrid">
            <div class="iheStatCard">
                <div id="iheTotalTags" class="iheStatVal">12</div>
                <div class="iheStatLabel">Total Hashtags</div>
            </div>
            <div class="iheStatCard">
                <div id="iheUniqueTags" class="iheStatVal">10</div>
                <div class="iheStatLabel">Unique Tags</div>
            </div>
            <div class="iheStatCard">
                <div id="iheDupeCount" class="iheStatVal" style="color: #ef4444;">2</div>
                <div class="iheStatLabel">Duplicates Found</div>
            </div>
            <div class="iheStatCard">
                <div id="iheLimitStatus" class="iheStatVal" style="color: #22c55e;">10 / 30</div>
                <div class="iheStatLabel">IG Limit (Max 30)</div>
            </div>
        </div>

        <div class="iheActionRow">
            <div style="font-size: 13px; font-weight: 700; color: #0f172a;">Extracted Hashtags:</div>
            <div class="iheBtnsGroup">
                <button id="iheSortBtn" class="iheSmallBtn"><i class="fas fa-arrow-down-a-z"></i> Sort A-Z</button>
                <button id="iheCopyUniqueBtn" class="iheSmallBtn iheSmallBtnPrimary"><i class="fas fa-copy"></i> Copy Unique Hashtags</button>
            </div>
        </div>

        <div id="iheTagsContainer" class="iheTagsContainer">
            <!-- Rendered by JS -->
        </div>

        <div class="iheGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> Why Remove Duplicate Instagram Hashtags?</h4>
            <ul class="iheGuideList">
                <li><strong>Wasted Tag Slots:</strong> Instagram strictly caps posts at 30 hashtags. Repeating the same tag multiple times wastes valuable keyword opportunities without increasing Reach.</li>
                <li><strong>Clean Caption SEO:</strong> Removing duplicates and spammy spacing improves readability and ensures Instagram's recommendation algorithm indexes your topic accurately.</li>
            </ul>
        </div>

        <!-- Related Instagram Tools -->
        <div style="margin-top: 28px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
                <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #0f172a;">
                    <i class="fas fa-layer-group" style="color: #e1306c; margin-right: 6px;"></i> Related Instagram Creator Tools
                </h3>
                <a href="/instagram" style="font-size: 13px; font-weight: 600; color: #e1306c; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                    View All Tools <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                </a>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 12px;">
                <a href="/instagram-caption-analyzer" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-magnifying-glass-chart" style="color: #e1306c; margin-right: 6px;"></i> Caption Analyzer</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Audit hook strength, 125-char feed cutoff, and keyword SEO.</div>
                </a>
                <a href="/instagram-reel-script-generator" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-file-lines" style="color: #833ab4; margin-right: 6px;"></i> Reel Script Generator</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Create 4-part short video screenplays with hooks and directions.</div>
                </a>
                <a href="/instagram-caption-generator" style="display: block; padding: 12px 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                    <div style="font-weight: 600; font-size: 13.5px; margin-bottom: 3px; color: #0f172a;"><i class="fas fa-pen-nib" style="color: #fd1d1d; margin-right: 6px;"></i> Caption Generator</div>
                    <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Generate engaging caption copy with tone and emoji styling.</div>
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('iheInput');
    const totalEl = document.getElementById('iheTotalTags');
    const uniqueEl = document.getElementById('iheUniqueTags');
    const dupeEl = document.getElementById('iheDupeCount');
    const limitEl = document.getElementById('iheLimitStatus');
    const container = document.getElementById('iheTagsContainer');
    const copyUniqueBtn = document.getElementById('iheCopyUniqueBtn');
    const sortBtn = document.getElementById('iheSortBtn');

    let currentUniqueList = [];
    let isSorted = false;

    function extractHashtags() {
        const text = input.value;
        const matches = text.match(/#[a-zA-Z0-9_]+/g) || [];

        const tagCounts = {};
        matches.forEach(t => {
            const norm = t.toLowerCase();
            tagCounts[norm] = (tagCounts[norm] || 0) + 1;
        });

        const uniqueTags = Object.keys(tagCounts);
        const dupes = matches.length - uniqueTags.length;

        totalEl.textContent = matches.length;
        uniqueEl.textContent = uniqueTags.length;
        dupeEl.textContent = dupes;

        if (uniqueTags.length > 30) {
            limitEl.textContent = `${uniqueTags.length} / 30 (Over Limit!)`;
            limitEl.style.color = '#ef4444';
        } else {
            limitEl.textContent = `${uniqueTags.length} / 30`;
            limitEl.style.color = '#22c55e';
        }

        currentUniqueList = isSorted ? [...uniqueTags].sort() : uniqueTags;

        if (matches.length === 0) {
            container.innerHTML = '<div style="color: #94a3b8; font-size: 13px; margin: auto;">No hashtags found in your text.</div>';
            return;
        }

        container.innerHTML = matches.map(tag => {
            const norm = tag.toLowerCase();
            const count = tagCounts[norm];
            const isDupe = count > 1;
            return `
                <div class="iheTagPill ${isDupe ? 'dupe' : ''}" onclick="copySingleTag('${tag}')" title="Click to copy single tag">
                    <span>${tag}</span>
                    ${isDupe ? `<span style="font-size: 10px; font-weight: 800; background: #fee2e2; padding: 2px 6px; border-radius: 99px;">${count}x</span>` : ''}
                </div>
            `;
        }).join('');
    }

    window.copySingleTag = function(tag) {
        navigator.clipboard.writeText(tag);
    };

    copyUniqueBtn.addEventListener('click', function() {
        if (currentUniqueList.length === 0) return;
        const text = currentUniqueList.join(' ');
        navigator.clipboard.writeText(text).then(() => {
            const orig = copyUniqueBtn.innerHTML;
            copyUniqueBtn.innerHTML = '<i class="fas fa-check"></i> Copied Unique Tags!';
            setTimeout(() => copyUniqueBtn.innerHTML = orig, 2000);
        });
    });

    sortBtn.addEventListener('click', function() {
        isSorted = !isSorted;
        sortBtn.innerHTML = isSorted ? '<i class="fas fa-bars"></i> Original Order' : '<i class="fas fa-arrow-down-a-z"></i> Sort A-Z';
        extractHashtags();
    });

    input.addEventListener('input', extractHashtags);
    extractHashtags();
});
</script>
@endpush
@endsection
