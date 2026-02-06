<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('rate_chart', function (Blueprint $table) {
            $table->foreign('vehicle_id')->references('id')->on('vehicle_type')->onDelete('cascade');
            $table->foreign('parking_space')->references('id')->on('parking_space')->onDelete('set null');
            $table->foreign('parking_hours')->references('id')->on('parking_hours')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('rate_chart', function (Blueprint $table) {
            $table->dropForeign(['vehicle_id']);
            $table->dropForeign(['parking_space']);
            $table->dropForeign(['parking_hours']);
        });
    }
};
