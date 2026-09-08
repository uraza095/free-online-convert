@extends('layouts.app', ['title' => 'Twitter (X) Hashtag Counter - Character & Tag Density Tracker', 'platforms' => $platforms])

@section('content')
<style>
    .thcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .thcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .thcBadge {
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
    .thcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .thcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .thcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .thcTextarea {
        width: 100%;
        min-height: 130px;
        padding: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 14.5px;
        font-family: inherit;
        color: #0f172a;
        outline: none;
        resize: vertical;
        transition: all 0.2s;
    }
    .thcTextarea:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Scoreboard */
    .thcScoreGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .thcScoreGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .thcScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .thcScoreMain {
        font-size: 32px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 4px;
        color: #0284c7;
    }
    .thcScoreLabel {
        font-size: 11.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Extracted Hashtags Table */
    .thcTableBox {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .thcTableTitle {
        background: #f1f5f9;
        padding: 14px 18px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .thcCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .thcCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .thcTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .thcTable th {
        background: #ffffff;
        padding: 10px 18px;
        font-weight: 800;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
    }
    .thcTable td {
        padding: 10px 18px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .thcTable tr:last-child td {
        border-bottom: none;
    }

    .thcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .thcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .thcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="thcWrap">
    <div class="thcHeader">
        <div class="thcBadge"><i class="fab fa-x-twitter"></i> Character & Hashtag Extraction Engine</div>
        <h1 class="thcTitle">Twitter Hashtag Counter</h1>
        <p class="thcSub">Count and extract all hashtags from your tweets or threads, monitor unique vs. duplicate tags, and track your remaining 280-character budget in real time.</p>
    </div>

    <div class="thcCard">
        <label class="thcLabel" style="display: block; margin-bottom: 8px; font-weight: 700; color: #334155;">
            Paste Your Tweet or Thread Text Below
        </label>
        <textarea id="thcInput" class="thcTextarea" placeholder="Type or paste your tweet with hashtags...">Breaking: We just shipped our brand new AI workflow engine! 🚀

Here's how it saves you 10+ hours every week. #AI #Productivity #BuildInPublic #AI</textarea>

        <!-- Calculated Score Dashboard -->
        <div class="thcScoreGrid">
            <div class="thcScoreCard">
                <div class="thcScoreMain" id="thcTotalTags">4</div>
                <div class="thcScoreLabel">Total Hashtags</div>
            </div>

            <div class="thcScoreCard">
                <div class="thcScoreMain" style="color: #16a34a;" id="thcUniqueTags">3</div>
                <div class="thcScoreLabel">Unique Hashtags</div>
            </div>

            <div class="thcScoreCard">
                <div class="thcScoreMain" style="color: #0f172a;" id="thcCharCount">137 / 280</div>
                <div class="thcScoreLabel">Tweet Characters</div>
            </div>

            <div class="thcScoreCard">
                <div class="thcScoreMain" style="color: #6366f1;" id="thcTagDensity">25.5%</div>
                <div class="thcScoreLabel">Tag Density %</div>
            </div>
        </div>

        <!-- Extracted Hashtags Table -->
        <div class="thcTableBox">
            <div class="thcTableTitle">
                <span><i class="fas fa-table-list" style="color: #0284c7;"></i> Extracted Hashtag Inventory</span>
                <button type="button" class="thcCopyBtn" id="thcCopyAllBtn">
                    <i class="far fa-copy"></i> Copy All Unique Tags
                </button>
            </div>
            <table class="thcTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Hashtag</th>
                        <th>Frequency</th>
                        <th>Length</th>
                    </tr>
                </thead>
                <tbody id="thcTableBody">
                    <!-- Populated via JS -->
                </tbody>
            </table>
        </div>

        <div class="thcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Why Tracking Hashtag Frequency is Crucial</h4>
            <ul class="thcGuideList">
                <li><strong>Avoid Accidental Duplicate Tags:</strong> Repeating the exact same hashtag in a single tweet wastes valuable characters without providing any additional algorithmic benefit.</li>
                <li><strong>Character Footprint Conservation:</strong> Standard tweets have a 280-character limit. Monitoring your hashtag character footprint ensures you have enough room for meaningful commentary and links.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputEl = document.getElementById('thcInput');
    const totalTagsEl = document.getElementById('thcTotalTags');
    const uniqueTagsEl = document.getElementById('thcUniqueTags');
    const charCountEl = document.getElementById('thcCharCount');
    const tagDensityEl = document.getElementById('thcTagDensity');
    const tableBody = document.getElementById('thcTableBody');
    const copyAllBtn = document.getElementById('thcCopyAllBtn');

    let uniqueTagList = [];

    function countHashtags() {
        const text = inputEl.value;
        const totalChars = text.length;

        // Match hashtags
        const matches = text.match(/#[a-zA-Z0-9_]+/g) || [];
        const totalCount = matches.length;

        // Frequencies
        const freqMap = {};
        let tagCharTotal = 0;

        matches.forEach(tag => {
            tagCharTotal += tag.length;
            const normalized = tag;
            freqMap[normalized] = (freqMap[normalized] || 0) + 1;
        });

        const uniqueKeys = Object.keys(freqMap);
        uniqueTagList = uniqueKeys;

        totalTagsEl.textContent = totalCount;
        uniqueTagsEl.textContent = uniqueKeys.length;
        charCountEl.textContent = `${totalChars} / 280`;

        const density = totalChars > 0 ? ((tagCharTotal / totalChars) * 100).toFixed(1) : '0.0';
        tagDensityEl.textContent = `${density}%`;

        if (uniqueKeys.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="4" style="text-align:center; color:#94a3b8; padding:20px;">No hashtags detected in the text above.</td></tr>`;
            return;
        }

        tableBody.innerHTML = uniqueKeys.map((tag, idx) => {
            const count = freqMap[tag];
            const duplicateNotice = count > 1 ? `<span style="color:#d97706; font-size:11px; margin-left:6px;">(${count}x duplicate)</span>` : '';
            return `
                <tr>
                    <td><strong>${idx + 1}</strong></td>
                    <td style="color:#0284c7; font-weight:800;">${tag} ${duplicateNotice}</td>
                    <td>${count}</td>
                    <td>${tag.length} chars</td>
                </tr>
            `;
        }).join('');
    }

    copyAllBtn.addEventListener('click', function() {
        if (uniqueTagList.length === 0) return;
        const copyStr = uniqueTagList.join(' ');
        navigator.clipboard.writeText(copyStr).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            copyAllBtn.style.background = '#16a34a';
            copyAllBtn.style.borderColor = '#16a34a';
            copyAllBtn.style.color = '#fff';
            setTimeout(() => {
                copyAllBtn.innerHTML = orig;
                copyAllBtn.style.background = '#fff';
                copyAllBtn.style.borderColor = '#cbd5e1';
                copyAllBtn.style.color = '#475569';
            }, 2000);
        });
    });

    inputEl.addEventListener('input', countHashtags);
    countHashtags();
});
</script>
@endpush
@endsection
