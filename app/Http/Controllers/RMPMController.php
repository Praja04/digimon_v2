<?php

namespace App\Http\Controllers;

use App\Exports\LaporanKalkulasiRmExport;
use App\Http\Requests\RMPMStoreRequest;
use App\Models\AnalisaLongTerm;
use App\Models\AnalisaLongTermHistory;
use App\Models\AnalisaRmLogger;
use App\Models\IdentitasRM;
use App\Models\KonfirmasiKedatangan;
use App\Models\MasterGlassware;
use App\Models\MasterGroupRm;
use App\Models\MasterJenisBahan;
use App\Models\MasterParameterRm;
use App\Models\MasterStandarRm;
use App\Models\PackagingIncoming;
use App\Models\PackagingKartonBct;
use App\Models\PackagingKartonSampling;
use App\Models\PackagingKartonSamplingDraft;
use App\Models\TransaksiAnalisaRM;
use App\Models\AnalisaRMSampleDetail;
use App\Models\AnalisaRMSampleGlassware;
use App\Services\WarehouseApiService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Milon\Barcode\Facades\DNS2DFacade;
use Yajra\DataTables\DataTables;

class RMPMController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MENU UTAMA RMPM
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('app.rmpm.menu');
    }

    /*
    |--------------------------------------------------------------------------
    | RAW MATERIAL
    |--------------------------------------------------------------------------
    */

    public function rm(Request $request)
    {
        if ($request->ajax()) {
            $query = IdentitasRM::with(['analisaSampel', 'transaksiAnalisa.creator', 'analisaLongTerm.user', 'analisaRmLoggers'])
                ->orderBy('created_at', 'desc');

            if ($request->filled('start_date')) {
                $query->whereDate(
                    'tanggal_kedatangan',
                    '>=',
                    $request->start_date
                );
            }

            if ($request->filled('end_date')) {
                $query->whereDate(
                    'tanggal_kedatangan',
                    '<=',
                    $request->end_date
                );
            }

            if ($request->filled('jenis')) {
                $jenisFilter = mb_strtolower(trim((string) $request->jenis));
                $query->whereRaw('LOWER(TRIM(jenis)) = ?', [$jenisFilter]);
            }

            $identitasRm = $query->get();

            if ($request->filled('status')) {
                $statusFilter = strtolower(trim((string) $request->status));
                $identitasRm = $identitasRm->filter(function ($item) use ($statusFilter) {
                    return $this->resolveRmStatus($item)['key'] === $statusFilter;
                })->values();
            }

            return DataTables::of($identitasRm)
                ->addIndexColumn()
                ->editColumn('jenis', fn($data) => mb_strtoupper((string) ($data->jenis ?? '-'), 'UTF-8'))
                ->editColumn('supplier', fn($data) => mb_strtoupper((string) ($data->supplier ?? '-'), 'UTF-8'))
                ->editColumn('asal_bahan', fn($data) => mb_strtoupper((string) ($data->asal_bahan ?? '-'), 'UTF-8'))

                ->editColumn(
                    'tanggal_kedatangan',
                    function ($data) {
                        return \Carbon\Carbon::parse(
                            $data->tanggal_kedatangan
                        )
                            ->locale('id')
                            ->isoFormat('D MMMM Y');
                    }
                )

                ->addColumn(
                    'tanggal_kedatangan_sort',
                    function ($data) {
                        return $data->tanggal_kedatangan
                            ? \Carbon\Carbon::parse($data->tanggal_kedatangan)->format('Y-m-d H:i:s')
                            : '';
                    }
                )

                ->addColumn('qr_code', function ($data) {
                    return '
                        <button
                            type="button"
                            class="btn btn-sm btn-primary me-1"
                            id="btnQRCode"
                            data-id="' . $data->id . '"
                        >
                            <span class="mdi mdi-qrcode"></span>
                            QR Code
                        </button>
                    ';
                })

                ->addColumn('action', function ($data) {
                    $isSupervisor = $this->isSupervisorUp();

                    $docRmUrl = route('doc-rm.index', ['id' => $data->id, 'from' => 'rm']);
                    $exportBtn = auth()->user()?->hasPermission('rm-analisis-export')
                        ? '
                        <a
                            class="btn btn-sm btn-success me-1"
                            href="' . $docRmUrl . '"
                            title="Buka Dokumen Laporan Kalkulasi RM"
                        >
                            <i class="ri-file-excel-2-line"></i>
                            Export
                        </a>
                        '
                        : '';

                    $btn = '
                        <a
                            class="btn btn-sm btn-info me-1"
                            href="' . route('rmpm.show', $data->id) . '"
                        >
                            <span class="mdi mdi-eye"></span>
                            Lihat
                        </a>
                    ';

                    if ($isSupervisor) {
                        $btn .= '
                            <button
                                type="button"
                                class="btn btn-sm btn-warning me-1 btnEditIdentitas"
                                data-id="' . $data->id . '"
                                title="Edit Identitas RM"
                            >
                                <span class="mdi mdi-pencil"></span>
                                Edit
                            </button>
                        ';
                    }

                    $btn .= $exportBtn;

                    if ($isSupervisor) {
                        $btn .= '
                            <button
                                type="button"
                                class="btn btn-sm btn-danger btnDelete"
                                data-id="' . $data->id . '"
                                data-spb="' . htmlspecialchars($data->no_spb ?? '-', ENT_QUOTES) . '"
                                title="Hapus Data"
                            >
                                <span class="mdi mdi-delete"></span>
                                Hapus
                            </button>
                        ';
                    }

                    return $btn;
                })

                ->addColumn('status', function ($item) {
                    return $this->resolveRmStatus($item)['label'];
                })

                ->addColumn('disposisi_tracking', function ($item) {
                    return $this->resolveRmDisposisiTracking($item);
                })

                ->rawColumns([
                    'action',
                    'status',
                    'disposisi_tracking',
                    'qr_code',
                ])

                ->make(true);
        }

        [
            'masterJenisBahans' => $masterJenisBahans,
            'masterSuppliers'   => $masterSuppliers,
            'masterAsalBahans'  => $masterAsalBahans,
        ] = $this->getMasterDropdownOptions();

        // Gabungkan opsi Jenis dari Master Jenis Bahan + histori inputan IdentitasRM secara case-insensitive
        $filterJenisMap = [];
        foreach ($masterJenisBahans as $jb) {
            $val = trim((string) $jb->nama);
            if ($val !== '') {
                $filterJenisMap[mb_strtoupper($val)] = $val;
            }
        }
        $usedJenis = IdentitasRM::whereNotNull('jenis')
            ->where('jenis', '!=', '')
            ->distinct()
            ->pluck('jenis');
        foreach ($usedJenis as $uj) {
            $val = trim((string) $uj);
            if ($val !== '' && !isset($filterJenisMap[mb_strtoupper($val)])) {
                $filterJenisMap[mb_strtoupper($val)] = $val;
            }
        }
        $filterJenisList = collect(array_values($filterJenisMap))
            ->sort(fn($a, $b) => strnatcasecmp($a, $b))
            ->values();

        return view('app.rmpm.rm', compact('masterJenisBahans', 'masterSuppliers', 'masterAsalBahans', 'filterJenisList'));
    }

    /**
     * Tentukan status analisa RM (final, draft, atau proses) secara konsisten untuk kolom & filter.
     */
    private function resolveRmStatus(IdentitasRM $item): array
    {
        $formatKategori = function (?string $kat): string {
            $k = strtolower(trim((string) $kat));
            return match ($k) {
                'incoming' => 'Incoming',
                'sta', 'short_term', 'short term' => 'STA',
                'monitoring' => 'Monitoring',
                'long_term', 'long term' => 'Long Term',
                '' => '',
                default => ucwords(str_replace(['_', '-'], ' ', $k)),
            };
        };

        $isDraft = false;
        $draftName = null;
        $draftRole = null;
        $draftCategories = [];
        $activeCategories = [];

        foreach ($item->transaksiAnalisa as $transaksi) {
            $katLabel = $formatKategori($transaksi->kategori ?? '');
            if (!empty($transaksi->disposisi) && $transaksi->status !== 'draft') {
                $suffix = $katLabel !== '' ? ' (' . e($katLabel) . ')' : '';
                return ['key' => 'final', 'label' => '✅ Selesai' . $suffix];
            }
            if ($transaksi->status === 'draft') {
                $isDraft = true;
                if ($katLabel !== '') {
                    $draftCategories[] = $katLabel;
                }
                if ($transaksi->creator) {
                    $draftName = $transaksi->creator->name;
                    $draftRole = $transaksi->creator->role;
                }
            } elseif ($katLabel !== '') {
                $activeCategories[] = $katLabel;
            }
        }

        foreach ($item->analisaLongTerm as $analisa) {
            if (!empty($analisa->disposisi) && $analisa->status !== 'draft') {
                return ['key' => 'final', 'label' => '✅ Selesai (Long Term)'];
            }
            if ($analisa->status === 'draft') {
                $isDraft = true;
                $draftCategories[] = 'Long Term';
                if (!$draftName && $analisa->user) {
                    $draftName = $analisa->user->name;
                    $draftRole = $analisa->user->role;
                }
            } else {
                $activeCategories[] = 'Long Term';
            }
        }

        if ($isDraft) {
            if (!$draftName && $item->relationLoaded('analisaRmLoggers') && $item->analisaRmLoggers->isNotEmpty()) {
                $latestLog = $item->analisaRmLoggers->sortByDesc('id')->first();
                if ($latestLog) {
                    $draftName = $latestLog->user_name;
                    $draftRole = $latestLog->user_role;
                    if (empty($draftCategories) && !empty($latestLog->kategori)) {
                        $logKat = $formatKategori($latestLog->kategori);
                        if ($logKat !== '') {
                            $draftCategories[] = $logKat;
                        }
                    }
                }
            }

            $uniqueDraftKats = array_values(array_unique(array_filter($draftCategories)));
            $katSuffix = !empty($uniqueDraftKats) ? ' (' . e(implode(', ', $uniqueDraftKats)) . ')' : '';

            $label = '⌛ Draft' . $katSuffix;
            if ($draftName) {
                $roleStr = $draftRole ? ' (' . e($draftRole) . ')' : '';
                $label .= '<div class="small text-muted mt-1" style="font-size:11px;">oleh <strong>' . e($draftName) . '</strong>' . $roleStr . '</div>';
            }

            return ['key' => 'draft', 'label' => $label];
        }

        if (empty($activeCategories) && $item->relationLoaded('analisaRmLoggers') && $item->analisaRmLoggers->isNotEmpty()) {
            $latestLog = $item->analisaRmLoggers->sortByDesc('id')->first();
            if ($latestLog && !empty($latestLog->kategori)) {
                $logKat = $formatKategori($latestLog->kategori);
                if ($logKat !== '') {
                    $activeCategories[] = $logKat;
                }
            }
        }

        $uniqueActiveKats = array_values(array_unique(array_filter($activeCategories)));
        $activeSuffix = !empty($uniqueActiveKats) ? ' (' . e(implode(', ', $uniqueActiveKats)) . ')' : '';

        return ['key' => 'proses', 'label' => '⌛ Proses' . $activeSuffix];
    }

    /**
     * Bangun tampilan tracking & detail disposisi per tahap analisa (Incoming, STA, Monitoring, Long Term).
     */
    private function resolveRmDisposisiTracking(IdentitasRM $item): string
    {
        $badgeClassFor = function (?string $disposisi): string {
            $d = strtolower(trim((string) $disposisi));
            if (str_contains($d, 'release') || str_contains($d, 'terima') || $d === 'ok') {
                return 'bg-success-subtle text-success border border-success-subtle';
            }
            if (str_contains($d, 'reject') || str_contains($d, 'tolak')) {
                return 'bg-danger-subtle text-danger border border-danger-subtle';
            }
            if (str_contains($d, 'hold') || str_contains($d, 'resampling') || str_contains($d, 'adjust')) {
                return 'bg-warning-subtle text-warning border border-warning-subtle';
            }
            return 'bg-primary-subtle text-primary border border-primary-subtle';
        };

        $stages = [];
        $stageLabels = [
            'incoming'   => 'Incoming',
            'sta'        => 'STA',
            'monitoring' => 'Monitoring',
        ];

        foreach ($stageLabels as $key => $label) {
            $tx = $item->transaksiAnalisa
                ->where('kategori', $key)
                ->sortByDesc('updated_at')
                ->first();

            if ($tx && !empty($tx->disposisi)) {
                $stages[] = [
                    'stage'     => $label,
                    'disposisi' => $tx->disposisi,
                    'group'     => $tx->group,
                    'is_draft'  => ($tx->status === 'draft'),
                    'by'        => $tx->creator?->name,
                    'at'        => $tx->updated_at?->format('d/m H:i'),
                ];
            }
        }

        $longTerm = $item->analisaLongTerm->sortByDesc('updated_at')->first();
        if ($longTerm && !empty($longTerm->disposisi)) {
            $stages[] = [
                'stage'     => 'Long Term',
                'disposisi' => $longTerm->disposisi,
                'group'     => $longTerm->group,
                'is_draft'  => ($longTerm->status === 'draft'),
                'by'        => $longTerm->user?->name,
                'at'        => $longTerm->updated_at?->format('d/m H:i'),
            ];
        }

        if (empty($stages) && !empty($item->disposisi)) {
            $stages[] = [
                'stage'     => 'Utama',
                'disposisi' => $item->disposisi,
                'group'     => $item->group ?? null,
                'is_draft'  => false,
                'by'        => null,
                'at'        => $item->updated_at?->format('d/m H:i'),
            ];
        }

        if (empty($stages)) {
            return '<span class="text-muted">-</span>';
        }

        $historyLines = [];
        foreach ($item->analisaRmLoggers->sortBy('created_at') as $log) {
            if (!empty($log->disposisi)) {
                $who = $log->user_name ?? 'User';
                $when = $log->created_at ? $log->created_at->format('d/m H:i') : '';
                $cat = strtoupper((string) ($log->kategori ?? 'RM'));
                $historyLines[] = "[{$when}] {$cat}: {$log->disposisi} ({$who})";
            }
        }
        $tooltip = !empty($historyLines) ? implode('&#10;', array_map('e', $historyLines)) : '';

        $html = '<div class="border rounded px-2 py-1 bg-white" style="min-width:185px;"' . ($tooltip ? ' title="' . $tooltip . '"' : '') . '>';
        $hasFinalStage = false;
        foreach ($stages as $idx => $st) {
            if (!$st['is_draft']) {
                $hasFinalStage = true;
            }
            $dispBadge = '<span class="badge ' . $badgeClassFor($st['disposisi']) . '" style="font-size:10px; padding:2px 6px;">' . e($st['disposisi']) . '</span>';
            $draftTag = $st['is_draft'] ? ' <span class="text-muted" style="font-size:10px;">(Draft)</span>' : '';
            $meta = array_filter([$st['by'], $st['at']]);
            $metaStr = !empty($meta) ? ' <span class="text-muted" style="font-size:10px;">(' . e(implode(' • ', $meta)) . ')</span>' : '';
            $dotColor = $st['is_draft'] ? '#f59e0b' : (str_contains(strtolower((string) $st['disposisi']), 'reject') ? '#dc2626' : '#15803d');
            $borderTop = $idx > 0 ? ' border-top: 1px dashed #e9ecef; padding-top: 3px; margin-top: 3px;' : '';

            $html .= '<div style="line-height:1.25;' . $borderTop . '">'
                . '<div class="d-flex align-items-center justify-content-between gap-1">'
                . '<span class="fw-semibold text-dark text-truncate" style="font-size:11px;"><span style="color:' . $dotColor . '; margin-right:3px;">●</span>' . e($st['stage']) . '</span>'
                . '<span>' . $dispBadge . $draftTag . '</span>'
                . '</div>'
                . ($metaStr !== '' ? '<div style="padding-left:10px;">' . $metaStr . '</div>' : '')
                . '</div>';
        }

        if ($item->spv_approved_at) {
            $approverName = $item->spvApprover?->name ?? 'SPV';
            $approvedAt = \Carbon\Carbon::parse($item->spv_approved_at)->format('d/m H:i');
            $html .= '<div class="d-flex align-items-center gap-1 mt-1 pt-1" style="border-top:1px solid #e9ecef; font-size:10.5px;">'
                . '<i class="mdi mdi-check-decagram text-success"></i>'
                . '<span class="text-success fw-semibold">Approved</span>'
                . '<span class="text-muted text-truncate">• ' . e($approverName) . ' • ' . e($approvedAt) . '</span>'
                . '</div>';
        } elseif ($hasFinalStage) {
            $html .= '<div class="d-flex align-items-center gap-1 mt-1 pt-1" style="border-top:1px solid #e9ecef; font-size:10.5px;">'
                . '<i class="mdi mdi-clock-outline text-warning"></i>'
                . '<span class="text-warning fw-medium">Menunggu Approval SPV</span>'
                . '</div>';
        }

        $html .= '</div>';

        return $html;
    }

    /**
     * Hapus data Raw Material (Identitas RM beserta seluruh relasi terkait).
     * Hanya dapat diakses oleh role Supervisor dan Head of Department.
     */
    public function destroy($id)
    {
        $userRole = strtolower(trim(auth()->user()->role ?? ''));
        if (!in_array($userRole, ['supervisor', 'head of dapartement', 'head of department', 'dept head'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak. Fitur hapus data hanya dapat diakses oleh Supervisor.',
            ], 403);
        }

        try {
            $identitas = IdentitasRM::findOrFail($id);
            $noSpb = $identitas->no_spb ?? ('#' . $id);

            \DB::transaction(function () use ($identitas) {
                // Hapus data Identitas RM (foreign keys cascade menghapus analisa & sampling terkait)
                $identitas->delete();
            });

            return response()->json([
                'status' => 'success',
                'message' => "Data Raw Material dengan No SPB: {$noSpb} berhasil dihapus.",
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data Raw Material tidak ditemukan.',
            ], 404);
        } catch (\Exception $e) {
            \Log::error('Gagal menghapus data Raw Material: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export Dokumen Hasil Kalkulasi Analisa RM per SPB ke Excel
     */
    public function exportKalkulasi(Request $request, $id)
    {
        $identitas = IdentitasRM::with([
            'analisaShortTerm',
            'analisaGaramGula',
        ])->findOrFail($id);

        $standartBps = $request->input('standart_bps', $identitas->standart_bps ?? '');
        if ($request->has('standart_bps')) {
            $identitas->standart_bps = $standartBps;
            // Persist jika diubah
            \DB::table('identitas_rm')->where('id', $id)->update(['standart_bps' => $standartBps ?: null]);
        }

        $cleanSpb = preg_replace('/[^A-Za-z0-9_\-]/', '_', $identitas->no_spb ?? ('ID_' . $id));
        $cleanJenis = preg_replace('/[^A-Za-z0-9_\-]/', '_', strtoupper(trim($identitas->jenis ?? 'RM')));
        $timestamp = now()->format('Ymd_His');

        $fileName = "LAPORAN_KALKULASI_{$cleanJenis}_{$cleanSpb}_{$timestamp}.xlsx";

        return Excel::download(
            new LaporanKalkulasiRmExport($identitas),
            $fileName
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PACKAGING MATERIAL
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan empat pilihan proses Packaging Material.
     */
    public function pm()
    {
        return view('app.rmpm.pm');
    }


    public function pmInnerOuter()
    {
        return view('app.rmpm.pm-placeholder', [
            'title' => 'Pengecekan Inner / Outer',
            'subtitle' =>
            'Kelola antrean sampling dan pemeriksaan material Inner / Outer.',
            'icon' => 'mdi-chart-donut',
            'step' => 'Tahap 2',
        ]);
    }

    /*
|--------------------------------------------------------------------------
| PM - KARTON
|--------------------------------------------------------------------------
*/

    public function pmKarton()
    {
        return view('app.rmpm.karton');
    }

    public function pmKartonMenu()
    {
        return view('app.rmpm.pm-placeholder', [
            'title' => 'Menu Karton',
            'subtitle' =>
            'Daftar SPB Karton yang menunggu proses pemeriksaan dan sampling.',
            'icon' => 'mdi-format-list-bulleted-square',
            'step' => 'Karton',
        ]);
    }

    public function pmKartonDisplay(
        PackagingIncoming $packagingIncoming
    ) {
        $packagingIncoming->load([
            'jenisIncoming',
            'jenisMaterial',
            'supplier',
            'samplingStatus',
        ]);

        abort_unless(
            in_array(
                $packagingIncoming
                    ->jenisIncoming
                    ?->nama,
                [
                    'Karton',
                    'Kardus',
                ],
                true
            ),
            404,
            'Data incoming bukan kategori Karton.'
        );

        return view(
            'app.rmpm.karton-display',
            compact('packagingIncoming')
        );
    }

    public function pmPouch()
    {
        return view('app.rmpm.pm-placeholder', [
            'title' => 'Pengecekan Pouch',
            'subtitle' =>
            'Kelola antrean sampling dan pemeriksaan ukuran, seal, ketebalan, serta visual Pouch.',
            'icon' => 'mdi-package-variant',
            'step' => 'Tahap 4',
        ]);
    }

    public function pmKartonBct(
        PackagingIncoming $packagingIncoming
    ) {
        $packagingIncoming->load([
            'jenisIncoming',
            'jenisMaterial',
            'supplier',
            'samplingStatus',
            'kartonBct',
        ]);

        abort_unless(
            in_array(
                $packagingIncoming
                    ->jenisIncoming
                    ?->nama,
                [
                    'Karton',
                    'Kardus',
                ],
                true
            ),
            404,
            'Data incoming bukan kategori Karton.'
        );

        $bctData = $packagingIncoming->kartonBct;

        return view(
            'app.rmpm.karton-bct',
            compact('packagingIncoming', 'bctData')
        );
    }

    public function pmKartonBctStore(
        Request $request,
        PackagingIncoming $packagingIncoming
    ) {
        $validated = $request->validate([
            'bct4gt1' => 'nullable|numeric|min:0',
            'bct4gt2' => 'nullable|numeric|min:0',
            'resampling_count' => 'nullable|integer|min:0|max:2',
            'values' => 'nullable|array',
            'values.*' => 'nullable|numeric|min:0',
            'average' => 'nullable|numeric|min:0',
            'status' => 'nullable|string|max:50',
        ]);

        $bct = PackagingKartonBct::updateOrCreate(
            ['packaging_incoming_id' => $packagingIncoming->id],
            [
                'bct4gt1' => $validated['bct4gt1'] ?? null,
                'bct4gt2' => $validated['bct4gt2'] ?? null,
                'resampling_count' => (int) ($validated['resampling_count'] ?? 0),
                'values' => $validated['values'] ?? [],
                'average' => $validated['average'] ?? 0,
                'status' => $validated['status'] ?? 'Tidak Terisi',
                'updated_by' => auth()->id(),
            ]
        );

        if (!$bct->created_by && auth()->check()) {
            $bct->created_by = auth()->id();
            $bct->save();
        }

        // Sinkronisasi nilai rata-rata BCT ke draft/sampling jika ada
        $avg = (float) ($bct->average ?? 0);
        if ($avg > 0) {
            $draft = PackagingKartonSamplingDraft::where('packaging_incoming_id', $packagingIncoming->id)->first();
            if ($draft) {
                $samples = $draft->hasil_sampel ?? [];
                if (!isset($samples[0]) || !is_array($samples[0])) {
                    $samples[0] = [];
                }
                $samples[0]['bct'] = $avg;
                $draft->hasil_sampel = $samples;
                $draft->save();
            }

            $sampling = PackagingKartonSampling::where('packaging_incoming_id', $packagingIncoming->id)->first();
            if ($sampling) {
                $samples = $sampling->hasil_sampel ?? [];
                if (!isset($samples[0]) || !is_array($samples[0])) {
                    $samples[0] = [];
                }
                $samples[0]['bct'] = $avg;
                $sampling->hasil_sampel = $samples;
                $sampling->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Data BCT berhasil disimpan.',
            'data' => $bct,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL RAW MATERIAL
    |--------------------------------------------------------------------------
    */

    public function show($id)
    {
        $identitas = IdentitasRM::with([
            'samplingDokumen',
            'samplingKondisiMobil',
            'samplingFisikKemasan',
            'samplingFisikRaw',
            'analisaLongTerm.user',
            'analisaLongTerm.histories.user',
            'analisaLongTermHistories.user',
            'analisaRmLoggers.user',
        ])->findOrFail($id);

        $data_dokumen = $identitas->samplingDokumen;
        $data_mobil = $identitas->samplingKondisiMobil;
        $data_kemasan = $identitas->samplingFisikKemasan;
        $data_raw = $identitas->samplingFisikRaw;
        $analisa_sampel = $this->getFlattenedSamplesForIdentitas($id);
        $analisa_garam_gula = $this->getFlattenedSamplesForIdentitas($id, 'incoming');
        $analisa_short_term = $analisa_sampel;
        $analisa_bahan_kering = $this->getFlattenedSamplesForIdentitas($id, 'incoming');
        $analisa_bahan_cair = $this->getFlattenedSamplesForIdentitas($id, 'incoming');
        $analisa_long_term = $identitas->analisaLongTerm;
        $analisa_long_term_histories = $identitas->analisaLongTermHistories;
        $analisa_rm_loggers = $identitas->analisaRmLoggers;

        $konfirmasi = KonfirmasiKedatangan::with(['diterimaBy', 'dianalisaBy', 'sampling2By', 'analisa2By'])
            ->where('id_identitas', $id)
            ->first();

        $dynamicFields = $this->getDynamicFieldsForMaterial($identitas->jenis, (int) $identitas->id);
        $hasGrossWeightParam = collect($dynamicFields)->contains(fn($f) => ($f['name'] ?? '') === 'gross_weight');
        [
            'masterJenisBahans' => $masterJenisBahans,
            'masterSuppliers'   => $masterSuppliers,
            'masterAsalBahans'  => $masterAsalBahans,
        ] = $this->getMasterDropdownOptions();

        return view(
            'app.rmpm.show',
            compact(
                'identitas',
                'data_dokumen',
                'data_mobil',
                'data_kemasan',
                'data_raw',
                'analisa_sampel',
                'analisa_garam_gula',
                'analisa_short_term',
                'analisa_bahan_kering',
                'analisa_bahan_cair',
                'analisa_long_term',
                'analisa_long_term_histories',
                'analisa_rm_loggers',
                'konfirmasi',
                'dynamicFields',
                'hasGrossWeightParam',
                'masterJenisBahans',
                'masterSuppliers',
                'masterAsalBahans'
            )
        );
    }

    public function showAnalisa($id)
    {
        $identitas = IdentitasRM::with([
            'analisaLongTerm.user',
            'analisaLongTerm.histories.user',
            'analisaLongTermHistories.user',
            'analisaRmLoggers.user',
            'transaksiAnalisa.creator',
            'analisaShortTerm',
            'analisaGaramGula',
            'analisaBahanKering',
            'analisaBahanCair',
        ])->findOrFail($id);

        $existingLongTerm = $identitas->analisaLongTerm->last();
        $existingSampel = $this->getFlattenedSamplesForIdentitas($id);
        $existingShortTerm = $existingSampel;
        $existingGaramGula = $this->getFlattenedSamplesForIdentitas($id, 'incoming');
        $existingBahanKering = $this->getFlattenedSamplesForIdentitas($id, 'incoming');
        $existingBahanCair = $this->getFlattenedSamplesForIdentitas($id, 'incoming');
        $histories = $identitas->analisaLongTermHistories;
        $loggers = $identitas->analisaRmLoggers;

        $konfirmasi = KonfirmasiKedatangan::with('dianalisaBy')
            ->where('id_identitas', $id)
            ->first();

        // Cari identitas Foreman Lab RM yang melakukan Simpan Analisis (Simpan Final)
        $finalizedBy = null;
        $finalLog = $loggers->first(fn($l) => str_contains(strtolower($l->action ?? ''), 'final'));
        if ($finalLog) {
            $finalizedBy = [
                'name' => $finalLog->user_name ?? $finalLog->user?->name ?? 'Foreman Lab RM',
                'role' => $finalLog->user_role ?? $finalLog->user?->role ?? 'Foreman',
                'time' => \Carbon\Carbon::parse($finalLog->created_at)->format('d M Y H:i') . ' WIB',
            ];
        } elseif ($konfirmasi && $konfirmasi->dianalisaBy) {
            $finalizedBy = [
                'name' => $konfirmasi->dianalisaBy->name,
                'role' => $konfirmasi->dianalisaBy->role ?? 'Foreman',
                'time' => $konfirmasi->waktu_analisa ? \Carbon\Carbon::parse($konfirmasi->waktu_analisa)->format('d M Y H:i') . ' WIB' : '-',
            ];
        }

        // Cari identitas user/akun yang melakukan Simpan Sementara (Draft) per kategori
        $draftSavedBy = null;
        $draftSavedByMap = [];

        foreach ($identitas->transaksiAnalisa as $tx) {
            if ($tx->status === 'draft' && $tx->creator) {
                $catKey = strtolower(trim((string) ($tx->kategori ?: 'incoming')));
                $info = [
                    'name' => $tx->creator->name,
                    'role' => $tx->creator->role ?? '-',
                    'time' => $tx->updated_at ? \Carbon\Carbon::parse($tx->updated_at)->format('d M Y H:i') . ' WIB' : '-',
                ];
                $draftSavedByMap[$catKey] = $info;
                if (!$draftSavedBy) {
                    $draftSavedBy = $info;
                }
            }
        }

        if ($existingLongTerm && $existingLongTerm->status === 'draft' && $existingLongTerm->user) {
            $ltInfo = [
                'name' => $existingLongTerm->user->name,
                'role' => $existingLongTerm->user->role ?? '-',
                'time' => $existingLongTerm->updated_at ? \Carbon\Carbon::parse($existingLongTerm->updated_at)->format('d M Y H:i') . ' WIB' : '-',
            ];
            $draftSavedByMap['long-term'] = $ltInfo;
            if (!$draftSavedBy) {
                $draftSavedBy = $ltInfo;
            }
        }

        // Lengkapi dari Data Logger apabila ada aktivitas draft yang lebih baru
        $draftLog = $loggers->first(fn($l) => str_contains(strtolower($l->action ?? ''), 'draft') || str_contains(strtolower($l->action ?? ''), 'gross weight'));
        if ($draftLog) {
            $logInfo = [
                'name' => $draftLog->user_name ?? $draftLog->user?->name ?? '-',
                'role' => $draftLog->user_role ?? $draftLog->user?->role ?? '-',
                'time' => \Carbon\Carbon::parse($draftLog->created_at)->format('d M Y H:i') . ' WIB',
            ];
            $logCat = strtolower(trim((string) ($draftLog->kategori ?: 'incoming')));
            if (!isset($draftSavedByMap[$logCat])) {
                $draftSavedByMap[$logCat] = $logInfo;
            }
            if (!$draftSavedBy) {
                $draftSavedBy = $logInfo;
            }
        }
        if ($draftSavedBy) {
            $draftSavedByMap['default'] = $draftSavedBy;
        }

        // Preload Master Glassware Tare Weights & Quota
        $glasswares = MasterGlassware::where('status', true)->get();
        $beaker500 = [];
        $beaker250 = [];
        $cawan = [];

        foreach ($glasswares as $gw) {
            $jenisGw = strtoupper(trim($gw->jenis_glassware));
            $nomor = (string) $gw->nomor_glassware;
            $phys = trim(explode('.', (string)$gw->nomor_glassware)[0]);
            $berat = $gw->berat_glassware !== null ? (float) $gw->berat_glassware : 0;

            if (str_contains($jenisGw, '500')) {
                $beaker500[$nomor] = $berat;
                if ($phys !== '') {
                    $beaker500[$phys] = $berat;
                }
            } elseif (str_contains($jenisGw, '250')) {
                $beaker250[$nomor] = $berat;
                if ($phys !== '') {
                    $beaker250[$phys] = $berat;
                }
            } elseif (str_contains($jenisGw, 'CAWAN')) {
                $cawan[$nomor] = $berat;
                if ($phys !== '') {
                    $cawan[$phys] = $berat;
                }
            }
        }

        $beakerRows = DB::table('analisa_rm_sample_glasswares')
            ->join('analisa_rm_transaksi', 'analisa_rm_sample_glasswares.transaksi_id', '=', 'analisa_rm_transaksi.id')
            ->where(function ($q) {
                $q->whereDate('analisa_rm_sample_glasswares.updated_at', today())
                    ->orWhereDate('analisa_rm_sample_glasswares.created_at', today());
            })
            ->whereNotNull('analisa_rm_sample_glasswares.no_beaker')
            ->where('analisa_rm_sample_glasswares.no_beaker', '!=', '')
            ->where(function ($q) {
                $q->whereNotNull('analisa_rm_sample_glasswares.timbang_a')
                    ->orWhereNotNull('analisa_rm_sample_glasswares.timbang_b');
            })
            ->where('analisa_rm_transaksi.id_identitas', '!=', $id)
            ->select('analisa_rm_sample_glasswares.no_beaker', 'analisa_rm_sample_glasswares.updated_at', 'analisa_rm_sample_glasswares.created_at')
            ->get();

        $cawanRows = DB::table('analisa_rm_sample_glasswares')
            ->join('analisa_rm_transaksi', 'analisa_rm_sample_glasswares.transaksi_id', '=', 'analisa_rm_transaksi.id')
            ->where(function ($q) {
                $q->whereDate('analisa_rm_sample_glasswares.updated_at', today())
                    ->orWhereDate('analisa_rm_sample_glasswares.created_at', today());
            })
            ->whereNotNull('analisa_rm_sample_glasswares.no_cawan')
            ->where('analisa_rm_sample_glasswares.no_cawan', '!=', '')
            ->whereNotNull('analisa_rm_sample_glasswares.timbang_aa')
            ->where('analisa_rm_transaksi.id_identitas', '!=', $id)
            ->select('analisa_rm_sample_glasswares.no_cawan', 'analisa_rm_sample_glasswares.updated_at', 'analisa_rm_sample_glasswares.created_at')
            ->get();

        $beakerStats = \App\Http\Controllers\MasterGlasswareController::buildUsageFromRows($beakerRows, 'no_beaker', 'beaker');
        $cawanStats = \App\Http\Controllers\MasterGlasswareController::buildUsageFromRows($cawanRows, 'no_cawan', 'cawan');

        $totalBeakerToday = $beakerStats['total'];
        $totalCawanToday = $cawanStats['total'];
        $beakerUsage = $beakerStats['usage'];
        $cawanUsage = $cawanStats['usage'];

        $initialGlassware = [
            'status'     => true,
            'beaker_500' => $beaker500,
            'beaker_250' => $beaker250,
            'cawan'      => $cawan,
            'total_today' => [
                'beaker' => $totalBeakerToday,
                'cawan'  => $totalCawanToday,
            ],
            'usage'      => [
                'beaker' => $beakerUsage,
                'cawan'  => $cawanUsage,
            ],
            'max_limits' => [
                'beaker' => 8,
                'cawan'  => 2,
            ],
        ];

        // Preload Master Standards for this material (prioritaskan snapshot yang tersimpan di DB transaksi jika sudah ada)
        $jb = $this->resolveMasterJenisBahan($identitas->jenis);
        $standards = $jb
            ? MasterStandarRm::resolveForIdentitas((int) $identitas->id, $jb->id)
            : collect();

        $standardsMap = [];
        foreach ($standards as $s) {
            $key = strtoupper(trim($s->parameter));
            $standardsMap[$key] = [
                'parameter'   => $s->parameter,
                'min'         => $s->min_standar,
                'max'         => $s->max_standar,
                'target_text' => $s->target_text,
                'uom'         => $s->uom,
            ];
        }

        $initialStandards = [
            'status'    => true,
            'standards' => $standardsMap,
        ];

        // Preload Master Parameters (Warna, Aroma, Organo)
        $paramQuery = MasterParameterRm::where('status', true);
        if ($jb) {
            $paramQuery->where(function ($q) use ($jb) {
                $q->where('jenis_bahan_id', $jb->id)
                    ->orWhereNull('jenis_bahan_id');
            });
        }
        $paramList = $paramQuery->orderBy('urutan')->orderBy('id')->get();
        $pWarna = [];
        $pAroma = [];
        $pOrgano = [];
        $pFisik = [];
        foreach ($paramList as $p) {
            $kat = strtolower($p->kategori);
            $val = trim($p->nama_pilihan);
            if ($kat === 'warna') {
                if (!in_array($val, $pWarna)) {
                    $pWarna[] = $val;
                }
            } elseif ($kat === 'aroma') {
                if (!in_array($val, $pAroma)) {
                    $pAroma[] = $val;
                }
            } elseif ($kat === 'organo') {
                $pOrgano[] = [
                    'label'    => $val,
                    'value'    => $val,
                    'isCustom' => (bool) $p->is_custom,
                ];
            } elseif ($kat === 'fisik') {
                if (!in_array($val, $pFisik)) {
                    $pFisik[] = $val;
                }
            }
        }
        $initialParameters = [
            'status' => true,
            'data'   => [
                'warna'  => $pWarna,
                'aroma'  => $pAroma,
                'organo' => $pOrgano,
                'fisik'  => $pFisik,
            ],
        ];

        $dynamicFields = $this->getDynamicFieldsForMaterial($identitas->jenis, (int) $identitas->id);
        $hasGrossWeightParam = collect($dynamicFields)->contains(fn($f) => ($f['name'] ?? '') === 'gross_weight');

        // Preload Master Groups (Group A, B, C, D, K, P, etc.) - fokus hanya id dan grup
        $groupQuery = MasterGroupRm::where('status', true);
        if ($jb) {
            $groupQuery->where('jenis_bahan_id', $jb->id);
        }
        $rawGroups = $groupQuery->select('id', 'grup')->orderBy('grup')->get();

        if ($rawGroups->isEmpty()) {
            $allGroups = MasterGroupRm::where('status', true)->select('id', 'grup')->orderBy('grup')->get();
            $rawGroups = $allGroups->isNotEmpty() ? $allGroups : collect(['A', 'B', 'C', 'D', 'K', 'P'])->map(fn($l, $i) => (object)['id' => $i + 1, 'grup' => $l]);
        }

        $availableGroups = $rawGroups->unique('grup')->values()->map(function ($item) {
            $g = trim((string)$item->grup);
            $groupName = str_starts_with(strtoupper($g), 'GROUP') ? $g : ('Group ' . $g);
            return [
                'id'    => $item->id,
                'grup'  => $item->grup,
                'group' => $groupName,
            ];
        })->all();

        // Otorisasi Disposisi RM & Edit Data Final
        $authCheck = $this->checkDisposisiAuthorization($identitas->jenis);
        $canGiveDisposisi = $authCheck['can_disposisi'];
        $canEditFinal = $authCheck['is_foreman'];
        $requiredRoleText = $authCheck['required_role'];
        $isGulaMaterial = $authCheck['is_gula'];

        return view(
            'app.rmpm.analisa',
            compact(
                'identitas',
                'existingLongTerm',
                'existingSampel',
                'existingShortTerm',
                'existingGaramGula',
                'existingBahanKering',
                'existingBahanCair',
                'histories',
                'loggers',
                'finalizedBy',
                'draftSavedBy',
                'draftSavedByMap',
                'initialGlassware',
                'initialStandards',
                'initialParameters',
                'dynamicFields',
                'hasGrossWeightParam',
                'availableGroups',
                'canGiveDisposisi',
                'canEditFinal',
                'requiredRoleText',
                'isGulaMaterial'
            )
        );
    }

    /**
     * API Proxy untuk menarik daftar kendaraan VMS yang tersedia (by SPB),
     * opsional filter area (?area=WRM|WPM) dari server Warehouse (WRH_API).
     * Endpoint: /rmpm/vms/vehicles
     */
    public function getVmsVehicleList(Request $request, WarehouseApiService $warehouseApiService)
    {
        $area = strtoupper(trim((string) $request->query('area', '')));
        if (!in_array($area, ['WRM', 'WPM'], true)) {
            $area = null;
        }

        $result = $warehouseApiService->getVehiclesBySpbList($area);

        return response()->json($result, ($result['status'] === 'error' && empty($result['data'])) ? 500 : 200);
    }

    /**
     * API Proxy untuk menarik data kendaraan VMS (Plat Nomor & Jam Kedatangan)
     * berdasarkan Nomor SPB dari server Warehouse (WRH_API).
     * Endpoint: /rmpm/vms/vehicle/{no_spb}
     */
    public function getVmsVehicleBySpb($no_spb, WarehouseApiService $warehouseApiService)
    {
        $result = $warehouseApiService->getVehicleBySpb((string) $no_spb);

        return response()->json($result, ($result['status'] === 'error' && empty($result['data'])) ? 500 : 200);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN IDENTITAS RAW MATERIAL
    |--------------------------------------------------------------------------
    */

    private function getMasterDropdownOptions(): array
    {
        return [
            'masterJenisBahans' => MasterJenisBahan::where('status', true)->orderBy('nama')->get(),
            'masterSuppliers'   => \App\Models\MasterSupplierRm::where('status', true)->orderBy('nama_supplier')->get(),
            'masterAsalBahans'  => \App\Models\MasterAsalBahan::where('status', true)->select('asal_bahan')->distinct()->orderBy('asal_bahan')->get(),
        ];
    }

    private function findDuplicateSpbJenisResponse(string $noSpb, string $jenis, ?int $ignoreId = null)
    {
        $cleanSpb = trim($noSpb);
        $cleanJenis = strtolower(trim($jenis));

        $query = IdentitasRM::where('no_spb', $cleanSpb)
            ->whereRaw('LOWER(TRIM(jenis)) = ?', [$cleanJenis]);

        if ($ignoreId !== null) {
            $query->where('id', '!=', $ignoreId);
        }

        if (!$query->exists()) {
            return null;
        }

        return response()->json([
            'status' => 'error',
            'message' => 'No SPB "' . $cleanSpb . '" dengan jenis material "' . $jenis . '" sudah pernah diinput sebelumnya (tidak boleh duplikat).',
            'errors' => [
                'no_spb' => ['Kombinasi No SPB dan jenis bahan ini sudah terdaftar. Tidak dapat diinput 2x.']
            ]
        ], 422);
    }

    public function store(RMPMStoreRequest $request)
    {
        try {
            if ($dup = $this->findDuplicateSpbJenisResponse((string)$request->no_spb, (string)$request->jenis)) {
                return $dup;
            }

            IdentitasRM::create(
                $request->validated()
            );

            return response()->json([
                'status' => 'success',
                'message' =>
                'Data identitas RM berhasil disimpan.',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' =>
                'Terjadi kesalahan, silakan coba lagi.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function isSupervisorUp(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        $roleNorm = strtolower(trim((string) ($user->role ?? '')));
        $isSpvRole = in_array($roleNorm, [
            'supervisor',
            'supervisor rmpm',
            'head of dapartement',
            'head of department',
            'head of dept',
        ], true);

        if (!$isSpvRole) {
            return false;
        }

        return str_starts_with($roleNorm, 'head of')
            || $user->hasPermission('rm-master-edit')
            || $user->hasPermission('rm-analisis-disposisi-spv');
    }

    public function edit($id)
    {
        if (!$this->isSupervisorUp()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Hanya Supervisor ke atas yang dapat mengedit data identitas RM.',
            ], 403);
        }

        try {
            $identitas = IdentitasRM::findOrFail($id);

            return response()->json([
                'status' => 'success',
                'data'   => [
                    'id'                          => $identitas->id,
                    'no_spb'                      => $identitas->no_spb,
                    'no_plat'                     => $identitas->no_plat,
                    'no_kontainer'                => $identitas->no_kontainer,
                    'tanggal_kedatangan'          => $identitas->tanggal_kedatangan,
                    'tanggal_kedatangan_formatted' => $identitas->tanggal_kedatangan
                        ? \Carbon\Carbon::parse($identitas->tanggal_kedatangan)->format('Y-m-d\TH:i')
                        : '',
                    'jenis'                       => $identitas->jenis,
                    'supplier'                    => $identitas->supplier,
                    'asal_bahan'                  => $identitas->asal_bahan,
                    'jumlah_kedatangan'           => $identitas->jumlah_kedatangan,
                    'lot_batch'                   => $identitas->lot_batch,
                    'exp_date'                    => $identitas->exp_date,
                    'exp_date_formatted'          => $identitas->exp_date
                        ? \Carbon\Carbon::parse($identitas->exp_date)->format('Y-m-d')
                        : '',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Data identitas RM tidak ditemukan.',
            ], 404);
        }
    }

    public function update(RMPMStoreRequest $request, $id)
    {
        if (!$this->isSupervisorUp()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Hanya Supervisor ke atas yang dapat memperbarui data identitas RM.',
            ], 403);
        }

        try {
            $identitas = IdentitasRM::findOrFail($id);

            if ($dup = $this->findDuplicateSpbJenisResponse((string)$request->no_spb, (string)$request->jenis, (int)$identitas->id)) {
                return $dup;
            }

            $identitas->update($request->validated());

            return response()->json([
                'status'  => 'success',
                'message' => 'Data identitas RM berhasil diperbarui.',
                'data'    => $identitas->fresh(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat memperbarui data identitas RM.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | QR CODE
    |--------------------------------------------------------------------------
    */

    public function getQRCode($id)
    {
        try {
            $identitas = IdentitasRM::findOrFail($id);

            $qrText = url(
                '/rmpm/' . $id . '/analisa'
            );

            $qrCode = DNS2DFacade::getBarcodePNG(
                $qrText,
                'QRCODE'
            );

            $tanggal = \Carbon\Carbon::parse(
                $identitas->created_at
            )->format('Y-m-d');

            $label =
                'RMPM/' .
                $identitas->no_spb .
                '/' .
                $tanggal .
                '/' .
                $identitas->id;

            return response()->json([
                'status' => 'success',
                'qrCode' => $qrCode,
                'label' => $label,

                'tanggal' => \Carbon\Carbon::parse(
                    $identitas->tanggal_kedatangan
                )
                    ->locale('id')
                    ->isoFormat('D MMMM Y'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' =>
                'Gagal generate QR Code: ' .
                    $e->getMessage(),
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | KONFIRMASI
    |--------------------------------------------------------------------------
    */

    public function getKonfirmasi($id)
    {
        try {
            $identitas = IdentitasRM::with([
                'samplingKondisiMobil',
                'samplingDokumen',
                'samplingFisikKemasan',
                'samplingFisikRaw',
            ])->findOrFail($id);

            $konfirmasi = KonfirmasiKedatangan::with(['diterimaBy', 'dianalisaBy', 'sampling2By', 'analisa2By'])
                ->where('id_identitas', $id)
                ->first();

            $user = auth()->user();
            $rawRole = $user->role ?? '';
            $roleNorm = strtolower(trim($rawRole));
            $isSupervisor = in_array($roleNorm, ['supervisor', 'supervisor rmpm', 'head of dapartement', 'head of department', 'head of dept', 'dept head'], true);
            $isQcField = $user?->isQcFieldRm() ?? false;
            $isAnalis = (!$isQcField && in_array($roleNorm, ['analis rm', 'analis kimia', 'analis mikro', 'foreman'], true))
                || (!$isSupervisor && $user?->hasPermission('rm-analisis-konfirmasi-jam'));

            $canEditSampling = $isQcField || $isSupervisor;
            $canEditAnalisa = $isAnalis || $isSupervisor;

            $jamSamplingExist = !empty($konfirmasi?->waktu_kedatangan);
            $jamSampling2Exist = !empty($konfirmasi?->waktu_sampling_2);
            $jamAnalisaExist = !empty($konfirmasi?->waktu_analisa);
            $jamAnalisa2Exist = !empty($konfirmasi?->waktu_analisa_2);

            return response()->json([
                'status' => 'success',
                'jam_analisa_exists' => $jamAnalisaExist,
                'jam_analisa_2_exists' => $jamAnalisa2Exist,
                'jam_kedatangan_exists' => $jamSamplingExist,
                'jam_sampling_exists' => $jamSamplingExist,
                'jam_sampling_2_exists' => $jamSampling2Exist,
                'jam_analisa' => $konfirmasi?->waktu_analisa ? \Carbon\Carbon::parse($konfirmasi->waktu_analisa)->format('Y-m-d\TH:i') : null,
                'jam_analisa_formatted' => $konfirmasi?->waktu_analisa ? \Carbon\Carbon::parse($konfirmasi->waktu_analisa)->translatedFormat('d/m/Y H:i') : null,
                'jam_analisa_2' => $konfirmasi?->waktu_analisa_2 ? \Carbon\Carbon::parse($konfirmasi->waktu_analisa_2)->format('Y-m-d\TH:i') : null,
                'jam_analisa_2_formatted' => $konfirmasi?->waktu_analisa_2 ? \Carbon\Carbon::parse($konfirmasi->waktu_analisa_2)->translatedFormat('d/m/Y H:i') : null,
                'jam_kedatangan' => $konfirmasi?->waktu_kedatangan ? \Carbon\Carbon::parse($konfirmasi->waktu_kedatangan)->format('Y-m-d\TH:i') : null,
                'jam_sampling' => $konfirmasi?->waktu_kedatangan ? \Carbon\Carbon::parse($konfirmasi->waktu_kedatangan)->format('Y-m-d\TH:i') : null,
                'jam_sampling_formatted' => $konfirmasi?->waktu_kedatangan ? \Carbon\Carbon::parse($konfirmasi->waktu_kedatangan)->translatedFormat('d/m/Y H:i') : null,
                'jam_sampling_2' => $konfirmasi?->waktu_sampling_2 ? \Carbon\Carbon::parse($konfirmasi->waktu_sampling_2)->format('Y-m-d\TH:i') : null,
                'jam_sampling_2_formatted' => $konfirmasi?->waktu_sampling_2 ? \Carbon\Carbon::parse($konfirmasi->waktu_sampling_2)->translatedFormat('d/m/Y H:i') : null,
                'sampling_by' => $konfirmasi?->diterimaBy?->name ?? null,
                'sampling_2_by' => $konfirmasi?->sampling2By?->name ?? null,
                'analisa_by' => $konfirmasi?->dianalisaBy?->name ?? null,
                'analisa_2_by' => $konfirmasi?->analisa2By?->name ?? null,
                'user_role' => $rawRole,
                'can_edit_sampling' => $canEditSampling,
                'can_edit_analisa' => $canEditAnalisa,
                'sampling_complete' => (bool) $identitas->isSamplingComplete(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data konfirmasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function updateKonfirmasi(Request $request)
    {
        $request->validate([
            'id' => [
                'required',
                'exists:identitas_rm,id',
            ],
            'jam' => [
                'required',
            ],
            'tipe' => [
                'nullable',
                'in:kedatangan,sampling,sampling_2,analisa,analisa_2',
            ],
        ]);

        $user = auth()->user();
        $rawRole = $user->role ?? '';
        $roleNorm = strtolower(trim($rawRole));

        $isSupervisor = in_array($roleNorm, ['supervisor', 'supervisor rmpm', 'head of dapartement', 'head of department', 'head of dept', 'dept head'], true);
        $isQcField = $user?->isQcFieldRm() ?? false;
        $isAnalis = (!$isQcField && in_array($roleNorm, ['analis rm', 'analis kimia', 'analis mikro', 'foreman'], true))
            || (!$isSupervisor && $user?->hasPermission('rm-analisis-konfirmasi-jam'));

        $inputTipe = $request->input('tipe', 'sampling');
        $isSamplingGroup = in_array($inputTipe, ['kedatangan', 'sampling', 'sampling_2'], true);
        $isAnalisaGroup = in_array($inputTipe, ['analisa', 'analisa_2'], true);

        // Otoritas Gating
        if ($isSamplingGroup && !$isQcField && !$isSupervisor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak: Hanya QC Field (Analis Field) atau Supervisor yang berhak mengonfirmasi Jam Sampling.',
            ], 403);
        }

        if ($isAnalisaGroup && !$isAnalis && !$isSupervisor) {
            return response()->json([
                'status' => 'error',
                'message' => 'Akses ditolak: Hanya Analis Laboratorium atau Supervisor yang berhak mengonfirmasi Jam Selesai Analisa.',
            ], 403);
        }

        $konfirmasi = KonfirmasiKedatangan::firstOrNew(['id_identitas' => $request->id]);
        $vmsSync = null;

        if ($inputTipe === 'analisa') {
            if (!empty($konfirmasi->waktu_analisa)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Jam Selesai Analisa 1 sudah dikonfirmasi dan tidak dapat diubah lagi.',
                ], 422);
            }
            $konfirmasi->waktu_analisa = $request->jam;
            $jamUserRole = strtolower(trim((string) ($user->role ?? '')));
            if (!in_array($jamUserRole, ['supervisor', 'supervisor rmpm', 'head of dapartement', 'head of department', 'head of dept'], true)) {
                $konfirmasi->dianalisa_by = $user->id;
            }
            $konfirmasi->save();
            $message = 'Konfirmasi Jam Selesai Analisa 1 berhasil disimpan.';
        } elseif ($inputTipe === 'analisa_2') {
            if (!empty($konfirmasi->waktu_analisa_2)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Jam Selesai Analisa ke-2 sudah dikonfirmasi dan tidak dapat diubah lagi.',
                ], 422);
            }
            $konfirmasi->waktu_analisa_2 = $request->jam;
            $konfirmasi->analisa_2_by = $user->id;
            $konfirmasi->save();
            $message = 'Konfirmasi Jam Selesai Analisa ke-2 berhasil disimpan.';
        } elseif ($inputTipe === 'sampling_2') {
            if (!empty($konfirmasi->waktu_sampling_2)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Jam Sampling ke-2 sudah dikonfirmasi dan tidak dapat diubah lagi.',
                ], 422);
            }
            $konfirmasi->waktu_sampling_2 = $request->jam;
            $konfirmasi->sampling_2_by = $user->id;
            $konfirmasi->save();
            $message = 'Konfirmasi Jam Sampling ke-2 (STA / Akhir) berhasil disimpan.';
        } else {
            if (!empty($konfirmasi->waktu_kedatangan)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Jam Sampling 1 (Awal) sudah dikonfirmasi dan tidak dapat diubah lagi.',
                ], 422);
            }
            $konfirmasi->waktu_kedatangan = $request->jam;
            $konfirmasi->diterima_by = $user->id;
            $konfirmasi->save();
            $message = 'Konfirmasi Jam Sampling 1 (Awal) berhasil disimpan.';

            $identitas = IdentitasRM::find($request->id);
            $vmsSync = $this->syncVehicleStartSampling(
                $identitas,
                (string) $konfirmasi->waktu_kedatangan,
                $user?->name
            );
        }

        $responsePayload = [
            'status' => 'success',
            'message' => $message,
        ];
        if ($vmsSync !== null) {
            $responsePayload['vms_sync'] = $vmsSync;
        }

        return response()->json($responsePayload, 200);
    }

    /*
    |--------------------------------------------------------------------------
    | ANALISA LONG TERM
    |--------------------------------------------------------------------------
    */

    public function storeLongTerm(Request $request)
    {
        $identitasObj = IdentitasRM::findOrFail($request->id_identitas);
        $authCheck = $this->checkDisposisiAuthorization($identitasObj->jenis);

        $saveAction = $request->input('save_action', 'final');
        $userRole = strtolower(trim(auth()->user()->role ?? ''));
        $isFieldUser = auth()->user()?->isQcFieldRm() ?? false;

        $existingLongTerm = AnalisaLongTerm::where('id_identitas', $request->id_identitas)->latest()->first();
        $isEditingFinal = ($existingLongTerm && $existingLongTerm->status && $existingLongTerm->status !== 'draft');
        $canEditFinal = $authCheck['is_foreman'];

        if ($isEditingFinal) {
            if (!$canEditFinal) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Data analisa Long Term sudah berstatus FINAL dan tidak dapat diubah lagi.',
                ], 422);
            }
            // Pertahankan status final saat diedit oleh Foreman / Supervisor / Head Of Dapartement
            $saveAction = 'final';
        } else {
            // Otorisasi Disposisi Long Term (Gula Tebu & Kelapa): Hanya oleh Supervisor
            if (!$authCheck['can_disposisi']) {
                if ($saveAction === 'final') {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Pemberian disposisi untuk material Gula Tebu dan Gula Kelapa hanya dapat dilakukan oleh Supervisor.',
                    ], 403);
                }
                $saveAction = 'draft';
            }

            if ($isFieldUser) {
                $saveAction = 'draft';
            }
        }
        $isDraft = ($saveAction === 'draft');

        $rules = [
            'id_identitas' => [
                'required',
                'exists:identitas_rm,id',
            ],
            'keterangan' => [
                'nullable',
                'string',
            ],
        ];

        $requireDisposisiFields = !$isDraft && ($authCheck['can_disposisi'] || !$isEditingFinal);
        if (!$requireDisposisiFields) {
            $rules['uji_kristal'] = $isDraft ? ['nullable', 'in:positif,negatif,'] : ['required', 'in:positif,negatif'];
            $rules['disposisi'] = ['nullable', 'in:Release,Release Bersyarat,Diterima Bersyarat,Reject,'];
            $rules['group'] = ['nullable', 'string', 'max:50'];
        } else {
            $rules['uji_kristal'] = ['required', 'in:positif,negatif'];
            $rules['disposisi'] = ['required', 'in:Release,Release Bersyarat,Diterima Bersyarat,Reject'];
            if (in_array($request->disposisi, ['Release', 'Release Bersyarat', 'Diterima Bersyarat'])) {
                $rules['group'] = ['required', 'string', 'max:50'];
            }
        }

        if ($request->hasFile('attachments')) {
            $rules['attachments'] = ['nullable', 'array', 'max:5'];
            $rules['attachments.*'] = ['file', 'mimes:jpeg,jpg,png,webp', 'max:2048'];
        } elseif ($request->hasFile('attachment')) {
            $rules['attachment'] = ['nullable', 'file', 'mimes:jpeg,jpg,png,webp', 'max:2048'];
        }

        $request->validate($rules);

        $ujiKristal = $request->filled('uji_kristal') ? $request->uji_kristal : null;

        $disposisi = null;
        $group = null;
        if ($authCheck['can_disposisi']) {
            $disposisi = $request->filled('disposisi') ? $request->disposisi : null;
            if (!$isDraft && $ujiKristal === 'negatif' && empty($disposisi)) {
                $disposisi = 'Release';
            }
            $group = in_array($disposisi, ['Release', 'Release Bersyarat', 'Diterima Bersyarat']) ? ($request->filled('group') ? $request->group : null) : null;
        } else {
            // User tidak memiliki otorisasi disposisi, pertahankan yang sudah ada jika ada
            $disposisi = $existingLongTerm?->disposisi;
            $group = $existingLongTerm?->group;
        }

        // Collect existing saved photos
        $photoList = [];
        if ($request->filled('existing_attachments')) {
            $existing = $request->existing_attachments;
            if (is_string($existing)) {
                $decoded = json_decode($existing, true);
                $existing = is_array($decoded) ? $decoded : [$existing];
            }
            if (is_array($existing)) {
                foreach ($existing as $item) {
                    if (is_string($item)) {
                        $clean = basename(urldecode(trim($item)));
                        if ($clean !== '' && $clean !== '-' && !in_array($clean, $photoList)) {
                            $photoList[] = $clean;
                        }
                    }
                }
            }
        }

        // Process uploaded files (max 5 photos total)
        $filesToUpload = [];
        if ($request->hasFile('attachments')) {
            $raw = $request->file('attachments');
            $filesToUpload = is_array($raw) ? $raw : [$raw];
        } elseif ($request->hasFile('attachment')) {
            $raw = $request->file('attachment');
            $filesToUpload = is_array($raw) ? $raw : [$raw];
        } else {
            $all = $request->allFiles();
            foreach ($all as $f) {
                if (is_array($f)) {
                    foreach ($f as $subF) {
                        if ($subF instanceof \Illuminate\Http\UploadedFile && $subF->isValid()) {
                            $filesToUpload[] = $subF;
                        }
                    }
                } elseif ($f instanceof \Illuminate\Http\UploadedFile && $f->isValid()) {
                    $filesToUpload[] = $f;
                }
            }
        }

        foreach ($filesToUpload as $file) {
            if (!$file instanceof \Illuminate\Http\UploadedFile || !$file->isValid()) {
                continue;
            }
            if (count($photoList) >= 5) {
                break;
            }
            $ext = $file->getClientOriginalExtension() ?: ($file->extension() ?: 'jpg');
            $filename =
                'attachment_' .
                time() .
                '_' .
                uniqid() .
                '.' .
                strtolower($ext);

            $file->storeAs(
                'uploads/attachment_analisa',
                $filename,
                'public'
            );

            $photoList[] = basename($filename);
        }

        // Safety fallback: If still empty and no new files were uploaded, check if existing record in DB already has photos
        if (empty($photoList) && empty($filesToUpload)) {
            $existingRecord = AnalisaLongTerm::where('id_identitas', $request->id_identitas)->latest()->first();
            if ($existingRecord && !empty($existingRecord->photos)) {
                $photoList = $existingRecord->photos;
            }
        }

        if (!$isDraft && $ujiKristal === 'positif' && empty($photoList)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Lampiran gambar kristal wajib diunggah (minimal 1 foto, maksimal 5 foto) untuk uji kristal positif.',
            ], 422);
        }

        // Find existing record or create new
        $analisa = AnalisaLongTerm::where('id_identitas', $request->id_identitas)->latest()->first();

        if ($analisa && ($analisa->status === 'draft' || $isEditingFinal)) {
            $createdByLong = ($isEditingFinal && !$authCheck['can_disposisi'])
                ? $analisa->created_by
                : auth()->id();

            $analisa->update([
                'uji_kristal' => $ujiKristal,
                'disposisi' => $disposisi,
                'group' => $group,
                'attachment' => $photoList,
                'keterangan' => $request->keterangan,
                'status' => $isDraft ? 'draft' : 'final',
                'created_by' => $createdByLong,
            ]);
        } else {
            $analisa = AnalisaLongTerm::create([
                'id_identitas' => $request->id_identitas,
                'uji_kristal' => $ujiKristal,
                'disposisi' => $disposisi,
                'group' => $group,
                'attachment' => $photoList,
                'keterangan' => $request->keterangan,
                'status' => $isDraft ? 'draft' : 'final',
                'created_by' => auth()->id(),
            ]);
        }

        // Update konfirmasi kedatangan agar Foreman Lab RM tercatat resmi pada form/dokumen saat simpan final
        if (!$isDraft) {
            $konfirmasi = KonfirmasiKedatangan::firstOrNew(['id_identitas' => $request->id_identitas]);
            $currentRole = strtolower(trim((string) (auth()->user()?->role ?? '')));
            if ($currentRole === 'foreman') {
                $konfirmasi->dianalisa_by = auth()->id();
            }
            if (empty($konfirmasi->waktu_analisa)) {
                $konfirmasi->waktu_analisa = now()->format('Y-m-d H:i:s');
            }
            $konfirmasi->save();
        }

        // Record history log (only on manual save / final save, not on silent auto-saves)
        $isAutoSave = $request->boolean('is_auto_save') || $request->input('is_auto_save') == '1';
        if (!$isAutoSave) {
            AnalisaLongTermHistory::create([
                'analisa_long_term_id' => $analisa->id,
                'id_identitas' => $request->id_identitas,
                'user_id' => auth()->id(),
                'action' => $isDraft ? 'Simpan Sementara' : 'Simpan Final',
                'uji_kristal' => $ujiKristal,
                'disposisi' => $disposisi,
                'group' => $group,
                'attachment' => $photoList,
                'keterangan' => $request->keterangan,
            ]);

            $loggerAction = $isDraft
                ? 'Simpan Sementara (Draft)'
                : ($isEditingFinal ? 'Update Data Final Analisis' : 'Simpan Final Analisis');
            if ($isFieldUser) {
                $loggerAction = 'Input Gross Weight (QC Field)';
            }

            $summaryItems = [
                'Uji Kristal'   => $ujiKristal ?? '-',
                'Lampiran Foto' => count($photoList) . ' foto',
            ];
            if (!empty($disposisi)) {
                $summaryItems['Disposisi'] = $disposisi;
            }
            if (!empty($group)) {
                $summaryItems['Group'] = $group;
            }

            $this->logAnalisaActivity(
                idIdentitas: (int)$request->id_identitas,
                kategori: 'long-term',
                action: $loggerAction,
                disposisi: $disposisi,
                group: $group,
                keterangan: $request->keterangan,
                parameterSummary: $summaryItems
            );
        }

        $vmsSync = null;
        if (!$isDraft && !$isAutoSave && !$isFieldUser && !empty($disposisi)) {
            $vmsSync = $this->syncVehicleDisposition(
                $identitasObj,
                $disposisi,
                $request->keterangan ?? null,
                $group,
                'long-term',
                auth()->user()?->name
            );
        }

        $responsePayload = [
            'status' => 'success',
            'message' => $isDraft
                ? 'Data analisa berhasil disimpan sementara (Draft).'
                : 'Data analisa long term berhasil disimpan.',
            'data' => $analisa,
            'saved_by' => [
                'name' => auth()->user()?->name ?? 'User',
                'role' => auth()->user()?->role ?? '-',
                'time' => now()->format('d M Y H:i') . ' WIB',
            ],
        ];
        if ($vmsSync !== null) {
            $responsePayload['vms_sync'] = $vmsSync;
        }

        return response()->json($responsePayload, 201);
    }

    /*
    |--------------------------------------------------------------------------
    | ANALISA SAMPEL TERPADU (SEMUA BAHAN BAKU)
    |--------------------------------------------------------------------------
    */
    public function storeSampel(Request $request)
    {
        $kategori = $request->input('kategori', 'incoming');
        if (!in_array($kategori, ['incoming', 'sta', 'monitoring'])) {
            $kategori = 'incoming';
        }

        $identitasObj = IdentitasRM::findOrFail($request->id_identitas);
        $authCheck = $this->checkDisposisiAuthorization($identitasObj->jenis);

        $saveAction = $request->input('save_action', 'final');
        $userRole = strtolower(trim(auth()->user()->role ?? ''));
        $isFieldUser = auth()->user()?->isQcFieldRm() ?? false;

        // Cek apakah data untuk kategori ini sudah FINAL
        $existing = TransaksiAnalisaRM::where('id_identitas', $request->id_identitas)
            ->where('kategori', $kategori)
            ->first();
        $isEditingFinal = ($existing && $existing->status && $existing->status !== 'draft');
        $canEditFinal = $authCheck['is_foreman'];

        if ($isEditingFinal) {
            if (!$canEditFinal && !$isFieldUser) {
                $kategoriLabels = [
                    'incoming'   => 'Incoming',
                    'sta'        => 'STA (Short Term Analisa)',
                    'monitoring' => 'Monitoring',
                ];
                $label = $kategoriLabels[$kategori] ?? 'Analisa';
                return response()->json([
                    'status'  => 'error',
                    'message' => "Data analisa {$label} sudah berstatus FINAL dan tidak dapat diubah lagi.",
                ], 422);
            }
            $saveAction = ($isFieldUser) ? 'draft' : 'final';
        } else {
            // Otorisasi Disposisi RM: Gula Tebu & Kelapa oleh Supervisor; Material lain oleh Foreman/Supervisor
            if (!$authCheck['can_disposisi']) {
                if ($saveAction === 'final') {
                    return response()->json([
                        'status'  => 'error',
                        'message' => $authCheck['is_gula']
                            ? 'Pemberian disposisi untuk material Gula Tebu dan Gula Kelapa hanya dapat dilakukan oleh Supervisor.'
                            : 'Pemberian disposisi untuk material ini hanya dapat dilakukan oleh Foreman atau Supervisor.',
                    ], 403);
                }
                $saveAction = 'draft';
            }

            if ($isFieldUser) {
                $saveAction = 'draft';
            }
        }
        $isDraft = ($saveAction === 'draft');

        $disposisiRequiredOnSave = !$isDraft && $authCheck['can_disposisi'];
        $request->validate([
            'id_identitas' => 'required|exists:identitas_rm,id',
            'disposisi'    => $disposisiRequiredOnSave ? 'required|in:Release,Release Bersyarat,Diterima Bersyarat,Reject' : 'nullable|in:Release,Release Bersyarat,Diterima Bersyarat,Reject,',
            'group'        => 'nullable|string|max:50',
            'keterangan'   => 'nullable|string',
            'kategori'     => 'nullable|string|in:incoming,sta,monitoring',
        ]);

        DB::beginTransaction();

        try {
            $dynamicArrays = [];
            foreach ($request->all() as $rKey => $rVal) {
                if (is_array($rVal) && !in_array($rKey, ['attachments'], true)) {
                    $dynamicArrays[] = $rVal;
                }
            }
            $counts = !empty($dynamicArrays) ? array_map('count', $dynamicArrays) : [1];
            $jumlah = max(1, ...$counts);

            $statusToSave = $isDraft ? 'draft' : 'final';
            if ($isFieldUser && $existing) {
                $statusToSave = $existing->status;
            }

            $effectiveDisposisi = $authCheck['can_disposisi']
                ? ($isFieldUser ? ($existing->disposisi ?? null) : $request->disposisi)
                : ($existing->disposisi ?? null);
            $groupVal = in_array($effectiveDisposisi, ['Release', 'Release Bersyarat', 'Diterima Bersyarat'])
                ? ($authCheck['can_disposisi'] && !$isFieldUser
                    ? ($request->filled('group') ? $request->group : null)
                    : ($existing->group ?? null))
                : null;

            // Pastikan pada form & record utama, yang tercatat sebagai penyimpan analisis final adalah pihak berwenang
            $createdByToSave = auth()->id();
            if ($isFieldUser && $existing && $existing->created_by) {
                $createdByToSave = $existing->created_by;
            } elseif ($existing && $existing->status === 'final' && !$authCheck['can_disposisi']) {
                $createdByToSave = $existing->created_by;
            }

            // Simpan ke skema normalisasi dinamis (Table 2 Transaksi & Table 4 Sample Detail)
            $transaksi = TransaksiAnalisaRM::updateOrCreate(
                [
                    'id_identitas' => $request->id_identitas,
                    'kategori'     => $kategori,
                ],
                [
                    'disposisi'    => $effectiveDisposisi,
                    'group'        => $groupVal,
                    'status'       => $statusToSave,
                    'keterangan'   => $isFieldUser ? ($existing->keterangan ?? null) : $request->keterangan,
                    'created_by'   => $createdByToSave,
                ]
            );

            $isAutoSave = $request->boolean('is_auto_save') || $request->input('is_auto_save') == '1';

            // Hapus sampel yang melebihi jumlah baru jika jumlah sampel dikurangi (hanya oleh tim Lab/Foreman/SPV, bukan QC Field)
            if (!$isFieldUser) {
                $transaksi->details()->where('sampel_ke', '>', $jumlah)->delete();
                $transaksi->glasswares()->where('sampel_ke', '>', $jumlah)->delete();
            }

            $jb = $this->resolveMasterJenisBahan($identitasObj?->jenis);
            $masterStandards = $jb
                ? MasterStandarRm::resolveForIdentitas($identitasObj?->id ? (int) $identitasObj->id : null, $jb->id)
                : collect();

            $detailsBatch = [];
            $glasswaresBatch = [];

            for ($i = 0; $i < $jumlah; $i++) {
                $sampelKe = $i + 1;
                $savedParams = [];

                // 1. Simpan setiap parameter yang didefinisikan di master standar
                foreach ($masterStandards as $std) {
                    $paramName = $std->parameter;
                    $upper = strtoupper(trim($paramName));
                    $isGrossWeightParam = !str_contains($upper, 'BERAT JENIS')
                        && (str_contains($upper, 'WEIGHT') || str_contains($upper, 'BERAT') || str_contains($upper, 'GROSS'));

                    // QC Field (Analis Field) HANYA boleh menulis parameter Gross Weight agar tidak menimpa data lab lain
                    if ($isFieldUser && !$isGrossWeightParam) {
                        continue;
                    }

                    $val = null;

                    if (str_contains($upper, 'BRIX')) {
                        $val = $request->brix[$i] ?? null;
                    } elseif ($upper === 'PH' || preg_match('/\bPH\b/i', $upper)) {
                        $val = $request->ph[$i] ?? null;
                    } elseif (str_contains($upper, 'KOTORAN')) {
                        $val = $request->kotoran[$i] ?? null;
                    } elseif (str_contains($upper, 'KADAR AIR') || $upper === 'KA' || $upper === '%KA') {
                        $val = $request['%ka'][$i] ?? ($request->ka[$i] ?? null);
                    } elseif (str_contains($upper, 'NACL')) {
                        $val = $request['%nacl'][$i] ?? ($request->nacl[$i] ?? null);
                    } elseif (str_contains($upper, 'ORGANO') || str_contains($upper, 'RASA')) {
                        $val = $request->organo[$i] ?? ($request->rasa[$i] ?? null);
                    } elseif (str_contains($upper, 'WARNA')) {
                        $val = $request->warna[$i] ?? null;
                    } elseif (str_contains($upper, 'AROMA')) {
                        $val = $request->aroma[$i] ?? null;
                    } elseif (str_contains($upper, 'BERAT JENIS')) {
                        $val = $request->berat_jenis[$i] ?? null;
                    } elseif (str_contains($upper, 'SUHU')) {
                        $val = $request->suhu[$i] ?? null;
                    } elseif (str_contains($upper, 'AW')) {
                        $val = $request->aw[$i] ?? null;
                    } elseif (str_contains($upper, 'VISKOSITAS')) {
                        $val = $request->viskositas[$i] ?? null;
                    } elseif (str_contains($upper, 'TN') || str_contains($upper, 'NITROGEN')) {
                        $val = $request['%tn'][$i] ?? ($request->tn[$i] ?? null);
                    } elseif (str_contains($upper, 'WEIGHT') || str_contains($upper, 'BERAT') || str_contains($upper, 'GROSS')) {
                        $val = $request->gross_weight[$i] ?? null;
                    } elseif (str_contains($upper, 'FISIK')) {
                        $val = $request->fisik[$i] ?? null;
                    } else {
                        $slug = Str::slug($paramName, '_');
                        $dynArr = $request->input($slug);
                        $val = is_array($dynArr) ? ($dynArr[$i] ?? null) : null;
                    }

                    if ($val !== null && $val !== '') {
                        $valTrim = trim((string) $val);
                        if (preg_match('/^-?\d+,\d+$/', $valTrim)) {
                            $valTrim = str_replace(',', '.', $valTrim);
                        }
                        $val = $valTrim;

                        $isSesuai = true;
                        if ($std->min_standar !== null && is_numeric($val) && (float)$val < (float)$std->min_standar) {
                            $isSesuai = false;
                        }
                        if ($std->max_standar !== null && is_numeric($val) && (float)$val > (float)$std->max_standar) {
                            $isSesuai = false;
                        }

                        $detailsBatch[] = [
                            'transaksi_id'      => $transaksi->id,
                            'sampel_ke'         => $sampelKe,
                            'master_standar_id' => $std->id,
                            'parameter'         => $paramName,
                            'jenis_standar'     => $std->jenis_standar,
                            'min_standar'       => $std->min_standar,
                            'max_standar'       => $std->max_standar,
                            'target_text'       => $std->target_text,
                            'uom'               => $std->uom,
                            'nilai'             => (string)$val,
                            'is_sesuai'         => $isSesuai,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ];

                        $savedParams[strtoupper(trim($paramName))] = true;
                        if (str_contains($upper, 'KADAR AIR') || $upper === 'KA' || $upper === '%KA') {
                            $savedParams['KA'] = true;
                            $savedParams['%KA'] = true;
                        }
                        if (str_contains($upper, 'NACL')) {
                            $savedParams['NACL'] = true;
                            $savedParams['%NACL'] = true;
                        }
                        if (str_contains($upper, 'TN')) {
                            $savedParams['TN'] = true;
                            $savedParams['%TN'] = true;
                        }
                        if (str_contains($upper, 'BERAT JENIS')) {
                            $savedParams['BERATJENIS'] = true;
                        } elseif (str_contains($upper, 'WEIGHT') || str_contains($upper, 'BERAT') || str_contains($upper, 'GROSS')) {
                            $savedParams['GROSSWEIGHT'] = true;
                        }
                    }
                }

                // 2. Simpan parameter tambahan form jika ada nilai tapi belum masuk master standar
                $extraParams = ($isFieldUser)
                    ? [
                        'Gross Weight' => $request->gross_weight[$i] ?? null,
                    ]
                    : [
                        'Brix'         => $request->brix[$i] ?? null,
                        'pH'           => $request->ph[$i] ?? null,
                        '%KA'          => $request['%ka'][$i] ?? ($request->ka[$i] ?? null),
                        '%NaCl'        => $request['%nacl'][$i] ?? ($request->nacl[$i] ?? null),
                        'Kotoran'      => $request->kotoran[$i] ?? null,
                        'Organo'       => $request->organo[$i] ?? ($request->rasa[$i] ?? null),
                        'Warna'        => $request->warna[$i] ?? null,
                        'Aroma'        => $request->aroma[$i] ?? null,
                        'Berat Jenis'  => $request->berat_jenis[$i] ?? null,
                        'Suhu'         => $request->suhu[$i] ?? null,
                        'Aw'           => $request->aw[$i] ?? null,
                        'Viskositas'   => $request->viskositas[$i] ?? null,
                        '%TN'          => $request['%tn'][$i] ?? ($request->tn[$i] ?? null),
                        'Gross Weight' => $request->gross_weight[$i] ?? null,
                        'Fisik'        => $request->fisik[$i] ?? null,
                    ];

                foreach ($extraParams as $pName => $pVal) {
                    $uKey = strtoupper(trim(str_replace(['%', ' ', '_'], '', $pName)));
                    $isAlreadySaved = false;
                    foreach (array_keys($savedParams) as $sp) {
                        $spKey = strtoupper(trim(str_replace(['%', ' ', '_'], '', $sp)));
                        if ($spKey === $uKey || str_contains($spKey, $uKey) || str_contains($uKey, $spKey)) {
                            $isAlreadySaved = true;
                            break;
                        }
                    }
                    if (!$isAlreadySaved && $pVal !== null && $pVal !== '') {
                        $pValTrim = trim((string) $pVal);
                        if (preg_match('/^-?\d+,\d+$/', $pValTrim)) {
                            $pValTrim = str_replace(',', '.', $pValTrim);
                        }
                        $detailsBatch[] = [
                            'transaksi_id'      => $transaksi->id,
                            'sampel_ke'         => $sampelKe,
                            'master_standar_id' => null,
                            'parameter'         => $pName,
                            'jenis_standar'     => null,
                            'min_standar'       => null,
                            'max_standar'       => null,
                            'target_text'       => null,
                            'uom'               => null,
                            'nilai'             => (string)$pValTrim,
                            'is_sesuai'         => true,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ];
                    }
                }

                // 3. Simpan glassware HANYA jika alat benar-benar dipakai menimbang (mencegah kuota cawan/beaker habis palsu dari default dropdown)
                if (!$isFieldUser) {
                    $timbangAVal = $this->nullableFloat($request->timbang_a[$i] ?? null);
                    $timbangBVal = $this->nullableFloat($request->timbang_b[$i] ?? null);
                    $timbangAaVal = $this->nullableFloat($request->timbang_aa[$i] ?? null);

                    $hasBeakerData = ($timbangAVal !== null || $timbangBVal !== null);
                    $hasCawanData = ($timbangAaVal !== null);

                    if ($hasBeakerData || $hasCawanData) {
                        $glasswaresBatch[] = [
                            'transaksi_id'     => $transaksi->id,
                            'sampel_ke'        => $sampelKe,
                            'no_beaker'        => $hasBeakerData ? $this->nullableString($request->no_beaker[$i] ?? null) : null,
                            'berat_beaker_500' => $hasBeakerData ? $this->nullableFloat($request->berat_beaker_500[$i] ?? null) : null,
                            'berat_beaker_250' => $hasBeakerData ? $this->nullableFloat($request->berat_beaker_250[$i] ?? null) : null,
                            'timbang_a'        => $timbangAVal,
                            'timbang_b'        => $timbangBVal,
                            'no_cawan'         => $hasCawanData ? $this->nullableString($request->no_cawan[$i] ?? null) : null,
                            'berat_cawan'      => $hasCawanData ? $this->nullableFloat($request->berat_cawan[$i] ?? null) : null,
                            'timbang_aa'       => $timbangAaVal,
                            'created_at'       => now(),
                            'updated_at'       => now(),
                        ];
                    }
                }
            }

            // Hapus parameter yang dikosongkan pada sampel aktif HANYA saat simpan manual (bukan silent auto-save),
            // agar auto-save dari 2 perangkat/analis berbeda tidak saling menghapus parameter yang belum termuat di layar.
            // PENTING: JANGAN pernah menghapus Gross Weight yang sudah diinput QC Field saat QC Lab menyimpan draft/final dengan kolom gross_weight kosong!
            if (!$isAutoSave) {
                if (!$isFieldUser) {
                    for ($s = 1; $s <= $jumlah; $s++) {
                        $activeParams = collect($detailsBatch)->where('sampel_ke', $s)->pluck('parameter')->toArray();
                        $transaksi->details()
                            ->where('sampel_ke', $s)
                            ->whereNotIn('parameter', $activeParams)
                            ->where(function ($q) {
                                $q->whereRaw("UPPER(parameter) NOT LIKE '%GROSS%'")
                                    ->whereRaw("UPPER(parameter) NOT LIKE '%WEIGHT%'");
                            })
                            ->delete();
                    }
                } elseif (is_array($request->gross_weight)) {
                    // Jika QC Field secara eksplisit mengosongkan sel Gross Weight lalu menekan Simpan, hapus hanya Gross Weight pada sampel yang dikosongkan
                    for ($s = 1; $s <= $jumlah; $s++) {
                        $gwVal = $request->gross_weight[$s - 1] ?? null;
                        if ($gwVal === null || trim((string) $gwVal) === '') {
                            $transaksi->details()
                                ->where('sampel_ke', $s)
                                ->where(function ($q) {
                                    $q->whereRaw("UPPER(parameter) LIKE '%GROSS%'")
                                        ->orWhereRaw("UPPER(parameter) LIKE '%WEIGHT%'");
                                })
                                ->whereRaw("UPPER(parameter) NOT LIKE '%BERAT JENIS%'")
                                ->delete();
                        }
                    }
                }
            }

            if (!empty($detailsBatch)) {
                foreach ($detailsBatch as $d) {
                    AnalisaRMSampleDetail::updateOrCreate(
                        [
                            'transaksi_id' => $d['transaksi_id'],
                            'sampel_ke'    => $d['sampel_ke'],
                            'parameter'    => $d['parameter'],
                        ],
                        [
                            'master_standar_id' => $d['master_standar_id'],
                            'jenis_standar'     => $d['jenis_standar'] ?? null,
                            'min_standar'       => $d['min_standar'] ?? null,
                            'max_standar'       => $d['max_standar'] ?? null,
                            'target_text'       => $d['target_text'] ?? null,
                            'uom'               => $d['uom'] ?? null,
                            'nilai'             => $d['nilai'],
                            'is_sesuai'         => $d['is_sesuai'],
                        ]
                    );
                }
            }
            if (!empty($glasswaresBatch)) {
                foreach ($glasswaresBatch as $g) {
                    AnalisaRMSampleGlassware::updateOrCreate(
                        [
                            'transaksi_id' => $g['transaksi_id'],
                            'sampel_ke'    => $g['sampel_ke'],
                        ],
                        $g
                    );
                }
            }

            // Update konfirmasi kedatangan agar personil Foreman Lab RM tercatat resmi sebagai pihak yang menganalisa di form/dokumen
            if ($statusToSave === 'final') {
                $konfirmasi = KonfirmasiKedatangan::firstOrNew(['id_identitas' => $request->id_identitas]);
                $currentRole = strtolower(trim((string) (auth()->user()?->role ?? '')));
                if ($currentRole === 'foreman') {
                    $konfirmasi->dianalisa_by = auth()->id();
                }
                if (empty($konfirmasi->waktu_analisa)) {
                    $konfirmasi->waktu_analisa = now()->format('Y-m-d H:i:s');
                }
                $konfirmasi->save();
            }

            // Catat ke Data Logger Sistem (selama bukan silent auto-save)
            if (!$isAutoSave) {
                if ($isFieldUser) {
                    $loggerAction = 'Input Gross Weight (QC Field)';
                } elseif ($isEditingFinal) {
                    $loggerAction = 'Update Data Final Analisis';
                } elseif ($isDraft) {
                    $loggerAction = 'Simpan Sementara (Draft)';
                } else {
                    $loggerAction = 'Simpan Final Analisis';
                }

                $summaryItems = [
                    'Jumlah Sampel' => $jumlah . ' Sampel',
                ];

                $checkKeys = [
                    'Brix'         => $request->brix ?? [],
                    'pH'           => $request->ph ?? [],
                    '%KA'          => $request['%ka'] ?? ($request->ka ?? []),
                    '%NaCl'        => $request['%nacl'] ?? ($request->nacl ?? []),
                    'Kotoran'      => $request->kotoran ?? [],
                    'Gross Weight' => $request->gross_weight ?? [],
                    'Fisik'        => $request->fisik ?? [],
                    'Warna'        => $request->warna ?? [],
                    'Aroma'        => $request->aroma ?? [],
                    'Organo'       => $request->organo ?? ($request->rasa ?? []),
                    'Berat Jenis'  => $request->berat_jenis ?? [],
                    'Suhu'         => $request->suhu ?? [],
                    'Aw'           => $request->aw ?? [],
                    'Viskositas'   => $request->viskositas ?? [],
                    '%TN'          => $request['%tn'] ?? ($request->tn ?? []),
                ];

                // Sertakan parameter custom dinamis dari Master Standar (mis. Relative Index, dll)
                $existingLogKeys = array_map(fn($k) => strtoupper(str_replace(['%', ' ', '_'], '', $k)), array_keys($checkKeys));
                foreach ($masterStandards as $stdItem) {
                    $pLabel = trim((string) $stdItem->parameter);
                    $normLabel = strtoupper(str_replace(['%', ' ', '_'], '', $pLabel));
                    if (!in_array($normLabel, $existingLogKeys, true)) {
                        $slugKey = Str::slug($pLabel, '_');
                        $dynInput = $request->input($slugKey);
                        if (is_array($dynInput)) {
                            $checkKeys[$pLabel] = $dynInput;
                            $existingLogKeys[] = $normLabel;
                        }
                    }
                }

                foreach ($checkKeys as $label => $arr) {
                    if (is_array($arr)) {
                        $filtered = array_values(array_filter($arr, fn($v) => $v !== null && trim((string)$v) !== ''));
                        if (!empty($filtered)) {
                            $summaryItems[$label] = count($filtered) === 1
                                ? (string)$filtered[0]
                                : implode(', ', array_slice($filtered, 0, 5)) . (count($filtered) > 5 ? '... (+' . (count($filtered) - 5) . ')' : '');
                        }
                    }
                }

                if ($statusToSave === 'final') {
                    if (!empty($effectiveDisposisi)) {
                        $summaryItems['Disposisi'] = $effectiveDisposisi;
                    }
                    if (!empty($groupVal)) {
                        $summaryItems['Group'] = $groupVal;
                    }
                }

                $this->logAnalisaActivity(
                    idIdentitas: (int)$request->id_identitas,
                    kategori: $kategori,
                    action: $loggerAction,
                    disposisi: $effectiveDisposisi,
                    group: $groupVal,
                    keterangan: $request->keterangan ?? null,
                    parameterSummary: $summaryItems
                );
            }

            DB::commit();

            $vmsSync = null;
            if (!$isDraft && !$isAutoSave && !$isFieldUser && $statusToSave === 'final' && !empty($effectiveDisposisi)) {
                $vmsSync = $this->syncVehicleDisposition(
                    $identitasObj,
                    $effectiveDisposisi,
                    $request->keterangan ?? null,
                    $groupVal,
                    $kategori,
                    auth()->user()?->name
                );
            }

            $responsePayload = [
                'status'  => 'success',
                'message' => $isDraft
                    ? 'Data analisa berhasil disimpan sementara (Draft).'
                    : 'Data analisa berhasil disimpan.',
                'saved_by' => [
                    'name' => auth()->user()?->name ?? 'User',
                    'role' => auth()->user()?->role ?? '-',
                    'time' => now()->format('d M Y H:i') . ' WIB',
                ],
            ];
            if ($vmsSync !== null) {
                $responsePayload['vms_sync'] = $vmsSync;
            }

            return response()->json($responsePayload, 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function storeShortTerm(Request $request)
    {
        return $this->storeSampel($request);
    }

    /*
    |--------------------------------------------------------------------------
    | ANALISA GARAM DAN GULA
    |--------------------------------------------------------------------------
    */

    public function storeGaramGula(Request $request)
    {
        return $this->storeSampel($request);
    }

    /*
    |--------------------------------------------------------------------------
    | ANALISA BAHAN KERING (MSG, ND, GULA RAFINASI)
    |--------------------------------------------------------------------------
    */
    public function storeBahanKering(Request $request)
    {
        return $this->storeSampel($request);
    }

    /*
    |--------------------------------------------------------------------------
    | ANALISA BAHAN CAIR (GLUKOSA, HFCS, SARI KECAP, KARAMEL)
    |--------------------------------------------------------------------------
    */
    public function storeBahanCair(Request $request)
    {
        return $this->storeSampel($request);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE DISPOSISI LONG TERM
    |--------------------------------------------------------------------------
    */

    public function updateDisposisiLongTerm(
        Request $request
    ) {
        $request->validate([
            'id' => [
                'required',
                'exists:analisa_long_term,id',
            ],
            'disposisi' => [
                'required',
                'in:Release,Release Bersyarat,Diterima Bersyarat,Reject',
            ],
            'group' => [
                'nullable',
                'string',
                'max:50',
            ],
            'keterangan_update' => [
                'nullable',
                'string',
            ],
        ]);

        $data = AnalisaLongTerm::findOrFail(
            $request->id
        );

        $identitasObj = IdentitasRM::find($data->id_identitas);
        $authCheck = $this->checkDisposisiAuthorization($identitasObj?->jenis);

        if (!$authCheck['can_disposisi']) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Otorisasi pengambilan/perubahan disposisi untuk material Gula Tebu dan Gula Kelapa hanya dapat dilakukan oleh Supervisor.',
            ], 403);
        }

        $oldDisposisi = $data->disposisi;
        $oldGroup = $data->group;

        $newDisposisi = $request->disposisi;
        $newGroup = in_array($newDisposisi, ['Release', 'Release Bersyarat', 'Diterima Bersyarat']) ? $request->group : null;

        if (in_array($newDisposisi, ['Release', 'Release Bersyarat', 'Diterima Bersyarat']) && empty($newGroup)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Group wajib dipilih untuk disposisi Release atau Diterima Bersyarat.',
            ], 422);
        }

        $data->disposisi = $newDisposisi;
        $data->group = $newGroup;
        if ($request->filled('keterangan_update')) {
            $data->keterangan = ($data->keterangan ? $data->keterangan . "\n" : '') . '[Update Disposisi]: ' . $request->keterangan_update;
        }
        $data->save();

        // Record history log
        AnalisaLongTermHistory::create([
            'analisa_long_term_id' => $data->id,
            'id_identitas' => $data->id_identitas,
            'user_id' => auth()->id(),
            'action' => 'Update Disposisi',
            'uji_kristal' => $data->uji_kristal,
            'disposisi' => $newDisposisi,
            'group' => $newGroup,
            'attachment' => $data->attachment,
            'keterangan' => $request->keterangan_update ?? "Update disposisi dari '{$oldDisposisi}' ke '{$newDisposisi}'" . ($newGroup ? " ({$newGroup})" : ''),
        ]);

        $this->logAnalisaActivity(
            idIdentitas: (int)$data->id_identitas,
            kategori: 'long-term',
            action: 'Update Disposisi',
            disposisi: $newDisposisi,
            group: $newGroup,
            keterangan: $request->keterangan_update ?? "Update disposisi dari '{$oldDisposisi}' ke '{$newDisposisi}'",
            parameterSummary: [
                'Disposisi Baru' => $newDisposisi,
                'Group Baru'     => $newGroup ?? '-',
                'Disposisi Lama' => $oldDisposisi ?? '-',
            ]
        );

        $vmsSync = $this->syncVehicleDisposition(
            $identitasObj,
            $newDisposisi,
            $request->keterangan_update ?? $data->keterangan,
            $newGroup,
            'long-term',
            auth()->user()?->name
        );

        return response()->json([
            'status'   => 'success',
            'message'  => 'Disposisi berhasil diperbarui.',
            'data'     => $data,
            'vms_sync' => $vmsSync,
        ]);
    }

    public function resetDraft(Request $request, $id)
    {
        try {
            $type = strtolower(trim((string) $request->input('type', '')));
            $kategori = strtolower(trim((string) $request->input('kategori', '')));
            $isLongTerm = ($type === 'long-term' || $kategori === 'long-term');
            $targetKat = $isLongTerm ? 'long-term' : ($kategori ?: ($type ?: null));

            if ($isLongTerm) {
                $draftLongTerms = AnalisaLongTerm::where('id_identitas', $id)
                    ->where(function ($q) {
                        $q->where('status', 'draft')
                            ->orWhereNull('disposisi')
                            ->orWhere('disposisi', '');
                    })
                    ->get();

                foreach ($draftLongTerms as $dlt) {
                    AnalisaLongTermHistory::where('analisa_long_term_id', $dlt->id)->delete();
                    $dlt->delete();
                }

                AnalisaLongTermHistory::where('id_identitas', $id)
                    ->where('action', 'Simpan Sementara')
                    ->delete();
            } elseif (in_array($kategori, ['incoming', 'sta', 'monitoring'], true)) {
                TransaksiAnalisaRM::where('id_identitas', $id)
                    ->where(function ($q) use ($kategori) {
                        $q->where('kategori', $kategori);
                        if ($kategori === 'incoming') {
                            $q->orWhereNull('kategori');
                        }
                    })
                    ->where(function ($q) {
                        $q->where('status', 'draft')
                            ->orWhereNull('disposisi')
                            ->orWhere('disposisi', '');
                    })
                    ->delete();
            } else {
                TransaksiAnalisaRM::where('id_identitas', $id)
                    ->where(function ($q) {
                        $q->where('status', 'draft')
                            ->orWhereNull('disposisi')
                            ->orWhere('disposisi', '');
                    })
                    ->delete();

                $draftLongTerms = AnalisaLongTerm::where('id_identitas', $id)
                    ->where(function ($q) {
                        $q->where('status', 'draft')
                            ->orWhereNull('disposisi')
                            ->orWhere('disposisi', '');
                    })
                    ->get();

                foreach ($draftLongTerms as $dlt) {
                    AnalisaLongTermHistory::where('analisa_long_term_id', $dlt->id)->delete();
                    $dlt->delete();
                }

                AnalisaLongTermHistory::where('id_identitas', $id)
                    ->where('action', 'Simpan Sementara')
                    ->delete();
            }

            $this->logAnalisaActivity(
                idIdentitas: (int) $id,
                kategori: $targetKat ?? 'all',
                action: 'Reset Draft',
                keterangan: $targetKat
                    ? 'Reset draft pada kategori ' . strtoupper($targetKat)
                    : 'Reset seluruh draft analisa'
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Draft sementara pada kategori ini berhasil di-reset.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal reset draft: ' . $e->getMessage(),
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | HELPER
    |--------------------------------------------------------------------------
    */

    private function nullableFloat(
        $value
    ): ?float {
        if (
            $value === null ||
            trim((string) $value) === ''
        ) {
            return null;
        }

        return (float) str_replace(
            ',',
            '.',
            $value
        );
    }

    private function nullableString(
        $value
    ): ?string {
        if (
            $value === null ||
            trim((string) $value) === ''
        ) {
            return null;
        }

        return strtoupper(
            trim((string) $value)
        );
    }

    public function resolveMasterJenisBahan(?string $jenis): ?MasterJenisBahan
    {
        if (!$jenis) {
            return null;
        }

        $cleanJenis = strtoupper(trim($jenis));

        // 1. Exact match
        $jb = MasterJenisBahan::whereRaw('UPPER(nama) = ?', [$cleanJenis])->first();
        if ($jb) {
            return $jb;
        }

        // 2. Substring or LIKE match
        $jb = MasterJenisBahan::where('nama', 'LIKE', '%' . trim($jenis) . '%')
            ->orWhereRaw('? LIKE CONCAT("%", UPPER(nama), "%")', [$cleanJenis])
            ->first();
        if ($jb) {
            return $jb;
        }

        // 3. Fallbacks for specific common material aliases
        if (str_contains($cleanJenis, 'GARAM')) {
            return MasterJenisBahan::where('nama', 'LIKE', '%GARAM%')->first();
        }
        if (str_contains($cleanJenis, 'RAFINASI') || (str_contains($cleanJenis, 'GULA') && !str_contains($cleanJenis, 'KELAPA') && !str_contains($cleanJenis, 'TEBU'))) {
            return MasterJenisBahan::where('nama', 'LIKE', '%RAFINASI%')->first();
        }
        if (str_contains($cleanJenis, 'CARAMEL') || str_contains($cleanJenis, 'KARAMEL')) {
            return MasterJenisBahan::where('nama', 'LIKE', '%CARAMEL%')->first();
        }
        if (str_contains($cleanJenis, 'FRUC') || str_contains($cleanJenis, 'FRUKTOSA') || str_contains($cleanJenis, 'HFCS')) {
            return MasterJenisBahan::where('nama', 'LIKE', '%FRUC%')->first();
        }
        if (str_contains($cleanJenis, 'SARI KECAP') || str_contains($cleanJenis, 'SKM')) {
            return MasterJenisBahan::where('nama', 'LIKE', '%SARI KECAP%')->first();
        }

        return null;
    }

    /**
     * Memeriksa apakah suatu jenis bahan baku adalah Gula Tebu atau Gula Kelapa.
     */
    public function isMaterialGulaTebuKelapa(?string $jenis): bool
    {
        if (!$jenis) {
            return false;
        }
        $upper = strtoupper(trim($jenis));
        if (str_contains($upper, 'RAFINASI')) {
            return false;
        }
        return str_contains($upper, 'KELAPA')
            || str_contains($upper, 'TEBU')
            || in_array($upper, ['GT', 'GK', 'GULA TEBU', 'GULA KELAPA', 'GULA KELAPA B']);
    }

    /**
     * Memeriksa otorisasi user saat mengambil / finalisasi keputusan disposisi.
     * Aturan:
     * 1. Gula Tebu & Gula Kelapa: Disposisi hanya dapat dilakukan oleh Supervisor (dan Head of Department).
     * 2. Material lain: Disposisi dapat dilakukan oleh Foreman (serta Supervisor dan Head of Department).
     */
    public function checkDisposisiAuthorization(?string $jenisBahan): array
    {
        $user = auth()->user();
        if (!$user) {
            return [
                'can_disposisi' => false,
                'is_gula'       => false,
                'is_supervisor' => false,
                'is_foreman'    => false,
                'required_role' => 'Foreman / Supervisor',
                'role_name'     => '',
            ];
        }

        $isSupervisor = $user->hasPermission('rm-analisis-disposisi-spv');
        $isForeman = $isSupervisor || $user->hasAnyPermission(['rm-analisis-disposisi-foreman', 'rm-analisis-disposisi-field']);

        $isGula = $this->isMaterialGulaTebuKelapa($jenisBahan);
        $canDisposisi = $isGula ? $isSupervisor : $isForeman;
        $requiredRole = $isGula ? 'Supervisor RMPM (izin disposisi GK/GT)' : 'Foreman / Supervisor';

        return [
            'can_disposisi' => $canDisposisi,
            'is_gula'       => $isGula,
            'is_supervisor' => $isSupervisor,
            'is_foreman'    => $isForeman,
            'required_role' => $requiredRole,
            'role_name'     => (string)$user->role,
        ];
    }

    /**
     * Catat aktivitas penginputan data analisa ke data logger sistem.
     * Mencatat user_id, user_name, user_role, kategori, action, parameter_summary, dan detail nilai.
     */
    protected function logAnalisaActivity(
        int $idIdentitas,
        string $kategori,
        string $action,
        ?string $disposisi = null,
        ?string $group = null,
        ?string $keterangan = null,
        array $parameterSummary = [],
        array $rawDetails = []
    ): ?AnalisaRmLogger {
        $user = auth()->user();
        if (!$user) {
            return null;
        }

        return AnalisaRmLogger::create([
            'id_identitas'      => $idIdentitas,
            'user_id'           => $user->id,
            'user_name'         => $user->name,
            'user_role'         => (string)$user->role,
            'kategori'          => $kategori,
            'action'            => $action,
            'disposisi'         => $disposisi,
            'group'             => $group,
            'keterangan'        => $keterangan,
            'parameter_summary' => $parameterSummary,
            'raw_details'       => $rawDetails,
        ]);
    }

    public function getDynamicFieldsForMaterial($jenis, ?int $identitasId = null): array
    {
        $cleanJenis = strtoupper(trim((string)$jenis));
        $jb = $this->resolveMasterJenisBahan($jenis);

        $standards = collect();
        if ($jb) {
            $standards = MasterStandarRm::resolveForIdentitas($identitasId, $jb->id);
        }

        $isGaram = str_contains($cleanJenis, 'GARAM');

        if ($standards->isEmpty()) {
            return [
                ['name' => 'brix', 'key' => 'brix[]', 'label' => 'Brix', 'type' => 'number', 'unit' => '°Bx'],
                ['name' => 'ph', 'key' => 'ph[]', 'label' => 'pH', 'type' => 'number', 'unit' => ''],
                ['name' => 'kotoran', 'key' => 'kotoran[]', 'label' => '% Kotoran', 'type' => 'number', 'unit' => '%'],
                ['name' => 'ka', 'key' => 'ka[]', 'label' => '% KA', 'type' => 'number', 'unit' => '%'],
                ['name' => 'organo', 'key' => 'organo[]', 'label' => 'Organo', 'type' => 'organo-select', 'unit' => ''],
                ['name' => 'warna', 'key' => 'warna[]', 'label' => 'Warna', 'type' => 'dropdown', 'masterKey' => 'warna', 'unit' => ''],
                ['name' => 'aroma', 'key' => 'aroma[]', 'label' => 'Aroma', 'type' => 'dropdown', 'masterKey' => 'aroma', 'unit' => ''],
            ];
        }

        $fields = [];
        foreach ($standards as $std) {
            $paramRaw = trim($std->parameter);
            $upper = strtoupper($paramRaw);
            $uom = trim((string)$std->uom);
            $isKuanti = (strtolower(trim((string)$std->jenis_standar)) === 'kuanti');

            if (str_contains($upper, 'BRIX')) {
                $fields[] = [
                    'name' => 'brix',
                    'key' => 'brix[]',
                    'label' => 'Brix',
                    'type' => 'number',
                    'unit' => $uom ?: '°Bx',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                ];
            } elseif ($upper === 'PH' || preg_match('/\bPH\b/i', $upper)) {
                $fields[] = [
                    'name' => 'ph',
                    'key' => 'ph[]',
                    'label' => 'pH',
                    'type' => 'number',
                    'unit' => $uom ?: '',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                ];
            } elseif (str_contains($upper, 'KOTORAN')) {
                $isKuali = (strtolower((string)$std->jenis_standar) === 'kuali')
                    || (!$isKuanti && $std->min_standar === null && $std->max_standar === null && !str_contains($upper, '%') && ($uom === '' || $uom === null));

                if ($isKuali) {
                    $fields[] = [
                        'name' => 'kotoran',
                        'key' => 'kotoran[]',
                        'label' => 'Kotoran',
                        'type' => 'text',
                        'unit' => '',
                        'target' => $std->target_text,
                    ];
                } else {
                    $fields[] = [
                        'name' => 'kotoran',
                        'key' => 'kotoran[]',
                        'label' => '% Kotoran',
                        'type' => 'number',
                        'unit' => $uom ?: '%',
                        'min' => $std->min_standar,
                        'max' => $std->max_standar,
                    ];
                }
            } elseif (str_contains($upper, 'KADAR AIR') || $upper === 'KA' || $upper === '%KA') {
                $fieldKey = $isGaram ? '%ka[]' : 'ka[]';
                $fieldName = $isGaram ? '%ka' : 'ka';
                $fields[] = [
                    'name' => $fieldName,
                    'key' => $fieldKey,
                    'label' => $isGaram ? '%KA' : '% KA',
                    'type' => 'number',
                    'unit' => '%',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                ];
            } elseif (str_contains($upper, 'ORGANO') || str_contains($upper, 'RASA')) {
                $fields[] = [
                    'name' => 'organo',
                    'key' => 'organo[]',
                    'label' => 'Organo',
                    'type' => 'organo-select',
                    'unit' => '',
                ];
            } elseif (str_contains($upper, 'WARNA')) {
                $fields[] = [
                    'name' => 'warna',
                    'key' => 'warna[]',
                    'label' => 'Warna',
                    'type' => 'dropdown',
                    'masterKey' => 'warna',
                    'unit' => '',
                    'target' => $std->target_text,
                ];
            } elseif (str_contains($upper, 'AROMA')) {
                $isAromaKuanti = $isKuanti || $std->min_standar !== null || $std->max_standar !== null;
                if ($isAromaKuanti) {
                    $fields[] = [
                        'name' => 'aroma',
                        'key' => 'aroma[]',
                        'label' => 'Aroma',
                        'type' => 'number',
                        'unit' => $uom ?: '',
                        'min' => $std->min_standar,
                        'max' => $std->max_standar,
                    ];
                } else {
                    $fields[] = [
                        'name' => 'aroma',
                        'key' => 'aroma[]',
                        'label' => 'Aroma',
                        'type' => 'dropdown',
                        'masterKey' => 'aroma',
                        'unit' => '',
                        'target' => $std->target_text,
                    ];
                }
            } elseif (str_contains($upper, 'NACL')) {
                $fields[] = [
                    'name' => '%nacl',
                    'key' => '%nacl[]',
                    'label' => '%NaCl',
                    'type' => 'number',
                    'unit' => '%',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                ];
            } elseif (str_contains($upper, 'BERAT JENIS')) {
                $fields[] = [
                    'name' => 'berat_jenis',
                    'key' => 'berat_jenis[]',
                    'label' => 'Berat Jenis',
                    'type' => 'number',
                    'unit' => $uom ?: 'g/ml',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                ];
            } elseif (str_contains($upper, 'WEIGHT') || str_contains($upper, 'BERAT') || str_contains($upper, 'GROSS')) {
                $fields[] = [
                    'name'   => 'gross_weight',
                    'key'    => 'gross_weight[]',
                    'label'  => 'Gross Weight',
                    'type'   => 'number',
                    'unit'   => $uom ?: 'kg',
                    'min'    => $std->min_standar,
                    'max'    => $std->max_standar,
                    'target' => $std->target_text,
                ];
            } elseif (str_contains($upper, 'SUHU') || str_contains($upper, 'TEMPERATURE')) {
                $fields[] = [
                    'name' => 'suhu',
                    'key' => 'suhu[]',
                    'label' => 'Suhu',
                    'type' => 'number',
                    'unit' => $uom ?: '°C',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                ];
            } elseif ($upper === 'AW' || str_contains($upper, 'WATER ACTIVITY')) {
                $fields[] = [
                    'name' => 'aw',
                    'key' => 'aw[]',
                    'label' => 'Aw',
                    'type' => 'number',
                    'unit' => $uom ?: '',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                ];
            } elseif (str_contains($upper, 'VISKOSITAS') || str_contains($upper, 'VISCOSITY')) {
                $fields[] = [
                    'name' => 'viskositas',
                    'key' => 'viskositas[]',
                    'label' => 'Viskositas',
                    'type' => 'number',
                    'unit' => $uom ?: 'Ps',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                ];
            } elseif (str_contains($upper, 'TN') || str_contains($upper, 'NITROGEN')) {
                $fields[] = [
                    'name' => 'tn',
                    'key' => 'tn[]',
                    'label' => '%TN',
                    'type' => 'number',
                    'unit' => '%',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                ];
            } elseif (str_contains($upper, 'FISIK')) {
                $fields[] = [
                    'name' => 'fisik',
                    'key' => 'fisik[]',
                    'label' => 'Fisik',
                    'type' => 'dropdown',
                    'masterKey' => 'fisik',
                    'unit' => '',
                    'target' => $std->target_text,
                ];
            } else {
                $slug = Str::slug($paramRaw, '_');
                $isNumeric = $isKuanti || ($std->min_standar !== null || $std->max_standar !== null || is_numeric($std->target_text));
                $fields[] = [
                    'name' => $slug,
                    'key' => $slug . '[]',
                    'label' => $paramRaw,
                    'type' => $isNumeric ? 'number' : 'text',
                    'unit' => $uom ?: '',
                    'min' => $std->min_standar,
                    'max' => $std->max_standar,
                    'target' => $std->target_text,
                ];
            }
        }

        // Keep qualitative sensory parameters (Organo, Warna dropdown, Aroma dropdown) at the end of the table
        $measurementFields = [];
        $sensoryFields = [];

        foreach ($fields as $f) {
            if ($f['type'] === 'dropdown' || $f['type'] === 'organo-select') {
                $sensoryFields[] = $f;
            } else {
                $measurementFields[] = $f;
            }
        }

        return collect(array_merge($measurementFields, $sensoryFields))
            ->unique('name')
            ->values()
            ->all();
    }

    public function getFlattenedSamplesForIdentitas($idIdentitas, $kategori = null)
    {
        $query = TransaksiAnalisaRM::with(['details', 'glasswares', 'creator'])
            ->where('id_identitas', $idIdentitas);

        if ($kategori) {
            $query->where(function ($q) use ($kategori) {
                if (is_array($kategori)) {
                    $q->whereIn('kategori', $kategori);
                    if (in_array('incoming', $kategori)) {
                        $q->orWhereNull('kategori');
                    }
                } else {
                    $q->where('kategori', $kategori);
                    if ($kategori === 'incoming') {
                        $q->orWhereNull('kategori');
                    }
                }
            });
        }

        $query->orderByRaw("CASE WHEN kategori = 'incoming' OR kategori IS NULL THEN 1 WHEN kategori = 'sta' THEN 2 WHEN kategori = 'monitoring' THEN 3 ELSE 4 END, id ASC");

        $transaksis = $query->get();
        $samples = collect();

        foreach ($transaksis as $tx) {
            $detailsBySample = $tx->details->groupBy('sampel_ke');
            $glasswaresBySample = $tx->glasswares->keyBy('sampel_ke');

            $maxSampel = $tx->details->max('sampel_ke') ?: 1;
            if ($tx->glasswares->isNotEmpty()) {
                $maxSampel = max($maxSampel, $tx->glasswares->max('sampel_ke'));
            }

            for ($s = 1; $s <= $maxSampel; $s++) {
                $detList = $detailsBySample->get($s, collect());
                $gw = $glasswaresBySample->get($s);

                $obj = (object) [
                    'id'           => $tx->id,
                    'transaksi_id' => $tx->id,
                    'id_identitas' => $tx->id_identitas,
                    'sampel_ke'    => $s,
                    'kategori'     => $tx->kategori ?: 'incoming',
                    'disposisi'    => $tx->disposisi,
                    'group'        => $tx->group,
                    'status'       => $tx->status,
                    'keterangan'   => $tx->keterangan,
                    'created_by'      => $tx->created_by,
                    'created_by_name' => $tx->creator?->name,
                    'created_by_role' => $tx->creator?->role,
                    'created_at'      => $tx->created_at,
                    'updated_at'   => $tx->updated_at,
                    // Parameters
                    'brix'         => null,
                    'ph'           => null,
                    'kotoran'      => null,
                    'ka'           => null,
                    '%ka'          => null,
                    'nacl'         => null,
                    '%nacl'        => null,
                    'organo'       => null,
                    'rasa'         => null,
                    'warna'        => null,
                    'aroma'        => null,
                    'berat_jenis'  => null,
                    'suhu'         => null,
                    'aw'           => null,
                    'viskositas'   => null,
                    'tn'           => null,
                    '%tn'          => null,
                    'gross_weight' => null,
                    'fisik'        => null,
                    'aroma_pengotor' => null,
                    // Glassware
                    'no_beaker'        => $gw?->no_beaker,
                    'berat_beaker_500' => $gw?->berat_beaker_500,
                    'berat_beaker_250' => $gw?->berat_beaker_250,
                    'timbang_a'        => $gw?->timbang_a,
                    'timbang_b'        => $gw?->timbang_b,
                    'no_cawan'         => $gw?->no_cawan,
                    'berat_cawan'      => $gw?->berat_cawan,
                    'timbang_aa'       => $gw?->timbang_aa,
                ];

                foreach ($detList as $d) {
                    $cleanParam = strtolower(trim((string)$d->parameter));
                    $slug = Str::slug($cleanParam, '_');
                    $val = $d->nilai;
                    $numVal = (is_numeric($val) && trim((string)$val) !== '') ? (float)$val : $val;

                    $obj->{$slug} = $numVal;

                    if (str_contains($cleanParam, 'brix')) {
                        $obj->brix = $numVal;
                    } elseif ($cleanParam === 'ph' || preg_match('/\bph\b/i', $cleanParam)) {
                        $obj->ph = $numVal;
                    } elseif (str_contains($cleanParam, 'kadar air') || $cleanParam === 'ka' || $cleanParam === '%ka') {
                        $obj->ka = $numVal;
                        $obj->{'%ka'} = $numVal;
                    } elseif (str_contains($cleanParam, 'nacl')) {
                        $obj->nacl = $numVal;
                        $obj->{'%nacl'} = $numVal;
                    } elseif (str_contains($cleanParam, 'kotoran')) {
                        $obj->kotoran = $numVal;
                    } elseif (str_contains($cleanParam, 'berat jenis')) {
                        $obj->berat_jenis = $numVal;
                    } elseif (str_contains($cleanParam, 'gross weight') || str_contains($cleanParam, 'weight')) {
                        $obj->gross_weight = $numVal;
                    } elseif (str_contains($cleanParam, 'tn') || str_contains($cleanParam, 'nitrogen')) {
                        $obj->tn = $numVal;
                        $obj->{'%tn'} = $numVal;
                    } elseif (str_contains($cleanParam, 'organo') || str_contains($cleanParam, 'rasa')) {
                        $obj->organo = $val;
                        $obj->rasa = $val;
                    } elseif (str_contains($cleanParam, 'warna')) {
                        $obj->warna = $val;
                    } elseif (str_contains($cleanParam, 'aroma')) {
                        $obj->aroma = $val;
                    } elseif (str_contains($cleanParam, 'suhu')) {
                        $obj->suhu = $numVal;
                    } elseif (str_contains($cleanParam, 'aw')) {
                        $obj->aw = $numVal;
                    } elseif (str_contains($cleanParam, 'viskositas')) {
                        $obj->viskositas = $numVal;
                    } elseif (str_contains($cleanParam, 'fisik')) {
                        $obj->fisik = $val;
                    }
                }

                $samples->push($obj);
            }
        }

        return $samples;
    }

    /**
     * Verifikasi & Approval SPV atas hasil analisis & disposisi RM (mendukung backdate).
     * Menandatangani kolom "Dicek oleh" pada dokumen laporan RM.
     */
    public function approveSpv(Request $request, int $id): \Illuminate\Http\JsonResponse
    {
        if (!$this->isSupervisorUp()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya Supervisor atau Head of Department yang dapat melakukan Approval SPV.',
            ], 403);
        }

        $identitas = IdentitasRM::with(['analisaLongTerm', 'transaksiAnalisa'])->findOrFail($id);

        $disposisiAktif = $identitas->disposisi
            ?: ($identitas->analisaLongTerm->whereNotNull('disposisi')->where('disposisi', '!=', '')->last()?->disposisi
                ?: $identitas->transaksiAnalisa->whereNotNull('disposisi')->where('disposisi', '!=', '')->last()?->disposisi);

        if (empty($disposisiAktif)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data RM belum memiliki disposisi sehingga belum dapat di-Approve.',
            ], 422);
        }

        $approvedAt = now();
        $isBackdate = false;
        if ($request->filled('approved_at')) {
            try {
                $approvedAt = \Carbon\Carbon::parse($request->input('approved_at'));
                $isBackdate = true;
            } catch (\Throwable $e) {
                $approvedAt = now();
            }
        }

        $identitas->update([
            'spv_approved_by' => auth()->id(),
            'spv_approved_at' => $approvedAt,
        ]);

        AnalisaRmLogger::create([
            'id_identitas' => $identitas->id,
            'user_id'      => auth()->id(),
            'user_name'    => auth()->user()->name ?? 'Supervisor',
            'user_role'    => auth()->user()->role ?? 'Supervisor',
            'action'       => $isBackdate ? 'Approval SPV (Backdate)' : 'Approval SPV',
            'disposisi'    => $disposisiAktif,
            'keterangan'   => $isBackdate
                ? 'Approval backdate oleh Supervisor (tanggal ' . $approvedAt->format('d/m/Y H:i') . ').'
                : 'Crosscheck & validasi hasil disposisi oleh Supervisor.',
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Data RM berhasil diverifikasi & di-Approve oleh Supervisor.',
        ]);
    }

    /**
     * Bulk Approval SPV untuk data RM lama (TTD Backdate) yang sudah punya disposisi namun belum di-Approve SPV.
     */
    public function bulkApproveSpv(Request $request): \Illuminate\Http\JsonResponse
    {
        if (!$this->isSupervisorUp()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya Supervisor atau Head of Department yang dapat melakukan Approval Backdate.',
            ], 403);
        }

        $query = IdentitasRM::with(['analisaLongTerm', 'transaksiAnalisa'])
            ->whereNull('spv_approved_at');

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_kedatangan', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_kedatangan', '<=', $request->input('end_date'));
        }

        $useDisposisiDate = $request->boolean('use_disposisi_date', true);
        $candidates = $query->get();
        $approvedCount = 0;

        foreach ($candidates as $identitas) {
            $lt = $identitas->analisaLongTerm->whereNotNull('disposisi')->where('disposisi', '!=', '')->where('status', '!=', 'draft')->last();
            $tx = $identitas->transaksiAnalisa->whereNotNull('disposisi')->where('disposisi', '!=', '')->where('status', '!=', 'draft')->last();

            $disposisiAktif = $identitas->disposisi ?: ($lt?->disposisi ?: $tx?->disposisi);
            if (empty($disposisiAktif)) {
                continue;
            }

            $approvedAt = now();
            if ($useDisposisiDate) {
                $approvedAt = $lt?->updated_at ?? $tx?->updated_at ?? $identitas->updated_at ?? now();
            }

            $identitas->update([
                'spv_approved_by' => auth()->id(),
                'spv_approved_at' => $approvedAt,
            ]);

            AnalisaRmLogger::create([
                'id_identitas' => $identitas->id,
                'user_id'      => auth()->id(),
                'user_name'    => auth()->user()->name ?? 'Supervisor',
                'user_role'    => auth()->user()->role ?? 'Supervisor',
                'action'       => 'Approval SPV (Backdate)',
                'disposisi'    => $disposisiAktif,
                'keterangan'   => 'Bulk Approval data sebelumnya (tanggal ' . \Carbon\Carbon::parse($approvedAt)->format('d/m/Y H:i') . ').',
            ]);

            $approvedCount++;
        }

        if ($approvedCount === 0) {
            return response()->json([
                'status'  => 'info',
                'message' => 'Tidak ada data RM lama yang menunggu Approval SPV pada rentang tersebut.',
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'count'   => $approvedCount,
            'message' => "Berhasil melakukan Approval Backdate untuk {$approvedCount} data RM.",
        ]);
    }

    /**
     * Kirim sinyal mulai proses sampling ke Vehicle Monitoring (Warehouse)
     * setelah Konfirmasi Jam Sampling 1 (Awal) di RMPM.
     */
    private function syncVehicleStartSampling(?IdentitasRM $identitas, ?string $samplingTime, ?string $actorName = null): array
    {
        if (!$identitas) {
            return ['synced' => false, 'status' => 'skipped', 'message' => 'Data identitas RM tidak ditemukan.'];
        }

        $noSpb = trim((string) ($identitas->no_spb ?? ''));
        $noPlat = trim((string) ($identitas->no_plat ?? ''));

        if (($noSpb === '' || $noSpb === '-') && $noPlat === '') {
            return ['synced' => false, 'status' => 'skipped', 'message' => 'No SPB dan No Plat kosong.'];
        }

        try {
            $formattedTime = $samplingTime
                ? Carbon::parse($samplingTime, 'Asia/Jakarta')->format('Y-m-d H:i:s')
                : now('Asia/Jakarta')->format('Y-m-d H:i:s');
        } catch (\Throwable $e) {
            $formattedTime = now('Asia/Jakarta')->format('Y-m-d H:i:s');
        }

        return app(WarehouseApiService::class)->syncQcStartSampling([
            'identitas_id'        => $identitas->id,
            'no_spb'              => $noSpb !== '-' ? $noSpb : null,
            'no_pol'              => $noPlat !== '' ? $noPlat : null,
            'jenis_bahan'         => $identitas->jenis ?? null,
            'start_sampling_time' => $formattedTime,
            'actor_name'          => $actorName,
        ]);
    }

    /**
     * Kirim sinyal disposisi QC (Release / Reject) ke Vehicle Monitoring (Warehouse)
     * setelah Simpan Final Analisa / Update Disposisi di RMPM.
     */
    private function syncVehicleDisposition(
        ?IdentitasRM $identitas,
        ?string $disposisi,
        ?string $keterangan = null,
        ?string $group = null,
        ?string $kategori = null,
        ?string $actorName = null
    ): array {
        if (!$identitas || empty($disposisi)) {
            return ['synced' => false, 'status' => 'skipped', 'message' => 'Data identitas atau disposisi kosong.'];
        }

        $noSpb = trim((string) ($identitas->no_spb ?? ''));
        $noPlat = trim((string) ($identitas->no_plat ?? ''));

        if (($noSpb === '' || $noSpb === '-') && $noPlat === '') {
            return ['synced' => false, 'status' => 'skipped', 'message' => 'No SPB dan No Plat kosong.'];
        }

        $normDisp = strtolower(trim($disposisi));
        $qcStatus = null;
        if ($normDisp === 'reject') {
            $qcStatus = 'rejected';
        } elseif (in_array($normDisp, ['release', 'release bersyarat', 'diterima bersyarat'], true)) {
            $qcStatus = 'released';
        }

        if ($qcStatus === null) {
            return ['synced' => false, 'status' => 'skipped', 'message' => "Disposisi '{$disposisi}' tidak dipetakan ke VMS."];
        }

        $noteParts = [];
        if (!empty($group)) {
            $noteParts[] = "Group: {$group}";
        }
        if (!empty($kategori)) {
            $noteParts[] = 'Kategori: ' . strtoupper($kategori);
        }
        if (!empty($keterangan) && trim($keterangan) !== '') {
            $noteParts[] = trim($keterangan);
        }

        $actorUser = auth()->user();

        return app(WarehouseApiService::class)->syncQcDisposition([
            'identitas_id'         => $identitas->id,
            'no_spb'               => $noSpb !== '-' ? $noSpb : null,
            'no_pol'               => $noPlat !== '' ? $noPlat : null,
            'jenis_bahan'          => $identitas->jenis ?? null,
            'disposisi'            => $disposisi,
            'qc_status'            => $qcStatus,
            'finish_sampling_time' => now('Asia/Jakarta')->format('Y-m-d H:i:s'),
            'notes'                => implode(' | ', $noteParts),
            'kategori'             => $kategori,
            'actor_name'           => $actorName ?: $actorUser?->name,
            'actor_nik'            => $actorUser?->nik,
            'qc_signature_base64'  => $this->resolveCurrentUserSignatureBase64($actorUser),
        ]);
    }

    /**
     * Ambil tanda tangan user aktif dari user_signatures / signature sebagai data URI base64.
     */
    private function resolveCurrentUserSignatureBase64(?\App\Models\User $user): ?string
    {
        if (!$user) {
            return null;
        }

        try {
            $user->loadMissing('userSignature');
            $rawPath = $user->getSignaturePath();
            if (empty($rawPath)) {
                return null;
            }

            $relPath = ltrim(preg_replace('#^storage/#i', '', ltrim((string) $rawPath, '/')), '/');
            if ($relPath === '' || !Storage::disk('public')->exists($relPath)) {
                return null;
            }

            $bytes = Storage::disk('public')->get($relPath);
            if ($bytes === '' || $bytes === null) {
                return null;
            }

            $ext = strtolower(pathinfo($relPath, PATHINFO_EXTENSION));
            $mime = match ($ext) {
                'jpg', 'jpeg' => 'jpeg',
                'webp'        => 'webp',
                'gif'         => 'gif',
                default       => 'png',
            };

            return "data:image/{$mime};base64," . base64_encode($bytes);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
