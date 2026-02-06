<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosRefundsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pos_refunds', function (Blueprint $table) {
            $table->id();

            // Link to original transaction
            $table->unsignedBigInteger('pos_transaction_id')->index();
            $table->foreign('pos_transaction_id')->references('id')->on('pos_transactions')->onDelete('cascade');

            // Refund details
            $table->decimal('refund_amount', 10, 2);
            $table->string('refund_reason')->nullable();
            $table->string('refund_status')->default('pending'); // pending, processed, rejected
            $table->string('refund_reference')->nullable(); // from Mosambee
            $table->timestamp('refunded_at')->nullable();

            // Optional dispute/chargeback info
            $table->string('chargeback_status')->nullable(); // e.g., raised, resolved
            $table->text('chargeback_notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_refunds');
    }
}
