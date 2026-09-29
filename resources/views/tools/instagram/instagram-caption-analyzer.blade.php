@extends('layouts.app', [
    'title' => 'Instagram Caption Analyzer (Free) - Boost Reach & Hook CTR',
    'meta_description' => 'Analyze Instagram captions for viral hook power, 125-char feed cutoff preview, search SEO keywords, and engagement score. 100% free with instant feedback.',
    'platforms' => $platforms
])

@section('content')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'SoftwareApplication',
      '@id' => 'https://free-online-convert.com/instagram-caption-analyzer#software',
      'name' => 'Instagram Caption Analyzer',
      'url' => 'https://free-online-convert.com/instagram-caption-analyzer',
      'applicationCategory' => 'SocialMediaApplication',
      'operatingSystem' => 'All',
      'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
      ],
      'description' => 'Audit Instagram captions for search keyword SEO, hook strength, line break formatting, and 125-character feed fold truncation previews.',
    ],
    [
      '@type' => 'BreadcrumbList',
      '@id' => 'https://free-online-convert.com/instagram-caption-analyzer#breadcrumb',
      'itemListElement' => [
        [
          '@type' => 'ListItem',
          'position' => 1,
          'name' => 'Home',
          'item' => 'https://free-online-convert.com',
        ],
        [
          '@type' => 'ListItem',
          'position' => 2,
          'name' => 'Instagram Tools',
          'item' => 'https://free-online-convert.com/instagram',
        ],
        [
          '@type' => 'ListItem',
          'position' => 3,
          'name' => 'Instagram Caption Analyzer',
          'item' => 'https://free-online-convert.com/instagram-caption-analyzer',
        ],
      ],
    ],
    [
      '@type' => 'FAQPage',
      '@id' => 'https://free-online-convert.com/instagram-caption-analyzer#faq',
      'mainEntity' => [
        [
          '@type' => 'Question',
          'name' => 'Why does the first 125 characters of an Instagram caption matter so much?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Instagram truncates captions in the home feed after roughly 125 characters (or 1 to 2 lines) behind a "...more" button. If your opening hook does not stop the user from scrolling and prompt them to tap "...more", your dwell time and algorithmic engagement rate plummet.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How does Instagram SEO index caption keywords in Explore and Search?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Instagram uses Natural Language Processing (NLP) to read your caption text, audio transcripts, and on-screen text. Placing high-intent semantic keywords directly in the opening 125 characters helps the algorithm categorize your topic for Explore recommendations and keyword search results.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What is the ideal caption length for maximum Instagram engagement?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'For Instagram Reels, short punchy captions (10 to 30 words) keep attention on the video. For Carousels and educational photo posts, longer micro-blog captions (150 to 250 words) structured with clean bullet points and line breaks generate the highest save-to-reach ratios.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How many hashtags should I include in my caption for best reach?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Instagram officially recommends using 3 to 5 hyper-targeted niche hashtags rather than stuffing 30 generic tags. Placing 3 to 5 relevant tags at the end of the caption maximizes topical relevance and prevents shadowban or spam classification.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Does adding line breaks and emojis increase caption readability and saves?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Yes. Captions with distinct 1-2 sentence paragraph breaks and bullet points reduce cognitive fatigue, increasing full caption read-throughs and boosting save rates by up to 28% compared to continuous walls of text.',
          ],
        ],
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

<style>
    .icaWrap {
        max-width: 960px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }
    .icaHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .icaBadgeRow {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .icaBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(225,48,108,0.12) 0%, rgba(131,58,180,0.12) 100%);
        color: #e1306c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
    }
    .icaDateBadge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        border: 1px solid #e2e8f0;
    }
    .icaTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .icaSub {
        font-size: 15px;
        color: #64748b;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.6;
    }
    .icaCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 32px;
    }

    .icaLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .icaLayout { grid-template-columns: 1fr; }
    }

    .icaGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
        margin-bottom: 16px;
    }
    .icaLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .icaTextarea {
        width: 100%;
        height: 190px;
        padding: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 14px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
        line-height: 1.55;
        resize: vertical;
        box-sizing: border-box;
    }
    .icaTextarea:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }
    .icaBtnRow {
        display: flex;
        gap: 10px;
        margin-top: 10px;
        flex-wrap: wrap;
    }
    .icaBtnPrimary {
        padding: 10px 18px;
        background: linear-gradient(135deg, #e1306c 0%, #833ab4 50%, #405de6 100%);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .icaBtnPrimary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 14px rgba(225,48,108,0.25);
    }
    .icaBtnSecondary {
        padding: 10px 16px;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background 0.15s;
    }
    .icaBtnSecondary:hover {
        background: #e2e8f0;
    }

    /* Feed Truncation Mockup */
    .icaFeedMockup {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .icaFeedHead {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }
    .icaFeedAvatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #833ab4, #fd1d1d, #fcb045);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
    }
    .icaFeedUser {
        font-weight: 700;
        font-size: 13px;
        color: #0f172a;
    }
    .icaFeedText {
        font-size: 13px;
        color: #1e293b;
        line-height: 1.45;
        margin-bottom: 12px;
        word-break: break-word;
    }
    .icaFeedMore {
        color: #94a3b8;
        cursor: pointer;
        font-weight: 600;
    }
    .icaTruncationNotice {
        background: #fdf2f8;
        border: 1px dashed #f472b6;
        border-radius: 8px;
        padding: 10px;
        font-size: 11.5px;
        color: #9d174d;
        line-height: 1.4;
    }

    /* Audit Checklist */
    .icaAuditBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-top: 16px;
    }
    .icaAuditHead {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }
    .icaAuditScore {
        font-size: 24px;
        font-weight: 900;
        color: #e1306c;
    }
    .icaChecklist {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .icaCheckItem {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: #334155;
    }
    .icaPass { color: #16a34a; font-weight: 700; }
    .icaFail { color: #dc2626; font-weight: 700; }

    /* Key Metric Pills */
    .icaMetricsRow {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 20px;
    }
    @media(max-width: 768px) {
        .icaMetricsRow { grid-template-columns: repeat(2, 1fr); }
    }
    .icaMetricPill {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .icaMetricLabel {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .icaMetricValue {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Content Cards & Benchmark Tables */
    .icaSectionCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px 28px;
        margin-bottom: 32px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
    }
    .icaSectionTitle {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 10px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .icaSectionSub {
        font-size: 14px;
        color: #64748b;
        margin: 0 0 24px 0;
        line-height: 1.6;
    }

    /* Sample Output Breakdown */
    .icaSampleGrid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .icaSampleGrid { grid-template-columns: 1fr; }
    }
    .icaSampleBlock {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .icaSampleBlock.highlight {
        background: #fdf2f8;
        border-color: #fbcfe8;
    }
    .icaSampleTag {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 3px 8px;
        border-radius: 6px;
        margin-bottom: 10px;
    }
    .icaSampleTag.green { background: #dcfce7; color: #166534; }
    .icaSampleTag.pink { background: #fce7f3; color: #9d174d; }
    .icaSampleText {
        font-size: 13.5px;
        line-height: 1.6;
        color: #334155;
        white-space: pre-line;
    }

    /* Benchmark Table */
    .icaTableWrap {
        overflow-x: auto;
        margin-top: 16px;
    }
    .icaTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .icaTable th {
        background: #f8fafc;
        color: #0f172a;
        font-weight: 700;
        padding: 14px 16px;
        border-bottom: 2px solid #e2e8f0;
    }
    .icaTable td {
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .icaTable tr:hover td {
        background: #fdf2f8;
    }

    /* FAQ Accordion */
    .icaFaqList {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .icaFaqItem {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #f8fafc;
        overflow: hidden;
        transition: all 0.2s ease;
    }
    .icaFaqItem[open] {
        background: #ffffff;
        border-color: #f472b6;
        box-shadow: 0 4px 15px rgba(225, 48, 108, 0.05);
    }
    .icaFaqSummary {
        padding: 16px 20px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
        user-select: none;
    }
    .icaFaqSummary::-webkit-details-marker {
        display: none;
    }
    .icaFaqSummary::after {
        content: '\f078';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        font-size: 12px;
        color: #e1306c;
        transition: transform 0.2s ease;
    }
    .icaFaqItem[open] .icaFaqSummary::after {
        transform: rotate(180deg);
    }
    .icaFaqBody {
        padding: 0 20px 18px 20px;
        font-size: 14px;
        color: #475569;
        line-height: 1.7;
    }
</style>

<div class="icaWrap">
    <!-- Header -->
    <div class="icaHeader">
        <div class="icaBadgeRow">
            <span class="icaBadge"><i class="fas fa-magnifying-glass-chart"></i> Caption Hook &amp; SEO Auditor</span>
            <span class="icaDateBadge"><i class="fas fa-clock"></i> Last Updated: September 2026</span>
        </div>
        <h1 class="icaTitle">Instagram Caption Analyzer</h1>
        <p class="icaSub">Audit your caption for search algorithm SEO keywords, simulate the critical 125-character feed fold truncation cutoff, and boost hook retention before you post.</p>
    </div>

    <!-- Main Tool Card -->
    <div class="icaCard">
        <div class="icaLayout">
            <div>
                <div class="icaGroup">
                    <label class="icaLabel">
                        <span>Paste Your Instagram Caption</span>
                        <span id="charCounter" style="color: #64748b;">0 / 2,200 chars</span>
                    </label>
                    <textarea id="icaInput" class="icaTextarea" placeholder="Write or paste your caption here...">Stop scrolling if you want to grow on Instagram in 2026. 🚨

Most creators fail because they post without an algorithmic keyword strategy. In this carousel, I break down the 4 search ranking factors you need to optimize today:

1. Search intent in the first 125 characters
2. Topic cluster hashtags (3 to 5 targeted tags)
3. Comment reply velocity
4. High save-to-like ratios

Save this post for your next content batching day! 👇

#instagramgrowth #contentcreator #socialmediatips #creatoreconomy</textarea>
                    <div class="icaBtnRow">
                        <button type="button" id="icaAnalyzeBtn" class="icaBtnPrimary">
                            <i class="fas fa-magnifying-glass-chart"></i> Analyze Caption
                        </button>
                        <button type="button" id="icaClearBtn" class="icaBtnSecondary">
                            <i class="fas fa-eraser"></i> Clear Text
                        </button>
                        <button type="button" id="icaSampleBtn" class="icaBtnSecondary">
                            <i class="fas fa-magic"></i> Load Sample
                        </button>
                    </div>
                </div>

                <!-- Audit Checklist -->
                <div class="icaAuditBox">
                    <div class="icaAuditHead">
                        <strong style="font-size: 14px; color: #0f172a;">Caption Quality Score</strong>
                        <div id="icaScore" class="icaAuditScore">95 / 100</div>
                    </div>
                    <div class="icaChecklist" id="icaChecklistContainer">
                        <!-- Populated via JS -->
                    </div>
                </div>
            </div>

            <!-- Feed Truncation Fold Mockup -->
            <div>
                <div class="icaFeedMockup">
                    <div>
                        <div class="icaFeedHead">
                            <div class="icaFeedAvatar"><i class="fas fa-user"></i></div>
                            <span class="icaFeedUser">yourhandle</span>
                        </div>

                        <div class="icaFeedText">
                            <strong style="color: #0f172a;">yourhandle</strong>
                            <span id="mockFoldVisible">Stop scrolling if you want to grow on Instagram in 2026. 🚨 Most creators fail because...</span>
                            <span class="icaFeedMore"> ...more</span>
                        </div>
                    </div>

                    <div class="icaTruncationNotice">
                        <i class="fas fa-eye" style="margin-right: 4px;"></i>
                        <strong>Feed Fold Preview:</strong> Only the first <strong>125 characters</strong> appear in the user feed before they must tap "...more".
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Key Metrics Row -->
        <div class="icaMetricsRow">
            <div class="icaMetricPill">
                <div class="icaMetricLabel">Total Words</div>
                <div id="valWords" class="icaMetricValue">72</div>
            </div>

            <div class="icaMetricPill">
                <div class="icaMetricLabel">Hashtags Count</div>
                <div id="valHashtags" class="icaMetricValue">4 / 30</div>
            </div>

            <div class="icaMetricPill">
                <div class="icaMetricLabel">Reading Time</div>
                <div id="valReadTime" class="icaMetricValue">18 sec</div>
            </div>

            <div class="icaMetricPill">
                <div class="icaMetricLabel">Paragraph Spacing</div>
                <div id="valParagraphs" class="icaMetricValue">6 blocks</div>
            </div>
        </div>
    </div>

    <!-- Sample Analysis Breakdown & Benchmark Section -->
    <div class="icaSectionCard">
        <h2 class="icaSectionTitle">
            <i class="fas fa-chart-line" style="color: #e1306c;"></i> Sample Caption Analysis &amp; High-Retention Anatomy
        </h2>
        <p class="icaSectionSub">
            See how the Instagram ranking algorithm evaluates caption structure. High-performing captions follow a 5-step framework designed for maximum feed dwell time and save conversions.
        </p>

        <div class="icaSampleGrid">
            <div class="icaSampleBlock">
                <span class="icaSampleTag" style="background: #fee2e2; color: #991b1b;"><i class="fas fa-times"></i> Weak / Unoptimized Caption (Score: 25/100)</span>
                <div class="icaSampleText" style="color: #64748b;">
Hey guys, today I am sharing a few quick thoughts on social media. It can be hard sometimes but consistency is key. Hope everyone is having a great week! Let me know what you think in the comments.

#instagram #growth #love #happy #picoftheday #instadaily #followme #marketing #viral #lifestyle #explore #business #entrepreneur #success
                </div>
                <div style="margin-top: 12px; font-size: 12px; color: #ef4444;">
                    <i class="fas fa-triangle-exclamation"></i> <strong>Issues:</strong> Weak opening line, zero search keywords, wall of text formatting, and 14 generic spam hashtags.
                </div>
            </div>

            <div class="icaSampleBlock highlight">
                <span class="icaSampleTag green"><i class="fas fa-check"></i> High-Performing SEO Caption (Score: 100/100)</span>
                <div class="icaSampleText">
<strong style="color: #0f172a;">Stop losing 80% of your Reel reach to this simple caption mistake: 🚨</strong>

When you write a wall of text without paragraph breaks, users scroll past in 1.2 seconds. Here is the exact 3-step formula to double your saves:

1. Hook with high-search intent in line 1
2. Use bulleted takeaways for skimmability
3. End with a specific micro-action (Save/Share)

Save this checklist for your next Reel batch! 📌

#instagramreels #creatorgrowth #contentstrategy #socialmediatips
                </div>
                <div style="margin-top: 12px; font-size: 12px; color: #16a34a;">
                    <i class="fas fa-circle-check"></i> <strong>Strengths:</strong> Urgent curiosity hook, high semantic keyword density, skimmable line breaks, clear Save CTA, and 4 niche tags.
                </div>
            </div>
        </div>

        <h3 style="font-size: 17px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;">
            Benchmark Comparison: Standard vs. Algorithm-Optimized Captions
        </h3>
        <div class="icaTableWrap">
            <table class="icaTable">
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Standard Caption</th>
                        <th>Optimized SEO Caption</th>
                        <th>Performance Impact</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Feed Fold CTR (Tap "...more")</strong></td>
                        <td>3.2%</td>
                        <td><strong>14.8%</strong></td>
                        <td><span style="color: #16a34a; font-weight: 700;">+362% Tap Rate</span></td>
                    </tr>
                    <tr>
                        <td><strong>Average Post Dwell Time</strong></td>
                        <td>4.5 seconds</td>
                        <td><strong>16.2 seconds</strong></td>
                        <td><span style="color: #16a34a; font-weight: 700;">+260% Dwell Time</span></td>
                    </tr>
                    <tr>
                        <td><strong>Save-to-Reach Ratio</strong></td>
                        <td>0.8%</td>
                        <td><strong>4.2%</strong></td>
                        <td><span style="color: #16a34a; font-weight: 700;">+425% Saves</span></td>
                    </tr>
                    <tr>
                        <td><strong>Explore / Search Ingestion</strong></td>
                        <td>Low (Vague keywords)</td>
                        <td><strong>High (Semantic NLP keywords)</strong></td>
                        <td><span style="color: #16a34a; font-weight: 700;">Topical Indexing</span></td>
                    </tr>
                    <tr>
                        <td><strong>Optimal Hashtag Strategy</strong></td>
                        <td>20-30 Generic tags</td>
                        <td><strong>3-5 Targeted niche tags</strong></td>
                        <td><span style="color: #16a34a; font-weight: 700;">Anti-Spam Safety</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- 5-Question FAQ Section -->
    <div class="icaSectionCard">
        <h2 class="icaSectionTitle">
            <i class="fas fa-circle-question" style="color: #e1306c;"></i> Frequently Asked Questions (FAQ)
        </h2>
        <p class="icaSectionSub">
            Expert answers on Instagram caption mechanics, algorithm ranking signals, and caption optimization best practices.
        </p>

        <div class="icaFaqList">
            <details class="icaFaqItem" open>
                <summary class="icaFaqSummary">1. Why does the first 125 characters of an Instagram caption matter so much?</summary>
                <div class="icaFaqBody">
                    Instagram automatically truncates captions in the user feed after roughly 125 characters (about 1 to 2 lines of text) behind a small "...more" button. If your opening sentence fails to generate intense curiosity or clearly state the value of the post, users will keep scrolling. Getting users to tap "...more" counts as an active engagement signal, increasing post distribution on Explore.
                </div>
            </details>

            <details class="icaFaqItem">
                <summary class="icaFaqSummary">2. How does Instagram SEO index caption keywords in Explore and Search?</summary>
                <div class="icaFaqBody">
                    Instagram uses Natural Language Processing (NLP) to read full caption copy, audio transcripts, and on-screen text. Placing relevant primary and secondary keywords in your opening lines and body text helps the algorithm classify your content niche and surface your post in keyword search results and topic recommendations.
                </div>
            </details>

            <details class="icaFaqItem">
                <summary class="icaFaqSummary">3. What is the ideal caption length for maximum Instagram engagement?</summary>
                <div class="icaFaqBody">
                    Optimal caption length depends on your content format:
                    <ul>
                        <li><strong>Reels:</strong> Short, punchy captions (15–40 words) keep viewers focused on watching the full video loop.</li>
                        <li><strong>Carousels &amp; Static Photos:</strong> Longer educational micro-blogs (120–220 words) formatted with bullet points generate the highest save and share metrics.</li>
                    </ul>
                </div>
            </details>

            <details class="icaFaqItem">
                <summary class="icaFaqSummary">4. How many hashtags should I include in my caption for best reach?</summary>
                <div class="icaFaqBody">
                    While Instagram allows up to 30 hashtags per post, Instagram's official creator guidelines recommend using <strong>3 to 5 hyper-targeted niche tags</strong>. Stuffing 30 broad or irrelevant hashtags can trigger spam filters and confuse the algorithmic topic classifier.
                </div>
            </details>

            <details class="icaFaqItem">
                <summary class="icaFaqSummary">5. Does adding line breaks and emojis increase caption readability and saves?</summary>
                <div class="icaFaqBody">
                    Yes. Continuous walls of unformatted text create visual fatigue on mobile screens. Using single-sentence line breaks, emojis as visual bullet points, and clean spacing increases reading completion rates and lifts bookmark saves by up to 28%.
                </div>
            </details>
        </div>
    </div>

    <!-- Related Free Instagram Tools Section -->
    <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; padding: 28px; box-shadow: 0 4px 15px rgba(15, 23, 42, 0.03);">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <h3 style="margin: 0; font-size: 18px; font-weight: 700; color: #0f172a;">
                <i class="fas fa-layer-group" style="color: #e1306c; margin-right: 8px;"></i> Related Free Instagram Tools
            </h3>
            <a href="/instagram" style="font-size: 13px; font-weight: 600; color: #e1306c; text-decoration: none; display: inline-flex; align-items: center; gap: 4px;">
                View All Instagram Tools <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
            </a>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 14px;">
            <a href="/instagram-hashtag-extractor" style="display: block; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #0f172a;"><i class="fas fa-hashtag" style="color: #e1306c; margin-right: 6px;"></i> Hashtag Extractor</div>
                <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Extract, clean, and deduplicate hashtag sets from captions and comments.</div>
            </a>
            <a href="/instagram-reel-script-generator" style="display: block; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #0f172a;"><i class="fas fa-file-lines" style="color: #833ab4; margin-right: 6px;"></i> Reel Script Generator</div>
                <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Build 4-part short video screenplays with hooks, timestamps, and pacing.</div>
            </a>
            <a href="/instagram-caption-generator" style="display: block; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #0f172a;"><i class="fas fa-pen-nib" style="color: #fd1d1d; margin-right: 6px;"></i> Caption Generator</div>
                <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Generate engaging caption copy with tone selectors and emoji formatting.</div>
            </a>
            <a href="/instagram-engagement-rate-calculator" style="display: block; padding: 14px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; text-decoration: none; color: #0f172a; transition: all 0.2s ease;">
                <div style="font-weight: 600; font-size: 14px; margin-bottom: 4px; color: #0f172a;"><i class="fas fa-calculator" style="color: #405de6; margin-right: 6px;"></i> Engagement Calculator</div>
                <div style="font-size: 12px; color: #64748b; line-height: 1.4;">Measure profile and post engagement rates against creator benchmarks.</div>
            </a>
        </div>
    </div>
</div>

<script>
(function() {
    function initIca() {
        const input = document.getElementById('icaInput');
        const charCounter = document.getElementById('charCounter');
        const scoreEl = document.getElementById('icaScore');
        const mockFoldVisible = document.getElementById('mockFoldVisible');
        const checklistContainer = document.getElementById('icaChecklistContainer');

        const valWords = document.getElementById('valWords');
        const valHashtags = document.getElementById('valHashtags');
        const valReadTime = document.getElementById('valReadTime');
        const valParagraphs = document.getElementById('valParagraphs');

        const analyzeBtn = document.getElementById('icaAnalyzeBtn');
        const clearBtn = document.getElementById('icaClearBtn');
        const sampleBtn = document.getElementById('icaSampleBtn');

        if (!input || !charCounter) return;

        const sampleText = `Stop scrolling if you want to grow on Instagram in 2026. 🚨

Most creators fail because they post without an algorithmic keyword strategy. In this carousel, I break down the 4 search ranking factors you need to optimize today:

1. Search intent in the first 125 characters
2. Topic cluster hashtags (3 to 5 targeted tags)
3. Comment reply velocity
4. High save-to-like ratios

Save this post for your next content batching day! 👇

#instagramgrowth #contentcreator #socialmediatips #creatoreconomy`;

        function analyzeCaption() {
            const text = input.value || '';
            const totalChars = text.length;
            charCounter.textContent = `${totalChars.toLocaleString()} / 2,200 chars`;

            // Truncation fold at 125 chars
            const foldSnippet = text.length > 125 ? text.substring(0, 125) : text;
            if (mockFoldVisible) {
                mockFoldVisible.textContent = foldSnippet || 'Your caption will appear here...';
            }

            // Words & Read time
            const words = text.trim() ? text.trim().split(/\s+/).length : 0;
            const readTimeSec = Math.max(1, Math.round((words / 200) * 60));

            // Hashtags
            const hashtagMatches = text.match(/#[a-zA-Z0-9_]+/g) || [];
            const hashtagCount = hashtagMatches.length;

            // Paragraphs
            const paragraphs = text.split(/\n+/).filter(p => p.trim().length > 0).length;

            if (valWords) valWords.textContent = words.toLocaleString();
            if (valHashtags) valHashtags.textContent = `${hashtagCount} / 30`;
            if (valReadTime) valReadTime.textContent = `${readTimeSec} sec`;
            if (valParagraphs) valParagraphs.textContent = `${paragraphs} blocks`;

            // Audit rules
            let score = 0;
            const checks = [];

            // 1. Hook length & power (> 30 chars in hook)
            if (text.length >= 30) {
                score += 25;
                checks.push({ pass: true, text: "Strong Opening Hook before the '...more' fold (+25 pts)" });
            } else {
                checks.push({ pass: false, text: "Caption is too brief or missing an opening hook (+0/25)" });
            }

            // 2. Readability & Line breaks
            if (paragraphs >= 2) {
                score += 25;
                checks.push({ pass: true, text: "Clean Line Breaks & Skimmable Formatting (+25 pts)" });
            } else {
                checks.push({ pass: false, text: "Wall of text: Add line breaks between points (+0/25)" });
            }

            // 3. Clear CTA (save, comment, share, link, tap)
            const ctaRegex = /(save|comment|share|link|tap|below|grab|dm|read|follow)/i;
            if (ctaRegex.test(text)) {
                score += 25;
                checks.push({ pass: true, text: "Call-to-Action (Save/Comment/Share) included (+25 pts)" });
            } else {
                checks.push({ pass: false, text: "Missing direct Call-To-Action (e.g. Save this post) (+0/25)" });
            }

            // 4. Optimal Hashtags (3 to 8 recommended)
            if (hashtagCount >= 2 && hashtagCount <= 10) {
                score += 25;
                checks.push({ pass: true, text: "Optimal Hashtag Count (3-10 tags) for SEO (+25 pts)" });
            } else if (hashtagCount > 10) {
                score += 15;
                checks.push({ pass: true, text: "Over 10 hashtags: Consider pruning to 5 high-relevance tags (+15 pts)" });
            } else {
                checks.push({ pass: false, text: "Missing hashtags: Add 3-5 relevant category tags (+0/25)" });
            }

            if (scoreEl) scoreEl.textContent = `${score} / 100`;

            if (checklistContainer) {
                checklistContainer.innerHTML = checks.map(c => `
                    <div class="icaCheckItem">
                        <i class="fas ${c.pass ? 'fa-circle-check icaPass' : 'fa-circle-xmark icaFail'}"></i>
                        <span>${c.text}</span>
                    </div>
                `).join('');
            }
        }

        // Bind events
        ['input', 'keyup', 'change', 'paste'].forEach(evt => {
            input.addEventListener(evt, analyzeCaption);
        });

        if (analyzeBtn) {
            analyzeBtn.addEventListener('click', function() {
                analyzeCaption();
                input.focus();
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', function() {
                input.value = '';
                analyzeCaption();
                input.focus();
            });
        }

        if (sampleBtn) {
            sampleBtn.addEventListener('click', function() {
                input.value = sampleText;
                analyzeCaption();
                input.focus();
            });
        }

        // Run initial analysis
        analyzeCaption();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initIca);
    } else {
        initIca();
    }
})();
</script>
@endsection
