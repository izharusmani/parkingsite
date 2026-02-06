<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSyncFieldsToParkingBookingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('parking_booking', function (Blueprint $table) {
            $table->string('sync_status')->default('pending')->after('payment_token');
            $table->unsignedBigInteger('local_id')->nullable()->after('sync_status');
            $table->unsignedBigInteger('server_id')->nullable()->after('local_id');
            $table->timestamp('last_sync_at')->nullable()->after('server_id');
            $table->boolean('is_offline')->default(false)->after('last_sync_at');
            $table->boolean('conflict_resolved')->default(false)->after('is_offline');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('parking_booking', function (Blueprint $table) {
            $table->dropColumn([
                'sync_status',
                'local_id',
                'server_id',
                'last_sync_at',
                'is_offline',
                'conflict_resolved',
            ]);
        });
    }
}
