<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMembershipPlansTable extends Migration
{
    public function up()
    {
        Schema::create('membership_plans', function (Blueprint $table) {
            $table->id();
            $table->Integer('space_id');          // Foreign key to parking_spaces
            $table->Integer('vehicle_type_id');   // Foreign key to vehicle_types
            $table->Integer('plan_type');                     // e.g. free, monthly, yearly
            $table->decimal('price', 10, 2);
            $table->integer('duration_days');                // E.g. 30 for monthly
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Foreign key constraints (optional)
            $table->foreign('space_id')->references('id')->on('parking_space')->onDelete('cascade');
            $table->foreign('vehicle_type_id')->references('id')->on('vehicle_type')->onDelete('cascade');
            $table->foreign('plan_type')->references('id')->on('membership_types')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('membership_plans');
    }
}