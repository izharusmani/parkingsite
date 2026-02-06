<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOffenseTypesTable extends Migration
{
    public function up()
    {
        Schema::create('offense_types', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "No Parking", "Blocking Driveway"
            $table->text('description')->nullable(); // Optional: description of offense
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('offense_types');
    }
}
