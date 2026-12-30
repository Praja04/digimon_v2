<?php

use App\Models\MasterFormRm;
use App\Models\MasterJenisBahan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('master_form_rms')) {
            Schema::create('master_form_rms', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('jenis_bahan_id')->index();
                $table->string('template_form', 50);
                $table->string('no_form', 100);
                $table->string('header_form', 255);
                $table->date('valid_from')->nullable()->index();
                $table->date('terminated_at')->nullable()->index();
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        // Seed awal dari Master Jenis Bahan yang sudah ada
        if (MasterFormRm::count() === 0) {
            foreach (MasterJenisBahan::all() as $jb) {
                if (empty($jb->template_form) && empty($jb->no_form) && empty($jb->header_form)) {
                    continue;
                }
                MasterFormRm::create([
                    'jenis_bahan_id' => $jb->id,
                    'template_form'  => $jb->template_form ?: 'gula',
                    'no_form'        => $jb->no_form ?: 'FRM/QRP/01/001/001-01',
                    'header_form'    => $jb->header_form ?: 'HASIL PENGECEKAN FISIK DAN ANALISIS GULA',
                    'valid_from'     => '2026-01-01',
                    'terminated_at'  => null,
                    'status'         => true,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('master_form_rms');
    }
};
