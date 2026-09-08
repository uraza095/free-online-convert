<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('tools')) {
            return;
        }

        DB::table('tools')
            ->whereIn('slug', [
                'tiktok-revenue-estimator',
                'tiktok-voice-generator',
                'tiktok-profile-viewer',
                'tiktok-profile-stats',
                'tiktok-video-downloader',
                'tiktok-mp3-downloader',
                'tiktok-thumbnail-downloader',
            ])
            ->delete();
    }

    public function down(): void {}
};
