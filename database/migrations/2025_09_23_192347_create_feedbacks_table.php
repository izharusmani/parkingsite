<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeedbacksTable extends Migration
{
    public function up()
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id')->nullable(); // just int, no FK
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('parking_location')->nullable();
            $table->integer('rating');
            $table->string('title');
            $table->text('feedback');
            $table->enum('status', ['active', 'inactive', 'pending'])->default('active');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('feedbacks');
    }
}
