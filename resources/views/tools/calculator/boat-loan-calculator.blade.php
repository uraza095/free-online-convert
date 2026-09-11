@extends('layouts.app', ['title' => 'Boat Loan Calculator - Monthly Marine Financing, Down Payment & Total Ownership Costs', 'platforms' => $platforms])

@section('content')
<style>
    .boatCalcWrap {
        max-width: 980px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .boatCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .boatCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(14, 165, 233, 0.15) 0%, rgba(2, 132, 199, 0.15) 100%);
        color: #0284c7;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .boatCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .boatCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .boatCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Currency selector pill bar */
    .boatCurrBar {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .boatCurrPill {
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
    .boatCurrPill.active {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
    }

    /* Presets bar */
    .boatPresetsBar {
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
    .boatPresetBtn {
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
    .boatPresetBtn.active {
        background: #ffffff;
        color: #0284c7;
        box-shadow: 0 3px 10px rgba(2, 132, 199, 0.12);
    }

    /* Form Grids */
    .boatFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .boatField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .boatField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .boatField small {
        font-size: 11px;
        color: #94a3b8;
    }
    .boatInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        transition: all 0.2s ease;
    }
    .boatInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
    }
    select.boatInput {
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
    .boatHeroCard {
        background: linear-gradient(135deg, #0c4a6e 0%, #082f49 100%);
        border-radius: 18px;
        padding: 26px 28px;
        color: #ffffff;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .boatHeroCard::after {
        content: "";
        position: absolute;
        top: -40px;
        right: -40px;
        width: 150px;
        height: 150px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.3) 0%, transparent 70%);
        border-radius: 50%;
    }
    .resBoatBig {
        font-size: 44px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 4px;
    }
    .resBoatSub {
        font-size: 13.5px;
        color: #bae6fd;
        font-weight: 500;
    }

    /* Metrics Grid */
    .boatStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .boatStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .boatStatBox.highlight {
        background: #f0f9ff;
        border-color: #bae6fd;
    }
    .boatStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 6px;
    }
    .boatStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .boatStatSub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 4px;
    }

    /* Total Cost of Ownership Card */
    .tcoCard {
        background: #ffffff;
        border: 1px dashed #cbd5e1;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .tcoRow {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13.5px;
    }
    .tcoRow:last-child {
        border-bottom: none;
        padding-top: 12px;
        font-weight: 800;
        font-size: 15px;
        color: #0284c7;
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
        background: #f0f9ff;
        font-weight: 700;
    }

    /* Schedule Table */
    .boatTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-top: 16px;
        max-height: 400px;
    }
    .boatTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .boatTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
        position: sticky;
        top: 0;
        z-index: 10;
        border-bottom: 2px solid #cbd5e1;
    }
    .boatTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }
    .boatTable tr:hover {
        background: #f8fafc;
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
        .boatCalcTitle { font-size: 26px; }
        .resBoatBig { font-size: 36px; }
        .boatFormGrid { grid-template-columns: 1fr; }
        .boatStatsGrid { grid-template-columns: 1fr; }
    }
</style>

