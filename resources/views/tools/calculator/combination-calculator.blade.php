@extends('layouts.app', ['title' => 'Combination Calculator (nCr) - Binomial Coefficient & Pascal\'s Triangle', 'platforms' => $platforms])

@section('content')
<style>
    .combCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .combCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .combCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(147, 51, 234, 0.15) 0%, rgba(126, 34, 206, 0.15) 100%);
        color: #9333ea;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .combCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .combCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .combCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .combTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .combTabBtn {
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
    .combTabBtn.active {
        background: #f3e8ff;
        color: #9333ea;
    }

    /* Form Grids */
    .combFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .combField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .combField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .combInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .combInput:focus {
        outline: none;
        border-color: #9333ea;
        box-shadow: 0 0 0 3px rgba(147, 51, 234, 0.15);
    }

    /* Hero Banner */
    .combHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resCombBig {
        font-size: 38px;
        font-weight: 900;
        color: #c084fc;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
        word-break: break-all;
    }

    /* Metrics Grid */
    .combStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .combStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .combStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .combStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Step-by-Step Box */
    .combStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .combStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .combStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #9333ea;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .combStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    /* Pascal Triangle visual */
    .pascalRowPills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        margin-bottom: 24px;
    }
    .pascalPill {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }
    .pascalPill.active {
        background: #9333ea;
        color: #ffffff;
        border-color: #9333ea;
    }

    .combGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .combGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="combCalcWrap">
    <div class="combCalcHeader">
        <div class="combCalcBadge"><i class="fas fa-cubes"></i> Binomial Coefficients &amp; Combinatorics Engine</div>
        <h1 class="combCalcTitle">Combination Calculator</h1>
        <p class="combCalcSub">Calculate combinations without repetition ($\binom{n}{r}$ or $nCr$), multiset combinations with repetition ($\binom{n+r-1}{r}$), and Pascal's Triangle coefficients.</p>
    </div>

    <div class="combCalcCard">
        <!-- Tabs -->
        <div class="combTabs">
            <button type="button" class="combTabBtn active" id="tabCombNoRep"><i class="fas fa-lock"></i> Without Repetition (nCr)</button>
            <button type="button" class="combTabBtn" id="tabCombWithRep"><i class="fas fa-repeat"></i> With Repetition (Multiset)</button>
        </div>

        <!-- Form Inputs -->
        <div class="combFormGrid">
            <div class="combField">
                <label for="cbTotalN">Total Number of Items (n):</label>
                <input type="number" id="cbTotalN" class="combInput" value="10" min="0" max="1000" step="1">
            </div>
            <div class="combField">
                <label for="cbSampleR">Number of Items to Choose (r):</label>
                <input type="number" id="cbSampleR" class="combInput" value="4" min="0" max="1000" step="1">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="combHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroCombLbl">Total Possible Combinations (nCr)</div>
            <div class="resCombBig" id="resCombBig">210</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resCombSummary">C(10, 4) = 10! / (4! &times; 6!) = 210 distinct subsets</div>
        </div>

        <!-- Metrics Grid -->
        <div class="combStatsGrid">
            <div class="combStatBox">
                <div class="combStatLbl">Combinations (nCr)</div>
                <div class="combStatVal" id="stNcr" style="color: #9333ea;">210</div>
            </div>
            <div class="combStatBox">
                <div class="combStatLbl">Permutations (nPr)</div>
                <div class="combStatVal" id="stNpr" style="color: #db2777;">5,040</div>
            </div>
            <div class="combStatBox">
                <div class="combStatLbl">Symmetric Pair C(n, n-r)</div>
                <div class="combStatVal" id="stSymm" style="color: #0284c7;">C(10, 6) = 210</div>
            </div>
            <div class="combStatBox">
                <div class="combStatLbl">Pascal Row Sum (2ⁿ)</div>
                <div class="combStatVal" id="stRowSum" style="color: #059669;">2¹⁰ = 1,024</div>
            </div>
        </div>

        <!-- Pascal Triangle Row Visualizer -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-triangle" style="color: #9333ea;"></i> Pascal's Triangle Row (n = <span id="pascalNVal">10</span>):</div>
        <div class="pascalRowPills" id="pascalPillsContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #9333ea;"></i> Step-by-Step Combinatorial Derivation:</div>
        <div class="combStepBox" id="combStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="combGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #9333ea;"></i> Fundamental Combinatorial Theorems</h4>
            <ul class="combGuideList">
                <li><strong>Symmetry Property:</strong> $\binom{n}{r} = \binom{n}{n-r}$. Choosing $r$ items to include is mathematically identical to choosing $n-r$ items to exclude.</li>
                <li><strong>Pascal's Identity:</strong> $\binom{n}{r} = \binom{n-1}{r-1} + \binom{n-1}{r}$.</li>
                <li><strong>Multiset Combinations (With Repetition):</strong> $\binom{n+r-1}{r} = \frac{(n+r-1)!}{r!(n-1)!}$.</li>
                <li><strong>Sum of Binomial Coefficients:</strong> $\sum_{k=0}^{n} \binom{n}{k} = 2^n$ (the total number of all possible subsets of an $n$-element set).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabCombNoRep = document.getElementById('tabCombNoRep');
    const tabCombWithRep = document.getElementById('tabCombWithRep');

    const cbTotalN = document.getElementById('cbTotalN');
    const cbSampleR = document.getElementById('cbSampleR');

    const heroCombLbl = document.getElementById('heroCombLbl');
    const resCombBig = document.getElementById('resCombBig');
    const resCombSummary = document.getElementById('resCombSummary');

    const stNcr = document.getElementById('stNcr');
    const stNpr = document.getElementById('stNpr');
    const stSymm = document.getElementById('stSymm');
    const stRowSum = document.getElementById('stRowSum');

    const pascalNVal = document.getElementById('pascalNVal');
    const pascalPillsContainer = document.getElementById('pascalPillsContainer');
    const combStepContainer = document.getElementById('combStepContainer');

    let mode = 'norep'; // 'norep', 'withrep'

    tabCombNoRep.onclick = () => {
        mode = 'norep';
        tabCombNoRep.classList.add('active');
        tabCombWithRep.classList.remove('active');
        heroCombLbl.textContent = 'Combinations Without Repetition (nCr)';
        calculate();
    };

    tabCombWithRep.onclick = () => {
        mode = 'withrep';
        tabCombWithRep.classList.add('active');
        tabCombNoRep.classList.remove('active');
        heroCombLbl.textContent = 'Combinations With Repetition (Multiset)';
        calculate();
    };

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'combStepItem';
        div.innerHTML = `
            <div class="combStepNum">${num}</div>
            <div class="combStepText">${text}</div>
        `;
        combStepContainer.appendChild(div);
    }

    function bigIntFactorial(n) {
        let res = 1n;
        for (let i = 2n; i <= BigInt(n); i++) res *= i;
        return res;
    }

    function nCrBigInt(n, r) {
        if (r < 0 || r > n) return 0n;
        if (r === 0 || r === n) return 1n;
        if (r > n / 2) r = n - r;

        let num = 1n;
        let den = 1n;
        for (let i = 1; i <= r; i++) {
            num *= BigInt(n - i + 1);
            den *= BigInt(i);
        }
        return num / den;
    }

    function calculate() {
        combStepContainer.innerHTML = '';

        const n = parseInt(cbTotalN.value) || 0;
        const r = parseInt(cbSampleR.value) || 0;

        if (n < 0 || r < 0) {
            resCombBig.textContent = 'Inputs must be non-negative';
            return;
        }

        pascalNVal.textContent = n;

        if (mode === 'norep') {
            if (r > n) {
                resCombBig.textContent = '0 (r cannot be greater than n)';
                resCombSummary.textContent = `Choosing ${r} distinct items from a set of ${n} items yields 0 combinations.`;
                stNcr.textContent = '0';
                stNpr.textContent = '0';
                stSymm.textContent = 'N/A';
                stRowSum.textContent = `2^${n} = ${(2n ** BigInt(n)).toLocaleString('en-US')}`;
                return;
            }

            const ncr = nCrBigInt(n, r);
            const rFac = bigIntFactorial(r);
            const npr = ncr * rFac;
            const rowSum = 2n ** BigInt(n);

            resCombBig.textContent = ncr.toLocaleString('en-US');
            resCombSummary.textContent = `C(${n}, ${r}) = ${n}! / (${r}! \u00D7 ${n-r}!) = ${ncr.toLocaleString('en-US')} subsets`;

            stNcr.textContent = ncr.toLocaleString('en-US');
            stNpr.textContent = npr.toLocaleString('en-US');
            stSymm.textContent = `C(${n}, ${n-r}) = ${ncr.toLocaleString('en-US')}`;
            stRowSum.textContent = `2^${n} = ${rowSum.toLocaleString('en-US')}`;

            addStep(1, `Binomial Coefficient Formula: <strong>nCr = n! / (r! &times; (n - r)!)</strong>.`);
            addStep(2, `Substitute values: <strong>${n}! / (${r}! &times; ${n-r}!)</strong>.`);
            addStep(3, `Calculated Result: <strong>${ncr.toLocaleString('en-US')} unique combinations</strong>.`);

            // Generate Pascal Row
            pascalPillsContainer.innerHTML = '';
            if (n <= 15) {
                for (let k = 0; k <= n; k++) {
                    const pill = document.createElement('span');
                    pill.className = `pascalPill ${k === r ? 'active' : ''}`;
                    pill.textContent = nCrBigInt(n, k).toLocaleString('en-US');
                    pascalPillsContainer.appendChild(pill);
                }
            } else {
                pascalPillsContainer.innerHTML = `<span style="font-size: 13px; color: #64748b;">(Row size ${n+1} too large for inline display)</span>`;
            }
        } else if (mode === 'withrep') {
            const multisetN = n + r - 1;
            const multisetK = r;
            const combWithRep = n === 0 && r === 0 ? 1n : (n === 0 ? 0n : nCrBigInt(multisetN, multisetK));

            resCombBig.textContent = combWithRep.toLocaleString('en-US');
            resCombSummary.textContent = `CR(${n}, ${r}) = C(${n}+${r}-1, ${r}) = C(${multisetN}, ${r}) = ${combWithRep.toLocaleString('en-US')}`;

            stNcr.textContent = combWithRep.toLocaleString('en-US');
            stNpr.textContent = 'N/A (Multiset)';
            stSymm.textContent = `C(${multisetN}, ${multisetN-multisetK})`;
            stRowSum.textContent = 'N/A';

            addStep(1, `Multiset (Stars and Bars) Formula: <strong>CR(n, r) = (n + r - 1)! / (r! &times; (n - 1)!)</strong>.`);
            addStep(2, `Equivalent to Standard Combination: <strong>C(${n + r - 1}, ${r})</strong>.`);
            addStep(3, `Total Multiset Selections: <strong>${combWithRep.toLocaleString('en-US')}</strong>.`);
        }
    }

    [cbTotalN, cbSampleR].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
