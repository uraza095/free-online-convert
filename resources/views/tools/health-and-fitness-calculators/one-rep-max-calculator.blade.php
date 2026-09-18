@extends('layouts.app', ['title' => 'One Rep Max Calculator (1RM) - Brzycki, Epley & Lander Formulas', 'platforms' => $platforms])

@section('content')
<style>
    .ormCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ormCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ormCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(217, 119, 6, 0.15) 0%, rgba(245, 158, 11, 0.15) 100%);
        color: #d97706;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .ormCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ormCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ormCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .ormFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .ormField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ormField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .ormInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .ormInput:focus {
        outline: none;
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.15);
    }

    /* Hero Banner */
    .ormHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resOrmBig {
        font-size: 42px;
        font-weight: 900;
        color: #fbbf24;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .ormStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .ormStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .ormStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .ormStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .ormTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .ormTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .ormTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .ormTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .ormGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .ormGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="ormCalcWrap">
    <div class="ormCalcHeader">
        <div class="ormCalcBadge"><i class="fas fa-dumbbell"></i> Powerlifting &amp; Strength Repetition Maximum Engine</div>
        <h1 class="ormCalcTitle">One Rep Max Calculator</h1>
        <p class="ormCalcSub">Estimate your 1-Rep Maximum (1RM), working percentage percentages, and rep targets across 7 validated biomechanical strength formulas.</p>
    </div>

    <div class="ormCalcCard">
        <!-- Form Inputs -->
        <div class="ormFormGrid">
            <!-- Lifted Weight -->
            <div class="ormField">
                <label><i class="fas fa-weight-hanging" style="color: #ea580c;"></i> Weight Lifted:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="ormWeight" class="ormInput" value="100" min="1" max="1000" step="0.5" style="flex: 1;">
                    <select id="ormUnit" class="ormInput" style="width: 95px;">
                        <option value="kg" selected>kg</option>
                        <option value="lbs">lbs</option>
                    </select>
                </div>
            </div>

            <!-- Repetitions Completed -->
            <div class="ormField">
                <label for="ormReps"><i class="fas fa-arrows-rotate" style="color: #0284c7;"></i> Repetitions Completed (1 - 15):</label>
                <input type="number" id="ormReps" class="ormInput" value="5" min="1" max="15" step="1">
            </div>

            <!-- Exercise Type -->
            <div class="ormField">
                <label for="ormExercise"><i class="fas fa-person-praying" style="color: #4f46e5;"></i> Primary Compound Lift:</label>
                <select id="ormExercise" class="ormInput">
                    <option value="bench" selected>Barbell Bench Press</option>
                    <option value="squat">Barbell Back Squat</option>
                    <option value="deadlift">Conventional / Sumo Deadlift</option>
                    <option value="ohp">Overhead Shoulder Press</option>
                    <option value="other">Other Exercise</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_4545e6d7" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate One Rep Max
            </button>
            <button type="button" id="btnResetTool_4545e6d7" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="ormHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Estimated 1-Rep Max (Brzycki Formula)</div>
            <div class="resOrmBig" id="resOrmBig">112.5 kg</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Epley Formula: 116.7 kg &bull; 80% 1RM Working Weight: 90.0 kg (~8 Reps)</div>
        </div>

        <!-- Metrics Grid -->
        <div class="ormStatsGrid">
            <div class="ormStatBox">
                <div class="ormStatLbl">90% 1RM (Heavy Strength)</div>
                <div class="ormStatVal" id="st90" style="color: #dc2626;">101.3 kg (~4 Reps)</div>
            </div>
            <div class="ormStatBox">
                <div class="ormStatLbl">80% 1RM (Hypertrophy)</div>
                <div class="ormStatVal" id="st80" style="color: #ea580c;">90.0 kg (~8 Reps)</div>
            </div>
            <div class="ormStatBox">
                <div class="ormStatLbl">70% 1RM (Endurance / Volume)</div>
                <div class="ormStatVal" id="st70" style="color: #059669;">78.8 kg (~12 Reps)</div>
            </div>
            <div class="ormStatBox">
                <div class="ormStatLbl">Epley 1RM Estimate</div>
                <div class="ormStatVal" id="stEpley" style="color: #4f46e5;">116.7 kg</div>
            </div>
        </div>

        <!-- Working Weight Percentage Matrix Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #d97706;"></i> 1RM Percentage Training Matrix:</div>
        <div class="ormTableWrap">
            <table class="ormTable">
                <thead>
                    <tr>
                        <th>% of 1RM</th>
                        <th>Target Load Weight</th>
                        <th>Estimated Reps</th>
                        <th>Training Adaptation Zone</th>
                    </tr>
                </thead>
                <tbody id="ormMatrixBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Strength Formula Comparison Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-square-root-variable" style="color: #0284c7;"></i> Comparison of 7 Biomechanical 1RM Formulas:</div>
        <div class="ormTableWrap">
            <table class="ormTable">
                <thead>
                    <tr>
                        <th>Biomechanical Formula</th>
                        <th>Equation</th>
                        <th>Calculated 1RM</th>
                    </tr>
                </thead>
                <tbody id="ormFormulaBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="ormGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #d97706;"></i> How 1RM Formulas Work</h4>
            <ul class="ormGuideList">
                <li><strong>Brzycki Formula:</strong> $\text{1RM} = \text{Weight} / (1.0278 - (0.0278 \times \text{Reps}))$. Most accurate for reps between 1 and 10.</li>
                <li><strong>Epley Formula:</strong> $\text{1RM} = \text{Weight} \times (1 + (\text{Reps} / 30))$. The standard formula used in powerlifting and American football strength combines.</li>
                <li><strong>Safety Tip:</strong> Calculating your 1RM from submaximal sets (e.g. 3-6 reps) prevents injury, central nervous system fatigue, and joint strain associated with true maximal singles.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const ormWeight = document.getElementById('ormWeight');
    const ormUnit = document.getElementById('ormUnit');
    const ormReps = document.getElementById('ormReps');

    const resOrmBig = document.getElementById('resOrmBig');
    const resSummary = document.getElementById('resSummary');

    const st90 = document.getElementById('st90');
    const st80 = document.getElementById('st80');
    const st70 = document.getElementById('st70');
    const stEpley = document.getElementById('stEpley');

    const ormMatrixBody = document.getElementById('ormMatrixBody');
    const ormFormulaBody = document.getElementById('ormFormulaBody');

    function calculate() {
        const w = parseFloat(ormWeight.value) || 100;
        const r = parseFloat(ormReps.value) || 5;
        const unit = ormUnit.value;

        if (r === 1) {
            var brzycki = w;
            var epley = w;
            var lander = w;
            var lombardi = w;
            var mayhew = w;
            var oconner = w;
            var wathan = w;
        } else {
            var brzycki = w / (1.0278 - (0.0278 * r));
            var epley = w * (1 + (r / 30));
            var lander = (100 * w) / (101.3 - (2.67123 * r));
            var lombardi = w * Math.pow(r, 0.10);
            var mayhew = (100 * w) / (52.2 + (41.9 * Math.exp(-0.055 * r)));
            var oconner = w * (1 + (0.025 * r));
            var wathan = (100 * w) / (48.8 + (53.8 * Math.exp(-0.075 * r)));
        }

        const base1Rm = brzycki;

        resOrmBig.textContent = `${base1Rm.toFixed(1)} ${unit}`;
        resSummary.textContent = `Epley 1RM: ${epley.toFixed(1)} ${unit} \u2022 80% Working Weight: ${(base1Rm * 0.80).toFixed(1)} ${unit} (~8 Reps)`;

        st90.textContent = `${(base1Rm * 0.90).toFixed(1)} ${unit} (~4 Reps)`;
        st80.textContent = `${(base1Rm * 0.80).toFixed(1)} ${unit} (~8 Reps)`;
        st70.textContent = `${(base1Rm * 0.70).toFixed(1)} ${unit} (~12 Reps)`;
        stEpley.textContent = `${epley.toFixed(1)} ${unit}`;

        // Percentage Matrix
        const matrix = [
            { pct: 1.00, reps: '1 Rep', goal: 'Absolute Maximum 1RM', color: '#dc2626' },
            { pct: 0.95, reps: '2 Reps', goal: 'Peak Power & Neural Drive', color: '#ea580c' },
            { pct: 0.90, reps: '3-4 Reps', goal: 'Heavy Strength (Powerlifting)', color: '#ea580c' },
            { pct: 0.85, reps: '5-6 Reps', goal: 'Strength & Myofibrillar Mass', color: '#d97706' },
            { pct: 0.80, reps: '7-8 Reps', goal: 'Optimal Muscle Hypertrophy', color: '#059669' },
            { pct: 0.75, reps: '9-10 Reps', goal: 'Hypertrophy & Pump', color: '#059669' },
            { pct: 0.70, reps: '11-12 Reps', goal: 'Volume & Local Muscular Endurance', color: '#0284c7' },
            { pct: 0.65, reps: '13-15 Reps', goal: 'Strength Endurance', color: '#0284c7' },
            { pct: 0.60, reps: '16-20 Reps', goal: 'Capillarization & Recovery', color: '#4f46e5' },
            { pct: 0.50, reps: '20+ Reps', goal: 'Warm-up / Speed Work', color: '#64748b' }
        ];

        ormMatrixBody.innerHTML = '';
        matrix.forEach(m => {
            const load = (base1Rm * m.pct).toFixed(1);
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong style="color: ${m.color}; font-size: 14px;">${Math.round(m.pct * 100)}%</strong></td>
                <td><strong style="font-family: monospace; font-size: 15px; color: #0f172a;">${load} ${unit}</strong></td>
                <td><span style="font-weight: 700; color: #334155;">${m.reps}</span></td>
                <td><span style="color: #475569; font-size: 12.5px;">${m.goal}</span></td>
            `;
            ormMatrixBody.appendChild(tr);
        });

        // Formulas
        const formulas = [
            { name: 'Brzycki Formula (1993)', eq: 'Weight / (1.0278 - 0.0278 \u00D7 Reps)', val: brzycki },
            { name: 'Epley Formula (1985)', eq: 'Weight \u00D7 (1 + Reps / 30)', val: epley },
            { name: 'Lander Formula (1985)', eq: '100 \u00D7 Weight / (101.3 - 2.67123 \u00D7 Reps)', val: lander },
            { name: 'Lombardi Formula (1989)', eq: 'Weight \u00D7 Reps^0.10', val: lombardi },
            { name: 'Mayhew et al. (1992)', eq: '100 \u00D7 Weight / (52.2 + 41.9 \u00D7 e^(-0.055 \u00D7 Reps))', val: mayhew },
            { name: 'O\'Conner et al. (1989)', eq: 'Weight \u00D7 (1 + 0.025 \u00D7 Reps)', val: oconner },
            { name: 'Wathan Formula (1994)', eq: '100 \u00D7 Weight / (48.8 + 53.8 \u00D7 e^(-0.075 \u00D7 Reps))', val: wathan }
        ];

        ormFormulaBody.innerHTML = '';
        formulas.forEach(f => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${f.name}</strong></td>
                <td><span style="font-family: monospace; color: #64748b; font-size: 12.5px;">${f.eq}</span></td>
                <td><strong style="color: #d97706; font-family: monospace; font-size: 15px;">${f.val.toFixed(1)} ${unit}</strong></td>
            `;
            ormFormulaBody.appendChild(tr);
        });
    }

    [ormWeight, ormUnit, ormReps].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_4545e6d7');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_4545e6d7');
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
