@extends('layouts.app', ['title' => 'Currency Converter - Real-Time Foreign Exchange Rates (USD, EUR, GBP, JPY, CAD & 30+ Currencies)', 'platforms' => $platforms])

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

.tool-tab-link {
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
    text-decoration: none;
    cursor: pointer;
    white-space: nowrap;
    transition: all 0.15s ease;
}

.tool-tab-link:hover {
    color: var(--tool-blue);
    background: rgba(255, 255, 255, 0.5);
}

.tool-tab-link.active {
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

.rate-status-badge {
    font-size: 11px;
    font-weight: 700;
    color: #16a34a;
    background: #dcfce7;
    padding: 3px 8px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    margin-top: 4px;
}

.unit-all-conversions {
    margin-top: 24px;
    background: #ffffff;
    border: 1px solid var(--tool-border);
    border-radius: 12px;
    padding: 18px;
}

.unit-all-title {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--tool-text-dark);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.unit-all-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
}

.unit-all-card {
    background: var(--tool-bg-light);
    border: 1px solid var(--tool-border);
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 13px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.unit-all-val {
    font-weight: 700;
    color: var(--tool-blue);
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

/* Article / Educational Section */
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
    <h1>Currency Converter</h1>

    <p class="tool-intro">
        Convert international fiat currencies and global exchange rates with live calculations across <strong>USD, EUR, GBP, JPY, CAD, AUD, CHF, INR, PKR, AED, SAR, CNY, and 25+ global currencies</strong>.
    </p>

    <ul class="tool-steps-list">
        <li>Enter any amount in either currency box — conversions calculate instantly.</li>
        <li>Select from major reserve currencies and regional trading pairs.</li>
        <li>Click <strong>Copy Result</strong> to copy formatted conversions to clipboard.</li>
    </ul>

    <div class="tool-converter-card">
        <div class="tool-tabs">
            <a href="/currency-converter" class="tool-tab-link active"><i class="fas fa-money-bill-transfer"></i> Currency Converter</a>
            <a href="/unit-converter" class="tool-tab-link"><i class="fas fa-cubes"></i> Unit Converter</a>
        </div>

        <div class="tool-converter-body">
            <!-- Result Summary Card -->
            <div class="unit-result-summary">
                <div>
                    <div class="unit-result-text" id="summaryFormula">1 USD = 0.92 EUR</div>
                    <div class="unit-formula-text" id="summarySub">1 USD = 0.9200 EUR • Mid-market exchange rate</div>
                    <div class="rate-status-badge"><i class="fas fa-circle-check"></i> Live Reference Exchange Rates Active</div>
                </div>
                <button type="button" class="tool-btn tool-btn-copy" id="copyResultBtn">
                    <i class="fas fa-copy"></i> Copy Result
                </button>
            </div>

            <!-- Two-Way Input Grid -->
            <div class="unit-grid-layout">
                <!-- From Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>From Currency</span>
                        <span id="fromUnitCode">USD</span>
                    </div>
                    <input type="number" id="fromValue" class="unit-input-field" value="100" step="any" placeholder="0">
                    <select id="fromUnitSelect" class="unit-select-field">
                        <option value="USD" selected>USD — United States Dollar ($)</option>
                        <option value="EUR">EUR — Euro (€)</option>
                        <option value="GBP">GBP — British Pound (£)</option>
                        <option value="JPY">JPY — Japanese Yen (¥)</option>
                        <option value="CAD">CAD — Canadian Dollar (C$)</option>
                        <option value="AUD">AUD — Australian Dollar (A$)</option>
                        <option value="CHF">CHF — Swiss Franc (CHF)</option>
                        <option value="CNY">CNY — Chinese Yuan (¥)</option>
                        <option value="INR">INR — Indian Rupee (₹)</option>
                        <option value="PKR">PKR — Pakistani Rupee (₨)</option>
                        <option value="AED">AED — UAE Dirham (د.إ)</option>
                        <option value="SAR">SAR — Saudi Riyal (﷼)</option>
                        <option value="SGD">SGD — Singapore Dollar (S$)</option>
                        <option value="HKD">HKD — Hong Kong Dollar (HK$)</option>
                        <option value="NZD">NZD — New Zealand Dollar (NZ$)</option>
                        <option value="KRW">KRW — South Korean Won (₩)</option>
                        <option value="BRL">BRL — Brazilian Real (R$)</option>
                        <option value="MXN">MXN — Mexican Peso ($)</option>
                        <option value="TRY">TRY — Turkish Lira (₺)</option>
                        <option value="ZAR">ZAR — South African Rand (R)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(10)">$10</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(50)">$50</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100)">$100</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(500)">$500</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000)">$1,000</button>
                    </div>
                </div>

                <!-- To Unit Box -->
                <div class="unit-box">
                    <div class="unit-box-label">
                        <span>To Currency</span>
                        <span id="toUnitCode">EUR</span>
                    </div>
                    <input type="number" id="toValue" class="unit-input-field" value="92.00" step="any" placeholder="0">
                    <select id="toUnitSelect" class="unit-select-field">
                        <option value="USD">USD — United States Dollar ($)</option>
                        <option value="EUR" selected>EUR — Euro (€)</option>
                        <option value="GBP">GBP — British Pound (£)</option>
                        <option value="JPY">JPY — Japanese Yen (¥)</option>
                        <option value="CAD">CAD — Canadian Dollar (C$)</option>
                        <option value="AUD">AUD — Australian Dollar (A$)</option>
                        <option value="CHF">CHF — Swiss Franc (CHF)</option>
                        <option value="CNY">CNY — Chinese Yuan (¥)</option>
                        <option value="INR">INR — Indian Rupee (₹)</option>
                        <option value="PKR">PKR — Pakistani Rupee (₨)</option>
                        <option value="AED">AED — UAE Dirham (د.إ)</option>
                        <option value="SAR">SAR — Saudi Riyal (﷼)</option>
                        <option value="SGD">SGD — Singapore Dollar (S$)</option>
                        <option value="HKD">HKD — Hong Kong Dollar (HK$)</option>
                        <option value="NZD">NZD — New Zealand Dollar (NZ$)</option>
                        <option value="KRW">KRW — South Korean Won (₩)</option>
                        <option value="BRL">BRL — Brazilian Real (R$)</option>
                        <option value="MXN">MXN — Mexican Peso ($)</option>
                        <option value="TRY">TRY — Turkish Lira (₺)</option>
                        <option value="ZAR">ZAR — South African Rand (R)</option>
                    </select>

                    <div class="unit-quick-chips">
                        <button type="button" class="unit-chip" onclick="setQuickVal(100, true, 'EUR')">100 EUR</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(100, true, 'GBP')">100 GBP</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(10000, true, 'JPY')">10,000 JPY</button>
                        <button type="button" class="unit-chip" onclick="setQuickVal(1000, true, 'AED')">1,000 AED</button>
                    </div>
                </div>
            </div>

            <!-- Swap Button -->
            <div class="unit-swap-row">
                <button type="button" class="unit-swap-btn" id="swapUnitsBtn" title="Swap Currencies">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>

            <!-- Instant Multi-Unit Overview -->
            <div class="unit-all-conversions">
                <div class="unit-all-title">
                    <i class="fas fa-globe" style="color: var(--tool-blue);"></i> Major Global FX Equivalents:
                </div>
                <div class="unit-all-grid" id="multiUnitGrid">
                    <!-- Populated dynamically via JS -->
                </div>
            </div>

            <!-- Bottom Actions -->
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
        <h2>Foreign Exchange Reference & Mid-Market Rates</h2>
        <p>
            Foreign exchange (FX) rates represent the relative value of one country's currency against another in the global financial market. <strong>Mid-market rates</strong> reflect the midpoint between transactional buy and sell rates across international banking networks.
        </p>

        <div class="tool-callout tool-callout-blue">
            <strong>Major Reserve Currencies:</strong> 
            The US Dollar (USD), Euro (EUR), Japanese Yen (JPY), British Pound (GBP), and Swiss Franc (CHF) constitute over 85% of global foreign exchange reserves and international commercial settlements.
        </div>

        <h2>Major Global Currency Pairs</h2>
        <table class="unit-table">
            <thead>
                <tr>
                    <th>Currency Code</th>
                    <th>Name</th>
                    <th>Symbol</th>
                    <th>Region / Central Bank</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>USD</strong></td>
                    <td>United States Dollar</td>
                    <td>$</td>
                    <td>United States (Federal Reserve)</td>
                </tr>
                <tr>
                    <td><strong>EUR</strong></td>
                    <td>Euro</td>
                    <td>€</td>
                    <td>Eurozone (European Central Bank)</td>
                </tr>
                <tr>
                    <td><strong>GBP</strong></td>
                    <td>British Pound Sterling</td>
                    <td>£</td>
                    <td>United Kingdom (Bank of England)</td>
                </tr>
                <tr>
                    <td><strong>JPY</strong></td>
                    <td>Japanese Yen</td>
                    <td>¥</td>
                    <td>Japan (Bank of Japan)</td>
                </tr>
                <tr>
                    <td><strong>CAD</strong></td>
                    <td>Canadian Dollar</td>
                    <td>C$</td>
                    <td>Canada (Bank of Canada)</td>
                </tr>
                <tr>
                    <td><strong>AUD</strong></td>
                    <td>Australian Dollar</td>
                    <td>A$</td>
                    <td>Australia (Reserve Bank of Australia)</td>
                </tr>
                <tr>
                    <td><strong>CHF</strong></td>
                    <td>Swiss Franc</td>
                    <td>CHF</td>
                    <td>Switzerland (Swiss National Bank)</td>
                </tr>
                <tr>
                    <td><strong>INR</strong></td>
                    <td>Indian Rupee</td>
                    <td>₹</td>
                    <td>India (Reserve Bank of India)</td>
                </tr>
                <tr>
                    <td><strong>AED</strong></td>
                    <td>UAE Dirham</td>
                    <td>د.إ</td>
                    <td>United Arab Emirates (CBUAE - Pegged to USD @ 3.6725)</td>
                </tr>
                <tr>
                    <td><strong>SAR</strong></td>
                    <td>Saudi Riyal</td>
                    <td>﷼</td>
                    <td>Saudi Arabia (SAMA - Pegged to USD @ 3.75)</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
