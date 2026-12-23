<?php

namespace Database\Seeders;

use App\Models\AnalisaLongTerm;
use App\Models\AnalisaRmLogger;
use App\Models\AnalisaRMSampleDetail;
use App\Models\IdentitasRM;
use App\Models\KonfirmasiKedatangan;
use App\Models\SamplingDokumen;
use App\Models\SamplingFisikKemasan;
use App\Models\SamplingFisikRaw;
use App\Models\SamplingKondisiMobil;
use App\Models\TransaksiAnalisaRM;
use App\Models\User;
use Illuminate\Database\Seeder;

class GulaTebuDummySeeder extends Seeder
{
    public function run(): void
    {
        $foreman = User::where('role', 2)->first() ?? User::first();
        $spv = User::where('role', 1)->first() ?? $foreman;
        $field = User::where('role', 6)->first() ?? $foreman;

        $records = [
            [
                'no_spb' => '9001099001',
                'supplier' => 'SUMBER BERKAH AGUNG CV',
                'asal_bahan' => 'TULUNGAGUNG',
                'no_plat' => 'AG 8928 UR',
                'jumlah_kedatangan' => 16000,
                'days_ago' => 6,
                'disposisi' => 'Release',
                'group' => 'Group A',
                'status' => 'final',
                'kristal' => 'negatif',
                'keterangan' => 'Mutu Gula Tebu sesuai standar QC, siap digunakan.',
                'ph_base' => 5.85,
                'brix_base' => 9.15,
                'kot_base' => 3.40,
                'ka_base' => 5.90,
                'organo' => 'OK',
            ],
            [
                'no_spb' => '9001099002',
                'supplier' => 'SUMBER SARI MANIS',
                'asal_bahan' => 'KEDIRI',
                'no_plat' => 'AG 9429 GE',
                'jumlah_kedatangan' => 20000,
                'days_ago' => 5,
                'disposisi' => 'Release',
                'group' => 'Group R',
                'status' => 'final',
                'kristal' => 'negatif',
                'keterangan' => 'Parameter normal, warna cerah, aroma khas gula tebu.',
                'ph_base' => 5.95,
                'brix_base' => 9.30,
                'kot_base' => 3.10,
                'ka_base' => 6.20,
                'organo' => 'OK',
            ],
            [
                'no_spb' => '9001099003',
                'supplier' => 'SUMBER BERKAH AGUNG CV',
                'asal_bahan' => 'TULUNGAGUNG',
                'no_plat' => 'AG 8821 AN',
                'jumlah_kedatangan' => 15000,
                'days_ago' => 4,
                'disposisi' => 'Release Bersyarat',
                'group' => 'Group B',
                'status' => 'final',
                'kristal' => 'positif',
                'keterangan' => 'Ditemukan pH agak rendah pada beberapa zak dan uji kristal positif, prioritas pelarutan.',
                'ph_base' => 5.38,
                'brix_base' => 9.05,
                'kot_base' => 4.20,
                'ka_base' => 7.40,
                'organo' => 'Agak asam',
            ],
            [
                'no_spb' => '9001099004',
                'supplier' => 'ARUNIA TIRTO MULYO',
                'asal_bahan' => 'MALANG',
                'no_plat' => 'N 8895 SR',
                'jumlah_kedatangan' => 30000,
                'days_ago' => 3,
                'disposisi' => 'Release',
                'group' => 'Group A',
                'status' => 'final',
                'kristal' => 'negatif',
                'keterangan' => 'Kualitas baik, COA dan Surat Jalan lengkap.',
                'ph_base' => 6.05,
                'brix_base' => 9.40,
                'kot_base' => 3.25,
                'ka_base' => 6.10,
                'organo' => 'OK',
            ],
            [
                'no_spb' => '9001099005',
                'supplier' => 'SUMBER SARI MANIS',
                'asal_bahan' => 'KEDIRI',
                'no_plat' => 'AG 8423 GE',
                'jumlah_kedatangan' => 18000,
                'days_ago' => 2,
                'disposisi' => 'Reject',
                'group' => 'Reject',
                'status' => 'final',
                'kristal' => 'positif',
                'keterangan' => 'Reject: kadar kotoran tinggi (>14%), pH di bawah standar, dan rasa asam.',
                'ph_base' => 5.15,
                'brix_base' => 8.50,
                'kot_base' => 14.80,
                'ka_base' => 10.60,
                'organo' => 'Asam',
            ],
            [
                'no_spb' => '9001099006',
                'supplier' => 'SUMBER BERKAH AGUNG CV',
                'asal_bahan' => 'TULUNGAGUNG',
                'no_plat' => 'AG 9112 UR',
                'jumlah_kedatangan' => 16000,
                'days_ago' => 1,
                'disposisi' => 'Release',
                'group' => 'Group B',
                'status' => 'final',
                'kristal' => 'negatif',
                'keterangan' => 'Sebagian kecil agak pahit namun masih dalam batas toleransi.',
                'ph_base' => 5.72,
                'brix_base' => 9.10,
                'kot_base' => 10.50,
                'ka_base' => 7.10,
                'organo' => 'Agak pahit',
            ],
            [
                'no_spb' => '9001099007',
                'supplier' => 'ARUNIA TIRTO MULYO',
                'asal_bahan' => 'MALANG',
                'no_plat' => 'N 9021 SR',
                'jumlah_kedatangan' => 22000,
                'days_ago' => 0,
                'disposisi' => 'Release',
                'group' => 'Group A',
                'status' => 'final',
                'kristal' => 'negatif',
                'keterangan' => 'Kedatangan hari ini aman, seluruh parameter memenuhi standar.',
                'ph_base' => 6.18,
                'brix_base' => 9.35,
                'kot_base' => 3.50,
                'ka_base' => 5.80,
                'organo' => 'OK',
            ],
            [
                'no_spb' => '9001099008',
                'supplier' => 'SUMBER SARI MANIS',
                'asal_bahan' => 'KEDIRI',
                'no_plat' => 'AG 8775 UB',
                'jumlah_kedatangan' => 14000,
                'days_ago' => 0,
                'disposisi' => null,
                'group' => null,
                'status' => 'draft',
                'kristal' => 'negatif',
                'keterangan' => 'Draft analisa Incoming sedang berjalan.',
                'ph_base' => 5.80,
                'brix_base' => 9.12,
                'kot_base' => 3.80,
                'ka_base' => 6.40,
                'organo' => 'OK',
            ],
        ];

        foreach ($records as $rec) {
            $arrivalDt = now()->subDays($rec['days_ago'])->setTime(8, 15);
            $analisaDt = (clone $arrivalDt)->addHours(1)->addMinutes(20);

            $identitas = IdentitasRM::updateOrCreate(
                ['no_spb' => $rec['no_spb']],
                [
                    'nama_bahan' => 'GULA TEBU',
                    'jenis' => 'GULA TEBU',
                    'supplier' => $rec['supplier'],
                    'asal_bahan' => $rec['asal_bahan'],
                    'no_plat' => $rec['no_plat'],
                    'jumlah_kedatangan' => $rec['jumlah_kedatangan'],
                    'tanggal_kedatangan' => $arrivalDt->toDateString(),
                    'exp_date' => $arrivalDt->copy()->addMonths(6)->toDateString(),
                ]
            );

            SamplingDokumen::updateOrCreate(
                ['id_identitas' => $identitas->id],
                ['coa' => 'iya', 'surat_jalan' => 'iya', 'packing_list' => 'iya', 'identitas_kemasan' => 'iya', 'logo_halal' => 'iya', 'kesesuaian_matriks_bahan' => 'iya']
            );

            SamplingKondisiMobil::updateOrCreate(
                ['id_identitas' => $identitas->id],
                ['bersih' => 'iya', 'kering' => 'iya', 'benda_asing' => 'tidak', 'cacat' => 'tidak', 'segel' => 'iya', 'berbau' => 'tidak']
            );

            SamplingFisikKemasan::updateOrCreate(
                ['id_identitas' => $identitas->id],
                ['kotor' => 'tidak', 'rusak' => 'tidak', 'sesuai_std' => 'iya']
            );

            SamplingFisikRaw::updateOrCreate(
                ['id_identitas' => $identitas->id],
                ['leleh' => 'tidak', 'warna' => 'iya', 'campuran' => 'tidak', 'aroma' => 'iya', 'sesuai_std' => 'iya']
            );

            KonfirmasiKedatangan::updateOrCreate(
                ['id_identitas' => $identitas->id],
                [
                    'waktu_kedatangan' => $arrivalDt->format('Y-m-d H:i:s'),
                    'waktu_analisa' => $analisaDt->format('Y-m-d H:i:s'),
                    'diterima_by' => $field?->id,
                    'dianalisa_by' => $foreman?->id,
                ]
            );

            $tx = TransaksiAnalisaRM::updateOrCreate(
                ['id_identitas' => $identitas->id, 'kategori' => 'incoming'],
                [
                    'disposisi' => $rec['disposisi'],
                    'group' => $rec['group'],
                    'status' => $rec['status'],
                    'keterangan' => $rec['keterangan'],
                    'created_by' => $foreman?->id,
                ]
            );

            // Reset & seed 5 samples per transaksi
            AnalisaRMSampleDetail::where('transaksi_id', $tx->id)->delete();
            for ($s = 1; $s <= 5; $s++) {
                $delta = ($s - 3) * 0.05;
                $params = [
                    ['parameter' => 'brix', 'jenis_standar' => 'kuanti', 'min_standar' => 8.7, 'max_standar' => 10.0, 'uom' => '°Bx', 'nilai' => (string) round($rec['brix_base'] + $delta, 2)],
                    ['parameter' => 'ph', 'jenis_standar' => 'kuanti', 'min_standar' => 5.5, 'max_standar' => 6.7, 'uom' => '', 'nilai' => (string) round($rec['ph_base'] + $delta, 2)],
                    ['parameter' => 'kotoran', 'jenis_standar' => 'kuanti', 'min_standar' => null, 'max_standar' => 10.0, 'uom' => '%', 'nilai' => (string) round($rec['kot_base'] + ($s * 0.1), 2)],
                    ['parameter' => 'ka', 'jenis_standar' => 'kuanti', 'min_standar' => null, 'max_standar' => 10.0, 'uom' => '%', 'nilai' => (string) round($rec['ka_base'] + ($s * 0.1), 2)],
                    ['parameter' => 'organo', 'jenis_standar' => 'kuali', 'min_standar' => null, 'max_standar' => null, 'uom' => '', 'nilai' => $rec['organo']],
                    ['parameter' => 'warna', 'jenis_standar' => 'kuali', 'min_standar' => null, 'max_standar' => null, 'uom' => '', 'nilai' => 'OK'],
                    ['parameter' => 'aroma', 'jenis_standar' => 'kuali', 'min_standar' => null, 'max_standar' => null, 'uom' => '', 'nilai' => 'OK'],
                ];

                foreach ($params as $p) {
                    AnalisaRMSampleDetail::create(array_merge($p, [
                        'transaksi_id' => $tx->id,
                        'sampel_ke' => $s,
                        'is_sesuai' => $rec['disposisi'] !== 'Reject',
                    ]));
                }
            }

            AnalisaLongTerm::updateOrCreate(
                ['id_identitas' => $identitas->id],
                [
                    'uji_kristal' => $rec['kristal'],
                    'disposisi' => $rec['disposisi'],
                    'group' => $rec['group'],
                    'status' => $rec['status'],
                    'keterangan' => $rec['keterangan'],
                    'created_by' => $foreman?->id,
                ]
            );

            // Seed logger untuk approval Form (Foreman terakhir simpan & SPV cek/disposisi)
            if (!AnalisaRmLogger::where('id_identitas', $identitas->id)->exists()) {
                AnalisaRmLogger::create([
                    'id_identitas' => $identitas->id,
                    'user_id' => $foreman?->id,
                    'user_name' => $foreman?->name ?? 'Foreman RM',
                    'user_role' => 'Foreman',
                    'kategori' => 'incoming',
                    'action' => $rec['status'] === 'draft' ? 'Simpan Sementara (Draft)' : 'Simpan Final Analisis',
                    'disposisi' => $rec['disposisi'],
                    'group' => $rec['group'],
                    'keterangan' => $rec['keterangan'],
                ]);

                if ($rec['status'] === 'final' && $spv) {
                    AnalisaRmLogger::create([
                        'id_identitas' => $identitas->id,
                        'user_id' => $spv->id,
                        'user_name' => $spv->name,
                        'user_role' => $spv->role ?? 'Supervisor',
                        'kategori' => 'incoming',
                        'action' => 'Update Disposisi',
                        'disposisi' => $rec['disposisi'],
                        'group' => $rec['group'],
                        'keterangan' => $rec['keterangan'],
                    ]);
                }
            }
        }
    }
}
