@extends('layouts.app', ['title' => 'Lease Calculator - Car Lease Payment, Money Factor & Depreciation Estimator', 'platforms' => $platforms])

@section('content')
<style>
    .leaseCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .leaseCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .leaseCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .leaseCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .leaseCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .leaseCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .leaseCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .leaseCurrPill {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #475569;
        padding: 6px 14px;
        border-radius: 99px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .leaseCurrPill.active {
        background: #059669;
        color: #ffffff;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    /* Presets bar */
    .leasePresetsBar {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-bottom: 24px;
        background: #f8fafc;
        padding: 6px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }
    .leasePresetBtn {
        flex: 1 1 auto;
        padding: 8px 14px;
        border: none;
        border-radius: 10px;
        background: transparent;
        color: #64748b;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-align: center;
        white-space: nowrap;
    }
    .leasePresetBtn.active {
        background: #ffffff;
        color: #059669;
        box-shadow: 0 3px 10px rgba(5, 150, 105, 0.12);
    }

    /* Form Grids */
    .leaseFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .leaseField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .leaseField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .leaseField small {
        font-size: 11px;
        color: #94a3b8;
    }
    .leaseInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        transition: all 0.2s ease;
    }
    .leaseInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    select.leaseInput {
        cursor: pointer;
    }

    .sectionTitle {
        font-size: 14.5px;
        font-weight: 800;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 14px;
        padding-bottom: 6px;
        border-bottom: 2px solid #f1f5f9;
    }

    /* Hero Banner */
    .leaseHeroCard {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 26px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .leaseHeroCard::after {
        content: "";
        position: absolute;
        top: -40px;
        right: -40px;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(52, 211, 153, 0.25) 0%, transparent 70%);
        border-radius: 50%;
    }
    .resLeaseBig {
        font-size: 44px;
        font-weight: 900;
        color: #34d399;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .resLeaseSub {
        font-size: 13.5px;
        color: #a7f3d0;
        font-weight: 500;
    }

    /* Metrics Grid */
    .leaseStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .leaseStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .leaseStatBox.highlight {
        background: #ecfdf5;
        border-color: #a7f3d0;
    }
    .leaseStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }
    .leaseStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .leaseStatSub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Payment Breakdown Receipt */
    .receiptCard {
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .receiptRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13.5px;
    }
    .receiptRow:last-child {
        border-bottom: none;
        padding-top: 12px;
        font-weight: 800;
        font-size: 15px;
        color: #059669;
    }

    /* Comparison Table */
    .compareTable {
        width: 100%;
        border-collapse: collapse;
        margin-top: 14px;
        font-size: 13.5px;
    }
    .compareTable th {
        background: #f1f5f9;
        color: #334155;
        font-weight: 700;
        text-align: left;
        padding: 10px 12px;
        border-bottom: 2px solid #cbd5e1;
    }
    .compareTable td {
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        color: #1e293b;
    }
    .compareTable tr:hover {
        background: #f8fafc;
    }
    .compareTable tr.activeRow {
        background: #ecfdf5;
        font-weight: 700;
    }

    /* Editorial & Educational Content */
    .editorialSection {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        margin-top: 30px;
        color: #334155;
        line-height: 1.7;
    }
    .editorialSection h2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 24px;
        margin-bottom: 12px;
    }
    .editorialSection h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 18px;
        margin-bottom: 8px;
    }
    .editorialSection ul {
        padding-left: 20px;
        margin-bottom: 16px;
    }
    .editorialSection li {
        margin-bottom: 6px;
    }

    @media (max-width: 640px) {
        .leaseCalcTitle { font-size: 26px; }
        .resLeaseBig { font-size: 36px; }
        .leaseFormGrid { grid-template-columns: 1fr; }
        .leaseStatsGrid { grid-template-columns: 1fr; }
    }
</style>

