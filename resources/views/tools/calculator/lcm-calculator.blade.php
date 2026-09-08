@extends('layouts.app', ['title' => 'LCM Calculator - Least Common Multiple & Lowest Common Denominator Solver', 'platforms' => $platforms])

@section('content')
<style>
    .lcmCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .lcmCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .lcmCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.15) 0%, rgba(37, 99, 235, 0.15) 100%);
        color: #2563eb;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .lcmCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .lcmCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .lcmCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .lcmTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .lcmTabBtn {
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
    .lcmTabBtn.active {
        background: #dbeafe;
        color: #2563eb;
    }

    /* Form Grids */
    .lcmFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .lcmField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .lcmField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .lcmInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .lcmInput:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    /* Hero Banner */
    .lcmHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resLcmBig {
        font-size: 38px;
        font-weight: 900;
        color: #60a5fa;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .lcmStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .lcmStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .lcmStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .lcmStatVal {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Step-by-Step Box */
    .lcmStepBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .lcmStepItem {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
    }
    .lcmStepNum {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 99px;
        background: #2563eb;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        flex-shrink: 0;
    }
    .lcmStepText {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.5;
    }

    .lcmGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .lcmGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="lcmCalcWrap">
    <div class="lcmCalcHeader">
        <div class="lcmCalcBadge"><i class="fas fa-arrow-up-right-dots"></i> Least Common Multiple &amp; LCD Engine</div>
        <h1 class="lcmCalcTitle">LCM Calculator</h1>
        <p class="lcmCalcSub">Find the Least Common Multiple ($\text{LCM}$) and Lowest Common Denominator ($\text{LCD}$) of two or more numbers with step-by-step prime factorizations.</p>
    </div>

    <div class="lcmCalcCard">
        <!-- Tabs -->
        <div class="lcmTabs">
            <button type="button" class="lcmTabBtn active" id="tabLcmPrime"><i class="fas fa-network-wired"></i> Prime Factorization</button>
            <button type="button" class="lcmTabBtn" id="tabLcmListing"><i class="fas fa-list-ol"></i> Listing Multiples</button>
            <button type="button" class="lcmTabBtn" id="tabLcmGcdFormula"><i class="fas fa-divide"></i> GCF Formula Method</button>
        </div>

        <!-- Form Inputs -->
        <div class="lcmFormGrid">
            <div class="lcmField" style="grid-column: 1 / -1;">
                <label for="lcmInputNumbers">Enter Positive Integers (separated by commas or spaces):</label>
                <input type="text" id="lcmInputNumbers" class="lcmInput" value="12, 18, 30">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="lcmHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Least Common Multiple (LCM / LCD)</div>
            <div class="resLcmBig" id="resLcmBig">180</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resLcmSummary">LCM(12, 18, 30) = 180 &bull; GCF(12, 18, 30) = 6</div>
        </div>

        <!-- Metrics Grid -->
        <div class="lcmStatsGrid">
            <div class="lcmStatBox">
                <div class="lcmStatLbl">LCM / LCD Value</div>
                <div class="lcmStatVal" id="stLcmVal" style="color: #2563eb;">180</div>
            </div>
            <div class="lcmStatBox">
                <div class="lcmStatLbl">GCF / HCF Value</div>
                <div class="lcmStatVal" id="stGcfVal" style="color: #0d9488;">6</div>
            </div>
            <div class="lcmStatBox">
                <div class="lcmStatLbl">Product of Numbers</div>
                <div class="lcmStatVal" id="stProduct" style="color: #ea580c;">6,480</div>
            </div>
            <div class="lcmStatBox">
                <div class="lcmStatLbl">Fraction LCD Use</div>
                <div class="lcmStatVal" id="stLcd" style="color: #9333ea;">Common Denominator: 180</div>
            </div>
        </div>

        <!-- Step-by-Step Box -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list-check" style="color: #2563eb;"></i> Step-by-Step Calculation Breakdown:</div>
        <div class="lcmStepBox" id="lcmStepContainer">
            <!-- Populated dynamically -->
        </div>

        <!-- Guide Box -->
        <div class="lcmGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #2563eb;"></i> Lowest Common Multiple Rules &amp; Applications</h4>
            <ul class="lcmGuideList">
                <li><strong>Prime Factorization Rule:</strong> To find the LCM, take the highest power of every prime number that appears in the prime factorization of any of the given integers.</li>
                <li><strong>Lowest Common Denominator (LCD):</strong> When adding or subtracting fractions ($\frac{1}{12} + \frac{1}{18} + \frac{1}{30}$), the LCD is exactly the LCM of the denominators ($180$).</li>
                <li><strong>Two-Number Duality Theorem:</strong> $\text{LCM}(a, b) = \frac{|a \times b|}{\text{GCF}(a, b)}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabLcmPrime = document.getElementById('tabLcmPrime');
    const tabLcmListing = document.getElementById('tabLcmListing');
    const tabLcmGcdFormula = document.getElementById('tabLcmGcdFormula');

    const lcmInputNumbers = document.getElementById('lcmInputNumbers');

    const resLcmBig = document.getElementById('resLcmBig');
    const resLcmSummary = document.getElementById('resLcmSummary');

    const stLcmVal = document.getElementById('stLcmVal');
    const stGcfVal = document.getElementById('stGcfVal');
    const stProduct = document.getElementById('stProduct');
    const stLcd = document.getElementById('stLcd');
    const lcmStepContainer = document.getElementById('lcmStepContainer');

    let method = 'prime'; // 'prime', 'listing', 'formula'

    tabLcmPrime.onclick = () => {
        method = 'prime';
        tabLcmPrime.classList.add('active');
        tabLcmListing.classList.remove('active');
        tabLcmGcdFormula.classList.remove('active');
        calculate();
    };

    tabLcmListing.onclick = () => {
        method = 'listing';
        tabLcmListing.classList.add('active');
        tabLcmPrime.classList.remove('active');
        tabLcmGcdFormula.classList.remove('active');
        calculate();
    };

    tabLcmGcdFormula.onclick = () => {
        method = 'formula';
        tabLcmGcdFormula.classList.add('active');
        tabLcmPrime.classList.remove('active');
        tabLcmListing.classList.remove('active');
        calculate();
    };

    function addStep(num, text) {
        const div = document.createElement('div');
        div.className = 'lcmStepItem';
        div.innerHTML = `
            <div class="lcmStepNum">${num}</div>
            <div class="lcmStepText">${text}</div>
        `;
        lcmStepContainer.appendChild(div);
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

    function calculate() {
        lcmStepContainer.innerHTML = '';

        const raw = lcmInputNumbers.value;
        const nums = raw.split(/[\s,]+/).map(x => parseInt(x)).filter(x => !isNaN(x) && x > 0);

        if (nums.length < 2) {
            resLcmBig.textContent = 'Please enter at least 2 positive integers';
            resLcmSummary.textContent = 'Example: 12, 18, 30';
            stLcmVal.textContent = 'N/A';
            stGcfVal.textContent = 'N/A';
            stProduct.textContent = 'N/A';
            stLcd.textContent = 'N/A';
            return;
        }

        let gcfVal = nums[0];
        let lcmVal = nums[0];
        let prod = 1;

        nums.forEach((n, idx) => {
            prod *= n;
            if (idx > 0) {
                gcfVal = gcd2(gcfVal, n);
                lcmVal = lcm2(lcmVal, n);
            }
        });

        resLcmBig.textContent = `${lcmVal.toLocaleString('en-US')}`;
        resLcmSummary.textContent = `LCM(${nums.join(', ')}) = ${lcmVal.toLocaleString('en-US')} \u2022 GCF(${nums.join(', ')}) = ${gcfVal}`;

        stLcmVal.textContent = `${lcmVal.toLocaleString('en-US')}`;
        stGcfVal.textContent = `${gcfVal}`;
        stProduct.textContent = `${prod.toLocaleString('en-US')}`;
        stLcd.textContent = `LCD: ${lcmVal}`;

        // Step by Step Derivations
        if (method === 'prime') {
            addStep(1, `Find prime factorization for each integer:`);
            const allFactors = nums.map(n => ({ num: n, factors: getPrimeFactors(n) }));
            const maxPrimes = {};

            allFactors.forEach((item, idx) => {
                const parts = Object.entries(item.factors).map(([p, exp]) => {
                    maxPrimes[p] = Math.max(maxPrimes[p] || 0, exp);
                    return `${p}${exp > 1 ? `^${exp}` : ''}`;
                });
                addStep(idx + 2, `<strong>${item.num}</strong> = ${parts.join(' &times; ')}`);
            });

            const unionParts = Object.entries(maxPrimes).map(([p, exp]) => `${p}${exp > 1 ? `^${exp}` : ''}`);
            addStep(nums.length + 2, `Take the highest power of each prime factor:<br><strong>LCM = ${unionParts.join(' &times; ')} = ${lcmVal.toLocaleString('en-US')}</strong>.`);
        } else if (method === 'listing') {
            addStep(1, `List positive multiples for each integer until the first common multiple is reached:`);
            nums.forEach((n, idx) => {
                const multiples = [];
                for (let k = 1; k <= Math.min(8, Math.ceil(lcmVal / n)); k++) {
                    multiples.push(n * k);
                }
                if (multiples[multiples.length - 1] < lcmVal) {
                    multiples.push('...');
                    multiples.push(lcmVal);
                }
                addStep(idx + 2, `Multiples of <strong>${n}</strong>: [ ${multiples.join(', ')} ]`);
            });

            addStep(nums.length + 2, `The smallest positive multiple common to all lists is <strong>${lcmVal.toLocaleString('en-US')}</strong>.`);
        } else if (method === 'formula') {
            addStep(1, `Using the GCF product formula ($\text{LCM}(a, b) = \frac{|a \times b|}{\text{GCF}(a, b)}$):`);
            let curLcm = nums[0];
            let stepNum = 2;

            for (let i = 1; i < nums.length; i++) {
                const a = curLcm;
                const b = nums[i];
                const g = gcd2(a, b);
                const nextLcm = (a * b) / g;
                addStep(stepNum++, `LCM(${a}, ${b}) = (${a} &times; ${b}) / GCD(${a}, ${b}) = ${a * b} / ${g} = <strong>${nextLcm.toLocaleString('en-US')}</strong>.`);
                curLcm = nextLcm;
            }
        }
    }

    lcmInputNumbers.addEventListener('input', calculate);

    calculate();
});
</script>
@endsection
