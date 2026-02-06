<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePosTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pos_transactions', function (Blueprint $table) {
            $table->id();

            // Transaction Details
            $table->string('order_id')->index();
            $table->decimal('amount', 10, 2);
            $table->string('currency')->default('INR');
            $table->string('payment_mode')->nullable(); // Card, UPI, Wallet
            $table->string('customer_name')->nullable();
            $table->string('customer_contact')->nullable();
            $table->text('notes')->nullable();

            // Merchant & Business Info
            $table->string('merchant_id')->nullable(); // MID
            $table->string('store_id')->nullable();
            $table->string('location')->nullable();
            $table->string('terminal_id')->nullable(); // TID
            $table->string('operator_name')->nullable();
            $table->string('operator_role')->nullable();

            // Payment Methods & Authorization
            $table->string('tokenized_card')->nullable(); // Tokenized card (RBI compliant)
            $table->string('upi_id')->nullable();
            $table->string('wallet_info')->nullable();
            $table->string('authorization_type')->nullable(); // OTP, PIN, etc.

            // Receipt & Settlement Info
            $table->string('transaction_reference')->nullable();
            $table->string('authorization_code')->nullable();
            $table->string('settlement_status')->nullable(); // Settled, Pending
            $table->json('receipt_data')->nullable();

            // Additional useful fields
            $table->string('status')->nullable(); // success, failed, pending
            $table->timestamp('payment_time')->nullable();
            $table->ipAddress('device_ip')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pos_transactions');
    }
}
