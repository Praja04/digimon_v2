<?php

namespace App\Http\Controllers;

use App\Models\MasterGlassware;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class MasterGlasswareController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = MasterGlassware::query();

            if ($request->filled('filter_jenis')) {
                $data->where('jenis_glassware', $request->filter_jenis);
            }

            $data->orderBy('jenis_glassware')->orderByRaw('CAST(nomor_glassware AS UNSIGNED) ASC');

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('berat_glassware', function (MasterGlassware $item) {
                    if ($item->berat_glassware !== null) {
                        return number_format($item->berat_glassware, 4, '.', '') . ' ' . e($item->uom_berat);
                    }
                    return '<span class="text-muted fst-italic">-</span>';
                })
                ->editColumn('status', function (MasterGlassware $item) {
                    if ($item->status) {
                        return '<span class="badge bg-success"><i class="mdi mdi-check-circle-outline me-1"></i>Aktif</span>';
                    }
                    return '<span class="badge bg-secondary"><i class="mdi mdi-close-circle-outline me-1"></i>Tidak Aktif</span>';
                })
                ->addColumn('action', function (MasterGlassware $item) {
                    $canDelete = $this->canDeleteMaster();
                    $deleteBtn = '';
                    if ($canDelete) {
                        $deleteBtn = '
                            <button
                                type="button"
                                class="btn btn-danger btn-sm btnDelete"
                                data-id="' . $item->id . '"
                                data-nama="' . e($item->jenis_glassware . ' No. ' . $item->nomor_glassware) . '"
                                title="Hapus"
                            >
                                <i class="mdi mdi-delete"></i>
                            </button>
                        ';
                    }

                    return '
                        <div class="d-flex gap-1">
                            <button
                                type="button"
                                class="btn btn-warning btn-sm btnEdit"
                                data-id="' . $item->id . '"
                                title="Edit"
                            >
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            ' . $deleteBtn . '
                        </div>
                    ';
                })
                ->rawColumns(['berat_glassware', 'status', 'action'])
                ->make(true);
        }

        $dbJenisOptions = MasterGlassware::select('jenis_glassware')
            ->distinct()
            ->pluck('jenis_glassware')
            ->map(fn($val) => mb_strtoupper(trim((string) $val), 'UTF-8'))
            ->filter();

        $jenisGlasswareOptions = collect(['BEAKER 250G', 'BEAKER 500G', 'CAWAN'])
            ->merge($dbJenisOptions)
            ->unique()
            ->sort()
            ->values();

        return view('master-data-rm.glassware.index', compact('jenisGlasswareOptions'));
    }

    public function store(Request $request): JsonResponse
    {
        $id = $request->input('id');

        $request->merge([
            'jenis_glassware' => mb_strtoupper(trim((string) $request->input('jenis_glassware')), 'UTF-8'),
            'nomor_glassware' => mb_strtoupper(trim((string) $request->input('nomor_glassware')), 'UTF-8'),
        ]);

        $validated = $request->validate([
            'jenis_glassware' => [
                'required',
                'string',
                'max:100',
            ],
            'nomor_glassware' => [
                'required',
                'string',
                'max:50',
            ],
            'berat_glassware' => [
                'nullable',
                'numeric',
                'min:0',
            ],
            'uom_berat' => [
                'required',
                'string',
                'max:20',
            ],
            'status' => [
                'required',
                'boolean',
            ],
        ], [
            'jenis_glassware.required' => 'Jenis glassware wajib diisi.',
            'nomor_glassware.required' => 'Nomor glassware wajib diisi.',
            'berat_glassware.numeric'  => 'Berat glassware harus berupa angka.',
            'uom_berat.required'        => 'UoM berat wajib diisi.',
            'status.required'          => 'Status wajib dipilih.',
        ]);

        MasterGlassware::updateOrCreate(
            ['id' => $id],
            $validated
        );

        return response()->json([
            'status'  => true,
            'message' => $id ? 'Data glassware berhasil diperbarui.' : 'Data glassware berhasil ditambahkan.',
        ]);
    }

    public function edit($id): JsonResponse
    {
        $data = MasterGlassware::findOrFail($id);

        return response()->json([
            'status' => true,
            'data'   => $data,
        ]);
    }

    public function destroy($id): JsonResponse
    {
        if (! $this->canDeleteMaster()) {
            return response()->json([
                'status'  => false,
                'message' => 'Hanya role Supervisor ke atas yang berhak menghapus data master.',
            ], 403);
        }

        try {
            $data = MasterGlassware::findOrFail($id);

            if (\App\Models\AnalisaRMSampleGlassware::where('glassware_id', $id)->exists()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Data tidak dapat dihapus karena sudah digunakan dalam data analisa RM. Silakan ubah status menjadi "Tidak Aktif" jika tidak ingin digunakan.',
                ], 422);
            }

            $data->delete();

            return response()->json([
                'status'  => true,
                'message' => 'Data glassware berhasil dihapus.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public static function getResetStateForToday(): array
    {
        $today = today()->format('Y-m-d');
        $default = [
            'date'         => $today,
            'beaker_all'   => null,
            'cawan_all'    => null,
            'beaker_items' => [],
            'cawan_items'  => [],
        ];

        $path = storage_path('app/glassware_resets.json');
        if (!file_exists($path)) {
            return $default;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded) || ($decoded['date'] ?? null) !== $today) {
            return $default;
        }

        return array_merge($default, $decoded);
    }

    public static function buildUsageFromRows($rows, string $codeCol, string $type): array
    {
        $resetState = self::getResetStateForToday();
        $allResetAt = $resetState[$type . '_all'] ?? null;
        $itemResets = $resetState[$type . '_items'] ?? [];

        $usage = [];
        $total = 0;

        foreach ($rows as $row) {
            $code = (string) ($row->$codeCol ?? '');
            $phys = trim(explode('.', $code)[0]);
            if ($phys === '') {
                continue;
            }

            $ts = $row->updated_at ?? $row->created_at ?? null;
            if ($allResetAt && $ts && strtotime((string) $ts) <= strtotime((string) $allResetAt)) {
                continue;
            }
            if (!empty($itemResets[$phys]) && $ts && strtotime((string) $ts) <= strtotime((string) $itemResets[$phys])) {
                continue;
            }

            $usage[$phys] = ($usage[$phys] ?? 0) + 1;
            $total++;
        }

        return ['usage' => $usage, 'total' => $total];
    }

    public function resetUsage(Request $request): JsonResponse
    {
        $request->validate([
            'type'  => 'required|in:cawan,beaker',
            'nomor' => 'nullable|string|max:255',
        ]);

        $type = $request->input('type');
        $nomorRaw = trim((string) $request->input('nomor', ''));
        $state = self::getResetStateForToday();
        $nowStr = now()->format('Y-m-d H:i:s');
        $label = $type === 'cawan' ? 'Cawan' : 'Beaker';

        if ($nomorRaw === '') {
            $state[$type . '_all'] = $nowStr;
            $state[$type . '_items'] = [];
            $msg = "Kuota pemakaian semua {$label} hari ini berhasil di-reset ke 0 (Bersih). Data hasil analisa tetap aman.";
        } else {
            $parts = preg_split('/[,;\s]+/', $nomorRaw, -1, PREG_SPLIT_NO_EMPTY);
            $validNums = [];
            $maxNo = $type === 'cawan' ? 240 : 90;
            foreach ($parts as $p) {
                $num = (int) preg_replace('/[^0-9]/', '', $p);
                if ($num >= 1 && $num <= $maxNo) {
                    $state[$type . '_items'][(string) $num] = $nowStr;
                    $validNums[] = $num;
                }
            }
            if (empty($validNums)) {
                return response()->json([
                    'status'  => false,
                    'message' => "Nomor {$label} tidak valid. Masukkan angka antara 1 sampai {$maxNo}.",
                ], 422);
            }
            $validNums = array_values(array_unique($validNums));
            $msg = "{$label} No. " . implode(', ', $validNums) . " berhasil di-reset ke 0 (Bersih). Data hasil analisa tetap aman.";
        }

        $path = storage_path('app/glassware_resets.json');
        @mkdir(dirname($path), 0775, true);
        file_put_contents($path, json_encode($state, JSON_PRETTY_PRINT));

        return response()->json([
            'status'  => true,
            'message' => $msg,
        ]);
    }

    private function applyTodayGlasswareFilter($query): void
    {
        $query->where(function ($q) {
            $q->whereDate('analisa_rm_sample_glasswares.updated_at', today())
              ->orWhereDate('analisa_rm_sample_glasswares.created_at', today());
        });
    }

    private function buildUsageMap($query, string $column): array
    {
        $rawUsage = (clone $query)
            ->select($column, DB::raw('count(*) as count'))
            ->groupBy($column)
            ->pluck('count', $column)
            ->toArray();

        $usage = [];
        foreach ($rawUsage as $code => $cnt) {
            $phys = trim(explode('.', (string) $code)[0]);
            if ($phys !== '') {
                $usage[$phys] = ($usage[$phys] ?? 0) + (int) $cnt;
            }
        }

        return $usage;
    }

    private function formatDecimalTrimmed($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return rtrim(rtrim(number_format((float) $value, 4, '.', ''), '0'), '.');
    }

    public function getActiveData(Request $request): JsonResponse
    {
        $excludeIdentitasId = $request->input('exclude_identitas_id');

        $glasswares = MasterGlassware::where('status', true)->get();

        $beakerAllQuery = DB::table('analisa_rm_sample_glasswares')
            ->join('analisa_rm_transaksi', 'analisa_rm_sample_glasswares.transaksi_id', '=', 'analisa_rm_transaksi.id')
            ->whereNotNull('analisa_rm_sample_glasswares.no_beaker')
            ->where('analisa_rm_sample_glasswares.no_beaker', '!=', '')
            ->where(function ($q) {
                $q->whereNotNull('analisa_rm_sample_glasswares.timbang_a')
                  ->orWhereNotNull('analisa_rm_sample_glasswares.timbang_b');
            });
        $this->applyTodayGlasswareFilter($beakerAllQuery);

        $cawanAllQuery = DB::table('analisa_rm_sample_glasswares')
            ->join('analisa_rm_transaksi', 'analisa_rm_sample_glasswares.transaksi_id', '=', 'analisa_rm_transaksi.id')
            ->whereNotNull('analisa_rm_sample_glasswares.no_cawan')
            ->where('analisa_rm_sample_glasswares.no_cawan', '!=', '')
            ->whereNotNull('analisa_rm_sample_glasswares.timbang_aa');
        $this->applyTodayGlasswareFilter($cawanAllQuery);

        $beakerAllRows = (clone $beakerAllQuery)
            ->select('analisa_rm_sample_glasswares.no_beaker', 'analisa_rm_sample_glasswares.updated_at', 'analisa_rm_sample_glasswares.created_at')
            ->get();
        $cawanAllRows = (clone $cawanAllQuery)
            ->select('analisa_rm_sample_glasswares.no_cawan', 'analisa_rm_sample_glasswares.updated_at', 'analisa_rm_sample_glasswares.created_at')
            ->get();

        $beakerAllStats = self::buildUsageFromRows($beakerAllRows, 'no_beaker', 'beaker');
        $cawanAllStats = self::buildUsageFromRows($cawanAllRows, 'no_cawan', 'cawan');
        $totalAllBeakerToday = $beakerAllStats['total'];
        $totalAllCawanToday = $cawanAllStats['total'];
        $beakerUsageAll = $beakerAllStats['usage'];
        $cawanUsageAll = $cawanAllStats['usage'];

        if ($excludeIdentitasId) {
            $beakerQuotaRows = (clone $beakerAllQuery)
                ->where('analisa_rm_transaksi.id_identitas', '!=', $excludeIdentitasId)
                ->select('analisa_rm_sample_glasswares.no_beaker', 'analisa_rm_sample_glasswares.updated_at', 'analisa_rm_sample_glasswares.created_at')
                ->get();
            $cawanQuotaRows = (clone $cawanAllQuery)
                ->where('analisa_rm_transaksi.id_identitas', '!=', $excludeIdentitasId)
                ->select('analisa_rm_sample_glasswares.no_cawan', 'analisa_rm_sample_glasswares.updated_at', 'analisa_rm_sample_glasswares.created_at')
                ->get();

            $beakerQuotaStats = self::buildUsageFromRows($beakerQuotaRows, 'no_beaker', 'beaker');
            $cawanQuotaStats = self::buildUsageFromRows($cawanQuotaRows, 'no_cawan', 'cawan');
            $totalBeakerToday = $beakerQuotaStats['total'];
            $totalCawanToday = $cawanQuotaStats['total'];
            $beakerUsage = $beakerQuotaStats['usage'];
            $cawanUsage = $cawanQuotaStats['usage'];
        } else {
            $totalBeakerToday = $totalAllBeakerToday;
            $totalCawanToday = $totalAllCawanToday;
            $beakerUsage = $beakerUsageAll;
            $cawanUsage = $cawanUsageAll;
        }

        $beaker500 = [];
        $beaker250 = [];
        $cawan = [];

        foreach ($glasswares as $gw) {
            $jenis = strtoupper(trim($gw->jenis_glassware));
            $nomor = (string) $gw->nomor_glassware;
            $phys = trim(explode('.', (string) $gw->nomor_glassware)[0]);
            $berat = $gw->berat_glassware !== null ? (float) $gw->berat_glassware : 0;

            if (str_contains($jenis, '500')) {
                $beaker500[$nomor] = $berat;
                if ($phys !== '') {
                    $beaker500[$phys] = $berat;
                }
            } elseif (str_contains($jenis, '250')) {
                $beaker250[$nomor] = $berat;
                if ($phys !== '') {
                    $beaker250[$phys] = $berat;
                }
            } elseif (str_contains($jenis, 'CAWAN')) {
                $cawan[$nomor] = $berat;
                if ($phys !== '') {
                    $cawan[$phys] = $berat;
                }
            }
        }

        $beakerTransactions = (clone $beakerAllQuery)
            ->join('identitas_rm', 'analisa_rm_transaksi.id_identitas', '=', 'identitas_rm.id')
            ->leftJoin('users', 'analisa_rm_transaksi.created_by', '=', 'users.id')
            ->select(
                'analisa_rm_sample_glasswares.id',
                'analisa_rm_sample_glasswares.transaksi_id',
                'analisa_rm_transaksi.id_identitas',
                'analisa_rm_sample_glasswares.sampel_ke',
                'analisa_rm_sample_glasswares.no_beaker',
                'analisa_rm_transaksi.kategori',
                'analisa_rm_sample_glasswares.timbang_a',
                'analisa_rm_sample_glasswares.timbang_b',
                DB::raw('COALESCE(analisa_rm_sample_glasswares.updated_at, analisa_rm_sample_glasswares.created_at) as created_at'),
                'identitas_rm.no_spb',
                'identitas_rm.jenis',
                'identitas_rm.supplier',
                'users.name as analyst_name'
            )
            ->orderByDesc(DB::raw('COALESCE(analisa_rm_sample_glasswares.updated_at, analisa_rm_sample_glasswares.created_at)'))
            ->get();

        $cawanTransactions = (clone $cawanAllQuery)
            ->join('identitas_rm', 'analisa_rm_transaksi.id_identitas', '=', 'identitas_rm.id')
            ->leftJoin('users', 'analisa_rm_transaksi.created_by', '=', 'users.id')
            ->select(
                'analisa_rm_sample_glasswares.id',
                'analisa_rm_sample_glasswares.transaksi_id',
                'analisa_rm_transaksi.id_identitas',
                'analisa_rm_sample_glasswares.sampel_ke',
                'analisa_rm_sample_glasswares.no_cawan',
                'analisa_rm_transaksi.kategori',
                'analisa_rm_sample_glasswares.timbang_aa',
                DB::raw('COALESCE(analisa_rm_sample_glasswares.updated_at, analisa_rm_sample_glasswares.created_at) as created_at'),
                'identitas_rm.no_spb',
                'identitas_rm.jenis',
                'identitas_rm.supplier',
                'users.name as analyst_name'
            )
            ->orderByDesc(DB::raw('COALESCE(analisa_rm_sample_glasswares.updated_at, analisa_rm_sample_glasswares.created_at)'))
            ->get();

        $transaksiIds = $beakerTransactions->pluck('transaksi_id')
            ->merge($cawanTransactions->pluck('transaksi_id'))
            ->unique()
            ->values();

        $kotoranMap = [];
        $kaMap = [];
        if ($transaksiIds->isNotEmpty()) {
            $details = DB::table('analisa_rm_sample_details')
                ->whereIn('transaksi_id', $transaksiIds)
                ->select('transaksi_id', 'sampel_ke', 'parameter', 'nilai')
                ->get();

            foreach ($details as $detail) {
                $key = $detail->transaksi_id . '_' . $detail->sampel_ke;
                $cleanParam = strtoupper(trim(str_replace(['%', ' ', '_'], '', (string) $detail->parameter)));
                if (str_contains($cleanParam, 'KOTORAN')) {
                    $kotoranMap[$key] = $detail->nilai;
                } elseif (str_contains($cleanParam, 'KADARAIR') || $cleanParam === 'KA') {
                    $kaMap[$key] = $detail->nilai;
                }
            }
        }

        $beakerTransactions = $beakerTransactions->map(function ($row) use ($kotoranMap) {
            $key = $row->transaksi_id . '_' . $row->sampel_ke;
            $row->timbang_a = $this->formatDecimalTrimmed($row->timbang_a);
            $row->timbang_b = $this->formatDecimalTrimmed($row->timbang_b);
            $row->kotoran = $kotoranMap[$key] ?? null;

            return $row;
        });

        $cawanTransactions = $cawanTransactions->map(function ($row) use ($kaMap) {
            $key = $row->transaksi_id . '_' . $row->sampel_ke;
            $row->timbang_aa = $this->formatDecimalTrimmed($row->timbang_aa);
            $row->ka = $kaMap[$key] ?? null;

            return $row;
        });

        return response()->json([
            'status'              => true,
            'beaker_500'          => $beaker500,
            'beaker_250'          => $beaker250,
            'cawan'               => $cawan,
            'total_today'         => [
                'beaker' => $totalBeakerToday,
                'cawan'  => $totalCawanToday,
            ],
            'total_all_today'     => [
                'beaker' => $totalAllBeakerToday,
                'cawan'  => $totalAllCawanToday,
            ],
            'usage'               => [
                'beaker' => $beakerUsage,
                'cawan'  => $cawanUsage,
            ],
            'usage_all'           => [
                'beaker' => $beakerUsageAll,
                'cawan'  => $cawanUsageAll,
            ],
            'max_limits'          => [
                'beaker' => 8,
                'cawan'  => 2,
            ],
            'beaker_transactions' => $beakerTransactions,
            'cawan_transactions'  => $cawanTransactions,
        ]);
    }
}
