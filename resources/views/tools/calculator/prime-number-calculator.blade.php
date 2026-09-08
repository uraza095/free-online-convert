@extends('layouts.app', ['title' => 'Prime Number Calculator - Primality Test, Sieve & Factorization', 'platforms' => $platforms])

@section('content')
<style>
    .primeCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .primeCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .primeCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(234, 88, 12, 0.15) 0%, rgba(249, 115, 22, 0.15) 100%);
        color: #ea580c;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .primeCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .primeCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .primeCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .primeTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .primeTabBtn {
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
    .primeTabBtn.active {
        background: #ffedd5;
        color: #ea580c;
    }

    /* Form Grids */
    .primeFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .primeField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .primeField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .primeInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .primeInput:focus {
        outline: none;
        border-color: #ea580c;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.15);
    }

    /* Hero Banner */
    .primeHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPrimeBig {
        font-size: 38px;
        font-weight: 900;
        color: #fb923c;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .primeStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .primeStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .primeStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .primeStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Primes Pill Box */
    .primePillBox {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        max-height: 240px;
        overflow-y: auto;
        margin-bottom: 24px;
    }
    .primePill {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    .primeGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .primeGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="primeCalcWrap">
    <div class="primeCalcHeader">
        <div class="primeCalcBadge"><i class="fas fa-fingerprint"></i> Primality Testing, Sieve &amp; Factorization Engine</div>
        <h1 class="primeCalcTitle">Prime Number Calculator</h1>
        <p class="primeCalcSub">Test whether any integer is a prime or composite number, generate primes in a range via the Sieve of Eratosthenes, and find the Nth prime number.</p>
    </div>

    <div class="primeCalcCard">
        <!-- Tabs -->
        <div class="primeTabs">
            <button type="button" class="primeTabBtn active" id="tabPrimeTest"><i class="fas fa-check-double"></i> Primality Test &amp; Factors</button>
            <button type="button" class="primeTabBtn" id="tabPrimeRange"><i class="fas fa-filter"></i> Sieve of Eratosthenes Range</button>
            <button type="button" class="primeTabBtn" id="tabPrimeNth"><i class="fas fa-hashtag"></i> Nth Prime Finder</button>
        </div>

        <!-- Mode 1: Primality Test -->
        <div class="primeFormGrid" id="gridPrimeTest">
            <div class="primeField" style="grid-column: 1 / -1;">
                <label for="pmNum">Integer to Test (n):</label>
                <input type="number" id="pmNum" class="primeInput" value="97" min="0" step="1">
            </div>
        </div>

        <!-- Mode 2: Range Generator -->
        <div class="primeFormGrid" id="gridPrimeRange" style="display: none;">
            <div class="primeField">
                <label for="pmStart">Start Value:</label>
                <input type="number" id="pmStart" class="primeInput" value="1" min="1" step="1">
            </div>
            <div class="primeField">
                <label for="pmEnd">End Value (Max 10,000):</label>
                <input type="number" id="pmEnd" class="primeInput" value="100" min="2" max="10000" step="1">
            </div>
        </div>

        <!-- Mode 3: Nth Prime Finder -->
        <div class="primeFormGrid" id="gridPrimeNth" style="display: none;">
            <div class="primeField" style="grid-column: 1 / -1;">
                <label for="pmNth">Find the N-th Prime Number (N &le; 5,000):</label>
                <input type="number" id="pmNth" class="primeInput" value="100" min="1" max="5000" step="1">
            </div>
        </div>

        <!-- Hero Result Card -->
        <div class="primeHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroPrimeLbl">Primality Result</div>
            <div class="resPrimeBig" id="resPrimeBig">97 is a PRIME Number</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resPrimeSummary">Only divisible by 1 and 97 &bull; Nearest Primes: 89 and 101</div>
        </div>

        <!-- Metrics Grid -->
        <div class="primeStatsGrid">
            <div class="primeStatBox">
                <div class="primeStatLbl">Prime Factorization</div>
                <div class="primeStatVal" id="stFactors" style="color: #ea580c;">97 (Prime)</div>
            </div>
            <div class="primeStatBox">
                <div class="primeStatLbl">Total Divisors Count</div>
                <div class="primeStatVal" id="stDivCount" style="color: #0284c7;">2 (1, 97)</div>
            </div>
            <div class="primeStatBox">
                <div class="primeStatLbl">Previous Prime</div>
                <div class="primeStatVal" id="stPrev" style="color: #059669;">89</div>
            </div>
            <div class="primeStatBox">
                <div class="primeStatLbl">Next Prime</div>
                <div class="primeStatVal" id="stNext" style="color: #9333ea;">101</div>
            </div>
        </div>

        <!-- Primes Pills Box (Mode 2 Range) -->
        <div id="boxRangePills" style="display: none;">
            <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-list" style="color: #ea580c;"></i> Primes in Selected Range (<span id="rangeCount">25</span> Primes Found):</div>
            <div class="primePillBox" id="primePillsContainer">
                <!-- Populated dynamically -->
            </div>
        </div>

        <!-- Guide Box -->
        <div class="primeGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #ea580c;"></i> Fundamental Theorem of Arithmetic</h4>
            <ul class="primeGuideList">
                <li><strong>Prime Number Definition:</strong> An integer greater than $1$ that has no positive divisors other than $1$ and itself. $0$ and $1$ are neither prime nor composite.</li>
                <li><strong>Unique Factorization:</strong> Every integer greater than $1$ is either a prime number itself or can be represented uniquely as the product of prime numbers.</li>
                <li><strong>Twin Primes:</strong> Pairs of prime numbers that differ by exactly $2$ (e.g. $(3, 5), (11, 13), (17, 19), (41, 43)$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabPrimeTest = document.getElementById('tabPrimeTest');
    const tabPrimeRange = document.getElementById('tabPrimeRange');
    const tabPrimeNth = document.getElementById('tabPrimeNth');

    const gridPrimeTest = document.getElementById('gridPrimeTest');
    const gridPrimeRange = document.getElementById('gridPrimeRange');
    const gridPrimeNth = document.getElementById('gridPrimeNth');

    const pmNum = document.getElementById('pmNum');
    const pmStart = document.getElementById('pmStart');
    const pmEnd = document.getElementById('pmEnd');
    const pmNth = document.getElementById('pmNth');

    const heroPrimeLbl = document.getElementById('heroPrimeLbl');
    const resPrimeBig = document.getElementById('resPrimeBig');
    const resPrimeSummary = document.getElementById('resPrimeSummary');

    const stFactors = document.getElementById('stFactors');
    const stDivCount = document.getElementById('stDivCount');
    const stPrev = document.getElementById('stPrev');
    const stNext = document.getElementById('stNext');

    const boxRangePills = document.getElementById('boxRangePills');
    const rangeCount = document.getElementById('rangeCount');
    const primePillsContainer = document.getElementById('primePillsContainer');

    let mode = 'test'; // 'test', 'range', 'nth'

    tabPrimeTest.onclick = () => {
        mode = 'test';
        tabPrimeTest.classList.add('active');
        tabPrimeRange.classList.remove('active');
        tabPrimeNth.classList.remove('active');
        gridPrimeTest.style.display = 'grid';
        gridPrimeRange.style.display = 'none';
        gridPrimeNth.style.display = 'none';
        boxRangePills.style.display = 'none';
        heroPrimeLbl.textContent = 'Primality Test Result';
        calculate();
    };

    tabPrimeRange.onclick = () => {
        mode = 'range';
        tabPrimeRange.classList.add('active');
        tabPrimeTest.classList.remove('active');
        tabPrimeNth.classList.remove('active');
        gridPrimeTest.style.display = 'none';
        gridPrimeRange.style.display = 'grid';
        gridPrimeNth.style.display = 'none';
        boxRangePills.style.display = 'block';
        heroPrimeLbl.textContent = 'Sieve of Eratosthenes Result';
        calculate();
    };

    tabPrimeNth.onclick = () => {
        mode = 'nth';
        tabPrimeNth.classList.add('active');
        tabPrimeTest.classList.remove('active');
        tabPrimeRange.classList.remove('active');
        gridPrimeTest.style.display = 'none';
        gridPrimeRange.style.display = 'none';
        gridPrimeNth.style.display = 'grid';
        boxRangePills.style.display = 'none';
        heroPrimeLbl.textContent = 'N-th Prime Number Result';
        calculate();
    };

    function isPrime(n) {
        if (n <= 1) return false;
        if (n <= 3) return true;
        if (n % 2 === 0 || n % 3 === 0) return false;
        for (let i = 5; i * i <= n; i += 6) {
            if (n % i === 0 || n % (i + 2) === 0) return false;
        }
        return true;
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
        for (let i = 1; i * i <= n; i++) {
            if (n % i === 0) {
                divs.push(i);
                if (i * i !== n) divs.push(n / i);
            }
        }
        return divs.sort((a, b) => a - b);
    }

    function findPrevPrime(n) {
        for (let i = n - 1; i >= 2; i--) {
            if (isPrime(i)) return i;
        }
        return 'None';
    }

    function findNextPrime(n) {
        let i = n + 1;
        while (i < 1000000) {
            if (isPrime(i)) return i;
            i++;
        }
        return 'N/A';
    }

    function getNthPrime(n) {
        let count = 0;
        let candidate = 2;
        while (true) {
            if (isPrime(candidate)) {
                count++;
                if (count === n) return candidate;
            }
            candidate++;
        }
    }

    function calculate() {
        if (mode === 'test') {
            const n = parseInt(pmNum.value) || 0;

            if (n <= 1) {
                resPrimeBig.textContent = `${n} is Neither Prime nor Composite`;
                resPrimeSummary.textContent = 'By definition, prime numbers are integers strictly greater than 1.';
                stFactors.textContent = 'N/A';
                stDivCount.textContent = `${n === 1 ? '1 (1)' : 'Infinite'}`;
                stPrev.textContent = 'None';
                stNext.textContent = '2';
                return;
            }

            const primeBool = isPrime(n);
            const divisors = getDivisors(n);
            const factors = getPrimeFactors(n);
            const factorParts = Object.entries(factors).map(([p, exp]) => `${p}${exp > 1 ? `^${exp}` : ''}`);

            const prevP = findPrevPrime(n);
            const nextP = findNextPrime(n);

            if (primeBool) {
                resPrimeBig.textContent = `${n} is a PRIME Number`;
                resPrimeSummary.textContent = `Only divisible by 1 and ${n} \u2022 Nearest Primes: ${prevP} and ${nextP}`;
                stFactors.textContent = `${n} (Prime)`;
            } else {
                resPrimeBig.textContent = `${n} is a COMPOSITE Number`;
                resPrimeSummary.textContent = `Prime Factorization: ${factorParts.join(' \u00D7 ')} \u2022 Total Divisors: ${divisors.length}`;
                stFactors.textContent = factorParts.join(' \u00D7 ');
            }

            stDivCount.textContent = `${divisors.length} (${divisors.slice(0, 5).join(', ')}${divisors.length > 5 ? '...' : ''})`;
            stPrev.textContent = `${prevP}`;
            stNext.textContent = `${nextP}`;
        } else if (mode === 'range') {
            const start = Math.max(1, parseInt(pmStart.value) || 1);
            const end = Math.min(10000, Math.max(start, parseInt(pmEnd.value) || 100));

            const primesInRange = [];
            for (let i = start; i <= end; i++) {
                if (isPrime(i)) primesInRange.push(i);
            }

            resPrimeBig.textContent = `${primesInRange.length} Primes Found in [${start}, ${end}]`;
            resPrimeSummary.textContent = `Prime Density: ${((primesInRange.length / (end - start + 1)) * 100).toFixed(1)}% of integers in this range are prime`;

            rangeCount.textContent = primesInRange.length;
            primePillsContainer.innerHTML = '';
            primesInRange.forEach(p => {
                const pill = document.createElement('span');
                pill.className = 'primePill';
                pill.textContent = p;
                primePillsContainer.appendChild(pill);
            });

            stFactors.textContent = `${primesInRange.length} Primes`;
            stDivCount.textContent = `Range: ${start} - ${end}`;
            stPrev.textContent = primesInRange[0] || 'None';
            stNext.textContent = primesInRange[primesInRange.length - 1] || 'None';
        } else if (mode === 'nth') {
            const nth = Math.min(5000, Math.max(1, parseInt(pmNth.value) || 1));
            const nthPrime = getNthPrime(nth);

            resPrimeBig.textContent = `The ${nth}${nth === 1 ? 'st' : nth === 2 ? 'nd' : nth === 3 ? 'rd' : 'th'} Prime is ${nthPrime}`;
            resPrimeSummary.textContent = `P(${nth}) = ${nthPrime} \u2022 Previous: ${findPrevPrime(nthPrime)} \u2022 Next: ${findNextPrime(nthPrime)}`;

            stFactors.textContent = `${nthPrime} (Prime)`;
            stDivCount.textContent = `Rank: #${nth}`;
            stPrev.textContent = `${findPrevPrime(nthPrime)}`;
            stNext.textContent = `${findNextPrime(nthPrime)}`;
        }
    }

    [pmNum, pmStart, pmEnd, pmNth].forEach(el => el.addEventListener('input', calculate));

    calculate();
});
</script>
@endsection
