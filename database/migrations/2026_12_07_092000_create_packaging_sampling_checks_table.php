<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('packaging_sampling_checks')) {
            return;
        }

        Schema::create('packaging_sampling_checks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('packaging_incoming_id')->unique();

            // 1. Sampling Kondisi Mobil (Iya / Tidak; jika Tidak -> keterangan temuan/alasan)
            $table->timestamp('mobil_completed_at')->nullable();
            $table->unsignedBigInteger('mobil_by')->nullable();
            $table->string('mobil_bersih', 10)->nullable();
            $table->string('mobil_ket_bersih')->nullable();
            $table->string('mobil_kering', 10)->nullable();
            $table->string('mobil_ket_kering')->nullable();
            $table->string('mobil_benda_asing', 10)->nullable();
            $table->string('mobil_ket_benda_asing')->nullable();
            $table->string('mobil_berbau', 10)->nullable();
            $table->string('mobil_ket_berbau')->nullable();
            $table->string('mobil_cacat', 10)->nullable();
            $table->string('mobil_ket_cacat')->nullable();
            $table->string('mobil_segel', 10)->nullable();
            $table->string('mobil_ket_segel')->nullable();

            // 2. Sampling Dokumen
            $table->timestamp('dokumen_completed_at')->nullable();
            $table->unsignedBigInteger('dokumen_by')->nullable();
            $table->string('dok_coa', 10)->nullable();
            $table->string('dok_surat_jalan', 10)->nullable();
            $table->string('dok_packing_list', 10)->nullable();
            $table->string('dok_identitas_kemasan', 10)->nullable();
            $table->string('dok_logo_halal', 10)->nullable();
            $table->string('dok_matriks_bahan', 10)->nullable();

            // 3. Sampling Kemasan (Iya / Tidak; jika Iya -> qty pcs/roll value only + keterangan free text)
            $table->timestamp('kemasan_completed_at')->nullable();
            $table->unsignedBigInteger('kemasan_by')->nullable();
            $table->string('kem_rusak', 10)->nullable();
            $table->decimal('kem_qty_rusak', 12, 2)->nullable();
            $table->string('kem_ket_rusak')->nullable();
            $table->string('kem_kotor', 10)->nullable();
            $table->decimal('kem_qty_kotor', 12, 2)->nullable();
            $table->string('kem_ket_kotor')->nullable();
            $table->string('kem_aroma', 10)->nullable();
            $table->decimal('kem_qty_aroma', 12, 2)->nullable();
            $table->string('kem_ket_aroma')->nullable();
            $table->string('kem_basah', 10)->nullable();
            $table->decimal('kem_qty_basah', 12, 2)->nullable();
            $table->string('kem_ket_basah')->nullable();
            $table->string('kem_campuran', 10)->nullable();
            $table->decimal('kem_qty_campuran', 12, 2)->nullable();
            $table->string('kem_ket_campuran')->nullable();

            $table->timestamps();

            $table->foreign('packaging_incoming_id')
                ->references('id')
                ->on('packaging_incomings')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packaging_sampling_checks');
    }
};
