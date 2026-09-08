@extends('layouts.app', [
    'title' => 'Minutes to Hours Converter - Fast Decimal & Hours:Minutes Calculator',
    'meta_description' => 'Instantly convert minutes to decimal hours, hours & minutes format, and fractional hours with live step-by-step formula and conversion reference tables.',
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
        <span class="pill">Minutes to Hours Converter</span>
    </nav>

    <h1>Minutes to Hours Converter</h1>
    <p class="tool-intro">
        Convert minutes to decimal hours, standard hours and minutes (H:MM), and seconds. Ideal for payroll timesheets, billing, study tracking, and sports timers.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabMinToHr" onclick="setDirection('minToHr')">
                <i class="fas fa-arrow-right"></i> Minutes to Hours
            </button>
            <button class="tool-tab-btn" id="tabHrToMin" onclick="setDirection('hrToMin')">
                <i class="fas fa-arrow-left"></i> Hours to Minutes
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Minutes</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="90" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Decimal Hours</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="1.5" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Decimal Hours</div>
                    <div class="r-val" id="resDecimalVal">1.5 hrs</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Hours & Minutes</div>
                    <div class="r-val" id="resTimeFormat">1h 30m</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Total Seconds</div>
                    <div class="r-val" id="resSecondsVal">5,400s</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>90 Minutes &divide; 60 = 1.5 Hours</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Minutes:</span>
                <button type="button" class="quick-time-btn" onclick="setMinutes(15)">15 Min (0.25h)</button>
                <button type="button" class="quick-time-btn" onclick="setMinutes(30)">30 Min (0.5h)</button>
                <button type="button" class="quick-time-btn" onclick="setMinutes(45)">45 Min (0.75h)</button>
                <button type="button" class="quick-time-btn" onclick="setMinutes(60)">60 Min (1h)</button>
                <button type="button" class="quick-time-btn" onclick="setMinutes(90)">90 Min (1.5h)</button>
                <button type="button" class="quick-time-btn" onclick="setMinutes(120)">120 Min (2h)</button>
                <button type="button" class="quick-time-btn" onclick="setMinutes(240)">240 Min (4h)</button>
                <button type="button" class="quick-time-btn" onclick="setMinutes(480)">480 Min (8h Workday)</button>
            </div>
        </div>
    </div>

    <!-- Minutes to Hours Conversion Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Minutes to Hours Conversion Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick payroll and timesheet reference table for converting minutes to decimal hours:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Minutes</th>
                        <th>Decimal Hours</th>
                        <th>Hours &amp; Minutes</th>
                        <th>Fraction of Hour</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>5 Minutes</td><td>0.0833 hrs</td><td>0h 05m</td><td>1/12 hour</td></tr>
                    <tr><td>10 Minutes</td><td>0.1667 hrs</td><td>0h 10m</td><td>1/6 hour</td></tr>
                    <tr><td>15 Minutes</td><td>0.2500 hrs</td><td>0h 15m</td><td>1/4 hour</td></tr>
                    <tr><td>20 Minutes</td><td>0.3333 hrs</td><td>0h 20m</td><td>1/3 hour</td></tr>
                    <tr><td>30 Minutes</td><td>0.5000 hrs</td><td>0h 30m</td><td>1/2 hour</td></tr>
                    <tr><td>45 Minutes</td><td>0.7500 hrs</td><td>0h 45m</td><td>3/4 hour</td></tr>
                    <tr><td>60 Minutes</td><td>1.0000 hrs</td><td>1h 00m</td><td>1 hour</td></tr>
                    <tr><td>75 Minutes</td><td>1.2500 hrs</td><td>1h 15m</td><td>1 1/4 hours</td></tr>
                    <tr><td>90 Minutes</td><td>1.5000 hrs</td><td>1h 30m</td><td>1 1/2 hours</td></tr>
                    <tr><td>120 Minutes</td><td>2.0000 hrs</td><td>2h 00m</td><td>2 hours</td></tr>
                    <tr><td>180 Minutes</td><td>3.0000 hrs</td><td>3h 00m</td><td>3 hours</td></tr>
                    <tr><td>240 Minutes</td><td>4.0000 hrs</td><td>4h 00m</td><td>4 hours</td></tr>
                    <tr><td>480 Minutes</td><td>8.0000 hrs</td><td>8h 00m</td><td>8 hours (Standard Workday)</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'minToHr';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabMinToHr').classList.toggle('active', dir === 'minToHr');
    document.getElementById('tabHrToMin').classList.toggle('active', dir === 'hrToMin');

    if (dir === 'minToHr') {
        document.getElementById('inputLabelText').innerText = 'Minutes';
        document.getElementById('outputLabelText').innerText = 'Decimal Hours';
        document.getElementById('mainInputVal').value = 90;
    } else {
        document.getElementById('inputLabelText').innerText = 'Hours';
        document.getElementById('outputLabelText').innerText = 'Total Minutes';
        document.getElementById('mainInputVal').value = 1.5;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'minToHr' ? 'hrToMin' : 'minToHr');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'minToHr') {
        const decimalHrs = val / 60;
        const totalSec = Math.round(val * 60);

        const h = Math.floor(val / 60);
        const m = Math.round(val % 60);

        const roundedDec = (Math.round(decimalHrs * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedDec;
        document.getElementById('res1Label').innerText = 'Decimal Hours';
        document.getElementById('resDecimalVal').innerText = roundedDec + ' hrs';
        
        document.getElementById('res2Label').innerText = 'Hours & Minutes';
        document.getElementById('resTimeFormat').innerText = h + 'h ' + (m < 10 ? '0' + m : m) + 'm';
        
        document.getElementById('res3Label').innerText = 'Total Seconds';
        document.getElementById('resSecondsVal').innerText = totalSec.toLocaleString() + 's';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Minutes &divide; 60 = ${roundedDec} Hours</strong>`;
    } else {
        const totalMinutes = val * 60;
        const totalSec = Math.round(val * 3600);

        const h = Math.floor(val);
        const m = Math.round((val - h) * 60);

        const roundedMin = (Math.round(totalMinutes * 100) / 100);

        document.getElementById('mainOutputVal').value = roundedMin;
        document.getElementById('res1Label').innerText = 'Total Minutes';
        document.getElementById('resDecimalVal').innerText = roundedMin + ' mins';
        
        document.getElementById('res2Label').innerText = 'Hours & Minutes';
        document.getElementById('resTimeFormat').innerText = h + 'h ' + (m < 10 ? '0' + m : m) + 'm';
        
        document.getElementById('res3Label').innerText = 'Total Seconds';
        document.getElementById('resSecondsVal').innerText = totalSec.toLocaleString() + 's';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val} Hours &times; 60 = ${roundedMin} Minutes</strong>`;
    }
}

function setMinutes(m) {
    setDirection('minToHr');
    document.getElementById('mainInputVal').value = m;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
