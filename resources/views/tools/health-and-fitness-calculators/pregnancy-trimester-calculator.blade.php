@extends('layouts.app', ['title' => 'Pregnancy Trimester Calculator - Dates, Milestones & Timeline', 'platforms' => $platforms])

@section('content')
<style>
    .pregTriWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pregTriHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pregTriBadge {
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
    .pregTriTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pregTriSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pregTriCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .pregTriTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .pregTriTabBtn {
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
    .pregTriTabBtn.active {
        background: #fce7f3;
        color: #be185d;
    }

    /* Form Grids */
    .pregTriFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .triField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .triField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .triInput, .triSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .triInput:focus, .triSelect:focus {
        outline: none;
        border-color: #ec4899;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Hero Banner */
    .pregTriHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resTriBig {
        font-size: 42px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* 3-Trimester Segment Bar */
    .triSegmentBar {
        display: flex;
        height: 16px;
        border-radius: 99px;
        background: #334155;
        overflow: hidden;
        margin: 20px 0 8px 0;
        gap: 2px;
    }
    .triSegment {
        flex: 1;
        background: #475569;
        position: relative;
        overflow: hidden;
    }
    .triSegment.completed {
        background: #db2777;
    }
    .triSegmentInner {
        height: 100%;
        background: linear-gradient(90deg, #f472b6, #db2777);
        transition: width 0.3s ease;
    }

    /* Trimester Cards Grid */
    .trimesterGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .trimesterCard {
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .trimesterCard.current {
        border: 2px solid #db2777;
        background: #fdf2f8;
        box-shadow: 0 8px 20px rgba(219, 39, 119, 0.08);
    }
    .triBadge {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 6px;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    /* Metrics Grid */
    .pregTriStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .pregTriStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .pregTriStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .pregTriStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Table */
    .pregTriTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .pregTriTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .pregTriTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .pregTriTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .pregTriProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .pregTriProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .pregTriProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .pregTriProse p {
        margin-bottom: 14px;
    }
    .pregTriProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .pregTriProse li {
        margin-bottom: 6px;
    }
</style>

<div class="pregTriWrap">
    <div class="pregTriHeader">
        <div class="pregTriBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            Obstetric Trimester Timeline & Milestones
        </div>
        <h1 class="pregTriTitle">Pregnancy Trimester Calculator</h1>
        <p class="pregTriSub">Calculate exact start and end dates for your 1st, 2nd, and 3rd trimesters, current trimester progress, and upcoming clinical milestones.</p>
    </div>

    <div class="pregTriCard">
        <!-- Mode Tabs -->
        <div class="pregTriTabs">
            <button type="button" class="pregTriTabBtn active" id="tabModeLmp" onclick="setMode('lmp')">By Last Period (LMP)</button>
            <button type="button" class="pregTriTabBtn" id="tabModeEdd" onclick="setMode('edd')">By Due Date (EDD)</button>
            <button type="button" class="pregTriTabBtn" id="tabModeWeeks" onclick="setMode('weeks')">By Current Weeks</button>
        </div>

        <!-- FORM INPUTS -->
        <div class="pregTriFormGrid">
            <div class="triField" id="fieldLmp">
                <label for="inputLmp">First Day of Last Period (LMP)</label>
                <input type="date" id="inputLmp" class="triInput" onchange="calcTrimester()">
            </div>

            <div class="triField" id="fieldEdd" style="display: none;">
                <label for="inputEdd">Estimated Due Date (EDD)</label>
                <input type="date" id="inputEdd" class="triInput" onchange="calcTrimester()">
            </div>

            <div class="triField" id="fieldWeeks" style="display: none;">
                <label for="inputWeeks">Current Weeks Pregnant</label>
                <input type="number" id="inputWeeks" class="triInput" value="18" min="1" max="42" oninput="calcTrimester()">
            </div>

            <div class="triField" id="fieldCycle">
                <label for="cycleLength">Average Cycle Length (Days)</label>
                <select id="cycleLength" class="triSelect" onchange="calcTrimester()">
                    <option value="21">21 Days</option>
                    <option value="24">24 Days</option>
                    <option value="26">26 Days</option>
                    <option value="28" selected>28 Days (Standard)</option>
                    <option value="30">30 Days</option>
                    <option value="32">32 Days</option>
                    <option value="35">35 Days</option>
                </select>
            </div>
        </div>

        <!-- Hero Results Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_41fb2df1" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Pregnancy Trimester
            </button>
            <button type="button" id="btnResetTool_41fb2df1" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="pregTriHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Current Trimester Status</span>
                    <div class="resTriBig" id="resCurrentTrimester">Second Trimester</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resTrimesterWeeks">Week 18, Day 0 &bull; 45% of Pregnancy Completed</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Countdown to Next Trimester</div>
                    <div style="font-size: 26px; font-weight: 800; color: #f472b6;" id="resNextCountdown">68 Days Left</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resNextTriDate">3rd Trimester starts on Nov 24, 2026</div>
                </div>
            </div>

            <!-- Trimester 3-Stage Segment Bar -->
            <div class="triSegmentBar">
                <div class="triSegment completed" id="barTri1">
                    <div class="triSegmentInner" id="fillTri1" style="width: 100%;"></div>
                </div>
                <div class="triSegment" id="barTri2">
                    <div class="triSegmentInner" id="fillTri2" style="width: 35%;"></div>
                </div>
                <div class="triSegment" id="barTri3">
                    <div class="triSegmentInner" id="fillTri3" style="width: 0%;"></div>
                </div>
            </div>
            <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: #94a3b8; margin-top: 4px;">
                <span>1st Trimester (W1-13)</span>
                <span>2nd Trimester (W14-27)</span>
                <span>3rd Trimester (W28-40+)</span>
            </div>
        </div>

        <!-- 3 Trimester Detailed Cards -->
        <div class="trimesterGrid">
            <!-- 1st Trimester Card -->
            <div class="trimesterCard" id="cardTri1">
                <span class="triBadge" style="background: #e0f2fe; color: #0369a1;">1st Trimester</span>
                <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Weeks 1 – 13</h3>
                <div style="font-size: 13px; font-weight: 700; color: #db2777;" id="datesTri1">May 1 – Jul 31, 2026</div>
                <div style="font-size: 12.5px; color: #64748b; margin-top: 8px; line-height: 1.5;">
                    Fertilization, heartbeat detection, organ development. NIPT & NT genetic screening window.
                </div>
            </div>

            <!-- 2nd Trimester Card -->
            <div class="trimesterCard current" id="cardTri2">
                <span class="triBadge" style="background: #fce7f3; color: #be185d;">2nd Trimester (Current)</span>
                <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Weeks 14 – 27</h3>
                <div style="font-size: 13px; font-weight: 700; color: #db2777;" id="datesTri2">Aug 1 – Nov 6, 2026</div>
                <div style="font-size: 12.5px; color: #64748b; margin-top: 8px; line-height: 1.5;">
                    The "Golden Trimester". Quickening kicks, 20-week Anatomy Ultrasound scan, glucose screening.
                </div>
            </div>

            <!-- 3rd Trimester Card -->
            <div class="trimesterCard" id="cardTri3">
                <span class="triBadge" style="background: #fef3c7; color: #b45309;">3rd Trimester</span>
                <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 6px 0;">Weeks 28 – 40+</h3>
                <div style="font-size: 13px; font-weight: 700; color: #db2777;" id="datesTri3">Nov 7, 2026 – Feb 5, 2027</div>
                <div style="font-size: 12.5px; color: #64748b; margin-top: 8px; line-height: 1.5;">
                    Rapid fetal fat growth, lung maturation, Tdap vaccine, GBS test, labor & birth preparation.
                </div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="pregTriStatsGrid">
            <div class="pregTriStatBox">
                <div class="pregTriStatLbl">Gestational Weeks</div>
                <div class="pregTriStatVal" style="color: #db2777;" id="resWeeksVal">18w 0d</div>
                <div style="font-size: 11.5px; color: #64748b;">Current clinical age</div>
            </div>
            <div class="pregTriStatBox">
                <div class="pregTriStatLbl">Estimated Due Date</div>
                <div class="pregTriStatVal" style="color: #0284c7;" id="resDueDateVal">Feb 5, 2027</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resDaysToDelivery">154 days left</div>
            </div>
            <div class="pregTriStatBox">
                <div class="pregTriStatLbl">Trimester Progress</div>
                <div class="pregTriStatVal" style="color: #10b981;" id="resTriPctVal">35%</div>
                <div style="font-size: 11.5px; color: #64748b;">Through 2nd Trimester</div>
            </div>
            <div class="pregTriStatBox">
                <div class="pregTriStatLbl">Caloric Target Adjustment</div>
                <div class="pregTriStatVal" style="color: #8b5cf6;" id="resCalorieSurplus">+340 kcal</div>
                <div style="font-size: 11.5px; color: #64748b;">Recommended daily surplus</div>
            </div>
        </div>

        <!-- Comprehensive Trimester Clinical Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Trimester Overview & Clinical Milestone Guide</h3>
        <div style="overflow-x: auto;">
            <table class="pregTriTable">
                <thead>
                    <tr>
                        <th>Trimester</th>
                        <th>Week Span</th>
                        <th>Maternal Physiological Changes</th>
                        <th>Recommended Screenings & Nutrition</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>First Trimester</strong></td>
                        <td>Weeks 1 to 13 (Days 1–91)</td>
                        <td>hCG surge, morning sickness, fatigue, breast enlargement</td>
                        <td>Folic acid (400–800 mcg), First prenatal visit, NIPT / NT scan (+0 kcal/day)</td>
                    </tr>
                    <tr style="background: #fdf2f8;">
                        <td><strong>Second Trimester</strong></td>
                        <td>Weeks 14 to 27 (Days 92–189)</td>
                        <td>Energy returns, baby kicks (quickening), belly expansion</td>
                        <td><strong>Level II Anatomy Ultrasound (18-22w)</strong>, Glucose Tolerance Test (+340 kcal/day)</td>
                    </tr>
                    <tr>
                        <td><strong>Third Trimester</strong></td>
                        <td>Weeks 28 to 40+ (Days 190–280)</td>
                        <td>Shortness of breath, Braxton Hicks, frequent urination, pelvic drop</td>
                        <td>Tdap vaccine (27-36w), Group B Strep culture (36w), Hospital prep (+450 kcal/day)</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="pregTriCard pregTriProse">
        <h2>Understanding Pregnancy Trimesters and Gestational Divisions</h2>
        <p>In obstetric medicine, a standard pregnancy is divided into <strong>three equal trimesters</strong>, each lasting approximately 13 to 14 weeks. Understanding your exact trimester dates allows you to anticipate maternal bodily changes, track developmental milestones, and schedule critical diagnostic ultrasounds.</p>

        <h3>1. The Three Trimesters Defined</h3>
        <ul>
            <li><strong>First Trimester (Weeks 1 through 13):</strong> Covers embryonic formation, organ development, and the critical first 90 days. Miscarriage risk drops dramatically after week 12.</li>
            <li><strong>Second Trimester (Weeks 14 through 27):</strong> Often called the "honeymoon phase" of pregnancy. Fetal movement becomes palpable, and key diagnostic screenings (anatomy scan and gestational diabetes check) occur.</li>
            <li><strong>Third Trimester (Weeks 28 through 40+):</strong> Focuses on fetal weight accumulation, lung maturation, and preparing for labor. A baby born at 37+ weeks is considered early/full term.</li>
        </ul>

        <h3>2. Nutritional Requirements by Trimester</h3>
        <p>Contrary to the myth of "eating for two" from day one, metabolic energy demands increase progressively across trimesters:</p>
        <ul>
            <li><strong>1st Trimester:</strong> No additional calories required; prioritize folate/folic acid, iron, and hydration.</li>
            <li><strong>2nd Trimester:</strong> Approximately <strong>+340 extra kcal/day</strong> (e.g., a bowl of oatmeal with nuts and berries).</li>
            <li><strong>3rd Trimester:</strong> Approximately <strong>+450 extra kcal/day</strong> to support rapid fetal weight gain and maternal placental tissue.</li>
        </ul>
    </div>
</div>

<script>
    let currentMode = 'lmp'; // 'lmp', 'edd', 'weeks'

    function setMode(mode) {
        currentMode = mode;
        document.getElementById('tabModeLmp').classList.toggle('active', mode === 'lmp');
        document.getElementById('tabModeEdd').classList.toggle('active', mode === 'edd');
        document.getElementById('tabModeWeeks').classList.toggle('active', mode === 'weeks');

        document.getElementById('fieldLmp').style.display = mode === 'lmp' ? 'flex' : 'none';
        document.getElementById('fieldEdd').style.display = mode === 'edd' ? 'flex' : 'none';
        document.getElementById('fieldWeeks').style.display = mode === 'weeks' ? 'flex' : 'none';
        document.getElementById('fieldCycle').style.display = mode === 'lmp' ? 'flex' : 'none';

        calcTrimester();
    }

    function initDates() {
        const today = new Date();
        const defaultLmp = new Date(today);
        defaultLmp.setDate(today.getDate() - 126); // 18 weeks
        document.getElementById('inputLmp').value = defaultLmp.toISOString().split('T')[0];

        const defaultEdd = new Date(today);
        defaultEdd.setDate(today.getDate() + 154);
        document.getElementById('inputEdd').value = defaultEdd.toISOString().split('T')[0];
    }

    function formatDate(d) {
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function calcTrimester() {
        const today = new Date(); today.setHours(0,0,0,0);
        let lmpDate = new Date();
        const cycleDays = parseInt(document.getElementById('cycleLength').value) || 28;
        const cycleAdjustment = cycleDays - 28;

        if (currentMode === 'lmp') {
            const rawLmp = document.getElementById('inputLmp').value;
            if (!rawLmp) return;
            lmpDate = new Date(rawLmp + 'T00:00:00');
            lmpDate.setDate(lmpDate.getDate() - cycleAdjustment);
        } else if (currentMode === 'edd') {
            const rawEdd = document.getElementById('inputEdd').value;
            if (!rawEdd) return;
            const eddDate = new Date(rawEdd + 'T00:00:00');
            lmpDate = new Date(eddDate);
            lmpDate.setDate(eddDate.getDate() - 280);
        } else if (currentMode === 'weeks') {
            const w = parseInt(document.getElementById('inputWeeks').value) || 18;
            lmpDate = new Date(today);
            lmpDate.setDate(today.getDate() - (w * 7));
        }

        const totalDays = Math.floor((today.getTime() - lmpDate.getTime()) / (1000 * 60 * 60 * 24));
        const weeks = Math.floor(totalDays / 7);
        const days = totalDays % 7;

        // Trimester Dates
        const t1Start = new Date(lmpDate);
        const t1End = new Date(lmpDate); t1End.setDate(t1End.getDate() + 90); // end of week 13

        const t2Start = new Date(lmpDate); t2Start.setDate(t2Start.getDate() + 91); // week 14
        const t2End = new Date(lmpDate); t2End.setDate(t2End.getDate() + 188); // end of week 27

        const t3Start = new Date(lmpDate); t3Start.setDate(t3Start.getDate() + 189); // week 28
        const eddDate = new Date(lmpDate); eddDate.setDate(eddDate.getDate() + 280); // week 40

        // Determine current trimester
        let currentTri = 1;
        let triName = 'First Trimester';
        let triSub = 'Weeks 1 through 13';
        let countdownText = '';
        let nextTriLabel = '';
        let surplus = '+0 kcal';
        let triProgressPct = 0;

        if (weeks < 14) {
            currentTri = 1;
            triName = 'First Trimester';
            triSub = 'Weeks 1 through 13';
            const daysToT2 = Math.max(0, Math.floor((t2Start.getTime() - today.getTime()) / (1000 * 60 * 60 * 24)));
            countdownText = `${daysToT2} Days Left`;
            nextTriLabel = `2nd Trimester starts on ${formatDate(t2Start)}`;
            surplus = '+0 kcal (Focus on micronutrients)';
            triProgressPct = Math.min(100, Math.round((totalDays / 91) * 100));
        } else if (weeks >= 14 && weeks < 28) {
            currentTri = 2;
            triName = 'Second Trimester';
            triSub = 'Weeks 14 through 27';
            const daysToT3 = Math.max(0, Math.floor((t3Start.getTime() - today.getTime()) / (1000 * 60 * 60 * 24)));
            countdownText = `${daysToT3} Days Left`;
            nextTriLabel = `3rd Trimester starts on ${formatDate(t3Start)}`;
            surplus = '+340 kcal/day';
            triProgressPct = Math.min(100, Math.round(((totalDays - 91) / 98) * 100));
        } else {
            currentTri = 3;
            triName = 'Third Trimester';
            triSub = 'Weeks 28 through 40+';
            const daysToEdd = Math.max(0, Math.floor((eddDate.getTime() - today.getTime()) / (1000 * 60 * 60 * 24)));
            countdownText = `${daysToEdd} Days Left`;
            nextTriLabel = `Estimated Due Date is ${formatDate(eddDate)}`;
            surplus = '+450 kcal/day';
            triProgressPct = Math.min(100, Math.round(((totalDays - 189) / 91) * 100));
        }

        const totalPct = Math.min(100, Math.max(0, Math.round((totalDays / 280) * 100)));
        const daysLeftDelivery = Math.max(0, 280 - totalDays);

        // Update Hero UI
        document.getElementById('resCurrentTrimester').textContent = triName;
        document.getElementById('resTrimesterWeeks').textContent = `Week ${weeks}, Day ${days} • ${totalPct}% of Pregnancy Completed`;
        document.getElementById('resNextCountdown').textContent = countdownText;
        document.getElementById('resNextTriDate').textContent = nextTriLabel;

        // Update Progress Bar
        const f1 = document.getElementById('fillTri1');
        const f2 = document.getElementById('fillTri2');
        const f3 = document.getElementById('fillTri3');

        if (currentTri === 1) {
            f1.style.width = `${triProgressPct}%`;
            f2.style.width = '0%';
            f3.style.width = '0%';
        } else if (currentTri === 2) {
            f1.style.width = '100%';
            f2.style.width = `${triProgressPct}%`;
            f3.style.width = '0%';
        } else {
            f1.style.width = '100%';
            f2.style.width = '100%';
            f3.style.width = `${triProgressPct}%`;
        }

        // Highlight Active Trimester Card
        document.getElementById('cardTri1').className = `trimesterCard ${currentTri === 1 ? 'current' : ''}`;
        document.getElementById('cardTri2').className = `trimesterCard ${currentTri === 2 ? 'current' : ''}`;
        document.getElementById('cardTri3').className = `trimesterCard ${currentTri === 3 ? 'current' : ''}`;

        document.getElementById('datesTri1').textContent = `${formatDate(t1Start)} – ${formatDate(t1End)}`;
        document.getElementById('datesTri2').textContent = `${formatDate(t2Start)} – ${formatDate(t2End)}`;
        document.getElementById('datesTri3').textContent = `${formatDate(t3Start)} – ${formatDate(eddDate)}`;

        // Stats
        document.getElementById('resWeeksVal').textContent = `${weeks}w ${days}d`;
        document.getElementById('resDueDateVal').textContent = formatDate(eddDate);
        document.getElementById('resDaysToDelivery').textContent = `${daysLeftDelivery} days left`;
        document.getElementById('resTriPctVal').textContent = `${triProgressPct}%`;
        document.getElementById('resCalorieSurplus').textContent = surplus;
    }

    document.addEventListener('DOMContentLoaded', () => {
        initDates();
        calcTrimester();
    
    const btnSubmit = document.getElementById('btnSubmitTool_41fb2df1');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcTrimester();
        });
    }
    const btnReset = document.getElementById('btnResetTool_41fb2df1');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcTrimester();
        });
    }
});
</script>
@endsection