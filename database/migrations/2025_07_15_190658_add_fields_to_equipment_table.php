<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->string('model')->nullable()->after('name');
            $table->string('serial_no')->nullable()->after('model');
            $table->string('location')->nullable()->after('serial_no');
            $table->enum('status', ['active', 'inactive', 'maintenance'])->default('active')->after('location');
        });
    }

    public function down()
    {
        Schema::table('equipment', function (Blueprint $table) {
            $table->dropColumn(['model', 'serial_no', 'location', 'status']);
        });
    }
};