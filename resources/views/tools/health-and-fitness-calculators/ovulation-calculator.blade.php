@extends('layouts.app', ['title' => 'Ovulation Calculator - Fertile Window, Peak Ovulation & Cycle Calendar', 'platforms' => $platforms])

@section('content')
<style>
    .ovuCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .ovuCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .ovuCalcBadge {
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
    .ovuCalcTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .ovuCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .ovuCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Form Grids */
    .ovuFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .ovuField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .ovuField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .ovuInput, .ovuSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .ovuInput:focus, .ovuSelect:focus {
        outline: none;
        border-color: #ec4899;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Hero Banner */
    .ovuHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resOvuBig {
        font-size: 42px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Fertile Window Callout Box */
    .fertileWindowCard {
        background: #fdf2f8;
        border: 1px solid #fbcfe8;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 18px;
    }
    .fertileIconBox {
        font-size: 34px;
        background: #ffffff;
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(219, 39, 119, 0.12);
    }

    /* Metrics Grid */
    .ovuStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .ovuStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .ovuStatVal {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .ovuStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Table */
    .ovuTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .ovuTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .ovuTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .ovuTable tr:hover {
        background: #f8fafc;
    }

    /* Badges */
    .badgePeak {
        background: #fce7f3;
        color: #be185d;
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 11px;
    }

    /* Content prose */
    .ovuProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .ovuProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .ovuProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .ovuProse p {
        margin-bottom: 14px;
    }
    .ovuProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .ovuProse li {
        margin-bottom: 6px;
    }
</style>

<div class="ovuCalcWrap">
    <div class="ovuCalcHeader">
        <div class="ovuCalcBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            Reproductive Endocrinology & Fertile Window
        </div>
        <h1 class="ovuCalcTitle">Ovulation Calculator</h1>
        <p class="ovuCalcSub">Calculate your peak ovulation day, 6-day fertile window, next period date, and multi-cycle fertility calendar to maximize your chances of getting pregnant.</p>
    </div>

    <div class="ovuCalcCard">
        <!-- FORM INPUTS -->
        <div class="ovuFormGrid">
            <div class="ovuField">
                <label for="inputLmp">First Day of Last Period (LMP)</label>
                <input type="date" id="inputLmp" class="ovuInput" onchange="calcOvulation()">
            </div>

            <div class="ovuField">
                <label for="cycleLength">Average Cycle Length (Days)</label>
                <select id="cycleLength" class="ovuSelect" onchange="calcOvulation()">
                    <option value="21">21 Days (Short Cycle)</option>
                    <option value="22">22 Days</option>
                    <option value="23">23 Days</option>
                    <option value="24">24 Days</option>
                    <option value="25">25 Days</option>
                    <option value="26">26 Days</option>
                    <option value="27">27 Days</option>
                    <option value="28" selected>28 Days (Standard Average)</option>
                    <option value="29">29 Days</option>
                    <option value="30">30 Days</option>
                    <option value="31">31 Days</option>
                    <option value="32">32 Days</option>
                    <option value="33">33 Days</option>
                    <option value="34">34 Days</option>
                    <option value="35">35 Days (Long Cycle)</option>
                    <option value="38">38 Days</option>
                    <option value="40">40 Days</option>
                </select>
            </div>

            <div class="ovuField">
                <label for="lutealLength">Luteal Phase Length (Optional)</label>
                <select id="lutealLength" class="ovuSelect" onchange="calcOvulation()">
                    <option value="10">10 Days (Short Luteal)</option>
                    <option value="11">11 Days</option>
                    <option value="12">12 Days</option>
                    <option value="13">13 Days</option>
                    <option value="14" selected>14 Days (Standard Average)</option>
                    <option value="15">15 Days</option>
                    <option value="16">16 Days (Long Luteal)</option>
                </select>
                <div style="font-size: 11.5px; color: #64748b;">Days between ovulation and next period</div>
            </div>
        </div>

        <!-- Hero Results Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_ae4a59e9" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Ovulation
            </button>
            <button type="button" id="btnResetTool_ae4a59e9" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="ovuHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Estimated Peak Ovulation Date</span>
                    <div class="resOvuBig" id="resOvulationDate">May 14, 2026</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resOvulationSub">Cycle Day 14 &bull; Highest probability of conception</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">If Conceived, Due Date Is</div>
                    <div style="font-size: 26px; font-weight: 800; color: #f472b6;" id="resDueDateIfConceived">Feb 4, 2027</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resCycleCountdown">Next cycle starts in 14 days</div>
                </div>
            </div>
        </div>

        <!-- Fertile Window Box -->
        <div class="fertileWindowCard">
            <div class="fertileIconBox">🌸</div>
            <div>
                <div style="font-size: 12px; font-weight: 800; color: #db2777; text-transform: uppercase; letter-spacing: 0.05em;">6-Day Most Fertile Window</div>
                <div style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 2px 0 4px 0;" id="resFertileWindow">May 9, 2026 – May 14, 2026</div>
                <div style="font-size: 13px; color: #475569; line-height: 1.5;">
                    Having intercourse every 1 to 2 days during this window ensures viable sperm is waiting in the fallopian tube at the moment of egg release.
                </div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="ovuStatsGrid">
            <div class="ovuStatBox">
                <div class="ovuStatLbl">Peak Fertility Days</div>
                <div class="ovuStatVal" style="color: #db2777;" id="resPeakDays">May 13 – 14</div>
                <div style="font-size: 11.5px; color: #64748b;">Day before & day of ovulation</div>
            </div>
            <div class="ovuStatBox">
                <div class="ovuStatLbl">Next Period Date</div>
                <div class="ovuStatVal" style="color: #0284c7;" id="resNextPeriod">May 28, 2026</div>
                <div style="font-size: 11.5px; color: #64748b;">Expected cycle start</div>
            </div>
            <div class="ovuStatBox">
                <div class="ovuStatLbl">Pregnancy Test Date</div>
                <div class="ovuStatVal" style="color: #10b981;" id="resTestDate">May 28, 2026</div>
                <div style="font-size: 11.5px; color: #64748b;">Earliest reliable home test</div>
            </div>
            <div class="ovuStatBox">
                <div class="ovuStatLbl">Ovulation Timing</div>
                <div class="ovuStatVal" style="color: #8b5cf6;" id="resCycleDay">Cycle Day 14</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resLutealSub">14-day luteal phase</div>
            </div>
        </div>

        <!-- Multi-Cycle Fertility Forecast Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Next 6 Cycles Fertility Forecast</h3>
        <p style="font-size: 13.5px; color: #64748b; margin-bottom: 12px;">Plan ahead with your estimated fertile windows and peak ovulation days for the upcoming 6 menstrual cycles:</p>
        
        <div style="overflow-x: auto;">
            <table class="ovuTable">
                <thead>
                    <tr>
                        <th>Cycle</th>
                        <th>Period Start</th>
                        <th>Fertile Window (6 Days)</th>
                        <th>Peak Ovulation</th>
                        <th>Due Date (If Conceived)</th>
                    </tr>
                </thead>
                <tbody id="forecastTableBody">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="ovuCalcCard ovuProse">
        <h2>The Endocrinology of Ovulation and the Fertile Window</h2>
        <p>Understanding your biological cycle is essential whether you are actively trying to conceive (TTC) or tracking your reproductive health. <strong>Ovulation is the physiological release of a mature ovum (egg)</strong> from the dominant ovarian follicle into the fallopian tube.</p>

        <h3>1. The 6-Day Fertile Window Explained</h3>
        <p>Biologically, pregnancy can only result from intercourse during a strict <strong>6-day fertile window</strong> that ends on the day of ovulation:</p>
        <ul>
            <li><strong>Sperm Lifespan (Up to 5 Days):</strong> In fertile, estrogen-rich cervical mucus, sperm can survive for 3 to 5 days awaiting the egg.</li>
            <li><strong>Egg Lifespan (12 to 24 Hours):</strong> Once ovulated, an unfertilized ovum disintegrates within 24 hours. Therefore, having sex <em>before</em> ovulation yields significantly higher pregnancy rates than sex after ovulation.</li>
        </ul>

        <h3>2. Follicular Phase vs. Luteal Phase</h3>
        <p>A menstrual cycle is divided into two distinct biological phases:</p>
        <ul>
            <li><strong>The Follicular Phase (Variable):</strong> From the first day of menses until ovulation. This phase varies between women and determines total cycle length.</li>
            <li><strong>The Luteal Phase (Constant):</strong> From ovulation until the next period. In healthy women, the luteal phase remains remarkably stable at <strong>12 to 14 days</strong>. Ovulation therefore occurs roughly <strong>14 days BEFORE your next period</strong>, not 14 days after your last period.</li>
        </ul>

        <h3>3. Biological Signs of Peak Ovulation</h3>
        <ul>
            <li><strong>Cervical Mucus Changes:</strong> Becomes clear, slippery, and stretchy, resembling raw egg whites (Spinnbarkeit effect).</li>
            <li><strong>LH Surge:</strong> An abrupt rise in Luteinizing Hormone (detectable on home ovulation predictor kits / OPKs) triggers ovulation within 24 to 36 hours.</li>
            <li><strong>Basal Body Temperature (BBT):</strong> Progesterone released by the corpus luteum causes a sustained post-ovulatory temperature rise of <strong>0.5°F to 1.0°F (0.3°C to 0.6°C)</strong>.</li>
        </ul>
    </div>
</div>

<script>
    function initDates() {
        const today = new Date();
        // Default LMP: 10 days ago
        const defaultLmp = new Date(today);
        defaultLmp.setDate(today.getDate() - 10);
        document.getElementById('inputLmp').value = defaultLmp.toISOString().split('T')[0];
    }

    function formatDate(d) {
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    }

    function formatShortDate(d) {
        return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
    }

    function calcOvulation() {
        const rawLmp = document.getElementById('inputLmp').value;
        if (!rawLmp) return;

        const lmpDate = new Date(rawLmp + 'T00:00:00');
        const cycleDays = parseInt(document.getElementById('cycleLength').value) || 28;
        const lutealDays = parseInt(document.getElementById('lutealLength').value) || 14;

        // Ovulation day in cycle: cycleDays - lutealDays
        const ovulationOffset = Math.max(7, cycleDays - lutealDays);

        const ovulationDate = new Date(lmpDate);
        ovulationDate.setDate(lmpDate.getDate() + ovulationOffset);

        // Fertile window: 5 days before ovulation + ovulation day
        const fertStart = new Date(ovulationDate);
        fertStart.setDate(ovulationDate.getDate() - 5);

        // Peak fertility: 1 day before ovulation + ovulation day
        const peakStart = new Date(ovulationDate);
        peakStart.setDate(ovulationDate.getDate() - 1);

        // Next period date: LMP + cycleDays
        const nextPeriod = new Date(lmpDate);
        nextPeriod.setDate(lmpDate.getDate() + cycleDays);

        // Pregnancy test date: Same as next period date or ovulation + 14 days
        const testDate = new Date(nextPeriod);

        // Due date if conceived: Ovulation + 266 days
        const dueDate = new Date(ovulationDate);
        dueDate.setDate(ovulationDate.getDate() + 266);

        // Update UI
        document.getElementById('resOvulationDate').textContent = formatDate(ovulationDate);
        document.getElementById('resOvulationSub').textContent = `Cycle Day ${ovulationOffset + 1} • Highest probability of conception`;
        document.getElementById('resDueDateIfConceived').textContent = formatDate(dueDate);

        const today = new Date(); today.setHours(0,0,0,0);
        const daysToNext = Math.floor((nextPeriod.getTime() - today.getTime()) / (1000 * 60 * 60 * 24));
        document.getElementById('resCycleCountdown').textContent = daysToNext >= 0 ? `Next cycle starts in ~${daysToNext} days` : 'Current cycle completed';

        document.getElementById('resFertileWindow').textContent = `${formatDate(fertStart)} – ${formatDate(ovulationDate)}`;

        document.getElementById('resPeakDays').textContent = `${formatShortDate(peakStart)} – ${formatShortDate(ovulationDate)}`;
        document.getElementById('resNextPeriod').textContent = formatDate(nextPeriod);
        document.getElementById('resTestDate').textContent = formatDate(testDate);
        document.getElementById('resCycleDay').textContent = `Cycle Day ${ovulationOffset + 1}`;
        document.getElementById('resLutealSub').textContent = `${lutealDays}-day luteal phase`;

        // Generate Next 6 Cycles Forecast Table
        let tableHtml = '';
        let currentLmp = new Date(lmpDate);

        for (let i = 1; i <= 6; i++) {
            const cOvu = new Date(currentLmp);
            cOvu.setDate(currentLmp.getDate() + ovulationOffset);

            const cFertStart = new Date(cOvu);
            cFertStart.setDate(cOvu.getDate() - 5);

            const cDue = new Date(cOvu);
            cDue.setDate(cOvu.getDate() + 266);

            const cNext = new Date(currentLmp);
            cNext.setDate(currentLmp.getDate() + cycleDays);

            tableHtml += `
                <tr ${i === 1 ? 'style="background: #fdf2f8; font-weight: 700;"' : ''}>
                    <td><strong>Cycle ${i}</strong> ${i === 1 ? '<span class="badgePeak" style="margin-left: 6px;">Current</span>' : ''}</td>
                    <td>${formatDate(currentLmp)}</td>
                    <td><strong style="color: #db2777;">${formatShortDate(cFertStart)} – ${formatDate(cOvu)}</strong></td>
                    <td><span class="badgePeak">${formatDate(cOvu)}</span></td>
                    <td>${formatDate(cDue)}</td>
                </tr>
            `;

            // Increment for next cycle
            currentLmp = new Date(cNext);
        }

        document.getElementById('forecastTableBody').innerHTML = tableHtml;
    }

    document.addEventListener('DOMContentLoaded', () => {
        initDates();
        calcOvulation();
    
    const btnSubmit = document.getElementById('btnSubmitTool_ae4a59e9');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcOvulation();
        });
    }
    const btnReset = document.getElementById('btnResetTool_ae4a59e9');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcOvulation();
        });
    }
});
</script>
@endsection