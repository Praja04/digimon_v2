<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('identitas_rm', function (Blueprint $table) {
            if (!Schema::hasColumn('identitas_rm', 'spv_approved_by')) {
                $table->foreignId('spv_approved_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('identitas_rm', 'spv_approved_at')) {
                $table->timestamp('spv_approved_at')
                    ->nullable()
                    ->after('spv_approved_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('identitas_rm', function (Blueprint $table) {
            if (Schema::hasColumn('identitas_rm', 'spv_approved_by')) {
                $table->dropForeign(['spv_approved_by']);
                $table->dropColumn('spv_approved_by');
            }
            if (Schema::hasColumn('identitas_rm', 'spv_approved_at')) {
                $table->dropColumn('spv_approved_at');
            }
        });
    }
};
