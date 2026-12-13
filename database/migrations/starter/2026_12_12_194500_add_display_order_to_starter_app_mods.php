<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('starter_app_mods', function (Blueprint $table): void {
            $table->unsignedInteger('display_order')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('starter_app_mods', function (Blueprint $table): void {
            $table->dropColumn('display_order');
        });
    }
};
