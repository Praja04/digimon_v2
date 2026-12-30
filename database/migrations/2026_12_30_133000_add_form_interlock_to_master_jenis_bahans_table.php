<?php

use App\Models\MasterJenisBahan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('master_jenis_bahans', 'template_form')) {
            Schema::table('master_jenis_bahans', function (Blueprint $table) {
                $table->string('template_form', 50)->nullable()->after('nama');
                $table->string('no_form', 100)->nullable()->after('template_form');
                $table->string('header_form', 255)->nullable()->after('no_form');
            });
        }

        // Backfill default interlock form untuk data Master Jenis Bahan yang sudah ada
        foreach (MasterJenisBahan::all() as $jb) {
            $u = strtoupper(trim((string) $jb->nama));
            if (str_contains($u, 'GARAM')) {
                $tpl = 'garam';
                $no = 'FRM/QRP/01/002/001-00';
                $hdr = 'HASIL PENGECEKAN FISIK DAN ANALISIS GARAM';
            } elseif (str_contains($u, 'KECAP') || str_contains($u, 'HAITIAN') || str_contains($u, 'SKM')) {
                $tpl = 'skm';
                $no = 'FRM/QRP/01/003/001-00';
                $hdr = 'HASIL PENGECEKAN FISIK DAN ANALISIS SARI KECAP MURNI (SKM)';
            } elseif (str_contains($u, 'CARAMEL') || str_contains($u, 'KARAMEL')) {
                $tpl = 'karamel';
                $no = 'FRM/QRP/01/004/001';
                $hdr = 'HASIL PENGECEKAN FISIK DAN ANALISIS KARAMEL';
            } elseif (str_contains($u, 'FRUCTOSE') || str_contains($u, 'HFCS')) {
                $tpl = 'gula_cair';
                $no = 'FRM/QRP/01/008/001-01';
                $hdr = 'HASIL PENGECEKAN FISIK DAN ANALISIS HIGH FRUCTOSE';
            } elseif (str_contains($u, 'GLUKOSA') || str_contains($u, 'LIQUID') || str_contains($u, 'CAIR')) {
                $tpl = 'gula_cair';
                $no = 'FRM/QRP/01/008/001-01';
                $hdr = str_contains($u, 'GLUKOSA') ? 'HASIL PENGECEKAN FISIK DAN ANALISIS GLUKOSA' : 'HASIL PENGECEKAN FISIK DAN ANALISIS GULA CAIR';
            } elseif (str_contains($u, 'ND') || str_contains($u, 'MSG')) {
                $tpl = 'minor';
                $no = 'FRM/QRP/01/005/001-00';
                $hdr = 'HASIL PENGECECEKAN FISIK DAN ANALISIS MINOR INGREDIENT';
            } else {
                $tpl = 'gula';
                $no = 'FRM/QRP/01/001/001-01';
                $hdr = 'HASIL PENGECEKAN FISIK DAN ANALISIS GULA';
            }

            $jb->update([
                'template_form' => $jb->template_form ?: $tpl,
                'no_form' => $jb->no_form ?: $no,
                'header_form' => $jb->header_form ?: $hdr,
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('master_jenis_bahans', 'template_form')) {
            Schema::table('master_jenis_bahans', function (Blueprint $table) {
                $table->dropColumn(['template_form', 'no_form', 'header_form']);
            });
        }
    }
};
