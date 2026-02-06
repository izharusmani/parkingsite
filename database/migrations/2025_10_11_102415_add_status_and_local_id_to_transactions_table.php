<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Add local_id and status columns
            $table->unsignedBigInteger('local_id')->nullable()->after('server_id');
            $table->string('status')->default('pending')->after('local_id');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['local_id', 'status']);
        });
    }
};
