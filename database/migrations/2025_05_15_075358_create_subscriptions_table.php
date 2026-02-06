<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubscriptionsTable extends Migration
{
    public function up()
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->Integer('user_id'); // User who subscribed
            $table->unsignedBigInteger('membership_plan_id'); // The plan they subscribed to

            $table->date('start_date');
            $table->date('end_date');
            
            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');

            $table->string('payment_method')->nullable(); // E.g., Razorpay, Stripe
            $table->string('transaction_id')->nullable();
            $table->decimal('paid_amount', 10, 2)->nullable();

            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('id')->on('app_users')->onDelete('cascade');
            $table->foreign('membership_plan_id')->references('id')->on('membership_plans')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('subscriptions');
    }
}
