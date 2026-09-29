<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HalfLifeCalculatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_half_life_calculator_renders_with_formula_examples_tables_faqs_and_cross_links(): void
    {
        $this->seed();

        $response = $this->get('/half-life-calculator');

        $response->assertStatus(200);

        // SEO Title & Description
        $response->assertSee('Half-Life Calculator - Formula, Decay Table &amp; Solvers', false);
        $response->assertSee('Calculate half-life, remaining amount, initial quantity, or decay time', false);

        // Main H1 & Badges
        $response->assertSee('Half-Life Calculator (Solve for Remaining Amount, Time &amp; Half-Life)', false);
        $response->assertSee('Updated September 2026', false);
        $response->assertSee('Physics &amp; Chemistry Calculator', false);

        // Formula section & H2
        $response->assertSee('The Half-Life Formula: How to Calculate Exponential Decay', false);
        $response->assertSee('N = N₀ &times; (1/2)^(t / T)', false);

        // 2 Worked Examples
        $response->assertSee('Step-by-Step Worked Examples', false);
        $response->assertSee('Example 1: Archaeology &amp; Carbon Dating', false);
        $response->assertSee('Example 2: Nuclear Medicine', false);

        // Reference Table & Schedule
        $response->assertSee('Radioactive Decay Reference Table &amp; Half-Life Schedule', false);
        $response->assertSee('Technetium-99m', false);
        $response->assertSee('Carbon-14', false);
        $response->assertSee('Uranium-238', false);
        $response->assertSee('Exponential Half-Life Depletion Schedule (0 to 10 Cycles)', false);

        // 6 FAQs
        $response->assertSee('What is the half-life formula and what do the variables mean?', false);
        $response->assertSee('How do you calculate how much of a substance is left after a certain time?', false);
        $response->assertSee('How many half-lives does it take for a substance or drug to reach zero?', false);
        $response->assertSee('What is the difference between half-life ($t_{1/2}$), decay constant ($\lambda$), and mean lifetime ($\tau$)?', false);
        $response->assertSee('Why is Carbon-14 dating only effective up to ~50,000 years?', false);
        $response->assertSee('Can external heat, pressure, or chemical bonding alter an element\'s half-life?', false);

        // Schema.org Structured Data
        $response->assertSee('SoftwareApplication', false);
        $response->assertSee('FAQPage', false);
        $response->assertSee('https://free-online-convert.com/half-life-calculator', false);

        // Cross-links
        $response->assertSee('href="/scientific-calculator"', false);
        $response->assertSee('href="/brick-wall-calculator"', false);
        $response->assertSee('href="/calculator"', false);
    }

    public function test_calculator_hub_cross_links_to_half_life_calculator(): void
    {
        $this->seed();

        $response = $this->get('/calculator');
        $response->assertStatus(200);
        $response->assertSee('href="/half-life-calculator"', false);
    }
}
