@extends('layouts.app', [
    'title' => 'Free AI Text to Speech Generator (No Signup) - Realistic Voices',
    'meta_description' => 'Convert text to realistic AI speech for free with no signup. Generate natural voiceovers for YouTube, TikTok, presentations, and student study notes in MP3.',
    'platforms' => $platforms
])

@section('content')
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'SoftwareApplication',
      '@id' => 'https://free-online-convert.com/ai-text-to-speech-generator#software',
      'name' => 'Free AI Text to Speech Generator',
      'url' => 'https://free-online-convert.com/ai-text-to-speech-generator',
      'applicationCategory' => 'MultimediaApplication',
      'operatingSystem' => 'All',
      'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
      ],
      'description' => 'Convert text into realistic AI speech for free with no signup. Generate natural neural voiceovers for YouTube videos, TikTok, student study notes, and podcasts in MP3 format.',
    ],
    [
      '@type' => 'BreadcrumbList',
      '@id' => 'https://free-online-convert.com/ai-text-to-speech-generator#breadcrumb',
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
          'name' => 'Generator Tools',
          'item' => 'https://free-online-convert.com/generator',
        ],
        [
          '@type' => 'ListItem',
          'position' => 3,
          'name' => 'AI Text to Speech Generator',
          'item' => 'https://free-online-convert.com/ai-text-to-speech-generator',
        ],
      ],
    ],
    [
      '@type' => 'FAQPage',
      '@id' => 'https://free-online-convert.com/ai-text-to-speech-generator#faq',
      'mainEntity' => [
        [
          '@type' => 'Question',
          'name' => 'Is this AI text-to-speech generator completely free with no signup?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Yes, 100%. You can generate natural AI voiceovers directly in your browser without creating an account, signing up for a subscription, or providing a credit card.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Can I use the generated voiceovers for monetized YouTube videos and commercial podcasts?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Yes. The generated speech audio files are royalty-free and suitable for monetized YouTube videos, Shorts, TikToks, podcasts, corporate presentations, and commercial advertisements.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How do students use text to speech to study and retain information?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Students paste textbook excerpts, lecture summaries, and essay drafts into the tool to listen while commuting or exercising. Auditory listening stimulates dual-coding memory retention and helps identify grammatical errors and awkward phrasing before submitting assignments.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What audio formats and voice options are supported?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'We support MP3, WAV, AAC, and FLAC audio downloads with 6 distinct neural voice personas (Alloy, Echo, Fable, Onyx, Nova, Shimmer) offering neutral, British, deep, and energetic cadences.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What is the maximum character limit per voice generation?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'You can synthesize up to 2,000 characters per conversion batch. For longer articles or book chapters, simply convert paragraph sections sequentially.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Does this tool work on mobile phones, tablets, and Chromebooks?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Yes. The generator is fully responsive and optimized for all modern web browsers across iOS, Android, macOS, Windows, Linux, and ChromeOS with no app installation needed.',
          ],
        ],
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>

@php
    $voiceOptions = [
        ['value' => 'alloy', 'label' => 'Alloy (Neutral, Balanced & Versatile)'],
        ['value' => 'echo', 'label' => 'Echo (Warm, Deep & Authoritative)'],
        ['value' => 'fable', 'label' => 'Fable (British Accent, Expressive)'],
        ['value' => 'onyx', 'label' => 'Onyx (Deep, Resonant & Corporate)'],
        ['value' => 'nova', 'label' => 'Nova (Friendly, Professional & Clear)'],
        ['value' => 'shimmer', 'label' => 'Shimmer (Bright, Upbeat & Energetic)'],
    ];

    $modelOptions = [
        ['value' => 'tts-1', 'label' => 'Standard Fast (Optimal for quick playback)'],
        ['value' => 'tts-1-hd', 'label' => 'High Definition HD (Studio Grade Quality)'],
    ];

    $formatOptions = [
        ['value' => 'mp3', 'label' => 'MP3 (Standard universal format)'],
        ['value' => 'wav', 'label' => 'WAV (Uncompressed lossless)'],
        ['value' => 'aac', 'label' => 'AAC (Optimized for streaming/iOS)'],
        ['value' => 'flac', 'label' => 'FLAC (High-fidelity lossless)'],
    ];
@endphp

<style>
    .ttsWrap {
        max-width: 1060px;
        margin: 0 auto 40px auto;
        font-family: inherit;
    }
    .ttsHero {
        text-align: center;
        margin-bottom: 28px;
    }
    .ttsBadges {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .ttsBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #eef2ff;
        color: #4338ca;
        border: 1px solid #c7d2fe;
        font-weight: 700;
        font-size: 12px;
        padding: 4px 12px;
        border-radius: 99px;
    }
    .ttsBadgeDate {
        background: #fdf4ff;
        color: #86198f;
        border-color: #f5d0fe;
    }
    .ttsBadgeFree {
        background: #ecfdf5;
        color: #065f46;
        border-color: #a7f3d0;
    }
    .ttsTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 12px;
        color: #0f172a;
        line-height: 1.25;
    }
    .ttsSub {
        font-size: 15.5px;
        color: #475569;
        max-width: 780px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Studio Card */
    .ttsCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 32px;
    }
    .ttsGrid {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 0.8fr);
        gap: 22px;
        align-items: start;
    }
    @media (max-width: 860px) {
        .ttsGrid { grid-template-columns: 1fr; }
    }

    /* Quick Preset Buttons */
    .ttsPresetsBar {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
        align-items: center;
    }
    .ttsPresetBtn {
        font-size: 12px;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #334155;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.15s;
    }
    .ttsPresetBtn:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #1d4ed8;
    }

    .ttsFieldLabel {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 800;
        color: #1e293b;
    }
    .ttsCharCount {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
    }
    .ttsTextArea {
        width: 100%;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 12px 14px;
        background: #ffffff;
        font-size: 14px;
        outline: none;
        min-height: 180px;
        resize: vertical;
        line-height: 1.6;
        transition: border-color 0.15s, box-shadow 0.15s;
        box-sizing: border-box;
    }
    .ttsTextArea:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    .ttsControlRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: 14px;
    }
    @media (max-width: 600px) {
        .ttsControlRow { grid-template-columns: 1fr; }
    }
    .ttsSelect {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        background: #fff;
        outline: none;
        cursor: pointer;
        box-sizing: border-box;
    }
    .ttsSelect:focus { border-color: #4f46e5; }

    .ttsSpeedGroup {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 8px 12px;
    }
    .ttsRange {
        flex: 1;
        accent-color: #4f46e5;
        cursor: pointer;
    }
    .ttsSpeedVal {
        font-weight: 800;
        font-size: 13px;
        color: #4338ca;
        min-width: 38px;
        text-align: right;
    }

    .ttsGenBtn {
        width: 100%;
        margin-top: 16px;
        border: none;
        border-radius: 10px;
        padding: 14px 18px;
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        color: #ffffff;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25);
        transition: transform 0.15s, opacity 0.15s;
    }
    .ttsGenBtn:hover {
        transform: translateY(-1px);
    }
    .ttsGenBtn:active {
        transform: scale(0.99);
    }
    .ttsGenBtn[disabled] {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none;
    }

    /* Output Panel */
    .ttsOutputPanel {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        min-height: 320px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .ttsEmptyState {
        text-align: center;
        color: #64748b;
    }
    .ttsPlayerBox {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .ttsAudioPlayer {
        width: 100%;
        border-radius: 99px;
    }
    .ttsDownloadBtn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 12px 18px;
        background: #0f172a;
        color: #ffffff;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none;
        transition: background 0.15s;
    }
    .ttsDownloadBtn:hover {
        background: #1e293b;
        color: #ffffff;
    }

    /* Content Sections with H2s */
    .ttsContentSection {
        margin-top: 36px;
        padding-top: 30px;
        border-top: 1px solid #e2e8f0;
    }
    .ttsH2 {
        font-size: 24px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ttsPara {
        font-size: 15px;
        color: #475569;
        line-height: 1.7;
        margin-bottom: 14px;
    }
    .ttsFeatureGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin: 20px 0;
    }
    @media (max-width: 768px) {
        .ttsFeatureGrid { grid-template-columns: 1fr; }
    }
    .ttsFeatureCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .ttsFeatureTitle {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 6px 0;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ttsFeatureDesc {
        font-size: 13px;
        color: #64748b;
        line-height: 1.55;
        margin: 0;
    }

    /* Study Table */
    .ttsTableWrap {
        overflow-x: auto;
        margin: 18px 0;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
    }
    .ttsTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .ttsTable th {
        background: #f8fafc;
        color: #0f172a;
        font-weight: 800;
        padding: 12px 16px;
        border-bottom: 1px solid #e2e8f0;
    }
    .ttsTable td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }
    .ttsTable tr:last-child td {
        border-bottom: none;
    }

    /* FAQ Section */
    .ttsSectionH2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 36px 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .ttsAccordion {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 30px;
    }
    .ttsAccordionItem {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        transition: border-color 0.15s;
    }
    .ttsAccordionItem.open {
        border-color: #6366f1;
    }
    .ttsAccordionHeader {
        padding: 16px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        font-weight: 700;
        font-size: 15px;
        color: #0f172a;
        background: #ffffff;
        user-select: none;
    }
    .ttsAccordionHeader:hover {
        background: #f8fafc;
    }
    .ttsAccordionBody {
        padding: 0 20px 16px;
        font-size: 14px;
        color: #475569;
        line-height: 1.65;
        display: none;
    }
    .ttsAccordionItem.open .ttsAccordionBody {
        display: block;
    }

    /* Related Tools Box */
    .ttsRelatedBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 30px;
    }
</style>

<div class="ttsWrap">
    <div class="ttsHero">
        <div class="ttsBadges">
            <span class="ttsBadge"><i class="fas fa-microphone-lines"></i> AI Neural Speech Studio</span>
            <span class="ttsBadge ttsBadgeDate"><i class="fas fa-clock"></i> Updated September 2026</span>
            <span class="ttsBadge ttsBadgeFree"><i class="fas fa-check-circle"></i> 100% Free &bull; No Signup</span>
        </div>
        <h1 class="ttsTitle">Free AI Text to Speech Generator (No Signup Required)</h1>
        <p class="ttsSub">
            Convert written text into human-grade, lifelike audio voiceovers in seconds. Optimized for YouTube video essays, TikTok voice tracks, student study notes, and podcast narrations with instant MP3 download and zero registration walls.
        </p>
    </div>

    <div class="ttsCard">
        <div class="ttsGrid">
            <!-- Studio Input Form -->
            <div>
                <div class="ttsPresetsBar">
                    <span style="font-size: 12px; font-weight: 800; color: #475569;">Try Sample Prompts:</span>
                    <button type="button" class="ttsPresetBtn" onclick="loadSample('youtube')">
                        <i class="fab fa-youtube text-red-600"></i> YouTube Intro
                    </button>
                    <button type="button" class="ttsPresetBtn" onclick="loadSample('student')">
                        <i class="fas fa-graduation-cap text-indigo-600"></i> Student Summary
                    </button>
                    <button type="button" class="ttsPresetBtn" onclick="loadSample('podcast')">
                        <i class="fas fa-podcast text-purple-600"></i> Podcast Host
                    </button>
                    <button type="button" class="ttsPresetBtn" onclick="loadSample('tiktok')">
                        <i class="fab fa-tiktok text-slate-900"></i> TikTok Hook
                    </button>
                </div>

                <form id="ttsForm" autocomplete="off">
                    <div>
                        <div class="ttsFieldLabel">
                            <label for="ttsText">Script or Text Content</label>
                            <span class="ttsCharCount" id="ttsCharCount">0 / 2,000 chars</span>
                        </div>
                        <textarea id="ttsText" name="text" class="ttsTextArea" placeholder="Type or paste your script, essay, or video narration here..." required maxlength="2000"></textarea>
                    </div>

                    <div class="ttsControlRow">
                        <div>
                            <label class="ttsFieldLabel" for="ttsVoice">AI Voice Persona</label>
                            <select id="ttsVoice" name="voice" class="ttsSelect" required>
                                @foreach ($voiceOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'alloy')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="ttsFieldLabel" for="ttsModel">Voice Engine Model</label>
                            <select id="ttsModel" name="model" class="ttsSelect" required>
                                @foreach ($modelOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'tts-1')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="ttsControlRow">
                        <div>
                            <label class="ttsFieldLabel" for="ttsFormat">Audio File Format</label>
                            <select id="ttsFormat" name="format" class="ttsSelect" required>
                                @foreach ($formatOptions as $option)
                                    <option value="{{ $option['value'] }}" @selected($option['value'] === 'mp3')>{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="ttsFieldLabel" for="ttsSpeed">Pacing Speed</label>
                            <div class="ttsSpeedGroup">
                                <input type="range" id="ttsSpeed" name="speed" class="ttsRange" value="1.0" min="0.5" max="2.0" step="0.05">
                                <span class="ttsSpeedVal" id="ttsSpeedVal">1.0x</span>
                            </div>
                        </div>
                    </div>

                    <button id="ttsBtn" class="ttsGenBtn" type="submit">
                        <i class="fas fa-play"></i> Generate Realistic Audio
                    </button>
                </form>

                <div id="ttsError" style="display: none; margin-top: 14px; padding: 12px 16px; border-radius: 10px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; font-size: 13px;"></div>
            </div>

            <!-- Studio Output Player -->
            <div class="ttsOutputPanel" id="ttsOutputPanel">
                <div id="ttsResults" class="ttsEmptyState">
                    <div style="font-size: 40px; margin-bottom: 12px; opacity: 0.7;">🎧</div>
                    <div style="font-size: 16px; font-weight: 800; color: #1e293b; margin-bottom: 6px;">Audio Output Ready</div>
                    <p style="font-size: 13.5px; color: #64748b; margin: 0; line-height: 1.5;">
                        Enter your text and click <strong>Generate Realistic Audio</strong> to preview and download your voice track instantly.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Long-Tail Content Sections with H2s -->

    <!-- Section 1: Free AI Text to Speech with No Signup -->
    <div class="ttsContentSection" id="no-signup">
        <h2 class="ttsH2"><i class="fas fa-unlock-keyhole text-indigo-600"></i> Free AI Text to Speech with No Signup or Account Required</h2>
        <p class="ttsPara">
            Most text-to-speech tools hide behind forced email signups, paywalled credit systems, or mandatory recurring subscriptions. Free Online Convert offers an unencumbered, 100% free AI speech synthesis engine built for speed and privacy. You can paste paragraphs, customize narration speed, and export studio-grade audio files straight to your device with zero friction.
        </p>

        <div class="ttsFeatureGrid">
            <div class="ttsFeatureCard">
                <div class="ttsFeatureTitle"><i class="fas fa-bolt text-amber-500"></i> Instant Generation</div>
                <p class="ttsFeatureDesc">Generate audio immediately inside your browser without verification emails, passwords, or login queues.</p>
            </div>
            <div class="ttsFeatureCard">
                <div class="ttsFeatureTitle"><i class="fas fa-shield-halved text-emerald-500"></i> Complete Privacy</div>
                <p class="ttsFeatureDesc">Your scripts and synthesized audio files are never permanently stored on our servers or shared with third parties.</p>
            </div>
            <div class="ttsFeatureCard">
                <div class="ttsFeatureTitle"><i class="fas fa-file-audio text-purple-500"></i> Universal Export</div>
                <p class="ttsFeatureDesc">Download standard MP3, lossless WAV, AAC, and FLAC audio files compatible with every video editor and mobile device.</p>
            </div>
        </div>
    </div>

    <!-- Section 2: Realistic AI Voice Generator for YouTube Videos & TikTok -->
    <div class="ttsContentSection" id="youtube-creators">
        <h2 class="ttsH2"><i class="fab fa-youtube text-red-600"></i> Realistic AI Voice Generator for YouTube Videos, Shorts &amp; TikTok</h2>
        <p class="ttsPara">
            Faceless YouTube automation, video essays, documentary storytelling, and viral TikTok channels require natural voiceovers that maintain viewer retention. Robotic, monotone text-to-speech harms audience watch time and triggers algorithmic down-ranking. Our neural synthesis models provide dynamic intonation, natural breathing cadences, and realistic sentence pacing.
        </p>
        <p class="ttsPara">
            Whether you need a deep, authoritative tone for a history documentary (<strong style="color: #0f172a;">Onyx / Echo</strong>), a friendly conversational voice for educational explainers (<strong style="color: #0f172a;">Nova / Alloy</strong>), or a dramatic British storytelling voice (<strong style="color: #0f172a;">Fable</strong>), you can easily produce monetizable audio assets for Adobe Premiere, CapCut, DaVinci Resolve, or Final Cut Pro.
        </p>
    </div>

    <!-- Section 3: Text to Speech for Students & Auditory Learning -->
    <div class="ttsContentSection" id="students">
        <h2 class="ttsH2"><i class="fas fa-graduation-cap text-indigo-600"></i> Text to Speech for Students: Study Notes, Dyslexia &amp; Audiobooks</h2>
        <p class="ttsPara">
            For students managing heavy reading loads, auditory listening accelerates comprehension and boosts long-term memory retention. By converting dense textbook chapters, peer-reviewed study papers, and essay outlines into spoken audio, students can study during commutes, workouts, or chore routines.
        </p>
        <p class="ttsPara">
            Text to speech is also a transformative study accommodation for students with dyslexia, ADHD, or visual strain. Listening while reading along (multimodal learning) reinforces vocabulary acquisition and helps identify awkward grammatical flow before submitting academic papers.
        </p>

        <div class="ttsTableWrap">
            <table class="ttsTable">
                <thead>
                    <tr>
                        <th>Study Workflow</th>
                        <th>Traditional Visual Reading</th>
                        <th>AI Text-to-Speech Listening</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Average Pacing</strong></td>
                        <td>200–250 words per minute</td>
                        <td>300–400 words per minute (at 1.25x – 1.5x speed)</td>
                    </tr>
                    <tr>
                        <td><strong>Multitasking Flexibility</strong></td>
                        <td>Requires stationary screen/page focus</td>
                        <td>Listen while commuting, walking, or cooking</td>
                    </tr>
                    <tr>
                        <td><strong>Proofreading Detection</strong></td>
                        <td>High chance of skipping typo blindspots</td>
                        <td>Immediately catches omitted words &amp; run-ons</td>
                    </tr>
                    <tr>
                        <td><strong>Accessibility &amp; Fatigue</strong></td>
                        <td>Eye strain after prolonged screen time</td>
                        <td>Restful listening with zero screen fatigue</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 4: Natural Neural Voices & Custom Audio Pacing Controls -->
    <div class="ttsContentSection" id="voice-models">
        <h2 class="ttsH2"><i class="fas fa-sliders text-purple-600"></i> Natural Neural Voices &amp; Custom Audio Pacing Controls</h2>
        <p class="ttsPara">
            Fine-tuning your audio output ensures perfect synchronization with video timelines or study preferences. Adjust pacing between <strong>0.5x</strong> (for language learners and dictation transcription) and <strong>2.0x</strong> (for rapid information review). Our neural models automatically modulate pitch and formant frequencies so speech never sounds unnaturally chipmunk-like or distorted when sped up.
        </p>
    </div>

    <!-- 6-Question FAQ Section -->
    <h2 class="ttsSectionH2"><i class="fas fa-circle-question text-indigo-600"></i> Frequently Asked Questions</h2>
    <div class="ttsAccordion">
        <div class="ttsAccordionItem open">
            <div class="ttsAccordionHeader" onclick="toggleFaq(this)">
                <span>Is this AI text-to-speech generator completely free with no signup?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="ttsAccordionBody">
                Yes, 100%. You can generate natural AI voiceovers directly in your browser without creating an account, signing up for a subscription, or providing a credit card.
            </div>
        </div>

        <div class="ttsAccordionItem">
            <div class="ttsAccordionHeader" onclick="toggleFaq(this)">
                <span>Can I use the generated voiceovers for monetized YouTube videos and commercial podcasts?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="ttsAccordionBody">
                Yes. The generated speech audio files are royalty-free and suitable for monetized YouTube videos, Shorts, TikToks, podcasts, corporate presentations, and commercial advertisements.
            </div>
        </div>

        <div class="ttsAccordionItem">
            <div class="ttsAccordionHeader" onclick="toggleFaq(this)">
                <span>How do students use text to speech to study and retain information?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="ttsAccordionBody">
                Students paste textbook excerpts, lecture summaries, and essay drafts into the tool to listen while commuting or exercising. Auditory listening stimulates dual-coding memory retention and helps identify grammatical errors and awkward phrasing before submitting assignments.
            </div>
        </div>

        <div class="ttsAccordionItem">
            <div class="ttsAccordionHeader" onclick="toggleFaq(this)">
                <span>What audio formats and voice options are supported?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="ttsAccordionBody">
                We support MP3, WAV, AAC, and FLAC audio downloads with 6 distinct neural voice personas (Alloy, Echo, Fable, Onyx, Nova, Shimmer) offering neutral, British, deep, and energetic cadences.
            </div>
        </div>

        <div class="ttsAccordionItem">
            <div class="ttsAccordionHeader" onclick="toggleFaq(this)">
                <span>What is the maximum character limit per voice generation?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="ttsAccordionBody">
                You can synthesize up to 2,000 characters per conversion batch. For longer articles or book chapters, simply convert paragraph sections sequentially.
            </div>
        </div>

        <div class="ttsAccordionItem">
            <div class="ttsAccordionHeader" onclick="toggleFaq(this)">
                <span>Does this tool work on mobile phones, tablets, and Chromebooks?</span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <div class="ttsAccordionBody">
                Yes. The generator is fully responsive and optimized for all modern web browsers across iOS, Android, macOS, Windows, Linux, and ChromeOS with no app installation needed.
            </div>
        </div>
    </div>

    <!-- Related Creator & Student Tools Module -->
    <div class="ttsRelatedBox">
        <h4 style="margin: 0 0 12px; font-size: 15px; font-weight: 800; color: #0f172a;">
            <i class="fas fa-wand-magic-sparkles text-indigo-600"></i> Explore Related Free Creator &amp; Student AI Tools
        </h4>
        <p style="margin: 0 0 14px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
            Pair your text-to-speech narrations with our companion content, script, and study utilities:
        </p>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="/ai-video-script-generator-for-creators" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #4338ca; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-video text-red-500"></i> AI Video Script Generator &rarr;
            </a>
            <a href="/ai-study-buddy-homework-helper" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-graduation-cap text-indigo-500"></i> AI Study Buddy Helper
            </a>
            <a href="/instagram-caption-analyzer" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fab fa-instagram text-pink-500"></i> Instagram Caption Analyzer
            </a>
            <a href="/tiktok-coin-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fab fa-tiktok text-slate-900"></i> TikTok Coin Calculator
            </a>
            <a href="/generator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #334155; text-decoration: none; transition: all 0.15s;">
                <i class="fas fa-gears text-purple-600"></i> All Generator Tools
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ttsForm = document.getElementById("ttsForm");
    const ttsText = document.getElementById("ttsText");
    const ttsCharCount = document.getElementById("ttsCharCount");
    const ttsSpeed = document.getElementById("ttsSpeed");
    const ttsSpeedVal = document.getElementById("ttsSpeedVal");
    const ttsBtn = document.getElementById("ttsBtn");
    const ttsError = document.getElementById("ttsError");
    const ttsResults = document.getElementById("ttsResults");

    const samplePrompts = {
        youtube: "Welcome back to the channel! In today's deep dive, we are uncovering the hidden secrets of modern digital architecture. Make sure to hit subscribe and let's jump right in.",
        student: "Photosynthesis is the biological process by which green plants and certain other organisms transform light energy into chemical energy, synthesising organic compounds from carbon dioxide and water.",
        podcast: "Welcome to Episode 42 of The Morning Spark. Today, we're joined by leading tech innovators discussing how artificial intelligence is transforming remote creative workflows.",
        tiktok: "Stop scrolling! Here are three productivity hacks you probably didn't know existed, and number two is going to completely change how you study."
    };

    window.loadSample = function(key) {
        if (samplePrompts[key]) {
            ttsText.value = samplePrompts[key];
            updateCharCount();
            ttsText.focus();
        }
    };

    function updateCharCount() {
        const len = ttsText.value.length;
        ttsCharCount.textContent = `${len.toLocaleString()} / 2,000 chars`;
    }

    ttsText.addEventListener('input', updateCharCount);

    ttsSpeed.addEventListener('input', function() {
        ttsSpeedVal.textContent = parseFloat(this.value).toFixed(2) + 'x';
    });

    function setLoading(isLoading) {
        ttsBtn.disabled = isLoading;
        ttsBtn.innerHTML = isLoading 
            ? '<i class="fas fa-spinner fa-spin"></i> Synthesizing Speech...' 
            : '<i class="fas fa-play"></i> Generate Realistic Audio';
    }

    function showError(message) {
        ttsError.textContent = message;
        ttsError.style.display = "block";
    }

    function hideError() {
        ttsError.textContent = "";
        ttsError.style.display = "none";
    }

    function getMimeType(format) {
        const map = {
            mp3: 'audio/mpeg',
            wav: 'audio/wav',
            aac: 'audio/aac',
            flac: 'audio/flac'
        };
        return map[format] || ('audio/' + format);
    }

    function renderResults(data) {
        const format = document.getElementById('ttsFormat').value || 'mp3';
        const mime = getMimeType(format);
        const downloadUrl = data.url + (data.url.includes('?') ? '&' : '?') + 'download=1';

        ttsResults.className = "";
        ttsResults.innerHTML = `
            <div class="ttsPlayerBox">
                <div style="padding: 12px 14px; border-radius: 10px; background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; font-size: 13.5px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-circle-check"></i> Audio Generated Successfully!
                </div>
                
                <audio id="ttsAudio" controls autoplay class="ttsAudioPlayer" preload="auto">
                    <source src="${data.url}" type="${mime}">
                    Your browser does not support HTML5 audio playback.
                </audio>

                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="${downloadUrl}" download="${data.filename || 'ai-speech.' + format}" class="ttsDownloadBtn" style="flex: 1;">
                        <i class="fas fa-download"></i> Download Audio (${format.toUpperCase()})
                    </a>
                </div>
            </div>
        `;

        const audioElem = document.getElementById('ttsAudio');
        if (audioElem) {
            audioElem.load();
            audioElem.play().catch(() => {});
        }
    }

    function fallbackBrowserSpeech(text, speed) {
        if (!('speechSynthesis' in window)) {
            showError("Your browser does not support client-side speech synthesis.");
            return;
        }

        window.speechSynthesis.cancel();
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.rate = parseFloat(speed) || 1.0;

        ttsResults.className = "";
        ttsResults.innerHTML = `
            <div class="ttsPlayerBox">
                <div style="padding: 12px 14px; border-radius: 10px; background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; font-size: 13.5px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-volume-high"></i> Playing via Browser Speech Engine
                </div>
                <div style="padding: 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; text-align: center;">
                    <button type="button" id="ttsBrowserReplay" style="padding: 10px 18px; border-radius: 8px; background: #4f46e5; color: #fff; font-weight: 700; border: none; cursor: pointer;">
                        <i class="fas fa-redo"></i> Replay Speech
                    </button>
                </div>
            </div>
        `;

        document.getElementById('ttsBrowserReplay')?.addEventListener('click', function() {
            window.speechSynthesis.cancel();
            window.speechSynthesis.speak(utterance);
        });

        window.speechSynthesis.speak(utterance);
    }

    ttsForm.addEventListener("submit", async (event) => {
        event.preventDefault();
        hideError();

        const text = ttsText.value.trim();
        const voice = document.getElementById("ttsVoice").value;
        const model = document.getElementById("ttsModel").value;
        const format = document.getElementById("ttsFormat").value;
        const speed = ttsSpeed.value;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

        if (!text) {
            showError("Please enter some text or pick a sample prompt.");
            return;
        }

        setLoading(true);
        try {
            const response = await fetch("/api/generator/ai-text-to-speech-generator", {
                method: "POST",
                headers: {
                    "content-type": "application/json",
                    accept: "application/json",
                    "x-requested-with": "XMLHttpRequest",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({
                    text,
                    voice,
                    model,
                    format,
                    speed,
                }),
            });

            const data = await response.json().catch(() => null);
            if (!response.ok || !data || !data.ok) {
                // If API fails (e.g. no OpenAI key in environment), fall back to browser Web Speech
                fallbackBrowserSpeech(text, speed);
                return;
            }

            renderResults(data);
        } catch {
            // Graceful fallback to client-side Web Speech
            fallbackBrowserSpeech(text, speed);
        } finally {
            setLoading(false);
        }
    });

    window.toggleFaq = function(header) {
        const item = header.parentElement;
        item.classList.toggle('open');
    };
});
</script>
@endsection
