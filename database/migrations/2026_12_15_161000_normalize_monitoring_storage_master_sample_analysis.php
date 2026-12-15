<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Master Batch Storage (1 baris per batch / per STK)
        if (!Schema::hasTable('monitoring_storage_masters')) {
            Schema::create('monitoring_storage_masters', function (Blueprint $table) {
                $table->id();
                $table->foreignId('production_batch_id')->constrained('production_batches')->cascadeOnDelete();
                $table->unsignedBigInteger('monitoring_pasteurisasi_id')->nullable()->index();
                $table->string('batch_range', 255);
                $table->unsignedTinyInteger('split_ke')->default(1);
                $table->string('nomor_blending', 50)->nullable();
                $table->string('storage', 100)->nullable();
                $table->double('volume')->nullable();
                $table->timestamps();

                $table->index(['production_batch_id', 'batch_range', 'split_ke'], 'msm_po_batch_split_idx');
            });
        }

        // 2. Tabel Detail Sampel (merujuk ke Master; 1 Master -> banyak Sampel)
        if (!Schema::hasTable('monitoring_storage_samples')) {
            Schema::create('monitoring_storage_samples', function (Blueprint $table) {
                $table->id();
                $table->foreignId('monitoring_storage_master_id')
                    ->constrained('monitoring_storage_masters', 'id', 'mss_master_fk')
                    ->cascadeOnDelete();
                $table->string('jenis_sampel', 50)->nullable();
                $table->string('revisi', 50)->nullable();
                $table->boolean('is_adjustment')->default(false);
                $table->boolean('not_standard')->default(false);
                $table->double('volume_drain')->nullable();
                $table->timestamp('drained_at')->nullable();
                $table->timestamp('scanned_kimia_at')->nullable();
                $table->timestamp('scanned_mikro_at')->nullable();
                $table->timestamps();

                $table->index(['monitoring_storage_master_id', 'jenis_sampel'], 'mss_master_jenis_idx');
            });
        }

        // 3a. Tabel Analisa Kimia (merujuk ke Sample)
        if (!Schema::hasTable('monitoring_storage_kimia_analyses')) {
            Schema::create('monitoring_storage_kimia_analyses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('monitoring_storage_sample_id')
                    ->constrained('monitoring_storage_samples', 'id', 'mska_sample_fk')
                    ->cascadeOnDelete();
                $table->double('brix')->nullable();
                $table->double('nacl')->nullable();
                $table->double('bj')->nullable();
                $table->double('visco')->nullable();
                $table->double('aw')->nullable();
                $table->double('buih')->nullable();
                $table->double('ph')->nullable();
                $table->string('organo', 255)->nullable();
                $table->string('aroma', 255)->nullable();
                $table->string('endapan', 255)->nullable();
                $table->double('tn')->nullable();
                $table->string('kristal', 255)->nullable();
                $table->enum('status', ['OK', 'NOT OK', 'Adjustment'])->nullable();
                $table->enum('disposition', [
                    'Release',
                    'Release Bersyarat',
                    'Resampling',
                    'Reject',
                    'Adjustment',
                    'Repro',
                    'Leveling',
                    'Jalan Bareng',
                    'Drain',
                ])->nullable();
                $table->text('disposition_remark')->nullable();
                $table->double('adjustment_qty_air')->nullable();
                $table->double('adjustment_qty_garam')->nullable();
                $table->double('adjustment_qty_gula')->nullable();
                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->timestamps();

                $table->unique('monitoring_storage_sample_id', 'mska_sample_unique');
            });
        }

        // 3b. Tabel Analisa Mikro (merujuk ke Sample)
        if (!Schema::hasTable('monitoring_storage_mikro_analyses')) {
            Schema::create('monitoring_storage_mikro_analyses', function (Blueprint $table) {
                $table->id();
                $table->foreignId('monitoring_storage_sample_id')
                    ->constrained('monitoring_storage_samples', 'id', 'msma_sample_fk')
                    ->cascadeOnDelete();
                $table->string('nama_analis', 255)->nullable();
                $table->string('shift', 255)->nullable();
                $table->double('eb')->nullable();
                $table->double('tpc')->nullable();
                $table->double('ym')->nullable();
                $table->string('hasil', 50)->nullable();
                $table->unsignedBigInteger('created_by')->nullable()->index();
                $table->timestamps();

                $table->unique('monitoring_storage_sample_id', 'msma_sample_unique');
            });
        }

        // CATATAN DEPLOY PRODUCTION AMAN:
        // Migrasi ini HANYA membuat 4 tabel baru tanpa menyentuh/men-drop tabel fisik lama
        // (`monitoring_storage_kimia` & `monitoring_storage_mikro`).
        // Untuk memindahkan data lama secara terkendali sebelum switch ke VIEW + backup rename, jalankan:
        //   1. php artisan monitoring-storage:migrate-data --dry-run
        //   2. php artisan monitoring-storage:migrate-data
        //   3. php artisan monitoring-storage:migrate-data --verify
        //   4. php artisan monitoring-storage:migrate-data --switch-views
    }

    public function down(): void
    {
        Schema::dropIfExists('monitoring_storage_mikro_analyses');
        Schema::dropIfExists('monitoring_storage_kimia_analyses');
        Schema::dropIfExists('monitoring_storage_samples');
        Schema::dropIfExists('monitoring_storage_masters');
    }
};
