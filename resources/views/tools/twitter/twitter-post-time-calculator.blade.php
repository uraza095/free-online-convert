@extends('layouts.app', ['title' => 'Twitter (X) Best Time to Post Calculator - Heatmap & Niche Schedule', 'platforms' => $platforms])

@section('content')
<style>
    .tptcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .tptcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .tptcBadge {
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
    .tptcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .tptcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .tptcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .tptcGridInputs {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .tptcGridInputs { grid-template-columns: 1fr; }
    }
    .tptcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .tptcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .tptcSelect {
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
    .tptcSelect:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }

    /* Primary Recommendations */
    .tptcHero {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 16px;
        padding: 24px;
        color: #fff;
        text-align: center;
        margin-bottom: 22px;
    }
    .tptcHeroVal {
        font-size: 32px;
        font-weight: 800;
        color: #38bdf8;
        line-height: 1.2;
        margin-bottom: 6px;
    }
    .tptcHeroLbl {
        font-size: 14px;
        color: #94a3b8;
        font-weight: 600;
    }

    /* Slots Grid */
    .tptcSlotsGrid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 24px;
    }
    @media(max-width: 768px) {
        .tptcSlotsGrid { grid-template-columns: 1fr; }
    }
    .tptcSlotCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .tptcSlotTime {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .tptcSlotType {
        font-size: 12px;
        font-weight: 700;
        color: #0284c7;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .tptcSlotDesc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
    }

    .tptcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .tptcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .tptcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="tptcWrap">
    <div class="tptcHeader">
        <div class="tptcBadge"><i class="fab fa-x-twitter"></i> Algorithmic Peak Velocity Scheduler</div>
        <h1 class="tptcTitle">Twitter Post Time Calculator</h1>
        <p class="tptcSub">Find the optimal time to post tweets and threads based on your target audience timezone, niche vertical, and day of the week.</p>
    </div>

    <div class="tptcCard">
        <div class="tptcGridInputs">
            <div class="tptcGroup">
                <label class="tptcLabel">Target Audience Timezone</label>
                <select id="tptcTimezone" class="tptcSelect">
                    <option value="EST" selected>US Eastern (EST/EDT)</option>
                    <option value="PST">US Pacific (PST/PDT)</option>
                    <option value="GMT">Europe / London (GMT/BST)</option>
                    <option value="CET">Central Europe (CET)</option>
                    <option value="IST">India (IST)</option>
                    <option value="SGT">Asia / Singapore (SGT)</option>
                </select>
            </div>

            <div class="tptcGroup">
                <label class="tptcLabel">Niche / Industry</label>
                <select id="tptcNiche" class="tptcSelect">
                    <option value="tech" selected>Tech / SaaS / Developers</option>
                    <option value="crypto">Crypto / Web3 / Trading</option>
                    <option value="creator">Creator Economy / Solopreneurs</option>
                    <option value="ecom">E-Commerce / D2C</option>
                    <option value="b2b">B2B & Professional Services</option>
                </select>
            </div>

            <div class="tptcGroup">
                <label class="tptcLabel">Planned Day of Post</label>
                <select id="tptcDay" class="tptcSelect">
                    <option value="tue_thu" selected>Tuesday – Thursday (Peak)</option>
                    <option value="mon_fri">Monday / Friday (Moderate)</option>
                    <option value="weekend">Saturday / Sunday (Casual/Reflective)</option>
                </select>
            </div>
        </div>

        <div class="tptcHero">
            <div class="tptcHeroVal" id="tptcHeroPrimary">8:00 AM – 10:30 AM EST</div>
            <div class="tptcHeroLbl" id="tptcHeroDesc">Golden Morning Window for Maximum Dwell Time & Retweet Velocity</div>
        </div>

        <div class="tptcSlotsGrid" id="tptcSlots">
            <!-- Populated via JS -->
        </div>

        <div class="tptcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #0284c7;"></i> The 60-Minute Velocity Rule on Twitter/X</h4>
            <ul class="tptcGuideList">
                <li><strong>First 60 Minutes Are Critical:</strong> Twitter's recommendation feed determines whether a tweet will expand into the broader "For You" algorithm based on interaction velocity inside the first hour.</li>
                <li><strong>Thread Scheduling:</strong> Publish high-effort threads 30 minutes before your audience's morning coffee break or lunch hour so readers have 3–5 uninterrupted minutes to read.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_84a44b10" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-twitter"></i> Calculate Post Time
            </button>
            <button type="button" id="btnResetTool_84a44b10" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tzSelect = document.getElementById('tptcTimezone');
    const nicheSelect = document.getElementById('tptcNiche');
    const daySelect = document.getElementById('tptcDay');

    const heroPrimary = document.getElementById('tptcHeroPrimary');
    const heroDesc = document.getElementById('tptcHeroDesc');
    const slotsContainer = document.getElementById('tptcSlots');

    const schedules = {
        tech: {
            tue_thu: [
                { slot: "Morning Commute", time: "8:00 AM – 9:30 AM", desc: "Best for short punchy insights & hot takes before work starts." },
                { slot: "Lunch Deep-Dive", time: "12:00 PM – 1:30 PM", desc: "Prime slot for long-form threads and developer tutorials." },
                { slot: "Evening Winddown", time: "5:30 PM – 7:00 PM", desc: "Ideal for discussions, question tweets, and milestone celebrations." }
            ],
            mon_fri: [
                { slot: "Morning Catchup", time: "9:00 AM – 10:30 AM", desc: "Strong for industry news summaries and weekly priorities." },
                { slot: "Afternoon Check-in", time: "2:00 PM – 3:30 PM", desc: "Good for tool recommendations and quick resources." }
            ],
            weekend: [
                { slot: "Saturday Reflections", time: "10:00 AM – 12:00 PM", desc: "Casual storytelling, build-in-public revenue updates, and career lessons." }
            ]
        },
        crypto: {
            tue_thu: [
                { slot: "Global Market Open", time: "7:30 AM – 9:00 AM", desc: "High engagement on market sentiment, overnight moves, and charts." },
                { slot: "US Afternoon Rally", time: "1:00 PM – 3:00 PM", desc: "Best for project breakdowns, alpha calls, and spaces announcements." },
                { slot: "Evening Liquidity", time: "8:00 PM – 10:00 PM", desc: "Active global cross-timezone trading and meme discussions." }
            ],
            mon_fri: [
                { slot: "Market Open", time: "8:00 AM – 10:00 AM", desc: "Macro news analysis and tokenomics breakdowns." },
                { slot: "Late Night Alpha", time: "9:00 PM – 11:30 PM", desc: "Deep technical threads and ecosystem deep dives." }
            ],
            weekend: [
                { slot: "Weekend Narratives", time: "11:00 AM – 2:00 PM", desc: "Speculative discussions, memes, and next-week watchlists." }
            ]
        },
        creator: {
            tue_thu: [
                { slot: "Morning Motivation", time: "8:30 AM – 10:00 AM", desc: "Frameworks, productivity systems, and business mindset hooks." },
                { slot: "Midday Framework", time: "12:30 PM – 2:00 PM", desc: "Step-by-step guides, monetization breakdowns, and templates." },
                { slot: "Night Engagement", time: "6:30 PM – 8:00 PM", desc: "Community networking and interactive reply-bait questions." }
            ],
            mon_fri: [
                { slot: "Weekly Kickoff", time: "8:00 AM – 9:30 AM", desc: "Actionable goals, writing tips, and case studies." },
                { slot: "Afternoon Flow", time: "3:00 PM – 4:30 PM", desc: "Audience growth advice and bookmarkable tool lists." }
            ],
            weekend: [
                { slot: "Sunday Reflection", time: "9:00 AM – 11:30 AM", desc: "Long-form personal journeys, lifestyle business recaps, and weekly reviews." }
            ]
        },
        ecom: {
            tue_thu: [
                { slot: "Lunch Break Shopping", time: "12:00 PM – 1:30 PM", desc: "Flash sales, product visual teasers, and customer testimonials." },
                { slot: "Post-Work Discovery", time: "6:00 PM – 8:30 PM", desc: "High conversion window for lifestyle showcases and discount codes." }
            ],
            mon_fri: [
                { slot: "Friday Payday Push", time: "11:00 AM – 1:00 PM", desc: "Weekend sale announcements and limited stock drops." }
            ],
            weekend: [
                { slot: "Sunday Evening Leisure", time: "7:00 PM – 9:30 PM", desc: "Peak mobile browsing window before the work week begins." }
            ]
        },
        b2b: {
            tue_thu: [
                { slot: "Executive Desk Time", time: "7:30 AM – 9:00 AM", desc: "B2B case studies, enterprise metrics, and leadership lessons." },
                { slot: "Midday Strategy", time: "11:30 AM – 1:00 PM", desc: "Whitepapers, ROI playbooks, and webinar promotions." }
            ],
            mon_fri: [
                { slot: "Morning Priorities", time: "9:00 AM – 10:30 AM", desc: "Industry analysis, vendor teardowns, and team scaling insights." }
            ],
            weekend: [
                { slot: "Light Leadership Reads", time: "10:00 AM – 12:00 PM", desc: "High-level thought leadership and career reflections." }
            ]
        }
    };

    function updatePostingTimes() {
        const tz = tzSelect.value;
        const niche = nicheSelect.value || 'tech';
        const day = daySelect.value || 'tue_thu';

        const nicheData = schedules[niche] || schedules['tech'];
        const slots = nicheData[day] || nicheData['tue_thu'];

        const primary = slots[0];
        heroPrimary.textContent = `${primary.time} (${tz})`;
        heroDesc.textContent = `Recommended ${primary.slot} window for ${nicheSelect.options[nicheSelect.selectedIndex].text}`;

        slotsContainer.innerHTML = slots.map((s, idx) => `
            <div class="tptcSlotCard">
                <div class="tptcSlotType">${idx === 0 ? '⭐ Primary Window' : 'Secondary Slot'}</div>
                <div class="tptcSlotTime">${s.time} ${tz}</div>
                <div class="tptcSlotDesc"><strong>${s.slot}:</strong> ${s.desc}</div>
            </div>
        `).join('');
    }

    tzSelect.addEventListener('change', updatePostingTimes);
    nicheSelect.addEventListener('change', updatePostingTimes);
    daySelect.addEventListener('change', updatePostingTimes);

    updatePostingTimes();

    const btnSubmit = document.getElementById('btnSubmitTool_84a44b10');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            updatePostingTimes();
        });
    }
    const btnReset = document.getElementById('btnResetTool_84a44b10');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            updatePostingTimes();
        });
    }
});
</script>
@endpush
@endsection
