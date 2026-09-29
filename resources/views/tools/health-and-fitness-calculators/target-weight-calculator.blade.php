@extends('layouts.app', [
    'title' => 'Target Weight Calculator - Ideal Body Weight, Timeline & Calories',
    'description' => 'Calculate your target goal weight, estimated completion timeline, and daily calorie deficit using BMI methods, Devine formulas, and healthy weight loss rates.',
    'platforms' => $platforms
])

@section('content')
<style>
    .twCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .twCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .twCalcBadges {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }
    .twCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(99, 102, 241, 0.15) 0%, rgba(79, 70, 229, 0.15) 100%);
        color: #4f46e5;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
    }
    .twCalcBadgeDate {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    .twCalcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .twCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 720px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .twCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .twTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 20px;
    }
    .twTabBtn {
        background: none;
        border: none;
        padding: 8px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .twTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .twTabBtn.active {
        background: #4f46e5;
        color: #ffffff;
    }

    /* Preset Target Helpers Bar */
    .twHelperBar {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .twHelperTitle {
        font-size: 12.5px;
        font-weight: 800;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .twHelperBtn {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #4f46e5;
        cursor: pointer;
        transition: all 0.15s;
    }
    .twHelperBtn:hover {
        background: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
    }

    /* Form Grid */
    .twGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }
    .twField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .twField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .twInput {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        font-size: 14.5px;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        box-sizing: border-box;
    }
    .twInput:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Banner Output */
    .twResBanner {
        background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .twResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #a5b4fc;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .twResValue {
        font-size: 40px;
        font-weight: 900;
        color: #818cf8;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .twResNote {
        font-size: 14px;
        color: #cbd5e1;
    }

    /* Stats Grid */
    .twStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .twStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .twStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .twStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Timeline Table */
    .twTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .twTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .twTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .twTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Editorial & Methods Section */
    .twContentSection {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .twContentSection h2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 28px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .twContentSection h2:first-of-type {
        margin-top: 0;
    }
    .twContentSection h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 20px;
        margin-bottom: 10px;
    }
    .twFormulaBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #4f46e5;
        border-radius: 12px;
        padding: 18px 22px;
        margin: 18px 0;
    }
    .twFormulaMath {
        font-size: 18px;
        font-weight: 700;
        color: #3730a3;
        margin: 8px 0;
        font-family: 'Cambria Math', Georgia, serif;
    }

    /* FAQ */
    .twFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .twFaqItem:last-child {
        border-bottom: none;
    }
    .twFaqQuestion {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
        cursor: pointer;
    }
    .twFaqAnswer {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
    }
</style>

<div class="twCalcWrap">
    <div class="twCalcHeader">
        <div class="twCalcBadges">
            <span class="twCalcBadge"><i class="fas fa-crosshairs"></i> Goal Weight &amp; Calorie Deficit Engine</span>
            <span class="twCalcBadge twCalcBadgeDate"><i class="fas fa-clock"></i> Updated September 2026</span>
        </div>
        <h1 class="twCalcTitle">Target Weight Calculator</h1>
        <p class="twCalcSub">Calculate your target goal weight, estimated completion timeline, and daily calorie deficit using BMI methods, Devine formulas, and healthy weight loss rates.</p>
    </div>

    <div class="twCalcCard">
        <!-- Units Tabs -->
        <div class="twTabs">
            <button type="button" class="twTabBtn active" id="tabTwMetric"><i class="fas fa-ruler"></i> Metric (cm, kg)</button>
            <button type="button" class="twTabBtn" id="tabTwImperial"><i class="fas fa-weight-scale"></i> US Customary (ft, in, lbs)</button>
        </div>

        <!-- Quick Goal Presets / Helper Bar -->
        <div class="twHelperBar">
            <span class="twHelperTitle"><i class="fas fa-wand-magic-sparkles" style="color: #4f46e5;"></i> Set Target Presets:</span>
            <button type="button" class="twHelperBtn" id="btnPresetBmi22">Normal BMI 22.0 (WHO Ideal)</button>
            <button type="button" class="twHelperBtn" id="btnPresetDevine">Devine Medical IBW</button>
            <button type="button" class="twHelperBtn" id="btnPresetLoss5Pct">-5% Body Weight Goal</button>
            <button type="button" class="twHelperBtn" id="btnPresetLoss10Pct">-10% Clinical Milestone</button>
        </div>

        <!-- Form Inputs -->
        <div class="twGrid">
            <div class="twField">
                <label for="twSex"><i class="fas fa-venus-mars" style="color: #6366f1;"></i> Biological Sex:</label>
                <select id="twSex" class="twInput">
                    <option value="male" selected>Male</option>
                    <option value="female">Female</option>
                </select>
            </div>

            <div class="twField">
                <label for="twAge"><i class="fas fa-cake-candles" style="color: #f59e0b;"></i> Age (Years):</label>
                <input type="number" id="twAge" class="twInput" value="28" min="10" max="110">
            </div>

            <!-- Metric -->
            <div class="twField" id="boxTwMetricHeight">
                <label for="twHeightCm"><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (cm):</label>
                <input type="number" id="twHeightCm" class="twInput" value="175" min="80" max="250" step="0.1">
            </div>

            <div class="twField" id="boxTwMetricCurrentWeight">
                <label for="twWeightKg"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (kg):</label>
                <input type="number" id="twWeightKg" class="twInput" value="82" min="20" max="300" step="0.1">
            </div>

            <div class="twField" id="boxTwMetricTargetWeight">
                <label for="twTargetKg"><i class="fas fa-bullseye" style="color: #ef4444;"></i> Target Goal Weight (kg):</label>
                <input type="number" id="twTargetKg" class="twInput" value="72" min="20" max="300" step="0.1">
            </div>

            <!-- Imperial -->
            <div class="twField" id="boxTwImpHeight" style="display: none;">
                <label><i class="fas fa-arrows-up-down" style="color: #10b981;"></i> Height (Feet &amp; Inches):</label>
                <div style="display: flex; gap: 8px;">
                    <input type="number" id="twHeightFt" class="twInput" value="5" min="2" max="8" style="flex: 1;" placeholder="ft">
                    <input type="number" id="twHeightIn" class="twInput" value="9" min="0" max="11.9" step="0.1" style="flex: 1;" placeholder="in">
                </div>
            </div>

            <div class="twField" id="boxTwImpCurrentWeight" style="display: none;">
                <label for="twWeightLbs"><i class="fas fa-weight-hanging" style="color: #3b82f6;"></i> Current Weight (lbs):</label>
                <input type="number" id="twWeightLbs" class="twInput" value="180" min="40" max="700" step="0.1">
            </div>

            <div class="twField" id="boxTwImpTargetWeight" style="display: none;">
                <label for="twTargetLbs"><i class="fas fa-bullseye" style="color: #ef4444;"></i> Target Goal Weight (lbs):</label>
                <input type="number" id="twTargetLbs" class="twInput" value="158" min="40" max="700" step="0.1">
            </div>

            <div class="twField" style="grid-column: 1 / -1;">
                <label for="twActivity"><i class="fas fa-person-running" style="color: #ef4444;"></i> Physical Activity Level:</label>
                <select id="twActivity" class="twInput">
                    <option value="1.2">Sedentary (Little or no exercise, desk work)</option>
                    <option value="1.375" selected>Lightly Active (Light exercise / workouts 1-3 days/week)</option>
                    <option value="1.55">Moderately Active (Moderate workouts 3-5 days/week)</option>
                    <option value="1.725">Very Active (Hard training / athletic sports 6-7 days/week)</option>
                    <option value="1.9">Extra Active (Heavy physical training or manual labor)</option>
                </select>
            </div>
        </div>

        <!-- Banner Result -->
        <div class="twResBanner">
            <div class="twResTag">Estimated Completion Timeline</div>
            <div class="twResValue" id="twResWeeks">22 Weeks</div>
            <div class="twResNote" id="twResSummary">Target Weight: 72.0 kg (-10.0 kg) • Recommended pace of ~0.45 kg/wk</div>
        </div>

        <!-- Metrics Grid -->
        <div class="twStatsGrid">
            <div class="twStatCard">
                <div class="twStatTitle"><i class="fas fa-scale-unbalanced"></i> Total Weight Change</div>
                <div class="twStatVal" id="twStatDelta" style="color: #10b981;">-10.0 kg</div>
            </div>
            <div class="twStatCard">
                <div class="twStatTitle"><i class="fas fa-fire"></i> Daily Calorie Budget</div>
                <div class="twStatVal" id="twStatCal" style="color: #4f46e5;">1,950 kcal</div>
            </div>
            <div class="twStatCard">
                <div class="twStatTitle"><i class="fas fa-chart-line"></i> Target BMI</div>
                <div class="twStatVal" id="twStatTargetBmi" style="color: #10b981;">23.5 kg/m²</div>
            </div>
            <div class="twStatCard">
                <div class="twStatTitle"><i class="fas fa-calendar-check"></i> Target Date</div>
                <div class="twStatVal" id="twStatDate">In 5 Months</div>
            </div>
        </div>

        <!-- Timeline Rates Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-person-walking" style="color: #4f46e5;"></i> Projected Timelines by Progress Speed</h3>
        <div class="twTableWrap">
            <table class="twTable">
                <thead>
                    <tr>
                        <th>Pace Strategy</th>
                        <th>Weekly Rate</th>
                        <th>Estimated Time</th>
                        <th>Daily Calories</th>
                        <th>Deficit / Surplus</th>
                    </tr>
                </thead>
                <tbody id="twTimelineBody">
                </tbody>
            </table>
        </div>

        <!-- Related Health & Fitness Tools -->
        <div style="margin-top: 24px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
            <h4 style="margin: 0 0 10px; font-size: 15px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-calculator" style="color: #4f46e5;"></i> Explore Related Health &amp; Weight Management Calculators
            </h4>
            <p style="margin: 0 0 12px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
                Track your body composition, clinical weight change percentage, and calorie targets:
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="/weight-loss-percentage-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #059669; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-percent"></i> Weight Loss Percentage Calculator
                </a>
                <a href="/weight-loss-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #dc2626; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-fire"></i> Weight Loss Calorie Calculator
                </a>
                <a href="/bmi-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #2563eb; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-heart-pulse"></i> BMI Calculator
                </a>
                <a href="/tdee-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #0284c7; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-gauge-high"></i> TDEE Calculator
                </a>
                <a href="/body-fat-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #c026d3; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-child"></i> Body Fat Calculator
                </a>
            </div>
        </div>
    </div>

    <!-- Educational & Methods Section -->
    <div class="twContentSection">
        <h2><i class="fas fa-book-medical" style="color: #4f46e5;"></i> Methods to Determine Your Target Weight</h2>
        <p>
            Establishing an optimal target weight involves balancing metabolic health, cardiovascular risk reduction, and athletic body composition. Clinical practitioners utilize three primary scientific methods:
        </p>

        <h3>1. BMI-Based Target Weight Method</h3>
        <p>
            The World Health Organization (WHO) defines a healthy adult Body Mass Index (BMI) range between <strong>18.5 and 24.9 kg/m²</strong>. The optimal physiological and longevity midpoint sits between <strong>21.7 and 22.5 kg/m²</strong>.
        </p>
        <div class="twFormulaBox">
            <strong>BMI-Based Target Weight Equation:</strong>
            <div class="twFormulaMath">
                Target Weight (kg) = Target BMI × (Height in meters)²
            </div>
            <p style="margin: 6px 0 0 0; font-size: 13px; color: #64748b;">
                Example: For an individual 1.75 m tall aiming for a healthy BMI of 22.0: Target Weight = 22.0 × (1.75)² = <strong>67.4 kg (148.6 lbs)</strong>.
            </p>
        </div>

        <h3>2. Clinical Ideal Body Weight (IBW) Formulas</h3>
        <p>
            Standardized clinical formulas calculate ideal baseline weight based on biological sex and height above 5 feet (60 inches / 152.4 cm):
        </p>
        <div class="twFormulaBox">
            <strong>Devine Formula (Standard Clinical Benchmark - 1974):</strong>
            <div class="twFormulaMath">
                Men: IBW (kg) = 50.0 + 2.3 × (Height in inches - 60)<br>
                Women: IBW (kg) = 45.5 + 2.3 × (Height in inches - 60)
            </div>
        </div>
        <div class="twFormulaBox">
            <strong>Hamwi Formula (Traditional Clinical Rule - 1964):</strong>
            <div class="twFormulaMath">
                Men: IBW (lbs) = 106 + 6 × (Height in inches - 60)<br>
                Women: IBW (lbs) = 100 + 5 × (Height in inches - 60)
            </div>
        </div>

        <h3>3. Lean Body Mass &amp; Body Fat Goal Method</h3>
        <p>
            For athletes and resistance-trained individuals with higher muscle mass, target weight is best calculated from Lean Body Mass (LBM) to avoid unrealistic or unhealthy low weight targets:
        </p>
        <div class="twFormulaBox">
            <strong>Target Weight from Body Fat Goal:</strong>
            <div class="twFormulaMath">
                Target Weight = Current Lean Body Mass / (1 - (Target Body Fat % / 100))
            </div>
        </div>

        <h2><i class="fas fa-table" style="color: #4f46e5;"></i> Target &amp; Ideal Weight Reference Table</h2>
        <div class="twTableWrap">
            <table class="twTable">
                <thead>
                    <tr>
                        <th>Height</th>
                        <th>Healthy BMI Range (18.5 – 24.9)</th>
                        <th>Devine Ideal (Male)</th>
                        <th>Devine Ideal (Female)</th>
                        <th>Hamwi Ideal (Male / Female)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>5'2" (157 cm)</strong></td>
                        <td>101 – 136 lbs (46 – 62 kg)</td>
                        <td>120 lbs (54.6 kg)</td>
                        <td>110 lbs (50.1 kg)</td>
                        <td>118 lbs / 110 lbs</td>
                    </tr>
                    <tr>
                        <td><strong>5'4" (163 cm)</strong></td>
                        <td>108 – 145 lbs (49 – 66 kg)</td>
                        <td>130 lbs (59.2 kg)</td>
                        <td>120 lbs (54.7 kg)</td>
                        <td>130 lbs / 120 lbs</td>
                    </tr>
                    <tr>
                        <td><strong>5'6" (168 cm)</strong></td>
                        <td>115 – 154 lbs (52 – 70 kg)</td>
                        <td>140 lbs (63.8 kg)</td>
                        <td>130 lbs (59.3 kg)</td>
                        <td>142 lbs / 130 lbs</td>
                    </tr>
                    <tr>
                        <td><strong>5'8" (173 cm)</strong></td>
                        <td>122 – 164 lbs (55 – 74 kg)</td>
                        <td>151 lbs (68.4 kg)</td>
                        <td>141 lbs (63.9 kg)</td>
                        <td>154 lbs / 140 lbs</td>
                    </tr>
                    <tr>
                        <td><strong>5'10" (178 cm)</strong></td>
                        <td>129 – 174 lbs (59 – 79 kg)</td>
                        <td>161 lbs (73.0 kg)</td>
                        <td>151 lbs (68.5 kg)</td>
                        <td>166 lbs / 150 lbs</td>
                    </tr>
                    <tr>
                        <td><strong>6'0" (183 cm)</strong></td>
                        <td>136 – 184 lbs (62 – 83 kg)</td>
                        <td>171 lbs (77.6 kg)</td>
                        <td>161 lbs (73.1 kg)</td>
                        <td>178 lbs / 160 lbs</td>
                    </tr>
                    <tr>
                        <td><strong>6'2" (188 cm)</strong></td>
                        <td>144 – 194 lbs (65 – 88 kg)</td>
                        <td>181 lbs (82.2 kg)</td>
                        <td>171 lbs (77.7 kg)</td>
                        <td>190 lbs / 170 lbs</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2><i class="fas fa-circle-question" style="color: #4f46e5;"></i> Frequently Asked Questions</h2>

        <div class="twFaqItem">
            <div class="twFaqQuestion">How do I choose a realistic and healthy target weight?</div>
            <div class="twFaqAnswer">
                Start by calculating your healthy BMI range (18.5 to 24.9 kg/m²) for your height. If you are significantly above this range, set an initial interim goal of losing <strong>5% to 10% of your starting body weight</strong>. Clinical trials prove that a 5–10% reduction delivers major cardiovascular, glycemic, and metabolic benefits without the burnout of extreme dieting.
            </div>
        </div>

        <div class="twFaqItem">
            <div class="twFaqQuestion">What is the formula for calculating target weight from BMI?</div>
            <div class="twFaqAnswer">
                Multiply your desired target BMI by your height in meters squared: Target Weight (kg) = Target BMI × (Height in m)². To convert height in inches to meters, multiply inches by 0.0254. For example, for a 5'10" individual (1.778 m) aiming for a BMI of 23.0: 23.0 × (1.778)² = 72.7 kg (160.3 lbs).
            </div>
        </div>

        <div class="twFaqItem">
            <div class="twFaqQuestion">What is the difference between BMI-based target weight and the Devine/Hamwi Ideal Body Weight (IBW) formulas?</div>
            <div class="twFaqAnswer">
                BMI provides a broad population-level healthy weight range (18.5 to 24.9), whereas the Devine and Hamwi formulas provide a single specific weight estimate traditionally used in clinical medicine for drug dosing and ventilator tidal volume calculations. The Devine formula generally corresponds to a BMI of approximately 22.0 to 22.5.
            </div>
        </div>

        <div class="twFaqItem">
            <div class="twFaqQuestion">How long will it take to reach my target goal weight?</div>
            <div class="twFaqAnswer">
                Timeline depends on the size of your daily caloric deficit. At a standard moderate pace of 1.0 lb (0.45 kg) per week (a daily deficit of 500 kcal), losing 20 lbs takes approximately 20 weeks (about 4.5 to 5 months).
            </div>
        </div>

        <div class="twFaqItem">
            <div class="twFaqQuestion">How many calories should I eat per day to reach my target weight?</div>
            <div class="twFaqAnswer">
                First, calculate your Total Daily Energy Expenditure (TDEE). To lose weight sustainably, subtract <strong>500 kcal per day</strong> (approx. 1 lb/week loss) or 250 kcal/day (0.5 lb/week loss) from your maintenance calories. Women should generally not consume below 1,200 kcal/day and men not below 1,500 kcal/day without medical supervision.
            </div>
        </div>

        <div class="twFaqItem">
            <div class="twFaqQuestion">What is a safe and sustainable rate of weight loss per week?</div>
            <div class="twFaqAnswer">
                Health authorities (CDC, NIH, WHO) recommend losing <strong>1 to 2 pounds (0.45 to 0.90 kg) per week</strong> (or roughly 0.5% to 1.0% of total body weight per week). Faster rates often lead to loss of lean muscle mass, metabolic slowdown, and higher rates of weight regain.
            </div>
        </div>
    </div>
</div>

<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@graph' => [
    [
      '@type' => 'SoftwareApplication',
      'name' => 'Target Weight Calculator',
      'operatingSystem' => 'All',
      'applicationCategory' => 'HealthApplication',
      'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
      ],
      'featureList' => [
        'Target weight timeline & completion date estimation',
        'BMI-based target goal calculation',
        'Devine and Hamwi Ideal Body Weight (IBW) integration',
        'Custom daily calorie deficit budgeting',
        'Pace strategies from relaxed to accelerated',
      ],
    ],
    [
      '@type' => 'FAQPage',
      'mainEntity' => [
        [
          '@type' => 'Question',
          'name' => 'How do I choose a realistic and healthy target weight?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Start by calculating your healthy BMI range (18.5 to 24.9 kg/m²) for your height. If you are significantly above this range, set an initial interim goal of losing 5% to 10% of your starting body weight.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What is the formula for calculating target weight from BMI?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Multiply your desired target BMI by your height in meters squared: Target Weight (kg) = Target BMI × (Height in m)²',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What is the difference between BMI-based target weight and the Devine/Hamwi Ideal Body Weight (IBW) formulas?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'BMI provides a broad population-level healthy weight range (18.5 to 24.9), whereas the Devine and Hamwi formulas provide a single specific weight estimate traditionally used in clinical medicine for drug dosing.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How long will it take to reach my target goal weight?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'At a standard moderate pace of 1.0 lb (0.45 kg) per week (a daily deficit of 500 kcal), losing 20 lbs takes approximately 20 weeks (about 4.5 to 5 months).',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How many calories should I eat per day to reach my target weight?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Subtract 500 kcal per day (approx. 1 lb/week loss) or 250 kcal/day (0.5 lb/week loss) from your maintenance calories (TDEE).',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What is a safe and sustainable rate of weight loss per week?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Health authorities recommend losing 1 to 2 pounds (0.45 to 0.90 kg) per week (or roughly 0.5% to 1.0% of total body weight per week).',
          ],
        ],
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabTwMetric = document.getElementById('tabTwMetric');
    const tabTwImperial = document.getElementById('tabTwImperial');

    const boxTwMetricHeight = document.getElementById('boxTwMetricHeight');
    const boxTwMetricCurrentWeight = document.getElementById('boxTwMetricCurrentWeight');
    const boxTwMetricTargetWeight = document.getElementById('boxTwMetricTargetWeight');

    const boxTwImpHeight = document.getElementById('boxTwImpHeight');
    const boxTwImpCurrentWeight = document.getElementById('boxTwImpCurrentWeight');
    const boxTwImpTargetWeight = document.getElementById('boxTwImpTargetWeight');

    const twSex = document.getElementById('twSex');
    const twAge = document.getElementById('twAge');
    const twHeightCm = document.getElementById('twHeightCm');
    const twWeightKg = document.getElementById('twWeightKg');
    const twTargetKg = document.getElementById('twTargetKg');

    const twHeightFt = document.getElementById('twHeightFt');
    const twHeightIn = document.getElementById('twHeightIn');
    const twWeightLbs = document.getElementById('twWeightLbs');
    const twTargetLbs = document.getElementById('twTargetLbs');
    const twActivity = document.getElementById('twActivity');

    const twResWeeks = document.getElementById('twResWeeks');
    const twResSummary = document.getElementById('twResSummary');
    const twStatDelta = document.getElementById('twStatDelta');
    const twStatCal = document.getElementById('twStatCal');
    const twStatTargetBmi = document.getElementById('twStatTargetBmi');
    const twStatDate = document.getElementById('twStatDate');
    const twTimelineBody = document.getElementById('twTimelineBody');

    const btnPresetBmi22 = document.getElementById('btnPresetBmi22');
    const btnPresetDevine = document.getElementById('btnPresetDevine');
    const btnPresetLoss5Pct = document.getElementById('btnPresetLoss5Pct');
    const btnPresetLoss10Pct = document.getElementById('btnPresetLoss10Pct');

    let unit = 'metric';

    tabTwMetric.onclick = () => {
        unit = 'metric';
        tabTwMetric.classList.add('active');
        tabTwImperial.classList.remove('active');
        boxTwMetricHeight.style.display = 'flex';
        boxTwMetricCurrentWeight.style.display = 'flex';
        boxTwMetricTargetWeight.style.display = 'flex';
        boxTwImpHeight.style.display = 'none';
        boxTwImpCurrentWeight.style.display = 'none';
        boxTwImpTargetWeight.style.display = 'none';
        calculate();
    };

    tabTwImperial.onclick = () => {
        unit = 'imperial';
        tabTwImperial.classList.add('active');
        tabTwMetric.classList.remove('active');
        boxTwMetricHeight.style.display = 'none';
        boxTwMetricCurrentWeight.style.display = 'none';
        boxTwMetricTargetWeight.style.display = 'none';
        boxTwImpHeight.style.display = 'flex';
        boxTwImpCurrentWeight.style.display = 'flex';
        boxTwImpTargetWeight.style.display = 'flex';
        calculate();
    };

    function getHeightInMeters() {
        if (unit === 'metric') {
            return (parseFloat(twHeightCm.value) || 175) / 100;
        } else {
            const ft = parseFloat(twHeightFt.value) || 5;
            const inVal = parseFloat(twHeightIn.value) || 9;
            return ((ft * 12) + inVal) * 0.0254;
        }
    }

    function getCurrentWeightKg() {
        if (unit === 'metric') {
            return parseFloat(twWeightKg.value) || 82;
        } else {
            return (parseFloat(twWeightLbs.value) || 180) * 0.453592;
        }
    }

    // Helper Presets
    if (btnPresetBmi22) {
        btnPresetBmi22.onclick = () => {
            const hM = getHeightInMeters();
            const targetKg = 22.0 * (hM * hM);
            if (unit === 'metric') {
                twTargetKg.value = targetKg.toFixed(1);
            } else {
                twTargetLbs.value = (targetKg * 2.20462).toFixed(1);
            }
            calculate();
        };
    }

    if (btnPresetDevine) {
        btnPresetDevine.onclick = () => {
            const hM = getHeightInMeters();
            const totalInches = hM / 0.0254;
            const inchesOver60 = Math.max(0, totalInches - 60);
            const isMale = twSex.value === 'male';
            const baseKg = isMale ? 50.0 : 45.5;
            const devineKg = baseKg + (2.3 * inchesOver60);
            if (unit === 'metric') {
                twTargetKg.value = devineKg.toFixed(1);
            } else {
                twTargetLbs.value = (devineKg * 2.20462).toFixed(1);
            }
            calculate();
        };
    }

    if (btnPresetLoss5Pct) {
        btnPresetLoss5Pct.onclick = () => {
            if (unit === 'metric') {
                const cur = parseFloat(twWeightKg.value) || 82;
                twTargetKg.value = (cur * 0.95).toFixed(1);
            } else {
                const cur = parseFloat(twWeightLbs.value) || 180;
                twTargetLbs.value = (cur * 0.95).toFixed(1);
            }
            calculate();
        };
    }

    if (btnPresetLoss10Pct) {
        btnPresetLoss10Pct.onclick = () => {
            if (unit === 'metric') {
                const cur = parseFloat(twWeightKg.value) || 82;
                twTargetKg.value = (cur * 0.90).toFixed(1);
            } else {
                const cur = parseFloat(twWeightLbs.value) || 180;
                twTargetLbs.value = (cur * 0.90).toFixed(1);
            }
            calculate();
        };
    }

    function calculate() {
        let heightCm = 175;
        let curKg = 82;
        let tgtKg = 72;

        if (unit === 'metric') {
            heightCm = parseFloat(twHeightCm.value) || 175;
            curKg = parseFloat(twWeightKg.value) || 82;
            tgtKg = parseFloat(twTargetKg.value) || 72;
        } else {
            const ft = parseFloat(twHeightFt.value) || 5;
            const inVal = parseFloat(twHeightIn.value) || 9;
            heightCm = ((ft * 12) + inVal) * 2.54;
            curKg = (parseFloat(twWeightLbs.value) || 180) * 0.453592;
            tgtKg = (parseFloat(twTargetLbs.value) || 158) * 0.453592;
        }

        const sex = twSex.value;
        const age = parseFloat(twAge.value) || 28;
        const activity = parseFloat(twActivity.value) || 1.375;
        const heightM = heightCm / 100;

        // Current TDEE (Mifflin)
        let bmr = (10 * curKg) + (6.25 * heightCm) - (5 * age);
        bmr += (sex === 'male' ? 5 : -161);
        const tdee = bmr * activity;

        const deltaKg = tgtKg - curKg;
        const absDeltaKg = Math.abs(deltaKg);
        const targetBmi = tgtKg / (heightM * heightM);

        const formatWt = (kg) => {
            return unit === 'metric' ? `${kg.toFixed(1)} kg` : `${(kg * 2.20462).toFixed(1)} lbs`;
        };

        const deltaSign = deltaKg >= 0 ? `+${formatWt(deltaKg)}` : `-${formatWt(absDeltaKg)}`;
        twStatDelta.textContent = deltaSign;
        twStatDelta.style.color = deltaKg <= 0 ? '#10b981' : '#f59e0b';
        twStatTargetBmi.textContent = `${targetBmi.toFixed(1)} kg/m²`;

        if (absDeltaKg < 0.2) {
            twResWeeks.textContent = 'Goal Reached!';
            twResSummary.textContent = 'Your current weight already matches your target goal weight.';
            twStatCal.textContent = `${Math.round(tdee).toLocaleString()} kcal`;
            twStatDate.textContent = 'Today';
            twTimelineBody.innerHTML = '<tr><td colspan="5" style="text-align: center; color: #64748b;">You are already at your target weight. Maintain current intake.</td></tr>';
            return;
        }

        const isLoss = deltaKg < 0;
        // Standard rate: 0.453592 kg/week (~1 lb/week)
        const stdWeeklyKg = 0.453592;
        const stdWeeks = Math.max(1, Math.round(absDeltaKg / stdWeeklyKg));
        twResWeeks.textContent = `${stdWeeks} Weeks`;

        const targetDate = new Date();
        targetDate.setDate(targetDate.getDate() + (stdWeeks * 7));
        twStatDate.textContent = targetDate.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' });

        const stdCalDiff = isLoss ? -500 : 500;
        const stdCal = Math.max(1200, Math.round(tdee + stdCalDiff));
        twStatCal.textContent = `${stdCal.toLocaleString()} kcal`;

        twResSummary.textContent = `Target: ${formatWt(tgtKg)} (${deltaSign}) • Recommended standard pace of ~${unit === 'metric' ? '0.45 kg/wk' : '1 lb/wk'}`;

        const rates = isLoss ? [
            { name: 'Relaxed & Gentle', weeklyKg: 0.25, dailyDiff: -275, color: '#10b981' },
            { name: 'Moderate & Steady (Recommended)', weeklyKg: 0.45, dailyDiff: -500, color: '#4f46e5' },
            { name: 'Aggressive / Accelerated', weeklyKg: 0.70, dailyDiff: -770, color: '#f59e0b' },
            { name: 'Maximum Safe Cap', weeklyKg: 0.90, dailyDiff: -1000, color: '#ef4444' }
        ] : [
            { name: 'Lean Muscle Build', weeklyKg: 0.25, dailyDiff: 275, color: '#10b981' },
            { name: 'Steady Mass Building', weeklyKg: 0.45, dailyDiff: 500, color: '#4f46e5' },
            { name: 'Rapid Surplus', weeklyKg: 0.70, dailyDiff: 770, color: '#f59e0b' }
        ];

        twTimelineBody.innerHTML = '';
        rates.forEach(r => {
            const weeks = Math.max(1, Math.round(absDeltaKg / r.weeklyKg));
            const intake = Math.max(1100, Math.round(tdee + r.dailyDiff));
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong style="color: ${r.color};">${r.name}</strong></td>
                <td>${unit === 'metric' ? `${r.weeklyKg} kg / wk` : `${(r.weeklyKg * 2.20462).toFixed(1)} lbs / wk`}</td>
                <td><strong>${weeks} Weeks</strong> (${(weeks / 4.33).toFixed(1)} mos)</td>
                <td style="font-weight: 800; color: #0f172a;">${intake.toLocaleString()} kcal / day</td>
                <td style="color: ${r.dailyDiff < 0 ? '#10b981' : '#f59e0b'}; font-weight: 600;">${r.dailyDiff > 0 ? '+' : ''}${r.dailyDiff} kcal</td>
            `;
            twTimelineBody.appendChild(tr);
        });
    }

    [twSex, twAge, twHeightCm, twWeightKg, twTargetKg, twHeightFt, twHeightIn, twWeightLbs, twTargetLbs, twActivity].forEach(el => {
        if (el) el.addEventListener('input', calculate);
    });
    calculate();
});
</script>
@endsection
