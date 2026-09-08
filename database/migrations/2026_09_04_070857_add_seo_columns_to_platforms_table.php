<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('platforms', function (Blueprint $table) {
            $table->string('page_title')->nullable()->after('label');
            $table->text('page_intro')->nullable()->after('page_title');
            $table->longText('rich_content')->nullable()->after('description');
            $table->string('seo_title')->nullable()->after('rich_content');
            $table->text('seo_description')->nullable()->after('seo_title');
            $table->text('seo_keywords')->nullable()->after('seo_description');
            $table->string('seo_canonical_url')->nullable()->after('seo_keywords');
            $table->string('seo_robots')->nullable()->after('seo_canonical_url');
            $table->string('og_title')->nullable()->after('seo_robots');
            $table->text('og_description')->nullable()->after('og_title');
            $table->string('og_image_url')->nullable()->after('og_description');
            $table->string('twitter_title')->nullable()->after('og_image_url');
            $table->text('twitter_description')->nullable()->after('twitter_title');
            $table->string('twitter_image_url')->nullable()->after('twitter_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('platforms', function (Blueprint $table) {
            $table->dropColumn([
                'page_title',
                'page_intro',
                'rich_content',
                'seo_title',
                'seo_description',
                'seo_keywords',
                'seo_canonical_url',
                'seo_robots',
                'og_title',
                'og_description',
                'og_image_url',
                'twitter_title',
                'twitter_description',
                'twitter_image_url',
            ]);
        });
    }
};
