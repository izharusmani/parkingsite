<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('faq', function (Blueprint $table) {
            $table->foreignId('faq_category_id')
                  ->nullable()
                  ->constrained('faq_categories')
                  ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('faq', function (Blueprint $table) {
            $table->dropForeign(['faq_category_id']);
            $table->dropColumn('faq_category_id');
        });
    }
};
