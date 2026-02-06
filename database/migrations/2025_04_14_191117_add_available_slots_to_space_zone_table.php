<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('space_zone', function (Blueprint $table) {
            $table->unsignedInteger('available_slots')->default(0)->after('max_slots');
        });
    }

    public function down(): void
    {
        Schema::table('space_zone', function (Blueprint $table) {
            $table->dropColumn('available_slots');
        });
    }
};
