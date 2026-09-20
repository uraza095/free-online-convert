@extends('layouts.app', ['title' => ($tool['label'] ?? 'Word Counter') . ' - Free Online SEO Tool', 'platforms' => $platforms])

@section('content')
<style>
    .wordToolWrap {
        max-width: 1200px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }

    .wordHero {
        text-align: center;
        margin-bottom: 30px;
    }

    .wordBadge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 14px;
        border-radius: 99px;
        background: rgba(20, 184, 166, 0.1);
        color: #0d9488;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        border: 1px solid rgba(20, 184, 166, 0.2);
        margin-bottom: 12px;
    }

    .wordTitle {
        font-size: 36px;
        font-weight: 900;
        letter-spacing: -0.02em;
        margin: 0 0 10px 0;
        color: #0f172a;
    }

    .wordSub {
        font-size: 15px;
        color: #64748b;
        max-width: 740px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .wordCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 24px;
        box-shadow: 0 16px 40px -10px rgba(15, 23, 42, 0.06);
        margin-bottom: 24px;
    }

    .wordToolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    .wordToolGroup {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }

    .wordToolBtn {
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .wordToolBtn:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .wordToolBtnPrimary {
        background: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
    }

    .wordToolBtnPrimary:hover {
        background: #1e293b;
        color: #ffffff;
    }

    .wordToolBtnPrimary.copied {
        background: #10b981;
        border-color: #10b981;
    }

    .wordTextarea {
        width: 100%;
        box-sizing: border-box;
        padding: 16px;
        font-size: 15px;
        line-height: 1.7;
        color: #0f172a;
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
        font-family: inherit;
        resize: vertical;
        min-height: 220px;
    }

    .wordTextarea:focus {
        border-color: #ff6b00;
        box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.15);
    }

    .wordStatusFooter {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 12px;
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    /* 6 Metric Grid */
    .wordMetricsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .wordMetricCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 18px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        transition: transform 0.15s, box-shadow 0.15s;
    }

    .wordMetricCard:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    }

    .wordMetricHeader {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #64748b;
        margin-bottom: 6px;
    }

    .wordMetricVal {
        font-size: 28px;
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.02em;
        line-height: 1.1;
        font-feature-settings: "tnum";
    }

    .wordMetricSub {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 4px;
    }

    /* Secondary Insights Grid */
    .wordSecondaryGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }

    .wordSecCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    }

    .wordSecTitle {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .wordSecVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Goal Progress Bar */
    .wordGoalWrap {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 18px;
        margin-bottom: 24px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
    }

    .wordGoalHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .wordGoalProgressTrack {
        height: 10px;
        background: #f1f5f9;
        border-radius: 99px;
        overflow: hidden;
        position: relative;
    }

    .wordGoalProgressBar {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #059669);
        border-radius: 99px;
        width: 0%;
        transition: width 0.25s ease, background 0.25s ease;
    }

    /* Keyword Density Box */
    .wordDensityGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 12px;
        margin-top: 14px;
    }

    .wordDensityItem {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
    }

    .wordDensityKeyword {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }

    .wordDensityStats {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .wordDensityCount {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
    }

    .wordDensityBadge {
        background: rgba(255, 107, 0, 0.1);
        color: #ff6b00;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
    }

    .wordGuideSection {
        margin-top: 48px;
        padding-top: 36px;
        border-top: 1px solid #e2e8f0;
    }

    .wordGuideGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 18px;
        margin: 20px 0;
    }

    .wordGuideCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .wordGuideCardTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .wordGuideCardText {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.6;
        margin: 0;
    }

    .wordTable {
        width: 100%;
        border-collapse: collapse;
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        margin: 16px 0;
    }

    .wordTable th {
        background: #f8fafc;
        padding: 12px 16px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
    }

    .wordTable td {
        padding: 12px 16px;
        font-size: 13px;
        color: #475569;
        border-bottom: 1px solid #f1f5f9;
    }

    .wordFaqItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 10px;
        overflow: hidden;
    }

    .wordFaqQuest {
        width: 100%;
        text-align: left;
        background: transparent;
        border: none;
        padding: 16px 20px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
    }

    .wordFaqQuest:hover {
        color: #ff6b00;
    }

    .wordFaqAns {
        display: none;
        padding: 0 20px 16px 20px;
        font-size: 13px;
        color: #475569;
        line-height: 1.6;
        border-top: 1px solid #f1f5f9;
        margin-top: 4px;
        padding-top: 12px;
    }

    .wordFaqAns.open {
        display: block;
    }
