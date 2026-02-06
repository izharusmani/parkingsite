<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAmountPaidToChallansTable extends Migration
{
    public function up()
    {
        Schema::table('challans', function (Blueprint $table) {
            // Adding the 'amount_paid' column as a decimal with 2 digits after the decimal
            $table->decimal('amount_paid', 10, 2)->default(0.00)->after('status'); 
        });
    }

    public function down()
    {
        Schema::table('challans', function (Blueprint $table) {
            // Dropping the 'amount_paid' column in case of rollback
            $table->dropColumn('amount_paid');
        });
    }
}
