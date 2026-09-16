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
        if (!Schema::hasTable('daily_views')) {
            Schema::create('daily_views', function (Blueprint $table) {
                $table->id();
                $table->date('view_date')->index();
                $table->string('viewable_type', 30)->index(); // 'tool', 'platform', 'blog'
                $table->unsignedBigInteger('viewable_id')->nullable()->index();
                $table->unsignedBigInteger('views')->default(0);
                $table->timestamps();

                $table->unique(['view_date', 'viewable_type', 'viewable_id'], 'daily_views_unique_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_views');
    }
};
