@extends('layouts.app', ['title' => 'Twitter (X) Content Calendar Generator - 7 & 30 Day Editorial Plan', 'platforms' => $platforms])

@section('content')
<style>
    .tccgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tccgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tccgBadge {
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
    .tccgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tccgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tccgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tccgGridInputs {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tccgGridInputs { grid-template-columns: 1fr; }
    }
    .tccgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tccgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tccgInput, .tccgSelect {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        background: #fff;
        color: #0f172a;
        outline: none;
        transition: all 0.2s;
    }
    .tccgInput:focus, .tccgSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    .tccgBtnGenerate {
        background: #0284c7;
        color: #fff;
        border: none;
        padding: 14px 20px;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        transition: all 0.15s;
        margin-bottom: 24px;
    }
    .tccgBtnGenerate:hover { background: #0369a1; }

    /* Calendar Day Cards */
    .tccgDaysList {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 24px;
    }
    .tccgDayCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        transition: all 0.15s;
    }
    .tccgDayCard:hover {
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.06);
    }
    .tccgDayHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .tccgDayName {
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }
    .tccgDayPillar {
        font-size: 11px;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 99px;
        text-transform: uppercase;
        background: rgba(2, 132, 199, 0.1);
        color: #0284c7;
    }
    .tccgDayFormat {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        margin-bottom: 6px;
    }
    .tccgDayTopic {
        font-size: 14.5px;
        color: #1e293b;
        font-weight: 600;
        line-height: 1.5;
        margin-bottom: 12px;
    }
    .tccgCopyBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tccgCopyBtn:hover {
        background: #0284c7;
        border-color: #0284c7;
        color: #fff;
    }

    .tccgActions {
        display: flex;
        gap: 12px;
    }
    .tccgBtnExport {
        flex: 1;
        background: #0f172a;
        color: #fff;
        border: none;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s;
    }
    .tccgBtnExport:hover { background: #1e293b; }

    .tccgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tccgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tccgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tccgWrap">
    <div class="tccgHeader">
        <div class="tccgBadge"><i class="fab fa-x-twitter"></i> Strategic Editorial Planner</div>
        <h1 class="tccgTitle">Twitter Content Calendar Generator</h1>
        <p class="tccgSub">Generate a structured 7-day content schedule for Twitter/X with balanced content pillars (Authority, Case Studies, Contrarian Takes, and Viral Threads).</p>
    </div>

    <div class="tccgCard">
        <div class="tccgGridInputs">
            <div class="tccgGroup">
                <label class="tccgLabel">Core Topic or Niche</label>
                <input type="text" id="tccgTopic" class="tccgInput" value="AI tools and SaaS growth strategies" placeholder="e.g., SEO for founders, personal finance, coding...">
            </div>

            <div class="tccgGroup">
                <label class="tccgLabel">Posting Cadence</label>
                <select id="tccgCadence" class="tccgSelect">
                    <option value="7" selected>7-Day Plan (1 Post/Day)</option>
                    <option value="14">14-Day Plan</option>
                </select>
            </div>

            <div class="tccgGroup">
                <label class="tccgLabel">Brand Tone</label>
                <select id="tccgTone" class="tccgSelect">
                    <option value="authoritative" selected>Authoritative & Tactical</option>
                    <option value="contrarian">Bold & Contrarian</option>
                    <option value="storyteller">Storyteller & Founder</option>
                </select>
            </div>
        </div>

        <button type="button" class="tccgBtnGenerate" id="tccgGenerateBtn">
            <i class="fas fa-calendar-check"></i> Generate Content Calendar
        </button>

        <div class="tccgDaysList" id="tccgDaysList">
            <!-- Populated via JS -->
        </div>

        <div class="tccgActions">
            <button type="button" class="tccgBtnExport" id="tccgCopyAllBtn">
                <i class="far fa-copy"></i> Copy Full Schedule
            </button>
        </div>

        <div class="tccgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The Balanced 7-Day Twitter Content Formula</h4>
            <ul class="tccgGuideList">
                <li><strong>Monday (Goal/Mindset):</strong> High-energy authority hook to establish intent for the week.</li>
                <li><strong>Tuesday (Case Study / Proof):</strong> Concrete breakdown of a real result, revenue milestone, or technical teardown.</li>
                <li><strong>Wednesday (Contrarian Hot Take):</strong> Spark debate by calling out common bad practices in your industry.</li>
                <li><strong>Thursday (High-Effort Thread):</strong> Educational masterclass or multi-step tutorial.</li>
                <li><strong>Friday (Curation List):</strong> Bookmarks lead-magnet listicle.</li>
                <li><strong>Weekend (Personal Journey / Weekly Review):</strong> Reflective build-in-public updates and community Q&As.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('tccgTopic');
    const cadenceSelect = document.getElementById('tccgCadence');
    const toneSelect = document.getElementById('tccgTone');
    const generateBtn = document.getElementById('tccgGenerateBtn');
    const daysList = document.getElementById('tccgDaysList');
    const copyAllBtn = document.getElementById('tccgCopyAllBtn');

    const scheduleTemplates = [
        {
            day: "Monday",
            pillar: "Authority & Mindset",
            format: "Single Tweet (Punchy)",
            prompt: (t) => `Why 95% of people fail at ${t} within 90 days (and the 1 habit that guarantees you stay in the top 5%).`
        },
        {
            day: "Tuesday",
            pillar: "Case Study / Proof",
            format: "Single Tweet with Breakdown",
            prompt: (t) => `How a simple tweak in ${t} generated a 3x increase in conversion rate. Step-by-step numbers inside.`
        },
        {
            day: "Wednesday",
            pillar: "Contrarian Hot Take",
            format: "Discussion Trigger",
            prompt: (t) => `Hot take: The standard advice about ${t} is completely outdated in 2026. Here is what actually works now.`
        },
        {
            day: "Thursday",
            pillar: "Mastery Tutorial",
            format: "Long-Form Thread (5-7 Tweets)",
            prompt: (t) => `The complete 0-to-1 playbook for ${t}. Bookmark this step-by-step masterclass before your next sprint.`
        },
        {
            day: "Friday",
            pillar: "Resource Curation",
            format: "Listicle with Auto-DM",
            prompt: (t) => `5 free tools and frameworks for ${t} that feel illegal to know. Drop a 'Link' and I'll DM the list.`
        },
        {
            day: "Saturday",
            pillar: "Build In Public",
            format: "Authentic Story / Metrics",
            prompt: (t) => `What spending 2 years executing on ${t} taught me about patience, product market fit, and audience trust.`
        },
        {
            day: "Sunday",
            pillar: "Weekly Review & Poll",
            format: "Interactive Question",
            prompt: (t) => `Weekly Recap: What was your biggest breakthrough or bottleneck with ${t} this week? Let's troubleshoot below.`
        }
    ];

    function generateCalendar() {
        const topic = topicInput.value.trim() || 'growth strategies';
        const cadence = parseInt(cadenceSelect.value) || 7;

        let items = [];
        for (let i = 0; i < cadence; i++) {
            const template = scheduleTemplates[i % scheduleTemplates.length];
            const dayLabel = cadence > 7 ? `Day ${i + 1} (${template.day})` : template.day;
            items.push({
                day: dayLabel,
                pillar: template.pillar,
                format: template.format,
                topicText: template.prompt(topic)
            });
        }

        daysList.innerHTML = items.map((item, idx) => `
            <div class="tccgDayCard">
                <div class="tccgDayHeader">
                    <span class="tccgDayName">${item.day}</span>
                    <span class="tccgDayPillar">${item.pillar}</span>
                </div>
                <div class="tccgDayFormat"><i class="fas fa-file-lines" style="color:#0284c7;"></i> Format: ${item.format}</div>
                <div class="tccgDayTopic" id="tccgTopic_${idx}">${item.topicText}</div>
                <button type="button" class="tccgCopyBtn" onclick="copyCalendarItem(this, 'tccgTopic_${idx}')">
                    <i class="far fa-copy"></i> Copy Prompt
                </button>
            </div>
        `).join('');
    }

    window.copyCalendarItem = function(btn, targetId) {
        const text = document.getElementById(targetId).textContent;
        navigator.clipboard.writeText(text).then(() => {
            const orig = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            btn.style.background = '#16a34a';
            btn.style.borderColor = '#16a34a';
            btn.style.color = '#fff';
            setTimeout(() => {
                btn.innerHTML = orig;
                btn.style.background = '#fff';
                btn.style.borderColor = '#cbd5e1';
                btn.style.color = '#475569';
            }, 2000);
        });
    };

    copyAllBtn.addEventListener('click', function() {
        const cards = document.querySelectorAll('.tccgDayCard');
        let fullText = '=== TWITTER CONTENT CALENDAR ===\n\n';
        cards.forEach(c => {
            const day = c.querySelector('.tccgDayName').textContent;
            const pillar = c.querySelector('.tccgDayPillar').textContent;
            const format = c.querySelector('.tccgDayFormat').textContent;
            const topic = c.querySelector('.tccgDayTopic').textContent;
            fullText += `[${day} - ${pillar}]\n${format}\nTopic: ${topic}\n\n`;
        });

        navigator.clipboard.writeText(fullText).then(() => {
            const orig = copyAllBtn.innerHTML;
            copyAllBtn.innerHTML = '<i class="fas fa-check"></i> Copied Full Schedule!';
            copyAllBtn.style.background = '#16a34a';
            setTimeout(() => {
                copyAllBtn.innerHTML = orig;
                copyAllBtn.style.background = '#0f172a';
            }, 2000);
        });
    });

    generateBtn.addEventListener('click', generateCalendar);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateCalendar();
    });

    generateCalendar();
});
</script>
@endpush
@endsection
