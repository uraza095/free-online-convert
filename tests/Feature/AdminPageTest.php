<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminPageTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_guests_cannot_access_admin_pages(): void
    {
        $response = $this->get('/admin/pages');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_pages_index_and_auto_seeds(): void
    {
        $admin = User::query()->where('email', 'admin@tools.com')->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin/pages');
        $response->assertStatus(200);
        $response->assertSee('Pages Management');
        $response->assertSee('Privacy Policy');
        $response->assertSee('About Us');

        $this->assertDatabaseHas('pages', ['slug' => 'privacy-policy']);
        $this->assertDatabaseHas('pages', ['slug' => 'about']);
        $this->assertDatabaseHas('pages', ['slug' => 'terms-of-service']);
    }

    public function test_admin_can_edit_page(): void
    {
        $admin = User::query()->where('email', 'admin@tools.com')->firstOrFail();

        $page = Page::query()->create([
            'slug' => 'test-page',
            'name' => 'Test Page',
            'path' => '/test-page',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get("/admin/pages/{$page->id}/edit");
        $response->assertStatus(200);
        $response->assertSee('Page Information: Test Page');

        $updateResponse = $this->actingAs($admin)->put("/admin/pages/{$page->id}", [
            'name' => 'Updated Page Name',
            'path' => '/updated-test-page',
            'description' => 'Test page description',
            'seo_title' => 'Updated SEO Title',
            'seo_description' => 'Updated SEO Description',
            'is_active' => 1,
        ]);

        $updateResponse->assertRedirect(route('admin.pages.edit', $page));
        $updateResponse->assertSessionHas('status', 'Page updated successfully.');
        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'name' => 'Updated Page Name',
            'seo_title' => 'Updated SEO Title',
        ]);
    }

    public function test_pages_sitemap_included_in_sitemap_index(): void
    {
        $admin = User::query()->where('email', 'admin@tools.com')->firstOrFail();
        config(['app.url' => 'https://toolspark.ai']);

        $page = Page::query()->create([
            'slug' => 'privacy-policy',
            'name' => 'Privacy Policy',
            'path' => '/privacy-policy',
            'is_active' => true,
        ]);

        $this->actingAs($admin)->post('/admin/sitemap/generate');

        $sitemapDir = storage_path('app/sitemaps');
        $pagesXmlPath = $sitemapDir . '/pages.xml';
        $this->assertFileExists($pagesXmlPath);

        $pagesXml = file_get_contents($pagesXmlPath);
        $this->assertStringContainsString('https://toolspark.ai/privacy-policy', $pagesXml);

        $indexXml = file_get_contents($sitemapDir . '/sitemap.xml');
        $this->assertStringContainsString('https://toolspark.ai/sitemaps/pages.xml', $indexXml);
    }
}
