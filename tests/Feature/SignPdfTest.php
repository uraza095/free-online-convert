<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SignPdfTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seed the database before each test.
     */
    protected bool $seed = true;

    /**
     * Test that the Sign PDF route returns a successful 200 status.
     */
    public function test_sign_pdf_tool_renders_successfully(): void
    {
        $response = $this->get('/tool-preview/sign-pdf');

        $response->assertStatus(200);
        $response->assertSee('Sign PDF');
        $response->assertSee('Sign PDF documents online');
    }
}
