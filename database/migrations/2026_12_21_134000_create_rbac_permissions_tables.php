<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120)->unique();
                $table->string('section', 80)->default('General')->index();
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('rbac_roles')) {
            Schema::create('rbac_roles', function (Blueprint $table) {
                $table->id();
                $table->string('name', 100)->unique();
                $table->string('slug', 100)->unique();
                $table->unsignedTinyInteger('legacy_role_id')->nullable()->index();
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('rbac_role_permission')) {
            Schema::create('rbac_role_permission', function (Blueprint $table) {
                $table->foreignId('role_id')->constrained('rbac_roles')->onDelete('cascade');
                $table->foreignId('permission_id')->constrained('permissions')->onDelete('cascade');
                $table->primary(['role_id', 'permission_id']);
            });
        }

        if (!Schema::hasTable('rbac_user_role')) {
            Schema::create('rbac_user_role', function (Blueprint $table) {
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('role_id')->constrained('rbac_roles')->onDelete('cascade');
                $table->primary(['user_id', 'role_id']);
            });
        }

        if (!Schema::hasTable('rbac_user_permission')) {
            Schema::create('rbac_user_permission', function (Blueprint $table) {
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('permission_id')->constrained('permissions')->onDelete('cascade');
                $table->primary(['user_id', 'permission_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rbac_user_permission');
        Schema::dropIfExists('rbac_user_role');
        Schema::dropIfExists('rbac_role_permission');
        Schema::dropIfExists('rbac_roles');
        Schema::dropIfExists('permissions');
    }
};
