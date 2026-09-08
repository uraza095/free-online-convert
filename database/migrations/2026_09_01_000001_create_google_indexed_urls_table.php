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
        Schema::create('google_indexed_urls', function (Blueprint $table) {
            $table->id();
            $table->string('url', 500)->unique();
            $table->string('type', 50)->default('URL_UPDATED');
            $table->string('status', 50)->default('submitted'); // submitted, error
            $table->text('response_message')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('google_indexed_urls');
    }
};
