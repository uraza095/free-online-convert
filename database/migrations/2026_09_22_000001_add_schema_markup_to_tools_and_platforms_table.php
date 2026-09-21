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
        if (Schema::hasTable('tools') && ! Schema::hasColumn('tools', 'schema_markup')) {
            Schema::table('tools', function (Blueprint $table) {
                $table->longText('schema_markup')->nullable()->after('twitter_image_url');
            });
        }

        if (Schema::hasTable('platforms') && ! Schema::hasColumn('platforms', 'schema_markup')) {
            Schema::table('platforms', function (Blueprint $table) {
                $table->longText('schema_markup')->nullable()->after('twitter_image_url');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('tools') && Schema::hasColumn('tools', 'schema_markup')) {
            Schema::table('tools', function (Blueprint $table) {
                $table->dropColumn('schema_markup');
            });
        }

        if (Schema::hasTable('platforms') && Schema::hasColumn('platforms', 'schema_markup')) {
            Schema::table('platforms', function (Blueprint $table) {
                $table->dropColumn('schema_markup');
            });
        }
    }
};
