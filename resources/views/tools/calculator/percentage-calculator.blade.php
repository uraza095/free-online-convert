@extends('layouts.app', ['title' => 'Percentage Calculator - 6-in-1 Free Online % Calculations', 'platforms' => $platforms])

@section('content')
<style>
    .pctCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pctCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pctCalcBadge {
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
    .pctCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pctCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }

    /* Calculator Cards Grid */
    .pctGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(440px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .pctGrid { grid-template-columns: 1fr; }
    }

    .pctCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 24px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.03);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .pctCardTitle {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .pctInlineForm {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 16px;
    }
    .pctInput {
        width: 105px;
        padding: 8px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        background: #f8fafc;
        text-align: center;
    }
    .pctInput:focus {
        outline: none;
        border-color: #10b981;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15);
    }

    /* Result Box */
    .pctResBox {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .pctResVal {
        font-size: 22px;
        font-weight: 900;
        color: #059669;
        font-family: monospace;
    }
    .pctResFormula {
        font-size: 11px;
        color: #166534;
        font-family: monospace;
    }

    .pctGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 24px;
        margin-top: 10px;
    }
    .pctGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pctCalcWrap">
    <div class="pctCalcHeader">
        <div class="pctCalcBadge"><i class="fas fa-percent"></i> 6-in-1 Instant Mathematical Suite</div>
        <h1 class="pctCalcTitle">Percentage Calculator</h1>
        <p class="pctCalcSub">Solve any percentage problem in real time: portion calculations, percentage changes, increases/decreases, difference comparison, and reverse math.</p>
    </div>

    <div class="pctGrid">
        <!-- 1. What is X% of Y -->
        <div class="pctCard">
            <div>
                <div class="pctCardTitle"><i class="fas fa-calculator" style="color: #10b981;"></i> What is X% of Y?</div>
                <div class="pctInlineForm">
                    <span>What is</span>
                    <input type="number" class="pctInput" id="c1_x" value="15" step="any">
                    <span>% of</span>
                    <input type="number" class="pctInput" id="c1_y" value="250" step="any">
                    <span>?</span>
                </div>
            </div>
            <div class="pctResBox">
                <div>
                    <div style="font-size: 11px; color: #166534; font-weight: 700;">Result</div>
                    <div class="pctResVal" id="c1_res">37.5</div>
                </div>
                <div class="pctResFormula" id="c1_form">(15 / 100) &times; 250 = 37.5</div>
            </div>
        </div>

        <!-- 2. X is what % of Y -->
        <div class="pctCard">
            <div>
                <div class="pctCardTitle"><i class="fas fa-divide" style="color: #3b82f6;"></i> X is what percent of Y?</div>
                <div class="pctInlineForm">
                    <input type="number" class="pctInput" id="c2_x" value="45" step="any">
                    <span>is what % of</span>
                    <input type="number" class="pctInput" id="c2_y" value="180" step="any">
                    <span>?</span>
                </div>
            </div>
            <div class="pctResBox" style="background: #eff6ff; border-color: #bfdbfe;">
                <div>
                    <div style="font-size: 11px; color: #1e40af; font-weight: 700;">Percentage</div>
                    <div class="pctResVal" id="c2_res" style="color: #2563eb;">25%</div>
                </div>
                <div class="pctResFormula" id="c2_form" style="color: #1e40af;">(45 / 180) &times; 100 = 25%</div>
            </div>
        </div>

        <!-- 3. Percentage Increase / Decrease (From A to B) -->
        <div class="pctCard">
            <div>
                <div class="pctCardTitle"><i class="fas fa-arrow-trend-up" style="color: #8b5cf6;"></i> % Change (From A to B)</div>
                <div class="pctInlineForm">
                    <span>From</span>
                    <input type="number" class="pctInput" id="c3_a" value="80" step="any">
                    <span>to</span>
                    <input type="number" class="pctInput" id="c3_b" value="120" step="any">
                    <span>=</span>
                </div>
            </div>
            <div class="pctResBox" style="background: #f5f3ff; border-color: #ddd6fe;">
                <div>
                    <div style="font-size: 11px; color: #5b21b6; font-weight: 700;" id="c3_type">Increase</div>
                    <div class="pctResVal" id="c3_res" style="color: #7c3aed;">+50%</div>
                </div>
                <div class="pctResFormula" id="c3_form" style="color: #5b21b6;">((120 - 80) / 80) &times; 100</div>
            </div>
        </div>

        <!-- 4. Add / Subtract % from a Number -->
        <div class="pctCard">
            <div>
                <div class="pctCardTitle"><i class="fas fa-plus-minus" style="color: #ea580c;"></i> Add or Subtract %</div>
                <div class="pctInlineForm">
                    <select id="c4_op" style="padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-weight: 700; background: #f8fafc;">
                        <option value="add">Add (+)</option>
                        <option value="sub">Subtract (−)</option>
                    </select>
                    <input type="number" class="pctInput" id="c4_pct" value="20" step="any">
                    <span>% to/from</span>
                    <input type="number" class="pctInput" id="c4_val" value="150" step="any">
                </div>
            </div>
            <div class="pctResBox" style="background: #fff7ed; border-color: #fed7aa;">
                <div>
                    <div style="font-size: 11px; color: #9a3412; font-weight: 700;">Final Amount</div>
                    <div class="pctResVal" id="c4_res" style="color: #ea580c;">180</div>
                </div>
                <div class="pctResFormula" id="c4_form" style="color: #9a3412;">150 + (20% of 150) = 180</div>
            </div>
        </div>

        <!-- 5. Percentage Difference Between Two Values -->
        <div class="pctCard">
            <div>
                <div class="pctCardTitle"><i class="fas fa-scale-balanced" style="color: #ec4899;"></i> Percentage Difference</div>
                <div class="pctInlineForm">
                    <span>Value 1:</span>
                    <input type="number" class="pctInput" id="c5_v1" value="25" step="any">
                    <span>Value 2:</span>
                    <input type="number" class="pctInput" id="c5_v2" value="35" step="any">
                </div>
            </div>
            <div class="pctResBox" style="background: #fdf2f8; border-color: #fbcfe8;">
                <div>
                    <div style="font-size: 11px; color: #9d174d; font-weight: 700;">Difference</div>
                    <div class="pctResVal" id="c5_res" style="color: #db2777;">33.33%</div>
                </div>
                <div class="pctResFormula" id="c5_form" style="color: #9d174d;">|25 - 35| / ((25 + 35) / 2) &times; 100</div>
            </div>
        </div>

        <!-- 6. Reverse Percentage (Find Original Value) -->
        <div class="pctCard">
            <div>
                <div class="pctCardTitle"><i class="fas fa-rotate-left" style="color: #0284c7;"></i> Reverse % (Find Original)</div>
                <div class="pctInlineForm">
                    <input type="number" class="pctInput" id="c6_final" value="85" step="any">
                    <span>is the result of a</span>
                    <input type="number" class="pctInput" id="c6_pct" value="15" step="any" style="width: 75px;">
                    <span>%</span>
                    <select id="c6_type" style="padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 8px; font-weight: 700; background: #f8fafc;">
                        <option value="discount">Discount (−)</option>
                        <option value="markup">Markup (+)</option>
                    </select>
                </div>
            </div>
            <div class="pctResBox" style="background: #f0f9ff; border-color: #bae6fd;">
                <div>
                    <div style="font-size: 11px; color: #075985; font-weight: 700;">Original Value</div>
                    <div class="pctResVal" id="c6_res" style="color: #0284c7;">100</div>
                </div>
                <div class="pctResFormula" id="c6_form" style="color: #075985;">85 / (1 - 0.15) = 100</div>
            </div>
        </div>
    </div>

    <!-- Action Button Bar -->
    <div style="display: flex; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
        <button type="button" id="btnCalcPctAll" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.25); transition: transform 0.15s;">
            <i class="fas fa-calculator"></i> Calculate All Percentages
        </button>
        <button type="button" id="btnResetPctAll" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer;">
            <i class="fas fa-rotate-left"></i> Reset Defaults
        </button>
    </div>

    <!-- Guide Box -->
    <div class="pctGuideBox">
        <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #10b981;"></i> Common Percentage Formulas</h4>
        <ul class="pctGuideList">
            <li><strong>Percentage of Value:</strong> $\text{Result} = (\text{Percent} / 100) \times \text{Base}$. Example: $15\% \times 200 = 30$.</li>
            <li><strong>Percentage Change:</strong> $\text{Change } \% = \frac{\text{New Value} - \text{Old Value}}{|\text{Old Value}|} \times 100$.</li>
            <li><strong>Percentage Difference:</strong> $\text{Difference } \% = \frac{|V_1 - V_2|}{(V_1 + V_2) / 2} \times 100$.</li>
        </ul>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. What is X% of Y
    const c1_x = document.getElementById('c1_x');
    const c1_y = document.getElementById('c1_y');
    const c1_res = document.getElementById('c1_res');
    const c1_form = document.getElementById('c1_form');

    function calc1() {
        const x = parseFloat(c1_x.value) || 0;
        const y = parseFloat(c1_y.value) || 0;
        const res = (x / 100) * y;
        const fmt = parseFloat(res.toFixed(4));
        c1_res.textContent = fmt;
        c1_form.textContent = `(${x} / 100) \u00D7 ${y} = ${fmt}`;
    }

    // 2. X is what % of Y
    const c2_x = document.getElementById('c2_x');
    const c2_y = document.getElementById('c2_y');
    const c2_res = document.getElementById('c2_res');
    const c2_form = document.getElementById('c2_form');

    function calc2() {
        const x = parseFloat(c2_x.value) || 0;
        const y = parseFloat(c2_y.value) || 0;
        if (y === 0) {
            c2_res.textContent = '0%';
            c2_form.textContent = 'Cannot divide by zero';
            return;
        }
        const res = (x / y) * 100;
        const fmt = parseFloat(res.toFixed(4));
        c2_res.textContent = `${fmt}%`;
        c2_form.textContent = `(${x} / ${y}) \u00D7 100 = ${fmt}%`;
    }

    // 3. % Change
    const c3_a = document.getElementById('c3_a');
    const c3_b = document.getElementById('c3_b');
    const c3_res = document.getElementById('c3_res');
    const c3_type = document.getElementById('c3_type');
    const c3_form = document.getElementById('c3_form');

    function calc3() {
        const a = parseFloat(c3_a.value) || 0;
        const b = parseFloat(c3_b.value) || 0;
        if (a === 0) {
            c3_res.textContent = '0%';
            c3_form.textContent = 'Initial value cannot be zero';
            return;
        }
        const diff = b - a;
        const pct = (diff / Math.abs(a)) * 100;
        const fmt = parseFloat(pct.toFixed(4));

        if (diff > 0) {
            c3_type.textContent = 'Increase';
            c3_res.textContent = `+${fmt}%`;
            c3_res.style.color = '#10b981';
        } else if (diff < 0) {
            c3_type.textContent = 'Decrease';
            c3_res.textContent = `${fmt}%`;
            c3_res.style.color = '#ef4444';
        } else {
            c3_type.textContent = 'No Change';
            c3_res.textContent = '0%';
            c3_res.style.color = '#64748b';
        }
        c3_form.textContent = `((${b} - ${a}) / ${a}) \u00D7 100`;
    }

    // 4. Add / Subtract %
    const c4_op = document.getElementById('c4_op');
    const c4_pct = document.getElementById('c4_pct');
    const c4_val = document.getElementById('c4_val');
    const c4_res = document.getElementById('c4_res');
    const c4_form = document.getElementById('c4_form');

    function calc4() {
        const op = c4_op.value;
        const pct = parseFloat(c4_pct.value) || 0;
        const val = parseFloat(c4_val.value) || 0;
        const delta = (pct / 100) * val;
        const res = op === 'add' ? (val + delta) : (val - delta);
        const fmt = parseFloat(res.toFixed(4));
        c4_res.textContent = fmt;
        c4_form.textContent = `${val} ${op === 'add' ? '+' : '-'} (${pct}% of ${val}) = ${fmt}`;
    }

    // 5. % Difference
    const c5_v1 = document.getElementById('c5_v1');
    const c5_v2 = document.getElementById('c5_v2');
    const c5_res = document.getElementById('c5_res');
    const c5_form = document.getElementById('c5_form');

    function calc5() {
        const v1 = parseFloat(c5_v1.value) || 0;
        const v2 = parseFloat(c5_v2.value) || 0;
        const avg = (v1 + v2) / 2;
        if (avg === 0) {
            c5_res.textContent = '0%';
            return;
        }
        const diff = (Math.abs(v1 - v2) / avg) * 100;
        const fmt = parseFloat(diff.toFixed(4));
        c5_res.textContent = `${fmt}%`;
        c5_form.textContent = `|${v1} - ${v2}| / ((${v1} + ${v2}) / 2) \u00D7 100`;
    }

    // 6. Reverse %
    const c6_final = document.getElementById('c6_final');
    const c6_pct = document.getElementById('c6_pct');
    const c6_type = document.getElementById('c6_type');
    const c6_res = document.getElementById('c6_res');
    const c6_form = document.getElementById('c6_form');

    function calc6() {
        const finalVal = parseFloat(c6_final.value) || 0;
        const pct = parseFloat(c6_pct.value) || 0;
        const isDiscount = c6_type.value === 'discount';

        const factor = isDiscount ? (1 - (pct / 100)) : (1 + (pct / 100));
        if (factor === 0) {
            c6_res.textContent = '0';
            return;
        }
        const orig = finalVal / factor;
        const fmt = parseFloat(orig.toFixed(4));
        c6_res.textContent = fmt;
        c6_form.textContent = `${finalVal} / (1 ${isDiscount ? '-' : '+'} ${pct / 100}) = ${fmt}`;
    }

    [c1_x, c1_y].forEach(el => el.addEventListener('input', calc1));
    [c2_x, c2_y].forEach(el => el.addEventListener('input', calc2));
    [c3_a, c3_b].forEach(el => el.addEventListener('input', calc3));
    [c4_op, c4_pct, c4_val].forEach(el => el.addEventListener('input', calc4));
    [c5_v1, c5_v2].forEach(el => el.addEventListener('input', calc5));
    [c6_final, c6_pct, c6_type].forEach(el => el.addEventListener('input', calc6));

    function calcAll() {
        calc1();
        calc2();
        calc3();
        calc4();
        calc5();
        calc6();
    }

    const btnCalc = document.getElementById('btnCalcPctAll');
    if (btnCalc) {
        btnCalc.addEventListener('click', calcAll);
    }
    const btnReset = document.getElementById('btnResetPctAll');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            c1_x.value = 15; c1_y.value = 250;
            c2_x.value = 45; c2_y.value = 180;
            c3_a.value = 80; c3_b.value = 120;
            c4_op.value = 'add'; c4_pct.value = 20; c4_val.value = 150;
            c5_v1.value = 120; c5_v2.value = 150;
            c6_final.value = 85; c6_pct.value = 15; c6_type.value = 'discount';
            calcAll();
        });
    }

    calcAll();
});
</script>
@endsection
