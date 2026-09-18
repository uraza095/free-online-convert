@extends('layouts.app', ['title' => 'Pregnancy Month Calculator - Convert Weeks to Months & Monthly Guide', 'platforms' => $platforms])

@section('content')
<style>
    .pregMonthWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pregMonthHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pregMonthBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(244, 114, 182, 0.15) 0%, rgba(219, 39, 119, 0.15) 100%);
        color: #db2777;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .pregMonthTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pregMonthSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pregMonthCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .pregMonthTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .pregMonthTabBtn {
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
    .pregMonthTabBtn.active {
        background: #fce7f3;
        color: #be185d;
    }

    /* Form Grids */
    .pregMonthFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .monthField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .monthField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .monthInput, .monthSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .monthInput:focus, .monthSelect:focus {
        outline: none;
        border-color: #ec4899;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Hero Banner */
    .pregMonthHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resMonthBig {
        font-size: 42px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* 9-Month Visual Stepper Bar */
    .monthStepper {
        display: flex;
        gap: 6px;
        margin: 20px 0 8px 0;
    }
    .stepBlock {
        flex: 1;
        height: 14px;
        border-radius: 4px;
        background: #334155;
        transition: background 0.3s;
    }
    .stepBlock.active {
        background: #db2777;
    }
    .stepBlock.current {
        background: #f472b6;
        box-shadow: 0 0 8px #f472b6;
    }

    /* Metrics Grid */
    .pregMonthStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .pregMonthStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .pregMonthStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .pregMonthStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Monthly Highlight Card */
    .monthlyGuideCard {
        background: #fdf2f8;
        border: 1px solid #fbcfe8;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }

    /* Table */
    .pregMonthTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .pregMonthTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .pregMonthTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .pregMonthTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .pregMonthProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .pregMonthProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .pregMonthProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .pregMonthProse p {
        margin-bottom: 14px;
    }
    .pregMonthProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .pregMonthProse li {
        margin-bottom: 6px;
    }
</style>

<div class="pregMonthWrap">
    <div class="pregMonthHeader">
        <div class="pregMonthBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Pregnancy Calendar & Monthly Milestones
        </div>
        <h1 class="pregMonthTitle">Pregnancy Month Calculator</h1>
        <p class="pregMonthSub">Find out exactly what month of pregnancy you are in, convert pregnancy weeks to months, and understand month-by-month maternal changes.</p>
    </div>

    <div class="pregMonthCard">
        <!-- Input Tabs -->
        <div class="pregMonthTabs">
            <button type="button" class="pregMonthTabBtn active" id="tabModeWeeks" onclick="setMode('weeks')">By Weeks Pregnant</button>
            <button type="button" class="pregMonthTabBtn" id="tabModeLmp" onclick="setMode('lmp')">By Last Period (LMP)</button>
            <button type="button" class="pregMonthTabBtn" id="tabModeEdd" onclick="setMode('edd')">By Due Date (EDD)</button>
        </div>

        <!-- INPUT FIELDS -->
        <div class="pregMonthFormGrid">
            <!-- Mode A: Weeks -->
            <div class="monthField" id="fieldWeeks">
                <label for="inputWeeks">Current Weeks Pregnant</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="inputWeeks" class="monthInput" value="23" min="1" max="42" style="width: 60%;" oninput="calcMonth()">
                    <select id="inputDays" class="monthSelect" style="width: 40%;" onchange="calcMonth()">
                        <option value="0">0 Days</option>
                        <option value="1">1 Day</option>
                        <option value="2">2 Days</option>
                        <option value="3" selected>3 Days</option>
                        <option value="4">4 Days</option>
                        <option value="5">5 Days</option>
                        <option value="6">6 Days</option>
                    </select>
                </div>
            </div>

            <!-- Mode B: LMP (Hidden) -->
            <div class="monthField" id="fieldLmp" style="display: none;">
                <label for="inputLmp">First Day of Last Period (LMP)</label>
                <input type="date" id="inputLmp" class="monthInput" onchange="calcMonth()">
            </div>

            <!-- Mode C: Due Date (Hidden) -->
            <div class="monthField" id="fieldEdd" style="display: none;">
                <label for="inputEdd">Estimated Due Date (EDD)</label>
                <input type="date" id="inputEdd" class="monthInput" onchange="calcMonth()">
            </div>
        </div>

        <!-- Result Overview Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_d4eb40a8" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Pregnancy Month
            </button>
            <button type="button" id="btnResetTool_d4eb40a8" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="pregMonthHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Current Month of Pregnancy</span>
                    <div class="resMonthBig" id="resMonthName">Month 6</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resMonthSub">Weeks 23 through 27 &bull; 2nd Trimester</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Progress Completed</div>
                    <div style="font-size: 26px; font-weight: 800; color: #f472b6;" id="resProgressPct">58% Complete</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resMonthsCompleted">5 Months & 2 Weeks Finished</div>
                </div>
            </div>

            <!-- 9-Month Visual Stepper Bar -->
            <div class="monthStepper" id="monthStepper">
                <div class="stepBlock active" title="Month 1"></div>
                <div class="stepBlock active" title="Month 2"></div>
                <div class="stepBlock active" title="Month 3"></div>
                <div class="stepBlock active" title="Month 4"></div>
                <div class="stepBlock active" title="Month 5"></div>
                <div class="stepBlock current" title="Month 6 (Current)"></div>
                <div class="stepBlock" title="Month 7"></div>
                <div class="stepBlock" title="Month 8"></div>
                <div class="stepBlock" title="Month 9"></div>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: #94a3b8; margin-top: 4px;">
                <span>Month 1 (1st Tri)</span>
                <span>Month 4 (2nd Tri)</span>
                <span>Month 7 (3rd Tri)</span>
                <span>Month 9 (Full Term)</span>
            </div>
        </div>

        <!-- Monthly Guide Card -->
        <div class="monthlyGuideCard">
            <div style="font-size: 12px; font-weight: 800; color: #db2777; text-transform: uppercase; letter-spacing: 0.05em;" id="guideBadge">Month 6 Highlights (Weeks 23 to 27)</div>
            <h3 style="font-size: 19px; font-weight: 800; color: #0f172a; margin: 4px 0 8px 0;" id="guideTitle">What Happens in Month 6</h3>
            <div style="font-size: 14px; color: #334155; line-height: 1.6;" id="guideBody">
                Baby's rapid growth makes your bump prominent. Brain wave patterns show REM sleep, and baby responds clearly to sounds and touch. For mom, this is the end of the second trimester—expect increased appetite, mild swelling, and the standard glucose screening test for gestational diabetes.
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="pregMonthStatsGrid">
            <div class="pregMonthStatBox">
                <div class="pregMonthStatLbl">Gestational Weeks</div>
                <div class="pregMonthStatVal" style="color: #db2777;" id="resWeeksVal">23w 3d</div>
                <div style="font-size: 11.5px; color: #64748b;">Current clinical age</div>
            </div>
            <div class="pregMonthStatBox">
                <div class="pregMonthStatLbl">Current Trimester</div>
                <div class="pregMonthStatVal" style="color: #10b981;" id="resTrimesterVal">2nd Trimester</div>
                <div style="font-size: 11.5px; color: #64748b;">Middle stage of pregnancy</div>
            </div>
            <div class="pregMonthStatBox">
                <div class="pregMonthStatLbl">Months Remaining</div>
                <div class="pregMonthStatVal" style="color: #0284c7;" id="resMonthsLeft">3.5 Months</div>
                <div style="font-size: 11.5px; color: #64748b;">Until 40-week delivery</div>
            </div>
            <div class="pregMonthStatBox">
                <div class="pregMonthStatLbl">Total Days Elapsed</div>
                <div class="pregMonthStatVal" style="color: #8b5cf6;" id="resDaysVal">164 Days</div>
                <div style="font-size: 11.5px; color: #64748b;">116 days to go</div>
            </div>
        </div>

        <!-- Month to Week Conversion Master Chart -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Official Weeks to Months Conversion Table</h3>
        <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Standard obstetric month-to-week mapping across all three trimesters:</p>
        
        <div style="overflow-x: auto;">
            <table class="pregMonthTable">
                <thead>
                    <tr>
                        <th>Pregnancy Month</th>
                        <th>Weeks Span</th>
                        <th>Trimester</th>
                        <th>Key Milestone</th>
                    </tr>
                </thead>
                <tbody id="monthChartBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="pregMonthCard pregMonthProse">
        <h2>Why Is Pregnancy 40 Weeks If It's 9 Months?</h2>
        <p>One of the most common points of confusion in pregnancy tracking is why doctors count <strong>40 weeks of pregnancy</strong>, even though pregnancy is commonly referred to as lasting <strong>9 months</strong>.</p>

        <h3>1. Calendar Months vs. 4-Week Cycles</h3>
        <p>Except for February, calendar months do not have exactly 4 weeks (28 days); they contain <strong>30 or 31 days (4.33 weeks)</strong>. Therefore, 40 weeks equals:</p>
        <div style="background: #f1f5f9; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 14px; margin-bottom: 16px;">
            40 Weeks = 280 Days = 9 Calendar Months + 1 Week (or 10 Lunar Months of 28 Days)
        </div>

        <h3>2. Month by Month Breakdown Overview</h3>
        <ul>
            <li><strong>First Trimester (Months 1–3):</strong> Organogenesis, heartbeat detection, morning sickness, and NIPT screening.</li>
            <li><strong>Second Trimester (Months 4–6):</strong> The "golden trimester"—energy returns, baby kicks become palpable, 20-week anatomy scan.</li>
            <li><strong>Third Trimester (Months 7–9+):</strong> Rapid fetal weight gain, lung maturation, pelvic nesting, Braxton Hicks contractions, and preparation for labor.</li>
        </ul>
    </div>
</div>

<script>
    let currentMode = 'weeks'; // 'weeks', 'lmp', 'edd'

    const monthDetails = {
        1: { name: 'Month 1', weeks: 'Weeks 1 – 4', tri: '1st Trimester', title: 'Conception & Implantation', desc: 'Fertilization occurs and the fertilized egg implants into the uterine lining. The neural tube, which forms the brain and spinal cord, begins developing.' },
        2: { name: 'Month 2', weeks: 'Weeks 5 – 8', tri: '1st Trimester', title: 'Organogenesis & First Heartbeat', desc: 'Major organs, arms, legs, and facial features begin forming. Morning sickness, breast tenderness, and fatigue are common maternal symptoms.' },
        3: { name: 'Month 3', weeks: 'Weeks 9 – 13', tri: '1st Trimester', title: 'End of 1st Trimester', desc: 'The embryo is now medically classified as a fetus. Fingernails and vocal cords form. The risk of miscarriage drops significantly by the end of this month.' },
        4: { name: 'Month 4', weeks: 'Weeks 14 – 17', tri: '2nd Trimester', title: 'Energy Rebound & Senses', desc: 'Welcome to the 2nd trimester! Morning sickness typically subsides. Baby can now hear external sounds and make facial expressions.' },
        5: { name: 'Month 5', weeks: 'Weeks 18 – 22', tri: '2nd Trimester', title: 'Halfway Mark & Quickening', desc: 'You begin feeling the first fluttery kicks (quickening). The comprehensive 20-week Level II Anatomy Ultrasound scan occurs this month.' },
        6: { name: 'Month 6', weeks: 'Weeks 23 – 27', tri: '2nd Trimester', title: 'Rapid Growth & Viability', desc: 'Baby practices breathing amniotic fluid and brain waves show REM sleep cycles. Glucose screening for gestational diabetes takes place.' },
        7: { name: 'Month 7', weeks: 'Weeks 28 – 31', tri: '3rd Trimester', title: 'Start of 3rd Trimester', desc: 'Baby opens their eyes, turns toward light, and gains fat rapidly. Mom may experience backaches, mild heartburn, and Braxton Hicks practice contractions.' },
        8: { name: 'Month 8', weeks: 'Weeks 32 – 35', tri: '3rd Trimester', title: 'Maturing Lungs & Pelvic Drop', desc: 'Most internal organs and nervous systems are fully developed. Baby begins settling head-down in preparation for birth.' },
        9: { name: 'Month 9', weeks: 'Weeks 36 – 40+', tri: '3rd Trimester', title: 'Full Term & Delivery', desc: 'At 37+ weeks, baby is considered early/full term. Lungs and reflexes are ready for life outside the womb. Birth can happen any day!' }
    };

    function setMode(mode) {
        currentMode = mode;
        document.getElementById('tabModeWeeks').classList.toggle('active', mode === 'weeks');
        document.getElementById('tabModeLmp').classList.toggle('active', mode === 'lmp');
        document.getElementById('tabModeEdd').classList.toggle('active', mode === 'edd');

        document.getElementById('fieldWeeks').style.display = mode === 'weeks' ? 'flex' : 'none';
        document.getElementById('fieldLmp').style.display = mode === 'lmp' ? 'flex' : 'none';
        document.getElementById('fieldEdd').style.display = mode === 'edd' ? 'flex' : 'none';

        calcMonth();
    }

    function initDates() {
        const today = new Date();
        const defaultLmp = new Date(today);
        defaultLmp.setDate(today.getDate() - 164);
        document.getElementById('inputLmp').value = defaultLmp.toISOString().split('T')[0];

        const defaultEdd = new Date(today);
        defaultEdd.setDate(today.getDate() + 116);
        document.getElementById('inputEdd').value = defaultEdd.toISOString().split('T')[0];
    }

    function calcMonth() {
        let totalDays = 164;

        if (currentMode === 'weeks') {
            const w = parseInt(document.getElementById('inputWeeks').value) || 23;
            const d = parseInt(document.getElementById('inputDays').value) || 3;
            totalDays = (w * 7) + d;
        } else if (currentMode === 'lmp') {
            const rawLmp = document.getElementById('inputLmp').value;
            if (!rawLmp) return;
            const lmpDate = new Date(rawLmp + 'T00:00:00');
            const today = new Date(); today.setHours(0,0,0,0);
            totalDays = Math.floor((today.getTime() - lmpDate.getTime()) / (1000 * 60 * 60 * 24));
        } else if (currentMode === 'edd') {
            const rawEdd = document.getElementById('inputEdd').value;
            if (!rawEdd) return;
            const eddDate = new Date(rawEdd + 'T00:00:00');
            const today = new Date(); today.setHours(0,0,0,0);
            const daysRemaining = Math.floor((eddDate.getTime() - today.getTime()) / (1000 * 60 * 60 * 24));
            totalDays = 280 - daysRemaining;
        }

        totalDays = Math.max(1, Math.min(294, totalDays));
        const weeks = Math.floor(totalDays / 7);
        const days = totalDays % 7;

        // Month Mapping
        let monthNum = 1;
        if (weeks <= 4) monthNum = 1;
        else if (weeks <= 8) monthNum = 2;
        else if (weeks <= 13) monthNum = 3;
        else if (weeks <= 17) monthNum = 4;
        else if (weeks <= 22) monthNum = 5;
        else if (weeks <= 27) monthNum = 6;
        else if (weeks <= 31) monthNum = 7;
        else if (weeks <= 35) monthNum = 8;
        else monthNum = 9;

        const info = monthDetails[monthNum];

        // Calculations
        const pct = Math.min(100, Math.round((totalDays / 280) * 100));
        const monthsCompleted = (totalDays / 30.417).toFixed(1);
        const monthsRemaining = Math.max(0, (9.2 - parseFloat(monthsCompleted))).toFixed(1);

        // Update UI
        document.getElementById('resMonthName').textContent = `Month ${monthNum}`;
        document.getElementById('resMonthSub').textContent = `${info.weeks} • ${info.tri}`;
        document.getElementById('resProgressPct').textContent = `${pct}% Complete`;
        document.getElementById('resMonthsCompleted').textContent = `${Math.floor(weeks/4.33)} Months & ${weeks % 4} Weeks Finished`;

        // Update Stepper
        const stepBlocks = document.querySelectorAll('.monthStepper .stepBlock');
        stepBlocks.forEach((block, idx) => {
            const stepM = idx + 1;
            block.className = 'stepBlock';
            if (stepM < monthNum) {
                block.classList.add('active');
            } else if (stepM === monthNum) {
                block.classList.add('current');
            }
        });

        // Update Guide Box
        document.getElementById('guideBadge').textContent = `Month ${monthNum} Highlights (${info.weeks})`;
        document.getElementById('guideTitle').textContent = `What Happens in Month ${monthNum}: ${info.title}`;
        document.getElementById('guideBody').textContent = info.desc;

        // Stats
        document.getElementById('resWeeksVal').textContent = `${weeks}w ${days}d`;
        document.getElementById('resTrimesterVal').textContent = info.tri;
        document.getElementById('resMonthsLeft').textContent = `${monthsRemaining} Months`;
        document.getElementById('resDaysVal').textContent = `${totalDays} Days`;

        // Populate Table with highlighted current month
        let tableHtml = '';
        for (let m = 1; m <= 9; m++) {
            const row = monthDetails[m];
            const isCurrent = m === monthNum;
            tableHtml += `
                <tr style="${isCurrent ? 'background: #fdf2f8; font-weight: 700;' : ''}">
                    <td><strong>${row.name}</strong> ${isCurrent ? '<span style="background: #db2777; color: #fff; padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-left: 6px;">YOU ARE HERE</span>' : ''}</td>
                    <td>${row.weeks}</td>
                    <td><span style="background: #f1f5f9; padding: 3px 8px; border-radius: 6px; font-size: 11.5px; color: #475569;">${row.tri}</span></td>
                    <td>${row.title}</td>
                </tr>
            `;
        }
        document.getElementById('monthChartBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        initDates();
        calcMonth();
    
    const btnSubmit = document.getElementById('btnSubmitTool_d4eb40a8');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcMonth();
        });
    }
    const btnReset = document.getElementById('btnResetTool_d4eb40a8');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcMonth();
        });
    }
});
</script>
@endsection