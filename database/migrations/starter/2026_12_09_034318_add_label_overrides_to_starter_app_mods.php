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
        Schema::table('starter_app_mods', function (Blueprint $table) {
            $table->boolean('custom_name')->default(false);
            $table->boolean('custom_desc')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('starter_app_mods', function (Blueprint $table) {
            $table->dropColumn(['custom_name', 'custom_desc']);
        });
    }
};
