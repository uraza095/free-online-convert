@extends('layouts.app', ['title' => 'Pregnancy Week Calculator - Exact Weeks, Trimester & Baby Size', 'platforms' => $platforms])

@section('content')
<style>
    .pregWeekWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .pregWeekHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .pregWeekBadge {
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
    .pregWeekTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .pregWeekSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .pregWeekCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .pregWeekTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .pregWeekTabBtn {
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
    .pregWeekTabBtn.active {
        background: #fce7f3;
        color: #be185d;
    }

    /* Form Grids */
    .pregWeekFormGrid {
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
    .pregInput, .pregSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .pregInput:focus, .pregSelect:focus {
        outline: none;
        border-color: #ec4899;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Hero Banner */
    .pregWeekHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resWeekBig {
        font-size: 42px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Visual 40-week Progress Bar */
    .pregProgressBar {
        height: 16px;
        border-radius: 99px;
        background: #334155;
        overflow: hidden;
        margin: 20px 0 8px 0;
        display: flex;
    }
    .pregProgressFill {
        background: linear-gradient(90deg, #f472b6, #db2777);
        border-radius: 99px;
        transition: width 0.3s ease;
    }
    .pregTrimesterMarkers {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        font-weight: 700;
        color: #94a3b8;
        margin-top: 4px;
    }

    /* Baby Size Feature Card */
    .babySizeCard {
        background: #fdf2f8;
        border: 1px solid #fbcfe8;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 24px;
    }
    .babyIconBox {
        font-size: 48px;
        background: #ffffff;
        width: 80px;
        height: 80px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(219, 39, 119, 0.1);
        flex-shrink: 0;
    }

    /* Metrics Grid */
    .pregWeekStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .pregWeekStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .pregWeekStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .pregWeekStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Table */
    .pregWeekTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .pregWeekTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .pregWeekTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .pregWeekTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .pregWeekProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .pregWeekProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .pregWeekProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .pregWeekProse p {
        margin-bottom: 14px;
    }
    .pregWeekProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .pregWeekProse li {
        margin-bottom: 6px;
    }
</style>

<div class="pregWeekWrap">
    <div class="pregWeekHeader">
        <div class="pregWeekBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            Obstetric Gestational Age & Fetal Development
        </div>
        <h1 class="pregWeekTitle">Pregnancy Week Calculator</h1>
        <p class="pregWeekSub">Calculate your exact pregnancy week, trimester status, baby size comparison, weeks to months conversion, and developmental milestones.</p>
    </div>

    <div class="pregWeekCard">
        <!-- Calculation Tabs -->
        <div class="pregWeekTabs">
            <button type="button" class="pregWeekTabBtn active" id="tabLmp" onclick="setMode('lmp')">First Day of Last Period (LMP)</button>
            <button type="button" class="pregWeekTabBtn" id="tabEdd" onclick="setMode('edd')">Due Date (EDD)</button>
            <button type="button" class="pregWeekTabBtn" id="tabConception" onclick="setMode('conception')">Conception Date</button>
        </div>

        <!-- FORM INPUTS -->
        <div class="pregWeekFormGrid">
            <div class="pregField" id="fieldLmp">
                <label for="inputLmp">First Day of Last Menstrual Period</label>
                <input type="date" id="inputLmp" class="pregInput" onchange="calcPregWeek()">
            </div>

            <div class="pregField" id="fieldEdd" style="display: none;">
                <label for="inputEdd">Estimated Due Date (EDD)</label>
                <input type="date" id="inputEdd" class="pregInput" onchange="calcPregWeek()">
            </div>

            <div class="pregField" id="fieldConception" style="display: none;">
                <label for="inputConception">Date of Conception</label>
                <input type="date" id="inputConception" class="pregInput" onchange="calcPregWeek()">
            </div>

            <div class="pregField" id="fieldCycle">
                <label for="cycleLength">Average Cycle Length (Days)</label>
                <select id="cycleLength" class="pregSelect" onchange="calcPregWeek()">
                    <option value="21">21 Days</option>
                    <option value="22">22 Days</option>
                    <option value="24">24 Days</option>
                    <option value="26">26 Days</option>
                    <option value="28" selected>28 Days (Standard)</option>
                    <option value="30">30 Days</option>
                    <option value="32">32 Days</option>
                    <option value="35">35 Days</option>
                </select>
            </div>
        </div>

        <!-- Result Overview Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_046f5277" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Pregnancy Week
            </button>
            <button type="button" id="btnResetTool_046f5277" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="pregWeekHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;">Current Gestational Age</span>
                    <div class="resWeekBig" id="resWeeksDisplay">Week 20, Day 4</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resTrimesterSub">2nd Trimester &bull; Month 5 of Pregnancy</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Estimated Due Date</div>
                    <div style="font-size: 26px; font-weight: 800; color: #f472b6;" id="resEddDate">Nov 18, 2026</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resDaysCountdown">136 Days Remaining (51% Complete)</div>
                </div>
            </div>

            <!-- 40-Week Progress Bar -->
            <div class="pregProgressBar">
                <div class="pregProgressFill" id="progressFill" style="width: 51%;"></div>
            </div>
            <div class="pregTrimesterMarkers">
                <span>Conception (W2)</span>
                <span style="color: #cbd5e1;">1st Tri End (W13)</span>
                <span style="color: #f472b6;">2nd Tri End (W27)</span>
                <span style="color: #cbd5e1;">Full Term (W37)</span>
                <span>Due Date (W40)</span>
            </div>
        </div>

        <!-- Baby Size Comparison Card -->
        <div class="babySizeCard">
            <div class="babyIconBox" id="babyEmoji">🍌</div>
            <div>
                <div style="font-size: 12px; font-weight: 800; color: #db2777; text-transform: uppercase; letter-spacing: 0.05em;">Baby Size This Week</div>
                <div style="font-size: 20px; font-weight: 800; color: #0f172a; margin: 2px 0 4px 0;" id="babySizeName">Size of a Banana</div>
                <div style="font-size: 13.5px; color: #475569;" id="babyMeasurements">Length: ~25.6 cm (10.1 in) &bull; Weight: ~300 g (10.6 oz)</div>
                <div style="font-size: 12.5px; color: #64748b; margin-top: 4px;" id="babyMilestoneHighlight">Baby can swallow amniotic fluid, hear muffled voices, and develop tiny taste buds!</div>
            </div>
        </div>

        <!-- Metrics Grid -->
        <div class="pregWeekStatsGrid">
            <div class="pregWeekStatBox">
                <div class="pregWeekStatLbl">Days Elapsed</div>
                <div class="pregWeekStatVal" style="color: #db2777;" id="resDaysElapsed">144 Days</div>
                <div style="font-size: 11.5px; color: #64748b;">Since start of pregnancy</div>
            </div>
            <div class="pregWeekStatBox">
                <div class="pregWeekStatLbl">Days Remaining</div>
                <div class="pregWeekStatVal" style="color: #0284c7;" id="resDaysRemaining">136 Days</div>
                <div style="font-size: 11.5px; color: #64748b;">Until 40-week due date</div>
            </div>
            <div class="pregWeekStatBox">
                <div class="pregWeekStatLbl">Current Trimester</div>
                <div class="pregWeekStatVal" style="color: #10b981;" id="resTrimester">2nd Trimester</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resTrimesterWeeks">Weeks 14 through 27</div>
            </div>
            <div class="pregWeekStatBox">
                <div class="pregWeekStatLbl">Equivalent Months</div>
                <div class="pregWeekStatVal" style="color: #8b5cf6;" id="resMonths">5 Months</div>
                <div style="font-size: 11.5px; color: #64748b;">(4.8 calendar months)</div>
            </div>
        </div>

        <!-- Trimester & Key Medical Milestones Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Pregnancy Timeline & Clinical Milestones</h3>
        <div style="overflow-x: auto;">
            <table class="pregWeekTable">
                <thead>
                    <tr>
                        <th>Week Range</th>
                        <th>Trimester</th>
                        <th>Fetal Development</th>
                        <th>Recommended Medical Screenings</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Weeks 1 – 4</strong></td>
                        <td>1st Trimester</td>
                        <td>Fertilization, blastocyst implantation & neural tube formation</td>
                        <td>Home pregnancy test, schedule initial OB/GYN visit</td>
                    </tr>
                    <tr>
                        <td><strong>Weeks 5 – 8</strong></td>
                        <td>1st Trimester</td>
                        <td>Heart begins beating, limb buds and facial features form</td>
                        <td>First prenatal ultrasound & baseline blood work</td>
                    </tr>
                    <tr>
                        <td><strong>Weeks 9 – 13</strong></td>
                        <td>1st Trimester</td>
                        <td>Fetus fully formed, fingernails & vocal cords develop</td>
                        <td>NIPT (Cell-Free DNA) & Nuchal Translucency Scan (NT)</td>
                    </tr>
                    <tr style="background: #fdf2f8;">
                        <td><strong>Weeks 14 – 18</strong></td>
                        <td>2nd Trimester</td>
                        <td>Baby can make sucking motions, sex can often be identified</td>
                        <td>Quad Marker screening, early anatomy check</td>
                    </tr>
                    <tr style="background: #fdf2f8;">
                        <td><strong>Weeks 19 – 22</strong></td>
                        <td>2nd Trimester</td>
                        <td>Vernix & lanugo cover skin, first kicks (quickening) felt</td>
                        <td><strong>Level II Anatomy Ultrasound Scan (18–22 weeks)</strong></td>
                    </tr>
                    <tr style="background: #fdf2f8;">
                        <td><strong>Weeks 23 – 27</strong></td>
                        <td>2nd Trimester</td>
                        <td>Lungs develop surfactant, rapid brain growth & hearing</td>
                        <td>Glucose Challenge Screening Test for Gestational Diabetes</td>
                    </tr>
                    <tr>
                        <td><strong>Weeks 28 – 32</strong></td>
                        <td>3rd Trimester</td>
                        <td>Baby opens eyes, practices breathing motions & bone hardening</td>
                        <td>Tdap vaccination, Rh-negative RhoGAM shot (if applicable)</td>
                    </tr>
                    <tr>
                        <td><strong>Weeks 33 – 36</strong></td>
                        <td>3rd Trimester</td>
                        <td>Rapid fat accumulation, head moves down into pelvis</td>
                        <td>Group B Streptococcus (GBS) swab test (36 weeks)</td>
                    </tr>
                    <tr>
                        <td><strong>Weeks 37 – 40+</strong></td>
                        <td>3rd Trimester</td>
                        <td><strong>Full Term (37+ weeks)</strong>; lungs & organs mature for birth</td>
                        <td>Weekly cervical checks & NST monitoring</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="pregWeekCard pregWeekProse">
        <h2>How Pregnancy Weeks and Gestational Age Are Calculated</h2>
        <p>In clinical obstetrics, the gestational age of a pregnancy is measured from the <strong>first day of the woman's last menstrual period (LMP)</strong>, even though fertilization typically occurs roughly 14 days later at ovulation. A full-term pregnancy is standardized as <strong>40 weeks (280 days)</strong>.</p>

        <h3>1. Gestational Age vs. Fetal Age</h3>
        <ul>
            <li><strong>Gestational Age:</strong> The standard medical timeline used by obstetricians, calculated from the LMP. When you are "4 weeks pregnant," your embryo is biologically 2 weeks post-conception.</li>
            <li><strong>Fetal (Embryonic) Age:</strong> The actual developmental age of the fetus measured from the moment of sperm-egg fertilization (typically Gestational Age minus 2 weeks).</li>
        </ul>

        <h3>2. Converting Pregnancy Weeks to Months</h3>
        <p>Because a calendar month averages 4.33 weeks (30.4 days) rather than exactly 4 weeks, a 40-week pregnancy spans slightly over <strong>9 calendar months</strong> (or 10 lunar cycles). The standard breakdown is:</p>
        <ul>
            <li><strong>Month 1:</strong> Weeks 1 to 4</li>
            <li><strong>Month 2:</strong> Weeks 5 to 8</li>
            <li><strong>Month 3:</strong> Weeks 9 to 13 (End of First Trimester)</li>
            <li><strong>Month 4:</strong> Weeks 14 to 17</li>
            <li><strong>Month 5:</strong> Weeks 18 to 22</li>
            <li><strong>Month 6:</strong> Weeks 23 to 27 (End of Second Trimester)</li>
            <li><strong>Month 7:</strong> Weeks 28 to 31</li>
            <li><strong>Month 8:</strong> Weeks 32 to 35</li>
            <li><strong>Month 9:</strong> Weeks 36 to 40+ (Full Term Delivery)</li>
        </ul>

        <h3>3. When Is a Baby Considered Full Term?</h3>
        <p>According to the American College of Obstetricians and Gynecologists (ACOG):</p>
        <ul>
            <li><strong>Early Term:</strong> 37 weeks 0 days through 38 weeks 6 days</li>
            <li><strong>Full Term:</strong> 39 weeks 0 days through 40 weeks 6 days</li>
            <li><strong>Late Term:</strong> 41 weeks 0 days through 41 weeks 6 days</li>
            <li><strong>Post Term:</strong> 42 weeks 0 days and beyond</li>
        </ul>
    </div>
</div>

<script>
    let currentMode = 'lmp'; // 'lmp', 'edd', 'conception'

    const babySizes = {
        1: { emoji: '🌱', name: 'Poppy Seed', length: '0.1 mm', weight: '< 1 g', desc: 'Fertilization and blastocyst formation.' },
        2: { emoji: '🌱', name: 'Microscopic Blastocyst', length: '0.2 mm', weight: '< 1 g', desc: 'Implanting into the uterine wall.' },
        3: { emoji: '🌾', name: 'Grain of Sand', length: '0.5 mm', weight: '< 1 g', desc: 'Embryo forms three distinct germ layers.' },
        4: { emoji: '🌰', name: 'Poppy Seed', length: '1 mm (0.04 in)', weight: '< 1 g', desc: 'Amniotic sac and yolk sac develop.' },
        5: { emoji: '🍎', name: 'Apple Seed', length: '2 mm (0.08 in)', weight: '< 1 g', desc: 'Neural tube and primitive heart begin pulsing.' },
        6: { emoji: '🫐', name: 'Sweet Pea', length: '5 mm (0.2 in)', weight: '< 1 g', desc: 'Heart beats at ~110 bpm; limb buds form.' },
        7: { emoji: '🫐', name: 'Blueberry', length: '1.3 cm (0.5 in)', weight: '< 1 g', desc: 'Brain vesicles and tiny paddle hands develop.' },
        8: { emoji: '🫘', name: 'Kidney Bean', length: '1.6 cm (0.6 in)', weight: '1 g (0.04 oz)', desc: 'Spontaneous embryonic movements begin.' },
        9: { emoji: '🍇', name: 'Grape', length: '2.3 cm (0.9 in)', weight: '2 g (0.07 oz)', desc: 'Tiny toes and eyelids continue forming.' },
        10: { emoji: '🍓', name: 'Strawberry', length: '3.1 cm (1.2 in)', weight: '4 g (0.14 oz)', desc: 'Officially transitioning from embryo to fetus.' },
        11: { emoji: '🍋', name: 'Lime', length: '4.1 cm (1.6 in)', weight: '7 g (0.25 oz)', desc: 'Bones begin to harden and tooth buds develop.' },
        12: { emoji: '🍑', name: 'Plum', length: '5.4 cm (2.1 in)', weight: '14 g (0.5 oz)', desc: 'Digestive system practices contractions.' },
        13: { emoji: '🍋', name: 'Lemon', length: '7.4 cm (2.9 in)', weight: '23 g (0.8 oz)', desc: 'Vocal cords develop; end of first trimester.' },
        14: { emoji: '🍊', name: 'Nectarine', length: '8.7 cm (3.4 in)', weight: '43 g (1.5 oz)', desc: 'Start of 2nd trimester! Baby can squint and grimace.' },
        15: { emoji: '🍏', name: 'Apple', length: '10.1 cm (4.0 in)', weight: '70 g (2.5 oz)', desc: 'Legs grow longer than arms; skeleton continues ossifying.' },
        16: { emoji: '🥑', name: 'Avocado', length: '11.6 cm (4.6 in)', weight: '100 g (3.5 oz)', desc: 'Eyes make slow movements; heart pumps ~25 quarts/day.' },
        17: { emoji: '🧅', name: 'Pomegranate', length: '13.0 cm (5.1 in)', weight: '140 g (4.9 oz)', desc: 'Adipose brown fat develops for body heat.' },
        18: { emoji: '🍠', name: 'Sweet Potato', length: '14.2 cm (5.6 in)', weight: '190 g (6.7 oz)', desc: 'Myelin coats nerves; hearing matures.' },
        19: { emoji: '🥭', name: 'Mango', length: '15.3 cm (6.0 in)', weight: '240 g (8.5 oz)', desc: 'Vernix caseosa coats delicate skin.' },
        20: { emoji: '🍌', name: 'Banana', length: '25.6 cm (10.1 in)', weight: '300 g (10.6 oz)', desc: 'Halfway mark! Kicks and somersaults are felt.' },
        21: { emoji: '🥕', name: 'Carrot', length: '26.7 cm (10.5 in)', weight: '360 g (12.7 oz)', desc: 'Bone marrow takes over red blood cell production.' },
        22: { emoji: '🥥', name: 'Papaya', length: '27.8 cm (10.9 in)', weight: '430 g (15.2 oz)', desc: 'Eyes are fully formed; eyebrows and eyelashes appear.' },
        23: { emoji: '🍇', name: 'Grapefruit', length: '28.9 cm (11.4 in)', weight: '500 g (1.1 lbs)', desc: 'Rapid eye movement (REM) sleep begins.' },
        24: { emoji: '🌽', name: 'Ear of Corn', length: '30.0 cm (11.8 in)', weight: '600 g (1.3 lbs)', desc: 'Lungs develop branches and surfactant cells.' },
        25: { emoji: '🥬', name: 'Cauliflower', length: '34.6 cm (13.6 in)', weight: '660 g (1.5 lbs)', desc: 'Capillaries fill with blood; baby responds to sound.' },
        26: { emoji: '🥒', name: 'Zucchini', length: '35.6 cm (14.0 in)', weight: '760 g (1.7 lbs)', desc: 'Eyes open for the first time; brain wave activity surges.' },
        27: { emoji: '🥦', name: 'Head of Broccoli', length: '36.6 cm (14.4 in)', weight: '875 g (1.9 lbs)', desc: 'End of 2nd trimester! Regular sleep-wake cycles.' },
        28: { emoji: '🍆', name: 'Eggplant', length: '37.6 cm (14.8 in)', weight: '1.0 kg (2.2 lbs)', desc: 'Start of 3rd trimester! Baby blinks and dreams.' },
        29: { emoji: '🌰', name: 'Acorn Squash', length: '38.6 cm (15.2 in)', weight: '1.2 kg (2.5 lbs)', desc: 'Muscles and lungs continue maturing.' },
        30: { emoji: '🥬', name: 'Cabbage', length: '39.9 cm (15.7 in)', weight: '1.3 kg (2.9 lbs)', desc: 'Red blood cells fully produced by bone marrow.' },
        31: { emoji: '🥥', name: 'Coconut', length: '41.1 cm (16.2 in)', weight: '1.5 kg (3.3 lbs)', desc: 'Can turn head from side to side; gains fat rapidly.' },
        32: { emoji: '🍠', name: 'Jicama', length: '42.4 cm (16.7 in)', weight: '1.7 kg (3.8 lbs)', desc: 'All five senses are functional; toenails present.' },
        33: { emoji: '🍍', name: 'Pineapple', length: '43.7 cm (17.2 in)', weight: '1.9 kg (4.2 lbs)', desc: 'Immune system antibodies transferred from mother.' },
        34: { emoji: '🍈', name: 'Cantaloupe', length: '45.0 cm (17.7 in)', weight: '2.1 kg (4.7 lbs)', desc: 'Lungs nearly fully developed; central nervous system matures.' },
        35: { emoji: '🍈', name: 'Honeydew Melon', length: '46.2 cm (18.2 in)', weight: '2.4 kg (5.3 lbs)', desc: 'Kidneys fully developed; rapid weight gain.' },
        36: { emoji: '🥬', name: 'Romaine Lettuce', length: '47.4 cm (18.7 in)', weight: '2.6 kg (5.8 lbs)', desc: 'Baby sheds most lanugo; engages down into pelvis.' },
        37: { emoji: '🍉', name: 'Winter Melon', length: '48.6 cm (19.1 in)', weight: '2.9 kg (6.3 lbs)', desc: 'Early Term! Firm grasp and mature reflexes.' },
        38: { emoji: '🎃', name: 'Pumpkin', length: '49.8 cm (19.6 in)', weight: '3.1 kg (6.8 lbs)', desc: 'Lungs and vocal cords ready for the first cry.' },
        39: { emoji: '🍉', name: 'Mini Watermelon', length: '50.7 cm (20.0 in)', weight: '3.3 kg (7.3 lbs)', desc: 'Full Term! Thick layer of subcutaneous fat.' },
        40: { emoji: '🍉', name: 'Large Watermelon', length: '51.2 cm (20.2 in)', weight: '3.5 kg (7.7 lbs)', desc: 'Due date reached! Ready to meet the world!' }
    };

    function setMode(mode) {
        currentMode = mode;
        document.getElementById('tabLmp').classList.toggle('active', mode === 'lmp');
        document.getElementById('tabEdd').classList.toggle('active', mode === 'edd');
        document.getElementById('tabConception').classList.toggle('active', mode === 'conception');

        document.getElementById('fieldLmp').style.display = mode === 'lmp' ? 'flex' : 'none';
        document.getElementById('fieldEdd').style.display = mode === 'edd' ? 'flex' : 'none';
        document.getElementById('fieldConception').style.display = mode === 'conception' ? 'flex' : 'none';
        document.getElementById('fieldCycle').style.display = mode === 'lmp' ? 'flex' : 'none';

        calcPregWeek();
    }

    function initDates() {
        const today = new Date();
        // Default LMP: 20 weeks ago
        const defaultLmp = new Date(today);
        defaultLmp.setDate(today.getDate() - 144);
        document.getElementById('inputLmp').value = defaultLmp.toISOString().split('T')[0];

        // Default EDD: 20 weeks from now
        const defaultEdd = new Date(today);
        defaultEdd.setDate(today.getDate() + 136);
        document.getElementById('inputEdd').value = defaultEdd.toISOString().split('T')[0];

        // Default Conception: 18 weeks ago
        const defaultConc = new Date(today);
        defaultConc.setDate(today.getDate() - 130);
        document.getElementById('inputConception').value = defaultConc.toISOString().split('T')[0];
    }

    function calcPregWeek() {
        const today = new Date();
        today.setHours(0,0,0,0);

        let lmpDate = new Date();
        const cycleDays = parseInt(document.getElementById('cycleLength').value) || 28;
        const cycleAdjustment = cycleDays - 28;

        if (currentMode === 'lmp') {
            const rawLmp = document.getElementById('inputLmp').value;
            if (!rawLmp) return;
            lmpDate = new Date(rawLmp + 'T00:00:00');
            // Adjust LMP if cycle differs from 28 days
            lmpDate.setDate(lmpDate.getDate() - cycleAdjustment);
        } else if (currentMode === 'edd') {
            const rawEdd = document.getElementById('inputEdd').value;
            if (!rawEdd) return;
            const eddDate = new Date(rawEdd + 'T00:00:00');
            lmpDate = new Date(eddDate);
            lmpDate.setDate(eddDate.getDate() - 280);
        } else if (currentMode === 'conception') {
            const rawConc = document.getElementById('inputConception').value;
            if (!rawConc) return;
            const concDate = new Date(rawConc + 'T00:00:00');
            lmpDate = new Date(concDate);
            lmpDate.setDate(concDate.getDate() - 14);
        }

        // Calculate Days Elapsed
        const diffMs = today.getTime() - lmpDate.getTime();
        const daysElapsed = Math.floor(diffMs / (1000 * 60 * 60 * 24));

        if (daysElapsed < 0 || daysElapsed > 300) {
            document.getElementById('resWeeksDisplay').textContent = 'Date out of typical range';
            return;
        }

        const weeks = Math.floor(daysElapsed / 7);
        const days = daysElapsed % 7;
        const daysRemaining = Math.max(0, 280 - daysElapsed);
        const pctComplete = Math.min(100, Math.max(0, Math.round((daysElapsed / 280) * 100)));

        // EDD Date
        const calculatedEdd = new Date(lmpDate);
        calculatedEdd.setDate(calculatedEdd.getDate() + 280);
        const eddFormatted = calculatedEdd.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

        // Trimester
        let trimesterName = '1st Trimester';
        let trimesterSub = 'Weeks 1 through 13';
        if (weeks >= 14 && weeks <= 27) {
            trimesterName = '2nd Trimester';
            trimesterSub = 'Weeks 14 through 27';
        } else if (weeks >= 28) {
            trimesterName = '3rd Trimester';
            trimesterSub = 'Weeks 28 through 40+';
        }

        // Equivalent Month
        let monthNum = Math.min(9, Math.floor(weeks / 4.4) + 1);

        // Update UI Displays
        document.getElementById('resWeeksDisplay').textContent = `Week ${weeks}, Day ${days}`;
        document.getElementById('resTrimesterSub').textContent = `${trimesterName} • Month ${monthNum} of Pregnancy`;
        document.getElementById('resEddDate').textContent = eddFormatted;
        document.getElementById('resDaysCountdown').textContent = `${daysRemaining} Days Remaining (${pctComplete}% Complete)`;

        document.getElementById('progressFill').style.width = `${pctComplete}%`;

        document.getElementById('resDaysElapsed').textContent = `${daysElapsed} Days`;
        document.getElementById('resDaysRemaining').textContent = `${daysRemaining} Days`;
        document.getElementById('resTrimester').textContent = trimesterName;
        document.getElementById('resTrimesterWeeks').textContent = trimesterSub;
        document.getElementById('resMonths').textContent = `${monthNum} Months`;

        // Update Baby Size Details
        const clampedWeek = Math.max(1, Math.min(40, weeks));
        const babyData = babySizes[clampedWeek] || babySizes[20];

        document.getElementById('babyEmoji').textContent = babyData.emoji;
        document.getElementById('babySizeName').textContent = `Size of a ${babyData.name}`;
        document.getElementById('babyMeasurements').textContent = `Length: ~${babyData.length} • Weight: ~${babyData.weight}`;
        document.getElementById('babyMilestoneHighlight').textContent = babyData.desc;
    }

    document.addEventListener('DOMContentLoaded', () => {
        initDates();
        calcPregWeek();
    
    const btnSubmit = document.getElementById('btnSubmitTool_046f5277');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcPregWeek();
        });
    }
    const btnReset = document.getElementById('btnResetTool_046f5277');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcPregWeek();
        });
    }
});
</script>
@endsection