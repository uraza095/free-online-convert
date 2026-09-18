@extends('layouts.app', ['title' => 'Decimal Calculator - High Precision Decimal Math & Fraction Converter', 'platforms' => $platforms])

@section('content')
<style>
    .decCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .decCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .decCalcBadge {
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
    .decCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .decCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .decCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Equation Grid */
    .decEquationGrid {
        display: grid;
        grid-template-columns: 1fr 90px 1fr;
        gap: 14px;
        align-items: center;
        background: #f8fafc;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .decEquationGrid { grid-template-columns: 1fr; }
    }
    .decInput {
        width: 100%;
        padding: 12px 16px;
        font-size: 18px;
        font-weight: 800;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        color: #0f172a;
        font-family: monospace;
    }
    .decInput:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .decOpSelect {
        width: 100%;
        padding: 12px 10px;
        font-size: 18px;
        font-weight: 900;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        color: #2563eb;
        text-align: center;
        cursor: pointer;
    }

    /* Options Toolbar */
    .decToolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 24px;
        padding-bottom: 16px;
        border-bottom: 1px solid #e2e8f0;
    }
    .toolGroup {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
    }
    .toolSelect {
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        background: #f8fafc;
    }

    /* Result Banner */
    .decHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resDecVal {
        font-size: 38px;
        font-weight: 900;
        color: #38bdf8;
        font-family: monospace;
        word-break: break-all;
        line-height: 1.2;
        margin-bottom: 6px;
    }

    /* Conversions & Place Values Grid */
    .decStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .decStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .decStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .decStatVal {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
        word-break: break-all;
    }

    .decGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .decGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="decCalcWrap">
    <div class="decCalcHeader">
        <div class="decCalcBadge"><i class="fas fa-calculator"></i> High-Precision Floating Point & Fraction Tool</div>
        <h1 class="decCalcTitle">Decimal Calculator</h1>
        <p class="decCalcSub">Execute high-precision decimal operations, configure decimal rounding thresholds, convert decimals into simplified fractions, and inspect place-value structures.</p>
    </div>

    <div class="decCalcCard">
        <!-- Settings Toolbar -->
        <div class="decToolbar">
            <div class="toolGroup">
                <span><i class="fas fa-bullseye" style="color: #2563eb;"></i> Precision:</span>
                <select id="decPrecision" class="toolSelect">
                    <option value="2">2 Decimal Places (Hundredths)</option>
                    <option value="4" selected>4 Decimal Places (Ten-thousandths)</option>
                    <option value="6">6 Decimal Places (Millionths)</option>
                    <option value="10">10 Decimal Places</option>
                    <option value="16">Max Precision (16 Places)</option>
                </select>
            </div>

            <div class="toolGroup">
                <span><i class="fas fa-arrows-spin" style="color: #10b981;"></i> Rounding:</span>
                <select id="decRounding" class="toolSelect">
                    <option value="round" selected>Standard Round (Half-Up)</option>
                    <option value="floor">Floor (Truncate / Round Down)</option>
                    <option value="ceil">Ceil (Round Up)</option>
                </select>
            </div>
        </div>

        <!-- Equation Input -->
        <div class="decEquationGrid">
            <div>
                <label style="font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px; display: block;">First Decimal (A)</label>
                <input type="number" id="decA" class="decInput" value="12.75" step="any" placeholder="0.0">
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px; display: block; text-align: center;">Op</label>
                <select id="decOp" class="decOpSelect">
                    <option value="add" selected>&plus;</option>
                    <option value="sub">&minus;</option>
                    <option value="mul">&times;</option>
                    <option value="div">&divide;</option>
                    <option value="pow">xʸ</option>
                    <option value="mod">mod</option>
                </select>
            </div>

            <div>
                <label style="font-size: 12px; font-weight: 800; color: #475569; margin-bottom: 4px; display: block;">Second Decimal (B)</label>
                <input type="number" id="decB" class="decInput" value="3.5" step="any" placeholder="0.0">
            </div>
        </div>

        <!-- Result Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_f54cae47" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #4f46e5 0%, #3730a3 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-calculator"></i> Calculate Decimal
            </button>
            <button type="button" id="btnResetTool_f54cae47" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="decHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Computed Decimal Result</div>
            <div class="resDecVal" id="resDecVal">16.25</div>
            <div style="font-size: 13px; color: #94a3b8;" id="resExprLabel">12.75 + 3.5 = 16.25</div>
        </div>

        <!-- Stats & Alternate Representations -->
        <div class="decStatsGrid">
            <div class="decStatCard">
                <div class="decStatLbl">Fraction Equivalent</div>
                <div class="decStatVal" id="statFraction" style="color: #2563eb;">65 / 4 (16 ¼)</div>
            </div>
            <div class="decStatCard">
                <div class="decStatLbl">Percentage Value</div>
                <div class="decStatVal" id="statPercent" style="color: #10b981;">1,625%</div>
            </div>
            <div class="decStatCard">
                <div class="decStatLbl">Scientific Notation</div>
                <div class="decStatVal" id="statScientific" style="color: #ea580c;">1.625e+1</div>
            </div>
            <div class="decStatCard">
                <div class="decStatLbl">Integer vs Decimal Part</div>
                <div class="decStatVal" id="statParts">16 and 0.25</div>
            </div>
        </div>

        <!-- Guide Box -->
        <div class="decGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #2563eb;"></i> Decimal Arithmetic Insights</h4>
            <ul class="decGuideList">
                <li><strong>Floating Point Accuracy:</strong> Computers evaluate floating points in binary base-2, which can produce minuscule rounding artifacts (e.g. $0.1 + 0.2 = 0.30000000000000004$). This tool applies fixed-precision normalization to ensure true decimal answers.</li>
                <li><strong>Decimal to Fraction Conversion:</strong> Decimals with finite digits (e.g. $0.75$) are expressed over $10^N$ ($75/100$) and reduced by their Greatest Common Divisor ($\text{GCD} = 25 \implies 3/4$).</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const decA = document.getElementById('decA');
    const decB = document.getElementById('decB');
    const decOp = document.getElementById('decOp');
    const decPrecision = document.getElementById('decPrecision');
    const decRounding = document.getElementById('decRounding');

    const resDecVal = document.getElementById('resDecVal');
    const resExprLabel = document.getElementById('resExprLabel');
    const statFraction = document.getElementById('statFraction');
    const statPercent = document.getElementById('statPercent');
    const statScientific = document.getElementById('statScientific');
    const statParts = document.getElementById('statParts');

    function gcd(a, b) {
        a = Math.abs(a);
        b = Math.abs(b);
        while (b) {
            const t = b;
            b = a % b;
            a = t;
        }
        return a;
    }

    function decimalToFraction(val) {
        if (!isFinite(val)) return '-';
        if (Number.isInteger(val)) return `${val}`;

        const isNeg = val < 0;
        const absVal = Math.abs(val);
        const str = absVal.toString();
        const decParts = str.split('.');

        if (decParts.length < 2) return `${val}`;

        const numDecimals = Math.min(decParts[1].length, 6);
        const denominator = Math.pow(10, numDecimals);
        const numerator = Math.round(absVal * denominator);

        const common = gcd(numerator, denominator);
        const simpNum = (numerator / common) * (isNeg ? -1 : 1);
        const simpDen = denominator / common;

        const whole = Math.trunc(simpNum / simpDen);
        const remNum = Math.abs(simpNum % simpDen);

        if (remNum === 0) return `${whole}`;
        if (whole === 0) return `${simpNum} / ${simpDen}`;
        return `${simpNum} / ${simpDen} (${whole} ${remNum}/${simpDen})`;
    }

    function calculate() {
        const a = parseFloat(decA.value) || 0;
        const b = parseFloat(decB.value) || 0;
        const op = decOp.value;
        const prec = parseInt(decPrecision.value) || 4;
        const rounding = decRounding.value;

        let rawRes = 0;
        let opSym = '+';

        switch (op) {
            case 'add': rawRes = a + b; opSym = '+'; break;
            case 'sub': rawRes = a - b; opSym = '−'; break;
            case 'mul': rawRes = a * b; opSym = '×'; break;
            case 'div':
                if (b === 0) {
                    resDecVal.textContent = 'Cannot divide by 0';
                    resExprLabel.textContent = '';
                    statFraction.textContent = '-';
                    statPercent.textContent = '-';
                    statScientific.textContent = '-';
                    statParts.textContent = '-';
                    return;
                }
                rawRes = a / b;
                opSym = '÷';
                break;
            case 'pow': rawRes = Math.pow(a, b); opSym = '^'; break;
            case 'mod': rawRes = a % b; opSym = 'mod'; break;
        }

        // Apply rounding
        let rounded = rawRes;
        const factor = Math.pow(10, prec);
        if (rounding === 'round') rounded = Math.round(rawRes * factor) / factor;
        else if (rounding === 'floor') rounded = Math.floor(rawRes * factor) / factor;
        else if (rounding === 'ceil') rounded = Math.ceil(rawRes * factor) / factor;

        resDecVal.textContent = rounded.toLocaleString('en-US', { maximumFractionDigits: prec });
        resExprLabel.textContent = `${a} ${opSym} ${b} = ${rounded}`;

        statFraction.textContent = decimalToFraction(rounded);
        statPercent.textContent = `${(rounded * 100).toLocaleString('en-US', { maximumFractionDigits: prec })}%`;
        statScientific.textContent = rounded.toExponential(4);

        const intPart = Math.trunc(rounded);
        const decPart = parseFloat((rounded - intPart).toFixed(prec));
        statParts.textContent = `${intPart} and ${decPart}`;
    }

    [decA, decB].forEach(el => el.addEventListener('input', calculate));
    [decOp, decPrecision, decRounding].forEach(el => el.addEventListener('change', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_f54cae47');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_f54cae47');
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
