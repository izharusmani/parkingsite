<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Added fields only
            $table->string('tid')->nullable()->comment('Added for vehicle tid field');
            $table->string('result')->nullable()->comment('Added for API response result (SUCCESS/FAILURE)');
            $table->string('err_code')->nullable()->comment('Added for error code from API');
            $table->string('sett_currency')->nullable()->comment('Added for settlement currency');
            $table->string('api_version')->nullable()->comment('Added for API version tracking');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn([
                'tid',
                'result',
                'err_code',
                'sett_currency',
                'api_version',
            ]);
        });
    }
};
