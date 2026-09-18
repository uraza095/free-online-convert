@extends('layouts.app', ['title' => 'Training Load Calculator - ACWR, Session RPE & Injury Prevention', 'platforms' => $platforms])

@section('content')
<style>
    .trainLoadWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .trainLoadHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .trainLoadBadge {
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
    .trainLoadTitle {
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .trainLoadSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .trainLoadCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .trainLoadTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .trainLoadTabBtn {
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
    .trainLoadTabBtn.active {
        background: #fce7f3;
        color: #be185d;
    }

    /* Form Grids */
    .trainLoadFormGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        background: #f8fafc;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .trainField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .trainField label {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
    }
    .trainInput, .trainSelect {
        padding: 10px 14px;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        background: #ffffff;
        color: #0f172a;
    }
    .trainInput:focus, .trainSelect:focus {
        outline: none;
        border-color: #ec4899;
        box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.15);
    }

    /* Weekly Grid */
    .weekDaysGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(110px, 1fr));
        gap: 10px;
        margin-bottom: 20px;
    }
    .dayBox {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 12px 10px;
        text-align: center;
    }
    .dayTitle {
        font-size: 12px;
        font-weight: 800;
        color: #475569;
        margin-bottom: 8px;
        text-transform: uppercase;
    }
    .daySubInput {
        width: 100%;
        padding: 6px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 6px;
        box-sizing: border-box;
    }

    /* Hero Banner */
    .trainLoadHeroCard {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 18px;
        padding: 24px 28px;
        color: #ffffff;
        margin-bottom: 24px;
    }
    .resLoadBig {
        font-size: 42px;
        font-weight: 900;
        color: #f472b6;
        font-family: monospace;
        letter-spacing: -0.02em;
        line-height: 1.1;
        margin-bottom: 6px;
    }

    /* Visual ACWR Gauge Bar */
    .acwrGaugeTrack {
        height: 16px;
        border-radius: 99px;
        background: linear-gradient(to right, #38bdf8 0%, #38bdf8 20%, #4ade80 20%, #4ade80 55%, #facc15 55%, #facc15 75%, #f87171 75%, #ef4444 100%);
        position: relative;
        margin: 20px 0 28px 0;
    }
    .acwrGaugePointer {
        position: absolute;
        top: -6px;
        width: 14px;
        height: 28px;
        background: #0f172a;
        border: 2px solid #ffffff;
        border-radius: 6px;
        transform: translateX(-50%);
        transition: left 0.3s ease-out;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .acwrLegendLabels {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        font-weight: 700;
        color: #94a3b8;
        margin-top: 6px;
    }

    /* Metrics Grid */
    .trainLoadStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 14px;
        margin-bottom: 24px;
    }
    .trainLoadStatBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .trainLoadStatVal {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin: 4px 0 2px 0;
    }
    .trainLoadStatLbl {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Table */
    .trainLoadTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        margin-top: 12px;
    }
    .trainLoadTable th {
        background: #f1f5f9;
        text-align: left;
        padding: 10px 14px;
        font-weight: 800;
        color: #334155;
        border-bottom: 2px solid #cbd5e1;
    }
    .trainLoadTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
    }
    .trainLoadTable tr:hover {
        background: #f8fafc;
    }

    /* Content prose */
    .trainLoadProse {
        color: #334155;
        line-height: 1.7;
        font-size: 14.5px;
    }
    .trainLoadProse h2 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 24px 0 10px 0;
    }
    .trainLoadProse h3 {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        margin: 18px 0 8px 0;
    }
    .trainLoadProse p {
        margin-bottom: 14px;
    }
    .trainLoadProse ul {
        margin: 0 0 16px 20px;
        padding: 0;
    }
    .trainLoadProse li {
        margin-bottom: 6px;
    }
</style>

