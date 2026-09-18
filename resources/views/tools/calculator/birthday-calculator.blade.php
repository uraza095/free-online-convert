@extends('layouts.app', ['title' => 'Birthday Calculator - Day of Birth, Countdown & Milestone Dates', 'platforms' => $platforms])

@section('content')
<style>
    .bdayCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .bdayCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .bdayCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(219, 39, 119, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .bdayCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .bdayCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .bdayCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Fields */
    .bdayFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .bdayField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .bdayField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .bdayInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .bdayInput:focus {
        outline: none;
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(219, 39, 119, 0.15);
    }

    /* Hero Banner */
    .bdayHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resBdayBig {
        font-size: 38px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .bdayStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .bdayStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .bdayStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .bdayStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Milestones Table */
    .milestoneTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .milestoneTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .milestoneTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .milestoneTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .bdayGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .bdayGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="bdayCalcWrap">
    <div class="bdayCalcHeader">
        <div class="bdayCalcBadge"><i class="fas fa-cake-candles"></i> Birthday Timeline, Astrological Signs & Milestones</div>
        <h1 class="bdayCalcTitle">Birthday Calculator</h1>
        <p class="bdayCalcSub">Discover the exact day of the week you were born, countdown to your next celebration, uncover your birthstone & zodiac symbols, and view upcoming milestone birthdays.</p>
    </div>

    <div class="bdayCalcCard">
        <!-- Input Form -->
        <div class="bdayFormGrid">
            <div class="bdayField">
                <label for="birthDate"><i class="fas fa-calendar-heart" style="color: #db2777;"></i> Select Your Birth Date:</label>
                <input type="date" id="birthDate" class="bdayInput" value="1998-05-15">
            </div>
        </div>

        <!-- Result Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_a3a67617" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Birthday
            </button>
            <button type="button" id="btnResetTool_a3a67617" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="bdayHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Next Birthday Countdown</div>
            <div class="resBdayBig" id="resCountdownBig">265 Days Remaining</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Turning 29 on Saturday, May 15, 2027</div>
        </div>

        <!-- Metrics Grid -->
        <div class="bdayStatsGrid">
            <div class="bdayStatBox">
                <div class="bdayStatLbl">Day of Birth</div>
                <div class="bdayStatVal" id="stDayOfBirth" style="color: #db2777;">Friday</div>
            </div>
            <div class="bdayStatBox">
                <div class="bdayStatLbl">Western Zodiac Sign</div>
                <div class="bdayStatVal" id="stZodiac">Taurus ♉</div>
            </div>
            <div class="bdayStatBox">
                <div class="bdayStatLbl">Birthstone</div>
                <div class="bdayStatVal" id="stBirthstone" style="color: #059669;">Emerald 💎</div>
            </div>
            <div class="bdayStatBox">
                <div class="bdayStatLbl">Golden Birthday</div>
                <div class="bdayStatVal" id="stGoldenBday">Age 15 (May 2013)</div>
            </div>
        </div>

        <!-- Milestone Birthdays Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-flag-checkered" style="color: #db2777;"></i> Future Milestone Birthdays & Days of Week:</div>
        <div class="milestoneTableWrap">
            <table class="milestoneTable">
                <thead>
                    <tr>
                        <th>Milestone</th>
                        <th>Date</th>
                        <th>Day of Week</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="milestonesBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="bdayGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #db2777;"></i> Birthday Trivia & Traditions</h4>
            <ul class="bdayGuideList">
                <li><strong>Golden Birthday:</strong> Occurs when you turn the exact age corresponding to the calendar day of the month you were born (e.g. turning 15 on the 15th).</li>
                <li><strong>10,000 Days on Earth:</strong> Typically celebrated around age $27.38\text{ years}$ ($27\text{ years, } 4.5\text{ months}$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const birthDateInput = document.getElementById('birthDate');
    const resCountdownBig = document.getElementById('resCountdownBig');
    const resSummary = document.getElementById('resSummary');

    const stDayOfBirth = document.getElementById('stDayOfBirth');
    const stZodiac = document.getElementById('stZodiac');
    const stBirthstone = document.getElementById('stBirthstone');
    const stGoldenBday = document.getElementById('stGoldenBday');
    const milestonesBody = document.getElementById('milestonesBody');

    const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];

    const birthstones = [
        'Garnet 🍷', 'Amethyst 🔮', 'Aquamarine 🌊', 'Diamond 💎',
        'Emerald 🍃', 'Pearl / Alexandrite 🦪', 'Ruby ❤️', 'Peridot 🥑',
        'Sapphire 💙', 'Opal / Tourmaline 🌈', 'Topaz / Citrine ☀️', 'Tanzanite / Zircon ❄️'
    ];

    function getZodiac(m, d) {
        if ((m === 1 && d >= 20) || (m === 2 && d <= 18)) return 'Aquarius ♒';
        if ((m === 2 && d >= 19) || (m === 3 && d <= 20)) return 'Pisces ♓';
        if ((m === 3 && d >= 21) || (m === 4 && d <= 19)) return 'Aries ♈';
        if ((m === 4 && d >= 20) || (m === 5 && d <= 20)) return 'Taurus ♉';
        if ((m === 5 && d >= 21) || (m === 6 && d <= 20)) return 'Gemini ♊';
        if ((m === 6 && d >= 21) || (m === 7 && d <= 22)) return 'Cancer ♋';
        if ((m === 7 && d >= 23) || (m === 8 && d <= 22)) return 'Leo ♌';
        if ((m === 8 && d >= 23) || (m === 9 && d <= 22)) return 'Virgo ♍';
        if ((m === 9 && d >= 23) || (m === 10 && d <= 22)) return 'Libra ♎';
        if ((m === 10 && d >= 23) || (m === 11 && d <= 21)) return 'Scorpio ♏';
        if ((m === 11 && d >= 22) || (m === 12 && d <= 21)) return 'Sagittarius ♐';
        return 'Capricorn ♑';
    }

    function calculate() {
        const bVal = birthDateInput.value;
        if (!bVal) return;

        const birth = new Date(bVal + 'T00:00:00');
        const now = new Date();
        now.setHours(0, 0, 0, 0);

        stDayOfBirth.textContent = days[birth.getDay()];
        stZodiac.textContent = getZodiac(birth.getMonth() + 1, birth.getDate());
        stBirthstone.textContent = birthstones[birth.getMonth()];

        const bDay = birth.getDate();
        const goldenYear = birth.getFullYear() + bDay;
        stGoldenBday.textContent = `Age ${bDay} (${months[birth.getMonth()]} ${goldenYear})`;

        // Next birthday
        let nextBday = new Date(now.getFullYear(), birth.getMonth(), birth.getDate());
        if (nextBday < now) {
            nextBday.setFullYear(now.getFullYear() + 1);
        }

        const daysUntil = Math.round((nextBday - now) / (1000 * 60 * 60 * 24));
        const nextAge = nextBday.getFullYear() - birth.getFullYear();

        if (daysUntil === 0) {
            resCountdownBig.textContent = '🎉 Happy Birthday Today!';
            resSummary.textContent = `You are celebrating your ${nextAge}th Birthday today!`;
        } else {
            resCountdownBig.textContent = `${daysUntil} Days Remaining`;
            resSummary.textContent = `Turning ${nextAge} on ${days[nextBday.getDay()]}, ${months[nextBday.getMonth()]} ${nextBday.getDate()}, ${nextBday.getFullYear()}`;
        }

        // Milestones
        const milestoneAges = [18, 21, 30, 40, 50, 60, 65, 70, 80, 100];
        milestonesBody.innerHTML = '';

        milestoneAges.forEach(age => {
            const mDate = new Date(birth.getFullYear() + age, birth.getMonth(), birth.getDate());
            const isPast = mDate < now;
            const row = document.createElement('tr');
            row.innerHTML = `
                <td><strong>${age}th Birthday</strong></td>
                <td>${months[mDate.getMonth()]} ${mDate.getDate()}, ${mDate.getFullYear()}</td>
                <td>${days[mDate.getDay()]}</td>
                <td><span style="display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: 11px; font-weight: 800; background: ${isPast ? '#f1f5f9; color: #64748b;' : '#ecfdf5; color: #059669;'}">${isPast ? 'Passed' : 'Upcoming'}</span></td>
            `;
            milestonesBody.appendChild(row);
        });

        // 10,000 Days Milestone
        const tenKDate = new Date(birth.getTime() + (10000 * 24 * 60 * 60 * 1000));
        const isTenKPast = tenKDate < now;
        const row10k = document.createElement('tr');
        row10k.style.background = '#fdf2f8';
        row10k.innerHTML = `
            <td><strong>10,000 Days on Earth 🌍</strong></td>
            <td>${months[tenKDate.getMonth()]} ${tenKDate.getDate()}, ${tenKDate.getFullYear()}</td>
            <td>${days[tenKDate.getDay()]}</td>
            <td><span style="display: inline-block; padding: 2px 8px; border-radius: 99px; font-size: 11px; font-weight: 800; background: ${isTenKPast ? '#f1f5f9; color: #64748b;' : '#fce7f3; color: #db2777;'}">${isTenKPast ? 'Passed' : 'Upcoming'}</span></td>
        `;
        milestonesBody.appendChild(row10k);
    }

    birthDateInput.addEventListener('input', calculate);
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_a3a67617');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_a3a67617');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection
