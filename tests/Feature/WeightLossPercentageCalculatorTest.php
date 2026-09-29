<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeightLossPercentageCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_weight_loss_percentage_calculator_renders_with_formulas_examples_milestone_table_faqs_and_cross_links(): void
    {
        $this->seed();

        $response = $this->get('/weight-loss-percentage-calculator');

        $response->assertStatus(200);

        // SEO Title & Description
        $response->assertSee('Weight Loss Percentage Calculator - Percent Weight Change (kg, lbs, stone)', false);
        $response->assertSee('Calculate your total weight loss percentage across kg, lbs, and stone units', false);

        // Main H1 & Badges
        $response->assertSee('Weight Loss Percentage Calculator', false);
        $response->assertSee('Clinical Progress &amp; Percent Loss Metric', false);

        // 3-Unit Toggle Tabs
        $response->assertSee('Metric (kg)', false);
        $response->assertSee('US Customary (lbs)', false);
        $response->assertSee('UK (Stone &amp; lbs)', false);

        // Formula section & H2
        $response->assertSee('The Weight Loss Percentage Formula', false);
        $response->assertSee('Weight Loss Percentage (%) = ((Starting Weight - Current Weight) / Starting Weight) × 100', false);
        $response->assertSee('Target Weight = Starting Weight × (1 - (Target Percentage / 100))', false);

        // 2 Worked Examples
        $response->assertSee('Step-by-Step Worked Examples', false);
        $response->assertSee('Example 1: Metric Units (10% Clinical Milestone)', false);
        $response->assertSee('Example 2: US Imperial &amp; UK Stone (7% DPP Milestone)', false);

        // Clinical Health Milestones & Evidence-Based Guidelines
        $response->assertSee('Clinical Health Milestones &amp; Evidence-Based Guidelines', false);
        $response->assertSee('Centers for Disease Control and Prevention (CDC)', false);
        $response->assertSee('National Institutes of Health (NIH / NHLBI)', false);
        $response->assertSee('Diabetes Prevention Program (DPP)', false);
        $response->assertSee('3% Body Weight', false);
        $response->assertSee('5% Body Weight', false);
        $response->assertSee('7% Body Weight', false);
        $response->assertSee('10% Body Weight', false);
        $response->assertSee('15%+ Body Weight', false);

        // 6 FAQs
        $response->assertSee('How do you calculate weight loss percentage manually?', false);
        $response->assertSee('Why is percentage of body weight lost more meaningful than absolute pounds or kilograms?', false);
        $response->assertSee('What is considered a clinically significant weight loss?', false);
        $response->assertSee('What percentage of body weight is safe to lose per week?', false);
        $response->assertSee('How do I calculate my target weight for a 5% or 10% weight loss goal?', false);
        $response->assertSee('Does water weight affect my weight loss percentage in the first 2 weeks?', false);

        // Schema.org Structured Data
        $response->assertSee('SoftwareApplication', false);
        $response->assertSee('FAQPage', false);

        // Companion Calculators Cross-links
        $response->assertSee('href="/bmi-calculator"', false);
        $response->assertSee('href="/target-weight-calculator"', false);
        $response->assertSee('href="/weight-loss-calculator"', false);
        $response->assertSee('href="/body-fat-calculator"', false);
    }
}
