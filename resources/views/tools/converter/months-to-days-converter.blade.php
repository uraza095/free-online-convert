@extends('layouts.app', [
    'title' => 'Months to Days Converter - Convert Months to Exact & Average Days',
    'meta_description' => 'Instantly convert months (whole or decimal values) into total days, weeks, and hours based on average calendar month (30.44 days) or specific month counts.',
    'platforms' => $platforms
])

@section('content')
<style>
:root {
    --tool-blue: #2563eb;
    --tool-blue-hover: #1d4ed8;
    --tool-border: #e2e8f0;
    --tool-text-dark: #0f172a;
    --tool-text-muted: #64748b;
    --tool-bg-light: #f8fafc;
}

.tool-page {
    max-width: 960px;
    margin: 0 auto;
    padding: 32px 16px 64px;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    color: var(--tool-text-dark);
}

.tool-page h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -0.02em;
    color: var(--tool-text-dark);
    margin: 0 0 12px 0;
    line-height: 1.2;
}

.tool-intro {
    font-size: 15px;
    line-height: 1.6;
    color: #334155;
    margin-bottom: 20px;
}

.tool-converter-card {
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
    margin-bottom: 48px;
}

.tool-tabs {
    display: flex;
    background: #f1f5f9;
    border-bottom: 1px solid var(--tool-border);
    padding: 8px 12px 0;
    gap: 6px;
    overflow-x: auto;
}

.tool-tab-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 16px;
    background: transparent;
    border: 0;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    font-size: 13.5px;
    font-weight: 700;
    color: var(--tool-text-muted);
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.tool-tab-btn:hover {
    color: var(--tool-blue);
    background: rgba(255, 255, 255, 0.6);
}

.tool-tab-btn.active {
    background: #ffffff;
    color: var(--tool-blue);
    box-shadow: 0 -2px 6px rgba(0,0,0,0.02);
}

.tool-converter-body {
    padding: 32px 24px;
}

.converter-grid {
    display: grid;
    grid-template-columns: 1fr 60px 1fr;
    gap: 20px;
    align-items: center;
}

@media (max-width: 768px) {
    .converter-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    .swap-btn-wrap {
        display: flex;
        justify-content: center;
    }
}

.input-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.input-label {
    font-size: 13px;
    font-weight: 700;
    color: var(--tool-text-dark);
}

.number-input {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid var(--tool-border);
    border-radius: 10px;
    font-size: 18px;
    font-weight: 700;
    color: var(--tool-text-dark);
    background: #ffffff;
    outline: none;
    transition: all 0.15s ease;
    font-family: inherit;
    box-sizing: border-box;
}

.number-input:focus {
    border-color: var(--tool-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}

.swap-btn {
    width: 46px;
    height: 46px;
    border-radius: 50%;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    color: var(--tool-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.2s ease;
    margin: 0 auto;
}

.swap-btn:hover {
    background: var(--tool-blue);
    color: #ffffff;
    transform: rotate(180deg);
}

.results-display-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-top: 24px;
}

@media (max-width: 640px) {
    .results-display-grid {
        grid-template-columns: 1fr;
    }
}

.result-card-mini {
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 16px;
    text-align: center;
}

.result-card-mini.primary {
    background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
    border-color: #93c5fd;
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.06);
}

.result-card-mini .r-label {
    font-size: 11.5px;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 4px;
}

.result-card-mini .r-val {
    font-size: 26px;
    font-weight: 900;
    color: #0f172a;
    font-family: 'Outfit', sans-serif;
}

.result-card-mini.primary .r-val {
    color: var(--tool-blue);
}

.formula-banner {
    background: #f1f5f9;
    border-radius: 10px;
    padding: 12px 16px;
    margin-top: 20px;
    font-size: 13px;
    color: #475569;
    display: flex;
    align-items: center;
    gap: 10px;
}

.quick-times {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid var(--tool-border);
}

.quick-time-btn {
    background: #f8fafc;
    border: 1px solid var(--tool-border);
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
}

