<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('parking_space', function (Blueprint $table) {
            $table->string('imageUri')->nullable()->after('title'); // Adjust 'after' as needed
        });
    }

    public function down(): void
    {
        Schema::table('parking_space', function (Blueprint $table) {
            $table->dropColumn('imageUri');
        });
    }
};

