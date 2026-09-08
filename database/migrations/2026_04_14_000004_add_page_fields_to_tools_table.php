<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tools', function (Blueprint $table) {
            $table->string('page_title')->nullable()->after('label');
            $table->text('page_intro')->nullable()->after('page_title');
            $table->string('page_how_heading')->nullable()->after('page_intro');
            $table->json('page_how_steps')->nullable()->after('page_how_heading');
            $table->string('page_features_heading')->nullable()->after('page_how_steps');
            $table->json('page_features')->nullable()->after('page_features_heading');
            $table->string('page_faq_heading')->nullable()->after('page_features');
            $table->json('page_faqs')->nullable()->after('page_faq_heading');
            $table->string('page_related_heading')->nullable()->after('page_faqs');
            $table->json('page_related_slugs')->nullable()->after('page_related_heading');
        });
    }

    public function down(): void
    {
        Schema::table('tools', function (Blueprint $table) {
            $table->dropColumn([
                'page_title',
                'page_intro',
                'page_how_heading',
                'page_how_steps',
                'page_features_heading',
                'page_features',
                'page_faq_heading',
                'page_faqs',
                'page_related_heading',
                'page_related_slugs',
            ]);
        });
    }
};