.quick-time-btn:hover {
    background: #eff6ff;
    border-color: #93c5fd;
    color: var(--tool-blue);
}

.time-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 13.5px;
}

.time-table th {
    background: #f8fafc;
    padding: 10px 14px;
    border: 1px solid var(--tool-border);
    text-align: left;
    font-weight: 700;
    color: #0f172a;
}

.time-table td {
    padding: 10px 14px;
    border: 1px solid var(--tool-border);
    color: #334155;
}

.time-table tr:nth-child(even) {
    background: #f8fafc;
}
</style>

<div class="tool-page">
    <nav class="tp-breadcrumb" style="margin-bottom: 16px;" aria-label="Breadcrumb">
        <a href="/"><i class="fas fa-house"></i> <span>Home</span></a>
        <span>/</span>
        <a href="/converter">Converters</a>
        <span>/</span>
        <span class="pill">Months to Days Converter</span>
    </nav>

    <h1>Months to Days Converter</h1>
    <p class="tool-intro">
        Convert months to days based on the Gregorian calendar average (30.4375 days/month) with additional breakdown for standard 30-day and 31-day periods, weeks, and total hours.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabMonthsToDays" onclick="setDirection('monthsToDays')">
                <i class="fas fa-arrow-right"></i> Months to Days
            </button>
            <button class="tool-tab-btn" id="tabDaysToMonths" onclick="setDirection('daysToMonths')">
                <i class="fas fa-arrow-left"></i> Days to Months
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Months</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="6" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Average Days (30.44d/mo)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="182.6" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Average Days</div>
                    <div class="r-val" id="resDaysVal">182.6 days</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Weeks</div>
                    <div class="r-val" id="resWeeksVal">26.1 wks</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Total Hours</div>
                    <div class="r-val" id="resHoursVal">4,383 hrs</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>6 Months &times; 30.4375 = 182.6 Days</strong> (30-day month: 180d | 31-day month: 186d)</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Months:</span>
                <button type="button" class="quick-time-btn" onclick="setMonths(1)">1 Month</button>
                <button type="button" class="quick-time-btn" onclick="setMonths(2)">2 Months</button>
                <button type="button" class="quick-time-btn" onclick="setMonths(3)">3 Months (Quarter)</button>
                <button type="button" class="quick-time-btn" onclick="setMonths(6)">6 Months (Half Year)</button>
                <button type="button" class="quick-time-btn" onclick="setMonths(9)">9 Months (Full Term)</button>
                <button type="button" class="quick-time-btn" onclick="setMonths(12)">12 Months (1 Year)</button>
                <button type="button" class="quick-time-btn" onclick="setMonths(18)">18 Months (1.5 Yrs)</button>
                <button type="button" class="quick-time-btn" onclick="setMonths(24)">24 Months (2 Yrs)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Months to Days Conversion Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing average calendar days, standard 30-day business month, and hours:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Months</th>
                        <th>Average Days (30.44d)</th>
                        <th>Standard 30-Day Month</th>
                        <th>Weeks</th>
                        <th>Total Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>1 month</td><td>30.44 days</td><td>30 days</td><td>4.35 weeks</td><td>730.5 hours</td></tr>
                    <tr><td>2 months</td><td>60.88 days</td><td>60 days</td><td>8.70 weeks</td><td>1,461 hours</td></tr>
                    <tr><td>3 months (Quarter)</td><td>91.31 days</td><td>90 days</td><td>13.04 weeks</td><td>2,191.5 hours</td></tr>
                    <tr><td>4 months</td><td>121.75 days</td><td>120 days</td><td>17.39 weeks</td><td>2,922 hours</td></tr>
                    <tr><td>5 months</td><td>152.19 days</td><td>150 days</td><td>21.74 weeks</td><td>3,652.5 hours</td></tr>
                    <tr><td>6 months (Half Year)</td><td>182.63 days</td><td>180 days</td><td>26.09 weeks</td><td>4,383 hours</td></tr>
                    <tr><td>7 months</td><td>213.06 days</td><td>210 days</td><td>30.44 weeks</td><td>5,113.5 hours</td></tr>
                    <tr><td>8 months</td><td>243.50 days</td><td>240 days</td><td>34.79 weeks</td><td>5,844 hours</td></tr>
                    <tr><td>9 months</td><td>273.94 days</td><td>270 days</td><td>39.13 weeks</td><td>6,574.5 hours</td></tr>
                    <tr><td>10 months</td><td>304.38 days</td><td>300 days</td><td>43.48 weeks</td><td>7,305 hours</td></tr>
                    <tr><td>12 months (1 Year)</td><td>365.25 days</td><td>360 days</td><td>52.18 weeks</td><td>8,766 hours</td></tr>
                    <tr><td>24 months (2 Years)</td><td>730.50 days</td><td>720 days</td><td>104.36 weeks</td><td>17,532 hours</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'monthsToDays';
