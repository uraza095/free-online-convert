@extends('layouts.app', ['title' => ($tool['label'] ?? 'Stock Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="stockWrap">
        <div class="stockGrid">
            <form id="stockForm" class="stockCard" autocomplete="off">
                <div class="stockCardTop">
                    <div class="stockCardTitle">
                        <span class="stockIcon" aria-hidden="true">▦</span>
                        Calculate Stock Returns
                    </div>
                </div>

                <div class="stockFields">
                    <div class="stockField">
                        <label class="stockLabel" for="stShares">Number of Shares</label>
                        <input id="stShares" class="stockInput" type="number" inputmode="decimal" min="0" step="0.01" value="100" required>
                    </div>

                    <div class="stockField">
                        <label class="stockLabel" for="stBuy">Purchase Price per Share ($)</label>
                        <input id="stBuy" class="stockInput" type="number" inputmode="decimal" min="0" step="0.01" value="50" required>
                    </div>

                    <div class="stockField">
                        <label class="stockLabel" for="stNow">Current Price per Share ($)</label>
                        <input id="stNow" class="stockInput" type="number" inputmode="decimal" min="0" step="0.01" value="65" required>
                    </div>

                    <div class="stockField">
                        <label class="stockLabel" for="stDiv">Total Dividends Received ($)</label>
                        <input id="stDiv" class="stockInput" type="number" inputmode="decimal" min="0" step="0.01" value="200">
                    </div>

                    <div class="stockField">
                        <label class="stockLabel" for="stYears">Holding Period (Years)</label>
                        <input id="stYears" class="stockInput" type="number" inputmode="decimal" min="0" step="0.01" value="2">
                    </div>

                    <div class="stockBtnRow">
                        <button class="stockBtn stockBtnPrimary" type="submit">Calculate Returns</button>
                        <button class="stockBtn stockBtnGhost" type="button" id="stReset">Reset</button>
                    </div>
                </div>

                <div id="stError" class="stockError" aria-live="polite"></div>
            </form>

            <div class="stockCard" id="stOut" style="display:none;">
                <div class="stockCardTop">
                    <div class="stockCardTitle">
                        <span class="stockIcon stockIconRing" aria-hidden="true">◯</span>
                        Stock Analysis
                    </div>
                </div>

                <div class="stockOutBox">
                    <div class="stockOutKey">Total Return</div>
                    <div class="stockOutVal" id="stTotalReturn">—</div>
                    <div class="stockOutExplain" id="stExplain">—</div>
                </div>

                <button type="button" class="stockCopyBtn" id="stCopy">Copy Result</button>
            </div>
        </div>
    </div>

    <style>
        .stockWrap {
            max-width: 1100px;
            margin: 10px auto 0 auto;
        }

        .stockGrid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        @media (max-width: 980px) {
            .stockGrid {
                grid-template-columns: 1fr;
            }
        }

        .stockCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            padding: 18px;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
        }

        .stockCardTop {
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 1px solid #eef2f7;
        }

        .stockCardTitle {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 900;
            color: #0f172a;
            font-size: 18px;
            letter-spacing: -0.01em;
        }

        .stockIcon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            font-weight: 900;
            background: rgba(37, 99, 235, 0.10);
            color: #2563eb;
        }

        .stockIconRing {
            background: rgba(99, 102, 241, 0.10);
            color: #6366f1;
        }

        .stockFields {
            display: grid;
            gap: 12px;
        }

        .stockField {
            display: grid;
            gap: 6px;
        }

        .stockLabel {
            font-size: 12px;
            font-weight: 800;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stockInput {
            width: 100%;
            border: 1px solid #dbe4ee;
            border-radius: 12px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
            color: #0f172a;
        }

        .stockInput:focus {
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 12px 30px rgba(37, 99, 235, 0.14);
            background: #ffffff;
        }

        .stockBtnRow {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 6px;
        }

        .stockBtn {
            border-radius: 12px;
            height: 50px;
            font-weight: 900;
            font-size: 15px;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .stockBtnPrimary {
            background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
            color: #ffffff;
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.22);
        }

        .stockBtnGhost {
            background: #ffffff;
            border-color: #dbe4ee;
            color: #334155;
        }

        .stockBtn:active {
            transform: translateY(1px);
        }

        .stockError {
            display: none;
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 13px;
        }

        .stockOutBox {
            border: 1px solid #eef2f7;
            border-radius: 14px;
            padding: 16px;
            background: #ffffff;
        }

        .stockOutKey {
            color: #64748b;
            font-weight: 900;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .stockOutVal {
            margin-top: 10px;
            font-size: 42px;
            font-weight: 900;
            letter-spacing: -0.03em;
            color: #0f172a;
        }

        .stockOutExplain {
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

        .stockCopyBtn {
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
            const form = document.getElementById("stockForm");
            const errorEl = document.getElementById("stError");
            const out = document.getElementById("stOut");

            const elShares = document.getElementById("stShares");
            const elBuy = document.getElementById("stBuy");
            const elNow = document.getElementById("stNow");
            const elDiv = document.getElementById("stDiv");
            const elYears = document.getElementById("stYears");
            const resetBtn = document.getElementById("stReset");
            const copyBtn = document.getElementById("stCopy");

            const outTotal = document.getElementById("stTotalReturn");
            const outExplain = document.getElementById("stExplain");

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
                const buy = clampNonNeg(toNumber(elBuy.value));
                const now = clampNonNeg(toNumber(elNow.value));
                const div = clampNonNeg(toNumber(elDiv.value));
                const years = clampNonNeg(toNumber(elYears.value));

                if (!Number.isFinite(shares) || !Number.isFinite(buy) || !Number.isFinite(now) || !Number.isFinite(div) || !Number.isFinite(years)) {
                    return { error: "Please enter valid numbers in all fields." };
                }

                const invested = shares * buy;
                const currentValue = shares * now;
                const totalReturn = (currentValue - invested) + div;

                let annualized = null;
                if (invested > 0 && years > 0) {
                    const multiple = (currentValue + div) / invested;
                    if (multiple > 0) {
                        annualized = (Math.pow(multiple, 1 / years) - 1) * 100;
                    }
                }

                return { shares, buy, now, div, years, invested, currentValue, totalReturn, annualized };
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

                outTotal.textContent = nfMoney.format(r.totalReturn);

                const investedFmt = nfMoney.format(r.invested);
                const currentFmt = nfMoney.format(r.currentValue);
                const divFmt = nfMoney.format(r.div);
                const returnFmt = nfMoney.format(r.totalReturn);

                let extra = "";
                if (Number.isFinite(r.annualized)) {
                    extra = ` Annualized return: ${nf.format(r.annualized)}%.`;
                }

                outExplain.textContent = `${nf.format(r.shares)} shares: ${investedFmt} → ${currentFmt} + ${divFmt} dividends = ${returnFmt} total return.${extra}`.trim();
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
                elBuy.value = "50";
                elNow.value = "65";
                elDiv.value = "200";
                elYears.value = "2";
                showError("");
                out.style.display = "none";
            });

            copyBtn.addEventListener("click", async function () {
                const text = outExplain.textContent ? `${outTotal.textContent} - ${outExplain.textContent}` : outTotal.textContent;
                const ok = await copyText(text);
                if (ok) {
                    copyBtn.textContent = "Copied";
                    setTimeout(() => (copyBtn.textContent = "Copy Result"), 1200);
                }
            });
        })();
    </script>
@endsection

