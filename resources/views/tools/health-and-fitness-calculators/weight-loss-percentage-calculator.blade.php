@extends('layouts.app', ['title' => 'Weight Loss Percentage Calculator - Percent Weight Change (kg, lbs, stone)', 'description' => 'Calculate your total weight loss percentage across kg, lbs, and stone units with evidence-based milestone benchmarks, formulas, and worked examples.', 'platforms' => $platforms])

@section('content')
<style>
    .wlpCalcWrap {
        max-width: 960px;
        margin: 0 auto 30px auto;
        font-family: inherit;
    }
    .wlpCalcHeader {
        text-align: center;
        margin-bottom: 28px;
    }
    .wlpCalcBadge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15) 0%, rgba(5, 150, 105, 0.15) 100%);
        color: #059669;
        font-weight: 700;
        font-size: 12px;
        padding: 5px 14px;
        border-radius: 99px;
        margin-bottom: 12px;
    }
    .wlpCalcTitle {
        font-size: 34px;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 0 0 10px;
        color: #0f172a;
    }
    .wlpCalcSub {
        font-size: 15px;
        color: #64748b;
        max-width: 680px;
        margin: 0 auto;
        line-height: 1.5;
    }
    .wlpCalcCard {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 28px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
    }

    /* Tabs */
    .wlpTabs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        margin-bottom: 24px;
    }
    .wlpTabBtn {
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
    .wlpTabBtn:hover {
        color: #0f172a;
        background: #f1f5f9;
    }
    .wlpTabBtn.active {
        background: #059669;
        color: #ffffff;
    }

    /* Form Grid */
    .wlpGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    .wlpField {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .wlpField label {
        font-size: 13.5px;
        font-weight: 600;
        color: #334155;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .wlpInput {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        font-size: 15px;
        color: #0f172a;
        outline: none;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        background: #ffffff;
        box-sizing: border-box;
    }
    .wlpInput:focus {
        border-color: #059669;
        box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }
    .wlpDualInputs {
        display: flex;
        gap: 10px;
    }
    .wlpDualInputs .wlpInput {
        flex: 1;
    }

    /* Primary Result Banner */
    .wlpResBanner {
        background: linear-gradient(135deg, #064e3b 0%, #022c22 100%);
        border-radius: 16px;
        padding: 24px;
        color: #ffffff;
        text-align: center;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .wlpResTag {
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #a7f3d0;
        font-weight: 700;
        margin-bottom: 6px;
    }
    .wlpResValue {
        font-size: 44px;
        font-weight: 900;
        color: #34d399;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .wlpResNote {
        font-size: 14px;
        color: #e2e8f0;
    }

    /* Stats Grid */
    .wlpStatsGrid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }
    .wlpStatCard {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 16px;
        text-align: center;
    }
    .wlpStatTitle {
        font-size: 12px;
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .wlpStatVal {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
    }

    /* Milestone Table */
    .wlpTableWrap {
        overflow-x: auto;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        margin-bottom: 24px;
    }
    .wlpTable {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
        text-align: left;
    }
    .wlpTable th {
        background: #f8fafc;
        padding: 12px 14px;
        font-weight: 700;
        color: #334155;
        border-bottom: 2px solid #e2e8f0;
    }
    .wlpTable td {
        padding: 12px 14px;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Editorial & Educational Section */
    .wlpContentSection {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        margin-bottom: 24px;
        color: #334155;
        line-height: 1.7;
    }
    .wlpContentSection h2 {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        margin-top: 28px;
        margin-bottom: 14px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .wlpContentSection h2:first-of-type {
        margin-top: 0;
    }
    .wlpContentSection h3 {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
        margin-top: 20px;
        margin-bottom: 10px;
    }
    .wlpFormulaBox {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #059669;
        border-radius: 12px;
        padding: 18px 22px;
        margin: 18px 0;
        font-size: 15px;
    }
    .wlpFormulaMath {
        font-size: 18px;
        font-weight: 700;
        color: #065f46;
        margin: 8px 0;
        font-family: 'Cambria Math', 'KaTeX_Main', Georgia, serif;
    }
    .wlpExampleBox {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        padding: 20px;
        margin: 18px 0;
    }
    .wlpExampleTitle {
        font-weight: 800;
        color: #166534;
        font-size: 15px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .wlpFaqItem {
        border-bottom: 1px solid #e2e8f0;
        padding: 16px 0;
    }
    .wlpFaqItem:last-child {
        border-bottom: none;
    }
    .wlpFaqQuestion {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
        cursor: pointer;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .wlpFaqAnswer {
        font-size: 14.5px;
        color: #475569;
        line-height: 1.6;
    }
</style>

<div class="wlpCalcWrap">
    <div class="wlpCalcHeader">
        <div class="wlpCalcBadge"><i class="fas fa-percent"></i> Clinical Progress &amp; Percent Loss Metric</div>
        <h1 class="wlpCalcTitle">Weight Loss Percentage Calculator</h1>
        <p class="wlpCalcSub">Calculate the exact percentage of total body weight you have lost across metric (kg), US imperial (lbs), and UK stone units, with evidence-based clinical milestone tracking.</p>
    </div>

    <div class="wlpCalcCard">
        <!-- Tabs -->
        <div class="wlpTabs">
            <button type="button" class="wlpTabBtn active" id="tabWlpMetric"><i class="fas fa-ruler"></i> Metric (kg)</button>
            <button type="button" class="wlpTabBtn" id="tabWlpImperial"><i class="fas fa-weight-scale"></i> US Customary (lbs)</button>
            <button type="button" class="wlpTabBtn" id="tabWlpStone"><i class="fas fa-layer-group"></i> UK (Stone &amp; lbs)</button>
        </div>

        <!-- Form Inputs -->
        <div class="wlpGrid">
            <!-- Metric Inputs -->
            <div class="wlpField" id="boxWlpMetricStart">
                <label for="wlpStartKg"><i class="fas fa-play" style="color: #6366f1;"></i> Starting Weight (kg):</label>
                <input type="number" id="wlpStartKg" class="wlpInput" value="90" min="20" max="400" step="0.1">
            </div>

            <div class="wlpField" id="boxWlpMetricCurrent">
                <label for="wlpCurrentKg"><i class="fas fa-weight-hanging" style="color: #10b981;"></i> Current / Ending Weight (kg):</label>
                <input type="number" id="wlpCurrentKg" class="wlpInput" value="81" min="20" max="400" step="0.1">
            </div>

            <!-- US Imperial Inputs -->
            <div class="wlpField" id="boxWlpImpStart" style="display: none;">
                <label for="wlpStartLbs"><i class="fas fa-play" style="color: #6366f1;"></i> Starting Weight (lbs):</label>
                <input type="number" id="wlpStartLbs" class="wlpInput" value="200" min="40" max="800" step="0.1">
            </div>

            <div class="wlpField" id="boxWlpImpCurrent" style="display: none;">
                <label for="wlpCurrentLbs"><i class="fas fa-weight-hanging" style="color: #10b981;"></i> Current / Ending Weight (lbs):</label>
                <input type="number" id="wlpCurrentLbs" class="wlpInput" value="180" min="40" max="800" step="0.1">
            </div>

            <!-- UK Stone Inputs -->
            <div class="wlpField" id="boxWlpStoneStart" style="display: none;">
                <label><i class="fas fa-play" style="color: #6366f1;"></i> Starting Weight (st &amp; lbs):</label>
                <div class="wlpDualInputs">
                    <input type="number" id="wlpStartStone" class="wlpInput" placeholder="Stone (st)" value="14" min="3" max="60" step="1">
                    <input type="number" id="wlpStartStoneLbs" class="wlpInput" placeholder="Pounds (lbs)" value="4" min="0" max="13.9" step="0.1">
                </div>
            </div>

            <div class="wlpField" id="boxWlpStoneCurrent" style="display: none;">
                <label><i class="fas fa-weight-hanging" style="color: #10b981;"></i> Current Weight (st &amp; lbs):</label>
                <div class="wlpDualInputs">
                    <input type="number" id="wlpCurrentStone" class="wlpInput" placeholder="Stone (st)" value="12" min="3" max="60" step="1">
                    <input type="number" id="wlpCurrentStoneLbs" class="wlpInput" placeholder="Pounds (lbs)" value="11.6" min="0" max="13.9" step="0.1">
                </div>
            </div>
        </div>

        <!-- Banner Result -->
        <div class="wlpResBanner">
            <div class="wlpResTag">Total Body Weight Lost Percentage</div>
            <div class="wlpResValue" id="wlpResPercent">10.00%</div>
            <div class="wlpResNote" id="wlpResSummary">You have lost 9.0 kg (19.8 lbs) of your initial starting body weight.</div>
        </div>

        <!-- Stats Grid -->
        <div class="wlpStatsGrid">
            <div class="wlpStatCard">
                <div class="wlpStatTitle"><i class="fas fa-arrow-down-long" style="color: #10b981;"></i> Total Weight Lost</div>
                <div class="wlpStatVal" id="wlpStatTotalLost" style="color: #10b981;">9.0 kg</div>
            </div>
            <div class="wlpStatCard">
                <div class="wlpStatTitle"><i class="fas fa-chart-pie"></i> Remaining Weight %</div>
                <div class="wlpStatVal" id="wlpStatRemainingPct" style="color: #4f46e5;">90.00%</div>
            </div>
            <div class="wlpStatCard">
                <div class="wlpStatTitle"><i class="fas fa-heart-pulse" style="color: #ef4444;"></i> Clinical Health Status</div>
                <div class="wlpStatVal" id="wlpStatHealthStatus" style="color: #10b981;">Exceptional (≥10%)</div>
            </div>
            <div class="wlpStatCard">
                <div class="wlpStatTitle"><i class="fas fa-fire"></i> Estimated Calorie Deficit</div>
                <div class="wlpStatVal" id="wlpStatDeficitBurned">69,300 kcal</div>
            </div>
        </div>

        <!-- Health Milestones Table -->
        <h3 style="font-size: 18px; font-weight: 700; color: #0f172a; margin: 24px 0 12px 0;"><i class="fas fa-trophy" style="color: #f59e0b;"></i> Clinical Weight Loss % Health Milestones</h3>
        <div class="wlpTableWrap">
            <table class="wlpTable">
                <thead>
                    <tr>
                        <th>Loss Milestone</th>
                        <th>Target Weight</th>
                        <th>Weight Reduction</th>
                        <th>Evidence-Based Health Benefits</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="wlpMilestonesBody">
                </tbody>
            </table>
        </div>

        <!-- Related Health & Fitness Tools -->
        <div style="margin-top: 24px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
            <h4 style="margin: 0 0 10px; font-size: 15px; font-weight: 800; color: #0f172a;">
                <i class="fas fa-calculator" style="color: #059669;"></i> Explore Related Health &amp; Weight Management Calculators
            </h4>
            <p style="margin: 0 0 12px; font-size: 13.5px; color: #64748b; line-height: 1.6;">
                Use these companion tools to optimize your fitness plan, caloric intake, and body composition:
            </p>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="/bmi-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #2563eb; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-heart-pulse"></i> Body Mass Index (BMI) Calculator
                </a>
                <a href="/target-weight-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #4f46e5; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-bullseye"></i> Target Weight &amp; Timeline Calculator
                </a>
                <a href="/weight-loss-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #dc2626; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-fire"></i> Weight Loss Calorie Deficit Planner
                </a>
                <a href="/body-fat-calculator" style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; font-weight: 700; color: #c026d3; text-decoration: none; transition: all 0.15s;">
                    <i class="fas fa-child"></i> Body Fat Percentage Calculator
                </a>
            </div>
        </div>
    </div>

    <!-- Educational & In-Depth Guide Section -->
    <div class="wlpContentSection">
        <h2><i class="fas fa-calculator" style="color: #059669;"></i> The Weight Loss Percentage Formula</h2>
        <p>
            Tracking your weight loss as a percentage of total body weight provides a clinically meaningful, standardized benchmark that accounts for individual differences in frame size and initial baseline mass.
        </p>

        <div class="wlpFormulaBox">
            <strong>Standard Weight Loss Percentage Formula:</strong>
            <div class="wlpFormulaMath">
                Weight Loss Percentage (%) = ((Starting Weight - Current Weight) / Starting Weight) × 100
            </div>
            <p style="margin: 6px 0 0 0; font-size: 13.5px; color: #64748b;">
                Where <em>Starting Weight</em> and <em>Current Weight</em> are measured in the same unit (kilograms, pounds, or stones).
            </p>
        </div>

        <div class="wlpFormulaBox">
            <strong>Target Weight for a Desired Percentage Loss Formula:</strong>
            <div class="wlpFormulaMath">
                Target Weight = Starting Weight × (1 - (Target Percentage / 100))
            </div>
            <p style="margin: 6px 0 0 0; font-size: 13.5px; color: #64748b;">
                For instance, to find the target weight for a 10% reduction, multiply starting weight by (1 - 0.10) = 0.90.
            </p>
        </div>

        <h2><i class="fas fa-book-open-reader" style="color: #059669;"></i> Step-by-Step Worked Examples</h2>

        <div class="wlpExampleBox">
            <div class="wlpExampleTitle"><i class="fas fa-check-circle"></i> Example 1: Metric Units (10% Clinical Milestone)</div>
            <p style="margin-bottom: 6px;"><strong>Starting Weight:</strong> 95.0 kg | <strong>Current Weight:</strong> 85.5 kg</p>
            <ol style="margin: 0; padding-left: 20px; font-size: 14px; line-height: 1.6;">
                <li><strong>Step 1: Calculate total weight lost:</strong> 95.0 kg - 85.5 kg = 9.5 kg</li>
                <li><strong>Step 2: Divide weight lost by starting weight:</strong> 9.5 kg / 95.0 kg = 0.10</li>
                <li><strong>Step 3: Multiply by 100 for percentage:</strong> 0.10 × 100 = <strong>10.00% Weight Loss</strong></li>
                <li><strong>Clinical Outcome:</strong> Reaching a 10% reduction provides major reductions in blood pressure, fasting blood glucose, and sleep apnea severity according to clinical guidelines.</li>
            </ol>
        </div>

        <div class="wlpExampleBox">
            <div class="wlpExampleTitle"><i class="fas fa-check-circle"></i> Example 2: US Imperial &amp; UK Stone (7% DPP Milestone)</div>
            <p style="margin-bottom: 6px;"><strong>Starting Weight:</strong> 210.0 lbs (15 st 0 lbs) | <strong>Current Weight:</strong> 195.3 lbs (13 st 13.3 lbs)</p>
            <ol style="margin: 0; padding-left: 20px; font-size: 14px; line-height: 1.6;">
                <li><strong>Step 1: Calculate total weight lost:</strong> 210.0 lbs - 195.3 lbs = 14.7 lbs (1 st 0.7 lbs)</li>
                <li><strong>Step 2: Divide weight lost by starting weight:</strong> 14.7 lbs / 210.0 lbs = 0.07</li>
                <li><strong>Step 3: Multiply by 100 for percentage:</strong> 0.07 × 100 = <strong>7.00% Weight Loss</strong></li>
                <li><strong>Clinical Outcome:</strong> The landmark Diabetes Prevention Program (DPP) trial confirmed that a 7% body weight loss combined with 150 minutes/week of physical activity cuts the risk of developing type 2 diabetes by 58%.</li>
            </ol>
        </div>

        <h2><i class="fas fa-notes-medical" style="color: #059669;"></i> Clinical Health Milestones &amp; Evidence-Based Guidelines</h2>
        <p>
            Leading medical organizations—including the <strong>U.S. Centers for Disease Control and Prevention (CDC)</strong>, the <strong>National Institutes of Health (NIH / NHLBI)</strong>, and the <strong>World Health Organization (WHO)</strong>—emphasize that even modest, sustained percentage reductions in body weight produce dramatic health improvements:
        </p>

        <div class="wlpTableWrap">
            <table class="wlpTable">
                <thead>
                    <tr>
                        <th style="width: 18%;">Milestone %</th>
                        <th style="width: 42%;">Physiological Improvements</th>
                        <th style="width: 40%;">Supporting Clinical Evidence</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>3% Body Weight</strong></td>
                        <td>Initial reduction in systolic blood pressure, modest improvement in glycemic control, and reduction in circulating triglycerides.</td>
                        <td>CDC &amp; AHA Guidelines for Overweight and Obesity Management (Grade B evidence).</td>
                    </tr>
                    <tr>
                        <td><strong>5% Body Weight</strong></td>
                        <td>Clinically significant reductions in blood pressure (~5 mmHg), 20–30% reduction in intrahepatic liver fat, and improvement in HDL "good" cholesterol.</td>
                        <td>NIH / NHLBI Obesity Guidelines identify 5% weight loss as the primary threshold for reducing cardiovascular risk factors.</td>
                    </tr>
                    <tr>
                        <td><strong>7% Body Weight</strong></td>
                        <td>Substantial drop in insulin resistance, lower risk of metabolic syndrome, and marked reduction in progression to diabetes.</td>
                        <td>Diabetes Prevention Program (DPP) trial demonstrated a 58% reduction in Type 2 Diabetes incidence across diverse populations.</td>
                    </tr>
                    <tr>
                        <td><strong>10% Body Weight</strong></td>
                        <td>Profound reductions in LDL cholesterol, significant reduction in obstructive sleep apnea events, and up to 50% decrease in joint compression loads.</td>
                        <td>American Diabetes Association (ADA) Standards of Medical Care in Diabetes &amp; Look AHEAD Trial data.</td>
                    </tr>
                    <tr>
                        <td><strong>15%+ Body Weight</strong></td>
                        <td>High rates of Type 2 Diabetes remission, reversal of non-alcoholic steatohepatitis (NASH) fibrosis, and long-term cardiac structural recovery.</td>
                        <td>DiRECT Trial (Diabetes Remission Clinical Trial) and SELECT cardiovascular outcomes research.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <h2><i class="fas fa-circle-question" style="color: #059669;"></i> Frequently Asked Questions</h2>
        <div class="wlpFaqItem">
            <div class="wlpFaqQuestion">How do you calculate weight loss percentage manually?</div>
            <div class="wlpFaqAnswer">
                Subtract your current weight from your starting weight to find the total weight lost. Then, divide the weight lost by your starting weight, and multiply the resulting decimal by 100. For example, if you started at 200 lbs and currently weigh 180 lbs, you lost 20 lbs: (20 / 200) × 100 = 10% weight loss.
            </div>
        </div>

        <div class="wlpFaqItem">
            <div class="wlpFaqQuestion">Why is percentage of body weight lost more meaningful than absolute pounds or kilograms?</div>
            <div class="wlpFaqAnswer">
                Absolute weight loss (such as 15 lbs) has vastly different physiological impacts depending on starting body weight. For someone weighing 150 lbs, losing 15 lbs represents a 10% reduction (major clinical milestone), whereas for someone weighing 300 lbs, 15 lbs is a 5% reduction. Clinical trials and medical guidelines standardize health improvements based on percentage of starting weight.
            </div>
        </div>

        <div class="wlpFaqItem">
            <div class="wlpFaqQuestion">What is considered a clinically significant weight loss?</div>
            <div class="wlpFaqAnswer">
                According to the CDC and NIH, a weight reduction of <strong>5% to 10%</strong> of baseline body weight is considered clinically significant. This magnitude of loss reliably lowers blood pressure, improves lipid profiles (lowering triglycerides and raising HDL), improves insulin sensitivity, and reduces joint strain.
            </div>
        </div>

        <div class="wlpFaqItem">
            <div class="wlpFaqQuestion">What percentage of body weight is safe to lose per week?</div>
            <div class="wlpFaqAnswer">
                Medical consensus recommends losing <strong>0.5% to 1.0%</strong> of total body weight per week (equivalent to approximately 1 to 2 pounds or 0.45 to 0.9 kg per week for most individuals). Gradual weight reduction preserves lean muscle mass, maintains metabolic rate, and significantly reduces the likelihood of weight regain.
            </div>
        </div>

        <div class="wlpFaqItem">
            <div class="wlpFaqQuestion">How do I calculate my target weight for a 5% or 10% weight loss goal?</div>
            <div class="wlpFaqAnswer">
                Multiply your starting weight by (1 - (target percentage / 100)). To calculate a 5% loss target, multiply starting weight by 0.95. For a 10% loss target, multiply starting weight by 0.90. For example, if you weigh 80 kg, a 5% loss goal is 80 × 0.95 = 76 kg, and a 10% goal is 80 × 0.90 = 72 kg.
            </div>
        </div>

        <div class="wlpFaqItem">
            <div class="wlpFaqQuestion">Does water weight affect my weight loss percentage in the first 2 weeks?</div>
            <div class="wlpFaqAnswer">
                Yes. During the first 1 to 2 weeks of a caloric deficit or reduced carbohydrate intake, glycogen stores in muscles and the liver are depleted. Since each gram of glycogen binds approximately 3 to 4 grams of water, early rapid weight loss includes significant fluid changes. Sustained percentage loss beyond week 3 predominantly reflects adipose fat tissue reduction.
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
      'name' => 'Weight Loss Percentage Calculator',
      'operatingSystem' => 'All',
      'applicationCategory' => 'HealthApplication',
      'offers' => [
        '@type' => 'Offer',
        'price' => '0',
        'priceCurrency' => 'USD',
      ],
      'featureList' => [
        'Instant percent weight change computation',
        'Metric (kg), US Customary (lbs), and UK (Stone & lbs) unit conversions',
        'Clinical milestone progress tracking (3%, 5%, 7%, 10%, 15%)',
        'Estimated caloric deficit calculation',
        'Evidence-based health guideline benchmarks',
      ],
    ],
    [
      '@type' => 'FAQPage',
      'mainEntity' => [
        [
          '@type' => 'Question',
          'name' => 'How do you calculate weight loss percentage manually?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Subtract your current weight from your starting weight to find the total weight lost. Then, divide the weight lost by your starting weight, and multiply the resulting decimal by 100. For example, if you started at 200 lbs and currently weigh 180 lbs, you lost 20 lbs: (20 / 200) × 100 = 10% weight loss.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Why is percentage of body weight lost more meaningful than absolute pounds or kilograms?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Absolute weight loss (such as 15 lbs) has vastly different physiological impacts depending on starting body weight. For someone weighing 150 lbs, losing 15 lbs represents a 10% reduction, whereas for someone weighing 300 lbs, 15 lbs is a 5% reduction. Clinical trials and medical guidelines standardize health improvements based on percentage of starting weight.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What is considered a clinically significant weight loss?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'According to the CDC and NIH, a weight reduction of 5% to 10% of baseline body weight is considered clinically significant. This magnitude of loss reliably lowers blood pressure, improves lipid profiles, improves insulin sensitivity, and reduces joint strain.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'What percentage of body weight is safe to lose per week?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Medical consensus recommends losing 0.5% to 1.0% of total body weight per week (equivalent to approximately 1 to 2 pounds or 0.45 to 0.9 kg per week for most individuals). Gradual weight reduction preserves lean muscle mass and metabolic rate.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'How do I calculate my target weight for a 5% or 10% weight loss goal?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Multiply your starting weight by (1 - (target percentage / 100)). To calculate a 5% loss target, multiply starting weight by 0.95. For a 10% loss target, multiply starting weight by 0.90.',
          ],
        ],
        [
          '@type' => 'Question',
          'name' => 'Does water weight affect my weight loss percentage in the first 2 weeks?',
          'acceptedAnswer' => [
            '@type' => 'Answer',
            'text' => 'Yes. During the first 1 to 2 weeks of a caloric deficit or reduced carbohydrate intake, glycogen stores are depleted. Since each gram of glycogen binds approximately 3 to 4 grams of water, early rapid weight loss includes significant fluid changes. Sustained percentage loss beyond week 3 predominantly reflects adipose fat tissue reduction.',
          ],
        ],
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const tabWlpMetric = document.getElementById('tabWlpMetric');
    const tabWlpImperial = document.getElementById('tabWlpImperial');
    const tabWlpStone = document.getElementById('tabWlpStone');

    const boxWlpMetricStart = document.getElementById('boxWlpMetricStart');
    const boxWlpMetricCurrent = document.getElementById('boxWlpMetricCurrent');
    const boxWlpImpStart = document.getElementById('boxWlpImpStart');
    const boxWlpImpCurrent = document.getElementById('boxWlpImpCurrent');
    const boxWlpStoneStart = document.getElementById('boxWlpStoneStart');
    const boxWlpStoneCurrent = document.getElementById('boxWlpStoneCurrent');

    const wlpStartKg = document.getElementById('wlpStartKg');
    const wlpCurrentKg = document.getElementById('wlpCurrentKg');
    const wlpStartLbs = document.getElementById('wlpStartLbs');
    const wlpCurrentLbs = document.getElementById('wlpCurrentLbs');
    const wlpStartStone = document.getElementById('wlpStartStone');
    const wlpStartStoneLbs = document.getElementById('wlpStartStoneLbs');
    const wlpCurrentStone = document.getElementById('wlpCurrentStone');
    const wlpCurrentStoneLbs = document.getElementById('wlpCurrentStoneLbs');

    const wlpResPercent = document.getElementById('wlpResPercent');
    const wlpResSummary = document.getElementById('wlpResSummary');
    const wlpStatTotalLost = document.getElementById('wlpStatTotalLost');
    const wlpStatRemainingPct = document.getElementById('wlpStatRemainingPct');
    const wlpStatHealthStatus = document.getElementById('wlpStatHealthStatus');
    const wlpStatDeficitBurned = document.getElementById('wlpStatDeficitBurned');
    const wlpMilestonesBody = document.getElementById('wlpMilestonesBody');

    let unit = 'metric'; // 'metric' | 'imperial' | 'stone'

    function setUnit(newUnit) {
        unit = newUnit;
        [tabWlpMetric, tabWlpImperial, tabWlpStone].forEach(b => b.classList.remove('active'));
        [boxWlpMetricStart, boxWlpMetricCurrent, boxWlpImpStart, boxWlpImpCurrent, boxWlpStoneStart, boxWlpStoneCurrent].forEach(b => b.style.display = 'none');

        if (unit === 'metric') {
            tabWlpMetric.classList.add('active');
            boxWlpMetricStart.style.display = 'flex';
            boxWlpMetricCurrent.style.display = 'flex';
        } else if (unit === 'imperial') {
            tabWlpImperial.classList.add('active');
            boxWlpImpStart.style.display = 'flex';
            boxWlpImpCurrent.style.display = 'flex';
        } else if (unit === 'stone') {
            tabWlpStone.classList.add('active');
            boxWlpStoneStart.style.display = 'flex';
            boxWlpStoneCurrent.style.display = 'flex';
        }
        calculate();
    }

    tabWlpMetric.onclick = () => setUnit('metric');
    tabWlpImperial.onclick = () => setUnit('imperial');
    tabWlpStone.onclick = () => setUnit('stone');

    function formatStoneLbs(totalLbs) {
        const sign = totalLbs < 0 ? '-' : '';
        const absLbs = Math.abs(totalLbs);
        const st = Math.floor(absLbs / 14);
        const remLbs = (absLbs % 14).toFixed(1);
        return `${sign}${st} st ${remLbs} lbs`;
    }

    function calculate() {
        let startVal = 90;
        let curVal = 81;
        let unitLabel = 'kg';

        if (unit === 'metric') {
            startVal = parseFloat(wlpStartKg.value) || 90;
            curVal = parseFloat(wlpCurrentKg.value) || 81;
            unitLabel = 'kg';
        } else if (unit === 'imperial') {
            startVal = parseFloat(wlpStartLbs.value) || 200;
            curVal = parseFloat(wlpCurrentLbs.value) || 180;
            unitLabel = 'lbs';
        } else if (unit === 'stone') {
            const startSt = parseFloat(wlpStartStone.value) || 14;
            const startPounds = parseFloat(wlpStartStoneLbs.value) || 4;
            const curSt = parseFloat(wlpCurrentStone.value) || 12;
            const curPounds = parseFloat(wlpCurrentStoneLbs.value) || 11.6;

            startVal = (startSt * 14) + startPounds;
            curVal = (curSt * 14) + curPounds;
            unitLabel = 'st';
        }

        const lostVal = startVal - curVal;
        const percentLost = startVal > 0 ? (lostVal / startVal) * 100 : 0;
        const remainingPct = 100 - percentLost;

        let displayLost = '';
        if (unit === 'stone') {
            displayLost = formatStoneLbs(lostVal);
        } else {
            displayLost = `${lostVal.toFixed(1)} ${unitLabel}`;
        }

        if (lostVal < 0) {
            const gainPct = Math.abs(percentLost).toFixed(2);
            wlpResPercent.textContent = `+${gainPct}%`;
            wlpResPercent.style.color = '#f59e0b';
            
            const gainDisplay = unit === 'stone' ? formatStoneLbs(Math.abs(lostVal)) : `${Math.abs(lostVal).toFixed(1)} ${unitLabel}`;
            wlpResSummary.textContent = `Current weight is higher than starting weight by ${gainDisplay} (+${gainPct}%).`;
            wlpStatTotalLost.textContent = `+${gainDisplay}`;
            wlpStatTotalLost.style.color = '#f59e0b';
            wlpStatRemainingPct.textContent = `${remainingPct.toFixed(2)}%`;
            wlpStatHealthStatus.textContent = 'Weight Gain';
            wlpStatHealthStatus.style.color = '#f59e0b';
            wlpStatDeficitBurned.textContent = '0 kcal';
        } else {
            wlpResPercent.textContent = `${percentLost.toFixed(2)}%`;
            wlpResPercent.style.color = '#34d399';
            wlpResSummary.textContent = `You have lost ${displayLost} (${percentLost.toFixed(2)}%) of your initial starting body weight.`;
            wlpStatTotalLost.textContent = displayLost;
            wlpStatTotalLost.style.color = '#10b981';
            wlpStatRemainingPct.textContent = `${remainingPct.toFixed(2)}%`;

            let healthText = 'Initial Progress (<3%)';
            let healthColor = '#64748b';
            if (percentLost >= 15) {
                healthText = 'Metabolic Remission (≥15%)';
                healthColor = '#047857';
            } else if (percentLost >= 10) {
                healthText = 'Exceptional (≥10%)';
                healthColor = '#10b981';
            } else if (percentLost >= 7) {
                healthText = 'DPP Benchmark (≥7%)';
                healthColor = '#059669';
            } else if (percentLost >= 5) {
                healthText = 'Clinical Milestone (≥5%)';
                healthColor = '#0d9488';
            } else if (percentLost >= 3) {
                healthText = 'Early Benefit (≥3%)';
                healthColor = '#6366f1';
            }

            wlpStatHealthStatus.textContent = healthText;
            wlpStatHealthStatus.style.color = healthColor;

            // 1 lb ≈ 3500 kcal, 1 kg ≈ 7700 kcal, 1 stone = 14 lbs ≈ 49000 kcal
            let approxKcal = 0;
            if (unit === 'metric') {
                approxKcal = Math.round(lostVal * 7700);
            } else {
                approxKcal = Math.round(lostVal * 3500);
            }
            wlpStatDeficitBurned.textContent = `${approxKcal.toLocaleString()} kcal`;
        }

        const milestones = [
            { pct: 3, benefits: 'Lower blood pressure, improved initial insulin sensitivity' },
            { pct: 5, benefits: 'Significant drop in triglycerides, reduced liver fat & diabetes risk (NIH/CDC)' },
            { pct: 7, benefits: '58% reduced incidence of type 2 diabetes (DPP clinical trial benchmark)' },
            { pct: 10, benefits: 'Major reductions in LDL cholesterol, sleep apnea, and joint pressure' },
            { pct: 15, benefits: 'Substantial remission rates for metabolic syndrome & chronic markers' },
        ];

        wlpMilestonesBody.innerHTML = '';
        milestones.forEach(m => {
            const milestoneTargetVal = startVal * (1 - (m.pct / 100));
            const milestoneDiffVal = startVal * (m.pct / 100);
            const achieved = percentLost >= m.pct;

            let targetStr = '';
            let diffStr = '';
            if (unit === 'stone') {
                targetStr = formatStoneLbs(milestoneTargetVal);
                diffStr = `-${formatStoneLbs(milestoneDiffVal)}`;
            } else {
                targetStr = `${milestoneTargetVal.toFixed(1)} ${unitLabel}`;
                diffStr = `-${milestoneDiffVal.toFixed(1)} ${unitLabel}`;
            }

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><strong>${m.pct}% Body Weight</strong></td>
                <td style="font-weight: 700; color: #0f172a;">${targetStr}</td>
                <td style="color: #059669; font-weight: 600;">${diffStr}</td>
                <td style="color: #475569; font-size: 13px;">${m.benefits}</td>
                <td>
                    ${achieved 
                        ? '<span style="background: #dcfce7; color: #166534; font-size: 12px; font-weight: 700; padding: 4px 10px; border-radius: 99px;"><i class="fas fa-check"></i> Achieved</span>' 
                        : '<span style="background: #f1f5f9; color: #64748b; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 99px;">In Progress</span>'}
                </td>
            `;
            wlpMilestonesBody.appendChild(tr);
        });
    }

    const inputElements = [
        wlpStartKg, wlpCurrentKg, 
        wlpStartLbs, wlpCurrentLbs, 
        wlpStartStone, wlpStartStoneLbs, 
        wlpCurrentStone, wlpCurrentStoneLbs
    ];
    inputElements.forEach(el => {
        if (el) el.addEventListener('input', calculate);
    });

    calculate();
});
</script>
@endsection