<div class="container py-4">
    <div class="boatCalcWrap">
        <!-- Header -->
        <div class="boatCalcHeader">
            <div class="boatCalcBadge">
                <i class="fas fa-ship"></i> Marine Financing & Total Ownership Cost Engine
            </div>
            <h1 class="boatCalcTitle">Boat Loan Calculator</h1>
            <p class="boatCalcSub">
                Calculate monthly marine loan payments, compare marine financing terms from 5 to 20 years, model down payments, sales tax, marine survey & documentation fees, slip rental, insurance, and full amortization schedules.
            </p>
        </div>

        <!-- Currency Selector -->
        <div class="boatCurrBar">
            <button type="button" class="boatCurrPill active" data-curr="$" onclick="setCurrency('$', 'USD')">$ (USD / CAD / AUD)</button>
            <button type="button" class="boatCurrPill" data-curr="€" onclick="setCurrency('€', 'EUR')">€ (EUR)</button>
            <button type="button" class="boatCurrPill" data-curr="£" onclick="setCurrency('£', 'GBP')">£ (GBP)</button>
            <button type="button" class="boatCurrPill" data-curr="₹" onclick="setCurrency('₹', 'INR')">₹ (INR)</button>
            <button type="button" class="boatCurrPill" data-curr="AED " onclick="setCurrency('AED ', 'AED')">AED (Dirham)</button>
            <button type="button" class="boatCurrPill" data-curr="C$" onclick="setCurrency('C$', 'CAD')">C$ (CAD)</button>
            <button type="button" class="boatCurrPill" data-curr="A$" onclick="setCurrency('A$', 'AUD')">A$ (AUD)</button>
        </div>

        <!-- Presets -->
        <div class="boatPresetsBar">
            <button type="button" class="boatPresetBtn active" onclick="applyPreset('bowrider', this)">
                <i class="fas fa-water me-1 text-info"></i> Bowrider / Ski Boat ($45k / 10y)
            </button>
            <button type="button" class="boatPresetBtn" onclick="applyPreset('center_console', this)">
                <i class="fas fa-fish me-1 text-info"></i> Center Console / Fishing ($85k / 15y)
            </button>
            <button type="button" class="boatPresetBtn" onclick="applyPreset('pontoon', this)">
                <i class="fas fa-life-ring me-1 text-info"></i> Pontoon Boat ($35k / 7y)
            </button>
            <button type="button" class="boatPresetBtn" onclick="applyPreset('cabin_cruiser', this)">
                <i class="fas fa-anchor me-1 text-info"></i> Cabin Cruiser / Yacht ($175k / 20y)
            </button>
        </div>

        <div class="boatCalcCard">
            <!-- 1. Boat Purchase & Financing Details -->
            <div class="sectionTitle">
                <i class="fas fa-sailboat text-info"></i> 1. Boat Purchase Price & Loan Terms
            </div>
            <div class="boatFormGrid">
                <div class="boatField">
                    <label for="boatPrice">Boat Purchase Price (<span class="currSym">$</span>)</label>
                    <input type="number" id="boatPrice" class="boatInput" value="55000" min="1000" step="1000" oninput="recalcBoat()">
                    <small>Agreed purchase or invoice price</small>
                </div>

                <div class="boatField">
                    <label for="boatDownPct">Down Payment (%)</label>
                    <input type="number" id="boatDownPct" class="boatInput" value="15" min="0" max="90" step="1" oninput="syncDownPct()">
                    <small>Marine lenders usually require 10% - 20%</small>
                </div>

                <div class="boatField">
                    <label for="boatDownDollar">Down Payment Amount (<span class="currSym">$</span>)</label>
                    <input type="number" id="boatDownDollar" class="boatInput" value="8250" min="0" step="250" oninput="syncDownDollar()">
                    <small>Calculated cash down payment</small>
                </div>

                <div class="boatField">
                    <label for="boatInterestRate">Interest Rate (% p.a.)</label>
                    <input type="number" id="boatInterestRate" class="boatInput" value="7.75" min="0.1" max="30" step="0.05" oninput="recalcBoat()">
                    <small>Fixed marine loan APR</small>
                </div>

                <div class="boatField">
                    <label for="boatTermYears">Loan Term (Years)</label>
                    <select id="boatTermYears" class="boatInput" onchange="recalcBoat()">
                        <option value="5">5 Years (60 Months)</option>
                        <option value="7">7 Years (84 Months)</option>
                        <option value="10">10 Years (120 Months)</option>
                        <option value="12">12 Years (144 Months)</option>
                        <option value="15" selected>15 Years (180 Months)</option>
                        <option value="20">20 Years (240 Months)</option>
                    </select>
                    <small>Marine loans extend up to 15-20 yrs</small>
                </div>

                <div class="boatField">
                    <label for="boatSalesTax">Sales Tax / Registration Rate (%)</label>
                    <input type="number" id="boatSalesTax" class="boatInput" value="6.0" min="0" max="15" step="0.25" oninput="recalcBoat()">
                    <small>State boat sales/use tax</small>
                </div>
            </div>

            <!-- 2. Ownership & Maintenance Expenses -->
            <div class="sectionTitle">
                <i class="fas fa-compass text-info"></i> 2. Operating & Ongoing Boating Costs (Optional)
            </div>
            <div class="boatFormGrid">
                <div class="boatField">
                    <label for="boatInsuranceMo">Boat Insurance (<span class="currSym">$</span> / mo)</label>
                    <input type="number" id="boatInsuranceMo" class="boatInput" value="75" min="0" step="5" oninput="recalcBoat()">
                    <small>Marine comprehensive & liability</small>
                </div>

                <div class="boatField">
                    <label for="boatSlipMo">Marina Slip / Storage (<span class="currSym">$</span> / mo)</label>
                    <input type="number" id="boatSlipMo" class="boatInput" value="150" min="0" step="10" oninput="recalcBoat()">
                    <small>Slip rental, dry-stack, or winterizing</small>
                </div>

                <div class="boatField">
                    <label for="boatMaintMo">Maintenance & Fuel (<span class="currSym">$</span> / mo)</label>
                    <input type="number" id="boatMaintMo" class="boatInput" value="120" min="0" step="10" oninput="recalcBoat()">
                    <small>Rule of thumb: ~5-10% of value/yr</small>
                </div>

                <div class="boatField">
                    <label for="boatExtraPay">Extra Monthly Payment (<span class="currSym">$</span> / mo)</label>
                    <input type="number" id="boatExtraPay" class="boatInput" value="0" min="0" step="25" oninput="recalcBoat()">
                    <small>Accelerate principal loan payoff</small>
                </div>
            </div>

            <!-- Hero Result Banner -->
            <div class="boatHeroCard">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-uppercase tracking-wider text-sky-200 fw-bold" style="font-size: 13px;">
                            Monthly Boat Loan Payment (P&amp;I)
                        </div>
                        <div class="resBoatBig" id="heroMonthlyPay">$440.09 / mo</div>
                        <div class="resBoatSub" id="heroSubText">Principal &amp; Interest on $46,750 financed</div>
                    </div>
                    <div class="text-end">
                        <div class="text-sky-200 text-sm fw-bold">TOTAL MONTHLY OUT-OF-POCKET</div>
                        <div class="h3 fw-bold text-white mb-0" id="heroTotalMonthly">$785.09 / mo</div>
                        <div class="text-xs text-sky-200">Loan ($440.09) + Operating ($345.00)</div>
                    </div>
                </div>
            </div>

            <!-- Metrics Summary Grid -->
            <div class="boatStatsGrid">
                <div class="boatStatBox highlight">
                    <div class="boatStatLbl">Total Loan Amount</div>
                    <div class="boatStatVal text-sky-600" id="stFinancedAmount">$46,750.00</div>
                    <div class="boatStatSub" id="stPriceAndTax">Price $55,000 + Tax $3,300 - Down $8,250</div>
                </div>
                <div class="boatStatBox">
                    <div class="boatStatLbl">Total Loan Interest</div>
                    <div class="boatStatVal text-danger" id="stTotalInterest">$32,466.20</div>
                    <div class="boatStatSub" id="stInterestRatio">69.5% of borrowed amount</div>
                </div>
                <div class="boatStatBox">
                    <div class="boatStatLbl">Total Loan Cost</div>
                    <div class="boatStatVal text-dark" id="stTotalLoanCost">$79,216.20</div>
                    <div class="boatStatSub">Principal + Total Interest</div>
                </div>
                <div class="boatStatBox" id="boxPayoff">
                    <div class="boatStatLbl">Payoff Timeline</div>
                    <div class="boatStatVal text-dark" id="stPayoffDuration">180 Months</div>
                    <div class="boatStatSub" id="stPayoffSavings">15.0 Years to loan freedom</div>
                </div>
            </div>

            <!-- Total Cost of Ownership Breakdown Receipt -->
            <div class="tcoCard">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-receipt me-2 text-info"></i>Total Cost of Boat Ownership (TCO) Over Loan Term</h5>
                    <span class="badge bg-info text-white" id="badgeTcoYears">15-Year Life Cycle</span>
                </div>
                <div class="tcoRow">
                    <span class="text-muted">Down Payment Paid Upfront</span>
                    <span class="fw-bold font-monospace" id="rowDown">$8,250.00</span>
                </div>
                <div class="tcoRow">
                    <span class="text-muted">Total Principal Financed</span>
                    <span class="fw-bold font-monospace" id="rowPrincipal">$46,750.00</span>
                </div>
                <div class="tcoRow">
                    <span class="text-muted">Total Interest Paid to Lender</span>
                    <span class="fw-bold font-monospace text-danger" id="rowInterest">+$32,466.20</span>
                </div>
                <div class="tcoRow">
                    <span class="text-muted">State Sales Tax / Registration Fees</span>
                    <span class="fw-bold font-monospace text-secondary" id="rowTax">+$3,300.00</span>
                </div>
                <div class="tcoRow">
                    <span class="text-muted">Cumulative Marine Insurance (<span id="insTcoLabel">15 yrs</span>)</span>
                    <span class="fw-bold font-monospace text-secondary" id="rowInsurance">+$13,500.00</span>
                </div>
                <div class="tcoRow">
                    <span class="text-muted">Cumulative Slip Rental / Dry Storage (<span id="slipTcoLabel">15 yrs</span>)</span>
                    <span class="fw-bold font-monospace text-secondary" id="rowSlip">+$27,000.00</span>
                </div>
                <div class="tcoRow">
                    <span class="text-muted">Cumulative Fuel &amp; Scheduled Maintenance (<span id="maintTcoLabel">15 yrs</span>)</span>
                    <span class="fw-bold font-monospace text-secondary" id="rowMaint">+$21,600.00</span>
                </div>
                <div class="tcoRow">
                    <span class="fw-bold text-dark">Estimated Lifetime Cost of Boating</span>
                    <span class="fw-bold font-monospace" style="color: #0284c7; font-size: 17px;" id="rowTotalTco">$152,816.20</span>
                </div>
            </div>

            <!-- Multi-Term Comparison Table -->
            <div class="mt-4">
                <h5 class="fw-bold text-dark mb-2"><i class="fas fa-table-columns me-2 text-info"></i>Compare Marine Financing Terms (5 to 20 Years)</h5>
                <p class="text-muted small mb-3">Longer terms offer lower monthly installments but increase the cumulative interest paid substantially.</p>
                <div class="table-responsive">
                    <table class="compareTable">
                        <thead>
                            <tr>
                                <th>Loan Term</th>
                                <th>Monthly P&amp;I</th>
                                <th>Total Interest</th>
                                <th>Total Payments</th>
                                <th>Effective Savings vs. 20y</th>
                            </tr>
                        </thead>
                        <tbody id="termCompareBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Amortization Schedule Table -->
            <div class="mt-4">
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="fas fa-calendar-days me-2 text-info"></i>Amortization Schedule (Monthly Breakdown)</h5>
                    <span class="badge bg-secondary" id="schedBadge">180 Months</span>
                </div>
                <div class="boatTableWrap">
                    <table class="boatTable">
                        <thead>
                            <tr>
                                <th>Month #</th>
                                <th>Payment</th>
                                <th>Principal Paid</th>
                                <th>Interest Paid</th>
                                <th>Extra Paid</th>
                                <th>Remaining Balance</th>
                            </tr>
                        </thead>
                        <tbody id="boatScheduleBody">
                            <!-- Populated dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Editorial & Educational Content -->
        <div class="editorialSection">
            <h2>Complete Guide to Boat Financing & Total Marine Ownership Costs</h2>
            <p>
                Financing a boat differs significantly from standard auto or personal loans. Boats are considered luxury recreational assets that experience unique marine depreciation, marine surveyor requirements, and longer repayment durations. Specialist marine lenders, credit unions, and boat dealerships offer specialized <strong>marine loans</strong> designed to accommodate vessels ranging from modest fishing boats to multi-million-dollar ocean cruisers.
            </p>

            <h3>1. Understanding Boat Loan Terms & Down Payments</h3>
            <p>
                Unlike auto loans which typically max out at 5 to 7 years (60 to 84 months), boat loans often extend to <strong>10, 15, or even 20 years</strong>. This helps keep monthly installments affordable on vessels with price tags exceeding \$50,000 to \$200,000:
            </p>
            <ul>
                <li><strong>Down Payment Requirements:</strong> Marine lenders typically require a 10% to 20% down payment to guard against rapid initial depreciation. For luxury yachts or high-performance vessels exceeding \$100,000, 20% to 25% is standard.</li>
                <li><strong>Fixed vs. Variable Rates:</strong> Most boat loans carry fixed interest rates, protecting owners from fluctuating rate environments over 15-to-20-year cycles.</li>
                <li><strong>Marine Survey & Documentation:</strong> For used boats or loans over \$50,000, lenders almost always mandate an independent marine survey (evaluating hull integrity and mechanical systems) and USCG vessel documentation.</li>
            </ul>

            <h3>2. The True Cost of Boat Ownership (TCO)</h3>
            <p>
                Experienced captains live by the acronym <em>B.O.A.T. ("Break Out Another Thousand")</em>. The monthly loan payment is often only <strong>50% to 60% of your total out-of-pocket expenses</strong>. When budgeting for your vessel, factor in:
            </p>
            <ul>
                <li><strong>Mooring & Slip Fees:</strong> Marinas charge monthly or seasonal slip fees based on linear foot of length overall (LOA), ranging from \$100/mo in rural freshwater lakes to \$800+/mo in premium coastal harbors.</li>
                <li><strong>Marine Insurance:</strong> Comprehensive watercraft insurance protects against hull damage, salvage costs, fuel-spill liability, and storm hurricanes. Rates generally range from 1% to 2% of the boat’s insured value annually.</li>
                <li><strong>Routine Maintenance & Fuel:</strong> Marine engines operate under continuous high load. A standard rule of thumb is setting aside 5% to 10% of the vessel's value each year for bottom anti-fouling paint, winterization, engine fluids, impeller replacements, and marine fuel.</li>
            </ul>

            <h3>3. Financing Term Comparison: Short vs. Long Term</h3>
            <p>
                Choosing a 20-year boat loan provides the lowest monthly commitment, but the total interest paid can match or exceed the original purchase price. For instance, on a \$50,000 loan at 7.75%, opting for a 10-year term instead of a 20-year term saves over <strong>\$25,000 in interest charges</strong> while paying off the loan twice as fast.
            </p>

            <h3>Frequently Asked Questions (FAQs)</h3>
            <div class="mt-3">
                <h4 class="h6 fw-bold text-dark mb-1">What credit score do I need for a boat loan?</h4>
                <p class="small text-muted mb-3">
                    Because boats are luxury recreational vehicles, lenders are stricter than automotive underwriters. A credit score of 700 or higher is generally required for prime interest rates and long terms (15-20 years), although specialty lenders may approve borrowers with scores between 640 and 690 with higher down payments (20% to 25%).
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">Can a boat loan qualify as a second home tax deduction?</h4>
                <p class="small text-muted mb-3">
                    Yes! Under IRS regulations, if your boat has dedicated sleeping quarters (berth), a permanent galley (kitchen), and an enclosed toilet head, it may qualify as a second residence. The interest paid on your boat loan could potentially be deductible as second mortgage interest—always consult a certified tax professional.
                </p>

                <h4 class="h6 fw-bold text-dark mb-1">Can I roll boat sales tax and trailer into the loan?</h4>
                <p class="small text-muted mb-0">
                    Yes. Most marine lenders allow you to finance the complete boat package, which typically includes the boat hull, outboard/inboard motors, boat trailer, electronics, and state sales tax, provided the total loan-to-value (LTV) ratio meets their underwriting guidelines (typically 80% to 90% of MSRP or NADA Marine Guide value).
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let currentCurr = '$';

