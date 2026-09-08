@extends('layouts.app', [
    'title' => 'Bytes to Bits Converter - Fast B to b Conversion',
    'meta_description' => 'Instantly convert Bytes (B) to Bits (b), Nibbles, Kilobits (Kb), and Kilobytes (KB) with step formulas, architecture presets, and data charts.',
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
    font-size: 24px;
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
        <span class="pill">Bytes to Bits Converter</span>
    </nav>

    <h1>Bytes to Bits Converter</h1>
    <p class="tool-intro">
        Convert Bytes (B) to Bits (b), Nibbles, Kilobits (Kb), and Kilobytes (KB) with architecture presets, step formulas, and reference tables.
    </p>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <button class="tool-tab-btn active" id="tabBytesToBits" onclick="setDirection('bytesToBits')">
                <i class="fas fa-arrow-right"></i> Bytes to Bits
            </button>
            <button class="tool-tab-btn" id="tabBitsToBytes" onclick="setDirection('bitsToBytes')">
                <i class="fas fa-arrow-left"></i> Bits to Bytes
            </button>
        </div>

        <div class="tool-converter-body">
            <div class="converter-grid">
                <div class="input-group">
                    <label class="input-label" id="inputLabelText" for="mainInputVal">Bytes (B)</label>
                    <input type="number" step="any" min="0" id="mainInputVal" class="number-input" value="8" oninput="calculate()">
                </div>

                <div class="swap-btn-wrap">
                    <button type="button" class="swap-btn" title="Swap Direction" onclick="toggleDirection()">
                        <i class="fas fa-arrow-right-arrow-left"></i>
                    </button>
                </div>

                <div class="input-group">
                    <label class="input-label" id="outputLabelText">Bits (b)</label>
                    <input type="text" id="mainOutputVal" class="number-input" readonly value="64 bits" style="background: #f8fafc; color: var(--tool-blue);">
                </div>
            </div>

            <!-- Multi-Format Breakdown Grid -->
            <div class="results-display-grid">
                <div class="result-card-mini primary">
                    <div class="r-label" id="res1Label">Bits (b)</div>
                    <div class="r-val" id="resBitsVal">64 bits</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res2Label">Nibbles (4-bit)</div>
                    <div class="r-val" id="resNibblesVal">16 nibbles</div>
                </div>
                <div class="result-card-mini">
                    <div class="r-label" id="res3Label">Kilobits (Kb)</div>
                    <div class="r-val" id="resKbVal">0.064 Kb</div>
                </div>
            </div>

            <!-- Formula Banner -->
            <div class="formula-banner">
                <i class="fas fa-calculator" style="color: var(--tool-blue); font-size: 16px;"></i>
                <span id="formulaText">Formula: <strong>8 Bytes &times; 8 = 64 bits</strong></span>
            </div>

            <!-- Quick Presets -->
            <div class="quick-times">
                <span style="font-size: 12px; font-weight: 700; color: #64748b; margin-right: 4px; display: flex; align-items: center;">Common Byte Sizes:</span>
                <button type="button" class="quick-time-btn" onclick="setBytes(1)">1 Byte (8 bits / ASCII)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(2)">2 Bytes (16 bits / Unicode)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(4)">4 Bytes (32 bits / IPv4 / Float)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(8)">8 Bytes (64 bits / CPU Reg / Double)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(16)">16 Bytes (128 bits / IPv6 & AES)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(32)">32 Bytes (256 bits / SHA-256)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(64)">64 Bytes (512 bits / Cache line)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(128)">128 Bytes (1,024 bits / RSA-1024)</button>
                <button type="button" class="quick-time-btn" onclick="setBytes(256)">256 Bytes (2,048 bits / TLS Cert)</button>
            </div>
        </div>
    </div>

    <!-- Conversion Reference Table -->
    <div style="background: #ffffff; border: 1px solid var(--tool-border); border-radius: 16px; padding: 28px; margin-bottom: 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <h2 style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 0 0 8px; font-family: 'Outfit', sans-serif;">
            <i class="fas fa-table" style="color: #2563eb; margin-right: 6px;"></i> Bytes to Bits Reference Chart
        </h2>
        <p style="font-size: 13.5px; color: #64748b; margin: 0 0 16px;">Quick look-up table showing Bytes converted into Bits, Nibbles, and typical computing contexts:</p>

        <div style="overflow-x: auto;">
            <table class="time-table">
                <thead>
                    <tr>
                        <th>Bytes (B)</th>
                        <th>Bits (b)</th>
                        <th>Nibbles (4-bit)</th>
                        <th>Kilobits (Kb)</th>
                        <th>Computing Application / Architecture</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>0.125 Bytes</td><td>1 bit</td><td>0.25 nibble</td><td>0.001 Kb</td><td>Single binary switch (True/False)</td></tr>
                    <tr><td>0.5 Bytes</td><td>4 bits</td><td>1 nibble</td><td>0.004 Kb</td><td>Single Hexadecimal digit (0-F)</td></tr>
                    <tr><td>1 Byte</td><td>8 bits</td><td>2 nibbles</td><td>0.008 Kb</td><td>Single character in standard ASCII / UTF-8</td></tr>
                    <tr><td>2 Bytes</td><td>16 bits</td><td>4 nibbles</td><td>0.016 Kb</td><td>Short Integer / UTF-16 BMP character</td></tr>
                    <tr><td>4 Bytes</td><td>32 bits</td><td>8 nibbles</td><td>0.032 Kb</td><td>Standard Integer / IPv4 Address / Single Float</td></tr>
                    <tr><td>8 Bytes</td><td>64 bits</td><td>16 nibbles</td><td>0.064 Kb</td><td>64-bit Memory pointer / Long Int / Double Float</td></tr>
                    <tr><td>16 Bytes</td><td>128 bits</td><td>32 nibbles</td><td>0.128 Kb</td><td>IPv6 Address / AES-128 Encryption block</td></tr>
                    <tr><td>32 Bytes</td><td>256 bits</td><td>64 nibbles</td><td>0.256 Kb</td><td>SHA-256 Hash Digest / Crypto Wallet Key</td></tr>
                    <tr><td>64 Bytes</td><td>512 bits</td><td>128 nibbles</td><td>0.512 Kb</td><td>Standard CPU Cache Line / SHA-512 Hash</td></tr>
                    <tr><td>128 Bytes</td><td>1,024 bits</td><td>256 nibbles</td><td>1.024 Kb</td><td>RSA-1024 Encryption Key</td></tr>
                    <tr><td>256 Bytes</td><td>2,048 bits</td><td>512 nibbles</td><td>2.048 Kb</td><td>Standard RSA-2048 HTTPS Certificate</td></tr>
                    <tr><td>512 Bytes</td><td>4,096 bits</td><td>1,024 nibbles</td><td>4.096 Kb</td><td>High-Security RSA-4096 / Legacy Disk Sector</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentDir = 'bytesToBits';

function setDirection(dir) {
    currentDir = dir;
    document.getElementById('tabBytesToBits').classList.toggle('active', dir === 'bytesToBits');
    document.getElementById('tabBitsToBytes').classList.toggle('active', dir === 'bitsToBytes');

    if (dir === 'bytesToBits') {
        document.getElementById('inputLabelText').innerText = 'Bytes (B)';
        document.getElementById('outputLabelText').innerText = 'Bits (b)';
        document.getElementById('mainInputVal').value = 8;
    } else {
        document.getElementById('inputLabelText').innerText = 'Bits (b)';
        document.getElementById('outputLabelText').innerText = 'Bytes (B)';
        document.getElementById('mainInputVal').value = 64;
    }

    calculate();
}

function toggleDirection() {
    setDirection(currentDir === 'bytesToBits' ? 'bitsToBytes' : 'bytesToBits');
}

function calculate() {
    const val = parseFloat(document.getElementById('mainInputVal').value) || 0;

    if (currentDir === 'bytesToBits') {
        const bits = val * 8;
        const nibbles = val * 2;
        const kb = (val * 8) / 1000;

        const roundedBits = (Math.round(bits * 10000) / 10000);
        const roundedKb = (Math.round(kb * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedBits.toLocaleString() + ' bits';
        document.getElementById('res1Label').innerText = 'Bits (b)';
        document.getElementById('resBitsVal').innerText = roundedBits.toLocaleString() + ' bits';
        
        document.getElementById('res2Label').innerText = 'Nibbles (4-bit)';
        document.getElementById('resNibblesVal').innerText = (Math.round(nibbles * 100) / 100).toLocaleString() + ' nibbles';
        
        document.getElementById('res3Label').innerText = 'Kilobits (Kb)';
        document.getElementById('resKbVal').innerText = roundedKb.toLocaleString() + ' Kb';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val.toLocaleString()} Bytes &times; 8 = ${roundedBits.toLocaleString()} bits</strong>`;
    } else {
        const bytes = val / 8;
        const nibbles = val / 4;
        const kb = val / 1000;

        const roundedBytes = (Math.round(bytes * 10000) / 10000);
        const roundedKb = (Math.round(kb * 10000) / 10000);

        document.getElementById('mainOutputVal').value = roundedBytes.toLocaleString() + ' Bytes';
        document.getElementById('res1Label').innerText = 'Bytes (B)';
        document.getElementById('resBitsVal').innerText = roundedBytes.toLocaleString() + ' Bytes';
        
        document.getElementById('res2Label').innerText = 'Nibbles (4-bit)';
        document.getElementById('resNibblesVal').innerText = (Math.round(nibbles * 100) / 100).toLocaleString() + ' nibbles';
        
        document.getElementById('res3Label').innerText = 'Kilobits (Kb)';
        document.getElementById('resKbVal').innerText = roundedKb.toLocaleString() + ' Kb';

        document.getElementById('formulaText').innerHTML = `Formula: <strong>${val.toLocaleString()} bits &divide; 8 = ${roundedBytes.toLocaleString()} Bytes</strong>`;
    }
}

function setBytes(b) {
    setDirection('bytesToBits');
    document.getElementById('mainInputVal').value = b;
    calculate();
}

document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>
@endsection
