<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Independent tables allow existing roles to keep their grants without a backfill.
        Schema::create('starter_module_groups', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('revision')->default(1);
            $this->auditColumns($table);
        });
        Schema::create('starter_group_modules', function (Blueprint $table): void {
            $table->foreignId('module_group_id')->constrained('starter_module_groups')->cascadeOnDelete();
            $table->foreignId('app_mod_id')->constrained('starter_app_mods')->cascadeOnDelete();
            $table->primary(['module_group_id', 'app_mod_id']);
            $this->auditColumns($table);
        });
        Schema::create('starter_role_groups', function (Blueprint $table): void {
            $table->foreignId('client_role_id')->constrained('starter_client_roles')->cascadeOnDelete();
            $table->foreignId('module_group_id')->constrained('starter_module_groups')->restrictOnDelete();
            $table->primary(['client_role_id', 'module_group_id']);
            $this->auditColumns($table);
        });
        Schema::create('starter_role_direct_modules', function (Blueprint $table): void {
            $table->foreignId('client_role_id')->constrained('starter_client_roles')->cascadeOnDelete();
            $table->foreignId('app_mod_id')->constrained('starter_app_mods')->cascadeOnDelete();
            $table->primary(['client_role_id', 'app_mod_id']);
            $this->auditColumns($table);
        });
    }

    private function auditColumns(Blueprint $table): void
    {
        $table->timestamps();
        foreach (['created_by', 'updated_by'] as $column) {
            $table->foreignId($column)->nullable()->index()->constrained('starter_client_logins')->nullOnDelete();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('starter_role_direct_modules');
        Schema::dropIfExists('starter_role_groups');
        Schema::dropIfExists('starter_group_modules');
        Schema::dropIfExists('starter_module_groups');
    }
};
