<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffenseLogsTable extends Migration
{
    public function up()
    {
        Schema::create('offense_logs', function (Blueprint $table) {
            $table->id();
            $table->time('offense_time');
            $table->date('offense_date');
            $table->string('location')->nullable();
            $table->string('ocr_image_path')->nullable();
            
            // Foreign key to offense_types table
            $table->unsignedBigInteger('offense_type_id');
            $table->foreign('offense_type_id')->references('id')->on('offense_types')->onDelete('cascade');

            $table->string('photo_path')->nullable();

            // Towing charge from the parking site
            $table->decimal('towing_charge', 10, 2)->default(0);

            // Foreign key to parking_spaces table
            $table->integer('parking_space_id');
            $table->foreign('parking_space_id')->references('id')->on('parking_space')->onDelete('cascade');

            // Who logged the offense (user/admin)
            $table->integer('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('offense_logs');
    }
}
