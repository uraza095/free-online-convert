@extends('layouts.app', ['title' => ($tool['label'] ?? 'Tax Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="taxWrap">
        <div class="taxGrid">
            <form id="taxForm" class="taxCard" autocomplete="off">
                <div class="taxCardTop">
                    <div class="taxCardTitle">
                        <span class="taxIcon" aria-hidden="true">▦</span>
                        Calculate Tax
                    </div>
                </div>

                <div class="taxFields">
                    <div class="taxField">
                        <label class="taxLabel" for="taxIncome">Annual Income ($)</label>
                        <input id="taxIncome" class="taxInput" type="number" inputmode="decimal" min="0" step="0.01" value="75000" required>
                    </div>

                    <div class="taxField">
                        <label class="taxLabel" for="taxStatus">Filing Status</label>
                        <select id="taxStatus" class="taxInput" required>
                            <option value="single" selected>Single</option>
                            <option value="mfj">Married Filing Jointly</option>
                            <option value="hoh">Head of Household</option>
                            <option value="mfs">Married Filing Separately</option>
                        </select>
                    </div>

                    <div class="taxField">
                        <label class="taxLabel" for="taxStdDed">Standard Deduction ($)</label>
                        <input id="taxStdDed" class="taxInput" type="number" inputmode="decimal" min="0" step="0.01" value="13850" required>
                    </div>

                    <div class="taxField">
                        <label class="taxLabel" for="taxAddDed">Additional Deductions ($)</label>
                        <input id="taxAddDed" class="taxInput" type="number" inputmode="decimal" min="0" step="0.01" value="0">
                    </div>

                    <div class="taxBtnRow">
                        <button class="taxBtn taxBtnPrimary" type="submit">Calculate Tax</button>
                        <button class="taxBtn taxBtnGhost" type="button" id="taxReset">Reset</button>
                    </div>
                </div>

                <div id="taxError" class="taxError" aria-live="polite"></div>
            </form>

            <div class="taxCard" id="taxOut" style="display:none;">
                <div class="taxCardTop">
                    <div class="taxCardTitle">
                        <span class="taxIcon taxIconRing" aria-hidden="true">◯</span>
                        Tax Calculation
                    </div>
                </div>

                <div class="taxOutBox">
                    <div class="taxOutKey">Estimated Tax</div>
                    <div class="taxOutVal" id="taxEstimated">—</div>
                    <div class="taxOutExplain" id="taxExplain">—</div>
                </div>

                <button type="button" class="taxCopyBtn" id="taxCopy">Copy Result</button>
            </div>
        </div>
    </div>

    <style>
        .taxWrap { max-width: 1100px; margin: 10px auto 0 auto; }
        .taxGrid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        @media (max-width: 980px) { .taxGrid { grid-template-columns: 1fr; } }

        .taxCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
        }

        .taxCardTop { padding-bottom: 12px; margin-bottom: 14px; border-bottom: 1px solid #eef2f7; }
        .taxCardTitle {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            color: #0f172a;
            font-size: 18px;
            letter-spacing: -0.01em;
        }

        .taxIcon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-weight: 900;
            background: rgba(37, 99, 235, 0.10);
            color: #2563eb;
        }
        .taxIconRing { background: rgba(99, 102, 241, 0.10); color: #6366f1; }

        .taxFields { display: grid; gap: 12px; }
        .taxField { display: grid; gap: 6px; }
        .taxLabel {
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .taxInput {
            width: 100%;
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
        }
        .taxInput:focus {
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.14);
            background: #ffffff;
        }

        .taxBtnRow { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 6px; }
        .taxBtn {
            border-radius: 12px;
            height: 50px;
            font-weight: 900;
            font-size: 15px;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .taxBtnPrimary {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: #ffffff;
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.22);
        }
        .taxBtnGhost { background: #ffffff; border-color: #dbe4ee; color: #334155; }
        .taxBtn:active { transform: translateY(1px); }

        .taxError {
            display: none;
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
        }

        .taxOutBox { border: 1px solid #eef2f7; border-radius: 14px; padding: 16px; background: #ffffff; }
        .taxOutKey {
            color: #64748b;
            font-weight: 900;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .taxOutVal {
            margin-top: 10px;
            font-size: 42px;
            font-weight: 900;
            letter-spacing: -0.03em;
            color: #0f172a;
        }
        .taxOutExplain {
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
        .taxCopyBtn {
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
            const form = document.getElementById("taxForm");
            const errorEl = document.getElementById("taxError");
            const out = document.getElementById("taxOut");

            const elIncome = document.getElementById("taxIncome");
            const elStatus = document.getElementById("taxStatus");
            const elStd = document.getElementById("taxStdDed");
            const elAdd = document.getElementById("taxAddDed");

            const outEstimated = document.getElementById("taxEstimated");
            const outExplain = document.getElementById("taxExplain");

            const resetBtn = document.getElementById("taxReset");
            const copyBtn = document.getElementById("taxCopy");

            const defaultStdDed = {
                single: 13850,
                mfj: 27700,
                hoh: 20800,
                mfs: 13850,
            };

            const brackets2023 = {
                single: [
                    { upTo: 11000, rate: 0.10 },
                    { upTo: 44725, rate: 0.12 },
                    { upTo: 95375, rate: 0.22 },
                    { upTo: 182100, rate: 0.24 },
                    { upTo: 231250, rate: 0.32 },
                    { upTo: 578125, rate: 0.35 },
                    { upTo: Infinity, rate: 0.37 },
                ],
                mfj: [
                    { upTo: 22000, rate: 0.10 },
                    { upTo: 89450, rate: 0.12 },
                    { upTo: 190750, rate: 0.22 },
                    { upTo: 364200, rate: 0.24 },
                    { upTo: 462500, rate: 0.32 },
                    { upTo: 693750, rate: 0.35 },
                    { upTo: Infinity, rate: 0.37 },
                ],
                hoh: [
                    { upTo: 15700, rate: 0.10 },
                    { upTo: 59850, rate: 0.12 },
                    { upTo: 95350, rate: 0.22 },
                    { upTo: 182100, rate: 0.24 },
                    { upTo: 231250, rate: 0.32 },
                    { upTo: 578100, rate: 0.35 },
                    { upTo: Infinity, rate: 0.37 },
                ],
                mfs: [
                    { upTo: 11000, rate: 0.10 },
                    { upTo: 44725, rate: 0.12 },
                    { upTo: 95375, rate: 0.22 },
                    { upTo: 182100, rate: 0.24 },
                    { upTo: 231250, rate: 0.32 },
                    { upTo: 346875, rate: 0.35 },
                    { upTo: Infinity, rate: 0.37 },
                ],
            };

            function showError(message) {
                errorEl.textContent = message || "";
                errorEl.style.display = message ? "block" : "none";
            }

            function calcProgressiveTax(taxableIncome, statusKey) {
                const brackets = brackets2023[statusKey] || brackets2023.single;
                let remaining = taxableIncome;
                let lastCap = 0;
                let tax = 0;

                for (const b of brackets) {
                    const cap = b.upTo;
                    const band = Math.max(0, Math.min(remaining, cap - lastCap));
                    tax += band * b.rate;
                    remaining -= band;
                    lastCap = cap;
                    if (remaining <= 0) break;
                }
                return tax;
            }

            function compute() {
                const income = Math.max(0, toNumber(elIncome.value));
                const status = String(elStatus.value || "single");
                const std = Math.max(0, toNumber(elStd.value));
                const add = Math.max(0, toNumber(elAdd.value));

                if (!Number.isFinite(income) || !Number.isFinite(std) || !Number.isFinite(add)) {
                    return { error: "Please enter valid numbers in all fields." };
                }

                const deductions = std + add;
                const taxable = Math.max(0, income - deductions);
                const tax = calcProgressiveTax(taxable, status);

                return { income, status, std, add, deductions, taxable, tax };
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

                outEstimated.textContent = nfMoney.format(r.tax);
                outExplain.textContent = `${nfMoney.format(r.income)} income - ${nfMoney.format(r.deductions)} deductions = ${nfMoney.format(r.tax)} tax`;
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

            elStatus.addEventListener("change", function () {
                const status = String(elStatus.value || "single");
                const nextStd = defaultStdDed[status];
                if (Number.isFinite(nextStd)) {
                    elStd.value = String(nextStd);
                }
            });

            form.addEventListener("submit", function (e) {
                e.preventDefault();
                render();
            });

            resetBtn.addEventListener("click", function () {
                elIncome.value = "75000";
                elStatus.value = "single";
                elStd.value = String(defaultStdDed.single);
                elAdd.value = "0";
                showError("");
                out.style.display = "none";
            });

            copyBtn.addEventListener("click", async function () {
                const r = compute();
                if (r.error) return;
                const text = [
                    `Estimated tax: ${nfMoney.format(r.tax)}`,
                    outExplain.textContent || "",
                ].filter(Boolean).join(" | ");
                const ok = await copyText(text);
                if (ok) {
                    copyBtn.textContent = "Copied";
                    setTimeout(() => (copyBtn.textContent = "Copy Result"), 1200);
                }
            });
        })();
    </script>
@endsection

