@extends('layouts.app', ['title' => 'Twitter (X) Word Counter - Word Count, Read Time & Length Analytics', 'platforms' => $platforms])

@section('content')
<style>
    .twcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .twcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .twcBadge {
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
    .twcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .twcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .twcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .twcEditorWrap {
        margin-bottom: 20px;
    }
    .twcTextarea {
        width: 100%;
        min-height: 150px;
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
    .twcTextarea:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Stats Grid */
    .twcStatsGrid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .twcStatsGrid { grid-template-columns: 1fr 1fr; }
    }
    .twcStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .twcStatVal {
        font-size: 26px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .twcStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }

    /* Frequency Table */
    .twcFreqTableWrap {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
    }
    .twcTableTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 10px;
        text-transform: uppercase;
    }
    .twcTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }
    .twcTable th {
        text-align: left;
        padding: 8px 10px;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 700;
    }
    .twcTable td {
        padding: 8px 10px;
        color: #0f172a;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 600;
    }

    .twcActions {
        display: flex;
        gap: 12px;
    }
    .twcBtnCopy {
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
    .twcBtnCopy:hover { background: #0369a1; }
    .twcBtnClear {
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
    .twcBtnClear:hover { background: #e2e8f0; color: #0f172a; }

    .twcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .twcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .twcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="twcWrap">
    <div class="twcHeader">
        <div class="twcBadge"><i class="fab fa-x-twitter"></i> Word & Readability Analytics Engine</div>
        <h1 class="twcTitle">Twitter Word Counter</h1>
        <p class="twcSub">Analyze word count, reading duration, average word length, sentence density, and top keyword occurrences across single tweets and long-form threads.</p>
    </div>

    <div class="twcCard">
        <div class="twcEditorWrap">
            <textarea id="twcInput" class="twcTextarea" placeholder="Enter or paste text to analyze word statistics...">The best founders do not spend their days overthinking every minor detail. They launch fast, listen to real paying users, and improve their core product every single week.</textarea>
        </div>

        <div class="twcStatsGrid">
            <div class="twcStatCard">
                <div class="twcStatVal" id="twcStatWords">0</div>
                <div class="twcStatLbl">Total Words</div>
            </div>
            <div class="twcStatCard">
                <div class="twcStatVal" id="twcStatReadTime">0s</div>
                <div class="twcStatLbl">Estimated Read Time</div>
            </div>
            <div class="twcStatCard">
                <div class="twcStatVal" id="twcStatAvgLength">0.0</div>
                <div class="twcStatLbl">Avg Word Length</div>
            </div>
            <div class="twcStatCard">
                <div class="twcStatVal" id="twcStatSentences">0</div>
                <div class="twcStatLbl">Sentences</div>
            </div>
        </div>

        <div class="twcFreqTableWrap">
            <div class="twcTableTitle"><i class="fas fa-chart-pie" style="color: #0284c7;"></i> Top Keyword Density (Frequency)</div>
            <table class="twcTable">
                <thead>
                    <tr>
                        <th>Word / Term</th>
                        <th>Occurrences</th>
                        <th>Density %</th>
                    </tr>
                </thead>
                <tbody id="twcTableBody">
                    <!-- Populated via JS -->
                </tbody>
            </table>
        </div>

        <div class="twcActions">
            <button type="button" class="twcBtnCopy" id="twcCopyBtn">
                <i class="far fa-copy"></i> Copy Analyzed Text
            </button>
            <button type="button" class="twcBtnClear" id="twcClearBtn">
                <i class="fas fa-trash-can"></i> Clear
            </button>
        </div>

        <div class="twcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> Optimal Word Count Strategy on Twitter/X</h4>
            <ul class="twcGuideList">
                <li><strong>Optimal Single Tweet Length:</strong> High-performing short tweets typically range from <strong>25 to 45 words</strong> (140–220 characters) for maximum quote-tweet accessibility and quick mobile scanning.</li>
                <li><strong>Thread Word Distribution:</strong> Keep individual tweets inside a thread below 40 words to prevent reader drop-off before reaching the final call to action.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const input = document.getElementById('twcInput');
    const statWords = document.getElementById('twcStatWords');
    const statReadTime = document.getElementById('twcStatReadTime');
    const statAvgLength = document.getElementById('twcStatAvgLength');
    const statSentences = document.getElementById('twcStatSentences');
    const tableBody = document.getElementById('twcTableBody');
    const copyBtn = document.getElementById('twcCopyBtn');
    const clearBtn = document.getElementById('twcClearBtn');

    const stopWords = new Set(['the','be','to','of','and','a','in','that','have','i','it','for','not','on','with','he','as','you','do','at','this','but','his','by','from','they','we','say','her','she','or','an','will','my','one','all','would','there','their','what']);

    function analyzeWords() {
        const text = input.value.trim();
        if (!text) {
            statWords.textContent = '0';
            statReadTime.textContent = '0s';
            statAvgLength.textContent = '0.0';
            statSentences.textContent = '0';
            tableBody.innerHTML = '<tr><td colspan="3" style="text-align:center;color:#94a3b8;">Type text above to see keyword frequencies</td></tr>';
            return;
        }

        const rawWords = text.match(/\b[\w'-]+\b/g) || [];
        const totalWords = rawWords.length;

        // Reading time: avg 225 wpm -> 3.75 words per sec
        const readSeconds = Math.max(1, Math.round(totalWords / 3.75));
        const readTimeStr = readSeconds < 60 ? `${readSeconds}s` : `${Math.round(readSeconds / 60)}m ${readSeconds % 60}s`;

        // Avg word length
        const totalCharsInWords = rawWords.reduce((sum, w) => sum + w.length, 0);
        const avgLength = totalWords > 0 ? (totalCharsInWords / totalWords).toFixed(1) : '0.0';

        // Sentences
        const sentences = (text.match(/[^.!?]+[.!?]+(\s|$)/g) || []).length || 1;

        statWords.textContent = totalWords;
        statReadTime.textContent = readTimeStr;
        statAvgLength.textContent = avgLength;
        statSentences.textContent = sentences;

        // Frequency map
        const freqMap = {};
        rawWords.forEach(w => {
            const clean = w.toLowerCase();
            if (clean.length > 2 && !stopWords.has(clean)) {
                freqMap[clean] = (freqMap[clean] || 0) + 1;
            }
        });

        const sorted = Object.entries(freqMap).sort((a, b) => b[1] - a[1]).slice(0, 5);

        if (sorted.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="3" style="text-align:center;color:#94a3b8;">No significant repeated keywords found.</td></tr>';
        } else {
            tableBody.innerHTML = sorted.map(([term, count]) => {
                const density = ((count / Math.max(1, totalWords)) * 100).toFixed(1);
                return `
                    <tr>
                        <td style="font-weight:700;color:#0284c7;">${term}</td>
                        <td>${count}x</td>
                        <td>${density}%</td>
                    </tr>
                `;
            }).join('');
        }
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
        analyzeWords();
    });

    input.addEventListener('input', analyzeWords);
    analyzeWords();
});
</script>
@endpush
@endsection
