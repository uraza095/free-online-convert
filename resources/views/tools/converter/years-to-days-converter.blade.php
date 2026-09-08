@extends('layouts.app', [
    'title' => 'Years to Days Converter - Convert Years to Standard & Leap Year Days',
    'meta_description' => 'Instantly convert years (whole or decimal values) into total days, weeks, hours, and months factoring standard (365 days) and leap (366 days) years.',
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
        <span class="pill">Years to Days Converter</span>
    </nav>

    <h1>Years to Days Converter</h1>
    <p class="tool-intro">
        Convert years into total days based on standard solar years (365 days) and Gregorian average (365.25 days including leap years), along with total weeks, hours, and months.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabYearsToDays" onclick="setDirection('yearsToDays')">
                <i class="fas fa-arrow-right"></i> Years to Days
            </button>
            <button class="tool-tab-btn" id="tabDaysToYears" onclick="setDirection('daysToYears')">
                <i class="fas fa-arrow-left"></i> Days to Years
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Years</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="3" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Total Days (Standard 365d)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="1,095" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Standard Days (365d)</div>
                    <div class="r-val" id="resDaysVal">1,095 days</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Total Weeks</div>
                    <div class="r-val" id="resWeeksVal">156.4 wks</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Total Hours</div>
                    <div class="r-val" id="resHoursVal">26,280 hrs</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>3 Years &times; 365 = 1,095 Days</strong> (Leap year average: 1,095.75 days)</span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Years:</span>
                <button type="button" class="quick-time-btn" onclick="setYears(0.5)">0.5 Year (6 Mos)</button>
                <button type="button" class="quick-time-btn" onclick="setYears(1)">1 Year (365d)</button>
                <button type="button" class="quick-time-btn" onclick="setYears(2)">2 Years (730d)</button>
                <button type="button" class="quick-time-btn" onclick="setYears(3)">3 Years</button>
                <button type="button" class="quick-time-btn" onclick="setYears(5)">5 Years</button>
                <button type="button" class="quick-time-btn" onclick="setYears(10)">10 Years (Decade)</button>
                <button type="button" class="quick-time-btn" onclick="setYears(25)">25 Years (Silver)</button>
                <button type="button" class="quick-time-btn" onclick="setYears(50)">50 Years (Golden)</button>
                <button type="button" class="quick-time-btn" onclick="setYears(100)">100 Years (Century)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Years to Days Conversion Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing days, weeks, and total hours for various year periods:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Years</th>
                        <th>Standard Days (365d)</th>
                        <th>Leap Year Days (365.25d)</th>
                        <th>Weeks</th>
                        <th>Total Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.25 years (3 mos)</td><td>91.25 days</td><td>91.31 days</td><td>13.04 weeks</td><td>2,190 hours</td></tr>
                    <tr><td>0.50 years (6 mos)</td><td>182.50 days</td><td>182.63 days</td><td>26.07 weeks</td><td>4,380 hours</td></tr>
                    <tr><td>1 year</td><td>365 days</td><td>365.25 days</td><td>52.14 weeks</td><td>8,760 hours</td></tr>
                    <tr><td>2 years</td><td>730 days</td><td>730.50 days</td><td>104.29 weeks</td><td>17,520 hours</td></tr>
                    <tr><td>3 years</td><td>1,095 days</td><td>1,095.75 days</td><td>156.43 weeks</td><td>26,280 hours</td></tr>
                    <tr><td>4 years (Leap Cycle)</td><td>1,460 days</td><td>1,461.00 days</td><td>208.57 weeks</td><td>35,040 hours</td></tr>
                    <tr><td>5 years</td><td>1,825 days</td><td>1,826.25 days</td><td>260.71 weeks</td><td>43,800 hours</td></tr>
                    <tr><td>10 years (Decade)</td><td>3,650 days</td><td>3,652.50 days</td><td>521.43 weeks</td><td>87,600 hours</td></tr>
                    <tr><td>20 years</td><td>7,300 days</td><td>7,305.00 days</td><td>1,042.86 weeks</td><td>175,200 hours</td></tr>
                    <tr><td>25 years (Silver)</td><td>9,125 days</td><td>9,131.25 days</td><td>1,303.57 weeks</td><td>219,000 hours</td></tr>
                    <tr><td>50 years (Golden)</td><td>18,250 days</td><td>18,262.50 days</td><td>2,607.14 weeks</td><td>438,000 hours</td></tr>
                    <tr><td>100 years (Century)</td><td>36,500 days</td><td>36,525.00 days</td><td>5,214.29 weeks</td><td>876,000 hours</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'yearsToDays';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabYearsToDays').classList.toggle('active', dir === 'yearsToDays');
    document.getElementById('tabDaysToYears').classList.toggle('active', dir === 'daysToYears');

    if (dir === 'yearsToDays') {
        document.getElementById('inputLabelText').innerText = 'Years';
        document.getElementById('outputLabelText').innerText = 'Total Days (Standard 365d)';
        document.getElementById('mainInputVal').value = 3;
    } else {
        document.getElementById('inputLabelText').innerText = 'Days';
        document.getElementById('outputLabelText').innerText = 'Decimal Years';
        document.getElementById('mainInputVal').value = 1095;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'yearsToDays' ? 'daysToYears' : 'yearsToDays');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'yearsToDays') {
        const stdDays = val * 365;
        const leapDays = val * 365.25;
        const totalWeeks = stdDays / 7;
        const totalHours = stdDays * 24;

        const roundedDays = (Math.round(stdDays * 100) / 100);
        const roundedWeeks = (Math.round(totalWeeks * 100) / 100);
        const roundedHours = Math.round(totalHours);

        document.getElementById('mainOutputVal').value = roundedDays;
        document.getElementById('res1Label').innerText = 'Standard Days (365d)';
        document.getElementById('resDaysVal').innerText = roundedDays.toLocaleString() + ' days';
        
        document.getElementById('res2Label').innerText = 'Total Weeks';
        document.getElementById('resWeeksVal').innerText = roundedWeeks.toLocaleString() + ' wks';
        
        document.getElementById('res3Label').innerText = 'Total Hours';
        document.getElementById('resHoursVal').innerText = roundedHours.toLocaleString() + ' hrs';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Years &times; 365 = ${roundedDays.toLocaleString()} Days</strong> (Leap year average: ${(Math.round(leapDays * 100)/100).toLocaleString()} days)`;
    } else {
        const decimalYears = val / 365;
        const totalWeeks = val / 7;
        const totalHours = val * 24;

        const roundedYears = (Math.round(decimalYears * 10000) / 10000);
        const roundedWeeks = (Math.round(totalWeeks * 100) / 100);
        const roundedHours = Math.round(totalHours);

        document.getElementById('mainOutputVal').value = roundedYears;
        document.getElementById('res1Label').innerText = 'Decimal Years';
        document.getElementById('resDaysVal').innerText = roundedYears + ' yrs';
        
        document.getElementById('res2Label').innerText = 'Total Weeks';
        document.getElementById('resWeeksVal').innerText = roundedWeeks.toLocaleString() + ' wks';
        
        document.getElementById('res3Label').innerText = 'Total Hours';
        document.getElementById('resHoursVal').innerText = roundedHours.toLocaleString() + ' hrs';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Days &divide; 365 = ${roundedYears} Years</strong>`;
    }
}

function setYears(y) {
    setDirection('yearsToDays');
    document.getElementById('mainInputVal').value = y;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
