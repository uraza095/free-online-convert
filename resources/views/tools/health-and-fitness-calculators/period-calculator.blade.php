@extends('layouts.app', ['title' => 'Period Calculator - Menstrual Cycle Tracker & Next Period Predictor', 'platforms' => $platforms])

@section('content')
<style>
    .periodCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .periodCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .periodCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(244, 63, 94, 0.15) 0%, rgba(225, 29, 72, 0.15) 100%);
        color: #e11d48;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .periodCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .periodCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .periodCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .periodFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .periodField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .periodField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .periodInput, .periodSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .periodInput:focus, .periodSelect:focus {
        outline: none;
        border-color: #f43f5e;
        box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.15);
    }

    /* Hero Banner */
    .periodHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resPeriodBig {
        font-size: 42px;
        font-weight: 900;
        color: #fb7185;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* 4-Phase Cycle Bar */
    .cyclePhaseBar {
        display: flex;
        height: 14px;
        border-radius: 99px;
        overflow: hidden;
        margin: 20px 0 8px 0;
        background: #334155;
    }
    .segMenstrual { background: #f43f5e; }
    .segFollicular { background: #38bdf8; }
    .segOvulatory { background: #f472b6; }
    .segLuteal { background: #a855f7; }

    .phaseLegend {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 11.5px;
        font-weight: 700;
        color: #cbd5e1;
        margin-top: 6px;
    }
    .phaseLegendItem {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .phaseDot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    /* Phase Highlight Box */
    .currentPhaseCard {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }

    /* Metrics Grid */
    .periodStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .periodStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .periodStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .periodStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Table */
    .periodTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .periodTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .periodTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .periodTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .periodProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .periodProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .periodProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .periodProse p {
        margin-bottom: 14px;
    }
    .periodProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .periodProse li {
        margin-bottom: 6px;
    }
</style>

<div class="periodCalcWrap">
    <div class="periodCalcHeader">
        <div class="periodCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            Menstrual Health & Cycle Syncing
        </div>
        <h1 class="periodCalcTitle">Period Calculator</h1>
        <p class="periodCalcSub">Predict your next period, understand your 4 menstrual cycle phases, forecast PMS windows, and plan ahead with a full 12-month period calendar.</p>
    </div>

    <div class="periodCalcCard">
        <!-- FORM INPUTS -->
        <div class="periodFormGrid">
            <div class="periodField">
                <label for="inputLmp">First Day of Last Period (LMP)</label>
                <input type="date" id="inputLmp" class="periodInput" onchange="calcPeriod()">
            </div>

            <div class="periodField">
                <label for="periodDuration">Bleeding Duration (Days)</label>
                <select id="periodDuration" class="periodSelect" onchange="calcPeriod()">
                    <option value="2">2 Days (Very Light)</option>
                    <option value="3">3 Days</option>
                    <option value="4">4 Days</option>
                    <option value="5" selected>5 Days (Standard Average)</option>
                    <option value="6">6 Days</option>
                    <option value="7">7 Days (Long Bleed)</option>
                    <option value="8">8 Days</option>
                </select>
            </div>

            <div class="periodField">
                <label for="cycleLength">Average Cycle Length (Days)</label>
                <select id="cycleLength" class="periodSelect" onchange="calcPeriod()">
                    <option value="21">21 Days (Short Cycle)</option>
                    <option value="24">24 Days</option>
                    <option value="26">26 Days</option>
                    <option value="28" selected>28 Days (Standard Average)</option>
                    <option value="30">30 Days</option>
                    <option value="32">32 Days</option>
                    <option value="35">35 Days (Long Cycle)</option>
                    <option value="40">40 Days</option>
                </select>
            </div>
        </div>

        <!-- Hero Results Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_25c419da" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Period
            </button>
            <button type="button" id="btnResetTool_25c419da" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="periodHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Next Period Expected Start</span>
                    <div class="resPeriodBig" id="resNextPeriodDate">May 28, 2026</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resBleedingSpan">Bleeding until Jun 1, 2026 (5 days)</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Countdown</div>
                    <div style="font-size: 26px; font-weight: 800; color: #fb7185;" id="resCountdownDays">In 8 Days</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resCycleDaySummary">Currently on Cycle Day 21</div>
                </div>
            </div>

            <!-- 4-Phase Visual Cycle Bar -->
            <div class="cyclePhaseBar">
                <div class="segMenstrual" style="width: 18%;" title="Menstrual Phase"></div>
                <div class="segFollicular" style="width: 29%;" title="Follicular Phase"></div>
                <div class="segOvulatory" style="width: 14%;" title="Ovulatory Phase"></div>
                <div class="segLuteal" style="width: 39%;" title="Luteal Phase"></div>
            </div>
            <div class="phaseLegend">
                <div class="phaseLegendItem"><div class="phaseDot" style="background: #f43f5e;"></div> Menstrual (Days 1–5)</div>
                <div class="phaseLegendItem"><div class="phaseDot" style="background: #38bdf8;"></div> Follicular (Days 6–13)</div>
                <div class="phaseLegendItem"><div class="phaseDot" style="background: #f472b6;"></div> Ovulation (Days 14–16)</div>
                <div class="phaseLegendItem"><div class="phaseDot" style="background: #a855f7;"></div> Luteal / PMS (Days 17–28)</div>
            </div>
        </div>

        <!-- Current Phase Highlight Box -->
        <div class="currentPhaseCard">
            <div style="font-size: 12px; font-weight: 800; color: #e11d48; text-transform: uppercase; letter-spacing: 0.05em;" id="currentPhaseBadge">Current Phase: Luteal Phase (Days 17 to 28)</div>
            <h3 style="font-size: 19px; font-weight: 800; color: #0f172a; margin: 4px 0 6px 0;" id="currentPhaseTitle">Progesterone Peak & Pre-Menstrual Window</h3>
            <div style="font-size: 14px; color: #475569; line-height: 1.6;" id="currentPhaseDesc">
                Progesterone is elevated, calming the nervous system but potentially triggering PMS symptoms, water retention, and sugar cravings. Prioritize magnesium, light strength training or walking, and adequate sleep.
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="periodStatsGrid">
            <div class="periodStatBox">
                <div class="periodStatLbl">PMS Symptom Window</div>
                <div class="periodStatVal" style="color: #a855f7;" id="resPmsWindow">May 22 – 27</div>
                <div style="font-size: 11.5px; color: #64748b;">5–7 days before menses</div>
            </div>
            <div class="periodStatBox">
                <div class="periodStatLbl">Ovulation Day</div>
                <div class="periodStatVal" style="color: #f472b6;" id="resOvuDay">May 14, 2026</div>
                <div style="font-size: 11.5px; color: #64748b;">Cycle Day 14</div>
            </div>
            <div class="periodStatBox">
                <div class="periodStatLbl">Fertile Window</div>
                <div class="periodStatVal" style="color: #0284c7;" id="resFertileRange">May 9 – 14</div>
                <div style="font-size: 11.5px; color: #64748b;">High pregnancy chance</div>
            </div>
            <div class="periodStatBox">
                <div class="periodStatLbl">Cycle Length</div>
                <div class="periodStatVal" style="color: #10b981;" id="resCycleSummary">28 Days</div>
                <div style="font-size: 11.5px; color: #64748b;">Regular normal interval</div>
            </div>
        </div>

        <!-- 12-Month Period Calendar Forecast Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Upcoming 12-Month Period Forecast</h3>
        <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Plan vacations, events, and workouts with your projected period start dates and PMS windows for the next year:</p>
        
        <div style="overflow-x: auto;">
            <table class="periodTable">
                <thead>
                    <tr>
                        <th>Cycle #</th>
                        <th>Period Dates (Bleeding)</th>
                        <th>Estimated Ovulation</th>
                        <th>PMS Window</th>
                    </tr>
                </thead>
                <tbody id="periodForecastBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="periodCalcCard periodProse">
        <h2>Understanding the Four Phases of the Menstrual Cycle</h2>
        <p>The female menstrual cycle is a finely tuned endocrine rhythm coordinated by the hypothalamus, pituitary gland, and ovaries. Understanding each phase helps you track fertility, manage premenstrual syndrome (PMS), and optimize workout performance through <strong>cycle syncing</strong>.</p>

        <h3>1. The Four Cycle Phases</h3>
        <ul>
            <li><strong>1. Menstrual Phase (Days 1–5):</strong> The shedding of the endometrial uterine lining when pregnancy has not occurred. Estrogen and progesterone are at baseline levels. Rest, gentle stretching, and iron-rich nutrition are optimal.</li>
            <li><strong>2. Follicular Phase (Days 6–13):</strong> Follicle-Stimulating Hormone (FSH) prompts the ovaries to mature follicles. Rising estrogen boosts energy, mood, insulin sensitivity, and athletic recovery.</li>
            <li><strong>3. Ovulatory Phase (Days 14–16):</strong> A surge in Luteinizing Hormone (LH) triggers the release of the egg. This is peak fertility and peak strength output.</li>
            <li><strong>4. Luteal Phase (Days 17–28):</strong> The ruptured follicle transforms into the corpus luteum, secreting progesterone to prepare the uterine wall. If implantation does not occur, hormone levels drop, triggering PMS symptoms and the next menses.</li>
        </ul>

        <h3>2. What Is Considered a Normal Cycle?</h3>
        <p>According to the American College of Obstetricians and Gynecologists (ACOG), a normal adult menstrual cycle ranges from <strong>21 to 35 days</strong>, with active bleeding lasting between <strong>2 and 7 days</strong>. Variances of 2–3 days month-to-month are completely normal and influenced by sleep, travel, stress, and exercise.</p>
    </div>
</div>

<script>
    function initDates() {
        const today = new Date();
        const defaultLmp = new Date(today);
        defaultLmp.setDate(today.getDate() - 20); // 20 days ago
        document.getElementById('inputLmp').value = defaultLmp.toISOString().split('T')[0];
    }

    function formatDate(d) {
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function formatShortDate(d) {
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    }

    function calcPeriod() {
        const rawLmp = document.getElementById('inputLmp').value;
        if (!rawLmp) return;

        const lmpDate = new Date(rawLmp + 'T00:00:00');
        const bleedDays = parseInt(document.getElementById('periodDuration').value) || 5;
        const cycleDays = parseInt(document.getElementById('cycleLength').value) || 28;

        const today = new Date(); today.setHours(0,0,0,0);
        const daysElapsed = Math.floor((today.getTime() - lmpDate.getTime()) / (1000 * 60 * 60 * 24));
        const cycleDay = (daysElapsed % cycleDays) + 1;

        // Next Period start & end
        const cyclesPassed = Math.floor(daysElapsed / cycleDays);
        const nextPeriodStart = new Date(lmpDate);
        nextPeriodStart.setDate(lmpDate.getDate() + ((cyclesPassed + 1) * cycleDays));

        const nextPeriodEnd = new Date(nextPeriodStart);
        nextPeriodEnd.setDate(nextPeriodStart.getDate() + bleedDays - 1);

        const daysToNext = Math.floor((nextPeriodStart.getTime() - today.getTime()) / (1000 * 60 * 60 * 24));

        // Ovulation for current cycle
        const ovulationOffset = Math.max(7, cycleDays - 14);
        const currentCycleStart = new Date(lmpDate);
        currentCycleStart.setDate(lmpDate.getDate() + (cyclesPassed * cycleDays));

        const currentOvu = new Date(currentCycleStart);
        currentOvu.setDate(currentCycleStart.getDate() + ovulationOffset);

        const currentFertStart = new Date(currentOvu);
        currentFertStart.setDate(currentOvu.getDate() - 5);

        // PMS Window for current cycle (5 days before next period)
        const currentPmsStart = new Date(nextPeriodStart);
        currentPmsStart.setDate(nextPeriodStart.getDate() - 6);
        const currentPmsEnd = new Date(nextPeriodStart);
        currentPmsEnd.setDate(nextPeriodStart.getDate() - 1);

        // Determine Current Phase
        let phaseBadge = 'Menstrual Phase (Days 1 to ' + bleedDays + ')';
        let phaseTitle = 'Menstrual Phase: Rest & Restore';
        let phaseDesc = 'Uterine lining is shedding. Estrogen and progesterone are at baseline. Focus on hydration, iron-rich foods, and gentle recovery movements.';

        if (cycleDay <= bleedDays) {
            phaseBadge = `Menstrual Phase (Cycle Day ${cycleDay})`;
            phaseTitle = 'Menstrual Phase: Rest & Restore';
            phaseDesc = 'Active bleeding stage. Hormone levels are at baseline. Prioritize rest, iron replenishment, and low-impact movement.';
        } else if (cycleDay < ovulationOffset - 1) {
            phaseBadge = `Follicular Phase (Cycle Day ${cycleDay})`;
            phaseTitle = 'Follicular Phase: Energy & Estrogen Surge';
            phaseDesc = 'Estrogen is climbing, boosting mental focus, stamina, and workout recovery. Great time for challenging strength workouts and new projects.';
        } else if (cycleDay >= ovulationOffset - 1 && cycleDay <= ovulationOffset + 2) {
            phaseBadge = `Ovulatory Phase (Cycle Day ${cycleDay})`;
            phaseTitle = 'Ovulatory Phase: Peak Energy & Fertility';
            phaseDesc = 'Luteinizing Hormone (LH) surge triggers egg release. Peak confidence, social energy, and maximal strength output.';
        } else {
            phaseBadge = `Luteal Phase (Cycle Day ${cycleDay})`;
            phaseTitle = 'Luteal Phase & Pre-Menstrual Window';
            phaseDesc = 'Progesterone is dominant. Body temperature rises slightly. Potential PMS symptoms, fluid retention, or mood sensitivity as hormones prepare for the next cycle.';
        }

        // Update UI
        document.getElementById('resNextPeriodDate').textContent = formatDate(nextPeriodStart);
        document.getElementById('resBleedingSpan').textContent = `Bleeding until ${formatDate(nextPeriodEnd)} (${bleedDays} days)`;
        document.getElementById('resCountdownDays').textContent = daysToNext === 0 ? 'Starts Today!' : (daysToNext > 0 ? `In ${daysToNext} Days` : `${Math.abs(daysToNext)} Days Ago`);
        document.getElementById('resCycleDaySummary').textContent = `Currently on Cycle Day ${cycleDay} of ${cycleDays}`;

        document.getElementById('currentPhaseBadge').textContent = `Current Phase: ${phaseBadge}`;
        document.getElementById('currentPhaseTitle').textContent = phaseTitle;
        document.getElementById('currentPhaseDesc').textContent = phaseDesc;

        document.getElementById('resPmsWindow').textContent = `${formatShortDate(currentPmsStart)} – ${formatShortDate(currentPmsEnd)}`;
        document.getElementById('resOvuDay').textContent = formatDate(currentOvu);
        document.getElementById('resFertileRange').textContent = `${formatShortDate(currentFertStart)} – ${formatShortDate(currentOvu)}`;
        document.getElementById('resCycleSummary').textContent = `${cycleDays} Days`;

        // Generate 12-Month Table
        let tableHtml = '';
        let loopStart = new Date(currentCycleStart);

        for (let i = 1; i <= 12; i++) {
            const pStart = new Date(loopStart);
            const pEnd = new Date(loopStart); pEnd.setDate(pEnd.getDate() + bleedDays - 1);

            const ovu = new Date(loopStart); ovu.setDate(loopStart.getDate() + ovulationOffset);

            const nextLoop = new Date(loopStart); nextLoop.setDate(loopStart.getDate() + cycleDays);
            const pmsStart = new Date(nextLoop); pmsStart.setDate(nextLoop.getDate() - 6);
            const pmsEnd = new Date(nextLoop); pmsEnd.setDate(nextLoop.getDate() - 1);

            tableHtml += `
                <tr ${i === 1 ? 'style="background: #fff1f2; font-weight: 700;"' : ''}>
                    <td><strong>Month ${i}</strong> ${i === 1 ? '<span style="background: #f43f5e; color: #fff; padding: 2px 6px; border-radius: 4px; font-size: 10px; margin-left: 6px;">Current</span>' : ''}</td>
                    <td><strong style="color: #e11d48;">${formatDate(pStart)} – ${formatDate(pEnd)}</strong></td>
                    <td>${formatDate(ovu)}</td>
                    <td><span style="color: #7c3aed; font-weight: 700;">${formatShortDate(pmsStart)} – ${formatDate(pmsEnd)}</span></td>
                </tr>
            `;

            loopStart = new Date(nextLoop);
        }

        document.getElementById('periodForecastBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        initDates();
        calcPeriod();
    
    const btnSubmit = document.getElementById('btnSubmitTool_25c419da');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcPeriod();
        });
    }
    const btnReset = document.getElementById('btnResetTool_25c419da');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcPeriod();
        });
    }
});
</script>
@endsection