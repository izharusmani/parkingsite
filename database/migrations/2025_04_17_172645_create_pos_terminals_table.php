<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosTerminalsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pos_terminals', function (Blueprint $table) {
            $table->id();
            
            $table->string('terminal_id')->unique(); // TID
            $table->string('merchant_id')->nullable(); // MID
            $table->string('store_id')->nullable();
            $table->string('location')->nullable();
            $table->string('assigned_to')->nullable(); // Operator name
            $table->string('assigned_role')->nullable(); // Role: cashier, manager etc.
            $table->string('status')->default('active'); // active, inactive, faulty, etc.
            $table->text('notes')->nullable(); // Extra notes about the device
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_terminals');
    }
}
