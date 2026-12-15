<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE monitoring_pasteurisasi MODIFY COLUMN disposition ENUM('Release', 'Release Bersyarat', 'Resampling', 'Reject', 'Adjustment', 'Repro', 'Leveling', 'Jalan Bareng', 'Pisah STK') NULL");
        DB::statement("ALTER TABLE monitoring_turun_blending MODIFY COLUMN disposition ENUM('Release', 'Release Bersyarat', 'Resampling', 'Reject', 'Adjustment', 'Repro', 'Leveling', 'Jalan Bareng', 'Pisah STK') NULL");

        Schema::table('monitoring_pasteurisasi', function (Blueprint $table) {
            if (!Schema::hasColumn('monitoring_pasteurisasi', 'split_ke')) {
                $table->unsignedTinyInteger('split_ke')->default(1)->after('storage');
            }
            if (!Schema::hasColumn('monitoring_pasteurisasi', 'split_reason')) {
                $table->text('split_reason')->nullable()->after('split_ke');
            }
        });

        Schema::table('monitoring_turun_blending', function (Blueprint $table) {
            if (!Schema::hasColumn('monitoring_turun_blending', 'split_ke')) {
                $table->unsignedTinyInteger('split_ke')->default(1)->after('storage');
            }
            if (!Schema::hasColumn('monitoring_turun_blending', 'split_reason')) {
                $table->text('split_reason')->nullable()->after('split_ke');
            }
        });

        Schema::table('monitoring_storage_kimia', function (Blueprint $table) {
            if (!Schema::hasColumn('monitoring_storage_kimia', 'monitoring_pasteurisasi_id')) {
                $table->unsignedBigInteger('monitoring_pasteurisasi_id')->nullable()->index()->after('production_batch_id');
            }
        });

        Schema::table('monitoring_storage_mikro', function (Blueprint $table) {
            if (!Schema::hasColumn('monitoring_storage_mikro', 'monitoring_pasteurisasi_id')) {
                $table->unsignedBigInteger('monitoring_pasteurisasi_id')->nullable()->index()->after('production_batch_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('monitoring_pasteurisasi', function (Blueprint $table) {
            $cols = array_filter(['split_ke', 'split_reason'], fn($c) => Schema::hasColumn('monitoring_pasteurisasi', $c));
            if ($cols) $table->dropColumn($cols);
        });
        Schema::table('monitoring_turun_blending', function (Blueprint $table) {
            $cols = array_filter(['split_ke', 'split_reason'], fn($c) => Schema::hasColumn('monitoring_turun_blending', $c));
            if ($cols) $table->dropColumn($cols);
        });
        Schema::table('monitoring_storage_kimia', function (Blueprint $table) {
            if (Schema::hasColumn('monitoring_storage_kimia', 'monitoring_pasteurisasi_id')) {
                $table->dropColumn('monitoring_pasteurisasi_id');
            }
        });
        Schema::table('monitoring_storage_mikro', function (Blueprint $table) {
            if (Schema::hasColumn('monitoring_storage_mikro', 'monitoring_pasteurisasi_id')) {
                $table->dropColumn('monitoring_pasteurisasi_id');
            }
        });
    }
};
