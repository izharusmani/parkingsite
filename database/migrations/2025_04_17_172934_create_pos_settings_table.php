<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosSettingsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pos_settings', function (Blueprint $table) {
            $table->id();

            // API Credentials & Configuration
            $table->string('api_key')->nullable();
            $table->string('api_secret')->nullable();
            $table->string('base_url')->nullable(); // e.g., https://api.mosambee.in
            $table->enum('mode', ['sandbox', 'live'])->default('sandbox');

            // Other Integration Flags
            $table->boolean('enable_pos')->default(true); // Toggle integration on/off
            $table->text('notes')->nullable(); // Internal notes or instructions

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_settings');
    }
}