<div class="trainLoadWrap">
    <div class="trainLoadHeader">
        <div class="trainLoadBadge">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 20V10M12 20V4M6 20v-6"/></svg>
            Applied Sports Science & Periodization
        </div>
        <h1 class="trainLoadTitle">Training Load Calculator</h1>
        <p class="trainLoadSub">Monitor Acute:Chronic Workload Ratio (ACWR), Session RPE (Foster method), training monotony, and strain to peak performance while preventing overtraining injuries.</p>
    </div>

    <div class="trainLoadCard">
        <!-- Tabs -->
        <div class="trainLoadTabs">
            <button type="button" class="trainLoadTabBtn active" id="tabModeWeekly" onclick="setMode('weekly')">Weekly ACWR & Foster sRPE</button>
            <button type="button" class="trainLoadTabBtn" id="tabModeSession" onclick="setMode('session')">Single Session RPE / TRIMP</button>
            <button type="button" class="trainLoadTabBtn" id="tabModeStrength" onclick="setMode('strength')">Strength Volume Tonnage</button>
        </div>

        <!-- WEEKLY ACWR & sRPE MODE -->
        <div id="sectionWeekly">
            <div style="background: #f8fafc; border-radius: 16px; padding: 20px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 8px;">
                    <span style="font-size: 13.5px; font-weight: 800; color: #0f172a;">Current Week Log (Duration &times; RPE 1-10)</span>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <label for="chronicBaseline" style="font-size: 12.5px; font-weight: 700; color: #64748b;">4-Week Chronic Baseline (AU/week):</label>
                        <input type="number" id="chronicBaseline" class="trainInput" value="2200" min="200" max="15000" step="50" style="width: 110px; padding: 6px 10px;" oninput="calcWeekly()">
                    </div>
                </div>

                <!-- 7 Day Inputs -->
                <div class="weekDaysGrid">
                    <div class="dayBox">
                        <div class="dayTitle">Mon</div>
                        <input type="number" id="dur_mon" class="daySubInput" value="60" placeholder="Min" title="Duration (mins)" oninput="calcWeekly()">
                        <select id="rpe_mon" class="daySubInput" title="Borg RPE (1-10)" onchange="calcWeekly()">
                            <option value="0">0 (Rest)</option>
                            <option value="3">3 (Mod)</option>
                            <option value="5">5 (Hard)</option>
                            <option value="7" selected>7 (V.Hard)</option>
                            <option value="9">9 (Near Max)</option>
                        </select>
                    </div>

                    <div class="dayBox">
                        <div class="dayTitle">Tue</div>
                        <input type="number" id="dur_tue" class="daySubInput" value="45" placeholder="Min" title="Duration (mins)" oninput="calcWeekly()">
                        <select id="rpe_tue" class="daySubInput" title="Borg RPE (1-10)" onchange="calcWeekly()">
                            <option value="0">0 (Rest)</option>
                            <option value="3">3 (Mod)</option>
                            <option value="5" selected>5 (Hard)</option>
                            <option value="7">7 (V.Hard)</option>
                            <option value="9">9 (Near Max)</option>
                        </select>
                    </div>

                    <div class="dayBox">
                        <div class="dayTitle">Wed</div>
                        <input type="number" id="dur_wed" class="daySubInput" value="60" placeholder="Min" title="Duration (mins)" oninput="calcWeekly()">
                        <select id="rpe_wed" class="daySubInput" title="Borg RPE (1-10)" onchange="calcWeekly()">
                            <option value="0">0 (Rest)</option>
                            <option value="3">3 (Mod)</option>
                            <option value="6">6 (Hard+)</option>
                            <option value="8" selected>8 (V.Hard)</option>
                            <option value="9">9 (Near Max)</option>
                        </select>
                    </div>

                    <div class="dayBox">
                        <div class="dayTitle">Thu</div>
                        <input type="number" id="dur_thu" class="daySubInput" value="30" placeholder="Min" title="Duration (mins)" oninput="calcWeekly()">
                        <select id="rpe_thu" class="daySubInput" title="Borg RPE (1-10)" onchange="calcWeekly()">
                            <option value="0">0 (Rest)</option>
                            <option value="3" selected>3 (Mod/Rec)</option>
                            <option value="5">5 (Hard)</option>
                            <option value="7">7 (V.Hard)</option>
                        </select>
                    </div>

                    <div class="dayBox">
                        <div class="dayTitle">Fri</div>
                        <input type="number" id="dur_fri" class="daySubInput" value="75" placeholder="Min" title="Duration (mins)" oninput="calcWeekly()">
                        <select id="rpe_fri" class="daySubInput" title="Borg RPE (1-10)" onchange="calcWeekly()">
                            <option value="0">0 (Rest)</option>
                            <option value="4">4 (Mod)</option>
                            <option value="7" selected>7 (V.Hard)</option>
                            <option value="9">9 (Near Max)</option>
                        </select>
                    </div>

                    <div class="dayBox">
                        <div class="dayTitle">Sat</div>
                        <input type="number" id="dur_sat" class="daySubInput" value="90" placeholder="Min" title="Duration (mins)" oninput="calcWeekly()">
                        <select id="rpe_sat" class="daySubInput" title="Borg RPE (1-10)" onchange="calcWeekly()">
                            <option value="0">0 (Rest)</option>
                            <option value="4">4 (Easy-Mod)</option>
                            <option value="6" selected>6 (Hard)</option>
                            <option value="8">8 (V.Hard)</option>
                        </select>
                    </div>

                    <div class="dayBox" style="background: #f1f5f9;">
                        <div class="dayTitle">Sun (Rest)</div>
                        <input type="number" id="dur_sun" class="daySubInput" value="0" placeholder="Min" title="Duration (mins)" oninput="calcWeekly()">
                        <select id="rpe_sun" class="daySubInput" title="Borg RPE (1-10)" onchange="calcWeekly()">
                            <option value="0" selected>0 (Rest)</option>
                            <option value="2">2 (Light Walk)</option>
                            <option value="4">4 (Mod)</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- SINGLE SESSION MODE (Hidden) -->
        <div id="sectionSession" class="trainLoadFormGrid" style="display: none;">
            <div class="trainField">
                <label for="singleDur">Session Duration (Minutes)</label>
                <input type="number" id="singleDur" class="trainInput" value="60" min="5" max="600" oninput="calcSingle()">
            </div>

            <div class="trainField">
                <label for="singleRpe">Session RPE (Borg CR-10 Scale)</label>
                <select id="singleRpe" class="trainSelect" onchange="calcSingle()">
                    <option value="1">1 - Very Light / Recovery</option>
                    <option value="2">2 - Light Effort</option>
                    <option value="3">3 - Moderate Effort (Z2 Aerobic)</option>
                    <option value="4">4 - Somewhat Hard</option>
                    <option value="5">5 - Hard (Tempo pace)</option>
                    <option value="6">6 - Hard+ Effort</option>
                    <option value="7" selected>7 - Very Hard (Vigorous / Intervals)</option>
                    <option value="8">8 - Very Hard (Threshold struggle)</option>
                    <option value="9">9 - Extremely Hard (Near maximum)</option>
                    <option value="10">10 - Maximum Effort (Exhaustion)</option>
                </select>
            </div>

            <div class="trainField">
                <label for="singleAvgHr">Average Heart Rate (bpm - Optional)</label>
                <input type="number" id="singleAvgHr" class="trainInput" value="148" min="60" max="220" oninput="calcSingle()">
            </div>

            <div class="trainField">
                <label for="singleMaxHr">Max Heart Rate (bpm - Optional)</label>
                <input type="number" id="singleMaxHr" class="trainInput" value="185" min="100" max="230" oninput="calcSingle()">
            </div>
        </div>

        <!-- STRENGTH TONNAGE MODE (Hidden) -->
        <div id="sectionStrength" class="trainLoadFormGrid" style="display: none;">
            <div class="trainField">
                <label for="tonSets">Total Number of Sets</label>
                <input type="number" id="tonSets" class="trainInput" value="18" min="1" max="100" oninput="calcStrengthTonnage()">
            </div>

            <div class="trainField">
                <label for="tonReps">Average Reps per Set</label>
                <input type="number" id="tonReps" class="trainInput" value="8" min="1" max="50" oninput="calcStrengthTonnage()">
            </div>

            <div class="trainField">
                <label for="tonWeight">Average Weight per Rep (kg or lbs)</label>
                <input type="number" id="tonWeight" class="trainInput" value="80" min="1" max="500" oninput="calcStrengthTonnage()">
            </div>

            <div class="trainField">
                <label for="tonRir">Average RIR (Reps in Reserve)</label>
                <select id="tonRir" class="trainSelect" onchange="calcStrengthTonnage()">
                    <option value="0">0 RIR (Trained to Failure)</option>
                    <option value="1">1 RIR (1 Rep in Reserve)</option>
                    <option value="2" selected>2 RIR (Solid Hypertrophy Buffer)</option>
                    <option value="3">3 RIR (Moderate Effort)</option>
                    <option value="4">4+ RIR (Submaximal Technique)</option>
                </select>
            </div>
        </div>

        <!-- Result Overview Banner -->
        
        <!-- Primary Action Button Bar -->
        <div style="display: flex; gap: 12px; margin-top: 18px; margin-bottom: 24px; flex-wrap: wrap;">
            <button type="button" id="btnSubmitTool_8446959a" style="flex: 1; min-width: 200px; display: inline-flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 28px; background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: #ffffff; font-size: 15px; font-weight: 800; border: none; border-radius: 12px; cursor: pointer; box-shadow: 0 4px 14px rgba(2, 132, 199, 0.25); transition: transform 0.15s, box-shadow 0.15s;">
                <i class="fas fa-heart-pulse"></i> Calculate Training Load
            </button>
            <button type="button" id="btnResetTool_8446959a" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 14px 20px; background: #f1f5f9; color: #475569; font-size: 14px; font-weight: 700; border: 1px solid #cbd5e1; border-radius: 12px; cursor: pointer; transition: background 0.15s;">
                <i class="fas fa-rotate-left"></i> Reset
            </button>
        </div>
        <div class="trainLoadHeroCard">
            <div style="display: flex; justify-content: space-between; align-items: baseline; flex-wrap: wrap; gap: 10px;">
                <div>
                    <span style="font-size: 13px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em;" id="heroMetricTitle">Acute:Chronic Workload Ratio (ACWR)</span>
                    <div class="resLoadBig" id="resAcwrBig">1.11</div>
                    <div style="font-size: 14px; color: #cbd5e1;" id="resAcwrSubtitle">Optimal Training Sweet Spot (Low Injury Risk)</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 13px; color: #94a3b8; font-weight: 700;">Total Weekly Load</div>
                    <div style="font-size: 26px; font-weight: 800; color: #f472b6;" id="resAcuteLoad">2,445 AU</div>
                    <div style="font-size: 12px; color: #94a3b8;" id="resChronicSub">Chronic Baseline: 2,200 AU</div>
                </div>
            </div>

            <!-- ACWR Gauge Bar (Visible in weekly mode) -->
            <div id="gaugeContainer" style="margin-top: 14px;">
                <div class="acwrGaugeTrack">
                    <div class="acwrGaugePointer" id="acwrPointer" style="left: 45%;"></div>
                </div>
                <div class="acwrLegendLabels">
                    <span>Under (&lt;0.8)</span>
                    <span style="color: #4ade80;">Sweet Spot (0.8 - 1.3)</span>
                    <span style="color: #facc15;">Danger (1.3 - 1.5)</span>
                    <span style="color: #f87171;">Critical Risk (&gt;1.5)</span>
                </div>
            </div>
        </div>

        <!-- Training Metrics Grid -->
        <div class="trainLoadStatsGrid">
            <div class="trainLoadStatBox">
                <div class="trainLoadStatLbl">Training Monotony</div>
                <div class="trainLoadStatVal" style="color: #059669;" id="resMonotony">1.42</div>
                <div style="font-size: 11.5px; color: #64748b;" id="resMonotonySub">Healthy day-to-day variance (&lt;2.0)</div>
            </div>
            <div class="trainLoadStatBox">
                <div class="trainLoadStatLbl">Training Strain</div>
                <div class="trainLoadStatVal" style="color: #0284c7;" id="resStrain">3,471</div>
                <div style="font-size: 11.5px; color: #64748b;">Load &times; Monotony</div>
            </div>
            <div class="trainLoadStatBox">
                <div class="trainLoadStatLbl">Total Active Volume</div>
                <div class="trainLoadStatVal" style="color: #f59e0b;" id="resTotalMinutes">360 min</div>
                <div style="font-size: 11.5px; color: #64748b;">6h 00m total training</div>
            </div>
            <div class="trainLoadStatBox">
                <div class="trainLoadStatLbl">Recommended Recovery</div>
                <div class="trainLoadStatVal" style="color: #8b5cf6;" id="resRecovery">Optimal</div>
                <div style="font-size: 11.5px; color: #64748b;">Ready for progressive overload</div>
            </div>
        </div>

        <!-- ACWR Zone Reference Table -->
        <h3 style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 24px 0 10px 0;">Tim Gabbett ACWR Risk Index</h3>
        <div style="overflow-x: auto;">
            <table class="trainLoadTable">
                <thead>
                    <tr>
                        <th>ACWR Range</th>
                        <th>Workload Classification</th>
                        <th>Injury Risk Level</th>
                        <th>Recommended Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>&lt; 0.80</strong></td>
                        <td><span style="background: #e0f2fe; color: #0369a1; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px;">Under-Training</span></td>
                        <td>Low short-term, but elevated when ramping up</td>
                        <td>Gradually progress training load (+10% per week)</td>
                    </tr>
                    <tr style="background: #f0fdf4;">
                        <td><strong>0.80 – 1.30</strong></td>
                        <td><span style="background: #dcfce7; color: #15803d; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px;">Optimal "Sweet Spot"</span></td>
                        <td><strong>Lowest relative injury risk</strong></td>
                        <td>Maintain current training progression & recovery</td>
                    </tr>
                    <tr>
                        <td><strong>1.30 – 1.49</strong></td>
                        <td><span style="background: #fef3c7; color: #b45309; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px;">Overreaching / Danger</span></td>
                        <td>Elevated risk (1.5x - 2x normal risk)</td>
                        <td>Monitor soreness, consider light deload next session</td>
                    </tr>
                    <tr>
                        <td><strong>&ge; 1.50</strong></td>
                        <td><span style="background: #fee2e2; color: #dc2626; padding: 3px 8px; border-radius: 6px; font-weight: 700; font-size: 11.5px;">Injury Spike Zone</span></td>
                        <td><strong>Critical risk (2x to 4x injury spike)</strong></td>
                        <td>Immediate reduction in acute volume / active recovery</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Educational Content & SEO Sections -->
    <div class="trainLoadCard trainLoadProse">
        <h2>The Science of Training Load: ACWR, Foster sRPE, and Injury Prevention</h2>
        <p>Training load quantification is the gold standard method used by professional sports teams, Olympic training centers, and strength coaches worldwide to optimize physical adaptation while minimizing soft-tissue injury risk and systemic overtraining.</p>

        <h3>1. The Acute:Chronic Workload Ratio (ACWR)</h3>
        <p>Pioneered by Dr. Tim Gabbett, the <strong>Acute:Chronic Workload Ratio (ACWR)</strong> models the relationship between <em>Fatigue</em> (the acute workload you completed in the past 7 days) and <em>Fitness</em> (the chronic workload you have adapted to over the past 28 days):</p>
        <div style="background: #f1f5f9; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 14px; margin-bottom: 16px;">
            ACWR = Acute Workload (7-day Average) / Chronic Workload (28-day Average)
        </div>
        <p>Keeping your ACWR between <strong>0.80 and 1.30</strong> creates the physiological "Sweet Spot" where performance gains occur with minimal injury risk. Ramping acute load above 1.50 triggers an exponential increase in muscle strains, tendinopathy, and ligament sprains.</p>

        <h3>2. The Foster Session RPE (sRPE) Method</h3>
        <p>Carl Foster's session-RPE method calculates internal training load in Arbitrary Units (AU):</p>
        <div style="background: #f1f5f9; padding: 14px 18px; border-radius: 10px; font-family: monospace; font-size: 14px; margin-bottom: 16px;">
            Session Training Load (AU) = Session Duration (minutes) &times; Borg CR-10 RPE (1 to 10)
        </div>
        <p>For example, a 60-minute vigorous lifting or interval workout rated at an RPE of 7 equals <strong>420 AU</strong>.</p>

        <h3>3. Training Monotony and Strain</h3>
        <ul>
            <li><strong>Monotony:</strong> Defined as $\text{Mean Daily Load} / \text{Standard Deviation of Daily Load}$. Monotony scores above <strong>2.0</strong> indicate a lack of day-to-day training variability, which strongly correlates with illness and overtraining syndrome.</li>
            <li><strong>Strain:</strong> Calculated as $\text{Weekly Load} \times \text{Monotony}$. High strain occurs when intense training is maintained day after day without adequate easy/rest days.</li>
        </ul>
    </div>
