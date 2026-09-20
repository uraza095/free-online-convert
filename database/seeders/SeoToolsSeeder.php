<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Platform;
use App\Models\Tool;

class SeoToolsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seo = Platform::updateOrCreate(
            ['key' => 'seo'],
            [
                'name' => 'SEO Tools',
                'icon' => 'fas fa-search',
                'is_active' => true,
                'sort_order' => 10
            ]
        );

        Tool::updateOrCreate(
            ['slug' => 'serp-preview'],
            [
                'platform_id' => $seo->id,
                'label' => 'SERP Preview & Google Snippet Simulator',
                'description' => 'Preview how your webpage title, description, and URL appear in Google Search desktop and mobile results.',
                'is_active' => true,
                'sort_order' => 1
            ]
        );
    }
}
