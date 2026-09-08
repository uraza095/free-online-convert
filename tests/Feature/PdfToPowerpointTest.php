<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PdfToPowerpointTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seed the database before each test.
     */
    protected bool $seed = true;

    /**
     * Test that the PDF to PowerPoint route returns a successful 200 status.
     */
    public function test_pdf_to_powerpoint_tool_renders_successfully(): void
    {
        $response = $this->get('/tool-preview/pdf-to-powerpoint');

        $response->assertStatus(200);
        $response->assertSee('PDF to PowerPoint');
        $response->assertSee('Convert PDF files into premium, editable PowerPoint (.pptx) presentations');
    }
}
