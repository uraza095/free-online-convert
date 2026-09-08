<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PdfWatermarkTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seed the database before each test.
     */
    protected bool $seed = true;

    /**
     * Test that the PDF Watermark route returns a successful 200 status.
     */
    public function test_pdf_watermark_tool_renders_successfully(): void
    {
        $response = $this->get('/tool-preview/pdf-watermark');

        $response->assertStatus(200);
        $response->assertSee('PDF Watermark');
        $response->assertSee('Apply customizable text or image logos onto PDF documents');
    }
}
