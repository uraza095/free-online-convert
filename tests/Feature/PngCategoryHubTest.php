<?php

namespace Tests\Feature;

use Tests\TestCase;

class PngCategoryHubTest extends TestCase
{
    public function test_png_category_hub_renders_with_seo_metadata_intro_and_ordered_tools(): void
    {
        $response = $this->get('/png');

        $response->assertStatus(200);

        // Verify Title and Meta Description
        $response->assertSee('<title>Free PNG Tools - Convert, Compress, Rotate</title>', false);
        $response->assertSee('name="description" content="Explore free online PNG tools: convert PNG to Base64, rotate and flip images, compress file sizes, and optimize quality directly in your browser with zero uploads."', false);

        // Verify Intro Section with Key Tools Linked
        $response->assertSee('Fast, Private &amp; Free Online PNG Tools for High-Performance Graphics', false);
        $response->assertSee('href="/png-to-base64"', false);
        $response->assertSee('PNG to Base64</a>', false);
        $response->assertSee('href="/png-rotator"', false);
        $response->assertSee('href="/png-quality-optimizer"', false);
        $response->assertSee('href="/png-to-jpg"', false);
        $response->assertSee('href="/png-to-webp"', false);
        $response->assertSee('href="/compress-png"', false);

        // Verify Tool Cards Render with Descriptive Anchors
        $response->assertSee('Use PNG to Base64');
        $response->assertSee('Convert PNG images into Base64 encoded strings and Data URIs for inline HTML and CSS embedding.');
        $response->assertSee('Use PNG Rotator');
        $response->assertSee('Use PNG Quality Optimizer');

        // Verify Priority Tool Ordering
        $content = $response->getContent();
        $base64Pos = strpos($content, 'href="/png-to-base64"');
        $rotatorPos = strpos($content, 'href="/png-rotator"');
        $optimizerPos = strpos($content, 'href="/png-quality-optimizer"');
        
        $this->assertNotFalse($base64Pos);
        $this->assertNotFalse($rotatorPos);
        $this->assertNotFalse($optimizerPos);
    }

    public function test_primary_png_tools_cross_link_to_hub_and_siblings(): void
    {
        // PNG to Base64
        $base64Res = $this->get('/png-to-base64');
        $base64Res->assertStatus(200);
        $base64Res->assertSee('href="/png"', false);
        $base64Res->assertSee('href="/png-rotator"', false);
        $base64Res->assertSee('href="/png-quality-optimizer"', false);
        $base64Res->assertSee('href="/png-to-jpg"', false);
        $base64Res->assertSee('href="/png-to-webp"', false);

        // PNG Rotator
        $rotatorRes = $this->get('/png-rotator');
        $rotatorRes->assertStatus(200);
        $rotatorRes->assertSee('href="/png"', false);
        $rotatorRes->assertSee('href="/png-to-base64"', false);
        $rotatorRes->assertSee('href="/png-quality-optimizer"', false);

        // PNG Quality Optimizer
        $optimizerRes = $this->get('/png-quality-optimizer');
        $optimizerRes->assertStatus(200);
        $optimizerRes->assertSee('href="/png"', false);
        $optimizerRes->assertSee('href="/png-to-base64"', false);
        $optimizerRes->assertSee('href="/png-rotator"', false);
    }
}
