@extends('layouts.app', ['title' => 'Heart Rate Calculator - Target Training Zones & Karvonen Formula', 'platforms' => $platforms])

@section('content')
<style>
    .hrCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .hrCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .hrCalcBadge {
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
    .hrCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .hrCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .hrCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .hrTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .hrTabBtn {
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
    .hrTabBtn.active {
        background: #fee2e2;
        color: #dc2626;
    }

    /* Form Grids */
    .hrFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .hrField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .hrField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .hrInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .hrInput:focus {
        outline: none;
        border-color: #dc2626;
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15);
    }

    /* Hero Banner */
    .hrHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resHrBig {
        font-size: 42px;
        font-weight: 900;
        color: #f87171;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Metrics Grid */
    .hrStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .hrStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .hrStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .hrStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        font-family: monospace;
    }

    /* Schedule Table */
    .hrTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .hrTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .hrTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .hrTable td {
        padding: 12px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .hrZoneTag {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 800;
        font-size: 11.5px;
    }

    .hrGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .hrGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="hrCalcWrap">
    <div class="hrCalcHeader">
        <div class="hrCalcBadge"><i class="fas fa-heart-pulse"></i> Cardiovascular Training Zones &amp; Karvonen Engine</div>
        <h1 class="hrCalcTitle">Heart Rate Calculator</h1>
        <p class="hrCalcSub">Calculate your maximum heart rate (HRmax), resting heart rate reserve (HRR), and optimal cardiovascular target training zones.</p>
    </div>

    <div class="hrCalcCard">
        <!-- Tabs -->
        <div class="hrTabs">
            <button type="button" class="hrTabBtn active" id="tabModeKarvonen"><i class="fas fa-sliders"></i> Karvonen Formula (With Resting HR &bull; Recommended)</button>
            <button type="button" class="hrTabBtn" id="tabModeStandard"><i class="fas fa-percent"></i> Standard % HRmax Method</button>
        </div>

        <!-- Form Inputs -->
        <div class="hrFormGrid">
            <!-- Age -->
            <div class="hrField">
                <label for="hrAge"><i class="fas fa-user" style="color: #0284c7;"></i> Age (Years):</label>
                <input type="number" id="hrAge" class="hrInput" value="30" min="10" max="100">
            </div>

            <!-- Resting Heart Rate -->
            <div class="hrField" id="boxHrResting">
                <label for="hrResting"><i class="fas fa-bed" style="color: #059669;"></i> Resting Heart Rate (BPM):</label>
                <input type="number" id="hrResting" class="hrInput" value="60" min="30" max="120">
            </div>

            <!-- Formula Selection -->
            <div class="hrField">
                <label for="hrFormula"><i class="fas fa-square-root-variable" style="color: #4f46e5;"></i> HRmax Formula:</label>
                <select id="hrFormula" class="hrInput">
                    <option value="tanaka" selected>Tanaka Formula (208 - 0.7 &times; Age &bull; Clinical Gold Standard)</option>
                    <option value="haskell">Haskell &amp; Fox Formula (220 - Age &bull; Classic)</option>
                    <option value="gellish">Gellish Formula (207 - 0.7 &times; Age)</option>
                    <option value="hunt">Nes et al. HUNT Study (211 - 0.64 &times; Age)</option>
                </select>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_595aae3f" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Heart Rate
            </button>
            <button type="button" id="btnResetTool_595aae3f" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="hrHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Estimated Maximum Heart Rate (HRmax)</div>
            <div class="resHrBig" id="resHrBig">187 BPM</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Heart Rate Reserve (HRR): 127 BPM &bull; Zone 2 Target: 136 - 149 BPM</div>
        </div>

        <!-- Metrics Grid -->
        <div class="hrStatsGrid">
            <div class="hrStatBox">
                <div class="hrStatLbl">Max Heart Rate</div>
                <div class="hrStatVal" id="stMaxHr" style="color: #dc2626;">187 BPM</div>
            </div>
            <div class="hrStatBox">
                <div class="hrStatLbl">Heart Rate Reserve (HRR)</div>
                <div class="hrStatVal" id="stHrr" style="color: #0284c7;">127 BPM</div>
            </div>
            <div class="hrStatBox">
                <div class="hrStatLbl">Aerobic Fat Burn (Zone 2)</div>
                <div class="hrStatVal" id="stZone2" style="color: #059669;">136 - 149 BPM</div>
            </div>
            <div class="hrStatBox">
                <div class="hrStatLbl">Anaerobic Threshold (Zone 4)</div>
                <div class="hrStatVal" id="stZone4" style="color: #ea580c;">162 - 174 BPM</div>
            </div>
        </div>

        <!-- Cardiovascular Training Zones Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-table" style="color: #dc2626;"></i> 5 Cardiovascular Training Heart Rate Zones:</div>
        <div class="hrTableWrap">
            <table class="hrTable">
                <thead>
                    <tr>
                        <th>Training Zone</th>
                        <th>Intensity Range</th>
                        <th>Target Heart Rate</th>
                        <th>Primary Physiological Benefit</th>
                    </tr>
                </thead>
                <tbody id="hrZoneBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="hrGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #dc2626;"></i> The Physiology of Heart Rate Training</h4>
            <ul class="hrGuideList">
                <li><strong>Karvonen Formula:</strong> $\text{Target HR} = \text{Resting HR} + (\% \text{Intensity} \times (\text{HRmax} - \text{Resting HR}))$. Because it factors in resting pulse, it accurately reflects individual cardiovascular conditioning.</li>
                <li><strong>Zone 2 Training:</strong> Exercising at $60-70\%$ of heart rate reserve maximizes mitochondrial growth and capillary density while relying almost exclusively on fat oxidation for fuel.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabModeKarvonen = document.getElementById('tabModeKarvonen');
    const tabModeStandard = document.getElementById('tabModeStandard');

    const boxHrResting = document.getElementById('boxHrResting');
    const hrAge = document.getElementById('hrAge');
    const hrResting = document.getElementById('hrResting');
    const hrFormula = document.getElementById('hrFormula');

    const resHrBig = document.getElementById('resHrBig');
    const resSummary = document.getElementById('resSummary');

    const stMaxHr = document.getElementById('stMaxHr');
    const stHrr = document.getElementById('stHrr');
    const stZone2 = document.getElementById('stZone2');
    const stZone4 = document.getElementById('stZone4');
    const hrZoneBody = document.getElementById('hrZoneBody');

    let mode = 'karvonen'; // 'karvonen' or 'standard'

    tabModeKarvonen.onclick = () => {
        mode = 'karvonen';
        tabModeKarvonen.classList.add('active');
        tabModeStandard.classList.remove('active');
        boxHrResting.style.display = 'flex';
        calculate();
    };

    tabModeStandard.onclick = () => {
        mode = 'standard';
        tabModeStandard.classList.add('active');
        tabModeKarvonen.classList.remove('active');
        boxHrResting.style.display = 'none';
        calculate();
    };

    function calculate() {
        const age = parseFloat(hrAge.value) || 30;
        const rhr = parseFloat(hrResting.value) || 60;
        const formula = hrFormula.value;

        let maxHr = 0;
        if (formula === 'tanaka') {
            maxHr = Math.round(208 - (0.7 * age));
        } else if (formula === 'haskell') {
            maxHr = Math.round(220 - age);
        } else if (formula === 'gellish') {
            maxHr = Math.round(207 - (0.7 * age));
        } else if (formula === 'hunt') {
            maxHr = Math.round(211 - (0.64 * age));
        }

        const hrr = Math.max(0, maxHr - rhr);

        function getBpm(pct) {
            if (mode === 'karvonen') {
                return Math.round(rhr + (pct * hrr));
            }
            return Math.round(pct * maxHr);
        }

        const zones = [
            {
                name: 'Zone 1: Very Light',
                tag: 'Active Recovery',
                minPct: 0.50,
                maxPct: 0.60,
                color: '#0284c7',
                bg: '#e0f2fe',
                benefit: 'Warm-up, active muscle recovery, post-workout cooldown'
            },
            {
                name: 'Zone 2: Light',
                tag: 'Fat Burning & Base',
                minPct: 0.60,
                maxPct: 0.70,
                color: '#059669',
                bg: '#d1fae5',
                benefit: 'Mitochondrial density, maximal fat oxidation, aerobic foundation'
            },
            {
                name: 'Zone 3: Moderate',
                tag: 'Aerobic Endurance',
                minPct: 0.70,
                maxPct: 0.80,
                color: '#d97706',
                bg: '#fef3c7',
                benefit: 'Cardiovascular efficiency, lung capacity, marathon race pace'
            },
            {
                name: 'Zone 4: Hard',
                tag: 'Lactate Threshold',
                minPct: 0.80,
                maxPct: 0.90,
                color: '#ea580c',
                bg: '#ffedd5',
                benefit: 'Anaerobic threshold, lactate buffering capacity, high-speed stamina'
            },
            {
                name: 'Zone 5: Maximum',
                tag: 'VO2 Max & Speed',
                minPct: 0.90,
                maxPct: 1.00,
                color: '#dc2626',
                bg: '#fee2e2',
                benefit: 'Peak athletic power, maximal oxygen uptake (VO2 Max), sprint intervals'
            }
        ];

        const z2Low = getBpm(0.60);
        const z2High = getBpm(0.70);
        const z4Low = getBpm(0.80);
        const z4High = getBpm(0.90);

        resHrBig.textContent = `${maxHr} BPM`;
        resSummary.textContent = mode === 'karvonen' 
            ? `Heart Rate Reserve (HRR): ${hrr} BPM \u2022 Zone 2 Target: ${z2Low} - ${z2High} BPM`
            : `Standard % Max HR \u2022 Zone 2 Target: ${z2Low} - ${z2High} BPM`;

        stMaxHr.textContent = `${maxHr} BPM`;
        stHrr.textContent = mode === 'karvonen' ? `${hrr} BPM` : 'N/A';
        stZone2.textContent = `${z2Low} - ${z2High} BPM`;
        stZone4.textContent = `${z4Low} - ${z4High} BPM`;

        hrZoneBody.innerHTML = '';
        zones.forEach(z => {
            const minBpm = getBpm(z.minPct);
            const maxBpm = getBpm(z.maxPct);

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    <strong style="color: #0f172a;">${z.name}</strong><br>
                    <span class="hrZoneTag" style="background: ${z.bg}; color: ${z.color};">${z.tag}</span>
                </td>
                <td><strong style="color: #64748b;">${Math.round(z.minPct * 100)}% &ndash; ${Math.round(z.maxPct * 100)}%</strong></td>
                <td><strong style="font-family: monospace; font-size: 15px; color: ${z.color};">${minBpm} &ndash; ${maxBpm} BPM</strong></td>
                <td><span style="color: #475569; font-size: 12.5px;">${z.benefit}</span></td>
            `;
            hrZoneBody.appendChild(tr);
        });
    }

    [hrAge, hrResting, hrFormula].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_595aae3f');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_595aae3f');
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
