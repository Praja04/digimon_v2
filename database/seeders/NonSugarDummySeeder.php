<?php

namespace Database\Seeders;

use App\Models\AnalisaRMSampleDetail;
use App\Models\IdentitasRM;
use App\Models\KonfirmasiKedatangan;
use App\Models\MasterJenisBahan;
use App\Models\MasterStandarRm;
use App\Models\SamplingDokumen;
use App\Models\SamplingFisikKemasan;
use App\Models\SamplingFisikRaw;
use App\Models\SamplingKondisiMobil;
use App\Models\TransaksiAnalisaRM;
use App\Models\User;
use Illuminate\Database\Seeder;

class NonSugarDummySeeder extends Seeder
{
    public function run(): void
    {
        $foreman = User::where('role', 2)->first() ?? User::first();
        $field = User::where('role', 6)->first() ?? $foreman;

        $materials = [
            'GARAM' => [
                'standards' => [
                    ['parameter' => 'NaCl', 'min' => 97.0, 'max' => 100.0, 'uom' => '%'],
                    ['parameter' => 'Kadar Air', 'min' => null, 'max' => 3.5, 'uom' => '%'],
                    ['parameter' => 'pH', 'min' => 6.0, 'max' => 8.0, 'uom' => ''],
                    ['parameter' => 'Kotoran', 'min' => null, 'max' => 0.5, 'uom' => '%'],
                ],
                'records' => [
                    [
                        'no_spb' => '9002088001',
                        'supplier' => 'PT GARAM NUSANTARA',
                        'asal_bahan' => 'MADURA',
                        'no_plat' => 'L 9102 UB',
                        'jumlah_kedatangan' => 12000,
                        'days_ago' => 5,
                        'disposisi' => 'Release',
                        'group' => 'Group A',
                        'params' => ['NaCl' => 98.4, 'Kadar Air' => 2.1, 'pH' => 7.1, 'Kotoran' => 0.15],
                    ],
                    [
                        'no_spb' => '9002088002',
                        'supplier' => 'PT GARAM NUSANTARA',
                        'asal_bahan' => 'MADURA',
                        'no_plat' => 'L 9214 UC',
                        'jumlah_kedatangan' => 10000,
                        'days_ago' => 4,
                        'disposisi' => 'Release',
                        'group' => 'Group A',
                        'params' => ['NaCl' => 97.8, 'Kadar Air' => 2.6, 'pH' => 6.9, 'Kotoran' => 0.22],
                    ],
                    [
                        'no_spb' => '9002088003',
                        'supplier' => 'CV BINTANG LAUT',
                        'asal_bahan' => 'REMBANG',
                        'no_plat' => 'K 8812 BD',
                        'jumlah_kedatangan' => 8000,
                        'days_ago' => 3,
                        'disposisi' => 'Release Bersyarat',
                        'group' => 'Group B',
                        'params' => ['NaCl' => 96.4, 'Kadar Air' => 3.7, 'pH' => 6.5, 'Kotoran' => 0.45],
                    ],
                    [
                        'no_spb' => '9002088004',
                        'supplier' => 'CV SUMBER ASIN',
                        'asal_bahan' => 'PATI',
                        'no_plat' => 'K 9019 AA',
                        'jumlah_kedatangan' => 5000,
                        'days_ago' => 2,
                        'disposisi' => 'Reject',
                        'group' => 'Reject',
                        'params' => ['NaCl' => 94.2, 'Kadar Air' => 4.8, 'pH' => 5.6, 'Kotoran' => 0.85],
                    ],
                    [
                        'no_spb' => '9002088005',
                        'supplier' => 'CV BINTANG LAUT',
                        'asal_bahan' => 'REMBANG',
                        'no_plat' => 'K 8710 CF',
                        'jumlah_kedatangan' => 11000,
                        'days_ago' => 1,
                        'disposisi' => 'Release',
                        'group' => 'Group A',
                        'params' => ['NaCl' => 98.1, 'Kadar Air' => 2.4, 'pH' => 7.2, 'Kotoran' => 0.18],
                    ],
                ],
            ],
            'GLUKOSA' => [
                'standards' => [
                    ['parameter' => 'Brix', 'min' => 78.0, 'max' => 83.0, 'uom' => '%'],
                    ['parameter' => 'pH', 'min' => 4.5, 'max' => 5.5, 'uom' => ''],
                    ['parameter' => 'Berat Jenis', 'min' => 1.38, 'max' => 1.44, 'uom' => 'g/ml'],
                ],
                'records' => [
                    [
                        'no_spb' => '9003088001',
                        'supplier' => 'PT SWEETENER INDONESIA',
                        'asal_bahan' => 'SURABAYA',
                        'no_plat' => 'L 8421 XY',
                        'jumlah_kedatangan' => 15000,
                        'days_ago' => 4,
                        'disposisi' => 'Release',
                        'group' => 'Group A',
                        'params' => ['Brix' => 80.5, 'pH' => 4.9, 'Berat Jenis' => 1.41],
                    ],
                    [
                        'no_spb' => '9003088002',
                        'supplier' => 'PT PATI JAYA',
                        'asal_bahan' => 'SEMARANG',
                        'no_plat' => 'H 9118 ZZ',
                        'jumlah_kedatangan' => 12000,
                        'days_ago' => 3,
                        'disposisi' => 'Release Bersyarat',
                        'group' => 'Group B',
                        'params' => ['Brix' => 77.6, 'pH' => 4.6, 'Berat Jenis' => 1.39],
                    ],
                    [
                        'no_spb' => '9003088003',
                        'supplier' => 'PT PATI JAYA',
                        'asal_bahan' => 'SEMARANG',
                        'no_plat' => 'H 9220 AB',
                        'jumlah_kedatangan' => 7000,
                        'days_ago' => 1,
                        'disposisi' => 'Reject',
                        'group' => 'Reject',
                        'params' => ['Brix' => 74.2, 'pH' => 4.1, 'Berat Jenis' => 1.35],
                    ],
                ],
            ],
        ];

        foreach ($materials as $jenisName => $cfg) {
            $jb = MasterJenisBahan::firstOrCreate(
                ['nama' => $jenisName],
                ['status' => true]
            );

            $stdModels = [];
            foreach ($cfg['standards'] as $std) {
                $stdRow = MasterStandarRm::firstOrCreate(
                    ['id_jenis_bahan' => $jb->id, 'parameter' => $std['parameter']],
                    [
                        'jenis_standar' => 'kuanti',
                        'min_standar' => $std['min'],
                        'max_standar' => $std['max'],
                        'uom' => $std['uom'],
                        'status' => true,
                    ]
                );
                $stdModels[$std['parameter']] = $stdRow;
            }

            foreach ($cfg['records'] as $rec) {
                $arrivalDt = now()->subDays($rec['days_ago'])->setTime(9, 30);
                $analisaDt = (clone $arrivalDt)->addHours(1);

                $identitas = IdentitasRM::updateOrCreate(
                    ['no_spb' => $rec['no_spb']],
                    [
                        'nama_bahan' => $jenisName,
                        'jenis' => $jenisName,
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
                        'status' => 'final',
                        'keterangan' => 'Data dummy ' . $jenisName . ' untuk preview dashboard.',
                        'created_by' => $foreman?->id,
                    ]
                );

                AnalisaRMSampleDetail::where('transaksi_id', $tx->id)->delete();
                for ($s = 1; $s <= 3; $s++) {
                    $delta = ($s - 2) * 0.08;
                    foreach ($rec['params'] as $pName => $baseVal) {
                        $stdRow = $stdModels[$pName] ?? null;
                        $val = round($baseVal + $delta, 2);
                        $minV = $stdRow?->min_standar;
                        $maxV = $stdRow?->max_standar;
                        $isSesuai = true;
                        if (is_numeric($minV) && $val < (float) $minV) $isSesuai = false;
                        if (is_numeric($maxV) && $val > (float) $maxV) $isSesuai = false;

                        AnalisaRMSampleDetail::create([
                            'transaksi_id' => $tx->id,
                            'sampel_ke' => $s,
                            'master_standar_id' => $stdRow?->id,
                            'parameter' => $pName,
                            'jenis_standar' => 'kuanti',
                            'min_standar' => $minV,
                            'max_standar' => $maxV,
                            'uom' => $stdRow?->uom ?? '',
                            'nilai' => (string) $val,
                            'is_sesuai' => $isSesuai,
                        ]);
                    }
                }
            }
        }
    }
}
