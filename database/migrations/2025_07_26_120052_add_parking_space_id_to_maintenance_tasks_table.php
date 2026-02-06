<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParkingSpaceIdToMaintenanceTasksTable extends Migration
{
    public function up()
    {
        Schema::table('maintenance_tasks', function (Blueprint $table) {
            $table->Integer('parking_space_id')->after('id')->nullable();

            $table->foreign('parking_space_id')
                  ->references('id')
                  ->on('parking_space') // or 'parking_space_details' if you're using that
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('maintenance_tasks', function (Blueprint $table) {
            $table->dropForeign(['parking_space_id']);
            $table->dropColumn('parking_space_id');
        });
    }
}
