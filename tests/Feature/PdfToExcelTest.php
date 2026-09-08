<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PdfToExcelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seed the database before each test.
     */
    protected bool $seed = true;

    /**
     * Test that the PDF to Excel route returns a successful 200 status.
     */
    public function test_pdf_to_excel_tool_renders_successfully(): void
    {
        $response = $this->get('/tool-preview/pdf-to-excel');

        $response->assertStatus(200);
        $response->assertSee('PDF to Excel');
        $response->assertSee('Convert PDF tables and layout text into clean, structured Excel spreadsheets');
    }
}
