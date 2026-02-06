<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOffenseNameAndReasonToOffenseLogsTable extends Migration
{
    public function up()
    {
        Schema::table('offense_logs', function (Blueprint $table) {
            // Adding offense_name and offense_reason fields
            $table->string('offense_name')->nullable()->after('id'); // You can adjust the position as needed
            $table->text('offense_reason')->nullable()->after('offense_name');
        });
    }

    public function down()
    {
        Schema::table('offense_logs', function (Blueprint $table) {
            // Dropping the fields if the migration is rolled back
            $table->dropColumn(['offense_name', 'offense_reason']);
        });
    }
}
