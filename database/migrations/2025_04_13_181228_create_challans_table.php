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
        Schema::create('challans', function (Blueprint $table) {
            $table->id();

            // Foreign key to offense_logs table
            $table->unsignedBigInteger('offense_log_id')->unique();
            $table->foreign('offense_log_id')->references('id')->on('offense_logs')->onDelete('cascade');

            // Challan details
            $table->string('challan_number')->unique();
            $table->enum('status', ['pending', 'paid'])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('challans');
    }
};
