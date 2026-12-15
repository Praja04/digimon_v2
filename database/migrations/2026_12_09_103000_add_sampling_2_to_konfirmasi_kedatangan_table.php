<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('konfirmasi_kedatangan', function (Blueprint $table) {
            if (!Schema::hasColumn('konfirmasi_kedatangan', 'waktu_sampling_2')) {
                $table->dateTime('waktu_sampling_2')->nullable()->after('diterima_by');
            }
            if (!Schema::hasColumn('konfirmasi_kedatangan', 'sampling_2_by')) {
                $table->unsignedBigInteger('sampling_2_by')->nullable()->after('waktu_sampling_2');
            }
            if (!Schema::hasColumn('konfirmasi_kedatangan', 'waktu_analisa_2')) {
                $table->dateTime('waktu_analisa_2')->nullable()->after('dianalisa_by');
            }
            if (!Schema::hasColumn('konfirmasi_kedatangan', 'analisa_2_by')) {
                $table->unsignedBigInteger('analisa_2_by')->nullable()->after('waktu_analisa_2');
            }
        });
    }

    public function down(): void
    {
        Schema::table('konfirmasi_kedatangan', function (Blueprint $table) {
            $cols = [];
            foreach (['waktu_sampling_2', 'sampling_2_by', 'waktu_analisa_2', 'analisa_2_by'] as $col) {
                if (Schema::hasColumn('konfirmasi_kedatangan', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
