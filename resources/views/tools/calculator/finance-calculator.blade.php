@extends('layouts.app', ['title' => 'Finance Calculator - Time Value of Money (TVM) Solver', 'platforms' => $platforms])

@section('content')
<style>
    .finCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .finCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .finCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.15) 0%, rgba(99, 102, 241, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .finCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .finCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .finCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Mode Tabs */
    .finModeTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 24px;
        background: #f1f5f9;
        padding: 6px;
        border-radius: 12px;
    }
    .finModeBtn {
        flex: 1;
        min-width: 120px;
        padding: 10px 14px;
        font-size: 13.5px;
        font-weight: 700;
        border: none;
        background: transparent;
        color: #64748b;
        border-radius: 8px;
        cursor: pointer;
        text-align: center;
        transition: all 0.2s ease;
    }
    .finModeBtn.active {
        background: #ffffff;
        color: #4f46e5;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    /* Form Grid */
    .finFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .finField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .finField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .finInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .finInput:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Hero Banner */
    .finHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resFinBig {
        font-size: 42px;
        font-weight: 900;
        color: #818cf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .finStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .finStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .finStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .finStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .finGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
    }
    .finGuideBox h3 {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 12px;
    }
    .finGuideBox p {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 12px;
    }
</style>

<div class="finCalcWrap">
    <div class="finCalcHeader">
        <div class="finCalcBadge">
            <i class="fas fa-calculator"></i>
            <span>Financial Calculators</span>
        </div>
        <h1 class="finCalcTitle">Finance Calculator</h1>
        <p class="finCalcSub">
            All-in-one Time Value of Money (TVM) financial solver. Solve for Future Value (FV), Present Value (PV), Periodic Payment (PMT), or Interest Rate.
        </p>
    </div>

    <div class="finCalcCard">
        <div class="finModeTabs">
            <button type="button" class="finModeBtn active" data-solve="fv">Future Value (FV)</button>
            <button type="button" class="finModeBtn" data-solve="pv">Present Value (PV)</button>
            <button type="button" class="finModeBtn" data-solve="pmt">Payment (PMT)</button>
        </div>

        <div class="finFormGrid">
            <div class="finField">
                <label for="fCurrency"><i class="fas fa-coins"></i> Currency</label>
                <select id="fCurrency" class="finInput">
                    <option value="$" selected>USD ($)</option>
                    <option value="€">EUR (€)</option>
                    <option value="£">GBP (£)</option>
                    <option value="₹">INR (₹)</option>
                    <option value="C$">CAD (C$)</option>
                    <option value="A$">AUD (A$)</option>
                    <option value="¥">JPY (¥)</option>
                </select>
            </div>

            <div class="finField" id="fPvGroup">
                <label for="fPv"><i class="fas fa-vault"></i> Present Value (PV)</label>
                <input type="number" id="fPv" class="finInput" value="10000" step="500">
            </div>

            <div class="finField" id="fFvGroup" style="display: none;">
                <label for="fFv"><i class="fas fa-bullseye"></i> Future Value (FV Target)</label>
                <input type="number" id="fFv" class="finInput" value="50000" step="1000">
            </div>

            <div class="finField" id="fPmtGroup">
                <label for="fPmt"><i class="fas fa-hand-holding-dollar"></i> Periodic Payment (PMT)</label>
                <input type="number" id="fPmt" class="finInput" value="200" step="25">
            </div>

            <div class="finField">
                <label for="fRate"><i class="fas fa-percent"></i> Annual Interest Rate (I/Y %)</label>
                <input type="number" id="fRate" class="finInput" value="7.0" min="0" max="100" step="0.1">
            </div>

            <div class="finField">
                <label for="fPeriods"><i class="fas fa-calendar-alt"></i> Number of Periods (Years)</label>
                <input type="number" id="fPeriods" class="finInput" value="10" min="1" max="100" step="1">
            </div>

            <div class="finField">
                <label for="fCompound"><i class="fas fa-arrows-rotate"></i> Compounding Frequency</label>
                <select id="fCompound" class="finInput">
                    <option value="12" selected>Monthly (12/yr)</option>
                    <option value="4">Quarterly (4/yr)</option>
                    <option value="2">Semi-Annually (2/yr)</option>
                    <option value="1">Annually (1/yr)</option>
                </select>
            </div>
        </div>

        <div class="finHeroCard">
            <div id="resSolveLabel" style="font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 4px;">
                Calculated Future Value (FV)
            </div>
            <div id="resFinBig" class="resFinBig">$54,204.87</div>
            <div id="resFinSummary" style="font-size: 14px; color: #cbd5e1;">
                Starting Balance: $10,000.00 &bull; Total Contributed: $34,000.00 &bull; Interest Earned: $20,204.87
            </div>
        </div>

        <div class="finStatsGrid">
            <div class="finStatBox">
                <div class="finStatLbl">Total Starting Principal</div>
                <div id="stStartPrincipal" class="finStatVal">$10,000.00</div>
            </div>
            <div class="finStatBox">
                <div class="finStatLbl">Total Periodic Deposits</div>
                <div id="stTotalDeposits" class="finStatVal">$24,000.00</div>
            </div>
            <div class="finStatBox">
                <div class="finStatLbl">Total Interest Generated</div>
                <div id="stTotalInterest" class="finStatVal" style="color: #16a34a;">+$20,204.87</div>
            </div>
            <div class="finStatBox">
                <div class="finStatLbl">Total Capital Accumulated</div>
                <div id="stFinalBalance" class="finStatVal">$54,204.87</div>
            </div>
        </div>
    </div>

    <div class="finGuideBox">
        <h3>Time Value of Money (TVM) Explained</h3>
        <p>
            The Time Value of Money principle posits that a given sum of money received today is worth more than the same sum in the future due to its potential earning capacity via interest and investment returns.
        </p>
        <p>
            Our Finance Calculator uses fundamental financial equations solving five interconnected variables:
        </p>
        <ul>
            <li><strong>N:</strong> Total number of compounding periods</li>
            <li><strong>I/Y:</strong> Nominal interest rate or annual yield</li>
            <li><strong>PV:</strong> Present value or initial starting capital</li>
            <li><strong>PMT:</strong> Regular annuity cash flow payment made each cycle</li>
            <li><strong>FV:</strong> Future value accumulated at the end of the timeline</li>
        </ul>
        <p>
            Whether planning an investment portfolio, determining required savings installments, or forecasting wealth milestones, this TVM model provides institutional-grade precision for your financial roadmap.
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const fCurrency = document.getElementById('fCurrency');
    const fPv = document.getElementById('fPv');
    const fFv = document.getElementById('fFv');
    const fPmt = document.getElementById('fPmt');
    const fRate = document.getElementById('fRate');
    const fPeriods = document.getElementById('fPeriods');
    const fCompound = document.getElementById('fCompound');

    const fPvGroup = document.getElementById('fPvGroup');
    const fFvGroup = document.getElementById('fFvGroup');
    const fPmtGroup = document.getElementById('fPmtGroup');

    const resSolveLabel = document.getElementById('resSolveLabel');
    const resFinBig = document.getElementById('resFinBig');
    const resFinSummary = document.getElementById('resFinSummary');
    const stStartPrincipal = document.getElementById('stStartPrincipal');
    const stTotalDeposits = document.getElementById('stTotalDeposits');
    const stTotalInterest = document.getElementById('stTotalInterest');
    const stFinalBalance = document.getElementById('stFinalBalance');

    const modeBtns = document.querySelectorAll('.finModeBtn');
    let currentMode = 'fv';

    function fmt(val) {
        const cur = fCurrency.value || '$';
        return cur + Number(val).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function calculate() {
        const ratePct = parseFloat(fRate.value) || 0;
        const years = parseFloat(fPeriods.value) || 0;
        const freq = parseInt(fCompound.value, 10) || 12;

        const totalN = years * freq;
        const r = (ratePct / 100) / freq;

        if (currentMode === 'fv') {
            const pv = parseFloat(fPv.value) || 0;
            const pmt = parseFloat(fPmt.value) || 0;

            let fv = 0;
            if (r === 0) {
                fv = pv + (pmt * totalN);
            } else {
                const pow = Math.pow(1 + r, totalN);
                fv = (pv * pow) + (pmt * ((pow - 1) / r));
            }

            const totalDeposited = pmt * totalN;
            const totalInterest = fv - (pv + totalDeposited);

            resSolveLabel.textContent = 'Calculated Future Value (FV)';
            resFinBig.textContent = fmt(fv);
            resFinSummary.textContent = `Starting: ${fmt(pv)} • Deposits: ${fmt(totalDeposited)} • Total Return: ${fmt(totalInterest)}`;

            stStartPrincipal.textContent = fmt(pv);
            stTotalDeposits.textContent = fmt(totalDeposited);
            stTotalInterest.textContent = (totalInterest >= 0 ? '+' : '') + fmt(totalInterest);
            stFinalBalance.textContent = fmt(fv);
        } else if (currentMode === 'pv') {
            const fvTarget = parseFloat(fFv.value) || 0;
            const pmt = parseFloat(fPmt.value) || 0;

            let pvReq = 0;
            if (r === 0) {
                pvReq = fvTarget - (pmt * totalN);
            } else {
                const pow = Math.pow(1 + r, totalN);
                pvReq = (fvTarget - (pmt * ((pow - 1) / r))) / pow;
            }

            const totalDeposited = pmt * totalN;
            const totalInterest = fvTarget - (pvReq + totalDeposited);

            resSolveLabel.textContent = 'Required Present Value (PV)';
            resFinBig.textContent = fmt(Math.max(0, pvReq));
            resFinSummary.textContent = `Deposit now ${fmt(pvReq)} along with ${fmt(pmt)}/cycle to reach target of ${fmt(fvTarget)}.`;

            stStartPrincipal.textContent = fmt(pvReq);
            stTotalDeposits.textContent = fmt(totalDeposited);
            stTotalInterest.textContent = (totalInterest >= 0 ? '+' : '') + fmt(totalInterest);
            stFinalBalance.textContent = fmt(fvTarget);
        } else if (currentMode === 'pmt') {
            const pv = parseFloat(fPv.value) || 0;
            const fvTarget = parseFloat(fFv.value) || 0;

            let pmtReq = 0;
            if (r === 0) {
                pmtReq = (fvTarget - pv) / totalN;
            } else {
                const pow = Math.pow(1 + r, totalN);
                pmtReq = (fvTarget - (pv * pow)) / ((pow - 1) / r);
            }

            const totalDeposited = pmtReq * totalN;
            const totalInterest = fvTarget - (pv + totalDeposited);

            resSolveLabel.textContent = 'Required Periodic Payment (PMT)';
            resFinBig.textContent = fmt(Math.max(0, pmtReq));
            resFinSummary.textContent = `Contribute ${fmt(pmtReq)} each period from ${fmt(pv)} to accumulate ${fmt(fvTarget)}.`;

            stStartPrincipal.textContent = fmt(pv);
            stTotalDeposits.textContent = fmt(totalDeposited);
            stTotalInterest.textContent = (totalInterest >= 0 ? '+' : '') + fmt(totalInterest);
            stFinalBalance.textContent = fmt(fvTarget);
        }
    }

    modeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            modeBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentMode = btn.getAttribute('data-solve');

            if (currentMode === 'fv') {
                fPvGroup.style.display = 'flex';
                fFvGroup.style.display = 'none';
                fPmtGroup.style.display = 'flex';
            } else if (currentMode === 'pv') {
                fPvGroup.style.display = 'none';
                fFvGroup.style.display = 'flex';
                fPmtGroup.style.display = 'flex';
            } else if (currentMode === 'pmt') {
                fPvGroup.style.display = 'flex';
                fFvGroup.style.display = 'flex';
                fPmtGroup.style.display = 'none';
            }

            calculate();
        });
    });

    [fCurrency, fPv, fFv, fPmt, fRate, fPeriods, fCompound].forEach(el => el.addEventListener('input', calculate));
    calculate();
});
</script>
@endsection