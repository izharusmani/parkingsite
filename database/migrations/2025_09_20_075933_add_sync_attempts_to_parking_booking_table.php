<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('parking_booking', function (Blueprint $table) {
            $table->unsignedInteger('sync_attempts')->default(0)->after('sync_status');
            $table->timestamp('last_sync_attempt')->nullable()->after('sync_attempts');
        });
    }

    public function down()
    {
        Schema::table('parking_booking', function (Blueprint $table) {
            $table->dropColumn(['sync_attempts', 'last_sync_attempt']);
        });
    }
};
