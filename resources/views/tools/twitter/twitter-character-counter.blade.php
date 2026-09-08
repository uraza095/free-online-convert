@extends('layouts.app', ['title' => 'Twitter (X) Character Counter - Real-Time 280 Character & Weight Analyzer', 'platforms' => $platforms])

@section('content')
<style>
    .tccWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tccHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tccBadge {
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
    .tccTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tccSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tccCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tccEditorWrap {
        position: relative;
        margin-bottom: 20px;
    }
    .tccTextarea {
        width: 100%;
        min-height: 160px;
        padding: 16px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 15px;
        font-family: inherit;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
        resize: vertical;
        line-height: 1.5;
    }
    .tccTextarea:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    .tccOverLimit {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    }

    /* Stats Grid */
    .tccStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tccStatsGrid { grid-template-columns: 1fr 1fr; }
    }
    .tccStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .tccStatVal {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .tccStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Gauge / Progress Bar */
    .tccProgressSection {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
    }
    .tccProgressMeta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tccProgressBarBg {
        height: 10px;
        background: #e2e8f0;
        border-radius: 99px;
        overflow: hidden;
    }
    .tccProgressBarFill {
        height: 100%;
        background: #16a34a;
        width: 0%;
        transition: width 0.15s, background-color 0.15s;
        border-radius: 99px;
    }

    .tccActions {
        display: flex;
        gap: 12px;
    }
    .tccBtnCopy {
        flex: 1;
        background: #0284c7;
        color: #fff;
        border: none;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tccBtnCopy:hover { background: #0369a1; }
    .tccBtnClear {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tccBtnClear:hover { background: #e2e8f0; color: #0f172a; }

    .tccGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tccGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tccGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tccWrap">
    <div class="tccHeader">
        <div class="tccBadge"><i class="fab fa-x-twitter"></i> Official Twitter Character Algorithm</div>
        <h1 class="tccTitle">Twitter Character Counter</h1>
        <p class="tccSub">Accurately count characters for Twitter/X with official algorithm weighting: URLs counted as exactly 23 chars, CJK glyphs as 2, and standard Latin characters as 1.</p>
    </div>

    <div class="tccCard">
        <div class="tccEditorWrap">
            <textarea id="tccInput" class="tccTextarea" placeholder="Type or paste your tweet here to check exact character limits...">Building in public on X is the fastest way to get real user feedback and validate your product before launch.</textarea>
        </div>

        <div class="tccProgressSection">
            <div class="tccProgressMeta">
                <span id="tccCountRatio">0 / 280 Characters Used</span>
                <span id="tccRemainingText">280 Remaining</span>
            </div>
            <div class="tccProgressBarBg">
                <div id="tccProgressFill" class="tccProgressBarFill"></div>
            </div>
        </div>

        <div class="tccStatsGrid">
            <div class="tccStatCard">
                <div class="tccStatVal" id="tccStatXChars">0</div>
                <div class="tccStatLbl">X Weighted Chars</div>
            </div>
            <div class="tccStatCard">
                <div class="tccStatVal" id="tccStatRawChars">0</div>
                <div class="tccStatLbl">Raw Chars</div>
            </div>
            <div class="tccStatCard">
                <div class="tccStatVal" id="tccStatWords">0</div>
                <div class="tccStatLbl">Words</div>
            </div>
            <div class="tccStatCard">
                <div class="tccStatVal" id="tccStatLinks">0</div>
                <div class="tccStatLbl">URLs (23 Chars Ea)</div>
            </div>
        </div>

        <div class="tccActions">
            <button type="button" class="tccBtnCopy" id="tccCopyBtn">
                <i class="far fa-copy"></i> Copy Tweet Text
            </button>
            <button type="button" class="tccBtnClear" id="tccClearBtn">
                <i class="fas fa-trash-can"></i> Clear
            </button>
        </div>

        <div class="tccGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> How Twitter Weights Characters in 2026</h4>
            <ul class="tccGuideList">
                <li><strong>Every URL Costs Exactly 23 Characters:</strong> Twitter's <code>t.co</code> wrapper standardizes all links (no matter how long or short) to exactly 23 characters.</li>
                <li><strong>Emojis & Non-Latin Scripts:</strong> Emojis, Chinese, Japanese, and Korean (CJK) characters consume 2 characters per glyph.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('tccInput');
    const countRatio = document.getElementById('tccCountRatio');
    const remainingText = document.getElementById('tccRemainingText');
    const progressFill = document.getElementById('tccProgressFill');
    const statXChars = document.getElementById('tccStatXChars');
    const statRawChars = document.getElementById('tccStatRawChars');
    const statWords = document.getElementById('tccStatWords');
    const statLinks = document.getElementById('tccStatLinks');
    const copyBtn = document.getElementById('tccCopyBtn');
    const clearBtn = document.getElementById('tccClearBtn');

    const urlRegex = /(https?:\/\/[^\s]+)/g;

    function calculateTwitterWeight(text) {
        if (!text) return { weighted: 0, raw: 0, words: 0, urls: 0 };

        const rawLength = text.length;
        const words = text.trim() ? text.trim().split(/\s+/).length : 0;
        
        // Find URLs
        const urls = text.match(urlRegex) || [];
        const urlCount = urls.length;

        // Strip URLs and replace with 23 placeholder chars per URL
        const withoutUrls = text.replace(urlRegex, '');
        
        let charWeight = urlCount * 23;
        for (let i = 0; i < withoutUrls.length; i++) {
            const code = withoutUrls.charCodeAt(i);
            // Double weight for CJK and high unicode (emojis/surrogate pairs)
            if ((code >= 0x4E00 && code <= 0x9FFF) || (code >= 0x3400 && code <= 0x4DBF) || (code >= 0xD800 && code <= 0xDFFF)) {
                charWeight += 2;
                if (code >= 0xD800 && code <= 0xDBFF) {
                    i++; // Skip low surrogate
                }
            } else {
                charWeight += 1;
            }
        }

        return {
            weighted: charWeight,
            raw: rawLength,
            words: words,
            urls: urlCount
        };
    }

    function updateStats() {
        const text = input.value;
        const stats = calculateTwitterWeight(text);

        statXChars.textContent = stats.weighted;
        statRawChars.textContent = stats.raw;
        statWords.textContent = stats.words;
        statLinks.textContent = stats.urls;

        const remaining = 280 - stats.weighted;
        countRatio.textContent = `${stats.weighted} / 280 Characters Used`;

        if (remaining < 0) {
            remainingText.textContent = `${Math.abs(remaining)} Over Limit!`;
            remainingText.style.color = '#ef4444';
            progressFill.style.backgroundColor = '#ef4444';
            input.classList.add('tccOverLimit');
        } else {
            remainingText.textContent = `${remaining} Remaining`;
            remainingText.style.color = remaining <= 20 ? '#f59e0b' : '#334155';
            progressFill.style.backgroundColor = remaining <= 20 ? '#f59e0b' : '#16a34a';
            input.classList.remove('tccOverLimit');
        }

        const pct = Math.min(100, Math.round((stats.weighted / 280) * 100));
        progressFill.style.width = pct + '%';
    }

    copyBtn.addEventListener('click', function() {
        navigator.clipboard.writeText(input.value).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            copyBtn.style.background = '#16a34a';
            setTimeout(() => {
                copyBtn.innerHTML = orig;
                copyBtn.style.background = '#0284c7';
            }, 2000);
        });
    });

    clearBtn.addEventListener('click', function() {
        input.value = '';
        updateStats();
    });

    input.addEventListener('input', updateStats);
    updateStats();
});
</script>
@endpush
@endsection
