@extends('layouts.app', ['title' => 'YouTube Bio Generator - Channel About Section & Description', 'platforms' => $platforms])

@section('content')
<style>
    .ybgWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .ybgHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ybgBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(255,0,0,0.12) 0%, rgba(200,0,0,0.08) 100%);
        color: #ff0000;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ybgTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ybgSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ybgCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .ybgControls {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        margin-bottom: 24px;
    }
    @media(max-width: 860px) {
        .ybgControls { grid-template-columns: 1fr 1fr; }
    }
    @media(max-width: 540px) {
        .ybgControls { grid-template-columns: 1fr; }
    }
    .ybgGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ybgLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .ybgInput, .ybgSelect {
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
    .ybgInput:focus, .ybgSelect:focus {
        border-color: #ff0000;
        box-shadow: 0 0 0 3px rgba(255,0,0,0.12);
    }
    .ybgGenerateBtn {
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #ffffff;
        font-weight: 800;
        font-size: 14px;
        padding: 13px 24px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        transition: all 0.15s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        justify-content: center;
        white-space: nowrap;
    }
    .ybgGenerateBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    /* YouTube About Tab Simulator */
    .ybgMockupBox {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
    }
    .ybgMockHeader {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 10px;
    }
    .ybgMockTitle {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .ybgCharTracker {
        font-size: 12.5px;
        font-weight: 700;
        color: #64748b;
    }

    .ybgTextArea {
        width: 100%;
        height: 240px;
        padding: 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-family: inherit;
        font-size: 13.5px;
        color: #1e293b;
        line-height: 1.6;
        background: #ffffff;
        resize: vertical;
        outline: none;
    }
    .ybgTextArea:focus {
        border-color: #ff0000;
    }

    .ybgToolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 14px;
    }
    .ybgCopyBtn {
        background: linear-gradient(135deg, #ff0000 0%, #cc0000 100%);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 22px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .ybgCopyBtn:hover {
        opacity: 0.95;
        transform: translateY(-1px);
    }

    .ybgGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .ybgGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .ybgGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="ybgWrap">
    <div class="ybgHeader">
        <div class="ybgBadge"><i class="fab fa-youtube"></i> Channel "About" Bio Architecture Engine</div>
        <h1 class="ybgTitle">YouTube Bio Generator</h1>
        <p class="ybgSub">Generate structured, high-converting YouTube channel descriptions with mission statements, upload schedules, social links, and business inquiry formatting.</p>
    </div>

    <div class="ybgCard">
        <div class="ybgControls">
            <div class="ybgGroup">
                <label class="ybgLabel">Channel Niche / Main Topic</label>
                <input type="text" id="ybgTopic" class="ybgInput" placeholder="e.g. AI tools, Web Development, Crypto, Fitness..." value="Modern Web Development & AI Coding">
            </div>

            <div class="ybgGroup">
                <label class="ybgLabel">Upload Schedule</label>
                <select id="ybgSchedule" class="ybgSelect">
                    <option value="weekly" selected>Every Tuesday & Thursday</option>
                    <option value="once">Weekly on Sundays</option>
                    <option value="daily">Daily Shorts & Weekly Long-Form</option>
                    <option value="custom">New Videos Every Week</option>
                </select>
            </div>

            <div class="ybgGroup">
                <label class="ybgLabel">Channel Tone</label>
                <select id="ybgTone" class="ybgSelect">
                    <option value="pro" selected>Professional & Educational</option>
                    <option value="friendly">Casual & Fun Creator</option>
                    <option value="authority">Media Company / Studio</option>
                </select>
            </div>

            <button type="button" id="ybgGenerateBtn" class="ybgGenerateBtn">
                <i class="fas fa-wand-magic-sparkles"></i> Generate Bio
            </button>
        </div>

        <!-- YouTube About Page Simulator -->
        <div class="ybgMockupBox">
            <div class="ybgMockHeader">
                <span class="ybgMockTitle"><i class="fas fa-id-card" style="color: #ff0000;"></i> YouTube Studio &rarr; Channel Customization &rarr; Basic Info</span>
                <span class="ybgCharTracker"><span id="ybgCharCount">0</span> / 1,000 characters</span>
            </div>

            <textarea id="ybgText" class="ybgTextArea"></textarea>

            <div class="ybgToolbar">
                <span style="font-size: 12px; color: #64748b;"><i class="fas fa-check-circle" style="color: #16a34a;"></i> Formatted for high conversion and YouTube Search SEO</span>
                <button type="button" id="ybgCopyBtn" class="ybgCopyBtn">
                    <i class="fas fa-copy"></i> Copy Channel Bio
                </button>
            </div>
        </div>

        <div class="ybgGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #ff0000;"></i> The 4 Essential Sections of a High-Converting YouTube Bio</h4>
            <ul class="ybgGuideList">
                <li><strong>1. The Mission Statement (First 150 Chars):</strong> State what you do and who your videos help within the first 2 sentences. This snippet appears when your channel is searched in YouTube's search bar.</li>
                <li><strong>2. Clear Upload Schedule:</strong> Tell viewers exactly when to expect new content to set recurring viewing expectations.</li>
                <li><strong>3. Business & Partnership Contact:</strong> State an explicit email for sponsorship opportunities and brand deals.</li>
            </ul>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const topicInput = document.getElementById('ybgTopic');
    const scheduleSelect = document.getElementById('ybgSchedule');
    const toneSelect = document.getElementById('ybgTone');
    const generateBtn = document.getElementById('ybgGenerateBtn');

    const textArea = document.getElementById('ybgText');
    const charCount = document.getElementById('ybgCharCount');
    const copyBtn = document.getElementById('ybgCopyBtn');

    function generateBio() {
        const topic = topicInput.value.trim() || 'Tech Tutorials';
        const schedule = scheduleSelect.options[scheduleSelect.selectedIndex].text;
        const tone = toneSelect.value;

        let mission = `Welcome to the channel! We break down everything you need to know about ${topic} with practical, no-fluff tutorials and real-world breakdowns.`;
        if (tone === 'friendly') {
            mission = `Hey friends! Welcome to my corner of YouTube where we explore ${topic}, share honest experiments, and help you level up your skills every single week!`;
        } else if (tone === 'authority') {
            mission = `The premier YouTube resource for ${topic}. Dedicated to delivering high-production educational guides, deep dives, and expert industry analysis.`;
        }

        const bio = `${mission}

🎯 WHAT WE COVER:
• Step-by-step guides on ${topic}
• Best tools, workflows & automation strategies
• Actionable breakdowns for beginners & experts alike

📅 UPLOAD SCHEDULE:
New videos drop ${schedule}! Hit Subscribe and turn on the notification bell so you never miss an upload.

💼 BUSINESS INQUIRIES & SPONSORSHIPS:
For brand collaborations and business opportunities: partnerships@yourchannel.com

🔗 STAY CONNECTED:
Website & Free Resources: https://yourwebsite.com
Twitter / X: @yourhandle
Community Discord: https://discord.gg/yourchannel`;

        textArea.value = bio.trim();
        updateCount();
    }

    function updateCount() {
        charCount.textContent = textArea.value.length;
    }

    textArea.addEventListener('input', updateCount);

    copyBtn.addEventListener('click', function() {
        const text = textArea.value;
        if (!text) return;
        navigator.clipboard.writeText(text).then(() => {
            const orig = copyBtn.innerHTML;
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => copyBtn.innerHTML = orig, 2000);
        });
    });

    generateBtn.addEventListener('click', generateBio);
    scheduleSelect.addEventListener('change', generateBio);
    toneSelect.addEventListener('change', generateBio);
    topicInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') generateBio();
    });

    generateBio();
});
</script>
@endpush
@endsection
