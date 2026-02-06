<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSyncFieldsToMembershipBuyTable extends Migration
{
    public function up()
    {
        Schema::table('membership_buy', function (Blueprint $table) {
            $table->string('sync_status')->default('pending')->after('payment_type');
            $table->integer('server_id')->nullable()->after('sync_status');
            $table->integer('sync_attempts')->default(0)->after('server_id');
            $table->timestamp('last_sync_attempt')->nullable()->after('sync_attempts');
            $table->boolean('is_offline')->default(false)->after('last_sync_attempt');
            $table->timestamp('last_sync_at')->nullable()->after('is_offline');
            
            $table->index(['sync_status', 'sync_attempts']);
            $table->index('server_id');
            $table->index('is_offline');
            $table->index(['status', 'end_at']); // For active membership queries
        });
    }

    public function down()
    {
        Schema::table('membership_buy', function (Blueprint $table) {
            $table->dropColumn([
                'sync_status', 
                'server_id', 
                'sync_attempts', 
                'last_sync_attempt', 
                'is_offline',
                'last_sync_at'
            ]);
        });
    }
}