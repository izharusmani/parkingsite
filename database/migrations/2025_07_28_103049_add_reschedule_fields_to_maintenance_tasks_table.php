<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('maintenance_tasks', function (Blueprint $table) {
            $table->date('rescheduled_date')->nullable()->after('escalated_at');
            $table->text('rescheduled_reason')->nullable()->after('rescheduled_date');
            $table->Integer('rescheduled_by')->nullable()->after('rescheduled_reason');

            $table->foreign('rescheduled_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('maintenance_tasks', function (Blueprint $table) {
            $table->dropForeign(['rescheduled_by']);
            $table->dropColumn(['rescheduled_date', 'rescheduled_reason', 'rescheduled_by']);
        });
    }

};
