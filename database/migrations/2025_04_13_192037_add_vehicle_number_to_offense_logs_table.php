<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVehicleNumberToOffenseLogsTable extends Migration
{
    public function up()
    {
        Schema::table('offense_logs', function (Blueprint $table) {
            // Adding the 'vehicle_number' column as a string
            $table->string('vehicle_number')->nullable()->after('offense_type_id'); 
        });
    }

    public function down()
    {
        Schema::table('offense_logs', function (Blueprint $table) {
            // Dropping the 'vehicle_number' column in case of rollback
            $table->dropColumn('vehicle_number');
        });
    }
}
