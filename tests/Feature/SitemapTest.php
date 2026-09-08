<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $sitemapDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->sitemapDir = storage_path('app/sitemaps');
        $this->cleanSitemaps();
    }

    protected function tearDown(): void
    {
        $this->cleanSitemaps();
        parent::tearDown();
    }

    protected function cleanSitemaps(): void
    {
        if (File::isDirectory($this->sitemapDir)) {
            File::cleanDirectory($this->sitemapDir);
        }
    }

    /**
     * Test that guests cannot trigger sitemap generation.
     */
    public function test_guests_cannot_trigger_sitemap_generation(): void
    {
        $response = $this->post('/admin/sitemap/generate');
        $response->assertRedirect('/login');
    }

    /**
     * Test that sitemap.xml returns 404 when not yet generated.
     */
    public function test_sitemap_returns_404_when_not_generated(): void
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(404);
    }

    /**
     * Test that sitemap generation works and correct URLs are generated.
     */
    public function test_admin_can_generate_sitemap_successfully(): void
    {
        $admin = User::query()->where('email', 'admin@tools.com')->firstOrFail();

        // Let's set the APP_URL to a specific test URL
        config(['app.url' => 'https://toolspark.ai']);

        $response = $this->actingAs($admin)->post('/admin/sitemap/generate');

        $response->assertRedirect();
        $response->assertSessionHas('status', 'Sitemap generated.');

        // Check if index file exists
        $indexPath = $this->sitemapDir . '/sitemap.xml';
        $this->assertFileExists($indexPath);

        // Fetch index sitemap
        $indexResponse = $this->get('/sitemap.xml');
        $indexResponse->assertStatus(200);
        $indexResponse->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $indexXml = file_get_contents($indexResponse->getFile()->getPathname());
        $this->assertStringContainsString('<sitemapindex', $indexXml);
        $this->assertStringContainsString('https://toolspark.ai/sitemaps/', $indexXml);
        $this->assertStringNotContainsString('localhost', $indexXml);

        // Check if category sitemaps exist and are accessible
        $files = File::files($this->sitemapDir);
        $categoryFiles = array_filter($files, fn($file) => $file->getFilename() !== 'sitemap.xml');
        $this->assertNotEmpty($categoryFiles);

        foreach ($categoryFiles as $file) {
            $key = pathinfo($file->getFilename(), PATHINFO_FILENAME);
            $categoryResponse = $this->get("/sitemaps/{$key}.xml");
            $categoryResponse->assertStatus(200);
            $categoryResponse->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

            $categoryXml = file_get_contents($categoryResponse->getFile()->getPathname());
            $this->assertStringContainsString('<urlset', $categoryXml);
            $this->assertStringContainsString('https://toolspark.ai/', $categoryXml);
            $this->assertStringNotContainsString('localhost', $categoryXml);
        }
    }
}
