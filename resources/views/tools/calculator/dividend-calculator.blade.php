@extends('layouts.app', ['title' => ($tool['label'] ?? 'Dividend Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="divWrap">
        <div class="divGrid">
            <form id="divForm" class="divCard" autocomplete="off">
                <div class="divCardTop">
                    <div class="divCardTitle">
                        <span class="divIcon" aria-hidden="true">▦</span>
                        Calculate Dividends
                    </div>
                </div>

                <div class="divFields">
                    <div class="divField">
                        <label class="divLabel" for="dvShares">Number of Shares</label>
                        <input id="dvShares" class="divInput" type="number" inputmode="decimal" min="0" step="0.01" value="100" required>
                    </div>

                    <div class="divField">
                        <label class="divLabel" for="dvPerShare">Dividend per Share ($)</label>
                        <input id="dvPerShare" class="divInput" type="number" inputmode="decimal" min="0" step="0.01" value="2.50" required>
                    </div>

                    <div class="divField">
                        <label class="divLabel" for="dvFreq">Dividend Frequency</label>
                        <select id="dvFreq" class="divInput" required>
                            <option value="12">Monthly</option>
                            <option value="4" selected>Quarterly</option>
                            <option value="2">Semiannually</option>
                            <option value="1">Annually</option>
                        </select>
                    </div>

                    <div class="divField">
                        <label class="divLabel" for="dvGrowth">Annual Dividend Growth Rate (%)</label>
                        <input id="dvGrowth" class="divInput" type="number" inputmode="decimal" min="0" step="0.01" value="5">
                    </div>

                    <div class="divField">
                        <label class="divLabel" for="dvYears">Years to Calculate</label>
                        <input id="dvYears" class="divInput" type="number" inputmode="numeric" min="1" step="1" value="10" required>
                    </div>

                    <div class="divBtnRow">
                        <button class="divBtn divBtnPrimary" type="submit">Calculate Dividends</button>
                        <button class="divBtn divBtnGhost" type="button" id="dvReset">Reset</button>
                    </div>
                </div>

                <div id="dvError" class="divError" aria-live="polite"></div>
            </form>

            <div class="divCard" id="dvOut" style="display:none;">
                <div class="divCardTop">
                    <div class="divCardTitle">
                        <span class="divIcon divIconRing" aria-hidden="true">◯</span>
                        Dividend Analysis
                    </div>
                </div>

                <div class="divOutBox">
                    <div class="divOutKey">Annual Dividend Income</div>
                    <div class="divOutVal" id="dvAnnual">—</div>
                    <div class="divOutExplain" id="dvExplain">—</div>
                </div>

                <div class="divOutMeta" id="dvMeta" style="display:none;">
                    <div class="divMetaRow">
                        <div class="divMetaKey" id="dvTotalKey">Total Dividends</div>
                        <div class="divMetaVal" id="dvTotalYears">—</div>
                    </div>
                    <div class="divMetaRow">
                        <div class="divMetaKey" id="dvYearKey">Year N Annual Income</div>
                        <div class="divMetaVal" id="dvAnnualYearN">—</div>
                    </div>
                </div>

                <button type="button" class="divCopyBtn" id="dvCopy">Copy Result</button>
            </div>
        </div>
    </div>

    <style>
        .divWrap {
            max-width: 1100px;
            margin: 10px auto 0 auto;
        }

        .divGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media (max-width: 980px) {
            .divGrid {
                grid-template-columns: 1fr;
            }
        }

        .divCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
        }

        .divCardTop {
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 1px solid #eef2f7;
        }

        .divCardTitle {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            color: #0f172a;
            font-size: 18px;
            letter-spacing: -0.01em;
        }

        .divIcon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-weight: 900;
            background: rgba(37, 99, 235, 0.10);
            color: #2563eb;
        }

        .divIconRing {
            background: rgba(99, 102, 241, 0.10);
            color: #6366f1;
        }

        .divFields {
            display: grid;
            gap: 12px;
        }

        .divField {
            display: grid;
            gap: 6px;
        }

        .divLabel {
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .divInput {
            width: 100%;
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
        }

        .divInput:focus {
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.14);
            background: #ffffff;
        }

        .divBtnRow {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 6px;
        }

        .divBtn {
            border-radius: 12px;
            height: 50px;
            font-weight: 900;
            font-size: 15px;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .divBtnPrimary {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: #ffffff;
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.22);
        }

        .divBtnGhost {
            background: #ffffff;
            border-color: #dbe4ee;
            color: #334155;
        }

        .divBtn:active {
            transform: translateY(1px);
        }

        .divError {
            display: none;
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
        }

        .divOutBox {
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 16px;
            background: #ffffff;
        }

        .divOutKey {
            color: #64748b;
            font-weight: 900;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .divOutVal {
            margin-top: 10px;
            font-size: 42px;
            font-weight: 900;
            letter-spacing: -0.03em;
            color: #0f172a;
        }

        .divOutExplain {
            margin-top: 14px;
            padding: 12px 12px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            background: #f8fafc;
            color: #334155;
            font-weight: 700;
            font-size: 13px;
            line-height: 1.5;
        }

        .divOutMeta {
            margin-top: 12px;
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 12px 12px;
            background: #ffffff;
        }

        .divMetaRow {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #eef2f7;
        }

        .divMetaRow:last-child {
            border-bottom: 0;
        }

        .divMetaKey {
            color: #475569;
            font-size: 13px;
            font-weight: 800;
        }

        .divMetaVal {
            color: #0f172a;
            font-weight: 900;
            font-size: 13px;
            white-space: nowrap;
        }

        .divCopyBtn {
            width: 100%;
            margin-top: 14px;
            border-radius: 12px;
            height: 50px;
            font-weight: 900;
            font-size: 15px;
            cursor: pointer;
            border: 1px solid #e2e8f0;
            background: #eef2f7;
            color: #0f172a;
        }
    </style>

    <script>
        (function () {
            const form = document.getElementById("divForm");
            const errorEl = document.getElementById("dvError");
            const out = document.getElementById("dvOut");

            const elShares = document.getElementById("dvShares");
            const elPerShare = document.getElementById("dvPerShare");
            const elFreq = document.getElementById("dvFreq");
            const elGrowth = document.getElementById("dvGrowth");
            const elYears = document.getElementById("dvYears");
            const resetBtn = document.getElementById("dvReset");
            const copyBtn = document.getElementById("dvCopy");

            const outAnnual = document.getElementById("dvAnnual");
            const outExplain = document.getElementById("dvExplain");
            const metaBox = document.getElementById("dvMeta");
            const outTotalYears = document.getElementById("dvTotalYears");
            const outAnnualYearN = document.getElementById("dvAnnualYearN");

            function showError(message) {
                errorEl.textContent = message || "";
                if (message) {
                    errorEl.style.display = "block";
                } else {
                    errorEl.style.display = "none";
                }
            }

            function clampNonNeg(n) {
                if (!Number.isFinite(n)) return NaN;
                return Math.max(0, n);
            }

            function compute() {
                const shares = clampNonNeg(toNumber(elShares.value));
                const perShare = clampNonNeg(toNumber(elPerShare.value));
                const paymentsPerYear = Math.trunc(toNumber(elFreq.value));
                const growthPct = clampNonNeg(toNumber(elGrowth.value));
                const years = Math.trunc(toNumber(elYears.value));

                if (!Number.isFinite(shares) || !Number.isFinite(perShare) || !Number.isFinite(paymentsPerYear) || !Number.isFinite(growthPct) || !Number.isFinite(years)) {
                    return { error: "Please enter valid numbers in all fields." };
                }
                if (!(paymentsPerYear > 0)) {
                    return { error: "Please select a valid dividend frequency." };
                }
                if (!(years > 0)) {
                    return { error: "Years to calculate must be 1 or more." };
                }

                const annualIncomeYear1 = shares * perShare * paymentsPerYear;

                let totalDividends = annualIncomeYear1;
                let annualIncomeYearN = annualIncomeYear1;

                const g = growthPct / 100;
                if (years > 1) {
                    totalDividends = 0;
                    for (let y = 1; y <= years; y++) {
                        const multiplier = Math.pow(1 + g, y - 1);
                        const annual = annualIncomeYear1 * multiplier;
                        totalDividends += annual;
                        if (y === years) {
                            annualIncomeYearN = annual;
                        }
                    }
                }

                return { shares, perShare, paymentsPerYear, growthPct, years, annualIncomeYear1, annualIncomeYearN, totalDividends };
            }

            function render() {
                const r = compute();
                if (r.error) {
                    showError(r.error);
                    out.style.display = "none";
                    return;
                }

                showError("");
                out.style.display = "block";

                outAnnual.textContent = nfMoney.format(r.annualIncomeYear1);
                outExplain.textContent = `${nf.format(r.shares)} shares × ${nfMoney.format(r.perShare)} per share × ${nf.format(r.paymentsPerYear)} payments = ${nfMoney.format(r.annualIncomeYear1)} annual income`;

                if (r.years > 1 || r.growthPct > 0) {
                    metaBox.style.display = "block";
                    outTotalYears.textContent = nfMoney.format(r.totalDividends);
                    outAnnualYearN.textContent = nfMoney.format(r.annualIncomeYearN);
                    document.getElementById("dvTotalKey").textContent = `Total Dividends (${r.years} years)`;
                    document.getElementById("dvYearKey").textContent = `Year ${r.years} Annual Income`;
                } else {
                    metaBox.style.display = "none";
                }
            }

            async function copyText(text) {
                if (!text) return false;
                try {
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        await navigator.clipboard.writeText(text);
                        return true;
                    }
                } catch (e) {}

                try {
                    const textarea = document.createElement("textarea");
                    textarea.value = text;
                    textarea.setAttribute("readonly", "readonly");
                    textarea.style.position = "fixed";
                    textarea.style.opacity = "0";
                    document.body.appendChild(textarea);
                    textarea.select();
                    const ok = document.execCommand("copy");
                    document.body.removeChild(textarea);
                    return ok;
                } catch (e) {
                    return false;
                }
            }

            form.addEventListener("submit", function (e) {
                e.preventDefault();
                render();
            });

            resetBtn.addEventListener("click", function () {
                elShares.value = "100";
                elPerShare.value = "2.50";
                elFreq.value = "4";
                elGrowth.value = "5";
                elYears.value = "10";
                showError("");
                out.style.display = "none";
            });

            copyBtn.addEventListener("click", async function () {
                const r = compute();
                if (r.error) return;
                const parts = [
                    `Annual dividend income: ${nfMoney.format(r.annualIncomeYear1)}`,
                    outExplain.textContent || "",
                ].filter(Boolean);
                if (metaBox.style.display !== "none") {
                    parts.push(`Total dividends (${r.years} years): ${nfMoney.format(r.totalDividends)}`);
                    parts.push(`Year ${r.years} annual income: ${nfMoney.format(r.annualIncomeYearN)}`);
                }
                const ok = await copyText(parts.join(" | "));
                if (ok) {
                    copyBtn.textContent = "Copied";
                    setTimeout(() => (copyBtn.textContent = "Copy Result"), 1200);
                }
            });
        })();
    </script>
@endsection
