<?php
// database/migrations/2024_01_01_update_transactions_table_for_toll_plaza.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Add new columns for Toll Plaza integration
            $table->string('msg_id')->nullable()->after('transaction_date');
            $table->string('org_id')->nullable()->after('msg_id');
            $table->string('txn_id')->nullable()->after('org_id');
            $table->string('type')->nullable()->after('txn_id'); // SyncTime, Hbt, FETCH, Query, DEBIT, PARKING_ENTRY, PARKING_EXIT
            $table->timestamp('request_timestamp')->nullable()->after('type');
            $table->timestamp('response_timestamp')->nullable()->after('request_timestamp');
            $table->json('request_payload')->nullable()->after('response_timestamp');
            $table->json('response_payload')->nullable()->after('request_payload');
            $table->string('tag_id')->nullable()->after('response_payload');
            $table->string('approval_num')->nullable()->after('tag_id');
            $table->string('fare_type')->nullable()->after('approval_num');
            $table->string('payment_mode')->nullable()->after('fare_type');
            $table->string('plaza_id')->nullable()->after('payment_mode');
            $table->string('lane_id')->nullable()->after('plaza_id');
            $table->string('resp_code')->nullable()->after('lane_id');
            $table->string('bank_reference')->nullable()->after('resp_code');

            // Add indexes for better performance
            $table->index(['msg_id', 'txn_id']);
            $table->index(['type']);
            $table->index(['tag_id']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Remove the added columns
            $table->dropColumn([
                'msg_id', 'org_id', 'txn_id', 'type', 'request_timestamp', 
                'response_timestamp', 'request_payload', 'response_payload',
                'tag_id', 'approval_num', 'fare_type', 'payment_mode', 
                'plaza_id', 'lane_id', 'resp_code', 'bank_reference'
            ]);
        });
    }
};