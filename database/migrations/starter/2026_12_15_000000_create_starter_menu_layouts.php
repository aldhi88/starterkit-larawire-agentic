<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('starter_menu_layouts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('app_id')->constrained('starter_apps')->cascadeOnDelete();
            $table->foreignId('client_role_id')->nullable()->constrained('starter_client_roles')->cascadeOnDelete();
            // A non-null scope also makes the shared layout unique on MySQL and SQLite.
            $table->string('scope', 32);
            $table->json('overrides');
            $table->timestamps();
            $table->unique(['app_id', 'scope']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('starter_menu_layouts');
    }
};
