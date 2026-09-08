@extends('layouts.app', ['title' => 'GCF Calculator - Greatest Common Factor & Euclidean Algorithm Solver', 'platforms' => $platforms])

@section('content')
<style>
    .gcfCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .gcfCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .gcfCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(20, 184, 166, 0.15) 0%, rgba(13, 148, 136, 0.15) 100%);
        color: #0d9488;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .gcfCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .gcfCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .gcfCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .gcfTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .gcfTabBtn {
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
    .gcfTabBtn.active {
        background: #ccfbf1;
        color: #0d9488;
    }

    /* Form Grids */
    .gcfFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .gcfField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .gcfField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .gcfInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .gcfInput:focus {
        outline: none;
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.15);
    }

    /* Hero Banner */
    .gcfHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resGcfBig {
        font-size: 38px;
        font-weight: 900;
        color: #2dd4bf;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .gcfStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .gcfStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .gcfStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .gcfStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Step-by-Step Box */
    .gcfStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .gcfStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .gcfStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #0d9488;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .gcfStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .gcfGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .gcfGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="gcfCalcWrap">
    <div class="gcfCalcHeader">
        <div class="gcfCalcBadge"><i class="fas fa-divide"></i> Number Theory &amp; Euclidean Algorithm Solver</div>
        <h1 class="gcfCalcTitle">GCF Calculator</h1>
        <p class="gcfCalcSub">Calculate the Greatest Common Factor ($\text{GCF}$ / $\text{HCF}$ / $\text{GCD}$) and Least Common Multiple ($\text{LCM}$) of two or more numbers with complete step-by-step methods.</p>
    </div>

    <div class="gcfCalcCard">
        <!-- Tabs -->
        <div class="gcfTabs">
            <button type="button" class="gcfTabBtn active" id="tabGcfEuclid"><i class="fas fa-timeline"></i> Euclidean Algorithm</button>
            <button type="button" class="gcfTabBtn" id="tabGcfPrime"><i class="fas fa-network-wired"></i> Prime Factorization</button>
            <button type="button" class="gcfTabBtn" id="tabGcfDivisors"><i class="fas fa-list-ol"></i> List of Divisors</button>
        </div>

        <!-- Form Inputs -->
        <div class="gcfFormGrid">
            <div class="gcfField" style="grid-column: 1 / -1;">
                <label for="gcfInputNumbers">Enter Positive Integers (separated by commas or spaces):</label>
                <input type="text" id="gcfInputNumbers" class="gcfInput" value="48, 72, 120">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="gcfHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Greatest Common Factor (GCF / HCF / GCD)</div>
            <div class="resGcfBig" id="resGcfBig">24</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resGcfSummary">GCF(48, 72, 120) = 24 &bull; LCM(48, 72, 120) = 720</div>
        </div>

        <!-- Metrics Grid -->
        <div class="gcfStatsGrid">
            <div class="gcfStatBox">
                <div class="gcfStatLbl">GCF / HCF</div>
                <div class="gcfStatVal" id="stGcf" style="color: #0d9488;">24</div>
            </div>
            <div class="gcfStatBox">
                <div class="gcfStatLbl">LCM (Least Common Multiple)</div>
                <div class="gcfStatVal" id="stLcm" style="color: #0284c7;">720</div>
            </div>
            <div class="gcfStatBox">
                <div class="gcfStatLbl">Coprime Status</div>
                <div class="gcfStatVal" id="stCoprime" style="color: #ea580c;">No (GCF &gt; 1)</div>
            </div>
            <div class="gcfStatBox">
                <div class="gcfStatLbl">Total Input Count</div>
                <div class="gcfStatVal" id="stCount" style="color: #9333ea;">3 Numbers</div>
            </div>
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #0d9488;"></i> Step-by-Step Method Breakdown:</div>
        <div class="gcfStepBox" id="gcfStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="gcfGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #0d9488;"></i> Number Theory Definitions &amp; Relationships</h4>
            <ul class="gcfGuideList">
                <li><strong>Euclidean Algorithm:</strong> $\text{GCD}(a, b) = \text{GCD}(b, a \bmod b)$. Efficiently computes the GCF by repeatedly dividing and replacing values with their remainder until the remainder is $0$.</li>
                <li><strong>GCF and LCM Relationship:</strong> For any two numbers $a$ and $b$, $\text{GCF}(a, b) \times \text{LCM}(a, b) = |a \times b|$.</li>
                <li><strong>Coprime Integers:</strong> Two or more integers are coprime (relatively prime) if their greatest common factor equals $1$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabGcfEuclid = document.getElementById('tabGcfEuclid');
    const tabGcfPrime = document.getElementById('tabGcfPrime');
    const tabGcfDivisors = document.getElementById('tabGcfDivisors');

    const gcfInputNumbers = document.getElementById('gcfInputNumbers');

    const resGcfBig = document.getElementById('resGcfBig');
    const resGcfSummary = document.getElementById('resGcfSummary');

    const stGcf = document.getElementById('stGcf');
    const stLcm = document.getElementById('stLcm');
    const stCoprime = document.getElementById('stCoprime');
    const stCount = document.getElementById('stCount');
    const gcfStepContainer = document.getElementById('gcfStepContainer');

    let method = 'euclid'; // 'euclid', 'prime', 'divisors'

    tabGcfEuclid.onclick = () => {
        method = 'euclid';
        tabGcfEuclid.classList.add('active');
        tabGcfPrime.classList.remove('active');
        tabGcfDivisors.classList.remove('active');
        calculate();
    };

    tabGcfPrime.onclick = () => {
        method = 'prime';
        tabGcfPrime.classList.add('active');
        tabGcfEuclid.classList.remove('active');
        tabGcfDivisors.classList.remove('active');
        calculate();
    };

    tabGcfDivisors.onclick = () => {
        method = 'divisors';
        tabGcfDivisors.classList.add('active');
        tabGcfEuclid.classList.remove('active');
        tabGcfPrime.classList.remove('active');
        calculate();
    };

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'gcfStepItem';
        div.innerHTML = `
            <div class="gcfStepNum">${num}</div>
            <div class="gcfStepText">${text}</div>
        `;
        gcfStepContainer.appendChild(div);
    }

    function gcd2(a, b) {
        a = Math.abs(a);
        b = Math.abs(b);
        while (b) {
            let t = b;
            b = a % b;
            a = t;
        }
        return a;
    }

    function lcm2(a, b) {
        if (a === 0 || b === 0) return 0;
        return Math.abs(a * b) / gcd2(a, b);
    }

    function getPrimeFactors(n) {
        n = Math.abs(n);
        const factors = {};
        let d = 2;
        while (d * d <= n) {
            while (n % d === 0) {
                factors[d] = (factors[d] || 0) + 1;
                n /= d;
            }
            d++;
        }
        if (n > 1) {
            factors[n] = (factors[n] || 0) + 1;
        }
        return factors;
    }

    function getDivisors(n) {
        n = Math.abs(n);
        const divs = [];
        for (let i = 1; i <= Math.sqrt(n); i++) {
            if (n % i === 0) {
                divs.push(i);
                if (i * i !== n) divs.push(n / i);
            }
        }
        return divs.sort((a, b) => a - b);
    }

    function calculate() {
        gcfStepContainer.innerHTML = '';

        const raw = gcfInputNumbers.value;
        const nums = raw.split(/[\s,]+/).map(x => parseInt(x)).filter(x => !isNaN(x) && x > 0);

        if (nums.length < 2) {
            resGcfBig.textContent = 'Please enter at least 2 positive integers';
            resGcfSummary.textContent = 'Example: 48, 72, 120';
            stGcf.textContent = 'N/A';
            stLcm.textContent = 'N/A';
            stCoprime.textContent = 'N/A';
            stCount.textContent = `${nums.length} Number(s)`;
            return;
        }

        let gcfVal = nums[0];
        let lcmVal = nums[0];

        for (let i = 1; i < nums.length; i++) {
            gcfVal = gcd2(gcfVal, nums[i]);
            lcmVal = lcm2(lcmVal, nums[i]);
        }

        resGcfBig.textContent = `${gcfVal}`;
        resGcfSummary.textContent = `GCF(${nums.join(', ')}) = ${gcfVal} \u2022 LCM(${nums.join(', ')}) = ${lcmVal}`;

        stGcf.textContent = `${gcfVal}`;
        stLcm.textContent = `${lcmVal.toLocaleString('en-US')}`;
        stCoprime.textContent = gcfVal === 1 ? 'Yes (Coprime)' : 'No (GCF > 1)';
        stCount.textContent = `${nums.length} Integers`;

        // Step by Step Derivations
        if (method === 'euclid') {
            addStep(1, `Evaluate GCF sequentially using the Euclidean division theorem ($\text{a} = \text{b} \cdot \text{q} + \text{r}$):`);
            let currentGcd = nums[0];
            let stepCounter = 2;

            for (let i = 1; i < nums.length; i++) {
                let a = Math.max(currentGcd, nums[i]);
                let b = Math.min(currentGcd, nums[i]);
                let stepsText = `Find GCD(${a}, ${b}):<br>`;

                while (b > 0) {
                    let q = Math.floor(a / b);
                    let r = a % b;
                    stepsText += `&bull; ${a} = ${b} &times; ${q} + <strong>${r}</strong><br>`;
                    a = b;
                    b = r;
                }
                stepsText += `&rarr; GCD = <strong>${a}</strong>`;
                addStep(stepCounter++, stepsText);
                currentGcd = a;
            }
        } else if (method === 'prime') {
            addStep(1, `Find prime factorization for each integer:`);
            const allFactors = nums.map(n => ({ num: n, factors: getPrimeFactors(n) }));

            allFactors.forEach((item, idx) => {
                const parts = Object.entries(item.factors).map(([p, exp]) => `${p}${exp > 1 ? `^${exp}` : ''}`);
                addStep(idx + 2, `<strong>${item.num}</strong> = ${parts.join(' &times; ')}`);
            });

            addStep(nums.length + 2, `Extract the lowest power of all common prime factors: <strong>GCF = ${gcfVal}</strong>.`);
        } else if (method === 'divisors') {
            addStep(1, `List all positive divisors for each number:`);
            nums.forEach((n, idx) => {
                const d = getDivisors(n);
                addStep(idx + 2, `Divisors of <strong>${n}</strong>: [ ${d.join(', ')} ]`);
            });

            addStep(nums.length + 2, `The largest number present in all divisor lists is <strong>${gcfVal}</strong>.`);
        }
    }

    gcfInputNumbers.addEventListener('input', calculate);

    calculate();
});
</script>
@endsection
