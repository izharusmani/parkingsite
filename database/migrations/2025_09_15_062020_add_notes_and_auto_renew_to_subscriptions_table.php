<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('transaction_id');
            $table->boolean('auto_renew')->default(false)->after('notes');
        });
    }

    public function down()
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->dropColumn('notes');
            $table->dropColumn('auto_renew');
        });
    }
};