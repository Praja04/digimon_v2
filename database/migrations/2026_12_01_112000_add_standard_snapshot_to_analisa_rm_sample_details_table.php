<?php

use App\Http\Controllers\RMPMController;
use App\Models\MasterStandarRm;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Simpan snapshot standar mutu (jenis_standar, min, max, target_text, uom) langsung di
     * analisa_rm_sample_details agar hasil input dan laporan histori tidak berubah saat master standar diedit.
     */
    public function up(): void
    {
        Schema::table('analisa_rm_sample_details', function (Blueprint $table) {
            if (!Schema::hasColumn('analisa_rm_sample_details', 'jenis_standar')) {
                $table->string('jenis_standar', 20)->nullable()->after('parameter');
            }
            if (!Schema::hasColumn('analisa_rm_sample_details', 'min_standar')) {
                $table->decimal('min_standar', 10, 3)->nullable()->after('jenis_standar');
            }
            if (!Schema::hasColumn('analisa_rm_sample_details', 'max_standar')) {
                $table->decimal('max_standar', 10, 3)->nullable()->after('min_standar');
            }
            if (!Schema::hasColumn('analisa_rm_sample_details', 'target_text')) {
                $table->string('target_text', 150)->nullable()->after('max_standar');
            }
            if (!Schema::hasColumn('analisa_rm_sample_details', 'uom')) {
                $table->string('uom', 20)->nullable()->after('target_text');
            }
        });

        // Backfill snapshot untuk seluruh detail analisa yang sudah ada (baik yg punya master_standar_id maupun data lama NULL)
        $standards = DB::table('master_standar_rms')->get();
        $standardsById = $standards->keyBy('id');
        $standardsByJenis = $standards->groupBy('id_jenis_bahan');

        $rmCtrl = app(RMPMController::class);
        $jbCache = [];

        DB::table('analisa_rm_sample_details as d')
            ->join('analisa_rm_transaksi as t', 't.id', '=', 'd.transaksi_id')
            ->join('identitas_rm as i', 'i.id', '=', 't.id_identitas')
            ->whereNull('d.jenis_standar')
            ->whereNull('d.min_standar')
            ->whereNull('d.max_standar')
            ->whereNull('d.target_text')
            ->select('d.id', 'd.master_standar_id', 'd.parameter', 'i.jenis')
            ->orderBy('d.id')
            ->chunkById(500, function ($details) use ($standardsById, $standardsByJenis, $rmCtrl, &$jbCache) {
                foreach ($details as $d) {
                    $std = $d->master_standar_id ? $standardsById->get($d->master_standar_id) : null;

                    if (!$std) {
                        $jenisStr = (string) ($d->jenis ?? '');
                        if (!array_key_exists($jenisStr, $jbCache)) {
                            $jbCache[$jenisStr] = $rmCtrl->resolveMasterJenisBahan($jenisStr);
                        }
                        $jb = $jbCache[$jenisStr];
                        if ($jb) {
                            $pKey = MasterStandarRm::normalizeParamKey($d->parameter);
                            $std = ($standardsByJenis->get($jb->id) ?? collect())->first(function ($s) use ($pKey) {
                                return MasterStandarRm::normalizeParamKey($s->parameter) === $pKey;
                            });
                        }
                    }

                    if (!$std) {
                        continue;
                    }

                    $updateData = [
                        'jenis_standar' => $std->jenis_standar,
                        'min_standar'   => $std->min_standar,
                        'max_standar'   => $std->max_standar,
                        'target_text'   => $std->target_text,
                        'uom'           => $std->uom,
                    ];
                    if (!$d->master_standar_id) {
                        $updateData['master_standar_id'] = $std->id;
                    }

                    DB::table('analisa_rm_sample_details')
                        ->where('id', $d->id)
                        ->update($updateData);
                }
            }, 'd.id', 'id');

        // Bersihkan tabel riwayat cut-off yang sudah tidak dipakai
        Schema::dropIfExists('master_standar_rm_histories');
        DB::table('migrations')
            ->where('migration', '2026_11_30_101000_create_master_standar_rm_histories_table')
            ->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('analisa_rm_sample_details', function (Blueprint $table) {
            $cols = [];
            foreach (['jenis_standar', 'min_standar', 'max_standar', 'target_text', 'uom'] as $col) {
                if (Schema::hasColumn('analisa_rm_sample_details', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