<div class="container py-4">
    <div class="leaseCalcWrap">
        <!-- Header -->
        <div class="leaseCalcHeader">
            <div class="leaseCalcBadge">
                <i class="fas fa-car"></i> Automotive & Equipment Lease Engineering
            </div>
            <h1 class="leaseCalcTitle">Lease Calculator</h1>
            <p class="leaseCalcSub">
                Calculate your exact monthly car lease payment, evaluate capitalized cost reductions, convert between Money Factor and APR, and compute residual values, monthly depreciation, and total drive-off fees.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="leaseCurrBar">
            <button type="button" class="leaseCurrPill active" data-curr="$" onclick="setCurrency('$', 'USD')">$ (USD / CAD / AUD)</button>
            <button type="button" class="leaseCurrPill" data-curr="€" onclick="setCurrency('€', 'EUR')">€ (EUR)</button>
            <button type="button" class="leaseCurrPill" data-curr="£" onclick="setCurrency('£', 'GBP')">£ (GBP)</button>
            <button type="button" class="leaseCurrPill" data-curr="₹" onclick="setCurrency('₹', 'INR')">₹ (INR)</button>
            <button type="button" class="leaseCurrPill" data-curr="AED " onclick="setCurrency('AED ', 'AED')">AED (Dirham)</button>
            <button type="button" class="leaseCurrPill" data-curr="C$" onclick="setCurrency('C$', 'CAD')">C$ (CAD)</button>
            <button type="button" class="leaseCurrPill" data-curr="A$" onclick="setCurrency('A$', 'AUD')">A$ (AUD)</button>
        </div>

        <!-- Presets -->
        <div class="leasePresetsBar">
            <button type="button" class="leasePresetBtn active" onclick="applyPreset('sedan', this)">
                <i class="fas fa-car-side me-1 text-success"></i> Compact / Sedan ($32k MSRP / 36m)
            </button>
            <button type="button" class="leasePresetBtn" onclick="applyPreset('suv', this)">
                <i class="fas fa-truck-pickup me-1 text-success"></i> Family SUV / Crossover ($48k MSRP / 36m)
            </button>
            <button type="button" class="leasePresetBtn" onclick="applyPreset('luxury', this)">
                <i class="fas fa-gem me-1 text-success"></i> Luxury Sport ($75k MSRP / 36m)
            </button>
            <button type="button" class="leasePresetBtn" onclick="applyPreset('ev', this)">
                <i class="fas fa-bolt me-1 text-success"></i> Electric Vehicle ($52k MSRP / 24m)
            </button>
        </div>

        <div class="leaseCalcCard">
            <!-- 1. Vehicle Pricing & Capitalized Cost -->
            <div class="sectionTitle">
                <i class="fas fa-tag text-success"></i> 1. Vehicle MSRP & Negotiated Selling Price
            </div>
            <div class="leaseFormGrid">
                <div class="leaseField">
                    <label for="msrp">Sticker MSRP (<span class="currSym">$</span>)</label>
                    <input type="number" id="msrp" class="leaseInput" value="40000" min="1000" step="500" oninput="syncMsrp()">
                    <small>Manufacturer's Suggested Retail Price</small>
                </div>

                <div class="leaseField">
                    <label for="sellingPrice">Negotiated Selling Price (<span class="currSym">$</span>)</label>
                    <input type="number" id="sellingPrice" class="leaseInput" value="38000" min="1000" step="500" oninput="recalcLease()">
                    <small>Agreed capitalized cost before discounts</small>
                </div>

                <div class="leaseField">
                    <label for="downPayment">Down Payment / Cap Reduction (<span class="currSym">$</span>)</label>
                    <input type="number" id="downPayment" class="leaseInput" value="2500" min="0" step="100" oninput="recalcLease()">
                    <small>Cash down to reduce monthly payment</small>
                </div>

                <div class="leaseField">
                    <label for="tradeIn">Trade-In Allowance / Rebate (<span class="currSym">$</span>)</label>
                    <input type="number" id="tradeIn" class="leaseInput" value="1000" min="0" step="100" oninput="recalcLease()">
                    <small>Net equity from trade-in or manufacturer rebate</small>
                </div>
            </div>

            <!-- 2. Lease Terms, Residual & Money Factor -->
            <div class="sectionTitle">
                <i class="fas fa-calculator text-success"></i> 2. Lease Term, Residual & Finance Rate
            </div>
            <div class="leaseFormGrid">
                <div class="leaseField">
                    <label for="leaseTerm">Lease Term (Months)</label>
                    <select id="leaseTerm" class="leaseInput" onchange="recalcLease()">
                        <option value="24">24 Months (2 Years)</option>
                        <option value="36" selected>36 Months (3 Years - Most Popular)</option>
                        <option value="39">39 Months (3.25 Years)</option>
                        <option value="48">48 Months (4 Years)</option>
                    </select>
                    <small>Standard lease duration</small>
                </div>

                <div class="leaseField">
                    <label for="residualPct">Residual Value (% of MSRP)</label>
                    <input type="number" id="residualPct" class="leaseInput" value="58" min="20" max="85" step="0.5" oninput="syncResidualPct()">
                    <small>Value of vehicle at end of lease</small>
                </div>

                <div class="leaseField">
                    <label for="residualDollar">Residual Value Amount (<span class="currSym">$</span>)</label>
                    <input type="number" id="residualDollar" class="leaseInput" value="23200" min="0" step="100" oninput="syncResidualDollar()">
                    <small>Calculated purchase option price</small>
                </div>

                <div class="leaseField">
                    <label for="mfType">Interest Rate Format</label>
                    <select id="mfType" class="leaseInput" onchange="toggleRateFormat()">
                        <option value="apr" selected>Annual Percentage Rate (APR %)</option>
                        <option value="mf">Money Factor (e.g. 0.0025)</option>
                    </select>
                    <small>APR = Money Factor &times; 2,400</small>
                </div>

                <div class="leaseField" id="aprWrap">
                    <label for="leaseApr">Interest Rate / APR (%)</label>
                    <input type="number" id="leaseApr" class="leaseInput" value="6.0" min="0" max="25" step="0.1" oninput="syncAprToMf()">
                    <small>Equivalent to Money Factor ~0.00250</small>
                </div>

                <div class="leaseField d-none" id="mfWrap">
                    <label for="moneyFactor">Money Factor (MF)</label>
                    <input type="number" id="moneyFactor" class="leaseInput" value="0.00250" min="0" max="0.02" step="0.0001" oninput="syncMfToApr()">
                    <small>Lease rent factor from dealership</small>
                </div>

                <div class="leaseField">
                    <label for="salesTaxRate">Monthly Sales Tax Rate (%)</label>
                    <input type="number" id="salesTaxRate" class="leaseInput" value="7.0" min="0" max="15" step="0.1" oninput="recalcLease()">
                    <small>Tax levied on monthly payment in most states</small>
                </div>

                <div class="leaseField">
                    <label for="acquisitionFee">Acquisition &amp; Dealer Fees (<span class="currSym">$</span>)</label>
                    <input type="number" id="acquisitionFee" class="leaseInput" value="895" min="0" step="25" oninput="recalcLease()">
                    <small>Bank acquisition &amp; document prep fee</small>
                </div>
            </div>

            <!-- Hero Result Banner -->
            <div class="leaseHeroCard">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase tracking-wider text-emerald-300 fw-bold" style="font-size: 13px;">
                            Total Monthly Lease Payment (With Tax)
                        </div>
                        <div class="resLeaseBig" id="heroMonthlyPay">$456.98 / mo</div>
                        <div class="resLeaseSub" id="heroPaymentSub">Pre-tax $427.08 + $29.90 monthly sales tax</div>
                    </div>
                    <div class="text-end">
                        <div class="text-emerald-200 text-sm fw-bold">DUE AT SIGNING (DRIVE-OFF)</div>
                        <div class="h3 fw-bold text-white mb-0" id="heroDriveOff">$3,851.98</div>
                        <div class="text-xs text-emerald-200">Down ($2.5k) + 1st Mo ($457) + Acq ($895)</div>
                    </div>
                </div>
            </div>

            <!-- Metrics Summary Grid -->
            <div class="leaseStatsGrid">
                <div class="leaseStatBox highlight">
                    <div class="leaseStatLbl">Adjusted Net Cap Cost</div>
                    <div class="leaseStatVal text-success" id="stNetCap">$35,395.00</div>
                    <div class="leaseStatSub" id="stCapSub">Selling price + fees - down &amp; trade</div>
                </div>
                <div class="leaseStatBox">
                    <div class="leaseStatLbl">Monthly Depreciation Fee</div>
                    <div class="leaseStatVal text-primary" id="stMoDepreciation">$338.75 / mo</div>
                    <div class="leaseStatSub" id="stTotalDepreciation">$12,195 total depreciation</div>
                </div>
                <div class="leaseStatBox">
                    <div class="leaseStatLbl">Monthly Finance Rent Charge</div>
                    <div class="leaseStatVal text-warning" id="stMoRent">$88.33 / mo</div>
                    <div class="leaseStatSub" id="stTotalRent">$3,179.88 total rent charge</div>
                </div>
                <div class="leaseStatBox">
                    <div class="leaseStatLbl">Total 3-Year Lease Cost</div>
                    <div class="leaseStatVal text-dark" id="stTotalLeaseCost">$19,846.26</div>
                    <div class="leaseStatSub">Drive-off + remaining 35 payments</div>
                </div>
            </div>

            <!-- Itemized Payment Breakdown Receipt -->
            <div class="receiptCard">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-receipt me-2 text-success"></i>Monthly Lease Payment Formula Breakdown</h5>
                    <span class="badge bg-success text-white" id="badgeTermMonths">36-Month Lease</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Net Capitalized Cost (Cap Cost)</span>
                    <span class="fw-bold font-monospace" id="rowNetCap">$35,395.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Residual Value (Guaranteed End Value)</span>
                    <span class="fw-bold font-monospace text-secondary" id="rowResidual">$23,200.00 (58%)</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Total Depreciation over Term (Cap Cost - Residual)</span>
                    <span class="fw-bold font-monospace text-danger" id="rowDeprTotal">$12,195.00</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">1. Monthly Depreciation Charge (Total Depr &divide; Term)</span>
                    <span class="fw-bold font-monospace" id="rowDeprMo">$338.75</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">2. Monthly Rent / Finance Charge [(Cap Cost + Residual) &times; MF]</span>
                    <span class="fw-bold font-monospace" id="rowRentMo">$88.33</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">Pre-Tax Monthly Base Payment</span>
                    <span class="fw-bold font-monospace" id="rowBaseMo">$427.08</span>
                </div>
                <div class="receiptRow">
                    <span class="text-muted">3. Monthly Sales Tax (<span id="taxRateLabel">7.0%</span>)</span>
                    <span class="fw-bold font-monospace text-secondary" id="rowTaxMo">+$29.90</span>
                </div>
                <div class="receiptRow">
                    <span class="fw-bold text-dark">Total Monthly Payment</span>
                    <span class="fw-bold font-monospace text-success" style="font-size: 17px;" id="rowTotalMo">$456.98</span>
                </div>
            </div>

            <!-- Multi-Term Comparison Table -->
            <div class="mt-4">
                <h5 class="fw-bold text-dark mb-2"><i class="fas fa-table-columns me-2 text-success"></i>Compare Lease Terms (24, 36, 39 &amp; 48 Months)</h5>
                <p class="text-muted small mb-3">See how lease length and estimated residual depreciation affect your monthly payment and total out-of-pocket expenses.</p>
                <div class="table-responsive">
                    <table class="compareTable">
                        <thead>
                            <tr>
                                <th>Term</th>
                                <th>Estimated Residual %</th>
                                <th>Monthly Base</th>
                                <th>Monthly Tax</th>
                                <th>Total Monthly</th>
                                <th>Total Term Cost</th>
                            </tr>
                        </thead>
                        <tbody id="termCompareBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Editorial & Educational Content -->
        <div class="editorialSection">
            <h2>Understanding Car Leasing: Formula, Money Factor & Negotiation</h2>
            <p>
                A <strong>car lease</strong> is a long-term rental agreement that enables you to drive a brand-new vehicle for an agreed-upon term (typically 24 to 36 months) while paying only for the portion of the vehicle's value you consume through depreciation, plus finance rent charges and taxes. Unlike buying a car where your loan pays down 100% of the vehicle value, leasing requires significantly lower monthly installments.
            </p>

            <h3>1. The Standard Auto Lease Payment Formula</h3>
            <p>Every dealership finance manager calculates your monthly lease payment using the exact 3-part formula below:</p>
            <ul>
                <li>
                    <strong>Part 1: Monthly Depreciation Charge:</strong>
                    <br>
                    <code>Depreciation = (Net Capitalized Cost - Residual Value) / Lease Term Months</code>
                    <br>
                    You only pay for the difference between what the car is worth today (Net Cap Cost) and what the leasing bank projects it will be worth when your lease ends (Residual Value).
                </li>
                <li>
                    <strong>Part 2: Monthly Finance Rent Charge:</strong>
                    <br>
                    <code>Rent Charge = (Net Capitalized Cost + Residual Value) &times; Money Factor</code>
                    <br>
                    This is the interest cost charged by the leasing bank for tying up their capital during your lease.
                </li>
                <li>
                    <strong>Part 3: Monthly Sales Tax:</strong>
                    <br>
                    <code>Monthly Tax = (Monthly Depreciation + Monthly Rent Charge) &times; State Sales Tax Rate</code>
                    <br>
                    In most US states, sales tax is levied on the monthly payment rather than the full sales price of the vehicle.
                </li>
            </ul>

            <h3>2. Money Factor vs. Annual Percentage Rate (APR)</h3>
            <p>
                Dealerships express the lease interest rate as a fractional <strong>Money Factor</strong> (e.g., <code>0.00250</code>) rather than a percentage. To convert between the two, use the universal constant <strong>2,400</strong>:
            </p>
            <p style="background: #f8fafc; border-left: 4px solid #059669; padding: 12px 18px; font-family: monospace; font-size: 14px;">
                APR (%) = Money Factor &times; 2,400<br>
                Money Factor = APR (%) / 2,400
            </p>
            <p>For example, a Money Factor of <code>0.00250</code> is equivalent to an APR of <code>6.0%</code> (0.00250 &times; 2,400 = 6.0%). Knowing this simple formula prevents dealership markup on finance charges.</p>

            <h3>3. Crucial Leasing Advice: Avoid Large Down Payments</h3>
            <p>
                Unlike financing a purchase, <strong>putting a large cash down payment (capitalized cost reduction) on a lease is dangerous</strong>. If your leased vehicle is stolen or totaled in an accident within the first few months, the insurance company pays the leasing bank the actual cash value of the car (covered by gap insurance). However, any cash down payment you paid upfront is typically lost forever. Experts recommend putting <strong>\$0 down</strong> (paying only first month, acquisition, and registration fees at drive-off).
            </p>

            <h3>Frequently Asked Questions (FAQs)</h3>
            <div class="mt-3">
                <h4 class="h6 fw-bold text-dark mb-1">What is a good residual value percentage?</h4>
                <p class="small text-muted mb-3">
                    A residual value of 55% to 65% for a 36-month lease is considered strong. Higher residual values mean less depreciation over the term, resulting in substantially lower monthly lease payments. Vehicles with top resale values (like Toyota, Honda, Porsche, and Subaru) generally make the best lease candidates.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">What is an Acquisition Fee?</h4>
                <p class="small text-muted mb-3">
                    An acquisition fee (or bank fee) is an administrative charge levied by the financing captive bank (such as BMW Financial Services or Toyota Motor Credit) to initiate the lease contract. It typically ranges from \$595 to \$1,095 and can either be paid upfront at drive-off or rolled into the capitalized cost.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">Can you negotiate the residual value?</h4>
                <p class="small text-muted mb-0">
                    No. Residual values are set nationally by the leasing bank (or Automotive Lease Guide - ALG) and cannot be changed by the dealer. However, you <em>can</em> negotiate the vehicle selling price (capitalized cost), the money factor, and dealer documentation fees.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let currentCurr = '$';

