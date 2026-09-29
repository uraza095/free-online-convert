<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TargetWeightCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_target_weight_calculator_renders_with_formulas_tables_faqs_and_cross_links(): void
    {
        $this->seed();

        $response = $this->get('/target-weight-calculator');

        $response->assertStatus(200);

        // SEO Title & Description
        $response->assertSee('Target Weight Calculator - Ideal Body Weight, Timeline &amp; Calories', false);
        $response->assertSee('Calculate your target goal weight, estimated completion timeline, and daily calorie deficit', false);

        // Main H1 & Badges
        $response->assertSee('Target Weight Calculator', false);
        $response->assertSee('Goal Weight &amp; Calorie Deficit Engine', false);
        $response->assertSee('Updated September 2026', false);

        // Preset Helper Buttons
        $response->assertSee('Normal BMI 22.0 (WHO Ideal)', false);
        $response->assertSee('Devine Medical IBW', false);
        $response->assertSee('-5% Body Weight Goal', false);
        $response->assertSee('-10% Clinical Milestone', false);

        // Methods & Formulas
        $response->assertSee('Methods to Determine Your Target Weight', false);
        $response->assertSee('BMI-Based Target Weight Method', false);
        $response->assertSee('Target Weight (kg) = Target BMI × (Height in meters)²', false);
        $response->assertSee('Devine Formula', false);
        $response->assertSee('Hamwi Formula', false);
        $response->assertSee('Lean Body Mass &amp; Body Fat Goal Method', false);

        // Reference Table
        $response->assertSee('Target &amp; Ideal Weight Reference Table', false);
        $response->assertSee('5\'4" (163 cm)', false);
        $response->assertSee('5\'10" (178 cm)', false);
        $response->assertSee('6\'0" (183 cm)', false);

        // 6 FAQs
        $response->assertSee('How do I choose a realistic and healthy target weight?', false);
        $response->assertSee('What is the formula for calculating target weight from BMI?', false);
        $response->assertSee('What is the difference between BMI-based target weight and the Devine/Hamwi Ideal Body Weight (IBW) formulas?', false);
        $response->assertSee('How long will it take to reach my target goal weight?', false);
        $response->assertSee('How many calories should I eat per day to reach my target weight?', false);
        $response->assertSee('What is a safe and sustainable rate of weight loss per week?', false);

        // Schema.org Structured Data
        $response->assertSee('SoftwareApplication', false);
        $response->assertSee('FAQPage', false);

        // Cross-links
        $response->assertSee('href="/weight-loss-percentage-calculator"', false);
        $response->assertSee('href="/weight-loss-calculator"', false);
        $response->assertSee('href="/bmi-calculator"', false);
        $response->assertSee('href="/tdee-calculator"', false);
        $response->assertSee('href="/body-fat-calculator"', false);
    }
}
