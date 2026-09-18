@extends('layouts.app', ['title' => 'Twitter (X) Hashtag Analyzer - Algorithm Reach & Spam Risk Checker', 'platforms' => $platforms])

@section('content')
<style>
    .thaWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .thaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .thaBadge {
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
    .thaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .thaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .thaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .thaTextarea {
        width: 100%;
        min-height: 120px;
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
    .thaTextarea:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Scoreboard */
    .thaScoreGrid {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1fr;
        gap: 16px;
        margin: 24px 0;
    }
    @media(max-width: 768px) {
        .thaScoreGrid { grid-template-columns: 1fr; }
    }
    .thaScoreCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .thaScoreMain {
        font-size: 38px;
        font-weight: 900;
        line-height: 1;
        margin-bottom: 6px;
    }
    .scoreGood { color: #16a34a; }
    .scoreWarn { color: #d97706; }
    .scoreBad { color: #dc2626; }

    .thaScoreLabel {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .thaScoreDesc {
        font-size: 12px;
        color: #475569;
        margin-top: 6px;
    }

    /* Audit Breakdown */
    .thaAuditBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .thaAuditTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .thaAuditList {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .thaAuditItem {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        background: #f8fafc;
        border-radius: 10px;
        font-size: 13.5px;
    }
    .thaStatusBadge {
        font-size: 12px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 99px;
    }
    .badgePass { background: rgba(22, 163, 74, 0.12); color: #16a34a; }
    .badgeWarn { background: rgba(217, 119, 6, 0.12); color: #d97706; }
    .badgeFail { background: rgba(220, 38, 38, 0.12); color: #dc2626; }

    .thaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .thaGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .thaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="thaWrap">
    <div class="thaHeader">
        <div class="thaBadge"><i class="fab fa-x-twitter"></i> X (Twitter) Algorithm Reach & Spam Auditor</div>
        <h1 class="thaTitle">Twitter Hashtag Analyzer</h1>
        <p class="thaSub">Analyze your tweet's hashtags to check compliance with X's 1-2 tag algorithm reach rules, spam penalty risk, character consumption, and readability.</p>
    </div>

    <div class="thaCard">
        <label class="thaLabel" style="display: block; margin-bottom: 8px; font-weight: 700; color: #334155;">
            Paste Your Tweet or Hashtags Below
        </label>
        <textarea id="thaInput" class="thaTextarea" placeholder="e.g. Excited to launch our new AI tool today! Check out how it speeds up your workflow: https://example.com #AI #Productivity #TechNews #BuildInPublic">Excited to announce our new AI analytics suite for content creators! 🚀 Test it out today: https://example.com #ArtificialIntelligence #TechNews</textarea>

        <!-- Calculated Score Dashboard -->
        <div class="thaScoreGrid">
            <div class="thaScoreCard">
                <div class="thaScoreMain scoreGood" id="thaOverallScore">95/100</div>
                <div class="thaScoreLabel">Hashtag Reach Score</div>
                <div class="thaScoreDesc" id="thaScoreDesc">Optimal algorithm distribution tier.</div>
            </div>

            <div class="thaScoreCard">
                <div class="thaScoreMain" style="color: #0284c7;" id="thaTagCount">2 Tags</div>
                <div class="thaScoreLabel">Detected Hashtags</div>
                <div class="thaScoreDesc" id="thaTagCountDesc">Within recommended 1-2 limit</div>
            </div>

            <div class="thaScoreCard">
                <div class="thaScoreMain" style="color: #0f172a;" id="thaCharCount">38 Chars</div>
                <div class="thaScoreLabel">Hashtag Character Footprint</div>
                <div class="thaScoreDesc">13.5% of 280-char limit</div>
            </div>
        </div>

        <!-- Audit Breakdown Checklist -->
        <div class="thaAuditBox">
            <div class="thaAuditTitle"><i class="fas fa-list-check" style="color: #0284c7;"></i> Algorithm Compliance Checklist</div>
            <div class="thaAuditList">
                <div class="thaAuditItem">
                    <span><strong>Tag Density Count:</strong> Optimal 1 to 2 hashtags per tweet</span>
                    <span class="thaStatusBadge badgePass" id="checkDensity">Pass (2 Tags)</span>
                </div>

                <div class="thaAuditItem">
                    <span><strong>Spam Penalty Risk:</strong> 4+ hashtags trigger algorithm suppression</span>
                    <span class="thaStatusBadge badgePass" id="checkSpam">Low Risk</span>
                </div>

                <div class="thaAuditItem">
                    <span><strong>CamelCase Readability:</strong> Accessibility & screen-reader formatting</span>
                    <span class="thaStatusBadge badgePass" id="checkCamel">Compliant</span>
                </div>

                <div class="thaAuditItem">
                    <span><strong>280-Character Budget:</strong> Hashtags leave ample room for core message</span>
                    <span class="thaStatusBadge badgePass" id="checkBudget">Well Balanced</span>
                </div>
            </div>
        </div>

        <div class="thaGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Why Tweet Hashtag Density Matters</h4>
            <ul class="thaGuideList">
                <li><strong>The 1 to 2 Tag Sweet Spot:</strong> Official X analytics confirm that tweets with 1–2 hashtags receive up to <strong>21% higher engagement</strong> than tweets with 3+ hashtags. Adding 4 or more tags looks spammy and triggers penalty filters in the "For You" algorithm.</li>
                <li><strong>Hashtag Placement:</strong> Place hashtags naturally within the sentence or cleanly grouped at the very bottom after your call-to-action.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_26d68c10" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Analyze Hashtag
            </button>
            <button type="button" id="btnResetTool_26d68c10" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputEl = document.getElementById('thaInput');

    const overallScoreEl = document.getElementById('thaOverallScore');
    const scoreDescEl = document.getElementById('thaScoreDesc');
    const tagCountEl = document.getElementById('thaTagCount');
    const tagCountDescEl = document.getElementById('thaTagCountDesc');
    const charCountEl = document.getElementById('thaCharCount');

    const checkDensity = document.getElementById('checkDensity');
    const checkSpam = document.getElementById('checkSpam');
    const checkCamel = document.getElementById('checkCamel');
    const checkBudget = document.getElementById('checkBudget');

    function analyzeHashtags() {
        const text = inputEl.value;
        const totalChars = text.length;

        // Extract hashtags
        const matches = text.match(/#[a-zA-Z0-9_]+/g) || [];
        const count = matches.length;

        const hashtagCharTotal = matches.reduce((acc, tag) => acc + tag.length, 0);

        tagCountEl.textContent = `${count} ${count === 1 ? 'Tag' : 'Tags'}`;
        charCountEl.textContent = `${hashtagCharTotal} Chars`;

        let score = 100;

        // Density & Spam checks
        if (count === 0) {
            score = 80;
            checkDensity.className = 'thaStatusBadge badgeWarn';
            checkDensity.textContent = 'No Hashtags';
            checkSpam.className = 'thaStatusBadge badgePass';
            checkSpam.textContent = 'Zero Risk';
            tagCountDescEl.textContent = 'Add 1-2 tags for topic discovery';
        } else if (count <= 2) {
            score = 95;
            checkDensity.className = 'thaStatusBadge badgePass';
            checkDensity.textContent = `Optimal (${count} Tags)`;
            checkSpam.className = 'thaStatusBadge badgePass';
            checkSpam.textContent = 'Low Risk';
            tagCountDescEl.textContent = 'Within recommended 1-2 limit';
        } else if (count === 3) {
            score = 75;
            checkDensity.className = 'thaStatusBadge badgeWarn';
            checkDensity.textContent = 'Borderline (3 Tags)';
            checkSpam.className = 'thaStatusBadge badgeWarn';
            checkSpam.textContent = 'Moderate Risk';
            tagCountDescEl.textContent = 'Consider reducing to 2 tags';
        } else {
            score = Math.max(30, 60 - (count * 5));
            checkDensity.className = 'thaStatusBadge badgeFail';
            checkDensity.textContent = `Over-Tagged (${count} Tags)`;
            checkSpam.className = 'thaStatusBadge badgeFail';
            checkSpam.textContent = 'High Penalty Risk';
            tagCountDescEl.textContent = 'Excessive tags hurt algorithm reach';
        }

        // CamelCase Check
        const hasPascal = matches.every(tag => {
            const clean = tag.substring(1);
            return clean.length <= 4 || /[a-z][A-Z]/.test(clean);
        });

        if (count > 0 && !hasPascal) {
            score -= 10;
            checkCamel.className = 'thaStatusBadge badgeWarn';
            checkCamel.textContent = 'Use #CamelCase';
        } else {
            checkCamel.className = 'thaStatusBadge badgePass';
            checkCamel.textContent = 'Compliant';
        }

        // 280 Budget
        if (totalChars > 280) {
            score -= 15;
            checkBudget.className = 'thaStatusBadge badgeFail';
            checkBudget.textContent = 'Exceeds 280 Chars';
        } else {
            checkBudget.className = 'thaStatusBadge badgePass';
            checkBudget.textContent = `${totalChars}/280 Chars`;
        }

        overallScoreEl.textContent = `${score}/100`;
        if (score >= 85) {
            overallScoreEl.className = 'thaScoreMain scoreGood';
            scoreDescEl.textContent = '🔥 Optimal algorithm reach & engagement.';
        } else if (score >= 65) {
            overallScoreEl.className = 'thaScoreMain scoreWarn';
            scoreDescEl.textContent = '⚠️ Minor adjustments recommended.';
        } else {
            overallScoreEl.className = 'thaScoreMain scoreBad';
            scoreDescEl.textContent = '🚨 High spam penalty risk. Remove excess tags.';
        }
    }

    inputEl.addEventListener('input', analyzeHashtags);
    analyzeHashtags();

    const btnSubmit = document.getElementById('btnSubmitTool_26d68c10');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            analyzeHashtags();
        });
    }
    const btnReset = document.getElementById('btnResetTool_26d68c10');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            analyzeHashtags();
        });
    }
});
</script>
@endpush
@endsection
