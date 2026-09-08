<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WordToPdfTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seed the database before each test.
     */
    protected bool $seed = true;

    /**
     * Test that the Word to PDF route returns a successful 200 status.
     */
    public function test_word_to_pdf_tool_renders_successfully(): void
    {
        $response = $this->get('/tool-preview/word-to-pdf');

        $response->assertStatus(200);
        $response->assertSee('Word to PDF');
        $response->assertSee('Convert Microsoft Word documents (.docx) into secure, professional PDF files');
    }
}
