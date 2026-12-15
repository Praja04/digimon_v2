<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('monitoring_storage_kimia', function (Blueprint $table) {
            if (!Schema::hasColumn('monitoring_storage_kimia', 'volume_drain')) {
                $table->double('volume_drain')->nullable()->after('volume');
            }
            if (!Schema::hasColumn('monitoring_storage_kimia', 'drained_at')) {
                $table->timestamp('drained_at')->nullable()->after('volume_drain');
            }
        });
    }

    public function down(): void
    {
        Schema::table('monitoring_storage_kimia', function (Blueprint $table) {
            $cols = array_filter(
                ['volume_drain', 'drained_at'],
                fn($c) => Schema::hasColumn('monitoring_storage_kimia', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
