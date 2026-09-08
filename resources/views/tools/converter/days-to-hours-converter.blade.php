@extends('layouts.app', [
    'title' => 'Days to Hours Converter - Fast Days to Total Hours & Minutes',
    'meta_description' => 'Instantly convert days (whole or decimal numbers) to total hours, minutes, seconds, and weeks with real-time formulas and quick conversion tables.',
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
        <span class="pill">Days to Hours Converter</span>
    </nav>

    <h1>Days to Hours Converter</h1>
    <p class="tool-intro">
        Convert days (whole or decimal values) into total hours, minutes, seconds, and weeks with real-time formula calculations and quick presets.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabDaysToHr" onclick="setDirection('daysToHr')">
                <i class="fas fa-arrow-right"></i> Days to Hours
            </button>
            <button class="tool-tab-btn" id="tabHrToDays" onclick="setDirection('hrToDays')">
                <i class="fas fa-arrow-left"></i> Hours to Days
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Days</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="3" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Total Hours</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="72" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Total Hours</div>
                    <div class="r-val" id="resHoursVal">72 hrs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Total Minutes</div>
                    <div class="r-val" id="resMinutesVal">4,320m</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Weeks</div>
                    <div class="r-val" id="resWeeksVal">0.43 wks</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>3 Days &times; 24 = 72 Hours</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Days:</span>
                <button type="button" class="quick-time-btn" onclick="setDays(0.5)">0.5 Day (12h)</button>
                <button type="button" class="quick-time-btn" onclick="setDays(1)">1 Day (24h)</button>
                <button type="button" class="quick-time-btn" onclick="setDays(2)">2 Days (48h)</button>
                <button type="button" class="quick-time-btn" onclick="setDays(3)">3 Days (72h)</button>
                <button type="button" class="quick-time-btn" onclick="setDays(5)">5 Days (Work Week)</button>
                <button type="button" class="quick-time-btn" onclick="setDays(7)">7 Days (1 Week)</button>
                <button type="button" class="quick-time-btn" onclick="setDays(14)">14 Days (Fortnight)</button>
                <button type="button" class="quick-time-btn" onclick="setDays(30)">30 Days (1 Month)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Days to Hours Conversion Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table for converting days to hours, minutes, and weeks:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Days</th>
                        <th>Hours</th>
                        <th>Minutes</th>
                        <th>Weeks</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.25 days</td><td>6 hours</td><td>360 minutes</td><td>0.0357 weeks</td></tr>
                    <tr><td>0.50 days</td><td>12 hours</td><td>720 minutes</td><td>0.0714 weeks</td></tr>
                    <tr><td>1 day</td><td>24 hours</td><td>1,440 minutes</td><td>0.1429 weeks</td></tr>
                    <tr><td>2 days</td><td>48 hours</td><td>2,880 minutes</td><td>0.2857 weeks</td></tr>
                    <tr><td>3 days</td><td>72 hours</td><td>4,320 minutes</td><td>0.4286 weeks</td></tr>
                    <tr><td>4 days</td><td>96 hours</td><td>5,760 minutes</td><td>0.5714 weeks</td></tr>
                    <tr><td>5 days</td><td>120 hours</td><td>7,200 minutes</td><td>0.7143 weeks</td></tr>
                    <tr><td>6 days</td><td>144 hours</td><td>8,640 minutes</td><td>0.8571 weeks</td></tr>
                    <tr><td>7 days</td><td>168 hours</td><td>10,080 minutes</td><td>1.0000 week</td></tr>
                    <tr><td>10 days</td><td>240 hours</td><td>14,400 minutes</td><td>1.4286 weeks</td></tr>
                    <tr><td>14 days</td><td>336 hours</td><td>20,160 minutes</td><td>2.0000 weeks</td></tr>
                    <tr><td>30 days</td><td>720 hours</td><td>43,200 minutes</td><td>4.2857 weeks</td></tr>
                    <tr><td>365 days</td><td>8,760 hours</td><td>525,600 minutes</td><td>52.1429 weeks</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'daysToHr';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabDaysToHr').classList.toggle('active', dir === 'daysToHr');
    document.getElementById('tabHrToDays').classList.toggle('active', dir === 'hrToDays');

    if (dir === 'daysToHr') {
        document.getElementById('inputLabelText').innerText = 'Days';
        document.getElementById('outputLabelText').innerText = 'Total Hours';
        document.getElementById('mainInputVal').value = 3;
    } else {
        document.getElementById('inputLabelText').innerText = 'Hours';
        document.getElementById('outputLabelText').innerText = 'Decimal Days';
        document.getElementById('mainInputVal').value = 72;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'daysToHr' ? 'hrToDays' : 'daysToHr');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'daysToHr') {
        const totalHours = val * 24;
        const totalMinutes = val * 1440;
        const totalWeeks = val / 7;

        const roundedHours = (Math.round(totalHours * 100) / 100);
        const roundedWeeks = (Math.round(totalWeeks * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedHours;
        document.getElementById('res1Label').innerText = 'Total Hours';
        document.getElementById('resHoursVal').innerText = roundedHours.toLocaleString() + ' hrs';
        
        document.getElementById('res2Label').innerText = 'Total Minutes';
        document.getElementById('resMinutesVal').innerText = Math.round(totalMinutes).toLocaleString() + 'm';
        
        document.getElementById('res3Label').innerText = 'Weeks';
        document.getElementById('resWeeksVal').innerText = roundedWeeks + ' wks';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Days &times; 24 = ${roundedHours.toLocaleString()} Hours</strong>`;
    } else {
        const decimalDays = val / 24;
        const totalMinutes = val * 60;
        const totalWeeks = val / 168;

        const roundedDays = (Math.round(decimalDays * 10000) / 10000);
        const roundedWeeks = (Math.round(totalWeeks * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedDays;
        document.getElementById('res1Label').innerText = 'Decimal Days';
        document.getElementById('resHoursVal').innerText = roundedDays + ' days';
        
        document.getElementById('res2Label').innerText = 'Total Minutes';
        document.getElementById('resMinutesVal').innerText = Math.round(totalMinutes).toLocaleString() + 'm';
        
        document.getElementById('res3Label').innerText = 'Weeks';
        document.getElementById('resWeeksVal').innerText = roundedWeeks + ' wks';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Hours &divide; 24 = ${roundedDays} Days</strong>`;
    }
}

function setDays(d) {
    setDirection('daysToHr');
    document.getElementById('mainInputVal').value = d;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
