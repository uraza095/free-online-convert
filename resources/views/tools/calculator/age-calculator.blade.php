@extends('layouts.app', ['title' => 'Age Calculator - Exact Chronological Age & Lifespan Breakdown', 'platforms' => $platforms])

@section('content')
<style>
    .ageCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ageCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ageCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(244, 63, 94, 0.15) 0%, rgba(225, 29, 72, 0.15) 100%);
        color: #e11d48;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ageCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ageCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ageCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Date Input Row */
    .datePickerRow {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .datePickerRow { grid-template-columns: 1fr; }
    }
    .dateField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .dateField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .dateInput {
        padding: 12px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .dateInput:focus {
        outline: none;
        border-color: #e11d48;
        box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.15);
    }

    /* Hero Age Banner */
    .ageHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .ageTriCards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 14px;
    }
    @media (max-width: 600px) {
        .ageTriCards { grid-template-columns: 1fr; }
    }
    .ageTriBox {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .ageTriVal {
        font-size: 34px;
        font-weight: 900;
        color: #f43f5e;
        font-family: monospace;
        line-height: 1;
        margin-bottom: 4px;
    }
    .ageTriLbl {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.05em;
    }

    /* Birthday & Zodiac Grid */
    .bdayZodiacGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .bdayCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .bdayIcon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    /* Lifespan Totals Grid */
    .lifespanGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }
    .lifeCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
    }
    .lifeCardLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .lifeCardVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .ageGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ageGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ageCalcWrap">
    <div class="ageCalcHeader">
        <div class="ageCalcBadge"><i class="fas fa-cake-candles"></i> Chronological Age & Longevity Tracker</div>
        <h1 class="ageCalcTitle">Age Calculator</h1>
        <p class="ageCalcSub">Calculate your exact chronological age in years, months, and days, explore total lived units of time (hours, minutes, seconds), and track next birthday countdowns.</p>
    </div>

    <div class="ageCalcCard">
        <!-- Date Inputs -->
        <div class="datePickerRow">
            <div class="dateField">
                <label for="birthDate"><i class="fas fa-calendar-day" style="color: #e11d48;"></i> Date of Birth:</label>
                <input type="date" id="birthDate" class="dateInput" value="1998-05-15">
            </div>

            <div class="dateField">
                <label for="targetDate"><i class="fas fa-crosshairs" style="color: #3b82f6;"></i> Age as of Date:</label>
                <input type="date" id="targetDate" class="dateInput">
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_ca5cfbcd" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Age
            </button>
            <button type="button" id="btnResetTool_ca5cfbcd" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Card -->
        <div class="ageHeroCard">
            <div style="font-size: 12px; font-weight: 800; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.05em;">Exact Chronological Age</div>
            <div class="ageTriCards">
                <div class="ageTriBox">
                    <div class="ageTriVal" id="resYears">28</div>
                    <div class="ageTriLbl">Years</div>
                </div>
                <div class="ageTriBox">
                    <div class="ageTriVal" id="resMonths">3</div>
                    <div class="ageTriLbl">Months</div>
                </div>
                <div class="ageTriBox">
                    <div class="ageTriVal" id="resDays">7</div>
                    <div class="ageTriLbl">Days</div>
                </div>
            </div>
            <div style="font-size: 13px; color: #cbd5e1; margin-top: 14px; text-align: center;" id="ageSummaryLine">You are 28 years, 3 months, and 7 days old today.</div>
        </div>

        <!-- Birthday & Astrology Insights -->
        <div class="bdayZodiacGrid">
            <div class="bdayCard">
                <div class="bdayIcon" style="background: #fee2e2; color: #ef4444;"><i class="fas fa-gift"></i></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Next Birthday</div>
                    <div style="font-size: 15px; font-weight: 800; color: #0f172a;" id="nextBdayCountdown">In 265 Days</div>
                    <div style="font-size: 11.5px; color: #64748b;" id="nextBdayDayOfWeek">Friday, May 15</div>
                </div>
            </div>

            <div class="bdayCard">
                <div class="bdayIcon" style="background: #f3e8ff; color: #9333ea;"><i class="fas fa-star-half-stroke"></i></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Zodiac Sign</div>
                    <div style="font-size: 15px; font-weight: 800; color: #0f172a;" id="zodiacSign">Taurus ♉</div>
                    <div style="font-size: 11.5px; color: #64748b;" id="chineseZodiac">Tiger (Chinese Zodiac)</div>
                </div>
            </div>

            <div class="bdayCard">
                <div class="bdayIcon" style="background: #e0f2fe; color: #0284c7;"><i class="fas fa-users-line"></i></div>
                <div>
                    <div style="font-size: 11px; font-weight: 800; color: #64748b; text-transform: uppercase;">Generation</div>
                    <div style="font-size: 15px; font-weight: 800; color: #0f172a;" id="generationLabel">Generation Z</div>
                    <div style="font-size: 11.5px; color: #64748b;" id="halfBdayDate">Half-Bday: Nov 15</div>
                </div>
            </div>
        </div>

        <!-- Total Living Units Breakdown -->
        <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-stopwatch" style="color: #e11d48;"></i> Total Lifespan Time Breakdown</h4>
        <div class="lifespanGrid">
            <div class="lifeCard">
                <div class="lifeCardLbl">Total Months</div>
                <div class="lifeCardVal" id="totMonths">339</div>
            </div>
            <div class="lifeCard">
                <div class="lifeCardLbl">Total Weeks</div>
                <div class="lifeCardVal" id="totWeeks">1,475</div>
            </div>
            <div class="lifeCard">
                <div class="lifeCardLbl">Total Days</div>
                <div class="lifeCardVal" id="totDays">10,326</div>
            </div>
            <div class="lifeCard">
                <div class="lifeCardLbl">Total Hours</div>
                <div class="lifeCardVal" id="totHours">247,824</div>
            </div>
            <div class="lifeCard">
                <div class="lifeCardLbl">Total Minutes</div>
                <div class="lifeCardVal" id="totMinutes">14,869,440</div>
            </div>
            <div class="lifeCard">
                <div class="lifeCardLbl">Est. Heartbeats (~75 bpm)</div>
                <div class="lifeCardVal" id="totHeartbeats" style="color: #e11d48;">1.11 Billion</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="ageGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #e11d48;"></i> Chronological Age Calculation Rules</h4>
            <ul class="ageGuideList">
                <li><strong>Leap Year Accounting:</strong> Calculations account for leap years ($366$ days with February $29\text{th}$) and variable calendar month lengths ($28, 29, 30, 31$ days).</li>
                <li><strong>Next Birthday:</strong> Automatically checks if your birthday has already occurred in the target calendar year and computes the remaining days until your next milestone.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const birthDateInput = document.getElementById('birthDate');
    const targetDateInput = document.getElementById('targetDate');

    // Default target date to today
    const today = new Date().toISOString().split('T')[0];
    targetDateInput.value = today;

    const resYears = document.getElementById('resYears');
    const resMonths = document.getElementById('resMonths');
    const resDays = document.getElementById('resDays');
    const ageSummaryLine = document.getElementById('ageSummaryLine');

    const nextBdayCountdown = document.getElementById('nextBdayCountdown');
    const nextBdayDayOfWeek = document.getElementById('nextBdayDayOfWeek');
    const zodiacSign = document.getElementById('zodiacSign');
    const chineseZodiac = document.getElementById('chineseZodiac');
    const generationLabel = document.getElementById('generationLabel');
    const halfBdayDate = document.getElementById('halfBdayDate');

    const totMonths = document.getElementById('totMonths');
    const totWeeks = document.getElementById('totWeeks');
    const totDays = document.getElementById('totDays');
    const totHours = document.getElementById('totHours');
    const totMinutes = document.getElementById('totMinutes');
    const totHeartbeats = document.getElementById('totHeartbeats');

    function getZodiac(month, day) {
        const signs = [
            { name: "Capricorn ♑", endMonth: 1, endDay: 19 },
            { name: "Aquarius ♒", endMonth: 2, endDay: 18 },
            { name: "Pisces ♓", endMonth: 3, endDay: 20 },
            { name: "Aries ♈", endMonth: 4, endDay: 19 },
            { name: "Taurus ♉", endMonth: 5, endDay: 20 },
            { name: "Gemini ♊", endMonth: 6, endDay: 20 },
            { name: "Cancer ♋", endMonth: 7, endDay: 22 },
            { name: "Leo ♌", endMonth: 8, endDay: 22 },
            { name: "Virgo ♍", endMonth: 9, endDay: 22 },
            { name: "Libra ♎", endMonth: 10, endDay: 22 },
            { name: "Scorpio ♏", endMonth: 11, endDay: 21 },
            { name: "Sagittarius ♐", endMonth: 12, endDay: 21 },
            { name: "Capricorn ♑", endMonth: 12, endDay: 31 }
        ];
        for (const s of signs) {
            if (month === s.endMonth && day <= s.endDay) return s.name;
        }
        return signs[month % 12].name;
    }

    function getChineseZodiac(year) {
        const animals = ["Rat 🐀", "Ox 🐂", "Tiger 🐅", "Rabbit 🐇", "Dragon 🐉", "Snake 🐍", "Horse 🐎", "Goat 🐐", "Monkey 🐒", "Rooster 🐓", "Dog 🐕", "Pig 🐖"];
        return animals[(year - 4) % 12];
    }

    function getGeneration(year) {
        if (year >= 2013) return "Generation Alpha";
        if (year >= 1997) return "Generation Z";
        if (year >= 1981) return "Millennial (Gen Y)";
        if (year >= 1965) return "Generation X";
        if (year >= 1946) return "Baby Boomer";
        return "Silent Generation";
    }

    function calculate() {
        const birthVal = birthDateInput.value;
        const targetVal = targetDateInput.value;

        if (!birthVal || !targetVal) return;

        const birth = new Date(birthVal + 'T00:00:00');
        const target = new Date(targetVal + 'T00:00:00');

        if (birth > target) {
            ageSummaryLine.textContent = 'Date of birth is in the future relative to the target date.';
            resYears.textContent = '0';
            resMonths.textContent = '0';
            resDays.textContent = '0';
            return;
        }

        let years = target.getFullYear() - birth.getFullYear();
        let months = target.getMonth() - birth.getMonth();
        let days = target.getDate() - birth.getDate();

        if (days < 0) {
            months--;
            const prevMonth = new Date(target.getFullYear(), target.getMonth(), 0);
            days += prevMonth.getDate();
        }

        if (months < 0) {
            years--;
            months += 12;
        }

        resYears.textContent = years;
        resMonths.textContent = months;
        resDays.textContent = days;
        ageSummaryLine.textContent = `You are ${years} years, ${months} months, and ${days} days old.`;

        // Total durations
        const diffMs = target - birth;
        const totalDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
        const totalWeeks = Math.floor(totalDays / 7);
        const totalMonths = (years * 12) + months;
        const totalHours = totalDays * 24;
        const totalMinutes = totalHours * 60;
        const heartbeats = (totalMinutes * 75);

        totMonths.textContent = totalMonths.toLocaleString();
        totWeeks.textContent = totalWeeks.toLocaleString();
        totDays.textContent = totalDays.toLocaleString();
        totHours.textContent = totalHours.toLocaleString();
        totMinutes.textContent = totalMinutes.toLocaleString();
        totHeartbeats.textContent = heartbeats > 1e9 ? `${(heartbeats / 1e9).toFixed(2)} Billion` : heartbeats.toLocaleString();

        // Next Birthday
        let nextBday = new Date(target.getFullYear(), birth.getMonth(), birth.getDate());
        if (nextBday < target) {
            nextBday = new Date(target.getFullYear() + 1, birth.getMonth(), birth.getDate());
        }
        const diffToBday = Math.ceil((nextBday - target) / (1000 * 60 * 60 * 24));
        const dayNames = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
        const monthNames = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

        if (diffToBday === 0) {
            nextBdayCountdown.textContent = '🎉 Happy Birthday Today!';
            nextBdayDayOfWeek.textContent = 'Today!';
        } else {
            nextBdayCountdown.textContent = `In ${diffToBday} Day${diffToBday > 1 ? 's' : ''}`;
            nextBdayDayOfWeek.textContent = `${dayNames[nextBday.getDay()]}, ${monthNames[nextBday.getMonth()]} ${nextBday.getDate()}`;
        }

        // Astrology & Generation
        const bMonth = birth.getMonth() + 1;
        const bDay = birth.getDate();
        const bYear = birth.getFullYear();

        zodiacSign.textContent = getZodiac(bMonth, bDay);
        chineseZodiac.textContent = `${getChineseZodiac(bYear)} (Lunar Zodiac)`;
        generationLabel.textContent = getGeneration(bYear);

        const halfMonth = (birth.getMonth() + 6) % 12;
        halfBdayDate.textContent = `Half-Bday: ${monthNames[halfMonth]} ${birth.getDate()}`;
    }

    birthDateInput.addEventListener('change', calculate);
    targetDateInput.addEventListener('change', calculate);

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_ca5cfbcd');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_ca5cfbcd');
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
