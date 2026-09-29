<?php

namespace Database\Seeders;

use App\Models\Platform;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@tools.com')->first();
        if (! $admin) {
            User::query()->create([
                'name' => 'Admin',
                'email' => 'admin@tools.com',
                'password' => 'admin@tools',
                'is_admin' => true,
            ]);
        } else {
            $admin->forceFill([
                'is_admin' => true,
            ])->save();
        }

        $platforms = config('social_tools', []);

        foreach ($platforms as $platformIndex => $platform) {
            $platformModel = Platform::query()->updateOrCreate(
                ['key' => $platform['key']],
                [
                    'label' => $platform['label'],
                    'description' => $platform['description'] ?? null,
                    'sort_order' => $platformIndex,
                ],
            );

            foreach (($platform['tools'] ?? []) as $toolIndex => $tool) {
                Tool::query()->updateOrCreate(
                    ['slug' => $tool['slug']],
                    [
                        'platform_id' => $platformModel->id,
                        'label' => $tool['label'],
                        'description' => $tool['description'] ?? null,
                        'seo_title' => $tool['seo_title'] ?? null,
                        'seo_description' => $tool['seo_description'] ?? null,
                        'is_active' => true,
                        'sort_order' => $toolIndex,
                    ],
                );
            }
        }
    }
}
