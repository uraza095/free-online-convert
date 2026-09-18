@extends('layouts.app', ['title' => 'Instagram Post Time Calculator - Best Times to Post on Instagram', 'platforms' => $platforms])

@section('content')
<style>
    .iptcWrap {
        max-width: 960px;
        margin: 0 auto;
        font-family: inherit;
    }
    .iptcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .iptcBadge {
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
    .iptcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .iptcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .iptcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 26px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    .iptcLayout {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 24px;
    }
    @media(max-width: 860px) {
        .iptcLayout { grid-template-columns: 1fr; }
    }

    .iptcGrid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
        margin-bottom: 20px;
    }
    @media(max-width: 600px) {
        .iptcGrid { grid-template-columns: 1fr; }
    }
    .iptcGroup {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iptcGroupFull {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .iptcLabel {
        font-size: 13px;
        font-weight: 700;
        color: #334155;
    }
    .iptcInput, .iptcSelect {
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
    .iptcInput:focus, .iptcSelect:focus {
        border-color: #e1306c;
        box-shadow: 0 0 0 3px rgba(225,48,108,0.15);
    }

    /* Target Timing Box */
    .iptcTimeBox {
        background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 50%, #833ab4 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .iptcTimeHead {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        color: #c7d2fe;
        letter-spacing: 0.05em;
        margin-bottom: 6px;
    }
    .iptcBigTime {
        font-size: 34px;
        font-weight: 900;
        color: #ffffff;
        margin-bottom: 16px;
    }
    .iptcTimeList {
        display: flex;
        flex-direction: column;
        gap: 10px;
        border-top: 1px solid rgba(255,255,255,0.2);
        padding-top: 16px;
        margin-bottom: 16px;
    }
    .iptcTimeRow {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
    }
    .iptcTimeLabel {
        color: #e0e7ff;
    }
    .iptcTimeVal {
        font-weight: 800;
        color: #ffffff;
    }
    .iptcPeakTag {
        background: rgba(255,255,255,0.18);
        backdrop-filter: blur(4px);
        color: #ffffff;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-align: center;
    }

    /* 7-Day Schedule Grid */
    .iptcWeekGrid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
        margin-top: 24px;
    }
    @media(max-width: 768px) {
        .iptcWeekGrid { grid-template-columns: repeat(4, 1fr); }
    }
    @media(max-width: 480px) {
        .iptcWeekGrid { grid-template-columns: repeat(2, 1fr); }
    }
    .iptcDayCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 8px;
        text-align: center;
        transition: all 0.15s;
    }
    .iptcDayCard:hover {
        background: #ffffff;
        border-color: #e1306c;
        box-shadow: 0 4px 12px rgba(225,48,108,0.1);
        transform: translateY(-2px);
    }
    .iptcDayTitle {
        font-size: 11.5px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .iptcDayTime {
        font-size: 12px;
        font-weight: 700;
        color: #e1306c;
    }
    .iptcDayScore {
        font-size: 10px;
        color: #64748b;
        margin-top: 2px;
    }

    .iptcGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-top: 24px;
    }
    .iptcGuideBox h4 {
        margin: 0 0 12px;
        font-size: 15px;
        color: #0f172a;
    }
    .iptcGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13px;
        line-height: 1.6;
    }
</style>

