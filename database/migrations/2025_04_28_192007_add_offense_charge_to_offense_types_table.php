<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOffenseChargeToOffenseTypesTable extends Migration
{
    public function up()
    {
        Schema::table('offense_types', function (Blueprint $table) {
            $table->decimal('offense_charge', 10, 2)->after('name')->nullable();
            // Adjust 'after' based on where you want it (after 'name' or wherever appropriate)
        });
    }

    public function down()
    {
        Schema::table('offense_types', function (Blueprint $table) {
            $table->dropColumn('offense_charge');
        });
    }
}