const DAYS_PER_MONTH = 365.25 / 12; // 30.4375

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabMonthsToDays').classList.toggle('active', dir === 'monthsToDays');
    document.getElementById('tabDaysToMonths').classList.toggle('active', dir === 'daysToMonths');

    if (dir === 'monthsToDays') {
        document.getElementById('inputLabelText').innerText = 'Months';
        document.getElementById('outputLabelText').innerText = 'Average Days (30.44d/mo)';
        document.getElementById('mainInputVal').value = 6;
    } else {
        document.getElementById('inputLabelText').innerText = 'Days';
        document.getElementById('outputLabelText').innerText = 'Decimal Months';
        document.getElementById('mainInputVal').value = 180;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'monthsToDays' ? 'daysToMonths' : 'monthsToDays');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'monthsToDays') {
        const avgDays = val * DAYS_PER_MONTH;
        const totalWeeks = avgDays / 7;
        const totalHours = avgDays * 24;
        const day30 = val * 30;
        const day31 = val * 31;

        const roundedDays = (Math.round(avgDays * 100) / 100);
        const roundedWeeks = (Math.round(totalWeeks * 100) / 100);
        const roundedHours = Math.round(totalHours);

        document.getElementById('mainOutputVal').value = roundedDays;
        document.getElementById('res1Label').innerText = 'Average Days';
        document.getElementById('resDaysVal').innerText = roundedDays.toLocaleString() + ' days';
        
        document.getElementById('res2Label').innerText = 'Weeks';
        document.getElementById('resWeeksVal').innerText = roundedWeeks.toLocaleString() + ' wks';
        
        document.getElementById('res3Label').innerText = 'Total Hours';
        document.getElementById('resHoursVal').innerText = roundedHours.toLocaleString() + ' hrs';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Months &times; 30.4375 = ${roundedDays.toLocaleString()} Days</strong> (30-day month: ${day30}d | 31-day month: ${day31}d)`;
    } else {
        const decimalMonths = val / DAYS_PER_MONTH;
        const totalWeeks = val / 7;
        const totalHours = val * 24;

        const roundedMonths = (Math.round(decimalMonths * 10000) / 10000);
        const roundedWeeks = (Math.round(totalWeeks * 100) / 100);
        const roundedHours = Math.round(totalHours);

        document.getElementById('mainOutputVal').value = roundedMonths;
        document.getElementById('res1Label').innerText = 'Decimal Months';
        document.getElementById('resDaysVal').innerText = roundedMonths + ' mos';
        
        document.getElementById('res2Label').innerText = 'Weeks';
        document.getElementById('resWeeksVal').innerText = roundedWeeks.toLocaleString() + ' wks';
        
        document.getElementById('res3Label').innerText = 'Total Hours';
        document.getElementById('resHoursVal').innerText = roundedHours.toLocaleString() + ' hrs';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Days &divide; 30.4375 = ${roundedMonths} Months</strong>`;
    }
}

function setMonths(m) {
    setDirection('monthsToDays');
    document.getElementById('mainInputVal').value = m;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
