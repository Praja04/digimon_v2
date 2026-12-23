<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('rbac_user_permission') && !Schema::hasColumn('rbac_user_permission', 'is_revoked')) {
            Schema::table('rbac_user_permission', function (Blueprint $table) {
                $table->boolean('is_revoked')->default(false)->after('permission_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('rbac_user_permission') && Schema::hasColumn('rbac_user_permission', 'is_revoked')) {
            Schema::table('rbac_user_permission', function (Blueprint $table) {
                $table->dropColumn('is_revoked');
            });
        }
    }
};
