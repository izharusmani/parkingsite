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
        Schema::table('maintenance_tasks', function (Blueprint $table) {
            $table->boolean('is_escalated')->default(false);
            $table->unsignedBigInteger('escalated_to')->nullable();
            $table->timestamp('escalated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('maintenance_tasks', function (Blueprint $table) {
            //
        });
    }
};