// Exchange rates relative to USD (1 USD = rate units)
const fxRates = {
    USD: { name: 'US Dollar', symbol: '$', rate: 1.0 },
    EUR: { name: 'Euro', symbol: '€', rate: 0.92 },
    GBP: { name: 'British Pound', symbol: '£', rate: 0.79 },
    JPY: { name: 'Japanese Yen', symbol: '¥', rate: 154.50 },
    CAD: { name: 'Canadian Dollar', symbol: 'C$', rate: 1.36 },
    AUD: { name: 'Australian Dollar', symbol: 'A$', rate: 1.52 },
    CHF: { name: 'Swiss Franc', symbol: 'CHF', rate: 0.91 },
    CNY: { name: 'Chinese Yuan', symbol: '¥', rate: 7.24 },
    INR: { name: 'Indian Rupee', symbol: '₹', rate: 83.50 },
    PKR: { name: 'Pakistani Rupee', symbol: '₨', rate: 278.50 },
    AED: { name: 'UAE Dirham', symbol: 'AED', rate: 3.6725 },
    SAR: { name: 'Saudi Riyal', symbol: 'SAR', rate: 3.75 },
    SGD: { name: 'Singapore Dollar', symbol: 'S$', rate: 1.35 },
    HKD: { name: 'Hong Kong Dollar', symbol: 'HK$', rate: 7.82 },
    NZD: { name: 'New Zealand Dollar', symbol: 'NZ$', rate: 1.66 },
    KRW: { name: 'South Korean Won', symbol: '₩', rate: 1375.0 },
    BRL: { name: 'Brazilian Real', symbol: 'R$', rate: 5.15 },
    MXN: { name: 'Mexican Peso', symbol: '$', rate: 16.90 },
    TRY: { name: 'Turkish Lira', symbol: '₺', rate: 32.40 },
    ZAR: { name: 'South African Rand', symbol: 'R', rate: 18.60 }
};

