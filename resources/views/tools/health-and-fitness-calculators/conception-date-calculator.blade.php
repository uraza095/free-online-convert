@extends('layouts.app', ['title' => 'Conception Date Calculator - When Did I Conceive? Intercourse Window', 'platforms' => $platforms])

@section('content')
<style>
    .conceptCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .conceptCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .conceptCalcBadge {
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
    .conceptCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .conceptCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .conceptCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .conceptTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .conceptTabBtn {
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
    .conceptTabBtn.active {
        background: #fce7f3;
        color: #be185d;
    }

    /* Form Grids */
    .conceptFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .conceptField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .conceptField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .conceptInput, .conceptSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .conceptInput:focus, .conceptSelect:focus {
        outline: none;
        border-color: #ec4899;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Hero Banner */
    .conceptHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resConceptBig {
        font-size: 42px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Intercourse Window Callout */
    .windowBox {
        background: #fdf2f8;
        border: 1px solid #fbcfe8;
        border-radius: 14px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 16px;
    }
    .windowIcon {
        font-size: 32px;
        background: #ffffff;
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(219, 39, 119, 0.15);
    }

    /* Metrics Grid */
    .conceptStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .conceptStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .conceptStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .conceptStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Table */
    .conceptTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .conceptTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .conceptTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .conceptTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .conceptProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .conceptProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .conceptProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .conceptProse p {
        margin-bottom: 14px;
    }
    .conceptProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .conceptProse li {
        margin-bottom: 6px;
    }
</style>

<div class="conceptCalcWrap">
    <div class="conceptCalcHeader">
        <div class="conceptCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            Ovulation & Embryonic Conception Science
        </div>
        <h1 class="conceptCalcTitle">Conception Date Calculator</h1>
        <p class="conceptCalcSub">Calculate the exact date you most likely conceived, your probable sexual intercourse window, implantation timeline, and early pregnancy milestones.</p>
    </div>

    <div class="conceptCalcCard">
        <!-- Input Tabs -->
        <div class="conceptTabs">
            <button type="button" class="conceptTabBtn active" id="tabModeEdd" onclick="setMode('edd')">By Due Date (EDD)</button>
            <button type="button" class="conceptTabBtn" id="tabModeLmp" onclick="setMode('lmp')">By Last Period (LMP)</button>
            <button type="button" class="conceptTabBtn" id="tabModeUltrasound" onclick="setMode('ultrasound')">By Ultrasound Date</button>
        </div>

        <!-- FORM INPUTS -->
        <div class="conceptFormGrid">
            <!-- Mode A: By Due Date -->
            <div class="conceptField" id="fieldEdd">
                <label for="inputEdd">Your Estimated Due Date (EDD)</label>
                <input type="date" id="inputEdd" class="conceptInput" onchange="calcConception()">
            </div>

            <!-- Mode B: By LMP -->
            <div class="conceptField" id="fieldLmp" style="display: none;">
                <label for="inputLmp">First Day of Last Menstrual Period</label>
                <input type="date" id="inputLmp" class="conceptInput" onchange="calcConception()">
            </div>

            <!-- Mode C: By Ultrasound -->
            <div class="conceptField" id="fieldUltrasoundDate" style="display: none;">
                <label for="inputUsDate">Ultrasound Scan Date</label>
                <input type="date" id="inputUsDate" class="conceptInput" onchange="calcConception()">
            </div>

            <div class="conceptField" id="fieldUltrasoundAge" style="display: none;">
                <label for="inputUsWeeks">Gestational Age at Scan</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="inputUsWeeks" class="conceptInput" value="8" min="4" max="30" style="width: 50%;" placeholder="Weeks" oninput="calcConception()">
                    <input type="number" id="inputUsDays" class="conceptInput" value="3" min="0" max="6" style="width: 50%;" placeholder="Days" oninput="calcConception()">
                </div>
            </div>

            <!-- Cycle Length (for LMP mode) -->
            <div class="conceptField" id="fieldCycle">
                <label for="cycleLength">Average Menstrual Cycle Length</label>
                <select id="cycleLength" class="conceptSelect" onchange="calcConception()">
                    <option value="21">21 Days (Ovulation ~Day 7)</option>
                    <option value="24">24 Days (Ovulation ~Day 10)</option>
                    <option value="26">26 Days (Ovulation ~Day 12)</option>
                    <option value="28" selected>28 Days (Ovulation ~Day 14 - Standard)</option>
                    <option value="30">30 Days (Ovulation ~Day 16)</option>
                    <option value="32">32 Days (Ovulation ~Day 18)</option>
                    <option value="35">35 Days (Ovulation ~Day 21)</option>
                </select>
            </div>
        </div>

        <!-- Hero Results Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_b452ce74" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Conception Date
            </button>
            <button type="button" id="btnResetTool_b452ce74" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="conceptHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Most Likely Conception Date (Ovulation)</span>
                    <div class="resConceptBig" id="resConceptionDate">May 15, 2026</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resConceptionSub">Estimated fertilization date based on 38-week fetal gestation</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Embryonic Age</div>
                    <div style="font-size: 26px; font-weight: 800; color: #f472b6;" id="resFetalAge">16 Weeks, 4 Days</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resGestationalAge">Gestational Age: 18w 4d</div>
                </div>
            </div>
        </div>

        <!-- Probable Intercourse Window Callout -->
        <div class="windowBox">
            <div class="windowIcon">💖</div>
            <div>
                <div style="font-size: 12px; font-weight: 800; color: #db2777; text-transform: uppercase; letter-spacing: 0.05em;">Probable Intercourse Window</div>
                <div style="font-size: 19px; font-weight: 800; color: #0f172a; margin: 2px 0 4px 0;" id="resIntercourseWindow">May 10, 2026 – May 16, 2026</div>
                <div style="font-size: 13px; color: #475569; line-height: 1.5;">
                    Sperm can survive in fertile cervical mucus for up to <strong>5 days before ovulation</strong>, while the human egg remains viable for approximately <strong>12 to 24 hours after release</strong>.
                </div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="conceptStatsGrid">
            <div class="conceptStatBox">
                <div class="conceptStatLbl">Blastocyst Implantation</div>
                <div class="conceptStatVal" style="color: #db2777;" id="resImplantation">May 21 – 25, 2026</div>
                <div style="font-size: 11.5px; color: #64748b;">6–10 days post-ovulation</div>
            </div>
            <div class="conceptStatBox">
                <div class="conceptStatLbl">First Positive Pregnancy Test</div>
                <div class="conceptStatVal" style="color: #0284c7;" id="resFirstTest">May 29, 2026</div>
                <div style="font-size: 11.5px; color: #64748b;">Earliest detectable urine hCG</div>
            </div>
            <div class="conceptStatBox">
                <div class="conceptStatLbl">Estimated Due Date</div>
                <div class="conceptStatVal" style="color: #10b981;" id="resEddDisplay">Feb 5, 2027</div>
                <div style="font-size: 11.5px; color: #64748b;">266 days from conception</div>
            </div>
            <div class="conceptStatBox">
                <div class="conceptStatLbl">First Heartbeat Window</div>
                <div class="conceptStatVal" style="color: #8b5cf6;" id="resHeartbeatDate">Jun 5 – 12, 2026</div>
                <div style="font-size: 11.5px; color: #64748b;">~5.5 to 6.5 weeks gestation</div>
            </div>
        </div>

        <!-- Early Development Timeline Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Post-Conception Embryonic Timeline</h3>
        <div style="overflow-x: auto;">
            <table class="conceptTable">
                <thead>
                    <tr>
                        <th>Embryonic Milestone</th>
                        <th>Days / Weeks Post-Conception</th>
                        <th>Estimated Date</th>
                        <th>Biological Event</th>
                    </tr>
                </thead>
                <tbody id="timelineTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="conceptCalcCard conceptProse">
        <h2>How Conception Date and Fertile Windows Are Calculated</h2>
        <p>In reproductive biology, <strong>conception occurs when a viable sperm fertilizes an ovulated egg</strong> in the fallopian tube. Because an unfertilized ovum has a short lifespan of 12 to 24 hours after ovulation, the true date of biological conception almost always coincides directly with the day of ovulation.</p>

        <h3>1. The Difference Between Sex Date and Conception Date</h3>
        <p>Many couples assume conception occurred on the exact calendar day they had sexual intercourse. However, sperm can survive in the female reproductive tract for up to <strong>3 to 5 days</strong> waiting for the ovary to release an egg. If you had sex on Monday and ovulated on Thursday, conception actually took place on Thursday.</p>

        <h3>2. Calculating Conception from Your Due Date</h3>
        <p>A full-term human pregnancy lasts <strong>280 days (40 weeks) from the LMP</strong> or <strong>266 days (38 weeks) from the true date of conception</strong>:</p>
        <div style="background: #f1f5f9; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 14px; margin-bottom: 16px;">
            Conception Date = Estimated Due Date (EDD) &minus; 266 Days (38 Weeks)
        </div>

        <h3>3. Implantation and Early hCG Secretion</h3>
        <p>After fertilization, the single-cell zygote divides rapidly as it travels down the fallopian tube toward the uterus. Around <strong>6 to 10 days post-conception</strong>, the blastocyst burrows into the vascular endometrium (implantation), initiating the secretion of human Chorionic Gonadotropin (hCG) into the maternal bloodstream.</p>
    </div>
</div>

<script>
    let currentMode = 'edd'; // 'edd', 'lmp', 'ultrasound'

    function setMode(mode) {
        currentMode = mode;
        document.getElementById('tabModeEdd').classList.toggle('active', mode === 'edd');
        document.getElementById('tabModeLmp').classList.toggle('active', mode === 'lmp');
        document.getElementById('tabModeUltrasound').classList.toggle('active', mode === 'ultrasound');

        document.getElementById('fieldEdd').style.display = mode === 'edd' ? 'flex' : 'none';
        document.getElementById('fieldLmp').style.display = mode === 'lmp' ? 'flex' : 'none';
        document.getElementById('fieldUltrasoundDate').style.display = mode === 'ultrasound' ? 'flex' : 'none';
        document.getElementById('fieldUltrasoundAge').style.display = mode === 'ultrasound' ? 'flex' : 'none';
        document.getElementById('fieldCycle').style.display = mode === 'lmp' ? 'flex' : 'none';

        calcConception();
    }

    function initDates() {
        const today = new Date();
        const defaultEdd = new Date(today);
        defaultEdd.setDate(today.getDate() + 140);
        document.getElementById('inputEdd').value = defaultEdd.toISOString().split('T')[0];

        const defaultLmp = new Date(today);
        defaultLmp.setDate(today.getDate() - 140);
        document.getElementById('inputLmp').value = defaultLmp.toISOString().split('T')[0];

        const defaultUs = new Date(today);
        defaultUs.setDate(today.getDate() - 40);
        document.getElementById('inputUsDate').value = defaultUs.toISOString().split('T')[0];
    }

    function formatDate(d) {
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function calcConception() {
        const today = new Date(); today.setHours(0,0,0,0);
        let conceptionDate = new Date();
        let eddDate = new Date();

        if (currentMode === 'edd') {
            const rawEdd = document.getElementById('inputEdd').value;
            if (!rawEdd) return;
            eddDate = new Date(rawEdd + 'T00:00:00');
            conceptionDate = new Date(eddDate);
            conceptionDate.setDate(eddDate.getDate() - 266); // 38 weeks before EDD
        } else if (currentMode === 'lmp') {
            const rawLmp = document.getElementById('inputLmp').value;
            if (!rawLmp) return;
            const lmpDate = new Date(rawLmp + 'T00:00:00');
            const cycleDays = parseInt(document.getElementById('cycleLength').value) || 28;
            const ovulationDayOffset = Math.max(7, cycleDays - 14);

            conceptionDate = new Date(lmpDate);
            conceptionDate.setDate(lmpDate.getDate() + ovulationDayOffset);

            eddDate = new Date(conceptionDate);
            eddDate.setDate(conceptionDate.getDate() + 266);
        } else if (currentMode === 'ultrasound') {
            const rawUs = document.getElementById('inputUsDate').value;
            if (!rawUs) return;
            const usDate = new Date(rawUs + 'T00:00:00');
            const usWeeks = parseInt(document.getElementById('inputUsWeeks').value) || 8;
            const usDays = parseInt(document.getElementById('inputUsDays').value) || 3;
            const totalUsGestDays = (usWeeks * 7) + usDays;

            // Conception is (Gestational Days - 14) prior to ultrasound date
            const daysSinceConceptionAtUs = totalUsGestDays - 14;
            conceptionDate = new Date(usDate);
            conceptionDate.setDate(usDate.getDate() - daysSinceConceptionAtUs);

            eddDate = new Date(conceptionDate);
            eddDate.setDate(conceptionDate.getDate() + 266);
        }

        // Probable Intercourse Window: 5 days before conception to 1 day after
        const sexStart = new Date(conceptionDate); sexStart.setDate(sexStart.getDate() - 5);
        const sexEnd = new Date(conceptionDate); sexEnd.setDate(sexEnd.getDate() + 1);

        // Implantation window (6 to 10 days post conception)
        const impStart = new Date(conceptionDate); impStart.setDate(impStart.getDate() + 6);
        const impEnd = new Date(conceptionDate); impEnd.setDate(impEnd.getDate() + 10);

        // First test window (~14 days post conception / missed period)
        const testDate = new Date(conceptionDate); testDate.setDate(testDate.getDate() + 14);

        // First heartbeat (5.5 to 6.5 weeks gestation = 25 to 32 days post conception)
        const hbStart = new Date(conceptionDate); hbStart.setDate(hbStart.getDate() + 25);
        const hbEnd = new Date(conceptionDate); hbEnd.setDate(hbEnd.getDate() + 32);

        // Calculate current Fetal Age & Gestational Age
        const daysSinceConception = Math.floor((today.getTime() - conceptionDate.getTime()) / (1000 * 60 * 60 * 24));
        const fetalWeeks = Math.floor(daysSinceConception / 7);
        const fetalDays = daysSinceConception % 7;

        const gestDays = daysSinceConception + 14;
        const gestWeeks = Math.floor(gestDays / 7);
        const gestRemainingDays = gestDays % 7;

        // Update Hero
        document.getElementById('resConceptionDate').textContent = formatDate(conceptionDate);
        if (daysSinceConception >= 0) {
            document.getElementById('resFetalAge').textContent = `${fetalWeeks} Weeks, ${fetalDays} Days`;
            document.getElementById('resGestationalAge').textContent = `Gestational Age: ${gestWeeks}w ${gestRemainingDays}d`;
        } else {
            document.getElementById('resFetalAge').textContent = 'Future Date';
            document.getElementById('resGestationalAge').textContent = '-';
        }

        document.getElementById('resIntercourseWindow').textContent = `${formatDate(sexStart)} – ${formatDate(sexEnd)}`;

        // Stats
        document.getElementById('resImplantation').textContent = `${formatDate(impStart)} – ${formatDate(impEnd)}`;
        document.getElementById('resFirstTest').textContent = formatDate(testDate);
        document.getElementById('resEddDisplay').textContent = formatDate(eddDate);
        document.getElementById('resHeartbeatDate').textContent = `${formatDate(hbStart)} – ${formatDate(hbEnd)}`;

        // Populate Timeline Table
        const milestones = [
            { name: 'Sexual Intercourse Window', time: '-5 to +1 days', date: `${formatDate(sexStart)} – ${formatDate(sexEnd)}`, desc: 'Sperm enters reproductive tract and survives in fertile mucus' },
            { name: 'Biological Conception / Ovulation', time: 'Day 0', date: formatDate(conceptionDate), desc: 'Egg fertilized by single sperm in the fallopian tube (Zygote)' },
            { name: 'Blastocyst Implantation', time: 'Days 6 to 10', date: `${formatDate(impStart)} – ${formatDate(impEnd)}`, desc: 'Embryo implants into uterine wall; hCG hormone secretion starts' },
            { name: 'Earliest Positive Pregnancy Test', time: 'Days 12 to 14', date: formatDate(testDate), desc: 'Urine hCG reaches detectable levels on early home test kits' },
            { name: 'Neural Tube & Heart Formation', time: '3 to 4 weeks', date: formatDate(new Date(conceptionDate.getTime() + 21*86400000)), desc: 'Brain, spinal cord, and primitive cardiovascular pump begin' },
            { name: 'First Detectable Heartbeat', time: '4 to 5 weeks', date: `${formatDate(hbStart)} – ${formatDate(hbEnd)}`, desc: 'Cardiac flicker visible on transvaginal ultrasound (~110 bpm)' },
            { name: 'Transition from Embryo to Fetus', time: '8 weeks post-conception', date: formatDate(new Date(conceptionDate.getTime() + 56*86400000)), desc: 'All essential body organs formed; entering fetal growth phase' },
            { name: 'Estimated Full-Term Due Date', time: '38 weeks post-conception', date: formatDate(eddDate), desc: 'Baby reaches 40 completed gestational weeks and is ready for birth' }
        ];

        let tableHtml = '';
        milestones.forEach(m => {
            tableHtml += `
                <tr>
                    <td><strong>${m.name}</strong></td>
                    <td><span style="background: #f1f5f9; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px; color: #475569;">${m.time}</span></td>
                    <td><strong style="color: #db2777;">${m.date}</strong></td>
                    <td><span style="font-size: 12.5px; color: #64748b;">${m.desc}</span></td>
                </tr>
            `;
        });

        document.getElementById('timelineTableBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        initDates();
        calcConception();
    
    const btnSubmit = document.getElementById('btnSubmitTool_b452ce74');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcConception();
        });
    }
    const btnReset = document.getElementById('btnResetTool_b452ce74');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcConception();
        });
    }
});
</script>
@endsection