</div>

<script>
    let currentMode = 'weekly'; // 'weekly', 'session', 'strength'

    function setMode(mode) {
        currentMode = mode;
        document.getElementById('tabModeWeekly').classList.toggle('active', mode === 'weekly');
        document.getElementById('tabModeSession').classList.toggle('active', mode === 'session');
        document.getElementById('tabModeStrength').classList.toggle('active', mode === 'strength');

        document.getElementById('sectionWeekly').style.display = mode === 'weekly' ? 'block' : 'none';
        document.getElementById('sectionSession').style.display = mode === 'session' ? 'grid' : 'none';
        document.getElementById('sectionStrength').style.display = mode === 'strength' ? 'grid' : 'none';

        const gauge = document.getElementById('gaugeContainer');
        if (mode === 'weekly') {
            gauge.style.display = 'block';
            document.getElementById('heroMetricTitle').textContent = 'Acute:Chronic Workload Ratio (ACWR)';
            calcWeekly();
        } else if (mode === 'session') {
            gauge.style.display = 'none';
            document.getElementById('heroMetricTitle').textContent = 'Session Training Impulse (sRPE)';
            calcSingle();
        } else if (mode === 'strength') {
            gauge.style.display = 'none';
            document.getElementById('heroMetricTitle').textContent = 'Strength Tonnage & Volume Load';
            calcStrengthTonnage();
        }
    }

    function calcWeekly() {
        const days = ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'];
        let dailyLoads = [];
        let totalMinutes = 0;
        let totalAcuteLoad = 0;

        days.forEach(d => {
            const dur = parseFloat(document.getElementById(`dur_${d}`).value) || 0;
            const rpe = parseFloat(document.getElementById(`rpe_${d}`).value) || 0;
            const load = dur * rpe;
            dailyLoads.push(load);
            totalMinutes += dur;
            totalAcuteLoad += load;
        });

        const chronicWeekly = parseFloat(document.getElementById('chronicBaseline').value) || 2200;
        const acwr = (totalAcuteLoad / chronicWeekly).toFixed(2);

        // Calculate Monotony: Mean / Standard Deviation
        const meanDaily = totalAcuteLoad / 7;
        const variance = dailyLoads.reduce((sum, val) => sum + Math.pow(val - meanDaily, 2), 0) / 7;
        const stdDev = Math.sqrt(variance);
        const monotony = stdDev > 0 ? (meanDaily / stdDev).toFixed(2) : '1.00';
        const strain = Math.round(totalAcuteLoad * parseFloat(monotony));

        // Gauge Position (0 to 2.0 mapped to 0% to 100%)
        const gaugePct = Math.min(100, Math.max(0, (parseFloat(acwr) / 2.0) * 100));
        document.getElementById('acwrPointer').style.left = `${gaugePct}%`;

        // Classification
        let subText = 'Optimal Training Sweet Spot (Low Injury Risk)';
        let recText = 'Optimal Progression';
        if (acwr < 0.80) {
            subText = 'Under-Training (Fitness Decay / Ramp Hazard)';
            recText = 'Gradually Increase';
        } else if (acwr >= 0.80 && acwr <= 1.30) {
            subText = 'Optimal Training Sweet Spot (Lowest Injury Risk)';
            recText = 'Optimal';
        } else if (acwr > 1.30 && acwr < 1.50) {
            subText = 'Danger Zone: Elevated Soft-Tissue Injury Risk';
            recText = 'Monitor Fatigue';
        } else {
            subText = 'Critical Spike Zone: 2x-4x Increased Injury Risk!';
            recText = 'Deload / Rest';
        }

        // Update UI
        document.getElementById('resAcwrBig').textContent = acwr;
        document.getElementById('resAcwrSubtitle').textContent = subText;
        document.getElementById('resAcuteLoad').textContent = `${totalAcuteLoad.toLocaleString()} AU`;
        document.getElementById('resChronicSub').textContent = `Chronic Baseline: ${chronicWeekly.toLocaleString()} AU`;

        document.getElementById('resMonotony').textContent = monotony;
        document.getElementById('resMonotonySub').textContent = parseFloat(monotony) > 2.0 ? 'High monotony (>2.0, illness risk)' : 'Healthy variability (<2.0)';
        document.getElementById('resStrain').textContent = strain.toLocaleString();
        document.getElementById('resTotalMinutes').textContent = `${totalMinutes} min`;
        document.getElementById('resRecovery').textContent = recText;
    }

    function calcSingle() {
        const dur = parseFloat(document.getElementById('singleDur').value) || 60;
        const rpe = parseFloat(document.getElementById('singleRpe').value) || 7;
        const avgHr = parseFloat(document.getElementById('singleAvgHr').value) || 148;
        const maxHr = parseFloat(document.getElementById('singleMaxHr').value) || 185;

        const sessionLoadAU = Math.round(dur * rpe);

        // Banister TRIMP estimation: Dur * DeltaHR * 0.64 * exp(1.92 * DeltaHR)
        const deltaHr = Math.max(0.3, Math.min(1.0, (avgHr - 60) / (maxHr - 60)));
        const trimp = Math.round(dur * deltaHr * 0.64 * Math.exp(1.92 * deltaHr));

        let recoveryHours = '24 Hours';
        if (sessionLoadAU < 200) recoveryHours = '12 - 18 Hours';
        else if (sessionLoadAU < 400) recoveryHours = '24 Hours';
        else if (sessionLoadAU < 600) recoveryHours = '36 - 48 Hours';
        else recoveryHours = '48 - 72 Hours';

        document.getElementById('resAcwrBig').textContent = `${sessionLoadAU} AU`;
        document.getElementById('resAcwrSubtitle').textContent = `Single Session Foster RPE Score (${dur}m @ RPE ${rpe})`;
        document.getElementById('resAcuteLoad').textContent = `TRIMP: ${trimp}`;
        document.getElementById('resChronicSub').textContent = `Avg HR: ${avgHr} bpm (${Math.round(deltaHr*100)}% HRR)`;

        document.getElementById('resMonotony').textContent = `${(sessionLoadAU / 60).toFixed(1)} AU/m`;
        document.getElementById('resMonotonySub').textContent = 'Workload density rate';
        document.getElementById('resStrain').textContent = `${trimp} pts`;
        document.getElementById('resTotalMinutes').textContent = `${dur} min`;
        document.getElementById('resRecovery').textContent = recoveryHours;
    }

    function calcStrengthTonnage() {
        const sets = parseInt(document.getElementById('tonSets').value) || 18;
        const reps = parseInt(document.getElementById('tonReps').value) || 8;
        const weight = parseFloat(document.getElementById('tonWeight').value) || 80;
        const rir = parseInt(document.getElementById('tonRir').value) || 2;

        const totalReps = sets * reps;
        const tonnage = Math.round(totalReps * weight);

        document.getElementById('resAcwrBig').textContent = `${tonnage.toLocaleString()}`;
        document.getElementById('resAcwrSubtitle').textContent = `Total Session Tonnage (${totalReps} total reps &times; ${weight} load)`;
        document.getElementById('resAcuteLoad').textContent = `${sets} Sets`;
        document.getElementById('resChronicSub').textContent = `Avg ${reps} reps @ ${rir} RIR`;

        document.getElementById('resMonotony').textContent = `${Math.round(tonnage / sets)} / set`;
        document.getElementById('resMonotonySub').textContent = 'Average volume load per set';
        document.getElementById('resStrain').textContent = `${totalReps} Reps`;
        document.getElementById('resTotalMinutes').textContent = `~${sets * 3} min`;
        document.getElementById('resRecovery').textContent = rir <= 1 ? '48 - 72 Hours' : '24 - 48 Hours';
    }

    document.addEventListener('DOMContentLoaded', () => {
        calcWeekly();
    
    const btnSubmit = document.getElementById('btnSubmitTool_8446959a');
    if (btnSubmit) {
        btnSubmit.addEventListener('click', function() {
            calcWeekly();
        });
    }
    const btnReset = document.getElementById('btnResetTool_8446959a');
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(i => { if (i.defaultValue !== undefined && i.type !== 'submit' && i.type !== 'button') i.value = i.defaultValue; });
            calcWeekly();
        });
    }
});
</script>
@endsection