function setCurrency(symbol, code) {
    currentCurr = symbol;
    document.querySelectorAll('.boatCurrPill').forEach(pill => {
        pill.classList.toggle('active', pill.getAttribute('data-curr') === symbol);
    });
    document.querySelectorAll('.currSym').forEach(span => {
        span.textContent = symbol;
    });
    recalcBoat();
}

function fmtCurr(val) {
    const num = isNaN(val) ? 0 : val;
    return currentCurr + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

function applyPreset(type, btn) {
    document.querySelectorAll('.boatPresetBtn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');

    if (type === 'bowrider') {
        document.getElementById('boatPrice').value = 45000;
        document.getElementById('boatDownPct').value = 15;
        document.getElementById('boatInterestRate').value = 7.75;
        document.getElementById('boatTermYears').value = 10;
        document.getElementById('boatSalesTax').value = 6.0;
        document.getElementById('boatInsuranceMo').value = 65;
        document.getElementById('boatSlipMo').value = 120;
        document.getElementById('boatMaintMo').value = 95;
    } else if (type === 'center_console') {
        document.getElementById('boatPrice').value = 85000;
        document.getElementById('boatDownPct').value = 20;
        document.getElementById('boatInterestRate').value = 7.25;
        document.getElementById('boatTermYears').value = 15;
        document.getElementById('boatSalesTax').value = 6.5;
        document.getElementById('boatInsuranceMo').value = 110;
        document.getElementById('boatSlipMo').value = 225;
        document.getElementById('boatMaintMo').value = 180;
    } else if (type === 'pontoon') {
        document.getElementById('boatPrice').value = 35000;
        document.getElementById('boatDownPct').value = 10;
        document.getElementById('boatInterestRate').value = 8.25;
        document.getElementById('boatTermYears').value = 7;
        document.getElementById('boatSalesTax').value = 6.0;
        document.getElementById('boatInsuranceMo').value = 50;
        document.getElementById('boatSlipMo').value = 90;
        document.getElementById('boatMaintMo').value = 70;
    } else if (type === 'cabin_cruiser') {
        document.getElementById('boatPrice').value = 175000;
        document.getElementById('boatDownPct').value = 20;
        document.getElementById('boatInterestRate').value = 6.99;
        document.getElementById('boatTermYears').value = 20;
        document.getElementById('boatSalesTax').value = 7.0;
        document.getElementById('boatInsuranceMo').value = 220;
        document.getElementById('boatSlipMo').value = 450;
        document.getElementById('boatMaintMo').value = 350;
    }
    syncDownPct();
}

function syncDownPct() {
    const price = parseFloat(document.getElementById('boatPrice').value) || 0;
    const pct = parseFloat(document.getElementById('boatDownPct').value) || 0;
    const dollar = price * (pct / 100);
    document.getElementById('boatDownDollar').value = Math.round(dollar);
    recalcBoat();
}

function syncDownDollar() {
    const price = parseFloat(document.getElementById('boatPrice').value) || 0;
    const dollar = parseFloat(document.getElementById('boatDownDollar').value) || 0;
    const pct = price > 0 ? ((dollar / price) * 100).toFixed(1) : 0;
    document.getElementById('boatDownPct').value = pct;
    recalcBoat();
}

function recalcBoat() {
    const price = parseFloat(document.getElementById('boatPrice').value) || 0;
    const downDollar = parseFloat(document.getElementById('boatDownDollar').value) || 0;
    const interestRate = parseFloat(document.getElementById('boatInterestRate').value) || 0;
    const termYears = parseInt(document.getElementById('boatTermYears').value, 10) || 15;
    const salesTaxPct = parseFloat(document.getElementById('boatSalesTax').value) || 0;

    const insuranceMo = parseFloat(document.getElementById('boatInsuranceMo').value) || 0;
    const slipMo = parseFloat(document.getElementById('boatSlipMo').value) || 0;
    const maintMo = parseFloat(document.getElementById('boatMaintMo').value) || 0;
    const extraMonthly = parseFloat(document.getElementById('boatExtraPay').value) || 0;

    const months = termYears * 12;
    const salesTaxDollar = price * (salesTaxPct / 100);

    // Total financed amount: Price + Sales Tax - Down Payment
    const totalFinanced = Math.max(0, price + salesTaxDollar - downDollar);

    const r = (interestRate / 100) / 12;

    let baseMonthlyPI = 0;
    if (r === 0) {
        baseMonthlyPI = totalFinanced / months;
    } else {
        const pow = Math.pow(1 + r, months);
        baseMonthlyPI = (totalFinanced * r * pow) / (pow - 1);
    }

    const totalBaseRepaid = baseMonthlyPI * months;
    const totalBaseInterest = Math.max(0, totalBaseRepaid - totalFinanced);

    // Monthly Operating
    const monthlyOperating = insuranceMo + slipMo + maintMo;
    const totalMonthlyOutPocket = baseMonthlyPI + monthlyOperating + extraMonthly;

    // Amortization Schedule with optional extra payment
    let balance = totalFinanced;
    let actualMonths = 0;
    let actualTotalInterest = 0;
    let actualTotalRepaid = 0;
    const scheduleRows = [];

    while (balance > 0.01 && actualMonths < 600) {
        actualMonths++;
        const mInterest = balance * r;
        let mPrincipal = baseMonthlyPI - mInterest;
        let mExtra = extraMonthly;

        if (mPrincipal + mExtra > balance) {
            const needed = balance - mPrincipal;
            if (needed > 0) {
                mExtra = needed;
            } else {
                mExtra = 0;
                mPrincipal = balance;
            }
        }

        const totalPayThisMonth = mPrincipal + mInterest + mExtra;
        balance = Math.max(0, balance - (mPrincipal + mExtra));
        actualTotalInterest += mInterest;
        actualTotalRepaid += totalPayThisMonth;

        scheduleRows.push({
            month: actualMonths,
            payment: totalPayThisMonth,
            principal: mPrincipal,
            interest: mInterest,
            extra: mExtra,
            balance: balance
        });
    }

    // Hero banner
    document.getElementById('heroMonthlyPay').textContent = `${fmtCurr(baseMonthlyPI)} / mo`;
    document.getElementById('heroSubText').textContent = `Principal & Interest on ${fmtCurr(totalFinanced)} financed (${termYears} yrs @ ${interestRate}%)`;
    document.getElementById('heroTotalMonthly').textContent = `${fmtCurr(totalMonthlyOutPocket)} / mo`;

    // Metrics grid
    document.getElementById('stFinancedAmount').textContent = fmtCurr(totalFinanced);
    document.getElementById('stPriceAndTax').textContent = `Price ${fmtCurr(price)} + Tax ${fmtCurr(salesTaxDollar)} - Down ${fmtCurr(downDollar)}`;

    document.getElementById('stTotalInterest').textContent = fmtCurr(actualTotalInterest);
    const intRatio = totalFinanced > 0 ? ((actualTotalInterest / totalFinanced) * 100).toFixed(1) : '0.0';
    document.getElementById('stInterestRatio').textContent = `${intRatio}% of financed principal`;

    document.getElementById('stTotalLoanCost').textContent = fmtCurr(actualTotalRepaid);

    if (extraMonthly > 0) {
        const monthsSaved = months - actualMonths;
        const interestSaved = Math.max(0, totalBaseInterest - actualTotalInterest);
        document.getElementById('stPayoffDuration').textContent = `${actualMonths} Months`;
        document.getElementById('stPayoffSavings').textContent = `Saved ${monthsSaved} mo & ${fmtCurr(interestSaved)} in interest!`;
        document.getElementById('stPayoffSavings').className = 'boatStatSub text-success fw-bold';
    } else {
        document.getElementById('stPayoffDuration').textContent = `${months} Months`;
        document.getElementById('stPayoffSavings').textContent = `${termYears}.0 Years to loan freedom`;
        document.getElementById('stPayoffSavings').className = 'boatStatSub text-muted';
    }

    // Total Cost of Ownership (TCO)
    const cumulativeInsurance = insuranceMo * months;
    const cumulativeSlip = slipMo * months;
    const cumulativeMaint = maintMo * months;
    const totalLifetimeTco = downDollar + totalFinanced + actualTotalInterest + cumulativeInsurance + cumulativeSlip + cumulativeMaint;

    document.getElementById('badgeTcoYears').textContent = `${termYears}-Year Life Cycle`;
    document.getElementById('rowDown').textContent = fmtCurr(downDollar);
    document.getElementById('rowPrincipal').textContent = fmtCurr(totalFinanced);
    document.getElementById('rowInterest').textContent = '+' + fmtCurr(actualTotalInterest);
    document.getElementById('rowTax').textContent = '+' + fmtCurr(salesTaxDollar);
    document.getElementById('insTcoLabel').textContent = `${termYears} yrs`;
    document.getElementById('rowInsurance').textContent = '+' + fmtCurr(cumulativeInsurance);
    document.getElementById('slipTcoLabel').textContent = `${termYears} yrs`;
    document.getElementById('rowSlip').textContent = '+' + fmtCurr(cumulativeSlip);
    document.getElementById('maintTcoLabel').textContent = `${termYears} yrs`;
    document.getElementById('rowMaint').textContent = '+' + fmtCurr(cumulativeMaint);
    document.getElementById('rowTotalTco').textContent = fmtCurr(totalLifetimeTco);

    // Term Comparison Table
    const terms = [5, 7, 10, 12, 15, 20];
    const pow20 = Math.pow(1 + r, 240);
    const pmt20 = r > 0 ? (totalFinanced * r * pow20) / (pow20 - 1) : totalFinanced / 240;
    const totalInt20 = Math.max(0, (pmt20 * 240) - totalFinanced);

    let compareHtml = '';
    terms.forEach(y => {
        const isActive = y === termYears;
        const mCount = y * 12;
        let pmt = 0;
        if (r === 0) {
            pmt = totalFinanced / mCount;
        } else {
            const pow = Math.pow(1 + r, mCount);
            pmt = (totalFinanced * r * pow) / (pow - 1);
        }
        const repaid = pmt * mCount;
        const intVal = Math.max(0, repaid - totalFinanced);
        const savedVs20 = Math.max(0, totalInt20 - intVal);

        compareHtml += `
            <tr class="${isActive ? 'activeRow' : ''}">
                <td><strong>${y} Years (${mCount} mo)</strong> ${isActive ? '<span class="badge bg-info text-white ms-1">Selected</span>' : ''}</td>
                <td class="fw-bold">${fmtCurr(pmt)}</td>
                <td class="text-danger">${fmtCurr(intVal)}</td>
                <td>${fmtCurr(repaid)}</td>
                <td class="text-success fw-bold">${y === 20 ? 'Baseline' : 'Save ' + fmtCurr(savedVs20)}</td>
            </tr>
        `;
    });
    document.getElementById('termCompareBody').innerHTML = compareHtml;

    // Amortization Schedule Table
    document.getElementById('schedBadge').textContent = `${actualMonths} Months (${scheduleRows.length} payments)`;
    let schedHtml = '';
    scheduleRows.forEach(row => {
        schedHtml += `
            <tr>
                <td><strong>#${row.month}</strong></td>
                <td>${fmtCurr(row.payment)}</td>
                <td class="text-info fw-bold">${fmtCurr(row.principal)}</td>
                <td class="text-danger">${fmtCurr(row.interest)}</td>
                <td class="text-success">${row.extra > 0 ? '+' + fmtCurr(row.extra) : '-'}</td>
                <td class="fw-bold text-dark">${fmtCurr(row.balance)}</td>
            </tr>
        `;
    });
    document.getElementById('boatScheduleBody').innerHTML = schedHtml;
}

document.addEventListener('DOMContentLoaded', () => {
    syncDownPct();
});
</script>
@endsection