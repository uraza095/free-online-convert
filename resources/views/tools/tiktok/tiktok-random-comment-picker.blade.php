@extends('layouts.app', ['title' => 'TikTok Random Comment Picker - Free Giveaway & Contest Winner Generator', 'platforms' => $platforms])

@section('content')
<style>
    .rcpWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .rcpHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .rcpBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239,68,68,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #ef4444;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .rcpTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .rcpSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .rcpCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .rcpTextarea {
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
    .rcpTextarea:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239,68,68,0.15);
    }

    .rcpFiltersGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .rcpFiltersGrid { grid-template-columns: 1fr; }
    }
    .rcpGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .rcpLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .rcpInput, .rcpSelect {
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
    .rcpInput:focus, .rcpSelect:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px rgba(239,68,68,0.15);
    }

    .rcpBtn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 50%, #0f172a 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 800;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .rcpBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(239,68,68,0.25);
    }

    /* Winner Showcase Box */
    .rcpWinnerBox {
        background: linear-gradient(135deg, #991b1b 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 28px;
        text-align: center;
        margin-top: 24px;
        display: none;
        animation: fadeIn 0.4s ease-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }
    .rcpWinnerCrown {
        font-size: 42px;
        margin-bottom: 8px;
    }
    .rcpWinnerTitle {
        font-size: 12px;
        font-weight: 800;
        color: #fca5a5;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        margin-bottom: 4px;
    }
    .rcpWinnerName {
        font-size: 28px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 8px;
    }
    .rcpWinnerComment {
        font-size: 15px;
        color: #fecdd3;
        font-style: italic;
        max-width: 600px;
        margin: 0 auto 16px;
        line-height: 1.5;
    }
    .rcpWinnerMeta {
        display: flex;
        justify-content: center;
        gap: 16px;
        font-size: 12px;
        color: #cbd5e1;
    }

    .rcpStatsBar {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 20px;
    }
    @media(max-width: 600px) {
        .rcpStatsBar { grid-template-columns: 1fr; }
    }
    .rcpStatItem {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
    }
    .rcpStatItemTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
    }
    .rcpStatItemVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 2px;
    }

    .rcpGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .rcpGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .rcpGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="rcpWrap">
    <div class="rcpHeader">
        <div class="rcpBadge"><i class="fas fa-trophy"></i> Fair & Transparent Giveaways</div>
        <h1 class="rcpTitle">TikTok Random Comment Picker</h1>
        <p class="rcpSub">Pick fair, randomized giveaway and contest winners from TikTok comments with duplicate filtering, keyword requirements, and tag validation.</p>
    </div>

    <div class="rcpCard">
        <div class="rcpGroup" style="margin-bottom: 16px;">
            <label class="rcpLabel">
                <span><i class="fas fa-list"></i> Paste Comments / Entries (One per line or formatted as <code>@username: comment</code>)</span>
            </label>
            <textarea id="rcpInput" class="rcpTextarea" placeholder="@alex_vids: Love this giveaway! #giveaway @sarah_creates
