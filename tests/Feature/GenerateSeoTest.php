<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GenerateSeoTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    /**
     * Test that guests cannot access the Generate SEO endpoint.
     */
    public function test_guests_cannot_access_generate_seo(): void
    {
        $response = $this->postJson('/admin/tools/generate-seo', [
            'label' => 'PDF to PowerPoint',
            'description' => 'Convert PDF pages to PowerPoint slides',
        ]);

        $response->assertStatus(401);
    }

    /**
     * Test that an authenticated admin can successfully generate SEO metadata.
     */
    public function test_admin_can_generate_seo_successfully(): void
    {
        // Retrieve the seeded admin user
        $admin = User::query()->where('email', 'admin@tools.com')->firstOrFail();

        // Mock OpenAI completions endpoint
        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => json_encode([
                                'seo_title' => 'Mock SEO Title - ToolSpark',
                                'seo_description' => 'Mock SEO Description for utility ranking',
                                'seo_keywords' => 'mock, seo, rank',
                                'og_title' => 'Mock OG Title',
                                'og_description' => 'Mock OG Description',
                                'twitter_title' => 'Mock Twitter Title',
                                'twitter_description' => 'Mock Twitter Description',
                            ]),
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($admin)->postJson('/admin/tools/generate-seo', [
            'label' => 'PDF to PowerPoint',
            'description' => 'Convert PDF pages to PowerPoint slides',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'ok' => true,
            'result' => [
                'seo_title' => 'Mock SEO Title - ToolSpark',
                'seo_description' => 'Mock SEO Description for utility ranking',
                'seo_keywords' => 'mock, seo, rank',
                'og_title' => 'Mock OG Title',
                'og_description' => 'Mock OG Description',
                'twitter_title' => 'Mock Twitter Title',
                'twitter_description' => 'Mock Twitter Description',
            ],
        ]);
    }
}
