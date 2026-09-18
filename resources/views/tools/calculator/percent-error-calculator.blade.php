@extends('layouts.app', ['title' => 'Percent Error Calculator - Experimental vs Theoretical Error', 'platforms' => $platforms])

@section('content')
<style>
    .peCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .peCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .peCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15) 0%, rgba(220, 38, 38, 0.15) 100%);
        color: #dc2626;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .peCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .peCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .peCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grid */
    .peFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 24px;
    }
    .peField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .peField label {
        font-size: 13px;
        font-weight: 800;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .peInput {
        padding: 12px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
        transition: all 0.15s;
    }
    .peInput:focus {
        outline: none;
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }

    /* Hero Result Card */
    .peHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .peHeroVal {
        font-size: 44px;
        font-weight: 900;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin: 6px 0 8px;
        color: #f87171;
    }

    /* Metrics Grid */
    .peStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .peStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
    }
    .peStatLbl {
        font-size: 11.5px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 4px;
    }
    .peStatVal {
        font-size: 20px;
        font-weight: 900;
        color: #0f172a;
        font-family: monospace;
    }

    /* Steps Box */
    .peStepsBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }
    .peStepItem {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.7;
        margin-bottom: 8px;
    }

    /* Guide Box */
    .peGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .peGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="peCalcWrap">
    <div class="peCalcHeader">
        <div class="peCalcBadge"><i class="fas fa-bullseye"></i> Experimental vs. Exact Accuracy Engine</div>
        <h1 class="peCalcTitle">Percent Error Calculator</h1>
        <p class="peCalcSub">Compute percentage error, absolute error, and relative error between observed experimental laboratory data and true theoretical values.</p>
    </div>

    <div class="peCalcCard">
        <!-- Input Form -->
        <div class="peFormGrid">
            <div class="peField">
                <label for="expVal"><i class="fas fa-flask" style="color: #dc2626;"></i> Experimental / Observed Value ($v_e$):</label>
                <input type="number" id="expVal" class="peInput" value="9.65" step="any" placeholder="e.g. 9.65">
                <small style="color: #64748b; font-size: 11px;">Measured result from your experiment, trial, or sensor.</small>
            </div>

            <div class="peField">
                <label for="theoVal"><i class="fas fa-scale-balanced" style="color: #2563eb;"></i> Theoretical / Accepted Value ($v_t$):</label>
                <input type="number" id="theoVal" class="peInput" value="9.80665" step="any" placeholder="e.g. 9.80665">
                <small style="color: #64748b; font-size: 11px;">Known true, standard, or accepted benchmark constant.</small>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_2c2026e1" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Percent Error
            </button>
            <button type="button" id="btnResetTool_2c2026e1" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Card -->
        <div class="peHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Percent Error</div>
            <div class="peHeroVal" id="resPctError">1.60%</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Observed value is within 1.60% of the accepted theoretical value.</div>
        </div>

        <!-- Metrics Grid -->
        <div class="peStatsGrid">
            <div class="peStatBox">
                <div class="peStatLbl">Absolute Error</div>
                <div class="peStatVal" id="stAbsError" style="color: #dc2626;">0.1567</div>
            </div>
            <div class="peStatBox">
                <div class="peStatLbl">Relative Error</div>
                <div class="peStatVal" id="stRelError" style="color: #2563eb;">0.0160</div>
            </div>
            <div class="peStatBox">
                <div class="peStatLbl">Accuracy Rate</div>
                <div class="peStatVal" id="stAccuracy" style="color: #059669;">98.40%</div>
            </div>
            <div class="peStatBox">
                <div class="peStatLbl">Direction / Bias</div>
                <div class="peStatVal" id="stDirection" style="color: #ea580c;">Under (-0.16)</div>
            </div>
        </div>

        <!-- Step-by-Step Breakdown -->
        <div class="peStepsBox">
            <h4 style="margin: 0 0 12px; font-size: 14px; font-weight: 800; color: #0f172a;"><i class="fas fa-list-check" style="color: #dc2626;"></i> Step-by-Step Calculation Breakdown</h4>
            <div id="stepsList"></div>
        </div>

        <!-- Guide Box -->
        <div class="peGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #dc2626;"></i> What is Percent Error?</h4>
            <p style="font-size: 13.5px; color: #475569; line-height: 1.6; margin-bottom: 12px;">Percent error expresses the difference between an approximate or measured value and an exact, true accepted value as a percentage. It is standard across physics, chemistry, biology, statistics, and engineering quality assurance.</p>
            <ul class="peGuideList">
                <li><strong>Absolute Error:</strong> $\delta = |v_e - v_t|$ represents the positive magnitude of the discrepancy.</li>
                <li><strong>Relative Error:</strong> $\text{RE} = \frac{|v_e - v_t|}{|v_t|}$ compares error relative to the scale of the target quantity.</li>
                <li><strong>Percent Error Formula:</strong> $\text{Percent Error} = \frac{|v_e - v_t|}{|v_t|} \times 100\%$.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const expInput = document.getElementById('expVal');
    const theoInput = document.getElementById('theoVal');

    const resPctError = document.getElementById('resPctError');
    const resSummary = document.getElementById('resSummary');
    const stAbsError = document.getElementById('stAbsError');
    const stRelError = document.getElementById('stRelError');
    const stAccuracy = document.getElementById('stAccuracy');
    const stDirection = document.getElementById('stDirection');
    const stepsList = document.getElementById('stepsList');

    function fmt(n, decimals = 4) {
        if (!isFinite(n)) return '0';
        return Number(n).toFixed(decimals).replace(/\.?0+$/, function(m) {
            return m === '.0000' ? '.00' : (m.length > 3 ? '' : m);
        });
    }

    function calculate() {
        const ve = parseFloat(expInput.value);
        const vt = parseFloat(theoInput.value);

        if (isNaN(ve) || isNaN(vt)) {
            resPctError.textContent = '--';
            resSummary.textContent = 'Please enter valid numerical values for both inputs.';
            return;
        }

        if (vt === 0) {
            resPctError.textContent = 'Undefined';
            resSummary.textContent = 'Error: Theoretical accepted value cannot be 0 because division by zero is mathematically undefined.';
            stAbsError.textContent = fmt(Math.abs(ve));
            stRelError.textContent = 'Undefined';
            stAccuracy.textContent = '--';
            stDirection.textContent = '--';
            stepsList.innerHTML = '<div class="peStepItem" style="color: #dc2626;"><i class="fas fa-circle-exclamation"></i> When the accepted value is 0, percent error cannot be evaluated (division by 0). Consider reporting Absolute Error instead.</div>';
            return;
        }

        const rawDiff = ve - vt;
        const absDiff = Math.abs(rawDiff);
        const relError = absDiff / Math.abs(vt);
        const pctError = relError * 100;
        const accuracy = Math.max(0, 100 - pctError);

        resPctError.textContent = `${pctError.toFixed(2)}%`;
        if (pctError <= 1) {
            resPctError.style.color = '#34d399';
            resSummary.textContent = `Extremely high precision! Observed value is within ${pctError.toFixed(2)}% of theoretical truth.`;
        } else if (pctError <= 5) {
            resPctError.style.color = '#60a5fa';
            resSummary.textContent = `High accuracy. Observed value is within ${pctError.toFixed(2)}% of the accepted benchmark.`;
        } else if (pctError <= 15) {
            resPctError.style.color = '#fbbf24';
            resSummary.textContent = `Moderate precision with ${pctError.toFixed(2)}% variance from expected value.`;
        } else {
            resPctError.style.color = '#f87171';
            resSummary.textContent = `Significant deviation detected: ${pctError.toFixed(2)}% divergence from the accepted value.`;
        }

        stAbsError.textContent = fmt(absDiff, 4);
        stRelError.textContent = fmt(relError, 5);
        stAccuracy.textContent = `${accuracy.toFixed(2)}%`;

        if (rawDiff > 0) {
            stDirection.textContent = `Over (+${fmt(absDiff, 2)})`;
            stDirection.style.color = '#3b82f6';
        } else if (rawDiff < 0) {
            stDirection.textContent = `Under (-${fmt(absDiff, 2)})`;
            stDirection.style.color = '#ea580c';
        } else {
            stDirection.textContent = 'Exact (0.00)';
            stDirection.style.color = '#059669';
        }

        const steps = [
            `<strong>Step 1: Calculate Absolute Error ($|v_e - v_t|$):</strong> $|${ve} - ${vt}| = |${fmt(rawDiff, 4)}| = \\mathbf{${fmt(absDiff, 4)}}$`,
            `<strong>Step 2: Divide by Theoretical Accepted Value ($|v_t|$):</strong> $\\frac{${fmt(absDiff, 4)}}{|${vt}|} = \\mathbf{${fmt(relError, 6)}}$ (Relative Error)`,
            `<strong>Step 3: Multiply by 100 to get Percentage:</strong> $${fmt(relError, 6)} \\times 100 = \\mathbf{${pctError.toFixed(4)}\\%}$`,
            `<strong>Step 4: Experimental Accuracy Score:</strong> $100\\% - ${pctError.toFixed(2)}\\% = \\mathbf{${accuracy.toFixed(2)}\\%}$`
        ];

        stepsList.innerHTML = steps.map(s => `<div class="peStepItem"><i class="fas fa-angle-right" style="color: #dc2626; margin-right: 6px;"></i>${s}</div>`).join('');
    }

    [expInput, theoInput].forEach(el => el.addEventListener('input', calculate));
    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_2c2026e1');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_2c2026e1');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calculate();
        });
    }
});
</script>
@endsection
