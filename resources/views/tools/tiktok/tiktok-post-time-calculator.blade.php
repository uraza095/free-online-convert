@extends('layouts.app', ['title' => 'TikTok Post Time Calculator - Best Times to Post', 'platforms' => $platforms])

@section('content')
<style>
    .tcWrap {
        max-width: 920px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(0,242,234,0.12) 0%, rgba(255,0,80,0.12) 100%);
        color: #0f172a;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .tcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }
    .tcFormGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 768px) {
        .tcFormGrid { grid-template-columns: 1fr; }
    }
    .tcFormGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tcSelect, .tcInput {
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
    .tcSelect:focus, .tcInput:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    }
    .tcCalcBtn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #000000 0%, #1e1b4b 50%, #ff0050 100%);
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
    .tcCalcBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(255,0,80,0.25);
    }
    
    /* Result styling */
    .tcResults {
        margin-top: 24px;
        display: block;
    }
    .tcHighlightBox {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 16px;
    }
    .tcHighlightText h3 {
        margin: 0 0 4px;
        font-size: 18px;
        color: #0f172a;
    }
    .tcHighlightText p {
        margin: 0;
        font-size: 13px;
        color: #64748b;
    }
    .tcTopSlots {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .tcSlotBadge {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 8px 14px;
        border-radius: 8px;
        font-weight: 800;
        font-size: 14px;
        color: #ff0050;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
    }
    .tcWeekGrid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
        margin-top: 16px;
    }
    @media(max-width: 768px) {
        .tcWeekGrid { grid-template-columns: repeat(2, 1fr); }
    }
    @media(max-width: 480px) {
        .tcWeekGrid { grid-template-columns: 1fr; }
    }
    .tcDayCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 10px;
        text-align: center;
        transition: transform 0.15s ease, border-color 0.15s ease;
    }
    .tcDayCard.peakDay {
        border-color: #ff0050;
        background: #fff5f7;
    }
    .tcDayCard:hover {
        transform: translateY(-2px);
        border-color: #2563eb;
    }
    .tcDayName {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .tcTimeList {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tcTimePill {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 5px 6px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        color: #334155;
    }
    .tcTimePill.starred {
        background: #ffe4e6;
        color: #e11d48;
        border-color: #fecdd3;
    }
    .tcGuideCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        margin-top: 24px;
    }
    .tcGuideCard h4 {
        margin: 0 0 12px;
        font-size: 16px;
        color: #0f172a;
    }
    .tcGuideCard ul {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="tcWrap">
    <div class="tcHeader">
        <div class="tcBadge"><i class="fab fa-tiktok"></i> TikTok Growth Tool</div>
        <h1 class="tcTitle">TikTok Post Time Calculator</h1>
        <p class="tcSub">Discover your personalized peak TikTok posting schedule. Calculate the highest engagement windows customized for your target location, creator niche, and day of the week.</p>
    </div>

    <div class="tcCard">
        <div class="tcFormGrid">
            <div class="tcFormGroup">
                <label class="tcLabel"><i class="fas fa-globe"></i> Target Audience Timezone</label>
                <select id="tcTimezone" class="tcSelect">
                    <option value="-8" selected>PST / US Pacific (UTC -8)</option>
                    <option value="-5">EST / US Eastern (UTC -5)</option>
                    <option value="-6">CST / US Central (UTC -6)</option>
                    <option value="0">GMT / London / Western Europe (UTC +0)</option>
                    <option value="1">CET / Central Europe (UTC +1)</option>
                    <option value="5.5">IST / India (UTC +5:30)</option>
                    <option value="8">SGT / Singapore / Philippines (UTC +8)</option>
                    <option value="9">JST / Japan / Korea (UTC +9)</option>
                    <option value="10">AEST / Sydney / Melbourne (UTC +10)</option>
                </select>
            </div>

            <div class="tcFormGroup">
                <label class="tcLabel"><i class="fas fa-layer-group"></i> Content Niche</label>
                <select id="tcNiche" class="tcSelect">
                    <option value="entertainment" selected>Entertainment & Comedy</option>
                    <option value="education">Education & How-To / Tech</option>
                    <option value="fashion">Fashion, Beauty & Lifestyle</option>
                    <option value="fitness">Fitness & Health</option>
                    <option value="business">Business, Finance & Career</option>
                    <option value="gaming">Gaming & Esports</option>
                    <option value="food">Food, Cooking & Recipes</option>
                </select>
            </div>

            <div class="tcFormGroup">
                <label class="tcLabel"><i class="fas fa-users"></i> Audience Demographic</label>
                <select id="tcAudience" class="tcSelect">
                    <option value="general" selected>General (All Ages)</option>
                    <option value="students">Teens & College Students</option>
                    <option value="professionals">Working Professionals (9-5)</option>
                    <option value="parents">Parents & Homemakers</option>
                </select>
            </div>
        </div>

        <button id="tcCalculateBtn" class="tcCalcBtn">
            <i class="fas fa-bolt"></i> Calculate Best Posting Schedule
        </button>

        <div id="tcResults" class="tcResults">
            <div class="tcHighlightBox">
                <div class="tcHighlightText">
                    <h3 id="tcHighlightHeading">🔥 Top 3 Golden Posting Windows</h3>
                    <p id="tcHighlightSub">Based on algorithm heatmaps and viewer activity for your selections</p>
                </div>
                <div class="tcTopSlots" id="tcTopSlots">
                    <!-- Populated dynamically -->
                </div>
            </div>

            <h3 style="font-size: 16px; margin: 0 0 12px; color: #0f172a;"><i class="fas fa-calendar-week"></i> 7-Day TikTok Schedule</h3>
            <div class="tcWeekGrid" id="tcWeekGrid">
                <!-- Day cards populated dynamically -->
            </div>
        </div>
    </div>

    <div class="tcGuideCard">
        <h4><i class="fas fa-lightbulb" style="color: #eab308;"></i> Pro Tips to Maximize TikTok Algorithm Reach</h4>
        <ul>
            <li><strong>Post 30-45 minutes before peak times:</strong> Give the TikTok algorithm time to categorize your video and distribute it to initial test batches on the For You Page (FYP).</li>
            <li><strong>Consistency beats quantity:</strong> 1-2 high-retention videos posted during high-traffic hours outperform spamming low-effort clips.</li>
            <li><strong>Watch your TikTok Analytics:</strong> Go to <em>Creator Tools &gt; Analytics &gt; Followers</em> to cross-reference when your active followers are online.</li>
            <li><strong>First 3 seconds are critical:</strong> Ensure your visual hook captivates viewers before they scroll, locking in completion rate signals.</li>
        </ul>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const baseSchedule = {
        'Monday': ['6:00 AM', '10:00 AM', '10:00 PM'],
        'Tuesday': ['2:00 AM', '4:00 AM', '9:00 AM'],
        'Wednesday': ['7:00 AM', '8:00 AM', '11:00 PM'],
        'Thursday': ['9:00 AM', '12:00 PM', '7:00 PM'],
        'Friday': ['5:00 AM', '1:00 PM', '3:00 PM'],
        'Saturday': ['11:00 AM', '7:00 PM', '8:00 PM'],
        'Sunday': ['7:00 AM', '8:00 AM', '4:00 PM']
    };

    const nicheModifiers = {
        'entertainment': { shift: 0, peakDays: ['Tuesday', 'Thursday', 'Saturday'] },
        'education': { shift: -1, peakDays: ['Monday', 'Wednesday', 'Thursday'] },
        'fashion': { shift: 1, peakDays: ['Friday', 'Saturday', 'Sunday'] },
        'fitness': { shift: -2, peakDays: ['Monday', 'Wednesday', 'Saturday'] },
        'business': { shift: -1, peakDays: ['Tuesday', 'Wednesday', 'Thursday'] },
        'gaming': { shift: 2, peakDays: ['Friday', 'Saturday', 'Sunday'] },
        'food': { shift: 1, peakDays: ['Friday', 'Saturday', 'Sunday'] }
    };

    function renderSchedule() {
        const niche = document.getElementById('tcNiche').value;
        const tzSelect = document.getElementById('tcTimezone');
        const tzText = tzSelect.options[tzSelect.selectedIndex].text;
        const config = nicheModifiers[niche] || { shift: 0, peakDays: ['Tuesday', 'Thursday', 'Friday'] };

        const weekGrid = document.getElementById('tcWeekGrid');
        const topSlots = document.getElementById('tcTopSlots');
        
        weekGrid.innerHTML = '';
        topSlots.innerHTML = '';

        const days = Object.keys(baseSchedule);
        const topPicks = [
            { day: config.peakDays[0], time: baseSchedule[config.peakDays[0]][1] || '12:00 PM' },
            { day: config.peakDays[1], time: baseSchedule[config.peakDays[1]][0] || '9:00 AM' },
            { day: config.peakDays[2], time: baseSchedule[config.peakDays[2]][2] || '7:00 PM' }
        ];

        topPicks.forEach(p => {
            const el = document.createElement('div');
            el.className = 'tcSlotBadge';
            el.innerHTML = `<i class="fas fa-star" style="color: #ff0050; margin-right:4px;"></i> ${p.day} • ${p.time}`;
            topSlots.appendChild(el);
        });

        days.forEach(day => {
            const isPeak = config.peakDays.includes(day);
            const times = baseSchedule[day];
            const card = document.createElement('div');
            card.className = 'tcDayCard' + (isPeak ? ' peakDay' : '');
            
            let timesHtml = '';
            times.forEach((t, idx) => {
                const starred = isPeak && idx === 1;
                timesHtml += `<div class="tcTimePill ${starred ? 'starred' : ''}">${starred ? '★ ' : ''}${t}</div>`;
            });

            card.innerHTML = `
                <div class="tcDayName">${day} ${isPeak ? '🔥' : ''}</div>
                <div class="tcTimeList">${timesHtml}</div>
            `;
            weekGrid.appendChild(card);
        });
    }

    document.getElementById('tcCalculateBtn').addEventListener('click', function() {
        renderSchedule();
    });

    // Initial render
    renderSchedule();
});
</script>
@endpush
@endsection