function setCurrency(symbol, code) {
    currentCurr = symbol;
    document.querySelectorAll('.leaseCurrPill').forEach(pill => {
        pill.classList.toggle('active', pill.getAttribute('data-curr') === symbol);
    });
    document.querySelectorAll('.currSym').forEach(span => {
        span.textContent = symbol;
    });
    recalcLease();
}

function fmtCurr(val) {
    const num = isNaN(val) ? 0 : val;
    return currentCurr + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function applyPreset(type, btn) {
    document.querySelectorAll('.leasePresetBtn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    if (type === 'sedan') {
        document.getElementById('msrp').value = 32000;
        document.getElementById('sellingPrice').value = 30000;
        document.getElementById('downPayment').value = 1500;
        document.getElementById('tradeIn').value = 500;
        document.getElementById('leaseTerm').value = 36;
        document.getElementById('residualPct').value = 60;
        document.getElementById('leaseApr').value = 5.5;
        document.getElementById('salesTaxRate').value = 7.0;
        document.getElementById('acquisitionFee').value = 695;
    } else if (type === 'suv') {
        document.getElementById('msrp').value = 48000;
        document.getElementById('sellingPrice').value = 45500;
        document.getElementById('downPayment').value = 2500;
        document.getElementById('tradeIn').value = 1500;
        document.getElementById('leaseTerm').value = 36;
        document.getElementById('residualPct').value = 57;
        document.getElementById('leaseApr').value = 6.0;
        document.getElementById('salesTaxRate').value = 7.5;
        document.getElementById('acquisitionFee').value = 895;
    } else if (type === 'luxury') {
        document.getElementById('msrp').value = 75000;
        document.getElementById('sellingPrice').value = 71000;
        document.getElementById('downPayment').value = 4000;
        document.getElementById('tradeIn').value = 2000;
        document.getElementById('leaseTerm').value = 36;
        document.getElementById('residualPct').value = 54;
        document.getElementById('leaseApr').value = 6.5;
        document.getElementById('salesTaxRate').value = 8.0;
        document.getElementById('acquisitionFee').value = 995;
    } else if (type === 'ev') {
        document.getElementById('msrp').value = 52000;
        document.getElementById('sellingPrice').value = 48000;
        document.getElementById('downPayment').value = 2000;
        document.getElementById('tradeIn').value = 7500; // EV tax rebate passed through
        document.getElementById('leaseTerm').value = 24;
        document.getElementById('residualPct').value = 64;
        document.getElementById('leaseApr').value = 4.5;
        document.getElementById('salesTaxRate').value = 7.0;
        document.getElementById('acquisitionFee').value = 795;
    }
    syncAprToMf();
    syncMsrp();
}

function toggleRateFormat() {
    const type = document.getElementById('mfType').value;
    const isApr = type === 'apr';
    document.getElementById('aprWrap').classList.toggle('d-none', !isApr);
    document.getElementById('mfWrap').classList.toggle('d-none', isApr);
    recalcLease();
}

function syncAprToMf() {
    const apr = parseFloat(document.getElementById('leaseApr').value) || 0;
    const mf = apr / 2400;
    document.getElementById('moneyFactor').value = mf.toFixed(5);
    recalcLease();
}

function syncMfToApr() {
    const mf = parseFloat(document.getElementById('moneyFactor').value) || 0;
    const apr = mf * 2400;
    document.getElementById('leaseApr').value = apr.toFixed(2);
    recalcLease();
}

function syncMsrp() {
    const msrp = parseFloat(document.getElementById('msrp').value) || 0;
    const pct = parseFloat(document.getElementById('residualPct').value) || 58;
    const dollar = msrp * (pct / 100);
    document.getElementById('residualDollar').value = Math.round(dollar);
    recalcLease();
}

function syncResidualPct() {
    const msrp = parseFloat(document.getElementById('msrp').value) || 0;
    const pct = parseFloat(document.getElementById('residualPct').value) || 0;
    const dollar = msrp * (pct / 100);
    document.getElementById('residualDollar').value = Math.round(dollar);
    recalcLease();
}

function syncResidualDollar() {
    const msrp = parseFloat(document.getElementById('msrp').value) || 0;
    const dollar = parseFloat(document.getElementById('residualDollar').value) || 0;
    const pct = msrp > 0 ? ((dollar / msrp) * 100).toFixed(1) : 0;
    document.getElementById('residualPct').value = pct;
    recalcLease();
}

function recalcLease() {
    const msrp = parseFloat(document.getElementById('msrp').value) || 0;
    const sellingPrice = parseFloat(document.getElementById('sellingPrice').value) || 0;
    const downPayment = parseFloat(document.getElementById('downPayment').value) || 0;
    const tradeIn = parseFloat(document.getElementById('tradeIn').value) || 0;
    const acqFee = parseFloat(document.getElementById('acquisitionFee').value) || 0;

    const termMonths = parseInt(document.getElementById('leaseTerm').value, 10) || 36;
    const residualDollar = parseFloat(document.getElementById('residualDollar').value) || (msrp * 0.58);
    const residualPct = msrp > 0 ? ((residualDollar / msrp) * 100).toFixed(1) : 0;

    const mf = parseFloat(document.getElementById('moneyFactor').value) || 0.0025;
    const salesTaxRate = (parseFloat(document.getElementById('salesTaxRate').value) || 0) / 100;

    // Gross Cap Cost = Selling Price + Acquisition Fee
    const grossCapCost = sellingPrice + acqFee;

    // Cap Cost Reduction = Down Payment + Trade-in/Rebate
    const capReduction = downPayment + tradeIn;

    // Net (Adjusted) Cap Cost
    const netCapCost = Math.max(0, grossCapCost - capReduction);

    // 1. Monthly Depreciation
    const totalDepreciation = Math.max(0, netCapCost - residualDollar);
    const monthlyDepreciation = termMonths > 0 ? totalDepreciation / termMonths : 0;

    // 2. Monthly Rent Charge = (Net Cap Cost + Residual) * Money Factor
    const monthlyRent = (netCapCost + residualDollar) * mf;
    const totalRent = monthlyRent * termMonths;

    // 3. Pre-Tax Base Payment
    const preTaxMonthly = monthlyDepreciation + monthlyRent;

    // 4. Monthly Tax & Total Payment
    const monthlyTax = preTaxMonthly * salesTaxRate;
    const totalMonthly = preTaxMonthly + monthlyTax;

    // Upfront Drive-Off (Due at Signing): Down payment + 1st month's payment + acquisition fee
    // If acquisition fee was already capitalized into netCapCost, customer pays only down + 1st month
    // Standard convention: Acq fee is rolled in, so drive-off is Down Payment + 1st Month Payment
    const driveOff = downPayment + totalMonthly;

    // Total Lease Cost over full duration
    const totalLeaseCost = driveOff + (totalMonthly * (termMonths - 1));

    // Update Hero Banner
    document.getElementById('heroMonthlyPay').textContent = `${fmtCurr(totalMonthly)} / mo`;
    document.getElementById('heroPaymentSub').textContent = `Pre-tax ${fmtCurr(preTaxMonthly)} + ${fmtCurr(monthlyTax)} monthly tax`;
    document.getElementById('heroDriveOff').textContent = fmtCurr(driveOff);

    // Update Metrics Grid
    document.getElementById('stNetCap').textContent = fmtCurr(netCapCost);
    document.getElementById('stCapSub').textContent = `Price ${fmtCurr(sellingPrice)} + Fee ${fmtCurr(acqFee)} - Cap Red ${fmtCurr(capReduction)}`;
    document.getElementById('stMoDepreciation').textContent = `${fmtCurr(monthlyDepreciation)} / mo`;
    document.getElementById('stTotalDepreciation').textContent = `${fmtCurr(totalDepreciation)} total depreciation`;
    document.getElementById('stMoRent').textContent = `${fmtCurr(monthlyRent)} / mo`;
    document.getElementById('stTotalRent').textContent = `${fmtCurr(totalRent)} total rent charge`;
    document.getElementById('stTotalLeaseCost').textContent = fmtCurr(totalLeaseCost);

    // Update Receipt Breakdown
    document.getElementById('badgeTermMonths').textContent = `${termMonths}-Month Lease`;
    document.getElementById('rowNetCap').textContent = fmtCurr(netCapCost);
    document.getElementById('rowResidual').textContent = `${fmtCurr(residualDollar)} (${residualPct}%)`;
    document.getElementById('rowDeprTotal').textContent = fmtCurr(totalDepreciation);
    document.getElementById('rowDeprMo').textContent = fmtCurr(monthlyDepreciation);
    document.getElementById('rowRentMo').textContent = fmtCurr(monthlyRent);
    document.getElementById('rowBaseMo').textContent = fmtCurr(preTaxMonthly);
    document.getElementById('taxRateLabel').textContent = `${(salesTaxRate * 100).toFixed(1)}%`;
    document.getElementById('rowTaxMo').textContent = `+${fmtCurr(monthlyTax)}`;
    document.getElementById('rowTotalMo').textContent = fmtCurr(totalMonthly);

    // Multi-Term Comparison Table (24, 36, 39, 48)
    const terms = [
        { months: 24, resPct: 65 },
        { months: 36, resPct: 58 },
        { months: 39, resPct: 55 },
        { months: 48, resPct: 49 }
    ];

    let compareHtml = '';
    terms.forEach(t => {
        const isActive = t.months === termMonths;
        const resVal = msrp * (t.resPct / 100);
        const depr = Math.max(0, netCapCost - resVal) / t.months;
        const rent = (netCapCost + resVal) * mf;
        const base = depr + rent;
        const tax = base * salesTaxRate;
        const total = base + tax;
        const termTotal = downPayment + (total * t.months);

        compareHtml += `
            <tr class="${isActive ? 'activeRow' : ''}">
                <td><strong>${t.months} Months (${(t.months / 12).toFixed(1)} Yrs)</strong> ${isActive ? '<span class="badge bg-success ms-1">Selected</span>' : ''}</td>
                <td>${t.resPct}% (${fmtCurr(resVal)})</td>
                <td>${fmtCurr(base)}</td>
                <td class="text-secondary">${fmtCurr(tax)}</td>
                <td class="fw-bold text-success">${fmtCurr(total)}</td>
                <td>${fmtCurr(termTotal)}</td>
            </tr>
        `;
    });
    document.getElementById('termCompareBody').innerHTML = compareHtml;
}

document.addEventListener('DOMContentLoaded', () => {
    syncAprToMf();
    syncMsrp();
});
</script>
@endsection