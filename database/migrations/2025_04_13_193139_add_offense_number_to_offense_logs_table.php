<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('offense_logs', function (Blueprint $table) {
            $table->string('offense_number')->nullable()->after('id'); // remove unique() for now
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('offense_logs', function (Blueprint $table) {
            $table->dropColumn('offense_number');
        });
    }
};
