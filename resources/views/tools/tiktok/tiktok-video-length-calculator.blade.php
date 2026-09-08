@extends('layouts.app', ['title' => 'TikTok Video Length Calculator - Script Word Count to Video Duration', 'platforms' => $platforms])

@section('content')
<style>
    .vlcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .vlcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .vlcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16,185,129,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .vlcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .vlcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .vlcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .vlcTextarea {
        width: 100%;
        min-height: 160px;
        padding: 14px 16px;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        font-size: 14.5px;
        line-height: 1.6;
        color: #0f172a;
        outline: none;
        resize: vertical;
        margin-bottom: 16px;
        transition: all 0.2s;
    }
    .vlcTextarea:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
    }

    .vlcGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .vlcGrid { grid-template-columns: 1fr; }
    }
    .vlcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .vlcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        display: flex;
        justify-content: space-between;
    }
    .vlcLabel small {
        color: #64748b;
        font-weight: 500;
    }
    .vlcInput, .vlcSelect {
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
    .vlcInput:focus, .vlcSelect:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16,185,129,0.15);
    }
    .vlcBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #059669 0%, #047857 50%, #0f172a 100%);
        color: #ffffff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .vlcBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16,185,129,0.25);
    }

    /* Output Section */
    .vlcResultSection {
        margin-top: 24px;
        display: block;
    }
    .vlcSummaryBanner {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .vlcSummaryBanner { grid-template-columns: 1fr; text-align: center; }
    }
    .vlcSummaryItem {
        padding: 12px;
        background: rgba(255,255,255,0.06);
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
    }
    .vlcSummaryLabel {
        font-size: 12px;
        font-weight: 700;
        color: #a7f3d0;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .vlcSummaryValue {
        font-size: 32px;
        font-weight: 900;
        color: #ffffff;
        line-height: 1.1;
    }
    .vlcSummarySub {
        font-size: 12px;
        color: #cbd5e1;
        margin-top: 4px;
    }

    /* Pacing Breakdown */
    .vlcPacingCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .vlcPacingTitle {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .vlcPacingBar {
        display: flex;
        height: 14px;
        border-radius: 99px;
        overflow: hidden;
        margin-bottom: 14px;
    }
    .vlcPacingSegment {
        height: 100%;
        transition: width 0.3s ease;
    }
    .vlcPacingLabels {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    @media(max-width: 600px) {
        .vlcPacingLabels { grid-template-columns: 1fr; }
    }
    .vlcPacingItem {
        padding: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }
    .vlcPacingItemTitle {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .vlcPacingItemSec {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }
    .vlcPacingItemWords {
        font-size: 11.5px;
        color: #64748b;
    }

    .vlcStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .vlcStatsGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .vlcStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px;
        text-align: center;
    }
    .vlcStatTitle {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .vlcStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }
    .vlcStatDesc {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
    }

    .vlcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
    }
    .vlcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .vlcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="vlcWrap">
    <div class="vlcHeader">
        <div class="vlcBadge"><i class="fas fa-stopwatch"></i> Script Timing & Pacing Tool</div>
        <h1 class="vlcTitle">TikTok Video Length Calculator</h1>
        <p class="vlcSub">Calculate the estimated runtime of your TikTok video based on your script, word count, speaking speed, visual pauses, and check 1-minute+ Creator Rewards qualification.</p>
    </div>

    <div class="vlcCard">
        <label class="vlcLabel">
            <span><i class="fas fa-align-left"></i> Paste Your Video Script</span>
            <span id="vlcLiveWordCount" style="color: #059669; font-weight: 800;">145 words</span>
        </label>
        <textarea id="vlcScript" class="vlcTextarea" placeholder="Paste your TikTok video script here or enter word count below...">Stop scrolling! If you want to scale your TikTok account from zero to 100k followers this month, here are the exact 3 retention strategies you must follow. First, never start your video with 'Hey guys'. Your first 3 seconds must create an open curiosity loop that forces viewers to stay until the punchline. Second, pace your video at 150 to 170 words per minute with B-roll transitions every 2.5 seconds. Third, keep your videos slightly over 60 seconds so you qualify for the TikTok Creator Rewards Program and get paid for every 1,000 qualified views. Save this video so you don't lose it, and drop a comment below with your current follower count!</textarea>

        <div class="vlcGrid">
            <div class="vlcGroup">
                <label class="vlcLabel">
                    <span><i class="fas fa-i-cursor"></i> Manual Word Count</span>
                </label>
                <input type="number" id="vlcWordCountInput" class="vlcInput" placeholder="Word count" value="145" min="1">
            </div>

            <div class="vlcGroup">
                <label class="vlcLabel">
                    <span><i class="fas fa-gauge-high"></i> Speaking Speed</span>
                </label>
                <select id="vlcSpeed" class="vlcSelect">
                    <option value="180">Fast / High Energy (180 wpm)</option>
                    <option value="155" selected>Conversational / Dynamic (155 wpm)</option>
                    <option value="130">Slow / Storytelling (130 wpm)</option>
                </select>
            </div>

            <div class="vlcGroup">
                <label class="vlcLabel">
                    <span><i class="fas fa-pause"></i> B-Roll & Visual Pauses</span>
                    <small>Seconds added</small>
                </label>
                <input type="number" id="vlcPauses" class="vlcInput" placeholder="Pause seconds" value="4" min="0" max="60">
            </div>
        </div>

        <button id="vlcCalcBtn" class="vlcBtn">
            <i class="fas fa-calculator"></i> Calculate TikTok Video Duration & Pacing
        </button>

        <div id="vlcResultSection" class="vlcResultSection">
            <div class="vlcSummaryBanner">
                <div class="vlcSummaryItem">
                    <div class="vlcSummaryLabel">Estimated Video Runtime</div>
                    <div id="vlcDurationFormatted" class="vlcSummaryValue">1m 00s</div>
                    <div id="vlcDurationSeconds" class="vlcSummarySub">60.1 seconds total run-time</div>
                </div>

                <div class="vrcSummaryItem" style="padding: 12px; background: rgba(255,255,255,0.06); border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                    <div class="vlcSummaryLabel">Creator Rewards Qualification</div>
                    <div id="vlcMonetizationStatus" class="vlcSummaryValue" style="color: #6ee7b7;">✅ Qualified</div>
                    <div class="vlcSummarySub">Video exceeds the 60-second RPM threshold</div>
                </div>
            </div>

            <div class="vlcPacingCard">
                <div class="vlcPacingTitle"><i class="fas fa-timeline" style="color: #059669;"></i> Recommended 3-Part Video Structure & Timing</div>
                <div class="vlcPacingBar">
                    <div class="vlcPacingSegment" style="width: 15%; background: #ef4444;" title="Hook (0-15%)"></div>
                    <div class="vlcPacingSegment" style="width: 70%; background: #059669;" title="Core Meat / Value (15-85%)"></div>
                    <div class="vlcPacingSegment" style="width: 15%; background: #3b82f6;" title="Call to Action (85-100%)"></div>
                </div>

                <div class="vlcPacingLabels">
                    <div class="vlcPacingItem">
                        <div class="vlcPacingItemTitle" style="color: #ef4444;">1. The Hook (15%)</div>
                        <div id="vlcHookSec" class="vlcPacingItemSec">0s - 9s</div>
                        <div id="vlcHookWords" class="vlcPacingItemWords">~22 words</div>
                    </div>

                    <div class="vlcPacingItem">
                        <div class="vlcPacingItemTitle" style="color: #059669;">2. Core Value (70%)</div>
                        <div id="vlcCoreSec" class="vlcPacingItemSec">9s - 51s</div>
                        <div id="vlcCoreWords" class="vlcPacingItemWords">~101 words</div>
                    </div>

                    <div class="vlcPacingItem">
                        <div class="vlcPacingItemTitle" style="color: #3b82f6;">3. CTA & Loop (15%)</div>
                        <div id="vlcCtaSec" class="vlcPacingItemSec">51s - 60s</div>
                        <div id="vlcCtaWords" class="vlcPacingItemWords">~22 words</div>
                    </div>
                </div>
            </div>

            <div class="vlcStatsGrid">
                <div class="vlcStatCard">
                    <div class="vlcStatTitle">Total Word Count</div>
                    <div id="vlcStatWords" class="vlcStatVal">145 Words</div>
                    <div class="vlcStatDesc">Script length</div>
                </div>

                <div class="vlcStatCard">
                    <div class="vlcStatTitle">Speaking Pace</div>
                    <div id="vlcStatWpm" class="vlcStatVal">155 WPM</div>
                    <div class="vlcStatDesc">2.58 words/sec</div>
                </div>

                <div class="vlcStatCard">
                    <div class="vlcStatTitle">Words needed for 60s</div>
                    <div id="vlcStatNeeded" class="vlcStatVal">155 Words</div>
                    <div class="vlcStatDesc">For Rewards Program</div>
                </div>

                <div class="vlcStatCard">
                    <div class="vlcStatTitle">Optimal B-Roll Cuts</div>
                    <div id="vlcStatCuts" class="vlcStatVal">20 - 24 Cuts</div>
                    <div class="vlcStatDesc">Every 2.5 - 3.0 seconds</div>
                </div>
            </div>

            <div class="vlcGuideBox">
                <h4><i class="fas fa-lightbulb" style="color: #059669;"></i> Ideal Video Lengths by Content Format</h4>
                <ul class="vlcGuideList">
                    <li><strong>Creator Rewards / Long-Form (60s - 90s):</strong> High RPM payouts and in-depth educational tutorials. Must stay above 60.1 seconds.</li>
                    <li><strong>Trending Humor & Relatable Memes (7s - 15s):</strong> Maximizes repeat replay loops and rapid FYP share spikes.</li>
                    <li><strong>Product Reviews & Unboxings (30s - 45s):</strong> Sweet spot for maintaining high watch retention while demonstrating key features.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const scriptTextarea = document.getElementById('vlcScript');
    const wordCountInput = document.getElementById('vlcWordCountInput');
    const speedSelect = document.getElementById('vlcSpeed');
    const pausesInput = document.getElementById('vlcPauses');

    function countWords(str) {
        return str.trim().split(/\s+/).filter(w => w.length > 0).length;
    }

    scriptTextarea.addEventListener('input', function() {
        const words = countWords(this.value);
        wordCountInput.value = words;
        document.getElementById('vlcLiveWordCount').textContent = words + ' words';
        calculateTiming();
    });

    wordCountInput.addEventListener('input', function() {
        document.getElementById('vlcLiveWordCount').textContent = this.value + ' words';
        calculateTiming();
    });

    function calculateTiming() {
        const words = Math.max(0, parseFloat(wordCountInput.value) || 0);
        const wpm = parseFloat(speedSelect.value) || 155;
        const pauses = parseFloat(pausesInput.value) || 0;

        const speakingSeconds = (words / wpm) * 60;
        const totalSeconds = speakingSeconds + pauses;

        const mins = Math.floor(totalSeconds / 60);
        const secs = Math.round(totalSeconds % 60);
        const formatted = (mins > 0 ? mins + 'm ' : '') + (secs < 10 && mins > 0 ? '0' : '') + secs + 's';

        // 60s qualification check
        const isQualified = totalSeconds >= 60.0;
        const neededFor60 = Math.max(0, Math.ceil(((60 - pauses) / 60) * wpm));

        // Pacing segments
        const hookTime = (totalSeconds * 0.15).toFixed(0);
        const coreTime = (totalSeconds * 0.70).toFixed(0);
        const ctaTime = (totalSeconds * 0.15).toFixed(0);

        const hookWords = Math.round(words * 0.15);
        const coreWords = Math.round(words * 0.70);
        const ctaWords = Math.round(words * 0.15);

        const cutsLow = Math.max(1, Math.round(totalSeconds / 3.0));
        const cutsHigh = Math.max(1, Math.round(totalSeconds / 2.2));

        document.getElementById('vlcDurationFormatted').textContent = formatted;
        document.getElementById('vlcDurationSeconds').textContent = totalSeconds.toFixed(1) + ' seconds total run-time';

        const monStatus = document.getElementById('vlcMonetizationStatus');
        if (isQualified) {
            monStatus.textContent = '✅ Qualified';
            monStatus.style.color = '#6ee7b7';
            monStatus.nextElementSibling.textContent = 'Video exceeds the 60-second RPM threshold';
        } else {
            monStatus.textContent = '❌ Under 60s';
            monStatus.style.color = '#fca5a5';
            monStatus.nextElementSibling.textContent = 'Add ' + Math.ceil(60 - totalSeconds) + 's (' + Math.max(1, neededFor60 - words) + ' words) for Rewards eligibility';
        }

        document.getElementById('vlcHookSec').textContent = '0s - ' + hookTime + 's';
        document.getElementById('vlcHookWords').textContent = '~' + hookWords + ' words';

        document.getElementById('vlcCoreSec').textContent = hookTime + 's - ' + (parseFloat(hookTime) + parseFloat(coreTime)) + 's';
        document.getElementById('vlcCoreWords').textContent = '~' + coreWords + ' words';

        document.getElementById('vlcCtaSec').textContent = (parseFloat(hookTime) + parseFloat(coreTime)) + 's - ' + Math.round(totalSeconds) + 's';
        document.getElementById('vlcCtaWords').textContent = '~' + ctaWords + ' words';

        document.getElementById('vlcStatWords').textContent = words + ' Words';
        document.getElementById('vlcStatWpm').textContent = wpm + ' WPM';
        document.getElementById('vlcStatNeeded').textContent = neededFor60 + ' Words';
        document.getElementById('vlcStatCuts').textContent = cutsLow + ' - ' + cutsHigh + ' Cuts';
    }

    speedSelect.addEventListener('change', calculateTiming);
    pausesInput.addEventListener('input', calculateTiming);
    document.getElementById('vlcCalcBtn').addEventListener('click', calculateTiming);

    calculateTiming();
});
</script>
@endpush
@endsection
