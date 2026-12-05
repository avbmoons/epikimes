<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('title_ru')->nullable()->after('title');
            $table->string('description_ru')->nullable()->after('description');
        });

        Schema::table('items', function (Blueprint $table) {
            $table->string('title_ru')->nullable()->after('title');
            $table->string('description_ru')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['title_ru', 'description_ru']);
        });

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn(['title_ru', 'description_ru']);
        });
    }
};
