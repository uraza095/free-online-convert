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
        if (Schema::hasTable('platforms') && !Schema::hasColumn('platforms', 'views')) {
            Schema::table('platforms', function (Blueprint $table) {
                $table->unsignedBigInteger('views')->default(0)->index()->after('sort_order');
            });
        }

        if (Schema::hasTable('tools') && !Schema::hasColumn('tools', 'views')) {
            Schema::table('tools', function (Blueprint $table) {
                $table->unsignedBigInteger('views')->default(0)->index()->after('sort_order');
            });
        }

        if (Schema::hasTable('blogs') && !Schema::hasColumn('blogs', 'views')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->unsignedBigInteger('views')->default(0)->index()->after('is_published');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('platforms') && Schema::hasColumn('platforms', 'views')) {
            Schema::table('platforms', function (Blueprint $table) {
                $table->dropColumn('views');
            });
        }

        if (Schema::hasTable('tools') && Schema::hasColumn('tools', 'views')) {
            Schema::table('tools', function (Blueprint $table) {
                $table->dropColumn('views');
            });
        }

        if (Schema::hasTable('blogs') && Schema::hasColumn('blogs', 'views')) {
            Schema::table('blogs', function (Blueprint $table) {
                $table->dropColumn('views');
            });
        }
    }
};