@emma_style: Pick me please! I really need this #giveaway @johnny
@alex_vids: Posting again for extra luck! #giveaway
@david_fitness: Amazing content brother 🔥
@chloe_dance: Hope I win! #giveaway @maya @dan
@mark_tech: Clean setup man! #giveaway @kevin
@sophia_reads: Count me in for the giveaway #giveaway @lily">@alex_vids: Love this giveaway! #giveaway @sarah_creates
@emma_style: Pick me please! I really need this #giveaway @johnny
@alex_vids: Posting again for extra luck! #giveaway
@david_fitness: Amazing content brother 🔥
@chloe_dance: Hope I win! #giveaway @maya @dan
@mark_tech: Clean setup man! #giveaway @kevin
@sophia_reads: Count me in for the giveaway #giveaway @lily</textarea>
        </div>

        <div class="rcpFiltersGrid">
            <div class="rcpGroup">
                <label class="rcpLabel">Filter Duplicate Users</label>
                <select id="rcpFilterDupes" class="rcpSelect">
                    <option value="yes" selected>Yes (1 Entry Per Person)</option>
                    <option value="no">No (Allow Multiple Entries)</option>
                </select>
            </div>

            <div class="rcpGroup">
                <label class="rcpLabel">Required Keyword / Hashtag</label>
                <input type="text" id="rcpRequiredWord" class="rcpInput" placeholder="e.g. #giveaway (Optional)" value="#giveaway">
            </div>

            <div class="rcpGroup">
                <label class="rcpLabel">Min. Friend Tags (@)</label>
                <select id="rcpMinTags" class="rcpSelect">
                    <option value="0">0 (No Tag Requirement)</option>
                    <option value="1" selected>At least 1 Tag (@friend)</option>
                    <option value="2">At least 2 Tags</option>
                    <option value="3">At least 3 Tags</option>
                </select>
            </div>
        </div>

        <button id="rcpPickBtn" class="rcpBtn">
            <i class="fas fa-dice"></i> Pick Random Contest Winner!
        </button>

        <div id="rcpWinnerBox" class="rcpWinnerBox">
            <div class="rcpWinnerCrown">👑</div>
            <div class="rcpWinnerTitle">Official Giveaway Winner</div>
            <div id="rcpWinnerName" class="rcpWinnerName">@chloe_dance</div>
            <div id="rcpWinnerComment" class="rcpWinnerComment">"Hope I win! #giveaway @maya @dan"</div>
            <div class="rcpWinnerMeta">
                <span><i class="fas fa-check-circle" style="color: #4ade80;"></i> Verified Requirements Passed</span>
                <span id="rcpWinnerSeed">Entry #4</span>
            </div>
        </div>

        <div class="rcpStatsBar">
            <div class="rcpStatItem">
                <div class="rcpStatItemTitle">Total Comments</div>
                <div id="rcpTotalRaw" class="rcpStatItemVal">7</div>
            </div>

            <div class="rcpStatItem">
                <div class="rcpStatItemTitle">Qualified Entries</div>
                <div id="rcpTotalQualified" class="rcpStatItemVal">5</div>
            </div>

            <div class="rcpStatItem">
                <div class="rcpStatItemTitle">Filtered Out</div>
                <div id="rcpTotalFiltered" class="rcpStatItemVal">2</div>
            </div>
        </div>

        <div class="rcpGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ef4444;"></i> Tips for Running Compliant TikTok Giveaways</h4>
            <ul class="rcpGuideList">
                <li><strong>Clear Entry Rules:</strong> Always specify the exact cutoff date, minimum tags required, and hashtag phrase in your video description.</li>
                <li><strong>Record Your Screen:</strong> Screen record the comment picking process and post it as a proof video or Instagram story to ensure complete transparency with your audience.</li>
                <li><strong>Follow TikTok Community Guidelines:</strong> State clearly that TikTok is not a sponsor or affiliated with your giveaway promotion.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputArea = document.getElementById('rcpInput');
    const filterDupesSelect = document.getElementById('rcpFilterDupes');
    const requiredWordInput = document.getElementById('rcpRequiredWord');
    const minTagsSelect = document.getElementById('rcpMinTags');
    const pickBtn = document.getElementById('rcpPickBtn');
    const winnerBox = document.getElementById('rcpWinnerBox');

    function parseEntries() {
        const lines = inputArea.value.split('\n').map(l => l.trim()).filter(l => l.length > 0);
        const filterDupes = filterDupesSelect.value === 'yes';
        const reqWord = requiredWordInput.value.trim().toLowerCase();
        const minTags = parseInt(minTagsSelect.value) || 0;

        const seenUsers = new Set();
        const qualified = [];

        lines.forEach((line, index) => {
            let username = "User_" + (index + 1);
            let commentText = line;

            if (line.includes(':')) {
                const parts = line.split(':');
                username = parts[0].trim();
                commentText = parts.slice(1).join(':').trim();
            }

            // Keyword filter
            if (reqWord && !line.toLowerCase().includes(reqWord)) {
                return;
            }

            // Tag filter (@)
            const tagMatches = (line.match(/@[a-zA-Z0-9._]+/g) || []);
            // Subtract author username tag if line starts with @username:
            const actualTagsCount = line.includes(':') ? Math.max(0, tagMatches.length - 1) : tagMatches.length;

            if (actualTagsCount < minTags) {
                return;
            }

            // Duplicate user filter
            const normUser = username.toLowerCase();
            if (filterDupes && seenUsers.has(normUser)) {
                return;
            }
            seenUsers.add(normUser);

            qualified.push({
                username: username,
                comment: commentText,
                raw: line,
                index: index + 1
            });
        });

        document.getElementById('rcpTotalRaw').textContent = lines.length;
        document.getElementById('rcpTotalQualified').textContent = qualified.length;
        document.getElementById('rcpTotalFiltered').textContent = lines.length - qualified.length;

        return qualified;
    }

    pickBtn.addEventListener('click', function() {
        const qualified = parseEntries();

        if (qualified.length === 0) {
            alert('No comments met your qualification requirements. Check your keyword or tag filters.');
            return;
        }

        pickBtn.disabled = true;
        pickBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Shuffling Entries...';

        let count = 0;
        const interval = setInterval(() => {
            const temp = qualified[Math.floor(Math.random() * qualified.length)];
            winnerBox.style.display = 'block';
            document.getElementById('rcpWinnerName').textContent = temp.username;
            document.getElementById('rcpWinnerComment').textContent = `"${temp.comment}"`;
            count++;

            if (count > 15) {
                clearInterval(interval);
                const winner = qualified[Math.floor(Math.random() * qualified.length)];
                document.getElementById('rcpWinnerName').textContent = winner.username;
                document.getElementById('rcpWinnerComment').textContent = `"${winner.comment}"`;
                document.getElementById('rcpWinnerSeed').textContent = `Entry #${winner.index}`;
                pickBtn.disabled = false;
                pickBtn.innerHTML = '<i class="fas fa-dice"></i> Pick Another Winner!';
            }
        }, 100);
    });

    inputArea.addEventListener('input', parseEntries);
    filterDupesSelect.addEventListener('change', parseEntries);
    requiredWordInput.addEventListener('input', parseEntries);
    minTagsSelect.addEventListener('change', parseEntries);

    parseEntries();
});
</script>
@endpush
@endsection
