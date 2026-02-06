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
        Schema::create('pavtis', function (Blueprint $table) {
            $table->id();

            // Foreign key to challans table
            $table->unsignedBigInteger('challan_id')->unique();
            $table->foreign('challan_id')->references('id')->on('challans')->onDelete('cascade');

            // Payment info
            $table->decimal('amount_paid', 10, 2);
            $table->date('payment_date');
            $table->string('receipt_number')->unique();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pavtis');
    }
};
