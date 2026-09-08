@extends('layouts.app', ['title' => 'Unit Converter - All-in-One Multi-Unit Measurement Converter', 'platforms' => $platforms])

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

.tool-steps-list {
    margin: 0 0 28px 0;
    padding-left: 20px;
    color: #475569;
    font-size: 14px;
    line-height: 1.6;
}

.tool-steps-list li {
    margin-bottom: 6px;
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

.unit-cat-tab {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 14px;
    background: transparent;
    border: 0;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    color: var(--tool-text-muted);
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.unit-cat-tab:hover {
    color: var(--tool-blue);
    background: rgba(255, 255, 255, 0.5);
}

.unit-cat-tab.active {
    background: #ffffff;
    color: var(--tool-blue);
    box-shadow: 0 -2px 6px rgba(0,0,0,0.02);
}

.tool-converter-body {
    padding: 28px 24px;
}

.unit-grid-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}

.unit-box {
    background: var(--tool-bg-light);
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.unit-box-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--tool-text-muted);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.unit-input-field {
    width: 100%;
    box-sizing: border-box;
    padding: 14px 16px;
    font-size: 20px;
    font-weight: 700;
    color: var(--tool-text-dark);
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 10px;
    outline: none;
    transition: all 0.15s ease;
}

.unit-input-field:focus {
    border-color: var(--tool-blue);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
}

.unit-select-field {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    font-size: 14px;
    font-weight: 600;
    color: var(--tool-text-dark);
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 10px;
    outline: none;
    cursor: pointer;
}

.unit-select-field:focus {
    border-color: var(--tool-blue);
}

.unit-swap-row {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: -10px 0 14px;
}

.unit-swap-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ffffff;
    border: 1px solid var(--tool-border);
    color: var(--tool-blue);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

.unit-swap-btn:hover {
    background: var(--tool-blue);
    color: #ffffff;
    transform: rotate(180deg);
}

.unit-quick-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 8px;
}

.unit-chip {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    background: #ffffff;
    border: 1px solid var(--tool-border);
    color: var(--tool-text-dark);
    cursor: pointer;
    transition: all 0.15s ease;
}

.unit-chip:hover {
    border-color: var(--tool-blue);
    color: var(--tool-blue);
}

.unit-result-summary {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 12px;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 20px;
}

.unit-result-text {
    font-size: 18px;
    font-weight: 700;
    color: #1e3a8a;
}

.unit-formula-text {
    font-size: 12.5px;
    color: #3b82f6;
    margin-top: 2px;
}

.tool-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid var(--tool-border);
}

.tool-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    border: 0;
    transition: all 0.15s ease;
}

.tool-btn-copy {
    background: var(--tool-blue);
    color: #ffffff;
}

.tool-btn-copy:hover {
    background: var(--tool-blue-hover);
}

.tool-btn-clear {
    background: #f1f5f9;
    color: #475569;
}

.tool-btn-clear:hover {
    background: #e2e8f0;
    color: #0f172a;
}

/* Article / Educational section */
.tool-article {
    border-top: 1px solid var(--tool-border);
    padding-top: 36px;
    line-height: 1.7;
    color: #334155;
}

.tool-article h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 24px;
    font-weight: 700;
    color: var(--tool-text-dark);
    margin: 32px 0 14px 0;
}

.tool-article h3 {
    font-size: 18px;
    font-weight: 700;
    color: var(--tool-text-dark);
    margin: 24px 0 10px 0;
}

.tool-article p {
    margin-bottom: 16px;
}

.tool-callout {
    border-radius: 10px;
    padding: 16px 20px;
    margin: 20px 0;
    font-size: 14px;
}

.tool-callout-blue {
    background: #eff6ff;
    border-left: 4px solid var(--tool-blue);
    color: #1e40af;
}

.unit-table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
    font-size: 13.5px;
}

.unit-table th, .unit-table td {
    padding: 12px 14px;
    border: 1px solid var(--tool-border);
    text-align: left;
}

.unit-table th {
    background: #f8fafc;
    font-weight: 700;
    color: var(--tool-text-dark);
}

@media (max-width: 640px) {
    .unit-grid-layout { grid-template-columns: 1fr; }
    .tool-page h1 { font-size: 26px; }
}
</style>

