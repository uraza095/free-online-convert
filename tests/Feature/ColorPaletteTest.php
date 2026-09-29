<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ColorPaletteTest extends TestCase
{
    use RefreshDatabase;

    public function test_color_palette_page_renders_with_seo_metadata_themed_sections_faqs_and_cross_links(): void
    {
        $this->seed();

        $response = $this->get('/color/palette');

        $response->assertStatus(200);

        // SEO Title & Description
        $response->assertSee('Vintage Color Palette Generator - Retro, Pastel &amp; Neon Schemes', false);
        $response->assertSee('Generate authentic vintage, pastel, neon, and earthy color palettes', false);

        // Main H1 & Header elements
        $response->assertSee('Vintage Color Palette Generator &amp; Themed Color Schemes', false);
        $response->assertSee('Updated September 2026', false);

        // Themed Palette Section H2s
        $response->assertSee('Vintage &amp; Retro Color Palettes', false);
        $response->assertSee('Pastel &amp; Soft Aesthetic Color Palettes', false);
        $response->assertSee('Neon &amp; Cyberpunk Color Palettes', false);
        $response->assertSee('Earthy &amp; Nature-Inspired Color Palettes', false);

        // Example Swatches presence
        $response->assertSee('#4A2E18', false); // 1970s Vintage
        $response->assertSee('#0E7490', false); // 1950s Mid-Century
        $response->assertSee('#00F0FF', false); // Cyberpunk Cyan
        $response->assertSee('#1B4332', false); // Deep Forest Earthy
        $response->assertSee('#831843', false); // Sakura Pink Pastel

        // 5 FAQs
        $response->assertSee('How do I generate an authentic vintage or retro color palette?', false);
        $response->assertSee('What is the difference between vintage, pastel, neon, and earthy color palettes?', false);
        $response->assertSee('How do I export and use these color palettes in CSS or Tailwind CSS?', false);
        $response->assertSee('What is the 60-30-10 rule for color distribution?', false);
        $response->assertSee('Can I use these generated color palettes in commercial projects and branding?', false);

        // Schema.org Structured Data
        $response->assertSee('SoftwareApplication', false);
        $response->assertSee('FAQPage', false);
        $response->assertSee('https://free-online-convert.com/color/palette', false);

        // Internal Links
        $response->assertSee('href="/color-code-finder"', false);
        $response->assertSee('href="/pastel-color-generator"', false);
        $response->assertSee('href="/neon-color-generator"', false);
        $response->assertSee('href="/colors"', false);
    }

    public function test_palette_routes_and_aliases_render_successfully(): void
    {
        $this->seed();

        $this->get('/colors/palette')->assertStatus(200);
        $this->get('/palette')->assertStatus(200);
        $this->get('/vintage-color-palette-generator')->assertStatus(200);
    }

    public function test_colors_hub_and_related_tools_cross_link_to_palette_generator(): void
    {
        $this->seed();

        // Check Colors Category Hub
        $hubResponse = $this->get('/colors');
        $hubResponse->assertStatus(200);
        $hubResponse->assertSee('href="/color/palette"', false);
        $hubResponse->assertSee('href="/color-code-finder"', false);

        // Check Color Code Finder tool
        $finderResponse = $this->get('/color-code-finder');
        $finderResponse->assertStatus(200);
        $finderResponse->assertSee('href="/color/palette"', false);

        // Check Homepage
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('/color/palette', false);
    }
}
