<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->Integer('parking_space_id')->nullable()->after('user_id');

            // Optional: Add foreign key constraint if parking_spaces table exists
            $table->foreign('parking_space_id')->references('id')->on('parking_space')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['parking_space_id']);
            $table->dropColumn('parking_space_id');
        });
    }
};
