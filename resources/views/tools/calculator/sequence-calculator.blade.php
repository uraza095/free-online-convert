@extends('layouts.app', ['title' => 'Sequence Calculator - Arithmetic, Geometric, Fibonacci & Series Sums', 'platforms' => $platforms])

@section('content')
<style>
    .seqCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .seqCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .seqCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15) 0%, rgba(217, 119, 6, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .seqCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .seqCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .seqCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .seqTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .seqTabBtn {
        background: none;
        border: none;
        font-size: 13.5px;
        font-weight: 800;
        color: #64748b;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .seqTabBtn.active {
        background: #fef3c7;
        color: #d97706;
    }

    /* Form Grids */
    .seqFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .seqField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .seqField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .seqInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .seqInput:focus {
        outline: none;
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
    }

    /* Hero Banner */
    .seqHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resSeqBig {
        font-size: 38px;
        font-weight: 900;
        color: #fbbf24;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .seqStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .seqStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .seqStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .seqStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Terms Preview Strip */
    .seqTermsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px;
        margin-bottom: 24px;
        overflow-x: auto;
    }
    .seqTermsList {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 8px;
    }
    .seqTermPill {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13.5px;
        color: #0f172a;
        font-family: monospace;
    }
    .seqTermPill.highlight {
        background: #fef3c7;
        border-color: #f59e0b;
        color: #b45309;
        font-weight: 800;
    }

    .seqGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .seqGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="seqCalcWrap">
    <div class="seqCalcHeader">
        <div class="seqCalcBadge"><i class="fas fa-arrow-down-1-9"></i> Arithmetic, Geometric, Fibonacci &amp; Series Solver</div>
        <h1 class="seqCalcTitle">Sequence Calculator</h1>
        <p class="seqCalcSub">Calculate $N^{\text{th}}$ terms ($a_n$), partial sums ($S_n$), infinite series, and identify formulas for arithmetic, geometric, and recursive sequences.</p>
    </div>

    <div class="seqCalcCard">
        <!-- Tabs -->
        <div class="seqTabs">
            <button type="button" class="seqTabBtn active" id="tabSeqAP"><i class="fas fa-plus"></i> Arithmetic (AP)</button>
            <button type="button" class="seqTabBtn" id="tabSeqGP"><i class="fas fa-times"></i> Geometric (GP)</button>
            <button type="button" class="seqTabBtn" id="tabSeqFib"><i class="fas fa-seedling"></i> Fibonacci</button>
            <button type="button" class="seqTabBtn" id="tabSeqDetect"><i class="fas fa-wand-magic-sparkles"></i> Sequence Detective</button>
        </div>

        <!-- Mode 1: Arithmetic Progression -->
        <div class="seqFormGrid" id="gridSeqAP">
            <div class="seqField">
                <label for="apFirst">First Term (a₁):</label>
                <input type="number" id="apFirst" class="seqInput" value="3" step="any">
            </div>
            <div class="seqField">
                <label for="apDiff">Common Difference (d):</label>
                <input type="number" id="apDiff" class="seqInput" value="5" step="any">
            </div>
            <div class="seqField">
                <label for="apTermN">Target Term (n):</label>
                <input type="number" id="apTermN" class="seqInput" value="10" min="1" max="10000" step="1">
            </div>
        </div>

        <!-- Mode 2: Geometric Progression -->
        <div class="seqFormGrid" id="gridSeqGP" style="display: none;">
            <div class="seqField">
                <label for="gpFirst">First Term (a₁):</label>
                <input type="number" id="gpFirst" class="seqInput" value="2" step="any">
            </div>
            <div class="seqField">
                <label for="gpRatio">Common Ratio (r):</label>
                <input type="number" id="gpRatio" class="seqInput" value="3" step="any">
            </div>
            <div class="seqField">
                <label for="gpTermN">Target Term (n):</label>
                <input type="number" id="gpTermN" class="seqInput" value="8" min="1" max="1000" step="1">
            </div>
        </div>

        <!-- Mode 3: Fibonacci -->
        <div class="seqFormGrid" id="gridSeqFib" style="display: none;">
            <div class="seqField">
                <label for="fibF0">Starting Term F₀ / F₁:</label>
                <input type="number" id="fibF0" class="seqInput" value="0" step="any">
            </div>
            <div class="seqField">
                <label for="fibF1">Second Term F₁ / F₂:</label>
                <input type="number" id="fibF1" class="seqInput" value="1" step="any">
            </div>
            <div class="seqField">
                <label for="fibTermN">Target Term (n):</label>
                <input type="number" id="fibTermN" class="seqInput" value="12" min="0" max="75" step="1">
            </div>
        </div>

        <!-- Mode 4: Sequence Detective -->
        <div class="seqFormGrid" id="gridSeqDetect" style="display: none; grid-template-columns: 2fr 1fr;">
            <div class="seqField">
                <label for="detectList">Enter Sequence Terms (Comma-Separated):</label>
                <input type="text" id="detectList" class="seqInput" value="2, 5, 8, 11, 14" placeholder="e.g. 2, 5, 8, 11, 14 or 3, 6, 12, 24">
            </div>
            <div class="seqField">
                <label for="detectTermN">Find Nth Term (n):</label>
                <input type="number" id="detectTermN" class="seqInput" value="10" min="1" max="1000" step="1">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="seqHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroSeqLbl">10th Term (a₁₀)</div>
            <div class="resSeqBig" id="resSeqBig">a₁₀ = 48</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSeqSummary">a₁₀ = 3 + (10 - 1)(5) = 48 &bull; Sum of first 10 terms S₁₀ = 255</div>
        </div>

        <!-- Metrics Grid -->
        <div class="seqStatsGrid">
            <div class="seqStatBox">
                <div class="seqStatLbl" id="stSeqLbl1">Explicit Formula</div>
                <div class="seqStatVal" id="stSeqVal1" style="color: #d97706;">aₙ = 5n - 2</div>
            </div>
            <div class="seqStatBox">
                <div class="seqStatLbl" id="stSeqLbl2">Partial Sum (Sₙ)</div>
                <div class="seqStatVal" id="stSeqVal2" style="color: #0284c7;">255</div>
            </div>
            <div class="seqStatBox">
                <div class="seqStatLbl" id="stSeqLbl3">Step Constant</div>
                <div class="seqStatVal" id="stSeqVal3" style="color: #059669;">d = 5</div>
            </div>
            <div class="seqStatBox">
                <div class="seqStatLbl" id="stSeqLbl4">Recursive Form</div>
                <div class="seqStatVal" id="stSeqVal4" style="color: #9333ea;">aₙ = aₙ₋₁ + 5</div>
            </div>
        </div>

        <!-- Sequence Terms Preview Strip -->
        <div class="seqTermsBox">
            <div style="font-size: 13px; font-weight: 800; color: #334155; margin-bottom: 6px;"><i class="fas fa-list-ol" style="color: #d97706;"></i> Sequence Terms Preview:</div>
            <div class="seqTermsList" id="seqTermsList">
                <!-- Terms pills populated dynamically -->
            </div>
        </div>

        <!-- Guide Box -->
        <div class="seqGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #d97706;"></i> Sequence &amp; Series Formulas</h4>
            <ul class="seqGuideList">
                <li><strong>Arithmetic Sequence:</strong> $a_n = a_1 + (n-1)d$, $\quad S_n = \frac{n}{2}(2a_1 + (n-1)d) = \frac{n(a_1 + a_n)}{2}$.</li>
                <li><strong>Geometric Sequence:</strong> $a_n = a_1 \cdot r^{n-1}$, $\quad S_n = a_1 \frac{1 - r^n}{1 - r} \quad (r \neq 1)$.</li>
                <li><strong>Infinite Geometric Series ($|r| < 1$):</strong> $S_\infty = \frac{a_1}{1 - r}$.</li>
                <li><strong>Fibonacci Recurrence:</strong> $F_n = F_{n-1} + F_{n-2}$ with $F_0 = 0, F_1 = 1$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabSeqAP = document.getElementById('tabSeqAP');
    const tabSeqGP = document.getElementById('tabSeqGP');
    const tabSeqFib = document.getElementById('tabSeqFib');
    const tabSeqDetect = document.getElementById('tabSeqDetect');

    const gridSeqAP = document.getElementById('gridSeqAP');
    const gridSeqGP = document.getElementById('gridSeqGP');
    const gridSeqFib = document.getElementById('gridSeqFib');
    const gridSeqDetect = document.getElementById('gridSeqDetect');

    const heroSeqLbl = document.getElementById('heroSeqLbl');
    const resSeqBig = document.getElementById('resSeqBig');
    const resSeqSummary = document.getElementById('resSeqSummary');

    const stSeqLbl1 = document.getElementById('stSeqLbl1');
    const stSeqVal1 = document.getElementById('stSeqVal1');
    const stSeqLbl2 = document.getElementById('stSeqLbl2');
    const stSeqVal2 = document.getElementById('stSeqVal2');
    const stSeqLbl3 = document.getElementById('stSeqLbl3');
    const stSeqVal3 = document.getElementById('stSeqVal3');
    const stSeqLbl4 = document.getElementById('stSeqLbl4');
    const stSeqVal4 = document.getElementById('stSeqVal4');

    const seqTermsList = document.getElementById('seqTermsList');

    let mode = 'ap'; // 'ap', 'gp', 'fib', 'detect'

    function setTab(m) {
        mode = m;
        [tabSeqAP, tabSeqGP, tabSeqFib, tabSeqDetect].forEach(t => t.classList.remove('active'));
        [gridSeqAP, gridSeqGP, gridSeqFib, gridSeqDetect].forEach(g => g.style.display = 'none');

        if (m === 'ap') {
            tabSeqAP.classList.add('active');
            gridSeqAP.style.display = 'grid';
        } else if (m === 'gp') {
            tabSeqGP.classList.add('active');
            gridSeqGP.style.display = 'grid';
        } else if (m === 'fib') {
            tabSeqFib.classList.add('active');
            gridSeqFib.style.display = 'grid';
        } else if (m === 'detect') {
            tabSeqDetect.classList.add('active');
            gridSeqDetect.style.display = 'grid';
        }
        calculate();
    }

    tabSeqAP.onclick = () => setTab('ap');
    tabSeqGP.onclick = () => setTab('gp');
    tabSeqFib.onclick = () => setTab('fib');
    tabSeqDetect.onclick = () => setTab('detect');

    function renderTerms(terms, highlightIndex = -1) {
        seqTermsList.innerHTML = '';
        terms.forEach((t, i) => {
            const pill = document.createElement('div');
            pill.className = `seqTermPill ${i === highlightIndex ? 'highlight' : ''}`;
            pill.textContent = `a${i+1} = ${t.toLocaleString('en-US', { maximumFractionDigits: 4 })}`;
            seqTermsList.appendChild(pill);
        });
    }

    function calculate() {
        if (mode === 'ap') {
            const a1 = parseFloat(document.getElementById('apFirst').value) || 0;
            const d = parseFloat(document.getElementById('apDiff').value) || 0;
            const n = Math.max(1, parseInt(document.getElementById('apTermN').value) || 1);

            const an = a1 + (n - 1) * d;
            const sn = (n / 2) * (2 * a1 + (n - 1) * d);

            heroSeqLbl.textContent = `${n}th Term (a${n})`;
            resSeqBig.textContent = `a${n} = ${an.toLocaleString('en-US', { maximumFractionDigits: 4 })}`;
            resSeqSummary.textContent = `a${n} = ${a1} + (${n}-1)(${d}) = ${an} \u2022 Sum S${n} = ${sn.toLocaleString('en-US', { maximumFractionDigits: 4 })}`;

            const b = a1 - d;
            stSeqLbl1.textContent = 'Explicit Formula';
            stSeqVal1.textContent = `a\u2099 = ${d}n ${b >= 0 ? '+ ' + b : '- ' + Math.abs(b)}`;

            stSeqLbl2.textContent = `Partial Sum (S${n})`;
            stSeqVal2.textContent = sn.toLocaleString('en-US', { maximumFractionDigits: 4 });

            stSeqLbl3.textContent = 'Common Difference (d)';
            stSeqVal3.textContent = d;

            stSeqLbl4.textContent = 'Recursive Form';
            stSeqVal4.textContent = `a\u2099 = a\u2099\u208B\u2081 + ${d}`;

            const terms = [];
            const previewCount = Math.min(n, 12);
            for (let i = 1; i <= previewCount; i++) {
                terms.push(a1 + (i - 1) * d);
            }
            renderTerms(terms, n <= 12 ? n - 1 : -1);
        } else if (mode === 'gp') {
            const a1 = parseFloat(document.getElementById('gpFirst').value) || 0;
            const r = parseFloat(document.getElementById('gpRatio').value) || 0;
            const n = Math.max(1, parseInt(document.getElementById('gpTermN').value) || 1);

            const an = a1 * Math.pow(r, n - 1);
            let sn = 0;
            if (r === 1) sn = a1 * n;
            else sn = a1 * (1 - Math.pow(r, n)) / (1 - r);

            const sInf = Math.abs(r) < 1 ? (a1 / (1 - r)).toFixed(4) : 'Diverges (|r| \u2265 1)';

            heroSeqLbl.textContent = `${n}th Term (a${n})`;
            resSeqBig.textContent = `a${n} = ${an.toLocaleString('en-US', { maximumFractionDigits: 4 })}`;
            resSeqSummary.textContent = `a${n} = ${a1} \u00D7 (${r})^(${n}-1) \u2022 Sum S${n} = ${sn.toLocaleString('en-US', { maximumFractionDigits: 4 })}`;

            stSeqLbl1.textContent = 'Explicit Formula';
            stSeqVal1.textContent = `a\u2099 = ${a1} \u00D7 (${r})\u207F\u207B\u00B9`;

            stSeqLbl2.textContent = `Partial Sum (S${n})`;
            stSeqVal2.textContent = sn.toLocaleString('en-US', { maximumFractionDigits: 4 });

            stSeqLbl3.textContent = 'Infinite Sum (S\u221E)';
            stSeqVal3.textContent = sInf;

            stSeqLbl4.textContent = 'Common Ratio (r)';
            stSeqVal4.textContent = r;

            const terms = [];
            const previewCount = Math.min(n, 10);
            for (let i = 1; i <= previewCount; i++) {
                terms.push(a1 * Math.pow(r, i - 1));
            }
            renderTerms(terms, n <= 10 ? n - 1 : -1);
        } else if (mode === 'fib') {
            const f0 = parseFloat(document.getElementById('fibF0').value) || 0;
            const f1 = parseFloat(document.getElementById('fibF1').value) || 1;
            const n = Math.max(0, parseInt(document.getElementById('fibTermN').value) || 0);

            const fibSeq = [f0, f1];
            for (let i = 2; i <= Math.max(n, 12); i++) {
                fibSeq.push(fibSeq[i - 1] + fibSeq[i - 2]);
            }

            const targetVal = fibSeq[n];
            const sumN = fibSeq.slice(0, n + 1).reduce((acc, val) => acc + val, 0);

            heroSeqLbl.textContent = `${n}th Fibonacci Term (F${n})`;
            resSeqBig.textContent = `F${n} = ${targetVal.toLocaleString('en-US')}`;
            resSeqSummary.textContent = `F${n} = F${n-1} + F${n-2} \u2022 Cumulative Sum = ${sumN.toLocaleString('en-US')}`;

            stSeqLbl1.textContent = 'Golden Ratio (\u03A6)';
            stSeqVal1.textContent = '\u2248 1.6180339887';

            stSeqLbl2.textContent = `Cumulative Sum to F${n}`;
            stSeqVal2.textContent = sumN.toLocaleString('en-US');

            stSeqLbl3.textContent = `Preceding Term F${n-1 >= 0 ? n-1 : 0}`;
            stSeqVal3.textContent = (n > 0 ? fibSeq[n - 1] : 0).toLocaleString('en-US');

            stSeqLbl4.textContent = 'Ratio Fₙ / Fₙ₋₁';
            stSeqVal4.textContent = n > 1 ? (fibSeq[n] / fibSeq[n - 1]).toFixed(6) : 'N/A';

            renderTerms(fibSeq.slice(0, Math.min(n + 1, 14)), n <= 13 ? n : -1);
        } else if (mode === 'detect') {
            const rawStr = document.getElementById('detectList').value;
            const targetN = Math.max(1, parseInt(document.getElementById('detectTermN').value) || 1);
            const nums = rawStr.split(/[,;\s]+/).map(s => parseFloat(s.trim())).filter(n => !isNaN(n));

            if (nums.length < 2) {
                resSeqBig.textContent = 'Enter at least 2 terms';
                return;
            }

            // Check AP
            let isAP = true;
            const d = nums[1] - nums[0];
            for (let i = 2; i < nums.length; i++) {
                if (Math.abs((nums[i] - nums[i - 1]) - d) > 0.0001) {
                    isAP = false;
                    break;
                }
            }

            // Check GP
            let isGP = nums[0] !== 0;
            const r = nums[0] !== 0 ? (nums[1] / nums[0]) : 0;
            if (isGP) {
                for (let i = 2; i < nums.length; i++) {
                    if (nums[i - 1] === 0 || Math.abs((nums[i] / nums[i - 1]) - r) > 0.0001) {
                        isGP = false;
                        break;
                    }
                }
            }

            if (isAP) {
                const an = nums[0] + (targetN - 1) * d;
                heroSeqLbl.textContent = `Detected Arithmetic Sequence \u2022 Term a${targetN}`;
                resSeqBig.textContent = `a${targetN} = ${an.toFixed(4)}`;
                resSeqSummary.textContent = `Common Difference d = ${d} \u2022 Formula: a\u2099 = ${d}n ${nums[0] - d >= 0 ? '+ ' + (nums[0] - d) : '- ' + Math.abs(nums[0] - d)}`;

                stSeqLbl1.textContent = 'Type Identified';
                stSeqVal1.textContent = 'Arithmetic (AP)';

                stSeqLbl2.textContent = 'Common Diff (d)';
                stSeqVal2.textContent = d;

                stSeqLbl3.textContent = `Solved a${targetN}`;
                stSeqVal3.textContent = an.toFixed(4);

                stSeqLbl4.textContent = 'Explicit Rule';
                stSeqVal4.textContent = `a\u2099 = ${nums[0]} + (n-1)(${d})`;
            } else if (isGP) {
                const an = nums[0] * Math.pow(r, targetN - 1);
                heroSeqLbl.textContent = `Detected Geometric Sequence \u2022 Term a${targetN}`;
                resSeqBig.textContent = `a${targetN} = ${an.toFixed(4)}`;
                resSeqSummary.textContent = `Common Ratio r = ${r} \u2022 Formula: a\u2099 = ${nums[0]} \u00D7 (${r})\u207F\u207B\u00B9`;

                stSeqLbl1.textContent = 'Type Identified';
                stSeqVal1.textContent = 'Geometric (GP)';

                stSeqLbl2.textContent = 'Common Ratio (r)';
                stSeqVal2.textContent = r;

                stSeqLbl3.textContent = `Solved a${targetN}`;
                stSeqVal3.textContent = an.toFixed(4);

                stSeqLbl4.textContent = 'Explicit Rule';
                stSeqVal4.textContent = `a\u2099 = ${nums[0]} \u00D7 (${r})\u207F\u207B\u00B9`;
            } else {
                heroSeqLbl.textContent = 'Non-Linear / Complex Sequence';
                resSeqBig.textContent = 'Custom Sequence';
                resSeqSummary.textContent = 'Neither constant difference nor constant ratio detected across provided terms.';

                stSeqLbl1.textContent = 'Type';
                stSeqVal1.textContent = 'Custom / Non-AP-GP';

                stSeqLbl2.textContent = 'Terms Count';
                stSeqVal2.textContent = nums.length;

                stSeqLbl3.textContent = 'First Term';
                stSeqVal3.textContent = nums[0];

                stSeqLbl4.textContent = 'Last Provided';
                stSeqVal4.textContent = nums[nums.length - 1];
            }

            renderTerms(nums);
        }
    }

    document.querySelectorAll('.seqInput').forEach(inp => inp.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
