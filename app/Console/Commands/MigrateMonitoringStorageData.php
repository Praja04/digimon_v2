<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MigrateMonitoringStorageData extends Command
{
    protected $signature = 'monitoring-storage:migrate-data
        {--dry-run : Simulasi migrasi tanpa menulis ke database}
        {--verify : Verifikasi kecocokan data antara tabel lama dan tabel baru}
        {--switch-views : Re-point FK, rename tabel lama ke *_legacy_backup, lalu buat SQL VIEW (wajib lolos verifikasi)}
        {--rollback-views : Rollback darurat: hapus SQL VIEW dan kembalikan tabel *_legacy_backup}
        {--drop-backup : Hapus permanen tabel *_legacy_backup setelah yakin 100% aman}';

    protected $description = 'Migrasi aman data Monitoring Storage lama ke 4 tabel baru (Master -> Sample -> Kimia/Mikro Analysis) dengan verifikasi dan backup rename sebelum switch ke VIEW';

    private const LEGACY_KIMIA = 'monitoring_storage_kimia';
    private const LEGACY_MIKRO = 'monitoring_storage_mikro';
    private const BACKUP_KIMIA = 'monitoring_storage_kimia_legacy_backup';
    private const BACKUP_MIKRO = 'monitoring_storage_mikro_legacy_backup';

    public function handle(): int
    {
        if ($this->option('rollback-views')) {
            return $this->handleRollbackViews();
        }

        if ($this->option('drop-backup')) {
            return $this->handleDropBackup();
        }

        if (!$this->ensureNewTablesExist()) {
            return self::FAILURE;
        }

        if ($this->option('verify')) {
            return $this->verifyData() ? self::SUCCESS : self::FAILURE;
        }

        if ($this->option('switch-views')) {
            return $this->handleSwitchViews();
        }

        return $this->handleMigrateData((bool) $this->option('dry-run'));
    }

    private function ensureNewTablesExist(): bool
    {
        $required = [
            'monitoring_storage_masters',
            'monitoring_storage_samples',
            'monitoring_storage_kimia_analyses',
            'monitoring_storage_mikro_analyses',
        ];

        foreach ($required as $table) {
            if (!Schema::hasTable($table)) {
                $this->error("Tabel baru '{$table}' belum ada. Jalankan 'php artisan migrate' terlebih dahulu.");
                return false;
            }
        }

        return true;
    }

    private function getTableType(string $tableName): ?string
    {
        $row = DB::selectOne("
            SELECT TABLE_TYPE FROM information_schema.TABLES
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
        ", [$tableName]);

        return $row?->TABLE_TYPE;
    }

    private function resolveLegacySourceTable(string $primary, string $backup): ?string
    {
        if ($this->getTableType($primary) === 'BASE TABLE') {
            return $primary;
        }
        if ($this->getTableType($backup) === 'BASE TABLE') {
            return $backup;
        }
        return null;
    }

    private function handleMigrateData(bool $dryRun): int
    {
        $kimiaSource = $this->resolveLegacySourceTable(self::LEGACY_KIMIA, self::BACKUP_KIMIA);
        $mikroSource = $this->resolveLegacySourceTable(self::LEGACY_MIKRO, self::BACKUP_MIKRO);

        if (!$kimiaSource && !$mikroSource) {
            $this->warn('Tidak ditemukan tabel fisik lama (monitoring_storage_kimia / monitoring_storage_mikro maupun *_legacy_backup).');
            $this->info('Kemungkinan database ini sudah sepenuhnya beralih ke 4 tabel baru + SQL VIEW.');
            $this->printCurrentNewTableStats();
            return self::SUCCESS;
        }

        $kimiaRows = $kimiaSource ? DB::table($kimiaSource)->orderBy('id', 'asc')->get() : collect();
        $mikroRows = $mikroSource ? DB::table($mikroSource)->orderBy('id', 'asc')->get() : collect();

        $this->info('=== MIGRASI DATA MONITORING STORAGE (MASTER -> SAMPLE -> ANALYSIS) ===');
        $this->line('Mode          : ' . ($dryRun ? 'DRY-RUN (tidak menulis ke DB)' : 'EXECUTE (idempotent)'));
        $this->line('Sumber Kimia  : ' . ($kimiaSource ?: '-') . " ({$kimiaRows->count()} baris)");
        $this->line('Sumber Mikro  : ' . ($mikroSource ?: '-') . " ({$mikroRows->count()} baris)");

        $mastersPlanned = [];
        $samplesInserted = 0;
        $samplesSkipped = 0;
        $kimiaInserted = 0;
        $mikroInserted = 0;
        $mikroExtraSamples = 0;

        $runner = function () use (
            $dryRun,
            $kimiaRows,
            $mikroRows,
            &$mastersPlanned,
            &$samplesInserted,
            &$samplesSkipped,
            &$kimiaInserted,
            &$mikroInserted,
            &$mikroExtraSamples
        ) {
            $masterCache = [];

            // Muat master yang sudah ada agar idempotent bila command dijalankan ulang
            foreach (DB::table('monitoring_storage_masters')->get() as $existingMaster) {
                $key = $this->buildMasterKey(
                    $existingMaster->production_batch_id,
                    $existingMaster->monitoring_pasteurisasi_id,
                    $existingMaster->batch_range,
                    $existingMaster->storage
                );
                $masterCache[$key] = $existingMaster->id;
            }

            // 1. Migrasi data Kimia (mempertahankan ID lama di monitoring_storage_samples)
            foreach ($kimiaRows as $row) {
                $masterKey = $this->buildMasterKey(
                    $row->production_batch_id,
                    $row->monitoring_pasteurisasi_id ?? null,
                    $row->batch_range,
                    $row->storage ?? null
                );

                if (!isset($masterCache[$masterKey])) {
                    $splitKe = 1;
                    if (!empty($row->monitoring_pasteurisasi_id)) {
                        $mpSplit = DB::table('monitoring_pasteurisasi')
                            ->where('id', $row->monitoring_pasteurisasi_id)
                            ->value('split_ke');
                        if ($mpSplit) {
                            $splitKe = (int) $mpSplit;
                        }
                    }

                    $mastersPlanned[$masterKey] = true;

                    if ($dryRun) {
                        $masterId = count($masterCache) + 1;
                    } else {
                        $masterId = DB::table('monitoring_storage_masters')->insertGetId([
                            'production_batch_id' => $row->production_batch_id,
                            'monitoring_pasteurisasi_id' => $row->monitoring_pasteurisasi_id ?? null,
                            'batch_range' => $row->batch_range ?? '-',
                            'split_ke' => $splitKe,
                            'nomor_blending' => $row->nomor_blending ?? null,
                            'storage' => $row->storage ?? null,
                            'volume' => $row->volume ?? null,
                            'created_at' => $row->created_at ?? now(),
                            'updated_at' => $row->updated_at ?? now(),
                        ]);
                    }
                    $masterCache[$masterKey] = $masterId;
                } else {
                    $masterId = $masterCache[$masterKey];
                    if (!$dryRun && !is_null($row->volume)) {
                        DB::table('monitoring_storage_masters')
                            ->where('id', $masterId)
                            ->update([
                                'volume' => $row->volume,
                                'updated_at' => $row->updated_at ?? now(),
                            ]);
                    }
                }

                $sampleExists = DB::table('monitoring_storage_samples')->where('id', $row->id)->exists();
                if ($sampleExists) {
                    $samplesSkipped++;
                } else {
                    $samplesInserted++;
                    if (!$dryRun) {
                        DB::table('monitoring_storage_samples')->insert([
                            'id' => $row->id,
                            'monitoring_storage_master_id' => $masterId,
                            'jenis_sampel' => $row->jenis_sampel ?? null,
                            'revisi' => $row->revisi ?? null,
                            'is_adjustment' => (bool) ($row->is_adjustment ?? false),
                            'not_standard' => (bool) ($row->not_standard ?? false),
                            'volume_drain' => $row->volume_drain ?? null,
                            'drained_at' => $row->drained_at ?? null,
                            'scanned_kimia_at' => $row->scanned_at ?? null,
                            'scanned_mikro_at' => null,
                            'created_at' => $row->created_at ?? now(),
                            'updated_at' => $row->updated_at ?? now(),
                        ]);
                    }
                }

                $kaExists = DB::table('monitoring_storage_kimia_analyses')
                    ->where('monitoring_storage_sample_id', $row->id)
                    ->exists();
                if (!$kaExists) {
                    $kimiaInserted++;
                    if (!$dryRun) {
                        DB::table('monitoring_storage_kimia_analyses')->insert([
                            'monitoring_storage_sample_id' => $row->id,
                            'brix' => $row->brix ?? null,
                            'nacl' => $row->nacl ?? null,
                            'bj' => $row->bj ?? null,
                            'visco' => $row->visco ?? null,
                            'aw' => $row->aw ?? null,
                            'buih' => $row->buih ?? null,
                            'ph' => $row->ph ?? null,
                            'organo' => $row->organo ?? null,
                            'aroma' => $row->aroma ?? null,
                            'endapan' => $row->endapan ?? null,
                            'tn' => $row->tn ?? null,
                            'kristal' => $row->kristal ?? null,
                            'status' => $row->status ?? null,
                            'disposition' => $row->disposition ?? null,
                            'disposition_remark' => $row->disposition_remark ?? null,
                            'adjustment_qty_air' => $row->adjustment_qty_air ?? null,
                            'adjustment_qty_garam' => $row->adjustment_qty_garam ?? null,
                            'adjustment_qty_gula' => $row->adjustment_qty_gula ?? null,
                            'created_by' => $row->created_by ?? null,
                            'created_at' => $row->created_at ?? now(),
                            'updated_at' => $row->updated_at ?? now(),
                        ]);
                    }
                }
            }

            // 2. Migrasi data Mikro (cocokkan ke sample yang sesuai pada Master yang sama)
            foreach ($mikroRows as $mrow) {
                $masterKey = $this->buildMasterKey(
                    $mrow->production_batch_id,
                    $mrow->monitoring_pasteurisasi_id ?? null,
                    $mrow->batch_range,
                    $mrow->storage ?? null
                );

                if (!isset($masterCache[$masterKey])) {
                    $mastersPlanned[$masterKey] = true;
                    if ($dryRun) {
                        $masterId = count($masterCache) + 1;
                    } else {
                        $masterId = DB::table('monitoring_storage_masters')->insertGetId([
                            'production_batch_id' => $mrow->production_batch_id,
                            'monitoring_pasteurisasi_id' => $mrow->monitoring_pasteurisasi_id ?? null,
                            'batch_range' => $mrow->batch_range ?? '-',
                            'split_ke' => 1,
                            'nomor_blending' => $mrow->nomor_blending ?? null,
                            'storage' => $mrow->storage ?? null,
                            'volume' => $mrow->volume ?? null,
                            'created_at' => $mrow->created_at ?? now(),
                            'updated_at' => $mrow->updated_at ?? now(),
                        ]);
                    }
                    $masterCache[$masterKey] = $masterId;
                } else {
                    $masterId = $masterCache[$masterKey];
                }

                if ($dryRun) {
                    $mikroInserted++;
                    continue;
                }

                $matchedSample = DB::table('monitoring_storage_samples as s')
                    ->leftJoin('monitoring_storage_mikro_analyses as ma', 'ma.monitoring_storage_sample_id', '=', 's.id')
                    ->where('s.monitoring_storage_master_id', $masterId)
                    ->whereNull('ma.id')
                    ->when(($mrow->jenis_sampel ?? null) !== null, function ($q) use ($mrow) {
                        $q->where('s.jenis_sampel', $mrow->jenis_sampel);
                    }, function ($q) {
                        $q->whereNull('s.jenis_sampel');
                    })
                    ->orderBy('s.id', 'asc')
                    ->select('s.id')
                    ->first();

                if ($matchedSample) {
                    $sampleId = $matchedSample->id;
                } else {
                    $mikroExtraSamples++;
                    $sampleId = DB::table('monitoring_storage_samples')->insertGetId([
                        'monitoring_storage_master_id' => $masterId,
                        'jenis_sampel' => $mrow->jenis_sampel ?? null,
                        'revisi' => null,
                        'is_adjustment' => false,
                        'not_standard' => false,
                        'scanned_mikro_at' => $mrow->scanned_at ?? null,
                        'created_at' => $mrow->created_at ?? now(),
                        'updated_at' => $mrow->updated_at ?? now(),
                    ]);
                }

                if (!empty($mrow->scanned_at)) {
                    DB::table('monitoring_storage_samples')
                        ->where('id', $sampleId)
                        ->update(['scanned_mikro_at' => $mrow->scanned_at]);
                }

                DB::table('monitoring_storage_mikro_analyses')->insert([
                    'monitoring_storage_sample_id' => $sampleId,
                    'nama_analis' => $mrow->nama_analis ?? null,
                    'shift' => $mrow->shift ?? null,
                    'eb' => $mrow->eb ?? null,
                    'tpc' => $mrow->tpc ?? null,
                    'ym' => $mrow->ym ?? null,
                    'hasil' => $mrow->hasil ?? null,
                    'created_by' => null,
                    'created_at' => $mrow->created_at ?? now(),
                    'updated_at' => $mrow->updated_at ?? now(),
                ]);
                $mikroInserted++;
            }
        };

        if ($dryRun) {
            $runner();
        } else {
            DB::transaction($runner);
        }

        $this->newLine();
        $this->table(
            ['Metrik', 'Jumlah'],
            [
                ['Master baru dibuat', count($mastersPlanned)],
                ['Sample baru dibuat (dari Kimia)', $samplesInserted],
                ['Sample dilewati (sudah ada)', $samplesSkipped],
                ['Analisa Kimia baru dibuat', $kimiaInserted],
                ['Analisa Mikro baru dibuat', $mikroInserted],
                ['Sample tambahan khusus Mikro (tanpa pasangan Kimia)', $mikroExtraSamples],
            ]
        );

        if ($dryRun) {
            $this->info('DRY-RUN selesai. Jalankan tanpa --dry-run untuk mengeksekusi migrasi data.');
        } else {
            $this->info('Migrasi data selesai! Langkah berikutnya:');
            $this->line('  1. Verifikasi kecocokan : php artisan monitoring-storage:migrate-data --verify');
            $this->line('  2. Backup & switch VIEW : php artisan monitoring-storage:migrate-data --switch-views');
        }

        return self::SUCCESS;
    }

    private function verifyData(): bool
    {
        $kimiaSource = $this->resolveLegacySourceTable(self::LEGACY_KIMIA, self::BACKUP_KIMIA);
        $mikroSource = $this->resolveLegacySourceTable(self::LEGACY_MIKRO, self::BACKUP_MIKRO);

        $this->info('=== VERIFIKASI DATA MONITORING STORAGE ===');

        if (!$kimiaSource && !$mikroSource) {
            $this->warn('Tabel fisik lama tidak ditemukan (sudah diganti SQL VIEW / backup sudah dihapus).');
            $this->printCurrentNewTableStats();

            $viewOk = $this->getTableType(self::LEGACY_KIMIA) === 'VIEW'
                && $this->getTableType(self::LEGACY_MIKRO) === 'VIEW';

            if ($viewOk) {
                $this->info('Status: SQL VIEW monitoring_storage_kimia & monitoring_storage_mikro aktif dan sehat.');
                return true;
            }
            $this->error('Status: VIEW belum aktif.');
            return false;
        }

        $ok = true;

        if ($kimiaSource) {
            $oldCount = DB::table($kimiaSource)->count();
            $oldIds = DB::table($kimiaSource)->pluck('id')->all();
            $newSampleCount = DB::table('monitoring_storage_samples')->whereIn('id', $oldIds ?: [-1])->count();
            $newKimiaCount = DB::table('monitoring_storage_kimia_analyses')->whereIn('monitoring_storage_sample_id', $oldIds ?: [-1])->count();

            $oldDispCount = DB::table($kimiaSource)->whereNotNull('disposition')->count();
            $newDispCount = DB::table('monitoring_storage_kimia_analyses')
                ->whereIn('monitoring_storage_sample_id', $oldIds ?: [-1])
                ->whereNotNull('disposition')
                ->count();

            $oldStatusCount = DB::table($kimiaSource)->whereNotNull('status')->count();
            $newStatusCount = DB::table('monitoring_storage_kimia_analyses')
                ->whereIn('monitoring_storage_sample_id', $oldIds ?: [-1])
                ->whereNotNull('status')
                ->count();

            $this->table(
                ['Cek Kimia', "Lama ({$kimiaSource})", 'Baru (Normalized)', 'Status'],
                [
                    ['Total baris / ID match', $oldCount, $newSampleCount, $oldCount === $newSampleCount ? 'OK' : 'MISMATCH'],
                    ['Total Analisa Kimia', $oldCount, $newKimiaCount, $oldCount === $newKimiaCount ? 'OK' : 'MISMATCH'],
                    ['Total berstatus (OK/NOT OK/Adj)', $oldStatusCount, $newStatusCount, $oldStatusCount === $newStatusCount ? 'OK' : 'MISMATCH'],
                    ['Total berdisposisi Foreman', $oldDispCount, $newDispCount, $oldDispCount === $newDispCount ? 'OK' : 'MISMATCH'],
                ]
            );

            if ($oldCount !== $newSampleCount || $oldCount !== $newKimiaCount || $oldDispCount !== $newDispCount || $oldStatusCount !== $newStatusCount) {
                $ok = false;
            }
        }

        if ($mikroSource) {
            $oldMikroCount = DB::table($mikroSource)->count();
            $newMikroCount = DB::table('monitoring_storage_mikro_analyses')->count();
            $oldHasilCount = DB::table($mikroSource)->whereNotNull('hasil')->count();
            $newHasilCount = DB::table('monitoring_storage_mikro_analyses')->whereNotNull('hasil')->count();

            $this->table(
                ['Cek Mikro', "Lama ({$mikroSource})", 'Baru (Normalized)', 'Status'],
                [
                    ['Total baris Mikro', $oldMikroCount, $newMikroCount, $newMikroCount >= $oldMikroCount ? 'OK' : 'MISMATCH'],
                    ['Total hasil Mikro terisi', $oldHasilCount, $newHasilCount, $newHasilCount >= $oldHasilCount ? 'OK' : 'MISMATCH'],
                ]
            );

            if ($newMikroCount < $oldMikroCount || $newHasilCount < $oldHasilCount) {
                $ok = false;
            }
        }

        $this->printCurrentNewTableStats();

        if ($ok) {
            $this->info('VERIFIKASI LULUS 100%! Aman untuk lanjut ke --switch-views.');
        } else {
            $this->error('VERIFIKASI GAGAL! Terdapat selisih data. Jalankan migrasi ulang sebelum --switch-views.');
        }

        return $ok;
    }

    private function handleSwitchViews(): int
    {
        if (!$this->verifyData()) {
            $this->error('Switch ke VIEW dibatalkan karena verifikasi belum lulus.');
            return self::FAILURE;
        }

        // 1. Re-point FK monitoring_storage_kimia_relations -> monitoring_storage_samples.id
        if (Schema::hasTable('monitoring_storage_kimia_relations')) {
            $fkRows = DB::select("
                SELECT CONSTRAINT_NAME, REFERENCED_TABLE_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'monitoring_storage_kimia_relations'
                  AND COLUMN_NAME = 'monitoring_storage_kimia_id'
                  AND REFERENCED_TABLE_NAME IS NOT NULL
            ");

            $alreadyPointed = false;
            foreach ($fkRows as $fk) {
                if ($fk->REFERENCED_TABLE_NAME === 'monitoring_storage_samples') {
                    $alreadyPointed = true;
                } else {
                    DB::statement("ALTER TABLE monitoring_storage_kimia_relations DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
                }
            }

            if (!$alreadyPointed) {
                DB::statement("
                    ALTER TABLE monitoring_storage_kimia_relations
                    ADD CONSTRAINT msk_relation_sample_fk
                    FOREIGN KEY (monitoring_storage_kimia_id)
                    REFERENCES monitoring_storage_samples(id)
                    ON DELETE CASCADE
                ");
            }
        }

        // 2. Rename tabel fisik lama ke *_legacy_backup (TIDAK langsung DROP!)
        if ($this->getTableType(self::LEGACY_KIMIA) === 'BASE TABLE') {
            if ($this->getTableType(self::BACKUP_KIMIA) !== null) {
                $this->error('Tabel backup ' . self::BACKUP_KIMIA . ' sudah ada. Hapus atau cek manual terlebih dahulu.');
                return self::FAILURE;
            }
            DB::statement('RENAME TABLE `' . self::LEGACY_KIMIA . '` TO `' . self::BACKUP_KIMIA . '`');
            $this->info('Tabel ' . self::LEGACY_KIMIA . ' di-rename menjadi ' . self::BACKUP_KIMIA . ' (backup aman).');
        }

        if ($this->getTableType(self::LEGACY_MIKRO) === 'BASE TABLE') {
            if ($this->getTableType(self::BACKUP_MIKRO) !== null) {
                $this->error('Tabel backup ' . self::BACKUP_MIKRO . ' sudah ada. Hapus atau cek manual terlebih dahulu.');
                return self::FAILURE;
            }
            DB::statement('RENAME TABLE `' . self::LEGACY_MIKRO . '` TO `' . self::BACKUP_MIKRO . '`');
            $this->info('Tabel ' . self::LEGACY_MIKRO . ' di-rename menjadi ' . self::BACKUP_MIKRO . ' (backup aman).');
        }

        // 3. Buat SQL VIEW backward-compatible
        $this->createCompatibilityViews();

        $this->info('SQL VIEW monitoring_storage_kimia & monitoring_storage_mikro berhasil diaktifkan!');
        $this->line('Tabel lama masih tersimpan aman di *_legacy_backup.');
        $this->line('Jika suatu saat ingin rollback: php artisan monitoring-storage:migrate-data --rollback-views');
        $this->line('Jika sudah yakin 100% aman di production: php artisan monitoring-storage:migrate-data --drop-backup');

        return self::SUCCESS;
    }

    private function handleRollbackViews(): int
    {
        if ($this->getTableType(self::BACKUP_KIMIA) !== 'BASE TABLE' && $this->getTableType(self::BACKUP_MIKRO) !== 'BASE TABLE') {
            $this->error('Tidak ditemukan tabel *_legacy_backup untuk di-rollback.');
            return self::FAILURE;
        }

        if ($this->getTableType(self::LEGACY_KIMIA) === 'VIEW') {
            DB::statement('DROP VIEW IF EXISTS `' . self::LEGACY_KIMIA . '`');
        }
        if ($this->getTableType(self::LEGACY_MIKRO) === 'VIEW') {
            DB::statement('DROP VIEW IF EXISTS `' . self::LEGACY_MIKRO . '`');
        }

        if ($this->getTableType(self::BACKUP_KIMIA) === 'BASE TABLE' && $this->getTableType(self::LEGACY_KIMIA) === null) {
            DB::statement('RENAME TABLE `' . self::BACKUP_KIMIA . '` TO `' . self::LEGACY_KIMIA . '`');
            $this->info('Dikembalikan: ' . self::BACKUP_KIMIA . ' -> ' . self::LEGACY_KIMIA);
        }

        if ($this->getTableType(self::BACKUP_MIKRO) === 'BASE TABLE' && $this->getTableType(self::LEGACY_MIKRO) === null) {
            DB::statement('RENAME TABLE `' . self::BACKUP_MIKRO . '` TO `' . self::LEGACY_MIKRO . '`');
            $this->info('Dikembalikan: ' . self::BACKUP_MIKRO . ' -> ' . self::LEGACY_MIKRO);
        }

        $this->info('Rollback selesai. Tabel fisik lama kembali aktif.');
        return self::SUCCESS;
    }

    private function handleDropBackup(): int
    {
        if (!$this->confirm('Hapus PERMANEN tabel backup ' . self::BACKUP_KIMIA . ' & ' . self::BACKUP_MIKRO . '?')) {
            $this->info('Dibatalkan.');
            return self::SUCCESS;
        }

        Schema::dropIfExists(self::BACKUP_KIMIA);
        Schema::dropIfExists(self::BACKUP_MIKRO);
        $this->info('Tabel backup lama berhasil dihapus permanen.');
        return self::SUCCESS;
    }

    private function createCompatibilityViews(): void
    {
        DB::statement("
            CREATE OR REPLACE VIEW monitoring_storage_kimia AS
            SELECT
                s.id AS id,
                m.production_batch_id AS production_batch_id,
                m.monitoring_pasteurisasi_id AS monitoring_pasteurisasi_id,
                m.id AS monitoring_storage_master_id,
                m.batch_range AS batch_range,
                m.split_ke AS split_ke,
                m.nomor_blending AS nomor_blending,
                m.volume AS volume,
                s.volume_drain AS volume_drain,
                s.drained_at AS drained_at,
                ka.brix AS brix,
                ka.nacl AS nacl,
                ka.bj AS bj,
                ka.visco AS visco,
                ka.aw AS aw,
                ka.buih AS buih,
                ka.ph AS ph,
                ka.organo AS organo,
                ka.aroma AS aroma,
                ka.endapan AS endapan,
                ka.tn AS tn,
                ka.kristal AS kristal,
                ka.disposition AS disposition,
                ka.disposition_remark AS disposition_remark,
                s.revisi AS revisi,
                ka.adjustment_qty_air AS adjustment_qty_air,
                ka.adjustment_qty_garam AS adjustment_qty_garam,
                ka.adjustment_qty_gula AS adjustment_qty_gula,
                s.is_adjustment AS is_adjustment,
                m.storage AS storage,
                s.jenis_sampel AS jenis_sampel,
                s.not_standard AS not_standard,
                ka.status AS status,
                ka.created_by AS created_by,
                s.scanned_kimia_at AS scanned_at,
                s.created_at AS created_at,
                COALESCE(ka.updated_at, s.updated_at) AS updated_at
            FROM monitoring_storage_samples s
            INNER JOIN monitoring_storage_masters m ON m.id = s.monitoring_storage_master_id
            LEFT JOIN monitoring_storage_kimia_analyses ka ON ka.monitoring_storage_sample_id = s.id
        ");

        DB::statement("
            CREATE OR REPLACE VIEW monitoring_storage_mikro AS
            SELECT
                s.id AS id,
                m.production_batch_id AS production_batch_id,
                m.monitoring_pasteurisasi_id AS monitoring_pasteurisasi_id,
                m.id AS monitoring_storage_master_id,
                m.batch_range AS batch_range,
                m.split_ke AS split_ke,
                m.nomor_blending AS nomor_blending,
                m.volume AS volume,
                ma.nama_analis AS nama_analis,
                ma.shift AS shift,
                ma.eb AS eb,
                ma.tpc AS tpc,
                ma.ym AS ym,
                ma.hasil AS hasil,
                m.storage AS storage,
                s.jenis_sampel AS jenis_sampel,
                s.scanned_mikro_at AS scanned_at,
                s.created_at AS created_at,
                COALESCE(ma.updated_at, s.updated_at) AS updated_at
            FROM monitoring_storage_samples s
            INNER JOIN monitoring_storage_masters m ON m.id = s.monitoring_storage_master_id
            LEFT JOIN monitoring_storage_mikro_analyses ma ON ma.monitoring_storage_sample_id = s.id
        ");
    }

    private function buildMasterKey($poId, $mpId, $batchRange, $storage): string
    {
        if (!empty($mpId)) {
            return 'mp:' . (int) $mpId;
        }
        return 'po:' . (int) $poId . '|b:' . trim((string) $batchRange) . '|s:' . trim((string) ($storage ?? ''));
    }

    private function printCurrentNewTableStats(): void
    {
        $this->table(
            ['Tabel Baru', 'Jumlah Baris'],
            [
                ['monitoring_storage_masters', DB::table('monitoring_storage_masters')->count()],
                ['monitoring_storage_samples', DB::table('monitoring_storage_samples')->count()],
                ['monitoring_storage_kimia_analyses', DB::table('monitoring_storage_kimia_analyses')->count()],
                ['monitoring_storage_mikro_analyses', DB::table('monitoring_storage_mikro_analyses')->count()],
            ]
        );
    }
}
