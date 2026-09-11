@extends('layouts.app', ['title' => 'Half-Life Calculator - Radioactive Decay, Remaining Quantity & Time', 'platforms' => $platforms])

@section('content')
<style>
    .hlCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hlCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hlCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .hlCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hlCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hlCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .hlTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .hlTabBtn {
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
    .hlTabBtn.active {
        background: #ecfdf5;
        color: #059669;
    }

    /* Form Grid */
    .hlFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .hlField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .hlField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .hlInputGroup {
        display: flex;
        gap: 6px;
    }
    .hlInput {
        flex: 1;
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .hlInput:focus {
        outline: none;
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }
    .hlSelect {
        padding: 10px 12px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
    }

    /* Preset Isotopes Dropdown */
    .hlPresetRow {
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .hlPresetSelect {
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        background: #f8fafc;
        color: #0f172a;
    }

    /* Hero Result Card */
    .hlHeroCard {
        background: linear-gradient(135deg, #064e3b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .hlHeroVal {
        font-size: 40px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin: 6px 0 8px;
        color: #34d399;
        word-break: break-all;
    }

    /* Metrics Grid */
    .hlStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .hlStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .hlStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }
    .hlStatVal {
        font-size: 20px;
        font-weight: 900;
        color: #0f172a;
        font-family: monospace;
    }

    /* Steps Box */
    .hlStepsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .hlStepItem {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.7;
        margin-bottom: 8px;
    }

    /* Guide Box */
    .hlGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hlGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hlCalcWrap">
    <div class="hlCalcHeader">
        <div class="hlCalcBadge"><i class="fas fa-radiation"></i> Nuclear Physics & Exponential Decay Engine</div>
        <h1 class="hlCalcTitle">Half-Life Calculator</h1>
        <p class="hlCalcSub">Calculate remaining quantity ($N_t$), initial quantity ($N_0$), half-life period ($t_{1/2}$), or total elapsed decay time ($t$) with isotope benchmarks and step-by-step exponential equations.</p>
    </div>

    <div class="hlCalcCard">
        <!-- Quick Preset Isotope Selector -->
        <div class="hlPresetRow">
            <span style="font-size: 13px; font-weight: 700; color: #475569;"><i class="fas fa-atom" style="color: #059669;"></i> Common Radioactive Isotopes:</span>
            <select id="presetIsotope" class="hlPresetSelect">
                <option value="">-- Select Isotope Preset --</option>
                <option value="5730,years">Carbon-14 (14C) - 5,730 Years (Radiocarbon Dating)</option>
                <option value="30.17,years">Cesium-137 (137Cs) - 30.17 Years</option>
                <option value="28.8,years">Strontium-90 (90Sr) - 28.8 Years</option>
                <option value="12.32,years">Tritium (3H) - 12.32 Years</option>
                <option value="8.02,days">Iodine-131 (131I) - 8.02 Days (Thyroid Medicine)</option>
                <option value="6.01,hours">Technetium-99m (99mTc) - 6.01 Hours (Medical Imaging)</option>
                <option value="3.82,days">Radon-222 (222Rn) - 3.82 Days</option>
                <option value="24110,years">Plutonium-239 (239Pu) - 24,110 Years</option>
                <option value="4468000000,years">Uranium-238 (238U) - 4.468 Billion Years</option>
                <option value="703800000,years">Uranium-235 (235U) - 703.8 Million Years</option>
            </select>
        </div>

        <!-- Mode Tabs -->
        <div class="hlTabs">
            <button type="button" class="hlTabBtn active" data-mode="remaining"><i class="fas fa-hourglass-end"></i> Find Remaining Quantity (Nt)</button>
            <button type="button" class="hlTabBtn" data-mode="initial"><i class="fas fa-hourglass-start"></i> Find Initial Quantity (N0)</button>
            <button type="button" class="hlTabBtn" data-mode="time"><i class="fas fa-clock"></i> Find Elapsed Time (t)</button>
            <button type="button" class="hlTabBtn" data-mode="halflife"><i class="fas fa-divide"></i> Find Half-Life (t1/2)</button>
        </div>

        <!-- Form Inputs -->
        <div class="hlFormGrid">
            <!-- Initial Quantity N0 -->
            <div class="hlField" id="fieldN0Wrap">
                <label for="valN0">Initial Quantity ($N_0$):</label>
                <input type="number" id="valN0" class="hlInput" value="100" min="0" step="any" placeholder="e.g. 100">
            </div>

            <!-- Remaining Quantity Nt -->
            <div class="hlField" id="fieldNtWrap" style="display: none;">
                <label for="valNt">Remaining Quantity ($N_t$):</label>
                <input type="number" id="valNt" class="hlInput" value="25" min="0" step="any" placeholder="e.g. 25">
            </div>

            <!-- Half-Life Period t1/2 -->
            <div class="hlField" id="fieldHlWrap">
                <label for="valHl">Half-Life ($t_{1/2}$):</label>
                <div class="hlInputGroup">
                    <input type="number" id="valHl" class="hlInput" value="5730" min="0.000001" step="any" placeholder="e.g. 5730">
                    <select id="unitHl" class="hlSelect">
                        <option value="seconds">Seconds</option>
                        <option value="minutes">Minutes</option>
                        <option value="hours">Hours</option>
                        <option value="days">Days</option>
                        <option value="years" selected>Years</option>
                    </select>
                </div>
            </div>

            <!-- Elapsed Decay Time t -->
            <div class="hlField" id="fieldTimeWrap">
                <label for="valTime">Elapsed Time ($t$):</label>
                <div class="hlInputGroup">
                    <input type="number" id="valTime" class="hlInput" value="11460" min="0" step="any" placeholder="e.g. 11460">
                    <select id="unitTime" class="hlSelect">
                        <option value="seconds">Seconds</option>
                        <option value="minutes">Minutes</option>
                        <option value="hours">Hours</option>
                        <option value="days">Days</option>
                        <option value="years" selected>Years</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Hero Card -->
        <div class="hlHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;" id="heroResLbl">Remaining Quantity (Nt)</div>
            <div class="hlHeroVal" id="resHeroVal">25.0000</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">After 11,460 years (2.00 half-lives), exactly 25% of the original substance remains.</div>
        </div>

        <!-- Metrics Grid -->
        <div class="hlStatsGrid">
            <div class="hlStatBox">
                <div class="hlStatLbl">Half-Lives Elapsed ($n$)</div>
                <div class="hlStatVal" id="stHalfLives" style="color: #059669;">2.0000</div>
            </div>
            <div class="hlStatBox">
                <div class="hlStatLbl">Fraction Remaining</div>
                <div class="hlStatVal" id="stFraction" style="color: #2563eb;">25.00%</div>
            </div>
            <div class="hlStatBox">
                <div class="hlStatLbl">Decayed Percentage</div>
                <div class="hlStatVal" id="stDecayed" style="color: #dc2626;">75.00%</div>
            </div>
            <div class="hlStatBox">
                <div class="hlStatLbl">Decay Constant ($\lambda$)</div>
                <div class="hlStatVal" id="stConstant" style="color: #7c3aed; font-size: 16px;">1.2097 &times; 10⁻⁴</div>
            </div>
        </div>

        <!-- Steps Box -->
        <div class="hlStepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-check" style="color: #059669;"></i> Step-by-Step Exponential Decay Breakdown</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="hlGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #059669;"></i> Half-Life Formula & Principles</h4>
            <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 12px;">Half-life ($t_{1/2}$) is the characteristic time required for a quantity of an unstable radioactive isotope or substance to decrease to half its original value through exponential decay.</p>
            <ul class="hlGuideList">
                <li><strong>Decay Formula:</strong> $N_t = N_0 \cdot \left(\frac{1}{2}\right)^{t / t_{1/2}} = N_0 \cdot e^{-\lambda t}$.</li>
                <li><strong>Decay Constant:</strong> $\lambda = \frac{\ln(2)}{t_{1/2}} \approx \frac{0.693147}{t_{1/2}}$.</li>
                <li><strong>Mean Lifetime ($\tau$):</strong> $\tau = \frac{1}{\lambda} = \frac{t_{1/2}}{\ln(2)}$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const valN0 = document.getElementById('valN0');
    const valNt = document.getElementById('valNt');
    const valHl = document.getElementById('valHl');
    const unitHl = document.getElementById('unitHl');
    const valTime = document.getElementById('valTime');
    const unitTime = document.getElementById('unitTime');
    const presetIsotope = document.getElementById('presetIsotope');

    const fieldN0Wrap = document.getElementById('fieldN0Wrap');
    const fieldNtWrap = document.getElementById('fieldNtWrap');
    const fieldHlWrap = document.getElementById('fieldHlWrap');
    const fieldTimeWrap = document.getElementById('fieldTimeWrap');

    const heroResLbl = document.getElementById('heroResLbl');
    const resHeroVal = document.getElementById('resHeroVal');
    const resSummary = document.getElementById('resSummary');
    const stHalfLives = document.getElementById('stHalfLives');
    const stFraction = document.getElementById('stFraction');
    const stDecayed = document.getElementById('stDecayed');
    const stConstant = document.getElementById('stConstant');
    const stepsList = document.getElementById('stepsList');

    const tabBtns = document.querySelectorAll('.hlTabBtn');
    let currentMode = 'remaining';

    const unitSeconds = {
        seconds: 1,
        minutes: 60,
        hours: 3600,
        days: 86400,
        years: 31557600
    };

    function fmt(n, decimals = 4) {
        if (!isFinite(n)) return '0';
        if (Math.abs(n) < 0.0001 && n !== 0) {
            return n.toExponential(4);
        }
        return Number(n).toFixed(decimals).replace(/\.?0+$/, function(m) {
            return m === '.0000' ? '.00' : (m.length > 3 ? '' : m);
        });
    }

    function calculate() {
        const hlRaw = parseFloat(valHl.value);
        const timeRaw = parseFloat(valTime.value);
        const n0Raw = parseFloat(valN0.value);
        const ntRaw = parseFloat(valNt.value);

        const hlSec = hlRaw * (unitSeconds[unitHl.value] || 1);
        const timeSec = timeRaw * (unitSeconds[unitTime.value] || 1);

        let resVal = 0;
        let n0 = n0Raw;
        let nt = ntRaw;
        let elapsedHalfLives = 0;
        let lambda = 0;
        let steps = [];

        if (currentMode === 'remaining') {
            heroResLbl.textContent = 'Remaining Quantity (Nt)';
            if (hlSec <= 0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Half-life period must be greater than 0.';
                return;
            }
            elapsedHalfLives = timeSec / hlSec;
            nt = n0 * Math.pow(0.5, elapsedHalfLives);
            resVal = nt;
            resHeroVal.textContent = fmt(resVal);

            const pctRem = n0 > 0 ? (nt / n0) * 100 : 0;
            resSummary.textContent = `After ${valTime.value} ${unitTime.value} (${fmt(elapsedHalfLives, 2)} half-lives), exactly ${pctRem.toFixed(2)}% of the initial ${n0} remains.`;

            lambda = Math.LN2 / hlSec;
            steps.push(`<strong>Step 1: Calculate Half-Lives Elapsed ($n$):</strong> $n = \\frac{t}{t_{1/2}} = \\frac{${valTime.value}\\text{ ${unitTime.value}}}{${valHl.value}\\text{ ${unitHl.value}}} = \\mathbf{${fmt(elapsedHalfLives, 4)}}$`);
            steps.push(`<strong>Step 2: Apply Exponential Half-Life Equation:</strong> $N_t = N_0 \\cdot (0.5)^n = ${n0} \\cdot (0.5)^{${fmt(elapsedHalfLives, 4)}} = \\mathbf{${fmt(nt, 4)}}$`);
            steps.push(`<strong>Step 3: Calculate Decay Constant ($\\lambda$):</strong> $\\lambda = \\frac{\\ln(2)}{t_{1/2}} = \\mathbf{${lambda.toExponential(4)}}\\text{ s}^{-1}$`);
        } else if (currentMode === 'initial') {
            heroResLbl.textContent = 'Initial Quantity (N0)';
            if (hlSec <= 0) {
                resHeroVal.textContent = 'Error';
                return;
            }
            elapsedHalfLives = timeSec / hlSec;
            n0 = nt / Math.pow(0.5, elapsedHalfLives);
            resVal = n0;
            resHeroVal.textContent = fmt(resVal);

            resSummary.textContent = `Initial quantity was ${fmt(n0)} to leave a remaining quantity of ${nt} after ${valTime.value} ${unitTime.value}.`;

            lambda = Math.LN2 / hlSec;
            steps.push(`<strong>Step 1: Calculate Half-Lives Elapsed ($n$):</strong> $n = \\frac{t}{t_{1/2}} = \\mathbf{${fmt(elapsedHalfLives, 4)}}$`);
            steps.push(`<strong>Step 2: Reverse-Calculate Initial Quantity:</strong> $N_0 = \\frac{N_t}{(0.5)^n} = \\frac{${nt}}{(0.5)^{${fmt(elapsedHalfLives, 4)}}} = \\mathbf{${fmt(n0, 4)}}$`);
        } else if (currentMode === 'time') {
            heroResLbl.textContent = `Elapsed Time (${unitTime.value})`;
            if (nt <= 0 || n0 <= 0 || hlSec <= 0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Quantities must be positive numbers greater than zero.';
                return;
            }
            if (nt > n0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Remaining quantity (Nt) cannot exceed starting initial quantity (N0).';
                return;
            }
            elapsedHalfLives = Math.log(nt / n0) / Math.log(0.5);
            const totalSec = elapsedHalfLives * hlSec;
            const resTime = totalSec / (unitSeconds[unitTime.value] || 1);
            resVal = resTime;
            resHeroVal.textContent = `${fmt(resVal)} ${unitTime.value}`;

            resSummary.textContent = `It takes ${fmt(resVal)} ${unitTime.value} for the substance to decay from ${n0} down to ${nt}.`;

            lambda = Math.LN2 / hlSec;
            steps.push(`<strong>Step 1: Compute fraction remaining:</strong> $\\frac{N_t}{N_0} = \\frac{${nt}}{${n0}} = ${fmt(nt / n0, 4)}$`);
            steps.push(`<strong>Step 2: Solve for Elapsed Half-Lives:</strong> $n = \\frac{\\ln(N_t / N_0)}{\\ln(0.5)} = \\mathbf{${fmt(elapsedHalfLives, 4)}}$`);
            steps.push(`<strong>Step 3: Multiply by Half-Life:</strong> $t = n \\cdot t_{1/2} = \\mathbf{${fmt(resVal, 4)}}\\text{ ${unitTime.value}}$`);
        } else if (currentMode === 'halflife') {
            heroResLbl.textContent = `Calculated Half-Life (${unitHl.value})`;
            if (nt <= 0 || n0 <= 0 || timeSec <= 0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Quantities and elapsed time must be positive numbers.';
                return;
            }
            if (nt >= n0) {
                resHeroVal.textContent = 'Error';
                resSummary.textContent = 'Decay requires remaining quantity (Nt) to be less than initial quantity (N0).';
                return;
            }
            elapsedHalfLives = Math.log(nt / n0) / Math.log(0.5);
            const hlCalculatedSec = timeSec / elapsedHalfLives;
            const resHl = hlCalculatedSec / (unitSeconds[unitHl.value] || 1);
            resVal = resHl;
            resHeroVal.textContent = `${fmt(resVal)} ${unitHl.value}`;

            resSummary.textContent = `The half-life period is ${fmt(resVal)} ${unitHl.value} based on decay from ${n0} to ${nt} in ${valTime.value} ${unitTime.value}.`;

            lambda = Math.LN2 / hlCalculatedSec;
            steps.push(`<strong>Step 1: Determine number of half-lives:</strong> $n = \\frac{\\ln(N_t / N_0)}{\\ln(0.5)} = \\mathbf{${fmt(elapsedHalfLives, 4)}}$`);
            steps.push(`<strong>Step 2: Compute Half-Life Period:</strong> $t_{1/2} = \\frac{t}{n} = \\frac{${valTime.value}\\text{ ${unitTime.value}}}{${fmt(elapsedHalfLives, 4)}} = \\mathbf{${fmt(resVal, 4)}}\\text{ ${unitHl.value}}$`);
        }

        const pctRemain = n0 > 0 ? (nt / n0) * 100 : 0;
        const pctDecayed = Math.max(0, 100 - pctRemain);

        stHalfLives.textContent = fmt(elapsedHalfLives, 4);
        stFraction.textContent = `${pctRemain.toFixed(2)}%`;
        stDecayed.textContent = `${pctDecayed.toFixed(2)}%`;
        stConstant.textContent = lambda > 0 ? `${lambda.toExponential(4)} s⁻¹` : '--';

        stepsList.innerHTML = steps.map(s => `<div class="hlStepItem"><i class="fas fa-angle-right" style="color: #059669; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            tabBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentMode = this.dataset.mode;

            // Adjust input visibility based on mode
            if (currentMode === 'remaining') {
                fieldN0Wrap.style.display = 'flex';
                fieldNtWrap.style.display = 'none';
                fieldHlWrap.style.display = 'flex';
                fieldTimeWrap.style.display = 'flex';
            } else if (currentMode === 'initial') {
                fieldN0Wrap.style.display = 'none';
                fieldNtWrap.style.display = 'flex';
                fieldHlWrap.style.display = 'flex';
                fieldTimeWrap.style.display = 'flex';
            } else if (currentMode === 'time') {
                fieldN0Wrap.style.display = 'flex';
                fieldNtWrap.style.display = 'flex';
                fieldHlWrap.style.display = 'flex';
                fieldTimeWrap.style.display = 'none';
            } else if (currentMode === 'halflife') {
                fieldN0Wrap.style.display = 'flex';
                fieldNtWrap.style.display = 'flex';
                fieldHlWrap.style.display = 'none';
                fieldTimeWrap.style.display = 'flex';
            }
            calculate();
        });
    });

    presetIsotope.addEventListener('change', function() {
        if (!this.value) return;
        const [val, unit] = this.value.split(',');
        valHl.value = val;
        unitHl.value = unit;
        calculate();
    });

    [valN0, valNt, valHl, unitHl, valTime, unitTime].forEach(el => {
        el.addEventListener('input', calculate);
        el.addEventListener('change', calculate);
    });

    calculate();
});
</script>
@endsection
