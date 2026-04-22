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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('log_name')->default('default')->index(); // e.g., 'auth', 'orders', 'debug'
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('description'); // e.g., "Updated profile"
            $table->json('properties')->nullable();
            $table->string('url');         // URL visited
            $table->string('method');      // GET, POST, etc.
            $table->string('ip_address');
            $table->string('user_agent');  // Browser/Device info
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
