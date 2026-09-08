@extends('layouts.app', ['title' => ($tool['label'] ?? 'Investment Return Calculator') . ' - Free Online Tool', 'platforms' => $platforms])

@section('content')
    @include('tools.calculator._shared')

    <div class="ircWrap">
        <div class="ircGrid">
            <form id="ircForm" class="ircCard ircInputs" autocomplete="off">
                <div class="ircCardTop">
                    <div class="ircCardTitle">Inputs</div>
                </div>

                <div class="ircFields">
                    <div class="ircField">
                        <label class="ircLabel" for="ircInitial">Initial investment ($)</label>
                        <input id="ircInitial" class="ircInput" type="number" inputmode="decimal" min="0" step="0.01" value="10000" required>
                    </div>

                    <div class="ircField">
                        <label class="ircLabel" for="ircRate">Annual return rate (%)</label>
                        <input id="ircRate" class="ircInput" type="number" inputmode="decimal" step="0.01" value="8" required>
                    </div>

                    <div class="ircField">
                        <label class="ircLabel" for="ircYears">Years</label>
                        <input id="ircYears" class="ircInput" type="number" inputmode="numeric" min="1" step="1" value="10" required>
                    </div>

                    <div class="ircField">
                        <label class="ircLabel" for="ircContrib">Extra contribution ($)</label>
                        <input id="ircContrib" class="ircInput" type="number" inputmode="decimal" min="0" step="0.01" value="0">
                    </div>

                    <div class="ircField">
                        <label class="ircLabel" for="ircFreq">Contribution frequency</label>
                        <select id="ircFreq" class="ircInput">
                            <option value="annual" selected>Annual (once per year)</option>
                            <option value="monthly">Monthly</option>
                        </select>
                    </div>

                    <div class="ircBtnRow">
                        <button class="ircBtn ircBtnPrimary" type="submit">Calculate</button>
                        <button class="ircBtn ircBtnGhost" type="button" id="ircReset">Reset</button>
                    </div>
                </div>

                <div id="ircError" class="ircError" aria-live="polite"></div>
            </form>

            <div class="ircCard ircResults" id="ircResults" style="display:none;">
                <div class="ircCardTop">
                    <div class="ircCardTitle">Results</div>
                </div>

                <div class="ircResultTop">
                    <div class="ircResultK">Future value</div>
                    <div class="ircResultV" id="ircFuture">—</div>
                    <div class="ircExplain" id="ircExplain">—</div>
                    <div class="ircMetaLine">
                        <span>Total invested: <strong id="ircInvested">—</strong></span>
                        <span>Total growth: <strong id="ircGrowth">—</strong></span>
                    </div>
                </div>

                <div class="ircActionRow">
                    <button type="button" class="ircSmallBtn" id="ircCopy">Copy result</button>
                    <button type="button" class="ircSmallBtn" id="ircPdf">Download PDF</button>
                    <button type="button" class="ircSmallBtn" id="ircCsv">Download Excel</button>
                </div>

                <div class="ircSectionTitle">Growth over time</div>
                <div class="ircChartWrap">
                    <div class="ircLegend">
                        <div class="ircLegItem"><span class="ircSwatch ircSwStart"></span> Starting amount</div>
                        <div class="ircLegItem"><span class="ircSwatch ircSwContrib"></span> Contributions</div>
                        <div class="ircLegItem"><span class="ircSwatch ircSwInt"></span> Interest</div>
                    </div>
                    <div class="ircChart" id="ircChart"></div>
                </div>

                <div class="ircSectionTitle">Year-by-year breakdown</div>
                <div class="ircTableWrap">
                    <table class="ircTable">
                        <thead>
                            <tr>
                                <th>Year</th>
                                <th>Start balance</th>
                                <th>Contributions</th>
                                <th>Growth</th>
                                <th>End balance</th>
                            </tr>
                        </thead>
                        <tbody id="ircTbody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <style>
        .ircWrap { max-width: 1150px; margin: 12px auto 0 auto; }
        .ircGrid { display: grid; grid-template-columns: 320px 1fr; gap: 18px; align-items: start; }
        @media (max-width: 980px) { .ircGrid { grid-template-columns: 1fr; } }

        .ircCard {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: 0 14px 36px rgba(15, 23, 42, 0.06);
            padding: 14px;
        }

        .ircCardTop { padding: 6px 6px 12px 6px; border-bottom: 1px solid #eef2f7; margin-bottom: 12px; }
        .ircCardTitle { font-weight: 900; color: #0f172a; font-size: 14px; letter-spacing: 0.02em; }

        .ircFields { display: grid; gap: 10px; }
        .ircField { display: grid; gap: 6px; }

        .ircLabel {
            font-size: 11px;
            font-weight: 900;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .ircInput {
            width: 100%;
            border: 1px solid #dbe4ee;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 14px;
            outline: none;
            background: #ffffff;
            color: #0f172a;
        }

        .ircInput:focus { border-color: rgba(37, 99, 235, 0.35); box-shadow: 0 10px 26px rgba(37, 99, 235, 0.12); }

        .ircBtnRow { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 4px; }
        .ircBtn { height: 44px; border-radius: 10px; font-weight: 900; cursor: pointer; border: 1px solid transparent; }
        .ircBtnPrimary { background: #2563eb; color: #fff; box-shadow: 0 14px 28px rgba(37,99,235,0.18); }
        .ircBtnGhost { background: #fff; color: #334155; border-color: #dbe4ee; }

        .ircError {
            display: none;
            margin-top: 12px;
            background: rgba(239, 68, 68, 0.10);
            border: 1px solid rgba(239, 68, 68, 0.22);
            color: #991b1b;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 700;
        }

        .ircResultTop { padding: 6px 6px 10px 6px; }
        .ircResultK { font-size: 11px; font-weight: 900; color: #64748b; text-transform: uppercase; letter-spacing: 0.08em; }
        .ircResultV { margin-top: 6px; font-size: 40px; font-weight: 900; letter-spacing: -0.03em; color: #0f172a; }
        .ircExplain { margin-top: 6px; color: #334155; font-size: 13px; font-weight: 700; }
        .ircMetaLine { margin-top: 8px; display: flex; gap: 16px; flex-wrap: wrap; color: #475569; font-size: 13px; }
        .ircMetaLine strong { color: #0f172a; }

        .ircActionRow { display: flex; gap: 10px; flex-wrap: wrap; padding: 8px 6px 14px 6px; border-bottom: 1px solid #eef2f7; }
        .ircSmallBtn {
            height: 34px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid #dbe4ee;
            background: #ffffff;
            color: #0f172a;
            font-weight: 900;
            font-size: 12px;
            cursor: pointer;
        }

        .ircSectionTitle { margin: 14px 6px 10px 6px; font-weight: 900; color: #0f172a; font-size: 13px; }

        .ircChartWrap { padding: 0 6px 8px 6px; }
        .ircLegend { display: flex; gap: 14px; flex-wrap: wrap; align-items: center; margin-bottom: 10px; color: #334155; font-weight: 800; font-size: 12px; }
        .ircLegItem { display: flex; align-items: center; gap: 8px; }
        .ircSwatch { width: 14px; height: 10px; border-radius: 3px; display: inline-block; }
        .ircSwStart { background: #3b82f6; }
        .ircSwContrib { background: #22c55e; }
        .ircSwInt { background: #ef4444; }

        .ircChart {
            height: 240px;
            border: 1px solid #eef2f7;
            border-radius: 12px;
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
            display: flex;
            align-items: flex-end;
            gap: 8px;
            padding: 10px;
            overflow-x: auto;
        }

        .ircBarCol { width: 28px; min-width: 28px; display: grid; gap: 6px; justify-items: center; }
        .ircBar { width: 100%; height: 200px; display: flex; flex-direction: column-reverse; border-radius: 8px; overflow: hidden; border: 1px solid #eef2f7; background: #ffffff; }
        .ircSeg { width: 100%; }
        .ircSegStart { background: #3b82f6; }
        .ircSegContrib { background: #22c55e; }
        .ircSegInt { background: #ef4444; }
        .ircYearLbl { font-size: 11px; font-weight: 900; color: #64748b; }

        .ircTableWrap { padding: 0 6px 6px 6px; overflow-x: auto; }
        .ircTable { width: 100%; border-collapse: collapse; min-width: 620px; }
        .ircTable th, .ircTable td { text-align: right; padding: 10px 10px; border-bottom: 1px solid #eef2f7; font-size: 13px; }
        .ircTable th { color: #64748b; font-weight: 900; font-size: 12px; text-transform: uppercase; letter-spacing: 0.06em; }
        .ircTable td:first-child, .ircTable th:first-child { text-align: left; }

        @media print {
            header, nav, footer, .site-footer { display: none !important; }
            .ircWrap { max-width: none; margin: 0; }
            .ircGrid { grid-template-columns: 1fr; }
            .ircChart { overflow: hidden; }
            .ircActionRow { display: none; }
        }
    </style>

    <script>
        (function () {
            const form = document.getElementById("ircForm");
            const errorEl = document.getElementById("ircError");
            const resultsEl = document.getElementById("ircResults");

            const elInitial = document.getElementById("ircInitial");
            const elRate = document.getElementById("ircRate");
            const elYears = document.getElementById("ircYears");
            const elContrib = document.getElementById("ircContrib");
            const elFreq = document.getElementById("ircFreq");

            const outFuture = document.getElementById("ircFuture");
            const outExplain = document.getElementById("ircExplain");
            const outInvested = document.getElementById("ircInvested");
            const outGrowth = document.getElementById("ircGrowth");
            const tbody = document.getElementById("ircTbody");
            const chart = document.getElementById("ircChart");

            const resetBtn = document.getElementById("ircReset");
            const copyBtn = document.getElementById("ircCopy");
            const pdfBtn = document.getElementById("ircPdf");
            const csvBtn = document.getElementById("ircCsv");

            let lastModel = null;

            function showError(message) {
                errorEl.textContent = message || "";
                errorEl.style.display = message ? "block" : "none";
            }

            function clampNonNeg(n) {
                if (!Number.isFinite(n)) return NaN;
                return Math.max(0, n);
            }

            function computeModel() {
                const initial = clampNonNeg(toNumber(elInitial.value));
                const ratePct = toNumber(elRate.value);
                const years = Math.trunc(toNumber(elYears.value));
                const contrib = clampNonNeg(toNumber(elContrib.value));
                const freq = String(elFreq.value || "annual");

                if (!Number.isFinite(initial) || !Number.isFinite(ratePct) || !Number.isFinite(years) || !Number.isFinite(contrib)) {
                    return { error: "Please enter valid numbers in all fields." };
                }
                if (!(years > 0)) {
                    return { error: "Years must be 1 or more." };
                }
                if (!Number.isFinite(ratePct)) {
                    return { error: "Please enter a valid annual return rate." };
                }
                if (ratePct <= -100) {
                    return { error: "Annual return rate must be greater than -100%." };
                }

                const annualRate = ratePct / 100;
                const rows = [];

                let balance = initial;
                let totalContrib = 0;
                let cumulativeContrib = 0;

                if (freq === "monthly") {
                    const monthlyRate = annualRate / 12;
                    const months = years * 12;
                    for (let y = 1; y <= years; y++) {
                        const start = balance;
                        let contribYear = 0;
                        const beforeYear = balance;
                        for (let m = 0; m < 12; m++) {
                            balance = balance * (1 + monthlyRate);
                            balance = balance + contrib;
                            contribYear += contrib;
                        }
                        totalContrib += contribYear;
                        cumulativeContrib += contribYear;
                        const end = balance;
                        const growthYear = end - beforeYear - contribYear;
                        rows.push({ year: y, start, contributions: contribYear, growth: growthYear, end, cumulativeContrib });
                    }
                } else {
                    for (let y = 1; y <= years; y++) {
                        const start = balance;
                        balance = balance * (1 + annualRate);
                        balance = balance + contrib;
                        totalContrib += contrib;
                        cumulativeContrib += contrib;
                        const end = balance;
                        const growthYear = end - start - contrib;
                        rows.push({ year: y, start, contributions: contrib, growth: growthYear, end, cumulativeContrib });
                    }
                }

                const totalInvested = initial + totalContrib;
                const futureValue = balance;
                const totalGrowth = futureValue - totalInvested;

                return { initial, ratePct, years, contrib, freq, rows, totalInvested, futureValue, totalGrowth };
            }

            function formatRowMoney(n) {
                const v = Number.isFinite(n) ? n : 0;
                return nfMoney.format(v);
            }

            function setChart(model) {
                chart.innerHTML = "";
                const maxEnd = model.rows.reduce((m, r) => Math.max(m, r.end), 0) || 1;

                for (const r of model.rows) {
                    const principal = model.initial + (r.cumulativeContrib || 0);
                    const endClamped = Math.max(0, r.end);
                    const startSeg = Math.max(0, Math.min(model.initial, endClamped));
                    const contribSeg = Math.max(0, Math.min(principal, endClamped) - startSeg);
                    const interestSeg = Math.max(0, endClamped - (startSeg + contribSeg));

                    const hStart = (startSeg / maxEnd) * 100;
                    const hContrib = (contribSeg / maxEnd) * 100;
                    const hInt = (interestSeg / maxEnd) * 100;

                    const col = document.createElement("div");
                    col.className = "ircBarCol";

                    const bar = document.createElement("div");
                    bar.className = "ircBar";

                    const segInt = document.createElement("div");
                    segInt.className = "ircSeg ircSegInt";
                    segInt.style.height = `${hInt}%`;

                    const segContrib = document.createElement("div");
                    segContrib.className = "ircSeg ircSegContrib";
                    segContrib.style.height = `${hContrib}%`;

                    const segStart = document.createElement("div");
                    segStart.className = "ircSeg ircSegStart";
                    segStart.style.height = `${hStart}%`;

                    bar.appendChild(segInt);
                    bar.appendChild(segContrib);
                    bar.appendChild(segStart);

                    const lbl = document.createElement("div");
                    lbl.className = "ircYearLbl";
                    lbl.textContent = String(r.year);

                    col.appendChild(bar);
                    col.appendChild(lbl);
                    chart.appendChild(col);
                }
            }

            function setTable(model) {
                tbody.innerHTML = "";
                for (const r of model.rows) {
                    const tr = document.createElement("tr");
                    tr.innerHTML = `
                        <td>${r.year}</td>
                        <td>${formatRowMoney(r.start)}</td>
                        <td>${formatRowMoney(r.contributions)}</td>
                        <td>${formatRowMoney(r.growth)}</td>
                        <td>${formatRowMoney(r.end)}</td>
                    `;
                    tbody.appendChild(tr);
                }
            }

            function render() {
                const model = computeModel();
                if (model.error) {
                    showError(model.error);
                    resultsEl.style.display = "none";
                    lastModel = null;
                    return;
                }

                showError("");
                lastModel = model;
                resultsEl.style.display = "block";

                outFuture.textContent = nfMoney.format(model.futureValue);
                outExplain.textContent = `${nfMoney.format(model.initial)} at ${nf.format(model.ratePct)}% for ${nf.format(model.years)} years = ${nfMoney.format(model.futureValue)}`;
                outInvested.textContent = nfMoney.format(model.totalInvested);
                outGrowth.textContent = nfMoney.format(model.totalGrowth);

                setChart(model);
                setTable(model);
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

            function downloadBlob(filename, content, type) {
                const blob = new Blob([content], { type: type || "application/octet-stream" });
                const url = URL.createObjectURL(blob);
                const a = document.createElement("a");
                a.href = url;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                a.remove();
                URL.revokeObjectURL(url);
            }

            function buildCsv(model) {
                const lines = [];
                lines.push(["Year", "Start balance", "Contributions", "Growth", "End balance"].join(","));
                for (const r of model.rows) {
                    lines.push([r.year, r.start, r.contributions, r.growth, r.end].join(","));
                }
                return lines.join("\n");
            }

            form.addEventListener("submit", function (e) {
                e.preventDefault();
                render();
            });

            resetBtn.addEventListener("click", function () {
                elInitial.value = "10000";
                elRate.value = "8";
                elYears.value = "10";
                elContrib.value = "0";
                elFreq.value = "annual";
                showError("");
                resultsEl.style.display = "none";
                lastModel = null;
            });

            copyBtn.addEventListener("click", async function () {
                if (!lastModel) return;
                const text = [
                    `Future value: ${nfMoney.format(lastModel.futureValue)}`,
                    `Total invested: ${nfMoney.format(lastModel.totalInvested)}`,
                    `Total growth: ${nfMoney.format(lastModel.totalGrowth)}`,
                    outExplain.textContent || "",
                ].filter(Boolean).join(" | ");
                const ok = await copyText(text);
                if (ok) {
                    copyBtn.textContent = "Copied";
                    setTimeout(() => (copyBtn.textContent = "Copy result"), 1200);
                }
            });

            pdfBtn.addEventListener("click", function () {
                if (!lastModel) return;
                window.print();
            });

            csvBtn.addEventListener("click", function () {
                if (!lastModel) return;
                const csv = buildCsv(lastModel);
                downloadBlob("investment-return.csv", csv, "text/csv;charset=utf-8");
            });

            render();
        })();
    </script>
@endsection