<div class="iptcWrap">
    <div class="iptcHeader">
        <div class="iptcBadge"><i class="fas fa-clock"></i> Optimal Scheduling & Peak Activity Planner</div>
        <h1 class="iptcTitle">Instagram Post Time Calculator</h1>
        <p class="iptcSub">Discover the best specific times and days to publish Instagram Reels, Carousels, and Stories tailored to your target audience's timezone and content niche.</p>
    </div>

    <div class="iptcCard">
        <div class="iptcLayout">
            <div>
                <div class="iptcGrid">
                    <div class="iptcGroup">
                        <label class="iptcLabel">Target Audience Timezone</label>
                        <select id="iptcTimezone" class="iptcSelect">
                            <option value="EST" selected>Eastern Time (US / NY - EST/EDT)</option>
                            <option value="CST">Central Time (US / Chicago - CST)</option>
                            <option value="PST">Pacific Time (US / LA - PST/PDT)</option>
                            <option value="GMT">Greenwich Mean Time (UK / London - GMT)</option>
                            <option value="CET">Central European Time (Europe - CET)</option>
                            <option value="IST">India Standard Time (IST)</option>
                            <option value="AEST">Australian Eastern Time (Sydney - AEST)</option>
                        </select>
                    </div>

                    <div class="iptcGroup">
                        <label class="iptcLabel">Day of the Week</label>
                        <select id="iptcDay" class="iptcSelect">
                            <option value="mon">Monday</option>
                            <option value="tue">Tuesday</option>
                            <option value="wed" selected>Wednesday (Peak Day)</option>
                            <option value="thu">Thursday</option>
                            <option value="fri">Friday</option>
                            <option value="sat">Saturday</option>
                            <option value="sun">Sunday</option>
                        </select>
                    </div>

                    <div class="iptcGroup">
                        <label class="iptcLabel">Content Format</label>
                        <select id="iptcFormat" class="iptcSelect">
                            <option value="reel" selected>Instagram Reel (Evening & Lunch Peak)</option>
                            <option value="carousel">Feed Carousel (Midday Deep Dive)</option>
                            <option value="story">Story (Morning Commute & Evening)</option>
                            <option value="photo">Photo Post (Early Morning / Lunch)</option>
                        </select>
                    </div>

                    <div class="iptcGroup">
                        <label class="iptcLabel">Industry / Niche Category</label>
                        <select id="iptcNiche" class="iptcSelect">
                            <option value="b2b">B2B, Tech & Professional</option>
                            <option value="lifestyle" selected>Lifestyle, Travel & Fashion</option>
                            <option value="fitness">Fitness & Health</option>
                            <option value="food">Food, Restaurants & Cooking</option>
                            <option value="entertainment">Entertainment, Gaming & Humor</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Peak Output Box -->
            <div>
                <div class="iptcTimeBox">
                    <div>
                        <div class="iptcTimeHead">Optimal Publishing Window</div>
                        <div id="iptcBigTime" class="iptcBigTime">12:00 PM – 2:00 PM</div>

                        <div class="iptcTimeList">
                            <div class="iptcTimeRow">
                                <span class="iptcTimeLabel">Secondary Window:</span>
                                <span id="iptcSecTime" class="iptcTimeVal">7:00 PM – 9:00 PM</span>
                            </div>
                            <div class="iptcTimeRow">
                                <span class="iptcTimeLabel">Best Overall Day:</span>
                                <span id="iptcBestDay" class="iptcTimeVal">Wednesday & Friday</span>
                            </div>
                            <div class="iptcTimeRow">
                                <span class="iptcTimeLabel">Engagement Velocity:</span>
                                <span id="iptcVelocity" class="iptcTimeVal">High (Top 15%)</span>
                            </div>
                        </div>
                    </div>

                    <div id="iptcPeakTag" class="iptcPeakTag">🔥 Optimal Lunchtime & Evening Peak</div>
                </div>
            </div>
        </div>

        <!-- 7-Day Schedule Recommendations Grid -->
        <div class="iptcWeekGrid" id="iptcWeekContainer">
            <!-- Populated via JS -->
        </div>

        <div class="iptcGuideBox">
            <h4><i class="fas fa-lightbulb" style="color: #e1306c;"></i> The First 30-Minute Golden Rule</h4>
            <ul class="iptcGuideList">
                <li><strong>Initial Velocity Matters:</strong> When you publish during your followers' peak active window, higher likes and comments in the first 30 minutes signal to Instagram that your content should be pushed onto the Explore page and Reels feed.</li>
                <li><strong>Post 30–45 Minutes Before Peak:</strong> Scheduling your Reel 30 minutes before your audience's peak hour (e.g. 11:30 AM for a 12:00 PM lunch peak) allows Instagram time to index and serve the video right as users open the app.</li>
            </ul>
        </div>
    </div>

        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_84862ccd" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #ec4899 0%, #8b5cf6 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(236, 72, 153, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-instagram"></i> Calculate Post Time
            </button>
            <button type="button" id="btnResetTool_84862ccd" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
    </div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tzSelect = document.getElementById('iptcTimezone');
    const daySelect = document.getElementById('iptcDay');
    const formatSelect = document.getElementById('iptcFormat');
    const nicheSelect = document.getElementById('iptcNiche');

    const bigTimeEl = document.getElementById('iptcBigTime');
    const secTimeEl = document.getElementById('iptcSecTime');
    const bestDayEl = document.getElementById('iptcBestDay');
    const velocityEl = document.getElementById('iptcVelocity');
    const peakTagEl = document.getElementById('iptcPeakTag');
    const weekContainer = document.getElementById('iptcWeekContainer');

    const weekDays = [
        { key: 'mon', name: 'Mon', time: '11:30 AM', sec: '7:00 PM', score: '88% Peak' },
        { key: 'tue', name: 'Tue', time: '10:00 AM', sec: '8:00 PM', score: '92% Peak' },
        { key: 'wed', name: 'Wed', time: '12:00 PM', sec: '7:30 PM', score: '98% Peak' },
        { key: 'thu', name: 'Thu', time: '11:00 AM', sec: '8:00 PM', score: '94% Peak' },
        { key: 'fri', name: 'Fri', time: '1:00 PM', sec: '6:30 PM', score: '96% Peak' },
        { key: 'sat', name: 'Sat', time: '9:30 AM', sec: '6:00 PM', score: '85% Peak' },
        { key: 'sun', name: 'Sun', time: '10:00 AM', sec: '7:00 PM', score: '89% Peak' }
    ];

    function calculateTime() {
        const tz = tzSelect.value;
        const dayKey = daySelect.value;
        const format = formatSelect.value;
        const niche = nicheSelect.value;

        let primaryTime = "12:00 PM – 2:00 PM";
        let secondaryTime = "7:00 PM – 9:00 PM";
        let bestDay = "Wednesday & Friday";
        let velocity = "High (Top 10%)";
        let peakLabel = `🔥 Optimal ${tz} Peak Window`;

        if (niche === 'fitness') {
            primaryTime = "6:30 AM – 8:30 AM";
            secondaryTime = "5:30 PM – 7:30 PM";
            bestDay = "Monday & Wednesday";
        } else if (niche === 'b2b') {
            primaryTime = "8:00 AM – 10:00 AM";
            secondaryTime = "1:00 PM – 3:00 PM";
            bestDay = "Tuesday & Thursday";
        } else if (niche === 'entertainment') {
            primaryTime = "3:00 PM – 5:00 PM";
            secondaryTime = "8:00 PM – 11:00 PM";
            bestDay = "Friday & Saturday";
        }

        if (format === 'story') {
            primaryTime = "8:00 AM – 9:30 AM";
            secondaryTime = "7:00 PM – 9:00 PM";
        }

        bigTimeEl.textContent = `${primaryTime} (${tz})`;
        secTimeEl.textContent = `${secondaryTime} (${tz})`;
        bestDayEl.textContent = bestDay;
        velocityEl.textContent = velocity;
        peakTagEl.textContent = peakLabel;

        weekContainer.innerHTML = weekDays.map(d => `
            <div class="iptcDayCard" style="${d.key === dayKey ? 'border-color: #e1306c; background: #fff1f2;' : ''}">
                <div class="iptcDayTitle">${d.name}</div>
                <div class="iptcDayTime">${d.time}</div>
                <div class="iptcDayScore">${d.score}</div>
            </div>
        `).join('');
    }

    tzSelect.addEventListener('change', calculateTime);
    daySelect.addEventListener('change', calculateTime);
    formatSelect.addEventListener('change', calculateTime);
    nicheSelect.addEventListener('change', calculateTime);

    calculateTime();

    const btnSubmit = document.getElementById('btnSubmitTool_84862ccd');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculateTime();
        });
    }
    const btnReset = document.getElementById('btnResetTool_84862ccd');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculateTime();
        });
    }
});
</script>
@endpush
@endsection
