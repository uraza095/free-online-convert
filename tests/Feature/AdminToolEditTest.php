<?php

namespace Tests\Feature;

use App\Models\Platform;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminToolEditTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_admin_can_view_tool_edit_page(): void
    {
        $admin = User::query()->where('email', 'admin@tools.com')->firstOrFail();
        $tool = Tool::query()->first();

        if (! $tool) {
            $platform = Platform::query()->firstOrCreate(['key' => 'pdf', 'label' => 'PDF Tools']);
            $tool = Tool::query()->create([
                'platform_id' => $platform->id,
                'slug' => 'test-tool',
                'label' => 'Test Tool',
                'is_active' => true,
            ]);
        }

        $response = $this->actingAs($admin)->get("/admin/tools/{$tool->id}/edit");
        $response->assertStatus(200);
        $response->assertSee('Schema Markup (JSON-LD)');
    }

    public function test_admin_can_view_category_edit_page(): void
    {
        $admin = User::query()->where('email', 'admin@tools.com')->firstOrFail();
        $category = Platform::query()->first();

        if (! $category) {
            $category = Platform::query()->create(['key' => 'pdf', 'label' => 'PDF Tools']);
        }

        $response = $this->actingAs($admin)->get("/admin/categories/{$category->id}/edit");
        $response->assertStatus(200);
        $response->assertSee('Schema Markup (JSON-LD)');
    }
}
