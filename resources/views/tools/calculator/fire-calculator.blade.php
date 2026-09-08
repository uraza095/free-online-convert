@extends('layouts.app', ['title' => ($tool['label'] ?? 'FIRE Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="fireWrap">
        <div class="fireTop">
            <div class="fireTabs" role="tablist" aria-label="Select your FIRE lifestyle">
                <button type="button" class="fireTab isActive" data-preset="lean" role="tab" aria-selected="true">Lean FIRE</button>
                <button type="button" class="fireTab" data-preset="standard" role="tab" aria-selected="false">Standard FIRE</button>
                <button type="button" class="fireTab" data-preset="fat" role="tab" aria-selected="false">Fat FIRE</button>
            </div>
        </div>

        <div class="fireGrid">
            <form id="fireForm" class="fireCard" autocomplete="off">
                <div class="fireCardTitleRow">
                    <div class="fireCardTitle">Your Finances</div>
                </div>

                <div class="fireFields">
                    <div class="fireField">
                        <label class="fireLabel" for="fireSavings">Current Savings</label>
                        <input id="fireSavings" class="fireInput" type="number" inputmode="decimal" min="0" step="0.01" value="50000" required>
                    </div>

                    <div class="fireField">
                        <label class="fireLabel" for="fireMonthlyContrib">Monthly Contributions</label>
                        <input id="fireMonthlyContrib" class="fireInput" type="number" inputmode="decimal" min="0" step="0.01" value="2000" required>
                    </div>

                    <div class="fireField">
                        <label class="fireLabel" for="fireContribIncrease">Annual Increase in Contributions (%)</label>
                        <input id="fireContribIncrease" class="fireInput" type="number" inputmode="decimal" min="0" step="0.01" value="5">
                    </div>

                    <div class="fireField">
                        <label class="fireLabel" for="fireMonthlyExpenses">Monthly Expenses (Today's Value)</label>
                        <input id="fireMonthlyExpenses" class="fireInput" type="number" inputmode="decimal" min="0" step="0.01" value="3000" required>
                    </div>

                    <div class="fireRow2">
                        <div class="fireField">
                            <label class="fireLabel" for="fireAgeNow">Your Current Age</label>
                            <input id="fireAgeNow" class="fireInput" type="number" inputmode="numeric" min="0" step="1" value="30" required>
                        </div>
                        <div class="fireField">
                            <label class="fireLabel" for="fireAgeRetire">Your Age at Retirement</label>
                            <input id="fireAgeRetire" class="fireInput" type="number" inputmode="numeric" min="0" step="1" value="50" required>
                        </div>
                    </div>
                </div>

                <div class="fireCardDivider"></div>

                <div class="fireCardTitleRow">
                    <div class="fireCardTitle">FIRE Rule & Safety Margin</div>
                </div>

                <div class="fireFields">
                    <div class="fireRow2">
                        <div class="fireField">
                            <label class="fireLabel" for="fireMultiplier">FIRE Multiplier</label>
                            <input id="fireMultiplier" class="fireInput" type="number" inputmode="decimal" min="1" step="0.1" value="25" required>
                        </div>
                        <div class="fireField">
                            <label class="fireLabel" for="fireSafety">Safety Margin (%)</label>
                            <input id="fireSafety" class="fireInput" type="number" inputmode="decimal" min="0" step="0.1" value="0">
                        </div>
                    </div>

                    <div class="fireNote">
                        <div class="fireNotePill">4.0% SWR</div>
                        <div class="fireNoteText">A multiplier of 25 roughly matches a 4% safe withdrawal rate.</div>
                    </div>
                </div>

                <div class="fireCardDivider"></div>

                <div class="fireCardTitleRow">
                    <div class="fireCardTitle">Market Assumptions</div>
                </div>

                <div class="fireFields">
                    <div class="fireField">
                        <label class="fireLabel" for="fireReturn">Annual Investment Return (%)</label>
                        <input id="fireReturn" class="fireInput" type="number" inputmode="decimal" step="0.01" value="7" required>
                    </div>

                    <div class="fireField">
                        <label class="fireLabel" for="fireInflation">Annual Inflation (%)</label>
                        <input id="fireInflation" class="fireInput" type="number" inputmode="decimal" step="0.01" value="3" required>
                    </div>

                    <div class="fireField">
                        <label class="fireLabel" for="fireTax">Tax Rate on Withdrawals (%)</label>
                        <input id="fireTax" class="fireInput" type="number" inputmode="decimal" min="0" step="0.01" value="15">
                    </div>

                    <div class="fireField">
                        <label class="fireLabel" for="fireFees">Other Annual Fees (%)</label>
                        <input id="fireFees" class="fireInput" type="number" inputmode="decimal" min="0" step="0.01" value="0">
                    </div>

                    <button class="fireBtn" type="submit">Calculate FIRE Plan</button>
                </div>

                <div id="fireError" class="fireError" aria-live="polite"></div>
            </form>

            <div class="fireCard fireResults" id="fireResults" style="display:none;">
                <div class="fireHero">
                    <div class="fireHeroTitle">You can FIRE in</div>
                    <div class="fireHeroYears"><span id="fireYears">—</span> years</div>
                    <div class="fireHeroSub" id="fireHeroSub">—</div>
                </div>

                <div class="fireBlock">
                    <div class="fireBlockTitle">FIRE Amount Target</div>
                    <div class="fireKv">
                        <div class="fireKey">Today's Value</div>
                        <div class="fireVal" id="fireTargetToday">—</div>
                    </div>
                    <div class="fireKv">
                        <div class="fireKey">At Retirement</div>
                        <div class="fireVal" id="fireTargetRet">—</div>
                    </div>
                    <div class="fireHint" id="fireTargetHint">—</div>
                </div>

                <div class="fireBlock">
                    <div class="fireBlockTitle">Your Savings Will Last Until</div>
                    <div class="fireBig" id="fireLastUntil">—</div>
                </div>

                <div class="fireBlock">
                    <div class="fireBlockTitle">Projected Savings at Retirement</div>
                    <div class="fireBig" id="fireProjAtRet">—</div>
                </div>

                <div class="fireBlock">
                    <div class="fireBlockTitle">Expense Projection</div>
                    <div class="fireKv">
                        <div class="fireKey">Current Monthly Expenses</div>
                        <div class="fireVal" id="fireExpenseNow">—</div>
                    </div>
                    <div class="fireKv">
                        <div class="fireKey">Monthly Expenses at Retirement</div>
                        <div class="fireVal" id="fireExpenseRet">—</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="fireCard fireTableCard" id="fireTableCard" style="display:none;">
            <div class="fireCardTitleRow">
                <div class="fireCardTitle">Year-by-year breakdown</div>
            </div>
            <div class="fireTableWrap">
                <table class="fireTable" aria-label="Year-by-year breakdown">
                    <thead>
                        <tr>
                            <th>Age</th>
                            <th>Starting Balance</th>
                            <th>Contribution / Withdrawal</th>
                            <th>Withdrawal Rate</th>
                            <th>Investment Gain</th>
                            <th>Taxes & Fees</th>
                            <th>Ending Balance</th>
                        </tr>
                    </thead>
                    <tbody id="fireTableBody"></tbody>
                </table>
            </div>
        </div>

        <div class="fireCard fireMonteCard" id="fireMonteCard" style="display:none;">
            <div class="fireCardTitleRow">
                <div class="fireCardTitle">Monte Carlo Simulation</div>
                <button type="button" class="fireMiniBtn" id="fireRunMonte">Run Simulation</button>
            </div>
            <div class="fireMonteGrid">
                <div class="fireMonteItem">
                    <div class="fireMonteKey">Success Probability</div>
                    <div class="fireMonteVal" id="fireMonteProb">—</div>
                </div>
                <div class="fireMonteItem">
                    <div class="fireMonteKey">Simulations</div>
                    <div class="fireMonteVal" id="fireMonteRuns">—</div>
                </div>
            </div>
            <div class="fireHint">This stress-tests your plan with randomized yearly returns around your expected return.</div>
        </div>
    </div>

    <style>
        .fireWrap {
            max-width: 1180px;
            margin: 10px auto 0 auto;
        }

        .fireTop {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
        }

        .fireTabs {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
            width: 100%;
        }

        .fireTab {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 14px;
            padding: 12px 14px;
            font-weight: 900;
            cursor: pointer;
            color: #0f172a;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.04);
        }

        .fireTab.isActive {
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 16px 40px rgba(37, 99, 235, 0.12);
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.10) 0%, rgba(99, 102, 241, 0.08) 100%);
        }

        .fireGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media (max-width: 980px) {
            .fireGrid {
                grid-template-columns: 1fr;
            }
        }

        .fireCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
        }

        .fireCardTitleRow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .fireCardTitle {
            font-weight: 900;
            color: #0f172a;
            font-size: 14px;
            letter-spacing: 0.02em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .fireFields {
            display: grid;
            gap: 12px;
        }

        .fireField {
            display: grid;
            gap: 6px;
        }

        .fireLabel {
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .fireInput {
            width: 100%;
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
        }

        .fireInput:focus {
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.14);
            background: #ffffff;
        }

        .fireRow2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 520px) {
            .fireRow2 {
                grid-template-columns: 1fr;
            }
        }

        .fireCardDivider {
            margin: 16px 0;
            height: 1px;
            background: #eef2f7;
        }

        .fireNote {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 10px 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .fireNotePill {
            padding: 6px 10px;
            border-radius: 999px;
            background: #eef2ff;
            color: #4f46e5;
            font-weight: 900;
            font-size: 12px;
            letter-spacing: 0.03em;
        }

        .fireNoteText {
            color: #475569;
            font-weight: 700;
            font-size: 13px;
            line-height: 1.4;
        }

        .fireBtn {
            width: 100%;
            border: 0;
            border-radius: 12px;
            padding: 14px 14px;
            background: linear-gradient(135deg, #2563eb 0%, #6366f1 100%);
            color: #ffffff;
            font-weight: 900;
            cursor: pointer;
            height: 54px;
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.20);
            font-size: 15px;
            margin-top: 6px;
        }

        .fireError {
            display: none;
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
        }

        .fireResults {
            padding: 0;
            overflow: hidden;
        }

        .fireHero {
            background: linear-gradient(135deg, #3b82f6 0%, #7c3aed 55%, #9333ea 100%);
            color: #ffffff;
            padding: 18px;
        }

        .fireHeroTitle {
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 12px;
            opacity: 0.92;
        }

        .fireHeroYears {
            margin-top: 6px;
            font-size: 34px;
            font-weight: 900;
            letter-spacing: -0.03em;
        }

        .fireHeroSub {
            margin-top: 8px;
            font-size: 13px;
            font-weight: 700;
            opacity: 0.92;
        }

        .fireBlock {
            padding: 16px 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.0);
        }

        .fireBlockTitle {
            font-weight: 900;
            color: #0f172a;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 10px;
        }

        .fireKv {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #eef2f7;
        }

        .fireKey {
            color: #475569;
            font-size: 13px;
            font-weight: 800;
        }

        .fireVal {
            color: #0f172a;
            font-weight: 900;
            font-size: 13px;
            white-space: nowrap;
        }

        .fireBig {
            font-size: 22px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .fireHint {
            margin-top: 10px;
            color: #64748b;
            font-weight: 700;
            font-size: 13px;
            line-height: 1.5;
        }

        .fireTableCard {
            margin-top: 18px;
        }

        .fireTableWrap {
            border: 1px solid #eef2f7;
            border-radius: 14px;
            overflow: hidden;
            max-height: 520px;
            overflow: auto;
        }

        .fireTable {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .fireTable thead th {
            position: sticky;
            top: 0;
            background: #f8fafc;
            border-bottom: 1px solid #eef2f7;
            padding: 10px 12px;
            text-align: left;
            font-weight: 900;
            color: #334155;
            white-space: nowrap;
        }

        .fireTable tbody td {
            border-bottom: 1px solid #f1f5f9;
            padding: 10px 12px;
            color: #0f172a;
            font-weight: 700;
            white-space: nowrap;
        }

        .fireTable tbody tr:nth-child(even) td {
            background: #fbfdff;
        }

        .fireMonteCard {
            margin-top: 18px;
        }

        .fireMiniBtn {
            border: 1px solid #e2e8f0;
            background: #ffffff;
            border-radius: 12px;
            padding: 10px 12px;
            font-weight: 900;
            cursor: pointer;
            color: #0f172a;
        }

        .fireMonteGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 520px) {
            .fireMonteGrid {
                grid-template-columns: 1fr;
            }
        }

        .fireMonteItem {
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 12px;
        }

        .fireMonteKey {
            color: #64748b;
            font-weight: 800;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .fireMonteVal {
            margin-top: 6px;
            color: #0f172a;
            font-weight: 900;
            font-size: 20px;
            letter-spacing: -0.02em;
        }
    </style>

    <script>
        (function () {
            const form = document.getElementById("fireForm");
            const errorEl = document.getElementById("fireError");
            const resultsEl = document.getElementById("fireResults");
            const tableCard = document.getElementById("fireTableCard");
            const tableBody = document.getElementById("fireTableBody");
            const monteCard = document.getElementById("fireMonteCard");

            const elSavings = document.getElementById("fireSavings");
            const elMonthlyContrib = document.getElementById("fireMonthlyContrib");
            const elContribIncrease = document.getElementById("fireContribIncrease");
            const elMonthlyExpenses = document.getElementById("fireMonthlyExpenses");
            const elAgeNow = document.getElementById("fireAgeNow");
            const elAgeRetire = document.getElementById("fireAgeRetire");
            const elMultiplier = document.getElementById("fireMultiplier");
            const elSafety = document.getElementById("fireSafety");
            const elReturn = document.getElementById("fireReturn");
            const elInflation = document.getElementById("fireInflation");
            const elTax = document.getElementById("fireTax");
            const elFees = document.getElementById("fireFees");

            const outYears = document.getElementById("fireYears");
            const outHeroSub = document.getElementById("fireHeroSub");
            const outTargetToday = document.getElementById("fireTargetToday");
            const outTargetRet = document.getElementById("fireTargetRet");
            const outTargetHint = document.getElementById("fireTargetHint");
            const outLastUntil = document.getElementById("fireLastUntil");
            const outProjAtRet = document.getElementById("fireProjAtRet");
            const outExpenseNow = document.getElementById("fireExpenseNow");
            const outExpenseRet = document.getElementById("fireExpenseRet");

            const runMonteBtn = document.getElementById("fireRunMonte");
            const outMonteProb = document.getElementById("fireMonteProb");
            const outMonteRuns = document.getElementById("fireMonteRuns");

            let lastComputed = null;

            function showError(message) {
                errorEl.textContent = message || "";
                if (message) {
                    errorEl.style.display = "block";
                } else {
                    errorEl.style.display = "none";
                }
            }

            function fmtMoney(n) {
                if (!Number.isFinite(n)) return "—";
                return nfMoney.format(n);
            }

            function fmtPct(n) {
                if (!Number.isFinite(n)) return "—";
                return `${nf.format(n)}%`;
            }

            function randn() {
                let u = 0;
                let v = 0;
                while (u === 0) u = Math.random();
                while (v === 0) v = Math.random();
                return Math.sqrt(-2.0 * Math.log(u)) * Math.cos(2.0 * Math.PI * v);
            }

            function validateInputs(v) {
                if (!(v.currentSavings >= 0)) return "Current savings must be 0 or more.";
                if (!(v.monthlyContrib >= 0)) return "Monthly contributions must be 0 or more.";
                if (!(v.monthlyExpenses >= 0)) return "Monthly expenses must be 0 or more.";
                if (!(v.ageNow >= 0)) return "Current age must be valid.";
                if (!(v.ageRetire >= v.ageNow)) return "Retirement age must be equal to or greater than current age.";
                if (!(v.multiplier > 0)) return "FIRE multiplier must be greater than 0.";
                if (!(v.expectedReturn > -100)) return "Annual return must be valid.";
                if (!(v.inflation > -100)) return "Inflation must be valid.";
                if (!(v.taxRate >= 0 && v.taxRate < 100)) return "Tax rate must be between 0 and 99.99%.";
                if (!(v.fees >= 0 && v.fees < 100)) return "Fees must be between 0 and 99.99%.";
                if (!(v.contribIncrease >= 0)) return "Contribution increase must be 0 or more.";
                if (!(v.safety >= 0)) return "Safety margin must be 0 or more.";
                return null;
            }

            function getInputs() {
                return {
                    currentSavings: toNumber(elSavings.value),
                    monthlyContrib: toNumber(elMonthlyContrib.value),
                    contribIncrease: toNumber(elContribIncrease.value),
                    monthlyExpenses: toNumber(elMonthlyExpenses.value),
                    ageNow: Math.trunc(toNumber(elAgeNow.value)),
                    ageRetire: Math.trunc(toNumber(elAgeRetire.value)),
                    multiplier: toNumber(elMultiplier.value),
                    safety: toNumber(elSafety.value),
                    expectedReturn: toNumber(elReturn.value),
                    inflation: toNumber(elInflation.value),
                    taxRate: toNumber(elTax.value),
                    fees: toNumber(elFees.value),
                };
            }

            function targetForAnnualExpenses(annualExpenses, multiplier, safetyPct) {
                const s = 1 + (safetyPct / 100);
                return annualExpenses * multiplier * s;
            }

            function simulatePlan(inputs, options) {
                const maxAge = options?.maxAge ?? 100;
                const annualReturnPct = options?.annualReturnPct ?? inputs.expectedReturn;
                const r = (annualReturnPct - inputs.fees) / 100;
                const infl = inputs.inflation / 100;
                const tax = inputs.taxRate / 100;

                let age = inputs.ageNow;
                let balance = inputs.currentSavings;
                let annualContrib = inputs.monthlyContrib * 12;
                const contribGrow = inputs.contribIncrease / 100;
                const annualExpenseNow = inputs.monthlyExpenses * 12;

                const yearsToRet = inputs.ageRetire - inputs.ageNow;
                const annualExpenseAtRet = annualExpenseNow * Math.pow(1 + infl, yearsToRet);
                const targetToday = targetForAnnualExpenses(annualExpenseNow, inputs.multiplier, inputs.safety);
                const targetAtRet = targetForAnnualExpenses(annualExpenseAtRet, inputs.multiplier, inputs.safety);

                const rows = [];
                let fireAge = null;
                let projAtRet = null;

                for (; age <= maxAge; age++) {
                    const yearIndex = age - inputs.ageNow;
                    const inRetirement = age >= inputs.ageRetire;
                    const annualExpense = inRetirement
                        ? annualExpenseAtRet * Math.pow(1 + infl, age - inputs.ageRetire)
                        : annualExpenseNow * Math.pow(1 + infl, yearIndex);

                    const targetNow = targetForAnnualExpenses(annualExpense, inputs.multiplier, inputs.safety);
                    if (fireAge === null && balance >= targetNow) {
                        fireAge = age;
                    }

                    const starting = balance;

                    let contribOrWithdrawal = 0;
                    let taxAndFees = 0;
                    let investmentGain = 0;

                    if (!inRetirement) {
                        contribOrWithdrawal = annualContrib;
                    } else {
                        const grossWithdrawal = tax >= 1 ? annualExpense : (annualExpense / Math.max(1e-9, 1 - tax));
                        contribOrWithdrawal = -grossWithdrawal;
                        taxAndFees += grossWithdrawal - annualExpense;
                    }

                    const afterFlow = starting + contribOrWithdrawal;
                    investmentGain = afterFlow * r;
                    const feeCost = afterFlow * (inputs.fees / 100);
                    taxAndFees += feeCost;
                    balance = afterFlow + investmentGain - feeCost;

                    if (balance < 0) {
                        balance = 0;
                    }

                    const withdrawalRate = inRetirement && starting > 0 ? ((-contribOrWithdrawal) / starting) * 100 : 0;

                    rows.push({
                        age,
                        starting,
                        contribOrWithdrawal,
                        withdrawalRate,
                        investmentGain,
                        taxAndFees,
                        ending: balance,
                    });

                    if (age === inputs.ageRetire) {
                        projAtRet = starting;
                    }

                    if (!inRetirement) {
                        annualContrib *= (1 + contribGrow);
                    }

                    if (inRetirement && balance === 0) {
                        break;
                    }
                }

                const lastAge = rows.length ? rows[rows.length - 1].age : inputs.ageNow;

                return {
                    targetToday,
                    targetAtRet,
                    annualExpenseNow,
                    annualExpenseAtRet,
                    fireAge,
                    projAtRet: projAtRet ?? inputs.currentSavings,
                    lastAge,
                    rows,
                };
            }

            function renderTable(rows) {
                tableBody.innerHTML = "";
                const frag = document.createDocumentFragment();
                for (const r of rows) {
                    const tr = document.createElement("tr");
                    const tds = [
                        String(r.age),
                        fmtMoney(r.starting),
                        fmtMoney(r.contribOrWithdrawal),
                        r.withdrawalRate ? fmtPct(r.withdrawalRate) : "—",
                        fmtMoney(r.investmentGain),
                        fmtMoney(r.taxAndFees),
                        fmtMoney(r.ending),
                    ];
                    for (const t of tds) {
                        const td = document.createElement("td");
                        td.textContent = t;
                        tr.appendChild(td);
                    }
                    frag.appendChild(tr);
                }
                tableBody.appendChild(frag);
            }

            function computeAndRender() {
                const inputs = getInputs();
                const err = validateInputs(inputs);
                if (err) {
                    showError(err);
                    resultsEl.style.display = "none";
                    tableCard.style.display = "none";
                    monteCard.style.display = "none";
                    lastComputed = null;
                    return;
                }

                showError("");

                const plan = simulatePlan(inputs, { maxAge: 100 });
                lastComputed = { inputs, plan };

                resultsEl.style.display = "block";
                tableCard.style.display = "block";
                monteCard.style.display = "block";

                const yearsToFire = plan.fireAge === null ? null : Math.max(0, plan.fireAge - inputs.ageNow);
                outYears.textContent = yearsToFire === null ? "—" : String(yearsToFire);
                outHeroSub.textContent = plan.fireAge === null
                    ? "Enter values and click Calculate to see projection."
                    : `FIRE age: ${plan.fireAge}`;

                outTargetToday.textContent = fmtMoney(plan.targetToday);
                outTargetRet.textContent = fmtMoney(plan.targetAtRet);
                outTargetHint.textContent = `Based on the ${nf.format(inputs.multiplier)}x rule with a ${nf.format(inputs.safety)}% safety margin.`;

                outProjAtRet.textContent = fmtMoney(plan.projAtRet);

                outExpenseNow.textContent = fmtMoney(inputs.monthlyExpenses);
                outExpenseRet.textContent = fmtMoney(plan.annualExpenseAtRet / 12);

                outLastUntil.textContent = plan.lastAge ? `Age ${plan.lastAge}` : "—";

                renderTable(plan.rows);

                outMonteProb.textContent = "—";
                outMonteRuns.textContent = "—";
            }

            function setActiveTab(preset) {
                const tabs = document.querySelectorAll(".fireTab");
                for (const t of tabs) {
                    const isActive = t.getAttribute("data-preset") === preset;
                    t.classList.toggle("isActive", isActive);
                    t.setAttribute("aria-selected", isActive ? "true" : "false");
                }
            }

            function applyPreset(preset) {
                setActiveTab(preset);
                if (preset === "lean") {
                    elMonthlyExpenses.value = "2200";
                    elMultiplier.value = "25";
                    elSafety.value = "5";
                } else if (preset === "standard") {
                    elMonthlyExpenses.value = "3000";
                    elMultiplier.value = "25";
                    elSafety.value = "0";
                } else if (preset === "fat") {
                    elMonthlyExpenses.value = "5500";
                    elMultiplier.value = "28";
                    elSafety.value = "10";
                }
            }

            function runMonteCarlo() {
                if (!lastComputed) return;
                const { inputs } = lastComputed;

                const runs = 300;
                const stdev = 12;
                let success = 0;
                for (let i = 0; i < runs; i++) {
                    const yearlyReturn = inputs.expectedReturn + randn() * stdev;
                    const plan = simulatePlan(inputs, { maxAge: 100, annualReturnPct: yearlyReturn });
                    const survived = plan.rows.length > 0 && plan.rows[plan.rows.length - 1].ending > 0;
                    if (survived) success++;
                }

                const prob = (success / runs) * 100;
                outMonteProb.textContent = `${nf.format(prob)}%`;
                outMonteRuns.textContent = String(runs);
            }

            document.addEventListener("click", function (e) {
                const btn = e.target.closest(".fireTab");
                if (!btn) return;
                const preset = btn.getAttribute("data-preset");
                if (!preset) return;
                applyPreset(preset);
                if (resultsEl.style.display !== "none") {
                    computeAndRender();
                }
            });

            form.addEventListener("submit", function (e) {
                e.preventDefault();
                computeAndRender();
            });

            runMonteBtn.addEventListener("click", function () {
                runMonteCarlo();
            });
        })();
    </script>
@endsection