</style>

<div class="wordToolWrap">
    <!-- Hero Header -->
    <div class="wordHero">
        <div class="wordBadge">
            <i class="fas fa-font"></i> Real-Time Text Analysis &bull; SEO Length Checker
        </div>
        <h1 class="wordTitle">Word Counter</h1>
        <p class="wordSub">
            Count words, characters, sentences, paragraphs, reading time, and keyword frequency in real time. Optimize your content length for Google search rankings and social media platforms.
        </p>
    </div>

    <!-- PRIMARY 6 METRICS TILES -->
    <div class="wordMetricsGrid">
        <!-- Words -->
        <div class="wordMetricCard">
            <div class="wordMetricHeader">
                <i class="fas fa-align-left" style="color: #0d9488;"></i> Words
            </div>
            <div class="wordMetricVal" id="statWords">0</div>
            <div class="wordMetricSub">Total word count</div>
        </div>

        <!-- Characters with spaces -->
        <div class="wordMetricCard">
            <div class="wordMetricHeader">
                <i class="fas fa-text-width" style="color: #0284c7;"></i> Characters
            </div>
            <div class="wordMetricVal" id="statChars">0</div>
            <div class="wordMetricSub">With whitespace</div>
        </div>

        <!-- Characters no spaces -->
        <div class="wordMetricCard">
            <div class="wordMetricHeader">
                <i class="fas fa-compress-alt" style="color: #6366f1;"></i> No Spaces
            </div>
            <div class="wordMetricVal" id="statCharsNoSpaces">0</div>
            <div class="wordMetricSub">Pure letters &amp; digits</div>
        </div>

        <!-- Sentences -->
        <div class="wordMetricCard">
            <div class="wordMetricHeader">
                <i class="fas fa-paragraph" style="color: #8b5cf6;"></i> Sentences
            </div>
            <div class="wordMetricVal" id="statSentences">0</div>
            <div class="wordMetricSub">Complete lines</div>
        </div>

        <!-- Paragraphs -->
        <div class="wordMetricCard">
            <div class="wordMetricHeader">
                <i class="fas fa-bars" style="color: #f59e0b;"></i> Paragraphs
            </div>
            <div class="wordMetricVal" id="statParagraphs">0</div>
            <div class="wordMetricSub">Distinct text blocks</div>
        </div>

        <!-- Reading Time -->
        <div class="wordMetricCard">
            <div class="wordMetricHeader">
                <i class="fas fa-clock" style="color: #ff6b00;"></i> Reading Time
            </div>
            <div class="wordMetricVal" id="statReadingTime" style="color: #ff6b00; font-size: 22px;">0 sec</div>
            <div class="wordMetricSub">@ 225 words/min</div>
        </div>
    </div>

    <!-- MAIN EDITOR CARD -->
    <div class="wordCard">
        <!-- Action Toolbar -->
        <div class="wordToolbar">
            <!-- Sample Presets -->
            <div class="wordToolGroup">
                <span style="font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase;">Sample:</span>
                <button type="button" class="wordToolBtn" id="sampleBlogBtn">SEO Blog Post</button>
                <button type="button" class="wordToolBtn" id="sampleMetaBtn">Meta Description</button>
                <button type="button" class="wordToolBtn" id="sampleSpeechBtn">2-Min Speech</button>
            </div>

            <!-- Transformations & Utilities -->
            <div class="wordToolGroup">
                <button type="button" class="wordToolBtn" id="caseUpperBtn" title="Convert to UPPERCASE">UPPER</button>
                <button type="button" class="wordToolBtn" id="caseLowerBtn" title="Convert to lowercase">lower</button>
                <button type="button" class="wordToolBtn" id="caseTitleBtn" title="Convert to Title Case">Title Case</button>
                <button type="button" class="wordToolBtn" id="caseSentenceBtn" title="Convert to Sentence case">Sentence</button>
                <button type="button" class="wordToolBtn" id="cleanSpacesBtn" title="Remove duplicate spaces & empty lines"><i class="fas fa-magic"></i> Clean</button>
                <button type="button" class="wordToolBtn wordToolBtnPrimary" id="copyTextBtn">
                    <i class="fas fa-copy"></i> <span id="copyBtnText">Copy</span>
                </button>
                <button type="button" class="wordToolBtn" id="clearTextBtn" style="color: #ef4444;" title="Clear Editor">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>

        <!-- Textarea -->
        <textarea class="wordTextarea" id="mainTextInput" placeholder="Start typing or paste your content here to inspect real-time word count, reading duration, readability grade, and keyword density..."></textarea>

        <!-- Editor Status Footer -->
        <div class="wordStatusFooter">
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="display: flex; align-items: center; gap: 6px;">
                    <span style="width: 8px; height: 8px; border-radius: 50%; background: #10b981; display: inline-block;"></span>
                    <span id="editorStatusText">Ready</span>
                </span>
                <span>&bull;</span>
                <span>Longest Word: <strong id="longestWordDisplay" style="color: #0f172a; font-family: monospace;">-</strong></span>
            </div>
            <div>
                <button type="button" class="wordToolBtn" id="downloadTxtBtn" style="padding: 4px 10px; font-size: 11px;">
                    <i class="fas fa-download"></i> Save as .txt
                </button>
            </div>
        </div>
    </div>

    <!-- TARGET WORD COUNT GOAL -->
    <div class="wordGoalWrap">
        <div class="wordGoalHeader">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 13px; font-weight: 800; text-transform: uppercase; color: #0f172a;">
                    <i class="fas fa-bullseye" style="color: #ff6b00; margin-right: 4px;"></i> Content Target Goal:
                </span>
                <select id="goalSelector" class="wordToolBtn" style="font-weight: 700;">
                    <option value="1500" selected>Blog Post Pillar (1,500 words)</option>
                    <option value="800">Standard Article (800 words)</option>
                    <option value="500">Short News / FAQ (500 words)</option>
                    <option value="2500">Long-Form Ultimate Guide (2,500 words)</option>
                    <option value="char-160">SEO Meta Description (160 chars max)</option>
                    <option value="char-280">Twitter / X Post (280 chars max)</option>
                    <option value="char-1300">LinkedIn Post (1,300 chars max)</option>
                </select>
            </div>
            <div style="font-size: 13px; font-weight: 800; color: #0f172a;" id="goalProgressText">
                0 / 1,500 words (0%)
            </div>
        </div>

        <div class="wordGoalProgressTrack">
            <div class="wordGoalProgressBar" id="goalProgressBar"></div>
        </div>
    </div>

    <!-- SECONDARY INSIGHTS GRID -->
    <div class="wordSecondaryGrid">
        <!-- Speaking Time -->
        <div class="wordSecCard">
            <div class="wordSecTitle">
                <i class="fas fa-microphone" style="color: #0284c7;"></i> Speaking Time
            </div>
            <div class="wordSecVal" id="statSpeakingTime">0 sec</div>
            <div style="font-size: 11px; color: #94a3b8; margin-top: 3px;">@ 130 words per minute</div>
        </div>

        <!-- Average Word Length -->
        <div class="wordSecCard">
            <div class="wordSecTitle">
                <i class="fas fa-text-height" style="color: #10b981;"></i> Avg Word Length
            </div>
            <div class="wordSecVal" id="statAvgWordLen">0 chars</div>
            <div style="font-size: 11px; color: #94a3b8; margin-top: 3px;">Letters per word</div>
        </div>

        <!-- Average Sentence Length -->
        <div class="wordSecCard">
            <div class="wordSecTitle">
                <i class="fas fa-layer-group" style="color: #6366f1;"></i> Avg Sentence Length
            </div>
            <div class="wordSecVal" id="statAvgSentLen">0 words</div>
            <div style="font-size: 11px; color: #94a3b8; margin-top: 3px;">Words per sentence</div>
        </div>

        <!-- Readability Level -->
        <div class="wordSecCard">
            <div class="wordSecTitle">
                <i class="fas fa-graduation-cap" style="color: #ff6b00;"></i> Readability Grade
            </div>
            <div class="wordSecVal" id="statReadability">Easy</div>
            <div style="font-size: 11px; color: #94a3b8; margin-top: 3px;" id="statFleschScore">Flesch score: 100</div>
        </div>
    </div>

    <!-- KEYWORD DENSITY & FREQUENCY TABLE -->
    <div class="wordCard">
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9;">
            <div>
                <div style="font-size: 16px; font-weight: 800; color: #0f172a;">Keyword Frequency &amp; Density</div>
                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">Inspect top repeating keywords to prevent keyword stuffing and optimize search relevance.</div>
            </div>
            <div style="display: flex; align-items: center; gap: 14px;">
                <label style="font-size: 12px; font-weight: 700; color: #475569; display: flex; align-items: center; gap: 6px; cursor: pointer;">
                    <input type="checkbox" id="filterStopWordsCheck" checked style="accent-color: #ff6b00;">
                    <span>Filter Stop Words</span>
                </label>
            </div>
        </div>

        <div class="wordDensityGrid" id="keywordDensityList">
            <!-- Dynamic keywords inserted here -->
            <div style="grid-column: 1 / -1; text-align: center; padding: 24px 0; color: #94a3b8; font-size: 13px;">
                Type or paste text into the editor above to calculate keyword frequency.
            </div>
        </div>
    </div>

    <!-- EDUCATIONAL GUIDE & BEST PRACTICES -->
    <div class="wordGuideSection">
        <h2 style="font-size: 24px; font-weight: 900; color: #0f172a; margin-bottom: 8px;">
            Recommended Word Counts for SEO &amp; Digital Publishing
        </h2>
        <p style="font-size: 14px; color: #64748b; line-height: 1.6; max-width: 900px; margin-bottom: 24px;">
            Different content formats serve different search intents. Matching your article length to competitor benchmarks helps search engines recognize your depth and authority.
        </p>

        <div style="overflow-x: auto;">
            <table class="wordTable">
                <thead>
                    <tr>
                        <th>Content Type</th>
                        <th>Recommended Length</th>
                        <th>Primary Goal / Search Intent</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>SEO Pillar / In-Depth Guide</strong></td>
                        <td><span style="color: #10b981; font-weight: 800;">1,800 – 3,000 words</span></td>
                        <td>Complete topical authority, ranks for multiple long-tail keywords.</td>
                    </tr>
                    <tr>
                        <td><strong>Standard Blog Post / How-To</strong></td>
                        <td><span style="color: #0284c7; font-weight: 800;">800 – 1,500 words</span></td>
                        <td>Direct problem solving, quick tutorials, product comparisons.</td>
                    </tr>
                    <tr>
                        <td><strong>News Article / Announcement</strong></td>
                        <td><span style="color: #6366f1; font-weight: 800;">400 – 700 words</span></td>
                        <td>Timely updates, press releases, breaking product news.</td>
                    </tr>
                    <tr>
                        <td><strong>SEO Meta Description</strong></td>
                        <td><span style="color: #ff6b00; font-weight: 800;">140 – 160 characters</span></td>
                        <td>SERP snippet click-through rate, prevents search truncation.</td>
                    </tr>
                    <tr>
                        <td><strong>LinkedIn Post / Article</strong></td>
                        <td><span style="color: #f59e0b; font-weight: 800;">150 – 300 words</span> (1,000 – 1,500 chars)</td>
                        <td>Professional storytelling, carousel lead-in, network engagement.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="wordGuideGrid">
            <div class="wordGuideCard">
                <div class="wordGuideCardTitle">
                    <i class="fas fa-check-circle" style="color: #10b981;"></i> Quality Over Quantity
                </div>
                <p class="wordGuideCardText">
                    Do not pad thin articles with filler words just to hit a word count. Google rewards actionable, concise answers that satisfy user intent.
                </p>
            </div>
            <div class="wordGuideCard">
                <div class="wordGuideCardTitle">
                    <i class="fas fa-percentage" style="color: #ff6b00;"></i> Optimal Keyword Density
                </div>
                <p class="wordGuideCardText">
                    Aim for a natural 1% to 2% primary keyword density. Mention synonyms, variations, and semantic entities naturally across headings.
                </p>
            </div>
            <div class="wordGuideCard">
                <div class="wordGuideCardTitle">
                    <i class="fas fa-feather-alt" style="color: #0284c7;"></i> Scannable Paragraphs
                </div>
                <p class="wordGuideCardText">
                    Keep paragraphs to 2–4 sentences. Short paragraphs prevent reader fatigue on mobile devices and reduce page bounce rates.
                </p>
            </div>
            <div class="wordGuideCard">
                <div class="wordGuideCardTitle">
                    <i class="fas fa-shield-alt" style="color: #8b5cf6;"></i> 100% Client-Side Privacy
                </div>
                <p class="wordGuideCardText">
                    Your drafts, articles, and sensitive copy never leave your web browser. All statistical algorithms run locally via JavaScript.
                </p>
            </div>
        </div>

        <!-- FAQs Accordion -->
        <h3 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 36px 0 16px 0;">
            Frequently Asked Questions
        </h3>

        <div class="wordFaqItem">
            <button type="button" class="wordFaqQuest" onclick="toggleWordFaq(this)">
                <span>How is reading time calculated?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="wordFaqAns">
                Reading time is calculated based on an average adult silent reading speed of <strong>200 to 250 words per minute (WPM)</strong>. For instance, a 1,000-word blog post takes approximately 4 to 5 minutes to read.
            </div>
        </div>

        <div class="wordFaqItem">
            <button type="button" class="wordFaqQuest" onclick="toggleWordFaq(this)">
                <span>How is speaking time calculated?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="wordFaqAns">
                Speaking time is measured at <strong>130 words per minute</strong>, which represents a clear, comfortable presentation pace for public speeches, podcasts, and video voiceovers.
            </div>
        </div>

        <div class="wordFaqItem">
            <button type="button" class="wordFaqQuest" onclick="toggleWordFaq(this)">
                <span>What is the Flesch Reading Ease score?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="wordFaqAns">
                The Flesch Reading Ease formula scores readability from 0 to 100 based on sentence length and syllables per word. Scores of 60–70 indicate standard plain English readable by an 8th-grade student, while scores above 80 are very easy to digest.
            </div>
        </div>

        <div class="wordFaqItem">
            <button type="button" class="wordFaqQuest" onclick="toggleWordFaq(this)">
                <span>Does content length directly improve Google rankings?</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div class="wordFaqAns">
                Word count itself is not a direct ranking score, but comprehensive content that thoroughly answers user questions naturally satisfies Google's Helpful Content and E-E-A-T guidelines, resulting in higher rankings and more backlinks.
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // English Stop Words
    const STOP_WORDS = new Set([
        'a', 'about', 'above', 'after', 'again', 'against', 'all', 'am', 'an', 'and', 'any', 'are', 'as', 'at',
        'be', 'because', 'been', 'before', 'being', 'below', 'between', 'both', 'but', 'by',
        'can', 'could', 'did', 'do', 'does', 'doing', 'down', 'during', 'each', 'few', 'for', 'from', 'further',
        'had', 'has', 'have', 'having', 'he', 'her', 'here', 'hers', 'herself', 'him', 'himself', 'his', 'how',
        'i', 'if', 'in', 'into', 'is', 'it', 'its', 'itself', 'just', 'me', 'more', 'most', 'my', 'myself',
        'no', 'nor', 'not', 'now', 'of', 'off', 'on', 'once', 'only', 'or', 'other', 'our', 'ours', 'ourselves', 'out', 'over', 'own',
        's', 'same', 'she', 'should', 'so', 'some', 'such', 'than', 'that', 'the', 'their', 'theirs', 'them', 'themselves', 'then', 'there', 'these', 'they', 'this', 'those', 'through', 'to', 'too',
        'under', 'until', 'up', 'very', 'was', 'we', 'were', 'what', 'when', 'where', 'which', 'while', 'who', 'whom', 'why', 'with', 'would', 'you', 'your', 'yours', 'yourself', 'yourselves'
    ]);

    // DOM Elements
    const mainTextInput = document.getElementById('mainTextInput');
    const statWords = document.getElementById('statWords');
    const statChars = document.getElementById('statChars');
    const statCharsNoSpaces = document.getElementById('statCharsNoSpaces');
    const statSentences = document.getElementById('statSentences');
    const statParagraphs = document.getElementById('statParagraphs');
    const statReadingTime = document.getElementById('statReadingTime');
    const statSpeakingTime = document.getElementById('statSpeakingTime');
    const statAvgWordLen = document.getElementById('statAvgWordLen');
    const statAvgSentLen = document.getElementById('statAvgSentLen');
    const statReadability = document.getElementById('statReadability');
    const statFleschScore = document.getElementById('statFleschScore');
    const longestWordDisplay = document.getElementById('longestWordDisplay');
    const editorStatusText = document.getElementById('editorStatusText');
    const goalSelector = document.getElementById('goalSelector');
    const goalProgressText = document.getElementById('goalProgressText');
    const goalProgressBar = document.getElementById('goalProgressBar');
    const keywordDensityList = document.getElementById('keywordDensityList');
    const filterStopWordsCheck = document.getElementById('filterStopWordsCheck');

    const copyTextBtn = document.getElementById('copyTextBtn');
    const copyBtnText = document.getElementById('copyBtnText');
    const clearTextBtn = document.getElementById('clearTextBtn');
    const downloadTxtBtn = document.getElementById('downloadTxtBtn');

    // Count Syllables approx
    function countSyllables(word) {
        word = word.toLowerCase().replace(/[^a-z]/g, '');
        if (!word) return 0;
        if (word.length <= 3) return 1;
        word = word.replace(/(?:[^laeiouy]|ed|es|e)$/, '');
        word = word.replace(/^y/, '');
        const syl = word.match(/[aeiouy]{1,2}/g);
        return syl ? syl.length : 1;
    }

    function calculateStats() {
        const text = mainTextInput.value;
        const chars = text.length;
        const charsNoSpaces = text.replace(/\s/g, '').length;

        // Words
        const wordsArray = text.trim().match(/[\p{L}\p{N}'’_-]+/gu) || [];
        const words = wordsArray.length;

        // Sentences
        const sentencesArray = text.trim() ? (text.match(/[^.!?]+[.!?]+(\s|$)|[^.!?]+$/g) || []).filter(s => s.trim().length > 0) : [];
        const sentences = sentencesArray.length;

        // Paragraphs
        const paragraphsArray = text.split(/\n+/).filter(p => p.trim().length > 0);
        const paragraphs = paragraphsArray.length;

        // Reading Time (@ 225 wpm)
        let readSec = Math.round((words / 225) * 60);
        let readDisplay = '0 sec';
        if (readSec < 60) {
            readDisplay = `${readSec} sec`;
        } else {
            const mins = Math.floor(readSec / 60);
            const remainder = readSec % 60;
            readDisplay = remainder > 0 ? `${mins}m ${remainder}s` : `${mins} min`;
        }

        // Speaking Time (@ 130 wpm)
        let speakSec = Math.round((words / 130) * 60);
        let speakDisplay = '0 sec';
        if (speakSec < 60) {
            speakDisplay = `${speakSec} sec`;
        } else {
            const mins = Math.floor(speakSec / 60);
            const remainder = speakSec % 60;
            speakDisplay = remainder > 0 ? `${mins}m ${remainder}s` : `${mins} min`;
        }

        // Averages
        const avgWordLen = words > 0 ? (charsNoSpaces / words).toFixed(1) : 0;
        const avgSentLen = sentences > 0 ? (words / sentences).toFixed(1) : 0;

        // Longest Word
        let longest = '';
        wordsArray.forEach(w => {
            if (w.length > longest.length) longest = w;
        });

        // Flesch Reading Ease Score
        let fleschScore = 100;
        let readingLevel = 'Very Easy';
        if (words > 0 && sentences > 0) {
            let totalSyllables = 0;
            wordsArray.forEach(w => totalSyllables += countSyllables(w));
            const asl = words / sentences;
            const asw = totalSyllables / words;
            fleschScore = Math.round(206.835 - (1.015 * asl) - (84.6 * asw));
            if (fleschScore > 100) fleschScore = 100;
            if (fleschScore < 0) fleschScore = 0;

            if (fleschScore >= 90) readingLevel = 'Very Easy (5th grade)';
            else if (fleschScore >= 80) readingLevel = 'Easy (6th grade)';
            else if (fleschScore >= 70) readingLevel = 'Fairly Easy (7th grade)';
            else if (fleschScore >= 60) readingLevel = 'Standard (8th-9th grade)';
            else if (fleschScore >= 50) readingLevel = 'Fairly Difficult (High School)';
            else if (fleschScore >= 30) readingLevel = 'Difficult (College)';
            else readingLevel = 'Very Confusing (Graduate)';
        }

        // Update DOM stats
        statWords.textContent = words.toLocaleString();
        statChars.textContent = chars.toLocaleString();
        statCharsNoSpaces.textContent = charsNoSpaces.toLocaleString();
        statSentences.textContent = sentences.toLocaleString();
        statParagraphs.textContent = paragraphs.toLocaleString();
        statReadingTime.textContent = readDisplay;
        statSpeakingTime.textContent = speakDisplay;
        statAvgWordLen.textContent = `${avgWordLen} chars`;
        statAvgSentLen.textContent = `${avgSentLen} words`;
        statReadability.textContent = readingLevel.split(' (')[0];
        statFleschScore.textContent = words > 0 ? `Flesch score: ${fleschScore} (${readingLevel.includes('(') ? readingLevel.split('(')[1].replace(')', '') : ''})` : 'Flesch score: 100';
        longestWordDisplay.textContent = longest || '-';
        editorStatusText.textContent = words === 0 ? 'Ready' : `Analyzing ${words} words`;

        // Update Goal Progress
        updateGoalProgress(words, chars);

        // Update Keyword Density
        updateKeywordDensity(wordsArray);
    }

    function updateGoalProgress(currentWords, currentChars) {
        const goalVal = goalSelector.value;
        let isCharGoal = goalVal.startsWith('char-');
        let targetNum = parseInt(goalVal.replace('char-', ''));
        let currentNum = isCharGoal ? currentChars : currentWords;
        let unit = isCharGoal ? 'chars' : 'words';

        let percent = targetNum > 0 ? Math.round((currentNum / targetNum) * 100) : 0;
        let clampedPercent = Math.min(percent, 100);

        goalProgressText.textContent = `${currentNum.toLocaleString()} / ${targetNum.toLocaleString()} ${unit} (${percent}%)`;
        goalProgressBar.style.width = `${clampedPercent}%`;

        if (percent > 100) {
            goalProgressBar.style.background = isCharGoal ? '#ef4444' : '#059669';
        } else if (percent >= 80) {
            goalProgressBar.style.background = '#10b981';
        } else if (percent >= 40) {
            goalProgressBar.style.background = '#0284c7';
        } else {
            goalProgressBar.style.background = '#ff6b00';
        }
    }

    function updateKeywordDensity(wordsArray) {
        if (wordsArray.length === 0) {
            keywordDensityList.innerHTML = `
                <div style="grid-column: 1 / -1; text-align: center; padding: 24px 0; color: #94a3b8; font-size: 13px;">
                    Type or paste text into the editor above to calculate keyword frequency.
                </div>
            `;
            return;
        }

        const filterStop = filterStopWordsCheck.checked;
        const freqMap = {};
        let totalCounted = 0;

        wordsArray.forEach(w => {
            const clean = w.toLowerCase();
            if (clean.length < 2) return;
            if (filterStop && STOP_WORDS.has(clean)) return;

            freqMap[clean] = (freqMap[clean] || 0) + 1;
            totalCounted++;
        });

        const sorted = Object.entries(freqMap).sort((a, b) => b[1] - a[1]).slice(0, 9);

        if (sorted.length === 0) {
            keywordDensityList.innerHTML = `
                <div style="grid-column: 1 / -1; text-align: center; padding: 20px 0; color: #94a3b8; font-size: 13px;">
                    All words in text match common stop words.
                </div>
            `;
            return;
        }

        let html = '';
        sorted.forEach(([kw, count], idx) => {
            const density = ((count / wordsArray.length) * 100).toFixed(1);
            html += `
                <div class="wordDensityItem">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 11px; font-weight: 800; color: #94a3b8; width: 16px;">#${idx + 1}</span>
                        <span class="wordDensityKeyword">${escapeHtml(kw)}</span>
                    </div>
                    <div class="wordDensityStats">
                        <span class="wordDensityCount">${count}x</span>
                        <span class="wordDensityBadge">${density}%</span>
                    </div>
                </div>
            `;
        });
        keywordDensityList.innerHTML = html;
    }

    // Input listener
    mainTextInput.addEventListener('input', calculateStats);
    goalSelector.addEventListener('change', calculateStats);
    filterStopWordsCheck.addEventListener('change', calculateStats);

    // Case Transformations
    document.getElementById('caseUpperBtn').addEventListener('click', function() {
        mainTextInput.value = mainTextInput.value.toUpperCase();
        calculateStats();
    });

    document.getElementById('caseLowerBtn').addEventListener('click', function() {
        mainTextInput.value = mainTextInput.value.toLowerCase();
        calculateStats();
    });

    document.getElementById('caseTitleBtn').addEventListener('click', function() {
        mainTextInput.value = mainTextInput.value.replace(/\w\S*/g, (txt) => txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase());
        calculateStats();
    });

    document.getElementById('caseSentenceBtn').addEventListener('click', function() {
        mainTextInput.value = mainTextInput.value.toLowerCase().replace(/(^\s*\w|[.!?]\s*\w)/g, c => c.toUpperCase());
        calculateStats();
    });

    document.getElementById('cleanSpacesBtn').addEventListener('click', function() {
        mainTextInput.value = mainTextInput.value.replace(/[ \t]+/g, ' ').replace(/\n\s*\n/g, '\n\n').trim();
        calculateStats();
    });

    // Clear Text
    clearTextBtn.addEventListener('click', function() {
        mainTextInput.value = '';
        calculateStats();
    });

    // Copy Text
    copyTextBtn.addEventListener('click', function() {
        if (!mainTextInput.value) return;
        navigator.clipboard.writeText(mainTextInput.value).then(() => {
            copyTextBtn.classList.add('copied');
            copyBtnText.textContent = 'Copied!';
            setTimeout(() => {
                copyTextBtn.classList.remove('copied');
                copyBtnText.textContent = 'Copy';
            }, 2000);
        });
    });

    // Download Text as .txt
    downloadTxtBtn.addEventListener('click', function() {
        const text = mainTextInput.value;
        if (!text) return;
        const element = document.createElement('a');
        element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
        element.setAttribute('download', 'document-content.txt');
        document.body.appendChild(element);
        element.click();
        element.remove();
    });

    // Sample Presets
    document.getElementById('sampleBlogBtn').addEventListener('click', function() {
        mainTextInput.value = `Mastering Modern SEO in 2026: The Complete Guide to High-Ranking Search Content

Search engine optimization has evolved rapidly over the past few years. While keyword research and backlinks remain foundational components, the modern Google algorithm prioritizes content depth, user engagement, and clear semantic structured data.

Why Word Count and Depth Matter
When users search for high-intent queries, they are rarely satisfied with surface-level explanations. Longer, well-structured articles allow authors to explore nuances, provide real-world examples, and answer follow-up questions directly within the same page.

Best Practices for Higher Organic CTR:
1. Craft compelling, descriptive title tags under 60 characters.
2. Structure your content with logical H2 and H3 headings.
3. Write concise, actionable paragraphs to prevent reader fatigue.
4. Integrate schema JSON-LD structured data for Google rich snippets.

In conclusion, focusing on user search intent and comprehensive coverage will yield sustainable organic traffic growth over time.`;
        calculateStats();
    });

    document.getElementById('sampleMetaBtn').addEventListener('click', function() {
        mainTextInput.value = `Discover 10 proven SEO strategies to boost organic traffic in 2026. Learn actionable techniques for schema markup, page speed, and keyword optimization.`;
        goalSelector.value = 'char-160';
        calculateStats();
    });

    document.getElementById('sampleSpeechBtn').addEventListener('click', function() {
        mainTextInput.value = `Good morning everyone, and welcome to today's keynote presentation.

Today, I want to talk about how artificial intelligence and modern web technologies are transforming digital communication. Over the next two minutes, we will look at three key trends that are shaping how creators and businesses connect with their audiences worldwide.

First, speed and immediacy are paramount. Users expect instant, accurate answers without friction. Second, personalization and authenticity matter more than ever. Audiences can instantly tell the difference between genuine expertise and generic copy. Finally, accessibility ensures that our tools and knowledge are open to everyone regardless of device or location.

Thank you for your time, and I look forward to your questions during the panel session.`;
        calculateStats();
    });

    function escapeHtml(str) {
        if (!str) return '';
        return str
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Load sample by default
    document.getElementById('sampleBlogBtn').click();
});

function toggleWordFaq(btn) {
    const ans = btn.nextElementSibling;
    const icon = btn.querySelector('i');
    if (ans.classList.contains('open')) {
        ans.classList.remove('open');
        icon.classList.remove('fa-chevron-up');
        icon.classList.add('fa-chevron-down');
    } else {
        ans.classList.add('open');
        icon.classList.remove('fa-chevron-down');
        icon.classList.add('fa-chevron-up');
    }
}
</script>
@endsection
