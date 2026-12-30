<?php

namespace App\Http\Controllers\Analisa;

use App\Exports\LaporanKalkulasiRmExport;
use App\Http\Controllers\Controller;
use App\Http\Controllers\RMPMController;
use App\Models\IdentitasRM;
use App\Models\MasterStandarRm;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class DocRmController extends Controller
{
    /**
     * Tampilkan Halaman Form & Preview Dokumen Hasil Kalkulasi Raw Material
     */
    public function index(Request $request)
    {
        $identitasList = IdentitasRM::with('analisaSampel')
            ->orderBy('tanggal_kedatangan', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $selectedId = $request->input('id');
        if (!$selectedId || !$identitasList->contains('id', $selectedId)) {
            $defaultItem = $identitasList->first(fn($item) => $item->analisaSampel && $item->analisaSampel->isNotEmpty()) ?? $identitasList->first();
            $selectedId = $defaultItem?->id;
        }

        $docData = null;
        if ($selectedId) {
            $docData = $this->getDocumentData($selectedId);
        }

        return view('app.doc_rm.index', [
            'identitasList' => $identitasList,
            'selectedId'    => $selectedId,
            'docData'       => $docData,
        ]);
    }

    /**
     * Download Excel Dokumen Kalkulasi RM
     */
    public function exportExcel(Request $request)
    {
        $id = $request->input('id');
        if (!$id) {
            return redirect()->back()->with('error', 'Silakan pilih data kedatangan RM terlebih dahulu.');
        }

        $identitas = IdentitasRM::with([
            'samplingDokumen',
            'samplingKondisiMobil',
            'samplingFisikKemasan',
            'samplingFisikRaw',
            'KonfirmasiKedatangan.diterimaBy',
            'KonfirmasiKedatangan.dianalisaBy',
            'KonfirmasiKedatangan.sampling2By',
            'KonfirmasiKedatangan.analisa2By',
            'analisaSampel',
            'analisaShortTerm',
            'analisaGaramGula',
            'analisaBahanKering',
            'analisaBahanCair',
            'analisaLongTerm',
        ])->findOrFail($id);

        if ($request->has('standart_bps')) {
            $standartBps = $request->input('standart_bps');
            $identitas->standart_bps = $standartBps;
            DB::table('identitas_rm')->where('id', $id)->update(['standart_bps' => $standartBps ?: null]);
        }

        $cleanSpb = preg_replace('/[^A-Za-z0-9_\-]/', '_', $identitas->no_spb ?? ('ID_' . $id));
        $cleanJenis = preg_replace('/[^A-Za-z0-9_\-]/', '_', strtoupper(trim($identitas->jenis ?? 'RM')));
        $timestamp = now()->format('Ymd_His');

        $fileName = "LAPORAN_ANALISIS_{$cleanJenis}_{$cleanSpb}_{$timestamp}.xlsx";

        return Excel::download(
            new LaporanKalkulasiRmExport($identitas),
            $fileName
        );
    }

    /**
     * Update Standart BPS secara langsung dari input manual user
     */
    public function updateStandartBps(Request $request)
    {
        $id = $request->input('id');
        $standartBps = trim((string)$request->input('standart_bps', ''));

        if (!$id) {
            return response()->json(['status' => 'error', 'message' => 'ID RM tidak valid'], 400);
        }

        DB::table('identitas_rm')->where('id', $id)->update([
            'standart_bps' => $standartBps ?: null,
            'updated_at'   => now(),
        ]);

        return response()->json([
            'status'       => 'success',
            'message'      => 'Standart BPS berhasil diperbarui',
            'standart_bps' => $standartBps,
        ]);
    }

    /**
     * Resolusi jenis template laporan berdasarkan nama/jenis material
     */
    public static function resolveTemplateType(string $jenisRaw): string
    {
        $upper = strtoupper(trim($jenisRaw));

        if (str_contains($upper, 'GARAM')) {
            return 'garam';
        }
        if (str_contains($upper, 'SARI KECAP') || str_contains($upper, 'SKM')) {
            return 'skm';
        }
        if (str_contains($upper, 'CARAMEL') || str_contains($upper, 'KARAMEL')) {
            return 'karamel';
        }
        if (str_contains($upper, 'GLUKOSA') || str_contains($upper, 'CORN SYRUP') || str_contains($upper, 'HFCS') || str_contains($upper, 'GULA CAIR')) {
            return 'gula_cair';
        }
        if (str_contains($upper, 'MSG') || str_contains($upper, 'ND 17103') || str_contains($upper, 'ND 08505') || str_contains($upper, 'ND17103') || str_contains($upper, 'ND08505') || str_contains($upper, 'MINOR')) {
            return 'minor';
        }
        return 'gula'; // Default: Gula Tebu, Gula Kelapa, Gula Kelapa B, Gula Rafinasi
    }

    /**
     * Metadata & Konfigurasi Kolom untuk masing-masing template laporan
     */
    public static function getTemplateMeta(string $type): array
    {
        switch ($type) {
            case 'garam':
                return [
                    'type'         => 'garam',
                    'doc_no'       => 'FRM/QRP/01/002/001',
                    'title'        => 'HASIL PENGECEKAN FISIK DAN ANALISIS GARAM',
                    'kemasan'      => 'zak',
                    'param_keys'   => ['fisik', 'ka', 'kotoran', 'organo', 'warna', 'aroma', 'nacl'],
                    'param_labels' => ['Fisik', '% KA', '% Kotoran', 'Organo', 'Warna', 'Aroma', '% NaCl'],
                    'note'         => null,
                ];
            case 'skm':
                return [
                    'type'         => 'skm',
                    'doc_no'       => 'FRM/QRP/01/003/001',
                    'title'        => 'HASIL PENGECEKAN FISIK DAN ANALISIS SARI KECAP MURNI  (SKM)',
                    'kemasan'      => 'drum',
                    'param_keys'   => ['berat_jenis', 'brix', 'organo', 'aroma', 'warna', 'ph', 'nacl', 'tn'],
                    'param_labels' => ['BJ (g/mL)', 'Brix', 'Organo', 'Aroma', 'Warna', 'pH', '% NaCl', '% TN*'],
                    'note'         => '* Monitoring 1 tahun sekali',
                ];
            case 'karamel':
                return [
                    'type'         => 'karamel',
                    'doc_no'       => 'FRM/QRP/01/004/001',
                    'title'        => 'HASIL PENGECEKAN FISIK DAN ANALISIS KARAMEL',
                    'kemasan'      => 'drum',
                    'param_keys'   => ['berat_jenis', 'warna'],
                    'param_labels' => ['BJ (g/mL)', 'Warna'],
                    'note'         => null,
                ];
            case 'gula_cair':
                return [
                    'type'         => 'gula_cair',
                    'doc_no'       => 'FRM/QRP/01/008/001-01',
                    'title'        => 'HASIL PENGECEKAN FISIK DAN ANALISIS GULA CAIR',
                    'kemasan'      => 'cair',
                    'param_keys'   => ['brix', 'ph', 'warna', 'aroma', 'berat_jenis', 'viskositas', 'keterangan'],
                    'param_labels' => ['Brix', 'pH', 'Warna', 'Aroma', 'Berat Jenis (g/ml)', 'Viskositas (poice)', 'Keterangan'],
                    'note'         => '*Monitoring 1 bulan sekali',
                ];
            case 'minor':
                return [
                    'type'         => 'minor',
                    'doc_no'       => 'FRM/QRP/01/005/001-00',
                    'title'        => 'HASIL PENGECEKAN FISIK DAN ANALISIS MSG / ND / PREMIX',
                    'kemasan'      => 'zak',
                    'param_keys'   => ['fisik', 'ka', 'kotoran', 'organo', 'warna', 'aroma'],
                    'param_labels' => ['Fisik', '% KA', '% Kotoran', 'Organo*', 'Warna', 'Aroma*'],
                    'note'         => '*ND17103 tidak dianalisis Organo dan Aroma',
                ];
            case 'gula':
            default:
                return [
                    'type'         => 'gula',
                    'doc_no'       => 'FRM/QRP/01/001/001-01',
                    'title'        => 'HASIL PENGECEKAN FISIK DAN ANALISIS GULA',
                    'kemasan'      => 'zak',
                    'param_keys'   => ['brix', 'ph', 'kotoran', 'organo', 'warna', 'aroma', 'uji_kristal', 'ka'],
                    'param_labels' => ['Brix', 'pH', '% Kotoran', 'Organo', 'Warna', 'Aroma', 'Kristal', '% KA'],
                    'note'         => '*KA hanya untuk Gula Rafinasi (jika ada)',
                ];
        }
    }

    /**
     * Helper untuk mengambil dan mengkalkulasi seluruh parameter RM
     */
    public function getDocumentData($id): ?array
    {
        $identitas = IdentitasRM::with([
            'samplingDokumen',
            'samplingKondisiMobil',
            'samplingFisikKemasan',
            'samplingFisikRaw',
            'KonfirmasiKedatangan.diterimaBy',
            'KonfirmasiKedatangan.dianalisaBy',
            'KonfirmasiKedatangan.sampling2By',
            'KonfirmasiKedatangan.analisa2By',
            'analisaSampel',
            'analisaShortTerm',
            'analisaGaramGula',
            'analisaBahanKering',
            'analisaBahanCair',
            'analisaLongTerm',
        ])->find($id);

        if (!$identitas) {
            return null;
        }

        return $this->formatDocumentData($identitas);
    }

    /**
     * Helper untuk memformat data model IdentitasRM ke struktur dokumen template
     */
    public function formatDocumentData(IdentitasRM $identitas): array
    {
        $id = $identitas->id;
        $jenisRaw = trim($identitas->jenis ?? 'Raw Material');
        $masterJenis = null;
        try {
            $masterJenis = app(\App\Http\Controllers\RMPMController::class)->resolveMasterJenisBahan($jenisRaw);
        } catch (\Throwable $e) {
            $masterJenis = \App\Models\MasterJenisBahan::whereRaw('UPPER(TRIM(nama)) = ?', [strtoupper(trim($jenisRaw))])->first();
        }

        $masterForm = $masterJenis
            ? \App\Models\MasterFormRm::resolveForJenisBahan($masterJenis->id, $identitas->tanggal_kedatangan ? (string) $identitas->tanggal_kedatangan : null)
            : null;

        $templateType = ($masterForm && !empty($masterForm->template_form))
            ? $masterForm->template_form
            : (($masterJenis && !empty($masterJenis->template_form))
                ? $masterJenis->template_form
                : self::resolveTemplateType($jenisRaw));
        $templateMeta = self::getTemplateMeta($templateType);
        if ($masterForm && !empty($masterForm->no_form)) {
            $templateMeta['doc_no'] = trim((string) $masterForm->no_form);
        } elseif ($masterJenis && !empty($masterJenis->no_form)) {
            $templateMeta['doc_no'] = trim((string) $masterJenis->no_form);
        }
        if ($masterForm && !empty($masterForm->header_form)) {
            $templateMeta['title'] = trim((string) $masterForm->header_form);
        } elseif ($masterJenis && !empty($masterJenis->header_form)) {
            $templateMeta['title'] = trim((string) $masterJenis->header_form);
        }

        $jenisUpper = strtoupper($jenisRaw);
        $isGulaKelapa = str_contains($jenisUpper, 'KELAPA') || $jenisUpper === 'GK';
        $isGulaTebu = (str_contains($jenisUpper, 'TEBU') || $jenisUpper === 'GT') && !str_contains($jenisUpper, 'RAFINASI');
        $isGula = ($templateType === 'gula');

        // Ambil data sampel analisa (akumulasi Incoming dan STA) menggunakan RMPMController yang sudah terflatten
        try {
            $rmController = new RMPMController();
            $accumulatedSamples = $rmController->getFlattenedSamplesForIdentitas($id, ['incoming', 'sta']);
            if ($accumulatedSamples->isEmpty()) {
                $accumulatedSamples = $rmController->getFlattenedSamplesForIdentitas($id);
            }
        } catch (\Throwable $e) {
            $accumulatedSamples = $identitas->analisaSampel ?? collect();
        }

        $sampleCount = $accumulatedSamples->count();

        // Siapkan array sample rows sesuai spesifikasi template
        $sampleRows = [];
        $numericSums = [];
        $numericCounts = [];

        foreach ($accumulatedSamples as $idx => $s) {
            $row = [
                'no'           => $idx + 1,
                'sampel_ke'    => $s->sampel_ke ?? ($idx + 1),
                'kategori'     => $s->kategori ?? 'incoming',
                'brix'         => (is_numeric($s->brix) && $s->brix !== '') ? (float)$s->brix : ($s->brix ?? '-'),
                'ph'           => (is_numeric($s->ph) && $s->ph !== '') ? (float)$s->ph : ($s->ph ?? '-'),
                'kotoran'      => (is_numeric($s->kotoran) && $s->kotoran !== '') ? (float)$s->kotoran : ($s->kotoran ?? '-'),
                'ka'           => (is_numeric($s->ka ?? $s->{'%ka'}) && ($s->ka ?? $s->{'%ka'}) !== '') ? (float)($s->ka ?? $s->{'%ka'}) : ($s->ka ?? $s->{'%ka'} ?? '-'),
                'nacl'         => (is_numeric($s->nacl ?? $s->{'%nacl'}) && ($s->nacl ?? $s->{'%nacl'}) !== '') ? (float)($s->nacl ?? $s->{'%nacl'}) : ($s->nacl ?? $s->{'%nacl'} ?? '-'),
                'berat_jenis'  => (is_numeric($s->berat_jenis) && $s->berat_jenis !== '') ? (float)$s->berat_jenis : ($s->berat_jenis ?? '-'),
                'viskositas'   => (is_numeric($s->viskositas) && $s->viskositas !== '') ? (float)$s->viskositas : ($s->viskositas ?? '-'),
                'tn'           => (is_numeric($s->tn ?? $s->{'%tn'}) && ($s->tn ?? $s->{'%tn'}) !== '') ? (float)($s->tn ?? $s->{'%tn'}) : ($s->tn ?? $s->{'%tn'} ?? '-'),
                'organo'       => $s->organo ?? ($s->rasa ?? '-'),
                'warna'        => $s->warna ?? '-',
                'aroma'        => $s->aroma ?? '-',
                'fisik'        => $s->fisik ?? '-',
                'uji_kristal'  => $s->uji_kristal ?? ($identitas->analisaLongTerm->last()?->uji_kristal ?? '-'),
                'keterangan'   => $s->keterangan ?? '-',
            ];

            // Hitung akumulasi numerik untuk rata-rata
            foreach (['brix', 'ph', 'kotoran', 'ka', 'nacl', 'berat_jenis', 'viskositas', 'tn'] as $numKey) {
                if (is_numeric($row[$numKey])) {
                    $numericSums[$numKey] = ($numericSums[$numKey] ?? 0) + $row[$numKey];
                    $numericCounts[$numKey] = ($numericCounts[$numKey] ?? 0) + 1;
                }
            }

            $sampleRows[] = $row;
        }

        // Hitung rata-rata
        $averages = [];
        foreach (['brix', 'ph', 'kotoran', 'ka', 'nacl', 'berat_jenis', 'viskositas', 'tn'] as $numKey) {
            if (!empty($numericCounts[$numKey])) {
                $decimals = in_array($numKey, ['berat_jenis']) ? 3 : 2;
                $averages[$numKey] = number_format($numericSums[$numKey] / $numericCounts[$numKey], $decimals, ',', '.');
            } else {
                $averages[$numKey] = '-';
            }
        }

        // Kumpulkan keterangan unik dari hasil analisa (Incoming, STA, Long Term)
        $keteranganList = collect($accumulatedSamples)
            ->pluck('keterangan')
            ->merge($identitas->analisaLongTerm->pluck('keterangan'))
            ->map(fn($v) => trim((string) $v))
            ->filter(fn($v) => $v !== '' && $v !== '-')
            ->unique()
            ->values();

        $analisaKeterangan = $keteranganList->isNotEmpty()
            ? $keteranganList->implode("\n")
            : '-';

        // Ambil objek relasi sampling
        $dataMobil = $identitas->samplingKondisiMobil;
        $dataDokumen = $identitas->samplingDokumen;
        $dataKemasan = $identitas->samplingFisikKemasan;
        $dataRaw = $identitas->samplingFisikRaw;
        $konfirmasi = $identitas->KonfirmasiKedatangan;

        // Sampling kondisi mobil
        // Gabungkan seluruh keterangan non-kosong dari tiap field Sampling Kondisi Mobil dipisah koma (,)
        $mobilKetParts = array_values(array_filter([
            trim((string) ($dataMobil?->keterangan_bersih ?? '')),
            trim((string) ($dataMobil?->keterangan_kering ?? '')),
            trim((string) ($dataMobil?->keterangan_benda_asing ?? '')),
            trim((string) ($dataMobil?->keterangan_cacat ?? '')),
            trim((string) ($dataMobil?->keterangan_segel ?? '')),
            trim((string) ($dataMobil?->keterangan_berbau ?? '')),
        ], fn($v) => $v !== ''));
        $mobilKeterangan = !empty($mobilKetParts) ? implode(', ', $mobilKetParts) : '-';

        $kondisiMobil = [
            'bersih'      => $dataMobil?->bersih === 'yes' ? '√' : ($dataMobil?->bersih === 'no' ? '×' : '-'),
            'kering'      => $dataMobil?->kering === 'yes' ? '√' : ($dataMobil?->kering === 'no' ? '×' : '-'),
            'benda_asing' => $dataMobil?->benda_asing === 'yes' ? '√' : ($dataMobil?->benda_asing === 'no' ? '×' : '-'),
            'berbau'      => $dataMobil?->berbau === 'yes' ? '√' : ($dataMobil?->berbau === 'no' ? '×' : '-'),
            'cacat'       => $dataMobil?->cacat === 'yes' ? '√' : ($dataMobil?->cacat === 'no' ? '×' : '-'),
            'segel'       => $dataMobil?->segel === 'yes' ? '√' : ($dataMobil?->segel === 'no' ? '×' : '-'),
            'keterangan'  => $mobilKeterangan,
        ];

        // Sampling dokumen
        $dokumenCheck = [
            'coa'               => $dataDokumen?->coa === 'yes' ? '√' : ($dataDokumen?->coa === 'no' ? '×' : '-'),
            'surat_jalan'       => $dataDokumen?->surat_jalan === 'yes' ? '√' : ($dataDokumen?->surat_jalan === 'no' ? '×' : '-'),
            'packing_list'      => $dataDokumen?->packing_list === 'yes' ? '√' : ($dataDokumen?->packing_list === 'no' ? '×' : '-'),
            'identitas_kemasan' => $dataDokumen?->identitas_kemasan === 'yes' ? '√' : ($dataDokumen?->identitas_kemasan === 'no' ? '×' : '-'),
            'logo_halal'        => $dataDokumen?->logo_halal === 'yes' ? '√' : ($dataDokumen?->logo_halal === 'no' ? '×' : '-'),
            'matriks_bahan'     => $dataDokumen?->kesesuaian_matriks_bahan === 'yes' ? '√' : ($dataDokumen?->kesesuaian_matriks_bahan === 'no' ? '×' : '-'),
        ];

        // Sampling fisik kemasan & raw (disamakan persis dengan tampilan sistem Detail Identitas)
        $isGaram = ($identitas->material_category === 'garam') || ($templateType === 'garam');
        $physicalCheck = $this->buildPhysicalCheckData($dataKemasan, $dataRaw, $isGaram);
        $fisikKemasan = [
            'leleh'       => $dataKemasan?->keterangan_sesuai_std ?: '-',
            'kotor'       => $physicalCheck['kemasan_map']['kotor']['display'] ?? '-',
            'berair'      => $physicalCheck['kemasan_map']['berair']['display'] ?? '-',
            'basah'       => $physicalCheck['kemasan_map']['basah']['display'] ?? '-',
            'warna'       => $physicalCheck['raw_map']['warna']['display'] ?? '-',
            'campuran'    => $physicalCheck['kemasan_map']['campuran']['display'] ?? '-',
            'aroma'       => $physicalCheck['raw_map']['aroma']['display'] ?? '-',
            'rusak'       => $physicalCheck['kemasan_map']['rusak']['display'] ?? '-',
            'kembung'     => '-',
            'lain_lain'   => $physicalCheck['kemasan_lain'] ?? '-',
            'zak_pupuk'   => '-',
            'zak_kimia'   => '-',
            'zak_ternak'  => '-',
            'aroma_kotor' => '-',
            'total_bagus' => $identitas->jumlah_kedatangan ? number_format((float)$identitas->jumlah_kedatangan, 0, ',', '.') : '-',
        ];

        // Serah terima & Disposisi (sertakan Tanggal + Jam sesuai MoM No. 6)
        $jamSampling = $konfirmasi?->waktu_kedatangan ? Carbon::parse($konfirmasi->waktu_kedatangan)->format('d/m/Y H:i') : '-';
        $jamSampling2 = $konfirmasi?->waktu_sampling_2 ? Carbon::parse($konfirmasi->waktu_sampling_2)->format('d/m/Y H:i') : '-';
        $ttdSampling2 = $konfirmasi?->waktu_sampling_2 ? ($konfirmasi?->sampling2By?->name ?? 'QC Field') : '-';
        $jamAnalisa = $konfirmasi?->waktu_analisa ? Carbon::parse($konfirmasi->waktu_analisa)->format('d/m/Y H:i') : '-';

        $latestLongTerm = $identitas->analisaLongTerm->last();
        $disposisiVal = $identitas->disposisi
            ?: ($latestLongTerm?->disposisi
                ?: ($accumulatedSamples->last()?->disposisi
                    ?: ($accumulatedSamples->first()?->disposisi ?: 'Belum Disposisi')));
        $groupVal = $identitas->group
            ?: ($latestLongTerm?->group
                ?: ($accumulatedSamples->last()?->group
                    ?: ($accumulatedSamples->first()?->group ?: '-')));

        $hasDisposisi = $disposisiVal !== 'Belum Disposisi';
        $hasFinalTransaksi = \App\Models\TransaksiAnalisaRM::where('id_identitas', $identitas->id)
            ->where('status', 'final')
            ->exists();
        $isAnalisaSelesai = ($konfirmasi?->waktu_analisa !== null) || $hasFinalTransaksi || $hasDisposisi;

        $spvRoles = ['supervisor', 'supervisor rmpm', 'head of dapartement', 'head of department', 'head of dept', 'spv', 'manager'];
        $foremanAnalisRoles = ['foreman', 'foreman rm', 'analis rm'];

        // 1. "Dianalisis oleh" hanya muncul setelah analisis selesai/final atau sudah ada disposisi
        $foremanUser = null;
        $foremanAnalis = null;
        if ($isAnalisaSelesai) {
            $foremanLog = \App\Models\AnalisaRmLogger::where('id_identitas', $identitas->id)
                ->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(TRIM(user_role))'), $foremanAnalisRoles)
                ->whereRaw("LOWER(COALESCE(user_name, '')) NOT LIKE '%field%'")
                ->where('action', '!=', 'Reset Draft')
                ->latest('id')
                ->first();

            $foremanUser = $foremanLog?->user_id ? \App\Models\User::find($foremanLog->user_id) : null;
            $foremanAnalis = $foremanUser?->name ?? $foremanLog?->user_name;

            if (!$foremanAnalis && $konfirmasi?->dianalisaBy) {
                $konfirmasiRole = strtolower(trim((string) ($konfirmasi->dianalisaBy->role ?? '')));
                if (!in_array($konfirmasiRole, $spvRoles, true)) {
                    $foremanUser = $konfirmasi->dianalisaBy;
                    $foremanAnalis = $foremanUser->name;
                }
            }
            if (!$foremanAnalis) {
                $finalTransaksi = \App\Models\TransaksiAnalisaRM::with('creator')
                    ->where('id_identitas', $identitas->id)
                    ->where('status', 'final')
                    ->latest('updated_at')
                    ->get()
                    ->first(function ($tx) use ($spvRoles) {
                        $r = strtolower(trim((string) ($tx->creator?->role ?? '')));
                        return $tx->creator && !in_array($r, $spvRoles, true);
                    });
                if ($finalTransaksi?->creator) {
                    $foremanUser = $finalTransaksi->creator;
                    $foremanAnalis = $foremanUser->name;
                }
            }
        }

        // 2. "Dicek oleh" hanya muncul setelah Supervisor klik Approve / Verifikasi SPV
        $spvUser = null;
        $spvName = null;
        if ($identitas->spv_approved_by) {
            $spvUser = $identitas->spvApprover ?: \App\Models\User::find($identitas->spv_approved_by);
            $spvName = $spvUser?->name;
        }

        $ttdAnalisa = $isAnalisaSelesai ? ($foremanAnalis ?? 'QC Analis') : '-';

        $serahTerima = [
            'jam_sampling'    => $jamSampling,
            'ttd_sampling'    => $konfirmasi?->diterimaBy?->name ?? 'QC Field',
            'jumlah_sampling' => $sampleCount > 0 ? $sampleCount . ' Sampel' : '-',
            'jam_sampling_2'  => $jamSampling2,
            'ttd_sampling_2'  => $ttdSampling2,
            'jam_resampling'  => $jamSampling2,
            'ttd_resampling'  => $ttdSampling2,
            'jumlah_resampling' => '-',
            'jam_analisa'     => $jamAnalisa,
            'ttd_analisa'     => $ttdAnalisa,
            'disposisi'       => $disposisiVal,
            'group'           => $groupVal,
        ];

        $fieldUser = $konfirmasi?->diterimaBy;

        $formatRoleLabel = fn(?\App\Models\User $u, string $fallback): string => $u && $u->role
            ? ($u->role === 'Head Of Dapartement' ? 'Head Of Department' : $u->role)
            : $fallback;

        $qcAnalisDt = $konfirmasi?->waktu_analisa ?? $latestLongTerm?->updated_at ?? $accumulatedSamples->last()?->updated_at;
        $signatures = [
            'qc_field'       => $fieldUser?->name ?? null,
            'qc_field_ttd'   => $fieldUser?->getSignaturePath(),
            'qc_field_role'  => $formatRoleLabel($fieldUser, 'QC Field'),
            'qc_field_date'  => $konfirmasi?->waktu_kedatangan ? Carbon::parse($konfirmasi->waktu_kedatangan)->format('d-M-Y H:i') : null,
            'qc_analis'      => $foremanAnalis,
            'qc_analis_ttd'  => $foremanUser?->getSignaturePath(),
            'qc_analis_role' => $formatRoleLabel($foremanUser, 'QC Analis'),
            'qc_analis_date' => ($isAnalisaSelesai && $qcAnalisDt) ? Carbon::parse($qcAnalisDt)->format('d-M-Y H:i') : null,
            'spv'            => $spvName,
            'spv_ttd'        => $spvUser?->getSignaturePath(),
            'spv_role'       => $formatRoleLabel($spvUser, 'Staff / SPV / MNG QC'),
            'spv_date'       => $identitas->spv_approved_at ? Carbon::parse($identitas->spv_approved_at)->format('d-M-Y H:i') : null,
        ];

        // Standar Mutu Dinamis (prioritaskan snapshot yang tersimpan di DB transaksi jika sudah ada)
        try {
            $jb = app(\App\Http\Controllers\RMPMController::class)->resolveMasterJenisBahan($identitas->jenis);
            $standards = $jb
                ? MasterStandarRm::resolveForIdentitas((int) $identitas->id, $jb->id)
                : collect();
        } catch (\Throwable $e) {
            $standards = collect();
        }

        $formatThreshold = static function (float $val): string {
            $rounded = round($val, 2);
            if (abs($rounded - round($rounded)) < 0.0001) {
                return number_format($rounded, 0, ',', '.');
            }
            return rtrim(rtrim(number_format($rounded, 2, ',', '.'), '0'), ',');
        };

        // 1. Standar pH
        $stdPh = $standards->first(fn($s) => stripos($s->parameter, 'ph') !== false);
        $phMinStd = (float) ($stdPh?->min_standar ?? ($isGulaKelapa ? 5.30 : 5.50));
        $phMaxStd = (float) ($stdPh?->max_standar ?? 6.50);
        $phStdLabel = number_format($phMinStd, 2, ',', '.') . ' - ' . number_format($phMaxStd, 2, ',', '.');

        // 2. Standar Brix
        $stdBrix = $standards->first(fn($s) => stripos($s->parameter, 'brix') !== false);
        $brixMinStd = (float) ($stdBrix?->min_standar ?? 8.7);
        $brixStdLabel = 'Min. ' . $formatThreshold($brixMinStd);

        // 3. Standar %Kotoran
        $stdKot = $standards->first(fn($s) => stripos($s->parameter, 'kotoran') !== false);
        $kotMaxStd = (float) ($stdKot?->max_standar ?? 10.0);
        $kotUpperCut = $kotMaxStd >= 14.0 ? ($kotMaxStd + 4.0) : 14.0;
        $kotMaxNumLabel = $formatThreshold($kotMaxStd);
        $kotUpperNumLabel = $formatThreshold($kotUpperCut);
        $kotStdLabel = 'Max. ' . $kotMaxNumLabel . '% w/w';

        // 4. Standar %Kadar Air
        $stdKa = $standards->first(fn($s) => stripos($s->parameter, 'kadar air') !== false || stripos($s->parameter, 'ka') !== false);
        $kaMaxStd = (float) ($stdKa?->max_standar ?? ($isGulaTebu ? 3.0 : 8.0));
        $kaMaxNumLabel = $formatThreshold($kaMaxStd);
        $kaStdLabel = 'Max. ' . $kaMaxNumLabel . '%';

        // Hitung persentase statistik khusus Gula (jika diperlukan untuk summary / Gula Tebu & Gula Kelapa)
        $phVals = collect($sampleRows)->pluck('ph')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->values();
        $brixVals = collect($sampleRows)->pluck('brix')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->values();
        $kotVals = collect($sampleRows)->pluck('kotoran')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->values();
        $kaVals = collect($sampleRows)->pluck('ka')->filter(fn($v) => is_numeric($v))->map(fn($v) => (float)$v)->values();
        $organoVals = collect($sampleRows)->pluck('organo')->filter(fn($v) => $v !== '-' && !empty($v))->values();

        // pH Stats
        $avgPh = $phVals->isNotEmpty() ? $phVals->avg() : null;
        $minPh = $phVals->isNotEmpty() ? $phVals->min() : null;
        $maxPh = $phVals->isNotEmpty() ? $phVals->max() : null;

        $totalPh = $phVals->count() ?: 1;
        $pctPhUnder = ($phVals->filter(fn($v) => $v < $phMinStd)->count() / $totalPh) * 100;
        $pctPhInSpec = ($phVals->filter(fn($v) => $v >= $phMinStd && $v <= $phMaxStd)->count() / $totalPh) * 100;
        $pctPhOver = ($phVals->filter(fn($v) => $v > $phMaxStd)->count() / $totalPh) * 100;
        $pctPhUnder55 = ($phVals->filter(fn($v) => $v < 5.50)->count() / $totalPh) * 100;
        $pctPhUnder53 = ($phVals->filter(fn($v) => $v < 5.30)->count() / $totalPh) * 100;
        $pctPhOver65 = ($phVals->filter(fn($v) => $v > $phMaxStd)->count() / $totalPh) * 100;
        $pctPhOver65_70 = ($phVals->filter(fn($v) => $v > $phMaxStd && $v <= ($phMaxStd + 0.50))->count() / $totalPh) * 100;
        $pctPhOver70 = ($phVals->filter(fn($v) => $v > ($phMaxStd + 0.50))->count() / $totalPh) * 100;

        // Brix Stats
        $avgBrix = $brixVals->isNotEmpty() ? $brixVals->avg() : null;
        $minBrix = $brixVals->isNotEmpty() ? $brixVals->min() : null;
        $maxBrix = $brixVals->isNotEmpty() ? $brixVals->max() : null;

        $totalBrix = $brixVals->count() ?: 1;
        $pctBrixUnder = ($brixVals->filter(fn($v) => $v < $brixMinStd)->count() / $totalBrix) * 100;
        $pctBrixInSpec = ($brixVals->filter(fn($v) => $v >= $brixMinStd)->count() / $totalBrix) * 100;

        // %Kotoran Stats
        $avgKotoran = $kotVals->isNotEmpty() ? $kotVals->avg() : null;
        $minKotoran = $kotVals->isNotEmpty() ? $kotVals->min() : null;
        $maxKotoran = $kotVals->isNotEmpty() ? $kotVals->max() : null;

        $totalKot = $kotVals->count() ?: 1;
        $pctKotInSpec = ($kotVals->filter(fn($v) => $v <= $kotMaxStd)->count() / $totalKot) * 100;
        $pctKotOver = ($kotVals->filter(fn($v) => $v > $kotMaxStd)->count() / $totalKot) * 100;
        $pctKot10_14 = ($kotVals->filter(fn($v) => $v > $kotMaxStd && $v <= $kotUpperCut)->count() / $totalKot) * 100;
        $pctKotOver14 = ($kotVals->filter(fn($v) => $v > $kotUpperCut)->count() / $totalKot) * 100;

        // Organo Stats
        $totalOrgano = $organoVals->count() ?: 1;

        $jenisRasaLower = $jenisUpper !== '' ? strtolower($jenisUpper) : ($isGulaTebu ? 'gula tebu' : 'gula kelapa');
        $teksDominan = 'Terasa/dominan rasa ' . $jenisRasaLower;
        $teksTidakDominan = 'Tidak terasa/tidak dominan rasa ' . $jenisRasaLower;

        if ($isGulaKelapa) {
            $organoDefinitions = [
                ['key' => 'ok',          'label' => '1, OK', 'ket' => $teksDominan],
                ['key' => 'agak_asam',   'label' => '2, Agak asam', 'ket' => $teksDominan],
                ['key' => 'asam',        'label' => '3, Asam', 'ket' => $teksDominan],
                ['key' => 'agak_pahit',  'label' => '4, Agak pahit', 'ket' => $teksDominan],
                ['key' => 'pahit',       'label' => '5, Pahit', 'ket' => $teksDominan],
                ['key' => 'sagu',        'label' => '6, Sagu', 'ket' => $teksDominan],
                ['key' => 'kapur',       'label' => '7, Kapur', 'ket' => $teksDominan],
                ['key' => 'lain',        'label' => '8, Lain-lain (tengik, kapur, endapan putih dll)', 'ket' => $teksDominan],
                ['key' => 'campuran',    'label' => '9, Campuran', 'ket' => $teksTidakDominan],
            ];
            $ketMurni = 'Total poin organo dari no 1--4 dan 6-8';
        } else {
            // Default / Gula Tebu
            $organoDefinitions = [
                ['key' => 'ok',         'label' => '1, OK', 'ket' => $teksDominan],
                ['key' => 'pahit',      'label' => '2, Pahit', 'ket' => $teksDominan],
                ['key' => 'agak_pahit', 'label' => '3, Agak pahit', 'ket' => $teksDominan],
                ['key' => 'asam',       'label' => '4, Asam dan pH < 5,5', 'ket' => $teksDominan],
                ['key' => 'agak_asam',  'label' => '5, Agak asam dan pH normal', 'ket' => $teksDominan],
                ['key' => 'lain',       'label' => '6, Lain-lain (tengik, kapur, endapan putih dll)', 'ket' => $teksDominan],
                ['key' => 'campuran',   'label' => '7, Campuran', 'ket' => $teksTidakDominan],
            ];
            $ketMurni = 'Total poin organo dari no 1 & 3-6';
        }

        $counts = [];
        foreach ($organoDefinitions as $d) {
            $counts[$d['key']] = 0;
        }

        foreach ($organoVals as $val) {
            $v = strtolower(trim((string)$val));
            if ($isGulaKelapa) {
                if (str_contains($v, 'campuran') || str_contains($v, 'tidak terasa') || str_starts_with($v, '9')) {
                    $counts['campuran']++;
                } elseif (str_contains($v, 'agak pahit') || str_starts_with($v, '4')) {
                    $counts['agak_pahit']++;
                } elseif (str_contains($v, 'pahit') || str_starts_with($v, '5')) {
                    $counts['pahit']++;
                } elseif (str_contains($v, 'agak asam') || str_starts_with($v, '2')) {
                    $counts['agak_asam']++;
                } elseif (str_contains($v, 'asam') || str_starts_with($v, '3')) {
                    $counts['asam']++;
                } elseif (str_contains($v, 'sagu') || str_starts_with($v, '6')) {
                    $counts['sagu']++;
                } elseif ((str_contains($v, 'kapur') && !str_contains($v, 'lain')) || str_starts_with($v, '7')) {
                    $counts['kapur']++;
                } elseif (in_array($v, ['ok', 'sesuai', 'khas', 'normal', 'standar']) || str_contains($v, 'khas') || str_starts_with($v, '1')) {
                    $counts['ok']++;
                } else {
                    $counts['lain']++;
                }
            } else {
                // Gula Tebu
                if (str_contains($v, 'agak pahit') || str_starts_with($v, '3')) {
                    $counts['agak_pahit']++;
                } elseif (str_contains($v, 'agak asam') || str_contains($v, 'ph normal') || str_starts_with($v, '5')) {
                    $counts['agak_asam']++;
                } elseif (str_contains($v, 'asam') || str_starts_with($v, '4')) {
                    $counts['asam']++;
                } elseif (str_contains($v, 'pahit') || str_starts_with($v, '2')) {
                    $counts['pahit']++;
                } elseif (str_contains($v, 'campuran') || str_contains($v, 'tidak terasa') || str_starts_with($v, '7')) {
                    $counts['campuran']++;
                } elseif (in_array($v, ['ok', 'sesuai', 'khas', 'normal', 'standar']) || str_contains($v, 'khas') || str_starts_with($v, '1')) {
                    $counts['ok']++;
                } else {
                    $counts['lain']++;
                }
            }
        }

        $organoItems = [];
        foreach ($organoDefinitions as $def) {
            $cnt = $counts[$def['key']];
            $pct = round(($cnt / $totalOrgano) * 100);
            $organoItems[] = [
                'label'   => $def['label'],
                'key'     => $def['key'],
                'count'   => $cnt,
                'pct'     => $pct,
                'ket'     => $def['ket'],
            ];
        }

        if ($organoVals->isEmpty()) {
            $murniPctTotal = 0;
            $campuranPctTotal = 0;
        } else {
            // Formula sesuai format standar:
            // Campuran : %pahit + %campuran (Pahit + Campuran)
            // Murni : 100% - Campuran
            $pctPahit = collect($organoItems)->firstWhere('key', 'pahit')['pct'] ?? 0;
            $pctCampuranItem = collect($organoItems)->firstWhere('key', 'campuran')['pct'] ?? 0;
            $campuranPctTotal = $pctPahit + $pctCampuranItem;
            $murniPctTotal = max(0, 100 - $campuranPctTotal);
        }

        // %KA Stats
        $avgKa = $kaVals->isNotEmpty() ? $kaVals->avg() : null;
        $minKa = $kaVals->isNotEmpty() ? $kaVals->min() : null;
        $maxKa = $kaVals->isNotEmpty() ? $kaVals->max() : null;

        $totalKa = $kaVals->count() ?: 1;
        $pctKaInSpec = ($kaVals->filter(fn($v) => $v <= $kaMaxStd)->count() / $totalKa) * 100;
        $pctKaOver = ($kaVals->filter(fn($v) => $v > $kaMaxStd)->count() / $totalKa) * 100;

        $jamKedatangan = $identitas->tanggal_kedatangan ? Carbon::parse($identitas->tanggal_kedatangan)->format('H:i') . ' WIB' : '-';

        return [
            'identitas'       => $identitas,
            'id'              => $identitas->id,
            'jenis'           => $jenisUpper,
            'nama_bahan'      => $identitas->nama_bahan ?: $identitas->jenis,
            'title'           => (function () use ($jenisUpper, $templateMeta, $masterJenis, $masterForm) {
                if ($masterForm && !empty($masterForm->header_form)) {
                    return trim((string) $masterForm->header_form);
                }
                if ($masterJenis && !empty($masterJenis->header_form)) {
                    return trim((string) $masterJenis->header_form);
                }
                if (str_contains($jenisUpper, 'FRUCTOSE') || str_contains($jenisUpper, 'HFCS')) {
                    return 'HASIL PENGECEKAN FISIK DAN ANALISIS HIGH FRUCTOSE';
                }
                if (str_contains($jenisUpper, 'GLUKOSA')) {
                    return 'HASIL PENGECEKAN FISIK DAN ANALISIS GLUKOSA';
                }
                return $templateMeta['title'];
            })(),
            'doc_no'          => $templateMeta['doc_no'],
            'template_type'   => $templateType,
            'template_meta'   => $templateMeta,
            'kemasan_type'    => $templateMeta['kemasan'],
            'is_supported'    => true,
            'is_gula'         => $isGula,
            'is_gula_kelapa'  => $isGulaKelapa,
            'is_gula_tebu'    => $isGulaTebu,
            'has_disposisi'   => $hasDisposisi,
            'spv_approved'    => (bool) $identitas->spv_approved_at,
            'default_backdate' => (function () use ($identitas) {
                $ltLatest = $identitas->analisaLongTerm->whereNotNull('disposisi')->where('disposisi', '!=', '')->where('status', '!=', 'draft')->last();
                $txLatest = $identitas->transaksiAnalisa->whereNotNull('disposisi')->where('disposisi', '!=', '')->where('status', '!=', 'draft')->last();
                $dt = $ltLatest?->updated_at ?? $txLatest?->updated_at ?? $identitas->updated_at;
                return $dt ? Carbon::parse($dt)->format('Y-m-d\TH:i') : '';
            })(),
            'tgl_incoming'    => $identitas->tanggal_kedatangan ? Carbon::parse($identitas->tanggal_kedatangan)->format('d-M-Y') : '-',
            'jam_kedatangan'  => $jamKedatangan,
            'vendor'          => $identitas->supplier ?? '-',
            'spb'             => $identitas->no_spb ?? '-',
            'asal_bahan'      => $identitas->asal_bahan ?? '-',
            'lot_batch'       => $identitas->lot_batch ?: ($identitas->no_lot ?? '-'),
            'no_kontainer'    => $identitas->no_kontainer ?: '-',
            'nopol'           => !empty($identitas->no_kontainer)
                ? trim(($identitas->no_plat ?? '-') . ' / ' . $identitas->no_kontainer)
                : ($identitas->no_plat ?? '-'),
            'qty'             => $identitas->jumlah_kedatangan ? number_format((float)$identitas->jumlah_kedatangan, 0, ',', '.') : '-',
            'exp_date'        => $identitas->exp_date ? Carbon::parse($identitas->exp_date)->format('d-M-Y') : '-',
            'standart_bps'    => $identitas->standart_bps ?? '',
            'sample_count'    => $sampleCount,

            // Pengecekan Kedatangan, Fisik, Dokumen
            'kondisi_mobil'       => $kondisiMobil,
            'dokumen'             => $dokumenCheck,
            'fisik_kemasan'       => $fisikKemasan,
            'fisik_kemasan_items' => $physicalCheck['kemasan_items'],
            'fisik_kemasan_lain'  => $physicalCheck['kemasan_lain'],
            'fisik_raw_items'     => $physicalCheck['raw_items'],
            'serah_terima'        => $serahTerima,
            'signatures'      => $signatures,

            // Tabel Analisis Sampel
            'sample_rows'        => $sampleRows,
            'averages'           => $averages,
            'analisa_keterangan' => $analisaKeterangan,
            'note'               => $templateMeta['note'],

            // Standar Dinamis
            'ph_min_std'          => $phMinStd,
            'ph_max_std'          => $phMaxStd,
            'ph_std_label'        => $phStdLabel,
            'brix_min_std'        => $brixMinStd,
            'brix_std_label'      => $brixStdLabel,
            'kot_max_std'         => $kotMaxStd,
            'kot_max_label'       => $kotMaxNumLabel,
            'kot_upper_cut'       => $kotUpperCut,
            'kot_upper_label'     => $kotUpperNumLabel,
            'kot_std_label'       => $kotStdLabel,
            'ka_max_std'          => $kaMaxStd,
            'ka_max_label'        => $kaMaxNumLabel,
            'ka_std_label'        => $kaStdLabel,

            // pH Detail
            'avg_ph'          => $avgPh,
            'min_ph'          => $minPh,
            'max_ph'          => $maxPh,
            'pct_ph_under'    => $pctPhUnder,
            'pct_ph_inspec'   => $pctPhInSpec,
            'pct_ph_over'     => $pctPhOver,
            'pct_ph_under_55' => $pctPhUnder55,
            'pct_ph_under_53' => $pctPhUnder53,
            'pct_ph_over_65'  => $pctPhOver65,
            'pct_ph_over_65_70' => $pctPhOver65_70,
            'pct_ph_over_70'  => $pctPhOver70,

            // Brix Detail
            'avg_brix'        => $avgBrix,
            'min_brix'        => $minBrix,
            'max_brix'        => $maxBrix,
            'pct_brix_under'  => $pctBrixUnder,
            'pct_brix_inspec' => $pctBrixInSpec,

            // %Kotoran Detail
            'avg_kotoran'     => $avgKotoran,
            'min_kotoran'     => $minKotoran,
            'max_kotoran'     => $maxKotoran,
            'pct_kot_inspec'  => $pctKotInSpec,
            'pct_kot_over'    => $pctKotOver,
            'pct_kot_10_14'   => $pctKot10_14,
            'pct_kot_over_14' => $pctKotOver14,

            // Organo Detail
            'organo_items'    => $organoItems,
            'murni_pct'       => $murniPctTotal,
            'campuran_pct'    => $campuranPctTotal,
            'ket_murni'       => $ketMurni,
            'ket_campuran'    => 'Rasa campuran dan pahit',

            // %KA Detail
            'avg_ka'          => $avgKa,
            'min_ka'          => $minKa,
            'max_ka'          => $maxKa,
            'pct_ka_inspec'   => $pctKaInSpec,
            'pct_ka_over'     => $pctKaOver,
        ];
    }

    /**
     * Format data Sample Fisik Kemasan & Sample Fisik Raw agar identik dengan tampilan sistem (Detail Identitas).
     */
    private function buildPhysicalCheckData(?object $dataKemasan, ?object $dataRaw, bool $isGaram): array
    {
        $formatKet = function ($rawKet): string {
            if ($rawKet === null || trim((string)$rawKet) === '') {
                return '-';
            }
            $trimmed = trim((string)$rawKet);
            return is_numeric($trimmed) ? ($trimmed . ' Zak') : $trimmed;
        };

        $mapItems = function (?object $record, array $configs) use ($formatKet): array {
            $items = [];
            $map = [];

            foreach ($configs as $key => $cfg) {
                $val = $record?->$key;
                $ketKey = 'keterangan_' . $key;
                $ket = $formatKet($record?->$ketKey ?? null);

                if ($val === null || $val === '') {
                    $status = $cfg['label_good'];
                    $symbol = '-';
                    $isBad = false;
                } elseif ($cfg['type'] === 'yes_good') {
                    if ($val === 'yes') {
                        $status = $cfg['label_good'];
                        $symbol = '√';
                        $isBad = false;
                    } else {
                        $status = $cfg['label_bad'];
                        $symbol = '×';
                        $isBad = true;
                    }
                } else {
                    if ($val === 'yes') {
                        $status = $cfg['label_bad'];
                        $symbol = '×';
                        $isBad = true;
                    } else {
                        $status = $cfg['label_good'];
                        $symbol = '√';
                        $isBad = false;
                    }
                }

                $display = $symbol === '-'
                    ? '-'
                    : ($ket !== '-' ? "{$status} ({$ket})" : $status);

                $entry = [
                    'key'        => $key,
                    'status'     => $status,
                    'symbol'     => $symbol,
                    'keterangan' => $ket,
                    'is_bad'     => $isBad,
                    'display'    => $display,
                ];
                $items[] = $entry;
                $map[$key] = $entry;
            }

            return ['items' => $items, 'map' => $map];
        };

        $kemasanConfigs = $isGaram
            ? [
                'kotor'      => ['label_good' => 'Tidak Kotor', 'label_bad' => 'Kotor', 'type' => 'yes_bad'],
                'berair'     => ['label_good' => 'Tidak Berair', 'label_bad' => 'Berair', 'type' => 'yes_bad'],
                'basah'      => ['label_good' => 'Tidak Basah', 'label_bad' => 'Basah', 'type' => 'yes_bad'],
                'campuran'   => ['label_good' => 'Tidak Ada Campuran', 'label_bad' => 'Campuran', 'type' => 'yes_bad'],
                'rusak'      => ['label_good' => 'Tidak Rusak / Robek', 'label_bad' => 'Rusak / Robek', 'type' => 'yes_bad'],
                'sesuai_std' => ['label_good' => 'Sesuai STD', 'label_bad' => 'Tidak Sesuai STD', 'type' => 'yes_good'],
            ]
            : [
                'kotor'      => ['label_good' => 'Tidak Kotor', 'label_bad' => 'Kotor', 'type' => 'yes_bad'],
                'rusak'      => ['label_good' => 'Tidak Rusak / Sobek', 'label_bad' => 'Rusak / Sobek', 'type' => 'yes_bad'],
                'sesuai_std' => ['label_good' => 'Sesuai STD', 'label_bad' => 'Tidak Sesuai STD', 'type' => 'yes_good'],
            ];

        $rawConfigs = [
            'sesuai_std' => ['label_good' => 'Fisik Sesuai Standar', 'label_bad' => 'Fisik Tidak Sesuai Standar', 'type' => 'yes_good'],
            'warna'      => ['label_good' => 'Warna Sesuai Standar', 'label_bad' => 'Warna Tidak Sesuai Standar', 'type' => 'yes_good'],
            'aroma'      => ['label_good' => 'Aroma Sesuai Standar', 'label_bad' => 'Aroma Tidak Sesuai Standar', 'type' => 'yes_good'],
        ];

        $kemasanRes = $mapItems($dataKemasan, $kemasanConfigs);
        $rawRes = $mapItems($dataRaw, $rawConfigs);
        $kemasanLain = !empty($dataKemasan?->lain_lain) ? trim((string)$dataKemasan->lain_lain) : null;

        return [
            'kemasan_items' => $kemasanRes['items'],
            'kemasan_map'   => $kemasanRes['map'],
            'kemasan_lain'  => $kemasanLain,
            'raw_items'     => $rawRes['items'],
            'raw_map'       => $rawRes['map'],
        ];
    }
}