<div class="tool-page">
    <h1>All-in-One Unit Converter</h1>

    <p class="tool-intro">
        Convert measurement units across <strong>Length, Weight, Temperature, Area, Volume, Speed, Time, Pressure, and Digital Storage</strong> with instant precision. All conversions run 100% client-side directly in your browser.
    </p>

    <ul class="tool-steps-list">
        <li>Select a unit category from the top tabs (Length, Weight, Temp, etc.).</li>
        <li>Enter your value in either box — conversions recalculate instantly in real-time.</li>
        <li>Switch units using the dropdowns or click the swap button (⇄) to invert.</li>
    </ul>

    <div class="tool-converter-card">
        <!-- Category Tabs -->
        <div class="tool-tabs" id="categoryTabs">
            <button type="button" class="unit-cat-tab active" data-cat="length"><i class="fas fa-ruler"></i> Length</button>
            <button type="button" class="unit-cat-tab" data-cat="weight"><i class="fas fa-weight-hanging"></i> Weight / Mass</button>
            <button type="button" class="unit-cat-tab" data-cat="temperature"><i class="fas fa-temperature-high"></i> Temperature</button>
            <button type="button" class="unit-cat-tab" data-cat="area"><i class="fas fa-vector-square"></i> Area</button>
            <button type="button" class="unit-cat-tab" data-cat="volume"><i class="fas fa-cube"></i> Volume</button>
            <button type="button" class="unit-cat-tab" data-cat="speed"><i class="fas fa-gauge-high"></i> Speed</button>
            <button type="button" class="unit-cat-tab" data-cat="digital"><i class="fas fa-hard-drive"></i> Digital Storage</button>
            <button type="button" class="unit-cat-tab" data-cat="time"><i class="fas fa-clock"></i> Time</button>
            <button type="button" class="unit-cat-tab" data-cat="pressure"><i class="fas fa-compress"></i> Pressure</button>
        </div>

        <div class="tool-converter-body">
            <!-- Result Banner -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 Meter = 3.28084 Feet</div>
                    <div class="unit-formula-text" id="summarySub">Real-time bi-directional conversion</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Input / Output Converter Layout -->
            <div class="unit-grid-layout">
                <!-- From Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>From</span>
                        <span id="fromUnitCode">m</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="1" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field"></select>

                    <div class="unit-quick-chips" id="fromQuickChips"></div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To</span>
                        <span id="toUnitCode">ft</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="3.28084" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field"></select>

                    <div class="unit-quick-chips" id="toQuickChips"></div>
                </div>
            </div>

            <!-- Swap Button -->
            <div class="unit-swap-row">
                <button type="button" class="unit-swap-btn" id="swapUnitsBtn" title="Swap Units">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>

            <!-- Bottom Toolbar -->
            <div class="tool-toolbar">
                <div style="font-size: 12.5px; color: #64748b;">
                    <i class="fas fa-shield-halved" style="color: #10b981;"></i> 100% Client-side Calculation
                </div>
                <button type="button" class="tool-btn tool-btn-clear" id="resetInputsBtn">
                    <i class="fas fa-rotate-left"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Educational Guide -->
    <div class="tool-article">
        <h2>Comprehensive Unit Conversion Guide</h2>
        <p>
            Standardized measurements are the backbone of modern science, commerce, and engineering. Whether converting metric units (meters, grams, liters) to imperial units (feet, pounds, gallons) or calculating thermal metrics, having a reliable conversion tool ensures precision and prevents costly errors.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Pro Tip:</strong> All conversions use exact international standard conversion constants (e.g. 1 inch = exact 25.4 mm; 1 pound = exact 0.45359237 kg) ensuring maximum accuracy.
        </div>

        <h2>Supported Unit Families</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Base Unit</th>
                    <th>Supported Units</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Length</strong></td>
                    <td>Meter (m)</td>
                    <td>Kilometer, Meter, Centimeter, Millimeter, Micrometer, Nanometer, Mile, Yard, Foot, Inch, Nautical Mile</td>
                </tr>
                <tr>
                    <td><strong>Weight / Mass</strong></td>
                    <td>Gram (g)</td>
                    <td>Metric Ton, Kilogram, Gram, Milligram, Microgram, Imperial Ton, US Short Ton, Stone, Pound, Ounce</td>
                </tr>
                <tr>
                    <td><strong>Temperature</strong></td>
                    <td>Kelvin (K)</td>
                    <td>Celsius (°C), Fahrenheit (°F), Kelvin (K), Rankine (°R)</td>
                </tr>
                <tr>
                    <td><strong>Area</strong></td>
                    <td>Square Meter (m²)</td>
                    <td>Square Km, Square Meter, Square Cm, Square Mm, Hectare, Acre, Square Mile, Square Yard, Square Foot, Square Inch</td>
                </tr>
                <tr>
                    <td><strong>Volume</strong></td>
                    <td>Liter (L)</td>
                    <td>Cubic Meter, Liter, Milliliter, Gallon (US), Quart (US), Pint (US), Cup, Fluid Ounce (US), Tablespoon, Teaspoon, Cubic Foot, Cubic Inch</td>
                </tr>
                <tr>
                    <td><strong>Speed</strong></td>
                    <td>Meter / Second (m/s)</td>
                    <td>Meter/second, Kilometer/hour, Miles/hour (mph), Knot, Foot/second, Mach (speed of sound)</td>
                </tr>
                <tr>
                    <td><strong>Digital Storage</strong></td>
                    <td>Byte (B)</td>
                    <td>Bit, Byte, Kilobyte (KB), Megabyte (MB), Gigabyte (GB), Terabyte (TB), Petabyte (PB)</td>
                </tr>
            </tbody>
        </table>

        <h2>Why Accurate Unit Conversion Matters</h2>
        <p>
            History has documented numerous examples where miscommunication between imperial and metric units led to significant failures—such as the famous 1999 NASA Mars Climate Orbiter loss. Having automated, verified conversion algorithms eliminates manual calculation mistakes.
        </p>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const unitDefinitions = {
        length: {
            base: 'm',
            units: {
                km: { name: 'Kilometer (km)', toBase: x => x * 1000, fromBase: x => x / 1000 },
                m: { name: 'Meter (m)', toBase: x => x, fromBase: x => x },
                cm: { name: 'Centimeter (cm)', toBase: x => x / 100, fromBase: x => x * 100 },
                mm: { name: 'Millimeter (mm)', toBase: x => x / 1000, fromBase: x => x * 1000 },
                um: { name: 'Micrometer (µm)', toBase: x => x / 1e6, fromBase: x => x * 1e6 },
                nm: { name: 'Nanometer (nm)', toBase: x => x / 1e9, fromBase: x => x * 1e9 },
                mi: { name: 'Mile (mi)', toBase: x => x * 1609.344, fromBase: x => x / 1609.344 },
                yd: { name: 'Yard (yd)', toBase: x => x * 0.9144, fromBase: x => x / 0.9144 },
                ft: { name: 'Foot (ft)', toBase: x => x * 0.3048, fromBase: x => x / 0.3048 },
                in: { name: 'Inch (in)', toBase: x => x * 0.0254, fromBase: x => x / 0.0254 },
                nmi: { name: 'Nautical Mile (NM)', toBase: x => x * 1852, fromBase: x => x / 1852 }
            },
            defaultFrom: 'm',
            defaultTo: 'ft',
            quick: ['1', '5', '10', '50', '100']
        },
        weight: {
            base: 'kg',
            units: {
                tonne: { name: 'Metric Ton (t)', toBase: x => x * 1000, fromBase: x => x / 1000 },
                kg: { name: 'Kilogram (kg)', toBase: x => x, fromBase: x => x },
                g: { name: 'Gram (g)', toBase: x => x / 1000, fromBase: x => x * 1000 },
                mg: { name: 'Milligram (mg)', toBase: x => x / 1e6, fromBase: x => x * 1e6 },
                ug: { name: 'Microgram (µg)', toBase: x => x / 1e9, fromBase: x => x * 1e9 },
                uston: { name: 'US Short Ton (ton)', toBase: x => x * 907.18474, fromBase: x => x / 907.18474 },
                ukton: { name: 'Imperial Ton (long ton)', toBase: x => x * 1016.0469088, fromBase: x => x / 1016.0469088 },
                st: { name: 'Stone (st)', toBase: x => x * 6.35029318, fromBase: x => x / 6.35029318 },
                lb: { name: 'Pound (lb)', toBase: x => x * 0.45359237, fromBase: x => x / 0.45359237 },
                oz: { name: 'Ounce (oz)', toBase: x => x * 0.028349523125, fromBase: x => x / 0.028349523125 }
            },
            defaultFrom: 'kg',
            defaultTo: 'lb',
            quick: ['1', '5', '10', '70', '100']
        },
        temperature: {
            base: 'c',
            units: {
                c: { name: 'Celsius (°C)', toBase: x => x, fromBase: x => x },
                f: { name: 'Fahrenheit (°F)', toBase: x => (x - 32) * (5/9), fromBase: x => (x * 9/5) + 32 },
                k: { name: 'Kelvin (K)', toBase: x => x - 273.15, fromBase: x => x + 273.15 },
                r: { name: 'Rankine (°R)', toBase: x => (x - 491.67) * (5/9), fromBase: x => (x + 273.15) * (9/5) }
            },
            defaultFrom: 'c',
            defaultTo: 'f',
            quick: ['0', '20', '37', '100']
        },
        area: {
            base: 'sqm',
            units: {
                sqkm: { name: 'Square Kilometer (km²)', toBase: x => x * 1e6, fromBase: x => x / 1e6 },
                sqm: { name: 'Square Meter (m²)', toBase: x => x, fromBase: x => x },
                sqcm: { name: 'Square Centimeter (cm²)', toBase: x => x / 1e4, fromBase: x => x * 1e4 },
                sqmm: { name: 'Square Millimeter (mm²)', toBase: x => x / 1e6, fromBase: x => x * 1e6 },
                ha: { name: 'Hectare (ha)', toBase: x => x * 10000, fromBase: x => x / 10000 },
                acre: { name: 'Acre (ac)', toBase: x => x * 4046.8564224, fromBase: x => x / 4046.8564224 },
                sqmi: { name: 'Square Mile (mi²)', toBase: x => x * 2589988.110336, fromBase: x => x / 2589988.110336 },
                sqyd: { name: 'Square Yard (yd²)', toBase: x => x * 0.83612736, fromBase: x => x / 0.83612736 },
                sqft: { name: 'Square Foot (ft²)', toBase: x => x * 0.09290304, fromBase: x => x / 0.09290304 },
                sqin: { name: 'Square Inch (in²)', toBase: x => x * 0.00064516, fromBase: x => x / 0.00064516 }
            },
            defaultFrom: 'sqm',
            defaultTo: 'sqft',
            quick: ['1', '10', '100', '500', '1000']
        },
        volume: {
            base: 'l',
            units: {
                cum: { name: 'Cubic Meter (m³)', toBase: x => x * 1000, fromBase: x => x / 1000 },
                l: { name: 'Liter (L)', toBase: x => x, fromBase: x => x },
                ml: { name: 'Milliliter (mL)', toBase: x => x / 1000, fromBase: x => x * 1000 },
                gal_us: { name: 'US Gallon (gal)', toBase: x => x * 3.785411784, fromBase: x => x / 3.785411784 },
                gal_uk: { name: 'Imperial Gallon (gal)', toBase: x => x * 4.54609, fromBase: x => x / 4.54609 },
                qt_us: { name: 'US Quart (qt)', toBase: x => x * 0.946352946, fromBase: x => x / 0.946352946 },
                pt_us: { name: 'US Pint (pt)', toBase: x => x * 0.473176473, fromBase: x => x / 0.473176473 },
                cup_us: { name: 'US Cup', toBase: x => x * 0.2365882365, fromBase: x => x / 0.2365882365 },
                floz_us: { name: 'US Fluid Ounce (fl oz)', toBase: x => x * 0.0295735295625, fromBase: x => x / 0.0295735295625 },
                cuft: { name: 'Cubic Foot (ft³)', toBase: x => x * 28.316846592, fromBase: x => x / 28.316846592 },
                cuin: { name: 'Cubic Inch (in³)', toBase: x => x * 0.016387064, fromBase: x => x / 0.016387064 }
            },
            defaultFrom: 'l',
            defaultTo: 'gal_us',
            quick: ['1', '5', '10', '50', '100']
        },
        speed: {
            base: 'mps',
            units: {
                mps: { name: 'Meters / Second (m/s)', toBase: x => x, fromBase: x => x },
                kph: { name: 'Kilometers / Hour (km/h)', toBase: x => x / 3.6, fromBase: x => x * 3.6 },
                mph: { name: 'Miles / Hour (mph)', toBase: x => x * 0.44704, fromBase: x => x / 0.44704 },
                knot: { name: 'Knot (kn)', toBase: x => x * 0.514444, fromBase: x => x / 0.514444 },
                fps: { name: 'Feet / Second (ft/s)', toBase: x => x * 0.3048, fromBase: x => x / 0.3048 },
                mach: { name: 'Mach (at standard atm)', toBase: x => x * 340.29, fromBase: x => x / 340.29 }
            },
            defaultFrom: 'kph',
            defaultTo: 'mph',
            quick: ['30', '60', '100', '120']
        },
        digital: {
            base: 'b',
            units: {
                bit: { name: 'Bit (b)', toBase: x => x / 8, fromBase: x => x * 8 },
                b: { name: 'Byte (B)', toBase: x => x, fromBase: x => x },
                kb: { name: 'Kilobyte (KB)', toBase: x => x * 1024, fromBase: x => x / 1024 },
                mb: { name: 'Megabyte (MB)', toBase: x => x * 1024 * 1024, fromBase: x => x / (1024 * 1024) },
                gb: { name: 'Gigabyte (GB)', toBase: x => x * Math.pow(1024, 3), fromBase: x => x / Math.pow(1024, 3) },
                tb: { name: 'Terabyte (TB)', toBase: x => x * Math.pow(1024, 4), fromBase: x => x / Math.pow(1024, 4) },
                pb: { name: 'Petabyte (PB)', toBase: x => x * Math.pow(1024, 5), fromBase: x => x / Math.pow(1024, 5) }
            },
            defaultFrom: 'gb',
            defaultTo: 'mb',
            quick: ['1', '8', '16', '64', '128', '512']
        },
        time: {
            base: 's',
            units: {
                ms: { name: 'Millisecond (ms)', toBase: x => x / 1000, fromBase: x => x * 1000 },
                s: { name: 'Second (s)', toBase: x => x, fromBase: x => x },
                min: { name: 'Minute (min)', toBase: x => x * 60, fromBase: x => x / 60 },
                hr: { name: 'Hour (hr)', toBase: x => x * 3600, fromBase: x => x / 3600 },
                day: { name: 'Day (d)', toBase: x => x * 86400, fromBase: x => x / 86400 },
                wk: { name: 'Week (wk)', toBase: x => x * 604800, fromBase: x => x / 604800 },
                mo: { name: 'Month (approx 30.4375d)', toBase: x => x * 2629800, fromBase: x => x / 2629800 },
                yr: { name: 'Year (365.25d)', toBase: x => x * 31557600, fromBase: x => x / 31557600 }
            },
            defaultFrom: 'hr',
            defaultTo: 'min',
            quick: ['1', '24', '60', '365']
        },
        pressure: {
            base: 'pa',
            units: {
                pa: { name: 'Pascal (Pa)', toBase: x => x, fromBase: x => x },
                kpa: { name: 'Kilopascal (kPa)', toBase: x => x * 1000, fromBase: x => x / 1000 },
                bar: { name: 'Bar', toBase: x => x * 100000, fromBase: x => x / 100000 },
                psi: { name: 'Pounds / Sq Inch (psi)', toBase: x => x * 6894.757293168, fromBase: x => x / 6894.757293168 },
                atm: { name: 'Standard Atmosphere (atm)', toBase: x => x * 101325, fromBase: x => x / 101325 },
                torr: { name: 'Torr (mmHg)', toBase: x => x * 133.3223684211, fromBase: x => x / 133.3223684211 }
            },
            defaultFrom: 'psi',
            defaultTo: 'bar',
            quick: ['1', '14.7', '30', '100']
        }
    };

    let currentCat = 'length';
    const fromSelect = document.getElementById('fromUnitSelect');
    const toSelect = document.getElementById('toUnitSelect');
    const fromVal = document.getElementById('fromValue');
    const toVal = document.getElementById('toValue');
    const fromCode = document.getElementById('fromUnitCode');
    const toCode = document.getElementById('toUnitCode');
    const fromChips = document.getElementById('fromQuickChips');
    const toChips = document.getElementById('toQuickChips');
    const summaryFormula = document.getElementById('summaryFormula');
    const swapBtn = document.getElementById('swapUnitsBtn');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    function populateCategory(catKey) {
        currentCat = catKey;
        const cat = unitDefinitions[catKey];
        if (!cat) return;

        fromSelect.innerHTML = '';
        toSelect.innerHTML = '';

        Object.keys(cat.units).forEach(uKey => {
            const opt1 = document.createElement('option');
            opt1.value = uKey;
            opt1.textContent = cat.units[uKey].name;
            if (uKey === cat.defaultFrom) opt1.selected = true;
            fromSelect.appendChild(opt1);

            const opt2 = document.createElement('option');
            opt2.value = uKey;
            opt2.textContent = cat.units[uKey].name;
            if (uKey === cat.defaultTo) opt2.selected = true;
            toSelect.appendChild(opt2);
        });

        renderChips(cat.quick || ['1', '5', '10']);
        fromVal.value = '1';
        calcFromTo();
    }

    function renderChips(quickList) {
        fromChips.innerHTML = '';
        quickList.forEach(q => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'unit-chip';
            btn.textContent = q;
            btn.onclick = () => {
                fromVal.value = q;
                calcFromTo();
            };
            fromChips.appendChild(btn);
        });
    }

    function formatNumber(num) {
        if (isNaN(num)) return '0';
        if (Math.abs(num) < 0.000001 && num !== 0) {
            return num.toExponential(6);
        }
        return parseFloat(num.toFixed(6)).toString();
    }

    function calcFromTo() {
        const cat = unitDefinitions[currentCat];
        const val = parseFloat(fromVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        fromCode.textContent = fromU;
        toCode.textContent = toU;

        if (isNaN(val)) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${cat.units[fromU].name} = 0 ${cat.units[toU].name}`;
            return;
        }

        const baseVal = cat.units[fromU].toBase(val);
        const result = cat.units[toU].fromBase(baseVal);
        toVal.value = formatNumber(result);

        // 1 unit formula
        const oneBase = cat.units[fromU].toBase(1);
        const oneResult = cat.units[toU].fromBase(oneBase);
        summaryFormula.textContent = `${fromVal.value} ${cat.units[fromU].name.split(' (')[0]} = ${formatNumber(result)} ${cat.units[toU].name.split(' (')[0]}`;
    }

    function calcToFrom() {
        const cat = unitDefinitions[currentCat];
        const val = parseFloat(toVal.value);
        const fromU = fromSelect.value;
        const toU = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const baseVal = cat.units[toU].toBase(val);
        const result = cat.units[fromU].fromBase(baseVal);
        fromVal.value = formatNumber(result);

        summaryFormula.textContent = `${formatNumber(result)} ${cat.units[fromU].name.split(' (')[0]} = ${toVal.value} ${cat.units[toU].name.split(' (')[0]}`;
    }

    // Category Tabs
    document.querySelectorAll('.unit-cat-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.unit-cat-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            populateCategory(this.getAttribute('data-cat'));
        });
    });

    fromVal.addEventListener('input', calcFromTo);
    toVal.addEventListener('input', calcToFrom);
    fromSelect.addEventListener('change', calcFromTo);
    toSelect.addEventListener('change', calcFromTo);

    swapBtn.addEventListener('click', () => {
        const tempU = fromSelect.value;
        fromSelect.value = toSelect.value;
        toSelect.value = tempU;
        calcFromTo();
    });

    resetBtn.addEventListener('click', () => {
        fromVal.value = '1';
        calcFromTo();
    });

    copyBtn.addEventListener('click', () => {
        const text = `${fromVal.value} ${fromSelect.options[fromSelect.selectedIndex].text} = ${toVal.value} ${toSelect.options[toSelect.selectedIndex].text}`;
        navigator.clipboard.writeText(text).then(() => {
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy Result';
            }, 2000);
        });
    });

    // Init
    populateCategory('length');
});
</script>
@endpush
@endsection
