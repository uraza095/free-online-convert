@extends('layouts.app', ['title' => 'Pregnancy Due Date Calculator - EDD, Trimester & Gestational Timeline', 'platforms' => $platforms])

@section('content')
<style>
    .pregCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pregCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pregCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(236, 72, 153, 0.15) 0%, rgba(219, 39, 119, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pregCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pregCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pregCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .pregTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .pregTabBtn {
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
    .pregTabBtn.active {
        background: #fdf2f8;
        color: #db2777;
    }

    /* Form Grids */
    .pregFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .pregField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .pregField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .pregInput {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .pregInput:focus {
        outline: none;
        border-color: #db2777;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Hero Banner */
    .pregHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPregBig {
        font-size: 38px;
        font-weight: 900;
        color: #f472b6;
        font-family: inherit;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Progress Gauge Bar */
    .pregProgressTrack {
        height: 16px;
        border-radius: 99px;
        background: #334155;
        overflow: hidden;
        margin: 18px 0 10px 0;
    }
    .pregProgressBar {
        height: 100%;
        background: linear-gradient(to right, #ec4899, #f43f5e);
        transition: width 0.3s;
    }

    /* Metrics Grid */
    .pregStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .pregStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
    }
    .pregStatLbl {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .pregStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Schedule Table */
    .pregTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-bottom: 24px;
    }
    .pregTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .pregTable th {
        background: #f1f5f9;
        padding: 12px 14px;
        font-weight: 800;
        color: #334155;
    }
    .pregTable td {
        padding: 10px 14px;
        border-top: 1px solid #e2e8f0;
    }

    .pregGuideBox {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 22px;
        margin-top: 24px;
    }
    .pregGuideList {
        margin: 0;
        padding-left: 20px;
        color: #475569;
        font-size: 13.5px;
        line-height: 1.6;
    }
</style>

<div class="pregCalcWrap">
    <div class="pregCalcHeader">
        <div class="pregCalcBadge"><i class="fas fa-baby"></i> Clinical Obstetric Due Date &amp; Gestation Timeline Engine</div>
        <h1 class="pregCalcTitle">Pregnancy Due Date Calculator</h1>
        <p class="pregCalcSub">Calculate your estimated delivery date (EDD), current gestational age, pregnancy trimester, and clinical prenatal milestones.</p>
    </div>

    <div class="pregCalcCard">
        <!-- Tabs for Methods -->
        <div class="pregTabs">
            <button type="button" class="pregTabBtn active" id="tabModeLmp"><i class="fas fa-calendar-days"></i> Last Period (LMP)</button>
            <button type="button" class="pregTabBtn" id="tabModeConception"><i class="fas fa-heart"></i> Conception Date</button>
            <button type="button" class="pregTabBtn" id="tabModeIvf"><i class="fas fa-dna"></i> IVF Transfer Date</button>
            <button type="button" class="pregTabBtn" id="tabModeUltrasound"><i class="fas fa-camera"></i> Ultrasound Dating</button>
        </div>

        <!-- Form Inputs -->
        <div class="pregFormGrid">
            <!-- Mode 1: LMP -->
            <div class="pregField" id="boxLmpDate">
                <label for="pgLmp"><i class="fas fa-calendar-day" style="color: #db2777;"></i> First Day of Last Period:</label>
                <input type="date" id="pgLmp" class="pregInput">
            </div>

            <div class="pregField" id="boxLmpCycle">
                <label for="pgCycle"><i class="fas fa-arrows-rotate" style="color: #4f46e5;"></i> Average Menstrual Cycle (Days):</label>
                <input type="number" id="pgCycle" class="pregInput" value="28" min="20" max="45" step="1">
            </div>

            <!-- Mode 2: Conception -->
            <div class="pregField" id="boxConceptionDate" style="display: none;">
                <label for="pgConception"><i class="fas fa-heart" style="color: #e11d48;"></i> Known Conception / Ovulation Date:</label>
                <input type="date" id="pgConception" class="pregInput">
            </div>

            <!-- Mode 3: IVF -->
            <div class="pregField" id="boxIvfDate" style="display: none;">
                <label for="pgIvf"><i class="fas fa-calendar-check" style="color: #0284c7;"></i> Embryo Transfer Date:</label>
                <input type="date" id="pgIvf" class="pregInput">
            </div>

            <div class="pregField" id="boxIvfType" style="display: none;">
                <label for="pgIvfType"><i class="fas fa-dna" style="color: #9333ea;"></i> Embryo Transfer Type:</label>
                <select id="pgIvfType" class="pregInput">
                    <option value="5" selected>Day 5 Blastocyst Transfer</option>
                    <option value="3">Day 3 Embryo Transfer</option>
                    <option value="6">Day 6 Blastocyst Transfer</option>
                </select>
            </div>

            <!-- Mode 4: Ultrasound -->
            <div class="pregField" id="boxUsDate" style="display: none;">
                <label for="pgUsDate"><i class="fas fa-camera" style="color: #059669;"></i> Date of Ultrasound Scan:</label>
                <input type="date" id="pgUsDate" class="pregInput">
            </div>

            <div class="pregField" id="boxUsAge" style="display: none;">
                <label><i class="fas fa-clock" style="color: #ea580c;"></i> Ultrasound Gestational Age:</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="pgUsWeeks" class="pregInput" value="8" min="3" max="40" style="flex: 1;" placeholder="Weeks">
                    <input type="number" id="pgUsDays" class="pregInput" value="3" min="0" max="6" style="flex: 1;" placeholder="Days">
                </div>
            </div>
        </div>

        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_f4fe2b92" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Pregnancy Due Date
            </button>
            <button type="button" id="btnResetTool_f4fe2b92" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <!-- Hero Result Card -->
        <div class="pregHeroCard">
            <div style="font-size: 11px; text-transform: uppercase; font-weight: 800; color: #94a3b8; letter-spacing: 0.05em; margin-bottom: 4px;">Estimated Due Date (EDD)</div>
            <div class="resPregBig" id="resPregBig">May 29, 2027</div>
            <div style="font-size: 13px; color: #cbd5e1;" id="resSummary">Gestational Age: 12 Weeks 3 Days &bull; 1st Trimester (94 Days Pregnant)</div>
            
            <!-- Progress Bar -->
            <div class="pregProgressTrack">
                <div class="pregProgressBar" id="pregBar" style="width: 30%;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 11px; color: #94a3b8; font-weight: 700;">
                <span>Conception (0 wks)</span>
                <span>1st Tri (13 wks)</span>
                <span>2nd Tri (27 wks)</span>
                <span>Full Term (40 wks)</span>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="pregStatsGrid">
            <div class="pregStatBox">
                <div class="pregStatLbl">Current Trimester</div>
                <div class="pregStatVal" id="stTrimester" style="color: #db2777;">1st Trimester</div>
            </div>
            <div class="pregStatBox">
                <div class="pregStatLbl">Days Remaining</div>
                <div class="pregStatVal" id="stDaysLeft" style="color: #ea580c;">186 Days Left</div>
            </div>
            <div class="pregStatBox">
                <div class="pregStatLbl">Conception Date</div>
                <div class="pregStatVal" id="stConceptionDate" style="color: #4f46e5;">Sep 05, 2026</div>
            </div>
            <div class="pregStatBox">
                <div class="pregStatLbl">Baby Size Analogy</div>
                <div class="pregStatVal" id="stBabySize" style="color: #059669;">Lime (~5.4 cm)</div>
            </div>
        </div>

        <!-- Clinical Milestones Table -->
        <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin-bottom: 8px;"><i class="fas fa-timeline" style="color: #db2777;"></i> Key Clinical Prenatal Milestones:</div>
        <div class="pregTableWrap">
            <table class="pregTable">
                <thead>
                    <tr>
                        <th>Milestone / Clinical Event</th>
                        <th>Gestational Week</th>
                        <th>Estimated Date</th>
                        <th>Significance &amp; Purpose</th>
                    </tr>
                </thead>
                <tbody id="pregMilestoneBody">
                    <!-- Populated dynamically -->
                </tbody>
            </table>
        </div>

        <!-- Guide Box -->
        <div class="pregGuideBox">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #0f172a;"><i class="fas fa-circle-check" style="color: #db2777;"></i> How Due Dates are Calculated</h4>
            <ul class="pregGuideList">
                <li><strong>Naegele's Rule:</strong> Standard clinical obstetric calculation based on a 28-day cycle: $\text{Due Date} = \text{LMP} + 280\text{ days (40 weeks)}$. Cycle length adjustments add or subtract the difference $(\text{Cycle Length} - 28\text{ days})$.</li>
                <li><strong>Full Term Definition:</strong> While 40 weeks is the statistical median, full-term pregnancy is medically defined as any delivery between 37 weeks 0 days and 41 weeks 6 days.</li>
            </ul>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabModeLmp = document.getElementById('tabModeLmp');
    const tabModeConception = document.getElementById('tabModeConception');
    const tabModeIvf = document.getElementById('tabModeIvf');
    const tabModeUltrasound = document.getElementById('tabModeUltrasound');

    const boxLmpDate = document.getElementById('boxLmpDate');
    const boxLmpCycle = document.getElementById('boxLmpCycle');
    const boxConceptionDate = document.getElementById('boxConceptionDate');
    const boxIvfDate = document.getElementById('boxIvfDate');
    const boxIvfType = document.getElementById('boxIvfType');
    const boxUsDate = document.getElementById('boxUsDate');
    const boxUsAge = document.getElementById('boxUsAge');

    const pgLmp = document.getElementById('pgLmp');
    const pgCycle = document.getElementById('pgCycle');
    const pgConception = document.getElementById('pgConception');
    const pgIvf = document.getElementById('pgIvf');
    const pgIvfType = document.getElementById('pgIvfType');
    const pgUsDate = document.getElementById('pgUsDate');
    const pgUsWeeks = document.getElementById('pgUsWeeks');
    const pgUsDays = document.getElementById('pgUsDays');

    const resPregBig = document.getElementById('resPregBig');
    const resSummary = document.getElementById('resSummary');
    const pregBar = document.getElementById('pregBar');

    const stTrimester = document.getElementById('stTrimester');
    const stDaysLeft = document.getElementById('stDaysLeft');
    const stConceptionDate = document.getElementById('stConceptionDate');
    const stBabySize = document.getElementById('stBabySize');
    const pregMilestoneBody = document.getElementById('pregMilestoneBody');

    let mode = 'lmp'; // 'lmp', 'conception', 'ivf', 'ultrasound'

    // Set default date to ~8 weeks ago
    const today = new Date();
    const defaultLmp = new Date(today);
    defaultLmp.setDate(today.getDate() - 56);
    pgLmp.value = defaultLmp.toISOString().split('T')[0];

    const defaultConception = new Date(today);
    defaultConception.setDate(today.getDate() - 42);
    pgConception.value = defaultConception.toISOString().split('T')[0];
    pgIvf.value = defaultConception.toISOString().split('T')[0];
    pgUsDate.value = today.toISOString().split('T')[0];

    function hideAllModes() {
        boxLmpDate.style.display = 'none';
        boxLmpCycle.style.display = 'none';
        boxConceptionDate.style.display = 'none';
        boxIvfDate.style.display = 'none';
        boxIvfType.style.display = 'none';
        boxUsDate.style.display = 'none';
        boxUsAge.style.display = 'none';
        tabModeLmp.classList.remove('active');
        tabModeConception.classList.remove('active');
        tabModeIvf.classList.remove('active');
        tabModeUltrasound.classList.remove('active');
    }

    tabModeLmp.onclick = () => {
        mode = 'lmp';
        hideAllModes();
        tabModeLmp.classList.add('active');
        boxLmpDate.style.display = 'flex';
        boxLmpCycle.style.display = 'flex';
        calculate();
    };

    tabModeConception.onclick = () => {
        mode = 'conception';
        hideAllModes();
        tabModeConception.classList.add('active');
        boxConceptionDate.style.display = 'flex';
        calculate();
    };

    tabModeIvf.onclick = () => {
        mode = 'ivf';
        hideAllModes();
        tabModeIvf.classList.add('active');
        boxIvfDate.style.display = 'flex';
        boxIvfType.style.display = 'flex';
        calculate();
    };

    tabModeUltrasound.onclick = () => {
        mode = 'ultrasound';
        hideAllModes();
        tabModeUltrasound.classList.add('active');
        boxUsDate.style.display = 'flex';
        boxUsAge.style.display = 'flex';
        calculate();
    };

    const babySizes = [
        { wk: 4, size: 'Poppy Seed (~1 mm)' },
        { wk: 6, size: 'Sweet Pea (~5 mm)' },
        { wk: 8, size: 'Raspberry (~1.6 cm)' },
        { wk: 10, size: 'Prune (~3.1 cm)' },
        { wk: 12, size: 'Lime (~5.4 cm)' },
        { wk: 14, size: 'Lemon (~8.7 cm)' },
        { wk: 16, size: 'Avocado (~11.6 cm)' },
        { wk: 18, size: 'Bell Pepper (~14.2 cm)' },
        { wk: 20, size: 'Banana (~25.6 cm)' },
        { wk: 22, size: 'Papaya (~27.8 cm)' },
        { wk: 24, size: 'Cantaloupe (~30.0 cm)' },
        { wk: 28, size: 'Eggplant (~37.6 cm)' },
        { wk: 32, size: 'Squash (~42.4 cm)' },
        { wk: 36, size: 'Honeydew (~47.4 cm)' },
        { wk: 40, size: 'Watermelon (~51.2 cm)' }
    ];

    function calculate() {
        let edd = new Date();
        let lmpEquivalent = new Date();

        if (mode === 'lmp') {
            const lmp = new Date(pgLmp.value || today);
            const cycle = parseFloat(pgCycle.value) || 28;
            const cycleAdj = cycle - 28;
            edd = new Date(lmp);
            edd.setDate(lmp.getDate() + 280 + cycleAdj);
            lmpEquivalent = new Date(lmp);
            lmpEquivalent.setDate(lmp.getDate() + cycleAdj);
        } else if (mode === 'conception') {
            const conc = new Date(pgConception.value || today);
            edd = new Date(conc);
            edd.setDate(conc.getDate() + 266);
            lmpEquivalent = new Date(conc);
            lmpEquivalent.setDate(conc.getDate() - 14);
        } else if (mode === 'ivf') {
            const ivfDate = new Date(pgIvf.value || today);
            const embryoDays = parseFloat(pgIvfType.value) || 5;
            edd = new Date(ivfDate);
            edd.setDate(ivfDate.getDate() + (266 - embryoDays));
            lmpEquivalent = new Date(ivfDate);
            lmpEquivalent.setDate(ivfDate.getDate() - (14 + embryoDays));
        } else if (mode === 'ultrasound') {
            const usD = new Date(pgUsDate.value || today);
            const usW = parseFloat(pgUsWeeks.value) || 8;
            const usDays = parseFloat(pgUsDays.value) || 0;
            const totalUsDays = (usW * 7) + usDays;
            edd = new Date(usD);
            edd.setDate(usD.getDate() + (280 - totalUsDays));
            lmpEquivalent = new Date(usD);
            lmpEquivalent.setDate(usD.getDate() - totalUsDays);
        }

        const now = new Date();
        const diffMs = now - lmpEquivalent;
        const totalDaysPregnant = Math.max(0, Math.floor(diffMs / (1000 * 60 * 60 * 24)));
        const gestWeeks = Math.floor(totalDaysPregnant / 7);
        const gestDays = totalDaysPregnant % 7;

        const msLeft = edd - now;
        const daysRemaining = Math.max(0, Math.ceil(msLeft / (1000 * 60 * 60 * 24)));

        let trimester = '1st Trimester';
        if (gestWeeks >= 28) trimester = '3rd Trimester';
        else if (gestWeeks >= 13) trimester = '2nd Trimester';

        const concDateEst = new Date(lmpEquivalent);
        concDateEst.setDate(lmpEquivalent.getDate() + 14);

        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        const eddStr = edd.toLocaleDateString('en-US', options);
        const concStr = concDateEst.toLocaleDateString('en-US', options);

        let sizeFound = 'Poppy Seed';
        for (let i = 0; i < babySizes.length; i++) {
            if (gestWeeks >= babySizes[i].wk) sizeFound = babySizes[i].size;
        }

        const progressPct = Math.min(100, Math.max(0, (totalDaysPregnant / 280) * 100));

        resPregBig.textContent = eddStr;
        resSummary.textContent = `Gestational Age: ${gestWeeks} Weeks ${gestDays} Days \u2022 ${trimester} (${totalDaysPregnant} Days Pregnant)`;
        pregBar.style.width = `${progressPct}%`;

        stTrimester.textContent = trimester;
        stDaysLeft.textContent = `${daysRemaining} Days Left`;
        stConceptionDate.textContent = concStr;
        stBabySize.textContent = sizeFound;

        // Milestones
        const milestones = [
            { name: 'First Heartbeat Audible on Ultrasound', days: 42, wk: 'Week 6', desc: 'Cardiac tissue begins rhythmic contractions' },
            { name: 'Nuchal Translucency / First Trimester Screen', days: 84, wk: 'Week 12', desc: 'Chromosomal & genetic risk assessment' },
            { name: 'Start of 2nd Trimester', days: 91, wk: 'Week 13', desc: 'Energy levels often return; nausea subsides' },
            { name: 'Anatomy Ultrasound Scan (Gender Reveal)', days: 140, wk: 'Week 20', desc: 'Detailed organ & structural anatomy review' },
            { name: 'Fetal Viability Milestone', days: 168, wk: 'Week 24', desc: 'Survival outside the womb possible with NICU care' },
            { name: 'Start of 3rd Trimester', days: 196, wk: 'Week 28', desc: 'Rapid brain and lung maturation phase' },
            { name: 'Full Term Pregnancy Milestone', days: 259, wk: 'Week 37', desc: 'Baby fully developed; safe for spontaneous labor' },
            { name: 'Estimated Delivery Date (EDD)', days: 280, wk: 'Week 40', desc: 'Official projected due date' }
        ];

        pregMilestoneBody.innerHTML = '';
        milestones.forEach(m => {
            const mDate = new Date(lmpEquivalent);
            mDate.setDate(lmpEquivalent.getDate() + m.days);
            const isPast = now >= mDate;

            const tr = document.createElement('tr');
            if (isPast) tr.style.background = '#f8fafc';

            tr.innerHTML = `
                <td><strong>${m.name}</strong></td>
                <td><span style="font-weight: 700; color: #db2777;">${m.wk}</span></td>
                <td><strong style="color: ${isPast ? '#059669' : '#0f172a'};">${mDate.toLocaleDateString('en-US', options)}</strong> ${isPast ? '<i class="fas fa-check-circle" style="color: #059669; font-size: 12px;"></i>' : ''}</td>
                <td><span style="color: #475569; font-size: 12.5px;">${m.desc}</span></td>
            `;
            pregMilestoneBody.appendChild(tr);
        });
    }

    [pgLmp, pgCycle, pgConception, pgIvf, pgIvfType, pgUsDate, pgUsWeeks, pgUsDays].forEach(el => el.addEventListener('input', calculate));

    calculate();

    const btnSubmit = document.getElementById('btnSubmitTool_f4fe2b92');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calculate();
        });
    }
    const btnReset = document.getElementById('btnResetTool_f4fe2b92');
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
