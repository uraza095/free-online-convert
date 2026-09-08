@extends('layouts.app', ['title' => 'Probability Calculator - Single, Two Events, Binomial & Bayes\' Theorem', 'platforms' => $platforms])

@section('content')
<style>
    .probCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .probCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .probCalcBadge {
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
    .probCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .probCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .probCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .probTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .probTabBtn {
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
    .probTabBtn.active {
        background: #e0f2fe;
        color: #0284c7;
    }

    /* Form Grids */
    .probFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .probField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .probField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .probInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .probInput:focus {
        outline: none;
        border-color: #0284c7;
        box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.15);
    }
    .probSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }

    /* Hero Banner */
    .probHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resProbBig {
        font-size: 38px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .probStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .probStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .probStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .probStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .probGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .probGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="probCalcWrap">
    <div class="probCalcHeader">
        <div class="probCalcBadge"><i class="fas fa-dice"></i> Probability Theory, Binomial &amp; Bayes Solver</div>
        <h1 class="probCalcTitle">Probability Calculator</h1>
        <p class="probCalcSub">Calculate single event chances, joint intersections ($A \cap B$) and unions ($A \cup B$), binomial series trials, and Bayesian conditional probability ($P(A|B)$).</p>
    </div>

    <div class="probCalcCard">
        <!-- Tabs -->
        <div class="probTabs">
            <button type="button" class="probTabBtn active" id="tabProbSingle"><i class="fas fa-circle-dot"></i> Single Event</button>
            <button type="button" class="probTabBtn" id="tabProbTwo"><i class="fas fa-shapes"></i> Two Events (A &amp; B)</button>
            <button type="button" class="probTabBtn" id="tabProbSeries"><i class="fas fa-repeat"></i> Repeated Trials (Binomial)</button>
            <button type="button" class="probTabBtn" id="tabProbBayes"><i class="fas fa-scale-balanced"></i> Bayes' Theorem</button>
        </div>

        <!-- Mode 1: Single Event -->
        <div class="probFormGrid" id="gridProbSingle">
            <div class="probField">
                <label for="pbFavorable">Favorable Outcomes (n(E)):</label>
                <input type="number" id="pbFavorable" class="probInput" value="3" min="0" step="1">
            </div>
            <div class="probField">
                <label for="pbTotal">Total Possible Outcomes (n(S)):</label>
                <input type="number" id="pbTotal" class="probInput" value="6" min="1" step="1">
            </div>
        </div>

        <!-- Mode 2: Two Events -->
        <div class="probFormGrid" id="gridProbTwo" style="display: none;">
            <div class="probField">
                <label for="pbPa">Probability of Event A (P(A)):</label>
                <input type="number" id="pbPa" class="probInput" value="0.5" min="0" max="1" step="0.01">
            </div>
            <div class="probField">
                <label for="pbPb">Probability of Event B (P(B)):</label>
                <input type="number" id="pbPb" class="probInput" value="0.4" min="0" max="1" step="0.01">
            </div>
            <div class="probField">
                <label for="pbRelation">Relationship Between A and B:</label>
                <select id="pbRelation" class="probSelect">
                    <option value="indep">Independent Events (P(A∩B) = P(A)×P(B))</option>
                    <option value="mut">Mutually Exclusive (P(A∩B) = 0)</option>
                </select>
            </div>
        </div>

        <!-- Mode 3: Repeated Trials (Binomial) -->
        <div class="probFormGrid" id="gridProbSeries" style="display: none;">
            <div class="probField">
                <label for="pbTrialP">Probability of Success on Single Trial (p):</label>
                <input type="number" id="pbTrialP" class="probInput" value="0.2" min="0" max="1" step="0.01">
            </div>
            <div class="probField">
                <label for="pbTrialN">Number of Trials (n):</label>
                <input type="number" id="pbTrialN" class="probInput" value="5" min="1" max="1000" step="1">
            </div>
            <div class="probField">
                <label for="pbTrialK">Exact Successes Needed (k):</label>
                <input type="number" id="pbTrialK" class="probInput" value="2" min="0" max="1000" step="1">
            </div>
        </div>

        <!-- Mode 4: Bayes Theorem -->
        <div class="probFormGrid" id="gridProbBayes" style="display: none;">
            <div class="probField">
                <label for="byPriorA">Prior Probability P(A):</label>
                <input type="number" id="byPriorA" class="probInput" value="0.01" min="0" max="1" step="0.001">
            </div>
            <div class="probField">
                <label for="byLikelihood">Likelihood P(B|A) (True Positive):</label>
                <input type="number" id="byLikelihood" class="probInput" value="0.95" min="0" max="1" step="0.001">
            </div>
            <div class="probField">
                <label for="byFalsePositive">False Positive P(B|A'):</label>
                <input type="number" id="byFalsePositive" class="probInput" value="0.05" min="0" max="1" step="0.001">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="probHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroProbLbl">Calculated Probability</div>
            <div class="resProbBig" id="resProbBig">50.00% (0.5000)</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resProbSummary">P(A) = 3 / 6 = 1/2 &bull; Odds in Favor: 1 to 1 (Evens)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="probStatsGrid">
            <div class="probStatBox">
                <div class="probStatLbl" id="stLbl1">Complement P(A')</div>
                <div class="probStatVal" id="stVal1" style="color: #0284c7;">50.00% (0.50)</div>
            </div>
            <div class="probStatBox">
                <div class="probStatLbl" id="stLbl2">Odds in Favor</div>
                <div class="probStatVal" id="stVal2" style="color: #059669;">1 : 1 (1.00)</div>
            </div>
            <div class="probStatBox">
                <div class="probStatLbl" id="stLbl3">Odds Against</div>
                <div class="probStatVal" id="stVal3" style="color: #ea580c;">1 : 1</div>
            </div>
            <div class="probStatBox">
                <div class="probStatLbl" id="stLbl4">Fraction Form</div>
                <div class="probStatVal" id="stVal4" style="color: #9333ea;">1 / 2</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="probGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0284c7;"></i> Core Probability Theorems &amp; Axioms</h4>
            <ul class="probGuideList">
                <li><strong>Probability Scale:</strong> For any event $A$, $0 \le P(A) \le 1$. The sum of probabilities for all elementary outcomes in sample space $S$ equals $1$.</li>
                <li><strong>Addition Rule:</strong> $P(A \cup B) = P(A) + P(B) - P(A \cap B)$. If mutually exclusive, $P(A \cap B) = 0$.</li>
                <li><strong>Multiplication Rule:</strong> For independent events, $P(A \cap B) = P(A) \times P(B)$.</li>
                <li><strong>Bayes' Theorem:</strong> $P(A|B) = \frac{P(B|A) \cdot P(A)}{P(B)} = \frac{P(B|A)P(A)}{P(B|A)P(A) + P(B|A')P(A')}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabProbSingle = document.getElementById('tabProbSingle');
    const tabProbTwo = document.getElementById('tabProbTwo');
    const tabProbSeries = document.getElementById('tabProbSeries');
    const tabProbBayes = document.getElementById('tabProbBayes');

    const gridProbSingle = document.getElementById('gridProbSingle');
    const gridProbTwo = document.getElementById('gridProbTwo');
    const gridProbSeries = document.getElementById('gridProbSeries');
    const gridProbBayes = document.getElementById('gridProbBayes');

    const pbFavorable = document.getElementById('pbFavorable');
    const pbTotal = document.getElementById('pbTotal');

    const pbPa = document.getElementById('pbPa');
    const pbPb = document.getElementById('pbPb');
    const pbRelation = document.getElementById('pbRelation');

    const pbTrialP = document.getElementById('pbTrialP');
    const pbTrialN = document.getElementById('pbTrialN');
    const pbTrialK = document.getElementById('pbTrialK');

    const byPriorA = document.getElementById('byPriorA');
    const byLikelihood = document.getElementById('byLikelihood');
    const byFalsePositive = document.getElementById('byFalsePositive');

    const heroProbLbl = document.getElementById('heroProbLbl');
    const resProbBig = document.getElementById('resProbBig');
    const resProbSummary = document.getElementById('resProbSummary');

    const stLbl1 = document.getElementById('stLbl1');
    const stVal1 = document.getElementById('stVal1');
    const stLbl2 = document.getElementById('stLbl2');
    const stVal2 = document.getElementById('stVal2');
    const stLbl3 = document.getElementById('stLbl3');
    const stVal3 = document.getElementById('stVal3');
    const stLbl4 = document.getElementById('stLbl4');
    const stVal4 = document.getElementById('stVal4');

    let mode = 'single'; // 'single', 'two', 'series', 'bayes'

    function setTab(m) {
        mode = m;
        [tabProbSingle, tabProbTwo, tabProbSeries, tabProbBayes].forEach(t => t.classList.remove('active'));
        [gridProbSingle, gridProbTwo, gridProbSeries, gridProbBayes].forEach(g => g.style.display = 'none');

        if (m === 'single') {
            tabProbSingle.classList.add('active');
            gridProbSingle.style.display = 'grid';
            heroProbLbl.textContent = 'Single Event Probability P(A)';
        } else if (m === 'two') {
            tabProbTwo.classList.add('active');
            gridProbTwo.style.display = 'grid';
            heroProbLbl.textContent = 'Joint & Union Probability';
        } else if (m === 'series') {
            tabProbSeries.classList.add('active');
            gridProbSeries.style.display = 'grid';
            heroProbLbl.textContent = 'Binomial Distribution P(X = k)';
        } else if (m === 'bayes') {
            tabProbBayes.classList.add('active');
            gridProbBayes.style.display = 'grid';
            heroProbLbl.textContent = "Posterior Probability P(A|B) (Bayes' Theorem)";
        }
        calculate();
    }

    tabProbSingle.onclick = () => setTab('single');
    tabProbTwo.onclick = () => setTab('two');
    tabProbSeries.onclick = () => setTab('series');
    tabProbBayes.onclick = () => setTab('bayes');

    function gcd(a, b) {
        a = Math.round(Math.abs(a));
        b = Math.round(Math.abs(b));
        while (b) {
            let t = b;
            b = a % b;
            a = t;
        }
        return a;
    }

    function nCr(n, r) {
        if (r < 0 || r > n) return 0;
        if (r === 0 || r === n) return 1;
        if (r > n / 2) r = n - r;
        let res = 1;
        for (let i = 1; i <= r; i++) {
            res = (res * (n - i + 1)) / i;
        }
        return res;
    }

    function calculate() {
        if (mode === 'single') {
            const fav = Math.max(0, parseInt(pbFavorable.value) || 0);
            const tot = Math.max(1, parseInt(pbTotal.value) || 1);

            const p = Math.min(1, fav / tot);
            const comp = 1 - p;
            const g = gcd(fav, tot);

            resProbBig.textContent = `${(p * 100).toFixed(2)}% (${p.toFixed(4)})`;
            resProbSummary.textContent = `P(A) = ${fav} / ${tot} = ${fav/g}/${tot/g} \u2022 Favorable: ${fav}, Non-Favorable: ${tot - fav}`;

            stLbl1.textContent = "Complement P(A')";
            stVal1.textContent = `${(comp * 100).toFixed(2)}% (${comp.toFixed(4)})`;

            const unfav = tot - fav;
            const gOdds = gcd(fav, unfav);
            stLbl2.textContent = "Odds in Favor";
            stVal2.textContent = unfav === 0 ? "Infinite" : `${fav/gOdds} : ${unfav/gOdds}`;

            stLbl3.textContent = "Odds Against";
            stVal3.textContent = fav === 0 ? "Infinite" : `${unfav/gOdds} : ${fav/gOdds}`;

            stLbl4.textContent = "Simplified Fraction";
            stVal4.textContent = `${fav/g} / ${tot/g}`;
        } else if (mode === 'two') {
            const pA = Math.min(1, Math.max(0, parseFloat(pbPa.value) || 0));
            const pB = Math.min(1, Math.max(0, parseFloat(pbPb.value) || 0));
            const isIndep = pbRelation.value === 'indep';

            let pIntersection = isIndep ? (pA * pB) : 0;
            let pUnion = Math.min(1, pA + pB - pIntersection);

            resProbBig.textContent = `P(A ∩ B) = ${(pIntersection * 100).toFixed(2)}% &bull; P(A ∪ B) = ${(pUnion * 100).toFixed(2)}%`;
            resProbSummary.textContent = isIndep ? `Independent: P(A ∩ B) = P(A) \u00D7 P(B) = ${pIntersection.toFixed(4)}` : `Mutually Exclusive: P(A ∩ B) = 0`;

            stLbl1.textContent = "P(A ∪ B) (Either Occurs)";
            stVal1.textContent = `${(pUnion * 100).toFixed(2)}% (${pUnion.toFixed(4)})`;

            stLbl2.textContent = "P(A ∩ B) (Both Occur)";
            stVal2.textContent = `${(pIntersection * 100).toFixed(2)}% (${pIntersection.toFixed(4)})`;

            stLbl3.textContent = "P(A only) [P(A) - P(A∩B)]";
            stVal3.textContent = `${((pA - pIntersection) * 100).toFixed(2)}%`;

            stLbl4.textContent = "P(Neither) [1 - P(A∪B)]";
            stVal4.textContent = `${((1 - pUnion) * 100).toFixed(2)}%`;
        } else if (mode === 'series') {
            const p = Math.min(1, Math.max(0, parseFloat(pbTrialP.value) || 0));
            const n = Math.max(1, parseInt(pbTrialN.value) || 1);
            const k = Math.min(n, Math.max(0, parseInt(pbTrialK.value) || 0));

            const pExactK = nCr(n, k) * Math.pow(p, k) * Math.pow(1 - p, n - k);
            const pAtLeastOne = 1 - Math.pow(1 - p, n);
            const pAll = Math.pow(p, n);
            const pNone = Math.pow(1 - p, n);

            resProbBig.textContent = `P(X = ${k}) = ${(pExactK * 100).toFixed(3)}%`;
            resProbSummary.textContent = `Binomial Trial: C(${n}, ${k}) \u00D7 ${p}^${k} \u00D7 ${1-p}^${n-k} = ${pExactK.toFixed(5)}`;

            stLbl1.textContent = `P(At Least 1 Success)`;
            stVal1.textContent = `${(pAtLeastOne * 100).toFixed(2)}%`;

            stLbl2.textContent = `P(All ${n} Successes)`;
            stVal2.textContent = `${(pAll * 100).toFixed(3)}%`;

            stLbl3.textContent = `P(0 Successes / All Fail)`;
            stVal3.textContent = `${(pNone * 100).toFixed(3)}%`;

            stLbl4.textContent = `Expected Value E(X) = n×p`;
            stVal4.textContent = `${(n * p).toFixed(2)} Successes`;
        } else if (mode === 'bayes') {
            const pA = Math.min(1, Math.max(0, parseFloat(byPriorA.value) || 0));
            const pBgivenA = Math.min(1, Math.max(0, parseFloat(byLikelihood.value) || 0));
            const pBgivenNotA = Math.min(1, Math.max(0, parseFloat(byFalsePositive.value) || 0));

            const pNotA = 1 - pA;
            const pB = (pBgivenA * pA) + (pBgivenNotA * pNotA);
            const pAgivenB = pB > 0 ? (pBgivenA * pA) / pB : 0;

            resProbBig.textContent = `P(A|B) = ${(pAgivenB * 100).toFixed(2)}% (${pAgivenB.toFixed(4)})`;
            resProbSummary.textContent = `Posterior Probability: Given test B is positive, probability of A is ${(pAgivenB * 100).toFixed(2)}%`;

            stLbl1.textContent = "Total P(B) (Marginal)";
            stVal1.textContent = `${(pB * 100).toFixed(3)}%`;

            stLbl2.textContent = "Prior P(A)";
            stVal2.textContent = `${(pA * 100).toFixed(3)}%`;

            stLbl3.textContent = "Likelihood Ratio";
            stVal3.textContent = pBgivenNotA > 0 ? (pBgivenA / pBgivenNotA).toFixed(2) : "N/A";

            stLbl4.textContent = "Bayes Multiplier";
            stVal4.textContent = pA > 0 ? `${(pAgivenB / pA).toFixed(1)}\u00D7 Prior` : "0";
        }
    }

    [pbFavorable, pbTotal, pbPa, pbPb, pbRelation, pbTrialP, pbTrialN, pbTrialK, byPriorA, byLikelihood, byFalsePositive].forEach(el => {
        el.addEventListener('input', calculate);
        el.addEventListener('change', calculate);
    });

    calculate();
});
</script>
@endsection
