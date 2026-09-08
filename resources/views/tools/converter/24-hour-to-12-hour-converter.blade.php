@extends('layouts.app', [
    'title' => '24 Hour to 12 Hour Converter - Convert Military Time to AM/PM Fast',
    'meta_description' => 'Quickly convert 24-hour military time to 12-hour AM/PM standard clock format with real-time calculations, quick time presets, and conversion charts.',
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
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.time-input-row {
    display: flex;
    gap: 10px;
}

.time-select, .time-input {
    width: 100%;
    padding: 12px 14px;
    border: 1.5px solid var(--tool-border);
    border-radius: 10px;
    font-size: 16px;
    font-weight: 700;
    color: var(--tool-text-dark);
    background: #ffffff;
    outline: none;
    transition: all 0.15s ease;
    font-family: inherit;
}

.time-select:focus, .time-input:focus {
    border-color: var(--tool-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}

.ampm-toggle {
    display: flex;
    border: 1.5px solid var(--tool-border);
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
}

.ampm-btn {
    padding: 12px 16px;
    border: none;
    background: #f8fafc;
    font-size: 14px;
    font-weight: 800;
    color: #64748b;
    cursor: pointer;
    transition: all 0.15s ease;
}

.ampm-btn.active {
    background: var(--tool-blue);
    color: #ffffff;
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

.result-card {
    background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
    border: 1.5px solid #bfdbfe;
    border-radius: 14px;
    padding: 24px;
    text-align: center;
    margin-top: 28px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.result-label {
    font-size: 12.5px;
    font-weight: 700;
    color: #1e40af;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.result-value {
    font-size: 42px;
    font-weight: 900;
    color: #0f172a;
    font-family: 'Outfit', sans-serif;
    letter-spacing: -0.03em;
    line-height: 1;
}

.result-desc {
    font-size: 13.5px;
    color: #475569;
    font-weight: 600;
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
        <span class="pill">24 Hour to 12 Hour Converter</span>
    </nav>

    <h1>24 Hour to 12 Hour Converter</h1>
    <p class="tool-intro">
        Convert 24-hour military time format to standard 12-hour clock time (with AM & PM markers) with live calculation, quick presets, and reference conversion tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tab24to12" onclick="setMode('24to12')">
                <i class="fas fa-stopwatch"></i> 24-Hour to 12-Hour
            </button>
            <button class="tool-tab-btn" id="tab12to24" onclick="setMode('12to24')">
                <i class="fas fa-clock"></i> 12-Hour to 24-Hour
            </button>
        </div>

        <div class="tool-converter-body">
            <!-- Mode: 24 to 12 -->
            <div id="mode24to12">
                <div class="converter-grid">
                    <div class="input-group">
                        <label class="input-label" for="hour24">24-Hour Military Time</label>
                        <div class="time-input-row">
                            <select id="hour24" class="time-select" onchange="convert24to12()">
                                @for ($i = 0; $i < 24; $i++)
                                    <option value="{{ $i }}" {{ $i == 17 ? 'selected' : '' }}>{{ sprintf('%02d:00 (%d hrs)', $i, $i * 100) }}</option>
                                @endfor
                            </select>
                            <span style="display: flex; align-items: center; font-size: 20px; font-weight: 800; color: #94a3b8;">:</span>
                            <select id="min24" class="time-select" onchange="convert24to12()">
                                @for ($i = 0; $i < 60; $i += 5)
                                    <option value="{{ $i }}" {{ $i == 45 ? 'selected' : '' }}>{{ sprintf('%02d', $i) }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="swap-btn-wrap">
                        <button type="button" class="swap-btn" title="Switch Conversion Direction" onclick="setMode('12to24')">
                            <i class="fas fa-arrow-right-arrow-left"></i>
                        </button>
                    </div>

                    <div class="input-group">
                        <label class="input-label">12-Hour Standard Time</label>
                        <input type="text" id="preview12" class="time-input" readonly value="05:45 PM" style="background: #f8fafc; font-size: 20px; text-align: center; color: #2563eb;">
                    </div>
                </div>
            </div>

            <!-- Mode: 12 to 24 -->
            <div id="mode12to24" style="display: none;">
                <div class="converter-grid">
                    <div class="input-group">
                        <label class="input-label" for="hour12">12-Hour Time (Standard)</label>
                        <div class="time-input-row">
                            <select id="hour12" class="time-select" onchange="convert12to24()">
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $i == 5 ? 'selected' : '' }}>{{ sprintf('%02d', $i) }}</option>
                                @endfor
                            </select>
                            <span style="display: flex; align-items: center; font-size: 20px; font-weight: 800; color: #94a3b8;">:</span>
                            <select id="min12" class="time-select" onchange="convert12to24()">
                                @for ($i = 0; $i < 60; $i += 5)
                                    <option value="{{ $i }}" {{ $i == 45 ? 'selected' : '' }}>{{ sprintf('%02d', $i) }}</option>
                                @endfor
                            </select>
                            <div class="ampm-toggle">
                                <button type="button" class="ampm-btn" id="btnAM" onclick="setAMPM('AM')">AM</button>
                                <button type="button" class="ampm-btn active" id="btnPM" onclick="setAMPM('PM')">PM</button>
                            </div>
                        </div>
                    </div>

                    <div class="swap-btn-wrap">
                        <button type="button" class="swap-btn" title="Switch Conversion Direction" onclick="setMode('24to12')">
                            <i class="fas fa-arrow-right-arrow-left"></i>
                        </button>
                    </div>

                    <div class="input-group">
                        <label class="input-label">24-Hour Time (Military)</label>
                        <input type="text" id="preview24" class="time-input" readonly value="17:45" style="background: #f8fafc; font-size: 20px; text-align: center; color: #2563eb;">
                    </div>
                </div>
            </div>

            <!-- Main Live Result Card -->
            <div class="result-card">
                <span class="result-label" id="resultCardLabel">Converted 12-Hour Time</span>
                <div class="result-value" id="mainResultDisplay">05:45 PM</div>
                <div class="result-desc" id="mainResultSubtext">Five forty-five in the afternoon (1745 Hours)</div>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Quick Presets:</span>
                <button type="button" class="quick-time-btn" onclick="preset24(0, 0)">00:00 (Midnight)</button>
                <button type="button" class="quick-time-btn" onclick="preset24(8, 0)">08:00 (Morning)</button>
                <button type="button" class="quick-time-btn" onclick="preset24(12, 0)">12:00 (Noon)</button>
                <button type="button" class="quick-time-btn" onclick="preset24(15, 30)">15:30 (Afternoon)</button>
                <button type="button" class="quick-time-btn" onclick="preset24(18, 0)">18:00 (Evening)</button>
                <button type="button" class="quick-time-btn" onclick="preset24(20, 15)">20:15 (Night)</button>
                <button type="button" class="quick-time-btn" onclick="preset24(23, 59)">23:59 (Late Night)</button>
            </div>
        </div>
    </div>

    <!-- Reference Chart -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> 24-Hour to 12-Hour Conversion Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Direct look-up chart from 24-hour military clock to 12-hour standard AM/PM time:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>24-Hour Time</th>
                        <th>Military Format</th>
                        <th>12-Hour Standard Time</th>
                        <th>Period of Day</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>00:00</td><td>0000 hrs</td><td>12:00 AM</td><td>Midnight</td></tr>
                    <tr><td>01:00</td><td>0100 hrs</td><td>01:00 AM</td><td>Early Morning</td></tr>
                    <tr><td>02:00</td><td>0200 hrs</td><td>02:00 AM</td><td>Early Morning</td></tr>
                    <tr><td>03:00</td><td>0300 hrs</td><td>03:00 AM</td><td>Early Morning</td></tr>
                    <tr><td>04:00</td><td>0400 hrs</td><td>04:00 AM</td><td>Early Morning</td></tr>
                    <tr><td>05:00</td><td>0500 hrs</td><td>05:00 AM</td><td>Early Morning</td></tr>
                    <tr><td>06:00</td><td>0600 hrs</td><td>06:00 AM</td><td>Morning</td></tr>
                    <tr><td>07:00</td><td>0700 hrs</td><td>07:00 AM</td><td>Morning</td></tr>
                    <tr><td>08:00</td><td>0800 hrs</td><td>08:00 AM</td><td>Morning</td></tr>
                    <tr><td>09:00</td><td>0900 hrs</td><td>09:00 AM</td><td>Morning</td></tr>
                    <tr><td>10:00</td><td>1000 hrs</td><td>10:00 AM</td><td>Late Morning</td></tr>
                    <tr><td>11:00</td><td>1100 hrs</td><td>11:00 AM</td><td>Late Morning</td></tr>
                    <tr><td>12:00</td><td>1200 hrs</td><td>12:00 PM</td><td>Noon / Midday</td></tr>
                    <tr><td>13:00</td><td>1300 hrs</td><td>01:00 PM</td><td>Early Afternoon</td></tr>
                    <tr><td>14:00</td><td>1400 hrs</td><td>02:00 PM</td><td>Early Afternoon</td></tr>
                    <tr><td>15:00</td><td>1500 hrs</td><td>03:00 PM</td><td>Afternoon</td></tr>
                    <tr><td>16:00</td><td>1600 hrs</td><td>04:00 PM</td><td>Late Afternoon</td></tr>
                    <tr><td>17:00</td><td>1700 hrs</td><td>05:00 PM</td><td>Late Afternoon</td></tr>
                    <tr><td>18:00</td><td>1800 hrs</td><td>06:00 PM</td><td>Evening</td></tr>
                    <tr><td>19:00</td><td>1900 hrs</td><td>07:00 PM</td><td>Evening</td></tr>
                    <tr><td>20:00</td><td>2000 hrs</td><td>08:00 PM</td><td>Night</td></tr>
                    <tr><td>21:00</td><td>2100 hrs</td><td>09:00 PM</td><td>Night</td></tr>
                    <tr><td>22:00</td><td>2200 hrs</td><td>10:00 PM</td><td>Late Night</td></tr>
                    <tr><td>23:00</td><td>2300 hrs</td><td>11:00 PM</td><td>Late Night</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentMode = '24to12';
let currentAMPM = 'PM';

function setMode(mode) {
    currentMode = mode;
    document.getElementById('tab24to12').classList.toggle('active', mode === '24to12');
    document.getElementById('tab12to24').classList.toggle('active', mode === '12to24');

    document.getElementById('mode24to12').style.display = (mode === '24to12') ? 'block' : 'none';
    document.getElementById('mode12to24').style.display = (mode === '12to24') ? 'block' : 'none';

    if (mode === '24to12') {
        convert24to12();
    } else {
        convert12to24();
    }
}

function setAMPM(ampm) {
    currentAMPM = ampm;
    document.getElementById('btnAM').classList.toggle('active', ampm === 'AM');
    document.getElementById('btnPM').classList.toggle('active', ampm === 'PM');
    convert12to24();
}

function convert24to12() {
    const h24 = parseInt(document.getElementById('hour24').value, 10);
    const m = parseInt(document.getElementById('min24').value, 10);
    const mm = m < 10 ? '0' + m : m;

    let ampm = 'AM';
    let h12 = h24;

    if (h24 >= 12) {
        ampm = 'PM';
        if (h24 > 12) h12 = h24 - 12;
    } else if (h24 === 0) {
        h12 = 12;
    }

    const hh12 = h12 < 10 ? '0' + h12 : h12;
    const hh24Formatted = (h24 < 10 ? '0' + h24 : h24) + '' + mm + ' Hours';
    const formatted = hh12 + ':' + mm + ' ' + ampm;

    document.getElementById('preview12').value = formatted;
    document.getElementById('resultCardLabel').innerText = 'Converted 12-Hour Standard Time';
    document.getElementById('mainResultDisplay').innerText = formatted;
    document.getElementById('mainResultSubtext').innerText = 'Standard notation with ' + ampm + ' (Military: ' + hh24Formatted + ')';
}

function convert12to24() {
    const h = parseInt(document.getElementById('hour12').value, 10);
    const m = parseInt(document.getElementById('min12').value, 10);
    const mm = m < 10 ? '0' + m : m;

    let h24 = h;
    if (currentAMPM === 'AM') {
        if (h === 12) h24 = 0;
    } else {
        if (h !== 12) h24 = h + 12;
    }

    const hh24 = h24 < 10 ? '0' + h24 : h24;
    const formatted = hh24 + ':' + mm;
    const military = hh24 + '' + mm + ' Hours';

    document.getElementById('preview24').value = formatted;
    document.getElementById('resultCardLabel').innerText = 'Converted 24-Hour Military Time';
    document.getElementById('mainResultDisplay').innerText = formatted;
    document.getElementById('mainResultSubtext').innerText = (currentAMPM === 'AM' ? 'Morning / Night' : 'Afternoon / Evening') + ' (Military Time: ' + military + ')';
}

function preset24(h, m) {
    setMode('24to12');
    document.getElementById('hour24').value = h;
    
    // Ensure minute option exists
    const minSelect = document.getElementById('min24');
    let optionFound = false;
    for (let i = 0; i < minSelect.options.length; i++) {
        if (parseInt(minSelect.options[i].value, 10) === m) {
            minSelect.selectedIndex = i;
            optionFound = true;
            break;
        }
    }
    if (!optionFound) {
        const opt = document.createElement('option');
        opt.value = m;
        opt.text = (m < 10 ? '0' + m : m);
        minSelect.add(opt);
        minSelect.value = m;
    }

    convert24to12();
}

// Initial calculation on load
document.addEventListener('DOMContentLoaded', function() {
    convert24to12();
});
</script>
@endsection
