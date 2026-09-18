@extends('layouts.app', ['title' => 'Instagram Bio Analyzer - Profile SEO & Conversion Audit Tool', 'platforms' => $platforms])

@section('content')
<style>
    .ibaWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ibaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ibaBadge {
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
    .ibaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ibaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ibaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ibaLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .ibaLayout { grid-template-columns: 1fr; }
    }

    .ibaGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }
    .ibaLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .ibaInput, .ibaTextarea {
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
    .ibaTextarea {
        height: 110px;
        resize: vertical;
        line-height: 1.5;
    }
    .ibaInput:focus, .ibaTextarea:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Live Mobile Profile Mockup */
    .ibaMockupBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ibaMockupTop {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 14px;
    }
    .ibaAvatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
        padding: 2px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ibaAvatarInner {
        width: 100%;
        height: 100%;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e1306c;
        font-size: 24px;
    }
    .ibaProfileNames {
        display: flex;
        flex-direction: column;
    }
    .ibaMockUsername {
        font-weight: 800;
        font-size: 15px;
        color: #0f172a;
    }
    .ibaMockNameField {
        font-weight: 600;
        font-size: 13px;
        color: #64748b;
    }
    .ibaBioBody {
        font-size: 13.5px;
        color: #1e293b;
        line-height: 1.45;
        white-space: pre-wrap;
        margin-bottom: 14px;
        min-height: 50px;
    }
    .ibaLinkSticker {
        color: #00376b;
        font-weight: 700;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Score and Checklist Section */
    .ibaAuditBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }
    .ibaAuditHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .ibaAuditScore {
        font-size: 24px;
        font-weight: 900;
        color: #e1306c;
    }
    .ibaChecklist {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .ibaCheckItem {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: #334155;
    }
    .ibaPass { color: #16a34a; font-weight: 700; }
    .ibaFail { color: #dc2626; font-weight: 700; }

    .ibaGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ibaGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ibaGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ibaWrap">
    <div class="ibaHeader">
        <div class="ibaBadge"><i class="fas fa-id-badge"></i> Profile Optimization & Search SEO Auditor</div>
        <h1 class="ibaTitle">Instagram Bio Analyzer</h1>
        <p class="ibaSub">Audit your Instagram profile for search discoverability, character constraints, CTA conversion power, and view a live mobile profile preview.</p>
    </div>

    <div class="ibaCard">
        <div class="ibaLayout">
            <div>
                <div class="ibaGroup">
                    <label class="ibaLabel">
                        <span>Profile Display Name (Search SEO Field)</span>
                        <span id="nameCount" style="color: #64748b;">0 / 30</span>
                    </label>
                    <input type="text" id="ibaName" class="ibaInput" placeholder="e.g. Sarah Jenkins | AI & Content Creator" value="Sarah Jenkins | AI & Content Creator" maxlength="30">
                </div>

                <div class="ibaGroup">
                    <label class="ibaLabel">
                        <span>Bio Description</span>
                        <span id="bioCount" style="color: #64748b;">0 / 150</span>
                    </label>
                    <textarea id="ibaBio" class="ibaTextarea" placeholder="Enter your bio..." maxlength="150">🚀 Helping 50k+ creators scale with AI workflows
✨ Daily prompts, growth case studies & tech hacks
👇 Grab my FREE Viral Reels Toolkit (70+ prompts)</textarea>
                </div>

                <div class="ibaGroup">
                    <label class="ibaLabel">Call-to-Action Link Title</label>
                    <input type="text" id="ibaLink" class="ibaInput" placeholder="e.g. sarahjenkins.com/free-toolkit" value="sarahjenkins.com/free-toolkit">
                </div>

                <!-- Action Button Bar -->
                <div style="display: flex; gap: 12px; margin-bottom: 20px; flex-wrap: wrap;">
                    <button type="button" id="btnAnalyzeBio" style="flex: 1; min-width: 180px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 20px; background: linear-gradient(135deg, #e1306c 0%, #c13584 100%); color: #ffffff; font-size: 14.5px; font-weight: 800; border: none; border-radius: 10px; cursor: pointer; box-shadow: 0 4px 14px rgba(225, 48, 108, 0.25); transition: transform 0.15s;">
                        <i class="fas fa-magnifying-glass-chart"></i> Analyze Bio &amp; Profile
                    </button>
                    <button type="button" id="btnResetBio" style="display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 12px 18px; background: #f1f5f9; color: #475569; font-size: 13.5px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 10px; cursor: pointer;">
                        <i class="fas fa-rotate-left"></i> Reset
                    </button>
                </div>

                <!-- Audit Checklist -->
                <div class="ibaAuditBox">
                    <div class="ibaAuditHead">
                        <strong style="font-size: 14px; color: #0f172a;">Optimization Score</strong>
                        <div id="ibaScore" class="ibaAuditScore">95 / 100</div>
                    </div>
                    <div class="ibaChecklist" id="ibaChecklistContainer">
                        <!-- Populated by JS -->
                    </div>
                </div>
            </div>

            <!-- Live Mockup Simulator -->
            <div>
                <div class="ibaMockupBox">
                    <div>
                        <div class="ibaMockupTop">
                            <div class="ibaAvatar">
                                <div class="ibaAvatarInner"><i class="fas fa-user"></i></div>
                            </div>
                            <div class="ibaProfileNames">
                                <span class="ibaMockUsername">@creator.handle</span>
                                <span id="mockNameField" class="ibaMockNameField">Sarah Jenkins | AI & Content Creator</span>
                            </div>
                        </div>

                        <div id="mockBioBody" class="ibaBioBody">🚀 Helping 50k+ creators scale with AI workflows
✨ Daily prompts, growth case studies & tech hacks
👇 Grab my FREE Viral Reels Toolkit (70+ prompts)</div>

                        <div class="ibaLinkSticker">
                            <i class="fas fa-link"></i>
                            <span id="mockLink">sarahjenkins.com/free-toolkit</span>
                        </div>
                    </div>

                    <div style="margin-top: 20px; background: #e1306c; color: #fff; padding: 8px; border-radius: 8px; text-align: center; font-size: 12px; font-weight: 700;">
                        Follow
                    </div>
                </div>
            </div>
        </div>

        <div class="ibaGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The 3 Pillars of a High-Converting Instagram Bio</h4>
            <ul class="ibaGuideList">
                <li><strong>The Name Field is Searchable SEO:</strong> Instagram indexes keywords in your Name Field (30 chars) for search discovery. Always format it as <code>[Your Name] | [Target Niche / Keyword]</code>.</li>
                <li><strong>Value Proposition Over Personal Details:</strong> Clearly state who you help and what outcome you provide in the first 2 lines.</li>
                <li><strong>Clear Downward Arrow Pointer (👇) to Link:</strong> Direct users to your free lead magnet or shop link to maximize outbound click conversion.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('ibaName');
    const bioInput = document.getElementById('ibaBio');
    const linkInput = document.getElementById('ibaLink');

    const nameCountEl = document.getElementById('nameCount');
    const bioCountEl = document.getElementById('bioCount');
    const scoreEl = document.getElementById('ibaScore');

    const mockNameField = document.getElementById('mockNameField');
    const mockBioBody = document.getElementById('mockBioBody');
    const mockLink = document.getElementById('mockLink');
    const checklistContainer = document.getElementById('ibaChecklistContainer');

    function analyzeBio() {
        const nameVal = nameInput.value.trim();
        const bioVal = bioInput.value.trim();
        const linkVal = linkInput.value.trim();

        nameCountEl.textContent = `${nameInput.value.length} / 30`;
        bioCountEl.textContent = `${bioInput.value.length} / 150`;

        mockNameField.textContent = nameVal || 'Name | Keyword';
        mockBioBody.textContent = bioVal || 'Your bio preview will appear here...';
        mockLink.textContent = linkVal || 'yourwebsite.com';

        // Audit rules
        let score = 0;
        const checks = [];

        // 1. Name Field SEO keywords (contains '|', '-', or multiple words)
        const hasSeoKeywords = nameVal.length >= 8 && (nameVal.includes('|') || nameVal.includes('-') || nameVal.includes(':') || nameVal.split(' ').length >= 3);
        if (hasSeoKeywords) {
            score += 25;
            checks.push({ pass: true, text: "Search SEO Keywords included in Name Field (+25 pts)" });
        } else {
            checks.push({ pass: false, text: "Missing SEO keywords in Name Field (e.g. Name | Niche) (+0/25)" });
        }

        // 2. Character limit efficiency (uses 50+ chars of the 150 limit)
        const hasGoodLength = bioVal.length >= 60 && bioVal.length <= 150;
        if (hasGoodLength) {
            score += 25;
            checks.push({ pass: true, text: "Optimal Bio Length & Line Spacing (+25 pts)" });
        } else {
            checks.push({ pass: false, text: "Bio too short or empty (< 60 chars) (+0/25)" });
        }

        // 3. Clear Call-to-Action (Contains '👇', 'link', 'click', 'grab', 'free', 'get')
        const ctaRegex = /(👇|link|click|grab|free|get|download|shop|join|read)/i;
        const hasCta = ctaRegex.test(bioVal);
        if (hasCta) {
            score += 25;
            checks.push({ pass: true, text: "Strong CTA & Action Indicator (👇) (+25 pts)" });
        } else {
            checks.push({ pass: false, text: "Missing direct Call-To-Action keyword or pointer (+0/25)" });
        }

        // 4. Link presence
        const hasLink = linkVal.length > 3;
        if (hasLink) {
            score += 25;
            checks.push({ pass: true, text: "Outbound Lead Magnet / Store Link configured (+25 pts)" });
        } else {
            checks.push({ pass: false, text: "Missing Outbound Link in Bio (+0/25)" });
        }

        scoreEl.textContent = `${score} / 100`;

        checklistContainer.innerHTML = checks.map(c => `
            <div class="ibaCheckItem">
                <i class="fas ${c.pass ? 'fa-circle-check ibaPass' : 'fa-circle-xmark ibaFail'}"></i>
                <span>${c.text}</span>
            </div>
        `).join('');
    }

    nameInput.addEventListener('input', analyzeBio);
    bioInput.addEventListener('input', analyzeBio);
    linkInput.addEventListener('input', analyzeBio);

    const btnAnalyze = document.getElementById('btnAnalyzeBio');
    if (btnAnalyze) {
        btnAnalyze.addEventListener('click', analyzeBio);
    }
    const btnReset = document.getElementById('btnResetBio');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            nameInput.value = "Sarah Jenkins | AI & Content Creator";
            bioInput.value = "🚀 Helping 50k+ creators scale with AI workflows\n✨ Daily prompts, growth case studies & tech hacks\n👇 Grab my FREE Viral Reels Toolkit (70+ prompts)";
            linkInput.value = "sarahjenkins.com/free-toolkit";
            analyzeBio();
        });
    }

    analyzeBio();
});
</script>
@endpush
@endsection
