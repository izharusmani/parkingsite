<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parking_space', function (Blueprint $table) {
            $table->string('sync_status')->default('pending')->after('updated_at');
            $table->boolean('is_offline')->default(false)->after('sync_status');
            $table->unsignedInteger('sync_attempts')->default(0)->after('is_offline');
            $table->timestamp('last_sync_attempt')->nullable()->after('sync_attempts');
            $table->unsignedBigInteger('server_id')->nullable()->after('last_sync_attempt');
        });
    }

    public function down(): void
    {
        Schema::table('parking_space', function (Blueprint $table) {
            $table->dropColumn([
                'sync_status',
                'is_offline',
                'sync_attempts',
                'last_sync_attempt',
                'server_id'
            ]);
        });
    }
};