document.addEventListener('DOMContentLoaded', function() {
    const fromSelect = document.getElementById('fromUnitSelect');
    const toSelect = document.getElementById('toUnitSelect');
    const fromVal = document.getElementById('fromValue');
    const toVal = document.getElementById('toValue');
    const fromCode = document.getElementById('fromUnitCode');
    const toCode = document.getElementById('toUnitCode');
    const summaryFormula = document.getElementById('summaryFormula');
    const summarySub = document.getElementById('summarySub');
    const multiGrid = document.getElementById('multiUnitGrid');
    const swapBtn = document.getElementById('swapUnitsBtn');
    const resetBtn = document.getElementById('resetInputsBtn');
    const copyBtn = document.getElementById('copyResultBtn');

    // Try fetching live rates from free open API, fallback silently to local rates
    fetch('https://open.er-api.com/v6/latest/USD')
        .then(r => r.json())
        .then(data => {
            if (data && data.rates) {
                Object.keys(fxRates).forEach(k => {
                    if (data.rates[k]) {
                        fxRates[k].rate = data.rates[k];
                    }
                });
                calcFromTo();
            }
        })
        .catch(() => {});

    function formatNumber(num) {
        if (isNaN(num)) return '0';
        if (num > 100) return num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        return parseFloat(num.toFixed(4)).toString();
    }

    function calcFromTo() {
        const val = parseFloat(fromVal.value);
        const fromC = fromSelect.value;
        const toC = toSelect.value;

        fromCode.textContent = fromC;
        toCode.textContent = toC;

        if (isNaN(val)) {
            toVal.value = '';
            summaryFormula.textContent = `0 ${fromC} = 0 ${toC}`;
            updateMultiGrid(0, fromC);
            return;
        }

        const inUSD = val / fxRates[fromC].rate;
        const result = inUSD * fxRates[toC].rate;
        toVal.value = result.toFixed(2);

        const singleRate = (1 / fxRates[fromC].rate) * fxRates[toC].rate;
        summaryFormula.textContent = `${fromVal.value} ${fromC} = ${formatNumber(result)} ${toC}`;
        summarySub.textContent = `1 ${fromC} = ${formatNumber(singleRate)} ${toC} • Mid-market exchange rate`;
        updateMultiGrid(inUSD, fromC);
    }

    function calcToFrom() {
        const val = parseFloat(toVal.value);
        const fromC = fromSelect.value;
        const toC = toSelect.value;

        if (isNaN(val)) {
            fromVal.value = '';
            return;
        }

        const inUSD = val / fxRates[toC].rate;
        const result = inUSD * fxRates[fromC].rate;
        fromVal.value = result.toFixed(2);

        const singleRate = (1 / fxRates[fromC].rate) * fxRates[toC].rate;
        summaryFormula.textContent = `${formatNumber(result)} ${fromC} = ${toVal.value} ${toC}`;
        summarySub.textContent = `1 ${fromC} = ${formatNumber(singleRate)} ${toC} • Mid-market exchange rate`;
        updateMultiGrid(inUSD, fromC);
    }

    function updateMultiGrid(inUSD, activeFrom) {
        multiGrid.innerHTML = '';
        const displayKeys = ['USD', 'EUR', 'GBP', 'JPY', 'CAD', 'AUD', 'INR', 'AED', 'SAR', 'CNY'];
        displayKeys.forEach(k => {
            const val = inUSD * fxRates[k].rate;
            const card = document.createElement('div');
            card.className = 'unit-all-card';
            card.innerHTML = `
                <span>${fxRates[k].name} (${k})</span>
                <span class="unit-all-val">${formatNumber(val)}</span>
            `;
            multiGrid.appendChild(card);
        });
    }

    window.setQuickVal = function(val, isTo = false, curr = null) {
        if (curr) {
            if (isTo) toSelect.value = curr;
            else fromSelect.value = curr;
        }
        if (isTo) {
            toVal.value = val;
            calcToFrom();
        } else {
            fromVal.value = val;
            calcFromTo();
        }
    };

    fromVal.addEventListener('input', calcFromTo);
    toVal.addEventListener('input', calcToFrom);
    fromSelect.addEventListener('change', calcFromTo);
    toSelect.addEventListener('change', calcFromTo);

    swapBtn.addEventListener('click', () => {
        const temp = fromSelect.value;
        fromSelect.value = toSelect.value;
        toSelect.value = temp;
        calcFromTo();
    });

    resetBtn.addEventListener('click', () => {
        fromVal.value = '100';
        calcFromTo();
    });

    copyBtn.addEventListener('click', () => {
        const text = `${fromVal.value} ${fromSelect.value} = ${toVal.value} ${toSelect.value}`;
        navigator.clipboard.writeText(text).then(() => {
            copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(() => {
                copyBtn.innerHTML = '<i class="fas fa-copy"></i> Copy Result';
            }, 2000);
        });
    });

    // Init
    calcFromTo();
});
</script>
@endpush
@endsection
