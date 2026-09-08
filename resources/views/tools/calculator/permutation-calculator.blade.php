@extends('layouts.app', ['title' => 'Permutation Calculator (nPr) - With & Without Repetition, Circular', 'platforms' => $platforms])

@section('content')
<style>
    .permCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .permCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .permCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(219, 39, 119, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .permCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .permCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .permCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .permTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .permTabBtn {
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
    .permTabBtn.active {
        background: #fce7f3;
        color: #db2777;
    }

    /* Form Grids */
    .permFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .permField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .permField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .permInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .permInput:focus {
        outline: none;
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Hero Banner */
    .permHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPermBig {
        font-size: 38px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
        word-break: break-all;
    }

    /* Metrics Grid */
    .permStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .permStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .permStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .permStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    /* Step-by-Step Box */
    .permStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .permStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .permStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #db2777;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .permStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .permGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .permGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="permCalcWrap">
    <div class="permCalcHeader">
        <div class="permCalcBadge"><i class="fas fa-arrow-down-a-z"></i> Combinatorics &amp; Ordered Arrangement Engine</div>
        <h1 class="permCalcTitle">Permutation Calculator</h1>
        <p class="permCalcSub">Calculate exact permutations without repetition ($nPr$), with repetition ($n^r$), circular arrangements ($(n-1)!$), and compare with combinations ($nCr$).</p>
    </div>

    <div class="permCalcCard">
        <!-- Tabs -->
        <div class="permTabs">
            <button type="button" class="permTabBtn active" id="tabPermNoRep"><i class="fas fa-lock"></i> Without Repetition (nPr)</button>
            <button type="button" class="permTabBtn" id="tabPermWithRep"><i class="fas fa-repeat"></i> With Repetition (nʳ)</button>
            <button type="button" class="permTabBtn" id="tabPermCircular"><i class="fas fa-circle-notch"></i> Circular ((n-1)!)</button>
        </div>

        <!-- Form Inputs -->
        <div class="permFormGrid">
            <div class="permField">
                <label for="pmTotalN">Total Number of Items (n):</label>
                <input type="number" id="pmTotalN" class="permInput" value="8" min="0" max="1000" step="1">
            </div>
            <div class="permField" id="fieldSampleR">
                <label for="pmSampleR">Number of Items to Choose (r):</label>
                <input type="number" id="pmSampleR" class="permInput" value="3" min="0" max="1000" step="1">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="permHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroPermLbl">Total Possible Permutations (nPr)</div>
            <div class="resPermBig" id="resPermBig">336</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resPermSummary">₈P₃ = 8! / (8-3)! = 8 &times; 7 &times; 6 = 336 ordered ways</div>
        </div>

        <!-- Metrics Grid -->
        <div class="permStatsGrid">
            <div class="permStatBox">
                <div class="permStatLbl">Permutations (nPr)</div>
                <div class="permStatVal" id="stNpr" style="color: #db2777;">336</div>
            </div>
            <div class="permStatBox">
                <div class="permStatLbl">Combinations (nCr)</div>
                <div class="permStatVal" id="stNcr" style="color: #0284c7;">56</div>
            </div>
            <div class="permStatBox">
                <div class="permStatLbl">With Repetition (nʳ)</div>
                <div class="permStatVal" id="stWithRep" style="color: #ea580c;">512</div>
            </div>
            <div class="permStatBox">
                <div class="permStatLbl">Permutation Ratio (nPr / nCr)</div>
                <div class="permStatVal" id="stRatio" style="color: #059669;">r! = 6</div>
            </div>
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #db2777;"></i> Step-by-Step Combinatorial Derivation:</div>
        <div class="permStepBox" id="permStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="permGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #db2777;"></i> Permutations vs. Combinations</h4>
            <ul class="permGuideList">
                <li><strong>Order Matters:</strong> In permutations, order is significant (e.g. $[A, B, C] \neq [C, B, A]$). In combinations, order does not matter ($[A, B, C] = [C, B, A]$).</li>
                <li><strong>Formula without Repetition:</strong> $nPr = \frac{n!}{(n-r)!} = n \times (n-1) \times \dots \times (n-r+1)$.</li>
                <li><strong>Circular Permutations:</strong> When arranging $n$ distinct objects in a circle, rotating the circle does not create a new arrangement, yielding $(n-1)!$ unique ways.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabPermNoRep = document.getElementById('tabPermNoRep');
    const tabPermWithRep = document.getElementById('tabPermWithRep');
    const tabPermCircular = document.getElementById('tabPermCircular');

    const fieldSampleR = document.getElementById('fieldSampleR');
    const pmTotalN = document.getElementById('pmTotalN');
    const pmSampleR = document.getElementById('pmSampleR');

    const heroPermLbl = document.getElementById('heroPermLbl');
    const resPermBig = document.getElementById('resPermBig');
    const resPermSummary = document.getElementById('resPermSummary');

    const stNpr = document.getElementById('stNpr');
    const stNcr = document.getElementById('stNcr');
    const stWithRep = document.getElementById('stWithRep');
    const stRatio = document.getElementById('stRatio');
    const permStepContainer = document.getElementById('permStepContainer');

    let mode = 'norep'; // 'norep', 'withrep', 'circular'

    tabPermNoRep.onclick = () => {
        mode = 'norep';
        tabPermNoRep.classList.add('active');
        tabPermWithRep.classList.remove('active');
        tabPermCircular.classList.remove('active');
        fieldSampleR.style.display = 'flex';
        heroPermLbl.textContent = 'Permutations Without Repetition (nPr)';
        calculate();
    };

    tabPermWithRep.onclick = () => {
        mode = 'withrep';
        tabPermWithRep.classList.add('active');
        tabPermNoRep.classList.remove('active');
        tabPermCircular.classList.remove('active');
        fieldSampleR.style.display = 'flex';
        heroPermLbl.textContent = 'Permutations With Repetition (nʳ)';
        calculate();
    };

    tabPermCircular.onclick = () => {
        mode = 'circular';
        tabPermCircular.classList.add('active');
        tabPermNoRep.classList.remove('active');
        tabPermWithRep.classList.remove('active');
        fieldSampleR.style.display = 'none';
        heroPermLbl.textContent = 'Circular Permutations ((n-1)!)';
        calculate();
    };

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'permStepItem';
        div.innerHTML = `
            <div class="permStepNum">${num}</div>
            <div class="permStepText">${text}</div>
        `;
        permStepContainer.appendChild(div);
    }

    function bigIntFactorial(n) {
        let res = 1n;
        for (let i = 2n; i <= BigInt(n); i++) res *= i;
        return res;
    }

    function calculate() {
        permStepContainer.innerHTML = '';

        const n = parseInt(pmTotalN.value) || 0;
        const r = parseInt(pmSampleR.value) || 0;

        if (n < 0 || r < 0) {
            resPermBig.textContent = 'Inputs must be non-negative';
            return;
        }

        if (mode === 'norep') {
            if (r > n) {
                resPermBig.textContent = '0 (r cannot be greater than n)';
                resPermSummary.textContent = `Choosing ${r} distinct items from a set of ${n} is impossible.`;
                stNpr.textContent = '0';
                stNcr.textContent = '0';
                stWithRep.textContent = 'N/A';
                stRatio.textContent = 'N/A';
                return;
            }

            let nprBig = 1n;
            const factors = [];
            for (let i = 0; i < r; i++) {
                const term = BigInt(n - i);
                nprBig *= term;
                factors.push(n - i);
            }

            const rFac = bigIntFactorial(r);
            const ncrBig = nprBig / rFac;
            const withRepBig = BigInt(n) ** BigInt(r);

            resPermBig.textContent = nprBig.toLocaleString('en-US');
            resPermSummary.textContent = `${n}P${r} = ${n}! / (${n}-${r})! = ${factors.length ? factors.join(' \u00D7 ') : '1'} = ${nprBig.toLocaleString('en-US')}`;

            stNpr.textContent = nprBig.toLocaleString('en-US');
            stNcr.textContent = ncrBig.toLocaleString('en-US');
            stWithRep.textContent = withRepBig.toLocaleString('en-US');
            stRatio.textContent = `${r}! = ${rFac.toLocaleString('en-US')}`;

            addStep(1, `Formula: <strong>nPr = n! / (n - r)!</strong> with n = ${n}, r = ${r}.`);
            addStep(2, `Expand factorials: <strong>${n}! / (${n - r})! = ${factors.length ? factors.join(' \u00D7 ') : '1'}</strong>.`);
            addStep(3, `Calculated Permutations: <strong>${nprBig.toLocaleString('en-US')} ordered arrangements</strong>.`);
        } else if (mode === 'withrep') {
            const withRepBig = BigInt(n) ** BigInt(r);

            resPermBig.textContent = withRepBig.toLocaleString('en-US');
            resPermSummary.textContent = `${n}^${r} = ${withRepBig.toLocaleString('en-US')} arrangements allowing repetition`;

            stNpr.textContent = 'N/A (Repetition Allowed)';
            stNcr.textContent = 'N/A';
            stWithRep.textContent = withRepBig.toLocaleString('en-US');
            stRatio.textContent = 'N/A';

            addStep(1, `Formula: <strong>Total Ways = nʳ</strong>.`);
            addStep(2, `Each of the ${r} positions can independently be filled by any of the ${n} items: <strong>${n}^${r}</strong>.`);
            addStep(3, `Total Arrangements: <strong>${withRepBig.toLocaleString('en-US')}</strong>.`);
        } else if (mode === 'circular') {
            if (n === 0) {
                resPermBig.textContent = '1';
                resPermSummary.textContent = '0 objects in a circle = 1 way';
                return;
            }

            const circBig = bigIntFactorial(n - 1);

            resPermBig.textContent = circBig.toLocaleString('en-US');
            resPermSummary.textContent = `Circular Permutations = (${n} - 1)! = ${n - 1}! = ${circBig.toLocaleString('en-US')}`;

            stNpr.textContent = `${bigIntFactorial(n).toLocaleString('en-US')} (Linear)`;
            stNcr.textContent = 'N/A';
            stWithRep.textContent = 'N/A';
            stRatio.textContent = `Divided by n = ${n}`;

            addStep(1, `Formula for circular arrangements: <strong>P_circular = (n - 1)!</strong>.`);
            addStep(2, `Fix 1 item to eliminate rotational symmetry: <strong>(${n} - 1)! = ${n - 1}!</strong>.`);
            addStep(3, `Total Unique Circular Arrangements: <strong>${circBig.toLocaleString('en-US')}</strong>.`);
        }
    }

    [pmTotalN, pmSampleR].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
