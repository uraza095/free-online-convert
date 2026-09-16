<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ViewTrackerService
{
    /**
     * Record a view for an entity (tool, platform, blog).
     */
    public static function record(string $type, int $id, $modelQuery): void
    {
        try {
            $sessionKey = "viewed_{$type}_{$id}";
            if (!request()->session()->has($sessionKey)) {
                request()->session()->put($sessionKey, true);

                // Increment lifetime counter on model
                $modelQuery->increment('views');

                // Increment daily views counter
                if (Schema::hasTable('daily_views')) {
                    $today = Carbon::today()->toDateString();
                    $now = Carbon::now();

                    DB::statement("
                        INSERT INTO daily_views (view_date, viewable_type, viewable_id, views, created_at, updated_at)
                        VALUES (?, ?, ?, 1, ?, ?)
                        ON DUPLICATE KEY UPDATE views = views + 1, updated_at = VALUES(updated_at)
                    ", [$today, $type, $id, $now, $now]);
                }
            }
        } catch (\Throwable) {
            // gracefully ignore
        }
    }
}
